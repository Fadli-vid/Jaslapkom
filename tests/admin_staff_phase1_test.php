<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Controllers\HomeController;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;
use App\Services\OrderService;
use App\Services\UploadService;

$failures = 0;
$assert = static function (bool $cond, string $label) use (&$failures): void {
    if ($cond) {
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        echo "[FAIL] {$label}\n";
    }
};

$pdo = Database::connection();
$tampilanModel = new TampilanModel();
$transaksiModel = new TransaksiModel();
$daftarModel = new DaftarModel();
$serviceModel = new DaftarServiceModel();
$orderService = new OrderService();
$uploadService = new UploadService();

// 1. Verifikasi kolom migrasi 004 pada tabel tulisan
$profil = $tampilanModel->getProfile();
$assert($profil !== null && property_exists($profil, 'kode_diskon') && property_exists($profil, 'diskon_persen') && property_exists($profil, 'portal_host'), 'Tabel tulisan memiliki kolom kode_diskon, diskon_persen, dan portal_host');

// 2. Verifikasi promo dinamis dari DB (dalam transaksi rollback)
$pdo->beginTransaction();
try {
    $tampilanModel->updateField((int) $profil->id, 'kode_diskon', 'promo50');
    $tampilanModel->updateField((int) $profil->id, 'diskon_persen', '50');
    $disc = $orderService->getDiscountConfig();
    $assert($disc['code'] === 'PROMO50' && $disc['percent'] === 50, 'OrderService membaca kode promo & persentase dinamis dari tabel tulisan');

    $cost = $orderService->calculateCost(8, null, 0, 'promo50');
    // daftar_service id=8 harga 100.000 -> diskon 50% = 50.000
    $assert($cost['total'] === 50000 && $cost['diskon_persen'] === 50, 'OrderService::calculateCost() menerapkan diskon dinamis dari DB');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 3. Verifikasi perbaikan bug double-counting biaya & larangan Selesai (Diterima) lewat updateProgress()
$pdo->beginTransaction();
try {
    $inv = $orderService->createOrder([
        'id_pelanggan' => '17122003',
        'nama_barang' => 'Laptop Uji',
        'keluhan' => 'Tes biaya',
        'kelengkapan' => 'Unit',
        'keterangan' => 'Awal',
        'estimasi' => '1 Hari',
        'jenis_layanan' => 8, // 100.000
        'jenis_sparepart' => '',
        'biaya_tambah' => 50000, // total awal 150.000
    ]);

    $trx1 = $transaksiModel->find($inv);
    $biayaDasar = max(0, (int) $trx1->biaya - (int) $trx1->biaya_tambah);
    $assert($biayaDasar === 100000 && (int) $trx1->biaya === 150000, 'Perhitungan biaya_dasar (biaya - biaya_tambah) akurat');

    // Simulasi Staff update status 2x tanpa mengubah angka biaya
    $orderService->updateProgress($inv, TransaksiModel::STATUS_DIKERJAKAN, $biayaDasar, (int) $trx1->biaya_tambah, 'Cek 1', '2 Hari');
    $trx2 = $transaksiModel->find($inv);
    $biayaDasar2 = max(0, (int) $trx2->biaya - (int) $trx2->biaya_tambah);
    $orderService->updateProgress($inv, TransaksiModel::STATUS_SIAP_DIAMBIL, $biayaDasar2, (int) $trx2->biaya_tambah, 'Cek 2', '2 Hari');
    $trx3 = $transaksiModel->find($inv);
    $assert((int) $trx3->biaya === 150000 && (int) $trx3->biaya_tambah === 50000, 'updateProgress() berulang TIDAK menyebabkan double-counting biaya tambahan');

    // Verifikasi updateProgress() menolak status Selesai (Diterima)
    $rejected = false;
    try {
        $orderService->updateProgress($inv, TransaksiModel::STATUS_DITERIMA, 100000, 50000, 'Paksa', '2 Hari');
    } catch (InvalidArgumentException $e) {
        $rejected = true;
    }
    $assert($rejected, 'updateProgress() menolak status Selesai (Diterima) tanpa melalui markTaken()');

    // Verifikasi markTaken() mengisi status Selesai (Diterima), tanggal_selesai & nama_pengambil
    $orderService->markTaken($inv, 'Fadli');
    $trxDone = $transaksiModel->find($inv);
    $assert($trxDone->status === TransaksiModel::STATUS_DITERIMA && $trxDone->nama_pengambil === 'Fadli' && $trxDone->tanggal_selesai !== '0000-00-00', 'markTaken() melengkapi status Selesai (Diterima), tanggal_selesai, dan nama_pengambil');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 4. Verifikasi CRUD katalog baru (daftar_service & daftar)
$pdo->beginTransaction();
try {
    $svcId = $serviceModel->create('Servis Uji', 175000, 'Deskripsi layanan uji', '2–3 hari kerja');
    $svc = $serviceModel->find($svcId);
    $assert($svc !== null && $svc->deskripsi === 'Deskripsi layanan uji' && $svc->estimasi_pengerjaan === '2–3 hari kerja', 'DaftarServiceModel menyimpan deskripsi & estimasi_pengerjaan');

    $spId = $daftarModel->create('RAM Uji 16GB', 650000, 'Deskripsi RAM uji', '1 hari kerja', 'sparepart_default.png');
    $sp = $daftarModel->find($spId);
    $assert($sp !== null && $sp->gambar === 'sparepart_default.png' && $sp->deskripsi === 'Deskripsi RAM uji', 'DaftarModel menyimpan gambar, deskripsi & estimasi_pengerjaan');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 5. Verifikasi KPI, filter status & findDetailWithCatalog
$stats = $transaksiModel->getSummaryStats();
$assert(array_key_exists('menunggu', $stats) && array_key_exists('omzet_bulan_ini', $stats), 'TransaksiModel::getSummaryStats() mengembalikan KPI lengkap');
$detail = $transaksiModel->findDetailWithCatalog('INV-20250623-1');
$assert($detail !== null && !empty($detail->nama_layanan) && !empty($detail->nama_sparepart), 'TransaksiModel::findDetailWithCatalog() memuat nama layanan & sparepart');

// 6. Verifikasi deteksi subdomain portal_host
$homeCtrl = new HomeController();
$fakeProfil = (object) ['portal_host' => 'admin.jaslapkom.com'];
$_SERVER['HTTP_HOST'] = 'admin.jaslapkom.com:8000';
$assert($homeCtrl->isPortalSubdomain($fakeProfil) === true, 'HomeController::isPortalSubdomain() mendeteksi subdomain portal dengan tepat');
$_SERVER['HTTP_HOST'] = 'jaslapkom.com';
$assert($homeCtrl->isPortalSubdomain($fakeProfil) === false, 'HomeController::isPortalSubdomain() tidak salah mendeteksi domain utama');
unset($_SERVER['HTTP_HOST']);

// 7. Verifikasi UploadService::inspectAspectRatio() untuk 11:3
$ratioSquare = $uploadService->inspectAspectRatio(BASE_PATH . '/gambar/ui/sparepart_default.png', 11 / 3, 0.25);
$assert($ratioSquare['width'] === 700 && $ratioSquare['is_close'] === false, 'UploadService::inspectAspectRatio() mendeteksi gambar 1:1 berbeda dari rasio banner 11:3');

// 8. Verifikasi render Views Admin & Staff Tahap 1
$router = new Router();
(require BASE_PATH . '/config/routes.php')($router);
$_SESSION[Auth::ROLE_ADMIN] = 9;
$_SESSION['admin_nama'] = 'Agung';
$_SESSION[Auth::ROLE_STAFF] = 2;
$_SESSION['staff_nama'] = 'Anjasmara';

ob_start();
$router->dispatch(new Request('GET', '/admin'));
$admDash = (string) ob_get_clean();
$assert(str_contains($admDash, 'Menunggu (Reservasi)') && str_contains($admDash, 'Selesai (Diterima)'), 'Dashboard Admin merender 4 KPI status baku');

ob_start();
$router->dispatch(new Request('GET', '/admin/daftar'));
$admDaftar = (string) ob_get_clean();
$assert(str_contains($admDaftar, 'enctype="multipart/form-data"') && str_contains($admDaftar, 'Deskripsi Produk'), 'Halaman /admin/daftar mendukung upload foto, deskripsi & estimasi');

ob_start();
$router->dispatch(new Request('GET', '/admin/daftar-service'));
$admSvc = (string) ob_get_clean();
$assert(str_contains($admSvc, 'Deskripsi Layanan') && str_contains($admSvc, 'Estimasi Pengerjaan'), 'Halaman /admin/daftar-service mendukung deskripsi & estimasi');

ob_start();
$router->dispatch(new Request('GET', '/admin/tampilan'));
$admTpl = (string) ob_get_clean();
$assert(str_contains($admTpl, 'Kode Promo / Diskon') && str_contains($admTpl, 'Subdomain Portal Admin/Staff'), 'Halaman /admin/tampilan menyediakan pengaturan Promo & Subdomain Portal');

ob_start();
$router->dispatch(new Request('GET', '/admin/gambar'));
$admGbr = (string) ob_get_clean();
$assert(str_contains($admGbr, 'aspect-ratio:11/3') && str_contains($admGbr, 'bannerPreviewWrap'), 'Halaman /admin/gambar menyediakan pratinjau rasio 11:3 + auto-fit');

ob_start();
$router->dispatch(new Request('GET', '/admin/laporan'));
$admLap = (string) ob_get_clean();
$assert(str_contains($admLap, 'Total Nilai Transaksi') && str_contains($admLap, 'Selesai (Diterima)'), 'Halaman /admin/laporan menyediakan filter status & total biaya');

ob_start();
$router->dispatch(new Request('GET', '/transaksi'));
$stfTrx = (string) ob_get_clean();
$assert(str_contains($stfTrx, 'data-biaya_dasar=') && str_contains($stfTrx, 'Serahkan / Ambil') && str_contains($stfTrx, 'Semua Aktif'), 'Halaman /transaksi menyediakan tab filter status aktif, biaya_dasar & aksi Serahkan/Ambil');

ob_start();
$router->dispatch(new Request('GET', '/transaksi/detail', ['invoice' => 'INV-20250623-1']));
$stfDet = (string) ob_get_clean();
$assert(str_contains($stfDet, 'Jenis Layanan') && str_contains($stfDet, 'Sparepart') && str_contains($stfDet, 'Upgrade Internal Storage'), 'Halaman /transaksi/detail menampilkan jenis layanan & sparepart pilihan pelanggan');

// 9. Verifikasi fitur drag-and-drop reorder urutan tampil (tanpa dropdown sorting)
$assert(!str_contains($admDaftar, 'data-table-sort') && str_contains($admDaftar, 'data-reorder-url') && str_contains($admDaftar, '/admin/daftar/urut'), 'Halaman /admin/daftar menggunakan drag-and-drop reorder tanpa dropdown sorting');
$assert(!str_contains($admSvc, 'data-table-sort') && str_contains($admSvc, 'data-reorder-url') && str_contains($admSvc, '/admin/daftar-service/urut'), 'Halaman /admin/daftar-service menggunakan drag-and-drop reorder tanpa dropdown sorting');
$assert(!str_contains($admGbr, 'data-table-sort') && str_contains($admGbr, 'data-reorder-url') && str_contains($admGbr, '/admin/gambar/urut'), 'Halaman /admin/gambar menggunakan drag-and-drop reorder tanpa dropdown sorting');

$pdo->beginTransaction();
try {
    $servicesBefore = $serviceModel->all('urutan ASC, id ASC');
    $firstId = (int) $servicesBefore[0]->id;
    $secondId = (int) $servicesBefore[1]->id;
    $moved = $serviceModel->moveOrder($secondId, 'up');
    $servicesAfter = $serviceModel->all('urutan ASC, id ASC');
    $assert($moved && (int) $servicesAfter[0]->id === $secondId && (int) $servicesAfter[1]->id === $firstId, 'BaseModel::moveOrder() berhasil menggeser urutan tampil ke atas');

    $reversedIds = array_map(fn($r) => (int) $r->id, array_reverse($servicesAfter));
    $serviceModel->saveOrder($reversedIds);
    $servicesSaved = $serviceModel->all('urutan ASC, id ASC');
    $assert((int) $servicesSaved[0]->id === $reversedIds[0], 'BaseModel::saveOrder() berhasil menyimpan urutan drag-and-drop ke database');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 10. Verifikasi Portal Login auto-deteksi role Admin/Staff tanpa dropdown select
$_SESSION = [];
ob_start();
$router->dispatch(new Request('GET', '/auth/staff'));
$portalLoginHtml = (string) ob_get_clean();
$assert(
    !str_contains($portalLoginHtml, '<select') &&
    !str_contains($portalLoginHtml, 'name="level"') &&
    str_contains($portalLoginHtml, 'Username') &&
    str_contains($portalLoginHtml, 'Password'),
    'Halaman /auth/staff tidak lagi menggunakan dropdown pilih role Admin/Staff'
);

$pdo->beginTransaction();
try {
    $adminModel = new \App\Models\AdminModel();
    $staffModel = new \App\Models\StaffModel();
    $authService = new \App\Services\AuthService();

    $adminModel->create('Admin Uji', 'adm_test_99', \App\Services\AuthService::hashPassword('adm_pass'));
    $staffModel->create('Staff Uji', 'stf_test_99', \App\Services\AuthService::hashPassword('stf_pass'));

    $admDetected = $authService->attemptPortal('adm_test_99', 'adm_pass');
    $stfDetected = $authService->attemptPortal('stf_test_99', 'stf_pass');
    $badDetected = $authService->attemptPortal('adm_test_99', 'salah');

    $assert($admDetected !== null && $admDetected['role'] === Auth::ROLE_ADMIN, 'AuthService::attemptPortal() otomatis mendeteksi role Admin');
    $assert($stfDetected !== null && $stfDetected['role'] === Auth::ROLE_STAFF, 'AuthService::attemptPortal() otomatis mendeteksi role Staff');
    $assert($badDetected === null, 'AuthService::attemptPortal() menolak kredensial portal yang salah');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 11. Verifikasi Remix Icon, media_url(), validasi URL gambar, Dashboard Admin Icon & tombol Pilihan Staff
$assert(
    media_url('https://example.com/pic.jpg', 'gambar/ui', 'gambar/ui/sparepart_default.png') === 'https://example.com/pic.jpg',
    'media_url() mengembalikan URL eksternal secara utuh'
);
$assert(
    str_contains(media_url('tidak_ada_file.png', 'gambar/ui', 'gambar/ui/sparepart_default.png'), 'sparepart_default.png'),
    'media_url() fallback ke gambar default saat file lokal tidak ditemukan'
);

$validUrl = $uploadService->validateImageUrl('https://live.staticflickr.com/8103/8545762503_c591f7bf0d_b.jpg');
$assert(str_starts_with($validUrl, 'https://'), 'UploadService::validateImageUrl() meloloskan URL HTTPS valid');

$rejectedBadScheme = false;
try {
    $uploadService->validateImageUrl('javascript:alert(1)');
} catch (\Throwable $e) {
    $rejectedBadScheme = true;
}
$assert($rejectedBadScheme, 'UploadService::validateImageUrl() menolak skema berbahaya javascript:');

$assert(
    !str_contains($admDash, 'pengaturan_admin.png') &&
    str_contains($admDash, 'ri-shield-user-line') &&
    str_contains($admDash, 'ri-file-chart-line'),
    'Dashboard Admin mengganti gambar statis menjadi Remix Icon'
);
$assert(
    str_contains($admSvc, 'p-icon-picker') && str_contains($admSvc, 'name="icon"'),
    'Halaman /admin/daftar-service menyediakan Visual Icon Picker untuk mengubah icon jasa'
);
$assert(
    str_contains($admDaftar, 'name="gambar_url"') && str_contains($admGbr, 'name="gambar_url"'),
    'Halaman /admin/daftar dan /admin/gambar menyediakan opsi Link Gambar (URL)'
);
$assert(
    str_contains($stfTrx, 'p-btn-info') &&
    str_contains($stfTrx, 'p-btn-teal') &&
    str_contains($stfTrx, 'ri-eye-line') &&
    str_contains($stfTrx, 'ri-printer-line'),
    'Halaman /transaksi menampilkan tombol Detail & Nota dengan warna bervariasi di kolom Pilihan'
);

$catalogParts = $daftarModel->getCatalog();
$externalUrls = array_unique(array_filter(array_map(
    static fn($p) => is_external_url((string) ($p->gambar ?? '')) ? (string) $p->gambar : '',
    $catalogParts
)));
$assert(count($externalUrls) >= 9, 'Data sparepart eksisting telah diisi minimal 9 link gambar unik yang tidak monoton');

$servicesWithIcons = array_unique(array_map(
    static fn($s) => service_icon_class($s->icon ?? null),
    $serviceModel->all()
));
$assert(count($servicesWithIcons) >= 5, 'Data jasa service eksisting memiliki variasi icon Remix Icon');

// 12. Verifikasi DemoModeMiddleware (DEMO_MODE=false vs DEMO_MODE=true)
$demoMw = new \App\Middleware\DemoModeMiddleware('/admin');
$postReq = new Request('POST', '/admin/daftar/hapus', [], ['id' => '14']);
$assert($demoMw($postReq) === true, 'DemoModeMiddleware meloloskan POST saat DEMO_MODE=false');

$origAppConfig = config('app');
$origDbConfig = config('database');
\App\Core\Config::load([
    'app' => array_merge($origAppConfig, ['demo_mode' => true]),
    'database' => $origDbConfig,
]);
$_SERVER['HTTP_ACCEPT'] = 'application/json';
ob_start();
$blocked = $demoMw($postReq);
$demoJson = (string) ob_get_clean();
unset($_SERVER['HTTP_ACCEPT']);
\App\Core\Config::load(['app' => $origAppConfig, 'database' => $origDbConfig]);
$assert($blocked === false && str_contains($demoJson, 'Mode Demo'), 'DemoModeMiddleware memblokir mutasi POST saat DEMO_MODE=true');

echo "\nTotal gagal: {$failures}\n";
exit($failures > 0 ? 1 : 0);
