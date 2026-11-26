<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\GambarModel;
use App\Models\RiwayatModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;

final class HomeController
{
    private TampilanModel $tampilanModel;
    private GambarModel $gambarModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;
    private TransaksiModel $transaksiModel;
    private RiwayatModel $riwayatModel;

    public function __construct()
    {
        $this->tampilanModel = new TampilanModel();
        $this->gambarModel = new GambarModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->sparepartModel = new DaftarModel();
        $this->transaksiModel = new TransaksiModel();
        $this->riwayatModel = new RiwayatModel();
    }

    /**
     * Memeriksa apakah request saat ini datang melalui subdomain khusus Portal Admin/Staff.
     */
    public function isPortalSubdomain(?object $profil = null): bool
    {
        $profil ??= $this->tampilanModel->getProfile();
        $configuredHost = trim((string) ($profil->portal_host ?? ''));
        if ($configuredHost === '') {
            $configuredHost = trim((string) Config::get('app.portal_host', ''));
        }
        if ($configuredHost === '') {
            return false;
        }

        $currentHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $currentHost = preg_replace('/:\d+$/', '', $currentHost);
        $targetHost = strtolower(preg_replace('/:\d+$/', '', $configuredHost));

        return $currentHost !== '' && $currentHost === $targetHost;
    }

    private function ensurePelangganOrGuest(Request $request): bool
    {
        if ($request->query('guest') !== null) {
            Session::set('guest', true);
        }

        return Auth::check(Auth::ROLE_PELANGGAN) || (bool) Session::get('guest', false);
    }

    public function index(Request $request): void
    {
        $profil = $this->tampilanModel->getProfile();

        // Jika diakses lewat subdomain khusus portal Admin/Staff, arahkan otomatis ke portal
        if ($this->isPortalSubdomain($profil)) {
            if (Auth::check(Auth::ROLE_ADMIN)) {
                Response::redirect(url('/admin'));
            }
            if (Auth::check(Auth::ROLE_STAFF)) {
                Response::redirect(url('/transaksi'));
            }
            Response::redirect(url('/auth/staff'));
        }

        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        $isPelanggan = Auth::check(Auth::ROLE_PELANGGAN);
        $activeOrders = $isPelanggan
            ? $this->riwayatModel->getAktifByPelanggan((string) Auth::id(Auth::ROLE_PELANGGAN))
            : [];

        Response::html(View::render('pelanggan/utama', [
            'title' => 'Beranda',
            'profil' => $profil,
            'gambarList' => $this->gambarModel->all('urutan ASC, id ASC'),
            'serviceList' => $this->serviceModel->all('urutan ASC, id ASC'),
            'sparepartList' => $this->sparepartModel->getCatalog(),
            'activeOrders' => $activeOrders,
            'isGuest' => !$isPelanggan,
        ], 'layouts/pelanggan'));
    }

    public function status(Request $request): void
    {
        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        $invoice = trim((string) $request->input('invoice', ''));
        $profil = $this->tampilanModel->getProfile();

        if ($invoice === '') {
            Response::html(View::render('pelanggan/halaman_404', [
                'title' => 'Data Tidak Ditemukan',
                'profil' => $profil,
            ], 'layouts/pelanggan'));
            return;
        }

        $transaksi = $this->transaksiModel->find($invoice);
        if ($transaksi === null) {
            Response::html(View::render('pelanggan/halaman_404', [
                'title' => 'Data Tidak Ditemukan',
                'profil' => $profil,
                'invoice' => $invoice,
            ], 'layouts/pelanggan'));
            return;
        }

        Response::html(View::render('pelanggan/status', [
            'title' => 'Detail Pesanan - ' . $invoice,
            'profil' => $profil,
            'data' => $transaksi,
        ], 'layouts/pelanggan'));
    }

    public function serviceDetail(Request $request): void
    {
        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        $id = (int) $request->query('id', 0);
        $item = $id > 0 ? $this->serviceModel->find($id) : null;
        $profil = $this->tampilanModel->getProfile();

        if ($item === null) {
            Response::html(View::render('pelanggan/halaman_404', [
                'title' => 'Informasi Jasa Tidak Ditemukan',
                'profil' => $profil,
            ], 'layouts/pelanggan'));
            return;
        }

        Response::html(View::render('pelanggan/detail_jasa', [
            'title' => 'Detail Informasi Jasa',
            'profil' => $profil,
            'item' => $item,
            'isGuest' => !Auth::check(Auth::ROLE_PELANGGAN),
        ], 'layouts/pelanggan'));
    }

    public function sparepartDetail(Request $request): void
    {
        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        $id = (int) $request->query('id', 0);
        $item = $id > 0 ? $this->sparepartModel->find($id) : null;
        $profil = $this->tampilanModel->getProfile();

        if ($item === null) {
            Response::html(View::render('pelanggan/halaman_404', [
                'title' => 'Informasi Sparepart Tidak Ditemukan',
                'profil' => $profil,
            ], 'layouts/pelanggan'));
            return;
        }

        Response::html(View::render('pelanggan/detail_sparepart', [
            'title' => 'Detail Informasi Sparepart',
            'profil' => $profil,
            'item' => $item,
            'isGuest' => !Auth::check(Auth::ROLE_PELANGGAN),
        ], 'layouts/pelanggan'));
    }

    public function help(Request $request): void
    {
        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        Response::html(View::render('pelanggan/help', [
            'title' => 'Bantuan',
            'profil' => $this->tampilanModel->getProfile(),
        ], 'layouts/pelanggan'));
    }
}
