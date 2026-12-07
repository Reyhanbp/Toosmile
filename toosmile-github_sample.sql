-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for toosmile
USE `github_sample`;

-- Dumping structure for table toosmile.about_page_settings
CREATE TABLE IF NOT EXISTS `about_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `intro_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intro_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intro_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `values_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `company_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TooSmile Dental Clinic',
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `values_content` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.about_page_settings: ~1 rows (approximately)
INSERT INTO `about_page_settings` (`id`, `hero_eyebrow`, `hero_title`, `hero_description`, `hero_background`, `hero_image_path`, `section_background`, `intro_eyebrow`, `intro_title`, `intro_description`, `cta_label`, `values_title`, `created_at`, `updated_at`, `company_name`, `address`, `phone`, `email`, `business_hours`, `values_content`) VALUES
	(1, 'Tentang Toosmile', 'Perawatan gigi yang terasa lebih nyaman', 'Toosmile Dental hadir untuk membantu keluarga menjaga kesehatan gigi melalui layanan yang ramah, penjelasan yang mudah dipahami, dan perawatan yang direncanakan sesuai kebutuhan pasien.', 'white', 'about-page/a7noRbyasAVavBAZ6ksKLuQkiKHpEBA19bNeUNbx.png', 'light-blue', 'Tentang Klinik Kami', 'Mendampingi setiap langkah menuju senyum sehat', 'Kami percaya kunjungan ke dokter gigi bisa menjadi pengalaman yang tenang. Karena itu, tim kami siap mendengarkan kekhawatiranmu dan menjelaskan setiap langkah perawatan.', 'Hubungi kami', 'Komitmen Kami', '2026-11-25 02:23:14', '2026-11-25 03:19:58', 'TooSmile Dental Clinic', 'Kedurus Dukuh VI No.5, Kedurus, Kec. Karangpilang, Surabaya, Jawa Timur 60223', '081224671419', 'Reyhan@example.com', NULL, 'Penjelasan perawatan yang terbuka dan mudah dipahami.\r\nLingkungan klinik yang bersih, steril, dan nyaman.\r\nRencana perawatan personal berdasarkan hasil pemeriksaan dokter.');

