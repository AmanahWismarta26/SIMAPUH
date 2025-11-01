-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Agu 2025 pada 05.54
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `santri-saw`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspek_penilaians`
--

CREATE TABLE `aspek_penilaians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `tingkatan_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_aspek` varchar(255) NOT NULL,
  `bobot` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aspek_penilaians`
--

INSERT INTO `aspek_penilaians` (`id`, `mapel_id`, `tingkatan_id`, `periode_id`, `nama_aspek`, `bobot`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Tajwid', NULL, '2025-08-02 01:30:53', '2025-08-02 01:30:53'),
(2, 1, 1, 1, 'Fasih', NULL, '2025-08-02 01:31:07', '2025-08-02 01:31:07'),
(3, 1, 1, 1, 'Perolehan', NULL, '2025-08-02 01:31:22', '2025-08-02 01:31:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-47978416ed4c553a4680903f0a3e07c9', 'i:1;', 1754369021),
('laravel-cache-47978416ed4c553a4680903f0a3e07c9:timer', 'i:1754369021;', 1754369021),
('laravel-cache-dc44958e29ffba8b810d21377ae366b5', 'i:1;', 1754369083),
('laravel-cache-dc44958e29ffba8b810d21377ae366b5:timer', 'i:1754369083;', 1754369083);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `delegasi_penguji`
--

CREATE TABLE `delegasi_penguji` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penguji_id` bigint(20) UNSIGNED NOT NULL,
  `pengganti_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `mulai` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `selesai` timestamp NOT NULL DEFAULT current_timestamp(),
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `hasil_spk`
--

CREATE TABLE `hasil_spk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `metode` varchar(255) NOT NULL DEFAULT 'SAW',
  `parameter_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`parameter_json`)),
  `finalized_by` bigint(20) UNSIGNED DEFAULT NULL,
  `finalized_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_spk_detail`
--

CREATE TABLE `hasil_spk_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hasil_spk_id` bigint(20) UNSIGNED NOT NULL,
  `santri_id` bigint(20) UNSIGNED NOT NULL,
  `skor` decimal(6,4) NOT NULL,
  `ranking` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenjangs`
--

CREATE TABLE `jenjangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenjangs`
--

