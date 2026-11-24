-- ============================================================
-- Skema Database Lengkap & Data Awal: pelayanan
-- Kompatibel dengan MySQL 8.x (Laragon) & MariaDB (InfinityFree)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE IF NOT EXISTS `daftar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `daftar` (`id`, `nama`, `harga`) VALUES
(13, '-', 0),
(14, 'SSD ADATA SU650 256GB SSD SATA 3', 300000),
(15, 'SSD ADATA SU650 512GB SSD SATA 3', 500000),
(16, 'SSD ADATA SU650 1TB SSD SATA 3', 1000000),
(17, 'Crucial UDIMM Memory DDR5 Pro 16GB 5600Mhz CL46 RA', 860000),
(18, 'Crucial UDIMM Memory DDR5 Pro 32GB 5600Mhz CL46', 1400000),
(19, 'Crucial UDIMM Memory DDR5 Pro 48GB 5600Mhz CL46', 2000000),
(20, 'GeForce RTX 3050 8GB/6GB', 3000000),
(21, 'GeForce RTX 4060 8GB', 5000000),
(22, 'GeForce GT 1030 2GB', 1200000)
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`), `harga` = VALUES(`harga`);

CREATE TABLE IF NOT EXISTS `daftar_service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keterangan` varchar(100) DEFAULT NULL,
  `harga_jasa` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `daftar_service` (`id`, `keterangan`, `harga_jasa`) VALUES
(2, 'Install Ulang Sistem Operasi', 150000),
(3, 'Pembersihan Virus, Malware, dan Optimasi Sistem', 200000),
(4, 'Reset/Hapus Password Lupa', 75000),
(5, 'Pembersihan Internal (Cleaning Debu) & Ganti Thermal Paste', 200000),
(6, 'Service Ringan', 50000),
(7, 'Upgrade Ram', 100000),
(8, 'Upgrade Internal Storage', 100000)
ON DUPLICATE KEY UPDATE `keterangan` = VALUES(`keterangan`), `harga_jasa` = VALUES(`harga_jasa`);

CREATE TABLE IF NOT EXISTS `gambar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gambar` (`id`, `nama_gambar`) VALUES
(22, 'Gemini_Generated_Image_zhbnsezhbnsezhbn.png'),
(23, 'Gemini_Generated_Image_tq029dtq029dtq02.png'),
(24, 'Gemini_Generated_Image_ngu6zngu6zngu6zn.png')
ON DUPLICATE KEY UPDATE `nama_gambar` = VALUES(`nama_gambar`);

CREATE TABLE IF NOT EXISTS `id_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `id_admin` (`id`, `nama`, `username`, `password`) VALUES
(9, 'Agung Septyanto Putra', 'agung123', '12345'),
(10, 'fahrul', 'developer', 'developer')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

CREATE TABLE IF NOT EXISTS `id_staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `id_staff` (`id`, `nama`, `username`, `password`) VALUES
(2, 'Anjasmara', 'staff', 'staff'),
(4, 'Agung Septyanto Putra', '15230327', '1234')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` varchar(225) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `alamat` varchar(225) NOT NULL,
  `no_hp` varchar(225) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `password`) VALUES
('17122003', 'Fadli', 'Bogor', '08222222221', '17122003'),
('nappz', 'Rizki', 'Depok', '0888888888', '12345')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

CREATE TABLE IF NOT EXISTS `transaksi` (
  `invoice` varchar(50) NOT NULL,
  `id_pelanggan` varchar(225) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `estimasi` varchar(50) DEFAULT NULL,
  `nama_pemilik` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(50) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `kelengkapan` text DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `biaya` int(25) DEFAULT NULL,
  `tanggal_selesai` varchar(25) DEFAULT '0000-00-00',
  `nama_pengambil` varchar(100) DEFAULT NULL,
  `jenis_layanan` int(11) DEFAULT NULL,
  `jenis_sparepart` int(11) DEFAULT NULL,
  `biaya_tambah` int(11) DEFAULT NULL,
  PRIMARY KEY (`invoice`),
  KEY `idx_transaksi_pelanggan` (`id_pelanggan`),
  KEY `jenis_layanan` (`jenis_layanan`),
  KEY `jenis_sparepart` (`jenis_sparepart`),
  CONSTRAINT `jenis_layanan` FOREIGN KEY (`jenis_layanan`) REFERENCES `daftar_service` (`id`) ON DELETE SET NULL,
  CONSTRAINT `jenis_sparepart` FOREIGN KEY (`jenis_sparepart`) REFERENCES `daftar` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `transaksi` (`invoice`, `id_pelanggan`, `tanggal_masuk`, `nama_barang`, `estimasi`, `nama_pemilik`, `alamat`, `no_hp`, `keluhan`, `kelengkapan`, `keterangan`, `status`, `biaya`, `tanggal_selesai`, `nama_pengambil`, `jenis_layanan`, `jenis_sparepart`, `biaya_tambah`) VALUES
('INV-20250623-1', '17122003', '2025-06-23', 'Laptop', '', 'Fadli', 'Bogor', '08222222221', 'f', 'd', 'e', 'Menunggu', 5100000, '0000-00-00', '', 8, 21, 0)
ON DUPLICATE KEY UPDATE `status` = VALUES(`status`);

CREATE TABLE IF NOT EXISTS `riwayat` (
  `id_riwayat` int(10) NOT NULL AUTO_INCREMENT,
  `no_pelanggan` varchar(225) NOT NULL,
  `no_transaksi` varchar(50) NOT NULL,
  PRIMARY KEY (`id_riwayat`),
  KEY `no_pelanggan` (`no_pelanggan`),
  KEY `no_transaksi` (`no_transaksi`),
  CONSTRAINT `riwayat_ibfk_1` FOREIGN KEY (`no_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  CONSTRAINT `riwayat_ibfk_2` FOREIGN KEY (`no_transaksi`) REFERENCES `transaksi` (`invoice`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `riwayat` (`id_riwayat`, `no_pelanggan`, `no_transaksi`) VALUES
(81, '17122003', 'INV-20250623-1')
ON DUPLICATE KEY UPDATE `no_transaksi` = VALUES(`no_transaksi`);

CREATE TABLE IF NOT EXISTS `tulisan` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `nama_web` varchar(100) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `telepon` varchar(25) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tulisan` (`id`, `nama_web`, `url`, `telepon`, `alamat`) VALUES
(1, 'Tekno Jago', 'http://localhost:8000', '082258779965', 'Jl. Palem Asri  RT 011/RW 010 Kec Ciracas Jakarta Timur ')
ON DUPLICATE KEY UPDATE `nama_web` = VALUES(`nama_web`);

COMMIT;
