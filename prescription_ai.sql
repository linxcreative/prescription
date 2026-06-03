-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: prescription
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `advices`
--

DROP TABLE IF EXISTS `advices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `advice_text` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `advices_created_by_foreign` (`created_by`),
  KEY `advices_updated_by_foreign` (`updated_by`),
  CONSTRAINT `advices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `advices_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advices`
--

LOCK TABLES `advices` WRITE;
/*!40000 ALTER TABLE `advices` DISABLE KEYS */;
INSERT INTO `advices` VALUES (1,'Avoid Dust',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(2,'Wear Sunglasses',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(3,'Control Blood Sugar',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(4,'Maintain Eye Hygiene',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(5,'Avoid Eye Rubbing',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(6,'Use Medicines Regularly',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(7,'Emergency Visit If Vision Drops',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(8,'Avoid Reading in Dim Light',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(9,'Take Frequent Breaks from Screen',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(10,'Use Prescribed Glasses Regularly',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(11,'Avoid Heavy Lifting',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(12,'Keep Head Elevated During Sleep',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(13,'Avoid Swimming',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(14,'Do Not Drive After Eye Examination',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(15,'Report Floaters or Flashes Immediately',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL);
/*!40000 ALTER TABLE `advices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `appointment_no` varchar(255) NOT NULL,
  `patient_id` bigint(20) unsigned NOT NULL,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `income_head_id` bigint(20) unsigned NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `total_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `doctor_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hospital_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'Booked',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointments_appointment_no_unique` (`appointment_no`),
  KEY `appointments_patient_id_foreign` (`patient_id`),
  KEY `appointments_doctor_id_foreign` (`doctor_id`),
  KEY `appointments_income_head_id_foreign` (`income_head_id`),
  KEY `appointments_created_by_foreign` (`created_by`),
  KEY `appointments_updated_by_foreign` (`updated_by`),
  CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_income_head_id_foreign` FOREIGN KEY (`income_head_id`) REFERENCES `income_heads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES (1,'APT-20260529-21D7',6,1,2,'2026-05-30','13:30:00',500.00,350.00,150.00,'Confirmed',NULL,1,1,'2026-05-29 10:03:17','2026-05-29 10:16:30',NULL);
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnoses`
--

DROP TABLE IF EXISTS `diagnoses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `diagnoses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `diagnosis_code` varchar(50) NOT NULL,
  `diagnosis_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `diagnoses_diagnosis_code_unique` (`diagnosis_code`),
  KEY `diagnoses_created_by_foreign` (`created_by`),
  KEY `diagnoses_updated_by_foreign` (`updated_by`),
  CONSTRAINT `diagnoses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `diagnoses_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnoses`
--

LOCK TABLES `diagnoses` WRITE;
/*!40000 ALTER TABLE `diagnoses` DISABLE KEYS */;
INSERT INTO `diagnoses` VALUES (1,'CAT','Cataract',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'POAG','POAG',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'PACG','PACG',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'DRY','Dry Eye Syndrome',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'ALLCONJ','Allergic Conjunctivitis',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'VIRCONJ','Viral Conjunctivitis',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(7,'BACCONJ','Bacterial Conjunctivitis',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(8,'DR','Diabetic Retinopathy',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(9,'HR','Hypertensive Retinopathy',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(10,'ARMD','ARMD',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(11,'KER','Keratitis',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(12,'CORULC','Corneal Ulcer',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(13,'UVE','Uveitis',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(14,'RD','Retinal Detachment',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(15,'MYP','Myopia',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(16,'HYP','Hypermetropia',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(17,'AST','Astigmatism',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(18,'PRE','Presbyopia',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(19,'PTG','Pterygium',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(20,'CHL','Chalazion',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(21,'SQT','Squint',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `diagnoses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_calendars`
--

DROP TABLE IF EXISTS `doctor_calendars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctor_calendars` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `appointment_date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_calendars_doctor_id_foreign` (`doctor_id`),
  KEY `doctor_calendars_created_by_foreign` (`created_by`),
  KEY `doctor_calendars_updated_by_foreign` (`updated_by`),
  CONSTRAINT `doctor_calendars_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `doctor_calendars_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `doctor_calendars_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_calendars`
--

LOCK TABLES `doctor_calendars` WRITE;
/*!40000 ALTER TABLE `doctor_calendars` DISABLE KEYS */;
/*!40000 ALTER TABLE `doctor_calendars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_schedules`
--

DROP TABLE IF EXISTS `doctor_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctor_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `day_of_week` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `max_patient` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_schedules_doctor_id_foreign` (`doctor_id`),
  KEY `doctor_schedules_created_by_foreign` (`created_by`),
  KEY `doctor_schedules_updated_by_foreign` (`updated_by`),
  CONSTRAINT `doctor_schedules_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `doctor_schedules_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `doctor_schedules_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_schedules`
--

LOCK TABLES `doctor_schedules` WRITE;
/*!40000 ALTER TABLE `doctor_schedules` DISABLE KEYS */;
INSERT INTO `doctor_schedules` VALUES (1,1,'Sunday','10:00:00','14:00:00',20,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,1,'Monday','10:00:00','14:00:00',20,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,1,'Wednesday','16:00:00','20:00:00',15,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,2,'Sunday','09:00:00','13:00:00',15,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,2,'Tuesday','09:00:00','13:00:00',15,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,2,'Thursday','14:00:00','18:00:00',12,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(7,3,'Monday','10:00:00','16:00:00',25,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(8,3,'Wednesday','10:00:00','16:00:00',25,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(9,3,'Friday','09:00:00','13:00:00',20,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `doctor_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doctor_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `degree` varchar(255) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctors_doctor_code_unique` (`doctor_code`),
  KEY `doctors_created_by_foreign` (`created_by`),
  KEY `doctors_updated_by_foreign` (`updated_by`),
  CONSTRAINT `doctors_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `doctors_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
INSERT INTO `doctors` VALUES (1,'DOC-001','Dr. Sarah Johnson','MBBS, MD (Cardiology)','Cardiology','01711111111','sarah.johnson@example.com',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'DOC-002','Dr. Michael Chen','MBBS, MS (Orthopedics)','Orthopedics','01722222222','michael.chen@example.com',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'DOC-003','Dr. Ayesha Rahman','MBBS, FCPS (Pediatrics)','Pediatrics','01733333333','ayesha.rahman@example.com',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expense_heads`
--

DROP TABLE IF EXISTS `expense_heads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expense_heads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expense_heads_created_by_foreign` (`created_by`),
  KEY `expense_heads_updated_by_foreign` (`updated_by`),
  CONSTRAINT `expense_heads_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expense_heads_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expense_heads`
--

LOCK TABLES `expense_heads` WRITE;
/*!40000 ALTER TABLE `expense_heads` DISABLE KEYS */;
INSERT INTO `expense_heads` VALUES (1,'Office Rent',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'Electricity Bill',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'Internet Bill',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'Salary',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'Stationery',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'Miscellaneous Expense',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `expense_heads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `expense_no` varchar(255) NOT NULL,
  `expense_date` date NOT NULL,
  `expense_head_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_expense_no_unique` (`expense_no`),
  KEY `expenses_expense_head_id_foreign` (`expense_head_id`),
  KEY `expenses_created_by_foreign` (`created_by`),
  CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_expense_head_id_foreign` FOREIGN KEY (`expense_head_id`) REFERENCES `expense_heads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `follow_ups`
--

DROP TABLE IF EXISTS `follow_ups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `follow_ups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `followup_name` varchar(255) NOT NULL,
  `days` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `follow_ups_created_by_foreign` (`created_by`),
  KEY `follow_ups_updated_by_foreign` (`updated_by`),
  CONSTRAINT `follow_ups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `follow_ups_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `follow_ups`
--

LOCK TABLES `follow_ups` WRITE;
/*!40000 ALTER TABLE `follow_ups` DISABLE KEYS */;
INSERT INTO `follow_ups` VALUES (1,'3 Days',3,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(2,'7 Days',7,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(3,'15 Days',15,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(4,'1 Month',30,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(5,'2 Months',60,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(6,'3 Months',90,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(7,'6 Months',180,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(8,'1 Year',365,1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL);
/*!40000 ALTER TABLE `follow_ups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `income_head_details`
--

DROP TABLE IF EXISTS `income_head_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `income_head_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `income_head_id` bigint(20) unsigned NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `doctor_share` decimal(10,2) NOT NULL,
  `hospital_share` decimal(10,2) NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `income_head_details_income_head_id_foreign` (`income_head_id`),
  KEY `income_head_details_created_by_foreign` (`created_by`),
  KEY `income_head_details_updated_by_foreign` (`updated_by`),
  CONSTRAINT `income_head_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `income_head_details_income_head_id_foreign` FOREIGN KEY (`income_head_id`) REFERENCES `income_heads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `income_head_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `income_head_details`
--

LOCK TABLES `income_head_details` WRITE;
/*!40000 ALTER TABLE `income_head_details` DISABLE KEYS */;
INSERT INTO `income_head_details` VALUES (1,1,1000.00,700.00,300.00,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,2,500.00,350.00,150.00,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,3,800.00,600.00,200.00,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `income_head_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `income_heads`
--

DROP TABLE IF EXISTS `income_heads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `income_heads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `income_heads_created_by_foreign` (`created_by`),
  KEY `income_heads_updated_by_foreign` (`updated_by`),
  CONSTRAINT `income_heads_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `income_heads_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `income_heads`
--

LOCK TABLES `income_heads` WRITE;
/*!40000 ALTER TABLE `income_heads` DISABLE KEYS */;
INSERT INTO `income_heads` VALUES (1,'Consultancy',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'Follow Up',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'Online Consultancy',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `income_heads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `investigations`
--

DROP TABLE IF EXISTS `investigations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `investigations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `investigation_code` varchar(50) NOT NULL,
  `investigation_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `investigations_investigation_code_unique` (`investigation_code`),
  KEY `investigations_created_by_foreign` (`created_by`),
  KEY `investigations_updated_by_foreign` (`updated_by`),
  CONSTRAINT `investigations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `investigations_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `investigations`
--

LOCK TABLES `investigations` WRITE;
/*!40000 ALTER TABLE `investigations` DISABLE KEYS */;
INSERT INTO `investigations` VALUES (1,'OCT-M','OCT Macula','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'OCT-R','OCT RNFL','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'VF','Visual Field','Functional',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'FFA','FFA','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'FP','Fundus Photography','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'BSCAN','B Scan','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(7,'ASCAN','A Scan','Biometry',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(8,'BIO','Biometry','Biometry',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(9,'PACH','Pachymetry','Biometry',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(10,'KER','Keratometry','Biometry',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(11,'CTOP','Corneal Topography','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(12,'SMIC','Specular Microscopy','Imaging',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(13,'SCHIR','Schirmer Test','Dry Eye',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(14,'TBUT','Tear Breakup Time','Dry Eye',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(15,'CVT','Color Vision Test','Functional',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(16,'HBA1C','HbA1c','Lab',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(17,'CBC','CBC','Lab',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `investigations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journals`
--

DROP TABLE IF EXISTS `journals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `journals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voucher_no` varchar(255) NOT NULL,
  `voucher_date` date NOT NULL,
  `transaction_type` varchar(255) NOT NULL,
  `account_head` varchar(255) NOT NULL,
  `debit_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `journals_created_by_foreign` (`created_by`),
  CONSTRAINT `journals_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journals`
--

LOCK TABLES `journals` WRITE;
/*!40000 ALTER TABLE `journals` DISABLE KEYS */;
INSERT INTO `journals` VALUES (1,'VCH-20260529-6358','2026-05-30','Appointment Income','Cash',500.00,0.00,'Appointment',1,'Appointment fee received',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30'),(2,'VCH-20260529-6358','2026-05-30','Appointment Income','Service Income',0.00,500.00,'Appointment',1,'Appointment income credited',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30'),(3,'VCH-20260529-6358','2026-05-30','Doctor Share','Service Income',350.00,0.00,'Appointment',1,'Doctor share allocation',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30'),(4,'VCH-20260529-6358','2026-05-30','Doctor Share','Doctor Payable',0.00,350.00,'Appointment',1,'Doctor share payable',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30'),(5,'VCH-20260529-6358','2026-05-30','Hospital Share','Service Income',150.00,0.00,'Appointment',1,'Hospital share allocation',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30'),(6,'VCH-20260529-6358','2026-05-30','Hospital Share','Hospital Income',0.00,150.00,'Appointment',1,'Hospital share income',NULL,'2026-05-29 10:16:30','2026-05-29 10:16:30');
/*!40000 ALTER TABLE `journals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicines`
--

DROP TABLE IF EXISTS `medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `medicines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `generic_name` varchar(255) NOT NULL,
  `brand_name` varchar(255) NOT NULL,
  `strength` varchar(100) DEFAULT NULL,
  `dosage_form` varchar(50) DEFAULT NULL,
  `manufacturer` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medicines_created_by_foreign` (`created_by`),
  KEY `medicines_updated_by_foreign` (`updated_by`),
  KEY `medicines_generic_name_brand_name_manufacturer_index` (`generic_name`,`brand_name`,`manufacturer`),
  CONSTRAINT `medicines_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `medicines_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicines`
--

LOCK TABLES `medicines` WRITE;
/*!40000 ALTER TABLE `medicines` DISABLE KEYS */;
INSERT INTO `medicines` VALUES (1,'Timolol Maleate','Timoptol','0.5%','Eye Drop','Square',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'Latanoprost','Xalatan','0.005%','Eye Drop','Pfizer',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'Brinzolamide','Azopt','1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'Olopatadine','Patanol','0.1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'Moxifloxacin','Vigamox','0.5%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'Ciprofloxacin','Ciloxan','0.3%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(7,'Prednisolone Acetate','Pred Forte','1%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(8,'Dexamethasone','Maxidex','0.1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(9,'Tobramycin','Tobrex','0.3%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(10,'Fluorometholone','FML','0.1%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(11,'Cyclopentolate','Cyclogyl','1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(12,'Tropicamide','Tropicacyl','1%','Eye Drop','Popular',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(13,'Pilocarpine','Pilocar','2%','Eye Drop','Novartis',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(14,'Carboxymethylcellulose','Refresh Tears','0.5%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(15,'Sodium Hyaluronate','Tears Naturale','0.1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(16,'Acyclovir','Zovirax','3%','Eye Ointment','GSK',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(17,'Chloramphenicol','Chloroptic','0.5%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(18,'Gentamicin','Garamycin','0.3%','Eye Drop','Schering',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(19,'Ketorolac Tromethamine','Acular','0.5%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(20,'Bimatoprost','Lumigan','0.03%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(21,'Dorzolamide','Trusopt','2%','Eye Drop','Merck',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(22,'Brimonidine','Alphagan','0.2%','Eye Drop','Allergan',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(23,'Loteprednol','Lotemax','0.5%','Eye Drop','Bausch & Lomb',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(24,'Nepafenac','Nevanac','0.1%','Eye Drop','Alcon',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL),(25,'Bevacizumab','Avastin','25mg/ml','Injection','Roche',1,NULL,NULL,'2026-05-29 10:02:44','2026-05-29 10:02:44',NULL);
/*!40000 ALTER TABLE `medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000001_create_doctors_table',1),(5,'2024_01_01_000002_create_doctor_schedules_table',1),(6,'2024_01_01_000003_create_doctor_calendars_table',1),(7,'2024_01_01_000004_create_patients_table',1),(8,'2024_01_01_000005_create_income_heads_table',1),(9,'2024_01_01_000006_create_income_head_details_table',1),(10,'2024_01_01_000007_create_expense_heads_table',1),(11,'2024_01_01_000008_create_appointments_table',1),(12,'2024_01_01_000009_create_expenses_table',1),(13,'2024_01_01_000010_create_journals_table',1),(14,'2025_01_01_000001_create_diagnoses_table',1),(15,'2025_01_01_000002_create_investigations_table',1),(16,'2025_01_01_000003_create_procedures_table',1),(17,'2025_01_01_000004_create_medicines_table',1),(18,'2025_01_01_000005_create_advices_table',1),(19,'2025_01_01_000006_create_follow_ups_table',1),(20,'2025_01_01_000007_create_prescriptions_table',1),(21,'2025_01_01_000008_create_prescription_diagnoses_table',1),(22,'2025_01_01_000009_create_prescription_investigations_table',1),(23,'2025_01_01_000010_create_prescription_procedures_table',1),(24,'2025_01_01_000011_create_prescription_advices_table',1),(25,'2025_01_01_000012_create_prescription_medicines_table',1),(26,'2025_01_01_000013_create_prescription_templates_table',1),(27,'2025_01_01_000014_create_template_diagnoses_table',1),(28,'2025_01_01_000015_create_template_investigations_table',1),(29,'2025_01_01_000016_create_template_procedures_table',1),(30,'2025_01_01_000017_create_template_advices_table',1),(31,'2025_01_01_000018_create_template_medicines_table',1),(32,'2025_01_01_000019_create_template_follow_ups_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `patients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `patient_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `blood_group` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patients_patient_code_unique` (`patient_code`),
  KEY `patients_created_by_foreign` (`created_by`),
  KEY `patients_updated_by_foreign` (`updated_by`),
  CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `patients_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patients`
--

LOCK TABLES `patients` WRITE;
/*!40000 ALTER TABLE `patients` DISABLE KEYS */;
INSERT INTO `patients` VALUES (1,'PAT-001','John Smith','01744444444',35,'Male','1989-05-15','123 Main Street, Dhaka','A+','Engineer','',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'PAT-002','Emily Davis','01755555555',28,'Female','1996-08-22','456 Park Avenue, Dhaka','B+','Teacher','',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'PAT-003','Mohammad Ali','01766666666',45,'Male','1979-02-10','789 Lake Road, Chittagong','O+','Businessman','',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'PAT-004','Fatima Begum','01777777777',32,'Female','1992-11-03','321 Green Road, Dhaka','AB+','Homemaker','',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'PAT-005','David Wilson','01788888888',50,'Male','1974-07-18','654 River View, Sylhet','A-','Doctor','',1,1,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'PAT-6A19B8B991E1B','Rakibul','01883277088',46,'Male',NULL,NULL,NULL,NULL,NULL,1,1,1,'2026-05-29 10:03:05','2026-05-29 10:03:05',NULL);
/*!40000 ALTER TABLE `patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_advices`
--

DROP TABLE IF EXISTS `prescription_advices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_advices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint(20) unsigned NOT NULL,
  `advice_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pa_unique` (`prescription_id`,`advice_id`),
  KEY `prescription_advices_advice_id_foreign` (`advice_id`),
  CONSTRAINT `prescription_advices_advice_id_foreign` FOREIGN KEY (`advice_id`) REFERENCES `advices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_advices_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_advices`
--

LOCK TABLES `prescription_advices` WRITE;
/*!40000 ALTER TABLE `prescription_advices` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescription_advices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_diagnoses`
--

DROP TABLE IF EXISTS `prescription_diagnoses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_diagnoses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint(20) unsigned NOT NULL,
  `diagnosis_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pd_unique` (`prescription_id`,`diagnosis_id`),
  KEY `prescription_diagnoses_diagnosis_id_foreign` (`diagnosis_id`),
  CONSTRAINT `prescription_diagnoses_diagnosis_id_foreign` FOREIGN KEY (`diagnosis_id`) REFERENCES `diagnoses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_diagnoses_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_diagnoses`
--

LOCK TABLES `prescription_diagnoses` WRITE;
/*!40000 ALTER TABLE `prescription_diagnoses` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescription_diagnoses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_investigations`
--

DROP TABLE IF EXISTS `prescription_investigations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_investigations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint(20) unsigned NOT NULL,
  `investigation_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pi_unique` (`prescription_id`,`investigation_id`),
  KEY `prescription_investigations_investigation_id_foreign` (`investigation_id`),
  CONSTRAINT `prescription_investigations_investigation_id_foreign` FOREIGN KEY (`investigation_id`) REFERENCES `investigations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_investigations_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_investigations`
--

LOCK TABLES `prescription_investigations` WRITE;
/*!40000 ALTER TABLE `prescription_investigations` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescription_investigations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_medicines`
--

DROP TABLE IF EXISTS `prescription_medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_medicines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint(20) unsigned NOT NULL,
  `medicine_id` bigint(20) unsigned NOT NULL,
  `eye` enum('OD','OS','OU') DEFAULT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prescription_medicines_prescription_id_foreign` (`prescription_id`),
  KEY `prescription_medicines_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `prescription_medicines_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_medicines_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_medicines`
--

LOCK TABLES `prescription_medicines` WRITE;
/*!40000 ALTER TABLE `prescription_medicines` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescription_medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_procedures`
--

DROP TABLE IF EXISTS `prescription_procedures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_procedures` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint(20) unsigned NOT NULL,
  `procedure_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pp_unique` (`prescription_id`,`procedure_id`),
  KEY `prescription_procedures_procedure_id_foreign` (`procedure_id`),
  CONSTRAINT `prescription_procedures_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_procedures_procedure_id_foreign` FOREIGN KEY (`procedure_id`) REFERENCES `procedures` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_procedures`
--

LOCK TABLES `prescription_procedures` WRITE;
/*!40000 ALTER TABLE `prescription_procedures` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescription_procedures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_templates`
--

DROP TABLE IF EXISTS `prescription_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `template_name` varchar(255) NOT NULL,
  `template_category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_favorite` tinyint(1) NOT NULL DEFAULT 0,
  `is_global` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prescription_templates_created_by_foreign` (`created_by`),
  KEY `prescription_templates_updated_by_foreign` (`updated_by`),
  KEY `prescription_templates_doctor_id_template_category_index` (`doctor_id`,`template_category`),
  CONSTRAINT `prescription_templates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prescription_templates_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_templates_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_templates`
--

LOCK TABLES `prescription_templates` WRITE;
/*!40000 ALTER TABLE `prescription_templates` DISABLE KEYS */;
INSERT INTO `prescription_templates` VALUES (1,1,'testing','Cat','just test',0,0,1,1,1,'2026-05-29 12:43:44','2026-05-29 12:43:44',NULL);
/*!40000 ALTER TABLE `prescription_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescriptions`
--

DROP TABLE IF EXISTS `prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prescription_no` varchar(50) NOT NULL,
  `prescription_date` date NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `clinical_note` text DEFAULT NULL,
  `followup_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `va_od_unaided` varchar(50) DEFAULT NULL,
  `va_od_corrected` varchar(50) DEFAULT NULL,
  `va_os_unaided` varchar(50) DEFAULT NULL,
  `va_os_corrected` varchar(50) DEFAULT NULL,
  `refraction_od_sph` varchar(50) DEFAULT NULL,
  `refraction_od_cyl` varchar(50) DEFAULT NULL,
  `refraction_od_axis` varchar(50) DEFAULT NULL,
  `refraction_od_add` varchar(50) DEFAULT NULL,
  `refraction_os_sph` varchar(50) DEFAULT NULL,
  `refraction_os_cyl` varchar(50) DEFAULT NULL,
  `refraction_os_axis` varchar(50) DEFAULT NULL,
  `refraction_os_add` varchar(50) DEFAULT NULL,
  `iop_od` varchar(50) DEFAULT NULL,
  `iop_os` varchar(50) DEFAULT NULL,
  `slit_lamp_findings` text DEFAULT NULL,
  `fundus_findings` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `prescriptions_prescription_no_unique` (`prescription_no`),
  KEY `prescriptions_created_by_foreign` (`created_by`),
  KEY `prescriptions_updated_by_foreign` (`updated_by`),
  KEY `prescriptions_prescription_date_index` (`prescription_date`),
  KEY `prescriptions_doctor_id_index` (`doctor_id`),
  KEY `prescriptions_patient_name_index` (`patient_name`),
  KEY `prescriptions_mobile_index` (`mobile`),
  CONSTRAINT `prescriptions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prescriptions_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescriptions_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescriptions`
--

LOCK TABLES `prescriptions` WRITE;
/*!40000 ALTER TABLE `prescriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `procedures`
--

DROP TABLE IF EXISTS `procedures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `procedures` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `procedure_code` varchar(50) NOT NULL,
  `procedure_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `procedures_procedure_code_unique` (`procedure_code`),
  KEY `procedures_created_by_foreign` (`created_by`),
  KEY `procedures_updated_by_foreign` (`updated_by`),
  CONSTRAINT `procedures_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procedures_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `procedures`
--

LOCK TABLES `procedures` WRITE;
/*!40000 ALTER TABLE `procedures` DISABLE KEYS */;
INSERT INTO `procedures` VALUES (1,'PHACO','Phaco Surgery',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(2,'SICS','SICS',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(3,'YAG','YAG Laser Capsulotomy',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(4,'IVI','Intravitreal Injection',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(5,'PTG-SURG','Pterygium Surgery',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(6,'CHL-SURG','Chalazion Surgery',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(7,'CFBR','Corneal Foreign Body Removal',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(8,'RET-LASER','Retinal Laser',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(9,'TRAB','Trabeculectomy',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL),(10,'VIT','Vitrectomy',NULL,1,NULL,NULL,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `procedures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('MY9mYDhvFSPODQYugreKZ20fl3AzCIRV4wf6EjTj',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','YToyOntzOjY6Il90b2tlbiI7czo0MDoiV2tYd2RtUmdYZjJ1bnpGR1ZWNlFFQUxyTkhMRENCZUR1OG5uREtxTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1780070558);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_advices`
--

DROP TABLE IF EXISTS `template_advices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_advices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `advice_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ta_unique` (`template_id`,`advice_id`),
  KEY `template_advices_advice_id_foreign` (`advice_id`),
  CONSTRAINT `template_advices_advice_id_foreign` FOREIGN KEY (`advice_id`) REFERENCES `advices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_advices_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_advices`
--

LOCK TABLES `template_advices` WRITE;
/*!40000 ALTER TABLE `template_advices` DISABLE KEYS */;
INSERT INTO `template_advices` VALUES (1,1,6,NULL,NULL);
/*!40000 ALTER TABLE `template_advices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_diagnoses`
--

DROP TABLE IF EXISTS `template_diagnoses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_diagnoses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `diagnosis_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `td_unique` (`template_id`,`diagnosis_id`),
  KEY `template_diagnoses_diagnosis_id_foreign` (`diagnosis_id`),
  CONSTRAINT `template_diagnoses_diagnosis_id_foreign` FOREIGN KEY (`diagnosis_id`) REFERENCES `diagnoses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_diagnoses_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_diagnoses`
--

LOCK TABLES `template_diagnoses` WRITE;
/*!40000 ALTER TABLE `template_diagnoses` DISABLE KEYS */;
INSERT INTO `template_diagnoses` VALUES (1,1,4,NULL,NULL),(2,1,6,NULL,NULL);
/*!40000 ALTER TABLE `template_diagnoses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_follow_ups`
--

DROP TABLE IF EXISTS `template_follow_ups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_follow_ups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `follow_up_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tfu_unique` (`template_id`,`follow_up_id`),
  KEY `template_follow_ups_follow_up_id_foreign` (`follow_up_id`),
  CONSTRAINT `template_follow_ups_follow_up_id_foreign` FOREIGN KEY (`follow_up_id`) REFERENCES `follow_ups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_follow_ups_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_follow_ups`
--

LOCK TABLES `template_follow_ups` WRITE;
/*!40000 ALTER TABLE `template_follow_ups` DISABLE KEYS */;
INSERT INTO `template_follow_ups` VALUES (1,1,6,NULL,NULL);
/*!40000 ALTER TABLE `template_follow_ups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_investigations`
--

DROP TABLE IF EXISTS `template_investigations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_investigations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `investigation_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ti_unique` (`template_id`,`investigation_id`),
  KEY `template_investigations_investigation_id_foreign` (`investigation_id`),
  CONSTRAINT `template_investigations_investigation_id_foreign` FOREIGN KEY (`investigation_id`) REFERENCES `investigations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_investigations_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_investigations`
--

LOCK TABLES `template_investigations` WRITE;
/*!40000 ALTER TABLE `template_investigations` DISABLE KEYS */;
INSERT INTO `template_investigations` VALUES (1,1,4,NULL,NULL),(2,1,6,NULL,NULL);
/*!40000 ALTER TABLE `template_investigations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_medicines`
--

DROP TABLE IF EXISTS `template_medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_medicines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `medicine_id` bigint(20) unsigned NOT NULL,
  `eye` enum('OD','OS','OU') DEFAULT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `template_medicines_template_id_foreign` (`template_id`),
  KEY `template_medicines_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `template_medicines_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_medicines_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_medicines`
--

LOCK TABLES `template_medicines` WRITE;
/*!40000 ALTER TABLE `template_medicines` DISABLE KEYS */;
INSERT INTO `template_medicines` VALUES (1,1,15,'OD','1 drop','3 times','7','before','2026-05-29 12:43:44','2026-05-29 12:43:44');
/*!40000 ALTER TABLE `template_medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_procedures`
--

DROP TABLE IF EXISTS `template_procedures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `template_procedures` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_id` bigint(20) unsigned NOT NULL,
  `procedure_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tp_unique` (`template_id`,`procedure_id`),
  KEY `template_procedures_procedure_id_foreign` (`procedure_id`),
  CONSTRAINT `template_procedures_procedure_id_foreign` FOREIGN KEY (`procedure_id`) REFERENCES `procedures` (`id`) ON DELETE CASCADE,
  CONSTRAINT `template_procedures_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `prescription_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_procedures`
--

LOCK TABLES `template_procedures` WRITE;
/*!40000 ALTER TABLE `template_procedures` DISABLE KEYS */;
INSERT INTO `template_procedures` VALUES (1,1,6,NULL,NULL);
/*!40000 ALTER TABLE `template_procedures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'doctor',
  `phone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@example.com',NULL,'$2y$12$EqPUCRSZaWrBRJMMlow5z.pukvaqRHIdZRHXd3RAA2XZb.3/w2c6.',NULL,'admin',NULL,NULL,1,'2026-05-29 10:02:41','2026-05-29 10:02:41',NULL),(2,'Dr. User','doctor@example.com',NULL,'$2y$12$ahDJ3VAB2IfJ75cEhaQqHuMzJ16zjgOnYMlbHzurv49I4qVHEkEui',NULL,'doctor',NULL,NULL,1,'2026-05-29 10:02:42','2026-05-29 10:02:42',NULL),(3,'Reception','reception@example.com',NULL,'$2y$12$T17Qb44Id7Z5isxeVFLbHuLqxeXPTe7TB0w9eAMR6RpEjy9gQXhf6',NULL,'receptionist',NULL,NULL,1,'2026-05-29 10:02:42','2026-05-29 10:02:42',NULL),(4,'Accountant','accountant@example.com',NULL,'$2y$12$chLt2vfXPMhdIHqifGoUeONn1dkEPjuFxVoDP6wn6Du6AuYkNiscC',NULL,'accountant',NULL,NULL,1,'2026-05-29 10:02:43','2026-05-29 10:02:43',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'prescription'
--

--
-- Dumping routines for database 'prescription'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-31 23:12:57
