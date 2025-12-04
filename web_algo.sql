-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 03 Des 2025 pada 17.15
-- Versi server: 8.0.30
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `web_algo`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint UNSIGNED DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin_logs`
--

INSERT INTO `admin_logs` (`id`, `user_id`, `action`, `model`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 3, 'accept_order', 'Order', 17, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:04:28', '2025-11-28 11:04:28'),
(2, 3, 'update_order_status', 'Order', 17, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"15\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:05:20', '2025-11-28 11:05:20'),
(3, 3, 'update_order_status', 'Order', 17, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:07:18', '2025-11-28 11:07:18'),
(4, 3, 'update_order_status', 'Order', 17, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:08:26', '2025-11-28 11:08:26'),
(5, 3, 'accept_order', 'Order', 18, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 09:27:52', '2025-11-29 09:27:52'),
(6, 3, 'update_order_status', 'Order', 18, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"90\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 09:28:06', '2025-11-29 09:28:06'),
(7, 3, 'update_order_status', 'Order', 18, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 09:28:33', '2025-11-29 09:28:33'),
(8, 3, 'update_order_status', 'Order', 18, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 09:28:45', '2025-11-29 09:28:45'),
(9, 3, 'update_order_status', 'Order', 18, '{\"status\": \"completed\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 09:28:48', '2025-11-29 09:28:48'),
(10, 3, 'accept_order', 'Order', 19, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 05:33:36', '2025-11-30 05:33:36'),
(11, 3, 'update_order_status', 'Order', 19, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"5\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 05:33:53', '2025-11-30 05:33:53'),
(12, 3, 'update_order_status', 'Order', 19, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 05:34:07', '2025-11-30 05:34:07'),
(13, 3, 'accept_order', 'Order', 20, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 05:57:24', '2025-11-30 05:57:24'),
(14, 3, 'update_order_status', 'Order', 20, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"15\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 05:57:38', '2025-11-30 05:57:38'),
(15, 3, 'update_order_status', 'Order', 20, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 06:01:53', '2025-11-30 06:01:53'),
(16, 3, 'update_order_status', 'Order', 20, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 06:03:58', '2025-11-30 06:03:58'),
(17, 3, 'update_order_status', 'Order', 20, '{\"status\": \"completed\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 06:04:16', '2025-11-30 06:04:16'),
(18, 3, 'update_order_status', 'Order', 19, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 10:47:27', '2025-12-01 10:47:27'),
(19, 3, 'accept_order', 'Order', 21, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 08:47:08', '2025-12-02 08:47:08'),
(20, 3, 'update_order_status', 'Order', 21, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"10\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 08:49:51', '2025-12-02 08:49:51'),
(21, 3, 'update_order_status', 'Order', 21, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 08:50:40', '2025-12-02 08:50:40'),
(22, 3, 'update_order_status', 'Order', 21, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 08:56:51', '2025-12-02 08:56:51'),
(23, 3, 'reject_order', 'Order', 25, NULL, '{\"notes\": \"malas\", \"status\": \"rejected\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-02 16:06:34', '2025-12-02 16:06:34'),
(24, 3, 'accept_order', 'Order', 28, NULL, '{\"status\": \"accepted\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 02:12:47', '2025-12-03 02:12:47'),
(25, 3, 'update_order_status', 'Order', 28, '{\"status\": \"accepted\"}', '{\"notes\": null, \"status\": \"preparing\", \"estimated_minutes\": \"5\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 02:13:18', '2025-12-03 02:13:18'),
(26, 3, 'update_order_status', 'Order', 28, '{\"status\": \"preparing\"}', '{\"notes\": null, \"status\": \"ready\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 02:13:49', '2025-12-03 02:13:49'),
(27, 3, 'update_order_status', 'Order', 28, '{\"status\": \"ready\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 02:20:08', '2025-12-03 02:20:08'),
(28, 3, 'update_order_status', 'Order', 28, '{\"status\": \"completed\"}', '{\"notes\": null, \"status\": \"completed\", \"estimated_minutes\": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 02:20:11', '2025-12-03 02:20:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('webalgo-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:6;', 1764668722),
('webalgo-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1764668722;', 1764668722),
('webalgo-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1764670157),
('webalgo-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1764670157;', 1764670157);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Minuman', 'Berbagai minuman segar', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(2, 'Makanan', 'Menu makanan lezat', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(3, 'Dessert', 'Pencuci mulut manis', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(4, 'Snack', 'Camilan ringan', '2025-11-27 05:46:38', '2025-11-27 05:46:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `discount` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Diskon dalam persen',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Status menu aktif/nonaktif',
  `category_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by_admin_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu terakhir diubah admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `name`, `description`, `price`, `discount`, `is_active`, `category_id`, `image_path`, `created_at`, `updated_at`, `updated_by_admin_at`) VALUES
