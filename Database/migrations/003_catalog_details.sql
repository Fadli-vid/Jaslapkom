-- ============================================================
-- Migrasi 003: Tambah Kolom Detail Katalog (Jasa & Sparepart)
-- dan Normalisasi Status Baku Transaksi
-- ============================================================

-- Normalisasi status lama agar selaras dengan 4 status baku:
-- 1. Menunggu
-- 2. Dikerjakan
-- 3. Selesai (Menunggu Diambil)
-- 4. Selesai (Diterima)
UPDATE `transaksi`
SET `status` = 'Dikerjakan'
WHERE `status` IN ('Pemeriksaan Awal', 'Diproses', 'Sedang Dikerjakan', 'Menunggu Sparepart');

UPDATE `transaksi`
SET `status` = 'Selesai (Diterima)'
WHERE (`status` IN ('Selesai', 'Lunas', 'Selesai / Sudah Diambil'))
  AND `nama_pengambil` IS NOT NULL
  AND `nama_pengambil` != '';

UPDATE `transaksi`
SET `status` = 'Selesai (Menunggu Diambil)'
WHERE `status` IN ('Selesai', 'Lunas')
  AND (`nama_pengambil` IS NULL OR `nama_pengambil` = '');
