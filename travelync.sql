-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3309
-- Generation Time: Apr 15, 2026 at 02:17 PM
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
-- Database: `travelync`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'admin123@gmail.com', 'admin123H@', '2026-04-06 12:08:03');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('bus','train','flight') DEFAULT NULL,
  `from_city` varchar(100) DEFAULT NULL,
  `to_city` varchar(100) DEFAULT NULL,
  `journey_date` date DEFAULT NULL,
  `class_type` varchar(50) DEFAULT NULL,
  `p_name` varchar(100) DEFAULT NULL,
  `p_age` int(11) DEFAULT NULL,
  `p_gender` varchar(20) DEFAULT NULL,
  `seat_no` varchar(10) DEFAULT NULL,
  `operator` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` enum('upcoming','completed','cancelled') DEFAULT 'upcoming',
  `pnr` varchar(20) DEFAULT NULL,
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `confirmed_by` int(11) DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `type`, `from_city`, `to_city`, `journey_date`, `class_type`, `p_name`, `p_age`, `p_gender`, `seat_no`, `operator`, `amount`, `status`, `pnr`, `booked_at`, `confirmed_by`, `confirmed_at`) VALUES
(1, 0, NULL, 'Mumbai', 'Pune', '2026-04-07', 'economic', 'hardik', 16, 'male', '124', NULL, 850.00, 'upcoming', 'TL10599461', '2026-04-06 11:44:58', NULL, NULL),
(2, 1, NULL, 'Mumbai', 'Pune', '2026-04-07', 'economic', 'neem', 17, 'male', '34', NULL, 850.00, 'upcoming', 'TL41733943', '2026-04-06 12:16:56', NULL, NULL),
(3, 1, NULL, 'Ahmedabad', 'Rajkot', '2026-04-08', 'seater', 'ramesh ', 21, 'male', '23', NULL, 850.00, 'upcoming', 'TL37626049', '2026-04-07 04:46:46', NULL, NULL),
(4, 0, NULL, '', '', '0000-00-00', 'sleeper', '', 0, '', '', NULL, 850.00, 'upcoming', 'TL29868202', '2026-04-08 04:36:07', NULL, NULL),
(5, 0, NULL, '', '', '2026-04-09', 'seater', 'hardik', 17, 'male', '123', NULL, 850.00, 'upcoming', 'TL46681918', '2026-04-08 04:37:45', NULL, NULL),
(6, 0, NULL, '', '', '2026-04-23', 'economic', 'Neem', 18, 'male', '44', NULL, 850.00, 'upcoming', 'TL49900339', '2026-04-08 04:40:28', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pnr` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `reply_msg` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `pnr`, `message`, `sent_at`, `status`, `reply_msg`, `replied_at`) VALUES
(1, 'hardik', 'test@gmail.com', '1232312', 'hi this is test ', '2026-04-06 11:47:00', 'replied', 'hello', '2026-04-06 12:13:46'),
(2, 'ramesh', 'ramesh397@gmail.com', 'TL37626049', 'mare javu chhe pan bas nathi', '2026-04-07 05:05:00', 'replied', 'to hu su karu', '2026-04-07 05:05:15');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `type` enum('bus','train','flight') DEFAULT NULL,
  `operator` varchar(100) DEFAULT NULL,
  `from_city` varchar(100) DEFAULT NULL,
  `to_city` varchar(100) DEFAULT NULL,
  `depart_time` varchar(20) DEFAULT NULL,
  `arrive_time` varchar(20) DEFAULT NULL,
  `duration` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `rating` varchar(10) DEFAULT NULL,
  `seats_left` int(11) DEFAULT NULL,
  `live_track` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `type`, `operator`, `from_city`, `to_city`, `depart_time`, `arrive_time`, `duration`, `price`, `rating`, `seats_left`, `live_track`) VALUES
