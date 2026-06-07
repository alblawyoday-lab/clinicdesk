-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 05 يونيو 2026 الساعة 20:42
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clinicdesk_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','canceled') DEFAULT 'pending',
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization_id` int(11) NOT NULL,
  `bio` text DEFAULT NULL,
  `working_days` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `specialization_id`, `bio`, `working_days`) VALUES
(1, 2, 2, NULL, ''),
(2, 3, 3, NULL, ''),
(3, 6, 4, NULL, ''),
(4, 8, 2, NULL, ''),
(5, 16, 1, NULL, '');

-- --------------------------------------------------------

--
-- بنية الجدول `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `created_at`) VALUES
(8, 17, '2026-06-05 17:39:42');

-- --------------------------------------------------------

--
-- بنية الجدول `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `notes` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `specializations`
--

CREATE TABLE `specializations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `specializations`
--

INSERT INTO `specializations` (`id`, `name`, `description`) VALUES
(1, 'القلب', NULL),
(2, 'العظام', NULL),
(3, 'مخ واعصاب', NULL),
(4, 'باطنة', NULL),
(5, 'دم', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','patient') NOT NULL,
  `profile_image` varchar(255) DEFAULT 'default.png',
  `status` enum('active','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `profile_image`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@clinicdesk.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'default.png', 'active', '2026-06-03 13:17:32'),
(5, 'محمد محسن', 'mjahoom@clinicdesk.com', NULL, '$2y$10$6csxSi6ro83U6s5jmG1JKu9VDuCh7VDfP3cn8l62vKN6ryYeptw1y', 'patient', 'default.png', 'active', '2026-06-02 15:35:13'),
(6, 'نى ', 'abdmin@clinicdesk.com', NULL, '$2y$10$tSuFNPdqHFFRj56gTa4F8.VZKQF/kp6W8/EHL4xAKOM2AwidUyvzu', 'doctor', 'default.png', 'active', '2026-06-03 12:42:07'),
(7, 'عبد محمود', 'abed@clinicdesk.com', NULL, '$2y$10$K1oj5Fo7kfL6bhBT2EoMBevpWJhx/d0mu6RkDWmNO9KYT9qUfc7rO', 'patient', 'default.png', 'active', '2026-06-03 13:02:39'),
(8, 'محمد عوض ', 'mohammed@clinicdesk.com', NULL, '$2y$10$aBQ88A2fm4MmRuOjjGdGI.OHyPb81ZhM7IgIuhKzzg651qjIAcIE6', 'doctor', 'default.png', 'active', '2026-06-05 09:15:17'),
(9, 'k k kn', 'admmin@clinicdesk.com', NULL, '$2y$10$qg57iyjj5aOE6oekw351Sed17n2TkJOhPIvxdlLDSvBKJTWcvJJki', 'patient', 'default.png', 'active', '2026-06-05 09:17:46'),
(11, 'محمد عوض', 'admkin@clinicdesk.com', NULL, '$2y$10$Xh6oEgjeqpwB9TihjG3ge.LXYJtsIsJvcLHyRfC4YJUgYUbbw3Cia', 'patient', 'default.png', 'active', '2026-06-05 10:07:29'),
(13, 'محمود خبيزة', 'adKmkin@clinicdesk.com', NULL, '$2y$10$A50MRPnsKKP9iSEzuyvJkeVsX93Z9UfhNj4aoMEbU7eJkLxj0n46K', 'patient', 'default.png', 'active', '2026-06-05 10:09:52'),
(15, 'مؤمن', 'mmm@clinicdesk.com', NULL, '$2y$10$mslf1JG4rfM5XOsnMyYHceleFftGeT4gvi4wBmD/c1hKxfeVytvz.', 'patient', 'default.png', 'active', '2026-06-05 15:50:25'),
(16, 'د.احمد محمد ', 'mohammedahmad@clinicdesk.com', NULL, '$2y$10$Jo1wTypDwBNzuFm.RS/Nh.trhcSPjqeVFPvZuRLYLiOwxgt0EMTZ6', 'doctor', 'default.png', 'active', '2026-06-05 17:39:22'),
(17, 'محمد محسن', 'mohsen@clinicdesk.com', NULL, '$2y$10$9bkmSyYK72HickHTj5aRxePkvBDQCLd9P2fiL8.3HL6ytX16kfl0m', 'patient', 'default.png', 'active', '2026-06-05 17:39:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_doctor_time` (`doctor_id`,`appt_date`,`appt_time`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `specialization_id` (`specialization_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `specializations`
--
ALTER TABLE `specializations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `specializations`
--
ALTER TABLE `specializations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`);

--
-- قيود الجداول `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
