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
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `penyelenggara` varchar(100) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_agenda`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table uas_251011750124.tb_agenda: ~0 rows (approximately)
INSERT INTO `tb_agenda` (`id_agenda`, `nama_kegiatan`, `tanggal`, `waktu`, `waktu_selesai`, `lokasi`, `penyelenggara`, `deskripsi`, `gambar`) VALUES
	(1, 'Seminar Nasional AI & Teknologi', '2026-05-12', '08:00:00', '10:00:00', 'Aula Utama Kampus', 'Himpunan Mahasiswa Informatika', 'Seminar tentang perkembangan Artificial Intelligence di era digital.', '1797191050_Seminar tentang perkembangan Artificial Intelligence di era digital.jpg'),
	(5, 'AI-Powered Entrepreneurship: Turning Intelligence into Opportunity', '2027-01-07', '08:00:00', '00:00:00', 'Auditorium Unpam Kampus 1 Pamulang', 'Program Studi Sistem Informasi', 'NATISIA akan dilaksanakan pada 7 Januari 2027 dengan menghadirkan Edy Fajar Prasetyo, S.P., M.M. dan Dendi Sunardi, S.S., M.Kom. sebagai narasumber. Kegiatan ini mengangkat tema “AI-Powered Entrepreneurship: Turning Intelligence into Opportunity”. Tema tersebut dipilih untuk menekankan bahwa kecerdasan artifisial tidak hanya dapat dimanfaatkan untuk meningkatkan efisiensi, tetapi juga dapat menjadi sarana untuk menemukan, mengembangkan, dan menguji peluang usaha.', '1797221097_98987769-2ab9-4316-80f8-7223afc79659.jpeg');

-- Dumping structure for table uas_251011750124.tb_login
CREATE TABLE IF NOT EXISTS `tb_login` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table uas_251011750124.tb_login: ~1 rows (approximately)
INSERT INTO `tb_login` (`id`, `username`, `password`) VALUES
	(2, 'elsa', 'elsa123'),
	(3, 'admin', 'admin123');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
