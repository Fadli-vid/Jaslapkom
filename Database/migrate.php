<?php

declare(strict_types=1);

/**
 * Skrip migrasi perapihan skema database (idempoten untuk MySQL 8 & MariaDB).
 */
require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Database;

$pdo = Database::connection();

$runSqlFile = static function (PDO $pdo, string $sqlFile): void {
    if (!is_file($sqlFile)) {
        return;
    }
    $rawSql = (string) file_get_contents($sqlFile);
    foreach (explode(';', $rawSql) as $statement) {
        $trimmed = trim((string) preg_replace('/^\s*--.*$/m', '', $statement));
        if ($trimmed !== '') {
            $pdo->exec($trimmed);
        }
    }
};

$addColumnIfMissing = static function (PDO $pdo, string $table, string $column, string $definition): void {
    $stmt = $pdo->prepare(
        'SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = :col
         LIMIT 1'
    );
    $stmt->execute(['table' => $table, 'col' => $column]);
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
    }
};

// 1. Jalankan DDL pelebaran kolom dari 002_tidy_schema.sql
$runSqlFile($pdo, __DIR__ . '/migrations/002_tidy_schema.sql');

// 2. Tambah kolom id_pelanggan + index di tabel transaksi secara idempoten
$colCheck = $pdo->query("SHOW COLUMNS FROM `transaksi` LIKE 'id_pelanggan'")->fetch();
if ($colCheck === false) {
    $pdo->exec('ALTER TABLE `transaksi` ADD COLUMN `id_pelanggan` VARCHAR(225) NULL AFTER `invoice`');
    $pdo->exec('ALTER TABLE `transaksi` ADD INDEX `idx_transaksi_pelanggan` (`id_pelanggan`)');
}

// 3. Backfill id_pelanggan dari tabel riwayat jika masih NULL
$pdo->exec(
    'UPDATE `transaksi` t
     INNER JOIN `riwayat` r ON t.`invoice` = r.`no_transaksi`
     SET t.`id_pelanggan` = r.`no_pelanggan`
     WHERE t.`id_pelanggan` IS NULL'
);

// 4. Tambah kolom detail katalog pada daftar_service & daftar (Migrasi 003)
$addColumnIfMissing($pdo, 'daftar_service', 'deskripsi', 'TEXT NULL AFTER `keterangan`');
$addColumnIfMissing($pdo, 'daftar_service', 'estimasi_pengerjaan', 'VARCHAR(100) NULL AFTER `deskripsi`');

$addColumnIfMissing($pdo, 'daftar', 'gambar', 'VARCHAR(255) NULL AFTER `nama`');
$addColumnIfMissing($pdo, 'daftar', 'deskripsi', 'TEXT NULL AFTER `gambar`');
$addColumnIfMissing($pdo, 'daftar', 'estimasi_pengerjaan', 'VARCHAR(100) NULL AFTER `deskripsi`');

