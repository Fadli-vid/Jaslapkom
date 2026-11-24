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
use App\Models\GambarModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;

final class HomeController
{
    private TampilanModel $tampilanModel;
    private GambarModel $gambarModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;
    private TransaksiModel $transaksiModel;

    public function __construct()
    {
        $this->tampilanModel = new TampilanModel();
        $this->gambarModel = new GambarModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->sparepartModel = new DaftarModel();
        $this->transaksiModel = new TransaksiModel();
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
        if (!$this->ensurePelangganOrGuest($request)) {
            Response::redirect(url('/auth/user'));
        }

        Response::html(View::render('pelanggan/utama', [
            'title' => 'Halaman Utama Pelanggan',
            'profil' => $this->tampilanModel->getProfile(),
            'gambarList' => $this->gambarModel->all('id ASC'),
            'serviceList' => $this->serviceModel->all('id ASC'),
            'sparepartList' => $this->sparepartModel->all('id ASC'),
            'isGuest' => !Auth::check(Auth::ROLE_PELANGGAN),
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
            'title' => 'Status Servis - ' . $invoice,
            'profil' => $profil,
            'data' => $transaksi,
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
