CREATE DATABASE IF NOT EXISTS `evote` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `evote`;

-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: evote
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `t_admin`
--

DROP TABLE IF EXISTS `t_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_admin`
--

LOCK TABLES `t_admin` WRITE;
/*!40000 ALTER TABLE `t_admin` DISABLE KEYS */;
INSERT INTO `t_admin` VALUES (1,'Parjak.','$2y$10$fXBPIspcPfw26t6mjHOTYuZCMPhnRi1QPncyWXcJYrzDbkTuzzWBe');
/*!40000 ALTER TABLE `t_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_golput`
--

DROP TABLE IF EXISTS `t_golput`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_golput` (
  `id` int NOT NULL AUTO_INCREMENT,
  `token` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_t_golput_nis_periode` (`token`,`periode`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_golput`
--

LOCK TABLES `t_golput` WRITE;
/*!40000 ALTER TABLE `t_golput` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_golput` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_kandidat`
--

DROP TABLE IF EXISTS `t_kandidat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_kandidat` (
  `id_kandidat` int NOT NULL AUTO_INCREMENT,
  `no_urut` int NOT NULL DEFAULT '1',
  `nama_calon` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_kandidat`),
  UNIQUE KEY `uk_t_kandidat_periode_urut` (`periode`,`no_urut`),
  KEY `idx_t_kandidat_periode` (`periode`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_kandidat`
--

LOCK TABLES `t_kandidat` WRITE;
/*!40000 ALTER TABLE `t_kandidat` DISABLE KEYS */;
INSERT INTO `t_kandidat` VALUES (1,1,'PUTRI AYU NAAFI KHOIRIYAH PRASTIWI','2026-2027/1-putri-ayu-naafi-khoiriyah-prastiwi.jpeg','Mewujudkan organisasi marching band esb yang sehat secara finansial, berdaya dukung tinggi, dan berkelanjutan dengan budaya apresiasi, kolaborasi, dan profesionalisme.','1. Membangun stabilitas finansial\r\n2. Mengembangkan potensi & apresiasi bagi tiap pengurus dan anggota\r\n3. Penguatan struktur SDM melalui kolaborasi strategis\r\n4. Membangun budaya organisasi yang profesional, kolaboratif, dan adaptif','2026/2027'),(2,2,'DELLA PUSPITA SARI','2026-2027/2-della-puspita-sari.jpeg','Mewujudkan kepengurusan Marching Band Ekalavya Suara Brawijaya yang profesional, solid, dan berdaya guna, serta mampu mengembangkan program kerja yang produktif, berkelanjutan, dan bermanfaat bagi organisasi.','1. Meningkatkan Tata Kelola Kepengurusan\r\n2. Memperkuat Kualitas Internal Organisasi\r\n3. Menghasilkan program kerja yang produktif dan berkelanjutan\r\n4. Membangun kerja sama dengan berbagai pihak di dalam maupun luar kampus untuk mendukung kegiatan dan perkembangan organisasi.','2026/2027'),(3,3,'SALMA DEVITASARI','2026-2027/3-salma-devitasari.jpeg','Mewujudkan Marching Band Ekalavya Suara Brawijaya yang solid, disiplin, dan berkembang secara berkelanjutan melalui peningkatan kualitas anggota serta pengelolaan organisasi yang tertata.','1. Membangun budaya organisasi yang tertata dan suportif\r\n2. Mengoptimalkan perkembangan anggota secara hard skill dan soft skill\r\n3. Mengupayakan pemanfaatan fasilitas dan tenaga yang ada secara efektif agar kegiatan tetap produktif.\r\n4. Menjalin dan menjaga hubungan baik dengan pihak internal maupun eksternal','2026/2027'),(4,1,'Kandidat 01 (2027/2028)','default.png','Mewujudkan korps yang adaptif, berintegritas, dan unggul.','Memperkuat budaya disiplin latihan dan transparansi program kerja.','2027/2028'),(5,2,'Kandidat 02 (2027/2028)','default.png','Menjadikan organisasi sebagai ruang tumbuh yang inklusif.','Mendorong keterlibatan aktif seluruh anggota serta pengembangan talenta.','2027/2028'),(6,3,'Kandidat 03 (2027/2028)','default.png','Menjaga tradisi prestasi sekaligus pembaruan sistem kerja.','Menyelaraskan manajemen perlengkapan, jadwal, dan kesiapan tampil.','2027/2028');
/*!40000 ALTER TABLE `t_kandidat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_kelas`
--

DROP TABLE IF EXISTS `t_kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_kelas` (
  `id_kelas` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_kelas`
--

LOCK TABLES `t_kelas` WRITE;
/*!40000 ALTER TABLE `t_kelas` DISABLE KEYS */;
INSERT INTO `t_kelas` VALUES ('K01','Dewan Ekslusif/Desif'),('K02','Pengurus'),('K03','Anggota');
/*!40000 ALTER TABLE `t_kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_konfigurasi`
--

DROP TABLE IF EXISTS `t_konfigurasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_konfigurasi` (
  `id_konfig` int NOT NULL AUTO_INCREMENT,
  `nama_konfig` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_konfig` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_konfig`),
  UNIQUE KEY `uk_nama_konfig` (`nama_konfig`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_konfigurasi`
--

LOCK TABLES `t_konfigurasi` WRITE;
/*!40000 ALTER TABLE `t_konfigurasi` DISABLE KEYS */;
INSERT INTO `t_konfigurasi` VALUES (1,'periode_aktif','2027/2028'),(2,'waktu_vote','45'),(3,'daftar_periode','2026/2027,2027/2028');
/*!40000 ALTER TABLE `t_konfigurasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_pemilih`
--

DROP TABLE IF EXISTS `t_pemilih`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_pemilih` (
  `id` int NOT NULL AUTO_INCREMENT,
  `token` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_t_pemilih_nis_periode` (`token`,`periode`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_pemilih`
--

LOCK TABLES `t_pemilih` WRITE;
/*!40000 ALTER TABLE `t_pemilih` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_pemilih` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_suara`
--

DROP TABLE IF EXISTS `t_suara`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_suara` (
  `id_suara` int NOT NULL AUTO_INCREMENT,
  `token` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` int NOT NULL,
  `id_kelas` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_suara`),
  KEY `idx_t_suara_kandidat` (`id_kandidat`),
  KEY `idx_t_suara_kelas` (`id_kelas`),
  KEY `idx_t_suara_periode` (`periode`),
  KEY `fk_t_suara_user` (`token`),
  CONSTRAINT `fk_t_suara_kandidat` FOREIGN KEY (`id_kandidat`) REFERENCES `t_kandidat` (`id_kandidat`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_t_suara_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `t_kelas` (`id_kelas`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_suara`
--

LOCK TABLES `t_suara` WRITE;
/*!40000 ALTER TABLE `t_suara` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_suara` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_user`
--

DROP TABLE IF EXISTS `t_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_user` (
  `id_user` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kelas` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `pemilih` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Y',
  `periode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id_user`,`periode`),
  KEY `idx_t_user_id_kelas` (`id_kelas`),
  CONSTRAINT `fk_t_user_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `t_kelas` (`id_kelas`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_user`
--

LOCK TABLES `t_user` WRITE;
/*!40000 ALTER TABLE `t_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'evote'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-23  9:41:58
