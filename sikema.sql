-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 11:18 AM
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
-- Database: `sikema`
--

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('Pendapatan','Pengeluaran','Aset') NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `tanggal`, `jenis`, `kategori`, `nominal`, `keterangan`) VALUES
(2, '2026-01-03', 'Pendapatan', 'Pendapatan Jasa', 1000000.00, ''),
(3, '2025-01-05', 'Pendapatan', 'Cetak Dokumen', 850000.00, 'Cetak laporan mahasiswa'),
(4, '2025-01-10', 'Pendapatan', 'Fotokopi', 420000.00, 'Fotokopi dan jilid'),
(5, '2025-01-15', 'Pengeluaran', 'Kertas', 300000.00, 'Beli kertas A4'),
(6, '2025-01-20', 'Pengeluaran', 'Tinta', 250000.00, 'Tinta printer'),
(7, '2025-01-28', 'Pendapatan', 'Banner', 600000.00, 'Cetak banner promosi'),
(8, '2025-02-03', 'Pendapatan', 'Undangan', 900000.00, 'Cetak undangan pernikahan'),
(9, '2025-02-07', 'Pengeluaran', 'Listrik', 200000.00, 'Tagihan listrik'),
(10, '2025-02-12', 'Pendapatan', 'Fotokopi', 380000.00, 'Fotokopi mahasiswa'),
(11, '2025-02-18', 'Pengeluaran', 'Perawatan Mesin', 150000.00, 'Servis printer'),
(12, '2025-02-25', 'Pendapatan', 'Spanduk', 750000.00, 'Spanduk kegiatan'),
(13, '2025-03-04', 'Pendapatan', 'Cetak Brosur', 1100000.00, 'Brosur promosi'),
(14, '2025-03-09', 'Pengeluaran', 'Kertas', 350000.00, 'Kertas art paper'),
(15, '2025-03-14', 'Pendapatan', 'Fotokopi', 450000.00, 'Fotokopi & jilid'),
(16, '2025-03-21', 'Pengeluaran', 'Tinta', 270000.00, 'Tinta warna'),
(17, '2025-03-29', 'Pendapatan', 'Banner', 800000.00, 'Banner toko'),
(18, '2025-04-02', 'Pendapatan', 'Undangan', 1200000.00, 'Undangan lebaran'),
(19, '2025-04-07', 'Pengeluaran', 'Listrik', 210000.00, 'Listrik bulanan'),
(20, '2025-04-12', 'Pendapatan', 'Fotokopi', 500000.00, 'Fotokopi tugas'),
(21, '2025-04-18', 'Pengeluaran', 'Kertas', 320000.00, 'Kertas HVS'),
(22, '2025-04-25', 'Pendapatan', 'Spanduk', 950000.00, 'Spanduk promo'),
(23, '2025-05-05', 'Pendapatan', 'Cetak Dokumen', 980000.00, 'Dokumen kantor'),
(24, '2025-05-10', 'Pengeluaran', 'Tinta', 300000.00, 'Isi ulang tinta'),
(25, '2025-05-15', 'Pendapatan', 'Fotokopi', 460000.00, 'Fotokopi siswa'),
(26, '2025-05-20', 'Pengeluaran', 'Internet', 180000.00, 'WiFi usaha'),
(27, '2025-05-28', 'Pendapatan', 'Banner', 870000.00, 'Banner event'),
(28, '2025-06-03', 'Pendapatan', 'Undangan', 1300000.00, 'Undangan wisuda'),
(29, '2025-06-08', 'Pengeluaran', 'Kertas', 360000.00, 'Kertas glossy'),
(30, '2025-06-14', 'Pendapatan', 'Fotokopi', 520000.00, 'Fotokopi skripsi'),
(31, '2025-06-19', 'Pengeluaran', 'Listrik', 220000.00, 'Listrik'),
(32, '2025-06-26', 'Pendapatan', 'Spanduk', 1000000.00, 'Spanduk sekolah'),
(33, '2025-07-04', 'Pendapatan', 'Cetak Brosur', 1150000.00, 'Brosur UMKM'),
(34, '2025-07-09', 'Pengeluaran', 'Tinta', 280000.00, 'Tinta printer'),
(35, '2025-07-15', 'Pendapatan', 'Fotokopi', 490000.00, 'Fotokopi siswa'),
(36, '2025-07-20', 'Pengeluaran', 'Perawatan Mesin', 200000.00, 'Servis mesin'),
(37, '2025-07-27', 'Pendapatan', 'Banner', 920000.00, 'Banner promosi'),
(38, '2025-08-02', 'Pendapatan', 'Spanduk', 1500000.00, 'Spanduk HUT RI'),
(39, '2025-08-07', 'Pengeluaran', 'Kertas', 400000.00, 'Kertas A3'),
(40, '2025-08-13', 'Pendapatan', 'Fotokopi', 600000.00, 'Fotokopi lomba'),
(41, '2025-08-18', 'Pengeluaran', 'Listrik', 230000.00, 'Listrik'),
(42, '2025-08-25', 'Pendapatan', 'Banner', 1200000.00, 'Banner 17an'),
(43, '2025-09-03', 'Pendapatan', 'Cetak Dokumen', 1000000.00, 'Dokumen kantor'),
(44, '2025-09-08', 'Pengeluaran', 'Tinta', 310000.00, 'Tinta'),
(45, '2025-09-14', 'Pendapatan', 'Fotokopi', 480000.00, 'Fotokopi'),
(46, '2025-09-19', 'Pengeluaran', 'Internet', 180000.00, 'WiFi'),
(47, '2025-09-26', 'Pendapatan', 'Spanduk', 890000.00, 'Spanduk kampus'),
(48, '2025-10-05', 'Pendapatan', 'Undangan', 1100000.00, 'Undangan acara'),
(49, '2025-10-10', 'Pengeluaran', 'Kertas', 370000.00, 'Kertas HVS'),
(50, '2025-10-15', 'Pendapatan', 'Fotokopi', 510000.00, 'Fotokopi'),
(51, '2025-10-20', 'Pengeluaran', 'Listrik', 240000.00, 'Listrik'),
(52, '2025-10-28', 'Pendapatan', 'Banner', 950000.00, 'Banner promosi'),
(53, '2025-11-04', 'Pendapatan', 'Cetak Brosur', 1200000.00, 'Brosur event'),
(54, '2025-11-09', 'Pengeluaran', 'Tinta', 300000.00, 'Tinta'),
(55, '2025-11-15', 'Pendapatan', 'Fotokopi', 530000.00, 'Fotokopi'),
(56, '2025-11-20', 'Pengeluaran', 'Internet', 180000.00, 'WiFi'),
(57, '2025-11-27', 'Pendapatan', 'Spanduk', 980000.00, 'Spanduk promo'),
(58, '2025-12-03', 'Pendapatan', 'Banner', 1600000.00, 'Banner akhir tahun'),
(59, '2025-12-08', 'Pengeluaran', 'Kertas', 450000.00, 'Kertas'),
(60, '2025-12-14', 'Pendapatan', 'Fotokopi', 620000.00, 'Fotokopi'),
(61, '2025-12-18', 'Pengeluaran', 'Listrik', 260000.00, 'Listrik'),
(62, '2025-12-22', '', 'Pengambilan Pribadi', 1000000.00, 'Prive pemilik akhir tahun');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
