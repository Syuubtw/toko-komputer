-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: toko_komputer
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Current Database: `toko_komputer`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `toko_komputer` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `toko_komputer`;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Power Supply','2026-11-28 22:54:59','2026-11-28 22:54:59'),(2,'Processor','2026-11-28 22:54:59','2026-11-28 22:54:59'),(3,'VGA','2026-11-28 22:54:59','2026-11-28 22:54:59'),(4,'Case','2026-11-28 22:54:59','2026-11-28 22:54:59'),(6,'Motherboard','2026-11-28 22:54:59','2026-11-28 22:54:59'),(7,'Memory','2026-11-28 23:10:23','2026-11-28 23:10:23');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2026_01_10_133440_create_categories_table',1),(6,'2026_01_10_133443_create_products_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,'Intel Core i3 12100F',1650000,20,'Prosesor Intel generasi ke-12 dengan 4 core dan 8 thread.\nCocok untuk gaming ringan dan pekerjaan multitasking.\nBase clock 3.3GHz, turbo boost hingga 4.3GHz.\nTDP rendah, sangat hemat daya.','products/i3.jpg','2026-11-28 22:54:59','2026-11-28 22:54:59'),(2,2,'Intel Core i5 12400F',2350000,18,'Pilihan terbaik kelas menengah.\n6 core, 12 thread. Performa stabil gaming & editing.\nWajib pakai VGA karena tanpa iGPU.','products/i5.jpg','2026-11-28 22:54:59','2026-11-28 22:54:59'),(3,2,'Intel Core i7 12700KF',4900000,10,'12 core hybrid (8P+4E) ideal untuk streaming dan rendering.\nTurbo hingga 5.0GHz. Sangat kuat untuk produksi konten.','products/i7.jpg','2026-11-28 22:54:59','2026-11-28 22:54:59'),(4,2,'AMD Ryzen 5 5600',2000000,24,'Ryzen value terbaik.\n6 core 12 thread Zen 3, cocok gaming 1080p high.','products/r5.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(5,2,'AMD Ryzen 7 5800X',3500000,14,'8 core 16 thread, juara editing dan gaming super smooth 1440p.','products/r7.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(6,2,'AMD Ryzen 9 5900X',5100000,9,'12 core 24 thread, pilihan profesional video editor, animator, developer.','products/r9.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(7,2,'Intel Core i9 13900KF',8900000,6,'Flagship 24 core untuk AI, rendering, dan workstation heavy load.','products/i9.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(8,2,'AMD Ryzen 7 7700X',5200000,11,'Zen 4 DDR5 ready, future-proof untuk platform AM5.','products/r7-7700.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(9,1,'Corsair VS450',550000,30,'PSU entry-level 450W, cocok PC kasual. Certified 80+ White.','products/psu1.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(10,1,'Cooler Master MWE 550 Bronze',780000,20,'80+ Bronze, cocok gaming mid-range.','products/psu2.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(11,1,'FSP HV Pro 650W',920000,18,'650W untuk PC modern. Proteksi lengkap OVP / OCP / SCP.','products/psu3.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(12,1,'Seasonic S12III 500W',900000,17,'Sangat awet, stabil, recommended untuk gaming ringan.','products/psu4.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(13,1,'Corsair RM750',1450000,9,'Modular 750W Gold, cocok RTX series.','products/psu5.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(14,1,'Asus TUF Gaming 750W',1700000,7,'Durability ala militer, tahan beban tinggi.','products/psu6.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(15,1,'MSI MPG A850G',1850000,5,'850W GOLD Fully modular, future-proof.','products/psu7.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(16,1,'EVGA SuperNOVA 1000W',2500000,4,'PSU premium 1000W untuk editing dan AI workload.','products/psu8.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(17,3,'GTX 1650 4GB',2100000,15,'VGA irit daya tanpa power tambahan. Cocok gaming esports 1080p.','products/vga1.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(18,3,'GTX 1660 Super 6GB',3200000,13,'Performa kuat untuk game AAA low-medium.','products/vga2.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(19,3,'RTX 3050 8GB',3800000,12,'Entry RTX dengan ray tracing ringan.','products/vga3.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(20,3,'RTX 3060 12GB',4700000,10,'Favorite 1080p ultra dan creator content.','products/vga4.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(21,3,'RTX 4060 8GB',5200000,9,'Generasi terbaru dengan efisiensi tinggi.','products/vga5.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(22,3,'RTX 4070 12GB',8500000,6,'1440p monster, sangat kencang dan hemat daya.','products/vga6.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(23,3,'RTX 4080 Super 16GB',15500000,3,'Workstation kelas berat dan gaming 4K.','products/vga7.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(24,3,'RTX 4090 24GB',27500000,2,'GPU terkuat di dunia, editing 8K dan AI model training.','products/vga8.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(25,4,'Cube Mini ITX',350000,20,'Case mini untuk PC compact dan hemat ruang.','products/case1.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(26,4,'Gaming RGB ATX',550000,18,'ATX full RGB dengan airflow optimal.','products/case2.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(27,4,'Mid Tower Mesh',750000,15,'Airflow besar untuk gaming suhu rendah.','products/case3.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(28,4,'Silent Workstation',920000,10,'Case kedap suara, ideal editing / kantor.','products/case4.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(29,4,'Tempered Glass Pro',1100000,8,'Desain premium dengan panel kaca tebal.','products/case5.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(30,4,'ARGB Full Tower',1350000,7,'Full tower untuk setup GPU besar.','products/case6.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(31,4,'NZXT H510 Inspired',1400000,6,'Clean aesthetics minimalis modern.','products/case7.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(32,4,'Lian Li Style Mesh',1650000,5,'Classy + airflow terbaik di kelasnya.','products/case8.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(33,6,'H610M Intel',1250000,20,'Motherboard ekonomis pendukung Intel gen 12.','products/mb1.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(34,6,'B660M DDR4',1750000,15,'Pilihan keseimbangan harga & fitur Intel.','products/mb2.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(35,6,'B760M DDR5',2300000,12,'Siap DDR5 untuk masa depan Intel.','products/mb3.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(36,6,'Z690 ATX',3800000,8,'High-end OC support, fitur premium.','products/mb4.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(37,6,'A520M AM4',1200000,18,'Murah & ideal Ryzen gen 3.','products/mb5.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(38,6,'B550M',1750000,14,'Mainstream terbaik untuk Ryzen Zen 3.','products/mb6.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(39,6,'X570 Gaming',3100000,7,'Mobo premium untuk Ryzen enthusiast.','products/mb7.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00'),(40,6,'X670E AM5',5200000,5,'Ultimate chipset AM5 untuk Ryzen 7000.','products/mb8.jpg','2026-11-28 22:55:00','2026-11-28 22:55:00');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-29 13:12:10
