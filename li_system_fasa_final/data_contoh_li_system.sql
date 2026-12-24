-- ============================================================
-- DATA CONTOH LENGKAP - SISTEM LI (database: li_system)
-- Jalankan SEMUA sekali gus. Selamat dijalankan semula: hanya akaun @demo.test
-- (dan data milik akaun itu) dipadam dan dicipta semula. Data asal anda tidak disentuh.
-- Kata laluan semua akaun demo: demo12345
-- Semua nama orang, syarikat, IC dan telefon adalah rekaan.
-- ============================================================
SET NAMES utf8mb4;
START TRANSACTION;

-- ------------------------------------------------------------
-- 0. Buang data demo lama (jika fail ini pernah dijalankan)
-- ------------------------------------------------------------
DELETE FROM `notifications` WHERE `notifiable_type` = 'App\\Models\\User' AND `notifiable_id` IN (SELECT `id` FROM `users` WHERE `email` LIKE '%@demo.test');
DELETE FROM `users` WHERE `email` LIKE '%@demo.test';

-- ------------------------------------------------------------
-- 1. ADMIN > Program
-- ------------------------------------------------------------
INSERT IGNORE INTO `programmes` (`code`, `name`, `created_at`, `updated_at`) VALUES ('IM110', 'Diploma in Information Management', '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @p1 = (SELECT `id` FROM `programmes` WHERE `code` = 'IM110');
INSERT IGNORE INTO `programmes` (`code`, `name`, `created_at`, `updated_at`) VALUES ('IM245', 'Bachelor of Information Science (Hons) Information Systems Management', '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @p2 = (SELECT `id` FROM `programmes` WHERE `code` = 'IM245');
INSERT IGNORE INTO `programmes` (`code`, `name`, `created_at`, `updated_at`) VALUES ('CS240', 'Bachelor of Information Technology (Hons)', '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @p3 = (SELECT `id` FROM `programmes` WHERE `code` = 'CS240');

-- ------------------------------------------------------------
-- 2. ADMIN > Semester LI
-- ------------------------------------------------------------
INSERT IGNORE INTO `semesters` (`name`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES ('Mac - Ogos 2026', '2026-03-02', '2026-08-14', 0, '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @s1 = (SELECT `id` FROM `semesters` WHERE `name` = 'Mac - Ogos 2026');
INSERT IGNORE INTO `semesters` (`name`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES ('Oktober 2026 - Februari 2027', '2026-10-05', '2027-02-19', 1, '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @s2 = (SELECT `id` FROM `semesters` WHERE `name` = 'Oktober 2026 - Februari 2027');
INSERT IGNORE INTO `semesters` (`name`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES ('Mac - Ogos 2027', '2027-03-01', '2027-08-13', 1, '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @s3 = (SELECT `id` FROM `semesters` WHERE `name` = 'Mac - Ogos 2027');

-- ------------------------------------------------------------
-- 3. Akaun admin dan ADMIN > Koordinator
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Zulkarnain bin Mahmud', 'admin@demo.test', '03-5500 0001', 'Pentadbir Sistem Latihan Industri.', 'admin', '2026-01-05 09:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-01-05 09:00:00', '2026-01-05 09:00:00');
SET @admin = LAST_INSERT_ID();
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Rosnah binti Yusof', 'rosnah@demo.test', '03-5500 0011', 'Koordinator latihan industri program IM110.', 'coordinator', '2026-01-06 09:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-01-06 09:00:00', '2026-01-06 09:00:00');
SET @k1 = LAST_INSERT_ID();
INSERT INTO `coordinator_programme` (`user_id`, `programme_id`) VALUES
  (@k1, @p1);
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Faizal bin Hashim', 'faizal@demo.test', '03-5500 0012', 'Koordinator latihan industri program IM245.', 'coordinator', '2026-01-06 09:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-01-06 09:00:00', '2026-01-06 09:00:00');
SET @k2 = LAST_INSERT_ID();
INSERT INTO `coordinator_programme` (`user_id`, `programme_id`) VALUES
  (@k2, @p2);
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Priya a/p Nair', 'priya@demo.test', '03-5500 0013', 'Koordinator latihan industri program CS240.', 'coordinator', '2026-01-06 09:00:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-01-06 09:00:00', '2026-01-06 09:00:00');
SET @k3 = LAST_INSERT_ID();
INSERT INTO `coordinator_programme` (`user_id`, `programme_id`) VALUES
  (@k3, @p3);

-- ------------------------------------------------------------
-- 4. Syarikat
-- ------------------------------------------------------------
SET @c1 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@awandigital.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'Awan Digital Solutions Sdn Bhd', 'Pembangunan Perisian', 'Aras 8, Menara Sentral 3, Jalan Stesen Sentral', 'Kuala Lumpur', 'Kuala Lumpur', 'Farah Nabila binti Kamal', 'hr@awandigital.test', '03-2700 0101', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c1 IS NULL;
SET @c1 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@awandigital.test');
SET @c2 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'latihan@arkibwarisan.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'Arkib Warisan Selangor', 'Pengurusan Rekod dan Arkib', 'No. 12, Persiaran Perbandaran, Seksyen 14', 'Shah Alam', 'Selangor', 'Shahrul Nizam bin Idris', 'latihan@arkibwarisan.test', '03-5500 0202', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c2 IS NULL;
SET @c2 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'latihan@arkibwarisan.test');
SET @c3 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'careers@datamuda.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'DataMuda Analytics Sdn Bhd', 'Analitik Data', 'Unit 5-2, Blok B, Jalan Teknokrat 5', 'Cyberjaya', 'Selangor', 'Lim Mei Yee', 'careers@datamuda.test', '03-8300 0303', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c3 IS NULL;
SET @c3 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'careers@datamuda.test');
SET @c4 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@teknologibayu.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'Teknologi Bayu Sdn Bhd', 'Perkhidmatan IT dan Rangkaian', 'No. 27, Jalan Bayu Tinggi 2', 'Klang', 'Selangor', 'Ganesh a/l Subramaniam', 'hr@teknologibayu.test', '03-3300 0404', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c4 IS NULL;
SET @c4 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@teknologibayu.test');
SET @c5 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'admin@pustakaseremban.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'Perpustakaan Komuniti Seremban', 'Perpustakaan', 'Jalan Taman Bunga, Pusat Bandar', 'Seremban', 'Negeri Sembilan', 'Azlina binti Harun', 'admin@pustakaseremban.test', '06-7600 0505', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c5 IS NULL;
SET @c5 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'admin@pustakaseremban.test');
SET @c6 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@kliniksihat.test');
INSERT INTO `companies` (`name`, `industry`, `address`, `city`, `state`, `contact_person`, `contact_email`, `contact_phone`, `created_at`, `updated_at`)
SELECT 'Klinik Digital Sihat Sdn Bhd', 'Teknologi Kesihatan', 'Tingkat 3, Wisma Harmoni, Jalan Tebrau', 'Johor Bahru', 'Johor', 'Khairul Anuar bin Salleh', 'hr@kliniksihat.test', '07-3300 0606', '2026-01-12 10:00:00', '2026-01-12 10:00:00' FROM DUAL WHERE @c6 IS NULL;
SET @c6 = (SELECT MIN(`id`) FROM `companies` WHERE `contact_email` = 'hr@kliniksihat.test');

-- ------------------------------------------------------------
-- 5. PELAJAR > Daftar akaun, profil dan resume
-- ------------------------------------------------------------

-- Nur Aina Sofea binti Rahman
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Nur Aina Sofea binti Rahman', 'aina@demo.test', '012-000 0101', 'Pelajar Diploma Pengurusan Maklumat yang berminat dalam pembangunan web menggunakan Laravel dan MySQL.', 'student', '2026-08-24 10:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @u1 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u1, '2024100101', '050312-00-0101', @p1, 'IM110 - Diploma in Information Management', 5, 3.72, '012-000 0101', 'No. 5, Jalan Kenanga 3, 40000 Shah Alam, Selangor', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @st1 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st1, 'Junior Web Developer', 'Pelajar Diploma Pengurusan Maklumat yang berminat dalam pembangunan web menggunakan Laravel dan MySQL. Teliti, cepat belajar dan selesa bekerja dalam kumpulan.', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0101', 'aina@demo.test', 'No. 5, Jalan Kenanga 3, 40000 Shah Alam, Selangor', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pembantu Jualan', 'Kedai Buku Ilmu Jaya', 2024, 2025, 'Melayan pelanggan dan mengemas kini stok harian.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'PHP dan Laravel', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'MySQL', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'HTML, CSS dan Bootstrap', 2, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Git', 3, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Sistem Inventori Makmal', 2026, 'Aplikasi web untuk merekod pinjaman dan pemulangan peralatan makmal.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Portal Kelab Pelajar', 2025, 'Laman web kelab dengan pengurusan acara dan pendaftaran ahli.', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Kedai Buku Ilmu Jaya', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');

-- Muhammad Haziq bin Azman
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Muhammad Haziq bin Azman', 'haziq@demo.test', '012-000 0102', 'Berminat dalam pengurusan rekod, arkib dan pendigitalan dokumen.', 'student', '2026-08-24 10:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @u2 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u2, '2024100102', '050721-00-0102', @p1, 'IM110 - Diploma in Information Management', 5, 3.41, '012-000 0102', 'No. 18, Lorong Melati 2, 41000 Klang, Selangor', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @st2 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st2, 'Pembantu Pengurusan Rekod', 'Berminat dalam pengurusan rekod, arkib dan pendigitalan dokumen. Kemas, berdisiplin dan mementingkan ketepatan maklumat.', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0102', 'haziq@demo.test', 'No. 18, Lorong Melati 2, 41000 Klang, Selangor', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Kerani Sambilan', 'Pejabat Urus Setia Mesra', 2024, 2025, 'Memfailkan dokumen dan mengemas kini daftar surat masuk.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pengurusan rekod', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Pengelasan dan metadata', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Microsoft Excel', 2, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Pendigitalan dokumen', 3, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pendigitalan Rekod Kelab', 2026, 'Mengimbas dan mengindeks 400 dokumen kelab ke dalam folder berstruktur.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Jadual Pelupusan Rekod', 2025, 'Cadangan jadual simpanan rekod untuk pejabat kecil.', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Pejabat Urus Setia Mesra', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');

-- Siti Khadijah binti Omar
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Siti Khadijah binti Omar', 'khadijah@demo.test', '012-000 0103', 'Pelajar ijazah pengurusan sistem maklumat yang gemar mengubah data mentah kepada laporan yang mudah difahami.', 'student', '2026-08-24 10:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @u3 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u3, '2023200103', '031105-00-0103', @p2, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 6, 3.85, '012-000 0103', 'No. 9, Jalan Dahlia, 70200 Seremban, Negeri Sembilan', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @st3 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st3, 'Data Analyst Intern', 'Pelajar ijazah pengurusan sistem maklumat yang gemar mengubah data mentah kepada laporan yang mudah difahami.', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0103', 'khadijah@demo.test', 'No. 9, Jalan Dahlia, 70200 Seremban, Negeri Sembilan', '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2023, NULL, 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Tutor Matematik', 'Pusat Tuisyen Cerdas', 2023, 2024, 'Mengajar matematik kepada pelajar sekolah menengah.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'SQL', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Microsoft Excel', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Power BI', 2, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Python asas', 3, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Papan Pemuka Jualan Kafe', 2026, 'Papan pemuka yang memaparkan jualan harian dan produk paling laris.', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Analisis Penggunaan Perpustakaan', 2025, 'Kajian corak pinjaman buku mengikut fakulti dan bulan.', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-08-24 10:15:00', '2026-08-24 10:15:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Pusat Tuisyen Cerdas', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-08-24 10:15:00', '2026-08-24 10:15:00');

-- Tan Wei Ling
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Tan Wei Ling', 'weiling@demo.test', '012-000 0104', 'Menggabungkan reka bentuk antara muka dengan kemahiran front-end untuk menghasilkan aplikasi yang mudah digunakan.', 'student', '2026-11-18 14:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-11-18 14:20:00', '2026-11-18 14:20:00');
SET @u4 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u4, '2023300104', '030218-00-0104', @p3, 'CS240 - Bachelor of Information Technology (Hons)', 6, 3.58, '012-000 0104', 'B-12-3, Pangsapuri Seri Mutiara, 47100 Puchong, Selangor', '2026-11-18 14:20:00', '2026-11-18 14:20:00');
SET @st4 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st4, 'UI/UX and Front-End Intern', 'Menggabungkan reka bentuk antara muka dengan kemahiran front-end untuk menghasilkan aplikasi yang mudah digunakan.', '2026-11-18 14:20:00', '2026-11-18 14:20:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0104', 'weiling@demo.test', 'B-12-3, Pangsapuri Seri Mutiara, 47100 Puchong, Selangor', '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Bachelor of Information Technology (Hons)', 2023, NULL, 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pereka Grafik Bebas', 'Bekerja sendiri', 2023, 2024, 'Mereka poster dan kandungan media sosial untuk perniagaan kecil.', 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Figma', 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'HTML dan CSS', 1, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'JavaScript', 2, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Ujian kebolehgunaan', 3, '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Bahasa Mandarin', 'Fasih', 2, '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Aplikasi Tempahan Gelanggang', 2026, 'Prototaip Figma yang diuji bersama 12 pengguna.', 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Laman Portfolio Responsif', 2025, 'Laman peribadi yang dibina dengan Bootstrap 5.', 1, '2026-11-18 14:20:00', '2026-11-18 14:20:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Priya a/p Nair', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0013', 'priya@demo.test', 0, '2026-11-18 14:20:00', '2026-11-18 14:20:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Bekerja sendiri', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-18 14:20:00', '2026-11-18 14:20:00');

-- Arvind a/l Kumar
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Arvind a/l Kumar', 'arvind@demo.test', '012-000 0105', 'Berminat dalam rangkaian komputer dan sokongan teknikal.', 'student', '2026-11-20 14:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-11-20 14:20:00', '2026-11-20 14:20:00');
SET @u5 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u5, '2023300105', '030909-00-0105', @p3, 'CS240 - Bachelor of Information Technology (Hons)', 6, 3.12, '012-000 0105', 'No. 44, Taman Sri Andalas, 41200 Klang, Selangor', '2026-11-20 14:20:00', '2026-11-20 14:20:00');
SET @st5 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st5, 'Network Support Intern', 'Berminat dalam rangkaian komputer dan sokongan teknikal. Sabar membantu pengguna dan suka menyelesaikan masalah.', '2026-11-20 14:20:00', '2026-11-20 14:20:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0105', 'arvind@demo.test', 'No. 44, Taman Sri Andalas, 41200 Klang, Selangor', '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Bachelor of Information Technology (Hons)', 2023, NULL, 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Juruteknik Sambilan', 'Kedai Komputer Maju', 2023, 2024, 'Membaiki komputer riba dan memasang perisian pelanggan.', 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Rangkaian asas', 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Penyelesaian masalah perkakasan', 1, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Linux asas', 2, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Sokongan pengguna', 3, '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Bahasa Tamil', 'Fasih', 2, '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Rangkaian Makmal Mini', 2026, 'Konfigurasi VLAN dan DHCP untuk makmal 20 komputer.', 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Skrip Sandaran Automatik', 2025, 'Skrip yang menyandarkan fail penting setiap malam.', 1, '2026-11-20 14:20:00', '2026-11-20 14:20:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Priya a/p Nair', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0013', 'priya@demo.test', 0, '2026-11-20 14:20:00', '2026-11-20 14:20:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Kedai Komputer Maju', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-20 14:20:00', '2026-11-20 14:20:00');

-- Nurul Huda binti Ismail
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Nurul Huda binti Ismail', 'huda@demo.test', '012-000 0106', 'Telah menamatkan latihan industri dalam bidang sistem maklumat kesihatan.', 'student', '2026-01-20 10:15:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-01-20 10:15:00', '2026-01-20 10:15:00');
SET @u6 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u6, '2022200106', '020614-00-0106', @p2, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 7, 3.67, '012-000 0106', 'No. 3, Kampung Baru Tebrau, 81100 Johor Bahru, Johor', '2026-01-20 10:15:00', '2026-01-20 10:15:00');
SET @st6 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st6, 'System Analyst Intern', 'Telah menamatkan latihan industri dalam bidang sistem maklumat kesihatan. Berpengalaman mengumpul keperluan pengguna dan menguji sistem.', '2026-01-20 10:15:00', '2026-01-20 10:15:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0106', 'huda@demo.test', 'No. 3, Kampung Baru Tebrau, 81100 Johor Bahru, Johor', '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2022, NULL, 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2021, 2022, 1, '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pembantu Penyelidik', 'Projek Pelajar Fakulti', 2022, 2023, 'Mengumpul dan menyusun data soal selidik.', 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Analisis keperluan', 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Dokumentasi sistem', 1, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'SQL', 2, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Ujian perisian', 3, '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Sistem Janji Temu Klinik', 2025, 'Spesifikasi keperluan dan pelan ujian untuk sistem janji temu.', 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Katalog Digital Perpustakaan', 2024, 'Reka bentuk pangkalan data dan antara muka carian.', 1, '2026-01-20 10:15:00', '2026-01-20 10:15:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-01-20 10:15:00', '2026-01-20 10:15:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Projek Pelajar Fakulti', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-01-20 10:15:00', '2026-01-20 10:15:00');

