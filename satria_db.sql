-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2026 at 07:54 AM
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
-- Database: `satria_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpha') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id_absensi`, `id_jadwal`, `id_mahasiswa`, `tanggal`, `status`, `keterangan`, `created_at`) VALUES
(1, 18, 21, '2026-06-20', 'Sakit', NULL, '2026-06-20 10:38:13'),
(2, 18, 14, '2026-06-20', 'Izin', NULL, '2026-06-20 10:38:13'),
(3, 18, 8, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(4, 18, 16, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(5, 18, 5, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(6, 18, 20, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(7, 18, 13, '2026-06-20', 'Sakit', NULL, '2026-06-20 10:38:13'),
(8, 18, 3, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(9, 18, 19, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(10, 18, 4, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(11, 18, 18, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(12, 18, 11, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(13, 18, 15, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(14, 18, 9, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(15, 18, 6, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(16, 18, 12, '2026-06-20', 'Izin', NULL, '2026-06-20 10:38:13'),
(17, 18, 2, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(18, 18, 7, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(19, 18, 10, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(20, 18, 17, '2026-06-20', 'Hadir', NULL, '2026-06-20 10:38:13'),
(21, 18, 21, '2026-06-24', 'Alpha', NULL, '2026-06-24 10:54:00'),
(22, 18, 14, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(23, 18, 8, '2026-06-24', 'Alpha', NULL, '2026-06-24 10:54:00'),
(24, 18, 16, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(25, 18, 5, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(26, 18, 20, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(27, 18, 13, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(28, 18, 3, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(29, 18, 19, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(30, 18, 4, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(31, 18, 18, '2026-06-24', 'Sakit', NULL, '2026-06-24 10:54:00'),
(32, 18, 11, '2026-06-24', 'Izin', NULL, '2026-06-24 10:54:00'),
(33, 18, 15, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(34, 18, 9, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(35, 18, 6, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(36, 18, 12, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(37, 18, 2, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(38, 18, 7, '2026-06-24', 'Hadir', NULL, '2026-06-24 10:54:00'),
(39, 18, 10, '2026-06-24', 'Sakit', NULL, '2026-06-24 10:54:00'),
(40, 18, 17, '2026-06-24', 'Alpha', NULL, '2026-06-24 10:54:00');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nidn` varchar(30) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `id_prodi` int(11) DEFAULT NULL,
  `status_dosen` varchar(50) NOT NULL,
  `pendidikan_terakhir` varchar(10) NOT NULL,
  `bidang_keahlian` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `id_user`, `nidn`, `nama_lengkap`, `id_prodi`, `status_dosen`, `pendidikan_terakhir`, `bidang_keahlian`, `no_hp`, `email`, `alamat`, `created_at`) VALUES
(2, 30, '1013339003', 'Fajar Ramadhan, S.Bns., M.S.E.', 1, 'DTPS', 'S2', 'Akuntansi', '085487903553', '1013339003@teachers.diversitialsm.ac.id', 'Jln. Kelapa Sawit No. 67', '2026-06-16 12:51:02'),
(3, 33, '1013334230', 'Dr. Hendra Kurniawan, S.Kom., M.Kom.', 2, 'DTPS', 'S2', 'Web Development', '086789012345', '1013334230@teachers.diversitialsm.ac.id', 'Jl. Veteran No. 56', '2026-06-17 07:25:43'),
(4, 34, '1013335231', 'Dr. Ir. Wahyu Hidayat, M.M.', 5, 'DTPS', 'S2', 'Terrarium', '086678901234', '1013335231@teachers.diversitialsm.ac.id', 'Jln. Rambutan Gg. Subur No. 11', '2026-06-17 07:27:40'),
(5, 35, '1013333009', ' Prof. Dr. Hj. Siti Aminah, S.SiT., M.Kes.', 3, 'DTPS', 'S3', 'Biologi Reproduksi', '088890123456', '1013333009@teachers.diversitialsm.ac.id', 'Jln. Rumah Sakit Gg. Sehat No. 5', '2026-06-17 07:31:52'),
(6, 36, '1013337342', 'Dr. Ir. Fajar Nugroho, M.Env.Sc.', 4, 'DTPS', 'S2', 'Silvikultur', '085456789012', '1013337342@teachers.diversitialsm.ac.id', 'Jln. Ekologi No. 67', '2026-06-17 07:48:36'),
(7, 37, '1013332787', 'Dr. Fitri Handayani, S.E., M.Si.', 6, 'DTPS', 'S2', 'Manajemen', '081901234567', '1013332787@teachers.diversitialsm.ac.id', 'Jln. Startup No. 23', '2026-06-17 07:50:31');

-- --------------------------------------------------------

--
-- Table structure for table `dosen_mata_kuliah`
--

CREATE TABLE `dosen_mata_kuliah` (
  `id_dosen_mk` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `id_mk` int(11) NOT NULL,
  `tahun_akademik` varchar(20) NOT NULL,
  `semester_akademik` enum('Ganjil','Genap') NOT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `kelas` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen_mata_kuliah`
--

INSERT INTO `dosen_mata_kuliah` (`id_dosen_mk`, `id_dosen`, `id_mk`, `tahun_akademik`, `semester_akademik`, `id_kelas`, `kelas`, `created_at`) VALUES
(1, 2, 8, '2022/2023', 'Ganjil', 109, '', '2026-06-17 07:53:29'),
(2, 2, 8, '2022/2023', 'Ganjil', 117, '', '2026-06-17 07:53:56'),
(3, 2, 1, '2022/2023', 'Ganjil', 110, '', '2026-06-17 07:54:30'),
(4, 2, 1, '2022/2023', 'Ganjil', 118, '', '2026-06-17 07:54:44'),
(5, 2, 2, '2022/2023', 'Genap', 118, '', '2026-06-17 07:57:21'),
(6, 2, 2, '2022/2023', 'Genap', 110, '', '2026-06-17 07:57:35'),
(7, 2, 2, '2022/2023', 'Genap', 153, '', '2026-06-17 07:58:01'),
(8, 2, 2, '2022/2023', 'Genap', 161, '', '2026-06-17 07:58:18'),
(9, 2, 12, '2022/2023', 'Genap', 109, '', '2026-06-17 07:58:47'),
(10, 2, 12, '2022/2023', 'Genap', 161, '', '2026-06-17 07:59:09'),
(11, 2, 10, '2023/2024', 'Ganjil', 111, '', '2026-06-17 07:59:32'),
(12, 2, 10, '2023/2024', 'Ganjil', 118, '', '2026-06-17 07:59:58'),
(13, 2, 10, '2023/2024', 'Ganjil', 154, '', '2026-06-17 08:00:21'),
(14, 2, 7, '2023/2024', 'Genap', 112, '', '2026-06-17 08:01:02'),
(15, 2, 7, '2023/2024', 'Genap', 111, '', '2026-06-17 08:01:30'),
(16, 2, 7, '2023/2024', 'Genap', 119, '', '2026-06-17 08:02:24'),
(17, 2, 9, '2024/2025', 'Ganjil', 113, '', '2026-06-17 08:02:58'),
(18, 2, 9, '2024/2025', 'Ganjil', 117, '', '2026-06-17 08:03:51'),
(19, 2, 8, '2024/2025', 'Ganjil', 110, '', '2026-06-17 08:04:05'),
(20, 2, 8, '2024/2025', 'Ganjil', 118, '', '2026-06-17 08:04:16'),
(21, 2, 19, '2024/2025', 'Genap', 156, '', '2026-06-17 08:05:01'),
(22, 2, 19, '2024/2025', 'Genap', 155, '', '2026-06-17 08:05:18'),
(23, 2, 3, '2024/2025', 'Genap', 109, '', '2026-06-17 08:06:02'),
(24, 2, 3, '2024/2025', 'Genap', 117, '', '2026-06-17 08:06:18'),
(25, 2, 12, '2025/2026', 'Ganjil', 153, '', '2026-06-17 08:06:55'),
(26, 2, 12, '2025/2026', 'Ganjil', 154, '', '2026-06-17 08:07:10'),
(27, 2, 12, '2025/2026', 'Ganjil', 161, '', '2026-06-17 08:07:30'),
(28, 2, 12, '2025/2026', 'Ganjil', 162, '', '2026-06-17 08:07:52'),
(29, 2, 8, '2025/2026', 'Ganjil', 117, '', '2026-06-17 08:08:12'),
(30, 2, 8, '2025/2026', 'Ganjil', 118, '', '2026-06-17 08:08:30'),
(31, 2, 2, '2025/2026', 'Genap', 111, '', '2026-06-17 08:08:57'),
(32, 2, 2, '2025/2026', 'Genap', 112, '', '2026-06-17 08:09:13'),
(33, 2, 2, '2025/2026', 'Genap', 119, '', '2026-06-17 08:09:35'),
(34, 2, 2, '2025/2026', 'Genap', 120, '', '2026-06-17 08:09:53'),
(35, 2, 19, '2025/2026', 'Genap', 156, '', '2026-06-17 08:10:15'),
(36, 2, 19, '2025/2026', 'Genap', 164, '', '2026-06-17 08:10:41'),
(37, 3, 27, '2025/2026', 'Genap', 120, '', '2026-06-17 09:06:46'),
(38, 4, 29, '2025/2026', 'Genap', 118, '', '2026-06-17 09:07:13'),
(39, 2, 2, '2025/2026', 'Genap', 120, '', '2026-06-17 09:07:36'),
(40, 7, 10, '2025/2026', 'Genap', 120, '', '2026-06-17 09:09:52'),
(41, 2, 9, '2025/2026', 'Genap', 120, '', '2026-06-17 09:10:41'),
(42, 3, 31, '2025/2026', 'Genap', 120, '', '2026-06-17 09:11:22'),
(43, 3, 29, '2025/2026', 'Genap', 120, '', '2026-06-17 09:26:07'),
(44, 3, 26, '2025/2026', 'Genap', 128, '', '2026-06-24 10:50:11');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kuliah`
--

CREATE TABLE `jadwal_kuliah` (
  `id_jadwal` int(11) NOT NULL,
  `id_dosen_mk` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_kuliah`
--

INSERT INTO `jadwal_kuliah` (`id_jadwal`, `id_dosen_mk`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`) VALUES
(1, 2, 'Senin', '14:15:00', '17:15:00', 'C-203'),
(2, 1, 'Rabu', '14:15:00', '17:15:00', 'A-204'),
(3, 20, 'Kamis', '17:45:00', '20:40:00', 'B-403'),
(4, 30, 'Selasa', '17:45:00', '20:40:00', 'B-403'),
(5, 19, 'Rabu', '17:45:00', '20:40:00', 'A-301'),
(6, 9, 'Senin', '16:00:00', '17:15:00', 'A-204'),
(7, 27, 'Jumat', '14:15:00', '15:30:00', 'A-101'),
(8, 10, 'Selasa', '16:00:00', '17:15:00', 'A-101'),
(9, 28, 'Rabu', '17:45:00', '18:50:00', 'B-201'),
(10, 26, 'Kamis', '19:20:00', '20:40:00', 'C-201'),
(11, 25, 'Selasa', '14:15:00', '15:30:00', 'B-303'),
(12, 29, 'Kamis', '14:15:00', '17:15:00', 'C-203'),
(13, 41, 'Kamis', '17:45:00', '18:50:00', 'B-301'),
(14, 40, 'Senin', '17:45:00', '18:50:00', 'B-301'),
(15, 37, 'Jumat', '17:45:00', '20:40:00', 'B-301'),
(16, 42, 'Rabu', '17:45:00', '20:40:00', 'B-301'),
(17, 34, 'Kamis', '19:20:00', '20:40:00', 'B-301'),
(18, 43, 'Senin', '19:20:00', '20:40:00', 'B-301'),
(19, 44, 'Rabu', '17:45:00', '21:00:00', 'A-302');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_ujian`
--

CREATE TABLE `jadwal_ujian` (
  `id_ujian` int(11) NOT NULL,
  `id_mk` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) NOT NULL,
  `jenis_ujian` enum('UTS','UAS') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_ujian`
--

INSERT INTO `jadwal_ujian` (`id_ujian`, `id_mk`, `id_kelas`, `tanggal`, `jam_mulai`, `jam_selesai`, `ruangan`, `jenis_ujian`, `created_at`) VALUES
(1, 31, 120, '2026-07-15', '17:30:00', '18:50:00', 'B-301', 'UAS', '2026-06-17 09:33:02');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `kode_kelas` varchar(20) NOT NULL,
  `id_prodi` int(11) DEFAULT NULL,
  `tingkat` int(11) NOT NULL,
  `tipe_kelas` enum('Siang','Sore') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `kode_kelas`, `id_prodi`, `tingkat`, `tipe_kelas`) VALUES
(1, 'BI-1A-SG', NULL, 1, 'Siang'),
(2, 'BI-1B-SG', NULL, 1, 'Siang'),
(3, 'BI-1A-SR', NULL, 1, 'Sore'),
(4, 'BI-1B-SR', NULL, 1, 'Sore'),
(5, 'BI-2A-SG', NULL, 2, 'Siang'),
(6, 'BI-2B-SG', NULL, 2, 'Siang'),
(7, 'BI-2A-SR', NULL, 2, 'Sore'),
(8, 'BI-2B-SR', NULL, 2, 'Sore'),
(9, 'BI-3A-SG', NULL, 3, 'Siang'),
(10, 'BI-3B-SG', NULL, 3, 'Siang'),
(11, 'BI-3A-SR', NULL, 3, 'Sore'),
(12, 'BI-3B-SR', NULL, 3, 'Sore'),
(13, 'BI-4A-SG', NULL, 4, 'Siang'),
(14, 'BI-4B-SG', NULL, 4, 'Siang'),
(15, 'BI-4A-SR', NULL, 4, 'Sore'),
(16, 'BI-4B-SR', NULL, 4, 'Sore'),
(17, 'IF-1A-SG', NULL, 1, 'Siang'),
(18, 'IF-1B-SG', NULL, 1, 'Siang'),
(19, 'IF-1A-SR', NULL, 1, 'Sore'),
(20, 'IF-1B-SR', NULL, 1, 'Sore'),
(21, 'IF-2A-SG', NULL, 2, 'Siang'),
(22, 'IF-2B-SG', NULL, 2, 'Siang'),
(23, 'IF-2A-SR', NULL, 2, 'Sore'),
(24, 'IF-2B-SR', NULL, 2, 'Sore'),
(25, 'IF-3A-SG', NULL, 3, 'Siang'),
(26, 'IF-3B-SG', NULL, 3, 'Siang'),
(27, 'IF-3A-SR', NULL, 3, 'Sore'),
(28, 'IF-3B-SR', NULL, 3, 'Sore'),
(29, 'IF-4A-SG', NULL, 4, 'Siang'),
(30, 'IF-4B-SG', NULL, 4, 'Siang'),
(31, 'IF-4A-SR', NULL, 4, 'Sore'),
(32, 'IF-4B-SR', NULL, 4, 'Sore'),
(33, 'AG-1A-SG', NULL, 1, 'Siang'),
(34, 'Ag-1B-SG', NULL, 1, 'Siang'),
(35, 'AG-1A-SR', NULL, 1, 'Sore'),
(36, 'AG-1B-SR', NULL, 1, 'Sore'),
(37, 'AG-2A-SG', NULL, 2, 'Siang'),
(38, 'Ag-2B-SG', NULL, 2, 'Siang'),
(39, 'AG-2A-SR', NULL, 2, 'Sore'),
(40, 'AG-2B-SR', NULL, 2, 'Sore'),
(41, 'AG-3A-SG', NULL, 3, 'Siang'),
(42, 'Ag-3B-SG', NULL, 3, 'Siang'),
(43, 'AG-3A-SR', NULL, 3, 'Sore'),
(44, 'AG-3B-SR', NULL, 3, 'Sore'),
(45, 'AG-4A-SG', NULL, 4, 'Siang'),
(46, 'Ag-4B-SG', NULL, 4, 'Siang'),
(47, 'AG-4A-SR', NULL, 4, 'Sore'),
(48, 'AG-4B-SR', NULL, 4, 'Sore'),
(49, 'KWH-1A-SG', NULL, 1, 'Siang'),
(50, 'KWH-1B-SG', NULL, 1, 'Siang'),
(51, 'KWH-1A-SR', NULL, 1, 'Sore'),
(52, 'KWH-1B-SR', NULL, 1, 'Sore'),
(53, 'KWH-2A-SG', NULL, 2, 'Siang'),
(54, 'KWH-2B-SG', NULL, 2, 'Siang'),
(55, 'KWH-2A-SR', NULL, 2, 'Sore'),
(56, 'KWH-2B-SR', NULL, 2, 'Sore'),
(57, 'KWH-3A-SG', NULL, 3, 'Siang'),
(58, 'KWH-3B-SG', NULL, 3, 'Siang'),
(59, 'KWH-3A-SR', NULL, 3, 'Sore'),
(60, 'KWH-3B-SR', NULL, 3, 'Sore'),
(61, 'KWH-4A-SG', NULL, 4, 'Siang'),
(62, 'KWH-4B-SG', NULL, 4, 'Siang'),
(63, 'KWH-4A-SR', NULL, 4, 'Sore'),
(64, 'KWH-4B-SR', NULL, 4, 'Sore'),
(65, 'KB-1A-SG', NULL, 1, 'Siang'),
(66, 'KB-1B-SG', NULL, 1, 'Siang'),
(67, 'KB-1A-SR', NULL, 1, 'Sore'),
(68, 'KB-1B-SR', NULL, 1, 'Sore'),
(69, 'KB-2A-SG', NULL, 2, 'Siang'),
(70, 'KB-2B-SG', NULL, 2, 'Siang'),
(71, 'KB-2A-SR', NULL, 2, 'Sore'),
(72, 'KB-2B-SR', NULL, 2, 'Sore'),
(73, 'KB-3A-SG', NULL, 3, 'Siang'),
(74, 'KB-3B-SG', NULL, 3, 'Siang'),
(75, 'KB-3A-SR', NULL, 3, 'Sore'),
(76, 'KB-3B-SR', NULL, 3, 'Sore'),
(77, 'MH-1A-SG', NULL, 1, 'Siang'),
(78, 'MH-1B-SG', NULL, 1, 'Siang'),
(79, 'MH-1A-SR', NULL, 1, 'Sore'),
(80, 'MH-1B-SR', NULL, 1, 'Sore'),
(81, 'MH-2A-SG', NULL, 2, 'Siang'),
(82, 'MH-2B-SG', NULL, 2, 'Siang'),
(83, 'MH-2A-SR', NULL, 2, 'Sore'),
(84, 'MH-2B-SR', NULL, 2, 'Sore'),
(85, 'MH-3A-SG', NULL, 3, 'Siang'),
(86, 'MH-3B-SG', NULL, 3, 'Siang'),
(87, 'MH-3A-SR', NULL, 3, 'Sore'),
(88, 'MH-3B-SR', NULL, 3, 'Sore'),
(89, 'MH-4A-SG', NULL, 4, 'Siang'),
(90, 'MH-4B-SG', NULL, 4, 'Siang'),
(91, 'MH-4A-SR', NULL, 4, 'Sore'),
(92, 'MH-4B-SR', NULL, 4, 'Sore'),
(93, 'AG-1C-SG', 5, 1, 'Siang'),
(94, 'AG-1C-SR', 5, 1, 'Sore'),
(95, 'AG-2C-SG', 5, 2, 'Siang'),
(96, 'AG-2C-SR', 5, 2, 'Sore'),
(97, 'AG-3C-SG', 5, 3, 'Siang'),
(98, 'AG-3C-SR', 5, 3, 'Sore'),
(99, 'AG-4C-SG', 5, 4, 'Siang'),
(100, 'AG-4C-SR', 5, 4, 'Sore'),
(101, 'AG-1D-SG', 5, 1, 'Siang'),
(102, 'AG-1D-SR', 5, 1, 'Sore'),
(103, 'AG-2D-SG', 5, 2, 'Siang'),
(104, 'AG-2D-SR', 5, 2, 'Sore'),
(105, 'AG-3D-SG', 5, 3, 'Siang'),
(106, 'AG-3D-SR', 5, 3, 'Sore'),
(107, 'AG-4D-SG', 5, 4, 'Siang'),
(108, 'AG-4D-SR', 5, 4, 'Sore'),
(109, 'BI-1C-SG', 1, 1, 'Siang'),
(110, 'BI-1C-SR', 1, 1, 'Sore'),
(111, 'BI-2C-SG', 1, 2, 'Siang'),
(112, 'BI-2C-SR', 1, 2, 'Sore'),
(113, 'BI-3C-SG', 1, 3, 'Siang'),
(114, 'BI-3C-SR', 1, 3, 'Sore'),
(115, 'BI-4C-SG', 1, 4, 'Siang'),
(116, 'BI-4C-SR', 1, 4, 'Sore'),
(117, 'BI-1D-SG', 1, 1, 'Siang'),
(118, 'BI-1D-SR', 1, 1, 'Sore'),
(119, 'BI-2D-SG', 1, 2, 'Siang'),
(120, 'BI-2D-SR', 1, 2, 'Sore'),
(121, 'BI-3D-SG', 1, 3, 'Siang'),
(122, 'BI-3D-SR', 1, 3, 'Sore'),
(123, 'BI-4D-SG', 1, 4, 'Siang'),
(124, 'BI-4D-SR', 1, 4, 'Sore'),
(125, 'IF-1C-SG', 2, 1, 'Siang'),
(126, 'IF-1C-SR', 2, 1, 'Sore'),
(127, 'IF-2C-SG', 2, 2, 'Siang'),
(128, 'IF-2C-SR', 2, 2, 'Sore'),
(129, 'IF-3C-SG', 2, 3, 'Siang'),
(130, 'IF-3C-SR', 2, 3, 'Sore'),
(131, 'IF-4C-SG', 2, 4, 'Siang'),
(132, 'IF-4C-SR', 2, 4, 'Sore'),
(133, 'IF-1D-SG', 2, 1, 'Siang'),
(134, 'IF-1D-SR', 2, 1, 'Sore'),
(135, 'IF-2D-SG', 2, 2, 'Siang'),
(136, 'IF-2D-SR', 2, 2, 'Sore'),
(137, 'IF-3D-SG', 2, 3, 'Siang'),
(138, 'IF-3D-SR', 2, 3, 'Sore'),
(139, 'IF-4D-SG', 2, 4, 'Siang'),
(140, 'IF-4D-SR', 2, 4, 'Sore'),
(141, 'KB-1C-SG', 3, 1, 'Siang'),
(142, 'KB-1C-SR', 3, 1, 'Sore'),
(143, 'KB-2C-SG', 3, 2, 'Siang'),
(144, 'KB-2C-SR', 3, 2, 'Sore'),
(145, 'KB-3C-SG', 3, 3, 'Siang'),
(146, 'KB-3C-SR', 3, 3, 'Sore'),
(147, 'KB-1D-SG', 3, 1, 'Siang'),
(148, 'KB-1D-SR', 3, 1, 'Sore'),
(149, 'KB-2D-SG', 3, 2, 'Siang'),
(150, 'KB-2D-SR', 3, 2, 'Sore'),
(151, 'KB-3D-SG', 3, 3, 'Siang'),
(152, 'KB-3D-SR', 3, 3, 'Sore'),
(153, 'KWH-1C-SG', 6, 1, 'Siang'),
(154, 'KWH-1C-SR', 6, 1, 'Sore'),
(155, 'KWH-2C-SG', 6, 2, 'Siang'),
(156, 'KWH-2C-SR', 6, 2, 'Sore'),
(157, 'KWH-3C-SG', 6, 3, 'Siang'),
(158, 'KWH-3C-SR', 6, 3, 'Sore'),
(159, 'KWH-4C-SG', 6, 4, 'Siang'),
(160, 'KWH-4C-SR', 6, 4, 'Sore'),
(161, 'KWH-1D-SG', 6, 1, 'Siang'),
(162, 'KWH-1D-SR', 6, 1, 'Sore'),
(163, 'KWH-2D-SG', 6, 2, 'Siang'),
(164, 'KWH-2D-SR', 6, 2, 'Sore'),
(165, 'KWH-3D-SG', 6, 3, 'Siang'),
(166, 'KWH-3D-SR', 6, 3, 'Sore'),
(167, 'KWH-4D-SG', 6, 4, 'Siang'),
(168, 'KWH-4D-SR', 6, 4, 'Sore'),
(169, 'MH-1C-SG', 4, 1, 'Siang'),
(170, 'MH-1C-SR', 4, 1, 'Sore'),
(171, 'MH-2C-SG', 4, 2, 'Siang'),
(172, 'MH-2C-SR', 4, 2, 'Sore'),
(173, 'MH-3C-SG', 4, 3, 'Siang'),
(174, 'MH-3C-SR', 4, 3, 'Sore'),
(175, 'MH-4C-SG', 4, 4, 'Siang'),
(176, 'MH-4C-SR', 4, 4, 'Sore'),
(177, 'MH-1D-SG', 4, 1, 'Siang'),
(178, 'MH-1D-SR', 4, 1, 'Sore'),
(179, 'MH-2D-SG', 4, 2, 'Siang'),
(180, 'MH-2D-SR', 4, 2, 'Sore'),
(181, 'MH-3D-SG', 4, 3, 'Siang'),
(182, 'MH-3D-SR', 4, 3, 'Sore'),
(183, 'MH-4D-SG', 4, 4, 'Siang'),
(184, 'MH-4D-SR', 4, 4, 'Sore');

-- --------------------------------------------------------

--
-- Table structure for table `krs`
--

CREATE TABLE `krs` (
  `id_krs` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `id_mk` int(11) NOT NULL,
  `tahun_akademik` varchar(20) NOT NULL,
  `semester_akademik` enum('Ganjil','Genap') NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `krs`
--

INSERT INTO `krs` (`id_krs`, `id_mahasiswa`, `id_mk`, `tahun_akademik`, `semester_akademik`, `status`, `created_at`) VALUES
(1, 2, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(2, 3, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(3, 4, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(4, 5, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(5, 6, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(6, 7, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(7, 8, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(8, 9, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(9, 10, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(10, 11, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(11, 12, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(12, 13, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(13, 14, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(14, 15, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(15, 16, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(16, 17, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(17, 18, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(18, 19, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(19, 20, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(20, 21, 27, '2025/2026', 'Genap', '', '2026-06-17 09:59:05'),
(21, 2, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(22, 3, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(23, 4, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(24, 5, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(25, 6, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(26, 7, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(27, 8, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(28, 9, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(29, 10, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(30, 11, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(31, 12, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(32, 13, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(33, 14, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(34, 15, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(35, 16, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(36, 17, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(37, 18, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(38, 19, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(39, 20, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(40, 21, 29, '2025/2026', 'Genap', '', '2026-06-17 09:59:25'),
(41, 2, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(42, 3, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(43, 4, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(44, 5, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(45, 6, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(46, 7, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(47, 8, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(48, 9, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(49, 10, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(50, 11, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(51, 12, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(52, 13, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(53, 14, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(54, 15, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(55, 16, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(56, 17, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(57, 18, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(58, 19, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(59, 20, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(60, 21, 2, '2025/2026', 'Genap', '', '2026-06-17 09:59:55'),
(61, 2, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(62, 3, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(63, 4, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(64, 5, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(65, 6, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(66, 7, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(67, 8, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(68, 9, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(69, 10, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(70, 11, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(71, 12, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(72, 13, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(73, 14, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(74, 15, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(75, 16, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(76, 17, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(77, 18, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(78, 19, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(79, 20, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(80, 21, 31, '2025/2026', 'Genap', '', '2026-06-17 10:00:11'),
(81, 2, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(82, 3, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(83, 4, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(84, 5, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(85, 6, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(86, 7, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(87, 8, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(88, 9, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(89, 10, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(90, 11, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(91, 12, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(92, 13, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(93, 14, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(94, 15, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(95, 16, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(96, 17, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(97, 18, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(98, 19, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(99, 20, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38'),
(100, 21, 8, '2025/2026', 'Genap', '', '2026-06-17 10:00:38');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `id_prodi` int(11) DEFAULT NULL,
  `semester` int(11) NOT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mahasiswa`, `id_user`, `nim`, `nama_lengkap`, `id_prodi`, `semester`, `id_kelas`, `alamat`, `no_hp`, `created_at`) VALUES
(2, 27, '2307771906', 'Rui Nagisa Almeira Winterstar', 1, 4, 120, 'Jln. Teratai', '083874769909', '2026-06-16 11:20:34'),
(3, 38, '230777001', 'Giska Nur Islami Pasaribu', 1, 4, 120, 'Jln. Pancur Batu Gg. Polri', '083678912401', '2026-06-17 08:41:01'),
(4, 39, '2307771850', 'Imel Ronauli Simaringga Sinaga', 1, 4, 120, 'Jln. Merdeka No. 17', '085763391234', '2026-06-17 08:42:14'),
(5, 40, '2307770245', 'Deswi Maharani', 1, 4, 120, 'Jln. Kesawan Gg. Intan No. 23', '081876923408', '2026-06-17 08:43:09'),
(6, 41, '2307770879', 'Nicholas Ginting', 1, 4, 120, 'Jln. Kumis Kucing No. 101', '082476783342', '2026-06-17 08:44:30'),
(7, 42, '2307775473', 'Sandiyah', 1, 4, 120, 'Jln. Karnaval Gg. Bugis', '083154892368', '2026-06-17 08:45:43'),
(8, 43, '2307775390', 'Chairunissa', 1, 4, 120, 'Jln. Bunga Matahari No. 19', '85673879084', '2026-06-17 08:46:44'),
(9, 44, '2307774580', 'Nabila Balqis', 1, 4, 120, 'Jln. Kaca Patri Gg. Apel No. 66', '086587560932', '2026-06-17 08:49:34'),
(10, 47, '2307771042', 'Sella Arcadia', 1, 4, 120, 'Jln. Api Biru Gg. Cyan No. 04', '085834125677', '2026-06-17 08:51:55'),
(11, 48, '2307779856', 'Lilouya Ameurenai', 1, 4, 120, 'Jln. Pesulap Merah Gg. Bunga', '087945637879', '2026-06-17 08:52:55'),
(12, 49, '2307771068', 'Rani Oktavia', 1, 4, 120, 'Jln. Hujan No. 75', '086356758684', '2026-06-17 08:53:54'),
(13, 50, '2307771032', 'Doni Setiawan', 1, 4, 120, 'Jln. Kurnia Gg. Selamet', '085637586270', '2026-06-17 08:54:39'),
(14, 51, '2307771098', 'Ayu Wulandari', 1, 4, 120, 'Jln. Kenangan Gg. Hati', '084583284969', '2026-06-17 08:55:48'),
(15, 52, '2307771096', 'Maya Sari', 1, 4, 120, 'Jln. Gatotkaca Gg. Mangga No. 98', '087845637281', '2026-06-17 08:56:51'),
(16, 53, '2307771010', 'Citra Lestari', 1, 4, 120, 'Jln. Melati Gg. Mekar', '082375345981', '2026-06-17 08:57:46'),
(17, 54, '2307771065', 'Yoga Pratama', 1, 4, 120, 'Jln. Balistik No. 33', '082458734693', '2026-06-17 08:59:27'),
(18, 55, '2307770367', 'Kevin Fernando', 1, 4, 120, 'Jln. Colorado No. 606', '084372359696', '2026-06-17 09:00:41'),
(19, 56, '2307770965', 'Ilham Maulana', 1, 4, 120, 'Jln. Bintang Kejora Gg. Aspirasi', '087329385982', '2026-06-17 09:01:42'),
(20, 57, '2307771123', 'Dinda Nirvana', 1, 4, 120, 'Jln. Ken Arok Gg. Cahaya', '083536534876', '2026-06-17 09:03:05'),
(21, 58, '2307770923', 'Akmal Maulana', 1, 4, 120, 'Jln. Diponegoro Gg. Batik No. 02', '082372354783', '2026-06-17 09:04:33');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id_mk` int(11) NOT NULL,
  `kode_mk` varchar(20) NOT NULL,
  `nama_mk` varchar(100) NOT NULL,
  `sks_teori` int(11) DEFAULT 0,
  `sks_praktik` int(11) DEFAULT 0,
  `semester` int(11) NOT NULL,
  `jenis_mk` enum('Wajib','Pilihan') NOT NULL DEFAULT 'Wajib',
  `konsentrasi` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id_mk`, `kode_mk`, `nama_mk`, `sks_teori`, `sks_praktik`, `semester`, `jenis_mk`, `konsentrasi`, `created_at`) VALUES
(1, 'PBD001', 'Pengantar Bisnis Digital', 3, 0, 1, 'Wajib', 'Umum', '2026-06-16 15:18:12'),
(2, 'MB002', 'Matematika Bisnis', 3, 0, 1, 'Wajib', 'Umum', '2026-06-16 15:48:45'),
(3, 'PED003', 'Pengantar Ekonomi Digital', 3, 0, 1, 'Wajib', 'Umum', '2026-06-16 15:49:24'),
(4, 'BIB004', 'Bahasa Inggris Bisnis', 4, 0, 1, 'Wajib', 'Umum', '2026-06-16 15:50:18'),
(5, 'TID005', 'Teknologi Informasi Dasar', 2, 2, 1, 'Wajib', 'Umum', '2026-06-16 15:51:17'),
(6, 'PK006', 'Pancasila & Kewarganegaraan', 2, 0, 1, 'Wajib', 'Umum', '2026-06-16 15:52:24'),
(7, 'MPD007', 'Manajemen Pemasaran Digital', 3, 0, 2, 'Wajib', 'Umum', '2026-06-16 15:53:40'),
(8, 'AD008', 'Akuntansi Digital', 2, 2, 2, 'Wajib', 'Umum', '2026-06-16 15:54:17'),
(9, 'SB009', 'Statistik Bisnis', 2, 2, 2, 'Wajib', 'Umum', '2026-06-16 15:55:54'),
(10, 'PKD010', 'Perilaku Konsumen Digital', 4, 0, 2, 'Wajib', 'Umum', '2026-06-16 15:56:37'),
(11, 'BDB011', 'Basis Data Bisnis', 2, 2, 2, 'Wajib', 'Umum', '2026-06-16 15:57:29'),
(12, 'KD012', 'Kewirausahaan Digital', 2, 0, 2, 'Wajib', 'Umum', '2026-06-16 15:58:54'),
(13, 'AKN119', 'Asuhan Kebidanan Neonatus', 2, 3, 4, 'Pilihan', 'Kebidanan', '2026-06-16 16:06:14'),
(14, 'AKB120', 'Asuhan Kebidanan Anak Balita', 2, 3, 4, 'Pilihan', 'Kebidanan', '2026-06-16 16:07:04'),
(15, 'DDC121', 'Deteksi Dini Complication', 3, 2, 4, 'Wajib', 'Umum', '2026-06-16 16:08:30'),
(16, 'MBK122', 'Manajemen Bencana Kesehatan', 2, 0, 4, 'Wajib', 'Umum', '2026-06-16 16:09:33'),
(17, 'PK123', 'Promosi Kesehatan', 2, 2, 4, 'Wajib', 'Umum', '2026-06-16 16:10:34'),
(18, 'EM124', 'Epidemiologi', 2, 0, 4, 'Wajib', 'Umum', '2026-06-16 16:11:17'),
(19, 'MRP080', 'Manajemen Rantai Pasok', 3, 0, 4, 'Wajib', 'Umum', '2026-06-16 16:12:45'),
(20, 'AUT081', 'Analisis Usaha Tani', 3, 2, 4, 'Wajib', 'Umum', '2026-06-16 16:14:25'),
(21, 'APK083', 'Agribisnis Perkebunan', 2, 3, 4, 'Pilihan', 'Agribisnis', '2026-06-16 16:15:29'),
(22, 'APT084', 'Agribisnis Peternakan', 2, 3, 4, 'Pilihan', 'Agribisnis', '2026-06-16 16:16:01'),
(23, 'TPP085', 'Teknologi Pasca Panen', 2, 2, 4, 'Wajib', 'Agribisnis', '2026-06-16 16:22:52'),
(24, 'KA086', 'Koperasi Agribisnis', 2, 0, 4, 'Wajib', 'Agribisnis', '2026-06-16 16:23:20'),
(25, 'PM070', 'Pemrograman Mobile', 2, 2, 4, 'Wajib', 'Umum', '2026-06-17 00:28:48'),
(26, 'RPL071', 'Rekayasa Perangkat Lunak', 3, 2, 4, 'Wajib', 'Informatika', '2026-06-17 00:29:46'),
(27, 'PW074', 'Pengembangan Web', 2, 3, 4, 'Wajib', 'Umum', '2026-06-17 00:31:31'),
(28, 'APS073', 'Analisis & Perancangan Sistem', 3, 0, 4, 'Wajib', 'Informatika', '2026-06-17 00:32:35'),
(29, 'KP030', 'Kepemimpinan', 4, 0, 4, 'Wajib', 'Umum', '2026-06-17 00:34:26'),
(30, 'IM021', 'Inklusivitas & Multikulturalisme', 2, 0, 3, 'Wajib', 'Umum', '2026-06-17 00:35:09'),
(31, 'MK023', 'Interaksi Manusia & Komputer', 3, 0, 4, 'Wajib', 'Umum', '2026-06-17 02:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah_prodi`
--

CREATE TABLE `mata_kuliah_prodi` (
  `id_mk_prodi` int(11) NOT NULL,
  `id_mk` int(11) NOT NULL,
  `id_prodi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah_prodi`
--

INSERT INTO `mata_kuliah_prodi` (`id_mk_prodi`, `id_mk`, `id_prodi`) VALUES
(1, 1, 1),
(2, 2, 5),
(3, 2, 1),
(4, 2, 6),
(5, 3, 5),
(6, 3, 1),
(7, 3, 6),
(8, 4, 1),
(9, 4, 6),
(10, 5, 1),
(11, 5, 2),
(12, 6, 5),
(13, 6, 1),
(14, 6, 2),
(15, 6, 3),
(16, 6, 6),
(17, 6, 4),
(18, 7, 1),
(19, 7, 6),
(20, 8, 1),
(21, 8, 6),
(22, 9, 1),
(23, 9, 6),
(24, 10, 1),
(25, 10, 6),
(26, 11, 5),
(27, 11, 1),
(28, 11, 2),
(29, 11, 6),
(30, 12, 5),
(31, 12, 1),
(32, 12, 6),
(37, 15, 3),
(38, 14, 3),
(39, 13, 3),
(40, 16, 3),
(41, 17, 3),
(42, 18, 3),
(43, 19, 5),
(44, 19, 1),
(45, 19, 6),
(46, 20, 5),
(47, 21, 5),
(48, 22, 5),
(49, 23, 5),
(50, 24, 5),
(51, 25, 1),
(52, 25, 2),
(53, 26, 1),
(54, 26, 2),
(55, 27, 1),
(56, 27, 2),
(57, 28, 1),
(58, 28, 2),
(59, 29, 5),
(60, 29, 1),
(61, 29, 2),
(62, 29, 3),
(63, 29, 6),
(64, 29, 4),
(65, 30, 5),
(66, 30, 1),
(67, 30, 2),
(68, 30, 3),
(69, 30, 6),
(70, 30, 4),
(73, 31, 1),
(74, 31, 2);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id_nilai` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `id_mk` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `tugas` decimal(5,2) DEFAULT 0.00,
  `partisipasi` decimal(5,2) DEFAULT 0.00,
  `project` decimal(5,2) DEFAULT 0.00,
  `uts` decimal(5,2) DEFAULT 0.00,
  `uas` decimal(5,2) DEFAULT 0.00,
  `nilai_akhir` decimal(5,2) DEFAULT 0.00,
  `grade` varchar(2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id_nilai`, `id_mahasiswa`, `id_mk`, `id_dosen`, `tugas`, `partisipasi`, `project`, `uts`, `uas`, `nilai_akhir`, `grade`, `created_at`) VALUES
(1, 2, 31, 3, 80.00, 90.00, 89.00, 85.00, 87.00, 86.50, 'A', '2026-06-17 09:23:59'),
(2, 2, 27, 3, 87.00, 90.00, 90.00, 85.00, 85.00, 87.90, 'A', '2026-06-17 09:24:42'),
(3, 2, 29, 3, 80.00, 80.00, 83.00, 85.00, 85.00, 82.40, 'B+', '2026-06-17 09:28:36'),
(4, 21, 29, 3, 90.00, 90.00, 87.00, 80.00, 80.00, 86.10, 'A', '2026-06-24 10:54:36');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `target` enum('semua','mahasiswa','dosen') NOT NULL DEFAULT 'semua',
  `tanggal` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `isi`, `kategori`, `target`, `tanggal`, `created_at`) VALUES
(3, 'Pengumuman Libur Perkuliahan', 'Yth. Mahasiswa/i, Bapak/Ibu Dosen\r\n\r\nSehubungan dengan peringatan Hari Lahir Pancasila, kami informasikan bahwa kegiatan *perkuliahan diliburkan pada hari Senin, 1 Juni 2026.*\r\n\r\nPerkuliahan dan kegiatan akademik akan kembali dilaksanakan sesuai jadwal pada Selasa, 2 Juni 2026.\r\n\r\nDemikian informasi ini disampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.\r\n\r\n_*\"Dalam keberagaman kita bersatu, dalam Pancasila kita bertumbuh. Selamat Memperingati Hari Lahir Pancasila, 1 Juni 2026.\"*_\r\n\r\nBest Regards,\r\n\r\nBiro Akademik', 'Umum', 'semua', '2026-06-10', '2026-06-10 10:31:36'),
(4, 'Pengumuman Event Antarkelas', 'Dalam rangka rangkaian event-event yang dilaksanakan setiap kelas, diharapkan setiap kelas dapat merapikan ruangan kelas masing-masing dan mempersiapkan stand/lapak yang diperlukan\r\n\r\nSekian, terima kasih', 'Umum', 'mahasiswa', '2026-06-17', '2026-06-17 09:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` int(11) NOT NULL,
  `kode_prodi` varchar(10) DEFAULT NULL,
  `nama_prodi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `kode_prodi`, `nama_prodi`) VALUES
(1, 'BD', 'Bisnis Digital'),
(2, 'IF', 'Informatika'),
(3, 'KB', 'Kebidanan'),
(4, 'MH', 'Manajemen Kehutanan'),
(5, 'AG', 'Agribisnis'),
(6, 'KWH', 'Kewirausahaan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', '12345', 'admin', 'Admin Akademik', '2026-06-03 11:56:18'),
(2, 'dosen', '12345', 'dosen', 'Dosen Demo', '2026-06-03 11:56:18'),
(3, 'mahasiswa', '12345', 'mahasiswa', 'Mahasiswa Demo', '2026-06-03 11:56:18'),
(6, 'KanafuADC', '67890', 'mahasiswa', '', '2026-06-11 16:37:19'),
(13, 'ChokuM', '11111', 'dosen', 'Choku Mukanshinavia, S.E., M.M.', '2026-06-11 17:44:45'),
(14, 'MandaA', '22222', 'dosen', 'Manda Amelia, S.Kom., M.Kom.', '2026-06-12 17:50:28'),
(15, 'AldiS', '12345', 'mahasiswa', '', '2026-06-14 09:14:25'),
(16, 'NadiaP', '12345', 'mahasiswa', '', '2026-06-14 09:16:23'),
(17, 'AndiP', '12345', 'dosen', 'Dr. Andi Pratama, S.P., M.Si.', '2026-06-14 18:08:32'),
(18, 'RinaM', '12345', 'dosen', 'Dr. Rina Maharani, S.Hut., M.Si.', '2026-06-14 18:10:51'),
(19, 'BudiS', '12345', 'dosen', 'Budi Setiawan, S.Kom., M.TI.', '2026-06-14 18:13:10'),
(21, 'AuliaP', '12345', 'dosen', 'Ns. Aulia Putri, S.ST., M.Keb.', '2026-06-14 18:23:27'),
(22, 'SitiR', '12345', 'dosen', 'Siti Rahma, S.E., M.M.', '2026-06-14 18:25:44'),
(23, 'RizkyR', '12345', 'mahasiswa', '', '2026-06-15 14:11:55'),
(27, 'RuiNAW', '12345', 'mahasiswa', '', '2026-06-16 11:20:34'),
(30, 'FajarR', '12345', 'dosen', 'Fajar Ramadhan, S.Bns., M.S.E.', '2026-06-16 12:51:02'),
(33, 'HendraK', '12345', 'dosen', 'Dr. Hendra Kurniawan, S.Kom., M.Kom.', '2026-06-17 07:25:43'),
(34, 'WahyuH', '12345', 'dosen', 'Dr. Ir. Wahyu Hidayat, M.M.', '2026-06-17 07:27:40'),
(35, 'SitiA', '12345', 'dosen', ' Prof. Dr. Hj. Siti Aminah, S.SiT., M.Kes.', '2026-06-17 07:31:52'),
(36, 'FajarN', '12345', 'dosen', 'Dr. Ir. Fajar Nugroho, M.Env.Sc.', '2026-06-17 07:48:36'),
(37, 'FitriH', '12345', 'dosen', 'Dr. Fitri Handayani, S.E., M.Si.', '2026-06-17 07:50:31'),
(38, 'GiskaNIP', '12345', 'mahasiswa', '', '2026-06-17 08:41:01'),
(39, 'ImelRSS', '12345', 'mahasiswa', '', '2026-06-17 08:42:14'),
(40, 'DeswiM', '12345', 'mahasiswa', '', '2026-06-17 08:43:09'),
(41, 'NicholasG', '12345', 'mahasiswa', '', '2026-06-17 08:44:30'),
(42, 'Sandiyah', '12345', 'mahasiswa', '', '2026-06-17 08:45:43'),
(43, 'Chairunissa', '12345', 'mahasiswa', '', '2026-06-17 08:46:44'),
(44, 'NabilaB', '12345', 'mahasiswa', '', '2026-06-17 08:49:34'),
(45, 'YorumiFNS', '12345', 'mahasiswa', '', '2026-06-17 08:51:11'),
(47, 'SellaA', '12345', 'mahasiswa', '', '2026-06-17 08:51:55'),
(48, 'LilouyaA', '12345', 'mahasiswa', '', '2026-06-17 08:52:55'),
(49, 'RaniO', '12345', 'mahasiswa', '', '2026-06-17 08:53:54'),
(50, 'DoniS', '12345', 'mahasiswa', '', '2026-06-17 08:54:39'),
(51, 'AyuW', '12345', 'mahasiswa', '', '2026-06-17 08:55:48'),
(52, 'MayaS', '12345', 'mahasiswa', '', '2026-06-17 08:56:51'),
(53, 'CitraL', '12345', 'mahasiswa', '', '2026-06-17 08:57:46'),
(54, 'YogaP', '12345', 'mahasiswa', '', '2026-06-17 08:59:27'),
(55, 'KevinF', '12345', 'mahasiswa', '', '2026-06-17 09:00:41'),
(56, 'IlhamM', '12345', 'mahasiswa', '', '2026-06-17 09:01:42'),
(57, 'DindaN', '12345', 'mahasiswa', '', '2026-06-17 09:03:05'),
(58, 'AkmalM', '12345', 'mahasiswa', '', '2026-06-17 09:04:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `id_jadwal` (`id_jadwal`),
  ADD KEY `id_mahasiswa` (`id_mahasiswa`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `nidn` (`nidn`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `dosen_mata_kuliah`
--
ALTER TABLE `dosen_mata_kuliah`
  ADD PRIMARY KEY (`id_dosen_mk`),
  ADD KEY `id_dosen` (`id_dosen`),
  ADD KEY `id_mk` (`id_mk`),
  ADD KEY `fk_dosen_mk_kelas` (`id_kelas`);

--
-- Indexes for table `jadwal_kuliah`
--
ALTER TABLE `jadwal_kuliah`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_dosen_mk` (`id_dosen_mk`);

--
-- Indexes for table `jadwal_ujian`
--
ALTER TABLE `jadwal_ujian`
  ADD PRIMARY KEY (`id_ujian`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD UNIQUE KEY `kode_kelas` (`kode_kelas`);

--
-- Indexes for table `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id_krs`),
  ADD KEY `id_mahasiswa` (`id_mahasiswa`),
  ADD KEY `id_mk` (`id_mk`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `fk_mahasiswa_kelas` (`id_kelas`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id_mk`),
  ADD UNIQUE KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `mata_kuliah_prodi`
--
ALTER TABLE `mata_kuliah_prodi`
  ADD PRIMARY KEY (`id_mk_prodi`),
  ADD KEY `id_mk` (`id_mk`),
  ADD KEY `id_prodi` (`id_prodi`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `id_mahasiswa` (`id_mahasiswa`),
  ADD KEY `id_mk` (`id_mk`),
  ADD KEY `id_dosen` (`id_dosen`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`),
  ADD UNIQUE KEY `nama_prodi` (`nama_prodi`);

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
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id_dosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `dosen_mata_kuliah`
--
ALTER TABLE `dosen_mata_kuliah`
  MODIFY `id_dosen_mk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `jadwal_kuliah`
--
ALTER TABLE `jadwal_kuliah`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `jadwal_ujian`
--
ALTER TABLE `jadwal_ujian`
  MODIFY `id_ujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `krs`
--
ALTER TABLE `krs`
  MODIFY `id_krs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mahasiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id_mk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `mata_kuliah_prodi`
--
ALTER TABLE `mata_kuliah_prodi`
  MODIFY `id_mk_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kuliah` (`id_jadwal`),
  ADD CONSTRAINT `absensi_ibfk_2` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`);

--
-- Constraints for table `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `dosen_mata_kuliah`
--
ALTER TABLE `dosen_mata_kuliah`
  ADD CONSTRAINT `dosen_mata_kuliah_ibfk_1` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`),
  ADD CONSTRAINT `dosen_mata_kuliah_ibfk_2` FOREIGN KEY (`id_mk`) REFERENCES `mata_kuliah` (`id_mk`),
  ADD CONSTRAINT `fk_dosen_mk_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);

--
-- Constraints for table `jadwal_kuliah`
--
ALTER TABLE `jadwal_kuliah`
  ADD CONSTRAINT `jadwal_kuliah_ibfk_1` FOREIGN KEY (`id_dosen_mk`) REFERENCES `dosen_mata_kuliah` (`id_dosen_mk`);

--
-- Constraints for table `krs`
--
ALTER TABLE `krs`
  ADD CONSTRAINT `krs_ibfk_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  ADD CONSTRAINT `krs_ibfk_2` FOREIGN KEY (`id_mk`) REFERENCES `mata_kuliah` (`id_mk`);

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `fk_mahasiswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `mata_kuliah_prodi`
--
ALTER TABLE `mata_kuliah_prodi`
  ADD CONSTRAINT `mata_kuliah_prodi_ibfk_1` FOREIGN KEY (`id_mk`) REFERENCES `mata_kuliah` (`id_mk`),
  ADD CONSTRAINT `mata_kuliah_prodi_ibfk_2` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`);

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  ADD CONSTRAINT `nilai_ibfk_2` FOREIGN KEY (`id_mk`) REFERENCES `mata_kuliah` (`id_mk`),
  ADD CONSTRAINT `nilai_ibfk_3` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
