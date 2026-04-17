-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 10 avr. 2026 à 12:06
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion-detentions`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `detenus`
--

CREATE TABLE `detenus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `num_ecrou` varchar(255) NOT NULL,
  `nom_complet` varchar(255) NOT NULL,
  `date_naissance` date NOT NULL,
  `date_debut_peine` date NOT NULL,
  `date_fin_initiale` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `num_dossier` varchar(255) NOT NULL,
  `accusation` text NOT NULL,
  `verdict_details` text NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `detenus`
--

INSERT INTO `detenus` (`id`, `num_ecrou`, `nom_complet`, `date_naissance`, `date_debut_peine`, `date_fin_initiale`, `created_at`, `updated_at`, `deleted_at`, `num_dossier`, `accusation`, `verdict_details`, `user_id`) VALUES
(1, '001', 'أحمد', '1989-01-01', '2022-11-21', '2027-11-21', NULL, NULL, NULL, '195', 'السرقة الموصوفة', 'حكم بتاريخ 2022/11/20: خمس سنوات حبساً نافذاً', 2),
(2, '002', 'ياسين', '1982-01-01', '2024-01-23', '2028-01-23', NULL, NULL, NULL, '224', 'النصب والاحتيال', 'حكم بتاريخ 2024/01/15: أربع سنوات حبساً نافذاً', 2),
(3, '003', 'مراد بن جلون', '1995-05-16', '2024-09-26', '2026-03-26', NULL, NULL, NULL, '95', 'الضرب والجرح', 'حكم بتاريخ 2024/09/20: سنة وستة أشهر حبساً نافذاً', NULL),
(4, '004', 'سعيد التازي', '2000-01-01', '2025-01-30', '2027-01-30', NULL, NULL, NULL, '400', 'إصدار شيك بدون رصيد', 'حكم بتاريخ 2025/01/25: سنتان حبساً نافذاً', NULL),
(5, '005', 'عادل الحديوي', '1984-01-01', '2025-01-09', '2028-01-09', NULL, NULL, NULL, '84', 'المشاركة في مشاجرة', 'حكم بتاريخ 2025/01/05: ثلاث سنوات حبساً نافذاً', 3),
(6, '006', 'سفيان', '1998-01-01', '2025-01-12', '2028-01-12', NULL, NULL, NULL, '98', 'انتهاك حرمة مسكن', 'حكم بتاريخ 2025/01/10: ثلاث سنوات حبساً نافذاً', 3),
(7, '007', 'عمر ', '2001-01-01', '2025-01-12', '2026-04-12', NULL, NULL, NULL, '200', 'حيازة المخدرات', 'حكم بتاريخ 2025/01/11: سنة وثلاثة أشهر نافذة', NULL),
(8, '008', 'عبد الحق', '1970-01-01', '2025-01-16', '2027-01-16', NULL, NULL, NULL, '1970', 'التزوير', 'حكم بتاريخ 2025/01/14: سنتان حبساً نافذاً', 2),
(9, '009', 'حمزة', '1986-01-01', '2025-01-22', '2029-01-22', NULL, NULL, NULL, '86', 'تكوين عصابة إجرامية', 'حكم بتاريخ 2025/01/20: أربع سنوات حبساً نافذاً', NULL),
(10, '010', 'مهدي', '2001-01-01', '2026-01-25', '2028-01-25', NULL, NULL, NULL, '2001', 'إهانة موظف', 'حكم بتاريخ 2026/01/20: سنتان حبساً نافذاً', 2),
(11, '011', 'إسماعيل ', '1996-01-01', '2025-01-28', '2028-01-28', NULL, NULL, NULL, '96', 'شهادة الزور', 'حكم بتاريخ 2025/01/25: ثلاث سنوات حبساً نافذاً', NULL),
(12, '012', 'رشيد', '1970-01-01', '2025-01-30', '2027-01-30', NULL, NULL, NULL, '70', 'إساءة الأمانة', 'حكم بتاريخ 2025/01/27: سنتان حبساً نافذاً', 3),
(13, '013', 'بلال', '2005-06-14', '2025-08-21', '2026-04-21', NULL, NULL, NULL, '2005', 'السرقة بالعنف', 'حكم بتاريخ 2025/08/15: ثمانية أشهر حبساً نافذاً', NULL),
(14, '014', 'هشام', '1994-01-01', '2025-03-13', '2026-03-13', NULL, NULL, NULL, '94', 'القيادة في حالة سكر', 'حكم بتاريخ 2025/03-10: سنة واحدة حبساً نافذاً', NULL),
(15, '015', 'مصطفى', '1991-01-01', '2025-05-23', '2026-03-23', NULL, NULL, NULL, '91', 'المشاركة في مشاجرة', 'حكم بتاريخ 2025/05/20: عشرة أشهر حبساً نافذاً', NULL),
(16, '016', 'عثمان', '1991-02-12', '2026-01-10', '2028-01-10', '2026-03-27 02:51:07', '2026-03-27 02:51:07', NULL, '276', 'السرقة الموصوفة', 'حكم بتاريخ 2026/01/10: سنتان حبسا نافذا', 2),
(17, '017', 'بلال', '1989-03-30', '2026-02-22', '2026-08-22', '2026-03-27 03:08:06', '2026-03-27 03:08:06', NULL, '6510', 'حيازة المواد المخدرة', 'حكم بتاريخ 2026/02/22 : 6 اشهر حبسا نافذا', 3),
(18, '018', 'محمد', '1989-03-30', '2026-03-01', '2027-01-01', '2026-03-27 03:12:04', '2026-04-01 18:24:02', '2026-04-01 18:24:02', '2260', 'حيازة المواد المخدرة', 'حكم بتاريخ 2026/3/1: 10 اشهر حبسا نافذا', 3),
(24, '9079', 'علي', '1985-12-03', '2026-01-04', '2028-01-04', '2026-04-01 18:31:25', '2026-04-01 18:31:25', NULL, '12096', 'الضرب والجرح', 'حكم بتاريخ 2026/01/4: سنتان حبساً نافذا', NULL),
(25, '2580', 'حكيم', '2000-01-30', '2025-08-15', '2026-06-15', '2026-04-01 19:02:34', '2026-04-01 19:02:34', NULL, '230', 'المشاركة في مشاجرة', 'حكم بتاريخ 2025/08/15: ثمانية أشهر حبساً نافذ', 7),
(28, '5948', 'كمال', '1985-01-01', '2026-04-01', '2028-04-01', '2026-04-06 15:11:14', '2026-04-06 15:13:07', '2026-04-06 15:13:07', '3459', 'حيازة المواد المخدرة و السرقة الموصوفة', 'حكم بتاريخ 2026/04/01', 7);

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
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
-- Structure de la table `jobs`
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
-- Structure de la table `job_batches`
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
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_25_212556_create_detenus_table', 1),
(5, '2026_03_25_212622_create_situation_penales_table', 1),
(6, '2026_03_25_212634_create_reductions_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reductions`
--

CREATE TABLE `reductions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detenu_id` bigint(20) UNSIGNED NOT NULL,
  `annees` int(11) NOT NULL DEFAULT 0,
  `mois` int(11) NOT NULL DEFAULT 0,
  `jours` int(11) NOT NULL DEFAULT 0,
  `date_sortie_finale` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reductions`
--

INSERT INTO `reductions` (`id`, `detenu_id`, `annees`, `mois`, `jours`, `date_sortie_finale`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 0, 0, 15, '2027-11-06', NULL, NULL, NULL),
(2, 2, 0, 1, 0, '2027-11-23', NULL, NULL, NULL),
(3, 3, 0, 1, 15, '2026-03-20', NULL, NULL, NULL),
(4, 4, 0, 1, 0, '2026-12-03', NULL, NULL, NULL),
(5, 5, 0, 1, 0, '2027-12-09', NULL, NULL, NULL),
(6, 6, 0, 0, 15, '2027-12-28', NULL, NULL, NULL),
(7, 7, 0, 0, 15, '2026-03-28', NULL, NULL, NULL),
(8, 8, 0, 1, 0, '2026-12-16', NULL, NULL, NULL),
(9, 9, 0, 1, 0, '2028-12-22', NULL, NULL, NULL),
(10, 10, 0, 0, 15, '2028-01-10', NULL, NULL, NULL),
(11, 11, 0, 0, 15, '2028-01-13', NULL, NULL, NULL),
(12, 12, 0, 1, 0, '2026-12-30', NULL, NULL, NULL),
(13, 13, 0, 0, 5, '2026-03-27', NULL, NULL, NULL),
(14, 14, 0, 0, 2, '2026-02-16', NULL, NULL, NULL),
(15, 15, 0, 0, 2, '2026-03-03', NULL, NULL, NULL),
(16, 17, 0, 6, 0, '2026-02-22', '2026-03-27 03:08:06', '2026-03-27 03:08:06', NULL),
(17, 18, 0, 2, 15, '2026-10-17', '2026-03-27 03:12:04', '2026-04-01 18:17:23', NULL),
(18, 24, 0, 0, 0, '2028-01-04', '2026-04-01 18:43:56', '2026-04-01 18:43:56', NULL),
(19, 25, 0, 2, 0, '2026-04-15', '2026-04-01 19:14:54', '2026-04-01 19:14:54', NULL),
(20, 28, 1, 0, 0, '2027-04-01', '2026-04-06 15:11:14', '2026-04-06 15:11:14', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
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
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3FdnTfdtvB006iMzatPzJXP4UTaSYRd0Kx81vIYQ', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiTWJ3dFNZNjhzMWhXYWNoVkxUR1ZHTm56WFFQd1VxZTRhVUgzSGRvNCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGV0ZW51cy9pbmRleCI7czo1OiJyb3V0ZSI7czoxMzoiZGV0ZW51cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjE6e2k6MDtzOjU6ImVycm9yIjt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O3M6NToiZXJyb3IiO3M6ODE6Iti52LDYsdin2YvYjCDZhNinINiq2YXZhNmDINin2YTYtdmE2KfYrdmK2Kkg2YTZhNmC2YrYp9mFINio2YfYsNinINin2YTYpdis2LHYp9ihLiI7fQ==', 1775707336),
('gj2L2C9op8RjT0ddTXDAnANgTiR5ealz04IBAy6A', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRGJ1eHNWS0xDRlBZd3RTcnhVYWRiMmdBMDVSZDVVdlBhQmVNeXFVaiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VycyI7czo1OiJyb3V0ZSI7czoxMToidXNlcnMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O30=', 1775707413),
('gqFLBjoRoln1WtzOvUPHxl1AqwTVRTE8iEQWmDgP', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOGVWTFRFTDlzbURtdWQ0eWdhQVRKbEM1YTdtT3hZemFNeE5aVGtiYSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MTp7aTowO3M6NToiZXJyb3IiO31zOjM6Im5ldyI7YTowOnt9fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGV0ZW51cy9pbmRleCI7czo1OiJyb3V0ZSI7czoxMzoiZGV0ZW51cy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czo1OiJlcnJvciI7czo4MToi2LnYsNix2KfZi9iMINmE2Kcg2KrZhdmE2YMg2KfZhNi12YTYp9it2YrYqSDZhNmE2YLZitin2YUg2KjZh9iw2Kcg2KfZhNil2KzYsdin2KEuIjt9', 1775707305),
('TpQZiDI6Sy8NRKlpgRxWMbSbqy3T1d0K1A4NflCK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOHNXZEl0WEI5QlRVcXJsYVZtTlZIUFpoNENnZFBrNWF5cktmNzJzbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kZXRlbnVzL2FyY2hpdmUiO319', 1775809637);

-- --------------------------------------------------------

--
-- Structure de la table `situation_penales`
--

CREATE TABLE `situation_penales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `etat_penal` varchar(255) NOT NULL,
  `recidive` varchar(255) NOT NULL,
  `infractions` text DEFAULT NULL,
  `detenu_id` bigint(20) UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `situation_penales`
--

INSERT INTO `situation_penales` (`id`, `etat_penal`, `recidive`, `infractions`, `detenu_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'محكوم نهائي', 'عائد', NULL, 1, NULL, NULL, NULL),
(2, 'ناقض', 'مبتدئ', NULL, 2, NULL, NULL, NULL),
(3, 'محكوم نهائي', 'عائد', 'له مخالفة  2025', 3, NULL, NULL, NULL),
(4, 'محكوم نهائي', 'مبتدئ', NULL, 4, NULL, NULL, NULL),
(5, 'مستأنف', 'مبتدئ', NULL, 5, NULL, NULL, NULL),
(6, 'مستأنف', 'عائد', NULL, 6, NULL, NULL, NULL),
(7, 'محكوم نهائي', 'عائد', NULL, 7, NULL, NULL, NULL),
(8, 'محكوم نهائي', 'مبتدئ', NULL, 8, NULL, NULL, NULL),
(9, 'مستأنف', 'مبتدئ', NULL, 9, NULL, NULL, NULL),
(10, 'محكوم نهائي', 'عائد', NULL, 10, NULL, NULL, NULL),
(11, 'محكوم نهائي', 'عائد', NULL, 11, NULL, NULL, NULL),
(12, 'محكوم نهائي', 'مبتدئ', NULL, 12, NULL, NULL, NULL),
(13, 'محكوم نهائي', 'عائد', NULL, 13, NULL, NULL, NULL),
(14, 'مستأنف', 'عائد', NULL, 14, NULL, NULL, NULL),
(15, 'محكوم نهائي', 'عائد', NULL, 15, NULL, NULL, NULL),
(16, 'محكوم نهائي', 'مبتدئ', '---', 16, NULL, '2026-03-27 02:51:07', '2026-03-27 02:51:07'),
(17, 'محكوم نهائي', 'مبتدئ', '---', 17, NULL, '2026-03-27 03:08:06', '2026-03-27 03:08:06'),
(18, 'محكوم نهائي', 'مبتدئ', '---', 18, NULL, '2026-03-27 03:12:04', '2026-04-01 18:17:23'),
(19, 'محكوم نهائي', 'عائد', NULL, 24, NULL, '2026-04-01 18:31:25', '2026-04-01 18:43:56'),
(20, 'محكوم نهائي', 'عائد', NULL, 25, NULL, '2026-04-01 19:02:34', '2026-04-01 19:02:34'),
(23, 'مستأنف', 'عائد', NULL, 28, NULL, '2026-04-06 15:11:14', '2026-04-06 15:12:53');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'سعيد', 'said3409@gmail.com', NULL, '$2y$12$B4DDROOiuSDgBw0bO9llS.9eIIfmRq8GxPZZ1A.kJcqGpb6.zQXLi', 'admin', 1, '8yTpcwY995emhVLhn8LAynRkSQSgW4q7VvUnmxxvi2v1WKZuJYT1xhfkDrDH', '2026-03-29 18:53:02', '2026-03-29 18:53:02'),
(3, 'حسن', 'hasan.33@gmail.com', NULL, '$2y$12$eG7L7GyQkiKLZDaA59OQwOYirlCcoyJqTON5nWB37rZTPT2uUEDTW', 'User', 0, '4t3MY7iUOaFgYmSJZ4NTlgQm3Aas1qdD4stEt0x1vs41btvudw3TVb75O9eB', '2026-03-29 21:17:44', '2026-04-01 19:04:56'),
(5, 'محسن', 'mohsin41@gmail.com', NULL, '$2y$12$yeAH/HIv1DxtOXD9J8WWGemCWLnUgzqjUyyN/FRS3ynFvoEwATesi', 'admin', 1, 'PfUSR2m4qnJHQ3wrP9i6P4L3Yn9iBTJobQ9tbjvfBr3RzPyMI3ViCBaHdOrk', '2026-04-01 11:35:23', '2026-04-01 11:39:48'),
(6, 'جمال', 'jamal.8@gmail.com', NULL, '$2y$12$2sptAxkeBb53XRdKdcCjh.0iz35Ll/ldZZNlYEHn8dgSZwvz/KuT2', 'admin', 1, NULL, '2026-04-01 11:41:35', '2026-04-01 11:41:35'),
(7, 'عديل', 'adil.9@gmail.com', NULL, '$2y$12$zk8mQIIiyEx0ChJXjFupYOwDNMMCqn0.XxzJ9dyePjEp7CdnJsxIe', 'admin', 1, 'QAYq2zpemBdXAba6iOwzVtVgQqe8YCWw8F3fpD1iwgH4y5KcuQvTW2LLcOxv', '2026-04-01 11:47:21', '2026-04-01 11:47:21'),
(10, 'عبد الله', 'abdlah.8710@gmail.com', NULL, '$2y$12$/Q14f3XX9BJ8Q3TCEvVhNu5nUQthHBIbojuNaQui2vCWCWDOvX.uC', 'user', 1, NULL, '2026-04-03 00:48:14', '2026-04-03 00:48:14'),
(12, 'سلمى', 'salma21@gmail.com', NULL, '$2y$12$.E.tI2LYhRQLZnWg1jjrAeIrG.KvoWES9RLXUZof.oWdmwVIZ5Zu6', 'user', 1, NULL, '2026-04-06 15:18:24', '2026-04-10 06:18:14');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Index pour la table `detenus`
--
ALTER TABLE `detenus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `detenus_num_ecrou_unique` (`num_ecrou`),
  ADD KEY `fk_detenu_user` (`user_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `reductions`
--
ALTER TABLE `reductions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reductions_detenu_id_foreign` (`detenu_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `situation_penales`
--
ALTER TABLE `situation_penales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `situation_penales_detenu_id_foreign` (`detenu_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `detenus`
--
ALTER TABLE `detenus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `reductions`
--
ALTER TABLE `reductions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `situation_penales`
--
ALTER TABLE `situation_penales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `detenus`
--
ALTER TABLE `detenus`
  ADD CONSTRAINT `fk_detenu_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `reductions`
--
ALTER TABLE `reductions`
  ADD CONSTRAINT `reductions_detenu_id_foreign` FOREIGN KEY (`detenu_id`) REFERENCES `detenus` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `situation_penales`
--
ALTER TABLE `situation_penales`
  ADD CONSTRAINT `situation_penales_detenu_id_foreign` FOREIGN KEY (`detenu_id`) REFERENCES `detenus` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