// 5. Backfill deskripsi & estimasi awal untuk layanan & sparepart yang masih kosong
$serviceSeeds = [
    'Install Ulang Sistem Operasi' => [
        'deskripsi' => 'Instalasi ulang sistem operasi Windows/Linux bersih lengkap dengan driver resmi, pengaturan optimal, serta aplikasi standar kebutuhan kerja.',
        'estimasi' => '1–2 hari kerja',
    ],
    'Pembersihan Virus, Malware, dan Optimasi Sistem' => [
        'deskripsi' => 'Pemindaian menyeluruh untuk menghapus virus, adware, dan malware, serta optimasi startup agar performa perangkat kembali cepat dan stabil.',
        'estimasi' => '1 hari kerja',
    ],
    'Reset/Hapus Password Lupa' => [
        'deskripsi' => 'Pemulihan atau reset kata sandi akun sistem operasi yang terlupa secara aman tanpa menghapus data penting pada partisi utama.',
        'estimasi' => '1 hari kerja',
    ],
    'Pembersihan Internal (Cleaning Debu) & Ganti Thermal Paste' => [
        'deskripsi' => 'Pembersihan debu pada kipas, heatsink, dan sirkulasi udara disertai penggantian thermal paste berkualitas tinggi untuk menurunkan suhu perangkat.',
        'estimasi' => '1 hari kerja',
    ],
    'Service Ringan' => [
        'deskripsi' => 'Pengecekan diagnostik menyeluruh dan perbaikan kendala ringan pada perangkat lunak maupun konektor perangkat keras.',
        'estimasi' => '1–2 hari kerja',
    ],
    'Upgrade Ram' => [
        'deskripsi' => 'Pemasangan dan pengujian modul memori RAM tambahan atau pengganti untuk meningkatkan kecepatan multitasking laptop maupun PC.',
        'estimasi' => '1 hari kerja',
    ],
    'Upgrade Internal Storage' => [
        'deskripsi' => 'Pemasangan SSD/HDD internal baru lengkap dengan pengecekan kesehatan penyimpanan dan opsi migrasi sistem operasi.',
        'estimasi' => '1–2 hari kerja',
    ],
];

$updSvc = $pdo->prepare(
    'UPDATE `daftar_service`
     SET `deskripsi` = COALESCE(NULLIF(`deskripsi`, ""), :deskripsi),
         `estimasi_pengerjaan` = COALESCE(NULLIF(`estimasi_pengerjaan`, ""), :estimasi)
     WHERE `keterangan` = :keterangan'
);
foreach ($serviceSeeds as $ket => $seed) {
    $updSvc->execute([
        'keterangan' => $ket,
        'deskripsi' => $seed['deskripsi'],
        'estimasi' => $seed['estimasi'],
    ]);
}
$pdo->exec(
    'UPDATE `daftar_service`
     SET `deskripsi` = "Layanan servis profesional oleh teknisi berpengalaman dengan pemeriksaan menyeluruh dan garansi pengerjaan.",
         `estimasi_pengerjaan` = "1–3 hari kerja"
     WHERE `deskripsi` IS NULL OR `deskripsi` = ""'
);

$pdo->exec(
    'UPDATE `daftar`
     SET `gambar` = COALESCE(NULLIF(`gambar`, ""), "sparepart_default.png"),
         `deskripsi` = COALESCE(NULLIF(`deskripsi`, ""), CONCAT("Komponen berkualitas tinggi ", `nama`, " bergaransi resmi dengan pemasangan rapi dan pengujian kestabilan perangkat.")),
         `estimasi_pengerjaan` = COALESCE(NULLIF(`estimasi_pengerjaan`, ""), "1–2 hari kerja")
     WHERE `nama` IS NOT NULL AND `nama` != "-"'
);

// 6. Normalisasi status baku dari 003_catalog_details.sql
$runSqlFile($pdo, __DIR__ . '/migrations/003_catalog_details.sql');

// 7. Tambah kolom pengaturan promo & portal subdomain di tabel tulisan (Migrasi 004)
$addColumnIfMissing($pdo, 'tulisan', 'kode_diskon', "VARCHAR(50) NULL DEFAULT 'WEBPOKE20' AFTER `alamat`");
$addColumnIfMissing($pdo, 'tulisan', 'diskon_persen', 'INT NOT NULL DEFAULT 20 AFTER `kode_diskon`');
$addColumnIfMissing($pdo, 'tulisan', 'portal_host', "VARCHAR(150) NULL DEFAULT '' AFTER `diskon_persen`");
$runSqlFile($pdo, __DIR__ . '/migrations/004_admin_settings.sql');

// 8. Tambah kolom urutan untuk sorting katalog & gambar carousel (Migrasi 005)
foreach (['gambar', 'daftar', 'daftar_service'] as $sortableTable) {
    $addColumnIfMissing($pdo, $sortableTable, 'urutan', 'INT NOT NULL DEFAULT 0');
    $pdo->exec("UPDATE `{$sortableTable}` SET `urutan` = `id` WHERE `urutan` = 0");
}

