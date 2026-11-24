<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;

final class ReportController
{
    private TransaksiModel $transaksiModel;
    private TampilanModel $tampilanModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->tampilanModel = new TampilanModel();
    }

    public function invoice(Request $request): void
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $data = $invoice !== '' ? $this->transaksiModel->find($invoice) : null;
        if ($data === null) {
            Response::abort(404, 'Invoice tidak ditemukan.');
            return;
        }

        $profil = $this->tampilanModel->getProfile();
        $qrDir = BASE_PATH . '/gambar/qr';
        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0755, true);
        }

        $qrRelPath = 'gambar/qr/code_' . preg_replace('/[^A-Za-z0-9_-]/', '', $invoice) . '.png';
        $qrLib = BASE_PATH . '/library/phpqrcode/qrlib.php';
        $hasQr = false;

        if (is_file($qrLib)) {
            require_once $qrLib;
            $statusUrl = url('/status?invoice=' . urlencode($invoice));
            \QRcode::png($statusUrl, BASE_PATH . '/' . $qrRelPath, 'M', 8, 1);
            $hasQr = is_file(BASE_PATH . '/' . $qrRelPath);
        }

        Response::html(View::render('report/invoice', [
            'data' => $data,
            'profil' => $profil,
            'qrPath' => $hasQr ? asset($qrRelPath) : null,
        ]));
    }

    public function laporan(Request $request): void
    {
        $tglAwal = trim((string) $request->input('tanggal_awal', ''));
        $tglAkhir = trim((string) $request->input('tanggal_akhir', ''));

        $items = ($tglAwal !== '' && $tglAkhir !== '')
            ? $this->transaksiModel->getByDateRange($tglAwal, $tglAkhir)
            : $this->transaksiModel->all('tanggal_masuk DESC, invoice DESC');

        $printer = Auth::check(Auth::ROLE_ADMIN)
            ? Auth::name(Auth::ROLE_ADMIN, 'Admin')
            : Auth::name(Auth::ROLE_STAFF, 'Staff');

        Response::html(View::render('report/laporan', [
            'title' => 'Laporan Transaksi',
            'items' => $items,
            'printer' => $printer,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'profil' => $this->tampilanModel->getProfile(),
        ]));
    }

    public function transaksi(Request $request): void
    {
        $this->laporan($request);
    }

    public function excelLaporan(Request $request): void
    {
        $items = $this->transaksiModel->all('tanggal_masuk DESC, invoice DESC');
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
