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

    public const DEFAULT_ICON = 'ri-tools-line';

    /**
     * Pilihan icon Remix Icon bertema servis laptop, PC, hardware & sistem.
     *
     * @var array<string, string>
     */
    public const ICON_PRESETS = [
        'ri-windows-line' => 'Install OS / Windows',
        'ri-ubuntu-line' => 'Linux / Open Source',
        'ri-shield-check-line' => 'Antivirus & Keamanan',
        'ri-bug-line' => 'Hapus Malware / Bug',
        'ri-lock-unlock-line' => 'Reset Password / Akses',
        'ri-temp-cold-line' => 'Cleaning & Thermal Paste',
        'ri-windy-line' => 'Pembersihan Kipas / Debu',
        'ri-tools-line' => 'Service Umum',
        'ri-wrench-line' => 'Perbaikan Hardware',
        'ri-settings-3-line' => 'Optimasi Sistem',
        'ri-ram-line' => 'Upgrade RAM',
        'ri-hard-drive-2-line' => 'Upgrade SSD / HDD',
        'ri-cpu-line' => 'Prosesor / Motherboard',
        'ri-macbook-line' => 'Servis Laptop',
        'ri-computer-line' => 'Servis PC Desktop',
        'ri-battery-2-charge-line' => 'Ganti Baterai / Charger',
        'ri-tv-2-line' => 'Ganti LCD / Layar',
        'ri-keyboard-box-line' => 'Ganti Keyboard',
        'ri-wifi-line' => 'Jaringan & Wi-Fi',
        'ri-database-2-line' => 'Recovery & Backup Data',
        'ri-volume-up-line' => 'Speaker & Audio',
        'ri-usb-line' => 'Port USB / Konektor',
        'ri-flashlight-line' => 'Mati Total / Power',
        'ri-stethoscope-line' => 'Cek Diagnostik',
    ];

    public function create(
        string $keterangan,
        int $hargaJasa,
        ?string $deskripsi = null,
        ?string $estimasiPengerjaan = null,
        ?string $icon = null
    ): int {
        $this->execute(
            'INSERT INTO `daftar_service` (`keterangan`, `icon`, `deskripsi`, `estimasi_pengerjaan`, `harga_jasa`)
             VALUES (:keterangan, :icon, :deskripsi, :estimasi, :harga_jasa)',
            [
                'keterangan' => $keterangan,
                'icon' => service_icon_class($icon, self::DEFAULT_ICON),
                'deskripsi' => $deskripsi,
                'estimasi' => $estimasiPengerjaan ?: '1–3 hari kerja',
                'harga_jasa' => $hargaJasa,
            ]
        );
        return (int) $this->lastInsertId();
    }

    public function updateItem(
        int $id,
        string $keterangan,
        int $hargaJasa,
        ?string $deskripsi = null,
        ?string $estimasiPengerjaan = null,
        ?string $icon = null
    ): bool {
        if ($deskripsi !== null || $estimasiPengerjaan !== null || $icon !== null) {
            return $this->execute(
                'UPDATE `daftar_service`
                 SET `keterangan` = :keterangan,
                     `icon` = COALESCE(:icon, `icon`),
                     `harga_jasa` = :harga_jasa,
                     `deskripsi` = COALESCE(:deskripsi, `deskripsi`),
                     `estimasi_pengerjaan` = COALESCE(:estimasi, `estimasi_pengerjaan`)
                 WHERE `id` = :id',
                [
                    'id' => $id,
                    'keterangan' => $keterangan,
                    'icon' => $icon !== null ? service_icon_class($icon, self::DEFAULT_ICON) : null,
                    'harga_jasa' => $hargaJasa,
                    'deskripsi' => $deskripsi,
                    'estimasi' => $estimasiPengerjaan,
                ]
            );
        }

        return $this->execute(
            'UPDATE `daftar_service` SET `keterangan` = :keterangan, `harga_jasa` = :harga_jasa WHERE `id` = :id',
            ['id' => $id, 'keterangan' => $keterangan, 'harga_jasa' => $hargaJasa]
        );
    }
}
