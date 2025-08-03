-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2024 at 11:28 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `created_at`, `updated_at`) VALUES
(1, 'Science Sociales', NULL, NULL),
(2, 'Sciences de la communication', NULL, NULL),
(3, 'Sciences de l\'ingenieur', NULL, NULL),
(4, 'Sciences de la santé', NULL, NULL),
(5, 'Sciences de l\'éducation', NULL, NULL),
(6, 'Sciences humaines', NULL, NULL),
(7, 'Sciences naturelles', NULL, NULL),
(8, 'Sciences de l\'environnement', NULL, NULL),
(9, 'Complète', NULL, NULL),
(10, 'Partielle', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categorie_theses`
--

CREATE TABLE `categorie_theses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorie_theses`
--

INSERT INTO `categorie_theses` (`id`, `nom`, `created_at`, `updated_at`) VALUES
(1, 'Sciences de la communication', NULL, NULL),
(2, 'Sciences de l\'ingénieur ', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `commentaires`
--

CREATE TABLE `commentaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libellecmt` varchar(191) NOT NULL,
  `usercmt_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commentaires`
--

INSERT INTO `commentaires` (`id`, `libellecmt`, `usercmt_id`, `created_at`, `updated_at`) VALUES
(1, 'ce site est vraiment accessible et simple a utilisé', 1, '2024-03-10 17:50:44', '2024-03-10 17:50:44'),
(2, 'ce site est intuitif et enrichissant je le recommande vivement', 2, '2024-03-12 00:14:26', '2024-03-12 00:14:26'),
(3, 'ce site est génial', 3, '2024-03-13 07:52:09', '2024-03-13 07:52:09'),
(4, 'je veux cosulter ma bourse d\'etude 2011', 4, '2024-03-13 07:54:44', '2024-03-13 07:54:44'),
(5, 'ce site est tous simplement magnifique, intuitif et facile a utilisé', 5, '2024-03-14 06:07:29', '2024-03-14 06:07:29'),
(6, 'trés bien ce site je l\'aprécie vraiment ', 6, '2024-03-14 13:22:28', '2024-03-14 13:22:28'),
(7, 'ce site est vraiment ergonomique et simple à utiliser je le recommande vivement', 7, '2024-03-18 15:55:43', '2024-03-18 15:55:43'),
(8, 'ce site est simple facile à utilisé mais seulement manque de mises à jour', 8, '2024-03-29 10:46:51', '2024-03-29 10:46:51'),
(9, 'merci pour tous. ce site est tous simplement magnifique', 9, '2024-04-05 12:02:34', '2024-04-05 12:02:34'),
(10, 'CE SITE EST SUPER', 10, '2024-04-05 15:20:02', '2024-04-05 15:20:02'),
(11, 'très belle experience avec cete application', 11, '2024-04-06 10:04:39', '2024-04-06 10:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_02_02_160519_create_offres_etudes_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `offres`
--

CREATE TABLE `offres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `categorie_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delais_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offres`
--

INSERT INTO `offres` (`id`, `titre`, `description`, `categorie_id`, `image`, `created_at`, `updated_at`, `delais_date`) VALUES
(2, 'bourse d\'etude science sociales', 'bourse d\'etude science sociales s', 1, '1710103010.png', '2024-03-10 19:36:50', '2024-03-18 07:55:12', '2024-03-28'),
(3, 'bourse d\'étude science de la communication', 'cette bourse d\'étude est pour la science de la communication', 2, '1710498048.png', '2024-03-10 20:05:35', '2024-03-15 09:20:48', '2024-03-22'),
(4, 'bourse d\'étude complète', 'bourse d\'étude complète', 1, '1710105374.png', '2024-03-10 20:16:14', '2024-03-10 20:16:14', '2024-08-31'),
(5, 'bourse d\'étude science sociales', 'bourse d\'étude science sociales', 1, '1710206588.png', '2024-03-12 00:23:08', '2024-03-12 00:23:08', '2024-03-30'),
(6, 'bourse d\'étude science de la communication', 'bourse d\'étude science de la communication', 2, '1710207414.png', '2024-03-12 00:36:54', '2024-03-12 00:36:54', '2024-05-27'),
(7, 'bourse d\'etude', 'bourse d\'etude science de l\'éducation', 5, '1710230267.png', '2024-03-12 06:57:47', '2024-03-12 06:57:47', '2024-07-29'),
(8, 'bourse d\'etude science de la santé', 'Sciences de la santé une bourse d\'étude pour le domaine médical', 4, '1710232837.png', '2024-03-12 07:40:37', '2024-03-12 07:40:37', '2024-09-30'),
(9, 'bourse d\'etude science de la santé', 'bourse d\'etude science de la santé', 4, '1710232951.png', '2024-03-12 07:42:31', '2024-03-12 07:42:31', '2024-03-22'),
(10, 'bourse d\'etude complète', 'une bourse d\'etude complète  entièrement financé par l\'état', 9, '1710233630.png', '2024-03-12 07:53:50', '2024-03-12 07:53:50', '2024-06-28'),
(11, 'bourse d\'etude canadien incomplete', 'bourse d\'etude canadien incomplete partiellement financée', 10, '1710234960.png', '2024-03-12 08:16:00', '2024-03-12 08:16:00', '2024-03-28'),
(12, 'bourse d\'etude science de l\'éducation', 'bourse d\'étude science de l\'éducation', 5, '1710235967.png', '2024-03-12 08:32:47', '2024-03-12 08:32:47', '2024-03-28'),
(13, 'bourse d\'étude science de l\'éducation', 'bourse d\'étude science de l\'éducation', 1, '1710238737.png', '2024-03-12 09:18:57', '2024-03-12 09:18:57', '2024-03-27'),
(14, 'bourse d\'étude science de la communication  complète', 'bourse d\'étude science de la communication complète', 9, '1710239328.png', '2024-03-12 09:28:48', '2024-03-12 09:28:48', '2024-09-28'),
(15, 'bourse d\'étude science humaine', 'bourse d\'étude science humaine', 6, '1710239523.png', '2024-03-12 09:32:04', '2024-03-12 09:32:04', '2025-09-24'),
(16, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie', 3, '1710239761.png', '2024-03-12 09:36:02', '2024-03-12 09:36:02', '2024-10-28'),
(17, 'bourse d\'étude science de l\'ingénierie', 'cette bourse d\'étude est pour les étudiants de cathégorie science de l\'ingénierie', 3, NULL, '2024-03-13 07:29:25', '2024-03-13 07:29:25', '2024-07-21'),
(18, 'bourse d\'étude partielle', 'cette bourse d\'étude partielle est dédiée aux étudiants de niveau master', 10, '1710318851.png', '2024-03-13 07:34:11', '2024-03-13 07:34:11', '2024-09-27'),
(19, 'bourse d\'etude science de l\'éducation', 'bourse d\'etude science de l\'éducation', 5, '1710328541.jpeg', '2024-03-13 10:15:41', '2024-03-13 10:15:41', '2024-03-28'),
(20, 'bourse d\'etude science de la communication', 'cette bourse d\'etude science de la communication est pour les étudiants niveau master I et II', 2, '1710405213.png', '2024-03-14 07:33:33', '2024-03-14 07:33:33', '2024-07-28'),
(21, 'bourse d\'etude partielle pour les étudiants', 'bourse d\'etude partielle pour les étudiants bourse d\'etude partielle pour les étudiants', 10, '1710405272.png', '2024-03-14 07:34:32', '2024-03-14 07:34:32', '2025-04-15'),
(22, 'bourse d\'étude complète pour les étudiants niveaux licence et master', 'bourse d\'étude complète pour les étudiants niveaux licence et master', 9, '1710405373.png', '2024-03-14 07:36:14', '2024-03-14 07:36:14', '2025-10-26'),
(23, 'Bourses d’étude en France à Insead Business school', 'Bourses d’étude en France à Insead Business school Bourses d’étude en France à Insead Business school', 1, '1710479993.png', '2024-03-15 04:19:53', '2024-03-15 04:19:53', '2024-03-30'),
(24, 'bourses entièrement financées 2024 , Bourse canadienne', 'bourses entièrement financées 2024 , Bourse canadienne bourses entièrement financées 2024 , Bourse canadienne', 9, '1710480097.png', '2024-03-15 04:21:37', '2024-03-15 04:21:37', '2024-03-23'),
(25, 'Bourses d’études au Canada année universitaire 2024-2025', 'Bourses d’études au Canada année universitaire 2024-2025', 7, '1710480270.png', '2024-03-15 04:24:30', '2024-03-15 04:24:30', '2025-10-26'),
(26, 'bourses internationales d’Affaires mondiales Canada.', 'Appel à candidatures pour l’année académique 2024-2025 est désormais ouvert. Les établissements canadiens doivent présenter les candidatures en ligne au nom des candidats admissibles au plus tard le 19 mars 2024 à 23 h 59 HNE.\r\n\r\nLes Bourses d’études au Canada vise à accroître les possibilités pour les établissements postsecondaires canadiens d’accueillir des étudiants internationaux d’un grand nombre de pays et de territoires dans le cadre d’échanges de courte durée afin de poursuivre des études ou faire de la recherche.\r\n\r\nLes établissements postsecondaires canadiens retenus auront l’occasion de renforcer et de diversifier leurs liens internationaux et de promouvoir l’excellence académique et en recherche dans les nouveaux marchés.\r\n\r\nLes nouvelles relations développées dans le cadre du programme serviront à alimenter et à enrichir les engagements du Canada en matière d’éducation avec une vaste gamme de partenaires, à renforcer les relations bilatérales et à soutenir les initiatives de diversification du commerce international du gouvernement du Canada.\r\n\r\nLes Bourses d’études au Canada sont un Programme d’échange à court terme dans le cadre du Programme de bourses internationales d’Affaires mondiales Canada.', 3, NULL, '2024-03-15 04:27:18', '2024-03-15 04:27:18', '2025-12-03'),
(27, 'bourse d\'étude science de la santé', 'bourse d\'étude science de la santé bourse d\'étude science de la santé', 4, '1710489173.png', '2024-03-15 06:52:53', '2024-03-15 06:52:53', '2025-11-25'),
(28, 'bourse d\'étude complète a mobilité internationale', 'bourse d\'étude complète a mobilité internationale  bourse d\'étude complète a mobilité internationale', 9, '1710489985.png', '2024-03-15 07:06:26', '2024-03-15 07:06:26', '2025-12-25'),
(29, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie bourse d\'étude science de l\'ingénierie', 3, '1710498766.png', '2024-03-15 09:32:46', '2024-03-15 09:32:46', '2024-08-29'),
(30, 'bourse d\'étude science de l\'ingénierie pour tous', 'bourse d\'étude science de l\'ingénierie pour tous les étudiants camerounais', 3, '1710749422.jpg', '2024-03-18 07:10:22', '2024-03-18 07:10:22', '2025-04-25'),
(31, 'bourse d\'étude science de la communication', 'bourse d\'étude science de la communication pour tous', 2, '1710749718.jpg', '2024-03-18 07:15:18', '2024-03-18 07:15:18', '2024-09-29'),
(32, 'bourse d\'etude science de l\'éducation', 'bourse d\'etude science de l\'éducation bourse d\'etude science de l\'éducation', 5, '1710750418.jpg', '2024-03-18 07:26:58', '2024-03-18 07:26:58', '2024-11-20'),
(33, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie bourse d\'étude science de l\'ingénierie', 3, '1710752300.jpg', '2024-03-18 07:58:20', '2024-03-18 07:58:20', '2024-08-30'),
(34, 'bourse d\'étude a mobilité internationale', 'bourse d\'étude a mobilité internationale bourse d\'étude a mobilité internationale', 3, '1710781194.jpg', '2024-03-18 15:59:54', '2024-03-18 15:59:54', '2025-12-31'),
(35, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie', 3, '1711031416.png', '2024-03-21 13:30:16', '2024-04-05 11:59:18', '2025-04-26'),
(36, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie bourse d\'étude science de l\'ingénierie', 3, '1712215866.jpg', '2024-04-04 06:31:06', '2024-04-04 06:31:06', '2024-04-27'),
(37, 'bourse d\'etude science de l\'éducation', 'bourse d\'etude science de l\'éducation', 5, '1712321814.png', '2024-04-05 11:56:54', '2024-04-05 11:56:54', '2024-04-30'),
(38, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie bourse d\'étude science de l\'ingénierie', 3, '1712333885.jpg', '2024-04-05 15:18:05', '2024-04-05 15:18:05', '2024-04-26'),
(39, 'bourse d\'etude science de la santé', 'bourse d\'etude science de la santé bourse d\'etude science de la santé', 4, '1712401292.jpg', '2024-04-06 10:01:32', '2024-04-06 10:01:32', '2024-09-26'),
(40, 'bourse d\'étude science de l\'ingénierie', 'bourse d\'étude science de l\'ingénierie bourse d\'étude science de l\'ingénierie', 3, '1712408305.jpg', '2024-04-06 11:58:25', '2024-04-06 11:58:25', '2024-12-27');

-- --------------------------------------------------------

--
-- Table structure for table `offres_etudes`
--

CREATE TABLE `offres_etudes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('florindanjoya708@gmail.com', '$2y$12$1mUUL5sFcaC9RQSbFOq9o.LEGeCJl1mr/Wl0o/TO5GPnnGvFsO.GS', '2024-03-14 17:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `postulants`
--

CREATE TABLE `postulants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `postulants`
--

INSERT INTO `postulants` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Kevin', 'kevintomeni@gmail.com', '$2y$12$a0knLTFBps1/rP3aWhqhbuKpO0ZoV3JYYznvNxZvmM5vY99nC4OZW', '2024-03-09 15:33:03', '2024-03-09 15:33:03'),
(2, 'florinda', 'florindanjoya708@gmail.com', '$2y$12$wuas9QNIg89/lrlRa1oP4ubxTszx7MieUvoSKXFkl3fiAi9IE0jfi', '2024-03-12 00:00:21', '2024-03-12 00:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `theses`
--

CREATE TABLE `theses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `categorieth_id` bigint(20) UNSIGNED NOT NULL,
  `delais_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `theses`
--

INSERT INTO `theses` (`id`, `titre`, `description`, `categorieth_id`, `delais_date`, `created_at`, `updated_at`) VALUES
(1, 'thèse de doctorat', 'thèse de doctorat', 1, '2024-03-30', '2024-03-12 09:45:07', '2024-03-12 09:45:07'),
(2, 'thèse', 'thèse de doctorat', 2, '2024-03-29', '2024-03-12 09:53:04', '2024-03-12 09:53:04'),
(3, 'Thèse de doctorat de l\'Université de Paris 6, 1990 ... Thèse de doctorat de l\'Université de Paris 6, 2000', 'Thèse de doctorat de l\'Université de Paris 6, 1990 ... Thèse de doctorat de l\'Université de Paris 6, 2000  Thèse de doctorat de l\'Université de Paris 6, 1990 ... Thèse de doctorat de l\'Université de Paris 6, 2000', 2, '2024-07-26', '2024-03-12 11:30:12', '2024-03-12 11:30:12'),
(4, 'La recherche s\'effectue en deux ou trois ans, voire plus si un doctorant mène une recherche tout en ayant une activité professionnelle à', 'La recherche s\'effectue en deux ou trois ans, voire plus si un doctorant mène une recherche tout en ayant une activité professionnelle à  La recherche s\'effectue en deux ou trois ans, voire plus si un doctorant mène une recherche tout en ayant une activité professionnelle à  La recherche s\'effectue en deux ou trois ans, voire plus si un doctorant mène une recherche tout en ayant une activité professionnelle à', 2, '2024-09-29', '2024-03-12 11:48:47', '2024-03-12 11:48:47'),
(5, 'Thèse de doctorat', 'Thèse de doctorat. Littérature générale et comparée. Houda LANDOLSI. LE VERBE D\'ÈVE : PAROLE FÉMININE, MANIPULATION. ET POUVOIR DANS', 2, '2024-03-28', '2024-03-12 11:56:19', '2024-03-12 11:56:19'),
(6, 'Thèse de doctorat de l\'Université de Paris 6, 1990 ... Thèse de doctorat de l\'Université de Paris 6, 2000', 'Thèse de doctorat de l\'Université de Paris 6, 1990 ... Thèse de doctorat de l\'Université de Paris 6, 2000', 1, '2024-03-29', '2024-03-14 07:38:52', '2024-03-14 07:38:52'),
(8, 'thèse de doctarat a mobilité internationale', 'thèse de doctarat a mobilité internationale  thèse de doctarat a mobilité internationale  thèse de doctarat a mobilité internationale  thèse de doctarat a mobilité internationale  thèse de doctarat a mobilité internationale', 1, '2024-03-29', '2024-03-18 16:16:20', '2024-03-18 16:16:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `username` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','agent','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `photo`, `phone`, `address`, `role`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin@gmail.com', NULL, '$2y$12$Z6wWETPFi96c2hFC7bHvTuRAd6j5mP.ao1OpZi5l6D19Pjg4KdV6G', '202403291219IMG-20221121-WA0038 (2).jpg', '695317867', NULL, 'admin', 'active', NULL, NULL, '2024-03-29 11:19:03'),
(2, 'Agent', 'super admin', 'agent@gmail.com', NULL, '$2y$12$NAbnpJ2Spfh8xbW4016MAOv8LM5lbCnEXiJP.n7S3LiC0Scdk2diC', NULL, NULL, NULL, 'agent', 'active', NULL, NULL, NULL),
(3, 'samuel', 'sam10', 'sam10@gmail.com', NULL, '$2y$12$dRnbTSfZmZzAlHzJP2GAd.6eqSHvGLxB2jZPc9R1yjB4qjpnnYhZm', '202403180754IMG-20221217-WA0030 (2).jpg', '690373513', NULL, 'user', 'active', NULL, NULL, '2024-03-18 06:54:36'),
(4, 'Lucas du Marechal', NULL, 'maurice.madeleine@example.com', '2024-03-09 15:13:02', '$2y$12$yHJbmeHYpbGqTgNFp818beUD15hAclAp1RWXU.y6g6l/f7yeKigTC', 'https://via.placeholder.com/60x60.png/0077aa?text=provident', '+33 2 02 75 99 59', '9, boulevard Guillou\n01873 Bodin-sur-Mer', 'user', 'inactive', '0EtawPy95w', '2024-03-09 15:13:06', '2024-03-09 15:13:06'),
(5, 'Océane Marion', NULL, 'francois29@example.org', '2024-03-09 15:13:05', '$2y$12$yHJbmeHYpbGqTgNFp818beUD15hAclAp1RWXU.y6g6l/f7yeKigTC', 'https://via.placeholder.com/60x60.png/00ddbb?text=fuga', '06 03 58 24 95', '391, rue Céline Robin\n49367 Riviere', 'admin', 'inactive', 'K1tuUGjNPR', '2024-03-09 15:13:06', '2024-03-09 15:13:06'),
(6, 'Susanne Lemaire-Ramos', NULL, 'moreau.auguste@example.net', '2024-03-09 15:13:05', '$2y$12$yHJbmeHYpbGqTgNFp818beUD15hAclAp1RWXU.y6g6l/f7yeKigTC', 'https://via.placeholder.com/60x60.png/004499?text=est', '0963305876', '4, chemin Jérôme Leconte\n69237 Guillet-sur-Mer', 'agent', 'inactive', 'DPG3QQV1dG', '2024-03-09 15:13:06', '2024-03-09 15:13:06'),
(7, 'Aurore Leger', NULL, 'vlebreton@example.com', '2024-03-09 15:13:05', '$2y$12$yHJbmeHYpbGqTgNFp818beUD15hAclAp1RWXU.y6g6l/f7yeKigTC', 'https://via.placeholder.com/60x60.png/0088ee?text=possimus', '+33 (0)1 22 40 39 75', '9, impasse Le Goff\n47915 Blanchard', 'admin', 'active', 'n51K4duohD', '2024-03-09 15:13:06', '2024-03-09 15:13:06'),
(8, 'Brigitte-Inès Masson', NULL, 'denis.paul@example.com', '2024-03-09 15:13:05', '$2y$12$yHJbmeHYpbGqTgNFp818beUD15hAclAp1RWXU.y6g6l/f7yeKigTC', 'https://via.placeholder.com/60x60.png/0055ff?text=qui', '01 58 20 91 25', '36, chemin Grégoire Lopez\n63167 Alves', 'admin', 'inactive', '5U2cyKcHAp', '2024-03-09 15:13:06', '2024-03-09 15:13:06'),
(9, 'florinda', NULL, 'florindanjoya708@gmail.com', NULL, '$2y$12$jlcwt.dlEAerc079kKnpFOwJKzyW3Mi0LeOZ.x6CEViPKSa5SIM/.', NULL, NULL, NULL, 'user', 'active', NULL, '2024-03-12 00:02:54', '2024-03-12 00:02:54'),
(10, 'caroline', NULL, 'caroline@gmail.com', NULL, '$2y$12$pXj6K8O0ZO2I4Hx2sFPN3.Ljug9b.OTJzhLJSJ2SMmn/VCRuTOM.i', NULL, NULL, NULL, 'user', 'active', NULL, '2024-03-13 01:29:39', '2024-03-13 01:29:39'),
(11, 'njoya', NULL, 'njoya@gmail.com', NULL, '$2y$12$F0TOlkez5pG0kvbI4i4xheOsfFfm81O54B4RsLa6P4rXQPItIgFye', NULL, NULL, NULL, 'user', 'active', NULL, '2024-03-17 01:41:03', '2024-03-17 01:41:03'),
(12, 'samuel', NULL, 'samuel@gmail.com', NULL, '$2y$12$8z0hatm7Le5Q.EAu15J.ye8McUcgRM6J8IS95RmlBOqQfzy8JgrCO', NULL, NULL, NULL, 'user', 'active', NULL, '2024-03-18 15:47:13', '2024-03-18 15:47:13'),
(13, 'user', NULL, 'user10@gmail.com', NULL, '$2y$12$iXERcd2GGbD6XdU5/oGC1uuBYWWX8T9pzswkkb.1QaTMLDHyi1xk.', NULL, NULL, NULL, 'user', 'active', NULL, '2024-03-21 23:47:45', '2024-03-21 23:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `user_cmts`
--

CREATE TABLE `user_cmts` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_cmts`
--

INSERT INTO `user_cmts` (`id`, `name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'samuel', 'samuelnjoya08@gmail.com', '2024-03-10 17:50:44', '2024-03-10 17:50:44'),
(2, 'florinda', 'florindanjoya708@gmail.com', '2024-03-12 00:14:26', '2024-03-12 00:14:26'),
(3, 'caroline', 'caroline989@gmail.com', '2024-03-13 07:52:09', '2024-03-13 07:52:09'),
(4, 'ngassa', 'zza@gmail.com', '2024-03-13 07:54:44', '2024-03-13 07:54:44'),
(5, 'junior', 'junior08@gmail.com', '2024-03-14 06:07:29', '2024-03-14 06:07:29'),
(6, 'kamdem maxime', 'kamdemkuatemaximelionel@gmail.com', '2024-03-14 13:22:28', '2024-03-14 13:22:28'),
(7, 'samuel Njoya', 'samuelnjoya787@gmail.com', '2024-03-18 15:55:43', '2024-03-18 15:55:43'),
(8, 'carelle laeticia', 'carelle979@gmail.com', '2024-03-29 10:46:51', '2024-03-29 10:46:51'),
(9, 'sonia', 'sonia@gmail.com', '2024-04-05 12:02:34', '2024-04-05 12:02:34'),
(10, 'sany', 'sany14@gmail.com', '2024-04-05 15:20:01', '2024-04-05 15:20:01'),
(11, 'laura', 'laura@gmail.com', '2024-04-06 10:04:39', '2024-04-06 10:04:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorie_theses`
--
ALTER TABLE `categorie_theses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commentaires_usercmt_id_foreign` (`usercmt_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offres`
--
ALTER TABLE `offres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offres_etudes`
--
ALTER TABLE `offres_etudes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `postulants`
--
ALTER TABLE `postulants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `postulants_email_unique` (`email`);

--
-- Indexes for table `theses`
--
ALTER TABLE `theses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `theses_categorieth_id_foreign` (`categorieth_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_cmts`
--
ALTER TABLE `user_cmts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_cmts_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categorie_theses`
--
ALTER TABLE `categorie_theses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `offres`
--
ALTER TABLE `offres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `offres_etudes`
--
ALTER TABLE `offres_etudes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `postulants`
--
ALTER TABLE `postulants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `theses`
--
ALTER TABLE `theses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_cmts`
--
ALTER TABLE `user_cmts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
