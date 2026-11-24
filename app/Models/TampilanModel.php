<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model konfigurasi tampilan & profil toko (`tulisan`).
 */
final class TampilanModel extends BaseModel
{
    protected string $table = 'tulisan';
    protected string $primaryKey = 'id';

    public function getProfile(): ?object
    {
        return $this->fetchOne('SELECT * FROM `tulisan` ORDER BY `id` ASC LIMIT 1');
    }

    public function updateField(int $id, string $field, string $value): bool
    {
        $allowed = ['nama_web', 'url', 'telepon', 'alamat'];
        if (!in_array($field, $allowed, true)) {
            return false;
        }

        return $this->execute(
            "UPDATE `tulisan` SET `{$field}` = :val WHERE `id` = :id",
            ['id' => $id, 'val' => $value]
        );
    }
}
