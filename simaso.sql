-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 24, 2021 at 09:32 AM
-- Server version: 5.7.31
-- PHP Version: 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simaso`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `nama_lengkap`, `email`, `no_hp`, `jabatan`, `created_at`, `updated_at`) VALUES
(1, 'Brianalviano2002', 'Brian Alviano Putra', 'brianalvianoputra2002@gmail.com', '08113420023', 'Tata Usaha', '2021-09-19 23:51:56', '2021-09-20 01:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelompok` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `jenis`, `nama_kelompok`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Kelompok A (Umum)', '2021-09-20 00:23:37', '2021-09-20 00:23:37'),
(2, 'B', 'Kelompok B (Umum)', '2021-09-20 00:24:00', '2021-09-20 00:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `classmates`
--

DROP TABLE IF EXISTS `classmates`;
CREATE TABLE IF NOT EXISTS `classmates` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_kelas` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classmates`
--

INSERT INTO `classmates` (`id`, `kode_kelas`, `room_id`, `nama_kelas`, `created_at`, `updated_at`) VALUES
(4, 'A.2', 1, '2 A', '2021-09-22 23:46:52', '2021-09-22 23:46:52'),
(3, 'I.A', 1, '1 A', '2021-09-17 19:34:35', '2021-09-17 19:34:35');

-- --------------------------------------------------------

--
-- Table structure for table `competences`
--

DROP TABLE IF EXISTS `competences`;
CREATE TABLE IF NOT EXISTS `competences` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conferences`
--

DROP TABLE IF EXISTS `conferences`;
CREATE TABLE IF NOT EXISTS `conferences` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `detail_timeline_id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `curricula`
--

DROP TABLE IF EXISTS `curricula`;
CREATE TABLE IF NOT EXISTS `curricula` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_curriculum` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `curricula`
--

INSERT INTO `curricula` (`id`, `name_curriculum`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Kurikulum 2016', 'Ya', '2021-09-20 01:26:02', '2021-09-20 01:26:02'),
(3, 'Kurikulum 2013', 'Tidak', '2021-09-20 01:25:54', '2021-09-20 01:25:54'),
(5, 'Kurikulum 2017', 'Ya', '2021-09-20 03:28:09', '2021-09-20 03:28:09');

-- --------------------------------------------------------

--
-- Table structure for table `detail_journals`
--

DROP TABLE IF EXISTS `detail_journals`;
CREATE TABLE IF NOT EXISTS `detail_journals` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tanggal` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `materi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail_timetable_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_timetables`
--

DROP TABLE IF EXISTS `detail_timetables`;
CREATE TABLE IF NOT EXISTS `detail_timetables` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `timetable_id` bigint(20) UNSIGNED NOT NULL,
  `mulai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `selesai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `hari` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_timetables`
--

INSERT INTO `detail_timetables` (`id`, `timetable_id`, `mulai`, `selesai`, `teacher_id`, `subject_id`, `hari`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '08:00', '09:00', 2, 1, 'Senin', 'Aktif', '2021-09-22 02:04:31', '2021-09-23 02:53:46'),
(2, 2, '10:30', '03:05', 1, 1, 'Senin', 'Aktif', '2021-09-22 23:46:15', '2021-09-22 23:46:15');

-- --------------------------------------------------------

--
-- Table structure for table `discussions`
--

DROP TABLE IF EXISTS `discussions`;
CREATE TABLE IF NOT EXISTS `discussions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `detail_timetable_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_topic` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `discussions`
--

INSERT INTO `discussions` (`id`, `detail_timetable_id`, `teacher_id`, `judul`, `isi_topic`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'qw', 'dasdasd', '2021-09-24 02:30:48', '2021-09-24 02:31:18');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `friends`
--

DROP TABLE IF EXISTS `friends`;
CREATE TABLE IF NOT EXISTS `friends` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `penilaian_teman` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `friends`
--

INSERT INTO `friends` (`id`, `penilaian_teman`, `created_at`, `updated_at`) VALUES
(1, 'Bagaimana kenyamanan anda tehadap teman di sekolah ini ?', '2021-09-23 01:57:26', '2021-09-23 01:58:32');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
CREATE TABLE IF NOT EXISTS `grades` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `dari` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sampai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `dari`, `sampai`, `nilai`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, '0', '49', 'E', 'Kurang', '2021-09-23 02:27:05', '2021-09-23 02:27:05'),
(2, '50', '69', 'C', 'Cukup', '2021-09-23 02:27:20', '2021-09-23 02:27:48'),
(3, '70', '84', 'B', 'Baik', '2021-09-23 02:27:41', '2021-09-23 02:27:41'),
(4, '85', '100', 'A', 'Sangat Baik', '2021-09-23 02:27:58', '2021-09-23 02:27:58');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE IF NOT EXISTS `groups` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_group` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name_group`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'IV/a', 'Golongan IV/a', '2021-09-07 00:54:16', '2021-09-07 00:54:31');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

