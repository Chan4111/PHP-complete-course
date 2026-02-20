-- Structure for table `reservations`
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

INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('6','1','1','5433434343','6565645','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');
INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('7','1','1','5433434398','6565446','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2027-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');
INSERT INTO `reservations` (`id`,`ota_id`,`account_property_id`,`reservation_id`,`property_id`,`status`,`check_in`,`check_out`,`nights`,`currency`,`language`,`total_amount`,`special_requests`,`guest_comments`,`created_at`,`updated_at`,`insert_time`,`notify_time`,`notify_status`,`notify_count`) VALUES ('8','1','1','5433494343','6565645','new','2026-02-12','2026-02-14','2','EUR','ENG','183.37',NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,'0','0');