(16, 'Taro', 'Minuman taro dengan rasa manis lembut, tekstur creamy, dan aroma khas yang bikin nagih.', 15000.00, 20.00, 1, 1, 'menus/wJVisd3qbSS70YhgaMIdV4xmNAZom57BVfz4hBak.jpg', '2025-11-29 07:48:57', '2025-11-29 07:51:24', '2025-11-29 07:51:24'),
(17, 'Red Velvet', 'Red Velvet segar dengan tekstur lembut, rasa manis pas, dan warna merah yang estetik.', 15000.00, 20.00, 1, 1, 'menus/cXKs4rOi1x3rh8Y56tHXAoo1Vdl0mk1UfekuI8ju.jpg', '2025-11-29 08:11:04', '2025-11-29 08:11:04', NULL),
(18, 'Es Kopi Gula Aren', 'Es kopi creamy dengan sentuhan gula aren karamel yang khas simple, segar, dan bikin nagih.', 15000.00, 20.00, 1, 1, 'menus/hwXnkAzC7Eb1tdhpqvVLoCmlFxg87H4f8sE7Cxs5.jpg', '2025-11-29 08:18:31', '2025-11-29 08:18:31', NULL),
(19, 'Es Kopi Susu', 'Perpaduan kopi kuat dan susu lembut dengan rasa manis pas, cocok diminum kapan saja.', 15000.00, 20.00, 1, 1, 'menus/1ER4VSoV531QxhG5zGSYItkNrl3FMLA0wH0uqeG4.jpg', '2025-11-29 08:50:38', '2025-11-29 08:50:38', NULL),
(20, 'Green Tea', 'Green Tea Latte Minuman dengan aroma teh hijau yang lembut, berpadu dengan susu creamy yang memberikan rasa manis ringan dan aftertaste yang menenangkan.', 15000.00, 20.00, 1, 1, 'menus/HbrZ7FpLa8y9lrRpwT6JDjhvmoe2tkuB94nn2qbc.jpg', '2025-12-01 10:24:32', '2025-12-01 10:24:32', NULL),
(21, 'Vanilla', 'Rasanya creamy, manis, dan ringan. Cocok buat kamu yang suka minuman simpel tapi tetap nikmat!', 15000.00, 20.00, 1, 1, 'menus/vDkcHRWkrHwpO6rofWyoclIbY51XUjz7JnG4lKsp.jpg', '2025-12-02 04:14:14', '2025-12-02 04:14:14', NULL),
(22, 'Kopi Susu', 'Diracik dari biji kopi pilihan dan susu berkualitas tinggi, menghadirkan rasa smooth dan kaya dalam setiap tegukan.', 8000.00, 0.00, 1, 1, 'menus/Sh2tO5WJ14z3dMPGP6w6cKCu0yp73A3j0ppJhfK2.jpg', '2025-12-02 05:30:44', '2025-12-02 05:30:44', NULL),
(23, 'Tea', 'Minuman teh dengan rasa ringan dan aroma khas yang menyegarkan. Nikmat disajikan panas maupun dingin.', 5000.00, 0.00, 1, 1, 'menus/pINInVvdNhhMFXAqk029dgG5kkpzur0a8wV7KJZh.jpg', '2025-12-02 05:45:52', '2025-12-02 05:45:52', NULL),
(24, 'Kentang Bakar', 'enak juga', 17000.00, 50.00, 1, 4, 'menus/JYN5OgBcTucWojEhakvEk0AdCQFynnvgrIAleUdG.jpg', '2025-12-02 16:29:15', '2025-12-02 16:34:00', '2025-12-02 16:34:00');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_16_182154_create_categories_table', 1),
(5, '2025_11_16_182154_create_menus_table', 1),
(6, '2025_11_16_182154_create_tables_table', 1),
(7, '2025_11_16_182155_create_orders_table', 1),
(8, '2025_11_16_182156_create_order_details_table', 1),
(9, '2025_11_19_070706_add_columns_to_orders_table', 1),
(10, '2025_11_19_195642_add_role_and_status_to_users', 1),
(11, '2025_11_19_195700_add_estimated_completion_time_to_orders', 1),
(12, '2025_11_19_195700_create_admin_logs_table', 1),
(13, '2025_11_19_195700_create_order_statuses_table', 1),
(14, '2025_11_20_075919_add_fields_to_orders_table', 1),
(15, '2025_11_20_081209_update_order_status_enum_to_include_rejected', 1),
(16, '2025_11_20_082151_update_order_statuses_table_add_rejected_status', 1),
(17, '2025_11_26_000001_add_admin_fields_to_menus', 2),
(18, '2025_11_26_000001_create_employees_table', 3),
(19, '2025_11_26_000002_create_promos_table', 3),
(20, '2025_11_29_000001_add_note_to_orders_table', 4),
(21, '2025_11_30_000001_add_order_note_to_orders_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `table_id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_note` text COLLATE utf8mb4_unicode_ci,
  `note` text COLLATE utf8mb4_unicode_ci,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `additional_charges` decimal(10,2) NOT NULL DEFAULT '0.00',
  `final_total` decimal(10,2) DEFAULT NULL,
  `estimated_minutes` int DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `estimated_completion_at` timestamp NULL DEFAULT NULL,
  `actual_completion_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','accepted','preparing','ready','completed','cancelled','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `table_id`, `order_number`, `customer_name`, `order_note`, `note`, `payment_method`, `subtotal`, `total_price`, `discount`, `additional_charges`, `final_total`, `estimated_minutes`, `completed_at`, `estimated_completion_at`, `actual_completion_at`, `status`, `snap_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 4, 'ORD-20251126-692704BED33410', 'Customer 1', NULL, NULL, 'cash', 247931.00, 95795.00, 38621.00, 3934.00, NULL, NULL, NULL, NULL, NULL, 'cancelled', NULL, '2025-11-02 04:46:38', '2025-11-17 05:46:38'),
