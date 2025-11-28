-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Nov 2025 pada 09.59
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `padalarang_pethouse`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `hewan`
--

CREATE TABLE `hewan` (
  `id` int(11) NOT NULL,
  `nama_hewan` varchar(100) NOT NULL,
  `jenis_hewan` enum('Mamalia','Aves','Reptil','Amfibi') NOT NULL,
  `umur` varchar(50) DEFAULT NULL,
  `status` enum('Sudah vaksin','Belum vaksin') NOT NULL,
  `kondisi` enum('Sehat','Sakit','Mati') NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hewan`
--

INSERT INTO `hewan` (`id`, `nama_hewan`, `jenis_hewan`, `umur`, `status`, `kondisi`, `keterangan`) VALUES
(1, 'Kucing (Marco)', 'Mamalia', '2 Tahun', 'Sudah vaksin', 'Sehat', 'Berbulu putih dan bagus karna sehat'),
(2, 'Ular (Uti)', 'Reptil', '8 Bulan', 'Belum vaksin', 'Sakit', 'Bersisik mengelupas'),
(8, 'Anjing (Rambo)', 'Mamalia', '3 Tahun', 'Belum vaksin', 'Sakit', 'Berbadan besar namun pendiam'),
(9, 'Katak (Bizer)', 'Amfibi', '1 Bulan', 'Sudah vaksin', 'Sakit', 'Berkulit licin, berwarna hijau '),
(10, 'Burung Kakak Tua (si bro)', 'Aves', '3 Bulan', 'Sudah vaksin', 'Sehat', 'Pintar');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `hewan`
--
ALTER TABLE `hewan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `hewan`
--
ALTER TABLE `hewan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
