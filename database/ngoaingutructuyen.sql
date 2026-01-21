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


-- Dumping database structure for ngoaingutructuyen_laravel
CREATE DATABASE IF NOT EXISTS `ngoaingutructuyen_laravel` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `ngoaingutructuyen_laravel`;

-- Dumping structure for table ngoaingutructuyen_laravel.announcements
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.announcements: ~5 rows (approximately)
DELETE FROM `announcements`;
INSERT INTO `announcements` (`id`, `title`, `content`, `created_at`, `updated_at`) VALUES
	(1, 'Khai giảng khóa Tiếng Anh Giao Tiếp tháng 11', 'Trung tâm khai giảng lớp Tiếng Anh Giao Tiếp Cơ Bản vào ngày 10/11/2025. Đăng ký sớm để nhận ưu đãi 10% học phí.', '2025-10-18 16:19:28', NULL),
	(2, 'Tuyển sinh khóa học IELTS tháng 12', 'Chương trình IELTS 6.5+ với giáo viên bản ngữ, khai giảng ngày 05/12/2025. Có lớp online và offline.', '2025-10-18 16:19:28', NULL),
	(3, 'Thông báo nghỉ lễ 2/9', 'Trung tâm thông báo nghỉ lễ Quốc khánh từ ngày 1/9 đến 3/9. Các lớp học bắt đầu lại ngày 4/9.', '2025-09-01 08:00:00', NULL),
	(4, 'Ưu đãi học phí cho học viên cũ', 'Giảm 20% học phí cho học viên tái đăng ký khóa học mới trong năm 2025.', '2025-08-15 10:00:00', NULL),
	(5, 'Khai giảng khóa học tiếng Trung', 'Trung tâm khai giảng lớp Tiếng Trung vào ngày 1/11/2025. Đăng ký sớm để nhận ưu đãi 10% học phí.', '2025-10-22 22:28:57', NULL);

-- Dumping structure for table ngoaingutructuyen_laravel.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.cache: ~0 rows (approximately)
DELETE FROM `cache`;

-- Dumping structure for table ngoaingutructuyen_laravel.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.cache_locks: ~0 rows (approximately)
DELETE FROM `cache_locks`;

-- Dumping structure for table ngoaingutructuyen_laravel.classes
CREATE TABLE IF NOT EXISTS `classes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` bigint unsigned DEFAULT NULL,
  `schedule` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `teacher` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `classes_course_id_foreign` (`course_id`),
  CONSTRAINT `classes_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.classes: ~4 rows (approximately)
DELETE FROM `classes`;
INSERT INTO `classes` (`id`, `name`, `course_id`, `schedule`, `teacher`, `created_at`, `updated_at`) VALUES
	(5, 'Lớp Anh Giao Tiếp Buổi Tối', 1, 'Thứ 2 - 4 - 6 (18h30 - 20h00)', 'Cô Mai', '2025-11-20 11:28:22', NULL),
	(6, 'Lớp IELTS Cuối Tuần', 2, 'Thứ 7 - CN (14h00 - 17h00)', 'Thầy Quang', '2025-11-20 11:28:22', NULL),
	(7, 'Lớp Hàn Sơ Cấp A', 3, 'Thứ 3 - 5 (18h00 - 19h30)', 'Cô Kim', '2025-11-20 11:28:22', NULL),
	(8, 'Lớp Nhật N5 K5', 4, 'Thứ 7 - CN (8h00 - 10h00)', 'Thầy Sang', '2025-11-20 11:28:22', NULL);

-- Dumping structure for table ngoaingutructuyen_laravel.courses
CREATE TABLE IF NOT EXISTS `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `start_date` date DEFAULT NULL,
  `tuition_fee` int DEFAULT '0',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('open','upcoming') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'upcoming',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.courses: ~12 rows (approximately)
