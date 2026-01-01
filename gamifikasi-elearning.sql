-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Jan 2026 pada 05.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamifikasi-elearning`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_log`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.activity_log: #1932 - Table 'gamifikasi-elearning.activity_log' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.activity_log: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`activity_log`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `badges`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.badges: #1932 - Table 'gamifikasi-elearning.badges' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.badges: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`badges`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `badge_users`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.badge_users: #1932 - Table 'gamifikasi-elearning.badge_users' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.badge_users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`badge_users`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `courses`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.courses: #1932 - Table 'gamifikasi-elearning.courses' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.courses: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`courses`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `course_settings`
--

CREATE TABLE `course_settings` (
  `id` int(11) NOT NULL,
  `materi1_judul` varchar(255) NOT NULL,
  `materi2_judul` varchar(255) NOT NULL,
  `materi3_judul` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `course_settings`
--

INSERT INTO `course_settings` (`id`, `materi1_judul`, `materi2_judul`, `materi3_judul`) VALUES
(1, 'Pengenalan E-Learning', 'Gamifikasi Pembelajaran', 'Evaluasi Pembelajaran');

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.materi: #1932 - Table 'gamifikasi-elearning.materi' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.materi: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`materi`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `progress`
--

CREATE TABLE `progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level` int(11) DEFAULT 1,
  `quiz1_correct` int(11) DEFAULT 0,
  `total_quiz1` int(11) DEFAULT 5,
  `quiz2_correct` int(11) DEFAULT 0,
  `total_quiz2` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `progress`
--

INSERT INTO `progress` (`id`, `user_id`, `level`, `quiz1_correct`, `total_quiz1`, `quiz2_correct`, `total_quiz2`, `created_at`) VALUES
(1, 3, 1, 0, 5, 0, 10, '2025-12-31 06:56:32'),
(2, 5, 2, 5, 5, 0, 10, '2025-12-31 07:13:39'),
(3, 5, 2, 5, 5, 0, 10, '2025-12-31 07:14:29'),
(4, 5, 2, 5, 5, 0, 10, '2025-12-31 07:14:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `progress_mapel`
--

CREATE TABLE `progress_mapel` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bab1` tinyint(1) DEFAULT 0,
  `bab2` tinyint(1) DEFAULT 0,
  `bab3` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `progress_mapel`
--

INSERT INTO `progress_mapel` (`id`, `user_id`, `bab1`, `bab2`, `bab3`, `created_at`) VALUES
(1, 3, 1, 0, 0, '2025-12-31 01:37:39'),
(2, 5, 1, 0, 0, '2025-12-31 07:14:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `quizzes`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.quizzes: #1932 - Table 'gamifikasi-elearning.quizzes' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.quizzes: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`quizzes`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `coins` int(11) NOT NULL DEFAULT 0,
  `xp` int(11) DEFAULT 0,
  `kuis1_lulus` tinyint(1) NOT NULL DEFAULT 0,
  `kuis2_lulus` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `coins`, `xp`, `kuis1_lulus`, `kuis2_lulus`) VALUES
(3, 'anti', 'yulianti@gmail.com', '$2y$10$cRIirtOP1q0qW54HXhA31OsJ1on57daHqz3VUxgUSoh1.M7JhKZwC', 'user', 190, 190, 1, 0),
(5, '', 'admin@gmail.com', '$2y$10$a/gGU9NI8buoLSA90MSgWeYIAjcEIKDGuGo6izxjYbyzhM5Hez6kG', 'admin', 90, 90, 1, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_badges`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.user_badges: #1932 - Table 'gamifikasi-elearning.user_badges' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.user_badges: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`user_badges`' at line 1

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_quiz_results`
--
-- Kesalahan membaca struktur untuk tabel gamifikasi-elearning.user_quiz_results: #1932 - Table 'gamifikasi-elearning.user_quiz_results' doesn't exist in engine
-- Kesalahan membaca data untuk tabel gamifikasi-elearning.user_quiz_results: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `gamifikasi-elearning`.`user_quiz_results`' at line 1

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `course_settings`
--
ALTER TABLE `course_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `progress_mapel`
--
ALTER TABLE `progress_mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_unique` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `course_settings`
--
ALTER TABLE `course_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `progress`
--
ALTER TABLE `progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `progress_mapel`
--
ALTER TABLE `progress_mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `progress`
--
ALTER TABLE `progress`
  ADD CONSTRAINT `progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `progress_mapel`
--
ALTER TABLE `progress_mapel`
  ADD CONSTRAINT `fk_progress_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
