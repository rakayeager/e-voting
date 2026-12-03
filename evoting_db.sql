-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 05:44 AM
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
-- Database: `evoting_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$ylKy.rkuR9fWGjOmOSa4l.DUwYLjk/DDlQynSxrazw0E2lP7Qr746', '2026-12-03 00:52:25', '2026-12-03 00:56:17');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_urut` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `nomor_urut`, `nama`, `kelas`, `foto`, `visi`, `misi`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'F', 'XII RPL 1', 'cand_c15164a55dfe5ae5d0ce.jpg', 'Mewujudkan organisasi yang aktif, kreatif, disiplin, dan berprestasi.', 'Meningkatkan kedisiplinan siswa; mengembangkan kreativitas; memperkuat solidaritas.', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(2, 2, 'Shin Eun Soo', 'XII RPL 1', 'cand_441b938dc2d46ff4907e.png', 'Membangun organisasi yang inovatif, transparan, dan bertanggung jawab.', 'Meningkatkan program kerja; mengembangkan potensi siswa; membangun komunikasi.', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(3, 3, 'Citra Amelia', 'XII RPL 1', 'cand_7a3e2686c0be77f3a9ea.png', 'Mewujudkan lingkungan sekolah yang aktif, positif, dan kolaboratif.', 'Meningkatkan kegiatan sosial; mengembangkan kreativitas; mempererat kebersamaan.', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `nama_pemilihan` varchar(150) NOT NULL DEFAULT 'Pemilihan Ketua Organisasi',
  `status_pemilihan` enum('dibuka','ditutup') NOT NULL DEFAULT 'ditutup',
  `waktu_dibuka` datetime DEFAULT NULL,
  `waktu_ditutup` datetime DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `nama_pemilihan`, `status_pemilihan`, `waktu_dibuka`, `waktu_ditutup`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Pemilihan Ketua Osis', 'ditutup', NULL, NULL, 1, '2026-12-03 00:51:19', '2026-12-03 04:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `token` varchar(64) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `nama`, `kelas`, `token`, `rfid_uid`, `status_memilih`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad Fauzan', 'XII RPL 1', 'EV001A', 'A1B2C3D4', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(2, 'Budi Santoso', 'XII RPL 1', 'EV002B', 'B2C3D4E5', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(3, 'Citra Amelia', 'XII RPL 1', 'EV003C', 'C3D4E5F6', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(4, 'Dina Putri', 'XII RPL 1', 'EV004D', '0009388352', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(5, 'Eko Pratama', 'XII RPL 1', 'EV005E', '123', 0, '2026-12-03 00:51:19', '2026-12-03 04:36:44'),
(8, 'Fajar Nugroho', 'XII RPL 1', '93JRWV4Q', 'D4E5F6A7', 0, '2026-12-03 01:42:07', '2026-12-03 01:42:07'),
(9, 'Gita Permata', 'XII RPL 1', '5R7KM567', 'E5F6A7B8', 0, '2026-12-03 01:42:07', '2026-12-03 01:42:07'),
(10, 'Hendra Wijaya', 'XII RPL 2', 'GRJ5UW4U', 'F6A7B8C9', 0, '2026-12-03 01:42:07', '2026-12-03 01:42:07'),
(11, 'Intan Maharani', 'XII RPL 2', 'UBL5AK7Q', NULL, 0, '2026-12-03 01:42:07', '2026-12-03 01:42:07'),
(12, 'Joko Saputra', 'XII RPL 2', 'GF4A26YM', '0009393465', 0, '2026-12-03 01:42:07', '2026-12-03 04:00:57');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `voter_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_username` (`username`),
  ADD KEY `idx_admin_username` (`username`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_candidate_nomor` (`nomor_urut`),
  ADD KEY `idx_candidate_nama` (`nama`),
  ADD KEY `idx_candidate_active` (`is_active`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_settings_admin` (`updated_by`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_voter_token` (`token`),
  ADD UNIQUE KEY `uq_voter_rfid` (`rfid_uid`),
  ADD KEY `idx_voter_nama` (`nama`),
  ADD KEY `idx_voter_kelas` (`kelas`),
  ADD KEY `idx_voter_status` (`status_memilih`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_vote_voter` (`voter_id`),
  ADD KEY `idx_vote_candidate` (`candidate_id`),
  ADD KEY `idx_vote_created` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `fk_settings_admin` FOREIGN KEY (`updated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_vote_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vote_voter` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
