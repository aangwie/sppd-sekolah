-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 11:52 PM
-- Server version: 12.0.1-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sppd_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `golongans`
--

CREATE TABLE `golongans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_golongan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `golongans`
--

INSERT INTO `golongans` (`id`, `nama_golongan`, `created_at`, `updated_at`) VALUES
(1, 'Non-ASN / Honorer (-)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(2, 'Juru Muda (I/a)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(3, 'Juru Muda Tingkat I (I/b)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(4, 'Juru (I/c)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(5, 'Juru Tingkat I (I/d)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(6, 'Pengatur Muda (II/a)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(7, 'Pengatur Muda Tingkat I (II/b)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(8, 'Pengatur (II/c)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(9, 'Pengatur Tingkat I (II/d)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(10, 'Penata Muda (III/a)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(11, 'Penata Muda Tingkat I (III/b)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(12, 'Penata (III/c)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(13, 'Penata Tingkat I (III/d)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(14, 'Pembina (IV/a)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(15, 'Pembina Tingkat I (IV/b)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(16, 'Pembina Utama Muda (IV/c)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(17, 'Pembina Utama Madya (IV/d)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(18, 'Pembina Utama (IV/e)', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(19, 'P3K (Golongan I)', '2025-12-03 01:19:18', '2025-12-03 01:19:18'),
(20, 'P3K (Golongan IV)', '2025-12-03 01:19:25', '2025-12-03 01:19:25'),
(21, 'P3K (Golongan V)', '2025-12-03 01:19:31', '2025-12-03 01:19:31'),
(22, 'P3K (Golongan VI)', '2025-12-03 01:19:38', '2025-12-03 01:19:38'),
(23, 'P3K (Golongan VII)', '2025-12-03 01:19:45', '2025-12-03 01:19:45'),
(24, 'P3K (Golongan IX)', '2025-12-03 01:19:51', '2025-12-03 01:19:51'),
(25, 'P3K (Golongan X)', '2025-12-03 01:19:57', '2025-12-03 01:19:57'),
(26, 'P3K (Golongan XI)', '2025-12-03 01:20:11', '2025-12-03 01:20:11');

-- --------------------------------------------------------

--
-- Table structure for table `jabatans`
--

CREATE TABLE `jabatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jabatan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jabatans`
--

INSERT INTO `jabatans` (`id`, `nama_jabatan`, `created_at`, `updated_at`) VALUES
(1, 'Kepala Sekolah', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(2, 'Guru Kelas', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(3, 'Guru Mata Pelajaran', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(4, 'Tenaga Administrasi', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(5, 'Operator Sekolah', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(6, 'Penjaga Sekolah', '2025-12-03 00:55:22', '2025-12-03 00:55:22'),
(7, 'an. Kepala Sekolah', '2025-12-03 04:18:01', '2025-12-03 04:18:01');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_03_060927_create_sekolahs_table', 1),
(5, '2025_12_03_074448_create_pegawais_table', 2),
(6, '2025_12_03_075019_create_master_data_tables', 3),
(7, '2025_12_03_075032_update_pegawais_table_add_relations', 3),
(8, '2025_12_03_090148_create_pemdas_table', 4),
(9, '2025_12_03_095302_add_kode_surat_to_sekolahs_table', 5),
(10, '2025_12_03_100952_create_sppds_table', 6),
(11, '2025_12_03_145427_create_smtp_settings_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('smpn6sudimoro@gmail.com', 'PzEL6e8clw25IxNajaY31v9VdJOn5OkysGY1v2Hpy7YaOCskCVL1eZVtxMVVZqcR', '2025-12-03 15:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `pegawais`
--

CREATE TABLE `pegawais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `npsn_sekolah` varchar(255) NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `golongan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jabatan_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawais`
--

INSERT INTO `pegawais` (`id`, `npsn_sekolah`, `nama_pegawai`, `nip`, `created_at`, `updated_at`, `golongan_id`, `jabatan_id`) VALUES
(1, '69831500', 'Drs. Marjoko, M.MPd', '196809161999031010', '2025-12-03 01:05:29', '2025-12-03 01:38:10', 15, 1),
(2, '69831500', 'Aang Wirawan, S.Kom', '198905052025211185', '2025-12-03 01:33:41', '2025-12-03 01:38:32', 21, 4);

