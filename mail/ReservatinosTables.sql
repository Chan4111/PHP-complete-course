-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Feb 16, 2026 at 03:44 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ResaNetworkProd`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint NOT NULL,
  `ota_id` int NOT NULL,
  `account_property_id` int NOT NULL,
  `reservation_id` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `property_id` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `nights` int DEFAULT NULL,
  `currency` char(3) DEFAULT NULL,
  `language` varchar(15) NOT NULL DEFAULT 'ENG',
  `total_amount` decimal(14,2) DEFAULT NULL,
  `special_requests` text,
  `guest_comments` text,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `notify_time` datetime DEFAULT NULL,
  `notify_status` tinyint(1) NOT NULL DEFAULT '0',
  `notify_count` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `ota_id`, `account_property_id`, `reservation_id`, `property_id`, `status`, `check_in`, `check_out`, `nights`, `currency`, `language`, `total_amount`, `special_requests`, `guest_comments`, `created_at`, `updated_at`, `insert_time`, `notify_time`, `notify_status`, `notify_count`) VALUES
(1, 2, 1, 'reser_111', NULL, 'confirmed', '2026-04-01', '2026-04-05', 4, 'USD', 'ENG', 1500.00, 'Early check-in', 'VIP Guest', '2026-02-12 13:21:34', '2026-02-12 13:21:34', '2026-02-12 17:58:01', NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `reservation_daily_prices`
--

CREATE TABLE `reservation_daily_prices` (
  `id` bigint NOT NULL,
  `reservation_room_id` bigint NOT NULL,
  `stay_date` date DEFAULT NULL,
  `final_price` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservation_daily_prices`
--

INSERT INTO `reservation_daily_prices` (`id`, `reservation_room_id`, `stay_date`, `final_price`, `insert_time`) VALUES
(1, 1, '2026-04-01', 300.00, '2026-02-12 19:09:19'),
(2, 1, '2026-04-02', 300.00, '2026-02-12 19:09:19'),
(3, 1, '2026-04-03', 300.00, '2026-02-12 19:09:19'),
(4, 1, '2026-04-04', 300.00, '2026-02-12 19:09:19');

-- --------------------------------------------------------

--
-- Table structure for table `reservation_payments`
--

CREATE TABLE `reservation_payments` (
  `id` bigint NOT NULL,
  `reservation_id` bigint NOT NULL,
  `payment_source` varchar(50) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservation_payments`
--

INSERT INTO `reservation_payments` (`id`, `reservation_id`, `payment_source`, `amount`, `status`, `insert_time`) VALUES
(1, 1, 'OTA', 1500.00, 'paid', '2026-02-12 19:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `reservation_rooms`
--

CREATE TABLE `reservation_rooms` (
  `id` bigint NOT NULL,
  `reservation_id` bigint NOT NULL,
  `room_type` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `adults` int DEFAULT NULL,
  `children` int DEFAULT NULL,
  `room_total` decimal(14,2) DEFAULT NULL,
  `json_raw` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservation_rooms`
--

INSERT INTO `reservation_rooms` (`id`, `reservation_id`, `room_type`, `adults`, `children`, `room_total`, `json_raw`, `insert_time`) VALUES
(1, 1, 'Executive Suite', 2, 0, 1200.00, '', '2026-02-12 19:08:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ota_credentials_id` (`account_property_id`),
  ADD KEY `reservation_ext_id` (`reservation_id`),
  ADD KEY `status` (`status`),
  ADD KEY `check_in` (`check_in`),
  ADD KEY `check_out` (`check_out`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `updated_at` (`updated_at`),
  ADD KEY `insert_time` (`insert_time`),
  ADD KEY `notify_time` (`notify_time`),
  ADD KEY `notify_status` (`notify_status`),
  ADD KEY `notify_count` (`notify_count`),
  ADD KEY `property_ext_id` (`property_id`),
  ADD KEY `ota_id` (`ota_id`,`account_property_id`);

--
-- Indexes for table `reservation_daily_prices`
--
ALTER TABLE `reservation_daily_prices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_room_id` (`reservation_room_id`),
  ADD KEY `stay_date` (`stay_date`);

--
-- Indexes for table `reservation_payments`
--
ALTER TABLE `reservation_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservation_rooms`
--
ALTER TABLE `reservation_rooms`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservation_daily_prices`
--
ALTER TABLE `reservation_daily_prices`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservation_payments`
--
ALTER TABLE `reservation_payments`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservation_rooms`
--
ALTER TABLE `reservation_rooms`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `ota_user_id` FOREIGN KEY (`account_property_id`) REFERENCES `ota_users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
