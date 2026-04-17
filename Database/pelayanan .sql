-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2025 at 06:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pelayanan`
--

-- --------------------------------------------------------

--
-- Table structure for table `daftar`
--

CREATE TABLE `daftar` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `daftar`
--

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
(22, 'GeForce GT 1030 2GB', 1200000);

-- --------------------------------------------------------

--
-- Table structure for table `daftar_service`
--

CREATE TABLE `daftar_service` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `harga_jasa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daftar_service`
--

INSERT INTO `daftar_service` (`id`, `keterangan`, `harga_jasa`) VALUES
(2, 'Install Ulang Sistem Operasi', 150000),
(3, 'Pembersihan Virus, Malware, dan Optimasi Sistem', 200000),
(4, 'Reset/Hapus Password Lupa', 75000),
(5, 'Pembersihan Internal (Cleaning Debu) & Ganti Thermal Paste', 200000),
(6, 'Service Ringan', 50000),
(7, 'Upgrade Ram', 100000),
(8, 'Upgrade Internal Storage', 100000);

-- --------------------------------------------------------

--
-- Table structure for table `gambar`
--

CREATE TABLE `gambar` (
  `id` int(11) NOT NULL,
  `nama_gambar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gambar`
--

INSERT INTO `gambar` (`id`, `nama_gambar`) VALUES
(22, 'Gemini_Generated_Image_zhbnsezhbnsezhbn.png'),
(23, 'Gemini_Generated_Image_tq029dtq029dtq02.png'),
(24, 'Gemini_Generated_Image_ngu6zngu6zngu6zn.png');

-- --------------------------------------------------------

--
-- Table structure for table `id_admin`
--

CREATE TABLE `id_admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `id_admin`
--

INSERT INTO `id_admin` (`id`, `nama`, `username`, `password`) VALUES
(9, 'Agung Septyanto Putra', 'agung123', '12345'),
(10, 'fahrul', 'developer', 'developer');

-- --------------------------------------------------------

--
-- Table structure for table `id_staff`
--

CREATE TABLE `id_staff` (
  `id` int(11) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `id_staff`
--

INSERT INTO `id_staff` (`id`, `nama`, `username`, `password`) VALUES
(2, 'Anjasmara', 'staff', 'staff'),
(4, 'Agung Septyanto Putra', '15230327', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` varchar(225) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `alamat` varchar(225) NOT NULL,
  `no_hp` varchar(225) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `password`) VALUES
('17122003', 'Fadli', 'Bogor', '08222222221', '17122003'),
('nappz', 'Rizki', 'Depok', '0888888888', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat`
--

CREATE TABLE `riwayat` (
  `id_riwayat` int(10) NOT NULL,
  `no_pelanggan` varchar(225) NOT NULL,
  `no_transaksi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `riwayat`
--

INSERT INTO `riwayat` (`id_riwayat`, `no_pelanggan`, `no_transaksi`) VALUES
(81, '17122003', 'INV-20250623-1');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `invoice` varchar(50) NOT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `nama_barang` varchar(50) DEFAULT NULL,
  `estimasi` varchar(50) DEFAULT NULL,
  `nama_pemilik` varchar(50) DEFAULT NULL,
  `alamat` varchar(50) DEFAULT NULL,
  `no_hp` varchar(50) DEFAULT NULL,
  `keluhan` varchar(100) DEFAULT NULL,
  `kelengkapan` varchar(100) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `biaya` int(25) DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `nama_pengambil` varchar(100) DEFAULT NULL,
  `jenis_layanan` int(11) DEFAULT NULL,
  `jenis_sparepart` int(11) DEFAULT NULL,
  `biaya_tambah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`invoice`, `tanggal_masuk`, `nama_barang`, `estimasi`, `nama_pemilik`, `alamat`, `no_hp`, `keluhan`, `kelengkapan`, `keterangan`, `status`, `biaya`, `tanggal_selesai`, `nama_pengambil`, `jenis_layanan`, `jenis_sparepart`, `biaya_tambah`) VALUES
('INV-20250623-1', '2025-06-23', 'Laptop', '', 'Fadli', 'Bogor', '08222222221', 'f', 'd', 'e', 'Menunggu', 5100000, '0000-00-00', '', 8, 21, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tulisan`
--

CREATE TABLE `tulisan` (
  `id` int(5) NOT NULL,
  `nama_web` varchar(25) DEFAULT NULL,
  `url` varchar(25) DEFAULT NULL,
  `telepon` varchar(25) DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tulisan`
--

INSERT INTO `tulisan` (`id`, `nama_web`, `url`, `telepon`, `alamat`) VALUES
(1, 'Tekno Jago', 'www.teknojago.com', '082258779965', 'Jl. Palem Asri  RT 011/RW 010 Kec Ciracas Jakarta Timur ');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(50) NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `Nama`, `password`, `id`) VALUES
('baba', 'baba', 'baba', 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daftar`
--
ALTER TABLE `daftar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daftar_service`
--
ALTER TABLE `daftar_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gambar`
--
ALTER TABLE `gambar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `id_admin`
--
ALTER TABLE `id_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `id_staff`
--
ALTER TABLE `id_staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `riwayat`
--
ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `no_pelanggan` (`no_pelanggan`),
  ADD KEY `no_transaksi` (`no_transaksi`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`invoice`),
  ADD KEY `jenis_layanan` (`jenis_layanan`),
  ADD KEY `jenis_sparepart` (`jenis_sparepart`);

--
-- Indexes for table `tulisan`
--
ALTER TABLE `tulisan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daftar`
--
ALTER TABLE `daftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `daftar_service`
--
ALTER TABLE `daftar_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gambar`
--
ALTER TABLE `gambar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `id_admin`
--
ALTER TABLE `id_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `id_staff`
--
ALTER TABLE `id_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `riwayat`
--
ALTER TABLE `riwayat`
  MODIFY `id_riwayat` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `tulisan`
--
ALTER TABLE `tulisan`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat`
--
ALTER TABLE `riwayat`
  ADD CONSTRAINT `riwayat_ibfk_1` FOREIGN KEY (`no_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `riwayat_ibfk_2` FOREIGN KEY (`no_transaksi`) REFERENCES `transaksi` (`invoice`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `jenis_layanan` FOREIGN KEY (`jenis_layanan`) REFERENCES `daftar_service` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jenis_sparepart` FOREIGN KEY (`jenis_sparepart`) REFERENCES `daftar` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
