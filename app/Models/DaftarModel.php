<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model daftar estimasi harga Sparepart (`daftar`).
 */
final class DaftarModel extends BaseModel
{
    protected string $table = 'daftar';
    protected string $primaryKey = 'id';

    public function create(string $nama, int $harga): int
    {
        $this->execute(
            'INSERT INTO `daftar` (`nama`, `harga`) VALUES (:nama, :harga)',
            ['nama' => $nama, 'harga' => $harga]
        );
        return (int) $this->lastInsertId();
    }

    public function updateItem(int $id, string $nama, int $harga): bool
    {
        return $this->execute(
            'UPDATE `daftar` SET `nama` = :nama, `harga` = :harga WHERE `id` = :id',
            ['id' => $id, 'nama' => $nama, 'harga' => $harga]
        );
    }
}