-- --------------------------------------------------------

--
-- Table structure for table `pemdas`
--

CREATE TABLE `pemdas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pemda` varchar(255) NOT NULL,
  `alamat_pemda` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemdas`
--

INSERT INTO `pemdas` (`id`, `nama_pemda`, `alamat_pemda`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'PEMERINTAH KABUPATEN PACITAN', '-', 'logos/MG5PustZ1gk8l50V1CLaLMRvWluMNG412FtsTJld.png', '2025-12-03 02:04:14', '2025-12-03 02:08:07');

-- --------------------------------------------------------

--
-- Table structure for table `sekolahs`
--

CREATE TABLE `sekolahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `npsn` varchar(255) NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `alamat_sekolah` text NOT NULL,
  `email_sekolah` varchar(255) DEFAULT NULL,
  `kode_surat` varchar(255) DEFAULT NULL,
  `kode_lembaga` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sekolahs`
--

INSERT INTO `sekolahs` (`id`, `npsn`, `nama_sekolah`, `alamat_sekolah`, `email_sekolah`, `kode_surat`, `kode_lembaga`, `created_at`, `updated_at`) VALUES
(1, '69831500', 'SMP Negeri 6 Sudimoro', 'Jl. Raya Pacitan-Trenggalek, km.55, Desa Sukorejo, Kecamatan Sudimoro, Pacitan', 'smpn6sudimoro@gmail.com', '800.1.2', '408.37.10.50/2025', '2025-12-02 23:19:08', '2025-12-03 02:58:32'),
(2, '20510829', 'SD Negeri 1 Sukorejo', 'Jl. Raya Sudimoro, Desa Sukorejo, Kecamatan Sudimoro, Pacitan', 'sdn1sukorejo@gmail.com', NULL, NULL, '2025-12-02 23:30:10', '2025-12-02 23:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('112flu3WBNfsk4fGYBQCYXETM227H2sOILY79G5M', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRllGSzNDNTNYMUZxRjFjQzhjTVdTSkpZVGhDMkZjeFhNTXdhR3p2biI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1764801998),
('buLJecD49IHjlrBMNDV2Omnv5Ok2BlAEVayli9Ra', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieTNyb2M1MUFwakY4RnVCTXZwVHJjYnJNTFpKcDNXSzg4ZEREWUh1byI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1764776237),
('G6DQPck4zyiWnY3tuf5jIeQGe1NR7WRtyFJ9xFtJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRXRBckdMN3VtcEtJZVljSnhob285cEpKNnJSb0t5Q3gyTU5oc3k0SCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcGVuZ2F0dXJhbi1lbWFpbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1764801120),
('OmQTwkiMNvwHDWMrw4ulh9D6Npeaajx86mnqxIs2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0c0b3IxbkcwNndlYmxoN1Jic1Y1bWxRZmJYb2VEeG4xYm5YTnFtMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1764776273);

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

CREATE TABLE `smtp_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail_driver` varchar(255) NOT NULL DEFAULT 'smtp',
  `mail_host` varchar(255) NOT NULL,
  `mail_port` varchar(255) NOT NULL,
  `mail_username` varchar(255) NOT NULL,
  `mail_password` varchar(255) NOT NULL,
  `mail_encryption` varchar(255) DEFAULT NULL,
  `mail_from_address` varchar(255) NOT NULL,
  `mail_from_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `smtp_settings`
--

