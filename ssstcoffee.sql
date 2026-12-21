-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 09, 2026 at 10:56 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ssstcoffee`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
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
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `sort_order`, `created_at`, `updated_at`) VALUES
(9, 'SSST Coffee', 'coffee', 1, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(10, 'Classic Coffee', 'classic-coffee', 2, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(11, 'Others', 'others', 3, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(12, 'Mocktails', 'mocktails', 4, '2026-11-08 05:47:58', '2026-11-08 05:47:58');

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
-- Table structure for table `hotspots`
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
-- Dumping data for table `hotspots`
--

INSERT INTO `hotspots` (`id`, `label`, `title`, `description`, `target_section`, `action_text`, `x_percent`, `y_percent`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Outlet', 'Kedai SSST Coffee', 'Titik singgah utama dengan suasana hangat. Buka setiap hari dari 07.00 sampai 21.00 di Bandung.', '#outlet', 'Lihat outlet →', '17.50', '52.00', 1, '2026-11-03 10:48:04', '2026-11-03 10:48:04'),
(2, 'Merch', 'Bawa Pulang Merch', 'Totebag, tumbler stainless, sticker pack, dan printables resmi SSST via Tokopedia.', '#merch', 'Lihat merch →', '31.00', '59.00', 2, '2026-11-03 10:48:04', '2026-11-03 10:48:04'),
(3, 'Menu kopi', 'Menu kopi', 'Dari Ssst Kopi Susu sampai Magic. Menunya ringkas, jadi milihnya cepat.', '#menu', 'Lihat menu →', '41.50', '36.00', 3, '2026-11-03 10:48:04', '2026-11-03 10:48:04'),
(4, 'Post run pitstop', 'Post Run Pitstop', 'Tempat singgah pelari dan pejalan pagi buat rehidrasi dan segelas kopi dingin sehabis workout.', '#cerita', 'Baca cerita →', '53.50', '36.50', 4, '2026-11-03 10:48:04', '2026-11-03 10:48:04'),
(5, 'Lanjut ngobrol', 'Lanjut Ngobrol', 'Abis makan siang atau malam, mampir lanjut ngobrol santai tanpa mikir lama.', '#menu', 'Pilih kopi →', '73.50', '44.00', 5, '2026-11-03 10:48:04', '2026-11-03 10:48:04'),
(6, 'Quick stop', 'Quick Coffee Stop', 'Pesepeda & komuter: ambil take-away cepat dalam ritme mobilitas harianmu.', '#outlet', 'Cek lokasi →', '86.50', '41.00', 6, '2026-11-03 10:48:04', '2026-11-03 10:48:04');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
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
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price_ice`, `price_hot`, `price_half_liter`, `price_one_liter`, `is_available`, `sort_order`, `created_at`, `updated_at`) VALUES
(25, 9, 'Ssst Kopi Susu', 'Kopi susu signature SSST.', 20, 18, 50, 100, 1, 1, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(26, 9, 'Ssst Kopi BOLD', 'Kopi susu berkarakter pekat.', 23, NULL, 60, 115, 1, 2, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(27, 9, 'Ssst Kopi Almond', 'Gurih almond bertemu espresso.', 25, NULL, 65, 125, 1, 3, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(28, 9, 'Ssst Butterscotch', 'Manis karamel mentega yang creamy.', 25, NULL, 65, 125, 1, 4, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(29, 9, 'Ssst Caramel', 'Klasik karamel susu espresso.', 23, NULL, 65, 125, 1, 5, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(30, 9, 'Ssst Kopi Hitam', 'Kopi hitam bersih, dingin atau hangat.', 20, 18, NULL, NULL, 1, 6, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(31, 10, 'Short Black', 'Single shot espresso murni.', NULL, 25, NULL, NULL, 1, 1, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(32, 10, 'Long Black', 'Espresso di atas air panas.', 25, 25, NULL, NULL, 1, 2, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(33, 10, 'Filter / V60', 'Seduhan manual, karakter biji yang jujur.', 25, 25, NULL, NULL, 1, 3, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(34, 10, 'Piccolo', 'Espresso dengan susu sedikit, ringan.', NULL, 25, NULL, NULL, 1, 4, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(35, 10, 'Cappuccino', 'Espresso, susu, dan busa tebal.', 30, 25, NULL, NULL, 1, 5, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(36, 10, 'Latte', 'Espresso berpadu steamed milk.', 25, 25, NULL, NULL, 1, 6, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(37, 10, 'Magic', 'Double ristretto dan susu — favorit lokal.', 25, 25, NULL, NULL, 1, 7, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(38, 11, 'Chocolate Cream Java', 'Cokelat creamy dengan saji kaya.', 25, 25, NULL, NULL, 1, 1, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(39, 11, 'Matcha Latte', 'Matcha murni dengan susu lembut.', 25, 25, NULL, NULL, 1, 2, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(40, 11, 'Earlgrey Candy Milk Tea', 'Teh earl grey manis berbalut susu.', 20, NULL, NULL, NULL, 1, 3, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(41, 11, 'Earlgrey Tea', 'Teh hitam bergamot murni.', 20, NULL, NULL, NULL, 1, 4, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(42, 11, 'Sweet Maya', 'Manis dingin yang mudah disukai.', 25, NULL, NULL, NULL, 1, 5, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(43, 12, 'Essst A-mer', 'Mocktail signature dingin SSST.', 25, NULL, NULL, NULL, 1, 1, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(44, 12, 'Roots', 'Segar dengan sentuhan earthy.', 25, NULL, NULL, NULL, 1, 2, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(45, 12, 'Pine Oasis', 'Nanas menyegarkan di tengah hari.', 25, NULL, NULL, NULL, 1, 3, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(46, 12, 'Black Canary', 'Gelap, dingin, dan berani.', 25, NULL, NULL, NULL, 1, 4, '2026-11-08 05:47:58', '2026-11-08 05:47:58'),
(47, 12, 'Sweet Caroline', 'Manis klasik untuk penutup hari.', 25, NULL, NULL, NULL, 1, 5, '2026-11-08 05:47:58', '2026-11-08 05:47:58');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_11_03_000001_create_ssst_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `outlets`
--

CREATE TABLE `outlets` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bandung',
  `opening_hours` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '07.00 - 21.00',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `outlets`
--

INSERT INTO `outlets` (`id`, `name`, `address`, `city`, `opening_hours`, `phone`, `maps_url`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Cibeunying', 'Jl. Cibeunying Selatan No. 12, Cihapit, Kec. Bandung Wetan, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.google.com/?q=Bandung+Cibeunying', 1, '2026-11-03 10:48:04', '2026-11-08 05:33:51'),
(2, 'Buah Batu', 'Jl. Buah Batu No. 154, Turangga, Kec. Lengkong, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.google.com/?q=Bandung+Buah+Batu', 2, '2026-11-03 10:48:04', '2026-11-08 05:33:51'),
(3, 'Margahayu', 'Jl. Margahayu Raya Barat No. 88, Kec. Buahbatu, Kota Bandung', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.google.com/?q=Bandung+Margahayu', 3, '2026-11-03 10:48:04', '2026-11-08 05:33:51'),
(4, 'Pajajaran', 'Jl. Pajajaran No.37A, Pasir Kaliki, Kec. Cicendo, Kota Bandung, Jawa Barat 40171', 'Bandung', '07.00 - 21.00', '(62) 8715 6178 190', 'https://maps.google.com/?q=Jl.+Pajajaran+No.37A+Pasir+Kaliki+Cicendo+Bandung', 4, '2026-11-04 09:21:55', '2026-11-08 05:33:51');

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
-- Table structure for table `personal_access_tokens`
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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `tokopedia_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` bigint UNSIGNED NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tokopedia_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `tokopedia_id`, `name`, `slug`, `description`, `price`, `image_url`, `tokopedia_url`, `is_active`, `last_synced_at`, `created_at`, `updated_at`) VALUES
(1, 'TOKOPEDIA-SSST-001', 'Tumbler SSST', 'tumbler-ssst', 'Stainless steel double wall vacuum insulated, sablon ilustrasi SSST, tahan dingin 18 jam.', 149000, '/images/merch/tumbler.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58'),
(2, 'TOKOPEDIA-SSST-002', 'Totebag SSST', 'totebag-ssst', 'Kanvas tebal 14oz, sablon 21 x 23 cm, kuat muat laptop dan kebutuhan ngopi harian.', 89000, '/images/merch/totebag.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58'),
(3, 'TOKOPEDIA-SSST-003', 'Sticker Pack SSST', 'sticker-pack-ssst', '10 stiker ilustrasi doodle vinyl tahan air, ukuran lembar A5, cutting presisi.', 29000, '/images/merch/sticker.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58'),
(4, 'TOKOPEDIA-SSST-004', 'Pin Enamel SSST', 'pin-enamel-ssst', 'Enamel lapis silver mengkilap, ukuran 6 x 2.4 cm, pin pengait ganda kokoh.', 39000, '/images/merch/pin.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58'),
(5, 'TOKOPEDIA-SSST-005', 'Apron Barista SSST', 'apron-barista-ssst', 'Kanvas hitam drill tahan percikan kopi, sablon ilustrasi, strap kulit sintetis.', 129000, '/images/merch/apron.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58'),
(6, 'TOKOPEDIA-SSST-006', 'Korek Gas SSST', 'korek-gas-ssst', 'Korek gas isi ulang, sablon 1.5 x 8 cm dengan logo doodle SSST.', 15000, '/images/merch/lighter.svg', 'https://www.tokopedia.com', 1, '2026-11-08 05:47:58', '2026-11-03 10:48:04', '2026-11-08 05:47:58');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hotspots`
--
ALTER TABLE `hotspots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_category_id_foreign` (`category_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `outlets`
--
ALTER TABLE `outlets`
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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_tokopedia_id_index` (`tokopedia_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotspots`
--
ALTER TABLE `hotspots`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `outlets`
--
ALTER TABLE `outlets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
