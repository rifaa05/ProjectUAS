-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 05:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sampah`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai') DEFAULT 'Menunggu',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `nama`, `deskripsi`, `foto`, `latitude`, `longitude`, `status`, `tanggal`) VALUES
(1, 'Rizky', 'Terdapat tumpukan sampah liar di pinggir jalan dekat area persawahan. Sampah didominasi plastik dan limbah rumah tangga, menimbulkan bau tidak sedap dan mengganggu lingkungan sekitar.', 'sampah1.jpeg', '-6.730986', '108.269379', 'Selesai', '2026-05-29 02:53:39'),
(2, 'andi pratama', 'Terdapat tumpukan sampah plastik dan sisa makanan di pinggir jalan dekat jembatan. Bau menyengat dan mengganggu warga sekitar.', 'sampah2.jpeg', '-6.730986', '108.269379', 'Diproses', '2026-05-29 02:57:07'),
(3, 'mila', 'Sampah liar di selokan menyebabkan aliran air tersumbat dan mulai menimbulkan genangan.', 'sampah3.jpeg', '-6.730986', '108.269379', 'Selesai', '2026-05-29 03:03:45'),
(4, 'raisya', 'Banyak sampah kardus dan plastik dibuang sembarangan di dekat taman kota', 'sampah4.jpg', '-6.730973250192456', '108.26937950769822', 'Diproses', '2026-05-29 03:24:50'),
(5, 'dewi lestari', 'Banyak sampah makanan dan plastik dibuang sembarangan di area pasar sehingga menimbulkan bau tidak sedap dan mengganggu pengunjung.', 'sampah5.jpeg', '-6.730986', '108.26938249999999', 'Menunggu', '2026-05-29 03:29:17'),
(6, 'ahmad jalaludin', 'Sampah plastik dan daun kering menumpuk di area trotoar jalan utama sehingga mengganggu pejalan kaki.', 'sampah6.jpeg', '-6.731022960244849', '108.26929571295636', 'Diproses', '2026-05-29 03:45:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
