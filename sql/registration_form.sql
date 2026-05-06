-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 05:53 PM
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
-- Database: `registration_form`
--

-- --------------------------------------------------------

--
-- Table structure for table `1`
--

CREATE TABLE `1` (
  `fname` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_name`, `password`) VALUES
(1, 'saint', '$2y$10$65k.KLutXNTo5eNB2iggtO38pKOSNB6iuzccDs/jEALj5YY.5tnhG');

-- --------------------------------------------------------

--
-- Table structure for table `admin_accounts`
--

CREATE TABLE `admin_accounts` (
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_accounts`
--

INSERT INTO `admin_accounts` (`username`, `password`, `fullname`) VALUES
('saint', '$2y$10$QLNXmHSawRhuMqAojTNs5uDNC12kVG2u3Dt3bZA7cJjgYtHDndMU.', 'saint');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `total_questions` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `class`, `subject`, `start_time`, `end_time`, `total_questions`, `created_at`, `created_by`) VALUES
(1, '', 'MATHS', '2025-12-31 19:48:00', '2026-02-07 19:48:00', 10, '2025-12-31 18:49:07', 0),
(2, 'SS2B', 'English Language', '2025-12-31 20:13:00', '2026-01-09 20:13:00', 10, '2025-12-31 19:13:29', 0),
(3, 'SS2B', 'English Language', '2025-12-31 20:13:00', '2026-01-09 20:13:00', 10, '2026-01-01 14:35:39', 0),
(4, 'JSS1', 'Mathematics', '2026-04-22 23:00:00', '2026-06-03 23:56:00', 10, '2026-04-22 22:58:45', 0),
(5, 'JSS2', 'Mathematics', '2026-04-22 23:00:00', '2026-04-23 00:00:00', 10, '2026-04-22 23:00:13', 0),
(6, 'SS3B', 'Mathematics', '2026-04-23 00:00:00', '2026-04-30 00:17:00', 10, '2026-04-22 23:17:43', 0);

-- --------------------------------------------------------

--
-- Table structure for table `exam_questions`
--

CREATE TABLE `exam_questions` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` char(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_questions`
--