-- Dumping structure for table toosmile.articles
CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tips Kesehatan',
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read_minutes` smallint unsigned NOT NULL DEFAULT '5',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_is_published_published_at_index` (`is_published`,`published_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.articles: ~5 rows (approximately)
INSERT INTO `articles` (`id`, `title`, `slug`, `category`, `summary`, `content`, `cover_image_path`, `read_minutes`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
	(1, 'Cara menyikat gigi yang benar', 'cara-menyikat-gigi-yang-benar', 'Tips Kesehatan', 'Gunakan sikat berbulu lembut dan bersihkan seluruh permukaan gigi dengan gerakan perlahan selama dua menit.', 'Menyikat gigi dengan cara yang tepat membantu membersihkan plak dan menjaga kesehatan gusi. Gunakan sikat berbulu lembut dan pasta gigi berfluorida.\r\n\r\nArahkan sikat ke batas antara gigi dan gusi dengan kemiringan sekitar 45 derajat. Sikat permukaan luar, dalam, dan permukaan kunyah dengan gerakan kecil yang lembut. Luangkan sekitar dua menit untuk seluruh bagian mulut.\r\n\r\nSikat gigi dua kali sehari, terutama sebelum tidur. Ganti sikat gigi setiap tiga sampai empat bulan atau ketika bulunya mulai mekar. Bila gusi sering berdarah atau terasa nyeri, jadwalkan pemeriksaan dengan dokter gigi.', 'articles/46izwoyOqb9aANfbxHQO0DJ8uum6ElZfBj9RIT4K.jpg', 5, 1, '2026-11-21 23:37:00', '2026-11-21 23:37:38', '2026-11-25 02:16:30'),
	(2, 'Kapan sebaiknya melakukan scaling?', 'kapan-sebaiknya-melakukan-scaling', 'Perawatan Gigi', 'Pemeriksaan rutin membantu dokter menentukan waktu scaling sesuai kondisi gigi dan gusi setiap pasien.', 'Scaling adalah tindakan untuk membersihkan karang gigi yang tidak dapat dihilangkan hanya dengan menyikat gigi. Karang gigi yang menumpuk dapat mengiritasi gusi dan membuat gusi mudah berdarah.\n\nJadwal scaling berbeda untuk setiap orang. Dokter akan memeriksa kondisi gigi, gusi, kebiasaan kebersihan mulut, dan faktor risiko sebelum memberi saran. Banyak orang menjadwalkan pemeriksaan rutin setiap enam bulan, tetapi sebagian pasien mungkin memerlukan jadwal yang berbeda.\n\nJangan menunggu sampai terasa sakit untuk memeriksakan gigi. Konsultasikan dengan dokter gigi bila gusi mudah berdarah, napas berbau, atau terlihat endapan keras di sekitar gigi.', NULL, 4, 1, '2026-11-21 23:37:38', '2026-11-21 23:37:38', '2026-11-21 23:37:38'),
	(3, 'Apa yang perlu disiapkan sebelum pasang behel?', 'persiapan-sebelum-pasang-behel', 'Perawatan Gigi', 'Konsultasi dan pemeriksaan awal membantu menyusun rencana ortodonti yang sesuai kebutuhanmu.', 'Sebelum memulai perawatan behel, lakukan konsultasi dengan dokter gigi atau dokter gigi spesialis ortodonti. Pemeriksaan membantu dokter memahami posisi gigi, kondisi gusi, dan tujuan perawatan yang ingin dicapai.\n\nDokter dapat menyarankan foto rontgen, foto gigi, atau cetakan gigi untuk membantu menyusun rencana. Sampaikan riwayat kesehatan, obat yang sedang dikonsumsi, serta kebiasaan yang mungkin memengaruhi kesehatan gigi.\n\nSetelah behel dipasang, kebersihan gigi perlu dijaga dengan lebih teliti dan kunjungan kontrol dilakukan sesuai jadwal dokter. Tanyakan pilihan perawatan, perkiraan waktu, biaya, dan cara merawat behel saat konsultasi.', NULL, 6, 1, '2026-11-21 23:37:38', '2026-11-21 23:37:38', '2026-11-21 23:37:38'),
	(4, 'manfaat cleaning gigi', 'manfaat-cleaning-gigi', 'Tips Kesehatan', 'saejehe', 'sfgsdgd', 'articles/gC7GeyGDWr6JFHskSmeleELLzmpNGinFIk7K0NjO.png', 4, 1, '2026-12-02 04:08:00', '2026-12-01 20:53:22', '2026-12-01 21:07:49'),
	(5, 'fwaaw', 'fwaaw', 'Tips Kesehatan', 'wdwff', 'wfegrthjy', 'articles/ZhHxmz0lPFthSMbjMbWNFnNrU8lzZB0WIfIajuU8.png', 5, 1, '2026-12-02 04:08:00', '2026-12-01 21:08:51', '2026-12-01 21:08:51');

-- Dumping structure for table toosmile.article_category
CREATE TABLE IF NOT EXISTS `article_category` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_category_article_id_category_id_unique` (`article_id`,`category_id`),
  KEY `article_category_category_id_foreign` (`category_id`),
  CONSTRAINT `article_category_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `article_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.article_category: ~7 rows (approximately)
INSERT INTO `article_category` (`id`, `article_id`, `category_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, '2026-11-21 23:53:12', '2026-11-21 23:53:12'),
	(2, 2, 2, '2026-11-21 23:53:12', '2026-11-21 23:53:12'),
	(3, 3, 2, '2026-11-21 23:53:12', '2026-11-21 23:53:12'),
	(4, 1, 2, '2026-11-21 23:59:03', '2026-11-21 23:59:03'),
	(5, 4, 2, '2026-12-01 20:53:22', '2026-12-01 20:53:22'),
	(6, 4, 1, '2026-12-01 20:53:22', '2026-12-01 20:53:22'),
	(7, 5, 2, '2026-12-01 21:08:51', '2026-12-01 21:08:51');

-- Dumping structure for table toosmile.article_page_settings
CREATE TABLE IF NOT EXISTS `article_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_description` text COLLATE utf8mb4_unicode_ci,
  `section_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.article_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.auth_page_settings
CREATE TABLE IF NOT EXISTS `auth_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `login_brand_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_eyebrow` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_footer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panel_badge` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panel_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panel_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logout_title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logout_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `logout_redirect` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'home',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.auth_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_doctor_date_time_unique` (`doctor_id`,`preferred_date`,`preferred_time`),
  KEY `bookings_preferred_date_created_at_index` (`preferred_date`,`created_at`),
  CONSTRAINT `bookings_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.bookings: ~3 rows (approximately)
INSERT INTO `bookings` (`id`, `name`, `phone`, `service`, `doctor_id`, `preferred_date`, `preferred_time`, `notes`, `created_at`, `updated_at`) VALUES
	(1, 'Reyhan Besty Putra', '089514827040', 'Tambal Gigi', NULL, '2026-11-12', NULL, 'dok gigi saya berlubang 7 aku mau nambal gigii berapa yaa', '2026-11-10 21:18:43', '2026-11-10 21:18:43'),
	(2, 'Reyhan', '081224671419', 'Tambal Gigi', 3, '2026-12-02', '13:12:00', 'adsfdgfhgjhkj', '2026-12-01 20:19:31', '2026-12-01 20:19:31'),
	(3, 'kaisar', '081224671419', 'Cabut Gigi', 3, '2026-12-02', '12:12:00', 'sdfdgfhgjhk', '2026-12-01 20:48:03', '2026-12-01 20:48:03');

-- Dumping structure for table toosmile.booking_page_settings
CREATE TABLE IF NOT EXISTS `booking_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `form_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `form_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notice` text COLLATE utf8mb4_unicode_ci,
  `slot_minutes` smallint unsigned NOT NULL DEFAULT '30',
  `booking_window_days` smallint unsigned NOT NULL DEFAULT '60',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.booking_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.cache: ~0 rows (approximately)

-- Dumping structure for table toosmile.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.cache_locks: ~0 rows (approximately)

-- Dumping structure for table toosmile.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.categories: ~2 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Tips Kesehatan', 'tips-kesehatan', NULL, 1, '2026-11-21 23:53:12', '2026-11-21 23:53:12'),
	(2, 'Perawatan Gigi', 'perawatan-gigi', NULL, 1, '2026-11-21 23:53:12', '2026-11-21 23:53:12');

-- Dumping structure for table toosmile.doctors
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `operating_days` json DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctors_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.doctors: ~4 rows (approximately)
INSERT INTO `doctors` (`id`, `name`, `specialty`, `phone`, `email`, `photo_path`, `bio`, `is_active`, `created_at`, `updated_at`, `operating_days`, `start_time`, `end_time`) VALUES
	(1, 'Reyhan', 'Gigi berlubang', '089514827040', 'Reyhan@example.com', 'doctors/yvGJhNtJG9bZ5qp67CdKlEpcBkixZqfZEZVYmBZA.jpg', 'aku adalah dokter muda kaya', 1, '2026-11-10 21:01:16', '2026-11-10 21:01:16', NULL, NULL, NULL),
	(2, 'Dr. athok', 'Gigi berlubang', '09876543', 'Vaken@example.com', 'doctors/9oYWOerKq61qxhmN7A9HYFeQTMnJAtwCrRuYQvJH.jpg', 'dokter cabul berat dan kena kasus 12 tahun penjara', 1, '2026-11-10 21:04:35', '2026-12-01 20:13:11', '["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"]', '01:10:00', '14:10:00'),
	(3, 'toosmile-db', 'Gigi berlubang', '081224671419', 'Vaken@example.comfsfsf', 'doctors/3vsNMznHteegkt4Icd7lqvVneEhJT0iKGAbN1q0X.jpg', 'adwretrytujy', 1, '2026-12-01 20:15:50', '2026-12-01 20:15:50', '["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"]', '10:12:00', '16:14:00'),
	(4, 'Dr. habibah', 'Gigi berlubang', '09876543', 'drhabibah@gmail.com', 'doctors/TojVVA3DwGZsQjJCLwP17nTVgDbkVN4FxCXc5bCX.png', 'tumbuh seribu', 1, '2026-12-01 20:51:03', '2026-12-01 20:51:03', '["monday", "tuesday", "wednesday", "thursday", "friday", "saturday"]', '07:50:00', '14:50:00');

-- Dumping structure for table toosmile.doctor_page_settings
CREATE TABLE IF NOT EXISTS `doctor_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `content_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.doctor_page_settings: ~1 rows (approximately)
INSERT INTO `doctor_page_settings` (`id`, `hero_eyebrow`, `hero_title`, `hero_description`, `hero_image_path`, `section_eyebrow`, `section_title`, `hero_background`, `content_background`, `created_at`, `updated_at`) VALUES
	(1, 'Tim Medis yaa', 'Kenali dokter kami', 'Dokter kami siap mendampingi perjalanan perawatan gigimu dengan pendekatan yang ramah dan profesional.', NULL, 'Dokter profesional', 'Tim yang merawat senyummu', 'light-blue', 'light-yellow', '2026-11-17 06:41:00', '2026-11-19 06:23:45');

-- Dumping structure for table toosmile.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table toosmile.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table toosmile.home_page_settings
CREATE TABLE IF NOT EXISTS `home_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctors_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `promotion_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `articles_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviews_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.home_page_settings: ~1 rows (approximately)
INSERT INTO `home_page_settings` (`id`, `hero_eyebrow`, `hero_title`, `hero_description`, `hero_image_path`, `services_heading`, `doctors_heading`, `promotion_heading`, `articles_heading`, `reviews_heading`, `about_heading`, `cta_heading`, `cta_description`, `created_at`, `updated_at`) VALUES
	(1, 'Klinik Gigi Modern & Steril', 'Senyum Percaya Diri Bersama Toosmile', 'Nikmati perawatan gigi yang nyaman bersama tim dokter kami. Pilih layanan dan jadwalkan kunjungan dengan mudah.', NULL, 'Perawatan Gigi Pilihan', 'Dokter yang Merawat Senyummu', 'Promo Klinik', 'Artikel Gigi Terbaru', 'Cerita dari Pasien Kami', 'Tentang Toosmile', 'Siap Mendapatkan Senyum Sehat?', 'Buat janji temu online dan tim kami akan membantu mengonfirmasi jadwal kunjunganmu.', '2026-12-01 20:44:05', '2026-12-01 20:44:21');

-- Dumping structure for table toosmile.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.jobs: ~0 rows (approximately)

-- Dumping structure for table toosmile.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.job_batches: ~0 rows (approximately)

-- Dumping structure for table toosmile.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.migrations: ~18 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_09_000000_create_doctors_table', 1),
	(5, '2026_11_11_000000_create_bookings_table', 2),
	(6, '2026_11_17_000000_create_doctor_page_settings_table', 3),
	(7, '2026_11_17_000001_add_hero_image_to_doctor_page_settings_table', 4),
	(8, '2026_11_19_000000_create_services_table', 5),
	(9, '2026_11_19_000001_create_promotions_table', 6),
	(10, '2026_11_22_000000_create_articles_table', 7),
	(11, '2026_11_22_000001_create_categories_and_article_category', 8),
	(12, '2026_11_22_000002_create_reviews_and_about_content', 9),
	(13, '2026_11_22_000003_add_company_location_fields_to_about_page_settings', 10),
	(14, '2026_11_25_000000_add_values_content_to_about_page_settings', 11),
	(15, '2026_11_25_000001_backfill_about_values_content', 12),
	(16, '2026_12_02_000000_add_booking_schedules_and_settings', 13),
	(17, '2026_12_02_000100_create_home_page_settings_table', 14),
	(18, '2026_12_02_000200_create_auth_page_settings_table', 15);

-- Dumping structure for table toosmile.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table toosmile.promotions
CREATE TABLE IF NOT EXISTS `promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `offer_label` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sparkles',
  `starts_at` date DEFAULT NULL,
  `ends_at` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.promotions: ~3 rows (approximately)
INSERT INTO `promotions` (`id`, `title`, `description`, `offer_label`, `icon_key`, `starts_at`, `ends_at`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Paket Senyum Sehat', 'Pemeriksaan dan scaling untuk memulai perawatan gigimu.', 'Paket mulai Rp 299.000', 'tooth', NULL, NULL, 1, NULL, NULL),
	(2, 'Konsultasi Behel', 'Konsultasi awal untuk mengetahui pilihan dan rencana perawatan ortodonti.', 'Konsultasi awal tersedia', 'braces', NULL, NULL, 1, NULL, NULL),
	(3, 'Perawatan Keluarga', 'Atur kunjungan keluarga dalam satu jadwal yang lebih praktis.', 'Tanyakan paket keluarga', 'family', NULL, NULL, 1, NULL, NULL);

-- Dumping structure for table toosmile.promotion_page_settings
CREATE TABLE IF NOT EXISTS `promotion_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_description` text COLLATE utf8mb4_unicode_ci,
  `section_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `terms_note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.promotion_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reviewer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewer_label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pasien Toosmile',
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.reviews: ~3 rows (approximately)
INSERT INTO `reviews` (`id`, `reviewer_name`, `reviewer_label`, `content`, `rating`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Rina A.', 'Pasien Toosmile', 'Dokternya ramah dan menjelaskan proses scaling dengan jelas. Kliniknya bersih dan nyaman.', 5, 1, NULL, NULL),
	(2, 'Bima P.', 'Pasien Toosmile', 'Saya merasa lebih tenang saat konsultasi. Semua pilihan perawatan dijelaskan dengan baik.', 5, 1, NULL, NULL),
	(3, 'Sari M.', 'Pasien Toosmile', 'Proses booking mudah dan staf membantu saya memilih jadwal yang sesuai.', 5, 1, NULL, NULL);

-- Dumping structure for table toosmile.review_page_settings
CREATE TABLE IF NOT EXISTS `review_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `cta_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.review_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tooth',
  `price_label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.services: ~6 rows (approximately)
INSERT INTO `services` (`id`, `name`, `description`, `icon_key`, `price_label`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Pemeriksaan & Konsultasi', 'Pemeriksaan menyeluruh dan rencana perawatan yang disesuaikan.', 'stethoscope', 'Mulai Rp 100.000', 1, NULL, NULL),
	(2, 'Scaling Gigi', 'Membersihkan karang gigi agar gusi dan napas tetap sehat.', 'stethoscope', 'Mulai Rp 199.000', 1, NULL, '2026-11-19 07:52:46'),
	(3, 'Tambal Gigi', 'Perawatan gigi berlubang dengan bahan tambal berkualitas.', 'tooth', 'Mulai Rp 250.000', 1, NULL, NULL),
	(4, 'Bleaching', 'Mencerahkan warna gigi dengan prosedur yang diawasi dokter.', 'wand', 'Mulai Rp 1.499.000', 1, NULL, NULL),
	(5, 'Perawatan Behel', 'Pilihan perawatan ortodonti untuk membantu merapikan susunan gigi.', 'braces', 'Mulai Rp 3.500.000', 1, NULL, NULL),
	(6, 'Cabut Gigi', 'Pencabutan gigi dengan pemeriksaan dan penanganan yang cermat.', 'extraction', 'Konsultasi dahulu', 1, NULL, NULL);

-- Dumping structure for table toosmile.service_page_settings
CREATE TABLE IF NOT EXISTS `service_page_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'white',
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_description` text COLLATE utf8mb4_unicode_ci,
  `section_background` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light-blue',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.service_page_settings: ~0 rows (approximately)

-- Dumping structure for table toosmile.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.sessions: ~4 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('GQTJad56Yj9LrgaWTmJvGlmI1RHN3qh9rZ1iKfJZ', NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoieVNoM0hvVm11aXVFUnNWdGNVRTZwZGxSb2U3Y0M2bHNCbmJqM2pwRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796184108),
	('rdvBKHIfgz90c2fFetxy4M3VflrWfDrIAsMzxHR1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS2lpNzVTOGhZd1I2eDFHQnF1dHpsZlBvOHg3Mnh1RWE0R1RxTG5lVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNDoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2RhdGEtYXJ0aWtlbCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXJ0aWtlbCI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnQuYXJ0aWtlbCI7fX0=', 1796184763),
	('SgcV7AfVDYILSWbWFyvZbjrkhsjdai2L72TjepoT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDhlUThtaE1KWDdEMWc5VkUxWFh3Q3RleDBxTFdheURiQWM1T3hESyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToiZnJvbnQuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1796621579),
	('yxDXQjJ0EJDiQKD2cOEnSj4bO1YwXgR6IS0Px8QE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoieDAyR1FsVXRLNHc3M3V2TkVxV1I0ZmxFM096S3RHUWE5UG1VZFA4SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXRhLWFydGlrZWwiO3M6NToicm91dGUiO3M6MjA6ImFkbWluLWFydGljbGVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNGUwYjEzMDg4YmJkOWQ1NzcyYTA2NmRkYWMwMjBlZDAxZmJmNTc4ODNjZDIyZTNkMWI1NjJlOTcyNDE2Y2ZmNyI7fQ==', 1796184731);

-- Dumping structure for table toosmile.users
CREATE TABLE IF NOT EXISTS `users` (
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table toosmile.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Test User', 'test@example.com', '2026-11-10 20:11:01', '$2y$12$FC5JinSz078Bd1GcNz3xeOCiJ0Xf1CwISaVbjZtX4.h6JStD7AAn2', 'Pe6COaSZYJyKBLLMgdQZegjDR1lYJXC4xvLmjZQ6oEU8Qttn1xqXLBMRDDHe', '2026-11-10 20:11:02', '2026-11-10 20:11:02');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
