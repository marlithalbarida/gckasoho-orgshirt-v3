-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2026 at 04:51 AM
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
-- Database: `orgshirt_v3_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_22_133614_create_shirt_campaigns_table', 1),
(5, '2026_10_22_133625_create_orders_table', 1),
(6, '2026_10_22_133636_create_payments_table', 1),
(7, '2026_10_22_140916_add_payment_method_to_payments_table', 1),
(8, '2026_10_23_074331_add_shirt_design_to_orders_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `shirt_campaign_id` bigint(20) UNSIGNED NOT NULL,
  `shirt_design` varchar(255) DEFAULT NULL,
  `size` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `paid_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(8,2) NOT NULL,
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `student_name` varchar(255) DEFAULT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `shirt_campaign_id`, `shirt_design`, `size`, `quantity`, `total_amount`, `paid_amount`, `balance`, `order_status`, `created_at`, `updated_at`, `student_name`, `payment_status`) VALUES
(5, 1, 1, 'Red Phoenix', 'XL', 1, 350.00, 350.00, 0.00, 'ready_for_pickup', '2026-12-26 08:40:40', '2026-12-26 08:43:23', 'lably', 'fully_paid'),
(6, 2, 1, 'Red Phoenix', 'M', 1, 350.00, 700.00, 0.00, 'ready_for_pickup', '2026-12-26 09:01:46', '2026-12-26 17:51:45', 'Marlith Albarida', 'fully_paid'),
(7, 3, 2, 'Blue Jaguars', 'L', 1, 350.00, 350.00, 0.00, 'ready_for_pickup', '2026-12-26 16:17:57', '2026-12-26 17:10:58', 'Merly', 'fully_paid'),
(8, 3, 1, 'Red Phoenix', 'M', 1, 350.00, 0.00, 350.00, 'confirmed', '2026-12-26 17:01:27', '2026-12-26 17:11:18', 'Merly', 'unpaid'),
(9, 2, 2, 'Blue Jaguars', 'S', 1, 350.00, 350.00, 0.00, 'confirmed', '2026-12-26 19:00:38', '2026-12-26 19:02:44', 'Marlith Albarida', 'fully_paid');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('albaridamarlith@gmail.com', '$2y$12$hw5EJeV8qrpotcrv7H6SDeqOw/ranpaM6C5ZAXAKPIUrk72Tn9rl6', '2026-12-26 18:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'gcash',
  `proof_image` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending_review',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rejection_remark` text DEFAULT NULL,
  `reference_no` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount_paid`, `payment_method`, `proof_image`, `status`, `created_at`, `updated_at`, `rejection_remark`, `reference_no`) VALUES
(1, 5, 350.00, 'Cash', 'none', 'approved', '2026-12-26 08:40:40', '2026-12-26 08:40:53', NULL, NULL),
(2, 6, 350.00, 'Cash', 'none', 'approved', '2026-12-26 09:01:47', '2026-12-26 09:03:29', NULL, NULL),
(3, 6, 350.00, 'Cash', 'cash_payment.png', 'approved', '2026-12-26 09:03:24', '2026-12-26 09:03:24', NULL, NULL),
(4, 7, 350.00, 'GCash', 'receipts/kxgKHhEZZ1kbfTDMjtWLotO4MnwVWiBV1Cm9HNyR.jpg', 'approved', '2026-12-26 16:17:58', '2026-12-26 16:46:51', NULL, '09921596942'),
(5, 8, 350.00, 'GCash', 'receipts/IRrq1TqbH0HAyJUliQfyzf43mq5DYwQLQrkkeHDJ.jpg', 'rejected', '2026-12-26 17:01:27', '2026-12-26 17:02:54', 'need reference', '5000163496089'),
(6, 9, 350.00, 'GCash', 'receipts/tz3S0avHyprcofHDV9e6z4WVkOtShNkHUuCbkOH7.jpg', 'approved', '2026-12-26 19:00:39', '2026-12-26 19:02:44', NULL, '5000163496089');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('TJEpYHM7SZ44GaCYOMvqN5RNcxNNsrzQCFSfsYRE', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiI2cnhjaWlGY2lWQ2o0eGEzakgxWW9WMktOOVBuSW1wM2FnSzFaNUpwIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9leHBvcnQtY3N2Iiwicm91dGUiOiJhZG1pbi5leHBvcnRDc3YifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjQsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTZjYWFmYzIzOTk4ZmJkNWY3N2NmNGEzODM1ZWUxNmJhMzM3MWY3NTY5MGE5ZWU1NmE3ZGRkZGVhYjU4YTFhOCJ9', 1798341106);

-- --------------------------------------------------------

--
-- Table structure for table `shirt_campaigns`
--

CREATE TABLE `shirt_campaigns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `available_sizes` varchar(255) NOT NULL DEFAULT 'XS,S,M,L,XL,2XL',
  `departments` text DEFAULT NULL,
  `deadline` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shirt_campaigns`
--

INSERT INTO `shirt_campaigns` (`id`, `title`, `price`, `image_path`, `created_at`, `updated_at`, `is_active`, `available_sizes`, `departments`, `deadline`) VALUES
(1, 'Red Phoenix', 350.00, NULL, NULL, NULL, 1, 'XS,S,M,L,XL,2XL', 'BSIT,BSCS,BSED,BSBA', NULL),
(2, 'Blue Jaguars', 350.00, 'images/design2.jpg', '2026-12-26 23:50:52', '2026-12-26 23:50:52', 1, 'XS,S,M,L,XL,2XL,3XL', 'BSIT,BSCS,BSED,BSBA', NULL),
(3, 'Purple CSSP', 350.00, 'images/design3.jpg', '2026-12-26 23:50:52', '2026-12-26 23:50:52', 1, 'XS,S,M,L,XL,2XL,3XL', 'BSIT,BSCS,BSED,BSBA', NULL),
(4, 'Black Dragons', 350.00, 'images/design4.jpg', '2026-12-26 23:50:52', '2026-12-26 23:50:52', 1, 'XS,S,M,L,XL,2XL,3XL', 'BSIT,BSCS,BSED,BSBA', NULL),
(5, 'Blue Jaguars', 350.00, 'images/design1.jpg', '2026-12-26 18:50:03', '2026-12-26 18:50:03', 1, 'S', 'BSIT', '2026-12-20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `department` varchar(255) DEFAULT NULL,
  `year_level` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `preferred_campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `preferred_design` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `failed_login_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `department`, `year_level`, `section`, `remember_token`, `created_at`, `updated_at`, `preferred_campaign_id`, `preferred_design`, `is_active`, `failed_login_attempts`, `locked_until`) VALUES
(1, 'Default Student', 'student1', 'student1@orgshirt.local', NULL, '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Student', NULL, NULL, NULL, NULL, NULL, '2026-12-26 15:22:19', NULL, NULL, 1, 0, NULL),
(2, 'Marlith Albarida', NULL, 'albaridamarlith@gmail.com', NULL, '$2y$12$f6KpmbY3N5WWdtZ6UyRSD..309VdCnDNUKM7gX/GRato/H.3g/906', 'Student', 'BSIT', '3rd Year', '3C', 'AUlMUtbgkm6nPYVHJ86zhGOEAE5sebPQ4hDLq68KbVD3ixs4fO3qN6FaZEMG', '2026-12-26 09:01:12', '2026-12-26 18:35:57', NULL, NULL, 1, 0, NULL),
(3, 'Merly', NULL, 'albaridamerly@gmail.com', NULL, '$2y$12$9bvYHWVWWqnOxkgCnI0fHu0ccgZCXG7JJpxwCJswDNiD.hCTc1OFq', 'Student', 'BSEE', '3rd Year', '3C', NULL, '2026-12-26 16:17:07', '2026-12-26 17:53:13', NULL, NULL, 0, 0, NULL),
(4, 'OrgShirt Admin', 'admin', 'admin@orgshirt.local', NULL, '$2y$12$Sc.HiUZUGGOfhA2BmJq1u.nBvn1uDgz3RH.BcAcVtQIS9jeGWYveS', 'Administrator', 'ADMIN', NULL, NULL, NULL, '2026-12-27 00:23:28', '2026-12-26 17:02:22', NULL, NULL, 1, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_shirt_campaign_id_foreign` (`shirt_campaign_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shirt_campaigns`
--
ALTER TABLE `shirt_campaigns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shirt_campaigns`
--
ALTER TABLE `shirt_campaigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_shirt_campaign_id_foreign` FOREIGN KEY (`shirt_campaign_id`) REFERENCES `shirt_campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
