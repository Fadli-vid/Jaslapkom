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

return static function (Router $router): void {
    $csrf = new CsrfMiddleware();
    $pelangganOnly = new AuthMiddleware(Auth::ROLE_PELANGGAN, '/auth/user');
    $staffOnly = new AuthMiddleware(Auth::ROLE_STAFF, '/auth/staff');
    $adminOnly = new AuthMiddleware(Auth::ROLE_ADMIN, '/auth/staff');
    $anyAuthenticated = new AuthMiddleware([Auth::ROLE_PELANGGAN, Auth::ROLE_STAFF, Auth::ROLE_ADMIN], '/auth/user');
    $staffOrAdmin = new AuthMiddleware([Auth::ROLE_STAFF, Auth::ROLE_ADMIN], '/auth/staff');

    // Publik & Pelanggan Umum
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/status', [HomeController::class, 'status']);
    $router->post('/status', [HomeController::class, 'status'], [$csrf]);
    $router->get('/bantuan', [HomeController::class, 'help']);

    // Autentikasi
    $router->get('/auth/user', [AuthController::class, 'showUserLogin']);
    $router->post('/auth/user', [AuthController::class, 'userLogin'], [$csrf]);
    $router->post('/auth/user/register', [AuthController::class, 'registerPelanggan'], [$csrf]);
    $router->get('/auth/staff', [AuthController::class, 'showStaffLogin']);
    $router->post('/auth/staff', [AuthController::class, 'staffLogin'], [$csrf]);
    $router->get('/auth/logout', [AuthController::class, 'logout']);
    $router->post('/auth/logout', [AuthController::class, 'logout'], [$csrf]);

    // Fitur Pelanggan Login
    $router->get('/pelanggan/pesanan', [PelangganOrderController::class, 'index'], [$pelangganOnly]);
    $router->get('/pelanggan/pesan', [PelangganOrderController::class, 'createForm'], [$pelangganOnly]);
    $router->post('/pelanggan/pesan', [PelangganOrderController::class, 'store'], [$pelangganOnly, $csrf]);
    $router->get('/pelanggan/profil', [PelangganOrderController::class, 'profileForm'], [$pelangganOnly]);
    $router->post('/pelanggan/profil', [PelangganOrderController::class, 'updateProfile'], [$pelangganOnly, $csrf]);

    // Area Staff / Transaksi
    $router->get('/transaksi', [TransaksiController::class, 'index'], [$staffOnly]);
    $router->get('/transaksi/selesai', [TransaksiController::class, 'selesai'], [$staffOnly]);
    $router->get('/transaksi/detail', [TransaksiController::class, 'detail'], [$staffOnly]);
    $router->get('/transaksi/detail-selesai', [TransaksiController::class, 'detailSelesai'], [$staffOnly]);
    $router->post('/transaksi/tambah', [TransaksiController::class, 'store'], [$staffOnly, $csrf]);
    $router->post('/transaksi/update', [TransaksiController::class, 'update'], [$staffOnly, $csrf]);
    $router->post('/transaksi/ambil', [TransaksiController::class, 'take'], [$staffOnly, $csrf]);
    $router->post('/transaksi/hapus', [TransaksiController::class, 'destroy'], [$staffOnly, $csrf]);

    $router->get('/transaksi/pelanggan', [PelangganController::class, 'index'], [$staffOnly]);
    $router->post('/transaksi/pelanggan/tambah', [PelangganController::class, 'store'], [$staffOnly, $csrf]);
    $router->post('/transaksi/pelanggan/edit', [PelangganController::class, 'update'], [$staffOnly, $csrf]);
    $router->post('/transaksi/pelanggan/hapus', [PelangganController::class, 'destroy'], [$staffOnly, $csrf]);
    $router->get('/transaksi/riwayat', [PelangganController::class, 'riwayat'], [$staffOnly]);

    // Area Admin
    $router->get('/admin', [AdminController::class, 'dashboard'], [$adminOnly]);
    $router->get('/admin/users', [AdminController::class, 'admins'], [$adminOnly]);
    $router->post('/admin/users/tambah', [AdminController::class, 'storeAdmin'], [$adminOnly, $csrf]);
    $router->post('/admin/users/edit', [AdminController::class, 'updateAdmin'], [$adminOnly, $csrf]);
    $router->post('/admin/users/hapus', [AdminController::class, 'destroyAdmin'], [$adminOnly, $csrf]);

    $router->get('/admin/staff', [AdminController::class, 'staffs'], [$adminOnly]);
    $router->post('/admin/staff/tambah', [AdminController::class, 'storeStaff'], [$adminOnly, $csrf]);
    $router->post('/admin/staff/edit', [AdminController::class, 'updateStaff'], [$adminOnly, $csrf]);
    $router->post('/admin/staff/hapus', [AdminController::class, 'destroyStaff'], [$adminOnly, $csrf]);

    $router->get('/admin/daftar', [AdminController::class, 'daftar'], [$adminOnly]);
    $router->post('/admin/daftar/tambah', [AdminController::class, 'storeDaftar'], [$adminOnly, $csrf]);
    $router->post('/admin/daftar/edit', [AdminController::class, 'updateDaftar'], [$adminOnly, $csrf]);
    $router->post('/admin/daftar/hapus', [AdminController::class, 'destroyDaftar'], [$adminOnly, $csrf]);

    $router->get('/admin/daftar-service', [AdminController::class, 'daftarService'], [$adminOnly]);
    $router->post('/admin/daftar-service/tambah', [AdminController::class, 'storeDaftarService'], [$adminOnly, $csrf]);
    $router->post('/admin/daftar-service/edit', [AdminController::class, 'updateDaftarService'], [$adminOnly, $csrf]);
    $router->post('/admin/daftar-service/hapus', [AdminController::class, 'destroyDaftarService'], [$adminOnly, $csrf]);

    $router->get('/admin/tampilan', [AdminController::class, 'tampilan'], [$adminOnly]);
    $router->post('/admin/tampilan/update', [AdminController::class, 'updateTampilan'], [$adminOnly, $csrf]);

    $router->get('/admin/gambar', [AdminController::class, 'gambar'], [$adminOnly]);
    $router->post('/admin/gambar/tambah', [AdminController::class, 'storeGambar'], [$adminOnly, $csrf]);
    $router->post('/admin/gambar/hapus', [AdminController::class, 'destroyGambar'], [$adminOnly, $csrf]);

    $router->get('/admin/laporan', [AdminController::class, 'laporan'], [$adminOnly]);

    // Cetak & Export (pakai prefix /cetak agar tidak bentrok dengan folder legacy report/)
    $router->get('/cetak/invoice', [ReportController::class, 'invoice'], [$anyAuthenticated]);
    $router->get('/cetak/laporan', [ReportController::class, 'laporan'], [$staffOrAdmin]);
    $router->post('/cetak/laporan', [ReportController::class, 'laporan'], [$staffOrAdmin, $csrf]);
    $router->get('/cetak/transaksi', [ReportController::class, 'transaksi'], [$staffOrAdmin]);
    $router->post('/cetak/transaksi', [ReportController::class, 'transaksi'], [$staffOrAdmin, $csrf]);
    $router->get('/cetak/excel-laporan', [ReportController::class, 'excelLaporan'], [$staffOrAdmin]);
    $router->get('/cetak/excel-transaksi', [ReportController::class, 'excelTransaksi'], [$staffOrAdmin]);
};
