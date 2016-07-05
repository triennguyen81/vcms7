CREATE DATABASE  IF NOT EXISTS `luatsu_db` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;
USE `luatsu_db`;
-- MySQL dump 10.13  Distrib 5.7.9, for osx10.9 (x86_64)
--
-- Host: localhost    Database: lstd
-- ------------------------------------------------------
-- Server version	5.6.25

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `vcms_admin`
--

DROP TABLE IF EXISTS `vcms_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin` (
  `admin_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_email` varchar(128) DEFAULT NULL COMMENT 'Email admin',
  `admin_password` varchar(255) DEFAULT NULL COMMENT 'Mật khẩu admin',
  `admin_first_name` varchar(32) DEFAULT NULL COMMENT 'Tên admin',
  `admin_last_name` varchar(32) DEFAULT NULL COMMENT 'Họ admin',
  `admin_last_login` datetime NOT NULL COMMENT 'Lần đăng nhập cuối',
  `admin_languages_id` tinyint(3) unsigned DEFAULT NULL,
  `admin_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `admin_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `admin_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_id`),
  UNIQUE KEY `email` (`admin_email`),
  KEY `vcms_admin_ibfk0` (`admin_languages_id`),
  CONSTRAINT `vcms_admin_ibfk0` FOREIGN KEY (`admin_languages_id`) REFERENCES `vcms_languages` (`languages_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin`
--

LOCK TABLES `vcms_admin` WRITE;
/*!40000 ALTER TABLE `vcms_admin` DISABLE KEYS */;
INSERT INTO `vcms_admin` VALUES (1,'tuananh@vietsol.net','$2y$10$WAKHQ6ZwkTF1FIGkvtfS5e0Nujf0/bgK4Rg7mZoLVaXdIbZkWTI7O','Admin',NULL,'2016-04-12 15:55:47',NULL,1,'2016-04-06 13:36:42','2016-04-12 15:55:47');
/*!40000 ALTER TABLE `vcms_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_failed_logins`
--

DROP TABLE IF EXISTS `vcms_admin_failed_logins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_failed_logins` (
  `admin_failed_logins_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_failed_logins_admin_id` int(11) unsigned NOT NULL COMMENT 'Admin Id',
  `admin_failed_logins_ip_address` varchar(255) NOT NULL COMMENT 'Địa chỉ IP',
  `admin_failed_logins_attempted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian đăng nhập fail',
  `admin_failed_logins_lock_until` datetime NOT NULL,
  `admin_failed_logins_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  PRIMARY KEY (`admin_failed_logins_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_failed_logins_id`),
  KEY `vcms_admin_failed_logins_ibfk0` (`admin_failed_logins_admin_id`),
  CONSTRAINT `vcms_admin_failed_logins_ibfk0` FOREIGN KEY (`admin_failed_logins_admin_id`) REFERENCES `vcms_admin` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_failed_logins`
--

LOCK TABLES `vcms_admin_failed_logins` WRITE;
/*!40000 ALTER TABLE `vcms_admin_failed_logins` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_admin_failed_logins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_groups`
--

DROP TABLE IF EXISTS `vcms_admin_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_groups` (
  `admin_groups_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `admin_groups_admin_id` int(11) unsigned DEFAULT NULL COMMENT 'Id admin',
  `admin_groups_groups_id` tinyint(3) unsigned DEFAULT NULL COMMENT 'Id group',
  `admin_groups_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `admin_groups_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`admin_groups_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_groups_id`),
  UNIQUE KEY `admin_id_groups_id` (`admin_groups_admin_id`,`admin_groups_groups_id`),
  KEY `vcms_admin_groups_ibfk1` (`admin_groups_groups_id`),
  CONSTRAINT `vcms_admin_groups_ibfk0` FOREIGN KEY (`admin_groups_admin_id`) REFERENCES `vcms_admin` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vcms_admin_groups_ibfk1` FOREIGN KEY (`admin_groups_groups_id`) REFERENCES `vcms_groups` (`groups_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_groups`
--

LOCK TABLES `vcms_admin_groups` WRITE;
/*!40000 ALTER TABLE `vcms_admin_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_admin_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_logins`
--

DROP TABLE IF EXISTS `vcms_admin_logins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_logins` (
  `admin_logins_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_logins_admin_id` int(11) unsigned NOT NULL COMMENT 'Admin Id',
  `admin_logins_token` varchar(255) DEFAULT NULL COMMENT 'Login token',
  `admin_logins_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `admin_logins_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`admin_logins_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_logins_id`),
  KEY `admin_id` (`admin_logins_admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_logins`
--

LOCK TABLES `vcms_admin_logins` WRITE;
/*!40000 ALTER TABLE `vcms_admin_logins` DISABLE KEYS */;
INSERT INTO `vcms_admin_logins` VALUES (2,0,'$2y$10$T12ManyjdRf1qKJlUSyanugx3VR6GB6Zn34QsXuTomJRZhLYKnLJO','2016-04-08 14:19:37','2016-04-08 14:19:37'),(3,0,'$2y$10$8Z7dDu2ZbaAf14rNqZ4IaukooX6n2UIyqdUpFYSPm7z.LqRH1Kiey','2016-04-11 06:47:01','2016-04-11 06:47:01'),(4,1,'$2y$10$Pl9oV7IzAMz2Q0IwRpdVTeddp8bBOs6BgetE9EaCYDlvWvl81/wVS','2016-04-12 15:55:47','2016-04-12 15:55:47');
/*!40000 ALTER TABLE `vcms_admin_logins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_menus`
--

DROP TABLE IF EXISTS `vcms_admin_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_menus` (
  `admin_menus_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_menus_parent_id` int(11) NOT NULL COMMENT 'Id cha',
  `admin_menus_path` varchar(255) DEFAULT NULL COMMENT 'Đường dẫn menu admin',
  `admin_menus_icon` varchar(32) DEFAULT NULL COMMENT 'Icon menu admin',
  `admin_menus_order` int(10) DEFAULT NULL COMMENT 'Thứ tự menu admin',
  `admin_menus_status` tinyint(1) NOT NULL COMMENT 'Tình trạng menu admin (Bật | Tắt)',
  `admin_menus_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `admin_menus_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`admin_menus_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_menus_id`),
  KEY `path` (`admin_menus_path`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_menus`
--

LOCK TABLES `vcms_admin_menus` WRITE;
/*!40000 ALTER TABLE `vcms_admin_menus` DISABLE KEYS */;
INSERT INTO `vcms_admin_menus` VALUES (1,0,'language','fa-language',12,1,'2016-04-06 13:36:32','2016-04-06 16:46:58'),(2,0,'admin','fa-user',11,1,'2016-04-06 13:36:32','2016-04-06 16:45:06'),(3,0,'adminmenu','fa-bars',13,1,'2016-04-06 13:36:32','2016-04-06 16:46:58'),(4,0,'setting','fa-cogs',10,1,'2016-04-06 13:36:32','2016-04-06 16:45:06'),(5,0,'module','fa-user',18,1,'2016-04-06 13:36:32','2016-04-06 16:47:23'),(6,5,'module/index','fa-bars',1,1,'2016-04-06 13:36:32','2016-04-06 16:43:50'),(7,5,'module/install','fa-cogs',2,1,'2016-04-06 13:36:32','2016-04-06 16:43:50'),(8,0,'menu','fa-bars',8,1,'2016-04-06 13:36:32','2016-04-06 16:45:06'),(9,0,'helper','fa-question-circle',14,1,'2016-04-06 13:36:32','2016-04-06 16:46:58'),(10,0,'article','fa-newspaper-o',6,1,'2016-04-06 13:36:32','2016-04-06 16:43:50'),(13,0,'path','fa-code-fork',9,1,'2016-04-06 13:36:32','2016-04-06 16:45:06'),(14,0,'permission','fa-key',15,1,'2016-04-06 13:36:32','2016-04-06 16:46:58'),(15,14,'permission/index','fa-list',-1,1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(16,14,'permission/group','fa-group',0,1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(17,14,'permission/role','fa-user-md',1,1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(21,5,'virtual','fa-android',17,1,'2016-04-06 13:36:32','2016-04-06 16:48:17'),(22,0,'tag','fa-tags',7,1,'2016-04-06 13:36:32','2016-04-06 16:43:50'),(23,0,'page','fa-android',2,1,'2016-04-06 13:37:17','2016-04-10 19:04:37'),(26,0,'service','fa-android',3,1,'2016-04-06 13:37:31','2016-04-10 19:04:26'),(27,26,'category/index/service','fa-bars',2,1,'2016-04-06 13:37:31','2016-04-10 19:05:27'),(28,26,'service/index','fa-list',1,1,'2016-04-06 13:37:31','2016-04-10 19:05:33'),(29,0,'consulting','fa-android',4,1,'2016-04-06 13:38:28','2016-04-12 10:21:39'),(30,29,'category/index/consulting','fa-bars',2,1,'2016-04-06 13:38:28','2016-04-12 10:21:51'),(31,29,'consulting/index','fa-list',1,1,'2016-04-06 13:38:28','2016-04-12 10:21:45'),(32,0,'lawyer','fa-android',5,1,'2016-04-06 13:38:50','2016-04-10 19:04:48'),(35,0,'announcement','fa-android',4,1,'2016-04-06 13:39:17','2016-04-09 11:18:57'),(41,32,'category/index/lawyer','fa-bars',0,1,'2016-04-06 15:00:48','2016-04-10 19:05:45'),(42,32,'lawyer/index','fa-graduation-cap',0,1,'2016-04-06 15:01:38','2016-04-10 19:05:41'),(43,0,'banner','fa-shopping-cart',131,1,'2016-04-06 16:48:44','2016-04-06 16:48:44'),(44,43,'category/index/banner','fa-folder-o',-1,1,'2016-04-06 16:48:44','2016-04-06 16:48:44'),(45,43,'banner/index','fa-list',0,1,'2016-04-06 16:48:44','2016-04-06 16:48:44'),(66,0,'supportonline','fa-support',9,1,'2016-04-08 15:09:39','2016-04-08 15:10:37'),(67,66,'supportonline/index','fa-group',-1,1,'2016-04-08 15:09:39','2016-04-08 15:15:42'),(68,66,'spdepartment','fa-cubes',0,1,'2016-04-08 15:09:39','2016-04-08 15:16:09'),(73,0,'file','fa-file',134,1,'2016-04-10 19:15:03','2016-04-10 19:15:03'),(74,73,'file/index','fa-folder',-1,1,'2016-04-10 19:15:03','2016-04-10 19:15:03'),(75,73,'file/types','fa-list',0,1,'2016-04-10 19:15:03','2016-04-10 19:15:03');
/*!40000 ALTER TABLE `vcms_admin_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_password_resets`
--

DROP TABLE IF EXISTS `vcms_admin_password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_password_resets` (
  `admin_password_resets_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_password_resets_email` varchar(128) NOT NULL COMMENT 'Email admin',
  `admin_password_resets_token` varchar(64) NOT NULL COMMENT 'Token',
  `admin_password_resets_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  PRIMARY KEY (`admin_password_resets_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_password_resets_id`),
  KEY `email` (`admin_password_resets_email`),
  CONSTRAINT `vcms_admin_password_resets_ibfk0` FOREIGN KEY (`admin_password_resets_email`) REFERENCES `vcms_admin` (`admin_email`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_password_resets`
--

LOCK TABLES `vcms_admin_password_resets` WRITE;
/*!40000 ALTER TABLE `vcms_admin_password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_admin_password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_admin_roles`
--

DROP TABLE IF EXISTS `vcms_admin_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_admin_roles` (
  `admin_roles_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `admin_roles_admin_id` int(11) unsigned DEFAULT NULL COMMENT 'Id admin',
  `admin_roles_roles_id` smallint(3) unsigned DEFAULT NULL COMMENT 'Id role',
  `admin_roles_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `admin_roles_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`admin_roles_id`),
  UNIQUE KEY `id_UNIQUE` (`admin_roles_id`),
  KEY `admin_id_roles_id` (`admin_roles_admin_id`,`admin_roles_roles_id`),
  KEY `vcms_admin_roles_ibfk1` (`admin_roles_roles_id`),
  CONSTRAINT `vcms_admin_roles_ibfk0` FOREIGN KEY (`admin_roles_admin_id`) REFERENCES `vcms_admin` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vcms_admin_roles_ibfk1` FOREIGN KEY (`admin_roles_roles_id`) REFERENCES `vcms_roles` (`roles_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_admin_roles`
--

LOCK TABLES `vcms_admin_roles` WRITE;
/*!40000 ALTER TABLE `vcms_admin_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_admin_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_articles`
--

DROP TABLE IF EXISTS `vcms_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_articles` (
  `articles_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `articles_virtual` varchar(32) DEFAULT NULL,
  `articles_title` varchar(128) DEFAULT NULL COMMENT 'Tiêu đề Bài viết',
  `articles_slug` varchar(128) DEFAULT NULL COMMENT 'Slug Bài viết',
  `articles_intro` varchar(512) DEFAULT NULL COMMENT 'Intro Bài viết',
  `articles_content` text COMMENT 'Nội dung Bài viết',
  `articles_title_tag` varchar(128) DEFAULT NULL COMMENT 'Tag tiêu đề Bài viết',
  `articles_keyword` varchar(255) DEFAULT NULL COMMENT 'Từ khóa Bài viết',
  `articles_description` varchar(255) DEFAULT NULL COMMENT 'Mô tả Bài viết',
  `articles_lang` varchar(2) DEFAULT NULL COMMENT 'Mã Ngôn ngữ',
  `articles_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `articles_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `articles_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  `articles_published_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian hiển thị',
  `articles_author_id` int(11) unsigned DEFAULT NULL,
  PRIMARY KEY (`articles_id`),
  UNIQUE KEY `id_UNIQUE` (`articles_id`),
  UNIQUE KEY `slug` (`articles_slug`),
  KEY `virtual` (`articles_virtual`),
  FULLTEXT KEY `title` (`articles_title`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_articles`
--

LOCK TABLES `vcms_articles` WRITE;
/*!40000 ALTER TABLE `vcms_articles` DISABLE KEYS */;
INSERT INTO `vcms_articles` VALUES (1,'lawyer','Thạc sỹ - Cố vấn đối ngoại: Nguyễn Quỳnh Anh','thac-sy-co-van-doi-ngoai-nguyen-quynh-anh','Chuyên gia trong lĩnh vực kinh doanh thương mại, hợp đồng, doanh nghiệp, đầu tư nước ngoài','<p>Chuy&ecirc;n gia trong lĩnh vực kinh doanh thương mại, hợp đồng, doanh nghiệp, đầu tư nước ngo&agrave;i.</p>\r\n<p><strong>Học vấn</strong>: Thạc sỹ luật học</p>\r\n<p><strong>Nơi đ&agrave;o tạo</strong>: Trường Inseec Busines school (Paris &ndash; Ph&aacute;p)</p>\r\n<p><strong>Vị tr&iacute;</strong>:&nbsp;Cố vấn đối ngoại</p>\r\n<p><strong>Năm kinh nghiệm</strong>: 05 năm L&agrave;m việc tại:</p>\r\n<p>+ SGFGAS &ndash; Chức danh: Trưởng ph&ograve;ng ph&aacute;p chế</p>\r\n<p>+ CCMSA &ndash; Chức danh: Tư vấn ph&aacute;p chế</p>\r\n<p>+ Cr&eacute;dit Agricole Bank: Chuy&ecirc;n vi&ecirc;n ph&aacute;p chế</p>\r\n<p>+ Lexis Nexis S. A &ndash; Chức danh: Tư vấn ph&aacute;p chế</p>\r\n<p>Chuy&ecirc;n gia trong lĩnh vực kinh doanh thương mại, hợp đồng, doanh nghiệp, đầu tư nước ngo&agrave;i. &nbsp;</p>','','','','vi',1,'2016-04-06 16:16:47','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(2,'page','Giới thiệu chung','gioi-thieu-chung','','','','','','vi',1,'2016-04-06 17:09:09','2016-04-11 08:40:56','2016-04-10 20:49:08',0),(3,'page','Lĩnh vực hoạt động','linh-vuc-hoat-dong','','','','','','vi',1,'2016-04-06 17:09:35','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(4,'page','Cộng sự','cong-su','','','','','','vi',1,'2016-04-06 17:10:21','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(5,'page','Kinh nghiệm','kinh-nghiem','','','','','','vi',1,'2016-04-06 17:20:04','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(6,'page','Tư vấn pháp luật','tu-van-phap-luat-la-gi','','','','','','vi',1,'2016-04-06 17:20:49','2016-04-12 14:28:40','2016-04-10 20:49:08',0),(7,'page','Luật sư giỏi','luat-su-gioi','','','','','','vi',1,'2016-04-06 17:21:37','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(8,'page','Luật sư Hà Nội','luat-su-ha-noi','','','','','','vi',1,'2016-04-06 17:21:52','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(9,'page','Luật sư hình sự','luat-su-hinh-su','','','','','','vi',1,'2016-04-06 17:21:59','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(10,'page','Hội luật sư Hà Nội','hoi-luat-su-ha-noi','','','','','','vi',1,'2016-04-06 17:22:20','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(11,'page','Thủ tục ly hôn','thu-tuc-ly-hon','','','','','','vi',1,'2016-04-06 17:22:55','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(12,'page','Tranh chấp đất đai','tranh-chap-dat-dai','','','','','','vi',1,'2016-04-06 17:23:55','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(13,'page','Mua bán doanh nghiệp','mua-ban-doanh-nghiep','','','','','','vi',1,'2016-04-06 17:24:38','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(14,'page','Thành lập doanh nghiệp','thanh-lap-doanh-nghiep','','','','','','vi',1,'2016-04-06 17:24:55','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(15,'page','Tổng đài tư vấn luật','tong-dai-tu-van-luat','','','','','','vi',1,'2016-04-06 17:25:23','2016-04-11 01:10:23','2016-04-10 20:49:08',1),(16,'announcement','Tuyển dụng vị trí luật sư và chuyên viên trợ giúp pháp lý','tuyen-dung-vi-tri-luat-su-va-chuyen-vien-tro-giup-phap-ly','THÔNG BÁO TUYỂN DỤNG Công ty Luật The Light – Đoàn Luật sư Hà Nội tuyển dụng các vị trí.','<p align=\"center\">TH&Ocirc;NG B&Aacute;O TUYỂN DỤNG</p>\r\n<p align=\"center\">C&ocirc;ng ty Luật The Light &ndash; Đo&agrave;n <a href=\"http://luatsuthudo.vn/luat-su-ha-noi\">Luật sư H&agrave; Nội</a> tuyển dụng c&aacute;c vị tr&iacute; sau:</p>\r\n<h3>1. Luật sư</h3>\r\n<p>&ndash; Số lượng: 05</p>\r\n<p>&ndash; Ưu ti&ecirc;n: Luật sư tranh tụng c&aacute;c vụ <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/an-hinh-su\">&aacute;n h&igrave;nh sự</a>, <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/an-dan-su\">d&acirc;n sự</a>, <a href=\"http://luatsuthudo.vn/tranh-chap-dat-dai\">tranh chấp đất đai</a>&hellip; Luật sư tư vấn trong c&aacute;c lĩnh vực đầu tư, kinh doanh, thương mại&hellip; C&oacute; khả năng giao tiếp tốt bằng tiếng Anh hoặc c&aacute;c thứ tiếng kh&aacute;c. Ưu ti&ecirc;n nam giới.</p>\r\n<h3>2. Chuy&ecirc;n vi&ecirc;n trợ gi&uacute;p ph&aacute;p l&yacute;</h3>\r\n<p>&ndash; Số lượng: 05</p>\r\n<p>&ndash; Y&ecirc;u cầu bằng cấp: Cử nh&acirc;n luật trở l&ecirc;n</p>\r\n<p>&ndash; Ưu ti&ecirc;n: Người tập sự h&agrave;nh nghề luật sư. Ưu ti&ecirc;n nam giới.</p>\r\n<h3>3. M&ocirc; tả c&ocirc;ng việc</h3>\r\n<p>&ndash; Tư vấn v&agrave; hỗ trợ kh&aacute;ch h&agrave;ng trong c&aacute;c lĩnh vực đầu tư, kinh doanh, thương mại. Chi tiết về c&ocirc;ng việc sẽ được trao đổi cụ thể với luật sư điều h&agrave;nh khi phỏng vấn.</p>\r\n<p>4. Quyền lợi</p>\r\n<p>&ndash; Được hưởng đầy đủ c&aacute;c chế độ của người lao động (BHXH, BHYT,..);</p>\r\n<p>&ndash; Được thưởng c&aacute;c ng&agrave;y lễ, tết, du lịch,</p>\r\n<p>&ndash; Được đ&agrave;o tạo v&agrave; c&oacute; nhiều cơ hội ph&aacute;t triển.</p>\r\n<p>&ndash; Được l&agrave;m trong m&ocirc;i trường l&agrave;m việc chuy&ecirc;n nghiệp, năng động.</p>\r\n<p>5. Mức lương</p>\r\n<p>&ndash; Thoả thuận (căn cứ theo tr&igrave;nh độ/kinh nghiệm)</p>\r\n<p>Thời hạn nhận hồ sơ: Từ 24/06/2015 đến 15/07/2015</p>\r\n<p>Th&ocirc;ng tin chi tiết li&ecirc;n hệ:</p>\r\n<p>C&Ocirc;NG TY LUẬT THE LIGHT</p>\r\n<p>Địa chỉ: <a href=\"http://luatsuthudo.vn/gioi-thieu-chung\">C&ocirc;ng ty Luật The Light</a>, tầng 8 to&agrave; nh&agrave; CTM, số 299 đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, th&agrave;nh phố H&agrave; Nội<br />Điện thoại: 04.6328.6666 &ndash; 04.6682.6868<br />Mobi: 0932.83.11.88 (Luật sư Quang) &ndash; 0904.82.53.85 (Luật sư Hưng)<br />Email:&nbsp;<a href=\"mailto:luatthelight@luatsuthudo.vn\">luatthelight@luatsuthudo.vn</a>&nbsp;Website: <a href=\"http://luatsuthudo.vn/\">www://luatsuthudo.vn</a></p>','','','','vi',1,'2016-04-08 09:22:46','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(17,'article','Vai trò của luật sư trong các vụ án dân sự, kinh tế, hôn nhân gia đình.','vai-tro-cua-luat-su-trong-cac-vu-an-dan-su-kinh-te-hon-nhan-gia-dinh','Tìm hiểu về vai trò của luật sư trong các vụ án dân sự, kinh tế, hôn nhân gia đình.','<p style=\"text-align: justify;\">Căn cứ điều 63 - Bộ luật Tố tụng D&acirc;n sự qui định về quyền năng của <a href=\"http://luatsuthudo.vn/luat-su-gioi\">luật sư</a> trong c&aacute;c vụ <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/an-dan-su\">&aacute;n d&acirc;n sự</a>, thể hiện như sau:</p>\r\n<ul>\r\n<li style=\"text-align: justify;\">Luật sư c&oacute; thể bảo vệ quyền v&agrave; lợi &iacute;ch hợp ph&aacute;p của đương sự v&agrave; của nhiều đương sự trong c&ugrave;ng một vụ &aacute;n nếu quyền v&agrave; lợi &iacute;ch hợp ph&aacute;p của họ kh&ocirc;ng đối lập nhau.</li>\r\n<li style=\"text-align: justify;\">Tham gia tố tụng từ khi khởi kiện hoặc bất cứ giai đoạn n&agrave;o trong giai đoạn tố tụng d&acirc;n sự, được tham gia phi&ecirc;n t&ograve;a Gi&aacute;m đốc thẩm, T&aacute;i thẩm nếu T&ograve;a &aacute;n thấy cần thiết.</li>\r\n<li style=\"text-align: justify;\">X&aacute;c minh thu thập chứng cứ v&agrave; cung cấp chứng cứ cho t&ograve;a &aacute;n, nghi&ecirc;n cứu hồ sơ vụ &aacute;n v&agrave; được ghi ch&eacute;p sao chụp những t&agrave;i liệu cần thiết c&oacute; trong hồ sơ vụ &aacute;n.</li>\r\n<li style=\"text-align: justify;\">Tham gia h&ograve;a giải, tham gia phi&ecirc;n t&ograve;a hoặc c&oacute; văn bản bảo vệ quyền v&agrave; lợi &iacute;ch hợp ph&aacute;p của đương sự.<br />Thay mặt đương sự y&ecirc;u cầu thay đổi người tiến h&agrave;nh tố tụng, người tham gia tố tụng kh&aacute;c theo qui định của Bộ luật Tố tụng D&acirc;n sự.</li>\r\n<li style=\"text-align: justify;\">Gi&uacute;p đỡ đương sự về mặt ph&aacute;p l&yacute; li&ecirc;n quan đến việc bảo vệ quyền v&agrave; lợi &iacute;ch hợp ph&aacute;p của họ.<br />Thực hiện c&aacute;c quyền tranh luận tại phi&ecirc;n t&ograve;a.</li>\r\n<li style=\"text-align: justify;\">Căn cứ điều 5, 28, 29, 30 của Luật luật sư th&igrave; luật sư được <a href=\"http://luatsuthudo.vn/tu-van-phap-luat\" data-cke-saved-href=\"http://luatsuthudo.vn/tu-van-phap-luat.htm\">tư vấn ph&aacute;p luật</a> trong tất cả c&aacute;c lĩnh vực ph&aacute;p luật, gi&uacute;p kh&aacute;ch h&agrave;ng soạn thảo c&aacute;c giấy tờ li&ecirc;n quan đến việc thực hiện quyền, nghĩa vụ của họ.</li>\r\n<li style=\"text-align: justify;\">Đại diện cho kh&aacute;ch h&agrave;ng giải quyết c&aacute;c c&ocirc;ng việc m&agrave; luật sư đ&atilde; nhận theo nội dung hợp đồng.</li>\r\n<li style=\"text-align: justify;\">Gi&uacute;p kh&aacute;ch h&agrave;ng thực hiện c&ocirc;ng việc li&ecirc;n quan đến thủ tục h&agrave;nh ch&iacute;nh, gi&uacute;p đỡ trong việc h&ograve;a giải, khiếu nại, dịch thuật, x&aacute;c nhận giấy tờ, c&aacute;c giao dịch v&agrave; gi&uacute;p đỡ kh&aacute;ch h&agrave;ng thực hiện c&ocirc;ng việc kh&aacute;c theo qui định của ph&aacute;p luật.</li>\r\n<li style=\"text-align: justify;\">Khi đại diện cho kh&aacute;ch h&agrave;ng luật sư c&oacute; quyền v&agrave; nghĩa vụ theo ph&aacute;p luật c&oacute; li&ecirc;n quan.</li>\r\n<li style=\"text-align: justify;\">Sử dụng c&aacute;c biện ph&aacute;p hợp ph&aacute;p để bảo vệ tốt nhất quyền, lợi &iacute;ch hợp ph&aacute;p của kh&aacute;ch h&agrave;ng.</li>\r\n<li style=\"text-align: justify;\">Căn cứ điều 37 của Luật Khiếu nại tố c&aacute;o th&igrave; trong những trường hợp khiếu nại nhờ luật sư gi&uacute;p đỡ về ph&aacute;p luật th&igrave; luật sư c&oacute; quyền tham gia trong qu&aacute; tr&igrave;nh giải quyết khiếu nại.</li>\r\n<li style=\"text-align: justify;\">Căn cứ theo khoản 2 điều 9 Luật Luật sư &ldquo;Nghi&ecirc;m cấm cơ quan, tổ chức, c&aacute; nh&acirc;n c&oacute; h&agrave;nh vi cản trở hoạt động h&agrave;nh nghề của luật sư&rdquo;.</li>\r\n</ul>','','','','vi',1,'2016-04-08 13:44:19','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(19,'article','Hỏi đáp pháp luật về quan hệ cùng giới bị cưỡng ép','hoi-dap-phap-luat-ve-quan-he-cung-gioi-bi-cuong-ep','Tôi có người bà con 25 tuổi bị thằng 17 tuổi bỏ thuốc mà phải qua đêm với nó, hai người đều là đàn ông, nay tôi muốn kiện nó như','<p style=\"text-align: justify;\"><strong>Hỏi:</strong></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">T&ocirc;i c&oacute; người b&agrave; con 25 tuổi bị thằng 17 tuổi bỏ thuốc m&agrave; phải qua đ&ecirc;m với n&oacute;, hai người đều l&agrave; đ&agrave;n &ocirc;ng, nay t&ocirc;i muốn kiện n&oacute; nhưng t&ocirc;i sợ người b&agrave; con của t&ocirc;i cũng bị tội v&igrave; qua đ&ecirc;m với người dưới 18 tuổi. Xin cho t&ocirc;i hỏi trong trường hợp n&agrave;y người b&agrave; con của t&ocirc;i l&agrave; người bị hại c&oacute; tội hay kh&ocirc;ng vậy luật sư?</span></p>\r\n<p style=\"text-align: justify;\"><strong><span class=\"im\">Trả lời:</span></strong></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Về c&acirc;u hỏi của bạn, \"<a href=\"http://luatsuthudo.vn/dich-vu/luat-su-tu-van\">Tư Vấn Lu&acirc;t sử Thủ Đ&ocirc;</a>\" tư vấn như sau:</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">H&agrave;nh vi n&agrave;y c&oacute; dấu hiệu của tội \"Hiếp d&acirc;m\" quy định tại điều 111 Bộ luật h&igrave;nh sự.&nbsp;&nbsp;</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Theo quy định tại&nbsp;<strong>Khoản 1, Điều 111. Tội Hiếp d&acirc;m -&nbsp; Bộ luật h&igrave;nh sự được sửa đổi bổ sung năm 2009&nbsp;</strong>th&igrave;:</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">&ldquo;<em>Người n&agrave;o d&ugrave;ng vũ lực, đe dọa d&ugrave;ng vũ lực hoặc lợi dụng t&igrave;nh trạng kh&ocirc;ng thể tự vệ được của nạn nh&acirc;n hoặc thủ đoạn kh&aacute;c&nbsp;<strong>giao cấu với nạn nh&acirc;n tr&aacute;i với &yacute; muốn của họ</strong>, th&igrave; bị phạt t&ugrave; từ 2 đến 7 năm</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Tuy nhi&ecirc;n, theo&nbsp;<strong>Từ điển tiếng Việt của Nh&agrave; xuất bản từ điển B&aacute;ch khoa năm 1998,</strong>&nbsp;kh&aacute;i niệm &ldquo;<strong>giao cấu&rdquo;</strong>&nbsp;được hiểu l&agrave; sự giao tiếp của bộ phận sinh dục của giống đực với bộ phận sinh dục của giống c&aacute;i.&nbsp;</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Thực tiễn x&eacute;t xử, cũng chưa c&oacute; trường hợp n&agrave;o truy cứu tr&aacute;ch nhiệm trong trường hợp nam giới hiếp d&acirc;m nam giới.</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Người bị hại trong trường hợp n&agrave;y cũng kh&ocirc;ng phải đối tượng của tội \"Giao cấu với trẻ em\" hay \"Hiếp d&acirc;m trẻ em\".</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">Tuy nhi&ecirc;n nếu nhận thấy bị x&uacute;c phạm nghi&ecirc;m trọng về danh dự nh&acirc;n phẩm, người b&agrave; con của bạn c&oacute; thể l&agrave;m đơn tố c&aacute;o h&agrave;nh vi của người thanh ni&ecirc;n 17 tuổi kia gửi ra cơ quan c&ocirc;ng an nơi người thanh ni&ecirc;n cư tr&uacute; để y&ecirc;u cầu giải quyết.</span></p>\r\n\r\n<dl id=\"attachment_254\" class=\"wp-caption aligncenter\" style=\"width: 550px;\">\r\n<a href=\"http://beta.luatsuthudo.vn/wp-content/uploads/2015/08/hiep-dam.jpg\"><img class=\"size-full wp-image-254\" src=\"http://beta.luatsuthudo.vn/wp-content/uploads/2015/08/hiep-dam.jpg\" alt=\"Hiếp d&acirc;m\" width=\"550\" height=\"300\" /></a>\r\n<dd class=\"wp-caption-dd\">H&igrave;nh chỉ mang t&iacute;nh chất minh họa</dd>\r\n</dl>\r\n\r\n<p style=\"text-align: justify;\"><span class=\"im\">H&agrave;nh vi của người thanh ni&ecirc;n t&ugrave;y theo mức độ c&oacute; thể bị xử phạt h&agrave;nh ch&iacute;nh hoặc bị khởi tố theo quy định tại điều sau:</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><strong>Điều 121. Tội l&agrave;m nhục người kh&aacute;c &ndash; Bộ luật h&igrave;nh sự sửa đổi bổ sung năm 2009</strong></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>1. Người n&agrave;o x&uacute;c phạm nghi&ecirc;m trọng nh&acirc;n phẩm, danh dự của người kh&aacute;c, th&igrave; bị phạt cảnh c&aacute;o, cải tạo kh&ocirc;ng giam giữ đến hai năm hoặc phạt t&ugrave; từ ba th&aacute;ng đến hai năm.</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>2. Phạm tội thuộc một trong c&aacute;c trường hợp sau đ&acirc;y, th&igrave; bị phạt t&ugrave; từ một năm đến ba năm:</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>a) Phạm tội nhiều lần;</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>b) Đối với nhiều người;</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>c) Lợi dụng chức vụ, quyền hạn;</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>d) Đối với người thi h&agrave;nh c&ocirc;ng vụ;</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>đ) Đối với người dạy dỗ, nu&ocirc;i dưỡng, chăm s&oacute;c, chữa bệnh cho m&igrave;nh.</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\"><em>3. Người phạm tội c&ograve;n c&oacute; thể bị cấm đảm nhiệm chức vụ, cấm h&agrave;nh nghề hoặc l&agrave;m c&ocirc;ng việc nhất định từ một năm đến năm năm.</em></span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">H&agrave;nh vi của người b&agrave; con của bạn trong trường hợp n&agrave;y kh&ocirc;ng vi phạm ph&aacute;p luật.</span></p>\r\n<p style=\"text-align: justify;\"><span class=\"im\">C&aacute;c <a href=\"http://luatsuthudo.vn/luat-su-hinh-su\" data-cke-saved-href=\"http://luatsuthudo.vn/luat-su-hinh-su.htm\">luật sư h&igrave;nh sự</a> thuộc c&ocirc;ng ty luật The Light sẽ tư vấn hổ trợ cho bạn tốt nhất trong mọi trường hợp về ph&aacute;p luật. Ngo&agrave;i về luật h&igrave;nh sự, c&ocirc;ng ty luật The Light c&ograve;n cung cấp c&aacute;c dịch vụ <a href=\"http://luatsuthudo.vn/tu-van-phap-luat\" data-cke-saved-href=\"http://luatsuthudo.vn/tu-van-phap-luat.htm\">tư vấn ph&aacute;p l&yacute;</a>, mua b&aacute;n, <a href=\"http://luatsuthudo.vn/thanh-lap-doanh-nghiep\" data-cke-saved-href=\"http://luatsuthudo.vn/thanh-lap-doanh-nghiep.htm\">th&agrave;nh lập doanh nghiệp</a>,....</span></p>','','','','vi',1,'2016-04-08 13:53:24','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(20,'article','Chuyển tiền mua nhà nhưng người bán nhà đã chết trước khi ký hợp đồng','chuyen-tien-mua-nha-nhung-nguoi-ban-nha-da-chet-truoc-khi-ky-hop-dong','Chồng tôi có chuyển tiền đặt cọc mua nhà (500 triệu) cho bác Hòa nhưng chưa kịp làm giấy thoả thuận hay hợp đồng (vì chồng tôi đ','<p style=\"text-align: justify;\"><strong>Hỏi</strong></p>\r\n<p style=\"text-align: justify;\">Chồng t&ocirc;i c&oacute; chuyển tiền đặt cọc mua nh&agrave; (500 triệu) cho b&aacute;c H&ograve;a nhưng chưa kịp l&agrave;m giấy thoả thuận hay hợp đồng (v&igrave; chồng t&ocirc;i đang đi c&ocirc;ng t&aacute;c xa m&agrave; b&aacute;c ấy l&agrave; h&agrave;ng x&oacute;m th&acirc;n quen đang cần tiền gấp giải quyết việc ri&ecirc;ng, hẹn mấy h&ocirc;m nữa về th&igrave; l&agrave;m hợp đồng lu&ocirc;n). Nhưng tiếc thay, sau 3 h&ocirc;m th&igrave; b&aacute;c ấy l&ecirc;n tăng x&ocirc;ng v&agrave; mất đột ngột. Xin hỏi, b&aacute;c g&aacute;i v&agrave; con c&aacute;i b&aacute;c ấy c&oacute; nghĩa vụ trả lại cho chồng t&ocirc;i số tiền ấy như thế n&agrave;o. Ch&uacute;ng t&ocirc;i chỉ c&oacute; bằng chứng l&agrave; giấy chuyển tiền mang t&ecirc;n b&aacute;c ấy, ng&acirc;n h&agrave;ng cũng c&oacute; x&aacute;c nhận. Giữa chồng t&ocirc;i v&agrave; b&aacute;c ấy c&oacute; thương lượng qua lại vấn đề gi&aacute; cả v&agrave; tiền bạc bằng điện thoại điện thoại mất hết tin nhắn cũ. Sau thời gian tang lễ đ&atilde; 4 th&aacute;ng nhưng gia đ&igrave;nh họ lại trốn tr&aacute;nh gặp mặt chồng t&ocirc;i, vợ b&aacute;c ấy n&oacute;i kh&ocirc;ng biết g&igrave; hết. Vợ chồng t&ocirc;i phải l&agrave;m thế n&agrave;o? Mong c&aacute;c Luật sư C&ocirc;ng ty Luật The Light tư vấn gi&uacute;p. Xin cảm ơn rất nhiều!</p>\r\n<p style=\"text-align: justify;\"><strong>Trả lời:</strong></p>\r\n<p style=\"text-align: justify;\"><a href=\"http://luatsuthudo.vn/\">Văn ph&ograve;ng luật sư</a> - C&ocirc;ng ty luật The Light gồm những <a href=\"http://luatsuthudo.vn/luat-su-gioi\">luật sư giỏi</a> chuy&ecirc;n m&ocirc;n, gi&agrave;u kinh nghiệm sẽ tư vấn, giải đ&aacute;p như sau:</p>\r\n<p style=\"text-align: justify;\">Mặc d&ugrave; giữa chồng bạn v&agrave; b&aacute;c H&ograve;a đ&atilde; thỏa thuận qua lại về việc mua b&aacute;n nh&agrave; nhưng chưa k&yacute; kết bất kỳ văn bản, giấy tờ n&agrave;o, đồng thời bạn cũng kh&ocirc;ng đưa ra được bằng chứng n&agrave;o về việc mua b&aacute;n n&agrave;y n&ecirc;n giữa hai người chưa thể xem l&agrave; đ&atilde; giao kết hợp đồng mua b&aacute;n. Vợ v&agrave; con trai b&aacute;c H&ograve;a kh&ocirc;ng c&oacute; nghĩa vụ thực hiện tiếp thỏa thuận mua b&aacute;n nh&agrave; với bạn.</p>\r\n<p style=\"text-align: justify;\">Về số tiền m&agrave; chồng bạn đ&atilde; chuyển cho b&aacute;c H&ograve;a, c&oacute; giấy chuyển tiền v&agrave; x&aacute;c nhận của Ng&acirc;n h&agrave;ng: Vợ chồng bạn c&oacute; thể xuất tr&igrave;nh c&aacute;c chứng cứ n&agrave;y để y&ecirc;u cầu những người thừa kế của b&aacute;c H&ograve;a thực hiện nghĩa vụ của b&aacute;c H&ograve;a để lại theo quy định tại Điều 637 Bộ luật d&acirc;n sự như sau:</p>\r\n<p style=\"text-align: justify;\">-&nbsp;Những người hưởng thừa kế c&oacute; tr&aacute;ch nhiệm thực hiện nghĩa vụ t&agrave;i sản trong phạm vi di sản do người chết để lại, trừ trường hợp c&oacute; thỏa thuận kh&aacute;c.</p>\r\n<p style=\"text-align: justify;\">- Trong trường hợp di sản chưa được chia th&igrave; nghĩa vụ t&agrave;i sản do người chết để lại được người quản l&yacute; di sản thực hiện theo thỏa thuận của những người thừa kế.</p>\r\n<p style=\"text-align: justify;\">- Trong trường hợp di sản đ&atilde; được chia th&igrave; mỗi người thừa kế thực hiện nghĩa vụ t&agrave;i sản do người chết để lại tương ứng nhưng kh&ocirc;ng vượt qu&aacute; phần t&agrave;i sản m&agrave; m&igrave;nh đ&atilde; nhận, trừ trường hợp c&oacute; thỏa thuận kh&aacute;c.</p>\r\n<p style=\"text-align: justify;\">- Trong trường hợp Nh&agrave; nước, cơ quan, tổ chức hưởng di sản theo di ch&uacute;c th&igrave; cũng phải thực hiện nghĩa vụ t&agrave;i sản do người chết để lại như người thừa kế l&agrave; c&aacute; nh&acirc;n.</p>\r\n<p style=\"text-align: justify;\">Như vậy, những người thừa kế của b&aacute;c H&ograve;a (H&agrave;ng thừa kế thứ nhất gồm: vợ, chồng, cha đẻ, mẹ đẻ, cha nu&ocirc;i, mẹ nu&ocirc;i, con đẻ, con nu&ocirc;i của người chết-điểm a Khoản 1 Điều 676 Bộ luật d&acirc;n sự) c&oacute; nghĩa vụ trả lại số tiền m&agrave; b&aacute;c H&ograve;a đ&atilde; nhận của vợ chồng bạn trong phạm vi di sản do b&aacute;c H&ograve;a để lại.</p>\r\n<p style=\"text-align: justify;\">Trong trường hợp kh&ocirc;ng thể thương lượng, thỏa thuận được th&igrave; vợ chồng bạn c&oacute; quyền khởi kiện tới t&ograve;a &aacute;n c&oacute; thẩm quyền để được bảo vệ quyền v&agrave; lợi &iacute;ch hợp ph&aacute;p của m&igrave;nh.&nbsp;Khi khởi kiện, bạn phải l&agrave;m đơn khởi kiện.&nbsp;Đơn khởi kiện phải c&oacute; c&aacute;c nội dung ch&iacute;nh theo quy định tại Điều 164 Bộ luật tố tụng d&acirc;n sự:</p>\r\n<p style=\"text-align: justify;\">- Ng&agrave;y, th&aacute;ng, năm l&agrave;m đơn khởi kiện;</p>\r\n<p style=\"text-align: justify;\">- T&ecirc;n T&ograve;a &aacute;n nhận đơn khởi kiện;</p>\r\n<p style=\"text-align: justify;\">- T&ecirc;n, địa chỉ của người khởi kiện;</p>\r\n<p style=\"text-align: justify;\">- T&ecirc;n, địa chỉ của người c&oacute; quyền v&agrave; lợi &iacute;ch được bảo vệ, nếu c&oacute;;</p>\r\n<p style=\"text-align: justify;\">- T&ecirc;n, địa chỉ của người bị kiện;</p>\r\n<p style=\"text-align: justify;\">- T&ecirc;n, địa chỉ của người c&oacute; quyền lợi, nghĩa vụ li&ecirc;n quan, nếu c&oacute;;</p>\r\n<p style=\"text-align: justify;\">- Những vấn đề cụ thể y&ecirc;u cầu T&ograve;a &aacute;n giải quyết đối với bị đơn, người c&oacute; quyền lợi, nghĩa vụ li&ecirc;n quan;</p>\r\n<p style=\"text-align: justify;\">- Họ, t&ecirc;n, địa chỉ của người l&agrave;m chứng, nếu c&oacute;.</p>\r\n<p style=\"text-align: justify;\">K&egrave;m theo đơn khởi kiện phải c&oacute; c&aacute;c t&agrave;i liệu, chứng cứ chứng minh cho y&ecirc;u cầu của người khởi kiện l&agrave; c&oacute; căn cứ v&agrave; hợp ph&aacute;p.</p>','','','','vi',1,'2016-04-08 13:56:01','2016-04-11 01:06:25','2016-04-10 20:49:08',0),(26,'announcement','Tuyển dụng vị trí chuyên viên phòng Đầu tư và Doanh nghiệp','tuyen-dung-vi-tri-chuyen-vien-phong-dau-tu-va-doanh-nghiep','Công ty Luật The Light - Đoàn Luật sư thành phố Hà Nội tuyển dụng vị trí chuyên viên phòng Đầu tư và Doanh nghiệp','<p style=\"text-align: center;\"><strong>TH&Ocirc;NG B&Aacute;O TUYỂN DỤNG</strong></p>\r\n<p style=\"text-align: center;\"><strong><em>C&ocirc;ng ty Luật The Light - Đo&agrave;n Luật sư th&agrave;nh phố H&agrave; Nội tuyển dụng c&aacute;c vị tr&iacute; sau</em></strong></p>\r\n<ul>\r\n<li><strong>Vị tr&iacute; tuyển dụng: </strong>Chuy&ecirc;n vi&ecirc;n ph&ograve;ng Đầu tư v&agrave; Doanh nghiệp</li>\r\n<li><strong>Số lượng: </strong>02</li>\r\n<li><strong>M&ocirc; tả c&ocirc;ng việc:</strong>&nbsp;Tư vấn v&agrave; hỗ trợ kh&aacute;ch h&agrave;ng trong c&aacute;c lĩnh vực <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/tu-van-luat-doanh-nghiep\">doanh nghiệp</a>, đầu tư, kinh doanh, thương mại. Chi tiết về c&ocirc;ng việc sẽ được trao đổi cụ thể với luật sư điều h&agrave;nh khi phỏng vấn.</li>\r\n<li><strong>Y&ecirc;u cầu:</strong></li>\r\n</ul>\r\n<ul style=\"text-align: justify;\">\r\n<li>Tốt nghiệp Đại học chuy&ecirc;n ng&agrave;nh Luật, kinh tế&hellip; Ưu ti&ecirc;n du học sinh.</li>\r\n<li>C&oacute; &iacute;t nhất 02 năm kinh nghiệm l&agrave;m việc trong lĩnh vực đầu tư trong nước v&agrave; <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/thu-tuc-dau-tu-nuoc-ngoai\">đầu tư ra nước ngo&agrave;i</a>, doanh nghiệp;</li>\r\n<li>Kỹ năng giao tiếp, đ&agrave;m ph&aacute;n tốt;</li>\r\n<li>Ưu ti&ecirc;n ứng vi&ecirc;n c&oacute; tr&igrave;nh độ ngoại ngữ tốt (Anh, H&agrave;n, Nhật&hellip;);</li>\r\n<li>C&oacute; khả năng nghi&ecirc;n cứu độc lập, khả năng l&agrave;m việc nh&oacute;m tốt;</li>\r\n<li>Nhanh nhẹn, chủ động trong c&ocirc;ng việc, c&oacute; tinh thần tập thể cao.</li>\r\n<li><strong>Quyền lợi</strong></li>\r\n</ul>\r\n<ul style=\"text-align: justify;\">\r\n<li>Được hưởng đầy đủ c&aacute;c chế độ của người lao động (BHXH, BHYT,..);</li>\r\n<li>Được thưởng c&aacute;c ng&agrave;y lễ, tết, du lịch;</li>\r\n<li>Được đ&agrave;o tạo v&agrave; c&oacute; nhiều cơ hội ph&aacute;t triển;</li>\r\n<li>Được l&agrave;m trong m&ocirc;i trường l&agrave;m việc chuy&ecirc;n nghiệp, năng động.</li>\r\n<li><strong>Mức lương:&nbsp;</strong>Thoả thuận (căn cứ theo tr&igrave;nh độ/kinh nghiệm)<strong>&nbsp;</strong></li>\r\n</ul>\r\n<p style=\"text-align: justify;\"><strong>Thời hạn nhận hồ sơ:</strong> Từ 29/09/2015 đến 29/10/2015</p>\r\n<p style=\"text-align: justify;\"><strong><em>Th&ocirc;ng tin chi tiết li&ecirc;n hệ:</em></strong></p>\r\n<p style=\"text-align: justify;\">C&Ocirc;NG TY LUẬT THE LIGHT<br />Địa chỉ: Tầng 8 to&agrave; nh&agrave; CTM, số 299 đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, th&agrave;nh phố H&agrave; Nội<br />Điện thoại: 04.6328.6666 - 04.6682.6868<br />Mobi: 0973 579 690 (Luật sư Yến)<br />Email:&nbsp;<a href=\"mailto:luatthelight@luatsuthudo.vn\">luatthelight@luatsuthudo.vn</a><br />Website: <a href=\"http://luatsuthudo.vn\">www://luatsuthudo.vn</a></p>','','','','vi',1,'2016-04-10 19:53:15','2016-04-11 17:52:52','2016-04-10 20:49:08',0),(28,'service','Luật sư tư vấn thành lập doanh nghiệp','luat-su-tu-van-thanh-lap-doanh-nghiep','Thành lập doanh nghiệp là bước khởi đầu cho hoạt động kinh doanh của mỗi doanh nhân. Công ty Luật The Light đảm bảo và tin tưởng','<p><em><a href=\"http://luatsuthudo.vn/thanh-lap-doanh-nghiep\">Th&agrave;nh lập doanh nghiệp</a> l&agrave; bước khởi đầu cho hoạt động kinh doanh của mỗi doanh nh&acirc;n. C&ocirc;ng ty Luật The Light đảm bảo v&agrave; tin tưởng rằng sẽ l&agrave; nh&agrave; <a href=\"http://luatsuthudo.vn/tu-van-phap-luat\">tư vấn ph&aacute;p luật</a> chuy&ecirc;n nghiệp gi&uacute;p doanh nh&acirc;n v&agrave; doanh nghiệp c&oacute; một sự khởi đầu ho&agrave;n hảo, bền vững về mặt ph&aacute;p l&yacute; ngay bước đầu đặt ch&acirc;n v&agrave;o thương trường.</em></p>\r\n<p><strong><em>Hoạt động tư vấn doanh nghiệp dựa tr&ecirc;n tiến tr&igrave;nh hoạt động cụ thể như sau:</em></strong></p>\r\n<ul>\r\n<li>Tư vấn lựa chọn loại h&igrave;nh doanh nghiệp ph&ugrave; hợp với mục đ&iacute;ch, chiến lược kinh doanh, m&ocirc; h&igrave;nh kinh doanh như: c&ocirc;ng ty cổ phần, c&ocirc;ng ty tr&aacute;ch nhiệm hữu hạn, doanh nghiệp tư nh&acirc;n, c&ocirc;ng ty hợp danh&hellip;</li>\r\n<li>Tư vấn c&aacute;c vấn đề về vốn: lựa chọn mức vốn điều lệ ph&ugrave; hợp, vốn ph&aacute;p định cho doanh nghiệp, mức thuế li&ecirc;n quan đến vốn của doanh nghiệp;</li>\r\n<li>Tư vấn lựa chọn ng&agrave;nh nghề kinh doanh ph&ugrave; hợp với chiến lược ph&aacute;t triển ban đầu của doanh nghiệp, đặc biệt l&agrave; c&aacute;c ng&agrave;nh nghề kinh doanh c&oacute; điều kiện về vốn, chứng chỉ h&agrave;nh nghề&hellip;.;</li>\r\n<li>Tư vấn lựa chọn t&ecirc;n cho doanh nghiệp ph&ugrave; hợp với mục đ&iacute;ch kinh doanh;</li>\r\n<li>Tư vấn c&aacute;c vấn đề li&ecirc;n quan đến điều kiện về trụ sở của doanh nghiệp cũng như c&aacute;c yếu tố t&aacute;c động về trụ sở doanh nghiệp trong qu&aacute; tr&igrave;nh hoạt động như: quản l&yacute; thuế, ph&aacute;t h&agrave;nh h&oacute;a đơn;</li>\r\n<li>Tư vấn về lựa chọn m&ocirc; h&igrave;nh quản l&yacute; của doanh nghiệp, chọn chức danh người đại diện theo ph&aacute;p luật, phương thức hoạt động v&agrave; điều h&agrave;nh;</li>\r\n<li>Tư vấn tổng thể c&aacute;c vấn đề ph&aacute;t sinh sau thủ tục th&agrave;nh lập doanh nghiệp: nộp thuế, k&ecirc; khai thuế, ph&aacute;t h&agrave;nh h&oacute;a đơn, tư vấn ph&aacute;p luật lao động trong doanh nghiệp, xin c&aacute;c giấy ph&eacute;p hoạt động sau đăng k&yacute; kinh doanh của doanh nghiệp;</li>\r\n<li>Dịch vụ ph&aacute;p l&yacute; cụ thể kh&aacute;c c&oacute; li&ecirc;n quan đến từng lĩnh vực hoạt động của <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/tu-van-luat-doanh-nghiep\">doanh nghiệp</a> ./.</li>\r\n</ul>','','','','vi',1,'2016-04-11 00:21:29','2016-04-11 00:34:22','2016-04-13 00:30:00',0),(29,'consulting','Tại sao phải bảo vệ quyền sở hữu trí tuệ','tai-sao-phai-bao-ve-quyen-so-huu-tri-tue','Hiện nay, người ta ngày càng quan tâm tới các vấn đề sở hữu trí tuệ. Nhưng đáng tiếc là vấn đề này lại thường xuyên được đề cập ','<p style=\"text-align: justify;\">Hiện nay, người ta ng&agrave;y c&agrave;ng quan t&acirc;m tới c&aacute;c vấn đề <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/tu-van-so-huu-tri-tue\" data-cke-saved-href=\"http://luatsuthudo.vn/tin-tuc/tu-van-so-huu-tri-tue\">sở hữu tr&iacute; tuệ</a>. Nhưng đ&aacute;ng tiếc l&agrave; vấn đề n&agrave;y lại thường xuy&ecirc;n được đề cập theo chiều hướng nhấn mạnh đến những điều g&acirc;y tranh c&atilde;i v&agrave; những tranh luận tr&aacute;i ngược nhau. Thực ra c&oacute; rất nhiều nội dung về bảo vệ sở hữu tr&iacute; tuệ m&agrave; mọi người c&oacute; thể nhất tr&iacute; được với nhau.</p>\r\n<h2 style=\"text-align: justify;\">Tại sao bảo vệ quyền sở hữu tr&iacute; tuệ lại quan trong</h2>\r\n<p style=\"text-align: justify;\">Để hiểu đầy đủ hơn về vấn đề n&agrave;y, ch&uacute;ng ta cần d&agrave;nh một ch&uacute;t thời gian xem x&eacute;t qu&aacute; tr&igrave;nh ph&aacute;t triển của quyền sở hữu tr&iacute; tuệ (IPR) v&agrave; vai tr&ograve; của IPR trong việc đạt được những những mục ti&ecirc;u chung. Sau khi xem x&eacute;t, ch&uacute;ng ta đi tới một kết luận rằng việc bảo vệ sở hữu tr&iacute; tuệ đ&oacute;ng một vai tr&ograve; sống c&ograve;n trong qu&aacute; tr&igrave;nh ph&aacute;t triển kinh tế, văn h&oacute;a, x&atilde; hội. Nhưng chỉ bảo vệ quyền sở hữu tr&iacute; tuệ kh&ocirc;ng th&ocirc;i sẽ kh&ocirc;ng thể c&oacute; được những ph&aacute;t triển về kinh tế, văn h&oacute;a, x&atilde; hội. Nhưng một quốc gia kh&oacute; c&oacute; thể đạt được những mục ti&ecirc;u ph&aacute;t triển nếu kh&ocirc;ng c&oacute; sự bảo vệ n&agrave;y.</p>\r\n<h3 style=\"text-align: justify;\">Bản quyền v&agrave; văn h&oacute;a</h3>\r\n<p style=\"text-align: justify;\">Ch&uacute;ng ta c&oacute; thể ghi nhận kh&aacute;i niệm về &ldquo;bản quyền&rdquo; đ&atilde; c&oacute; từ thế kỷ 17 ở nước Anh với luật bảo vệ những t&aacute;c phẩm s&aacute;ng tạo của văn sỹ, nghệ sỹ, ca sỹ v&agrave; sau n&agrave;y l&agrave; c&aacute;c nh&agrave; l&agrave;m phim v&agrave; chuy&ecirc;n gia viết phần mềm. Kh&aacute;i niệm n&agrave;y thậm ch&iacute; c&ograve;n được trang trọng ghi nhận trong Hiến ph&aacute;p Hoa Kỳ tại Điều I, Mục 8, Khoản 8 &ldquo;Quốc hội c&oacute; quyền &hellip; nhằm th&uacute;c đẩy tiến bộ khoa học v&agrave; nghệ thuật bằng c&aacute;ch đảm bảo quyền tối cao của t&aacute;c giả v&agrave; nh&agrave; ph&aacute;t minh trong một khoảng thời gian nhất định đối với những t&aacute;c phẩm v&agrave; ph&aacute;t minh của họ&rdquo;.</p>\r\n<p style=\"text-align: justify;\">&Yacute; tưởng cơ bản về bản quyền n&agrave;y rất đơn giản: C&aacute;c nghệ sỹ v&agrave; người s&aacute;ng t&aacute;c cần phải được hưởng th&agrave;nh quả lao động của m&igrave;nh trong một khoảng thời gian nhất định v&agrave; sau đ&oacute; th&igrave; những th&agrave;nh quả n&agrave;y sẽ thuộc về to&agrave;n thể x&atilde; hội. X&atilde; hội được lợi bởi quy định n&agrave;y sẽ khuyến kh&iacute;ch s&aacute;ng tạo v&agrave; tạo ra những sản phẩm văn h&oacute;a phong ph&uacute; đa dạng cho mọi người. Thực chất th&igrave; ch&uacute;ng ta c&oacute; thể n&oacute;i rằng bảo hộ bản quyền l&agrave; điều cần thiết để đảm bảo sự s&aacute;ng tạo văn h&oacute;a trong x&atilde; hội.</p>\r\n<p style=\"text-align: justify;\">Nhưng nếu việc bảo hộ bản quyền l&agrave; quan trọng trong việc đạt được những th&agrave;nh quả văn h&oacute;a th&igrave; đương nhi&ecirc;n việc ăn cắp những sản phẩm được bảo hộ bản quyền - tức l&agrave; việc sao ch&eacute;p tr&aacute;i ph&eacute;p c&aacute;c sản phẩm văn h&oacute;a - l&agrave; mối nguy hại cho lĩnh vực s&aacute;ng t&aacute;c trong x&atilde; hội ch&uacute;ng ta. Nhiều tổ chức quốc tế như Ng&acirc;n h&agrave;ng Thế giới, Tổ chức Sở hữu Tr&iacute; tuệ Thế giới (WIPO) v&agrave; thậm ch&iacute; cả Tổ chức Văn h&oacute;a, Khoa học v&agrave; Gi&aacute;o dục của Li&ecirc;n Hợp Quốc (UNESCO) đều thừa nhận mối li&ecirc;n hệ n&agrave;y. Thực ra, nếu ch&uacute;ng ta truy cập trang web của UNESCO (http://www.unesco.org) th&igrave; ch&uacute;ng ta sẽ thấy cả một phần được d&agrave;nh cho vấn đề bản quyền v&agrave; một danh s&aacute;ch c&aacute;c chương tr&igrave;nh v&agrave; ấn phẩm giải th&iacute;ch r&otilde; hơn cho ch&uacute;ng ta về lợi &iacute;ch của bản quyền đối với những ch&iacute;nh s&aacute;ch văn h&oacute;a, khoa học, gi&aacute;o dục v&agrave; gi&uacute;p ta c&oacute; những phương thức chống lại nạn ăn cắp bản quyền.</p>\r\n<p style=\"text-align: justify;\">Cho d&ugrave; gần đ&acirc;y b&aacute;o ch&iacute; n&oacute;i nhiều đến việc tải phim v&agrave; nhạc tr&ecirc;n mạng ở c&aacute;c nước ph&aacute;t triển như Hoa Kỳ, nhưng thực ra những vi phạm nghi&ecirc;m trọng phần lớn lại xảy ra ở c&aacute;c nước đang ph&aacute;t triển. Nhiều giọng ca mới, nhiều t&aacute;c giả v&agrave; kịch bản phim đ&atilde; kh&ocirc;ng thể ra đời đơn giản chỉ v&igrave; c&aacute;c nghệ sỹ n&agrave;y kh&ocirc;ng c&oacute; đủ động lực để chấp nhận mạo hiểm. Họ biết rằng cho d&ugrave; họ c&oacute; sản xuất ra sản phẩm g&igrave; chăng nữa th&igrave; sản phẩm của họ ngay lập tức sẽ bị sao ch&eacute;p - ăn cắp - v&agrave; họ kh&ocirc;ng được cung cấp đủ tiền bạc để ph&aacute;t triển t&agrave;i năng của m&igrave;nh.</p>\r\n<p style=\"text-align: justify;\">Đ&acirc;y kh&ocirc;ng phải l&agrave; một lập luận trừu tượng: Việc ăn cắp bản quyền diễn ra ở tất cả c&aacute;c ch&acirc;u lục. Một v&iacute; dụ điển h&igrave;nh l&agrave; Hồng K&ocirc;ng, nơi ng&agrave;nh c&ocirc;ng nghiệp điện ảnh ph&aacute;t triển mạnh đ&atilde; bị ảnh hưởng gh&ecirc; gớm bởi nạn ăn cắp bản quyền đến nỗi một v&agrave;i năm trước đ&acirc;y người ta dự đo&aacute;n rằng Hồng K&ocirc;ng sẽ kh&ocirc;ng giữ được ng&agrave;nh c&ocirc;ng nghiệp điện ảnh nữa. Hiện nay, ng&agrave;nh c&ocirc;ng nghiệp n&agrave;y ở Hồng K&ocirc;ng đang khởi sắc trở lại v&agrave; kh&aacute;n giả khắp nơi tr&ecirc;n thế giới được thưởng thức những bộ phim mới rất hay do ch&iacute;nh quyền Hồng K&ocirc;ng đ&atilde; mạnh tay xử l&yacute; nạn ăn cắp bản quyền. C&aacute;c xưởng phim trong ng&agrave;nh c&ocirc;ng nghiệp điện ảnh của Băng-la-đ&eacute;t &ldquo;Dhaliwood&rdquo; đ&atilde; đ&igrave;nh c&ocirc;ng v&agrave;o th&aacute;ng 3 năm 2004 nhằm phản đối t&igrave;nh trạng ăn cắp bản quyền v&agrave; y&ecirc;u cầu ch&iacute;nh phủ phải h&agrave;nh động. Những tiến triển tương tự cũng đ&atilde; diễn ra trong ng&agrave;nh &acirc;m nhạc tr&ecirc;n thế giới. C&aacute;c nhạc sỹ &Ecirc;-ti-&ocirc;-pia đ&atilde; đ&igrave;nh c&ocirc;ng bảy th&aacute;ng liền v&agrave;o năm 2003 nhằm g&acirc;y &aacute;p lực đ&ograve;i ch&iacute;nh phủ phải c&oacute; những biện ph&aacute;p chống nạn ăn cắp bản quyền mạnh mẽ hơn. C&aacute;c nghệ sỹ n&agrave;y đều hiểu r&otilde; tầm quan trọng của việc bảo vệ những t&aacute;c phẩm của họ trước những kẻ x&acirc;m phạm bản quyền.</p>\r\n<h3 style=\"text-align: justify;\">Bằng s&aacute;ng chế v&agrave; sự đổi mới</h3>\r\n<p style=\"text-align: justify;\">Bằng s&aacute;ng chế bảo hộ rất nhiều c&aacute;c loại ph&aacute;t minh như kiểu d&aacute;ng c&ocirc;ng nghiệp, quy tr&igrave;nh sản xuất, sản phẩm c&ocirc;ng nghệ cao, hợp chất ph&acirc;n tử. Bằng s&aacute;ng chế cũng được ghi nhận trong Hiến ph&aacute;p Hoa Kỳ giống như bản quyền. Hiến ph&aacute;p trao cho Quốc hội quyền th&uacute;c đẩy &ldquo;sự tiến bộ của khoa học v&agrave; nghệ thuật&rdquo; bằng c&aacute;ch cho c&aacute;c nh&agrave; ph&aacute;t minh được hưởng độc quyền tối cao trong một thời gian nhất định đối với những &ldquo;ph&aacute;t minh&rdquo; của họ.</p>\r\n<p style=\"text-align: justify;\">Kh&aacute;i niệm về bằng s&aacute;ng chế dựa tr&ecirc;n cơ sở thỏa hiệp c&oacute; đi, c&oacute; lại. Nh&agrave; ph&aacute;t minh hay s&aacute;ng chế c&oacute; độc quyền tối cao trong việc sử dụng ph&aacute;t minh của m&igrave;nh trong một thời gian nhất định. Để đổi lại, quy định của hầu hết c&aacute;c quốc gia đều y&ecirc;u cầu nh&agrave; ph&aacute;t minh c&ocirc;ng bố phương ph&aacute;p t&igrave;m ra ph&aacute;t minh để cho mọi người c&oacute; thể hiểu v&agrave; học hỏi được từ những ph&aacute;t minh n&agrave;y. Sau khi thời hạn bảo hộ ph&aacute;t minh hết hạn th&igrave; bất cứ ai cũng c&oacute; thể sử dụng hay b&aacute;n ph&aacute;t minh n&agrave;y. Nh&agrave; ph&aacute;t minh được khuyến kh&iacute;ch về mặt kinh tế để chấp nhận rủi ro v&agrave; s&aacute;ng tạo; x&atilde; hội nhận được lợi &iacute;ch của ph&aacute;t minh v&agrave; kiến thức của nh&agrave; ph&aacute;t minh được ứng dụng trong những lĩnh vực kh&aacute;c.</p>\r\n<p style=\"text-align: justify;\">Người Mỹ lu&ocirc;n tự h&agrave;o l&agrave; một d&acirc;n tộc c&oacute; nhiều nh&agrave; ph&aacute;t minh s&aacute;ng chế sẵn s&agrave;ng thử nghiệm những c&aacute;i mới trong cả ng&agrave;nh c&ocirc;ng nghiệp lẫn cả trong ch&iacute;nh trị. V&igrave; vậy, bằng s&aacute;ng chế l&agrave; một phần quan trọng trong lịch sử ph&aacute;t triển của Hoa Kỳ. Mặc d&ugrave; hầu hết học sinh Mỹ c&oacute; thể kh&ocirc;ng biết rằng bằng s&aacute;ng chế được đề cập tới trong Hiến ph&aacute;p nhưng nhiều học sinh biết qua c&aacute;c b&agrave;i học rằng một trong những bằng s&aacute;ng chế đầu ti&ecirc;n được cấp cho m&aacute;y tỉa hột b&ocirc;ng của Eli Whitney, chiếc m&aacute;y c&oacute; ảnh hưởng lớn tới sự ph&aacute;t triển sau n&agrave;y của Hoa Kỳ.</p>\r\n<p style=\"text-align: justify;\">Nếu những g&igrave; đ&atilde; diễn ra ở Mỹ l&agrave; đ&uacute;ng quy luật th&igrave; n&oacute; cũng sẽ đ&uacute;ng ở c&aacute;c quốc gia kh&aacute;c, kể cả ở những quốc gia đang ph&aacute;t triển. Việc bảo hộ chặt chẽ sở hữu tr&iacute; tuệ kh&ocirc;ng những chỉ th&uacute;c đẩy sức s&aacute;ng tạo m&agrave; c&ograve;n tạo ra niềm tin vững chắc v&agrave;o nền kinh tế đ&oacute;, đủ để thu h&uacute;t đầu tư nước ngo&agrave;i v&agrave; tăng cường chuyển giao c&ocirc;ng nghệ. Điều n&agrave;y đ&atilde; được chứng minh trong một số nghi&ecirc;n cứu về quan hệ giữa sở hữu tr&iacute; tuệ, đặc biệt l&agrave; bằng s&aacute;ng chế, với tốc độ ph&aacute;t triển. Chẳng hạn như một nghi&ecirc;n cứu đ&aacute;ng ch&uacute; &yacute; của B&aacute;o c&aacute;o Triển vọng Kinh tế To&agrave;n cầu năm 2002 của Ng&acirc;n h&agrave;ng Thế giới đ&atilde; ph&aacute;t hiện ra rằng &ldquo;d&ugrave; cho c&aacute;c quốc gia c&oacute; mức thu nhập kh&aacute;c nhau nhưng việc bảo hộ quyền sở hữu tr&iacute; tuệ lu&ocirc;n gắn liền với ph&aacute;t triển thương mại v&agrave; đầu tư nước ngo&agrave;i, nhờ đ&oacute; m&agrave; tốc độ tăng trưởng kinh tế đạt mức cao hơn&rdquo;. Một ấn bản kh&aacute;c năm 2002 của Ng&acirc;n h&agrave;ng Thế giới mang tựa đề &ldquo;Cẩm nang Ph&aacute;t triển, Thương mại v&agrave; WTO&rdquo; đ&atilde; ch&uacute; dẫn một số nghi&ecirc;n cứu tuy chưa đưa ra được những kết quả r&otilde; r&agrave;ng nhưng cũng đ&atilde; chỉ ra rằng việc bảo hộ mạnh mẽ bằng s&aacute;ng chế c&oacute; thể: 1) gia tăng thương mại to&agrave;n cầu; 2) thu h&uacute;t th&ecirc;m được đầu tư trực tiếp nước ngo&agrave;i; 3) tăng cường việc mua b&aacute;n c&ocirc;ng nghệ v&agrave; do đ&oacute; c&oacute; thể tăng năng lực sản xuất trong nước; 4) g&oacute;p phần th&uacute;c đẩy tốc độ tăng trưởng.</p>\r\n<p style=\"text-align: justify;\">Ng&agrave;y nay, Giooc-đa-ni c&oacute; thể l&agrave; một v&iacute; dụ điển h&igrave;nh cho những kết quả nghi&ecirc;n cứu tr&ecirc;n. Tại quốc gia n&agrave;y, việc gia tăng bảo hộ bằng s&aacute;ng chế đ&atilde; đem lại những lợi &iacute;ch kinh tế hữu h&igrave;nh (xem b&agrave;i &ldquo;Giooc-đa-ni hưởng lợi từ việc cải c&aacute;ch việc bảo hộ sở hữu tr&iacute; tuệ&rdquo;). Viện Sở hữu Tr&iacute; tuệ Quốc tế (IIPI) đ&atilde; c&ocirc;ng bố một b&aacute;o c&aacute;o đầy đủ v&agrave;o th&aacute;ng 8 năm 2004 nghi&ecirc;n cứu việc th&agrave;nh lập ng&agrave;nh c&ocirc;ng nghiệp c&ocirc;ng nghệ dược v&agrave; thuốc chữa bệnh từ c&acirc;y cỏ c&oacute; khả năng cạnh tranh to&agrave;n cầu của Giooc-đa-ni. B&aacute;o c&aacute;o ph&aacute;t hiện ra rằng &ldquo;Kinh tế Giooc-đa-ni đ&atilde; được hưởng lợi lớn từ việc bảo hộ sở hữu tr&iacute; tuệ tốt hơn trong thời gian gần đ&acirc;y&rdquo; theo như c&ocirc;ng bố của IIPI. B&aacute;o c&aacute;o nhấn mạnh hệ thống bảo vệ sở hữu tr&iacute; tuệ nghi&ecirc;m ngặt hơn, đặc biệt l&agrave; bảo vệ bằng s&aacute;ng chế, &ldquo;đ&atilde; tăng cường tập trung v&agrave;o những ph&aacute;t minh dựa tr&ecirc;n nghi&ecirc;n cứu cho c&aacute;c c&ocirc;ng ty dược phẩm của Giooc-đa-ni&rdquo;.</p>\r\n<p style=\"text-align: justify;\">Điều n&agrave;y đ&atilde; được thể hiện trong đ&oacute;ng g&oacute;p tăng đột biến của ng&agrave;nh chăm s&oacute;c y tế, từ 2,8% năm 1997 l&ecirc;n tới 3,5% năm 2001, v&agrave;o GDP của Giooc-đa-ni. Kể từ năm 1997 số lượng việc l&agrave;m trong c&aacute;c lĩnh vực y tế tăng th&ecirc;m 52%. B&aacute;o c&aacute;o cũng cho thấy &ldquo;ng&agrave;nh dược phẩm l&agrave; ng&agrave;nh lớn thứ hai ở Giooc-đa-ni v&agrave; từ năm 1999 tới 2002 lượng thuốc xuất khẩu của c&aacute;c c&ocirc;ng ty Giooc-đa-ni tăng th&ecirc;m 30%&rdquo;.</p>\r\n<h3 style=\"text-align: justify;\">Nh&atilde;n hiệu v&agrave; bảo vệ người ti&ecirc;u d&ugrave;ng</h3>\r\n<p style=\"text-align: justify;\">Nh&atilde;n hiệu l&agrave; một từ, cụm từ, k&yacute; hiệu, hay kiểu d&aacute;ng, hoặc sự kết hợp c&aacute;c từ, cụm từ, k&yacute; hiệu hay kiểu d&aacute;ng nhằm x&aacute;c định v&agrave; ph&acirc;n biệt nguồn gốc của h&agrave;ng h&oacute;a do một người sản xuất với h&agrave;ng h&oacute;a do những người kh&aacute;c sản xuất. V&igrave; vậy, nh&atilde;n hiệu x&aacute;c định được người sản xuất ra một mặt h&agrave;ng v&agrave; người ta d&ugrave;ng nh&atilde;n hiệu để biết được chất lượng của h&agrave;ng h&oacute;a. Nh&atilde;n hiệu cũng gi&uacute;p kh&aacute;ch h&agrave;ng biết địa điểm cung cấp sự trợ gi&uacute;p khi h&agrave;ng h&oacute;a kh&ocirc;ng đạt chất lượng. Một số loại h&igrave;nh nh&atilde;n hiệu đ&atilde; tồn tại tới v&agrave;i ng&agrave;n năm nay. Du kh&aacute;ch tới thăm Vạn L&yacute; Trường Th&agrave;nh ở Trung Quốc vẫn c&oacute; thể thấy dấu hiệu của người sản xuất để lại tr&ecirc;n một số những vi&ecirc;n gạch. Dấu hiệu n&agrave;y cho ph&eacute;p c&aacute;c ho&agrave;ng đế thời đ&oacute; y&ecirc;n t&acirc;m về mặt chất lượng v&agrave; trong trường hợp cần thiết th&igrave; c&oacute; thể quy kết được tr&aacute;ch nhiệm.</p>\r\n<p style=\"text-align: justify;\">Việc đảm bảo chất lượng v&agrave; quy kết được tr&aacute;ch nhiệm đ&atilde; ho&agrave;n to&agrave;n bị x&oacute;a sổ khi những kẻ l&agrave;m h&agrave;ng giả d&ugrave;ng nh&atilde;n hiệu v&agrave; đ&aacute;nh lừa kh&aacute;ch h&agrave;ng bằng những sản phẩm do bọn ch&uacute;ng sản xuất. Khi nghĩ tới h&agrave;ng giả, nhiều người c&oacute; thể nghĩ ngay tới đồng hồ Rolex giả, bật lửa Zippo giả hay t&uacute;i x&aacute;ch Louis Vuitton giả. Việc l&agrave;m giả những sản phẩm n&agrave;y đ&atilde; g&acirc;y ra những tổn thất nghi&ecirc;m trọng cho c&aacute;c c&ocirc;ng ty sản xuất h&agrave;ng xịn v&agrave; khiến cho ch&iacute;nh phủ thất thu thuế. Nhưng việc l&agrave;m giả nh&atilde;n hiệu c&ograve;n g&acirc;y ra một hậu quả nghi&ecirc;m trọng kh&aacute;c, đ&oacute; l&agrave; l&agrave;m ảnh hưởng tới sức khỏe v&agrave; sự an to&agrave;n của cộng đồng.</p>\r\n<p style=\"text-align: justify;\">Hoa Kỳ cũng kh&ocirc;ng thể tr&aacute;nh khỏi nạn l&agrave;m h&agrave;ng giả. Trong buổi tường tr&igrave;nh trước Ủy ban Ph&aacute;p luật Thượng viện Hoa Kỳ v&agrave;o th&aacute;ng 3 năm 2004, Trợ l&yacute; Tổng Chưởng l&yacute; Hoa Kỳ l&agrave; Christopher Wray đ&atilde; đưa ra những v&iacute; dụ về việc vi phạm nh&atilde;n hiệu. &Ocirc;ng nhấn mạnh rằng v&agrave;o đầu năm 2004, một c&ocirc;ng d&acirc;n bang Alabama đ&atilde; nhận tội 28 lần l&agrave;m h&agrave;ng giả v&agrave; bị buộc tội l&agrave;m giả nh&atilde;n hiệu thuốc diệt c&ocirc;n tr&ugrave;ng. Anh ta đ&atilde; b&aacute;n thuốc diệt c&ocirc;n tr&ugrave;ng giả với nh&atilde;n hiệu giả của loại thuốc diệt muỗi v&agrave; gi&aacute;n tiếp b&aacute;n thuốc diệt virus West Nile cho c&aacute;c th&agrave;nh phố v&agrave; <a href=\"http://luatsuthudo.vn/tin-tuc/quan-tri-doanh-nghiep\" data-cke-saved-href=\"http://luatsuthudo.vn/tin-tuc/quan-tri-doanh-nghiep\">doanh nghiệp</a> tư nh&acirc;n ở một số bang của Hoa Kỳ. Bị c&aacute;o đ&atilde; kh&ocirc;ng đưa ra được t&ecirc;n của thuốc diệt c&ocirc;n tr&ugrave;ng, nh&agrave; sản xuất v&agrave; c&aacute;c th&agrave;nh phần hoạt chất. Trong một vụ &aacute;n kh&aacute;c năm 2002, Bộ Tư ph&aacute;p Hoa Kỳ đ&atilde; kết tội một c&ocirc;ng d&acirc;n bang California theo c&aacute;o trạng của li&ecirc;n bang v&igrave; li&ecirc;n quan đến &acirc;m mưu b&aacute;n sữa bột giả cho trẻ sơ sinh. Sau khi b&aacute;n sữa bột cho trẻ sơ sinh giả cho h&agrave;ng ng&agrave;n trẻ em, những nạn nh&acirc;n dễ bị tổn thương nhất, bị c&aacute;o đ&atilde; trốn sang Canada năm 1995. Hắn đ&atilde; bị bắt ở Canada năm 2001 v&agrave; năm 2002 được đưa về x&eacute;t xử tại Hoa Kỳ.</p>\r\n<p style=\"text-align: justify;\"><img src=\"./uploads/files/2016/04/12/so-huu-tri-tue-bao-ho-sang-che.jpg\" alt=\"\" /></p>\r\n<p style=\"text-align: justify;\">Nạn l&agrave;m h&agrave;ng giả cũng g&acirc;y ra nguy cơ đe dọa nghi&ecirc;m trọng tới an to&agrave;n v&agrave; sức khỏe cộng đồng ở những quốc gia đang ph&aacute;t triển. Một bi kịch khủng khiếp hơn đ&atilde; diễn ra ở Trung Quốc. V&agrave;o th&aacute;ng 5 năm 2004, h&atilde;ng tin AP đưa tin từ Bắc Kinh cho biết 47 t&ecirc;n đ&atilde; bị kết tội b&aacute;n sữa bột giả cho trẻ sơ sinh v&agrave; ch&iacute;nh quyền cho biết h&agrave;nh động n&agrave;y l&agrave; nguy&ecirc;n nh&acirc;n g&acirc;y ra c&aacute;i chết của h&agrave;ng chục trẻ em. Theo b&agrave;i b&aacute;o, cuộc kh&aacute;m x&eacute;t sau đ&oacute; của cảnh s&aacute;t đ&atilde; ph&aacute;t hiện ra h&agrave;ng ng&agrave;n bao đựng sữa bột giả với nh&atilde;n m&aacute;c của 45 loại sữa kh&aacute;c nhau.</p>\r\n<p style=\"text-align: justify;\">Thuốc t&acirc;n dược giả cũng đ&atilde; trở th&agrave;nh một vấn nạn nghi&ecirc;m trọng g&acirc;y chết người ở khắp nơi tr&ecirc;n thế giới, đặc biệt l&agrave; ở những quốc gia đang ph&aacute;t triển. Kh&ocirc;ng ai biết r&otilde; về điều n&agrave;y hơn Dorothy Akunyili, Gi&aacute;m đốc Cơ quan Quốc gia Kiểm tra v&agrave; Quản l&yacute; Thuốc v&agrave; Thực phẩm của Nigeria. C&acirc;u chuyện của b&agrave; được kể chi tiết tr&ecirc;n trang nhất tờ Nhật b&aacute;o Phố Wall v&agrave;o th&aacute;ng 5 năm 2004 cứ như thể một c&acirc;u chuyện xảy ra trong tiểu thuyết. Nhưng đ&aacute;ng tiếc đ&oacute; lại l&agrave; chuyện c&oacute; thật chứ kh&ocirc;ng phải l&agrave; chuyện giả tưởng. Việc điều tra v&agrave; chống lại nạn l&agrave;m thuốc t&acirc;n dược giả đ&atilde; khiến b&agrave; bị mưu s&aacute;t v&agrave; cơ quan b&agrave; bị ph&oacute;ng hỏa. Nhưng b&agrave; vẫn anh dũng tiếp tục c&ocirc;ng việc của m&igrave;nh với niềm th&ocirc;i th&uacute;c c&aacute; nh&acirc;n do em g&aacute;i b&agrave; đ&atilde; chết v&igrave; bị ti&ecirc;m thuốc insulin giả. Cũng giống như nhiều người kh&aacute;c, b&agrave; hiểu r&otilde; nguy cơ v&agrave; hiểm họa của nạn h&agrave;ng giả.</p>\r\n<h3 style=\"text-align: justify;\">Sở hữu tr&iacute; tuệ v&agrave; x&atilde; hội</h3>\r\n<p style=\"text-align: justify;\">C&oacute; một điểm chung xuy&ecirc;n suốt c&aacute;c vấn đề về bản quyền, bằng s&aacute;ng chế v&agrave; nh&atilde;n hiệu vừa được đề cập ở tr&ecirc;n. Việc th&uacute;c đẩy sự ph&aacute;t triển văn h&oacute;a, tăng cường sức s&aacute;ng tạo v&agrave; ph&aacute;t triển kinh tế, bảo vệ sự an to&agrave;n v&agrave; sức khỏe cộng đồng l&agrave; những mục ti&ecirc;u chung. Tất cả ch&uacute;ng ta đều muốn sống trong những x&atilde; hội t&ocirc;n vinh v&agrave; th&uacute;c đẩy những gi&aacute; trị n&agrave;y. Trong khi b&agrave;n luận về sở hữu tr&iacute; tuệ ng&agrave;y nay, ch&uacute;ng ta cần nhớ tới vai tr&ograve; của việc bảo hộ sở hữu tr&iacute; tuệ trong cuộc sống h&agrave;ng ng&agrave;y của ch&uacute;ng ta.</p>\r\n<p style=\"text-align: justify;\">Hoa Kỳ hết sức tin tưởng v&agrave;o gi&aacute; trị của việc bảo hộ quyền sở hữu tr&iacute; tuệ v&igrave; những l&yacute; do đ&atilde; n&ecirc;u tr&ecirc;n v&agrave; nhiều l&yacute; do kh&aacute;c v&agrave; Hoa Kỳ sẵn s&agrave;ng cộng t&aacute;c với c&aacute;c quốc gia kh&aacute;c nhằm tăng cường việc bảo hộ sở hữu tr&iacute; tuệ.</p>','','','','vi',1,'2016-04-12 10:54:33','2016-04-12 10:54:33','2016-04-12 10:54:33',0),(30,'consulting','Văn phòng luật sư - Điểm tựa pháp lý cho doanh nghiệp','van-phong-luat-su-diem-tua-phap-ly-cho-doanh-nghiep','Quá trình thay đổi tuy duy pháp lý trong xã hội thời kỳ hội nhập cần lắm sự hỗ trợ của các luật sư và văn phòng luật sư. ','<p style=\"text-align: justify;\">Qu&aacute; tr&igrave;nh thay đổi tuy duy ph&aacute;p l&yacute; trong x&atilde; hội thời kỳ hội nhập cần lắm sự hỗ trợ của c&aacute;c luật sư v&agrave; <a href=\"http://luatsuthudo.vn/\" data-cke-saved-href=\"http://luatsuthudo.vn/\">văn ph&ograve;ng luật sư</a>. Đặc biệt, đối với c&aacute;c <a href=\"http://luatsuthudo.vn/tin-tuc-su-kien/tu-van-luat-doanh-nghiep\" data-cke-saved-href=\"http://luatsuthudo.vn/tin-tuc/quan-tri-doanh-nghiep\">doanh nghiệp</a> tr&ecirc;n thị trường, việc t&igrave;m kiếm sự hỗ trợ từ c&aacute;c văn ph&ograve;ng luật sư uy t&iacute;n l&agrave; yếu tố quan trọng để đảm bảo qu&aacute; tr&igrave;nh hoạt động kinh doanh nằm trong khu&ocirc;n khổ h&agrave;nh lang ph&aacute;p l&yacute; đồng thời c&oacute; thể ngăn ngừa những rủi ro c&oacute; thể xảy ra.</p>\r\n<p style=\"text-align: justify;\"><strong>Văn ph&ograve;ng luật sư hỗ trợ g&igrave; cho doanh nghiệp?</strong></p>\r\n<ul style=\"text-align: justify;\">\r\n<li>Tham gia tố tụng trong c&aacute;c vụ &aacute;n kinh tế.</li>\r\n<li>Tư vấn ph&aacute;p l&yacute; về doanh nghiệp: Tư vấn khởi nghiệp, <a href=\"http://luatsuthudo.vn/thanh-lap-doanh-nghiep\" data-cke-saved-href=\"http://luatsuthudo.vn/thanh-lap-doanh-nghiep.htm\">tư vấn th&agrave;nh lập doanh nghiệp</a>, tư vấn lựa chọn loại h&igrave;nh doanh nghiệp v&agrave; ng&agrave;nh nghề kinh doanh, tư vấn đặt t&ecirc;n doanh nghiệp, tư vấn về mức vốn điều lệ v&agrave; cơ cấu g&oacute;p vốn, tư vấn bộ m&aacute;y điều h&agrave;nh v&agrave; quản trị nội bộ, tư vấn về c&aacute;c vấn đề thuế, t&agrave;i ch&iacute;nh, lao động, bảo hiểm&hellip;</li>\r\n<li>Đại diện tố tụng: thay mặt c&aacute;c doanh nghiệp thực hiện c&aacute;c c&ocirc;ng việc li&ecirc;n quan đến ph&aacute;p luật.</li>\r\n<li>C&aacute;c dịch vụ ph&aacute;p l&yacute; kh&aacute;c: L&agrave;m hồ sơ th&agrave;nh lập doanh nghiệp, chi nh&aacute;nh, văn ph&ograve;ng đại diện, hồ sơ đấu thấu&hellip;.</li>\r\n</ul>\r\n<p style=\"text-align: justify;\"><strong>V&igrave; sao doanh nghiệp n&ecirc;n lựa chọn c&aacute;c văn ph&ograve;ng luật sư uy t&iacute;n?</strong></p>\r\n<p style=\"text-align: justify;\">Một văn ph&ograve;ng luật sư uy t&iacute;n sẽ hỗ trợ doanh nghiệp một c&aacute;ch tối ưu trong suốt qu&aacute; tr&igrave;nh hoạt động kinh doanh. C&aacute;c đơn vị n&agrave;y l&agrave; nơi quy tụ của c&aacute;c luật sư được đ&agrave;o tạo b&agrave;i bản, hiểu biết chuy&ecirc;n s&acirc;u về luật ph&aacute;p n&oacute;i chung v&agrave; luật doanh nghiệp n&oacute;i ri&ecirc;ng đồng thời họ l&agrave; những người c&oacute; uy t&iacute;n trong <a href=\"http://luatsuthudo.vn/hiep-hoi\" data-cke-saved-href=\"http://luatsuthudo.vn/hiep-hoi.htm\">Hội luật sư</a>, mang đến sự tin tưởng tuyệt đối cho th&acirc;n chủ.</p>\r\n<p style=\"text-align: justify;\">C&aacute;c văn ph&ograve;ng luật sư uy t&iacute;n kh&ocirc;ng những cung cấp cho doanh nghiệp những th&ocirc;ng tin ph&aacute;p l&yacute; mới nhất đảm bảo c&aacute;c hoạt động kinh doanh được th&ocirc;ng suốt m&agrave; hơn thế nữa, nếu trong trường hợp c&oacute; tranh chấp xảy ra, đội ngũ <a href=\"http://luatsuthudo.vn/luat-su-gioi\" data-cke-saved-href=\"http://luatsuthudo.vn/luat-su-gioi.htm\">luật sư giỏi</a> c&oacute; tr&igrave;nh độ chuy&ecirc;n m&ocirc;n cao, gi&agrave;u kinh nghiệm sẽ kh&ocirc;ng hề bỡ ngỡ trước c&aacute;c vụ việc xảy ra m&agrave; lu&ocirc;n đưa ra những giải ph&aacute;p ho&agrave;n hảo nhất.</p>\r\n<p style=\"text-align: justify;\">Kh&ocirc;ng những vậy, do đ&atilde; kinh qua nhiều vụ tranh chấp kh&aacute;c nhau, c&aacute;c văn ph&ograve;ng luật sư uy t&iacute;n sẽ giải quyết ổn thỏa c&aacute;c vụ việc của kh&aacute;ch h&agrave;ng&nbsp; trong khoảng thời gian nhanh ch&oacute;ng v&agrave; với mức ph&iacute; cạnh tranh nhất.</p>\r\n<p style=\"text-align: justify;\">C&oacute; thể n&oacute;i rằng, đ&oacute; l&agrave; một trong những điểm tựa ph&aacute;p l&yacute; cho doanh nghiệp trong thời kỳ hoạt động kinh doanh nhiều biến động như hiện nay. Kh&ocirc;ng chỉ l&agrave; cung cấp giải ph&aacute;p, văn ph&ograve;ng luật sư c&ograve;n l&agrave; nơi tạo n&ecirc;n sự tin tưởng v&agrave; th&agrave;nh c&ocirc;ng cho doanh nghiệp.</p>','','','','vi',1,'2016-04-12 10:56:06','2016-04-12 15:19:29','2016-04-12 10:56:06',0);
/*!40000 ALTER TABLE `vcms_articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_banners`
--

DROP TABLE IF EXISTS `vcms_banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_banners` (
  `banners_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `banners_title` varchar(128) NOT NULL COMMENT 'Tên Banner',
  `banners_content` text COMMENT 'Nội dung Banner',
  `banners_lang` varchar(2) DEFAULT NULL COMMENT 'Mã Ngôn ngữ',
  `banners_url` text COMMENT 'Url Banner',
  `banners_order` int(10) DEFAULT NULL COMMENT 'Thứ tự Banner',
  `banners_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `banners_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  `banners_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Tình trạng Banner (Kích hoạt = 1 | Vô hiệu hóa = 0)',
  PRIMARY KEY (`banners_id`),
  UNIQUE KEY `id_UNIQUE` (`banners_id`),
  FULLTEXT KEY `title` (`banners_title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_banners`
--

LOCK TABLES `vcms_banners` WRITE;
/*!40000 ALTER TABLE `vcms_banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_categories`
--

DROP TABLE IF EXISTS `vcms_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_categories` (
  `categories_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `categories_parent_id` int(11) unsigned NOT NULL COMMENT 'Id cha của Danh mục',
  `categories_left` int(11) unsigned NOT NULL COMMENT 'Danh mục trái',
  `categories_right` int(11) unsigned NOT NULL COMMENT 'Danh mục phải',
  `categories_key` varchar(32) DEFAULT NULL COMMENT 'Khóa Danh mục',
  `categories_title` varchar(128) NOT NULL COMMENT 'Tên Danh mục',
  `categories_slug` varchar(128) NOT NULL COMMENT 'Slug Danh mục',
  `categories_intro` varchar(1024) DEFAULT NULL COMMENT 'Intro Danh mục',
  `categories_title_tag` varchar(128) DEFAULT NULL COMMENT 'Tag tiêu đề Danh mục',
  `categories_keyword` varchar(128) DEFAULT NULL COMMENT 'Từ khóa Danh mục',
  `categories_description` varchar(128) DEFAULT NULL COMMENT 'Mô tả Danh mục',
  `categories_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `categories_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `categories_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`categories_id`),
  UNIQUE KEY `id_UNIQUE` (`categories_id`),
  KEY `parent_id_left_right_slug` (`categories_parent_id`,`categories_left`,`categories_right`,`categories_slug`),
  FULLTEXT KEY `title` (`categories_title`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_categories`
--

LOCK TABLES `vcms_categories` WRITE;
/*!40000 ALTER TABLE `vcms_categories` DISABLE KEYS */;
INSERT INTO `vcms_categories` VALUES (1,0,1,64,'@root','','',NULL,NULL,NULL,NULL,0,'2016-04-06 13:39:35','2016-04-12 10:46:17'),(2,1,2,63,'@vi','','',NULL,NULL,NULL,NULL,0,'2016-04-06 13:39:35','2016-04-12 10:46:17'),(3,2,3,14,'service','Services','',NULL,NULL,NULL,NULL,0,'2016-04-06 13:39:35','2016-04-10 19:08:27'),(4,3,4,5,NULL,'Dịch vụ pháp lý khác','dich-vu-phap-ly-khac','','','','',1,'2016-04-06 13:39:55','2016-04-06 13:39:55'),(5,3,6,7,NULL,'Đại diện ngoài tố tụng','dai-dien-ngoai-to-tung','','','','',1,'2016-04-06 13:40:10','2016-04-06 13:40:10'),(6,3,8,9,NULL,'Luật sư tranh tụng','luat-su-tranh-tung','','','','',1,'2016-04-06 13:40:26','2016-04-06 13:40:26'),(7,2,15,16,'announcement','Thông báo','',NULL,NULL,NULL,NULL,0,'2016-04-06 14:44:07','2016-04-11 12:44:58'),(8,2,17,18,'page','Trang nội dung','',NULL,NULL,NULL,NULL,0,'2016-04-06 14:45:27','2016-04-11 12:12:23'),(9,2,19,24,'lawyer','Luật sư','',NULL,NULL,NULL,NULL,0,'2016-04-06 14:47:34','2016-04-11 15:55:11'),(10,3,10,11,NULL,'Luật sư tư vấn','luat-su-tu-van','','','','',1,'2016-04-06 14:51:45','2016-04-06 14:51:45'),(11,3,12,13,NULL,'Tư vấn trực tuyến','tu-van-truc-tuyen','','','','',1,'2016-04-06 14:52:51','2016-04-06 14:52:51'),(12,2,25,46,'consulting','Tư vấn pháp luật','',NULL,NULL,NULL,NULL,0,'2016-04-06 14:54:20','2016-04-12 10:46:17'),(13,12,26,27,NULL,'Án dân sự','an-dan-su','','','','',1,'2016-04-06 14:54:39','2016-04-06 15:02:04'),(14,12,28,29,NULL,'Án hình sự','an-hinh-su','','','','',1,'2016-04-06 14:54:43','2016-04-06 15:02:04'),(15,12,30,31,NULL,'Tư vấn đầu tư','tu-van-dau-tu','','','','',1,'2016-04-06 14:54:49','2016-04-06 15:02:04'),(16,12,32,33,NULL,'Tư vấn hôn nhân - gia đình','tu-van-hon-nhan-gia-dinh','','','','',1,'2016-04-06 14:55:05','2016-04-06 15:02:04'),(17,12,34,35,NULL,'Tư vấn luật doanh nghiệp','tu-van-luat-doanh-nghiep','','','','',1,'2016-04-06 14:55:13','2016-04-06 15:02:04'),(18,12,36,37,NULL,'Tư vấn luật đất đai','tu-van-luat-dat-dai','','','','',1,'2016-04-06 14:55:30','2016-04-06 15:02:04'),(19,12,38,39,NULL,'Tư vấn luật thừa kế','tu-van','','','','',1,'2016-04-06 14:55:41','2016-04-06 15:02:04'),(20,12,40,41,NULL,'Tư vấn sở hữu trí tuệ','tu-van-so-huu-tri-tue','','','','',1,'2016-04-06 14:55:55','2016-04-12 13:41:17'),(21,12,42,43,NULL,'Tư vấn xin giấy phép','tu-van-xin-giay-phep','','','','',1,'2016-04-06 14:56:02','2016-04-06 15:02:04'),(22,9,20,21,NULL,'Luật sư thành viên','luat-su-thanh-vien-1','','','','',1,'2016-04-06 15:01:58','2016-04-06 15:01:58'),(23,9,22,23,NULL,'Luật sư cộng sự','luat-su-cong-su','','','','',1,'2016-04-06 15:02:04','2016-04-06 15:02:04'),(25,2,47,48,'article','Hỏi đáp - Tư vấn','',NULL,NULL,NULL,NULL,0,'2016-04-06 16:16:47','2016-04-12 10:46:17'),(26,2,49,50,'banner','Banner','',NULL,NULL,NULL,NULL,0,'2016-04-06 16:53:31','2016-04-12 10:46:17'),(27,2,51,52,'product','Product','',NULL,NULL,NULL,NULL,0,'2016-04-07 17:27:03','2016-04-12 10:46:17'),(28,2,53,54,'file','File','',NULL,NULL,NULL,NULL,0,'2016-04-08 01:08:08','2016-04-12 10:46:17'),(29,2,55,56,'supportonline','Supportonline','',NULL,NULL,NULL,NULL,0,'2016-04-08 14:03:05','2016-04-12 10:46:17'),(30,2,61,62,'news','Tin tức & Sự kiện','',NULL,NULL,NULL,NULL,0,'2016-04-12 10:22:51','2016-04-12 10:46:17'),(31,12,44,45,NULL,'Tin tức & sự kiện nổi bật','tin-tuc-su-kien-noi-bat','','','','',1,'2016-04-12 10:46:17','2016-04-12 10:46:17');
/*!40000 ALTER TABLE `vcms_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_categories_objects`
--

DROP TABLE IF EXISTS `vcms_categories_objects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_categories_objects` (
  `categories_objects_object_type` varchar(32) DEFAULT NULL COMMENT 'Loại đối tượng',
  `categories_objects_categories_id` int(11) unsigned DEFAULT NULL COMMENT 'Category id',
  `categories_objects_item_id` int(11) unsigned DEFAULT NULL COMMENT 'Category id',
  `categories_objects_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `categories_objects_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  KEY `vcms_categories_objects_ibfk0` (`categories_objects_categories_id`),
  CONSTRAINT `vcms_categories_objects_ibfk0` FOREIGN KEY (`categories_objects_categories_id`) REFERENCES `vcms_categories` (`categories_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_categories_objects`
--

LOCK TABLES `vcms_categories_objects` WRITE;
/*!40000 ALTER TABLE `vcms_categories_objects` DISABLE KEYS */;
INSERT INTO `vcms_categories_objects` VALUES ('Article',8,17,'2016-04-08 13:45:06','2016-04-08 13:45:06'),('Article',25,18,'2016-04-08 13:46:50','2016-04-08 13:46:50'),('Article',8,19,'2016-04-08 13:53:24','2016-04-08 13:53:24'),('Article',8,20,'2016-04-08 13:56:01','2016-04-08 13:56:01'),('Article',8,21,'2016-04-08 13:56:29','2016-04-08 13:56:29'),('Article',8,22,'2016-04-08 13:56:43','2016-04-08 13:56:43'),('Article',8,23,'2016-04-08 13:56:53','2016-04-08 13:56:53'),('Article',8,24,'2016-04-08 13:58:56','2016-04-08 13:58:56'),('Article',8,25,'2016-04-08 13:59:18','2016-04-08 13:59:18'),('Article',10,28,'2016-04-11 00:34:22','2016-04-11 00:34:22'),('Article',22,1,'2016-04-11 11:37:28','2016-04-11 11:37:28'),('Article',7,26,'2016-04-12 10:36:13','2016-04-12 10:36:13'),('Article',7,16,'2016-04-12 10:36:19','2016-04-12 10:36:19'),('Article',8,2,'2016-04-12 13:25:13','2016-04-12 13:25:13'),('Article',8,3,'2016-04-12 13:25:31','2016-04-12 13:25:31'),('Article',8,4,'2016-04-12 13:36:12','2016-04-12 13:36:12'),('Article',8,5,'2016-04-12 14:17:29','2016-04-12 14:17:29'),('Article',8,7,'2016-04-12 14:28:16','2016-04-12 14:28:16'),('Article',8,6,'2016-04-12 14:28:40','2016-04-12 14:28:40'),('Article',8,8,'2016-04-12 14:30:09','2016-04-12 14:30:09'),('Article',8,9,'2016-04-12 14:34:49','2016-04-12 14:34:49'),('Article',8,10,'2016-04-12 14:34:57','2016-04-12 14:34:57'),('Article',8,11,'2016-04-12 14:35:04','2016-04-12 14:35:04'),('Article',8,12,'2016-04-12 14:35:13','2016-04-12 14:35:13'),('Article',8,13,'2016-04-12 14:35:20','2016-04-12 14:35:20'),('Article',8,14,'2016-04-12 14:35:32','2016-04-12 14:35:32'),('Article',8,15,'2016-04-12 14:35:38','2016-04-12 14:35:38'),('Article',31,29,'2016-04-12 15:07:18','2016-04-12 15:07:18'),('Article',20,29,'2016-04-12 15:07:18','2016-04-12 15:07:18'),('Article',31,30,'2016-04-12 15:19:29','2016-04-12 15:19:29');
/*!40000 ALTER TABLE `vcms_categories_objects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_category_data`
--

DROP TABLE IF EXISTS `vcms_category_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_category_data` (
  `category_data_categories_id` int(11) unsigned NOT NULL COMMENT 'Id của Danh mục',
  `category_data_content` text COMMENT 'Nội dung Danh mục',
  `category_data_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `category_data_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  KEY `vcms_category_data_ibfk0` (`category_data_categories_id`),
  CONSTRAINT `vcms_category_data_ibfk0` FOREIGN KEY (`category_data_categories_id`) REFERENCES `vcms_categories` (`categories_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_category_data`
--

LOCK TABLES `vcms_category_data` WRITE;
/*!40000 ALTER TABLE `vcms_category_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_category_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_file_data`
--

DROP TABLE IF EXISTS `vcms_file_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_file_data` (
  `file_data_files_id` int(11) unsigned DEFAULT NULL,
  `file_data_object_type` varchar(32) NOT NULL COMMENT 'Loại đối tượng sử dụng file',
  `file_data_item_id` int(11) unsigned NOT NULL COMMENT 'ID của đối tượng sử dụng file',
  `file_data_order` int(10) DEFAULT '1',
  `file_data_representative` tinyint(1) NOT NULL COMMENT 'File đại diện',
  `file_data_title` varchar(255) DEFAULT NULL COMMENT 'Tiêu đề của đối tượng sử dụng file',
  `file_data_description` varchar(255) DEFAULT NULL COMMENT 'Mô tả của đối tượng sử dụng file',
  `file_data_alt` varchar(255) DEFAULT NULL COMMENT 'Nội dung thay thế của đối tượng sử dụng file',
  `file_data_url` varchar(255) DEFAULT NULL COMMENT 'Url liên kết đến đối tượng sử dụng file',
  UNIQUE KEY `files_id_object_type_item_id` (`file_data_files_id`,`file_data_object_type`,`file_data_item_id`),
  CONSTRAINT `vcms_file_data_ibfk0` FOREIGN KEY (`file_data_files_id`) REFERENCES `vcms_files` (`files_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_file_data`
--

LOCK TABLES `vcms_file_data` WRITE;
/*!40000 ALTER TABLE `vcms_file_data` DISABLE KEYS */;
INSERT INTO `vcms_file_data` VALUES (1,'article',16,1,2,NULL,NULL,NULL,NULL),(2,'article',26,1,2,NULL,NULL,NULL,NULL),(4,'article',29,1,2,NULL,NULL,NULL,NULL),(5,'article',30,1,2,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `vcms_file_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_file_types`
--

DROP TABLE IF EXISTS `vcms_file_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_file_types` (
  `file_types_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `file_types_name` varchar(50) DEFAULT NULL COMMENT 'Tên loại file',
  `file_types_icon` varchar(100) DEFAULT NULL COMMENT 'Icon loại file',
  `file_types_extension` varchar(20) DEFAULT NULL COMMENT 'Phần đuôi mở rộng của file',
  `file_types_mime_type` varchar(100) DEFAULT NULL COMMENT 'Loại nội dung của file',
  `file_types_order` int(10) DEFAULT '1' COMMENT 'Thứ tự loại file',
  `file_types_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Tình trạng loại file (Bật | Tắt)',
  `file_types_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `file_types_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`file_types_id`),
  UNIQUE KEY `id_UNIQUE` (`file_types_id`),
  UNIQUE KEY `extension` (`file_types_extension`),
  KEY `mime_type` (`file_types_mime_type`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_file_types`
--

LOCK TABLES `vcms_file_types` WRITE;
/*!40000 ALTER TABLE `vcms_file_types` DISABLE KEYS */;
INSERT INTO `vcms_file_types` VALUES (1,'Image jpg','fa fa-file-image-o','jpg','image/jpeg',1,1,'2016-04-10 19:15:03','2016-04-10 19:15:03'),(2,'Image png','fa fa-file-image-o','png','image/png',2,1,'2016-04-10 19:15:03','2016-04-10 19:15:03'),(3,'Image gif','fa fa-file-image-o','gif','image/gif',3,1,'2016-04-10 19:15:03','2016-04-10 19:15:03');
/*!40000 ALTER TABLE `vcms_file_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_files`
--

DROP TABLE IF EXISTS `vcms_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_files` (
  `files_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `files_name` varchar(255) NOT NULL COMMENT 'Tên file, không tính phần mở rộng',
  `files_extension` varchar(20) NOT NULL COMMENT 'Phần đuôi mở rộng của file',
  `files_size` int(11) unsigned NOT NULL COMMENT 'Dung lượng của file',
  `files_categories_id` int(11) unsigned NOT NULL COMMENT 'Id của Danh mục',
  `files_types_id` int(11) unsigned NOT NULL,
  `files_real_folder` date NOT NULL COMMENT 'Thư mục thực chứa file',
  `files_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `files_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`files_id`),
  UNIQUE KEY `id_UNIQUE` (`files_id`),
  KEY `name_categories_id_types_id` (`files_name`,`files_categories_id`,`files_types_id`),
  KEY `vcms_files_ibfk0` (`files_types_id`),
  KEY `vcms_files_ibfk1` (`files_categories_id`),
  CONSTRAINT `vcms_files_ibfk0` FOREIGN KEY (`files_types_id`) REFERENCES `vcms_file_types` (`file_types_id`) ON UPDATE CASCADE,
  CONSTRAINT `vcms_files_ibfk1` FOREIGN KEY (`files_categories_id`) REFERENCES `vcms_categories` (`categories_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_files`
--

LOCK TABLES `vcms_files` WRITE;
/*!40000 ALTER TABLE `vcms_files` DISABLE KEYS */;
INSERT INTO `vcms_files` VALUES (1,'tuyen-dung-1460290531','jpg',34541,28,1,'2016-04-10','2016-04-10 19:15:31','2016-04-10 19:15:31'),(2,'cong-ty-luat-The-Light-1-','jpg',32373,28,1,'2016-04-11','2016-04-11 17:52:32','2016-04-11 17:52:32'),(4,'so-huu-tri-tue-bao-ho-sang-che','jpg',6058,28,1,'2016-04-12','2016-04-12 10:53:41','2016-04-12 10:53:41'),(5,'van-phong-luat-su-diem-tua-cho-doanh-nghiepp','jpg',78357,28,1,'2016-04-12','2016-04-12 10:55:58','2016-04-12 10:55:58');
/*!40000 ALTER TABLE `vcms_files` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_groups`
--

DROP TABLE IF EXISTS `vcms_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_groups` (
  `groups_id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `groups_title` varchar(64) NOT NULL COMMENT 'Tên nhóm',
  `groups_description` varchar(128) DEFAULT NULL COMMENT 'Mô tả nhóm',
  `groups_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `groups_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `groups_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`groups_id`),
  UNIQUE KEY `id_UNIQUE` (`groups_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_groups`
--

LOCK TABLES `vcms_groups` WRITE;
/*!40000 ALTER TABLE `vcms_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_groups_permissions`
--

DROP TABLE IF EXISTS `vcms_groups_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_groups_permissions` (
  `groups_permissions_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `groups_permissions_groups_id` tinyint(3) unsigned DEFAULT NULL COMMENT 'Id group',
  `groups_permissions_permissions_id` smallint(6) unsigned DEFAULT NULL COMMENT 'Id permission',
  `groups_permissions_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `groups_permissions_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`groups_permissions_id`),
  UNIQUE KEY `id_UNIQUE` (`groups_permissions_id`),
  KEY `groups_id_permissions_id` (`groups_permissions_groups_id`,`groups_permissions_permissions_id`),
  KEY `vcms_groups_permissions_ibfk1` (`groups_permissions_permissions_id`),
  CONSTRAINT `vcms_groups_permissions_ibfk0` FOREIGN KEY (`groups_permissions_groups_id`) REFERENCES `vcms_groups` (`groups_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vcms_groups_permissions_ibfk1` FOREIGN KEY (`groups_permissions_permissions_id`) REFERENCES `vcms_permissions` (`permissions_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_groups_permissions`
--

LOCK TABLES `vcms_groups_permissions` WRITE;
/*!40000 ALTER TABLE `vcms_groups_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_groups_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_groups_roles`
--

DROP TABLE IF EXISTS `vcms_groups_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_groups_roles` (
  `groups_roles_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `groups_roles_groups_id` tinyint(3) unsigned DEFAULT NULL COMMENT 'Id group',
  `groups_roles_roles_id` smallint(6) unsigned DEFAULT NULL COMMENT 'Id permission',
  `groups_roles_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `groups_roles_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`groups_roles_id`),
  UNIQUE KEY `id_UNIQUE` (`groups_roles_id`),
  KEY `groups_id_roles_id` (`groups_roles_groups_id`,`groups_roles_roles_id`),
  KEY `vcms_groups_roles_ibfk1` (`groups_roles_roles_id`),
  CONSTRAINT `vcms_groups_roles_ibfk0` FOREIGN KEY (`groups_roles_groups_id`) REFERENCES `vcms_groups` (`groups_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vcms_groups_roles_ibfk1` FOREIGN KEY (`groups_roles_roles_id`) REFERENCES `vcms_roles` (`roles_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_groups_roles`
--

LOCK TABLES `vcms_groups_roles` WRITE;
/*!40000 ALTER TABLE `vcms_groups_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_groups_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_helpers`
--

DROP TABLE IF EXISTS `vcms_helpers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_helpers` (
  `helpers_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `helpers_languages_id` tinyint(3) unsigned NOT NULL COMMENT 'Id ngôn ngữ',
  `helpers_title` varchar(128) DEFAULT NULL COMMENT 'Tiêu đề hướng dẫn',
  `helpers_path` varchar(255) DEFAULT NULL COMMENT 'Đường dẫn chức năng',
  `helpers_content` text COMMENT 'Nội dung hướng dẫn',
  `helpers_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `helpers_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `helpers_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`helpers_id`),
  UNIQUE KEY `id_UNIQUE` (`helpers_id`),
  UNIQUE KEY `languages_id_path` (`helpers_languages_id`,`helpers_path`),
  FULLTEXT KEY `title_content` (`helpers_title`,`helpers_content`),
  CONSTRAINT `vcms_helpers_ibfk0` FOREIGN KEY (`helpers_languages_id`) REFERENCES `vcms_languages` (`languages_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_helpers`
--

LOCK TABLES `vcms_helpers` WRITE;
/*!40000 ALTER TABLE `vcms_helpers` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_helpers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_labels`
--

DROP TABLE IF EXISTS `vcms_labels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_labels` (
  `labels_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `labels_parent_id` int(11) unsigned NOT NULL COMMENT 'Id cha của Danh mục',
  `labels_left` int(11) unsigned NOT NULL COMMENT 'Danh mục trái',
  `labels_right` int(11) unsigned NOT NULL COMMENT 'Danh mục phải',
  `labels_key` varchar(32) DEFAULT NULL COMMENT 'Khóa Danh mục',
  `labels_title` varchar(128) NOT NULL COMMENT 'Tên Danh mục',
  `labels_intro` varchar(1024) DEFAULT NULL COMMENT 'Intro Danh mục',
  `labels_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  PRIMARY KEY (`labels_id`),
  UNIQUE KEY `id_UNIQUE` (`labels_id`),
  KEY `parent_id_left_right` (`labels_parent_id`,`labels_left`,`labels_right`),
  FULLTEXT KEY `title` (`labels_title`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_labels`
--

LOCK TABLES `vcms_labels` WRITE;
/*!40000 ALTER TABLE `vcms_labels` DISABLE KEYS */;
INSERT INTO `vcms_labels` VALUES (1,0,1,18,'@root','',NULL,0),(2,1,2,17,'@vi','',NULL,0),(3,2,3,12,'spdepartment','Spdepartment',NULL,0),(5,3,4,5,NULL,'Đầu tư trong nước & nước ngoài','',1),(6,3,6,7,NULL,'Hôn nhân gia đình - Đất đai','',1),(7,3,8,9,NULL,'Doanh nghiệp - Hình sự','',1),(8,3,10,11,NULL,'Pháp luật dân sự - Sở hữu trí tuệ','',1);
/*!40000 ALTER TABLE `vcms_labels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_labels_objects`
--

DROP TABLE IF EXISTS `vcms_labels_objects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_labels_objects` (
  `labels_objects_object_type` varchar(32) DEFAULT NULL COMMENT 'Loại đối tượng',
  `labels_objects_labels_id` int(11) unsigned DEFAULT NULL COMMENT 'Id nhãn',
  `labels_objects_item_id` int(11) unsigned DEFAULT NULL COMMENT 'Id đối tượng',
  `labels_objects_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `labels_objects_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  KEY `vcms_labels_objects_ibfk0` (`labels_objects_labels_id`),
  CONSTRAINT `vcms_labels_objects_ibfk0` FOREIGN KEY (`labels_objects_labels_id`) REFERENCES `vcms_labels` (`labels_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_labels_objects`
--

LOCK TABLES `vcms_labels_objects` WRITE;
/*!40000 ALTER TABLE `vcms_labels_objects` DISABLE KEYS */;
INSERT INTO `vcms_labels_objects` VALUES ('Supportonline',5,1,'2016-04-10 12:10:19','2016-04-10 12:10:19'),('Supportonline',6,2,'2016-04-10 12:11:19','2016-04-10 12:11:19'),('Supportonline',7,3,'2016-04-10 12:28:26','2016-04-10 12:28:26'),('Supportonline',8,4,'2016-04-10 12:29:50','2016-04-10 12:29:50');
/*!40000 ALTER TABLE `vcms_labels_objects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_lang_items`
--

DROP TABLE IF EXISTS `vcms_lang_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_lang_items` (
  `lang_items_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lang_items_languages_id` tinyint(3) unsigned NOT NULL COMMENT 'Id language',
  `lang_items_module_class` varchar(32) NOT NULL COMMENT 'Module class',
  `lang_items_group` varchar(32) NOT NULL COMMENT 'Nhóm lang items',
  `lang_items_type` tinyint(4) NOT NULL DEFAULT '1' COMMENT 'Loại lang items (0: admin | 1: both | 2: public)',
  `lang_items_key` varchar(255) NOT NULL COMMENT 'Key lang items',
  `lang_items_value` text COMMENT 'Giá trị lang items',
  `lang_items_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `lang_items_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`lang_items_id`),
  UNIQUE KEY `id_UNIQUE` (`lang_items_id`),
  KEY `languages_id` (`lang_items_languages_id`),
  FULLTEXT KEY `value` (`lang_items_value`),
  CONSTRAINT `vcms_lang_items_ibfk0` FOREIGN KEY (`lang_items_languages_id`) REFERENCES `vcms_languages` (`languages_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=615 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_lang_items`
--

LOCK TABLES `vcms_lang_items` WRITE;
/*!40000 ALTER TABLE `vcms_lang_items` DISABLE KEYS */;
INSERT INTO `vcms_lang_items` VALUES (1,1,'','supportonline',0,'supportonline_name','Tên','2016-04-09 11:31:46','2016-04-09 11:31:46'),(2,1,'','supportonline',0,'supportonline_email','Email','2016-04-09 11:31:46','2016-04-09 11:31:46'),(3,1,'','supportonline',0,'supportonline_phone','Số điện thoại','2016-04-09 11:31:46','2016-04-09 11:31:46'),(4,1,'','supportonline',0,'supportonline_mobile','Số di động','2016-04-09 11:31:46','2016-04-09 11:31:46'),(5,1,'','supportonline',0,'supportonline_skype','Skype','2016-04-09 11:31:46','2016-04-09 11:31:46'),(6,1,'','supportonline',0,'supportonline_yahoo','Yahoo','2016-04-09 11:31:46','2016-04-09 11:31:46'),(7,1,'','supportonline',0,'supportonline_add_success','Thêm tài khoản hỗ trợ trực tuyến thành công.','2016-04-09 11:58:52','2016-04-09 11:58:52'),(8,1,'','supportonline',0,'supportonline_btn_active','Trạng thái đang bật, bấm vào đây để TẮT','2016-04-09 11:58:52','2016-04-09 11:58:52'),(9,1,'','supportonline',0,'supportonline_edit','Chỉnh sửa thông tin','2016-04-09 11:58:56','2016-04-09 11:58:56'),(10,1,'','supportonline',0,'supportonline_the_support_online_name_field_is_required','The Support Online Name field is required','2016-04-09 12:11:46','2016-04-09 12:11:46'),(12,1,'','articles',0,'articles_edit_success','Bài viết %s (#%d) được cập nhật thành công!','2016-04-09 12:23:51','2016-04-09 12:23:51'),(13,1,'','label',0,'label_header','Quản lý','2016-04-09 12:31:30','2016-04-09 12:31:30'),(14,1,'','label',0,'label_create_title','Tạo','2016-04-09 12:31:30','2016-04-09 12:31:30'),(15,1,'','label',0,'label_title','Tiêu đề','2016-04-09 12:31:30','2016-04-09 12:31:30'),(16,1,'','label',0,'label_required','Bắt buộc','2016-04-09 12:31:30','2016-04-09 12:31:30'),(17,1,'','label',0,'label_parent_id','cha','2016-04-09 12:31:30','2016-04-09 12:31:30'),(18,1,'','label',0,'label_intro','Mô tả','2016-04-09 12:31:30','2016-04-09 12:31:30'),(19,1,'','label',0,'label_status','Trạng thái','2016-04-09 12:31:30','2016-04-09 12:31:30'),(20,1,'','label',0,'label_active','Kích hoạt','2016-04-09 12:31:30','2016-04-09 12:31:30'),(21,1,'','label',0,'label_save','Lưu','2016-04-09 12:31:30','2016-04-09 12:31:30'),(22,1,'','label',0,'label_cancel','Bỏ qua','2016-04-09 12:31:30','2016-04-09 12:31:30'),(23,1,'','label',0,'label_list','Danh sách','2016-04-09 12:31:30','2016-04-09 12:31:30'),(24,1,'','label',0,'label_move_success','Vị trí mới đã được lưu','2016-04-09 12:31:30','2016-04-09 12:31:30'),(25,1,'','file',0,'file_header','Quản lý file','2016-04-09 13:46:01','2016-04-09 13:46:01'),(26,1,'','file',0,'file_nav_index','Thư mục gốc','2016-04-09 13:46:01','2016-04-09 13:46:01'),(27,1,'','file',0,'file_upload_file','Tải file','2016-04-09 13:46:01','2016-04-09 13:46:01'),(28,1,'','file',0,'file_add_folder','Add new folder','2016-04-09 13:46:01','2016-04-09 13:46:01'),(29,1,'','file',0,'file_insert_folder_name','Nhập tên thư mục','2016-04-09 13:46:01','2016-04-09 13:46:01'),(30,1,'','global',0,'global_search_keyword','Nhập từ khóa tìm kiếm ...','2016-04-09 13:46:01','2016-04-09 13:46:01'),(31,1,'','file',0,'file_start_upload','Start upload','2016-04-09 13:46:01','2016-04-09 13:46:01'),(32,1,'','file',0,'file_name','File name','2016-04-09 13:46:01','2016-04-09 13:46:01'),(33,1,'','global',0,'global_type','Type','2016-04-09 13:46:01','2016-04-09 13:46:01'),(34,1,'','global',0,'global_size','Size','2016-04-09 13:46:01','2016-04-09 13:46:01'),(35,1,'','global',0,'global_date','Date','2016-04-09 13:46:01','2016-04-09 13:46:01'),(36,1,'','global',0,'global_action','Action','2016-04-09 13:46:01','2016-04-09 13:46:01'),(37,1,'','file',0,'file_button_select_title','Chọn file','2016-04-09 13:46:01','2016-04-09 13:46:01'),(38,1,'','file',0,'file_button_copy_title','Sao chép file','2016-04-09 13:46:01','2016-04-09 13:46:01'),(39,1,'','file',0,'file_button_copy','Sao chép','2016-04-09 13:46:01','2016-04-09 13:46:01'),(40,1,'','file',0,'file_button_move_title','Di chuyển file','2016-04-09 13:46:01','2016-04-09 13:46:01'),(41,1,'','file',0,'file_button_move','Di chuyển','2016-04-09 13:46:01','2016-04-09 13:46:01'),(42,1,'','file',0,'file_data_change_representative_sucess','Thay đổi file đại diện thành công','2016-04-09 13:46:01','2016-04-09 13:46:01'),(43,1,'','file',0,'file_type_not_exist','Loại file %s không tồn tại','2016-04-09 13:46:10','2016-04-09 13:46:10'),(44,1,'','file',0,'file_upload_fail','Tải file lên thất bại','2016-04-09 13:46:10','2016-04-09 13:46:10'),(45,1,'','module',0,'module_nav','Quản lý module','2016-04-09 13:46:29','2016-04-09 13:46:29'),(46,1,'','language',0,'language_nav_index','Danh sách module','2016-04-09 13:46:29','2016-04-09 13:46:29'),(47,1,'','module',0,'module_index_header','Quản lý module','2016-04-09 13:46:30','2016-04-09 13:46:30'),(48,1,'','module',0,'module_quick_create_new','Tạo nhanh module mới','2016-04-09 13:46:30','2016-04-09 13:46:30'),(49,1,'','module',0,'module_title','Tên','2016-04-09 13:46:30','2016-04-09 13:46:30'),(50,1,'','module',0,'module_title_help','Ví dụ: Quản lý sản phẩm.','2016-04-09 13:46:30','2016-04-09 13:46:30'),(51,1,'','module',0,'module_class','Lớp','2016-04-09 13:46:30','2016-04-09 13:46:30'),(52,1,'','module',0,'module_class_help','Ví dụ: product. Chỉ cho phép chữ cái và số.','2016-04-09 13:46:30','2016-04-09 13:46:30'),(53,1,'','module',0,'module_parent','Lớp cha','2016-04-09 13:46:30','2016-04-09 13:46:30'),(54,1,'','module',0,'module_parent_root','Không kế thừa','2016-04-09 13:46:30','2016-04-09 13:46:30'),(55,1,'','module',0,'module_Admin_title','Module Admin','2016-04-09 13:46:30','2016-04-09 13:46:30'),(56,1,'','module',0,'module_Adminmenu_title','Module Adminmenu','2016-04-09 13:46:30','2016-04-09 13:46:30'),(57,1,'','module',0,'module_Article_title','Module Article','2016-04-09 13:46:30','2016-04-09 13:46:30'),(58,1,'','module',0,'module_Banner_title','Module Banner','2016-04-09 13:46:30','2016-04-09 13:46:30'),(59,1,'','module',0,'module_Category_title','Module Category','2016-04-09 13:46:30','2016-04-09 13:46:30'),(60,1,'','module',0,'module_File_title','File','2016-04-09 13:46:30','2016-04-10 19:15:03'),(61,1,'','module',0,'module_Frontpage_title','Module Frontpage','2016-04-09 13:46:30','2016-04-09 13:46:30'),(62,1,'','module',0,'module_Helper_title','Module Helper','2016-04-09 13:46:30','2016-04-09 13:46:30'),(63,1,'','module',0,'module_Label_title','Module Label','2016-04-09 13:46:30','2016-04-09 13:46:30'),(64,1,'','module',0,'module_Language_title','Module Language','2016-04-09 13:46:30','2016-04-09 13:46:30'),(65,1,'','module',0,'module_Menu_title','Module Menu','2016-04-09 13:46:30','2016-04-09 13:46:30'),(66,1,'','module',0,'module_Module_title','Module Module','2016-04-09 13:46:30','2016-04-09 13:46:30'),(67,1,'','module',0,'module_Path_title','Module Path','2016-04-09 13:46:30','2016-04-09 13:46:30'),(68,1,'','module',0,'module_Permission_title','Module Permission','2016-04-09 13:46:30','2016-04-09 13:46:30'),(69,1,'','module',0,'module_Project_title','Module Project','2016-04-09 13:46:30','2016-04-09 13:46:30'),(70,1,'','module',0,'module_Setting_title','Module Setting','2016-04-09 13:46:30','2016-04-09 13:46:30'),(71,1,'','module',0,'module_Supportonline_title','Module Supportonline','2016-04-09 13:46:30','2016-04-09 13:46:30'),(72,1,'','module',0,'module_Tag_title','Module Tag','2016-04-09 13:46:30','2016-04-09 13:46:30'),(73,1,'','module',0,'module_Virtual_title','Module Virtual','2016-04-09 13:46:30','2016-04-09 13:46:30'),(74,1,'','module',0,'module_parent_help','Chọn class cha kế thừa.','2016-04-09 13:46:30','2016-04-09 13:46:30'),(75,1,'','module',0,'module_status','Trạng thái','2016-04-09 13:46:30','2016-04-09 13:46:30'),(76,1,'','module',0,'module_active','Kích hoạt','2016-04-09 13:46:30','2016-04-09 13:46:30'),(77,1,'','module',0,'module_admin','Admin','2016-04-09 13:46:30','2016-04-09 13:46:30'),(78,1,'','module',0,'module_public','Public','2016-04-09 13:46:30','2016-04-09 13:46:30'),(79,1,'','module',0,'module_description','Mô tả','2016-04-09 13:46:30','2016-04-09 13:46:30'),(80,1,'','module',0,'module_add_btn','Tạo','2016-04-09 13:46:30','2016-04-09 13:46:30'),(81,1,'','module',0,'module_cancel_btn','Bỏ qua','2016-04-09 13:46:30','2016-04-09 13:46:30'),(82,1,'','module',0,'module_uninstall','Gỡ bỏ module','2016-04-09 13:46:30','2016-04-09 13:46:30'),(83,1,'','module',0,'module_is_uptodate','Module này đã được cập nhật mới nhất','2016-04-09 13:46:30','2016-04-09 13:46:30'),(84,1,'','module',0,'module_edit','Chỉnh sửa','2016-04-09 13:46:30','2016-04-09 13:46:30'),(85,1,'','module',0,'module_setting','Cấu hình','2016-04-09 13:46:30','2016-04-09 13:46:30'),(86,1,'','module',0,'module_Admin_description','Description of Admin','2016-04-09 13:46:30','2016-04-09 13:46:30'),(87,1,'','module',0,'module_enable_public','Bật Public','2016-04-09 13:46:30','2016-04-09 13:46:30'),(88,1,'','module',0,'module_disable_status','Tắt','2016-04-09 13:46:30','2016-04-09 13:46:30'),(89,1,'','module',0,'module_Adminmenu_description','Description of Adminmenu','2016-04-09 13:46:30','2016-04-09 13:46:30'),(90,1,'','module',0,'module_Article_description','Description of Article','2016-04-09 13:46:30','2016-04-09 13:46:30'),(91,1,'','module',0,'module_Banner_description','Description of Banner','2016-04-09 13:46:30','2016-04-09 13:46:30'),(92,1,'','module',0,'module_enable_admin','Bật Admin','2016-04-09 13:46:30','2016-04-09 13:46:30'),(93,1,'','module',0,'module_Category_description','Description of Category','2016-04-09 13:46:30','2016-04-09 13:46:30'),(94,1,'','module',0,'module_File_description','Chức năng quản lý file & folder trong VCMS','2016-04-09 13:46:30','2016-04-10 19:15:03'),(95,1,'','module',0,'module_Frontpage_description','Description of Frontpage','2016-04-09 13:46:30','2016-04-09 13:46:30'),(96,1,'','module',0,'module_Helper_description','Description of Helper','2016-04-09 13:46:30','2016-04-09 13:46:30'),(97,1,'','module',0,'module_Label_description','Description of Label','2016-04-09 13:46:30','2016-04-09 13:46:30'),(98,1,'','module',0,'module_Language_description','Description of Language','2016-04-09 13:46:30','2016-04-09 13:46:30'),(99,1,'','module',0,'module_Menu_description','Description of Menu','2016-04-09 13:46:30','2016-04-09 13:46:30'),(100,1,'','module',0,'module_Module_description','Description of Module','2016-04-09 13:46:30','2016-04-09 13:46:30'),(101,1,'','module',0,'module_Path_description','Description of Path','2016-04-09 13:46:30','2016-04-09 13:46:30'),(102,1,'','module',0,'module_Permission_description','Description of Permission','2016-04-09 13:46:30','2016-04-09 13:46:30'),(103,1,'','module',0,'module_Project_description','Description of Project','2016-04-09 13:46:30','2016-04-09 13:46:30'),(104,1,'','module',0,'module_Setting_description','Description of Setting','2016-04-09 13:46:30','2016-04-09 13:46:30'),(105,1,'','module',0,'module_Supportonline_description','Description of Supportonline','2016-04-09 13:46:30','2016-04-09 13:46:30'),(106,1,'','module',0,'module_Tag_description','Description of Tag','2016-04-09 13:46:30','2016-04-09 13:46:30'),(107,1,'','module',0,'module_Virtual_description','Description of Virtual','2016-04-09 13:46:30','2016-04-09 13:46:30'),(108,1,'','file',0,'file_types_header','Quản lý loại file','2016-04-09 13:46:40','2016-04-09 13:46:40'),(109,1,'','file',0,'file_types_create','Tạo loại file mới','2016-04-09 13:46:40','2016-04-09 13:46:40'),(110,1,'','file',0,'file_type_name','Tên loại file','2016-04-09 13:46:40','2016-04-09 13:46:40'),(111,1,'','file',0,'file_types_extension','Phần mở rộng của file','2016-04-09 13:46:40','2016-04-09 13:46:40'),(112,1,'','file',0,'file_types_extension_help','Chỉ chấp nhận các ký tự chữ và số','2016-04-09 13:46:40','2016-04-09 13:46:40'),(113,1,'','file',0,'file_types_mime_type','Mime type','2016-04-09 13:46:40','2016-04-09 13:46:40'),(114,1,'','file',0,'file_types_icon','Biểu tượng','2016-04-09 13:46:40','2016-04-09 13:46:40'),(115,1,'','file',0,'file_types_order','Thứ tự','2016-04-09 13:46:40','2016-04-09 13:46:40'),(116,1,'','file',0,'file_types_status','Trạng thái','2016-04-09 13:46:40','2016-04-09 13:46:40'),(117,1,'','global',0,'global_add','Thêm mới','2016-04-09 13:46:40','2016-04-09 13:46:40'),(118,1,'','global',0,'global_reset_button','Nhập lại','2016-04-09 13:46:40','2016-04-09 13:46:40'),(119,1,'','file',0,'file_types_list','Danh sách loại file','2016-04-09 13:46:40','2016-04-09 13:46:40'),(120,1,'','global',0,'global_icon','Icon','2016-04-09 13:46:40','2016-04-09 13:46:40'),(121,1,'','file',0,'file_types_name','Tên loại file','2016-04-09 13:46:40','2016-04-09 13:46:40'),(122,1,'','file',0,'file_types_extensions','Phần mở rộng','2016-04-09 13:46:40','2016-04-09 13:46:40'),(123,1,'','types',0,'types_types_add_success','Thêm loại file thành công.','2016-04-09 13:47:13','2016-04-09 13:47:13'),(124,1,'','file',0,'file_types_btn_active','Loại file này đang được kích hoạt, bấm vào đây để TẮT','2016-04-09 13:47:13','2016-04-09 13:47:13'),(125,1,'','file',0,'file_upload_success','Tải file lên thành công.','2016-04-09 13:48:11','2016-04-09 13:48:11'),(126,1,'','file',0,'file_view_image','Xem hình đầy đủ','2016-04-09 13:48:11','2016-04-09 13:48:11'),(127,1,'','file',0,'file_rename_file','Đổi tên file','2016-04-09 13:48:11','2016-04-09 13:48:11'),(128,1,'','file',0,'file_delete_file','Xóa file','2016-04-09 13:48:11','2016-04-09 13:48:11'),(129,1,'','file',0,'file_select_representative','Chọn file đại diện','2016-04-09 13:48:24','2016-04-09 13:48:24'),(130,1,'','global',0,'global_title','Tiêu đề','2016-04-09 13:48:24','2016-04-09 13:48:24'),(131,1,'','global',0,'global_description','Mô tả','2016-04-09 13:48:24','2016-04-09 13:48:24'),(132,1,'','global',0,'global_alt','Nội dung thay thế','2016-04-09 13:48:24','2016-04-09 13:48:24'),(133,1,'','global',0,'global_url','Liên kết URL','2016-04-09 13:48:24','2016-04-09 13:48:24'),(134,1,'','file',0,'file_delete_file_success','Xóa file \"%s\" thành công','2016-04-10 11:46:21','2016-04-10 11:46:21'),(135,1,'','supportonline',1,'supportonline_yahoo','Gửi tin nhắn thông qua Yahoo','2016-04-10 12:35:29','2016-04-10 12:35:29'),(136,1,'','setting',0,'setting_index_header','Quản lý cấu hình','2016-04-10 13:51:59','2016-04-10 13:51:59'),(137,1,'','setting',0,'setting_group_root_title','Nhóm cấu hình gốc','2016-04-10 13:51:59','2016-04-10 13:51:59'),(138,1,'','setting',0,'setting_create','Thêm mới cấu hình','2016-04-10 13:51:59','2016-04-10 13:51:59'),(139,1,'','setting',0,'setting_quick_update','Cập nhật nhanh cấu hình này','2016-04-10 13:51:59','2016-04-10 13:51:59'),(140,1,'','setting',0,'setting_quick_delete','Xóa nhanh cấu hình này','2016-04-10 13:51:59','2016-04-10 13:51:59'),(141,1,'','setting',0,'setting_button_move_group','Chuyển nhóm','2016-04-10 13:51:59','2016-04-10 13:51:59'),(142,1,'','setting',0,'setting_button_multi_delete','Xóa hết các cấu hình đã chọn','2016-04-10 13:51:59','2016-04-10 13:51:59'),(143,1,'','menu',0,'menu_nav','Quản lý menu','2016-04-10 13:52:07','2016-04-10 13:52:07'),(144,1,'','menu',0,'menu_header','Quản lý Menu','2016-04-10 13:52:08','2016-04-10 13:52:08'),(145,1,'','menu',0,'menu_choose_menu','Chọn menu để chỉnh sửa','2016-04-10 13:52:08','2016-04-10 13:52:08'),(146,1,'','menu',0,'menu_or_create_new','Hoặc tạo menu mới','2016-04-10 13:52:08','2016-04-10 13:52:08'),(147,1,'','menu',0,'menu_btn_choose','Chọn','2016-04-10 13:52:08','2016-04-10 13:52:08'),(148,1,'','menu',0,'menu_title','Tiêu đề','2016-04-10 13:52:08','2016-04-10 13:52:08'),(149,1,'','menu',0,'menu_btn_add','Thêm','2016-04-10 13:52:08','2016-04-10 13:52:08'),(150,1,'','menu',0,'menu_create_title','Thêm Vào Menu','2016-04-10 13:52:08','2016-04-10 13:52:08'),(151,1,'','menu',0,'menu_custom_link','Liên kết tuỳ chỉnh','2016-04-10 13:52:08','2016-04-10 13:52:08'),(152,1,'','menus',0,'menus_title','Tiêu đề','2016-04-10 13:52:08','2016-04-10 13:52:08'),(153,1,'','menus',0,'menus_title_placeholder','Nhập vào tiêu đề','2016-04-10 13:52:08','2016-04-10 13:52:08'),(154,1,'','menus',0,'menus_url','Link','2016-04-10 13:52:08','2016-04-10 13:52:08'),(155,1,'','menus',0,'menus_url_placeholder','http://','2016-04-10 13:52:08','2016-04-10 13:52:08'),(156,1,'','menu',0,'menu_article_list','Bài viết','2016-04-10 13:52:08','2016-04-10 13:52:08'),(157,1,'','menu',0,'menu_recent_article','Mới nhất','2016-04-10 13:52:08','2016-04-10 13:52:08'),(158,1,'','menu',0,'menu_search_article','Tìm kiếm','2016-04-10 13:52:08','2016-04-10 13:52:08'),(159,1,'','menu',0,'menu_check_all','Chọn tất cả','2016-04-10 13:52:08','2016-04-10 13:52:08'),(160,1,'','menus',0,'menus_search_article_title','Nhập vào tiêu đề tìm kiếm','2016-04-10 13:52:08','2016-04-10 13:52:08'),(161,1,'','menu',0,'menu_article_search_btn','Tìm','2016-04-10 13:52:08','2016-04-10 13:52:08'),(162,1,'','menu',0,'menu_category_list','Danh mục','2016-04-10 13:52:08','2016-04-10 13:52:08'),(163,1,'','menu',0,'menu_structure','Điều Chỉnh Cấu Trúc','2016-04-10 13:52:08','2016-04-10 13:52:08'),(164,1,'','menu',0,'menu_btn_save','Lưu chỉnh sửa cho menu này','2016-04-10 13:52:08','2016-04-10 13:52:08'),(165,1,'','menu',0,'menu_btn_delete','Xoá menu này','2016-04-10 13:52:08','2016-04-10 13:52:08'),(166,1,'','menu',0,'menu_object_type','Loại đối tượng liên kết','2016-04-10 13:52:08','2016-04-10 13:52:08'),(167,1,'','menu',0,'menu_choose_target','Chọn cách mở','2016-04-10 13:52:08','2016-04-10 13:52:08'),(168,1,'','menu',0,'menu_item_btn_edit','Đổi tiêu đề','2016-04-10 13:52:08','2016-04-10 13:52:08'),(169,1,'','menu',0,'menu_item_btn_delete','Xoá thành phần này','2016-04-10 13:52:08','2016-04-10 13:52:08'),(170,1,'','menu',0,'menu_target_save','Cách mở đã được chỉnh sang kiểu','2016-04-10 13:52:08','2016-04-10 13:52:08'),(171,1,'','global',0,'global_search_placeholder','Tìm kiếm','2016-04-10 13:52:31','2016-04-10 13:52:31'),(172,1,'','home',0,'home_main_title','VĂN PHÒNG LUẬT SƯ UY TÍN, CHUYÊN NGHIỆP: CHUYÊN TƯ VẤN CÁC THỦ TỤC PHÁP LÝ','2016-04-10 13:52:31','2016-04-10 13:52:31'),(173,1,'','global',1,'global_company_name','CÔNG TY LUẬT THE LIGHT','2016-04-10 14:07:48','2016-04-10 14:07:48'),(174,1,'','global',1,'global_company_address','Trụ sở tầng 8 Tòa nhà CTM &nbsp;số 299 Đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội','2016-04-10 14:07:48','2016-04-10 14:07:48'),(175,1,'','global',1,'global_company_phone','Điện thoại: (+84-4) 6328 6666; (+84-4) 6682 6868','2016-04-10 14:07:48','2016-04-10 14:07:48'),(176,1,'','global',0,'global_company_name','CÔNG TY LUẬT THE LIGHT','2016-04-10 15:58:46','2016-04-10 15:58:46'),(177,1,'','global',0,'global_company_address','Trụ sở tầng 8 Tòa nhà CTM &nbsp;số 299 Đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội','2016-04-10 15:58:46','2016-04-10 15:58:46'),(178,1,'','global',0,'global_company_phone','Điện thoại: (+84-4) 6328 6666; (+84-4) 6682 6868','2016-04-10 15:58:46','2016-04-10 15:58:46'),(179,1,'','setting',0,'setting_update_success','Cập nhật cấu hình thành công','2016-04-10 16:00:40','2016-04-10 16:00:40'),(180,1,'','module',0,'module_enable_public_success','Module [%s] được %s%s thành công.','2016-04-10 17:34:30','2016-04-10 17:34:30'),(181,1,'','module',0,'module_disable_public','Tắt Public','2016-04-10 17:34:31','2016-04-10 17:34:31'),(183,1,'','announcement',0,'announcement_nav','Announcement','2016-04-10 17:47:40','2016-04-10 17:47:40'),(184,1,'','adminmenu',0,'adminmenu_index_header','Quản lý menu admin','2016-04-10 18:57:52','2016-04-10 18:57:52'),(185,1,'','adminmenu',0,'adminmenu_create','Tạo Menu mới','2016-04-10 18:57:52','2016-04-10 18:57:52'),(186,1,'','adminmenu',0,'adminmenu_title','Tiêu đề','2016-04-10 18:57:52','2016-04-10 18:57:52'),(187,1,'','adminmenu',0,'adminmenu_parent','Menu cha','2016-04-10 18:57:52','2016-04-10 18:57:52'),(188,1,'','adminmenu',0,'adminmenu_root','Root','2016-04-10 18:57:52','2016-04-10 18:57:52'),(189,1,'','adminmenu',0,'adminmenu_parent_help','Chọn menu cha','2016-04-10 18:57:52','2016-04-10 18:57:52'),(190,1,'','adminmenu',0,'adminmenu_path','Đường dẫn','2016-04-10 18:57:52','2016-04-10 18:57:52'),(191,1,'','adminmenu',0,'adminmenu_path_help','Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index','2016-04-10 18:57:52','2016-04-10 18:57:52'),(192,1,'','adminmenu',0,'adminmenu_icon','Biểu tượng','2016-04-10 18:57:52','2016-04-10 18:57:52'),(193,1,'','adminmenu',0,'adminmenu_order','Thứ tự','2016-04-10 18:57:52','2016-04-10 18:57:52'),(194,1,'','adminmenu',0,'adminmenu_status','Trạng thái','2016-04-10 18:57:52','2016-04-10 18:57:52'),(195,1,'','adminmenu',0,'adminmenu_add_btn','Thêm mới','2016-04-10 18:57:52','2016-04-10 18:57:52'),(196,1,'','adminmenu',0,'adminmenu_cancel_btn','Bỏ qua','2016-04-10 18:57:52','2016-04-10 18:57:52'),(197,1,'','adminmenu',0,'adminmenu_current_list','Danh sách Menu','2016-04-10 18:57:52','2016-04-10 18:57:52'),(198,1,'','adminmenu',0,'adminmenu_edit_action','Sửa','2016-04-10 18:57:52','2016-04-10 18:57:52'),(199,1,'','adminmenu',0,'adminmenu_delete_action','Xoá','2016-04-10 18:57:52','2016-04-10 18:57:52'),(200,1,'','adminmenu',0,'adminmenu_btn_active','Menu này đang được bật, bấm vào đây để TẮT','2016-04-10 18:57:52','2016-04-10 18:57:52'),(201,1,'','adminmenu',0,'adminmenu_btn_enable','Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa','2016-04-10 18:57:52','2016-04-10 18:57:52'),(202,1,'','adminmenu',0,'adminmenu_nav_edit','Chỉnh sửa menu','2016-04-10 18:58:10','2016-04-10 18:58:10'),(203,1,'','adminmenu',0,'adminmenu_edit','Chỉnh Sửa Menu: ','2016-04-10 18:58:10','2016-04-10 18:58:10'),(204,1,'','adminmenu',0,'adminmenu_edit_btn','Sửa','2016-04-10 18:58:10','2016-04-10 18:58:10'),(205,1,'','global',0,'global_cancel_button','Bỏ qua','2016-04-10 18:58:10','2016-04-10 18:58:10'),(206,1,'','adminmenu',0,'adminmenu_item_23','Trang nội dung','2016-04-10 18:58:28','2016-04-10 18:58:28'),(207,1,'','adminmenu',0,'adminmenu_edit_success','Menu %s (#%d) được cập nhật thành công','2016-04-10 18:58:28','2016-04-10 18:58:28'),(208,1,'','global',0,'global_module_not_installed','Module %s mà bạn gọi chưa được cài đặt, vui lòng tìm trong danh sách và cài đặt module này','2016-04-10 18:58:30','2016-04-10 18:58:30'),(209,1,'','module',0,'module_nav_install','Cài đặt','2016-04-10 18:58:30','2016-04-10 18:58:30'),(210,1,'','module',0,'module_install_header','Module chưa cài đặt','2016-04-10 18:58:31','2016-04-10 18:58:31'),(211,1,'','module',0,'module_install_btn','Cài đặt','2016-04-10 18:58:31','2016-04-10 18:58:31'),(212,1,'','virtual',0,'virtual_nav_index','Danh sách','2016-04-10 18:58:37','2016-04-10 18:58:37'),(213,1,'','virtual',0,'virtual_index_header','Quản lý module ảo','2016-04-10 18:58:37','2016-04-10 18:58:37'),(214,1,'','virtual',0,'virtual_create','Tạo Module Ảo','2016-04-10 18:58:37','2016-04-10 18:58:37'),(215,1,'','virtual',0,'virtual_name','Tên module','2016-04-10 18:58:37','2016-04-10 18:58:37'),(216,1,'','virtual',0,'virtual_class','Tên lớp','2016-04-10 18:58:37','2016-04-10 18:58:37'),(217,1,'','virtual',0,'virtual_description','Mô tả','2016-04-10 18:58:37','2016-04-10 18:58:37'),(218,1,'','virtual',0,'virtual_parent_class','Module vận hành','2016-04-10 18:58:37','2016-04-10 18:58:37'),(219,1,'','virtual',0,'virtual_class_help','Module có tính năng tương tự được chọn để vận hành module ảo','2016-04-10 18:58:37','2016-04-10 18:58:37'),(220,1,'','virtual',0,'virtual_status','Trạng thái','2016-04-10 18:58:37','2016-04-10 18:58:37'),(221,1,'','virtual',0,'virtual_add_btn','Thêm mới','2016-04-10 18:58:37','2016-04-10 18:58:37'),(222,1,'','virtual',0,'virtual_cancel_btn','Bỏ qua','2016-04-10 18:58:37','2016-04-10 18:58:37'),(223,1,'','virtual',0,'virtual_current_list','Danh sách module','2016-04-10 18:58:37','2016-04-10 18:58:37'),(224,1,'','virtual',0,'virtual_id','ID','2016-04-10 18:58:37','2016-04-10 18:58:37'),(225,1,'','virtual',0,'virtual_edit_action','Sửa','2016-04-10 18:58:37','2016-04-10 18:58:37'),(226,1,'','virtual',0,'virtual_delete_action','Xoá','2016-04-10 18:58:37','2016-04-10 18:58:37'),(227,1,'','virtual',0,'virtual_nav_edit','Chỉnh sửa','2016-04-10 18:58:45','2016-04-10 18:58:45'),(228,1,'','virtual',0,'virtual_edit','Chỉnh Sửa Module Ảo','2016-04-10 18:58:45','2016-04-10 18:58:45'),(229,1,'','virtual',0,'virtual_edit_btn','Sửa','2016-04-10 18:58:45','2016-04-10 18:58:45'),(230,1,'','virtual',0,'virtual_edit_success','Module ảo %s (#%d) được cập nhật thành công','2016-04-10 18:58:53','2016-04-10 18:58:53'),(231,1,'','adminmenu',0,'adminmenu_item_10','Hỏi đáp - Tư vấn','2016-04-10 18:59:13','2016-04-10 18:59:13'),(232,1,'','categories',0,'categories_header','Quản lý Danh mục','2016-04-10 19:05:59','2016-04-10 19:05:59'),(233,1,'','categories',0,'categories_create_title','Tạo Danh mục mới','2016-04-10 19:05:59','2016-04-10 19:05:59'),(234,1,'','categories',0,'categories_title','Tiêu đề','2016-04-10 19:05:59','2016-04-10 19:05:59'),(235,1,'','categories',0,'categories_required','Bắt buộc','2016-04-10 19:05:59','2016-04-10 19:05:59'),(236,1,'','categories',0,'categories_slug','SEO link','2016-04-10 19:05:59','2016-04-10 19:05:59'),(237,1,'','categories',0,'categories_parent_id','Danh mục cha','2016-04-10 19:05:59','2016-04-10 19:05:59'),(238,1,'','categories',0,'categories_intro','Intro','2016-04-10 19:05:59','2016-04-10 19:05:59'),(239,1,'','categories',0,'categories_title_tag','Tag tiêu đề','2016-04-10 19:05:59','2016-04-10 19:05:59'),(240,1,'','categories',0,'categories_keyword','Từ khóa','2016-04-10 19:05:59','2016-04-10 19:05:59'),(241,1,'','categories',0,'categories_description','Mô tả','2016-04-10 19:05:59','2016-04-10 19:05:59'),(242,1,'','categories',0,'categories_status','Trạng thái','2016-04-10 19:05:59','2016-04-10 19:05:59'),(243,1,'','categories',0,'categories_active','Kích hoạt','2016-04-10 19:05:59','2016-04-10 19:05:59'),(244,1,'','categories',0,'categories_save','Lưu','2016-04-10 19:05:59','2016-04-10 19:05:59'),(245,1,'','categories',0,'categories_cancel','Bỏ qua','2016-04-10 19:05:59','2016-04-10 19:05:59'),(246,1,'','categories',0,'categories_list','Danh sách Danh mục','2016-04-10 19:05:59','2016-04-10 19:05:59'),(247,1,'','menu',0,'menu_move_success','Vị trí mới đã được lưu','2016-04-10 19:05:59','2016-04-10 19:05:59'),(248,1,'','module',0,'module_uninstall_error','Có lỗi xảy ra trong quá trình gỡ bỏ module: %s','2016-04-10 19:11:10','2016-04-10 19:11:10'),(249,1,'','global',0,'global_item_not_exist','Không tìm thấy đối tượng với id được cung cấp','2016-04-10 19:13:23','2016-04-10 19:13:23'),(250,1,'','module',0,'module_uninstall_success','Module %s đã được gỡ bỏ thành công','2016-04-10 19:13:29','2016-04-10 19:13:29'),(251,1,'','adminmenu',0,'adminmenu_item_73','Quản lý file','2016-04-10 19:15:03','2016-04-10 19:15:03'),(252,1,'','adminmenu',0,'adminmenu_item_74','Thư mục gốc','2016-04-10 19:15:03','2016-04-10 19:15:03'),(253,1,'','adminmenu',0,'adminmenu_item_75','Loại file','2016-04-10 19:15:03','2016-04-10 19:15:03'),(254,1,'','module',0,'module_install_success','Module %s đã được cài đặt thành công','2016-04-10 19:15:03','2016-04-10 19:15:03'),(255,1,'','file',0,'file_info_title_1','','2016-04-10 19:15:42','2016-04-10 19:15:42'),(256,1,'','file',0,'file_info_desc_1','','2016-04-10 19:15:42','2016-04-10 19:15:42'),(257,1,'','file',0,'file_info_alt_1','','2016-04-10 19:15:42','2016-04-10 19:15:42'),(258,1,'','path',0,'path_update_success','Hệ thống đường dẫn được cập nhật thành công','2016-04-10 19:16:11','2016-04-10 19:16:11'),(259,1,'','path',0,'path_type_redirect','Chuyển hướng','2016-04-10 19:16:11','2016-04-10 19:16:11'),(260,1,'','home',0,'home_news','TIN TỨC PHÁP LUẬT','2016-04-10 19:50:42','2016-04-10 19:50:42'),(261,1,'','articles',0,'articles_add_success','Thêm Bài viết mới thành công!','2016-04-10 19:53:15','2016-04-10 19:53:15'),(262,1,'','module',0,'module_not_uptodate','Module này cần được cập nhật','2016-04-10 20:15:46','2016-04-10 20:15:46'),(263,1,'','module',0,'module_list','Danh sách Module','2016-04-10 20:29:39','2016-04-10 20:29:39'),(264,1,'','module',0,'module_action','Tiện ích','2016-04-10 20:29:39','2016-04-10 20:29:39'),(267,1,'','module',0,'module_upgrade_success','Module %s đã được nâng cấp thành công','2016-04-10 20:49:08','2016-04-10 20:49:08'),(268,1,'','adminmenu',0,'adminmenu_delete_success','%s (#%d) đã được xoá thành công','2016-04-10 20:52:52','2016-04-10 20:52:52'),(269,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_header\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Quản lý Bài viết','2016-04-10 21:09:42','2016-04-10 21:09:42'),(270,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_create_title\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tạo Bài viết mới','2016-04-10 21:09:42','2016-04-10 21:09:42'),(271,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_title\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tiêu đề','2016-04-10 21:09:42','2016-04-10 21:09:42'),(272,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_required\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Bắt buộc','2016-04-10 21:09:42','2016-04-10 21:09:42'),(273,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_slug\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','SEO link','2016-04-10 21:09:42','2016-04-10 21:09:42'),(274,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_slug_help\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','SEO link sẽ tự động thay đổi bằng cách thêm hậu tố nếu bị trùng lặp','2016-04-10 21:09:42','2016-04-10 21:09:42'),(275,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_categories_id\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Danh mục','2016-04-10 21:09:42','2016-04-10 21:09:42'),(276,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_intro\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Intro','2016-04-10 21:09:42','2016-04-10 21:09:42'),(277,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'noedit\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Twig_Node_Expression_Name(name: \'file_list\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','2016-04-10 21:09:42','2016-04-10 21:09:42'),(278,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_content\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Nội dung','2016-04-10 21:09:42','2016-04-10 21:09:42'),(279,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_title_tag\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tag tiêu đề','2016-04-10 21:09:42','2016-04-10 21:09:42'),(280,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_keyword\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Từ khóa','2016-04-10 21:09:42','2016-04-10 21:09:42'),(281,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_description\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Mô tả','2016-04-10 21:09:42','2016-04-10 21:09:42'),(282,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_status\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Trạng thái','2016-04-10 21:09:42','2016-04-10 21:09:42'),(283,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_active\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Kích hoạt','2016-04-10 21:09:42','2016-04-10 21:09:42'),(284,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_save\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Lưu','2016-04-10 21:09:42','2016-04-10 21:09:42'),(285,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_cancel\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Bỏ qua','2016-04-10 21:09:42','2016-04-10 21:09:42'),(286,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_search_title\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tìm kiếm','2016-04-10 21:09:42','2016-04-10 21:09:42'),(287,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_search\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tìm','2016-04-10 21:09:42','2016-04-10 21:09:42'),(288,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_list\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Danh sách Bài viết','2016-04-10 21:09:42','2016-04-10 21:09:42'),(289,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'global_order\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Thứ tự','2016-04-10 21:09:42','2016-04-10 21:09:42'),(290,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_edit\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Sửa','2016-04-10 21:09:42','2016-04-10 21:09:42'),(291,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'article_delete\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Xoá','2016-04-10 21:09:42','2016-04-10 21:09:42'),(292,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'global_button_order\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Sắp xếp','2016-04-10 21:09:42','2016-04-10 21:09:42'),(293,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'global_button_delete\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Xóa','2016-04-10 21:09:42','2016-04-10 21:09:42'),(294,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_create\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tạo Nội Dung Hướng Dẫn Mới','2016-04-10 21:09:42','2016-04-10 21:09:42'),(295,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_title\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Tiêu đề','2016-04-10 21:09:42','2016-04-10 21:09:42'),(296,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_path\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Đường dẫn','2016-04-10 21:09:42','2016-04-10 21:09:42'),(297,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_path_help\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index','2016-04-10 21:09:42','2016-04-10 21:09:42'),(298,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_content\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Nội dung','2016-04-10 21:09:42','2016-04-10 21:09:42'),(299,1,'','Twig',0,'Twig_Node_Expression_Name(name: \'helper_add_btn\', is_defined_test: false, ignore_strict_check: false, always_defined: false)','Thêm mới','2016-04-10 21:09:42','2016-04-10 21:09:42'),(340,1,'','admin',0,'admin_panel','Trang Quản Trị','2016-04-11 06:46:48','2016-04-11 06:46:48'),(341,1,'','admin',0,'admin_login','Đăng nhập','2016-04-11 06:46:48','2016-04-11 06:46:48'),(342,1,'','admin',0,'admin_forgotpass','Quên mật khẩu?','2016-04-11 06:46:48','2016-04-11 06:46:48'),(344,1,'','tag',0,'tag_index_header','Quản lý menu admin','2016-04-11 09:48:20','2016-04-11 09:48:20'),(345,1,'','tag',0,'tag_create','Tạo Thẻ mới','2016-04-11 09:48:20','2016-04-11 09:48:20'),(346,1,'','tag',0,'tag_name','Tên thẻ','2016-04-11 09:48:20','2016-04-11 09:48:20'),(347,1,'','tag',0,'tag_slug','Slug','2016-04-11 09:48:20','2016-04-11 09:48:20'),(348,1,'','tag',0,'tag_slug_help','Slug hiển thị trên đường dẫn URL khi xem nội dung tag. Ví dụ: tag-name.','2016-04-11 09:48:20','2016-04-11 09:48:20'),(349,1,'','tag',0,'tag_description','Mô tả','2016-04-11 09:48:20','2016-04-11 09:48:20'),(350,1,'','tag',0,'tag_description_help','Nội dung mô tả trên web, xuất hiện trên web cho người dùng.','2016-04-11 09:48:20','2016-04-11 09:48:20'),(351,1,'','tag',0,'tag_meta_title','Thẻ HTML title','2016-04-11 09:48:20','2016-04-11 09:48:20'),(352,1,'','tag',0,'tag_title_help','Thẻ tiêu đề (HTML title tag) hiển thị trên trình duyệt.','2016-04-11 09:48:20','2016-04-11 09:48:20'),(353,1,'','tag',0,'tag_meta_description','Meta description','2016-04-11 09:48:20','2016-04-11 09:48:20'),(354,1,'','tag',0,'tag_meta_description_help','Thẻ Meta description xuất hiện nội dung mô tả trên máy tìm kiếm.','2016-04-11 09:48:20','2016-04-11 09:48:20'),(355,1,'','tag',0,'tag_add_btn','Thêm mới','2016-04-11 09:48:20','2016-04-11 09:48:20'),(356,1,'','global',0,'global_cancel_btn','Bỏ qua','2016-04-11 09:48:20','2016-04-11 09:48:20'),(357,1,'','tag',0,'tag_current_list','Danh sách Thẻ','2016-04-11 09:48:20','2016-04-11 09:48:20'),(358,1,'','tag',0,'tag_edit_action','Sửa','2016-04-11 09:48:20','2016-04-11 09:48:20'),(359,1,'','tag',0,'tag_delete_action','Xoá','2016-04-11 09:48:20','2016-04-11 09:48:20'),(361,1,'','categories',0,'categories_edit_title','Chỉnh sửa Danh mục: ','2016-04-11 11:37:43','2016-04-11 11:37:43'),(362,1,'','language',0,'language_nav','Quản lý ngôn ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(363,1,'','language',0,'language_index_header','Quản lý ngôn ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(364,1,'','language',0,'language_create','Tạo Ngôn Ngữ Mới','2016-04-11 11:49:20','2016-04-11 11:49:20'),(365,1,'','language',0,'language_name','Ngôn ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(366,1,'','language',0,'language_name_help','Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese,...','2016-04-11 11:49:20','2016-04-11 11:49:20'),(367,1,'','language',0,'language_code','Mã ngôn ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(368,1,'','language',0,'language_code_help','Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,...','2016-04-11 11:49:20','2016-04-11 11:49:20'),(369,1,'','language',0,'language_native','Tên theo ngôn ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(370,1,'','language',0,'language_native_help','Tên ngôn ngữ theo ngôn ngữ đó. Ví dụ: Tiếng Việt,...','2016-04-11 11:49:20','2016-04-11 11:49:20'),(371,1,'','language',0,'language_status','Trạng thái','2016-04-11 11:49:20','2016-04-11 11:49:20'),(372,1,'','language',0,'language_active','Kích hoạt','2016-04-11 11:49:20','2016-04-11 11:49:20'),(373,1,'','language',0,'language_add_btn','Thêm mới','2016-04-11 11:49:20','2016-04-11 11:49:20'),(374,1,'','language',0,'language_cancel_btn','Bỏ qua','2016-04-11 11:49:20','2016-04-11 11:49:20'),(375,1,'','language',0,'language_quick_search','Tìm nhanh và dịch','2016-04-11 11:49:20','2016-04-11 11:49:20'),(376,1,'','language',0,'language_search_keywords','Nhập vào từ khoá','2016-04-11 11:49:20','2016-04-11 11:49:20'),(377,1,'','language',0,'language_btn_search','Tìm','2016-04-11 11:49:20','2016-04-11 11:49:20'),(378,1,'','language',0,'language_current_list','Danh Sách Ngôn Ngữ','2016-04-11 11:49:20','2016-04-11 11:49:20'),(379,1,'','language',0,'language_imex','Export/Import','2016-04-11 11:49:20','2016-04-11 11:49:20'),(380,1,'','language',0,'language_view_admin_action','Xem Admin','2016-04-11 11:49:20','2016-04-11 11:49:20'),(381,1,'','language',0,'language_view_public_action','Xem Public','2016-04-11 11:49:20','2016-04-11 11:49:20'),(382,1,'','language',0,'language_edit_action','Sửa','2016-04-11 11:49:20','2016-04-11 11:49:20'),(383,1,'','language',0,'language_delete_action','Xoá','2016-04-11 11:49:20','2016-04-11 11:49:20'),(384,1,'','language',0,'language_view_public_title','Xem và chỉnh sủa ngôn ngữ Public','2016-04-11 11:49:20','2016-04-11 11:49:20'),(385,1,'','language',0,'language_view_admin_title','Xem và chỉnh sủa ngôn ngữ Admin','2016-04-11 11:49:20','2016-04-11 11:49:20'),(387,1,'','permission',0,'permission_nav','Phân quyền','2016-04-12 09:49:12','2016-04-12 09:49:12'),(388,1,'','permission',0,'permission_nav_index','Danh sách quyền','2016-04-12 09:49:12','2016-04-12 09:49:12'),(389,1,'','permission',0,'permission_index_header','Phân quyền nhóm & người dùng','2016-04-12 09:49:12','2016-04-12 09:49:12'),(390,1,'','permission',0,'permission_create','Thiết lập quyền mới','2016-04-12 09:49:12','2016-04-12 09:49:12'),(391,1,'','permission',0,'permission_title','Tên phân quyền','2016-04-12 09:49:12','2016-04-12 09:49:12'),(392,1,'','permission',0,'permission_desc','Mô tả','2016-04-12 09:49:12','2016-04-12 09:49:12'),(393,1,'','permission',0,'permission_path','Đường dẫn','2016-04-12 09:49:12','2016-04-12 09:49:12'),(394,1,'','permission',0,'permission_path_help','Đường dẫn hệ thống. Ví dụ: controllername/action','2016-04-12 09:49:12','2016-04-12 09:49:12'),(395,1,'','permission',0,'permission_status','Trạng thái','2016-04-12 09:49:12','2016-04-12 09:49:12'),(396,1,'','permission',0,'permission_active','Kích hoạt','2016-04-12 09:49:12','2016-04-12 09:49:12'),(397,1,'','permission',0,'permission_add_btn','Thiết lập','2016-04-12 09:49:12','2016-04-12 09:49:12'),(398,1,'','permission',0,'permission_cancel_btn','Bỏ qua','2016-04-12 09:49:12','2016-04-12 09:49:12'),(399,1,'','permission',0,'permission_current_list','Danh Sách Quyền','2016-04-12 09:49:12','2016-04-12 09:49:12'),(400,1,'','permission',0,'permission_id','ID','2016-04-12 09:49:12','2016-04-12 09:49:12'),(401,1,'','permission',0,'permission_edit_action','Sửa','2016-04-12 09:49:12','2016-04-12 09:49:12'),(402,1,'','permission',0,'permission_delete_action','Xoá','2016-04-12 09:49:12','2016-04-12 09:49:12'),(403,1,'','categories',0,'categories_delete_success','Danh mục %s (#%d) được cập nhật thành công!','2016-04-12 10:19:01','2016-04-12 10:19:01'),(405,1,'','global',0,'global_category','Danh mục','2016-04-12 10:22:33','2016-04-12 10:22:33'),(407,1,'','global',0,'global_list','Danh sách','2016-04-12 10:22:33','2016-04-12 10:22:33'),(409,1,'','virtual',0,'virtual_add_success','Thêm module ảo thành công!','2016-04-12 10:22:33','2016-04-12 10:22:33'),(410,1,'','virtual',0,'virtual_delete_success','%s (#%d) đã được xoá thành công','2016-04-12 10:41:14','2016-04-12 10:41:14'),(411,1,'','categories',0,'categories_add_success','Thêm Danh mục mới thành công!','2016-04-12 10:46:17','2016-04-12 10:46:17'),(413,1,'','announcement',1,'announcement_nav','Announcement','2016-04-12 11:57:21','2016-04-12 11:57:21'),(414,1,'','global',1,'global_search_placeholder','Tìm kiếm','2016-04-12 11:57:21','2016-04-12 11:57:21'),(419,1,'','article',1,'article_related','Bài viết liên quan','2016-04-12 11:59:34','2016-04-12 11:59:34'),(420,1,'','article',1,'article_hot_news','Tin tức & Sự kiện nổi bật','2016-04-12 11:59:34','2016-04-12 11:59:34'),(421,1,'','path',0,'path_nav','Đường dẫn hệ thống','2016-04-12 12:09:14','2016-04-12 12:09:14'),(422,1,'','path',0,'path_nav_index','Danh sách','2016-04-12 12:09:14','2016-04-12 12:09:14'),(423,1,'','global',0,'global_content_language','Bạn đang quản trị nội dung với ngôn ngữ','2016-04-12 12:09:14','2016-04-12 12:09:14'),(424,1,'','global',0,'global_choose_content_language','Chuyển ngôn ngữ quản trị','2016-04-12 12:09:14','2016-04-12 12:09:14'),(425,1,'','admin',0,'admin_mode_swicth','Chọn chế độ quản trị','2016-04-12 12:09:14','2016-04-12 12:09:14'),(426,1,'','admin',0,'admin_mode','Mode','2016-04-12 12:09:14','2016-04-12 12:09:14'),(427,1,'','admin',0,'admin_mode_choose','Chọn chế độ quản trị','2016-04-12 12:09:14','2016-04-12 12:09:14'),(428,1,'','admin',0,'admin_mode_normal_title','Chế độ quản lý bình thường','2016-04-12 12:09:14','2016-04-12 12:09:14'),(429,1,'','admin',0,'admin_mode_normal','Bình thường','2016-04-12 12:09:14','2016-04-12 12:09:14'),(430,1,'','admin',0,'admin_mode_menu_title','Chế độ quản menu admin','2016-04-12 12:09:14','2016-04-12 12:09:14'),(431,1,'','admin',0,'admin_mode_menu','Menu admin','2016-04-12 12:09:14','2016-04-12 12:09:14'),(432,1,'','admin',0,'admin_mode_language_title','Chế độ quản lý ngôn ngữ','2016-04-12 12:09:14','2016-04-12 12:09:14'),(433,1,'','admin',0,'admin_mode_language','Ngôn ngữ','2016-04-12 12:09:14','2016-04-12 12:09:14'),(434,1,'','admin',0,'admin_mode_permission_title','Chế độ quản lý phân quyền hệ thống','2016-04-12 12:09:14','2016-04-12 12:09:14'),(435,1,'','admin',0,'admin_mode_permission','Phân quyền','2016-04-12 12:09:14','2016-04-12 12:09:14'),(436,1,'','global',0,'global_remove_permission','Gỡ bỏ đường dẫn này khỏi phân quyền','2016-04-12 12:09:14','2016-04-12 12:09:14'),(437,1,'','global',0,'global_no_helper','Trang này chưa có hướng dẫn sử dụng, bạn muốn tạo nội dung hướng dẫn?','2016-04-12 12:09:14','2016-04-12 12:09:14'),(438,1,'','admin',0,'admin_logout','Thoát','2016-04-12 12:09:14','2016-04-12 12:09:14'),(439,1,'','adminmenu',0,'adminmenu_item_26','Dịch vụ','2016-04-12 12:09:14','2016-04-12 12:11:49'),(440,1,'','adminmenu',0,'adminmenu_item_28','Danh sách Dịch vụ','2016-04-12 12:09:14','2016-04-12 12:11:43'),(441,1,'','adminmenu',0,'adminmenu_item_27','Danh mục','2016-04-12 12:09:14','2016-04-12 12:11:54'),(442,1,'','adminmenu',0,'adminmenu_item_29','Tư vấn pháp luật','2016-04-12 12:09:14','2016-04-12 12:27:01'),(443,1,'','adminmenu',0,'adminmenu_item_31','Danh sách bài viết','2016-04-12 12:09:14','2016-04-12 12:27:10'),(444,1,'','adminmenu',0,'adminmenu_item_30','Danh mục','2016-04-12 12:09:14','2016-04-12 12:27:15'),(445,1,'','adminmenu',0,'adminmenu_item_35','Thông báo','2016-04-12 12:09:14','2016-04-12 12:26:52'),(446,1,'','adminmenu',0,'adminmenu_item_32','Luật sư','2016-04-12 12:09:14','2016-04-12 12:26:32'),(447,1,'','adminmenu',0,'adminmenu_item_41','Danh mục','2016-04-12 12:09:14','2016-04-12 12:26:19'),(448,1,'','adminmenu',0,'adminmenu_item_42','Luật sư thành viên','2016-04-12 12:09:14','2016-04-12 12:26:45'),(449,1,'','adminmenu',0,'adminmenu_item_22','Thẻ nội dung','2016-04-12 12:09:14','2016-04-12 12:26:06'),(450,1,'','adminmenu',0,'adminmenu_item_8','Menu','2016-04-12 12:09:14','2016-04-12 12:09:14'),(451,1,'','adminmenu',0,'adminmenu_item_66','Hỗ trợ trực tuyến','2016-04-12 12:09:14','2016-04-12 12:25:53'),(452,1,'','adminmenu',0,'adminmenu_item_67','Nhân sự hỗ trợ','2016-04-12 12:09:14','2016-04-12 12:25:40'),(453,1,'','adminmenu',0,'adminmenu_item_68','Phòng ban','2016-04-12 12:09:14','2016-04-12 12:25:46'),(454,1,'','adminmenu',0,'adminmenu_item_13','Đường dẫn hệ thống','2016-04-12 12:09:14','2016-04-12 12:25:29'),(455,1,'','adminmenu',0,'adminmenu_item_4','Cấu hình','2016-04-12 12:09:14','2016-04-12 12:25:22'),(456,1,'','adminmenu',0,'adminmenu_item_2','Quản trị viên','2016-04-12 12:09:14','2016-04-12 12:25:16'),(457,1,'','adminmenu',0,'adminmenu_item_1','Ngôn ngữ','2016-04-12 12:09:14','2016-04-12 12:25:07'),(458,1,'','adminmenu',0,'adminmenu_item_3','Menu Admin','2016-04-12 12:09:14','2016-04-12 12:25:01'),(459,1,'','adminmenu',0,'adminmenu_item_9','Hướng dẫn sử dụng','2016-04-12 12:09:14','2016-04-12 12:24:54'),(460,1,'','adminmenu',0,'adminmenu_item_14','Phân quyền','2016-04-12 12:09:14','2016-04-12 12:24:24'),(461,1,'','adminmenu',0,'adminmenu_item_15','Danh sách quyền','2016-04-12 12:09:14','2016-04-12 12:24:30'),(462,1,'','adminmenu',0,'adminmenu_item_16','Danh sách Nhóm','2016-04-12 12:09:14','2016-04-12 12:24:40'),(463,1,'','adminmenu',0,'adminmenu_item_17','Nhóm quyền','2016-04-12 12:09:14','2016-04-12 12:24:46'),(464,1,'','adminmenu',0,'adminmenu_item_5','Module','2016-04-12 12:09:14','2016-04-12 12:09:14'),(465,1,'','adminmenu',0,'adminmenu_item_6','Danh sách Module','2016-04-12 12:09:14','2016-04-12 12:23:56'),(466,1,'','adminmenu',0,'adminmenu_item_7','Cài đặt Module','2016-04-12 12:09:14','2016-04-12 12:24:07'),(467,1,'','adminmenu',0,'adminmenu_item_21','Module Ảo','2016-04-12 12:09:14','2016-04-12 12:24:15'),(468,1,'','adminmenu',0,'adminmenu_item_43','Banner','2016-04-12 12:09:14','2016-04-12 12:09:14'),(469,1,'','adminmenu',0,'adminmenu_item_44','Danh mục','2016-04-12 12:09:14','2016-04-12 12:23:33'),(470,1,'','adminmenu',0,'adminmenu_item_45','Danh sách Banner','2016-04-12 12:09:14','2016-04-12 12:23:43'),(471,1,'','path',0,'path_index_header','Quản lý đường dẫn hệ thống','2016-04-12 12:09:14','2016-04-12 12:09:14'),(472,1,'','global',0,'global_home','Home','2016-04-12 12:09:14','2016-04-12 12:09:14'),(473,1,'','path',0,'path_create','Tạo Đường Dẫn Mới','2016-04-12 12:09:14','2016-04-12 12:09:14'),(474,1,'','path',0,'path_real','Đường dẫn nguồn','2016-04-12 12:09:14','2016-04-12 12:09:14'),(475,1,'','path',0,'path_real_help','Đường dẫn theo module hệ thống. Ví dụ: products/detail/123','2016-04-12 12:09:14','2016-04-12 12:09:14'),(476,1,'','path',0,'path_alias','Đường dẫn đích','2016-04-12 12:09:14','2016-04-12 12:09:14'),(477,1,'','path',0,'path_alias_help','Đường dẫn hiển thị. Lưu ý: Hệ thống sẽ tự động điều chỉnh nếu đường dẫn bị trùng lặp. Ví dụ: san-pham/ten-san-pham','2016-04-12 12:09:14','2016-04-12 12:09:14'),(478,1,'','path',0,'path_add_btn','Thêm mới','2016-04-12 12:09:14','2016-04-12 12:09:14'),(479,1,'','path',0,'path_cancel_btn','Bỏ qua','2016-04-12 12:09:14','2016-04-12 12:09:14'),(480,1,'','path',0,'path_current_list','Danh sách đường dẫn','2016-04-12 12:09:14','2016-04-12 12:09:14'),(481,1,'','path',0,'path_search','Tìm kiếm','2016-04-12 12:09:14','2016-04-12 12:09:14'),(482,1,'','path',0,'path_search_placeholder','Nhập vào đường dẫn','2016-04-12 12:09:14','2016-04-12 12:09:14'),(483,1,'','path',0,'path_btn_search','Tìm','2016-04-12 12:09:14','2016-04-12 12:09:14'),(484,1,'','path',0,'path_id','ID','2016-04-12 12:09:14','2016-04-12 12:09:14'),(485,1,'','path',0,'path_type','Loại','2016-04-12 12:09:14','2016-04-12 12:09:14'),(486,1,'','path',0,'path_delete_action','Xoá','2016-04-12 12:09:14','2016-04-12 12:09:14'),(487,1,'','path',0,'path_type_noredirect','Đích','2016-04-12 12:09:14','2016-04-12 12:09:14'),(488,1,'','path',0,'path_view_switch','Chuyển đổi kiểu hiển thị theo nội dung hoặc nguồn/đích','2016-04-12 12:09:14','2016-04-12 12:09:14'),(489,1,'','global',0,'global_block_page_msg','Processing...','2016-04-12 12:09:14','2016-04-12 12:09:14'),(490,1,'','helper',0,'helper_create','Tạo Nội Dung Hướng Dẫn Mới','2016-04-12 12:09:14','2016-04-12 12:09:14'),(491,1,'','helper',0,'helper_title','Tiêu đề','2016-04-12 12:09:14','2016-04-12 12:09:14'),(492,1,'','helper',0,'helper_path','Đường dẫn','2016-04-12 12:09:14','2016-04-12 12:09:14'),(493,1,'','helper',0,'helper_path_help','Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index','2016-04-12 12:09:14','2016-04-12 12:09:14'),(494,1,'','helper',0,'helper_content','Nội dung','2016-04-12 12:09:14','2016-04-12 12:09:14'),(495,1,'','helper',0,'helper_add_btn','Thêm mới','2016-04-12 12:09:14','2016-04-12 12:09:14'),(496,1,'','global',0,'global_object','Đối tượng','2016-04-12 12:09:39','2016-04-12 12:09:39'),(497,1,'','path',0,'path_delete_success','%s (#%d) đã được xoá thành công','2016-04-12 12:09:39','2016-04-12 12:09:39'),(498,1,'','virtual',0,'virtual_nav','Module ảo','2016-04-12 12:09:51','2016-04-12 12:09:51'),(499,1,'','article',0,'article_header','Quản lý Bài viết','2016-04-12 12:09:52','2016-04-12 12:09:52'),(500,1,'','article',0,'article_search_title','Tìm kiếm','2016-04-12 12:09:52','2016-04-12 12:09:52'),(501,1,'','article',0,'article_search_title_placeholder','Nhập vào tiêu đề','2016-04-12 12:09:52','2016-04-12 12:09:52'),(502,1,'','article',0,'article_search','Tìm','2016-04-12 12:09:52','2016-04-12 12:09:52'),(503,1,'','article',0,'article_list','Danh sách Bài viết','2016-04-12 12:09:52','2016-04-12 12:09:52'),(504,1,'','article',0,'article_btn_create','Thêm mới','2016-04-12 12:09:52','2016-04-12 12:09:52'),(505,1,'','article',0,'article_picture','Hình','2016-04-12 12:09:52','2016-04-12 12:09:52'),(506,1,'','article',0,'article_title','Tiêu đề','2016-04-12 12:09:52','2016-04-12 12:09:52'),(507,1,'','article',0,'article_author','Người gửi','2016-04-12 12:09:52','2016-04-12 12:09:52'),(508,1,'','article',0,'article_category','Danh mục ','2016-04-12 12:09:52','2016-04-12 12:09:52'),(509,1,'','article',0,'article_published','Thời gian đăng','2016-04-12 12:09:52','2016-04-12 12:09:52'),(510,1,'','article',0,'article_status','Trạng thái','2016-04-12 12:09:52','2016-04-12 12:09:52'),(511,1,'','article',0,'article_edit','Sửa','2016-04-12 12:09:52','2016-04-12 12:09:52'),(512,1,'','article',0,'article_delete','Xoá','2016-04-12 12:09:52','2016-04-12 12:09:52'),(513,1,'','global',0,'global_btn_active','Trạng thái đang bật, bấm vào đây để TẮT','2016-04-12 12:09:52','2016-04-12 12:09:52'),(514,1,'','global',0,'global_button_delete_title','Xóa hết các mục đã chọn','2016-04-12 12:09:52','2016-04-12 12:09:52'),(515,1,'','global',0,'global_button_delete','Xóa','2016-04-12 12:09:52','2016-04-12 12:09:52'),(516,1,'','file',0,'file_data_change_representative_success','Thay đổi file đại diện thành công','2016-04-12 12:09:52','2016-04-12 12:09:52'),(517,1,'','file',0,'file_data_delete_sucess','Xóa file thành công','2016-04-12 12:09:52','2016-04-12 12:09:52'),(518,1,'','global',0,'global_disable_success','Chuyển sang trạng thái vô hiệu hóa thành công','2016-04-12 12:09:52','2016-04-12 12:09:52'),(519,1,'','global',0,'global_btn_disable','Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt','2016-04-12 12:09:52','2016-04-12 12:09:52'),(520,1,'','global',0,'global_enable_success','Chuyển sang trạng thái kích hoạt thành công','2016-04-12 12:09:52','2016-04-12 12:09:52'),(521,1,'','global',0,'global_btn_enable','Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa','2016-04-12 12:09:52','2016-04-12 12:09:52'),(522,1,'','global',0,'global_delete_confirm','Xác nhận xoá:','2016-04-12 12:09:52','2016-04-12 12:09:52'),(523,1,'','global',0,'global_delete_confirm_msg','Bạn có chắc muốn xoá đối tượng này','2016-04-12 12:09:52','2016-04-12 12:09:52'),(524,1,'','global',0,'global_confirm_no','Không','2016-04-12 12:09:52','2016-04-12 12:09:52'),(525,1,'','global',0,'global_confirm_yes','Có','2016-04-12 12:09:52','2016-04-12 12:09:52'),(526,1,'','helper',0,'helper_edit','Chỉnh Nội Dung Hướng Dẫn','2016-04-12 12:10:10','2016-04-12 12:10:10'),(527,1,'','helper',0,'helper_edit_btn','Sửa','2016-04-12 12:10:10','2016-04-12 12:10:10'),(528,1,'','categories',0,'categories_edit_success','Danh mục %s (#%d) được cập nhật thành công!','2016-04-12 12:10:12','2016-04-12 12:10:12'),(529,1,'','path',0,'path_add_success','Thêm đường dẫn mới thành công','2016-04-12 12:10:48','2016-04-12 12:10:48'),(530,1,'','adminmenu',0,'adminmenu_method_drag','Thay đổi vị trí','2016-04-12 12:11:30','2016-04-12 12:11:30'),(531,1,'','adminmenu',0,'adminmenu_method_name','Chỉnh sửa tên','2016-04-12 12:11:30','2016-04-12 12:11:30'),(532,1,'','adminmenu',0,'adminmenu_method_path','Sửa đường dẫn','2016-04-12 12:11:30','2016-04-12 12:11:30'),(533,1,'','adminmenu',0,'adminmenu_nav','Quản lý menu admin','2016-04-12 12:11:32','2016-04-12 12:11:32'),(534,1,'','consulting',1,'consulting_nav','Consulting','2016-04-12 12:27:43','2016-04-12 12:27:43'),(535,1,'','global',0,'global_edit','Sửa','2016-04-12 12:57:07','2016-04-12 12:57:07'),(536,1,'','global',0,'global_delete','Xóa','2016-04-12 12:57:07','2016-04-12 12:57:07'),(537,1,'','setting',0,'setting_groups_delete_success','Xóa nhóm cấu hình thành công','2016-04-12 12:57:11','2016-04-12 12:57:11'),(538,1,'','service',1,'service_nav','Service','2016-04-12 13:00:11','2016-04-12 13:00:11'),(539,1,'','article',0,'article_edit_title','Chỉnh sửa Bài viết: ','2016-04-12 13:22:54','2016-04-12 13:22:54'),(540,1,'','article',0,'article_required','Bắt buộc','2016-04-12 13:22:54','2016-04-12 13:22:54'),(541,1,'','article',0,'article_title_placeholder','Nhập vào tên bài viết','2016-04-12 13:22:54','2016-04-12 13:22:54'),(542,1,'','article',0,'article_title_help','Tên bài viết hiển thị trên trang nội dung','2016-04-12 13:22:54','2016-04-12 13:22:54'),(543,1,'','article',0,'article_title_tag','Thẻ tiêu đề','2016-04-12 13:22:54','2016-04-12 13:22:54'),(544,1,'','article',0,'article_titletag_help','Thẻ tiêu đề &lt;title&gt; hiển thị trên trình duyệt','2016-04-12 13:22:54','2016-04-12 13:22:54'),(545,1,'','article',0,'article_slug','SEO link','2016-04-12 13:22:54','2016-04-12 13:22:54'),(546,1,'','article',0,'article_seolink_placeholder','ten-bai-viet','2016-04-12 13:22:54','2016-04-12 13:22:54'),(547,1,'','article',0,'article_slug_help','SEO link tự động thêm hậu tố nếu bị trùng lặp','2016-04-12 13:22:54','2016-04-12 13:22:54'),(548,1,'','article',0,'article_keyword','Từ khóa','2016-04-12 13:22:54','2016-04-12 13:22:54'),(549,1,'','article',0,'article_keyword_help','Từ khoá cho thẻ meta keywords, thường không được ứng dụng','2016-04-12 13:22:54','2016-04-12 13:22:54'),(550,1,'','article',0,'article_intro','Giới thiệu ngắn','2016-04-12 13:22:54','2016-04-12 13:22:54'),(551,1,'','article',0,'article_intro_help','Xuất hiện ở các trang danh sách bài viết','2016-04-12 13:22:54','2016-04-12 13:22:54'),(552,1,'','article',0,'article_description','Mô tả','2016-04-12 13:22:54','2016-04-12 13:22:54'),(553,1,'','article',0,'article_description_help','Mô tả cho meta description, xuất hiện trên Search Engine','2016-04-12 13:22:54','2016-04-12 13:22:54'),(554,1,'','article',0,'article_content','Nội dung','2016-04-12 13:22:54','2016-04-12 13:22:54'),(555,1,'','article',0,'article_publish_time','Thời gian đăng bài','2016-04-12 13:22:54','2016-04-12 13:22:54'),(556,1,'','article',0,'article_publish_date','Chọn ngày','2016-04-12 13:22:54','2016-04-12 13:22:54'),(557,1,'','article',0,'article_categories_id','Danh mục','2016-04-12 13:22:54','2016-04-12 13:22:54'),(558,1,'','tag',0,'tag_form_input','Thẻ nội dung','2016-04-12 13:22:54','2016-04-12 13:22:54'),(559,1,'','tag',0,'tag_form_placeholder','Nhập vào thẻ hoặc chọn bên dưới','2016-04-12 13:22:54','2016-04-12 13:22:54'),(560,1,'','article',0,'article_active','Kích hoạt','2016-04-12 13:22:54','2016-04-12 13:22:54'),(561,1,'','file',0,'file_list','Danh sách file','2016-04-12 13:22:54','2016-04-12 13:22:54'),(562,1,'','article',0,'article_save','Lưu','2016-04-12 13:22:54','2016-04-12 13:22:54'),(563,1,'','article',0,'article_cancel','Bỏ qua','2016-04-12 13:22:54','2016-04-12 13:22:54'),(564,1,'','path',0,'path_real_alias_empty','Đường dẫn nguồn và đích không được để trống','2016-04-12 13:22:56','2016-04-12 13:22:56'),(565,1,'','article',0,'article_add_no_category','Bạn chưa chọn danh mục nào','2016-04-12 13:23:17','2016-04-12 13:23:17'),(566,1,'','page',1,'page_nav','Page','2016-04-12 13:25:42','2016-04-12 13:25:42'),(567,1,'','menu',0,'menu_item_btn_save','Lưu','2016-04-12 13:25:59','2016-04-12 13:25:59'),(568,1,'','menu',0,'menu_item_btn_cancel','Bỏ qua','2016-04-12 13:25:59','2016-04-12 13:25:59'),(569,1,'','menu',0,'menu_title_save_error','Quá trình lưu bị lỗi, vui lòng thử lại!','2016-04-12 13:25:59','2016-04-12 13:25:59'),(570,1,'','menu',0,'menu_title_save','Tiêu đề đã được lưu','2016-04-12 13:25:59','2016-04-12 13:25:59'),(571,1,'','global',0,'global_paging_no','Trang','2016-04-12 13:42:36','2016-04-12 13:42:36'),(572,1,'','home',1,'home_main_title','VĂN PHÒNG LUẬT SƯ UY TÍN, CHUYÊN NGHIỆP: CHUYÊN TƯ VẤN CÁC THỦ TỤC PHÁP LÝ','2016-04-12 13:45:17','2016-04-12 13:45:17'),(573,1,'','home',1,'home_news','TIN TỨC PHÁP LUẬT','2016-04-12 13:45:17','2016-04-12 13:45:17'),(574,1,'','path',0,'path_confirm','Xác nhận chuyển hướng','2016-04-12 14:25:47','2016-04-12 14:25:47'),(575,1,'','path',0,'path_input_header','Đường dẫn đã nhập','2016-04-12 14:25:47','2016-04-12 14:25:47'),(576,1,'','path',0,'path_input_real','Đường dẫn nguồn','2016-04-12 14:25:47','2016-04-12 14:25:47'),(577,1,'','path',0,'path_input_alias','Đường dẫn đích','2016-04-12 14:25:47','2016-04-12 14:25:47'),(578,1,'','path',0,'path_confirm_1','Bạn đang muốn chuyển hướng từ <b class=\"text-red\">%s</b> đến <b class=\"text-green\">%s</b>. Tuy nhiên, các đường dẫn dưới đây:','2016-04-12 14:25:47','2016-04-12 14:25:47'),(579,1,'','path',0,'path_original_path','Đường dẫn gốc','2016-04-12 14:25:47','2016-04-12 14:25:47'),(580,1,'','path',0,'path_transfer_to','Đang được chuyển hướng đến','2016-04-12 14:25:47','2016-04-12 14:25:47'),(581,1,'','path',0,'path_confirm_option','Vui lòng chọn phương án dưới đây','2016-04-12 14:25:47','2016-04-12 14:25:47'),(582,1,'','path',0,'path_choose_content','Chọn nội dung hiển thị','2016-04-12 14:25:47','2016-04-12 14:25:47'),(583,1,'','path',0,'path_check_live','Kiểm tra đường dẫn này','2016-04-12 14:25:47','2016-04-12 14:25:47'),(584,1,'','path',0,'path_view_help','Một trong hai đường dẫn trên có khả năng đang chứa nội dung. Bạn cần kiểm tra kỹ lưỡng và chọn nội dung hiển thị trước khi thực hiện tác vụ kế tiếp, nội dung còn lại sẽ bị loại bỏ','2016-04-12 14:25:47','2016-04-12 14:25:47'),(585,1,'','path',0,'path_choose_destination','Chọn đường dẫn đích','2016-04-12 14:25:47','2016-04-12 14:25:47'),(586,1,'','path',0,'path_input_new','Hoặc chỉ đường dẫn <b class=\"text-red\">%s</b> chuyển đến','2016-04-12 14:25:47','2016-04-12 14:25:47'),(587,1,'','path',0,'path_input_new_holder','Nhập vào đường dẫn đích mới','2016-04-12 14:25:47','2016-04-12 14:25:47'),(588,1,'','path',0,'path_confirm_btn','Xác nhận','2016-04-12 14:25:47','2016-04-12 14:25:47'),(589,1,'','path',0,'path_confirm_cancel','Bỏ qua','2016-04-12 14:25:47','2016-04-12 14:25:47'),(590,1,'','admin',0,'admin_email','Email','2016-04-12 15:55:34','2016-04-12 15:55:34'),(591,1,'','admin',0,'admin_password','Mật khẩu','2016-04-12 15:55:34','2016-04-12 15:55:34'),(592,1,'','global',0,'global_add_permission','Thiết lập đường dẫn này vào phân quyền','2016-04-12 15:55:47','2016-04-12 15:55:47'),(593,1,'','admin',0,'admin_myaccount','Tài khoản','2016-04-12 15:55:47','2016-04-12 15:55:47'),(594,1,'','admin',0,'admin_header','Quản lý Admin','2016-04-12 15:55:47','2016-04-12 15:55:47'),(595,1,'','admin',0,'admin_create_title','Tạo Admin mới','2016-04-12 15:55:47','2016-04-12 15:55:47'),(596,1,'','admin',0,'admin_required','Bắt buộc','2016-04-12 15:55:47','2016-04-12 15:55:47'),(597,1,'','admin',0,'admin_confirm_password','Nhập lại Mật khẩu','2016-04-12 15:55:47','2016-04-12 15:55:47'),(598,1,'','admin',0,'admin_first_name','Tên','2016-04-12 15:55:47','2016-04-12 15:55:47'),(599,1,'','admin',0,'admin_last_name','Họ','2016-04-12 15:55:47','2016-04-12 15:55:47'),(600,1,'','admin',0,'admin_language','Ngôn ngữ sử dụng','2016-04-12 15:55:47','2016-04-12 15:55:47'),(601,1,'','admin',0,'admin_status','Trạng thái','2016-04-12 15:55:47','2016-04-12 15:55:47'),(602,1,'','admin',0,'admin_active','Kích hoạt','2016-04-12 15:55:47','2016-04-12 15:55:47'),(603,1,'','admin',0,'admin_save','Lưu','2016-04-12 15:55:47','2016-04-12 15:55:47'),(604,1,'','admin',0,'admin_cancel','Bỏ qua','2016-04-12 15:55:47','2016-04-12 15:55:47'),(605,1,'','admin',0,'admin_list','Danh sách','2016-04-12 15:55:47','2016-04-12 15:55:47'),(606,1,'','admin',0,'admin_edit','Sửa','2016-04-12 15:55:47','2016-04-12 15:55:47'),(607,1,'','admin',0,'admin_delete','Xoá','2016-04-12 15:55:47','2016-04-12 15:55:47'),(608,1,'','admin',0,'admin_confirm_delete','Bạn có thật sự muốn xóa?','2016-04-12 15:55:47','2016-04-12 15:55:47'),(609,1,'','helper',0,'helper_cancel_btn','Bỏ qua','2016-04-12 15:55:47','2016-04-12 15:55:47'),(611,1,'','module',0,'module_FContact_title','Quản trị Form liên hệ','2016-04-12 16:00:28','2016-04-12 16:00:28'),(612,1,'','module',0,'module_FContact_description','Module quản lý danh sách khách hàng liên hệ','2016-04-12 16:00:28','2016-04-12 16:00:28'),(613,1,'','home',1,'home_consulting','HỎI ĐÁP - TƯ VẤN','2016-04-12 16:35:53','2016-04-12 16:35:53'),(614,1,'','article',1,'article_view','Xem bài viết','2016-04-12 16:49:06','2016-04-12 16:49:06');
/*!40000 ALTER TABLE `vcms_lang_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_languages`
--

DROP TABLE IF EXISTS `vcms_languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_languages` (
  `languages_id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `languages_code` varchar(8) NOT NULL COMMENT 'Mã languages',
  `languages_name` varchar(64) DEFAULT NULL COMMENT 'Tên languages',
  `languages_native` varchar(64) DEFAULT NULL COMMENT 'Tên gốc languages',
  `languages_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `languages_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `languages_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`languages_id`),
  UNIQUE KEY `id_UNIQUE` (`languages_id`),
  UNIQUE KEY `code` (`languages_code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_languages`
--

LOCK TABLES `vcms_languages` WRITE;
/*!40000 ALTER TABLE `vcms_languages` DISABLE KEYS */;
INSERT INTO `vcms_languages` VALUES (1,'vi','Vietnamese','Tiếng Việt',1,'2016-04-06 13:36:31','2016-04-06 13:36:31'),(2,'en','English','English',1,'2016-04-06 13:36:31','2016-04-06 13:36:31'),(3,'ja','Japanese','日本語',1,'2016-04-06 13:36:31','2016-04-06 13:36:31'),(4,'ko','Korean','한국어',1,'2016-04-06 13:36:31','2016-04-06 13:36:31'),(5,'zh','Chinese','简体中文',1,'2016-04-06 13:36:31','2016-04-06 13:36:31');
/*!40000 ALTER TABLE `vcms_languages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_menus`
--

DROP TABLE IF EXISTS `vcms_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_menus` (
  `menus_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `menus_parent_id` int(11) unsigned NOT NULL COMMENT 'Id cha của menu',
  `menus_left` int(11) unsigned NOT NULL COMMENT 'Menu trái',
  `menus_right` int(11) unsigned NOT NULL COMMENT 'Menu phải',
  `menus_key` varchar(32) DEFAULT NULL COMMENT 'Khóa menu',
  `menus_title` varchar(255) NOT NULL COMMENT 'Tên menu',
  `menus_object_type` varchar(32) DEFAULT NULL COMMENT 'Loại đối tượng',
  `menus_item_id` int(11) unsigned DEFAULT NULL COMMENT 'Item Id',
  `menus_target` varchar(7) DEFAULT NULL COMMENT 'Cách mở (1: New | 2: Same)',
  `menus_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `menus_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`menus_id`),
  UNIQUE KEY `id_UNIQUE` (`menus_id`),
  KEY `parent_id_left_right_key` (`menus_parent_id`,`menus_left`,`menus_right`,`menus_key`),
  FULLTEXT KEY `title` (`menus_title`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_menus`
--

LOCK TABLES `vcms_menus` WRITE;
/*!40000 ALTER TABLE `vcms_menus` DISABLE KEYS */;
INSERT INTO `vcms_menus` VALUES (1,0,1,96,'@root','',NULL,NULL,NULL,'2016-04-07 12:22:40','2016-04-08 15:46:30'),(2,1,2,95,'@vi','',NULL,NULL,NULL,'2016-04-07 12:22:40','2016-04-08 15:46:30'),(3,2,3,52,'TopMenu','Top Menu',NULL,NULL,NULL,'2016-04-07 12:22:45','2016-04-08 15:46:30'),(4,3,4,5,NULL,'Trang chủ','CustomLink',7,NULL,'2016-04-07 12:22:53','2016-04-07 12:22:53'),(5,6,7,8,NULL,'Lĩnh vực hoạt động','Article',3,NULL,'2016-04-07 12:23:06','2016-04-08 15:46:30'),(6,3,6,11,NULL,'Giới thiệu','Article',2,NULL,'2016-04-07 12:23:06','2016-04-08 15:46:30'),(7,6,9,10,NULL,'Thông báo','CustomLink',8,NULL,'2016-04-07 12:23:23','2016-04-08 15:46:30'),(8,3,12,23,NULL,'Dịch vụ','CustomLink',9,NULL,'2016-04-07 12:24:18','2016-04-08 15:46:30'),(9,8,13,14,NULL,'Dịch vụ pháp lý khác','Category',4,NULL,'2016-04-07 12:24:48','2016-04-08 15:46:30'),(10,8,15,16,NULL,'Đại diện ngoài tố tụng','Category',5,NULL,'2016-04-07 12:24:48','2016-04-08 15:46:30'),(11,8,17,18,NULL,'Luật sư tranh tụng','Category',6,NULL,'2016-04-07 12:24:48','2016-04-08 15:46:30'),(12,8,19,20,NULL,'Luật sư tư vấn','Category',10,NULL,'2016-04-07 12:24:48','2016-04-08 15:46:30'),(13,8,21,22,NULL,'Tư vấn trực tuyến','Category',11,NULL,'2016-04-07 12:24:48','2016-04-08 15:46:30'),(14,3,24,25,NULL,'Cộng sự','Article',4,NULL,'2016-04-07 12:25:19','2016-04-08 15:46:30'),(15,24,27,28,NULL,'Án dân sự','Category',13,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(16,24,29,30,NULL,'Án hình sự','Category',14,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(17,24,31,32,NULL,'Tư vấn đầu tư','Category',15,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(18,24,35,36,NULL,'Tư vấn hôn nhân - gia đình','Category',16,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(19,24,37,38,NULL,'Tư vấn luật doanh nghiệp','Category',17,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(20,24,39,40,NULL,'Tư vấn luật đất đai','Category',18,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(21,24,41,42,NULL,'Tư vấn luật thừa kế','Category',19,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(22,24,43,44,NULL,'Tư vấn sở hữu trí tuệ','Category',20,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(23,24,33,34,NULL,'Tư vấn xin giấy phép','Category',21,NULL,'2016-04-07 12:25:50','2016-04-08 15:46:30'),(24,3,26,45,NULL,'Tư vấn pháp luật','CustomLink',10,NULL,'2016-04-07 12:26:16','2016-04-08 15:46:30'),(25,3,46,47,NULL,'Kinh nghiệm','Article',5,NULL,'2016-04-07 12:27:26','2016-04-08 15:46:30'),(26,3,48,49,NULL,'Hỏi đáp','CustomLink',11,NULL,'2016-04-07 12:27:52','2016-04-08 15:46:30'),(27,3,50,51,NULL,'Liên hệ','CustomLink',12,NULL,'2016-04-07 12:28:24','2016-04-08 15:46:30'),(28,2,53,94,'Footermenu','Footermenu',NULL,NULL,NULL,'2016-04-08 12:24:32','2016-04-08 15:46:30'),(29,28,54,63,NULL,'Giới thiệu','CustomLink',13,NULL,'2016-04-08 12:25:59','2016-04-08 15:46:30'),(30,28,64,73,NULL,'Dịch vụ','CustomLink',14,NULL,'2016-04-08 12:26:07','2016-04-08 15:46:30'),(31,28,84,93,NULL,'Hỏi đáp - Tư vấn','CustomLink',15,NULL,'2016-04-08 12:26:21','2016-04-08 15:46:30'),(32,28,74,83,NULL,'Cộng sự','Article',4,NULL,'2016-04-08 12:26:41','2016-04-08 15:46:30'),(33,29,59,60,NULL,'Tư vấn pháp luật','Article',6,NULL,'2016-04-08 12:27:57','2016-04-08 15:46:30'),(34,29,57,58,NULL,'Lĩnh vực hoạt động','Article',3,NULL,'2016-04-08 12:27:57','2016-04-08 15:46:30'),(35,29,55,56,NULL,'Giới thiệu chung','Article',2,NULL,'2016-04-08 12:27:57','2016-04-08 15:46:30'),(36,29,61,62,NULL,'Thông báo','CustomLink',16,NULL,'2016-04-08 12:28:14','2016-04-08 15:46:30'),(37,30,71,72,NULL,'Đại diện ngoài tố tụng','Category',5,NULL,'2016-04-08 12:28:56','2016-04-08 15:46:30'),(38,30,67,68,NULL,'Luật sư tranh tụng','Category',6,NULL,'2016-04-08 12:28:56','2016-04-08 15:46:30'),(39,30,65,66,NULL,'Luật sư tư vấn','Category',10,NULL,'2016-04-08 12:28:56','2016-04-08 15:46:30'),(40,30,69,70,NULL,'Tư vấn trực tuyến','Category',11,NULL,'2016-04-08 12:28:56','2016-04-08 15:46:30'),(41,32,81,82,NULL,'Hội luật sư Hà Nội','Article',10,NULL,'2016-04-08 12:29:34','2016-04-08 15:46:30'),(42,32,77,78,NULL,'Luật sư hình sự','Article',9,NULL,'2016-04-08 12:29:34','2016-04-08 15:46:30'),(43,32,79,80,NULL,'Luật sư Hà Nội','Article',8,NULL,'2016-04-08 12:29:34','2016-04-08 15:46:30'),(44,32,75,76,NULL,'Luật sư giỏi','Article',7,NULL,'2016-04-08 12:29:34','2016-04-08 15:46:30'),(45,31,91,92,NULL,'Thành lập doanh nghiệp','Article',14,NULL,'2016-04-08 12:30:24','2016-04-08 15:46:30'),(46,31,89,90,NULL,'Mua bán doanh nghiệp','Article',13,NULL,'2016-04-08 12:30:24','2016-04-08 15:46:30'),(47,31,87,88,NULL,'Tranh chấp đất đai','Article',12,NULL,'2016-04-08 12:30:24','2016-04-08 15:46:30'),(48,31,85,86,NULL,'Thủ tục ly hôn','Article',11,NULL,'2016-04-08 12:30:24','2016-04-08 15:46:30');
/*!40000 ALTER TABLE `vcms_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_menus_custom_links`
--

DROP TABLE IF EXISTS `vcms_menus_custom_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_menus_custom_links` (
  `menus_custom_links_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `menus_custom_links_url` varchar(1024) DEFAULT NULL COMMENT 'Link menu',
  `menus_custom_links_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `menus_custom_links_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`menus_custom_links_id`),
  UNIQUE KEY `id_UNIQUE` (`menus_custom_links_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_menus_custom_links`
--

LOCK TABLES `vcms_menus_custom_links` WRITE;
/*!40000 ALTER TABLE `vcms_menus_custom_links` DISABLE KEYS */;
INSERT INTO `vcms_menus_custom_links` VALUES (1,'/','2016-04-06 17:26:14','2016-04-06 17:26:14'),(2,'announcement','2016-04-06 17:45:34','2016-04-06 17:45:34'),(3,'service','2016-04-06 17:46:17','2016-04-12 13:27:06'),(4,'news','2016-04-06 17:47:31','2016-04-06 17:47:31'),(5,'consulting','2016-04-06 17:48:34','2016-04-06 17:48:34'),(6,'contacts','2016-04-06 17:48:46','2016-04-06 17:48:46'),(7,'/','2016-04-07 12:22:53','2016-04-07 12:22:53'),(8,'announcement','2016-04-07 12:23:23','2016-04-07 12:23:23'),(9,'service','2016-04-07 12:24:18','2016-04-12 13:27:06'),(10,'consulting','2016-04-07 12:26:16','2016-04-12 13:38:43'),(11,'article','2016-04-07 12:27:52','2016-04-12 13:38:43'),(12,'contact','2016-04-07 12:28:24','2016-04-07 12:28:24'),(13,'#','2016-04-08 12:25:59','2016-04-08 12:25:59'),(14,'service','2016-04-08 12:26:07','2016-04-12 13:27:06'),(15,'consulting','2016-04-08 12:26:21','2016-04-08 12:26:21'),(16,'article','2016-04-08 12:28:14','2016-04-12 13:40:03');
/*!40000 ALTER TABLE `vcms_menus_custom_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_modules`
--

DROP TABLE IF EXISTS `vcms_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_modules` (
  `modules_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `modules_class` varchar(32) NOT NULL COMMENT 'Tên class module',
  `modules_parent_class` varchar(32) DEFAULT NULL COMMENT 'Tên class cha',
  `modules_is_admin` tinyint(1) NOT NULL COMMENT 'Kích hoạt cho admin',
  `modules_is_public` tinyint(1) NOT NULL COMMENT 'Kích hoạt cho public',
  `modules_version` varchar(3) NOT NULL COMMENT 'Phiên bản module',
  `modules_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Kích hoạt module',
  `modules_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `modules_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`modules_id`),
  UNIQUE KEY `id_UNIQUE` (`modules_id`),
  UNIQUE KEY `class` (`modules_class`),
  KEY `parent_class` (`modules_parent_class`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_modules`
--

LOCK TABLES `vcms_modules` WRITE;
/*!40000 ALTER TABLE `vcms_modules` DISABLE KEYS */;
INSERT INTO `vcms_modules` VALUES (1,'Language','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(2,'Admin','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(3,'Adminmenu','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(4,'Setting','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(5,'Module','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(6,'Menu','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(7,'Category','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(8,'Helper','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(9,'Article','',0,1,'1.3',1,'2016-04-06 13:36:32','2016-04-10 21:52:28'),(10,'Path','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(11,'Permission','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(13,'Frontpage','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(14,'Virtual','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(15,'Tag','',0,0,'1.0',1,'2016-04-06 13:36:32','2016-04-06 13:36:32'),(16,'Banner','',0,0,'1.0',1,'2016-04-06 16:48:44','2016-04-06 16:48:44'),(22,'Label','',0,0,'1.0',1,'2016-04-08 15:03:37','2016-04-08 15:03:37'),(25,'Supportonline','',0,0,'1.0',1,'2016-04-08 15:09:39','2016-04-08 15:09:39'),(27,'File','',0,0,'1.0',1,'2016-04-10 19:15:03','2016-04-10 19:15:03');
/*!40000 ALTER TABLE `vcms_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_paths`
--

DROP TABLE IF EXISTS `vcms_paths`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_paths` (
  `paths_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `paths_languages_id` tinyint(3) unsigned NOT NULL COMMENT 'Id ngôn ngữ',
  `paths_real` varchar(128) NOT NULL COMMENT 'Đường dẫn thực',
  `paths_alias` varchar(255) NOT NULL COMMENT 'Đường dẫn thay thế',
  `paths_item_slug` varchar(1024) DEFAULT NULL COMMENT 'Slug item',
  `paths_duplicated_count` smallint(6) unsigned DEFAULT NULL COMMENT 'Bộ đếm trùng lặp slug',
  `paths_redirect` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'Đường dẫn redirect',
  PRIMARY KEY (`paths_id`),
  UNIQUE KEY `id_UNIQUE` (`paths_id`),
  UNIQUE KEY `languages_id_alias` (`paths_languages_id`,`paths_alias`),
  FULLTEXT KEY `real_alias_item_slug` (`paths_real`,`paths_alias`,`paths_item_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_paths`
--

LOCK TABLES `vcms_paths` WRITE;
/*!40000 ALTER TABLE `vcms_paths` DISABLE KEYS */;
INSERT INTO `vcms_paths` VALUES (1,1,'announcement/detail/26','tuyen-dung-vi-tri-chuyen-vien-phong-dau-tu-va-doanh-nghiep','tuyen-dung-vi-tri-chuyen-vien-phong-dau-tu-va-doanh-nghiep',1,1),(2,1,'announcement/detail/16','tuyen-dung-vi-tri-luat-su-va-chuyen-vien-tro-giup-phap-ly','tuyen-dung-vi-tri-luat-su-va-chuyen-vien-tro-giup-phap-ly',1,1),(4,1,'consulting/detail/29','tai-sao-phai-bao-ve-quyen-so-huu-tri-tue','tai-sao-phai-bao-ve-quyen-so-huu-tri-tue',1,1),(5,1,'consulting/detail/30','van-phong-luat-su-diem-tua-phap-ly-cho-doanh-nghiep','van-phong-luat-su-diem-tua-phap-ly-cho-doanh-nghiep',1,1),(7,1,'consulting','tu-van-phap-luat','tu-van-phap-luat',1,1),(10,1,'lawyer','luat-su-thanh-vien','luat-su-thanh-vien',1,1),(14,1,'service','dich-vu','dich-vu',1,1),(16,1,'service/category/11','dich-vu/tu-van-truc-tuyen','tu-van-truc-tuyen',1,1),(17,1,'announcement','thong-bao','thong-bao',1,1),(18,1,'page/detail/2','gioi-thieu-chung','gioi-thieu-chung',1,1),(19,1,'page/detail/3','linh-vuc-hoat-dong','linh-vuc-hoat-dong',1,1),(20,1,'service/category/4','dich-vu/dich-vu-phap-ly-khac','dich-vu-phap-ly-khac',1,1),(21,1,'service/category/5','dich-vu/dai-dien-ngoai-to-tung','dai-dien-ngoai-to-tung',1,1),(22,1,'service/category/6','dich-vu/luat-su-tranh-tung','luat-su-tranh-tung',1,1),(23,1,'service/category/10','dich-vu/luat-su-tu-van','luat-su-tu-van',1,1),(24,1,'page/detail/4','cong-su','cong-su',1,1),(25,1,'consulting/category/13','tu-van-phap-luat/an-dan-su','an-dan-su',1,1),(26,1,'consulting/category/14','tu-van-phap-luat/an-hinh-su','an-hinh-su',1,1),(27,1,'consulting/category/15','tu-van-phap-luat/tu-van-dau-tu','tu-van-dau-tu',1,1),(28,1,'consulting/category/16','tu-van-phap-luat/tu-van-hon-nhan-gia-dinh','tu-van-hon-nhan-gia-dinh',1,1),(29,1,'consulting/category/17','tu-van-phap-luat/tu-van-luat-doanh-nghiep','tu-van-luat-doanh-nghiep',1,1),(30,1,'consulting/category/18','tu-van-phap-luat/tu-van-luat-dat-dai','tu-van-luat-dat-dai',1,1),(31,1,'consulting/category/19','tu-van-phap-luat/tu-van','tu-van',1,1),(32,1,'consulting/category/20','tu-van-phap-luat/tu-van-so-huu-tri-tue','tu-van-so-huu-tri-tue',1,1),(33,1,'consulting/category/21','tu-van-phap-luat/tu-van-xin-giay-phep','tu-van-xin-giay-phep',1,1),(34,1,'consulting/category/31','tu-van-phap-luat/tin-tuc-su-kien-noi-bat','tin-tuc-su-kien-noi-bat',1,1),(35,1,'page/detail/5','kinh-nghiem','kinh-nghiem',1,1),(36,1,'article','hoi-dap-tu-van','hoi-dap-tu-van',1,1),(37,1,'page/detail/6','tu-van-phap-luat-la-gi',NULL,1,1),(38,1,'page/detail/7','luat-su-gioi','luat-su-gioi',1,1),(39,1,'page/detail/8','luat-su-ha-noi','luat-su-ha-noi',1,1),(40,1,'page/detail/9','luat-su-hinh-su','luat-su-hinh-su',1,1),(41,1,'page/detail/10','hoi-luat-su-ha-noi','hoi-luat-su-ha-noi',1,1),(42,1,'page/detail/11','thu-tuc-ly-hon','thu-tuc-ly-hon',1,1),(43,1,'page/detail/12','tranh-chap-dat-dai','tranh-chap-dat-dai',1,1),(44,1,'page/detail/13','mua-ban-doanh-nghiep','mua-ban-doanh-nghiep',1,1),(45,1,'page/detail/14','thanh-lap-doanh-nghiep','thanh-lap-doanh-nghiep',1,1),(46,1,'page/detail/15','tong-dai-tu-van-luat','tong-dai-tu-van-luat',1,1);
/*!40000 ALTER TABLE `vcms_paths` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_permissions`
--

DROP TABLE IF EXISTS `vcms_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_permissions` (
  `permissions_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `permissions_title` varchar(32) NOT NULL COMMENT 'Tên quyền',
  `permissions_description` varchar(128) DEFAULT NULL COMMENT 'Mô tả quyền',
  `permissions_path` varchar(1024) DEFAULT NULL COMMENT 'Đường dẫn phân quyền',
  `permissions_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `permissions_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `permissions_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`permissions_id`),
  UNIQUE KEY `id_UNIQUE` (`permissions_id`),
  FULLTEXT KEY `title_path` (`permissions_title`,`permissions_path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_permissions`
--

LOCK TABLES `vcms_permissions` WRITE;
/*!40000 ALTER TABLE `vcms_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_roles`
--

DROP TABLE IF EXISTS `vcms_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_roles` (
  `roles_id` smallint(6) unsigned NOT NULL AUTO_INCREMENT,
  `roles_title` varchar(64) NOT NULL COMMENT 'Tên nhóm',
  `roles_description` varchar(128) DEFAULT NULL COMMENT 'Mô tả nhóm',
  `roles_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `roles_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `roles_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`roles_id`),
  UNIQUE KEY `id_UNIQUE` (`roles_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_roles`
--

LOCK TABLES `vcms_roles` WRITE;
/*!40000 ALTER TABLE `vcms_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `vcms_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_setting_groups`
--

DROP TABLE IF EXISTS `vcms_setting_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_setting_groups` (
  `setting_groups_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_groups_parent_id` int(11) unsigned NOT NULL COMMENT 'ID cha',
  `setting_groups_key` varchar(64) NOT NULL COMMENT 'Mã khóa của nhóm, không có 2 khóa trùng nhau',
  `setting_groups_name` varchar(255) DEFAULT NULL COMMENT 'Tên setting_groups',
  `setting_groups_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `setting_groups_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`setting_groups_id`),
  UNIQUE KEY `id_UNIQUE` (`setting_groups_id`),
  UNIQUE KEY `key` (`setting_groups_key`),
  KEY `parent_id` (`setting_groups_parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_setting_groups`
--

LOCK TABLES `vcms_setting_groups` WRITE;
/*!40000 ALTER TABLE `vcms_setting_groups` DISABLE KEYS */;
INSERT INTO `vcms_setting_groups` VALUES (2,0,'path','Path','2016-04-06 13:58:45','2016-04-06 13:58:45'),(3,0,'global','Global','2016-04-06 13:59:04','2016-04-06 13:59:04'),(5,0,'article','Article','2016-04-06 13:59:32','2016-04-06 13:59:32'),(6,0,'seo','SEO','2016-04-06 14:01:05','2016-04-08 15:44:34'),(7,0,'announcement','Announcement','2016-04-06 14:44:07','2016-04-06 14:44:07'),(10,0,'frontpage','Frontpage','2016-04-06 15:27:10','2016-04-06 15:27:10'),(11,0,'banner','Banner','2016-04-06 16:53:36','2016-04-06 16:53:36'),(12,0,'menu','Menu','2016-04-07 09:34:58','2016-04-07 09:34:58'),(13,0,'datetime','Datetime','2016-04-07 17:27:44','2016-04-07 17:27:44'),(14,0,'file','File','2016-04-08 01:08:08','2016-04-08 01:08:08'),(15,0,'supportonline','Supportonline','2016-04-08 14:46:54','2016-04-08 14:46:54'),(16,0,'home','Home','2016-04-09 11:06:14','2016-04-09 11:06:14'),(17,0,'lawyer','Lawyer','2016-04-10 19:05:59','2016-04-10 19:05:59'),(18,0,'page','Page','2016-04-11 00:52:35','2016-04-11 00:52:35'),(19,0,'','','2016-04-11 00:53:57','2016-04-11 00:53:57'),(20,0,'service','Service','2016-04-11 09:50:23','2016-04-11 09:50:23'),(21,0,'category','Category','2016-04-12 10:01:57','2016-04-12 10:01:57'),(22,0,'consulting','Consulting','2016-04-12 10:22:08','2016-04-12 10:22:08');
/*!40000 ALTER TABLE `vcms_setting_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_settings`
--

DROP TABLE IF EXISTS `vcms_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_settings` (
  `settings_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `settings_setting_groups_id` int(11) unsigned NOT NULL COMMENT 'ID của nhóm, là khóa phụ liên kết đến bảng setting_groups',
  `settings_field_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT 'Loại field (text | textarea | list_option | image)',
  `settings_key` varchar(64) NOT NULL COMMENT 'Mã khóa của cấu hình, không có 2 khóa trùng nhau',
  `settings_value` text COMMENT 'Giá trị của cấu hình',
  `settings_description` varchar(255) DEFAULT NULL COMMENT 'Mô tả thông tin cấu hình',
  `settings_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `settings_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`settings_id`),
  UNIQUE KEY `id_UNIQUE` (`settings_id`),
  UNIQUE KEY `key` (`settings_key`),
  KEY `setting_groups_id` (`settings_setting_groups_id`),
  CONSTRAINT `vcms_settings_ibfk0` FOREIGN KEY (`settings_setting_groups_id`) REFERENCES `vcms_setting_groups` (`setting_groups_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_settings`
--

LOCK TABLES `vcms_settings` WRITE;
/*!40000 ALTER TABLE `vcms_settings` DISABLE KEYS */;
INSERT INTO `vcms_settings` VALUES (2,2,'text','path_detail_action','detail',NULL,'2016-04-06 13:58:45','2016-04-06 13:58:45'),(3,3,'text','global_admin_lang','vi',NULL,'2016-04-06 13:59:04','2016-04-06 13:59:04'),(5,3,'text','global_cms_title','VCMS 6.0',NULL,'2016-04-06 13:59:04','2016-04-06 13:59:04'),(6,3,'text','global_default_pagesize','15',NULL,'2016-04-06 13:59:25','2016-04-06 13:59:25'),(7,5,'text','article_category_data','0',NULL,'2016-04-06 13:59:32','2016-04-06 13:59:32'),(8,6,'text','seo_category_slug_format','%modulename%/%parent%/%category%',NULL,'2016-04-06 14:01:05','2016-04-06 14:04:48'),(9,7,'text','announcement_category_data','',NULL,'2016-04-06 14:44:07','2016-04-06 14:44:07'),(12,2,'text','path_redirect_real','1',NULL,'2016-04-06 15:27:10','2016-04-06 15:27:10'),(13,3,'text','global_public_lang','vi',NULL,'2016-04-06 15:27:10','2016-04-06 15:27:10'),(14,3,'text','global_public_theme','lstd',NULL,'2016-04-06 15:27:10','2016-04-06 15:27:22'),(15,10,'text','frontpage_recent_limit','10',NULL,'2016-04-06 15:27:10','2016-04-06 15:27:10'),(16,10,'text','frontpage_article_category','3',NULL,'2016-04-06 15:27:10','2016-04-06 15:27:10'),(17,3,'text','global_social_facebook','https://www.facebook.com/vietsol.net',NULL,'2016-04-06 15:27:25','2016-04-06 15:27:25'),(18,3,'text','global_social_twitter','https://twitter.com/vietsolution',NULL,'2016-04-06 15:27:25','2016-04-06 15:27:25'),(19,3,'text','global_social_google','https://plus.google.com/+VietsolNet',NULL,'2016-04-06 15:27:25','2016-04-06 15:27:25'),(21,11,'text','banner_category_data','',NULL,'2016-04-06 16:53:36','2016-04-06 16:53:36'),(22,12,'text','menu_cache','0',NULL,'2016-04-07 09:34:58','2016-04-11 08:42:55'),(23,13,'text','datetime_forminput_format','dd/mm/yyyy',NULL,'2016-04-07 17:27:44','2016-04-07 17:27:44'),(24,13,'text','datetime_date_format','d/m/Y',NULL,'2016-04-07 17:28:18','2016-04-07 17:28:18'),(25,14,'text','file_image_extension_allow','jpg,gif,png',NULL,'2016-04-08 01:08:08','2016-04-08 01:08:08'),(26,10,'text','frontpage_right_recent_limit','3',NULL,'2016-04-08 13:10:17','2016-04-08 13:10:17'),(27,15,'text','supportonline_category_data','',NULL,'2016-04-08 14:46:54','2016-04-08 14:46:54'),(28,6,'text','seo_slug_format','%itemname%','','2016-04-08 15:45:14','2016-04-08 15:45:14'),(29,16,'text','home_title','Viet Solution',NULL,'2016-04-09 11:06:14','2016-04-09 11:06:14'),(30,3,'text','global_date_time_format_vi','d/m/Y H:i:s',NULL,'2016-04-09 13:48:11','2016-04-09 13:48:11'),(31,17,'text','lawyer_category_data','',NULL,'2016-04-10 19:05:59','2016-04-10 19:05:59'),(32,10,'text','frontpage_main_post','2',NULL,'2016-04-10 19:50:42','2016-04-10 19:50:42'),(33,13,'text','datetime_time_format','hh:mm:ss',NULL,'2016-04-10 23:02:01','2016-04-10 23:02:01'),(35,18,'text','page_file_data','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(36,18,'text','page_file_data_title','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(37,18,'text','page_file_data_description','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(38,18,'text','page_file_data_alt','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(39,18,'text','page_file_data_url','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(40,18,'text','page_file_data_order','1',NULL,'2016-04-11 00:52:35','2016-04-11 00:52:35'),(41,7,'text','announcement_file_data','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(42,7,'text','announcement_file_data_title','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(43,7,'text','announcement_file_data_description','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(44,7,'text','announcement_file_data_alt','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(45,7,'text','announcement_file_data_url','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(46,7,'text','announcement_file_data_order','1',NULL,'2016-04-11 00:53:40','2016-04-11 00:53:40'),(47,19,'text','_file_data','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(48,19,'text','_file_data_title','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(49,19,'text','_file_data_description','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(50,19,'text','_file_data_alt','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(51,19,'text','_file_data_url','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(52,19,'text','_file_data_order','1',NULL,'2016-04-11 00:53:57','2016-04-11 00:53:57'),(53,20,'text','service_category_data','',NULL,'2016-04-11 09:50:23','2016-04-11 09:50:23'),(54,5,'text','article_public_published_time','d/m/Y',NULL,'2016-04-11 16:21:57','2016-04-11 16:21:57'),(55,3,'text','global_show_breadcrumb','1',NULL,'2016-04-12 09:35:17','2016-04-12 09:35:17'),(56,5,'text','article_show_related','1',NULL,'2016-04-12 09:35:17','2016-04-12 09:35:17'),(57,5,'text','article_related_limit','6',NULL,'2016-04-12 09:35:17','2016-04-12 09:35:17'),(58,5,'text','article_show_category_in_detail','1',NULL,'2016-04-12 09:35:17','2016-04-12 09:35:17'),(59,21,'text','category_cache','1',NULL,'2016-04-12 10:01:57','2016-04-12 10:01:57'),(60,22,'text','consulting_category_data','',NULL,'2016-04-12 10:22:08','2016-04-12 10:22:08'),(61,7,'text','announcement_image_limit','1',NULL,'2016-04-12 10:36:11','2016-04-12 10:36:11'),(62,22,'text','consulting_image_limit','1',NULL,'2016-04-12 10:50:29','2016-04-12 10:50:29'),(63,22,'text','consulting_file_data','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(64,22,'text','consulting_file_data_title','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(65,22,'text','consulting_file_data_description','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(66,22,'text','consulting_file_data_alt','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(67,22,'text','consulting_file_data_url','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(68,22,'text','consulting_file_data_order','1',NULL,'2016-04-12 10:52:06','2016-04-12 10:52:06'),(69,5,'text','article_show_recent_by_category','1',NULL,'2016-04-12 10:54:55','2016-04-12 10:56:54'),(70,5,'text','article_category_recent','31',NULL,'2016-04-12 10:57:03','2016-04-12 10:57:19'),(71,5,'text','article_category_recent_limit','9',NULL,'2016-04-12 10:57:03','2016-04-12 10:57:13'),(72,18,'text','page_image_limit','1',NULL,'2016-04-12 13:22:54','2016-04-12 13:22:54'),(73,5,'text','article_category_limit','10',NULL,'2016-04-12 14:47:05','2016-04-12 14:47:05'),(74,5,'text','article_list_show_category','1',NULL,'2016-04-12 15:31:16','2016-04-12 15:31:34');
/*!40000 ALTER TABLE `vcms_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_support_online`
--

DROP TABLE IF EXISTS `vcms_support_online`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_support_online` (
  `support_online_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `support_online_name` varchar(100) NOT NULL COMMENT 'Tên tài khoản',
  `support_online_phone` varchar(20) DEFAULT NULL COMMENT 'Số điện thoại',
  `support_online_mobile` varchar(20) DEFAULT NULL COMMENT 'Số điện thoại di động',
  `support_online_email` varchar(128) DEFAULT NULL COMMENT 'Địa chỉ email',
  `support_online_skype` varchar(50) DEFAULT NULL COMMENT 'Tài khoản Skype',
  `support_online_yahoo` varchar(50) DEFAULT NULL COMMENT 'Tài khoản Yahoo',
  `support_online_order` smallint(6) DEFAULT '1' COMMENT 'Thứ tự hiển thị tài khoản',
  `support_online_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  PRIMARY KEY (`support_online_id`),
  UNIQUE KEY `id_UNIQUE` (`support_online_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_support_online`
--

LOCK TABLES `vcms_support_online` WRITE;
/*!40000 ALTER TABLE `vcms_support_online` DISABLE KEYS */;
INSERT INTO `vcms_support_online` VALUES (1,'Lê Huy Quang','','0932 83 11 88','','huyquang12001','',0,1),(2,'Lê Huy Quang 1','','0904 23 00 23','','huyquang12001','',0,1),(3,'Nguyễn Văn Hưng','','0904 82 53 85','','lshung85','',0,1),(4,'Lê Huy Quang 2','','0961 256 889','','','huyquang12001',0,1);
/*!40000 ALTER TABLE `vcms_support_online` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_tags`
--

DROP TABLE IF EXISTS `vcms_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_tags` (
  `tags_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tags_name` varchar(64) NOT NULL COMMENT 'Tên thẻ',
  `tags_slug` varchar(64) NOT NULL COMMENT 'Slug',
  `tags_description` varchar(512) NOT NULL COMMENT 'Mô tả thẻ',
  `tags_meta_title` varchar(64) DEFAULT NULL COMMENT 'HTML title tag',
  `tags_meta_description` varchar(200) DEFAULT NULL COMMENT 'Meta description',
  PRIMARY KEY (`tags_id`),
  UNIQUE KEY `id_UNIQUE` (`tags_id`),
  UNIQUE KEY `name` (`tags_name`),
  UNIQUE KEY `slug` (`tags_slug`),
  FULLTEXT KEY `name_meta_title` (`tags_name`,`tags_meta_title`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_tags`
--

LOCK TABLES `vcms_tags` WRITE;
/*!40000 ALTER TABLE `vcms_tags` DISABLE KEYS */;
INSERT INTO `vcms_tags` VALUES (1,'Luật sư thủ đô','luat-su-thu-do','',NULL,NULL),(2,'Thông tin công ty','thong-tin-cong-ty','',NULL,NULL),(3,'Tư vấn luật','tu-van-luat','',NULL,NULL),(4,'Tuyển luật sư','tuyen-luat-su','',NULL,NULL),(5,'Tuyển dụng','tuyen-dung','',NULL,NULL),(6,'Công ty luật sư','cong-ty-luat-su','',NULL,NULL),(7,'Văn phòng luật sư','van-phong-luat-su','',NULL,NULL),(8,'Luật sư','luat-su','',NULL,NULL),(9,'Vai trò luật sư','vai-tro-luat-su','',NULL,NULL),(10,'Vụ án dân sự','vu-an-dan-su','',NULL,NULL),(11,'Vụ án kinh tế','vu-an-kinh-te','',NULL,NULL),(12,'Hôn nhân gia đình','hon-nhan-gia-dinh','',NULL,NULL),(13,'Hỏi đáp pháp luật','hoi-dap-phap-luat','',NULL,NULL),(14,'Quan hệ cùng giới','quan-he-cung-gioi','',NULL,NULL),(15,'Mua bán nhà','mua-ban-nha','',NULL,NULL),(16,'Tranh chấp đất đai','tranh-chap-dat-dai-1','',NULL,NULL),(17,'Doanh nghiệp','doanh-nghiep','',NULL,NULL),(18,'Luật kinh doanh','luat-kinh-doanh','',NULL,NULL),(19,'Luật doanh nghiệp','luat-doanh-nghiep','',NULL,NULL),(20,'Quyền sở hữu trí tuệ','quyen-so-huu-tri-tue','',NULL,NULL);
/*!40000 ALTER TABLE `vcms_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_tags_objects`
--

DROP TABLE IF EXISTS `vcms_tags_objects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_tags_objects` (
  `tags_objects_object_type` varchar(32) DEFAULT NULL COMMENT 'Loại đối tượng',
  `tags_objects_tags_id` int(11) unsigned DEFAULT NULL COMMENT 'Id thẻ',
  `tags_objects_item_id` int(11) unsigned DEFAULT NULL COMMENT 'Id đối tượng',
  KEY `object_type_item_id` (`tags_objects_object_type`,`tags_objects_item_id`),
  KEY `vcms_tags_objects_ibfk0` (`tags_objects_tags_id`),
  CONSTRAINT `vcms_tags_objects_ibfk0` FOREIGN KEY (`tags_objects_tags_id`) REFERENCES `vcms_tags` (`tags_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_tags_objects`
--

LOCK TABLES `vcms_tags_objects` WRITE;
/*!40000 ALTER TABLE `vcms_tags_objects` DISABLE KEYS */;
INSERT INTO `vcms_tags_objects` VALUES ('Article',2,2),('Article',1,2),('Article',12,17),('Article',11,17),('Article',10,17),('Article',9,17),('Article',8,17),('Article',14,18),('Article',13,18),('Article',14,19),('Article',13,19),('Article',16,20),('Article',15,20),('Article',16,21),('Article',15,21),('Article',16,22),('Article',15,22),('Article',16,23),('Article',15,23),('Article',16,24),('Article',15,24),('Article',16,25),('Article',15,25),('Article',3,15),('Article',8,16),('Article',5,16),('Article',4,16),('Article',17,26),('Article',5,26),('Article',19,28),('Article',18,28),('Article',8,28),('Article',20,29),('Article',19,30),('Article',17,30),('Article',8,30),('Article',7,30);
/*!40000 ALTER TABLE `vcms_tags_objects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vcms_virtuals`
--

DROP TABLE IF EXISTS `vcms_virtuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vcms_virtuals` (
  `virtuals_id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `virtuals_name` varchar(64) DEFAULT NULL COMMENT 'Tên module',
  `virtuals_intro` varchar(128) DEFAULT NULL COMMENT 'Mô tả',
  `virtuals_class` varchar(32) DEFAULT NULL COMMENT 'Tên lớp module',
  `virtuals_parent_class` varchar(32) DEFAULT NULL COMMENT 'Tên class cha',
  `virtuals_status` tinyint(1) NOT NULL COMMENT 'Tình trạng (Bật | Tắt)',
  `virtuals_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `virtuals_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  PRIMARY KEY (`virtuals_id`),
  UNIQUE KEY `id_UNIQUE` (`virtuals_id`),
  UNIQUE KEY `class` (`virtuals_class`),
  KEY `vcms_virtuals_ibfk0` (`virtuals_parent_class`),
  CONSTRAINT `vcms_virtuals_ibfk0` FOREIGN KEY (`virtuals_parent_class`) REFERENCES `vcms_modules` (`modules_class`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vcms_virtuals`
--

LOCK TABLES `vcms_virtuals` WRITE;
/*!40000 ALTER TABLE `vcms_virtuals` DISABLE KEYS */;
INSERT INTO `vcms_virtuals` VALUES (1,'Hỏi đáp - Tư vấn',NULL,'Page','Article',1,'2016-04-06 13:37:17','2016-04-11 11:59:38'),(2,'Dịch vụ',NULL,'Service','Article',1,'2016-04-06 13:37:31','2016-04-11 11:59:39'),(3,'Tư vấn pháp luật',NULL,'Consulting','Article',1,'2016-04-06 13:38:28','2016-04-12 10:21:17'),(4,'Luật sư thành viên',NULL,'Lawyer','Article',1,'2016-04-06 13:38:50','2016-04-11 11:59:37'),(5,'Thông báo',NULL,'Announcement','Article',1,'2016-04-06 13:39:17','2016-04-06 13:39:17'),(7,'Bộ phận hỗ trợ',NULL,'Spdepartment','Label',1,'2016-04-08 15:09:39','2016-04-08 15:09:39');
/*!40000 ALTER TABLE `vcms_virtuals` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2016-04-12 17:19:58
