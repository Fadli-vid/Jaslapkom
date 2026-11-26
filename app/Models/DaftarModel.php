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

    /**
     * Mengambil daftar sparepart yang layak tampil di katalog pelanggan (mengecualikan item dummy '-').
     *
     * @return list<object>
     */
    public function getCatalog(): array
    {
        return $this->fetchAll(
            "SELECT * FROM `daftar` WHERE `nama` IS NOT NULL AND TRIM(`nama`) != '' AND TRIM(`nama`) != '-' ORDER BY `urutan` ASC, `id` ASC"
        );
    }

    public function create(
        string $nama,
        int $harga,
        ?string $deskripsi = null,
        ?string $estimasiPengerjaan = null,
        ?string $gambar = null
    ): int {
        $this->execute(
            'INSERT INTO `daftar` (`nama`, `gambar`, `deskripsi`, `estimasi_pengerjaan`, `harga`)
             VALUES (:nama, :gambar, :deskripsi, :estimasi, :harga)',
            [
                'nama' => $nama,
                'gambar' => $gambar ?: 'sparepart_default.png',
                'deskripsi' => $deskripsi,
                'estimasi' => $estimasiPengerjaan ?: '1–2 hari kerja',
                'harga' => $harga,
            ]
        );
        return (int) $this->lastInsertId();
    }

    public function updateItem(
        int $id,
        string $nama,
        int $harga,
        ?string $deskripsi = null,
        ?string $estimasiPengerjaan = null,
        ?string $gambar = null
    ): bool {
        if ($deskripsi !== null || $estimasiPengerjaan !== null || $gambar !== null) {
            return $this->execute(
                'UPDATE `daftar`
                 SET `nama` = :nama,
                     `harga` = :harga,
                     `deskripsi` = COALESCE(:deskripsi, `deskripsi`),
                     `estimasi_pengerjaan` = COALESCE(:estimasi, `estimasi_pengerjaan`),
                     `gambar` = COALESCE(:gambar, `gambar`)
                 WHERE `id` = :id',
                [
                    'id' => $id,
                    'nama' => $nama,
                    'harga' => $harga,
                    'deskripsi' => $deskripsi,
                    'estimasi' => $estimasiPengerjaan,
                    'gambar' => $gambar,
                ]
            );
        }

        return $this->execute(
            'UPDATE `daftar` SET `nama` = :nama, `harga` = :harga WHERE `id` = :id',
            ['id' => $id, 'nama' => $nama, 'harga' => $harga]
        );
    }
}
