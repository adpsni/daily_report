-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2024 at 04:28 PM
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
-- Table structure for table `db_input_fuel_v2`
--

CREATE TABLE `db_input_fuel_v2` (
  `id` text NOT NULL,
  `no_bon` text NOT NULL,
  `no_reservasi` text NOT NULL,
  `tgl_create` datetime NOT NULL,
  `tgl_input` date DEFAULT NULL,
  `tgl_dikeluarkan` date NOT NULL,
  `status_transaksi` text DEFAULT NULL,
  `estate` text NOT NULL,
  `spbu` text NOT NULL,
  `gkp` text NOT NULL,
  `kode` text NOT NULL,
  `no_io` text NOT NULL,
  `nik` text NOT NULL,
  `driver` text NOT NULL,
  `hm_awal` varchar(25) NOT NULL,
  `hm_ahir` varchar(25) NOT NULL,
  `total_hm` varchar(25) NOT NULL,
  `terakhir_kalibrasi` date NOT NULL,
  `fuel_driver` varchar(25) NOT NULL,
  `fuel_manual` varchar(25) NOT NULL,
  `fuel_kalibrasi` varchar(25) NOT NULL,
  `fuel_aktual` varchar(25) NOT NULL,
  `rasio_kalibrasi` varchar(25) NOT NULL,
  `pengisian_ke` varchar(25) NOT NULL,
  `id_region` text NOT NULL,
  `region` text NOT NULL,
  `traksi` text NOT NULL,
  `keterangan` text NOT NULL,
  `keperluan` text NOT NULL,
  `foto_km` text NOT NULL,
  `user_name` text NOT NULL,
  `comp_bon` text NOT NULL,
  `ip_bon` text NOT NULL,
  `user_fuel` text NOT NULL,
  `comp_fuel` text NOT NULL,
  `ip_fuel` text NOT NULL,
  `ket_dikeluarkan` text NOT NULL,
  `user_posting` text NOT NULL,
  `user_edit` text NOT NULL,
  `comp_edit` text NOT NULL,
  `ip_edit` text NOT NULL,
  `fuel_asli` varchar(25) NOT NULL,
  `reservasi_asli` text NOT NULL,
  `asisten` text NOT NULL,
  `keterangan_edit` text NOT NULL,
  `kasie` text NOT NULL,
  `manager` text NOT NULL,
  `admin` text NOT NULL,
  `penerima` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
