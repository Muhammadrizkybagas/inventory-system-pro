-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 05:23 AM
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
-- Database: `gudang-zain-new`
--

-- --------------------------------------------------------

--
-- Table structure for table `pbbarang`
--

CREATE TABLE `pbbarang` (
  `id` int(8) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nmBrg` varchar(100) NOT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `hrgBeli` int(11) DEFAULT 0,
  `hrgJual` int(11) DEFAULT 0,
  `stock` int(11) DEFAULT 0,
  `tgl_masuk` datetime NOT NULL,
  `tgl_robah` timestamp NOT NULL DEFAULT current_timestamp(),
  `login` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbbarang`
--

INSERT INTO `pbbarang` (`id`, `kode`, `nmBrg`, `satuan`, `hrgBeli`, `hrgJual`, `stock`, `tgl_masuk`, `tgl_robah`, `login`) VALUES
(5, 'brg001', 'barangcontoh1', 'meter', 13000, 16000, 200, '2025-12-26 03:21:50', '2026-01-01 17:55:55', 'admin'),
(6, 'barang002', 'Mouse', 'box', 12000, 14000, 95, '2025-12-26 16:42:12', '2025-12-26 15:50:57', 'admin'),
(7, 'brg002', 'pvc', 'meter', 8000, 12000, 95, '2026-01-01 14:27:53', '2026-01-01 13:27:53', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `pbnotabeli`
--

CREATE TABLE `pbnotabeli` (
  `id` int(11) NOT NULL,
  `noNota` varchar(20) NOT NULL,
  `tgl` date DEFAULT NULL,
  `kdPemasok` varchar(20) NOT NULL,
  `kdBrg` varchar(20) NOT NULL,
  `jml` int(8) NOT NULL DEFAULT 0,
  `potongan` int(11) NOT NULL DEFAULT 0,
  `ket` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbnotabeli`
--

INSERT INTO `pbnotabeli` (`id`, `noNota`, `tgl`, `kdPemasok`, `kdBrg`, `jml`, `potongan`, `ket`) VALUES
(6, 'B-010126-182809', '2026-01-01', 'PMS002', 'brg001', 300, 0, ''),
(7, 'B-010126-182809', '2026-01-01', 'PMS002', 'barang002', 100, 0, ''),
(8, 'B-010126-184203', '2026-01-01', 'PMS002', 'brg002', 100, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `pbnotajual`
--

CREATE TABLE `pbnotajual` (
  `noNota` varchar(20) NOT NULL,
  `tgl` date DEFAULT NULL,
  `kdPelanggan` varchar(20) NOT NULL,
  `kdBrg` varchar(20) NOT NULL,
  `jml` int(8) NOT NULL DEFAULT 0,
  `potongan` int(8) NOT NULL DEFAULT 0,
  `ket` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbnotajual`
--

INSERT INTO `pbnotajual` (`noNota`, `tgl`, `kdPelanggan`, `kdBrg`, `jml`, `potongan`, `ket`) VALUES
('J-010126164836', '2026-01-01', 'plg00001', 'brg002', 5, 0, ''),
('J-010126165317', '2026-01-01', 'plg001', 'barang002', 5, 0, ''),
('J-010126-183242', '2026-01-01', 'plg001', 'brg001', 100, 50000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pbpelanggan`
--

CREATE TABLE `pbpelanggan` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `tgl_masuk` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbpelanggan`
--

INSERT INTO `pbpelanggan` (`id`, `kode`, `nama`, `alamat`, `telp`, `kota`, `tgl_masuk`) VALUES
(1, 'plg00001', 'Suprianto Simbolon', 'Bekasi', '085722303124', 'Kota Bekasi', '2025-12-07'),
(2, 'plg001', 'Rizky Bagas Ganteng', 'Pekanbaru', '085722303124', 'Kota Deltamas', '2025-12-26');

-- --------------------------------------------------------

--
-- Table structure for table `pbpemasok`
--

CREATE TABLE `pbpemasok` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `tgl_masuk` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbpemasok`
--

INSERT INTO `pbpemasok` (`id`, `kode`, `nama`, `alamat`, `telp`, `kota`, `tgl_masuk`) VALUES
(3, 'PMS002', 'PT. Modern Dekorindo Grup', 'Jakarta Timur', '085722303124', 'Cengkareng Timur', '2025-12-26');

-- --------------------------------------------------------

--
-- Table structure for table `pbuser`
--

CREATE TABLE `pbuser` (
  `id` tinyint(2) NOT NULL,
  `uname` varchar(20) NOT NULL,
  `upass` varchar(100) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `level` int(1) NOT NULL DEFAULT 2,
  `tgl_masuk` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `pbuser`
--

INSERT INTO `pbuser` (`id`, `uname`, `upass`, `nama`, `email`, `level`, `tgl_masuk`) VALUES
(1, 'admin', '$2y$10$9rjK5KjWZYjAPCLUoh3YXOR82MkihgvORS4iPjbTdutzGq5Ff8dwi', 'Sains Data Industri', 'bagas@inventory.com', 1, '2013-04-23 20:03:15'),
(2, 'operator', 'operator', 'Zain Iqbal Saputra', 'phpbego@gmail.com', 2, '2014-03-30 03:32:05'),
(3, 'zainiqbal', '$2y$10$4BOeK5pLdh0YlmxKjGIQu.XcqnsTRxsBtMkVKSWv6Fsr2wbv0TUYO', 'Zain Iqbal', 'zainiqbal@inventory.com', 2, '2025-12-07 14:10:27'),
(4, 'owner', '$2y$10$Fc8HQrj8UjRlUWhItKAo1OBShLP3Ifx8hbqbqjWlgpB/fIpMwZ5mG', 'Owner Plafon', 'owner@gmail.com', 1, '2025-12-24 08:46:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pbbarang`
--
ALTER TABLE `pbbarang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `pbnotabeli`
--
ALTER TABLE `pbnotabeli`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kdPemasok` (`kdPemasok`),
  ADD KEY `kdBrg` (`kdBrg`);

--
-- Indexes for table `pbnotajual`
--
ALTER TABLE `pbnotajual`
  ADD KEY `kdPelanggan` (`kdPelanggan`),
  ADD KEY `kdBrg` (`kdBrg`);

--
-- Indexes for table `pbpelanggan`
--
ALTER TABLE `pbpelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `pbpemasok`
--
ALTER TABLE `pbpemasok`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `pbuser`
--
ALTER TABLE `pbuser`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uname` (`uname`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pbbarang`
--
ALTER TABLE `pbbarang`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pbnotabeli`
--
ALTER TABLE `pbnotabeli`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pbpelanggan`
--
ALTER TABLE `pbpelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pbpemasok`
--
ALTER TABLE `pbpemasok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pbuser`
--
ALTER TABLE `pbuser`
  MODIFY `id` tinyint(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pbnotabeli`
--
ALTER TABLE `pbnotabeli`
  ADD CONSTRAINT `pbnotabeli_ibfk_1` FOREIGN KEY (`kdPemasok`) REFERENCES `pbpemasok` (`kode`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pbnotabeli_ibfk_2` FOREIGN KEY (`kdBrg`) REFERENCES `pbbarang` (`kode`) ON UPDATE CASCADE;

--
-- Constraints for table `pbnotajual`
--
ALTER TABLE `pbnotajual`
  ADD CONSTRAINT `pbnotajual_ibfk_1` FOREIGN KEY (`kdPelanggan`) REFERENCES `pbpelanggan` (`kode`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pbnotajual_ibfk_2` FOREIGN KEY (`kdBrg`) REFERENCES `pbbarang` (`kode`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
