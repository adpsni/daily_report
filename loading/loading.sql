-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2023 at 05:12 PM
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
-- Database: `loading`
--

-- --------------------------------------------------------

--
-- Table structure for table `mst_buyer`
--

CREATE TABLE `mst_buyer` (
  `ID_Buyer` text NOT NULL,
  `Buyer` text NOT NULL,
  `Detail_Buyer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mst_buyer`
--

INSERT INTO `mst_buyer` (`ID_Buyer`, `Buyer`, `Detail_Buyer`) VALUES
('1', 'SAP', 'XXXX'),
('2', 'TAO', 'XXXX');

-- --------------------------------------------------------

--
-- Table structure for table `mst_product`
--

CREATE TABLE `mst_product` (
  `id` int(25) NOT NULL,
  `product` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mst_product`
--

INSERT INTO `mst_product` (`id`, `product`) VALUES
(1, 'CPO'),
(2, 'KERNEL');

-- --------------------------------------------------------

--
-- Table structure for table `mst_pt`
--

CREATE TABLE `mst_pt` (
  `Mill` text NOT NULL,
  `ID_Area` text NOT NULL,
  `ID_PT` text NOT NULL,
  `ID_Region` text NOT NULL,
  `ID_Lokasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mst_pt`
--

INSERT INTO `mst_pt` (`Mill`, `ID_Area`, `ID_PT`, `ID_Region`, `ID_Lokasi`) VALUES
('KTWM', 'Area_5A', 'BGB', 'REG3', 'KALTENG'),
('LMDM', 'Area_5B', 'BGB', 'REG3', 'KALTENG'),
('TRYM', 'Area_5C', 'BGB', 'REG3', 'KALTENG');

-- --------------------------------------------------------

--
-- Table structure for table `mst_user`
--

CREATE TABLE `mst_user` (
  `id` int(25) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `pengguna` text NOT NULL,
  `last_login` datetime NOT NULL,
  `zoom` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mst_user`
--

INSERT INTO `mst_user` (`id`, `username`, `password`, `pengguna`, `last_login`, `zoom`) VALUES
(1, 'fahrul.fauzi', 'Bumitama@2', 'Fahrul Fauzi', '2023-05-18 22:10:25', ''),
(2, 'andre.pratama', 'Bumitama', 'Andre Pratama', '0000-00-00 00:00:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontrak`
--

CREATE TABLE `tbl_kontrak` (
  `ID_Transaksi` text NOT NULL,
  `Tgl_Transaksi` date NOT NULL,
  `Plant` text NOT NULL,
  `PT` text NOT NULL,
  `Komoditas` text NOT NULL,
  `Buyer` text NOT NULL,
  `Qty_Kontrak` int(25) NOT NULL,
  `Harga_Exld` int(25) NOT NULL,
  `No_Kontrak` text NOT NULL,
  `Insert_By` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sipb`
--

CREATE TABLE `tbl_sipb` (
  `ID_Transaksi` text NOT NULL,
  `Tgl_Transaksi` date NOT NULL,
  `PT` text NOT NULL,
  `Plant` text NOT NULL,
  `Komoditas` text NOT NULL,
  `Buyer` text NOT NULL,
  `Qty_Kontrak` int(25) NOT NULL,
  `Harga_Exld` int(25) NOT NULL,
  `No_Kontrak` text NOT NULL,
  `No_SIPB` text NOT NULL,
  `Qty_SIPB` int(25) NOT NULL,
  `Qty_Sisa_Kontrak` int(25) NOT NULL,
  `Tgl_Share` date NOT NULL,
  `Tgl_Start` date NOT NULL,
  `Tgl_Finish` date NOT NULL,
  `Update_By` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `Tgl_Start` date NOT NULL,
  `Tgl_Finish` date NOT NULL,
  `Tgl_Transaksi` date NOT NULL,
  `ID_SIPB` text NOT NULL,
  `ID_Transaksi` text NOT NULL,
  `PT` text NOT NULL,
  `Plant` text NOT NULL,
  `Komoditas` text NOT NULL,
  `Buyer` text NOT NULL,
  `Qty_Kontrak` int(25) NOT NULL,
  `Harga_Exld` int(25) NOT NULL,
  `No_Kontrak` text NOT NULL,
  `No_SIPB` text NOT NULL,
  `Qty_SIPB` int(25) NOT NULL,
  `Qty_Aktual` int(25) NOT NULL,
  `Qty_Sisa_SIPB` int(25) NOT NULL,
  `Insert_By` text NOT NULL,
  `Update_By` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
