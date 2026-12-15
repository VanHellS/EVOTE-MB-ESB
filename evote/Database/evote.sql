CREATE DATABASE IF NOT EXISTS `evote` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `evote`;

-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: evote
-- ------------------------------------------------------
-- Server version	8.0.30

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
INSERT INTO `t_admin` VALUES (1,'amel','$2y$10$fXBPIspcPfw26t6mjHOTYuZCMPhnRi1QPncyWXcJYrzDbkTuzzWBe');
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
  `token` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_t_golput_nis_periode` (`token`,`periode`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
INSERT INTO `t_kandidat` VALUES (1,1,'PUTRI AYU NAAFI KHOIRIYAH PRASTIWI','2026-2027/1-putri-ayu-naafi-khoiriyah-prastiwi.jpeg','Mewujudkan organisasi marching band esb yang sehat secara finansial, berdaya dukung tinggi, dan berkelanjutan dengan budaya apresiasi, kolaborasi, dan profesionalisme.','1. Membangun stabilitas finansial\r\n2. Mengembangkan potensi & apresiasi bagi tiap pengurus dan anggota\r\n3. Penguatan struktur SDM melalui kolaborasi strategis\r\n4. Membangun budaya organisasi yang profesional, kolaboratif, dan adaptif','2026/2027'),(2,2,'DELLA PUSPITA SARI','2026-2027/2-della-puspita-sari.jpeg','Mewujudkan kepengurusan Marching Band Ekalavya Suara Brawijaya yang profesional, solid, dan berdaya guna, serta mampu mengembangkan program kerja yang produktif, berkelanjutan, dan bermanfaat bagi organisasi.','1. Meningkatkan Tata Kelola Kepengurusan\r\n2. Memperkuat Kualitas Internal Organisasi\r\n3. Menghasilkan program kerja yang produktif dan berkelanjutan\r\n4. Membangun kerja sama dengan berbagai pihak di dalam maupun luar kampus untuk mendukung kegiatan dan perkembangan organisasi.','2026/2027'),(3,3,'SALMA DEVITASARI','2026-2027/3-salma-devitasari.jpeg','Mewujudkan Marching Band Ekalavya Suara Brawijaya yang solid, disiplin, dan berkembang secara berkelanjutan melalui peningkatan kualitas anggota serta pengelolaan organisasi yang tertata.','1. Membangun budaya organisasi yang tertata dan suportif\r\n2. Mengoptimalkan perkembangan anggota secara hard skill dan soft skill\r\n3. Mengupayakan pemanfaatan fasilitas dan tenaga yang ada secara efektif agar kegiatan tetap produktif.\r\n4. Menjalin dan menjaga hubungan baik dengan pihak internal maupun eksternal','2026/2027'),(4,1,'M. FARHAN ZAKY','2027-2028/1-m-farhan-zaky.jpeg','Menjadikan marching band sebagai rumah kolaborasi yang harmonis, adaptif, dan berintegritas dengan mengutamakan pengembangan sumber daya manusia dan kualitas organisasi internal.','1. Mengoptimalkan tata kelola dan pola regenerasi organisasi melalui mekanisme kerja serta alur pembinaan yang terarah dan berkelanjutan. \r\n2. Merevitalisasi program kerja internal di setiap departemen agar lebih relevan dengan kebutuhan anggota, kreatif, dan berdampak nyata. \r\n3. Memperkuat komunikasi serta budaya apresiasi untuk membangun ekosistem kolaborasi antar-divisi yang terbuka dan saling menghargai.','2027/2028'),(5,2,'HARIS ALFARISY','2027-2028/2-haris-alfarisy.jpeg','Mewujudkan Ekalavya Suara Brawijaya sebagai organisasi yang solid, inklusif, dan berprestasi dengan memperkuat regenerasi, mengembangkan potensi anggota, serta menghasilkan karya yang inovatif dan berkelanjutan.','1. Peningkatan Solidaritas dan Rasa Memiliki \r\n2. Evaluasi dan Monitoring Sistem Kerja Organisasi \r\n3. Peningkatan Regenerasi Anggota \r\n4. Mengadakan Penampilan dan Karya Organisasi','2027/2028'),(6,3,'ADITYA RAHMAT ILLAHI','2027-2028/3-aditya-rahmat-illahi.jpeg','Mewujudkan MB Ekalavya Suara Brawijaya sebagai organisasi yang mampu membangun regenerasi berkelanjutan melalui pengembangan potensi, keterlibatan aktif, dan keberlangsungan setiap anggotanya.','1. Mengembangkan pendekatan pengenalan dan perekrutan anggota yang mampu memperlihatkan pengalaman serta peluang pengembangan diri di MB ESB, bukan hanya memperkenalkan kegiatan dan prestasi organisasi. \r\n2. Menciptakan ruang pengembangan bagi anggota sesuai dengan potensi, minat, dan kemampuan masing-masing agar setiap anggota memiliki kesempatan untuk berkontribusi. \r\n3. Membangun sistem keanggotaan yang memperhatikan keberlanjutan keterlibatan anggota, termasuk memberikan ruang bagi anggota yang mengalami kendala untuk tetap terhubung dan kembali aktif dalam organisasi. \r\n4. Mendorong keterlibatan anggota dalam menjaga keberlangsungan organisasi melalui kontribusi dan tanggung jawab yang berkesinambungan.','2027/2028');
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
  `token` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_t_pemilih_nis_periode` (`token`,`periode`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_pemilih`
--

LOCK TABLES `t_pemilih` WRITE;
/*!40000 ALTER TABLE `t_pemilih` DISABLE KEYS */;
INSERT INTO `t_pemilih` VALUES (73,'123','2027/2028'),(67,'2301','2027/2028'),(66,'2302','2027/2028'),(64,'2303','2027/2028'),(71,'2304','2027/2028'),(63,'2305','2027/2028'),(69,'2306','2027/2028'),(72,'2307','2027/2028'),(70,'2308','2027/2028'),(62,'2309','2027/2028'),(65,'2310','2027/2028'),(68,'2311','2027/2028'),(61,'2401','2027/2028'),(55,'2402','2027/2028'),(59,'2403','2027/2028'),(60,'2404','2027/2028'),(52,'2405','2027/2028'),(25,'2406','2027/2028'),(58,'2407','2027/2028'),(56,'2408','2027/2028'),(54,'2409','2027/2028'),(24,'2410','2027/2028'),(23,'2411','2027/2028'),(57,'2412','2027/2028'),(53,'2413','2027/2028'),(40,'2501','2027/2028'),(44,'2502','2027/2028'),(45,'2503','2027/2028'),(39,'2504','2027/2028'),(46,'2505','2027/2028'),(41,'2506','2027/2028'),(47,'2507','2027/2028'),(43,'2508','2027/2028'),(36,'2509','2027/2028'),(50,'2510','2027/2028'),(48,'2511','2027/2028'),(51,'2512','2027/2028'),(34,'2513','2027/2028'),(35,'2514','2027/2028'),(22,'2515','2027/2028'),(21,'2516','2027/2028'),(42,'2517','2027/2028'),(38,'2518','2027/2028'),(49,'2519','2027/2028'),(37,'2520','2027/2028'),(26,'2601','2027/2028'),(29,'2602','2027/2028'),(32,'2603','2027/2028'),(28,'2604','2027/2028'),(27,'2605','2027/2028'),(31,'2606','2027/2028'),(30,'2607','2027/2028'),(33,'2608','2027/2028');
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
  `token` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_suara`
--

LOCK TABLES `t_suara` WRITE;
/*!40000 ALTER TABLE `t_suara` DISABLE KEYS */;
INSERT INTO `t_suara` VALUES (21,'2516',4,'K03','2027/2028'),(22,'2515',4,'K03','2027/2028'),(23,'2411',5,'K02','2027/2028'),(24,'2410',4,'K02','2027/2028'),(25,'2406',5,'K02','2027/2028'),(26,'2601',4,'K03','2027/2028'),(27,'2605',4,'K03','2027/2028'),(28,'2604',4,'K03','2027/2028'),(29,'2602',4,'K03','2027/2028'),(30,'2607',4,'K03','2027/2028'),(31,'2606',5,'K03','2027/2028'),(32,'2603',4,'K03','2027/2028'),(33,'2608',5,'K03','2027/2028'),(34,'2513',4,'K03','2027/2028'),(35,'2514',4,'K03','2027/2028'),(36,'2509',5,'K02','2027/2028'),(37,'2520',5,'K03','2027/2028'),(38,'2518',4,'K03','2027/2028'),(39,'2504',4,'K03','2027/2028'),(40,'2501',4,'K03','2027/2028'),(41,'2506',4,'K03','2027/2028'),(42,'2517',4,'K03','2027/2028'),(43,'2508',6,'K03','2027/2028'),(44,'2502',4,'K02','2027/2028'),(45,'2503',4,'K03','2027/2028'),(46,'2505',4,'K03','2027/2028'),(47,'2507',5,'K03','2027/2028'),(48,'2511',4,'K03','2027/2028'),(49,'2519',4,'K03','2027/2028'),(50,'2510',4,'K03','2027/2028'),(51,'2512',4,'K02','2027/2028'),(52,'2405',4,'K02','2027/2028'),(53,'2413',6,'K02','2027/2028'),(54,'2409',4,'K02','2027/2028'),(55,'2402',4,'K02','2027/2028'),(56,'2408',4,'K02','2027/2028'),(57,'2412',4,'K02','2027/2028'),(58,'2407',4,'K02','2027/2028'),(59,'2403',4,'K02','2027/2028'),(60,'2404',6,'K02','2027/2028'),(61,'2401',4,'K02','2027/2028'),(62,'2309',4,'K02','2027/2028'),(63,'2305',4,'K02','2027/2028'),(64,'2303',4,'K02','2027/2028'),(65,'2310',4,'K02','2027/2028'),(66,'2302',4,'K02','2027/2028'),(67,'2301',4,'K02','2027/2028'),(68,'2311',6,'K02','2027/2028'),(69,'2306',4,'K02','2027/2028'),(70,'2308',4,'K02','2027/2028'),(71,'2304',4,'K02','2027/2028'),(72,'2307',4,'K02','2027/2028'),(73,'123',4,'K01','2027/2028');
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
  `periode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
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
INSERT INTO `t_user` VALUES ('123','Ryan Aqil Fajari','K01','L','Y','2027/2028'),('2301','Putri Ayu Naafi K.P.','K02','P','Y','2027/2028'),('2302','Dian Aura Izzanti','K02','P','Y','2027/2028'),('2303','Maria VIanney Prima W.','K02','P','Y','2027/2028'),('2304','Della Puspita Sari','K02','P','Y','2027/2028'),('2305','Amalia Syah W.','K02','P','Y','2027/2028'),('2306','Nathasya Najwa K.','K02','P','Y','2027/2028'),('2307','Salma Devitasari','K02','P','Y','2027/2028'),('2308','Nadiyah Muthmainnah','K02','P','Y','2027/2028'),('2309','Naura ANindya A.','K02','P','Y','2027/2028'),('2310','Nilu Octaviani Alma','K02','P','Y','2027/2028'),('2311','Tengku Ahmadiansyah','K02','L','Y','2027/2028'),('2401','Angely Salwa Rahmadiyah','K02','P','Y','2027/2028'),('2402','Mayla Purfitasari','K02','P','Y','2027/2028'),('2403','Alfajerin Nuri Sabila','K02','P','Y','2027/2028'),('2404','Salma Dwi Setiaji','K02','P','Y','2027/2028'),('2405','Saldhin Ayu Trisnanti','K02','P','Y','2027/2028'),('2406','Haris Alfarisy','K02','L','Y','2027/2028'),('2407','Ayu Amelia Putri','K02','P','Y','2027/2028'),('2408','Anggita Salsabila I.P.','K02','P','Y','2027/2028'),('2409','Rajwa Hasna Faiza','K02','P','Y','2027/2028'),('2410','Aditya Rahmat I.','K02','L','Y','2027/2028'),('2411','Muhammad Farhan Zaky','K02','L','Y','2027/2028'),('2412','Natha Gentala','K02','P','Y','2027/2028'),('2413','Eka Pratiwi','K02','P','Y','2027/2028'),('2501','Siti Intan Ghassani','K03','P','Y','2027/2028'),('2502','Nafisya Vanya Adzani','K02','P','Y','2027/2028'),('2503','Jasmin Astri Widyarni','K03','P','Y','2027/2028'),('2504','Hasna Azzahningrum','K03','P','Y','2027/2028'),('2505','Nela Carolina Sania Sitepu','K03','P','Y','2027/2028'),('2506','Unique Apriesta Wianda','K03','P','Y','2027/2028'),('2507','Anandya Sabrina J. H','K03','P','Y','2027/2028'),('2508','Andini Aulia Vigianti','K03','P','Y','2027/2028'),('2509','Muhammad Akmalur Rijal','K02','L','Y','2027/2028'),('2510','Gracella Maharani Kuosasih','K03','P','Y','2027/2028'),('2511','Jauzaa Rahwaa Safela','K03','P','Y','2027/2028'),('2512','Rafi Parama','K02','L','Y','2027/2028'),('2513','Farrelia Putri Khoirun Nisa\'','K03','P','Y','2027/2028'),('2514','Faizatur Rohmah','K03','P','Y','2027/2028'),('2515','Amelia Kamila','K03','P','Y','2027/2028'),('2516','Hizqil Lazuardi','K03','L','Y','2027/2028'),('2517','Erica Nurkarimah','K03','P','Y','2027/2028'),('2518','Afif Jazilul Ikhtirom','K03','L','Y','2027/2028'),('2519','Veby Febrianty Fafo','K03','P','Y','2027/2028'),('2520','Fauza Zahrani','K03','P','Y','2027/2028'),('2601','Fitria Kamila Putri R.','K03','P','Y','2027/2028'),('2602','Fitrah Oryza S. M.','K03','L','Y','2027/2028'),('2603','Dinda Kusuma A.','K03','P','Y','2027/2028'),('2604','Muhammad Isa Daud','K03','L','Y','2027/2028'),('2605','Aqila Maharani P.','K03','P','Y','2027/2028'),('2606','Annisa Nur R.','K03','P','Y','2027/2028'),('2607','Muhammad Noor Latif','K03','L','Y','2027/2028'),('2608','Anezka Neza Velika','K03','P','Y','2027/2028');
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

-- Dump completed on 2026-12-12 23:37:26
