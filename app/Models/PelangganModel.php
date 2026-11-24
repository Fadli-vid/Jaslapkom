<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model data Pelanggan (`pelanggan`).
 */
final class PelangganModel extends BaseModel
{
    protected string $table = 'pelanggan';
    protected string $primaryKey = 'id_pelanggan';

    public function create(string $idPelanggan, string $nama, string $alamat, string $noHp, string $passwordHash): bool
    {
        return $this->execute(
            'INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `password`)
             VALUES (:id_pelanggan, :nama, :alamat, :no_hp, :password)',
            [
                'id_pelanggan' => $idPelanggan,
                'nama' => $nama,
                'alamat' => $alamat,
                'no_hp' => $noHp,
                'password' => $passwordHash,
            ]
        );
    }

    public function updateProfile(string $idPelanggan, string $nama, string $alamat, string $noHp, ?string $passwordHash = null): bool
    {
        if ($passwordHash !== null && $passwordHash !== '') {
            return $this->execute(
                'UPDATE `pelanggan`
                 SET `nama` = :nama, `alamat` = :alamat, `no_hp` = :no_hp, `password` = :password
                 WHERE `id_pelanggan` = :id_pelanggan',
                [
                    'id_pelanggan' => $idPelanggan,
                    'nama' => $nama,
                    'alamat' => $alamat,
                    'no_hp' => $noHp,
                    'password' => $passwordHash,
                ]
            );
        }

        return $this->execute(
            'UPDATE `pelanggan`
             SET `nama` = :nama, `alamat` = :alamat, `no_hp` = :no_hp
             WHERE `id_pelanggan` = :id_pelanggan',
            [
                'id_pelanggan' => $idPelanggan,
                'nama' => $nama,
                'alamat' => $alamat,
                'no_hp' => $noHp,
            ]
        );
    }

    public function updatePassword(string $idPelanggan, string $passwordHash): bool
    {
        return $this->execute(
            'UPDATE `pelanggan` SET `password` = :password WHERE `id_pelanggan` = :id_pelanggan',
            ['id_pelanggan' => $idPelanggan, 'password' => $passwordHash]
        );
    }

    /**
     * Menghapus pelanggan beserta riwayatnya agar tidak melanggar foreign key.
     */
    public function deleteWithHistory(string $idPelanggan): bool
    {
        $this->execute('DELETE FROM `riwayat` WHERE `no_pelanggan` = :id', ['id' => $idPelanggan]);
        return $this->delete($idPelanggan);
    }
}
