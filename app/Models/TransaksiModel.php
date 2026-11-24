<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model data Transaksi servis (`transaksi`).
 */
final class TransaksiModel extends BaseModel
{
    protected string $table = 'transaksi';
    protected string $primaryKey = 'invoice';

    /**
     * @return list<object>
     */
    public function getAktif(): array
    {
        return $this->fetchAll(
            "SELECT * FROM `transaksi` WHERE `nama_pengambil` = '' OR `nama_pengambil` IS NULL ORDER BY `tanggal_masuk` DESC, `invoice` DESC"
        );
    }

    /**
     * @return list<object>
     */
    public function getSelesai(): array
    {
        return $this->fetchAll(
            "SELECT * FROM `transaksi` WHERE `nama_pengambil` != '' AND `nama_pengambil` IS NOT NULL ORDER BY `tanggal_selesai` DESC, `invoice` DESC"
        );
    }

    /**
     * @return list<object>
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        return $this->fetchAll(
            'SELECT * FROM `transaksi` WHERE `tanggal_masuk` BETWEEN :start AND :end ORDER BY `tanggal_masuk` DESC, `invoice` DESC',
            ['start' => $startDate, 'end' => $endDate]
        );
    }

    public function countByInvoicePrefix(string $prefix): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM `transaksi` WHERE `invoice` LIKE :prefix',
            ['prefix' => $prefix . '%']
        );
        return $row !== null ? (int) $row->total : 0;
    }

    /**
     * @param array{
     *   invoice: string,
     *   id_pelanggan?: string|null,
     *   nama_barang: string,
     *   estimasi: string,
     *   nama_pemilik: string,
     *   alamat: string,
     *   no_hp: string,
     *   keluhan: string,
     *   kelengkapan: string,
     *   keterangan: string,
     *   status: string,
     *   biaya: int,
     *   jenis_layanan?: int|null,
     *   jenis_sparepart?: int|null,
     *   biaya_tambah?: int
     * } $data
     */
    public function create(array $data): bool
    {
        $jenisLayanan = isset($data['jenis_layanan']) && (int) $data['jenis_layanan'] > 0
            ? (int) $data['jenis_layanan']
            : null;
        $jenisSparepart = isset($data['jenis_sparepart']) && (int) $data['jenis_sparepart'] > 0
            ? (int) $data['jenis_sparepart']
            : null;

        return $this->execute(
            "INSERT INTO `transaksi` (
                `invoice`, `id_pelanggan`, `tanggal_masuk`, `nama_barang`, `estimasi`,
                `nama_pemilik`, `alamat`, `no_hp`, `keluhan`, `kelengkapan`,
                `keterangan`, `status`, `biaya`, `tanggal_selesai`, `nama_pengambil`,
                `jenis_layanan`, `jenis_sparepart`, `biaya_tambah`
            ) VALUES (
                :invoice, :id_pelanggan, CURDATE(), :nama_barang, :estimasi,
                :nama_pemilik, :alamat, :no_hp, :keluhan, :kelengkapan,
                :keterangan, :status, :biaya, '0000-00-00', '',
                :jenis_layanan, :jenis_sparepart, :biaya_tambah
            )",
            [
                'invoice' => $data['invoice'],
                'id_pelanggan' => $data['id_pelanggan'] ?? null,
                'nama_barang' => $data['nama_barang'],
                'estimasi' => $data['estimasi'],
                'nama_pemilik' => $data['nama_pemilik'],
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'keluhan' => $data['keluhan'],
                'kelengkapan' => $data['kelengkapan'],
                'keterangan' => $data['keterangan'],
                'status' => $data['status'],
                'biaya' => (int) $data['biaya'],
                'jenis_layanan' => $jenisLayanan,
                'jenis_sparepart' => $jenisSparepart,
                'biaya_tambah' => (int) ($data['biaya_tambah'] ?? 0),
            ]
        );
    }

    public function updateProgress(
        string $invoice,
        string $status,
        int $biaya,
        int $biayaTambah,
        string $keterangan,
        string $estimasi
    ): bool {
        return $this->execute(
            'UPDATE `transaksi`
             SET `status` = :status,
                 `biaya` = :biaya,
                 `biaya_tambah` = :biaya_tambah,
                 `keterangan` = :keterangan,
                 `estimasi` = :estimasi
             WHERE `invoice` = :invoice',
            [
                'invoice' => $invoice,
                'status' => $status,
                'biaya' => $biaya,
                'biaya_tambah' => $biayaTambah,
                'keterangan' => $keterangan,
                'estimasi' => $estimasi,
            ]
        );
    }

    public function markTaken(string $invoice, string $namaPengambil): bool
    {
        return $this->execute(
            "UPDATE `transaksi`
             SET `tanggal_selesai` = CURDATE(),
                 `nama_pengambil` = :nama_pengambil,
                 `status` = 'Selesai'
             WHERE `invoice` = :invoice",
            [
                'invoice' => $invoice,
                'nama_pengambil' => $namaPengambil,
            ]
        );
    }
}
