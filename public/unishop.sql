-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 09, 2026 lúc 12:12 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `unishop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `banners`
--

INSERT INTO `banners` (`id`, `category_id`, `title`, `description`, `image`, `link`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Thời Trang Nam Cao Cấp', 'Phong cách lịch lãm, sang trọng', 'images/banners/nam-1.jpg', 'http://localhost/category/thoi-trang-nam', 1, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(2, 1, 'Xu Hướng Thời Trang Nam 2024', 'Cập nhật xu hướng mới nhất', 'images/banners/nam-2.jpg', 'http://localhost/category/thoi-trang-nam', 2, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(3, 1, 'Sale Thời Trang Nam', 'Giảm giá đến 50%', 'images/banners/nam-3.jpg', 'http://localhost/category/thoi-trang-nam', 3, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(4, 2, 'Thời Trang Nữ Thanh Lịch', 'Tôn vinh vẻ đẹp phái đẹp', 'images/banners/nu-1.jpg', 'http://localhost/category/thoi-trang-nu', 1, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(5, 2, 'Bộ Sưu Tập Mới', 'Xu hướng thời trang nữ hot nhất', 'images/banners/nu-2.jpg', 'http://localhost/category/thoi-trang-nu', 2, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(6, 2, 'Ưu Đãi Thời Trang Nữ', 'Mua sắm thả ga', 'images/banners/nu-3.jpg', 'http://localhost/category/thoi-trang-nu', 3, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(7, 3, 'Thời Trang Trẻ Em', 'An toàn, thoải mái cho bé yêu', 'images/banners/treem-1.jpg', 'http://localhost/category/tre-em', 1, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(8, 3, 'Bộ Sưu Tập Trẻ Em', 'Đáng yêu và năng động', 'images/banners/treem-2.jpg', 'http://localhost/category/tre-em', 2, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(9, 3, 'Sale Thời Trang Trẻ Em', 'Giảm giá hấp dẫn', 'images/banners/treem-3.jpg', 'http://localhost/category/tre-em', 3, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(10, 4, 'Nước Hoa Cao Cấp', 'Chính hãng 100%', 'images/banners/nuochoa-1.jpg', 'http://localhost/category/nuoc-hoa', 1, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(11, 4, 'Bộ Sưu Tập Nước Hoa', 'Hương thơm quyến rũ', 'images/banners/nuochoa-2.jpg', 'http://localhost/category/nuoc-hoa', 2, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22'),
(12, 4, 'Ưu Đãi Nước Hoa', 'Giảm giá đặc biệt', 'images/banners/nuochoa-3.jpg', 'http://localhost/category/nuoc-hoa', 3, 1, '2026-03-02 08:23:22', '2026-03-02 08:23:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-liyn.nguyen@gmail.com|127.0.0.1', 'i:1;', 1772503651),
('laravel-cache-liyn.nguyen@gmail.com|127.0.0.1:timer', 'i:1772503651;', 1772503651),
('laravel-cache-tuanvip022@gmail.com|127.0.0.1', 'i:1;', 1773058305),
('laravel-cache-tuanvip022@gmail.com|127.0.0.1:timer', 'i:1773058305;', 1773058305);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Thời trang Nam', 'thoi-trang-nam', '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(2, 'Thời trang Nữ', 'thoi-trang-nu', '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(3, 'Trẻ em', 'tre-em', '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(4, 'Nước hoa', 'nuoc-hoa', '2026-03-02 08:10:45', '2026-03-02 08:10:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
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
-- Cấu trúc bảng cho bảng `jobs`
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
-- Cấu trúc bảng cho bảng `job_batches`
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
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_27_164356_create_categories_table', 1),
(5, '2026_01_27_171517_create_products_table', 1),
(6, '2026_01_27_172248_create_orders_table', 1),
(7, '2026_01_27_172307_create_order_items_table', 1),
(8, '2026_01_28_000000_create_banners_table', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_phone`, `customer_email`, `shipping_address`, `total_amount`, `status`, `payment_method`, `created_at`, `updated_at`) VALUES
(1, NULL, 'linh', '0379476351', 'linh5177783@gmail.com', 'DANANG', 1780000.00, 'confirmed', 'cod', '2026-03-02 08:53:05', '2026-03-05 02:08:14'),
(2, NULL, 'linh', '0379476351', 'linh5177783@gmail.com', 'DANANG', 18230000.00, 'pending', 'cod', '2026-03-02 18:37:31', '2026-03-02 18:37:31'),
(3, 3, 'linh', '0379476351', 'linh5177783@gmail.com', 'DANANG', 1780000.00, 'cancelled', 'cod', '2026-03-02 18:50:50', '2026-03-05 02:07:48'),
(4, 3, 'linh', '0379476351', 'linh5177783@gmail.com', 'DANANG', 890000.00, 'shipping', 'cod', '2026-03-02 19:46:40', '2026-03-05 02:07:43');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 13, 'nước hoa', 1, 890000.00, '2026-03-02 08:53:06', '2026-03-02 08:53:06'),
(2, 1, 7, 'áo sơ mi', 1, 890000.00, '2026-03-02 08:53:06', '2026-03-02 08:53:06'),
(3, 2, 18, 'áo thun', 6, 890000.00, '2026-03-02 18:37:31', '2026-03-02 18:37:31'),
(4, 2, 7, 'áo sơ mi', 1, 890000.00, '2026-03-02 18:37:31', '2026-03-02 18:37:31'),
(5, 2, 14, 'đầm kaki', 1, 12000000.00, '2026-03-02 18:37:31', '2026-03-02 18:37:31'),
(6, 3, 18, 'áo thun', 2, 890000.00, '2026-03-02 18:50:50', '2026-03-02 18:50:50'),
(7, 4, 18, 'áo thun', 1, 890000.00, '2026-03-02 19:46:40', '2026-03-02 19:46:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `price`, `stock`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Áo sơ mi nam', 'ao-so-mi-nam', 299000.00, 50, NULL, 'images/products/ao-den-1.jpg', '2026-03-02 08:10:45', '2026-03-02 18:10:01'),
(2, 2, 'Váy đầm nữ', 'vay-dam-nu', 450000.00, 30, NULL, NULL, '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(3, 3, 'Áo thun trẻ em', 'ao-thun-tre-em', 150000.00, 40, NULL, NULL, '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(4, 4, 'Nước hoa Chanel', 'nuoc-hoa-chanel', 2500000.00, 15, NULL, NULL, '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(5, 1, 'Quần jean nam', 'quan-jean-nam', 520000.00, 25, NULL, NULL, '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(6, 2, 'Áo blouse nữ', 'ao-blouse-nu', 320000.00, 35, NULL, NULL, '2026-03-02 08:10:45', '2026-03-02 08:10:45'),
(7, 2, 'áo sơ mi', 'ao-so-mi', 890000.00, 2, 'đẹp', 'images/products/1772466211.jpg', '2026-03-02 08:43:31', '2026-03-02 08:43:31'),
(13, 1, 'nước hoa', 'nuoc-hoa', 890000.00, 2, 'đsfjkndfk', 'images/products/1772466395.jpg', '2026-03-02 08:46:35', '2026-03-02 08:46:35'),
(14, 2, 'đầm kaki', 'dam-kaki', 12000000.00, 1, 'tshkdbskfwekfb', NULL, '2026-03-02 18:24:50', '2026-03-02 18:24:50'),
(18, 2, 'áo thun', 'ao-thun', 890000.00, 2, 'đẹp', 'images/products/1772501717.jpg', '2026-03-02 18:35:17', '2026-03-02 18:35:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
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
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('e1H9UgZWYAICkLyMb33X2HWIGLg5VV2cDOkAvOci', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMjdscHdZNUdvTXAzeG5McU9WY3RmTTN6aGNVRVRyUWNvNGVnbDZCciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbiI7czo1OiJyb3V0ZSI7czoxNToiYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1773048716),
('NPVXiywHVodca2UQrifb6taxtzaxHbG8dFIflnlh', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMHNFTExSY2RuM3prMzhEY2RQMUdzVkNsTGhyNVVzTEZQRUN2UWFnWCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM0OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vb3JkZXJzIjtzOjU6InJvdXRlIjtzOjE4OiJhZG1pbi5vcmRlcnMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1772702885),
('wD6WNWKHoBj8P1UZnoDFInrnyCZGTNMuOssHaUqE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieERMNlB0bThOTmlheU1sUU1PaHZ3c0Z5T1FKS2F6OXZINkVWWUh5RiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773058245),
('Z6IZ8hbd17ccc3iEwopF21OD070S1NgRBd4N3yez', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYUVZU0YweVdVUThUYzRlWmtmQUVIaEx2SUxZcTRSZmhXY1dmeFQ3ZCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1772703301);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'linh', 'li.nguyen@gmail.com', NULL, '$2y$12$BRoUe1T/z28jCi.KcnP/cefs3NRWJnrpENmIoAHYD44AAOcngPoZi', 'user', NULL, '2026-03-02 08:27:53', '2026-03-02 08:27:53'),
(2, 'Admin', 'admin@unishop.com', NULL, '$2y$12$DVn9.aDEwwoWIJNdvwMAxOsDAowWcZpX.ft795stYDduhcYjeWTPW', 'admin', NULL, '2026-03-02 08:32:56', '2026-03-02 08:32:56'),
(3, 'tuan', 'tuanvip011@gmail.com', NULL, '$2y$12$xQ9hygWKN1Ox6zPNH4DsV.zapppvVdZiA6oW/qagLzw3WjfdXD4JW', 'user', NULL, '2026-03-02 18:50:24', '2026-03-02 18:50:24'),
(4, 'Nguyễn Anh Tuấn', 'tuanvip022@gmail.com', NULL, '$2y$12$.E..sTV8y0USO/w7yr0Ly./OyEtbtg7RLe/oLwgK/j8MalgIK1HA2', 'user', NULL, '2026-03-09 05:10:29', '2026-03-09 05:10:29');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banners_category_id_foreign` (`category_id`);

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
