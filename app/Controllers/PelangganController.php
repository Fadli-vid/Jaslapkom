<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\PelangganModel;
use App\Models\RiwayatModel;
use App\Services\AuthService;

final class PelangganController
{
    private PelangganModel $pelangganModel;
    private RiwayatModel $riwayatModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
        $this->riwayatModel = new RiwayatModel();
    }

    public function index(Request $request): void
    {
        Response::html(View::render('transaksi/pelanggan', [
            'title' => 'Data Pelanggan',
            'pelangganList' => $this->pelangganModel->all('nama ASC'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/staff'));
    }

    public function store(Request $request): void
    {
        $id = trim((string) $request->input('id_pelanggan', ''));
        $nama = trim((string) $request->input('nama', ''));
        $alamat = trim((string) $request->input('alamat', ''));
        $noHp = trim((string) $request->input('no_hp', ''));
        $password = (string) $request->input('password', '');

        if ($id === '' || $nama === '' || $password === '') {
            Session::flash('error', 'ID Pelanggan, nama, dan password wajib diisi.');
            Response::redirect(url('/transaksi/pelanggan'));
        }

        if ($this->pelangganModel->find($id) !== null) {
            Session::flash('error', "ID Pelanggan '{$id}' sudah terdaftar.");
            Response::redirect(url('/transaksi/pelanggan'));
        }

        $this->pelangganModel->create($id, $nama, $alamat, $noHp, AuthService::hashPassword($password));
        Session::flash('success', "Pelanggan '{$nama}' berhasil ditambahkan.");
        Response::redirect(url('/transaksi/pelanggan'));
    }

    public function update(Request $request): void
    {
        $id = trim((string) $request->input('id_pelanggan', ''));
        $nama = trim((string) $request->input('nama', ''));
        $alamat = trim((string) $request->input('alamat', ''));
        $noHp = trim((string) $request->input('no_hp', ''));
        $password = (string) $request->input('password', '');

        if ($id !== '' && $nama !== '') {
            $hash = $password !== '' ? AuthService::hashPassword($password) : null;
            $this->pelangganModel->updateProfile($id, $nama, $alamat, $noHp, $hash);
            Session::flash('success', "Data pelanggan '{$nama}' berhasil diperbarui.");
        }

        Response::redirect(url('/transaksi/pelanggan'));
    }

    public function destroy(Request $request): void
    {
        $id = trim((string) $request->input('id_pelanggan', ''));
        if ($id !== '') {
            $this->pelangganModel->deleteWithHistory($id);
            Session::flash('success', 'Data pelanggan berhasil dihapus.');
        }

        Response::redirect(url('/transaksi/pelanggan'));
    }

    public function riwayat(Request $request): void
    {
        $id = trim((string) $request->query('id_pelanggan', ''));
        $pelanggan = $id !== '' ? $this->pelangganModel->find($id) : null;

        Response::html(View::render('transaksi/riwayat', [
            'title' => 'Riwayat Servis Pelanggan',
            'pelanggan' => $pelanggan,
            'riwayatList' => $id !== '' ? $this->riwayatModel->getByPelanggan($id) : [],
        ], 'layouts/staff'));
    }
}
