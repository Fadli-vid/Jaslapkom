<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model daftar jasa layanan servis (`daftar_service`).
 */
final class DaftarServiceModel extends BaseModel
{
    protected string $table = 'daftar_service';
    protected string $primaryKey = 'id';

    public function create(string $keterangan, int $hargaJasa): int
    {
        $this->execute(
            'INSERT INTO `daftar_service` (`keterangan`, `harga_jasa`) VALUES (:keterangan, :harga_jasa)',
            ['keterangan' => $keterangan, 'harga_jasa' => $hargaJasa]
        );
        return (int) $this->lastInsertId();
    }

    public function updateItem(int $id, string $keterangan, int $hargaJasa): bool
    {
        return $this->execute(
            'UPDATE `daftar_service` SET `keterangan` = :keterangan, `harga_jasa` = :harga_jasa WHERE `id` = :id',
            ['id' => $id, 'keterangan' => $keterangan, 'harga_jasa' => $hargaJasa]
        );
    }
}
