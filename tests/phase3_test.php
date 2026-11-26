<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Auth;
use App\Core\Request;
use App\Core\Router;
use App\Models\TransaksiModel;

$failures = 0;
$assert = static function (bool $cond, string $label) use (&$failures): void {
    if ($cond) {
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        echo "[FAIL] {$label}\n";
    }
};

// 1. Linux case-sensitivity check untuk seluruh Controller, Layout, View & Aset User
$phase3Files = [
    'app/Controllers/AuthController.php',
    'app/Controllers/HomeController.php',
    'app/Controllers/PelangganOrderController.php',
    'app/Controllers/TransaksiController.php',
    'app/Controllers/PelangganController.php',
    'app/Controllers/AdminController.php',
    'app/Controllers/ReportController.php',
    'config/routes.php',
    'public/index.php',
    'index.php',
    'tampilan/custom/user.css',
    'tampilan/custom/portal.css',
    'tampilan/custom/portal.js',
    'gambar/ui/auth_hero.png',
    'gambar/ui/logo_teknojago.png',
    'gambar/ui/sparepart_default.png',
    'gambar/ui/icon_service.svg',
    'gambar/ui/icon_whatsapp.svg',
    'gambar/ui/icon_edit_identity.svg',
    'gambar/ui/icon_logout.svg',
    'views/layouts/auth.php',
    'views/layouts/auth_user.php',
    'views/layouts/pelanggan.php',
    'views/layouts/staff.php',
    'views/layouts/admin.php',
    'views/partials/flash.php',
    'views/partials/user_flash.php',
    'views/auth/login_user.php',
    'views/auth/register_user.php',
    'views/auth/login_staff.php',
    'views/pelanggan/utama.php',
    'views/pelanggan/status.php',
    'views/pelanggan/detail_jasa.php',
    'views/pelanggan/detail_sparepart.php',
    'views/pelanggan/halaman_404.php',
    'views/pelanggan/help.php',
    'views/pelanggan/pemesanan.php',
    'views/pelanggan/pesan.php',
    'views/pelanggan/edit_profil.php',
    'views/transaksi/index.php',
    'views/transaksi/selesai.php',
    'views/transaksi/detail.php',
    'views/transaksi/pelanggan.php',
    'views/transaksi/riwayat.php',
    'views/admin/dashboard.php',
    'views/admin/users.php',
    'views/admin/staff.php',
    'views/admin/daftar.php',
    'views/admin/daftar_service.php',
    'views/admin/tampilan.php',
    'views/admin/gambar.php',
    'views/admin/laporan.php',
    'views/report/invoice.php',
    'views/report/laporan.php',
    'views/report/excel.php',
];

foreach ($phase3Files as $rel) {
    $real = realpath(BASE_PATH . '/' . $rel);
    $ok = $real !== false && str_replace('\\', '/', $real) === str_replace('\\', '/', BASE_PATH) . '/' . $rel;
    $assert($ok, "Case-sensitive path cocok untuk Linux: {$rel}");
}

$router = new Router();
$registerRoutes = require BASE_PATH . '/config/routes.php';
$registerRoutes($router);

$_SESSION = [];

// 2. Uji Login & Register User (tanpa tombol Admin/Staff)
ob_start();
$router->dispatch(new Request('GET', '/auth/user'));
$loginUserHtml = (string) ob_get_clean();
$assert(str_contains($loginUserHtml, 'Sign In') && !str_contains($loginUserHtml, '/auth/staff'), 'Halaman /auth/user sesuai Figma Sign In & tanpa tombol Login Admin/Staff');

ob_start();
$router->dispatch(new Request('GET', '/auth/register'));
$regUserHtml = (string) ob_get_clean();
$assert(str_contains($regUserHtml, 'Sign Up') && str_contains($regUserHtml, 'password_confirmation'), 'Halaman /auth/register sesuai Figma Sign Up & memiliki Konfirmasi Password');

// 3. Uji Guest Home, Cek Status, Detail Jasa & Detail Sparepart
ob_start();
$router->dispatch(new Request('GET', '/', ['guest' => '1']));
$homeGuestHtml = (string) ob_get_clean();
$assert(str_contains($homeGuestHtml, 'Cek Invoice') && str_contains($homeGuestHtml, 'Estimasi Biaya Service') && str_contains($homeGuestHtml, 'Estimasi Biaya Sparepart'), 'Guest home (/) merender banner 11:3, Cek Invoice & katalog');

ob_start();
$router->dispatch(new Request('GET', '/status', ['invoice' => 'INV-20250623-1']));
$statusHtml = (string) ob_get_clean();
$assert(str_contains($statusHtml, 'INV-20250623-1') && str_contains($statusHtml, 'Fadli') && str_contains($statusHtml, 'Cetak Nota'), 'Halaman /status menampilkan Detail Pesanan & tombol Cetak Nota');

ob_start();
$router->dispatch(new Request('GET', '/status', ['invoice' => 'TIDAK-ADA-999']));
$notFoundHtml = (string) ob_get_clean();
$assert(str_contains($notFoundHtml, 'Data Tidak Ditemukan'), 'Halaman /status untuk invoice tidak ada merender halaman 404');

ob_start();
$router->dispatch(new Request('GET', '/jasa/detail', ['id' => '2']));
$jasaHtml = (string) ob_get_clean();
$assert(str_contains($jasaHtml, 'Detail Informasi Jasa') && str_contains($jasaHtml, 'Install Ulang Sistem Operasi'), 'Halaman /jasa/detail menampilkan detail jasa dinamis dari DB');

