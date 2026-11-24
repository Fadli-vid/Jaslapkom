<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model gambar carousel halaman utama (`gambar`).
 */
final class GambarModel extends BaseModel
{
    protected string $table = 'gambar';
    protected string $primaryKey = 'id';

    public function create(string $namaGambar): int
    {
        $this->execute(
            'INSERT INTO `gambar` (`nama_gambar`) VALUES (:nama_gambar)',
            ['nama_gambar' => $namaGambar]
        );
        return (int) $this->lastInsertId();
    }
}
