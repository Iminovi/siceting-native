-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 08:26 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kb`
--

-- --------------------------------------------------------

--
-- Table structure for table `balita`
--

CREATE TABLE `balita` (
  `id_balita` int(11) NOT NULL,
  `nama_balita` varchar(100) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `tinggi_badan` float DEFAULT NULL,
  `berat_badan` float DEFAULT NULL,
  `status_verifikasi` enum('Pending','Valid','Tidak Valid') DEFAULT 'Pending',
  `kecamatan` varchar(50) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `balita`
--

INSERT INTO `balita` (`id_balita`, `nama_balita`, `tgl_lahir`, `jk`, `tinggi_badan`, `berat_badan`, `status_verifikasi`, `kecamatan`, `kelurahan`) VALUES
(1, 'sdsas', '2026-03-03', NULL, 23, NULL, 'Valid', 'Tegal Timur', 'Kejambon'),
(2, 'sds', '0000-00-00', NULL, 0, NULL, 'Pending', 'Tegal Selatan', 'Debong Tengah');

-- --------------------------------------------------------

--
-- Table structure for table `bumil`
--

CREATE TABLE `bumil` (
  `id_bumil` int(11) NOT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `usia_kehamilan` int(11) DEFAULT NULL,
  `lila` float DEFAULT NULL,
  `status_verifikasi` enum('Pending','Valid','Tidak Valid') DEFAULT 'Pending',
  `kecamatan` varchar(50) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bumil`
--

INSERT INTO `bumil` (`id_bumil`, `nama_ibu`, `usia_kehamilan`, `lila`, `status_verifikasi`, `kecamatan`, `kelurahan`) VALUES
(1, 'ssds', 23, 23, 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `catin`
--

CREATE TABLE `catin` (
  `id_catin` int(11) NOT NULL,
  `nama_pria` varchar(100) DEFAULT NULL,
  `nama_wanita` varchar(100) DEFAULT NULL,
  `tgl_periksa` date DEFAULT NULL,
  `hasil_lab` text DEFAULT NULL,
  `status_verifikasi` enum('Pending','Valid','Tidak Valid') DEFAULT 'Pending',
  `kecamatan` varchar(50) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catin`
--

INSERT INTO `catin` (`id_catin`, `nama_pria`, `nama_wanita`, `tgl_periksa`, `hasil_lab`, `status_verifikasi`, `kecamatan`, `kelurahan`) VALUES
(1, 'warmun', 'bedebah', '2026-03-03', 'xsa', 'Valid', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pasca_salin`
--

CREATE TABLE `pasca_salin` (
  `id_pasca` int(11) NOT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `metode_kb` varchar(50) DEFAULT NULL,
  `kondisi_bayi` text DEFAULT NULL,
  `status_verifikasi` enum('Pending','Valid','Tidak Valid') DEFAULT 'Pending',
  `kecamatan` varchar(50) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasca_salin`
--

INSERT INTO `pasca_salin` (`id_pasca`, `nama_ibu`, `metode_kb`, `kondisi_bayi`, `status_verifikasi`, `kecamatan`, `kelurahan`) VALUES
(1, 'vddv', 'IUD', 'fdf', 'Valid', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','plkb','tpk') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'admin', '123', 'admin'),
(2, 'kb', '123', 'plkb'),
(3, 'tpk', '123', 'tpk');

-- --------------------------------------------------------

--
-- Table structure for table `wilayah`
--

CREATE TABLE `wilayah` (
  `id_wilayah` int(11) NOT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wilayah`
--

INSERT INTO `wilayah` (`id_wilayah`, `kecamatan`, `kelurahan`) VALUES
(1, 'Tegal Timur', 'Kejambon'),
(2, 'Tegal Timur', 'Slerok'),
(3, 'Tegal Timur', 'Panggung'),
(4, 'Tegal Barat', 'Tegalsari'),
(5, 'Tegal Barat', 'Muarareja'),
(6, 'Tegal Barat', 'Pekauman'),
(7, 'Tegal Selatan', 'Debong Tengah'),
(8, 'Tegal Selatan', 'Randugunting'),
(9, 'Margadana', 'Sumurpanggang'),
(10, 'Margadana', 'Kaligangsa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balita`
--
ALTER TABLE `balita`
  ADD PRIMARY KEY (`id_balita`);

--
-- Indexes for table `bumil`
--
ALTER TABLE `bumil`
  ADD PRIMARY KEY (`id_bumil`);

--
-- Indexes for table `catin`
--
ALTER TABLE `catin`
  ADD PRIMARY KEY (`id_catin`);

--
-- Indexes for table `pasca_salin`
--
ALTER TABLE `pasca_salin`
  ADD PRIMARY KEY (`id_pasca`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `wilayah`
--
ALTER TABLE `wilayah`
  ADD PRIMARY KEY (`id_wilayah`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balita`
--
ALTER TABLE `balita`
  MODIFY `id_balita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bumil`
--
ALTER TABLE `bumil`
  MODIFY `id_bumil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `catin`
--
ALTER TABLE `catin`
  MODIFY `id_catin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pasca_salin`
--
ALTER TABLE `pasca_salin`
  MODIFY `id_pasca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wilayah`
--
ALTER TABLE `wilayah`
  MODIFY `id_wilayah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
