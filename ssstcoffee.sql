-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 24 Des 2026 pada 08.47
-- Versi server: 8.0.30
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `ssstcoffee`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `analytics_events`
--

CREATE TABLE `analytics_events` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visitor_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_item_id` bigint UNSIGNED DEFAULT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `analytics_events`
--

INSERT INTO `analytics_events` (`id`, `type`, `source`, `visitor_key`, `menu_item_id`, `product_id`, `channel`, `created_at`, `updated_at`) VALUES
(3, 'visit', 'direct', '102919e35fda331b7989afbbdd1dad2a', NULL, NULL, NULL, '2026-12-24 01:10:20', '2026-12-24 01:10:20'),
(11, 'visit', 'ssstcoffee.test', '384465e0fc9753e6a6c7ff43a5596c0b', NULL, NULL, NULL, '2026-12-24 01:11:47', '2026-12-24 01:11:47'),
(12, 'visit', 'direct', 'ddbcef6c297ec5c27395aa2338ff3283', NULL, NULL, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(13, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(14, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(15, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(16, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(17, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(18, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:14:31', '2026-12-24 01:14:31'),
(19, 'visit', 'ssstcoffee.test', '384465e0fc9753e6a6c7ff43a5596c0b', NULL, NULL, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(20, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(21, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(22, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(23, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(24, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(25, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:15:04', '2026-12-24 01:15:04'),
(26, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(27, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(28, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(29, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(30, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(31, 'merch_view', NULL, NULL, NULL, NULL, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(32, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:24:01', '2026-12-24 01:24:01'),
(33, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(34, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(35, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(36, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(37, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(38, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(39, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:31:32', '2026-12-24 01:31:32'),
(40, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(41, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(42, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(43, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(44, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(45, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(46, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:33:28', '2026-12-24 01:33:28'),
(47, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(48, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(49, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(50, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(51, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(52, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(53, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:36:38', '2026-12-24 01:36:38'),
(54, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(55, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(56, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(57, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(58, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(59, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(60, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:42:12', '2026-12-24 01:42:12'),
(61, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(62, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(63, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(64, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(65, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(66, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(67, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:42:23', '2026-12-24 01:42:23'),
(68, 'visit', 'ssstcoffee.test', '6f84c969db228fff16483bd8eeabb87a', NULL, NULL, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(69, 'merch_view', NULL, NULL, NULL, 14, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(70, 'merch_view', NULL, NULL, NULL, 15, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(71, 'merch_view', NULL, NULL, NULL, 17, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(72, 'merch_view', NULL, NULL, NULL, 18, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(73, 'merch_view', NULL, NULL, NULL, 19, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49'),
(74, 'merch_view', NULL, NULL, NULL, 20, NULL, '2026-12-24 01:45:49', '2026-12-24 01:45:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `sort_order`, `created_at`, `updated_at`) VALUES
(7, 'SSST Coffee', 'coffee', 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(8, 'Classic Coffee', 'classic-coffee', 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(9, 'Others', 'others', 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(10, 'Mocktails', 'mocktails', 4, '2026-12-24 01:14:23', '2026-12-24 01:14:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `hotspots`
--

CREATE TABLE `hotspots` (
  `id` bigint UNSIGNED NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lihat menu →',
  `x_percent` decimal(5,2) NOT NULL,
  `y_percent` decimal(5,2) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hotspots`
--

