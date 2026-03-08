-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 07, 2026 at 10:25 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `magang`
--

-- --------------------------------------------------------

--
-- Table structure for table `aspek_penilaians`
--

CREATE TABLE `aspek_penilaians` (
  `id` bigint UNSIGNED NOT NULL,
  `tipe_penilai` enum('mitra','dosen') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mitra',
  `nama_aspek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `bobot` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bimbingans`
--

CREATE TABLE `bimbingans` (
  `id` bigint UNSIGNED NOT NULL,
  `mahasiswa_nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosen_id` bigint UNSIGNED NOT NULL,
  `status` enum('aktif','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `supervisor_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bimbingans`
--

INSERT INTO `bimbingans` (`id`, `mahasiswa_nim`, `dosen_id`, `status`, `created_at`, `updated_at`, `supervisor_id`) VALUES
(1, '2023010001', 2, 'aktif', '2026-03-04 02:55:54', '2026-03-06 20:12:59', 19),
(2, '2023010002', 2, 'aktif', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL),
(3, '2023020001', 3, 'aktif', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL),
(4, '2023020002', 3, 'aktif', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL),
(5, '2023030001', 4, 'aktif', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL),
(6, '2023010004', 2, 'selesai', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL),
(7, '2023010005', 4, 'aktif', '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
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
-- Table structure for table `lamarans`
--

CREATE TABLE `lamarans` (
  `id` bigint UNSIGNED NOT NULL,
  `mahasiswa_nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lowongan_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lamarans`
--

INSERT INTO `lamarans` (`id`, `mahasiswa_nim`, `lowongan_id`, `status`, `created_at`, `updated_at`) VALUES
(1, '2023010001', 1, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(2, '2023010002', 1, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(3, '2023020001', 5, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(4, '2023020002', 3, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(5, '2023010003', 4, 'pending', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(6, '2023030001', 2, 'ditolak', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(7, '2023030001', 5, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(8, '2023010004', 1, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(9, '2023020003', 4, 'pending', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(10, '2023030002', 6, 'pending', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(11, '2023010005', 3, 'diterima', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(12, '2023020001', 8, 'diterima', '2026-03-04 03:40:27', '2026-03-04 03:40:27'),
(13, '2023010003', 7, 'pending', '2026-03-04 03:40:27', '2026-03-04 03:40:27'),
(14, '2023030001', 8, 'diterima', '2026-03-04 03:40:27', '2026-03-04 03:40:27'),
(15, '2023020003', 7, 'pending', '2026-03-04 03:40:27', '2026-03-04 03:40:27'),
(16, '2023030002', 9, 'pending', '2026-03-04 03:40:27', '2026-03-04 03:40:27');

-- --------------------------------------------------------

--
-- Table structure for table `logbooks`
--

CREATE TABLE `logbooks` (
  `id` bigint UNSIGNED NOT NULL,
  `mahasiswa_nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `aktivitas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `komentar_supervisor` text COLLATE utf8mb4_unicode_ci,
  `bukti_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logbooks`
--

INSERT INTO `logbooks` (`id`, `mahasiswa_nim`, `tanggal`, `aktivitas`, `komentar_supervisor`, `bukti_path`, `status`, `created_at`, `updated_at`) VALUES
(1, '2023010001', '2026-02-17', 'Orientasi dan pengenalan lingkungan kerja. Bertemu dengan tim backend dan mendapatkan akses ke repository kode.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(2, '2023010001', '2026-02-18', 'Setup development environment (Docker, Laravel, PostgreSQL). Membaca dokumentasi API yang sudah ada.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(3, '2023010001', '2026-02-19', 'Mengerjakan task pertama: membuat endpoint API untuk modul notifikasi. Berhasil menyelesaikan CRUD dasar.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(4, '2023010001', '2026-02-20', 'Code review dari senior developer. Melakukan perbaikan berdasarkan feedback terkait naming convention dan error handling.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(5, '2023010001', '2026-02-21', 'Menulis unit test untuk endpoint notifikasi. Belajar menggunakan PHPUnit dan database factory.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-07 03:09:19'),
(6, '2023010002', '2026-02-17', 'Orientasi bersama tim. Mendapat penjelasan tentang arsitektur microservice yang digunakan perusahaan.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(7, '2023010002', '2026-02-18', 'Mempelajari codebase authentication service. Membuat catatan tentang flow OAuth2 yang diimplementasikan.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(8, '2023010002', '2026-02-19', 'Mengerjakan bug fix pada validasi token refresh. Berhasil menyelesaikan dan membuat PR.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(9, '2023010002', '2026-02-20', 'PR diapprove dan di-merge. Mulai mengerjakan fitur rate limiting pada API gateway.', NULL, NULL, 'pending', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(10, '2023020001', '2026-02-24', 'Pengenalan tools analisis data: Python, Jupyter Notebook, dan Metabase. Setup environment lokal.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(11, '2023020001', '2026-02-25', 'Belajar query SQL kompleks untuk mengekstrak data penjualan. Membuat visualisasi awal menggunakan Metabase.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(12, '2023020001', '2026-02-26', 'Membuat dashboard sederhana untuk monitoring KPI harian. Presentasi hasil ke supervisor.', NULL, NULL, 'pending', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(13, '2023020002', '2026-02-24', 'Berkenalan dengan tim desain. Mempelajari design system dan brand guideline perusahaan.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(14, '2023020002', '2026-02-25', 'Melakukan user research untuk redesign halaman landing page. Mewawancarai 5 pengguna.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(15, '2023020002', '2026-02-26', 'Membuat wireframe dan mockup berdasarkan hasil research. Review bersama Lead Designer.', NULL, NULL, 'rejected', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(16, '2023010004', '2025-12-01', 'Hari terakhir magang. Presentasi akhir proyek API gateway yang telah selesai dikerjakan selama 6 bulan.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(17, '2023010004', '2025-12-02', 'Melakukan knowledge transfer ke tim. Menulis dokumentasi lengkap untuk proyek yang dikerjakan.', NULL, NULL, 'approved', '2026-03-04 02:55:54', '2026-03-04 02:55:54');

-- --------------------------------------------------------

--
-- Table structure for table `lowongans`
--

CREATE TABLE `lowongans` (
  `id` bigint UNSIGNED NOT NULL,
  `mitra_id` bigint UNSIGNED NOT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuota` int NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kerja` enum('WFO','WFH','Hybrid') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('magang','kerja') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'magang',
  `status` enum('pending','buka','tutup') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lowongans`
--

INSERT INTO `lowongans` (`id`, `mitra_id`, `posisi`, `deskripsi`, `kuota`, `lokasi`, `tipe_kerja`, `kategori`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Backend Developer Intern', 'Bergabung dengan tim backend untuk mengembangkan API menggunakan Laravel dan PostgreSQL. Akan terlibat dalam pengembangan fitur baru, code review, dan unit testing.', 3, 'Jakarta Selatan', 'Hybrid', 'kerja', 'buka', '2026-03-04 02:55:54', '2026-03-04 03:53:18'),
(2, 1, 'DevOps Engineer Intern', 'Membantu tim DevOps dalam mengelola infrastruktur cloud (AWS/GCP), CI/CD pipeline, dan monitoring sistem produksi.', 1, 'Jakarta Selatan', 'WFO', 'magang', 'buka', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(3, 2, 'UI/UX Designer Intern', 'Merancang antarmuka pengguna untuk proyek web dan mobile. Menggunakan Figma, melakukan user research, dan membuat prototype interaktif.', 2, 'Bandung', 'WFH', 'kerja', 'buka', '2026-03-04 02:55:54', '2026-03-04 03:53:18'),
(4, 2, 'Frontend Developer Intern', 'Mengembangkan antarmuka web menggunakan React.js/Next.js. Kolaborasi dengan tim desain untuk implementasi pixel-perfect UI.', 2, 'Bandung', 'Hybrid', 'magang', 'buka', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(5, 3, 'Data Analyst Intern', 'Melakukan analisis data menggunakan Python, SQL, dan tools visualisasi (Metabase/Tableau). Membuat laporan insight untuk stakeholder.', 2, 'Jakarta Selatan', 'WFO', 'kerja', 'buka', '2026-03-04 02:55:54', '2026-03-04 03:53:18'),
(6, 4, 'IT Support Intern', 'Memberikan dukungan teknis untuk infrastruktur IT perusahaan, termasuk jaringan, server, dan perangkat pengguna.', 1, 'Surabaya', 'WFO', 'magang', 'tutup', '2026-03-04 02:55:54', '2026-03-04 02:55:54'),
(7, 2, 'Frontend Developer (Full-time)', 'Mengembangkan antarmuka web menggunakan React.js/Next.js. Kolaborasi dengan tim desain untuk implementasi pixel-perfect UI.', 2, 'Bandung', 'Hybrid', 'kerja', 'buka', '2026-03-04 03:40:27', '2026-03-04 03:53:18'),
(8, 3, 'Senior Data Analyst', 'Melakukan analisis data menggunakan Python, SQL, dan tools visualisasi (Metabase/Tableau). Membuat laporan insight untuk stakeholder.', 2, 'Jakarta Selatan', 'WFO', 'magang', 'buka', '2026-03-04 03:40:27', '2026-03-04 03:40:27'),
(9, 4, 'IT Support Specialist', 'Memberikan dukungan teknis untuk infrastruktur IT perusahaan, termasuk jaringan, server, dan perangkat pengguna.', 1, 'Surabaya', 'WFO', 'kerja', 'tutup', '2026-03-04 03:40:27', '2026-03-04 03:53:18');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `user_id` bigint UNSIGNED NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `semester` int NOT NULL,
  `cv_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `portofolio_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_validated` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat_domisili` text COLLATE utf8mb4_unicode_ci,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tentang_saya` text COLLATE utf8mb4_unicode_ci,
  `keterampilan` json DEFAULT NULL,
  `pengalaman_kerja` json DEFAULT NULL,
  `pendidikan_formal` json DEFAULT NULL,
  `sertifikasi` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswas`
--

INSERT INTO `mahasiswas` (`user_id`, `nim`, `prodi`, `ipk`, `semester`, `cv_path`, `portofolio_path`, `is_validated`, `created_at`, `updated_at`, `tempat_lahir`, `tanggal_lahir`, `alamat_domisili`, `no_telp`, `linkedin_url`, `github_url`, `website_url`, `tentang_saya`, `keterampilan`, `pengalaman_kerja`, `pendidikan_formal`, `sertifikasi`) VALUES
(9, '2023010001', 'Teknik Informatika', '3.75', 6, NULL, NULL, 1, '2026-03-04 02:55:50', '2026-03-04 02:55:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, '2023010002', 'Teknik Informatika', '3.82', 6, NULL, NULL, 1, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, '2023010003', 'Teknik Informatika', '3.20', 4, NULL, NULL, 1, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, '2023010004', 'Teknik Informatika', '3.50', 8, NULL, NULL, 1, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, '2023010005', 'Teknik Informatika', '3.72', 6, NULL, NULL, 1, '2026-03-04 02:55:54', '2026-03-04 02:55:54', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, '2023020001', 'Sistem Informasi', '3.45', 6, NULL, NULL, 1, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, '2023020002', 'Sistem Informasi', '3.91', 6, NULL, NULL, 1, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, '2023020003', 'Sistem Informasi', '3.88', 6, NULL, NULL, 1, '2026-03-04 02:55:53', '2026-03-04 02:55:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, '2023030001', 'Teknik Komputer', '3.65', 6, NULL, NULL, 1, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, '2023030002', 'Teknik Komputer', '3.10', 4, NULL, NULL, 1, '2026-03-04 02:55:53', '2026-03-04 02:55:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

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
(4, '2026_03_03_094618_create_permission_tables', 1),
(5, '2026_03_03_094855_create_mahasiswas_table', 1),
(6, '2026_03_03_094857_create_mitras_table', 1),
(7, '2026_03_03_094859_create_lowongans_table', 1),
(8, '2026_03_03_094901_create_lamarans_table', 1),
(9, '2026_03_03_094903_create_bimbingans_table', 1),
(10, '2026_03_03_094905_create_logbooks_table', 1),
(11, '2026_03_03_094907_create_penilaians_table', 1),
(12, '2026_03_03_130845_add_pic_to_mitras_table', 1),
(13, '2026_03_04_071638_add_cv_fields_to_mahasiswas_table', 1),
(14, '2026_03_04_102405_create_testimonials_table', 2),
(15, '2026_03_04_103923_add_kategori_to_lowongans_table', 3),
(16, '2026_03_05_021821_create_web_settings_table', 4),
(17, '2026_03_05_023351_add_page_and_section_to_web_settings_table', 5),
(18, '2026_03_06_103819_add_mitra_id_to_users_table', 6),
(19, '2026_03_06_104504_add_pending_status_to_lowongans_table', 7),
(20, '2026_03_07_030525_add_supervisor_id_to_bimbingans_table', 8),
(21, '2026_03_07_093750_add_komentar_supervisor_to_logbooks_table', 9),
(22, '2026_03_07_101701_create_aspek_penilaians_table', 10),
(23, '2026_03_07_101702_add_detail_penilaian_to_penilaians_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `mitras`
--

CREATE TABLE `mitras` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang_usaha` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mitras`
--

INSERT INTO `mitras` (`id`, `user_id`, `nama_perusahaan`, `nama_pic`, `jabatan_pic`, `email_pic`, `telepon_pic`, `website`, `bidang_usaha`, `deskripsi`, `alamat`, `is_verified`, `created_at`, `updated_at`) VALUES
(1, 5, 'PT Teknologi Nusantara', 'Rina Marlina', 'HR Manager', 'rina@teknusantara.co.id', '081234567890', 'https://teknusantara.co.id', 'Teknologi Informasi', 'Perusahaan teknologi yang bergerak di bidang pengembangan software enterprise dan solusi digital untuk industri.', 'Jl. Sudirman No. 45, Jakarta Selatan, DKI Jakarta 12190', 1, '2026-03-04 02:55:49', '2026-03-04 02:55:49'),
(2, 6, 'CV Kreatif Digital', 'Dimas Prasetyo', 'CEO', 'dimas@kreatifdigital.id', '082345678901', 'https://kreatifdigital.id', 'Digital Agency', 'Agensi digital yang fokus pada pembuatan website, aplikasi mobile, dan strategi pemasaran digital.', 'Jl. Braga No. 12, Bandung, Jawa Barat 40111', 1, '2026-03-04 02:55:49', '2026-03-04 02:55:49'),
(3, 7, 'PT Data Cerdas Indonesia', 'Anisa Rahma', 'Head of Talent', 'anisa@datacerdas.com', '083456789012', 'https://datacerdas.com', 'Data Analytics & AI', 'Perusahaan yang menyediakan layanan analisis data, machine learning, dan kecerdasan buatan untuk berbagai sektor.', 'Jl. Gatot Subroto Kav. 72, Jakarta Selatan, DKI Jakarta 12780', 1, '2026-03-04 02:55:49', '2026-03-04 02:55:49'),
(4, 8, 'PT Infrastruktur Maju', 'Herman Tanjung', 'General Manager', 'herman@inframaju.co.id', '084567890123', NULL, 'Konstruksi & Infrastruktur', 'Perusahaan konstruksi dan infrastruktur yang menangani proyek pembangunan jalan, jembatan, dan gedung perkantoran.', 'Jl. Ahmad Yani No. 88, Surabaya, Jawa Timur 60234', 0, '2026-03-04 02:55:50', '2026-03-04 02:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 8),
(4, 'App\\Models\\User', 9),
(4, 'App\\Models\\User', 10),
(4, 'App\\Models\\User', 11),
(4, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 13),
(4, 'App\\Models\\User', 14),
(4, 'App\\Models\\User', 15),
(4, 'App\\Models\\User', 16),
(4, 'App\\Models\\User', 17),
(4, 'App\\Models\\User', 18),
(6, 'App\\Models\\User', 19),
(5, 'App\\Models\\User', 20);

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
-- Table structure for table `penilaians`
--

CREATE TABLE `penilaians` (
  `id` bigint UNSIGNED NOT NULL,
  `mahasiswa_nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_mitra` decimal(5,2) DEFAULT NULL,
  `detail_nilai_mitra` json DEFAULT NULL,
  `nilai_dosen` decimal(5,2) DEFAULT NULL,
  `detail_nilai_dosen` json DEFAULT NULL,
  `nilai_akhir` decimal(5,2) DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penilaians`
--

INSERT INTO `penilaians` (`id`, `mahasiswa_nim`, `nilai_mitra`, `detail_nilai_mitra`, `nilai_dosen`, `detail_nilai_dosen`, `nilai_akhir`, `file_path`, `created_at`, `updated_at`) VALUES
(1, '2023010004', '85.50', NULL, '88.00', NULL, '86.75', NULL, '2026-03-04 02:55:54', '2026-03-04 02:55:54');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin_kampus', 'web', '2026-03-04 02:55:47', '2026-03-04 02:55:47'),
(2, 'admin_prodi', 'web', '2026-03-04 02:55:47', '2026-03-04 02:55:47'),
(3, 'dosen_pembimbing', 'web', '2026-03-04 02:55:47', '2026-03-04 02:55:47'),
(4, 'mahasiswa', 'web', '2026-03-04 02:55:47', '2026-03-04 02:55:47'),
(5, 'mitra', 'web', '2026-03-04 02:55:47', '2026-03-04 02:55:47'),
(6, 'supervisor_mitra', 'web', '2026-03-06 03:39:07', '2026-03-06 03:39:07');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perusahaan_magang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kutipan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `angkatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `nama`, `nim`, `perusahaan_magang`, `posisi`, `kutipan`, `foto_path`, `angkatan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Aditya Wijaya', '21010001', 'PT. Telkom Indonesia', 'Software Engineer Intern', 'Pengalaman magang di Telkom melalui Pusat Karir sangat luar biasa. Saya belajar banyak teknologi baru dan budaya kerja profesional.', NULL, '2021', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01'),
(2, 'Siti Aminah', '21010045', 'Gojek (Goto Group)', 'Product Management Intern', 'Sistem lamarannya sangat memudahkan mahasiswa. Saya berhasil mendapatkan posisi impian saya berkat bimbingan dari Pusat Karir.', NULL, '2021', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01'),
(3, 'Budi Setiawan', '20010012', 'PT. Bank Central Asia Tbk.', 'Data Analyst Intern', 'Banyak pilihan lowongan dari mitra-mitra besar. Proses konversi SKS magang juga dibantu sepenuhnya oleh tim Pusat Karir.', NULL, '2020', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01'),
(4, 'Rina Putri', '21010089', 'Tokopedia', 'UI/UX Design Intern', 'Sangat merekomendasikan portal ini untuk teman-teman yang mencari tempat magang berkualitas. Informasinya selalu update.', NULL, '2021', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01'),
(5, 'Dedi Kurniawan', '20010056', 'Traveloka', 'Backend Developer Intern', 'Pusat Karir membantu saya dari persiapan CV hingga simulasi interview. Hasilnya, saya diterima magang di Traveloka!', NULL, '2020', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01'),
(6, 'Lestari Wahyuni', '22010023', 'Shopee Indonesia', 'Marketing Intern', 'Membangun koneksi dengan industri jadi jauh lebih mudah. Terima kasih Global Institute Pusat Karir!', NULL, '2022', 1, '2026-03-04 03:27:01', '2026-03-04 03:27:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `mitra_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `mitra_id`) VALUES
(1, 'Admin Kampus', 'admin@kampus.com', NULL, '$2y$12$NpBBYkHtdWHPZETFdZ9iLulepuQmfOufGqKlmMmMwrdO9ADpy6mFu', NULL, '2026-03-04 02:55:47', '2026-03-04 02:55:47', NULL),
(2, 'Dr. Budi Santoso, M.Kom.', 'budi.santoso@kampus.com', NULL, '$2y$12$S6t7DlI03JmPUVNoqVw1xu8X6Ms3gWKbe591Vup5CWrcll624SgSu', NULL, '2026-03-04 02:55:47', '2026-03-04 02:55:47', NULL),
(3, 'Dr. Siti Nurhaliza, M.T.', 'siti.nurhaliza@kampus.com', NULL, '$2y$12$vRM35rjB0BEGpovcZwlGVuIJEdnsJRemklgR51B7/zHuO13aCcPiq', NULL, '2026-03-04 02:55:48', '2026-03-04 02:55:48', NULL),
(4, 'Prof. Agus Wijaya, Ph.D.', 'agus.wijaya@kampus.com', NULL, '$2y$12$k410HQ/f4F59ZHmxXPQ3Qe4H70b8..WJ9xuv4U1fqjlT992xyrFDS', NULL, '2026-03-04 02:55:48', '2026-03-04 02:55:48', NULL),
(5, 'PT Teknologi Nusantara', 'hr@teknusantara.co.id', NULL, '$2y$12$HkB1JZYaigJmRxdkc4AUj.04OeAajuNT6BxqARk10dHIfBPqxGZKm', NULL, '2026-03-04 02:55:49', '2026-03-04 02:55:49', NULL),
(6, 'CV Kreatif Digital', 'info@kreatifdigital.id', NULL, '$2y$12$DAofUwXwp4PqZWfmeguzX.zH9nWjZkzjxV37qpbGkqEQf3tUAJF66', NULL, '2026-03-04 02:55:49', '2026-03-04 02:55:49', NULL),
(7, 'PT Data Cerdas Indonesia', 'contact@datacerdas.com', NULL, '$2y$12$xgQ8e5V7GNo.0WcGToiwVuic2CCAHM.ekXWM6OjrDpGG.PEj9oTF2', NULL, '2026-03-04 02:55:49', '2026-03-04 02:55:49', NULL),
(8, 'PT Infrastruktur Maju', 'admin@inframaju.co.id', NULL, '$2y$12$8M1l3.U./BmgbSg/egnhAeSQXGvaQPl9LWY2njYMIpd4YWB9ZMcrG', NULL, '2026-03-04 02:55:50', '2026-03-04 02:55:50', NULL),
(9, 'Ahmad Fauzi', 'ahmad.fauzi@student.kampus.com', NULL, '$2y$12$dYLFuTkTCCifXOo6MgLaE.eKXPxmtg5tU9swsI02b9ksuTEkKxwqe', NULL, '2026-03-04 02:55:50', '2026-03-04 02:55:50', NULL),
(10, 'Dewi Anggraeni', 'dewi.anggraeni@student.kampus.com', NULL, '$2y$12$UBedFYQEKA6fVmqH90bTeOFdNCnl7Wzmnb9mirCRVEVJiETNNT6jy', NULL, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL),
(11, 'Rizki Ramadhan', 'rizki.ramadhan@student.kampus.com', NULL, '$2y$12$cD.6Y.VSPLkZAOtXeEdciuQ4cMDd399sovFEVT0eC3RccV58XtCSq', NULL, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL),
(12, 'Putri Ayu Lestari', 'putri.ayu@student.kampus.com', NULL, '$2y$12$zjuJ6F77FxjiidIyQ8E3fOx3/qlgPKRZW/tngkDLvAwq0F.4YeVzO', NULL, '2026-03-04 02:55:51', '2026-03-04 02:55:51', NULL),
(13, 'Muhammad Ilham', 'muhammad.ilham@student.kampus.com', NULL, '$2y$12$RK23cnrqLQDttF5iuGSu1OsavpijSz.NwHMeBg3kebb.2MktwwJ1i', NULL, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL),
(14, 'Sari Indah Permata', 'sari.indah@student.kampus.com', NULL, '$2y$12$Bm2l0vRjf3/54Pww25rRH.ckG227ZzOrGRLGMQkZlDPlawFX.yOy.', NULL, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL),
(15, 'Bayu Aji Pratama', 'bayu.aji@student.kampus.com', NULL, '$2y$12$F0CIgj.ypL9FfmpJ1MONJe/zJGmLC.bJaHQ7fIfaA904IfPRKJGym', NULL, '2026-03-04 02:55:52', '2026-03-04 02:55:52', NULL),
(16, 'Nadia Safitri', 'nadia.safitri@student.kampus.com', NULL, '$2y$12$Yq9meQR1FfCRbqLkKOknC.XPHrvGI82sbUKgCLw6Szurw9J.0HU3.', NULL, '2026-03-04 02:55:53', '2026-03-04 02:55:53', NULL),
(17, 'Fajar Nugroho', 'fajar.nugroho@student.kampus.com', NULL, '$2y$12$YR1mui9GaisM0yXnANaiZOC9Zk7FBoL1FbgKRPEJ7sUIXVKSsXdw2', NULL, '2026-03-04 02:55:53', '2026-03-04 02:55:53', NULL),
(18, 'Aulia Zahra', 'aulia.zahra@student.kampus.com', NULL, '$2y$12$7dUa0DE3ZakHA75rjJzzGe1NuoHpIXzb2.rIqTjeaMJDuVrqmA9WO', NULL, '2026-03-04 02:55:53', '2026-03-04 02:55:53', NULL),
(19, 'Supervisor Rina Marlina', 'supervisor@ptteknologinusantara.com', NULL, '$2y$12$zFpw7csXHxLD8KqtDX/feuL28cpyNV4KZWKlHpDHIIYhthVEQajp2', NULL, '2026-03-06 20:12:59', '2026-03-06 20:12:59', 1),
(20, 'Admin Mitra Test', 'admin@mitra.com', NULL, '$2y$12$FpiTQ0xZiqEVEGNSVAUze.wwQO5Ow8zd/ABuwWN07dJzKx0U49rwC', NULL, '2026-03-06 20:51:02', '2026-03-06 20:51:02', 1);

-- --------------------------------------------------------

--
-- Table structure for table `web_settings`
--

CREATE TABLE `web_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_settings`
--

INSERT INTO `web_settings` (`id`, `key`, `value`, `label`, `type`, `group`, `section`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Global Institute Pusat Karir', 'Nama Website', 'text', 'General', 'Identitas Website', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(2, 'site_logo', '/images/logo-gitb-landscape.png', 'Logo Website', 'image', 'General', 'Branding', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(3, 'footer_text', 'Jembatan strategis mahasiswa meraih karir gemilang di industri masa depan.', 'Teks Footer', 'textarea', 'General', 'Footer', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(4, 'hero_title_line_1', 'Elevate Your', 'Hero Title Line 1', 'text', 'Beranda', 'Hero Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(5, 'hero_title_accent', 'Professional', 'Hero Title Accent', 'text', 'Beranda', 'Hero Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(6, 'hero_title_line_2', 'Journey', 'Hero Title Line 2', 'text', 'Beranda', 'Hero Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(7, 'hero_subtitle', 'Akses peluang magang eksklusif dan lowongan kerja strategis dari mitra industri terkemuka. Persiapkan karirmu bersama Global Institute.', 'Hero Subtitle', 'textarea', 'Beranda', 'Hero Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(8, 'beranda_layanan_label', 'OPTIMALKAN POTENSIMU', 'Label Layanan (Beranda)', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(9, 'beranda_layanan_title', 'Layanan Pusat Karir', 'Judul Layanan (Beranda)', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(10, 'beranda_layanan1_title', 'Penempatan Magang', 'Layanan 1 - Judul', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(11, 'beranda_layanan1_desc', 'Fasilitas eksklusif bagi mahasiswa untuk mendapatkan penempatan magang resmi di perusahaan mitra strategis sesuai kompetensi.', 'Layanan 1 - Deskripsi', 'textarea', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(12, 'beranda_layanan1_cta', 'Daftar Sekarang', 'Layanan 1 - Tombol', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(13, 'beranda_layanan2_title', 'Bimbingan Karir', 'Layanan 2 - Judul', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(14, 'beranda_layanan2_desc', 'Konsultasi personal untuk merancang peta karir masa depan, persiapan interview, dan pengembangan soft skills profesional.', 'Layanan 2 - Deskripsi', 'textarea', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(15, 'beranda_layanan2_cta', 'Konsultasi Gratis', 'Layanan 2 - Tombol', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(16, 'beranda_layanan3_title', 'Review CV & Portofolio', 'Layanan 3 - Judul', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(17, 'beranda_layanan3_desc', 'Bedah CV secara profesional agar lolos seleksi ATS dan pembuatan portofolio digital yang menarik bagi recruiter industri.', 'Layanan 3 - Deskripsi', 'textarea', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(18, 'beranda_layanan3_cta', 'Review Sekarang', 'Layanan 3 - Tombol', 'text', 'Beranda', 'Layanan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(19, 'beranda_mitra_label', 'MITRA INDUSTRI', 'Label Mitra (Beranda)', 'text', 'Beranda', 'Mitra Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(20, 'beranda_mitra_title', 'Dipercaya oleh Global Partners', 'Judul Mitra (Beranda)', 'text', 'Beranda', 'Mitra Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(21, 'beranda_mitra_cta', 'Lihat Seluruh Mitra', 'Tombol Mitra (Beranda)', 'text', 'Beranda', 'Mitra Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(22, 'beranda_lowongan_label', 'TEMUKAN PELUANG', 'Label Lowongan (Beranda)', 'text', 'Beranda', 'Lowongan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(23, 'beranda_lowongan_title', 'Lowongan Magang & Kerja', 'Judul Lowongan (Beranda)', 'text', 'Beranda', 'Lowongan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(24, 'beranda_lowongan_cta', 'Lihat Semua Peluang', 'Tombol Lowongan (Beranda)', 'text', 'Beranda', 'Lowongan Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(25, 'beranda_testimoni_label', 'SUARA ALUMNI & MAHASISWA', 'Label Testimoni (Beranda)', 'text', 'Beranda', 'Testimoni Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(26, 'beranda_testimoni_title', 'Apa Kata Mereka?', 'Judul Testimoni (Beranda)', 'text', 'Beranda', 'Testimoni Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(27, 'beranda_cta_title', 'Siap Memulai Karir Cemerlangmu?', 'Judul CTA (Beranda)', 'text', 'Beranda', 'CTA Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(28, 'beranda_cta_desc', 'Daftarkan dirimu sekarang dan akses ratusan peluang magang di perusahaan impian bersama Global Institute Pusat Karir.', 'Deskripsi CTA (Beranda)', 'textarea', 'Beranda', 'CTA Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(29, 'beranda_cta_btn1_text', 'Daftar Mahasiswa', 'Tombol CTA 1 (Beranda)', 'text', 'Beranda', 'CTA Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(30, 'beranda_cta_btn2_text', 'Portal Mitra', 'Tombol CTA 2 (Beranda)', 'text', 'Beranda', 'CTA Section', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(31, 'contact_address', 'Jl. Aria Santika No. 43, Margasari, Kec. Karawaci, Kota Tangerang, Banten 15114', 'Alamat Kantor', 'textarea', 'Kontak', 'Informasi Kontak', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(32, 'contact_email', 'pusatkarir@global.ac.id', 'Email Resmi', 'text', 'Kontak', 'Informasi Kontak', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(33, 'contact_phone', '(021) 552 2727', 'No. Telepon', 'text', 'Kontak', 'Informasi Kontak', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(34, 'contact_whatsapp', '+62 812 3456 7890', 'No. WhatsApp', 'text', 'Kontak', 'Informasi Kontak', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(35, 'contact_map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.6183016!3d-6.1944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fe01da42a421%3A0x600c0179a61400d3!2sGlobal%20Institute%20of%20Technology%20and%20Business!5e0!3m2!1sen!2sid!4v1709600000000!5m2!1sen!2sid', 'Google Maps Embed URL', 'text', 'Kontak', 'Peta Lokasi', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(36, 'layanan_badge', 'PREMIUM SERVICES', 'Layanan - Badge', 'text', 'Layanan', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(37, 'layanan_title_1', 'Layanan Eksklusif', 'Layanan - Judul Utama (Baris 1)', 'text', 'Layanan', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(38, 'layanan_title_2', 'Pusat Karir', 'Layanan - Judul Utama (Aksen Biru)', 'text', 'Layanan', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(39, 'layanan_summary', 'Kami menyediakan ekosistem pendukung yang komprehensif untuk mendampingi setiap langkah perjalanan karir profesional mahasiswa.', 'Ringkasan Layanan', 'textarea', 'Layanan', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(40, 'layanan_item1_title', 'Penempatan Magang', 'Item 1 - Judul', 'text', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(41, 'layanan_item1_desc', 'Akses eksklusif ke berbagai posisi magang strategis di perusahaan mitra terkemuka yang disesuaikan dengan kompetensi dan passion mahasiswa.', 'Item 1 - Deskripsi', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(42, 'layanan_item1_points', 'Koneksi 300+ Mitra Industri\nSinkronisasi Kurikulum & Industri\nPendampingan Administrasi Full', 'Item 1 - Poin-poin (Gunakan baris baru)', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(43, 'layanan_item2_title', 'Bimbingan Karir', 'Item 2 - Judul', 'text', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(44, 'layanan_item2_desc', 'Konsultasi personal dengan para mentor berpengalaman untuk merancang peta jalan karir, persiapan mental, dan etika profesional.', 'Item 2 - Deskripsi', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(45, 'layanan_item2_points', 'One-on-One Mentoring\nMock Interview Session\nCareer Interest Discovery', 'Item 2 - Poin-poin (Gunakan baris baru)', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(46, 'layanan_item3_title', 'Review CV & Porto', 'Item 3 - Judul', 'text', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(47, 'layanan_item3_desc', 'Optimalisasi profil profesional mahasiswa agar lolos sistem filter algoritma (ATS) dan menarik perhatian perekrut industri.', 'Item 3 - Deskripsi', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(48, 'layanan_item3_points', 'ATS-Friendly CV Workshop\nDigital Portfolio Shredding\nLinkedIn Profile Branding', 'Item 3 - Poin-poin (Gunakan baris baru)', 'textarea', 'Layanan', 'Daftar Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(49, 'layanan_collab_badge', 'KOLABORASI STRATEGIS', 'Kolaborasi - Label', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(50, 'layanan_collab_title1', 'Membangun Jembatan Menuju', 'Kolaborasi - Judul Utama', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(51, 'layanan_collab_title2', 'Dunia Profesional', 'Kolaborasi - Judul Aksen', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(52, 'layanan_collab_desc', 'Kami tidak hanya memberikan informasi lowongan, namun membangun ekosistem dimana mahasiswa dipersiapkan secara teknis dan mental sebelum diterjunkan ke industri.', 'Kolaborasi - Deskripsi', 'textarea', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(53, 'layanan_collab_stat1_value', '95%', 'Kolaborasi - Statistik 1 Nilai', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(54, 'layanan_collab_stat1_label', 'Penempatan Magang', 'Kolaborasi - Statistik 1 Label', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(55, 'layanan_collab_stat2_value', '500+', 'Kolaborasi - Statistik 2 Nilai', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(56, 'layanan_collab_stat2_label', 'Alumni Sukses', 'Kolaborasi - Statistik 2 Label', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(57, 'layanan_collab_video_text', 'Transformasi Karir Dimulai Dari Sini', 'Kolaborasi - Teks Thumbnail Video', 'text', 'Layanan', 'Kolaborasi Strategis', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(58, 'layanan_cta_title1', 'Siap Mengoptimalkan', 'CTA Layanan - Judul', 'text', 'Layanan', 'CTA Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(59, 'layanan_cta_title2', 'Karirmu?', 'CTA Layanan - Aksen Judul', 'text', 'Layanan', 'CTA Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(60, 'layanan_cta_desc', 'Daftarkan dirimu sekarang dan akses dashboard pusat karir untuk memulai perjalanan profesionalmu bersama kami.', 'CTA Layanan - Deskripsi', 'textarea', 'Layanan', 'CTA Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(61, 'layanan_cta_btn1_text', 'Mulai Sekarang', 'CTA Layanan - Tombol Utama', 'text', 'Layanan', 'CTA Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(62, 'layanan_cta_btn2_text', 'Konsultasi Dulu', 'CTA Layanan - Tombol Sekunder', 'text', 'Layanan', 'CTA Layanan', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(63, 'tentang_badge', 'WHO WE ARE', 'Tentang Kami - Badge', 'text', 'Tentang', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(64, 'tentang_title_1', 'Menghubungkan', 'Tentang Kami - Judul Utama', 'text', 'Tentang', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(65, 'tentang_title_2', 'Talenta', 'Tentang Kami - Aksen Judul 1 (Biru)', 'text', 'Tentang', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(66, 'tentang_title_3', 'Industri', 'Tentang Kami - Aksen Judul 2 (Merah)', 'text', 'Tentang', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(67, 'tentang_summary', 'Global Institute Pusat Karir adalah jembatan strategis bagi mahasiswa untuk meraih karir impian di perusahaan terkemuka.', 'Ringkasan Tentang Kami', 'textarea', 'Tentang', 'Header Halaman', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(68, 'tentang_visi_title', 'Visi Kami', 'Visi - Judul', 'text', 'Tentang', 'Visi Misi', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(69, 'tentang_visi_desc', 'Menjadi pusat pengembangan karir terdepan yang menghasilkan talenta profesional siap kerja dan kompetitif di era digital global.', 'Visi - Deskripsi', 'textarea', 'Tentang', 'Visi Misi', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(70, 'tentang_misi_title', 'Misi Kami', 'Misi - Judul', 'text', 'Tentang', 'Visi Misi', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(71, 'tentang_misi_points', 'Membangun kemitraan strategis dengan industri nasional & multinasional.\nMemberikan bimbingan karir yang komprehensif dan up-to-date.\nMemfasilitasi penempatan mahasiswa dalam program magang berkualitas.', 'Misi - Poin-poin (Gunakan baris baru)', 'textarea', 'Tentang', 'Visi Misi', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(72, 'tentang_values_badge', 'WHY CHOOSE US', 'Values - Badge', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(73, 'tentang_values_title_1', 'Komitmen', 'Values - Judul', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(74, 'tentang_values_title_2', 'Keunggulan', 'Values - Aksen Judul', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(75, 'tentang_value1_title', 'Network Luas', 'Value 1 - Judul', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(76, 'tentang_value1_desc', 'Terhubung dengan ratusan mitra industri dari berbagai sektor.', 'Value 1 - Deskripsi', 'textarea', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(77, 'tentang_value2_title', 'Fast-Track Career', 'Value 2 - Judul', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(78, 'tentang_value2_desc', 'Bimbingan intensif untuk mempercepat proses penempatan kerja.', 'Value 2 - Deskripsi', 'textarea', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(79, 'tentang_value3_title', 'Kualitas Terjamin', 'Value 3 - Judul', 'text', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49'),
(80, 'tentang_value3_desc', 'Hanya lowongan terverifikasi untuk perlindungan mahasiswa.', 'Value 3 - Deskripsi', 'textarea', 'Tentang', 'Nilai Kami', '2026-03-06 03:02:49', '2026-03-06 03:02:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aspek_penilaians`
--
ALTER TABLE `aspek_penilaians`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bimbingans`
--
ALTER TABLE `bimbingans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bimbingans_mahasiswa_nim_foreign` (`mahasiswa_nim`),
  ADD KEY `bimbingans_dosen_id_foreign` (`dosen_id`),
  ADD KEY `bimbingans_supervisor_id_foreign` (`supervisor_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `lamarans`
--
ALTER TABLE `lamarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lamarans_mahasiswa_nim_foreign` (`mahasiswa_nim`),
  ADD KEY `lamarans_lowongan_id_foreign` (`lowongan_id`);

--
-- Indexes for table `logbooks`
--
ALTER TABLE `logbooks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `logbooks_mahasiswa_nim_foreign` (`mahasiswa_nim`);

--
-- Indexes for table `lowongans`
--
ALTER TABLE `lowongans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lowongans_mitra_id_foreign` (`mitra_id`);

--
-- Indexes for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`nim`),
  ADD KEY `mahasiswas_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mitras`
--
ALTER TABLE `mitras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mitras_user_id_foreign` (`user_id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penilaians`
--
ALTER TABLE `penilaians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penilaians_mahasiswa_nim_foreign` (`mahasiswa_nim`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_mitra_id_foreign` (`mitra_id`);

--
-- Indexes for table `web_settings`
--
ALTER TABLE `web_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `web_settings_key_unique` (`key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aspek_penilaians`
--
ALTER TABLE `aspek_penilaians`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bimbingans`
--
ALTER TABLE `bimbingans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lamarans`
--
ALTER TABLE `lamarans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `logbooks`
--
ALTER TABLE `logbooks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `lowongans`
--
ALTER TABLE `lowongans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `mitras`
--
ALTER TABLE `mitras`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `penilaians`
--
ALTER TABLE `penilaians`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `web_settings`
--
ALTER TABLE `web_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bimbingans`
--
ALTER TABLE `bimbingans`
  ADD CONSTRAINT `bimbingans_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bimbingans_mahasiswa_nim_foreign` FOREIGN KEY (`mahasiswa_nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE,
  ADD CONSTRAINT `bimbingans_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lamarans`
--
ALTER TABLE `lamarans`
  ADD CONSTRAINT `lamarans_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lamarans_mahasiswa_nim_foreign` FOREIGN KEY (`mahasiswa_nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE;

--
-- Constraints for table `logbooks`
--
ALTER TABLE `logbooks`
  ADD CONSTRAINT `logbooks_mahasiswa_nim_foreign` FOREIGN KEY (`mahasiswa_nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE;

--
-- Constraints for table `lowongans`
--
ALTER TABLE `lowongans`
  ADD CONSTRAINT `lowongans_mitra_id_foreign` FOREIGN KEY (`mitra_id`) REFERENCES `mitras` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD CONSTRAINT `mahasiswas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mitras`
--
ALTER TABLE `mitras`
  ADD CONSTRAINT `mitras_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penilaians`
--
ALTER TABLE `penilaians`
  ADD CONSTRAINT `penilaians_mahasiswa_nim_foreign` FOREIGN KEY (`mahasiswa_nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_mitra_id_foreign` FOREIGN KEY (`mitra_id`) REFERENCES `mitras` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
