-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 14, 2025 at 05:44 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_trashbin`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` int NOT NULL AUTO_INCREMENT,
  `complaint_type` enum('bin','truck') NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_type`, `description`, `location`, `created_at`) VALUES
(1, 'bin', 'gdxfbx', 'zxgxd', '2025-05-06 13:34:05'),
(2, 'bin', 'afsdf', 'afaf', '2025-05-06 13:40:28'),
(3, 'bin', 'akjflksndmv', 'zvckk', '2025-05-06 16:52:53');

-- --------------------------------------------------------

--
-- Table structure for table `smart_trashbin`
--

DROP TABLE IF EXISTS `smart_trashbin`;
CREATE TABLE IF NOT EXISTS `smart_trashbin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `location` varchar(255) NOT NULL,
  `status` enum('Empty','Half Full','Full') NOT NULL,
  `lat` varchar(30) NOT NULL,
  `lng` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `smart_trashbin`
--

INSERT INTO `smart_trashbin` (`id`, `location`, `status`, `lat`, `lng`) VALUES
(1, 'MG Road', 'Full', '', ''),
(2, 'Indiranagar', 'Half Full', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `smart_trash_bin`
--

DROP TABLE IF EXISTS `smart_trash_bin`;
CREATE TABLE IF NOT EXISTS `smart_trash_bin` (
  `id` int NOT NULL,
  `lat` float NOT NULL,
  `lon` float NOT NULL,
  `wet` int NOT NULL,
  `dry` int NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trucks`
--

DROP TABLE IF EXISTS `trucks`;
CREATE TABLE IF NOT EXISTS `trucks` (
  `id` int NOT NULL,
  `lat` float NOT NULL,
  `lon` float NOT NULL,
  `driver_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `truck_members`
--

DROP TABLE IF EXISTS `truck_members`;
CREATE TABLE IF NOT EXISTS `truck_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `truck_members`
--

INSERT INTO `truck_members` (`id`, `name`, `email`) VALUES
(1, 'John Doe', 'john.doe@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$0H/OV/D.RvcaOfEOTah.seID3HC9P5G5GhbEzeQ9nfMTBJpzMPNjy', 'admin', '2025-05-06 14:14:19'),
(2, 'user1', 'user1@example.com', '$2y$10$Wp/tyIDOCIormWNcCjxuA.d5kvUYuu0xmwV/i0nVKve1TX6GvxGtu', 'user', '2025-05-06 14:14:19'),
(3, 'aaa', 'aaa@gmail.com', '$2y$10$U5mQQSmR9y42mRjaZFThyOL8.gpOq8vmwRyeOKty9O6typ9E99e4C', 'user', '2025-05-06 16:32:55'),
(4, 'bbb', 'bb@gmail.com', '$2y$10$JCzPm/.BcRAm5nelmKmjnemgAltWwlTEazTdDD5h9qdyt1ZMO56B2', 'user', '2025-05-06 16:52:12');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
