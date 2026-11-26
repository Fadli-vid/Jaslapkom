<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;

final class ReportController
{
    private TransaksiModel $transaksiModel;
    private TampilanModel $tampilanModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->tampilanModel = new TampilanModel();
        $this->serviceModel = new DaftarServiceModel();
        $this->sparepartModel = new DaftarModel();
    }

    /**
     * Cetak Nota detail pemesanan (tanpa QR code).
     */
    public function invoice(Request $request): void
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $data = $invoice !== '' ? $this->transaksiModel->find($invoice) : null;
        if ($data === null) {
            Response::abort(404, 'Invoice tidak ditemukan.');
            return;
        }

        $profil = $this->tampilanModel->getProfile();
        $layanan = !empty($data->jenis_layanan) ? $this->serviceModel->find((int) $data->jenis_layanan) : null;
        $sparepart = !empty($data->jenis_sparepart) ? $this->sparepartModel->find((int) $data->jenis_sparepart) : null;

        Response::html(View::render('report/invoice', [
            'data' => $data,
            'profil' => $profil,
            'layanan' => $layanan,
            'sparepart' => $sparepart,
        ]));
    }

    public function laporan(Request $request): void
    {
        $tglAwal = trim((string) $request->input('tanggal_awal', ''));
        $tglAkhir = trim((string) $request->input('tanggal_akhir', ''));
        $status = trim((string) $request->input('status', ''));

        $items = $this->transaksiModel->getFiltered(
            $status !== '' ? $status : null,
            $tglAwal !== '' ? $tglAwal : null,
            $tglAkhir !== '' ? $tglAkhir : null
        );

        $totalBiaya = 0;
        foreach ($items as $row) {
            $totalBiaya += (int) $row->biaya;
        }

        $printer = Auth::check(Auth::ROLE_ADMIN)
            ? Auth::name(Auth::ROLE_ADMIN, 'Admin')
            : Auth::name(Auth::ROLE_STAFF, 'Staff');

        Response::html(View::render('report/laporan', [
            'title' => 'Laporan Transaksi',
            'items' => $items,
            'printer' => $printer,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'statusFilter' => $status,
            'totalBiaya' => $totalBiaya,
            'profil' => $this->tampilanModel->getProfile(),
        ]));
    }

    public function transaksi(Request $request): void
    {
        $this->laporan($request);
    }

    public function excelLaporan(Request $request): void
    {
        $status = trim((string) $request->query('status', ''));
        $items = $this->transaksiModel->getFiltered($status !== '' ? $status : null);
        $filename = 'laporan_transaksi_' . date('d-m-Y') . '.xls';

        if (!headers_sent()) {
            header("Content-Disposition: attachment; filename=\"{$filename}\"");
            header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        }

        echo View::render('report/excel', [
            'items' => $items,
        ]);
    }

    public function excelTransaksi(Request $request): void
    {
        $this->excelLaporan($request);
    }
}
