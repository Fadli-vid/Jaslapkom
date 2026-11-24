<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Auth;
use App\Core\Database;
use App\Models\AdminModel;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\GambarModel;
use App\Models\PelangganModel;
use App\Models\RiwayatModel;
use App\Models\StaffModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;
use App\Services\AuthService;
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

// 1. Linux case-sensitivity check untuk seluruh file Fase 2
$phase2Files = [
    'app/Models/BaseModel.php',
    'app/Models/AdminModel.php',
    'app/Models/StaffModel.php',
    'app/Models/PelangganModel.php',
    'app/Models/TransaksiModel.php',
    'app/Models/RiwayatModel.php',
    'app/Models/DaftarModel.php',
    'app/Models/DaftarServiceModel.php',
    'app/Models/GambarModel.php',
    'app/Models/TampilanModel.php',
    'app/Services/AuthService.php',
    'app/Services/OrderService.php',
    'app/Services/UploadService.php',
];
foreach ($phase2Files as $rel) {
    $real = realpath(BASE_PATH . '/' . $rel);
    $ok = $real !== false && str_replace('\\', '/', $real) === str_replace('\\', '/', BASE_PATH) . '/' . $rel;
    $assert($ok, "Case-sensitive path cocok untuk Linux: {$rel}");
}

// 2. Verifikasi 9 Model PDO
$adminModel = new AdminModel();
$staffModel = new StaffModel();
$pelangganModel = new PelangganModel();
$transaksiModel = new TransaksiModel();
$riwayatModel = new RiwayatModel();
$daftarModel = new DaftarModel();
$serviceModel = new DaftarServiceModel();
$gambarModel = new GambarModel();
$tampilanModel = new TampilanModel();

$assert(count($adminModel->all()) >= 1, 'AdminModel::all() mengembalikan data');
$assert(count($staffModel->all()) >= 1, 'StaffModel::all() mengembalikan data');
$assert($pelangganModel->find('17122003') !== null, 'PelangganModel::find() menemukan data');
$assert(count($transaksiModel->getAktif()) >= 1, 'TransaksiModel::getAktif() mengembalikan data');
$assert($transaksiModel->find('INV-20250623-1') !== null, 'TransaksiModel::find() menemukan invoice');
$assert(count($riwayatModel->getByPelanggan('17122003')) >= 1, 'RiwayatModel::getByPelanggan() bekerja via ID pelanggan');
$assert(count($daftarModel->all()) >= 1, 'DaftarModel::all() mengembalikan data sparepart');
$assert(count($serviceModel->all()) >= 1, 'DaftarServiceModel::all() mengembalikan data layanan');
$assert(count($gambarModel->all()) >= 1, 'GambarModel::all() mengembalikan data gambar');
$assert($tampilanModel->getProfile() !== null, 'TampilanModel::getProfile() mengembalikan profil web');

// 3. Verifikasi kolom hasil perapihan skema
$pdo = Database::connection();
$colIdPel = $pdo->query("SHOW COLUMNS FROM `transaksi` LIKE 'id_pelanggan'")->fetch();
$assert($colIdPel !== false, 'Kolom transaksi.id_pelanggan sudah tersedia');
$colPass = $pdo->query("SHOW COLUMNS FROM `pelanggan` LIKE 'password'")->fetch();
$assert($colPass !== false && str_contains(strtolower($colPass->Type), '255'), 'Kolom pelanggan.password dilebarkan ke varchar(255)');
$backfilled = $transaksiModel->find('INV-20250623-1');
$assert(($backfilled->id_pelanggan ?? '') === '17122003', 'Backfill transaksi.id_pelanggan berhasil');

// 4. Verifikasi OrderService::calculateCost()
$orderService = new OrderService();
$costNoDisc = $orderService->calculateCost(8, 21, 50000, '');
// daftar_service id=8 (100000) + daftar id=21 (5000000) + 50000 = 5150000
$assert($costNoDisc['total'] === 5150000 && $costNoDisc['diskon_persen'] === 0, 'OrderService::calculateCost() tanpa diskon akurat');
$costWithDisc = $orderService->calculateCost(8, 21, 0, 'webpoke20');
// (100000 + 5000000) * 0.8 = 4080000
$assert($costWithDisc['total'] === 4080000 && $costWithDisc['diskon_persen'] === 20, 'OrderService::calculateCost() diskon 20% akurat');

// 5. Verifikasi AuthService (auto-upgrade plain text -> password_hash() lalu rollback)
$authService = new AuthService();
$pdo->beginTransaction();
try {
    $pelangganModel->create('test_user_99', 'User Uji', 'Jl. Test', '081234', 'rahasia123');
    $logged = $authService->attempt(Auth::ROLE_PELANGGAN, 'test_user_99', 'rahasia123');
    $afterRow = $pelangganModel->find('test_user_99');
    $assert($logged !== null, 'AuthService::attempt() berhasil untuk password plain-text awal');
    $assert($afterRow !== null && password_verify('rahasia123', $afterRow->password), 'AuthService otomatis meng-upgrade password ke password_hash()');
    $loggedHashed = $authService->attempt(Auth::ROLE_PELANGGAN, 'test_user_99', 'rahasia123');
    $assert($loggedHashed !== null, 'AuthService::attempt() berhasil untuk password yang sudah di-hash');
    $badLogin = $authService->attempt(Auth::ROLE_PELANGGAN, 'test_user_99', 'salah');
    $assert($badLogin === null, 'AuthService::attempt() menolak password salah');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 6. Verifikasi OrderService::createOrder() atomik + cleanup rollback
$pdo->beginTransaction();
try {
    $inv = $orderService->createOrder([
        'id_pelanggan' => '17122003',
        'nama_barang' => 'Laptop Uji',
        'keluhan' => 'Tes Fase 2',
        'kelengkapan' => 'Unit saja',
        'keterangan' => 'Uji transaksi atomik',
        'estimasi' => '1 Hari',
        'jenis_layanan' => 8,
        'jenis_sparepart' => '', // kosong harus aman jadi NULL pada FK
        'biaya_tambah' => 25000,
    ]);
    $trx = $transaksiModel->find($inv);
    $assert($trx !== null && $trx->jenis_sparepart === null && (int) $trx->biaya === 125000, 'OrderService::createOrder() menyimpan transaksi + handle FK NULL');
    $hist = $riwayatModel->getByPelanggan('17122003');
    $foundInHist = false;
    foreach ($hist as $h) {
        if ($h->invoice === $inv) {
            $foundInHist = true;
            break;
        }
    }
    $assert($foundInHist, 'OrderService::createOrder() otomatis mencatat ke tabel riwayat');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

// 7. Verifikasi UploadService path traversal guard
$uploadService = new UploadService();
$assert($uploadService->deleteImage('../../.env', BASE_PATH . '/gambar/halaman_utama') === false, 'UploadService::deleteImage() aman dari path traversal');

echo "\nTotal gagal: {$failures}\n";
exit($failures > 0 ? 1 : 0);
