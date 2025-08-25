-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 24, 2025 at 06:32 AM
-- Server version: 9.1.0
-- PHP Version: 8.1.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lottery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500'),
(2, 'joko', '9ba0009aa81e794e628a04b51eaf7d7f');

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `admin_id`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, NULL, 'UPDATE', 'Mengupdate draw ID ', '::1', '2025-05-23 09:06:40'),
(2, NULL, 'UPDATE', 'Mengupdate draw ID ', '::1', '2025-05-23 09:07:38'),
(3, NULL, 'UPDATE', 'Mengupdate draw ID 120', '::1', '2025-05-23 09:23:20'),
(4, NULL, 'UPDATE', 'Mengupdate draw ID 117', '::1', '2025-05-23 10:26:44'),
(5, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 10:34:50'),
(6, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 10:34:59'),
(7, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 10:35:04'),
(8, NULL, 'UPDATE', 'Mengupdate draw ID 130', '::1', '2025-05-23 10:35:09'),
(9, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 11:29:35'),
(10, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 11:29:47'),
(11, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 11:29:54'),
(12, NULL, 'UPDATE', 'Mengupdate draw ID 133', '::1', '2025-05-23 11:30:38'),
(13, NULL, 'UPDATE', 'Mengupdate draw ID 133', '::1', '2025-05-23 11:39:11'),
(14, NULL, 'UPDATE', 'Mengupdate draw ID 133', '::1', '2025-05-23 11:45:36'),
(15, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 13:17:19'),
(16, NULL, 'INSERT', 'Menambahkan draw baru', '::1', '2025-05-23 13:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `draws`
--

DROP TABLE IF EXISTS `draws`;
CREATE TABLE IF NOT EXISTS `draws` (
  `id` int NOT NULL AUTO_INCREMENT,
  `draw_date` date DEFAULT NULL,
  `period` varchar(50) DEFAULT NULL,
  `prize_type` enum('prize1','prize2','prize3') DEFAULT NULL,
  `numbers` varchar(255) DEFAULT NULL,
  `draw_time` time DEFAULT NULL,
  `status` enum('pending','finished') DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `draws`
--

INSERT INTO `draws` (`id`, `draw_date`, `period`, `prize_type`, `numbers`, `draw_time`, `status`, `created_at`) VALUES
(143, '2025-05-23', NULL, 'prize1', '6,1,8,3', '21:12:00', 'finished', '2025-05-23 21:13:07'),
(132, '2025-05-23', NULL, 'prize2', '5,9,1,8', '18:29:00', 'finished', '2025-05-23 18:29:47'),
(131, '2025-05-23', NULL, 'prize3', '2,8,9,1', '18:29:00', 'finished', '2025-05-23 18:29:35'),
(130, '2025-05-22', NULL, 'prize1', '1,4,6,7', '17:34:00', 'finished', '2025-05-23 17:35:04'),
(129, '2025-05-22', NULL, 'prize2', '2,2,2,2', '17:34:00', 'finished', '2025-05-23 17:34:59'),
(128, '2025-05-22', NULL, 'prize3', '1,1,1,1', '17:34:00', 'finished', '2025-05-23 17:34:50'),
(127, '2025-05-19', NULL, 'prize1', '2,4,4,4', '13:01:00', 'finished', '2025-05-23 13:01:52'),
(126, '2025-05-19', NULL, 'prize2', '2,4,5,6', '13:01:00', 'finished', '2025-05-23 13:01:35'),
(125, '2025-05-19', NULL, 'prize3', '2,5,7,9', '13:01:00', 'finished', '2025-05-23 13:01:25'),
(124, '2025-05-18', NULL, 'prize1', '1,1,8,9', '13:00:00', 'finished', '2025-05-23 13:01:10'),
(122, '2025-05-18', NULL, 'prize2', '2,5,9,1', '13:00:00', 'finished', '2025-05-23 13:00:17'),
(121, '2025-05-18', NULL, 'prize3', '5,5,8,0', '12:59:00', 'finished', '2025-05-23 13:00:00'),
(120, '2025-05-17', NULL, 'prize1', '3,5,6,1', '21:00:00', 'finished', '2025-05-21 21:00:29'),
(119, '2025-05-17', NULL, 'prize2', '2,7,7,9', '20:59:00', 'finished', '2025-05-21 21:00:17'),
(115, '2025-05-20', NULL, 'prize1', '1,0,8,9', '18:04:00', 'finished', '2025-05-21 18:05:00'),
(114, '2025-05-20', NULL, 'prize2', '8,7,7,5', '18:04:00', 'finished', '2025-05-21 18:04:51'),
(113, '2025-05-20', NULL, 'prize3', '1,5,8,9', '18:04:00', 'finished', '2025-05-21 18:04:42'),
(117, '2025-05-21', NULL, 'prize1', '2,1,8,9', '20:25:00', 'finished', '2025-05-21 20:25:58'),
(111, '2025-05-21', NULL, 'prize2', '1,5,7,8', '16:47:00', 'finished', '2025-05-21 16:47:21'),
(110, '2025-05-21', NULL, 'prize3', '2,3,4,6', '16:46:00', 'finished', '2025-05-21 16:47:03'),
(109, '2025-05-16', NULL, 'prize1', '1,8,9,1', '20:25:00', 'finished', '2025-05-16 20:25:19'),
(108, '2025-05-16', NULL, 'prize2', '0,1,8,9', '20:24:00', 'finished', '2025-05-16 20:25:07'),
(107, '2025-05-16', NULL, 'prize3', '9,8,1,8', '20:21:00', 'finished', '2025-05-16 20:21:51'),
(105, '2025-05-15', NULL, 'prize1', '3,6,1,9', '17:28:00', 'finished', '2025-05-16 17:41:27'),
(104, '2025-05-15', NULL, 'prize2', '7,8,1,0', '17:40:00', 'finished', '2025-05-16 17:40:59'),
(103, '2025-05-15', NULL, 'prize3', '1,0,5,3', '17:40:00', 'finished', '2025-05-16 17:40:43');

-- --------------------------------------------------------

--
-- Table structure for table `draw_results`
--

DROP TABLE IF EXISTS `draw_results`;
CREATE TABLE IF NOT EXISTS `draw_results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `draw_date` date DEFAULT NULL,
  `draw_time` time DEFAULT NULL,
  `prize_type` varchar(20) DEFAULT NULL,
  `period` varchar(20) DEFAULT NULL,
  `number_result` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

DROP TABLE IF EXISTS `kontak`;
CREATE TABLE IF NOT EXISTS `kontak` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text,
  `tanggal` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(1, 'bonar', 'bonar@gmail.com', 'saya menang prize 1', '2025-05-15 13:48:27');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
