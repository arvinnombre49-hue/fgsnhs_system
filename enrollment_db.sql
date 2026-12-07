-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 02:39 PM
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
-- Database: `enrollment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `grade_level` varchar(20) NOT NULL,
  `contact_number` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `guardian_name` varchar(150) NOT NULL,
  `guardian_contact` varchar(30) NOT NULL,
  `guardian_relationship` varchar(50) NOT NULL,
  `status` enum('Pending Requirements','For Review','Approved','Rejected') DEFAULT 'Pending Requirements',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `first_name`, `middle_name`, `last_name`, `birthdate`, `gender`, `grade_level`, `contact_number`, `address`, `guardian_name`, `guardian_contact`, `guardian_relationship`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'juan', 'san jose', 'delacruz', '1993-04-12', 'Male', 'Grade 8', '09876543211', 'cjacjacbiucbauiscbuscbasuyby', 'susan dela cruz', '09123456789', 'Mother', 'Approved', '2026-09-30 11:36:16', '2026-10-08 13:07:48'),
(2, 4, 'arvin', 'Magbanua', 'nombre', '2004-12-23', 'Male', 'Grade 7', '09876543211', 'qwertyuijhgfd', 'marites nombre', '09876834634', 'Mother', 'Approved', '2026-10-07 14:21:45', '2026-10-07 14:32:26'),
(3, 5, 'Kean', 'san jose', 'Salmorin', '2003-01-04', 'Male', 'Grade 10', '0934364684', 'rghoweuivhiovnpon\'egp', 'susan dela cruz', '09123456789', 'Mother', 'Approved', '2026-12-05 14:02:42', '2026-12-05 14:04:23');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_requests`
--

CREATE TABLE `enrollment_requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_requests`
--

INSERT INTO `enrollment_requests` (`id`, `student_id`, `status`, `created_at`) VALUES
(1, 1, 'Approved', '2026-09-28 14:52:44'),
(2, 2, 'Pending', '2026-09-28 14:52:44'),
(3, 3, 'Pending', '2026-09-28 14:52:44'),
(4, 4, 'Approved', '2026-09-28 14:52:44'),
(5, 5, 'Approved', '2026-09-28 14:52:44'),
(6, 6, 'Rejected', '2026-09-28 14:52:44'),
(7, 7, 'Pending', '2026-09-30 11:36:16'),
(8, 8, 'Pending', '2026-10-07 14:21:45'),
(9, 9, 'Pending', '2026-12-05 14:02:42');

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `birth_certificate` varchar(255) DEFAULT NULL,
  `form_137` varchar(255) DEFAULT NULL,
  `good_moral` varchar(255) DEFAULT NULL,
  `id_picture` varchar(255) DEFAULT NULL,
  `requirements_complete` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requirements`
--

INSERT INTO `requirements` (`id`, `enrollment_id`, `user_id`, `birth_certificate`, `form_137`, `good_moral`, `id_picture`, `requirements_complete`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'req_6ac653efd51722.63796282.png', 'req_6ac653efd6dd21.89412052.png', 'req_6ac653efda9457.05456393.png', 'req_6ac653efde3fd5.10593334.png', 1, '2026-09-30 11:36:19', '2026-10-07 14:15:11'),
(2, 2, 4, 'req_6ac655a49b4b28.49705839.png', 'req_6ac655a49c8bc3.82575510.png', 'req_6ac655a49db245.86726768.png', 'req_6ac655a49f0400.61230605.png', 1, '2026-10-07 14:21:47', '2026-10-07 14:22:28'),
(3, 3, 5, 'req_6b1419d5830304.56766918.jpg', 'req_6b1419d5878105.23094605.jpg', 'req_6b1419d58bd644.69234647.jpg', 'req_6b1419d58f5564.49230932.png', 1, '2026-12-05 14:02:44', '2026-12-05 14:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `grade_level` varchar(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `grade_level`, `gender`, `email`, `status`, `created_at`) VALUES
(1, 'Juan Dela Cruz', 'Grade 7', 'Male', 'juan@gmail.com', 'Approved', '2026-09-28 14:52:44'),
(2, 'Maria Santos', 'Grade 8', 'Female', 'maria@gmail.com', 'Pending', '2026-09-28 14:52:44'),
(3, 'Pedro Reyes', 'Grade 9', 'Male', 'pedro@gmail.com', 'Pending', '2026-09-28 14:52:44'),
(4, 'Ana Lopez', 'Grade 10', 'Female', 'ana@gmail.com', 'Approved', '2026-09-28 14:52:44'),
(5, 'Carlos Villanueva', 'Grade 11', 'Male', 'carlos@gmail.com', 'Approved', '2026-09-28 14:52:44'),
(6, 'Isabella Garcia', 'Grade 12', 'Female', 'isabella@gmail.com', 'Rejected', '2026-09-28 14:52:44'),
(7, 'juan san jose delacruz', 'Grade 8', 'Male', 'jing@gmail.com', 'Approved', '2026-09-30 11:36:16'),
(8, 'arvin Magbanua nombre', 'Grade 7', 'Male', 'arvinnombre49@gmail.com', 'Approved', '2026-10-07 14:21:45'),
(9, 'Kean san jose Salmorin', 'Grade 10', 'Male', 'tuandojeann@gmail.com', 'Approved', '2026-12-05 14:02:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', NULL, NULL, 'admin123', 'admin', '2026-09-28 14:52:44'),
(2, 'Vinnom', 'Arvin Nombre', 'vinn@gmail.com', '$2y$10$R0yTl8E8D1hcPf/cf7Qy0uWbUXB0KyBChuJ6qQaSS7RM9poYdC2cS', 'student', '2026-09-28 16:01:12'),
(3, 'Jing', 'Je-Ann Tuando', 'jing@gmail.com', '$2y$10$.CGsnaekaKIwkXpSR7uGMuTrU/upUP8kHCQkZl/rBc1/jzvGBc0xq', 'student', '2026-09-29 12:39:44'),
(4, 'Vinna', 'Arvin Nombre', 'arvinnombre49@gmail.com', '$2y$10$VtEYlsKltzGeaY4JhJtfL.VSUvRIaCUDPWcMUISp8DzyxuhZ2x4NW', 'student', '2026-10-07 14:19:08'),
(5, 'lloyd', 'Lloyd Bernadez', 'tuandojeann@gmail.com', 'nombre123', 'student', '2026-10-09 14:28:06'),
(6, 'erbmon', 'Arvin N. Magbanua', 'erbmon97@gmail.com', 'password', 'student', '2026-12-05 14:53:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `enrollment_requests`
--
ALTER TABLE `enrollment_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `requirements`
--
ALTER TABLE `requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enrollment_requests`
--
ALTER TABLE `enrollment_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollment_requests`
--
ALTER TABLE `enrollment_requests`
  ADD CONSTRAINT `enrollment_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `requirements`
--
ALTER TABLE `requirements`
  ADD CONSTRAINT `requirements_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requirements_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
