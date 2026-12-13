-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for uas_251011750124
CREATE DATABASE IF NOT EXISTS `uas_251011750124` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `uas_251011750124`;

-- Dumping structure for table uas_251011750124.tb_agenda
CREATE TABLE IF NOT EXISTS `tb_agenda` (
  `id_agenda` int NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `penyelenggara` varchar(100) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_agenda`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table uas_251011750124.tb_agenda: ~0 rows (approximately)
INSERT INTO `tb_agenda` (`id_agenda`, `nama_kegiatan`, `tanggal`, `waktu`, `lokasi`, `penyelenggara`, `deskripsi`, `gambar`) VALUES
	(1, 'Seminar Nasional AI & Teknologi', '2026-05-12', '08:00:00', 'Aula Utama Kampus', 'Himpunan Mahasiswa Informatika', 'Seminar tentang perkembangan Artificial Intelligence di era digital.', '1797191050_Seminar tentang perkembangan Artificial Intelligence di era digital.jpg'),
	(2, 'Seminar Nasional Sistem Informasi "Welcome to the Power of Artificial Intelligence Era: Digital Transformation, Human Collaboration, and Vision of the Future".', '2024-01-27', '08:00:00', 'Online', 'Program Studi Sistem Informasi', 'Kolaborasi Seminar Nasional Prodi Sistem Informasi Universitas Pamulang dengan Unpam Serang dengan mengusung tema "Welcome to the Power of Artificial Intelligence Era: Digital Transformation, Human Collaboration, and Vision of the Future". Dimana narasumber akan memaparkan materi mengenai Artificial Intelligence dan Data Science.', '1797193184_E-269-poster.jpg');

-- Dumping structure for table uas_251011750124.tb_login
CREATE TABLE IF NOT EXISTS `tb_login` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table uas_251011750124.tb_login: ~1 rows (approximately)
INSERT INTO `tb_login` (`id`, `username`, `password`) VALUES
	(1, 'admin', 'admin123');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
