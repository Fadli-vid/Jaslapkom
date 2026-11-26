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
    private const DEFAULT_SPAREPART_IMG = 'sparepart_default.png';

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
            'stats' => $this->transaksiModel->getSummaryStats(),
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
            'items' => $this->daftarModel->getCatalog(),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/admin'));
    }

    public function storeDaftar(Request $request): void
    {
        $nama = trim((string) $request->input('nama', ''));
        $harga = max(0, (int) $request->input('harga', 0));
        $deskripsi = trim((string) $request->input('deskripsi', ''));
        $estimasi = trim((string) $request->input('estimasi_pengerjaan', '1–2 hari kerja'));
        $gambarMode = (string) $request->input('gambar_mode', 'file');
        $gambarUrl = trim((string) $request->input('gambar_url', ''));

        if ($nama === '') {
            Session::flash('error', 'Nama sparepart wajib diisi.');
            Response::redirect(url('/admin/daftar'));
        }

        $gambar = self::DEFAULT_SPAREPART_IMG;
        if ($gambarMode === 'url' && $gambarUrl !== '') {
            try {
                $gambar = $this->uploadService->validateImageUrl($gambarUrl);
            } catch (Throwable $e) {
                Session::flash('error', 'Link foto sparepart tidak valid: ' . $e->getMessage());
                Response::redirect(url('/admin/daftar'));
            }
        } else {
            $file = $_FILES['gambar'] ?? null;
            if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                try {
                    $gambar = $this->uploadService->uploadImage($file, BASE_PATH . '/gambar/ui', 'part_');
                } catch (Throwable $e) {
                    Session::flash('error', 'Upload foto sparepart gagal: ' . $e->getMessage());
                    Response::redirect(url('/admin/daftar'));
                }
            } elseif ($gambarUrl !== '') {
                try {
                    $gambar = $this->uploadService->validateImageUrl($gambarUrl);
                } catch (Throwable $e) {
                    Session::flash('error', 'Link foto sparepart tidak valid: ' . $e->getMessage());
                    Response::redirect(url('/admin/daftar'));
                }
            }
        }

        $this->daftarModel->create($nama, $harga, $deskripsi !== '' ? $deskripsi : null, $estimasi, $gambar);
        Session::flash('success', 'Item sparepart berhasil ditambahkan.');
        Response::redirect(url('/admin/daftar'));
    }

    public function updateDaftar(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $nama = trim((string) $request->input('nama', ''));
        $harga = max(0, (int) $request->input('harga', 0));
        $deskripsi = trim((string) $request->input('deskripsi', ''));
        $estimasi = trim((string) $request->input('estimasi_pengerjaan', ''));
        $gambarMode = (string) $request->input('gambar_mode', 'file');
        $gambarUrl = trim((string) $request->input('gambar_url', ''));

        if ($id <= 0 || $nama === '') {
            Response::redirect(url('/admin/daftar'));
        }

        $existing = $this->daftarModel->find($id);
        $newGambar = null;
        $file = $_FILES['gambar'] ?? null;

        if ($gambarMode === 'url') {
            if ($gambarUrl !== '') {
                try {
                    $newGambar = $this->uploadService->validateImageUrl($gambarUrl);
                    if (
                        $existing !== null
                        && !empty($existing->gambar)
                        && $existing->gambar !== self::DEFAULT_SPAREPART_IMG
                        && !is_external_url((string) $existing->gambar)
                    ) {
                        $this->uploadService->deleteImage((string) $existing->gambar, BASE_PATH . '/gambar/ui');
                    }
                } catch (Throwable $e) {
                    Session::flash('error', 'Link foto baru tidak valid: ' . $e->getMessage());
                    Response::redirect(url('/admin/daftar'));
                }
            }
        } elseif (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $newGambar = $this->uploadService->uploadImage($file, BASE_PATH . '/gambar/ui', 'part_');
                if (
                    $existing !== null
                    && !empty($existing->gambar)
                    && $existing->gambar !== self::DEFAULT_SPAREPART_IMG
                    && !is_external_url((string) $existing->gambar)
                ) {
                    $this->uploadService->deleteImage((string) $existing->gambar, BASE_PATH . '/gambar/ui');
                }
            } catch (Throwable $e) {
                Session::flash('error', 'Upload foto baru gagal: ' . $e->getMessage());
                Response::redirect(url('/admin/daftar'));
            }
        }

        $this->daftarModel->updateItem(
            $id,
            $nama,
            $harga,
            $deskripsi,
            $estimasi !== '' ? $estimasi : '1–2 hari kerja',
            $newGambar
        );
        Session::flash('success', 'Item sparepart berhasil diperbarui.');
        Response::redirect(url('/admin/daftar'));
    }

    public function destroyDaftar(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        if ($id > 0) {
            $existing = $this->daftarModel->find($id);
            if (
                $existing !== null
                && !empty($existing->gambar)
                && $existing->gambar !== self::DEFAULT_SPAREPART_IMG
                && !is_external_url((string) $existing->gambar)
            ) {
                $this->uploadService->deleteImage((string) $existing->gambar, BASE_PATH . '/gambar/ui');
            }
            $this->daftarModel->delete($id);
            Session::flash('success', 'Item sparepart berhasil dihapus.');
        }

        Response::redirect(url('/admin/daftar'));
    }

    public function daftarService(Request $request): void
    {
        Response::html(View::render('admin/daftar_service', [
            'title' => 'Daftar Jasa Service',
            'items' => $this->serviceModel->all('urutan ASC, id ASC'),
            'iconPresets' => DaftarServiceModel::ICON_PRESETS,
            'success' => Session::flash('success'),
        ], 'layouts/admin'));
    }

    public function reorderDaftar(Request $request): void
    {
        $this->handleReorder($request, $this->daftarModel, '/admin/daftar', "nama IS NOT NULL AND TRIM(nama) != '' AND TRIM(nama) != '-'");
    }

    public function reorderDaftarService(Request $request): void
    {
        $this->handleReorder($request, $this->serviceModel, '/admin/daftar-service');
    }

    public function storeDaftarService(Request $request): void
    {
        $keterangan = trim((string) $request->input('keterangan', ''));
        $hargaJasa = max(0, (int) $request->input('harga_jasa', 0));
        $deskripsi = trim((string) $request->input('deskripsi', ''));
        $estimasi = trim((string) $request->input('estimasi_pengerjaan', '1–3 hari kerja'));
        $icon = service_icon_class((string) $request->input('icon', DaftarServiceModel::DEFAULT_ICON));

        if ($keterangan !== '') {
            $this->serviceModel->create($keterangan, $hargaJasa, $deskripsi !== '' ? $deskripsi : null, $estimasi, $icon);
            Session::flash('success', 'Jasa service berhasil ditambahkan.');
        }

        Response::redirect(url('/admin/daftar-service'));
    }

    public function updateDaftarService(Request $request): void
    {
        $id = (int) $request->input('id', 0);
        $keterangan = trim((string) $request->input('keterangan', ''));
        $hargaJasa = max(0, (int) $request->input('harga_jasa', 0));
        $deskripsi = trim((string) $request->input('deskripsi', ''));
        $estimasi = trim((string) $request->input('estimasi_pengerjaan', '1–3 hari kerja'));
        $icon = service_icon_class((string) $request->input('icon', DaftarServiceModel::DEFAULT_ICON));

        if ($id > 0 && $keterangan !== '') {
            $this->serviceModel->updateItem($id, $keterangan, $hargaJasa, $deskripsi, $estimasi, $icon);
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
            'title' => 'Pengaturan Tampilan & Sistem',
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
            Session::flash('success', 'Pengaturan berhasil disimpan.');
        }

        Response::redirect(url('/admin/tampilan'));
    }

    public function gambar(Request $request): void
    {
        Response::html(View::render('admin/gambar', [
            'title' => 'Pengaturan Gambar Carousel',
            'gambarList' => $this->gambarModel->all('urutan ASC, id ASC'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/admin'));
    }

    public function reorderGambar(Request $request): void
    {
        $this->handleReorder($request, $this->gambarModel, '/admin/gambar');
    }

    private function handleReorder(Request $request, \App\Models\BaseModel $model, string $redirectPath, string $extraWhere = ''): void
    {
        $orderRaw = $request->input('order');
        if (is_string($orderRaw) && $orderRaw !== '') {
            $decoded = json_decode($orderRaw, true);
            if (is_array($decoded)) {
                $model->saveOrder(array_map('intval', $decoded));
                Response::json(['ok' => true]);
                return;
            }
        }

        $id = (int) $request->input('id', 0);
        $direction = (string) $request->input('direction', 'up');
        if ($id > 0 && in_array($direction, ['up', 'down'], true)) {
            $model->moveOrder($id, $direction, $extraWhere);
        }

        Response::redirect(url($redirectPath));
    }

    public function storeGambar(Request $request): void
    {
        try {
            $mode = (string) $request->input('gambar_mode', 'file');
            $gambarUrl = trim((string) $request->input('gambar_url', ''));

            if ($mode === 'url') {
                $validUrl = $this->uploadService->validateImageUrl($gambarUrl);
                $this->gambarModel->create($validUrl);
                Session::flash('success', 'Banner dari link gambar (URL) berhasil ditambahkan (auto-fit rasio 11:3).');
            } else {
                $file = $_FILES['nama_gambar'] ?? [];
                $dir = BASE_PATH . '/gambar/halaman_utama';
                $filename = $this->uploadService->uploadImage($file, $dir, 'banner_');
                $this->gambarModel->create($filename);

                $ratioInfo = $this->uploadService->inspectAspectRatio($dir . '/' . $filename, 11 / 3, 0.25);
                if (!$ratioInfo['is_close'] && $ratioInfo['width'] > 0) {
                    Session::flash(
                        'success',
                        "Banner berhasil diunggah ({$ratioInfo['width']}×{$ratioInfo['height']} px). Catatan: rasio berbeda dari standar 11:3 sehingga akan disesuaikan otomatis (auto-fit cover)."
                    );
                } else {
                    Session::flash('success', 'Gambar carousel berhasil diunggah dengan rasio optimal 11:3.');
                }
            }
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
                if (!is_external_url((string) $item->nama_gambar)) {
                    $this->uploadService->deleteImage((string) $item->nama_gambar, BASE_PATH . '/gambar/halaman_utama');
                }
                $this->gambarModel->delete($id);
                Session::flash('success', 'Gambar berhasil dihapus.');
            }
        }

        Response::redirect(url('/admin/gambar'));
    }

    public function laporan(Request $request): void
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $items = $this->transaksiModel->getFiltered($statusFilter !== '' ? $statusFilter : null);
        $totalBiaya = 0;
        foreach ($items as $row) {
            $totalBiaya += (int) $row->biaya;
        }

        Response::html(View::render('admin/laporan', [
            'title' => 'Laporan Transaksi',
            'laporanList' => $items,
            'statusFilter' => $statusFilter,
            'totalBiaya' => $totalBiaya,
            'stats' => $this->transaksiModel->getSummaryStats(),
        ], 'layouts/admin'));
    }
}
