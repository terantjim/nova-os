-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: novakrabi.com.mysql.service.one.com:3306
-- Generation Time: Dec 27, 2025 at 03:15 AM
-- Server version: 10.6.23-MariaDB-ubu2204
-- PHP Version: 8.1.2-1ubuntu2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `novakrabi_com_nova`
--
CREATE DATABASE IF NOT EXISTS `novakrabi_com_nova` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `novakrabi_com_nova`;

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

CREATE TABLE `security_logs` (
  `id` int(11) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_logs`
--

INSERT INTO `security_logs` (`id`, `event_type`, `email`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 00:57:37'),
(2, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 00:57:53'),
(3, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:12:11'),
(4, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:12:24'),
(5, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:16:13'),
(6, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:17:20'),
(7, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:31:43'),
(8, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:33:11'),
(9, 'oauth_invalid_state', NULL, '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:34:30'),
(10, 'login_success', 'admin@novakrabi.com', '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:35:26'),
(11, 'login_success', 'admin@novakrabi.com', '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 01:35:50'),
(12, 'login_success', 'admin@novakrabi.com', '171.6.234.188', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-09 10:56:37'),
(13, 'login_success', 'admin@novakrabi.com', '171.6.232.131', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-10 07:31:42'),
(14, 'login_success', 'admin@novakrabi.com', '171.6.232.156', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-17 07:59:15'),
(15, 'login_success', 'admin@novakrabi.com', '171.6.232.156', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-22 14:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `oauth_provider` enum('facebook','google') NOT NULL COMMENT 'ระบุว่าล็อกอินผ่านอะไร',
  `oauth_uid` varchar(255) NOT NULL COMMENT 'ID จาก FB หรือ Google',
  `full_name` varchar(255) NOT NULL COMMENT 'ชื่อ-นามสกุล',
  `email` varchar(255) NOT NULL COMMENT 'อีเมล',
  `password_hash` varchar(255) DEFAULT NULL,
  `picture` text DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user' COMMENT 'บทบาท: ผู้ใช้ทั่วไป หรือ แอดมิน',
  `status` enum('pending','approved','banned') DEFAULT 'pending' COMMENT 'สถานะ: รออนุมัติ, ผ่าน, ระงับ',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'วันที่สมัคร',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'วันที่แก้ไขล่าสุด'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `oauth_provider`, `oauth_uid`, `full_name`, `email`, `password_hash`, `picture`, `role`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'google', '108048181057562986695', 'Srawut Srikotcha', 'admin@novakrabi.com', NULL, 'https://lh3.googleusercontent.com/a-/ALV-UjXGoQXZhf7p_kOkBsdm0cUggveA5vwSaolmOdRI5HR9GL64IQPNL7IW_IcJN-eVrkKO3FCMrFT0YuPliG4l8yDGr-0OWL6ZV5AijWpOhNAuxhELhRS1fgf2PLhIZXvn-heJBBVrFsYC1YZWZbosE9ssxKWH1GBS67oPj53u7fFraHJt6VyS8unb_bNyCFUL_TtKxDZ6p40z0efyYxSojpOBFVdQhdXlKrA_lfaJI6zRzBio87PqkSNE6I9zAQxV9hN1c4Qnww6BVevK4M0Nok741ARrZdPAVsQ2jPWwkDjBSV3RjOcmaRhdEcUbiGruK_hGRa0jNsW5439vK5b8Gj5-NTa3PPZgedazNOttW4oL3J7V0fQ3CV4yenH_Db1Z24aHR0colbtqRRXsbwLSglMeybxiiVCeQZg3xFHR9M9S0ZioIOIjmw6F2EhTOwSpyNiyFxUIaeWodcAPzFjAXMkypQtaQ3fvMzY5fHTtpHi1Mzz0T0vNRVmH-_wQC1lU9AaB_hKyW_EcdNGrdVVg6Zryc_HzKr5r5VgyOJ1HtSS-1oThvGzzpGw5e4rlK9gseHbVfYHiY1i4Mp0ayYLd026yD26kV9arQL6bH8UqwwM655nKyaoJGzq7X-zCtko1mGeEKg_5pMSZJYKf66ADzigPIC94hmovOSP8YEyWsffejIB4ttj4mY1Kp2GznUZ82xb5S3lj4Pkf3YDhcOrcdla5dqnpy1SZ14RSy4UEqsKzv1kJxUttdZn-DDLnawZPySU2RZ95RFOtVbQTvUIHeoSVnX4fdS3ONnJ9ZjlDw1j0khaexDIdttAhVQqfC-qVb-c60EVVHwPxANGOSEHXPWRNs7HU4EJHsNoQPvh900sGhwq3pMNt7clO6jqXw7KNnFpWZhVqYI9Gqq2c_NRSaUZqwMjSqxFQQ3e9cUCvepibtsoZ8-rhma-vioIF-yyfMAn99NL0MRfoiSSZpkiBOA0OYRsqha4rss8i9goSSJPveMk5mmxSA437eatlES2WIm0I6BAF93TUSD2IiMhGme0fGJvpUYdC6SDB9OXBCIH72MUPZrLrvlotyA=s96-c', 'admin', 'approved', NULL, '2025-11-30 16:50:27', '2025-12-22 14:42:45'),
(2, 'google', '102889865882866224065', 'nova krabi', 'nova@novakrabi.com', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKLvMf7wSozffx7VT5xtLTvPhlMDe61lPwu2kccqwPV0z5jTA=s96-c', 'user', 'approved', NULL, '2025-12-01 04:04:53', '2025-12-01 04:06:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_type` (`event_type`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
