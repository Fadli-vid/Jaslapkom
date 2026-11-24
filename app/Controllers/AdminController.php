<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\AdminModel;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\GambarModel;
use App\Models\StaffModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;
use App\Services\AuthService;
use App\Services\UploadService;
use Throwable;

final class AdminController
{
    private AdminModel $adminModel;
    private StaffModel $staffModel;
    private DaftarModel $daftarModel;
    private DaftarServiceModel $serviceModel;
    private TampilanModel $tampilanModel;
    private GambarModel $gambarModel;
    private TransaksiModel $transaksiModel;
    private UploadService $uploadService;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->staffModel = new StaffModel();
        $this->daftarModel = new DaftarModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->tampilanModel = new TampilanModel();
        $this->gambarModel = new GambarModel();
        $this->transaksiModel = new TransaksiModel();
        $this->uploadService = new UploadService();
    }

    public function dashboard(Request $request): void
    {
        Response::html(View::render('admin/dashboard', [
            'title' => 'Dashboard Admin',
        ], 'layouts/admin'));
    }

    public function admins(Request $request): void
    {
        Response::html(View::render('admin/users', [
            'title' => 'Data Admin',
            'adminList' => $this->adminModel->all('id ASC'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/admin'));
    }

    public function storeAdmin(Request $request): void
    {
        $nama = trim((string) $request->input('nama', ''));
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($nama !== '' && $username !== '' && $password !== '') {
            $this->adminModel->create($nama, $username, AuthService::hashPassword($password));
            Session::flash('success', 'Admin baru berhasil ditambahkan.');
        }

        Response::redirect(url('/admin/users'));
    }

    public function updateAdmin(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $nama = trim((string) $request->input('nama', ''));
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($id > 0 && $nama !== '' && $username !== '') {
            $hash = $password !== '' ? AuthService::hashPassword($password) : null;
            $this->adminModel->updateProfile($id, $nama, $username, $hash);
            Session::flash('success', 'Data admin berhasil diperbarui.');
        }

        Response::redirect(url('/admin/users'));
    }

    public function destroyAdmin(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $this->adminModel->delete($id);
            Session::flash('success', 'Admin berhasil dihapus.');
        }

        Response::redirect(url('/admin/users'));
    }

    public function staffs(Request $request): void
    {
        Response::html(View::render('admin/staff', [
            'title' => 'Data Staff',
            'staffList' => $this->staffModel->all('id ASC'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/admin'));
    }

    public function storeStaff(Request $request): void
    {
        $nama = trim((string) $request->input('nama', ''));
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($nama !== '' && $username !== '' && $password !== '') {
            $this->staffModel->create($nama, $username, AuthService::hashPassword($password));
            Session::flash('success', 'Staff baru berhasil ditambahkan.');
        }

        Response::redirect(url('/admin/staff'));
    }

    public function updateStaff(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $nama = trim((string) $request->input('nama', ''));
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($id > 0 && $nama !== '' && $username !== '') {
            $hash = $password !== '' ? AuthService::hashPassword($password) : null;
            $this->staffModel->updateProfile($id, $nama, $username, $hash);
            Session::flash('success', 'Data staff berhasil diperbarui.');
        }

        Response::redirect(url('/admin/staff'));
    }

    public function destroyStaff(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $this->staffModel->delete($id);
            Session::flash('success', 'Staff berhasil dihapus.');
        }

        Response::redirect(url('/admin/staff'));
    }

    public function daftar(Request $request): void
    {
        Response::html(View::render('admin/daftar', [
            'title' => 'Daftar Hardware / Sparepart',
            'items' => $this->daftarModel->all('id ASC'),
            'success' => Session::flash('success'),
        ], 'layouts/admin'));
    }

    public function storeDaftar(Request $request): void
    {
        $nama = trim((string) $request->input('nama', ''));
        $harga = (int) $request->input('harga', 0);
        if ($nama !== '') {
            $this->daftarModel->create($nama, $harga);
            Session::flash('success', 'Item sparepart berhasil ditambahkan.');
        }

        Response::redirect(url('/admin/daftar'));
    }

    public function updateDaftar(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $nama = trim((string) $request->input('nama', ''));
        $harga = (int) $request->input('harga', 0);
        if ($id > 0 && $nama !== '') {
            $this->daftarModel->updateItem($id, $nama, $harga);
            Session::flash('success', 'Item sparepart berhasil diperbarui.');
        }

        Response::redirect(url('/admin/daftar'));
    }

    public function destroyDaftar(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $this->daftarModel->delete($id);
            Session::flash('success', 'Item sparepart berhasil dihapus.');
        }

        Response::redirect(url('/admin/daftar'));
    }

    public function daftarService(Request $request): void
    {
        Response::html(View::render('admin/daftar_service', [
            'title' => 'Daftar Jasa Service',
            'items' => $this->serviceModel->all('id ASC'),
            'success' => Session::flash('success'),
        ], 'layouts/admin'));
    }

    public function storeDaftarService(Request $request): void
    {
        $keterangan = trim((string) $request->input('keterangan', ''));
        $hargaJasa = (int) $request->input('harga_jasa', 0);
        if ($keterangan !== '') {
            $this->serviceModel->create($keterangan, $hargaJasa);
            Session::flash('success', 'Jasa service berhasil ditambahkan.');
        }

        Response::redirect(url('/admin/daftar-service'));
    }

    public function updateDaftarService(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $keterangan = trim((string) $request->input('keterangan', ''));
        $hargaJasa = (int) $request->input('harga_jasa', 0);
        if ($id > 0 && $keterangan !== '') {
            $this->serviceModel->updateItem($id, $keterangan, $hargaJasa);
            Session::flash('success', 'Jasa service berhasil diperbarui.');
        }

        Response::redirect(url('/admin/daftar-service'));
    }

    public function destroyDaftarService(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $this->serviceModel->delete($id);
            Session::flash('success', 'Jasa service berhasil dihapus.');
        }

        Response::redirect(url('/admin/daftar-service'));
    }

    public function tampilan(Request $request): void
    {
        Response::html(View::render('admin/tampilan', [
            'title' => 'Pengaturan Tampilan',
            'profil' => $this->tampilanModel->getProfile(),
            'success' => Session::flash('success'),
        ], 'layouts/admin'));
    }

    public function updateTampilan(Request $request): void
    {
        $id = (int) $request->input('id', 1);
        $field = (string) $request->input('field', '');
        $value = trim((string) $request->input('value', ''));

        if ($field !== '' && $this->tampilanModel->updateField($id, $field, $value)) {
            Session::flash('success', 'Pengaturan tampilan berhasil disimpan.');
        }

        Response::redirect(url('/admin/tampilan'));
    }

    public function gambar(Request $request): void
    {
        Response::html(View::render('admin/gambar', [
            'title' => 'Pengaturan Gambar Carousel',
            'gambarList' => $this->gambarModel->all('id ASC'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/admin'));
    }

    public function storeGambar(Request $request): void
    {
        try {
            $file = $_FILES['nama_gambar'] ?? [];
            $filename = $this->uploadService->uploadImage($file, BASE_PATH . '/gambar/halaman_utama');
            $this->gambarModel->create($filename);
            Session::flash('success', 'Gambar carousel berhasil diunggah.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        Response::redirect(url('/admin/gambar'));
    }

    public function destroyGambar(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $item = $this->gambarModel->find($id);
            if ($item !== null) {
                $this->uploadService->deleteImage((string) $item->nama_gambar, BASE_PATH . '/gambar/halaman_utama');
                $this->gambarModel->delete($id);
                Session::flash('success', 'Gambar berhasil dihapus.');
            }
        }

        Response::redirect(url('/admin/gambar'));
    }

    public function laporan(Request $request): void
    {
        Response::html(View::render('admin/laporan', [
            'title' => 'Laporan Transaksi',
            'laporanList' => $this->transaksiModel->all('tanggal_masuk DESC, invoice DESC'),
        ], 'layouts/admin'));
    }
}
