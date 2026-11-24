<?php

declare(strict_types=1);

/**
 * Skrip migrasi perapihan skema database (idempoten untuk MySQL 8 & MariaDB).
 */
require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Database;

$pdo = Database::connection();

// 1. Jalankan DDL pelebaran kolom dari 002_tidy_schema.sql
$sqlFile = __DIR__ . '/migrations/002_tidy_schema.sql';
if (is_file($sqlFile)) {
    $rawSql = (string) file_get_contents($sqlFile);
    foreach (explode(';', $rawSql) as $statement) {
        $trimmed = trim((string) preg_replace('/^\s*--.*$/m', '', $statement));
        if ($trimmed !== '') {
            $pdo->exec($trimmed);
        }
    }
}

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

echo "SCHEMA_TIDY_OK\n";