(2, NULL, 2, 'ORD-20251126-692704BEE733A1', 'Customer 2', NULL, NULL, 'cash', 66352.00, 272830.00, 27977.00, 2620.00, NULL, NULL, NULL, NULL, NULL, 'completed', NULL, '2025-10-29 04:46:38', '2025-11-11 05:46:38'),
(3, NULL, 2, 'ORD-20251126-692704BF01F092', 'Customer 3', NULL, NULL, 'card', 76181.00, 238521.00, 3969.00, 2552.00, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, '2025-11-27 05:46:39', '2025-11-13 05:46:39'),
(4, NULL, 4, 'ORD-20251126-692704BF0C6ED3', 'Customer 4', NULL, NULL, 'card', 144909.00, 277572.00, 34203.00, 5797.00, NULL, NULL, NULL, NULL, NULL, 'ready', NULL, '2025-11-01 04:46:39', '2025-11-02 04:46:39'),
(5, NULL, 9, 'ORD-20251126-692704BF1F5D84', 'Customer 5', NULL, NULL, 'cash', 173236.00, 251198.00, 44209.00, 5203.00, NULL, NULL, NULL, NULL, NULL, 'preparing', NULL, '2025-11-20 05:46:39', '2025-11-22 05:46:39'),
(6, NULL, 7, 'ORD-20251126-692704BF28EC15', 'Customer 6', NULL, NULL, 'card', 59652.00, 199647.00, 45060.00, 6305.00, NULL, NULL, NULL, NULL, NULL, 'cancelled', NULL, '2025-11-05 05:46:39', '2025-10-31 04:46:39'),
(7, NULL, 10, 'ORD-20251126-692704BF3017D6', 'Customer 7', NULL, NULL, 'cash', 228217.00, 79679.00, 9330.00, 9168.00, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, '2025-11-03 05:46:39', '2025-11-27 05:46:39'),
(8, NULL, 3, 'ORD-20251126-692704BF3B3617', 'Customer 8', NULL, NULL, 'cash', 92231.00, 69583.00, 26605.00, 6792.00, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, '2025-10-28 04:46:39', '2025-11-04 05:46:39'),
(9, NULL, 4, 'ORD-20251126-692704BF40C878', 'Customer 9', NULL, NULL, 'cash', 273103.00, 104140.00, 40828.00, 178.00, NULL, NULL, NULL, NULL, NULL, 'completed', NULL, '2025-11-15 05:46:39', '2025-11-01 04:46:39'),
(10, NULL, 5, 'ORD-20251126-692704BF50F9B9', 'Customer 10', NULL, NULL, 'card', 181258.00, 129892.00, 16271.00, 6355.00, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, '2025-11-27 05:46:39', '2025-11-03 05:46:39'),
(11, NULL, 2, 'ORD-20251126-692704BF549B110', 'Customer 11', NULL, NULL, 'cash', 117176.00, 220587.00, 22018.00, 7651.00, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, '2025-11-15 05:46:39', '2025-11-02 04:46:39'),
(12, NULL, 4, 'ORD-20251126-692704BF5BA8E11', 'Customer 12', NULL, NULL, 'card', 94827.00, 89329.00, 25673.00, 3027.00, NULL, NULL, NULL, NULL, NULL, 'ready', NULL, '2025-11-14 05:46:39', '2025-11-05 05:46:39'),
(13, NULL, 3, 'ORD-20251126-692704BF6840212', 'Customer 13', NULL, NULL, 'cash', 144827.00, 136338.00, 15035.00, 293.00, NULL, NULL, NULL, NULL, NULL, 'completed', NULL, '2025-11-09 05:46:39', '2025-10-31 04:46:39'),
(14, NULL, 1, 'ORD-20251126-692704BF77ECD13', 'Customer 14', NULL, NULL, 'cash', 236655.00, 275153.00, 1957.00, 7205.00, NULL, NULL, NULL, NULL, NULL, 'preparing', NULL, '2025-11-26 05:46:39', '2025-11-02 04:46:39'),
(15, NULL, 1, 'ORD-20251126-692704BF8672A14', 'Customer 15', NULL, NULL, 'card', 104971.00, 262431.00, 44460.00, 165.00, NULL, NULL, NULL, NULL, NULL, 'cancelled', NULL, '2025-10-31 04:46:39', '2025-11-01 04:46:39'),
(16, NULL, 1, 'ORD-20251127190201-397', 'y', NULL, NULL, 'ovo', 0.00, 2000000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-11-28 03:02:01', '2025-11-28 03:02:01'),
(17, NULL, 1, 'ORD-20251128005452-416', 'Yusuf', NULL, NULL, 'linkaja', 0.00, 70000.00, 0.00, 0.00, NULL, 15, NULL, '2025-11-28 11:20:20', '2025-11-28 11:08:26', 'completed', NULL, '2025-11-28 08:54:52', '2025-11-28 11:08:26'),
(18, NULL, 1, 'ORD-20251129011902-677', 'Yusuf', NULL, NULL, 'ovo', 0.00, 75000.00, 0.00, 0.00, NULL, 90, NULL, '2025-11-29 10:58:06', '2025-11-29 09:28:48', 'completed', NULL, '2025-11-29 09:19:02', '2025-11-29 09:28:48'),
(19, NULL, 2, 'ORD-20251129213200-431', 'Yusuf', NULL, NULL, 'dana', 0.00, 45000.00, 0.00, 0.00, NULL, 5, NULL, '2025-11-30 05:38:53', '2025-12-01 10:47:27', 'completed', NULL, '2025-11-30 05:32:00', '2025-12-01 10:47:27'),
(20, NULL, 2, 'ORD-20251129215314-935', 'Yusuf', NULL, NULL, 'ovo', 0.00, 60000.00, 0.00, 0.00, NULL, 15, NULL, '2025-11-30 06:12:38', '2025-11-30 06:04:16', 'completed', NULL, '2025-11-30 05:53:14', '2025-11-30 06:04:16'),
(21, NULL, 1, 'ORD-20251202002843-461', 'Marcelino', 'Tidak Pakai saos', NULL, 'shopeepay', 0.00, 15000.00, 0.00, 0.00, NULL, 10, NULL, '2025-12-02 08:59:51', '2025-12-02 08:56:51', 'completed', NULL, '2025-12-02 08:28:43', '2025-12-02 08:56:51'),
(22, NULL, 1, 'ORD-20251202073912-715', 'Marcelino', NULL, NULL, 'ovo', 0.00, 8000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-12-02 15:39:12', '2025-12-02 15:39:12'),
(23, NULL, 1, 'ORD-20251202075531-457', 'Marcelino', 'a', NULL, 'shopeepay', 0.00, 15000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-12-02 15:55:31', '2025-12-02 15:55:31'),
(24, NULL, 1, 'ORD-20251202080152-918', 'Marcelino2', 'catatan', NULL, 'ovo', 0.00, 15000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-12-02 16:01:52', '2025-12-02 16:01:52'),
(25, NULL, 1, 'ORD-20251202080608-985', 'Marcelino', 'asdf', NULL, 'linkaja', 0.00, 15000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'rejected', NULL, '2025-12-02 16:06:08', '2025-12-02 16:06:33'),
(26, NULL, 1, 'ORD-20251202174459-304', 'Marcelino2', 'pake saos', NULL, 'linkaja', 0.00, 30000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-12-03 01:44:59', '2025-12-03 01:44:59'),
(27, NULL, 1, 'ORD-20251202180146-742', 'Marcelino', 'n', NULL, 'shopeepay', 0.00, 15000.00, 0.00, 0.00, NULL, 15, NULL, NULL, NULL, 'pending', NULL, '2025-12-03 02:01:46', '2025-12-03 02:01:46'),
(28, NULL, 1, 'ORD-20251202180818-434', 'boy', 'pake saos', NULL, 'shopeepay', 0.00, 45000.00, 0.00, 0.00, NULL, 5, NULL, '2025-12-03 02:18:18', '2025-12-03 02:20:11', 'completed', NULL, '2025-12-03 02:08:18', '2025-12-03 02:20:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `menu_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `menu_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(35, 18, 16, 2, 15000.00, '2025-11-29 09:19:02', '2025-11-29 09:19:02'),
(36, 18, 19, 1, 15000.00, '2025-11-29 09:19:02', '2025-11-29 09:19:02'),
(37, 18, 18, 1, 15000.00, '2025-11-29 09:19:02', '2025-11-29 09:19:02'),
(38, 18, 17, 1, 15000.00, '2025-11-29 09:19:02', '2025-11-29 09:19:02'),
(39, 19, 16, 1, 15000.00, '2025-11-30 05:32:00', '2025-11-30 05:32:00'),
(40, 19, 18, 1, 15000.00, '2025-11-30 05:32:00', '2025-11-30 05:32:00'),
(41, 19, 19, 1, 15000.00, '2025-11-30 05:32:00', '2025-11-30 05:32:00'),
(42, 20, 18, 1, 15000.00, '2025-11-30 05:53:14', '2025-11-30 05:53:14'),
(43, 20, 19, 1, 15000.00, '2025-11-30 05:53:14', '2025-11-30 05:53:14'),
(44, 20, 17, 1, 15000.00, '2025-11-30 05:53:14', '2025-11-30 05:53:14'),
(45, 20, 16, 1, 15000.00, '2025-11-30 05:53:14', '2025-11-30 05:53:14'),
(46, 21, 16, 1, 15000.00, '2025-12-02 08:28:43', '2025-12-02 08:28:43'),
(47, 22, 22, 1, 8000.00, '2025-12-02 15:39:13', '2025-12-02 15:39:13'),
(48, 23, 21, 1, 15000.00, '2025-12-02 15:55:31', '2025-12-02 15:55:31'),
(49, 24, 17, 1, 15000.00, '2025-12-02 16:01:54', '2025-12-02 16:01:54'),
(50, 25, 21, 1, 15000.00, '2025-12-02 16:06:08', '2025-12-02 16:06:08'),
(51, 26, 17, 1, 15000.00, '2025-12-03 01:44:59', '2025-12-03 01:44:59'),
(52, 26, 18, 1, 15000.00, '2025-12-03 01:44:59', '2025-12-03 01:44:59'),
(53, 27, 17, 1, 15000.00, '2025-12-03 02:01:46', '2025-12-03 02:01:46'),
(54, 28, 17, 1, 15000.00, '2025-12-03 02:08:18', '2025-12-03 02:08:18'),
(55, 28, 18, 2, 15000.00, '2025-12-03 02:08:18', '2025-12-03 02:08:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_statuses`
--

CREATE TABLE `order_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','accepted','preparing','ready','completed','cancelled','rejected') COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_at` timestamp NOT NULL,
  `changed_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_statuses`
--

INSERT INTO `order_statuses` (`id`, `order_id`, `status`, `notes`, `status_at`, `changed_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'pending', NULL, '2025-11-02 04:46:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(2, 1, 'cancelled', NULL, '2025-11-02 04:48:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(3, 2, 'pending', NULL, '2025-10-29 04:46:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(4, 2, 'accepted', NULL, '2025-10-29 04:48:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(5, 2, 'preparing', NULL, '2025-10-29 04:51:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(6, 2, 'ready', NULL, '2025-10-29 05:01:38', NULL, '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(7, 2, 'completed', NULL, '2025-10-29 05:06:38', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(8, 3, 'pending', NULL, '2025-11-27 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(9, 3, 'accepted', NULL, '2025-11-27 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(10, 4, 'pending', NULL, '2025-11-01 04:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(11, 4, 'accepted', NULL, '2025-11-01 04:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(12, 4, 'preparing', NULL, '2025-11-01 04:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(13, 4, 'ready', NULL, '2025-11-01 05:01:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(14, 5, 'pending', NULL, '2025-11-20 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(15, 5, 'accepted', NULL, '2025-11-20 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(16, 5, 'preparing', NULL, '2025-11-20 05:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(17, 6, 'pending', NULL, '2025-11-05 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(18, 6, 'cancelled', NULL, '2025-11-05 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(19, 7, 'pending', NULL, '2025-11-03 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(20, 7, 'accepted', NULL, '2025-11-03 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(21, 9, 'pending', NULL, '2025-11-15 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(22, 9, 'accepted', NULL, '2025-11-15 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(23, 9, 'preparing', NULL, '2025-11-15 05:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(24, 9, 'ready', NULL, '2025-11-15 06:01:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(25, 9, 'completed', NULL, '2025-11-15 06:06:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(26, 11, 'pending', NULL, '2025-11-15 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(27, 11, 'accepted', NULL, '2025-11-15 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(28, 12, 'pending', NULL, '2025-11-14 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(29, 12, 'accepted', NULL, '2025-11-14 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(30, 12, 'preparing', NULL, '2025-11-14 05:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(31, 12, 'ready', NULL, '2025-11-14 06:01:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(32, 13, 'pending', NULL, '2025-11-09 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(33, 13, 'accepted', NULL, '2025-11-09 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(34, 13, 'preparing', NULL, '2025-11-09 05:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(35, 13, 'ready', NULL, '2025-11-09 06:01:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(36, 13, 'completed', NULL, '2025-11-09 06:06:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(37, 14, 'pending', NULL, '2025-11-26 05:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(38, 14, 'accepted', NULL, '2025-11-26 05:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(39, 14, 'preparing', NULL, '2025-11-26 05:51:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(40, 15, 'pending', NULL, '2025-10-31 04:46:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(41, 15, 'cancelled', NULL, '2025-10-31 04:48:39', NULL, '2025-11-27 05:46:39', '2025-11-27 05:46:39'),
(42, 17, 'accepted', 'Pesanan diterima oleh kasir', '2025-11-28 11:04:28', 3, '2025-11-28 11:04:28', '2025-11-28 11:04:28'),
(43, 17, 'preparing', NULL, '2025-11-28 11:05:20', 3, '2025-11-28 11:05:20', '2025-11-28 11:05:20'),
(44, 17, 'ready', NULL, '2025-11-28 11:07:18', 3, '2025-11-28 11:07:18', '2025-11-28 11:07:18'),
(45, 17, 'completed', NULL, '2025-11-28 11:08:26', 3, '2025-11-28 11:08:26', '2025-11-28 11:08:26'),
(46, 18, 'accepted', 'Pesanan diterima oleh kasir', '2025-11-29 09:27:52', 3, '2025-11-29 09:27:52', '2025-11-29 09:27:52'),
(47, 18, 'preparing', NULL, '2025-11-29 09:28:06', 3, '2025-11-29 09:28:06', '2025-11-29 09:28:06'),
(48, 18, 'ready', NULL, '2025-11-29 09:28:33', 3, '2025-11-29 09:28:33', '2025-11-29 09:28:33'),
(49, 18, 'completed', NULL, '2025-11-29 09:28:45', 3, '2025-11-29 09:28:45', '2025-11-29 09:28:45'),
(50, 18, 'completed', NULL, '2025-11-29 09:28:48', 3, '2025-11-29 09:28:48', '2025-11-29 09:28:48'),
(51, 19, 'accepted', 'Pesanan diterima oleh kasir', '2025-11-30 05:33:36', 3, '2025-11-30 05:33:36', '2025-11-30 05:33:36'),
(52, 19, 'preparing', NULL, '2025-11-30 05:33:53', 3, '2025-11-30 05:33:53', '2025-11-30 05:33:53'),
(53, 19, 'ready', NULL, '2025-11-30 05:34:07', 3, '2025-11-30 05:34:07', '2025-11-30 05:34:07'),
(54, 20, 'accepted', 'Pesanan diterima oleh kasir', '2025-11-30 05:57:24', 3, '2025-11-30 05:57:24', '2025-11-30 05:57:24'),
(55, 20, 'preparing', NULL, '2025-11-30 05:57:38', 3, '2025-11-30 05:57:38', '2025-11-30 05:57:38'),
(56, 20, 'ready', NULL, '2025-11-30 06:01:53', 3, '2025-11-30 06:01:53', '2025-11-30 06:01:53'),
(57, 20, 'completed', NULL, '2025-11-30 06:03:58', 3, '2025-11-30 06:03:58', '2025-11-30 06:03:58'),
(58, 20, 'completed', NULL, '2025-11-30 06:04:16', 3, '2025-11-30 06:04:16', '2025-11-30 06:04:16'),
(59, 19, 'completed', NULL, '2025-12-01 10:47:27', 3, '2025-12-01 10:47:27', '2025-12-01 10:47:27'),
(60, 21, 'accepted', 'Pesanan diterima oleh kasir', '2025-12-02 08:47:07', 3, '2025-12-02 08:47:07', '2025-12-02 08:47:07'),
(61, 21, 'preparing', NULL, '2025-12-02 08:49:51', 3, '2025-12-02 08:49:51', '2025-12-02 08:49:51'),
(62, 21, 'ready', NULL, '2025-12-02 08:50:39', 3, '2025-12-02 08:50:39', '2025-12-02 08:50:39'),
(63, 21, 'completed', NULL, '2025-12-02 08:56:51', 3, '2025-12-02 08:56:51', '2025-12-02 08:56:51'),
(64, 25, 'rejected', 'malas', '2025-12-02 16:06:33', 3, '2025-12-02 16:06:33', '2025-12-02 16:06:33'),
(65, 28, 'accepted', 'Pesanan diterima oleh kasir', '2025-12-03 02:12:46', 3, '2025-12-03 02:12:46', '2025-12-03 02:12:46'),
(66, 28, 'preparing', NULL, '2025-12-03 02:13:18', 3, '2025-12-03 02:13:18', '2025-12-03 02:13:18'),
(67, 28, 'ready', NULL, '2025-12-03 02:13:49', 3, '2025-12-03 02:13:49', '2025-12-03 02:13:49'),
(68, 28, 'completed', NULL, '2025-12-03 02:20:08', 3, '2025-12-03 02:20:08', '2025-12-03 02:20:08'),
(69, 28, 'completed', NULL, '2025-12-03 02:20:11', 3, '2025-12-03 02:20:11', '2025-12-03 02:20:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('yusufmarcelino013@gmail.com', '$2y$12$gUmWf/IonKPeLjeVm4nTkuset1wt9cpw4INPNFIioyuZxDqXpR7i6', '2025-12-02 09:13:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `menu_id` bigint UNSIGNED DEFAULT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Struktur dari tabel `tables`
--

CREATE TABLE `tables` (
  `id` bigint UNSIGNED NOT NULL,
  `table_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('available','occupied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `qr_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tables`
--

INSERT INTO `tables` (`id`, `table_number`, `name`, `status`, `qr_code`, `created_at`, `updated_at`) VALUES
(1, '1', 'Meja 1', 'available', 'qr_meja_1.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(2, '2', 'Meja 2', 'available', 'qr_meja_2.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(3, '3', 'Meja 3', 'available', 'qr_meja_3.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(4, '4', 'Meja 4', 'available', 'qr_meja_4.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(5, '5', 'Meja 5', 'available', 'qr_meja_5.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(6, '6', 'Meja 6', 'available', 'qr_meja_6.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(7, '7', 'Meja 7', 'available', 'qr_meja_7.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(8, '8', 'Meja 8', 'available', 'qr_meja_8.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(9, '9', 'Meja 9', 'available', 'qr_meja_9.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38'),
(10, '10', 'Meja 10', 'available', 'qr_meja_10.png', '2025-11-27 05:46:38', '2025-11-27 05:46:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` enum('customer','kasir','admin','manager') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `role`, `status`, `last_login_at`, `phone`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'Kasir Kedua', 'kasir2@algocoffee.com', '2025-11-28 02:19:12', 'kasir', 'active', NULL, '081234567892', '$2y$12$caJEnVjg1W0q8d5YNeEF3u5sriGQy/THR7Ahv1QIQc5bVV.RdEdEO', NULL, '2025-11-27 05:46:38', '2025-11-28 02:19:12'),
(4, 'Sipaling Admin', 'admin@test.com', NULL, 'admin', 'active', NULL, NULL, '$2y$12$86aFJh6bnOmGRDH3iMyyD.AS/073jObH2vyUl/oaZS3OuuoQuTSuK', NULL, '2025-11-27 08:56:21', '2025-12-01 10:37:04'),
(6, 'yusuf marcelino', 'yusufmarcelino013@gmail.com', NULL, 'admin', 'active', NULL, NULL, '$2y$12$oDngEAR06Y4xD3WwrPJSkuKG3l78i.3IllYShRhCIzxWVJs3G.xsa', 'L0xnwTLARZStQw3PPeFaqWyl3WGMNShu68pplVc3CF7NcxKYas67DuoV3l01', '2025-11-30 02:09:48', '2025-12-02 03:53:58'),
(7, 'marcelino', 'yusufmarcelino05@gmail.com', NULL, 'admin', 'active', NULL, NULL, '$2y$12$bQewBMDecxIHNBVxOPIf7.SeJI4sUFC2MdplBQUDDq/2lfjqVZ4CK', NULL, '2025-12-02 16:22:17', '2025-12-02 16:25:08');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_logs_user_id_index` (`user_id`),
  ADD KEY `admin_logs_action_index` (`action`),
  ADD KEY `admin_logs_created_at_index` (`created_at`);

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
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_email_unique` (`email`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menus_category_id_foreign` (`category_id`);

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
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_table_id_foreign` (`table_id`),
  ADD KEY `orders_order_number_index` (`order_number`);

--
-- Indeks untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_details_order_id_index` (`order_id`),
  ADD KEY `order_details_menu_id_index` (`menu_id`);

--
-- Indeks untuk tabel `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_statuses_changed_by_foreign` (`changed_by`),
  ADD KEY `order_statuses_order_id_index` (`order_id`),
  ADD KEY `order_statuses_status_index` (`status`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promos_menu_id_foreign` (`menu_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tables_table_number_unique` (`table_number`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_status_index` (`status`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT untuk tabel `order_statuses`
--
ALTER TABLE `order_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tables`
--
ALTER TABLE `tables`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`),
  ADD CONSTRAINT `order_details_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD CONSTRAINT `order_statuses_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_statuses_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD CONSTRAINT `promos_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
