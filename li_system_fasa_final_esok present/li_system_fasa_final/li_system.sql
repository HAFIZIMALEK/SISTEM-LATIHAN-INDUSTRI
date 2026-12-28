-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2026 at 06:52 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `li_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slots` smallint UNSIGNED DEFAULT NULL,
  `closing_date` date DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `user_id`, `company_id`, `title`, `body`, `slots`, `closing_date`, `is_pinned`, `created_at`, `updated_at`) VALUES
(2, 10, 5, 'Awan Digital membuka 4 tempat latihan web', 'Terbuka kepada pelajar yang mempunyai asas PHP atau JavaScript.\n\nSkop: pembangunan modul Laravel, ujian dan sokongan pelanggan.\nElaun: RM1,000 sebulan.\nTempoh: Mac hingga Ogos 2027.', 4, '2027-01-31', 1, '2026-12-10 01:00:00', '2026-12-10 01:00:00'),
(3, 12, 7, 'DataMuda mencari pelatih analitik data', 'Sesuai untuk pelajar yang gemar SQL, Excel dan Power BI.\r\n\r\nSila sertakan contoh projek data dalam resume anda.', 2, '2027-01-22', 1, '2026-12-15 03:30:00', '2026-12-24 09:52:15'),
(4, 11, 9, 'Kekosongan LI di Perpustakaan Komuniti Seremban', 'Tugas merangkumi pengkatalogan, khidmat pembaca dan program literasi maklumat.\r\n\r\nKeutamaan kepada pelajar IM110.', 3, '2027-02-05', 1, '2026-12-18 06:00:00', '2026-12-24 09:52:04'),
(5, 10, NULL, 'Peringatan: lengkapkan resume sebelum memohon', 'Resume perlu lengkap 100% sebelum permohonan semester Mac - Ogos 2027 boleh dihantar. Sila semak bahagian projek dan kemahiran.', NULL, NULL, 0, '2026-12-20 01:00:00', '2026-12-20 01:00:00'),
(6, 13, 8, 'Teknologi Bayu: pelatih sokongan rangkaian', 'Kekosongan ini telah ditutup. Terima kasih kepada semua pemohon.', 2, '2026-12-20', 1, '2026-11-25 02:00:00', '2026-12-24 09:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('sistem-li-cache-17ba0791499db908433b80f37c5fbc89b870084b', 'i:7;', 1798483458),
('sistem-li-cache-17ba0791499db908433b80f37c5fbc89b870084b:timer', 'i:1798483458;', 1798483458),
('sistem-li-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1798207478),
('sistem-li-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1798207478;', 1798207478),
('sistem-li-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1798482577),
('sistem-li-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1798482577;', 1798482577),
('sistem-li-cache-7b52009b64fd0a2a49e6d8a939753077792b0554', 'i:3;', 1798480991),
('sistem-li-cache-7b52009b64fd0a2a49e6d8a939753077792b0554:timer', 'i:1798480991;', 1798480991),
('sistem-li-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5', 'i:7;', 1798482347),
('sistem-li-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5:timer', 'i:1798482347;', 1798482347),
('sistem-li-cache-f1abd670358e036c31296e66b3b66c382ac00812', 'i:1;', 1798208743),
('sistem-li-cache-f1abd670358e036c31296e66b3b66c382ac00812:timer', 'i:1798208743;', 1798208743),
('sistem-li-cache-fa35e192121eabf3dabf9f5ea6abdbcbc107ac3b', 'i:1;', 1798482532),
('sistem-li-cache-fa35e192121eabf3dabf9f5ea6abdbcbc107ac3b:timer', 'i:1798482532;', 1798482532);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `industry` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`) VALUES
(1, 'Tech Nusantara Sdn Bhd', 'Information Technology', 'Level 5, Menara ABC, Jalan Ampang', 'Kuala Lumpur', 'Kuala Lumpur', 'Puan Aminah', 'hr@technusantara.test', '03-21234567', '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 'Digital Wawasan Sdn Bhd', 'Software Development', 'No 8, Persiaran APEC, Cyberjaya', 'Cyberjaya', 'Selangor', 'Encik Rahman', 'hr@digitalwawasan.test', '03-88887777', '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(3, 'Arkib Negara Malaysia', 'Government / Records', 'Jalan Duta', 'Kuala Lumpur', 'Kuala Lumpur', 'Cik Siti', 'li@arkib.test', '03-62010688', '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(5, 'Awan Digital Solutions Sdn Bhd', 'Pembangunan Perisian', 'Aras 8, Menara Sentral 3, Jalan Stesen Sentral', 'Kuala Lumpur', 'Kuala Lumpur', 'Farah Nabila binti Kamal', 'hr@awandigital.test', '03-2700 0101', '2026-01-12 02:00:00', '2026-01-12 02:00:00'),
(6, 'Arkib Warisan Selangor', 'Pengurusan Rekod dan Arkib', 'No. 12, Persiaran Perbandaran, Seksyen 14', 'Shah Alam', 'Selangor', 'Shahrul Nizam bin Idris', 'latihan@arkibwarisan.test', '03-5500 0202', '2026-01-12 02:00:00', '2026-01-12 02:00:00'),
(7, 'DataMuda Analytics Sdn Bhd', 'Analitik Data', 'Unit 5-2, Blok B, Jalan Teknokrat 5', 'Cyberjaya', 'Selangor', 'Lim Mei Yee', 'careers@datamuda.test', '03-8300 0303', '2026-01-12 02:00:00', '2026-01-12 02:00:00'),
(8, 'Teknologi Bayu Sdn Bhd', 'Perkhidmatan IT dan Rangkaian', 'No. 27, Jalan Bayu Tinggi 2', 'Klang', 'Selangor', 'Ganesh a/l Subramaniam', 'hr@teknologibayu.test', '03-3300 0404', '2026-01-12 02:00:00', '2026-01-12 02:00:00'),
(9, 'Perpustakaan Komuniti Seremban', 'Perpustakaan', 'Jalan Taman Bunga, Pusat Bandar', 'Seremban', 'Negeri Sembilan', 'Azlina binti Harun', 'admin@pustakaseremban.test', '06-7600 0505', '2026-01-12 02:00:00', '2026-01-12 02:00:00'),
(10, 'Klinik Digital Sihat Sdn Bhd', 'Teknologi Kesihatan', 'Tingkat 3, Wisma Harmoni, Jalan Tebrau', 'Johor Bahru', 'Johor', 'Khairul Anuar bin Salleh', 'hr@kliniksihat.test', '07-3300 0606', '2026-01-12 02:00:00', '2026-01-12 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `company_messages`
--

CREATE TABLE `company_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `to_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attached_resume` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_messages`
--

INSERT INTO `company_messages` (`id`, `company_id`, `user_id`, `to_email`, `subject`, `body`, `attached_resume`, `created_at`, `updated_at`) VALUES
(1, 10, 19, 'hr@kliniksihat.test', 'Permohonan Latihan Industri - Nurul Huda binti Ismail (2022200106)', 'Saya Nurul Huda binti Ismail, pelajar program IM245 - Bachelor of Information Science (Hons) Information Systems Management, ingin memohon untuk menjalani latihan industri di Klinik Digital Sihat Sdn Bhd sebagai System Analyst Intern dari 02/03/2026 hingga 14/08/2026.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nNurul Huda binti Ismail\n012-000 0106', 1, '2026-01-27 02:45:00', '2026-01-27 02:45:00'),
(2, 5, 14, 'hr@awandigital.test', 'Permohonan Latihan Industri - Nur Aina Sofea binti Rahman (2024100101)', 'Saya Nur Aina Sofea binti Rahman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Awan Digital Solutions Sdn Bhd sebagai Web Developer Intern dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nNur Aina Sofea binti Rahman\n012-000 0101', 1, '2026-09-01 02:45:00', '2026-09-01 02:45:00'),
(3, 6, 15, 'latihan@arkibwarisan.test', 'Permohonan Latihan Industri - Muhammad Haziq bin Azman (2024100102)', 'Saya Muhammad Haziq bin Azman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Arkib Warisan Selangor sebagai Pelatih Pengurusan Rekod dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nMuhammad Haziq bin Azman\n012-000 0102', 1, '2026-09-02 02:45:00', '2026-09-02 02:45:00'),
(4, 7, 16, 'careers@datamuda.test', 'Permohonan Latihan Industri - Siti Khadijah binti Omar (2023200103)', 'Saya Siti Khadijah binti Omar, pelajar program IM245 - Bachelor of Information Science (Hons) Information Systems Management, ingin memohon untuk menjalani latihan industri di DataMuda Analytics Sdn Bhd sebagai Data Analyst Intern dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nSiti Khadijah binti Omar\n012-000 0103', 1, '2026-09-03 02:45:00', '2026-09-03 02:45:00'),
(5, 5, 17, 'hr@awandigital.test', 'Permohonan Latihan Industri - Tan Wei Ling (2023300104)', 'Saya Tan Wei Ling, pelajar program CS240 - Bachelor of Information Technology (Hons), ingin memohon untuk menjalani latihan industri di Awan Digital Solutions Sdn Bhd sebagai UI/UX Intern dari 01/03/2027 hingga 13/08/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nTan Wei Ling\n012-000 0104', 1, '2026-12-15 02:45:00', '2026-12-15 02:45:00'),
(6, 8, 13, 'hr@teknologibayu.test', 'Pertanyaan kekosongan latihan industri Mac 2027', 'Salam sejahtera,\n\nBolehkah pihak tuan maklumkan bilangan kekosongan latihan industri bagi tempoh Mac hingga Ogos 2027?\n\nTerima kasih.\n\nPriya a/p Nair\nKoordinator LI, CS240', 0, '2026-11-23 02:00:00', '2026-11-23 02:00:00'),
(7, 6, 15, 'latihan@arkibwarisan.test', 'Permohonan Latihan Industri - Muhammad Haziq bin Azman (2024100102)', 'Saya Muhammad Haziq bin Azman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Arkib Warisan Selangor sebagai Pelatih Pengurusan Rekod dari 05/10/2026 hingga 19/02/2027.\r\n\r\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\r\n\r\nSekian, terima kasih.\r\n\r\nMuhammad Haziq bin Azman\r\n012-000 0102', 1, '2026-12-25 06:24:45', '2026-12-25 06:24:45'),
(8, 5, 14, 'hr@awandigital.test', 'Permohonan Latihan Industri - Nur Aina Sofea binti Rahman (2024100101)', 'Saya Nur Aina Sofea binti Rahman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Awan Digital Solutions Sdn Bhd sebagai Web Developer Intern dari 05/10/2026 hingga 19/02/2027.\r\n\r\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\r\n\r\nSekian, terima kasih.\r\n\r\nNur Aina Sofea binti Rahman\r\n012-000 0101', 1, '2026-12-28 10:27:55', '2026-12-28 10:27:55');

-- --------------------------------------------------------

--
-- Table structure for table `company_supervisors`
--

CREATE TABLE `company_supervisors` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_version` int UNSIGNED NOT NULL DEFAULT '1',
  `expires_at` timestamp NULL DEFAULT NULL,
  `last_access_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_supervisors`
--

INSERT INTO `company_supervisors` (`id`, `company_id`, `name`, `email`, `link_version`, `expires_at`, `last_access_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 5, 'Hafiz bin Roslan', 'hafiz@awandigital.test', 1, '2027-03-21 15:59:59', '2026-12-28 10:43:02', '2026-12-28 09:22:47', '2026-12-28 10:43:02', NULL),
(2, 7, 'Jason Lee', 'jason@datamuda.test', 1, '2027-03-21 15:59:59', '2026-12-28 10:24:47', '2026-12-28 10:02:11', '2026-12-28 10:24:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `coordinator_programme`
--

CREATE TABLE `coordinator_programme` (
  `user_id` bigint UNSIGNED NOT NULL,
  `programme_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coordinator_programme`
--

INSERT INTO `coordinator_programme` (`user_id`, `programme_id`) VALUES
(2, 3),
(11, 4),
(12, 5),
(13, 6);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint UNSIGNED NOT NULL,
  `placement_id` bigint UNSIGNED NOT NULL,
  `company_supervisor_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `scheduled_at` datetime NOT NULL,
  `mode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agenda` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'proposed',
  `sv_note` text COLLATE utf8mb4_unicode_ci,
  `ratings` json DEFAULT NULL,
  `answers` json DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `placement_id`, `company_supervisor_id`, `user_id`, `scheduled_at`, `mode`, `location`, `agenda`, `status`, `sv_note`, `ratings`, `answers`, `summary`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 11, '2026-12-30 15:41:00', 'online', 'https://meet.google.com/tbv-tkyf-gfp', 'membincangkan tentang pelajar', 'confirmed', NULL, NULL, NULL, NULL, NULL, '2026-12-28 09:42:48', '2026-12-28 09:44:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `letter_settings`
--

CREATE TABLE `letter_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `institution_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faculty_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ref_prefix` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signatory_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signatory_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `closing_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subject_line` text COLLATE utf8mb4_unicode_ci,
  `opening_line` text COLLATE utf8mb4_unicode_ci,
  `body_paragraphs` text COLLATE utf8mb4_unicode_ci,
  `closing_line` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `letter_settings`
--

INSERT INTO `letter_settings` (`id`, `institution_name`, `faculty_name`, `address`, `phone`, `fax`, `website`, `logo_path`, `banner_path`, `ref_prefix`, `course_code`, `contact_name`, `contact_phone`, `contact_email`, `signatory_name`, `signatory_title`, `signature_path`, `closing_note`, `tagline`, `created_at`, `updated_at`, `subject_line`, `opening_line`, `body_paragraphs`, `closing_line`) VALUES
(1, 'Universiti Teknologi MARA', 'Fakulti / Akademi Anda', 'Alamat kampus, Poskod Bandar, Negeri, MALAYSIA', '+603-0000 0000', '+603-0000 0001', 'https://www.uitm.edu.my', NULL, NULL, '100-LI', 'IMS566', 'Koordinator Latihan Industri', '03-0000 0000', 'li@universiti.edu.my', 'NAMA PENANDATANGAN', 'Timbalan Dekan (Hal Ehwal Akademik & Antarabangsa)', NULL, '...disertakan cv pelajar', 'Integrated, Moderate & Contemporary', '2026-12-15 06:53:40', '2026-12-15 06:53:40', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `logbooks`
--

CREATE TABLE `logbooks` (
  `id` bigint UNSIGNED NOT NULL,
  `placement_id` bigint UNSIGNED NOT NULL,
  `week_no` tinyint UNSIGNED NOT NULL,
  `week_start` date NOT NULL,
  `week_end` date NOT NULL,
  `activities` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `learning_outcome` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sv_comment` text COLLATE utf8mb4_unicode_ci,
  `sv_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sv_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logbooks`
--

INSERT INTO `logbooks` (`id`, `placement_id`, `week_no`, `week_start`, `week_end`, `activities`, `learning_outcome`, `status`, `comment`, `created_at`, `updated_at`, `sv_comment`, `sv_name`, `sv_verified_at`) VALUES
(1, 4, 1, '2026-10-05', '2026-10-09', 'Taklimat syarikat, pemasangan persekitaran pembangunan (Laragon, Git, VS Code) dan membaca dokumentasi projek.', 'Memahami struktur pasukan dan aliran kerja Git.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 01:30:00', '2026-12-28 10:43:35', 'bxdfsdvsd', 'Hafiz bin Roslan', '2026-12-28 10:43:35'),
(2, 4, 2, '2026-10-12', '2026-10-16', 'Membina halaman senarai pelanggan menggunakan Blade dan Bootstrap.', 'Belajar menyusun komponen Blade supaya boleh diguna semula.', 'verified', NULL, '2026-10-16 01:30:00', '2026-12-28 10:43:42', 'vdadvc', 'Hafiz bin Roslan', NULL),
(3, 4, 3, '2026-10-19', '2026-10-23', 'Menambah carian, penapis dan pagination pada senarai pelanggan.', 'Memahami cara menulis query Eloquent yang cekap.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 01:30:00', '2026-10-25 18:15:00', NULL, NULL, NULL),
(4, 4, 4, '2026-10-26', '2026-10-30', 'Membangunkan borang invois serta validasi di bahagian server.', 'Belajar menggunakan Form Request dan mesej ralat yang jelas.', 'verified', NULL, '2026-10-30 01:30:00', '2026-11-01 18:15:00', NULL, NULL, NULL),
(5, 4, 5, '2026-11-02', '2026-11-06', 'Menjana invois PDF dan menyelaraskan reka letak mengikut templat syarikat.', 'Memahami had CSS dalam penjanaan PDF.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 01:30:00', '2026-11-08 18:15:00', NULL, NULL, NULL),
(6, 4, 6, '2026-11-09', '2026-11-13', 'Membaiki lima pepijat yang dilaporkan oleh pasukan ujian.', 'Belajar mencari punca pepijat melalui log dan ujian semula.', 'verified', NULL, '2026-11-13 01:30:00', '2026-11-15 18:15:00', NULL, NULL, NULL),
(7, 4, 7, '2026-11-16', '2026-11-20', 'Menulis feature test untuk modul pelanggan dan invois.', 'Memahami kepentingan ujian automatik sebelum deploy.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 01:30:00', '2026-11-22 18:15:00', NULL, NULL, NULL),
(8, 4, 8, '2026-11-23', '2026-11-27', 'Mengoptimumkan query laporan bulanan dan menambah index pangkalan data.', 'Masa muat laporan berkurang daripada 6 saat kepada 1 saat.', 'verified', NULL, '2026-11-27 01:30:00', '2026-11-29 18:15:00', NULL, NULL, NULL),
(9, 4, 9, '2026-11-30', '2026-12-04', 'Membangunkan modul peranan dan kebenaran pengguna.', 'Belajar menggunakan Policy dan middleware Laravel.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 01:30:00', '2026-12-06 18:15:00', NULL, NULL, NULL),
(10, 4, 10, '2026-12-07', '2026-12-11', 'Mengintegrasikan notifikasi emel untuk invois tertunggak.', 'Memahami penggunaan queue untuk menghantar emel.', 'submitted', NULL, '2026-12-11 01:30:00', '2026-12-11 01:30:00', NULL, NULL, NULL),
(11, 4, 11, '2026-12-14', '2026-12-18', 'Membantu deploy versi baharu ke server staging dan menyediakan nota keluaran.', 'Belajar langkah deploy dan cara rollback jika berlaku masalah.', 'submitted', NULL, '2026-12-18 01:30:00', '2026-12-18 01:30:00', NULL, NULL, NULL),
(12, 5, 1, '2026-10-05', '2026-10-09', 'Taklimat keselamatan arkib dan lawatan ke bilik simpanan rekod.', 'Memahami kawalan suhu dan kelembapan bagi rekod fizikal.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 01:30:00', '2026-10-11 18:15:00', NULL, NULL, NULL),
(13, 5, 2, '2026-10-12', '2026-10-16', 'Mengelas 120 fail jabatan mengikut skema klasifikasi.', 'Belajar menggunakan kod klasifikasi secara konsisten.', 'verified', NULL, '2026-10-16 01:30:00', '2026-10-18 18:15:00', NULL, NULL, NULL),
(14, 5, 3, '2026-10-19', '2026-10-23', 'Memasukkan metadata rekod ke dalam sistem inventori.', 'Memahami medan metadata wajib bagi carian.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 01:30:00', '2026-10-25 18:15:00', NULL, NULL, NULL),
(15, 5, 4, '2026-10-26', '2026-10-30', 'Mengimbas 300 helaian dokumen dan menyemak kualiti imej.', 'Belajar tetapan resolusi yang sesuai untuk pendigitalan.', 'verified', NULL, '2026-10-30 01:30:00', '2026-11-01 18:15:00', NULL, NULL, NULL),
(16, 5, 5, '2026-11-02', '2026-11-06', 'Membina indeks dan menamakan fail digital mengikut piawaian unit.', 'Penamaan yang seragam memudahkan carian semula.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 01:30:00', '2026-11-08 18:15:00', NULL, NULL, NULL),
(17, 5, 6, '2026-11-09', '2026-11-13', 'Membantu perkhidmatan rujukan kepada lima penyelidik.', 'Belajar mentafsir permintaan maklumat pengguna.', 'verified', NULL, '2026-11-13 01:30:00', '2026-11-15 18:15:00', NULL, NULL, NULL),
(18, 5, 7, '2026-11-16', '2026-11-20', 'Menyemak jadual pelupusan rekod bersama pegawai.', 'Memahami tempoh simpanan dan kelulusan pelupusan.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 01:30:00', '2026-11-22 18:15:00', NULL, NULL, NULL),
(19, 5, 8, '2026-11-23', '2026-11-27', 'Membaiki dokumen koyak menggunakan bahan pemuliharaan asas.', 'Belajar teknik pengendalian dokumen lama.', 'verified', NULL, '2026-11-27 01:30:00', '2026-11-29 18:15:00', NULL, NULL, NULL),
(20, 5, 9, '2026-11-30', '2026-12-04', 'Menyediakan bahan pameran sejarah tempatan.', 'Belajar memilih dan menulis kapsyen bahan arkib.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 01:30:00', '2026-12-06 18:15:00', NULL, NULL, NULL),
(21, 5, 10, '2026-12-07', '2026-12-11', 'Mengaudit 200 rekod dalam sistem dan membetulkan data yang salah.', 'Memahami kepentingan kualiti data.', 'submitted', NULL, '2026-12-11 01:30:00', '2026-12-11 01:30:00', NULL, NULL, NULL),
(22, 5, 11, '2026-12-14', '2026-12-18', 'Menyediakan laporan kemajuan projek pendigitalan.', 'Belajar merumuskan statistik kerja dalam bentuk laporan.', 'submitted', NULL, '2026-12-18 01:30:00', '2026-12-18 01:30:00', NULL, NULL, NULL),
(23, 6, 1, '2026-10-05', '2026-10-09', 'Taklimat pasukan data dan penetapan akses pangkalan data.', 'Memahami polisi keselamatan data pelanggan.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 01:30:00', '2026-10-11 18:15:00', NULL, NULL, NULL),
(24, 6, 2, '2026-10-12', '2026-10-16', 'Membersihkan data jualan 12 bulan menggunakan Excel dan Python.', 'Belajar mengenal pasti data berganda dan nilai kosong.', 'verified', NULL, '2026-10-16 01:30:00', '2026-10-18 18:15:00', NULL, NULL, NULL),
(25, 6, 3, '2026-10-19', '2026-10-23', 'Menulis query SQL untuk laporan jualan mengikut negeri.', 'Menguasai penggunaan JOIN dan GROUP BY.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 01:30:00', '2026-10-25 18:15:00', NULL, NULL, NULL),
(26, 6, 4, '2026-10-26', '2026-10-30', 'Membina papan pemuka jualan dalam Power BI.', 'Belajar memilih jenis carta yang sesuai.', 'verified', NULL, '2026-10-30 01:30:00', '2026-11-01 18:15:00', NULL, NULL, NULL),
(27, 6, 5, '2026-11-02', '2026-11-06', 'Membentangkan papan pemuka kepada penyelia dan membuat pembetulan.', 'Belajar menerangkan data kepada orang bukan teknikal.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 01:30:00', '2026-11-08 18:15:00', NULL, NULL, NULL),
(28, 6, 6, '2026-11-09', '2026-11-13', 'Menganalisis kadar pelanggan berhenti melanggan.', 'Memahami konsep churn dan segmentasi pelanggan.', 'verified', NULL, '2026-11-13 01:30:00', '2026-11-15 18:15:00', NULL, NULL, NULL),
(29, 6, 7, '2026-11-16', '2026-11-20', 'Mengautomasikan laporan mingguan menggunakan skrip Python.', 'Menjimatkan kira-kira tiga jam kerja manual seminggu.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 01:30:00', '2026-11-22 18:15:00', NULL, NULL, NULL),
(30, 6, 8, '2026-11-23', '2026-11-27', 'Menyediakan kamus data untuk projek pelanggan.', 'Memahami kepentingan definisi data yang seragam.', 'verified', NULL, '2026-11-27 01:30:00', '2026-11-29 18:15:00', NULL, NULL, NULL),
(31, 6, 9, '2026-11-30', '2026-12-04', 'Membuat ramalan jualan ringkas berdasarkan trend bulanan.', 'Belajar had ramalan apabila data bermusim.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 01:30:00', '2026-12-06 18:15:00', NULL, NULL, NULL),
(32, 6, 10, '2026-12-07', '2026-12-11', 'Menyemak ketepatan data antara sistem sumber dan papan pemuka.', 'Belajar membuat semakan silang data.', 'submitted', NULL, '2026-12-11 01:30:00', '2026-12-11 01:30:00', NULL, NULL, NULL),
(33, 6, 11, '2026-12-14', '2026-12-18', 'Menyediakan laporan akhir tahun untuk dua pelanggan.', 'Belajar mengurus tarikh akhir beberapa tugasan serentak.', 'submitted', NULL, '2026-12-18 01:30:00', '2026-12-18 01:30:00', NULL, NULL, NULL),
(34, 3, 1, '2026-03-02', '2026-03-06', 'Menemu bual pengguna dan mendokumenkan keperluan modul pendaftaran pesakit.', 'Memahami aliran kerja sebenar di klinik bagi pendaftaran pesakit.', 'verified', 'Baik. Teruskan usaha.', '2026-03-06 01:30:00', '2026-03-08 18:15:00', NULL, NULL, NULL),
(35, 3, 2, '2026-03-09', '2026-03-13', 'Menguji modul pendaftaran pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk pendaftaran pesakit.', 'verified', NULL, '2026-03-13 01:30:00', '2026-03-15 18:15:00', NULL, NULL, NULL),
(36, 3, 3, '2026-03-16', '2026-03-20', 'Menemu bual pengguna dan mendokumenkan keperluan modul jadual doktor.', 'Memahami aliran kerja sebenar di klinik bagi jadual doktor.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-03-20 01:30:00', '2026-03-22 18:15:00', NULL, NULL, NULL),
(37, 3, 4, '2026-03-23', '2026-03-27', 'Menguji modul jadual doktor, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk jadual doktor.', 'verified', NULL, '2026-03-27 01:30:00', '2026-03-29 18:15:00', NULL, NULL, NULL),
(38, 3, 5, '2026-03-30', '2026-04-03', 'Menemu bual pengguna dan mendokumenkan keperluan modul tempahan janji temu.', 'Memahami aliran kerja sebenar di klinik bagi tempahan janji temu.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-04-03 01:30:00', '2026-04-05 18:15:00', NULL, NULL, NULL),
(39, 3, 6, '2026-04-06', '2026-04-10', 'Menguji modul tempahan janji temu, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk tempahan janji temu.', 'verified', NULL, '2026-04-10 01:30:00', '2026-04-12 18:15:00', NULL, NULL, NULL),
(40, 3, 7, '2026-04-13', '2026-04-17', 'Menemu bual pengguna dan mendokumenkan keperluan modul peringatan SMS dan emel.', 'Memahami aliran kerja sebenar di klinik bagi peringatan SMS dan emel.', 'verified', 'Baik. Teruskan usaha.', '2026-04-17 01:30:00', '2026-04-19 18:15:00', NULL, NULL, NULL),
(41, 3, 8, '2026-04-20', '2026-04-24', 'Menguji modul peringatan SMS dan emel, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk peringatan SMS dan emel.', 'verified', NULL, '2026-04-24 01:30:00', '2026-04-26 18:15:00', NULL, NULL, NULL),
(42, 3, 9, '2026-04-27', '2026-05-01', 'Menemu bual pengguna dan mendokumenkan keperluan modul rekod lawatan.', 'Memahami aliran kerja sebenar di klinik bagi rekod lawatan.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-05-01 01:30:00', '2026-05-03 18:15:00', NULL, NULL, NULL),
(43, 3, 10, '2026-05-04', '2026-05-08', 'Menguji modul rekod lawatan, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk rekod lawatan.', 'verified', NULL, '2026-05-08 01:30:00', '2026-05-10 18:15:00', NULL, NULL, NULL),
(44, 3, 11, '2026-05-11', '2026-05-15', 'Menemu bual pengguna dan mendokumenkan keperluan modul carian pesakit.', 'Memahami aliran kerja sebenar di klinik bagi carian pesakit.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-05-15 01:30:00', '2026-05-17 18:15:00', NULL, NULL, NULL),
(45, 3, 12, '2026-05-18', '2026-05-22', 'Menguji modul carian pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk carian pesakit.', 'verified', NULL, '2026-05-22 01:30:00', '2026-05-24 18:15:00', NULL, NULL, NULL),
(46, 3, 13, '2026-05-25', '2026-05-29', 'Menemu bual pengguna dan mendokumenkan keperluan modul laporan harian klinik.', 'Memahami aliran kerja sebenar di klinik bagi laporan harian klinik.', 'verified', 'Baik. Teruskan usaha.', '2026-05-29 01:30:00', '2026-05-31 18:15:00', NULL, NULL, NULL),
(47, 3, 14, '2026-06-01', '2026-06-05', 'Menguji modul laporan harian klinik, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk laporan harian klinik.', 'verified', NULL, '2026-06-05 01:30:00', '2026-06-07 18:15:00', NULL, NULL, NULL),
(48, 3, 15, '2026-06-08', '2026-06-12', 'Menemu bual pengguna dan mendokumenkan keperluan modul pengurusan pengguna.', 'Memahami aliran kerja sebenar di klinik bagi pengurusan pengguna.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-06-12 01:30:00', '2026-06-14 18:15:00', NULL, NULL, NULL),
(49, 3, 16, '2026-06-15', '2026-06-19', 'Menguji modul pengurusan pengguna, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk pengurusan pengguna.', 'verified', NULL, '2026-06-19 01:30:00', '2026-06-21 18:15:00', NULL, NULL, NULL),
(50, 3, 17, '2026-06-22', '2026-06-26', 'Menemu bual pengguna dan mendokumenkan keperluan modul inventori ubat.', 'Memahami aliran kerja sebenar di klinik bagi inventori ubat.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-06-26 01:30:00', '2026-06-28 18:15:00', NULL, NULL, NULL),
(51, 3, 18, '2026-06-29', '2026-07-03', 'Menguji modul inventori ubat, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk inventori ubat.', 'verified', NULL, '2026-07-03 01:30:00', '2026-07-05 18:15:00', NULL, NULL, NULL),
(52, 3, 19, '2026-07-06', '2026-07-10', 'Menemu bual pengguna dan mendokumenkan keperluan modul bayaran dan resit.', 'Memahami aliran kerja sebenar di klinik bagi bayaran dan resit.', 'verified', 'Baik. Teruskan usaha.', '2026-07-10 01:30:00', '2026-07-12 18:15:00', NULL, NULL, NULL),
(53, 3, 20, '2026-07-13', '2026-07-17', 'Menguji modul bayaran dan resit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk bayaran dan resit.', 'verified', NULL, '2026-07-17 01:30:00', '2026-07-19 18:15:00', NULL, NULL, NULL),
(54, 3, 21, '2026-07-20', '2026-07-24', 'Menemu bual pengguna dan mendokumenkan keperluan modul maklum balas pesakit.', 'Memahami aliran kerja sebenar di klinik bagi maklum balas pesakit.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-07-24 01:30:00', '2026-07-26 18:15:00', NULL, NULL, NULL),
(55, 3, 22, '2026-07-27', '2026-07-31', 'Menguji modul maklum balas pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk maklum balas pesakit.', 'verified', NULL, '2026-07-31 01:30:00', '2026-08-02 18:15:00', NULL, NULL, NULL),
(56, 3, 23, '2026-08-03', '2026-08-07', 'Menemu bual pengguna dan mendokumenkan keperluan modul papan pemuka pengurusan.', 'Memahami aliran kerja sebenar di klinik bagi papan pemuka pengurusan.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-08-07 01:30:00', '2026-08-09 18:15:00', NULL, NULL, NULL),
(57, 3, 24, '2026-08-10', '2026-08-14', 'Menguji modul papan pemuka pengurusan, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk papan pemuka pengurusan.', 'verified', NULL, '2026-08-14 01:30:00', '2026-08-16 18:15:00', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `logbook_images`
--

CREATE TABLE `logbook_images` (
  `id` bigint UNSIGNED NOT NULL,
  `logbook_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_01_000001_add_role_to_users_table', 1),
(5, '2026_12_01_000002_create_students_table', 1),
(6, '2026_12_01_000003_create_companies_table', 1),
(7, '2026_12_01_000004_create_placements_table', 1),
(8, '2026_12_01_000005_create_logbooks_table', 1),
(9, '2026_12_10_000001_create_resumes_table', 1),
(10, '2026_12_10_000002_create_resume_contacts_table', 1),
(11, '2026_12_10_000003_create_resume_educations_table', 1),
(12, '2026_12_10_000004_create_resume_experiences_table', 1),
(13, '2026_12_10_000005_create_resume_skills_table', 1),
(14, '2026_12_10_000006_create_resume_references_table', 1),
(15, '2026_12_11_000001_create_programmes_table', 2),
(16, '2026_12_11_000002_create_semesters_table', 2),
(17, '2026_12_11_000003_create_coordinator_programme_table', 2),
(18, '2026_12_11_000004_add_programme_id_to_students_table', 2),
(19, '2026_12_11_000005_add_semester_and_coordinator_to_placements_table', 2),
(20, '2026_12_12_000001_create_resume_projects_table', 2),
(21, '2026_12_12_000002_create_resume_certificates_table', 2),
(22, '2026_12_16_000001_add_profile_fields_to_users_table', 3),
(23, '2026_12_16_000002_add_verify_token_to_placements_table', 3),
(24, '2026_12_16_000003_create_announcements_table', 3),
(25, '2026_12_16_000004_create_company_messages_table', 3),
(26, '2026_12_17_000001_create_letter_settings_table', 4),
(27, '2026_12_17_000002_add_text_templates_to_letter_settings_table', 4),
(28, '2026_12_21_112832_create_logbook_images_table', 5),
(29, '2026_12_22_000001_create_notifications_table', 5),
(30, '2026_12_23_000001_add_letter_email_times_to_placements_table', 5),
(31, '2026_12_25_000001_move_logbook_images_to_private_disk', 6),
(32, '2026_12_25_000002_add_logbook_details', 7),
(33, '2026_12_29_000001_create_company_supervisors_table', 8),
(34, '2026_12_29_000002_create_interviews_table', 9),
(35, '2026_12_29_000003_add_deleted_at_to_company_supervisors_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('90f1da01-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 19, '{\"title\": \"Permohonan diluluskan\", \"message\": \"Klinik Digital Sihat Sdn Bhd - System Analyst Intern\", \"note\": \"Diluluskan. Sila hantar logbook setiap minggu.\", \"tone\": \"ok\", \"icon\": \"bi-check-circle\", \"placement_id\": 3, \"logbook_id\": null}', '2026-01-31 02:30:00', '2026-01-30 02:30:00', '2026-01-30 02:30:00'),
('90f1f5c6-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 14, '{\"title\": \"Permohonan diluluskan\", \"message\": \"Awan Digital Solutions Sdn Bhd - Web Developer Intern\", \"note\": \"Diluluskan. Skop tugas sesuai dengan program.\", \"tone\": \"ok\", \"icon\": \"bi-check-circle\", \"placement_id\": 4, \"logbook_id\": null}', '2026-09-05 02:30:00', '2026-09-04 02:30:00', '2026-09-04 02:30:00'),
('90f2058e-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 15, '{\"title\": \"Permohonan diluluskan\", \"message\": \"Arkib Warisan Selangor - Pelatih Pengurusan Rekod\", \"note\": \"Diluluskan. Pastikan akta dan polisi rekod dipatuhi.\", \"tone\": \"ok\", \"icon\": \"bi-check-circle\", \"placement_id\": 5, \"logbook_id\": null}', '2026-09-06 02:30:00', '2026-09-05 02:30:00', '2026-09-05 02:30:00'),
('90f2131c-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 16, '{\"title\": \"Permohonan diluluskan\", \"message\": \"DataMuda Analytics Sdn Bhd - Data Analyst Intern\", \"note\": \"Diluluskan. Tahniah.\", \"tone\": \"ok\", \"icon\": \"bi-check-circle\", \"placement_id\": 6, \"logbook_id\": null}', '2026-09-07 02:30:00', '2026-09-06 02:30:00', '2026-09-06 02:30:00'),
('90f2202c-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 18, '{\"title\": \"Permohonan ditolak\", \"message\": \"Arkib Warisan Selangor - Pembantu IT\", \"note\": \"Skop tugas kurang berkaitan dengan program CS240. Sila mohon tempat yang menawarkan tugas rangkaian atau sistem.\", \"tone\": \"bad\", \"icon\": \"bi-x-circle\", \"placement_id\": 8, \"logbook_id\": null}', NULL, '2026-12-11 02:30:00', '2026-12-11 02:30:00'),
('90f22f40-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 14, '{\"title\": \"Komen baharu pada logbook\", \"message\": \"Minggu 9 telah disahkan\", \"note\": \"Huraian aktiviti jelas dan lengkap.\", \"tone\": \"info\", \"icon\": \"bi-chat-left-text\", \"placement_id\": 4, \"logbook_id\": 9}', NULL, '2026-12-06 18:15:00', '2026-12-06 18:15:00'),
('90f23eda-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 15, '{\"title\": \"Komen baharu pada logbook\", \"message\": \"Minggu 9 telah disahkan\", \"note\": \"Huraian aktiviti jelas dan lengkap.\", \"tone\": \"info\", \"icon\": \"bi-chat-left-text\", \"placement_id\": 5, \"logbook_id\": 20}', NULL, '2026-12-06 18:15:00', '2026-12-06 18:15:00'),
('90f24bbc-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 16, '{\"title\": \"Komen baharu pada logbook\", \"message\": \"Minggu 9 telah disahkan\", \"note\": \"Huraian aktiviti jelas dan lengkap.\", \"tone\": \"info\", \"icon\": \"bi-chat-left-text\", \"placement_id\": 6, \"logbook_id\": 31}', NULL, '2026-12-06 18:15:00', '2026-12-06 18:15:00'),
('90f25483-ffb6-11f1-a8da-fc9d0525cf2c', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 19, '{\"title\": \"Logbook disahkan\", \"message\": \"Minggu 24 telah disahkan\", \"note\": null, \"tone\": \"ok\", \"icon\": \"bi-journal-check\", \"placement_id\": 3, \"logbook_id\": 57}', '2026-08-18 02:30:00', '2026-08-16 18:15:00', '2026-08-16 18:15:00'),
('a4f05bce-439d-490c-b917-7fc7cf9f4bff', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 14, '{\"title\":\"Logbook disahkan oleh SV syarikat\",\"message\":\"Minggu 1 - Hafiz bin Roslan\",\"note\":\"bxdfsdvsd\",\"tone\":\"ok\",\"icon\":\"bi-journal-check\",\"placement_id\":4,\"logbook_id\":1}', NULL, '2026-12-28 10:43:35', '2026-12-28 10:43:35'),
('c073556a-a485-4d61-aeea-70a03fb74354', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 14, '{\"title\":\"Ulasan baharu daripada SV syarikat\",\"message\":\"Minggu 2 - Hafiz bin Roslan\",\"note\":\"vdadvc\",\"tone\":\"info\",\"icon\":\"bi-chat-left-text\",\"placement_id\":4,\"logbook_id\":2}', NULL, '2026-12-28 10:43:42', '2026-12-28 10:43:42'),
('de74a9bc-e425-47c0-8570-f70fb3606278', 'App\\Notifications\\StudentAlert', 'App\\Models\\User', 8, '{\"title\":\"Permohonan dipadam oleh koordinator\",\"message\":\"Digital Wawasan Sdn Bhd - cxzvzsdv\",\"note\":null,\"tone\":\"bad\",\"icon\":\"bi-trash\",\"placement_id\":null,\"logbook_id\":null}', NULL, '2026-12-24 08:26:32', '2026-12-24 08:26:32');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `placements`
--

CREATE TABLE `placements` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `semester_id` bigint UNSIGNED DEFAULT NULL,
  `coordinator_id` bigint UNSIGNED DEFAULT NULL,
  `department` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `job_scope` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `supervisor_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supervisor_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supervisor_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `allowance` decimal(8,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verify_token` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `letter_downloaded_at` timestamp NULL DEFAULT NULL,
  `emailed_at` timestamp NULL DEFAULT NULL,
  `training_address` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logbook_remarks` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `placements`
--

INSERT INTO `placements` (`id`, `student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `created_at`, `updated_at`, `letter_downloaded_at`, `emailed_at`, `training_address`, `logbook_remarks`) VALUES
(3, 11, 10, 2, 12, 'Pembangunan Sistem', 'System Analyst Intern', 'Mengumpul keperluan pengguna, mendokumenkan proses klinik dan menguji sistem janji temu.', 'Roslan bin Daud', 'roslan@kliniksihat.test', '013-000 0601', '2026-03-02', '2026-08-14', 900.00, 'approved', 'EbDi2ZXEGZN5tHUvf86MKPtPaa5yWfuu', 'Diluluskan. Sila hantar logbook setiap minggu.', '2026-01-26 03:00:00', '2026-01-30 02:30:00', '2026-01-27 02:30:00', '2026-01-27 02:45:00', NULL, NULL),
(4, 6, 5, 3, 11, 'Pembangunan Web', 'Web Developer Intern', 'Membangunkan modul aplikasi web menggunakan Laravel, menulis ujian dan membantu penyelenggaraan sistem pelanggan.', 'Hafiz bin Roslan', 'hafiz@awandigital.test', '013-000 0101', '2026-10-05', '2027-02-19', 1000.00, 'approved', 'rjCNjtk8UFNZrQc4jZzMQGvZMpm6jLpG', 'Diluluskan. Skop tugas sesuai dengan program.', '2026-08-31 01:30:00', '2026-12-28 10:27:55', '2026-12-28 09:18:08', '2026-12-28 10:27:55', NULL, NULL),
(5, 7, 6, 3, 11, 'Unit Rekod', 'Pelatih Pengurusan Rekod', 'Mengelas, mengindeks dan mendigitalkan rekod serta membantu perkhidmatan rujukan arkib.', 'Noraini binti Sabri', 'noraini@arkibwarisan.test', '013-000 0202', '2026-10-05', '2027-02-19', 600.00, 'approved', '8NNHWmSLBqk4qPiJ9vFSShj3Df2xdxfm', 'Diluluskan. Pastikan akta dan polisi rekod dipatuhi.', '2026-09-01 02:10:00', '2026-12-25 06:24:45', '2026-09-02 02:30:00', '2026-12-25 06:24:45', NULL, NULL),
(6, 8, 7, 3, 12, 'Pasukan Data', 'Data Analyst Intern', 'Membersihkan data, menulis pertanyaan SQL dan membina papan pemuka Power BI untuk pelanggan.', 'Jason Lee', 'jason@datamuda.test', '013-000 0303', '2026-10-05', '2027-02-19', 1200.00, 'approved', 'e98iWsCedUWiXKYkQyyGwjCqbkgPNnEA', 'Diluluskan. Tahniah.', '2026-09-02 07:45:00', '2026-09-06 02:30:00', '2026-09-03 02:30:00', '2026-09-03 02:45:00', NULL, NULL),
(7, 9, 5, 4, 13, 'Reka Bentuk Produk', 'UI/UX Intern', 'Mereka bentuk antara muka dalam Figma, menjalankan ujian kebolehgunaan dan membantu pembangunan front-end.', 'Melissa Wong', 'melissa@awandigital.test', '013-000 0102', '2027-03-01', '2027-08-13', 1000.00, 'pending', 'eKkZyEkGijR8hByeMmfbjTxSrCS9sS4z', NULL, '2026-12-14 02:05:00', '2026-12-14 02:05:00', '2026-12-15 02:30:00', '2026-12-15 02:45:00', NULL, NULL),
(8, 10, 6, 4, 13, 'Unit Teknologi Maklumat', 'Pembantu IT', 'Membantu kerja pejabat dan sokongan komputer.', 'Shahrul Nizam bin Idris', 'latihan@arkibwarisan.test', '013-000 0201', '2027-03-01', '2027-08-13', 500.00, 'rejected', 'sJKihXCJL7bxPwjQUsx3B79A3Z4B5UJa', 'Skop tugas kurang berkaitan dengan program CS240. Sila mohon tempat yang menawarkan tugas rangkaian atau sistem.', '2026-12-07 01:20:00', '2026-12-11 02:30:00', NULL, NULL, NULL, NULL),
(9, 10, 8, 4, 13, 'Operasi Rangkaian', 'Network Support Intern', 'Memantau rangkaian pelanggan, memasang peranti dan menyelesaikan tiket sokongan teknikal.', 'Suresh a/l Raman', 'suresh@teknologibayu.test', '013-000 0404', '2027-03-01', '2027-08-13', 850.00, 'pending', '9P22LspEVqVGJG6nXMfSr8zNNUfwFeiH', NULL, '2026-12-17 08:40:00', '2026-12-17 08:40:00', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `programmes`
--

CREATE TABLE `programmes` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programmes`
--

INSERT INTO `programmes` (`id`, `code`, `name`, `created_at`, `updated_at`) VALUES
(1, 'CS110', 'Diploma in Information Management', '2026-12-10 03:36:11', '2026-12-10 03:36:11'),
(2, 'SI262', 'si262', '2026-12-10 03:36:11', '2026-12-10 03:36:11'),
(3, 'si263', 'pengurusan sistem maklumat', '2026-12-10 03:44:08', '2026-12-10 03:44:08'),
(4, 'IM110', 'Diploma in Information Management', '2026-01-05 01:00:00', '2026-01-05 01:00:00'),
(5, 'IM245', 'Bachelor of Information Science (Hons) Information Systems Management', '2026-01-05 01:00:00', '2026-01-05 01:00:00'),
(6, 'CS240', 'Bachelor of Information Technology (Hons)', '2026-01-05 01:00:00', '2026-01-05 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `headline` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `student_id`, `headline`, `about`, `photo_path`, `created_at`, `updated_at`) VALUES
(1, 1, 'Web Developer Intern', 'Pelajar Diploma Pengurusan Maklumat yang gemar membina sistem web dan sedang mencari tempat latihan industri.', NULL, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 3, 'jcaudnwa', 'fgzcvzdsvdsz', 'resume-photos/34e53cc8-f370-4c17-8870-b7a811bc47c9.jpg', '2026-12-10 03:47:02', '2026-12-10 03:47:02'),
(3, 4, 'vzfvd', 'zcvzsvsv', 'resume-photos/4ba8a9ed-2d1e-4177-9b60-788e6fc41649.jpg', '2026-12-15 06:06:43', '2026-12-24 08:17:54'),
(4, 5, 'zsdfvdsz', 'vdszvszcv', NULL, '2026-12-15 06:16:37', '2026-12-15 06:16:37'),
(5, 6, 'Junior Web Developer', 'Pelajar Diploma Pengurusan Maklumat yang berminat dalam pembangunan web menggunakan Laravel dan MySQL. Teliti, cepat belajar dan selesa bekerja dalam kumpulan.', NULL, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(6, 7, 'Pembantu Pengurusan Rekod', 'Berminat dalam pengurusan rekod, arkib dan pendigitalan dokumen. Kemas, berdisiplin dan mementingkan ketepatan maklumat.', NULL, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(7, 8, 'Data Analyst Intern', 'Pelajar ijazah pengurusan sistem maklumat yang gemar mengubah data mentah kepada laporan yang mudah difahami.', NULL, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(8, 9, 'UI/UX and Front-End Intern', 'Menggabungkan reka bentuk antara muka dengan kemahiran front-end untuk menghasilkan aplikasi yang mudah digunakan.', NULL, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(9, 10, 'Network Support Intern', 'Berminat dalam rangkaian komputer dan sokongan teknikal. Sabar membantu pengguna dan suka menyelesaikan masalah.', NULL, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(10, 11, 'System Analyst Intern', 'Telah menamatkan latihan industri dalam bidang sistem maklumat kesihatan. Berpengalaman mengumpul keperluan pengguna dan menguji sistem.', NULL, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(11, 12, 'Pembantu Perpustakaan Digital', 'Berminat dalam perkhidmatan perpustakaan dan literasi maklumat. Mesra dan suka membantu orang ramai.', NULL, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(12, 13, 'Business Systems Intern', 'Pelajar pengurusan sistem maklumat yang berminat dengan proses perniagaan dan automasi.', NULL, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_certificates`
--

CREATE TABLE `resume_certificates` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issuer` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_year` smallint UNSIGNED DEFAULT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_certificates`
--

INSERT INTO `resume_certificates` (`id`, `resume_id`, `title`, `issuer`, `issued_year`, `path`, `original_name`, `mime`, `size`, `created_at`, `updated_at`) VALUES
(1, 4, 'zscvdszv', 'zcxvszdv', 1950, 'certificates/4eff2ee1-a30e-4eb2-a15c-8ba52704afb3.enc', 'WhatsApp Image 2026-12-04 at 10.17.57 PM.jpeg', 'image/jpeg', 62485, '2026-12-15 06:17:21', '2026-12-15 06:17:21');

-- --------------------------------------------------------

--
-- Table structure for table `resume_contacts`
--

CREATE TABLE `resume_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_contacts`
--

INSERT INTO `resume_contacts` (`id`, `resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, 1, '012-3456789', 'student@li.test', 'No 1, Jalan Contoh, 43000 Kajang, Selangor', '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 2, '01115460813', 'hhafizimalek@gmail.com', 'lot 2195, Jalan Khamis', '2026-12-10 03:47:02', '2026-12-10 03:47:02'),
(3, 3, '01115460813', 'pijipolki2@gmail.com', 'lot 2195, Jalan Khamis', '2026-12-15 06:06:43', '2026-12-15 06:06:43'),
(4, 4, '01164842148', 'pijipolki3@gmail.com', 'lot 2195, Jalan Khamis', '2026-12-15 06:16:37', '2026-12-15 06:16:37'),
(5, 5, '012-000 0101', 'aina@demo.test', 'No. 5, Jalan Kenanga 3, 40000 Shah Alam, Selangor', '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(6, 6, '012-000 0102', 'haziq@demo.test', 'No. 18, Lorong Melati 2, 41000 Klang, Selangor', '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(7, 7, '012-000 0103', 'khadijah@demo.test', 'No. 9, Jalan Dahlia, 70200 Seremban, Negeri Sembilan', '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(8, 8, '012-000 0104', 'weiling@demo.test', 'B-12-3, Pangsapuri Seri Mutiara, 47100 Puchong, Selangor', '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(9, 9, '012-000 0105', 'arvind@demo.test', 'No. 44, Taman Sri Andalas, 41200 Klang, Selangor', '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(10, 10, '012-000 0106', 'huda@demo.test', 'No. 3, Kampung Baru Tebrau, 81100 Johor Bahru, Johor', '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(11, 11, '012-000 0107', 'amirul@demo.test', 'No. 21, Jalan Cempaka 7, 43000 Kajang, Selangor', '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(12, 12, '012-000 0108', 'jiahui@demo.test', 'No. 77, Jalan Bukit Indah, 81200 Johor Bahru, Johor', '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_educations`
--

CREATE TABLE `resume_educations` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `institution` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qualification` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_year` smallint UNSIGNED NOT NULL,
  `end_year` smallint UNSIGNED DEFAULT NULL,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_educations`
--

INSERT INTO `resume_educations` (`id`, `resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2023, NULL, 0, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 1, 'SMK Contoh', 'Sijil Pelajaran Malaysia', 2018, 2022, 1, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(3, 2, 'asda', 'awdwa', 1950, 1951, 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(6, 4, 'zdvdszv', 'zdcvzsdvszdv', 1950, 1950, 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(7, 3, 'bzf', 'zvzsedv', 1950, 1950, 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(8, 5, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(9, 5, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(10, 6, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(11, 6, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(12, 7, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2023, NULL, 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(13, 7, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(14, 8, 'Universiti Teknologi MARA', 'Bachelor of Information Technology (Hons)', 2023, NULL, 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(15, 8, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(16, 9, 'Universiti Teknologi MARA', 'Bachelor of Information Technology (Hons)', 2023, NULL, 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(17, 9, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(18, 10, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2022, NULL, 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(19, 10, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2021, 2022, 1, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(20, 11, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(21, 11, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(22, 12, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2023, NULL, 0, '2026-11-16 06:20:00', '2026-11-16 06:20:00'),
(23, 12, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_experiences`
--

CREATE TABLE `resume_experiences` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `position` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_year` smallint UNSIGNED NOT NULL,
  `end_year` smallint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_experiences`
--

INSERT INTO `resume_experiences` (`id`, `resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pembantu Kedai', 'Kedai Buku Maju', 2022, 2023, 'Melayan pelanggan, menyusun stok dan merekod jualan harian.', 0, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 2, 'awd', 'awd', 1950, 1950, NULL, 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(5, 4, 'vzdxvszd', 'vszdvdszv', 1950, 1950, 'zdsvdszv', 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(6, 3, 'zsdvszdv', 'zsdveszedv', 1950, 1950, 'zdvszev', 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(7, 5, 'Pembantu Jualan', 'Kedai Buku Ilmu Jaya', 2024, 2025, 'Melayan pelanggan dan mengemas kini stok harian.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(8, 6, 'Kerani Sambilan', 'Pejabat Urus Setia Mesra', 2024, 2025, 'Memfailkan dokumen dan mengemas kini daftar surat masuk.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(9, 7, 'Tutor Matematik', 'Pusat Tuisyen Cerdas', 2023, 2024, 'Mengajar matematik kepada pelajar sekolah menengah.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(10, 8, 'Pereka Grafik Bebas', 'Bekerja sendiri', 2023, 2024, 'Mereka poster dan kandungan media sosial untuk perniagaan kecil.', 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(11, 9, 'Juruteknik Sambilan', 'Kedai Komputer Maju', 2023, 2024, 'Membaiki komputer riba dan memasang perisian pelanggan.', 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(12, 10, 'Pembantu Penyelidik', 'Projek Pelajar Fakulti', 2022, 2023, 'Mengumpul dan menyusun data soal selidik.', 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(13, 11, 'Pembantu Kafe', 'Kafe Santai', 2024, 2025, 'Mengambil pesanan dan mengurus kaunter bayaran.', 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(14, 12, 'Pembantu Pentadbiran', 'Pejabat Akaun Seri', 2023, 2024, 'Menyediakan invois dan menyusun fail pelanggan.', 0, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_languages`
--

CREATE TABLE `resume_languages` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_languages`
--

INSERT INTO `resume_languages` (`id`, `resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bahasa Melayu', 'Native', 0, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 1, 'English', 'Intermediate', 1, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(3, 2, 'awdsa', 'awdsad', 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(6, 4, 'zcxvszdv', 'zcxvszdvsz', 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(7, 3, 'zcxvzsdv', 'zsdvcx', 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(8, 5, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(9, 5, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(10, 6, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(11, 6, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(12, 7, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(13, 7, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(14, 8, 'Bahasa Melayu', 'Fasih', 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(15, 8, 'Bahasa Inggeris', 'Baik', 1, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(16, 8, 'Bahasa Mandarin', 'Fasih', 2, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(17, 9, 'Bahasa Melayu', 'Fasih', 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(18, 9, 'Bahasa Inggeris', 'Baik', 1, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(19, 9, 'Bahasa Tamil', 'Fasih', 2, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(20, 10, 'Bahasa Melayu', 'Fasih', 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(21, 10, 'Bahasa Inggeris', 'Baik', 1, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(22, 11, 'Bahasa Melayu', 'Fasih', 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(23, 11, 'Bahasa Inggeris', 'Baik', 1, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(24, 12, 'Bahasa Melayu', 'Fasih', 0, '2026-11-16 06:20:00', '2026-11-16 06:20:00'),
(25, 12, 'Bahasa Inggeris', 'Baik', 1, '2026-11-16 06:20:00', '2026-11-16 06:20:00'),
(26, 12, 'Bahasa Mandarin', 'Fasih', 2, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_projects`
--

CREATE TABLE `resume_projects` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` smallint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_projects`
--

INSERT INTO `resume_projects` (`id`, `resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 2, 'awdsad', 1950, NULL, 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(4, 4, 'zxcvszdv', 1950, 'zdsvcxzvzds', 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(5, 3, 'zsedvszdv', 1950, 'zsdvszdvsz', 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(6, 5, 'Sistem Inventori Makmal', 2026, 'Aplikasi web untuk merekod pinjaman dan pemulangan peralatan makmal.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(7, 5, 'Portal Kelab Pelajar', 2025, 'Laman web kelab dengan pengurusan acara dan pendaftaran ahli.', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(8, 6, 'Pendigitalan Rekod Kelab', 2026, 'Mengimbas dan mengindeks 400 dokumen kelab ke dalam folder berstruktur.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(9, 6, 'Jadual Pelupusan Rekod', 2025, 'Cadangan jadual simpanan rekod untuk pejabat kecil.', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(10, 7, 'Papan Pemuka Jualan Kafe', 2026, 'Papan pemuka yang memaparkan jualan harian dan produk paling laris.', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(11, 7, 'Analisis Penggunaan Perpustakaan', 2025, 'Kajian corak pinjaman buku mengikut fakulti dan bulan.', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(12, 8, 'Aplikasi Tempahan Gelanggang', 2026, 'Prototaip Figma yang diuji bersama 12 pengguna.', 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(13, 8, 'Laman Portfolio Responsif', 2025, 'Laman peribadi yang dibina dengan Bootstrap 5.', 1, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(14, 9, 'Rangkaian Makmal Mini', 2026, 'Konfigurasi VLAN dan DHCP untuk makmal 20 komputer.', 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(15, 9, 'Skrip Sandaran Automatik', 2025, 'Skrip yang menyandarkan fail penting setiap malam.', 1, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(16, 10, 'Sistem Janji Temu Klinik', 2025, 'Spesifikasi keperluan dan pelan ujian untuk sistem janji temu.', 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(17, 10, 'Katalog Digital Perpustakaan', 2024, 'Reka bentuk pangkalan data dan antara muka carian.', 1, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(18, 11, 'Sudut Bacaan Digital', 2026, 'Koleksi e-buku percuma yang disusun mengikut tema.', 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(19, 11, 'Panduan Rujukan APA', 2025, 'Buku kecil panduan rujukan untuk pelajar baharu.', 1, '2026-11-07 06:20:00', '2026-11-07 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_references`
--

CREATE TABLE `resume_references` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_references`
--

INSERT INTO `resume_references` (`id`, `resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Puan Aminah', 'HR Manager', 'Tech Nusantara Sdn Bhd', '03-21234567', 'hr@technusantara.test', 0, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 2, 'awda', 'awdas', 'awd', '01164842148', 'hhafizimalek@gmail.com', 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(5, 4, 'zcxvdszv', 'zxcvszdv', 'zxcvszdv', '01164842148', 'hhafizimalek@gmail.com', 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(6, 3, 'zxcvdsz', 'zcxvszdv', 'zxcvdsz', 'zxcvszdv', 'hhafizimalek@gmail.com', 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(7, 5, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(8, 5, 'Hamidah binti Latif', 'Penyelia', 'Kedai Buku Ilmu Jaya', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(9, 6, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(10, 6, 'Hamidah binti Latif', 'Penyelia', 'Pejabat Urus Setia Mesra', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(11, 7, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(12, 7, 'Hamidah binti Latif', 'Penyelia', 'Pusat Tuisyen Cerdas', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(13, 8, 'Priya a/p Nair', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0013', 'priya@demo.test', 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(14, 8, 'Hamidah binti Latif', 'Penyelia', 'Bekerja sendiri', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(15, 9, 'Priya a/p Nair', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0013', 'priya@demo.test', 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(16, 9, 'Hamidah binti Latif', 'Penyelia', 'Kedai Komputer Maju', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(17, 10, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(18, 10, 'Hamidah binti Latif', 'Penyelia', 'Projek Pelajar Fakulti', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(19, 11, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(20, 11, 'Hamidah binti Latif', 'Penyelia', 'Kafe Santai', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(21, 12, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-11-16 06:20:00', '2026-11-16 06:20:00'),
(22, 12, 'Hamidah binti Latif', 'Penyelia', 'Pejabat Akaun Seri', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `resume_skills`
--

CREATE TABLE `resume_skills` (
  `id` bigint UNSIGNED NOT NULL,
  `resume_id` bigint UNSIGNED NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resume_skills`
--

INSERT INTO `resume_skills` (`id`, `resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'HTML & CSS', 0, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(2, 1, 'PHP / Laravel', 1, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(3, 1, 'MySQL', 2, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(4, 1, 'Komunikasi', 3, '2026-12-10 03:01:28', '2026-12-10 03:01:28'),
(5, 2, 'adsadaw', 0, '2026-12-10 04:05:30', '2026-12-10 04:05:30'),
(8, 4, 'xzcvzsdvzdsv', 0, '2026-12-15 06:17:36', '2026-12-15 06:17:36'),
(9, 3, 'sdvzsdvsz', 0, '2026-12-24 08:17:54', '2026-12-24 08:17:54'),
(10, 5, 'PHP dan Laravel', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(11, 5, 'MySQL', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(12, 5, 'HTML, CSS dan Bootstrap', 2, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(13, 5, 'Git', 3, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(14, 6, 'Pengurusan rekod', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(15, 6, 'Pengelasan dan metadata', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(16, 6, 'Microsoft Excel', 2, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(17, 6, 'Pendigitalan dokumen', 3, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(18, 7, 'SQL', 0, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(19, 7, 'Microsoft Excel', 1, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(20, 7, 'Power BI', 2, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(21, 7, 'Python asas', 3, '2026-08-24 02:15:00', '2026-08-24 02:15:00'),
(22, 8, 'Figma', 0, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(23, 8, 'HTML dan CSS', 1, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(24, 8, 'JavaScript', 2, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(25, 8, 'Ujian kebolehgunaan', 3, '2026-11-18 06:20:00', '2026-11-18 06:20:00'),
(26, 9, 'Rangkaian asas', 0, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(27, 9, 'Penyelesaian masalah perkakasan', 1, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(28, 9, 'Linux asas', 2, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(29, 9, 'Sokongan pengguna', 3, '2026-11-20 06:20:00', '2026-11-20 06:20:00'),
(30, 10, 'Analisis keperluan', 0, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(31, 10, 'Dokumentasi sistem', 1, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(32, 10, 'SQL', 2, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(33, 10, 'Ujian perisian', 3, '2026-01-20 02:15:00', '2026-01-20 02:15:00'),
(34, 11, 'Pengkatalogan', 0, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(35, 11, 'Khidmat pelanggan', 1, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(36, 11, 'Canva', 2, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(37, 11, 'Microsoft Office', 3, '2026-11-07 06:20:00', '2026-11-07 06:20:00'),
(38, 12, 'Pemodelan proses', 0, '2026-11-16 06:20:00', '2026-11-16 06:20:00'),
(39, 12, 'Microsoft Excel', 1, '2026-11-16 06:20:00', '2026-11-16 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `name`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'mac-ogos 2027', '2027-03-01', '2027-08-31', 1, '2026-12-10 03:43:24', '2026-12-10 03:43:24'),
(2, 'Mac - Ogos 2026', '2026-03-02', '2026-08-14', 0, '2026-01-05 01:00:00', '2026-01-05 01:00:00'),
(3, 'Oktober 2026 - Februari 2027', '2026-10-05', '2027-02-19', 1, '2026-01-05 01:00:00', '2026-01-05 01:00:00'),
(4, 'Mac - Ogos 2027', '2027-03-01', '2027-08-13', 1, '2026-01-05 01:00:00', '2026-01-05 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('A4N0uJQHWLMcDL5taDJguJdeYBpE839RgTOJLHkj', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJuVmtqTzBRdDZ6M0I3SGl5NGdxaGdTSmxYSjRIR0NKR2dSdUlyeGFFIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXBhbmllc1wvNSIsInJvdXRlIjoiY29tcGFuaWVzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzciLCJzdl9hY2Nlc3MiOlsxLDFdfQ==', 1798483364),
('Fl2fmy340p5K4ByVPcg28qOWvkCYK6IvJJLeFZHO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJzWm0wdmpjeGF5NExpS3VEbmJ0U2hTeVV1TkJEd1laT2FUNkltdlhxIiwic3ZfYWNjZXNzIjpbMSwxXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zdiIsInJvdXRlIjoic3YuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798478967),
('GOnIlHxSaSmTZTlkV9a5UY5zvz0eflALxtOZyT9L', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI0dWxEUTBHNTVvQ2lLNW5iWDhzdGR4SURUVkxGbHpsZjhPVTB5WlR0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N1cGVydmlzb3ItYWNjZXNzIiwicm91dGUiOiJzdXBlcnZpc29yLWFjY2Vzcy5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjQ3ZjMyYmE4N2FjOWNmOWYwMTUxZDE5MDY1NmVkMTQ2OTkzMmZhZTNmMzQ2YWUzODkyNTIzZjgwYmZkM2VjNyIsInN2X2FjY2VzcyI6WzEsMV19', 1798483323),
('HuhJ7Nf6u8c2cA5gMVnKqp6cOxvOVRzvtsgLuPsk', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaeUZmdEpmMU5nYzJFTE5Lb1lReWtoVUxsc1NhMDVwcTVkY3NCaHhPIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2ludGVydmlld3NcLzEiLCJyb3V0ZSI6ImludGVydmlld3Muc2hvdyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjQ3ZjMyYmE4N2FjOWNmOWYwMTUxZDE5MDY1NmVkMTQ2OTkzMmZhZTNmMzQ2YWUzODkyNTIzZjgwYmZkM2VjNyIsInN2X2FjY2VzcyI6WzMsMV19', 1798482705),
('JraD4iasPRoLNrICEqp76NOAcN9drYKNtUwdlgLP', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMa3Z5TFlFQWlGcHVUT1RZRURrTDBNQ25yZ1Q3RjZxY1NybDZGUG04IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2ludGVydmlld3NcLzEiLCJyb3V0ZSI6ImludGVydmlld3Muc2hvdyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjQ3ZjMyYmE4N2FjOWNmOWYwMTUxZDE5MDY1NmVkMTQ2OTkzMmZhZTNmMzQ2YWUzODkyNTIzZjgwYmZkM2VjNyIsInN2X2FjY2VzcyI6WzEsMV19', 1798479769),
('kCvHNt3Dbmqnprd7FkyPcQBWBLvnvnlBKSYVO4dc', 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKTWNrNUNtRmFoV0ozVVFPdU1xdHZmbWZITFFFWDVPWElXYzFpNGxzIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2ludGVydmlld3NcL2NyZWF0ZT9wbGFjZW1lbnQ9NSIsInJvdXRlIjoiaW50ZXJ2aWV3cy5jcmVhdGUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEwLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzcifQ==', 1798482266),
('mstI2QcQm7t7Vq1OOQ7zmdmpnQzdb6tpNXk1q05v', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJQcVJrSEFUQ1BUekw5UFZmTUxzQUpqMHhaSG9CWHl2WU9NblZnaUdKIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXBhbmllc1wvNyIsInJvdXRlIjoiY29tcGFuaWVzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEyLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzcifQ==', 1798480932),
('RSgX6npE3byCNT9LM7x7dbHlbwqRBKVKeJ4MW2Yk', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJHTkZLSFluQU5UMnM5UXQ5cXcxdkkxSlhOdWcxdnN2U2dOckFwZjlTIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXBhbmllc1wvNSIsInJvdXRlIjoiY29tcGFuaWVzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzciLCJzdl9hY2Nlc3MiOlsxLDFdfQ==', 1798479626),
('RYqJUOLrIKb6aR3Jz0lFyUPzUAFgrXzn0uMpToJa', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDTjg3aWR6S0ZOV3lDRjRpV2FXdkMzM0hrQkFGTk91RElMVTBUMXJRIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXBhbmllc1wvNSIsInJvdXRlIjoiY29tcGFuaWVzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzcifQ==', 1798478585),
('TbK9BdOFSMtWiusNqYGvaTgtlIekd39ieGfbuToL', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWVUhzNUFkRDlZTHlnaml4ajUxTXc3NHNGemFBeXR4d21aamNIMGk5IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N2XC9wZWxhamFyXC80Iiwicm91dGUiOiJzdi5zaG93In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxMSwicGFzc3dvcmRfaGFzaF93ZWIiOiJmNDdmMzJiYTg3YWM5Y2Y5ZjAxNTFkMTkwNjU2ZWQxNDY5OTMyZmFlM2YzNDZhZTM4OTI1MjNmODBiZmQzZWM3Iiwic3ZfYWNjZXNzIjpbMSwxXX0=', 1798483431),
('tJZM1rE7sdHe40fboL9mPuU1JRKV8MkcCyMdlHWj', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJqcEI2OHZrSVU0MkcyVTJ2amhtOVo2c05wV09PcTc5TENTS0hBVEVtIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXBhbmllc1wvNSIsInJvdXRlIjoiY29tcGFuaWVzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY0N2YzMmJhODdhYzljZjlmMDE1MWQxOTA2NTZlZDE0Njk5MzJmYWUzZjM0NmFlMzg5MjUyM2Y4MGJmZDNlYzcifQ==', 1798482566),
('uchrfzVFkoMHdYIeTfAxeVw0VgnMCrO2NuPD3l22', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJVazgwQmZ6T0ZrSmViR1pxeU5qd0FoaU9GWUg0UE1ZTm9MdFJXY0d0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N2Iiwicm91dGUiOiJzdi5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjQ3ZjMyYmE4N2FjOWNmOWYwMTUxZDE5MDY1NmVkMTQ2OTkzMmZhZTNmMzQ2YWUzODkyNTIzZjgwYmZkM2VjNyIsInN2X2FjY2VzcyI6WzEsMV19', 1798479948),
('YZrH2j5Lkjdv1B14Xb4vULaZNWpsEV2brE0cjIC3', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJEbDY3QU5jQ05wenJ0blhJaVUzcU1zN3QweTJRVzFmVVdNWks4QjVRIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N2Iiwicm91dGUiOiJzdi5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjQ3ZjMyYmE4N2FjOWNmOWYwMTUxZDE5MDY1NmVkMTQ2OTkzMmZhZTNmMzQ2YWUzODkyNTIzZjgwYmZkM2VjNyIsInN2X2FjY2VzcyI6WzEsMV19', 1798479787);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `student_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ic_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `programme_id` bigint UNSIGNED DEFAULT NULL,
  `programme` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` tinyint UNSIGNED NOT NULL,
  `cgpa` decimal(3,2) DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `birth_place` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`, `birth_date`, `birth_place`) VALUES
(1, 3, '2023123456', '030101-10-1234', 1, 'CS110 - Diploma in Information Management', 4, 3.45, '012-3456789', 'No 1, Jalan Contoh, 43000 Kajang, Selangor', '2026-12-10 03:01:28', '2026-12-10 03:01:28', NULL, NULL),
(2, 5, '2026132231', '050504100749', 2, 'si262', 4, 3.75, '01164842148', 'jalan jumaat', '2026-12-10 03:17:10', '2026-12-10 03:17:10', NULL, NULL),
(3, 6, '2026132222', '050504100749', 2, 'SI262 - si262', 4, 3.75, '01115460813', 'lot 2195, Jalan Khamis', '2026-12-10 03:45:50', '2026-12-10 03:45:50', NULL, NULL),
(4, 7, '2026133333', '050504100749', 2, 'SI262 - si262', 4, 3.75, '01115460813', 'lot 2195, Jalan Khamis', '2026-12-15 06:05:57', '2026-12-15 06:05:57', NULL, NULL),
(5, 8, '2028132231', '050504100749', 3, 'si263 - pengurusan sistem maklumat', 4, 3.75, '01164842148', 'lot 2195, Jalan Khamis', '2026-12-15 06:15:32', '2026-12-15 06:15:32', NULL, NULL),
(6, 14, '2024100101', '050312-00-0101', 4, 'IM110 - Diploma in Information Management', 5, 3.72, '012-000 0101', 'No. 5, Jalan Kenanga 3, 40000 Shah Alam, Selangor', '2026-08-24 02:15:00', '2026-08-24 02:15:00', NULL, NULL),
(7, 15, '2024100102', '050721-00-0102', 4, 'IM110 - Diploma in Information Management', 5, 3.41, '012-000 0102', 'No. 18, Lorong Melati 2, 41000 Klang, Selangor', '2026-08-24 02:15:00', '2026-08-24 02:15:00', NULL, NULL),
(8, 16, '2023200103', '031105-00-0103', 5, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 6, 3.85, '012-000 0103', 'No. 9, Jalan Dahlia, 70200 Seremban, Negeri Sembilan', '2026-08-24 02:15:00', '2026-08-24 02:15:00', NULL, NULL),
(9, 17, '2023300104', '030218-00-0104', 6, 'CS240 - Bachelor of Information Technology (Hons)', 6, 3.58, '012-000 0104', 'B-12-3, Pangsapuri Seri Mutiara, 47100 Puchong, Selangor', '2026-11-18 06:20:00', '2026-11-18 06:20:00', NULL, NULL),
(10, 18, '2023300105', '030909-00-0105', 6, 'CS240 - Bachelor of Information Technology (Hons)', 6, 3.12, '012-000 0105', 'No. 44, Taman Sri Andalas, 41200 Klang, Selangor', '2026-11-20 06:20:00', '2026-11-20 06:20:00', NULL, NULL),
(11, 19, '2022200106', '020614-00-0106', 5, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 7, 3.67, '012-000 0106', 'No. 3, Kampung Baru Tebrau, 81100 Johor Bahru, Johor', '2026-01-20 02:15:00', '2026-01-20 02:15:00', NULL, NULL),
(12, 20, '2024100107', '050127-00-0107', 4, 'IM110 - Diploma in Information Management', 5, 3.05, '012-000 0107', 'No. 21, Jalan Cempaka 7, 43000 Kajang, Selangor', '2026-11-07 06:20:00', '2026-11-07 06:20:00', NULL, NULL),
(13, 21, '2023200108', '031222-00-0108', 5, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 5, 3.49, '012-000 0108', 'No. 77, Jalan Bukit Indah, 81200 Johor Bahru, Johor', '2026-11-16 06:20:00', '2026-11-16 06:20:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `announcements_seen_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `bio`, `avatar_path`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `announcements_seen_at`) VALUES
(1, 'LI Coordinator', 'admin@li.test', NULL, NULL, NULL, 'admin', NULL, '$2y$12$FJJPUQj/qlQjPp5FbvA/mOXLotzcOUu.ifsxcGPlBfxRn7eYcN56y', 'bZe5cphWQg9c02GBlLQFrjkbahVitETUIgjfUdcbSOKGnTYStQtGTGrSKFch', '2026-12-10 03:01:27', '2026-12-10 03:41:26', NULL),
(2, 'Koordinator Program', 'coordinator@li.test', NULL, NULL, NULL, 'coordinator', NULL, '$2y$12$a17/8zYWzc860dfoQZWfWeCOTDhTHcFXBiLE5Z0pwZnTOlOLtakeW', NULL, '2026-12-10 03:01:27', '2026-12-10 03:01:27', NULL),
(3, 'Ahmad Faiz bin Ali', 'student@li.test', NULL, NULL, NULL, 'student', NULL, '$2y$12$6PeE2it2P2CfjNE.Kd1sZuhNOhSnX0evuODb.ELMwZiRqrZpFFrJK', NULL, '2026-12-10 03:01:28', '2026-12-10 03:14:26', NULL),
(5, 'pijipolki', '2026132231@student.uitm.edu.my', NULL, NULL, NULL, 'student', NULL, '$2y$12$hnmKT1BzLF6qP/bvaRyf9.T/GgCgvx.h3A2sWAL7IKZtxcM/sEFiO', NULL, '2026-12-10 03:17:10', '2026-12-10 03:17:10', NULL),
(6, 'Muhammad Hafizi', 'hhafizimalek@gmail.com', NULL, NULL, NULL, 'student', NULL, '$2y$12$5ODgU9y7SZvgp27uI.SaY.HUf16toYI2R2KOHbed9WeMhHcBAvekS', NULL, '2026-12-10 03:45:50', '2026-12-10 03:45:50', NULL),
(7, 'hafizi muhammad', 'pijipolki2@gmail.com', '01115460813', NULL, 'avatars/7-5d401e6641e0.jpg', 'student', NULL, '$2y$12$67vY8LJ13ebQM.PZz5h0Vu3Y0RKG7zE29Na8bWerka7lEXdG2hDE2', NULL, '2026-12-15 06:05:57', '2026-12-28 09:16:19', '2026-12-28 09:16:19'),
(8, 'Muhammad Rais', 'pijipolki3@gmail.com', NULL, NULL, NULL, 'student', NULL, '$2y$12$py/R67UB4CRt6c5yEzUL3OatR0v.4ikgfTrO7pROFBbv.IxUWQ5/O', NULL, '2026-12-15 06:15:32', '2026-12-15 06:15:32', NULL),
(10, 'Zulkarnain bin Mahmud', 'admin@demo.test', '03-5500 0001', 'Pentadbir Sistem Latihan Industri.', NULL, 'admin', '2026-01-05 01:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-01-05 01:00:00', '2026-01-05 01:00:00', NULL),
(11, 'Rosnah binti Yusof', 'rosnah@demo.test', '03-5500 0011', 'Koordinator latihan industri program IM110.', NULL, 'coordinator', '2026-01-06 01:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-01-06 01:00:00', '2026-01-06 01:00:00', NULL),
(12, 'Faizal bin Hashim', 'faizal@demo.test', '03-5500 0012', 'Koordinator latihan industri program IM245.', NULL, 'coordinator', '2026-01-06 01:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-01-06 01:00:00', '2026-01-06 01:00:00', NULL),
(13, 'Priya a/p Nair', 'priya@demo.test', '03-5500 0013', 'Koordinator latihan industri program CS240.', NULL, 'coordinator', '2026-01-06 01:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-01-06 01:00:00', '2026-01-06 01:00:00', NULL),
(14, 'Nur Aina Sofea binti Rahman', 'aina@demo.test', '012-000 0101', 'Pelajar Diploma Pengurusan Maklumat yang berminat dalam pembangunan web menggunakan Laravel dan MySQL.', NULL, 'student', '2026-08-24 02:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-08-24 02:15:00', '2026-12-24 18:39:36', '2026-12-24 18:39:36'),
(15, 'Muhammad Haziq bin Azman', 'haziq@demo.test', '012-000 0102', 'Berminat dalam pengurusan rekod, arkib dan pendigitalan dokumen.', 'avatars/15-d918b173b433.jpg', 'student', '2026-08-24 02:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-08-24 02:15:00', '2026-12-25 06:27:15', '2026-12-25 06:27:15'),
(16, 'Siti Khadijah binti Omar', 'khadijah@demo.test', '012-000 0103', 'Pelajar ijazah pengurusan sistem maklumat yang gemar mengubah data mentah kepada laporan yang mudah difahami.', NULL, 'student', '2026-08-24 02:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-08-24 02:15:00', '2026-08-24 02:15:00', NULL),
(17, 'Tan Wei Ling', 'weiling@demo.test', '012-000 0104', 'Menggabungkan reka bentuk antara muka dengan kemahiran front-end untuk menghasilkan aplikasi yang mudah digunakan.', NULL, 'student', '2026-11-18 06:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-11-18 06:20:00', '2026-11-18 06:20:00', NULL),
(18, 'Arvind a/l Kumar', 'arvind@demo.test', '012-000 0105', 'Berminat dalam rangkaian komputer dan sokongan teknikal.', NULL, 'student', '2026-11-20 06:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-11-20 06:20:00', '2026-11-20 06:20:00', NULL),
(19, 'Nurul Huda binti Ismail', 'huda@demo.test', '012-000 0106', 'Telah menamatkan latihan industri dalam bidang sistem maklumat kesihatan.', NULL, 'student', '2026-01-20 02:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-01-20 02:15:00', '2026-01-20 02:15:00', NULL),
(20, 'Amirul Hakim bin Zulkifli', 'amirul@demo.test', '012-000 0107', 'Berminat dalam perkhidmatan perpustakaan dan literasi maklumat.', NULL, 'student', '2026-11-07 06:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-11-07 06:20:00', '2026-11-07 06:20:00', NULL),
(21, 'Chong Jia Hui', 'jiahui@demo.test', '012-000 0108', 'Pelajar pengurusan sistem maklumat yang berminat dengan proses perniagaan dan automasi.', NULL, 'student', '2026-11-16 06:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', NULL, '2026-11-16 06:20:00', '2026-11-16 06:20:00', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_user_id_foreign` (`user_id`),
  ADD KEY `announcements_company_id_foreign` (`company_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_messages`
--
ALTER TABLE `company_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_messages_company_id_foreign` (`company_id`),
  ADD KEY `company_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `company_supervisors`
--
ALTER TABLE `company_supervisors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_supervisors_company_id_email_unique` (`company_id`,`email`);

--
-- Indexes for table `coordinator_programme`
--
ALTER TABLE `coordinator_programme`
  ADD PRIMARY KEY (`user_id`,`programme_id`),
  ADD KEY `coordinator_programme_programme_id_foreign` (`programme_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interviews_placement_id_foreign` (`placement_id`),
  ADD KEY `interviews_company_supervisor_id_foreign` (`company_supervisor_id`),
  ADD KEY `interviews_user_id_foreign` (`user_id`),
  ADD KEY `interviews_status_scheduled_at_index` (`status`,`scheduled_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `letter_settings`
--
ALTER TABLE `letter_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logbooks`
--
ALTER TABLE `logbooks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `logbooks_placement_id_week_no_unique` (`placement_id`,`week_no`);

--
-- Indexes for table `logbook_images`
--
ALTER TABLE `logbook_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `logbook_images_logbook_id_foreign` (`logbook_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `placements`
--
ALTER TABLE `placements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `placements_verify_token_unique` (`verify_token`),
  ADD KEY `placements_student_id_foreign` (`student_id`),
  ADD KEY `placements_company_id_foreign` (`company_id`),
  ADD KEY `placements_semester_id_foreign` (`semester_id`),
  ADD KEY `placements_coordinator_id_foreign` (`coordinator_id`);

--
-- Indexes for table `programmes`
--
ALTER TABLE `programmes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programmes_code_unique` (`code`);

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resumes_student_id_unique` (`student_id`);

--
-- Indexes for table `resume_certificates`
--
ALTER TABLE `resume_certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_certificates_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_contacts`
--
ALTER TABLE `resume_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resume_contacts_resume_id_unique` (`resume_id`);

--
-- Indexes for table `resume_educations`
--
ALTER TABLE `resume_educations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_educations_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_experiences`
--
ALTER TABLE `resume_experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_experiences_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_languages`
--
ALTER TABLE `resume_languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_languages_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_projects`
--
ALTER TABLE `resume_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_projects_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_references`
--
ALTER TABLE `resume_references`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_references_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `resume_skills`
--
ALTER TABLE `resume_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resume_skills_resume_id_foreign` (`resume_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `semesters_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_student_no_unique` (`student_no`),
  ADD KEY `students_user_id_foreign` (`user_id`),
  ADD KEY `students_programme_id_foreign` (`programme_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `company_messages`
--
ALTER TABLE `company_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company_supervisors`
--
ALTER TABLE `company_supervisors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `letter_settings`
--
ALTER TABLE `letter_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `logbooks`
--
ALTER TABLE `logbooks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `logbook_images`
--
ALTER TABLE `logbook_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `placements`
--
ALTER TABLE `placements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `programmes`
--
ALTER TABLE `programmes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `resume_certificates`
--
ALTER TABLE `resume_certificates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `resume_contacts`
--
ALTER TABLE `resume_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `resume_educations`
--
ALTER TABLE `resume_educations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `resume_experiences`
--
ALTER TABLE `resume_experiences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `resume_languages`
--
ALTER TABLE `resume_languages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `resume_projects`
--
ALTER TABLE `resume_projects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `resume_references`
--
ALTER TABLE `resume_references`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `resume_skills`
--
ALTER TABLE `resume_skills`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `announcements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_messages`
--
ALTER TABLE `company_messages`
  ADD CONSTRAINT `company_messages_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `company_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_supervisors`
--
ALTER TABLE `company_supervisors`
  ADD CONSTRAINT `company_supervisors_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coordinator_programme`
--
ALTER TABLE `coordinator_programme`
  ADD CONSTRAINT `coordinator_programme_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coordinator_programme_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interviews`
--
ALTER TABLE `interviews`
  ADD CONSTRAINT `interviews_company_supervisor_id_foreign` FOREIGN KEY (`company_supervisor_id`) REFERENCES `company_supervisors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interviews_placement_id_foreign` FOREIGN KEY (`placement_id`) REFERENCES `placements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `logbooks`
--
ALTER TABLE `logbooks`
  ADD CONSTRAINT `logbooks_placement_id_foreign` FOREIGN KEY (`placement_id`) REFERENCES `placements` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logbook_images`
--
ALTER TABLE `logbook_images`
  ADD CONSTRAINT `logbook_images_logbook_id_foreign` FOREIGN KEY (`logbook_id`) REFERENCES `logbooks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `placements`
--
ALTER TABLE `placements`
  ADD CONSTRAINT `placements_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `placements_coordinator_id_foreign` FOREIGN KEY (`coordinator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `placements_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `placements_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resumes`
--
ALTER TABLE `resumes`
  ADD CONSTRAINT `resumes_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_certificates`
--
ALTER TABLE `resume_certificates`
  ADD CONSTRAINT `resume_certificates_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_contacts`
--
ALTER TABLE `resume_contacts`
  ADD CONSTRAINT `resume_contacts_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_educations`
--
ALTER TABLE `resume_educations`
  ADD CONSTRAINT `resume_educations_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_experiences`
--
ALTER TABLE `resume_experiences`
  ADD CONSTRAINT `resume_experiences_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_languages`
--
ALTER TABLE `resume_languages`
  ADD CONSTRAINT `resume_languages_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_projects`
--
ALTER TABLE `resume_projects`
  ADD CONSTRAINT `resume_projects_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_references`
--
ALTER TABLE `resume_references`
  ADD CONSTRAINT `resume_references_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resume_skills`
--
ALTER TABLE `resume_skills`
  ADD CONSTRAINT `resume_skills_resume_id_foreign` FOREIGN KEY (`resume_id`) REFERENCES `resumes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