-- Amirul Hakim bin Zulkifli
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Amirul Hakim bin Zulkifli', 'amirul@demo.test', '012-000 0107', 'Berminat dalam perkhidmatan perpustakaan dan literasi maklumat.', 'student', '2026-11-07 14:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-11-07 14:20:00', '2026-11-07 14:20:00');
SET @u7 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u7, '2024100107', '050127-00-0107', @p1, 'IM110 - Diploma in Information Management', 5, 3.05, '012-000 0107', 'No. 21, Jalan Cempaka 7, 43000 Kajang, Selangor', '2026-11-07 14:20:00', '2026-11-07 14:20:00');
SET @st7 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st7, 'Pembantu Perpustakaan Digital', 'Berminat dalam perkhidmatan perpustakaan dan literasi maklumat. Mesra dan suka membantu orang ramai.', '2026-11-07 14:20:00', '2026-11-07 14:20:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0107', 'amirul@demo.test', 'No. 21, Jalan Cempaka 7, 43000 Kajang, Selangor', '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Diploma in Information Management', 2024, NULL, 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'SMK Taman Contoh', 'Sijil Pelajaran Malaysia (SPM)', 2019, 2023, 1, '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pembantu Kafe', 'Kafe Santai', 2024, 2025, 'Mengambil pesanan dan mengurus kaunter bayaran.', 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pengkatalogan', 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Khidmat pelanggan', 1, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Canva', 2, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Microsoft Office', 3, '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_projects` (`resume_id`, `title`, `year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Sudut Bacaan Digital', 2026, 'Koleksi e-buku percuma yang disusun mengikut tema.', 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Panduan Rujukan APA', 2025, 'Buku kecil panduan rujukan untuk pelajar baharu.', 1, '2026-11-07 14:20:00', '2026-11-07 14:20:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Rosnah binti Yusof', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0011', 'rosnah@demo.test', 0, '2026-11-07 14:20:00', '2026-11-07 14:20:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Kafe Santai', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-07 14:20:00', '2026-11-07 14:20:00');

