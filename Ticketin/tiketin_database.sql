
SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET TIME_ZONE='+00:00';
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
DROP TABLE IF EXISTS `activity_logs`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `activity_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `activity` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `activity_logs` DISABLE KEYS;
ALTER TABLE `activity_logs` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `booking_items`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `booking_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) unsigned NOT NULL,
  `ticket_category_id` int(11) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `attendee_name` varchar(100) DEFAULT NULL,
  `attendee_email` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_items_booking_id_foreign` (`booking_id`),
  KEY `booking_items_ticket_category_id_foreign` (`ticket_category_id`),
  CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `booking_items_ticket_category_id_foreign` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `booking_items` DISABLE KEYS;
INSERT INTO `booking_items` VALUES
(3,9,1,2,250000.00,500000.00,NULL,NULL,'2026-12-03 07:51:41',NULL),
(4,10,7,2,300000.00,600000.00,'Customer Demo','customer@tiketin.local','2026-11-25 10:00:00','2026-11-25 10:00:00'),
(5,11,8,1,200000.00,200000.00,'Customer Demo','customer@tiketin.local','2026-12-03 01:10:41','2026-12-03 01:10:41'),
(7,13,5,1,75000.00,75000.00,'Customer Demo','customer@tiketin.local','2026-12-13 11:02:22','2026-12-13 11:02:22');
ALTER TABLE `booking_items` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `bookings`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `bookings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(20) NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `event_id` int(11) unsigned NOT NULL,
  `booking_date` datetime NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `admin_fee` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(15,2) NOT NULL,
  `status` enum('Pending','Paid','Expired','Cancelled','Refunded') NOT NULL DEFAULT 'Pending',
  `expired_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_event_id_foreign` (`event_id`),
  CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `bookings` DISABLE KEYS;
