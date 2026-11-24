<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Router;

$failures = 0;
$assert = static function (bool $cond, string $label) use (&$failures): void {
    if ($cond) {
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        echo "[FAIL] {$label}\n";
    }
};

// 1. Linux case-sensitivity check untuk seluruh Controller & View utama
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
    'views/layouts/auth.php',
    'views/layouts/pelanggan.php',
    'views/layouts/staff.php',
    'views/layouts/admin.php',
    'views/partials/flash.php',
    'views/auth/login_user.php',
    'views/auth/login_staff.php',
    'views/pelanggan/utama.php',
    'views/pelanggan/status.php',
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

// 2. Uji guest home & cek status invoice
ob_start();
$router->dispatch(new Request('GET', '/', ['guest' => '1']));
$homeHtml = (string) ob_get_clean();
$assert(str_contains($homeHtml, 'Cek Status Servis') && str_contains($homeHtml, 'Informasi Estimasi Biaya Service'), 'Guest home (/) merender carousel & estimasi biaya');

ob_start();
$router->dispatch(new Request('GET', '/status', ['invoice' => 'INV-20250623-1']));
$statusHtml = (string) ob_get_clean();
$assert(str_contains($statusHtml, 'INV-20250623-1') && str_contains($statusHtml, 'Fadli'), 'Halaman /status menampilkan detail invoice INV-20250623-1');

ob_start();
$router->dispatch(new Request('GET', '/status', ['invoice' => 'TIDAK-ADA-999']));
$notFoundHtml = (string) ob_get_clean();
$assert(str_contains($notFoundHtml, 'Data tidak ditemukan'), 'Halaman /status untuk invoice tidak ada merender halaman 404');

// 3. Uji proteksi role & CSRF (mode JSON agar tidak exit pada redirect)
$_SERVER['HTTP_ACCEPT'] = 'application/json';
ob_start();
$router->dispatch(new Request('GET', '/admin'));
$adminDeny = (string) ob_get_clean();
$assert(str_contains($adminDeny, 'Akses ditolak'), 'AuthMiddleware memblokir akses /admin tanpa login');

ob_start();
$router->dispatch(new Request('GET', '/transaksi'));
$staffDeny = (string) ob_get_clean();
$assert(str_contains($staffDeny, 'Akses ditolak'), 'AuthMiddleware memblokir akses /transaksi tanpa login');

// 4. Uji render area Pelanggan terautentikasi
unset($_SERVER['HTTP_ACCEPT']);
$_SESSION[Auth::ROLE_PELANGGAN] = '17122003';
$_SESSION['pelanggan_nama'] = 'Fadli';

ob_start();
$router->dispatch(new Request('GET', '/pelanggan/pesanan'));
$pesananHtml = (string) ob_get_clean();
$assert(str_contains($pesananHtml, 'Daftar Pesanan Saya') && str_contains($pesananHtml, 'INV-20250623-1'), 'Pelanggan terautentikasi dapat melihat /pelanggan/pesanan');

ob_start();
$router->dispatch(new Request('GET', '/pelanggan/pesan'));
$pesanHtml = (string) ob_get_clean();
$assert(str_contains($pesanHtml, 'Pesan Layanan Servis') && str_contains($pesanHtml, '_token'), 'Form /pelanggan/pesan terender dengan CSRF token');

// 5. Uji render area Staff terautentikasi + penolakan CSRF invalid
$_SESSION[Auth::ROLE_STAFF] = 2;
$_SESSION['staff_nama'] = 'Anjasmara';

ob_start();
$router->dispatch(new Request('GET', '/transaksi'));
$trxHtml = (string) ob_get_clean();
$assert(str_contains($trxHtml, 'Halaman Transaksi Aktif') && str_contains($trxHtml, 'INV-20250623-1'), 'Staff terautentikasi dapat membuka /transaksi');

$_SERVER['HTTP_ACCEPT'] = 'application/json';
ob_start();
$router->dispatch(new Request('POST', '/transaksi/tambah', [], ['_token' => 'token-palsu']));
$csrfDeny = (string) ob_get_clean();
$assert(str_contains($csrfDeny, 'CSRF'), 'CsrfMiddleware memblokir POST /transaksi/tambah tanpa token valid');
unset($_SERVER['HTTP_ACCEPT']);

// 6. Uji render area Admin terautentikasi + pastikan password tidak bocor di HTML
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
$router->dispatch(new Request('GET', '/admin/tampilan'));
$tampilanHtml = (string) ob_get_clean();
$assert(str_contains($tampilanHtml, 'Pengaturan Tampilan'), 'Halaman /admin/tampilan merender pengaturan profil');

// 7. Uji render laporan & invoice QR
ob_start();
$router->dispatch(new Request('GET', '/cetak/invoice', ['invoice' => 'INV-20250623-1']));
$invHtml = (string) ob_get_clean();
$assert(str_contains($invHtml, 'Kode Invoice:') && str_contains($invHtml, 'INV-20250623-1'), 'Halaman /cetak/invoice merender nota & QR code');

ob_start();
$router->dispatch(new Request('GET', '/cetak/laporan'));
$lapHtml = (string) ob_get_clean();
$assert(str_contains($lapHtml, 'INV-20250623-1'), 'Halaman /cetak/laporan merender tabel laporan');

echo "\nTotal gagal: {$failures}\n";
exit($failures > 0 ? 1 : 0);
