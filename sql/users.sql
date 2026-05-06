-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 05:54 PM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `password`, `created_at`) VALUES
(1, 'Super Admin', 'saint', '$2y$10$EI.EfgrdgqKIZ8fBOiKnD.L2GEav1bV1pSPzWl4BSYRUA4JleR21u', '2026-04-22 20:08:00');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(20) NOT NULL,
  `class_level` enum('creche','nursery','primary','secondary') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `class_level`, `created_at`) VALUES
(1, 'Creche 1', 'creche', '2026-04-22 21:01:46'),
(2, 'Creche 2', 'creche', '2026-04-22 21:01:46'),
(3, 'Nursery 1', 'nursery', '2026-04-22 21:01:46'),
(4, 'Nursery 2', 'nursery', '2026-04-22 21:01:46'),
(5, 'Primary 1', 'primary', '2026-04-22 21:01:46'),
(6, 'Primary 2', 'primary', '2026-04-22 21:01:46'),
(7, 'Primary 3', 'primary', '2026-04-22 21:01:46'),
(8, 'Primary 4', 'primary', '2026-04-22 21:01:46'),
(9, 'Primary 5', 'primary', '2026-04-22 21:01:46'),
(10, 'Primary 6', 'primary', '2026-04-22 21:01:46'),
(11, 'JSS 1', 'secondary', '2026-04-22 21:01:46'),
(12, 'JSS 2', 'secondary', '2026-04-22 21:01:46'),
(13, 'JSS 3', 'secondary', '2026-04-22 21:01:46'),
(14, 'SSS 1', 'secondary', '2026-04-22 21:01:46'),
(15, 'SSS 2A', 'secondary', '2026-04-22 21:01:46'),
(16, 'SSS 2B', 'secondary', '2026-04-22 21:01:46');

-- --------------------------------------------------------

--
-- Table structure for table `info_user`
--