ob_start();
$router->dispatch(new Request('GET', '/sparepart/detail', ['id' => '14']));
$spHtml = (string) ob_get_clean();
$assert(str_contains($spHtml, 'Detail Informasi Sparepart') && str_contains($spHtml, 'SSD ADATA SU650'), 'Halaman /sparepart/detail menampilkan detail & gambar sparepart dinamis dari DB');

// 4. Uji proteksi role
$_SERVER['HTTP_ACCEPT'] = 'application/json';
ob_start();
$router->dispatch(new Request('GET', '/admin'));
$adminDeny = (string) ob_get_clean();
$assert(str_contains($adminDeny, 'Akses ditolak'), 'AuthMiddleware memblokir akses /admin tanpa login');

ob_start();
$router->dispatch(new Request('GET', '/transaksi'));
$staffDeny = (string) ob_get_clean();
$assert(str_contains($staffDeny, 'Akses ditolak'), 'AuthMiddleware memblokir akses /transaksi tanpa login');

// 5. Uji area Pelanggan terautentikasi (Pesanan Saya aktif di Home, Riwayat Selesai, Reservasi Service, Edit Profil)
unset($_SERVER['HTTP_ACCEPT']);
$_SESSION[Auth::ROLE_PELANGGAN] = '17122003';
$_SESSION['pelanggan_nama'] = 'Fadli';

ob_start();
$router->dispatch(new Request('GET', '/'));
$homeAuthHtml = (string) ob_get_clean();
$assert(str_contains($homeAuthHtml, 'Pesanan Saya') && str_contains($homeAuthHtml, 'INV-20250623-1') && str_contains($homeAuthHtml, 'Reservasi Service'), 'Home pelanggan login menampilkan Pesanan Saya aktif & tombol Reservasi Service');

ob_start();
$router->dispatch(new Request('GET', '/pelanggan/riwayat'));
$riwayatHtml = (string) ob_get_clean();
$assert(str_contains($riwayatHtml, 'Riwayat Pesanan Selesai'), 'Halaman /pelanggan/riwayat menampilkan halaman Riwayat Pesanan Selesai');

ob_start();
$router->dispatch(new Request('GET', '/pelanggan/pesan', ['service_id' => '2']));
$pesanHtml = (string) ob_get_clean();
$assert(str_contains($pesanHtml, 'Reservasi Service') && str_contains($pesanHtml, '_token'), 'Form /pelanggan/pesan (Reservasi Service) terender dengan CSRF token');

ob_start();
$router->dispatch(new Request('GET', '/pelanggan/profil'));
$profilHtml = (string) ob_get_clean();
$assert(str_contains($profilHtml, 'Edit Kredensial User') && str_contains($profilHtml, 'Simpan Perubahan'), 'Halaman /pelanggan/profil sesuai Figma Edit Kredensial User');

// 6. Uji area Staff (4 status baku & CSRF)
$_SESSION[Auth::ROLE_STAFF] = 2;
$_SESSION['staff_nama'] = 'Anjasmara';

ob_start();
$router->dispatch(new Request('GET', '/transaksi'));
$trxHtml = (string) ob_get_clean();
$assert(
    str_contains($trxHtml, TransaksiModel::STATUS_MENUNGGU) &&
    str_contains($trxHtml, TransaksiModel::STATUS_DIKERJAKAN) &&
    str_contains($trxHtml, TransaksiModel::STATUS_SIAP_DIAMBIL) &&
    str_contains($trxHtml, TransaksiModel::STATUS_DITERIMA),
    'Halaman /transaksi menyediakan 4 status baku pada modal Update'
);

$_SERVER['HTTP_ACCEPT'] = 'application/json';
ob_start();
$router->dispatch(new Request('POST', '/transaksi/tambah', [], ['_token' => 'token-palsu']));
$csrfDeny = (string) ob_get_clean();
$assert(str_contains($csrfDeny, 'CSRF'), 'CsrfMiddleware memblokir POST /transaksi/tambah tanpa token valid');
unset($_SERVER['HTTP_ACCEPT']);

// 7. Uji area Admin
$_SESSION[Auth::ROLE_ADMIN] = 9;
$_SESSION['admin_nama'] = 'Agung Septyanto Putra';

ob_start();
$router->dispatch(new Request('GET', '/admin'));
$dashHtml = (string) ob_get_clean();
$assert(str_contains($dashHtml, 'Welcome Agung Septyanto Putra'), 'Admin terautentikasi dapat membuka /admin dashboard');

ob_start();
$router->dispatch(new Request('GET', '/admin/users'));
$usersHtml = (string) ob_get_clean();
$assert(str_contains($usersHtml, 'agung123') && !str_contains($usersHtml, '>12345<'), 'Halaman /admin/users menyembunyikan password di tabel');

ob_start();
$router->dispatch(new Request('GET', '/admin/gambar'));
$gambarAdminHtml = (string) ob_get_clean();
$assert(str_contains($gambarAdminHtml, '11:3'), 'Halaman /admin/gambar menampilkan panduan standar rasio banner 11:3');

// 8. Uji Cetak Nota (tanpa QR) & Laporan
ob_start();
$router->dispatch(new Request('GET', '/cetak/invoice', ['invoice' => 'INV-20250623-1']));
$invHtml = (string) ob_get_clean();
$assert(str_contains($invHtml, 'INV-20250623-1') && !str_contains($invHtml, 'gambar/qr'), 'Halaman /cetak/invoice merender Nota detail lengkap tanpa QR code');

ob_start();
$router->dispatch(new Request('GET', '/cetak/laporan'));
$lapHtml = (string) ob_get_clean();
$assert(str_contains($lapHtml, 'INV-20250623-1'), 'Halaman /cetak/laporan merender tabel laporan');

echo "\nTotal gagal: {$failures}\n";
exit($failures > 0 ? 1 : 0);
