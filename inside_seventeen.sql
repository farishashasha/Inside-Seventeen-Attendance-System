-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2024 at 05:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inside_seventeen`
--

-- --------------------------------------------------------

--
-- Table structure for table `aktiviti`
--

CREATE TABLE `aktiviti` (
  `idaktiviti` int(11) NOT NULL,
  `tajuk` varchar(50) NOT NULL,
  `detail` text DEFAULT NULL,
  `masa` datetime DEFAULT NULL,
  `lokasi` varchar(50) DEFAULT NULL,
  `imej` varchar(20) DEFAULT NULL,
  `point` int(11) DEFAULT NULL,
  `idadmin` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aktiviti`
--

INSERT INTO `aktiviti` (`idaktiviti`, `tajuk`, `detail`, `masa`, `lokasi`, `imej`, `point`, `idadmin`) VALUES
(1, 'Artist Night', 'Do you love singing your favourite SEVENTEEN\'s song? This is for you. \r\nFeel free to blast, request and sing as much as you want. Participants are allowed to bring CARATBONG and self-made banner.', '2024-05-26 19:00:06', 'Glorious Art Space', 'pic4.jpeg', 10, 'admin1'),
(2, 'Fan Sleeve Event', 'Don\'t know where to put all your creativity into work? Come join us this weekend on 17th August to decorate your own cup sleeve. ', '2024-08-17 10:00:00', 'Horangi Bookcafe', 'pic2.jpeg', 10, 'admin2'),
(3, 'Fan Cafe', 'Exchanging PCs and writing letters to idol is a must for K-pop stan! Hence, let\'s get together with us at the Hulu Cafe for our fan cafe activity.', '2024-06-07 15:00:26', 'Hulu', 'pic3.jpeg', 10, 'admin3'),
(4, 'Vlogging Diaries', 'Do you think journaling is fun? Or do you love vlogging with your camera? This activity is made for you! The best outcome will have a reward waiting for you.  ', '2024-12-14 12:30:48', 'Grace Auditorium', 'pic1.jpeg', 10, 'admin4');

-- --------------------------------------------------------

--
-- Table structure for table `hadir`
--

CREATE TABLE `hadir` (
  `idhadir` int(11) NOT NULL,
  `idpengguna` varchar(20) NOT NULL,
  `idaktiviti` int(11) NOT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hadir`
--

INSERT INTO `hadir` (`idhadir`, `idpengguna`, `idaktiviti`, `status`) VALUES
(101, 'butterfly', 2, 'hadir'),
(109, 'hanniehae', 1, 'hadir'),
(103, 'harper', 3, 'hadir'),
(107, 'sunshine', 2, 'hadir');

-- --------------------------------------------------------

--
-- Table structure for table `kumpulan`
--

CREATE TABLE `kumpulan` (
  `idkumpulan` int(11) NOT NULL,
  `namakumpulan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kumpulan`
--

INSERT INTO `kumpulan` (`idkumpulan`, `namakumpulan`) VALUES
(1, 'GIF'),
(2, 'SVT'),
(3, 'W2E');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `idpengguna` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `idkumpulan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`idpengguna`, `password`, `nama`, `idkumpulan`) VALUES
('alex', '12765', 'Alex Harper', 3),
('butterfly', '12760', 'Ava Chen', 1),
('hanniehae', '12768', 'Yoon Jeonghan', 2),
('harper', '12762', 'Christian Harper', 1),
('josh', '12769', 'Joshua Hong', 2),
('princess', '12763', 'Bridget Archerberg', 1),
('redhead', '12767', 'Jules Ambrose', 2),
('rhys', '12764', 'Rhys Larsen', 2),
('sunshine', '12766', 'Tristin Hazel', 3),
('wonu', '12761', 'Jeon Wonwoo', 2);

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `idadmin` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama_admin` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`idadmin`, `password`, `nama_admin`) VALUES
('admin1', '141414', 'Raja Daiyan Ghazi'),
('admin2', '357357', 'Tunku Niel Nathaniel'),
('admin3', '696969', 'Tengku Rafael Luth'),
('admin4', '100110', 'Syed Qayder Ghazi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aktiviti`
--
ALTER TABLE `aktiviti`
  ADD PRIMARY KEY (`idaktiviti`),
  ADD KEY `fk_aktiviti_pengurus` (`idadmin`);

--
-- Indexes for table `hadir`
--
ALTER TABLE `hadir`
  ADD PRIMARY KEY (`idpengguna`,`idaktiviti`),
  ADD KEY `idhadir` (`idhadir`),
  ADD KEY `fk_hadir_aktiviti` (`idaktiviti`);

--
-- Indexes for table `kumpulan`
--
ALTER TABLE `kumpulan`
  ADD PRIMARY KEY (`idkumpulan`),
  ADD UNIQUE KEY `namakumpulan` (`namakumpulan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`idpengguna`),
  ADD KEY `fk_pengguna_kumpulan` (`idkumpulan`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`idadmin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aktiviti`
--
ALTER TABLE `aktiviti`
  MODIFY `idaktiviti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hadir`
--
ALTER TABLE `hadir`
  MODIFY `idhadir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `kumpulan`
--
ALTER TABLE `kumpulan`
  MODIFY `idkumpulan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aktiviti`
--
ALTER TABLE `aktiviti`
  ADD CONSTRAINT `fk_aktiviti_pengurus` FOREIGN KEY (`idadmin`) REFERENCES `pengurus` (`idadmin`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hadir`
--
ALTER TABLE `hadir`
  ADD CONSTRAINT `fk_hadir_aktiviti` FOREIGN KEY (`idaktiviti`) REFERENCES `aktiviti` (`idaktiviti`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hadir_pengguna` FOREIGN KEY (`idpengguna`) REFERENCES `pengguna` (`idpengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `fk_pengguna_kumpulan` FOREIGN KEY (`idkumpulan`) REFERENCES `kumpulan` (`idkumpulan`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