INSERT INTO `exam_questions` (`id`, `exam_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `created_at`) VALUES
(1, 1, 'what is a noun', 'a naming word', 'whatever', 'don\'t know?', 'hmm', 'A', '2026-04-22 23:10:09'),
(2, 1, 'what is a noun', 'a naming word', 'whatever', 'don\'t know?', 'hmm', 'A', '2026-04-22 23:10:09'),
(3, 1, 'what is a noun', 'a naming word', 'whatever', 'don\'t know?', 'hmm', 'A', '2026-04-22 23:10:09'),
(4, 2, 'what is your name?', 'a naming word', 'whatever', 'don\'t know?', 'a noun', 'D', '2026-04-22 23:10:09'),
(5, 2, 'what is your name?', 'a naming word', 'whatever', 'don\'t know?', 'a noun', 'D', '2026-04-22 23:10:09'),
(6, 6, 'FD', 'V', 'V', 'D', 'JJ', 'D', '2026-04-22 23:18:30'),
(7, 6, 'FD', 'V', 'V', 'D', 'JJ', 'D', '2026-04-22 23:24:06');

-- --------------------------------------------------------

--
-- Table structure for table `exam_responses`
--

CREATE TABLE `exam_responses` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `student_reg` varchar(50) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer` char(1) DEFAULT NULL,
  `answered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_responses`
--

INSERT INTO `exam_responses` (`id`, `exam_id`, `student_reg`, `question_id`, `answer`, `answered_at`) VALUES
(1, 1, 'EPGA/2025/000037', 1, 'A', '2025-12-31 19:01:38'),
(2, 1, 'EPGA/2025/000037', 1, 'A', '2025-12-31 19:17:02'),
(3, 1, 'EPGA/2025/000037', 2, 'A', '2025-12-31 19:17:02'),
(4, 1, 'EPGA/2025/000037', 3, 'A', '2025-12-31 19:17:03'),
(5, 6, 'EPGA/2025/000037', 6, '', '2026-04-23 15:48:34'),
(6, 6, 'EPGA/2025/000037', 7, '', '2026-04-23 15:48:34'),
(7, 6, 'EPGA/2025/000037', 6, '', '2026-04-23 15:48:41'),
(8, 6, 'EPGA/2025/000037', 7, '', '2026-04-23 15:48:41'),
(9, 6, 'EPGA/2025/000037', 6, '', '2026-04-23 15:49:03'),
(10, 6, 'EPGA/2025/000037', 7, '', '2026-04-23 15:49:03');

-- --------------------------------------------------------

--
-- Table structure for table `exam_sessions`
--

CREATE TABLE `exam_sessions` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `student_reg` varchar(50) NOT NULL,
  `started_at` datetime NOT NULL,
  `finished_at` datetime DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `info_admin`
--

CREATE TABLE `info_admin` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `info_user`
--

CREATE TABLE `info_user` (
  `id` int(10) NOT NULL,
  `reg_no` varchar(30) DEFAULT NULL,
  `fname` varchar(100) DEFAULT NULL,
  `class` varchar(50) NOT NULL,
  `subject1` varchar(100) DEFAULT NULL,
  `subject2` varchar(100) DEFAULT NULL,
  `subject3` varchar(100) DEFAULT NULL,
  `subject4` varchar(100) DEFAULT NULL,
  `subject5` varchar(100) DEFAULT NULL,
  `subject6` varchar(100) DEFAULT NULL,
  `subject7` varchar(100) DEFAULT NULL,
  `subject8` varchar(100) DEFAULT NULL,
  `subject9` varchar(100) DEFAULT NULL,
  `examination_type` varchar(50) DEFAULT NULL,
  `passport` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_user`
--

INSERT INTO `info_user` (`id`, `reg_no`, `fname`, `class`, `subject1`, `subject2`, `subject3`, `subject4`, `subject5`, `subject6`, `subject7`, `subject8`, `subject9`, `examination_type`, `passport`) VALUES
(1, NULL, 'ol5', '', 'CA', 'CA', 'CA', 'CA', 'US', 'CA', 'CA', '', '', '', ''),
(2, NULL, 'ol5', '', 'CA', 'CA', 'CA', 'CA', 'US', 'CA', 'CA', '', '', '', ''),
(3, NULL, 'John', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(4, NULL, 'John', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(5, NULL, 'John', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(6, NULL, 'John', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(7, NULL, 'saint', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(8, NULL, 'saint', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(9, NULL, 'saint', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(10, NULL, 'saint', '', 'US', 'CA', 'CA', 'CA', 'CA', 'CA', 'CA', '', '', '', ''),
(11, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(12, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(13, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(14, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(15, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(16, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(17, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(18, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'ICT', 'Biology', 'Chemistry', 'Physics', '', '', 'Promotional', ''),
(19, NULL, 'saint', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', '968', 'img_691f492cb4bc2.jpg'),
(20, NULL, 'saint', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', '968', 'img_691f4b4184d73.jpg'),
(21, NULL, 'iiyuyui', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', 'A', 'img_691f4b6c6e023.jpg'),
(22, NULL, 'iiyuyui', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', 'A', 'img_691f4c9c3f4c8.jpg'),
(23, NULL, 'iiyuyui', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', 'A', 'img_691f4cfe4e7c1.jpg'),
(24, NULL, 'iiyuyui', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', 'A', 'img_691f4d9751c10.jpg'),
(25, NULL, 'iiyuyui', '', 'd', 'd', 'dg', 'vv', 'a', 'dw', 'w', '', '', 'A', 'img_691f4e54caf34.jpg'),
(26, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Biology', 'Physics', 'Chemistry', 'ICT', '', '', 'PROMOTIONAL', 'img_692497b600d44.jpg'),
(27, NULL, 'saint', '', 'Agricultural Science', 'ICT', 'Chemistry', 'Government', 'Geography', 'Civic Education', 'Mathematics', '', '', 'PROMOTIONAL', 'img_6926069c425e9.jpg'),
(28, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_692606e4c57b0.jpg'),
(29, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_69260735c2415.jpg'),
(30, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_6926075f04918.jpg'),
(31, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_6926076529784.jpg'),
(32, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_6926079c44a4d.jpg'),
(33, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_692607a16948f.jpg'),
(34, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Physics', 'Biology', 'Chemistry', '', '', 'PROMOTIONAL', 'img_692607df74ae2.jpg'),
(35, NULL, 'saint', '', 'English Language', 'Commerce', 'Accounting', 'Geography', 'ICT', 'Agricultural Science', 'Geography', '', '', 'PROMOTIONAL', 'img_6926080b02634.jpg'),
(36, NULL, 'ezendaba saint', '', 'Mathematics', 'English Language', 'Literature', 'Commerce', 'Marketing', 'Commerce', 'Agricultural Science', '', '', 'PROMOTIONAL', 'img_6945806643c8a.jpg'),
(37, NULL, 'ezendaba saint', '', 'Geography', 'Accounting', 'Agricultural Science', 'ICT', 'Chemistry', 'Physics', 'Biology', '', '', 'TERMINAL', 'img_694583ff73571.jpg'),
(38, NULL, 'ezendaba saint', '', 'Geography', 'Accounting', 'Agricultural Science', 'ICT', 'Chemistry', 'Physics', 'Biology', '', '', 'TERMINAL', 'img_6945853637542.jpg'),
(39, NULL, 'ezendaba saint', '', 'Geography', 'Accounting', 'Agricultural Science', 'ICT', 'Chemistry', 'Physics', 'Biology', '', '', 'TERMINAL', 'img_694586ebae9f9.jpg'),
(40, NULL, 'John s', '', 'French', 'Commerce', 'Accounting', 'Geography', 'Physics', 'Government', 'Biology', '', '', 'TERMINAL', 'img_6945870fc55b6.jpg'),
(41, NULL, 'John s', '', 'French', 'Commerce', 'Accounting', 'Geography', 'Physics', 'Government', 'Biology', '', '', 'TERMINAL', '694587b352cee_pree.jpg'),
(42, NULL, 'John s', '', 'French', 'Commerce', 'Accounting', 'Geography', 'Physics', 'Government', 'Biology', '', '', 'TERMINAL', '694587b8f1e17_pree.jpg'),
(43, NULL, 'John s', '', 'French', 'Commerce', 'Accounting', 'Geography', 'Physics', 'Government', 'Biology', '', '', 'TERMINAL', '694587d124265_pree.jpg'),
(44, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'Christian Religious Studies', 'Agricultural Science', 'Commerce', 'Geography', '', '', 'promotional', '694587f331613_pree.jpg'),
(45, NULL, 'saint', '', 'Mathematics', 'English Language', 'Economics', 'Christian Religious Studies', 'Agricultural Science', 'Commerce', 'Geography', '', '', 'promotional', '694588cc1d1a4_pree.jpg'),
(46, NULL, 'saint jyiio', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Literature', 'Agricultural Science', 'ICT', '', '', 'promotional', '694588fd63004_pree.jpg'),
(47, NULL, 'saint jyiio', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Literature', 'Agricultural Science', 'ICT', '', '', 'promotional', 'img_69458cf70b925.jpg'),
(48, NULL, 'saint jyiio', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Literature', 'Agricultural Science', 'ICT', '', '', 'promotional', 'img_694590be04677.jpg'),
(49, NULL, 'saint ezendaba', '', 'MATHEMATICS', 'USE OF ENGLISH', 'ECONOMICS', 'PHYSICS', 'CHEMISTRY', 'BIOLOGY', 'ICT', '', '', 'TERMINAL', 'img_694591e1825e7.jpg'),
(50, NULL, 'saint ezendaba', '', 'MATHEMATICS', 'USE OF ENGLISH', 'ECONOMICS', 'PHYSICS', 'CHEMISTRY', 'BIOLOGY', 'ICT', '', '', 'TERMINAL', 'img_694593212070e.jpg'),
(51, NULL, 'saint', '', 'COMMERCE', 'MARKETING', 'CRS', 'LITERATURE', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', '', '', 'TERMINAL', 'img_6945935605a0f.jpg'),
(52, NULL, 'saint', '', 'COMMERCE', 'MARKETING', 'CRS', 'LITERATURE', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', '', '', 'TERMINAL', 'img_6945946b66c89.jpg'),
(53, NULL, 'saint', '', 'GOVERNMENT', 'CIVIC EDUCATION', 'ICT', 'LITERATURE', 'CRS', 'MARKETING', 'USE OF ENGLISH', '', '', 'PROMOTIONAL', 'img_69459581a3f67.jpg'),
(54, NULL, 'saint', '', 'COMMERCE', 'MARKETING', 'CRS', 'LITERATURE', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', '', '', 'TERMINAL', 'img_6945972c88062.jpg'),
(55, NULL, 'saint', '', 'COMMERCE', 'MARKETING', 'CRS', 'LITERATURE', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', '', '', 'TERMINAL', 'img_6945973341ded.jpg'),
(56, NULL, 'saint', '', 'LITERATURE', 'CRS', 'GOVERNMENT', 'CIVIC EDUCATION', 'MARKETING', 'COMMERCE', 'ACCOUNTING', '', '', 'PROMOTIONAL', 'img_69459754492e0.jpg'),
(57, NULL, 'saint ', '', 'LITERATURE', 'CRS', 'GOVERNMENT', 'CIVIC EDUCATION', 'MARKETING', 'COMMERCE', 'ACCOUNTING', '', '', 'PROMOTIONAL', 'img_6945983f13998.jpg'),
(58, NULL, 'saint ', '', 'LITERATURE', 'CRS', 'GOVERNMENT', 'CIVIC EDUCATION', 'MARKETING', 'COMMERCE', 'ACCOUNTING', '', '', 'PROMOTIONAL', 'img_694598926c822.jpg'),
(59, NULL, 'saint', '', 'LITERATURE', 'CRS', 'GOVERNMENT', 'CIVIC EDUCATION', 'MARKETING', 'COMMERCE', 'ACCOUNTING', '', '', 'PROMOTIONAL', 'img_69459980befaa.jpg'),
(60, NULL, 'saint', '', 'MATHEMATICS', 'USE OF ENGLISH', 'ECONOMICS', 'PHYSICS', 'ICT', 'MARKETING', 'GOVERNMENT', '', '', 'PROMOTIONAL', 'img_694599a6eaaf7.jpg'),
(61, NULL, 'saint', '', 'MATHEMATICS', 'USE OF ENGLISH', 'ECONOMICS', 'PHYSICS', 'ICT', 'MARKETING', 'GOVERNMENT', '', '', 'PROMOTIONAL', 'img_69459a18195c5.jpg'),
(62, NULL, 'saint', '', 'GOVERNMENT', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', 'CHEMISTRY', 'MARKETING', 'LITERATURE', '', '', 'PROMOTIONAL', 'img_69459a3c42c1b.jpg'),
(63, NULL, 'saint', '', 'GOVERNMENT', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', 'CHEMISTRY', 'MARKETING', 'LITERATURE', '', '', 'PROMOTIONAL', 'img_69459ad56a83b.jpg'),
(64, NULL, 'saint', '', 'GOVERNMENT', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', 'CHEMISTRY', 'MARKETING', 'LITERATURE', '', '', 'PROMOTIONAL', 'img_69459b38319f2.jpg'),
(65, NULL, 'saint', '', 'GOVERNMENT', 'CIVIC EDUCATION', 'ICT', 'LITERATURE', 'CRS', 'MARKETING', 'USE OF ENGLISH', '', '', 'PROMOTIONAL', 'img_6945af1be3495.jpg'),
(66, NULL, 'saint', '', 'GOVERNMENT', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', 'CHEMISTRY', 'MARKETING', 'LITERATURE', '', '', 'PROMOTIONAL', 'img_6945af1f8b87d.jpg'),
(67, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', 'img_6945afbc6b682.jpg'),
(68, NULL, 'saint', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', NULL, NULL),
(69, NULL, 'saint', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', NULL, NULL),
(70, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', NULL),
(71, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', NULL),
(72, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', NULL),
(73, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', NULL),
(74, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(75, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(76, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(77, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(78, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(79, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(80, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(81, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(82, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(83, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Marketing', 'ICT', 'French', 'Geography', '', '', 'PROMOTIONAL', ''),
(84, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Government', 'Accounting', 'Geography', 'Government', '', '', 'PROMOTIONAL', ''),
(85, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Government', 'Accounting', 'Geography', 'Government', '', '', 'PROMOTIONAL', ''),
(86, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Government', 'Accounting', 'Geography', 'Government', '', '', 'PROMOTIONAL', ''),
(87, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Government', 'Accounting', 'Geography', 'Government', '', '', 'PROMOTIONAL', ''),
(88, NULL, 'saint', '', 'Mathematics', 'English Language', 'Civic Education', 'Government', 'Accounting', 'Geography', 'Government', '', '', 'PROMOTIONAL', ''),
(89, NULL, 'saint', '', 'GOVERNMENT', 'MATHEMATICS', 'USE OF ENGLISH', 'PHYSICS', 'CHEMISTRY', 'MARKETING', 'LITERATURE', '', '', 'PROMOTIONAL', NULL),
(90, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', ''),
(91, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', ''),
(92, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', ''),
(93, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', '1766176796_pree.jpg'),
(94, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', '1766176844_pree.jpg'),
(95, NULL, 'saint', '', 'Mathematics', 'Economics', 'English Language', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Marketing', '', '', 'PROMOTIONAL', '1766176885_pree.jpg'),
(96, NULL, 'saint', '', 'Accounting', 'Geography', 'Commerce', 'Accounting', 'Literature', 'French', 'Economics', '', '', 'TERMINAL', '1766176925_pree.jpg'),
(97, NULL, 'Abraham', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Geography', '', '', 'PROMOTIONAL', 'passport_6945bf3064ecc3.91133843.jpg'),
(98, NULL, 'Abraham', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Geography', '', '', 'TERMINAL', 'passport_6945c0460a5821.45013615.jpg'),
(99, 'yiufjgh', 'saint', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Government', '', '', 'PROMOTIONAL', 'passport_6946643b36e7b7.29655346.jpg'),
(100, 'EPGA/2025/000028', 'saint', '', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Literature', 'Agricultural Science', 'Geography', '', '', 'TERMINAL', 'passport_69466932ba1093.86255510.jpg'),
(101, 'EPGA/2025/000026', 'saint', '', 'Mathematics', 'English Language', 'Literature', 'Chemistry', 'French', 'Accounting', 'Geography', '', '', 'TERMINAL', 'passport_694bf1dd08f0f0.14425396.jpg'),
(102, 'EPGA/2025/000037', 'Nkechi Ezendaba', 'SS3B', 'Mathematics', 'English Language', 'Economics', 'Civic Education', 'Christian Religious Studies', 'Literature', 'Physics', '', '', 'TERMINAL', 'passport_695413c72d7151.30800599.jpg'),
(104, 'EPGA/2026/000040', 'Ezendaba editor', 'SS2C', 'Mathematics', 'English Language', 'Hausa', 'ICT', 'Commerce', 'Christian Religious Studies', 'Government', '', '', 'TERMINAL', 'passport_695885a6b27254.39776268.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `info_users`
--

CREATE TABLE `info_users` (
  `id` int(10) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `subject1` varchar(50) NOT NULL,
  `subject2` varchar(50) NOT NULL,
  `subject3` varchar(50) NOT NULL,
  `subject4` varchar(50) NOT NULL,
  `subject5` varchar(50) NOT NULL,
  `subject6` varchar(50) NOT NULL,
  `subject7` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_users`
--

INSERT INTO `info_users` (`id`, `fname`, `subject1`, `subject2`, `subject3`, `subject4`, `subject5`, `subject6`, `subject7`) VALUES
(3, 'John', 'Duva', 'duva123', 'duvaj221@gmail.com', '1234567', '', '', ''),
(4, 'Abraham', 'Salisu', 'duva123', 'tdgfvmhbn @khjfgbv.co', '1234', '', '', ''),
(5, 'Abraham', 'Salisu', 'duva123', 'tdgfvmhbn @khjfgbv.co', '1234', '', '', ''),
(6, 'Abraham', 'Salisu', 'duva123', 'tdgfvmhbn @khjfgbv.co', '1234', '', '', ''),
(7, 'Abraham', 'Salisu', 'ab123', 'tdgfvmhbn @khjfgbv.co', '`1223233543er', '', '', ''),
(8, 'saint', 'Ezendaba', 'star gram', 'ezendabasaint@gmail.com', '12345678saint', '', '', ''),
(9, 'saint', 'Ezendaba', 'star gram', 'ezendabasaintgmail.com', 'trrsfdgngvi78i6tyi', '', '', ''),
(10, 'saint', 'Ezendaba', '123', 'ezendabasaint@gmail.com', '89yuijnk', '', '', ''),
(11, 'saint', 'ezendaba', 'saint', 'ezendabasaint@gmail.com', '12345saint', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `reference` varchar(100) NOT NULL,
  `amount` decimal(10,2) DEFAULT 1000.00,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `assigned_pin` varchar(20) DEFAULT NULL,
  `pin_assigned_at` datetime DEFAULT NULL,
  `gateway_ref` varchar(100) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `verified_payload` text DEFAULT NULL,
  `callback_count` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `reference`, `amount`, `status`, `assigned_pin`, `pin_assigned_at`, `gateway_ref`, `paid_amount`, `paid_at`, `verified_payload`, `callback_count`, `created_at`) VALUES
(1, NULL, 'TX-1777065381-9456', 1000.00, '', '3409-1480-4173-9531', '2026-04-25 03:38:35', NULL, NULL, NULL, NULL, 0, '2026-04-24 22:16:21'),
(2, NULL, 'SCR_18D1FA7D0A', 1000.00, 'completed', '1617-7881-8778-1004', '2026-04-25 10:53:21', NULL, NULL, NULL, NULL, 0, '2026-04-25 03:06:00'),
(3, NULL, 'SCR_637E451C2E', 1000.00, '', '9265-9250-2734-6358', '2026-04-25 03:39:51', NULL, NULL, NULL, NULL, 0, '2026-04-25 03:39:40'),
(4, NULL, 'SCR_14F580CD77', 1000.00, '', '8969-8273-2941-6105', '2026-04-25 04:19:29', NULL, NULL, NULL, NULL, 0, '2026-04-25 04:07:43'),
(5, NULL, 'SCR_A86884C513', 1000.00, 'completed', '2980-1715-3481-4789', '2026-04-25 10:55:18', NULL, NULL, NULL, NULL, 0, '2026-04-25 10:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `scratch_cards`
--

CREATE TABLE `scratch_cards` (
  `id` int(11) NOT NULL,
  `pin` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'unused',
  `payment_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scratch_cards`
--

INSERT INTO `scratch_cards` (`id`, `pin`, `status`, `payment_id`, `created_at`, `used_at`) VALUES
(1, '3409-1480-4173-9531', 'used', 1, '2026-04-25 03:38:34', '2026-04-25 03:38:35'),
(2, '9265-9250-2734-6358', 'used', 3, '2026-04-25 03:38:34', '2026-04-25 03:39:51'),
(3, '8969-8273-2941-6105', 'used', 4, '2026-04-25 03:38:35', '2026-04-25 04:19:29'),
(4, '1617-7881-8778-1004', 'used', 2, '2026-04-25 03:38:35', '2026-04-25 10:53:21'),
(5, '2980-1715-3481-4789', 'used', 5, '2026-04-25 03:38:35', '2026-04-25 10:55:17'),
(6, '5332-2486-8316-9447', 'unused', NULL, '2026-04-25 03:38:35', NULL),
(7, '3839-0098-8112-6814', 'unused', NULL, '2026-04-25 03:38:35', NULL),
(8, '6040-0240-1424-1282', 'unused', NULL, '2026-04-25 03:38:35', NULL),
(9, '3852-2644-1958-9107', 'unused', NULL, '2026-04-25 03:38:35', NULL),
(10, '6920-9405-2570-6553', 'unused', NULL, '2026-04-25 03:38:35', NULL),
(11, '8262-8177-3908-5910', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(12, '0815-0527-2383-9269', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(13, '9153-9920-8165-9554', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(14, '8737-7592-4304-2261', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(15, '6595-4796-8462-4449', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(16, '6653-0668-8175-5307', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(17, '6830-6873-0411-3403', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(18, '5202-5348-3921-2546', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(19, '8802-6620-1825-5428', 'unused', NULL, '2026-04-25 03:38:42', NULL),
(20, '3142-4860-1256-7724', 'unused', NULL, '2026-04-25 03:38:43', NULL),
(21, '8260-0937-5002-3515', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(22, '5936-9985-5718-6697', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(23, '7211-9314-2855-9559', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(24, '4316-3620-5437-5837', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(25, '4705-8538-4037-2019', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(26, '5760-7983-1360-9629', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(27, '5134-6816-9621-6727', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(28, '2410-8697-2314-4526', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(29, '0712-3049-5856-7290', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(30, '9296-8558-8048-9117', 'unused', NULL, '2026-04-25 03:38:47', NULL),
(31, '8929-8084-6979-9953', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(32, '6678-2832-2513-1747', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(33, '7072-5074-3231-0472', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(34, '8769-2582-6028-1337', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(35, '1247-8557-4085-9632', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(36, '8279-0244-1204-7792', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(37, '1627-2045-5463-6511', 'unused', NULL, '2026-04-25 03:38:48', NULL),
(38, '5676-6512-1610-1106', 'unused', NULL, '2026-04-25 03:38:49', NULL),
(39, '0758-7586-6820-1786', 'unused', NULL, '2026-04-25 03:38:49', NULL),
(40, '0647-8956-5561-8481', 'unused', NULL, '2026-04-25 03:38:49', NULL),
(41, '2960-9537-8246-0509', 'unused', NULL, '2026-04-25 03:42:28', NULL),
(42, '1892-7189-8602-0659', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(43, '2907-3236-0747-5483', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(44, '4235-2694-4021-3320', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(45, '2288-4268-7787-3195', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(46, '3872-5002-3773-6555', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(47, '9049-4931-1620-7497', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(48, '0908-3174-6465-7123', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(49, '8420-7882-8787-6304', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(50, '5649-6881-0293-6000', 'unused', NULL, '2026-04-25 03:42:29', NULL),
(51, '0118-5701-6393-9104', 'unused', NULL, '2026-04-25 10:53:26', NULL),
(52, '5529-7240-9486-2401', 'unused', NULL, '2026-04-25 10:53:26', NULL),
(53, '9985-2739-3683-4828', 'unused', NULL, '2026-04-25 10:53:26', NULL),
(54, '6718-1527-9581-5894', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(55, '6344-1965-7745-9116', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(56, '1407-4366-2019-4894', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(57, '4319-5525-7331-3379', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(58, '1558-1083-0169-1833', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(59, '5588-7740-3222-0805', 'unused', NULL, '2026-04-25 10:53:27', NULL),
(60, '3675-7687-4893-1098', 'unused', NULL, '2026-04-25 10:53:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_results`
--

CREATE TABLE `student_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mathematics` int(11) DEFAULT NULL,
  `english` int(11) DEFAULT NULL,
  `science` int(11) DEFAULT NULL,
  `social_studies` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_results`
--

INSERT INTO `student_results` (`id`, `user_id`, `mathematics`, `english`, `science`, `social_studies`, `created_at`) VALUES
(1, 4, NULL, NULL, NULL, NULL, '2025-12-14 17:58:30'),
(2, 4, NULL, NULL, NULL, NULL, '2025-12-14 17:58:37'),
(3, 4, NULL, NULL, NULL, NULL, '2025-12-14 17:58:47'),
(4, 4, NULL, NULL, NULL, NULL, '2025-12-14 17:59:42'),
(5, 4, NULL, NULL, NULL, NULL, '2025-12-14 18:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `subject_codes`
--

CREATE TABLE `subject_codes` (
  `id` int(11) NOT NULL,
  `class` varchar(20) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject_codes`
--

INSERT INTO `subject_codes` (`id`, `class`, `subject`, `code`, `created_by`, `created_at`) VALUES
(1, 'JSS1', 'Mathematics', 'MAT-JSS1-ZLW9', 0, '2026-04-22 22:55:37'),
(2, 'JSS2', 'Mathematics', 'MAT-JSS2-B64S', 0, '2026-04-22 22:59:48'),
(3, 'SS3B', 'Mathematics', 'MAT-SS3B-B372', 0, '2026-04-22 23:17:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `fullname`, `created_at`) VALUES
(1, 'ezendabasaint@gmail.com', '$2y$10$DuDa1Wz2gjWGz4b8ZDGeD..V5SsLusE5NBcUNIQjggzWtSYx8bmq.', 'ezendaba saint', '2025-11-28 18:22:14'),
(2, 'eagle\'speakgglobalacademy@gmail.com', '$2y$10$BPsPPkORCECrz.qUIs4/eu/pqM4r24YoOCMrySIDNhENWsrj3997C', 'saint', '2025-12-01 17:51:51'),
(4, 'saintezendaba@gmail.com', '$2y$10$V0HSaOCZMdkTCoLnyN.TJuHvRVOSasVVLAf4TKO1T565LyNgFVTr2', 'saint', '2025-12-10 18:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `webhook_logs`
--

CREATE TABLE `webhook_logs` (
  `id` int(11) NOT NULL,
  `provider` varchar(50) DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `processed` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_name` (`admin_name`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`);

--
-- Indexes for table `exam_responses`
--
ALTER TABLE `exam_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `info_user`
--
ALTER TABLE `info_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_no` (`reg_no`);

--
-- Indexes for table `info_users`
--
ALTER TABLE `info_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `scratch_cards`
--
ALTER TABLE `scratch_cards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pin` (`pin`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_results`
--
ALTER TABLE `student_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subject_codes`
--
ALTER TABLE `subject_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `unique_class_subject` (`class`,`subject`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `webhook_logs`
--
ALTER TABLE `webhook_logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exam_questions`
--
ALTER TABLE `exam_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `exam_responses`
--
ALTER TABLE `exam_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `info_user`
--
ALTER TABLE `info_user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `info_users`
--
ALTER TABLE `info_users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `scratch_cards`
--
ALTER TABLE `scratch_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_results`
--
ALTER TABLE `student_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subject_codes`
--
ALTER TABLE `subject_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `webhook_logs`
--
ALTER TABLE `webhook_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD CONSTRAINT `exam_questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`);

--
-- Constraints for table `exam_responses`
--
ALTER TABLE `exam_responses`
  ADD CONSTRAINT `exam_responses_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`),
  ADD CONSTRAINT `exam_responses_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `exam_questions` (`id`);

--
-- Constraints for table `student_results`
--
ALTER TABLE `student_results`
  ADD CONSTRAINT `student_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
