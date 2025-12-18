-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 10:07 PM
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
-- Database: `bmg`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `clock_in_time` varchar(255) DEFAULT NULL,
  `break_in_time` varchar(255) DEFAULT NULL,
  `break_out_time` varchar(255) DEFAULT NULL,
  `total_break` varchar(255) DEFAULT NULL,
  `clock_out_time` varchar(255) DEFAULT NULL,
  `total_time` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `clock_in_time`, `break_in_time`, `break_out_time`, `total_break`, `clock_out_time`, `total_time`, `date`) VALUES
(1, 8, '10:07:54 AM', NULL, NULL, NULL, '07:07:57 PM', '09:00:03', '2024-02-22'),
(2, 7, '11:33:29 AM', NULL, NULL, NULL, '07:04:55 PM', '07:31:34', '2024-02-22'),
(3, 6, '10:10:20 AM', NULL, NULL, NULL, '07:21:12 PM', '09:10:52', '2024-02-22'),
(4, 4, '10:02:53 AM', NULL, NULL, NULL, '07:21:14 PM', '09:18:21', '2024-02-22'),
(5, 5, '10:11:59 AM', NULL, NULL, NULL, '08:00:54 PM', '09:48:05', '2024-02-22'),
(6, 2, '10:48:15 AM', NULL, NULL, NULL, '19:00:20', '08:12:05', '2024-02-22'),
(7, 1, '11:49:24 AM', NULL, NULL, NULL, '07:40:26 PM', '07:51:58', '2024-02-22'),
(8, 9, '03:17:40 PM', NULL, NULL, NULL, '16:32:44', '13:15:04', '2024-02-22'),
(9, 1, '09:41:34 AM', NULL, NULL, NULL, '06:39:37 PM', '08:58:57', '2024-02-23'),
(10, 4, '10:03:56 AM', NULL, NULL, NULL, '07:04:55 PM', '09:00:59', '2024-02-23'),
(11, 7, '10:11:24 AM', NULL, NULL, NULL, '07:05:07 PM', '08:56:17', '2024-02-23'),
(12, 8, '10:12:58 AM', NULL, NULL, NULL, '07:08:09 PM', '08:54:49', '2024-02-23'),
(13, 6, '10:19:36 AM', NULL, NULL, NULL, '07:08:39 PM', '08:49:03', '2024-02-23'),
(14, 5, '10:21:19 AM', NULL, NULL, NULL, '07:02:54 PM', '08:38:25', '2024-02-23'),
(15, 9, '03:24:54 PM', NULL, NULL, NULL, '11:50:49 PM', '08:25:55', '2024-02-23'),
(16, 5, '10:05:41', NULL, NULL, NULL, '19:22:44', '09:17:03', '2024-02-24'),
(17, 4, '10:00:13', NULL, NULL, NULL, '19:02:51', '09:02:38', '2024-02-24'),
(18, 8, '10:07:54', NULL, NULL, NULL, '19:08:45', '09:00:51', '2024-02-24'),
(19, 7, '10:05:55', NULL, NULL, NULL, '19:06:18', '09:00:23', '2024-02-24'),
(20, 2, '10:08:16', NULL, NULL, NULL, NULL, NULL, '2024-02-24'),
(21, 6, '10:08:34', NULL, NULL, NULL, '19:22:25', '09:13:51', '2024-02-24'),
(22, 9, '11:37:26', NULL, NULL, NULL, '21:40:57', '10:03:31', '2024-02-24'),
(23, 5, '10:00:56', NULL, NULL, NULL, '19:05:17', '09:04:21', '2024-02-26'),
(24, 8, '10:00:07', NULL, NULL, NULL, '19:04:41', '09:04:34', '2024-02-26'),
(25, 4, '10:00:07', NULL, NULL, NULL, NULL, NULL, '2024-02-26'),
(26, 7, '10:00:10', NULL, NULL, NULL, '19:01:58', '09:01:48', '2024-02-26'),
(27, 6, '10:00:24', NULL, NULL, NULL, '19:02:34', '09:02:10', '2024-02-26'),
(28, 1, '10:35:31', NULL, NULL, NULL, '18:55:24', '08:19:53', '2024-02-26'),
(29, 2, '10:47:41', NULL, NULL, NULL, '19:00:28', '08:12:47', '2024-02-26'),
(30, 9, '01:00:57', NULL, NULL, NULL, '16:32:54', '15:31:57', '2024-02-26'),
(31, 1, '09:41:29', NULL, NULL, NULL, '18:55:30', '09:14:01', '2024-02-27'),
(32, 4, '10:01:54', NULL, NULL, NULL, '19:03:02', '09:01:08', '2024-02-27'),
(33, 6, '10:06:05', NULL, NULL, NULL, '19:09:24', '09:03:19', '2024-02-27'),
(34, 7, '10:04:43', NULL, NULL, NULL, '19:04:50', '09:00:07', '2024-02-27'),
(35, 5, '10:05:52', NULL, NULL, NULL, '19:10:37', '09:04:45', '2024-02-27'),
(36, 8, '10:10:40', NULL, NULL, NULL, '19:11:06', '09:00:26', '2024-02-27'),
(37, 2, '10:41:30', NULL, NULL, NULL, '19:00:48', '08:19:18', '2024-02-27'),
(38, 9, '05:13:12', NULL, NULL, NULL, '17:25:21', '12:12:09', '2024-02-27'),
(39, 1, '10:14:01', NULL, NULL, NULL, '19:25:20', '09:11:19', '2024-02-28'),
(40, 8, '11:08:33', NULL, NULL, NULL, '19:28:17', '08:19:44', '2024-02-28'),
(41, 7, '11:08:43', NULL, NULL, NULL, '19:28:17', '08:19:34', '2024-02-28'),
(42, 6, '10:35:06', NULL, NULL, NULL, '22:18:32', '08:43:26', '2024-02-28'),
(43, 5, '11:18:50', NULL, NULL, NULL, '19:29:25', '08:10:35', '2024-02-28'),
(44, 2, '12:21:16', NULL, NULL, NULL, '19:00:04', '06:38:48', '2024-02-28'),
(45, 4, '11:31:48', NULL, NULL, NULL, '19:28:24', '07:56:36', '2024-02-28'),
(46, 9, '04:45:17', NULL, NULL, NULL, NULL, NULL, '2024-02-28'),
(47, 1, '10:02:05', NULL, NULL, NULL, '18:57:41', '08:55:36', '2024-02-29'),
(48, 7, '10:07:01', NULL, NULL, NULL, '19:02:40', '08:55:39', '2024-02-29'),
(49, 8, '10:11:30', NULL, NULL, NULL, '19:04:04', '08:52:34', '2024-02-29'),
(50, 6, '10:12:15', NULL, NULL, NULL, '20:13:30', '10:01:15', '2024-02-29'),
(51, 5, '10:16:03', NULL, NULL, NULL, NULL, NULL, '2024-02-29'),
(52, 4, '11:42:43', NULL, NULL, NULL, '19:02:06', '07:31:23', '2024-02-29'),
(53, 9, '04:09:25', NULL, NULL, NULL, NULL, NULL, '2024-02-29'),
(54, 4, '10:00:25', NULL, NULL, NULL, '19:03:55', '09:03:30', '2024-03-01'),
(55, 1, '10:05:54', '18:42:35', '18:42:39', '00:00:04', '18:42:44', '08:36:50', '2024-03-01'),
(56, 5, '10:06:06', NULL, NULL, NULL, NULL, NULL, '2024-03-01'),
(57, 8, '10:06:16', NULL, NULL, NULL, '19:10:24', '09:04:08', '2024-03-01'),
(58, 7, '10:02:46', NULL, NULL, NULL, '19:04:11', '09:01:25', '2024-03-01'),
(59, 2, '10:38:21', NULL, NULL, NULL, '19:01:36', '08:23:15', '2024-03-01'),
(60, 8, '10:09:12', NULL, NULL, NULL, '19:48:21', '09:39:09', '2024-03-02'),
(61, 7, '10:14:12', NULL, NULL, NULL, '19:14:21', '09:00:09', '2024-03-02'),
(62, 5, '10:21:32', NULL, NULL, NULL, '19:11:22', '08:49:50', '2024-03-02'),
(63, 4, '10:20:34', NULL, NULL, NULL, '19:20:41', '09:00:07', '2024-03-02'),
(64, 2, '11:04:46', NULL, NULL, NULL, '19:23:37', '08:18:51', '2024-03-02'),
(65, 5, '10:07:40', NULL, NULL, NULL, NULL, NULL, '2024-03-04'),
(66, 7, '10:07:56', NULL, NULL, NULL, '19:07:58', '09:00:02', '2024-03-04'),
(67, 4, '10:07:38', NULL, NULL, NULL, '19:08:31', '09:00:53', '2024-03-04'),
(68, 8, '10:11:48', NULL, NULL, NULL, '19:13:19', '09:01:31', '2024-03-04'),
(69, 1, '10:39:07', NULL, NULL, NULL, '19:13:20', '08:35:35', '2024-03-04'),
(70, 2, '11:25:44', NULL, NULL, NULL, '', NULL, '2024-03-04'),
(71, 4, '09:57:14', NULL, NULL, NULL, NULL, NULL, '2024-03-05'),
(72, 8, '10:03:46', NULL, NULL, NULL, '18:48:11', '08:44:25', '2024-03-05'),
(73, 5, '10:04:02', NULL, NULL, NULL, NULL, NULL, '2024-03-05'),
(74, 7, '10:08:08', NULL, NULL, NULL, '19:14:35', '09:06:27', '2024-03-05'),
(75, 2, '10:11:29', '19:23:30', NULL, NULL, '19:23:45', '09:12:16', '2024-03-05'),
(76, 7, '10:08:16', NULL, NULL, NULL, '19:09:07', '09:00:51', '2024-03-06'),
(77, 5, '10:13:02', NULL, NULL, NULL, NULL, NULL, '2024-03-06'),
(78, 2, '10:13:36', NULL, NULL, NULL, '19:08:17', '08:54:41', '2024-03-06'),
(79, 5, '09:45:19', NULL, NULL, NULL, NULL, NULL, '2024-03-07'),
(80, 7, '10:08:25', NULL, NULL, NULL, '19:08:33', '09:00:08', '2024-03-07'),
(81, 4, '10:21:12', NULL, NULL, NULL, NULL, NULL, '2024-03-07'),
(82, 5, '10:08:05', NULL, NULL, NULL, NULL, NULL, '2024-03-08'),
(83, 7, '10:10:31', NULL, NULL, NULL, '19:04:37', '08:54:06', '2024-03-08'),
(84, 4, '10:36:24', NULL, NULL, NULL, '19:42:42', '09:06:18', '2024-03-08'),
(85, 7, '10:02:17', NULL, NULL, NULL, '19:04:06', '09:01:49', '2024-03-09'),
(86, 4, '10:28:33', NULL, NULL, NULL, NULL, NULL, '2024-03-09'),
(87, 5, '10:35:40', NULL, NULL, NULL, NULL, NULL, '2024-03-09'),
(88, 7, '10:00:24', NULL, NULL, NULL, '19:01:26', '09:01:02', '2024-03-11'),
(89, 8, '10:14:28', NULL, NULL, NULL, '19:09:57', '08:55:29', '2024-03-11'),
(90, 7, '10:01:21', NULL, NULL, NULL, '19:02:34', '09:01:13', '2024-03-12'),
(91, 8, '10:06:25', NULL, NULL, NULL, '19:08:31', '09:02:06', '2024-03-12'),
(92, 2, '10:23:48', NULL, NULL, NULL, NULL, NULL, '2024-03-12'),
(93, 4, '10:29:01', NULL, NULL, NULL, NULL, NULL, '2024-03-12'),
(94, 8, '10:02:10', NULL, NULL, NULL, '19:16:42', '09:14:32', '2024-03-13'),
(95, 7, '10:03:27', NULL, NULL, NULL, '19:16:31', '09:13:04', '2024-03-13'),
(96, 5, '10:17:25', NULL, NULL, NULL, NULL, NULL, '2024-03-13'),
(97, 8, '10:03:54', NULL, NULL, NULL, '19:05:56', '09:02:02', '2024-03-14'),
(98, 7, '10:30:11', NULL, NULL, NULL, '19:20:07', '08:49:56', '2024-03-14'),
(99, 4, '10:42:16', NULL, NULL, NULL, NULL, NULL, '2024-03-14'),
(100, 8, '10:04:13', NULL, NULL, NULL, '19:02:09', '08:57:56', '2024-03-15'),
(101, 7, '10:10:21', NULL, NULL, NULL, '19:00:22', '08:50:01', '2024-03-15'),
(102, 8, '10:09:28', NULL, NULL, NULL, '19:09:43', '09:00:15', '2024-03-16'),
(103, 7, '10:11:11', NULL, NULL, NULL, '19:02:49', '08:51:38', '2024-03-16'),
(104, 8, '10:24:10', NULL, NULL, NULL, '18:58:33', '08:34:23', '2024-03-18'),
(105, 7, '10:27:23', NULL, NULL, NULL, '18:58:23', '08:31:00', '2024-03-18'),
(106, 7, '10:09:47', NULL, NULL, NULL, '19:00:20', '08:50:33', '2024-03-19'),
(107, 8, '10:11:32', NULL, NULL, NULL, '19:05:15', '08:53:43', '2024-03-19'),
(108, 4, '10:19:10', NULL, NULL, NULL, NULL, NULL, '2024-03-19'),
(109, 2, '16:56:51', NULL, NULL, NULL, NULL, NULL, '2024-03-19'),
(110, 7, '10:07:42', NULL, NULL, NULL, '18:59:32', '08:51:50', '2024-03-20'),
(111, 8, '10:13:32', NULL, NULL, NULL, '19:00:40', '08:47:08', '2024-03-20'),
(112, 7, '10:08:54', NULL, NULL, NULL, '19:01:27', '08:52:33', '2024-03-21'),
(113, 8, '10:14:42', NULL, NULL, NULL, '19:05:01', '08:50:19', '2024-03-21'),
(114, 2, '14:03:38', NULL, NULL, NULL, NULL, NULL, '2024-03-21'),
(115, 7, '10:04:41', NULL, NULL, NULL, NULL, NULL, '2024-03-22'),
(116, 8, '10:27:15', NULL, NULL, NULL, '19:00:55', '08:33:40', '2024-03-22'),
(117, 7, '10:13:05', NULL, NULL, NULL, '19:00:25', '08:47:20', '2024-03-23'),
(118, 8, '10:53:18', NULL, NULL, NULL, '19:05:46', '08:12:28', '2024-03-23'),
(119, 2, '14:18:47', NULL, NULL, NULL, NULL, NULL, '2024-03-24'),
(120, 7, '10:07:24', NULL, NULL, NULL, '19:00:07', '08:52:43', '2024-03-26'),
(121, 8, '10:29:51', NULL, NULL, NULL, '19:00:36', '08:30:45', '2024-03-26'),
(122, 7, '10:06:40', NULL, NULL, NULL, '18:59:38', '08:52:58', '2024-03-27'),
(123, 8, '10:07:09', NULL, NULL, NULL, '19:01:04', '08:53:55', '2024-03-27'),
(124, 7, '10:11:26', NULL, NULL, NULL, '18:59:41', '08:48:15', '2024-03-28'),
(125, 8, '10:12:24', NULL, NULL, NULL, '18:59:43', '08:47:19', '2024-03-28'),
(126, 7, '10:14:27', NULL, NULL, NULL, '19:00:41', '08:46:14', '2024-03-29'),
(127, 8, '10:18:38', NULL, NULL, NULL, '19:03:57', '08:45:19', '2024-03-29'),
(128, 7, '09:23:09', NULL, NULL, NULL, NULL, NULL, '2024-03-30'),
(129, 8, '15:16:11', NULL, NULL, NULL, '17:45:16', '02:29:05', '2024-03-30'),
(130, 7, '10:12:30', NULL, NULL, NULL, '18:59:48', '08:47:18', '2024-04-01'),
(131, 8, '10:17:07', NULL, NULL, NULL, '19:06:20', '08:49:13', '2024-04-01'),
(132, 7, '10:03:59', NULL, NULL, NULL, NULL, NULL, '2024-04-02'),
(133, 8, '10:13:49', NULL, NULL, NULL, '18:59:06', '08:45:17', '2024-04-02'),
(134, 7, '10:10:20', NULL, NULL, NULL, '18:58:12', '08:47:52', '2024-04-03'),
(135, 8, '10:12:05', NULL, NULL, NULL, '19:02:30', '08:50:25', '2024-04-03'),
(136, 8, '10:19:14', NULL, NULL, NULL, '19:01:20', '08:42:06', '2024-04-04'),
(137, 7, '11:58:33', NULL, NULL, NULL, '18:59:48', '07:01:15', '2024-04-04'),
(138, 7, '10:05:20', NULL, NULL, NULL, '18:58:31', '08:53:11', '2024-04-05'),
(139, 8, '10:06:24', NULL, NULL, NULL, '19:06:39', '09:00:15', '2024-04-05'),
(140, 7, '10:14:35', NULL, NULL, NULL, '18:59:18', '08:44:43', '2024-04-06'),
(141, 8, '10:33:17', NULL, NULL, NULL, '18:59:45', '08:26:28', '2024-04-06'),
(142, 7, '10:09:43', NULL, NULL, NULL, '18:56:46', '08:47:03', '2024-04-08'),
(143, 8, '10:23:30', NULL, NULL, NULL, '19:24:27', '09:00:57', '2024-04-08'),
(144, 7, '10:10:21', NULL, NULL, NULL, '19:00:12', '08:49:51', '2024-04-09'),
(145, 8, '10:14:22', NULL, NULL, NULL, '19:02:49', '08:48:27', '2024-04-09'),
(146, 7, '10:10:09', NULL, NULL, NULL, '18:57:09', '08:47:00', '2024-04-10'),
(147, 8, '10:13:23', NULL, NULL, NULL, '19:01:05', '08:47:42', '2024-04-10'),
(148, 8, '10:02:22', NULL, NULL, NULL, '18:58:40', '08:56:18', '2024-04-11'),
(149, 7, '10:03:33', NULL, NULL, NULL, NULL, NULL, '2024-04-11'),
(150, 7, '10:05:10', NULL, NULL, NULL, NULL, NULL, '2024-04-12'),
(151, 8, '10:33:10', NULL, NULL, NULL, '18:59:43', '08:26:33', '2024-04-12'),
(152, 7, '09:16:47', NULL, NULL, NULL, NULL, NULL, '2024-04-13'),
(153, 8, '10:10:01', NULL, NULL, NULL, '19:00:13', '08:50:12', '2024-04-13'),
(154, 7, '10:12:20', NULL, NULL, NULL, '19:00:17', '08:47:57', '2024-04-15'),
(155, 8, '10:05:09', NULL, NULL, NULL, '19:00:30', '08:55:21', '2024-04-16'),
(156, 7, '10:12:00', NULL, NULL, NULL, '19:01:51', '08:49:51', '2024-04-16'),
(157, 7, '10:06:41', NULL, NULL, NULL, '18:59:13', '08:52:32', '2024-04-17'),
(158, 8, '10:19:20', NULL, NULL, NULL, '16:37:31', '06:18:11', '2024-04-17'),
(159, 7, '10:13:26', NULL, NULL, NULL, '18:57:17', '08:43:51', '2024-04-18'),
(160, 7, '10:09:21', NULL, NULL, NULL, '18:55:17', '08:45:56', '2024-04-19'),
(161, 7, '10:10:21', NULL, NULL, NULL, '19:02:08', '08:51:47', '2024-04-20'),
(162, 7, '10:08:06', NULL, NULL, NULL, '18:59:45', '08:51:39', '2024-04-22'),
(163, 7, '10:12:07', NULL, NULL, NULL, '19:01:31', '08:49:24', '2024-04-23'),
(164, 7, '10:10:07', NULL, NULL, NULL, '19:00:03', '08:49:56', '2024-04-24'),
(165, 7, '10:09:38', NULL, NULL, NULL, '19:01:03', '08:51:25', '2024-04-25'),
(166, 7, '10:14:11', NULL, NULL, NULL, '19:01:00', '08:46:49', '2024-04-26'),
(167, 7, '10:16:35', NULL, NULL, NULL, '18:51:21', '08:34:46', '2024-04-27'),
(168, 7, '11:56:15', NULL, NULL, NULL, '18:59:44', '07:03:29', '2024-04-29'),
(169, 7, '10:08:26', NULL, NULL, NULL, '18:57:58', '08:49:32', '2024-04-30'),
(170, 7, '10:08:57', NULL, NULL, NULL, '18:59:24', '08:50:27', '2024-05-01'),
(171, 7, '10:01:32', NULL, NULL, NULL, NULL, NULL, '2024-05-02'),
(172, 7, '10:07:14', NULL, NULL, NULL, '19:05:57', '08:58:43', '2024-05-03'),
(173, 7, '10:04:13', NULL, NULL, NULL, NULL, NULL, '2024-05-06'),
(174, 7, '10:02:13', NULL, NULL, NULL, NULL, NULL, '2024-05-07'),
(175, 7, '10:06:37', NULL, NULL, NULL, NULL, NULL, '2024-05-08'),
(176, 7, '10:07:35', NULL, NULL, NULL, NULL, NULL, '2024-05-09'),
(177, 7, '10:09:32', NULL, NULL, NULL, '19:01:35', '08:52:03', '2024-05-10'),
(178, 7, '10:05:59', NULL, NULL, NULL, NULL, NULL, '2024-05-11'),
(179, 7, '10:08:33', NULL, NULL, NULL, '19:01:43', '08:53:10', '2024-05-13'),
(180, 7, '10:04:43', NULL, NULL, NULL, NULL, NULL, '2024-05-14'),
(181, 7, '10:28:29', NULL, NULL, NULL, NULL, NULL, '2024-05-15');

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `leave_type` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`id`, `user_name`, `leave_type`, `start_date`, `end_date`, `description`, `status`) VALUES
(1, 'Tanuj Kumar', 'full day leave', '2024-02-01', '2024-02-01', 'Friend Marriage', 'Approved'),
(2, 'Amandeep Singh', 'full day leave', '2024-02-02', '2024-02-02', 'Emergency Leave', 'Approved'),
(3, 'Neha Sharma', 'half day leave', '2024-02-02', '2024-02-02', 'Family Medical Emergency', 'Approved'),
(4, 'Tanuj Kumar', 'full day leave', '2024-02-03', '2024-02-03', 'Sick Leave', 'Approved'),
(5, 'Amandeep Singh', 'short leave', '2024-02-07', '2024-02-07', 'Urgent Personal Work', 'Approved'),
(6, 'Priyam Yadav', 'full day leave', '2024-02-08', '2024-02-08', 'Sick Leave', 'Approved'),
(7, 'Tanuj Kumar', 'short leave', '2024-02-13', '2024-02-13', 'Sick Leave', 'Approved'),
(8, 'Priyam Yadav', 'short leave', '2024-02-16', '2024-02-16', 'Personal Bank Work', 'Approved'),
(9, 'Amandeep Singh', 'full day leave', '2024-02-17', '2024-02-17', 'Family Medical Emergency', 'Approved'),
(10, 'Neha Sharma', 'full day leave', '2024-02-19', '2024-02-20', 'Sister\'s Marriage', 'Approved'),
(11, 'Amandeep Singh', 'full day leave', '2024-02-24', '2024-02-24', 'Personal Work', 'Approved'),
(12, 'Priya Koundal', 'short leave', '2024-02-29', '2024-02-29', 'Urgent work', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `members_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `emp_code` varchar(11) DEFAULT NULL,
  `member_name` varchar(255) DEFAULT NULL,
  `dob` varchar(255) DEFAULT NULL,
  `doj` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `emc_no` varchar(255) DEFAULT NULL,
  `aadhar` varchar(255) DEFAULT NULL,
  `current_address` varchar(255) DEFAULT NULL,
  `permanent_address` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `salary` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`members_id`, `user_id`, `emp_code`, `member_name`, `dob`, `doj`, `email`, `contact_no`, `emc_no`, `aadhar`, `current_address`, `permanent_address`, `image`, `role`, `salary`) VALUES
(1, NULL, 'BMG001', 'Amandeep Singh', '1995-11-10', '2023-07-17', 'beetlemediagroup001@gmail.com', '9876494686', '9814238324', '976087619103', 'Sector 108, Phase 8B, Mohali, SAS Nagar', 'V.P.O katlour City- Cham kaur sahib, Dist- Ropar', 'members/Amandeep Singh.PNG', 'Project Manager', '32,000'),
(2, NULL, 'BMG002', 'Priya Koundal', '2002-01-22', '2023-08-10', 'beetlemediagroup002@gmail.com', '7876043230', '8360392080', '720130637307', 'House no. 2940, Phase 7, Mohali', 'V.P.O. Jarot, Teh Jawali, District Kangra, Himachal Pradesh', 'members/Priya Kumari.jpeg', 'Graphic Designer', '16,000'),
(4, NULL, 'BMG005', 'Priyam Yadav', '2002-07-13', '2023-11-20', 'beetlemediagroup005@gmail.com', '9759754943', '9997219032', '432865836480', 'Nagendra Niwas, Bar Majra, Phase 6 Mohali', 'Bharcuel, Tirozoval, Uttar Pradesh', 'members/Priyam Yadav.PNG', 'Graphics Designer & Video Editor', '15,000'),
(6, NULL, 'BMG007', 'Neha Sharma', '2002-05-16', '2023-12-20', 'beetlemediagroup007@gmail.com', '7876630907', '8544730189', '326028362004', 'House no 1120, 3B2, Sector 60, Mohali', 'H.P. District Bilaspur, Teh. Ghumarwin, P.O. Marhana Pin Code: 174028, Village Kamli', 'members/Neha Sharma.PNG', 'Seo Executive', '15,000'),
(7, NULL, '', 'Barsha Lama Ghising', '2000-01-20', '2023-11-03', 'hr@beetlemediagroup.com', '9310909771', '9402086186', '598856456132', 'Flat no. 510, World One Studio Apartments, Kharar-Landran Road, 140301', 'Rohini Tea Garden, Kurseong, Darjeeling, West Bengal, 734203', 'members/Barsha Lama Ghising.JPG', 'Human Resource(HR)', '20,000'),
(8, NULL, 'BMG008', 'Shallu Sharma', '1996-10-23', '2024-04-06', 'beetlemediagroup008@gmail.com', '8288952219', '9872456958', '738699760133', 'Village - Sahauran, Kharar, Near Saini Gym', 'House no 330, Opposite Gali No. 5, Village Daria, Chandigarh', 'members/Shallu Sharma.PNG', 'Web Developer', '12,000');

-- --------------------------------------------------------

--
-- Table structure for table `performance`
--

CREATE TABLE `performance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `quality` varchar(255) DEFAULT NULL,
  `quality_comment` varchar(255) DEFAULT NULL,
  `attendance` varchar(255) DEFAULT NULL,
  `attendance_comment` varchar(255) DEFAULT NULL,
  `communication` varchar(255) DEFAULT NULL,
  `communication_comment` varchar(255) DEFAULT NULL,
  `problem` varchar(255) DEFAULT NULL,
  `problem_comment` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `time_comment` varchar(255) DEFAULT NULL,
  `cooperative` varchar(255) DEFAULT NULL,
  `cooperative_comment` varchar(255) DEFAULT NULL,
  `creativity` varchar(255) DEFAULT NULL,
  `creativity_comment` varchar(255) DEFAULT NULL,
  `behaviour` varchar(255) DEFAULT NULL,
  `behaviour_comment` varchar(255) DEFAULT NULL,
  `project` varchar(255) DEFAULT NULL,
  `project_comment` varchar(255) NOT NULL,
  `date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `performance`
--

INSERT INTO `performance` (`id`, `user_id`, `name`, `quality`, `quality_comment`, `attendance`, `attendance_comment`, `communication`, `communication_comment`, `problem`, `problem_comment`, `time`, `time_comment`, `cooperative`, `cooperative_comment`, `creativity`, `creativity_comment`, `behaviour`, `behaviour_comment`, `project`, `project_comment`, `date`) VALUES
(1, 1, 'Amandeep Singh', 'Exceeds expectations', '', 'Meets expectations', '', 'Exceeds expectations', '', 'Meets expectations', '', 'Exceeds expectations', '', 'Exceeds expectations', '', 'Exceeds expectations', '', 'Meets expectations', '', 'Exceeds expectations', '', '2024-02-27');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `assigned_by` varchar(255) DEFAULT NULL,
  `assigned_to` varchar(255) DEFAULT NULL,
  `est_time` varchar(255) DEFAULT NULL,
  `priority` enum('High','Medium','Low') DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `user_id`, `project_name`, `client_name`, `assigned_by`, `assigned_to`, `est_time`, `priority`, `date`) VALUES
(1, 1, 'Additional Project', 'BMG', 'Amandeep Singh', 'Amandeep Singh', '08 Hr : 00 Mnts', 'High', ''),
(2, 4, 'Additional Project', 'BMG', 'Amandeep Singh', 'Priya Koundal', '08 Hr : 00 Mnts', 'High', ''),
(3, 5, 'Additional Project', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '08 Hr : 00 Mnts', 'High', ''),
(4, 6, 'Additional Project', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '08 Hr : 00 Mnts', 'High', ''),
(5, 7, 'Additional Project', 'BMG', 'Amandeep Singh', 'Neha Sharma', '08 Hr : 00 Mnts', 'High', ''),
(6, 8, 'Additional Project', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '08 Hr : 00 Mnts', 'High', ''),
(7, 9, 'Additional Project', 'BMG', 'Amandeep Singh', 'Neha Dutt', '08 Hr : 00 Mnts', 'High', ''),
(8, 2, 'Additional Project', 'BMG', 'Barsha Lama Ghising', 'Barsha Lama Ghising', '08 Hr : 00 Mnts', 'High', ''),
(44, 8, 'CRM-BMG', 'BMG', 'Barsha Lama Ghising', 'Shallu Sharma', '08 Hr : 00 Mnts', 'Medium', '2024-02-10'),
(45, 6, 'Test', 'BMG', 'Barsha Lama Ghising', 'Tanuj Kumar', '06 Hr : 30 Mnts', 'High', '2024-02-12'),
(46, 4, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(47, 5, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(48, 6, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(49, 7, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(50, 2, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(51, 8, 'BMG & CCPL', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-13'),
(52, 4, 'BMG', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(53, 5, 'BMG', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(54, 6, 'BMG', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(55, 7, 'BMG', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(56, 2, 'BMG', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(57, 8, 'BMG', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-15'),
(58, 4, 'BMG', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(59, 5, 'BMG', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(60, 6, 'BMG', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(61, 7, 'BMG', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(62, 2, 'BMG', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(63, 8, 'BMG', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-16'),
(64, 5, 'Amit ', 'Client', 'Barsha Lama Ghising', 'Priyam Yadav', '00 Hr : 00 Mnts', 'High', '2024-02-17'),
(65, 5, 'Photoshop Ep 2', 'BMG', 'Barsha Lama Ghising', 'Priyam Yadav', '00 Hr : 00 Mnts', 'Medium', '2024-02-17'),
(66, 5, 'Photoshop Ep 3 (Short)', 'BMG', 'Barsha Lama Ghising', 'Priyam Yadav', '00 Hr : 00 Mnts', 'Medium', '2024-02-17'),
(67, 4, 'Samples for Upwork', 'BMG', 'Barsha Lama Ghising', 'Priya Koundal', '00 Hr : 00 Mnts', 'High', '2024-02-17'),
(68, 4, '1 static post', 'BMG', 'Barsha Lama Ghising', 'Priya Koundal', '00 Hr : 00 Mnts', 'Medium', '2024-02-17'),
(69, 1, 'BMG', 'BMG', 'Amandeep Singh', 'Amandeep Singh', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(70, 4, 'BMG', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(71, 5, 'BMG', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(72, 6, 'BMG', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(73, 7, 'BMG', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(74, 2, 'BMG', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(75, 8, 'BMG', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-19'),
(76, 1, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Amandeep Singh', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(77, 4, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(78, 5, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(79, 6, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(80, 7, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(81, 2, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(82, 8, 'Beetle Media Group (BMG)', '(BMG)', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-20'),
(83, 4, 'Sample Upwork', 'BMG', 'Barsha Lama Ghising', 'Priya Koundal', '00 Hr : 00 Mnts', 'High', '2024-02-21'),
(84, 4, 'Upload post (Social Media)', 'BMG', 'Barsha Lama Ghising', 'Priya Koundal', '00 Hr : 00 Mnts', 'Medium', '2024-02-21'),
(85, 4, 'Upwork Bidding', 'BMG', 'Barsha Lama Ghising', 'Priya Koundal', '00 Hr : 00 Mnts', 'Medium', '2024-02-21'),
(86, 8, 'CRM Designing', '	BMG', 'Amandeep Singh', 'Shallu Sharma', '08 Hr : 30 Mnts', 'Medium', '2024-02-23'),
(87, 8, '	CRM Designing Part 2', '	BMG', 'Amandeep Singh', 'Shallu Sharma', '03 Hr : 10 Mnts', 'High', '2024-02-23'),
(88, 6, 'CRM BMG', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'Medium', '2024-02-23'),
(89, 2, 'Attendance ', 'BMG', 'Barsha Lama Ghising', 'Barsha Lama Ghising', '00 Hr : 00 Mnts', 'Medium', '2024-02-24'),
(90, 1, 'BMG ', 'BMG', 'Amandeep Singh', 'Amandeep Singh', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(91, 4, 'BMG ', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(92, 9, 'BMG ', 'BMG', 'Amandeep Singh', 'Neha Dutt', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(93, 5, 'BMG ', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(94, 6, 'BMG ', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(95, 7, 'BMG ', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(96, 2, 'BMG ', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(97, 8, 'BMG ', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-02-27'),
(98, 1, 'BMG', 'BMG', 'Amandeep Singh', 'Amandeep Singh', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(99, 4, 'BMG', 'BMG', 'Amandeep Singh', 'Priya Koundal', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(100, 9, 'BMG', 'BMG', 'Amandeep Singh', 'Neha Dutt', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(101, 5, 'BMG', 'BMG', 'Amandeep Singh', 'Priyam Yadav', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(102, 6, 'BMG', 'BMG', 'Amandeep Singh', 'Tanuj Kumar', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(103, 7, 'BMG', 'BMG', 'Amandeep Singh', 'Neha Sharma', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(104, 2, 'BMG', 'BMG', 'Amandeep Singh', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'High', '2024-03-01'),
(105, 8, 'BMG', 'BMG', 'Amandeep Singh', 'Shallu Sharma', '09 Hr : 00 Mnts', 'High', '2024-03-01');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `emp_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `task_name` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `tested` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `project_status` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `final_rpt` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`emp_id`, `user_id`, `user_name`, `project_name`, `task_name`, `time`, `tested`, `status`, `project_status`, `date`, `final_rpt`) VALUES
(1, 6, 'Tanuj Kumar', 'CRM-BMG', 'Backend', '08 Hr : 00 Mnts', '6 times', 'Present', NULL, '2024-02-10', 'Fixing The Errors of CRM-BMG'),
(2, 1, 'Amandeep Singh', 'CRM-BMG', 'abcd', '08 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-10', 'Testing'),
(3, 1, 'Amandeep Singh', 'CRM-BMG', 'abcd', '08 Hr : 20 Mnts', '3 times', 'Present', NULL, '2024-02-10', 'CCPL	- I have checked the website to clear the cache on all pages.\r\nCCPL Youtube	- Campaign running well.\r\n(Upwork new client)	- No new work on upwork.\r\nCRM BMG	\"- I have recovered the Facebook page and changed the email to get the account and Facebook \r\n'),
(4, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-12', 'Create 6 Backlink for ccpl\r\n10 Backlinks for guest posting \r\ncheck a Ranking for ccpl and Find Caption for social media Banner '),
(5, 6, 'Tanuj Kumar', 'Additional Project', 'Backend', '08 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-12', 'Solving the Errors of CRM,\r\n - Project Page,\r\n - Leave Page,\r\n - Setting Page.'),
(6, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-12', 'CCPL	\"- I have checked the nitro pack plugin on the website.\r\n- I have checked all pages and cleared the cache on the single page.\r\n- I have all purged the pages in auto mode.\"\r\nCCPL Youtube	- Two short video campaigns stoped.\r\n(Upwork new client)	- No ne'),
(7, 5, 'Priyam Yadav', 'BMG & CCPL', 'Presentation Video', '06 Hr : 30 Mnts', '0 time', 'Present', NULL, '2024-02-13', 'i have created a presentation video for ccpl'),
(8, 5, 'Priyam Yadav', 'Additional Project', 'Presentation Video', '08 Hr : 30 Mnts', '0 time', 'Present', NULL, '2024-02-14', '- I have working on presentation'),
(9, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-14', 'Create 6 Backlink for ccpl\r\n10 Backlinks for guest posting \r\nfind description and check ranking on ccpl and ping all backlinks '),
(10, 6, 'Tanuj Kumar', 'Additional Project', 'Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-14', 'Solving the Errors of CRM,\r\n - Working Dashboard Page,\r\n - Working on Attendance Page'),
(11, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-14', 'CCPL	\"- I have checked the win and spin function for the seminar.\r\n- I have a clean cache on all pages.\r\n- I have optimized the plugin dashboard.\r\n- I have added plugin spin and Win is working on it.\r\n- I have updated design images on the google drive. (W'),
(12, 7, 'Neha Sharma', 'BMG', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-15', 'Create 6 Backlink for ccpl\r\n10 Backlinks for guest posting \r\n ping all backlinks '),
(13, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-15', 'CCPL	\"- I have check Import the data images and videos.\r\n- I have shared on the google drive all images and videos.\r\n- I have to add a new plugin for a spin and win on the home page.\r\n- I have purged the cache on all pages.\r\nCCPL Youtube	\"- New video adde'),
(14, 8, 'Shallu Sharma', 'BMG', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-15', '-Redesign admin setting page and user setting page\r\n-Redesigned admin setting user page\r\n-Add new css class in admin and user dashboard\r\n-Add immigration company data on excel marketing data sheet\r\n-Search some new designing style on codepen'),
(15, 6, 'Tanuj Kumar', 'BMG', 'Backend', '08 Hr : 30 Mnts', '5 times', 'Present', NULL, '2024-02-15', 'Solving the Errors of CRM,\r\n - Worked on Setting Page,\r\n - Working Dashboard Page,\r\n - Working on Attendance Page'),
(16, 8, 'Shallu Sharma', 'BMG', 'Designing', '08 Hr : 30 Mnts', '8 times', 'Present', NULL, '2024-02-16', '-Redesign both admin and user member page.\r\n-Add new classes in both admin and user side crm-bmg page.\r\n-Search some designs for crm bmg.\r\n-Add new data on marketing data excel sheet.'),
(17, 7, 'Neha Sharma', 'BMG', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-16', 'Create 7 Backlink for ccpl\r\n8 Backlinks for Blog Posting \r\nWork on ccpl GMB and check ranking of both website and find caption for social media '),
(18, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-16', 'CCPL	\"- I have change the WP form setting.\r\n- I have add the new fields in QR code form.\r\n- I have removed the lucky win and spin plugin on the website.\r\n- I have change the setting for nitro pack.\"\r\nCCPL Youtube	\"- New video added on the youtube.\r\n- One '),
(19, 6, 'Tanuj Kumar', 'BMG', 'Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-16', 'Designing the CRM,\r\n - Working On Dashboard Page.\r\nTring to understand upwork project.'),
(20, 4, 'Priya Koundal', 'Additional Project', 'Graphic designing', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-17', 'I have posted a  reel on you tube \r\nI have sent proposals on upwork\r\ni have created gif  animation for portfolio'),
(21, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-17', 'Redesign crm-bmg pages'),
(22, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-17', 'Create 10 Backlink for ccpl\r\n10 Backlinks for Blog Posting \r\ncheck ranking for ccpl and ping all backlinks '),
(26, 6, 'Tanuj Kumar', 'Additional Project', 'Backend & Frontend', '08 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-17', 'Designing the CRM,\r\n - Design Dashboard Page,\r\n - Fixing CRM Errors.\r\nWorking on upwork.'),
(27, 1, 'Amandeep Singh', 'BMG', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-19', 'CCPL	\"- I have change QR form setting all fields are required.\r\n- I have clear cache and purge cache in nitro pack plugin.\"\r\nCCPL Youtube	\"- New video added on the youtube in shorts.\r\n- One new Shorts video add in google adds and single add started in all'),
(29, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-19', 'I  have edit a video for Amit arora up work client'),
(30, 4, 'Priya Koundal', 'BMG', 'BMG', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-19', 'I have created a post for BMG\r\nI Have posted it on every BMG Social media\r\ni have applied story on instagram\r\nI have created title and description for short video\r\ni have posted a short on CCPL You tube\"\r\nchanges with the trifolders\r\nI am looking for digi'),
(31, 6, 'Tanuj Kumar', 'BMG', 'Frontend And Backend', '09 Hr : 00 Mnts', '5 times', 'Present', NULL, '2024-02-19', 'Designing the CRM,\r\n - Design The Dashboard Page,\r\n - Design The Clock-In, Clock-Out Timer Design,\r\n - Try to Run Timer Along with the databases. '),
(32, 1, 'Amandeep Singh', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-20', 'add new custom css and html to bmg-crm'),
(33, 4, 'Priya Koundal', 'Additional Project', 'BMG', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-20', '-Facing errors in Assets\r\n-creating new 7  assets in ads\r\n-add new budget\r\n-add specific locations\r\n-add landing page and CCPL logo\r\n-I have posted digital marketing reel on every social media page\r\n-finding issue in reel \r\n-deleted from all the platforms'),
(34, 6, 'Tanuj Kumar', 'Beetle Media Group (BMG)', 'Frontend & Backend', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-20', 'Got success to make timer on dashboard along with database,\r\n - make changes in Performance Page,\r\n - working on CURD operations with databases.'),
(35, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '0 time', 'Present', NULL, '2024-02-21', 'working'),
(36, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-21', '-Add new css code on crm pages \r\n-Add new data on marketing data excel sheet\r\n-Use abode photoshop for website templates'),
(37, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-21', 'Create 10 Backlink for ccpl\r\n7 Backlinks for Blog Posting \r\nworking on ccpl GMB Page and check ranking and ping all backlinks '),
(38, 4, 'Priya Koundal', 'Sample Upwork', 'CREATE POST SOCIAL MEDIA', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-21', '-I have checked the ads that they are working coorectly\r\n-I have created new section on the portfolio for Gif, logo design\r\n-I have Applied case studies on the portfolio section\r\n-I have set margin and padding in all the sections\r\n-I have changed video se'),
(39, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend of Dashboard Page', '09 Hr : 00 Mnts', '5 times', 'Present', NULL, '2024-02-21', 'Successfully Made the Dashbord with features and validations,\r\n - do CURD operations.'),
(41, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '07 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-22', 'Create 5 Backlink for ccpl\r\n6  Backlinks for Blog Posting \r\ncheck ranking and ping all backlinks '),
(42, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-22', '-Learn basics of photoshop\r\n-Search new ideas for crm dashboard\r\n-Redesign crm\r\n-Learn some basics of tailwind css for frontend\r\n-Add new data on excel marketing data'),
(43, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '5 times', 'Present', NULL, '2024-02-22', 'Rebuilt attendance functionaly like total_working_hours of the day,\r\nMake Performance table from 4 different table from database in User End.'),
(44, 9, 'Neha Dutt', 'Additional Project', 'Upwork', '09 Hr : 05 Mnts', '1 time', 'Present', NULL, '2024-02-23', 'Wix website update\r\nDesign labels for false nails\r\nHTML5 Creatives\r\nEdit Graphics\r\nEdit 40 icons for 35$\r\nGraphic Ebook Editor\r\nCooler presentation\r\nPhotoshop faces onto picture for canvas\r\nGraphic Designer\r\n\r\nTotal 9 bids '),
(45, 1, 'Amandeep Singh', 'Additional Project', 'Testing', '08 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-22', 'Testing'),
(46, 1, 'Amandeep Singh', 'Additional Project', 'BMG', '08 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-01', 'Testing'),
(47, 5, 'Priyam Yadav', 'Additional Project', 'Upwork Work & CCPL Video', '08 Hr : 15 Mnts', '3 times', 'Present', NULL, '2024-02-01', 'i have create a page break graphic for up work client\ni have create a video for screen 4k quality '),
(48, 5, 'Priyam Yadav', 'Additional Project', 'Upwork Work & CCPL Video', '08 Hr : 15 Mnts', '3 times', 'Present', NULL, '2024-02-02', 'I have create a sticker for up work client the client name is zach\ni have create a video for screen 4k quality '),
(49, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-01', 'Create Description and Titile for Backlinks \r\nSearch Keywords And websites \r\nCreate 5 Backlinks of Business Listing And 5 Classifide and 3 Video Sharing \r\nPing all Backlinks \r\nSearch captions of social media video and upload video '),
(50, 4, 'Priya Koundal', 'Additional Project', 'BMG Socialmedia, Marketing Details, Upwork client(Michael Jage), Upwork Bidding ', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-01', 'I have posted a short on every social media platform, i have cretaed sheet of Chandigarh immigration services, I have created 3 samples of page break graphics for client\'s website, I Have sent 2 proposals on upwork related to SEO/ Google my business'),
(51, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-10', 'Create Description and Titile for Backlinks \r\nSearch Keywords And websites \r\nCreate 5 Backlinks of Business Listing And 5 Classifide and 3 Video Sharing \r\nPing all Backlinks \r\nSearch captions of social media video and upload video '),
(52, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-13', 'I Have created  content for inner pages \r\ni have check the responsiveness of all the pages\r\nI have checked all the page content \r\nI have created content for Social media description\r\nI have created a post for BMG social media\r\nI have posted the post on li'),
(53, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-12', 'create 5 Backlinks\r\nFind video contant \r\nindex all website pages on google search consloe and check google Analytics\r\nUpload instagram vedio\r\nPing all Backlinks and working on google review  \r\nrun a one campaign and post '),
(54, 4, 'Priya Koundal', 'Additional Project', 'BMG', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-14', 'I have boosted a reel On instagram\r\nI have downloaded a plugin named popup maker\r\ni have add them into ccpl website\r\nthen i have created a popup maker\r\nI have created content for why choose us section\r\nI HAVE Downloaded 12 images for creating new sections'),
(55, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-13', 'create 10 Backlinks\r\nFind video contant \r\nindex all website pages on google search consloe and check google Analytics\r\nPing all Backlinks and working on google review  \r\nCheck campaign views and impression '),
(56, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 25 Mnts', '2 times', 'Present', NULL, '2024-02-15', 'MARKETING STRATEGY\r\nI have created 3 proposals for 3 bids.\r\nMeeting in MD office\r\nI have managed marketing calendar for social media post \r\ni have created daily update sheet\r\nI have checked the client message'),
(57, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '5 times', 'Present', NULL, '2024-02-15', '- Redesign project page\r\n- Created CCPL assessment form in HTML '),
(59, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-16', 'I Have created 9 new banners for  study abroad sections\r\nI have managed marketing calendar for social media post \r\nI have created proposals for 3 bids\r\ni have posted a hiring post on LinkedIn with description\r\nI have posted a hiring post on instagram with'),
(60, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-16', '-I have redesigned the project page and dashboard page\r\n-Working on tutorial page\r\n-Search websites for color combinations\r\n-Created CCPL assessment form with html'),
(61, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '07 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-17', 'I have created a digital marketing ad post for Social Media\r\nI have posted a post on Instagram\r\nI have posted a post on Pinterest\r\nI have posted a post on LinkedIn\r\nI have posted a post on facebook\r\nI HAVE EDITED THE CONTENT ON THE PREVIOUS REEL AND SET A'),
(63, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-17', '-I have completed the redesigning of admin dashboard page, tutorial page and project page\r\n-I have completed the redesigning of user dashboard page, tutorial page and project page'),
(66, 8, 'Shallu Sharma', '	CRM Designing Part 2', 'Designing', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-19', '-Add new css in BMG tutorial page\r\n-Complete redesigning of admin page\r\n-Working on report page'),
(68, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-20', '-Add some new classes in admin report page\r\n-I have redesigned the user report page\r\n-Redesigned both amin and user performance page\r\n-Add new classes in both admin and user side leave page\r\n-Start working on team member page'),
(69, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-22', 'I have created thumbnail for portfolio and logos fo portfolio, created presentation for CCPL Saminar, cretaed icon samples for upwork client, i have posted a reel on CCPL you tube, client send some cahnges with the icons so i recreate the icons.'),
(70, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-21', '-Add new html and css classes in beetle media group crm'),
(72, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '7 times', 'Present', NULL, '2024-02-22', '-Add new modal class in project page\r\n-Make some changes in tutorial page\r\n-Add modal class in dashboard page\r\n-Working on user member page\r\n-Add data on excel marketing data sheet'),
(74, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-14', '-Redesign admin setting page and user setting page\r\n-Redesigned admin setting user page\r\n-Add new css class in admin and user dashboard\r\n-Add immigration company data on excel marketing data sheet\r\n-Search some new designing style on codepen'),
(76, 8, 'Shallu Sharma', '	CRM Designing Part 2', 'Designing', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-07', '-Redesign both admin and user member page\r\n-Add new classes in both admin and user side crm-bmg page.\r\n-Search some designs for crm bmg\r\n-Add new data on marketing data excel sheet'),
(78, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-02', 'i have created 2 posts for BMG\nI have posted a post on BMG s0cial media pages\nI have created SEO Speciallist section in barsha upwork id and applied portfolios\ni have sent proposals related to SEO'),
(79, 8, 'Shallu Sharma', '	CRM Designing Part 2', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-08', '-Redesign crm-bmg'),
(80, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-03', 'Facing some problems in cpu dispay output\r\n- some system functionality is not working properly\r\n- upgrade the system window by it team\r\n- the problem got resolved by the IT team, got a new CPU.\r\ni have created a post for CCPL  2024 GIC Update.\r\nI have che'),
(81, 8, 'Shallu Sharma', '	CRM Designing Part 2', 'Designing', '08 Hr : 40 Mnts', '5 times', 'Present', NULL, '2024-02-09', '-Edit admin member page\r\n-Learn some basics of photoshop\r\n-Scroll freepik website for photoshop '),
(82, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-03', 'create 5 Backlinks\r\ncreate 10 backlinks of ccpl website \r\nPing all Backlinks and post banner on social media \r\nCheck Ranking  on google '),
(83, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '5 times', 'Present', NULL, '2024-02-10', '-Add and remove classes from both admin and user side in bmg-crm'),
(84, 4, 'Priya Koundal', 'Additional Project', 'Applied Google add campaigns / create BMG Portfolio page / Upload post on social media', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-05', 'i have posted a reel on BMG  instagram Account.\r\ni have posted a reel on BMG facebook Account.\r\ni have posted a reel on BMG Pinterest Account.\r\ni have posted a reel on BMG linkedin Account.\r\ni have created camapign for ccpl GIC Update video\r\n have set dai'),
(85, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-05', 'create 10 Backlinks and check ranking on google \r\ncreate 10 backlinks of ccpl website \r\nPing all Backlinks And post video on youtube \r\ncreate tag line for a Basic Computer Banner, Upload Lohari video all social media '),
(86, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '6 times', 'Present', NULL, '2024-02-12', '-Add new css code on crm pages \r\n-Add new data on marketing data excel sheet\r\n-Use abode photoshop for website templates'),
(87, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-06', 'create 10 Backlinks and check ranking on google \r\ncreate 10 backlinks of ccpl website \r\nPing all Backlinks And post video on youtube \r\ncreate tag line for a Basic Computer Banner, Upload Lohari video all social media '),
(88, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '5 times', 'Present', NULL, '2024-02-13', '-Learn basics of photoshop\r\n-Search new ideas for crm dashboard\r\n-Redesign crm\r\n-Learn some basics of tailwind css for frontend\r\n-Add new data on excel marketing data'),
(89, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-06', 'I have removed extra space on the website and check all images are working.\r\n- Check all pages of responsive issues.\r\n- SEO complete ON page.\r\n- Check all buttons in the pages links are working or not.\r\ni have upload a short video on You Tube\r\nI Have chec'),
(90, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-07', '1. Create 10 Backlinks of BMG\r\n2. Create 10 Backlinks of CCPL\r\n3. Check youtube Ranking for both Account\r\n4. post banner of GMB'),
(91, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-08', 'Create 10 Backlinks For BMG\r\nCerate 5 Backilnks for CCPL\r\nworking on ccpl WEbsite ON Page \r\nCheck Ranking both websites '),
(92, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-09', 'Find Metra title and description for both website every page \r\ncheck ranking \r\nWorking on SEO on Page 12 Pages Meta title and DEscription add\r\nWorking on SEO on Page 15 Pages Meta title and DEscription add'),
(93, 4, 'Priya Koundal', 'Additional Project', 'Applied Google add campaigns / create BMG Portfolio page / Upload post on social media', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-07', 'I have changed the header and footer elements\r\nI have changed the images of the website\r\nI have  equally set spacing  in all sections\r\nI have changed the content of the inner pages\r\nI have changed the top banners of the website\r\nI have changed the Gallery'),
(94, 4, 'Priya Koundal', 'Additional Project', 'Applied Google add campaigns / create BMG Portfolio page / Upload post on social media', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-08', 'I  have created a post for BMG social media\r\ni have created  all the pages of  BMG proposal\r\nI have download all the pages into jpg file\r\nAfter downloading all the pages i have created a pdf file.\r\nI have download images for the Proposal\r\ni have re-checke'),
(95, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-09', 'I  have cretaed 2 post for makkar sankranti\r\nI have created 2 post for guru gobind singh jayanti\r\nI have created 1 post for lohri\r\ncombining all the posts 6 are approved\r\nI have searched for  Digital marketing certificate templates\r\nI have created 2 templ'),
(96, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-10', '\"- I have created 4 banners for the client where only 2 are approved by Aman sir\r\n- I Have created a logo for the client\"\r\nI have created templates for identity card for BMG \r\n\r\nI have edited old 3 PPT samples For SEO and sent it to Neha\r\n\r\nI have sent 2 '),
(97, 4, 'Priya Koundal', 'Additional Project', 'BMG , CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-12', 'i have created a post for SEO\r\nI Have created a post for basic computer cources\r\n\r\nI have created new contact form and applied in all the pages\r\n\r\nI have fixed isues in ads campaign\r\ni have created 3 campaigns for video ads.\r\n\r\ni have updated the google a'),
(98, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-03', 'CCPL	\"- I have change ccpl contact form fields.\r\n- I have add the new fields Name, Contact and Subject.\r\n- I have add he email in backend (Query).\"\r\nCCPL Youtube	- New campaign created and runing well.\r\nCRM BMG	- All team asign project and send work.\r\n(Up'),
(99, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-05', 'CCPL	\"- I have add new spiner for collage seminar student.\r\n- I have added a plugin for use the spinner wheel.\r\n- I have check many plugin to spin the wheel.\"\r\nCCPL Youtube	\"-Campaign runing well.\r\n- No new campaign created.\"\r\n(Upwork new client	\"- New cl'),
(100, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-06', 'CCPL	\"- I have removed a spinner plugin because this is not working proper.\r\n- We have wokring on the subdomain for canada.careercreatorsedu.com.\r\n- We are working on the assessment form for use the canada.\"\r\nCCPL Youtube	\"- Campaign runing well.\r\n- one n'),
(101, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-07', 'CCPL	\"- I have check the QR code form.\r\n- I have checked the email for recived the email send in to QR Form.\r\n- I have clear the cache in CCPL Website and increase the speed.\r\n- I have add new plugin in sub domain (Contact Form 7) and working on.\"\r\nCCPL Y'),
(102, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-08', 'CCPL	\"- I have optimize the website speed.\r\n- I have download the Nitro Plugin in wordpress.\r\n- I have create new dashboard on the nitro pack.\r\n- I have change the all dashboard setting and purge the cache.\r\n- I have change the website link in all pages.\"'),
(103, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-03', '\"- I have change ccpl contact form fields.\r\n- I have add the new fields Name, Contact and Subject.\r\n- I have add he email in backend (Query).\"'),
(104, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-09', 'CCPL	\"- I have clear the cache in all pages.\r\n- I have checked the QR form is working.\r\n- I have created a post for UK.\"\r\nCCPL Youtube	- Campaign runing well.\r\n(Upwork new client)	\"- Video create by Priyam update to client and submit the work.\r\n- Hologram'),
(105, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '1 time', 'Present', NULL, '2024-02-05', '\"- I have add new spiner for collage seminar student.\r\n- I have added a plugin for use the spinner wheel.\r\n- I have check many plugin to spin the wheel.\"\r\n\"-Campaign runing well.\r\n- No new campaign created.\"'),
(106, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-06', '\"- I was working on client project to make holographic image.\r\n- I was searching how to make 3d Holographic rendering\"'),
(107, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '6 times', 'Present', NULL, '2024-02-10', 'CCPL	- I have checked the website clear the cache in all pages.\r\nCCPL Youtube	- Campaign runing well.\r\n(Upwork new client)	- No new work on upwork.\r\nCRM BMG	\"- I have recover the facebook page and change the email get the account and facebook \r\npage.\r\n- A'),
(108, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '1 time', 'Present', NULL, '2024-02-07', '\"- I was searching reference for create shorts\r\n- I have created a project and recorded in video form\r\n- I have recorded short in photoshop, the short name is 3d popout effect\r\n- I have edited the short in premier pro and also added subtitles to it.\r\n\"'),
(109, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-12', 'CCPL	\"- I have checked the nitro pack plugin on the website.\r\n- I have checked all pages and cleared the cache on the single page.\r\n- I have all purged the pages in auto mode.\"\r\nCCPL Youtube	- Two short video campaigns stopped.\r\n(Upwork new client)	- No n'),
(110, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '06 Hr : 00 Mnts', '0 time', 'Present', NULL, '2024-02-06', '- Created CCPL assessment form in HTML '),
(111, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 35 Mnts', '4 times', 'Present', NULL, '2024-02-09', '- I have edited a video for Upwork client\r\n- I have create a post for ccpl \r\n- I have change background for client suggestion'),
(112, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 35 Mnts', '3 times', 'Present', NULL, '2024-02-10', '- I have create a post for ccpl \r\n- I have complete a shorts video for bmg social media account\r\n- I have create a long video for bmg youtube account'),
(113, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-12', '- I have edit a video for ccpl\r\n- I have complete a shorts video for bmg social media account\r\n- I have take reference for presentation video'),
(114, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 35 Mnts', '1 time', 'Present', NULL, '2024-02-13', '- I have complete a shorts video for bmg social media account\r\n- I have created a  presentation Video'),
(115, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-14', '- I have complete a shorts video for bmg social media account\r\n- I have created a  presentation Video'),
(116, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-15', '- I have working on a  presentation Video\r\n- I have working on a youtube Shorts video'),
(117, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '06 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-16', '- I have working on a  presentation Video\r\n- I have working on a youtube Long video'),
(118, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 35 Mnts', '3 times', 'Present', NULL, '2024-02-17', '- I have completed a  presentation Video for ccpl\r\n- I have complete a youtube Long video\r\n- I have complete a short video for bmg'),
(119, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-19', '- I have complete a short video for bmg\r\n- I have edit a video for amit upwork client\r\n- I have record a video for bmg short'),
(121, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-20', '- I have edit a video for amit arora up work client\r\n- I have create a shorts video for bmg youtube account'),
(122, 5, 'Priyam Yadav', 'Additional Project', 'BMG & CCPL', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-21', '- Created Amit video\r\n- Made CCPL Presentation \r\nMade a reel for bmg'),
(123, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-13', 'CCPL	\"- Website speed slow and cach the cache in our server.\r\n- I have removed the loaf loader plugin in website.\r\n- I have remove extra code for loader.\r\n- I have optimize the website speed.\r\n- I have deactivated plugin and change the setting in the word'),
(124, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-14', 'CCPL	\"- I have check win and spin function in using for seminar.\r\n- I have clean cache in all pages.\r\n- I have optimize the plugin dashboard.\r\n- I have add plugin spin and win working on it.\r\n- I have update design images on the google drive. (Working)\"\r\n'),
(126, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-15', 'CCPL	\"- I have check Import the data images and videos.\r\n- I have shared on the google drive all images and videos.\r\n- I have to add a new plugin for a spin and win on the home page.\r\n- I have purged the cache in all pages.\"\r\nCCPL Youtube	\"- New video add'),
(127, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-16', 'CCPL	\"- I have change the WP form setting.\r\n- I have add the new fields in QR code form.\r\n- I have removed the lucky win and spin plugin on the website.\r\n- I have change the setting for nitro pack.\"\r\nCCPL Youtube	\"- New video added on the youtube.\r\n- One '),
(128, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-19', 'CCPL	\"- I have change QR form setting all fields are required.\r\n- I have clear cache and purge cache in nitro pack plugin.\"\r\nCCPL Youtube	\"- New video added on the youtube in shorts.\r\n- One new Shorts video add in google adds and single add started in all'),
(130, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-20', 'CCPL	\"- I have check QR form setting all fields are required.\r\n- I have clear cache and purge cache in nitro pack plugin.\r\n- I have manually clear the cache in all pages.\"\r\nCCPL Youtube	- All campaign working proper and increase the leads.\r\n(Upwork new cl'),
(132, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-21', 'CCPL	\"- I have check form on website.\r\n- I have check in the email to submit the form.\r\n- I have clear the cache and optimize the speed in the website.\r\n- We are created presntation video for seminar.\"\r\nCCPL Youtube	\"- All campaign working proper and incr'),
(133, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-23', 'CCPL	\"- We are working on the presntation video for seminar.\r\n- Video changes in all slides priyam change the changes and done the video.\"\r\nCCPL Youtube	- All campaign working proper and increase the leads.\r\n(Upwork new client)	\"- Amit client send changes'),
(134, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-23', '- I have edit a video for amit up work client \r\n- I have edit a short video for bmg youtube account'),
(135, 8, 'Shallu Sharma', 'CRM Designing', 'Designing', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-23', '-Learn basics of photoshop\r\n-Add new css class in bmg-crm\r\n-Add email id and seo data on excel marketing data sheet'),
(136, 6, 'Tanuj Kumar', 'CRM BMG', 'Frontend & Backend', '08 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-23', 'Fix an error on project page,\r\nMake Performance page from Admin End.'),
(137, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-01', 'HR Report.'),
(138, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-02', 'HR Report.'),
(139, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-03', 'HR Report.'),
(140, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-05', 'HR Report.'),
(141, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-06', 'HR Report.'),
(142, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-07', 'HR Report.'),
(143, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-08', 'HR Report.'),
(144, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-09', 'HR Report.'),
(145, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-10', 'HR Report.'),
(146, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-12', 'HR Report.'),
(147, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-13', 'HR Report.'),
(148, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-14', 'HR Report.'),
(149, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-15', 'HR Report.'),
(150, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '10 times', 'Present', NULL, '2024-02-16', 'HR Report.'),
(151, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-17', 'HR Report.'),
(152, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-19', 'HR Report.'),
(153, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-20', 'HR Report.'),
(154, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-21', 'HR Report.'),
(155, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-22', 'HR Report.'),
(156, 2, 'Barsha Lama Ghising', 'Additional Project', '...', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-23', 'HR Report.'),
(163, 4, 'Priya Koundal', 'Additional Project', 'Upwork, CCPL & BMG', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-23', '\"- I have created icons for upwork client\r\n- I have sent it to the client\"\r\n- I have posted digital marketing reel to every page of BMG Social media page\r\n\"- I have searched the thumbnail templates.\r\n- I have created thumbnails for portfolio\r\n- I have cre'),
(164, 7, 'Neha Sharma', 'Additional Project', 'Backlinking', '05 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-02', '13 Baclinks for BMG\r\n7 Backilnks\r\nvideo post on GMB and find caption for social media post \r\ncheck ranking and traffics and ping all backlinks '),
(165, 5, 'Priyam Yadav', 'Additional Project', 'Upwork, CCPL & BMG', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-22', '- I have complete a ccpl presentation \r\n\"- Made changes in the client video as per Amit instructions and gave it to him\r\n- He gave more changes, so edited the video again\"'),
(166, 7, 'Neha Sharma', 'Additional Project', 'Backlinking', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-24', 'Create 7 Backlink for ccpl\r\n6  Backlinks for bussness listing \r\ncheck ranking and ping all backlinks BMG and CCPL working on GMB '),
(167, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '08 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-02', 'Making CRM more functional.\r\n - run the update command\r\n - trying to fix errors.'),
(168, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-05', '\"- Fixing CRM errors \r\n- Worked on Project page on CRM\r\n\"\r\n\"- Try 1-2 Spin & Win Lucky Draw Spinner for CCPL Website\r\n- Making a Form for CCPL Website using WPForms\"'),
(169, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '03 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-06', '\" - Fixing Crm Errors\r\n - Working on Performance page, Reports page, Profile page and Project page\"\r\n - Working on Form '),
(170, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-07', '\" - Working Performance Page\r\n - Also fixing errors of CRM\"\r\n\" - Working on wordpress \r\n - try different form plugins of forms\r\n - creating a form which outputs the data into excel file\"'),
(171, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-08', '\" - Set the user changeability on Performance Page and fix %age logic\r\n - Also fixing errors of CRM\"\r\n - Working on Form'),
(172, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-09', '- Working on the different pages of the CRM Website and try to resolve all the errors in it.'),
(173, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '05 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-13', 'Solving the Errors of CRM,\r\n - Working Dashboard Page'),
(174, 4, 'Priya Koundal', 'Additional Project', 'Upwork, CCPL & BMG', '08 Hr : 30 Mnts', '3 times', 'Present', NULL, '2024-02-24', '- I have checked all the campaigns are working \r\n- I have created new assets files and applied it into the campaign\"\r\n- I have created a post for Ravidas Jayanti for BMG\r\n- I have applied song on the post with clipchamp\r\n- I have created mockups for Portf'),
(175, 7, 'Neha Sharma', 'Additional Project', 'Backlinking', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-24', 'Create 10 Backlink for ccpl\r\n7 Backlinks for Blog submission \r\ncheck ranking and ping all backlinks BMG and CCPL working on GMB and find caption for social media '),
(176, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '08 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-24', '-Check websites for animated login page\r\n-Redesign index page of bmg crm\r\n-Use photoshop tools\r\n-Learn new css code for frontend'),
(177, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend And Backend', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-24', 'Phasing some more error on project page,\r\n - data in the database,\r\n - try to make an animated image for crm.'),
(178, 2, 'Barsha Lama Ghising', 'Additional Project', 'hr', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-26', 'hr '),
(179, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '07 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-26', 'i have edit a video for upwork the client name is amit '),
(180, 5, 'Priyam Yadav', 'Additional Project', 'Photo editing', '07 Hr : 30 Mnts', '2 times', 'Present', NULL, '2024-02-26', ' i have editing a photo for upworkclient'),
(181, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-26', 'Create 10 Backlinks for ccpl Profile Creation\r\n7 Backlinks for Bussness listing \r\nFind Caption for CCPL and BMG Social MEdia VEdio \r\ncheck ranking and ping all backlinks BMG  working on GMB '),
(182, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-26', '- I have checked all the campaigns \r\n- I have  removed a campaign\r\n- I have changed the campaign daily budget\r\n- I have created a Digital marketing post \r\n- I have applied animation on it\r\n- I have posted the post on every social media page\r\n- I have crea'),
(183, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-26', 'Making Performance Page\r\n - dealing with databases and CURD operations'),
(184, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-26', '-Redesign dashboard and performance page\r\n-Practice abode photoshop\r\n-Read wordpress basics \r\n-Learn table related css and tailwind\r\n-Search new websites for animated icons and photoshop images'),
(185, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-26', 'CCPL	\"- I have downloaded the Data for seminar images and videos.\r\n- I have checked all images and videos.\r\n- I have checked all pages in the website and purged the cache.\"\r\nCCPL Youtube	- All campaigns working properly and increasing the leads.\r\n(Upwork '),
(186, 9, 'Neha Dutt', 'Additional Project', 'Upwork - Bidding', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-26', 'Add water mark (image in PNG File)\r\nEditing a photo\r\nReels content\r\nLogo recreation\r\nExisting video edit\r\nInstagram Video\r\nInstagram content / reels\r\nGraphic Designer to build website mockup in WordPress\r\nBanner Ad Design'),
(187, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 00 Mnts', '3 times', 'Present', NULL, '2024-02-27', '-I have created flyer design for portfolio\r\n-I have created Gif for portfolio\r\n-I have created businesss cards for portfolio\r\n-I have created Logo for portfolio\r\n-I have created mockups for portfolio\r\n-I have designed icons and animation for portfolio\r\n-I'),
(188, 1, 'Amandeep Singh', 'BMG ', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-27', '----Project - CCPL----	\r\n\" I have downloaded the edited video for the CCPL Seminar.\r\n- I have sent the changes in the video.\r\n- I have checked all pages on the website and purged the cache.\"\r\nCCPL Youtube	\"- All campaigns working properly and increasing t'),
(189, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '06 Hr : 15 Mnts', '2 times', 'Present', NULL, '2024-02-27', '- i have e dit a video for upwork client amit arora'),
(190, 5, 'Priyam Yadav', 'BMG ', 'Video Create', '02 Hr : 15 Mnts', '2 times', 'Present', NULL, '2024-02-27', '- i have create a short video for bmg youtube account'),
(191, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-27', 'Create 10 Backlinks for ccpl Profile Creation\r\n10 Backlinks for Bussness listing \r\nFind Caption for CCPL and BMG Social MEdia VEdio \r\nping all backlinks '),
(192, 6, 'Tanuj Kumar', 'BMG ', 'Frontend & Backend', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-27', 'Working on Performance Page \r\n - managing multi user insertion and updation.\r\nWorking on Login Page,\r\nAnd Dashboard Page.'),
(193, 8, 'Shallu Sharma', 'BMG ', 'Learn new things', '09 Hr : 00 Mnts', '1 time', 'Present', NULL, '2024-02-27', '-Redesign performance page\r\n-Make two wordpress templates for learning\r\n-Practice abode photoshop'),
(194, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '08 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-28', 'Create 10 Backlinks for ccpl \r\n5 Backlinks for Blog\r\nno internet for 1 hour in the morning\r\nFind Caption for CCPL and BMG Social MEdia VEdio and Backlinking '),
(195, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '4 times', 'Present', NULL, '2024-02-28', 'Working on Login Page,\r\nDesigning the Dashboard Page and doing backend,\r\nand fixing some small errors.'),
(196, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 30 Mnts', '4 times', 'Present', NULL, '2024-02-28', '- Network issue\r\n- I have posted video on ccpl you tube channel\r\n- I have created a campaign for ccpl video\r\n- I have created new assets for video\r\n- I have paused a video from ads.\r\n- I have created banners for portfolio \r\n- I have edited icons for portf'),
(198, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '2 times', 'Present', NULL, '2024-02-28', '-Redesign dashboard page\r\n-Working with wordpress and make one home page with it\r\n-Practice abode photoshop\r\n-Net issue'),
(199, 2, 'Barsha Lama Ghising', 'Additional Project', 'Testing', '09 Hr : 00 Mnts', '9 times', 'Present', NULL, '2024-02-29', 'rht'),
(200, 2, 'Barsha Lama Ghising', 'Additional Project', 'Testing', '06 Hr : 00 Mnts', '4 times', 'Present', 'In Progress', '2024-02-29', 'aaa'),
(201, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '4 times', 'Present', 'In Progress', '2024-02-29', 'bbb'),
(202, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '6 times', 'Present', NULL, '2024-02-29', 'gg'),
(203, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '9 times', 'Present', '', '2024-02-29', 'dgv'),
(204, 6, 'Tanuj Kumar', 'Additional Project', 'Frontend & Backend', '09 Hr : 00 Mnts', '5 times', 'Present', '', '2024-02-29', 'uyv'),
(205, 1, 'Amandeep Singh', 'Additional Project', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-02-29', 'Thursday		\r\nName	Project Name	Task\r\nAmandep singh	CCPL	\"- I have purge the cache and optimization the speed.\r\n- I have added new banner in website and change inner images.\"\r\nAmandep singh	CCPL Youtube	\"- All campaigns working properly and increasing the l'),
(206, 5, 'Priyam Yadav', 'Additional Project', 'Up work client banner create', '06 Hr : 10 Mnts', '4 times', 'Present', 'Completed', '2024-02-29', '- I have create a banner design for upwork  client');
INSERT INTO `reports` (`emp_id`, `user_id`, `user_name`, `project_name`, `task_name`, `time`, `tested`, `status`, `project_status`, `date`, `final_rpt`) VALUES
(207, 5, 'Priyam Yadav', 'Additional Project', 'Ccpl ', '02 Hr : 30 Mnts', '0 time', 'Present', 'In Progress', '2024-02-29', '- I have create a banner for ccpl'),
(208, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '07 Hr : 30 Mnts', '3 times', 'Present', 'Completed', '2024-02-29', '- Changes with the banners\r\n- I have uploaded flyer designs on flyer page\r\n- I have uploaded mockup designs in mockup page\r\n- I have uploaded banners designs in banner page\r\n- I have uploaded new logo designs in logo page\r\n- I have created banner designs '),
(209, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-02-29', '-Redesign dashboard page\r\n-Make single page wordpress file\r\n-Use abode photoshop for wordpress\r\n-Scroll different different websites for pop-ups and notification bar'),
(210, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-02-29', '10 Backlinks for Blog\r\nPing all Backlinks and working on page Google search console \r\nFind Ranking and URL Inspection for  Website checke Google ANylatics aLl Reports '),
(211, 1, 'Amandeep Singh', 'BMG', 'BMG And CCPL And Up Work ANd Team', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-03-01', 'DATE- 01-03-2024	Thursday			\r\nS.No	Name	Project Name	Task	Time Duration\r\n1	Amandep singh	CCPL	\"- I have purged the cache and optimized the speed.\r\n- I have added a new video in the videos slider.\r\n- I have added a new plugin to the website and increased t'),
(212, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '', 'Present', 'In Progress', '2024-03-01', '6 Backlinks for Classified\r\nFine TItle and description\r\n7 Backlinks for Classifide \r\nFind Ranking '),
(213, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 00 Mnts', '2 times', 'Present', 'Completed', '2024-03-01', '-I have created new site links and delete all the previous links\r\n-I am looking for gift box related to clients design\r\n\"-I am looking for post templates \r\n-I have created a post related to website design for BMG Social media\r\n-I have applied animation on'),
(214, 8, 'Shallu Sharma', 'BMG', 'Designing', '09 Hr : 00 Mnts', '4 times', 'Present', 'In Progress', '2024-03-01', '-Redesign admin dashboard page\r\n-Redesign user dashboard page\r\n-Use media query in custom css\r\n-Learn some basics of coding from internet'),
(215, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '06 Hr : 10 Mnts', '1 time', 'Present', 'In Progress', '2024-03-01', '- I have  create a video for upwork client'),
(216, 5, 'Priyam Yadav', 'BMG', 'Packaging design', '02 Hr : 15 Mnts', '2 times', 'Present', 'Completed', '2024-03-01', '- I have create a packaging design for client as aa sample'),
(217, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 00 Mnts', '1 time', 'Present', 'Completed', '2024-03-02', '- I have created a post for BMG Social media\r\n- learn how to enhance the image in photoshop\r\n- learn how to use clipping tool \r\n- I have download the ccpl visa images and videos'),
(218, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '10 times', 'Present', 'In Progress', '2024-03-02', 'Use media query in bmg-crm'),
(219, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-02', '7 Backlinks for Classified\r\nFine TItle and description ping all backlink \r\n8 Backlinks for Classifide '),
(220, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-04', '10 Backlinks for Classified\r\n5 Backlinks for blog subbmission \r\nFine TItle and description ping all backlink Post banner on google my bussnes'),
(221, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-03-04', '-Use media query in both admin and user side  dashboard page, tutorial page and project page'),
(222, 4, 'Priya Koundal', 'Additional Project', 'BMG/CCPL', '09 Hr : 00 Mnts', '2 times', 'Present', 'Completed', '2024-03-04', '-I have created a post for BMG Social media\r\n-I have posted it on BMG social media pages\r\n- Increase add budget\r\n- I have export previous months billing data  from google Adds\r\n- I have paused a campaign.\r\n- Create list of (all ads campaign) likes and imp'),
(223, 5, 'Priyam Yadav', 'Additional Project', 'Video edit', '02 Hr : 10 Mnts', '1 time', 'Present', 'In Progress', '2024-03-04', '- I have create a reel for client on upwork '),
(224, 5, 'Priyam Yadav', 'Additional Project', 'Ccpl Reel editing', '03 Hr : 15 Mnts', '2 times', 'Present', 'Completed', '2024-03-04', '- I have editing a reel for client'),
(225, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 00 Mnts', '5 times', 'Present', 'In Progress', '2024-03-05', '-Use media query in both admin and user report page of bmg-crm\r\n-Use media query in both admin and user leave page of bmg-crm\r\n-Use media query in both admin and user attendance page of bmg-crm\r\n-Use media query in both admin and user performance page of '),
(226, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-05', '8 Backlinks for Profile creation \r\n9 Backlinks for Bussness listing \r\nFind  TItle and description and ping all backlinks And Test all live URL and Check ranking '),
(227, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-06', '5 Backlinks for bussness listing \r\n10 Backlinks for Bussness listing \r\nping all backlinks And Test all live URL and Check ranking \r\ncreate Google google campaign and post youtube vedio for ccpl '),
(228, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-07', '10 Backlinks for Classifde and profile creation\r\n5 Backlinks for Bussness listing \r\nping all backlinks And Test all live URL and Check ranking And Working on Google My bussnes Page '),
(229, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-08', '10 Backlinks for Classifde and profile creation\r\ncheck ranking and working on gmb\r\nCheck google ads and check ranking for website and youtube upload banner on youtube find contant for social media post '),
(230, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '06 Hr : 30 Mnts', '6 times', 'Present', 'Completed', '2024-03-11', '-Design one page for bmg with html and css\r\n-Scroll some websites for gradient effect\r\n-Learn some new codes of html and css from intenet'),
(231, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-11', '8 Backlinks for Classifde and profile creation\r\ncheck ranking and working on gmb \r\ncreate google ads and check ranking for website and croll website live link '),
(232, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '02 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-03-11', '-Use media query in crm-bmg for small screens'),
(233, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-12', '9 Backlinks for social Bookmarking \r\ncheck ranking and working on gmb workin on page \r\ncheck google ads and check ranking for website and croll website live link '),
(234, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-12', '-website homepage template with html, css and bootstrap\r\n-Use abode photoshop for image cutting\r\n-Search images '),
(235, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '7 times', 'Present', 'In Progress', '2024-03-13', '-Learn how to make responsive website pages\r\n-Use abode photoshop for image cutting\r\n-Use media query in crm dashboard page'),
(236, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '8 times', 'Present', 'In Progress', '2024-03-14', '-Add new sections in home page of responsive website page\r\n-Use abode photoshop for image cutting\r\n-Internet issue\r\n-Find related images on internet'),
(237, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-14', '8 Backlinks for social Bookmarking \r\ncreate 5 backlinks for social bookmarking check ranking \r\ncheck google ads and check ranking for website and croll website live link '),
(238, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-15', '10 Backlinks for social Bookmarking \r\ncheck ranking and working onpage \r\ncheck google ads and check ranking for website and croll website live link '),
(239, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '6 times', 'Present', 'In Progress', '2024-03-15', '-Design new ecommerce landing page with html css\r\n-Use abode photoshop for image cutting\r\n-Find related images on internet\r\n-See different platforms for responsive designs'),
(240, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-16', '10 Backlinks for social Bookmarking \r\ncheck ranking and working onpage \r\ncheck google ads and check ranking for website and croll website live link '),
(241, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '7 times', 'Present', 'In Progress', '2024-03-16', '-Add new code on ecommerce landing page \r\n-Use abode photoshop for image cutting\r\n-Find related images on internet\r\n-See different platforms for responsive designs'),
(242, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '5 times', 'Present', 'In Progress', '2024-03-18', '-Add media query on ecommerce landing page '),
(243, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-19', '6 Backlinks for social Bookmarking \r\ncheck ranking and working onpage \r\ncheck google ads and check ranking for website and croll website live link '),
(244, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-19', '-Add media query on ecommerce landing page \r\n-Download client\'s images for editing\r\n-Search images, color codes, responsive code for new landing page\r\n-Start working on new landing page'),
(245, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-20', '6 Backlinks for social Bookmarking and working on Meta tags and meta title \r\ncreate caption for youtube vedio \r\n\"check google ads and check ranking for website and croll website live link and  i did client work\r\n\"'),
(246, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '1 time', 'Present', 'In Progress', '2024-03-20', '-Start new beauty product landing page with html and css\r\n-Search new styles for landing page\r\n-Edit client\'s pics for upwork'),
(247, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-21', '-Edit client\'s pics for upwork\r\n-Working on beauty product landing page'),
(248, 8, 'Shallu Sharma', 'Additional Project', 'Learn new things', '09 Hr : 00 Mnts', '0 time', 'Present', 'In Progress', '2024-03-22', '-Re-edit client\'s pics for upwork\r\n-Working on beauty product landing page'),
(249, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-23', '5 Backlinks for social Bookmarking \r\ncreate caption for youtube vedio \r\n\"check google ads and check ranking for website and croll website live link and  i did client work\r\n\"'),
(250, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-26', '10 Backlinks for social Bookmarking \r\nwork on GMB page \r\ncheck google ads and check ranking for website and croll website live link \r\n'),
(251, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-03-26', '-Working on beauty product landing page\r\n-Browse internet for codes and images'),
(252, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-27', '-Add animations on beauty product landing page\r\n-Browse internet for codes and images'),
(253, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-27', '10 Backlinks for social Bookmarking \r\nwork on GMB page \r\ncheck google ads and check ranking for website and croll website live link '),
(254, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-28', '-Add new sections on beauty product landing page\r\n-Browse internet for codes and images\r\n-Add animations on beauty product landing page\r\n-Practice on new codes'),
(255, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-28', '5 Backlinks for social Bookmarking \r\nwork on GMB page \r\ncheck google ads and check ranking for website and croll website live link \r\n'),
(256, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-03-29', '-Add media query on beauty product landing page\r\n-Browse internet for codes and images\r\n-Add animations on beauty product landing page'),
(257, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-03-29', '10 Backlinks for classified \r\nwork on GMB page \r\ncheck google ads and check ranking for website and croll website live link '),
(258, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-01', '10 Backlinks for classified \r\nwork on GMB page \r\ncheck google ads and check ranking for website and croll website live link '),
(259, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-01', '-Add media query for phone and ipads on beauty product landing page\r\n-Browse internet for codes and images\r\n-Add animations on beauty product landing page'),
(260, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '08 Hr : 00 Mnts', '4 times', 'Present', 'In Progress', '2024-04-02', '-Complete beauty product landing page \r\n-Browse internet for animation codes\r\n-Start working on new landing page '),
(261, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-02', '6 Backlinks for classified \r\nwork on GMB page \r\nwrk on google ads and check ranking for website and croll website live link \r\n'),
(262, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-03', '6 Backlinks for classified \r\nwork on GMB page \r\nwrk on google ads and check ranking for website and croll website live link '),
(263, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'In Progress', '2024-04-03', '-Start working on new landing page with html and css\r\n-Browse internet for images and codes'),
(264, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-04', '-Working on gym landing page for desktop view\r\n-Browse internet for images and codes'),
(265, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-04', '6 Backlinks for Bussness listing \r\nwork on GMB page \r\nwrk on google ads and check ranking for website and croll website live link '),
(266, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'Completed', '2024-04-05', '-Complete html css of gym landing page for desktop view\r\n-Browse internet for images and codes'),
(267, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-05', '6 Backlinks for Bussness listing \r\nwork on GMB page \r\nwrk on google ads and check ranking for website and croll website live link \r\n'),
(268, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-06', '6 Backlinks for Bussness listing \r\nwork on GMB page \r\nwrk on google ads and check ranking for website and croll website live link '),
(269, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '4 times', 'Present', 'Completed', '2024-04-06', '-Complete media query  of gym landing page for computer screen.'),
(270, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-08', '-Complete media query for small screen laptop and mini pads  of gym landing page\r\n-Learn some wordpress basics for website making.'),
(271, 7, 'Neha Sharma', 'Additional Project', 'Backlinking ', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-08', '10 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(272, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-09', '7 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube\r\nwork on google ads and check ranking for website and croll website live link'),
(273, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '6 times', 'Present', 'Completed', '2024-04-09', '-Complete media query for small screen laptop and tablets  of gym landing page\r\n-Learn some wordpress basics for website making\r\n-Browse internet for wordpress tutorials'),
(274, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-10', '7 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(275, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '4 times', 'Present', 'In Progress', '2024-04-10', '-Made some changes in media query of gym landing page\r\n-Learn some wordpress basics for website making\r\n-Browse internet for wordpress tutorials and videos\r\n-Use wordpress divi theme and made pages with it'),
(276, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-11', '10 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(277, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '6 times', 'Present', 'In Progress', '2024-04-11', '-Use wordpress divi theme and made pages with it\r\n-Learn some wordpress basics for website making\r\n-Make business flyer page of bmg with html and css\r\n-Use photoshop for image cutting and make flyer on it.'),
(278, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-12', '5 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(279, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '3 times', 'Present', 'Completed', '2024-04-12', '-With html css made one flyer\r\n-Learn new codes \r\n-Use photoshop for flyer making\r\n-Scroll immigration websites for adding new effects on ccpl website'),
(280, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '5 times', 'Present', 'Completed', '2024-04-13', '-Design one cake and pastry flyer with html and css\r\n-Use abode photoshop for image cutting and cropping\r\n-Saw some videos and websites for adding new custom styles\r\n-Browse internet for related images\r\n-Saw different immigration websites for new effects'),
(281, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-15', '5 Backlinks for classifed\r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(282, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-16', '6 Backlinks for socialbook marking \r\nwork on GMB page updload descripotion for youtube \r\nwork on google ads and check ranking for website and croll website live link '),
(283, 8, 'Shallu Sharma', 'Additional Project', 'Designing', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-16', '-Saw different immigration websites for new effects \r\n-Start new flyer with html and css\r\n-Browse internet for related images\r\n-Use abode photoshop for image cutting and cropping'),
(284, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-17', '6 Backlinks for socialbook marking Create description and title for Backlinking And testing Duplicasy\r\nwork on GMB page and comments '),
(285, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-18', '6 Backlinks for socialbook marking Create description and title for Backlinking And testing Duplicasy\r\nwork on GMB page and comments \r\nwork on google ads and check ranking for website and croll website live link \r\ncreate 4 backlinks '),
(286, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-19', '5 Backlinks for socialbook marking Create description and title for Backlinking And testing Duplicasy\r\nwork on GMB page and comments \r\nwork on google ads and check ranking for website and croll website live link create description for youtube vedio '),
(287, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-20', '6 Backlinks for socialbook marking Create description and title for Backlinking And testing Duplicasy\r\nwork on GMB page and comments \r\nwork on google ads and check ranking for website and croll website live link create description for youtube vedio '),
(288, 7, 'Neha Sharma', 'Additional Project', 'Backlinking / On page work', '09 Hr : 00 Mnts', '2 times', 'Present', 'In Progress', '2024-04-22', '7 Backlinks for socialbook marking Create description and title for Backlinking And testing Duplicasy\r\nwork on GMB page and comments \r\nwork on google ads and check ranking for website and croll website live link create description for youtube vedio ');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `content` varchar(255) DEFAULT NULL,
  `post` varchar(255) DEFAULT NULL,
  `status_by` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`id`, `content`, `post`, `status_by`, `date`) VALUES
(3, 'uploads/1708326911.jpeg', NULL, 'Barsha Lama Ghising', '2024-02-19'),
(4, 'â€œYesterday is history, tomorrow is a mystery, today is a gift of God, which is why we call it the present.â€', NULL, 'Tanuj Kumar', '2024-02-21'),
(5, '\"There is no elevator to SUCESS, You have to take the STAIRS.\"', NULL, 'Tanuj Kumar', '2024-02-22'),
(6, '\"Believe you can and you\'re halfway there.\"', NULL, 'Tanuj Kumar', '2024-02-23'),
(7, '\"If you put your mind to it, you can achieve it.\"', NULL, 'Tanuj Kumar', '2024-02-26'),
(8, '\"The most certain way to succeed is always to try just one more time.\"', NULL, 'Barsha Lama Ghising', '2024-02-27'),
(9, '\"It Makes 20 Years To Make An Overnight Success.\"', NULL, 'Tanuj Kumar', '2024-02-28'),
(10, '\"Jai Siya Ram.\"', 'uploads/1709218567.jpg', 'Tanuj Kumar', '2024-02-29'),
(11, 'Make each day your masterpiece.', 'uploads/1709275423.jpg', 'Neha Sharma', '2024-03-01'),
(12, 'One person can make a difference, and everyone should try.\r\nThank youðŸ‘', 'uploads/1709357761.JPG', 'Neha Sharma', '2024-03-02'),
(13, 'A dream doesnâ€™t become reality through magic; it takes sweat, determination and hard work', 'uploads/1709541344.JPG', 'Barsha Lama Ghising', '2024-03-04'),
(14, 'Nothing is impossible. The word itself says \'I\'m possible!', 'uploads/1709614620.JPG', 'Barsha Lama Ghising', '2024-03-05'),
(15, 'No one is allowed for anytime type of leave this month, whatsoever the reason may be.', 'uploads/1709707002.jpeg', 'Barsha Lama Ghising', '2024-03-06'),
(16, NULL, '1709795053.jpg', NULL, '2024-03-07'),
(17, 'Success usually comes to those who are too busy to be looking for it.', NULL, 'Neha Sharma', '2024-03-11'),
(18, 'Beauty is hidden in everything, just learn how to observe.', NULL, 'Shallu Sharma', '2024-03-23');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `tasks_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `task_name` varchar(255) DEFAULT NULL,
  `assigned_by` varchar(255) DEFAULT NULL,
  `est_time` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `undrstd_req` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`tasks_id`, `user_id`, `project_id`, `user_name`, `task_name`, `assigned_by`, `est_time`, `status`, `undrstd_req`, `date`) VALUES
(1, 7, 5, 'Neha Sharma', 'Backlinking', 'Amandeep Singh', '08 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-10'),
(2, 6, 43, 'Tanuj Kumar', 'Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-10'),
(3, 1, 42, 'Amandeep Singh', 'abcd', 'Amandeep Singh', '04 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-10'),
(4, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-10'),
(5, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-12'),
(6, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-12'),
(7, 6, 4, 'Tanuj Kumar', 'Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-12'),
(8, 6, 48, 'Tanuj Kumar', 'BMG CRM Changes in dashboard', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-13'),
(9, 5, 47, 'Priyam Yadav', 'Presentation Video', 'Amandeep Singh', '06 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-13'),
(10, 5, 3, 'Priyam Yadav', 'Presentation Video', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-14'),
(11, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-14'),
(12, 6, 4, 'Tanuj Kumar', 'Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-14'),
(13, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-14'),
(14, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-15'),
(15, 7, 55, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-15'),
(16, 6, 54, 'Tanuj Kumar', 'Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-15'),
(17, 4, 52, 'Priya Koundal', 'Graphic designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-15'),
(18, 8, 57, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-15'),
(19, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-16'),
(20, 8, 63, 'Shallu Sharma', 'De', 'Amandeep Singh', '00 Hr : 00 Mnts', '', '', '2024-02-16'),
(21, 8, 63, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-16'),
(22, 7, 61, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-16'),
(23, 4, 2, 'Priya Koundal', 'Applied Google add campaigns / create BMG Portfolio page / Upload post on social media', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-16'),
(24, 6, 60, 'Tanuj Kumar', 'Backend', 'Amandeep Singh', '02 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-16'),
(25, 5, 65, 'Priyam Yadav', 'Video edit', 'Barsha Lama Ghising', '02 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-17'),
(26, 4, 2, 'Priya Koundal', 'Graphic designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-17'),
(27, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-17'),
(28, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-17'),
(29, 5, 64, 'Priyam Yadav', 'Video edit', 'Barsha Lama Ghising', '04 Hr : 15 Mnts', 'Completed', 'Yes', '2024-02-17'),
(30, 5, 66, 'Priyam Yadav', 'Video edit', 'Barsha Lama Ghising', '03 Hr : 10 Mnts', 'In Progress', 'Yes', '2024-02-17'),
(31, 6, 4, 'Tanuj Kumar', 'Backend & Frontend', 'Amandeep Singh', '08 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-17'),
(32, 1, 69, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-19'),
(33, 5, 71, 'Priyam Yadav', 'Video Create', 'Amandeep Singh', '02 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-19'),
(34, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '06 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-19'),
(35, 4, 2, 'Priya Koundal', 'BMG', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-19'),
(36, 6, 72, 'Tanuj Kumar', 'Frontend And Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-19'),
(37, 1, 76, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-20'),
(38, 1, 1, 'Amandeep Singh', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-20'),
(39, 4, 2, 'Priya Koundal', 'BMG', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-20'),
(40, 6, 79, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-20'),
(41, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Not Started', 'Yes', '2024-02-21'),
(42, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-21'),
(43, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-21'),
(44, 4, 83, 'Priya Koundal', 'Create Upwork sample', 'Barsha Lama Ghising', '04 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-21'),
(45, 4, 83, 'Priya Koundal', '\"-I have created new section on the portfolio for Gif, logo design -I have Applied case studies on the portfolio section -I have set margin and padding in all the sections -I have changed video section on the portfolio -I have applied testimonial section ', 'Barsha Lama Ghising', '00 Hr : 00 Mnts', '', '', '2024-02-21'),
(46, 4, 83, 'Priya Koundal', '\"-I have created new section on the portfolio for Gif, logo design -I have Applied case studies on the portfolio section -I have set margin and padding in all the sections -I have changed video section on the portfolio -I have applied testemonial section ', 'Barsha Lama Ghising', '00 Hr : 00 Mnts', '', '', '2024-02-21'),
(47, 4, 2, 'Priya Koundal', '2252', 'Amandeep Singh', '02 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-21'),
(48, 4, 83, 'Priya Koundal', 'CREATE POST SOCIAL MEDIA', 'Barsha Lama Ghising', '03 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-21'),
(49, 6, 4, 'Tanuj Kumar', 'Frontend & Backend of Dashboard Page', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-21'),
(50, 5, 3, 'Priyam Yadav', 'Presentation Video', 'Amandeep Singh', '06 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-22'),
(51, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '07 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-22'),
(52, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-22'),
(53, 6, 4, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-22'),
(54, 9, 7, 'Neha Dutt', 'Upwork', 'Amandeep Singh', '09 Hr : 05 Mnts', 'Completed', 'Yes', '2024-02-23'),
(55, 6, 4, 'Tanuj Kumar', 'Backend work on project page', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-23'),
(56, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '04 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-23'),
(57, 8, 86, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '02 Hr : 00 Mnts', 'Not Started', 'Yes', '2024-02-23'),
(58, 1, 1, 'Amandeep Singh', 'Testing', 'Amandeep Singh', '02 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-22'),
(59, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-23'),
(60, 1, 1, 'Amandeep Singh', 'BMG', 'Amandeep Singh', '08 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-01'),
(61, 5, 3, 'Priyam Yadav', 'Presentation Video', 'Amandeep Singh', '02 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-01'),
(62, 4, 2, 'Priya Koundal', 'BMG , CCPL', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-01'),
(63, 5, 3, 'Priyam Yadav', 'BMG , CCPL', 'Amandeep Singh', '08 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-02'),
(64, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-01'),
(65, 4, 2, 'Priya Koundal', 'BMG', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-02'),
(66, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-02'),
(67, 4, 2, 'Priya Koundal', 'BMG, CCPL', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-03'),
(68, 5, 3, 'Priyam Yadav', 'BMG & CCPL', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-23'),
(69, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '06 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-23'),
(70, 6, 88, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-23'),
(71, 9, 7, 'Neha Dutt', 'Upwork- Bidding', 'Amandeep Singh', '09 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-23'),
(72, 2, 8, 'Barsha Lama Ghising', '...', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-24'),
(73, 2, 89, 'Barsha Lama Ghising', 'Rectify and check team attendance', 'Barsha Lama Ghising', '01 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-24'),
(74, 4, 2, 'Priya Koundal', 'Upwork, CCPL & BMG', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-24'),
(75, 7, 5, 'Neha Sharma', 'Backlinking', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-24'),
(76, 5, 3, 'Priyam Yadav', 'Upwork, CCPL & BMG', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-24'),
(77, 6, 4, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-24'),
(78, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '08 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-24'),
(79, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '08 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-24'),
(80, 6, 4, 'Tanuj Kumar', 'Frontend And Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-24'),
(81, 2, 8, 'Barsha Lama Ghising', 'hr', 'Barsha Lama Ghising', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-26'),
(82, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '07 Hr : 30 Mnts', 'In Progress', 'Yes', '2024-02-26'),
(83, 5, 3, 'Priyam Yadav', 'Photo editing', 'Amandeep Singh', '01 Hr : 10 Mnts', 'Completed', 'Yes', '2024-02-26'),
(84, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-26'),
(85, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-26'),
(86, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-26'),
(87, 6, 4, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-26'),
(88, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-26'),
(89, 9, 7, 'Neha Dutt', 'Upwork - Bidding', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-26'),
(90, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', 'Completed', 'Yes', '2024-02-27'),
(91, 1, 69, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-27'),
(92, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '06 Hr : 15 Mnts', 'Completed', 'Yes', '2024-02-27'),
(93, 6, 94, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-27'),
(94, 5, 93, 'Priyam Yadav', 'Video Create', 'Amandeep Singh', '02 Hr : 15 Mnts', 'In Progress', 'Yes', '2024-02-27'),
(95, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-27'),
(96, 8, 97, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-27'),
(97, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '08 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-28'),
(98, 6, 4, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-28'),
(99, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 30 Mnts', 'Completed', 'Yes', '2024-02-28'),
(101, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', 'In Progress', 'Yes', '2024-02-28'),
(102, 2, 8, 'Barsha Lama Ghising', 'Testing', 'Barsha Lama Ghising', '08 Hr : 00 Mnts', NULL, 'Yes', '2024-02-29'),
(103, 6, 4, 'Tanuj Kumar', 'Frontend & Backend', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-02-29'),
(104, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-02-29'),
(105, 5, 3, 'Priyam Yadav', 'Up work client banner create', 'Amandeep Singh', '06 Hr : 10 Mnts', NULL, 'Yes', '2024-02-29'),
(106, 5, 3, 'Priyam Yadav', 'Ccpl ', 'Amandeep Singh', '02 Hr : 30 Mnts', NULL, 'Yes', '2024-02-29'),
(107, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '07 Hr : 30 Mnts', NULL, 'Yes', '2024-02-29'),
(108, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 30 Mnts', NULL, 'Yes', '2024-02-29'),
(109, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-02-29'),
(110, 1, 1, 'Amandeep Singh', 'BMG And CCPL And Up Work ANd Team', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-01'),
(111, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-01'),
(112, 4, 99, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-01'),
(113, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-01'),
(114, 8, 105, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-01'),
(115, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '06 Hr : 10 Mnts', NULL, 'Yes', '2024-03-01'),
(116, 5, 101, 'Priyam Yadav', 'Packaging design', 'Amandeep Singh', '02 Hr : 15 Mnts', NULL, 'Yes', '2024-03-01'),
(117, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-02'),
(118, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-02'),
(119, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-02'),
(120, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-04'),
(121, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-04'),
(122, 4, 2, 'Priya Koundal', 'BMG/CCPL', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-04'),
(123, 5, 3, 'Priyam Yadav', 'Video edit', 'Amandeep Singh', '02 Hr : 10 Mnts', NULL, 'Yes', '2024-03-04'),
(124, 5, 3, 'Priyam Yadav', 'Ccpl Reel editing', 'Amandeep Singh', '03 Hr : 15 Mnts', NULL, 'Yes', '2024-03-04'),
(125, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-05'),
(126, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-05'),
(127, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-06'),
(128, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-07'),
(129, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-08'),
(130, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '06 Hr : 30 Mnts', NULL, 'Yes', '2024-03-11'),
(131, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '02 Hr : 30 Mnts', NULL, 'Yes', '2024-03-11'),
(132, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-11'),
(133, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-12'),
(134, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-12'),
(135, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-13'),
(136, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-14'),
(137, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-14'),
(138, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-15'),
(139, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-15'),
(140, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '08 Hr : 00 Mnts', NULL, 'Yes', '2024-03-16'),
(141, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-16'),
(142, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-18'),
(143, 7, NULL, 'Neha Sharma', 'Backlinking / On page work', NULL, '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-19'),
(144, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-19'),
(145, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-20'),
(146, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-20'),
(147, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-21'),
(148, 8, 6, 'Shallu Sharma', 'Learn new things', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-22'),
(149, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-23'),
(150, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-26'),
(151, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-26'),
(152, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-27'),
(153, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-27'),
(154, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-28'),
(155, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-28'),
(156, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-29'),
(157, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-03-29'),
(158, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-01'),
(159, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-01'),
(160, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-02'),
(161, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-02'),
(162, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-03'),
(163, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-03'),
(164, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-04'),
(165, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-04'),
(166, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-05'),
(167, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-05'),
(168, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-06'),
(169, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-06'),
(170, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-08'),
(171, 7, 5, 'Neha Sharma', 'Backlinking ', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-08'),
(172, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-09'),
(173, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-09'),
(174, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-10'),
(175, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-10'),
(176, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-11'),
(177, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-11'),
(178, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-12'),
(179, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-12'),
(180, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-13'),
(181, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-15'),
(182, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-16'),
(183, 8, 6, 'Shallu Sharma', 'Designing', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-16'),
(184, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-17'),
(185, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-18'),
(186, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-19'),
(187, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-20'),
(188, 7, 5, 'Neha Sharma', 'Backlinking / On page work', 'Amandeep Singh', '09 Hr : 00 Mnts', NULL, 'Yes', '2024-04-22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `image`, `role`) VALUES
(1, 'Amandeep Singh', 'beetlemediagroup001@gmail.com', 'admin1@123', NULL, 'Admin'),
(2, 'Barsha Lama Ghising', 'hr.bmg23@gmail.com', 'admin2@123', NULL, 'Admin'),
(3, 'BMG', 'bmg@gmail.com', 'admin3@123', NULL, 'Admin'),
(4, 'Priya Koundal', 'beetlemediagroup002@gmail.com', 'priya@123', NULL, 'User'),
(5, 'Priyam Yadav', 'beetlemediagroup005@gmail.com', 'priyam@123', NULL, 'User'),
(6, 'Tanuj Kumar', 'beetlemediagroup006@gmail.com', 'tanuj@123', NULL, 'User'),
(7, 'Neha Sharma', 'beetlemediagroup007@gmail.com', 'neha@123', NULL, 'User'),
(8, 'Shallu Sharma', 'beetlemediagroup008@gmail.com', 'Shalu@123', NULL, 'User'),
(9, 'Neha Dutt', 'beetlemediagroup003@gmail.com', 'Neha@123', NULL, 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`members_id`);

--
-- Indexes for table `performance`
--
ALTER TABLE `performance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`tasks_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=182;

--
-- AUTO_INCREMENT for table `leave_applications`
--
ALTER TABLE `leave_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `members_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `performance`
--
ALTER TABLE `performance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=289;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `tasks_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