INSERT INTO `hotspots` (`id`, `label`, `title`, `description`, `target_section`, `action_text`, `x_percent`, `y_percent`, `sort_order`, `created_at`, `updated_at`) VALUES
(7, 'Outlet', 'Kedai SSST Coffee', 'Titik singgah utama dengan suasana hangat. Buka setiap hari dari 07.00 sampai 21.00 di Bandung.', '#outlet', 'Lihat outlet →', 17.50, 52.00, 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(8, 'Merch', 'Bawa Pulang Merch', 'Totebag, tumbler stainless, sticker pack, dan printables resmi SSST via Tokopedia.', '#merch', 'Lihat merch →', 31.00, 59.00, 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(9, 'Menu kopi', 'Menu kopi', 'Dari Ssst Kopi Susu sampai Magic. Menunya ringkas, jadi milihnya cepat.', '#menu', 'Lihat menu →', 41.50, 36.00, 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(10, 'Post run pitstop', 'Post Run Pitstop', 'Tempat singgah pelari dan pejalan pagi buat rehidrasi dan segelas kopi dingin sehabis workout.', '#cerita', 'Baca cerita →', 53.50, 36.50, 4, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(11, 'Lanjut ngobrol', 'Lanjut Ngobrol', 'Abis makan siang atau malam, mampir lanjut ngobrol santai tanpa mikir lama.', '#menu', 'Pilih kopi →', 73.50, 44.00, 5, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(12, 'Quick stop', 'Quick Coffee Stop', 'Pesepeda & komuter: ambil take-away cepat dalam ritme mobilitas harianmu.', '#outlet', 'Cek lokasi →', 86.50, 41.00, 6, '2026-12-24 01:14:23', '2026-12-24 01:14:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `tokopedia_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shopee_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price_ice` int UNSIGNED DEFAULT NULL,
  `price_hot` int UNSIGNED DEFAULT NULL,
  `price_half_liter` int UNSIGNED DEFAULT NULL,
  `price_one_liter` int UNSIGNED DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `tokopedia_url`, `shopee_url`, `price_ice`, `price_hot`, `price_half_liter`, `price_one_liter`, `is_available`, `sort_order`, `created_at`, `updated_at`) VALUES
(27, 7, 'Ssst Caramel', 'Klasik karamel susu espresso.', NULL, NULL, 23, NULL, 65, 125, 1, 5, '2026-12-24 01:14:23', '2026-12-24 01:22:25'),
(28, 7, 'Ssst Kopi BOL:D', 'Kopi susu berkarakter pekat.', NULL, NULL, 23, NULL, 60, 115, 1, 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(29, 7, 'Ssst Kopi Almond', 'Gurih almond bertemu espresso.', NULL, NULL, 25, NULL, 65, 125, 1, 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(30, 7, 'Ssst Butterscotch', 'Manis karamel mentega yang creamy.', NULL, NULL, 25, NULL, 65, 125, 1, 4, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(32, 7, 'Ssst Kopi Hitam', 'Kopi hitam bersih, dingin atau hangat.', NULL, NULL, 20, 18, NULL, NULL, 1, 6, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(33, 8, 'Short Black', 'Single shot espresso murni.', NULL, NULL, NULL, 25, NULL, NULL, 1, 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(34, 8, 'Long Black', 'Espresso di atas air panas.', NULL, NULL, 25, 25, NULL, NULL, 1, 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(35, 8, 'Filter / V60', 'Seduhan manual, karakter biji yang jujur.', NULL, NULL, 25, 25, NULL, NULL, 1, 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(37, 8, 'Cappuccino', 'Espresso, susu, dan busa tebal.', NULL, NULL, 30, 25, NULL, NULL, 1, 5, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(38, 8, 'Latte', 'Espresso berpadu steamed milk.', NULL, NULL, 25, 25, NULL, NULL, 1, 6, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(40, 9, 'Chocolate Cream Java', 'Cokelat creamy dengan saji kaya.', NULL, NULL, 25, 25, NULL, NULL, 1, 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(41, 9, 'Matcha Latte', 'Matcha murni dengan susu lembut.', NULL, NULL, 25, 25, NULL, NULL, 1, 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(42, 9, 'Earlgrey Candy Milk Tea', 'Teh earl grey manis berbalut susu.', NULL, NULL, 20, NULL, NULL, NULL, 1, 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(43, 9, 'Earlgrey Tea', 'Teh hitam bergamot murni.', NULL, NULL, 20, NULL, NULL, NULL, 1, 4, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(44, 9, 'Sweet Maya', 'Manis dingin yang mudah disukai.', NULL, NULL, 25, NULL, NULL, NULL, 1, 5, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(45, 10, 'Essst A-mer', 'Mocktail signature dingin SSST.', NULL, NULL, 25, NULL, NULL, NULL, 1, 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(46, 10, 'Roots', 'Segar dengan sentuhan earthy.', NULL, NULL, 25, NULL, NULL, NULL, 1, 2, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(47, 10, 'Pine Oasis', 'Nanas menyegarkan di tengah hari.', NULL, NULL, 25, NULL, NULL, NULL, 1, 3, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(48, 10, 'Black Canary', 'Gelap, dingin, dan berani.', NULL, NULL, 25, NULL, NULL, NULL, 1, 4, '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(49, 10, 'Sweet Caroline', 'Manis klasik untuk penutup hari.', NULL, NULL, 25, NULL, NULL, NULL, 1, 5, '2026-12-24 01:14:23', '2026-12-24 01:14:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_11_03_000001_create_ssst_tables', 1),
(6, '2026_11_26_154507_add_delivery_urls_to_outlets_table', 1),
(7, '2026_12_23_000001_add_admin_fields_to_catalog', 1),
(8, '2026_12_23_000002_create_orders_tables', 1),
(9, '2026_12_23_000003_create_analytics_events_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `outlet_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `note` text COLLATE utf8mb4_unicode_ci,
  `subtotal` bigint UNSIGNED NOT NULL,
  `shipping_cost` bigint UNSIGNED DEFAULT NULL,
  `total` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_ongkir',
  `qris_payload` text COLLATE utf8mb4_unicode_ci,
  `qris_expires_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` bigint UNSIGNED NOT NULL,
  `qty` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `outlets`
--

CREATE TABLE `outlets` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bandung',
  `opening_hours` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '07.00 - 21.00',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grabfood_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gofood_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shopeefood_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `outlets`
--

INSERT INTO `outlets` (`id`, `name`, `address`, `city`, `opening_hours`, `phone`, `maps_url`, `grabfood_url`, `gofood_url`, `shopeefood_url`, `latitude`, `longitude`, `sort_order`, `created_at`, `updated_at`) VALUES
(6, 'Cibeunying', 'Jl. Cibeunying Selatan No. 12, Cihapit, Kec. Bandung Wetan, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.app.goo.gl/3VHyUb52UpwCCkrGA', NULL, NULL, NULL, -6.9073434, 107.6257017, 1, '2026-12-24 01:14:23', '2026-12-24 01:35:57'),
(7, 'Buah Batu', 'Jl. Buah Batu No. 154, Turangga, Kec. Lengkong, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.app.goo.gl/pMmFijk93nyB9CMo9', NULL, NULL, NULL, -6.9474910, 107.6327895, 2, '2026-12-24 01:14:23', '2026-12-24 01:35:26'),
(8, 'Margahayu', 'Jl. Margahayu Raya Barat No. 88, Kec. Buahbatu, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.app.goo.gl/zQSmQY3DwwMkkZYg7', NULL, NULL, NULL, -6.9469767, 107.6595934, 3, '2026-12-24 01:14:23', '2026-12-24 01:36:18'),
(9, 'Pajajaran', 'Jl. Pajajaran No.37A, Pasir Kaliki, Kec. Cicendo, Kota Bandung, Jawa Barat 40171', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.app.goo.gl/uTZY8YkVvetTUHar8', NULL, NULL, NULL, -6.9065051, 107.5960981, 4, '2026-12-24 01:14:23', '2026-12-24 01:36:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `tokopedia_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` bigint UNSIGNED NOT NULL,
  `po_starts_at` timestamp NULL DEFAULT NULL,
  `po_ends_at` timestamp NULL DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tokopedia_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `tokopedia_id`, `name`, `slug`, `description`, `price`, `po_starts_at`, `po_ends_at`, `image_url`, `tokopedia_url`, `is_active`, `last_synced_at`, `created_at`, `updated_at`) VALUES
(14, 'TOKOPEDIA-SSST-003', 'Sticker Pack SSST', 'sticker-pack-ssst', '10 stiker ilustrasi doodle vinyl tahan air, ukuran lembar A5, cutting presisi.', 29000, NULL, NULL, '/images/merch/sticker.svg', 'https://www.tokopedia.com', 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(15, 'TOKOPEDIA-SSST-004', 'Pin Enamel SSST', 'pin-enamel-ssst', 'Enamel lapis silver mengkilap, ukuran 6 x 2.4 cm, pin pengait ganda kokoh.', 39000, NULL, NULL, '/images/merch/pin.svg', 'https://www.tokopedia.com', 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(17, 'TOKOPEDIA-SSST-006', 'Korek Gas SSST', 'korek-gas-ssst', 'Korek gas isi ulang, sablon 1.5 x 8 cm dengan logo doodle SSST.', 15000, NULL, NULL, '/images/merch/lighter.svg', 'https://www.tokopedia.com', 1, '2026-12-24 01:14:23', '2026-12-24 01:14:23', '2026-12-24 01:14:23'),
(18, NULL, 'keychain', 'keychain', 'keychain ssst', 10000, NULL, NULL, NULL, NULL, 1, NULL, '2026-12-24 01:29:42', '2026-12-24 01:29:42'),
(19, NULL, 'Bandana', 'bandana', 'Bandana ssst', 20000, NULL, NULL, NULL, NULL, 1, NULL, '2026-12-24 01:30:26', '2026-12-24 01:30:26'),
(20, NULL, 'Bib magnet', 'bib-magnet', 'Bib Magnet ssst', 20000, NULL, NULL, NULL, NULL, 1, NULL, '2026-12-24 01:31:12', '2026-12-24 01:31:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(8, 'Admin SSST', 'admin@ssstcoffee.id', NULL, '$2y$12$Y7kmV5tLylR1AomgsgTvROhnM.lPCnt2UDQpVWTSvc8d8TdSae1Fm', '1RxGmUwvvGndaTyJu6iCOfeygfagzexdKTrwWtZMJEA6c6lK8Fq8hC6NmDng', '2026-12-24 01:14:23', '2026-12-24 01:14:23');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `analytics_events`
--
ALTER TABLE `analytics_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `analytics_events_menu_item_id_foreign` (`menu_item_id`),
  ADD KEY `analytics_events_product_id_foreign` (`product_id`),
  ADD KEY `analytics_events_type_index` (`type`),
  ADD KEY `analytics_events_visitor_key_index` (`visitor_key`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `hotspots`
--
ALTER TABLE `hotspots`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_code_unique` (`code`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `outlets`
--
ALTER TABLE `outlets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_tokopedia_id_index` (`tokopedia_id`);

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
-- AUTO_INCREMENT untuk tabel `analytics_events`
--
ALTER TABLE `analytics_events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hotspots`
--
ALTER TABLE `hotspots`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `outlets`
--
ALTER TABLE `outlets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `analytics_events`
--
ALTER TABLE `analytics_events`
  ADD CONSTRAINT `analytics_events_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `analytics_events_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
