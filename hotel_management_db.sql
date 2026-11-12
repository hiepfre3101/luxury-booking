-- MariaDB dump 10.19  Distrib 10.4.22-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: hotel_management_db
-- ------------------------------------------------------
-- Server version	10.4.22-MariaDB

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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_year` int(11) DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int(10) unsigned DEFAULT 1,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'Nguyễn Văn Hiệp','Nguyễn Văn Hiệp','Nguyễn Văn','Hiệp','nguyenvanhiep','admin@gmail.com','super_admin','$2y$10$ajhqVycHTQSp9470ipjyJ.U4G67awem2OGumZhsWigqmdU3.PtM46',2002,'Số 1 Đại Cồ Việt, Hai Bà Trưng, Hà Nội','0988111222',1,'0988111222','Hà Nội','person_1.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Nguyễn Thanh Hảo','Nguyễn Thanh Hảo','Nguyễn Thanh','Hảo','nhanvien','staff@gmail.com','staff','$2y$10$CKieaImDuKOhUQ5JykmFBO0tKCNJAL3EtRJsdIY4FJj2I/rJo9YFi',2002,'Số 68 Võ Nguyên Giáp, Sơn Trà, Đà Nẵng','0977333444',1,'0977333444','Đà Nẵng','person_2.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Nguyễn Bá Hiến','Nguyễn Bá Hiến','Nguyễn Bá','Hiến','nguyenbahien','quanly@gmail.com','manager','$2y$10$bl.TEVLF.S9JG3HIqCHOQ.cSdTevZ2VE.utVna4Yqut/W7RqI0oV6',2002,'Quận 1, TP. Hồ Chí Minh','0912555666',1,'0912555666','TP. Hồ Chí Minh','person_3.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_id` int(10) unsigned DEFAULT NULL,
  `hotel_id` int(10) unsigned DEFAULT NULL,
  `room_id` int(10) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `room_number` int(11) NOT NULL DEFAULT 1,
  `adults` int(11) NOT NULL DEFAULT 2,
  `adult_number` int(11) NOT NULL DEFAULT 2,
  `children` int(11) NOT NULL DEFAULT 0,
  `children_number` int(11) NOT NULL DEFAULT 0,
  `total_nights` int(11) NOT NULL DEFAULT 1,
  `nights` int(11) NOT NULL DEFAULT 1,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `booking_date` datetime DEFAULT current_timestamp(),
  `check_in_date` datetime NOT NULL,
  `check_out_date` datetime NOT NULL,
  `total_price` bigint(20) NOT NULL DEFAULT 0,
  `number_room` int(11) NOT NULL DEFAULT 1,
  `guests_count` int(11) NOT NULL DEFAULT 2,
  `nights_count` int(11) NOT NULL DEFAULT 1,
  `room_price_per_night` bigint(20) NOT NULL DEFAULT 0,
  `subtotal_price` bigint(20) NOT NULL DEFAULT 0,
  `discount_amount` bigint(20) NOT NULL DEFAULT 0,
  `coupon_id` int(10) unsigned DEFAULT NULL,
  `coupon_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancel_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `checked_out_at` timestamp NULL DEFAULT NULL,
  `is_payment` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `booking_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `payment_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_ref` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_booking_code_unique` (`booking_code`),
  KEY `booking_guest_id_foreign` (`guest_id`),
  KEY `booking_payment_id_foreign` (`payment_id`),
  KEY `booking_hotel_id_foreign` (`hotel_id`),
  KEY `booking_coupon_id_foreign` (`coupon_id`),
  KEY `idx_booking_overlap_lookup` (`room_id`,`status`,`check_in_date`,`check_out_date`),
  KEY `booking_status_index` (`status`),
  KEY `booking_booking_status_index` (`booking_status`),
  KEY `booking_payment_status_index` (`payment_status`),
  CONSTRAINT `booking_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`),
  CONSTRAINT `booking_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payment` (`id`),
  CONSTRAINT `booking_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `room` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES (1,'BK-20261001-A101',1,1,1,1,1,2,2,0,0,2,2,'Phạm Hoàng Hiệp','khachhang@gmail.com','0966888999','0966888999','Quận Cầu Giấy, TP. Hà Nội','2026-10-19 15:33:00','2026-10-21 14:00:00','2026-10-23 12:00:00',2000000,1,2,2,1200000,2400000,400000,1,'LUXURY20','Nhận phòng tầng cao, yên tĩnh.','Nhận phòng tầng cao, yên tĩnh.','Nhận phòng tầng cao, yên tĩnh.','Khách đã trả phòng đúng giờ, hài lòng dịch vụ.',NULL,NULL,NULL,NULL,NULL,1,'checked_out','checked_out','paid','VNP-20261001-8899',NULL,'2026-10-19 08:33:00','2026-10-19 08:33:00','2026-10-23 08:33:00',2),(2,'BK-20261015-B202',2,2,3,1,1,2,2,1,1,3,3,'Nguyễn Thu Thủy','thuthuy@gmail.com','0944555777','0944555777','Quận Hải Châu, TP. Đà Nẵng','2026-10-27 15:33:00','2026-10-30 14:00:00','2026-11-02 12:00:00',4200000,1,3,3,1500000,4500000,300000,2,'SUMMER300K','Chuẩn bị thêm nôi trẻ em.','Chuẩn bị thêm nôi trẻ em.','Chuẩn bị thêm nôi trẻ em.','Khách đã làm thủ tục Check-in tại quầy.',NULL,NULL,NULL,NULL,NULL,1,'checked_in','checked_in','paid','VNP-20261015-7766',NULL,'2026-10-27 08:33:00','2026-10-27 08:33:00','2026-10-30 08:33:00',2),(3,'BK-20261020-C303',1,2,4,1,1,4,4,1,1,2,2,'Phạm Hoàng Hiệp','khachhang@gmail.com','0966888999','0966888999','Quận Cầu Giấy, TP. Hà Nội','2026-10-29 15:33:00','2026-11-03 14:00:00','2026-11-05 12:00:00',4800000,1,5,2,2400000,4800000,0,NULL,NULL,'Gia đình có người lớn tuổi, xin bố trí phòng gần thang máy.','Gia đình có người lớn tuổi, xin bố trí phòng gần thang máy.','Gia đình có người lớn tuổi, xin bố trí phòng gần thang máy.','Khách làm thủ tục Check-in tại quầy',NULL,'2026-11-03 21:59:26',NULL,'2026-11-03 21:59:26',NULL,0,'checked_in','checked_in','unpaid',NULL,NULL,NULL,'2026-10-29 08:33:00','2026-11-03 21:59:26',1),(4,'BK-20261024-D404',3,1,2,1,1,2,2,0,0,2,2,'Đặng Quốc Khánh','quockhanh@gmail.com','0933222111','0933222111','Quận 3, TP. Hồ Chí Minh','2026-10-31 10:33:00','2026-11-05 14:00:00','2026-11-07 12:00:00',3700000,1,2,2,2100000,4200000,500000,1,'LUXURY20','Yêu cầu xuất hóa đơn VAT công ty.','Yêu cầu xuất hóa đơn VAT công ty.','Yêu cầu xuất hóa đơn VAT công ty.',NULL,NULL,NULL,NULL,NULL,NULL,0,'pending','pending','unpaid',NULL,NULL,NULL,'2026-10-31 03:33:00','2026-10-31 03:33:00',1),(5,'BK-20261018-E505',4,3,5,1,1,2,2,0,0,1,1,'Vũ Minh Anh','minhanh@gmail.com','0909123456','0909123456','TP. Nha Trang, Khánh Hòa','2026-10-28 15:33:00','2026-11-08 14:00:00','2026-11-09 12:00:00',950000,1,2,1,950000,950000,0,NULL,NULL,'','','','Khách báo hoãn lịch bay nên hủy trước hạn.','Thay đổi lịch chuyến bay công tác',NULL,'2026-10-30 08:33:00',NULL,NULL,0,'cancelled','cancelled','unpaid',NULL,NULL,NULL,'2026-10-28 08:33:00','2026-10-30 08:33:00',1),(6,'BK-20261103-4588A',6,1,1,1,1,2,2,0,0,2,2,'Tran Van Binh','binh@gmail.com','0987654345','0987654345','34 Ha Noi','2026-11-03 15:14:17','2026-11-04 14:00:00','2026-11-06 12:00:00',1920000,1,2,2,1200000,2400000,480000,1,'LUXURY20','Phòng tầng cao, thoáng mát',NULL,'Phòng tầng cao, thoáng mát','Khách hoàn tất trả phòng & thanh toán',NULL,'2026-11-03 08:19:29',NULL,'2026-11-03 08:19:39','2026-11-03 20:42:06',1,'checked_out','checked_out','paid',NULL,NULL,'2026-11-03 20:42:06','2026-11-03 08:14:17','2026-11-03 20:42:06',1),(7,'BK-20261104-4FC17',NULL,4,7,1,1,2,2,0,0,2,2,'Ngọc Hằng','hang@gmail.com','0987654322','0987654322','','2026-11-04 03:45:06','2026-11-05 14:00:00','2026-11-07 12:00:00',7100000,1,2,2,3800000,7600000,500000,1,'LUXURY20','ko có',NULL,'ko có','ko có','ko có',NULL,'2026-11-03 21:54:34',NULL,NULL,0,'cancelled','cancelled','unpaid',NULL,NULL,NULL,'2026-11-03 20:45:06','2026-11-03 21:54:34',1);
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking_status_histories`
--

DROP TABLE IF EXISTS `booking_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_status_histories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(10) unsigned NOT NULL,
  `from_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'system',
  `changed_by_id` int(10) unsigned DEFAULT NULL,
  `changed_by_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_status_histories_booking_id_foreign` (`booking_id`),
  CONSTRAINT `booking_status_histories_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_status_histories`
--

LOCK TABLES `booking_status_histories` WRITE;
/*!40000 ALTER TABLE `booking_status_histories` DISABLE KEYS */;
INSERT INTO `booking_status_histories` VALUES (1,1,NULL,'pending','guest',1,NULL,'Khách hàng tạo yêu cầu đặt phòng trực tuyến.','2026-10-19 08:33:00','2026-10-19 08:33:00'),(2,1,'pending','confirmed','admin',1,NULL,'Quản trị viên đã xác nhận đơn đặt phòng và thanh toán VNPay.','2026-10-20 08:33:00','2026-10-20 08:33:00'),(3,1,'confirmed','checked_in','admin',2,NULL,'Khách hàng đã nhận phòng (Check-in) tại quầy.','2026-10-21 08:33:00','2026-10-21 08:33:00'),(4,1,'checked_in','checked_out','admin',2,NULL,'Khách hàng đã hoàn tất lưu trú và trả phòng (Check-out).','2026-10-23 08:33:00','2026-10-23 08:33:00'),(5,2,'confirmed','checked_in','admin',2,NULL,'Khách đã nhận phòng biển Mỹ Khê.','2026-10-30 08:33:00','2026-10-30 08:33:00'),(6,3,'pending','confirmed','admin',1,NULL,'Đã xác nhận giữ phòng cho gia đình anh Hiệp.','2026-10-30 08:33:00','2026-10-30 08:33:00'),(7,5,'pending','cancelled','guest',4,NULL,'Khách hàng chủ động hủy đơn trước hạn Check-in.','2026-10-30 08:33:00','2026-10-30 08:33:00'),(8,6,NULL,'pending','guest',6,NULL,'Tạo yêu cầu đặt phòng mới (BK-20261103-4588A)','2026-11-03 08:14:17','2026-11-03 08:14:17'),(9,6,'pending','confirmed','admin',1,NULL,'Duyệt nhanh từ danh sách đặt phòng','2026-11-03 08:19:29','2026-11-03 08:19:29'),(10,6,'confirmed','checked_in','admin',1,NULL,'Khách làm thủ tục Check-in tại quầy','2026-11-03 08:19:39','2026-11-03 08:19:39'),(11,6,'checked_in','checked_out','admin',1,NULL,'Khách hoàn tất trả phòng & thanh toán','2026-11-03 20:42:06','2026-11-03 20:42:06'),(12,7,NULL,'pending','admin',1,NULL,'Tạo yêu cầu đặt phòng mới (BK-20261104-4FC17)','2026-11-03 20:45:06','2026-11-03 20:45:06'),(13,7,'pending','cancelled','admin',1,NULL,'ko có','2026-11-03 21:54:34','2026-11-03 21:54:34'),(14,3,'confirmed','checked_in','admin',1,NULL,'Khách làm thủ tục Check-in tại quầy','2026-11-03 21:59:26','2026-11-03 21:59:26');
/*!40000 ALTER TABLE `booking_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Khách sạn 5 Sao Quốc Tế','Khách sạn 5 Sao Quốc Tế','hotel-resto-1.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','hotel-resto-1.jpg','Khách sạn sang trọng đạt tiêu chuẩn 5 sao quốc tế tại trung tâm thành phố',1),(2,'Resort Nghỉ Dưỡng Biển','Resort Nghỉ Dưỡng Biển','hotel-resto-2.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','hotel-resto-2.jpg','Tổ hợp khu nghỉ dưỡng ven biển có bãi tắm riêng và hồ bơi vô cực',1),(3,'Biệt Thự Nghỉ Dưỡng (Villa)','Biệt Thự Nghỉ Dưỡng (Villa)','hotel-resto-3.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','hotel-resto-3.jpg','Biệt thự nguyên căn riêng tư có hồ bơi và sân vườn dành cho gia đình',1),(4,'Căn Hộ Dịch Vụ Cao Cấp','Căn Hộ Dịch Vụ Cao Cấp','hotel-resto-4.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','hotel-resto-4.jpg','Căn hộ đầy đủ phòng khách, bếp và tiện nghi lưu trú dài ngày',1),(5,'Homestay Du Lịch Sinh Thái','Homestay Du Lịch Sinh Thái','hotel-resto-5.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','hotel-resto-5.jpg','Không gian lưu trú gần gũi thiên nhiên, đậm bản sắc văn hóa bản địa',1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `countries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `country_code` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES (1,'Việt Nam','VN','Việt Nam','VN','place-1.jpg','Điểm đến du lịch nghỉ dưỡng hàng đầu Đông Nam Á',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Nhật Bản','JP','Nhật Bản','JP','place-2.jpg','Xứ sở hoa anh đào với dịch vụ khách sạn chuẩn mực',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Hàn Quốc','KR','Hàn Quốc','KR','place-3.jpg','Trung tâm du lịch văn hóa và nghỉ dưỡng hiện đại',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,'Singapore','SG','Singapore','SG','place-4.jpg','Đảo quốc sư tử xanh - sạch - hiện đại bậc nhất châu Á',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,'Pháp','FR','Pháp','FR','place-5.jpg','Kinh đô ánh sáng và nghệ thuật kiến trúc khách sạn cổ điển',1,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `discount_value` bigint(20) NOT NULL DEFAULT 0,
  `min_order_amount` bigint(20) NOT NULL DEFAULT 0,
  `max_discount_amount` bigint(20) DEFAULT NULL,
  `usage_limit` int(11) NOT NULL DEFAULT 100,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'LUXURY20','Ưu đãi 20% Kỳ Nghỉ Sang Trọng',NULL,'percent',20,1000000,500000,100,3,'2026-10-01','2027-05-01','Giảm ngay 20% (tối đa 500.000đ) cho đơn đặt phòng từ 1.000.000đ trở lên.',1,'2026-10-31 08:32:59','2026-11-03 21:54:34'),(2,'SUMMER300K','Giảm Trực Tiếp 300.000đ Mùa Du Lịch',NULL,'fixed',300000,1500000,300000,50,1,'2026-10-01','2027-05-01','Giảm trực tiếp 300.000đ cho các đơn đặt phòng từ 1.500.000đ.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'WELCOME10','Ưu Đãi Khách Hàng Mới Giảm 10%',NULL,'percent',10,500000,300000,200,0,'2026-10-01','2027-10-31','Giảm 10% cho mọi đơn đặt phòng từ 500.000đ.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facility`
--

DROP TABLE IF EXISTS `facility`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facility` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facility` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `icon` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fas fa-check-circle',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facility`
--

LOCK TABLES `facility` WRITE;
/*!40000 ALTER TABLE `facility` DISABLE KEYS */;
INSERT INTO `facility` VALUES (1,'Wifi tốc độ cao miễn phí','Wifi tốc độ cao miễn phí','fas fa-wifi','Kết nối Internet cáp quang tốc độ cao miễn phí toàn bộ khuôn viên và trong phòng nghỉ.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Điều hòa 2 chiều Inverter','Điều hòa 2 chiều Inverter','fas fa-snowflake','Hệ thống điều hòa trung tâm 2 chiều làm mát êm ái và lọc không khí tiêu chuẩn khách sạn 5 sao.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Buffet sáng tiêu chuẩn 5 sao','Buffet sáng tiêu chuẩn 5 sao','fas fa-utensils','Thực đơn Buffet sáng hơn 60 món Á - Âu đa dạng phục vụ từ 06:00 đến 10:00 mỗi ngày.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,'Bồn tắm nằm & Vòi sen massage','Bồn tắm nằm & Vòi sen massage','fas fa-bath','Phòng tắm đá cẩm thạch sang trọng trang bị bồn tắm nằm thư giãn và vòi sen mưa nhiệt đới.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,'Hồ bơi vô cực bốn mùa','Hồ bơi vô cực bốn mùa','fas fa-swimming-pool','Miễn phí sử dụng hồ bơi vô cực nước ấm bốn mùa và khu vực ghế tắm nắng toàn cảnh.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(6,'Smart TV 4K 55 inch & Netflix','Smart TV 4K 55 inch & Netflix','fas fa-tv','Tivi thông minh độ phân giải 4K tích hợp sẵn truyền hình quốc tế, Youtube và Netflix.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(7,'Ban công riêng ngắm cảnh','Ban công riêng ngắm cảnh','fas fa-mountain','Ban công thoáng đãng có bàn trà ngoài trời ngắm bình minh biển hoặc toàn cảnh thành phố.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(8,'Minibar, Két sắt & Máy pha cà phê','Minibar, Két sắt & Máy pha cà phê','fas fa-coffee','Trang bị đầy đủ tủ lạnh Minibar, két sắt điện tử cá nhân, ấm siêu tốc và trà/cà phê miễn phí.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `facility` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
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
-- Table structure for table `guests`
--

DROP TABLE IF EXISTS `guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_year` int(11) DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int(10) unsigned DEFAULT 1,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guests_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guests`
--

LOCK TABLES `guests` WRITE;
/*!40000 ALTER TABLE `guests` DISABLE KEYS */;
INSERT INTO `guests` VALUES (1,'Phạm Hoàng Hiệp','Phạm Hoàng Hiệp','Phạm Hoàng','Hiệp','phamhoanghiep','khachhang@gmail.com','$2y$10$xfcXaWEO.WEDcGl5K.N16OwrGGqYeKzgNoO9v6GkJ..nGKmYNF3q6',2002,'0966888999','0966888999','Quận Cầu Giấy, TP. Hà Nội',1,'person_1.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Nguyễn Thu Thủy','Nguyễn Thu Thủy','Nguyễn Thu','Thủy','nguyenthuthuy','thuthuy@gmail.com','$2y$10$yLZzW.ZqYVVA8HzLBgIpMetfDcy3cVaRkMeVf/DJ2NnYywGkM0GRa',2001,'0944555777','0944555777','Quận Hải Châu, TP. Đà Nẵng',1,'person_2.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Đặng Quốc Khánh','Đặng Quốc Khánh','Đặng Quốc','Khánh','dangquockhanh','quockhanh@gmail.com','$2y$10$aRnWqI84QCOCHokGB6pBuOJSB81zGoSaW0SYl9Sz4omEbY26f5qLK',1996,'0933222111','0933222111','Quận 3, TP. Hồ Chí Minh',1,'person_3.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,'Vũ Minh Anh','Vũ Minh Anh','Vũ Minh','Anh','vuminhanh','minhanh@gmail.com','$2y$10$2JeO5YBVTtcrSqfUCNQQNOoZ2AltA5yCBevKwmXVui0SGppPEMUt6',1999,'0909123456','0909123456','TP. Nha Trang, Khánh Hòa',1,'person_4.jpg',1,NULL,NULL,NULL,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,'Nguyễn Văn An','Nguyễn Văn An',NULL,NULL,'Nguyễn Văn An','an@gmail.com','$2y$10$i8cbSCbiB/FffxgO1Jtn3Ohk67hmbRksVHSsUkyk7/2b5dgbW0hIm',NULL,'09876543','09876543','123 Ha Noi',1,NULL,1,NULL,NULL,NULL,'2026-11-03 07:43:32','2026-11-03 07:43:32'),(6,'Tran Van Binh','Tran Van Binh',NULL,NULL,'Tran Van Binh','binh@gmail.com','$2y$10$.KZMx5UXUgCkIh9mwkLt.uuOw26D1GZpNn49m0QIRQhXTg3ilXoqq',NULL,'0987654345','0987654345','34 Ha Noi',1,NULL,1,NULL,NULL,NULL,'2026-11-03 08:04:52','2026-11-03 08:04:52');
/*!40000 ALTER TABLE `guests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotels` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `star_level` tinyint(4) NOT NULL DEFAULT 5,
  `hotel_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `hotel_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotel_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotel_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotel_website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotel_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` bigint(20) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hotels_province_id_foreign` (`province_id`),
  KEY `hotels_category_id_foreign` (`category_id`),
  CONSTRAINT `hotels_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `hotels_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotels`
--

LOCK TABLES `hotels` WRITE;
/*!40000 ALTER TABLE `hotels` DISABLE KEYS */;
INSERT INTO `hotels` VALUES (1,'Pacific Grand Hotel Hà Nội',1,1,5,'',NULL,'88 Lý Thường Kiệt, Quận Hoàn Kiếm, Hà Nội','02438889999','02438889999','hanoi@pacifichotel.vn','hanoi@pacifichotel.vn','https://pacifichotel.vn/ha-noi','https://pacifichotel.vn/ha-noi','','hotel-resto-1.jpg',1200000,1,'Khách sạn 5 sao tọa lạc ngay trung tâm phố cổ Hoàn Kiếm, cung cấp hệ thống phòng nghỉ sang trọng, bể bơi bốn mùa trên tầng thượng và nhà hàng Á - Âu đẳng cấp.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Pacific Ocean Resort Đà Nẵng',2,2,5,'',NULL,'120 Võ Nguyên Giáp, Quận Sơn Trà, Đà Nẵng','02363888999','02363888999','danang@pacifichotel.vn','danang@pacifichotel.vn','https://pacifichotel.vn/da-nang','https://pacifichotel.vn/da-nang','','hotel-resto-2.jpg',1500000,1,'Khu nghỉ dưỡng sát bãi biển Mỹ Khê với tầm nhìn trực diện ra bán đảo Sơn Trà, hồ bơi vô cực hướng biển và khu Spa trị liệu cao cấp.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Pacific Luxury Saigon Hotel',3,1,5,'',NULL,'68 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh','02838889999','02838889999','saigon@pacifichotel.vn','saigon@pacifichotel.vn','https://pacifichotel.vn/sai-gon','https://pacifichotel.vn/sai-gon','','hotel-resto-3.jpg',1350000,1,'Khách sạn chuẩn quốc tế ngay phố đi bộ Nguyễn Huệ, thuận tiện cho khách công tác và du lịch khám phá trung tâm Sài Gòn.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,'Pacific Bay Villa Nha Trang',4,3,5,'',NULL,'36 Trần Phú, TP. Nha Trang, Khánh Hòa','02583888999','02583888999','nhatrang@pacifichotel.vn','nhatrang@pacifichotel.vn','https://pacifichotel.vn/nha-trang','https://pacifichotel.vn/nha-trang','','hotel-resto-4.jpg',1800000,1,'Tổ hợp biệt thự và phòng nghỉ hướng vịnh Nha Trang tuyệt đẹp, tích hợp bãi tắm riêng và dịch vụ đưa đón sân bay Cam Ranh.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,'Pacific Heritage Hạ Long Cruise & Hotel',5,2,5,'',NULL,'Khu du lịch Bãi Cháy, TP. Hạ Long, Quảng Ninh','02033888999','02033888999','halong@pacifichotel.vn','halong@pacifichotel.vn','https://pacifichotel.vn/ha-long','https://pacifichotel.vn/ha-long','','hotel-resto-5.jpg',1650000,1,'Khách sạn nghỉ dưỡng tầm nhìn toàn cảnh Vịnh Hạ Long kỳ quan thiên nhiên thế giới, phòng rộng rãi có ban công riêng.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(6,'Pacific Pine Hill Đà Lạt Resort',6,5,5,'',NULL,'15 Trần Hưng Đạo, TP. Đà Lạt, Lâm Đồng','02633888999','02633888999','dalat@pacifichotel.vn','dalat@pacifichotel.vn','https://pacifichotel.vn/da-lat','https://pacifichotel.vn/da-lat','','hotel-resto-6.jpg',950000,1,'Khu nghỉ dưỡng giữa đồi thông Đà Lạt thơ mộng, khí hậu trong lành quanh năm, thiết kế kiến trúc Pháp cổ điển.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `hotels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_100000_create_password_resets_table',1),(2,'2019_08_19_000000_create_failed_jobs_table',1),(3,'2021_01_21_070753_create_admins_table',1),(4,'2021_01_22_084116_create_countries_table',1),(5,'2021_01_22_084216_create_provinces_table',1),(6,'2021_01_25_011225_create_categories_table',1),(7,'2021_01_26_033247_create_hotels_table',1),(8,'2021_01_26_090707_create_room_types_table',1),(9,'2021_01_28_145433_create_facility_table',1),(10,'2021_01_28_174106_create_room_table',1),(11,'2021_01_28_180409_create_room_facilities_table',1),(12,'2021_01_29_085558_add_province_image_to_provinces_table',1),(13,'2021_01_29_093834_add_category_image_to_categories_table',1),(14,'2021_02_01_084047_create_guests_table',1),(15,'2021_02_01_090853_create_users_table',1),(16,'2021_02_06_204052_add_description_to_room_facilities_table',1),(17,'2021_02_09_173331_create_password_admin_resets_table',1),(18,'2021_02_09_225241_create_password_guest_resets_table',1),(19,'2021_02_18_095814_add_socialite_fields_to_admins_table',1),(20,'2021_02_18_120511_add_socialite_fields_to_guests_table',1),(21,'2021_02_26_194018_add_room_images_to_room_table',1),(22,'2021_03_01_135347_create_booking_table',1),(23,'2021_03_04_165156_create_star_rating_table',1),(24,'2021_03_08_040908_add_person_number_to_room_type_table',1),(25,'2021_03_08_041111_add_total_price_to_booking_table',1),(26,'2021_03_20_073432_create_payment_table',1),(27,'2021_03_20_085519_add_payment_to_booking_table',1),(28,'2021_03_21_084144_add_info_user_to_booking_table',1),(29,'2026_10_24_000001_upgrade_hotel_management_schema',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_admin_resets`
--

DROP TABLE IF EXISTS `password_admin_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_admin_resets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `password_admin_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_admin_resets`
--

LOCK TABLES `password_admin_resets` WRITE;
/*!40000 ALTER TABLE `password_admin_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_admin_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_guest_resets`
--

DROP TABLE IF EXISTS `password_guest_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_guest_resets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `password_guest_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_guest_resets`
--

LOCK TABLES `password_guest_resets` WRITE;
/*!40000 ALTER TABLE `password_guest_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_guest_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `payment_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES (1,'Thanh toán tiền mặt khi nhận phòng','CASH','Thanh toán tiền mặt khi nhận phòng','CASH','Quý khách thanh toán trực tiếp bằng tiền mặt hoặc quẹt thẻ POS khi làm thủ tục Check-in.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Thanh toán trực tuyến qua cổng VNPay Sandbox','VNPAY','Thanh toán trực tuyến qua cổng VNPay Sandbox','VNPAY','Thanh toán tức thì bằng thẻ ATM nội địa, thẻ quốc tế Visa/Mastercard hoặc mã QR qua cổng VNPay Sandbox.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Chuyển khoản Ngân hàng Nội địa (VietQR Sandbox)','VIETQR','Chuyển khoản Ngân hàng Nội địa (VietQR Sandbox)','VIETQR','Chuyển khoản nhanh 24/7 qua mã VietQR tự động điền sẵn số tiền và nội dung mã đơn đặt phòng.',1,'2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `provinces` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int(10) unsigned DEFAULT 1,
  `province_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `province_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `provinces_country_id_foreign` (`country_id`),
  CONSTRAINT `provinces_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` VALUES (1,'Hà Nội',1,'Hà Nội','place-1.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-1.jpg','Thủ đô nghìn năm văn hiến với khu phố cổ Hoàn Kiếm và Hồ Tây thơ mộng',1),(2,'Đà Nẵng',1,'Đà Nẵng','place-2.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-2.jpg','Thành phố đáng sống với bãi biển Mỹ Khê quyến rũ nhất hành tinh',1),(3,'TP. Hồ Chí Minh',1,'TP. Hồ Chí Minh','place-3.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-3.jpg','Trung tâm kinh tế, thương mại và du lịch sôi động nhất Việt Nam',1),(4,'Khánh Hòa (Nha Trang)',1,'Khánh Hòa (Nha Trang)','place-4.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-4.jpg','Thiên đường nghỉ dưỡng vịnh biển Nha Trang - Cam Ranh',1),(5,'Quảng Ninh (Hạ Long)',1,'Quảng Ninh (Hạ Long)','place-5.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-5.jpg','Di sản thiên nhiên thế giới Vịnh Hạ Long kỳ vĩ',1),(6,'Lâm Đồng (Đà Lạt)',1,'Lâm Đồng (Đà Lạt)','place-1.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-1.jpg','Thành phố ngàn hoa trên cao nguyên Lâm Viên khí hậu mát mẻ quanh năm',1),(7,'Kiên Giang (Phú Quốc)',1,'Kiên Giang (Phú Quốc)','place-2.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59','place-2.jpg','Đảo Ngọc Phú Quốc với những khu resort biệt thự biển 5 sao quốc tế',1);
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room`
--

DROP TABLE IF EXISTS `room`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` int(10) unsigned NOT NULL,
  `room_type_id` int(10) unsigned NOT NULL,
  `room_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_number` int(11) NOT NULL DEFAULT 1,
  `room_price` bigint(20) NOT NULL DEFAULT 0,
  `area` int(11) NOT NULL DEFAULT 32,
  `capacity` int(11) NOT NULL DEFAULT 2,
  `number_people` int(11) NOT NULL DEFAULT 2,
  `max_children` int(11) NOT NULL DEFAULT 1,
  `price` bigint(20) NOT NULL DEFAULT 0,
  `sale_price` bigint(20) NOT NULL DEFAULT 0,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `availability_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `room_images` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery_images` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `images` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_hotel_id_foreign` (`hotel_id`),
  KEY `room_room_type_id_foreign` (`room_type_id`),
  KEY `room_room_code_index` (`room_code`),
  KEY `room_status_index` (`status`),
  KEY `room_availability_status_index` (`availability_status`),
  CONSTRAINT `room_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`),
  CONSTRAINT `room_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room`
--

LOCK TABLES `room` WRITE;
/*!40000 ALTER TABLE `room` DISABLE KEYS */;
INSERT INTO `room` VALUES (1,1,2,'HN-DLX-101','Phòng Deluxe King Phố Cổ Hà Nội','Phòng Deluxe King Phố Cổ Hà Nội',4,1200000,36,2,2,1,1200000,0,4,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-1.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-1.jpg','Phòng Deluxe giường King rộng 36m² nhìn ra phố cổ Hoàn Kiếm, trang bị bồn tắm nằm, bàn làm việc lớn và bao gồm ăn sáng Buffet.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,1,3,'HN-STE-201','Phòng Executive Suite Hồ Gươm View','Phòng Executive Suite Hồ Gươm View',3,2100000,55,3,3,2,2100000,0,3,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-2.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-2.jpg','Phòng Suite sang trọng có phòng khách riêng biệt, sofa da cao cấp, máy pha cà phê Espresso và đặc quyền sử dụng Executive Lounge.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,2,2,'DN-DLX-301','Phòng Deluxe Ocean View Biển Mỹ Khê','Phòng Deluxe Ocean View Biển Mỹ Khê',5,1500000,40,2,2,2,1500000,0,5,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-3.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-3.jpg','Phòng nghỉ có ban công riêng hướng thẳng ra bãi biển Mỹ Khê Đà Nẵng, đón bình minh trên biển tuyệt đẹp.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,2,4,'DN-FAM-302','Phòng Family Suite Hướng Biển Đà Nẵng','Phòng Family Suite Hướng Biển Đà Nẵng',3,2400000,65,4,4,2,2400000,0,3,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-4.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-4.jpg','Phòng gia đình rộng 65m² gồm 2 giường đôi lớn, khu vực tiếp khách và ban công rộng nhìn ra hồ bơi vô cực.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,3,1,'SG-STD-105','Phòng Standard Twin Trung Tâm Quận 1','Phòng Standard Twin Trung Tâm Quận 1',6,950000,30,2,2,1,950000,0,6,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-5.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-5.jpg','Phòng 2 giường đơn hiện đại, cách phố đi bộ Nguyễn Huệ chỉ 2 phút đi bộ, phù hợp cho khách công tác và du lịch.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(6,3,3,'SG-STE-401','Phòng Grand Suite Toàn Cảnh Sài Gòn','Phòng Grand Suite Toàn Cảnh Sài Gòn',2,2300000,58,3,3,2,2300000,0,2,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-6.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-6.jpg','Tầm nhìn Panorama toàn cảnh sông Sài Gòn và tòa nhà Bitexco về đêm, nội thất nhập khẩu sang trọng.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(7,4,5,'NT-VIL-501','Biệt Thự Biển 2 Phòng Ngủ Nha Trang','Biệt Thự Biển 2 Phòng Ngủ Nha Trang',2,3800000,115,4,4,2,3800000,0,2,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-7.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-7.jpg','Villa hướng biển Trần Phú Nha Trang có hồ bơi riêng, sân vườn BBQ và dịch vụ bữa sáng phục vụ tận phòng.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(8,5,2,'HL-DLX-601','Phòng Deluxe Panorama Vịnh Hạ Long','Phòng Deluxe Panorama Vịnh Hạ Long',4,1650000,42,2,2,2,1650000,0,4,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-8.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-8.jpg','Phòng nghỉ có ban công kính cường lực ngắm trọn vẹn hàng nghìn đảo đá vôi trên Vịnh Hạ Long.','2026-10-31 08:32:59','2026-10-31 08:32:59'),(9,6,4,'DL-FAM-701','Phòng Family Đồi Thông Đà Lạt','Phòng Family Đồi Thông Đà Lạt',4,1150000,50,4,4,2,1150000,0,4,'available','available','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-9.jpg','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','[\"hotel-resto-1.jpg\",\"hotel-resto-2.jpg\",\"hotel-resto-3.jpg\",\"room-1.jpg\"]','hotel-resto-9.jpg','Phòng nghỉ ấm cúng ốp gỗ thông tự nhiên, nhìn ra rừng thông xanh mát và thung lũng sương mù Đà Lạt.','2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `room` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_facilities`
--

DROP TABLE IF EXISTS `room_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_facilities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` int(10) unsigned NOT NULL,
  `facility_id` int(10) unsigned DEFAULT NULL,
  `room_facility_id` int(10) unsigned DEFAULT NULL,
  `facilities_json` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_facilities_room_facility_id_foreign` (`room_facility_id`),
  KEY `room_facilities_room_id_foreign` (`room_id`),
  KEY `room_facilities_facility_id_index` (`facility_id`),
  CONSTRAINT `room_facilities_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facility` (`id`) ON DELETE CASCADE,
  CONSTRAINT `room_facilities_room_facility_id_foreign` FOREIGN KEY (`room_facility_id`) REFERENCES `facility` (`id`) ON DELETE CASCADE,
  CONSTRAINT `room_facilities_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `room` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_facilities`
--

LOCK TABLES `room_facilities` WRITE;
/*!40000 ALTER TABLE `room_facilities` DISABLE KEYS */;
INSERT INTO `room_facilities` VALUES (1,1,1,1,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,1,2,2,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,1,3,3,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,1,4,4,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,1,6,6,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(6,1,7,7,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(7,1,8,8,'[1,2,3,4,6,7,8]','Gói tiện nghi Deluxe Phố Cổ kèm ăn sáng Buffet & bồn tắm nằm','2026-10-31 08:32:59','2026-10-31 08:32:59'),(8,2,1,1,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(9,2,2,2,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(10,2,3,3,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(11,2,4,4,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(12,2,6,6,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(13,2,7,7,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(14,2,8,8,'[1,2,3,4,6,7,8]','Gói tiện nghi Executive Suite Hồ Gươm kèm đặc quyền Lounge','2026-10-31 08:32:59','2026-10-31 08:32:59'),(15,3,1,1,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(16,3,2,2,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(17,3,3,3,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(18,3,5,5,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(19,3,6,6,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(20,3,7,7,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(21,3,8,8,'[1,2,3,5,6,7,8]','Gói tiện nghi Deluxe Hướng Biển Mỹ Khê & hồ bơi vô cực','2026-10-31 08:32:59','2026-10-31 08:32:59'),(22,4,1,1,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(23,4,2,2,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(24,4,3,3,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(25,4,4,4,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(26,4,5,5,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(27,4,6,6,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(28,4,7,7,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(29,4,8,8,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Family Suite 4 khách kèm hồ bơi & ăn sáng Buffet','2026-10-31 08:32:59','2026-10-31 08:32:59'),(30,5,1,1,'[1,2,3,6,8]','Gói tiện nghi Standard Twin Trung Tâm Quận 1 tiêu chuẩn công tác','2026-10-31 08:32:59','2026-10-31 08:32:59'),(31,5,2,2,'[1,2,3,6,8]','Gói tiện nghi Standard Twin Trung Tâm Quận 1 tiêu chuẩn công tác','2026-10-31 08:32:59','2026-10-31 08:32:59'),(32,5,3,3,'[1,2,3,6,8]','Gói tiện nghi Standard Twin Trung Tâm Quận 1 tiêu chuẩn công tác','2026-10-31 08:32:59','2026-10-31 08:32:59'),(33,5,6,6,'[1,2,3,6,8]','Gói tiện nghi Standard Twin Trung Tâm Quận 1 tiêu chuẩn công tác','2026-10-31 08:32:59','2026-10-31 08:32:59'),(34,5,8,8,'[1,2,3,6,8]','Gói tiện nghi Standard Twin Trung Tâm Quận 1 tiêu chuẩn công tác','2026-10-31 08:32:59','2026-10-31 08:32:59'),(35,6,1,1,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(36,6,2,2,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(37,6,3,3,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(38,6,4,4,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(39,6,5,5,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(40,6,6,6,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(41,6,7,7,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(42,6,8,8,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Grand Suite Toàn Cảnh Sài Gòn 5 sao quốc tế','2026-10-31 08:32:59','2026-10-31 08:32:59'),(43,7,1,1,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(44,7,2,2,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(45,7,3,3,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(46,7,4,4,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(47,7,5,5,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(48,7,6,6,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(49,7,7,7,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(50,7,8,8,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Biệt Thự Biển Nha Trang có hồ bơi riêng & BBQ','2026-10-31 08:32:59','2026-10-31 08:32:59'),(51,8,1,1,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(52,8,2,2,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(53,8,3,3,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(54,8,4,4,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(55,8,5,5,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(56,8,6,6,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(57,8,7,7,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(58,8,8,8,'[1,2,3,4,5,6,7,8]','Gói tiện nghi Deluxe Panorama ngắm toàn cảnh Vịnh Hạ Long','2026-10-31 08:32:59','2026-10-31 08:32:59'),(59,9,1,1,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(60,9,2,2,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(61,9,3,3,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(62,9,4,4,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(63,9,6,6,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(64,9,7,7,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59'),(65,9,8,8,'[1,2,3,4,6,7,8]','Gói tiện nghi Family Đồi Thông Đà Lạt ấm cúng kèm trà/cà phê','2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `room_facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_types`
--

DROP TABLE IF EXISTS `room_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `person_number` int(11) NOT NULL DEFAULT 2,
  `area` int(11) NOT NULL DEFAULT 28,
  `bed_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1 Giường Đôi Lớn (King)',
  `room_price` bigint(20) NOT NULL DEFAULT 0,
  `base_price` bigint(20) NOT NULL DEFAULT 0,
  `default_capacity` int(11) NOT NULL DEFAULT 2,
  `default_area` int(11) NOT NULL DEFAULT 28,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `status` int(11) NOT NULL DEFAULT 1,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_types`
--

LOCK TABLES `room_types` WRITE;
/*!40000 ALTER TABLE `room_types` DISABLE KEYS */;
INSERT INTO `room_types` VALUES (1,'Phòng Tiêu Chuẩn (Standard)','STD','',2,28,'1 Giường Đôi Lớn (Queen Size)',0,850000,2,28,'Phòng tiêu chuẩn hiện đại, đầy đủ tiện nghi thiết yếu cho 2 khách.',1,1,'room-1.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59'),(2,'Phòng Cao Cấp (Deluxe)','DLX','',2,28,'1 Giường Đôi Lớn (King Size)',0,1250000,2,36,'Không gian rộng rãi, cửa sổ lớn hoặc ban công ngắm cảnh thành phố/biển.',1,1,'room-2.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59'),(3,'Phòng Hạng Sang (Executive Suite)','STE','',3,28,'1 Giường Super King & Sofa Bed',0,2100000,3,52,'Phòng Suite có phòng khách riêng biệt, bồn tắm nằm cao cấp và ưu đãi trà chiều.',1,1,'room-3.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59'),(4,'Phòng Gia Đình (Family Suite)','FAM','',4,28,'2 Giường Đôi Lớn (2 King Beds)',0,2450000,4,64,'Trang bị 2 giường đôi lớn dành cho gia đình 4-6 thành viên cùng khu sinh hoạt chung.',1,1,'room-4.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59'),(5,'Biệt Thự Hướng Biển (Presidential Villa)','VIL','',6,28,'3 Giường Đôi Lớn (3 Phòng Ngủ)',0,4200000,6,120,'Biệt thự nghỉ dưỡng nguyên căn có hồ bơi riêng và quản gia phục vụ 24/7.',1,1,'room-5.jpg','2026-10-31 08:32:59','2026-10-31 08:32:59');
/*!40000 ALTER TABLE `room_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `star_rating`
--

DROP TABLE IF EXISTS `star_rating`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `star_rating` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `guest_id` int(10) unsigned NOT NULL,
  `hotel_id` int(10) unsigned DEFAULT NULL,
  `booking_id` int(10) unsigned DEFAULT NULL,
  `room_id` int(10) unsigned DEFAULT NULL,
  `level` int(11) NOT NULL DEFAULT 5,
  `rating` int(11) NOT NULL DEFAULT 5,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `is_approved` tinyint(4) NOT NULL DEFAULT 1,
  `admin_reply` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `star_rating_booking_id_unique` (`booking_id`),
  KEY `star_rating_guest_id_foreign` (`guest_id`),
  KEY `star_rating_hotel_id_index` (`hotel_id`),
  KEY `star_rating_room_id_index` (`room_id`),
  KEY `star_rating_status_index` (`status`),
  CONSTRAINT `star_rating_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`),
  CONSTRAINT `star_rating_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`),
  CONSTRAINT `star_rating_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE SET NULL,
  CONSTRAINT `star_rating_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `room` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `star_rating`
--

LOCK TABLES `star_rating` WRITE;
/*!40000 ALTER TABLE `star_rating` DISABLE KEYS */;
INSERT INTO `star_rating` VALUES (1,1,1,1,1,5,5,'Phòng Deluxe rất sạch sẽ, cách âm tốt, nhân viên phục vụ nhiệt tình hỗ trợ nhận phòng nhanh chóng. Buffet sáng đa dạng món Việt và Âu!','Phòng Deluxe rất sạch sẽ, cách âm tốt, nhân viên phục vụ nhiệt tình hỗ trợ nhận phòng nhanh chóng. Buffet sáng đa dạng món Việt và Âu!','approved',1,NULL,'2026-10-24 08:33:00','2026-10-24 08:33:00'),(2,2,2,2,3,5,5,'View biển Mỹ Khê từ ban công phòng thực sự xuất sắc, hồ bơi vô cực đẹp như hình. Gia đình mình chắc chắn sẽ quay lại vào mùa hè tới.','View biển Mỹ Khê từ ban công phòng thực sự xuất sắc, hồ bơi vô cực đẹp như hình. Gia đình mình chắc chắn sẽ quay lại vào mùa hè tới.','approved',1,NULL,'2026-10-28 08:33:00','2026-10-28 08:33:00'),(3,3,1,4,2,4,4,'Vị trí ngay trung tâm Hoàn Kiếm rất tiện đi lại, phòng rộng và đầy đủ tiện nghi làm việc.','Vị trí ngay trung tâm Hoàn Kiếm rất tiện đi lại, phòng rộng và đầy đủ tiện nghi làm việc.','approved',1,NULL,'2026-10-26 08:33:00','2026-10-26 08:33:00');
/*!40000 ALTER TABLE `star_rating` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_notifications`
--

DROP TABLE IF EXISTS `user_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `guest_id` int(10) unsigned DEFAULT NULL,
  `booking_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'booking_created',
  `is_read` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_notifications_guest_id_foreign` (`guest_id`),
  KEY `user_notifications_booking_id_foreign` (`booking_id`),
  CONSTRAINT `user_notifications_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE SET NULL,
  CONSTRAINT `user_notifications_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_notifications`
--

LOCK TABLES `user_notifications` WRITE;
/*!40000 ALTER TABLE `user_notifications` DISABLE KEYS */;
INSERT INTO `user_notifications` VALUES (1,1,1,'Cảm ơn quý khách đã lưu trú (BK-20261001-A101)','Đơn đặt phòng BK-20261001-A101 đã hoàn tất trả phòng (Check-out). Quý khách có thể gửi đánh giá chất lượng phòng.','booking_checked_out',1,'2026-10-23 08:33:00','2026-10-23 08:33:00'),(2,1,3,'Đơn đặt phòng BK-20261020-C303 đã được xác nhận','Khách sạn đã xác nhận đơn đặt phòng BK-20261020-C303 (Phòng Family Suite Hướng Biển Đà Nẵng). Hẹn gặp quý khách vào ngày nhận phòng!','booking_confirmed',0,'2026-10-30 08:33:00','2026-10-30 08:33:00'),(3,2,2,'Chào mừng quý khách nhận phòng (BK-20261015-B202)','Quý khách đã làm thủ tục nhận phòng (Check-in) thành công tại Pacific Ocean Resort Đà Nẵng.','booking_checked_in',0,'2026-10-30 08:33:00','2026-10-30 08:33:00'),(4,6,6,'Đặt phòng thành công #BK-20261103-4588A','Yêu cầu đặt phòng Phòng Deluxe King Phố Cổ Hà Nội từ 04/11/2026 đến 06/11/2026 đã được ghi nhận. Tổng thanh toán: 1,920,000 VNĐ.','booking_created',1,'2026-11-03 08:14:17','2026-11-03 08:17:27'),(5,6,6,'Cập nhật đơn #BK-20261103-4588A: Đã xác nhận','Đơn đặt phòng #BK-20261103-4588A đã chuyển sang trạng thái \"Đã xác nhận\". Ghi chú: Duyệt nhanh từ danh sách đặt phòng','booking_confirmed',0,'2026-11-03 08:19:29','2026-11-03 08:19:29'),(6,6,6,'Cập nhật đơn #BK-20261103-4588A: Đã nhận phòng','Đơn đặt phòng #BK-20261103-4588A đã chuyển sang trạng thái \"Đã nhận phòng\". Ghi chú: Khách làm thủ tục Check-in tại quầy','booking_checked_in',0,'2026-11-03 08:19:39','2026-11-03 08:19:39'),(7,6,6,'Cập nhật đơn #BK-20261103-4588A: Đã trả phòng','Đơn đặt phòng #BK-20261103-4588A đã chuyển sang trạng thái \"Đã trả phòng\". Ghi chú: Khách hoàn tất trả phòng & thanh toán','booking_checked_out',0,'2026-11-03 20:42:06','2026-11-03 20:42:06'),(8,1,3,'Cập nhật đơn #BK-20261020-C303: Đã nhận phòng','Đơn đặt phòng #BK-20261020-C303 đã chuyển sang trạng thái \"Đã nhận phòng\". Ghi chú: Khách làm thủ tục Check-in tại quầy','booking_checked_in',0,'2026-11-03 21:59:26','2026-11-03 21:59:26');
/*!40000 ALTER TABLE `user_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'hotel_management_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-04 12:34:11
