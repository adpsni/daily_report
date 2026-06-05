-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2023 at 04:59 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kalibrasi_unit`
--

-- --------------------------------------------------------

--
-- Table structure for table `db_id_region`
--

CREATE TABLE `db_id_region` (
  `region` text NOT NULL,
  `id_region` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `db_id_region`
--

INSERT INTO `db_id_region` (`region`, `id_region`) VALUES
('Mentaya', 'REG1'),
('Pundu', 'REG2'),
('Kotawaringin', 'REG3'),
('Kendawangan', 'REG4A'),
('Sei Rasau', 'REG4B'),
('Nanga Tayap', 'REG5'),
('Rokan Hulu', 'REG6'),
('Sei Melayu', 'REG7');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