-- Chong Jia Hui
INSERT INTO `users` (`name`, `email`, `phone`, `bio`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
  ('Chong Jia Hui', 'jiahui@demo.test', '012-000 0108', 'Pelajar pengurusan sistem maklumat yang berminat dengan proses perniagaan dan automasi.', 'student', '2026-11-16 14:20:00', '$2y$12$68K0vC3mL6fiQ5lf.1AMBelU7ofeNdMQ80/oqL49NdDmVUVVrw3Ey', '2026-11-16 14:20:00', '2026-11-16 14:20:00');
SET @u8 = LAST_INSERT_ID();
INSERT INTO `students` (`user_id`, `student_no`, `ic_no`, `programme_id`, `programme`, `semester`, `cgpa`, `phone`, `address`, `created_at`, `updated_at`) VALUES
  (@u8, '2023200108', '031222-00-0108', @p2, 'IM245 - Bachelor of Information Science (Hons) Information Systems Management', 5, 3.49, '012-000 0108', 'No. 77, Jalan Bukit Indah, 81200 Johor Bahru, Johor', '2026-11-16 14:20:00', '2026-11-16 14:20:00');
SET @st8 = LAST_INSERT_ID();
INSERT INTO `resumes` (`student_id`, `headline`, `about`, `created_at`, `updated_at`) VALUES
  (@st8, 'Business Systems Intern', 'Pelajar pengurusan sistem maklumat yang berminat dengan proses perniagaan dan automasi.', '2026-11-16 14:20:00', '2026-11-16 14:20:00');
SET @r = LAST_INSERT_ID();
INSERT INTO `resume_contacts` (`resume_id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
  (@r, '012-000 0108', 'jiahui@demo.test', 'No. 77, Jalan Bukit Indah, 81200 Johor Bahru, Johor', '2026-11-16 14:20:00', '2026-11-16 14:20:00');
INSERT INTO `resume_educations` (`resume_id`, `institution`, `qualification`, `start_year`, `end_year`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Universiti Teknologi MARA', 'Bachelor of Information Science (Hons) Information Systems Management', 2023, NULL, 0, '2026-11-16 14:20:00', '2026-11-16 14:20:00'),
  (@r, 'Kolej Matrikulasi Contoh', 'Program Matrikulasi', 2022, 2023, 1, '2026-11-16 14:20:00', '2026-11-16 14:20:00');
INSERT INTO `resume_experiences` (`resume_id`, `position`, `company`, `start_year`, `end_year`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pembantu Pentadbiran', 'Pejabat Akaun Seri', 2023, 2024, 'Menyediakan invois dan menyusun fail pelanggan.', 0, '2026-11-16 14:20:00', '2026-11-16 14:20:00');
INSERT INTO `resume_skills` (`resume_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Pemodelan proses', 0, '2026-11-16 14:20:00', '2026-11-16 14:20:00'),
  (@r, 'Microsoft Excel', 1, '2026-11-16 14:20:00', '2026-11-16 14:20:00');
INSERT INTO `resume_languages` (`resume_id`, `name`, `level`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Bahasa Melayu', 'Fasih', 0, '2026-11-16 14:20:00', '2026-11-16 14:20:00'),
  (@r, 'Bahasa Inggeris', 'Baik', 1, '2026-11-16 14:20:00', '2026-11-16 14:20:00'),
  (@r, 'Bahasa Mandarin', 'Fasih', 2, '2026-11-16 14:20:00', '2026-11-16 14:20:00');
INSERT INTO `resume_references` (`resume_id`, `name`, `position`, `company`, `phone`, `email`, `sort_order`, `created_at`, `updated_at`) VALUES
  (@r, 'Faizal bin Hashim', 'Pensyarah dan Koordinator LI', 'Universiti Teknologi MARA', '03-5500 0012', 'faizal@demo.test', 0, '2026-11-16 14:20:00', '2026-11-16 14:20:00'),
  (@r, 'Hamidah binti Latif', 'Penyelia', 'Pejabat Akaun Seri', '012-000 0900', 'hamidah@rujukan.test', 1, '2026-11-16 14:20:00', '2026-11-16 14:20:00');

-- ------------------------------------------------------------
-- 6. PELAJAR > Permohonan penempatan, dan semakan koordinator
-- ------------------------------------------------------------
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st6, @c6, @s1, @k2, 'Pembangunan Sistem', 'System Analyst Intern', 'Mengumpul keperluan pengguna, mendokumenkan proses klinik dan menguji sistem janji temu.', 'Roslan bin Daud', 'roslan@kliniksihat.test', '013-000 0601', '2026-03-02', '2026-08-14', 900, 'approved', 'EbDi2ZXEGZN5tHUvf86MKPtPaa5yWfuu', 'Diluluskan. Sila hantar logbook setiap minggu.', '2026-01-27 10:30:00', '2026-01-27 10:45:00', '2026-01-26 11:00:00', '2026-01-30 10:30:00');
SET @a1 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st1, @c1, @s2, @k1, 'Pembangunan Web', 'Web Developer Intern', 'Membangunkan modul aplikasi web menggunakan Laravel, menulis ujian dan membantu penyelenggaraan sistem pelanggan.', 'Hafiz bin Roslan', 'hafiz@awandigital.test', '013-000 0101', '2026-10-05', '2027-02-19', 1000, 'approved', 'rjCNjtk8UFNZrQc4jZzMQGvZMpm6jLpG', 'Diluluskan. Skop tugas sesuai dengan program.', '2026-09-01 10:30:00', '2026-09-01 10:45:00', '2026-08-31 09:30:00', '2026-09-04 10:30:00');
SET @a2 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st2, @c2, @s2, @k1, 'Unit Rekod', 'Pelatih Pengurusan Rekod', 'Mengelas, mengindeks dan mendigitalkan rekod serta membantu perkhidmatan rujukan arkib.', 'Noraini binti Sabri', 'noraini@arkibwarisan.test', '013-000 0202', '2026-10-05', '2027-02-19', 600, 'approved', '8NNHWmSLBqk4qPiJ9vFSShj3Df2xdxfm', 'Diluluskan. Pastikan akta dan polisi rekod dipatuhi.', '2026-09-02 10:30:00', '2026-09-02 10:45:00', '2026-09-01 10:10:00', '2026-09-05 10:30:00');
SET @a3 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st3, @c3, @s2, @k2, 'Pasukan Data', 'Data Analyst Intern', 'Membersihkan data, menulis pertanyaan SQL dan membina papan pemuka Power BI untuk pelanggan.', 'Jason Lee', 'jason@datamuda.test', '013-000 0303', '2026-10-05', '2027-02-19', 1200, 'approved', 'e98iWsCedUWiXKYkQyyGwjCqbkgPNnEA', 'Diluluskan. Tahniah.', '2026-09-03 10:30:00', '2026-09-03 10:45:00', '2026-09-02 15:45:00', '2026-09-06 10:30:00');
SET @a4 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st4, @c1, @s3, @k3, 'Reka Bentuk Produk', 'UI/UX Intern', 'Mereka bentuk antara muka dalam Figma, menjalankan ujian kebolehgunaan dan membantu pembangunan front-end.', 'Melissa Wong', 'melissa@awandigital.test', '013-000 0102', '2027-03-01', '2027-08-13', 1000, 'pending', 'eKkZyEkGijR8hByeMmfbjTxSrCS9sS4z', NULL, '2026-12-15 10:30:00', '2026-12-15 10:45:00', '2026-12-14 10:05:00', '2026-12-14 10:05:00');
SET @a5 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st5, @c2, @s3, @k3, 'Unit Teknologi Maklumat', 'Pembantu IT', 'Membantu kerja pejabat dan sokongan komputer.', 'Shahrul Nizam bin Idris', 'latihan@arkibwarisan.test', '013-000 0201', '2027-03-01', '2027-08-13', 500, 'rejected', 'sJKihXCJL7bxPwjQUsx3B79A3Z4B5UJa', 'Skop tugas kurang berkaitan dengan program CS240. Sila mohon tempat yang menawarkan tugas rangkaian atau sistem.', NULL, NULL, '2026-12-07 09:20:00', '2026-12-11 10:30:00');
SET @a6 = LAST_INSERT_ID();
INSERT INTO `placements` (`student_id`, `company_id`, `semester_id`, `coordinator_id`, `department`, `job_title`, `job_scope`, `supervisor_name`, `supervisor_email`, `supervisor_phone`, `start_date`, `end_date`, `allowance`, `status`, `verify_token`, `remarks`, `letter_downloaded_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
  (@st5, @c4, @s3, @k3, 'Operasi Rangkaian', 'Network Support Intern', 'Memantau rangkaian pelanggan, memasang peranti dan menyelesaikan tiket sokongan teknikal.', 'Suresh a/l Raman', 'suresh@teknologibayu.test', '013-000 0404', '2027-03-01', '2027-08-13', 850, 'pending', '9P22LspEVqVGJG6nXMfSr8zNNUfwFeiH', NULL, NULL, NULL, '2026-12-17 16:40:00', '2026-12-17 16:40:00');
SET @a7 = LAST_INSERT_ID();

-- ------------------------------------------------------------
-- 7. PELAJAR > Logbook mingguan, dan pengesahan koordinator
-- ------------------------------------------------------------

-- Logbook Nur Aina Sofea binti Rahman
INSERT INTO `logbooks` (`placement_id`, `week_no`, `week_start`, `week_end`, `activities`, `learning_outcome`, `status`, `comment`, `created_at`, `updated_at`) VALUES
  (@a2, 1, '2026-10-05', '2026-10-09', 'Taklimat syarikat, pemasangan persekitaran pembangunan (Laragon, Git, VS Code) dan membaca dokumentasi projek.', 'Memahami struktur pasukan dan aliran kerja Git.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 09:30:00', '2026-10-12 02:15:00'),
  (@a2, 2, '2026-10-12', '2026-10-16', 'Membina halaman senarai pelanggan menggunakan Blade dan Bootstrap.', 'Belajar menyusun komponen Blade supaya boleh diguna semula.', 'verified', NULL, '2026-10-16 09:30:00', '2026-10-19 02:15:00'),
  (@a2, 3, '2026-10-19', '2026-10-23', 'Menambah carian, penapis dan pagination pada senarai pelanggan.', 'Memahami cara menulis query Eloquent yang cekap.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 09:30:00', '2026-10-26 02:15:00'),
  (@a2, 4, '2026-10-26', '2026-10-30', 'Membangunkan borang invois serta validasi di bahagian server.', 'Belajar menggunakan Form Request dan mesej ralat yang jelas.', 'verified', NULL, '2026-10-30 09:30:00', '2026-11-02 02:15:00'),
  (@a2, 5, '2026-11-02', '2026-11-06', 'Menjana invois PDF dan menyelaraskan reka letak mengikut templat syarikat.', 'Memahami had CSS dalam penjanaan PDF.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 09:30:00', '2026-11-09 02:15:00'),
  (@a2, 6, '2026-11-09', '2026-11-13', 'Membaiki lima pepijat yang dilaporkan oleh pasukan ujian.', 'Belajar mencari punca pepijat melalui log dan ujian semula.', 'verified', NULL, '2026-11-13 09:30:00', '2026-11-16 02:15:00'),
  (@a2, 7, '2026-11-16', '2026-11-20', 'Menulis feature test untuk modul pelanggan dan invois.', 'Memahami kepentingan ujian automatik sebelum deploy.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 09:30:00', '2026-11-23 02:15:00'),
  (@a2, 8, '2026-11-23', '2026-11-27', 'Mengoptimumkan query laporan bulanan dan menambah index pangkalan data.', 'Masa muat laporan berkurang daripada 6 saat kepada 1 saat.', 'verified', NULL, '2026-11-27 09:30:00', '2026-11-30 02:15:00'),
  (@a2, 9, '2026-11-30', '2026-12-04', 'Membangunkan modul peranan dan kebenaran pengguna.', 'Belajar menggunakan Policy dan middleware Laravel.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 09:30:00', '2026-12-07 02:15:00'),
  (@a2, 10, '2026-12-07', '2026-12-11', 'Mengintegrasikan notifikasi emel untuk invois tertunggak.', 'Memahami penggunaan queue untuk menghantar emel.', 'submitted', NULL, '2026-12-11 09:30:00', '2026-12-11 09:30:00'),
  (@a2, 11, '2026-12-14', '2026-12-18', 'Membantu deploy versi baharu ke server staging dan menyediakan nota keluaran.', 'Belajar langkah deploy dan cara rollback jika berlaku masalah.', 'submitted', NULL, '2026-12-18 09:30:00', '2026-12-18 09:30:00');

-- Logbook Muhammad Haziq bin Azman
INSERT INTO `logbooks` (`placement_id`, `week_no`, `week_start`, `week_end`, `activities`, `learning_outcome`, `status`, `comment`, `created_at`, `updated_at`) VALUES
  (@a3, 1, '2026-10-05', '2026-10-09', 'Taklimat keselamatan arkib dan lawatan ke bilik simpanan rekod.', 'Memahami kawalan suhu dan kelembapan bagi rekod fizikal.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 09:30:00', '2026-10-12 02:15:00'),
  (@a3, 2, '2026-10-12', '2026-10-16', 'Mengelas 120 fail jabatan mengikut skema klasifikasi.', 'Belajar menggunakan kod klasifikasi secara konsisten.', 'verified', NULL, '2026-10-16 09:30:00', '2026-10-19 02:15:00'),
  (@a3, 3, '2026-10-19', '2026-10-23', 'Memasukkan metadata rekod ke dalam sistem inventori.', 'Memahami medan metadata wajib bagi carian.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 09:30:00', '2026-10-26 02:15:00'),
  (@a3, 4, '2026-10-26', '2026-10-30', 'Mengimbas 300 helaian dokumen dan menyemak kualiti imej.', 'Belajar tetapan resolusi yang sesuai untuk pendigitalan.', 'verified', NULL, '2026-10-30 09:30:00', '2026-11-02 02:15:00'),
  (@a3, 5, '2026-11-02', '2026-11-06', 'Membina indeks dan menamakan fail digital mengikut piawaian unit.', 'Penamaan yang seragam memudahkan carian semula.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 09:30:00', '2026-11-09 02:15:00'),
  (@a3, 6, '2026-11-09', '2026-11-13', 'Membantu perkhidmatan rujukan kepada lima penyelidik.', 'Belajar mentafsir permintaan maklumat pengguna.', 'verified', NULL, '2026-11-13 09:30:00', '2026-11-16 02:15:00'),
  (@a3, 7, '2026-11-16', '2026-11-20', 'Menyemak jadual pelupusan rekod bersama pegawai.', 'Memahami tempoh simpanan dan kelulusan pelupusan.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 09:30:00', '2026-11-23 02:15:00'),
  (@a3, 8, '2026-11-23', '2026-11-27', 'Membaiki dokumen koyak menggunakan bahan pemuliharaan asas.', 'Belajar teknik pengendalian dokumen lama.', 'verified', NULL, '2026-11-27 09:30:00', '2026-11-30 02:15:00'),
  (@a3, 9, '2026-11-30', '2026-12-04', 'Menyediakan bahan pameran sejarah tempatan.', 'Belajar memilih dan menulis kapsyen bahan arkib.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 09:30:00', '2026-12-07 02:15:00'),
  (@a3, 10, '2026-12-07', '2026-12-11', 'Mengaudit 200 rekod dalam sistem dan membetulkan data yang salah.', 'Memahami kepentingan kualiti data.', 'submitted', NULL, '2026-12-11 09:30:00', '2026-12-11 09:30:00'),
  (@a3, 11, '2026-12-14', '2026-12-18', 'Menyediakan laporan kemajuan projek pendigitalan.', 'Belajar merumuskan statistik kerja dalam bentuk laporan.', 'submitted', NULL, '2026-12-18 09:30:00', '2026-12-18 09:30:00');

-- Logbook Siti Khadijah binti Omar
INSERT INTO `logbooks` (`placement_id`, `week_no`, `week_start`, `week_end`, `activities`, `learning_outcome`, `status`, `comment`, `created_at`, `updated_at`) VALUES
  (@a4, 1, '2026-10-05', '2026-10-09', 'Taklimat pasukan data dan penetapan akses pangkalan data.', 'Memahami polisi keselamatan data pelanggan.', 'verified', 'Baik. Teruskan usaha.', '2026-10-09 09:30:00', '2026-10-12 02:15:00'),
  (@a4, 2, '2026-10-12', '2026-10-16', 'Membersihkan data jualan 12 bulan menggunakan Excel dan Python.', 'Belajar mengenal pasti data berganda dan nilai kosong.', 'verified', NULL, '2026-10-16 09:30:00', '2026-10-19 02:15:00'),
  (@a4, 3, '2026-10-19', '2026-10-23', 'Menulis query SQL untuk laporan jualan mengikut negeri.', 'Menguasai penggunaan JOIN dan GROUP BY.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-10-23 09:30:00', '2026-10-26 02:15:00'),
  (@a4, 4, '2026-10-26', '2026-10-30', 'Membina papan pemuka jualan dalam Power BI.', 'Belajar memilih jenis carta yang sesuai.', 'verified', NULL, '2026-10-30 09:30:00', '2026-11-02 02:15:00'),
  (@a4, 5, '2026-11-02', '2026-11-06', 'Membentangkan papan pemuka kepada penyelia dan membuat pembetulan.', 'Belajar menerangkan data kepada orang bukan teknikal.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-11-06 09:30:00', '2026-11-09 02:15:00'),
  (@a4, 6, '2026-11-09', '2026-11-13', 'Menganalisis kadar pelanggan berhenti melanggan.', 'Memahami konsep churn dan segmentasi pelanggan.', 'verified', NULL, '2026-11-13 09:30:00', '2026-11-16 02:15:00'),
  (@a4, 7, '2026-11-16', '2026-11-20', 'Mengautomasikan laporan mingguan menggunakan skrip Python.', 'Menjimatkan kira-kira tiga jam kerja manual seminggu.', 'verified', 'Baik. Teruskan usaha.', '2026-11-20 09:30:00', '2026-11-23 02:15:00'),
  (@a4, 8, '2026-11-23', '2026-11-27', 'Menyediakan kamus data untuk projek pelanggan.', 'Memahami kepentingan definisi data yang seragam.', 'verified', NULL, '2026-11-27 09:30:00', '2026-11-30 02:15:00'),
  (@a4, 9, '2026-11-30', '2026-12-04', 'Membuat ramalan jualan ringkas berdasarkan trend bulanan.', 'Belajar had ramalan apabila data bermusim.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-12-04 09:30:00', '2026-12-07 02:15:00'),
  (@a4, 10, '2026-12-07', '2026-12-11', 'Menyemak ketepatan data antara sistem sumber dan papan pemuka.', 'Belajar membuat semakan silang data.', 'submitted', NULL, '2026-12-11 09:30:00', '2026-12-11 09:30:00'),
  (@a4, 11, '2026-12-14', '2026-12-18', 'Menyediakan laporan akhir tahun untuk dua pelanggan.', 'Belajar mengurus tarikh akhir beberapa tugasan serentak.', 'submitted', NULL, '2026-12-18 09:30:00', '2026-12-18 09:30:00');

-- Logbook Nurul Huda binti Ismail
INSERT INTO `logbooks` (`placement_id`, `week_no`, `week_start`, `week_end`, `activities`, `learning_outcome`, `status`, `comment`, `created_at`, `updated_at`) VALUES
  (@a1, 1, '2026-03-02', '2026-03-06', 'Menemu bual pengguna dan mendokumenkan keperluan modul pendaftaran pesakit.', 'Memahami aliran kerja sebenar di klinik bagi pendaftaran pesakit.', 'verified', 'Baik. Teruskan usaha.', '2026-03-06 09:30:00', '2026-03-09 02:15:00'),
  (@a1, 2, '2026-03-09', '2026-03-13', 'Menguji modul pendaftaran pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk pendaftaran pesakit.', 'verified', NULL, '2026-03-13 09:30:00', '2026-03-16 02:15:00'),
  (@a1, 3, '2026-03-16', '2026-03-20', 'Menemu bual pengguna dan mendokumenkan keperluan modul jadual doktor.', 'Memahami aliran kerja sebenar di klinik bagi jadual doktor.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-03-20 09:30:00', '2026-03-23 02:15:00'),
  (@a1, 4, '2026-03-23', '2026-03-27', 'Menguji modul jadual doktor, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk jadual doktor.', 'verified', NULL, '2026-03-27 09:30:00', '2026-03-30 02:15:00'),
  (@a1, 5, '2026-03-30', '2026-04-03', 'Menemu bual pengguna dan mendokumenkan keperluan modul tempahan janji temu.', 'Memahami aliran kerja sebenar di klinik bagi tempahan janji temu.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-04-03 09:30:00', '2026-04-06 02:15:00'),
  (@a1, 6, '2026-04-06', '2026-04-10', 'Menguji modul tempahan janji temu, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk tempahan janji temu.', 'verified', NULL, '2026-04-10 09:30:00', '2026-04-13 02:15:00'),
  (@a1, 7, '2026-04-13', '2026-04-17', 'Menemu bual pengguna dan mendokumenkan keperluan modul peringatan SMS dan emel.', 'Memahami aliran kerja sebenar di klinik bagi peringatan SMS dan emel.', 'verified', 'Baik. Teruskan usaha.', '2026-04-17 09:30:00', '2026-04-20 02:15:00'),
  (@a1, 8, '2026-04-20', '2026-04-24', 'Menguji modul peringatan SMS dan emel, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk peringatan SMS dan emel.', 'verified', NULL, '2026-04-24 09:30:00', '2026-04-27 02:15:00'),
  (@a1, 9, '2026-04-27', '2026-05-01', 'Menemu bual pengguna dan mendokumenkan keperluan modul rekod lawatan.', 'Memahami aliran kerja sebenar di klinik bagi rekod lawatan.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-05-01 09:30:00', '2026-05-04 02:15:00'),
  (@a1, 10, '2026-05-04', '2026-05-08', 'Menguji modul rekod lawatan, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk rekod lawatan.', 'verified', NULL, '2026-05-08 09:30:00', '2026-05-11 02:15:00'),
  (@a1, 11, '2026-05-11', '2026-05-15', 'Menemu bual pengguna dan mendokumenkan keperluan modul carian pesakit.', 'Memahami aliran kerja sebenar di klinik bagi carian pesakit.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-05-15 09:30:00', '2026-05-18 02:15:00'),
  (@a1, 12, '2026-05-18', '2026-05-22', 'Menguji modul carian pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk carian pesakit.', 'verified', NULL, '2026-05-22 09:30:00', '2026-05-25 02:15:00'),
  (@a1, 13, '2026-05-25', '2026-05-29', 'Menemu bual pengguna dan mendokumenkan keperluan modul laporan harian klinik.', 'Memahami aliran kerja sebenar di klinik bagi laporan harian klinik.', 'verified', 'Baik. Teruskan usaha.', '2026-05-29 09:30:00', '2026-06-01 02:15:00'),
  (@a1, 14, '2026-06-01', '2026-06-05', 'Menguji modul laporan harian klinik, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk laporan harian klinik.', 'verified', NULL, '2026-06-05 09:30:00', '2026-06-08 02:15:00'),
  (@a1, 15, '2026-06-08', '2026-06-12', 'Menemu bual pengguna dan mendokumenkan keperluan modul pengurusan pengguna.', 'Memahami aliran kerja sebenar di klinik bagi pengurusan pengguna.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-06-12 09:30:00', '2026-06-15 02:15:00'),
  (@a1, 16, '2026-06-15', '2026-06-19', 'Menguji modul pengurusan pengguna, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk pengurusan pengguna.', 'verified', NULL, '2026-06-19 09:30:00', '2026-06-22 02:15:00'),
  (@a1, 17, '2026-06-22', '2026-06-26', 'Menemu bual pengguna dan mendokumenkan keperluan modul inventori ubat.', 'Memahami aliran kerja sebenar di klinik bagi inventori ubat.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-06-26 09:30:00', '2026-06-29 02:15:00'),
  (@a1, 18, '2026-06-29', '2026-07-03', 'Menguji modul inventori ubat, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk inventori ubat.', 'verified', NULL, '2026-07-03 09:30:00', '2026-07-06 02:15:00'),
  (@a1, 19, '2026-07-06', '2026-07-10', 'Menemu bual pengguna dan mendokumenkan keperluan modul bayaran dan resit.', 'Memahami aliran kerja sebenar di klinik bagi bayaran dan resit.', 'verified', 'Baik. Teruskan usaha.', '2026-07-10 09:30:00', '2026-07-13 02:15:00'),
  (@a1, 20, '2026-07-13', '2026-07-17', 'Menguji modul bayaran dan resit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk bayaran dan resit.', 'verified', NULL, '2026-07-17 09:30:00', '2026-07-20 02:15:00'),
  (@a1, 21, '2026-07-20', '2026-07-24', 'Menemu bual pengguna dan mendokumenkan keperluan modul maklum balas pesakit.', 'Memahami aliran kerja sebenar di klinik bagi maklum balas pesakit.', 'verified', 'Huraian aktiviti jelas dan lengkap.', '2026-07-24 09:30:00', '2026-07-27 02:15:00'),
  (@a1, 22, '2026-07-27', '2026-07-31', 'Menguji modul maklum balas pesakit, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk maklum balas pesakit.', 'verified', NULL, '2026-07-31 09:30:00', '2026-08-03 02:15:00'),
  (@a1, 23, '2026-08-03', '2026-08-07', 'Menemu bual pengguna dan mendokumenkan keperluan modul papan pemuka pengurusan.', 'Memahami aliran kerja sebenar di klinik bagi papan pemuka pengurusan.', 'verified', 'Bagus, sertakan juga cabaran yang dihadapi.', '2026-08-07 09:30:00', '2026-08-10 02:15:00'),
  (@a1, 24, '2026-08-10', '2026-08-14', 'Menguji modul papan pemuka pengurusan, merekod isu dan mengesahkan pembetulan bersama pembangun.', 'Belajar menulis kes ujian yang jelas untuk papan pemuka pengurusan.', 'verified', NULL, '2026-08-14 09:30:00', '2026-08-17 02:15:00');

-- ------------------------------------------------------------
-- 8. ADMIN / KOORDINATOR > Pengumuman
-- ------------------------------------------------------------
INSERT INTO `announcements` (`user_id`, `company_id`, `title`, `body`, `slots`, `closing_date`, `is_pinned`, `created_at`, `updated_at`) VALUES
  (@admin, @c1, 'Awan Digital membuka 4 tempat latihan web', 'Terbuka kepada pelajar yang mempunyai asas PHP atau JavaScript.\n\nSkop: pembangunan modul Laravel, ujian dan sokongan pelanggan.\nElaun: RM1,000 sebulan.\nTempoh: Mac hingga Ogos 2027.', 4, '2027-01-31', 1, '2026-12-10 09:00:00', '2026-12-10 09:00:00'),
  (@k2, @c3, 'DataMuda mencari pelatih analitik data', 'Sesuai untuk pelajar yang gemar SQL, Excel dan Power BI.\n\nSila sertakan contoh projek data dalam resume anda.', 2, '2027-01-22', 0, '2026-12-15 11:30:00', '2026-12-15 11:30:00'),
  (@k1, @c5, 'Kekosongan LI di Perpustakaan Komuniti Seremban', 'Tugas merangkumi pengkatalogan, khidmat pembaca dan program literasi maklumat.\n\nKeutamaan kepada pelajar IM110.', 3, '2027-02-05', 0, '2026-12-18 14:00:00', '2026-12-18 14:00:00'),
  (@admin, NULL, 'Peringatan: lengkapkan resume sebelum memohon', 'Resume perlu lengkap 100% sebelum permohonan semester Mac - Ogos 2027 boleh dihantar. Sila semak bahagian projek dan kemahiran.', NULL, NULL, 0, '2026-12-20 09:00:00', '2026-12-20 09:00:00'),
  (@k3, @c4, 'Teknologi Bayu: pelatih sokongan rangkaian', 'Kekosongan ini telah ditutup. Terima kasih kepada semua pemohon.', 2, '2026-12-20', 0, '2026-11-25 10:00:00', '2026-11-25 10:00:00');

-- ------------------------------------------------------------
-- 9. Emel kepada syarikat (rekod dalam halaman syarikat)
-- ------------------------------------------------------------
INSERT INTO `company_messages` (`company_id`, `user_id`, `to_email`, `subject`, `body`, `attached_resume`, `created_at`, `updated_at`) VALUES
  (@c6, @u6, 'hr@kliniksihat.test', 'Permohonan Latihan Industri - Nurul Huda binti Ismail (2022200106)', 'Saya Nurul Huda binti Ismail, pelajar program IM245 - Bachelor of Information Science (Hons) Information Systems Management, ingin memohon untuk menjalani latihan industri di Klinik Digital Sihat Sdn Bhd sebagai System Analyst Intern dari 02/03/2026 hingga 14/08/2026.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nNurul Huda binti Ismail\n012-000 0106', 1, '2026-01-27 10:45:00', '2026-01-27 10:45:00'),
  (@c1, @u1, 'hr@awandigital.test', 'Permohonan Latihan Industri - Nur Aina Sofea binti Rahman (2024100101)', 'Saya Nur Aina Sofea binti Rahman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Awan Digital Solutions Sdn Bhd sebagai Web Developer Intern dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nNur Aina Sofea binti Rahman\n012-000 0101', 1, '2026-09-01 10:45:00', '2026-09-01 10:45:00'),
  (@c2, @u2, 'latihan@arkibwarisan.test', 'Permohonan Latihan Industri - Muhammad Haziq bin Azman (2024100102)', 'Saya Muhammad Haziq bin Azman, pelajar program IM110 - Diploma in Information Management, ingin memohon untuk menjalani latihan industri di Arkib Warisan Selangor sebagai Pelatih Pengurusan Rekod dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nMuhammad Haziq bin Azman\n012-000 0102', 1, '2026-09-02 10:45:00', '2026-09-02 10:45:00'),
  (@c3, @u3, 'careers@datamuda.test', 'Permohonan Latihan Industri - Siti Khadijah binti Omar (2023200103)', 'Saya Siti Khadijah binti Omar, pelajar program IM245 - Bachelor of Information Science (Hons) Information Systems Management, ingin memohon untuk menjalani latihan industri di DataMuda Analytics Sdn Bhd sebagai Data Analyst Intern dari 05/10/2026 hingga 19/02/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nSiti Khadijah binti Omar\n012-000 0103', 1, '2026-09-03 10:45:00', '2026-09-03 10:45:00'),
  (@c1, @u4, 'hr@awandigital.test', 'Permohonan Latihan Industri - Tan Wei Ling (2023300104)', 'Saya Tan Wei Ling, pelajar program CS240 - Bachelor of Information Technology (Hons), ingin memohon untuk menjalani latihan industri di Awan Digital Solutions Sdn Bhd sebagai UI/UX Intern dari 01/03/2027 hingga 13/08/2027.\n\nBersama-sama ini disertakan surat permohonan LI berserta resume saya untuk pertimbangan pihak tuan/puan.\n\nSekian, terima kasih.\n\nTan Wei Ling\n012-000 0104', 1, '2026-12-15 10:45:00', '2026-12-15 10:45:00'),
  (@c4, @k3, 'hr@teknologibayu.test', 'Pertanyaan kekosongan latihan industri Mac 2027', 'Salam sejahtera,\n\nBolehkah pihak tuan maklumkan bilangan kekosongan latihan industri bagi tempoh Mac hingga Ogos 2027?\n\nTerima kasih.\n\nPriya a/p Nair\nKoordinator LI, CS240', 0, '2026-11-23 10:00:00', '2026-11-23 10:00:00');

-- ------------------------------------------------------------
-- 10. PELAJAR > Notifikasi (loceng)
-- ------------------------------------------------------------
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u6, CONCAT('{"title": "Permohonan diluluskan", "message": "Klinik Digital Sihat Sdn Bhd - System Analyst Intern", "note": "Diluluskan. Sila hantar logbook setiap minggu.", "tone": "ok", "icon": "bi-check-circle", "placement_id": ', @a1, ', "logbook_id": ', 'null', '}'), '2026-01-31 10:30:00', '2026-01-30 10:30:00', '2026-01-30 10:30:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u1, CONCAT('{"title": "Permohonan diluluskan", "message": "Awan Digital Solutions Sdn Bhd - Web Developer Intern", "note": "Diluluskan. Skop tugas sesuai dengan program.", "tone": "ok", "icon": "bi-check-circle", "placement_id": ', @a2, ', "logbook_id": ', 'null', '}'), '2026-09-05 10:30:00', '2026-09-04 10:30:00', '2026-09-04 10:30:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u2, CONCAT('{"title": "Permohonan diluluskan", "message": "Arkib Warisan Selangor - Pelatih Pengurusan Rekod", "note": "Diluluskan. Pastikan akta dan polisi rekod dipatuhi.", "tone": "ok", "icon": "bi-check-circle", "placement_id": ', @a3, ', "logbook_id": ', 'null', '}'), '2026-09-06 10:30:00', '2026-09-05 10:30:00', '2026-09-05 10:30:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u3, CONCAT('{"title": "Permohonan diluluskan", "message": "DataMuda Analytics Sdn Bhd - Data Analyst Intern", "note": "Diluluskan. Tahniah.", "tone": "ok", "icon": "bi-check-circle", "placement_id": ', @a4, ', "logbook_id": ', 'null', '}'), '2026-09-07 10:30:00', '2026-09-06 10:30:00', '2026-09-06 10:30:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u5, CONCAT('{"title": "Permohonan ditolak", "message": "Arkib Warisan Selangor - Pembantu IT", "note": "Skop tugas kurang berkaitan dengan program CS240. Sila mohon tempat yang menawarkan tugas rangkaian atau sistem.", "tone": "bad", "icon": "bi-x-circle", "placement_id": ', @a6, ', "logbook_id": ', 'null', '}'), NULL, '2026-12-11 10:30:00', '2026-12-11 10:30:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u1, CONCAT('{"title": "Komen baharu pada logbook", "message": "Minggu 9 telah disahkan", "note": "Huraian aktiviti jelas dan lengkap.", "tone": "info", "icon": "bi-chat-left-text", "placement_id": ', @a2, ', "logbook_id": ', (SELECT `id` FROM `logbooks` WHERE `placement_id` = @a2 AND `week_no` = 9), '}'), NULL, '2026-12-07 02:15:00', '2026-12-07 02:15:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u2, CONCAT('{"title": "Komen baharu pada logbook", "message": "Minggu 9 telah disahkan", "note": "Huraian aktiviti jelas dan lengkap.", "tone": "info", "icon": "bi-chat-left-text", "placement_id": ', @a3, ', "logbook_id": ', (SELECT `id` FROM `logbooks` WHERE `placement_id` = @a3 AND `week_no` = 9), '}'), NULL, '2026-12-07 02:15:00', '2026-12-07 02:15:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u3, CONCAT('{"title": "Komen baharu pada logbook", "message": "Minggu 9 telah disahkan", "note": "Huraian aktiviti jelas dan lengkap.", "tone": "info", "icon": "bi-chat-left-text", "placement_id": ', @a4, ', "logbook_id": ', (SELECT `id` FROM `logbooks` WHERE `placement_id` = @a4 AND `week_no` = 9), '}'), NULL, '2026-12-07 02:15:00', '2026-12-07 02:15:00');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
  (UUID(), 'App\\Notifications\\StudentAlert', 'App\\Models\\User', @u6, CONCAT('{"title": "Logbook disahkan", "message": "Minggu 24 telah disahkan", "note": null, "tone": "ok", "icon": "bi-journal-check", "placement_id": ', @a1, ', "logbook_id": ', (SELECT `id` FROM `logbooks` WHERE `placement_id` = @a1 AND `week_no` = 24), '}'), '2026-08-18 10:30:00', '2026-08-17 02:15:00', '2026-08-17 02:15:00');

COMMIT;

-- Semakan: jika berjaya, jadual kiraan akan keluar
SELECT 'Pengguna demo' AS `Data`, COUNT(*) AS `Jumlah` FROM `users` WHERE `email` LIKE '%@demo.test'
UNION ALL SELECT 'Permohonan demo', COUNT(*) FROM `placements` p JOIN `students` s ON s.id = p.student_id JOIN `users` u ON u.id = s.user_id WHERE u.email LIKE '%@demo.test'
UNION ALL SELECT 'Logbook demo', COUNT(*) FROM `logbooks` l JOIN `placements` p ON p.id = l.placement_id JOIN `students` s ON s.id = p.student_id JOIN `users` u ON u.id = s.user_id WHERE u.email LIKE '%@demo.test';
