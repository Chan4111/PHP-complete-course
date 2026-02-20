-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: multiplereservation
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `multiplereservation`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `multiplereservation` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `multiplereservation`;

--
-- Table structure for table `reservation_daily_prices`
--

DROP TABLE IF EXISTS `reservation_daily_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_daily_prices`
--

LOCK TABLES `reservation_daily_prices` WRITE;
/*!40000 ALTER TABLE `reservation_daily_prices` DISABLE KEYS */;
INSERT INTO `reservation_daily_prices` VALUES (1,6,'2026-02-12',65.49,'2026-02-19 12:25:59'),(2,6,'2026-02-13',117.88,'2026-02-19 12:25:59'),(3,7,'2026-02-12',65.49,'2026-02-19 12:25:59'),(4,7,'2026-02-13',117.88,'2026-02-19 12:25:59'),(5,8,'2026-02-12',65.49,'2026-02-19 12:25:59'),(6,8,'2026-02-13',117.88,'2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_daily_prices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_extras`
--

DROP TABLE IF EXISTS `reservation_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation_extras` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `extra_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_extras`
--

LOCK TABLES `reservation_extras` WRITE;
/*!40000 ALTER TABLE `reservation_extras` DISABLE KEYS */;
INSERT INTO `reservation_extras` VALUES (1,6,'Payment Charge',3.03,'2026-02-19 12:25:59'),(2,7,'Payment Charge',3.03,'2026-02-19 12:25:59'),(3,8,'Payment Charge',3.03,'2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_extras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_fees`
--

DROP TABLE IF EXISTS `reservation_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation_fees` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `fee_name` varchar(100) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_fees`
--

LOCK TABLES `reservation_fees` WRITE;
/*!40000 ALTER TABLE `reservation_fees` DISABLE KEYS */;
INSERT INTO `reservation_fees` VALUES (1,6,'COMMISSION',39.67,'2026-02-19 12:25:59'),(2,6,'ROOM_COMMISSION',39.67,'2026-02-19 12:25:59'),(3,7,'COMMISSION',40.67,'2026-02-19 12:25:59'),(4,7,'ROOM_COMMISSION',98.67,'2026-02-19 12:25:59'),(5,8,'COMMISSION',39.67,'2026-02-19 12:25:59'),(6,8,'ROOM_COMMISSION',39.67,'2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_fees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_guests`
--

DROP TABLE IF EXISTS `reservation_guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_guests`
--

LOCK TABLES `reservation_guests` WRITE;
/*!40000 ALTER TABLE `reservation_guests` DISABLE KEYS */;
INSERT INTO `reservation_guests` VALUES (6,6,'carlosiam','caminos','test@guest.com','+56 333 44 12 77','test address 1','Oraya',NULL,'ES','67856','2026-02-19 12:25:59'),(7,7,'chandan ','Kumar','chandan@guest.com','+56 333 44 12 88','test address 2','Lucknow',NULL,'ES','67865','2026-02-19 12:25:59'),(8,8,'prashant','Kumar','Prashant@guest.com','+56 333 44 12 77','test address 3','patna',NULL,'ES','67856','2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_guests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_payments`
--

DROP TABLE IF EXISTS `reservation_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_payments`
--

LOCK TABLES `reservation_payments` WRITE;
/*!40000 ALTER TABLE `reservation_payments` DISABLE KEYS */;
INSERT INTO `reservation_payments` VALUES (1,6,'payment_on_Booking.com',233.37,'BankTransfer','paid','2026-02-19 12:25:59'),(2,7,'payment_on_Booking.com',233.37,'BankTransfer','paid','2026-02-19 12:25:59'),(3,8,'payment_on_Booking.com',233.37,'BankTransfer','paid','2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_rooms`
--

DROP TABLE IF EXISTS `reservation_rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_rooms`
--

LOCK TABLES `reservation_rooms` WRITE;
/*!40000 ALTER TABLE `reservation_rooms` DISABLE KEYS */;
INSERT INTO `reservation_rooms` VALUES (6,6,'654554343','298916','Apartamento de 3 dormitorios',4,0,0,183.37,NULL,'2026-02-19 12:25:59'),(7,7,'754554343','298916','Apartamento de 3 dormitorios',5,0,0,183.37,NULL,'2026-02-19 12:25:59'),(8,8,'654554343','298916','Apartamento de 3 dormitorios',4,0,0,183.37,NULL,'2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation_taxes`
--

DROP TABLE IF EXISTS `reservation_taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation_taxes` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint NOT NULL,
  `tax_name` varchar(100) DEFAULT NULL,
  `amount` decimal(14,2) DEFAULT NULL,
  `insert_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation_taxes`
--

LOCK TABLES `reservation_taxes` WRITE;
/*!40000 ALTER TABLE `reservation_taxes` DISABLE KEYS */;
INSERT INTO `reservation_taxes` VALUES (1,6,'VAT 10%',18.34,'2026-02-19 12:25:59'),(2,7,'VAT 10%',18.34,'2026-02-19 12:25:59'),(3,8,'VAT 10%',18.34,'2026-02-19 12:25:59');
/*!40000 ALTER TABLE `reservation_taxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (6,1,1,'5433434343','6565645','new','2026-02-12','2026-02-14',2,'EUR','ENG',183.37,NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,0,0),(7,1,1,'5433434398','6565446','new','2026-02-12','2026-02-14',2,'EUR','ENG',183.37,NULL,NULL,'2027-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,0,0),(8,1,1,'5433494343','6565645','new','2026-02-12','2026-02-14',2,'EUR','ENG',183.37,NULL,NULL,'2026-02-08 13:34:10','2026-02-08 13:34:18','2026-02-19 12:25:59',NULL,0,0);
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'admin','81dc9bdb52d04dc20036dbd8313ed055');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'multiplereservation'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-19 17:44:50