DROP TABLE IF EXISTS `headmasters`;
CREATE TABLE IF NOT EXISTS `headmasters` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `gambar` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NIP` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NIK` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nikah` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lulusan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agama` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `staffing_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `gambar`, `NIP`, `email`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `no_hp`, `NIK`, `nikah`, `lulusan`, `agama`, `alamat`, `staffing_id`, `created_at`, `updated_at`) VALUES
(1, '', '19620905198703100', 'Totiyono832@gmail.com', 'Totiyono Nugroho', 'Surabaya', '1996-07-20', 'laki', '08113420023', '3578040803020001', 'belum', 'SI Teknik Informatika', 'islam', 'Jl Bratang 1h No 23 Suraya', 1, NULL, '2021-09-22 02:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `journals`
--

DROP TABLE IF EXISTS `journals`;
CREATE TABLE IF NOT EXISTS `journals` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `detail_timetable_id` bigint(20) UNSIGNED NOT NULL,
  `hari` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `materi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

DROP TABLE IF EXISTS `majors`;
CREATE TABLE IF NOT EXISTS `majors` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_jurusan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jurusan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang_keahlian` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kompentensi_umum` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kompentensi_khusus` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pejabat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `kode_jurusan`, `nama_jurusan`, `bidang_keahlian`, `kompentensi_umum`, `kompentensi_khusus`, `pejabat`, `jabatan`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(2, 'MIPA', 'Ilmu Pengetahuan Alam', 'Biologi, Fisika, kimia', 'Menguasai Semua Bidang Keahlian', 'Menguasai Semua Bidang Biologi', 'Hasan Bin Mail', 'Ketua Jurusan', '-', 'Ya', '2021-09-10 21:10:32', '2021-09-10 21:10:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2021_08_24_155219_create_school_identities_table', 2),
(5, '2021_09_02_060842_create_curricula_table', 3),
(6, '2021_09_03_033734_create_years_table', 4),
(7, '2021_09_03_060613_create_towers_table', 5),
(12, '2021_09_04_061945_create_rooms_table', 6),
(13, '2021_09_07_074759_create_groups_table', 7),
(20, '2021_09_07_081054_create_majors_table', 10),
(15, '2021_09_08_070856_create_ptks_table', 8),
(16, '2021_09_08_072400_create_risets_table', 9),
(21, '2021_09_11_052521_create_classmates_table', 11),
(24, '2021_09_18_023855_create_staffings_table', 12),
(25, '2021_09_18_033952_create_students_table', 13),
(27, '2021_09_18_052419_create_teachers_table', 14),
(28, '2021_09_18_065409_create_headmasters_table', 15),
(29, '2021_09_20_062906_create_admins_table', 16),
(30, '2021_09_20_071647_create_categories_table', 17),
(50, '2021_09_20_072525_create_subjects_table', 18),
(51, '2021_09_21_064540_create_timetables_table', 18),
(52, '2021_09_21_071502_create_detail_timetables_table', 18),
(55, '2021_09_22_091919_create_tasks_table', 19),
(56, '2021_09_23_084330_create_competences_table', 20),
(57, '2021_09_23_084453_create_selves_table', 20),
(58, '2021_09_23_084513_create_friends_table', 20),
(59, '2021_09_23_085132_create_myselves_table', 21),
(61, '2021_09_23_090150_create_grades_table', 22),
(67, '2021_09_24_035024_create_teacher_absences_table', 23),
(68, '2021_09_24_035517_create_student_absences_table', 23),
(69, '2021_09_24_081724_create_conferences_table', 23),
(72, '2021_09_24_083535_create_journals_table', 24),
(73, '2021_09_24_084809_create_detail_journals_table', 24),
(76, '2021_09_24_091150_create_discussions_table', 25);

-- --------------------------------------------------------

--
-- Table structure for table `myselves`
--

DROP TABLE IF EXISTS `myselves`;
CREATE TABLE IF NOT EXISTS `myselves` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `penilaian_diri` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ptks`
--

