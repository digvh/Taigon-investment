-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2026 at 04:34 PM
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
-- Database: `taigon_investment`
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
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 5, 35, 3, '2026-07-28 21:52:49', '2026-07-28 22:44:28'),
(2, 5, 34, 1, '2026-07-28 22:03:15', '2026-07-28 22:03:15');

-- --------------------------------------------------------

--
-- Table structure for table `categore`
--

CREATE TABLE `categore` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categories_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'default-category.jpg',
  `description` text DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categore`
--

INSERT INTO `categore` (`id`, `categories_name`, `image`, `description`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Laptops - Dell', 'image/laptops.jpg', 'High-performance Dell laptops for business and personal use', 1, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(2, 'Laptops - HP', 'image/laptops.jpg', 'Reliable HP laptops with latest processors', 2, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(3, 'Laptops - Lenovo', 'image/laptops.jpg', 'Durable Lenovo laptops for professional use', 3, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(4, 'Laptops - Apple MacBook', 'image/laptops.jpg', 'Premium Apple MacBooks for creative professionals', 4, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(5, 'Desktop Computers', 'image/desktop.jpg', 'Powerful desktop computers for home and office', 5, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(6, 'Printers & Scanners', 'image/printers.jpg', 'Quality printers and scanners for all your needs', 6, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(7, 'CCTV Cameras', 'image/cctv.jpg', 'High-definition surveillance cameras', 7, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(8, 'Network Equipment', 'image/network.jpg', 'Networking solutions including routers, switches, and access points', 8, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(9, 'Computer Spare Parts', 'image/spares.jpg', 'Genuine computer components and spare parts', 9, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32'),
(10, 'IT Accessories', 'image/accessories.jpg', 'Essential computer accessories and peripherals', 10, 'active', '2026-06-08 21:40:32', '2026-06-08 21:40:32');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `couriers`
--

CREATE TABLE `couriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_type` varchar(255) DEFAULT NULL,
  `license_plate` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','on_leave') NOT NULL DEFAULT 'active',
  `assigned_zone` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `total_deliveries` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `previous_quantity` int(11) NOT NULL,
  `new_quantity` int(11) NOT NULL,
  `change_type` enum('add','subtract','order','restock','adjustment') NOT NULL,
  `quantity_changed` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `changed_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"8b05edee-54b9-423f-8c31-548b828d11ef\",\"displayName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"command\":\"O:25:\\\"App\\\\Jobs\\\\SendWelcomeEmail\\\":1:{s:4:\\\"user\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}\",\"batchId\":null},\"createdAt\":1785039002,\"delay\":null}', 0, NULL, 1785039002, 1785039002),
