<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model data akun Admin (`id_admin`).
 */
final class AdminModel extends BaseModel
{
    protected string $table = 'id_admin';
    protected string $primaryKey = 'id';

    public function findByUsername(string $username): ?object
    {
        return $this->fetchOne(
            'SELECT * FROM `id_admin` WHERE `username` = :username LIMIT 1',
            ['username' => $username]
        );
    }

    public function create(string $nama, string $username, string $passwordHash): int
    {
        $this->execute(
            'INSERT INTO `id_admin` (`nama`, `username`, `password`) VALUES (:nama, :username, :password)',
            [
                'nama' => $nama,
                'username' => $username,
                'password' => $passwordHash,
            ]
        );
        return (int) $this->lastInsertId();
    }

    public function updateProfile(int $id, string $nama, string $username, ?string $passwordHash = null): bool
    {
        if ($passwordHash !== null && $passwordHash !== '') {
            return $this->execute(
                'UPDATE `id_admin` SET `nama` = :nama, `username` = :username, `password` = :password WHERE `id` = :id',
                [
                    'id' => $id,
                    'nama' => $nama,
                    'username' => $username,
                    'password' => $passwordHash,
                ]
            );
        }

        return $this->execute(
            'UPDATE `id_admin` SET `nama` = :nama, `username` = :username WHERE `id` = :id',
            [
                'id' => $id,
                'nama' => $nama,
                'username' => $username,
            ]
        );
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        return $this->execute(
            'UPDATE `id_admin` SET `password` = :password WHERE `id` = :id',
            ['id' => $id, 'password' => $passwordHash]
        );
    }
}