DROP TABLE IF EXISTS `ptks`;
CREATE TABLE IF NOT EXISTS `ptks` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_PTK` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `risets`
--

DROP TABLE IF EXISTS `risets`;
CREATE TABLE IF NOT EXISTS `risets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_ptk` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tower_id` bigint(20) UNSIGNED NOT NULL,
  `name_room` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas_belajar` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas_ujian` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `kode`, `tower_id`, `name_room`, `kapasitas_belajar`, `kapasitas_ujian`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'R002', 3, 'A.2', '40 Orang', '35 Orang', '-', 'Ya', '2021-09-04 00:25:36', '2021-09-04 01:43:44');

-- --------------------------------------------------------

--
-- Table structure for table `school_identities`
--

DROP TABLE IF EXISTS `school_identities`;
CREATE TABLE IF NOT EXISTS `school_identities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `school_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `npsn` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nss` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `school_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_pos` int(11) NOT NULL,
  `no_telp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelurahan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kecamatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kabupaten_kota` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `school_identities`
--

INSERT INTO `school_identities` (`id`, `school_name`, `npsn`, `nss`, `school_address`, `kode_pos`, `no_telp`, `kelurahan`, `kecamatan`, `kabupaten_kota`, `provinsi`, `website`, `email`, `created_at`, `updated_at`) VALUES
(1, 'SDN Ngagel Rejo IXs', '20533224', '4232322', 'Jl. Bratang Wetan 1 No. 16 Surabaya', 60245, '0811342002', 'Ngagel Rejo', 'Wonokromo', 'Surabaya', 'Jawa Timur', 'http://www.kesekolah.com/direktori/cari/sdn-ngagel-rejo-9.html', 'sdnngagelrejoix@gmail.com', NULL, '2021-09-23 02:00:58');

-- --------------------------------------------------------

--
-- Table structure for table `selves`
--

DROP TABLE IF EXISTS `selves`;
CREATE TABLE IF NOT EXISTS `selves` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `penilaian_diri` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staffings`
--

DROP TABLE IF EXISTS `staffings`;
CREATE TABLE IF NOT EXISTS `staffings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `status_kepegawaian` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staffings`
--

INSERT INTO `staffings` (`id`, `status_kepegawaian`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Pegawai Negeri Sipil(PNS)', '-', '2021-09-17 23:05:35', '2021-09-17 23:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `NISN` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agama` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `NISN`, `email`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `alamat`, `created_at`, `updated_at`) VALUES
(8, '0021815428', 'bratang1h@gmail.com', 'Totiyono Nugroho', 'Surabaya', '2002-03-08', 'laki', 'islam', 'Jl Bratang 1h No 23', '2021-09-20 01:33:39', '2021-09-20 01:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `student_absences`
--

DROP TABLE IF EXISTS `student_absences`;
CREATE TABLE IF NOT EXISTS `student_absences` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `curriculum_id` bigint(20) UNSIGNED NOT NULL,
  `kode_pelajaran` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mapel` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `curriculum_id`, `kode_pelajaran`, `nama_mapel`, `category_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'MAT', 'Matematika', 1, 'Ya', '2021-09-22 01:59:41', '2021-09-22 01:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_tugas` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `selesai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `detail_timetable_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `kategori`, `nama_tugas`, `file`, `mulai`, `selesai`, `keterangan`, `teacher_id`, `detail_timetable_id`, `created_at`, `updated_at`) VALUES
