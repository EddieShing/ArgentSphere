-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2026 at 09:46 AM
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
-- Database: `silverworks_login`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_recovery_requests`
--

CREATE TABLE `account_recovery_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `request_type` varchar(30) NOT NULL,
  `request_email` varchar(190) NOT NULL DEFAULT '',
  `reason` varchar(500) NOT NULL DEFAULT '',
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `requested_ip` varchar(45) NOT NULL DEFAULT '',
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_remarks` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `account_security_events`
--

CREATE TABLE `account_security_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `target_user_id` int(11) DEFAULT NULL,
  `actor_user_id` int(11) DEFAULT NULL,
  `event_type` varchar(60) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account_security_events`
--

INSERT INTO `account_security_events` (`id`, `target_user_id`, `actor_user_id`, `event_type`, `details`, `ip_address`, `created_at`) VALUES
(1, 11, 1, 'account_deactivated', 'DAWDAWDAWD', '::1', '2026-07-27 07:45:21'),
(2, 11, 1, 'account_restored', 'AWDAWD', '::1', '2026-07-27 07:45:29'),
(3, 11, 1, 'account_restored', 'AWDAWD', '::1', '2026-07-27 07:48:47'),
(4, 9, 1, 'access_level_changed', 'full to limited. Reason: AWDWAD', '::1', '2026-07-27 09:15:18'),
(5, 9, 1, 'access_level_changed', 'limited to limited. Reason: AWDWAD', '::1', '2026-07-27 09:35:32'),
(6, 9, 9, 'email_changed', 'Notification email changed from [not set] to admin.silverworks@gmail.com.', '::1', '2026-07-27 09:37:04'),
(7, 8, 1, 'access_level_changed', 'limited to full. Reason: for archive request', '::1', '2026-07-28 00:34:25'),
(8, 8, 8, 'password_changed', 'The account owner changed the password through Edit Profile.', '::1', '2026-07-28 00:46:12'),
(9, 19, 1, 'account_created', 'Department account created for MIS with Limited Access.', '::1', '2026-07-28 03:02:20'),
(10, 19, 19, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-28 03:05:17'),
(11, 20, 1, 'account_created', 'Department account created for Accounting with Limited Access.', '::1', '2026-07-28 09:24:51'),
(12, 20, 1, 'account_deactivated', 'rfeefes', '::1', '2026-07-28 09:27:08'),
(13, 20, 1, 'account_deactivated', 'rfeefes', '::1', '2026-07-28 09:27:08'),
(14, 20, 1, 'account_deactivated', 'rfeefes', '::1', '2026-07-28 09:27:08'),
(15, 20, 1, 'account_restored', 'rgtrdfg', '::1', '2026-07-28 09:27:28'),
(16, 21, 1, 'account_created', 'Department account created for Stock Control / Stock Management with Limited Access.', '::1', '2026-07-28 09:29:35'),
(17, 21, 21, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-28 09:29:58'),
(18, 20, 1, 'account_deactivated', 'awdwadwa', '::1', '2026-07-29 01:21:33'),
(19, 20, 1, 'account_restored', 'awdwadwd', '::1', '2026-07-29 01:21:51'),
(20, 22, 1, 'account_created', 'Branch account created for Ango with Limited Access.', '::1', '2026-07-29 02:13:53'),
(21, 23, 1, 'account_created', 'Branch account created for Man with Limited Access.', '::1', '2026-07-29 02:14:37'),
(22, 23, 23, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-29 02:15:23'),
(23, 21, 1, 'hard_reset', 'awdadwad', '::1', '2026-07-29 02:53:00'),
(24, 21, 21, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-29 02:53:27'),
(25, 12, 12, 'email_changed', 'Notification email changed from [not set] to gale.silverworks@gmail.com.', '::1', '2026-07-29 02:59:05'),
(26, 12, 12, 'password_changed', 'The account owner changed the password through Edit Profile.', '::1', '2026-07-29 02:59:07'),
(27, 24, 1, 'account_created', 'Branch account created for Kina with Limited Access.', '::1', '2026-07-29 05:11:19'),
(28, 25, 1, 'account_created', 'Department account created for BT (Branch Transfer) with Limited Access.', '::1', '2026-07-29 06:55:40'),
(29, 25, 25, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-29 06:57:58'),
(30, 22, 22, 'forced_password_completed', 'The account completed the required password change after an MIS reset or temporary password.', '::1', '2026-07-30 03:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL DEFAULT '',
  `role` varchar(20) NOT NULL DEFAULT '',
  `branch` varchar(100) NOT NULL DEFAULT '',
  `department` varchar(100) NOT NULL DEFAULT '',
  `action` varchar(100) NOT NULL,
  `target` varchar(255) NOT NULL DEFAULT '',
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '',
  `user_agent` varchar(500) NOT NULL DEFAULT '',
  `request_method` varchar(12) NOT NULL DEFAULT '',
  `request_uri` varchar(500) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(2, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 03:41:30'),
(3, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'billing', 'Department account created for: Billing & Collection', '::1', '', '', '', '2026-07-24 03:46:25'),
(4, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 03:46:32'),
(5, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 03:46:38'),
(6, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 03:47:09'),
(9, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 03:51:27'),
(10, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 03:52:04'),
(11, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 04:05:56'),
(12, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 04:59:33'),
(13, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 04:59:40'),
(14, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 04:59:43'),
(15, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 04:59:56'),
(16, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 05:01:16'),
(17, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:01:21'),
(18, 1, 'MIS', 'admin', 'Head Office', '', 'delete_account', 'noma', 'Account deleted + activity logs purged', '::1', '', '', '', '2026-07-24 05:01:28'),
(19, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000006', 'Direction: ho_to_branch | From: Head Office | To: Gale | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 05:02:38'),
(20, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:02:45'),
(23, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:03:46'),
(24, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:16:09'),
(27, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:17:04'),
(28, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'noma', 'Branch account created for branch: Noma', '::1', '', '', '', '2026-07-24 05:17:43'),
(29, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:17:48'),
(30, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:17:52'),
(31, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 05:18:22'),
(32, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:18:30'),
(33, 1, 'MIS', 'admin', 'Head Office', '', 'delete_account', 'gale', 'Account deleted + activity logs purged', '::1', '', '', '', '2026-07-24 05:20:32'),
(34, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'admin', 'Department account created for: Admin', '::1', '', '', '', '2026-07-24 05:20:49'),
(35, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'audit', 'Department account created for: Audit', '::1', '', '', '', '2026-07-24 05:21:11'),
(36, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'accounting', 'Department account created for: Accounting', '::1', '', '', '', '2026-07-24 05:21:32'),
(37, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'gale', 'Branch account created for branch: Gale', '::1', '', '', '', '2026-07-24 05:21:50'),
(38, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:24:11'),
(39, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:24:22'),
(40, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000007', 'Direction: branch_to_ho | From: Gale | To: Head Office', '::1', '', '', '', '2026-07-24 05:24:55'),
(41, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000008', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Audit', '::1', '', '', '', '2026-07-24 05:25:10'),
(42, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000009', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Admin', '::1', '', '', '', '2026-07-24 05:25:21'),
(43, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 05:25:23'),
(44, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:25:27'),
(45, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 05:26:17'),
(46, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:26:23'),
(47, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 05:26:47'),
(48, 10, 'audit', 'department', 'Head Office', 'Audit', 'login', 'audit', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:26:51'),
(49, 10, 'audit', 'department', 'Head Office', 'Audit', 'logout', 'audit', 'Logged out', '::1', '', '', '', '2026-07-24 05:27:05'),
(50, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:27:11'),
(51, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 05:27:55'),
(52, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:28:04'),
(53, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000009', 'Status changed: pending → in_transit', '::1', '', '', '', '2026-07-24 05:30:58'),
(54, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:47:18'),
(55, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:47:25'),
(56, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 05:47:42'),
(57, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:47:47'),
(58, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 05:47:59'),
(59, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:48:04'),
(60, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 05:49:39'),
(61, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:49:42'),
(62, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 05:51:17'),
(63, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:51:23'),
(64, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000010', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 05:51:33'),
(65, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000011', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Admin', '::1', '', '', '', '2026-07-24 05:51:44'),
(66, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000012', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Audit', '::1', '', '', '', '2026-07-24 05:51:52'),
(67, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 05:51:53'),
(68, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:51:59'),
(69, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000010', 'Status changed: pending → received | Received timestamp recorded by server', '::1', '', '', '', '2026-07-24 05:52:06'),
(70, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 05:52:32'),
(71, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:52:38'),
(72, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000013', 'Direction: branch_to_ho | From: Noma | To: Head Office | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 05:52:44'),
(73, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000014', 'Direction: branch_to_ho | From: Noma | To: Head Office | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 05:52:52'),
(74, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000015', 'Direction: branch_to_ho | From: Noma | To: Head Office | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 05:53:00'),
(75, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 05:53:04'),
(76, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:53:13'),
(77, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000015', 'Status changed: pending → received | Received timestamp recorded by server', '::1', '', '', '', '2026-07-24 05:53:26'),
(78, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 05:56:07'),
(79, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:56:26'),
(80, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000011', 'Status changed: pending → in_transit | In Transit timestamp recorded by server', '::1', '', '', '', '2026-07-24 05:56:30'),
(81, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000011', 'Status changed: in_transit → received | Received timestamp recorded by server', '::1', '', '', '', '2026-07-24 05:56:42'),
(82, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 05:56:47'),
(83, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:56:52'),
(84, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000016', 'Direction: branch_to_ho | From: Noma | To: Head Office | Dept: Admin', '::1', '', '', '', '2026-07-24 05:56:59'),
(85, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 05:57:01'),
(86, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:57:06'),
(87, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 05:58:14'),
(88, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 05:58:18'),
(89, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000017', 'Direction: branch_to_ho | From: Gale | To: Head Office | Dept: Billing & Collection', '::1', '', '', '', '2026-07-24 06:00:22'),
(90, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 06:00:45'),
(91, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 06:00:58'),
(92, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000017', 'Status changed: pending → in_transit | In Transit timestamp recorded by server', '::1', '', '', '', '2026-07-24 06:01:15'),
(93, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000017', 'Status changed: in_transit → received | Received timestamp recorded by server', '::1', '', '', '', '2026-07-24 06:02:03'),
(94, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000014', 'Status changed: pending → in_transit | In Transit timestamp recorded by server', '::1', '', '', '', '2026-07-24 06:02:30'),
(95, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 06:02:59'),
(96, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 06:03:03'),
(97, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 06:09:32'),
(98, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 06:09:38'),
(99, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000016', 'Status changed: pending → in_transit | In Transit timestamp recorded by server', '::1', '', '', '', '2026-07-24 06:13:52'),
(100, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 06:53:12'),
(101, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 06:53:20'),
(102, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'mega', 'Branch account created for branch: Mega', '::1', '', '', '', '2026-07-24 07:02:56'),
(103, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'man2', 'Branch account created for branch: Man2', '::1', '', '', '', '2026-07-24 07:03:52'),
(104, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 07:08:49'),
(105, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:08:55'),
(106, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:16:45'),
(107, 13, 'mega', 'staff', 'Mega', '', 'login', 'mega', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:16:52'),
(108, 13, 'mega', 'staff', 'Mega', '', 'create_ticket', 'TCKT-000018', 'Direction: branch_to_branch | From: Mega | To: Gale | Dept: Audit', '::1', '', '', '', '2026-07-24 07:17:43'),
(109, 13, 'mega', 'staff', 'Mega', '', 'logout', 'mega', 'Logged out', '::1', '', '', '', '2026-07-24 07:17:54'),
(110, 10, 'audit', 'department', 'Head Office', 'Audit', 'login', 'audit', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:18:00'),
(111, 10, 'audit', 'department', 'Head Office', 'Audit', 'logout', 'audit', 'Logged out', '::1', '', '', '', '2026-07-24 07:18:36'),
(112, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:26:01'),
(113, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000019', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Billing & Collection', '::1', '', '', '', '2026-07-24 07:27:00'),
(114, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000019', 'Status changed: pending -> in_transit | Recorded at: Jul 24, 2026 9:28 AM', '::1', '', '', '', '2026-07-24 07:28:06'),
(115, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 07:28:33'),
(116, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:28:39'),
(117, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000019', 'Admin received item | Physical receiver: admin carl | Target department: Billing & Collection | Recorded at: Jul 24, 2026 9:29 AM', '::1', '', '', '', '2026-07-24 07:29:36'),
(118, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000019', 'Admin forwarded item to Billing & Collection | Recorded at: Jul 24, 2026 9:30 AM', '::1', '', '', '', '2026-07-24 07:30:43'),
(119, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:32:11'),
(120, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:32:17'),
(121, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000019', 'Final department receipt | Department: Billing & Collection | Physical receiver: billing yvonne | Recorded at: Jul 24, 2026 9:33 AM', '::1', '', '', '', '2026-07-24 07:33:00'),
(122, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 07:33:45'),
(123, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:33:48'),
(124, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000020', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Audit', '::1', '', '', '', '2026-07-24 07:37:57'),
(125, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000020', 'Status changed: pending -> in_transit | Recorded at: Jul 24, 2026 9:38 AM', '::1', '', '', '', '2026-07-24 07:38:07'),
(126, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 07:38:30'),
(127, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:38:36'),
(128, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000020', 'Admin received item | Physical receiver: admin carl | Target department: Audit | Recorded at: Jul 24, 2026 9:41 AM', '::1', '', '', '', '2026-07-24 07:41:15'),
(129, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000020', 'Admin forwarded item to Audit | Recorded at: Jul 24, 2026 9:42 AM', '::1', '', '', '', '2026-07-24 07:42:19'),
(130, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:42:51'),
(131, 10, 'audit', 'department', 'Head Office', 'Audit', 'login', 'audit', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:42:56'),
(132, 10, 'audit', 'department', 'Head Office', 'Audit', 'status_change', 'TCKT-000020', 'Final department receipt | Department: Audit | Physical receiver: audit rosella | Recorded at: Jul 24, 2026 9:43 AM', '::1', '', '', '', '2026-07-24 07:43:56'),
(133, 10, 'audit', 'department', 'Head Office', 'Audit', 'logout', 'audit', 'Logged out', '::1', '', '', '', '2026-07-24 07:44:21'),
(134, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:44:26'),
(135, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', '', '', '', '2026-07-24 07:45:35'),
(136, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:46:07'),
(137, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000021', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Billing & Collection', '::1', '', '', '', '2026-07-24 07:46:56'),
(138, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000021', 'Status changed: pending -> in_transit | Recorded at: Jul 24, 2026 9:47 AM', '::1', '', '', '', '2026-07-24 07:47:35'),
(139, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 07:50:57'),
(140, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:51:03'),
(141, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:51:59'),
(142, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:52:06'),
(143, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000022', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Billing & Collection', '::1', '', '', '', '2026-07-24 07:52:29'),
(144, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000022', 'Status changed: pending -> in_transit | Recorded at: Jul 24, 2026 9:52 AM', '::1', '', '', '', '2026-07-24 07:52:46'),
(145, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 07:53:00'),
(146, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:53:07'),
(147, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000022', 'Admin received item | Physical receiver: admin carl | Target department: Billing & Collection | Recorded at: Jul 24, 2026 9:53 AM', '::1', '', '', '', '2026-07-24 07:53:48'),
(148, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:54:38'),
(149, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:54:44'),
(150, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 07:56:02'),
(151, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:56:07'),
(152, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 07:56:32'),
(153, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:56:35'),
(154, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000022', 'Admin forwarded item to Billing & Collection | Recorded at: Jul 24, 2026 9:57 AM', '::1', '', '', '', '2026-07-24 07:57:00'),
(155, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 07:57:07'),
(156, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:57:12'),
(157, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000022', 'Final department receipt | Department: Billing & Collection | Physical receiver: billing yvonne | Recorded at: Jul 24, 2026 9:57 AM', '::1', '', '', '', '2026-07-24 07:57:42'),
(158, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-24 07:58:43'),
(159, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 07:58:48'),
(160, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 08:34:03'),
(161, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:35:11'),
(162, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 08:36:55'),
(163, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:37:00'),
(164, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 08:45:03'),
(165, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:47:19'),
(166, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated user profile details', '::1', '', '', '', '2026-07-24 08:47:55'),
(167, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated user profile details', '::1', '', '', '', '2026-07-24 08:48:13'),
(168, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated user profile details', '::1', '', '', '', '2026-07-24 08:48:19'),
(169, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 08:48:55'),
(170, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:48:59'),
(171, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 08:51:30'),
(172, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:51:36'),
(173, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-24 08:51:57'),
(174, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:53:17'),
(175, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 08:56:52'),
(176, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:57:02'),
(177, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000023', 'Direction: branch_to_branch | From: Noma | To: Mega', '::1', '', '', '', '2026-07-24 08:57:56'),
(178, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000023', 'Status changed: pending -> in_transit | Recorded at: Jul 24, 2026 10:58 AM', '::1', '', '', '', '2026-07-24 08:58:09'),
(179, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-24 08:58:17'),
(180, 13, 'mega', 'staff', 'Mega', '', 'login', 'mega', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:58:23'),
(181, 13, 'mega', 'staff', 'Mega', '', 'logout', 'mega', 'Logged out', '::1', '', '', '', '2026-07-24 08:58:37'),
(182, 13, 'mega', 'staff', 'Mega', '', 'login', 'mega', 'Logged in successfully', '::1', '', '', '', '2026-07-24 08:58:41'),
(183, 13, 'mega', 'staff', 'Mega', '', 'logout', 'mega', 'Logged out', '::1', '', '', '', '2026-07-24 08:59:43'),
(184, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 09:01:31'),
(185, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 09:01:52'),
(186, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-24 09:01:56'),
(187, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-24 09:08:04'),
(188, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:13:18'),
(189, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 01:14:32'),
(190, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:14:36'),
(191, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 01:14:52'),
(192, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000024', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Billing & Collection', '::1', '', '', '', '2026-07-27 01:22:07'),
(193, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000024', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 3:22 AM', '::1', '', '', '', '2026-07-27 01:22:18'),
(194, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 01:25:40'),
(195, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:25:46'),
(196, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 01:27:49'),
(197, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:27:53'),
(198, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:31:42'),
(199, 1, 'MIS', 'admin', 'Head Office', '', 'delete_account', 'man2', 'Account deleted + activity logs purged', '::1', '', '', '', '2026-07-27 01:32:07'),
(200, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 01:33:36'),
(201, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:33:41'),
(202, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 01:56:15'),
(203, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:56:28'),
(204, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 01:56:39'),
(205, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 01:59:12'),
(206, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:02:37'),
(207, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:02:41'),
(208, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:05:14'),
(209, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:05:20'),
(210, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:05:37'),
(211, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:05:42'),
(212, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000025', 'Direction: branch_to_ho | From: Noma | To: Head Office | Dept: Billing & Collection | Delivery: PMMD | By: ace salva', '::1', '', '', '', '2026-07-27 02:06:37'),
(213, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:07:30'),
(214, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:07:33'),
(215, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000025', 'Status changed: pending → in_transit', '::1', '', '', '', '2026-07-27 02:07:44'),
(216, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:07:54'),
(217, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:11:10'),
(218, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000026', 'Direction: branch_to_branch | From: Noma | To: Gale', '::1', '', '', '', '2026-07-27 02:20:38'),
(219, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000026', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 4:20 AM', '::1', '', '', '', '2026-07-27 02:20:51'),
(220, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:22:32'),
(221, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:22:52'),
(222, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000027', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Treasury | Name: ace salva | Delivery method: SC / BS', '::1', '', '', '', '2026-07-27 02:23:56'),
(223, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000027', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 4:24 AM', '::1', '', '', '', '2026-07-27 02:24:41'),
(224, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:24:53'),
(225, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:24:57'),
(226, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000027', 'Admin received item | Physical receiver: awdawd | Target department: Treasury | Recorded at: Jul 27, 2026 4:25 AM', '::1', '', '', '', '2026-07-27 02:25:05'),
(227, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000025', 'Admin received item | Physical receiver: edawdwa | Target department: Billing & Collection | Recorded at: Jul 27, 2026 4:25 AM', '::1', '', '', '', '2026-07-27 02:25:48'),
(228, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:26:39'),
(229, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:26:42'),
(230, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:27:03'),
(231, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:27:07'),
(232, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:27:41'),
(233, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:27:47'),
(234, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-27 02:29:16'),
(235, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:29:20'),
(236, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000028', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Production | Name: awdwadawd | Delivery method: DRIVER-EDWIN', '::1', '', '', '', '2026-07-27 02:29:36'),
(237, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000028', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 4:30 AM', '::1', '', '', '', '2026-07-27 02:30:00'),
(238, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 02:30:07'),
(239, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:30:12'),
(240, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000028', 'Admin received item | Physical receiver: aaaaaaa | Target department: Production | Recorded at: Jul 27, 2026 4:30 AM', '::1', '', '', '', '2026-07-27 02:30:20'),
(241, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:35:59'),
(242, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:36:10'),
(243, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:37:33'),
(244, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:37:37'),
(245, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 02:38:41'),
(246, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:38:45'),
(247, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:38:59'),
(248, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:39:05'),
(249, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', '', '', '', '2026-07-27 02:42:30'),
(250, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:42:34'),
(251, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000027', 'Admin forwarded item to Treasury | Recorded at: Jul 27, 2026 4:43 AM', '::1', '', '', '', '2026-07-27 02:43:45'),
(252, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000028', 'Admin forwarded item to Production | Recorded at: Jul 27, 2026 4:44 AM', '::1', '', '', '', '2026-07-27 02:44:10'),
(253, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 02:44:15'),
(254, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:44:22'),
(255, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'Production', 'Department account created for: Production', '::1', '', '', '', '2026-07-27 02:44:43'),
(256, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'man2', 'Branch account created for branch: Man2', '::1', '', '', '', '2026-07-27 02:44:57'),
(257, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 02:45:02'),
(258, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:45:09'),
(259, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'treasury', 'Department account created for: Treasury', '::1', '', '', '', '2026-07-27 02:45:33'),
(260, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 02:45:36'),
(261, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'login', 'treasury', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:45:45'),
(262, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'logout', 'treasury', 'Logged out', '::1', '', '', '', '2026-07-27 02:46:09'),
(263, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:46:39'),
(264, 1, 'MIS', 'admin', 'Head Office', '', 'delete_account', 'Production', 'Account deleted + activity logs purged', '::1', '', '', '', '2026-07-27 02:46:50'),
(265, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'production', 'Department account created for: Production', '::1', '', '', '', '2026-07-27 02:47:10'),
(266, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 02:47:12'),
(267, 18, 'production', 'department', 'Head Office', 'Production', 'login', 'production', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:47:19'),
(268, 18, 'production', 'department', 'Head Office', 'Production', 'logout', 'production', 'Logged out', '::1', '', '', '', '2026-07-27 02:47:38'),
(269, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 02:48:21'),
(270, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000029', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Accounting | Name: awdwadwa | Delivery method: PMMD', '::1', '', '', '', '2026-07-27 02:49:52'),
(271, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 03:05:40'),
(272, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:15:30'),
(273, 8, 'noma', 'staff', 'Noma', '', 'archive_ticket', 'TCKT-000029', 'Pending ticket archived by branch. Reason: dadadawdwa', '::1', '', '', '', '2026-07-27 03:16:14'),
(274, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 03:28:12'),
(275, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:28:16'),
(276, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 03:28:30'),
(277, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:28:34'),
(278, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 03:29:36'),
(279, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:29:41'),
(280, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000030', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Stock Control / Stock Management | Name: swawd | Delivery method: DRIVER-EUGENE', '::1', '', '', '', '2026-07-27 03:30:11'),
(281, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000030', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 5:30 AM', '::1', '', '', '', '2026-07-27 03:30:41'),
(282, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000031', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Online | Name: AWDWADW | Delivery method: SC / BS', '::1', '', '', '', '2026-07-27 03:32:36'),
(283, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 03:34:41'),
(284, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:34:56'),
(285, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 03:35:19'),
(286, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 03:35:27'),
(287, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 04:01:35'),
(288, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:02:25'),
(289, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 04:03:16'),
(290, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:03:26'),
(291, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000032', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Audit | Name: awdwad | Delivery method: OFFICE STAFF', '::1', '', '', '', '2026-07-27 04:04:14'),
(292, 8, 'noma', 'staff', 'Noma', '', 'request_ticket_archive', 'TCKT-000032', 'Branch requested archive review. Reason: awdwadwad', '::1', '', '', '', '2026-07-27 04:04:45'),
(293, 8, 'noma', 'staff', 'Noma', '', 'cancel_archive_request', 'TCKT-000032', 'Branch cancelled the pending archive request.', '::1', '', '', '', '2026-07-27 04:05:20'),
(294, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 04:05:25'),
(295, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:05:29'),
(296, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 04:06:35'),
(297, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:06:38'),
(298, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 04:09:52'),
(299, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:09:59'),
(300, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 04:45:30'),
(301, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 04:45:35'),
(302, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000033', 'Direction: ho_to_branch | From: Head Office | To: Noma | Target department: Audit | Name: awdawd | Delivery method: DRIVER-EDWIN', '::1', '', '', '', '2026-07-27 05:07:17'),
(303, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 05:14:55'),
(304, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 05:15:23'),
(305, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 05:29:34'),
(306, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 05:30:35'),
(307, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 05:30:54'),
(308, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 05:31:05'),
(309, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 05:31:30'),
(310, 8, 'noma', 'staff', 'Noma', '', 'ticket_comment_added', 'TCKT-000031', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', '', '', '', '2026-07-27 05:32:05'),
(311, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 05:32:48'),
(312, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 05:32:51'),
(313, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 05:33:06'),
(314, 9, 'admin', 'department', 'Head Office', 'Admin', 'ticket_comment_added', 'TCKT-000031', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', '', '', '', '2026-07-27 05:33:39'),
(315, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 05:39:55'),
(316, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 05:39:59'),
(317, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000031', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 7:52 AM', '::1', '', '', '', '2026-07-27 05:52:40'),
(318, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 05:53:37'),
(319, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 05:53:53'),
(320, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 05:53:56'),
(321, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 05:54:04'),
(322, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 05:54:20'),
(323, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 05:54:25'),
(324, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 05:59:57'),
(325, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated user profile details', '::1', '', '', '', '2026-07-27 06:00:01'),
(326, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:02:56'),
(327, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:03:01'),
(328, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 06:04:06'),
(329, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:04:10'),
(330, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:06:28'),
(331, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:06:42'),
(332, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:04'),
(333, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:06'),
(334, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:08'),
(335, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:16'),
(336, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:28'),
(337, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:31'),
(338, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:34'),
(339, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:08:36'),
(340, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:09:04'),
(341, 8, 'noma', 'staff', 'Noma', '', 'channel_message_edited', 'Public Chat', 'Edited an internal channel message.', '::1', '', '', '', '2026-07-27 06:09:08');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(342, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 06:10:50'),
(343, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:11:00'),
(344, 8, 'noma', 'staff', 'Noma', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:11:14'),
(345, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:11:16'),
(346, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:11:21'),
(347, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:12:33'),
(348, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:12:37'),
(349, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:12:48'),
(350, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:12:54'),
(351, 1, 'MIS', 'admin', 'Head Office', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:13:06'),
(352, 1, 'MIS', 'admin', 'Head Office', '', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:13:08'),
(353, 1, 'MIS', 'admin', 'Head Office', '', 'channel_message_sent', 'Announcements', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:13:21'),
(354, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 06:13:24'),
(355, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:13:31'),
(356, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:28:40'),
(357, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:28:45'),
(358, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:32:30'),
(359, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:32:50'),
(360, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 06:33:14'),
(361, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 06:34:05'),
(362, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:34:15'),
(363, 8, 'noma', 'staff', 'Noma', '', 'request_ticket_archive', 'TCKT-000033', 'Branch requested archive review. Reason: ddwdwadwad', '::1', '', '', '', '2026-07-27 06:34:27'),
(364, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:35:09'),
(365, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:35:14'),
(366, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 06:37:02'),
(367, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:37:14'),
(368, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:37:33'),
(369, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:37:44'),
(370, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', '', '', '', '2026-07-27 06:41:24'),
(371, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:41:27'),
(372, 8, 'noma', 'staff', 'Noma', '', 'edit_ticket', 'TCKT-000032', 'Pending ticket updated by branch. Changes: form resaved', '::1', '', '', '', '2026-07-27 06:42:06'),
(373, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:51:41'),
(374, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:51:43'),
(375, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 06:51:58'),
(376, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:52:03'),
(377, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:52:04'),
(378, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:52:06'),
(379, 8, 'noma', 'staff', 'Noma', '', 'chat_group_created', 'MM1', 'Created an internal group chat with 4 members.', '::1', '', '', '', '2026-07-27 06:52:21'),
(380, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:52:25'),
(381, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 06:53:49'),
(382, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:53:59'),
(383, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 06:54:41'),
(384, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 06:54:46'),
(385, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 06:59:00'),
(386, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 07:00:08'),
(387, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 07:00:14'),
(388, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 07:00:30'),
(389, 1, 'MIS', 'admin', 'Head Office', '', 'channel_message_sent', 'Announcements', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', '', '', '', '2026-07-27 07:00:49'),
(390, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 07:15:56'),
(391, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 07:16:04'),
(392, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 07:23:11'),
(393, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 07:23:15'),
(394, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 07:29:21'),
(395, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 07:29:25'),
(396, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', '', '', '', '2026-07-27 07:41:29'),
(397, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', '', '', '', '2026-07-27 07:41:37'),
(398, 1, 'MIS', 'admin', 'Head Office', '', 'approve_ticket_archive', 'TCKT-000033', 'Archive request approved by Admin. Branch reason: ddwdwadwad', '::1', '', '', '', '2026-07-27 07:43:49'),
(399, 1, 'MIS', 'admin', 'Head Office', '', 'deactivate_account', 'accounting', 'Reason: DAWDAWDAWD', '::1', '', '', '', '2026-07-27 07:45:21'),
(400, 1, 'MIS', 'admin', 'Head Office', '', 'restore_account', 'accounting', 'AWDAWD', '::1', '', '', '', '2026-07-27 07:45:29'),
(401, 1, 'MIS', 'admin', 'Head Office', '', 'restore_account', 'accounting', 'AWDAWD', '::1', '', '', '', '2026-07-27 07:48:47'),
(402, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', '', '', '', '2026-07-27 08:37:59'),
(403, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', '', '', '', '2026-07-27 08:38:03'),
(404, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 09:01:33'),
(405, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 09:01:41'),
(406, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, chat nickname, or profile picture.', '::1', '', '', '', '2026-07-27 09:02:07'),
(407, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:08:57'),
(408, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:09:05'),
(409, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:10:31'),
(410, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:10:36'),
(411, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000034', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Stock Control / Stock Management | Name: awdawdwa | Delivery method: DRIVER-EUGENE', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-27 09:10:46'),
(412, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:11:31'),
(413, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:11:41'),
(414, 1, 'MIS', 'admin', 'Head Office', '', 'change_access_level', 'admin', 'full to limited. Reason: AWDWAD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-27 09:15:18'),
(415, 1, 'MIS', 'admin', 'Head Office', '', 'change_access_level', 'admin', 'limited to limited. Reason: AWDWAD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-27 09:35:32'),
(416, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:35:48'),
(417, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:35:58'),
(418, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_profile', 'admin', 'Updated profile details and changed a security-sensitive email or password field.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-27 09:37:06'),
(419, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:37:16'),
(420, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:37:23'),
(421, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000034', 'Status changed: pending -> in_transit | Recorded at: Jul 27, 2026 11:40 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-27 09:40:26'),
(422, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000035', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: BT (Branch Transfer) | Name: awdawdw | Delivery method: MR. SPEEDY', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-27 09:40:41'),
(423, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:41:08'),
(424, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:41:11'),
(425, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:50:29'),
(426, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:51:28'),
(427, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-27 09:51:39'),
(428, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:52:08'),
(429, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 09:52:13'),
(430, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-27 09:57:51'),
(431, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 09:58:16'),
(432, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:02:55'),
(433, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:03:17'),
(434, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:03:30'),
(435, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:03:34'),
(436, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:03:48'),
(437, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:04:52'),
(438, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:07:19'),
(439, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:07:35'),
(440, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'login', 'treasury', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:07:45'),
(441, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'logout', 'treasury', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:07:55'),
(442, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:08:06'),
(443, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000036', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Treasury | Name: awdwad | Delivery method: DRIVER-EUGENE', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-27 10:08:23'),
(444, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:09:52'),
(445, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:10:01'),
(446, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:11:49'),
(447, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:13:11'),
(448, 1, 'MIS', 'admin', 'Head Office', '', 'retry_email_notifications', 'Email Queue', 'Retry completed but the server still could not send the email.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/email_notification_queue.php', '2026-07-27 10:13:54'),
(449, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:18:13'),
(450, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:18:22'),
(451, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_profile', 'admin', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-27 10:18:46'),
(452, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:25'),
(453, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:27'),
(454, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:28'),
(455, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:30'),
(456, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:30'),
(457, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:32'),
(458, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:19:33'),
(459, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:20:34'),
(460, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:20:51'),
(461, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:09'),
(462, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:11'),
(463, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:12'),
(464, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:14'),
(465, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:16'),
(466, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:17'),
(467, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:21:19'),
(468, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:23:50'),
(469, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:23:56'),
(470, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:26:26'),
(471, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:26:35'),
(472, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000037', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Audit | Name: wadwad | Delivery method: MR. SPEEDY', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-27 10:26:54'),
(473, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:28:39'),
(474, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:28:52'),
(475, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-27 10:32:53'),
(476, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-27 10:33:06'),
(477, 8, 'noma', 'staff', 'Noma', '', 'chat_group_created', 'awdwadaweaw', 'Created an internal group chat with 4 members.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-27 10:33:26'),
(478, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:26:56'),
(479, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 00:27:17'),
(480, 8, 'noma', 'staff', 'Noma', '', 'ticket_comment_added', 'TCKT-000037', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-28 00:28:24'),
(481, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000037', 'Status changed: pending -> in_transit | Recorded at: Jul 28, 2026 2:28 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 00:28:46'),
(482, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:30:32'),
(483, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:30:38'),
(484, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:31:45'),
(485, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:31:59'),
(486, 1, 'MIS', 'admin', 'Head Office', '', 'change_access_level', 'noma', 'limited to full. Reason: for archive request', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 00:34:25'),
(487, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:34:30'),
(488, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:34:39'),
(489, 8, 'noma', 'staff', 'Noma', '', 'request_ticket_archive', 'TCKT-000036', 'Ticket immediately skipped and hidden by branch pending Admin review. Reason: dawdawdawdawdwadaw', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/archive_ticket.php', '2026-07-28 00:35:11'),
(490, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:35:34'),
(491, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:35:41'),
(492, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:35:57'),
(493, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:36:03'),
(494, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:44:16'),
(495, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:44:24'),
(496, 8, 'noma', 'staff', 'Noma', '', 'update_profile', 'noma', 'Updated profile details and changed a security-sensitive email or password field.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-28 00:46:14'),
(497, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:46:24'),
(498, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:46:36'),
(499, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 00:46:43'),
(500, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 00:46:59'),
(501, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:19:24'),
(502, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:19:49'),
(503, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:23:11'),
(504, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:23:39'),
(505, 8, 'noma', 'staff', 'Noma', '', 'ticket_comment_added', 'TCKT-000022', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-28 01:25:20'),
(506, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:27:04'),
(507, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:27:11'),
(508, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:30:40'),
(509, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:30:54'),
(510, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 01:31:47'),
(511, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 01:31:48'),
(512, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 01:31:53'),
(513, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:34:36'),
(514, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:34:43'),
(515, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:36:17'),
(516, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:36:29'),
(517, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:39:03'),
(518, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:39:20'),
(519, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 01:44:58'),
(520, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 01:46:07'),
(521, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000038', 'Direction: branch_to_branch | From: Noma | To: Gale | Name: awdwad | Delivery method: MR. SPEEDY', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-28 01:47:19'),
(522, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 02:14:34'),
(523, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 02:14:41'),
(524, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 02:16:38'),
(525, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 02:16:55'),
(526, 8, 'noma', 'staff', 'Noma', '', 'create_service_ticket', 'SRV-20260728-3023', 'wdwadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_service_ticket.php', '2026-07-28 02:41:21'),
(527, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 02:41:48'),
(528, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 02:41:59'),
(529, 1, 'MIS', 'admin', 'Head Office', '', 'update_service_ticket', 'SRV-20260728-3023', 'SRV-20260728-3023 status changed to Acknowledged.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-28 02:42:53'),
(530, 1, 'MIS', 'admin', 'Head Office', '', 'comment_service_ticket', 'SRV-20260728-3023', 'Posted a ticket comment. Comment content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_comment.php', '2026-07-28 02:43:08'),
(531, 1, 'MIS', 'admin', 'Head Office', '', 'comment_service_ticket', 'SRV-20260728-3023', 'Posted a ticket comment. Comment content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_comment.php', '2026-07-28 02:43:08'),
(532, 1, 'MIS', 'admin', 'Head Office', '', 'update_service_ticket', 'SRV-20260728-3023', 'SRV-20260728-3023 status changed to In Progress.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-28 02:43:18'),
(533, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'misstaff03', 'Created department account for MIS; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 03:02:20'),
(534, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:04:25'),
(535, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'login', 'misstaff03', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:04:38'),
(536, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'required_password_change', 'misstaff03', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-28 03:05:17'),
(537, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'comment_service_ticket', 'SRV-20260728-3023', 'Posted a ticket comment. Comment content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_comment.php', '2026-07-28 03:06:03'),
(538, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'update_service_ticket', 'SRV-20260728-3023', 'SRV-20260728-3023 status changed to Waiting for Requester.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-28 03:06:11'),
(539, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'update_service_ticket', 'SRV-20260728-3023', 'SRV-20260728-3023 status changed to Completed. Notes: esffesfesf', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-28 03:06:29'),
(540, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'update_profile', 'misstaff03', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-28 03:08:03');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(541, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:16'),
(542, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:18'),
(543, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:19'),
(544, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:20'),
(545, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@accounting', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:21'),
(546, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@audit', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:24'),
(547, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@audit', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:25'),
(548, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@audit', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:26'),
(549, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:37'),
(550, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:39'),
(551, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:40'),
(552, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:41'),
(553, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:42'),
(554, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:43'),
(555, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:44'),
(556, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:45'),
(557, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'channel_message_sent', 'Public Chat', 'Posted an internal channel message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:46'),
(558, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:14:59'),
(559, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:01'),
(560, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:02'),
(561, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:03'),
(562, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:04'),
(563, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@billing', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:08'),
(564, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@billing', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:09'),
(565, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@billing', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:10'),
(566, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@billing', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:11'),
(567, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'chat_message_sent', '@billing', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:15:12'),
(568, 19, 'misstaff03', 'department', 'Head Office', 'MIS', 'logout', 'misstaff03', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:16:27'),
(569, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:16:47'),
(570, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:18:00'),
(571, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:18:14'),
(572, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:22'),
(573, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:23'),
(574, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:24'),
(575, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:24'),
(576, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:25'),
(577, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:25'),
(578, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:18:27'),
(579, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:24:39'),
(580, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:24:40'),
(581, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:24:40'),
(582, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 03:24:42'),
(583, 8, 'noma', 'staff', 'Noma', '', 'create_service_ticket', 'SRV-20260728-4375', 'dwadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_service_ticket.php', '2026-07-28 03:28:24'),
(584, 8, 'noma', 'staff', 'Noma', '', 'create_request_ticket', 'REQ-20260728-7565', 'awdwadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_request_ticket.php', '2026-07-28 03:28:54'),
(585, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:29:06'),
(586, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:29:13'),
(587, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_request_ticket', 'REQ-20260728-7565', 'REQ-20260728-7565 status changed to Acknowledged.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-28 03:29:30'),
(588, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:31:46'),
(589, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:31:56'),
(590, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:45:09'),
(591, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:45:18'),
(592, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 03:49:47'),
(593, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'login', 'treasury', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 03:50:02'),
(594, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'status_change', 'TCKT-000027', 'Final department receipt | Department: Treasury | Physical receiver: DWDWAD | Recorded at: Jul 28, 2026 6:44 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 04:45:06'),
(595, 17, 'treasury', 'department', 'Head Office', 'Treasury', 'logout', 'treasury', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:31:50'),
(596, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:32:02'),
(597, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:32:59'),
(598, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:00'),
(599, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:00'),
(600, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:01'),
(601, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:01'),
(602, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:02'),
(603, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:02'),
(604, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:03'),
(605, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:03'),
(606, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:03'),
(607, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:03'),
(608, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:04'),
(609, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:04'),
(610, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:33:04'),
(611, 1, 'MIS', 'admin', 'Head Office', '', 'archive_service_ticket', 'SRV-20260728-4375', 'Moved to archived records.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_archive.php', '2026-07-28 05:38:42'),
(612, 1, 'MIS', 'admin', 'Head Office', '', 'archive_service_ticket', 'SRV-20260728-4375', 'Moved to archived records.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_archive.php', '2026-07-28 05:39:16'),
(613, 1, 'MIS', 'admin', 'Head Office', '', 'archive_request_ticket', 'REQ-20260728-7565', 'Moved to archived records.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_archive.php', '2026-07-28 05:42:03'),
(614, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:42:16'),
(615, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:45:47'),
(616, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:50:33'),
(617, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:50:51'),
(618, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:50:58'),
(619, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:51:20'),
(620, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:51:27'),
(621, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:51:55'),
(622, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:51:57'),
(623, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:51:59'),
(624, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:52:00'),
(625, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:52:02'),
(626, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:52:04'),
(627, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:52:05'),
(628, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_message_sent', '@misstaff03.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 05:52:07'),
(629, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:52:33'),
(630, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:52:40'),
(631, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 05:53:33'),
(632, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 05:53:41'),
(633, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000039', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Billing & Collection | Name: ace salva | Delivery method: PMMD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-28 05:59:12'),
(634, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000039', 'Status changed: pending -> in_transit | Recorded at: Jul 28, 2026 7:59 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 05:59:44'),
(635, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:00:02'),
(636, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:00:11'),
(637, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:01:35'),
(638, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:01:43'),
(639, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000039', 'Admin received item | Physical receiver: admin carl | Target department: Billing & Collection | Recorded at: Jul 28, 2026 8:02 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 06:02:36'),
(640, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000039', 'Admin forwarded item to Billing & Collection | Recorded at: Jul 28, 2026 8:02 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 06:02:59'),
(641, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:03:02'),
(642, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:03:11'),
(643, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000039', 'Final department receipt | Department: Billing & Collection | Physical receiver: billing yvonne | Recorded at: Jul 28, 2026 8:03 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 06:04:04'),
(644, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:04:09'),
(645, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:04:18'),
(646, 12, 'gale', 'staff', 'Gale', '', 'ticket_comment_added', 'TCKT-000039', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-28 06:05:05'),
(647, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:06:54'),
(648, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:07:06'),
(649, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:07:22'),
(650, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:07:31'),
(651, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:09:39'),
(652, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:09:47'),
(653, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000040', 'Direction: ho_to_branch | From: Head Office | To: Man2 | Target department: Audit | Name: GRDGRDGDRG | Delivery method: OFFICE STAFF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-28 06:13:02'),
(654, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000040', 'Status changed: pending -> in_transit | Recorded at: Jul 28, 2026 8:13 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 06:13:32'),
(655, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:17:44'),
(656, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:17:56'),
(657, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:21:02'),
(658, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:21:09'),
(659, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:25:17'),
(660, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:25:27'),
(661, 8, 'noma', 'staff', 'Noma', '', 'create_ticket', 'TCKT-000041', 'Direction: branch_to_ho | From: Noma | To: Head Office | Target department: Audit | Name: ace salva | Delivery method: OFFICE STAFF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-28 06:40:47'),
(662, 8, 'noma', 'staff', 'Noma', '', 'create_service_ticket', 'SRV-20260728-2299', 'WWDWADWADAW', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_service_ticket.php', '2026-07-28 06:45:52'),
(663, 8, 'noma', 'staff', 'Noma', '', 'create_request_ticket', 'REQ-20260728-8481', 'HEAD OFFICE SUPPLIES', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_request_ticket.php', '2026-07-28 06:47:04'),
(664, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:49:02'),
(665, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:52:50'),
(666, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:54:36'),
(667, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:54:48'),
(668, 8, 'noma', 'staff', 'Noma', '', 'archive_request_ticket', 'REQ-20260728-8481', 'Moved to archived records.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_archive.php', '2026-07-28 06:55:00'),
(669, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:55:11'),
(670, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:55:19'),
(671, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 06:55:33'),
(672, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 06:55:45'),
(673, 8, 'noma', 'staff', 'Noma', '', 'create_request_ticket', 'REQ-20260728-8499', 'wadwadwadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_request_ticket.php', '2026-07-28 06:56:00'),
(674, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:07:23'),
(675, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:07:31'),
(676, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:13:32'),
(677, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:15:13'),
(678, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:15:21'),
(679, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:16:58'),
(680, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:17:09'),
(681, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000042', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Billing & Collection | Name: ace salva | Delivery method: PMMD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-28 07:19:35'),
(682, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:19:59'),
(683, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:20:06'),
(684, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:20:39'),
(685, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:20:47'),
(686, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000042', 'Status changed: pending -> in_transit | Recorded at: Jul 28, 2026 9:20 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 07:20:59'),
(687, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:21:01'),
(688, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:21:13'),
(689, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:24:10'),
(690, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:24:18'),
(691, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:38:23'),
(692, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:38:30'),
(693, 1, 'MIS', 'admin', 'Head Office', '', 'delete_account', 'accounting', 'Permanently deleted.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 07:39:50'),
(694, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:41:05'),
(695, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:41:13'),
(696, 12, 'gale', 'staff', 'Gale', '', 'ticket_comment_added', 'TCKT-000042', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-28 07:43:31');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(697, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:45:37'),
(698, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:45:44'),
(699, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:47:14'),
(700, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:47:30'),
(701, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000042', 'Admin received item | Physical receiver: admin carl | Target department: Billing & Collection | Recorded at: Jul 28, 2026 9:48 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 07:48:22'),
(702, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000042', 'Admin forwarded item to Billing & Collection | Recorded at: Jul 28, 2026 9:49 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 07:49:14'),
(703, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:49:25'),
(704, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:49:32'),
(705, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:51:20'),
(706, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:51:29'),
(707, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'ticket_comment_added', 'TCKT-000042', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-28 07:52:04'),
(708, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'status_change', 'TCKT-000042', 'Final department receipt | Department: Billing & Collection | Physical receiver: billing yvonne | Recorded at: Jul 28, 2026 9:52 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 07:52:35'),
(709, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:56:44'),
(710, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:56:51'),
(711, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:57:48'),
(712, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:57:56'),
(713, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 07:59:15'),
(714, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 07:59:22'),
(715, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_profile', 'admin', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-28 08:05:01'),
(716, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'login', 'billing', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 09:09:08'),
(717, 7, 'billing', 'department', 'Head Office', 'Billing & Collection', 'logout', 'billing', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 09:18:30'),
(718, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 09:18:39'),
(719, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 09:21:08'),
(720, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 09:22:30'),
(721, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'accounting', 'Created department account for Accounting; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 09:24:51'),
(722, 1, 'MIS', 'admin', 'Head Office', '', 'deactivate_account', 'accounting', 'Reason: rfeefes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 09:27:08'),
(723, 1, 'MIS', 'admin', 'Head Office', '', 'deactivate_account', 'accounting', 'Reason: rfeefes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 09:27:08'),
(724, 1, 'MIS', 'admin', 'Head Office', '', 'deactivate_account', 'accounting', 'Reason: rfeefes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-28 09:27:08'),
(725, 1, 'MIS', 'admin', 'Head Office', '', 'restore_account', 'accounting', 'rgtrdfg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php?focus=20', '2026-07-28 09:27:28'),
(726, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 09:27:58'),
(727, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 09:28:09'),
(728, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'stock', 'Created department account for Stock Control / Stock Management; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php?create=create_department', '2026-07-28 09:29:35'),
(729, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-28 09:29:40'),
(730, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'login', 'stock', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-28 09:29:47'),
(731, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'required_password_change', 'stock', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-28 09:29:58'),
(732, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'status_change', 'TCKT-000040', 'Stock Management Receiving received item | Physical receiver: efefefesfsef | Final destination: Man2 | Recorded at: Jul 28, 2026 11:30 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 09:30:40'),
(733, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'status_change', 'TCKT-000040', 'Stock Management Receiving forwarded item to Man2 | Recorded at: Jul 28, 2026 11:30 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-28 09:30:59'),
(734, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:48'),
(735, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:48'),
(736, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:49'),
(737, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:50'),
(738, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:50'),
(739, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-28 09:32:51'),
(740, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 01:08:27'),
(741, 1, 'MIS', 'admin', 'Head Office', '', 'deactivate_account', 'accounting', 'Reason: awdwadwa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-29 01:21:33'),
(742, 1, 'MIS', 'admin', 'Head Office', '', 'restore_account', 'accounting', 'awdwadwd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php?focus=20', '2026-07-29 01:21:52'),
(743, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-29 01:48:06'),
(744, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 01:48:17'),
(745, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 01:48:19'),
(746, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 01:49:22'),
(747, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 01:49:29'),
(748, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:01:39'),
(749, 18, 'production', 'department', 'Head Office', 'Production', 'login', 'production', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:01:50'),
(750, 18, 'production', 'department', 'Head Office', 'Production', 'status_change', 'TCKT-000028', 'Delivery rejected at Production | Reason: awdawdawdwadawdawdawd | Returning to Noma | Recorded at: Jul 29, 2026 4:02 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 02:02:13'),
(751, 18, 'production', 'department', 'Head Office', 'Production', 'logout', 'production', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:02:25'),
(752, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:02:34'),
(753, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:12'),
(754, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:13'),
(755, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:13'),
(756, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:14'),
(757, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:15'),
(758, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:15'),
(759, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:16'),
(760, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:16'),
(761, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:12:17'),
(762, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:12:44'),
(763, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:12:51'),
(764, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'ango', 'Created staff account for Ango; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-29 02:13:53'),
(765, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'main', 'Created staff account for Man; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-29 02:14:37'),
(766, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:14:41'),
(767, 23, 'main', 'staff', 'Man', '', 'login', 'main', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:14:50'),
(768, 23, 'main', 'staff', 'Man', '', 'required_password_change', 'main', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-29 02:15:23'),
(769, 23, 'main', 'staff', 'Man', '', 'logout', 'main', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:50:04'),
(770, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:50:14'),
(771, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000043', 'Direction: ho_to_branch | From: Head Office | To: Gale | Target department: Billing & Collection | Name: AWDWADAWD | Delivery method: DRIVER-EDWIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-29 02:50:56'),
(772, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000043', 'Dispatched by Billing & Collection to Stock Management Receiving | Recorded at: Jul 29, 2026 4:51 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 02:51:22'),
(773, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:51:24'),
(774, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:52:02'),
(775, 1, 'MIS', 'admin', 'Head Office', '', 'hard_reset_account', 'stock', 'Hard reset, access restoration, session invalidation, and required password change. Reason: awdadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-29 02:53:00'),
(776, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:53:03'),
(777, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'login', 'stock', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:53:11'),
(778, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'required_password_change', 'stock', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-29 02:53:27'),
(779, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'status_change', 'TCKT-000043', 'Stock Management Receiving received item | Physical receiver: wadwad | Final destination: Gale | Recorded at: Jul 29, 2026 4:54 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 02:54:04'),
(780, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'status_change', 'TCKT-000043', 'Stock Management Receiving forwarded item to Gale | Recorded at: Jul 29, 2026 4:54 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 02:54:17'),
(781, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'logout', 'stock', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 02:54:24'),
(782, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 02:54:31'),
(783, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000043', 'Final receipt at Gale | Physical receiver: awdwadwadwa | Recorded at: Jul 29, 2026 4:54 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 02:54:57'),
(784, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:57:11'),
(785, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:57:12'),
(786, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:57:12'),
(787, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:57:13'),
(788, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:57:14'),
(789, 12, 'gale', 'staff', 'Gale', '', 'update_profile', 'gale', 'Updated profile details and changed a security-sensitive email or password field.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-29 02:59:09'),
(790, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:27'),
(791, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:27'),
(792, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:28'),
(793, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:29'),
(794, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:29'),
(795, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:30'),
(796, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:35'),
(797, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:36'),
(798, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 02:59:37'),
(799, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:00:44'),
(800, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:00:51'),
(801, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:01:20'),
(802, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'login', 'stock', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:01:29'),
(803, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'create_ticket', 'TCKT-000044', 'Direction: department_to_department | From: Stock Control / Stock Management | To: Audit | Target department: Audit | Name: wadwad | Delivery method: SC / BS', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-29 03:02:06'),
(804, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'logout', 'stock', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:02:28'),
(805, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:03:39'),
(806, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:34:38'),
(807, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:34:47'),
(808, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:35:27'),
(809, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:35:39'),
(810, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000045', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Audit | Name: awdwdw | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-29 03:36:02'),
(811, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:36:43'),
(812, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:36:50'),
(813, 1, 'MIS', 'admin', 'Head Office', '', 'toggle_ticket_option', 'Delivery Method', 'ADL -> Inactive', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php', '2026-07-29 03:37:03'),
(814, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:37:13'),
(815, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:37:29'),
(816, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:37:32'),
(817, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:37:43'),
(818, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000045', 'Delivery method changed from Not assigned to LOG.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=45', '2026-07-29 03:37:59'),
(819, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000045', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 29, 2026 5:38 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 03:38:27'),
(820, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 03:38:45'),
(821, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 03:46:18'),
(822, 1, 'MIS', 'admin', 'Head Office', '', 'toggle_ticket_option', 'Delivery Method', 'ADL -> Active', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=delivery_method', '2026-07-29 03:47:29'),
(823, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000046', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Audit | Name: AWDWAD | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-29 03:56:14'),
(824, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 04:01:20'),
(825, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 04:18:34'),
(826, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_followup_ticket', 'TCKT-000047', 'Linked under TCKT-000045 using the same delivery route.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=45', '2026-07-29 04:19:22'),
(827, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 04:20:04'),
(828, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 04:20:15'),
(829, 12, 'gale', 'staff', 'Gale', '', 'create_followup_ticket', 'TCKT-000048', 'Linked under TCKT-000046 using the same delivery route.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=46', '2026-07-29 04:20:34'),
(830, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 04:21:24'),
(831, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 04:21:37'),
(832, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000045', 'Admin Receiving received item | Physical receiver: awdwad | Final destination: Audit | Recorded at: Jul 29, 2026 6:21 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 04:21:56'),
(833, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000045', 'Admin Receiving forwarded item to Audit | Recorded at: Jul 29, 2026 6:22 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 04:22:08'),
(834, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 04:22:13'),
(835, 10, 'audit', 'department', 'Head Office', 'Audit', 'login', 'audit', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 04:23:35'),
(836, 10, 'audit', 'department', 'Head Office', 'Audit', 'logout', 'audit', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 04:24:58'),
(837, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 05:06:55'),
(838, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'kina', 'Created staff account for Kina; access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php', '2026-07-29 05:11:19'),
(839, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:33'),
(840, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:34'),
(841, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:35'),
(842, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:35'),
(843, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:36'),
(844, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:37'),
(845, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:37'),
(846, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:38'),
(847, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:39'),
(848, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 05:12:40'),
(849, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000037', 'Delivery method changed from MR. SPEEDY to MR. SPEEDY.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=37', '2026-07-29 05:13:12'),
(850, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000037', 'Delivery method changed from MR. SPEEDY to MR. SPEEDY.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=37', '2026-07-29 05:13:18'),
(851, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 05:23:03');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(852, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 05:23:18'),
(853, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_followup_ticket', 'TCKT-000049', 'Linked under TCKT-000048 using the same delivery route.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=48', '2026-07-29 05:23:39'),
(854, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 05:24:18'),
(855, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 05:33:52'),
(856, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Delivery Method', 'ADL -> ADL', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php', '2026-07-29 06:09:53'),
(857, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:10:12'),
(858, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:10:22'),
(859, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000049', 'Delivery method changed from Not assigned to PMMD.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=49', '2026-07-29 06:11:16'),
(860, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000049', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 29, 2026 8:11 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:11:35'),
(861, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:11:40'),
(862, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:11:48'),
(863, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:15:14'),
(864, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:15:22'),
(865, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:15:46'),
(866, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:38:33'),
(867, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:40:34'),
(868, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:40:41'),
(869, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000049', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Received sealed / unopened | Final destination: Audit | Recorded at: Jul 29, 2026 8:41 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:41:43'),
(870, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:46:52'),
(871, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:47:03'),
(872, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000041', 'Dispatched by Noma to Admin Receiving | Recorded at: Jul 29, 2026 8:47 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:47:43'),
(873, 8, 'noma', 'staff', 'Noma', '', 'update_delivery_method', 'TCKT-000035', 'Delivery method changed from MR. SPEEDY to LOG.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=35', '2026-07-29 06:48:07'),
(874, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000035', 'Dispatched by Noma to Admin Receiving | Recorded at: Jul 29, 2026 8:48 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:48:24'),
(875, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:48:41'),
(876, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:48:48'),
(877, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000035', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Received sealed / unopened | Final destination: BT (Branch Transfer) | Recorded at: Jul 29, 2026 8:49 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:49:26'),
(878, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000035', 'Admin Receiving updated item/pouch check to: Opened and checked by receiving team | Recorded at: Jul 29, 2026 8:50 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:50:20'),
(879, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000035', 'Admin Receiving forwarded item to BT (Branch Transfer) | Recorded at: Jul 29, 2026 8:50 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 06:50:58'),
(880, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:53:10'),
(881, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:53:20'),
(882, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:53:36'),
(883, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:53:47'),
(884, 1, 'MIS', 'admin', 'Head Office', '', 'create_account', 'BRANCHTRASNFER', 'Created department account for BT (Branch Transfer); access level: limited; email notifications: enabled. Temporary password change is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_users.php?create=create_department', '2026-07-29 06:55:40'),
(885, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:55:44'),
(886, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:56:32'),
(887, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 06:57:20'),
(888, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'login', 'BRANCHTRASNFER', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 06:57:45'),
(889, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'required_password_change', 'BRANCHTRASNFER', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-29 06:57:58'),
(890, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:11'),
(891, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:12'),
(892, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:12'),
(893, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:13'),
(894, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:13'),
(895, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:14'),
(896, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:14'),
(897, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-29 07:00:16'),
(898, 25, 'BRANCHTRASNFER', 'department', 'Head Office', 'BT (Branch Transfer)', 'logout', 'BRANCHTRASNFER', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:00:30'),
(899, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:00:38'),
(900, 12, 'gale', 'staff', 'Gale', '', 'update_profile', 'gale', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-29 07:03:54'),
(901, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:04:19'),
(902, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:04:31'),
(903, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:06:23'),
(904, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:06:33'),
(905, 1, 'MIS', 'admin', 'Head Office', '', 'approve_ticket_archive', 'TCKT-000036', 'Admin confirmed the already hidden skipped ticket. Branch reason: dawdawdawdawdwadaw', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/archive_ticket.php', '2026-07-29 07:06:55'),
(906, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:07:17'),
(907, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:07:26'),
(908, 8, 'noma', 'staff', 'Noma', '', 'request_ticket_archive', 'TCKT-000038', 'Ticket immediately skipped and hidden by branch pending Admin review. Reason: awdwadwaawd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/archive_ticket.php', '2026-07-29 07:07:35'),
(909, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:07:39'),
(910, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:07:45'),
(911, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:16:09'),
(912, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'login', 'stock', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:16:25'),
(913, 21, 'stock', 'department', 'Head Office', 'Stock Control / Stock Management', 'logout', 'stock', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:20:26'),
(914, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:20:32'),
(915, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_request_ticket', 'REQ-20260728-8481', 'REQ-20260728-8481 status changed to Cancelled.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-29 07:21:18'),
(916, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_delivery_method', 'TCKT-000045', 'Delivery method changed from LOG to LOG.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=45', '2026-07-29 07:24:18'),
(917, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_followup_ticket', 'TCKT-000050', 'Linked under TCKT-000047 using the same delivery route.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=47', '2026-07-29 07:24:58'),
(918, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_followup_ticket', 'TCKT-000051', 'Linked under TCKT-000047 using the same delivery route.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=47', '2026-07-29 07:25:44'),
(919, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_delivery_method', 'TCKT-000047', 'Delivery method changed from Not assigned to DRIVER-EDWIN.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=47', '2026-07-29 07:26:06'),
(920, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:26:48'),
(921, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:26:55'),
(922, 1, 'MIS', 'admin', 'Head Office', '', 'add_ticket_option', 'Delivery Method', 'ADMIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php', '2026-07-29 07:27:17'),
(923, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Delivery Method', 'ADMIN -> ADMIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php', '2026-07-29 07:27:26'),
(924, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:27:32'),
(925, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:27:43'),
(926, 9, 'admin', 'department', 'Head Office', 'Admin', 'update_delivery_method', 'TCKT-000050', 'Delivery method changed from Not assigned to ADMIN.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=50', '2026-07-29 07:28:11'),
(927, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:41:37'),
(928, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:41:44'),
(929, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000050', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 29, 2026 9:42 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:42:08'),
(930, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000050', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Received sealed / unopened | Final destination: Audit | Recorded at: Jul 29, 2026 9:42 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:42:22'),
(931, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000050', 'Admin Receiving forwarded item to Audit | Recorded at: Jul 29, 2026 9:42 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:42:40'),
(932, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000050', 'Final receipt at Audit | Physical receiver: WADWADW | Recorded at: Jul 29, 2026 9:42 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:43:00'),
(933, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000051', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 29, 2026 9:43 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:43:21'),
(934, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000051', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Received sealed / unopened | Final destination: Audit | Recorded at: Jul 29, 2026 9:43 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:43:48'),
(935, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000051', 'Admin Receiving forwarded item to Audit | Recorded at: Jul 29, 2026 9:43 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:44:00'),
(936, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000051', 'Final receipt at Audit | Physical receiver: admin carl | Recorded at: Jul 29, 2026 9:44 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:44:15'),
(937, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000047', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 29, 2026 9:44 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:44:35'),
(938, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000047', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Opened and checked by receiving team | Final destination: Audit | Recorded at: Jul 29, 2026 9:44 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:44:50'),
(939, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000047', 'Admin Receiving forwarded item to Audit | Recorded at: Jul 29, 2026 9:44 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:45:01'),
(940, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 07:45:05'),
(941, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 07:45:12'),
(942, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000052', 'Direction: branch_to_ho | From: Kina | To: Head Office | Target department: Billing & Collection | Name: ace salva | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-29 07:45:30'),
(943, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000052', 'Delivery method changed from Not assigned to ADMIN.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=52', '2026-07-29 07:45:53'),
(944, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000052', 'Dispatched by Kina to Admin Receiving | Recorded at: Jul 29, 2026 9:46 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 07:46:16'),
(945, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000053', 'Linked under TCKT-000052. No separate delivery method is required.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 07:46:45'),
(946, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000054', 'Added as a lightweight follow-up under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 08:07:06'),
(947, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000055', 'Added as a lightweight follow-up under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 08:07:43'),
(948, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000056', 'Added as a lightweight follow-up under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 08:09:04'),
(949, 1, 'MIS', 'admin', 'Head Office', '', 'update_followup_status', 'TCKT-000056', 'Resolved under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/followup_action.php', '2026-07-29 08:09:19'),
(950, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000052', 'Admin Receiving physically received item | Physical receiver: admin carl | Item/Pouch check: Received sealed / unopened | Final destination: Billing & Collection | Recorded at: Jul 29, 2026 10:09 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-29 08:10:02'),
(951, 1, 'MIS', 'admin', 'Head Office', '', 'update_followup_status', 'TCKT-000055', 'Resolved under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/followup_action.php', '2026-07-29 08:13:44'),
(952, 1, 'MIS', 'admin', 'Head Office', '', 'update_followup_status', 'TCKT-000054', 'Resolved under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/followup_action.php', '2026-07-29 08:13:55'),
(953, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000057', 'Added as a lightweight follow-up under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 08:14:23'),
(954, 1, 'MIS', 'admin', 'Head Office', '', 'create_followup_ticket', 'TCKT-000058', 'Added as a lightweight follow-up under TCKT-000052.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=52', '2026-07-29 08:14:52'),
(955, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 08:53:58'),
(956, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 08:54:22'),
(957, 12, 'gale', 'staff', 'Gale', '', 'ticket_comment_added', 'TCKT-000047', 'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/ticket_comment.php', '2026-07-29 08:54:46'),
(958, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 09:07:07'),
(959, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 23:45:48'),
(960, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'Billing & Collection -> Billing & Collection', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:51:40'),
(961, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'Billing & Collection -> Billing & Collection', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:51:51'),
(962, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'BT (Branch Transfer) -> BT (Branch Transfer)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:52:07'),
(963, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'Marketing & Creatives -> Marketing & Creatives', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:52:40'),
(964, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'MIS -> MIS', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:52:45'),
(965, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'Treasury -> Treasury', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-29 23:53:03'),
(966, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Request Category', 'Supplies / Materials -> Supplies / Materials', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=request_category', '2026-07-29 23:53:42'),
(967, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-29 23:58:57'),
(968, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-29 23:59:06'),
(969, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000046', 'Delivery method changed from Not assigned to ADMIN.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=46', '2026-07-29 23:59:51'),
(970, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000046', 'Dispatched by Gale to Admin Receiving | Recorded at: Jul 30, 2026 2:00 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 00:00:10'),
(971, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000046', 'Delivery method changed from ADMIN to DRIVER-GILBERT.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=46', '2026-07-30 00:00:25'),
(972, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 00:05:37'),
(973, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 00:05:43'),
(974, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000052', 'Admin Receiving updated item/pouch check to: Arrived open or seal damaged | Recorded at: Jul 30, 2026 2:07 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 00:07:09'),
(975, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000052', 'Admin Receiving forwarded item to Billing & Collection | Recorded at: Jul 30, 2026 2:07 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 00:08:00'),
(976, 9, 'admin', 'department', 'Head Office', 'Admin', 'status_change', 'TCKT-000046', 'Admin Receiving physically received item | Physical receiver: wadawd | Item/Pouch check: Received sealed / unopened | Final destination: Audit | Recorded at: Jul 30, 2026 2:10 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 00:10:07'),
(977, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_request_ticket', 'REQ-20260730-2277', 'dwadwadawdwadwadwad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_request_ticket.php', '2026-07-30 00:14:29'),
(978, 9, 'admin', 'department', 'Head Office', 'Admin', 'create_service_ticket', 'SRV-20260730-0712', 'wadawdawdawdwadwadaw', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_service_ticket.php', '2026-07-30 00:15:15'),
(979, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 00:35:08'),
(980, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 00:35:17'),
(981, 1, 'MIS', 'admin', 'Head Office', '', 'add_ticket_option', 'Department', 'PMMD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-30 00:35:45'),
(982, 1, 'MIS', 'admin', 'Head Office', '', 'update_ticket_option', 'Department', 'PMMD -> PMMD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/manage_ticket_options.php?type=department', '2026-07-30 00:36:07'),
(983, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 00:40:28'),
(984, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 00:40:39'),
(985, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 00:45:17'),
(986, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 00:45:25'),
(987, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:05:56'),
(988, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:06:03'),
(989, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:06:56'),
(990, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:07:07'),
(991, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:01'),
(992, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:02'),
(993, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:02'),
(994, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:03'),
(995, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:05'),
(996, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:06'),
(997, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:11'),
(998, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:13'),
(999, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:15'),
(1000, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:17'),
(1001, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:19'),
(1002, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:20'),
(1003, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:27'),
(1004, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:29'),
(1005, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:31');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `branch`, `department`, `action`, `target`, `details`, `ip_address`, `user_agent`, `request_method`, `request_uri`, `created_at`) VALUES
(1006, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:33'),
(1007, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:35'),
(1008, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:42'),
(1009, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:43'),
(1010, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:45'),
(1011, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:46'),
(1012, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:48'),
(1013, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:49'),
(1014, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:51'),
(1015, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:53'),
(1016, 8, 'noma', 'staff', 'Noma', '', 'group_message_sent', 'awdwadaweaw', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:09:55'),
(1017, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:11:09'),
(1018, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:11:11'),
(1019, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:11:12'),
(1020, 8, 'noma', 'staff', 'Noma', '', 'create_followup_ticket', 'TCKT-000059', 'Added as a lightweight follow-up under TCKT-000034.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_followup_ticket.php?parent_id=34', '2026-07-30 01:16:23'),
(1021, 8, 'noma', 'staff', 'Noma', '', 'update_delivery_method', 'TCKT-000034', 'Delivery method changed from DRIVER-EUGENE to ADL.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=34', '2026-07-30 01:17:21'),
(1022, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:18:34'),
(1023, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:18:49'),
(1024, 1, 'MIS', 'admin', 'Head Office', '', 'update_logie_settings', 'LOGIE', 'Logie enabled', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/logie_settings.php', '2026-07-30 01:26:03'),
(1025, 1, 'MIS', 'admin', 'Head Office', '', 'update_logie_settings', 'LOGIE', 'Logie enabled', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/logie_settings.php', '2026-07-30 01:27:18'),
(1026, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:27:24'),
(1027, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:27:33'),
(1028, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:30:36'),
(1029, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:30:47'),
(1030, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:38:36'),
(1031, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 01:38:38'),
(1032, 1, 'MIS', 'admin', 'Head Office', '', 'update_logie_settings', 'LOGIE', 'Local Logie enabled', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/logie_settings.php', '2026-07-30 01:55:32'),
(1033, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 01:59:04'),
(1034, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 01:59:46'),
(1035, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:26'),
(1036, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:27'),
(1037, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:28'),
(1038, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:28'),
(1039, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:30'),
(1040, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@accounting.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:31'),
(1041, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:35'),
(1042, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:36'),
(1043, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:37'),
(1044, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:38'),
(1045, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:39'),
(1046, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@admin.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:40'),
(1047, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:43'),
(1048, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:44'),
(1049, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:46'),
(1050, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:47'),
(1051, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:48'),
(1052, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:49'),
(1053, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:54'),
(1054, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:54'),
(1055, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:56'),
(1056, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:21:58'),
(1057, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:22:00'),
(1058, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:22:01'),
(1059, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:32:33'),
(1060, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:32:35'),
(1061, 12, 'gale', 'staff', 'Gale', '', 'group_message_sent', 'MM1', 'Posted an internal group message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 02:32:37'),
(1062, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000060', 'Direction: branch_to_ho | From: Gale | To: Head Office | Target department: Billing & Collection | Name: q2dwwawadwd | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 02:35:07'),
(1063, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000060', 'Delivery method changed from Not assigned to W EXRESS / DHL.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=60', '2026-07-30 02:37:25'),
(1064, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 02:59:35'),
(1065, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 02:59:43'),
(1066, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@gale.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:04:50'),
(1067, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@gale.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:07:24'),
(1068, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_unsent', '175', 'Unsent an internal chat message.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:07:24'),
(1069, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 03:09:14'),
(1070, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 03:09:22'),
(1071, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 03:09:27'),
(1072, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 03:09:41'),
(1073, 12, 'gale', 'staff', 'Gale', '', 'create_ticket', 'TCKT-000061', 'Direction: branch_to_branch | From: Gale | To: Ango | Branch Hub: Noma | Name: wadwadw | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 03:10:05'),
(1074, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:11:58'),
(1075, 12, 'gale', 'staff', 'Gale', '', 'update_delivery_method', 'TCKT-000061', 'Delivery method changed from Not assigned to SC / BS.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=61', '2026-07-30 03:18:47'),
(1076, 12, 'gale', 'staff', 'Gale', '', 'status_change', 'TCKT-000061', 'Dispatched by Gale to dedicated Noma Hub | Final destination: Ango | Recorded at: Jul 30, 2026 5:19 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 03:19:10'),
(1077, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 03:19:42'),
(1078, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 03:19:54'),
(1079, 8, 'noma', 'staff', 'Noma', '', 'status_change', 'TCKT-000061', 'Received at dedicated Noma Hub | Hub receiver: efefefefes | Ready for pickup by Ango | Recorded at: Jul 30, 2026 5:20 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 03:20:23'),
(1080, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 03:21:30'),
(1081, 22, 'ango', 'staff', 'Ango', '', 'login', 'ango', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 03:21:51'),
(1082, 22, 'ango', 'staff', 'Ango', '', 'required_password_change', 'ango', 'Completed the mandatory password change after an MIS-controlled reset.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/change_password.php?required=1', '2026-07-30 03:23:08'),
(1083, 22, 'ango', 'staff', 'Ango', '', 'status_change', 'TCKT-000061', 'Picked up from Noma Hub by Ango | Assigned pickup staff: branch ango staff ace | Recorded at: Jul 30, 2026 5:26 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 03:26:15'),
(1084, 22, 'ango', 'staff', 'Ango', '', 'chat_message_sent', '@gale.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:26:59'),
(1085, 22, 'ango', 'staff', 'Ango', '', 'chat_message_sent', '@gale.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:27:00'),
(1086, 22, 'ango', 'staff', 'Ango', '', 'chat_message_sent', '@gale.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 03:27:02'),
(1087, 22, 'ango', 'staff', 'Ango', '', 'update_profile', 'ango', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-30 03:27:27'),
(1088, 22, 'ango', 'staff', 'Ango', '', 'create_ticket', 'TCKT-000062', 'Direction: branch_to_branch | From: Ango | To: Gale | Branch Hub: Noma | Name: wadwadawdawdaw | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 03:39:49'),
(1089, 22, 'ango', 'staff', 'Ango', '', 'logout', 'ango', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 04:16:54'),
(1090, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 04:17:03'),
(1091, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_mark_unread', 'BRANCH STAFF GALE', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:18:08'),
(1092, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_archive', 'BRANCH STAFF GALE', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:18:22'),
(1093, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_block', 'STAFF ACE SALVA', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:20:14'),
(1094, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_unblock', 'STAFF ACE SALVA', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:20:44'),
(1095, 1, 'MIS', 'admin', 'Head Office', '', 'chat_group_left', 'awdwadaweaw', 'Left an internal group chat.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:21:10'),
(1096, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_delete_history', 'Announcements', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:21:30'),
(1097, 1, 'MIS', 'admin', 'Head Office', '', 'chat_conversation_delete_history', 'Public Chat', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:21:38'),
(1098, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000063', 'Direction: branch_to_branch | From: Ango | To: Gale | Branch Hub: Noma | Delivery batch: BRH-20260730-062228-6EE2 | Name: ZSDSZCSZCSZC | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 04:22:28'),
(1099, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000064', 'Direction: branch_to_branch | From: Ango | To: Kina | Branch Hub: Noma | Delivery batch: BRH-20260730-062228-6EE2 | Name: ZSDSZCSZCSZC | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 04:22:37'),
(1100, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000065', 'Direction: branch_to_branch | From: Ango | To: Man | Branch Hub: Noma | Delivery batch: BRH-20260730-062228-6EE2 | Name: ZSDSZCSZCSZC | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 04:22:45'),
(1101, 1, 'MIS', 'admin', 'Head Office', '', 'create_ticket', 'TCKT-000066', 'Direction: branch_to_branch | From: Ango | To: Man2 | Branch Hub: Noma | Delivery batch: BRH-20260730-062228-6EE2 | Name: ZSDSZCSZCSZC | Delivery method: Not assigned', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_ticket.php', '2026-07-30 04:22:53'),
(1102, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000063', 'Delivery method changed from Not assigned to SC / BS.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=63', '2026-07-30 04:24:08'),
(1103, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000066', 'Delivery method changed from Not assigned to SC / BS.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=66', '2026-07-30 04:24:30'),
(1104, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000065', 'Delivery method changed from Not assigned to SC / BS.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=65', '2026-07-30 04:25:07'),
(1105, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000064', 'Delivery method changed from Not assigned to ADMIN.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=64', '2026-07-30 04:25:24'),
(1106, 1, 'MIS', 'admin', 'Head Office', '', 'update_delivery_method', 'TCKT-000062', 'Delivery method changed from Not assigned to ADL.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/update_delivery_method.php?id=62', '2026-07-30 04:28:41'),
(1107, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000062', 'Dispatched by Ango to dedicated Noma Hub | Final destination: Gale | Recorded at: Jul 30, 2026 6:28 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 04:29:01'),
(1108, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000066', 'Dispatched by Ango to dedicated Noma Hub | Final destination: Man2 | Recorded at: Jul 30, 2026 6:29 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 04:29:16'),
(1109, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000065', 'Dispatched by Ango to dedicated Noma Hub | Final destination: Man | Recorded at: Jul 30, 2026 6:29 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 04:29:34'),
(1110, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000064', 'Dispatched by Ango to dedicated Noma Hub | Final destination: Kina | Recorded at: Jul 30, 2026 6:29 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 04:29:50'),
(1111, 1, 'MIS', 'admin', 'Head Office', '', 'status_change', 'TCKT-000063', 'Dispatched by Ango to dedicated Noma Hub | Final destination: Gale | Recorded at: Jul 30, 2026 6:30 AM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/receive_ticket.php', '2026-07-30 04:30:11'),
(1112, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:38:31'),
(1113, 1, 'MIS', 'admin', 'Head Office', '', 'chat_message_sent', '@noma.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 04:38:33'),
(1114, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 04:43:56'),
(1115, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 04:44:04'),
(1116, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 04:51:53'),
(1117, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 04:52:01'),
(1118, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:06:41'),
(1119, 12, 'gale', 'staff', 'Gale', '', 'login', 'gale', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:06:55'),
(1120, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 05:12:32'),
(1121, 12, 'gale', 'staff', 'Gale', '', 'chat_message_sent', '@ango.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 05:12:32'),
(1122, 12, 'gale', 'staff', 'Gale', '', 'chat_conversation_mark_unread', 'BRANCH STAFF ANGO', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 05:12:52'),
(1123, 12, 'gale', 'staff', 'Gale', '', 'logout', 'gale', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:21:54'),
(1124, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:22:02'),
(1125, 1, 'MIS', 'admin', 'Head Office', '', 'update_profile', 'MIS', 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/edit_profile.php', '2026-07-30 05:22:21'),
(1126, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:22:56'),
(1127, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:23:03'),
(1128, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_conversation_mark_unread', 'BRANCH STAFF GALE', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 05:23:40'),
(1129, 9, 'admin', 'department', 'Head Office', 'Admin', 'chat_conversation_mark_unread', 'BRANCH STAFF GALE', 'Changed a personal conversation preference.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 05:23:46'),
(1130, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:36:53'),
(1131, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:37:02'),
(1132, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:43:59'),
(1133, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:44:06'),
(1134, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 05:53:33'),
(1135, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 05:53:45'),
(1136, 1, 'MIS', 'admin', 'Head Office', '', 'comment_service_ticket', 'SRV-20260730-0712', 'Posted a ticket comment. Comment content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_comment.php', '2026-07-30 05:54:21'),
(1137, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 06:06:29'),
(1138, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 06:06:39'),
(1139, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 06:14:52'),
(1140, 8, 'noma', 'staff', 'Noma', '', 'chat_message_sent', '@mis.silverworks@gmail.com', 'Sent an internal chat message. Message content is not copied into the activity log.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 06:16:41'),
(1141, 8, 'noma', 'staff', 'Noma', '', 'chat_group_left', 'awdwadaweaw', 'Left an internal group chat.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/chat_api.php', '2026-07-30 06:20:38'),
(1142, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 06:35:48'),
(1143, 9, 'admin', 'department', 'Head Office', 'Admin', 'login', 'admin', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 06:35:55'),
(1144, 9, 'admin', 'department', 'Head Office', 'Admin', 'logout', 'admin', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 06:56:53'),
(1145, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 06:57:01'),
(1146, 1, 'MIS', 'admin', 'Head Office', '', 'create_request_ticket', 'REQ-20260730-3590', 'WWADWAD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/create_request_ticket.php', '2026-07-30 07:19:48'),
(1147, 1, 'MIS', 'admin', 'Head Office', '', 'update_request_ticket', 'REQ-20260730-3590', 'REQ-20260730-3590 status changed to Acknowledged.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-30 07:20:13'),
(1148, 1, 'MIS', 'admin', 'Head Office', '', 'update_request_ticket', 'REQ-20260730-3590', 'REQ-20260730-3590 status changed to In Progress.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-30 07:20:23'),
(1149, 1, 'MIS', 'admin', 'Head Office', '', 'update_request_ticket', 'REQ-20260730-3590', 'REQ-20260730-3590 status changed to Waiting for Requester.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-30 07:20:35'),
(1150, 1, 'MIS', 'admin', 'Head Office', '', 'update_request_ticket', 'REQ-20260730-3590', 'REQ-20260730-3590 status changed to Completed.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/work_ticket_action.php', '2026-07-30 07:20:44'),
(1151, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 07:22:31'),
(1152, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 07:22:39'),
(1153, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 07:36:07'),
(1154, 8, 'noma', 'staff', 'Noma', '', 'login', 'noma', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 07:36:16'),
(1155, 8, 'noma', 'staff', 'Noma', '', 'logout', 'noma', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 07:37:54'),
(1156, 1, 'MIS', 'admin', 'Head Office', '', 'login', 'MIS', 'Logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'POST', '/argentsphere/login.php', '2026-07-30 07:38:04'),
(1157, 1, 'MIS', 'admin', 'Head Office', '', 'logout', 'MIS', 'Logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'GET', '/argentsphere/logout.php', '2026-07-30 07:39:03');

-- --------------------------------------------------------

--
-- Table structure for table `branch_locations`
--

CREATE TABLE `branch_locations` (
  `id` int(11) NOT NULL,
  `branch` varchar(100) NOT NULL,
  `lat` decimal(10,7) NOT NULL,
  `lng` decimal(10,7) NOT NULL,
  `is_delivery_hub` tinyint(1) NOT NULL DEFAULT 0,
  `hub_notes` varchar(255) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branch_locations`
--

INSERT INTO `branch_locations` (`id`, `branch`, `lat`, `lng`, `is_delivery_hub`, `hub_notes`, `updated_at`) VALUES
(1, 'Gale', 14.5911994, 121.0595992, 0, '', '2026-07-24 02:42:21'),
(2, 'Head Office', 14.5895122, 121.0598826, 0, '', '2026-07-24 02:43:24'),
(3, 'Noma', 14.6531293, 121.0332188, 1, 'NOMA', '2026-07-30 03:08:21'),
(4, 'Mega', 14.5832198, 121.0571844, 0, '', '2026-07-27 01:32:42'),
(5, 'Man2', 14.6569153, 121.0305149, 0, '', '2026-07-27 07:27:51'),
(7, 'Ango', 14.5307596, 121.1546355, 1, 'ANGO', '2026-07-30 04:58:36'),
(8, 'Kina', 14.6359775, 121.0983896, 0, '', '2026-07-30 04:59:20'),
(9, 'Man', 14.6569195, 121.0304117, 0, '', '2026-07-30 04:59:43');

-- --------------------------------------------------------

--
-- Table structure for table `chat_channel_messages`
--

CREATE TABLE `chat_channel_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `channel_name` enum('public','announcements') NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `reply_to_message_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ticket_type` varchar(20) DEFAULT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `ticket_no` varchar(50) DEFAULT NULL,
  `ticket_title` varchar(255) DEFAULT NULL,
  `attachment_original_name` varchar(255) DEFAULT NULL,
  `attachment_stored_name` varchar(255) DEFAULT NULL,
  `attachment_mime` varchar(150) DEFAULT NULL,
  `attachment_size` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `edited_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_channel_messages`
--

INSERT INTO `chat_channel_messages` (`id`, `channel_name`, `sender_id`, `message`, `reply_to_message_id`, `ticket_type`, `ticket_id`, `ticket_no`, `ticket_title`, `attachment_original_name`, `attachment_stored_name`, `attachment_mime`, `attachment_size`, `created_at`, `edited_at`, `deleted_at`, `deleted_by`) VALUES
(1, 'public', 8, 'wadwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:08:28', NULL, NULL, NULL),
(2, 'public', 8, 'wadwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:08:31', NULL, NULL, NULL),
(3, 'public', 8, 'wadwadawdawdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:08:34', NULL, NULL, NULL),
(4, 'public', 8, 'wadwadawdawdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:08:36', NULL, NULL, NULL),
(5, 'public', 8, 'awdwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:09:04', '2026-07-27 14:09:08', NULL, NULL),
(6, 'public', 8, 'wadwadwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:11:14', NULL, NULL, NULL),
(7, 'public', 1, 'AWDWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:13:06', NULL, NULL, NULL),
(8, 'public', 1, 'AWDAWDW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:13:08', NULL, NULL, NULL),
(9, 'announcements', 1, 'AWDAWDAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:13:21', NULL, NULL, NULL),
(10, 'announcements', 1, 'Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken profile pictures showing text such as “ST” beside messages.\r\nProfile pictures now appear correctly in:\r\nDirect messages\r\nPublic Chat\r\nAnnouncements\r\nGroup Chat\r\nDashboard\r\nAccount menu\r\nAdded automatic profile-picture fallback when an image cannot load.\r\nRenamed Ticket Workflow Dashboard to Ticket Dashboard.\r\nDashboard layout now has:\r\nAnimated 3D status chart on the left\r\nDepartment or Branch report on the right\r\nAdded Group Chat:\r\nEnter a group name\r\nSelect participating accounts\r\nPrivate access for selected participants only\r\nUnread group-message notifications\r\nFile transfer\r\nProfile pictures\r\nEditable messages with edited timestamps\r\nGroup membership security for messages and downloaded files', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 07:00:49', NULL, NULL, NULL),
(11, 'public', 19, 'WADWADAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:37', NULL, NULL, NULL),
(12, 'public', 19, 'WADWADWADAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:39', NULL, NULL, NULL),
(13, 'public', 19, 'AWDWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:40', NULL, NULL, NULL),
(14, 'public', 19, 'AWDWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:41', NULL, NULL, NULL),
(15, 'public', 19, 'AWDWADAWDWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:42', NULL, NULL, NULL),
(16, 'public', 19, 'AWDWADAWDAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:43', NULL, NULL, NULL),
(17, 'public', 19, 'AWDWADAWDAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:44', NULL, NULL, NULL),
(18, 'public', 19, 'AWDAWDAWDAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:45', NULL, NULL, NULL),
(19, 'public', 19, 'AWDWADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 03:14:46', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chat_channel_reads`
--

CREATE TABLE `chat_channel_reads` (
  `user_id` int(11) NOT NULL,
  `channel_name` enum('public','announcements') NOT NULL,
  `last_read_message_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `last_read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_channel_reads`
--

INSERT INTO `chat_channel_reads` (`user_id`, `channel_name`, `last_read_message_id`, `last_read_at`) VALUES
(1, 'public', 19, '2026-07-30 15:10:34'),
(1, 'announcements', 10, '2026-07-30 15:10:16'),
(8, 'public', 8, '2026-07-27 18:28:21'),
(8, 'announcements', 10, '2026-07-28 13:50:51'),
(9, 'announcements', 10, '2026-07-30 13:23:41'),
(12, 'public', 19, '2026-07-30 08:04:23'),
(12, 'announcements', 10, '2026-07-30 08:04:19'),
(19, 'public', 19, '2026-07-28 11:14:46'),
(19, 'announcements', 10, '2026-07-28 11:14:48');

-- --------------------------------------------------------

--
-- Table structure for table `chat_conversation_preferences`
--

CREATE TABLE `chat_conversation_preferences` (
  `user_id` int(11) NOT NULL,
  `conversation_type` enum('direct','channel','group') NOT NULL,
  `conversation_key` varchar(120) NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `is_muted` tinyint(1) NOT NULL DEFAULT 0,
  `is_restricted` tinyint(1) NOT NULL DEFAULT 0,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `marked_unread` tinyint(1) NOT NULL DEFAULT 0,
  `cleared_before_message_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_conversation_preferences`
--

INSERT INTO `chat_conversation_preferences` (`user_id`, `conversation_type`, `conversation_key`, `is_archived`, `is_muted`, `is_restricted`, `is_blocked`, `marked_unread`, `cleared_before_message_id`, `updated_at`) VALUES
(1, 'direct', '1:12', 1, 0, 0, 0, 0, 0, '2026-07-30 04:18:22'),
(1, 'direct', '1:8', 0, 1, 0, 0, 0, 0, '2026-07-30 06:16:41'),
(1, 'channel', 'announcements', 0, 0, 0, 0, 0, 10, '2026-07-30 04:21:30'),
(1, 'channel', 'public', 0, 0, 0, 0, 0, 19, '2026-07-30 04:21:38'),
(8, 'direct', '1:8', 0, 0, 0, 0, 0, 0, '2026-07-30 04:38:33'),
(9, 'direct', '9:12', 0, 0, 0, 0, 0, 0, '2026-07-30 05:23:46'),
(12, 'direct', '12:22', 0, 0, 0, 0, 0, 0, '2026-07-30 05:12:52'),
(22, 'direct', '12:22', 0, 0, 0, 0, 0, 0, '2026-07-30 05:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `chat_groups`
--

CREATE TABLE `chat_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_name` varchar(120) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_groups`
--

INSERT INTO `chat_groups` (`id`, `group_name`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'MM1', 8, '2026-07-27 06:52:21', '2026-07-30 02:32:37'),
(2, 'awdwadaweaw', 10, '2026-07-27 10:33:24', '2026-07-30 06:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `chat_group_members`
--

CREATE TABLE `chat_group_members` (
  `group_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `added_by` int(11) DEFAULT NULL,
  `last_read_message_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `last_read_at` datetime DEFAULT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_group_members`
--

INSERT INTO `chat_group_members` (`group_id`, `user_id`, `added_by`, `last_read_message_id`, `last_read_at`, `joined_at`) VALUES
(1, 8, 8, 2, '2026-07-28 13:50:36', '2026-07-27 06:52:21'),
(1, 12, 8, 22, '2026-07-30 10:32:49', '2026-07-27 06:52:21'),
(1, 13, 8, 0, '2026-07-27 14:52:21', '2026-07-27 06:52:21'),
(1, 16, 8, 0, '2026-07-27 14:52:21', '2026-07-27 06:52:21'),
(2, 10, 8, 0, '2026-07-27 18:33:24', '2026-07-27 10:33:24');

-- --------------------------------------------------------

--
-- Table structure for table `chat_group_messages`
--

CREATE TABLE `chat_group_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `reply_to_message_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ticket_type` varchar(20) DEFAULT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `ticket_no` varchar(50) DEFAULT NULL,
  `ticket_title` varchar(255) DEFAULT NULL,
  `attachment_original_name` varchar(255) DEFAULT NULL,
  `attachment_stored_name` varchar(255) DEFAULT NULL,
  `attachment_mime` varchar(150) DEFAULT NULL,
  `attachment_size` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `edited_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_group_messages`
--

INSERT INTO `chat_group_messages` (`id`, `group_id`, `sender_id`, `message`, `reply_to_message_id`, `ticket_type`, `ticket_id`, `ticket_no`, `ticket_title`, `attachment_original_name`, `attachment_stored_name`, `attachment_mime`, `attachment_size`, `created_at`, `edited_at`, `deleted_at`, `deleted_by`) VALUES
(1, 1, 8, 'FSEFSEFESFES', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 06:52:25', NULL, NULL, NULL),
(2, 1, 8, 'awdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:27:17', NULL, NULL, NULL),
(3, 1, 12, 'wadwaddawdwadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:57:11', NULL, NULL, NULL),
(4, 1, 12, 'awdawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:57:12', NULL, NULL, NULL),
(5, 1, 12, 'awdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:57:12', NULL, NULL, NULL),
(6, 1, 12, 'wadwadwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:57:13', NULL, NULL, NULL),
(7, 1, 12, 'dawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:57:14', NULL, NULL, NULL),
(8, 1, 12, 'awdwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:59:35', NULL, NULL, NULL),
(9, 1, 12, 'wdawdawdawdwadawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:59:36', NULL, NULL, NULL),
(10, 1, 12, 'wadwadawdawdawda', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:59:37', NULL, NULL, NULL),
(11, 2, 8, 'AWDWADAWDAWDAWDWADAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:42', NULL, NULL, NULL),
(12, 2, 8, 'WADAWDAWDAWDWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:43', NULL, NULL, NULL),
(13, 2, 8, 'ADWADAWDWADWADAWDAWDWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:45', NULL, NULL, NULL),
(14, 2, 8, 'WADAWDWADWADWADWADWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:46', NULL, NULL, NULL),
(15, 2, 8, 'DWADWADWADWADWADAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:48', NULL, NULL, NULL),
(16, 2, 8, 'WADWADWADAWDWADAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:49', NULL, NULL, NULL),
(17, 2, 8, 'WADWADWADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:51', NULL, NULL, NULL),
(18, 2, 8, 'DWADAWDAWDWADAWDAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:53', NULL, NULL, NULL),
(19, 2, 8, 'WADWADWADAWDWADAWDAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 01:09:55', NULL, NULL, NULL),
(20, 1, 12, 'wadawdwadwadawdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 02:32:33', NULL, NULL, NULL),
(21, 1, 12, 'wadwadawdwadawdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 02:32:35', NULL, NULL, NULL),
(22, 1, 12, 'awdwadwadwadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 02:32:37', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `reply_to_message_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ticket_type` varchar(20) DEFAULT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `ticket_no` varchar(50) DEFAULT NULL,
  `ticket_title` varchar(255) DEFAULT NULL,
  `attachment_original_name` varchar(255) DEFAULT NULL,
  `attachment_stored_name` varchar(255) DEFAULT NULL,
  `attachment_mime` varchar(150) DEFAULT NULL,
  `attachment_size` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL,
  `edited_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `recipient_id`, `message`, `reply_to_message_id`, `ticket_type`, `ticket_id`, `ticket_no`, `ticket_title`, `attachment_original_name`, `attachment_stored_name`, `attachment_mime`, `attachment_size`, `is_read`, `created_at`, `read_at`, `edited_at`, `deleted_at`, `deleted_by`) VALUES
(3, 8, 9, 'hello po', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 05:31:30', '2026-07-27 13:32:58', NULL, NULL, NULL),
(4, 9, 8, 'hello po', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 05:33:06', '2026-07-27 13:40:03', NULL, NULL, NULL),
(5, 8, 9, 'HIIII', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 05:53:53', '2026-07-27 13:54:11', NULL, NULL, NULL),
(6, 8, 9, 'awdwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:08:04', '2026-07-27 14:40:10', NULL, NULL, NULL),
(7, 8, 9, 'wadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:08:06', '2026-07-27 14:40:10', NULL, NULL, NULL),
(8, 8, 9, 'wadwadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:08:08', '2026-07-27 14:40:10', NULL, NULL, NULL),
(9, 8, 9, '', NULL, NULL, NULL, NULL, NULL, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', '0fdafe9cf65df3d26465f5d4b4862cdc65d15b86.xls', 'application/vnd.ms-excel', 657408, 1, '2026-07-27 06:08:16', '2026-07-27 14:40:10', NULL, NULL, NULL),
(10, 8, 9, 'wadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:11:00', '2026-07-27 14:40:10', NULL, NULL, NULL),
(11, 1, 8, 'WADAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:12:48', '2026-07-27 14:13:43', NULL, NULL, NULL),
(12, 1, 8, '', NULL, NULL, NULL, NULL, NULL, 'chainsaw-man-makima-red-aesthetic-4k-wallpaper (1).png', 'c652726829326368a2381299d6000c216aefa813.png', 'image/png', 1077283, 1, '2026-07-27 06:12:54', '2026-07-27 14:13:43', NULL, NULL, NULL),
(13, 8, 1, 'AWDWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:51:41', '2026-07-27 15:00:32', NULL, NULL, NULL),
(14, 8, 1, 'WADAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:51:43', '2026-07-27 15:00:32', NULL, NULL, NULL),
(15, 8, 1, 'AWDWADAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:52:03', '2026-07-27 15:00:32', NULL, NULL, NULL),
(16, 8, 1, 'DWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:52:04', '2026-07-27 15:00:32', NULL, NULL, NULL),
(17, 8, 1, 'WADAWDA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 06:52:06', '2026-07-27 15:00:32', NULL, NULL, NULL),
(18, 8, 1, '', NULL, NULL, NULL, NULL, NULL, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', '1aaba51807a4a99d0719bdcb7518818e6ae84d9a.xls', 'application/vnd.ms-excel', 657408, 1, '2026-07-27 06:59:00', '2026-07-27 15:00:32', NULL, NULL, NULL),
(19, 9, 8, 'dawdwdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:25', '2026-07-27 18:21:06', NULL, NULL, NULL),
(20, 9, 8, 'wdawdawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:27', '2026-07-27 18:21:06', NULL, NULL, NULL),
(21, 9, 8, 'dawdawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:28', '2026-07-27 18:21:06', NULL, NULL, NULL),
(22, 9, 8, 'awdwadawdawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:30', '2026-07-27 18:21:06', NULL, NULL, NULL),
(23, 9, 8, 'awdwadawdawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:30', '2026-07-27 18:21:06', NULL, NULL, NULL),
(24, 9, 8, 'awdwadawdadadsw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:32', '2026-07-27 18:21:06', NULL, NULL, NULL),
(25, 9, 8, 'fdaesdfaedffdsf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:19:33', '2026-07-27 18:21:06', NULL, NULL, NULL),
(26, 8, 9, 'awdawdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:09', '2026-07-29 09:54:34', NULL, NULL, NULL),
(27, 8, 9, 'dawdawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:11', '2026-07-29 09:54:34', NULL, NULL, NULL),
(28, 8, 9, 'awdwadawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:12', '2026-07-29 09:54:34', NULL, NULL, NULL),
(29, 8, 9, 'awdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:14', '2026-07-29 09:54:34', NULL, NULL, NULL),
(30, 8, 9, 'dwadwadwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:16', '2026-07-29 09:54:34', NULL, NULL, NULL),
(31, 8, 9, 'dwadwadawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:17', '2026-07-29 09:54:34', NULL, NULL, NULL),
(32, 8, 9, 'esfesfsefsef', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-27 10:21:19', '2026-07-29 09:54:34', NULL, NULL, NULL),
(33, 8, 1, 'awdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 01:31:47', '2026-07-28 10:15:42', NULL, NULL, NULL),
(34, 8, 1, 'dwadwd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 01:31:48', '2026-07-28 10:15:42', NULL, NULL, NULL),
(35, 8, 1, '', NULL, NULL, NULL, NULL, NULL, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'b1ad88a906cb10368ebf5ed7cb2fe26727afba1a.xls', 'application/vnd.ms-excel', 657408, 1, '2026-07-28 01:31:53', '2026-07-28 10:15:42', NULL, NULL, NULL),
(41, 19, 10, 'WADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:14:24', NULL, NULL, NULL, NULL),
(42, 19, 10, 'WADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:14:25', NULL, NULL, NULL, NULL),
(43, 19, 10, 'AWDAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:14:26', NULL, NULL, NULL, NULL),
(44, 19, 9, 'WADWADAWDWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:14:59', '2026-07-28 13:51:52', NULL, NULL, NULL),
(45, 19, 9, 'AWDWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:15:00', '2026-07-28 13:51:52', NULL, NULL, NULL),
(46, 19, 9, 'AWDWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:15:02', '2026-07-28 13:51:52', NULL, NULL, NULL),
(47, 19, 9, 'AWDWADWADAWDWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:15:03', '2026-07-28 13:51:52', NULL, NULL, NULL),
(48, 19, 9, 'AWDAWDAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:15:04', '2026-07-28 13:51:52', NULL, NULL, NULL),
(49, 19, 7, 'WADWADDWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:15:08', NULL, NULL, NULL, NULL),
(50, 19, 7, 'AWDWADAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:15:09', NULL, NULL, NULL, NULL),
(51, 19, 7, 'AWDWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:15:10', NULL, NULL, NULL, NULL),
(52, 19, 7, 'WADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:15:11', NULL, NULL, NULL, NULL),
(53, 19, 7, 'AWDWADAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 03:15:12', NULL, NULL, NULL, NULL),
(54, 8, 1, 'wadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:22', '2026-07-28 13:32:55', NULL, NULL, NULL),
(55, 8, 1, 'awdwawadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:23', '2026-07-28 13:32:55', NULL, NULL, NULL),
(56, 8, 1, 'wadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:24', '2026-07-28 13:32:55', NULL, NULL, NULL),
(57, 8, 1, 'wadwadw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:24', '2026-07-28 13:32:55', NULL, NULL, NULL),
(58, 8, 1, 'dawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:25', '2026-07-28 13:32:55', NULL, NULL, NULL),
(59, 8, 1, 'awdwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:25', '2026-07-28 13:32:55', NULL, NULL, NULL),
(60, 8, 1, 'daw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:18:27', '2026-07-28 13:32:55', NULL, NULL, NULL),
(61, 8, 1, 'wadwadawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:24:39', '2026-07-28 13:32:55', NULL, NULL, NULL),
(62, 8, 1, 'awdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:24:40', '2026-07-28 13:32:55', NULL, NULL, NULL),
(63, 8, 1, 'dawwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:24:40', '2026-07-28 13:32:55', NULL, NULL, NULL),
(64, 8, 1, 'd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 03:24:42', '2026-07-28 13:32:55', NULL, NULL, NULL),
(65, 1, 8, 'WDWAWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:32:59', '2026-07-28 13:46:14', NULL, NULL, NULL),
(66, 1, 8, 'DWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:00', '2026-07-28 13:46:14', NULL, NULL, NULL),
(67, 1, 8, 'WADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:00', '2026-07-28 13:46:14', NULL, NULL, NULL),
(68, 1, 8, 'DWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:01', '2026-07-28 13:46:14', NULL, NULL, NULL),
(69, 1, 8, 'WADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:01', '2026-07-28 13:46:14', NULL, NULL, NULL),
(70, 1, 8, 'DAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:02', '2026-07-28 13:46:14', NULL, NULL, NULL),
(71, 1, 8, 'AWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:02', '2026-07-28 13:46:14', NULL, NULL, NULL),
(72, 1, 8, 'WADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:03', '2026-07-28 13:46:14', NULL, NULL, NULL),
(73, 1, 8, 'WADW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:03', '2026-07-28 13:46:14', NULL, NULL, NULL),
(74, 1, 8, 'DWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:03', '2026-07-28 13:46:14', NULL, NULL, NULL),
(75, 1, 8, 'DWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:03', '2026-07-28 13:46:14', NULL, NULL, NULL),
(76, 1, 8, 'WA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:04', '2026-07-28 13:46:14', NULL, NULL, NULL),
(77, 1, 8, 'D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:04', '2026-07-28 13:46:14', NULL, NULL, NULL),
(78, 1, 8, 'D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:33:04', '2026-07-28 13:46:14', NULL, NULL, NULL),
(79, 8, 1, 'awdwdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-28 05:50:33', '2026-07-29 09:48:14', NULL, NULL, NULL),
(80, 9, 19, 'awdwadwadawwadawawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:51:55', NULL, NULL, NULL, NULL),
(81, 9, 19, 'wadwadwadawdawdwawadawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:51:57', NULL, NULL, NULL, NULL),
(82, 9, 19, 'awdwadwadawdawdwadwadawdawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:51:59', NULL, NULL, NULL, NULL),
(83, 9, 19, 'awdawdawdawdawdwadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:52:00', NULL, NULL, NULL, NULL),
(84, 9, 19, 'dawdawdawdawdawdawdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:52:02', NULL, NULL, NULL, NULL),
(85, 9, 19, 'awdawdawdawdawdawdwadawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:52:04', NULL, NULL, NULL, NULL),
(86, 9, 19, 'awdawdawdawdawdawdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:52:05', NULL, NULL, NULL, NULL),
(87, 9, 19, 'awdawdawdawdawdawdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 05:52:07', NULL, NULL, NULL, NULL),
(88, 21, 20, 'wadawdawdawdwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:48', NULL, NULL, NULL, NULL),
(89, 21, 20, 'wadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:48', NULL, NULL, NULL, NULL),
(90, 21, 20, 'awdwadwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:49', NULL, NULL, NULL, NULL),
(91, 21, 20, 'awdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:50', NULL, NULL, NULL, NULL),
(92, 21, 20, 'wadwadawdwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:50', NULL, NULL, NULL, NULL),
(93, 21, 20, 'wadwadawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-28 09:32:51', NULL, NULL, NULL, NULL),
(94, 1, 8, 'WADWADAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 01:48:17', '2026-07-29 10:12:07', NULL, NULL, NULL),
(95, 1, 8, 'RFWEAWDWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 01:48:19', '2026-07-29 10:12:07', NULL, NULL, NULL),
(96, 8, 1, 'WADWADWADAWDAWDWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:12', '2026-07-29 11:55:40', NULL, NULL, NULL),
(97, 8, 1, 'DAWDAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:13', '2026-07-29 11:55:40', NULL, NULL, NULL),
(98, 8, 1, 'DWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:13', '2026-07-29 11:55:40', NULL, NULL, NULL),
(99, 8, 1, 'AWDAWDAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:14', '2026-07-29 11:55:40', NULL, NULL, NULL),
(100, 8, 1, 'DWADAWDWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:15', '2026-07-29 11:55:40', NULL, NULL, NULL),
(101, 8, 1, 'DAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:15', '2026-07-29 11:55:40', NULL, NULL, NULL),
(102, 8, 1, 'DWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:16', '2026-07-29 11:55:40', NULL, NULL, NULL),
(103, 8, 1, 'DAWDAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:16', '2026-07-29 11:55:40', NULL, NULL, NULL),
(104, 8, 1, 'AW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 02:12:17', '2026-07-29 11:55:40', NULL, NULL, NULL),
(105, 12, 20, 'awdwadwadawdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:27', NULL, NULL, NULL, NULL),
(106, 12, 20, 'awdawdwadwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:27', NULL, NULL, NULL, NULL),
(107, 12, 20, 'awdawdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:28', NULL, NULL, NULL, NULL),
(108, 12, 20, 'awdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:29', NULL, NULL, NULL, NULL),
(109, 12, 20, 'dwadwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:29', NULL, NULL, NULL, NULL),
(110, 12, 20, 'awdawdawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 02:59:30', NULL, NULL, NULL, NULL),
(111, 1, 8, 'AWDWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:33', '2026-07-30 09:08:57', NULL, NULL, NULL),
(112, 1, 8, 'AWDAWDAWAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:34', '2026-07-30 09:08:57', NULL, NULL, NULL),
(113, 1, 8, 'DWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:35', '2026-07-30 09:08:57', NULL, NULL, NULL),
(114, 1, 8, 'DWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:35', '2026-07-30 09:08:57', NULL, NULL, NULL),
(115, 1, 8, 'DWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:36', '2026-07-30 09:08:57', NULL, NULL, NULL),
(116, 1, 8, 'WADAWDWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:37', '2026-07-30 09:08:57', NULL, NULL, NULL),
(117, 1, 8, 'WADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:37', '2026-07-30 09:08:57', NULL, NULL, NULL),
(118, 1, 8, 'DWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:38', '2026-07-30 09:08:57', NULL, NULL, NULL),
(119, 1, 8, 'WADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:39', '2026-07-30 09:08:57', NULL, NULL, NULL),
(120, 1, 8, 'D', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-29 05:12:40', '2026-07-30 09:08:57', NULL, NULL, NULL),
(121, 25, 20, 'reewadwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:11', NULL, NULL, NULL, NULL),
(122, 25, 20, 'dawdawawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:12', NULL, NULL, NULL, NULL),
(123, 25, 20, 'dawdawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:12', NULL, NULL, NULL, NULL),
(124, 25, 20, 'dwadwadaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:13', NULL, NULL, NULL, NULL),
(125, 25, 20, 'awdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:13', NULL, NULL, NULL, NULL),
(126, 25, 20, 'dwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:14', NULL, NULL, NULL, NULL),
(127, 25, 20, 'dawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:14', NULL, NULL, NULL, NULL),
(128, 25, 20, 'dawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-29 07:00:16', NULL, NULL, NULL, NULL),
(129, 8, 1, 'WDWDWADAWDAWD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:01', '2026-07-30 09:38:30', NULL, NULL, NULL),
(130, 8, 1, 'AWDWADAWDWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:02', '2026-07-30 09:38:30', NULL, NULL, NULL),
(131, 8, 1, 'DWADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:02', '2026-07-30 09:38:30', NULL, NULL, NULL),
(132, 8, 1, 'WADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:03', '2026-07-30 09:38:30', NULL, NULL, NULL),
(133, 8, 1, 'DWDWADWADAWDAWDAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:05', '2026-07-30 09:38:30', NULL, NULL, NULL),
(134, 8, 1, 'DAWDAWDWADWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:09:06', '2026-07-30 09:38:30', NULL, NULL, NULL),
(135, 8, 9, 'WDWADWADWADWADWADWDWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:11', NULL, NULL, NULL, NULL),
(136, 8, 9, 'WADWADWADWADWADWADWADWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:13', NULL, NULL, NULL, NULL),
(137, 8, 9, 'DWADWADWADAWDWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:15', NULL, NULL, NULL, NULL),
(138, 8, 9, 'DWADWADWADWADWADAWDWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:17', NULL, NULL, NULL, NULL),
(139, 8, 9, 'DWADAWDWADWADWADWADAWDWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:19', NULL, NULL, NULL, NULL),
(140, 8, 9, 'AWDWADWADWADAWDWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:20', NULL, NULL, NULL, NULL),
(141, 8, 20, 'WDWADWADWADWADWADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:27', NULL, NULL, NULL, NULL),
(142, 8, 20, 'WADWADWADAWDWADWADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:29', NULL, NULL, NULL, NULL),
(143, 8, 20, 'WADWADWADWADWADWADWADWADW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:31', NULL, NULL, NULL, NULL),
(144, 8, 20, 'DWADWADWADAWDAWDWADAWDWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:33', NULL, NULL, NULL, NULL),
(145, 8, 20, 'AWDAWDAWDAWDAWDAWDWADWADAWDWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:09:35', NULL, NULL, NULL, NULL),
(146, 8, 20, 'WADAWDWDAWDAWDWADWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:11:09', NULL, NULL, NULL, NULL),
(147, 8, 20, 'AWDWADAWDAWAWDAWDWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:11:11', NULL, NULL, NULL, NULL),
(148, 8, 20, 'AWDAWDADAWDAWDWADAW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 01:11:12', NULL, NULL, NULL, NULL),
(149, 1, 8, 'DWADWAWADWDWADWAWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:38:36', '2026-07-30 14:14:44', NULL, NULL, NULL),
(150, 1, 8, 'DAWDAWDAWDWADWADWADWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 01:38:38', '2026-07-30 14:14:44', NULL, NULL, NULL),
(151, 12, 20, 'wadadawdawdawdawdawdawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:26', NULL, NULL, NULL, NULL),
(152, 12, 20, 'dawdawdawda', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:27', NULL, NULL, NULL, NULL),
(153, 12, 20, 'dadawdawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:28', NULL, NULL, NULL, NULL),
(154, 12, 20, 'awdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:28', NULL, NULL, NULL, NULL),
(155, 12, 20, 'dwadawdawdwadwadawdawdawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:30', NULL, NULL, NULL, NULL),
(156, 12, 20, 'awdawdwadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-30 02:21:31', NULL, NULL, NULL, NULL),
(157, 12, 9, 'wadwaddawdawdawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:35', '2026-07-30 13:23:33', NULL, NULL, NULL),
(158, 12, 9, 'wadwadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:36', '2026-07-30 13:23:33', NULL, NULL, NULL),
(159, 12, 9, 'dawdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:37', '2026-07-30 13:23:33', NULL, NULL, NULL),
(160, 12, 9, 'dawdawdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:38', '2026-07-30 13:23:33', NULL, NULL, NULL),
(161, 12, 9, 'wadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:39', '2026-07-30 13:23:33', NULL, NULL, NULL),
(162, 12, 9, 'dawdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:40', '2026-07-30 13:23:33', NULL, NULL, NULL),
(163, 12, 1, 'awdwadwadawdawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:43', '2026-07-30 11:04:05', NULL, NULL, NULL),
(164, 12, 1, 'wadwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:44', '2026-07-30 11:04:05', NULL, NULL, NULL),
(165, 12, 1, 'wadwadwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:46', '2026-07-30 11:04:05', NULL, NULL, NULL),
(166, 12, 1, 'awdwadwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:47', '2026-07-30 11:04:05', NULL, NULL, NULL),
(167, 12, 1, 'awdwadawdwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:48', '2026-07-30 11:04:05', NULL, NULL, NULL),
(168, 12, 1, 'dwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:49', '2026-07-30 11:04:05', NULL, NULL, NULL),
(169, 12, 22, 'awdwadwadwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:54', '2026-07-30 11:26:50', NULL, NULL, NULL),
(170, 12, 22, 'dwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:54', '2026-07-30 11:26:50', NULL, NULL, NULL),
(171, 12, 22, 'awdawdawdawdawdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:56', '2026-07-30 11:26:50', NULL, NULL, NULL),
(172, 12, 22, 'dwadwadwadwadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:21:58', '2026-07-30 11:26:50', NULL, NULL, NULL),
(173, 12, 22, 'awdwadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:22:00', '2026-07-30 11:26:50', NULL, NULL, NULL),
(174, 12, 22, 'wadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 02:22:01', '2026-07-30 11:26:50', NULL, NULL, NULL),
(175, 1, 12, '', 165, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:04:46', '2026-07-30 11:11:49', NULL, '2026-07-30 11:07:24', 1),
(176, 1, 12, 'awdwadwadwdwad😍😍😍', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:07:20', '2026-07-30 11:11:49', NULL, NULL, NULL),
(177, 12, 1, 'hiiiiii', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:11:56', '2026-07-30 12:17:50', NULL, NULL, NULL),
(178, 22, 12, 'dwawadwawadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:26:55', '2026-07-30 13:12:02', NULL, NULL, NULL),
(179, 22, 12, 'dwawadwawadwadwadwadwadwadwadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:27:00', '2026-07-30 13:12:02', NULL, NULL, NULL),
(180, 22, 12, 'wadwadwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 03:27:02', '2026-07-30 13:12:02', NULL, NULL, NULL),
(181, 1, 8, 'DAWDWAADAWDD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 04:38:27', '2026-07-30 14:14:44', NULL, NULL, NULL),
(182, 1, 8, 'WADWAWADADWADWADWA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-30 04:38:33', '2026-07-30 14:14:44', NULL, NULL, NULL),
(183, 12, 22, '', NULL, NULL, NULL, NULL, NULL, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '8a49c347d8c387611e6c45779c1ea0bc076fca8e.xls', 'application/vnd.ms-excel', 657408, 0, '2026-07-30 05:12:28', NULL, NULL, NULL, NULL),
(184, 12, 22, '', NULL, NULL, NULL, NULL, NULL, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '3a77a97951a385954720c5bf1681e1dc74e1c4ca.xls', 'application/vnd.ms-excel', 657408, 0, '2026-07-30 05:12:32', NULL, NULL, NULL, NULL),
(185, 8, 1, '', NULL, 'delivery', 62, 'TCKT-000062', 'dawwadawawd', NULL, NULL, NULL, NULL, 1, '2026-07-30 06:14:52', '2026-07-30 15:10:12', NULL, NULL, NULL),
(186, 8, 1, '', NULL, 'delivery', 41, 'TCKT-000041', 'DSADADWADWADW', NULL, NULL, NULL, NULL, 1, '2026-07-30 06:16:41', '2026-07-30 15:10:12', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chat_message_reactions`
--

CREATE TABLE `chat_message_reactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `source_type` enum('direct','channel','group') NOT NULL,
  `message_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `reaction` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_message_reactions`
--

INSERT INTO `chat_message_reactions` (`id`, `source_type`, `message_id`, `user_id`, `reaction`, `created_at`, `updated_at`) VALUES
(1, 'direct', 165, 1, 'heart', '2026-07-30 03:04:16', '2026-07-30 03:04:16'),
(2, 'direct', 166, 1, 'laugh', '2026-07-30 03:04:19', '2026-07-30 03:04:19'),
(3, 'direct', 176, 12, 'heart', '2026-07-30 03:12:03', '2026-07-30 03:12:03');

-- --------------------------------------------------------

--
-- Table structure for table `chat_typing_status`
--

CREATE TABLE `chat_typing_status` (
  `user_id` int(11) NOT NULL,
  `conversation_type` enum('direct','channel','group') NOT NULL,
  `conversation_key` varchar(120) NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_notification_queue`
--

CREATE TABLE `email_notification_queue` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `notification_id` int(11) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `attempts` int(11) NOT NULL DEFAULT 0,
  `last_error` text DEFAULT NULL,
  `last_attempt_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_notification_queue`
--

INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(1, 1, 79, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 was created by Noma (awdawdwa) for Stock Control / Stock Management. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:10:48', NULL, '2026-07-27 09:10:46'),
(2, 1, 81, 'mis.silverworks@gmail.com', 'Account Access Security Alert', 'ArgentSphere Notification\n\nMIS changed this account access level from Full Access to Limited Access. Reason: AWDWAD\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:15:18', NULL, '2026-07-27 09:15:16'),
(3, 1, 83, 'mis.silverworks@gmail.com', 'Account Access Security Alert', 'ArgentSphere Notification\n\nMIS changed this account access level from Limited Access to Limited Access. Reason: AWDWAD\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:35:32', NULL, '2026-07-27 09:35:30'),
(4, 1, 84, 'mis.silverworks@gmail.com', 'Account Email Security Alert', 'ArgentSphere Notification\n\nSecurity notice: admin (@admin) changed the account notification email from [not set] to admin.silverworks@gmail.com.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:37:06', NULL, '2026-07-27 09:37:04'),
(5, 9, 85, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 from Noma is now in transit to Admin Receiving for Stock Control / Stock Management.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:40:24', NULL, '2026-07-27 09:40:22'),
(6, 1, 86, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 from Noma is now in transit to Admin Receiving for Stock Control / Stock Management.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:40:26', NULL, '2026-07-27 09:40:24'),
(7, 9, 87, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was created by Noma (awdawdw) for BT (Branch Transfer). Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:40:43', NULL, '2026-07-27 09:40:41'),
(8, 1, 88, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was created by Noma (awdawdw) for BT (Branch Transfer). Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 17:40:45', NULL, '2026-07-27 09:40:43'),
(9, 9, 89, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000036', 'ArgentSphere Notification\n\nTCKT-000036 was created by Noma (awdwad) for Treasury. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 18:08:25', NULL, '2026-07-27 10:08:23'),
(10, 1, 90, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000036', 'ArgentSphere Notification\n\nTCKT-000036 was created by Noma (awdwad) for Treasury. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 2, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 18:13:54', NULL, '2026-07-27 10:08:25'),
(11, 9, 91, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 was created by Noma (wadwad) for Audit. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 18:26:56', NULL, '2026-07-27 10:26:54'),
(12, 1, 92, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 was created by Noma (wadwad) for Audit. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 18:26:58', NULL, '2026-07-27 10:26:56'),
(13, 1, 93, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSTAFF ACE SALVA added you to the group chat \"awdwadaweaw\".\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-27 18:33:26', NULL, '2026-07-27 10:33:24'),
(14, 1, 96, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000037 from NOMA STAFF ACE: awdwadwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:28:22', NULL, '2026-07-28 00:28:20'),
(15, 9, 97, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000037 from NOMA STAFF ACE: awdwadwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:28:24', NULL, '2026-07-28 00:28:22'),
(16, 9, 99, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 from Noma is now in transit to Admin Receiving for Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:28:44', NULL, '2026-07-28 00:28:42'),
(17, 1, 100, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 from Noma is now in transit to Admin Receiving for Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:28:46', NULL, '2026-07-28 00:28:44'),
(18, 8, 101, 'noma.silverworks@gmail.com', 'Account Access Security Alert', 'ArgentSphere Notification\n\nMIS changed this account access level from Limited Access to Full Access. Reason: for archive request\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:34:23', NULL, '2026-07-28 00:34:21'),
(19, 1, 102, 'mis.silverworks@gmail.com', 'Account Access Security Alert', 'ArgentSphere Notification\n\nMIS changed this account access level from Limited Access to Full Access. Reason: for archive request\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:34:25', NULL, '2026-07-28 00:34:23'),
(20, 1, 103, 'mis.silverworks@gmail.com', 'Archive Review Notification - TCKT-000036', 'ArgentSphere Notification\n\nTCKT-000036 was immediately skipped/hidden by Noma through NOMA STAFF ACE. Review and approval are required. Reason: dawdawdawdawdwadaw\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:35:13', NULL, '2026-07-28 00:35:11'),
(21, 1, 104, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: NOMA STAFF ACE (@noma) from Noma changed the account password at Jul 28, 2026 2:46 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 08:46:14', NULL, '2026-07-28 00:46:12'),
(22, 1, 105, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000022', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000022 from NOMA STAFF ACE: awdwdwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 09:25:17', NULL, '2026-07-28 01:25:15'),
(23, 9, 106, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000022', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000022 from NOMA STAFF ACE: awdwdwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 09:25:20', NULL, '2026-07-28 01:25:18'),
(24, 8, 108, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Acknowledged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:42:51', NULL, '2026-07-28 02:42:49'),
(25, 1, 109, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Acknowledged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:42:53', NULL, '2026-07-28 02:42:51'),
(26, 8, 110, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew comment on SRV-20260728-3023 from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:43:06', NULL, '2026-07-28 02:43:04'),
(27, 1, 111, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew comment on SRV-20260728-3023 from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:43:08', NULL, '2026-07-28 02:43:06'),
(28, 8, 112, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to In Progress.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:43:16', NULL, '2026-07-28 02:43:14'),
(29, 1, 113, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to In Progress.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 10:43:18', NULL, '2026-07-28 02:43:16'),
(30, 1, 114, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: MIS STAFF ACE (@misstaff03) from MIS completed the required password change at Jul 28, 2026 5:05 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:05:19', NULL, '2026-07-28 03:05:17'),
(31, 8, 115, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew comment on SRV-20260728-3023 from MIS STAFF ACE.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:01', NULL, '2026-07-28 03:05:59'),
(32, 1, 116, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew comment on SRV-20260728-3023 from MIS STAFF ACE.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:03', NULL, '2026-07-28 03:06:01'),
(33, 8, 117, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Waiting for Requester.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:08', NULL, '2026-07-28 03:06:06'),
(34, 1, 118, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Waiting for Requester.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:11', NULL, '2026-07-28 03:06:09'),
(35, 8, 119, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Completed.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:27', NULL, '2026-07-28 03:06:25'),
(36, 1, 120, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nSRV-20260728-3023 status changed to Completed.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:06:29', NULL, '2026-07-28 03:06:27'),
(37, 1, 122, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew Department Service ticket SRV-20260728-4375 was submitted to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:28:23', NULL, '2026-07-28 03:28:21'),
(38, 9, 123, 'admin.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260728-7565 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:28:52', NULL, '2026-07-28 03:28:50'),
(39, 1, 124, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260728-7565 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:28:54', NULL, '2026-07-28 03:28:52'),
(40, 8, 125, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nREQ-20260728-7565 status changed to Acknowledged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:29:28', NULL, '2026-07-28 03:29:26'),
(41, 1, 126, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nREQ-20260728-7565 status changed to Acknowledged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 11:29:30', NULL, '2026-07-28 03:29:28'),
(42, 8, 127, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000027', 'ArgentSphere Notification\n\nTCKT-000027 was finally received by Treasury. Physical receiver: DWDWAD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 12:45:00', NULL, '2026-07-28 04:44:58'),
(43, 1, 128, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000027', 'ArgentSphere Notification\n\nTCKT-000027 was finally received by Treasury. Physical receiver: DWDWAD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 12:45:02', NULL, '2026-07-28 04:45:00'),
(44, 9, 129, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000027', 'ArgentSphere Notification\n\nTCKT-000027 was received by Treasury. Physical receiver: DWDWAD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 12:45:04', NULL, '2026-07-28 04:45:02'),
(45, 1, 130, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000027', 'ArgentSphere Notification\n\nTCKT-000027 was received by Treasury. Physical receiver: DWDWAD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 12:45:06', NULL, '2026-07-28 04:45:04'),
(46, 9, 131, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 13:59:14', NULL, '2026-07-28 05:59:12'),
(47, 1, 132, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 13:59:17', NULL, '2026-07-28 05:59:14'),
(48, 9, 133, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 from Gale is now in transit to Admin Receiving for Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 13:59:42', NULL, '2026-07-28 05:59:40'),
(49, 1, 134, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 from Gale is now in transit to Admin Receiving for Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 13:59:44', NULL, '2026-07-28 05:59:42'),
(50, 1, 136, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:02:36', NULL, '2026-07-28 06:02:34'),
(51, 1, 138, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:02:57', NULL, '2026-07-28 06:02:55'),
(52, 1, 140, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was forwarded by Admin Receiving to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:02:59', NULL, '2026-07-28 06:02:57'),
(53, 1, 142, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was finally received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:04:00', NULL, '2026-07-28 06:03:58'),
(54, 9, 143, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:04:02', NULL, '2026-07-28 06:04:00'),
(55, 1, 144, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nTCKT-000039 was received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:04:04', NULL, '2026-07-28 06:04:02'),
(56, 1, 145, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000039 from gale: fdsfdsfdsfdf\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:05:03', NULL, '2026-07-28 06:05:01'),
(57, 9, 146, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000039', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000039 from gale: fdsfdsfdsfdf\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:05:05', NULL, '2026-07-28 06:05:03'),
(58, 1, 148, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000002', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000002 missed its first response deadline of Jul 24, 2026 1:37 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:26', NULL, '2026-07-28 06:21:24'),
(59, 1, 149, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000002', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000002 missed its resolution deadline of Jul 26, 2026 9:37 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:28', NULL, '2026-07-28 06:21:26'),
(60, 1, 150, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000002', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000002 remains overdue after its resolution deadline of Jul 26, 2026 9:37 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:30', NULL, '2026-07-28 06:21:28'),
(61, 9, 151, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000003', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000003 missed its first response deadline of Jul 24, 2026 1:41 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:32', NULL, '2026-07-28 06:21:30'),
(62, 1, 152, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000003', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000003 missed its first response deadline of Jul 24, 2026 1:41 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:34', NULL, '2026-07-28 06:21:32'),
(63, 9, 153, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000003', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000003 missed its resolution deadline of Jul 26, 2026 9:41 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:36', NULL, '2026-07-28 06:21:34'),
(64, 1, 154, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000003', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000003 missed its resolution deadline of Jul 26, 2026 9:41 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:38', NULL, '2026-07-28 06:21:36'),
(65, 1, 155, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000003', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000003 remains overdue after its resolution deadline of Jul 26, 2026 9:41 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:40', NULL, '2026-07-28 06:21:38'),
(66, 9, 156, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000004', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000004 missed its first response deadline of Jul 24, 2026 2:13 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:42', NULL, '2026-07-28 06:21:40'),
(67, 1, 157, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000004', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000004 missed its first response deadline of Jul 24, 2026 2:13 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:44', NULL, '2026-07-28 06:21:42'),
(68, 9, 158, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000004', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000004 missed its resolution deadline of Jul 26, 2026 10:13 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:46', NULL, '2026-07-28 06:21:44'),
(69, 1, 159, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000004', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000004 missed its resolution deadline of Jul 26, 2026 10:13 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:48', NULL, '2026-07-28 06:21:46'),
(70, 1, 160, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000004', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000004 remains overdue after its resolution deadline of Jul 26, 2026 10:13 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:50', NULL, '2026-07-28 06:21:48'),
(71, 9, 161, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000005', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000005 missed its first response deadline of Jul 24, 2026 2:20 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:52', NULL, '2026-07-28 06:21:50'),
(72, 1, 162, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000005', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000005 missed its first response deadline of Jul 24, 2026 2:20 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:54', NULL, '2026-07-28 06:21:52'),
(73, 9, 163, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000005', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000005 missed its resolution deadline of Jul 26, 2026 10:20 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:56', NULL, '2026-07-28 06:21:54'),
(74, 1, 164, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000005', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000005 missed its resolution deadline of Jul 26, 2026 10:20 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:21:58', NULL, '2026-07-28 06:21:56'),
(75, 1, 165, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000005', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000005 remains overdue after its resolution deadline of Jul 26, 2026 10:20 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:00', NULL, '2026-07-28 06:21:58'),
(76, 1, 166, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000006', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000006 missed its first response deadline of Jul 24, 2026 5:02 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:03', NULL, '2026-07-28 06:22:00'),
(77, 1, 167, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000006', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000006 missed its resolution deadline of Jul 26, 2026 1:02 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:05', NULL, '2026-07-28 06:22:03'),
(78, 1, 168, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000006', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000006 remains overdue after its resolution deadline of Jul 26, 2026 1:02 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:07', NULL, '2026-07-28 06:22:05'),
(79, 1, 170, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000007', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000007 missed its first response deadline of Jul 24, 2026 5:24 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:09', NULL, '2026-07-28 06:22:07'),
(80, 1, 172, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000007', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000007 missed its resolution deadline of Jul 26, 2026 1:24 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:11', NULL, '2026-07-28 06:22:09'),
(81, 1, 173, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000007', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000007 remains overdue after its resolution deadline of Jul 26, 2026 1:24 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:13', NULL, '2026-07-28 06:22:11'),
(82, 1, 175, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000008', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000008 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:15', NULL, '2026-07-28 06:22:13'),
(83, 1, 177, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000008', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000008 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:17', NULL, '2026-07-28 06:22:15'),
(84, 1, 178, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000008', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000008 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:19', NULL, '2026-07-28 06:22:17'),
(85, 9, 179, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000009', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000009 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:21', NULL, '2026-07-28 06:22:19'),
(86, 1, 180, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000009', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000009 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:23', NULL, '2026-07-28 06:22:21'),
(87, 9, 181, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000009', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000009 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:25', NULL, '2026-07-28 06:22:23'),
(88, 1, 182, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000009', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000009 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:27', NULL, '2026-07-28 06:22:25'),
(89, 1, 183, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000009', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000009 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:29', NULL, '2026-07-28 06:22:27'),
(90, 1, 185, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000012', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000012 missed its first response deadline of Jul 24, 2026 5:51 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:31', NULL, '2026-07-28 06:22:29'),
(91, 1, 187, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000012', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000012 missed its resolution deadline of Jul 26, 2026 1:51 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:33', NULL, '2026-07-28 06:22:31'),
(92, 1, 188, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000012', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000012 remains overdue after its resolution deadline of Jul 26, 2026 1:51 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:35', NULL, '2026-07-28 06:22:33'),
(93, 8, 189, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000013', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000013 missed its first response deadline of Jul 24, 2026 5:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:37', NULL, '2026-07-28 06:22:35'),
(94, 1, 190, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000013', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000013 missed its first response deadline of Jul 24, 2026 5:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:39', NULL, '2026-07-28 06:22:37'),
(95, 8, 191, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000013', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000013 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:41', NULL, '2026-07-28 06:22:39'),
(96, 1, 192, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000013', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000013 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:43', NULL, '2026-07-28 06:22:41'),
(97, 8, 193, 'noma.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000013', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000013 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:45', NULL, '2026-07-28 06:22:43'),
(98, 1, 194, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000013', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000013 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:47', NULL, '2026-07-28 06:22:45'),
(99, 9, 195, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000014', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000014 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:49', NULL, '2026-07-28 06:22:47'),
(100, 1, 196, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000014', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000014 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:51', NULL, '2026-07-28 06:22:49');
INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(101, 1, 197, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000014', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000014 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:54', NULL, '2026-07-28 06:22:51'),
(102, 9, 198, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000016', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000016 missed its resolution deadline of Jul 26, 2026 1:56 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:56', NULL, '2026-07-28 06:22:54'),
(103, 1, 199, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000016', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000016 missed its resolution deadline of Jul 26, 2026 1:56 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:22:58', NULL, '2026-07-28 06:22:56'),
(104, 1, 200, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000016', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000016 remains overdue after its resolution deadline of Jul 26, 2026 1:56 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:00', NULL, '2026-07-28 06:22:58'),
(105, 1, 202, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000018', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000018 missed its first response deadline of Jul 24, 2026 7:17 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:02', NULL, '2026-07-28 06:23:00'),
(106, 1, 204, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000018', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000018 missed its resolution deadline of Jul 26, 2026 3:17 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:04', NULL, '2026-07-28 06:23:02'),
(107, 1, 205, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000018', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000018 remains overdue after its resolution deadline of Jul 26, 2026 3:17 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:06', NULL, '2026-07-28 06:23:04'),
(108, 9, 206, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000021', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000021 missed its resolution deadline of Jul 26, 2026 3:46 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:08', NULL, '2026-07-28 06:23:06'),
(109, 1, 207, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000021', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000021 missed its resolution deadline of Jul 26, 2026 3:46 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:10', NULL, '2026-07-28 06:23:08'),
(110, 1, 208, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000021', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000021 remains overdue after its resolution deadline of Jul 26, 2026 3:46 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:12', NULL, '2026-07-28 06:23:10'),
(111, 1, 210, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000023', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000023 missed its resolution deadline of Jul 26, 2026 4:57 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:14', NULL, '2026-07-28 06:23:12'),
(112, 1, 211, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000023', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000023 remains overdue after its resolution deadline of Jul 26, 2026 4:57 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:16', NULL, '2026-07-28 06:23:14'),
(113, 9, 212, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000025', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000025 missed its first response deadline of Jul 27, 2026 2:06 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:18', NULL, '2026-07-28 06:23:16'),
(114, 1, 213, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000025', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000025 missed its first response deadline of Jul 27, 2026 2:06 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:20', NULL, '2026-07-28 06:23:18'),
(115, 8, 214, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:23:22', NULL, '2026-07-28 06:23:20'),
(116, 1, 215, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'pending', 0, NULL, NULL, NULL, '2026-07-28 06:23:22'),
(117, 8, 216, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:35:31', NULL, '2026-07-28 06:35:29'),
(118, 1, 217, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:35:33', NULL, '2026-07-28 06:35:31'),
(119, 8, 218, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000035', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000035 missed its first response deadline of Jul 27, 2026 9:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:35:35', NULL, '2026-07-28 06:35:33'),
(120, 1, 219, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000035', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000035 missed its first response deadline of Jul 27, 2026 9:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:35:37', NULL, '2026-07-28 06:35:35'),
(121, 9, 220, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000041', 'ArgentSphere Notification\n\nTCKT-000041 was created by Noma (ace salva) for Audit. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:40:49', NULL, '2026-07-28 06:40:47'),
(122, 1, 221, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000041', 'ArgentSphere Notification\n\nTCKT-000041 was created by Noma (ace salva) for Audit. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:40:51', NULL, '2026-07-28 06:40:49'),
(123, 19, 222, 'misstaff03.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260728-2299', 'ArgentSphere Notification\n\nNew Department Service ticket SRV-20260728-2299 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:45:50', NULL, '2026-07-28 06:45:48'),
(124, 1, 223, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260728-2299', 'ArgentSphere Notification\n\nNew Department Service ticket SRV-20260728-2299 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:45:52', NULL, '2026-07-28 06:45:50'),
(125, 9, 224, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260728-8481', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260728-8481 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:47:01', NULL, '2026-07-28 06:46:59'),
(126, 1, 225, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260728-8481', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260728-8481 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 14:47:04', NULL, '2026-07-28 06:47:01'),
(127, 9, 226, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:19:37', NULL, '2026-07-28 07:19:35'),
(128, 1, 227, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:19:39', NULL, '2026-07-28 07:19:37'),
(129, 9, 228, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 from Gale is now in transit to Admin Receiving for Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:20:57', NULL, '2026-07-28 07:20:55'),
(130, 1, 229, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 from Gale is now in transit to Admin Receiving for Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:20:59', NULL, '2026-07-28 07:20:57'),
(131, 1, 230, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000042 from gale: missing files invoiice 002\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:43:29', NULL, '2026-07-28 07:43:27'),
(132, 9, 231, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000042 from gale: missing files invoiice 002\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:43:31', NULL, '2026-07-28 07:43:29'),
(133, 1, 234, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:48:22', NULL, '2026-07-28 07:48:20'),
(134, 1, 236, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:49:12', NULL, '2026-07-28 07:49:10'),
(135, 1, 238, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was forwarded by Admin Receiving to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:49:14', NULL, '2026-07-28 07:49:12'),
(136, 1, 240, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000042 from billing: missing files confirm\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:52:02', NULL, '2026-07-28 07:52:00'),
(137, 9, 241, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000042 from billing: missing files confirm\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:52:04', NULL, '2026-07-28 07:52:02'),
(138, 1, 243, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was finally received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:52:30', NULL, '2026-07-28 07:52:28'),
(139, 9, 244, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:52:32', NULL, '2026-07-28 07:52:30'),
(140, 1, 245, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000042', 'ArgentSphere Notification\n\nTCKT-000042 was received by Billing & Collection. Physical receiver: billing yvonne.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 15:52:35', NULL, '2026-07-28 07:52:32'),
(141, 20, 246, 'accounting.silverworks@gmail.com', 'Account Deactivation Notification', 'ArgentSphere Notification\n\nMIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: rfeefes\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:27:06', NULL, '2026-07-28 09:27:04'),
(142, 1, 247, 'mis.silverworks@gmail.com', 'Account Deactivation Notification', 'ArgentSphere Notification\n\nMIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: rfeefes\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:27:08', NULL, '2026-07-28 09:27:06'),
(143, 20, 248, 'accounting.silverworks@gmail.com', 'Account Restoration Notification', 'ArgentSphere Notification\n\nMIS restored and unlocked this account. The existing password remains valid.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:27:26', NULL, '2026-07-28 09:27:24'),
(144, 1, 249, 'mis.silverworks@gmail.com', 'Account Restoration Notification', 'ArgentSphere Notification\n\nMIS restored and unlocked this account. The existing password remains valid.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:27:28', NULL, '2026-07-28 09:27:26'),
(145, 1, 250, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: stock management (@stock) from Stock Control / Stock Management completed the required password change at Jul 28, 2026 11:29 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:30:00', NULL, '2026-07-28 09:29:58'),
(146, 1, 252, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000040', 'ArgentSphere Notification\n\nTCKT-000040 was received by Stock Management Receiving. Physical receiver: efefefesfsef. It will be forwarded to Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:30:38', NULL, '2026-07-28 09:30:36'),
(147, 1, 254, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000040', 'ArgentSphere Notification\n\nTCKT-000040 is at Stock Management Receiving and will be forwarded to Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:30:40', NULL, '2026-07-28 09:30:38'),
(148, 1, 256, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000040', 'ArgentSphere Notification\n\nTCKT-000040 has been forwarded by Stock Management Receiving and is ready for final receipt at Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:30:57', NULL, '2026-07-28 09:30:55'),
(149, 1, 258, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000040', 'ArgentSphere Notification\n\nTCKT-000040 was forwarded by Stock Management Receiving to Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-28 17:30:59', NULL, '2026-07-28 09:30:57'),
(150, 1, 259, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000002', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:30', NULL, '2026-07-29 01:08:28'),
(151, 1, 260, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000003', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:32', NULL, '2026-07-29 01:08:30'),
(152, 1, 261, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000004', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:34', NULL, '2026-07-29 01:08:32'),
(153, 1, 262, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000005', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:36', NULL, '2026-07-29 01:08:34'),
(154, 1, 264, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000006', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:38', NULL, '2026-07-29 01:08:36'),
(155, 1, 266, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000007', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:40', NULL, '2026-07-29 01:08:38'),
(156, 1, 268, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000008', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:42', NULL, '2026-07-29 01:08:40'),
(157, 1, 269, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000009', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:44', NULL, '2026-07-29 01:08:42'),
(158, 1, 271, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000012', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:46', NULL, '2026-07-29 01:08:44'),
(159, 8, 272, 'noma.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000013', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:48', NULL, '2026-07-29 01:08:46'),
(160, 1, 273, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000013', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:50', NULL, '2026-07-29 01:08:48'),
(161, 9, 274, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000014', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:52', NULL, '2026-07-29 01:08:50'),
(162, 1, 275, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000014', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:54', NULL, '2026-07-29 01:08:52'),
(163, 1, 276, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000016', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:56', NULL, '2026-07-29 01:08:54'),
(164, 1, 278, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000018', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:08:58', NULL, '2026-07-29 01:08:56'),
(165, 9, 279, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000021', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:00', NULL, '2026-07-29 01:08:58'),
(166, 1, 280, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000021', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:03', NULL, '2026-07-29 01:09:00'),
(167, 1, 282, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000023', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:05', NULL, '2026-07-29 01:09:03'),
(168, 8, 283, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000041', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000041 missed its first response deadline of Jul 28, 2026 3:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:07', NULL, '2026-07-29 01:09:05'),
(169, 1, 284, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000041', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000041 missed its first response deadline of Jul 28, 2026 3:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:09', NULL, '2026-07-29 01:09:07'),
(170, 8, 285, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000041', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000041 missed its resolution deadline of Jul 28, 2026 10:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:11', NULL, '2026-07-29 01:09:09'),
(171, 1, 286, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000041', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000041 missed its resolution deadline of Jul 28, 2026 10:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:13', NULL, '2026-07-29 01:09:11'),
(172, 8, 287, 'noma.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000041', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000041 remains overdue after its resolution deadline of Jul 28, 2026 10:40 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:15', NULL, '2026-07-29 01:09:13'),
(173, 1, 288, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000041', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000041 remains overdue after its resolution deadline of Jul 28, 2026 10:40 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:17', NULL, '2026-07-29 01:09:15'),
(174, 19, 289, 'misstaff03.silverworks@gmail.com', 'SLA Breach Alert - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA breach: Service ticket SRV-20260728-2299 missed its first response deadline of Jul 28, 2026 3:45 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:19', NULL, '2026-07-29 01:09:17'),
(175, 1, 290, 'mis.silverworks@gmail.com', 'SLA Breach Alert - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA breach: Service ticket SRV-20260728-2299 missed its first response deadline of Jul 28, 2026 3:45 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:21', NULL, '2026-07-29 01:09:19'),
(176, 19, 291, 'misstaff03.silverworks@gmail.com', 'SLA Breach Alert - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA breach: Service ticket SRV-20260728-2299 missed its resolution deadline of Jul 29, 2026 2:45 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:23', NULL, '2026-07-29 01:09:21'),
(177, 1, 292, 'mis.silverworks@gmail.com', 'SLA Breach Alert - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA breach: Service ticket SRV-20260728-2299 missed its resolution deadline of Jul 29, 2026 2:45 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:25', NULL, '2026-07-29 01:09:23'),
(178, 1, 293, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA escalation: Service ticket SRV-20260728-2299 remains overdue after its resolution deadline of Jul 29, 2026 2:45 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:27', NULL, '2026-07-29 01:09:25'),
(179, 9, 294, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000024', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000024 is approaching its resolution deadline on Jul 29, 2026 9:22 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:29', NULL, '2026-07-29 01:09:27'),
(180, 1, 295, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000024', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000024 is approaching its resolution deadline on Jul 29, 2026 9:22 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:31', NULL, '2026-07-29 01:09:29'),
(181, 9, 296, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000025', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000025 is approaching its resolution deadline on Jul 29, 2026 10:06 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:33', NULL, '2026-07-29 01:09:31'),
(182, 1, 297, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000025', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000025 is approaching its resolution deadline on Jul 29, 2026 10:06 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:35', NULL, '2026-07-29 01:09:33'),
(183, 1, 299, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000026', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000026 is approaching its resolution deadline on Jul 29, 2026 10:20 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:37', NULL, '2026-07-29 01:09:35'),
(184, 1, 301, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000028', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000028 is approaching its resolution deadline on Jul 29, 2026 10:29 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:39', NULL, '2026-07-29 01:09:37'),
(185, 9, 302, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000030', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000030 is approaching its resolution deadline on Jul 29, 2026 11:30 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:41', NULL, '2026-07-29 01:09:39'),
(186, 1, 303, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000030', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000030 is approaching its resolution deadline on Jul 29, 2026 11:30 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:44', NULL, '2026-07-29 01:09:42'),
(187, 9, 304, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000031', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000031 is approaching its resolution deadline on Jul 29, 2026 11:32 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:46', NULL, '2026-07-29 01:09:44'),
(188, 1, 305, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000031', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000031 is approaching its resolution deadline on Jul 29, 2026 11:32 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:48', NULL, '2026-07-29 01:09:46'),
(189, 8, 306, 'noma.silverworks@gmail.com', 'SLA Warning - TCKT-000032', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000032 is approaching its resolution deadline on Jul 29, 2026 12:04 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:50', NULL, '2026-07-29 01:09:48'),
(190, 1, 307, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000032', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000032 is approaching its resolution deadline on Jul 29, 2026 12:04 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:52', NULL, '2026-07-29 01:09:50'),
(191, 8, 308, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000038', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000038 missed its first response deadline of Jul 28, 2026 1:47 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:54', NULL, '2026-07-29 01:09:52'),
(192, 1, 309, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000038', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000038 missed its first response deadline of Jul 28, 2026 1:47 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:56', NULL, '2026-07-29 01:09:54'),
(193, 1, 310, 'mis.silverworks@gmail.com', 'SLA Breach Alert - REQ-20260728-8499', 'ArgentSphere Notification\n\nSLA breach: Request ticket REQ-20260728-8499 missed its first response deadline of Jul 28, 2026 6:56 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:09:58', NULL, '2026-07-29 01:09:56'),
(194, 20, 311, 'accounting.silverworks@gmail.com', 'Account Deactivation Notification', 'ArgentSphere Notification\n\nMIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: awdwadwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:21:30', NULL, '2026-07-29 01:21:28'),
(195, 1, 312, 'mis.silverworks@gmail.com', 'Account Deactivation Notification', 'ArgentSphere Notification\n\nMIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: awdwadwa\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:21:33', NULL, '2026-07-29 01:21:30'),
(196, 20, 313, 'accounting.silverworks@gmail.com', 'Account Restoration Notification', 'ArgentSphere Notification\n\nMIS restored and unlocked this account. The existing password remains valid.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:21:49', NULL, '2026-07-29 01:21:47'),
(197, 1, 314, 'mis.silverworks@gmail.com', 'Account Restoration Notification', 'ArgentSphere Notification\n\nMIS restored and unlocked this account. The existing password remains valid.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 09:21:51', NULL, '2026-07-29 01:21:49'),
(198, 8, 315, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000028', 'ArgentSphere Notification\n\nTCKT-000028 was rejected at Production and is being returned. Reason: awdawdawdwadawdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:02:07', NULL, '2026-07-29 02:02:05'),
(199, 1, 316, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000028', 'ArgentSphere Notification\n\nTCKT-000028 was rejected at Production and is being returned. Reason: awdawdawdwadawdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:02:09', NULL, '2026-07-29 02:02:07'),
(200, 9, 317, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000028', 'ArgentSphere Notification\n\nTCKT-000028 was rejected at Production and is returning to Noma. Reason: awdawdawdwadawdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:02:11', NULL, '2026-07-29 02:02:09');
INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(201, 1, 318, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000028', 'ArgentSphere Notification\n\nTCKT-000028 was rejected at Production and is returning to Noma. Reason: awdawdawdwadawdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:02:13', NULL, '2026-07-29 02:02:11'),
(202, 1, 319, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: main (@main) from Man completed the required password change at Jul 29, 2026 4:15 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:15:25', NULL, '2026-07-29 02:15:23'),
(203, 21, 320, 'stockmanagement.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was created by Billing & Collection for Gale. Awaiting department dispatch to Stock Management Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:50:58', NULL, '2026-07-29 02:50:56'),
(204, 1, 321, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was created by Billing & Collection for Gale. Awaiting department dispatch to Stock Management Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:51:00', NULL, '2026-07-29 02:50:58'),
(205, 1, 323, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was created by Billing & Collection for delivery to your branch. Stock Management will confirm and forward the item.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:51:03', NULL, '2026-07-29 02:51:00'),
(206, 21, 324, 'stockmanagement.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 is now in transit from Billing & Collection to Stock Management Receiving. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:51:20', NULL, '2026-07-29 02:51:18'),
(207, 1, 325, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 is now in transit from Billing & Collection to Stock Management Receiving. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:51:22', NULL, '2026-07-29 02:51:20'),
(208, 21, 326, 'stockmanagement.silverworks@gmail.com', 'Account Hard Reset Notification', 'ArgentSphere Notification\n\nMIS approved the password reset and restored this account. Use the temporary password provided directly by MIS, then create a new private password.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:52:58', NULL, '2026-07-29 02:52:56'),
(209, 1, 327, 'mis.silverworks@gmail.com', 'Account Hard Reset Notification', 'ArgentSphere Notification\n\nMIS approved the password reset and restored this account. Use the temporary password provided directly by MIS, then create a new private password.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:53:00', NULL, '2026-07-29 02:52:58'),
(210, 1, 328, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: stock management (@stock) from Stock Control / Stock Management completed the required password change at Jul 29, 2026 4:53 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:53:29', NULL, '2026-07-29 02:53:27'),
(211, 1, 330, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was received by Stock Management Receiving. Physical receiver: wadwad. It will be forwarded to Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:02', NULL, '2026-07-29 02:54:00'),
(212, 1, 332, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 is at Stock Management Receiving and will be forwarded to Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:04', NULL, '2026-07-29 02:54:02'),
(213, 1, 334, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 has been forwarded by Stock Management Receiving and is ready for final receipt at Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:15', NULL, '2026-07-29 02:54:13'),
(214, 1, 336, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was forwarded by Stock Management Receiving to Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:17', NULL, '2026-07-29 02:54:15'),
(215, 1, 338, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was finally received at Gale. Physical receiver: awdwadwadwa.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:53', NULL, '2026-07-29 02:54:51'),
(216, 21, 339, 'stockmanagement.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was received at Gale. Physical receiver: awdwadwadwa.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:55', NULL, '2026-07-29 02:54:53'),
(217, 1, 340, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000043', 'ArgentSphere Notification\n\nTCKT-000043 was received at Gale. Physical receiver: awdwadwadwa.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:54:57', NULL, '2026-07-29 02:54:55'),
(218, 1, 341, 'mis.silverworks@gmail.com', 'Account Email Security Alert', 'ArgentSphere Notification\n\nSecurity notice: BRANCH STAFF GALE (@gale) changed the account notification email from [not set] to gale.silverworks@gmail.com.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:59:07', NULL, '2026-07-29 02:59:05'),
(219, 1, 342, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: BRANCH STAFF GALE (@gale) from Gale changed the account password at Jul 29, 2026 4:59 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 10:59:09', NULL, '2026-07-29 02:59:07'),
(220, 1, 344, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000044', 'ArgentSphere Notification\n\nTCKT-000044 was created by Stock Control / Stock Management for direct delivery to your department.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:02:08', NULL, '2026-07-29 03:02:06'),
(221, 9, 345, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000034', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000034 is approaching its resolution deadline on Jul 29, 2026 5:10 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:34:49', NULL, '2026-07-29 03:34:47'),
(222, 1, 346, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000034', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000034 is approaching its resolution deadline on Jul 29, 2026 5:10 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:34:52', NULL, '2026-07-29 03:34:49'),
(223, 9, 347, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:36:04', NULL, '2026-07-29 03:36:02'),
(224, 1, 348, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:36:06', NULL, '2026-07-29 03:36:04'),
(225, 12, 349, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:38:01', NULL, '2026-07-29 03:37:59'),
(226, 1, 350, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:38:03', NULL, '2026-07-29 03:38:01'),
(227, 9, 351, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:38:05', NULL, '2026-07-29 03:38:03'),
(228, 9, 353, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:38:25', NULL, '2026-07-29 03:38:23'),
(229, 1, 354, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:38:27', NULL, '2026-07-29 03:38:25'),
(230, 8, 355, 'noma.silverworks@gmail.com', 'SLA Warning - TCKT-000035', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000035 is approaching its resolution deadline on Jul 29, 2026 5:40 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:46:20', NULL, '2026-07-29 03:46:18'),
(231, 1, 356, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000035', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000035 is approaching its resolution deadline on Jul 29, 2026 5:40 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:46:23', NULL, '2026-07-29 03:46:21'),
(232, 9, 357, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:56:17', NULL, '2026-07-29 03:56:14'),
(233, 1, 358, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 11:56:19', NULL, '2026-07-29 03:56:17'),
(234, 12, 359, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:19:24', NULL, '2026-07-29 04:19:22'),
(235, 1, 360, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:19:26', NULL, '2026-07-29 04:19:24'),
(236, 9, 361, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:19:28', NULL, '2026-07-29 04:19:26'),
(237, 12, 363, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000048', 'ArgentSphere Notification\n\nTCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:20:36', NULL, '2026-07-29 04:20:34'),
(238, 1, 364, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000048', 'ArgentSphere Notification\n\nTCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:20:38', NULL, '2026-07-29 04:20:36'),
(239, 9, 365, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000048', 'ArgentSphere Notification\n\nTCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:20:40', NULL, '2026-07-29 04:20:38'),
(240, 12, 367, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was received by Admin Receiving. Physical receiver: awdwad. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:21:52', NULL, '2026-07-29 04:21:50'),
(241, 1, 368, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was received by Admin Receiving. Physical receiver: awdwad. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:21:54', NULL, '2026-07-29 04:21:52'),
(242, 1, 370, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 is at Admin Receiving and will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:21:56', NULL, '2026-07-29 04:21:54'),
(243, 1, 372, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 has been forwarded by Admin Receiving and is ready for final receipt at Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:22:04', NULL, '2026-07-29 04:22:02'),
(244, 12, 373, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:22:06', NULL, '2026-07-29 04:22:04'),
(245, 1, 374, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 12:22:08', NULL, '2026-07-29 04:22:06'),
(246, 9, 375, 'admin.silverworks@gmail.com', 'SLA Warning - TCKT-000037', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000037 is approaching its resolution deadline on Jul 29, 2026 6:26 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:06:57', NULL, '2026-07-29 05:06:55'),
(247, 1, 376, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000037', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000037 is approaching its resolution deadline on Jul 29, 2026 6:26 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:06:59', NULL, '2026-07-29 05:06:57'),
(248, 8, 377, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 delivery method was updated to MR. SPEEDY.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:13:14', NULL, '2026-07-29 05:13:12'),
(249, 1, 378, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 delivery method was updated to MR. SPEEDY.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:13:16', NULL, '2026-07-29 05:13:14'),
(250, 9, 379, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000037', 'ArgentSphere Notification\n\nTCKT-000037 delivery method was updated to MR. SPEEDY.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:13:18', NULL, '2026-07-29 05:13:16'),
(251, 12, 381, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:23:41', NULL, '2026-07-29 05:23:39'),
(252, 1, 382, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:23:43', NULL, '2026-07-29 05:23:41'),
(253, 9, 383, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 13:23:45', NULL, '2026-07-29 05:23:43'),
(254, 12, 385, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 delivery method was updated to PMMD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:11:18', NULL, '2026-07-29 06:11:16'),
(255, 1, 386, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 delivery method was updated to PMMD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:11:20', NULL, '2026-07-29 06:11:18'),
(256, 9, 387, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 delivery method was updated to PMMD.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:11:22', NULL, '2026-07-29 06:11:20'),
(257, 9, 389, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:11:33', NULL, '2026-07-29 06:11:31'),
(258, 1, 390, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:11:35', NULL, '2026-07-29 06:11:33'),
(259, 12, 391, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:41:39', NULL, '2026-07-29 06:41:37'),
(260, 1, 392, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:41:41', NULL, '2026-07-29 06:41:39'),
(261, 1, 394, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000049', 'ArgentSphere Notification\n\nTCKT-000049 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:41:43', NULL, '2026-07-29 06:41:41'),
(262, 9, 395, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000041', 'ArgentSphere Notification\n\nTCKT-000041 is now in transit from Noma to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:47:41', NULL, '2026-07-29 06:47:39'),
(263, 1, 396, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000041', 'ArgentSphere Notification\n\nTCKT-000041 is now in transit from Noma to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:47:43', NULL, '2026-07-29 06:47:41'),
(264, 8, 397, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:48:09', NULL, '2026-07-29 06:48:07'),
(265, 1, 398, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:48:11', NULL, '2026-07-29 06:48:09'),
(266, 9, 399, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:48:13', NULL, '2026-07-29 06:48:11'),
(267, 9, 400, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 is now in transit from Noma to Admin Receiving. Final destination: BT (Branch Transfer).\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:48:22', NULL, '2026-07-29 06:48:20'),
(268, 1, 401, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 is now in transit from Noma to Admin Receiving. Final destination: BT (Branch Transfer).\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:48:24', NULL, '2026-07-29 06:48:22'),
(269, 8, 402, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:49:24', NULL, '2026-07-29 06:49:21'),
(270, 1, 403, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:49:26', NULL, '2026-07-29 06:49:24'),
(271, 8, 404, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 item/pouch check was updated by Admin Receiving: Opened and checked by receiving team.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:50:18', NULL, '2026-07-29 06:50:16'),
(272, 1, 405, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 item/pouch check was updated by Admin Receiving: Opened and checked by receiving team.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:50:20', NULL, '2026-07-29 06:50:18'),
(273, 8, 406, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was forwarded by Admin Receiving to BT (Branch Transfer).\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:50:55', NULL, '2026-07-29 06:50:53'),
(274, 1, 407, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000035', 'ArgentSphere Notification\n\nTCKT-000035 was forwarded by Admin Receiving to BT (Branch Transfer).\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:50:57', NULL, '2026-07-29 06:50:55'),
(275, 1, 408, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: BRANCHTRANSFER (@BRANCHTRASNFER) from BT (Branch Transfer) completed the required password change at Jul 29, 2026 8:57 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 14:58:00', NULL, '2026-07-29 06:57:58'),
(276, 8, 409, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000036', 'ArgentSphere Notification\n\nTCKT-000036 archive was approved by Admin. It remains under Archived Only and is excluded from active ticket reports.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:06:57', NULL, '2026-07-29 07:06:55'),
(277, 1, 410, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000036', 'ArgentSphere Notification\n\nTCKT-000036 archive was approved by Admin. It remains under Archived Only and is excluded from active ticket reports.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:06:59', NULL, '2026-07-29 07:06:57'),
(278, 1, 411, 'mis.silverworks@gmail.com', 'Archive Review Notification - TCKT-000038', 'ArgentSphere Notification\n\nTCKT-000038 was immediately skipped/hidden by Noma through NOMA STAFF ACE. Review and approval are required. Reason: awdwadwaawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:07:37', NULL, '2026-07-29 07:07:35'),
(279, 8, 412, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260728-8481', 'ArgentSphere Notification\n\nREQ-20260728-8481 status changed to Cancelled.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:21:16', NULL, '2026-07-29 07:21:14'),
(280, 1, 413, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260728-8481', 'ArgentSphere Notification\n\nREQ-20260728-8481 status changed to Cancelled.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:21:18', NULL, '2026-07-29 07:21:16'),
(281, 12, 414, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:24:20', NULL, '2026-07-29 07:24:18'),
(282, 1, 415, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:24:22', NULL, '2026-07-29 07:24:20'),
(283, 9, 416, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000045', 'ArgentSphere Notification\n\nTCKT-000045 delivery method was updated to LOG.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:24:24', NULL, '2026-07-29 07:24:22'),
(284, 12, 418, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:00', NULL, '2026-07-29 07:24:58'),
(285, 1, 419, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:02', NULL, '2026-07-29 07:25:00'),
(286, 9, 420, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:04', NULL, '2026-07-29 07:25:02'),
(287, 12, 422, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:46', NULL, '2026-07-29 07:25:44'),
(288, 1, 423, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:48', NULL, '2026-07-29 07:25:46'),
(289, 9, 424, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:25:50', NULL, '2026-07-29 07:25:48'),
(290, 12, 426, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 delivery method was updated to DRIVER-EDWIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:26:08', NULL, '2026-07-29 07:26:06'),
(291, 1, 427, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 delivery method was updated to DRIVER-EDWIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:26:10', NULL, '2026-07-29 07:26:08'),
(292, 9, 428, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 delivery method was updated to DRIVER-EDWIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:26:12', NULL, '2026-07-29 07:26:10'),
(293, 9, 430, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000024', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000024 missed its resolution deadline of Jul 29, 2026 9:22 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:26:28', NULL, '2026-07-29 07:26:26'),
(294, 1, 431, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000024', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000024 missed its resolution deadline of Jul 29, 2026 9:22 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:26:30', NULL, '2026-07-29 07:26:28'),
(295, 12, 432, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:28:13', NULL, '2026-07-29 07:28:11'),
(296, 1, 433, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:28:15', NULL, '2026-07-29 07:28:13'),
(297, 9, 434, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:28:17', NULL, '2026-07-29 07:28:15'),
(298, 9, 436, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:06', NULL, '2026-07-29 07:42:03'),
(299, 1, 437, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:08', NULL, '2026-07-29 07:42:06'),
(300, 12, 438, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:18', NULL, '2026-07-29 07:42:16'),
(301, 1, 439, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:20', NULL, '2026-07-29 07:42:18');
INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(302, 1, 441, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:22', NULL, '2026-07-29 07:42:20'),
(303, 1, 443, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 has been forwarded by Admin Receiving and is ready for final receipt at Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:36', NULL, '2026-07-29 07:42:34'),
(304, 12, 444, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:38', NULL, '2026-07-29 07:42:36'),
(305, 1, 445, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:40', NULL, '2026-07-29 07:42:38'),
(306, 12, 446, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was finally received at Audit. Physical receiver: WADWADW.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:53', NULL, '2026-07-29 07:42:51'),
(307, 1, 447, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was finally received at Audit. Physical receiver: WADWADW.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:55', NULL, '2026-07-29 07:42:53'),
(308, 9, 448, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was received at Audit. Physical receiver: WADWADW.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:42:58', NULL, '2026-07-29 07:42:55'),
(309, 1, 449, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000050', 'ArgentSphere Notification\n\nTCKT-000050 was received at Audit. Physical receiver: WADWADW.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:00', NULL, '2026-07-29 07:42:58'),
(310, 9, 450, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:19', NULL, '2026-07-29 07:43:17'),
(311, 1, 451, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:21', NULL, '2026-07-29 07:43:19'),
(312, 12, 452, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:44', NULL, '2026-07-29 07:43:42'),
(313, 1, 453, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:46', NULL, '2026-07-29 07:43:44'),
(314, 1, 455, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:48', NULL, '2026-07-29 07:43:46'),
(315, 1, 457, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 has been forwarded by Admin Receiving and is ready for final receipt at Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:56', NULL, '2026-07-29 07:43:54'),
(316, 12, 458, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:43:58', NULL, '2026-07-29 07:43:56'),
(317, 1, 459, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:00', NULL, '2026-07-29 07:43:58'),
(318, 12, 460, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was finally received at Audit. Physical receiver: admin carl.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:09', NULL, '2026-07-29 07:44:07'),
(319, 1, 461, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was finally received at Audit. Physical receiver: admin carl.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:11', NULL, '2026-07-29 07:44:09'),
(320, 9, 462, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was received at Audit. Physical receiver: admin carl.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:13', NULL, '2026-07-29 07:44:11'),
(321, 1, 463, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000051', 'ArgentSphere Notification\n\nTCKT-000051 was received at Audit. Physical receiver: admin carl.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:15', NULL, '2026-07-29 07:44:13'),
(322, 9, 464, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:33', NULL, '2026-07-29 07:44:31'),
(323, 1, 465, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:35', NULL, '2026-07-29 07:44:33'),
(324, 12, 466, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Opened and checked by receiving team.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:46', NULL, '2026-07-29 07:44:44'),
(325, 1, 467, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Opened and checked by receiving team.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:48', NULL, '2026-07-29 07:44:46'),
(326, 1, 469, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was physically received by Admin Receiving. Item/Pouch check: Opened and checked by receiving team. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:50', NULL, '2026-07-29 07:44:48'),
(327, 1, 471, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 has been forwarded by Admin Receiving and is ready for final receipt at Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:57', NULL, '2026-07-29 07:44:55'),
(328, 12, 472, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:44:59', NULL, '2026-07-29 07:44:57'),
(329, 1, 473, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nTCKT-000047 was forwarded by Admin Receiving to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:01', NULL, '2026-07-29 07:44:59'),
(330, 9, 474, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was created for Billing & Collection from Kina. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:32', NULL, '2026-07-29 07:45:30'),
(331, 1, 475, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was created for Billing & Collection from Kina. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:34', NULL, '2026-07-29 07:45:32'),
(332, 24, 476, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:55', NULL, '2026-07-29 07:45:53'),
(333, 1, 477, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:57', NULL, '2026-07-29 07:45:55'),
(334, 9, 478, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:45:59', NULL, '2026-07-29 07:45:57'),
(335, 9, 480, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 is now in transit from Kina to Admin Receiving. Final destination: Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:46:14', NULL, '2026-07-29 07:46:12'),
(336, 1, 481, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 is now in transit from Kina to Admin Receiving. Final destination: Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:46:16', NULL, '2026-07-29 07:46:14'),
(337, 24, 482, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000053', 'ArgentSphere Notification\n\nTCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:46:47', NULL, '2026-07-29 07:46:45'),
(338, 1, 483, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000053', 'ArgentSphere Notification\n\nTCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:46:49', NULL, '2026-07-29 07:46:47'),
(339, 9, 484, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000053', 'ArgentSphere Notification\n\nTCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 15:46:51', NULL, '2026-07-29 07:46:49'),
(340, 9, 486, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000025', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000025 missed its resolution deadline of Jul 29, 2026 10:06 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:06:40', NULL, '2026-07-29 08:06:38'),
(341, 1, 487, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000025', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000025 missed its resolution deadline of Jul 29, 2026 10:06 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:06:42', NULL, '2026-07-29 08:06:40'),
(342, 9, 488, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000025', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000025 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:06:44', NULL, '2026-07-29 08:06:42'),
(343, 1, 489, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000025', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000025 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:06:46', NULL, '2026-07-29 08:06:44'),
(344, 24, 490, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:08', NULL, '2026-07-29 08:07:06'),
(345, 1, 491, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:10', NULL, '2026-07-29 08:07:08'),
(346, 9, 492, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:12', NULL, '2026-07-29 08:07:10'),
(347, 24, 494, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:45', NULL, '2026-07-29 08:07:43'),
(348, 1, 495, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:47', NULL, '2026-07-29 08:07:45'),
(349, 9, 496, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:07:49', NULL, '2026-07-29 08:07:47'),
(350, 24, 498, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:06', NULL, '2026-07-29 08:09:04'),
(351, 1, 499, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:08', NULL, '2026-07-29 08:09:06'),
(352, 9, 500, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:10', NULL, '2026-07-29 08:09:08'),
(353, 24, 502, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:21', NULL, '2026-07-29 08:09:19'),
(354, 1, 503, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:23', NULL, '2026-07-29 08:09:21'),
(355, 9, 504, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000056', 'ArgentSphere Notification\n\nTCKT-000056 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:25', NULL, '2026-07-29 08:09:23'),
(356, 24, 506, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:57', NULL, '2026-07-29 08:09:55'),
(357, 1, 507, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:09:59', NULL, '2026-07-29 08:09:57'),
(358, 1, 509, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:10:02', NULL, '2026-07-29 08:09:59'),
(359, 24, 510, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:13:46', NULL, '2026-07-29 08:13:44'),
(360, 1, 511, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:13:48', NULL, '2026-07-29 08:13:46'),
(361, 9, 512, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000055', 'ArgentSphere Notification\n\nTCKT-000055 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:13:50', NULL, '2026-07-29 08:13:48'),
(362, 24, 514, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:13:57', NULL, '2026-07-29 08:13:55'),
(363, 1, 515, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:00', NULL, '2026-07-29 08:13:58'),
(364, 9, 516, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000054', 'ArgentSphere Notification\n\nTCKT-000054 was marked as resolved under TCKT-000052.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:02', NULL, '2026-07-29 08:14:00'),
(365, 24, 518, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000057', 'ArgentSphere Notification\n\nTCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:25', NULL, '2026-07-29 08:14:23'),
(366, 1, 519, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000057', 'ArgentSphere Notification\n\nTCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:27', NULL, '2026-07-29 08:14:25'),
(367, 9, 520, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000057', 'ArgentSphere Notification\n\nTCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:29', NULL, '2026-07-29 08:14:27'),
(368, 24, 522, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000058', 'ArgentSphere Notification\n\nTCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:54', NULL, '2026-07-29 08:14:52'),
(369, 1, 523, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000058', 'ArgentSphere Notification\n\nTCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:56', NULL, '2026-07-29 08:14:54'),
(370, 9, 524, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000058', 'ArgentSphere Notification\n\nTCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:14:58', NULL, '2026-07-29 08:14:56'),
(371, 1, 526, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000024', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000024 remains overdue after its resolution deadline of Jul 29, 2026 9:22 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:46:28', NULL, '2026-07-29 08:46:26'),
(372, 12, 527, 'gale.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000026', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000026 missed its resolution deadline of Jul 29, 2026 10:20 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:46:30', NULL, '2026-07-29 08:46:28'),
(373, 1, 528, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000026', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000026 missed its resolution deadline of Jul 29, 2026 10:20 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:46:32', NULL, '2026-07-29 08:46:30'),
(374, 8, 529, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000028', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000028 missed its resolution deadline of Jul 29, 2026 10:29 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:46:34', NULL, '2026-07-29 08:46:32'),
(375, 1, 530, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000028', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000028 missed its resolution deadline of Jul 29, 2026 10:29 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:46:36', NULL, '2026-07-29 08:46:34'),
(376, 9, 531, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000047 from BRANCH STAFF GALE: wadwdwadwa wadwadwadwa awdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:54:44', NULL, '2026-07-29 08:54:42'),
(377, 1, 532, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000047', 'ArgentSphere Notification\n\nNew discussion comment on TCKT-000047 from BRANCH STAFF GALE: wadwdwadwa wadwadwadwa awdawdawd\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-29 16:54:46', NULL, '2026-07-29 08:54:44'),
(378, 1, 534, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000002', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:45:51', NULL, '2026-07-29 23:45:49'),
(379, 1, 535, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000003', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:45:53', NULL, '2026-07-29 23:45:51'),
(380, 1, 536, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000004', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:45:55', NULL, '2026-07-29 23:45:53'),
(381, 1, 537, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000005', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:45:57', NULL, '2026-07-29 23:45:55'),
(382, 1, 539, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000006', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:00', NULL, '2026-07-29 23:45:58'),
(383, 12, 540, 'gale.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000007', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:02', NULL, '2026-07-29 23:46:00'),
(384, 1, 541, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000007', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:04', NULL, '2026-07-29 23:46:02'),
(385, 12, 542, 'gale.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000008', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:06', NULL, '2026-07-29 23:46:04'),
(386, 1, 543, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000008', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:08', NULL, '2026-07-29 23:46:06'),
(387, 1, 544, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000009', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:10', NULL, '2026-07-29 23:46:08'),
(388, 12, 545, 'gale.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000012', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:13', NULL, '2026-07-29 23:46:10'),
(389, 1, 546, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000012', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:15', NULL, '2026-07-29 23:46:13'),
(390, 8, 547, 'noma.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000013', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:17', NULL, '2026-07-29 23:46:15'),
(391, 1, 548, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000013', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:19', NULL, '2026-07-29 23:46:17'),
(392, 9, 549, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000014', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:21', NULL, '2026-07-29 23:46:19'),
(393, 1, 550, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000014', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:23', NULL, '2026-07-29 23:46:21'),
(394, 1, 551, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000016', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:25', NULL, '2026-07-29 23:46:23'),
(395, 1, 553, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000018', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:27', NULL, '2026-07-29 23:46:25'),
(396, 9, 554, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000021', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:29', NULL, '2026-07-29 23:46:27'),
(397, 1, 555, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000021', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:31', NULL, '2026-07-29 23:46:29'),
(398, 1, 557, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000023', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:33', NULL, '2026-07-29 23:46:31'),
(399, 9, 558, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000041', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000041 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:35', NULL, '2026-07-29 23:46:33'),
(400, 1, 559, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000041', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000041 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:37', NULL, '2026-07-29 23:46:35'),
(401, 19, 560, 'misstaff03.silverworks@gmail.com', 'Overdue SLA Reminder - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA reminder: Service ticket SRV-20260728-2299 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:39', NULL, '2026-07-29 23:46:37'),
(402, 1, 561, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - SRV-20260728-2299', 'ArgentSphere Notification\n\nSLA reminder: Service ticket SRV-20260728-2299 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:41', NULL, '2026-07-29 23:46:39'),
(403, 9, 562, 'admin.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000024', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000024 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:43', NULL, '2026-07-29 23:46:41');
INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(404, 1, 563, 'mis.silverworks@gmail.com', 'Overdue SLA Reminder - TCKT-000024', 'ArgentSphere Notification\n\nSLA reminder: Delivery ticket TCKT-000024 remains overdue for resolution.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:45', NULL, '2026-07-29 23:46:43'),
(405, 1, 564, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000025', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000025 remains overdue after its resolution deadline of Jul 29, 2026 10:06 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:47', NULL, '2026-07-29 23:46:45'),
(406, 1, 565, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000026', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000026 remains overdue after its resolution deadline of Jul 29, 2026 10:20 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:49', NULL, '2026-07-29 23:46:47'),
(407, 8, 566, 'noma.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000028', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000028 remains overdue after its resolution deadline of Jul 29, 2026 10:29 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:51', NULL, '2026-07-29 23:46:49'),
(408, 1, 567, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000028', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000028 remains overdue after its resolution deadline of Jul 29, 2026 10:29 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:53', NULL, '2026-07-29 23:46:51'),
(409, 9, 568, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000030', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000030 missed its resolution deadline of Jul 29, 2026 11:30 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:55', NULL, '2026-07-29 23:46:53'),
(410, 1, 569, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000030', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000030 missed its resolution deadline of Jul 29, 2026 11:30 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:46:58', NULL, '2026-07-29 23:46:55'),
(411, 1, 570, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000030', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000030 remains overdue after its resolution deadline of Jul 29, 2026 11:30 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:00', NULL, '2026-07-29 23:46:58'),
(412, 9, 571, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000031', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000031 missed its resolution deadline of Jul 29, 2026 11:32 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:02', NULL, '2026-07-29 23:47:00'),
(413, 1, 572, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000031', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000031 missed its resolution deadline of Jul 29, 2026 11:32 AM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:04', NULL, '2026-07-29 23:47:02'),
(414, 1, 573, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000031', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000031 remains overdue after its resolution deadline of Jul 29, 2026 11:32 AM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:06', NULL, '2026-07-29 23:47:04'),
(415, 8, 574, 'noma.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its resolution deadline of Jul 29, 2026 12:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:08', NULL, '2026-07-29 23:47:06'),
(416, 1, 575, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000032', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000032 missed its resolution deadline of Jul 29, 2026 12:04 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:10', NULL, '2026-07-29 23:47:08'),
(417, 8, 576, 'noma.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000032', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000032 remains overdue after its resolution deadline of Jul 29, 2026 12:04 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:12', NULL, '2026-07-29 23:47:10'),
(418, 1, 577, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000032', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000032 remains overdue after its resolution deadline of Jul 29, 2026 12:04 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:14', NULL, '2026-07-29 23:47:12'),
(419, 9, 578, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000034', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000034 missed its resolution deadline of Jul 29, 2026 5:10 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:16', NULL, '2026-07-29 23:47:14'),
(420, 1, 579, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000034', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000034 missed its resolution deadline of Jul 29, 2026 5:10 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:18', NULL, '2026-07-29 23:47:16'),
(421, 1, 580, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000034', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000034 remains overdue after its resolution deadline of Jul 29, 2026 5:10 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:20', NULL, '2026-07-29 23:47:18'),
(422, 25, 581, 'branchtransfer.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000035', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000035 missed its resolution deadline of Jul 29, 2026 5:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:22', NULL, '2026-07-29 23:47:20'),
(423, 1, 582, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000035', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000035 missed its resolution deadline of Jul 29, 2026 5:40 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:24', NULL, '2026-07-29 23:47:22'),
(424, 1, 583, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000035', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000035 remains overdue after its resolution deadline of Jul 29, 2026 5:40 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:26', NULL, '2026-07-29 23:47:24'),
(425, 9, 584, 'admin.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000037', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000037 missed its resolution deadline of Jul 29, 2026 6:26 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:28', NULL, '2026-07-29 23:47:26'),
(426, 1, 585, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000037', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000037 missed its resolution deadline of Jul 29, 2026 6:26 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:30', NULL, '2026-07-29 23:47:28'),
(427, 1, 586, 'mis.silverworks@gmail.com', 'SLA Supervisor Escalation - TCKT-000037', 'ArgentSphere Notification\n\nSLA escalation: Delivery ticket TCKT-000037 remains overdue after its resolution deadline of Jul 29, 2026 6:26 PM. Supervisor review is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:32', NULL, '2026-07-29 23:47:30'),
(428, 21, 587, 'stockmanagement.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000044', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000044 missed its first response deadline of Jul 29, 2026 3:02 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:34', NULL, '2026-07-29 23:47:32'),
(429, 1, 588, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000044', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000044 missed its first response deadline of Jul 29, 2026 3:02 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:36', NULL, '2026-07-29 23:47:34'),
(430, 12, 589, 'gale.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000046', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000046 missed its first response deadline of Jul 29, 2026 3:56 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:38', NULL, '2026-07-29 23:47:36'),
(431, 1, 590, 'mis.silverworks@gmail.com', 'SLA Breach Alert - TCKT-000046', 'ArgentSphere Notification\n\nSLA breach: Delivery ticket TCKT-000046 missed its first response deadline of Jul 29, 2026 3:56 PM. Immediate action is required.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:47:40', NULL, '2026-07-29 23:47:38'),
(432, 12, 591, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:59:53', NULL, '2026-07-29 23:59:51'),
(433, 1, 592, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:59:55', NULL, '2026-07-29 23:59:53'),
(434, 9, 593, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 07:59:57', NULL, '2026-07-29 23:59:55'),
(435, 9, 595, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:00:08', NULL, '2026-07-30 00:00:06'),
(436, 1, 596, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 is now in transit from Gale to Admin Receiving. Final destination: Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:00:10', NULL, '2026-07-30 00:00:08'),
(437, 12, 597, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to DRIVER-GILBERT.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:00:27', NULL, '2026-07-30 00:00:25'),
(438, 1, 598, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to DRIVER-GILBERT.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:00:29', NULL, '2026-07-30 00:00:27'),
(439, 9, 599, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 delivery method was updated to DRIVER-GILBERT.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:00:31', NULL, '2026-07-30 00:00:29'),
(440, 24, 601, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 item/pouch check was updated by Admin Receiving: Arrived open or seal damaged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:07:07', NULL, '2026-07-30 00:07:05'),
(441, 1, 602, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 item/pouch check was updated by Admin Receiving: Arrived open or seal damaged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:07:09', NULL, '2026-07-30 00:07:07'),
(442, 1, 605, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 has been forwarded by Admin Receiving and is ready for final receipt at Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:07:55', NULL, '2026-07-30 00:07:53'),
(443, 24, 606, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was forwarded by Admin Receiving to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:07:57', NULL, '2026-07-30 00:07:55'),
(444, 1, 607, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000052', 'ArgentSphere Notification\n\nTCKT-000052 was forwarded by Admin Receiving to Billing & Collection.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:07:59', NULL, '2026-07-30 00:07:57'),
(445, 12, 608, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 was physically received by Admin Receiving. Physical receiver: wadawd. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:10:03', NULL, '2026-07-30 00:10:01'),
(446, 1, 609, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 was physically received by Admin Receiving. Physical receiver: wadawd. Item/Pouch check: Received sealed / unopened.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:10:05', NULL, '2026-07-30 00:10:03'),
(447, 1, 611, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000046', 'ArgentSphere Notification\n\nTCKT-000046 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:10:07', NULL, '2026-07-30 00:10:05'),
(448, 19, 612, 'misstaff03.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-2277', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260730-2277 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:14:27', NULL, '2026-07-30 00:14:25'),
(449, 1, 613, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-2277', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260730-2277 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:14:29', NULL, '2026-07-30 00:14:27'),
(450, 19, 614, 'misstaff03.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260730-0712', 'ArgentSphere Notification\n\nNew Department Service ticket SRV-20260730-0712 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:15:13', NULL, '2026-07-30 00:15:11'),
(451, 1, 615, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260730-0712', 'ArgentSphere Notification\n\nNew Department Service ticket SRV-20260730-0712 was submitted to MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:15:15', NULL, '2026-07-30 00:15:13'),
(452, 1, 617, 'mis.silverworks@gmail.com', 'SLA Warning - TCKT-000040', 'ArgentSphere Notification\n\nSLA warning: Delivery ticket TCKT-000040 is approaching its resolution deadline on Jul 30, 2026 2:13 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 08:18:13', NULL, '2026-07-30 00:18:11'),
(453, 25, 618, 'branchtransfer.silverworks@gmail.com', 'SLA Warning - REQ-20260728-8499', 'ArgentSphere Notification\n\nSLA warning: Request ticket REQ-20260728-8499 is approaching its resolution deadline on Jul 30, 2026 2:56 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:00:35', NULL, '2026-07-30 01:00:32'),
(454, 1, 619, 'mis.silverworks@gmail.com', 'SLA Warning - REQ-20260728-8499', 'ArgentSphere Notification\n\nSLA warning: Request ticket REQ-20260728-8499 is approaching its resolution deadline on Jul 30, 2026 2:56 PM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:00:37', NULL, '2026-07-30 01:00:35'),
(455, 8, 620, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000059', 'ArgentSphere Notification\n\nTCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:16:25', NULL, '2026-07-30 01:16:23'),
(456, 1, 621, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000059', 'ArgentSphere Notification\n\nTCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:16:27', NULL, '2026-07-30 01:16:25'),
(457, 9, 622, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000059', 'ArgentSphere Notification\n\nTCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:16:29', NULL, '2026-07-30 01:16:27'),
(458, 21, 623, 'stockmanagement.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000059', 'ArgentSphere Notification\n\nTCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:16:31', NULL, '2026-07-30 01:16:29'),
(459, 8, 624, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:17:23', NULL, '2026-07-30 01:17:21'),
(460, 1, 625, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:17:25', NULL, '2026-07-30 01:17:23'),
(461, 9, 626, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:17:28', NULL, '2026-07-30 01:17:25'),
(462, 21, 627, 'stockmanagement.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000034', 'ArgentSphere Notification\n\nTCKT-000034 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 09:17:30', NULL, '2026-07-30 01:17:28'),
(463, 9, 628, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000060', 'ArgentSphere Notification\n\nTCKT-000060 was created for Billing & Collection from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 10:35:09', NULL, '2026-07-30 02:35:07'),
(464, 1, 629, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000060', 'ArgentSphere Notification\n\nTCKT-000060 was created for Billing & Collection from Gale. Awaiting branch dispatch to Admin Receiving.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 10:35:11', NULL, '2026-07-30 02:35:09'),
(465, 12, 630, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000060', 'ArgentSphere Notification\n\nTCKT-000060 delivery method was updated to W EXRESS / DHL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 10:37:27', NULL, '2026-07-30 02:37:25'),
(466, 1, 631, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000060', 'ArgentSphere Notification\n\nTCKT-000060 delivery method was updated to W EXRESS / DHL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 10:37:29', NULL, '2026-07-30 02:37:27'),
(467, 9, 632, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000060', 'ArgentSphere Notification\n\nTCKT-000060 delivery method was updated to W EXRESS / DHL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 10:37:31', NULL, '2026-07-30 02:37:29'),
(468, 12, 634, 'gale.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:04:48', NULL, '2026-07-30 03:04:46'),
(469, 1, 635, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:04:50', NULL, '2026-07-30 03:04:48'),
(470, 12, 636, 'gale.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:07:22', NULL, '2026-07-30 03:07:20'),
(471, 1, 637, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:07:24', NULL, '2026-07-30 03:07:22'),
(472, 8, 638, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was created for hub drop-off from Gale to Ango. The hub will confirm when the item arrives.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:10:07', NULL, '2026-07-30 03:10:05'),
(473, 1, 639, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was created for hub drop-off from Gale to Ango. The hub will confirm when the item arrives.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:10:09', NULL, '2026-07-30 03:10:07'),
(474, 22, 640, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:10:11', NULL, '2026-07-30 03:10:09'),
(475, 1, 641, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:10:13', NULL, '2026-07-30 03:10:11'),
(476, 1, 642, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:11:58', NULL, '2026-07-30 03:11:56'),
(477, 12, 643, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:18:49', NULL, '2026-07-30 03:18:47'),
(478, 1, 644, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:18:51', NULL, '2026-07-30 03:18:49'),
(479, 22, 645, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:18:53', NULL, '2026-07-30 03:18:51'),
(480, 8, 646, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is now in transit from Gale to your hub. Final destination: Ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:19:04', NULL, '2026-07-30 03:19:02'),
(481, 1, 647, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is now in transit from Gale to your hub. Final destination: Ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:19:06', NULL, '2026-07-30 03:19:04'),
(482, 22, 648, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:19:08', NULL, '2026-07-30 03:19:06'),
(483, 1, 649, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:19:10', NULL, '2026-07-30 03:19:08'),
(484, 12, 650, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was received at Noma Hub by efefefefes. It is now waiting for pickup by Ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:20:17', NULL, '2026-07-30 03:20:15'),
(485, 1, 651, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was received at Noma Hub by efefefefes. It is now waiting for pickup by Ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:20:19', NULL, '2026-07-30 03:20:17'),
(486, 22, 652, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is ready for pickup at Noma Hub. Assign a staff member from your branch and record the pickup in the ticket.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:20:21', NULL, '2026-07-30 03:20:19'),
(487, 1, 653, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 is ready for pickup at Noma Hub. Assign a staff member from your branch and record the pickup in the ticket.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:20:23', NULL, '2026-07-30 03:20:21'),
(488, 1, 654, 'mis.silverworks@gmail.com', 'Password Change Security Alert', 'ArgentSphere Notification\n\nSecurity notice: ANGO (@ango) from Ango completed the required password change at Jul 30, 2026 5:23 AM.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:23:10', NULL, '2026-07-30 03:23:08'),
(489, 12, 655, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was picked up from Noma Hub by Ango. Assigned staff: branch ango staff ace.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:08', NULL, '2026-07-30 03:26:06'),
(490, 1, 656, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was picked up from Noma Hub by Ango. Assigned staff: branch ango staff ace.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:10', NULL, '2026-07-30 03:26:08'),
(491, 8, 657, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was collected by Ango. Assigned pickup staff: branch ango staff ace.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:12', NULL, '2026-07-30 03:26:10'),
(492, 1, 658, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000061', 'ArgentSphere Notification\n\nTCKT-000061 was collected by Ango. Assigned pickup staff: branch ango staff ace.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:15', NULL, '2026-07-30 03:26:12'),
(493, 12, 659, 'gale.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:57', NULL, '2026-07-30 03:26:55'),
(494, 1, 660, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from ango.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:26:59', NULL, '2026-07-30 03:26:57'),
(495, 8, 661, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 was created for hub drop-off from Ango to Gale. The hub will confirm when the item arrives.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:39:51', NULL, '2026-07-30 03:39:49'),
(496, 1, 662, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 was created for hub drop-off from Ango to Gale. The hub will confirm when the item arrives.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:39:53', NULL, '2026-07-30 03:39:51'),
(497, 12, 663, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:39:55', NULL, '2026-07-30 03:39:53'),
(498, 1, 664, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 11:39:57', NULL, '2026-07-30 03:39:55'),
(499, 1, 666, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nMIS left the chat group “awdwadaweaw”.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:21:08', NULL, '2026-07-30 04:21:05'),
(500, 8, 667, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nMIS left the chat group “awdwadaweaw”.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:21:10', NULL, '2026-07-30 04:21:08'),
(501, 8, 668, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:30', NULL, '2026-07-30 04:22:28'),
(502, 1, 669, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:32', NULL, '2026-07-30 04:22:30'),
(503, 12, 670, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:34', NULL, '2026-07-30 04:22:32');
INSERT INTO `email_notification_queue` (`id`, `user_id`, `notification_id`, `email`, `subject`, `message`, `status`, `attempts`, `last_error`, `last_attempt_at`, `sent_at`, `created_at`) VALUES
(504, 1, 671, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:36', NULL, '2026-07-30 04:22:34'),
(505, 8, 672, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Kina.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:39', NULL, '2026-07-30 04:22:37'),
(506, 1, 673, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Kina.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:41', NULL, '2026-07-30 04:22:39'),
(507, 24, 674, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:43', NULL, '2026-07-30 04:22:41'),
(508, 1, 675, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:45', NULL, '2026-07-30 04:22:43'),
(509, 8, 676, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:47', NULL, '2026-07-30 04:22:45'),
(510, 1, 677, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:49', NULL, '2026-07-30 04:22:47'),
(511, 23, 678, 'main.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:51', NULL, '2026-07-30 04:22:49'),
(512, 1, 679, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:53', NULL, '2026-07-30 04:22:51'),
(513, 8, 680, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:55', NULL, '2026-07-30 04:22:53'),
(514, 1, 681, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:57', NULL, '2026-07-30 04:22:55'),
(515, 1, 683, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:22:59', NULL, '2026-07-30 04:22:57'),
(516, 22, 684, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:24:10', NULL, '2026-07-30 04:24:08'),
(517, 1, 685, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:24:12', NULL, '2026-07-30 04:24:10'),
(518, 12, 686, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:24:14', NULL, '2026-07-30 04:24:12'),
(519, 22, 687, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:24:32', NULL, '2026-07-30 04:24:30'),
(520, 1, 688, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:24:34', NULL, '2026-07-30 04:24:32'),
(521, 22, 690, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:09', NULL, '2026-07-30 04:25:07'),
(522, 1, 691, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:12', NULL, '2026-07-30 04:25:09'),
(523, 23, 692, 'main.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 delivery method was updated to SC / BS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:14', NULL, '2026-07-30 04:25:12'),
(524, 22, 693, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:26', NULL, '2026-07-30 04:25:24'),
(525, 1, 694, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:28', NULL, '2026-07-30 04:25:26'),
(526, 24, 695, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 delivery method was updated to ADMIN.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:25:30', NULL, '2026-07-30 04:25:28'),
(527, 22, 696, 'ango.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:43', NULL, '2026-07-30 04:28:41'),
(528, 1, 697, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:45', NULL, '2026-07-30 04:28:43'),
(529, 12, 698, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 delivery method was updated to ADL.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:47', NULL, '2026-07-30 04:28:45'),
(530, 8, 699, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 is now in transit from Ango to your hub. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:54', NULL, '2026-07-30 04:28:52'),
(531, 1, 700, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 is now in transit from Ango to your hub. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:56', NULL, '2026-07-30 04:28:54'),
(532, 12, 701, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:28:58', NULL, '2026-07-30 04:28:56'),
(533, 1, 702, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000062', 'ArgentSphere Notification\n\nTCKT-000062 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:00', NULL, '2026-07-30 04:28:58'),
(534, 8, 703, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 is now in transit from Ango to your hub. Final destination: Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:12', NULL, '2026-07-30 04:29:10'),
(535, 1, 704, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 is now in transit from Ango to your hub. Final destination: Man2.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:14', NULL, '2026-07-30 04:29:12'),
(536, 1, 706, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000066', 'ArgentSphere Notification\n\nTCKT-000066 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:16', NULL, '2026-07-30 04:29:14'),
(537, 8, 707, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is now in transit from Ango to your hub. Final destination: Man.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:27', NULL, '2026-07-30 04:29:25'),
(538, 1, 708, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is now in transit from Ango to your hub. Final destination: Man.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:30', NULL, '2026-07-30 04:29:28'),
(539, 23, 709, 'main.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:32', NULL, '2026-07-30 04:29:30'),
(540, 1, 710, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000065', 'ArgentSphere Notification\n\nTCKT-000065 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:34', NULL, '2026-07-30 04:29:32'),
(541, 8, 711, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is now in transit from Ango to your hub. Final destination: Kina.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:44', NULL, '2026-07-30 04:29:42'),
(542, 1, 712, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is now in transit from Ango to your hub. Final destination: Kina.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:46', NULL, '2026-07-30 04:29:44'),
(543, 24, 713, 'kina.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:48', NULL, '2026-07-30 04:29:46'),
(544, 1, 714, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000064', 'ArgentSphere Notification\n\nTCKT-000064 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:29:50', NULL, '2026-07-30 04:29:48'),
(545, 8, 715, 'noma.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is now in transit from Ango to your hub. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:30:05', NULL, '2026-07-30 04:30:03'),
(546, 1, 716, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is now in transit from Ango to your hub. Final destination: Gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:30:07', NULL, '2026-07-30 04:30:05'),
(547, 12, 717, 'gale.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:30:09', NULL, '2026-07-30 04:30:07'),
(548, 1, 718, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - TCKT-000063', 'ArgentSphere Notification\n\nTCKT-000063 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:30:11', NULL, '2026-07-30 04:30:09'),
(549, 8, 719, 'noma.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:38:29', NULL, '2026-07-30 04:38:27'),
(550, 1, 720, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from MIS.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 12:38:31', NULL, '2026-07-30 04:38:29'),
(551, 22, 721, 'ango.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 13:12:30', NULL, '2026-07-30 05:12:28'),
(552, 1, 722, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nNew chat message from gale.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 13:12:32', NULL, '2026-07-30 05:12:30'),
(553, 9, 723, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260730-0712', 'ArgentSphere Notification\n\nNew comment on SRV-20260730-0712 from MIS ADMIN EDISON.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 13:54:19', NULL, '2026-07-30 05:54:17'),
(554, 1, 724, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - SRV-20260730-0712', 'ArgentSphere Notification\n\nNew comment on SRV-20260730-0712 from MIS ADMIN EDISON.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 13:54:21', NULL, '2026-07-30 05:54:19'),
(555, 1, 726, 'mis.silverworks@gmail.com', 'ArgentSphere Notification', 'ArgentSphere Notification\n\nnoma left the chat group “awdwadaweaw”.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 14:20:38', NULL, '2026-07-30 06:20:36'),
(556, 9, 727, 'admin.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260730-3590 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:19:46', NULL, '2026-07-30 07:19:44'),
(557, 1, 728, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nNew Request ticket REQ-20260730-3590 was submitted to Admin.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:19:48', NULL, '2026-07-30 07:19:46'),
(558, 1, 729, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nREQ-20260730-3590 status changed to Acknowledged.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:20:13', NULL, '2026-07-30 07:20:11'),
(559, 1, 730, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nREQ-20260730-3590 status changed to In Progress.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:20:23', NULL, '2026-07-30 07:20:21'),
(560, 1, 731, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nREQ-20260730-3590 status changed to Waiting for Requester.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:20:35', NULL, '2026-07-30 07:20:33'),
(561, 1, 732, 'mis.silverworks@gmail.com', 'ArgentSphere Notification - REQ-20260730-3590', 'ArgentSphere Notification\n\nREQ-20260730-3590 status changed to Completed.\n\nSign in to ArgentSphere to review the complete record.\n\nThis is an automated notification. Do not send passwords through email or public chat.', 'failed', 1, 'PHP mail() returned false. Configure SMTP/sendmail on the server.', '2026-07-30 15:20:43', NULL, '2026-07-30 07:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `logie_messages`
--

CREATE TABLE `logie_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `role` varchar(12) NOT NULL,
  `content` mediumtext NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logie_messages`
--

INSERT INTO `logie_messages` (`id`, `user_id`, `role`, `content`, `created_at`) VALUES
(2, 1, 'user', 'HI', '2026-07-30 09:27:07'),
(4, 1, 'user', 'HI', '2026-07-30 09:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `logie_settings`
--

CREATE TABLE `logie_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `assistant_name` varchar(50) NOT NULL DEFAULT 'Logie',
  `ollama_url` varchar(255) NOT NULL DEFAULT 'http://127.0.0.1:11434',
  `api_key` varchar(255) NOT NULL DEFAULT '',
  `model` varchar(100) NOT NULL DEFAULT 'claude-sonnet-5',
  `welcome_message` varchar(500) NOT NULL DEFAULT 'Hi, I''m Logie — your ArgentSphere assistant. Ask me about deliveries, requests, services, or how to use the system.',
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logie_settings`
--

INSERT INTO `logie_settings` (`id`, `is_enabled`, `assistant_name`, `ollama_url`, `api_key`, `model`, `welcome_message`, `updated_by`, `updated_at`) VALUES
(1, 0, 'LOGIE', 'http://127.0.0.1:11434', '', 'llama3.2:3b', 'Hi, I\'m Logie — your ArgentSphere assistant. Ask me about deliveries, requests, services, or how to use the system.', 1, '2026-07-30 09:55:32');

-- --------------------------------------------------------

--
-- Table structure for table `mis_recovery_attempts`
--

CREATE TABLE `mis_recovery_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(80) NOT NULL DEFAULT '',
  `ip_address` varchar(45) NOT NULL DEFAULT '',
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mis_recovery_keys`
--

CREATE TABLE `mis_recovery_keys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `key_hash` varchar(255) NOT NULL,
  `key_hint` varchar(20) NOT NULL DEFAULT '',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `used_at` datetime DEFAULT NULL,
  `used_ip` varchar(45) DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mis_recovery_keys`
--

INSERT INTO `mis_recovery_keys` (`id`, `user_id`, `key_hash`, `key_hint`, `is_active`, `created_by`, `created_at`, `used_at`, `used_ip`, `revoked_at`) VALUES
(1, 1, '$2y$10$HGJ7oXeFd1jd8x1zvZkpVOSBpOiP3thFHWnwdCghCGs7kVzsyjg3W', '581C-A6E7', 1, 1, '2026-07-27 09:08:11', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `related_user_id` int(11) DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'ticket_update',
  `message` varchar(500) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `ticket_id`, `related_user_id`, `type`, `message`, `is_read`, `created_at`, `read_at`) VALUES
(1, 9, 19, NULL, 'ticket_update', 'TCKT-000019 was created by Gale for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 1, '2026-07-24 07:27:00', '2026-07-24 15:31:21'),
(2, 9, 19, NULL, 'ticket_update', 'TCKT-000019 from Gale is now in transit to Admin Receiving for Billing & Collection.', 1, '2026-07-24 07:28:06', '2026-07-24 15:31:21'),
(3, 12, 19, NULL, 'ticket_update', 'TCKT-000019 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 1, '2026-07-24 07:29:36', '2026-07-24 15:38:25'),
(4, 7, 19, NULL, 'ticket_update', 'TCKT-000019 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 1, '2026-07-24 07:30:43', '2026-07-24 15:56:13'),
(5, 12, 19, NULL, 'ticket_update', 'TCKT-000019 was forwarded by Admin Receiving to Billing & Collection.', 1, '2026-07-24 07:30:43', '2026-07-24 15:38:21'),
(6, 12, 19, NULL, 'ticket_update', 'TCKT-000019 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 1, '2026-07-24 07:33:00', '2026-07-24 15:38:16'),
(7, 9, 19, NULL, 'ticket_update', 'TCKT-000019 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-24 07:33:00', NULL),
(8, 9, 20, NULL, 'ticket_update', 'TCKT-000020 was created by Gale for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-24 07:37:57', NULL),
(9, 9, 20, NULL, 'ticket_update', 'TCKT-000020 from Gale is now in transit to Admin Receiving for Audit.', 0, '2026-07-24 07:38:07', NULL),
(10, 12, 20, NULL, 'ticket_update', 'TCKT-000020 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Audit.', 0, '2026-07-24 07:41:15', NULL),
(11, 10, 20, NULL, 'ticket_update', 'TCKT-000020 has been forwarded by Admin Receiving and is ready for receipt by Audit.', 0, '2026-07-24 07:42:19', NULL),
(12, 12, 20, NULL, 'ticket_update', 'TCKT-000020 was forwarded by Admin Receiving to Audit.', 0, '2026-07-24 07:42:19', NULL),
(13, 12, 20, NULL, 'ticket_update', 'TCKT-000020 was finally received by Audit. Physical receiver: audit rosella.', 0, '2026-07-24 07:43:56', NULL),
(14, 9, 20, NULL, 'ticket_update', 'TCKT-000020 was received by Audit. Physical receiver: audit rosella.', 1, '2026-07-24 07:43:56', '2026-07-24 15:51:14'),
(15, 9, 21, NULL, 'ticket_update', 'TCKT-000021 was created by Noma for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-24 07:46:56', NULL),
(16, 9, 21, NULL, 'ticket_update', 'TCKT-000021 from Noma is now in transit to Admin Receiving for Billing & Collection.', 1, '2026-07-24 07:47:35', '2026-07-24 15:51:22'),
(17, 9, 22, NULL, 'ticket_update', 'TCKT-000022 was created by Noma for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-24 07:52:29', NULL),
(18, 9, 22, NULL, 'ticket_update', 'TCKT-000022 from Noma is now in transit to Admin Receiving for Billing & Collection.', 1, '2026-07-24 07:52:46', '2026-07-24 15:53:11'),
(19, 8, 22, NULL, 'ticket_update', 'TCKT-000022 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 1, '2026-07-24 07:53:48', '2026-07-24 15:54:52'),
(20, 7, 22, NULL, 'ticket_update', 'TCKT-000022 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 1, '2026-07-24 07:57:00', '2026-07-24 15:57:17'),
(21, 8, 22, NULL, 'ticket_update', 'TCKT-000022 was forwarded by Admin Receiving to Billing & Collection.', 1, '2026-07-24 07:57:00', '2026-07-24 15:59:05'),
(22, 8, 22, NULL, 'ticket_update', 'TCKT-000022 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 1, '2026-07-24 07:57:42', '2026-07-24 15:59:00'),
(23, 9, 22, NULL, 'ticket_update', 'TCKT-000022 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-24 07:57:42', NULL),
(24, 9, 24, NULL, 'ticket_update', 'TCKT-000024 was created by Noma for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 01:22:07', NULL),
(25, 9, 24, NULL, 'ticket_update', 'TCKT-000024 from Noma is now in transit to Admin Receiving for Billing & Collection.', 0, '2026-07-27 01:22:18', NULL),
(26, 9, 27, NULL, 'ticket_update', 'TCKT-000027 was created by Noma (ace salva) for Treasury. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 02:23:56', NULL),
(27, 9, 27, NULL, 'ticket_update', 'TCKT-000027 from Noma is now in transit to Admin Receiving for Treasury.', 0, '2026-07-27 02:24:41', NULL),
(28, 8, 27, NULL, 'ticket_update', 'TCKT-000027 was received by Admin Receiving. Physical receiver: awdawd. It will be forwarded to Treasury.', 1, '2026-07-27 02:25:05', '2026-07-27 10:26:48'),
(29, 8, 25, NULL, 'ticket_update', 'TCKT-000025 was received by Admin Receiving. Physical receiver: edawdwa. It will be forwarded to Billing & Collection.', 1, '2026-07-27 02:25:48', '2026-07-27 10:26:52'),
(30, 9, 28, NULL, 'ticket_update', 'TCKT-000028 was created by Noma (awdwadawd) for Production. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 02:29:36', NULL),
(31, 9, 28, NULL, 'ticket_update', 'TCKT-000028 from Noma is now in transit to Admin Receiving for Production.', 0, '2026-07-27 02:30:00', NULL),
(32, 8, 28, NULL, 'ticket_update', 'TCKT-000028 was received by Admin Receiving. Physical receiver: aaaaaaa. It will be forwarded to Production.', 0, '2026-07-27 02:30:20', NULL),
(33, 8, 27, NULL, 'ticket_update', 'TCKT-000027 was forwarded by Admin Receiving to Treasury.', 0, '2026-07-27 02:43:45', NULL),
(34, 8, 28, NULL, 'ticket_update', 'TCKT-000028 was forwarded by Admin Receiving to Production.', 1, '2026-07-27 02:44:10', '2026-07-27 18:21:27'),
(35, 9, 29, NULL, 'ticket_update', 'TCKT-000029 was created by Noma (awdwadwa) for Accounting. Awaiting branch dispatch and Admin receipt.', 1, '2026-07-27 02:49:52', '2026-07-27 11:16:14'),
(36, 9, 30, NULL, 'ticket_update', 'TCKT-000030 was created by Noma (swawd) for Stock Control / Stock Management. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 03:30:11', NULL),
(37, 9, 30, NULL, 'ticket_update', 'TCKT-000030 from Noma is now in transit to Admin Receiving for Stock Control / Stock Management.', 0, '2026-07-27 03:30:41', NULL),
(38, 9, 31, NULL, 'ticket_update', 'TCKT-000031 was created by Noma (AWDWADW) for Online. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 03:32:36', NULL),
(39, 9, 32, NULL, 'ticket_update', 'TCKT-000032 was created by Noma (awdwad) for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 04:04:14', NULL),
(40, 1, 32, NULL, 'archive_request', 'TCKT-000032 has an archive request from Noma by NOMA. Review is required before it can be hidden.', 1, '2026-07-27 04:04:45', '2026-07-27 12:05:20'),
(41, 9, 32, NULL, 'archive_request', 'TCKT-000032 has an archive request from Noma by NOMA. Review is required before it can be hidden.', 1, '2026-07-27 04:04:45', '2026-07-27 12:05:20'),
(42, 1, 32, NULL, 'archive_request', 'TCKT-000032 archive request was cancelled by Noma.', 0, '2026-07-27 04:05:20', NULL),
(43, 9, 32, NULL, 'archive_request', 'TCKT-000032 archive request was cancelled by Noma.', 0, '2026-07-27 04:05:20', NULL),
(44, 1, 31, NULL, 'ticket_comment', 'New discussion comment on TCKT-000031 from NOMA: heee', 0, '2026-07-27 05:32:05', NULL),
(45, 9, 31, NULL, 'ticket_comment', 'New discussion comment on TCKT-000031 from NOMA: heee', 1, '2026-07-27 05:32:05', '2026-07-27 13:33:27'),
(46, 8, 31, NULL, 'ticket_comment', 'New discussion comment on TCKT-000031 from admin: okay kulan po ito', 1, '2026-07-27 05:33:39', '2026-07-27 13:58:08'),
(47, 1, 31, NULL, 'ticket_comment', 'New discussion comment on TCKT-000031 from admin: okay kulan po ito', 1, '2026-07-27 05:33:39', '2026-07-27 14:03:40'),
(48, 9, 31, NULL, 'ticket_update', 'TCKT-000031 from Noma is now in transit to Admin Receiving for Online.', 0, '2026-07-27 05:52:40', NULL),
(49, 7, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(50, 8, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 1, '2026-07-27 06:13:21', '2026-07-27 14:13:37'),
(51, 9, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(52, 10, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(54, 12, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(55, 13, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(56, 16, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(57, 17, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(58, 18, NULL, NULL, 'chat_announcement', 'New announcement from MIS: AWDAWDAD', 0, '2026-07-27 06:13:21', NULL),
(59, 1, 33, NULL, 'archive_request', 'TCKT-000033 has an archive request from Head Office by STAFF ACE SALVA. Review is required before it can be hidden.', 1, '2026-07-27 06:34:27', '2026-07-27 15:43:49'),
(60, 9, 33, NULL, 'archive_request', 'TCKT-000033 has an archive request from Head Office by STAFF ACE SALVA. Review is required before it can be hidden.', 1, '2026-07-27 06:34:27', '2026-07-27 15:43:49'),
(61, 9, 32, NULL, 'ticket_update', 'TCKT-000032 was updated by Noma. Target department: Audit.', 0, '2026-07-27 06:42:06', NULL),
(62, 12, NULL, NULL, 'chat_group_1', 'STAFF ACE SALVA added you to the group chat \"MM1\".', 0, '2026-07-27 06:52:21', NULL),
(63, 13, NULL, NULL, 'chat_group_1', 'STAFF ACE SALVA added you to the group chat \"MM1\".', 0, '2026-07-27 06:52:21', NULL),
(64, 16, NULL, NULL, 'chat_group_1', 'STAFF ACE SALVA added you to the group chat \"MM1\".', 0, '2026-07-27 06:52:21', NULL),
(65, 7, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(66, 8, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 1, '2026-07-27 07:00:49', '2026-07-27 15:17:20'),
(67, 9, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(68, 10, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(70, 12, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(71, 13, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(72, 16, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(73, 17, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(74, 18, NULL, NULL, 'chat_announcement', 'New announcement from MIS: Updates included\r\nUser Details and Edit Profile are now separate pages.\r\nChat usernames were replaced with the account email format:\r\n@noma.silverworks@gmail.com\r\nFixed broken p...', 0, '2026-07-27 07:00:49', NULL),
(78, 9, 34, NULL, 'ticket_update', 'TCKT-000034 was created by Noma (awdawdwa) for Stock Control / Stock Management. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 09:10:46', NULL),
(79, 1, 34, NULL, 'ticket_update', 'TCKT-000034 was created by Noma (awdawdwa) for Stock Control / Stock Management. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 09:10:46', NULL),
(80, 9, NULL, 9, 'account_access_changed', 'MIS changed this account access level from Full Access to Limited Access. Reason: AWDWAD', 0, '2026-07-27 09:15:16', NULL),
(81, 1, NULL, 9, 'account_access_changed', 'MIS changed this account access level from Full Access to Limited Access. Reason: AWDWAD', 0, '2026-07-27 09:15:16', NULL),
(82, 9, NULL, 9, 'account_access_changed', 'MIS changed this account access level from Limited Access to Limited Access. Reason: AWDWAD', 0, '2026-07-27 09:35:30', NULL),
(83, 1, NULL, 9, 'account_access_changed', 'MIS changed this account access level from Limited Access to Limited Access. Reason: AWDWAD', 0, '2026-07-27 09:35:30', NULL),
(84, 1, NULL, 9, 'account_email_changed', 'Security notice: admin (@admin) changed the account notification email from [not set] to admin.silverworks@gmail.com.', 0, '2026-07-27 09:37:04', NULL),
(85, 9, 34, NULL, 'ticket_update', 'TCKT-000034 from Noma is now in transit to Admin Receiving for Stock Control / Stock Management.', 0, '2026-07-27 09:40:22', NULL),
(86, 1, 34, NULL, 'ticket_update', 'TCKT-000034 from Noma is now in transit to Admin Receiving for Stock Control / Stock Management.', 0, '2026-07-27 09:40:24', NULL),
(87, 9, 35, NULL, 'ticket_update', 'TCKT-000035 was created by Noma (awdawdw) for BT (Branch Transfer). Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 09:40:41', NULL),
(88, 1, 35, NULL, 'ticket_update', 'TCKT-000035 was created by Noma (awdawdw) for BT (Branch Transfer). Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 09:40:43', NULL),
(89, 9, 36, NULL, 'ticket_update', 'TCKT-000036 was created by Noma (awdwad) for Treasury. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 10:08:23', NULL),
(90, 1, 36, NULL, 'ticket_update', 'TCKT-000036 was created by Noma (awdwad) for Treasury. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 10:08:25', NULL),
(91, 9, 37, NULL, 'ticket_update', 'TCKT-000037 was created by Noma (wadwad) for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 10:26:54', NULL),
(92, 1, 37, NULL, 'ticket_update', 'TCKT-000037 was created by Noma (wadwad) for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-27 10:26:56', NULL),
(93, 1, NULL, NULL, 'chat_group_2', 'STAFF ACE SALVA added you to the group chat \"awdwadaweaw\".', 0, '2026-07-27 10:33:24', NULL),
(94, 10, NULL, NULL, 'chat_group_2', 'STAFF ACE SALVA added you to the group chat \"awdwadaweaw\".', 0, '2026-07-27 10:33:26', NULL),
(96, 1, 37, NULL, 'ticket_comment', 'New discussion comment on TCKT-000037 from NOMA STAFF ACE: awdwadwa', 0, '2026-07-28 00:28:20', NULL),
(97, 9, 37, NULL, 'ticket_comment', 'New discussion comment on TCKT-000037 from NOMA STAFF ACE: awdwadwa', 0, '2026-07-28 00:28:22', NULL),
(98, 10, 37, NULL, 'ticket_comment', 'New discussion comment on TCKT-000037 from NOMA STAFF ACE: awdwadwa', 0, '2026-07-28 00:28:24', NULL),
(99, 9, 37, NULL, 'ticket_update', 'TCKT-000037 from Noma is now in transit to Admin Receiving for Audit.', 0, '2026-07-28 00:28:42', NULL),
(100, 1, 37, NULL, 'ticket_update', 'TCKT-000037 from Noma is now in transit to Admin Receiving for Audit.', 0, '2026-07-28 00:28:44', NULL),
(101, 8, NULL, 8, 'account_access_changed', 'MIS changed this account access level from Limited Access to Full Access. Reason: for archive request', 0, '2026-07-28 00:34:21', NULL),
(102, 1, NULL, 8, 'account_access_changed', 'MIS changed this account access level from Limited Access to Full Access. Reason: for archive request', 0, '2026-07-28 00:34:23', NULL),
(103, 1, 36, NULL, 'archive_request', 'TCKT-000036 was immediately skipped/hidden by Noma through NOMA STAFF ACE. Review and approval are required. Reason: dawdawdawdawdwadaw', 0, '2026-07-28 00:35:11', NULL),
(104, 1, NULL, 8, 'account_password_changed', 'Security notice: NOMA STAFF ACE (@noma) from Noma changed the account password at Jul 28, 2026 2:46 AM.', 1, '2026-07-28 00:46:12', '2026-07-28 08:47:10'),
(105, 1, 22, NULL, 'ticket_comment', 'New discussion comment on TCKT-000022 from NOMA STAFF ACE: awdwdwa', 0, '2026-07-28 01:25:15', NULL),
(106, 9, 22, NULL, 'ticket_comment', 'New discussion comment on TCKT-000022 from NOMA STAFF ACE: awdwdwa', 0, '2026-07-28 01:25:18', NULL),
(107, 7, 22, NULL, 'ticket_comment', 'New discussion comment on TCKT-000022 from NOMA STAFF ACE: awdwdwa', 0, '2026-07-28 01:25:20', NULL),
(108, 8, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Acknowledged.', 0, '2026-07-28 02:42:49', NULL),
(109, 1, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Acknowledged.', 0, '2026-07-28 02:42:51', NULL),
(110, 8, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260728-3023 from MIS.', 0, '2026-07-28 02:43:04', NULL),
(111, 1, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260728-3023 from MIS.', 0, '2026-07-28 02:43:06', NULL),
(112, 8, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to In Progress.', 0, '2026-07-28 02:43:14', NULL),
(113, 1, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to In Progress.', 0, '2026-07-28 02:43:16', NULL),
(114, 1, NULL, 19, 'account_password_changed', 'Security notice: MIS STAFF ACE (@misstaff03) from MIS completed the required password change at Jul 28, 2026 5:05 AM.', 0, '2026-07-28 03:05:17', NULL),
(115, 8, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260728-3023 from MIS STAFF ACE.', 0, '2026-07-28 03:05:59', NULL),
(116, 1, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260728-3023 from MIS STAFF ACE.', 0, '2026-07-28 03:06:01', NULL),
(117, 8, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Waiting for Requester.', 0, '2026-07-28 03:06:06', NULL),
(118, 1, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Waiting for Requester.', 0, '2026-07-28 03:06:09', NULL),
(119, 8, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Completed.', 0, '2026-07-28 03:06:25', NULL),
(120, 1, NULL, NULL, 'work_ticket_update', 'SRV-20260728-3023 status changed to Completed.', 0, '2026-07-28 03:06:27', NULL),
(121, 10, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260728-4375 was submitted to Audit.', 0, '2026-07-28 03:28:21', NULL),
(122, 1, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260728-4375 was submitted to Audit.', 0, '2026-07-28 03:28:21', NULL),
(123, 9, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260728-7565 was submitted to Admin.', 0, '2026-07-28 03:28:50', NULL),
(124, 1, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260728-7565 was submitted to Admin.', 0, '2026-07-28 03:28:52', NULL),
(125, 8, NULL, NULL, 'work_ticket_update', 'REQ-20260728-7565 status changed to Acknowledged.', 0, '2026-07-28 03:29:26', NULL),
(126, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260728-7565 status changed to Acknowledged.', 0, '2026-07-28 03:29:28', NULL),
(127, 8, 27, NULL, 'ticket_update', 'TCKT-000027 was finally received by Treasury. Physical receiver: DWDWAD.', 0, '2026-07-28 04:44:58', NULL),
(128, 1, 27, NULL, 'ticket_update', 'TCKT-000027 was finally received by Treasury. Physical receiver: DWDWAD.', 0, '2026-07-28 04:45:00', NULL),
(129, 9, 27, NULL, 'ticket_update', 'TCKT-000027 was received by Treasury. Physical receiver: DWDWAD.', 0, '2026-07-28 04:45:02', NULL),
(130, 1, 27, NULL, 'ticket_update', 'TCKT-000027 was received by Treasury. Physical receiver: DWDWAD.', 0, '2026-07-28 04:45:04', NULL),
(131, 9, 39, NULL, 'ticket_update', 'TCKT-000039 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-28 05:59:12', NULL),
(132, 1, 39, NULL, 'ticket_update', 'TCKT-000039 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-28 05:59:14', NULL),
(133, 9, 39, NULL, 'ticket_update', 'TCKT-000039 from Gale is now in transit to Admin Receiving for Billing & Collection.', 0, '2026-07-28 05:59:40', NULL),
(134, 1, 39, NULL, 'ticket_update', 'TCKT-000039 from Gale is now in transit to Admin Receiving for Billing & Collection.', 0, '2026-07-28 05:59:42', NULL),
(135, 12, 39, NULL, 'ticket_update', 'TCKT-000039 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 0, '2026-07-28 06:02:34', NULL),
(136, 1, 39, NULL, 'ticket_update', 'TCKT-000039 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 0, '2026-07-28 06:02:34', NULL),
(137, 7, 39, NULL, 'ticket_update', 'TCKT-000039 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 1, '2026-07-28 06:02:55', '2026-07-28 14:03:15'),
(138, 1, 39, NULL, 'ticket_update', 'TCKT-000039 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 0, '2026-07-28 06:02:55', NULL),
(139, 12, 39, NULL, 'ticket_update', 'TCKT-000039 was forwarded by Admin Receiving to Billing & Collection.', 1, '2026-07-28 06:02:57', '2026-07-28 14:04:31'),
(140, 1, 39, NULL, 'ticket_update', 'TCKT-000039 was forwarded by Admin Receiving to Billing & Collection.', 0, '2026-07-28 06:02:57', NULL),
(141, 12, 39, NULL, 'ticket_update', 'TCKT-000039 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 1, '2026-07-28 06:03:58', '2026-07-28 14:04:33'),
(142, 1, 39, NULL, 'ticket_update', 'TCKT-000039 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 06:03:58', NULL),
(143, 9, 39, NULL, 'ticket_update', 'TCKT-000039 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 06:04:00', NULL),
(144, 1, 39, NULL, 'ticket_update', 'TCKT-000039 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 06:04:02', NULL),
(145, 1, 39, NULL, 'ticket_comment', 'New discussion comment on TCKT-000039 from gale: fdsfdsfdsfdf', 0, '2026-07-28 06:05:01', NULL),
(146, 9, 39, NULL, 'ticket_comment', 'New discussion comment on TCKT-000039 from gale: fdsfdsfdsfdf', 1, '2026-07-28 06:05:03', '2026-07-28 14:07:36'),
(147, 7, 39, NULL, 'ticket_comment', 'New discussion comment on TCKT-000039 from gale: fdsfdsfdsfdf', 1, '2026-07-28 06:05:05', '2026-07-28 14:07:12'),
(148, 1, 2, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000002 missed its first response deadline of Jul 24, 2026 1:37 PM. Immediate action is required.', 0, '2026-07-28 06:21:24', NULL),
(149, 1, 2, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000002 missed its resolution deadline of Jul 26, 2026 9:37 AM. Immediate action is required.', 0, '2026-07-28 06:21:26', NULL),
(150, 1, 2, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000002 remains overdue after its resolution deadline of Jul 26, 2026 9:37 AM. Supervisor review is required.', 0, '2026-07-28 06:21:28', NULL),
(151, 9, 3, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its first response deadline of Jul 24, 2026 1:41 PM. Immediate action is required.', 0, '2026-07-28 06:21:30', NULL),
(152, 1, 3, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its first response deadline of Jul 24, 2026 1:41 PM. Immediate action is required.', 0, '2026-07-28 06:21:32', NULL),
(153, 9, 3, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its resolution deadline of Jul 26, 2026 9:41 AM. Immediate action is required.', 0, '2026-07-28 06:21:34', NULL),
(154, 1, 3, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its resolution deadline of Jul 26, 2026 9:41 AM. Immediate action is required.', 0, '2026-07-28 06:21:36', NULL),
(155, 1, 3, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000003 remains overdue after its resolution deadline of Jul 26, 2026 9:41 AM. Supervisor review is required.', 0, '2026-07-28 06:21:38', NULL),
(156, 9, 4, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its first response deadline of Jul 24, 2026 2:13 PM. Immediate action is required.', 0, '2026-07-28 06:21:40', NULL),
(157, 1, 4, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its first response deadline of Jul 24, 2026 2:13 PM. Immediate action is required.', 0, '2026-07-28 06:21:42', NULL),
(158, 9, 4, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its resolution deadline of Jul 26, 2026 10:13 AM. Immediate action is required.', 0, '2026-07-28 06:21:44', NULL),
(159, 1, 4, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its resolution deadline of Jul 26, 2026 10:13 AM. Immediate action is required.', 0, '2026-07-28 06:21:46', NULL),
(160, 1, 4, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000004 remains overdue after its resolution deadline of Jul 26, 2026 10:13 AM. Supervisor review is required.', 0, '2026-07-28 06:21:48', NULL),
(161, 9, 5, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its first response deadline of Jul 24, 2026 2:20 PM. Immediate action is required.', 0, '2026-07-28 06:21:50', NULL),
(162, 1, 5, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its first response deadline of Jul 24, 2026 2:20 PM. Immediate action is required.', 0, '2026-07-28 06:21:52', NULL),
(163, 9, 5, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its resolution deadline of Jul 26, 2026 10:20 AM. Immediate action is required.', 0, '2026-07-28 06:21:54', NULL),
(164, 1, 5, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its resolution deadline of Jul 26, 2026 10:20 AM. Immediate action is required.', 0, '2026-07-28 06:21:56', NULL),
(165, 1, 5, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000005 remains overdue after its resolution deadline of Jul 26, 2026 10:20 AM. Supervisor review is required.', 0, '2026-07-28 06:21:58', NULL),
(166, 1, 6, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000006 missed its first response deadline of Jul 24, 2026 5:02 PM. Immediate action is required.', 0, '2026-07-28 06:22:00', NULL),
(167, 1, 6, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000006 missed its resolution deadline of Jul 26, 2026 1:02 PM. Immediate action is required.', 0, '2026-07-28 06:22:03', NULL),
(168, 1, 6, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000006 remains overdue after its resolution deadline of Jul 26, 2026 1:02 PM. Supervisor review is required.', 0, '2026-07-28 06:22:05', NULL),
(169, 12, 7, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its first response deadline of Jul 24, 2026 5:24 PM. Immediate action is required.', 0, '2026-07-28 06:22:07', NULL),
(170, 1, 7, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its first response deadline of Jul 24, 2026 5:24 PM. Immediate action is required.', 0, '2026-07-28 06:22:07', NULL),
(171, 12, 7, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its resolution deadline of Jul 26, 2026 1:24 PM. Immediate action is required.', 0, '2026-07-28 06:22:09', NULL),
(172, 1, 7, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its resolution deadline of Jul 26, 2026 1:24 PM. Immediate action is required.', 0, '2026-07-28 06:22:09', NULL),
(173, 1, 7, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000007 remains overdue after its resolution deadline of Jul 26, 2026 1:24 PM. Supervisor review is required.', 0, '2026-07-28 06:22:11', NULL),
(174, 12, 8, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:13', NULL),
(175, 1, 8, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:13', NULL),
(176, 12, 8, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:15', NULL),
(177, 1, 8, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:15', NULL),
(178, 1, 8, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000008 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.', 0, '2026-07-28 06:22:17', NULL),
(179, 9, 9, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:19', NULL),
(180, 1, 9, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:21', NULL),
(181, 9, 9, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:23', NULL),
(182, 1, 9, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 0, '2026-07-28 06:22:25', NULL),
(183, 1, 9, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000009 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.', 0, '2026-07-28 06:22:27', NULL),
(184, 12, 12, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its first response deadline of Jul 24, 2026 5:51 PM. Immediate action is required.', 0, '2026-07-28 06:22:29', NULL),
(185, 1, 12, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its first response deadline of Jul 24, 2026 5:51 PM. Immediate action is required.', 0, '2026-07-28 06:22:29', NULL),
(186, 12, 12, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its resolution deadline of Jul 26, 2026 1:51 PM. Immediate action is required.', 0, '2026-07-28 06:22:31', NULL),
(187, 1, 12, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its resolution deadline of Jul 26, 2026 1:51 PM. Immediate action is required.', 0, '2026-07-28 06:22:31', NULL),
(188, 1, 12, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000012 remains overdue after its resolution deadline of Jul 26, 2026 1:51 PM. Supervisor review is required.', 0, '2026-07-28 06:22:33', NULL),
(189, 8, 13, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its first response deadline of Jul 24, 2026 5:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:35', NULL),
(190, 1, 13, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its first response deadline of Jul 24, 2026 5:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:37', NULL),
(191, 8, 13, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:39', NULL),
(192, 1, 13, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:41', NULL),
(193, 8, 13, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000013 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.', 0, '2026-07-28 06:22:43', NULL),
(194, 1, 13, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000013 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.', 0, '2026-07-28 06:22:45', NULL),
(195, 9, 14, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000014 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:47', NULL),
(196, 1, 14, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000014 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 0, '2026-07-28 06:22:49', NULL),
(197, 1, 14, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000014 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.', 0, '2026-07-28 06:22:51', NULL),
(198, 9, 16, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000016 missed its resolution deadline of Jul 26, 2026 1:56 PM. Immediate action is required.', 0, '2026-07-28 06:22:54', NULL),
(199, 1, 16, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000016 missed its resolution deadline of Jul 26, 2026 1:56 PM. Immediate action is required.', 0, '2026-07-28 06:22:56', NULL),
(200, 1, 16, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000016 remains overdue after its resolution deadline of Jul 26, 2026 1:56 PM. Supervisor review is required.', 0, '2026-07-28 06:22:58', NULL),
(201, 13, 18, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its first response deadline of Jul 24, 2026 7:17 PM. Immediate action is required.', 0, '2026-07-28 06:23:00', NULL),
(202, 1, 18, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its first response deadline of Jul 24, 2026 7:17 PM. Immediate action is required.', 0, '2026-07-28 06:23:00', NULL),
(203, 13, 18, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its resolution deadline of Jul 26, 2026 3:17 PM. Immediate action is required.', 0, '2026-07-28 06:23:02', NULL),
(204, 1, 18, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its resolution deadline of Jul 26, 2026 3:17 PM. Immediate action is required.', 0, '2026-07-28 06:23:02', NULL),
(205, 1, 18, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000018 remains overdue after its resolution deadline of Jul 26, 2026 3:17 PM. Supervisor review is required.', 0, '2026-07-28 06:23:04', NULL),
(206, 9, 21, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000021 missed its resolution deadline of Jul 26, 2026 3:46 PM. Immediate action is required.', 0, '2026-07-28 06:23:06', NULL),
(207, 1, 21, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000021 missed its resolution deadline of Jul 26, 2026 3:46 PM. Immediate action is required.', 0, '2026-07-28 06:23:08', NULL),
(208, 1, 21, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000021 remains overdue after its resolution deadline of Jul 26, 2026 3:46 PM. Supervisor review is required.', 0, '2026-07-28 06:23:10', NULL),
(209, 13, 23, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000023 missed its resolution deadline of Jul 26, 2026 4:57 PM. Immediate action is required.', 0, '2026-07-28 06:23:12', NULL),
(210, 1, 23, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000023 missed its resolution deadline of Jul 26, 2026 4:57 PM. Immediate action is required.', 0, '2026-07-28 06:23:12', NULL),
(211, 1, 23, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000023 remains overdue after its resolution deadline of Jul 26, 2026 4:57 PM. Supervisor review is required.', 0, '2026-07-28 06:23:14', NULL),
(212, 9, 25, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its first response deadline of Jul 27, 2026 2:06 PM. Immediate action is required.', 0, '2026-07-28 06:23:16', NULL),
(213, 1, 25, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its first response deadline of Jul 27, 2026 2:06 PM. Immediate action is required.', 0, '2026-07-28 06:23:18', NULL),
(214, 8, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.', 0, '2026-07-28 06:23:20', NULL),
(215, 1, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.', 0, '2026-07-28 06:23:22', NULL),
(216, 8, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.', 0, '2026-07-28 06:35:29', NULL),
(217, 1, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.', 0, '2026-07-28 06:35:31', NULL),
(218, 8, 35, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its first response deadline of Jul 27, 2026 9:40 PM. Immediate action is required.', 0, '2026-07-28 06:35:33', NULL),
(219, 1, 35, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its first response deadline of Jul 27, 2026 9:40 PM. Immediate action is required.', 0, '2026-07-28 06:35:35', NULL),
(220, 9, 41, NULL, 'ticket_update', 'TCKT-000041 was created by Noma (ace salva) for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-28 06:40:47', NULL),
(221, 1, 41, NULL, 'ticket_update', 'TCKT-000041 was created by Noma (ace salva) for Audit. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-28 06:40:49', NULL),
(222, 19, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260728-2299 was submitted to MIS.', 0, '2026-07-28 06:45:48', NULL),
(223, 1, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260728-2299 was submitted to MIS.', 0, '2026-07-28 06:45:50', NULL),
(224, 9, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260728-8481 was submitted to Admin.', 0, '2026-07-28 06:46:59', NULL),
(225, 1, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260728-8481 was submitted to Admin.', 0, '2026-07-28 06:47:01', NULL),
(226, 9, 42, NULL, 'ticket_update', 'TCKT-000042 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 1, '2026-07-28 07:19:35', '2026-07-28 15:20:18'),
(227, 1, 42, NULL, 'ticket_update', 'TCKT-000042 was created by Gale (ace salva) for Billing & Collection. Awaiting branch dispatch and Admin receipt.', 0, '2026-07-28 07:19:37', NULL),
(228, 9, 42, NULL, 'ticket_update', 'TCKT-000042 from Gale is now in transit to Admin Receiving for Billing & Collection.', 0, '2026-07-28 07:20:55', NULL),
(229, 1, 42, NULL, 'ticket_update', 'TCKT-000042 from Gale is now in transit to Admin Receiving for Billing & Collection.', 0, '2026-07-28 07:20:57', NULL),
(230, 1, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from gale: missing files invoiice 002', 0, '2026-07-28 07:43:27', NULL),
(231, 9, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from gale: missing files invoiice 002', 0, '2026-07-28 07:43:29', NULL),
(232, 7, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from gale: missing files invoiice 002', 0, '2026-07-28 07:43:31', NULL),
(233, 12, 42, NULL, 'ticket_update', 'TCKT-000042 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 0, '2026-07-28 07:48:20', NULL),
(234, 1, 42, NULL, 'ticket_update', 'TCKT-000042 was received by Admin Receiving. Physical receiver: admin carl. It will be forwarded to Billing & Collection.', 0, '2026-07-28 07:48:20', NULL),
(235, 7, 42, NULL, 'ticket_update', 'TCKT-000042 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 0, '2026-07-28 07:49:10', NULL),
(236, 1, 42, NULL, 'ticket_update', 'TCKT-000042 has been forwarded by Admin Receiving and is ready for receipt by Billing & Collection.', 0, '2026-07-28 07:49:10', NULL),
(237, 12, 42, NULL, 'ticket_update', 'TCKT-000042 was forwarded by Admin Receiving to Billing & Collection.', 1, '2026-07-28 07:49:12', '2026-07-28 15:49:40'),
(238, 1, 42, NULL, 'ticket_update', 'TCKT-000042 was forwarded by Admin Receiving to Billing & Collection.', 0, '2026-07-28 07:49:12', NULL),
(239, 12, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from billing: missing files confirm', 0, '2026-07-28 07:52:00', NULL),
(240, 1, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from billing: missing files confirm', 0, '2026-07-28 07:52:00', NULL),
(241, 9, 42, NULL, 'ticket_comment', 'New discussion comment on TCKT-000042 from billing: missing files confirm', 0, '2026-07-28 07:52:02', NULL),
(242, 12, 42, NULL, 'ticket_update', 'TCKT-000042 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 07:52:28', NULL),
(243, 1, 42, NULL, 'ticket_update', 'TCKT-000042 was finally received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 07:52:28', NULL),
(244, 9, 42, NULL, 'ticket_update', 'TCKT-000042 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 07:52:30', NULL),
(245, 1, 42, NULL, 'ticket_update', 'TCKT-000042 was received by Billing & Collection. Physical receiver: billing yvonne.', 0, '2026-07-28 07:52:32', NULL),
(246, 20, NULL, 20, 'account_deactivated', 'MIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: rfeefes', 0, '2026-07-28 09:27:04', NULL),
(247, 1, NULL, 20, 'account_deactivated', 'MIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: rfeefes', 0, '2026-07-28 09:27:06', NULL),
(248, 20, NULL, 20, 'account_restored', 'MIS restored and unlocked this account. The existing password remains valid.', 0, '2026-07-28 09:27:24', NULL),
(249, 1, NULL, 20, 'account_restored', 'MIS restored and unlocked this account. The existing password remains valid.', 0, '2026-07-28 09:27:26', NULL),
(250, 1, NULL, 21, 'account_password_changed', 'Security notice: stock management (@stock) from Stock Control / Stock Management completed the required password change at Jul 28, 2026 11:29 AM.', 0, '2026-07-28 09:29:58', NULL),
(251, 10, 40, NULL, 'ticket_update', 'TCKT-000040 was received by Stock Management Receiving. Physical receiver: efefefesfsef. It will be forwarded to Man2.', 0, '2026-07-28 09:30:36', NULL),
(252, 1, 40, NULL, 'ticket_update', 'TCKT-000040 was received by Stock Management Receiving. Physical receiver: efefefesfsef. It will be forwarded to Man2.', 0, '2026-07-28 09:30:36', NULL),
(253, 16, 40, NULL, 'ticket_update', 'TCKT-000040 is at Stock Management Receiving and will be forwarded to Man2.', 0, '2026-07-28 09:30:38', NULL),
(254, 1, 40, NULL, 'ticket_update', 'TCKT-000040 is at Stock Management Receiving and will be forwarded to Man2.', 0, '2026-07-28 09:30:38', NULL),
(255, 16, 40, NULL, 'ticket_update', 'TCKT-000040 has been forwarded by Stock Management Receiving and is ready for final receipt at Man2.', 0, '2026-07-28 09:30:55', NULL),
(256, 1, 40, NULL, 'ticket_update', 'TCKT-000040 has been forwarded by Stock Management Receiving and is ready for final receipt at Man2.', 0, '2026-07-28 09:30:55', NULL),
(257, 10, 40, NULL, 'ticket_update', 'TCKT-000040 was forwarded by Stock Management Receiving to Man2.', 0, '2026-07-28 09:30:57', NULL),
(258, 1, 40, NULL, 'ticket_update', 'TCKT-000040 was forwarded by Stock Management Receiving to Man2.', 0, '2026-07-28 09:30:57', NULL),
(259, 1, 2, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.', 0, '2026-07-29 01:08:28', NULL),
(260, 1, 3, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.', 0, '2026-07-29 01:08:30', NULL),
(261, 1, 4, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.', 0, '2026-07-29 01:08:32', NULL),
(262, 1, 5, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.', 0, '2026-07-29 01:08:34', NULL),
(263, 7, 6, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 0, '2026-07-29 01:08:36', NULL),
(264, 1, 6, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 0, '2026-07-29 01:08:36', NULL),
(265, 12, 7, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 0, '2026-07-29 01:08:38', NULL),
(266, 1, 7, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 0, '2026-07-29 01:08:38', NULL),
(267, 12, 8, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 0, '2026-07-29 01:08:40', NULL),
(268, 1, 8, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 0, '2026-07-29 01:08:40', NULL),
(269, 1, 9, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.', 0, '2026-07-29 01:08:42', NULL),
(270, 12, 12, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 0, '2026-07-29 01:08:44', NULL),
(271, 1, 12, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 0, '2026-07-29 01:08:44', NULL),
(272, 8, 13, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 0, '2026-07-29 01:08:46', NULL),
(273, 1, 13, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 0, '2026-07-29 01:08:48', NULL),
(274, 9, 14, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 0, '2026-07-29 01:08:50', NULL),
(275, 1, 14, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 0, '2026-07-29 01:08:52', NULL),
(276, 1, 16, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.', 0, '2026-07-29 01:08:54', NULL),
(277, 13, 18, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 0, '2026-07-29 01:08:56', NULL),
(278, 1, 18, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 0, '2026-07-29 01:08:56', NULL),
(279, 9, 21, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 0, '2026-07-29 01:08:58', NULL),
(280, 1, 21, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 0, '2026-07-29 01:09:00', NULL),
(281, 13, 23, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 0, '2026-07-29 01:09:03', NULL),
(282, 1, 23, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 0, '2026-07-29 01:09:03', NULL),
(283, 8, 41, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its first response deadline of Jul 28, 2026 3:40 PM. Immediate action is required.', 0, '2026-07-29 01:09:05', NULL),
(284, 1, 41, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its first response deadline of Jul 28, 2026 3:40 PM. Immediate action is required.', 0, '2026-07-29 01:09:07', NULL),
(285, 8, 41, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its resolution deadline of Jul 28, 2026 10:40 PM. Immediate action is required.', 0, '2026-07-29 01:09:09', NULL),
(286, 1, 41, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its resolution deadline of Jul 28, 2026 10:40 PM. Immediate action is required.', 0, '2026-07-29 01:09:11', NULL),
(287, 8, 41, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000041 remains overdue after its resolution deadline of Jul 28, 2026 10:40 PM. Supervisor review is required.', 0, '2026-07-29 01:09:13', NULL),
(288, 1, 41, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000041 remains overdue after its resolution deadline of Jul 28, 2026 10:40 PM. Supervisor review is required.', 0, '2026-07-29 01:09:15', NULL),
(289, 19, NULL, NULL, 'sla_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its first response deadline of Jul 28, 2026 3:45 PM. Immediate action is required.', 0, '2026-07-29 01:09:17', NULL),
(290, 1, NULL, NULL, 'sla_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its first response deadline of Jul 28, 2026 3:45 PM. Immediate action is required.', 0, '2026-07-29 01:09:19', NULL),
(291, 19, NULL, NULL, 'sla_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its resolution deadline of Jul 29, 2026 2:45 AM. Immediate action is required.', 0, '2026-07-29 01:09:21', NULL),
(292, 1, NULL, NULL, 'sla_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its resolution deadline of Jul 29, 2026 2:45 AM. Immediate action is required.', 0, '2026-07-29 01:09:23', NULL),
(293, 1, NULL, NULL, 'sla_escalation', 'SLA escalation: Service ticket SRV-20260728-2299 remains overdue after its resolution deadline of Jul 29, 2026 2:45 AM. Supervisor review is required.', 0, '2026-07-29 01:09:25', NULL),
(294, 9, 24, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000024 is approaching its resolution deadline on Jul 29, 2026 9:22 AM.', 0, '2026-07-29 01:09:27', NULL),
(295, 1, 24, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000024 is approaching its resolution deadline on Jul 29, 2026 9:22 AM.', 0, '2026-07-29 01:09:29', NULL);
INSERT INTO `notifications` (`id`, `user_id`, `ticket_id`, `related_user_id`, `type`, `message`, `is_read`, `created_at`, `read_at`) VALUES
(296, 9, 25, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000025 is approaching its resolution deadline on Jul 29, 2026 10:06 AM.', 0, '2026-07-29 01:09:31', NULL),
(297, 1, 25, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000025 is approaching its resolution deadline on Jul 29, 2026 10:06 AM.', 0, '2026-07-29 01:09:33', NULL),
(298, 12, 26, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000026 is approaching its resolution deadline on Jul 29, 2026 10:20 AM.', 0, '2026-07-29 01:09:35', NULL),
(299, 1, 26, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000026 is approaching its resolution deadline on Jul 29, 2026 10:20 AM.', 0, '2026-07-29 01:09:35', NULL),
(300, 18, 28, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000028 is approaching its resolution deadline on Jul 29, 2026 10:29 AM.', 0, '2026-07-29 01:09:37', NULL),
(301, 1, 28, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000028 is approaching its resolution deadline on Jul 29, 2026 10:29 AM.', 0, '2026-07-29 01:09:37', NULL),
(302, 9, 30, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000030 is approaching its resolution deadline on Jul 29, 2026 11:30 AM.', 0, '2026-07-29 01:09:39', NULL),
(303, 1, 30, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000030 is approaching its resolution deadline on Jul 29, 2026 11:30 AM.', 0, '2026-07-29 01:09:41', NULL),
(304, 9, 31, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000031 is approaching its resolution deadline on Jul 29, 2026 11:32 AM.', 0, '2026-07-29 01:09:44', NULL),
(305, 1, 31, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000031 is approaching its resolution deadline on Jul 29, 2026 11:32 AM.', 0, '2026-07-29 01:09:46', NULL),
(306, 8, 32, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000032 is approaching its resolution deadline on Jul 29, 2026 12:04 PM.', 0, '2026-07-29 01:09:48', NULL),
(307, 1, 32, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000032 is approaching its resolution deadline on Jul 29, 2026 12:04 PM.', 0, '2026-07-29 01:09:50', NULL),
(308, 8, 38, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000038 missed its first response deadline of Jul 28, 2026 1:47 PM. Immediate action is required.', 0, '2026-07-29 01:09:52', NULL),
(309, 1, 38, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000038 missed its first response deadline of Jul 28, 2026 1:47 PM. Immediate action is required.', 0, '2026-07-29 01:09:54', NULL),
(310, 1, NULL, NULL, 'sla_breach', 'SLA breach: Request ticket REQ-20260728-8499 missed its first response deadline of Jul 28, 2026 6:56 PM. Immediate action is required.', 0, '2026-07-29 01:09:56', NULL),
(311, 20, NULL, 20, 'account_deactivated', 'MIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: awdwadwa', 0, '2026-07-29 01:21:28', NULL),
(312, 1, NULL, 20, 'account_deactivated', 'MIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: awdwadwa', 0, '2026-07-29 01:21:30', NULL),
(313, 20, NULL, 20, 'account_restored', 'MIS restored and unlocked this account. The existing password remains valid.', 0, '2026-07-29 01:21:47', NULL),
(314, 1, NULL, 20, 'account_restored', 'MIS restored and unlocked this account. The existing password remains valid.', 0, '2026-07-29 01:21:49', NULL),
(315, 8, 28, NULL, 'ticket_update', 'TCKT-000028 was rejected at Production and is being returned. Reason: awdawdawdwadawdawdawd', 0, '2026-07-29 02:02:05', NULL),
(316, 1, 28, NULL, 'ticket_update', 'TCKT-000028 was rejected at Production and is being returned. Reason: awdawdawdwadawdawdawd', 0, '2026-07-29 02:02:07', NULL),
(317, 9, 28, NULL, 'ticket_update', 'TCKT-000028 was rejected at Production and is returning to Noma. Reason: awdawdawdwadawdawdawd', 0, '2026-07-29 02:02:09', NULL),
(318, 1, 28, NULL, 'ticket_update', 'TCKT-000028 was rejected at Production and is returning to Noma. Reason: awdawdawdwadawdawdawd', 0, '2026-07-29 02:02:11', NULL),
(319, 1, NULL, 23, 'account_password_changed', 'Security notice: main (@main) from Man completed the required password change at Jul 29, 2026 4:15 AM.', 0, '2026-07-29 02:15:23', NULL),
(320, 21, 43, NULL, 'ticket_update', 'TCKT-000043 was created by Billing & Collection for Gale. Awaiting department dispatch to Stock Management Receiving.', 0, '2026-07-29 02:50:56', NULL),
(321, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was created by Billing & Collection for Gale. Awaiting department dispatch to Stock Management Receiving.', 0, '2026-07-29 02:50:58', NULL),
(322, 12, 43, NULL, 'ticket_update', 'TCKT-000043 was created by Billing & Collection for delivery to your branch. Stock Management will confirm and forward the item.', 0, '2026-07-29 02:51:00', NULL),
(323, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was created by Billing & Collection for delivery to your branch. Stock Management will confirm and forward the item.', 0, '2026-07-29 02:51:00', NULL),
(324, 21, 43, NULL, 'ticket_update', 'TCKT-000043 is now in transit from Billing & Collection to Stock Management Receiving. Final destination: Gale.', 0, '2026-07-29 02:51:18', NULL),
(325, 1, 43, NULL, 'ticket_update', 'TCKT-000043 is now in transit from Billing & Collection to Stock Management Receiving. Final destination: Gale.', 0, '2026-07-29 02:51:20', NULL),
(326, 21, NULL, 21, 'account_hard_reset', 'MIS approved the password reset and restored this account. Use the temporary password provided directly by MIS, then create a new private password.', 0, '2026-07-29 02:52:56', NULL),
(327, 1, NULL, 21, 'account_hard_reset', 'MIS approved the password reset and restored this account. Use the temporary password provided directly by MIS, then create a new private password.', 0, '2026-07-29 02:52:58', NULL),
(328, 1, NULL, 21, 'account_password_changed', 'Security notice: stock management (@stock) from Stock Control / Stock Management completed the required password change at Jul 29, 2026 4:53 AM.', 0, '2026-07-29 02:53:27', NULL),
(329, 7, 43, NULL, 'ticket_update', 'TCKT-000043 was received by Stock Management Receiving. Physical receiver: wadwad. It will be forwarded to Gale.', 0, '2026-07-29 02:54:00', NULL),
(330, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was received by Stock Management Receiving. Physical receiver: wadwad. It will be forwarded to Gale.', 0, '2026-07-29 02:54:00', NULL),
(331, 12, 43, NULL, 'ticket_update', 'TCKT-000043 is at Stock Management Receiving and will be forwarded to Gale.', 0, '2026-07-29 02:54:02', NULL),
(332, 1, 43, NULL, 'ticket_update', 'TCKT-000043 is at Stock Management Receiving and will be forwarded to Gale.', 0, '2026-07-29 02:54:02', NULL),
(333, 12, 43, NULL, 'ticket_update', 'TCKT-000043 has been forwarded by Stock Management Receiving and is ready for final receipt at Gale.', 0, '2026-07-29 02:54:13', NULL),
(334, 1, 43, NULL, 'ticket_update', 'TCKT-000043 has been forwarded by Stock Management Receiving and is ready for final receipt at Gale.', 0, '2026-07-29 02:54:13', NULL),
(335, 7, 43, NULL, 'ticket_update', 'TCKT-000043 was forwarded by Stock Management Receiving to Gale.', 0, '2026-07-29 02:54:15', NULL),
(336, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was forwarded by Stock Management Receiving to Gale.', 0, '2026-07-29 02:54:15', NULL),
(337, 7, 43, NULL, 'ticket_update', 'TCKT-000043 was finally received at Gale. Physical receiver: awdwadwadwa.', 0, '2026-07-29 02:54:51', NULL),
(338, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was finally received at Gale. Physical receiver: awdwadwadwa.', 0, '2026-07-29 02:54:51', NULL),
(339, 21, 43, NULL, 'ticket_update', 'TCKT-000043 was received at Gale. Physical receiver: awdwadwadwa.', 0, '2026-07-29 02:54:53', NULL),
(340, 1, 43, NULL, 'ticket_update', 'TCKT-000043 was received at Gale. Physical receiver: awdwadwadwa.', 0, '2026-07-29 02:54:55', NULL),
(341, 1, NULL, 12, 'account_email_changed', 'Security notice: BRANCH STAFF GALE (@gale) changed the account notification email from [not set] to gale.silverworks@gmail.com.', 0, '2026-07-29 02:59:05', NULL),
(342, 1, NULL, 12, 'account_password_changed', 'Security notice: BRANCH STAFF GALE (@gale) from Gale changed the account password at Jul 29, 2026 4:59 AM.', 0, '2026-07-29 02:59:07', NULL),
(343, 10, 44, NULL, 'ticket_update', 'TCKT-000044 was created by Stock Control / Stock Management for direct delivery to your department.', 0, '2026-07-29 03:02:06', NULL),
(344, 1, 44, NULL, 'ticket_update', 'TCKT-000044 was created by Stock Control / Stock Management for direct delivery to your department.', 0, '2026-07-29 03:02:06', NULL),
(345, 9, 34, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000034 is approaching its resolution deadline on Jul 29, 2026 5:10 PM.', 0, '2026-07-29 03:34:47', NULL),
(346, 1, 34, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000034 is approaching its resolution deadline on Jul 29, 2026 5:10 PM.', 0, '2026-07-29 03:34:49', NULL),
(347, 9, 45, NULL, 'ticket_update', 'TCKT-000045 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 03:36:02', NULL),
(348, 1, 45, NULL, 'ticket_update', 'TCKT-000045 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 03:36:04', NULL),
(349, 12, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 03:37:59', NULL),
(350, 1, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 03:38:01', NULL),
(351, 9, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 03:38:03', NULL),
(352, 10, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 03:38:05', NULL),
(353, 9, 45, NULL, 'ticket_update', 'TCKT-000045 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 03:38:23', NULL),
(354, 1, 45, NULL, 'ticket_update', 'TCKT-000045 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 03:38:25', NULL),
(355, 8, 35, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000035 is approaching its resolution deadline on Jul 29, 2026 5:40 PM.', 0, '2026-07-29 03:46:18', NULL),
(356, 1, 35, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000035 is approaching its resolution deadline on Jul 29, 2026 5:40 PM.', 0, '2026-07-29 03:46:21', NULL),
(357, 9, 46, NULL, 'ticket_update', 'TCKT-000046 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 03:56:14', NULL),
(358, 1, 46, NULL, 'ticket_update', 'TCKT-000046 was created for Audit from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 03:56:17', NULL),
(359, 12, 47, NULL, 'ticket_update', 'TCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.', 0, '2026-07-29 04:19:22', NULL),
(360, 1, 47, NULL, 'ticket_update', 'TCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.', 0, '2026-07-29 04:19:24', NULL),
(361, 9, 47, NULL, 'ticket_update', 'TCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.', 0, '2026-07-29 04:19:26', NULL),
(362, 10, 47, NULL, 'ticket_update', 'TCKT-000047 was created as a follow-up under TCKT-000045. Delivery method is not assigned yet.', 0, '2026-07-29 04:19:28', NULL),
(363, 12, 48, NULL, 'ticket_update', 'TCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.', 0, '2026-07-29 04:20:34', NULL),
(364, 1, 48, NULL, 'ticket_update', 'TCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.', 0, '2026-07-29 04:20:36', NULL),
(365, 9, 48, NULL, 'ticket_update', 'TCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.', 0, '2026-07-29 04:20:38', NULL),
(366, 10, 48, NULL, 'ticket_update', 'TCKT-000048 was created as a follow-up under TCKT-000046. Delivery method is not assigned yet.', 0, '2026-07-29 04:20:40', NULL),
(367, 12, 45, NULL, 'ticket_update', 'TCKT-000045 was received by Admin Receiving. Physical receiver: awdwad. It will be forwarded to Audit.', 0, '2026-07-29 04:21:50', NULL),
(368, 1, 45, NULL, 'ticket_update', 'TCKT-000045 was received by Admin Receiving. Physical receiver: awdwad. It will be forwarded to Audit.', 0, '2026-07-29 04:21:52', NULL),
(369, 10, 45, NULL, 'ticket_update', 'TCKT-000045 is at Admin Receiving and will be forwarded to Audit.', 0, '2026-07-29 04:21:54', NULL),
(370, 1, 45, NULL, 'ticket_update', 'TCKT-000045 is at Admin Receiving and will be forwarded to Audit.', 0, '2026-07-29 04:21:54', NULL),
(371, 10, 45, NULL, 'ticket_update', 'TCKT-000045 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 04:22:02', NULL),
(372, 1, 45, NULL, 'ticket_update', 'TCKT-000045 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 04:22:02', NULL),
(373, 12, 45, NULL, 'ticket_update', 'TCKT-000045 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 04:22:04', NULL),
(374, 1, 45, NULL, 'ticket_update', 'TCKT-000045 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 04:22:06', NULL),
(375, 9, 37, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000037 is approaching its resolution deadline on Jul 29, 2026 6:26 PM.', 0, '2026-07-29 05:06:55', NULL),
(376, 1, 37, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000037 is approaching its resolution deadline on Jul 29, 2026 6:26 PM.', 0, '2026-07-29 05:06:57', NULL),
(377, 8, 37, NULL, 'ticket_update', 'TCKT-000037 delivery method was updated to MR. SPEEDY.', 0, '2026-07-29 05:13:12', NULL),
(378, 1, 37, NULL, 'ticket_update', 'TCKT-000037 delivery method was updated to MR. SPEEDY.', 0, '2026-07-29 05:13:14', NULL),
(379, 9, 37, NULL, 'ticket_update', 'TCKT-000037 delivery method was updated to MR. SPEEDY.', 0, '2026-07-29 05:13:16', NULL),
(380, 10, 37, NULL, 'ticket_update', 'TCKT-000037 delivery method was updated to MR. SPEEDY.', 0, '2026-07-29 05:13:18', NULL),
(381, 12, 49, NULL, 'ticket_update', 'TCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.', 0, '2026-07-29 05:23:39', NULL),
(382, 1, 49, NULL, 'ticket_update', 'TCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.', 0, '2026-07-29 05:23:41', NULL),
(383, 9, 49, NULL, 'ticket_update', 'TCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.', 0, '2026-07-29 05:23:43', NULL),
(384, 10, 49, NULL, 'ticket_update', 'TCKT-000049 was created as a follow-up under TCKT-000048. Delivery method is not assigned yet.', 0, '2026-07-29 05:23:45', NULL),
(385, 12, 49, NULL, 'ticket_update', 'TCKT-000049 delivery method was updated to PMMD.', 0, '2026-07-29 06:11:16', NULL),
(386, 1, 49, NULL, 'ticket_update', 'TCKT-000049 delivery method was updated to PMMD.', 0, '2026-07-29 06:11:18', NULL),
(387, 9, 49, NULL, 'ticket_update', 'TCKT-000049 delivery method was updated to PMMD.', 0, '2026-07-29 06:11:20', NULL),
(388, 10, 49, NULL, 'ticket_update', 'TCKT-000049 delivery method was updated to PMMD.', 0, '2026-07-29 06:11:22', NULL),
(389, 9, 49, NULL, 'ticket_update', 'TCKT-000049 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 06:11:31', NULL),
(390, 1, 49, NULL, 'ticket_update', 'TCKT-000049 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 06:11:33', NULL),
(391, 12, 49, NULL, 'ticket_update', 'TCKT-000049 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 06:41:37', NULL),
(392, 1, 49, NULL, 'ticket_update', 'TCKT-000049 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 06:41:39', NULL),
(393, 10, 49, NULL, 'ticket_update', 'TCKT-000049 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 06:41:41', NULL),
(394, 1, 49, NULL, 'ticket_update', 'TCKT-000049 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 06:41:41', NULL),
(395, 9, 41, NULL, 'ticket_update', 'TCKT-000041 is now in transit from Noma to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 06:47:39', NULL),
(396, 1, 41, NULL, 'ticket_update', 'TCKT-000041 is now in transit from Noma to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 06:47:41', NULL),
(397, 8, 35, NULL, 'ticket_update', 'TCKT-000035 delivery method was updated to LOG.', 0, '2026-07-29 06:48:07', NULL),
(398, 1, 35, NULL, 'ticket_update', 'TCKT-000035 delivery method was updated to LOG.', 0, '2026-07-29 06:48:09', NULL),
(399, 9, 35, NULL, 'ticket_update', 'TCKT-000035 delivery method was updated to LOG.', 0, '2026-07-29 06:48:11', NULL),
(400, 9, 35, NULL, 'ticket_update', 'TCKT-000035 is now in transit from Noma to Admin Receiving. Final destination: BT (Branch Transfer).', 0, '2026-07-29 06:48:20', NULL),
(401, 1, 35, NULL, 'ticket_update', 'TCKT-000035 is now in transit from Noma to Admin Receiving. Final destination: BT (Branch Transfer).', 0, '2026-07-29 06:48:22', NULL),
(402, 8, 35, NULL, 'ticket_update', 'TCKT-000035 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 06:49:21', NULL),
(403, 1, 35, NULL, 'ticket_update', 'TCKT-000035 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 06:49:24', NULL),
(404, 8, 35, NULL, 'ticket_update', 'TCKT-000035 item/pouch check was updated by Admin Receiving: Opened and checked by receiving team.', 0, '2026-07-29 06:50:16', NULL),
(405, 1, 35, NULL, 'ticket_update', 'TCKT-000035 item/pouch check was updated by Admin Receiving: Opened and checked by receiving team.', 0, '2026-07-29 06:50:18', NULL),
(406, 8, 35, NULL, 'ticket_update', 'TCKT-000035 was forwarded by Admin Receiving to BT (Branch Transfer).', 0, '2026-07-29 06:50:53', NULL),
(407, 1, 35, NULL, 'ticket_update', 'TCKT-000035 was forwarded by Admin Receiving to BT (Branch Transfer).', 0, '2026-07-29 06:50:55', NULL),
(408, 1, NULL, 25, 'account_password_changed', 'Security notice: BRANCHTRANSFER (@BRANCHTRASNFER) from BT (Branch Transfer) completed the required password change at Jul 29, 2026 8:57 AM.', 0, '2026-07-29 06:57:58', NULL),
(409, 8, 36, NULL, 'ticket_update', 'TCKT-000036 archive was approved by Admin. It remains under Archived Only and is excluded from active ticket reports.', 0, '2026-07-29 07:06:55', NULL),
(410, 1, 36, NULL, 'ticket_update', 'TCKT-000036 archive was approved by Admin. It remains under Archived Only and is excluded from active ticket reports.', 0, '2026-07-29 07:06:57', NULL),
(411, 1, 38, NULL, 'archive_request', 'TCKT-000038 was immediately skipped/hidden by Noma through NOMA STAFF ACE. Review and approval are required. Reason: awdwadwaawd', 0, '2026-07-29 07:07:35', NULL),
(412, 8, NULL, NULL, 'work_ticket_update', 'REQ-20260728-8481 status changed to Cancelled.', 0, '2026-07-29 07:21:14', NULL),
(413, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260728-8481 status changed to Cancelled.', 0, '2026-07-29 07:21:16', NULL),
(414, 12, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 07:24:18', NULL),
(415, 1, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 07:24:20', NULL),
(416, 9, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 07:24:22', NULL),
(417, 10, 45, NULL, 'ticket_update', 'TCKT-000045 delivery method was updated to LOG.', 0, '2026-07-29 07:24:24', NULL),
(418, 12, 50, NULL, 'ticket_update', 'TCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:24:58', NULL),
(419, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:00', NULL),
(420, 9, 50, NULL, 'ticket_update', 'TCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:02', NULL),
(421, 10, 50, NULL, 'ticket_update', 'TCKT-000050 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:04', NULL),
(422, 12, 51, NULL, 'ticket_update', 'TCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:44', NULL),
(423, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:46', NULL),
(424, 9, 51, NULL, 'ticket_update', 'TCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:48', NULL),
(425, 10, 51, NULL, 'ticket_update', 'TCKT-000051 was created as a follow-up under TCKT-000047. Delivery method is not assigned yet.', 0, '2026-07-29 07:25:50', NULL),
(426, 12, 47, NULL, 'ticket_update', 'TCKT-000047 delivery method was updated to DRIVER-EDWIN.', 0, '2026-07-29 07:26:06', NULL),
(427, 1, 47, NULL, 'ticket_update', 'TCKT-000047 delivery method was updated to DRIVER-EDWIN.', 0, '2026-07-29 07:26:08', NULL),
(428, 9, 47, NULL, 'ticket_update', 'TCKT-000047 delivery method was updated to DRIVER-EDWIN.', 0, '2026-07-29 07:26:10', NULL),
(429, 10, 47, NULL, 'ticket_update', 'TCKT-000047 delivery method was updated to DRIVER-EDWIN.', 0, '2026-07-29 07:26:12', NULL),
(430, 9, 24, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000024 missed its resolution deadline of Jul 29, 2026 9:22 AM. Immediate action is required.', 0, '2026-07-29 07:26:26', NULL),
(431, 1, 24, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000024 missed its resolution deadline of Jul 29, 2026 9:22 AM. Immediate action is required.', 0, '2026-07-29 07:26:28', NULL),
(432, 12, 50, NULL, 'ticket_update', 'TCKT-000050 delivery method was updated to ADMIN.', 0, '2026-07-29 07:28:11', NULL),
(433, 1, 50, NULL, 'ticket_update', 'TCKT-000050 delivery method was updated to ADMIN.', 0, '2026-07-29 07:28:13', NULL),
(434, 9, 50, NULL, 'ticket_update', 'TCKT-000050 delivery method was updated to ADMIN.', 0, '2026-07-29 07:28:15', NULL),
(435, 10, 50, NULL, 'ticket_update', 'TCKT-000050 delivery method was updated to ADMIN.', 0, '2026-07-29 07:28:17', NULL),
(436, 9, 50, NULL, 'ticket_update', 'TCKT-000050 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:42:03', NULL),
(437, 1, 50, NULL, 'ticket_update', 'TCKT-000050 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:42:06', NULL),
(438, 12, 50, NULL, 'ticket_update', 'TCKT-000050 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 07:42:16', NULL),
(439, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 07:42:18', NULL),
(440, 10, 50, NULL, 'ticket_update', 'TCKT-000050 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 07:42:20', NULL),
(441, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 07:42:20', NULL),
(442, 10, 50, NULL, 'ticket_update', 'TCKT-000050 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:42:34', NULL),
(443, 1, 50, NULL, 'ticket_update', 'TCKT-000050 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:42:34', NULL),
(444, 12, 50, NULL, 'ticket_update', 'TCKT-000050 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:42:36', NULL),
(445, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:42:38', NULL),
(446, 12, 50, NULL, 'ticket_update', 'TCKT-000050 was finally received at Audit. Physical receiver: WADWADW.', 0, '2026-07-29 07:42:51', NULL),
(447, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was finally received at Audit. Physical receiver: WADWADW.', 0, '2026-07-29 07:42:53', NULL),
(448, 9, 50, NULL, 'ticket_update', 'TCKT-000050 was received at Audit. Physical receiver: WADWADW.', 0, '2026-07-29 07:42:55', NULL),
(449, 1, 50, NULL, 'ticket_update', 'TCKT-000050 was received at Audit. Physical receiver: WADWADW.', 0, '2026-07-29 07:42:58', NULL),
(450, 9, 51, NULL, 'ticket_update', 'TCKT-000051 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:43:17', NULL),
(451, 1, 51, NULL, 'ticket_update', 'TCKT-000051 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:43:19', NULL),
(452, 12, 51, NULL, 'ticket_update', 'TCKT-000051 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 07:43:42', NULL),
(453, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 07:43:44', NULL),
(454, 10, 51, NULL, 'ticket_update', 'TCKT-000051 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 07:43:46', NULL),
(455, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-29 07:43:46', NULL),
(456, 10, 51, NULL, 'ticket_update', 'TCKT-000051 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:43:54', NULL),
(457, 1, 51, NULL, 'ticket_update', 'TCKT-000051 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:43:54', NULL),
(458, 12, 51, NULL, 'ticket_update', 'TCKT-000051 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:43:56', NULL),
(459, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:43:58', NULL),
(460, 12, 51, NULL, 'ticket_update', 'TCKT-000051 was finally received at Audit. Physical receiver: admin carl.', 0, '2026-07-29 07:44:07', NULL),
(461, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was finally received at Audit. Physical receiver: admin carl.', 0, '2026-07-29 07:44:09', NULL),
(462, 9, 51, NULL, 'ticket_update', 'TCKT-000051 was received at Audit. Physical receiver: admin carl.', 0, '2026-07-29 07:44:11', NULL),
(463, 1, 51, NULL, 'ticket_update', 'TCKT-000051 was received at Audit. Physical receiver: admin carl.', 0, '2026-07-29 07:44:13', NULL),
(464, 9, 47, NULL, 'ticket_update', 'TCKT-000047 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:44:31', NULL),
(465, 1, 47, NULL, 'ticket_update', 'TCKT-000047 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-29 07:44:33', NULL),
(466, 12, 47, NULL, 'ticket_update', 'TCKT-000047 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Opened and checked by receiving team.', 0, '2026-07-29 07:44:44', NULL),
(467, 1, 47, NULL, 'ticket_update', 'TCKT-000047 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Opened and checked by receiving team.', 0, '2026-07-29 07:44:46', NULL),
(468, 10, 47, NULL, 'ticket_update', 'TCKT-000047 was physically received by Admin Receiving. Item/Pouch check: Opened and checked by receiving team. It will be forwarded to Audit.', 0, '2026-07-29 07:44:48', NULL),
(469, 1, 47, NULL, 'ticket_update', 'TCKT-000047 was physically received by Admin Receiving. Item/Pouch check: Opened and checked by receiving team. It will be forwarded to Audit.', 0, '2026-07-29 07:44:48', NULL),
(470, 10, 47, NULL, 'ticket_update', 'TCKT-000047 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:44:55', NULL),
(471, 1, 47, NULL, 'ticket_update', 'TCKT-000047 has been forwarded by Admin Receiving and is ready for final receipt at Audit.', 0, '2026-07-29 07:44:55', NULL),
(472, 12, 47, NULL, 'ticket_update', 'TCKT-000047 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:44:57', NULL),
(473, 1, 47, NULL, 'ticket_update', 'TCKT-000047 was forwarded by Admin Receiving to Audit.', 0, '2026-07-29 07:44:59', NULL),
(474, 9, 52, NULL, 'ticket_update', 'TCKT-000052 was created for Billing & Collection from Kina. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 07:45:30', NULL),
(475, 1, 52, NULL, 'ticket_update', 'TCKT-000052 was created for Billing & Collection from Kina. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-29 07:45:32', NULL),
(476, 24, 52, NULL, 'ticket_update', 'TCKT-000052 delivery method was updated to ADMIN.', 0, '2026-07-29 07:45:53', NULL),
(477, 1, 52, NULL, 'ticket_update', 'TCKT-000052 delivery method was updated to ADMIN.', 0, '2026-07-29 07:45:55', NULL),
(478, 9, 52, NULL, 'ticket_update', 'TCKT-000052 delivery method was updated to ADMIN.', 0, '2026-07-29 07:45:57', NULL),
(479, 7, 52, NULL, 'ticket_update', 'TCKT-000052 delivery method was updated to ADMIN.', 0, '2026-07-29 07:45:59', NULL),
(480, 9, 52, NULL, 'ticket_update', 'TCKT-000052 is now in transit from Kina to Admin Receiving. Final destination: Billing & Collection.', 0, '2026-07-29 07:46:12', NULL),
(481, 1, 52, NULL, 'ticket_update', 'TCKT-000052 is now in transit from Kina to Admin Receiving. Final destination: Billing & Collection.', 0, '2026-07-29 07:46:14', NULL),
(482, 24, 53, NULL, 'ticket_update', 'TCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.', 0, '2026-07-29 07:46:45', NULL),
(483, 1, 53, NULL, 'ticket_update', 'TCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.', 0, '2026-07-29 07:46:47', NULL),
(484, 9, 53, NULL, 'ticket_update', 'TCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.', 0, '2026-07-29 07:46:49', NULL),
(485, 7, 53, NULL, 'ticket_update', 'TCKT-000053 was created and tagged as a follow-up under TCKT-000052. It is covered by the parent ticket delivery arrangement.', 0, '2026-07-29 07:46:51', NULL),
(486, 9, 25, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its resolution deadline of Jul 29, 2026 10:06 AM. Immediate action is required.', 0, '2026-07-29 08:06:38', NULL),
(487, 1, 25, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its resolution deadline of Jul 29, 2026 10:06 AM. Immediate action is required.', 0, '2026-07-29 08:06:40', NULL),
(488, 9, 25, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000025 remains overdue for resolution.', 0, '2026-07-29 08:06:42', NULL),
(489, 1, 25, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000025 remains overdue for resolution.', 0, '2026-07-29 08:06:44', NULL),
(490, 24, 54, NULL, 'ticket_update', 'TCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:06', NULL),
(491, 1, 54, NULL, 'ticket_update', 'TCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:08', NULL),
(492, 9, 54, NULL, 'ticket_update', 'TCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:10', NULL),
(493, 7, 54, NULL, 'ticket_update', 'TCKT-000054 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:12', NULL),
(494, 24, 55, NULL, 'ticket_update', 'TCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:43', NULL),
(495, 1, 55, NULL, 'ticket_update', 'TCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:45', NULL),
(496, 9, 55, NULL, 'ticket_update', 'TCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:47', NULL),
(497, 7, 55, NULL, 'ticket_update', 'TCKT-000055 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:07:49', NULL),
(498, 24, 56, NULL, 'ticket_update', 'TCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:09:04', NULL),
(499, 1, 56, NULL, 'ticket_update', 'TCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:09:06', NULL),
(500, 9, 56, NULL, 'ticket_update', 'TCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:09:08', NULL),
(501, 7, 56, NULL, 'ticket_update', 'TCKT-000056 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:09:10', NULL),
(502, 24, 56, NULL, 'ticket_update', 'TCKT-000056 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:09:19', NULL),
(503, 1, 56, NULL, 'ticket_update', 'TCKT-000056 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:09:21', NULL),
(504, 9, 56, NULL, 'ticket_update', 'TCKT-000056 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:09:23', NULL),
(505, 7, 56, NULL, 'ticket_update', 'TCKT-000056 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:09:25', NULL),
(506, 24, 52, NULL, 'ticket_update', 'TCKT-000052 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 08:09:55', NULL),
(507, 1, 52, NULL, 'ticket_update', 'TCKT-000052 was physically received by Admin Receiving. Physical receiver: admin carl. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-29 08:09:57', NULL),
(508, 7, 52, NULL, 'ticket_update', 'TCKT-000052 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Billing & Collection.', 0, '2026-07-29 08:09:59', NULL),
(509, 1, 52, NULL, 'ticket_update', 'TCKT-000052 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Billing & Collection.', 0, '2026-07-29 08:09:59', NULL),
(510, 24, 55, NULL, 'ticket_update', 'TCKT-000055 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:44', NULL),
(511, 1, 55, NULL, 'ticket_update', 'TCKT-000055 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:46', NULL),
(512, 9, 55, NULL, 'ticket_update', 'TCKT-000055 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:48', NULL),
(513, 7, 55, NULL, 'ticket_update', 'TCKT-000055 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:50', NULL),
(514, 24, 54, NULL, 'ticket_update', 'TCKT-000054 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:55', NULL),
(515, 1, 54, NULL, 'ticket_update', 'TCKT-000054 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:13:58', NULL),
(516, 9, 54, NULL, 'ticket_update', 'TCKT-000054 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:14:00', NULL),
(517, 7, 54, NULL, 'ticket_update', 'TCKT-000054 was marked as resolved under TCKT-000052.', 0, '2026-07-29 08:14:02', NULL),
(518, 24, 57, NULL, 'ticket_update', 'TCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:23', NULL),
(519, 1, 57, NULL, 'ticket_update', 'TCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:25', NULL),
(520, 9, 57, NULL, 'ticket_update', 'TCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:27', NULL),
(521, 7, 57, NULL, 'ticket_update', 'TCKT-000057 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:29', NULL),
(522, 24, 58, NULL, 'ticket_update', 'TCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:52', NULL),
(523, 1, 58, NULL, 'ticket_update', 'TCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:54', NULL),
(524, 9, 58, NULL, 'ticket_update', 'TCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:56', NULL),
(525, 7, 58, NULL, 'ticket_update', 'TCKT-000058 was added as a follow-up under TCKT-000052. No delivery action is required for this follow-up.', 0, '2026-07-29 08:14:58', NULL),
(526, 1, 24, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000024 remains overdue after its resolution deadline of Jul 29, 2026 9:22 AM. Supervisor review is required.', 0, '2026-07-29 08:46:26', NULL),
(527, 12, 26, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000026 missed its resolution deadline of Jul 29, 2026 10:20 AM. Immediate action is required.', 0, '2026-07-29 08:46:28', NULL),
(528, 1, 26, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000026 missed its resolution deadline of Jul 29, 2026 10:20 AM. Immediate action is required.', 0, '2026-07-29 08:46:30', NULL),
(529, 8, 28, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000028 missed its resolution deadline of Jul 29, 2026 10:29 AM. Immediate action is required.', 0, '2026-07-29 08:46:32', NULL),
(530, 1, 28, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000028 missed its resolution deadline of Jul 29, 2026 10:29 AM. Immediate action is required.', 0, '2026-07-29 08:46:34', NULL),
(531, 9, 47, NULL, 'ticket_comment', 'New discussion comment on TCKT-000047 from BRANCH STAFF GALE: wadwdwadwa wadwadwadwa awdawdawd', 0, '2026-07-29 08:54:42', NULL),
(532, 1, 47, NULL, 'ticket_comment', 'New discussion comment on TCKT-000047 from BRANCH STAFF GALE: wadwdwadwa wadwadwadwa awdawdawd', 0, '2026-07-29 08:54:44', NULL),
(533, 10, 47, NULL, 'ticket_comment', 'New discussion comment on TCKT-000047 from BRANCH STAFF GALE: wadwdwadwa wadwadwadwa awdawdawd', 0, '2026-07-29 08:54:46', NULL),
(534, 1, 2, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.', 0, '2026-07-29 23:45:49', NULL),
(535, 1, 3, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.', 0, '2026-07-29 23:45:51', NULL),
(536, 1, 4, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.', 0, '2026-07-29 23:45:53', NULL),
(537, 1, 5, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.', 0, '2026-07-29 23:45:55', NULL),
(538, 7, 6, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 0, '2026-07-29 23:45:58', NULL),
(539, 1, 6, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 0, '2026-07-29 23:45:58', NULL),
(540, 12, 7, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 0, '2026-07-29 23:46:00', NULL),
(541, 1, 7, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 0, '2026-07-29 23:46:02', NULL),
(542, 12, 8, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 0, '2026-07-29 23:46:04', NULL),
(543, 1, 8, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 0, '2026-07-29 23:46:06', NULL),
(544, 1, 9, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.', 0, '2026-07-29 23:46:08', NULL),
(545, 12, 12, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 0, '2026-07-29 23:46:10', NULL),
(546, 1, 12, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 0, '2026-07-29 23:46:13', NULL),
(547, 8, 13, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 0, '2026-07-29 23:46:15', NULL),
(548, 1, 13, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 0, '2026-07-29 23:46:17', NULL),
(549, 9, 14, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 0, '2026-07-29 23:46:19', NULL),
(550, 1, 14, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 0, '2026-07-29 23:46:21', NULL),
(551, 1, 16, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.', 0, '2026-07-29 23:46:23', NULL),
(552, 13, 18, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 0, '2026-07-29 23:46:25', NULL),
(553, 1, 18, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 0, '2026-07-29 23:46:25', NULL),
(554, 9, 21, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 0, '2026-07-29 23:46:27', NULL),
(555, 1, 21, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 0, '2026-07-29 23:46:29', NULL),
(556, 13, 23, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 0, '2026-07-29 23:46:31', NULL),
(557, 1, 23, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 0, '2026-07-29 23:46:31', NULL),
(558, 9, 41, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000041 remains overdue for resolution.', 0, '2026-07-29 23:46:33', NULL),
(559, 1, 41, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000041 remains overdue for resolution.', 0, '2026-07-29 23:46:35', NULL),
(560, 19, NULL, NULL, 'sla_reminder', 'SLA reminder: Service ticket SRV-20260728-2299 remains overdue for resolution.', 0, '2026-07-29 23:46:37', NULL),
(561, 1, NULL, NULL, 'sla_reminder', 'SLA reminder: Service ticket SRV-20260728-2299 remains overdue for resolution.', 0, '2026-07-29 23:46:39', NULL),
(562, 9, 24, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000024 remains overdue for resolution.', 0, '2026-07-29 23:46:41', NULL),
(563, 1, 24, NULL, 'sla_reminder', 'SLA reminder: Delivery ticket TCKT-000024 remains overdue for resolution.', 0, '2026-07-29 23:46:43', NULL),
(564, 1, 25, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000025 remains overdue after its resolution deadline of Jul 29, 2026 10:06 AM. Supervisor review is required.', 0, '2026-07-29 23:46:45', NULL),
(565, 1, 26, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000026 remains overdue after its resolution deadline of Jul 29, 2026 10:20 AM. Supervisor review is required.', 0, '2026-07-29 23:46:47', NULL),
(566, 8, 28, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000028 remains overdue after its resolution deadline of Jul 29, 2026 10:29 AM. Supervisor review is required.', 0, '2026-07-29 23:46:49', NULL),
(567, 1, 28, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000028 remains overdue after its resolution deadline of Jul 29, 2026 10:29 AM. Supervisor review is required.', 0, '2026-07-29 23:46:51', NULL),
(568, 9, 30, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000030 missed its resolution deadline of Jul 29, 2026 11:30 AM. Immediate action is required.', 0, '2026-07-29 23:46:53', NULL),
(569, 1, 30, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000030 missed its resolution deadline of Jul 29, 2026 11:30 AM. Immediate action is required.', 0, '2026-07-29 23:46:55', NULL),
(570, 1, 30, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000030 remains overdue after its resolution deadline of Jul 29, 2026 11:30 AM. Supervisor review is required.', 0, '2026-07-29 23:46:58', NULL),
(571, 9, 31, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000031 missed its resolution deadline of Jul 29, 2026 11:32 AM. Immediate action is required.', 0, '2026-07-29 23:47:00', NULL),
(572, 1, 31, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000031 missed its resolution deadline of Jul 29, 2026 11:32 AM. Immediate action is required.', 0, '2026-07-29 23:47:02', NULL),
(573, 1, 31, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000031 remains overdue after its resolution deadline of Jul 29, 2026 11:32 AM. Supervisor review is required.', 0, '2026-07-29 23:47:04', NULL),
(574, 8, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its resolution deadline of Jul 29, 2026 12:04 PM. Immediate action is required.', 0, '2026-07-29 23:47:06', NULL),
(575, 1, 32, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its resolution deadline of Jul 29, 2026 12:04 PM. Immediate action is required.', 0, '2026-07-29 23:47:08', NULL),
(576, 8, 32, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000032 remains overdue after its resolution deadline of Jul 29, 2026 12:04 PM. Supervisor review is required.', 1, '2026-07-29 23:47:10', '2026-07-30 09:12:14'),
(577, 1, 32, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000032 remains overdue after its resolution deadline of Jul 29, 2026 12:04 PM. Supervisor review is required.', 0, '2026-07-29 23:47:12', NULL),
(578, 9, 34, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000034 missed its resolution deadline of Jul 29, 2026 5:10 PM. Immediate action is required.', 0, '2026-07-29 23:47:14', NULL),
(579, 1, 34, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000034 missed its resolution deadline of Jul 29, 2026 5:10 PM. Immediate action is required.', 0, '2026-07-29 23:47:16', NULL),
(580, 1, 34, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000034 remains overdue after its resolution deadline of Jul 29, 2026 5:10 PM. Supervisor review is required.', 0, '2026-07-29 23:47:18', NULL),
(581, 25, 35, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its resolution deadline of Jul 29, 2026 5:40 PM. Immediate action is required.', 0, '2026-07-29 23:47:20', NULL),
(582, 1, 35, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its resolution deadline of Jul 29, 2026 5:40 PM. Immediate action is required.', 0, '2026-07-29 23:47:22', NULL),
(583, 1, 35, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000035 remains overdue after its resolution deadline of Jul 29, 2026 5:40 PM. Supervisor review is required.', 0, '2026-07-29 23:47:24', NULL),
(584, 9, 37, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000037 missed its resolution deadline of Jul 29, 2026 6:26 PM. Immediate action is required.', 0, '2026-07-29 23:47:26', NULL),
(585, 1, 37, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000037 missed its resolution deadline of Jul 29, 2026 6:26 PM. Immediate action is required.', 0, '2026-07-29 23:47:28', NULL),
(586, 1, 37, NULL, 'sla_escalation', 'SLA escalation: Delivery ticket TCKT-000037 remains overdue after its resolution deadline of Jul 29, 2026 6:26 PM. Supervisor review is required.', 0, '2026-07-29 23:47:30', NULL),
(587, 21, 44, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000044 missed its first response deadline of Jul 29, 2026 3:02 PM. Immediate action is required.', 0, '2026-07-29 23:47:32', NULL),
(588, 1, 44, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000044 missed its first response deadline of Jul 29, 2026 3:02 PM. Immediate action is required.', 0, '2026-07-29 23:47:34', NULL),
(589, 12, 46, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000046 missed its first response deadline of Jul 29, 2026 3:56 PM. Immediate action is required.', 0, '2026-07-29 23:47:36', NULL),
(590, 1, 46, NULL, 'sla_breach', 'SLA breach: Delivery ticket TCKT-000046 missed its first response deadline of Jul 29, 2026 3:56 PM. Immediate action is required.', 0, '2026-07-29 23:47:38', NULL),
(591, 12, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to ADMIN.', 0, '2026-07-29 23:59:51', NULL),
(592, 1, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to ADMIN.', 0, '2026-07-29 23:59:53', NULL),
(593, 9, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to ADMIN.', 0, '2026-07-29 23:59:55', NULL),
(594, 10, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to ADMIN.', 0, '2026-07-29 23:59:57', NULL),
(595, 9, 46, NULL, 'ticket_update', 'TCKT-000046 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-30 00:00:06', NULL),
(596, 1, 46, NULL, 'ticket_update', 'TCKT-000046 is now in transit from Gale to Admin Receiving. Final destination: Audit.', 0, '2026-07-30 00:00:08', NULL),
(597, 12, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to DRIVER-GILBERT.', 0, '2026-07-30 00:00:25', NULL),
(598, 1, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to DRIVER-GILBERT.', 0, '2026-07-30 00:00:27', NULL),
(599, 9, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to DRIVER-GILBERT.', 0, '2026-07-30 00:00:29', NULL);
INSERT INTO `notifications` (`id`, `user_id`, `ticket_id`, `related_user_id`, `type`, `message`, `is_read`, `created_at`, `read_at`) VALUES
(600, 10, 46, NULL, 'ticket_update', 'TCKT-000046 delivery method was updated to DRIVER-GILBERT.', 0, '2026-07-30 00:00:31', NULL),
(601, 24, 52, NULL, 'ticket_update', 'TCKT-000052 item/pouch check was updated by Admin Receiving: Arrived open or seal damaged.', 0, '2026-07-30 00:07:05', NULL),
(602, 1, 52, NULL, 'ticket_update', 'TCKT-000052 item/pouch check was updated by Admin Receiving: Arrived open or seal damaged.', 0, '2026-07-30 00:07:07', NULL),
(603, 7, 52, NULL, 'ticket_update', 'TCKT-000052 item/pouch check was updated by Admin Receiving: Arrived open or seal damaged.', 0, '2026-07-30 00:07:09', NULL),
(604, 7, 52, NULL, 'ticket_update', 'TCKT-000052 has been forwarded by Admin Receiving and is ready for final receipt at Billing & Collection.', 0, '2026-07-30 00:07:53', NULL),
(605, 1, 52, NULL, 'ticket_update', 'TCKT-000052 has been forwarded by Admin Receiving and is ready for final receipt at Billing & Collection.', 0, '2026-07-30 00:07:53', NULL),
(606, 24, 52, NULL, 'ticket_update', 'TCKT-000052 was forwarded by Admin Receiving to Billing & Collection.', 0, '2026-07-30 00:07:55', NULL),
(607, 1, 52, NULL, 'ticket_update', 'TCKT-000052 was forwarded by Admin Receiving to Billing & Collection.', 0, '2026-07-30 00:07:57', NULL),
(608, 12, 46, NULL, 'ticket_update', 'TCKT-000046 was physically received by Admin Receiving. Physical receiver: wadawd. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-30 00:10:01', NULL),
(609, 1, 46, NULL, 'ticket_update', 'TCKT-000046 was physically received by Admin Receiving. Physical receiver: wadawd. Item/Pouch check: Received sealed / unopened.', 0, '2026-07-30 00:10:03', NULL),
(610, 10, 46, NULL, 'ticket_update', 'TCKT-000046 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-30 00:10:05', NULL),
(611, 1, 46, NULL, 'ticket_update', 'TCKT-000046 was physically received by Admin Receiving. Item/Pouch check: Received sealed / unopened. It will be forwarded to Audit.', 0, '2026-07-30 00:10:05', NULL),
(612, 19, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260730-2277 was submitted to MIS.', 0, '2026-07-30 00:14:25', NULL),
(613, 1, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260730-2277 was submitted to MIS.', 0, '2026-07-30 00:14:27', NULL),
(614, 19, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260730-0712 was submitted to MIS.', 0, '2026-07-30 00:15:11', NULL),
(615, 1, NULL, NULL, 'work_ticket', 'New Department Service ticket SRV-20260730-0712 was submitted to MIS.', 0, '2026-07-30 00:15:13', NULL),
(616, 16, 40, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000040 is approaching its resolution deadline on Jul 30, 2026 2:13 PM.', 0, '2026-07-30 00:18:11', NULL),
(617, 1, 40, NULL, 'sla_warning', 'SLA warning: Delivery ticket TCKT-000040 is approaching its resolution deadline on Jul 30, 2026 2:13 PM.', 0, '2026-07-30 00:18:11', NULL),
(618, 25, NULL, NULL, 'sla_warning', 'SLA warning: Request ticket REQ-20260728-8499 is approaching its resolution deadline on Jul 30, 2026 2:56 PM.', 0, '2026-07-30 01:00:32', NULL),
(619, 1, NULL, NULL, 'sla_warning', 'SLA warning: Request ticket REQ-20260728-8499 is approaching its resolution deadline on Jul 30, 2026 2:56 PM.', 0, '2026-07-30 01:00:35', NULL),
(620, 8, 59, NULL, 'ticket_update', 'TCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.', 0, '2026-07-30 01:16:23', NULL),
(621, 1, 59, NULL, 'ticket_update', 'TCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.', 0, '2026-07-30 01:16:25', NULL),
(622, 9, 59, NULL, 'ticket_update', 'TCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.', 0, '2026-07-30 01:16:27', NULL),
(623, 21, 59, NULL, 'ticket_update', 'TCKT-000059 was added as a follow-up under TCKT-000034. No delivery action is required for this follow-up.', 0, '2026-07-30 01:16:29', NULL),
(624, 8, 34, NULL, 'ticket_update', 'TCKT-000034 delivery method was updated to ADL.', 0, '2026-07-30 01:17:21', NULL),
(625, 1, 34, NULL, 'ticket_update', 'TCKT-000034 delivery method was updated to ADL.', 0, '2026-07-30 01:17:23', NULL),
(626, 9, 34, NULL, 'ticket_update', 'TCKT-000034 delivery method was updated to ADL.', 0, '2026-07-30 01:17:25', NULL),
(627, 21, 34, NULL, 'ticket_update', 'TCKT-000034 delivery method was updated to ADL.', 0, '2026-07-30 01:17:28', NULL),
(628, 9, 60, NULL, 'ticket_update', 'TCKT-000060 was created for Billing & Collection from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-30 02:35:07', NULL),
(629, 1, 60, NULL, 'ticket_update', 'TCKT-000060 was created for Billing & Collection from Gale. Awaiting branch dispatch to Admin Receiving.', 0, '2026-07-30 02:35:09', NULL),
(630, 12, 60, NULL, 'ticket_update', 'TCKT-000060 delivery method was updated to W EXRESS / DHL.', 0, '2026-07-30 02:37:25', NULL),
(631, 1, 60, NULL, 'ticket_update', 'TCKT-000060 delivery method was updated to W EXRESS / DHL.', 0, '2026-07-30 02:37:27', NULL),
(632, 9, 60, NULL, 'ticket_update', 'TCKT-000060 delivery method was updated to W EXRESS / DHL.', 0, '2026-07-30 02:37:29', NULL),
(633, 7, 60, NULL, 'ticket_update', 'TCKT-000060 delivery method was updated to W EXRESS / DHL.', 0, '2026-07-30 02:37:31', NULL),
(634, 12, NULL, NULL, 'chat_message', 'New chat message from MIS.', 0, '2026-07-30 03:04:46', NULL),
(635, 1, NULL, NULL, 'chat_message', 'New chat message from MIS.', 0, '2026-07-30 03:04:48', NULL),
(636, 12, NULL, NULL, 'chat_message', 'New chat message from MIS.', 0, '2026-07-30 03:07:20', NULL),
(637, 1, NULL, NULL, 'chat_message', 'New chat message from MIS.', 0, '2026-07-30 03:07:22', NULL),
(638, 8, 61, NULL, 'ticket_update', 'TCKT-000061 was created for hub drop-off from Gale to Ango. The hub will confirm when the item arrives.', 0, '2026-07-30 03:10:05', NULL),
(639, 1, 61, NULL, 'ticket_update', 'TCKT-000061 was created for hub drop-off from Gale to Ango. The hub will confirm when the item arrives.', 0, '2026-07-30 03:10:07', NULL),
(640, 22, 61, NULL, 'ticket_update', 'TCKT-000061 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:10:09', NULL),
(641, 1, 61, NULL, 'ticket_update', 'TCKT-000061 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:10:11', NULL),
(642, 1, NULL, NULL, 'chat_message', 'New chat message from gale.', 0, '2026-07-30 03:11:56', NULL),
(643, 12, 61, NULL, 'ticket_update', 'TCKT-000061 delivery method was updated to SC / BS.', 0, '2026-07-30 03:18:47', NULL),
(644, 1, 61, NULL, 'ticket_update', 'TCKT-000061 delivery method was updated to SC / BS.', 0, '2026-07-30 03:18:49', NULL),
(645, 22, 61, NULL, 'ticket_update', 'TCKT-000061 delivery method was updated to SC / BS.', 0, '2026-07-30 03:18:51', NULL),
(646, 8, 61, NULL, 'ticket_update', 'TCKT-000061 is now in transit from Gale to your hub. Final destination: Ango.', 0, '2026-07-30 03:19:02', NULL),
(647, 1, 61, NULL, 'ticket_update', 'TCKT-000061 is now in transit from Gale to your hub. Final destination: Ango.', 0, '2026-07-30 03:19:04', NULL),
(648, 22, 61, NULL, 'ticket_update', 'TCKT-000061 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:19:06', NULL),
(649, 1, 61, NULL, 'ticket_update', 'TCKT-000061 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:19:08', NULL),
(650, 12, 61, NULL, 'ticket_update', 'TCKT-000061 was received at Noma Hub by efefefefes. It is now waiting for pickup by Ango.', 0, '2026-07-30 03:20:15', NULL),
(651, 1, 61, NULL, 'ticket_update', 'TCKT-000061 was received at Noma Hub by efefefefes. It is now waiting for pickup by Ango.', 0, '2026-07-30 03:20:17', NULL),
(652, 22, 61, NULL, 'ticket_update', 'TCKT-000061 is ready for pickup at Noma Hub. Assign a staff member from your branch and record the pickup in the ticket.', 1, '2026-07-30 03:20:19', '2026-07-30 11:25:12'),
(653, 1, 61, NULL, 'ticket_update', 'TCKT-000061 is ready for pickup at Noma Hub. Assign a staff member from your branch and record the pickup in the ticket.', 0, '2026-07-30 03:20:21', NULL),
(654, 1, NULL, 22, 'account_password_changed', 'Security notice: ANGO (@ango) from Ango completed the required password change at Jul 30, 2026 5:23 AM.', 0, '2026-07-30 03:23:08', NULL),
(655, 12, 61, NULL, 'ticket_update', 'TCKT-000061 was picked up from Noma Hub by Ango. Assigned staff: branch ango staff ace.', 0, '2026-07-30 03:26:06', NULL),
(656, 1, 61, NULL, 'ticket_update', 'TCKT-000061 was picked up from Noma Hub by Ango. Assigned staff: branch ango staff ace.', 0, '2026-07-30 03:26:08', NULL),
(657, 8, 61, NULL, 'ticket_update', 'TCKT-000061 was collected by Ango. Assigned pickup staff: branch ango staff ace.', 0, '2026-07-30 03:26:10', NULL),
(658, 1, 61, NULL, 'ticket_update', 'TCKT-000061 was collected by Ango. Assigned pickup staff: branch ango staff ace.', 0, '2026-07-30 03:26:12', NULL),
(659, 12, NULL, NULL, 'chat_message', 'New chat message from ango.', 0, '2026-07-30 03:26:55', NULL),
(660, 1, NULL, NULL, 'chat_message', 'New chat message from ango.', 1, '2026-07-30 03:26:57', '2026-07-30 12:53:57'),
(661, 8, 62, NULL, 'ticket_update', 'TCKT-000062 was created for hub drop-off from Ango to Gale. The hub will confirm when the item arrives.', 0, '2026-07-30 03:39:49', NULL),
(662, 1, 62, NULL, 'ticket_update', 'TCKT-000062 was created for hub drop-off from Ango to Gale. The hub will confirm when the item arrives.', 0, '2026-07-30 03:39:51', NULL),
(663, 12, 62, NULL, 'ticket_update', 'TCKT-000062 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:39:53', NULL),
(664, 1, 62, NULL, 'ticket_update', 'TCKT-000062 was created for your branch via the dedicated Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 03:39:55', NULL),
(665, 10, NULL, NULL, 'chat_group', 'MIS left the chat group “awdwadaweaw”.', 0, '2026-07-30 04:21:05', NULL),
(666, 1, NULL, NULL, 'chat_group', 'MIS left the chat group “awdwadaweaw”.', 1, '2026-07-30 04:21:05', '2026-07-30 12:53:53'),
(667, 8, NULL, NULL, 'chat_group', 'MIS left the chat group “awdwadaweaw”.', 0, '2026-07-30 04:21:08', NULL),
(668, 8, 63, NULL, 'ticket_update', 'TCKT-000063 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Gale.', 0, '2026-07-30 04:22:28', NULL),
(669, 1, 63, NULL, 'ticket_update', 'TCKT-000063 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Gale.', 0, '2026-07-30 04:22:30', NULL),
(670, 12, 63, NULL, 'ticket_update', 'TCKT-000063 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:32', NULL),
(671, 1, 63, NULL, 'ticket_update', 'TCKT-000063 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:34', NULL),
(672, 8, 64, NULL, 'ticket_update', 'TCKT-000064 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Kina.', 0, '2026-07-30 04:22:37', NULL),
(673, 1, 64, NULL, 'ticket_update', 'TCKT-000064 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Kina.', 0, '2026-07-30 04:22:39', NULL),
(674, 24, 64, NULL, 'ticket_update', 'TCKT-000064 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:41', NULL),
(675, 1, 64, NULL, 'ticket_update', 'TCKT-000064 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:43', NULL),
(676, 8, 65, NULL, 'ticket_update', 'TCKT-000065 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man.', 0, '2026-07-30 04:22:45', NULL),
(677, 1, 65, NULL, 'ticket_update', 'TCKT-000065 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man.', 0, '2026-07-30 04:22:47', NULL),
(678, 23, 65, NULL, 'ticket_update', 'TCKT-000065 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:49', NULL),
(679, 1, 65, NULL, 'ticket_update', 'TCKT-000065 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:51', NULL),
(680, 8, 66, NULL, 'ticket_update', 'TCKT-000066 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man2.', 0, '2026-07-30 04:22:53', NULL),
(681, 1, 66, NULL, 'ticket_update', 'TCKT-000066 is part of delivery batch BRH-20260730-062228-6EE2 for hub drop-off from Ango to Man2.', 0, '2026-07-30 04:22:55', NULL),
(682, 16, 66, NULL, 'ticket_update', 'TCKT-000066 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:57', NULL),
(683, 1, 66, NULL, 'ticket_update', 'TCKT-000066 was assigned to your branch under batch BRH-20260730-062228-6EE2 via Noma Hub. Wait for the Ready for Pickup notification.', 0, '2026-07-30 04:22:57', NULL),
(684, 22, 63, NULL, 'ticket_update', 'TCKT-000063 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:08', NULL),
(685, 1, 63, NULL, 'ticket_update', 'TCKT-000063 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:10', NULL),
(686, 12, 63, NULL, 'ticket_update', 'TCKT-000063 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:12', NULL),
(687, 22, 66, NULL, 'ticket_update', 'TCKT-000066 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:30', NULL),
(688, 1, 66, NULL, 'ticket_update', 'TCKT-000066 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:32', NULL),
(689, 16, 66, NULL, 'ticket_update', 'TCKT-000066 delivery method was updated to SC / BS.', 0, '2026-07-30 04:24:34', NULL),
(690, 22, 65, NULL, 'ticket_update', 'TCKT-000065 delivery method was updated to SC / BS.', 0, '2026-07-30 04:25:07', NULL),
(691, 1, 65, NULL, 'ticket_update', 'TCKT-000065 delivery method was updated to SC / BS.', 0, '2026-07-30 04:25:09', NULL),
(692, 23, 65, NULL, 'ticket_update', 'TCKT-000065 delivery method was updated to SC / BS.', 0, '2026-07-30 04:25:12', NULL),
(693, 22, 64, NULL, 'ticket_update', 'TCKT-000064 delivery method was updated to ADMIN.', 0, '2026-07-30 04:25:24', NULL),
(694, 1, 64, NULL, 'ticket_update', 'TCKT-000064 delivery method was updated to ADMIN.', 0, '2026-07-30 04:25:26', NULL),
(695, 24, 64, NULL, 'ticket_update', 'TCKT-000064 delivery method was updated to ADMIN.', 0, '2026-07-30 04:25:28', NULL),
(696, 22, 62, NULL, 'ticket_update', 'TCKT-000062 delivery method was updated to ADL.', 0, '2026-07-30 04:28:41', NULL),
(697, 1, 62, NULL, 'ticket_update', 'TCKT-000062 delivery method was updated to ADL.', 0, '2026-07-30 04:28:43', NULL),
(698, 12, 62, NULL, 'ticket_update', 'TCKT-000062 delivery method was updated to ADL.', 0, '2026-07-30 04:28:45', NULL),
(699, 8, 62, NULL, 'ticket_update', 'TCKT-000062 is now in transit from Ango to your hub. Final destination: Gale.', 0, '2026-07-30 04:28:52', NULL),
(700, 1, 62, NULL, 'ticket_update', 'TCKT-000062 is now in transit from Ango to your hub. Final destination: Gale.', 0, '2026-07-30 04:28:54', NULL),
(701, 12, 62, NULL, 'ticket_update', 'TCKT-000062 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:28:56', NULL),
(702, 1, 62, NULL, 'ticket_update', 'TCKT-000062 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:28:58', NULL),
(703, 8, 66, NULL, 'ticket_update', 'TCKT-000066 is now in transit from Ango to your hub. Final destination: Man2.', 0, '2026-07-30 04:29:10', NULL),
(704, 1, 66, NULL, 'ticket_update', 'TCKT-000066 is now in transit from Ango to your hub. Final destination: Man2.', 0, '2026-07-30 04:29:12', NULL),
(705, 16, 66, NULL, 'ticket_update', 'TCKT-000066 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:14', NULL),
(706, 1, 66, NULL, 'ticket_update', 'TCKT-000066 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:14', NULL),
(707, 8, 65, NULL, 'ticket_update', 'TCKT-000065 is now in transit from Ango to your hub. Final destination: Man.', 0, '2026-07-30 04:29:25', NULL),
(708, 1, 65, NULL, 'ticket_update', 'TCKT-000065 is now in transit from Ango to your hub. Final destination: Man.', 0, '2026-07-30 04:29:28', NULL),
(709, 23, 65, NULL, 'ticket_update', 'TCKT-000065 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:30', NULL),
(710, 1, 65, NULL, 'ticket_update', 'TCKT-000065 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:32', NULL),
(711, 8, 64, NULL, 'ticket_update', 'TCKT-000064 is now in transit from Ango to your hub. Final destination: Kina.', 0, '2026-07-30 04:29:42', NULL),
(712, 1, 64, NULL, 'ticket_update', 'TCKT-000064 is now in transit from Ango to your hub. Final destination: Kina.', 0, '2026-07-30 04:29:44', NULL),
(713, 24, 64, NULL, 'ticket_update', 'TCKT-000064 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:46', NULL),
(714, 1, 64, NULL, 'ticket_update', 'TCKT-000064 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:29:48', NULL),
(715, 8, 63, NULL, 'ticket_update', 'TCKT-000063 is now in transit from Ango to your hub. Final destination: Gale.', 0, '2026-07-30 04:30:03', NULL),
(716, 1, 63, NULL, 'ticket_update', 'TCKT-000063 is now in transit from Ango to your hub. Final destination: Gale.', 0, '2026-07-30 04:30:05', NULL),
(717, 12, 63, NULL, 'ticket_update', 'TCKT-000063 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 0, '2026-07-30 04:30:07', NULL),
(718, 1, 63, NULL, 'ticket_update', 'TCKT-000063 is on the way to Noma Hub. Wait for the Ready for Pickup notification before collecting it.', 1, '2026-07-30 04:30:09', '2026-07-30 12:53:42'),
(719, 8, NULL, NULL, 'chat_message', 'New chat message from MIS.', 0, '2026-07-30 04:38:27', NULL),
(720, 1, NULL, NULL, 'chat_message', 'New chat message from MIS.', 1, '2026-07-30 04:38:29', '2026-07-30 12:53:41'),
(721, 22, NULL, NULL, 'chat_message', 'New chat message from gale.', 0, '2026-07-30 05:12:28', NULL),
(722, 1, NULL, NULL, 'chat_message', 'New chat message from gale.', 1, '2026-07-30 05:12:30', '2026-07-30 15:25:40'),
(723, 9, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260730-0712 from MIS ADMIN EDISON.', 0, '2026-07-30 05:54:17', NULL),
(724, 1, NULL, NULL, 'work_ticket_comment', 'New comment on SRV-20260730-0712 from MIS ADMIN EDISON.', 1, '2026-07-30 05:54:19', '2026-07-30 15:25:39'),
(725, 10, NULL, NULL, 'chat_group', 'noma left the chat group “awdwadaweaw”.', 0, '2026-07-30 06:20:36', NULL),
(726, 1, NULL, NULL, 'chat_group', 'noma left the chat group “awdwadaweaw”.', 1, '2026-07-30 06:20:36', '2026-07-30 15:25:36'),
(727, 9, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260730-3590 was submitted to Admin.', 0, '2026-07-30 07:19:44', NULL),
(728, 1, NULL, NULL, 'work_ticket', 'New Request ticket REQ-20260730-3590 was submitted to Admin.', 1, '2026-07-30 07:19:46', '2026-07-30 15:25:38'),
(729, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260730-3590 status changed to Acknowledged.', 1, '2026-07-30 07:20:11', '2026-07-30 15:25:35'),
(730, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260730-3590 status changed to In Progress.', 1, '2026-07-30 07:20:21', '2026-07-30 15:25:34'),
(731, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260730-3590 status changed to Waiting for Requester.', 1, '2026-07-30 07:20:33', '2026-07-30 15:25:33'),
(732, 1, NULL, NULL, 'work_ticket_update', 'REQ-20260730-3590 status changed to Completed.', 1, '2026-07-30 07:20:41', '2026-07-30 15:25:30');

-- --------------------------------------------------------

--
-- Table structure for table `sla_events`
--

CREATE TABLE `sla_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_type` varchar(20) NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `details` text DEFAULT NULL,
  `actor_user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sla_events`
--

INSERT INTO `sla_events` (`id`, `module_type`, `ticket_id`, `event_type`, `details`, `actor_user_id`, `created_at`) VALUES
(1, 'delivery', 2, 'response_breach', 'SLA breach: Delivery ticket TCKT-000002 missed its first response deadline of Jul 24, 2026 1:37 PM. Immediate action is required.', 1, '2026-07-28 14:21:26'),
(2, 'delivery', 2, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000002 missed its resolution deadline of Jul 26, 2026 9:37 AM. Immediate action is required.', 1, '2026-07-28 14:21:28'),
(3, 'delivery', 2, 'escalated', 'SLA escalation: Delivery ticket TCKT-000002 remains overdue after its resolution deadline of Jul 26, 2026 9:37 AM. Supervisor review is required.', 1, '2026-07-28 14:21:30'),
(4, 'delivery', 3, 'response_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its first response deadline of Jul 24, 2026 1:41 PM. Immediate action is required.', 1, '2026-07-28 14:21:34'),
(5, 'delivery', 3, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000003 missed its resolution deadline of Jul 26, 2026 9:41 AM. Immediate action is required.', 1, '2026-07-28 14:21:38'),
(6, 'delivery', 3, 'escalated', 'SLA escalation: Delivery ticket TCKT-000003 remains overdue after its resolution deadline of Jul 26, 2026 9:41 AM. Supervisor review is required.', 1, '2026-07-28 14:21:40'),
(7, 'delivery', 4, 'response_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its first response deadline of Jul 24, 2026 2:13 PM. Immediate action is required.', 1, '2026-07-28 14:21:44'),
(8, 'delivery', 4, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000004 missed its resolution deadline of Jul 26, 2026 10:13 AM. Immediate action is required.', 1, '2026-07-28 14:21:48'),
(9, 'delivery', 4, 'escalated', 'SLA escalation: Delivery ticket TCKT-000004 remains overdue after its resolution deadline of Jul 26, 2026 10:13 AM. Supervisor review is required.', 1, '2026-07-28 14:21:50'),
(10, 'delivery', 5, 'response_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its first response deadline of Jul 24, 2026 2:20 PM. Immediate action is required.', 1, '2026-07-28 14:21:54'),
(11, 'delivery', 5, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000005 missed its resolution deadline of Jul 26, 2026 10:20 AM. Immediate action is required.', 1, '2026-07-28 14:21:58'),
(12, 'delivery', 5, 'escalated', 'SLA escalation: Delivery ticket TCKT-000005 remains overdue after its resolution deadline of Jul 26, 2026 10:20 AM. Supervisor review is required.', 1, '2026-07-28 14:22:00'),
(13, 'delivery', 6, 'response_breach', 'SLA breach: Delivery ticket TCKT-000006 missed its first response deadline of Jul 24, 2026 5:02 PM. Immediate action is required.', 1, '2026-07-28 14:22:03'),
(14, 'delivery', 6, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000006 missed its resolution deadline of Jul 26, 2026 1:02 PM. Immediate action is required.', 1, '2026-07-28 14:22:05'),
(15, 'delivery', 6, 'escalated', 'SLA escalation: Delivery ticket TCKT-000006 remains overdue after its resolution deadline of Jul 26, 2026 1:02 PM. Supervisor review is required.', 1, '2026-07-28 14:22:07'),
(16, 'delivery', 7, 'response_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its first response deadline of Jul 24, 2026 5:24 PM. Immediate action is required.', 1, '2026-07-28 14:22:09'),
(17, 'delivery', 7, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000007 missed its resolution deadline of Jul 26, 2026 1:24 PM. Immediate action is required.', 1, '2026-07-28 14:22:11'),
(18, 'delivery', 7, 'escalated', 'SLA escalation: Delivery ticket TCKT-000007 remains overdue after its resolution deadline of Jul 26, 2026 1:24 PM. Supervisor review is required.', 1, '2026-07-28 14:22:13'),
(19, 'delivery', 8, 'response_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 1, '2026-07-28 14:22:15'),
(20, 'delivery', 8, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000008 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 1, '2026-07-28 14:22:17'),
(21, 'delivery', 8, 'escalated', 'SLA escalation: Delivery ticket TCKT-000008 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.', 1, '2026-07-28 14:22:19'),
(22, 'delivery', 9, 'response_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its first response deadline of Jul 24, 2026 5:25 PM. Immediate action is required.', 1, '2026-07-28 14:22:23'),
(23, 'delivery', 9, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000009 missed its resolution deadline of Jul 26, 2026 1:25 PM. Immediate action is required.', 1, '2026-07-28 14:22:27'),
(24, 'delivery', 9, 'escalated', 'SLA escalation: Delivery ticket TCKT-000009 remains overdue after its resolution deadline of Jul 26, 2026 1:25 PM. Supervisor review is required.', 1, '2026-07-28 14:22:29'),
(25, 'delivery', 12, 'response_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its first response deadline of Jul 24, 2026 5:51 PM. Immediate action is required.', 1, '2026-07-28 14:22:31'),
(26, 'delivery', 12, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000012 missed its resolution deadline of Jul 26, 2026 1:51 PM. Immediate action is required.', 1, '2026-07-28 14:22:33'),
(27, 'delivery', 12, 'escalated', 'SLA escalation: Delivery ticket TCKT-000012 remains overdue after its resolution deadline of Jul 26, 2026 1:51 PM. Supervisor review is required.', 1, '2026-07-28 14:22:35'),
(28, 'delivery', 13, 'response_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its first response deadline of Jul 24, 2026 5:52 PM. Immediate action is required.', 1, '2026-07-28 14:22:39'),
(29, 'delivery', 13, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000013 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 1, '2026-07-28 14:22:43'),
(30, 'delivery', 13, 'escalated', 'SLA escalation: Delivery ticket TCKT-000013 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.', 1, '2026-07-28 14:22:47'),
(31, 'delivery', 14, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000014 missed its resolution deadline of Jul 26, 2026 1:52 PM. Immediate action is required.', 1, '2026-07-28 14:22:51'),
(32, 'delivery', 14, 'escalated', 'SLA escalation: Delivery ticket TCKT-000014 remains overdue after its resolution deadline of Jul 26, 2026 1:52 PM. Supervisor review is required.', 1, '2026-07-28 14:22:54'),
(33, 'delivery', 16, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000016 missed its resolution deadline of Jul 26, 2026 1:56 PM. Immediate action is required.', 1, '2026-07-28 14:22:58'),
(34, 'delivery', 16, 'escalated', 'SLA escalation: Delivery ticket TCKT-000016 remains overdue after its resolution deadline of Jul 26, 2026 1:56 PM. Supervisor review is required.', 1, '2026-07-28 14:23:00'),
(35, 'delivery', 18, 'response_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its first response deadline of Jul 24, 2026 7:17 PM. Immediate action is required.', 1, '2026-07-28 14:23:02'),
(36, 'delivery', 18, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000018 missed its resolution deadline of Jul 26, 2026 3:17 PM. Immediate action is required.', 1, '2026-07-28 14:23:04'),
(37, 'delivery', 18, 'escalated', 'SLA escalation: Delivery ticket TCKT-000018 remains overdue after its resolution deadline of Jul 26, 2026 3:17 PM. Supervisor review is required.', 1, '2026-07-28 14:23:06'),
(38, 'delivery', 21, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000021 missed its resolution deadline of Jul 26, 2026 3:46 PM. Immediate action is required.', 1, '2026-07-28 14:23:10'),
(39, 'delivery', 21, 'escalated', 'SLA escalation: Delivery ticket TCKT-000021 remains overdue after its resolution deadline of Jul 26, 2026 3:46 PM. Supervisor review is required.', 1, '2026-07-28 14:23:12'),
(40, 'delivery', 23, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000023 missed its resolution deadline of Jul 26, 2026 4:57 PM. Immediate action is required.', 1, '2026-07-28 14:23:14'),
(41, 'delivery', 23, 'escalated', 'SLA escalation: Delivery ticket TCKT-000023 remains overdue after its resolution deadline of Jul 26, 2026 4:57 PM. Supervisor review is required.', 1, '2026-07-28 14:23:16'),
(42, 'delivery', 25, 'response_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its first response deadline of Jul 27, 2026 2:06 PM. Immediate action is required.', 1, '2026-07-28 14:23:20'),
(43, 'delivery', 32, 'response_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its first response deadline of Jul 27, 2026 4:04 PM. Immediate action is required.', 8, '2026-07-28 14:35:33'),
(44, 'delivery', 35, 'response_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its first response deadline of Jul 27, 2026 9:40 PM. Immediate action is required.', 8, '2026-07-28 14:35:37'),
(45, 'request', 8, 'cancelled', 'Ticket moved to archived records.', 8, '2026-07-28 14:55:00'),
(46, 'delivery', 42, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 12, '2026-07-28 15:20:55'),
(47, 'delivery', 42, 'completed', 'Delivery workflow completed.', 7, '2026-07-28 15:52:28'),
(48, 'delivery', 2, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.', 1, '2026-07-29 09:08:30'),
(49, 'delivery', 3, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.', 1, '2026-07-29 09:08:32'),
(50, 'delivery', 4, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.', 1, '2026-07-29 09:08:34'),
(51, 'delivery', 5, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.', 1, '2026-07-29 09:08:36'),
(52, 'delivery', 6, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 1, '2026-07-29 09:08:38'),
(53, 'delivery', 7, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 1, '2026-07-29 09:08:40'),
(54, 'delivery', 8, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 1, '2026-07-29 09:08:42'),
(55, 'delivery', 9, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.', 1, '2026-07-29 09:08:44'),
(56, 'delivery', 12, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 1, '2026-07-29 09:08:46'),
(57, 'delivery', 13, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 1, '2026-07-29 09:08:50'),
(58, 'delivery', 14, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 1, '2026-07-29 09:08:54'),
(59, 'delivery', 16, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.', 1, '2026-07-29 09:08:56'),
(60, 'delivery', 18, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 1, '2026-07-29 09:08:58'),
(61, 'delivery', 21, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 1, '2026-07-29 09:09:03'),
(62, 'delivery', 23, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 1, '2026-07-29 09:09:05'),
(63, 'delivery', 41, 'response_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its first response deadline of Jul 28, 2026 3:40 PM. Immediate action is required.', 1, '2026-07-29 09:09:09'),
(64, 'delivery', 41, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000041 missed its resolution deadline of Jul 28, 2026 10:40 PM. Immediate action is required.', 1, '2026-07-29 09:09:13'),
(65, 'delivery', 41, 'escalated', 'SLA escalation: Delivery ticket TCKT-000041 remains overdue after its resolution deadline of Jul 28, 2026 10:40 PM. Supervisor review is required.', 1, '2026-07-29 09:09:17'),
(66, 'service', 7, 'response_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its first response deadline of Jul 28, 2026 3:45 PM. Immediate action is required.', 1, '2026-07-29 09:09:21'),
(67, 'service', 7, 'resolution_breach', 'SLA breach: Service ticket SRV-20260728-2299 missed its resolution deadline of Jul 29, 2026 2:45 AM. Immediate action is required.', 1, '2026-07-29 09:09:25'),
(68, 'service', 7, 'escalated', 'SLA escalation: Service ticket SRV-20260728-2299 remains overdue after its resolution deadline of Jul 29, 2026 2:45 AM. Supervisor review is required.', 1, '2026-07-29 09:09:27'),
(69, 'delivery', 24, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000024 is approaching its resolution deadline on Jul 29, 2026 9:22 AM.', 1, '2026-07-29 09:09:31'),
(70, 'delivery', 25, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000025 is approaching its resolution deadline on Jul 29, 2026 10:06 AM.', 1, '2026-07-29 09:09:35'),
(71, 'delivery', 26, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000026 is approaching its resolution deadline on Jul 29, 2026 10:20 AM.', 1, '2026-07-29 09:09:37'),
(72, 'delivery', 28, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000028 is approaching its resolution deadline on Jul 29, 2026 10:29 AM.', 1, '2026-07-29 09:09:39'),
(73, 'delivery', 30, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000030 is approaching its resolution deadline on Jul 29, 2026 11:30 AM.', 1, '2026-07-29 09:09:44'),
(74, 'delivery', 31, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000031 is approaching its resolution deadline on Jul 29, 2026 11:32 AM.', 1, '2026-07-29 09:09:48'),
(75, 'delivery', 32, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000032 is approaching its resolution deadline on Jul 29, 2026 12:04 PM.', 1, '2026-07-29 09:09:52'),
(76, 'delivery', 38, 'response_breach', 'SLA breach: Delivery ticket TCKT-000038 missed its first response deadline of Jul 28, 2026 1:47 PM. Immediate action is required.', 1, '2026-07-29 09:09:56'),
(77, 'request', 9, 'response_breach', 'SLA breach: Request ticket REQ-20260728-8499 missed its first response deadline of Jul 28, 2026 6:56 PM. Immediate action is required.', 1, '2026-07-29 09:09:58'),
(78, 'delivery', 43, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-29 10:51:18'),
(79, 'delivery', 43, 'completed', 'Delivery workflow completed.', 12, '2026-07-29 10:54:51'),
(80, 'delivery', 34, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000034 is approaching its resolution deadline on Jul 29, 2026 5:10 PM.', 1, '2026-07-29 11:34:52'),
(81, 'delivery', 45, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 12, '2026-07-29 11:38:23'),
(82, 'delivery', 35, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000035 is approaching its resolution deadline on Jul 29, 2026 5:40 PM.', 1, '2026-07-29 11:46:23'),
(83, 'delivery', 37, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000037 is approaching its resolution deadline on Jul 29, 2026 6:26 PM.', 1, '2026-07-29 13:06:59'),
(84, 'delivery', 49, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 12, '2026-07-29 14:11:31'),
(85, 'delivery', 41, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 8, '2026-07-29 14:47:39'),
(86, 'delivery', 35, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 8, '2026-07-29 14:48:20'),
(87, 'delivery', 36, 'cancelled', 'Admin approved the archived delivery ticket.', 1, '2026-07-29 15:06:55'),
(88, 'delivery', 38, 'cancelled', 'Ticket immediately archived and hidden pending Admin review.', 8, '2026-07-29 15:07:35'),
(89, 'request', 8, 'first_response', 'Department acknowledged or progressed the ticket.', 9, '2026-07-29 15:21:14'),
(90, 'request', 8, 'cancelled', 'Ticket cancelled and removed from active SLA monitoring.', 9, '2026-07-29 15:21:14'),
(91, 'delivery', 24, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000024 missed its resolution deadline of Jul 29, 2026 9:22 AM. Immediate action is required.', 9, '2026-07-29 15:26:30'),
(92, 'delivery', 50, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-29 15:42:03'),
(93, 'delivery', 50, 'completed', 'Delivery workflow completed.', 1, '2026-07-29 15:42:51'),
(94, 'delivery', 51, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-29 15:43:17'),
(95, 'delivery', 51, 'completed', 'Delivery workflow completed.', 1, '2026-07-29 15:44:07'),
(96, 'delivery', 47, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-29 15:44:31'),
(97, 'delivery', 52, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-29 15:46:12'),
(98, 'delivery', 25, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000025 missed its resolution deadline of Jul 29, 2026 10:06 AM. Immediate action is required.', 1, '2026-07-29 16:06:42'),
(99, 'delivery', 25, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000025 remains overdue for resolution.', 1, '2026-07-29 16:06:46'),
(100, 'delivery', 24, 'escalated', 'SLA escalation: Delivery ticket TCKT-000024 remains overdue after its resolution deadline of Jul 29, 2026 9:22 AM. Supervisor review is required.', 1, '2026-07-29 16:46:28'),
(101, 'delivery', 26, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000026 missed its resolution deadline of Jul 29, 2026 10:20 AM. Immediate action is required.', 1, '2026-07-29 16:46:32'),
(102, 'delivery', 28, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000028 missed its resolution deadline of Jul 29, 2026 10:29 AM. Immediate action is required.', 1, '2026-07-29 16:46:36'),
(103, 'delivery', 2, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000002 remains overdue for resolution.', 1, '2026-07-30 07:45:51'),
(104, 'delivery', 3, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000003 remains overdue for resolution.', 1, '2026-07-30 07:45:53'),
(105, 'delivery', 4, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000004 remains overdue for resolution.', 1, '2026-07-30 07:45:55'),
(106, 'delivery', 5, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000005 remains overdue for resolution.', 1, '2026-07-30 07:45:58'),
(107, 'delivery', 6, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000006 remains overdue for resolution.', 1, '2026-07-30 07:46:00'),
(108, 'delivery', 7, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000007 remains overdue for resolution.', 1, '2026-07-30 07:46:04'),
(109, 'delivery', 8, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000008 remains overdue for resolution.', 1, '2026-07-30 07:46:08'),
(110, 'delivery', 9, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000009 remains overdue for resolution.', 1, '2026-07-30 07:46:10'),
(111, 'delivery', 12, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000012 remains overdue for resolution.', 1, '2026-07-30 07:46:15'),
(112, 'delivery', 13, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000013 remains overdue for resolution.', 1, '2026-07-30 07:46:19'),
(113, 'delivery', 14, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000014 remains overdue for resolution.', 1, '2026-07-30 07:46:23'),
(114, 'delivery', 16, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000016 remains overdue for resolution.', 1, '2026-07-30 07:46:25'),
(115, 'delivery', 18, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000018 remains overdue for resolution.', 1, '2026-07-30 07:46:27'),
(116, 'delivery', 21, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000021 remains overdue for resolution.', 1, '2026-07-30 07:46:31'),
(117, 'delivery', 23, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000023 remains overdue for resolution.', 1, '2026-07-30 07:46:33'),
(118, 'delivery', 41, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000041 remains overdue for resolution.', 1, '2026-07-30 07:46:37'),
(119, 'service', 7, 'overdue_reminder', 'SLA reminder: Service ticket SRV-20260728-2299 remains overdue for resolution.', 1, '2026-07-30 07:46:41'),
(120, 'delivery', 24, 'overdue_reminder', 'SLA reminder: Delivery ticket TCKT-000024 remains overdue for resolution.', 1, '2026-07-30 07:46:45'),
(121, 'delivery', 25, 'escalated', 'SLA escalation: Delivery ticket TCKT-000025 remains overdue after its resolution deadline of Jul 29, 2026 10:06 AM. Supervisor review is required.', 1, '2026-07-30 07:46:47'),
(122, 'delivery', 26, 'escalated', 'SLA escalation: Delivery ticket TCKT-000026 remains overdue after its resolution deadline of Jul 29, 2026 10:20 AM. Supervisor review is required.', 1, '2026-07-30 07:46:49'),
(123, 'delivery', 28, 'escalated', 'SLA escalation: Delivery ticket TCKT-000028 remains overdue after its resolution deadline of Jul 29, 2026 10:29 AM. Supervisor review is required.', 1, '2026-07-30 07:46:53'),
(124, 'delivery', 30, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000030 missed its resolution deadline of Jul 29, 2026 11:30 AM. Immediate action is required.', 1, '2026-07-30 07:46:58'),
(125, 'delivery', 30, 'escalated', 'SLA escalation: Delivery ticket TCKT-000030 remains overdue after its resolution deadline of Jul 29, 2026 11:30 AM. Supervisor review is required.', 1, '2026-07-30 07:47:00'),
(126, 'delivery', 31, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000031 missed its resolution deadline of Jul 29, 2026 11:32 AM. Immediate action is required.', 1, '2026-07-30 07:47:04'),
(127, 'delivery', 31, 'escalated', 'SLA escalation: Delivery ticket TCKT-000031 remains overdue after its resolution deadline of Jul 29, 2026 11:32 AM. Supervisor review is required.', 1, '2026-07-30 07:47:06'),
(128, 'delivery', 32, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000032 missed its resolution deadline of Jul 29, 2026 12:04 PM. Immediate action is required.', 1, '2026-07-30 07:47:10'),
(129, 'delivery', 32, 'escalated', 'SLA escalation: Delivery ticket TCKT-000032 remains overdue after its resolution deadline of Jul 29, 2026 12:04 PM. Supervisor review is required.', 1, '2026-07-30 07:47:14'),
(130, 'delivery', 34, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000034 missed its resolution deadline of Jul 29, 2026 5:10 PM. Immediate action is required.', 1, '2026-07-30 07:47:18'),
(131, 'delivery', 34, 'escalated', 'SLA escalation: Delivery ticket TCKT-000034 remains overdue after its resolution deadline of Jul 29, 2026 5:10 PM. Supervisor review is required.', 1, '2026-07-30 07:47:20'),
(132, 'delivery', 35, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000035 missed its resolution deadline of Jul 29, 2026 5:40 PM. Immediate action is required.', 1, '2026-07-30 07:47:24'),
(133, 'delivery', 35, 'escalated', 'SLA escalation: Delivery ticket TCKT-000035 remains overdue after its resolution deadline of Jul 29, 2026 5:40 PM. Supervisor review is required.', 1, '2026-07-30 07:47:26'),
(134, 'delivery', 37, 'resolution_breach', 'SLA breach: Delivery ticket TCKT-000037 missed its resolution deadline of Jul 29, 2026 6:26 PM. Immediate action is required.', 1, '2026-07-30 07:47:30'),
(135, 'delivery', 37, 'escalated', 'SLA escalation: Delivery ticket TCKT-000037 remains overdue after its resolution deadline of Jul 29, 2026 6:26 PM. Supervisor review is required.', 1, '2026-07-30 07:47:32'),
(136, 'delivery', 44, 'response_breach', 'SLA breach: Delivery ticket TCKT-000044 missed its first response deadline of Jul 29, 2026 3:02 PM. Immediate action is required.', 1, '2026-07-30 07:47:36'),
(137, 'delivery', 46, 'response_breach', 'SLA breach: Delivery ticket TCKT-000046 missed its first response deadline of Jul 29, 2026 3:56 PM. Immediate action is required.', 1, '2026-07-30 07:47:40'),
(138, 'delivery', 46, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 12, '2026-07-30 08:00:06'),
(139, 'delivery', 40, 'resolution_warning', 'SLA warning: Delivery ticket TCKT-000040 is approaching its resolution deadline on Jul 30, 2026 2:13 PM.', 9, '2026-07-30 08:18:13'),
(140, 'request', 9, 'resolution_warning', 'SLA warning: Request ticket REQ-20260728-8499 is approaching its resolution deadline on Jul 30, 2026 2:56 PM.', 12, '2026-07-30 09:00:37'),
(141, 'delivery', 61, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 12, '2026-07-30 11:19:02'),
(142, 'delivery', 61, 'completed', 'Delivery workflow completed.', 22, '2026-07-30 11:26:06'),
(143, 'delivery', 62, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-30 12:28:52'),
(144, 'delivery', 66, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-30 12:29:10'),
(145, 'delivery', 65, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-30 12:29:25'),
(146, 'delivery', 64, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-30 12:29:42'),
(147, 'delivery', 63, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.', 1, '2026-07-30 12:30:03'),
(148, 'request', 12, 'first_response', 'Department acknowledged or progressed the ticket.', 1, '2026-07-30 15:20:11'),
(149, 'request', 12, 'paused', 'Resolution SLA paused while waiting for the requester.', 1, '2026-07-30 15:20:33'),
(150, 'request', 12, 'resumed', 'Resolution SLA resumed and deadline was extended by the paused duration.', 1, '2026-07-30 15:20:41'),
(151, 'request', 12, 'completed', 'Ticket completed.', 1, '2026-07-30 15:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `sla_monitor_runs`
--

CREATE TABLE `sla_monitor_runs` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `last_run_at` datetime DEFAULT NULL,
  `last_result` varchar(500) NOT NULL DEFAULT '',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sla_monitor_runs`
--

INSERT INTO `sla_monitor_runs` (`id`, `last_run_at`, `last_result`, `updated_at`) VALUES
(1, '2026-07-30 15:34:40', 'Checked 41 tickets; 0 warnings, 0 breaches, 0 escalations, 0 reminders.', '2026-07-30 15:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `sla_policies`
--

CREATE TABLE `sla_policies` (
  `id` int(10) UNSIGNED NOT NULL,
  `module_type` varchar(20) NOT NULL,
  `priority` varchar(20) NOT NULL,
  `response_minutes` int(10) UNSIGNED NOT NULL,
  `resolution_minutes` int(10) UNSIGNED NOT NULL,
  `warning_percent` tinyint(3) UNSIGNED NOT NULL DEFAULT 75,
  `escalation_minutes` int(10) UNSIGNED NOT NULL DEFAULT 60,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sla_policies`
--

INSERT INTO `sla_policies` (`id`, `module_type`, `priority`, `response_minutes`, `resolution_minutes`, `warning_percent`, `escalation_minutes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'delivery', 'low', 480, 4320, 75, 120, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(2, 'delivery', 'normal', 240, 2880, 75, 60, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(3, 'delivery', 'high', 120, 1440, 70, 30, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(4, 'delivery', 'urgent', 60, 480, 60, 15, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(5, 'request', 'low', 480, 4320, 75, 120, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(6, 'request', 'normal', 240, 2880, 75, 60, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(7, 'request', 'high', 120, 1440, 70, 30, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(8, 'request', 'urgent', 60, 480, 60, 15, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(9, 'service', 'low', 480, 5760, 75, 120, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(10, 'service', 'normal', 240, 4320, 75, 60, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(11, 'service', 'high', 120, 2160, 70, 30, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(12, 'service', 'urgent', 60, 720, 60, 15, 1, '2026-07-28 14:21:20', '2026-07-28 14:21:20');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `parent_ticket_id` int(11) DEFAULT NULL,
  `ticket_no` varchar(20) NOT NULL,
  `delivery_batch_no` varchar(50) DEFAULT NULL,
  `direction` varchar(40) NOT NULL,
  `sender_branch` varchar(100) NOT NULL,
  `receiver_branch` varchar(100) NOT NULL,
  `hub_branch` varchar(100) NOT NULL DEFAULT '',
  `dept_tag` varchar(100) NOT NULL DEFAULT '',
  `ticketed_by_name` varchar(150) NOT NULL DEFAULT '',
  `delivery_method` varchar(150) NOT NULL DEFAULT '',
  `delivery_method_updated_by` int(11) DEFAULT NULL,
  `delivery_method_updated_at` datetime DEFAULT NULL,
  `item_description` text NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `status` varchar(40) NOT NULL DEFAULT 'pending',
  `admin_receiver_name` varchar(150) DEFAULT NULL,
  `admin_received_by` int(11) DEFAULT NULL,
  `admin_received_at` datetime DEFAULT NULL,
  `admin_remarks` text DEFAULT NULL,
  `admin_delivered_by` int(11) DEFAULT NULL,
  `admin_delivered_at` timestamp NULL DEFAULT NULL,
  `admin_receive_remarks` text DEFAULT NULL,
  `receiving_check_status` varchar(40) DEFAULT NULL,
  `receiving_check_updated_by` int(11) DEFAULT NULL,
  `receiving_check_updated_at` datetime DEFAULT NULL,
  `receiving_check_remarks` text DEFAULT NULL,
  `hub_receiver_name` varchar(150) DEFAULT NULL,
  `hub_received_by` int(11) DEFAULT NULL,
  `hub_received_at` datetime DEFAULT NULL,
  `hub_receive_remarks` text DEFAULT NULL,
  `hub_pickup_staff_name` varchar(150) DEFAULT NULL,
  `hub_picked_up_by` int(11) DEFAULT NULL,
  `hub_picked_up_at` datetime DEFAULT NULL,
  `hub_pickup_remarks` text DEFAULT NULL,
  `admin_forwarded_by` int(11) DEFAULT NULL,
  `admin_forwarded_at` datetime DEFAULT NULL,
  `admin_forward_remarks` text DEFAULT NULL,
  `final_receiver_name` varchar(150) DEFAULT NULL,
  `department_receive_remarks` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `rejected_by` int(11) DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `return_receiver_name` varchar(150) DEFAULT NULL,
  `return_received_by` int(11) DEFAULT NULL,
  `return_received_at` datetime DEFAULT NULL,
  `return_remarks` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `assigned_to_user_id` int(11) DEFAULT NULL,
  `assigned_to_name` varchar(150) NOT NULL DEFAULT '',
  `staff_name` varchar(100) NOT NULL DEFAULT '',
  `received_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `is_skipped` tinyint(1) NOT NULL DEFAULT 0,
  `skipped_by` int(11) DEFAULT NULL,
  `skipped_at` datetime DEFAULT NULL,
  `archived_by` int(11) DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  `archive_reason` varchar(255) DEFAULT NULL,
  `archive_request_status` varchar(20) NOT NULL DEFAULT 'none',
  `archive_requested_by` int(11) DEFAULT NULL,
  `archive_requested_at` datetime DEFAULT NULL,
  `archive_request_reason` varchar(255) DEFAULT NULL,
  `archive_reviewed_by` int(11) DEFAULT NULL,
  `archive_reviewed_at` datetime DEFAULT NULL,
  `archive_review_remarks` varchar(255) DEFAULT NULL,
  `in_transit_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `parent_ticket_id`, `ticket_no`, `delivery_batch_no`, `direction`, `sender_branch`, `receiver_branch`, `hub_branch`, `dept_tag`, `ticketed_by_name`, `delivery_method`, `delivery_method_updated_by`, `delivery_method_updated_at`, `item_description`, `quantity`, `priority`, `status`, `admin_receiver_name`, `admin_received_by`, `admin_received_at`, `admin_remarks`, `admin_delivered_by`, `admin_delivered_at`, `admin_receive_remarks`, `receiving_check_status`, `receiving_check_updated_by`, `receiving_check_updated_at`, `receiving_check_remarks`, `hub_receiver_name`, `hub_received_by`, `hub_received_at`, `hub_receive_remarks`, `hub_pickup_staff_name`, `hub_picked_up_by`, `hub_picked_up_at`, `hub_pickup_remarks`, `admin_forwarded_by`, `admin_forwarded_at`, `admin_forward_remarks`, `final_receiver_name`, `department_receive_remarks`, `rejection_reason`, `rejected_by`, `rejected_at`, `return_receiver_name`, `return_received_by`, `return_received_at`, `return_remarks`, `remarks`, `created_by`, `staff_name`, `received_by`, `created_at`, `updated_at`, `is_archived`, `is_skipped`, `skipped_by`, `skipped_at`, `archived_by`, `archived_at`, `archive_reason`, `archive_request_status`, `archive_requested_by`, `archive_requested_at`, `archive_request_reason`, `archive_reviewed_by`, `archive_reviewed_at`, `archive_review_remarks`, `in_transit_at`, `received_at`) VALUES
(1, NULL, 'TCKT-000001', NULL, 'branch_to_ho', 'NOMA', 'Head Office', '', '', '', '', NULL, NULL, 'ADWADAWDAW', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 1, '', 1, '2026-07-24 01:34:53', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 01:36:26'),
(2, NULL, 'TCKT-000002', NULL, 'ho_to_branch', 'Head Office', 'MIS', '', '', '', '', NULL, NULL, 'AWDAWDAW', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-24 01:37:27', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, NULL, 'TCKT-000003', NULL, 'branch_to_ho', 'MIS', 'Head Office', '', '', '', '', NULL, NULL, 'ADWAWD', 3, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-24 01:41:11', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, NULL, 'TCKT-000004', NULL, 'branch_to_ho', 'noma', 'Head Office', '', '', '', '', NULL, NULL, 'dwadawdaw', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '2026-07-24 02:13:06', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, NULL, 'TCKT-000005', NULL, 'branch_to_ho', 'GALE', 'Head Office', '', '', '', '', NULL, NULL, 'dawdwadawdawdawd', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '2026-07-24 02:20:24', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, NULL, 'TCKT-000006', NULL, 'ho_to_branch', 'Head Office', 'Gale', '', 'Billing & Collection', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-24 05:02:38', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, NULL, 'TCKT-000007', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', '', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-24 05:24:55', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, NULL, 'TCKT-000008', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-24 05:25:10', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, NULL, 'TCKT-000009', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Admin', '', '', NULL, NULL, '0', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-24 05:25:21', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, NULL, 'TCKT-000010', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, '0', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 12, '', 7, '2026-07-24 05:51:33', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 05:52:06'),
(11, NULL, 'TCKT-000011', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Admin', '', '', NULL, NULL, '0', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 12, '', 9, '2026-07-24 05:51:44', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 05:56:30', '2026-07-24 05:56:42'),
(12, NULL, 'TCKT-000012', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-24 05:51:52', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, NULL, 'TCKT-000013', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-24 05:52:44', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, NULL, 'TCKT-000014', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, '0', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-24 05:52:52', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 06:02:30', NULL),
(15, NULL, 'TCKT-000015', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, '0', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 8, '', 7, '2026-07-24 05:53:00', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 05:53:26'),
(16, NULL, 'TCKT-000016', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Admin', '', '', NULL, NULL, '0', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-24 05:56:59', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 06:13:52', NULL),
(17, NULL, 'TCKT-000017', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, '0', 2, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 12, '', 7, '2026-07-24 06:00:22', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 06:01:15', '2026-07-24 06:02:03'),
(18, NULL, 'TCKT-000018', NULL, 'branch_to_branch', 'Mega', 'Gale', '', 'Audit', '', '', NULL, NULL, '0', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '', NULL, '2026-07-24 07:17:43', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, NULL, 'TCKT-000019', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, 'sales invoice 001\r\nsales invoice 002', 2, 'normal', 'received', 'admin carl', 9, '2026-07-24 15:29:36', NULL, NULL, NULL, 'in good condition, full package, 3 boxes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-24 15:30:43', 'billing yvonne', 'billing yvonne', 'recevied complete item, 3 boxes.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'recevied complete item, 3 boxes.', 12, '', 7, '2026-07-24 07:27:00', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 07:28:06', '2026-07-24 07:33:00'),
(20, NULL, 'TCKT-000020', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', '', '', NULL, NULL, 'dawwadwawa', 1, 'normal', 'received', 'admin carl', 9, '2026-07-24 15:41:15', NULL, NULL, NULL, 'full package, 1 box', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-24 15:42:19', 'audit rosella, good condition 1 box, full package', 'audit rosella', 'received all item of gale 1 box package', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'received all item of gale 1 box package', 12, '', 10, '2026-07-24 07:37:57', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 07:38:07', '2026-07-24 07:43:56'),
(21, NULL, 'TCKT-000021', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, 'sale invoice 001', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-24 07:46:56', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 07:47:35', NULL),
(22, NULL, 'TCKT-000022', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, 'sale invoice 001', 1, 'normal', 'received', 'admin carl', 9, '2026-07-24 15:53:48', NULL, NULL, NULL, 'full package 1 box', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-24 15:57:00', 'delivered to and received by billing yvonne, 1 box', 'billing yvonne', 'receveid complete, 1 box', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'receveid complete, 1 box', 8, '', 7, '2026-07-24 07:52:29', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 07:52:46', '2026-07-24 07:57:42'),
(23, NULL, 'TCKT-000023', NULL, 'branch_to_branch', 'Noma', 'Mega', '', '', '', '', NULL, NULL, 'awwa', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-24 08:57:56', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-24 08:58:09', NULL),
(24, NULL, 'TCKT-000024', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', '', NULL, NULL, 'AWDAWDAWDAW', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 01:22:07', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 01:22:18', NULL),
(25, NULL, 'TCKT-000025', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Billing & Collection', '', 'PMMD', NULL, NULL, 'awdwdwadwa', 1, 'normal', 'admin_received', 'edawdwa', 9, '2026-07-27 10:25:48', NULL, NULL, NULL, 'wdwadawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 'ace salva', NULL, '2026-07-27 02:06:37', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, NULL, 'TCKT-000026', NULL, 'branch_to_branch', 'Noma', 'Gale', '', '', '', '', NULL, NULL, 'redrfewrew', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 02:20:38', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 02:20:51', NULL),
(27, NULL, 'TCKT-000027', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Treasury', 'ace salva', 'SC / BS', NULL, NULL, 'awdwadadad', 1, 'normal', 'received', 'awdawd', 9, '2026-07-27 10:25:05', NULL, NULL, NULL, 'adawd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-27 10:43:45', 'awdawdawdawdwa', 'DWDWAD', 'DWADWAD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DWADWAD', 8, '', 17, '2026-07-27 02:23:56', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 02:24:41', '2026-07-28 04:44:58'),
(28, NULL, 'TCKT-000028', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Production', 'awdwadawd', 'DRIVER-EDWIN', NULL, NULL, 'awdawdawd', 1, 'normal', 'return_in_transit', 'aaaaaaa', 9, '2026-07-27 10:30:20', NULL, NULL, NULL, 'aaaaa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-27 10:44:10', 'dsawdawdawd', NULL, NULL, 'awdawdawdwadawdawdawd', 18, '2026-07-29 10:02:05', NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 02:29:36', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 02:30:00', NULL),
(29, NULL, 'TCKT-000029', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Accounting', 'awdwadwa', 'PMMD', NULL, NULL, 'awdawd', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 02:49:52', '2026-07-27 11:16:14', 1, 1, 8, '2026-07-27 11:16:14', 8, '2026-07-27 11:16:14', 'dadadawdwa', 'approved', 8, '2026-07-27 11:16:14', 'dadadawdwa', NULL, '2026-07-27 11:16:14', NULL, NULL, NULL),
(30, NULL, 'TCKT-000030', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Stock Control / Stock Management', 'swawd', 'DRIVER-EUGENE', NULL, NULL, 'awdawd', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 03:30:11', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 03:30:41', NULL),
(31, NULL, 'TCKT-000031', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Online', 'AWDWADW', 'SC / BS', NULL, NULL, 'WDWDWD', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 03:32:36', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 05:52:40', NULL),
(32, NULL, 'TCKT-000032', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Audit', 'awdwad', 'OFFICE STAFF', NULL, NULL, 'awdawdwa', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 04:04:14', '2026-07-27 14:42:06', 0, 0, NULL, NULL, NULL, NULL, NULL, 'cancelled', 8, '2026-07-27 12:04:45', 'awdwadwad', 8, '2026-07-27 12:05:20', 'Cancelled by requesting branch', NULL, NULL),
(33, NULL, 'TCKT-000033', NULL, 'ho_to_branch', 'Head Office', 'Noma', '', 'Audit', 'awdawd', 'DRIVER-EDWIN', NULL, NULL, 'awdawdawd', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 05:07:17', '2026-07-27 15:43:49', 1, 1, 1, '2026-07-27 15:43:49', 1, '2026-07-27 15:43:49', 'ddwdwadwad', 'approved', 8, '2026-07-27 14:34:27', 'ddwdwadwad', 1, '2026-07-27 15:43:49', '', NULL, NULL),
(34, NULL, 'TCKT-000034', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Stock Control / Stock Management', 'awdawdwa', 'ADL', 8, '2026-07-30 09:17:21', 'awdwadawd', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 09:10:46', '2026-07-30 09:17:21', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27 09:40:22', NULL),
(35, NULL, 'TCKT-000035', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'BT (Branch Transfer)', 'awdawdw', 'LOG', 8, '2026-07-29 14:48:07', 'awdwadwa', 1, 'normal', 'in_transit_to_department', 'admin carl', 9, '2026-07-29 14:49:21', NULL, NULL, NULL, 'esfesfesfesfesfesf', 'opened_checked', 9, '2026-07-29 14:50:16', 'open the pouch and checked the items', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-29 14:50:53', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 09:40:41', '2026-07-29 14:48:07', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 06:48:20', NULL),
(36, NULL, 'TCKT-000036', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Treasury', 'awdwad', 'DRIVER-EUGENE', NULL, NULL, 'sefeasfsefefefadfawdsaw', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 10:08:23', '2026-07-29 15:06:55', 1, 1, 8, '2026-07-28 08:35:11', 8, '2026-07-28 08:35:11', 'dawdawdawdawdwadaw', 'approved', 8, '2026-07-28 08:35:11', 'dawdawdawdawdwadaw', 1, '2026-07-29 15:06:55', '', NULL, NULL),
(37, NULL, 'TCKT-000037', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Audit', 'wadwad', 'MR. SPEEDY', 1, '2026-07-29 13:13:18', 'wadwadwadaw', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-27 10:26:54', '2026-07-29 13:13:18', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:28:42', NULL),
(38, NULL, 'TCKT-000038', NULL, 'branch_to_branch', 'Noma', 'Gale', '', '', 'awdwad', 'MR. SPEEDY', NULL, NULL, 'wadawdwadwa', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-28 01:47:19', '2026-07-29 15:07:35', 1, 1, 8, '2026-07-29 15:07:35', 8, '2026-07-29 15:07:35', 'awdwadwaawd', 'pending', 8, '2026-07-29 15:07:35', 'awdwadwaawd', NULL, NULL, NULL, NULL, NULL),
(39, NULL, 'TCKT-000039', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', 'ace salva', 'PMMD', NULL, NULL, 'sales invoice 001\r\nsales invoice 002', 2, 'normal', 'received', 'admin carl', 9, '2026-07-28 14:02:34', NULL, NULL, NULL, 'complete full package', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-28 14:02:55', 'billing yvonne', 'billing yvonne', 'complete items', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'complete items', 12, '', 7, '2026-07-28 05:59:12', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 05:59:40', '2026-07-28 06:03:58'),
(40, NULL, 'TCKT-000040', NULL, 'ho_to_branch', 'Head Office', 'Man2', '', 'Audit', 'GRDGRDGDRG', 'OFFICE STAFF', NULL, NULL, 'RDGDRGRDG', 1, 'normal', 'in_transit_to_department', 'efefefesfsef', 21, '2026-07-28 17:30:36', NULL, NULL, NULL, 'sefesfesfse', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2026-07-28 17:30:55', 'weadawedwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-28 06:13:02', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 06:13:32', NULL),
(41, NULL, 'TCKT-000041', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Audit', 'ace salva', 'OFFICE STAFF', NULL, NULL, 'DSADADWADWADW', 1, 'urgent', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-28 06:40:47', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 06:47:39', NULL),
(42, NULL, 'TCKT-000042', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', 'ace salva', 'PMMD', NULL, NULL, 'sales invoice 001\r\nsales invoice 002', 2, 'normal', 'received', 'admin carl', 9, '2026-07-28 15:48:20', NULL, NULL, NULL, 'Physical Receive', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-28 15:49:10', 'billing yvonne', 'billing yvonne', 'received complete', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'received complete', 12, '', 7, '2026-07-28 07:19:35', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-28 07:20:55', '2026-07-28 07:52:28'),
(43, NULL, 'TCKT-000043', NULL, 'ho_to_branch', 'Head Office', 'Gale', '', 'Billing & Collection', 'AWDWADAWD', 'DRIVER-EDWIN', NULL, NULL, 'WADWAD', 1, 'normal', 'received', 'wadwad', 21, '2026-07-29 10:54:00', NULL, NULL, NULL, 'wadwadwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2026-07-29 10:54:13', 'wadwa', 'awdwadwadwa', 'awdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'awdawdw', 1, '', 12, '2026-07-29 02:50:56', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 02:51:18', '2026-07-29 02:54:51'),
(44, NULL, 'TCKT-000044', NULL, 'department_to_department', 'Stock Control / Stock Management', 'Audit', '', 'Audit', 'wadwad', 'SC / BS', NULL, NULL, 'wdwad', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '', NULL, '2026-07-29 03:02:06', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, NULL, 'TCKT-000045', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'awdwdw', 'LOG', 9, '2026-07-29 15:24:18', 'wadwad', 1, 'normal', 'in_transit_to_department', 'awdwad', 9, '2026-07-29 12:21:50', NULL, NULL, NULL, 'wdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-29 12:22:02', 'wadawdwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-29 03:36:02', '2026-07-29 15:24:18', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 03:38:23', NULL),
(46, NULL, 'TCKT-000046', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'AWDWAD', 'DRIVER-GILBERT', 12, '2026-07-30 08:00:25', 'AWDWADWAD', 1, 'normal', 'admin_received', 'wadawd', 9, '2026-07-30 08:10:01', NULL, NULL, NULL, 'awdwad', 'received_sealed', 9, '2026-07-30 08:10:01', 'awdaw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-29 03:56:14', '2026-07-30 08:00:25', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 00:00:06', NULL),
(47, 45, 'TCKT-000047', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'ADMIN STAFF', '', NULL, NULL, 'teteterwrt', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '', NULL, '2026-07-29 04:19:22', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 46, 'TCKT-000048', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'BRANCH STAFF GALE', '', NULL, NULL, 'awdawdwad', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-29 04:20:34', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 48, 'TCKT-000049', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'ADMIN STAFF', '', NULL, NULL, 'awdww', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '', NULL, '2026-07-29 05:23:39', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 47, 'TCKT-000050', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'ADMIN STAFF', '', NULL, NULL, 'fffgghf', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '', 1, '2026-07-29 07:24:58', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 07:42:51'),
(51, 47, 'TCKT-000051', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Audit', 'ADMIN STAFF', '', NULL, NULL, 'rtgrtrtr', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '', 1, '2026-07-29 07:25:44', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 07:44:07'),
(52, NULL, 'TCKT-000052', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ace salva', 'ADMIN', 1, '2026-07-29 15:45:53', 'AWDWAAD', 1, 'normal', 'in_transit_to_department', 'admin carl', 1, '2026-07-29 16:09:55', NULL, NULL, NULL, 'wadwadwa', 'arrived_open_damaged', 9, '2026-07-30 08:07:05', 'wdawdw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-07-30 08:07:53', 'awdwadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-29 07:45:30', '2026-07-29 15:45:53', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 07:46:12', NULL),
(53, 52, 'TCKT-000053', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, 'WWDWADWAD', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-29 07:46:45', '2026-07-29 16:05:15', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 52, 'TCKT-000054', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, '0', 2, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', 1, '2026-07-29 08:07:06', '2026-07-29 16:13:55', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 08:13:55'),
(55, 52, 'TCKT-000055', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, '0', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', 1, '2026-07-29 08:07:43', '2026-07-29 16:13:44', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 08:13:44'),
(56, 52, 'TCKT-000056', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, '0', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', 1, '2026-07-29 08:09:04', '2026-07-29 16:09:19', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-29 08:09:19'),
(57, 52, 'TCKT-000057', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, 'wadwadwadawdawdawdwadwa', 2, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-29 08:14:23', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(58, 52, 'TCKT-000058', NULL, 'branch_to_ho', 'Kina', 'Head Office', '', 'Billing & Collection', 'ADMINISTRATOR EDISON', '', NULL, NULL, 'awdwaawdawdawdawdwadawd\r\nawdawdawawawdawdawdwadaw\r\ndwadwadwadawdawdawd\r\nawdawdawdawawdwad\r\nawdawdawdawdawdawdawdawdaw\r\nawdawdawdawdawdwadawdawdaw\r\ndawdawdawdawdawdawdawdawd', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-29 08:14:52', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(59, 34, 'TCKT-000059', NULL, 'branch_to_ho', 'Noma', 'Head Office', '', 'Stock Control / Stock Management', 'NOMA STAFF ACE', '', NULL, NULL, 'DWDWADADWADWADWADWAD', 2, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '', NULL, '2026-07-30 01:16:23', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(60, NULL, 'TCKT-000060', NULL, 'branch_to_ho', 'Gale', 'Head Office', '', 'Billing & Collection', 'q2dwwawadwd', 'W EXRESS / DHL', 12, '2026-07-30 10:37:25', 'awdwadwad', 1, 'normal', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '', NULL, '2026-07-30 02:35:07', '2026-07-30 10:37:25', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(61, NULL, 'TCKT-000061', NULL, 'branch_to_branch', 'Gale', 'Ango', 'Noma', '', 'wadwadw', 'SC / BS', 12, '2026-07-30 11:18:47', 'wadwadwa', 1, 'normal', 'received', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'efefefefes', 8, '2026-07-30 11:20:15', 'wdwadwadawd', 'branch ango staff ace', 22, '2026-07-30 11:26:06', 'wdadwad', NULL, NULL, NULL, 'branch ango staff ace', 'wdadwad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wdadwad', 12, '', 22, '2026-07-30 03:10:04', '2026-07-30 11:18:47', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 03:19:02', '2026-07-30 03:26:06'),
(62, NULL, 'TCKT-000062', NULL, 'branch_to_branch', 'Ango', 'Gale', 'Noma', '', 'wadwadawdawdaw', 'ADL', 1, '2026-07-30 12:28:41', 'dawwadawawd', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, '', NULL, '2026-07-30 03:39:49', '2026-07-30 12:28:41', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 04:28:52', NULL),
(63, NULL, 'TCKT-000063', 'BRH-20260730-062228-6EE2', 'branch_to_branch', 'Ango', 'Gale', 'Noma', '', 'ZSDSZCSZCSZC', 'SC / BS', 1, '2026-07-30 12:24:08', 'XCSCSZCSZ', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-30 04:22:28', '2026-07-30 12:24:08', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 04:30:03', NULL),
(64, NULL, 'TCKT-000064', 'BRH-20260730-062228-6EE2', 'branch_to_branch', 'Ango', 'Kina', 'Noma', '', 'ZSDSZCSZCSZC', 'ADMIN', 1, '2026-07-30 12:25:24', 'CSZCSZCS', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-30 04:22:28', '2026-07-30 12:25:24', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 04:29:42', NULL),
(65, NULL, 'TCKT-000065', 'BRH-20260730-062228-6EE2', 'branch_to_branch', 'Ango', 'Man', 'Noma', '', 'ZSDSZCSZCSZC', 'SC / BS', 1, '2026-07-30 12:25:07', 'SCSZCSZ', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-30 04:22:28', '2026-07-30 12:25:07', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 04:29:25', NULL),
(66, NULL, 'TCKT-000066', 'BRH-20260730-062228-6EE2', 'branch_to_branch', 'Ango', 'Man2', 'Noma', '', 'ZSDSZCSZCSZC', 'SC / BS', 1, '2026-07-30 12:24:30', 'ZSCSZCS', 1, 'normal', 'in_transit', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '', NULL, '2026-07-30 04:22:28', '2026-07-30 12:24:30', 0, 0, NULL, NULL, NULL, NULL, NULL, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-30 04:29:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_attachments`
--

CREATE TABLE `ticket_attachments` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_attachments`
--

INSERT INTO `ticket_attachments` (`id`, `ticket_id`, `original_name`, `stored_name`, `file_size`, `uploaded_by`, `uploaded_at`) VALUES
(1, 1, 'NOMA.xlsx', '37dee09f7af2a4dbc5aef43101d9865b.xlsx', 2645245, 1, '2026-07-24 01:34:53'),
(2, 2, 'NOMA.xlsx', 'bd22fea12d3b8cb194ffd001e99e819a.xlsx', 2645245, 1, '2026-07-24 01:37:27'),
(3, 3, 'MEGA.xlsx', '5818a25b09b88935f3bb8377743e342a.xlsx', 2647469, 1, '2026-07-24 01:41:11'),
(6, 6, 'NOMA.xlsx', 'df5c0807ebaec614f77b4ab1333a8e07.xlsx', 2645245, 1, '2026-07-24 05:02:38'),
(7, 7, 'NOMA.xlsx', 'dc588f00be5c1db34ee1f368b324fb56.xlsx', 2645245, 12, '2026-07-24 05:24:55'),
(8, 8, 'IR.pdf', '0a2150e9e50518c2f08b6883d9ad757e.pdf', 1887143, 12, '2026-07-24 05:25:10'),
(9, 9, 'IR.pdf', '5ef0dc48d28e56a67a461c7cd7ff41f0.pdf', 1887143, 12, '2026-07-24 05:25:21'),
(10, 17, 'LCNA.xlsx', '10c3f009e9208c6ac71ec7dc2a9f8022.xlsx', 67798, 12, '2026-07-24 06:00:22'),
(11, 17, 'Stock Status-20260720120707.xlsx', '1ab95b1ae5e507ea20e666b9371ae44c.xlsx', 54256, 12, '2026-07-24 06:00:22'),
(12, 18, 'labletter2.pdf', 'c6c34a127079014c642c64a623691839.pdf', 1887143, 13, '2026-07-24 07:17:43'),
(13, 19, 'LCNA.xlsx', '822c94ec3ad45005fc9adc8c0c3c4cd5.xlsx', 67798, 12, '2026-07-24 07:27:00'),
(14, 19, 'NOMA.xlsx', '3ba78eaa78b9b179ba2611e47095836f.xlsx', 2645245, 12, '2026-07-24 07:27:00'),
(15, 19, 'IR.pdf', 'cc3052a9bc3ac71d5502c46bbcab98e3.pdf', 1887143, 9, '2026-07-24 07:29:36'),
(16, 19, 'IR.pdf', 'ad0fbb2eff8d2fd3caa1e7c3253734e9.pdf', 1887143, 9, '2026-07-24 07:30:43'),
(17, 19, 'IR.pdf', 'f15bac62397c1145846eb2245487b72d.pdf', 1887143, 7, '2026-07-24 07:33:00'),
(18, 20, 'IR.pdf', '63cf29856dcbbcfdd3889eda6c6fc76c.pdf', 1887143, 12, '2026-07-24 07:37:57'),
(19, 20, 'labletter2.pdf', '1f263ce27c9c4a543fab9d756c142698.pdf', 1887143, 9, '2026-07-24 07:41:15'),
(20, 20, 'IR.pdf', '57a48cae51ac9660f8a83521132cdd51.pdf', 1887143, 9, '2026-07-24 07:42:19'),
(21, 20, 'IR.pdf', '88725d7220e83fe1f0033223e9627b41.pdf', 1887143, 10, '2026-07-24 07:43:56'),
(22, 21, 'IR.pdf', 'fa8429d9a40c23a89736c85a243f3f48.pdf', 1887143, 8, '2026-07-24 07:46:56'),
(23, 22, 'IR.pdf', '03c936a6d1734289e0529c9145aed628.pdf', 1887143, 8, '2026-07-24 07:52:29'),
(24, 22, 'IR.pdf', '0cf13cebeda677ff232d7e544754d00e.pdf', 1887143, 9, '2026-07-24 07:53:48'),
(25, 22, 'IR.pdf', '709d6604b63dff64d0f2551819b0a5a1.pdf', 1887143, 9, '2026-07-24 07:57:00'),
(26, 22, 'IR.pdf', 'e9bd15adf059c9a09dd594fb9189b89b.pdf', 1887143, 7, '2026-07-24 07:57:42'),
(27, 23, 'IR.pdf', '55d95c25e678be26a34a44249a3c1a2b.pdf', 1887143, 8, '2026-07-24 08:57:56'),
(28, 24, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', '909adec017d0e6d77991b11abed36a00.xls', 657408, 8, '2026-07-27 01:22:07'),
(29, 25, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', 'b61886140436836127623c6474e46ecb.xls', 657408, 8, '2026-07-27 02:06:37'),
(30, 27, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', '78866d325b94acc50ab60caf30703621.xls', 657408, 8, '2026-07-27 02:23:56'),
(31, 39, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', 'bf5ca5e0e6c01fdc0a85c945dc0150ff.xls', 657408, 12, '2026-07-28 05:59:12'),
(32, 39, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'a9161ee116bed9fa45ef8790b6d61ad8.xls', 657408, 12, '2026-07-28 05:59:12'),
(33, 39, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '2bbed6e05a7939f8245c1732f872c022.xls', 657408, 9, '2026-07-28 06:02:36'),
(34, 39, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'b474f579d847858df945e4e5d61c7062.xls', 657408, 9, '2026-07-28 06:02:59'),
(35, 39, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '6746ea92399537d1213839b844be0231.xls', 657408, 7, '2026-07-28 06:04:04'),
(36, 42, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'a6711cb26750d4e6e24641595cd7daab.xls', 657408, 12, '2026-07-28 07:19:35'),
(37, 42, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA.xls', 'b9e9c7a30c968ea99ac452b57e0645f7.xls', 657408, 12, '2026-07-28 07:19:35'),
(38, 42, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '8ab3d4a6384eeba3d0d7c4aa4074db5b.xls', 657408, 9, '2026-07-28 07:48:22'),
(39, 42, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'c8f4a3ed6699e5157b14969df09031af.xls', 657408, 9, '2026-07-28 07:49:14'),
(40, 42, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '29358649fdda94db67fd611ec7be26f9.xls', 657408, 7, '2026-07-28 07:52:35'),
(41, 40, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'eb681c1eccf0c492160e19126e504dd8.xls', 657408, 21, '2026-07-28 09:30:40'),
(42, 40, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'ae4b51c32f58f5c14b3906ae168c358e.xls', 657408, 21, '2026-07-28 09:30:59'),
(43, 43, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '1a1d0d57d2de1d5e4b92af130182e10f.xls', 657408, 1, '2026-07-29 02:50:56'),
(44, 54, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '92e36c9ff0bdb0763e063b45ba0bcde0.xls', 657408, 1, '2026-07-29 08:07:06'),
(45, 56, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '99e11967770f87e5952ee90386f784b6.xls', 657408, 1, '2026-07-29 08:09:04'),
(46, 57, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '9d91f1df13aabb296dca4048ec6435fc.xls', 657408, 1, '2026-07-29 08:14:23'),
(47, 59, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'e1788b070d3cc279a349cf99aca8eac7.xls', 657408, 8, '2026-07-30 01:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_comments`
--

CREATE TABLE `ticket_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_comments`
--

INSERT INTO `ticket_comments` (`id`, `ticket_id`, `user_id`, `comment`, `created_at`) VALUES
(1, 31, 8, 'heee', '2026-07-27 05:32:05'),
(2, 31, 9, 'okay kulan po ito', '2026-07-27 05:33:39'),
(3, 37, 8, 'awdwadwa', '2026-07-28 00:28:20'),
(4, 22, 8, 'awdwdwa', '2026-07-28 01:25:15'),
(5, 39, 12, 'fdsfdsfdsfdf', '2026-07-28 06:05:01'),
(6, 42, 12, 'missing files invoiice 002', '2026-07-28 07:43:26'),
(7, 42, 7, 'missing files confirm', '2026-07-28 07:52:00'),
(8, 47, 12, 'wadwdwadwa\r\nwadwadwadwa\r\nawdawdawd', '2026-07-29 08:54:42');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_options`
--

CREATE TABLE `ticket_options` (
  `id` int(11) NOT NULL,
  `option_type` varchar(40) NOT NULL,
  `option_label` varchar(150) NOT NULL,
  `branch_name` varchar(100) NOT NULL DEFAULT '',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_options`
--

INSERT INTO `ticket_options` (`id`, `option_type`, `option_label`, `is_active`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'delivery_method', 'ADL', 1, 10, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:47:29'),
(2, 'delivery_method', 'DRIVER-EDWIN', 1, 20, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(3, 'delivery_method', 'DRIVER-EUGENE', 1, 30, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(4, 'delivery_method', 'DRIVER-GILBERT', 1, 40, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(5, 'delivery_method', 'LGT', 1, 50, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(6, 'delivery_method', 'LOG', 1, 60, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(7, 'delivery_method', 'MR. SPEEDY', 1, 70, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(8, 'delivery_method', 'OFFICE STAFF', 1, 80, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(9, 'delivery_method', 'PMMD', 1, 90, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(10, 'delivery_method', 'SC / BS', 1, 100, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(11, 'delivery_method', 'SCD', 1, 110, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(12, 'delivery_method', 'W EXRESS / DHL', 1, 120, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(13, 'department', 'Billing & Collection', 1, 41, 1, 1, '2026-07-29 03:34:58', '2026-07-29 23:51:51'),
(14, 'department', 'Admin', 1, 20, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(15, 'department', 'Audit', 1, 30, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(16, 'department', 'Accounting', 1, 40, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(17, 'department', 'Treasury', 1, 61, 1, 1, '2026-07-29 03:34:58', '2026-07-29 23:53:03'),
(18, 'department', 'Stock Control / Stock Management', 1, 60, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(19, 'department', 'Production', 1, 70, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(20, 'department', 'Online', 1, 80, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(21, 'department', 'Marketing & Creatives', 1, 43, 1, 1, '2026-07-29 03:34:58', '2026-07-29 23:52:40'),
(22, 'department', 'BT (Branch Transfer)', 1, 42, 1, 1, '2026-07-29 03:34:58', '2026-07-29 23:52:07'),
(23, 'department', 'MIS', 1, 44, 1, 1, '2026-07-29 03:34:58', '2026-07-29 23:52:45'),
(24, 'request_category', 'Supplies / Materials', 1, 10, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(25, 'request_category', 'Document / Certificate', 1, 20, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(26, 'request_category', 'Approval / Authorization', 1, 30, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(27, 'request_category', 'System / Account Access', 1, 40, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(28, 'request_category', 'Data / Report', 1, 50, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(29, 'request_category', 'Marketing Collateral', 1, 60, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(30, 'request_category', 'Branch Transfer', 1, 70, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(31, 'request_category', 'Finance / Billing Concern', 1, 80, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(32, 'request_category', 'Other Request', 1, 90, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(33, 'service_category', 'IT Support', 1, 10, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(34, 'service_category', 'Facilities / Maintenance', 1, 20, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(35, 'service_category', 'Marketing & Creatives', 1, 30, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(36, 'service_category', 'Administrative Support', 1, 40, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(37, 'service_category', 'Stock / Inventory Support', 1, 50, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(38, 'service_category', 'Branch Transfer Support', 1, 60, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(39, 'service_category', 'Equipment / Technical Service', 1, 70, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(40, 'service_category', 'Other Service', 1, 80, 1, 1, '2026-07-29 03:34:58', '2026-07-29 03:34:58'),
(81, 'delivery_method', 'ADMIN', 1, 1, 1, 1, '2026-07-29 07:27:17', '2026-07-29 07:27:26'),
(82, 'department', 'PMMD', 1, 69, 1, 1, '2026-07-30 00:35:45', '2026-07-30 00:36:07');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_sla`
--

CREATE TABLE `ticket_sla` (
  `id` int(10) UNSIGNED NOT NULL,
  `module_type` varchar(20) NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `ticket_no` varchar(40) NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `policy_id` int(10) UNSIGNED DEFAULT NULL,
  `sla_started_at` datetime NOT NULL,
  `response_due_at` datetime NOT NULL,
  `resolution_due_at` datetime NOT NULL,
  `first_response_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `paused_at` datetime DEFAULT NULL,
  `total_paused_minutes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `response_warning_sent_at` datetime DEFAULT NULL,
  `response_breached_at` datetime DEFAULT NULL,
  `resolution_warning_sent_at` datetime DEFAULT NULL,
  `resolution_breached_at` datetime DEFAULT NULL,
  `escalation_level` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `last_escalated_at` datetime DEFAULT NULL,
  `last_reminder_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_sla`
--

INSERT INTO `ticket_sla` (`id`, `module_type`, `ticket_id`, `ticket_no`, `priority`, `policy_id`, `sla_started_at`, `response_due_at`, `resolution_due_at`, `first_response_at`, `completed_at`, `cancelled_at`, `paused_at`, `total_paused_minutes`, `response_warning_sent_at`, `response_breached_at`, `resolution_warning_sent_at`, `resolution_breached_at`, `escalation_level`, `last_escalated_at`, `last_reminder_at`, `created_at`, `updated_at`) VALUES
(1, 'delivery', 1, 'TCKT-000001', 'normal', 2, '2026-07-24 09:34:53', '2026-07-24 13:34:53', '2026-07-26 09:34:53', NULL, '2026-07-24 09:36:26', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(2, 'delivery', 2, 'TCKT-000002', 'normal', 2, '2026-07-24 09:37:27', '2026-07-24 13:37:27', '2026-07-26 09:37:27', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:21:26', NULL, '2026-07-28 14:21:28', 2, '2026-07-28 14:21:30', '2026-07-30 07:45:51', '2026-07-28 14:21:20', '2026-07-30 07:45:51'),
(3, 'delivery', 3, 'TCKT-000003', 'normal', 2, '2026-07-24 09:41:11', '2026-07-24 13:41:11', '2026-07-26 09:41:11', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:21:34', NULL, '2026-07-28 14:21:38', 2, '2026-07-28 14:21:40', '2026-07-30 07:45:53', '2026-07-28 14:21:20', '2026-07-30 07:45:53'),
(4, 'delivery', 4, 'TCKT-000004', 'normal', 2, '2026-07-24 10:13:06', '2026-07-24 14:13:06', '2026-07-26 10:13:06', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:21:44', NULL, '2026-07-28 14:21:48', 2, '2026-07-28 14:21:50', '2026-07-30 07:45:55', '2026-07-28 14:21:20', '2026-07-30 07:45:55'),
(5, 'delivery', 5, 'TCKT-000005', 'normal', 2, '2026-07-24 10:20:24', '2026-07-24 14:20:24', '2026-07-26 10:20:24', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:21:54', NULL, '2026-07-28 14:21:58', 2, '2026-07-28 14:22:00', '2026-07-30 07:45:58', '2026-07-28 14:21:20', '2026-07-30 07:45:58'),
(6, 'delivery', 6, 'TCKT-000006', 'normal', 2, '2026-07-24 13:02:38', '2026-07-24 17:02:38', '2026-07-26 13:02:38', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:03', NULL, '2026-07-28 14:22:05', 2, '2026-07-28 14:22:07', '2026-07-30 07:46:00', '2026-07-28 14:21:20', '2026-07-30 07:46:00'),
(7, 'delivery', 7, 'TCKT-000007', 'normal', 2, '2026-07-24 13:24:55', '2026-07-24 17:24:55', '2026-07-26 13:24:55', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:09', NULL, '2026-07-28 14:22:11', 2, '2026-07-28 14:22:13', '2026-07-30 07:46:04', '2026-07-28 14:21:20', '2026-07-30 07:46:04'),
(8, 'delivery', 8, 'TCKT-000008', 'normal', 2, '2026-07-24 13:25:10', '2026-07-24 17:25:10', '2026-07-26 13:25:10', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:15', NULL, '2026-07-28 14:22:17', 2, '2026-07-28 14:22:19', '2026-07-30 07:46:08', '2026-07-28 14:21:20', '2026-07-30 07:46:08'),
(9, 'delivery', 9, 'TCKT-000009', 'normal', 2, '2026-07-24 13:25:21', '2026-07-24 17:25:21', '2026-07-26 13:25:21', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:23', NULL, '2026-07-28 14:22:27', 2, '2026-07-28 14:22:29', '2026-07-30 07:46:10', '2026-07-28 14:21:20', '2026-07-30 07:46:10'),
(10, 'delivery', 10, 'TCKT-000010', 'normal', 2, '2026-07-24 13:51:33', '2026-07-24 17:51:33', '2026-07-26 13:51:33', NULL, '2026-07-24 13:52:06', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(11, 'delivery', 11, 'TCKT-000011', 'normal', 2, '2026-07-24 13:51:44', '2026-07-24 17:51:44', '2026-07-26 13:51:44', '2026-07-24 13:56:30', '2026-07-24 13:56:42', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(12, 'delivery', 12, 'TCKT-000012', 'normal', 2, '2026-07-24 13:51:52', '2026-07-24 17:51:52', '2026-07-26 13:51:52', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:31', NULL, '2026-07-28 14:22:33', 2, '2026-07-28 14:22:35', '2026-07-30 07:46:15', '2026-07-28 14:21:20', '2026-07-30 07:46:15'),
(13, 'delivery', 13, 'TCKT-000013', 'normal', 2, '2026-07-24 13:52:44', '2026-07-24 17:52:44', '2026-07-26 13:52:44', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:22:39', NULL, '2026-07-28 14:22:43', 2, '2026-07-28 14:22:47', '2026-07-30 07:46:19', '2026-07-28 14:21:20', '2026-07-30 07:46:19'),
(14, 'delivery', 14, 'TCKT-000014', 'normal', 2, '2026-07-24 13:52:52', '2026-07-24 17:52:52', '2026-07-26 13:52:52', '2026-07-24 14:02:30', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-07-28 14:22:51', 2, '2026-07-28 14:22:54', '2026-07-30 07:46:23', '2026-07-28 14:21:20', '2026-07-30 07:46:23'),
(15, 'delivery', 15, 'TCKT-000015', 'normal', 2, '2026-07-24 13:53:00', '2026-07-24 17:53:00', '2026-07-26 13:53:00', NULL, '2026-07-24 13:53:26', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(16, 'delivery', 16, 'TCKT-000016', 'normal', 2, '2026-07-24 13:56:59', '2026-07-24 17:56:59', '2026-07-26 13:56:59', '2026-07-24 14:13:52', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-07-28 14:22:58', 2, '2026-07-28 14:23:00', '2026-07-30 07:46:25', '2026-07-28 14:21:20', '2026-07-30 07:46:25'),
(17, 'delivery', 17, 'TCKT-000017', 'normal', 2, '2026-07-24 14:00:22', '2026-07-24 18:00:22', '2026-07-26 14:00:22', '2026-07-24 14:01:15', '2026-07-24 14:02:03', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(18, 'delivery', 18, 'TCKT-000018', 'normal', 2, '2026-07-24 15:17:43', '2026-07-24 19:17:43', '2026-07-26 15:17:43', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:23:02', NULL, '2026-07-28 14:23:04', 2, '2026-07-28 14:23:06', '2026-07-30 07:46:27', '2026-07-28 14:21:20', '2026-07-30 07:46:27'),
(19, 'delivery', 19, 'TCKT-000019', 'normal', 2, '2026-07-24 15:27:00', '2026-07-24 19:27:00', '2026-07-26 15:27:00', '2026-07-24 15:28:06', '2026-07-24 15:33:00', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(20, 'delivery', 20, 'TCKT-000020', 'normal', 2, '2026-07-24 15:37:57', '2026-07-24 19:37:57', '2026-07-26 15:37:57', '2026-07-24 15:38:07', '2026-07-24 15:43:56', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(21, 'delivery', 21, 'TCKT-000021', 'normal', 2, '2026-07-24 15:46:56', '2026-07-24 19:46:56', '2026-07-26 15:46:56', '2026-07-24 15:47:35', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-07-28 14:23:10', 2, '2026-07-28 14:23:12', '2026-07-30 07:46:31', '2026-07-28 14:21:20', '2026-07-30 07:46:31'),
(22, 'delivery', 22, 'TCKT-000022', 'normal', 2, '2026-07-24 15:52:29', '2026-07-24 19:52:29', '2026-07-26 15:52:29', '2026-07-24 15:52:46', '2026-07-24 15:57:42', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(23, 'delivery', 23, 'TCKT-000023', 'normal', 2, '2026-07-24 16:57:56', '2026-07-24 20:57:56', '2026-07-26 16:57:56', '2026-07-24 16:58:09', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-07-28 14:23:14', 2, '2026-07-28 14:23:16', '2026-07-30 07:46:33', '2026-07-28 14:21:20', '2026-07-30 07:46:33'),
(24, 'delivery', 24, 'TCKT-000024', 'normal', 2, '2026-07-27 09:22:07', '2026-07-27 13:22:07', '2026-07-29 09:22:07', '2026-07-27 09:22:18', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 09:09:31', '2026-07-29 15:26:30', 2, '2026-07-29 16:46:28', '2026-07-30 07:46:45', '2026-07-28 14:21:20', '2026-07-30 07:46:45'),
(25, 'delivery', 25, 'TCKT-000025', 'normal', 2, '2026-07-27 10:06:37', '2026-07-27 14:06:37', '2026-07-29 10:06:37', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:23:20', '2026-07-29 09:09:35', '2026-07-29 16:06:42', 2, '2026-07-30 07:46:47', '2026-07-30 07:46:47', '2026-07-28 14:21:20', '2026-07-30 07:46:47'),
(26, 'delivery', 26, 'TCKT-000026', 'normal', 2, '2026-07-27 10:20:38', '2026-07-27 14:20:38', '2026-07-29 10:20:38', '2026-07-27 10:20:51', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 09:09:37', '2026-07-29 16:46:32', 2, '2026-07-30 07:46:49', '2026-07-30 07:46:49', '2026-07-28 14:21:20', '2026-07-30 07:46:49'),
(27, 'delivery', 27, 'TCKT-000027', 'normal', 2, '2026-07-27 10:23:56', '2026-07-27 14:23:56', '2026-07-29 10:23:56', '2026-07-27 10:24:41', '2026-07-28 12:44:58', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(28, 'delivery', 28, 'TCKT-000028', 'normal', 2, '2026-07-27 10:29:36', '2026-07-27 14:29:36', '2026-07-29 10:29:36', '2026-07-27 10:30:00', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 09:09:39', '2026-07-29 16:46:36', 2, '2026-07-30 07:46:53', '2026-07-30 07:46:53', '2026-07-28 14:21:20', '2026-07-30 07:46:53'),
(29, 'delivery', 29, 'TCKT-000029', 'normal', 2, '2026-07-27 10:49:52', '2026-07-27 14:49:52', '2026-07-29 10:49:52', NULL, NULL, '2026-07-28 08:21:20', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(30, 'delivery', 30, 'TCKT-000030', 'normal', 2, '2026-07-27 11:30:11', '2026-07-27 15:30:11', '2026-07-29 11:30:11', '2026-07-27 11:30:41', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 09:09:44', '2026-07-30 07:46:58', 2, '2026-07-30 07:47:00', '2026-07-30 07:47:00', '2026-07-28 14:21:20', '2026-07-30 07:47:00'),
(31, 'delivery', 31, 'TCKT-000031', 'normal', 2, '2026-07-27 11:32:36', '2026-07-27 15:32:36', '2026-07-29 11:32:36', '2026-07-27 13:52:40', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 09:09:48', '2026-07-30 07:47:04', 2, '2026-07-30 07:47:06', '2026-07-30 07:47:06', '2026-07-28 14:21:20', '2026-07-30 07:47:06'),
(32, 'delivery', 32, 'TCKT-000032', 'normal', 2, '2026-07-27 12:04:14', '2026-07-27 16:04:14', '2026-07-29 12:04:14', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-28 14:35:33', '2026-07-29 09:09:52', '2026-07-30 07:47:10', 2, '2026-07-30 07:47:14', '2026-07-30 07:47:14', '2026-07-28 14:21:20', '2026-07-30 07:47:14'),
(33, 'delivery', 33, 'TCKT-000033', 'normal', 2, '2026-07-27 13:07:17', '2026-07-27 17:07:17', '2026-07-29 13:07:17', NULL, NULL, '2026-07-28 08:21:20', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(34, 'delivery', 34, 'TCKT-000034', 'normal', 2, '2026-07-27 17:10:46', '2026-07-27 21:10:46', '2026-07-29 17:10:46', '2026-07-27 17:40:22', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 11:34:52', '2026-07-30 07:47:18', 2, '2026-07-30 07:47:20', '2026-07-30 07:47:20', '2026-07-28 14:21:20', '2026-07-30 07:47:20'),
(35, 'delivery', 35, 'TCKT-000035', 'normal', 2, '2026-07-27 17:40:41', '2026-07-27 21:40:41', '2026-07-29 17:40:41', '2026-07-29 14:48:20', NULL, NULL, NULL, 0, NULL, '2026-07-28 14:35:37', '2026-07-29 11:46:23', '2026-07-30 07:47:24', 2, '2026-07-30 07:47:26', '2026-07-30 07:47:26', '2026-07-28 14:21:20', '2026-07-30 07:47:26'),
(36, 'delivery', 36, 'TCKT-000036', 'normal', 2, '2026-07-27 18:08:23', '2026-07-27 22:08:23', '2026-07-29 18:08:23', NULL, NULL, '2026-07-28 08:21:20', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(37, 'delivery', 37, 'TCKT-000037', 'normal', 2, '2026-07-27 18:26:54', '2026-07-27 22:26:54', '2026-07-29 18:26:54', '2026-07-28 08:28:42', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 13:06:59', '2026-07-30 07:47:30', 2, '2026-07-30 07:47:32', '2026-07-30 07:47:32', '2026-07-28 14:21:20', '2026-07-30 07:47:32'),
(38, 'delivery', 38, 'TCKT-000038', 'normal', 2, '2026-07-28 09:47:19', '2026-07-28 13:47:19', '2026-07-30 09:47:19', NULL, NULL, '2026-07-29 15:07:35', NULL, 0, NULL, '2026-07-29 09:09:56', NULL, NULL, 0, NULL, '2026-07-29 09:09:56', '2026-07-28 14:21:20', '2026-07-29 15:07:35'),
(39, 'delivery', 39, 'TCKT-000039', 'normal', 2, '2026-07-28 13:59:12', '2026-07-28 17:59:12', '2026-07-30 13:59:12', '2026-07-28 13:59:40', '2026-07-28 14:03:58', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(40, 'delivery', 40, 'TCKT-000040', 'normal', 2, '2026-07-28 14:13:02', '2026-07-28 18:13:02', '2026-07-30 14:13:02', '2026-07-28 14:13:32', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 08:18:13', NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-30 08:18:13'),
(41, 'service', 1, 'SRV-20260728-3023', 'urgent', 12, '2026-07-28 10:41:21', '2026-07-28 11:41:21', '2026-07-28 22:41:21', '2026-07-28 11:06:25', '2026-07-28 11:06:25', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(42, 'service', 5, 'SRV-20260728-4375', 'low', 9, '2026-07-28 11:28:21', '2026-07-28 19:28:21', '2026-08-01 11:28:21', NULL, NULL, '2026-07-28 13:39:16', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(43, 'request', 6, 'REQ-20260728-7565', 'normal', 6, '2026-07-28 11:28:50', '2026-07-28 15:28:50', '2026-07-30 11:28:50', '2026-07-28 13:42:03', NULL, '2026-07-28 13:42:03', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:21:20', '2026-07-28 14:21:20'),
(51, 'delivery', 41, 'TCKT-000041', 'urgent', 4, '2026-07-28 14:40:47', '2026-07-28 15:40:47', '2026-07-28 22:40:47', '2026-07-29 14:47:39', NULL, NULL, NULL, 0, NULL, '2026-07-29 09:09:09', NULL, '2026-07-29 09:09:13', 2, '2026-07-29 09:09:17', '2026-07-30 07:46:37', '2026-07-28 14:40:47', '2026-07-30 07:46:37'),
(54, 'service', 7, 'SRV-20260728-2299', 'urgent', 12, '2026-07-28 14:45:48', '2026-07-28 15:45:48', '2026-07-29 02:45:48', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-29 09:09:21', NULL, '2026-07-29 09:09:25', 2, '2026-07-29 09:09:27', '2026-07-30 07:46:41', '2026-07-28 14:45:48', '2026-07-30 07:46:41'),
(56, 'request', 8, 'REQ-20260728-8481', 'normal', 6, '2026-07-28 14:46:59', '2026-07-28 18:46:59', '2026-07-30 14:46:59', '2026-07-29 15:21:14', NULL, '2026-07-28 14:55:00', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 14:46:59', '2026-07-29 15:21:14'),
(60, 'request', 9, 'REQ-20260728-8499', 'normal', 6, '2026-07-28 14:56:00', '2026-07-28 18:56:00', '2026-07-30 14:56:00', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-29 09:09:58', '2026-07-30 09:00:37', NULL, 0, NULL, '2026-07-29 09:09:58', '2026-07-28 14:56:00', '2026-07-30 09:00:37'),
(63, 'delivery', 42, 'TCKT-000042', 'normal', 2, '2026-07-28 15:19:35', '2026-07-28 19:19:35', '2026-07-30 15:19:35', '2026-07-28 15:20:55', '2026-07-28 15:52:28', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-28 15:19:35', '2026-07-28 15:52:28'),
(108, 'delivery', 43, 'TCKT-000043', 'normal', 2, '2026-07-29 10:50:56', '2026-07-29 14:50:56', '2026-07-31 10:50:56', '2026-07-29 10:51:18', '2026-07-29 10:54:51', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 10:50:56', '2026-07-29 10:54:51'),
(122, 'delivery', 44, 'TCKT-000044', 'normal', 2, '2026-07-29 11:02:06', '2026-07-29 15:02:06', '2026-07-31 11:02:06', NULL, NULL, NULL, NULL, 0, NULL, '2026-07-30 07:47:36', NULL, NULL, 0, NULL, '2026-07-30 07:47:36', '2026-07-29 11:02:06', '2026-07-30 07:47:36'),
(126, 'delivery', 45, 'TCKT-000045', 'normal', 2, '2026-07-29 11:36:02', '2026-07-29 15:36:02', '2026-07-31 11:36:02', '2026-07-29 11:38:23', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 11:36:02', '2026-07-29 11:38:23'),
(135, 'delivery', 46, 'TCKT-000046', 'normal', 2, '2026-07-29 11:56:14', '2026-07-29 15:56:14', '2026-07-31 11:56:14', '2026-07-30 08:00:06', NULL, NULL, NULL, 0, NULL, '2026-07-30 07:47:40', NULL, NULL, 0, NULL, '2026-07-30 07:47:40', '2026-07-29 11:56:14', '2026-07-30 08:00:06'),
(255, 'delivery', 52, 'TCKT-000052', 'normal', 2, '2026-07-29 15:45:30', '2026-07-29 19:45:30', '2026-07-31 15:45:30', '2026-07-29 15:46:12', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-29 15:45:30', '2026-07-29 15:46:12'),
(301, 'request', 10, 'REQ-20260730-2277', 'normal', 6, '2026-07-30 08:14:25', '2026-07-30 12:14:25', '2026-08-01 08:14:25', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 08:14:25', '2026-07-30 08:14:25'),
(303, 'service', 11, 'SRV-20260730-0712', 'normal', 10, '2026-07-30 08:15:11', '2026-07-30 12:15:11', '2026-08-02 08:15:11', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 08:15:11', '2026-07-30 08:15:11'),
(312, 'delivery', 60, 'TCKT-000060', 'normal', 2, '2026-07-30 10:35:07', '2026-07-30 14:35:07', '2026-08-01 10:35:07', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 10:35:07', '2026-07-30 10:35:07'),
(315, 'delivery', 61, 'TCKT-000061', 'normal', 2, '2026-07-30 11:10:04', '2026-07-30 15:10:04', '2026-08-01 11:10:04', '2026-07-30 11:19:02', '2026-07-30 11:26:06', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 11:10:05', '2026-07-30 11:26:06'),
(333, 'delivery', 62, 'TCKT-000062', 'normal', 2, '2026-07-30 11:39:49', '2026-07-30 15:39:49', '2026-08-01 11:39:49', '2026-07-30 12:28:52', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 11:39:49', '2026-07-30 12:28:52'),
(335, 'delivery', 63, 'TCKT-000063', 'normal', 2, '2026-07-30 12:22:28', '2026-07-30 16:22:28', '2026-08-01 12:22:28', '2026-07-30 12:30:03', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 12:22:28', '2026-07-30 12:30:03'),
(336, 'delivery', 64, 'TCKT-000064', 'normal', 2, '2026-07-30 12:22:28', '2026-07-30 16:22:28', '2026-08-01 12:22:28', '2026-07-30 12:29:42', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 12:22:28', '2026-07-30 12:29:42'),
(337, 'delivery', 65, 'TCKT-000065', 'normal', 2, '2026-07-30 12:22:28', '2026-07-30 16:22:28', '2026-08-01 12:22:28', '2026-07-30 12:29:25', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 12:22:28', '2026-07-30 12:29:25'),
(338, 'delivery', 66, 'TCKT-000066', 'normal', 2, '2026-07-30 12:22:28', '2026-07-30 16:22:28', '2026-08-01 12:22:28', '2026-07-30 12:29:10', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 12:22:28', '2026-07-30 12:29:10'),
(382, 'request', 12, 'REQ-20260730-3590', 'normal', 6, '2026-07-30 15:19:44', '2026-07-30 19:19:44', '2026-08-01 15:19:44', '2026-07-30 15:20:11', '2026-07-30 15:20:41', NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2026-07-30 15:19:44', '2026-07-30 15:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL DEFAULT '',
  `chat_nickname` varchar(80) NOT NULL DEFAULT '',
  `profile_picture` varchar(255) DEFAULT NULL,
  `profile_picture_data` mediumblob DEFAULT NULL,
  `profile_picture_mime` varchar(100) DEFAULT NULL,
  `profile_picture_updated_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','department','staff') NOT NULL DEFAULT 'staff',
  `access_level` varchar(30) NOT NULL DEFAULT 'branch_access',
  `branch` varchar(100) NOT NULL DEFAULT 'Head Office',
  `department` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(150) NOT NULL DEFAULT '',
  `email_notifications_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `recovery_email` varchar(150) NOT NULL DEFAULT '',
  `recovery_email_bound_at` datetime DEFAULT NULL,
  `contact_number` varchar(30) NOT NULL DEFAULT '',
  `account_status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `force_password_change` tinyint(1) NOT NULL DEFAULT 0,
  `auth_version` int(11) NOT NULL DEFAULT 1,
  `failed_login_attempts` int(11) NOT NULL DEFAULT 0,
  `last_failed_login_at` datetime DEFAULT NULL,
  `locked_until` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `password_changed_by` int(11) DEFAULT NULL,
  `last_password_reset_at` datetime DEFAULT NULL,
  `last_password_reset_by` int(11) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_chat_activity_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `chat_nickname`, `profile_picture`, `profile_picture_data`, `profile_picture_mime`, `profile_picture_updated_at`, `password`, `role`, `access_level`, `branch`, `department`, `email`, `email_notifications_enabled`, `recovery_email`, `recovery_email_bound_at`, `contact_number`, `account_status`, `force_password_change`, `auth_version`, `failed_login_attempts`, `last_failed_login_at`, `locked_until`, `password_changed_at`, `password_changed_by`, `last_password_reset_at`, `last_password_reset_by`, `last_login`, `last_chat_activity_at`, `created_at`, `updated_at`) VALUES
(1, 'MIS', 'MIS ADMIN EDISON', 'ADMINISTRATOR EDISON', 'shared:user_1_522c69ea11ee5027f5f8a232dd648acb50b586499f1a954c41b3becd82f00793.png', NULL, 'image/png', '2026-07-27 17:57:51', '$2y$10$WGeBwyv7tNdtFezo0ilG/.NqvT8kTFDNgOwZipa/mNaDfZJLpEJPK', 'admin', 'full', 'Head Office', '', 'mis.silverworks@gmail.com', 1, 'mis.silverworks@gmail.com', '2026-07-27 17:08:11', '09999999999', 'active', 0, 1, 0, NULL, NULL, '2026-07-27 15:23:15', NULL, NULL, NULL, '2026-07-30 15:38:04', '2026-07-30 15:38:49', '2026-07-21 08:55:12', '2026-07-30 07:38:49'),
(7, 'billing', 'billing', '', NULL, NULL, NULL, NULL, '$2y$10$pI/IVGsPemR3N9Y1L3oZD.BiOrnMukVGR0Mxn.4NpHhmFSgA1BpUi', 'department', 'department_access', 'Head Office', 'Billing & Collection', '', 1, '', NULL, '', 'active', 0, 3, 0, NULL, NULL, '2026-07-27 10:39:05', NULL, NULL, NULL, '2026-07-28 17:09:08', NULL, '2026-07-24 03:46:25', '2026-07-30 07:34:33'),
(8, 'noma', 'NOMA STAFF ACE', 'STAFF ACE SALVA', 'shared:user_8_01dfc8bbabe6464034623de9570c4379ecd74d683ee8d165a3aa2d5a0def3993.png', NULL, 'image/png', '2026-07-27 17:51:39', '$2y$10$EoXc9.BFhhSmjSPR5yumv.fgR8y90xVy5Volxcuuwmnb0IORFP2Fu', 'staff', 'branch_access', 'Noma', '', 'noma.silverworks@gmail.com', 1, '', NULL, '0999999999', 'active', 0, 3, 0, NULL, NULL, '2026-07-28 08:46:12', 8, NULL, NULL, '2026-07-30 15:36:16', '2026-07-30 15:37:24', '2026-07-24 05:17:43', '2026-07-30 07:37:24'),
(9, 'admin', 'ADMIN STAFF', 'ADMIN STAFF', 'shared:user_9_19a9e7184c3ed18db2179034a01dd259ac27b317da43c5a8db0db5846c097f0c.png', NULL, 'image/png', '2026-07-27 18:18:46', '$2y$10$.8KhnhU69ugwBZ/TcaAXPu17wLUCd/pR8sLhq/CHfSPbYoUZywyre', 'department', 'department_access', 'Head Office', 'Admin', 'admin.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 3, 0, NULL, NULL, '2026-07-27 14:37:44', NULL, NULL, NULL, '2026-07-30 14:35:55', '2026-07-30 14:56:41', '2026-07-24 05:20:49', '2026-07-30 07:34:33'),
(10, 'audit', 'audit', '', NULL, NULL, NULL, NULL, '$2y$10$BNg25krCHhhVe22nrv9G9O6jUkykGICPz2uNBi58uA8sUufJfaVya', 'department', 'department_access', 'Head Office', 'Audit', '', 1, '', NULL, '', 'active', 0, 1, 0, NULL, NULL, '2026-07-24 16:46:42', NULL, NULL, NULL, '2026-07-29 12:23:35', NULL, '2026-07-24 05:21:11', '2026-07-30 07:34:33'),
(12, 'gale', 'BRANCH STAFF GALE', 'BRANCH STAFF GALE', 'shared:user_12_8b72d3072ff65d7108e3566e9e2f27f5eb92a1803ccd9bef896b35ff1dcb07ac.png', NULL, 'image/png', '2026-07-29 15:03:54', '$2y$10$HL/00gJRrzEPIlr6pOqF.udrvaIW9h0X8uUKki/ITjOK8.fWG5zxe', 'staff', 'branch_access', 'Gale', '', 'gale.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 2, 0, NULL, NULL, '2026-07-29 10:59:05', 12, NULL, NULL, '2026-07-30 13:06:55', '2026-07-30 13:21:49', '2026-07-24 05:21:50', '2026-07-30 07:34:33'),
(13, 'mega', 'mega', '', NULL, NULL, NULL, NULL, '$2y$10$Z5GjdOU28n.1uBQ6wJokCera5ZnsOu2ccBWRtgj1yLocnBtBMFY.u', 'staff', 'branch_access', 'Mega', '', '', 1, '', NULL, '', 'active', 0, 1, 0, NULL, NULL, '2026-07-24 16:58:41', NULL, NULL, NULL, '2026-07-24 16:58:41', NULL, '2026-07-24 07:02:56', '2026-07-30 07:34:33'),
(16, 'man2', '', '', NULL, NULL, NULL, NULL, '$2y$10$lYgHE.YSUijO.sc5tlNYweRDE1mJMiMA/pfZWbedMX6CiekEVbLde', 'staff', 'branch_access', 'Man2', '', '', 1, '', NULL, '', 'active', 0, 1, 0, NULL, NULL, '2026-07-27 10:44:57', NULL, NULL, NULL, NULL, NULL, '2026-07-27 02:44:57', '2026-07-30 07:34:33'),
(17, 'treasury', '', '', NULL, NULL, NULL, NULL, '$2y$10$2vxvy/ziiDDyx1yvOiRQ7O3S6aZPgogmqjPx9uOa7hWMMkDPEOPle', 'department', 'department_access', 'Head Office', 'Treasury', '', 1, '', NULL, '', 'active', 0, 2, 0, NULL, NULL, '2026-07-27 10:45:45', NULL, NULL, NULL, '2026-07-28 11:50:02', NULL, '2026-07-27 02:45:33', '2026-07-30 07:34:33'),
(18, 'production', '', '', NULL, NULL, NULL, NULL, '$2y$10$6FlIQdCtVVWulWetLUsW8.AYInXLGIQKO5T4XPFrY5SQyE/NDIUXm', 'department', 'department_access', 'Head Office', 'Production', '', 1, '', NULL, '', 'active', 0, 1, 0, NULL, NULL, '2026-07-27 10:47:19', NULL, NULL, NULL, '2026-07-29 10:01:50', NULL, '2026-07-27 02:47:10', '2026-07-30 07:34:33'),
(19, 'misstaff03', 'MIS STAFF ACE', 'MIS STAFF ACE', 'shared:user_19_933c6882b8099a08b3e29a8c97e268835ca0935600a9731f2dbab3b09cdf74c6.png', NULL, 'image/png', '2026-07-28 11:08:03', '$2y$10$4K7FPvBOMn49Y393mN2F2ehTyWukksgs8A7RQMK5E4h4jk5B93lCu', 'department', 'department_access', 'Head Office', 'MIS', 'misstaff03.silverworks@gmail.com', 1, '', NULL, '09999999999', 'active', 0, 3, 0, NULL, NULL, '2026-07-28 11:05:17', 19, '2026-07-28 11:02:20', 1, '2026-07-28 11:04:38', NULL, '2026-07-28 03:02:20', '2026-07-30 07:34:33'),
(20, 'accounting', 'accounting', '', NULL, NULL, NULL, NULL, '$2y$10$r/gT5tPwqGzdZx9C6RagnuS3giliuain.CHDyPcTp/qbC8Z/fqFbm', 'department', 'department_access', 'Head Office', 'Accounting', 'accounting.silverworks@gmail.com', 1, '', NULL, '', 'active', 1, 7, 0, NULL, NULL, '2026-07-28 17:24:51', 1, '2026-07-28 17:24:51', 1, NULL, NULL, '2026-07-28 09:24:51', '2026-07-30 07:34:33'),
(21, 'stock', 'stock management', '', NULL, NULL, NULL, NULL, '$2y$10$2x8m./1INNX8dfXdDZIw6OYhf7SBiSu/LqDxSX9MXsfX3yiALtXQ6', 'department', 'department_access', 'Head Office', 'Stock Control / Stock Management', 'stockmanagement.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 4, 0, NULL, NULL, '2026-07-29 10:53:27', 21, '2026-07-29 10:52:56', 1, '2026-07-29 15:16:25', NULL, '2026-07-28 09:29:35', '2026-07-30 07:34:33'),
(22, 'ango', 'BRANCH STAFF ANGO', 'BRANCH STAFF ANGO', NULL, NULL, NULL, NULL, '$2y$10$ml.utNcBo/5UX.FGLFL1jOAY.mvPd5K5fdF4iWRXyV20jihh2JSnG', 'staff', 'branch_access', 'Ango', '', 'ango.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 2, 0, NULL, NULL, '2026-07-30 11:23:08', 22, '2026-07-29 10:13:53', 1, '2026-07-30 11:21:51', '2026-07-30 12:16:53', '2026-07-29 02:13:53', '2026-07-30 07:34:33'),
(23, 'main', 'main', '', NULL, NULL, NULL, NULL, '$2y$10$dFUdmq.FWFN8U2UE9uA.FeBGWbF.s5n5jl.OeVrqyN7E/YoHTUate', 'staff', 'branch_access', 'Man', '', 'main.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 2, 0, NULL, NULL, '2026-07-29 10:15:23', 23, '2026-07-29 10:14:37', 1, '2026-07-29 10:14:50', NULL, '2026-07-29 02:14:37', '2026-07-30 07:34:33'),
(24, 'kina', 'KINA', '', NULL, NULL, NULL, NULL, '$2y$10$GvUvAh0ChwMke9oeCAFqfe2UwXphdffyJPYxBKTOhCDLZb3qG./8y', 'staff', 'branch_access', 'Kina', '', 'kina.silverworks@gmail.com', 1, '', NULL, '', 'active', 1, 1, 2, '2026-07-29 16:54:11', NULL, '2026-07-29 13:11:19', 1, '2026-07-29 13:11:19', 1, NULL, NULL, '2026-07-29 05:11:19', '2026-07-30 07:34:33'),
(25, 'BRANCHTRASNFER', 'BRANCHTRANSFER', '', NULL, NULL, NULL, NULL, '$2y$10$J8LtirsA0mDv.VzApGuYQ.vuoYSG8CPmoqAuixew5WtZIlwcDpRpW', 'department', 'department_access', 'Head Office', 'BT (Branch Transfer)', 'branchtransfer.silverworks@gmail.com', 1, '', NULL, '', 'active', 0, 3, 0, NULL, NULL, '2026-07-29 14:57:58', 25, '2026-07-29 14:55:40', 1, '2026-07-29 14:57:45', NULL, '2026-07-29 06:55:40', '2026-07-30 07:34:33');

-- --------------------------------------------------------

--
-- Table structure for table `work_tickets`
--

CREATE TABLE `work_tickets` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_no` varchar(40) NOT NULL,
  `module_type` enum('request','service') NOT NULL,
  `created_by_user_id` int(11) NOT NULL,
  `created_by_name` varchar(150) NOT NULL,
  `source_role` varchar(30) NOT NULL,
  `source_branch` varchar(150) NOT NULL DEFAULT '',
  `source_department` varchar(150) NOT NULL DEFAULT '',
  `target_department` varchar(150) NOT NULL,
  `category` varchar(150) NOT NULL,
  `request_service` varchar(150) NOT NULL DEFAULT '',
  `request_details_json` longtext DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `preferred_date` date DEFAULT NULL,
  `location_details` varchar(255) NOT NULL DEFAULT '',
  `status` enum('pending','acknowledged','in_progress','waiting_requester','completed','cancelled','rejected') NOT NULL DEFAULT 'pending',
  `assigned_to_user_id` int(11) DEFAULT NULL,
  `assigned_to_name` varchar(150) NOT NULL DEFAULT '',
  `recurring_schedule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `origin_kind` varchar(20) NOT NULL DEFAULT 'manual',
  `resolution_notes` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `rejected_by_user_id` int(11) DEFAULT NULL,
  `rejected_by_name` varchar(150) NOT NULL DEFAULT '',
  `rejected_at` datetime DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` datetime DEFAULT NULL,
  `archived_by_user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_tickets`
--

INSERT INTO `work_tickets` (`id`, `ticket_no`, `module_type`, `created_by_user_id`, `created_by_name`, `source_role`, `source_branch`, `source_department`, `target_department`, `category`, `subject`, `description`, `priority`, `preferred_date`, `location_details`, `status`, `assigned_to_user_id`, `assigned_to_name`, `resolution_notes`, `is_archived`, `archived_at`, `archived_by_user_id`, `created_at`, `updated_at`, `completed_at`) VALUES
(1, 'SRV-20260728-3023', 'service', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'MIS', 'IT Support', 'wdwadwad', 'wadwadwad', 'urgent', '2026-07-30', 'wadwadawdwad', 'completed', 19, 'MIS STAFF ACE', 'esffesfesf', 0, NULL, NULL, '2026-07-28 10:41:21', '2026-07-28 11:06:25', '2026-07-28 11:06:25'),
(5, 'SRV-20260728-4375', 'service', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'Audit', 'Stock / Inventory Support', 'dwadwad', 'wadwadawd', 'low', '2026-07-27', 'wadwadawdwad', 'pending', NULL, '', NULL, 1, '2026-07-28 13:39:16', 1, '2026-07-28 11:28:21', '2026-07-28 13:39:16', NULL),
(6, 'REQ-20260728-7565', 'request', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'Admin', 'Supplies / Materials', 'awdwadwad', 'awdawdwad', 'normal', '2026-07-15', '', 'acknowledged', 9, 'admin', NULL, 1, '2026-07-28 13:42:03', 1, '2026-07-28 11:28:50', '2026-07-28 13:42:03', NULL),
(7, 'SRV-20260728-2299', 'service', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'MIS', 'IT Support', 'WWDWADWADAW', 'DWADWAAWDWAAWD', 'urgent', '2026-07-28', 'HEAD OFFICE 12TH FLOOR, GALE BRANCH', 'pending', NULL, '', NULL, 0, NULL, NULL, '2026-07-28 14:45:48', '2026-07-28 14:45:48', NULL),
(8, 'REQ-20260728-8481', 'request', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'Admin', 'Supplies / Materials', 'HEAD OFFICE SUPPLIES', 'AWDWADWADWAAWDDWA', 'normal', '2026-07-28', '', 'cancelled', 9, 'ADMIN STAFF', NULL, 1, '2026-07-28 14:55:00', 8, '2026-07-28 14:46:59', '2026-07-29 15:21:14', NULL),
(9, 'REQ-20260728-8499', 'request', 8, 'NOMA STAFF ACE', 'staff', 'Noma', '', 'BT (Branch Transfer)', 'Branch Transfer', 'wadwadwadwad', 'wadwadwadwadwad', 'normal', NULL, '', 'pending', NULL, '', NULL, 0, NULL, NULL, '2026-07-28 14:56:00', '2026-07-28 14:56:00', NULL),
(10, 'REQ-20260730-2277', 'request', 9, 'ADMIN STAFF', 'department', '', 'Admin', 'MIS', 'System / Account Access', 'dwadwadawdwadwadwad', 'awdawdawdawdawdawd\r\nawdwadawdaw\r\ndwadwadwadwadawd\r\nwadwadwadwadawdawdawdawdawd\r\nawdawdawdawdawdawdwa\r\ndawdawdawdawdawdwadwadwadaw\r\ndawdawdwadwadawdawdawd\r\nawdawdawdawdawdwadawdaw', 'normal', '2026-07-30', '', 'pending', NULL, '', NULL, 0, NULL, NULL, '2026-07-30 08:14:25', '2026-07-30 08:14:25', NULL),
(11, 'SRV-20260730-0712', 'service', 9, 'ADMIN STAFF', 'department', '', 'Admin', 'MIS', 'IT Support', 'wadawdawdawdwadwadaw', 'dawdawdawdawdawdwadwadawdawdaw', 'normal', NULL, 'admin department', 'pending', NULL, '', NULL, 0, NULL, NULL, '2026-07-30 08:15:11', '2026-07-30 13:54:17', NULL),
(12, 'REQ-20260730-3590', 'request', 1, 'MIS ADMIN EDISON', 'admin', '', 'MIS', 'Admin', 'Supplies / Materials', 'WWADWAD', 'WADWADWADWADWADW', 'normal', '2026-07-31', '', 'completed', 1, 'MIS ADMIN EDISON', NULL, 0, NULL, NULL, '2026-07-30 15:19:44', '2026-07-30 15:20:41', '2026-07-30 15:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `work_ticket_attachments`
--

CREATE TABLE `work_ticket_attachments` (
  `id` int(10) UNSIGNED NOT NULL,
  `work_ticket_id` int(10) UNSIGNED NOT NULL,
  `uploaded_by_user_id` int(11) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `file_size` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_ticket_attachments`
--

INSERT INTO `work_ticket_attachments` (`id`, `work_ticket_id`, `uploaded_by_user_id`, `original_name`, `stored_name`, `mime_type`, `file_size`, `created_at`) VALUES
(1, 5, 8, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', 'f4b7c57feef492c71ed1f69850cf8e8a.xls', 'application/vnd.ms-excel', 657408, '2026-07-28 11:28:21'),
(2, 6, 8, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '8b0cb37e7091d893dadbb2cac11e8bb3.xls', 'application/vnd.ms-excel', 657408, '2026-07-28 11:28:50'),
(3, 7, 8, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '490ccba061a5fd904bcd60d5bab4931c.xls', 'application/vnd.ms-excel', 657408, '2026-07-28 14:45:48'),
(4, 8, 8, 'UPDATED COPY OF INVENTORY SHEETS 2026 NOMA (1).xls', '8c5a848b7cb7ec3096ed52b3b937e770.xls', 'application/vnd.ms-excel', 657408, '2026-07-28 14:46:59');

-- --------------------------------------------------------

--
-- Table structure for table `work_ticket_comments`
--

CREATE TABLE `work_ticket_comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `work_ticket_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(150) NOT NULL,
  `user_role` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_ticket_comments`
--

INSERT INTO `work_ticket_comments` (`id`, `work_ticket_id`, `user_id`, `user_name`, `user_role`, `message`, `created_at`) VALUES
(1, 1, 1, 'MIS', 'admin', 'AWDWAWADWA', '2026-07-28 10:43:04'),
(2, 1, 1, 'MIS', 'admin', 'AWDWAWADWA', '2026-07-28 10:43:08'),
(3, 1, 19, 'MIS STAFF ACE', 'department', 'rfweawaed', '2026-07-28 11:05:59'),
(4, 11, 1, 'MIS ADMIN EDISON', 'admin', 'DWDWDWADWAD', '2026-07-30 13:54:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_recovery_requests`
--
ALTER TABLE `account_recovery_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_recovery_status_created` (`status`,`created_at`),
  ADD KEY `idx_recovery_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `account_security_events`
--
ALTER TABLE `account_security_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_security_target_created` (`target_user_id`,`created_at`),
  ADD KEY `idx_security_actor_created` (`actor_user_id`,`created_at`),
  ADD KEY `idx_security_event_type` (`event_type`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `branch_locations`
--
ALTER TABLE `branch_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branch` (`branch`);

--
-- Indexes for table `chat_channel_messages`
--
ALTER TABLE `chat_channel_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_channel_messages_channel` (`channel_name`,`id`),
  ADD KEY `idx_channel_messages_sender` (`sender_id`),
  ADD KEY `idx_channel_messages_created` (`created_at`),
  ADD KEY `idx_chat_channel_messages_reply` (`reply_to_message_id`),
  ADD KEY `idx_chat_channel_messages_ticket_link` (`ticket_type`,`ticket_id`);

--
-- Indexes for table `chat_channel_reads`
--
ALTER TABLE `chat_channel_reads`
  ADD PRIMARY KEY (`user_id`,`channel_name`),
  ADD KEY `idx_channel_reads_message` (`channel_name`,`last_read_message_id`);

--
-- Indexes for table `chat_conversation_preferences`
--
ALTER TABLE `chat_conversation_preferences`
  ADD PRIMARY KEY (`user_id`,`conversation_type`,`conversation_key`),
  ADD KEY `idx_chat_pref_filter` (`user_id`,`conversation_type`,`is_archived`,`is_restricted`,`is_blocked`);

--
-- Indexes for table `chat_groups`
--
ALTER TABLE `chat_groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_groups_creator` (`created_by`),
  ADD KEY `idx_chat_groups_updated` (`updated_at`);

--
-- Indexes for table `chat_group_members`
--
ALTER TABLE `chat_group_members`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `idx_group_members_user` (`user_id`,`group_id`),
  ADD KEY `idx_group_members_read` (`group_id`,`last_read_message_id`),
  ADD KEY `fk_group_members_added_by` (`added_by`);

--
-- Indexes for table `chat_group_messages`
--
ALTER TABLE `chat_group_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_group_messages_group` (`group_id`,`id`),
  ADD KEY `idx_group_messages_sender` (`sender_id`),
  ADD KEY `idx_group_messages_created` (`created_at`),
  ADD KEY `idx_chat_group_messages_reply` (`reply_to_message_id`),
  ADD KEY `idx_chat_group_messages_ticket_link` (`ticket_type`,`ticket_id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_sender_recipient` (`sender_id`,`recipient_id`,`id`),
  ADD KEY `idx_chat_recipient_unread` (`recipient_id`,`is_read`,`id`),
  ADD KEY `idx_chat_created` (`created_at`),
  ADD KEY `idx_chat_messages_reply` (`reply_to_message_id`),
  ADD KEY `idx_chat_messages_ticket_link` (`ticket_type`,`ticket_id`);

--
-- Indexes for table `chat_message_reactions`
--
ALTER TABLE `chat_message_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_chat_reaction_user` (`source_type`,`message_id`,`user_id`),
  ADD KEY `idx_chat_reaction_message` (`source_type`,`message_id`),
  ADD KEY `idx_chat_reaction_user` (`user_id`);

--
-- Indexes for table `chat_typing_status`
--
ALTER TABLE `chat_typing_status`
  ADD PRIMARY KEY (`user_id`,`conversation_type`,`conversation_key`),
  ADD KEY `idx_chat_typing_conversation` (`conversation_type`,`conversation_key`,`updated_at`);

--
-- Indexes for table `email_notification_queue`
--
ALTER TABLE `email_notification_queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email_queue_status_created` (`status`,`created_at`),
  ADD KEY `idx_email_queue_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `logie_messages`
--
ALTER TABLE `logie_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logie_user` (`user_id`,`id`);

--
-- Indexes for table `logie_settings`
--
ALTER TABLE `logie_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_recovery_attempts`
--
ALTER TABLE `mis_recovery_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mis_attempt_ip_created` (`ip_address`,`created_at`),
  ADD KEY `idx_mis_attempt_user_created` (`username`,`created_at`);

--
-- Indexes for table `mis_recovery_keys`
--
ALTER TABLE `mis_recovery_keys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mis_recovery_user_active` (`user_id`,`is_active`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_notifications_created` (`created_at`),
  ADD KEY `fk_notifications_ticket` (`ticket_id`);

--
-- Indexes for table `sla_events`
--
ALTER TABLE `sla_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sla_event_ticket` (`module_type`,`ticket_id`,`created_at`),
  ADD KEY `idx_sla_event_type` (`event_type`,`created_at`);

--
-- Indexes for table `sla_monitor_runs`
--
ALTER TABLE `sla_monitor_runs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sla_policies`
--
ALTER TABLE `sla_policies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sla_policy` (`module_type`,`priority`),
  ADD KEY `idx_sla_policy_active` (`is_active`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_no` (`ticket_no`),
  ADD KEY `received_by` (`received_by`),
  ADD KEY `tickets_ibfk_1` (`created_by`),
  ADD KEY `idx_ticket_status` (`status`),
  ADD KEY `idx_ticket_department` (`dept_tag`),
  ADD KEY `fk_admin_received_by` (`admin_received_by`),
  ADD KEY `fk_admin_delivered_by` (`admin_delivered_by`),
  ADD KEY `idx_ticket_archived` (`is_archived`),
  ADD KEY `idx_archive_request_status` (`archive_request_status`),
  ADD KEY `idx_ticket_skipped` (`is_skipped`),
  ADD KEY `idx_ticket_rejected_at` (`rejected_at`),
  ADD KEY `idx_ticket_return_received_at` (`return_received_at`),
  ADD KEY `fk_tickets_rejected_by` (`rejected_by`),
  ADD KEY `fk_tickets_return_received_by` (`return_received_by`),
  ADD KEY `idx_ticket_parent` (`parent_ticket_id`),
  ADD KEY `idx_ticket_delivery_method` (`delivery_method`),
  ADD KEY `fk_tickets_delivery_method_user` (`delivery_method_updated_by`),
  ADD KEY `idx_ticket_receiving_check` (`receiving_check_status`),
  ADD KEY `fk_tickets_receiving_check_user` (`receiving_check_updated_by`),
  ADD KEY `idx_ticket_hub_branch` (`hub_branch`),
  ADD KEY `idx_ticket_delivery_batch` (`delivery_batch_no`),
  ADD KEY `idx_ticket_assigned_to` (`assigned_to_user_id`);

--
-- Indexes for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `ticket_attachments_ibfk_2` (`uploaded_by`);

--
-- Indexes for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ticket_comments_ticket` (`ticket_id`,`id`),
  ADD KEY `idx_ticket_comments_user` (`user_id`);

--
-- Indexes for table `ticket_options`
--
ALTER TABLE `ticket_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ticket_option_type_branch_label` (`option_type`,`branch_name`,`option_label`),
  ADD KEY `idx_ticket_option_active_sort` (`option_type`,`is_active`,`sort_order`),
  ADD KEY `idx_ticket_option_staff_branch` (`option_type`,`branch_name`,`is_active`,`sort_order`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `ticket_sla`
--
ALTER TABLE `ticket_sla`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ticket_sla` (`module_type`,`ticket_id`),
  ADD KEY `idx_sla_active_due` (`completed_at`,`cancelled_at`,`resolution_due_at`),
  ADD KEY `idx_sla_ticket_no` (`ticket_no`),
  ADD KEY `idx_sla_policy` (`policy_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`) USING BTREE;

--
-- Indexes for table `work_tickets`
--
ALTER TABLE `work_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_no` (`ticket_no`),
  ADD KEY `idx_work_module_status` (`module_type`,`status`,`is_archived`),
  ADD KEY `idx_work_target_department` (`target_department`),
  ADD KEY `idx_work_source_branch` (`source_branch`),
  ADD KEY `idx_work_created_by` (`created_by_user_id`),
  ADD KEY `idx_work_created_at` (`created_at`),
  ADD KEY `idx_work_recurring_schedule` (`recurring_schedule_id`),
  ADD KEY `idx_work_request_service` (`request_service`),
  ADD KEY `idx_work_ticket_rejected_at` (`rejected_at`);

--
-- Indexes for table `work_ticket_attachments`
--
ALTER TABLE `work_ticket_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_work_attachment_ticket` (`work_ticket_id`);

--
-- Indexes for table `work_ticket_comments`
--
ALTER TABLE `work_ticket_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_work_comment_ticket` (`work_ticket_id`,`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_recovery_requests`
--
ALTER TABLE `account_recovery_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `account_security_events`
--
ALTER TABLE `account_security_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1158;

--
-- AUTO_INCREMENT for table `branch_locations`
--
ALTER TABLE `branch_locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `chat_channel_messages`
--
ALTER TABLE `chat_channel_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `chat_groups`
--
ALTER TABLE `chat_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `chat_group_messages`
--
ALTER TABLE `chat_group_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;

--
-- AUTO_INCREMENT for table `chat_message_reactions`
--
ALTER TABLE `chat_message_reactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `email_notification_queue`
--
ALTER TABLE `email_notification_queue`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=562;

--
-- AUTO_INCREMENT for table `logie_messages`
--
ALTER TABLE `logie_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mis_recovery_attempts`
--
ALTER TABLE `mis_recovery_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mis_recovery_keys`
--
ALTER TABLE `mis_recovery_keys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=733;

--
-- AUTO_INCREMENT for table `sla_events`
--
ALTER TABLE `sla_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `sla_policies`
--
ALTER TABLE `sla_policies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ticket_options`
--
ALTER TABLE `ticket_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `ticket_sla`
--
ALTER TABLE `ticket_sla`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=397;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `work_tickets`
--
ALTER TABLE `work_tickets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `work_ticket_attachments`
--
ALTER TABLE `work_ticket_attachments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `work_ticket_comments`
--
ALTER TABLE `work_ticket_comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_channel_messages`
--
ALTER TABLE `chat_channel_messages`
  ADD CONSTRAINT `fk_channel_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_channel_reads`
--
ALTER TABLE `chat_channel_reads`
  ADD CONSTRAINT `fk_channel_reads_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_conversation_preferences`
--
ALTER TABLE `chat_conversation_preferences`
  ADD CONSTRAINT `fk_chat_pref_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_groups`
--
ALTER TABLE `chat_groups`
  ADD CONSTRAINT `fk_chat_groups_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_group_members`
--
ALTER TABLE `chat_group_members`
  ADD CONSTRAINT `fk_group_members_added_by` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_group_members_group` FOREIGN KEY (`group_id`) REFERENCES `chat_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_group_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_group_messages`
--
ALTER TABLE `chat_group_messages`
  ADD CONSTRAINT `fk_group_messages_group` FOREIGN KEY (`group_id`) REFERENCES `chat_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_group_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_messages_ibfk_2` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_message_reactions`
--
ALTER TABLE `chat_message_reactions`
  ADD CONSTRAINT `fk_chat_reaction_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_typing_status`
--
ALTER TABLE `chat_typing_status`
  ADD CONSTRAINT `fk_chat_typing_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_admin_delivered_by` FOREIGN KEY (`admin_delivered_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_admin_received_by` FOREIGN KEY (`admin_received_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_tickets_delivery_method_user` FOREIGN KEY (`delivery_method_updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_parent` FOREIGN KEY (`parent_ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_receiving_check_user` FOREIGN KEY (`receiving_check_updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_rejected_by` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_tickets_return_received_by` FOREIGN KEY (`return_received_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD CONSTRAINT `ticket_attachments_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`),
  ADD CONSTRAINT `ticket_attachments_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  ADD CONSTRAINT `ticket_comments_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_options`
--
ALTER TABLE `ticket_options`
  ADD CONSTRAINT `ticket_options_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ticket_options_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `work_ticket_attachments`
--
ALTER TABLE `work_ticket_attachments`
  ADD CONSTRAINT `fk_work_attachment_ticket` FOREIGN KEY (`work_ticket_id`) REFERENCES `work_tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_ticket_comments`
--
ALTER TABLE `work_ticket_comments`
  ADD CONSTRAINT `fk_work_comment_ticket` FOREIGN KEY (`work_ticket_id`) REFERENCES `work_tickets` (`id`) ON DELETE CASCADE;

-- --------------------------------------------------------
-- ArgentSphere v32 productivity suite
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `ticket_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type` enum('delivery','request','service') NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_no` varchar(40) NOT NULL,
  `submitted_by_user_id` int(11) NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comments` varchar(1000) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ticket_feedback_user` (`entity_type`,`entity_id`,`submitted_by_user_id`),
  KEY `idx_ticket_feedback_entity` (`entity_type`,`entity_id`),
  KEY `idx_ticket_feedback_rating` (`rating`,`created_at`),
  CONSTRAINT `fk_ticket_feedback_user` FOREIGN KEY (`submitted_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ticket_mentions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type` enum('delivery','request','service') NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `comment_id` bigint(20) UNSIGNED NOT NULL,
  `mentioned_user_id` int(11) NOT NULL,
  `mentioned_by_user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ticket_mention` (`entity_type`,`entity_id`,`comment_id`,`mentioned_user_id`),
  KEY `idx_ticket_mentions_user` (`mentioned_user_id`,`created_at`),
  CONSTRAINT `fk_ticket_mentions_user` FOREIGN KEY (`mentioned_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ticket_mentions_author` FOREIGN KEY (`mentioned_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `recurring_ticket_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `schedule_name` varchar(150) NOT NULL,
  `module_type` enum('request','service') NOT NULL,
  `created_by_user_id` int(11) NOT NULL,
  `created_by_name` varchar(150) NOT NULL,
  `cadence` enum('daily','weekly','monthly','quarterly') NOT NULL,
  `interval_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `next_run_at` datetime NOT NULL,
  `end_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `template_json` longtext NOT NULL,
  `last_generated_at` datetime DEFAULT NULL,
  `last_ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_recurring_due` (`is_active`,`next_run_at`),
  KEY `idx_recurring_owner` (`created_by_user_id`,`module_type`),
  CONSTRAINT `fk_recurring_owner` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_recurring_last_ticket` FOREIGN KEY (`last_ticket_id`) REFERENCES `work_tickets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `recurring_ticket_runs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `work_ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `scheduled_for` datetime NOT NULL,
  `generated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('created','failed','skipped') NOT NULL DEFAULT 'created',
  `error_message` varchar(1000) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_recurring_runs_schedule` (`schedule_id`,`generated_at`),
  CONSTRAINT `fk_recurring_run_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `recurring_ticket_schedules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_recurring_run_ticket` FOREIGN KEY (`work_ticket_id`) REFERENCES `work_tickets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- ArgentSphere v39 internal Home feed
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `feed_posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `audience` enum('company','department','branch') NOT NULL DEFAULT 'company',
  `author_role` varchar(30) NOT NULL DEFAULT '',
  `author_branch` varchar(100) NOT NULL DEFAULT '',
  `author_department` varchar(100) NOT NULL DEFAULT '',
  `image_token` varchar(255) DEFAULT NULL,
  `image_mime` varchar(100) DEFAULT NULL,
  `shared_post_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_feed_posts_created` (`is_pinned`,`created_at`,`id`),
  KEY `idx_feed_posts_author` (`user_id`,`created_at`),
  KEY `idx_feed_posts_audience` (`audience`,`author_branch`,`author_department`,`created_at`),
  KEY `idx_feed_posts_shared` (`shared_post_id`),
  CONSTRAINT `fk_feed_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_posts_shared` FOREIGN KEY (`shared_post_id`) REFERENCES `feed_posts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feed_post_likes` (
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`post_id`,`user_id`),
  KEY `idx_feed_likes_user` (`user_id`,`created_at`),
  CONSTRAINT `fk_feed_likes_post` FOREIGN KEY (`post_id`) REFERENCES `feed_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feed_comments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` varchar(1500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_feed_comments_post` (`post_id`,`created_at`,`id`),
  KEY `idx_feed_comments_user` (`user_id`,`created_at`),
  CONSTRAINT `fk_feed_comments_post` FOREIGN KEY (`post_id`) REFERENCES `feed_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
