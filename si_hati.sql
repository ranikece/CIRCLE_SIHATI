-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 04, 2026 at 08:31 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sihati_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `diaries`
--

CREATE TABLE `diaries` (
  `id` int NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `diary_date` date NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `mood` varchar(50) NOT NULL,
  `mood_label` varchar(50) NOT NULL,
  `content_hash` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `diaries`
--

INSERT INTO `diaries` (`id`, `user_id`, `diary_date`, `title`, `content`, `mood`, `mood_label`, `content_hash`, `created_at`) VALUES
(1, 1, '2026-06-02', 'hai', 'cape', 'senang', 'Senang', '0ed2fa2539de546945afee750df626e1e54543bf7fd05aad842e28f0969b06f8', '2026-06-02 17:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('webinar','workshop','seminar','komunitas') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'webinar',
  `event_date` date DEFAULT NULL,
  `date_label` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `time_label` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` enum('online','offline','hybrid') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online',
  `quota` int UNSIGNED NOT NULL DEFAULT '0',
  `registered_count` int UNSIGNED NOT NULL DEFAULT '0',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_class` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'eb-green',
  `status` enum('draft','published') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `title`, `category`, `event_date`, `date_label`, `start_time`, `end_time`, `time_label`, `location`, `mode`, `quota`, `registered_count`, `description`, `banner_class`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Webinar: Mengelola Stres di Masa Perkuliahan', 'webinar', '2026-05-15', '15 Mei 2026', '19:00:00', '21:00:00', '19.00 - 21.00 WIB', 'Online via Zoom', 'online', 100, 78, 'Pelajari strategi efektif menghadapi tekanan akademik, deadline, dan ekspektasi di masa kuliah bersama psikolog klinis berpengalaman.', 'eb-green', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(2, 'Workshop Mindfulness untuk Pemula', 'workshop', '2026-05-22', '22 Mei 2026', '09:00:00', '12:00:00', '09.00 - 12.00 WIB', 'Aula Kampus, Gedung B', 'offline', 30, 28, 'Workshop tatap muka intensif untuk belajar teknik mindfulness dasar yang bisa langsung diterapkan dalam kehidupan sehari-hari.', 'eb-teal', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(3, 'Seminar Nasional: Kesehatan Mental Generasi Z', 'seminar', '2026-06-01', '1 Jun 2026', '08:00:00', '16:00:00', '08.00 - 16.00 WIB', 'Jakarta Convention Center', 'offline', 500, 215, 'Seminar skala nasional membahas tantangan kesehatan mental generasi Z di era digital bersama pakar kesehatan jiwa Indonesia.', 'eb-amber', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(4, 'Support Group Online Mingguan', 'komunitas', NULL, 'Tiap Minggu', '19:30:00', '21:00:00', '19.30 - 21.00 WIB', 'Online via Meet', 'online', 12, 8, 'Sesi berbagi pengalaman dan saling mendukung dalam kelompok kecil yang aman dan terpercaya, difasilitasi oleh konselor terlatih.', 'eb-blue', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(5, 'Art Therapy: Ekspresi Diri Melalui Seni', 'workshop', '2026-06-08', '8 Jun 2026', '10:00:00', '13:00:00', '10.00 - 13.00 WIB', 'Ruang Seni Lt. 2', 'offline', 20, 12, 'Workshop terapi seni untuk mengekspresikan emosi dan pengalaman melalui berbagai media artistik. Tidak diperlukan kemampuan seni sebelumnya.', 'eb-rose', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(6, 'Webinar: Tidur Sehat untuk Mental yang Kuat', 'webinar', '2026-06-20', '20 Jun 2026', '15:00:00', '16:30:00', '15.00 - 16.30 WIB', 'Online via Zoom', 'online', 200, 45, 'Memahami hubungan antara kualitas tidur dan kesehatan mental, serta cara membangun kebiasaan tidur yang sehat dan konsisten.', 'eb-purple', 'published', '2026-05-21 16:40:18', '2026-05-21 16:40:18');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_registrations`
--

CREATE TABLE `kegiatan_registrations` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `kegiatan_id` int UNSIGNED NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auth_provider` enum('local','google') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `avatar_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `google_id`, `password`, `auth_provider`, `avatar_url`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@sihati.local', NULL, '$2y$12$./2zKYsCGFrIwj5G4QnYDOeCxyfezKuGSz1DtO.BhzmqoXLU.DBt2', 'local', NULL, 'admin', 'active', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(2, 'Demo User', 'user@sihati.local', NULL, '$2y$12$mtdB./EUW/fPJ1Rl/V6bBOR0SDn7YkVzsqh9cMXQ5X7qK8uyRhrIK', 'local', NULL, 'user', 'active', '2026-05-21 16:40:18', '2026-05-21 16:40:18'),
(5, 'wicaksono', 'oosatriyoo@gmail.com', NULL, '$2y$10$El7OTkiE7kM1FdB6BT4Kge37TUrpFjkob76JhQ2n5GltzNfgpx/KC', 'local', NULL, 'admin', 'active', '2026-05-21 16:47:11', '2026-05-21 16:47:11'),
(6, 'dewi', 'dewi@123.com', NULL, '$2y$10$kL/5UsGeBPY3Pn3YXf46GuUDYa6o8afYnWL0x0DU3cqtw9rIRkL2S', 'local', NULL, 'user', 'active', '2026-05-21 16:48:43', '2026-05-21 16:48:43'),
(7, 'reggy', 'test-api4@example.com', NULL, '$2y$10$IKBl4/io9N91ZRYNQwVyluPO9IP7wMCStumVUF1jq0g9wPhRkFSZe', 'local', NULL, 'user', 'active', '2026-12-04 07:23:44', '2026-12-04 07:23:44'),
(8, 'reggy', 'test-api5@example.com', NULL, '$2y$10$MAXPXw4VOXnH6gQVlzSB3OWKnJhLcjuGT4U6oEj4EQK5ItrFYhkqa', 'local', NULL, 'user', 'active', '2026-12-04 07:24:17', '2026-12-04 07:24:17'),
(9, 'reggy', 'reggydesvita5@gmail.com', NULL, '$2y$10$lw69AkMvZqGTMWlPhvmpQ.8PGWpoIw.R7X/P2fm9cAZQSa5nRKTKq', 'local', NULL, 'user', 'active', '2026-12-04 07:25:08', '2026-12-04 07:25:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diaries`
--
ALTER TABLE `diaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_kegiatan_title_date` (`title`,`date_label`);

--
-- Indexes for table `kegiatan_registrations`
--
ALTER TABLE `kegiatan_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_kegiatan` (`user_id`,`kegiatan_id`),
  ADD KEY `fk_registrations_kegiatan` (`kegiatan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diaries`
--
ALTER TABLE `diaries`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kegiatan_registrations`
--
ALTER TABLE `kegiatan_registrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diaries`
--
ALTER TABLE `diaries`
  ADD CONSTRAINT `diaries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kegiatan_registrations`
--
ALTER TABLE `kegiatan_registrations`
  ADD CONSTRAINT `fk_registrations_kegiatan` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_registrations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
