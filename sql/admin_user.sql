-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 05:52 PM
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
-- Database: `admin_user`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_user`
--

CREATE TABLE `admin_user` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(50) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `class` varchar(20) DEFAULT NULL,
  `exam_year` varchar(20) DEFAULT NULL,
  `term` varchar(20) DEFAULT NULL,
  `examination_type` varchar(50) DEFAULT NULL,
  `subject1` varchar(100) DEFAULT NULL,
  `grade1` varchar(5) DEFAULT NULL,
  `score1` varchar(10) DEFAULT NULL,
  `subject2` varchar(100) DEFAULT NULL,
  `grade2` varchar(5) DEFAULT NULL,
  `score2` varchar(10) DEFAULT NULL,
  `subject3` varchar(100) DEFAULT NULL,
  `grade3` varchar(5) DEFAULT NULL,
  `score3` varchar(10) DEFAULT NULL,
  `subject4` varchar(100) DEFAULT NULL,
  `grade4` varchar(5) DEFAULT NULL,
  `score4` varchar(10) DEFAULT NULL,
  `subject5` varchar(100) DEFAULT NULL,
  `grade5` varchar(5) DEFAULT NULL,
  `score5` varchar(10) DEFAULT NULL,
  `subject6` varchar(100) DEFAULT NULL,
  `grade6` varchar(5) DEFAULT NULL,
  `score6` varchar(10) DEFAULT NULL,
  `subject7` varchar(100) DEFAULT NULL,
  `grade7` varchar(5) DEFAULT NULL,
  `score7` varchar(10) DEFAULT NULL,
  `subject8` varchar(100) DEFAULT NULL,
  `grade8` varchar(5) DEFAULT NULL,
  `score8` varchar(10) DEFAULT NULL,
  `subject9` varchar(100) DEFAULT NULL,
  `grade9` varchar(5) DEFAULT NULL,
  `score9` varchar(10) DEFAULT NULL,
  `subject10` varchar(100) DEFAULT NULL,
  `grade10` varchar(5) DEFAULT NULL,
  `score10` varchar(10) DEFAULT NULL,
  `subject11` varchar(100) DEFAULT NULL,
  `grade11` varchar(5) DEFAULT NULL,
  `score11` varchar(10) DEFAULT NULL,
  `subject12` varchar(100) DEFAULT NULL,
  `grade12` varchar(5) DEFAULT NULL,
  `score12` varchar(10) DEFAULT NULL,
  `subject13` varchar(100) DEFAULT NULL,
  `grade13` varchar(5) DEFAULT NULL,
  `score13` varchar(10) DEFAULT NULL,
  `subject14` varchar(100) DEFAULT NULL,
  `grade14` varchar(5) DEFAULT NULL,
  `score14` varchar(10) DEFAULT NULL,
  `subject15` varchar(100) DEFAULT NULL,
  `grade15` varchar(5) DEFAULT NULL,
  `score15` varchar(10) DEFAULT NULL,
  `subject16` varchar(100) DEFAULT NULL,
  `grade16` varchar(5) DEFAULT NULL,
  `score16` varchar(10) DEFAULT NULL,
  `subject17` varchar(100) DEFAULT NULL,
  `grade17` varchar(5) DEFAULT NULL,
  `score17` varchar(10) DEFAULT NULL,
  `subject18` varchar(100) DEFAULT NULL,
  `grade18` varchar(5) DEFAULT NULL,
  `score18` varchar(10) DEFAULT NULL,
  `subject19` varchar(100) DEFAULT NULL,
  `grade19` varchar(5) DEFAULT NULL,
  `score19` varchar(10) DEFAULT NULL,
  `subject20` varchar(100) DEFAULT NULL,
  `grade20` varchar(5) DEFAULT NULL,
  `score20` varchar(20) DEFAULT NULL,
  `neatness` varchar(10) DEFAULT NULL,
  `politeness` varchar(10) DEFAULT NULL,
  `handwriting` varchar(10) DEFAULT NULL,
  `communication` varchar(10) DEFAULT NULL,
  `teacher_comment` text DEFAULT NULL,
  `principal_comment` text DEFAULT NULL,
  `student_position` varchar(20) DEFAULT NULL,
  `total_students` varchar(20) DEFAULT NULL,
  `attendance` varchar(20) DEFAULT NULL,
  `times_opened` varchar(20) DEFAULT NULL,
  `average_score` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_user`
--

INSERT INTO `admin_user` (`id`, `reg_no`, `fname`, `class`, `exam_year`, `term`, `examination_type`, `subject1`, `grade1`, `score1`, `subject2`, `grade2`, `score2`, `subject3`, `grade3`, `score3`, `subject4`, `grade4`, `score4`, `subject5`, `grade5`, `score5`, `subject6`, `grade6`, `score6`, `subject7`, `grade7`, `score7`, `subject8`, `grade8`, `score8`, `subject9`, `grade9`, `score9`, `subject10`, `grade10`, `score10`, `subject11`, `grade11`, `score11`, `subject12`, `grade12`, `score12`, `subject13`, `grade13`, `score13`, `subject14`, `grade14`, `score14`, `subject15`, `grade15`, `score15`, `subject16`, `grade16`, `score16`, `subject17`, `grade17`, `score17`, `subject18`, `grade18`, `score18`, `subject19`, `grade19`, `score19`, `subject20`, `grade20`, `score20`, `neatness`, `politeness`, `handwriting`, `communication`, `teacher_comment`, `principal_comment`, `student_position`, `total_students`, `attendance`, `times_opened`, `average_score`) VALUES
(1, 'EPGA/2025/000040', 'saint', 'SS3B', '2026', 'First Term', 'Terminal', 'Commerce', '', '', 'Physics', 'D', '4', 'Mathematics', 'A', '1', 'English Language', 'A', '4', 'Agricultural Science', 'A', '3', 'Islamic Religious Studies', 'C', '3', 'Literature in English', 'F', '12', 'Further Mathematics', 'E', '23', 'Computer Studies', 'B', '12', 'Technical Drawing', 'F', '22', 'Food and Nutrition', 'A', '12', 'Financial Accounting', 'E', '1', 'History', 'E', '12', 'Geography', 'A', '21', 'Government', 'A', '1', 'Commerce', 'A', '1', 'Christian Religious Studies', 'F', '1', '', '', '', '', '', '', '', '', '', 'A', 'A', 'A', 'A', 'nice', 'Poor performance. More effort required.', '3rd', '21', '100', '104', 10),
(2, 'EPGA/2025/000037', 'iiyuyui', 'SS2B', '2025', 'First Term', 'Terminal', 'Financial Accounting', 'B', '0', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'A', 'A', 'A', 'A', '1', 'Poor performance. More effort required.', '1', '1', '1', '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `main_admin`
--

CREATE TABLE `main_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `main_admin`
--

INSERT INTO `main_admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$mcMUqZxc0Ww6IizXcGbdVuqlY0Drc9qT3XPLnxbdf5SlMGOA/6QMe'),
(2, 'admin1', '$2y$10$rD7ODhATuuvIQxYOQq3W0eG9yarh7Ls1CN39n1ddB6lsfF0V2crYe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_user`
--
ALTER TABLE `admin_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `main_admin`
--
ALTER TABLE `main_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_user`
--
ALTER TABLE `admin_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `main_admin`
--
ALTER TABLE `main_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
