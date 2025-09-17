-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 10:57 AM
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
-- Database: `mahasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(10) UNSIGNED NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `credits` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `credits`, `description`, `created_at`, `updated_at`) VALUES
(5, 'ddp', 10, 'Dasar pemrograman', '2025-09-17 04:07:47', '2025-09-17 04:18:09'),
(6, 'Basis data', 4, 'Pemahaman awal dalam mengolah data', '2025-09-17 04:10:16', '2025-09-17 04:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `nim` varchar(20) NOT NULL,
  `entry_year` year(4) DEFAULT NULL,
  `umur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `nim`, `entry_year`, `umur`) VALUES
(14, '24151', '2121', 19),
(17, '241511067', '2024', 19),
(18, '241511068', '2024', 20),
(19, '241511069', '2024', 20);

-- --------------------------------------------------------

--
-- Table structure for table `takes`
--

CREATE TABLE `takes` (
  `id` int(10) UNSIGNED NOT NULL,
  `std_takes` int(10) UNSIGNED NOT NULL,
  `crs_taken` int(10) UNSIGNED NOT NULL,
  `enroll_date` date DEFAULT NULL,
  `semester` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `takes`
--

INSERT INTO `takes` (`id`, `std_takes`, `crs_taken`, `enroll_date`, `semester`) VALUES
(1, 17, 5, '2025-09-17', 'Ganjil'),
(2, 17, 6, '2025-09-17', 'Ganjil'),
(3, 19, 5, '2025-09-17', 'Ganjil'),
(4, 19, 6, '2025-09-17', 'Ganjil');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `full_name`, `created_at`, `updated_at`) VALUES
(14, '241511000', '$2y$10$wy3YzDf2PTymGo9wk3.nZeZcINzlj24/yO0FMrNJq86IlPul5IvLe', 'admin', 'gema adzan', '2025-09-17 03:10:06', '2025-09-17 03:10:06'),
(17, '241511067', '$2y$10$ZiTWMH5Y5Jko9CK90NrjO.vuD6l3PSonVZqpZu.3HvgR9d.aNWRvi', 'student', 'alexandrio', '2025-09-17 03:34:33', '2025-09-17 03:34:33'),
(18, '241511068', '$2y$10$2HOKYcWzW2IrCxTPHZ4TLOYYsWGj4Zqc2WxtWCcL4tBf8gu6mbNTu', 'student', 'raihan', '2025-09-17 03:35:09', '2025-09-17 03:35:09'),
(19, '241511069', '$2y$10$RsDf50LxHmrXRGBNldk0ouN5/iBHBi6tWtevrtDc3r0AWfnzzqZya', 'student', 'fairuz', '2025-09-17 03:37:18', '2025-09-17 03:37:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `takes`
--
ALTER TABLE `takes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_takes_student` (`std_takes`),
  ADD KEY `fk_takes_course` (`crs_taken`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `takes`
--
ALTER TABLE `takes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_user_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `takes`
--
ALTER TABLE `takes`
  ADD CONSTRAINT `fk_takes_course` FOREIGN KEY (`crs_taken`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_takes_student` FOREIGN KEY (`std_takes`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
