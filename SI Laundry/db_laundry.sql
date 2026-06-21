-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 11:20 PM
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
-- Database: `db_laundry`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id_pengeluaran` int(11) NOT NULL,
  `nama_pengeluaran` varchar(150) NOT NULL,
  `nominal` int(11) NOT NULL,
  `tanggal_pengeluaran` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id_pengeluaran`, `nama_pengeluaran`, `nominal`, `tanggal_pengeluaran`, `catatan`, `created_at`) VALUES
(4, 'Tagihan Listrik', 2500000, '2026-06-20', '', '2026-06-20 16:27:43'),
(12, 'Biaya Sewa Tempat', 15000000, '2026-06-21', 'Sewa Ruko', '2026-06-21 18:35:33');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text DEFAULT NULL,
  `jenis_paket` varchar(50) NOT NULL,
  `berat_satuan` decimal(10,2) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status_pengerjaan` varchar(30) NOT NULL,
  `status_pembayaran` enum('Belum Lunas','Lunas') DEFAULT 'Belum Lunas',
  `tanggal_transaksi` date NOT NULL,
  `tanggal_pengambilan` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `nama_pelanggan`, `no_hp`, `alamat`, `jenis_paket`, `berat_satuan`, `total_harga`, `status_pengerjaan`, `status_pembayaran`, `tanggal_transaksi`, `tanggal_pengambilan`, `created_at`) VALUES
(3, 'Karen Cecil', '08123456789', 'Gg. Tonceng, Gunung Sindur', 'Cuci Setrika', 1.00, 7000, 'Diambil', 'Lunas', '2026-06-20', '2026-06-20', '2026-06-20 16:32:46'),
(4, 'Apriliano', '08987654321', 'Taman Sari Bukit Damai, Blok C7', 'Bed Cover / Selimut', 2.00, 30000, 'Diambil', 'Lunas', '2026-06-20', '2026-06-20', '2026-06-20 16:33:54'),
(5, 'Juanfrans', '088996677', 'Paradise Serengeti C20', 'Setrika Saja', 5.00, 20000, 'Selesai', 'Lunas', '2026-06-20', NULL, '2026-06-20 16:35:05'),
(7, 'Eza', '087766551', 'Curug', 'Cuci Kering', 7.00, 35000, 'Baru', 'Lunas', '2026-06-20', NULL, '2026-06-20 17:29:50'),
(8, 'Eza', '0823212312', 'Curug', 'Bed Cover / Selimut', 7.00, 105000, 'Diambil', 'Lunas', '2026-06-20', '2026-06-20', '2026-06-20 17:31:06'),
(9, 'Reta', '089865427', 'Curug', 'Cuci Kering', 1.00, 5000, 'Diambil', 'Lunas', '2026-06-20', '2026-06-21', '2026-06-20 18:00:43'),
(10, 'Leao', '0877662344', 'Tulang Kuning Parung', 'Bed Cover / Selimut', 5.00, 75000, 'Selesai', 'Lunas', '2026-06-21', NULL, '2026-06-21 02:09:01'),
(11, 'Messi', '0877662344', 'Argen', 'Cuci Setrika', 5.00, 35000, 'Proses', 'Lunas', '2026-06-21', NULL, '2026-06-21 18:05:28'),
(12, 'Messi', '0877662344', 'Argentina', 'Cuci Kering', 5.00, 25000, 'Proses', 'Lunas', '2026-06-21', NULL, '2026-06-21 18:29:34'),
(13, 'Neymar', '0877662344', 'Brazil', 'Cuci Setrika', 7.00, 49000, 'Proses', 'Lunas', '2026-06-21', NULL, '2026-06-21 18:33:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `level` varchar(20) DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `created_at`, `level`) VALUES
(17, 'Karen Cecilia', '345678910', 'f6ee94ecb014f74f887b9dcc52daecf73ab3e3333320cadd98bcb59d895c52f5', '2026-06-21 18:12:58', 'admin'),
(22, 'Deandra Apriliano Putra', '32250122', '65e84be33532fb784c48129675f9eff3a682b27168c0ea744b2cf58ee02337c5', '2026-06-21 18:31:16', 'Admin'),
(24, 'Deandra Apriliano Putra', '322501225', '4e196c96da59336b749669ce59ee91a75b45db020c022db26e7b2483f90d4ec3', '2026-06-21 21:20:11', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id_pengeluaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
