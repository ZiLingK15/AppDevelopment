-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 01:56 AM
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
-- Database: `mykfk`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `author_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('Draft','Published') DEFAULT 'Draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `action`, `details`, `created_at`) VALUES
(5, 3, 'register', 'UTM_ID=A23CS0231', '2025-11-15 09:04:16'),
(6, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-15 09:04:32'),
(7, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-16 03:35:40'),
(8, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-16 03:36:49'),
(9, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-16 03:37:07'),
(10, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-16 03:50:17'),
(11, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-16 03:50:25'),
(12, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-16 03:51:18'),
(13, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-16 03:51:24'),
(14, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-16 03:51:45'),
(15, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-16 03:51:52'),
(16, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-16 03:52:12'),
(17, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-16 03:52:30'),
(18, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-17 00:02:26'),
(19, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-21 10:21:22'),
(20, 3, 'profile.update', 'Updated profile information', '2025-11-21 10:21:38'),
(21, 3, 'profile.update', 'Updated profile information', '2025-11-21 10:21:56'),
(22, 3, 'borrow.request', 'eq#1', '2025-11-21 10:25:11'),
(23, 3, 'profile.update', 'Updated profile information', '2025-11-21 10:29:16'),
(24, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-21 10:30:03'),
(25, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-21 10:30:09'),
(26, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-21 10:35:44'),
(27, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-21 10:36:29'),
(28, 3, 'equipment.update', 'eq#1', '2025-11-21 10:45:18'),
(29, 3, 'borrow.reject', 'req#1', '2025-11-21 10:48:31'),
(30, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-22 00:38:56'),
(31, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-22 00:39:08'),
(32, 3, 'equipment.create', 'DJI', '2025-11-22 00:39:50'),
(33, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-22 00:40:53'),
(34, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-22 00:40:58'),
(35, 3, 'logout', 'UTM_ID=A23CS0231', '2025-11-22 00:42:11'),
(36, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-22 00:42:28'),
(37, 3, 'equipment.update', 'eq#7', '2025-11-22 00:42:49'),
(38, 3, 'equipment.delete', 'DJI', '2025-11-22 00:42:59'),
(39, 3, 'equipment.update', 'eq#5', '2025-11-22 00:53:23'),
(40, 3, 'failed member login (admin tried member log)', 'UTM_ID=A23CS0231', '2025-11-24 17:57:00'),
(41, 3, 'login (admin)', 'UTM_ID=A23CS0231', '2025-11-24 17:57:08'),
(42, 3, 'equipment.create', 'DJI', '2025-11-24 17:57:31'),
(43, 3, 'equipment.delete', 'DJI', '2025-11-24 17:57:49'),
(44, 3, 'failed member login (admin tried member log)', 'UTM_ID=A23CS0231', '2025-11-25 08:46:09'),
(45, 3, 'login (member)', 'UTM_ID=A23CS0231', '2025-11-25 08:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected','Returned') DEFAULT 'Pending',
  `approved_by` int(11) DEFAULT NULL,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` datetime DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `borrow_time_slot` varchar(20) DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `return_time_slot` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `equipment_id`, `requester_id`, `status`, `approved_by`, `requested_at`, `approved_at`, `returned_at`, `notes`, `borrow_date`, `borrow_time_slot`, `return_date`, `return_time_slot`) VALUES
(1, 1, 3, 'Rejected', 3, '2025-11-21 10:25:11', '2025-11-21 18:48:31', NULL, 'test', '2025-11-21', '15:00-17:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `email` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `email`, `message`, `created_at`) VALUES
(1, 'khooling@graduate.utm.my', 'test', '2025-11-21 10:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `email_verifications`
--

CREATE TABLE `email_verifications` (
  `id` int(11) NOT NULL,
  `email` varchar(160) NOT NULL,
  `verification_code` varchar(4) NOT NULL,
  `expires_at` datetime NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_verifications`
--

INSERT INTO `email_verifications` (`id`, `email`, `verification_code`, `expires_at`, `verified_at`, `created_at`) VALUES
(12, 'khooling@graduate.utm.my', '4713', '2025-11-15 17:14:56', '2025-11-15 17:04:16', '2025-11-15 08:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `type` varchar(80) NOT NULL,
  `qty` int(11) DEFAULT 1,
  `condition_label` enum('Excellent','Good','Fair','Poor') DEFAULT 'Good',
  `status` enum('Available','Borrowed','Maintenance') DEFAULT 'Available',
  `description` text DEFAULT NULL,
  `remark` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `type`, `qty`, `condition_label`, `status`, `description`, `remark`) VALUES
(1, 'Canon EOS R5', 'Camera', 4, 'Excellent', 'Available', 'Professional mirrorless camera with 45MP sensor', 'Ready for immediate use'),
(2, 'Sony A7 IV', 'Camera', 2, 'Good', 'Available', 'Full-frame mirrorless camera with 33MP sensor', 'All units currently borrowed'),
(3, 'Canon RF 24-70mm f/2.8', 'Lens', 4, 'Excellent', 'Available', 'Professional zoom lens for Canon RF mount', 'High quality lens'),
(4, 'Godox SL-60W', 'Lighting', 5, 'Good', 'Available', 'LED video light with 60W output', 'Good condition'),
(5, 'Manfrotto 055 Tripod', 'Accessories', 6, 'Fair', 'Borrowed', 'Professional tripod with adjustable height', 'Some wear but functional'),
(6, 'DJ Ronin-S', 'Stabilizer', 1, 'Excellent', 'Maintenance', '3-axis gimbal stabilizer for cameras', 'Currently under maintenance');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `venue` varchar(200) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`) VALUES
(1, 3, '4813e10c9942e39a182e63a3702a276f', '2025-11-22 09:05:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `utm_id` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `profile_img` varchar(255) DEFAULT NULL,
  `role` enum('member','admin') DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `utm_id`, `password_hash`, `name`, `email`, `phone`, `profile_img`, `role`, `created_at`, `email_verified`) VALUES
(3, 'A23CS0231', '$2y$10$lOKYBfMEvJ9wW4VFy5c4v.6C2rUTy2zDKGh/qpiMNCcNYOmJi8xhe', 'KHOO ZI LING', 'khooling@graduate.utm.my', '01110923558', '/uploads/profiles/profile_3_1763720956.png', 'member', '2025-11-15 09:04:16', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipment_id` (`equipment_id`),
  ADD KEY `requester_id` (`requester_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_verifications`
--
ALTER TABLE `email_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email_code` (`email`,`verification_code`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_reg` (`event_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `utm_id` (`utm_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_verifications`
--
ALTER TABLE `email_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_2` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