(1, 'bus', 'GSRTC Volvo AC', 'Ahmedabad', 'Surat', '06:00 AM', '09:30 AM', '3h 30m', 320.00, '4.5', 18, 1),
(2, 'bus', 'GSRTC Express', 'Ahmedabad', 'Surat', '09:00 AM', '12:30 PM', '3h 30m', 250.00, '4.2', 25, 1),
(3, 'bus', 'Neeta Travels', 'Ahmedabad', 'Surat', '11:00 PM', '02:30 AM', '3h 30m', 380.00, '4.7', 10, 1),
(4, 'bus', 'GSRTC Volvo AC', 'Ahmedabad', 'Rajkot', '07:00 AM', '11:30 AM', '4h 30m', 350.00, '4.4', 15, 1),
(5, 'bus', 'Patel Travels', 'Ahmedabad', 'Rajkot', '10:00 PM', '02:30 AM', '4h 30m', 420.00, '4.6', 8, 1),
(6, 'bus', 'GSRTC Express', 'Ahmedabad', 'Vadodara', '06:30 AM', '08:30 AM', '2h 00m', 180.00, '4.3', 30, 1),
(7, 'bus', 'Neeta Travels', 'Ahmedabad', 'Vadodara', '08:00 PM', '10:00 PM', '2h 00m', 220.00, '4.5', 20, 1),
(8, 'bus', 'GSRTC Volvo AC', 'Surat', 'Rajkot', '08:00 AM', '01:00 PM', '5h 00m', 480.00, '4.4', 12, 1),
(9, 'bus', 'Patel Travels', 'Surat', 'Rajkot', '10:00 PM', '03:00 AM', '5h 00m', 520.00, '4.6', 6, 1),
(10, 'bus', 'GSRTC Express', 'Surat', 'Vadodara', '07:00 AM', '09:30 AM', '2h 30m', 200.00, '4.2', 22, 1),
(11, 'bus', 'GSRTC Volvo AC', 'Rajkot', 'Ahmedabad', '06:00 AM', '10:30 AM', '4h 30m', 350.00, '4.5', 14, 1),
(12, 'bus', 'Neeta Travels', 'Rajkot', 'Ahmedabad', '09:00 PM', '01:30 AM', '4h 30m', 400.00, '4.7', 9, 1),
(13, 'bus', 'GSRTC Express', 'Vadodara', 'Surat', '07:30 AM', '10:00 AM', '2h 30m', 195.00, '4.3', 28, 1),
(14, 'bus', 'Patel Travels', 'Vadodara', 'Ahmedabad', '08:00 PM', '10:00 PM', '2h 00m', 210.00, '4.5', 16, 1),
(15, 'bus', 'GSRTC Volvo AC', 'Rajkot', 'Surat', '07:00 AM', '12:00 PM', '5h 00m', 490.00, '4.4', 11, 1),
(16, 'train', 'Shatabdi Express', 'Ahmedabad', 'Surat', '06:25 AM', '08:45 AM', '2h 20m', 485.00, '4.7', 40, 1),
(17, 'train', 'Gujarat Express', 'Ahmedabad', 'Surat', '11:00 PM', '01:30 AM', '2h 30m', 280.00, '4.3', 55, 1),
(18, 'train', 'Janshatabdi Express', 'Ahmedabad', 'Surat', '02:00 PM', '04:25 PM', '2h 25m', 360.00, '4.5', 30, 1),
(19, 'train', 'Saurashtra Express', 'Ahmedabad', 'Rajkot', '11:30 PM', '05:00 AM', '5h 30m', 310.00, '4.2', 60, 1),
(20, 'train', 'Rajkot Intercity', 'Ahmedabad', 'Rajkot', '06:05 AM', '11:00 AM', '4h 55m', 395.00, '4.5', 35, 1),
(21, 'train', 'Shatabdi Express', 'Ahmedabad', 'Vadodara', '06:25 AM', '07:55 AM', '1h 30m', 320.00, '4.7', 42, 1),
(22, 'train', 'Double Decker', 'Ahmedabad', 'Vadodara', '06:00 AM', '07:40 AM', '1h 40m', 415.00, '4.8', 25, 1),
(23, 'train', 'Gujarat Mail', 'Ahmedabad', 'Vadodara', '11:45 PM', '01:15 AM', '1h 30m', 210.00, '4.1', 70, 1),
(24, 'train', 'Surat Rajkot Express', 'Surat', 'Rajkot', '08:15 PM', '05:30 AM', '9h 15m', 420.00, '4.0', 50, 1),
(25, 'train', 'Janshatabdi Express', 'Surat', 'Ahmedabad', '02:50 PM', '05:10 PM', '2h 20m', 360.00, '4.5', 28, 1),
(26, 'train', 'Gujarat Express', 'Surat', 'Vadodara', '12:30 AM', '02:15 AM', '1h 45m', 195.00, '4.2', 45, 1),
(27, 'train', 'Rajkot Intercity', 'Rajkot', 'Ahmedabad', '12:40 PM', '05:30 PM', '4h 50m', 395.00, '4.5', 32, 1),
(28, 'train', 'Saurashtra Express', 'Rajkot', 'Surat', '06:15 PM', '03:30 AM', '9h 15m', 420.00, '4.0', 48, 1),
(29, 'train', 'Double Decker', 'Vadodara', 'Ahmedabad', '08:10 AM', '09:50 AM', '1h 40m', 415.00, '4.8', 20, 1),
(30, 'train', 'Gujarat Mail', 'Vadodara', 'Surat', '10:30 PM', '12:15 AM', '1h 45m', 195.00, '4.2', 38, 1),
(31, 'flight', 'IndiGo 6E-441', 'Ahmedabad', 'Mumbai', '06:00 AM', '07:05 AM', '1h 05m', 2500.00, '4.6', 120, 1),
(32, 'flight', 'Air India AI-657', 'Ahmedabad', 'Mumbai', '09:30 AM', '10:35 AM', '1h 05m', 3200.00, '4.4', 95, 1),
(33, 'flight', 'SpiceJet SG-161', 'Ahmedabad', 'Mumbai', '02:00 PM', '03:05 PM', '1h 05m', 2200.00, '4.2', 140, 1),
(34, 'flight', 'IndiGo 6E-442', 'Mumbai', 'Ahmedabad', '07:30 AM', '08:35 AM', '1h 05m', 2500.00, '4.6', 115, 1),
(35, 'flight', 'Air India AI-658', 'Mumbai', 'Ahmedabad', '11:00 AM', '12:05 PM', '1h 05m', 3100.00, '4.4', 90, 1),
(36, 'flight', 'IndiGo 6E-551', 'Ahmedabad', 'Delhi', '05:30 AM', '07:30 AM', '2h 00m', 3800.00, '4.7', 150, 1),
(37, 'flight', 'Air India AI-401', 'Ahmedabad', 'Delhi', '10:00 AM', '12:00 PM', '2h 00m', 4500.00, '4.5', 100, 1),
(38, 'flight', 'Vistara UK-611', 'Ahmedabad', 'Delhi', '07:00 PM', '09:00 PM', '2h 00m', 5200.00, '4.8', 70, 1),
(39, 'flight', 'IndiGo 6E-552', 'Delhi', 'Ahmedabad', '06:00 AM', '08:00 AM', '2h 00m', 3900.00, '4.7', 145, 1),
(40, 'flight', 'Air India AI-402', 'Delhi', 'Ahmedabad', '11:30 AM', '01:30 PM', '2h 00m', 4400.00, '4.5', 105, 1),
(41, 'flight', 'IndiGo 6E-661', 'Surat', 'Delhi', '06:30 AM', '08:45 AM', '2h 15m', 4200.00, '4.5', 130, 1),
(42, 'flight', 'SpiceJet SG-341', 'Surat', 'Delhi', '12:00 PM', '02:15 PM', '2h 15m', 3800.00, '4.3', 140, 1),
(43, 'flight', 'IndiGo 6E-662', 'Delhi', 'Surat', '09:00 AM', '11:15 AM', '2h 15m', 4100.00, '4.5', 125, 1),
(44, 'flight', 'IndiGo 6E-771', 'Ahmedabad', 'Surat', '07:00 AM', '07:55 AM', '55m', 1800.00, '4.4', 90, 1),
(45, 'flight', 'SpiceJet SG-451', 'Ahmedabad', 'Surat', '01:00 PM', '01:55 PM', '55m', 1600.00, '4.2', 100, 1),
(46, 'flight', 'IndiGo 6E-772', 'Surat', 'Ahmedabad', '09:00 AM', '09:55 AM', '55m', 1850.00, '4.4', 85, 1),
(47, 'flight', 'IndiGo 6E-881', 'Rajkot', 'Mumbai', '08:00 AM', '09:15 AM', '1h 15m', 2800.00, '4.5', 110, 1),
(48, 'flight', 'Air India AI-771', 'Rajkot', 'Mumbai', '02:00 PM', '03:15 PM', '1h 15m', 3400.00, '4.4', 80, 1),
(49, 'flight', 'IndiGo 6E-882', 'Mumbai', 'Rajkot', '10:00 AM', '11:15 AM', '1h 15m', 2900.00, '4.5', 105, 1),
(50, 'flight', 'IndiGo 6E-991', 'Rajkot', 'Delhi', '06:00 AM', '08:30 AM', '2h 30m', 4500.00, '4.6', 120, 1),
(51, 'flight', 'SpiceJet SG-561', 'Rajkot', 'Delhi', '11:00 AM', '01:30 PM', '2h 30m', 4000.00, '4.3', 130, 1),
(52, 'flight', 'IndiGo 6E-992', 'Delhi', 'Rajkot', '09:00 AM', '11:30 AM', '2h 30m', 4400.00, '4.6', 115, 1),
(53, 'flight', 'SpiceJet SG-562', 'Delhi', 'Rajkot', '02:00 PM', '04:30 PM', '2h 30m', 3900.00, '4.3', 125, 1),
(54, 'bus', 'GSRTC', 'virnager', 'RK univercity', '6:15', '7:05', '40MIN', 37.00, '4.2', 90, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'hardik', 'test@gmail.com', 'Hardik@1219M', '2026-04-06 11:39:01'),
(2, 'rupeshsir', 'rupeshsir@gmail.com', 'Rupesh@12345', '2026-04-08 07:06:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pnr` (`pnr`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
