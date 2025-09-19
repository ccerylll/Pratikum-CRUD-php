-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 07:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phpdasar`
--

-- --------------------------------------------------------

--
-- Table structure for table `datamahasiswa`
--

CREATE TABLE `datamahasiswa` (
  `id` int(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_mhs` int(8) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `datamahasiswa`
--

INSERT INTO `datamahasiswa` (`id`, `nama`, `no_mhs`, `email`, `jurusan`, `foto`) VALUES
(34, 'andrew', 32456, 'andrew123@gmail.com', 'VCD', 'andrew.jpg'),
(35, 'clara', 26789, 'clara123@gmail.com', 'IMT', 'clara.jpg'),
(36, 'kevin', 32678, 'kevin123@gmail.com', 'MAN', 'kevin.jpg'),
(37, 'bella', 134567, 'bella123@gmail.com', 'VCD', 'bella.jpg'),
(38, 'jason', 112456, 'jason123@gmail.com', 'IMT', 'jason.jpg\r\n'),
(39, 'aline', 32789, 'aline123@gmail.com', 'MAN', 'aline.jpg'),
(40, 'felix', 27890, 'felix123@gmail.com', 'VCD', 'felix.jpg'),
(41, 'sandra', 32891, 'sandra123@gmail.com', 'IMT', 'sandra.jpg'),
(42, 'marco', 134678, 'marco123@gmail.com', 'MAN', 'marco.jpg'),
(43, 'tania', 112567, 'tania123@gmail.com', 'VCD', 'tania.jpg'),
(44, 'george', 32902, 'george123@gmail.com', 'IMT', 'george.jpg'),
(45, 'nina', 27999, 'nina123@gmail.com', 'MAN', 'nina.jpg'),
(46, 'vivi', 33013, 'vivi123@gmail.com', 'VCD', 'vivi.jpg'),
(47, 'leo', 112678, 'leo123@gmail.com', 'IMT', 'leo.jpg'),
(48, 'angela', 134789, 'angela123@gmail.com', 'MAN', 'angela.jpg'),
(49, 'peter', 33124, 'peter123@gmail.com', 'VCD', 'peter.jpg'),
(50, 'grace', 28888, 'grace123@gmail.com', 'IMT', 'grace.jpg'),
(51, 'ryan', 33235, 'ryan123@gmail.com', 'MAN', 'ryan.jpg'),
(52, 'sofia', 112789, 'sofia123@gmail.com', 'VCD', 'sofia.jpg'),
(53, 'tommy', 134890, 'tommy123@gmail.com', 'IMT', 'tommy.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `datamahasiswa`
--
ALTER TABLE `datamahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `datamahasiswa`
--
ALTER TABLE `datamahasiswa`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