DELETE FROM `courses`;
INSERT INTO `courses` (`id`, `name`, `description`, `start_date`, `tuition_fee`, `image`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Tiếng Anh Giao Tiếp Cơ Bản', 'Khóa học rèn luyện kỹ năng giao tiếp tiếng Anh trong đời sống.', '2025-11-10', 2500000, 'https://nativex.edu.vn/wp-content/uploads/2023/11/nam-vung-cau-truc-ngu-phap-co-ban.jpg', 'open', '2025-11-20 11:28:22', NULL),
	(2, 'Luyện Thi IELTS 6.5+', 'Khóa luyện thi IELTS chuyên sâu, hướng đến mục tiêu 6.5-7.5.', '2025-12-05', 4800000, 'https://smartcom.vn/blog/wp-content/uploads/2024/01/bi-quyet-ielts.jpg', 'upcoming', '2025-11-20 11:28:22', NULL),
	(3, 'Tiếng Hàn Sơ Cấp 1', 'Khóa học tiếng Hàn căn bản: bảng chữ cái, từ vựng, hội thoại đơn giản.', '2025-11-20', 3000000, 'https://monday.edu.vn/wp-content/uploads/2023/08/tu-vung-tieng-han-so-cap-1-theo-chu-de.jpg', 'open', '2025-11-20 11:28:22', NULL),
	(4, 'Tiếng Nhật N5', 'Khóa học giúp học viên đạt trình độ tiếng Nhật N5 trong 3 tháng.', '2026-01-15', 3500000, 'https://nhatngucantho.com/wp-content/uploads/2021/05/5-khai-giang-khoa-hoc-n5-can-tho-nhat-ngu-minh-lan.jpg', 'upcoming', '2025-11-20 11:28:22', NULL),
	(5, 'Tiếng Trung', 'Trung tâm khai giảng lớp Tiếng Trung vào ngày 1/11/2025. Đăng ký sớm để nhận ưu đãi 10% học phí.', '2025-11-01', 3500000, 'https://hicado.com/wp-content/uploads/2021/06/learning-the-chinese-language-1-min.jpg', 'upcoming', '2025-11-20 11:28:22', NULL),
	(6, 'Tiếng Anh Giao Tiếp Nâng Cao', 'Khóa học giúp học viên luyện phản xạ, giao tiếp tự tin với người bản xứ qua các tình huống thực tế.', '2025-01-01', 3500000, '/uploads/1763689335_kh_tagtnc.jpg', 'open', '2025-11-20 11:28:22', '2025-11-20 18:42:15'),
	(7, 'Tiếng Trung Sơ Cấp 2', 'Tiếp tục khóa Sơ cấp 1, tăng cường hội thoại và ký tự Hán tự cơ bản.', '2024-02-01', 3400000, '/uploads/1763689323_kh_ttsc2.jpg', 'open', '2025-11-20 11:28:22', '2025-11-20 18:42:03'),
	(8, 'Tiếng Đức A1 – Giao Tiếp Cơ Bản', 'Khóa học tập trung phát âm, hội thoại đơn giản và từ vựng trình độ A1.', '2025-10-20', 4000000, '/uploads/1763689311_kh_tdcba1.png', 'open', '2025-11-20 11:28:22', '2025-11-20 18:41:51'),
	(9, 'Tiếng Pháp Nhập Môn', 'Khóa học dành cho người mới bắt đầu, tập trung phát âm và nền tảng ngữ pháp tiếng Pháp cơ bản.', '2025-12-07', 3400000, '/uploads/1763689292_kh_tpnm.jpg', 'upcoming', '2025-11-20 11:28:22', '2025-11-20 18:41:32'),
	(10, 'Luyện Thi IELTS 7.0+', 'Chương trình chuyên sâu Speaking – Writing với giáo viên IELTS 8.0+.', '2026-01-01', 6200000, '/uploads/1763689284_kh_ielts7.0.png', 'upcoming', '2025-11-20 11:28:22', '2025-11-20 18:41:24'),
	(11, 'Tiếng Nga Sơ Cấp', 'Làm quen bảng chữ cái, phát âm, từ vựng cơ bản tiếng Nga.', '2025-12-30', 3300000, '/uploads/1763689272_kh_tnsc.jpg', 'upcoming', '2025-11-20 11:28:22', '2025-11-20 18:41:12'),
	(12, 'Tiếng Ý Cơ Bản A1', 'Học phát âm – ngữ pháp – 600 từ vựng tiếng Ý cho người mới.', '2025-02-01', 3800000, '/uploads/1763689264_kh_tycba1.jpg', 'open', '2025-11-20 11:28:22', '2025-11-20 18:41:04');

-- Dumping structure for table ngoaingutructuyen_laravel.exams
CREATE TABLE IF NOT EXISTS `exams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL,
  `room` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exams_course_id_foreign` (`course_id`),
  CONSTRAINT `exams_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.exams: ~2 rows (approximately)
DELETE FROM `exams`;
INSERT INTO `exams` (`id`, `course_id`, `name`, `exam_date`, `exam_time`, `room`, `note`, `created_at`, `updated_at`) VALUES
	(2, 1, 'Kiểm tra cuối khóa', '2025-07-15', '07:00:00', 'D2', 'Thí sinh đến đúng giờ thi, trễ 15 phút sẽ không cho vào phòng thi.', '2025-11-20 11:28:22', NULL),
	(3, 3, 'Kiểm tra cuối khóa', '2025-07-15', '07:00:00', 'D3', 'Thí sinh đến đúng giờ thi, trễ 15 phút sẽ không cho vào phòng thi.', '2025-11-20 11:28:22', NULL);

-- Dumping structure for table ngoaingutructuyen_laravel.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.jobs: ~2 rows (approximately)
DELETE FROM `jobs`;
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
	(2, 'default', '{"uuid":"2694b255-5d29-46ad-aad6-a61d4654efd6","displayName":"App\\\\Mail\\\\SendResetCode","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"Illuminate\\\\Mail\\\\SendQueuedMailable","command":"O:34:\\"Illuminate\\\\Mail\\\\SendQueuedMailable\\":17:{s:8:\\"mailable\\";O:22:\\"App\\\\Mail\\\\SendResetCode\\":4:{s:4:\\"code\\";i:571168;s:4:\\"name\\";s:19:\\"Phạm Hoàng Phúc\\";s:2:\\"to\\";a:1:{i:0;a:2:{s:4:\\"name\\";N;s:7:\\"address\\";s:24:\\"phucphotpho110@gmail.com\\";}}s:6:\\"mailer\\";s:4:\\"smtp\\";}s:5:\\"tries\\";N;s:7:\\"timeout\\";N;s:13:\\"maxExceptions\\";N;s:17:\\"shouldBeEncrypted\\";b:0;s:10:\\"connection\\";N;s:5:\\"queue\\";N;s:12:\\"messageGroup\\";N;s:12:\\"deduplicator\\";N;s:5:\\"delay\\";N;s:11:\\"afterCommit\\";N;s:10:\\"middleware\\";a:0:{}s:7:\\"chained\\";a:0:{}s:15:\\"chainConnection\\";N;s:10:\\"chainQueue\\";N;s:19:\\"chainCatchCallbacks\\";N;s:3:\\"job\\";N;}"},"createdAt":1763900610,"delay":null}', 0, NULL, 1763900610, 1763900610),
	(3, 'default', '{"uuid":"79b117be-16a9-4d03-b7fb-3ae81180c7b0","displayName":"App\\\\Mail\\\\SendResetCode","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"Illuminate\\\\Mail\\\\SendQueuedMailable","command":"O:34:\\"Illuminate\\\\Mail\\\\SendQueuedMailable\\":17:{s:8:\\"mailable\\";O:22:\\"App\\\\Mail\\\\SendResetCode\\":4:{s:4:\\"code\\";i:886285;s:4:\\"name\\";s:19:\\"Phạm Hoàng Phúc\\";s:2:\\"to\\";a:1:{i:0;a:2:{s:4:\\"name\\";N;s:7:\\"address\\";s:24:\\"phucphotpho110@gmail.com\\";}}s:6:\\"mailer\\";s:4:\\"smtp\\";}s:5:\\"tries\\";N;s:7:\\"timeout\\";N;s:13:\\"maxExceptions\\";N;s:17:\\"shouldBeEncrypted\\";b:0;s:10:\\"connection\\";N;s:5:\\"queue\\";N;s:12:\\"messageGroup\\";N;s:12:\\"deduplicator\\";N;s:5:\\"delay\\";N;s:11:\\"afterCommit\\";N;s:10:\\"middleware\\";a:0:{}s:7:\\"chained\\";a:0:{}s:15:\\"chainConnection\\";N;s:10:\\"chainQueue\\";N;s:19:\\"chainCatchCallbacks\\";N;s:3:\\"job\\";N;}"},"createdAt":1763900734,"delay":null}', 0, NULL, 1763900734, 1763900734);

-- Dumping structure for table ngoaingutructuyen_laravel.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.migrations: ~2 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000001_create_cache_table', 1),
	(2, '2025_11_26_120256_add_avatar_to_users_table', 2);

-- Dumping structure for table ngoaingutructuyen_laravel.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.password_resets: ~0 rows (approximately)
DELETE FROM `password_resets`;
INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
	('phucphotpho110@gmail.com', '195584', '2025-11-23 05:35:59');

-- Dumping structure for table ngoaingutructuyen_laravel.registrations
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registrations_student_id_foreign` (`student_id`),
  KEY `registrations_course_id_foreign` (`course_id`),
  CONSTRAINT `registrations_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.registrations: ~2 rows (approximately)
DELETE FROM `registrations`;
INSERT INTO `registrations` (`id`, `student_id`, `course_id`, `status`, `created_at`, `updated_at`) VALUES
	(8, 24, 6, 'approved', '2025-11-20 07:29:16', '2025-12-31 07:41:46'),
	(9, 25, 1, 'approved', '2025-11-20 10:27:19', '2025-12-31 07:41:49'),
	(11, 26, 3, 'approved', '2025-12-31 07:41:27', '2025-12-31 07:41:50');

-- Dumping structure for table ngoaingutructuyen_laravel.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.sessions: ~5 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('2PMuWfYUEVH7yq7NjiJMFVP8Xz9GLMlCKb1wyb16', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVU5BMTExMnVrUHkyWGcxcFV2QVNjSmdUM0lLZVNGWm1VWFMySURHdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbiI7czo1OiJyb3V0ZSI7czoxNToiYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1766767269),
	('EFuxHfBr80pVg86TSprpRUNGrctwhKamvDHu7Zqk', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYTVJV0FRNjdnWmxMS3p4YmtPcEh0TzUwUVZHMWhXUGxpM3QwaGF4dyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MzoiaHR0cDovL25nb2Fpbmd1dHJ1Y3R1eWVuLWxhcmF2ZWwudGVzdC9hZG1pbiI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjUxOiJodHRwOi8vbmdvYWluZ3V0cnVjdHV5ZW4tbGFyYXZlbC50ZXN0L2FkbWluL3JlcG9ydHMiO3M6NToicm91dGUiO3M6MTk6ImFkbWluLnJlcG9ydHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1766838233),
	('HrqUdKIhFr9VSvcGUtQETxD9AuboI0nY4hbErbTl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQVY2NUNrS2ZxamN2NTVWdlpGNHlERGV5NTVIOGF0SVdSeWl3WmV2UiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHA6Ly9uZ29haW5ndXRydWN0dXllbi1sYXJhdmVsLnRlc3QvYWRtaW4vc2V0dGluZ3MiO3M6NToicm91dGUiO3M6MjA6ImFkbWluLnNldHRpbmdzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1767445431),
	('UPoBNj2Xj3lkze3hM3eznCCX2RlIv1THN1N9r1pN', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVWlqalpTOElnUGJnMWlMZGgxNjJBcXBwMGl4bVJwRVJsek10TWFFWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZXBvcnRzIjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5yZXBvcnRzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1766829256),
	('WHxqOgQDLT7vfNCVKPxCfIDxknwmwYuo0zrSTq3j', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoic2tXT2pRcFlqdDdxZDAxekNkZlJBamUxS0dBZU9Wd2xYc2RsNjN4QiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly9uZ29haW5ndXRydWN0dXllbi1sYXJhdmVsLnRlc3QvYWRtaW4vcmVwb3J0cyI7czo1OiJyb3V0ZSI7czoxOToiYWRtaW4ucmVwb3J0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1767192200),
	('yDCGT81KbpimCE8Q5VXwGxuRWAr6CT0tWKsTvy2C', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRDRIeGVPQTdnWmxhUGk2Mzl2Y3AwOGZBeW14cEVFOWl2eTZaMjF5VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9uZ29haW5ndXRydWN0dXllbi1sYXJhdmVsLnRlc3QvYWRtaW4iO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1766830795);

-- Dumping structure for table ngoaingutructuyen_laravel.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.settings: ~1 rows (approximately)
DELETE FROM `settings`;
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
	(1, 'marquee_text', 'Chào mừng các bạn học viên đến với Trung Tâm Ngoại Ngữ!', '2026-01-03 12:44:14', '2026-01-03 12:44:14');

-- Dumping structure for table ngoaingutructuyen_laravel.students
CREATE TABLE IF NOT EXISTS `students` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `students_user_id_foreign` (`user_id`),
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.students: ~0 rows (approximately)
DELETE FROM `students`;
INSERT INTO `students` (`id`, `full_name`, `email`, `phone`, `address`, `user_id`, `created_at`, `updated_at`) VALUES
	(24, 'Học Viên Test', 'test@gmail.com', '0909123456', 'TP. Hồ Chí Minh', 15, '2025-11-20 05:46:00', '2025-11-20 05:46:00'),
	(25, 'Phạm Hoàng Phúc', 'phucphotpho110@gmail.com', '0919724996', 'Cà Mau', 16, '2025-11-20 09:08:16', '2025-11-20 09:08:16'),
	(26, 'Trần anh dũng', 'trumduc2fascan@gmail.com', '0123456789', 'cà mau', 17, '2025-12-31 07:41:06', '2025-12-31 07:41:27');

-- Dumping structure for table ngoaingutructuyen_laravel.timetables
CREATE TABLE IF NOT EXISTS `timetables` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `class_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `content` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `timetables_class_id_foreign` (`class_id`),
  CONSTRAINT `timetables_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.timetables: ~0 rows (approximately)
DELETE FROM `timetables`;
INSERT INTO `timetables` (`id`, `class_id`, `date`, `start_time`, `end_time`, `content`, `created_at`, `updated_at`) VALUES
	(1, 5, '2025-05-01', '07:00:00', '10:00:00', 'Cơ bản', '2025-11-20 11:28:22', NULL);

-- Dumping structure for table ngoaingutructuyen_laravel.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ngoaingutructuyen_laravel.users: ~0 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `phone`, `avatar`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'admin', '$2y$12$NCpW5dsZC1ZLR17fwwJQVeDfmgs7cwkIMuAk5cZlHj0v9vKkJVwj2', 'Hoàng Phúc', 'phucphotpho2020@gmail.com', '0123456789', NULL, 'admin', '2025-10-18 09:13:23', '2025-11-20 05:34:51'),
	(15, 'hocvientest', '$2y$12$dofVy/nrRmOrwlpAeNdfXeZwnGCznPPDiEGb9pn6I0n5JrknG5Rq.', 'Học Viên Test', 'test@gmail.com', NULL, NULL, 'user', '2025-11-20 05:46:00', '2025-11-20 05:46:00'),
	(16, 'phuc', '$2y$12$Xikvy9Am58hhL.4OjRJ7W.ewdAnXzZmZOxyhdxceJGQVkQMSjbP5u', 'Phạm Hoàng Phúc', 'phucphotpho110@gmail.com', '0919724996', 'uploads/avatars/1764166294_eb0255922709ab57f218.jpg', 'user', '2025-11-20 09:08:16', '2025-11-26 07:11:34'),
	(17, 'anhdung', '$2y$12$OwR/KYnSgOHfvAPp7uDVMuFdoIu.Lf..TXCgb7scgBz1BfEwEegba', 'Trần anh dũng', 'trumduc2fascan@gmail.com', '0123456789', NULL, 'user', '2025-12-31 07:41:06', '2025-12-31 07:41:06');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
