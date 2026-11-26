<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model konfigurasi tampilan, profil toko, promo diskon & subdomain portal (`tulisan`).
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
        $allowed = ['nama_web', 'url', 'telepon', 'alamat', 'kode_diskon', 'diskon_persen', 'portal_host'];
        if (!in_array($field, $allowed, true)) {
            return false;
        }

        if ($field === 'diskon_persen') {
            $intVal = max(0, min(100, (int) $value));
            return $this->execute(
                'UPDATE `tulisan` SET `diskon_persen` = :val WHERE `id` = :id',
                ['id' => $id, 'val' => $intVal]
            );
        }

        if ($field === 'kode_diskon') {
            $value = strtoupper(trim($value));
        }

        if ($field === 'portal_host') {
            $value = strtolower(trim(preg_replace('#^https?://#i', '', $value)));
            $value = rtrim($value, '/');
        }

        return $this->execute(
            "UPDATE `tulisan` SET `{$field}` = :val WHERE `id` = :id",
            ['id' => $id, 'val' => $value]
        );
    }
}
