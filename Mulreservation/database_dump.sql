-- Custom PHP SQL Dump
-- Generation Time: 2026-02-20 06:19:07

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;


-- ---------------------------------------
-- Table structure for table `reservation_daily_prices`
-- ---------------------------------------

CREATE TABLE `reservation_daily_prices` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_room_id` bigint NOT NULL,
  `day` date DEFAULT NULL,
  `price` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reservation_room_id` (`reservation_room_id`),
  KEY `stay_date` (`day`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_daily_prices`

INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('1','6','2026-02-12','65.49','2026-02-19 12:25:59');
INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('2','6','2026-02-13','117.88','2026-02-19 12:25:59');
INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('3','7','2026-02-12','65.49','2026-02-19 12:25:59');
INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('4','7','2026-02-13','117.88','2026-02-19 12:25:59');
INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('5','8','2026-02-12','65.49','2026-02-19 12:25:59');
INSERT INTO `reservation_daily_prices` (`id`,`reservation_room_id`,`day`,`price`,`insert_time`) VALUES ('6','8','2026-02-13','117.88','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_extras`
-- ---------------------------------------

CREATE TABLE `reservation_extras` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `extra_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_extras`

INSERT INTO `reservation_extras` (`id`,`reservation_id`,`extra_name`,`amount`,`insert_time`) VALUES ('1','6','Payment Charge','3.03','2026-02-19 12:25:59');
INSERT INTO `reservation_extras` (`id`,`reservation_id`,`extra_name`,`amount`,`insert_time`) VALUES ('2','7','Payment Charge','3.03','2026-02-19 12:25:59');
INSERT INTO `reservation_extras` (`id`,`reservation_id`,`extra_name`,`amount`,`insert_time`) VALUES ('3','8','Payment Charge','3.03','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_fees`
-- ---------------------------------------

CREATE TABLE `reservation_fees` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `fee_name` varchar(100) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_fees`

INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('1','6','COMMISSION','39.67','2026-02-19 12:25:59');
INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('2','6','ROOM_COMMISSION','39.67','2026-02-19 12:25:59');
INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('3','7','COMMISSION','40.67','2026-02-19 12:25:59');
INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('4','7','ROOM_COMMISSION','98.67','2026-02-19 12:25:59');
INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('5','8','COMMISSION','39.67','2026-02-19 12:25:59');
INSERT INTO `reservation_fees` (`id`,`reservation_id`,`fee_name`,`amount`,`insert_time`) VALUES ('6','8','ROOM_COMMISSION','39.67','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_guests`
-- ---------------------------------------

CREATE TABLE `reservation_guests` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address_raw` varchar(255) DEFAULT NULL,
  `city` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `state` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `country` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `zip` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_guests`

INSERT INTO `reservation_guests` (`id`,`reservation_id`,`first_name`,`last_name`,`email`,`phone`,`address_raw`,`city`,`state`,`country`,`zip`,`insert_time`) VALUES ('6','6','carlosiam','caminos','test@guest.com','+56 333 44 12 77','test address 1','Oraya',NULL,'ES','67856','2026-02-19 12:25:59');
INSERT INTO `reservation_guests` (`id`,`reservation_id`,`first_name`,`last_name`,`email`,`phone`,`address_raw`,`city`,`state`,`country`,`zip`,`insert_time`) VALUES ('7','7','chandan ','Kumar','chandan@guest.com','+56 333 44 12 88','test address 2','Lucknow',NULL,'ES','67865','2026-02-19 12:25:59');
INSERT INTO `reservation_guests` (`id`,`reservation_id`,`first_name`,`last_name`,`email`,`phone`,`address_raw`,`city`,`state`,`country`,`zip`,`insert_time`) VALUES ('8','8','prashant','Kumar','Prashant@guest.com','+56 333 44 12 77','test address 3','patna',NULL,'ES','67856','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_payments`
-- ---------------------------------------

CREATE TABLE `reservation_payments` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `payment_source` varchar(50) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `payment_notes` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_payments`

INSERT INTO `reservation_payments` (`id`,`reservation_id`,`payment_source`,`amount`,`payment_notes`,`status`,`insert_time`) VALUES ('1','6','payment_on_Booking.com','233.37','BankTransfer','paid','2026-02-19 12:25:59');
INSERT INTO `reservation_payments` (`id`,`reservation_id`,`payment_source`,`amount`,`payment_notes`,`status`,`insert_time`) VALUES ('2','7','payment_on_Booking.com','233.37','BankTransfer','paid','2026-02-19 12:25:59');
INSERT INTO `reservation_payments` (`id`,`reservation_id`,`payment_source`,`amount`,`payment_notes`,`status`,`insert_time`) VALUES ('3','8','payment_on_Booking.com','233.37','BankTransfer','paid','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_rooms`
-- ---------------------------------------

CREATE TABLE `reservation_rooms` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `external_room_id` varchar(30) NOT NULL,
  `external_rate_id` varchar(30) DEFAULT NULL,
  `external_room_type` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `adults` tinyint NOT NULL DEFAULT '0',
  `childrens` tinyint NOT NULL DEFAULT '0',
  `infants` tinyint NOT NULL DEFAULT '0',
  `room_total` decimal(14,2) DEFAULT NULL,
  `json_raw` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_rooms`

INSERT INTO `reservation_rooms` (`id`,`reservation_id`,`external_room_id`,`external_rate_id`,`external_room_type`,`adults`,`childrens`,`infants`,`room_total`,`json_raw`,`insert_time`) VALUES ('6','6','654554343','298916','Apartamento de 3 dormitorios','4','0','0','183.37',NULL,'2026-02-19 12:25:59');
INSERT INTO `reservation_rooms` (`id`,`reservation_id`,`external_room_id`,`external_rate_id`,`external_room_type`,`adults`,`childrens`,`infants`,`room_total`,`json_raw`,`insert_time`) VALUES ('7','7','754554343','298916','Apartamento de 3 dormitorios','5','0','0','183.37',NULL,'2026-02-19 12:25:59');
INSERT INTO `reservation_rooms` (`id`,`reservation_id`,`external_room_id`,`external_rate_id`,`external_room_type`,`adults`,`childrens`,`infants`,`room_total`,`json_raw`,`insert_time`) VALUES ('8','8','654554343','298916','Apartamento de 3 dormitorios','4','0','0','183.37',NULL,'2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservation_taxes`
-- ---------------------------------------

CREATE TABLE `reservation_taxes` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `tax_name` varchar(100) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservation_taxes`

INSERT INTO `reservation_taxes` (`id`,`reservation_id`,`tax_name`,`amount`,`insert_time`) VALUES ('1','6','VAT 10%','18.34','2026-02-19 12:25:59');
INSERT INTO `reservation_taxes` (`id`,`reservation_id`,`tax_name`,`amount`,`insert_time`) VALUES ('2','7','VAT 10%','18.34','2026-02-19 12:25:59');
INSERT INTO `reservation_taxes` (`id`,`reservation_id`,`tax_name`,`amount`,`insert_time`) VALUES ('3','8','VAT 10%','18.34','2026-02-19 12:25:59');


-- ---------------------------------------
-- Table structure for table `reservations`
-- ---------------------------------------

CREATE TABLE `reservations` (
  `id` bigint NOT NULL AUTO_INCREMENT,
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
  `notify_count` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `ota_credentials_id` (`account_property_id`),
  KEY `reservation_ext_id` (`reservation_id`),
  KEY `status` (`status`),
  KEY `check_in` (`check_in`),
  KEY `check_out` (`check_out`),
  KEY `created_at` (`created_at`),
  KEY `updated_at` (`updated_at`),
  KEY `insert_time` (`insert_time`),
  KEY `notify_time` (`notify_time`),
  KEY `notify_status` (`notify_status`),
  KEY `notify_count` (`notify_count`),
  KEY `property_ext_id` (`property_id`),
  KEY `ota_id` (`ota_id`,`account_property_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `reservations`

INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('6','1','1','5433434343','6565645','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');
INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('7','1','1','5433434398','6565446','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2027-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');
INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('8','1','1','5433494343','6565645','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');


-- ---------------------------------------
-- Table structure for table `users`
-- ---------------------------------------

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table `users`

INSERT INTO `users` (`id`,`username`,`password`) VALUES ('3','admin','81dc9bdb52d04dc20036dbd8313ed055');

COMMIT;
