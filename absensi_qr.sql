-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 03:03 AM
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
-- Database: `absensi_qr`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `status_telat` varchar(20) DEFAULT NULL,
  `mode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `nip`, `tanggal`, `jam_masuk`, `jam_pulang`, `status`, `unit`, `status_telat`, `mode`) VALUES
(1, '6201020909990002', '2026-02-23', '07:15:14', '07:59:09', 'HADIR', NULL, NULL, NULL),
(2, '6201020909990002', '2026-02-24', '02:24:10', NULL, NULL, NULL, NULL, 'Rapat Lokmin'),
(3, '6201020909990002', '2026-02-24', '02:24:21', NULL, NULL, NULL, NULL, 'Rapat Lokmin'),
(4, '6201020909990002', '2026-02-24', '02:24:32', NULL, NULL, NULL, NULL, 'Rapat Lokmin'),
(5, '6201020909990002', '2026-02-24', '03:00:27', NULL, 'HADIR', NULL, 'TEPAT', 'masuk'),
(6, '6201020909990002', '2026-02-24', '03:00:32', NULL, 'HADIR', NULL, 'TEPAT', 'masuk'),
(7, '6201020909990002', '2026-02-24', '03:00:34', NULL, 'HADIR', NULL, 'TEPAT', 'masuk'),
(8, '6201020909990002', '2026-02-24', '03:00:53', NULL, 'HADIR', NULL, 'TEPAT', 'masuk');

-- --------------------------------------------------------

--
-- Table structure for table `libur`
--

CREATE TABLE `libur` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mode_absen`
--

CREATE TABLE `mode_absen` (
  `id` int(11) NOT NULL,
  `nama_mode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mode_absen`
--

INSERT INTO `mode_absen` (`id`, `nama_mode`) VALUES
(1, 'masuk'),
(2, 'pulang'),
(3, 'briefing'),
(4, 'Apel Pagi'),
(8, 'Rapat Lokmin'),
(9, 'Rapat Mutu');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_qr`
--

CREATE TABLE `pegawai_qr` (
  `id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `file_qr` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_qr`
--

INSERT INTO `pegawai_qr` (`id`, `nip`, `nama`, `file_qr`) VALUES
(1, '6201020909990002', 'Muhammad Hisyam', 'temp/6201020909990002.png');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `hari_kerja` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `jam_masuk`, `jam_pulang`, `hari_kerja`) VALUES
(1, '08:00:00', '16:00:00', '1,2,3,4,5,6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `libur`
--
ALTER TABLE `libur`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mode_absen`
--
ALTER TABLE `mode_absen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai_qr`
--
ALTER TABLE `pegawai_qr`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `libur`
--
ALTER TABLE `libur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mode_absen`
--
ALTER TABLE `mode_absen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pegawai_qr`
--
ALTER TABLE `pegawai_qr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
