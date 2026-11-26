<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Database;
use App\Models\DaftarModel;
use App\Models\DaftarServiceModel;
use App\Models\PelangganModel;
use App\Models\RiwayatModel;
use App\Models\TampilanModel;
use App\Models\TransaksiModel;
use InvalidArgumentException;
use PDO;

/**
 * Layanan pemesanan & transaksi servis (generate invoice, hitung biaya/diskon,
 * validasi transisi status baku, serta penyimpanan atomik transaksi + riwayat).
 */
final class OrderService
{
    private TransaksiModel $transaksiModel;
    private RiwayatModel $riwayatModel;
    private PelangganModel $pelangganModel;
    private DaftarServiceModel $serviceModel;
    private DaftarModel $sparepartModel;
    private TampilanModel $tampilanModel;

    public function __construct(
        ?TransaksiModel $transaksiModel = null,
        ?RiwayatModel $riwayatModel = null,
        ?PelangganModel $pelangganModel = null,
        ?DaftarServiceModel $serviceModel = null,
        ?DaftarModel $sparepartModel = null,
        ?TampilanModel $tampilanModel = null
    ) {
        $this->transaksiModel = $transaksiModel ?? new TransaksiModel();
        $this->riwayatModel = $riwayatModel ?? new RiwayatModel();
        $this->pelangganModel = $pelangganModel ?? new PelangganModel();
        $this->serviceModel = $serviceModel ?? new DaftarServiceModel();
        $this->sparepartModel = $sparepartModel ?? new DaftarModel();
        $this->tampilanModel = $tampilanModel ?? new TampilanModel();
    }

    public function generateInvoice(?string $dateYmd = null): string
    {
        $tanggal = $dateYmd ?? date('Ymd');
        $prefix = "INV-{$tanggal}-";
        $seq = $this->transaksiModel->countByInvoicePrefix($prefix) + 1;

        while ($this->transaksiModel->find($prefix . $seq) !== null) {
            $seq++;
        }

        return $prefix . $seq;
    }

    /**
     * Membaca konfigurasi promo aktif dari tabel `tulisan` dengan fallback ke `.env`.
     *
     * @return array{code: string, percent: int}
     */
    public function getDiscountConfig(): array
    {
        $profil = $this->tampilanModel->getProfile();

        $code = isset($profil->kode_diskon) && trim((string) $profil->kode_diskon) !== ''
            ? strtoupper(trim((string) $profil->kode_diskon))
            : strtoupper(trim((string) Config::get('app.discount.code', 'WEBPOKE20')));

        $percent = isset($profil->diskon_persen)
            ? (int) $profil->diskon_persen
            : (int) Config::get('app.discount.percent', 20);

        return [
            'code' => $code,
            'percent' => max(0, min(100, $percent)),
        ];
    }

    /**
     * @return array{
     *   harga_layanan: int,
     *   harga_sparepart: int,
     *   biaya_tambah: int,
     *   diskon_persen: int,
     *   total: int
     * }
     */
    public function calculateCost(
        ?int $jenisLayananId,
        ?int $jenisSparepartId,
        int $biayaTambah = 0,
        string $kodeDiskon = ''
    ): array {
        $hargaLayanan = 0;
        if ($jenisLayananId !== null && $jenisLayananId > 0) {
            $layanan = $this->serviceModel->find($jenisLayananId);
            if ($layanan !== null) {
                $hargaLayanan = (int) $layanan->harga_jasa;
            }
        }

        $hargaSparepart = 0;
        if ($jenisSparepartId !== null && $jenisSparepartId > 0) {
            $sparepart = $this->sparepartModel->find($jenisSparepartId);
            if ($sparepart !== null) {
                $hargaSparepart = (int) $sparepart->harga;
            }
        }

        $biayaTambah = max(0, $biayaTambah);
        $subtotal = $hargaLayanan + $hargaSparepart + $biayaTambah;

        $discount = $this->getDiscountConfig();
        $diskonPersen = 0;
        if ($discount['code'] !== '' && strtoupper(trim($kodeDiskon)) === $discount['code']) {
            $diskonPersen = $discount['percent'];
        }

        $total = (int) round($subtotal - ($subtotal * ($diskonPersen / 100)));

        return [
            'harga_layanan' => $hargaLayanan,
            'harga_sparepart' => $hargaSparepart,
            'biaya_tambah' => $biayaTambah,
            'diskon_persen' => $diskonPersen,
            'total' => $total,
        ];
    }