// 9. Icon pihak ketiga (Remix Icon) pada daftar_service & dukungan URL gambar panjang (Migrasi 006)
$addColumnIfMissing($pdo, 'daftar_service', 'icon', "VARCHAR(100) NULL DEFAULT 'ri-tools-line' AFTER `keterangan`");
$pdo->exec('ALTER TABLE `daftar` MODIFY COLUMN `gambar` VARCHAR(500) NULL');
$pdo->exec('ALTER TABLE `gambar` MODIFY COLUMN `nama_gambar` VARCHAR(500) NULL');

$serviceIconSeeds = [
    'Install Ulang Sistem Operasi' => 'ri-windows-line',
    'Pembersihan Virus, Malware, dan Optimasi Sistem' => 'ri-shield-check-line',
    'Reset/Hapus Password Lupa' => 'ri-lock-unlock-line',
    'Pembersihan Internal (Cleaning Debu) & Ganti Thermal Paste' => 'ri-temp-cold-line',
    'Service Ringan' => 'ri-tools-line',
    'Upgrade Ram' => 'ri-ram-line',
    'Upgrade Internal Storage' => 'ri-hard-drive-2-line',
];
$updIcon = $pdo->prepare(
    "UPDATE `daftar_service`
     SET `icon` = :icon
     WHERE `keterangan` = :keterangan AND (`icon` IS NULL OR `icon` = '' OR `icon` = 'ri-tools-line')"
);
foreach ($serviceIconSeeds as $ket => $iconClass) {
    $updIcon->execute(['keterangan' => $ket, 'icon' => $iconClass]);
}
$pdo->exec("UPDATE `daftar_service` SET `icon` = 'ri-tools-line' WHERE `icon` IS NULL OR `icon` = ''");

$sparepartUrlSeeds = [
    'SSD ADATA SU650 256GB SSD SATA 3' => 'https://live.staticflickr.com/8103/8545762503_c591f7bf0d_b.jpg',
    'SSD ADATA SU650 512GB SSD SATA 3' => 'https://live.staticflickr.com/8373/8546859068_951407b581_b.jpg',
    'SSD ADATA SU650 1TB SSD SATA 3' => 'https://live.staticflickr.com/5535/12198797454_c58229c075_b.jpg',
    'Crucial UDIMM Memory DDR5 Pro 16GB 5600Mhz CL46 RA' => 'https://pd.w.org/2026/07/4726a60ae10d85ac9.45485029-1536x2048.jpg',
    'Crucial UDIMM Memory DDR5 Pro 32GB 5600Mhz CL46' => 'https://live.staticflickr.com/4057/4700443885_1146bc8b06_b.jpg',
    'Crucial UDIMM Memory DDR5 Pro 48GB 5600Mhz CL46' => 'https://live.staticflickr.com/3598/3442827828_a696284540_b.jpg',
    'GeForce RTX 3050 8GB/6GB' => 'https://live.staticflickr.com/4137/4777371700_045175071d.jpg',
    'GeForce RTX 4060 8GB' => 'https://live.staticflickr.com/3604/3573113712_93d89289fe_b.jpg',
    'GeForce GT 1030 2GB' => 'https://live.staticflickr.com/4723/24722340467_1cca983c23_b.jpg',
];
$updPartImg = $pdo->prepare(
    "UPDATE `daftar`
     SET `gambar` = :gambar
     WHERE `nama` = :nama AND (`gambar` IS NULL OR `gambar` = '' OR `gambar` = 'sparepart_default.png')"
);
foreach ($sparepartUrlSeeds as $nama => $imgUrl) {
    $updPartImg->execute(['nama' => $nama, 'gambar' => $imgUrl]);
}

echo "SCHEMA_TIDY_OK\n";
