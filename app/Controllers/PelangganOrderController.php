<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\PelangganModel;
use App\Models\RiwayatModel;
use App\Models\TampilanModel;
use App\Services\AuthService;
use App\Services\OrderService;
use Throwable;

final class PelangganOrderController
{
    private TampilanModel $tampilanModel;
    private PelangganModel $pelangganModel;
    private RiwayatModel $riwayatModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;
    private OrderService $orderService;

    public function __construct()
    {
        $this->tampilanModel = new TampilanModel();
        $this->pelangganModel = new PelangganModel();
        $this->riwayatModel = new RiwayatModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->sparepartModel = new DaftarModel();
        $this->orderService = new OrderService();
    }

    public function index(Request $request): void
    {
        $idPelanggan = (string) Auth::id(Auth::ROLE_PELANGGAN);
        Response::html(View::render('pelanggan/pemesanan', [
            'title' => 'Daftar Pesanan Saya',
            'profil' => $this->tampilanModel->getProfile(),
            'orders' => $this->riwayatModel->getByPelanggan($idPelanggan),
            'success' => Session::flash('success'),
        ], 'layouts/pelanggan'));
    }

    public function createForm(Request $request): void
    {
        Response::html(View::render('pelanggan/pesan', [
            'title' => 'Pesan Layanan Servis',
            'profil' => $this->tampilanModel->getProfile(),
            'serviceList' => $this->serviceModel->all('id ASC'),
            'sparepartList' => $this->sparepartModel->all('id ASC'),
            'error' => Session::flash('error'),
            'success' => Session::flash('success'),
        ], 'layouts/pelanggan'));
    }

    public function store(Request $request): void
    {
        $idPelanggan = (string) Auth::id(Auth::ROLE_PELANGGAN);

        try {
            $invoice = $this->orderService->createOrder([
                'id_pelanggan' => $idPelanggan,
                'nama_barang' => (string) $request->input('nama_barang', ''),
                'keluhan' => (string) $request->input('keluhan', ''),
                'kelengkapan' => (string) $request->input('kelengkapan', ''),
                'keterangan' => (string) $request->input('keterangan', ''),
                'estimasi' => (string) $request->input('estimasi', ''),
                'status' => 'Menunggu',
                'jenis_layanan' => $request->input('jenis_layanan'),
                'jenis_sparepart' => $request->input('pilih_sparepart'),
                'biaya_tambah' => 0,
                'kode_diskon' => (string) $request->input('kode_diskon', ''),
            ]);

            Session::flash('success', "Pesanan berhasil dibuat dengan nomor invoice {$invoice}.");
            Response::redirect(url('/pelanggan/pesanan'));
        } catch (Throwable $e) {
            Session::flash('error', 'Terjadi kesalahan saat mengirim pesanan.');
            Response::redirect(url('/pelanggan/pesan'));
        }
    }

    public function profileForm(Request $request): void
    {
        $idPelanggan = (string) Auth::id(Auth::ROLE_PELANGGAN);
        $pelanggan = $this->pelangganModel->find($idPelanggan);

        Response::html(View::render('pelanggan/edit_profil', [
            'title' => 'Edit Profil Saya',
            'profil' => $this->tampilanModel->getProfile(),
            'pelanggan' => $pelanggan,
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/pelanggan'));
    }

    public function updateProfile(Request $request): void
    {
        $idPelanggan = (string) Auth::id(Auth::ROLE_PELANGGAN);
        $nama = trim((string) $request->input('nama', ''));
        $alamat = trim((string) $request->input('alamat', ''));
        $noHp = trim((string) $request->input('no_hp', ''));
        $newPassword = (string) $request->input('password', '');

        if ($nama === '' || $alamat === '' || $noHp === '') {
            Session::flash('error', 'Nama, alamat, dan nomor HP wajib diisi.');
            Response::redirect(url('/pelanggan/profil'));
        }

        $passwordHash = $newPassword !== '' ? AuthService::hashPassword($newPassword) : null;
        $this->pelangganModel->updateProfile($idPelanggan, $nama, $alamat, $noHp, $passwordHash);
        Session::set('pelanggan_nama', $nama);

        Session::flash('success', 'Profil berhasil diperbarui.');
        Response::redirect(url('/pelanggan/profil'));
    }
}
