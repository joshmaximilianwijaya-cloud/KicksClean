-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 26, 2026 at 02:11 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kicksclean`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` varchar(20) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `merk_sepatu` varchar(100) NOT NULL,
  `deskripsi_sepatu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_layanan`, `merk_sepatu`, `deskripsi_sepatu`) VALUES
(1, '1', 3, 'Adidas', 'harden 10 warna item size 79'),
(2, '2', 3, 'Bang Radit', 'tinggi 170 cm'),
(3, '3', 3, 'Adidas Ultraboost', 'Warna biru, kotor ringan'),
(4, '4', 3, 'Converse Shai 1', 'Brown , UK 40');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `jenis_layanan` varchar(100) NOT NULL,
  `kategori` enum('sneakers_treatment','repaint_recolor','special_treatment') NOT NULL DEFAULT 'sneakers_treatment',
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `jenis_layanan`, `kategori`, `deskripsi`, `gambar`, `harga`) VALUES
(3, 'DEEP CLEANING', 'sneakers_treatment', 'DEEP CLEANING', 'layanan_1779082457_4681.jpg', 150000),
(5, 'FAST CLEANING', 'sneakers_treatment', 'CLEANING BGIAN LUAR SAJA', 'layanan_1779327338_3340.jpg', 75000),
(6, 'CUSTOM', 'repaint_recolor', 'Custom Design Sesuai Keinginan', 'layanan_1779753981_3184.jpg', 150000),
(7, 'UNYELLOWING', 'special_treatment', 'menghilangkan warna yangn menguning menjadi seperti semula', 'layanan_1779754031_2883.jpg', 85000);

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL,
  `nama_metode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `nama_metode`) VALUES
(1, 'COD'),
(2, 'Transfer Bank');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` varchar(20) NOT NULL,
  `id_users` int(11) NOT NULL,
  `tgl_pesan` datetime NOT NULL,
  `metode_pengambilan` enum('Drop-off','Pickup') NOT NULL,
  `alamat` text DEFAULT NULL,
  `id_metode` int(11) NOT NULL,
  `status_pembayaran` enum('Belum Bayar','Sudah Bayar') NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status_pesanan` enum('Pending','Proses','Selesai','Dibatalkan') NOT NULL,
  `total_harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_users`, `tgl_pesan`, `metode_pengambilan`, `alamat`, `id_metode`, `status_pembayaran`, `bukti_transfer`, `status_pesanan`, `total_harga`) VALUES
('1', 8, '2026-05-18 13:14:04', 'Drop-off', '', 1, 'Sudah Bayar', NULL, 'Proses', 2147483647),
('2', 8, '2026-05-19 05:32:08', 'Drop-off', '', 1, 'Sudah Bayar', NULL, 'Proses', 150000),
('3', 8, '2026-05-19 06:11:59', 'Drop-off', '', 1, 'Sudah Bayar', NULL, 'Proses', 150000),
('4', 9, '2026-05-21 14:01:48', 'Pickup', 'SMK TELKOM SIDOARJO', 1, 'Sudah Bayar', NULL, 'Selesai', 150000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','pelanggan') NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `username`, `email`, `password`, `no_hp`, `role`, `profile_image`) VALUES
(1, 'Joshua Maximillian Wijaya', 'joshmaximilianwijaya@gmail.com', '$2y$10$TlAo/A5jTD//qGMfYVADue.lQSZ5EmilRV2G0omiYXJZl2xlttxY.', '081239183633', 'admin', NULL),
(2, 'joshua', 'joshmaxiw@gmail.com', 'J0sU@g@1L', NULL, 'admin', NULL),
(6, 'zafran', 'zafran@gmail.com', '$2y$10$kVPUKCfzXIvMIrLm1zq.3.l2FpE56YVKY//UYIOMB7IzCkT40ThoG', NULL, 'admin', NULL),
(8, 'asfar', 'asfar@gmail.com', '$2y$10$1Zg/2IRqFEJmLIP5/9bk5e6CCXvpsPbVcYDQrUktPt1oOIEYYvQfG', '081239183633', 'pelanggan', 'user_8_1779041209.jpg'),
(9, 'feri', 'feri@gmail.com', '$2y$10$gGYe1f2zjk/2IqdG1RMqmegwhTP6i5K2ITfdE.1C0g5nwTxuh7iae', NULL, 'pelanggan', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_users` (`id_users`),
  ADD KEY `id_metode` (`id_metode`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `nama` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
