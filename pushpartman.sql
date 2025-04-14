-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 26, 2025 at 03:41 PM
-- Server version: 8.0.40-0ubuntu0.24.10.1
-- PHP Version: 8.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pushpartman`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tempalte_comments`
--

CREATE TABLE `admin_tempalte_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_tempalte_comments`
--

INSERT INTO `admin_tempalte_comments` (`id`, `title`, `desc`, `world_id`, `created_at`, `updated_at`) VALUES
(1, 'qweqweqwe', 'weqqweqew', 2, '2025-01-03 03:50:13', '2025-01-03 03:50:13'),
(2, 'موضوع :‌ تبریک سال نو 1404', 'توضیحات :‌ با عرض سلام و احترام 1404', 1, '2025-01-03 04:00:14', '2025-01-03 04:00:14'),
(4, 'متن ازمایشی 5 test2', 'برای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.', 1, '2025-01-03 04:18:22', '2025-01-03 04:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `view` json DEFAULT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `title`, `desc`, `image`, `view`, `world_id`, `created_at`, `updated_at`) VALUES
(2, 'صثصثصث', 'صثصثصثصثضصثضصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصصص', 'alerts/vROJmd29TPB2X2drE7fFSqYC1vlsgiMeOkyDIw0d.png', '[3, 2, 7]', 1, '2024-12-31 02:37:46', '2025-01-12 04:29:36'),
(3, 'داده اموزشی', 'این داده امروز ویرایش شد', '', '[3, 2, 7]', 1, '2024-12-31 02:37:46', '2025-01-12 04:29:42'),
(4, 'داده اموزشی', 'این داده امروز ویرایش شد', '', '[3, 2, 7]', 1, '2024-12-31 02:37:46', '2025-01-12 04:29:46'),
(6, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۲ و ساعت {numberEnTime(۱۴۰۳-۱۰-۲۱ ۲۲:۰۰:۲۳ ب ظ)} ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:45:57', '2025-01-13 04:55:09'),
(7, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۲ و ساعت 22:00:53 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:50:31', '2025-01-13 04:55:13'),
(8, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۲ و ساعت 18:53:09 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:53:22', '2025-01-13 04:55:15'),
(9, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 18:54:56 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:55:01', '2025-01-13 04:55:17'),
(10, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 18:56:42 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:56:45', '2025-01-13 04:55:19'),
(11, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 18:57:09 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:57:19', '2025-01-13 04:55:21'),
(12, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 18:59:05 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 11:59:14', '2025-01-13 04:55:24'),
(13, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 19:01:54 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 12:01:59', '2025-01-13 04:55:26'),
(14, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۱ و ساعت 19:02:54 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-10 12:03:03', '2025-01-13 04:55:29'),
(15, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۳ و ساعت 09:52:03 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-11 02:52:46', '2025-01-13 04:55:31'),
(16, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۲ و ساعت 10:10:42 ایجاد شده است', NULL, '[3, 7, 2]', 1, '2025-01-11 03:10:53', '2025-01-13 04:55:33'),
(17, 'ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', 'لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ ۱۴۰۳-۱۰-۲۴ و ساعت 10:46:13 ایجاد شده است', NULL, '[2, 3, 7]', 1, '2025-01-24 03:46:41', '2025-01-25 11:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_sharing` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_pay` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bill_type_id` bigint UNSIGNED NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `img_pay` text COLLATE utf8mb4_unicode_ci,
  `img_bill` text COLLATE utf8mb4_unicode_ci,
  `status` enum('پرداخت شده','منتظر پرداخت') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'منتظر پرداخت',
  `type` enum('public','private') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `title`, `code_sharing`, `code_pay`, `price`, `bill_type_id`, `world_id`, `img_pay`, `img_bill`, `status`, `type`, `created_at`, `updated_at`) VALUES
(7, 'قبض گاز 1403', '798315085412', '233658', '3500000', 2, 2, NULL, 'bills/ghabz-bargh-1401.png', 'منتظر پرداخت', 'public', '2024-12-02 03:22:46', '2024-12-02 03:22:46'),
(8, 'ققققق', '850000', '8888', '25000000', 2, 1, NULL, NULL, 'منتظر پرداخت', 'public', '2024-12-02 04:02:50', '2024-12-02 04:02:50'),
(9, 'قبض اب 1403', '777777777777', '77777', '15000000', 3, 1, NULL, NULL, 'منتظر پرداخت', 'public', '2024-12-02 03:22:46', '2024-12-02 03:59:19'),
(10, 'ققققق', '850000', '8888', '25000000', 2, 1, NULL, NULL, 'منتظر پرداخت', 'public', '2024-12-02 04:02:50', '2024-12-18 03:50:52'),
(12, 'قبض آزمایشی', '3434343', '43434', '850000', 4, 1, NULL, 'bills/ov0LaOL9jPbCKDXyUDRMDvfcXQkTbQhzmNlc6HmN.png', 'منتظر پرداخت', 'public', '2024-12-08 03:58:41', '2024-12-20 07:35:51'),
(13, 'قبض برق آبان ماه', '234234234', '234234234', '234234234', 1, 1, NULL, NULL, 'منتظر پرداخت', 'public', '2024-12-18 03:20:57', '2024-12-18 03:20:57');

-- --------------------------------------------------------

--
-- Table structure for table `bill_privates`
--

CREATE TABLE `bill_privates` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code_sharing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code_pay` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bill_type_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('پرداخت شده','منتظر پرداخت') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'منتظر پرداخت',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bill_privates`
--

INSERT INTO `bill_privates` (`id`, `title`, `code_sharing`, `code_pay`, `price`, `bill_type_id`, `user_id`, `image`, `status`, `created_at`, `updated_at`) VALUES
(5, 'تست', NULL, NULL, NULL, 1, 7, '1', 'منتظر پرداخت', '2025-01-06 02:48:45', '2025-01-25 02:17:17'),
(6, 'hnnhnhnhn', 'jmjjmjmj', 'nhnhhnhn', '50000', 2, 7, 'private_bills/mxvnyabTgN37suD2DsSlBHPEWIjdn1Yxhi6c4Z7j.png', 'منتظر پرداخت', '2025-01-08 15:08:43', '2025-01-08 15:08:43');

-- --------------------------------------------------------

--
-- Table structure for table `bill_types`
--

CREATE TABLE `bill_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bill_types`
--

INSERT INTO `bill_types` (`id`, `name`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'آب', 'bi-droplet', NULL, NULL),
(2, 'گاز', 'bi-fire', NULL, NULL),
(3, 'برق', 'bi-lightning-charge', NULL, NULL),
(4, 'دیگر قبوض', 'bi-list', NULL, NULL),
(5, 'تلفن', 'bi-telephone', NULL, NULL),
(6, 'خلافی', 'bi-sign-stop', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bst_votes`
--

CREATE TABLE `bst_votes` (
  `id` bigint UNSIGNED NOT NULL,
  `elt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_start` timestamp NULL DEFAULT NULL,
  `date_end` timestamp NULL DEFAULT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `votes` json DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('تایید شده','در حال برسی','رد شده') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'تایید شده'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bst_votes`
--

INSERT INTO `bst_votes` (`id`, `elt`, `desc`, `date_start`, `date_end`, `world_id`, `created_at`, `updated_at`, `votes`, `user_id`, `status`) VALUES
(5, 'درگیر بودن حساب ها', 'رای گیری تغییر مدیریت حسابداری', '2024-12-13 20:30:00', '2024-12-22 20:30:00', 1, '2024-12-15 11:55:59', '2024-12-16 01:43:19', '[3]', 3, 'تایید شده'),
(6, '345345345', '345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345345', NULL, NULL, 1, '2024-12-16 02:11:04', '2024-12-16 03:47:40', NULL, 3, 'رد شده'),
(7, '345ertertertert', 'ertert', '2024-12-15 20:30:00', '2024-12-17 20:30:00', 1, '2024-12-16 02:12:05', '2024-12-16 04:04:19', NULL, 3, 'تایید شده'),
(8, 'رای \\یری مجدد مدیریت', 'برسی', '2024-11-20 20:30:00', '2024-12-19 20:30:00', 1, '2024-12-16 04:11:06', '2024-12-18 01:17:23', '[3]', 3, 'تایید شده'),
(9, '3223423324234', '32234234', '2024-12-15 20:30:00', '2024-12-15 20:30:00', 1, '2024-12-16 14:27:51', '2024-12-16 14:29:54', NULL, 3, 'تایید شده'),
(10, '234234234', '234234234', NULL, NULL, 1, '2024-12-18 01:18:39', '2024-12-18 04:23:12', NULL, 3, 'رد شده'),
(11, 'بسیبسی', 'بسیبسیب', '2024-12-17 20:30:00', '2024-12-17 20:30:00', 1, '2024-12-18 01:19:54', '2024-12-18 04:23:08', NULL, 3, 'تایید شده'),
(12, '567567567567', '57567567567', '2024-12-17 20:30:00', '2024-12-17 20:30:00', 1, '2024-12-18 01:51:49', '2024-12-18 01:51:49', NULL, NULL, 'تایید شده'),
(13, '567567567567', '57567567567', '2024-12-17 20:30:00', '2024-12-17 20:30:00', 1, '2024-12-18 01:52:18', '2024-12-18 01:52:18', NULL, NULL, 'تایید شده'),
(14, 'غدم مدیریت درست حسابدار', 'لطعا رسیدگی کنید', '2024-12-18 20:30:00', '2024-12-26 20:30:00', 1, '2024-12-18 04:24:32', '2024-12-20 03:02:37', '[3]', 3, 'تایید شده'),
(15, '232323', '23232323', '2024-11-25 20:30:00', '2024-12-18 20:30:00', 1, '2024-12-20 06:59:04', '2024-12-20 07:08:21', NULL, 3, 'تایید شده'),
(16, '454545', '45454554', '2024-12-27 20:30:00', '2024-12-29 20:30:00', 1, '2024-12-20 08:30:44', '2024-12-29 11:39:11', '[3]', 3, 'تایید شده'),
(17, '5343434', '343454', '2025-01-23 20:30:00', '2025-01-30 20:30:00', 1, '2025-01-10 12:06:39', '2025-01-25 00:50:09', '[7]', 3, 'تایید شده');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('09395231892|127.0.0.1', 'i:1;', 1736835576),
('09395231892|127.0.0.1:timer', 'i:1736835576;', 1736835576),
('09395231895|127.0.0.1', 'i:1;', 1732953973),
('09395231895|127.0.0.1:timer', 'i:1732953973;', 1732953973),
('09395231896|127.0.0.1', 'i:1;', 1737612336),
('09395231896|127.0.0.1:timer', 'i:1737612336;', 1737612336),
('09936179170|127.0.0.1', 'i:1;', 1736862314),
('09936179170|127.0.0.1:timer', 'i:1736862314;', 1736862314),
('09936179171|127.0.0.1', 'i:1;', 1737783930),
('09936179171|127.0.0.1:timer', 'i:1737783930;', 1737783930),
('77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:16;', 1735745511),
('77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1735745511;', 1735745511);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `world_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `world_id`, `created_at`, `updated_at`) VALUES
(1, 'تعمیر', NULL, NULL, NULL),
(2, 'نظافت', NULL, NULL, NULL),
(3, 'زیبایی', NULL, NULL, NULL),
(4, 'شارژ', NULL, NULL, NULL),
(5, 'جایگزین', NULL, NULL, NULL),
(6, 'متفرقه', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cleaner_requests`
--

CREATE TABLE `cleaner_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cleaner_requests`
--

INSERT INTO `cleaner_requests` (`id`, `title`, `desc`, `world_id`, `created_at`, `updated_at`) VALUES
(8, 'wewe234234', 'w234234ewewe', 1, '2025-01-03 15:06:30', '2025-01-05 02:07:17');

-- --------------------------------------------------------

--
-- Table structure for table `cleans`
--

CREATE TABLE `cleans` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('تایید','عدم تایید','در حال برسی') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'در حال برسی',
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cleans`
--

INSERT INTO `cleans` (`id`, `title`, `desc`, `price`, `status`, `world_id`, `created_at`, `updated_at`) VALUES
(28, '32423423', '4234234234', '2500000', 'تایید', 1, '2025-01-25 01:27:08', '2025-01-25 01:27:08');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `user_id` bigint UNSIGNED NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `comment_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comment_admins`
--

CREATE TABLE `comment_admins` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `users` json DEFAULT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comment_admins`
--

INSERT INTO `comment_admins` (`id`, `title`, `desc`, `users`, `world_id`, `created_at`, `updated_at`) VALUES
(6, '213231231', '231123123', '[\"1\", \"3\"]', 1, '2025-01-02 10:36:03', '2025-01-02 10:36:03'),
(8, '234243', '234423423', NULL, 2, '2025-01-02 10:37:27', '2025-01-02 10:37:27'),
(10, 'erwwerewr', 'werwerrwe', '[\"1\"]', 1, '2025-01-02 10:54:55', '2025-01-02 10:54:55'),
(11, 'تبریک سال نو 1404', 'با عرض سلام و احترام 1404', NULL, 1, '2025-01-03 03:05:21', '2025-01-03 03:15:47'),
(14, 'متن ازمایشی 5 test2', 'برای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.\r\nبرای دریافت مقادیر (value) یا متن داخلی تگ  در HTML می‌توانید از جاوا اسکریپت استفاده کنید. در ادامه چند مثال برای این کار آورده شده است.', NULL, 1, '2025-01-03 04:18:31', '2025-01-03 04:18:31'),
(15, 'موضوع :‌ تبریک سال نو 1408', 'توضیحات :‌ با عرض سلام و احترام 1404', '[\"2\", \"1\"]', 1, '2025-01-15 11:40:49', '2025-01-25 02:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `costs`
--

CREATE TABLE `costs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `total_price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `exp_date` timestamp NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `type` enum('public','private') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `img_cost` text COLLATE utf8mb4_unicode_ci,
  `img_pay` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `costs`
--

INSERT INTO `costs` (`id`, `title`, `body`, `total_price`, `exp_date`, `world_id`, `type`, `created_at`, `updated_at`, `category_id`, `img_cost`, `img_pay`) VALUES
(33, 'تعمیر', NULL, '500000', '2024-11-30 20:30:00', 2, 'public', '2024-12-01 11:41:43', '2024-12-01 11:41:43', 1, NULL, NULL),
(34, 'تظافت', NULL, '3500000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:41:55', '2024-12-01 11:41:55', 2, NULL, NULL),
(35, 'زیبایی', NULL, '5000000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:42:06', '2024-12-01 11:42:06', 3, NULL, NULL),
(36, 'شارژ', NULL, '950000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:42:15', '2024-12-01 11:42:15', 4, NULL, NULL),
(37, 'جایگزین', NULL, '750000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:42:27', '2024-12-01 11:42:27', 5, NULL, NULL),
(38, 'متفرقه', NULL, '3500000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:42:37', '2024-12-01 11:42:37', 6, NULL, NULL),
(39, 'تقمیر در اسانسور', NULL, '3500000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:43:12', '2024-12-01 11:43:12', 1, NULL, NULL),
(40, 'ازمایش', NULL, '250000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:45:11', '2024-12-22 13:20:47', 4, NULL, NULL),
(41, 'پارکینگ', NULL, '950000', '2024-11-30 20:30:00', 1, 'public', '2024-12-01 11:45:38', '2024-12-01 11:45:38', 1, 'costs/bA1Oe6kZk1jiQFaW0xlSTCiGl6WK8dPLJVqkK3e8.png', NULL),
(44, 'ثصصثقصثقصثق', NULL, '950000', '2024-11-30 20:30:00', 2, 'public', '2024-12-01 12:08:36', '2024-12-01 12:08:36', 5, NULL, NULL),
(49, '23423234', '234234234', '234234234', '2024-12-09 20:30:00', 1, 'public', '2024-12-10 01:28:07', '2024-12-10 01:28:07', 1, 'costs/GxrgFTapDo4hZdAtCux8LhWnbOjKPZQngCBU22rX.png', NULL),
(57, '6756756', NULL, '75675675', '2024-12-23 20:30:00', 1, 'public', '2024-12-24 03:03:27', '2024-12-24 03:03:27', 6, NULL, NULL),
(58, '34353434', '5333', '335335', '2024-12-23 20:30:00', 1, 'public', '2024-12-24 14:24:55', '2024-12-24 14:24:55', 1, NULL, NULL),
(62, '33434', '3434', '7987987', '2024-12-28 20:30:00', 1, 'public', '2024-12-29 11:36:07', '2024-12-29 11:36:07', 2, NULL, NULL),
(64, 'iiiiiiiiiii', 'iiiiiiiiiiii', '222222', '2024-12-28 20:30:00', 1, 'public', '2024-12-29 12:23:16', '2024-12-29 12:23:16', 2, NULL, NULL),
(65, '34353434', '5333', '4343434', '2024-12-28 20:30:00', 1, 'public', '2024-12-29 12:23:25', '2024-12-29 12:23:25', 1, NULL, NULL),
(69, 'uyuuy yuyuuy', 'ytyutuytuytuytyutyutuyyyyyyyyyyyyyyyyyyy yyyyyyyyyyyyyy yyyyyy yyyyyyyyy y yy yyyyyyyyyyy y', '6666666', '2025-01-02 20:30:00', 1, 'public', '2025-01-03 07:15:34', '2025-01-03 07:15:34', 2, NULL, NULL),
(70, 'iioiooiiio', 'ooooooooooooo', '80000000', '2025-01-07 20:30:00', 1, 'public', '2025-01-08 15:15:42', '2025-01-08 15:15:42', 2, NULL, NULL),
(71, 'werewrrwe', 'erwerwrew', '342432432', '2025-01-12 20:30:00', 1, 'public', '2025-01-10 12:18:29', '2025-01-10 12:18:29', 4, NULL, NULL),
(72, 'کف شوری پارکینگ', 'در روز 25 کف شوی اپارتمان اتفاق افتاد', '9500000', '2025-02-02 20:30:00', 1, 'private', '2025-01-19 01:47:50', '2025-01-19 01:47:50', 2, NULL, NULL),
(74, 'newPrivate', 'newPrivate', '950000', '2025-01-18 20:30:00', 1, 'private', '2025-01-19 03:35:59', '2025-01-19 03:35:59', 1, NULL, NULL),
(75, 'آزمایشی', 'تعمیر در اسانسور', '8500000', '2025-02-04 20:30:00', 1, 'public', '2025-01-23 04:48:18', '2025-01-23 04:48:18', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cost_breacks`
--

CREATE TABLE `cost_breacks` (
  `id` bigint UNSIGNED NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL,
  `cost_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cost_breacks`
--

INSERT INTO `cost_breacks` (`id`, `price`, `body`, `status`, `cost_id`, `user_id`, `created_at`, `updated_at`) VALUES
(103, '875000', NULL, 2, 38, 7, '2024-12-20 08:12:23', '2025-01-18 15:05:35'),
(108, '800000', NULL, 2, 34, 7, '2024-12-22 13:23:10', '2025-01-18 15:03:57'),
(112, '18918919', NULL, 2, 57, 7, '2024-12-24 03:03:38', '2025-01-18 15:05:08'),
(116, '58558559', NULL, 2, 49, 7, '2024-12-24 03:20:25', '2024-12-24 06:33:56'),
(120, '83834', NULL, 2, 58, 7, '2024-12-24 14:25:05', '2025-01-18 15:04:58'),
(124, '187500', NULL, 2, 37, 7, '2024-12-25 06:11:09', '2025-01-18 15:05:52'),
(128, '0', NULL, 2, 36, 7, '2024-12-25 06:13:26', '2024-12-25 06:14:27'),
(136, '222222', NULL, 2, 64, 7, '2024-12-29 12:24:08', '2025-01-18 15:03:49'),
(140, '1666667', NULL, 2, 69, 7, '2025-01-03 07:15:45', '2025-01-03 07:15:52'),
(144, '85608108', NULL, 2, 71, 7, '2025-01-10 12:18:37', '2025-01-19 02:44:57'),
(148, '2375000', NULL, 2, 72, 7, '2025-01-19 01:47:59', '2025-01-19 12:06:32'),
(149, '950000', 'newPrivate', 1, 74, 2, '2025-01-19 03:35:59', '2025-01-19 03:38:12'),
(157, '772728', NULL, 2, 75, 2, '2025-01-23 04:48:27', '2025-01-26 03:56:11'),
(159, '772728', NULL, 2, 75, 4, '2025-01-23 04:48:27', '2025-01-26 03:56:11'),
(160, '772728', NULL, 2, 75, 5, '2025-01-23 04:48:27', '2025-01-26 03:56:11'),
(161, '772728', NULL, 2, 75, 7, '2025-01-23 04:48:27', '2025-01-23 12:02:30'),
(165, '772728', NULL, 2, 75, 13, '2025-01-23 04:48:28', '2025-01-26 03:56:11');

-- --------------------------------------------------------

--
-- Table structure for table `cost_requests`
--

CREATE TABLE `cost_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `elt` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('رد شده','تایید شده','در حال برسی') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'در حال برسی',
  `follow` enum('سمت مدیریت اصلی','سمت رایگیری','سمت حسابداری') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'سمت مدیریت اصلی',
  `no_vote` int DEFAULT NULL,
  `yes_vote` int DEFAULT NULL,
  `date_end` timestamp NULL DEFAULT NULL,
  `date_start` timestamp NULL DEFAULT NULL,
  `pass` enum('active','unactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unactive',
  `votes` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cost_requests`
--

INSERT INTO `cost_requests` (`id`, `title`, `elt`, `desc`, `price`, `time`, `user_id`, `category_id`, `world_id`, `code`, `status`, `follow`, `no_vote`, `yes_vote`, `date_end`, `date_start`, `pass`, `votes`, `created_at`, `updated_at`) VALUES
(90, 'آزمایشی', 'تست علت', 'این یک متن ازمایشی است', '250,000', '7 روز کاری', 7, 1, 1, '3034138596', 'تایید شده', 'سمت رایگیری', 0, 1, '2025-02-10 20:30:00', '2025-01-25 01:04:14', 'unactive', '[7]', '2025-01-25 01:03:01', '2025-01-25 01:05:32'),
(91, 'آزمایشی', 'تست علت', 'ttr', 'testshode', '7 روز کاری', 7, 1, 1, '5465923173', 'رد شده', 'سمت مدیریت اصلی', NULL, NULL, NULL, NULL, 'unactive', NULL, '2025-01-25 01:09:42', '2025-01-26 04:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `debts`
--

CREATE TABLE `debts` (
  `id` bigint UNSIGNED NOT NULL,
  `total` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `user_id` bigint UNSIGNED NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_s` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_s` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_e` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_e` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `color`, `date_s`, `time_s`, `date_e`, `time_e`, `world_id`, `created_at`, `updated_at`) VALUES
(1, 'رزرو استخر بانوان', '#1f509a', '2025-01-02', '12:30:00', '2025-01-02', '15:30:00', 1, '2024-11-21 05:38:52', '2024-11-21 05:38:52'),
(2, 'رزرو استخر اقایان', '#7367f0', '2025-01-03', '11:30:00', '2025-01-03', '12:30:00', 1, '2024-11-21 05:38:52', '2024-11-21 05:38:52'),
(3, 'wwrewrewer', '#a274fd', '1403-10-21', '18:24:36', '1403-10-21', '18:24:36', 1, '2025-01-10 11:26:06', '2025-01-10 11:26:06'),
(4, 'جلسه عمومی', '#8cc859', '1403-10-22', '22:00:23', '1403-10-22', '21:45:23', 1, '2025-01-10 11:45:57', '2025-01-10 11:45:57'),
(5, 'جلسه ازمایشی', '#6c02b9', '2025-01-11', '22:00:53', '2025-01-11', '22:49:53', 1, '2025-01-10 11:50:31', '2025-01-10 11:50:31'),
(6, 'ddfdd', '#147f57', '2025-01-11', '18:53:09', '2025-01-11', '18:53:09', 1, '2025-01-10 11:53:22', '2025-01-10 11:53:22'),
(7, '243234243234weerwrew', '#584b39', '2025-01-10', '18:56:42', '2025-01-10', '18:56:42', 1, '2025-01-10 11:56:45', '2025-01-10 11:56:45'),
(8, '23423423423243', '#bd4b7a', '2025-01-10', '18:57:09', '2025-01-10', '18:57:09', 1, '2025-01-10 11:57:19', '2025-01-10 11:57:19'),
(9, 'qweewqewqweq', '#469a62', '2025-01-10', '18:59:05', '2025-01-10', '18:59:05', 1, '2025-01-10 11:59:14', '2025-01-10 11:59:14'),
(10, 'ewqweqewq', '#e0eabe', '2025-01-10', '19:00:36', '2025-01-10', '19:00:36', 1, '2025-01-10 12:00:41', '2025-01-10 12:00:41'),
(11, 'werwererwewr', '#679f76', '2025-01-10', '19:01:17', '2025-01-10', '19:01:17', 1, '2025-01-10 12:01:23', '2025-01-10 12:01:23'),
(12, '332231132312', '#fdfa79', '2025-01-10', '19:01:54', '2025-01-10', '19:01:54', 1, '2025-01-10 12:01:59', '2025-01-10 12:01:59'),
(13, '321123123123132', '#b68342', '2025-01-10', '19:02:54', '2025-01-10', '19:02:54', 1, '2025-01-10 12:03:03', '2025-01-10 12:03:03'),
(14, 'آزمایش رای گیری', '#67d4f4', '2025-01-12', '09:52:03', '2025-01-13', '09:52:03', 1, '2025-01-11 02:52:46', '2025-01-11 02:52:46'),
(15, 'جدید', '#4be6ec', '2025-01-11', '10:10:42', '2025-01-14', '10:10:42', 1, '2025-01-11 03:10:52', '2025-01-11 03:10:52'),
(16, 'جدید رای گیری', '#d19a41', '2025-01-13', '10:46:13', '2025-01-16', '10:46:13', 1, '2025-01-13 03:46:41', '2025-01-13 03:46:41');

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
-- Table structure for table `guard_cars`
--

CREATE TABLE `guard_cars` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `det` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('ورود','خروج') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ورود',
  `world_id` bigint UNSIGNED NOT NULL,
  `type` enum('user','car') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guard_cars`
--

INSERT INTO `guard_cars` (`id`, `name`, `det`, `status`, `world_id`, `type`, `created_at`, `updated_at`) VALUES
(1, 'یوسف احمدی', '0924961058', 'خروج', 1, 'user', '2024-11-21 05:38:52', '2025-01-09 02:07:00'),
(2, 'علی محمدی', '80ب987-12', 'خروج', 1, 'car', '2024-11-21 05:38:52', '2025-01-09 04:38:00'),
(3, 'تست', '09151055280', 'خروج', 1, 'user', '2025-01-09 04:33:43', '2025-01-09 04:33:48'),
(4, NULL, '85ب555-ایران 10', 'خروج', 1, 'car', '2025-01-09 04:34:34', '2025-01-09 04:37:59'),
(5, 'fsdsdfsdf', 'r3435345345', 'ورود', 1, 'user', '2025-01-09 04:40:49', '2025-01-15 11:42:27');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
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
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `icon`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 'هزینه ها', 'bi-cash-stack', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(2, 'قوانین', 'bi-easel2', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(3, 'اخطار ها', 'bi-info-circle', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(4, 'قبوض', 'bi-receipt', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(5, 'رای گیری', 'bi-award', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(6, 'اطلاعیه ها', 'bi-bell', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(7, 'نظافت', 'bi-stars', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(8, 'گفتوگو', 'bi-chat', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(10, 'مدیریت حسابداری', 'bi-person-check', 2, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(11, 'مدیریت رای گیری', 'bi-person-check', 3, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(15, 'مدیریت اصلی', 'bi-person-check', 8, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(18, 'مدیریت قبوض', 'bi-person-check', 11, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(19, 'درخواست ها', 'bi-stickies', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(20, 'شخصی', 'bi-phone', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(21, 'نگهبانی', 'bi-shield-exclamation', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(24, 'ساختمان من', 'bi-info-circle', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(25, 'پشتیبانی', 'bi-person-raised-hand', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51');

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
(1, '0001_01_00_000000_create_roles_table', 1),
(2, '0001_01_00_000000_create_worlds_table', 1),
(3, '0001_01_01_000000_create_users_table', 1),
(4, '0001_01_01_000001_create_cache_table', 1),
(5, '0001_01_01_000002_create_jobs_table', 1),
(6, '2024_11_25_041543_create_world_users_table', 1),
(7, '2024_11_25_044642_create_menus_table', 1),
(8, '2024_11_25_044954_create_sub_menus_table', 1),
(9, '2024_11_25_062551_create_rolues_table', 1),
(10, '2024_11_26_040221_create_role_users_table', 1),
(11, '2024_11_27_061219_create_costs_table', 2),
(12, '2024_11_27_061223_create_cost_breacks_table', 2),
(13, '2024_11_27_130533_add_type_to_costs', 3),
(14, '2024_11_27_132417_add_link_pay_to_worlds', 4),
(15, '2024_11_30_132931_add_pelan_to_worlds', 5),
(16, '2024_11_30_133606_add_pelan_to_worlds', 6),
(17, '2024_12_01_064547_create_categories_table', 7),
(18, '2024_12_01_065511_add_category_to_costs', 8),
(19, '2024_12_02_044344_create_bills_table', 9),
(20, '2024_12_02_04434_create_bills_table', 10),
(21, '2024_12_02_050020_create_bill_types_table', 11),
(22, '2024_12_02_050248_add_bill_type_id_to_bills', 11),
(23, '2024_12_02_04433_create_bill_types_table', 11),
(24, '2024_12_06_071616_create_cost_requests_table', 12),
(25, '2024_12_06_081752_add_code_to_cost_requests', 13),
(26, '2024_12_06_071618_create_cost_requests_table', 14),
(27, '2024_12_08_070309_add_img_to_bills', 15),
(28, '2024_12_08_142449_add_img_to_costs', 16),
(29, '2024_12_10_040247_add_img_to_costs', 17),
(30, '2024_12_14_152122_create_bst_votes_table', 18),
(31, '2024_12_14_152816_create_user_votes_table', 18),
(32, '2024_12_15_045748_add_vote_to_cost_requests', 19),
(33, '2024_12_15_065800_add_status_to_cost_requests', 20),
(34, '2024_12_15_141441_add_votes_to_cost_request', 21),
(35, '2024_12_15_155621_add_votes_to_user_votes', 22),
(36, '2024_12_15_160855_add_votes_to_bst_votes', 23),
(37, '2024_12_16_045739_add_user_id_to_bst_vote', 24),
(38, '2024_12_16_050148_add_status_to_bst_votes', 25),
(39, '2024_12_16_051148_add_status_to_bst_votes', 26),
(40, '2024_12_16_143950_create_rules_table', 27),
(41, '2024_12_16_144112_create_sub_rules_table', 27),
(42, '2024_12_16_144438_add_world_id_to_rules', 28),
(43, '2024_12_17_143335_create_notives_table', 29),
(44, '2024_12_17_144105_add_model_to_notifes', 30),
(45, '2024_12_17_144903_add_model_to_notives', 31),
(46, '2024_12_18_143915_create_warnings_table', 32),
(47, '2024_12_19_152051_add_icon_to_bill_types', 33),
(48, '2024_12_24_131212_create_warnings_table', 34),
(49, '2024_12_24_131947_create_user_warnings_table', 34),
(50, '2024_12_24_144418_add_date_to_warnings', 35),
(51, '2024_12_26_145512_create_cleaner_requests_table', 36),
(52, '2024_12_26_150940_create_cleans_table', 37),
(54, '2024_12_31_043452_create_alerts_table', 38),
(55, '2025_01_01_135447_create_comments_table', 39),
(56, '2025_01_02_042001_add_comment_id_to_comments', 40),
(57, '2025_01_02_060543_create_comment_admins_table', 41),
(58, '2025_01_03_070552_create_admin_tempalte_comments_table', 42),
(59, '2025_01_05_051713_create_notes_table', 43),
(60, '2025_01_05_154045_create_bill_privates_table', 44),
(61, '2025_01_06_080229_create_zuns_table', 45),
(62, '2025_01_06_080536_create_sub_zuns_table', 45),
(63, '2025_01_06_133706_create_sub_zuns_table', 46),
(64, '2025_01_09_045056_create_guard_cars_table', 47),
(65, '2025_01_09_140344_create_events_table', 48),
(66, '2025_01_10_130213_add_times_to_events', 49),
(67, '2025_01_14_133913_add_setting_to_worlds', 50),
(68, '2025_01_16_134323_add_option_to_worlds', 51),
(69, '2025_01_16_135925_create_debts_table', 52),
(70, '2025_01_16_141616_add_option_to_users', 53),
(71, '2025_01_16_184910_add_home_to_users', 54),
(72, '2025_01_18_065042_create_payment_consts_table', 55),
(73, '2025_01_18_073425_add_status_to_payment_consts', 56),
(74, '2025_01_19_053245_add_cost_id_to_payment_consts', 57),
(75, '2025_01_21_043805_create_planes_table', 58),
(76, '2025_01_21_045616_add_text_plane_to_worlds', 59),
(77, '2025_01_22_054728_add_plane_id_to_worlds', 13),
(78, '2025_01_22_072719_add_image_to_users', 60);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `title`, `desc`, `user_id`, `created_at`, `updated_at`) VALUES
(2, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(3, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(4, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(5, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(6, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(7, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(8, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(9, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(10, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(11, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(12, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(13, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(14, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(15, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(16, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53'),
(17, '223423442334324234rwewewer', '234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer234234243234324rewrwer', 7, '2025-01-05 02:41:09', '2025-01-05 11:07:53');

-- --------------------------------------------------------

--
-- Table structure for table `notives`
--

CREATE TABLE `notives` (
  `id` bigint UNSIGNED NOT NULL,
  `from` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_role` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notives`
--

INSERT INTO `notives` (`id`, `from`, `body`, `world_id`, `model`, `created_at`, `updated_at`, `is_role`) VALUES
(99, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار کسر شد', 1, 'مدیریت', '2025-01-18 02:57:35', '2025-01-18 02:57:35', 7),
(100, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار اضافه شد', 1, 'مدیریت', '2025-01-18 03:04:58', '2025-01-18 03:04:58', 7),
(101, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 03:16:40', '2025-01-18 03:16:40', 7),
(105, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-18 04:11:06', '2025-01-18 04:11:06', 7),
(106, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-18 04:12:23', '2025-01-18 04:12:23', 7),
(107, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-18 04:16:03', '2025-01-18 04:16:03', 7),
(108, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-18 04:23:48', '2025-01-18 04:23:48', 7),
(109, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار صفر شد', 1, 'مدیریت', '2025-01-18 04:23:51', '2025-01-18 04:23:51', 7),
(110, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:03:49', '2025-01-18 15:03:49', 7),
(111, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:03:57', '2025-01-18 15:03:57', 7),
(112, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:04:59', '2025-01-18 15:04:59', 7),
(113, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:05:08', '2025-01-18 15:05:08', 7),
(114, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:05:35', '2025-01-18 15:05:35', 7),
(115, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-18 15:05:52', '2025-01-18 15:05:52', 7),
(116, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار اضافه شد', 1, 'مدیریت', '2025-01-19 00:59:58', '2025-01-19 00:59:58', 7),
(117, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 01:00:32', '2025-01-19 01:00:32', 7),
(121, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-19 01:01:03', '2025-01-19 01:01:03', 7),
(122, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار صفر شد', 1, 'مدیریت', '2025-01-19 01:09:10', '2025-01-19 01:09:10', 7),
(123, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار اضافه شد', 1, 'مدیریت', '2025-01-19 01:09:17', '2025-01-19 01:09:17', 7),
(124, 'هزینه', 'هزینه جدید توسط مدیریت حسابداری ثبت شد', 1, 'حسابدار', '2025-01-19 01:47:50', '2025-01-19 01:47:50', NULL),
(125, 'حسابداری', 'ریز هزینه برای ساکنین تعریف شد', 1, 'حسابدار', '2025-01-19 01:47:59', '2025-01-19 01:47:59', NULL),
(126, 'هزینه', 'یک بدهی دستی وارد شده توسز مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:10:15', '2025-01-19 02:10:15', 7),
(127, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:11:16', '2025-01-19 02:11:16', 7),
(128, 'عادی', 'یک کاربر درخواست برسی پرداختی بدهی خود را دارد', 1, 'نرمال', '2025-01-19 02:14:31', '2025-01-19 02:14:31', 7),
(129, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 02:29:56', '2025-01-19 02:29:56', 7),
(130, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:44:11', '2025-01-19 02:44:11', 7),
(131, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:44:45', '2025-01-19 02:44:45', 7),
(132, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:49:56', '2025-01-19 02:49:56', 7),
(133, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:50:06', '2025-01-19 02:50:06', 7),
(134, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:50:12', '2025-01-19 02:50:12', 7),
(135, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:50:56', '2025-01-19 02:50:56', 7),
(136, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:52:18', '2025-01-19 02:52:18', 7),
(137, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:52:43', '2025-01-19 02:52:43', 7),
(138, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:53:07', '2025-01-19 02:53:07', 7),
(139, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 02:54:11', '2025-01-19 02:54:11', 7),
(140, 'هزینه', 'یک بدهی توسط مدیریت یا حسابدار صفر شد', 1, 'مدیریت', '2025-01-19 02:54:19', '2025-01-19 02:54:19', 7),
(141, 'عادی', 'یک کاربر درخواست برسی پرداختی بدهی خود را دارد', 1, 'نرمال', '2025-01-19 03:01:45', '2025-01-19 03:01:45', 7),
(142, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:02:25', '2025-01-19 03:02:25', 7),
(144, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:15:31', '2025-01-19 03:15:31', 7),
(145, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:28:30', '2025-01-19 03:28:30', 7),
(146, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:28:52', '2025-01-19 03:28:52', 7),
(147, 'هزینه', 'هزینه جدید توسط مدیریت حسابداری ثبت شد', 1, 'حسابدار', '2025-01-19 03:32:29', '2025-01-19 03:32:29', NULL),
(148, 'هزینه', 'هزینه جدید توسط مدیریت حسابداری ثبت شد', 1, 'حسابدار', '2025-01-19 03:35:59', '2025-01-19 03:35:59', 7),
(149, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:37:40', '2025-01-19 03:37:40', 7),
(150, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-19 03:38:03', '2025-01-19 03:38:03', 7),
(151, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 03:38:12', '2025-01-19 03:38:12', 7),
(152, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 03:39:42', '2025-01-19 03:39:42', 7),
(158, 'حسابداری', 'ریز هزینه برای ساکنین تعریف شد', 1, 'حسابدار', '2025-01-19 12:01:07', '2025-01-19 12:01:07', NULL),
(159, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-19 12:06:33', '2025-01-19 12:06:33', 7),
(160, 'حسابداری', 'یک هزینه توسط مدیر حسابداری حذف شد', 1, 'حسابدار', '2025-01-23 04:47:53', '2025-01-23 04:47:53', NULL),
(161, 'هزینه', 'هزینه جدید توسط مدیریت حسابداری ثبت شد', 1, 'حسابدار', '2025-01-23 04:48:18', '2025-01-23 04:48:18', NULL),
(162, 'حسابداری', 'ریز هزینه برای ساکنین تعریف شد', 1, 'حسابدار', '2025-01-23 04:48:27', '2025-01-23 04:48:27', NULL),
(163, 'مدیریت', 'اطلاعات یک کاربر توسط مدیریت ساختمان ویرایش شد', 1, 'ویرایش', '2025-01-23 10:27:58', '2025-01-23 10:27:58', 5),
(164, 'مدیریت', 'اطلاعات یک کاربر توسط مدیریت ساختمان ویرایش شد', 1, 'ویرایش', '2025-01-23 10:28:18', '2025-01-23 10:28:18', 4),
(165, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-23 12:01:41', '2025-01-23 12:01:41', 7),
(166, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-23 12:01:45', '2025-01-23 12:01:45', 7),
(167, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-23 12:02:01', '2025-01-23 12:02:01', 7),
(168, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-23 12:02:30', '2025-01-23 12:02:30', 7),
(169, 'هزینه', 'یک بدهی دستی وارد شده توسط مدیریت برسی شد', 1, 'مدیریت', '2025-01-24 08:20:54', '2025-01-24 08:20:54', 7),
(170, 'رای', 'یک رای ثبت شد', 1, 'عادی', '2025-01-25 00:50:09', '2025-01-25 00:50:09', NULL),
(171, 'عادی', 'یک درخواست جدید از سمت کاربر ثبت شد', 1, 'فرایند', '2025-01-25 01:03:01', '2025-01-25 01:03:01', NULL),
(172, 'مدیریت', 'وضعیت درخواست هزینه توسط مدیریت تغییر کرد', 1, 'عادی', '2025-01-25 01:03:22', '2025-01-25 01:03:22', 7),
(173, 'مدیریت', 'وضعیت درخواست هزینه توسط مدیریت تغییر کرد و اماده رای گیری است', 1, 'عادی', '2025-01-25 01:03:25', '2025-01-25 01:03:25', 7),
(174, 'رای', 'یک رای ثبت شد', 1, 'عادی', '2025-01-25 01:05:32', '2025-01-25 01:05:32', NULL),
(175, 'عادی', 'یک درخواست جدید از سمت کاربر ثبت شد', 1, 'فرایند', '2025-01-25 01:09:42', '2025-01-25 01:09:42', NULL),
(176, 'متصدی نظافت', 'یک درخواست نظافت توسط مدیریت نطافتی ایجاد شد', 1, 'متصدی نظافت', '2025-01-25 01:27:08', '2025-01-25 01:27:08', NULL),
(177, 'مدیریت', 'یک پیام توسط مدیریت ویرایش شد', 1, 'عادی', '2025-01-25 02:15:20', '2025-01-25 02:15:20', NULL),
(178, 'اطلاعیه', 'یک اطلاعیه توسط کاربر ساختمان برسی شد', 1, 'عادی', '2025-01-25 11:32:42', '2025-01-25 11:32:42', 7),
(179, 'اطلاعیه', 'یک اطلاعیه توسط کاربر ساختمان برسی شد', 1, 'عادی', '2025-01-25 11:57:01', '2025-01-25 11:57:01', 7),
(180, 'عادی', 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد', 1, 'نرمال', '2025-01-25 12:14:29', '2025-01-25 12:14:29', 2),
(181, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-26 03:56:11', '2025-01-26 03:56:11', 2),
(182, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-26 03:56:11', '2025-01-26 03:56:11', 4),
(183, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-26 03:56:11', '2025-01-26 03:56:11', 5),
(184, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-26 03:56:11', '2025-01-26 03:56:11', 7),
(185, 'حسابداری', 'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد', 1, 'حسابدار', '2025-01-26 03:56:11', '2025-01-26 03:56:11', 13),
(186, 'مدیریت', 'وضعیت درخواست هزینه توسط مدیریت تغییر کرد', 1, 'عادی', '2025-01-26 04:22:14', '2025-01-26 04:22:14', 7);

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
-- Table structure for table `payment_consts`
--

CREATE TABLE `payment_consts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('برسی شد','برسی نشده') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'برسی نشده',
  `cost_breack_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_consts`
--

INSERT INTO `payment_consts` (`id`, `user_id`, `world_id`, `desc`, `created_at`, `updated_at`, `status`, `cost_breack_id`) VALUES
(9, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:29:13', '2025-01-19 02:44:11', 'برسی شد', 148),
(10, 7, 1, 'این کاربر بدهی دستی را پرداخت کرده است و پس از برسی پرداختی در پنل زرین پال خود بدهی را طبق میزان پرداختی بدهی میزان بدهی را تغییر داده یا درصورت کامل پرداخت کردن میتواند بدهی کاربر را صفر کنید تا از لیست بدهیکاران ساختمان حذف شود', '2025-01-19 02:29:55', '2025-01-19 02:54:11', 'برسی شد', NULL),
(11, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:44:37', '2025-01-19 02:44:44', 'برسی شد', 148),
(12, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه werewrrwe', '2025-01-19 02:44:57', '2025-01-19 02:50:12', 'برسی شد', 144),
(13, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:45:25', '2025-01-19 02:50:06', 'برسی شد', 148),
(14, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:49:43', '2025-01-19 02:49:56', 'برسی شد', 148),
(15, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:50:50', '2025-01-19 02:50:56', 'برسی شد', 148),
(16, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:51:56', '2025-01-19 02:52:18', 'برسی شد', 148),
(17, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:52:36', '2025-01-19 02:52:43', 'برسی شد', 148),
(18, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:53:00', '2025-01-19 02:53:07', 'برسی شد', 148),
(19, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:58:07', '2025-01-19 02:58:07', 'برسی نشده', 148),
(20, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 02:58:42', '2025-01-19 02:58:42', 'برسی نشده', 148),
(21, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:00:26', '2025-01-19 03:00:26', 'برسی نشده', 148),
(22, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:00:33', '2025-01-19 03:00:33', 'برسی نشده', 148),
(23, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:01:44', '2025-01-24 08:20:54', 'برسی شد', 148),
(24, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:02:25', '2025-01-19 03:02:25', 'برسی نشده', 148),
(25, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:03:09', '2025-01-19 03:03:09', 'برسی نشده', 148),
(26, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:03:19', '2025-01-19 03:03:19', 'برسی نشده', 148),
(27, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:03:33', '2025-01-19 03:03:33', 'برسی نشده', 148),
(28, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:04:24', '2025-01-19 03:04:24', 'برسی نشده', 148),
(29, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:05:40', '2025-01-19 03:05:40', 'برسی نشده', 148),
(30, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:06:14', '2025-01-19 03:06:14', 'برسی نشده', 148),
(31, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:06:34', '2025-01-19 03:06:34', 'برسی نشده', 148),
(32, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:07:20', '2025-01-19 03:07:20', 'برسی نشده', 148),
(33, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:08:04', '2025-01-19 03:08:04', 'برسی نشده', 148),
(34, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:08:51', '2025-01-19 03:08:51', 'برسی نشده', 148),
(35, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:09:22', '2025-01-19 03:09:22', 'برسی نشده', 148),
(36, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:09:58', '2025-01-19 03:09:58', 'برسی نشده', 148),
(37, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:11:17', '2025-01-19 03:11:17', 'برسی نشده', 148),
(38, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:12:09', '2025-01-19 03:12:09', 'برسی نشده', 148),
(39, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:12:30', '2025-01-19 03:12:30', 'برسی نشده', 148),
(40, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:13:29', '2025-01-19 03:13:29', 'برسی نشده', 148),
(41, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:14:08', '2025-01-19 03:14:08', 'برسی نشده', 148),
(42, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:15:31', '2025-01-19 03:15:31', 'برسی نشده', 148),
(43, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:19:07', '2025-01-19 03:19:07', 'برسی نشده', 148),
(44, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:19:22', '2025-01-19 03:19:22', 'برسی نشده', 148),
(45, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:19:47', '2025-01-19 03:19:47', 'برسی نشده', 148),
(46, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:20:36', '2025-01-19 03:20:36', 'برسی نشده', 148),
(47, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:21:15', '2025-01-19 03:21:15', 'برسی نشده', 148),
(48, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:23:14', '2025-01-19 03:23:14', 'برسی نشده', 148),
(49, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:24:04', '2025-01-19 03:24:04', 'برسی نشده', 148),
(50, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:24:41', '2025-01-19 03:24:41', 'برسی نشده', 148),
(51, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:25:35', '2025-01-19 03:25:35', 'برسی نشده', 148),
(52, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:26:39', '2025-01-19 03:26:39', 'برسی نشده', 148),
(53, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:27:12', '2025-01-19 03:27:12', 'برسی نشده', 148),
(54, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:27:32', '2025-01-19 03:27:32', 'برسی نشده', 148),
(55, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:28:30', '2025-01-19 03:28:30', 'برسی نشده', 148),
(56, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه کف شوری پارکینگ', '2025-01-19 03:28:52', '2025-01-19 12:06:32', 'برسی شد', 148),
(57, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه newPrivate', '2025-01-19 03:37:40', '2025-01-19 03:39:42', 'برسی شد', 149),
(58, 7, 1, ' کاربری به نام اقای رسمتی با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه newPrivate', '2025-01-19 03:38:03', '2025-01-19 03:38:12', 'برسی شد', 149),
(62, 7, 1, ' کاربری به نام اقای نایب زاده با شماره  09395231890 درخواست برسی پرداختی خود را داده است برای هزینه آزمایشی', '2025-01-23 12:02:01', '2025-01-23 12:02:30', 'برسی شد', 161),
(63, 2, 1, ' کاربری به نام اقای محسنی با شماره  09100109848 درخواست برسی پرداختی خود را داده است برای هزینه آزمایشی', '2025-01-25 12:14:29', '2025-01-25 12:14:29', 'برسی نشده', 157);

-- --------------------------------------------------------

--
-- Table structure for table `planes`
--

CREATE TABLE `planes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `planes`
--

INSERT INTO `planes` (`id`, `name`, `price`, `image`, `created_at`, `updated_at`) VALUES
(1, 'آزمایشی', '0', 'test_plane.png', NULL, NULL),
(2, 'پایه', '45000', 'base_plane.png', NULL, NULL),
(3, 'کامل', '65000', 'pro_plane.png', NULL, NULL),
(4, 'حرفه ای', '95000', 'max_plane.png', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'کاربر عادی', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(2, 'حسابدار', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(3, 'مدیر ارآ', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(4, 'مدیر رویداد', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(5, 'مدیر نظافتی', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(6, 'مدیریت اخطار ها', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(8, 'مدیر اصلی', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(10, 'دارای نقش', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(11, 'مدیریت قبوض', '2024-11-26 03:49:50', '2024-11-26 03:49:50'),
(12, 'نگهبانی', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_users`
--

CREATE TABLE `role_users` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_users`
--

INSERT INTO `role_users` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`) VALUES
(27, 13, 2, '2025-01-22 03:16:40', '2025-01-22 03:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `rolues`
--

CREATE TABLE `rolues` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rolues`
--

INSERT INTO `rolues` (`id`, `title`, `body`, `created_at`, `updated_at`) VALUES
(1, NULL, 'این یک متن ازمایشی برای بخش قوانین ساختمان است و لطفا این متن را در نظر نگیرید که باعث گمراهی نشود', '2024-11-26 03:49:50', '2024-11-26 03:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `rules`
--

CREATE TABLE `rules` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `img` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `world_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rules`
--

INSERT INTO `rules` (`id`, `title`, `code`, `img`, `created_at`, `updated_at`, `world_id`) VALUES
(2, 'ازمایش', '75121011', 'rules/Ayy1zmMmwvYf0C6CEjR91c7HSxg6EKcJq9d1o6JN.png', '2024-12-16 14:51:37', NULL, 1),
(7, 'ازمایش', '75121011', 'rules/Ayy1zmMmwvYf0C6CEjR91c7HSxg6EKcJq9d1o6JN.png', '2024-12-16 14:51:37', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dsIobS9r62jAXSZFblLMOnYniIubieyHnkVVnGIg', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:134.0) Gecko/20100101 Firefox/134.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiamdKdzBscEtHeVg1ZGJlR3gzdVJPdGEySFprOHl2SHBtblNVZDNTRSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3BhbmVsL3ZvdGUvYWRtaW4vY3JlYXRlIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wYW5lbC92b3RlL2FkbWluL2NyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1737876811),
('FjRE0wK0szg3nmobMEiENiaIySlVoPcbiDIP7jBv', 7, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:134.0) Gecko/20100101 Firefox/134.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQU9zN1pRVlFvbW5hbnBDMUZNMDIyVmlNajdIVVU1bkhpaHQzbHFtNCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjUyOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvcGFuZWwvYWRtaW4vYWRtaW4vY29zdC9yZXF1ZXN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Nzt9', 1737877934);

-- --------------------------------------------------------

--
-- Table structure for table `sub_menus`
--

CREATE TABLE `sub_menus` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_menus`
--

INSERT INTO `sub_menus` (`id`, `name`, `address`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, 'هزینه ها', '/panel/costs', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(2, 'درخواست هزینه', '/panel/costs/request', 19, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(4, 'پیگیری درخواست هزینه/رویدادها', '/panel/costs/follow', 19, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(5, 'قوانین عمومی اپارتمان نشینی', 'https://dadista.org/blog/rules-of-apartment-living-law/', 2, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(6, 'قانوانین ثبت شده مدیریت', '/panel/rules/admin', 2, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(8, 'اخطار ساکنین', '/panel/warning/', 3, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(9, 'تمامی قبض های ساختمان', '/panel/bill/', 4, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(12, 'رای گیری درخواست ها', '/panel/vote/my', 5, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(13, 'اطلاعیه فرایند', '/panel/notife/public', 6, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(14, 'اطلاعیه', '/panel/notife/private', 6, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(19, 'گفتوگو عمومی', '/panel/chat/public', 8, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(20, ' پیام های  مدیریت', '/panel/chat/admin', 8, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(22, 'مدیریت پرداختی ها', '/panel/costs/admin', 10, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(23, 'ایجاد بستر جدید رای گیری', '/panel/vote/admin/create', 11, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(32, ' درخواست هزینه/رویداد ساکنین', '/panel/admin/admin/cost/request', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(34, ' درخواست رای گیری ساکنین', '/panel/admin/admin/vote/request', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(38, 'مدیریت منوها', '/panel/admin/admin/menu', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(41, 'مدیریت قبض ها', '/panel/bill/admin', 18, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(42, 'خواست رای گیری ساکنین', '/panel/vote/request', 19, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(43, 'پیام های تکی', '/panel/chat/admin', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(44, 'بخش نظافت', '/panel/clean/public', 7, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(45, 'مدیریت نقش ها/کاربران', '/panel/admin/admin/roles', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(46, 'مدیریت رویدادها', '/panel/events', 15, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(48, 'یادداشت ها شخصی', '/panel/notes', 20, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(49, 'ورودی و خروجی ها', '/panel/guard', 21, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(50, 'قبوض شخصی', '/panel/bill/my', 20, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(51, 'رزرو مشاعات و رویداد ها', '/panel/events', 24, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(53, 'نرم افزار/ساختمان/ساکنین', '/panel/info', 24, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(54, 'اسناد ساختمان', '/panel/document', 24, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(55, 'درخواست رویداد', '/panel/events/request', 19, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(57, 'بدهی ها', '/panel/debt', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(58, 'پرداختی ها', '/panel/costs/payments', 1, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(60, 'پشتیبانی نرم افزار', '/panel/help', 25, '2024-11-26 03:49:51', '2024-11-26 03:49:51'),
(61, ' اموزش نرم افزار', '/help', 25, '2024-11-26 03:49:51', '2024-11-26 03:49:51');

-- --------------------------------------------------------

--
-- Table structure for table `sub_rules`
--

CREATE TABLE `sub_rules` (
  `id` bigint UNSIGNED NOT NULL,
  `rule_id` bigint UNSIGNED NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_rules`
--

INSERT INTO `sub_rules` (`id`, `rule_id`, `body`, `created_at`, `updated_at`) VALUES
(5, 7, 'این متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی استاین متن ازمایشی است', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sub_zuns`
--

CREATE TABLE `sub_zuns` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hidden` enum('true','false') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `zun_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_zuns`
--

INSERT INTO `sub_zuns` (`id`, `title`, `desc`, `image`, `hidden`, `zun_id`, `created_at`, `updated_at`) VALUES
(29, 'qweqwe qwe qw', 'e qwe qwe', 'sub_zuns/2v8f8tAhtRvhAnrICWOjGMce6dcCFWNGyLfbjglE.png', 'true', 2, '2025-01-07 04:30:42', '2025-01-08 12:11:54'),
(30, 'سند جدید', 'یک متن جدید', 'sub_zuns/TQqQL9CFhAmvPx3SlmG3UdxAGFI6Z7BVdQ7rJmyy.png', 'true', 2, '2025-01-08 11:41:48', '2025-01-08 12:11:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED DEFAULT NULL,
  `role_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `home_size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_family` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_parking` enum('دارد','ندارد') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_store` enum('دارد','ندارد') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_room` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_type` enum('مالک','اجاره') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `total_debt` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `image`, `email`, `email_verified_at`, `password`, `mobile`, `world_id`, `role_id`, `home_size`, `home_family`, `home_parking`, `home_store`, `home_room`, `home_type`, `remember_token`, `created_at`, `updated_at`, `total_debt`) VALUES
(1, 'طبقه چهارم', NULL, NULL, '2024-11-26 03:49:50', '$2y$12$6ks.Sjut9o99Jie3DBoAzeefgA3maum6Zr.BwQB9VCuHF87IFwW1e', '09372134158', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'WKlZXUvEK9', '2024-11-26 03:49:51', '2025-01-21 11:29:19', '0'),
(2, 'اقای محسنی', NULL, NULL, '2024-11-26 03:49:50', '$2y$12$p70fl2unpiUB.ZazMUsjWe2W8Ln/IqrWjzeiFB3zSbAqkNBT.lyWK', '09100109848', 1, 1, '145', NULL, NULL, NULL, NULL, NULL, '4V8eoI2sR6NSRJJHg7O1lQO2vrRPdTkplA9A16YcRbwkZxjMOyLsj8mmJDpe', '2024-11-26 03:49:51', '2025-01-22 00:42:10', '0'),
(3, 'آقای نژادی', NULL, NULL, '2024-11-26 03:49:50', '$2y$12$p70fl2unpiUB.ZazMUsjWe2W8Ln/IqrWjzeiFB3zSbAqkNBT.lyWK', '09936179172', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'pebIai6rZ1t4G7PV7QDuug7W17b9sczMzsbZGi7Gtbzu1dJy5WgojyQUuVyf', '2024-11-26 03:49:51', '2025-01-25 12:05:51', '0'),
(4, 'آقای رفعتی', NULL, NULL, '2024-11-26 03:49:50', '$2y$12$p70fl2unpiUB.ZazMUsjWe2W8Ln/IqrWjzeiFB3zSbAqkNBT.lyWK', '09395231893', 1, 1, '180', NULL, NULL, NULL, NULL, NULL, 'psBM8IADKpzJF2yHEaDUMMfqolgJa6QKb4UVdbFz5q0ZXA0QVSIj8kz9bltB', '2024-11-26 03:49:51', '2025-01-23 10:28:18', '0'),
(5, 'آقای محمدی', NULL, NULL, '2024-11-26 03:49:50', '$2y$12$p70fl2unpiUB.ZazMUsjWe2W8Ln/IqrWjzeiFB3zSbAqkNBT.lyWK', '09395231894', 1, 1, '130', '4', NULL, NULL, NULL, NULL, 'uKFKT15PFTcyflPZzUWhTAVleqsVkicCScAXao7ror0eDHk6iCzyHoLBNQdL', '2024-11-26 03:49:51', '2025-01-23 10:27:58', '0'),
(7, 'اقای نایب زاده', 'users/71424134.jpeg', NULL, '2024-11-26 03:49:50', '$2y$12$73Cy8co3oXKPDpnnuTwW7./Rs2vvgKYaewcOss.XETpL2gppWhLpO', '09395231890', 1, 8, '130', '2', 'دارد', 'ندارد', '2', 'اجاره', 'ZQhuIhlqWqA8ZePvLOdMoL3Yx3tl0ld1VqEpQ03I0lxUaZDR5PPrwabpqPyo', '2024-11-26 03:49:51', '2025-01-23 03:17:01', '0'),
(8, 'ertertert', NULL, NULL, NULL, '$2y$12$0mFtelRLgL/pjWBWwIB4pO00mg7nYEJjOjtiwdMBMR4XzuHnR0qC.', '09395231891', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 01:59:01', '2025-01-22 02:05:38', '0'),
(9, 'wewerwerrew', NULL, NULL, NULL, '$2y$12$cB83zCKunCTNg.GcdZlRC.OX9mk.AsfcBtQHolrHfQiTVVI9lpYWS', '09395231899', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 02:06:07', '2025-01-22 02:06:14', '0'),
(10, 'sdfsdfsdf', NULL, NULL, NULL, '$2y$12$3SHR4qIulaiWA3NtIbfMhuU3H/DLt4ApG/otbEa07Woi8sM2O6RMS', '09395231898', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 02:06:29', '2025-01-23 10:27:27', '0'),
(11, 'dsfgdfgdfgdfg', NULL, NULL, NULL, '$2y$12$Y/z0SgzlLIqU.qzdrNFB/edvDRJlgWZ9uCtoMijcxNuGq0g3Kc.8q', '09395231895', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 02:08:47', '2025-01-23 10:27:23', '0'),
(12, 'treeteretetr', NULL, NULL, NULL, '$2y$12$ClM4lwl28aym.qDoO/OK..W/oIasjwxPNOh/euGBTek.9aU9sl/1O', '09395231892', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 02:09:54', '2025-01-23 10:27:20', '0'),
(13, 'اقای رسمتی نژاد', NULL, NULL, NULL, '$2y$12$RbfvuM8cb3Q7IVEgZ4ZOzuWyU8JpXZ92hsXKjZOMXU76yimtneSf6', '09395231896', 1, 2, '130', '4', 'دارد', 'دارد', '2', 'مالک', NULL, '2025-01-22 02:10:40', '2025-01-22 02:10:40', '250000'),
(14, 'جلالیان', NULL, NULL, NULL, '$2y$12$vi9tFHSJ7mQ.lrUNR1DKVuWab6sbBRiwcXnEIieWAX8rRvDgpOylO', '09585231890', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-22 03:25:26', '2025-01-23 10:27:16', '0'),
(15, 'ssdfsdfsdf', NULL, NULL, NULL, '$2y$12$xiaJ3NWKOGIvMkBV2PGWtun4PvsRAbbPWPMGocE8gllknkvDx0qCq', '09151055204', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-23 04:27:59', '2025-01-23 10:27:11', '0');

-- --------------------------------------------------------

--
-- Table structure for table `user_votes`
--

CREATE TABLE `user_votes` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `bst_vote_id` bigint UNSIGNED NOT NULL,
  `count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `votes` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_votes`
--

INSERT INTO `user_votes` (`id`, `user_id`, `bst_vote_id`, `count`, `created_at`, `updated_at`, `votes`) VALUES
(9, 7, 5, 2, '2024-12-15 11:55:59', '2024-12-16 01:43:19', NULL),
(15, 7, 8, 0, '2024-12-16 04:11:06', '2024-12-16 04:11:06', NULL),
(30, 7, 17, 1, '2025-01-10 12:06:39', '2025-01-25 00:50:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_warnings`
--

CREATE TABLE `user_warnings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `warning_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warnings`
--

CREATE TABLE `warnings` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `elt` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` enum('رفع نشده','رفع شده') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'رفع نشده',
  `code` int NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `worlds`
--

CREATE TABLE `worlds` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `test_plane` enum('no','yes') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `date_end` timestamp NOT NULL,
  `date_start` timestamp NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_hidden` json DEFAULT NULL,
  `gurd_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `link_pay` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expire` timestamp NOT NULL,
  `pelan` enum('free','base','pro') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `id_bot` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `plane_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `worlds`
--

INSERT INTO `worlds` (`id`, `name`, `test_plane`, `date_end`, `date_start`, `key`, `menu_hidden`, `gurd_hidden`, `link_pay`, `expire`, `pelan`, `token`, `id_bot`, `created_at`, `updated_at`, `plane_id`) VALUES
(1, 'ساختمان ارایا ', 'yes', '2025-01-31 08:45:56', '2025-01-08 13:46:03', 'eKRiECtZDc4WSxotSHBB', '[3]', 1, 'https://zarinp.al/sina-nbzh', '2025-01-15 06:02:58', 'base', '525946682:m6KyGjmYM2ntgL9hx4gAeKRiECtZDc4WSxotSHBB', '482758404', '2024-11-26 03:49:50', '2025-01-25 10:57:06', 4),
(2, 'ساختمان بهمن ', 'no', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', NULL, 0, 'https://zarinp.al/sina-nbzh', '2024-11-27 06:00:07', 'base', NULL, NULL, '2024-11-26 03:49:50', '2024-11-26 03:49:50', 2),
(3, 'ساختمان کارما ', 'no', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', NULL, 0, 'https://zarinp.al/sina-nbzh', '2024-11-27 15:07:30', 'pro', NULL, NULL, '2024-11-26 03:49:50', '2024-11-26 03:49:50', 3);

-- --------------------------------------------------------

--
-- Table structure for table `world_users`
--

CREATE TABLE `world_users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `zuns`
--

CREATE TABLE `zuns` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#b1d3e7',
  `world_id` bigint UNSIGNED NOT NULL,
  `hidden` enum('true','false') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zuns`
--

INSERT INTO `zuns` (`id`, `title`, `color`, `world_id`, `hidden`, `created_at`, `updated_at`) VALUES
(2, 'احاره نامه های سال', '#e7b1cd', 1, 'true', NULL, NULL),
(4, 'تعمیرات', '#ebffa3', 1, 'true', NULL, '2025-01-08 15:12:56'),
(5, 'زونکن جدید', '#2eb2ff', 1, 'true', '2025-01-07 10:23:11', '2025-01-07 10:23:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tempalte_comments`
--
ALTER TABLE `admin_tempalte_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_tempalte_comments_world_id_foreign` (`world_id`);

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alerts_world_id_foreign` (`world_id`);

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bills_world_id_foreign` (`world_id`),
  ADD KEY `bill_type_id` (`bill_type_id`) USING BTREE;

--
-- Indexes for table `bill_privates`
--
ALTER TABLE `bill_privates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bill_privates_bill_type_id_foreign` (`bill_type_id`),
  ADD KEY `bill_privates_user_id_foreign` (`user_id`);

--
-- Indexes for table `bill_types`
--
ALTER TABLE `bill_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bst_votes`
--
ALTER TABLE `bst_votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bst_votes_world_id_foreign` (`world_id`),
  ADD KEY `bst_votes_user_id_foreign` (`user_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_world_id_foreign` (`world_id`);

--
-- Indexes for table `cleaner_requests`
--
ALTER TABLE `cleaner_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cleaner_requests_world_id_foreign` (`world_id`);

--
-- Indexes for table `cleans`
--
ALTER TABLE `cleans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cleans_world_id_foreign` (`world_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_world_id_foreign` (`world_id`),
  ADD KEY `comments_comment_id_foreign` (`comment_id`);

--
-- Indexes for table `comment_admins`
--
ALTER TABLE `comment_admins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comment_admins_world_id_foreign` (`world_id`);

--
-- Indexes for table `costs`
--
ALTER TABLE `costs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `costs_world_id_foreign` (`world_id`),
  ADD KEY `costs_category_id_foreign` (`category_id`);

--
-- Indexes for table `cost_breacks`
--
ALTER TABLE `cost_breacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cost_breacks_cost_id_foreign` (`cost_id`),
  ADD KEY `cost_breacks_user_id_foreign` (`user_id`);

--
-- Indexes for table `cost_requests`
--
ALTER TABLE `cost_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cost_requests_user_id_foreign` (`user_id`),
  ADD KEY `cost_requests_category_id_foreign` (`category_id`),
  ADD KEY `cost_requests_world_id_foreign` (`world_id`);

--
-- Indexes for table `debts`
--
ALTER TABLE `debts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `debts_user_id_foreign` (`user_id`),
  ADD KEY `debts_world_id_foreign` (`world_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_world_id_foreign` (`world_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guard_cars`
--
ALTER TABLE `guard_cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `guard_cars_world_id_foreign` (`world_id`);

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
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menus_role_id_foreign` (`role_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notes_user_id_foreign` (`user_id`);

--
-- Indexes for table `notives`
--
ALTER TABLE `notives`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notives_world_id_foreign` (`world_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_consts`
--
ALTER TABLE `payment_consts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_consts_user_id_foreign` (`user_id`),
  ADD KEY `payment_consts_world_id_foreign` (`world_id`),
  ADD KEY `payment_consts_cost_breack_id_foreign` (`cost_breack_id`);

--
-- Indexes for table `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_users`
--
ALTER TABLE `role_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_users_user_id_foreign` (`user_id`),
  ADD KEY `role_users_role_id_foreign` (`role_id`);

--
-- Indexes for table `rolues`
--
ALTER TABLE `rolues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rules_world_id_foreign` (`world_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_menus`
--
ALTER TABLE `sub_menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_menus_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `sub_rules`
--
ALTER TABLE `sub_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_rules_rule_id_foreign` (`rule_id`);

--
-- Indexes for table `sub_zuns`
--
ALTER TABLE `sub_zuns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_zuns_zun_id_foreign` (`zun_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_world_id_foreign` (`world_id`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- Indexes for table `user_votes`
--
ALTER TABLE `user_votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_votes_user_id_foreign` (`user_id`),
  ADD KEY `user_votes_bst_vote_id_foreign` (`bst_vote_id`);

--
-- Indexes for table `user_warnings`
--
ALTER TABLE `user_warnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_warnings_user_id_foreign` (`user_id`),
  ADD KEY `user_warnings_warning_id_foreign` (`warning_id`);

--
-- Indexes for table `warnings`
--
ALTER TABLE `warnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `warnings_world_id_foreign` (`world_id`),
  ADD KEY `warnings_user_id_foreign` (`user_id`);

--
-- Indexes for table `worlds`
--
ALTER TABLE `worlds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `world_users`
--
ALTER TABLE `world_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `world_users_world_id_foreign` (`world_id`),
  ADD KEY `world_users_role_id_foreign` (`role_id`);

--
-- Indexes for table `zuns`
--
ALTER TABLE `zuns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zuns_world_id_foreign` (`world_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tempalte_comments`
--
ALTER TABLE `admin_tempalte_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `bill_privates`
--
ALTER TABLE `bill_privates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bill_types`
--
ALTER TABLE `bill_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bst_votes`
--
ALTER TABLE `bst_votes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cleaner_requests`
--
ALTER TABLE `cleaner_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cleans`
--
ALTER TABLE `cleans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `comment_admins`
--
ALTER TABLE `comment_admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `costs`
--
ALTER TABLE `costs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `cost_breacks`
--
ALTER TABLE `cost_breacks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `cost_requests`
--
ALTER TABLE `cost_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `debts`
--
ALTER TABLE `debts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guard_cars`
--
ALTER TABLE `guard_cars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `notives`
--
ALTER TABLE `notives`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;

--
-- AUTO_INCREMENT for table `payment_consts`
--
ALTER TABLE `payment_consts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `planes`
--
ALTER TABLE `planes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `role_users`
--
ALTER TABLE `role_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `rolues`
--
ALTER TABLE `rolues`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rules`
--
ALTER TABLE `rules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sub_menus`
--
ALTER TABLE `sub_menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `sub_rules`
--
ALTER TABLE `sub_rules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sub_zuns`
--
ALTER TABLE `sub_zuns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_votes`
--
ALTER TABLE `user_votes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `user_warnings`
--
ALTER TABLE `user_warnings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `warnings`
--
ALTER TABLE `warnings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `worlds`
--
ALTER TABLE `worlds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `world_users`
--
ALTER TABLE `world_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zuns`
--
ALTER TABLE `zuns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_tempalte_comments`
--
ALTER TABLE `admin_tempalte_comments`
  ADD CONSTRAINT `admin_tempalte_comments_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `bill_privates`
--
ALTER TABLE `bill_privates`
  ADD CONSTRAINT `bill_privates_bill_type_id_foreign` FOREIGN KEY (`bill_type_id`) REFERENCES `bill_types` (`id`),
  ADD CONSTRAINT `bill_privates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `bst_votes`
--
ALTER TABLE `bst_votes`
  ADD CONSTRAINT `bst_votes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bst_votes_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `cleaner_requests`
--
ALTER TABLE `cleaner_requests`
  ADD CONSTRAINT `cleaner_requests_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `cleans`
--
ALTER TABLE `cleans`
  ADD CONSTRAINT `cleans_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id`),
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `comments_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `comment_admins`
--
ALTER TABLE `comment_admins`
  ADD CONSTRAINT `comment_admins_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `costs`
--
ALTER TABLE `costs`
  ADD CONSTRAINT `costs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `costs_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `cost_breacks`
--
ALTER TABLE `cost_breacks`
  ADD CONSTRAINT `cost_breacks_cost_id_foreign` FOREIGN KEY (`cost_id`) REFERENCES `costs` (`id`),
  ADD CONSTRAINT `cost_breacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `cost_requests`
--
ALTER TABLE `cost_requests`
  ADD CONSTRAINT `cost_requests_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `cost_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cost_requests_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `debts`
--
ALTER TABLE `debts`
  ADD CONSTRAINT `debts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `debts_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `guard_cars`
--
ALTER TABLE `guard_cars`
  ADD CONSTRAINT `guard_cars_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notives`
--
ALTER TABLE `notives`
  ADD CONSTRAINT `notives_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `payment_consts`
--
ALTER TABLE `payment_consts`
  ADD CONSTRAINT `payment_consts_cost_breack_id_foreign` FOREIGN KEY (`cost_breack_id`) REFERENCES `cost_breacks` (`id`),
  ADD CONSTRAINT `payment_consts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `payment_consts_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `role_users`
--
ALTER TABLE `role_users`
  ADD CONSTRAINT `role_users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `role_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `rules`
--
ALTER TABLE `rules`
  ADD CONSTRAINT `rules_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `sub_menus`
--
ALTER TABLE `sub_menus`
  ADD CONSTRAINT `sub_menus_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);

--
-- Constraints for table `sub_rules`
--
ALTER TABLE `sub_rules`
  ADD CONSTRAINT `sub_rules_rule_id_foreign` FOREIGN KEY (`rule_id`) REFERENCES `rules` (`id`);

--
-- Constraints for table `sub_zuns`
--
ALTER TABLE `sub_zuns`
  ADD CONSTRAINT `sub_zuns_zun_id_foreign` FOREIGN KEY (`zun_id`) REFERENCES `zuns` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `users_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `user_votes`
--
ALTER TABLE `user_votes`
  ADD CONSTRAINT `user_votes_bst_vote_id_foreign` FOREIGN KEY (`bst_vote_id`) REFERENCES `bst_votes` (`id`),
  ADD CONSTRAINT `user_votes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_warnings`
--
ALTER TABLE `user_warnings`
  ADD CONSTRAINT `user_warnings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_warnings_warning_id_foreign` FOREIGN KEY (`warning_id`) REFERENCES `warnings` (`id`);

--
-- Constraints for table `warnings`
--
ALTER TABLE `warnings`
  ADD CONSTRAINT `warnings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `warnings_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `world_users`
--
ALTER TABLE `world_users`
  ADD CONSTRAINT `world_users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `world_users_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);

--
-- Constraints for table `zuns`
--
ALTER TABLE `zuns`
  ADD CONSTRAINT `zuns_world_id_foreign` FOREIGN KEY (`world_id`) REFERENCES `worlds` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
