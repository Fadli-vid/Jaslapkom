-- ============================================================
-- Migrasi 002: Perapihan Skema Database (Kompatibel MySQL 8.x & MariaDB)
-- ============================================================

-- 1. Pelebaran kolom password agar kompatibel dengan password_hash()
ALTER TABLE `id_admin` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `id_staff` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `pelanggan` MODIFY `password` VARCHAR(255) NOT NULL;

-- 2. Pelebaran kolom teks/nama agar tidak terpotong
ALTER TABLE `gambar` MODIFY `nama_gambar` VARCHAR(255) DEFAULT NULL;
ALTER TABLE `tulisan`
  MODIFY `nama_web` VARCHAR(100) DEFAULT NULL,
  MODIFY `url` VARCHAR(255) DEFAULT NULL,
  MODIFY `alamat` TEXT DEFAULT NULL;
ALTER TABLE `daftar` MODIFY `nama` VARCHAR(150) DEFAULT NULL;

-- 3. Perapihan tabel transaksi: pelebaran teks & kolom relasi id_pelanggan
ALTER TABLE `transaksi`
  MODIFY `nama_barang` VARCHAR(100) DEFAULT NULL,
  MODIFY `nama_pemilik` VARCHAR(100) DEFAULT NULL,
  MODIFY `alamat` TEXT DEFAULT NULL,
  MODIFY `keluhan` TEXT DEFAULT NULL,
  MODIFY `kelengkapan` TEXT DEFAULT NULL,
  MODIFY `keterangan` TEXT DEFAULT NULL,
  MODIFY `tanggal_selesai` VARCHAR(25) DEFAULT '0000-00-00';
