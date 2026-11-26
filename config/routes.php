<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\PelangganController;
use App\Controllers\PelangganOrderController;
use App\Controllers\ReportController;
use App\Controllers\TransaksiController;
use App\Core\Auth;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\DemoModeMiddleware;

return static function (Router $router): void {
    $csrf = new CsrfMiddleware();
    $demoUser = new DemoModeMiddleware('/');
    $demoStaff = new DemoModeMiddleware('/transaksi');
    $demoAdmin = new DemoModeMiddleware('/admin');
    $pelangganOnly = new AuthMiddleware(Auth::ROLE_PELANGGAN, '/auth/user');
    $staffOnly = new AuthMiddleware(Auth::ROLE_STAFF, '/auth/staff');
    $adminOnly = new AuthMiddleware(Auth::ROLE_ADMIN, '/auth/staff');
    $anyAuthenticated = new AuthMiddleware([Auth::ROLE_PELANGGAN, Auth::ROLE_STAFF, Auth::ROLE_ADMIN], '/auth/user');
    $staffOrAdmin = new AuthMiddleware([Auth::ROLE_STAFF, Auth::ROLE_ADMIN], '/auth/staff');

    // Publik & Pelanggan Umum
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/status', [HomeController::class, 'status']);
    $router->post('/status', [HomeController::class, 'status'], [$csrf]);
    $router->get('/jasa/detail', [HomeController::class, 'serviceDetail']);
    $router->get('/sparepart/detail', [HomeController::class, 'sparepartDetail']);
    $router->get('/bantuan', [HomeController::class, 'help']);

    // Autentikasi
    $router->get('/auth/user', [AuthController::class, 'showUserLogin']);
    $router->post('/auth/user', [AuthController::class, 'userLogin'], [$csrf]);
    $router->get('/auth/register', [AuthController::class, 'showUserRegister']);
    $router->post('/auth/user/register', [AuthController::class, 'registerPelanggan'], [$csrf, new DemoModeMiddleware('/auth/register')]);
    $router->get('/auth/staff', [AuthController::class, 'showStaffLogin']);
    $router->post('/auth/staff', [AuthController::class, 'staffLogin'], [$csrf]);
    $router->get('/auth/logout', [AuthController::class, 'logout']);
    $router->post('/auth/logout', [AuthController::class, 'logout'], [$csrf]);

    // Fitur Pelanggan Login (Reservasi Service, Riwayat Selesai, Edit Profil)
    $router->get('/pelanggan/pesanan', [PelangganOrderController::class, 'index'], [$pelangganOnly]);
    $router->get('/pelanggan/riwayat', [PelangganOrderController::class, 'index'], [$pelangganOnly]);
    $router->get('/pelanggan/pesan', [PelangganOrderController::class, 'createForm'], [$pelangganOnly]);
    $router->post('/pelanggan/pesan', [PelangganOrderController::class, 'store'], [$pelangganOnly, $csrf, $demoUser]);
    $router->get('/pelanggan/profil', [PelangganOrderController::class, 'profileForm'], [$pelangganOnly]);
    $router->post('/pelanggan/profil', [PelangganOrderController::class, 'updateProfile'], [$pelangganOnly, $csrf, $demoUser]);

    // Area Staff / Transaksi
    $router->get('/transaksi', [TransaksiController::class, 'index'], [$staffOnly]);
    $router->get('/transaksi/selesai', [TransaksiController::class, 'selesai'], [$staffOnly]);
    $router->get('/transaksi/detail', [TransaksiController::class, 'detail'], [$staffOnly]);
    $router->get('/transaksi/detail-selesai', [TransaksiController::class, 'detailSelesai'], [$staffOnly]);
    $router->post('/transaksi/tambah', [TransaksiController::class, 'store'], [$staffOnly, $csrf, $demoStaff]);
    $router->post('/transaksi/update', [TransaksiController::class, 'update'], [$staffOnly, $csrf, $demoStaff]);
    $router->post('/transaksi/ambil', [TransaksiController::class, 'take'], [$staffOnly, $csrf, $demoStaff]);
    $router->post('/transaksi/hapus', [TransaksiController::class, 'destroy'], [$staffOnly, $csrf, $demoStaff]);

    $router->get('/transaksi/pelanggan', [PelangganController::class, 'index'], [$staffOnly]);
    $router->post('/transaksi/pelanggan/tambah', [PelangganController::class, 'store'], [$staffOnly, $csrf, $demoStaff]);
    $router->post('/transaksi/pelanggan/edit', [PelangganController::class, 'update'], [$staffOnly, $csrf, $demoStaff]);
    $router->post('/transaksi/pelanggan/hapus', [PelangganController::class, 'destroy'], [$staffOnly, $csrf, $demoStaff]);
    $router->get('/transaksi/riwayat', [PelangganController::class, 'riwayat'], [$staffOnly]);

    // Area Admin
    $router->get('/admin', [AdminController::class, 'dashboard'], [$adminOnly]);
    $router->get('/admin/users', [AdminController::class, 'admins'], [$adminOnly]);
    $router->post('/admin/users/tambah', [AdminController::class, 'storeAdmin'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/users/edit', [AdminController::class, 'updateAdmin'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/users/hapus', [AdminController::class, 'destroyAdmin'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/staff', [AdminController::class, 'staffs'], [$adminOnly]);
    $router->post('/admin/staff/tambah', [AdminController::class, 'storeStaff'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/staff/edit', [AdminController::class, 'updateStaff'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/staff/hapus', [AdminController::class, 'destroyStaff'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/daftar', [AdminController::class, 'daftar'], [$adminOnly]);
    $router->post('/admin/daftar/tambah', [AdminController::class, 'storeDaftar'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar/edit', [AdminController::class, 'updateDaftar'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar/urut', [AdminController::class, 'reorderDaftar'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar/hapus', [AdminController::class, 'destroyDaftar'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/daftar-service', [AdminController::class, 'daftarService'], [$adminOnly]);
    $router->post('/admin/daftar-service/tambah', [AdminController::class, 'storeDaftarService'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar-service/edit', [AdminController::class, 'updateDaftarService'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar-service/urut', [AdminController::class, 'reorderDaftarService'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/daftar-service/hapus', [AdminController::class, 'destroyDaftarService'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/tampilan', [AdminController::class, 'tampilan'], [$adminOnly]);
    $router->post('/admin/tampilan/update', [AdminController::class, 'updateTampilan'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/gambar', [AdminController::class, 'gambar'], [$adminOnly]);
    $router->post('/admin/gambar/tambah', [AdminController::class, 'storeGambar'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/gambar/urut', [AdminController::class, 'reorderGambar'], [$adminOnly, $csrf, $demoAdmin]);
    $router->post('/admin/gambar/hapus', [AdminController::class, 'destroyGambar'], [$adminOnly, $csrf, $demoAdmin]);

    $router->get('/admin/laporan', [AdminController::class, 'laporan'], [$adminOnly]);

    // Cetak & Export (Nota tanpa QR + Laporan)
    $router->get('/cetak/invoice', [ReportController::class, 'invoice']);
    $router->get('/cetak/laporan', [ReportController::class, 'laporan'], [$staffOrAdmin]);
    $router->post('/cetak/laporan', [ReportController::class, 'laporan'], [$staffOrAdmin, $csrf]);
    $router->get('/cetak/transaksi', [ReportController::class, 'transaksi'], [$staffOrAdmin]);
    $router->post('/cetak/transaksi', [ReportController::class, 'transaksi'], [$staffOrAdmin, $csrf]);
    $router->get('/cetak/excel-laporan', [ReportController::class, 'excelLaporan'], [$staffOrAdmin]);
    $router->get('/cetak/excel-transaksi', [ReportController::class, 'excelTransaksi'], [$staffOrAdmin]);
};
