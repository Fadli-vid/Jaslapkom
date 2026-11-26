<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model data Riwayat transaksi pelanggan (`riwayat`).
 */
final class RiwayatModel extends BaseModel
{
    protected string $table = 'riwayat';
    protected string $primaryKey = 'id_riwayat';

    public function create(string $noPelanggan, string $noTransaksi): int
    {
        $this->execute(
            'INSERT INTO `riwayat` (`no_pelanggan`, `no_transaksi`) VALUES (:no_pelanggan, :no_transaksi)',
            [
                'no_pelanggan' => $noPelanggan,
                'no_transaksi' => $noTransaksi,
            ]
        );
        return (int) $this->lastInsertId();
    }

    /**
     * Mengambil seluruh riwayat transaksi milik pelanggan berdasarkan ID pelanggan.
     *
     * @return list<object>
     */
    public function getByPelanggan(string $idPelanggan): array
    {
        return $this->fetchAll(
            'SELECT t.*, r.id_riwayat, r.no_pelanggan, r.no_transaksi
             FROM `riwayat` r
             INNER JOIN `transaksi` t ON t.`invoice` = r.`no_transaksi`
             WHERE r.`no_pelanggan` = :id_pelanggan
             ORDER BY t.`tanggal_masuk` DESC, t.`invoice` DESC',
            ['id_pelanggan' => $idPelanggan]
        );
    }

    /**
     * Mengambil pesanan aktif (Menunggu, Dikerjakan, Selesai (Menunggu Diambil)).
     *
     * @return list<object>
     */
    public function getAktifByPelanggan(string $idPelanggan): array
    {
        return $this->fetchAll(
            "SELECT t.*, r.id_riwayat, r.no_pelanggan, r.no_transaksi
             FROM `riwayat` r
             INNER JOIN `transaksi` t ON t.`invoice` = r.`no_transaksi`
             WHERE r.`no_pelanggan` = :id_pelanggan
               AND t.`status` != :status_diterima
               AND (t.`nama_pengambil` = '' OR t.`nama_pengambil` IS NULL)
             ORDER BY t.`tanggal_masuk` DESC, t.`invoice` DESC",
            [
                'id_pelanggan' => $idPelanggan,
                'status_diterima' => TransaksiModel::STATUS_DITERIMA,
            ]
        );
    }

    /**
     * Mengambil riwayat pesanan yang sudah selesai & diterima pelanggan.
     *
     * @return list<object>
     */
    public function getSelesaiByPelanggan(string $idPelanggan): array
    {
        return $this->fetchAll(
            "SELECT t.*, r.id_riwayat, r.no_pelanggan, r.no_transaksi
             FROM `riwayat` r
             INNER JOIN `transaksi` t ON t.`invoice` = r.`no_transaksi`
             WHERE r.`no_pelanggan` = :id_pelanggan
               AND (t.`status` = :status_diterima OR (t.`nama_pengambil` != '' AND t.`nama_pengambil` IS NOT NULL))
             ORDER BY t.`tanggal_selesai` DESC, t.`invoice` DESC",
            [
                'id_pelanggan' => $idPelanggan,
                'status_diterima' => TransaksiModel::STATUS_DITERIMA,
            ]
        );
    }
}