(2, 'default', '{\"uuid\":\"42feb7cf-698f-4e9d-a0f3-1e73a7fcb417\",\"displayName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"command\":\"O:25:\\\"App\\\\Jobs\\\\SendWelcomeEmail\\\":1:{s:4:\\\"user\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}\",\"batchId\":null},\"createdAt\":1785043410,\"delay\":null}', 0, NULL, 1785043410, 1785043410),
(3, 'default', '{\"uuid\":\"8d880077-1172-4777-8512-b73c56852d85\",\"displayName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"command\":\"O:25:\\\"App\\\\Jobs\\\\SendWelcomeEmail\\\":1:{s:4:\\\"user\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}\",\"batchId\":null},\"createdAt\":1785248352,\"delay\":null}', 0, NULL, 1785248352, 1785248352),
(4, 'default', '{\"uuid\":\"32911f9b-bbe7-4ac2-afeb-2c36dd9c081c\",\"displayName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWelcomeEmail\",\"command\":\"O:25:\\\"App\\\\Jobs\\\\SendWelcomeEmail\\\":1:{s:4:\\\"user\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}\",\"batchId\":null},\"createdAt\":1785249617,\"delay\":null}', 0, NULL, 1785249617, 1785249617);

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_07_14_093349_create_users_table', 1),
(4, '2026_07_14_162740_create_categore_table', 1),
(5, '2026_07_18_194810_create_products_table', 1),
(6, '2026_07_18_194958_create_orders_table', 1),
(7, '2026_07_18_195157_create_order_items_table', 1),
(8, '2026_07_18_195254_create_carts_table', 1),
(9, '2026_07_18_195333_create_stock_movements_table', 1),
(10, '2026_07_18_195445_create_order_status_histories_table', 1),
(11, '2026_07_18_195521_create_couriers_table', 1),
(12, '2026_07_18_195600_create_contact_messages_table', 1),
(13, '2026_07_18_195645_create_inventory_logs_table', 1),
(14, '2026_07_18_195731_create_service_requests_table', 1),
(15, '2026_07_24_164635_add_username_and_google_id_to_users_table', 2),
(16, '2026_07_25_170757_add_username_to_users_table', 3),
(17, '2026_07_26_033909_add_username_and_google_id_to_users_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tracking_id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `address` text DEFAULT NULL,
  `order_status` enum('Pending','Processing','Shipped','Delivered','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `courier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notification_method` varchar(255) NOT NULL DEFAULT 'email',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status_histories`
--

CREATE TABLE `order_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `changed_by` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `category` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `warranty_months` int(11) NOT NULL DEFAULT 12,
  `status` enum('active','inactive','out_of_stock') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `quantity`, `category`, `image`, `brand`, `model`, `warranty_months`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dell XPS 15', '15.6\" 4K OLED Display, Intel Core i7-12700H, 16GB RAM, 1TB SSD, NVIDIA RTX 3050 Ti', 2500000.00, 10, 'Laptops - Dell', 'storage/dell-xps.jpg', 'Dell', 'XPS 15', 24, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:48'),
(2, 'Dell Latitude 5420', '14\" FHD, Intel Core i5-1135G7, 8GB RAM, 256GB SSD, Windows 11 Pro', 1200000.00, 15, 'Laptops - Dell', 'storage/dell-latitude.jpg', 'Dell', 'Latitude 5420', 24, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(3, 'HP Spectre x360', '13.5\" 3K2K Touch Display, Intel Core i7-1255U, 16GB RAM, 512GB SSD', 2200000.00, 8, 'Laptops - HP', 'storage/hp-spectre.jpg', 'HP', 'Spectre x360', 24, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(4, 'HP EliteBook 840 G8', '14\" FHD, Intel Core i7-1165G7, 16GB RAM, 512GB SSD', 1800000.00, 12, 'Laptops - HP', 'storage/hp-elitebook.jpg', 'HP', 'EliteBook 840 G8', 24, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(5, 'Lenovo ThinkPad X1 Carbon', '14\" WUXGA, Intel Core i7-1260P, 16GB RAM, 512GB SSD', 2100000.00, 12, 'Laptops - Lenovo', 'storage/lenovo-thinkpad.jpg', 'Lenovo', 'ThinkPad X1 Carbon', 36, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(6, 'Lenovo IdeaPad 3', '15.6\" FHD, AMD Ryzen 5 5500U, 8GB RAM, 256GB SSD', 750000.00, 20, 'Laptops - Lenovo', 'storege/lenovo-ideapad.jpg', 'Lenovo', 'IdeaPad 3', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(7, 'Apple MacBook Pro 14\"', 'M2 Pro Chip, 16GB RAM, 512GB SSD, 14-inch Liquid Retina XDR', 3200000.00, 5, 'Laptops - Apple MacBook', 'storage/macbook-pro.jpg', 'Apple', 'MacBook Pro 14\"', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(8, 'Apple MacBook Air 13\"', 'M2 Chip, 8GB RAM, 256GB SSD, 13.6-inch Liquid Retina', 1900000.00, 8, 'Laptops - Apple MacBook', 'storage/macbook-air.jpg', 'Apple', 'MacBook Air 13\"', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(9, 'Dell OptiPlex 3090 Desktop', 'Intel Core i5-11400, 8GB RAM, 256GB SSD, Windows 11 Pro', 850000.00, 7, 'Desktop Computers', 'storage/WhatsApp%20Image%202026-06-06%20at%2008.34.47%20(2).jpeg', 'Dell', 'OptiPlex 3090', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(10, 'HP ProDesk 400 G7', 'Intel Core i5-10500, 8GB RAM, 256GB SSD, DOS', 650000.00, 10, 'Desktop Computers', 'storage/hp-prodesk.jpg', 'HP', 'ProDesk 400 G7', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(11, 'HP LaserJet Pro M404dn', 'Monochrome Laser Printer, Print Speed: 40ppm, Duplex Printing', 850000.00, 15, 'Printers & Scanners', 'storage/hp-printer.jpg', 'HP', 'LaserJet Pro M404dn', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(12, 'HP OfficeJet Pro 9025e', 'All-in-One Printer, Print/Copy/Scan/Fax, Auto Document Feeder', 450000.00, 10, 'Printers & Scanners', 'storage/hp-officejet.jpg', 'HP', 'OfficeJet Pro 9025e', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(13, 'Canon imageCLASS MF445dw', 'Monochrome All-in-One, Print/Copy/Scan/Fax, Duplex Printing', 550000.00, 8, 'Printers & Scanners', 'storage/canon-printer.jpg', 'Canon', 'imageCLASS MF445dw', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(14, 'Hikvision 4MP CCTV Camera', '4MP IR Bullet Camera, 30m Night Vision, IP67 Weatherproof', 180000.00, 30, 'CCTV Cameras', 'storage/Hikvision 4MP CCTV Camera.jpg', 'Hikvision', 'DS-2CE12DFT-PIR', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(15, 'Hikvision 8MP CCTV Camera', '8MP 4K IR Bullet Camera, 40m Night Vision, Smart Hybrid Light', 320000.00, 20, 'CCTV Cameras', 'storage/hikvision-8mp.jpg', 'Hikvision', 'DS-2CE72HFT-PIR', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(16, 'Dahua 5MP CCTV Camera', '5MP IR Eyeball Camera, 30m Night Vision, IP67', 220000.00, 25, 'CCTV Cameras', 'storage/dahua-camera.jpg', 'Dahua', 'DH-HAC-HDW1500TL', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(17, 'TP-Link Gigabit Router', 'AC1200 Wireless Dual-Band Router, 4 Gigabit Ports, VPN Support', 120000.00, 25, 'Network Equipment', 'storage/tplink-router.jpg', 'TP-Link', 'Archer C6', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(18, 'TP-Link 24-Port Switch', '24-Port Gigabit Unmanaged Switch, Plug and Play', 250000.00, 10, 'Network Equipment', 'storage/tplink-switch.jpg', 'TP-Link', 'TL-SG1024', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(19, 'Ubiquiti UniFi AP AC Pro', 'Enterprise Wi-Fi Access Point, 2.4/5GHz, 450Mbps', 280000.00, 12, 'Network Equipment', 'storage/unifi-ap.jpg', 'Ubiquiti', 'UAP-AC-Pro', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(20, 'Intel Core i7-12700K', '12th Gen Intel Core i7-12700K, 12 Cores, Up to 5.0GHz, LGA1700', 550000.00, 20, 'Computer Spare Parts', 'storage/Intel Core i7-12700K.jpg', 'Intel', 'Core i7-12700K', 36, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(21, 'Intel Core i5-12400', '12th Gen Intel Core i5-12400, 6 Cores, Up to 4.4GHz, LGA1700', 320000.00, 25, 'Computer Spare Parts', 'storage/Intel Core i5-12400.jpg', 'Intel', 'Core i5-12400', 36, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(22, 'Kingston 16GB DDR4 RAM', '16GB DDR4 3200MHz Desktop Memory', 120000.00, 40, 'Computer Spare Parts', 'storage/kingston-ram.jpg', 'Kingston', 'KVR32N22D8/16', 60, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(23, 'Samsung 1TB SSD', 'Samsung 870 EVO 1TB SATA III Internal SSD', 180000.00, 30, 'Computer Spare Parts', 'storage/Samsung 1TB SSD.jpg', 'Samsung', '870 EVO', 60, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(24, 'Logitech MX Master 3S Mouse', 'Wireless Mouse, 8K DPI, Silent Clicks, USB-C Charging', 95000.00, 18, 'IT Accessories', 'storage/logitech-mouse.jpg', 'Logitech', 'MX Master 3S', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(25, 'Logitech K380 Keyboard', 'Multi-Device Bluetooth Keyboard, Compact Design', 45000.00, 25, 'IT Accessories', 'storage/logitech-keyboard.jpg', 'Logitech', 'K380', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(26, 'Dell 27\" Monitor', '27\" FHD IPS Monitor, 75Hz, HDMI, VGA, DP', 350000.00, 15, 'IT Accessories', 'storage/dell-monitor.jpg', 'Dell', 'S2721H', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(27, 'HP 24\" Monitor', '24\" FHD IPS Monitor, 60Hz, HDMI, VGA', 250000.00, 20, 'IT Accessories', 'storage/hp-monitor.jpg', 'HP', 'M24f', 12, 'active', '2026-06-08 21:40:32', '2026-06-12 00:22:49'),
(28, 'HP LaserJet Power Supply Board', 'Original power supply board for HP LaserJet printers. High-quality replacement part.', 85000.00, 15, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-06 at 08.35.08 (1).jpeg', 'HP', 'RM2-7642-000', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(29, 'HP LaserJet M426 ADF Cable', '10 PIN 46CM ADF cable for HP LaserJet M426 series printers. Essential for document feeder function.', 35000.00, 20, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-06 at 08.35.08.jpeg', 'HP', 'M426', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(30, 'Canon iR ADV ADF Pickup Roller', 'ADF Pickup Roller compatible with Canon iR ADV 4525/4535/4545/4551/4725/4735/4745/4751. Part No: FM1-D470-010', 45000.00, 25, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-09 at 09.18.44.jpeg', 'Canon', 'iR ADV Series', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(31, 'Fujitsu Scanner Roller Set', 'Scanner Roller Set compatible with Fujitsu Fi-7160, Fi-7140, Fi-7240, Fi-7180, Fi-7260, Fi-7280, Fi-7300NX. Part No: PA03670-0001', 55000.00, 12, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-10 at 02.02.51 (1).jpeg', 'Fujitsu', 'Fi Series', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(32, 'Photocopier Spare Parts Kit', 'Complete set of high-quality photocopier spare parts. Includes various components for printer maintenance.', 125000.00, 10, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-10 at 02.02.51.jpeg', 'Generic', 'Various', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(33, 'HP M477/479/452 Pressure Roller', 'High-quality pressure roller compatible with HP M477, M479, M452 series printers. Essential for paper feeding and print quality.', 38000.00, 30, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-10 at 02.02.52.jpeg', 'HP', 'M477/M479/M452', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(34, 'Ricoh Pickup Roller Set', 'Pickup Roller Set compatible with Ricoh MP2554SP, MP C3054, MP C3554, MP C4054, MP C5504, MP C2003. Part No: AF03-0094, AF03-1094', 48000.00, 18, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-10 at 02.02.53 (1).jpeg', 'Ricoh', 'MP Series', 6, 'active', '2026-06-11 00:41:09', '2026-06-11 23:47:20'),
(35, 'Printer Drums Chips Set', 'Compatible drum chips for multiple brands including Konica (DR512, DR711, DR312/DR314, DR313, DR215K), Canon (IRC3320/3020/3125, iR ADV 4525/4535/4545, GPR-30/31, GPR-51/C-EXV47, C-EXV51/NPG71), and HP M580', 25000.00, 50, 'Printers & Scanners', 'storage/WhatsApp Image 2026-06-10 at 02.02.53.jpeg', 'Multi-Brand', 'Various', 6, 'active', '2026-06-11 00:41:10', '2026-06-11 23:47:20');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `device_type` varchar(255) NOT NULL,
  `device_brand` varchar(255) DEFAULT NULL,
  `device_model` varchar(255) DEFAULT NULL,
  `issue_description` text NOT NULL,
  `service_type` enum('repair','maintenance','installation','consultation') NOT NULL DEFAULT 'repair',
  `preferred_date` date DEFAULT NULL,
  `preferred_time` varchar(255) DEFAULT NULL,
  `status` enum('pending','scheduled','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `assigned_technician_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  `actual_cost` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `type` enum('in','out') NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `previous_quantity` int(11) NOT NULL,
  `new_quantity` int(11) NOT NULL,
  `performed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','courier','admin') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `google_id`, `phone`, `address`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `reset_token`, `reset_expiry`, `created_at`, `updated_at`) VALUES
(1, 'admin', NULL, NULL, NULL, NULL, '$2y$12$LVoCZEAFdVDhcNimya3.leDOAhHsU9HjQYkvdXv.d5BeRSa/aPsj2', 'admin', 1, NULL, NULL, NULL, '2026-07-19 02:58:29', '2026-07-19 02:58:29'),
(5, 'dickson', NULL, '766686921', 'Arusha', NULL, '$2y$12$D75AwjdPrT/ipeLOC.KcQu8S7tCnx0v6neP9fyEnpOLvSRunXHZBG', 'customer', 1, NULL, NULL, NULL, '2026-07-28 21:40:17', '2026-07-28 21:41:03');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`),
  ADD KEY `carts_user_id_index` (`user_id`);

--
-- Indexes for table `categore`
--
ALTER TABLE `categore`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categore_categories_name_unique` (`categories_name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_email_index` (`email`),
  ADD KEY `contact_messages_status_index` (`status`);

--
-- Indexes for table `couriers`
--
ALTER TABLE `couriers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `couriers_user_id_index` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_logs_product_id_index` (`product_id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_tracking_id_unique` (`tracking_id`),
  ADD KEY `orders_courier_id_foreign` (`courier_id`),
  ADD KEY `orders_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `orders_order_status_created_at_index` (`order_status`,`created_at`),
  ADD KEY `orders_tracking_id_index` (`tracking_id`),
  ADD KEY `orders_email_index` (`email`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_order_id_product_id_index` (`order_id`,`product_id`);

--
-- Indexes for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_histories_order_id_index` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_foreign` (`category`),
  ADD KEY `products_status_category_index` (`status`,`category`);
ALTER TABLE `products` ADD FULLTEXT KEY `products_name_description_fulltext` (`name`,`description`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_requests_user_id_foreign` (`user_id`),
  ADD KEY `service_requests_assigned_technician_id_foreign` (`assigned_technician_id`),
  ADD KEY `service_requests_status_index` (`status`),
  ADD KEY `service_requests_email_index` (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_performed_by_foreign` (`performed_by`),
  ADD KEY `stock_movements_product_id_created_at_index` (`product_id`,`created_at`),
  ADD KEY `stock_movements_reference_type_reference_id_index` (`reference_type`,`reference_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categore`
--
ALTER TABLE `categore`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `couriers`
--
ALTER TABLE `couriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `couriers`
--
ALTER TABLE `couriers`
  ADD CONSTRAINT `couriers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_courier_id_foreign` FOREIGN KEY (`courier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_foreign` FOREIGN KEY (`category`) REFERENCES `categore` (`categories_name`) ON UPDATE CASCADE;

--
-- Constraints for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_assigned_technician_id_foreign` FOREIGN KEY (`assigned_technician_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
