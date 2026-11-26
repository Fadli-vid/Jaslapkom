<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;
use App\Services\OrderService;
use InvalidArgumentException;
use Throwable;

final class TransaksiController
{
    private TransaksiModel $transaksiModel;
    private PelangganModel $pelangganModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;
    private OrderService $orderService;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->pelangganModel = new PelangganModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->sparepartModel = new DaftarModel();
        $this->orderService = new OrderService();
    }

    public function index(Request $request): void
    {
        $statusFilter = trim((string) $request->query('status', ''));
        if (!in_array($statusFilter, TransaksiModel::ACTIVE_STATUSES, true)) {
            $statusFilter = '';
        }

        Response::html(View::render('transaksi/index', [
            'title' => 'Data Transaksi Aktif',
            'transaksiList' => $this->transaksiModel->getAktif($statusFilter !== '' ? $statusFilter : null),
            'statusFilter' => $statusFilter,
            'stats' => $this->transaksiModel->getSummaryStats(),
            'pelangganList' => $this->pelangganModel->all('nama ASC'),
            'serviceList' => $this->serviceModel->all('urutan ASC, id ASC'),
            'sparepartList' => $this->sparepartModel->getCatalog(),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'layouts/staff'));
    }

    public function selesai(Request $request): void
    {
        Response::html(View::render('transaksi/selesai', [
            'title' => 'Data Transaksi Selesai',
            'transaksiList' => $this->transaksiModel->getSelesai(),
            'pelangganList' => $this->pelangganModel->all('nama ASC'),
            'serviceList' => $this->serviceModel->all('urutan ASC, id ASC'),
            'sparepartList' => $this->sparepartModel->getCatalog(),
        ], 'layouts/staff'));
    }

    public function detail(Request $request): void
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $data = $invoice !== '' ? $this->transaksiModel->findDetailWithCatalog($invoice) : null;
        if ($data === null) {
            Session::flash('error', "Invoice '{$invoice}' tidak ditemukan.");
            Response::redirect(url('/transaksi'));
        }

        Response::html(View::render('transaksi/detail', [
            'title' => 'Detail Transaksi - ' . $invoice,
            'data' => $data,
            'isFinished' => false,
        ], 'layouts/staff'));
    }

    public function detailSelesai(Request $request): void
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $data = $invoice !== '' ? $this->transaksiModel->findDetailWithCatalog($invoice) : null;
        if ($data === null) {
            Session::flash('error', "Invoice '{$invoice}' tidak ditemukan.");
            Response::redirect(url('/transaksi/selesai'));
        }

        Response::html(View::render('transaksi/detail', [
            'title' => 'Detail Transaksi Selesai - ' . $invoice,
            'data' => $data,
            'isFinished' => true,
        ], 'layouts/staff'));
    }

    public function store(Request $request): void
    {
        try {
            $invoice = $this->orderService->createOrder([
                'id_pelanggan' => (string) $request->input('pilih_pelanggan', ''),
                'nama_barang' => (string) $request->input('nama_barang', ''),
                'keluhan' => (string) $request->input('keluhan', ''),
                'kelengkapan' => (string) $request->input('kelengkapan', ''),
                'keterangan' => (string) $request->input('keterangan', ''),
                'estimasi' => (string) $request->input('estimasi', ''),
                'status' => TransaksiModel::STATUS_MENUNGGU,
                'jenis_layanan' => $request->input('jenis_layanan'),
                'jenis_sparepart' => $request->input('pilih_sparepart'),
                'biaya_tambah' => (int) $request->input('biaya_tambahan', 0),
            ]);

            Session::flash('success', "Transaksi {$invoice} berhasil ditambahkan.");
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambahkan transaksi: ' . $e->getMessage());
        }

        Response::redirect(url('/transaksi'));
    }

    public function update(Request $request): void
    {
        $invoice = trim((string) $request->input('invoice', ''));
        $status = trim((string) $request->input('status', ''));
        $biayaDasar = (int) $request->input('biaya', 0);
        $biayaTambah = (int) $request->input('biaya_tambah', 0);
        $keterangan = trim((string) $request->input('keterangan', ''));
        $estimasi = trim((string) $request->input('estimasi', ''));

        if ($invoice !== '') {
            try {
                $this->orderService->updateProgress($invoice, $status, $biayaDasar, $biayaTambah, $keterangan, $estimasi);
                Session::flash('success', "Transaksi {$invoice} berhasil diperbarui.");
            } catch (InvalidArgumentException $e) {
                Session::flash('error', $e->getMessage());
            }
        }

        Response::redirect(url('/transaksi'));
    }

    public function take(Request $request): void
    {
        $invoice = trim((string) $request->input('invoice', ''));
        $namaPengambil = trim((string) $request->input('nama_pengambil', ''));

        if ($invoice !== '' && $namaPengambil !== '') {
            $this->orderService->markTaken($invoice, $namaPengambil);
            Session::flash('success', "Barang untuk invoice {$invoice} ditandai Selesai (Diterima).");
        }

        Response::redirect(url('/transaksi'));
    }

    public function destroy(Request $request): void
    {
        $invoice = trim((string) $request->input('invoice', ''));
        if ($invoice !== '') {
            $this->transaksiModel->delete($invoice);
            Session::flash('success', "Transaksi {$invoice} berhasil dihapus.");
        }

        Response::redirect(url('/transaksi'));
    }
}