CREATE TABLE `info_user` (
  `id` int(11) NOT NULL,
  `registration_number` varchar(30) DEFAULT NULL,
  `fname` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `other_names` varchar(150) DEFAULT NULL,
  `username` varchar(150) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `datetime` datetime DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `class_level` varchar(20) DEFAULT NULL,
  `class` varchar(20) DEFAULT NULL,
  `school_doc` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `reset_otp` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `otp_attempts` int(11) DEFAULT 0,
  `email_verified` tinyint(4) DEFAULT 0,
  `otp_code` varchar(6) DEFAULT NULL,
  `security_q1` varchar(255) DEFAULT NULL,
  `security_a1` varchar(255) DEFAULT NULL,
  `security_q2` varchar(255) DEFAULT NULL,
  `security_a2` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_user`
--

INSERT INTO `info_user` (`id`, `registration_number`, `fname`, `last_name`, `other_names`, `username`, `email`, `pass`, `country`, `datetime`, `phone`, `gender`, `class_level`, `class`, `school_doc`, `photo`, `created_at`, `reset_token`, `token_expiry`, `reset_otp`, `otp_expiry`, `otp_attempts`, `email_verified`, `otp_code`, `security_q1`, `security_a1`, `security_q2`, `security_a2`) VALUES
(9, NULL, 'iiyuyui', 'trtg', 'star', 'trytrf', 'nkechiezendaba1@gmail.com', '$2y$10$C2OIzkvQrWNf/I6Hmo8RJ.Rgk/4OPnnCLLTvoC9WmrinEREFbmc8W', 'Ghana', '2025-12-16 17:10:00', '2347035416378', 'female', 'nursery', NULL, 'uploads/document/1765901465_hausa.pdf', 'uploads/passport/1765901465_pree.jpg', '2025-12-16 16:11:06', NULL, NULL, NULL, '2025-12-16 17:25:31', 0, 0, '555044', NULL, NULL, NULL, NULL),
(19, NULL, 'jgfc', 'Duva', 'star', '123', 'ezendabasaint@gmail.com', '1234', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-16 18:26:12', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(20, 'EPGA/2025/000020', 'jgfc', 'Duva', 'star', 'mn', 'ezendabaaint@gmail.com', '$2y$10$OWBpkS4UGc3e/JnhQl8TeeMBYlzvhHKTUo7qzsxYKvraMJyKBvEmq', 'Nigeria', '2025-12-16 19:31:00', '2347035416378', 'male', 'secondary', NULL, 'uploads/document/1765909925_hausa.pdf', 'uploads/passport/1765909925_IMG-20251013-WA1704.jpg', '2025-12-16 18:32:06', NULL, NULL, NULL, '2025-12-16 19:42:06', 0, 0, '563139', NULL, NULL, NULL, NULL),
(22, NULL, 'ol5', 'ezendaba', 'star', 'km', 'ezendabasaint@dgmail.com', '1234', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-16 18:43:05', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(24, NULL, 'saint', 'Ezendaba', 'star', 'star gram 02', 'ezendab02asaint@gmail.com', '012', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-17 16:46:43', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(26, 'EPGA/2025/000026', 'saint', 'Ezendaba', 'star', 'saint001', 'ezendabasaint011@gmail.com', '$2y$10$44B9XQK3AjNgzp5F1cdKrOKzLStYznYfB0m1oMtUO5yrqF2SbkKNi', 'Nigeria', '2025-12-17 18:09:00', '07035416378', 'male', 'secondary', NULL, 'uploads/document/1765991391_hausa.pdf', 'uploads/passport/1765991391_IMG-20251013-WA1704.jpg', '2025-12-17 17:09:51', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(28, 'EPGA/2025/000028', 'saint', 'Ezendaba', 'star', 'duva12345', 'ezendabasaint1230@gmail.com', '$2y$10$sUkgdV4gR.NxV65a3FzoO.uHf4/7BDjkuh6lHvKTYf9sTzIBWw4wK', 'Nigeria', '2025-12-17 18:38:00', '07035416378', 'male', 'secondary', NULL, 'uploads/document/1765993153_hausa.pdf', 'uploads/passport/1765993153_IMG-20251013-WA1704.jpg', '2025-12-17 17:39:14', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(30, 'EPGA/2025/000030', 'Nkechi', 'Ezendaba', 'Fidelia', 'Nkechi', 'eaglespeakglobalacademy7@gmail.com', '$2y$10$Tf/b0.l2zrcKwe3cZyxX..wd9TmTOKyAS/TSPzLq7EPxu5Zc2M1Yq', 'Nigeria', '2025-12-30 17:57:00', '08146827502', 'female', 'secondary', NULL, 'uploads/document/1767113976_hausa.pdf', 'uploads/passport/1767113976_IMG-20251013-WA1703.jpg', '2025-12-30 16:59:37', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(31, NULL, 'Nkechi', 'Ezendaba', 'Fidelia', 'Fidelia', 'eaglespeakglobalacademy@gmail.com', '$2y$10$/Iui5JpgJwnRx41bjYNKvOhTpgNZzYQ8ozXI.BC/ezHPy6e4zWMFq', 'Nigeria', '2025-12-30 17:57:00', '08146827502', 'female', 'secondary', NULL, 'uploads/document/1767115391_hausa.pdf', 'uploads/passport/1767115391_IMG-20251013-WA1703.jpg', '2025-12-30 17:23:12', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(35, NULL, 'Nkechi', 'Ezendaba', 'Fidelia', 'Fidelia1', 'kechiezendaba1@gmail.com', '$2y$10$.MkZgvKqFQTqtbeViDosh.p67EKkN9Xwt14kIUOWvdTnPPyotNNFC', 'Nigeria', '2025-12-30 18:27:00', '08146827502', 'female', 'secondary', NULL, 'uploads/document/1767115948_hausa.pdf', 'uploads/passport/1767115948_IMG-20251013-WA1704.jpg', '2025-12-30 17:32:28', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(37, 'EPGA/2025/000037', 'Nkechi', 'Ezendaba', 'Fidelia', '123fidelia', 'nkechiezendaba123@gmail.com', '$2y$10$3if.x6G7pz43iR.pqijXNONd5HA9GIl5UlcY15iuREaHdlimeUPv6', 'Nigeria', '2025-12-30 18:46:00', '08146827502', 'female', 'secondary', NULL, 'uploads/document/1767116842_hausa.pdf', 'uploads/passport/1767116842_IMG-20251013-WA1704.jpg', '2025-12-30 17:47:22', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL),
(38, 'EPGA/2026/000038', 'Saint', 'Ezendaba', 'Star', 'Star', 'ezendabaeditor@gmail.com', '$2y$10$65k.KLutXNTo5eNB2iggtO38pKOSNB6iuzccDs/jEALj5YY.5tnhG', 'Nigeria', '2026-01-03 15:11:00', '08028674837', 'male', 'secondary', NULL, 'uploads/document/1767406521_basic4_math_exam.pdf', 'uploads/passport/1767406521_1000343037.jpg', '2026-01-03 02:15:22', NULL, NULL, NULL, NULL, 0, 0, NULL, 'What is your favourite color?', '$2y$10$faiNWJ34yucPjLhL0I8GrO9uOcuDdjhgtuRYZ/fYx0rySNdFB1q1q', 'What city were you born in?', '$2y$10$PPewoe.FbqDaqb3Zk7W7ie6KXWlpQndRXCpAn/RH.tuo3s0mzuqD2'),
(39, 'EPGA/2026/000039', 'saint', 'Ezendaba', 'star', 'alpha', 'alpha@gmail.com', '$2y$10$t2VdzWK26.ExQR6aylFIq.9oJa0zBTKXDQk63Amjy3YVDZKdKglY2', 'Nigeria', '2026-04-21 17:48:00', '08045845544411', 'male', 'secondary', NULL, 'uploads/document/1776790155_JAMB - Print Examination Slip.pdf', 'uploads/passport/1776790155_WhatsApp Image 2026-03-18 at 8.51.56 AM.jpeg', '2026-04-21 16:49:15', NULL, NULL, NULL, NULL, 0, 0, NULL, 'What was your first school?', '$2y$10$xqLrec9hhn4qK5r9LabFHeENxoPIqGODVKiPNF/05F6UiTlgQKJYi', 'What is your best friend\'s name?', '$2y$10$qXMKVQFzLyKwWB1s7sZcguQL/dWj4ifbQfGYfp2WTrgNSnC2xJGcG'),
(40, 'EPGA/2026/000040', 'saint', 'Ezendaba', 'star', 'omega', 'omega@gmail.com', '$2y$10$d6eG321qHKANv1v3.KJjQuXuHW0mXU4qiLpRaaWgqOVqRm0k/M4qu', 'Nigeria', '2026-04-21 18:01:00', '08515815485', 'male', 'secondary', NULL, 'uploads/document/1776790899_enhanced_vacancy_poster.docx', 'uploads/passport/1776790899_ChatGPT Image Jan 27, 2026, 09_52_08 PM.png', '2026-04-21 17:01:39', NULL, NULL, NULL, NULL, 0, 0, NULL, 'What is your mother\'s maiden name?', '$2y$10$DGP8w7Yo7yW1ijrjlSFeSORkignxdJERryHBP7kuuMWaqlnMMgBwy', 'What city were you born in?', '$2y$10$.Jgg9fbme6dir5MTCqSwnu3yFzB0DjpJUqnI1Dqxox941/NKf5OwW'),
(41, 'EPGA/2026/000041', 'saint', 'ezendaba', 'Fidelia', 'SAINTS', 'ezendabasaint@gmail.comM', '$2y$10$uoVOrh59/gFfgzvqcQ9e4.YX/5qkH5whl0WYInb1N3wDhO7XZqwim', 'United States', '2026-04-22 22:29:00', '+2347035416378', 'male', 'secondary', 'SS3B', 'uploads/document/1776893435_', 'uploads/passport/1776893435_pree.jpg', '2026-04-22 21:30:35', NULL, NULL, NULL, NULL, 0, 0, NULL, 'What is your mother\'s maiden name?', '$2y$10$FuOOh0Bzm0xyqZkMIcU3meGJlTnV9FbkVF6h7cumoFA.NGUeYgpv2', 'What is your best friend\'s name?', '$2y$10$udTUIDvisuCH4CVbWxcCpuc/GO.CHbW6Cmn739kIgoOZlHRz.oeta');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('general','exam','payment','academic','urgent') DEFAULT 'general',
  `target_audience` enum('all','specific_student','specific_class') DEFAULT 'all',
  `target_id` varchar(50) DEFAULT NULL,
  `sender_id` int(11) NOT NULL,
  `sender_role` enum('admin','staff') DEFAULT 'admin',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `info_user`
--
ALTER TABLE `info_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_target` (`target_audience`,`target_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `info_user`
--
ALTER TABLE `info_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