INSERT INTO `bookings` VALUES
(9,'TKIN20261203TEST',4,2,'2026-12-03 07:51:41',500000.00,5000.00,0.00,505000.00,'Paid','2026-12-03 08:06:41','2026-12-03 07:51:41','2026-12-03 00:52:35',NULL),
(10,'TKIN-DEMO-PAID',4,3,'2026-12-01 10:00:00',600000.00,5000.00,0.00,605000.00,'Paid','2026-11-25 10:15:00','2026-12-01 10:00:00','2026-12-01 10:05:00',NULL),
(11,'TKIN-DEMO-PENDING',4,4,'2026-12-03 01:10:41',200000.00,5000.00,0.00,205000.00,'Pending','2026-12-04 01:10:41','2026-12-03 01:10:41','2026-12-03 01:12:12',NULL),
(13,'TKIN00FE540187C7',4,3,'2026-12-13 11:02:22',75000.00,5000.00,0.00,80000.00,'Pending','2026-12-13 11:17:22','2026-12-13 11:02:22','2026-12-13 11:02:22',NULL);
ALTER TABLE `bookings` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `check_ins`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `check_ins` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `e_ticket_id` int(11) unsigned NOT NULL,
  `officer_id` int(11) unsigned NOT NULL,
  `checkin_time` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'checked_in',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `check_ins_e_ticket_id_unique` (`e_ticket_id`),
  KEY `check_ins_officer_id_foreign` (`officer_id`),
  CONSTRAINT `check_ins_e_ticket_id_foreign` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `check_ins_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `check_ins` DISABLE KEYS;
INSERT INTO `check_ins` VALUES
(1,1,3,'2026-12-03 00:55:32','checked_in','2026-12-03 00:55:32','2026-12-03 00:55:32'),
(2,2,3,'2026-12-03 00:55:58','checked_in','2026-12-03 00:55:58','2026-12-03 00:55:58'),
(3,4,3,'2026-12-02 10:15:00','checked_in','2026-12-02 10:15:00','2026-12-02 10:15:00'),
(9,3,3,'2026-12-13 11:04:25','checked_in','2026-12-13 11:04:25',NULL);
ALTER TABLE `check_ins` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `e_tickets`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `e_tickets` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_item_id` int(11) unsigned NOT NULL,
  `ticket_code` varchar(50) NOT NULL,
  `attendee_name` varchar(100) NOT NULL,
  `attendee_email` varchar(150) NOT NULL,
  `status` enum('Valid','Used','Cancelled') NOT NULL DEFAULT 'Valid',
  `issued_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  KEY `e_tickets_booking_item_id_foreign` (`booking_item_id`),
  CONSTRAINT `e_tickets_booking_item_id_foreign` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `e_tickets` DISABLE KEYS;
INSERT INTO `e_tickets` VALUES
(1,3,'TKT20261203A','Customer Demo','customer@tiketin.local','Used','2026-12-03 07:53:13','2026-12-03 00:55:32','2026-12-03 07:53:13',NULL),
(2,3,'TKT20261203B','Customer Demo','customer@tiketin.local','Used','2026-12-03 07:53:13','2026-12-03 00:55:58','2026-12-03 07:53:13',NULL),
(3,4,'TKT-DEMO-SEM-001','Customer Demo','customer@tiketin.local','Used','2026-11-25 10:05:00','2026-12-13 11:04:25','2026-11-25 10:05:00',NULL),
(4,4,'TKT-DEMO-SEM-002','Customer Demo','customer@tiketin.local','Used','2026-11-25 10:05:00','2026-11-25 10:05:00','2026-11-25 10:05:00',NULL);
ALTER TABLE `e_tickets` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `event_categories`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `event_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `event_categories` DISABLE KEYS;
INSERT INTO `event_categories` VALUES
(1,'Seminar','Kegiatan seminar dan workshop','2026-12-03 07:48:29','2026-12-03 07:48:29',NULL),
(2,'Konser','Konser dan pertunjukan musik','2026-12-03 07:48:29','2026-12-03 07:48:29',NULL),
(3,'Pendidikan','Kegiatan pendidikan dan pelatihan','2026-12-03 07:48:29','2026-12-03 07:48:29',NULL),
(4,'Festival','Festival dan pameran','2026-12-03 07:48:29','2026-12-03 07:48:29',NULL),
(5,'Komunitas','Kegiatan komunitas','2026-12-03 07:48:29','2026-12-03 07:48:29',NULL),
(6,'Workshop','Pelatihan dan workshop praktis.','2026-12-03 01:10:20','2026-12-03 01:10:20',NULL);
ALTER TABLE `event_categories` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `event_officers`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `event_officers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(11) unsigned NOT NULL,
  `officer_id` int(11) unsigned NOT NULL,
  `assigned_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_officers_event_id_foreign` (`event_id`),
  KEY `event_officers_officer_id_foreign` (`officer_id`),
  CONSTRAINT `event_officers_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `event_officers_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `event_officers` DISABLE KEYS;
ALTER TABLE `event_officers` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `events`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `events` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` int(11) unsigned NOT NULL,
  `category_id` int(11) unsigned NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `venue` varchar(200) NOT NULL,
  `address` text DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `events_organizer_id_foreign` (`organizer_id`),
  KEY `events_category_id_foreign` (`category_id`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `events` DISABLE KEYS;
INSERT INTO `events` VALUES
(2,1,2,'Koncert Musik Klasik 2026','koncert-musik-klasik-2026','Konsert musik klasik tahunan','uploads/posters/koncert-musik-klasik-2026.jpg','2027-02-15','19:00:00',NULL,'Gedung Kesenian Jakarta','Jl. Cikini Raya, Jakarta','published','2026-12-03 00:48:37','2026-12-03 00:48:37',NULL),
(3,2,1,'Seminar Teknologi 2026','seminar-teknologi-2026','Seminar tahunan tentang tren kecerdasan artifisial, cloud computing, dan keamanan siber bersama praktisi industri.','uploads/posters/seminar-teknologi-2026.jpg','2027-01-20','09:00:00','15:00:00','Gedung Innovation Center','Jl. Teknologi No. 10, Surabaya','published','2026-12-03 01:10:20','2026-12-03 01:10:20',NULL),
(4,2,6,'Workshop UI/UX Design','workshop-ui-ux-2026','Workshop intensif merancang antarmuka produk digital: riset pengguna, wireframe, prototyping, dan usability testing.','uploads/posters/workshop-ui-ux-2026.jpg','2027-02-05','13:00:00','17:00:00','Creative Hub Bandung','Jl. Kreatif No. 8, Bandung','published','2026-12-03 01:10:20','2026-12-03 01:10:20',NULL),
(5,2,4,'Festival Musik Nusantara','festival-musik-nusantara-2026','Festival musik yang menampilkan musisi lokal dan nasional, pasar kuliner, serta pameran seni komunitas.','uploads/posters/festival-musik-nusantara-2026.jpg','2027-03-10','16:00:00','23:00:00','Lapangan Merdeka','Jl. Merdeka No. 1, Jakarta','published','2026-12-03 01:10:20','2026-12-03 01:10:20',NULL);
ALTER TABLE `events` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `migrations`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `migrations` DISABLE KEYS;
INSERT INTO `migrations` VALUES
(1,'20261203000001','Database\\Migrations\\CreateRoles','default','App',1796258611,1),
(2,'20261203000002','Database\\Migrations\\CreateUsers','default','App',1796258611,1),
(3,'20261203000003','Database\\Migrations\\CreateEventCategories','default','App',1796258611,1),
(4,'20261203000004','Database\\Migrations\\CreateEvents','default','App',1796258611,1),
(5,'20261203000005','Database\\Migrations\\CreateTicketCategories','default','App',1796258611,1),
(6,'20261203000006','Database\\Migrations\\CreateBookings','default','App',1796258611,1),
(7,'20261203000007','Database\\Migrations\\CreateBookingItems','default','App',1796258611,1),
(8,'20261203000008','Database\\Migrations\\CreatePayments','default','App',1796258611,1),
(9,'20261203000009','Database\\Migrations\\CreatePaymentLogs','default','App',1796258611,1),
(10,'20261203000010','Database\\Migrations\\CreateETickets','default','App',1796258611,1),
(11,'20261203000011','Database\\Migrations\\CreateCheckIns','default','App',1796258611,1),
(12,'20261203000012','Database\\Migrations\\CreateActivityLogs','default','App',1796258634,2),
(13,'20261203000013','Database\\Migrations\\CreateEventOfficers','default','App',1796258634,2),
(14,'20261203000014','Database\\Migrations\\AddDeletedAtToSoftDeleteTables','default','App',1796258714,3),
(15,'20261203000015','App\\Database\\Migrations\\AddUpdatedAtToTables','default','App',1796260215,4),
(16,'20261203000016','App\\Database\\Migrations\\AddAttendeeToBookingItems','default','App',1796260215,4),
(17,'20261203000017','App\\Database\\Migrations\\AddUniqueIndexToCheckIns','default','App',1796260215,4),
(18,'20261213000018','Database\\Migrations\\DropQrTokenFromETickets','default','App',1797156929,5);
ALTER TABLE `migrations` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `payment_logs`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `payment_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` int(11) unsigned DEFAULT NULL,
  `gateway_event_id` varchar(100) DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `processed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_logs_payment_id_foreign` (`payment_id`),
  CONSTRAINT `payment_logs_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `payment_logs` DISABLE KEYS;
INSERT INTO `payment_logs` VALUES
(1,NULL,'evt_12345','{\"reference\":\"PAYFCC16D125DA57D12\",\"status\":\"Paid\",\"amount\":505000,\"event_id\":\"evt_12345\",\"signature\":\"test_sig\"}',1,'2026-12-03 00:52:35','2026-12-03 00:52:35','2026-12-03 00:52:35'),
(2,NULL,'evt_12346','{\"reference\":\"PAYFCC16D125DA57D12\",\"status\":\"Paid\",\"amount\":505000,\"event_id\":\"evt_12346\",\"signature\":\"test_sig\"}',1,'2026-12-03 00:53:01','2026-12-03 00:53:01','2026-12-03 00:53:01');
ALTER TABLE `payment_logs` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `payments`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) unsigned NOT NULL,
  `payment_reference` varchar(100) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_status` enum('Pending','Paid','Failed','Expired','Refunded') NOT NULL DEFAULT 'Pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_reference` (`payment_reference`),
  KEY `payments_booking_id_foreign` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `payments` DISABLE KEYS;
INSERT INTO `payments` VALUES
(1,9,'PAY20261203TEST','manual',505000.00,'Expired',NULL,'2026-12-03 07:51:41',NULL,NULL),
(2,9,'PAYFCC16D125DA57D12','manual',505000.00,'Paid','2026-12-03 00:52:35','2026-12-03 00:52:07','2026-12-03 00:52:35',NULL),
(3,10,'PAY-DEMO-PAID','va',605000.00,'Paid','2026-12-01 10:05:00','2026-12-01 10:00:00','2026-11-25 10:05:00',NULL),
(4,11,'PAY-DEMO-PENDING','manual',205000.00,'Pending',NULL,'2026-12-03 01:10:41','2026-12-03 01:12:12',NULL),
(6,13,'PAY2F60869B24E8','manual',80000.00,'Pending',NULL,'2026-12-13 11:02:22','2026-12-13 11:02:22',NULL),
(7,13,'PAY3FFC0502334421CE','va',80000.00,'Pending',NULL,'2026-12-13 11:02:24','2026-12-13 11:02:24',NULL);
ALTER TABLE `payments` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `roles`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `roles` DISABLE KEYS;
INSERT INTO `roles` VALUES
(1,'Super Admin','Akses penuh sistem','2026-12-03 00:43:31',NULL),
(2,'Event Organizer','Mengelola acara yang menjadi tanggung jawabnya','2026-12-03 00:43:31',NULL),
(3,'Ticket Officer','Memindai QR Code dan memvalidasi tiket','2026-12-03 00:43:31',NULL),
(4,'Customer','Pemesan tiket','2026-12-03 00:43:31',NULL);
ALTER TABLE `roles` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `ticket_categories`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `ticket_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(11) unsigned NOT NULL,
  `ticket_name` varchar(100) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quota` int(11) NOT NULL,
  `reserved_qty` int(11) NOT NULL DEFAULT 0,
  `sold_qty` int(11) NOT NULL DEFAULT 0,
  `max_per_order` int(11) NOT NULL DEFAULT 10,
  `sale_start` datetime DEFAULT NULL,
  `sale_end` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_categories_event_id_foreign` (`event_id`),
  CONSTRAINT `ticket_categories_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `ticket_categories` DISABLE KEYS;
INSERT INTO `ticket_categories` VALUES
(1,2,'VIP',250000.00,100,0,2,10,'2026-12-01 00:00:00','2027-02-14 23:59:59','active','2026-12-03 07:48:44','2026-12-03 07:48:44',NULL),
(2,2,'Regular',150000.00,200,0,0,10,'2026-12-01 00:00:00','2027-02-14 23:59:59','active','2026-12-03 07:48:44','2026-12-03 07:48:44',NULL),
(3,2,'Early Bird',100000.00,50,0,0,5,'2026-12-01 00:00:00','2026-12-31 23:59:59','active','2026-12-03 07:48:44','2026-12-03 07:48:44',NULL),
(5,3,'Early Bird',75000.00,50,1,0,5,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-13 11:02:22',NULL),
(6,3,'Regular',150000.00,100,0,0,4,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-03 01:10:41',NULL),
(7,3,'VIP',300000.00,30,0,2,2,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-03 01:10:41',NULL),
(8,4,'Regular',200000.00,40,1,0,2,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-03 01:12:12',NULL),
(9,5,'Regular',175000.00,500,0,0,6,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-03 01:10:41',NULL),
(10,5,'VIP',450000.00,100,0,0,2,NULL,NULL,'active','2026-12-03 01:10:41','2026-12-03 01:10:41',NULL);
ALTER TABLE `ticket_categories` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `users`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
ALTER TABLE `users` DISABLE KEYS;
INSERT INTO `users` VALUES
(1,1,'Super Admin','admin@tiketin.local','$2y$12$natrVWYj2853.9gH4EXIHe7NWmfcH2rsLs4D9r3kmDCFMRPpy.wgy','081234567890','active','2026-12-03 07:44:50','2026-12-03 07:44:50',NULL),
(2,2,'Organizer Demo','organizer@tiketin.local','$2y$12$natrVWYj2853.9gH4EXIHe7NWmfcH2rsLs4D9r3kmDCFMRPpy.wgy','081234567891','active','2026-12-03 07:44:50','2026-12-03 07:44:50',NULL),
(3,3,'Ticket Officer','officer@tiketin.local','$2y$12$natrVWYj2853.9gH4EXIHe7NWmfcH2rsLs4D9r3kmDCFMRPpy.wgy','081234567892','active','2026-12-03 07:44:50','2026-12-03 07:44:50',NULL),
(4,4,'Customer Demo','customer@tiketin.local','$2y$12$natrVWYj2853.9gH4EXIHe7NWmfcH2rsLs4D9r3kmDCFMRPpy.wgy','081234567893','active','2026-12-03 07:44:50','2026-12-03 07:44:50',NULL);
ALTER TABLE `users` ENABLE KEYS;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
SET TIME_ZONE=@OLD_TIME_ZONE;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