INSERT INTO `smtp_settings` (`id`, `mail_driver`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'smtp.gmail.com', '587', 'wirawan.aang5@gmail.com', 'khyfxgywduucfoul', 'tls', 'wirawan.aang5@gmail.com', 'Admin SPPD', '2025-12-03 07:56:31', '2025-12-03 15:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `sppds`
--

CREATE TABLE `sppds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `npsn_sekolah` varchar(255) NOT NULL,
  `nomor_surat` varchar(255) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tempat_terbit` varchar(255) NOT NULL,
  `pejabat_penerbit` varchar(255) NOT NULL,
  `pegawai_id` bigint(20) UNSIGNED NOT NULL,
  `maksud_tujuan` text NOT NULL,
  `dasar_surat` text NOT NULL,
  `instansi_tujuan` varchar(255) DEFAULT NULL,
  `kode_rekening` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `asal_keberangkatan` varchar(255) NOT NULL,
  `tempat_tujuan` varchar(255) NOT NULL,
  `jenis_kendaraan` varchar(255) NOT NULL,
  `lama_hari` int(11) NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `hari_pelaksanaan` varchar(255) DEFAULT NULL,
  `waktu_pelaksanaan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sppds`
--

INSERT INTO `sppds` (`id`, `npsn_sekolah`, `nomor_surat`, `tanggal_surat`, `tempat_terbit`, `pejabat_penerbit`, `pegawai_id`, `maksud_tujuan`, `dasar_surat`, `instansi_tujuan`, `kode_rekening`, `keterangan`, `asal_keberangkatan`, `tempat_tujuan`, `jenis_kendaraan`, `lama_hari`, `tanggal_berangkat`, `tanggal_kembali`, `hari_pelaksanaan`, `waktu_pelaksanaan`, `created_at`, `updated_at`) VALUES
(1, '69831500', '800.1.2/ 10 /408.37.10.50/2025', '2025-12-03', 'Sudimoro', 'Drs. Marjoko, M.MPd', 2, 'Mengikuti Sosialisasi Pemanfaatan Website SPPD pemerintah', 'Udangan Kecamatan Sudimoro Nomor: 122.10/121/K-Sud/XII/2025 Tanggal 12 November 2025', '-', '-', '-', 'SMP Negeri 6 Sudimoro', 'Pendopo Kecamatan Sudimoro', 'Kendaraan Umum', 1, '2025-12-01', '2025-12-01', 'Senin', '08.00 - Selesai', '2025-12-03 03:35:22', '2025-12-03 04:20:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin_sekolah',
  `npsn` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `npsn`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Pusat', 'superadmin@sppd.com', '$2y$12$LbfrnaLeENA11oF/xK0WhOl5DsUJUTw9n5CiFyz4qiS5O9rg94h/G', 'superadmin', NULL, NULL, '2025-12-02 23:11:54', '2025-12-02 23:11:54'),
(2, 'Aang Wirawan, S.Kom', 'smpn6sudimoro@gmail.com', '$2y$12$iJt5eBSFIP4MOPogLBjBYetA3vDrIJxNpz5P8ocHOtYuow179dbIa', 'admin_sekolah', '69831500', NULL, '2025-12-02 23:19:08', '2025-12-02 23:19:08'),
(3, 'Bayu Buwana Bakti, S.Pd', 'sdn1sukorejo@gmail.com', '$2y$12$KqrwOVfxOB3ZozkAKNGW6.Os5bSok484sveLKhEq2ylJMsOPxOBzW', 'admin_sekolah', '20510829', NULL, '2025-12-02 23:30:10', '2025-12-02 23:30:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `golongans`
--
ALTER TABLE `golongans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jabatans`
--
ALTER TABLE `jabatans`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pegawais`
--
ALTER TABLE `pegawais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pegawais_golongan_id_foreign` (`golongan_id`),
  ADD KEY `pegawais_jabatan_id_foreign` (`jabatan_id`);

--
-- Indexes for table `pemdas`
--
ALTER TABLE `pemdas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sekolahs`
--
ALTER TABLE `sekolahs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sekolahs_npsn_unique` (`npsn`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sppds`
--
ALTER TABLE `sppds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sppds_pegawai_id_foreign` (`pegawai_id`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `golongans`
--
ALTER TABLE `golongans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `jabatans`
--
ALTER TABLE `jabatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pegawais`
--
ALTER TABLE `pegawais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemdas`
--
ALTER TABLE `pemdas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sekolahs`
--
ALTER TABLE `sekolahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sppds`
--
ALTER TABLE `sppds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pegawais`
--
ALTER TABLE `pegawais`
  ADD CONSTRAINT `pegawais_golongan_id_foreign` FOREIGN KEY (`golongan_id`) REFERENCES `golongans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pegawais_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatans` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sppds`
--
ALTER TABLE `sppds`
  ADD CONSTRAINT `sppds_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawais` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
