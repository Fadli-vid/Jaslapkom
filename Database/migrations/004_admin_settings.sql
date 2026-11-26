-- ============================================================
-- Migrasi 004: Pengaturan Tambahan Admin (Promo & Portal Subdomain)
-- Kolom ditambahkan secara idempoten melalui Database/migrate.php
-- ============================================================

UPDATE `tulisan`
SET `kode_diskon` = COALESCE(NULLIF(`kode_diskon`, ''), 'WEBPOKE20'),
    `diskon_persen` = COALESCE(`diskon_persen`, 20),
    `portal_host` = COALESCE(`portal_host`, '')
WHERE `id` >= 1;
