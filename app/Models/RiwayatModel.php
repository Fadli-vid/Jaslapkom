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
     * Mengambil riwayat transaksi milik pelanggan berdasarkan ID pelanggan
     * tanpa bergantung pada kesamaan nama (tetap aman jika nama profil diubah).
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
}