(2, 'Bahan', 's', 'C:\\Users\\Totiyono\\AppData\\Local\\Temp\\phpAF5A.tmp', '2021-09-22', '2021-10-01', 's', 1, 1, '2021-09-23 00:29:46', '2021-09-23 00:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `NIP` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nikah` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lulusan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agama` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `staffing_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `NIP`, `email`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `nikah`, `lulusan`, `agama`, `alamat`, `staffing_id`, `created_at`, `updated_at`) VALUES
(1, '0035566465561', 'bratang1h@gmail.com', 'Andika', 'Surabaya', '2002-03-08', 'laki', 'sudah', 'Rekayasa Perangkat Lunas', 'islam', 'Jl Bratang 1H No 23 Surabaya', 1, '2021-09-17 23:38:58', '2021-09-23 02:52:28'),
(2, '3123212', 'namangupta.397d@gmail.com', 'Rizky', 'Surabaya', '2021-12-31', 'laki', 'belum', 'S1 Teknik Informatika', 'islam', 'Surabaya', 1, '2021-09-23 02:53:35', '2021-09-23 02:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_absences`
--

DROP TABLE IF EXISTS `teacher_absences`;
CREATE TABLE IF NOT EXISTS `teacher_absences` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `detail_timetable_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `kehadiran` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timetables`
--

DROP TABLE IF EXISTS `timetables`;
CREATE TABLE IF NOT EXISTS `timetables` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `year_id` bigint(20) UNSIGNED NOT NULL,
  `classmate_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timetables`
--

INSERT INTO `timetables` (`id`, `year_id`, `classmate_id`, `room_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'Ya', '2021-09-22 02:01:08', '2021-09-22 02:01:08'),
(2, 2, 4, 1, 'Ya', '2021-09-22 23:45:51', '2021-09-22 23:52:39');

-- --------------------------------------------------------

--
-- Table structure for table `towers`
--

DROP TABLE IF EXISTS `towers`;
CREATE TABLE IF NOT EXISTS `towers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_tower` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lantai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panjang` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tinggi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lebar` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `towers`
--

INSERT INTO `towers` (`id`, `kode`, `name_tower`, `lantai`, `panjang`, `tinggi`, `lebar`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(3, 'G001', 'Gedung A', '2 Lantai', '100 Meter', '50 Meter', '50 Meter', '-', 'Ya', '2021-09-04 00:26:19', '2021-09-04 00:26:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','siswa','guru','wali_murid','kepala_sekolah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin@gmail.com', 'admin', NULL, '$2y$10$E5Aoa2Y/vNxbOcg8N7lTD.3r4OzLHJtLfqetiNB574ME0owxUWxgy', NULL, NULL, NULL),
(2, 'Totiyono Nugroho', '0035566465561', 'bratang1h@gmail.com', 'kepala_sekolah', NULL, '$2y$10$ouebRjQAQ8hFc5ERQmY2CO4Yqyd0BiXx6GduIlUNkRo7csoacZ8By', NULL, '2021-09-17 23:38:58', '2021-09-17 23:38:58'),
(3, 'Totiyono Nugroho', 'Totiyono83', 'totiyono832@gmail.com', 'admin', NULL, '$2y$10$wQE2jR8F5vZizP.jHT0jCu/ozHziRSVnzc09eLtuH47AWMlBr/nry', NULL, '2021-09-19 23:51:56', '2021-09-19 23:51:56'),
(4, 'Totiyono Nugroho', '0021815428', 'Totiyono83@gmail.com', 'siswa', NULL, '$2y$10$fWp5BaehVX21IPOyiwhMWe2NZ1f49vUE29TwV5NBI4j6ip9J8ftsu', NULL, '2021-09-20 01:34:25', '2021-09-20 01:34:25'),
(5, 'Rizky', '3123212', 'namangupta.397d@gmail.com', 'guru', NULL, '$2y$10$2yPs838kFcZBptyrP0.0O.24yiVmXb3BiItLMjJZn4AwPrWotC.82', NULL, '2021-09-23 02:53:35', '2021-09-23 02:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `years`
--

DROP TABLE IF EXISTS `years`;
CREATE TABLE IF NOT EXISTS `years` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `years`
--

INSERT INTO `years` (`id`, `kode`, `name_year`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'T0001', 'Semester Ganjil 2021/2022', '2021/2022', 'Tidak', '2021-09-02 22:51:23', '2021-09-03 00:40:46'),
(2, 'T0002', 'Semester Genap 2021/2022', '2021/2022', 'Ya', '2021-09-02 22:53:11', '2021-09-02 22:53:11');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