    /**
     * Membuat transaksi baru sekaligus mencatat riwayat pelanggan dalam satu transaksi DB.
     *
     * @param array{
     *   id_pelanggan: string,
     *   nama_barang: string,
     *   keluhan: string,
     *   kelengkapan: string,
     *   keterangan: string,
     *   estimasi?: string,
     *   status?: string,
     *   jenis_layanan?: int|string|null,
     *   jenis_sparepart?: int|string|null,
     *   biaya_tambah?: int|string,
     *   kode_diskon?: string
     * } $input
     */
    public function createOrder(array $input): string
    {
        $idPelanggan = trim((string) ($input['id_pelanggan'] ?? ''));
        $pelanggan = $this->pelangganModel->find($idPelanggan);
        if ($pelanggan === null) {
            throw new InvalidArgumentException("Pelanggan '{$idPelanggan}' tidak ditemukan.");
        }

        $layananId = !empty($input['jenis_layanan']) ? (int) $input['jenis_layanan'] : null;
        $sparepartId = !empty($input['jenis_sparepart']) ? (int) $input['jenis_sparepart'] : null;
        $biayaTambah = (int) ($input['biaya_tambah'] ?? 0);
        $kodeDiskon = (string) ($input['kode_diskon'] ?? '');

        $cost = $this->calculateCost($layananId, $sparepartId, $biayaTambah, $kodeDiskon);

        return Database::transaction(function (PDO $pdo) use ($input, $pelanggan, $layananId, $sparepartId, $cost): string {
            $invoice = $this->generateInvoice();

            $this->transaksiModel->create([
                'invoice' => $invoice,
                'id_pelanggan' => (string) $pelanggan->id_pelanggan,
                'nama_barang' => trim((string) $input['nama_barang']),
                'estimasi' => trim((string) ($input['estimasi'] ?? '')),
                'nama_pemilik' => (string) $pelanggan->nama,
                'alamat' => (string) $pelanggan->alamat,
                'no_hp' => (string) $pelanggan->no_hp,
                'keluhan' => trim((string) $input['keluhan']),
                'kelengkapan' => trim((string) $input['kelengkapan']),
                'keterangan' => trim((string) $input['keterangan']),
                'status' => trim((string) ($input['status'] ?? TransaksiModel::STATUS_MENUNGGU)),
                'biaya' => $cost['total'],
                'jenis_layanan' => $layananId,
                'jenis_sparepart' => $sparepartId,
                'biaya_tambah' => $cost['biaya_tambah'],
            ]);

            $this->riwayatModel->create((string) $pelanggan->id_pelanggan, $invoice);

            return $invoice;
        });
    }

    /**
     * Memperbarui progres transaksi aktif (bebas double-counting biaya tambahan).
     * Transisi ke 'Selesai (Diterima)' wajib melalui markTaken().
     */
    public function updateProgress(
        string $invoice,
        string $status,
        int $biayaDasar,
        int $biayaTambah,
        string $keterangan,
        string $estimasi
    ): bool {
        if (!in_array($status, TransaksiModel::ACTIVE_STATUSES, true)) {
            throw new InvalidArgumentException(
                'Status "' . $status . '" tidak valid untuk pembaruan progres. Gunakan aksi Serahkan/Ambil untuk menandai Selesai (Diterima).'
            );
        }

        $safeDasar = max(0, $biayaDasar);
        $safeTambah = max(0, $biayaTambah);
        $totalBiaya = $safeDasar + $safeTambah;

        return $this->transaksiModel->updateProgress(
            $invoice,
            $status,
            $totalBiaya,
            $safeTambah,
            $keterangan,
            $estimasi
        );
    }

    public function markTaken(string $invoice, string $namaPengambil): bool
    {
        return $this->transaksiModel->markTaken($invoice, trim($namaPengambil));
    }
}
