-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 23, 2026 at 09:40 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evote`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_admin`
--

CREATE TABLE `t_admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `t_admin`
--

INSERT INTO `t_admin` (`id`, `username`, `fullname`, `password`) VALUES
(1, 'admin', 'Administrator', '$2y$10$ldVNO8yWDDKttVVuHzf8i.mZcgcngk1geoKfTMl1dmr6hYhCwKTeK');

-- --------------------------------------------------------

--
-- Table structure for table `t_golput`
--

CREATE TABLE `t_golput` (
  `id_golput` int NOT NULL,
  `nis` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_kandidat`
--

CREATE TABLE `t_kandidat` (
  `id_kandidat` int NOT NULL,
  `nama_calon` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `t_kandidat`
--

INSERT INTO `t_kandidat` (`id_kandidat`, `nama_calon`, `foto`, `visi`, `misi`, `periode`) VALUES
(1, 'PUTRI AYU NAAFI KHOIRIYAH PRASTIWI', '0.07444900 1795426483.jpeg', 'Mewujudkan organisasi marching band esb yang sehat secara finansial, berdaya dukung tinggi, dan berkelanjutan dengan budaya apresiasi, kolaborasi, dan profesionalisme.', '1. Membangun stabilitas finansial\r\n2. Mengembangkan potensi & apresiasi bagi tiap pengurus dan anggota\r\n3. Penguatan struktur SDM melalui kolaborasi strategis\r\n4. Membangun budaya organisasi yang profesional, kolaboratif, dan adaptif', '2026/2027'),
(2, 'DELLA PUSPITA SARI', '0.60793800 1795426534.jpeg', 'Mewujudkan kepengurusan Marching Band Ekalavya Suara Brawijaya yang profesional, solid, dan berdaya guna, serta mampu mengembangkan program kerja yang produktif, berkelanjutan, dan bermanfaat bagi organisasi.', '1. Meningkatkan Tata Kelola Kepengurusan\r\n2. Memperkuat Kualitas Internal Organisasi\r\n3. Menghasilkan program kerja yang produktif dan berkelanjutan\r\n4. Membangun kerja sama dengan berbagai pihak di dalam maupun luar kampus untuk mendukung kegiatan dan perkembangan organisasi.', '2026/2027'),
(3, 'SALMA DEVITASARI', '0.22691000 1795426577.jpeg', 'Mewujudkan Marching Band Ekalavya Suara Brawijaya yang solid, disiplin, dan berkembang secara berkelanjutan melalui peningkatan kualitas anggota serta pengelolaan organisasi yang tertata.', '1. Membangun budaya organisasi yang tertata dan suportif\r\n2. Mengoptimalkan perkembangan anggota secara hard skill dan soft skill\r\n3. Mengupayakan pemanfaatan fasilitas dan tenaga yang ada secara efektif agar kegiatan tetap produktif.\r\n4. Menjalin dan menjaga hubungan baik dengan pihak internal maupun eksternal', '2026/2027');

-- --------------------------------------------------------

--
-- Table structure for table `t_kelas`
--

CREATE TABLE `t_kelas` (
  `id_kelas` varchar(20) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `t_kelas`
--

INSERT INTO `t_kelas` (`id_kelas`, `nama_kelas`) VALUES
('K01', 'Dewan Eksklusif'),
('K02', 'Pengurus'),
('K03', 'Anggota');

-- --------------------------------------------------------

--
-- Table structure for table `t_konfigurasi`
--

CREATE TABLE `t_konfigurasi` (
  `id_konfig` int NOT NULL,
  `nama_konfig` varchar(50) NOT NULL,
  `nilai_konfig` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `t_konfigurasi`
--

INSERT INTO `t_konfigurasi` (`id_konfig`, `nama_konfig`, `nilai_konfig`) VALUES
(1, 'periode_aktif', '2026/2027'),
(2, 'waktu_vote', '45');

-- --------------------------------------------------------

--
-- Table structure for table `t_pemilih`
--

CREATE TABLE `t_pemilih` (
  `id_pemilih` int NOT NULL,
  `nis` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_suara`
--

CREATE TABLE `t_suara` (
  `id_suara` int NOT NULL,
  `nis` varchar(50) NOT NULL,
  `id_kandidat` int NOT NULL,
  `id_kelas` varchar(20) NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_user`
--

CREATE TABLE `t_user` (
  `id_user` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `id_kelas` varchar(20) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `pemilih` enum('Y','N') NOT NULL DEFAULT 'Y'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_admin`
--
ALTER TABLE `t_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `t_golput`
--
ALTER TABLE `t_golput`
  ADD PRIMARY KEY (`id_golput`),
  ADD KEY `idx_golput_nis_periode` (`nis`,`periode`);

--
-- Indexes for table `t_kandidat`
--
ALTER TABLE `t_kandidat`
  ADD PRIMARY KEY (`id_kandidat`),
  ADD KEY `idx_kandidat_periode` (`periode`);

--
-- Indexes for table `t_kelas`
--
ALTER TABLE `t_kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `t_konfigurasi`
--
ALTER TABLE `t_konfigurasi`
  ADD PRIMARY KEY (`id_konfig`),
  ADD UNIQUE KEY `nama_konfig` (`nama_konfig`);

--
-- Indexes for table `t_pemilih`
--
ALTER TABLE `t_pemilih`
  ADD PRIMARY KEY (`id_pemilih`),
  ADD KEY `idx_pemilih_nis_periode` (`nis`,`periode`);

--
-- Indexes for table `t_suara`
--
ALTER TABLE `t_suara`
  ADD PRIMARY KEY (`id_suara`),
  ADD KEY `idx_suara_periode` (`periode`),
  ADD KEY `idx_suara_kandidat` (`id_kandidat`);

--
-- Indexes for table `t_user`
--
ALTER TABLE `t_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `idx_user_kelas` (`id_kelas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_admin`
--
ALTER TABLE `t_admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `t_golput`
--
ALTER TABLE `t_golput`
  MODIFY `id_golput` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_kandidat`
--
ALTER TABLE `t_kandidat`
  MODIFY `id_kandidat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `t_konfigurasi`
--
ALTER TABLE `t_konfigurasi`
  MODIFY `id_konfig` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `t_pemilih`
--
ALTER TABLE `t_pemilih`
  MODIFY `id_pemilih` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `t_suara`
--
ALTER TABLE `t_suara`
  MODIFY `id_suara` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `t_user`
--
ALTER TABLE `t_user`
  ADD CONSTRAINT `fk_user_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `t_kelas` (`id_kelas`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