INSERT INTO `jenjangs` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'MTs', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(2, 'MA', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(3, 'MTs', '2025-08-03 08:58:34', '2025-08-03 08:58:34'),
(4, 'MA', '2025-08-03 08:58:34', '2025-08-03 08:58:34'),
(5, 'MTs', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(6, 'MA', '2025-08-03 09:00:36', '2025-08-03 09:00:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tingkatan_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_excluded_from_ranking` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id`, `tingkatan_id`, `periode_id`, `nama_kelas`, `is_active`, `is_excluded_from_ranking`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '7A', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(2, 1, 1, '7B', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(3, 1, 1, '8A', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(4, 1, 1, '8B', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(5, 1, 1, '9A', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(6, 1, 1, '9B', 1, 0, '2025-08-01 11:02:56', '2025-08-01 11:02:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunci_nilais`
--

CREATE TABLE `kunci_nilais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kunci_nilais`
--

INSERT INTO `kunci_nilais` (`id`, `kelas_id`, `mapel_id`, `periode_id`, `is_locked`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 0, '2025-08-03 09:25:37', '2025-08-03 09:34:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapels`
--

CREATE TABLE `mapels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kode` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tingkatan_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mapels`
--

INSERT INTO `mapels` (`id`, `nama`, `kode`, `created_at`, `updated_at`, `tingkatan_id`) VALUES
(1, 'Al-Qur\'an', NULL, '2025-08-01 11:02:57', '2025-08-02 01:30:32', 1),
(2, 'Hadits', NULL, '2025-08-01 11:02:57', '2025-08-01 11:02:57', NULL),
(3, 'Nahwu', NULL, '2025-08-01 11:02:57', '2025-08-01 11:02:57', NULL),
(4, 'Al-Qur\'an', NULL, '2025-08-03 09:00:37', '2025-08-03 09:00:37', NULL),
(5, 'Hadits', NULL, '2025-08-03 09:00:37', '2025-08-03 09:00:37', NULL),
(6, 'Nahwu', NULL, '2025-08-03 09:00:37', '2025-08-03 09:00:37', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel_santri`
--

CREATE TABLE `mapel_santri` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `santri_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `archived_at` timestamp NULL DEFAULT NULL,
  `nilai_lengkap` tinyint(1) NOT NULL DEFAULT 0,
  `progress_penilaian` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_30_150331_add_two_factor_columns_to_users_table', 1),
(5, '2025_07_30_150436_create_personal_access_tokens_table', 1),
(6, '2025_07_30_150748_create_permission_tables', 1),
(7, '2025_07_31_051145_create_periodes_table', 1),
(8, '2025_07_31_051147_create_tingkatans_table', 1),
(9, '2025_07_31_051148_create_kelas_table', 1),
(10, '2025_07_31_051149_create_santris_table', 1),
(11, '2025_07_31_051150_create_mapels_table', 1),
(12, '2025_07_31_051151_create_aspek_penilaians_table', 1),
(13, '2025_07_31_051152_create_mapel_santri_table', 1),
(14, '2025_07_31_051153_create_penguji_mapel_kelas_table', 1),
(15, '2025_07_31_051154_create_delegasi_penguji_table', 1),
(16, '2025_07_31_051155_create_nilai_santri_table', 1),
(17, '2025_07_31_051157_create_nilai_logs_table', 1),
(18, '2025_07_31_051158_create_rekap_nilai_table', 1),
(19, '2025_07_31_051159_create_hasil_spk_tables', 1),
(20, '2025_08_01_000000_create_jenjangs_table', 1),
(21, '2025_08_01_000001_add_jenjang_id_to_tingkatans_table', 1),
(22, '2025_08_01_081039_create_kunci_nilais_table', 1),
(23, '2025_08_01_102142_add_is_locked_to_nilai_santris_table', 1),
(24, '2025_08_01_165405_add_tingkatan_id_to_mapels_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_logs`
--

CREATE TABLE `nilai_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nilai_id` bigint(20) UNSIGNED NOT NULL,
  `before_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`before_json`)),
  `after_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`after_json`)),
  `action` varchar(255) NOT NULL,
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `acted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_santris`
--

CREATE TABLE `nilai_santris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `santri_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `aspek_penilaian_id` bigint(20) UNSIGNED NOT NULL,
  `nilai` tinyint(3) UNSIGNED NOT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `penguji_utama_id` bigint(20) UNSIGNED DEFAULT NULL,
  `penguji_delegasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `nilai_santris`
--

INSERT INTO `nilai_santris` (`id`, `santri_id`, `mapel_id`, `kelas_id`, `periode_id`, `aspek_penilaian_id`, `nilai`, `is_locked`, `is_archived`, `created_by`, `updated_by`, `penguji_utama_id`, `penguji_delegasi_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 1, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-02 02:01:38', '2025-08-02 02:01:38'),
(2, 1, 1, 1, 1, 2, 98, 0, 0, NULL, NULL, 2, NULL, '2025-08-02 02:01:38', '2025-08-02 02:01:38'),
(3, 1, 1, 1, 1, 3, 76, 0, 0, NULL, NULL, 2, NULL, '2025-08-02 02:01:38', '2025-08-02 02:01:38'),
(4, 2, 1, 1, 1, 1, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(5, 2, 1, 1, 1, 2, 98, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(6, 2, 1, 1, 1, 3, 76, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(7, 3, 1, 1, 1, 1, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(8, 3, 1, 1, 1, 2, 98, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(9, 3, 1, 1, 1, 3, 76, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(10, 4, 1, 1, 1, 1, 78, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(11, 4, 1, 1, 1, 2, 90, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(12, 4, 1, 1, 1, 3, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(13, 5, 1, 1, 1, 1, 78, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(14, 5, 1, 1, 1, 2, 99, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(15, 5, 1, 1, 1, 3, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(16, 6, 1, 1, 1, 1, 78, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(17, 6, 1, 1, 1, 2, 98, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(18, 6, 1, 1, 1, 3, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(19, 7, 1, 1, 1, 1, 79, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(20, 7, 1, 1, 1, 2, 90, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(21, 7, 1, 1, 1, 3, 81, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(22, 8, 1, 1, 1, 1, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(23, 8, 1, 1, 1, 2, 75, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(24, 8, 1, 1, 1, 3, 83, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(25, 9, 1, 1, 1, 1, 81, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(26, 9, 1, 1, 1, 2, 76, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(27, 9, 1, 1, 1, 3, 82, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(28, 10, 1, 1, 1, 1, 82, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(29, 10, 1, 1, 1, 2, 78, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(30, 10, 1, 1, 1, 3, 84, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(31, 11, 1, 1, 1, 1, 83, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(32, 11, 1, 1, 1, 2, 79, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(33, 11, 1, 1, 1, 3, 83, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(34, 12, 1, 1, 1, 1, 84, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(35, 12, 1, 1, 1, 2, 89, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(36, 12, 1, 1, 1, 3, 85, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(37, 13, 1, 1, 1, 1, 85, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(38, 13, 1, 1, 1, 2, 88, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(39, 13, 1, 1, 1, 3, 86, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(40, 14, 1, 1, 1, 1, 86, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(41, 14, 1, 1, 1, 2, 87, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(42, 14, 1, 1, 1, 3, 87, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(43, 15, 1, 1, 1, 1, 87, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(44, 15, 1, 1, 1, 2, 86, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(45, 15, 1, 1, 1, 3, 88, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(46, 16, 1, 1, 1, 1, 88, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(47, 16, 1, 1, 1, 2, 85, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(48, 16, 1, 1, 1, 3, 89, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(49, 17, 1, 1, 1, 1, 89, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(50, 17, 1, 1, 1, 2, 84, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(51, 17, 1, 1, 1, 3, 90, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(52, 18, 1, 1, 1, 1, 90, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(53, 18, 1, 1, 1, 2, 83, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(54, 18, 1, 1, 1, 3, 91, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(55, 19, 1, 1, 1, 1, 92, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(56, 19, 1, 1, 1, 2, 82, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(57, 19, 1, 1, 1, 3, 98, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(58, 20, 1, 1, 1, 1, 91, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(59, 20, 1, 1, 1, 2, 81, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(60, 20, 1, 1, 1, 3, 97, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(61, 21, 1, 1, 1, 1, 93, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(62, 21, 1, 1, 1, 2, 80, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55'),
(63, 21, 1, 1, 1, 3, 90, 0, 0, NULL, NULL, 2, NULL, '2025-08-03 09:19:55', '2025-08-03 09:19:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penguji_mapel_kelas`
--

CREATE TABLE `penguji_mapel_kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penguji_mapel_kelas`
--

INSERT INTO `penguji_mapel_kelas` (`id`, `user_id`, `mapel_id`, `kelas_id`, `periode_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 1, '2025-08-01 11:18:54', '2025-08-01 11:18:54'),
(2, 3, 1, 2, 1, '2025-08-01 12:02:12', '2025-08-01 12:02:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `periodes`
--

CREATE TABLE `periodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tahun` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `periodes`
--

INSERT INTO `periodes` (`id`, `nama`, `tahun`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Semester Ganjil', '2025/2026', 1, '2025-08-01 11:02:56', '2025-08-03 09:06:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekap_nilai`
--

CREATE TABLE `rekap_nilai` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `santri_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `rata_rata` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_lengkap` tinyint(1) NOT NULL DEFAULT 0,
  `aspek_terisi` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `aspek_total` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rekap_nilai`
--

INSERT INTO `rekap_nilai` (`id`, `santri_id`, `mapel_id`, `kelas_id`, `periode_id`, `rata_rata`, `nilai_lengkap`, `aspek_terisi`, `aspek_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 84.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(2, 2, 1, 1, 1, 84.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(3, 3, 1, 1, 1, 84.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(4, 4, 1, 1, 1, 82.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(5, 5, 1, 1, 1, 85.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(6, 6, 1, 1, 1, 85.33, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(7, 7, 1, 1, 1, 83.33, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(8, 8, 1, 1, 1, 79.33, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(9, 9, 1, 1, 1, 79.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(10, 10, 1, 1, 1, 81.33, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(11, 11, 1, 1, 1, 81.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(12, 12, 1, 1, 1, 86.00, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(13, 13, 1, 1, 1, 86.33, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(14, 14, 1, 1, 1, 86.67, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(15, 15, 1, 1, 1, 87.00, 1, 3, 3, '2025-08-04 21:43:05', '2025-08-04 21:43:08'),
(16, 16, 1, 1, 1, 87.33, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08'),
(17, 17, 1, 1, 1, 87.67, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08'),
(18, 18, 1, 1, 1, 88.00, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08'),
(19, 19, 1, 1, 1, 90.67, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08'),
(20, 20, 1, 1, 1, 89.67, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08'),
(21, 21, 1, 1, 1, 87.67, 1, 3, 3, '2025-08-04 21:43:06', '2025-08-04 21:43:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(2, 'penguji', 'web', '2025-08-01 11:02:56', '2025-08-01 11:02:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `santris`
--

CREATE TABLE `santris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nisn` varchar(255) NOT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `santris`
--

INSERT INTO `santris` (`id`, `nama`, `nisn`, `gender`, `kelas_id`, `created_at`, `updated_at`) VALUES
(1, 'Ali', '1234567890', NULL, 1, '2025-08-02 01:28:44', '2025-08-02 01:28:44'),
(2, 'Iriana Budiyanto', '7608399403', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(3, 'Kasiyah Budiyanto', '7130288992', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(4, 'Caturangga Wahyudin', '9343759663', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(5, 'Galur Haryanti', '2196076482', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(6, 'Talia Wibowo', '2400751231', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(7, 'Gina Lestari', '6469626925', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(8, 'Icha Agustina', '5109715122', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(9, 'Jinawi Gunawan', '7893347506', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(10, 'Rizki Hassanah, S.E.', '7365301763', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(11, 'Dalima Kuswandari', '6603680315', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(12, 'Ir. Aisyah Napitupulu, S.Pd', '3683790268', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(13, 'Tgk. Garda Mustofa', '7729596111', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(14, 'Adhiarja Oktaviani', '9539496625', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(15, 'Amelia Hidayanto', '6835417303', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(16, 'Hasim Andriani', '5230304921', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(17, 'Salwa Napitupulu', '7082194861', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(18, 'KH. Caket Setiawan', '6969533106', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(19, 'Salwa Megantara, S.E.I', '6790326024', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(20, 'Respati Namaga', '5449434780', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23'),
(21, 'Heru Zulaika, S.Pd', '1582747850', 'L', 1, '2025-08-03 09:16:23', '2025-08-03 09:16:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('HPT1N8Kjmmn4WsFDfNV7W25VXEQU8M4FAjuzWlYp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaDd6cndsZ25iY0hrdUI3aUdKcUh4WVFra1B3UW1xb3dzUUhobG1VWiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZWthcC1uaWxhaSI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTIkVWNsYVE1Sk5LZURsdkoyTXhWOFFsLnNTZ1BQUjVsY094cS9aNEZsUDhuZzhBb3d4ZDBNSHkiO30=', 1754369571),
('QpM6OJc7Pg3zVRV0PSCxjqkZke6q4JWg0JoWN1wc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoid3ByS2x4YnpqS1lVNHdCZW1EaDR4Vk9RdkJJaVF5R09OODlZTHhlNSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZWthcC1uaWxhaSI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTIkVWNsYVE1Sk5LZURsdkoyTXhWOFFsLnNTZ1BQUjVsY094cS9aNEZsUDhuZzhBb3d4ZDBNSHkiO30=', 1754238926);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tingkatans`
--

CREATE TABLE `tingkatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenjang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tingkatans`
--

INSERT INTO `tingkatans` (`id`, `jenjang_id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 1, '7', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(2, 1, '8', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(3, 1, '9', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(4, 2, '10', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(5, 2, '11', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(6, 2, '12', '2025-08-01 11:02:56', '2025-08-01 11:02:56'),
(7, 1, '7', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(8, 1, '8', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(9, 1, '9', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(10, 2, '10', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(11, 2, '11', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(12, 2, '12', '2025-08-03 08:58:35', '2025-08-03 08:58:35'),
(13, 1, '7', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(14, 1, '8', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(15, 1, '9', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(16, 2, '10', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(17, 2, '11', '2025-08-03 09:00:36', '2025-08-03 09:00:36'),
(18, 2, '12', '2025-08-03 09:00:36', '2025-08-03 09:00:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', '2025-08-01 11:02:57', '$2y$12$UclaQ5JNKeDlvJ2MxV8Ql.sSgPPR5lcOxq/Z4FlP8ng8Aowxd0MHy', NULL, NULL, NULL, 'UbsRtmfeW06K3IY00OzvbyYu1A2KauRv4l06RsCLeXiwmydZJTC6a4XVFtud', NULL, NULL, '2025-08-01 11:02:58', '2025-08-01 11:02:58'),
(2, 'Amanah', 'penguji@example.com', '2025-08-01 11:02:58', '$2y$12$XHPo45iRVxWfvTlf4G8GTOz9Z2WjkxyP.BycdD1W2Ln257IwFLc/W', NULL, NULL, NULL, 'pgAtE48MkjV2zk4WbbsXTij8ziqP4Gp7Iju7ggToGErSiJyqrztfyfyoBIJa', NULL, NULL, '2025-08-01 11:02:58', '2025-08-01 12:26:48'),
(3, 'Wismarta', 'penguji2@example.com', NULL, '$2y$12$OAmgut1By1fVYQ.nLnqYyO10/07uyMVlYXrDD4WF/krK34aVR2HSq', NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-01 12:02:12', '2025-08-01 12:02:12');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aspek_penilaians`
--
ALTER TABLE `aspek_penilaians`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_aspek` (`mapel_id`,`tingkatan_id`,`periode_id`,`nama_aspek`),
  ADD KEY `aspek_penilaians_tingkatan_id_foreign` (`tingkatan_id`),
  ADD KEY `aspek_penilaians_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `delegasi_penguji`
--
ALTER TABLE `delegasi_penguji`
  ADD PRIMARY KEY (`id`),
  ADD KEY `delegasi_penguji_penguji_id_foreign` (`penguji_id`),
  ADD KEY `delegasi_penguji_pengganti_id_foreign` (`pengganti_id`),
  ADD KEY `delegasi_penguji_mapel_id_foreign` (`mapel_id`),
  ADD KEY `delegasi_penguji_kelas_id_foreign` (`kelas_id`),
  ADD KEY `delegasi_penguji_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `hasil_spk`
--
ALTER TABLE `hasil_spk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_spk_kelas_id_foreign` (`kelas_id`),
  ADD KEY `hasil_spk_mapel_id_foreign` (`mapel_id`),
  ADD KEY `hasil_spk_periode_id_foreign` (`periode_id`),
  ADD KEY `hasil_spk_finalized_by_foreign` (`finalized_by`);

--
-- Indeks untuk tabel `hasil_spk_detail`
--
ALTER TABLE `hasil_spk_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_spk_detail_hasil_spk_id_foreign` (`hasil_spk_id`),
  ADD KEY `hasil_spk_detail_santri_id_foreign` (`santri_id`);

--
-- Indeks untuk tabel `jenjangs`
--
ALTER TABLE `jenjangs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_tingkatan_id_periode_id_nama_kelas_unique` (`tingkatan_id`,`periode_id`,`nama_kelas`),
  ADD KEY `kelas_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `kunci_nilais`
--
ALTER TABLE `kunci_nilais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci_nilais_kelas_id_mapel_id_periode_id_unique` (`kelas_id`,`mapel_id`,`periode_id`),
  ADD KEY `kunci_nilais_mapel_id_foreign` (`mapel_id`),
  ADD KEY `kunci_nilais_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `mapels`
--
ALTER TABLE `mapels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mapels_tingkatan_id_foreign` (`tingkatan_id`);

--
-- Indeks untuk tabel `mapel_santri`
--
ALTER TABLE `mapel_santri`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mapel_santri_santri_id_mapel_id_periode_id_unique` (`santri_id`,`mapel_id`,`periode_id`),
  ADD KEY `mapel_santri_mapel_id_foreign` (`mapel_id`),
  ADD KEY `mapel_santri_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `nilai_logs`
--
ALTER TABLE `nilai_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nilai_logs_nilai_id_foreign` (`nilai_id`),
  ADD KEY `nilai_logs_actor_id_foreign` (`actor_id`);

--
-- Indeks untuk tabel `nilai_santris`
--
ALTER TABLE `nilai_santris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_nilai_santri` (`santri_id`,`mapel_id`,`kelas_id`,`periode_id`,`aspek_penilaian_id`),
  ADD KEY `nilai_santris_mapel_id_foreign` (`mapel_id`),
  ADD KEY `nilai_santris_kelas_id_foreign` (`kelas_id`),
  ADD KEY `nilai_santris_periode_id_foreign` (`periode_id`),
  ADD KEY `nilai_santris_aspek_penilaian_id_foreign` (`aspek_penilaian_id`),
  ADD KEY `nilai_santris_created_by_foreign` (`created_by`),
  ADD KEY `nilai_santris_updated_by_foreign` (`updated_by`),
  ADD KEY `nilai_santris_penguji_utama_id_foreign` (`penguji_utama_id`),
  ADD KEY `nilai_santris_penguji_delegasi_id_foreign` (`penguji_delegasi_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penguji_mapel_kelas`
--
ALTER TABLE `penguji_mapel_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penguji_mapel_kelas_user_id_mapel_id_kelas_id_periode_id_unique` (`user_id`,`mapel_id`,`kelas_id`,`periode_id`),
  ADD KEY `penguji_mapel_kelas_mapel_id_foreign` (`mapel_id`),
  ADD KEY `penguji_mapel_kelas_kelas_id_foreign` (`kelas_id`),
  ADD KEY `penguji_mapel_kelas_periode_id_foreign` (`periode_id`);

--
-- Indeks untuk tabel `periodes`
--
ALTER TABLE `periodes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `rekap_nilai`
--
ALTER TABLE `rekap_nilai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rekap_nilai_santri_id_mapel_id_kelas_id_periode_id_unique` (`santri_id`,`mapel_id`,`kelas_id`,`periode_id`),
  ADD KEY `rekap_nilai_mapel_id_foreign` (`mapel_id`),
  ADD KEY `rekap_nilai_periode_id_foreign` (`periode_id`),
  ADD KEY `rekap_nilai_kelas_id_mapel_id_periode_id_rata_rata_index` (`kelas_id`,`mapel_id`,`periode_id`,`rata_rata`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `santris`
--
ALTER TABLE `santris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `santris_nisn_unique` (`nisn`),
  ADD KEY `santris_kelas_id_foreign` (`kelas_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tingkatans`
--
ALTER TABLE `tingkatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tingkatans_jenjang_id_foreign` (`jenjang_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aspek_penilaians`
--
ALTER TABLE `aspek_penilaians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `delegasi_penguji`
--
ALTER TABLE `delegasi_penguji`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hasil_spk`
--
ALTER TABLE `hasil_spk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hasil_spk_detail`
--
ALTER TABLE `hasil_spk_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jenjangs`
--
ALTER TABLE `jenjangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kunci_nilais`
--
ALTER TABLE `kunci_nilais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `mapels`
--
ALTER TABLE `mapels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `mapel_santri`
--
ALTER TABLE `mapel_santri`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `nilai_logs`
--
ALTER TABLE `nilai_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `nilai_santris`
--
ALTER TABLE `nilai_santris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT untuk tabel `penguji_mapel_kelas`
--
ALTER TABLE `penguji_mapel_kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `periodes`
--
ALTER TABLE `periodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rekap_nilai`
--
ALTER TABLE `rekap_nilai`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `santris`
--
ALTER TABLE `santris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `tingkatans`
--
ALTER TABLE `tingkatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `aspek_penilaians`
--
ALTER TABLE `aspek_penilaians`
  ADD CONSTRAINT `aspek_penilaians_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aspek_penilaians_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `aspek_penilaians_tingkatan_id_foreign` FOREIGN KEY (`tingkatan_id`) REFERENCES `tingkatans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `delegasi_penguji`
--
ALTER TABLE `delegasi_penguji`
  ADD CONSTRAINT `delegasi_penguji_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delegasi_penguji_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delegasi_penguji_pengganti_id_foreign` FOREIGN KEY (`pengganti_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delegasi_penguji_penguji_id_foreign` FOREIGN KEY (`penguji_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delegasi_penguji_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_spk`
--
ALTER TABLE `hasil_spk`
  ADD CONSTRAINT `hasil_spk_finalized_by_foreign` FOREIGN KEY (`finalized_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `hasil_spk_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_spk_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_spk_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_spk_detail`
--
ALTER TABLE `hasil_spk_detail`
  ADD CONSTRAINT `hasil_spk_detail_hasil_spk_id_foreign` FOREIGN KEY (`hasil_spk_id`) REFERENCES `hasil_spk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_spk_detail_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_tingkatan_id_foreign` FOREIGN KEY (`tingkatan_id`) REFERENCES `tingkatans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kunci_nilais`
--
ALTER TABLE `kunci_nilais`
  ADD CONSTRAINT `kunci_nilais_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kunci_nilais_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kunci_nilais_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `mapels`
--
ALTER TABLE `mapels`
  ADD CONSTRAINT `mapels_tingkatan_id_foreign` FOREIGN KEY (`tingkatan_id`) REFERENCES `tingkatans` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `mapel_santri`
--
ALTER TABLE `mapel_santri`
  ADD CONSTRAINT `mapel_santri_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mapel_santri_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mapel_santri_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `nilai_logs`
--
ALTER TABLE `nilai_logs`
  ADD CONSTRAINT `nilai_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_logs_nilai_id_foreign` FOREIGN KEY (`nilai_id`) REFERENCES `nilai_santris` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `nilai_santris`
--
ALTER TABLE `nilai_santris`
  ADD CONSTRAINT `nilai_santris_aspek_penilaian_id_foreign` FOREIGN KEY (`aspek_penilaian_id`) REFERENCES `aspek_penilaians` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_santris_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_santris_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_santris_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_santris_penguji_delegasi_id_foreign` FOREIGN KEY (`penguji_delegasi_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_santris_penguji_utama_id_foreign` FOREIGN KEY (`penguji_utama_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_santris_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_santris_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_santris_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `penguji_mapel_kelas`
--
ALTER TABLE `penguji_mapel_kelas`
  ADD CONSTRAINT `penguji_mapel_kelas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penguji_mapel_kelas_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penguji_mapel_kelas_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penguji_mapel_kelas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rekap_nilai`
--
ALTER TABLE `rekap_nilai`
  ADD CONSTRAINT `rekap_nilai_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekap_nilai_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekap_nilai_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekap_nilai_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `santris`
--
ALTER TABLE `santris`
  ADD CONSTRAINT `santris_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tingkatans`
--
ALTER TABLE `tingkatans`
  ADD CONSTRAINT `tingkatans_jenjang_id_foreign` FOREIGN KEY (`jenjang_id`) REFERENCES `jenjangs` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
