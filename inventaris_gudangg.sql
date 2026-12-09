-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 08:28 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


-- --------------------------------------------------------

--
-- Table structure for table `adjustment_requests`
--

CREATE TABLE `adjustment_requests` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `stock_before` int UNSIGNED NOT NULL,
  `physical_stock` int UNSIGNED NOT NULL,
  `difference` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `submitted_by` int UNSIGNED NOT NULL,
  `reviewed_by` int UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Sepatu olahraga', 'Sepatu untuk lari dan latihan.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35'),
(2, 'Sepatu kasual', 'Sepatu harian untuk aktivitas santai.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35'),
(3, 'Sepatu sekolah', 'Sepatu harian untuk sekolah.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35'),
(5, 'Sepatu pria', 'Sepatu untuk pria.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(6, 'Sepatu wanita', 'Sepatu untuk wanita.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `borrower` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `borrowed_at` datetime NOT NULL,
  `due_at` date NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'borrowed',
  `returned_at` datetime DEFAULT NULL,
  `created_by` int UNSIGNED NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rak A', 'Rak utama barang olahraga.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35'),
(2, 'Rak B', 'Rak barang kasual dan sekolah.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35'),
(3, 'Area display', 'Area barang yang siap ditampilkan.', 1, '2026-11-27 12:11:35', '2026-11-27 12:11:35');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-11-27-000001', 'App\\Database\\Migrations\\CreateWarehouseTables', 'default', 'App', 1795756295, 1),
(2, '2026-11-27-000002', 'App\\Database\\Migrations\\CreateEmployeeChat', 'default', 'App', 1795771699, 2),
(3, '2020-12-28-223112', 'CodeIgniter\\Shield\\Database\\Migrations\\CreateAuthTables', 'default', 'CodeIgniter\\Shield', 1795776740, 3),
(4, '2021-07-04-041948', 'CodeIgniter\\Settings\\Database\\Migrations\\CreateSettingsTable', 'default', 'CodeIgniter\\Settings', 1795776740, 3),
(5, '2021-11-14-143905', 'CodeIgniter\\Settings\\Database\\Migrations\\AddContextColumn', 'default', 'CodeIgniter\\Settings', 1795776740, 3),
(6, '2026-07-20-181246', 'CodeIgniter\\Settings\\Database\\Migrations\\ConvertSqlsrvValueColumn', 'default', 'CodeIgniter\\Settings', 1795776740, 3),
(7, '2026-11-27-000003', 'App\\Database\\Migrations\\SyncUsersToShield', 'default', 'App', 1795776740, 3),
(8, '2026-12-09-000004', 'App\\Database\\Migrations\\CreateStockChangeRequests', 'default', 'App', 1796790000, 4);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int UNSIGNED NOT NULL,
  `code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `brand` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shoe_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pasang',
  `minimum_stock` int UNSIGNED NOT NULL DEFAULT '0',
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `location_id` int UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `category_id`, `brand`, `shoe_type`, `size`, `unit`, `minimum_stock`, `stock`, `location_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 'PUM-040', 'Puma Interflex Modern', 1, 'Puma', 'Running', '40', 'pasang', 6, 20, 1, 'Sepatu lari Puma.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(8, 'ADI-040', 'Adidas Switch Move', 1, 'Adidas', 'Running', '40', 'pasang', 6, 18, 1, 'Sepatu lari Adidas.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(9, 'PUM-041', 'Puma Accent', 1, 'Puma', 'Running', '41', 'pasang', 5, 15, 1, 'Sepatu lari Puma.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(10, 'PUM-042', 'Puma Flyer Runner', 1, 'Puma', 'Running', '42', 'pasang', 5, 15, 1, 'Sepatu lari Puma.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(11, 'ADI-041', 'Adidas Runfalcon 5', 1, 'Adidas', 'Running', '41', 'pasang', 6, 18, 1, 'Sepatu lari Adidas.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(12, 'PUM-038', 'Puma Prowl Slip-on Women''s Running Shoes', 6, 'Puma', 'Running', '38', 'pasang', 4, 12, 1, 'Sepatu lari wanita model slip-on.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(13, 'PUM-039', 'Puma Softride Clean V2', 1, 'Puma', 'Running', '39', 'pasang', 6, 20, 1, 'Sepatu lari Puma.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(14, 'PUM-043', 'Puma Flyer Runner Mesh', 1, 'Puma', 'Running', '43', 'pasang', 5, 15, 1, 'Sepatu lari Puma berbahan mesh.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(15, 'ADI-042', 'Adidas Galaxy 7', 1, 'Adidas', 'Running', '42', 'pasang', 5, 15, 1, 'Sepatu lari Adidas.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(16, 'HOK-038', 'Hoka Clifton 10 Wide Women''s', 6, 'Hoka', 'Running', '38', 'pasang', 3, 6, 1, 'Sepatu lari premium wanita dengan bantalan tebal dan ukuran lebar (D-width).', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(17, 'HOK-039', 'Hoka Mach X 3 Women''s Running', 6, 'Hoka', 'Running', '39', 'pasang', 3, 5, 1, 'Sepatu super trainer wanita untuk latihan kecepatan dan lari jarak jauh.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(18, 'NBL-042', 'New Balance Fresh Foam X More v6 Men''s Running Shoes', 5, 'New Balance', 'Running', '42', 'pasang', 3, 6, 1, 'Sepatu lari pria dengan bantalan maksimal Fresh Foam X.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(19, 'REE-043', 'Reebok Cityride Men''s Running Shoes', 5, 'Reebok', 'Running', '43', 'pasang', 4, 10, 1, 'Sepatu lari pria bergaya athleisure dengan desain bootie.', 1, '2026-12-08 10:00:00', '2026-12-08 10:00:00'),
(20, 'SKE-101', 'Skechers Go Walk Max Men''s Walking Shoes', 5, 'Skechers', 'Walking', '42', 'pasang', 4, 12, 1, 'Sepatu jalan pria dengan upper engineered flat knit bungee dan sol tebal putih.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(21, 'SKE-102', 'Skechers Bobs Skillz Women''s Sneaker', 2, 'Skechers', 'Casual', '38', 'pasang', 4, 10, 2, 'Sneaker wanita dengan upper engineered knit berlapis TPU dan sol bergelombang.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(22, 'SKE-103', 'Skechers Slip-Ins Bobs B Flex 2.0 Men''s Sneakers', 2, 'Skechers', 'Slip-on', '41', 'pasang', 5, 15, 2, 'Sneakers pria dengan teknologi Slip-Ins dan upper engineered knit bungee.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(23, 'SKE-104', 'Skechers Dynamight 2.0 Women''s Training Shoes', 6, 'Skechers', 'Training', '39', 'pasang', 4, 10, 1, 'Sepatu latihan wanita berbahan mesh dan sintetis dengan insole Memory Foam.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(24, 'SKE-105', 'Skechers Bobs Moda Flex Women''s Lifestyle Shoes', 2, 'Skechers', 'Casual', '37', 'pasang', 4, 10, 2, 'Sepatu lifestyle wanita ringan dengan upper engineered knit.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(25, 'SKE-106', 'Skechers Summits Men''s Training Shoes', 5, 'Skechers', 'Training', '43', 'pasang', 4, 12, 1, 'Sepatu latihan pria slip-on berbahan diamond mesh bungee dengan Memory Foam.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(26, 'SKE-107', 'Skechers Slip-Ins Ultra Flex 4.0 Men''s Training Shoes', 5, 'Skechers', 'Training', '42', 'pasang', 4, 10, 1, 'Sepatu latihan pria Slip-Ins berbahan Stretch Fit Knit.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(27, 'SKE-108', 'Skechers Slip-Ins D''Lux Walker 3.0 Men''s Training Shoes', 5, 'Skechers', 'Training', '44', 'pasang', 3, 8, 1, 'Sepatu latihan pria Slip-Ins dengan Stretch Knit dan Air-Cooled Memory Foam.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(28, 'SKE-109', 'Skechers Slip-Ins Ultra Flex 3.0 Women''s Sneaker', 2, 'Skechers', 'Casual', '40', 'pasang', 4, 10, 2, 'Sneaker wanita Slip-Ins berbahan Stretch Fit engineered knit.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(29, 'SKE-110', 'Skechers Go Run Elevate 2.0 Men''s Sneaker', 5, 'Skechers', 'Running', '42', 'pasang', 3, 8, 1, 'Sepatu lari pria model slip-ins tanpa tali.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(30, 'SKE-111', 'Skechers Go Run Consistent 2.0 Men''s Sneaker', 5, 'Skechers', 'Running', '43', 'pasang', 3, 8, 1, 'Sepatu lari pria dengan stabilitas ekstra.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(31, 'SKE-112', 'Skechers Bounder 2.0 Men''s Sneakers', 2, 'Skechers', 'Casual', '41', 'pasang', 4, 10, 2, 'Sneakers pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(32, 'SKE-113', 'Skechers Uno Lite Men''s Sneakers', 2, 'Skechers', 'Casual', '42', 'pasang', 4, 10, 2, 'Sneakers pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(33, 'SKE-114', 'Skechers Vapor Foam Men''s Sneakers', 2, 'Skechers', 'Slip-on', '43', 'pasang', 4, 10, 2, 'Sneakers slip-on pria berbahan stretch knit.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(34, 'SKE-115', 'Skechers Slip-Ins Virtue Women''s Sneaker', 2, 'Skechers', 'Casual', '39', 'pasang', 3, 8, 2, 'Sneaker wanita Slip-Ins.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(35, 'SKE-116', 'Skechers Jade Men''s Training Shoes', 5, 'Skechers', 'Training', '44', 'pasang', 3, 8, 1, 'Sepatu latihan pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(36, 'CON-101', 'Converse Day One Court Unisex Sneakers', 2, 'Converse', 'Casual', '40', 'pasang', 4, 12, 2, 'Sneakers unisex warna White/White/Black.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(37, 'DIA-101', 'Diadora Reidor Men''s Lifestyle Shoes', 2, 'Diadora', 'Casual', '42', 'pasang', 4, 12, 2, 'Sepatu lifestyle pria warna Navy.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(38, 'AIR-101', 'Airwalk Gira Men''s Lifestyle Shoes', 2, 'Airwalk', 'Casual', '41', 'pasang', 4, 12, 2, 'Sepatu lifestyle pria warna Grey.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(39, 'NIK-101', 'Nike Free 2025 Men''s Road Running Shoes', 5, 'Nike', 'Running', '42', 'pasang', 3, 6, 1, 'Sepatu lari jalan raya pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(40, 'NIK-102', 'Nike Run Defy Men''s Road Running Shoes', 5, 'Nike', 'Running', '43', 'pasang', 3, 8, 1, 'Sepatu lari jalan raya pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(41, 'NIK-103', 'Nike Revolution 8 Men''s Road Running Shoes', 5, 'Nike', 'Running', '41', 'pasang', 3, 8, 1, 'Sepatu lari jalan raya pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(42, 'NBL-101', 'New Balance 430 v3 Men''s Running Shoes', 5, 'New Balance', 'Running', '42', 'pasang', 3, 8, 1, 'Sepatu lari pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(43, 'NBL-102', 'New Balance 411 v3 Men''s Running Shoes', 5, 'New Balance', 'Running', '43', 'pasang', 3, 8, 1, 'Sepatu lari pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(44, 'NBL-103', 'New Balance 373 Men''s Sneakers Shoes', 2, 'New Balance', 'Casual', '41', 'pasang', 3, 8, 2, 'Sneakers pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(45, 'NBL-104', 'New Balance 408 Unisex Sneakers Shoes', 2, 'New Balance', 'Casual', '40', 'pasang', 3, 8, 2, 'Sneakers kasual unisex bergaya retro, terinspirasi sepatu lari era 2000-an.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(46, 'NBL-105', 'New Balance 237 Men''s Sneakers Shoes', 2, 'New Balance', 'Casual', '42', 'pasang', 3, 8, 2, 'Sneakers pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(47, 'PUM-101', 'Puma Smash V2 L Men''s Sneaker Shoes', 2, 'Puma', 'Casual', '41', 'pasang', 4, 10, 2, 'Sneaker pria berdesain klasik terinspirasi sepatu tenis.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(48, 'PUM-102', 'Puma Court Ultra Lite Men Lifestyle Shoes', 2, 'Puma', 'Casual', '42', 'pasang', 4, 10, 2, 'Sepatu lifestyle pria.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(49, 'ADI-101', 'Adidas Litecourt Men''s Shoes White', 2, 'Adidas', 'Casual', '43', 'pasang', 4, 10, 2, 'Sepatu pria warna putih untuk olahraga dan sehari-hari.', 1, '2026-12-08 11:00:00', '2026-12-08 11:00:00'),
(50, 'HOK-101', 'Hoka Skyflow Women''s Running', 6, 'Hoka', 'Running', '38', 'pasang', 3, 5, 1, 'Sepatu lari daily trainer wanita berbantalan maksimal dengan busa EVA superkritis dan drop 5 mm.', 1, '2026-12-08 12:00:00', '2026-12-08 12:00:00'),
(51, 'HOK-102', 'Hoka Speedgoat 6 Women''s Running Shoes', 6, 'Hoka', 'Trail', '39', 'pasang', 3, 5, 1, 'Sepatu trail running wanita dengan outsole Vibram Megagrip untuk medan tidak rata.', 1, '2026-12-08 12:00:00', '2026-12-08 12:00:00'),
(52, 'HOK-103', 'Hoka Kawana 2 Women''s Lifestyle', 6, 'Hoka', 'Running', '37', 'pasang', 3, 5, 1, 'Sepatu serbaguna wanita untuk lari santai, gym, dan harian dengan upper single-layer mesh.', 1, '2026-12-08 12:00:00', '2026-12-08 12:00:00'),
(53, 'SKE-117', 'Skechers Skech Cloud Women''s Training Shoes', 6, 'Skechers', 'Training', '40', 'pasang', 3, 8, 1, 'Sepatu latihan wanita berupper mesh lace-up dengan Air-Cooled Memory Foam.', 1, '2026-12-08 12:00:00', '2026-12-08 12:00:00'),
(54, 'SKE-118', 'Skechers D''Lux Walker Women''s Fitness Shoes', 6, 'Skechers', 'Training', '38', 'pasang', 3, 8, 1, 'Sneaker walking slip-on wanita Stretch Fit dengan Air-Cooled Memory Foam.', 1, '2026-12-08 12:00:00', '2026-12-08 12:00:00'),
(55, 'SEK-BAT-41', 'Bata Sepatu Sekolah Pria Hitam Tali', 3, 'Bata', 'Casual', '41', 'pasang', 4, 12, 2, 'Sepatu sekolah pria hitam model tali.', 1, '2026-12-08 12:30:00', '2026-12-08 12:30:00'),
(56, 'SEK-ARD-42', 'Ardiles Sepatu Sekolah Pria Hitam Basic', 3, 'Ardiles', 'Casual', '42', 'pasang', 4, 10, 2, 'Sepatu sekolah pria hitam basic.', 1, '2026-12-08 12:30:00', '2026-12-08 12:30:00'),
(57, 'SEK-EGL-37', 'Eagle Sepatu Sekolah Wanita Hitam Velcro', 3, 'Eagle', 'Casual', '37', 'pasang', 4, 10, 2, 'Sepatu sekolah wanita hitam model velcro.', 1, '2026-12-08 12:30:00', '2026-12-08 12:30:00'),
(58, 'SEK-FLA-38', 'Fladeo Sepatu Sekolah Wanita Hitam', 3, 'Fladeo', 'Casual', '38', 'pasang', 4, 10, 2, 'Sepatu sekolah wanita hitam basic.', 1, '2026-12-08 12:30:00', '2026-12-08 12:30:00'),
(59, 'SEK-SPO-39', 'Spotec Sepatu Sekolah Hitam Unisex', 3, 'Spotec', 'Casual', '39', 'pasang', 4, 10, 2, 'Sepatu sekolah hitam unisex.', 1, '2026-12-08 12:30:00', '2026-12-08 12:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `value` text COLLATE utf8mb4_general_ci,
  `type` varchar(31) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'string',
  `context` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shield_groups_users`
--

CREATE TABLE `shield_groups_users` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shield_groups_users`
--

INSERT INTO `shield_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(10, 1, 'staff', '2026-11-27 18:46:26'),
(11, 2, 'manager', '2026-11-27 18:46:26'),
(12, 3, 'owner', '2026-11-27 18:46:26');

-- --------------------------------------------------------

--
-- Table structure for table `shield_identities`
--

CREATE TABLE `shield_identities` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `secret` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `secret2` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expires` datetime DEFAULT NULL,
  `extra` text COLLATE utf8mb4_general_ci,
  `force_reset` tinyint(1) NOT NULL DEFAULT '0',
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shield_identities`
--

INSERT INTO `shield_identities` (`id`, `user_id`, `type`, `name`, `secret`, `secret2`, `expires`, `extra`, `force_reset`, `last_used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'email_password', 'arga.wicaksana@inventaris.test', 'arga.wicaksana@inventaris.test', '$2y$12$DjWaQLLB/5M63kCH1rxnae/pbyk9NONM/toXvdJLMaB2Q7D0fzUim', NULL, NULL, 0, '2026-11-27 18:53:51', '2026-11-27 17:52:20', '2026-11-27 18:53:51'),
(2, 2, 'email_password', 'nadira.kencana@inventaris.test', 'nadira.kencana@inventaris.test', '$2y$12$J7GTJszAZ7Ovqo3YWC5.iOQ8lqeqCm0Rxo80xLzt5nptyV/CCk2Za', NULL, NULL, 0, '2026-11-30 15:14:50', '2026-11-27 17:52:20', '2026-11-30 15:14:50'),
(3, 3, 'email_password', 'raka.adinata@inventaris.test', 'raka.adinata@inventaris.test', '$2y$12$t2FE9zkgQdoRKFZtLJ264uUHCSUSqvOdfH0L3lw3ocMuiSA1osvhy', NULL, NULL, 0, '2026-11-30 15:11:38', '2026-11-27 17:52:20', '2026-11-30 15:11:38');

-- --------------------------------------------------------

--
-- Table structure for table `shield_logins`
--

CREATE TABLE `shield_logins` (
  `id` int UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `identifier` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shield_logins`
--

INSERT INTO `shield_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'email_password', 'raka.adinata@inventaris.test', 3, '2026-11-27 18:42:06', 1),
(4, '127.0.0.1', 'curl/8.22.0', 'email_password', 'arga.wicaksana@inventaris.test', 1, '2026-11-27 18:47:16', 1),
(5, '127.0.0.1', 'curl/8.22.0', 'email_password', 'nadira.kencana@inventaris.test', 2, '2026-11-27 18:48:15', 1),
(6, '127.0.0.1', 'curl/8.22.0', 'email_password', 'raka.adinata@inventaris.test', 3, '2026-11-27 18:48:16', 1),
(7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'email_password', 'arga.wicaksana@inventaris.test', 1, '2026-11-27 18:53:51', 1),
(8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'email_password', 'raka.adinata@inventaris.test', 3, '2026-11-30 15:11:38', 1),
(9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'email_password', 'nadira.kencana@inventaris.test', 2, '2026-11-30 15:14:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `shield_permissions_users`
--

CREATE TABLE `shield_permissions_users` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `permission` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shield_remember_tokens`
--

CREATE TABLE `shield_remember_tokens` (
  `id` int UNSIGNED NOT NULL,
  `selector` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `hashedValidator` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `expires` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shield_token_logins`
--

CREATE TABLE `shield_token_logins` (
  `id` int UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `identifier` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shield_users`
--

CREATE TABLE `shield_users` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status_message` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `last_active` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shield_users`
--

INSERT INTO `shield_users` (`id`, `username`, `status`, `status_message`, `active`, `last_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'employee-1', NULL, NULL, 1, NULL, '2026-11-27 12:11:35', '2026-11-27 18:46:26', NULL),
(2, 'employee-2', NULL, NULL, 1, NULL, '2026-11-27 12:11:35', '2026-11-27 18:46:26', NULL),
(3, 'employee-3', NULL, NULL, 1, NULL, '2026-11-27 12:11:35', '2026-11-27 18:46:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `type` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `stock_delta` int NOT NULL DEFAULT '0',
  `stock_before` int UNSIGNED NOT NULL,
  `stock_after` int UNSIGNED NOT NULL,
  `source_location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination_location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` int UNSIGNED DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_by` int UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `type`, `quantity`, `stock_delta`, `stock_before`, `stock_after`, `source_location`, `destination_location`, `reference_type`, `reference_id`, `note`, `created_by`, `created_at`) VALUES
(33, 7, 'inbound', 20, 20, 0, 20, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(34, 8, 'inbound', 18, 18, 0, 18, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(35, 9, 'inbound', 15, 15, 0, 15, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(36, 10, 'inbound', 15, 15, 0, 15, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(37, 11, 'inbound', 18, 18, 0, 18, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(38, 12, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(39, 13, 'inbound', 20, 20, 0, 20, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(40, 14, 'inbound', 15, 15, 0, 15, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(41, 15, 'inbound', 15, 15, 0, 15, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(42, 16, 'inbound', 6, 6, 0, 6, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(43, 17, 'inbound', 5, 5, 0, 5, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(44, 18, 'inbound', 6, 6, 0, 6, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(45, 19, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 10:00:00'),
(46, 20, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(47, 21, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(48, 22, 'inbound', 15, 15, 0, 15, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(49, 23, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(50, 24, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(51, 25, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(52, 26, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(53, 27, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(54, 28, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(55, 29, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(56, 30, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(57, 31, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(58, 32, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(59, 33, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(60, 34, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(61, 35, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(62, 36, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(63, 37, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(64, 38, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(65, 39, 'inbound', 6, 6, 0, 6, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(66, 40, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(67, 41, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(68, 42, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(69, 43, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(70, 44, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(71, 45, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(72, 46, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(73, 47, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(74, 48, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(75, 49, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 11:00:00'),
(76, 50, 'inbound', 5, 5, 0, 5, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 12:00:00'),
(77, 51, 'inbound', 5, 5, 0, 5, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 12:00:00'),
(78, 52, 'inbound', 5, 5, 0, 5, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 12:00:00'),
(79, 53, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 12:00:00'),
(80, 54, 'inbound', 8, 8, 0, 8, 'Saldo awal', 'Rak A', 'opening', NULL, 'Saldo awal barang baru dari katalog Sport Station.', 2, '2026-12-08 12:00:00'),
(81, 55, 'inbound', 12, 12, 0, 12, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal sepatu sekolah baru.', 2, '2026-12-08 12:30:00'),
(82, 56, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal sepatu sekolah baru.', 2, '2026-12-08 12:30:00'),
(83, 57, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal sepatu sekolah baru.', 2, '2026-12-08 12:30:00'),
(84, 58, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal sepatu sekolah baru.', 2, '2026-12-08 12:30:00'),
(85, 59, 'inbound', 10, 10, 0, 10, 'Saldo awal', 'Rak B', 'opening', NULL, 'Saldo awal sepatu sekolah baru.', 2, '2026-12-08 12:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Arga Wicaksana', 'arga.wicaksana@inventaris.test', '$2y$12$DjWaQLLB/5M63kCH1rxnae/pbyk9NONM/toXvdJLMaB2Q7D0fzUim', 'staff', 1, '2026-11-27 18:53:51', '2026-11-27 12:11:35', '2026-11-27 18:53:51'),
(2, 'Nadira Kencana', 'nadira.kencana@inventaris.test', '$2y$12$J7GTJszAZ7Ovqo3YWC5.iOQ8lqeqCm0Rxo80xLzt5nptyV/CCk2Za', 'manager', 1, '2026-11-30 15:14:50', '2026-11-27 12:11:35', '2026-11-30 15:14:50'),
(3, 'Raka Adinata', 'raka.adinata@inventaris.test', '$2y$12$t2FE9zkgQdoRKFZtLJ264uUHCSUSqvOdfH0L3lw3ocMuiSA1osvhy', 'owner', 1, '2026-11-30 15:11:38', '2026-11-27 12:11:35', '2026-11-30 15:11:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adjustment_requests`
--
ALTER TABLE `adjustment_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adjustment_requests_product_id_foreign` (`product_id`),
  ADD KEY `adjustment_requests_submitted_by_foreign` (`submitted_by`),
  ADD KEY `adjustment_requests_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `status_dibuat_pada` (`status`,`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_product_id_foreign` (`product_id`),
  ADD KEY `loans_created_by_foreign` (`created_by`),
  ADD KEY `status_due_at` (`status`,`due_at`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shield_groups_users`
--
ALTER TABLE `shield_groups_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shield_groups_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `shield_identities`
--
ALTER TABLE `shield_identities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_secret` (`type`,`secret`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `shield_logins`
--
ALTER TABLE `shield_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `shield_permissions_users`
--
ALTER TABLE `shield_permissions_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shield_permissions_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `shield_remember_tokens`
--
ALTER TABLE `shield_remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `selector` (`selector`),
  ADD KEY `shield_remember_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `shield_token_logins`
--
ALTER TABLE `shield_token_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `shield_users`
--
ALTER TABLE `shield_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id_created_at` (`product_id`,`created_at`),
  ADD KEY `type_created_at` (`type`,`created_at`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adjustment_requests`
--
ALTER TABLE `adjustment_requests`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shield_groups_users`
--
ALTER TABLE `shield_groups_users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `shield_identities`
--
ALTER TABLE `shield_identities`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `shield_logins`
--
ALTER TABLE `shield_logins`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `shield_permissions_users`
--
ALTER TABLE `shield_permissions_users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shield_remember_tokens`
--
ALTER TABLE `shield_remember_tokens`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shield_token_logins`
--
ALTER TABLE `shield_token_logins`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shield_users`
--
ALTER TABLE `shield_users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adjustment_requests`
--
ALTER TABLE `adjustment_requests`
  ADD CONSTRAINT `adjustment_requests_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `adjustment_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `adjustment_requests_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `loans_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `products_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `shield_groups_users`
--
ALTER TABLE `shield_groups_users`
  ADD CONSTRAINT `shield_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `shield_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shield_identities`
--
ALTER TABLE `shield_identities`
  ADD CONSTRAINT `shield_identities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `shield_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shield_permissions_users`
--
ALTER TABLE `shield_permissions_users`
  ADD CONSTRAINT `shield_permissions_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `shield_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shield_remember_tokens`
--
ALTER TABLE `shield_remember_tokens`
  ADD CONSTRAINT `shield_remember_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `shield_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

-- --------------------------------------------------------

--
-- Table structure for table `stock_change_requests`
--

CREATE TABLE `stock_change_requests` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` int UNSIGNED NOT NULL,
  `type` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `source_location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination_location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `borrower` varchar(140) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_at` date DEFAULT NULL,
  `loan_id` int UNSIGNED DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `submitted_by` int UNSIGNED NOT NULL,
  `reviewed_by` int UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_change_requests_status_created_at_index` (`status`,`created_at`),
  KEY `stock_change_requests_loan_id_status_index` (`loan_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `stock_change_requests`
  ADD CONSTRAINT `stock_change_requests_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_change_requests_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_change_requests_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `stock_change_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
