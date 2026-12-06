-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 10:47 AM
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
-- Database: `plastic_mo_points_mo`
--
CREATE DATABASE IF NOT EXISTS `plastic_mo_points_mo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `plastic_mo_points_mo`;

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `ay_id` int(11) UNSIGNED NOT NULL,
  `ay_code` varchar(20) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('current','archived') DEFAULT 'current',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `role` enum('super_admin','officer') NOT NULL DEFAULT 'officer',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `log_id` int(11) UNSIGNED NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `target_admin_id` int(11) DEFAULT NULL,
  `target_username` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bottle_images`
--

CREATE TABLE `bottle_images` (
  `image_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `image_filename` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `captured_images`
--

CREATE TABLE `captured_images` (
  `image_id` int(11) UNSIGNED NOT NULL,
  `transaction_uuid` char(38) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `image_type` enum('bottle','bin') NOT NULL DEFAULT 'bottle',
  `image_path` varchar(255) NOT NULL,
  `review_status` enum('pending','reviewed','flagged') NOT NULL DEFAULT 'pending',
  `captured_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `fine_id` int(11) UNSIGNED NOT NULL,
  `fine_name` varchar(100) NOT NULL,
  `event_date` date DEFAULT NULL,
  `event_type` enum('Morning','Afternoon','Whole Day') DEFAULT 'Whole Day',
  `required_points` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `machine_status`
--

CREATE TABLE `machine_status` (
  `id` int(11) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'READY',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotion_snapshots`
--

CREATE TABLE `promotion_snapshots` (
  `snapshot_id` int(11) UNSIGNED NOT NULL,
  `snapshot_code` varchar(50) NOT NULL,
  `from_academic_year` varchar(20) DEFAULT NULL,
  `to_academic_year` varchar(20) DEFAULT NULL,
  `student_data` longtext NOT NULL,
  `total_students` int(11) DEFAULT 0,
  `promoted_count` int(11) DEFAULT 0,
  `graduated_count` int(11) DEFAULT 0,
  `status` enum('active','undone') DEFAULT 'active',
  `performed_by` varchar(100) DEFAULT NULL,
  `undone_at` datetime DEFAULT NULL,
  `undone_by` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `redemptions`
--

CREATE TABLE `redemptions` (
  `redemption_id` int(11) UNSIGNED NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `fine_id` int(11) UNSIGNED NOT NULL,
  `points_used` int(11) NOT NULL DEFAULT 0,
  `approved_by` int(11) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `student_notified` tinyint(1) DEFAULT 0,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `course` varchar(50) NOT NULL,
  `year_level` tinyint(1) NOT NULL,
  `section` varchar(20) NOT NULL,
  `academic_year` varchar(20) DEFAULT '2025-2026',
  `email` varchar(100) DEFAULT NULL,
  `student_photo` varchar(255) DEFAULT NULL,
  `points_balance` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive','graduated') NOT NULL DEFAULT 'active',
  `enrollment_status` enum('active','graduated','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_fines`
--

CREATE TABLE `student_fines` (
  `student_fine_id` int(10) UNSIGNED NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `fine_id` int(10) UNSIGNED NOT NULL,
  `required_points` int(11) DEFAULT 0,
  `assigned_date` date NOT NULL,
  `status` enum('unpaid','paid','voided') NOT NULL DEFAULT 'unpaid',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_fine_logs`
--

CREATE TABLE `student_fine_logs` (
  `log_id` int(11) UNSIGNED NOT NULL,
  `student_fine_id` int(11) UNSIGNED DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL,
  `action` enum('created','edited','voided') NOT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_username` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_uuid` char(36) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `student_id` varchar(20) NOT NULL,
  `bottle_count` int(11) NOT NULL DEFAULT 0,
  `points_earned` int(11) NOT NULL DEFAULT 0,
  `has_invalid_items` tinyint(1) NOT NULL DEFAULT 0,
  `invalid_item_count` int(11) NOT NULL DEFAULT 0,
  `sync_status` enum('pending','uploading','synced','failed') NOT NULL DEFAULT 'pending',
  `session_started_at` datetime NOT NULL,
  `session_finished_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_sessions`
--

CREATE TABLE `transaction_sessions` (
  `session_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `status` enum('ACTIVE','FINISHED','CANCELLED') DEFAULT 'ACTIVE',
  `bottle_count` int(11) DEFAULT 0,
  `points` int(11) DEFAULT 0,
  `has_invalid_items` tinyint(1) NOT NULL DEFAULT 0,
  `invalid_item_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`ay_id`),
  ADD UNIQUE KEY `ay_semester` (`ay_code`,`semester`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `action` (`action`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `bottle_images`
--
ALTER TABLE `bottle_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `idx_session_id` (`session_id`);

--
-- Indexes for table `captured_images`
--
ALTER TABLE `captured_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `idx_captured_images_session_id` (`session_id`),
  ADD KEY `idx_captured_images_transaction_uuid` (`transaction_uuid`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`fine_id`);

--
-- Indexes for table `machine_status`
--
ALTER TABLE `machine_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promotion_snapshots`
--
ALTER TABLE `promotion_snapshots`
  ADD PRIMARY KEY (`snapshot_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `redemptions`
--
ALTER TABLE `redemptions`
  ADD PRIMARY KEY (`redemption_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fine_id` (`fine_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `student_fines`
--
ALTER TABLE `student_fines`
  ADD PRIMARY KEY (`student_fine_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fine_id` (`fine_id`);

--
-- Indexes for table `student_fine_logs`
--
ALTER TABLE `student_fine_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `student_fine_id` (`student_fine_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_uuid`),
  ADD UNIQUE KEY `uq_transactions_session_id` (`session_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `transaction_sessions`
--
ALTER TABLE `transaction_sessions`
  ADD PRIMARY KEY (`session_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `ay_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `log_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bottle_images`
--
ALTER TABLE `bottle_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `captured_images`
--
ALTER TABLE `captured_images`
  MODIFY `image_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `fine_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `machine_status`
--
ALTER TABLE `machine_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotion_snapshots`
--
ALTER TABLE `promotion_snapshots`
  MODIFY `snapshot_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `redemptions`
--
ALTER TABLE `redemptions`
  MODIFY `redemption_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_fines`
--
ALTER TABLE `student_fines`
  MODIFY `student_fine_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_fine_logs`
--
ALTER TABLE `student_fine_logs`
  MODIFY `log_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_sessions`
--
ALTER TABLE `transaction_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bottle_images`
--
ALTER TABLE `bottle_images`
  ADD CONSTRAINT `fk_bottle_images_session` FOREIGN KEY (`session_id`) REFERENCES `transaction_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `captured_images`
--
ALTER TABLE `captured_images`
  ADD CONSTRAINT `captured_images_transaction_uuid_foreign` FOREIGN KEY (`transaction_uuid`) REFERENCES `transactions` (`transaction_uuid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `redemptions`
--
ALTER TABLE `redemptions`
  ADD CONSTRAINT `redemptions_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `redemptions_fine_id_foreign` FOREIGN KEY (`fine_id`) REFERENCES `fines` (`fine_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `redemptions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_fines`
--
ALTER TABLE `student_fines`
  ADD CONSTRAINT `student_fines_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `student_fines_ibfk_2` FOREIGN KEY (`fine_id`) REFERENCES `fines` (`fine_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
