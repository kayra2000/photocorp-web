-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 05, 2025 at 05:12 AM
-- Server version: 10.6.22-MariaDB-cll-lve
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `photocorp_demo`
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
-- Table structure for table `company_business_address`
--

CREATE TABLE `company_business_address` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `companyId` varchar(255) DEFAULT NULL,
  `address_title` varchar(20) NOT NULL,
  `business_pincode` varchar(10) DEFAULT NULL,
  `business_state` varchar(200) DEFAULT NULL,
  `business_city` varchar(200) DEFAULT NULL,
  `business_country` varchar(10) DEFAULT NULL,
  `business_address` varchar(200) DEFAULT NULL,
  `gst_no` varchar(50) DEFAULT NULL,
  `bank_name` varchar(50) DEFAULT NULL,
  `account_no` varchar(50) DEFAULT NULL,
  `ifsc_code` varchar(50) DEFAULT NULL,
  `bank_address` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_business_address`
--

INSERT INTO `company_business_address` (`id`, `companyId`, `address_title`, `business_pincode`, `business_state`, `business_city`, `business_country`, `business_address`, `gst_no`, `bank_name`, `account_no`, `ifsc_code`, `bank_address`, `created_at`, `updated_at`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, '1', 'Sector62TI', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector Address 62', 'GST67853DF', 'SBI', '33908738942', 'IFSX2453', 'RTY', '2025-07-09 13:01:48', '2025-07-15 12:13:26', 1, NULL, NULL, NULL, NULL),
(2, '1', 'RPRTITLE', '492001', 'Chattisgarh', 'Raipur', 'India', 'G Block  Address2 UP', 'GST546568734', NULL, NULL, NULL, NULL, '2025-07-10 11:38:01', '2025-07-15 12:13:26', 1, NULL, NULL, NULL, NULL),
(3, '5', 'GBN', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'G block', 'GST678754654', NULL, NULL, NULL, NULL, '2025-07-10 11:43:37', '2025-07-10 11:43:37', 1, NULL, NULL, NULL, NULL),
(4, '5', 'CG', '492001', 'Chattisgarh', 'Raipur', 'India', 'Sector 45', NULL, NULL, NULL, NULL, NULL, '2025-07-10 11:43:37', '2025-07-10 11:43:37', 1, NULL, NULL, NULL, NULL),
(5, '7', 'RPR45', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector54', NULL, NULL, NULL, NULL, NULL, '2025-07-15 05:59:59', '2025-07-15 05:59:59', 1, NULL, NULL, NULL, NULL),
(6, '8', 'RPR34', '492001', 'Chattisgarh', 'Raipur', 'India', 'Sector 71', NULL, NULL, NULL, NULL, NULL, '2025-07-15 06:25:34', '2025-07-15 06:25:34', 1, NULL, NULL, NULL, NULL),
(7, '9', 'Vaishali', '844101', 'Bihar', 'Vaishali', 'India', 'Bazaar samiti, Jadhua Hajipur', '10DWKPR2347E1ZP', 'Union Bank', '312925010000019', 'UBIN0931292', NULL, '2025-07-28 23:09:21', '2025-07-28 23:09:21', 1, NULL, NULL, NULL, NULL),
(8, '10', 'Kalka Ji', '110019', 'Delhi', 'South Delhi', 'India', 'f8 third floor kalkaji new delhi', NULL, NULL, NULL, NULL, NULL, '2025-07-31 00:15:13', '2025-07-31 00:15:13', 1, NULL, NULL, NULL, NULL),
(9, '11', 'HARDEV', '110084', 'Delhi', 'North Delhi', 'India', 'A-48, STREET NO -1, HARDEV NAGAR, BURARAI BYPASS,', NULL, NULL, NULL, NULL, NULL, '2025-08-05 22:30:31', '2025-08-05 22:30:31', 1, NULL, NULL, NULL, NULL),
(10, '12', 'Ghaziabad', '201002', 'Uttar Pradesh', 'Ghaziabad', 'India', 'R-80, Raj Kunj, Raj Nagar Ghaziabad', NULL, NULL, NULL, NULL, NULL, '2025-08-05 22:42:19', '2025-08-05 22:42:19', 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_master`
--

CREATE TABLE `company_master` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) DEFAULT NULL,
  `company_name` varchar(100) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `mobile_no` varchar(11) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `alt_email` varchar(50) DEFAULT NULL,
  `alt_mobile_no` varchar(11) DEFAULT NULL,
  `logo_image` varchar(255) NOT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `state` varchar(200) DEFAULT NULL,
  `city` varchar(200) DEFAULT NULL,
  `country` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website_link` varchar(150) DEFAULT NULL,
  `insta_link` varchar(150) DEFAULT NULL,
  `youtube_link` varchar(150) DEFAULT NULL,
  `facebook_link` varchar(150) DEFAULT NULL,
  `linkedin_link` varchar(150) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `password` varchar(255) NOT NULL,
  `plan_password` varchar(255) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_master`
--

INSERT INTO `company_master` (`id`, `company_id`, `company_name`, `email_id`, `mobile_no`, `contact_person`, `alt_email`, `alt_mobile_no`, `logo_image`, `pincode`, `state`, `city`, `country`, `address`, `website_link`, `insta_link`, `youtube_link`, `facebook_link`, `linkedin_link`, `status`, `password`, `plan_password`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'PHOT1', 'IndiCorp Studio', 'Kamendrasingh@gmail.com', '6754867587', 'Testing', 'kamendrasingh062001@gmail.com', '9793925810', 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$SJ3vpQKqjk0xeKLDquLY9OdvFjXu24CHf8rvvxu3xp06S8ZZxc5OG', 'TWaLU1', NULL, NULL, NULL, NULL, '2025-07-09 13:01:48', '2025-07-18 02:19:07'),
(2, 'PHOT2', 'RS PhotoStudio', 'sonu@gmail.com', '6754965879', 'Sonal', NULL, NULL, 'company_master/PnINPzfX6v7L0wElFKV0DX02898Ky7GfSZZwO9De.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Raipur', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$d1vNm/j1inTMblPshvSQ4uZOiwdSOO8wuXOWSOoK55xHAKeltCqWu', 'uxZgef', NULL, NULL, NULL, NULL, '2025-07-10 11:32:10', '2025-07-10 11:32:10'),
(3, 'PHOT3', 'RS PhotoStudio', 'sonu123@gmail.com', '6754965879', 'Sonal', NULL, NULL, 'company_master/0lp6Cg0a9o1N9AsaKBxejq7NlezuzBZ08sZICPYS.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Raipur', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$aTWX4O3fpZjrf6LHQT1KiejQFZ38UATmeAPYIRQDnnkNwvTTHiNKu', 'ezc8g9', NULL, NULL, NULL, NULL, '2025-07-10 11:32:45', '2025-07-10 11:32:45'),
(4, 'PHOT4', 'RS PhotoStudio', 'sonu43@gmail.com', '6754965879', 'Sonal', NULL, NULL, 'company_master/eWB5IuFqJcIhKbHCpDooIu8o9B4jJiB4XnHpRgoe.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Raipur', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$wJvR1gKqMSGM804GZMRIIuj437eelQUywyEV2w2.xK0Pdg4dUo.66', '90cLZQ', NULL, NULL, NULL, NULL, '2025-07-10 11:38:01', '2025-07-10 11:38:01'),
(5, 'PHOT5', 'RKPhotocorp', 'rsk@gmail.com', '6984768590', 'RS Gupta', NULL, NULL, 'company_master/pZCJl9PZxT5YgSoQDVH7nqRDK2Stmru3sRUWDCot.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'G block', 'https://indicorpit.com/', NULL, NULL, NULL, NULL, 1, '$2y$12$C2J81L8b5Iqo6sKHAlZm3.XDICAOkrQ1vGq/pJwEJv.pwoE25LkBa', 'gcW8sJ', NULL, NULL, NULL, NULL, '2025-07-10 11:43:37', '2025-07-15 06:12:38'),
(6, 'PHOT6', 'IndiCorp Studio', 'studio@gmail.com', '9437694860', 'Studio', NULL, NULL, 'company_master/mjV51MURMsj34aypC06IlcEmPisxOF2f74ydFGeW.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector62', 'https://www.w3schools.com/', 'https://www.instagram.com/indicorpit/', 'https://www.youtube.com/', 'https://www.facebook.com/', 'https://in.linkedin.com/', 1, '$2y$12$16tvI.mAOt5glbEudzhR9uE.TvZG7Rf9C0QFgaI./nFsmVIXf4Vku', 'NdjoJz', NULL, NULL, NULL, NULL, '2025-07-15 05:58:15', '2025-07-15 05:58:15'),
(7, 'PHOT7', 'IndiCorp Studio', 'studio23@gmail.com', '9437694860', 'Studio', NULL, NULL, 'company_master/1KCmyG35nOuDKBfd2kDJvYo6QR9iDYZSFstqT9z4.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector62', 'https://www.wup3schools.com/', 'https://www.inupstagram.com/indicorpit/', 'https://www.yupoutube.com/', 'https://www.fupacebook.com/', 'https://in.lupinkedin.com/', 1, '$2y$12$b6TVlgC0oQ26GXxAPk3WcOlfjcxRVTxR5ZexJfvbkDO90PRq1TRrq', 'NVGmht', NULL, NULL, NULL, NULL, '2025-07-15 05:59:59', '2025-07-16 10:01:45'),
(8, 'PHOT8', 'RS PhotoStudio', 'son35u@gmail.com', '6754965879', 'Sonal', NULL, NULL, 'company_master/qYrL5QbUr5C0KFtqneWxy78ruFJdPOFwWvu6iToj.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Raipur', 'https://indicorpit.com/', NULL, NULL, NULL, NULL, 1, '$2y$12$MkGpa/XeadwbW28NmWxR9eDAVKEgzIygqZ.OBV9Vr1LbksmQDaV/K', 'mAhiNB', NULL, NULL, NULL, NULL, '2025-07-15 06:25:34', '2025-07-15 06:25:34'),
(9, 'PHOT9', 'Sankha Studio', 'sankhastudio@gmail.com', '7004822909', 'Aman', NULL, NULL, 'company_master/3ItQhppABY0f8z7BikeOTmBfrGrYIaMYDofkv8cS.jpg', '844101', 'Bihar', 'Vaishali', 'India', 'Bazaar samiti, Jadhua Hajipur', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$KDcC98FTFL7ZBfrYTFy1DOvg0Wa.bFH/mHw170oczBQzLnO0sQe52', 'yGDAaJ', NULL, NULL, NULL, NULL, '2025-07-28 23:09:21', '2025-07-28 23:10:24'),
(10, 'PHOT10', 'Witty Shadows', 'Info@wittyshadows.com', '9315396662', 'Shubham', NULL, NULL, 'company_master/04pQeXAdxAC3tztihzLtAYf0Qy593vxFQoRRmJkp.jpg', '110019', 'Delhi', 'South Delhi', 'India', 'f8 third floor kalkaji new delhi', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$gOLGOpH6n3kp6BeSZm9pAOAqVGQ3xOXJSsCEH5w3bRiJifkRfPJqO', 'iFPnnh', NULL, NULL, NULL, NULL, '2025-07-31 00:15:13', '2025-07-31 00:15:13'),
(11, 'PHOT11', 'ARK PICTURES', 'arkpicturesindia@gmail.com', '8586903738', 'ARK PICTURES', NULL, NULL, 'company_master/0M1GadvvGRKKK7hzkwU34x1iHK9VjNlAt89Yzq95.png', '110084', 'Delhi', 'North Delhi', 'India', 'A-48, STREET NO -1, HARDEV NAGAR, BURARAI BYPASS,', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$5x3uQaxtGRoETkdtwJI3D.8WIk9T5NtKYA4Z/Ge6fRu3gCdVYqFNG', 'Yf1Hzv', NULL, NULL, NULL, NULL, '2025-08-05 22:30:31', '2025-08-05 22:30:31'),
(12, 'PHOT12', 'Studio Sapna', 'studiosapna14@gmail.com', '9811133676', 'Studio Sapna', NULL, NULL, 'company_master/OgB97YA0lEAs4v6HpNInhm2ve7NfuO12Y5Ux5NUo.png', '201002', 'Uttar Pradesh', 'Ghaziabad', 'India', 'R-80, Raj Kunj, Raj Nagar Ghaziabad', NULL, NULL, NULL, NULL, NULL, 1, '$2y$12$riDkMLhXBOvYsnRYiy.kBuRm2pFNE1Hk9s5.CNw9OnNfdIMHDHuCC', 'aK3Aoi', NULL, NULL, NULL, NULL, '2025-08-05 22:42:19', '2025-08-05 22:42:19');

-- --------------------------------------------------------

--
-- Table structure for table `company_master_logs`
--

CREATE TABLE `company_master_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_companyId` varchar(20) NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `mobile_no` varchar(11) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `alt_email` varchar(50) DEFAULT NULL,
  `alt_mobile_no` varchar(11) DEFAULT NULL,
  `logo_image` varchar(200) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `state` varchar(200) DEFAULT NULL,
  `city` varchar(200) DEFAULT NULL,
  `country` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website_link` varchar(150) DEFAULT NULL,
  `youtube_link` varchar(150) DEFAULT NULL,
  `facebook_link` varchar(150) DEFAULT NULL,
  `insta_link` varchar(150) DEFAULT NULL,
  `linkedin_link` varchar(150) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_master_logs`
--

INSERT INTO `company_master_logs` (`id`, `tbl_companyId`, `company_id`, `company_name`, `email_id`, `mobile_no`, `contact_person`, `alt_email`, `alt_mobile_no`, `logo_image`, `pincode`, `state`, `city`, `country`, `address`, `website_link`, `youtube_link`, `facebook_link`, `insta_link`, `linkedin_link`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '4', 'PHOT4', 'RS PhotoStudio', 'sonu43@gmail.com', '6754965879', 'Sonal', NULL, NULL, 'company_master/eWB5IuFqJcIhKbHCpDooIu8o9B4jJiB4XnHpRgoe.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Raipur', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-10 11:47:24', '2025-07-10 11:47:24'),
(2, '5', 'PHOT5', 'RKPhotocorp', 'rsk@gmail.com', '6984768590', 'RS Gupta', NULL, NULL, 'company_master/pZCJl9PZxT5YgSoQDVH7nqRDK2Stmru3sRUWDCot.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'G block', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-15 06:08:02', '2025-07-15 06:08:02'),
(3, '5', 'PHOT5', 'RKPhotocorp', 'rsk@gmail.com', '6984768590', 'RS Gupta', NULL, NULL, 'company_master/pZCJl9PZxT5YgSoQDVH7nqRDK2Stmru3sRUWDCot.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'G block', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-15 06:12:38', '2025-07-15 06:12:38'),
(4, '1', 'PHOT1', 'RK Studio', 'rk@gmail.com', '6754867587', 'Testing', NULL, NULL, 'company_master/2bVatM4FyRxiKYh8tsxMudRon99xIIK1354HndAH.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-15 12:09:20', '2025-07-15 12:09:20'),
(5, '1', 'PHOT1', 'RK Studio', 'rk@gmail.com', '6754867587', 'Testing', NULL, NULL, 'company_master/2bVatM4FyRxiKYh8tsxMudRon99xIIK1354HndAH.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-15 12:13:26', '2025-07-15 12:13:26'),
(6, '1', 'PHOT1', 'RK Studio', 'rk@gmail.com', '6754867587', 'Testing', NULL, NULL, 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-16 07:53:12', '2025-07-16 07:53:12'),
(7, '7', 'PHOT7', 'IndiCorp Studio', 'studio23@gmail.com', '9437694860', 'Studio', NULL, NULL, 'company_master/1KCmyG35nOuDKBfd2kDJvYo6QR9iDYZSFstqT9z4.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector62', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-16 10:01:45', '2025-07-16 10:01:45'),
(8, '1', 'PHOT1', 'RK Studio', 'rk@gmail.com', '6754867587', 'Testing', NULL, NULL, 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-16 12:52:45', '2025-07-16 12:52:45'),
(9, '1', 'PHOT1', 'IndiCorp Studio', 'Kamendrasingh@gmail.com', '6754867587', 'Testing', NULL, NULL, 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-18 02:18:34', '2025-07-18 02:18:34'),
(10, '1', 'PHOT1', 'IndiCorp Studio', 'Kamendrasingh@gmail.com', '6754867587', 'Testing', NULL, '9793925810', 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-18 02:18:50', '2025-07-18 02:18:50'),
(11, '1', 'PHOT1', 'IndiCorp Studio', 'Kamendrasingh@gmail.com', '6754867587', 'Testing', 'kamendrasingh062001@gmail.com', '9793925810', 'company_master/RatnxKy877UUIqRJTo0HCDXVcqNzAcSGvm69aiRK.jpg', '201301', 'Uttar Pradesh', 'Gautam Buddha Nagar', 'India', 'Sector 63', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-18 02:19:07', '2025-07-18 02:19:07'),
(12, '9', 'PHOT9', 'Sankha Studio', 'sankhastudio@gmail.com', '7004822909', 'Aman', NULL, NULL, 'company_master/3ItQhppABY0f8z7BikeOTmBfrGrYIaMYDofkv8cS.jpg', '844101', 'Bihar', 'Vaishali', 'India', 'Bazaar samiti, Jadhua Hajipur', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-28 23:10:24', '2025-07-28 23:10:24');

-- --------------------------------------------------------

--
-- Table structure for table `crew_accounts`
--

CREATE TABLE `crew_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `crew_id` varchar(20) NOT NULL,
  `crew_type` varchar(255) NOT NULL,
  `charges` decimal(10,2) NOT NULL,
  `advance` decimal(10,2) DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL,
  `event_id` varchar(20) DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `remarks` text DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crew_accounts`
--

INSERT INTO `crew_accounts` (`id`, `crew_id`, `crew_type`, `charges`, `advance`, `balance`, `event_id`, `company_id`, `remarks`, `payment_date`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '', 1200.00, 200.00, 1000.00, '1', 1, 'Add', '2025-07-10', 1, NULL, NULL, NULL, NULL, '2025-07-10 10:43:04', '2025-07-10 10:43:04'),
(2, '1', '', 1200.00, 23.00, 1177.00, '2', 1, 'dftew', '2025-07-12', 1, NULL, NULL, NULL, NULL, '2025-07-12 06:00:40', '2025-07-12 06:00:40'),
(3, '1', 'Crew', 1200.00, 200.00, 1000.00, '1', 1, NULL, '2025-07-16', 1, NULL, NULL, NULL, NULL, '2025-07-16 05:56:59', '2025-07-16 05:56:59'),
(4, '6', 'Crew', 2.00, 34.00, -32.00, '2', 1, NULL, '2025-07-18', 1, NULL, NULL, NULL, NULL, '2025-07-18 23:39:22', '2025-07-18 23:39:22'),
(5, '4', 'Crew', 2222.00, 22.00, 2200.00, NULL, 1, NULL, '2025-07-29', 1, NULL, NULL, NULL, NULL, '2025-07-29 20:06:35', '2025-07-29 20:06:35'),
(6, '2', 'Crew', 5000.00, 1000.00, 4000.00, NULL, 1, NULL, '2025-08-05', 1, NULL, NULL, NULL, NULL, '2025-08-05 18:49:05', '2025-08-05 18:49:05');

-- --------------------------------------------------------

--
-- Table structure for table `crew_logs`
--

CREATE TABLE `crew_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_crewId` varchar(255) NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `crew_id` varchar(255) NOT NULL,
  `crew_name` varchar(255) NOT NULL,
  `crew_phone` varchar(255) NOT NULL,
  `crew_email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(255) NOT NULL,
  `crew_skills` varchar(255) DEFAULT NULL,
  `crew_type` varchar(255) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `crew_password` varchar(255) NOT NULL,
  `emergency_contact_person` varchar(255) DEFAULT NULL,
  `emergency_phone` varchar(255) DEFAULT NULL,
  `aadhar_no` varchar(255) DEFAULT NULL,
  `creweditor_type` varchar(20) NOT NULL,
  `comments` text DEFAULT NULL,
  `crew_image` varchar(255) DEFAULT NULL,
  `crew_doc` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crew_logs`
--

INSERT INTO `crew_logs` (`id`, `tbl_crewId`, `company_id`, `crew_id`, `crew_name`, `crew_phone`, `crew_email`, `address`, `state`, `city`, `pincode`, `dob`, `gender`, `crew_skills`, `crew_type`, `salary`, `crew_password`, `emergency_contact_person`, `emergency_phone`, `aadhar_no`, `creweditor_type`, `comments`, `crew_image`, `crew_doc`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2', '1', 'CREW2', 'Ravi', '9867598654', 'ravi34@gmail.com', 'Sector r62 G block', 'Chattisgarh', 'Raipur', '492001', '2025-06-30', 'Male', '3', 'Freelance', NULL, '$2y$12$Tk2D.hzTFPO1XGRKwonwEeMgvUAF/uHjw1v3I1J.qCAmbRX0mmMu.', NULL, NULL, '674398654396', 'Crew', NULL, 'crew_images/FYfojldlqpkPQbiUO0CF5VHWmIuwwTEZ43AQHpzV.jpg', 'crew_docs/6h8g8TJHZR7eR6McPf8WXgTmI72PyX3uz33lrmJm.pdf', 1, 12, NULL, NULL, NULL, '2025-07-10 06:56:44', '2025-07-10 06:56:44'),
(2, '4', '1', 'CREW4', 'Both', '7658547658', 'both23@gmail.com', 'sector', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, 'Male', '1', 'Freelance', NULL, '$2y$12$jHs0FIBkdAtXGfQRSiCK2esLfOB46e58auxcQl/2aEgFZS3Pt0lm.', NULL, NULL, NULL, 'Both', NULL, 'crew_images/vAAItcMum22vQC8Xkgw7URy60N2xZ8dZNwZWBAzk.jpg', 'crew_docs/RwAs8gmvLwcSsGcfhpSzWqSLKGZCQ1DaYRQsk49G.pdf', 1, 12, NULL, NULL, NULL, '2025-07-14 09:26:21', '2025-07-14 09:26:21'),
(3, '2', '1', 'CREW2', 'Ravi', '9867598654', 'raviup34@gmail.com', 'Sector 62 G block', 'Chattisgarh', 'Raipur', '492001', '2025-06-30', 'Male', '3', 'Freelance', NULL, '$2y$12$M3UT5LBjY1UzPTVyEUHUL.Xh5pGzlNAlwDORoRnBwdDo7w0RKQPuq', NULL, NULL, '674398654396', 'Crew', 'Crew Editor Updated', 'C:\\xampp\\tmp\\php1B00.tmp', 'crew_docs/6h8g8TJHZR7eR6McPf8WXgTmI72PyX3uz33lrmJm.pdf', 1, 12, 12, NULL, NULL, '2025-07-18 02:26:18', '2025-07-18 02:26:18'),
(4, '6', '1', 'CRIND6', 'fsdfd', '7569786590', 'h@gmail.com', 'hjhj', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', '2025-07-19', 'Male', '', 'Freelance', NULL, '$2y$12$RBbUH3/fp3.2954Zcs/eWujtC2DQ.H78gpxpaXXP.tUOY/XCcVQA2', NULL, NULL, NULL, 'Crew', NULL, 'crew_images/QL2xUZM30B5M0xXr8TbN2QbiqqVT69zAtXzWNRz4.jpg', 'crew_docs/QlIhNCrFuaXDqcjkFSfdrpIVSK4pOSwZdEJuTbx9.pdf', 1, 12, NULL, NULL, NULL, '2025-07-19 00:13:50', '2025-07-19 00:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `crew_skill`
--

CREATE TABLE `crew_skill` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `crew_type` varchar(50) NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '0=Inactive, 1=Active, 2=Deleted, 3=All Selected',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crew_skill`
--

INSERT INTO `crew_skill` (`id`, `company_id`, `crew_type`, `skill_name`, `status`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1', 'Crew', 'Photographer', 1, 12, NULL, NULL, '2025-07-09 09:19:40', '2025-07-09 09:19:40', NULL),
(2, '1', 'Editor', 'Candid Photographer', 1, 12, NULL, NULL, '2025-07-09 09:19:51', '2025-07-09 09:19:51', NULL),
(3, '1', 'Crew', 'Drone Pilot', 1, 12, NULL, NULL, '2025-07-09 09:20:00', '2025-07-09 09:20:00', NULL),
(4, '1', 'Editor', 'LED Screen Operator', 1, 12, NULL, NULL, '2025-07-09 09:20:09', '2025-07-09 09:20:09', NULL),
(5, '1', 'Editor', 'PhotoBook Editing', 1, 12, 12, NULL, '2025-07-19 00:18:05', '2025-07-25 19:05:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_accounts`
--

CREATE TABLE `customer_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `customer_id` varchar(20) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `ceremony_name` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) DEFAULT NULL,
  `payment_type` varchar(100) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_accounts`
--

INSERT INTO `customer_accounts` (`id`, `company_id`, `event_id`, `customer_id`, `type`, `ceremony_name`, `amount`, `balance`, `payment_type`, `payment_date`, `remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`) VALUES
(1, '1', '10', '1', 'Event', NULL, 25000.00, 274988.00, 'Cash', '2025-07-10', NULL, 1, 12, NULL, NULL, '2025-07-10 11:05:09', '2025-07-10 11:05:09'),
(2, '1', '10', '1', 'Ceremony', '1', 1200.00, 298788.00, 'online', '2025-07-10', NULL, 1, 12, NULL, NULL, '2025-07-10 11:06:21', '2025-07-10 11:06:21'),
(3, '1', '15', '2', 'Ceremony', '1', 20.00, 19980.00, 'cash', '2025-07-10', NULL, 1, 12, NULL, NULL, '2025-07-10 12:35:39', '2025-07-10 12:35:39'),
(4, '1', '22', '1', 'Event', '', 0.00, 40000.00, '', '2025-07-18', '', 1, 12, NULL, NULL, '2025-07-18 17:26:57', '2025-07-18 17:26:57'),
(5, '1', '23', '2', 'Event', '', 0.00, 2500.00, '', '2025-07-18', '', 1, 12, NULL, NULL, '2025-07-18 23:02:17', '2025-07-18 23:02:17'),
(6, '1', '24', '2', 'Event', '', 0.00, 200000.00, '', '2025-07-18', '', 1, 12, NULL, NULL, '2025-07-18 23:04:05', '2025-07-18 23:04:05'),
(7, '1', '25', '6', 'Event', '', 0.00, 2340.00, '', '2025-07-23', '', 1, 12, NULL, NULL, '2025-07-23 07:27:58', '2025-07-23 07:27:58'),
(8, '1', '26', '1', 'Event', '', 10000.00, 140000.00, '', '2025-07-25', '', 1, 12, NULL, NULL, '2025-07-26 01:44:48', '2025-07-26 01:44:48'),
(9, '1', '27', '6', 'Event', '', 0.00, 4565.00, '', '2025-07-26', '', 1, 12, NULL, NULL, '2025-07-26 20:34:55', '2025-07-26 20:34:55'),
(10, '1', '40', '1', 'Event', '', 0.00, 250000.00, '', '2025-08-04', '', 1, 12, NULL, NULL, '2025-08-04 19:24:29', '2025-08-04 19:24:29'),
(11, '1', '41', '1', 'Event', '', 10000.00, 139000.00, '', '2025-08-04', '', 1, 12, NULL, NULL, '2025-08-04 23:43:43', '2025-08-04 23:43:43'),
(12, '1', '41', '1', 'Ceremony', '4', 10000.00, 129000.00, NULL, '2025-08-04', NULL, 1, 12, NULL, NULL, '2025-08-04 23:51:11', '2025-08-04 23:51:11'),
(13, '1', '42', '1', 'Event', '', 10000.00, 140000.00, '', '2025-08-05', '', 1, 12, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(14, '1', '42', '1', 'Ceremony', '4', 10000.00, 130000.00, NULL, '2025-08-05', NULL, 1, 12, NULL, NULL, '2025-08-05 18:52:26', '2025-08-05 18:52:26');

-- --------------------------------------------------------

--
-- Table structure for table `customer_logs`
--

CREATE TABLE `customer_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_customerId` varchar(255) NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `customer_id` varchar(255) NOT NULL,
  `customer_type` varchar(50) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `mobile_no` varchar(255) DEFAULT NULL,
  `alternate_mobile_no` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `gst_no` varchar(255) DEFAULT NULL,
  `anniversary_date` date DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_logs`
--

INSERT INTO `customer_logs` (`id`, `tbl_customerId`, `company_id`, `customer_id`, `customer_type`, `customer_name`, `customer_email`, `contact_person`, `mobile_no`, `alternate_mobile_no`, `address`, `state`, `city`, `pincode`, `gst_no`, `anniversary_date`, `date_of_birth`, `facebook_id`, `instagram`, `comments`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '1', 'CUST1', 'Individual', 'kb', NULL, NULL, '6894398667', NULL, 'SECTOR 63', 'Chattisgarh', 'Raipur', '492001', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 07:09:24', '2025-07-10 07:09:24'),
(2, '1', '1', 'CUST1', 'Individual', 'Kashish', NULL, 'Neha', '6894398667', NULL, 'SECTOR 63', 'Chattisgarh', 'Raipur', '492001', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-16 11:14:42', '2025-07-16 11:14:42'),
(3, '1', '1', 'CUST1', 'Individual', 'Kashishup', 'kup@gmail.com', 'Neha', '6894398667', NULL, 'SECTOR 63', 'Chattisgarh', 'Raipur', '492001', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 17:48:12', '2025-07-18 17:48:12'),
(4, '6', '1', 'CUST5', 'Individual', 'demo', 'demo@gmail.com', NULL, '6843964575', NULL, 'hello', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-19 00:04:11', '2025-07-19 00:04:11');

-- --------------------------------------------------------

--
-- Table structure for table `editing_package`
--

CREATE TABLE `editing_package` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `grand_total` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `editing_package`
--

INSERT INTO `editing_package` (`id`, `company_id`, `title`, `grand_total`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'twsting', '456.00', 1, 12, NULL, NULL, NULL, '2025-07-21 07:14:34', '2025-07-21 07:14:34'),
(2, 1, 'faerf', '68.00', 1, 12, NULL, NULL, NULL, '2025-07-21 09:55:59', '2025-07-21 09:55:59'),
(3, 1, 'Demo', '14000.00', 1, 12, NULL, NULL, NULL, '2025-08-05 19:30:37', '2025-08-05 19:30:37');

-- --------------------------------------------------------

--
-- Table structure for table `employee_details`
--

CREATE TABLE `employee_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) NOT NULL,
  `employeeId` varchar(255) NOT NULL,
  `emp_name` varchar(255) NOT NULL,
  `mobile_no` varchar(10) NOT NULL,
  `alternate_nu` varchar(255) DEFAULT NULL,
  `companyEmail` varchar(255) DEFAULT NULL,
  `personalEmail` varchar(255) NOT NULL,
  `F_spouse` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `joinDate` date DEFAULT NULL,
  `aadhar` varchar(255) NOT NULL,
  `pan_card` varchar(255) DEFAULT NULL,
  `employee_type` enum('permanent','contractual','intern','freelancer') NOT NULL,
  `work_location` varchar(255) DEFAULT NULL,
  `jobProfile` enum('Managing Director','Director','Sales Manager','Customer Relationship','Sales Executive','HR & Admin','Finance') NOT NULL,
  `attachmentDocument` varchar(255) DEFAULT NULL,
  `uploadPicture` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `statusReason` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `plan_password` varchar(255) NOT NULL,
  `currentAddress` text NOT NULL,
  `permanentAddress` text DEFAULT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `bankAccount` varchar(255) DEFAULT NULL,
  `ifscCode` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_details`
--

INSERT INTO `employee_details` (`id`, `company_id`, `employeeId`, `emp_name`, `mobile_no`, `alternate_nu`, `companyEmail`, `personalEmail`, `F_spouse`, `designation`, `department`, `joinDate`, `aadhar`, `pan_card`, `employee_type`, `work_location`, `jobProfile`, `attachmentDocument`, `uploadPicture`, `status`, `statusReason`, `password`, `plan_password`, `currentAddress`, `permanentAddress`, `remark`, `bank_name`, `branch_name`, `bankAccount`, `ifscCode`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'emp1', 'gudiya', '8376810119', '3465465463', 'sr@gmail.com', 'gudiya@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', 'ksjdhfiuew', '2025-07-25', '8723648732674634', 'dgh44rsddfer', 'permanent', 'nodia', 'Managing Director', 'uploads/documents/BUo9n4aMlzuGYas8gIg024XwRLl5tOA7gvijpvVQ.pdf', 'uploads/pictures/5HYkYjHjOUdEp0FxvQEyZKtILjqGYJR4h1NGcSZQ.jpg', 1, 'hello', '$2y$12$sdEySxPcudpuxoaZdbfPqeMBTce1pUMkfI3hoBCFOExQZEzHbrBPG', '123123', 'noida', 'gkp', 'hiii', 'union', 'noida', '234353423436346', 'union343244', '2025-07-18 09:09:44', '2025-07-18 09:09:44', '2025-07-18 14:39:44'),
(2, 1, 'emp2', 'raniji', '9806785968', '3465465463', 'rahh@gmail.com', 'ranijjj@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', NULL, '2025-07-21', '8723648732674634', 'dgh44rsddfer', 'intern', 'nodia', 'Sales Manager', 'uploads/documents/KfeSmXXLA4drBOxWLNtoK1HoR7heI7NNSJdl4sfx.pdf', 'uploads/pictures/06HZkxbiG504XCj44UXxwM2hkB0pSMxCvh6cg8Zr.jpg', 1, NULL, '$2y$12$9uR/bRXVqfjAuwCEkWeE2u4eMrfZ9b9dG7hI/uVC6uNi95sCQUGGW', '123123', 'noida', 'gkp', 'hoooo', 'union', 'noida', '234353423436346', 'union343244', '2025-07-20 18:56:56', '2025-07-20 18:56:56', '2025-07-21 00:26:56'),
(3, 1, 'emp3', 'rakesh', '7806970596', '3465465463', 'rakesh@gmail.com', 'rakeshji@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', NULL, '2025-07-21', '8723648732674634', 'dgh44rsddfer', 'freelancer', 'nodia', 'Customer Relationship', 'uploads/documents/I0EDEjJLpfEvR9dLIFbf0EXYfSkpggmsLglsrTI7.pdf', 'uploads/pictures/SImhEAHctNdT8sEvwSNuEyyBNwQhPSi5eq5aPX5G.jpg', 1, 'hiii', '$2y$12$0Acj.zLYMJjV3PsjxzIyHO9hS3aBJjv0bJgq.ZdogM2NloCppiMGu', '123123', 'noida', 'Gkp', 'joo', 'union', 'noida', '234353423436346', 'sfew32432', '2025-07-20 18:59:45', '2025-07-20 18:59:45', '2025-07-21 00:29:45'),
(4, 1, 'EMP01', 'kamlesh', '6896904859', '8445468597', NULL, 'co@gmail.com', 'FatherName', 'IT', NULL, '2025-07-22', '696589664364968957', '456y7gdftgr', 'permanent', 'Indore', 'Managing Director', NULL, NULL, 1, NULL, '$2y$12$/FqxEcBCP/ApctUMpClQPuNp5L3oR.NX18i8dVLWkUueGqSZX34uW', 'wpuNTT', 'sadsad', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 11:39:21', '2025-07-21 11:39:21', '2025-07-21 17:09:21'),
(5, 1, 'EMP01', 'Kamlesh', '7895879000', '8695879000', 'comp@gmail.com', 'kbup@gmail.com', 'fatherName', 'designation', 'CSDEP', '2025-07-24', '86958694877887', 'PAJH7688', 'contractual', 'Work Location', 'Director', 'uploads/documents/03hQUg4eVkEWsiLXpWsoLqD6jPlE3e2rU9j46gP8.pdf', 'uploads/pictures/wzYMTEGA0Kr0C1RFRyN6tIjRGcMjJmIuDXWGnZ27.jpg', 1, 'reason', '$2y$12$r5uG1H6bffJUKhajNmBtDO2HaEtucdN4HtJz5sklbBjmjvv0BTBue', 'kn#$Htrdgt', 'kjdhsaudUP', 'rfewrhheiwrrUP', 'ewretUO', 'fserewUP', 'tertee4wUp', '565478957658758658568', 'grey5675676585Up', '2025-07-21 12:08:07', '2025-07-21 12:08:07', '2025-07-21 17:38:07');

-- --------------------------------------------------------

--
-- Table structure for table `employee_details_logs`
--

CREATE TABLE `employee_details_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_empId` varchar(255) NOT NULL,
  `company_id` bigint(20) NOT NULL,
  `employeeId` varchar(255) NOT NULL,
  `emp_name` varchar(255) NOT NULL,
  `mobile_no` varchar(10) NOT NULL,
  `alternate_nu` varchar(255) DEFAULT NULL,
  `companyEmail` varchar(255) DEFAULT NULL,
  `personalEmail` varchar(255) NOT NULL,
  `F_spouse` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `joinDate` date DEFAULT NULL,
  `aadhar` varchar(255) NOT NULL,
  `pan_card` varchar(255) DEFAULT NULL,
  `employee_type` enum('permanent','contractual','intern','freelancer') NOT NULL,
  `work_location` varchar(255) DEFAULT NULL,
  `jobProfile` varchar(255) DEFAULT NULL,
  `attachmentDocument` varchar(255) DEFAULT NULL,
  `uploadPicture` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `statusReason` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `plan_password` varchar(255) NOT NULL,
  `currentAddress` text NOT NULL,
  `permanentAddress` text DEFAULT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `bankAccount` varchar(255) DEFAULT NULL,
  `ifscCode` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_details_logs`
--

INSERT INTO `employee_details_logs` (`id`, `tbl_empId`, `company_id`, `employeeId`, `emp_name`, `mobile_no`, `alternate_nu`, `companyEmail`, `personalEmail`, `F_spouse`, `designation`, `department`, `joinDate`, `aadhar`, `pan_card`, `employee_type`, `work_location`, `jobProfile`, `attachmentDocument`, `uploadPicture`, `status`, `statusReason`, `password`, `plan_password`, `currentAddress`, `permanentAddress`, `remark`, `bank_name`, `branch_name`, `bankAccount`, `ifscCode`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1', 1, 'emp1', 'gudiya', '8376810119', '3465465463', 'sr@gmail.com', 'gudiya@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', 'ksjdhfiuew', '2025-07-25', '8723648732674634', 'dgh44rsddfer', 'permanent', 'nodia', 'Managing Director', 'uploads/documents/BUo9n4aMlzuGYas8gIg024XwRLl5tOA7gvijpvVQ.pdf', 'uploads/pictures/5HYkYjHjOUdEp0FxvQEyZKtILjqGYJR4h1NGcSZQ.jpg', 1, 'hello', '$2y$12$sdEySxPcudpuxoaZdbfPqeMBTce1pUMkfI3hoBCFOExQZEzHbrBPG', '123123', 'noida', 'gkp', 'hiii', 'union', 'noida', '234353423436346', 'union343244', '2025-07-20 19:20:36', '2025-07-20 19:20:36', '2025-07-21 00:50:36'),
(2, '1', 1, 'emp1', 'gudiya', '8376810119', '3465465463', 'sr@gmail.com', 'gudiya@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', 'ksjdhfiuew', '2025-07-25', '8723648732674634', 'dgh44rsddfer', 'permanent', 'nodia', 'Managing Director', 'uploads/documents/BUo9n4aMlzuGYas8gIg024XwRLl5tOA7gvijpvVQ.pdf', 'uploads/pictures/5HYkYjHjOUdEp0FxvQEyZKtILjqGYJR4h1NGcSZQ.jpg', 1, 'hello', '$2y$12$sdEySxPcudpuxoaZdbfPqeMBTce1pUMkfI3hoBCFOExQZEzHbrBPG', '123123', 'noida', 'gkp', 'hiii', 'union', 'noida', '234353423436346', 'union343244', '2025-07-20 19:22:27', '2025-07-20 19:22:27', '2025-07-21 00:52:27'),
(3, '2', 1, 'emp2', 'rani', '9806785968', '3465465463', 'ra@gmail.com', 'rani@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', NULL, '2025-07-21', '8723648732674634', 'dgh44rsddfer', 'intern', 'nodia', 'Sales Manager', 'uploads/documents/KfeSmXXLA4drBOxWLNtoK1HoR7heI7NNSJdl4sfx.pdf', 'uploads/pictures/06HZkxbiG504XCj44UXxwM2hkB0pSMxCvh6cg8Zr.jpg', 1, 'intern', '$2y$12$9uR/bRXVqfjAuwCEkWeE2u4eMrfZ9b9dG7hI/uVC6uNi95sCQUGGW', '123123', 'noida', 'gkp', 'hoooo', 'union', 'noida', '234353423436346', 'union343244', '2025-07-20 19:33:00', '2025-07-20 19:33:00', '2025-07-21 00:26:56'),
(4, '2', 1, 'emp2', 'rani', '9806785968', '3465465463', 'ra@gmail.com', 'rani@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', NULL, '2025-07-21', '8723648732674634', 'dgh44rsddfer', 'intern', 'nodia', 'Sales Manager', 'uploads/documents/KfeSmXXLA4drBOxWLNtoK1HoR7heI7NNSJdl4sfx.pdf', 'uploads/pictures/06HZkxbiG504XCj44UXxwM2hkB0pSMxCvh6cg8Zr.jpg', 1, NULL, '$2y$12$9uR/bRXVqfjAuwCEkWeE2u4eMrfZ9b9dG7hI/uVC6uNi95sCQUGGW', '123123', 'noida', 'gkp', 'hoooo', 'union', 'noida', '234353423436346', 'union343244', '2025-07-20 19:37:33', '2025-07-20 19:37:33', '2025-07-21 00:26:56'),
(5, '2', 1, 'emp2', 'raniji', '9806785968', '3465465463', 'rahh@gmail.com', 'ranijjj@gmail.com', 'Mr. Lalbahadur', 'ksjdheiy', NULL, '2025-07-21', '8723648732674634', 'dgh44rsddfer', 'intern', 'nodia', 'Sales Manager', 'uploads/documents/KfeSmXXLA4drBOxWLNtoK1HoR7heI7NNSJdl4sfx.pdf', 'uploads/pictures/06HZkxbiG504XCj44UXxwM2hkB0pSMxCvh6cg8Zr.jpg', 1, NULL, '$2y$12$9uR/bRXVqfjAuwCEkWeE2u4eMrfZ9b9dG7hI/uVC6uNi95sCQUGGW', '123123', 'noida', 'gkp', 'hoooo', 'union', 'noida', '234353423436346', 'union343244', '2025-07-21 08:14:48', '2025-07-21 08:14:48', '2025-07-21 00:26:56'),
(6, '5', 1, 'EMP01', 'Kamlesh', '7895879650', '8695879065', 'comp@gmail.com', 'kb@gmail.com', 'fatherName', 'department', 'CS', '2025-07-24', '86958694877887', 'PAJH7688', 'contractual', 'Work Location', 'Director', 'uploads/documents/03hQUg4eVkEWsiLXpWsoLqD6jPlE3e2rU9j46gP8.pdf', 'uploads/pictures/wzYMTEGA0Kr0C1RFRyN6tIjRGcMjJmIuDXWGnZ27.jpg', 1, 'reason', '$2y$12$r5uG1H6bffJUKhajNmBtDO2HaEtucdN4HtJz5sklbBjmjvv0BTBue', 'kn#$Htrdgt', 'kjdhsaud', 'rfewrhheiwrr', 'ewret', 'fserew', 'tertee4w', '565478957658758658568', 'grey5675676585', '2025-07-21 12:19:37', '2025-07-21 12:19:37', '2025-07-21 17:38:07'),
(7, '5', 1, 'EMP01', 'Kamlesh', '7895879000', '8695879000', 'comp@gmail.com', 'kb@gmail.com', 'fatherName', 'designation', 'CSDEP', '2025-07-24', '86958694877887', 'PAJH7688', 'contractual', 'Work Location', 'Director', 'uploads/documents/03hQUg4eVkEWsiLXpWsoLqD6jPlE3e2rU9j46gP8.pdf', 'uploads/pictures/wzYMTEGA0Kr0C1RFRyN6tIjRGcMjJmIuDXWGnZ27.jpg', 1, 'reason', '$2y$12$r5uG1H6bffJUKhajNmBtDO2HaEtucdN4HtJz5sklbBjmjvv0BTBue', 'kn#$Htrdgt', 'kjdhsaudUP', 'rfewrhheiwrrUP', 'ewretUO', 'fserewUP', 'tertee4wUp', '565478957658758658568', 'grey5675676585Up', '2025-07-21 12:21:35', '2025-07-21 12:21:35', '2025-07-21 17:38:07'),
(8, '5', 1, 'EMP01', 'Kamlesh', '7895879000', '8695879000', 'comp@gmail.com', 'kbup@gmail.com', 'fatherName', 'designation', 'CSDEP', '2025-07-24', '86958694877887', 'PAJH7688', 'contractual', 'Work Location', 'Director', 'uploads/documents/03hQUg4eVkEWsiLXpWsoLqD6jPlE3e2rU9j46gP8.pdf', 'uploads/pictures/wzYMTEGA0Kr0C1RFRyN6tIjRGcMjJmIuDXWGnZ27.jpg', 1, 'reason', '$2y$12$r5uG1H6bffJUKhajNmBtDO2HaEtucdN4HtJz5sklbBjmjvv0BTBue', 'kn#$Htrdgt', 'kjdhsaudUP', 'rfewrhheiwrrUP', 'ewretUO', 'fserewUP', 'tertee4wUp', '565478957658758658568', 'grey5675676585Up', '2025-07-21 12:22:07', '2025-07-21 12:22:07', '2025-07-21 17:38:07');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry_ceremonies`
--

CREATE TABLE `enquiry_ceremonies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ceremony_id` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `enquiry_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enquiry_ceremonies`
--

INSERT INTO `enquiry_ceremonies` (`id`, `company_id`, `event_id`, `ceremony_id`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `enquiry_id`) VALUES
(1, '1', 1, '1', 1, 12, NULL, NULL, NULL, '2025-07-09 10:23:43', '2025-07-09 10:23:43', 6),
(2, '1', 2, '3', 1, 12, NULL, NULL, NULL, '2025-07-09 10:27:08', '2025-07-09 10:27:08', 7),
(3, '1', 1, '1', 1, NULL, 12, NULL, '2025-07-10 07:14:35', '2025-07-10 07:12:22', '2025-07-10 07:14:35', 2),
(4, '1', 1, '1', 1, NULL, 12, NULL, NULL, '2025-07-10 07:14:35', '2025-07-10 07:14:35', 2),
(5, '1', 1, '2', 1, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:53:10', '2025-07-10 12:54:38', 8),
(6, '1', 1, '6', 1, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:53:10', '2025-07-10 12:54:38', 8),
(7, '1', 1, '7', 1, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:53:10', '2025-07-10 12:54:38', 8),
(8, '1', 1, '9', 1, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:53:10', '2025-07-10 12:54:38', 8),
(9, '1', 1, '2', 1, NULL, 12, NULL, '2025-07-10 12:57:34', '2025-07-10 12:54:38', '2025-07-10 12:57:34', 8),
(10, '1', 1, '6', 1, NULL, 12, NULL, '2025-07-10 12:57:34', '2025-07-10 12:54:38', '2025-07-10 12:57:34', 8),
(11, '1', 1, '7', 1, NULL, 12, NULL, '2025-07-10 12:57:34', '2025-07-10 12:54:38', '2025-07-10 12:57:34', 8),
(12, '1', 1, '9', 1, NULL, 12, NULL, '2025-07-10 12:57:34', '2025-07-10 12:54:38', '2025-07-10 12:57:34', 8),
(13, '1', 1, '2', 1, NULL, 12, NULL, '2025-07-11 07:04:03', '2025-07-10 12:57:34', '2025-07-11 07:04:03', 8),
(14, '1', 1, '6', 1, NULL, 12, NULL, '2025-07-11 07:04:03', '2025-07-10 12:57:34', '2025-07-11 07:04:03', 8),
(15, '1', 1, '7', 1, NULL, 12, NULL, '2025-07-11 07:04:03', '2025-07-10 12:57:34', '2025-07-11 07:04:03', 8),
(16, '1', 1, '9', 1, NULL, 12, NULL, '2025-07-11 07:04:03', '2025-07-10 12:57:34', '2025-07-11 07:04:03', 8),
(17, '1', 1, '2', 1, NULL, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03', 8),
(18, '1', 1, '6', 1, NULL, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03', 8),
(19, '1', 1, '7', 1, NULL, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03', 8),
(20, '1', 1, '9', 1, NULL, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03', 8),
(21, '1', 2, '3', 1, 12, NULL, NULL, NULL, '2025-07-11 07:15:35', '2025-07-11 07:15:35', 9),
(22, '1', 2, '3', 1, 12, NULL, NULL, NULL, '2025-07-11 07:26:40', '2025-07-11 07:26:40', 10),
(23, '1', 2, '3', 1, 12, NULL, NULL, NULL, '2025-07-11 07:33:50', '2025-07-11 07:33:50', 11),
(24, '1', 2, '3', 1, 12, NULL, NULL, NULL, '2025-07-11 07:37:53', '2025-07-11 07:37:53', 12),
(25, '1', 2, '3', 1, 12, NULL, NULL, '2025-07-11 07:54:43', '2025-07-11 07:47:56', '2025-07-11 07:54:43', 13),
(26, '1', 2, '3', 1, NULL, 12, NULL, '2025-07-11 07:55:24', '2025-07-11 07:54:43', '2025-07-11 07:55:24', 13),
(27, '1', 2, '3', 1, NULL, 12, NULL, NULL, '2025-07-11 07:55:24', '2025-07-11 07:55:24', 13),
(28, '1', 1, '1', 1, 12, NULL, NULL, NULL, '2025-07-12 05:40:10', '2025-07-12 05:40:10', 14),
(29, '1', 3, '4', 1, 12, NULL, NULL, '2025-07-18 22:53:03', '2025-07-18 22:50:51', '2025-07-18 22:53:03', 15),
(30, '1', 3, '4', 1, NULL, 12, NULL, NULL, '2025-07-18 22:53:03', '2025-07-18 22:53:03', 15),
(31, '1', 3, '4', 1, 12, NULL, NULL, NULL, '2025-07-25 19:26:30', '2025-07-25 19:26:30', 17),
(32, '1', 3, '5', 1, 12, NULL, NULL, NULL, '2025-07-25 19:26:30', '2025-07-25 19:26:30', 17),
(33, '1', 3, '4', 1, 12, NULL, NULL, NULL, '2025-07-28 18:50:05', '2025-07-28 18:50:05', 18),
(34, '1', 3, '4', 1, 12, NULL, NULL, NULL, '2025-08-04 23:33:26', '2025-08-04 23:33:26', 19),
(35, '1', 3, '5', 1, 12, NULL, NULL, NULL, '2025-08-04 23:33:26', '2025-08-04 23:33:26', 19),
(36, '1', 3, '4', 1, 12, NULL, NULL, NULL, '2025-08-05 18:30:28', '2025-08-05 18:30:28', 20),
(37, '1', 3, '5', 1, 12, NULL, NULL, NULL, '2025-08-05 18:30:28', '2025-08-05 18:30:28', 20);

-- --------------------------------------------------------

--
-- Table structure for table `enquiry_logs`
--

CREATE TABLE `enquiry_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enqId` varchar(255) NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `enquiry_id` varchar(255) NOT NULL,
  `enquiry_type` varchar(50) DEFAULT NULL,
  `event_id` varchar(150) DEFAULT NULL,
  `ceremony_ids` varchar(255) DEFAULT NULL,
  `event_tentative_date` date DEFAULT NULL,
  `function_end_date` date DEFAULT NULL,
  `lead_for` varchar(150) DEFAULT NULL,
  `enquiry_date` date NOT NULL,
  `lead_type` enum('newCustomer','existingCustomer') NOT NULL,
  `lead_id` varchar(255) DEFAULT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `source_of_enquiry` enum('Facebook','Instagram','Linkedin','Website') DEFAULT NULL,
  `remark_of_source` varchar(255) DEFAULT NULL,
  `is_lead_interested` enum('Yes','No','Call Again') DEFAULT NULL,
  `followup_date` date DEFAULT NULL,
  `ivr_no` varchar(255) DEFAULT NULL,
  `move_to_opportunity` enum('Yes','No') DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enquiry_logs`
--

INSERT INTO `enquiry_logs` (`id`, `enqId`, `company_id`, `enquiry_id`, `enquiry_type`, `event_id`, `ceremony_ids`, `event_tentative_date`, `function_end_date`, `lead_for`, `enquiry_date`, `lead_type`, `lead_id`, `customer_id`, `source_of_enquiry`, `remark_of_source`, `is_lead_interested`, `followup_date`, `ivr_no`, `move_to_opportunity`, `remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2', '1', '2', 'Individual', '1', '1', NULL, NULL, NULL, '2025-07-09', 'existingCustomer', NULL, '1', 'Facebook', NULL, NULL, '2025-07-10', NULL, NULL, 'Enquiry Updated', 1, 12, 12, NULL, NULL, '2025-07-10 07:12:22', '2025-07-10 07:12:22'),
(2, '2', '1', '2', 'Individual', '1', '1', NULL, NULL, NULL, '2025-07-09', 'existingCustomer', NULL, '1', 'Facebook', NULL, NULL, '2025-07-10', NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-10 07:14:35', '2025-07-10 07:14:35'),
(3, '8', '1', '8', 'Individual', '1', '2,6,7,9', '2025-09-25', NULL, NULL, '2025-07-10', 'newCustomer', '5', NULL, 'Instagram', 'Studio Insta', 'Call Again', '2025-07-25', '1234', NULL, 'Need More Followup', 1, 12, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:54:38'),
(4, '8', '1', '8', 'Individual', '1', '2,6,7,9', '2025-09-25', NULL, NULL, '2025-07-10', 'newCustomer', '5', NULL, 'Instagram', 'Studio Insta', 'Call Again', '2025-07-25', '1234', 'Yes', NULL, 1, 12, 12, NULL, NULL, '2025-07-10 12:57:34', '2025-07-10 12:57:34'),
(5, '8', '1', '8', 'Individual', '1', '2,6,7,9', '2025-09-25', NULL, NULL, '2025-07-10', 'newCustomer', '5', NULL, 'Instagram', 'Studio Insta', 'Call Again', '2025-07-25', '1234', 'Yes', 'Need More Information', 1, 12, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03'),
(6, '13', '1', '13', 'Individual', '2', '3', '2025-07-11', NULL, NULL, '2025-07-11', 'newCustomer', '10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-11 07:55:24', '2025-07-11 07:55:24'),
(7, '15', '1', '15', 'Corporate', '3', '4', '2025-07-19', NULL, NULL, '2025-07-18', 'newCustomer', '14', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 22:53:03', '2025-07-18 22:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `event_image_details`
--

CREATE TABLE `event_image_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_upload_img_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `customer_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_image_details`
--

INSERT INTO `event_image_details` (`id`, `event_upload_img_id`, `company_id`, `image`, `customer_approved`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'event_multiple_images/1752821030_20250701_234503.jpg', 1, 12, NULL, NULL, NULL, '2025-07-18 19:13:50', '2025-08-05 18:55:20'),
(2, 1, 1, 'event_multiple_images/1752821030_20250701_234552.jpg', 1, 12, NULL, NULL, NULL, '2025-07-18 19:13:50', '2025-08-05 18:55:20'),
(3, 2, 1, 'event_multiple_images/1752837509_download.png', 0, 12, NULL, NULL, NULL, '2025-07-18 23:48:29', '2025-07-18 23:48:29'),
(4, 3, 1, 'event_multiple_images/1752840547_20250701_234615.jpg', 0, 12, NULL, NULL, NULL, '2025-07-19 00:39:07', '2025-07-19 00:39:32'),
(5, 3, 1, 'event_multiple_images/1752840548_20250701_234610.jpg', 1, 12, NULL, NULL, NULL, '2025-07-19 00:39:08', '2025-07-19 00:39:32');

-- --------------------------------------------------------

--
-- Table structure for table `event_service_qties`
--

CREATE TABLE `event_service_qties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `tblevent_id` varchar(100) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ceremony_id` varchar(100) NOT NULL,
  `service_id` varchar(100) NOT NULL,
  `qty` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_service_qties`
--

INSERT INTO `event_service_qties` (`id`, `company_id`, `tblevent_id`, `customer_id`, `event_id`, `ceremony_id`, `service_id`, `qty`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '33', 6, 3, '4', '2', '1', 1, 12, 12, NULL, NULL, '2025-07-31 09:44:43', '2025-07-31 18:29:40'),
(2, '1', '34', 4, 3, '4', '3', '2', 1, 12, NULL, NULL, NULL, '2025-07-31 09:47:29', '2025-07-31 09:47:29'),
(3, '1', '35', 2, 1, '1', '2', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35'),
(4, '1', '35', 2, 1, '1', '3', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35'),
(5, '1', '36', 6, 2, '3', '3', '2', 1, 12, NULL, NULL, NULL, '2025-07-31 10:54:09', '2025-07-31 10:54:09'),
(6, '1', '36', 6, 2, '3', '1', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 10:54:09', '2025-07-31 10:54:09'),
(7, '1', '34', 4, 3, '4', '2', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 11:13:09', '2025-07-31 11:13:09'),
(8, '1', '34', 4, 3, '4', '1', '1', 1, 12, 12, NULL, NULL, '2025-07-31 11:13:09', '2025-07-31 18:35:39'),
(9, '1', '33', 6, 3, '4', '3', '2', 1, 12, 12, NULL, NULL, '2025-07-31 17:00:49', '2025-07-31 18:29:40'),
(10, '1', '33', 6, 3, '4', '4', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 18:35:25', '2025-07-31 18:35:25'),
(11, '1', '34', 4, 3, '4', 'Drone', '2', 1, 12, NULL, NULL, NULL, '2025-07-31 18:35:39', '2025-07-31 18:35:39'),
(12, '1', '37', 7, 2, '3', '3', '1', 1, 12, NULL, NULL, NULL, '2025-07-31 18:55:56', '2025-07-31 18:55:56'),
(13, '1', '37', 7, 2, '3', '2', '2', 1, 12, NULL, NULL, NULL, '2025-07-31 18:55:56', '2025-07-31 18:55:56'),
(14, '1', '38', 6, 3, '4', '2', '2', 1, 12, 12, NULL, NULL, '2025-08-01 05:49:02', '2025-08-01 06:13:09'),
(15, '1', '38', 6, 3, '4', '1', '1', 1, 12, 12, NULL, NULL, '2025-08-01 05:49:02', '2025-08-01 06:13:09'),
(16, '1', '39', 1, 3, '4', '3', '1', 1, 12, 12, NULL, NULL, '2025-08-01 07:02:44', '2025-08-01 07:03:57'),
(17, '1', '39', 1, 3, '4', '2', '1', 1, 12, 12, NULL, NULL, '2025-08-01 07:02:44', '2025-08-01 07:03:57'),
(18, '1', '39', 1, 3, '5', '1', '2', 1, 12, NULL, NULL, NULL, '2025-08-01 07:03:18', '2025-08-01 07:03:18'),
(21, '1', '41', 1, 3, '4', '4', '1', 1, 12, NULL, NULL, NULL, '2025-08-04 23:43:43', '2025-08-04 23:43:43'),
(22, '1', '41', 1, 3, '10', '2', '2', 1, 12, NULL, NULL, NULL, '2025-08-04 23:44:48', '2025-08-04 23:44:48'),
(23, '1', '41', 1, 3, '10', '1', '2', 1, 12, NULL, NULL, NULL, '2025-08-04 23:44:48', '2025-08-04 23:44:48'),
(24, '1', '42', 1, 3, '4', '2', '2', 1, 12, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(25, '1', '42', 1, 3, '4', '1', '1', 1, 12, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(26, '1', '42', 1, 3, '10', '4', '1', 1, 12, NULL, NULL, NULL, '2025-08-05 18:41:20', '2025-08-05 18:41:20'),
(27, '1', '42', 1, 3, '10', '2', '1', 1, 12, NULL, NULL, NULL, '2025-08-05 18:41:20', '2025-08-05 18:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `event_uploaded_images`
--

CREATE TABLE `event_uploaded_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ceremony_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` varchar(255) DEFAULT NULL,
  `crew_id` int(11) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_uploaded_images`
--

INSERT INTO `event_uploaded_images` (`id`, `company_id`, `customer_id`, `event_id`, `ceremony_id`, `service_id`, `crew_id`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 3, 'Photography', 1, 12, 12, NULL, NULL, '2025-07-18 19:13:49', '2025-07-18 23:51:42'),
(2, 1, 1, 2, 3, 'Photography', 6, 12, NULL, NULL, NULL, '2025-07-18 23:48:29', '2025-07-18 23:48:29'),
(3, 1, 2, 1, 1, 'Videography', 2, 12, 12, NULL, NULL, '2025-07-19 00:39:07', '2025-07-19 00:39:32');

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
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `customer_billing_address_id` int(11) DEFAULT NULL,
  `invoice_type` enum('With GST','Without GST') NOT NULL DEFAULT 'With GST',
  `invoice_no` varchar(255) NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `sgst` decimal(10,2) DEFAULT 0.00,
  `cgst` decimal(10,2) DEFAULT 0.00,
  `igst` decimal(10,2) DEFAULT 0.00,
  `total_tax` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `date` datetime DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `company_id`, `customer_billing_address_id`, `invoice_type`, `invoice_no`, `event_id`, `customer_id`, `amount`, `remarks`, `sgst`, `cgst`, `igst`, `total_tax`, `total_amount`, `discount`, `date`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 1, 'With GST', '1-WithGST-1', 2, 1, 1200.00, 'Remark', 108.00, 108.00, 0.00, 216.00, 1416.00, 0.00, '2025-07-09 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-09 13:03:08', '2025-07-09 13:03:08'),
(2, '1', 1, 'With GST', '1-WithGST-2', 2, 1, 2000.00, 'hello', 180.00, 180.00, 0.00, 360.00, 2360.00, 0.00, '2025-07-10 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-09 13:03:42', '2025-07-09 13:03:42'),
(3, '1', 1, 'With GST', '1-WithGST-3', 2, 1, 2500.00, 'Invoice1', 225.00, 225.00, 0.00, 450.00, 2950.00, 0.00, '2025-07-10 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-10 09:18:29', '2025-07-10 09:18:29'),
(4, '1', 1, 'With GST', '1-WithGST-4', 2, 1, 25000.00, 'hello', 2250.00, 2250.00, 0.00, 4500.00, 29500.00, 0.00, '2025-07-10 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-10 09:52:10', '2025-07-10 09:52:10'),
(5, '1', 1, 'With GST', '1-WithGST-1', 1, 1, 10000.00, 'Test', 900.00, 900.00, 0.00, 1800.00, 11800.00, 0.00, '2025-07-14 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-14 08:38:31', '2025-07-14 08:38:31'),
(6, '1', 1, 'With GST', '1-WithGST-5', 1, 1, 23.00, 'dwas', 2.07, 2.07, 0.00, 4.14, 27.14, 0.00, '2025-07-16 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-16 13:02:32', '2025-07-16 13:02:32'),
(7, '1', 1, 'With GST', 'INVIND-1001', 2, 2, 12.00, NULL, 1.08, 1.08, 0.00, 2.16, 14.16, 0.00, '2025-07-18 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-18 23:12:06', '2025-07-18 23:12:06'),
(8, '1', 2, 'With GST', 'INVIND-1002', 2, 2, 25.00, 'remarks', 2.25, 2.25, 0.00, 4.50, 29.50, 0.00, '2025-07-19 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-18 23:12:34', '2025-07-18 23:12:34'),
(9, '1', 1, 'With GST', 'INVIND-1003', 25, 6, 1000.00, NULL, 90.00, 90.00, 0.00, 180.00, 1180.00, 0.00, '2025-07-25 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-25 22:42:56', '2025-07-25 22:42:56'),
(10, '1', 1, 'With GST', 'INVIND-1004', 27, 6, 1000.00, NULL, 90.00, 90.00, 0.00, 180.00, 1180.00, 0.00, '2025-07-28 00:00:00', 1, 12, NULL, NULL, NULL, '2025-07-28 19:12:31', '2025-07-28 19:12:31'),
(11, '1', 1, 'With GST', 'INVIND-1005', 41, 1, 50000.00, NULL, 4500.00, 4500.00, 0.00, 9000.00, 59000.00, 0.00, '2025-08-04 00:00:00', 1, 12, NULL, NULL, NULL, '2025-08-04 23:53:24', '2025-08-04 23:53:24'),
(12, '1', 1, 'With GST', 'INVIND-1006', 42, 1, 10000.00, NULL, 900.00, 900.00, 0.00, 1800.00, 11800.00, 0.00, '2025-08-05 00:00:00', 1, 12, NULL, NULL, NULL, '2025-08-05 18:45:41', '2025-08-05 18:45:41');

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
-- Table structure for table `jwt_tokens`
--

CREATE TABLE `jwt_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_role` varchar(50) NOT NULL,
  `token` longtext NOT NULL,
  `is_valid` tinyint(1) NOT NULL DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jwt_tokens`
--

INSERT INTO `jwt_tokens` (`id`, `user_id`, `user_role`, `token`, `is_valid`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDYwNjkzLCJleHAiOjE3NTAwNjA3NTMsIm5iZiI6MTc1MDA2MDY5MywianRpIjoiU0pVdHMwSkt6T2JnOU1udyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.t6kgl3gVM1ETUy8cEzQbY_G4PTvUZMQLbTPl1Dn3dX0', 0, '2025-06-19 19:18:13', '2025-06-16 07:58:13', '2025-06-16 07:58:30'),
(2, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDYwNzE0LCJleHAiOjE3NTAwNjA3NzQsIm5iZiI6MTc1MDA2MDcxNCwianRpIjoid3c0WGRkT2ZrRkk0bTBrSCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.XT1OdfO4jCxlTCWg4JHptIqHINkWRcIsEPr37VUqXwQ', 1, '2025-06-19 19:18:34', '2025-06-16 07:58:34', '2025-06-16 07:58:34'),
(3, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDYxODE3LCJleHAiOjE3NTAwNjE4NzcsIm5iZiI6MTc1MDA2MTgxNywianRpIjoibnFCQXdrU2Y2ZFNqTko1dyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.MyTQtJ2WmdU7CQe9xcn2BszHKoW-9bjbJxjQ3NMgrPc', 1, '2025-06-16 08:17:57', '2025-06-16 08:16:57', '2025-06-16 08:16:57'),
(4, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDYyNDI0LCJleHAiOjE3NTAwNjI0ODQsIm5iZiI6MTc1MDA2MjQyNCwianRpIjoiVlhRNlNrQlBqM0tIYzF2dSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.kLhUykKhq6g4AH-XNtNgADDd6Ep5Q05cONQIC3VSPfs', 1, '2025-06-16 09:28:04', '2025-06-16 08:27:04', '2025-06-16 08:27:04'),
(6, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY1MjE5LCJleHAiOjE3NTAwNjUyNzksIm5iZiI6MTc1MDA2NTIxOSwianRpIjoieUhIWnc0UmhKWFdVcXNwSSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.MW9lpfE4TxzSk9Mf10Y1ksEsGSC8xWc37-9iS7TE2iQ', 1, '2025-06-20 13:13:39', '2025-06-16 09:13:39', '2025-06-16 09:13:39'),
(7, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY1MzQ3LCJleHAiOjE3NTAwNjU0MDcsIm5iZiI6MTc1MDA2NTM0NywianRpIjoibnk3anRoNGg4WXRtTXVSaCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ABtaBZ2OyIzcQoQvRqtJaRMy3xM7ycN0umrLqY9mbgE', 1, '2025-06-20 13:15:47', '2025-06-16 09:15:47', '2025-06-16 09:15:47'),
(8, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY2MDc0LCJleHAiOjE3NTAwNzMyNzQsIm5iZiI6MTc1MDA2NjA3NCwianRpIjoiVkp6SjRFaVh3c2pxWDZ4USIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.I7a-Ar73h-PpwubmaSA_wIL3l1w2OyOqu3LFBZrkwDY', 0, '2025-06-20 13:27:54', '2025-06-16 09:27:54', '2025-06-16 09:28:10'),
(9, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY2MDk0LCJleHAiOjE3NTAwNzMyOTQsIm5iZiI6MTc1MDA2NjA5NCwianRpIjoiSTZpY0NDaEo3MTRXQ1BsUCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.wFJiJB7fE58lxFQndeJg6TxSckANwJ07MCaegi3Jgs4', 0, '2025-06-20 13:28:14', '2025-06-16 09:28:14', '2025-06-16 09:36:27'),
(10, 13, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY2NjIwLCJleHAiOjE3NTAwNzM4MjAsIm5iZiI6MTc1MDA2NjYyMCwianRpIjoidHJtQzZNODhuR1B6UUZVaCIsInN1YiI6IjEzIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.u5sAJDyDjmc0VoUbCXsD4ll3YNjWlCGAuGywBu-Hneg', 1, '2025-06-20 13:37:00', '2025-06-16 09:37:00', '2025-06-16 09:37:00'),
(11, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDY3NzY2LCJleHAiOjE3NTAwNzQ5NjYsIm5iZiI6MTc1MDA2Nzc2NiwianRpIjoibFZXY2JBNHZBM3duY2tJVyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.GCImXtwN1IDZ-Ns9mNf706Ww1YhJy-cJGZakUvII9jc', 1, '2025-06-20 13:56:06', '2025-06-16 09:56:06', '2025-06-16 09:56:06'),
(12, 26, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDcwNjA4LCJleHAiOjE3NTAwNzc4MDgsIm5iZiI6MTc1MDA3MDYwOCwianRpIjoiWWJkZzFVRHdZTGJSNndKSCIsInN1YiI6IjI2IiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.cnTLN6S2VyYmndDw1BkYD56O5wDJTQy2nrUuHfchxv0', 1, '2025-06-20 14:43:28', '2025-06-16 10:43:28', '2025-06-16 10:43:28'),
(13, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDc1OTczLCJleHAiOjE3NTAwODMxNzMsIm5iZiI6MTc1MDA3NTk3MywianRpIjoieUp4eGI4TjBpSHppWk85VCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.-uf0S6Spsk7NNEkbMo11kbjQjkBgCRHuhxKg_yw0H5o', 1, '2025-06-20 16:12:53', '2025-06-16 12:12:53', '2025-06-16 12:12:53'),
(14, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk0MzIxLCJleHAiOjE3NTAxMDE1MjEsIm5iZiI6MTc1MDA5NDMyMSwianRpIjoidjJndlplUW1jVVhGYjFHeCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.WnSmMeMSVHVwU9x-rwRymyUcdCf5cBccqDPJigEAH7Y', 0, '2025-06-20 21:18:41', '2025-06-16 17:18:41', '2025-06-16 17:18:57'),
(15, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk0MzQzLCJleHAiOjE3NTAxMDE1NDMsIm5iZiI6MTc1MDA5NDM0MywianRpIjoiNENtRlJQOXp1TVNxNU15QyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.2Pl05_tVgJmbYbUVVBjpsEAZRLbBvfHii7bZDO0bphA', 0, '2025-06-20 21:19:03', '2025-06-16 17:19:03', '2025-06-16 17:52:36'),
(16, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk2MzYwLCJleHAiOjE3NTAxMDM1NjAsIm5iZiI6MTc1MDA5NjM2MCwianRpIjoiNG93N0xMQm9oUHBubjEyUCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.tPpCd7k6E3A0ntyYZnPRkfcT0jg7gaMoYfNk_3A9ox4', 1, '2025-06-20 21:52:40', '2025-06-16 17:52:40', '2025-06-16 17:52:40'),
(17, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk2NjMxLCJleHAiOjE3NTAxMDM4MzEsIm5iZiI6MTc1MDA5NjYzMSwianRpIjoiMGtyajZES1pJekV6QlR5NyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.oL6cvmx3UdfEs4oDdRS_Fd0KCl6ZZNGejk7gtweZ0U4', 1, '2025-06-20 21:57:11', '2025-06-16 17:57:11', '2025-06-16 17:57:11'),
(18, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk3NTAxLCJleHAiOjE3NTAxMDQ3MDEsIm5iZiI6MTc1MDA5NzUwMSwianRpIjoieEl4SzFWS1RCSlVqSVdxTCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.t3a3eM0ETYhng5XffGDlds6cLHpLClnjnm_5pplxICQ', 0, '2025-06-20 22:11:41', '2025-06-16 18:11:41', '2025-06-16 18:11:52'),
(19, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk3NTE4LCJleHAiOjE3NTAxMDQ3MTgsIm5iZiI6MTc1MDA5NzUxOCwianRpIjoiREZuNngxa28xMFVuSXRDSyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.3R7C3JIPSE0rXpU-UlXez2twQ6tgzU4vvnSqLheuonE', 0, '2025-06-20 22:11:58', '2025-06-16 18:11:58', '2025-06-16 18:12:05'),
(20, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk3NTM3LCJleHAiOjE3NTAxMDQ3MzcsIm5iZiI6MTc1MDA5NzUzNywianRpIjoiMW1SeXV6bkJpWWVyM1N6NSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.8XOEz0hKMtDpaSu30kISFN55Zu3q152NltAIq6Ykins', 1, '2025-06-20 22:12:17', '2025-06-16 18:12:17', '2025-06-16 18:12:17'),
(21, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk3OTk4LCJleHAiOjE3NTAxMDUxOTgsIm5iZiI6MTc1MDA5Nzk5OCwianRpIjoiRXEybUxRNWhZRHhwaldETSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.9iTewAvKJGluh7QUKrpKs1BkyNzqGsevBZl_5myrtuU', 0, '2025-06-20 22:19:58', '2025-06-16 18:19:58', '2025-06-16 18:20:19'),
(22, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk4MDI2LCJleHAiOjE3NTAxMDUyMjYsIm5iZiI6MTc1MDA5ODAyNiwianRpIjoia1J0N2dZT3Q0ZFZIME1NSyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.14vWU1MGSzOiocZYLeFnico0pwJCnob4dQ75QocwFow', 1, '2025-06-20 22:20:26', '2025-06-16 18:20:26', '2025-06-16 18:20:26'),
(23, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk5NzIzLCJleHAiOjE3NTAxMDY5MjMsIm5iZiI6MTc1MDA5OTcyMywianRpIjoidDFmUEhidDR4T3dtNGt3ZCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.NcejnGlXH3xpNfaSJ7CShCBSj5aAuDuEGnWsz_d7CbU', 0, '2025-06-20 22:48:43', '2025-06-16 18:48:43', '2025-06-16 18:48:52'),
(24, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMDk5NzM2LCJleHAiOjE3NTAxMDY5MzYsIm5iZiI6MTc1MDA5OTczNiwianRpIjoicEVCRkVCSm9aV2llSjhucyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.MskxW9ymphtvLMkINfPYOgcM20dNehG3MWbjr4DiRdM', 1, '2025-06-20 22:48:56', '2025-06-16 18:48:56', '2025-06-16 18:48:56'),
(25, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTM3MTE5LCJleHAiOjE3NTAxNDQzMTksIm5iZiI6MTc1MDEzNzExOSwianRpIjoieU1HVUxOYW5GUURnN1dJWiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.K9ohs1MIOr1Wp16q5wZaR5vY_-f6KHuSa_McwV7SYug', 1, '2025-06-21 09:12:01', '2025-06-17 05:12:01', '2025-06-17 05:12:01'),
(26, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTQ3MTc3LCJleHAiOjE3NTAxNTQzNzcsIm5iZiI6MTc1MDE0NzE3NywianRpIjoieWhyZ0VTbFFraVp3SW5WQyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.huDW1hnyVtQWcO7_12FxAuYU1HtWiyUKUcSIWOWduZc', 1, '2025-06-21 11:59:37', '2025-06-17 07:59:37', '2025-06-17 07:59:37'),
(27, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTU0NzM1LCJleHAiOjE3NTAxNjE5MzUsIm5iZiI6MTc1MDE1NDczNSwianRpIjoiTDdiMXNHd3EwZFR5eDI0cSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9._bFloxQVqPs2L7DpzUK1lk0oMF0HQuvobHN4VfHWq8c', 0, '2025-06-21 14:05:35', '2025-06-17 10:05:35', '2025-06-17 11:12:08'),
(28, 15, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTU4OTAyLCJleHAiOjE3NTAxNjYxMDIsIm5iZiI6MTc1MDE1ODkwMiwianRpIjoibXRLbFdRVXEyU1JMcVllbiIsInN1YiI6IjE1IiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.d96-lL-uzXgXWmwIUiF1_YwO3OsZKg909kt1fdy3fgE', 0, '2025-06-21 15:15:02', '2025-06-17 11:15:02', '2025-06-17 11:22:15'),
(29, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTU5MzQ0LCJleHAiOjE3NTAxNjY1NDQsIm5iZiI6MTc1MDE1OTM0NCwianRpIjoiTFB2a1ZvemZBU2NJZGs4ayIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.NgPWoZzEZmIa_PBZcn0H9op1i6ilVRgnySb_hsyo14g', 0, '2025-06-21 15:22:24', '2025-06-17 11:22:24', '2025-06-17 12:01:25'),
(30, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTYwNjI5LCJleHAiOjE3NTAxNjc4MjksIm5iZiI6MTc1MDE2MDYyOSwianRpIjoiS0pSbW80WE9HNzBrTGJYNyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.96nbL_pu-FEQPgZ5f3PVBOR9ueqOw7hzotQB-2pPc5g', 0, '2025-06-21 15:43:49', '2025-06-17 11:43:49', '2025-06-17 11:44:32'),
(31, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTYwNzMwLCJleHAiOjE3NTAxNjc5MzAsIm5iZiI6MTc1MDE2MDczMCwianRpIjoiWkU2eFZuSmZVUEFLWGFhTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.X8YxdGdCHZgmOo6nP1xYg5HPejK0MjKK0Y8m2XSByNg', 0, '2025-06-21 15:45:30', '2025-06-17 11:45:30', '2025-06-17 11:53:05'),
(32, 20, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTYxMjgzLCJleHAiOjE3NTAxNjg0ODMsIm5iZiI6MTc1MDE2MTI4MywianRpIjoiRU5VOFRmRHo2N1lNekpJRiIsInN1YiI6IjIwIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.tdvtVAmwDBVX7Yk4m6heikBv6nMi5p_7UxrQwuj67DU', 1, '2025-06-21 15:54:43', '2025-06-17 11:54:43', '2025-06-17 11:54:43'),
(33, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMTYxNjg4LCJleHAiOjE3NTAxNjg4ODgsIm5iZiI6MTc1MDE2MTY4OCwianRpIjoiVHh2Z3N1S2tBeHc2bU4wYyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.uka8ZH87yC2gor8Cbca3jU1U5IwotYl3gs_dyyu1H2s', 1, '2025-06-21 16:01:28', '2025-06-17 12:01:28', '2025-06-17 12:01:28'),
(34, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMjIzOTcwLCJleHAiOjE3NTAyMzExNzAsIm5iZiI6MTc1MDIyMzk3MCwianRpIjoiQnNqcEp3dG5WbEZRaGdVRyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.S-EwECx6_qbfI7zLbva_AeMFCWPfkN2yn2wasW6M0Hk', 1, '2025-06-22 09:19:30', '2025-06-18 05:19:30', '2025-06-18 05:19:30'),
(35, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMjIzOTc3LCJleHAiOjE3NTAyMzExNzcsIm5iZiI6MTc1MDIyMzk3NywianRpIjoiUE00N2lMQVlPcWhuUmY4cyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ffyW85lLeiHdpJX5Rroy2dGUeIrK3ur-npJVH71hbGc', 1, '2025-06-22 09:19:37', '2025-06-18 05:19:37', '2025-06-18 05:19:37'),
(36, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMjMyOTY5LCJleHAiOjE3NTAyNDAxNjksIm5iZiI6MTc1MDIzMjk2OSwianRpIjoiajQ2RlBVMzdURlVLNjJnQSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.11V_LY_Naxs4SNJ1cIcPCaDUzt--BXVv4ePFrfIRsUQ', 0, '2025-06-22 11:49:29', '2025-06-18 07:49:29', '2025-06-18 08:31:49'),
(37, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMjM1NTIzLCJleHAiOjE3NTAyNDI3MjMsIm5iZiI6MTc1MDIzNTUyMywianRpIjoiWWg3b2Z1dmlqcUlqb2VVaSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.G-JG42nYLA9cMsDuCjti7ey0VJDk8glbF7Tza5XAY50', 1, '2025-06-22 12:32:03', '2025-06-18 08:32:03', '2025-06-18 08:32:03'),
(38, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMjQ0OTAxLCJleHAiOjE3NTAyNTIxMDEsIm5iZiI6MTc1MDI0NDkwMSwianRpIjoiZGt6RlRybkQxVHU3TWxCNyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.0g3tuXKMN2S5f-wNZbq53HSEDj1cW6YCkHEAXH2KoYE', 1, '2025-06-22 15:08:21', '2025-06-18 11:08:21', '2025-06-18 11:08:21'),
(39, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzEwMTI1LCJleHAiOjE3NTAzMTczMjUsIm5iZiI6MTc1MDMxMDEyNSwianRpIjoibGNaWG9KTkM2VXVvRUloMCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.aKWVTj_53FAstStj49MgEvgT9U1nrWNKY9zsb4la9Oc', 0, '2025-06-23 09:15:25', '2025-06-19 05:15:25', '2025-06-19 05:35:35'),
(40, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzExNzk3LCJleHAiOjE3NTAzMTg5OTcsIm5iZiI6MTc1MDMxMTc5NywianRpIjoiU2Z5YlA3czdMMXZvVGUwOCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ZE0Q09aTU5Vk-SZT9Ns6EfaMeFbfBwkD-h1EKKRFQyI', 0, '2025-06-23 09:43:17', '2025-06-19 05:43:17', '2025-06-19 06:29:47'),
(41, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzE0NTk2LCJleHAiOjE3NTAzMjE3OTYsIm5iZiI6MTc1MDMxNDU5NiwianRpIjoiN0JxSDdzT3lWTVRnSUJCSyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.p9kjZIfqizh9JmF1Uv23_uPlMhI3s6omxU0yFjux2PA', 0, '2025-06-23 10:29:56', '2025-06-19 06:29:56', '2025-06-19 06:32:12'),
(42, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzE0NzQ2LCJleHAiOjE3NTAzMjE5NDYsIm5iZiI6MTc1MDMxNDc0NiwianRpIjoiY1A3ZVIya1g5a0V1bndvYyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.7-ZE7HJKAwzGN7qxaQBTN6Tv3vOoROm3CaOEOZ5WaYU', 1, '2025-06-23 10:32:26', '2025-06-19 06:32:26', '2025-06-19 06:32:26'),
(43, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzI1MjY0LCJleHAiOjE3NTAzMzI0NjQsIm5iZiI6MTc1MDMyNTI2NCwianRpIjoiVzVXc2ZRSzdGT3Rra3BMRSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ZVzlAburAQ-cpT5MiqJSiKOldbrRsGLud6myCRK1VyI', 0, '2025-06-23 13:27:44', '2025-06-19 09:27:44', '2025-06-19 10:55:54'),
(44, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzMwODAwLCJleHAiOjE3NTAzMzgwMDAsIm5iZiI6MTc1MDMzMDgwMCwianRpIjoiTWNIaUloNGpEcHpiUVlsZCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.P_wDI02c12yqj5MzUWf2Pv7Q8v-m65moh1ZgXFCen0Q', 0, '2025-06-23 15:00:00', '2025-06-19 11:00:00', '2025-06-19 11:00:33'),
(45, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzMwODQxLCJleHAiOjE3NTAzMzgwNDEsIm5iZiI6MTc1MDMzMDg0MSwianRpIjoiWHBnTmZPMG1UblRpZ3ZnTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.q-zAdf7weOLs643Qs5QYrDuN9IG9VUdCriga_nnj3zQ', 0, '2025-06-23 15:00:41', '2025-06-19 11:00:41', '2025-06-19 12:21:09'),
(46, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzM1Njc1LCJleHAiOjE3NTAzNDI4NzUsIm5iZiI6MTc1MDMzNTY3NSwianRpIjoiMUlDVXBJc0xRMWFrWHJ0dyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.30cSgE2somgoeQ1LpeSpLRxZXXvwHEUeDXQ5tBaTQ7k', 1, '2025-06-23 16:21:15', '2025-06-19 12:21:15', '2025-06-19 12:21:15'),
(47, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwMzk2ODQ5LCJleHAiOjE3NTA0MDQwNDksIm5iZiI6MTc1MDM5Njg0OSwianRpIjoiREZweVE3cFBlTWRMVndBUyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Tq6YzKebTrWE6cPmnO_ANEipLG2yrMHCGMFG95v4hmE', 0, '2025-06-24 09:20:50', '2025-06-20 05:20:50', '2025-06-20 07:19:40'),
(48, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwNDAzOTg4LCJleHAiOjE3NTA0MTExODgsIm5iZiI6MTc1MDQwMzk4OCwianRpIjoiTzk4S0E5TFN0U2lzMW55UyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Ut0BBT7sWsKm7ALy6wodw5LramYNzSAKjUDVgnLqNpA', 1, '2025-06-24 11:19:48', '2025-06-20 07:19:48', '2025-06-20 07:19:48'),
(49, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwNDIyMTI1LCJleHAiOjE3NTA0MjkzMjUsIm5iZiI6MTc1MDQyMjEyNSwianRpIjoiMmd0cWlpM1lacFpvVEFmdSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.UwOCT2LnDv7zvvWGGiMaf3yZ06sfjYQSEbIlMYDoWxY', 0, '2025-06-24 16:22:05', '2025-06-20 12:22:05', '2025-06-20 12:22:15'),
(50, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwNDIyMTQyLCJleHAiOjE3NTA0MjkzNDIsIm5iZiI6MTc1MDQyMjE0MiwianRpIjoiVkNTQlZkSGFCT21wWmdCRiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.6D820gbBljf9bXQX9ExroVAGjlrQ-LIkXL0OEniDwI0', 0, '2025-06-24 16:22:22', '2025-06-20 12:22:22', '2025-06-20 12:23:39'),
(51, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwNDIyMjQ5LCJleHAiOjE3NTA0Mjk0NDksIm5iZiI6MTc1MDQyMjI0OSwianRpIjoiYkNCYVZSNm1ZbU91THRWYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.zhF_6vMiotvjnXsBcRfdyt5oYL2GsQUXPYdFf9R4umg', 1, '2025-06-24 16:24:09', '2025-06-20 12:24:09', '2025-06-20 12:24:09'),
(52, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwNzQ1MTgyLCJleHAiOjE3NTA3NTIzODIsIm5iZiI6MTc1MDc0NTE4MiwianRpIjoiYjFBRHVPS21LTmhyeFVjNiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.SBJRTmWvN-pqiJpqaN1AGelFCmrqXvAbuC2WnZ0Loa8', 1, '2025-06-28 10:06:22', '2025-06-24 06:06:22', '2025-06-24 06:06:22'),
(53, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTIzMjU5LCJleHAiOjE3NTA5MzA0NTksIm5iZiI6MTc1MDkyMzI1OSwianRpIjoib0tmcFZEVDJyRnU0akxjQyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.LoGBbK0pQE62Wk1BNYXHHo38MwviYp8JIsohZyt0C5M', 1, '2025-06-30 11:34:19', '2025-06-26 07:34:19', '2025-06-26 07:34:19'),
(54, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTI1MDczLCJleHAiOjE3NTA5MzIyNzMsIm5iZiI6MTc1MDkyNTA3MywianRpIjoiUnppOTNpNGdTR0RFcVFXdSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.I7P_Ahu4MfCJBx-mV1X6Je0mNM9I3ABM5o1IVX-8EQU', 1, '2025-06-30 12:04:34', '2025-06-26 08:04:34', '2025-06-26 08:04:34'),
(55, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTI1MDczLCJleHAiOjE3NTA5MzIyNzMsIm5iZiI6MTc1MDkyNTA3MywianRpIjoiY1pTQjVTUkVvNnIxckZEMiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.18ClX21fLuvp1xkdldGnvf_w13a_nVyWu31Mp-GgD0k', 1, '2025-06-30 12:04:34', '2025-06-26 08:04:34', '2025-06-26 08:04:34'),
(56, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTI1MDczLCJleHAiOjE3NTA5MzIyNzMsIm5iZiI6MTc1MDkyNTA3MywianRpIjoidDNSVVNYUU1DcnRMUzNxZCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.7cGRU_kOPbwLWtWQbSjePI2_p8ninXHrHo5hq3kYNXU', 1, '2025-06-30 12:04:34', '2025-06-26 08:04:34', '2025-06-26 08:04:34'),
(57, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTMzNDEyLCJleHAiOjE3NTA5NDA2MTIsIm5iZiI6MTc1MDkzMzQxMiwianRpIjoiZndyQWRyT3RjZW1ZQ0RoQiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.BZOC1E77QU86Ei4qwDszO8z9BMOEoo2bSooTFA8NK7g', 0, '2025-06-30 14:23:32', '2025-06-26 10:23:32', '2025-06-26 11:13:02'),
(58, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTM2MzkyLCJleHAiOjE3NTA5NDM1OTIsIm5iZiI6MTc1MDkzNjM5MiwianRpIjoiTUhvQkE3S2JuWjlXWGZacCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.dEtP-FMpsKcforyDLz5pfM5MF-yAiJJR8v18ICgCcoA', 0, '2025-06-30 15:13:12', '2025-06-26 11:13:12', '2025-06-26 12:47:17'),
(59, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTQyMDQxLCJleHAiOjE3NTA5NDkyNDEsIm5iZiI6MTc1MDk0MjA0MSwianRpIjoiSkp2SGc3QkxVcVdEN2trMCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.DM73WHgN4jHrIOBM3qbxJEA_79n9dnAz3IKjRpFrw8U', 1, '2025-06-30 16:47:21', '2025-06-26 12:47:21', '2025-06-26 12:47:21'),
(60, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUwOTQyMzg3LCJleHAiOjE3NTA5NDk1ODcsIm5iZiI6MTc1MDk0MjM4NywianRpIjoiNG5IaFN1V3JINHJKYlBaMiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.mYFR9HSpTG9u2HmRFM9r8yGdGLOQBbVKUurClaZGLxE', 1, '2025-06-30 16:53:07', '2025-06-26 12:53:07', '2025-06-26 12:53:07'),
(61, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDAxMzU4LCJleHAiOjE3NTEwMDg1NTgsIm5iZiI6MTc1MTAwMTM1OCwianRpIjoiMkZRNTl2WWRQRVp2VGYwRyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9._FrG4Pi6Zef3uRCIkxctp9TWOt9U5AFDtZUEJ1h9A_M', 1, '2025-07-01 09:15:58', '2025-06-27 05:15:58', '2025-06-27 05:15:58'),
(62, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDAxMzU5LCJleHAiOjE3NTEwMDg1NTksIm5iZiI6MTc1MTAwMTM1OSwianRpIjoiWW5UcG1pRzkxTjhPZFJzbSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.v9_weiCzUD0TQNThXw7PDadrE47uV36VaVMSheOZU30', 0, '2025-07-01 09:15:59', '2025-06-27 05:15:59', '2025-06-27 05:23:50'),
(63, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDAxODMzLCJleHAiOjE3NTEwMDkwMzMsIm5iZiI6MTc1MTAwMTgzMywianRpIjoiVFQ5YkNXYWVlOGh4UWJ2YyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.8JF9BVLAgMjnfOyr_s8CgGHfeyegIjgKH_SuO7HxEHU', 1, '2025-07-01 09:23:53', '2025-06-27 05:23:53', '2025-06-27 05:23:53'),
(64, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDA5NDcwLCJleHAiOjE3NTEyMjU0NzAsIm5iZiI6MTc1MTAwOTQ3MCwianRpIjoiVzQ4UVVZb2s0NWZGQUc2UCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.dRmsTd7vWIdllnNJBlLF8UCclxQxIGiW1XWhSudm2Yg', 0, '2025-07-01 11:31:10', '2025-06-27 07:31:10', '2025-06-27 10:47:31'),
(65, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDIxMzczLCJleHAiOjE3NTEyMzczNzMsIm5iZiI6MTc1MTAyMTM3MywianRpIjoiV1VPSVBaaWpOWTd5QmZ6TyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.2nYws5AzruqHi2rkIWLhW9PvDw8uE6NFh9c4V8dxa30', 1, '2025-07-01 14:49:33', '2025-06-27 10:49:33', '2025-06-27 10:49:33'),
(66, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDIxODQxLCJleHAiOjE3NTEyMzc4NDEsIm5iZiI6MTc1MTAyMTg0MSwianRpIjoiQWNhb1VRbzV4VWNaWDgyaCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.l91f91M8dThDL59KVQlh8lJxBtbGwcuqyx3he3jAMSM', 1, '2025-07-01 14:57:21', '2025-06-27 10:57:21', '2025-06-27 10:57:21'),
(67, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDIyNzc2LCJleHAiOjE3NTEyMzg3NzYsIm5iZiI6MTc1MTAyMjc3NiwianRpIjoiUTJlUXJRN0VNTUdBTUtjRSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.cIgwZhGCqhd_d1jlphgOyVZRuj02m9YetwGnrtpGceg', 1, '2025-07-01 15:12:56', '2025-06-27 11:12:56', '2025-06-27 11:12:56'),
(68, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDI0NDQ2LCJleHAiOjE3NTEyNDA0NDYsIm5iZiI6MTc1MTAyNDQ0NiwianRpIjoieThtT3pCU3RiSDhqRWxxYyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.A2X2nRs7yjbUGbABhNyvZ4iiFxjTZveLBBytT68sK5U', 1, '2025-07-01 15:40:46', '2025-06-27 11:40:46', '2025-06-27 11:40:46'),
(69, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDg4NDc4LCJleHAiOjE3NTEzMDQ0NzgsIm5iZiI6MTc1MTA4ODQ3OCwianRpIjoiT2xkbjhkbHlRRlVmVlc1OCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.p9EpiJCuLX0PdrWn0cTQLpc_jzVUnWBKWKgDzh37wiI', 0, '2025-07-02 09:27:59', '2025-06-28 05:27:59', '2025-06-28 05:41:18'),
(70, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMDg5NDMzLCJleHAiOjE3NTEzMDU0MzMsIm5iZiI6MTc1MTA4OTQzMywianRpIjoiVWY3Tzc3QTk1eG1CRjVSSSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Iyjj52C9xQD3rHt5_lDw73xJql80o97K4qmVVdpYLls', 1, '2025-07-02 09:43:53', '2025-06-28 05:43:53', '2025-06-28 05:43:53'),
(71, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMjYyMjgzLCJleHAiOjE3NTE0NzgyODMsIm5iZiI6MTc1MTI2MjI4MywianRpIjoicENpNTBPcFM1ZlJzbERlYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.iSRmgNJe64Mgky8TXpUg0ip8StV1OSVEQ3uRtZ73c-Q', 1, '2025-07-04 09:44:45', '2025-06-30 05:44:45', '2025-06-30 05:44:45'),
(72, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMjYyMjgzLCJleHAiOjE3NTE0NzgyODMsIm5iZiI6MTc1MTI2MjI4MywianRpIjoiQnd1bWxSNXdyUnBvR1M4USIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.TlLytjmUf-4C3J0jbm42kyi-ZUEia_92miJHhYLX8c8', 1, '2025-07-04 09:44:45', '2025-06-30 05:44:45', '2025-06-30 05:44:45'),
(73, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMjc3ODI0LCJleHAiOjE3NTE0OTM4MjQsIm5iZiI6MTc1MTI3NzgyNCwianRpIjoiY2RGd2NLSlRWd0s1dFdFMyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.60-mYO8O1s_ow1aRYxdKNigFPUusVUiTHByWM-YPLww', 1, '2025-07-04 14:03:45', '2025-06-30 10:03:45', '2025-06-30 10:03:45'),
(74, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMzQ3Mjg3LCJleHAiOjE3NTE1NjMyODcsIm5iZiI6MTc1MTM0NzI4NywianRpIjoiRk5NS3pxeU5xd054ZGFPNiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.z-N8Ci1TnyHd70S-zTsuPe5a-RwwwCrEXH8gxiInF5k', 1, '2025-07-05 09:21:28', '2025-07-01 05:21:28', '2025-07-01 05:21:28'),
(75, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMzcxNTY1LCJleHAiOjE3NTE1ODc1NjUsIm5iZiI6MTc1MTM3MTU2NSwianRpIjoidWNQREN1THdGY05qZEJXNiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.sHbXWSou8ovhJzlH4IgsHdzZD2XoLFWUdOjYKMNybYk', 1, '2025-07-05 16:06:05', '2025-07-01 12:06:05', '2025-07-01 12:06:05'),
(76, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxMzczMTAxLCJleHAiOjE3NTE1ODkxMDEsIm5iZiI6MTc1MTM3MzEwMSwianRpIjoiamt4c3BRbkVCY1A0YVdHcCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.p-2R1E5BrEzzXSZ6CiMc_OpoTXBVXq6v5wBrJMmW_nU', 1, '2025-07-05 16:31:41', '2025-07-01 12:31:41', '2025-07-01 12:31:41'),
(77, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDM0MjY2LCJleHAiOjE3NTE2NTAyNjYsIm5iZiI6MTc1MTQzNDI2NiwianRpIjoicE1WNnJTTnR1eWNrZ0RBaiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.nZa5aUr0oIUt88pbAxD8zrLA2FtBCwM9a6eOdZ0fvIM', 1, '2025-07-06 09:31:08', '2025-07-02 05:31:08', '2025-07-02 05:31:08'),
(78, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDM0MjY2LCJleHAiOjE3NTE2NTAyNjYsIm5iZiI6MTc1MTQzNDI2NiwianRpIjoiUUVHbzkxOXJQMGd4V01LRCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.KHzkWaUgU4wppuquaohVdvD0Kpp0UQV0WeAaxmN3R2I', 1, '2025-07-06 09:31:08', '2025-07-02 05:31:08', '2025-07-02 05:31:08'),
(79, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDM3NTI0LCJleHAiOjE3NTE2NTM1MjQsIm5iZiI6MTc1MTQzNzUyNCwianRpIjoiRFZ0V1FCc01iMnRZMVJuTiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.lk3FnS5keghHmWHTWMfS5RrKMXVyE5VhEKC23PpSZaA', 1, '2025-07-06 10:25:24', '2025-07-02 06:25:24', '2025-07-02 06:25:24'),
(80, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDQ2OTg5LCJleHAiOjE3NTE2NjI5ODksIm5iZiI6MTc1MTQ0Njk4OSwianRpIjoidVltMHowTktjSEpIVk92byIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.6FVZz2FmoYntqpH65BBAb3cobHdDwV4Rk2--XoK-K-0', 1, '2025-07-06 13:03:09', '2025-07-02 09:03:09', '2025-07-02 09:03:09'),
(81, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDQ3NDY5LCJleHAiOjE3NTE0NDc1ODksIm5iZiI6MTc1MTQ0NzQ2OSwianRpIjoidkxnaGQxY3gxRzRBRlF4aiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.nAIuI5Erw3Z6DFSEKZx2UXiwua_i_qJ43jYCApMxl-g', 1, '2025-07-06 13:11:09', '2025-07-02 09:11:09', '2025-07-02 09:11:09'),
(82, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDQ3NjQ0LCJleHAiOjE3NTE0NDc3NjQsIm5iZiI6MTc1MTQ0NzY0NCwianRpIjoieHJyYVc5UWMxbDhkNGU4bCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.cgNJkMshlkwbP98AAP0onQlAHCZjvA708Nmrn0EgX3g', 1, '2025-07-06 13:14:04', '2025-07-02 09:14:04', '2025-07-02 09:14:04'),
(83, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDQ4MDA2LCJleHAiOjE3NTE2NjQwMDYsIm5iZiI6MTc1MTQ0ODAwNiwianRpIjoiemhlejhPaEttUFhBaDhwaiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.VKmbzrnbZgApKmv0Pu1yYRPJ3RSYG5MlS8jWRwt12Og', 0, '2025-07-06 13:20:06', '2025-07-02 09:20:06', '2025-07-02 12:35:08'),
(84, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNDU5NzUzLCJleHAiOjE3NTE2NzU3NTMsIm5iZiI6MTc1MTQ1OTc1MywianRpIjoibVBhc2NxNFpZeG5xNzdLRCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.qQWBJqSLK2pq-tBzcl9vCCvzDW-p2LpyXGb-cUSHR10', 1, '2025-07-06 16:35:53', '2025-07-02 12:35:53', '2025-07-02 12:35:53'),
(85, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTE4OTE3LCJleHAiOjE3NTE3MzQ5MTcsIm5iZiI6MTc1MTUxODkxNywianRpIjoicDhRQTMzbFV4ZFlJazBGUCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.5XB1xzG7Bv8CUg2gn5a334bPPBv_NRXUEL4c9HQwsi4', 1, '2025-07-07 09:01:58', '2025-07-03 05:01:58', '2025-07-03 05:01:58'),
(86, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTI1MjQ2LCJleHAiOjE3NTE3NDEyNDYsIm5iZiI6MTc1MTUyNTI0NiwianRpIjoiRW9GT3NNS2xKUm1wZkJKTiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.iq5fDbesoJdoYJ9d1T221jC1IreHIFL8Y6rozRnrfzg', 0, '2025-07-07 10:47:26', '2025-07-03 06:47:26', '2025-07-03 07:23:28'),
(87, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTI3NzAxLCJleHAiOjE3NTE3NDM3MDEsIm5iZiI6MTc1MTUyNzcwMSwianRpIjoiM29CRnlFaE9udERGa0IwNCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.oppQ45oalLzPy7zTakbglOGKIuUVkVB2HP85qyD38QU', 1, '2025-07-07 11:28:21', '2025-07-03 07:28:21', '2025-07-03 07:28:21'),
(88, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTI3OTc5LCJleHAiOjE3NTE3NDM5NzksIm5iZiI6MTc1MTUyNzk3OSwianRpIjoicXFob2swY1JKbjlLcGgzZSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.uf3lRnsAyJru_ve8EYhhjfkV3YbPTvKNGHYCDbv_vUI', 0, '2025-07-07 11:32:59', '2025-07-03 07:32:59', '2025-07-03 07:46:44'),
(89, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTI4MTkzLCJleHAiOjE3NTE3NDQxOTMsIm5iZiI6MTc1MTUyODE5MywianRpIjoibXJqcmYxM2JucUZnb1g3WSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.aMHTv_qB3FCO-jo1T9MvYfXutdMdxRS_LSsczEMjVX4', 1, '2025-07-07 11:36:33', '2025-07-03 07:36:33', '2025-07-03 07:36:33'),
(90, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTI5MzM1LCJleHAiOjE3NTE3NDUzMzUsIm5iZiI6MTc1MTUyOTMzNSwianRpIjoiNTYweU9YOWRDc1NRYnhkZiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.xn1p0n6H1sqdTq34BtTNZrvPd7CZLXFaB8_F_wyJyBM', 0, '2025-07-07 11:55:35', '2025-07-03 07:55:35', '2025-07-03 08:23:55'),
(91, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTMxMDY5LCJleHAiOjE3NTE3NDcwNjksIm5iZiI6MTc1MTUzMTA2OSwianRpIjoiQURSUGxBNVVHaGlnMmRhZiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.41OcZIBTeDQIJcJm3eROqpGmAIhjHiZIgOCzaYr3xK8', 1, '2025-07-07 12:24:30', '2025-07-03 08:24:30', '2025-07-03 08:24:30'),
(92, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTM3MDI4LCJleHAiOjE3NTE3NTMwMjgsIm5iZiI6MTc1MTUzNzAyOCwianRpIjoiV1ZVRWlSQ0NldWVhNWJ1TCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.g3-HjbpOmFwPeIsYnw6fzDLsIZlZc_1P05NbngF_Ags', 1, '2025-07-07 14:03:48', '2025-07-03 10:03:48', '2025-07-03 10:03:48'),
(93, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTQwODAyLCJleHAiOjE3NTE3NTY4MDIsIm5iZiI6MTc1MTU0MDgwMiwianRpIjoiekFOTkhiN3lRY0hLQ1owNSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Hx59qvIROFq9m98SlEfzYLtCbgx-dTKLTThG5QZL2dU', 1, '2025-07-07 15:06:42', '2025-07-03 11:06:42', '2025-07-03 11:06:42'),
(94, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTQwODA3LCJleHAiOjE3NTE3NTY4MDcsIm5iZiI6MTc1MTU0MDgwNywianRpIjoiU1hIMjcxZllUSlV5Z0o3bCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.uvqCdKrO4UENWAK6B0QipdZgWlu_Nl2DxYkqxqwasHM', 1, '2025-07-07 15:06:47', '2025-07-03 11:06:47', '2025-07-03 11:06:47'),
(95, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxNTQwODEyLCJleHAiOjE3NTE3NTY4MTIsIm5iZiI6MTc1MTU0MDgxMiwianRpIjoiNExSMkRhUkJqRHp3RDZVdCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Wh8Du9cWNTpccXAk1ja0R44SNSZBY9cNbOhkfnKS9Ss', 1, '2025-07-07 15:06:52', '2025-07-03 11:06:52', '2025-07-03 11:06:52'),
(96, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjM6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTU0MzQ5MywiZXhwIjoxNzUxNzU5NDkzLCJuYmYiOjE3NTE1NDM0OTMsImp0aSI6InpxbE50TGFZYVNxTTBsMUsiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.Uf2YfiF2rAR8Qw0qxi0y3KPzbAs4n8H07hq2nHBQtcg', 1, '2025-07-07 15:51:33', '2025-07-03 11:51:33', '2025-07-03 11:51:33'),
(97, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjM6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTU0MzUxNiwiZXhwIjoxNzUxNzU5NTE2LCJuYmYiOjE3NTE1NDM1MTYsImp0aSI6ImtQNkVyS0NkVHJWVVJsV0UiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.tVz5AlRAIwCgTzup6-2uR_-PY8Q2iqNNdlWrx9Ui5GE', 0, '2025-07-07 15:51:56', '2025-07-03 11:51:56', '2025-07-03 11:52:26'),
(98, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjM6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTU0MzU1MywiZXhwIjoxNzUxNzU5NTUzLCJuYmYiOjE3NTE1NDM1NTMsImp0aSI6IjZaUmlZZ3BKTHVJNlc3TEMiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.s4MrQMlKOc-V3uPD_puPtHAIhILNa6CPSgdCriyFUqE', 1, '2025-07-07 15:52:33', '2025-07-03 11:52:33', '2025-07-03 11:52:33'),
(99, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE1NDczMjksImV4cCI6MTc1MTc2MzMyOSwibmJmIjoxNzUxNTQ3MzI5LCJqdGkiOiJad1ZTNTRQc3I2TWJLSjkzIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.UgDVnSUOcPZvnpvZ8XWssTc4Oz9nDZGsF628_DDSBBk', 1, '2025-07-07 16:55:29', '2025-07-03 12:55:29', '2025-07-03 12:55:29'),
(100, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE1NDgwMTcsImV4cCI6MTc1MTc2NDAxNywibmJmIjoxNzUxNTQ4MDE3LCJqdGkiOiJRampsaDRyRktTN294Q3R5Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.L3uZ8_a8I5oAJ8_7BlnEwkWRjHQZI0oRSTtrRWpKsIo', 1, '2025-07-07 17:06:57', '2025-07-03 13:06:57', '2025-07-03 13:06:57'),
(101, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE2MDY0ODYsImV4cCI6MTc1MTgyMjQ4NiwibmJmIjoxNzUxNjA2NDg2LCJqdGkiOiJnYWFPQ0l1Wnc5UXhZbkVvIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.arrbrRkVUZQ0vtIpUCsvX3YGjbeTqBXfxPz0U3jP39c', 0, '2025-07-08 09:21:26', '2025-07-04 05:21:26', '2025-07-04 07:28:43'),
(102, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE2MTQxNTAsImV4cCI6MTc1MTgzMDE1MCwibmJmIjoxNzUxNjE0MTUwLCJqdGkiOiJWeFd5bENzaldFdGJ2RGlZIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.DjBx050-zdFw2qXih0_AmPN2OI8wxS-L0bxvWN69plM', 1, '2025-07-08 11:29:10', '2025-07-04 07:29:10', '2025-07-04 07:29:10'),
(103, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE2MjU1MDQsImV4cCI6MTc1MTg0MTUwNCwibmJmIjoxNzUxNjI1NTA0LCJqdGkiOiJNNkpucVpkeHlTSXdnTDR2Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.aqeombfPtAjtR2-u4olDXl5QGeSpYayETSYHEBnRDP0', 0, '2025-07-08 14:38:24', '2025-07-04 10:38:24', '2025-07-04 12:15:36'),
(104, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjE2OjgwMDAvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTE2MzEzNDAsImV4cCI6MTc1MTg0NzM0MCwibmJmIjoxNzUxNjMxMzQwLCJqdGkiOiIxM0xWTnZvU0txMHpSNExhIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.H7h14hdlo2fybaAjflA_gxTw-5dhLpw5Gn8aPHMxiaU', 1, '2025-07-08 16:15:40', '2025-07-04 12:15:40', '2025-07-04 12:15:40'),
(105, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjQ6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTg2Njk0MCwiZXhwIjoxNzUyMDgyOTQwLCJuYmYiOjE3NTE4NjY5NDAsImp0aSI6IjdtcDRMSTI0cHRNVlI1b2kiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.nNAA7cAqNs-suxwD9b8qMOgabjCxHDT7kuEec6i9RKI', 1, '2025-07-11 09:42:21', '2025-07-07 05:42:21', '2025-07-07 05:42:21'),
(106, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjQ6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTg2Njk0MiwiZXhwIjoxNzUyMDgyOTQyLCJuYmYiOjE3NTE4NjY5NDIsImp0aSI6ImpQd3Q0MzZzb2x1UjBRTXoiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.qs_Lb57yzZGDzriUTIGb8nC_EsIG7py2MPr7An14yiQ', 1, '2025-07-11 09:42:22', '2025-07-07 05:42:22', '2025-07-07 05:42:22'),
(107, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTkyLjE2OC4xLjQ6ODAwMC9hcGkvdXNlci9sb2dpbiIsImlhdCI6MTc1MTg3ODc4OSwiZXhwIjoxNzUyMDk0Nzg5LCJuYmYiOjE3NTE4Nzg3ODksImp0aSI6IkpuZExpYWxUaDJVSTFmVTYiLCJzdWIiOiIxMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.G0nMvMjv7MuxGQBpEeiwMxxoFAD2yZ2tK-G6p5PatNY', 1, '2025-07-11 12:59:49', '2025-07-07 08:59:49', '2025-07-07 08:59:49'),
(108, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTUyNzkzLCJleHAiOjE3NTIxNjg3OTMsIm5iZiI6MTc1MTk1Mjc5MywianRpIjoiSlRUQmlmY01ZSTRUc3hJRiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.0hV361CoHKfcXwd0k6Fi71sb5OUmFFTHy_HYmIHuT-U', 1, '2025-07-12 09:33:14', '2025-07-08 05:33:14', '2025-07-08 05:33:14'),
(109, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTUzNjAwLCJleHAiOjE3NTIxNjk2MDAsIm5iZiI6MTc1MTk1MzYwMCwianRpIjoiUVRxMnNwWkpzblRlendmViIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.belse9dvSeNnnRjc7WOcE88w3PerKu_SOF2ijzA-FSI', 1, '2025-07-12 09:46:40', '2025-07-08 05:46:40', '2025-07-08 05:46:40'),
(110, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTUzNzM4LCJleHAiOjE3NTIxNjk3MzgsIm5iZiI6MTc1MTk1MzczOCwianRpIjoiRzZRV3lkM3hDeEZtR3hlaCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.kT9VuPX3Fk1OJcoDymV9kMSYN7y3rHwxaclbSqswppk', 1, '2025-07-12 09:48:58', '2025-07-08 05:48:58', '2025-07-08 05:48:58'),
(111, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU0MDMyLCJleHAiOjE3NTIxNzAwMzIsIm5iZiI6MTc1MTk1NDAzMiwianRpIjoibG9BNEJxVG1jYnM3czRyZiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.RQfXIFg4021w6gimVNyD5qv5kI_4A6TRS9UaJRMgw2A', 1, '2025-07-12 09:53:52', '2025-07-08 05:53:52', '2025-07-08 05:53:52'),
(112, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1MTQ4LCJleHAiOjE3NTIxNzExNDgsIm5iZiI6MTc1MTk1NTE0OCwianRpIjoicWxCdUozcGh5TjZ3R1VIeiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.4H9koX8vuXxOAc91xc8REcJnmR-wyjgLlqtru60jRK8', 1, '2025-07-12 10:12:28', '2025-07-08 06:12:28', '2025-07-08 06:12:28'),
(113, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1NDYyLCJleHAiOjE3NTIxNzE0NjIsIm5iZiI6MTc1MTk1NTQ2MiwianRpIjoicEhUd3pabnlJUU5XZDFPciIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.aQoN2r9qbEqin10b7kOGXkgv8faaIkLmE7ClvG865kw', 1, '2025-07-12 10:17:42', '2025-07-08 06:17:42', '2025-07-08 06:17:42');
INSERT INTO `jwt_tokens` (`id`, `user_id`, `user_role`, `token`, `is_valid`, `expires_at`, `created_at`, `updated_at`) VALUES
(114, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1NTI5LCJleHAiOjE3NTIxNzE1MjksIm5iZiI6MTc1MTk1NTUyOSwianRpIjoibGw2MWFhNnUyVFFGaTF6ZSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.7nZOh5B99ksFd_e6tA6AZs4lE9T9BPL4teR9cLKPwEc', 1, '2025-07-12 10:18:49', '2025-07-08 06:18:49', '2025-07-08 06:18:49'),
(115, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1NzA1LCJleHAiOjE3NTIxNzE3MDUsIm5iZiI6MTc1MTk1NTcwNSwianRpIjoicEhtaVBWOGVTNmJXNHVCdiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.aI2ZLTnSirwTv7MpmipgMkIeJiUOj5IqwRQTD229y1s', 1, '2025-07-12 10:21:45', '2025-07-08 06:21:45', '2025-07-08 06:21:45'),
(116, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1NzQ0LCJleHAiOjE3NTIxNzE3NDQsIm5iZiI6MTc1MTk1NTc0NCwianRpIjoiN01wSDVkWjJlYW1WWW9hYSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.8F7xF4-3P9ECi26EJl-4IrW1UauqKB8zy7bTG0r1hsQ', 0, '2025-07-12 10:22:24', '2025-07-08 06:22:24', '2025-07-08 06:22:57'),
(117, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1Nzg5LCJleHAiOjE3NTIxNzE3ODksIm5iZiI6MTc1MTk1NTc4OSwianRpIjoiM0dBOHFZTE5PeFdsVzU5cyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.sRJwvZltWHAagid29xeqKTOv62xjUMtcpFjMbNtZ8-E', 1, '2025-07-12 10:23:09', '2025-07-08 06:23:09', '2025-07-08 06:23:09'),
(118, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1ODQzLCJleHAiOjE3NTIxNzE4NDMsIm5iZiI6MTc1MTk1NTg0MywianRpIjoid2pXaEp1Vm1reHpDbTBQOCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.IAIpQ5V925vRpnHnDRBeIYVpK15mYvtl2ybvQXUmf60', 0, '2025-07-12 10:24:03', '2025-07-08 06:24:03', '2025-07-08 06:24:10'),
(119, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1ODU0LCJleHAiOjE3NTIxNzE4NTQsIm5iZiI6MTc1MTk1NTg1NCwianRpIjoidVdpQWNubTZFMTY1RFpIdiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.VS0XT_F0a9zXDFoqIacvsl8hrfkX2RdRbLKIeuJtXM8', 1, '2025-07-12 10:24:14', '2025-07-08 06:24:14', '2025-07-08 06:24:14'),
(120, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1OTYwLCJleHAiOjE3NTIxNzE5NjAsIm5iZiI6MTc1MTk1NTk2MCwianRpIjoiRmU0OUtXNG85VDNneDdsTCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Fp1JQmNJM7pcRHCo6F5Vl5uJne2mjTURa1vpEcVKphE', 1, '2025-07-12 10:26:00', '2025-07-08 06:26:00', '2025-07-08 06:26:00'),
(121, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU1OTkxLCJleHAiOjE3NTIxNzE5OTEsIm5iZiI6MTc1MTk1NTk5MSwianRpIjoid21Ja2hRa1gxb3ZLdTFYYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.RKiqITwmueSY_MALwTNhCtSrjpuOjoRqNF2w8bPcVcU', 1, '2025-07-12 10:26:31', '2025-07-08 06:26:31', '2025-07-08 06:26:31'),
(122, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU2MjE0LCJleHAiOjE3NTIxNzIyMTQsIm5iZiI6MTc1MTk1NjIxNCwianRpIjoicmR3TVVmbUZlREplUHN1biIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.GZX7JBry_5qTnvQ6O7Xjgk8pCL3pawPM6st_MHu0B5w', 1, '2025-07-12 10:30:14', '2025-07-08 06:30:14', '2025-07-08 06:30:14'),
(123, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU2OTAyLCJleHAiOjE3NTIxNzI5MDIsIm5iZiI6MTc1MTk1NjkwMiwianRpIjoiYmVRWXl0TEoxWFZ6eWpzMCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.aQWNaRrHTzc6MKgUi0mbj_HAzb_Nvqh_yBRnV2TvQBY', 1, '2025-07-12 10:41:42', '2025-07-08 06:41:42', '2025-07-08 06:41:42'),
(124, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTU5MTgxLCJleHAiOjE3NTIxNzUxODEsIm5iZiI6MTc1MTk1OTE4MSwianRpIjoiRE5YalBvYjNKRzl5MnJySCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.tIfhX7Vnbfxwfp9W-D3VwqEMLWIi7IAZdzEJzcnLtSY', 1, '2025-07-12 11:19:41', '2025-07-08 07:19:41', '2025-07-08 07:19:41'),
(125, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUxOTY4ODU5LCJleHAiOjE3NTIxODQ4NTksIm5iZiI6MTc1MTk2ODg1OSwianRpIjoiVUswcjdRanVWakZCMlRZcCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.SC7zLBxj-lWhem6qWPdHcXY2KuQMT2XP4Fh_AR8LR5w', 1, '2025-07-12 14:00:59', '2025-07-08 10:00:59', '2025-07-08 10:00:59'),
(126, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMDM2ODgzLCJleHAiOjE3NTIyNTI4ODMsIm5iZiI6MTc1MjAzNjg4MywianRpIjoiVlNWV2hXajhTY3NWNGh0MiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.HH6rsADLLA_8MVLKocxK0678tfO4yHcTVHNOamycXx8', 1, '2025-07-13 08:54:43', '2025-07-09 04:54:43', '2025-07-09 04:54:43'),
(127, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMDQ0NzY1LCJleHAiOjE3NTIyNjA3NjUsIm5iZiI6MTc1MjA0NDc2NSwianRpIjoiUldOSHdPV0ZBanRjUFVtTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.3Dcu4KCw9zGcTjgH1C_1SHXi0WBbdBrg_JzAU5Ap1gg', 1, '2025-07-13 11:06:05', '2025-07-09 07:06:05', '2025-07-09 07:06:05'),
(128, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMDQ1Mjk4LCJleHAiOjE3NTIyNjEyOTgsIm5iZiI6MTc1MjA0NTI5OCwianRpIjoiTTh1OFZaSURlOFpMVHJmZCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.10Oc9dzN7bWVwvDh5opUDUKrQoxhbQByFTzgrYC2QoY', 1, '2025-07-13 11:14:58', '2025-07-09 07:14:58', '2025-07-09 07:14:58'),
(129, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMDQ2NjE0LCJleHAiOjE3NTIyNjI2MTQsIm5iZiI6MTc1MjA0NjYxNCwianRpIjoiaGUzZWZ2WmM5MEJiVnJFVCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.SE7_tuyjDQNibGqHymv3YfOki_PfBWW7IAz9BvfPFgc', 0, '2025-07-13 11:36:54', '2025-07-09 07:36:54', '2025-07-09 07:41:22'),
(130, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMDQ3MzAyLCJleHAiOjE3NTIyNjMzMDIsIm5iZiI6MTc1MjA0NzMwMiwianRpIjoiamxYZklwNTJNNWs1SzVpeiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Yd3WMu6Obx23nxDlsqOw0NA_jgY6U_WyVpu-2_B9__I', 1, '2025-07-13 11:48:22', '2025-07-09 07:48:22', '2025-07-09 07:48:22'),
(131, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTI0MDg3LCJleHAiOjE3NTIzNDAwODcsIm5iZiI6MTc1MjEyNDA4NywianRpIjoielV3bWtnRllSdGdPc0N4QiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.GQFFOhGq8sDD1Bbnvjd_z_Rf_qFzfk3l6F6C4YHiUjY', 1, '2025-07-14 09:08:08', '2025-07-10 05:08:08', '2025-07-10 05:08:08'),
(132, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTI5MzA5LCJleHAiOjE3NTIzNDUzMDksIm5iZiI6MTc1MjEyOTMwOSwianRpIjoidG1UdlFsN0VMVllWTDZNcyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.7CKbh77NicbCg3AyaqImANjX98w1-GdRXCMlkkvSw6A', 1, '2025-07-14 10:35:09', '2025-07-10 06:35:09', '2025-07-10 06:35:09'),
(133, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTM5MTk4LCJleHAiOjE3NTIzNTUxOTgsIm5iZiI6MTc1MjEzOTE5OCwianRpIjoiMEZLZ3RsSzlhaFJTNzJRWCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.zQvjnTPxFA9PBhucmX11WJzXWds6kfbxNsuLpk6SXy4', 0, '2025-07-14 13:19:58', '2025-07-10 09:19:58', '2025-07-10 09:20:24'),
(134, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTM5MjcyLCJleHAiOjE3NTIzNTUyNzIsIm5iZiI6MTc1MjEzOTI3MiwianRpIjoiclFObUoydUttS01FOGZOMyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.VyFxCQ6AyyhbociV4JiHfKCYbDJW_REJJIM_yaw5MaY', 0, '2025-07-14 13:21:12', '2025-07-10 09:21:12', '2025-07-10 09:21:24'),
(135, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTM5Mjg4LCJleHAiOjE3NTIzNTUyODgsIm5iZiI6MTc1MjEzOTI4OCwianRpIjoiaWMxU0tCNDl1ZXV5TExSeiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.1Wlt8kLg9-i0IVjBGOv_c4NlcQpiiCzRaudjz0nyV1Y', 0, '2025-07-14 13:21:28', '2025-07-10 09:21:28', '2025-07-10 09:21:49'),
(136, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTM5NTc0LCJleHAiOjE3NTIzNTU1NzQsIm5iZiI6MTc1MjEzOTU3NCwianRpIjoiWE5VZzBZNks0dmNWYk9MWSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.udxPBdQngG7k-az4FhNLi3j2HzpoHEPQ5lUYJ0cZ_Io', 0, '2025-07-14 13:26:14', '2025-07-10 09:26:14', '2025-07-10 09:28:50'),
(137, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTM5OTkwLCJleHAiOjE3NTIzNTU5OTAsIm5iZiI6MTc1MjEzOTk5MCwianRpIjoiU0JadDY5M1FyZTdUM1FKUCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.c0P_Z2H8wmsD5Tum41GpsWCAT9OREmBPS6XdrixR7Zw', 0, '2025-07-14 13:33:10', '2025-07-10 09:33:10', '2025-07-10 09:33:26'),
(138, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQwMTQzLCJleHAiOjE3NTIzNTYxNDMsIm5iZiI6MTc1MjE0MDE0MywianRpIjoibG9MR2NWMzRqWEdzc2NMVSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.xiNeuLW23fPGFhuXt5i2_5gtV8J4G-2SoxiBtcAc1Ho', 0, '2025-07-14 13:35:43', '2025-07-10 09:35:43', '2025-07-10 09:36:09'),
(139, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQwNDc2LCJleHAiOjE3NTIzNTY0NzYsIm5iZiI6MTc1MjE0MDQ3NiwianRpIjoiNjBsUmlzSjk4OVVWVWgzUSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.TTMLhY_yue6RukuD47C7qcclBeTG5E4mrDDhjtFjBx4', 0, '2025-07-14 13:41:16', '2025-07-10 09:41:16', '2025-07-10 09:41:47'),
(140, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQwNjI0LCJleHAiOjE3NTIzNTY2MjQsIm5iZiI6MTc1MjE0MDYyNCwianRpIjoiSGt4S1dnMTZOc1pZd3VtdSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.kpQoMKyCBzjPRwgdYsCvxmxUCkbzMdMRqF1tWMqWvM0', 0, '2025-07-14 13:43:44', '2025-07-10 09:43:44', '2025-07-10 09:44:04'),
(141, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQwNzI1LCJleHAiOjE3NTIzNTY3MjUsIm5iZiI6MTc1MjE0MDcyNSwianRpIjoiMU5uOHhyMUUyY3ljR0ZSRCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Ap9JuGnfpbRG6dhJFdo6Yfb-OxPzL1m-jGDsQaWzws8', 0, '2025-07-14 13:45:25', '2025-07-10 09:45:25', '2025-07-10 09:52:18'),
(142, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxMzg1LCJleHAiOjE3NTIzNTczODUsIm5iZiI6MTc1MjE0MTM4NSwianRpIjoiWk9INnBuM0xvZWpSSGlqYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.YPJ4qb_8sZEqkFk-D6-BgZhAEt59jBlM7jtbpm7bEBg', 0, '2025-07-14 13:56:25', '2025-07-10 09:56:25', '2025-07-10 09:56:45'),
(143, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNjE2LCJleHAiOjE3NTIzNTc2MTYsIm5iZiI6MTc1MjE0MTYxNiwianRpIjoiWG1DcjRiTGpldDBaSExEMSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.goa5wTvdMqGUGh8fv7e449XMPIqpvHuyNdBwm2t828c', 0, '2025-07-14 14:00:16', '2025-07-10 10:00:16', '2025-07-10 10:00:28'),
(144, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNjM5LCJleHAiOjE3NTIzNTc2MzksIm5iZiI6MTc1MjE0MTYzOSwianRpIjoiSjlBSW5BNUp2eGZxdk5wSiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.hSfNx9CP5EQVtDuDRCq7J4Potni7vBzW-fuJK6xcbck', 0, '2025-07-14 14:00:39', '2025-07-10 10:00:39', '2025-07-10 10:00:58'),
(145, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNjYyLCJleHAiOjE3NTIzNTc2NjIsIm5iZiI6MTc1MjE0MTY2MiwianRpIjoiQm1uNnZ0TDVVemkxTnR2byIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.maBHvEZj-w-qT5yiZAt27muRdSjdDrdZSlvwTTBddUc', 0, '2025-07-14 14:01:02', '2025-07-10 10:01:02', '2025-07-10 10:01:17'),
(146, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNjgxLCJleHAiOjE3NTIzNTc2ODEsIm5iZiI6MTc1MjE0MTY4MSwianRpIjoiWjdHbHlZTlFZS3hhU1VKVyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.2QVVFhiZ94cdLjP3OiN9j3kA2OeTGiBNzg0ke4dwdDI', 0, '2025-07-14 14:01:21', '2025-07-10 10:01:21', '2025-07-10 10:01:35'),
(147, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNjk4LCJleHAiOjE3NTIzNTc2OTgsIm5iZiI6MTc1MjE0MTY5OCwianRpIjoibllzNjFzWk1JZ3dGS0ZWViIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.41NxK1fjVORuO26p9hE3yEg7LyVZpJxb4WHW0GTWkjo', 0, '2025-07-14 14:01:38', '2025-07-10 10:01:38', '2025-07-10 10:01:50'),
(148, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQxNzAzLCJleHAiOjE3NTIzNTc3MDMsIm5iZiI6MTc1MjE0MTcwMywianRpIjoiS1pjQllTekNRajgyYlhObCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.WwaHIb1m-PqwOTW2AyxRfmbJQZpVGi-57Xc3-NDNW28', 1, '2025-07-14 14:01:43', '2025-07-10 10:01:43', '2025-07-10 10:01:43'),
(149, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQyMTUxLCJleHAiOjE3NTIzNTgxNTEsIm5iZiI6MTc1MjE0MjE1MSwianRpIjoibkZkYlQ1UWR1ZEZMOE5EMCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.INUQMowIfb6Y99BXuO-FpCwBXpJ-c9Jji5to_znQZrA', 0, '2025-07-14 14:09:11', '2025-07-10 10:09:11', '2025-07-10 10:09:35'),
(150, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQyNDAyLCJleHAiOjE3NTIzNTg0MDIsIm5iZiI6MTc1MjE0MjQwMiwianRpIjoiZzVyb1VEQUxmeTBGWkh6YiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.8pxJ7AY4l8m6DRZe-CSFlMpzfIOswB7Uc9XoSvh0NJc', 0, '2025-07-14 14:13:22', '2025-07-10 10:13:22', '2025-07-10 10:14:51'),
(151, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQyNjk5LCJleHAiOjE3NTIzNTg2OTksIm5iZiI6MTc1MjE0MjY5OSwianRpIjoiZ3h6NnhXajI2TTk2OHBUYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ebANz2L-3P7Yt7YTbUjLyNtuFmdNlA9rYsSxqtlbyos', 0, '2025-07-14 14:18:19', '2025-07-10 10:18:19', '2025-07-10 11:06:34'),
(152, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ1NjU0LCJleHAiOjE3NTIzNjE2NTQsIm5iZiI6MTc1MjE0NTY1NCwianRpIjoiY21QV2JtdXI1NVM5NFA1VSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.ZNOqY57cruFPab5ShIVEAD5SARSHsxPl_4QPa8WJyIA', 1, '2025-07-14 15:07:34', '2025-07-10 11:07:34', '2025-07-10 11:07:34'),
(153, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ2MzkwLCJleHAiOjE3NTIzNjIzOTAsIm5iZiI6MTc1MjE0NjM5MCwianRpIjoiVEhJVENCTGhUdENvY2I4WCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.E89gePZsQ4toNcxuTcx0ESUlyQyz1-1C0kS69WqewEw', 1, '2025-07-14 15:19:50', '2025-07-10 11:19:50', '2025-07-10 11:19:50'),
(154, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ2NTAwLCJleHAiOjE3NTIzNjI1MDAsIm5iZiI6MTc1MjE0NjUwMCwianRpIjoidEVYSHVMZVhqNno1SzFMWCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9._j37rNsoO3I_on1cqKCwD3BrAv-R91Uy1XPMMNnE7CA', 0, '2025-07-14 15:21:40', '2025-07-10 11:21:40', '2025-07-10 11:52:45'),
(155, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ4NTA0LCJleHAiOjE3NTIzNjQ1MDQsIm5iZiI6MTc1MjE0ODUwNCwianRpIjoiQ0pueXVHY2xOUTZQMW1UTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.C4hzhmiO6Ynir8R_v-gCL2Lm9fEteyOzhfTHEBhFysE', 1, '2025-07-14 15:55:04', '2025-07-10 11:55:04', '2025-07-10 11:55:04'),
(156, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ5MDI5LCJleHAiOjE3NTIzNjUwMjksIm5iZiI6MTc1MjE0OTAyOSwianRpIjoiY05XOWE4eXRzVlhqbFJwRCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.UJKdMma-paenveT8NS--Q0yNS0I5NMYh3H3UnNIL8yc', 1, '2025-07-14 16:03:49', '2025-07-10 12:03:49', '2025-07-10 12:03:49'),
(157, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMTQ5OTgyLCJleHAiOjE3NTIzNjU5ODIsIm5iZiI6MTc1MjE0OTk4MiwianRpIjoiOUVIMmxZYWpOYzdaZXhhMCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.BUAkzfSi66YZATGG3oRHbquk-R-6l_ywm225yiWOLdU', 1, '2025-07-14 16:19:42', '2025-07-10 12:19:42', '2025-07-10 12:19:42'),
(158, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMjEwNzM5LCJleHAiOjE3NTI0MjY3MzksIm5iZiI6MTc1MjIxMDczOSwianRpIjoiQTVCVFpLb1FOTWxmT2JyQyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.IRfVNSBhZXsUbE_5Jim2k9kCoGE1JywlQBYtg7gbW1c', 1, '2025-07-15 09:12:20', '2025-07-11 05:12:20', '2025-07-11 05:12:20'),
(159, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMjEzNzEzLCJleHAiOjE3NTI0Mjk3MTMsIm5iZiI6MTc1MjIxMzcxMywianRpIjoiRlloRnpSNGZwdk1Dbm9yUCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.V92jAnUCInLDvSILPwSAk2tFudjab6vaLVnMzAiPxpI', 1, '2025-07-15 10:01:53', '2025-07-11 06:01:53', '2025-07-11 06:01:53'),
(160, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMjI4MDUwLCJleHAiOjE3NTI0NDQwNTAsIm5iZiI6MTc1MjIyODA1MCwianRpIjoieWw5MFpOR1lLR1lvR21iTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.xM1M1Sf3x86m2xcNJr-kBAXQG3YVe7_o0nIjRJzhExc', 1, '2025-07-15 14:00:50', '2025-07-11 10:00:50', '2025-07-11 10:00:50'),
(161, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyMjk4NDE3LCJleHAiOjE3NTI1MTQ0MTcsIm5iZiI6MTc1MjI5ODQxNywianRpIjoicWc5MWtDU0xxQ21tWlpFaCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.HVrRy9x8otZp8BXfDnshAZ-1wLm_iOLODR57e5jot7s', 1, '2025-07-16 09:33:37', '2025-07-12 05:33:37', '2025-07-12 05:33:37'),
(162, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNDY5MjE1LCJleHAiOjE3NTI2ODUyMTUsIm5iZiI6MTc1MjQ2OTIxNiwianRpIjoicE4xdE9oRmhxZGtUd3N6aSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.CmhkLejDSAW2-_3yTOmB5XYwgQVrLOVwQ9y1JRxyxck', 1, '2025-07-18 09:00:16', '2025-07-14 05:00:16', '2025-07-14 05:00:16'),
(163, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTU3NTk1LCJleHAiOjE3NTI3NzM1OTUsIm5iZiI6MTc1MjU1NzU5NSwianRpIjoiblNYTmZBWjNjMHFmQWNociIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.SlVSlbffSnP2LzSdKzifs0e0N4PjHn-4Q3kn1A1VGaQ', 1, '2025-07-19 09:33:15', '2025-07-15 05:33:15', '2025-07-15 05:33:15'),
(164, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTcwMTkzLCJleHAiOjE3NTI3ODYxOTMsIm5iZiI6MTc1MjU3MDE5MywianRpIjoiWmU3UDNabzNtNVlWVHRvOCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.q_kJJK1_zPfLGsfuwDqSCwXXqZ3Ql9QSyHdpR5iFkX0', 1, '2025-07-19 13:03:13', '2025-07-15 09:03:13', '2025-07-15 09:03:13'),
(165, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTczODA4LCJleHAiOjE3NTI3ODk4MDgsIm5iZiI6MTc1MjU3MzgwOCwianRpIjoiTzRBb0tzWmxUdDQ5SFZqZiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.8qd4CPJ946NV5osIdTOLSYV_PcXCiKjTc2nIcBQh4Aw', 0, '2025-07-19 14:03:28', '2025-07-15 10:03:28', '2025-07-15 12:19:11'),
(166, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTgxOTY0LCJleHAiOjE3NTI3OTc5NjQsIm5iZiI6MTc1MjU4MTk2NCwianRpIjoiOE9pamNIVVptSHNaaEptOSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.wXjboEaC59h1b4C2M3CyDUj0tSIIemV4IJKD0LJ-s54', 1, '2025-07-19 16:19:24', '2025-07-15 12:19:24', '2025-07-15 12:19:24'),
(167, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTgyNjY2LCJleHAiOjE3NTI3OTg2NjYsIm5iZiI6MTc1MjU4MjY2NiwianRpIjoiak03b09sMjlPUXVNRXFDTyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.AqSxlFeFEXIY8I35v9vXIS8ZBLM61IQFW8oQ88gyc20', 1, '2025-07-19 16:31:06', '2025-07-15 12:31:06', '2025-07-15 12:31:06'),
(168, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNTgyNjgzLCJleHAiOjE3NTI3OTg2ODMsIm5iZiI6MTc1MjU4MjY4MywianRpIjoiaDNJQVI0Smk2eE8zZEx3MyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.wDiyW2rfuR5FRjuxKqJH0fhjYkxuZ6bkGL-c5UbXNt4', 1, '2025-07-19 16:31:23', '2025-07-15 12:31:23', '2025-07-15 12:31:23'),
(169, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjQzODg4LCJleHAiOjE3NTI4NTk4ODgsIm5iZiI6MTc1MjY0Mzg4OCwianRpIjoiQzlWVHp3aURMZEoxMGxpRCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.W-EpHTXxayLXsDxFsjy4sltAAxzJ0L5kZi8d8NApGDQ', 0, '2025-07-20 09:31:29', '2025-07-16 05:31:29', '2025-07-16 06:21:03'),
(170, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjQ3MjUxLCJleHAiOjE3NTI4NjMyNTEsIm5iZiI6MTc1MjY0NzI1MSwianRpIjoiOTNtUHFpR2pXUllsRnhURiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Wgs6qzGyjmoEdz_1zt3kduuOGX-Yt58ikbgHz3XDcLg', 1, '2025-07-20 10:27:31', '2025-07-16 06:27:31', '2025-07-16 06:27:31'),
(171, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjYxOTEzLCJleHAiOjE3NTI4Nzc5MTMsIm5iZiI6MTc1MjY2MTkxMywianRpIjoiak5ORTl0dFdZV09qZmQxOSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.5YWB8gtkNJlk_tcGUUYsMMWcJBu6U8scdyPmoGBZDqw', 0, '2025-07-20 14:31:53', '2025-07-16 10:31:53', '2025-07-16 11:59:07'),
(172, 53, 'crew', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3MTU5LCJleHAiOjE3NTI4ODMxNTksIm5iZiI6MTc1MjY2NzE1OSwianRpIjoiZU5zbmdTV0VKR2dtb3A3YyIsInN1YiI6IjUzIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.LiQFUEAxO-qzUY-WfXWxVV8wHPdVxRdu4CHJKWiVDUU', 1, '2025-07-20 15:59:19', '2025-07-16 11:59:19', '2025-07-16 11:59:19'),
(173, 53, 'crew', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3MzQzLCJleHAiOjE3NTI4ODMzNDMsIm5iZiI6MTc1MjY2NzM0MywianRpIjoiT3FjTHZPa2xDZ1FNSnc5TyIsInN1YiI6IjUzIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.7S2ynwswCMubdTWYyadpJjURdZL1-2MAtsJCtKWp-jE', 0, '2025-07-20 16:02:23', '2025-07-16 12:02:23', '2025-07-16 12:03:10'),
(174, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3NDg0LCJleHAiOjE3NTI4ODM0ODQsIm5iZiI6MTc1MjY2NzQ4NCwianRpIjoiNktaa0RmQW55UEp2bDVXTiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.m2zPwO72zPUzGshFbLnvgNfvnn67DASDouNpQGEyZEI', 0, '2025-07-20 16:04:44', '2025-07-16 12:04:44', '2025-07-16 12:05:40'),
(175, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3NTQ1LCJleHAiOjE3NTI4ODM1NDUsIm5iZiI6MTc1MjY2NzU0NSwianRpIjoieTBzOEh3ejVIR29nc0VGayIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.uQbk5f2Nv4nGT6UFHzMxbH62o4j1Ytsg7g_Z7Zm1MpE', 0, '2025-07-20 16:05:45', '2025-07-16 12:05:45', '2025-07-16 12:06:07'),
(176, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3NTcxLCJleHAiOjE3NTI4ODM1NzIsIm5iZiI6MTc1MjY2NzU3MiwianRpIjoiTFJCbVBDMm40b2RDQ2tYTSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.20nnbn42RPmRXtUZEr0GKbCpFPF71MbWSJTdulDjz8g', 0, '2025-07-20 16:06:12', '2025-07-16 12:06:12', '2025-07-16 12:07:11'),
(177, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3NjM3LCJleHAiOjE3NTI4ODM2MzcsIm5iZiI6MTc1MjY2NzYzNywianRpIjoic2pPQnJEMFRDSWJLU3VEbyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.sEtBxnpJaLZ7dV7ReqfdrKPNc7ioK0Z58cYJ_i5xIrY', 0, '2025-07-20 16:07:17', '2025-07-16 12:07:17', '2025-07-16 12:12:48'),
(178, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY3OTcyLCJleHAiOjE3NTI4ODM5NzIsIm5iZiI6MTc1MjY2Nzk3MiwianRpIjoiNmNmQ2xQQWlxWkJMQUprYiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9._9tb2_P6AlyF_uyQJ4Zv5t5yLiwVP6_WGtbCJQZvRQ0', 0, '2025-07-20 16:12:52', '2025-07-16 12:12:52', '2025-07-16 12:13:30'),
(179, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY4MDE1LCJleHAiOjE3NTI4ODQwMTUsIm5iZiI6MTc1MjY2ODAxNSwianRpIjoiUzlSY1BaTm1lbjVGZ0RXNyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Sg14PswhNwZg7h-afi8jYCy31doMB6rf6qXvh7Ujzrg', 0, '2025-07-20 16:13:35', '2025-07-16 12:13:35', '2025-07-16 12:13:56'),
(180, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY4MDQzLCJleHAiOjE3NTI4ODQwNDMsIm5iZiI6MTc1MjY2ODA0MywianRpIjoiZjVjY0h4Ym5UakFkV2xhViIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.86T7VuMHi4eXDAfC6pf2LdGZZgQLh0aaBdviWTg-bVk', 0, '2025-07-20 16:14:03', '2025-07-16 12:14:03', '2025-07-16 12:14:20'),
(181, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY4NzUxLCJleHAiOjE3NTI4ODQ3NTEsIm5iZiI6MTc1MjY2ODc1MSwianRpIjoiMkUyekRYRGQ5MFZDdlBVTCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.QmJTVNObwB2b5RCq84CsAo-TmsOCQc6VV22nIYafxto', 0, '2025-07-20 16:25:51', '2025-07-16 12:25:51', '2025-07-16 12:26:09'),
(182, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY4ODc4LCJleHAiOjE3NTI4ODQ4NzgsIm5iZiI6MTc1MjY2ODg3OCwianRpIjoiMUVIQXZkODFBWUxBVUNISyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.TxGERu5w7d1ISGSyeKOUUukEQDPgp7JegnG7OgUIg3c', 0, '2025-07-20 16:27:58', '2025-07-16 12:27:58', '2025-07-16 12:28:37'),
(183, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY5MDM1LCJleHAiOjE3NTI4ODUwMzUsIm5iZiI6MTc1MjY2OTAzNSwianRpIjoiV2RaTlc1TE1MZVZhdktRdyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9._grCX9MiM3l2teNG683bz7EmH3HjsCjennaW6sPE3QA', 0, '2025-07-20 16:30:35', '2025-07-16 12:30:35', '2025-07-16 12:31:20'),
(184, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY5MTM0LCJleHAiOjE3NTI4ODUxMzQsIm5iZiI6MTc1MjY2OTEzNCwianRpIjoiNjloeE9pSjZVeDVCVnVHSiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.AWZJKtZZ3Qy1ChaiYBIKwAib2u_dZNB895OJxfq8kW4', 0, '2025-07-20 16:32:14', '2025-07-16 12:32:14', '2025-07-16 12:32:33'),
(185, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY5MTU3LCJleHAiOjE3NTI4ODUxNTcsIm5iZiI6MTc1MjY2OTE1NywianRpIjoiU2Z4SHBhZ3NLR2VudmJ0SSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.hMwQk18LJ5YYc8NfmK-EarvWIG-kB0ic9rsmikzVb3s', 0, '2025-07-20 16:32:37', '2025-07-16 12:32:37', '2025-07-16 12:33:33'),
(186, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY5MjIwLCJleHAiOjE3NTI4ODUyMjAsIm5iZiI6MTc1MjY2OTIyMCwianRpIjoiRnNWWXN4cmo2Ykc4NFdqZyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.qRg-A4kNybgN-wLVLzvtWtqvR9mHq5Hc0lMZIyR0-cg', 0, '2025-07-20 16:33:40', '2025-07-16 12:33:40', '2025-07-16 12:37:34'),
(187, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjY5NjkzLCJleHAiOjE3NTI4ODU2OTMsIm5iZiI6MTc1MjY2OTY5MywianRpIjoiRjl2WHNKR1RGbEMwdHhTZyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.anFggtrtz3m3inqLFXqc-1SugtR4az_J0dBLYTVG7HU', 0, '2025-07-20 16:41:33', '2025-07-16 12:41:33', '2025-07-16 12:41:53'),
(188, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjcwMTU3LCJleHAiOjE3NTI4ODYxNTcsIm5iZiI6MTc1MjY3MDE1NywianRpIjoiekd6YVFReWREeGlUeVdDTCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.rF4ma0kLC_Jj-e5NhO5DbFgMiazifZ6ANK4Ff16tW9E', 1, '2025-07-20 16:49:17', '2025-07-16 12:49:17', '2025-07-16 12:49:17'),
(189, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNjcwMTg0LCJleHAiOjE3NTI4ODYxODQsIm5iZiI6MTc1MjY3MDE4NCwianRpIjoidE45OVVqcXJoM1ByUVEzTiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.d-vqj858imfEqB30-tklEr4qXZZG1d4gMG9VV5BdJK4', 1, '2025-07-20 16:49:44', '2025-07-16 12:49:44', '2025-07-16 12:49:44'),
(190, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUyNzI4MzQ0LCJleHAiOjE3NTI5NDQzNDQsIm5iZiI6MTc1MjcyODM0NCwianRpIjoiRXdYTk9Fa2MyMmFSaTZFcCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.PJodj2iGBf1g5R2bjPi4MPXsI0_plRQmQsq-HdrrrCQ', 1, '2025-07-21 08:59:04', '2025-07-17 04:59:04', '2025-07-17 04:59:04'),
(191, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI3NjA1MDAsImV4cCI6MTc1Mjk3NjUwMCwibmJmIjoxNzUyNzYwNTAwLCJqdGkiOiJyTHdzUU1hRmlKYmRCNm9HIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.sBUfrJxT60VL3t7VJX6-LFgu8yAacUEk5ncWMjkf1l4', 1, '2025-07-22 06:25:00', '2025-07-18 02:25:00', '2025-07-18 02:25:00'),
(192, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4MTQyOTUsImV4cCI6MTc1MzAzMDI5NSwibmJmIjoxNzUyODE0Mjk1LCJqdGkiOiJPTUR6SmF3QktDWjJIUFdTIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Yf0Cq7JlBsL_eGK0oEDedrIz2Iw5kytLt_yc76SfRT4', 1, '2025-07-22 21:21:35', '2025-07-18 17:21:35', '2025-07-18 17:21:35'),
(193, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4MTUzMzYsImV4cCI6MTc1MzAzMTMzNiwibmJmIjoxNzUyODE1MzM2LCJqdGkiOiJOTnRlV1NNREFTOFdJV1VjIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.UM05745D2YJ7XySOwX6VGmb2SU0QKPpFVlqrh-Ow7ao', 1, '2025-07-22 21:38:56', '2025-07-18 17:38:56', '2025-07-18 17:38:56'),
(194, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4MTYzODMsImV4cCI6MTc1MzAzMjM4MywibmJmIjoxNzUyODE2MzgzLCJqdGkiOiJpZ1dMc1JrV1p0TUpjNXpOIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.PlipCPuXeVsbznI7BEV1iBNjBnq-qMDbKuXeQnUtS_I', 1, '2025-07-22 21:56:23', '2025-07-18 17:56:23', '2025-07-18 17:56:23'),
(195, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4MjQwMjksImV4cCI6MTc1MzA0MDAyOSwibmJmIjoxNzUyODI0MDI5LCJqdGkiOiI3bmRSSDdyeTRWbDRESFJjIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.3veov-zDLzX9TD5rmXUPWwU8xyCQLgW0w3wHEv05tbU', 0, '2025-07-23 00:03:49', '2025-07-18 20:03:49', '2025-07-18 21:59:23'),
(196, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4Mjk0MjAsImV4cCI6MTc1MzA0NTQyMCwibmJmIjoxNzUyODI5NDIwLCJqdGkiOiJPS29vcExaYkp0OWszY2FyIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.1IO2VXAUx0pkkjRUkAiNDUNR5KDWcpDLZn94EqmxiGA', 1, '2025-07-23 01:33:40', '2025-07-18 21:33:40', '2025-07-18 21:33:40'),
(197, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4MzE4MTksImV4cCI6MTc1MzA0NzgxOSwibmJmIjoxNzUyODMxODE5LCJqdGkiOiJKd0pScmtzV3BURmVvbE8wIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.8zmOwqohNV8ikECEqJJDpRr7RVtXEeaugk-wLpgE3zc', 1, '2025-07-23 02:13:39', '2025-07-18 22:13:39', '2025-07-18 22:13:39'),
(198, 2, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4NDMxMzUsImV4cCI6MTc1MzA1OTEzNSwibmJmIjoxNzUyODQzMTM1LCJqdGkiOiJwSkYxRHNVQjFNRERDTDZIIiwic3ViIjoiMiIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.603x8Cvcfb_fmEEQVERDrL-XrVFaHa5YwaowJRgMjJc', 1, '2025-07-23 05:22:15', '2025-07-19 01:22:15', '2025-07-19 01:22:15'),
(199, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTI4NDMxNTcsImV4cCI6MTc1MzA1OTE1NywibmJmIjoxNzUyODQzMTU3LCJqdGkiOiJ3ekpCYWtHV0VwNnBKZkRlIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.sK_mkccy80WIOag5SgkrqR5GrPDTf0IS5rOGkhInwlE', 1, '2025-07-23 05:22:37', '2025-07-19 01:22:37', '2025-07-19 01:22:37'),
(200, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMDc2OTM0LCJleHAiOjE3NTMyOTI5MzQsIm5iZiI6MTc1MzA3NjkzNCwianRpIjoicW5uZmFmMUV0c29mUmVkSCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.kYhgDV2sa8VG1lthxTZKPhNefa7d5ETbT0W28R1cgYI', 1, '2025-07-25 09:48:54', '2025-07-21 05:48:54', '2025-07-21 05:48:54'),
(201, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMDk3NTE2LCJleHAiOjE3NTMzMTM1MTYsIm5iZiI6MTc1MzA5NzUxNiwianRpIjoic3RCYU9neGxzWmo1VkpEMiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.1iNhvHFOSol-hgCQgk1kMM3pyiGkXGXN5xvee3rwe3c', 0, '2025-07-25 15:31:56', '2025-07-21 11:31:56', '2025-07-21 12:44:20'),
(202, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMTAyMDE3LCJleHAiOjE3NTMzMTgwMTcsIm5iZiI6MTc1MzEwMjAxNywianRpIjoiSXIwVkduNkx2M2VZcVhXUiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.sAC3RCnQDLtiA2dIZ_yYCgJ_0Un8aPXyN6ALbmzJy9I', 1, '2025-07-25 16:46:57', '2025-07-21 12:46:57', '2025-07-21 12:46:57'),
(203, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMTYxNTM5LCJleHAiOjE3NTMzNzc1NDAsIm5iZiI6MTc1MzE2MTU0MCwianRpIjoiS2FoS2x3WHExT0VObzEyNiIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.q7StJIgFFXbqHLWTd7tecBQBk1nd8jBXw6cKzxq0T4c', 1, '2025-07-26 09:19:00', '2025-07-22 05:19:00', '2025-07-22 05:19:00'),
(204, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMTg1NTgwLCJleHAiOjE3NTM0MDE1ODAsIm5iZiI6MTc1MzE4NTU4MCwianRpIjoiUFU5UVpvVmd0VlZrWDZ2ViIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.31uRVe9xu2Gxol7asV0VJ40uftY9cG4tCNgc68gP_lo', 1, '2025-07-26 15:59:40', '2025-07-22 11:59:40', '2025-07-22 11:59:40'),
(205, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMTg3NDQxLCJleHAiOjE3NTM0MDM0NDEsIm5iZiI6MTc1MzE4NzQ0MSwianRpIjoiOHFXUDJwM0g3MmFmeHFHZyIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.n5aZhlKFLK9hkJ1XvAtWIPss8kRoa6TN9KcHQNG4vyk', 1, '2025-07-26 16:30:41', '2025-07-22 12:30:41', '2025-07-22 12:30:41'),
(206, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMjQ4NzQ1LCJleHAiOjE3NTM0NjQ3NDUsIm5iZiI6MTc1MzI0ODc0NSwianRpIjoiSER3bmZxNkZMN2Vacjk2cCIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.olGSJaIsWbOtAdyuRKq4d0o3gwJWmxtOWrAjfedbV3s', 1, '2025-07-27 09:32:26', '2025-07-23 05:32:26', '2025-07-23 05:32:26'),
(207, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L0xhcmF2ZWxQaG90b0NvcnBBUEkvcHVibGljL2FwaS91c2VyL2xvZ2luIiwiaWF0IjoxNzUzMzM0MDQyLCJleHAiOjE3NTM1NTAwNDIsIm5iZiI6MTc1MzMzNDA0MiwianRpIjoiZUZjNEhjUlE4THpSSEFCYSIsInN1YiI6IjEyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Pt2LuPBoz7yvD67Sm_anX09Q4HiYSJCQl9BTPe2UWXQ', 1, '2025-07-28 09:14:02', '2025-07-24 05:14:02', '2025-07-24 05:14:02'),
(208, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTMzMzg5NDIsImV4cCI6MTc1MzU1NDk0MiwibmJmIjoxNzUzMzM4OTQyLCJqdGkiOiI1R21VQTFJRExYV1dhTkZnIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.OVFE_HXCiMvKtogUjaeCHsySIisQCEsGFSf4OWwYgOg', 1, '2025-07-28 23:05:42', '2025-07-24 19:05:42', '2025-07-24 19:05:42'),
(209, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTMzNDMzNDAsImV4cCI6MTc1MzU1OTM0MCwibmJmIjoxNzUzMzQzMzQwLCJqdGkiOiJ6QnZFWDh3RWpZS3NVUFVpIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.hQ5tf8-UwjC3NdGCkpb8Sz39qrqgHigcNZzweBA7So0', 1, '2025-07-29 00:19:00', '2025-07-24 20:19:00', '2025-07-24 20:19:00'),
(210, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTMzNDM0MDIsImV4cCI6MTc1MzU1OTQwMiwibmJmIjoxNzUzMzQzNDAyLCJqdGkiOiJEY2JUUnVwbmFkaXFLNk1iIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.yOqG236rMfkFjdD5AQWcMhpaug3UCJh9pLQ1zA3kSq4', 1, '2025-07-29 00:20:02', '2025-07-24 20:20:02', '2025-07-24 20:20:02'),
(211, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjExMDUsImV4cCI6MTc1MzYzNzEwNSwibmJmIjoxNzUzNDIxMTA1LCJqdGkiOiJFS2pabHhFUUtlZ0RqVVhzIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Ezhb8NCOPciHNsrZKHFmRBWWU9xF7qfDEN-nUjnGD_M', 1, '2025-07-29 21:55:05', '2025-07-25 17:55:05', '2025-07-25 17:55:05'),
(212, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjE0ODgsImV4cCI6MTc1MzYzNzQ4OCwibmJmIjoxNzUzNDIxNDg4LCJqdGkiOiJiVmlhTDJZWGlodG1KRVNzIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.gwTfMixC5cMNcNRsaMuSmWveudnxRUZFaNdzGwgn7ug', 0, '2025-07-29 22:01:28', '2025-07-25 18:01:28', '2025-07-25 18:05:49'),
(213, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjE3NTIsImV4cCI6MTc1MzYzNzc1MiwibmJmIjoxNzUzNDIxNzUyLCJqdGkiOiJSZjNyOHNZRVBiU1RoTlEyIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.0RIJjngawC5N7iytHzi_p3BrCygTZmgK7mJoWWBUenk', 0, '2025-07-29 22:05:52', '2025-07-25 18:05:52', '2025-07-25 22:27:28'),
(214, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjIxNTksImV4cCI6MTc1MzYzODE1OSwibmJmIjoxNzUzNDIyMTU5LCJqdGkiOiI0WmhuS0ZZdzhXZE15bW5OIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.hJHgJ-6Xo2KwQlAGJ-DVEKGsMjStVul4A-xilx3TNeU', 0, '2025-07-29 22:12:39', '2025-07-25 18:12:39', '2025-07-25 18:26:07'),
(215, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjI5NzksImV4cCI6MTc1MzYzODk3OSwibmJmIjoxNzUzNDIyOTc5LCJqdGkiOiJQN1VhcFpkSmFPU0h0VmZTIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.bzDABxtxV7piJGN31cwfHjiM4S7EGT1HwdfRRqCEPkA', 0, '2025-07-29 22:26:19', '2025-07-25 18:26:19', '2025-07-25 18:42:25'),
(216, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjM2OTYsImV4cCI6MTc1MzYzOTY5NiwibmJmIjoxNzUzNDIzNjk2LCJqdGkiOiI1eGV1a05mUXYyVDY3MkRvIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.nu8ADtUw8GsSYOwOHTMlNzuDe5MIpBz0l7_qxxzZMTQ', 1, '2025-07-29 22:38:16', '2025-07-25 18:38:16', '2025-07-25 18:38:16'),
(217, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjM3MzIsImV4cCI6MTc1MzYzOTczMiwibmJmIjoxNzUzNDIzNzMyLCJqdGkiOiJJQ3hnUE5jRW0ycVVheFlGIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.D7rnl2WQK0fmNY4x4D9GhJff7O8ujPUo371BtVs_1o4', 1, '2025-07-29 22:38:52', '2025-07-25 18:38:52', '2025-07-25 18:38:52'),
(218, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjM3NTcsImV4cCI6MTc1MzYzOTc1NywibmJmIjoxNzUzNDIzNzU3LCJqdGkiOiJHdXMxekgydDdqdmVqMXhLIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.iRGdgUl5rlTKvrHKwGxVV3SBhyFc5XlxdHP0Kqm_2mg', 1, '2025-07-29 22:39:17', '2025-07-25 18:39:17', '2025-07-25 18:39:17'),
(219, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjM5MDYsImV4cCI6MTc1MzYzOTkwNiwibmJmIjoxNzUzNDIzOTA2LCJqdGkiOiJ3VXZ4d0ZhS0c4MTRQUFhkIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.fqOP3eq87b0QgQlvasDZ52SQBgpiOvpJyMqcKJ8C_30', 1, '2025-07-29 22:41:46', '2025-07-25 18:41:46', '2025-07-25 18:41:46'),
(220, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjM5NTcsImV4cCI6MTc1MzYzOTk1NywibmJmIjoxNzUzNDIzOTU3LCJqdGkiOiJsOHIyN2YzMHFXbkpiSkFCIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.V85wYA3fFn2ovNQVGci-s4ZvWvPSfOa6sZ4AkTJL724', 0, '2025-07-29 22:42:37', '2025-07-25 18:42:37', '2025-07-25 21:46:52'),
(221, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MjcwMDEsImV4cCI6MTc1MzY0MzAwMSwibmJmIjoxNzUzNDI3MDAxLCJqdGkiOiJTWENSSUREVDYzbm5TMjFvIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.YV6eQIYcN3yJMOPtbGEqIsUSEnc-5qVnfBAycsgF3OU', 1, '2025-07-29 23:33:21', '2025-07-25 19:33:21', '2025-07-25 19:33:21'),
(222, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzAwOTksImV4cCI6MTc1MzY0NjA5OSwibmJmIjoxNzUzNDMwMDk5LCJqdGkiOiJyaGlibEhyQ2VWaG8xRUNwIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.r_E04kYPEWF37qhiYTw8lBw01DZBvcc6RqYAmK8BoCw', 0, '2025-07-30 00:24:59', '2025-07-25 20:24:59', '2025-07-25 21:36:16'),
(223, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzQzODYsImV4cCI6MTc1MzY1MDM4NiwibmJmIjoxNzUzNDM0Mzg2LCJqdGkiOiJZQzRHVnVBeGU4RVZ6REdLIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.chGZCm55uJdQuc-LtlC2ZwvNQp-bUh1JE1kncpHwKPQ', 1, '2025-07-30 01:36:26', '2025-07-25 21:36:26', '2025-07-25 21:36:26'),
(224, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzUwMTksImV4cCI6MTc1MzY1MTAxOSwibmJmIjoxNzUzNDM1MDE5LCJqdGkiOiJEYlNiNnMwUnFOMG5uME92Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.vmvVOVzcMmE971p8UhCIiE86KoRrxrc_daNSXBi0jT8', 0, '2025-07-30 01:46:59', '2025-07-25 21:46:59', '2025-07-25 21:48:33'),
(225, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzUxMzcsImV4cCI6MTc1MzY1MTEzNywibmJmIjoxNzUzNDM1MTM3LCJqdGkiOiIwWVg4M1R0N05ad3RpdUwwIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.RN-7W5Z7WyO2O8NDdGAVnMUKvCyFXjr8_II6qV2xObo', 1, '2025-07-30 01:48:57', '2025-07-25 21:48:57', '2025-07-25 21:48:57');
INSERT INTO `jwt_tokens` (`id`, `user_id`, `user_role`, `token`, `is_valid`, `expires_at`, `created_at`, `updated_at`) VALUES
(226, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzUzMTMsImV4cCI6MTc1MzY1MTMxMywibmJmIjoxNzUzNDM1MzEzLCJqdGkiOiJObmhBNmk1QWpsRzNBTllXIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.PyHVg2dIp8vxcc9tl8z5pg7iaFB1PfhTBI3LM6tQ97w', 1, '2025-07-30 01:51:53', '2025-07-25 21:51:53', '2025-07-25 21:51:53'),
(227, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0MzU1ODAsImV4cCI6MTc1MzY1MTU4MCwibmJmIjoxNzUzNDM1NTgwLCJqdGkiOiJUOVZESTRralBtcUR3N2RuIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.reFG46mm7Y4P2VJdc1bSCAAXg4BfNaiDVstk2pDGK-k', 1, '2025-07-30 01:56:20', '2025-07-25 21:56:20', '2025-07-25 21:56:20'),
(228, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0Mzc0NjIsImV4cCI6MTc1MzY1MzQ2MiwibmJmIjoxNzUzNDM3NDYyLCJqdGkiOiJEdVZvdGRoNUhIZ3RNOTBCIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.4YLlsBGiQcnz7WZi7E-GDqcTXah-pqSbUqtLtbhnDWg', 1, '2025-07-30 02:27:42', '2025-07-25 22:27:42', '2025-07-25 22:27:42'),
(229, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0NDkxNzMsImV4cCI6MTc1MzY2NTE3MywibmJmIjoxNzUzNDQ5MTczLCJqdGkiOiJyZVZEcVNiU0FqSE9OZVN5Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.R-0qBVWfhW_7mWj3BfChpUjua6BZLS-ijhdhig6ucDQ', 1, '2025-07-30 05:42:53', '2025-07-26 01:42:53', '2025-07-26 01:42:53'),
(230, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM0NTMyNzQsImV4cCI6MTc1MzY2OTI3NCwibmJmIjoxNzUzNDUzMjc0LCJqdGkiOiJFa21URW9mOGR4TG93eG1hIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.lTtYkyuUy76BrZS7W-6VCjeLSFYVVAoSNwHxbuNLlBE', 1, '2025-07-30 06:51:14', '2025-07-26 02:51:14', '2025-07-26 02:51:14'),
(231, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM1MDkzNTksImV4cCI6MTc1MzcyNTM1OSwibmJmIjoxNzUzNTA5MzU5LCJqdGkiOiJONGRsajZGS25SYUFFVXdTIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.-zvtw4qXfIbo2nJUwGjVsW6sTB75uOOOVxxDPRR9gs0', 1, '2025-07-30 22:25:59', '2025-07-26 18:25:59', '2025-07-26 18:25:59'),
(232, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM1MTIyMTUsImV4cCI6MTc1MzcyODIxNSwibmJmIjoxNzUzNTEyMjE1LCJqdGkiOiJwZXVIUGN5anZ1ZmZJMmZaIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.fhVm0mznyairFZ9_1vpuQOdOkhnOa33aZXZ26A5z2EM', 1, '2025-07-30 23:13:35', '2025-07-26 19:13:35', '2025-07-26 19:13:35'),
(233, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2ODI0NDEsImV4cCI6MTc1Mzg5ODQ0MSwibmJmIjoxNzUzNjgyNDQxLCJqdGkiOiIwZjNMbkVCUU04dVhhR0pMIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.4m3EtCUDdnX1RRNJ8YbrRmSLZ7jQYVo9Cr1syloUvHg', 1, '2025-08-01 22:30:41', '2025-07-28 18:30:41', '2025-07-28 18:30:41'),
(234, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2ODQ3MjIsImV4cCI6MTc1MzkwMDcyMiwibmJmIjoxNzUzNjg0NzIyLCJqdGkiOiJLWnVLTTJ2S2l2TEJsdVJuIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.BbG7Wo_ehgp42watCp1fTkk7yn0ev4IfPFVPTJGZS5s', 1, '2025-08-01 23:08:42', '2025-07-28 19:08:42', '2025-07-28 19:08:42'),
(235, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2OTUyNzcsImV4cCI6MTc1MzkxMTI3NywibmJmIjoxNzUzNjk1Mjc3LCJqdGkiOiJDcnljZWxRRTNuSjBqcUpVIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Cp3l0lADCUXW7m_tdd82xCeJNuLUMks4vij_ciwO7ms', 0, '2025-08-02 02:04:37', '2025-07-28 22:04:37', '2025-07-28 22:48:22'),
(236, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2OTYzMDgsImV4cCI6MTc1MzkxMjMwOCwibmJmIjoxNzUzNjk2MzA4LCJqdGkiOiJaUmJvYjRDTFRDczk1RkViIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Ov-VMkVEGnowPZAphohaR9cCy7zQxYZSxgKgj9zJeOA', 1, '2025-08-02 02:21:48', '2025-07-28 22:21:48', '2025-07-28 22:21:48'),
(237, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2OTc5NzEsImV4cCI6MTc1MzkxMzk3MSwibmJmIjoxNzUzNjk3OTcxLCJqdGkiOiJ3U1lNRHNRSHRIUGJWTkY3Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.pv6L7KNWTJX6dKW4_2jII8OJIKn90MkEBHPVHxTjOZk', 0, '2025-08-02 02:49:31', '2025-07-28 22:49:31', '2025-07-28 23:25:10'),
(238, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM2OTkyODksImV4cCI6MTc1MzkxNTI4OSwibmJmIjoxNzUzNjk5Mjg5LCJqdGkiOiJvazN0andvSm5neGVwSnlGIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.3BKoPRQaoHRLRt3aRWxXJIe0rfYJFjHZ6qz-imiNikU', 1, '2025-08-02 03:11:29', '2025-07-28 23:11:29', '2025-07-28 23:11:29'),
(239, 59, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3MDAxNDEsImV4cCI6MTc1MzkxNjE0MSwibmJmIjoxNzUzNzAwMTQxLCJqdGkiOiJnT0ppYmcyRktWV3JNcFA2Iiwic3ViIjoiNTkiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.DjQW8K1qTHwYyVOErNX69_inUzQ49bcXQaYK5w0K9bk', 0, '2025-08-02 03:25:41', '2025-07-28 23:25:41', '2025-07-29 00:35:03'),
(240, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3MDA2MTUsImV4cCI6MTc1MzkxNjYxNSwibmJmIjoxNzUzNzAwNjE1LCJqdGkiOiJJZVBHRVc2TlVsc1htVUZqIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.gdJeEC_e5WyA_ngmoAHxM5TTZYo8k6tgAXwuBoPYgdA', 1, '2025-08-02 03:33:35', '2025-07-28 23:33:35', '2025-07-28 23:33:35'),
(241, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3NjYwNzUsImV4cCI6MTc1Mzk4MjA3NSwibmJmIjoxNzUzNzY2MDc1LCJqdGkiOiJ4emNIbW53OG1GRDJwd2ZqIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.oeEdtGQdMQYARJewIbXRjND_vfSV7DdF_T-k9JHL6R4', 1, '2025-08-02 21:44:35', '2025-07-29 17:44:35', '2025-07-29 17:44:35'),
(242, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3NjYwODMsImV4cCI6MTc1Mzk4MjA4MywibmJmIjoxNzUzNzY2MDgzLCJqdGkiOiI2Vks2VG5YWWhpVnUwRWl6Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.yIL33RQ2I6NIfeverHfj2ABtXekvxRHGnSqWH6o8JoM', 1, '2025-08-02 21:44:43', '2025-07-29 17:44:43', '2025-07-29 17:44:43'),
(243, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3NjYzMzQsImV4cCI6MTc1Mzk4MjMzNCwibmJmIjoxNzUzNzY2MzM0LCJqdGkiOiJLM2twSXRZV0hFdW5UeEM4Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.32GgK6uqI17qV5vTGdoNqtLT5OlCjb7iPdg8kxc7xUY', 1, '2025-08-02 21:48:54', '2025-07-29 17:48:54', '2025-07-29 17:48:54'),
(244, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3Njg4NDcsImV4cCI6MTc1Mzk4NDg0NywibmJmIjoxNzUzNzY4ODQ3LCJqdGkiOiJDYmdaWnpSVGVJS3ExN2hGIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.-FWiuWCTd2UoNB7al9OXNs6EiEVvLBIz28MDQ8ybQwc', 1, '2025-08-02 22:30:47', '2025-07-29 18:30:47', '2025-07-29 18:30:47'),
(245, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3NzYwODIsImV4cCI6MTc1Mzk5MjA4MiwibmJmIjoxNzUzNzc2MDgyLCJqdGkiOiJGRmxobWo4aGtPVGhvU0tHIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.TiCR3XE6uKNKVTrmUPns-6Lao4BFHC1qAtMeexxkASM', 1, '2025-08-03 00:31:22', '2025-07-29 20:31:22', '2025-07-29 20:31:22'),
(246, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3ODMyOTIsImV4cCI6MTc1Mzk5OTI5MiwibmJmIjoxNzUzNzgzMjkyLCJqdGkiOiJ1Wm5aRnRQb1hLQ3ZqeG9WIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.5A19J510YGojsfff6ZSUNZAACVRjvihZS2CsdmJFfNs', 1, '2025-08-03 02:31:32', '2025-07-29 22:31:32', '2025-07-29 22:31:32'),
(247, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3ODY2ODEsImV4cCI6MTc1NDAwMjY4MSwibmJmIjoxNzUzNzg2NjgxLCJqdGkiOiJ6UmNIZm9QUVFyRHBIcWs2Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.gLmtthPBZOAFuvv95n7uToH59v2SFHq37XPgo2WH-98', 1, '2025-08-03 03:28:01', '2025-07-29 23:28:01', '2025-07-29 23:28:01'),
(248, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM3ODg5NTcsImV4cCI6MTc1NDAwNDk1NywibmJmIjoxNzUzNzg4OTU3LCJqdGkiOiJlMENSb2s2eHQ2MWltQVN6Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.yRhE0kqZEVKEyqjRl-wivy8IS429YhchLJOUYzLsHs0', 1, '2025-08-03 04:05:58', '2025-07-30 00:05:58', '2025-07-30 00:05:58'),
(249, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM4NzQ5MTMsImV4cCI6MTc1NDA5MDkxMywibmJmIjoxNzUzODc0OTEzLCJqdGkiOiJ5UTdlVlQxbFhqSlVNRUF3Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Pch_0GNrdXxsaccCwQhwKeNsBOoxDsL18NUWzEtJYCQ', 1, '2025-08-04 03:58:33', '2025-07-30 23:58:33', '2025-07-30 23:58:33'),
(250, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM4NzUxMjksImV4cCI6MTc1NDA5MTEyOSwibmJmIjoxNzUzODc1MTI5LCJqdGkiOiJIdGVYRXhWRnZta1hQcDBjIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.DNGWjZ6q6PU9INlVREJYAu15Q0hLYLPclinPb1tLRPo', 0, '2025-08-04 04:02:09', '2025-07-31 00:02:09', '2025-07-31 00:27:18'),
(251, 60, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM4NzY2NzAsImV4cCI6MTc1NDA5MjY3MCwibmJmIjoxNzUzODc2NjcwLCJqdGkiOiJqZHJyMTRYd2hmcDNMcWlDIiwic3ViIjoiNjAiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.thF0TsEt5OprLWcXrHBXn4vxlXTiy3ybG3CT-izyOdY', 1, '2025-08-04 04:27:50', '2025-07-31 00:27:50', '2025-07-31 00:27:50'),
(252, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM4ODA1NDIsImV4cCI6MTc1NDA5NjU0MiwibmJmIjoxNzUzODgwNTQyLCJqdGkiOiJZMnNsQm0xeFZQRDVZdno2Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.DwfUrwKBXI0F8V4FsuOrsJ4DQFkM6tBpfgasb_zbLVE', 1, '2025-08-04 05:32:22', '2025-07-31 01:32:22', '2025-07-31 01:32:22'),
(253, 59, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM5MzU4MDYsImV4cCI6MTc1NDE1MTgwNiwibmJmIjoxNzUzOTM1ODA2LCJqdGkiOiIxMkRlOWk2ZzB1azFjOVJRIiwic3ViIjoiNTkiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0._H5folVVotqvRl4SD-wuuLrHzwMWUl0ewFsCh1RUbvU', 1, '2025-08-04 20:53:26', '2025-07-31 16:53:26', '2025-07-31 16:53:26'),
(254, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM5NDY3OTgsImV4cCI6MTc1NDE2Mjc5OCwibmJmIjoxNzUzOTQ2Nzk4LCJqdGkiOiJwOTdvd2ticmQ5bVR3RzJ5Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.-gRlrmmzTxtYplj6i3pjozp3G4QRPonjR2tlMi8sy2E', 1, '2025-08-04 23:56:38', '2025-07-31 19:56:38', '2025-07-31 19:56:38'),
(255, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM5NDc4MDIsImV4cCI6MTc1NDE2MzgwMiwibmJmIjoxNzUzOTQ3ODAyLCJqdGkiOiJ1bEIxOGhMU1VHbU1XeDA2Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.dut5Nn-v9Q2A-JoZonEpc68lA2GxGAEGRjPQFR1v1b4', 1, '2025-08-05 00:13:22', '2025-07-31 20:13:22', '2025-07-31 20:13:22'),
(256, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTM5NTk4NjksImV4cCI6MTc1NDE3NTg2OSwibmJmIjoxNzUzOTU5ODY5LCJqdGkiOiJxUm4yZnBkaU9hSzZGZDlPIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.uFCphliY3wdE6NQJUmZ7GCSvmAorIZLkE9vK7pTc9hc', 1, '2025-08-05 03:34:29', '2025-07-31 23:34:29', '2025-07-31 23:34:29'),
(257, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyODcyMjksImV4cCI6MTc1NDUwMzIyOSwibmJmIjoxNzU0Mjg3MjI5LCJqdGkiOiJZSG1NVDhsa000YmxLR0pOIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.1JQP_LGT7uMgqBpL_uJ_DIwN94k0hRnt3-Z02m4i244', 1, '2025-08-08 22:30:29', '2025-08-04 18:30:29', '2025-08-04 18:30:29'),
(258, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyODgyMzgsImV4cCI6MTc1NDUwNDIzOCwibmJmIjoxNzU0Mjg4MjM4LCJqdGkiOiJ6ekExblZRR1l6QlFWcHVZIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.RwP67p1gtNsi1txdmdd6OYAJoQ73KNbsh79uyu40_18', 0, '2025-08-08 22:47:18', '2025-08-04 18:47:18', '2025-08-04 19:21:43'),
(259, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyODkzOTksImV4cCI6MTc1NDUwNTM5OSwibmJmIjoxNzU0Mjg5Mzk5LCJqdGkiOiI5c0V3WXFBdkU0Y3ZZUXZwIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.-CC7SVjWkT2YSU-c0tCSzKxk9KMVG2eUYCGpX5xgEZA', 1, '2025-08-08 23:06:39', '2025-08-04 19:06:39', '2025-08-04 19:06:39'),
(260, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyOTAzNDAsImV4cCI6MTc1NDUwNjM0MCwibmJmIjoxNzU0MjkwMzQwLCJqdGkiOiJUNHlQdk9xNDJzYTJQTEhXIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.gi91zfM5etLSdn8_mlOBuDRIQuADLuTEIw5yvhqckqo', 1, '2025-08-08 23:22:20', '2025-08-04 19:22:20', '2025-08-04 19:22:20'),
(261, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyOTIwOTMsImV4cCI6MTc1NDUwODA5MywibmJmIjoxNzU0MjkyMDkzLCJqdGkiOiJvb2k5cUk0Q21qVEhIVmJ1Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.gPJBBSeYC8heoReGqcsWUehjlgY42OIc_j9ks4dw9nE', 1, '2025-08-08 23:51:33', '2025-08-04 19:51:33', '2025-08-04 19:51:33'),
(262, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQyOTM4NDUsImV4cCI6MTc1NDUwOTg0NSwibmJmIjoxNzU0MjkzODQ1LCJqdGkiOiIzbW9SUnpZUFJoaVlRQjI5Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.MYyog_sghhXCl2jbjubgqNiBCDAP6fR2FjfyMUnC9C0', 1, '2025-08-09 00:20:45', '2025-08-04 20:20:45', '2025-08-04 20:20:45'),
(263, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzMDQ1MzcsImV4cCI6MTc1NDUyMDUzNywibmJmIjoxNzU0MzA0NTM3LCJqdGkiOiJkNzZkSUVzbXVYa3htYm9sIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.mwb32w1OoJgDtmpgOpSm7FKF9TvU7MiQ-Ab74pcyyl4', 1, '2025-08-09 03:18:57', '2025-08-04 23:18:57', '2025-08-04 23:18:57'),
(264, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzMDczNjMsImV4cCI6MTc1NDUyMzM2MywibmJmIjoxNzU0MzA3MzYzLCJqdGkiOiJ5RTA3RGNDRDdreXJwc25XIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.E6ynzs2cbZrUdddNKhR3W2QygXRlQhazKvSG2ro6Q68', 1, '2025-08-09 04:06:03', '2025-08-05 00:06:03', '2025-08-05 00:06:03'),
(265, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzNzA3MTQsImV4cCI6MTc1NDU4NjcxNCwibmJmIjoxNzU0MzcwNzE0LCJqdGkiOiJUYjlNNTJGRmowejRnOERSIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.8L4aRUj9O_lH_lj2qPoZqeQpfZpIbxPFLHdB2VY6cFU', 1, '2025-08-09 21:41:54', '2025-08-05 17:41:54', '2025-08-05 17:41:54'),
(266, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzNzMwOTAsImV4cCI6MTc1NDU4OTA5MCwibmJmIjoxNzU0MzczMDkwLCJqdGkiOiJ4dUkyTmxJNEJJSXF2UGlkIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.OeSzSNAwsscqrLhP_nzjPZJQdv9SLlCQUHAk50RYtVI', 1, '2025-08-09 22:21:30', '2025-08-05 18:21:30', '2025-08-05 18:21:30'),
(267, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzNzMxNTgsImV4cCI6MTc1NDU4OTE1OCwibmJmIjoxNzU0MzczMTU4LCJqdGkiOiI1NGpxU0hzWmwxM2ZFTDRVIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Ua92eKriDMk9F3uJf2uYXlBZ9Kl8wOTYW0zrSkjojCw', 1, '2025-08-09 22:22:38', '2025-08-05 18:22:38', '2025-08-05 18:22:38'),
(268, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzNzU1NTcsImV4cCI6MTc1NDU5MTU1NywibmJmIjoxNzU0Mzc1NTU3LCJqdGkiOiJ5Tkk2UTlDWnVWVWdCalJjIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.SGGMaCBBp_RkM6S3DIzK41X282p-SaJrCgAT2cN6LqQ', 1, '2025-08-09 23:02:37', '2025-08-05 19:02:37', '2025-08-05 19:02:37'),
(269, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzNzcxOTcsImV4cCI6MTc1NDU5MzE5NywibmJmIjoxNzU0Mzc3MTk3LCJqdGkiOiJFU1dOYktLR0xwZTdaZkswIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.0GlyC1nUUC2ZkYJrh3A51nOnC3NHbORjbHPH4eXSEHI', 1, '2025-08-09 23:29:57', '2025-08-05 19:29:57', '2025-08-05 19:29:57'),
(270, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzODcyNzQsImV4cCI6MTc1NDYwMzI3NCwibmJmIjoxNzU0Mzg3Mjc0LCJqdGkiOiJUOHRIWjNCdmVia09wUHZ2Iiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.IxjXJ9w905bqoTz7LSHMyQJI345IDqbaiRNJ2OUWfUA', 0, '2025-08-10 02:17:54', '2025-08-05 22:17:54', '2025-08-05 22:49:56'),
(271, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzODkyMzgsImV4cCI6MTc1NDYwNTIzOCwibmJmIjoxNzU0Mzg5MjM4LCJqdGkiOiJlYWxUNWNwalp1TTV1TVVCIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Gk0Q1zgFapZjszS66LGzAvbPXfo4rCFp76QY6-VpwWc', 1, '2025-08-10 02:50:38', '2025-08-05 22:50:38', '2025-08-05 22:50:38'),
(272, 62, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzOTE1ODEsImV4cCI6MTc1NDYwNzU4MSwibmJmIjoxNzU0MzkxNTgxLCJqdGkiOiJhcVVKOG9Ld0p1eXd3Y2ZGIiwic3ViIjoiNjIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.m5M2HAY01h8ph1JFT_JntDUG66cBLW5xZSX61bGihxQ', 1, '2025-08-10 03:29:41', '2025-08-05 23:29:41', '2025-08-05 23:29:41'),
(273, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzOTIwNjIsImV4cCI6MTc1NDYwODA2MiwibmJmIjoxNzU0MzkyMDYyLCJqdGkiOiI4ZHFscnBTOFFkR2czWmREIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.k-U9RioMsM1lZu-0y75iNQ5ok-DETJ94uvQ5QvND1rQ', 1, '2025-08-10 03:37:42', '2025-08-05 23:37:42', '2025-08-05 23:37:42'),
(274, 62, 'user', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzOTI1NjEsImV4cCI6MTc1NDYwODU2MSwibmJmIjoxNzU0MzkyNTYxLCJqdGkiOiJxcDJQcWlpV3lMcXpyVEJ1Iiwic3ViIjoiNjIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.5-0FuyurgVSbXG1zNezUhgfqEgkKwLIhEnN9pjULdEM', 1, '2025-08-10 03:46:01', '2025-08-05 23:46:01', '2025-08-05 23:46:01'),
(275, 12, 'admin', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3Bob3RvY29ycGFwaS5pbmRpY29ycC5vcmcvYXBpL3VzZXIvbG9naW4iLCJpYXQiOjE3NTQzOTM1OTAsImV4cCI6MTc1NDYwOTU5MCwibmJmIjoxNzU0MzkzNTkwLCJqdGkiOiJJRnl5VkdicGo2MTR5dWpsIiwic3ViIjoiMTIiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Vp8NFCuT8kMIRzcPskXLo8AoLYC_Gs3l38vA_CnSJBk', 1, '2025-08-10 04:03:10', '2025-08-06 00:03:10', '2025-08-06 00:03:10');

-- --------------------------------------------------------

--
-- Table structure for table `lead_logs`
--

CREATE TABLE `lead_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `leadId` varchar(255) NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email_id` varchar(255) DEFAULT NULL,
  `mobile_no` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `alternate_contact_no` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lead_logs`
--

INSERT INTO `lead_logs` (`id`, `leadId`, `company_id`, `name`, `email_id`, `mobile_no`, `contact_person`, `alternate_contact_no`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '5', '1', 'Kamleshwari', 'kamleshwari@gmail.com', '9898898876', 'Kamleshwari', '7865687348', 1, 12, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:54:38'),
(2, '5', '1', 'Kamleshwari', 'kamleshwari@gmail.com', '9898898876', 'Kamleshwari', '7865687348', 1, 12, 12, NULL, NULL, '2025-07-10 12:57:34', '2025-07-10 12:57:34'),
(3, '5', '1', 'Kamleshwari', 'kamleshwari@gmail.com', '9898898876', 'Kamleshwari', '7865687348', 1, 12, 12, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03'),
(4, '10', '1', 'Kamlesh', NULL, '7589645856', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-11 07:55:24', '2025-07-11 07:55:24'),
(5, '14', '1', 'demo', 'demo@gmail.com', '8657986576', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 22:53:03', '2025-07-18 22:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `master_album_types`
--

CREATE TABLE `master_album_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `size` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '0=inactive,1=active,2=delete',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_album_types`
--

INSERT INTO `master_album_types` (`id`, `company_id`, `name`, `size`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'Photobook', '23cm', 1, 12, NULL, NULL, NULL, '2025-07-09 09:11:28', '2025-07-09 09:11:28'),
(2, '1', 'Photobook - Book Binding', '21cm', 1, 12, 12, NULL, NULL, '2025-07-09 10:04:47', '2025-07-09 10:06:50'),
(3, '1', 'Only Print - 5x7', '5x7', 1, 12, 12, NULL, NULL, '2025-07-09 10:06:00', '2025-07-09 10:07:14'),
(4, '1', 'Customized Album', '54cm', 1, 12, 12, NULL, NULL, '2025-07-09 10:06:22', '2025-07-09 10:07:38'),
(5, '9', '12x36', '23cm', 1, 59, NULL, NULL, NULL, '2009-07-25 09:11:00', '2009-07-25 09:11:00'),
(6, '9', '8x12', '21cm', 1, 59, 0, NULL, NULL, '2009-07-25 10:04:00', '2009-07-25 10:06:00'),
(7, '9', 'Premimum Album Flat Binding', '5x7', 1, 59, 0, NULL, NULL, '2009-07-25 10:06:00', '2009-07-25 10:07:00'),
(8, '9', 'Photobook - Book Binding', '54cm', 1, 59, 0, NULL, NULL, '2009-07-25 10:06:00', '2009-07-25 10:07:00'),
(9, '9', 'Photobook - Flat Binding', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, '9', 'Natraj - 5x7 - 100', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, '9', 'Natraj - 5x7 - 200', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, '9', '14x40', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, '9', 'Only Print - 5x7', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, '9', 'Only Print - 4x6', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, '9', 'Poster', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, '9', 'Customized Album', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, '9', 'Only Print - 12x36', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, '9', '24X36 TRANSLITE PRINT WITH STAND', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, '9', 'Without Album (None)', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, '9', '12x36 High Glossy Paper', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `master_camera_types`
--

CREATE TABLE `master_camera_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_camera_types`
--

INSERT INTO `master_camera_types` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'CANON 6D Mark II', 1, 12, NULL, NULL, NULL, '2025-07-09 09:14:46', '2025-07-09 09:14:46'),
(2, '1', 'CANON  Mark', 1, 12, 12, NULL, NULL, '2025-07-09 10:08:08', '2025-07-25 19:01:00'),
(3, '1', 'CANON 6D', 1, 12, 12, NULL, NULL, '2025-07-19 00:15:56', '2025-07-25 19:01:30');

-- --------------------------------------------------------

--
-- Table structure for table `master_ceremonies`
--

CREATE TABLE `master_ceremonies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_ceremonies`
--

INSERT INTO `master_ceremonies` (`id`, `company_id`, `event_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '1', 'Pre-Wedding', 1, 12, NULL, NULL, NULL, '2025-07-09 09:47:52', '2025-07-09 09:47:52'),
(2, '1', '1', 'Mehandi', 1, 12, NULL, NULL, NULL, '2025-07-09 09:48:52', '2025-07-09 09:48:52'),
(3, '1', '2', 'Birthday Party', 1, 12, NULL, NULL, NULL, '2025-07-09 09:50:22', '2025-07-09 09:50:22'),
(4, '1', '3', 'Haldi', 1, 12, NULL, NULL, NULL, '2025-07-09 09:51:00', '2025-07-09 09:51:00'),
(5, '1', '3', 'Ring Ceremony', 1, 12, NULL, NULL, NULL, '2025-07-09 09:51:47', '2025-07-09 09:51:47'),
(6, '1', '1', 'Haldi', 1, 12, NULL, NULL, NULL, '2025-07-10 12:40:03', '2025-07-10 12:40:03'),
(7, '1', '1', 'Sangeet', 1, 12, NULL, NULL, NULL, '2025-07-10 12:40:10', '2025-07-10 12:40:10'),
(8, '1', '1', 'Reception', 1, 12, NULL, NULL, NULL, '2025-07-10 12:40:20', '2025-07-10 12:40:20'),
(9, '1', '1', 'Marriage', 1, 12, NULL, NULL, NULL, '2025-07-10 12:40:31', '2025-07-10 12:40:31'),
(10, '1', '3', 'Anniversary Shoots', 1, 12, 12, NULL, NULL, '2025-07-19 00:16:12', '2025-07-25 19:03:06'),
(11, '9', '1', 'Sangeet', 1, 59, NULL, NULL, NULL, '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(12, '9', '9', 'Haldi', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(13, '9', '', 'Pre-Wedding', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(14, '9', '9', 'Reception', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(15, '9', '', 'Birthday Party', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(16, '9', '', 'Birthday', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(17, '9', '', 'Anniversary', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(18, '9', '', 'Retirement', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(19, '9', '9', 'Engagement', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(20, '9', '', 'Mehndi + Sangeet', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(21, '9', '', 'Commercial AD', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(22, '9', '', 'Video shooting in five villages, 10-15 minutes, voiceover', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(23, '9', '', 'Lagan Badi ( shoot)', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(24, '9', '9', 'MATKOR', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(25, '9', '9', 'WEDDING', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(26, '9', '9', 'TILAK', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(27, '9', '9', 'GIDARI POOJA', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(28, '9', '9', 'JANEW & FALDAAN', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(29, '9', '9', 'HALDI & MEHANDI', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(30, '9', '9', 'MARWA & MATKOR', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(31, '9', '9', 'MEHANDI & SANGEET', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(32, '9', '10', 'GRIH PRAVESH', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(33, '9', '', 'VIDEO SHOOTING IN 5  VILAGES ( 5-7min)', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00'),
(34, '9', '12', 'PHOTOSHOOT', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:47:00', '2009-07-25 09:47:00');

-- --------------------------------------------------------

--
-- Table structure for table `master_cover_types`
--

CREATE TABLE `master_cover_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_cover_types`
--

INSERT INTO `master_cover_types` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'Hard Cover', 1, 12, NULL, NULL, NULL, '2025-07-09 09:15:26', '2025-07-09 09:15:26'),
(2, '1', 'Silver Matt', 1, 12, 12, NULL, NULL, '2025-07-19 00:16:23', '2025-07-25 19:04:33');

-- --------------------------------------------------------

--
-- Table structure for table `master_crews`
--

CREATE TABLE `master_crews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `crew_id` varchar(20) NOT NULL,
  `crew_name` varchar(100) NOT NULL,
  `crew_phone` varchar(20) NOT NULL,
  `crew_email` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `state` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(50) NOT NULL,
  `crew_skills` varchar(255) DEFAULT NULL,
  `crew_type` varchar(255) DEFAULT NULL,
  `crew_password` varchar(100) NOT NULL,
  `salary` decimal(10,0) DEFAULT NULL,
  `emergency_contact_person` varchar(15) DEFAULT NULL,
  `emergency_phone` varchar(15) DEFAULT NULL,
  `aadhar_no` varchar(15) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `crew_image` varchar(100) NOT NULL,
  `crew_doc` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `creweditor_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_crews`
--

INSERT INTO `master_crews` (`id`, `company_id`, `crew_id`, `crew_name`, `crew_phone`, `crew_email`, `address`, `state`, `city`, `pincode`, `dob`, `gender`, `crew_skills`, `crew_type`, `crew_password`, `salary`, `emergency_contact_person`, `emergency_phone`, `aadhar_no`, `comments`, `crew_image`, `crew_doc`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `creweditor_type`) VALUES
(1, '1', 'CREW1', 'RAJ', '6745687586', 'raj@gmail.com', 'Sector63', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', '2025-06-29', 'Male', '1', 'Freelance', '$2y$12$RtsQocjNUxsHPZvWs2ro7eysjbQeaGHwFxK3N5KbfxEmcExQAUIvm', NULL, NULL, NULL, NULL, NULL, 'crew_images/yFuaDJJVw7wQchD6PPlsbCiheAhLdOzE7n5UAk8m.jpg', 'crew_docs/aYJLUSAgL3T4CzQKcnqQqZt8GEpJpaFDlGER4Oh9.pdf', 1, 12, NULL, NULL, NULL, '2025-07-09 11:58:02', '2025-07-09 11:58:02', 'Both'),
(2, '1', 'CREW2', 'Ravi', '9867598654', 'raviup34@gmail.com', 'Sector 62 G block', 'Chattisgarh', 'Raipur', '492001', '2025-06-30', 'Male', '3', 'Freelance', '$2y$12$uBf/oBbClgi2d7hS7bE2J./oMZYpdiAExmiCrDanRjE0tSGtIfdH6', NULL, NULL, NULL, '674398654396', 'Crew Editor Updated', '/tmp/phps9todD', 'crew_docs/6h8g8TJHZR7eR6McPf8WXgTmI72PyX3uz33lrmJm.pdf', 1, 12, 12, NULL, NULL, '2025-07-10 06:21:05', '2025-07-18 02:26:18', 'Crew'),
(3, '1', 'CREW3', 'EditorKB', '6794856047', 'kbeditor@gmail.com', 'Sector 32', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', '2025-06-30', 'Female', '2', 'Freelance', '$2y$12$KtwN.FqFF1fEe4aoRyOuIu4h39EiBOPRAP132bh4UWSF.r4qG5rjK', NULL, NULL, NULL, '876934689547', NULL, 'crew_images/xyw1YMtKr9o6Pb9g8jpBpQXTa8uiVKZVWyanIQ25.jpg', 'crew_docs/nrXtIuTmjMr3dVktrhDcYHdrcBTp5RTzna1RtcM0.pdf', 1, 12, NULL, NULL, NULL, '2025-07-14 07:15:40', '2025-07-14 07:15:40', 'Editor'),
(4, '1', 'CREW4', 'CREWEDITOR', '7658547658', 'both23@gmail.com', 'sector', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, 'Male', '1', 'Freelance', '$2y$12$EHQzFTYuit3IMY1vGrs4quCQjykIT.1x45NdDBj10cXQdd441NEqq', NULL, NULL, NULL, NULL, NULL, 'crew_images/vAAItcMum22vQC8Xkgw7URy60N2xZ8dZNwZWBAzk.jpg', 'crew_docs/RwAs8gmvLwcSsGcfhpSzWqSLKGZCQ1DaYRQsk49G.pdf', 1, 12, 12, NULL, NULL, '2025-07-14 09:17:19', '2025-07-14 09:26:21', 'Both'),
(5, '1', 'CREW5', 'crewname', '8769458765', 'crewname@gmail.com', 'dsareweqqer', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, 'Male', '1', 'Freelance', '$2y$12$IvJKfVpPy/0hZeiqJkj3b.OIqoEGg1mPLA4RoVyVgqBt4qKRtAk.u', NULL, NULL, NULL, NULL, NULL, 'crew_images/GFCoKIzNSbzmLDPVJYegotDMcXZcSGa8cE9YyE9u.jpg', 'crew_docs/d3Wh34UlCDjr4xQ3ezlKVRVQ7JISO22BtRchoF0u.pdf', 1, 12, NULL, NULL, NULL, '2025-07-16 11:44:47', '2025-07-16 11:44:47', 'Crew'),
(6, '1', 'CRIND6', 'fsdfd', '7569786590', 'h@gmail.com', 'hjhj', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', '2025-07-19', 'Male', ',1', 'Freelance', '$2y$12$24LZ3S3tZS/UKODmcuU8ku3C2DM9bOxaw3ObjDosLsFUEx8BGPB9G', NULL, NULL, NULL, NULL, NULL, 'crew_images/QL2xUZM30B5M0xXr8TbN2QbiqqVT69zAtXzWNRz4.jpg', 'crew_docs/QlIhNCrFuaXDqcjkFSfdrpIVSK4pOSwZdEJuTbx9.pdf', 1, 12, 12, NULL, NULL, '2025-07-18 22:12:47', '2025-07-19 00:13:50', 'Crew'),
(7, '1', 'CRIND7', 'ghgtry', '9788659789', 'tgey@gmail.com', 'ghd', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, 'Male', '2', 'Freelance', '$2y$12$tszkQrDw8dOz0p/qkt6UyejhPSQngAGPoHI1K/e7.3bNe53Z46YTu', NULL, NULL, NULL, NULL, NULL, 'crew_images/Jbm7oKkz8BZxdNIeeM3JqEDEspVT6es0WQfxJker.jpg', 'crew_docs/YsacPeZR8zaTwfoP8UzfpCm6cfVLBDQ2O6u8jxAE.pdf', 1, 12, NULL, NULL, NULL, '2025-07-19 00:17:45', '2025-07-19 00:17:45', 'Editor');

-- --------------------------------------------------------

--
-- Table structure for table `master_customers`
--

CREATE TABLE `master_customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `customer_id` varchar(20) NOT NULL,
  `customer_type` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(50) DEFAULT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `contact_person` varchar(20) DEFAULT NULL,
  `alternate_mobile_no` varchar(20) DEFAULT NULL,
  `address` text NOT NULL,
  `state` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `gst_no` varchar(20) DEFAULT NULL,
  `anniversary_date` date DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `facebook_id` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `status` tinyint(3) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_customers`
--

INSERT INTO `master_customers` (`id`, `company_id`, `customer_id`, `customer_type`, `customer_name`, `customer_email`, `mobile_no`, `contact_person`, `alternate_mobile_no`, `address`, `state`, `city`, `pincode`, `gst_no`, `anniversary_date`, `date_of_birth`, `facebook_id`, `instagram`, `comments`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'CUST1', 'Individual', 'Kamendra Singh', 'kamendrasingh062001@gmail.com', '9793925810', 'Raj', NULL, 'SECTOR 63', 'Chattisgarh', 'Raipur', '492001', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-09 09:29:16', '2025-07-18 17:48:12'),
(2, '1', 'CUST2', 'Corporate', 'kam com', NULL, '8769865875', NULL, NULL, 'noida', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', '65786854754747', NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:34:36', '2025-07-09 09:34:36'),
(4, '1', 'CUST3', 'Individual', 'Kb', 'kb23@gmail.com', '6989465756', NULL, NULL, 'Address', 'Chattisgarh', 'Raipur', '492001', NULL, '2025-07-17', '2025-07-17', NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-16 10:59:16', '2025-07-16 10:59:16'),
(5, '1', 'CUST4', 'Individual', 'kbname', 'kbname@gmail.com', '6879854765', NULL, NULL, 'Sector', 'Chattisgarh', 'Raipur', '492001', NULL, '2025-07-17', NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-16 11:04:10', '2025-07-16 11:04:10'),
(6, '1', 'CUST5', 'Individual', 'demo', 'demo@gmail.com', '6843964575', NULL, NULL, 'hello', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, '2025-07-18', NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-16 11:08:08', '2025-07-19 00:04:11'),
(7, '1', 'CUSTIND6', 'Individual', 'hrtry', 'ghj@gmail.com', '6897546998', NULL, NULL, 'hfhgh', 'Uttar Pradesh', 'Gautam Buddha Nagar', '201301', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-19 00:19:19', '2025-07-19 00:19:19'),
(8, '9', '1', 'Individual', 'UTTAM KUMAR ', NULL, '7795685224', '', '7301661055', 'SITA CHOWK HAJIPUR', 'Vaishali', 'Bihar', '844101', NULL, NULL, NULL, NULL, NULL, NULL, 1, 59, 59, NULL, NULL, '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(10, '9', '2', 'Individual', 'ANUP KR SINHA', NULL, '9229075651', '', '', 'JAHURI BAZAR,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(11, '9', '3', 'Individual', 'MUKESH KUMAR', NULL, '8860264302', '', '79031142521', 'H.NO 312,VISHNU VIHAR COLONY GOLA ROAD PATNA', 'Patna', 'Bihar', '801503', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(12, '9', '4', 'Individual', 'KUMARI NISHA', NULL, '7903114252', '', '', 'VISHNU VIHAR COLONY , PATNA', 'Patna', 'Bihar', '801503', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(13, '9', '5', 'Individual', 'ABHISHEK KUMAR', NULL, '7667524470', 'RAVI KUMAR GAURAV', '7301569786', 'ADALWARI,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(14, '9', '6', 'Individual', 'JYOTIRRADITYA CHAUHAN', NULL, '6206282804', '', '', 'RAJPUT NAGAR,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(15, '9', '7', 'Individual', 'SUMIT KUMAR', NULL, '9504931323', '', '8873209088', ' VEER KUNWAR SINGH COLONYPOKHRA MOHALLA', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(16, '9', '8', 'Individual', 'BHUPENDRA KUMAR SINGH', NULL, '7310386379', '', '7903590162', 'Saint Kabir Nagar,Jadhua ,Hajipur', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(17, '9', '9', 'Individual', 'RAJEEV RANJAN JHA', NULL, '9931841341', '', '8709544314', 'B5 USHA SADAN,SAMTA COLONY ,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(18, '9', '10', 'Individual', 'NILESH SINGH', NULL, '9031905777', '', '9470073764', 'NEAR GURU CHOWK,', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(19, '9', '11', 'Individual', 'ANAND VAIBHAV', NULL, '888266431', '', '', 'PANCH KURWA DIGGHI KALA ', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(20, '9', '12', 'Individual', 'AMAN KUMAR', NULL, '6207996700', '', '', 'LAXMI VILASH PALACE', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(21, '9', '13', 'Individual', 'AARTI KUMARI', NULL, '8920617538', '', '', 'PANCH KURWA DIGGHI KALA ', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(22, '9', '14', 'Individual', 'MANVEER SINGH', NULL, '9123175583', '', '', 'KURWA,MAHNAAR', 'Vaishali', 'Bihar', '844506', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(23, '9', '15', 'Individual', 'ABHISHEK KUMAR,DESRI', NULL, '7004050846', '', '', 'DESRI,MAHNAAR', 'Vaishali', 'Bihar', '844504', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(24, '9', '16', 'Individual', 'RAMENDRA KUMAR', NULL, '8210080679', '', '', 'RN COLLEGE,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(25, '9', '17', 'Individual', 'SAURAV KR ', NULL, '7004122618', '', '', 'SONEPUR', 'Vaishali', 'Bihar', '844110', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(26, '9', '18', 'Individual', 'SHALU KUMARI', NULL, '9068277892', '', '', 'ADDALWARI', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(27, '9', '19', 'Individual', 'KARN KR. SINGH', NULL, '8579927193', '', '', 'HARAULI,VAISHALI', 'Vaishali', 'Bihar', '803211', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(28, '9', '20', 'Individual', 'DIVYANSHU JAISWAL', NULL, '8709662800', '', '', 'CHAUHATTA ,RAJ GALLA.', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(29, '9', '21', 'Individual', 'SUNNY KUMAR', NULL, '9934976158', '', '', 'DAKBUNGLOW ROAD, HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(30, '9', '22', 'Individual', 'BISLD', NULL, '7991126476', '', '', 'SARAI,NH77', 'Vaishali', 'Bihar', '844113', '10AAFCB0909D1ZJ', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00'),
(31, '9', '23', 'Individual', 'PRASHANT APRAJAYA ', NULL, '7092644495', '', '8825552869', 'RAJPUT COLONY ,HAJIPUR', 'Vaishali', 'Bihar', '844101', '', '0000-00-00', '0000-00-00', '', '', '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:29:00', '2018-07-25 17:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `master_editors`
--

CREATE TABLE `master_editors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `editor_id` varchar(20) NOT NULL,
  `editor_name` varchar(100) NOT NULL,
  `editor_phone` varchar(20) NOT NULL,
  `editor_email` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `state` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(50) NOT NULL,
  `editor_type` varchar(255) NOT NULL,
  `editor_skills` varchar(255) NOT NULL,
  `editor_password` varchar(100) NOT NULL,
  `emergency_contact_person` varchar(15) DEFAULT NULL,
  `emergency_phone` varchar(15) DEFAULT NULL,
  `aadhar_no` varchar(15) NOT NULL,
  `comments` text DEFAULT NULL,
  `editor_image` varchar(100) NOT NULL,
  `editor_doc` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master_enquiries`
--

CREATE TABLE `master_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `enquiry_id` varchar(20) NOT NULL,
  `enquiry_date` date NOT NULL,
  `lead_type` varchar(20) NOT NULL,
  `enquiry_type` varchar(50) NOT NULL,
  `lead_id` varchar(20) DEFAULT NULL,
  `customer_id` varchar(20) DEFAULT NULL,
  `event_id` varchar(150) DEFAULT NULL,
  `event_tentative_date` date DEFAULT NULL,
  `function_end_date` date DEFAULT NULL,
  `lead_for` varchar(150) DEFAULT NULL,
  `source_of_enquiry` varchar(50) DEFAULT NULL,
  `remark_of_source` varchar(150) DEFAULT NULL,
  `is_lead_interested` varchar(20) DEFAULT NULL,
  `followup_date` date DEFAULT NULL,
  `ivr_no` varchar(20) DEFAULT NULL,
  `move_to_opportunity` varchar(10) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_enquiries`
--

INSERT INTO `master_enquiries` (`id`, `company_id`, `enquiry_id`, `enquiry_date`, `lead_type`, `enquiry_type`, `lead_id`, `customer_id`, `event_id`, `event_tentative_date`, `function_end_date`, `lead_for`, `source_of_enquiry`, `remark_of_source`, `is_lead_interested`, `followup_date`, `ivr_no`, `move_to_opportunity`, `remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'ENQ1', '2025-07-09', 'newCustomer', 'Individual', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 08:58:45', '2025-07-09 08:58:45'),
(2, '1', 'ENQ2', '2025-07-09', 'existingCustomer', 'Individual', NULL, '1', '1', NULL, NULL, NULL, '1', NULL, NULL, '2025-07-10', NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-09 09:05:41', '2025-07-10 07:14:35'),
(3, '1', 'ENQ3', '2025-07-09', 'newCustomer', 'Corporate', '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:06:47', '2025-07-09 09:06:47'),
(4, '1', 'ENQ4', '2025-07-09', 'existingCustomer', 'Corporate', NULL, NULL, 'other', NULL, NULL, 'Ceremony', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:08:43', '2025-07-09 09:08:43'),
(5, '1', 'ENQ5', '2025-07-09', 'newCustomer', 'Corporate', '3', NULL, NULL, '2025-07-11', NULL, NULL, NULL, NULL, 'Yes', '2025-07-10', NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:09:49', '2025-07-09 09:09:49'),
(6, '1', 'ENQ6', '2025-07-09', 'newCustomer', 'Individual', '4', NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:23:43', '2025-07-09 10:23:43'),
(7, '1', 'ENQ7', '2025-07-09', 'existingCustomer', 'Individual', NULL, '1', '2', '2025-07-08', NULL, NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:27:08', '2025-07-09 10:27:08'),
(8, '1', 'ENQ8', '2025-07-10', 'newCustomer', 'Individual', '5', NULL, '1', '2025-09-25', NULL, NULL, '2', 'Studio Insta', 'Call Again', '2025-07-25', '1234', 'Yes', 'Need More Information', 1, 12, 12, NULL, NULL, '2025-07-10 12:53:10', '2025-07-11 07:04:03'),
(9, '1', 'ENQ9', '2025-07-11', 'newCustomer', 'Individual', '6', NULL, '2', '2025-07-10', '2025-07-12', NULL, '1', NULL, 'Yes', NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:15:35', '2025-07-11 07:15:35'),
(10, '1', 'ENQ10', '2025-07-11', 'newCustomer', 'Individual', '7', NULL, '2', '2025-07-11', '2025-07-12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:26:40', '2025-07-11 07:26:40'),
(11, '1', 'ENQ11', '2025-07-11', 'newCustomer', 'Individual', '8', NULL, '2', '2025-07-11', '2025-07-12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:33:50', '2025-07-11 07:33:50'),
(12, '1', 'ENQ12', '2025-07-11', 'newCustomer', 'Individual', '9', NULL, '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:37:53', '2025-07-11 07:37:53'),
(13, '1', 'ENQ13', '2025-07-11', 'newCustomer', 'Individual', '10', NULL, '2', '2025-07-11', '2025-07-13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-11 07:47:56', '2025-07-11 07:54:43'),
(14, '1', 'ENQ14', '2025-07-12', 'newCustomer', 'Studio', '12', NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 05:40:10', '2025-07-12 05:40:10'),
(15, '1', 'ENQIND15', '2025-07-18', 'newCustomer', 'Corporate', '14', NULL, '3', '2025-07-19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 22:50:51', '2025-07-18 22:53:03'),
(16, '1', 'ENQIND16', '2025-07-23', 'existingCustomer', 'Individual', NULL, '7', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-23 07:13:05', '2025-07-23 07:13:05'),
(17, '1', 'ENQIND17', '2025-07-25', 'existingCustomer', 'Individual', NULL, '1', '3', NULL, NULL, NULL, '2', NULL, NULL, '2025-07-25', NULL, NULL, 'Waiting Call', 1, 12, NULL, NULL, NULL, '2025-07-25 19:26:30', '2025-07-25 19:26:30'),
(18, '1', 'ENQIND18', '2025-07-28', 'existingCustomer', 'Individual', NULL, '1', '3', NULL, NULL, NULL, NULL, NULL, 'Call Again', '2025-07-28', NULL, NULL, 'Call Evening 4pm', 1, 12, NULL, NULL, NULL, '2025-07-28 18:50:05', '2025-07-28 18:50:05'),
(19, '1', 'ENQIND19', '2025-08-04', 'existingCustomer', 'Individual', NULL, '1', '3', '2025-08-06', '2025-08-12', NULL, '3', NULL, 'Call Again', '2025-08-04', NULL, NULL, 'Call Today 6pm.', 1, 12, NULL, NULL, NULL, '2025-08-04 23:33:26', '2025-08-04 23:33:26'),
(20, '1', 'ENQIND20', '2025-08-05', 'existingCustomer', 'Individual', NULL, '1', '3', '2025-08-15', '2025-08-20', NULL, '2', NULL, 'Call Again', '2025-08-05', NULL, NULL, 'Call 5pm Today', 1, 12, NULL, NULL, NULL, '2025-08-05 18:30:28', '2025-08-05 18:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `master_enquiry_remarks`
--

CREATE TABLE `master_enquiry_remarks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `enquiry_id` varchar(20) NOT NULL,
  `remarks` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_enquiry_remarks`
--

INSERT INTO `master_enquiry_remarks` (`id`, `company_id`, `enquiry_id`, `remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '2', 'Enquiry Updated', 1, 12, 12, NULL, NULL, '2025-07-10 07:12:22', '2025-07-10 07:12:22'),
(2, '1', '7', 'This is Enquiry', 1, 12, NULL, NULL, NULL, '2025-07-10 09:27:15', '2025-07-10 09:27:15'),
(3, '1', '8', 'Customer Seems to be interested', 1, 12, NULL, NULL, NULL, '2025-07-10 12:53:10', '2025-07-10 12:53:10'),
(4, '1', '8', 'Need More Followup', 1, 12, 12, NULL, NULL, '2025-07-10 12:54:38', '2025-07-10 12:54:38'),
(5, '1', '8', 'Customer is asking for the quotation', 1, 12, NULL, NULL, NULL, '2025-07-10 12:55:15', '2025-07-10 12:55:15'),
(6, '1', '8', 'Remark', 1, 12, NULL, NULL, NULL, '2025-07-11 07:02:55', '2025-07-11 07:02:55'),
(7, '1', '8', 'Call Again', 1, 12, NULL, NULL, NULL, '2025-07-11 07:03:38', '2025-07-11 07:03:38'),
(8, '1', '8', 'Need More Information', 1, 12, NULL, NULL, NULL, '2025-07-11 07:04:03', '2025-07-11 07:04:03'),
(9, '1', '13', 'Need More Information', 1, 12, NULL, NULL, NULL, '2025-07-11 07:50:56', '2025-07-11 07:50:56'),
(10, '1', '13', 'Need  Call Again', 1, 12, NULL, NULL, NULL, '2025-07-14 08:48:27', '2025-07-14 08:48:27'),
(11, '1', '15', 'remark', 1, 12, NULL, NULL, NULL, '2025-07-18 22:52:47', '2025-07-18 22:52:47'),
(12, '1', '15', 'dfwe', 1, 12, NULL, NULL, NULL, '2025-07-19 00:04:24', '2025-07-19 00:04:24'),
(13, '1', '14', 'sfrwe', 1, 12, NULL, NULL, NULL, '2025-07-19 00:04:38', '2025-07-19 00:04:38'),
(14, '1', '14', 'hello', 1, 12, NULL, NULL, NULL, '2025-07-19 00:04:51', '2025-07-19 00:04:51'),
(15, '1', '15', 'dfsadr', 1, 12, NULL, NULL, NULL, '2025-07-19 00:07:07', '2025-07-19 00:07:07'),
(16, '1', '17', 'Waiting Call', 1, 12, NULL, NULL, NULL, '2025-07-25 19:26:30', '2025-07-25 19:26:30'),
(17, '1', '18', 'Call Evening 4pm', 1, 12, NULL, NULL, NULL, '2025-07-28 18:50:05', '2025-07-28 18:50:05'),
(18, '1', '19', 'Call Today 6pm.', 1, 12, NULL, NULL, NULL, '2025-08-04 23:33:26', '2025-08-04 23:33:26'),
(19, '1', '20', 'Call 5pm Today', 1, 12, NULL, NULL, NULL, '2025-08-05 18:30:28', '2025-08-05 18:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `master_events`
--

CREATE TABLE `master_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `charges` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_events`
--

INSERT INTO `master_events` (`id`, `company_id`, `name`, `charges`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'Wedding Shoot', 100000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 09:39:47', '2025-07-09 09:39:47'),
(2, '1', 'Birthday Shoots', 200000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 09:41:07', '2025-07-09 09:41:07'),
(3, '1', 'Anniversary Shoots', 150000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 09:41:33', '2025-07-09 09:41:33'),
(4, '1', 'Corporate Shoots', 20000.00, 1, 12, 12, NULL, NULL, '2025-07-19 00:19:41', '2025-07-25 18:59:24'),
(5, '9', 'Commercial  Ad (Reels ) Shoot', 13000.00, 1, 59, NULL, NULL, NULL, '2009-07-25 09:39:00', '2009-07-25 09:39:00'),
(6, '9', 'DOCUMENTRY FILM SHOOT', 47200.00, 1, 59, NULL, NULL, NULL, '2009-07-25 09:41:00', '2009-07-25 09:41:00'),
(7, '9', 'HALDI', 1.00, 1, 59, NULL, NULL, NULL, '2009-07-25 09:41:00', '2009-07-25 09:41:00'),
(8, '9', 'MATKOR', 0.00, 1, 59, 0, NULL, NULL, '2018-07-26 00:19:00', '2025-07-25 18:59:00'),
(9, '9', 'WEDDING PACKAGE', 1.00, 1, 59, 0, 0, '0000-00-00 00:00:00', '2018-07-26 00:19:00', '2025-07-25 18:59:00'),
(10, '9', 'GRIHPRAVESH', 10.00, 1, 59, 0, 0, '0000-00-00 00:00:00', '2018-07-26 00:19:00', '2025-07-25 18:59:00'),
(11, '9', '25th Anniversary Package', 0.00, 1, 59, 0, 0, '0000-00-00 00:00:00', '2018-07-26 00:19:00', '2025-07-25 18:59:00'),
(12, '9', 'PHOTOSHOOT', 4000.00, 1, 59, 0, 0, '0000-00-00 00:00:00', '2018-07-26 00:19:00', '2025-07-25 18:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `master_leads`
--

CREATE TABLE `master_leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email_id` varchar(50) DEFAULT NULL,
  `mobile_no` varchar(15) DEFAULT NULL,
  `contact_person` varchar(15) DEFAULT NULL,
  `alternate_contact_no` varchar(15) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_leads`
--

INSERT INTO `master_leads` (`id`, `company_id`, `name`, `email_id`, `mobile_no`, `contact_person`, `alternate_contact_no`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'kamlesh', NULL, '7658658754', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 08:58:45', '2025-07-09 08:58:45'),
(2, '1', 'KBDEMO', NULL, '8964586975', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:06:47', '2025-07-09 09:06:47'),
(3, '1', 'KAMLESHS', NULL, '6748967384', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 09:09:49', '2025-07-09 09:09:49'),
(4, '1', 'Demo', NULL, '7865486754', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:23:43', '2025-07-09 10:23:43'),
(5, '1', 'Kamleshwari', 'kamleshwari@gmail.com', '9898898876', 'Kamleshwari', '7865687348', 1, 12, 12, NULL, NULL, '2025-07-10 12:53:10', '2025-07-10 12:54:38'),
(6, '1', 'Kamlesh', 'kb876@gmail.com', '7954698943', 'Kamlesh', NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:15:35', '2025-07-11 07:15:35'),
(7, '1', 'Kamlesh', NULL, '6849864986', 'Kamlesh', NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:26:40', '2025-07-11 07:26:40'),
(8, '1', 'Kamlesh', NULL, '6897348694', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:33:50', '2025-07-11 07:33:50'),
(9, '1', 'Kamlesh', NULL, '6984968475', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 07:37:53', '2025-07-11 07:37:53'),
(10, '1', 'Kamlesh', NULL, '7589645856', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-11 07:47:56', '2025-07-11 07:54:43'),
(11, '1', 'Kamlesh', NULL, '8767547945', 'Kamleshwari', NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 05:39:52', '2025-07-12 05:39:52'),
(12, '1', 'Kamlesh', NULL, '8767547945', 'Kamleshwari', NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 05:40:10', '2025-07-12 05:40:10'),
(13, '1', 'name', NULL, '6897967576', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 22:49:02', '2025-07-18 22:49:02'),
(14, '1', 'demo', 'demo@gmail.com', '8657986576', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 22:50:51', '2025-07-18 22:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `master_media_prints`
--

CREATE TABLE `master_media_prints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_media_prints`
--

INSERT INTO `master_media_prints` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'Silk Matte', 1, 12, NULL, NULL, NULL, '2025-07-09 09:18:11', '2025-07-09 09:18:11'),
(2, '1', 'Glossy matte', 1, 12, 12, NULL, NULL, '2025-07-19 00:19:56', '2025-07-25 19:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `master_packages`
--

CREATE TABLE `master_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `package_name` varchar(255) NOT NULL,
  `package_type` varchar(255) DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `charges` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `album_type` varchar(255) DEFAULT NULL,
  `no_of_sheets` int(11) DEFAULT NULL,
  `photo_print_no` int(11) DEFAULT NULL,
  `media_print` varchar(255) DEFAULT NULL,
  `no_of_photos` int(11) DEFAULT NULL,
  `cover_type` varchar(255) DEFAULT NULL,
  `photo_print_size` varchar(255) DEFAULT NULL,
  `post_production_remarks` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_packages`
--

INSERT INTO `master_packages` (`id`, `company_id`, `package_name`, `package_type`, `event_name`, `charges`, `grand_total`, `album_type`, `no_of_sheets`, `photo_print_no`, `media_print`, `no_of_photos`, `cover_type`, `photo_print_size`, `post_production_remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Anniversary Package', 'Event', '3', 150000.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:10:55', '2025-07-09 10:10:55'),
(2, 1, 'Wedding Package', 'Event', '1', 100000.00, NULL, '1', 2, 3, '1', 12, '1', '1', NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:14:59', '2025-07-09 10:14:59'),
(3, 1, 'Ceremony Package', 'Ceremony', NULL, NULL, 430000.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:17:09', '2025-07-09 10:17:09'),
(4, 1, 'Wed12', 'Ceremony', NULL, NULL, 250000.00, '2', NULL, NULL, '1', NULL, NULL, '1', NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 08:26:59', '2025-07-14 08:26:59');

-- --------------------------------------------------------

--
-- Table structure for table `master_photoprint_size`
--

CREATE TABLE `master_photoprint_size` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_photoprint_size`
--

INSERT INTO `master_photoprint_size` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', '24x7 cm.', 1, 12, NULL, NULL, NULL, '2025-07-09 09:45:50', '2025-07-09 09:45:50'),
(2, '1', '10x6 cm.', 1, 12, 12, NULL, NULL, '2025-07-19 00:20:39', '2025-07-25 19:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `master_prefix`
--

CREATE TABLE `master_prefix` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `companyId` varchar(255) NOT NULL,
  `crew_prefix` varchar(100) DEFAULT NULL,
  `crew_start_value` varchar(100) DEFAULT NULL,
  `customer_prefix` varchar(100) DEFAULT NULL,
  `customer_start_value` varchar(100) DEFAULT NULL,
  `enquiry_prefix` varchar(100) DEFAULT NULL,
  `enquiry_start_value` varchar(100) DEFAULT NULL,
  `quotation_prefix` varchar(100) DEFAULT NULL,
  `quotation_start_value` varchar(100) DEFAULT NULL,
  `invgst_prefix` varchar(100) DEFAULT NULL,
  `invgst_start_value` varchar(100) DEFAULT NULL,
  `invwithoutgst_prefix` varchar(100) DEFAULT NULL,
  `invwithoutgst_start_value` varchar(100) DEFAULT NULL,
  `tbl_event_prefix` varchar(100) DEFAULT NULL,
  `tbl_event_start_value` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_prefix`
--

INSERT INTO `master_prefix` (`id`, `companyId`, `crew_prefix`, `crew_start_value`, `customer_prefix`, `customer_start_value`, `enquiry_prefix`, `enquiry_start_value`, `quotation_prefix`, `quotation_start_value`, `invgst_prefix`, `invgst_start_value`, `invwithoutgst_prefix`, `invwithoutgst_start_value`, `tbl_event_prefix`, `tbl_event_start_value`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '6', 'CREW', '01', 'CUST', '101', 'ENQ', '100', 'QUT', '01', 'INVGST', '102', 'INVWGST', '10', 'EVT', '001', 1, NULL, NULL, NULL, NULL, '2025-07-15 05:58:15', '2025-07-15 05:58:15'),
(2, '7', 'CREWu', '01', 'CUSTu', '101', 'ENQu', '100', 'QUTu', '01', 'INVGSTup', '102', 'INVWGSTu', '10', 'EVTup', '001', 1, NULL, NULL, NULL, NULL, '2025-07-15 05:59:59', '2025-07-16 10:01:45'),
(3, '5', 'CR', '21', 'CT', '23', 'EN', '12', 'QT', '4', 'IN', '12', 'INV', '43', 'EVT', '12', 1, NULL, NULL, NULL, NULL, '2025-07-15 06:12:38', '2025-07-15 06:12:38'),
(4, '8', 'CR', '32123', 'DRW', '23', 'FE3', '33', 'QT', '423', 'IN', '1', 'MGST', '23', 'EVENT', '2', 1, NULL, NULL, NULL, NULL, '2025-07-15 06:25:34', '2025-07-15 06:25:34'),
(5, '1', 'CRIND', '101', 'CUSTIND', '201', 'ENQIND', '301', 'QTIND', '501', 'INVIND', '1001', 'INWGST', '1501', 'EVTIND', '3001', 1, NULL, NULL, NULL, NULL, '2025-07-15 12:09:20', '2025-07-16 12:52:45'),
(6, '9', 'SS', '101', 'SS', '201', 'SS', '3001', 'SS', '301', 'SS', '1001', 'SS', '2001', 'SS', '2001', 1, NULL, NULL, NULL, NULL, '2025-07-28 23:09:21', '2025-07-28 23:09:21'),
(7, '10', 'WS', '101', 'WS', '201', 'WS', '501', 'WS', '1001', 'WSI', '2001', 'WSW', '2501', 'WSE', '3001', 1, NULL, NULL, NULL, NULL, '2025-07-31 00:15:13', '2025-07-31 00:15:13'),
(8, '11', 'ARK', '101', 'ARK', '201', 'ARK', '501', 'ARK', '2001', 'ARK', '7001', 'ARK', '7501', 'ARK', '5001', 1, NULL, NULL, NULL, NULL, '2025-08-05 22:30:31', '2025-08-05 22:30:31'),
(9, '12', 'SS', '101', 'SS', '201', 'SS', '301', 'SS', '501', 'SS', '1001', 'SS', '1501', 'SS', '2001', 1, NULL, NULL, NULL, NULL, '2025-08-05 22:42:19', '2025-08-05 22:42:19');

-- --------------------------------------------------------

--
-- Table structure for table `master_services`
--

CREATE TABLE `master_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `charges` decimal(10,2) NOT NULL,
  `hsn` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_services`
--

INSERT INTO `master_services` (`id`, `company_id`, `name`, `charges`, `hsn`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'Videography', 200000.00, 'HSN23', 1, 12, NULL, NULL, NULL, '2025-07-09 09:59:52', '2025-07-09 09:59:52'),
(2, '1', 'Photography', 15000.00, 'HSM21', 1, 12, NULL, NULL, NULL, '2025-07-09 10:09:04', '2025-07-09 10:09:04'),
(3, '1', 'Drone', 10000.00, 'HSN24', 0, 12, 12, NULL, NULL, '2025-07-14 08:20:27', '2025-08-05 19:00:22'),
(4, '1', 'Candid Photography', 15000.00, 'HSN24', 1, 12, 12, NULL, NULL, '2025-07-19 00:21:20', '2025-07-25 19:14:23'),
(6, '9', 'Photographer', 30000.00, '', 1, 59, NULL, NULL, NULL, '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(7, '9', 'Videographer', 20000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(8, '9', 'Candid Photographer', 15000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(9, '9', 'Cinematographer', 11000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(10, '9', 'Drone Pilot', 10000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(11, '9', 'LED Screen Operator', 3000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(12, '9', 'Lightman', 4000.00, '', 1, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(13, '9', 'camera asistant', 10000.00, '', 0, 59, 0, 0, '0000-00-00 00:00:00', '2009-07-25 09:59:00', '2009-07-25 09:59:00'),
(14, '1', 'LED Screen', 10000.00, 'HSN21', 1, 12, 12, NULL, NULL, '2025-08-05 18:59:38', '2025-08-05 23:38:54'),
(15, '1', 'For Testing', 2500.00, 'hsn23', 1, 12, 12, NULL, NULL, '2025-08-06 00:41:55', '2025-08-06 00:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `master_service_lab`
--

CREATE TABLE `master_service_lab` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `charges` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_service_lab`
--

INSERT INTO `master_service_lab` (`id`, `company_id`, `name`, `charges`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'TRADITIONAL VIDEO EDITING (NORMAL)', 2000.00, 1, 12, NULL, NULL, NULL, '2025-07-29 10:06:23', '2025-07-29 10:06:23'),
(2, '1', 'TRADITIONAL VIDEO EDITING (MEDIUS)', 3000.00, 1, 12, NULL, NULL, NULL, '2025-07-29 10:06:42', '2025-07-29 10:06:42'),
(3, '1', 'TRADITIONAL VIDEO EDITING (HIGH)', 4000.00, 1, 12, 12, NULL, NULL, '2025-07-29 10:07:11', '2025-07-29 10:21:58'),
(4, '1', 'WEDDING TEASER (NORMAL)', 1000.00, 1, 12, NULL, NULL, NULL, '2025-07-29 10:10:05', '2025-07-29 10:10:05'),
(5, '1', 'WEDDING TEASER (MEDIUS)', 2000.00, 1, 12, NULL, NULL, NULL, '2025-07-29 10:10:26', '2025-07-29 10:10:26'),
(6, '1', 'WEDDING TEASER (HIGH)', 3000.00, 1, 12, NULL, NULL, NULL, NULL, NULL),
(7, '1', 'CINEMATIC VIDEO EDITING (NORMAL)', 5000.00, 1, 12, NULL, NULL, NULL, NULL, NULL),
(8, '1', 'CINEMATIC VIDEO EDITING (MEDIUS)', 7000.00, 1, 12, NULL, NULL, NULL, NULL, NULL),
(9, '1', 'CINEMATIC VIDEO EDITING (HIGH)', 12000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:25:53'),
(10, '1', 'INSTAGRAM REEL VIDEO EDITING (NORMAL)', 400.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:26:11'),
(11, '1', 'INSTAGRAM REEL VIDEO EDITING (MEDIUS)', 1000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:26:41'),
(12, '1', 'INSTAGRAM REEL VIDEO EDITING (HIGH)', 2000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:27:03'),
(13, '1', 'VIDEO SLIDE SHOW (NORMAL)', 600.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:27:47'),
(14, '1', 'VIDEO SLIDE SHOW (MEDIUS)', 1000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:28:03'),
(15, '1', 'VIDEO SLIDE SHOW (HIGH)', 2000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:28:19'),
(16, '1', 'WEDDING INVITATION (NORMAL)', 1000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:28:41'),
(17, '1', 'WEDDING INVITATION (MEDIUS)', 2000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:28:54'),
(18, '1', 'WEDDING INVITATION (HIGH)', 4000.00, 1, 12, 12, NULL, NULL, NULL, '2025-07-29 10:29:09');

-- --------------------------------------------------------

--
-- Table structure for table `master_source_enquiry`
--

CREATE TABLE `master_source_enquiry` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master_source_enquiry`
--

INSERT INTO `master_source_enquiry` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 'LinkedIn', 1, 12, NULL, NULL, NULL, '2025-07-09 10:10:05', '2025-07-09 10:10:05'),
(2, '1', 'Instagram', 1, 12, NULL, NULL, NULL, '2025-07-09 10:10:12', '2025-07-09 10:10:12'),
(3, '1', 'Facebook', 1, 12, 12, NULL, NULL, '2025-07-19 00:21:34', '2025-07-25 19:24:58');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_14_093229_create_customers_table', 1),
(5, '2025_02_14_120734_create_personal_access_tokens_table', 2),
(6, '2025_02_14_130717_add_soft_deletes_to_customers_table', 3),
(7, '2025_02_17_021347_add_deleted_by_to_customers_table', 4),
(8, '2025_02_17_022251_add_deleted_at_to_customers_table', 5),
(9, '2025_02_17_022534_rename_contact_to_contact_person_in_customers_table', 6),
(10, '2014_10_12_000000_create_users_table', 7),
(11, '2014_10_12_100000_create_password_reset_tokens_table', 8),
(12, '2019_08_19_000000_create_failed_jobs_table', 9),
(14, '2025_02_17_052503_create_customers_table', 11),
(15, '2025_02_17_060709_add_alternate_mobile_no_to_customers', 11),
(16, '2025_02_17_063056_rename_contact_to_contact_person_in_customers_table', 12),
(17, '2025_02_17_065408_create_crews_table', 13),
(18, '2025_02_17_082234_add_crew_skills_to_crews_table', 14),
(19, '2025_02_17_082703_add_crew_type_to_crews_table', 15),
(20, '2025_02_17_090539_create_editors_table', 16),
(21, '2025_02_17_112428_create_leads_table', 17),
(22, '2025_02_17_114615_create_enquiries_table', 18),
(23, '2025_02_18_045427_create_album_types_table', 19),
(24, '2025_02_18_052530_rename_album_types_to_master_album_types', 20),
(25, '2025_02_18_053520_add_company_id_to_master_album_types', 21),
(26, '2025_02_18_055503_modify_name_status_in_master_album_types', 22),
(27, '2025_02_18_055709_modify_company_id_in_master_album_types', 23),
(28, '2025_02_18_060705_modify_company_id_in_master_album_types', 24),
(29, '2025_02_18_060925_modify_company_id_in_master_album_types', 25),
(30, '2025_02_18_061318_modify_company_id_in_master_album_types', 26),
(31, '2025_02_18_062402_add_company_id_to_master_album_types', 27),
(32, '2025_02_18_062700_add_company_id_to_master_album_types', 28),
(33, '2025_02_18_063713_create_master_camera_types_table', 29),
(34, '2025_02_18_064119_modify_name_in_master_album_types', 30),
(35, '2025_02_18_065836_create_master_ceremonies_table', 31),
(36, '2025_02_18_071219_create_master_cover_types_table', 32),
(37, '2025_02_18_073111_create_master_events_table', 33),
(38, '2025_02_18_074738_create_master_media_prints_table', 34),
(39, '2025_02_18_080108_create_master_photoprint_size_table', 35),
(40, '2025_02_18_084716_create_master_services_table', 36),
(41, '2025_02_18_090048_create_master_source_enquiry_table', 37),
(42, '2025_02_18_093339_rename_customers_to_customers', 38),
(43, '2025_02_18_094517_change_column_datatype_in_master_customers_table', 39),
(44, '2025_02_18_095047_change_alternate_no_datatype_in_master_customers_table', 40),
(45, '2025_02_18_100217_rename_crews_to_crews_table', 41),
(46, '2025_02_18_100437_change_column_datatype_in_master_crews_table', 42),
(47, '2025_02_18_102114_rename_editors_to_editors_table', 43),
(48, '2025_02_18_102237_change_column_datatype_in_master_editors_table', 44),
(49, '2025_02_18_103353_rename_leads_to_leads_table', 45),
(50, '2025_02_18_103525_change_column_datatype_in_master_leads_table', 46),
(51, '2025_02_18_105728_rename_enquiries_to_enquiries_table', 47),
(52, '2025_02_18_110010_change_column_datatype_in_master_enquiries_table', 48),
(53, '2025_02_18_111923_create_master_enquiry_remarks_table', 49),
(54, '2025_02_18_112109_add_company_id_to_master_enquiries_table', 49),
(55, '2025_02_18_112445_change_column_datatype_in_master_enquiries_table', 50),
(56, '2025_02_18_113155_create_master_enquiry_remarks_table', 51),
(57, '2025_02_19_090537_create_tbl_events_table', 52),
(58, '2025_02_19_092847_add_company_id_to_tbl_events', 53),
(59, '2025_02_19_093711_create_tbl_event_ceremony_details_table', 54),
(60, '2025_02_19_102605_create_tbl_service_booking_for_table', 55),
(61, '2025_02_19_103853_create_tbl_customer_event_payments_table', 56),
(62, '2025_02_19_105609_add_camera_to_tbl_service_booking_for', 57),
(63, '2025_02_20_110817_create_tbl_quotations_table', 58),
(64, '2025_02_21_114408_create_tbl_reception_printing_qty_table', 59),
(65, '2025_02_21_145127_create_tbl_editing_order_booking_details_table', 59),
(66, '2025_02_21_150023_create_tbl_editing_order_booking_service_details_table', 60),
(67, '2025_02_21_162414_create_tbl_editing_order_booking_table', 61),
(68, '2025_02_22_113821_create_tbl_counter_customer_table', 62),
(69, '2025_02_22_120033_create_tbl_counter_entry_table', 63),
(70, '2025_02_22_120800_create_tbl_counter_entry_payment_table', 64),
(71, '2025_02_22_121623_create_tbl_counter_entry_details_table', 65),
(72, '2025_02_24_113834_add_role_to_users_table', 66),
(73, '2019_12_14_000001_create_personal_access_tokens_table', 67),
(74, '2025_02_24_163514_create_jwt_tokens_table', 68),
(75, '2025_02_24_165125_modify_token_in_jwt_tokens_table', 69),
(76, '2025_02_24_171817_add_user_role_to_jwt_token', 70),
(77, '2025_02_24_172004_modify_user_role_in_jwt_tokens_table', 71),
(78, '2025_02_25_115107_create_event_uploaded_images_table', 72),
(79, '2025_02_25_121625_create_event_image_details_table', 73),
(80, '2025_05_07_164844_add_addityionalfields_in_enquiries', 74),
(81, '2025_05_07_165613_create_enquiry_ceremonies_table', 75),
(82, '2025_05_07_170423_add_enquiry_id_inenquiry_ceremonies', 76),
(83, '2025_05_07_170519_add_enquiry_id_inenquiry_ceremonies', 77),
(84, '2025_05_07_172913_add_crew_type_master_crews', 78),
(85, '2025_05_07_175025_add_customer_typemaster_customers', 79),
(86, '2025_05_07_175800_add_fieldsin_quotations', 80),
(87, '2025_05_07_181631_add_remarksin_quotations', 81),
(88, '2025_05_09_182112_create_crew_skill_table', 82),
(89, '2025_05_10_124006_changecrew_type_in_table', 83),
(90, '2025_05_12_141049_addcompany_idin_master_customers', 84),
(91, '2025_05_12_141151_addcompany_idin_master_crews', 84),
(92, '2025_05_14_115239_add_bridegroomin_tbl_events', 85),
(93, '2025_05_24_121006_create_crew_logs_table', 86),
(94, '2025_05_24_132814_create_customer_logs_table', 87),
(95, '2025_05_26_132510_create_enquiry_logs_table', 88),
(96, '2025_05_26_132518_create_lead_logs_table', 88),
(97, '2025_05_14_144947_create_master_packages_table', 89),
(98, '2025_06_04_151618_create_package_services_table', 90),
(99, '2025_06_05_142814_add_grandtotalin_package', 91),
(100, '2025_06_05_150819_create_quotation_services_table', 92),
(101, '2025_06_27_153209_add_sizein_albums', 93),
(102, '2025_06_30_143139_create_company_business_address_table', 94),
(103, '2025_06_30_145241_add_gst_no_in_businessaddress', 95),
(104, '2025_06_30_145535_add_bankdetails_inbusinessaddress', 96),
(105, '2025_06_30_162417_add_details_innbusinessaddress', 97),
(106, '2025_06_28_140706_create_other_income_expense_account', 98),
(107, '2025_06_30_113117_create_other_income_expense_account_logs', 98),
(108, '2025_06_30_171332_create_quotation_formate', 98),
(109, '2025_06_30_174006_create_quotation_formate_logs', 98),
(110, '2025_07_02_111549_add_text-editor_field', 99),
(111, '2025_07_11_110720_add_function_end_date_to_master_enquiries_table', 100),
(112, '2025_07_11_110923_add_function_end_date_to_enquiry_logs_table', 100),
(113, '2025_07_14_152054_add_address_titlein_table', 101),
(114, '2025_07_14_160603_add_extrafieldsin_table', 102),
(115, '2025_07_14_161124_add_extrafieldsinlogtable', 103),
(116, '2025_07_14_161322_create_master_prefix_table', 104);

-- --------------------------------------------------------

--
-- Table structure for table `other_income_expense_account`
--

CREATE TABLE `other_income_expense_account` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('Income','Expense') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `mode_of_payment` varchar(255) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `other_income_expense_account`
--

INSERT INTO `other_income_expense_account` (`id`, `company_id`, `type`, `amount`, `mode_of_payment`, `payment_date`, `event_id`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 'Income', 1200.00, NULL, '2025-07-10', 1, 1, 'helloUp', '2025-07-10 10:42:05', '2025-07-10 10:42:22'),
(2, 1, 'Income', 12000.00, 'Online', '2025-07-12', 1, 1, 'Updated', '2025-07-12 08:13:00', '2025-07-12 08:13:00'),
(3, 1, 'Income', 24.00, 'Cash', '2025-07-18', 1, 1, NULL, '2025-07-18 23:32:16', '2025-07-18 23:34:04'),
(4, 1, 'Income', 42.00, 'edwqad', '2025-07-23', 1, 1, 'dsad', '2025-07-23 07:44:19', '2025-07-23 07:44:19'),
(5, 1, 'Income', 35.00, '546', '2025-07-23', 1, 1, NULL, '2025-07-23 07:51:42', '2025-07-23 07:51:42'),
(6, 1, 'Expense', 33.00, '4ccd', '2025-07-23', 3, 1, NULL, '2025-07-23 07:54:53', '2025-08-04 23:57:27'),
(7, 1, 'Expense', 1000.00, 'Cash', '2025-08-05', 3, 1, NULL, '2025-08-05 18:47:14', '2025-08-05 18:47:14');

-- --------------------------------------------------------

--
-- Table structure for table `other_income_expense_account_logs`
--

CREATE TABLE `other_income_expense_account_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_expenseId` varchar(255) NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('Income','Expense') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `other_income_expense_account_logs`
--

INSERT INTO `other_income_expense_account_logs` (`id`, `tbl_expenseId`, `company_id`, `type`, `amount`, `payment_date`, `event_id`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, '1', 1, 'Income', 1200.00, '2025-07-10', 2, 1, 'hello', '2025-07-10 10:42:22', '2025-07-10 10:42:22'),
(2, '3', 1, 'Income', 24.00, '2025-07-18', 2, 1, NULL, '2025-07-18 23:34:04', '2025-07-18 23:34:04'),
(3, '6', 1, 'Income', 33.00, '2025-07-23', 3, 1, NULL, '2025-08-04 23:57:27', '2025-08-04 23:57:27');

-- --------------------------------------------------------

--
-- Table structure for table `package_details`
--

CREATE TABLE `package_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `editing_package_id` bigint(20) UNSIGNED NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `rate` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_details`
--

INSERT INTO `package_details` (`id`, `company_id`, `editing_package_id`, `service_name`, `rate`, `quantity`, `total`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 's1', 111.00, 2, 222.00, 1, 12, NULL, NULL, NULL, '2025-07-21 07:14:34', '2025-07-21 07:14:34'),
(2, 1, 1, 's2', 234.00, 1, 234.00, 1, 12, NULL, NULL, NULL, '2025-07-21 07:14:34', '2025-07-21 07:14:34'),
(3, 1, 2, 'rewr', 2.00, 34, 68.00, 1, 12, NULL, NULL, NULL, '2025-07-21 09:55:59', '2025-07-21 09:55:59'),
(4, 1, 3, '8', 7000.00, 2, 14000.00, 1, 12, NULL, NULL, NULL, '2025-08-05 19:30:37', '2025-08-05 19:30:37');

-- --------------------------------------------------------

--
-- Table structure for table `package_services`
--

CREATE TABLE `package_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `package_id` varchar(100) NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `package_type` varchar(255) DEFAULT NULL,
  `ceremony_name` varchar(255) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package_services`
--

INSERT INTO `package_services` (`id`, `package_id`, `company_id`, `package_type`, `ceremony_name`, `services`, `qty`, `price`, `total`, `grand_total`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 1, 'Event', '4', '1', 1, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:10:55', '2025-07-09 10:10:55'),
(2, '2', 1, 'Event', '1', '2', 20, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:14:59', '2025-07-09 10:14:59'),
(3, '2', 1, 'Event', '2', '1', 1, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:14:59', '2025-07-09 10:14:59'),
(4, '3', 1, 'Ceremony', '3', '1', 2, 200000.00, 400000.00, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:17:09', '2025-07-09 10:17:09'),
(5, '3', 1, 'Ceremony', '3', '2', 2, 15000.00, 30000.00, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 10:17:09', '2025-07-09 10:17:09'),
(6, '4', 1, 'Ceremony', '1', '3', 2, 10000.00, 20000.00, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 08:26:59', '2025-07-14 08:26:59'),
(7, '4', 1, 'Ceremony', '1', '2', 2, 15000.00, 30000.00, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 08:26:59', '2025-07-14 08:26:59'),
(8, '4', 1, 'Ceremony', '7', '1', 1, 200000.00, 200000.00, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 08:26:59', '2025-07-14 08:26:59');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `postproductions`
--

CREATE TABLE `postproductions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ceremony_id` bigint(20) UNSIGNED NOT NULL,
  `crew_id` bigint(20) UNSIGNED NOT NULL,
  `editor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `service_id` varchar(255) NOT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `file_location` varchar(100) DEFAULT NULL,
  `upload_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `deliverd_date` date DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `deliverd_status` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `postproductions`
--

INSERT INTO `postproductions` (`id`, `company_id`, `event_id`, `ceremony_id`, `crew_id`, `editor_id`, `service_id`, `file_name`, `file_location`, `upload_date`, `due_date`, `deliverd_date`, `remarks`, `deliverd_status`, `status`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 2, 1, 1, 'Photography', NULL, NULL, '2025-07-10', '2025-07-25', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-10 12:21:55', '2025-07-10 12:21:55'),
(2, 1, 6, 1, 1, 1, 'Videography', 'fileName', 'location', '2025-07-11', '2025-07-23', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-10 12:22:34', '2025-07-10 12:33:28'),
(3, 1, 6, 1, 1, 1, 'Videography', 'file', 'locate', '2025-07-11', '2025-07-18', '2025-07-10', NULL, 1, 1, 12, NULL, NULL, '2025-07-10 12:34:06', '2025-07-10 12:34:20'),
(4, 1, 6, 1, 1, 1, 'Videography', NULL, NULL, '2025-07-11', '2025-07-29', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-11 06:49:51', '2025-07-11 06:49:51'),
(5, 1, 3, 4, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 09:27:52', '2025-07-15 09:27:52'),
(6, 1, 3, 4, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 09:29:16', '2025-07-15 09:29:16'),
(7, 1, 1, 2, 1, NULL, 'Photography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 09:51:49', '2025-07-15 09:51:49'),
(8, 1, 3, 4, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 10:06:02', '2025-07-15 10:06:02'),
(9, 1, 1, 1, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 10:23:20', '2025-07-15 10:23:20'),
(10, 1, 2, 3, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 10:25:31', '2025-07-15 10:25:31'),
(11, 1, 3, 4, 1, NULL, 'Videography', NULL, NULL, '2025-07-15', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-15 10:46:49', '2025-07-15 10:46:49'),
(12, 1, 1, 1, 1, NULL, 'Videography', NULL, NULL, '2025-07-18', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-18 19:02:31', '2025-07-18 19:02:31'),
(13, 1, 3, 4, 1, NULL, 'Photography', NULL, NULL, '2025-07-18', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-18 19:06:04', '2025-07-18 19:06:04'),
(14, 1, 3, 4, 1, NULL, 'Photography', NULL, NULL, '2025-07-18', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-18 19:13:49', '2025-07-18 19:13:49'),
(15, 1, 2, 3, 6, NULL, 'Photography', NULL, NULL, '2025-07-18', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-18 23:48:29', '2025-07-18 23:48:29'),
(16, 1, 1, 1, 2, NULL, 'Videography', NULL, NULL, '2025-07-18', NULL, NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-19 00:39:07', '2025-07-19 00:39:07'),
(17, 1, 27, 4, 3, 3, 'Drone', NULL, 'HDD1', '2025-07-28', '2025-08-02', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-28 19:14:35', '2025-07-28 19:14:35'),
(18, 1, 27, 4, 3, 3, 'Drone', 'lkjk', 'jlk', '2025-07-31', '2025-08-02', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-29 19:54:22', '2025-07-29 19:54:22'),
(19, 1, 8, 3, 1, 3, 'Videography', 'PDF', 'PenDrive', '2025-08-01', '2025-08-02', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-29 19:57:57', '2025-07-29 19:57:57'),
(20, 1, 22, 3, 6, 3, 'Photography', 'PDF', 'PenDrive', '2025-07-29', '2025-08-01', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-07-29 21:27:47', '2025-07-29 21:27:47'),
(21, 1, 41, 4, 4, 3, 'Candid Photography', 'HDD', 'd drive', '2025-08-05', '2025-08-13', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-08-04 23:59:12', '2025-08-04 23:59:12'),
(22, 1, 42, 4, 2, 1, 'Photography', 'HDD', 'd drive', '2025-08-05', '2025-08-15', NULL, NULL, 0, 1, 12, NULL, NULL, '2025-08-05 18:53:54', '2025-08-05 18:53:54');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_format`
--

CREATE TABLE `quotation_format` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `header_text` text DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_format`
--

INSERT INTO `quotation_format` (`id`, `company_id`, `title`, `header_text`, `footer_text`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'IndiCorp QuotationTitle', 'This is Header', 'This is Footer', 1, NULL, NULL, NULL, NULL, '2025-07-09 10:18:21', '2025-07-09 10:18:21'),
(2, 1, 'IndiCorp 2ndQuotationTitle', '<div><font color=\"#0000ff\">Dear Rahul,</font></div><div><font color=\"#0000ff\"><br></font></div><div><font color=\"#0000ff\">📸 Quotation for Photography Services&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Studio Name: PhotoCorp Studio&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Event: Wedding Shoot&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Quotation Date: 16 Jul 2025</font></div>', '<div><font color=\"#1e90ff\">Thank you for considering PhotoCorp Studio for your special moments.</font></div><div><font color=\"#1e90ff\">📍 Address: 123 Studio Lane, Creative City, India</font></div><div><font color=\"#1e90ff\">📞 Phone: +91-98765-43210 | ✉️ Email: contact@photocorpstudio.com</font></div><div><font color=\"#1e90ff\">This quotation is valid for 7 days from the date of issue.</font></div><div><br></div>', 1, NULL, 12, NULL, NULL, '2025-07-09 10:18:58', '2025-07-16 07:59:26'),
(3, 1, 'Quotation Format 1', '<blockquote data-start=\"776\" data-end=\"893\"><p data-start=\"778\" data-end=\"893\"><strong data-start=\"778\" data-end=\"820\">Photography Quotation for [Wedding Shoot]</strong><br data-start=\"820\" data-end=\"823\">\r\nOffered by [IndiCorp]<br data-start=\"854\" data-end=\"857\"><br></p>\r\n</blockquote>', 'Thank you for considering <strong data-start=\"256\" data-end=\"278\">[IndiCorp]</strong>.<br data-start=\"279\" data-end=\"282\">\r\n📍 [G-5 Sector 63 Noida] | 📞 [8377825678] | ✉️ [sales@indicorpit.com] | 🌐 [www.indicorpit.com]<br data-start=\"363\" data-end=\"366\">\r\n<em data-start=\"368\" data-end=\"420\">We look forward to capturing your special moments!</em>', 1, NULL, NULL, NULL, NULL, '2025-07-10 13:17:16', '2025-07-10 13:17:16'),
(8, 1, 'New Wedding', '<strong data-start=\"78\" data-end=\"103\">Dear [name],</strong><br data-start=\"103\" data-end=\"106\">\r\nThank you for considering us to capture your special moments. Please find your personalized photography quotation below.', '<ol data-start=\"273\" data-end=\"1931\"><li data-start=\"273\" data-end=\"466\"><p data-start=\"276\" data-end=\"466\"><strong data-start=\"276\" data-end=\"297\">Booking &amp; Payment</strong><br data-start=\"297\" data-end=\"300\">\r\nA 30% non-refundable deposit is required to secure the booking. The remaining balance is due on or before the day of the shoot, unless otherwise agreed in writing.</p>\r\n</li>\r\n<li data-start=\"468\" data-end=\"685\">\r\n<p data-start=\"471\" data-end=\"685\"><strong data-start=\"471\" data-end=\"494\">Cancellation Policy</strong><br data-start=\"494\" data-end=\"497\">\r\nCancellations must be made in writing. If canceled more than 7 days before the shoot, no further payment is required. Cancellations made within 7 days will require 50% of the total fee.</p>\r\n</li>\r\n<li data-start=\"687\" data-end=\"877\">\r\n<p data-start=\"690\" data-end=\"877\"><strong data-start=\"690\" data-end=\"711\">Delivery Timeline</strong><br data-start=\"711\" data-end=\"714\">\r\nFinal edited images will be delivered within 10–14 business days from the shoot date, unless stated otherwise. Rush delivery is available for an additional fee.</p>\r\n</li>\r\n<li data-start=\"879\" data-end=\"1158\">\r\n<p data-start=\"882\" data-end=\"1158\"><strong data-start=\"882\" data-end=\"898\">Image Rights</strong><br data-start=\"898\" data-end=\"901\">\r\nThe photographer retains copyright of all images. Clients receive usage rights for personal or agreed commercial use. Images may be used by the photographer for portfolio, website, and promotional purposes unless the client requests otherwise in writing.</p>\r\n</li>\r\n<li data-start=\"1160\" data-end=\"1323\">\r\n<p data-start=\"1163\" data-end=\"1323\"><strong data-start=\"1163\" data-end=\"1185\">Client Cooperation</strong><br data-start=\"1185\" data-end=\"1188\">\r\nThe client agrees to ensure cooperation of all participants and to notify the photographer of key moments or individuals to capture.</p>\r\n</li>\r\n<li data-start=\"1325\" data-end=\"1528\">\r\n<p data-start=\"1328\" data-end=\"1528\"><strong data-start=\"1328\" data-end=\"1356\">Image Editing &amp; Requests</strong><br data-start=\"1356\" data-end=\"1359\">\r\nBasic editing (color correction, cropping, etc.) is included. Additional retouching (e.g., skin smoothing, object removal) is available at an extra cost upon request.</p>\r\n</li>\r\n<li data-start=\"1530\" data-end=\"1739\">\r\n<p data-start=\"1533\" data-end=\"1739\"><strong data-start=\"1533\" data-end=\"1571\">Weather &amp; Unforeseen Circumstances</strong><br data-start=\"1571\" data-end=\"1574\">\r\nThe photographer is not liable for acts beyond control (e.g., weather, venue restrictions). In such cases, a reschedule may be offered without additional charges.</p>\r\n</li>\r\n<li data-start=\"1741\" data-end=\"1931\">\r\n<p data-start=\"1744\" data-end=\"1931\"><strong data-start=\"1744\" data-end=\"1757\">Liability</strong><br data-start=\"1757\" data-end=\"1760\">\r\nWhile every effort is made to produce the highest quality images, the photographer shall not be liable for missed shots, technical failures, or other unforeseen events.</p>\r\n</li>\r\n</ol>\r\n<hr data-start=\"1933\" data-end=\"1936\">', 1, NULL, 12, NULL, NULL, '2025-07-19 00:15:41', '2025-07-25 19:21:05'),
(9, 1, 'Wedding new', '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\">Dear [customer name],</strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 1, NULL, 12, NULL, NULL, '2025-07-19 00:21:45', '2025-07-29 20:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_format_logs`
--

CREATE TABLE `quotation_format_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_qfId` varchar(255) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `header_text` text DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_format_logs`
--

INSERT INTO `quotation_format_logs` (`id`, `tbl_qfId`, `title`, `company_id`, `header_text`, `footer_text`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2', 'IndiCorp 2ndQuotationTitle', 1, '<font color=\"#8a2be2\">This is 2nd Header</font>', '<font color=\"#ffd700\">This is 2nd Footer</font>', 1, NULL, NULL, NULL, NULL, '2025-07-10 05:16:40', '2025-07-10 05:16:40'),
(2, '2', 'IndiCorp 2ndQuotationTitle', 1, '<font color=\"#8a2be2\">This is 2nd HeaderUp</font>', '<font color=\"#ffd700\">This is 2nd FooterUP</font>', 1, NULL, 12, NULL, NULL, '2025-07-10 05:16:55', '2025-07-10 05:16:55'),
(3, '2', 'IndiCorp 2ndQuotationTitle', 1, '<font color=\"#8a2be2\">This is 2nd HeaderUp</font>', '<font color=\"#ffd700\">This is 2nd FooterUP</font>', 1, NULL, 12, NULL, NULL, '2025-07-16 07:59:25', '2025-07-16 07:59:25'),
(4, '6', 'fef', 1, 'ferf', 'rer', 1, NULL, NULL, NULL, NULL, '2025-07-18 20:27:00', '2025-07-18 20:27:00'),
(5, '7', 'Demotest', 1, 'Demotest1', 'Demotest3', 1, NULL, NULL, NULL, NULL, '2025-07-18 20:39:44', '2025-07-18 20:39:44'),
(6, '7', 'Demotest', 1, 'Demotest1up', 'Demotest3up', 1, NULL, 12, NULL, NULL, '2025-07-18 20:39:56', '2025-07-18 20:39:56'),
(7, '7', 'Demotest', 1, 'Demotest1up', 'Demotest3up', 1, NULL, 12, NULL, NULL, '2025-07-18 20:43:41', '2025-07-18 20:43:41'),
(8, '8', 'ghgt', 1, 'htt', 'ht', 1, NULL, NULL, NULL, NULL, '2025-07-25 19:21:05', '2025-07-25 19:21:05'),
(9, '9', 'gtr', 1, 'gt', 'tyty', 1, NULL, NULL, NULL, NULL, '2025-07-25 19:24:19', '2025-07-25 19:24:19'),
(10, '9', 'Wedding new', 1, '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\">Dear [name],</strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 1, NULL, 12, NULL, NULL, '2025-07-29 20:32:27', '2025-07-29 20:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_services`
--

CREATE TABLE `quotation_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quotation_id` varchar(100) NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `quotation_type` varchar(255) DEFAULT NULL,
  `ceremony_name` varchar(255) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_services`
--

INSERT INTO `quotation_services` (`id`, `quotation_id`, `company_id`, `quotation_type`, `ceremony_name`, `services`, `qty`, `price`, `total`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '1', 1, 'Event', '3', '1', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:00:22', '2025-07-09 11:00:22'),
(2, '1', 1, 'Event', '3', '1', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:00:22', '2025-07-09 11:00:22'),
(3, '2', 1, 'Ceremony', '1', '2', 1, 15000.00, 15000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 11:02:05', '2025-07-09 11:02:05'),
(4, '2', 1, 'Ceremony', '1', '1', 2, 200000.00, 400000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 11:02:05', '2025-07-09 11:02:05'),
(5, '3', 1, 'Event', '1', '2', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:03:46', '2025-07-09 11:03:46'),
(6, '4', 1, 'Event', '3', '1', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:05:35', '2025-07-09 11:05:35'),
(7, '5', 1, 'Event', '4', '1', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 10:04:35', '2025-07-11 10:04:35'),
(8, '6', 1, 'Ceremony', '3', '1', 20, 200000.00, 400000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:08:01', '2025-07-11 10:08:01'),
(9, '6', 1, 'Ceremony', '3', '2', 1, 15000.00, 30000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:08:01', '2025-07-11 10:08:01'),
(10, '7', 1, 'Event', '4', '1', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 10:12:36', '2025-07-11 10:12:36'),
(11, '7', 1, 'Event', '5', '2', 3, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 10:12:36', '2025-07-11 10:12:36'),
(12, '8', 1, 'Ceremony', '1', '1', 2, 200000.00, 400000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:18:18', '2025-07-11 10:18:18'),
(13, '8', 1, 'Ceremony', '1', '2', 1, 15000.00, 15000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:18:18', '2025-07-11 10:18:18'),
(14, '8', 1, 'Ceremony', '3', '1', 3, 200000.00, 600000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:18:18', '2025-07-11 10:18:18'),
(15, '9', 1, 'Package', '4', '1', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 08:07:20', '2025-07-12 08:07:20'),
(16, '10', 1, 'Event', '1', '1', 10, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-16 08:00:38', '2025-07-16 08:00:38'),
(17, '11', 1, 'Ceremony', '5', '2', 4, 15000.00, 60000.00, 1, 12, NULL, NULL, NULL, '2025-07-16 08:01:38', '2025-07-16 08:01:38'),
(18, '12', 1, 'Event', '5', '2', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 22:54:24', '2025-07-18 22:54:24'),
(19, '13', 1, 'Event', '4', '3', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 22:58:47', '2025-07-18 22:58:47'),
(20, '14', 1, 'Package', '7', '1', 2, 200000.00, 400000.00, 1, 12, NULL, NULL, NULL, '2025-07-18 23:00:43', '2025-07-18 23:00:43'),
(21, '14', 1, 'Package', '3', '2', 2, 15000.00, 30000.00, 1, 12, NULL, NULL, NULL, '2025-07-18 23:00:43', '2025-07-18 23:00:43'),
(22, '15', 1, 'Event', '4', '4', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 19:30:41', '2025-07-25 19:30:41'),
(23, '15', 1, 'Event', '4', '3', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 19:30:41', '2025-07-25 19:30:41'),
(24, '16', 1, 'Package', '4', '1', 3, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-28 18:56:01', '2025-07-28 18:56:01'),
(25, '16', 1, 'Package', '4', '2', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-28 18:56:01', '2025-07-28 18:56:01'),
(26, '17', 1, 'Package', '4', '1', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-29 20:33:23', '2025-07-29 20:33:23'),
(27, '18', 1, 'Package', '4', '1', 3, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-04 23:28:51', '2025-08-04 23:28:51'),
(28, '18', 1, 'Package', '4', '4', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-04 23:28:51', '2025-08-04 23:28:51'),
(29, '19', 1, 'Package', '4', '1', 2, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-05 18:36:08', '2025-08-05 18:36:08'),
(30, '19', 1, 'Package', '4', '2', 3, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-05 18:36:08', '2025-08-05 18:36:08'),
(31, '19', 1, 'Package', '10', '3', 1, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-05 18:36:08', '2025-08-05 18:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `register_user`
--

CREATE TABLE `register_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `studio_name` varchar(200) NOT NULL,
  `contact_person` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `plan_password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register_user`
--

INSERT INTO `register_user` (`id`, `studio_name`, `contact_person`, `email`, `mobile`, `address`, `remarks`, `email_verified_at`, `password`, `plan_password`, `remember_token`, `status`, `created_at`, `updated_at`) VALUES
(1, 'RS PhotoStudio', 'Sonal', 'sonu@gmail.com', '6754965879', 'Raipur', NULL, NULL, '$2y$12$Cyq/c30e32e7Pm8lG.tCxuFq8xGeu/oKOk6rBRtCP/q4jdKdDbHxq', 'uwjpqI', NULL, 1, '2025-07-10 11:31:03', '2025-07-10 11:31:03');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3WwxJgtC9zJwMtr2izTQhRSZ2Pn91fWhLBbSLiDx', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVo0SVVrNmhtejNKazAwVlJqaVdubE55dTNzZFA4aGE3Z3MwOFBzMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvTGFyYXZlbFBob3RvQ29ycC9wdWJsaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1739534919),
('BZerPOI3WtIS2mCCgs1Qui5gbUTrRoBBgwe2ONfR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 Edg/133.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidVh4NUtCdmxrdHNFUHhPcnRoRkM1b01NdjZpSDg3eVVnU0w3SEtVWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1739532254),
('EexTkMFbXEFiBmXjoogmrzP4B7DjY2EO3QnRR7ir', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 Edg/133.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3EweEViaG5BVzExWnJISVB6bHJrSVVPU1Nsdm9lRE1lNG1ZWVBJRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1739534168),
('EMfheYgBEXRfXqWLlfeuS3sRpNspc0fSJ2OvRTlr', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVQ3c0hzTGRvTTRQWWFQVEFINkdkM015a1ZmQ00xWWJJRmU2SE5BZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvTGFyYXZlbFBob3RvQ29ycC9wdWJsaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1739760294),
('LajObznNfIbtMCJD8Bk3Wezf0nfIc6dEI7kPV4EL', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibDdBdmRvUTJ3blp0Q2RtQ3ZNb1QwMlRpbUxYdTZCajhhenh4VjRHdyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvTGFyYXZlbFBob3RvQ29ycC9wdWJsaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1739534150),
('tCG5iMXPydvys2NKD6xhfxZpPIup420ShXPanHdu', NULL, '::1', 'PostmanRuntime/7.43.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUUdXbEw2ZGNNUTREamJuMEk2Nk50bnVFazdUa1hmRE1pcTd1SFhhOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTQ6Imh0dHA6Ly9sb2NhbGhvc3QvTGFyYXZlbFBob3RvQ29ycC9wdWJsaWMvYXBpL2N1c3RvbWVycyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1739537671),
('wQMcbFAOdxJTvKuBm4ppPoc9JbOuiiqELUsakWJs', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGRrRnBRVkFibjd0N3NKSk1FYlF3Z25pOWxFRmNVTUs2T2ZDb1BLUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3QvTGFyYXZlbFBob3RvQ29ycC9wdWJsaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1739768344),
('zynustg1xjbFpALiDuGaFDwzKD7IY14hKbIxMBBT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOG9HY2RBQ0VkbjJSdW5NV2c0QklBV2JkcHVVRjVJdlJWUGNaMjVCayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1739532255);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_counter_customer`
--

CREATE TABLE `tbl_counter_customer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_mobile` varchar(15) NOT NULL,
  `customer_email` varchar(50) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_counter_entry`
--

CREATE TABLE `tbl_counter_entry` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `counter_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL,
  `advance` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `remarks` text NOT NULL,
  `office_type` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_counter_entry_details`
--

CREATE TABLE `tbl_counter_entry_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `counter_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `printing_name` varchar(30) NOT NULL,
  `print_size` varchar(50) NOT NULL,
  `print_type` varchar(50) NOT NULL,
  `charges` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total_charges` decimal(10,2) NOT NULL,
  `delivered_date` date NOT NULL,
  `office_type` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_counter_entry_payment`
--

CREATE TABLE `tbl_counter_entry_payment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `counter_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `advance` decimal(10,2) NOT NULL,
  `remarks` text NOT NULL,
  `payment_date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_event_payments`
--

CREATE TABLE `tbl_customer_event_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tblevent_id` varchar(100) NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `customer_id` varchar(20) DEFAULT NULL,
  `advanced_taken` int(11) NOT NULL,
  `discount` int(11) DEFAULT NULL,
  `bill_amount` int(11) NOT NULL,
  `balance_amount` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_customer_event_payments`
--

INSERT INTO `tbl_customer_event_payments` (`id`, `tblevent_id`, `company_id`, `event_id`, `customer_id`, `advanced_taken`, `discount`, `bill_amount`, `balance_amount`, `remarks`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2', '1', '1', '1', 0, NULL, 23000, 23000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:38:34', '2025-07-09 11:38:34'),
(2, '5', '1', '3', NULL, 200, 10, 200000, 199790, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:45:00', '2025-07-09 11:45:00'),
(3, '6', '1', '1', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 12:08:22', '2025-07-09 12:08:22'),
(4, '8', '1', '2', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 12:42:20', '2025-07-09 12:42:20'),
(5, '9', '1', '1', '1', 0, NULL, 23000, 23000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:31:40', '2025-07-10 05:31:40'),
(6, '10', '1', '1', '1', 0, 12, 300000, 299988, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:47:53', '2025-07-10 05:47:53'),
(7, '11', '1', '2', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:55:15', '2025-07-10 05:55:15'),
(8, '12', '1', '2', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:55:57', '2025-07-10 05:55:57'),
(9, '13', '1', '2', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:56:50', '2025-07-10 05:56:50'),
(10, '14', '1', '2', '1', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:00:08', '2025-07-10 06:00:08'),
(11, '15', '1', '1', '2', 0, NULL, 20000, 20000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:01:15', '2025-07-10 06:01:15'),
(12, '16', '1', '2', '2', 0, NULL, 200000, 200000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:09:47', '2025-07-10 06:09:47'),
(13, '17', '1', '1', '2', 0, NULL, 2000, 2000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 07:54:24', '2025-07-10 07:54:24'),
(14, '18', '1', '3', '1', 0, NULL, 2000, 2000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 08:03:12', '2025-07-10 08:03:12'),
(15, '19', '1', '1', NULL, 0, NULL, 100000, 100000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 09:40:15', '2025-07-12 09:40:15'),
(16, '20', '1', '1', '1', 0, NULL, 1200000, 1200000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:40:46', '2025-07-14 12:40:46'),
(17, '21', '1', '1', '1', 0, NULL, 240000, 240000, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:42:51', '2025-07-14 12:42:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_editing_order_booking`
--

CREATE TABLE `tbl_editing_order_booking` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `com_business_address_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `event_name` varchar(100) DEFAULT NULL,
  `event_for` varchar(100) DEFAULT NULL,
  `grandTotal` decimal(10,2) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `advance` decimal(10,2) DEFAULT NULL,
  `finalTotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_editing_order_booking`
--

INSERT INTO `tbl_editing_order_booking` (`id`, `company_id`, `order_id`, `com_business_address_id`, `customer_id`, `event_name`, `event_for`, `grandTotal`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `discount`, `advance`, `finalTotal`) VALUES
(1, 1, 'EDO1', 2, 5, '3', 'Wedding Shoot', 0.00, 1, 12, 12, NULL, NULL, '2025-07-28 22:42:19', '2025-07-28 22:45:11', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_editing_order_booking_details`
--

CREATE TABLE `tbl_editing_order_booking_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `editing_order_id` varchar(50) DEFAULT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `file_no` varchar(100) DEFAULT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_received_in` varchar(100) DEFAULT NULL,
  `file_received_date` date DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `file_location` varchar(500) DEFAULT NULL,
  `remarks` varchar(200) DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `package_name` varchar(150) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_editing_order_booking_details`
--

INSERT INTO `tbl_editing_order_booking_details` (`id`, `company_id`, `editing_order_id`, `customer_id`, `file_no`, `file_type`, `file_received_in`, `file_received_date`, `file_name`, `file_location`, `remarks`, `service_type`, `package_name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, '1', 5, '2', 'Album', 'Zip', '2025-07-30', 'Wedding File', 'Wood Castle', 'edit', 'Service', NULL, 1, 12, 12, NULL, NULL, '2025-07-28 22:42:19', '2025-07-28 22:47:12'),
(2, 1, '1', 5, '24', 'Zig', 'folder', NULL, 'HaldiCeremony', 'Raj Mahal', NULL, 'Package', '1', 1, 12, 12, NULL, NULL, '2025-07-28 22:43:48', '2025-07-28 22:57:03'),
(3, 1, '1', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 12, NULL, NULL, '2025-07-28 22:45:11', '2025-07-28 22:45:11');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_editing_order_booking_service_details`
--

CREATE TABLE `tbl_editing_order_booking_service_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `editing_order_id` int(10) UNSIGNED DEFAULT NULL,
  `editor_details_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `services` varchar(100) DEFAULT NULL,
  `quantity` int(10) UNSIGNED DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `editor_name` varchar(100) DEFAULT NULL,
  `editor_assign_date` date DEFAULT NULL,
  `editor_delivered_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `advance` decimal(10,2) DEFAULT NULL,
  `crew_name` varchar(255) DEFAULT NULL,
  `retention` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_editing_order_booking_service_details`
--

INSERT INTO `tbl_editing_order_booking_service_details` (`id`, `company_id`, `editing_order_id`, `editor_details_id`, `customer_id`, `service_type`, `services`, `quantity`, `price`, `total`, `editor_name`, `editor_assign_date`, `editor_delivered_date`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `discount`, `advance`, `crew_name`, `retention`) VALUES
(1, 1, 1, 1, 5, 'Service', '2', 3, 50000.00, 150000.00, '3', '2025-07-29', '2025-08-01', 1, 12, NULL, NULL, '2025-07-28 22:47:12', '2025-07-28 22:42:19', '2025-07-28 22:47:12', NULL, NULL, NULL, NULL),
(2, 1, 1, 2, 5, 'Package', 's1', 2, 111.00, 222.00, '4', NULL, NULL, 1, 12, NULL, NULL, '2025-07-28 22:57:03', '2025-07-28 22:43:48', '2025-07-28 22:57:03', NULL, NULL, NULL, NULL),
(3, 1, 1, 2, 5, 'Package', 's2', 1, 234.00, 234.00, '1', NULL, NULL, 1, 12, NULL, NULL, '2025-07-28 22:57:03', '2025-07-28 22:43:48', '2025-07-28 22:57:03', NULL, NULL, NULL, NULL),
(4, 1, 1, 1, 5, 'Service', 'Photography', 2, 50000.00, 100000.00, '3', '2025-07-29', '2025-08-01', 1, 12, NULL, NULL, NULL, '2025-07-28 22:47:12', '2025-07-28 22:47:12', NULL, NULL, NULL, NULL),
(5, 1, 1, 2, 5, 'Package', 's1', 4, 111.00, 444.00, '4', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-28 22:57:03', '2025-07-28 22:57:03', NULL, NULL, NULL, NULL),
(6, 1, 1, 2, 5, 'Package', 's2', 1, 234.00, 234.00, '1', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-28 22:57:03', '2025-07-28 22:57:03', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_events`
--

CREATE TABLE `tbl_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `com_business_address_id` int(11) NOT NULL,
  `customer_id` varchar(20) DEFAULT NULL,
  `event_id` varchar(100) NOT NULL,
  `quotation_id` varchar(20) DEFAULT NULL,
  `enquiry_id` varchar(20) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(15) DEFAULT NULL,
  `event_name` varchar(100) NOT NULL,
  `bill_amount` decimal(10,2) DEFAULT NULL,
  `advanced_taken` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `balance_amount` decimal(10,2) DEFAULT NULL,
  `event_for` varchar(100) DEFAULT NULL,
  `event_status` varchar(50) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `album_type` varchar(50) DEFAULT NULL,
  `no_of_sheets` int(11) DEFAULT NULL,
  `photo_print_no` int(11) DEFAULT NULL,
  `media_print` varchar(50) DEFAULT NULL,
  `no_of_photos` int(11) DEFAULT NULL,
  `post_prodction_remarks` text DEFAULT NULL,
  `cover_type` varchar(50) DEFAULT NULL,
  `photo_print_size` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bride_name` varchar(100) DEFAULT NULL,
  `groom_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_events`
--

INSERT INTO `tbl_events` (`id`, `company_id`, `com_business_address_id`, `customer_id`, `event_id`, `quotation_id`, `enquiry_id`, `customer_name`, `customer_phone`, `event_name`, `bill_amount`, `advanced_taken`, `discount`, `balance_amount`, `event_for`, `event_status`, `remark`, `album_type`, `no_of_sheets`, `photo_print_no`, `media_print`, `no_of_photos`, `post_prodction_remarks`, `cover_type`, `photo_print_size`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `bride_name`, `groom_name`) VALUES
(1, '1', 0, '1', 'EVT1', NULL, NULL, NULL, '6894398667', '2', 200000.00, NULL, NULL, 200000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:36:14', '2025-07-09 11:36:14', NULL, NULL),
(2, '1', 0, '1', 'EVT2', NULL, NULL, NULL, '6894398667', '1', 23000.00, 0.00, NULL, 23000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:38:34', '2025-07-09 11:38:34', NULL, NULL),
(3, '1', 0, NULL, 'EVT3', NULL, NULL, NULL, '6849564796', '3', 200000.00, 200.00, 10.00, 199790.00, NULL, 'Booked', NULL, '2', 2, 3, '1', 1, NULL, '1', '1', 1, 12, NULL, NULL, NULL, '2025-07-09 11:43:14', '2025-07-09 11:43:14', NULL, NULL),
(4, '1', 0, NULL, 'EVT3', NULL, NULL, NULL, '6849564796', '3', 200000.00, 200.00, 10.00, 199790.00, NULL, 'Booked', NULL, '2', 2, 3, '1', 1, NULL, '1', '1', 1, 12, NULL, NULL, NULL, '2025-07-09 11:43:41', '2025-07-09 11:43:41', NULL, NULL),
(5, '1', 0, '1', 'EVT3', NULL, NULL, 'kb', '6894398667', '3', 200000.00, 200.00, 10.00, 199790.00, 'Testing', 'Booked', NULL, '2', 2, 3, '1', 1, NULL, '1', '1', 1, 12, 12, NULL, NULL, '2025-07-09 11:45:00', '2025-07-09 11:54:22', NULL, NULL),
(6, '1', 0, '1', 'EVT4', NULL, NULL, 'kb', '6894398667', '1', 20000.00, 0.00, NULL, 20000.00, 'Couple', 'Booked', NULL, '1', 3, NULL, NULL, 3, NULL, NULL, '1', 1, 12, 12, NULL, NULL, '2025-07-09 12:08:22', '2025-07-09 12:08:53', NULL, NULL),
(7, '1', 0, '1', 'EVT5', NULL, '7', NULL, '6894398667', '2', 20000.00, NULL, NULL, 20000.00, 'Birth', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 12:42:08', '2025-07-09 12:42:08', NULL, NULL),
(8, '1', 0, '1', 'EVT5', NULL, '7', NULL, '6894398667', '2', 20000.00, 0.00, NULL, 20000.00, 'Birth', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 12:42:20', '2025-07-09 12:42:20', NULL, NULL),
(9, '1', 0, '1', 'EVT6', NULL, NULL, 'kb', '6894398667', '1', 23000.00, 0.00, NULL, 23000.00, 'Wedding', 'Booked', 'RemarkUpdated', '2', NULL, NULL, NULL, 2, NULL, NULL, '1', 1, 12, 12, NULL, NULL, '2025-07-10 05:31:40', '2025-07-10 05:35:48', NULL, NULL),
(10, '1', 0, '1', 'EVT7', NULL, '1', NULL, '6894398667', '1', 300000.00, 26200.00, 12.00, 273788.00, 'Couple', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:47:53', '2025-07-10 11:06:21', NULL, NULL),
(11, '1', 0, '1', 'EVT8', NULL, '7', 'Kashish', '6894398667', '2', 20000.00, 0.00, NULL, 20000.00, 'Couple', 'Booked', NULL, '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-10 05:55:15', '2025-07-10 07:26:46', NULL, NULL),
(12, '1', 0, '1', 'EVT9', NULL, '7', NULL, '6894398667', '2', 20000.00, 0.00, NULL, 20000.00, 'Couple', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:55:57', '2025-07-10 05:55:57', NULL, NULL),
(13, '1', 0, '1', 'EVT10', NULL, '7', NULL, '6894398667', '2', 20000.00, 0.00, NULL, 20000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:56:50', '2025-07-10 05:56:50', NULL, NULL),
(14, '1', 0, '1', 'EVT11', NULL, '7', NULL, '6894398667', '2', 20000.00, 0.00, NULL, 20000.00, 'Neha', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:00:08', '2025-07-10 06:00:08', NULL, NULL),
(15, '1', 0, '2', 'EVT12', NULL, '6', NULL, '8769865875', '1', 20000.00, 20.00, NULL, 19980.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:01:15', '2025-07-10 12:35:39', NULL, NULL),
(16, '1', 0, '2', 'EVT13', '4', NULL, NULL, '8769865875', '2', 200000.00, 0.00, NULL, 200000.00, 'Birth', 'Booked', 'QuotationEventFormat', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:09:47', '2025-07-10 06:09:47', NULL, NULL),
(17, '1', 0, '2', 'EVT14', NULL, NULL, NULL, '8769865875', '1', 2000.00, 0.00, NULL, 2000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 07:54:24', '2025-07-10 07:54:24', NULL, NULL),
(18, '1', 0, '1', 'EVT15', NULL, NULL, NULL, '6894398667', '3', 2000.00, 0.00, NULL, 2000.00, 'demo', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 08:03:12', '2025-07-10 08:03:12', NULL, NULL),
(19, '1', 1, '4', 'EVT16', '2', NULL, 'Kb', '6989465756', '1', 100000.00, 0.00, NULL, 100000.00, 'demo', 'Delivered', NULL, '2', 2, 3, '1', 1, NULL, '1', '1', 1, 12, 12, NULL, NULL, '2025-07-12 09:40:15', '2025-07-18 22:56:46', NULL, NULL),
(20, '1', 1, '1', 'EVT17', NULL, NULL, NULL, '6894398667', '1', 1200000.00, 0.00, NULL, 1200000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:40:46', '2025-07-14 12:40:46', NULL, NULL),
(21, '1', 2, '1', 'EVT18', NULL, '14', NULL, '6894398667', '1', 240000.00, 0.00, NULL, 240000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:42:51', '2025-07-14 12:42:51', NULL, NULL),
(22, '1', 1, '1', 'EVTIND19', NULL, NULL, 'Kamendra Singh', '9793925810', '2', 40000.00, 0.00, NULL, 40000.00, 'Raj', 'Booked', NULL, '3', NULL, NULL, '1', NULL, NULL, NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-18 17:26:57', '2025-07-18 22:16:17', NULL, NULL),
(23, '1', 1, '2', 'EVTIND20', NULL, NULL, NULL, '8769865875', '3', 2500.00, 0.00, NULL, 2500.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 23:02:17', '2025-07-18 23:02:17', NULL, NULL),
(24, '1', 1, '2', 'EVTIND21', '4', NULL, NULL, '8769865875', '2', 200000.00, 0.00, NULL, 200000.00, 'test', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 23:04:05', '2025-07-18 23:04:05', NULL, NULL),
(25, '1', 1, '6', 'EVTIND22', NULL, NULL, NULL, '6843964575', '3', 2340.00, 0.00, NULL, 2340.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-23 07:27:58', '2025-07-23 07:27:58', NULL, NULL),
(26, '1', 1, '5', 'EVTIND23', NULL, NULL, NULL, '6879854765', '2', 23.00, 0.00, NULL, 23.00, 'fsdaw', 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 14:12:29', '2025-07-25 14:12:29', NULL, NULL),
(27, '1', 1, '1', 'EVTIND24', NULL, NULL, NULL, '9793925810', '2', 23.00, 0.00, NULL, 23.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 14:14:10', '2025-07-25 14:14:10', NULL, NULL),
(28, '1', 1, '5', 'EVTIND25', NULL, NULL, NULL, '6879854765', '2', 20000.00, 0.00, NULL, 20000.00, 'evbnt', 'Booked', 'kb', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 06:48:39', '2025-07-26 06:48:39', NULL, NULL),
(29, '1', 1, '7', 'EVTIND26', NULL, '16', NULL, '6897546998', '2', 7.00, 0.00, NULL, 7.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 06:58:58', '2025-07-26 06:58:58', NULL, NULL),
(30, '1', 1, '2', 'EVTIND27', '4', NULL, NULL, '8769865875', '2', 200000.00, 0.00, NULL, 200000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 07:00:25', '2025-07-26 07:00:25', NULL, NULL),
(31, '1', 1, '7', 'EVTIND28', '15', NULL, NULL, '6897546998', '3', 150000.00, 10000.00, NULL, 140000.00, NULL, 'Booked', NULL, '2', 2, 5, '1', NULL, NULL, '1', NULL, 1, 12, NULL, NULL, NULL, '2025-07-29 06:50:13', '2025-07-29 06:50:13', NULL, NULL),
(32, '1', 1, '6', 'EVTIND29', NULL, NULL, NULL, '6843964575', '3', 24500.00, 0.00, NULL, 24500.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 09:44:11', '2025-07-31 09:44:11', NULL, NULL),
(33, '1', 1, '6', 'EVTIND29', NULL, NULL, NULL, '6843964575', '3', 24500.00, 0.00, NULL, 24500.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 09:44:43', '2025-07-31 09:44:43', NULL, NULL),
(34, '1', 1, '4', 'EVTIND30', NULL, NULL, NULL, '6989465756', '3', 2000.00, 0.00, NULL, 2000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 09:47:29', '2025-07-31 09:47:29', NULL, NULL),
(35, '1', 1, '2', 'EVTIND31', NULL, NULL, NULL, '8769865875', '1', 3434.00, 0.00, NULL, 3434.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35', NULL, NULL),
(36, '1', 1, '6', 'EVTIND32', NULL, NULL, NULL, '6843964575', '2', 233.00, 0.00, NULL, 233.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 10:54:09', '2025-07-31 10:54:09', NULL, NULL),
(37, '1', 1, '7', 'EVTIND33', NULL, NULL, NULL, '6897546998', '2', 44.00, 0.00, NULL, 44.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 18:55:56', '2025-07-31 18:55:56', NULL, NULL),
(38, '1', 1, '6', 'EVTIND34', NULL, NULL, NULL, '6843964575', '3', 456.00, 0.00, NULL, 456.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-01 05:49:02', '2025-08-01 05:49:02', NULL, NULL),
(39, '1', 1, '1', 'EVTIND35', NULL, NULL, NULL, '9793925810', '3', 2500000.00, 0.00, NULL, 2500000.00, NULL, 'Booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-08-01 07:02:44', '2025-08-01 07:02:44', NULL, NULL),
(41, '1', 1, '1', 'EVTIND36', NULL, NULL, NULL, '9793925810', '3', 150000.00, 20000.00, 1000.00, 129000.00, NULL, 'Booked', NULL, '4', NULL, NULL, '1', NULL, NULL, NULL, '2', 1, 12, NULL, NULL, NULL, '2025-08-04 23:43:43', '2025-08-04 23:51:11', NULL, NULL),
(42, '1', 1, '1', 'EVTIND37', '19', NULL, NULL, '9793925810', '3', 150000.00, 20000.00, NULL, 130000.00, NULL, 'Booked', NULL, '4', NULL, NULL, '2', NULL, NULL, '2', '2', 1, 12, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:52:26', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event_ceremony_details`
--

CREATE TABLE `tbl_event_ceremony_details` (
  `ceremony_id` bigint(20) UNSIGNED NOT NULL,
  `tblevent_id` varchar(100) NOT NULL,
  `customer_id` varchar(20) DEFAULT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `ceremony_no` varchar(20) NOT NULL,
  `ceremony_name` varchar(100) NOT NULL,
  `ceremony_start_date` date DEFAULT NULL,
  `ceremony_end_date` date DEFAULT NULL,
  `ceremony_start_time` time DEFAULT NULL,
  `ceremony_end_time` time DEFAULT NULL,
  `ceremony_location` varchar(255) DEFAULT NULL,
  `service_booking_for` varchar(100) DEFAULT NULL,
  `ceremony_venue` text DEFAULT NULL,
  `ceremony_remark` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_event_ceremony_details`
--

INSERT INTO `tbl_event_ceremony_details` (`ceremony_id`, `tblevent_id`, `customer_id`, `company_id`, `event_id`, `ceremony_no`, `ceremony_name`, `ceremony_start_date`, `ceremony_end_date`, `ceremony_start_time`, `ceremony_end_time`, `ceremony_location`, `service_booking_for`, `ceremony_venue`, `ceremony_remark`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2', '1', '1', '1', 'CER1', '1', '2025-07-10', NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'fewtet', NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:38:34', '2025-07-09 11:38:34'),
(2, '5', '1', '1', '3', 'CER1', '4', '2025-07-05', '2025-07-08', '18:10:00', '20:10:00', 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1', 'Ceremony Venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:45:00', '2025-07-09 11:45:00'),
(3, '6', '1', '1', '1', 'CER6', '1', '2025-07-04', '2025-07-07', '18:39:00', '20:39:00', 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1', 'Raj Home Venue', 'RemEditark', 1, 12, 12, NULL, NULL, '2025-07-09 12:08:22', '2025-07-09 12:54:57'),
(4, '6', '1', '1', '1', 'CER3', '2', '2025-07-10', '2025-07-11', '20:40:00', '22:40:00', 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '2', 'Bliss', NULL, 1, NULL, NULL, NULL, NULL, '2025-07-09 12:11:08', '2025-07-09 12:11:08'),
(5, '8', '1', '1', '2', 'CER4', '3', '2025-07-08', NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1', 'venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 12:42:20', '2025-07-09 12:42:20'),
(6, '9', '1', '1', '1', 'CER7', '1', '2025-07-11', '2025-07-12', '00:10:00', '03:10:00', 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1', 'Venue Castle', NULL, 1, 12, 12, NULL, NULL, '2025-07-10 05:31:40', '2025-07-10 05:41:19'),
(7, '9', '1', '1', '1', 'CER7', '2', '2025-07-14', NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Wood Castle', NULL, 1, NULL, NULL, NULL, NULL, '2025-07-10 05:44:38', '2025-07-10 05:44:38'),
(8, '10', '1', '1', '1', 'CER7', '1', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Mangalam', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:47:53', '2025-07-10 05:47:53'),
(9, '10', '1', '1', '1', 'CER7', '1', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Mangalam Venue', NULL, 1, NULL, NULL, NULL, NULL, '2025-07-10 05:48:25', '2025-07-10 05:48:25'),
(10, '11', '1', '1', '2', 'CER7', '3', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'VenueRajasva', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:55:15', '2025-07-10 05:55:15'),
(11, '12', '1', '1', '2', 'CER7', '3', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Venue Rajasv', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:55:57', '2025-07-10 05:55:57'),
(12, '13', '1', '1', '2', 'CER7', '3', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 05:56:50', '2025-07-10 05:56:50'),
(13, '14', '1', '1', '2', 'CER7', '3', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:00:08', '2025-07-10 06:00:08'),
(14, '15', '2', '1', '1', 'CER7', '1', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'Castle', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 06:01:15', '2025-07-10 06:01:15'),
(15, '16', '2', '1', '2', 'CER7', '3', NULL, NULL, NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '', 'CeremonyUp', NULL, 1, 12, 12, NULL, NULL, '2025-07-10 06:09:47', '2025-07-10 07:34:37'),
(16, '17', '2', '1', '1', 'CER7', '1', '2025-07-20', '2025-07-22', '17:23:00', '20:23:00', 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1', 'Venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 07:54:24', '2025-07-10 07:54:24'),
(17, '18', '1', '1', '3', 'CER8', '4', '2025-07-18', '2025-07-19', NULL, NULL, 'https://www.google.com/maps/@28.622848,77.3750784,14z?entry', '1,2', 'VenueForHaldi', NULL, 1, 12, NULL, NULL, NULL, '2025-07-10 08:03:12', '2025-07-10 08:03:12'),
(18, '19', NULL, '1', '1', 'CER10', '1', NULL, NULL, NULL, NULL, NULL, '', 'venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 09:40:15', '2025-07-12 09:40:15'),
(19, '20', '1', '1', '1', 'CER10', '1', NULL, NULL, NULL, NULL, NULL, '', 'Venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:40:46', '2025-07-14 12:40:46'),
(20, '21', '1', '1', '1', 'CER10', '1', NULL, NULL, NULL, NULL, NULL, '', 'ven', NULL, 1, 12, NULL, NULL, NULL, '2025-07-14 12:42:51', '2025-07-14 12:42:51'),
(21, '22', '1', '1', '2', 'CER13', '3', '2025-07-25', '2025-07-25', '16:46:00', '15:46:00', NULL, '3,2', 'noida sector 63 Updated6', NULL, 1, 12, 12, NULL, NULL, '2025-07-18 17:26:57', '2025-07-18 22:47:17'),
(22, '22', '1', '1', '2', 'CER13', '3', '2025-07-25', '2025-07-25', '16:46:00', '15:46:00', NULL, '3,2', 'noida sector 63 Updated6', NULL, 1, NULL, 12, NULL, NULL, '2025-07-18 22:18:35', '2025-07-18 22:47:17'),
(23, '19', '4', '1', '1', 'CER13', '1', NULL, NULL, NULL, NULL, NULL, '', 'dsade', NULL, 1, NULL, NULL, NULL, NULL, '2025-07-18 22:57:41', '2025-07-18 22:57:41'),
(24, '23', '2', '1', '3', 'CER15', '4', '2025-07-17', '2025-07-26', NULL, NULL, NULL, '3', 'venue', NULL, 1, 12, 12, NULL, NULL, '2025-07-18 23:02:17', '2025-07-18 23:02:53'),
(25, '24', '2', '1', '2', 'CER15', '3', '2025-07-19', NULL, NULL, NULL, NULL, '', 'venue', NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 23:04:05', '2025-07-18 23:04:05'),
(26, '25', '6', '1', '3', 'CER15', '4', NULL, NULL, NULL, NULL, NULL, '4,3', 'fasfre', NULL, 1, 12, NULL, NULL, NULL, '2025-07-23 07:27:58', '2025-07-23 07:27:58'),
(27, '26', '5', '1', '2', 'CER16', '3', '2025-07-31', NULL, NULL, NULL, NULL, '3,2', 'sdsd', NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 14:12:29', '2025-07-25 14:12:29'),
(28, '27', '1', '1', '2', 'CER18', '3', '2025-07-25', NULL, NULL, NULL, NULL, '3,1', 'fdsfd', NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 14:14:11', '2025-07-25 14:14:11'),
(29, '28', '5', '1', '2', 'CER19', '3', '2025-07-31', '2025-08-06', '14:18:00', '16:17:00', NULL, '4,3', 'fewrey', NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 06:48:39', '2025-07-26 06:48:39'),
(30, '29', '7', '1', '2', 'CER21', '3', NULL, NULL, NULL, NULL, NULL, '3', 'hj', NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 06:58:58', '2025-07-26 06:58:58'),
(31, '30', '2', '1', '2', 'CER21', '3', NULL, NULL, NULL, NULL, NULL, '2,1', 'fdd', NULL, 1, 12, NULL, NULL, NULL, '2025-07-26 07:00:25', '2025-07-26 07:00:25'),
(32, '31', '7', '1', '3', 'CER23', '4', '2025-07-31', NULL, NULL, NULL, NULL, '3', 'noida', NULL, 1, 12, NULL, NULL, NULL, '2025-07-29 06:50:13', '2025-07-29 06:50:13'),
(33, '31', '7', '1', '3', 'CER26', '5', '2025-08-01', NULL, NULL, NULL, NULL, '2', 'noida', NULL, 1, NULL, NULL, NULL, NULL, '2025-07-29 06:52:03', '2025-07-29 06:52:03'),
(34, '33', '6', '1', '3', 'CER32', '4', NULL, NULL, NULL, NULL, NULL, '3,2', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-31 09:44:43', '2025-07-31 18:29:40'),
(35, '34', '4', '1', '3', 'CER34', '4', NULL, NULL, NULL, NULL, NULL, '3,1', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-07-31 09:47:29', '2025-07-31 18:35:39'),
(36, '35', '2', '1', '1', 'CER28', '1', NULL, NULL, NULL, NULL, NULL, '3,2', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35'),
(37, '36', '6', '1', '2', 'CER30', '3', NULL, NULL, NULL, NULL, NULL, '3,1', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 10:54:09', '2025-07-31 10:54:09'),
(38, '36', '6', '1', '2', 'CER30', '3', NULL, NULL, NULL, NULL, NULL, '4,1', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-31 10:57:42', '2025-07-31 10:57:42'),
(39, '34', '4', '1', '3', 'CER34', '4', NULL, NULL, NULL, NULL, NULL, '3,1', NULL, NULL, 1, NULL, 12, NULL, NULL, '2025-07-31 11:06:43', '2025-07-31 18:35:39'),
(40, '34', '4', '1', '3', 'CER34', '4', NULL, NULL, NULL, NULL, NULL, '3,1', NULL, NULL, 1, NULL, 12, NULL, NULL, '2025-07-31 11:13:09', '2025-07-31 18:35:39'),
(41, '33', '6', '1', '3', 'CER34', '4', NULL, NULL, NULL, NULL, NULL, '4', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-07-31 18:35:25', '2025-07-31 18:35:25'),
(42, '37', '7', '1', '2', 'CER34', '3', NULL, NULL, NULL, NULL, NULL, '3,2', NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-31 18:55:56', '2025-07-31 18:55:56'),
(43, '38', '6', '1', '3', 'CER36', '4', NULL, NULL, NULL, NULL, NULL, '2,1', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-08-01 05:49:02', '2025-08-01 06:13:09'),
(44, '39', '1', '1', '3', 'CER39', '4', NULL, NULL, NULL, NULL, NULL, '3,2', NULL, NULL, 1, 12, 12, NULL, NULL, '2025-08-01 07:02:44', '2025-08-01 07:03:57'),
(45, '39', '1', '1', '3', 'CER37', '5', NULL, NULL, NULL, NULL, NULL, '1', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-08-01 07:03:18', '2025-08-01 07:03:18'),
(48, '41', '1', '1', '3', 'CER41', '4', '2025-08-07', NULL, NULL, NULL, NULL, '4', 'noida', NULL, 1, 12, NULL, NULL, NULL, '2025-08-04 23:43:43', '2025-08-04 23:43:43'),
(49, '41', '1', '1', '3', 'CER44', '10', '2025-08-19', NULL, NULL, NULL, NULL, '2,1', 'noida', NULL, 1, NULL, NULL, NULL, NULL, '2025-08-04 23:44:48', '2025-08-04 23:44:48'),
(50, '42', '1', '1', '3', 'CER45', '4', '2025-08-15', NULL, NULL, NULL, NULL, '2,1', 'noida', NULL, 1, 12, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(51, '42', '1', '1', '3', 'CER47', '10', '2025-08-17', NULL, NULL, NULL, NULL, '4,2', 'noida', NULL, 1, NULL, NULL, NULL, NULL, '2025-08-05 18:41:20', '2025-08-05 18:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quotations`
--

CREATE TABLE `tbl_quotations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `com_business_address_id` int(11) NOT NULL,
  `q_id` varchar(100) NOT NULL,
  `enquiry_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `header_text` text DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `customer_name` varchar(50) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `album_type` varchar(255) DEFAULT NULL,
  `no_of_sheets` int(11) DEFAULT NULL,
  `photo_print_no` int(11) DEFAULT NULL,
  `media_print` varchar(255) DEFAULT NULL,
  `no_of_photos` int(11) DEFAULT NULL,
  `post_production_remarks` text DEFAULT NULL,
  `cover_type` varchar(255) DEFAULT NULL,
  `photo_print_size` varchar(255) DEFAULT NULL,
  `quotation_type` varchar(50) NOT NULL,
  `event_name` varchar(50) DEFAULT NULL,
  `charges` decimal(10,2) DEFAULT NULL,
  `package_name` varchar(130) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remarks` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_quotations`
--

INSERT INTO `tbl_quotations` (`id`, `company_id`, `com_business_address_id`, `q_id`, `enquiry_id`, `customer_id`, `title`, `header_text`, `footer_text`, `customer_name`, `customer_phone`, `customer_email`, `album_type`, `no_of_sheets`, `photo_print_no`, `media_print`, `no_of_photos`, `post_production_remarks`, `cover_type`, `photo_print_size`, `quotation_type`, `event_name`, `charges`, `package_name`, `grand_total`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`, `remarks`) VALUES
(1, 1, 0, 'QUO1', 7, 1, '2', '<font color=\"#8a2be2\">This is 2nd HeaderUp</font>', '<font color=\"#ffd700\">This is 2nd FooterUp</font>', 'kb', '6894398667', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '2', 200000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:00:22', '2025-07-09 11:00:22', NULL),
(2, 1, 0, '', 6, NULL, '1', 'This is HeaderUp', 'This is FooterUp', 'Demo', '7865486754', NULL, '2', 2, 3, '1', 1, NULL, '1', '1', 'Ceremony', '1', 100000.00, NULL, 415000.00, 1, 12, NULL, NULL, NULL, '2025-07-09 11:02:05', '2025-07-09 11:02:05', NULL),
(3, 1, 0, '', NULL, NULL, '1', 'This is HeaderU', 'This is FooterU', 'KamleshDemo', '6878436788', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '1', 100000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:03:46', '2025-07-09 11:03:46', NULL),
(4, 1, 0, '', NULL, 2, '1', 'This is Headers', 'This is Footers', 'kam com', '8769865875', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '2', 200000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-09 11:05:35', '2025-07-09 11:05:35', NULL),
(5, 1, 1, 'q1', NULL, 1, '3', '<blockquote data-start=\"776\" data-end=\"893\"><p data-start=\"778\" data-end=\"893\"><strong data-start=\"778\" data-end=\"820\">Photography Quotation for [Wedding Shoot]</strong><br data-start=\"820\" data-end=\"823\">\nOffered by [IndiCorp]<br data-start=\"854\" data-end=\"857\"><br></p>\n</blockquote>', 'Thank you for considering <strong data-start=\"256\" data-end=\"278\">[IndiCorp]</strong>.<br data-start=\"279\" data-end=\"282\">\r\n📍 [G-5 Sector 63 Noida] | 📞 [8377825678] | ✉️ [sales@indicorpit.com] | 🌐 [www.indicorpit.com]<br data-start=\"363\" data-end=\"366\">\r\n<em data-start=\"368\" data-end=\"420\">We look forward to capturing your special moments!</em>', 'Kashish', '6894398667', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '3', 180000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 10:04:35', '2025-07-11 10:04:35', NULL),
(6, 1, 1, 'QUO1', NULL, 1, '1', 'This is Header', 'This is Footer', 'Kashish', '6894398667', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ceremony', NULL, NULL, 'Ceremony Package', 430000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:08:01', '2025-07-11 10:08:01', NULL),
(7, 1, 2, 'QUO1', NULL, 1, '2', '<font color=\"#8a2be2\">This is 2nd HeaderUp</font>', '<font color=\"#ffd700\">This is 2nd FooterUP</font>', 'Kashish', '6894398667', NULL, '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '3', 150000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-11 10:12:36', '2025-07-11 10:12:36', NULL),
(8, 1, 1, 'QUO1', NULL, 2, '2', '<font color=\"#8a2be2\">This is 2nd HeaderUp</font>', '<font color=\"#ffd700\">This is 2nd FooterUP</font>', 'kam com', '8769865875', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ceremony', NULL, NULL, NULL, 1015000.00, 1, 12, NULL, NULL, NULL, '2025-07-11 10:18:18', '2025-07-11 10:18:18', NULL),
(9, 1, 1, 'QUO1', NULL, 1, '3', '<blockquote data-start=\"776\" data-end=\"893\"><p data-start=\"778\" data-end=\"893\"><strong data-start=\"778\" data-end=\"820\">Photography Quotation for [Wedding Shoot]</strong><br data-start=\"820\" data-end=\"823\">\r\nOffered by [IndiCorp]<br data-start=\"854\" data-end=\"857\"><br></p>\r\n</blockquote>', 'Thank you for considering <strong data-start=\"256\" data-end=\"278\">[IndiCorp]</strong>.<br data-start=\"279\" data-end=\"282\">\r\n📍 [G-5 Sector 63 Noida] | 📞 [8377825678] | ✉️ [sales@indicorpit.com] | 🌐 [www.indicorpit.com]<br data-start=\"363\" data-end=\"366\">\r\n<em data-start=\"368\" data-end=\"420\">We look forward to capturing your special moments!</em>', 'Kashish', '6894398667', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Package', '3', 150000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-07-12 08:07:20', '2025-07-12 08:07:20', NULL),
(10, 1, 1, 'QUO1', NULL, 2, '2', '<div><font color=\"#0000ff\">Dear Rahul,</font></div><div><font color=\"#0000ff\"><br></font></div><div><font color=\"#0000ff\">📸 Quotation for Photography Services&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Studio Name: PhotoCorp Studio&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Event: Wedding Shoot&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Quotation Date: 16 Jul 2025</font></div>', '<div><font color=\"#1e90ff\">Thank you for considering PhotoCorp Studio for your special moments.</font></div><div><font color=\"#1e90ff\">📍 Address: 123 Studio Lane, Creative City, India</font></div><div><font color=\"#1e90ff\">📞 Phone: +91-98765-43210 | ✉️ Email: contact@photocorpstudio.com</font></div><div><font color=\"#1e90ff\">This quotation is valid for 7 days from the date of issue.</font></div><div><br></div>', 'kam com', '8769865875', NULL, '1', 12, 3, '1', 2, NULL, '1', '1', 'Event', '1', 100000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-16 08:00:38', '2025-07-16 08:00:38', NULL),
(11, 1, 1, 'QUO1', NULL, 2, '2', '<div><font color=\"#0000ff\">Dear Sonal,</font></div><div><font color=\"#0000ff\"><br></font></div><div><font color=\"#0000ff\">📸 Quotation for Photography Services&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Studio Name: PhotoCorp Studio&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Event: Wedding Shoot&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Quotation Date: 16 Jul 2025</font></div>', '<div><font color=\"#1e90ff\">Thank you for considering PhotoCorp Studio for your special moments.</font></div><div><font color=\"#1e90ff\">📍 Address: 123 Studio Lane, Creative City, India</font></div><div><font color=\"#1e90ff\">📞 Phone: +91-98765-43210 | ✉️ Email: contact@photocorpstudio.com</font></div><div><font color=\"#1e90ff\">This quotation is valid for 7 days from the date of issue.</font></div><div><br></div>', 'kam com', '8769865875', NULL, NULL, 1, 3, '1', 5, NULL, '1', '1', 'Ceremony', NULL, NULL, NULL, 60000.00, 1, 12, NULL, NULL, NULL, '2025-07-16 08:01:38', '2025-07-16 08:01:38', NULL),
(12, 1, 1, 'CRIND101', 15, 5, '3', '<blockquote data-start=\"776\" data-end=\"893\"><p data-start=\"778\" data-end=\"893\"><strong data-start=\"778\" data-end=\"820\">Photography Quotation for [Wedding Shoot]</strong><br data-start=\"820\" data-end=\"823\">\r\nOffered by [IndiCorp]<br data-start=\"854\" data-end=\"857\"><br></p>\r\n</blockquote>', 'Thank you for considering <strong data-start=\"256\" data-end=\"278\">[IndiCorp]</strong>.<br data-start=\"279\" data-end=\"282\">\r\n📍 [G-5 Sector 63 Noida] | 📞 [8377825678] | ✉️ [sales@indicorpit.com] | 🌐 [www.indicorpit.com]<br data-start=\"363\" data-end=\"366\">\r\n<em data-start=\"368\" data-end=\"420\">We look forward to capturing your special moments!</em>', 'kbname', '6879854765', 'kbname@gmail.com', '4', 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '3', 150000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 22:54:24', '2025-07-18 22:54:24', NULL),
(13, 1, 1, 'CRIND101', 15, NULL, '2', '<div><font color=\"#0000ff\">Dear Rahul,</font></div><div><font color=\"#0000ff\"><br></font></div><div><font color=\"#0000ff\">📸 Quotation for Photography Services&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Studio Name: PhotoCorp Studio&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Event: Wedding Shoot&nbsp;&nbsp;</font></div><div><font color=\"#0000ff\">Quotation Date: 16 Jul 2025</font></div>', '<div><font color=\"#1e90ff\">Thank you for considering PhotoCorp Studio for your special moments.</font></div><div><font color=\"#1e90ff\">📍 Address: 123 Studio Lane, Creative City, India</font></div><div><font color=\"#1e90ff\">📞 Phone: +91-98765-43210 | ✉️ Email: contact@photocorpstudio.com</font></div><div><font color=\"#1e90ff\">This quotation is valid for 7 days from the date of issue.</font></div><div><br></div>', 'demo', '8657986576', 'demo@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Event', '3', 150000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-18 22:58:47', '2025-07-18 22:58:47', NULL),
(14, 1, 1, 'CRIND101', NULL, 2, '1', 'This is Header', 'This is Footer', 'kam com', '8769865875', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Package', NULL, NULL, 'Ceremony Package', 430000.00, 1, 12, NULL, NULL, NULL, '2025-07-18 23:00:43', '2025-07-18 23:00:43', NULL),
(15, 1, 1, 'CRIND101', 17, 1, '8', '<strong data-start=\"78\" data-end=\"103\">Dear [name],</strong><br data-start=\"103\" data-end=\"106\">\r\nThank you for considering us to capture your special moments. Please find your personalized photography quotation below.', '<ol data-start=\"273\" data-end=\"1931\"><li data-start=\"273\" data-end=\"466\"><p data-start=\"276\" data-end=\"466\"><strong data-start=\"276\" data-end=\"297\">Booking &amp; Payment</strong><br data-start=\"297\" data-end=\"300\">\r\nA 30% non-refundable deposit is required to secure the booking. The remaining balance is due on or before the day of the shoot, unless otherwise agreed in writing.</p>\r\n</li>\r\n<li data-start=\"468\" data-end=\"685\">\r\n<p data-start=\"471\" data-end=\"685\"><strong data-start=\"471\" data-end=\"494\">Cancellation Policy</strong><br data-start=\"494\" data-end=\"497\">\r\nCancellations must be made in writing. If canceled more than 7 days before the shoot, no further payment is required. Cancellations made within 7 days will require 50% of the total fee.</p>\r\n</li>\r\n<li data-start=\"687\" data-end=\"877\">\r\n<p data-start=\"690\" data-end=\"877\"><strong data-start=\"690\" data-end=\"711\">Delivery Timeline</strong><br data-start=\"711\" data-end=\"714\">\r\nFinal edited images will be delivered within 10–14 business days from the shoot date, unless stated otherwise. Rush delivery is available for an additional fee.</p>\r\n</li>\r\n<li data-start=\"879\" data-end=\"1158\">\r\n<p data-start=\"882\" data-end=\"1158\"><strong data-start=\"882\" data-end=\"898\">Image Rights</strong><br data-start=\"898\" data-end=\"901\">\r\nThe photographer retains copyright of all images. Clients receive usage rights for personal or agreed commercial use. Images may be used by the photographer for portfolio, website, and promotional purposes unless the client requests otherwise in writing.</p>\r\n</li>\r\n<li data-start=\"1160\" data-end=\"1323\">\r\n<p data-start=\"1163\" data-end=\"1323\"><strong data-start=\"1163\" data-end=\"1185\">Client Cooperation</strong><br data-start=\"1185\" data-end=\"1188\">\r\nThe client agrees to ensure cooperation of all participants and to notify the photographer of key moments or individuals to capture.</p>\r\n</li>\r\n<li data-start=\"1325\" data-end=\"1528\">\r\n<p data-start=\"1328\" data-end=\"1528\"><strong data-start=\"1328\" data-end=\"1356\">Image Editing &amp; Requests</strong><br data-start=\"1356\" data-end=\"1359\">\r\nBasic editing (color correction, cropping, etc.) is included. Additional retouching (e.g., skin smoothing, object removal) is available at an extra cost upon request.</p>\r\n</li>\r\n<li data-start=\"1530\" data-end=\"1739\">\r\n<p data-start=\"1533\" data-end=\"1739\"><strong data-start=\"1533\" data-end=\"1571\">Weather &amp; Unforeseen Circumstances</strong><br data-start=\"1571\" data-end=\"1574\">\r\nThe photographer is not liable for acts beyond control (e.g., weather, venue restrictions). In such cases, a reschedule may be offered without additional charges.</p>\r\n</li>\r\n<li data-start=\"1741\" data-end=\"1931\">\r\n<p data-start=\"1744\" data-end=\"1931\"><strong data-start=\"1744\" data-end=\"1757\">Liability</strong><br data-start=\"1757\" data-end=\"1760\">\r\nWhile every effort is made to produce the highest quality images, the photographer shall not be liable for missed shots, technical failures, or other unforeseen events.</p>\r\n</li>\r\n</ol>\r\n<hr data-start=\"1933\" data-end=\"1936\">', 'Kamendra Singh', '9793925810', 'kamendrasingh062001@gmail.com', '2', 12, 12, '2', 32, NULL, '2', '2', 'Event', '3', 150000.00, NULL, NULL, 1, 12, NULL, NULL, NULL, '2025-07-25 19:30:41', '2025-07-25 19:30:41', NULL),
(16, 1, 1, 'CRIND101', 18, 1, '9', '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\">Dear [name],</strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 'Kamendra Singh', '9793925810', 'kamendrasingh062001@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Package', '3', 150000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-07-28 18:56:01', '2025-07-28 18:56:01', NULL),
(17, 1, 1, 'CRIND101', NULL, 1, '9', '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\"><i>Dear [customer name],</i></strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 'Kamendra Singh', '9793925810', 'kamendrasingh062001@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Package', '3', 150000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-07-29 20:33:23', '2025-07-29 20:33:23', NULL),
(18, 1, 2, 'QTIND501', NULL, 1, '9', '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\">Dear [customer name],</strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 'Kamendra Singh', '9793925810', 'kamendrasingh062001@gmail.com', '3', NULL, NULL, '2', NULL, NULL, NULL, NULL, 'Package', '3', 100000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-08-04 23:28:51', '2025-08-04 23:28:51', NULL),
(19, 1, 1, 'QTIND501', 20, 1, '9', '<p data-start=\"187\" data-end=\"371\"><strong data-start=\"187\" data-end=\"212\"><i>Dear [customer name],</i></strong><br data-start=\"212\" data-end=\"215\">\r\nWe’re excited about the opportunity to work with you. Please find your tailored photography quotation below — designed to meet your vision and expectations.</p>', '<li data-start=\"203\" data-end=\"375\"><p data-start=\"206\" data-end=\"375\"><strong data-start=\"206\" data-end=\"230\">Booking Confirmation</strong><br data-start=\"230\" data-end=\"233\">\r\nA signed quotation and 25–50% deposit are required to secure your booking. The remaining balance must be settled by the day of the session.</p>\r\n</li>\r\n<li data-start=\"377\" data-end=\"545\">\r\n<p data-start=\"380\" data-end=\"545\"><strong data-start=\"380\" data-end=\"411\">Rescheduling &amp; Cancellation</strong><br data-start=\"411\" data-end=\"414\">\r\nYou may reschedule once without penalty if done at least 72 hours in advance. Cancellations result in forfeiture of the deposit.</p>\r\n</li>\r\n<li data-start=\"547\" data-end=\"696\">\r\n<p data-start=\"550\" data-end=\"696\"><strong data-start=\"550\" data-end=\"569\">Turnaround Time</strong><br data-start=\"569\" data-end=\"572\">\r\nEdited images will be delivered within 1–3 weeks, depending on the session type. Rush delivery is available upon request.</p></li>', 'Kamendra Singh', '9793925810', 'kamendrasingh062001@gmail.com', '4', NULL, NULL, '2', NULL, NULL, '2', '2', 'Package', '3', 150000.00, 'Anniversary Package', NULL, 1, 12, NULL, NULL, NULL, '2025-08-05 18:36:08', '2025-08-05 18:36:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_reception_printing_qty`
--

CREATE TABLE `tbl_reception_printing_qty` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_service_booking_for`
--

CREATE TABLE `tbl_service_booking_for` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tblevent_id` varchar(100) NOT NULL,
  `company_id` varchar(20) NOT NULL,
  `event_id` varchar(20) NOT NULL,
  `customer_id` varchar(20) DEFAULT NULL,
  `crew_id` varchar(40) DEFAULT NULL,
  `camera` varchar(100) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `ceremony_no` varchar(20) NOT NULL,
  `booking_for_name` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_service_booking_for`
--

INSERT INTO `tbl_service_booking_for` (`id`, `tblevent_id`, `company_id`, `event_id`, `customer_id`, `crew_id`, `camera`, `review`, `rating`, `ceremony_no`, `booking_for_name`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '5', '1', '3', NULL, '1', NULL, 'hello', 2, '4', 'Videography', 2, NULL, 12, NULL, NULL, '2025-07-09 11:45:00', '2025-07-12 06:03:33'),
(2, '6', '1', '1', '1', '1', NULL, NULL, 5, '1', 'Videography', 1, NULL, 12, NULL, NULL, '2025-07-09 12:09:51', '2025-07-14 08:42:05'),
(3, '6', '1', '1', '1', '1', NULL, NULL, NULL, '2', 'Photography', 3, NULL, 12, NULL, NULL, '2025-07-09 12:11:08', '2025-07-12 06:04:11'),
(4, '7', '1', '2', '1', '1', NULL, NULL, NULL, '3', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-09 12:42:08', '2025-07-09 12:42:08'),
(5, '8', '1', '2', '1', '1', NULL, NULL, NULL, '3', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-09 12:42:20', '2025-07-09 12:42:20'),
(6, '9', '1', '1', '1', '1', '1', NULL, NULL, '1', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-10 05:31:40', '2025-07-10 05:41:19'),
(7, '17', '1', '1', '2', '1', '1', NULL, NULL, '1', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-10 07:54:24', '2025-07-10 07:54:24'),
(8, '17', '1', '1', '2', '2', '1', 'Good', 4, '1', 'Videography', 3, NULL, 12, NULL, NULL, '2025-07-10 07:54:24', '2025-08-05 18:50:14'),
(9, '18', '1', '3', '1', '1', NULL, NULL, NULL, '4', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-10 08:03:12', '2025-07-10 08:03:12'),
(10, '18', '1', '3', '1', '2', NULL, NULL, 2, '4', 'Videography', 2, NULL, 12, NULL, NULL, '2025-07-10 08:03:12', '2025-08-05 18:50:33'),
(11, '18', '1', '3', '1', '1', NULL, NULL, NULL, '4', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-10 08:03:12', '2025-07-10 08:03:12'),
(12, '22', '1', '2', '1', NULL, NULL, NULL, NULL, '3', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-18 17:26:57', '2025-07-18 17:26:57'),
(13, '22', '1', '2', '1', '6', '1', NULL, 2, '3', 'Photography', 1, NULL, 12, NULL, NULL, '2025-07-18 17:26:57', '2025-07-18 23:44:05'),
(14, '23', '1', '3', '2', '6', '1', NULL, NULL, '4', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-18 23:02:17', '2025-07-18 23:02:17'),
(15, '25', '1', '3', '6', '6', '1', NULL, NULL, '4', 'r345', 1, NULL, NULL, NULL, NULL, '2025-07-23 07:27:58', '2025-07-23 07:27:58'),
(16, '25', '1', '3', '6', '5', '2', NULL, NULL, '4', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-23 07:27:58', '2025-07-23 07:27:58'),
(17, '26', '1', '2', '5', '4', '1', NULL, NULL, '3', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-25 14:12:29', '2025-07-25 14:12:29'),
(18, '27', '1', '2', '1', '6', '1', NULL, NULL, '3', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-25 14:14:10', '2025-07-25 14:14:10'),
(19, '27', '1', '2', '1', '4', NULL, NULL, NULL, '3', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-25 14:14:10', '2025-07-25 14:14:10'),
(20, '28', '1', '2', '5', '3', '1', NULL, NULL, '3', 'r345', 1, NULL, NULL, NULL, NULL, '2025-07-26 06:48:39', '2025-07-26 06:48:39'),
(21, '28', '1', '2', '5', '4', NULL, NULL, NULL, '3', 'r345', 1, NULL, NULL, NULL, NULL, '2025-07-26 06:48:39', '2025-07-26 06:48:39'),
(22, '30', '1', '2', '2', '5', '3', NULL, NULL, '3', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-26 07:00:25', '2025-07-26 07:00:25'),
(23, '30', '1', '2', '2', '5', '3', NULL, NULL, '3', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-26 07:00:25', '2025-07-26 07:00:25'),
(24, '30', '1', '2', '2', '4', '1', NULL, NULL, '3', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-07-26 07:00:25', '2025-07-26 07:00:25'),
(25, '31', '1', '3', '7', '1', NULL, NULL, NULL, '4', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-29 06:50:13', '2025-07-29 06:50:13'),
(26, '31', '1', '3', '7', '2', NULL, NULL, NULL, '5', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-29 06:52:03', '2025-07-29 06:52:03'),
(27, '34', '1', '3', '4', '2', '1', NULL, NULL, '4', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-31 09:47:29', '2025-07-31 09:47:29'),
(28, '34', '1', '3', '4', '6', '2', NULL, NULL, '4', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-31 09:47:29', '2025-07-31 09:47:29'),
(29, '35', '1', '1', '2', '6', NULL, NULL, NULL, '1', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35'),
(30, '35', '1', '1', '2', '5', '2', NULL, NULL, '1', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-07-31 09:57:35', '2025-07-31 09:57:35'),
(31, '36', '1', '2', '6', '4', NULL, NULL, NULL, '3', 'r345', 1, NULL, NULL, NULL, NULL, '2025-07-31 10:57:42', '2025-07-31 10:57:42'),
(32, '36', '1', '2', '6', '6', NULL, NULL, NULL, '3', 'r345', 1, NULL, NULL, NULL, NULL, '2025-07-31 10:57:42', '2025-07-31 10:57:42'),
(33, '33', '1', '3', '6', NULL, NULL, NULL, NULL, '4', 'Drone', 1, NULL, 12, NULL, NULL, '2025-07-31 18:29:40', '2025-07-31 18:29:40'),
(34, '33', '1', '3', '6', '4', '1', NULL, NULL, '4', 'Photography', 1, NULL, 12, NULL, NULL, '2025-07-31 18:29:40', '2025-07-31 18:29:40'),
(35, '37', '1', '2', '7', '4', NULL, NULL, NULL, '3', 'Drone', 1, NULL, NULL, NULL, NULL, '2025-07-31 18:55:56', '2025-07-31 18:55:56'),
(36, '38', '1', '3', '6', '3', '2', NULL, NULL, '4', 'Photography', 1, NULL, 12, NULL, NULL, '2025-08-01 06:13:09', '2025-08-01 06:13:09'),
(37, '38', '1', '3', '6', '4', '1', NULL, NULL, '4', 'Videography', 1, NULL, 12, NULL, NULL, '2025-08-01 06:13:09', '2025-08-01 06:13:09'),
(38, '39', '1', '3', '1', '4', '1', NULL, NULL, '5', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-08-01 07:03:18', '2025-08-01 07:03:18'),
(39, '39', '1', '3', '1', NULL, NULL, NULL, NULL, '5', 'Videography', 1, NULL, NULL, NULL, NULL, '2025-08-01 07:03:18', '2025-08-01 07:03:18'),
(40, '39', '1', '3', '1', '4', '2', NULL, NULL, '4', 'Drone', 1, NULL, 12, NULL, NULL, '2025-08-01 07:03:57', '2025-08-01 07:03:57'),
(41, '39', '1', '3', '1', NULL, NULL, NULL, NULL, '4', 'Photography', 1, NULL, 12, NULL, NULL, '2025-08-01 07:03:57', '2025-08-01 07:03:57'),
(43, '41', '1', '3', '1', '4', '2', NULL, NULL, '4', 'Candid Photography', 1, NULL, NULL, NULL, NULL, '2025-08-04 23:43:43', '2025-08-04 23:43:43'),
(44, '41', '1', '3', '1', '2', '2', NULL, NULL, '10', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-08-04 23:44:48', '2025-08-04 23:44:48'),
(45, '41', '1', '3', '1', NULL, NULL, NULL, NULL, '10', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-08-04 23:44:48', '2025-08-04 23:44:48'),
(46, '42', '1', '3', '1', '2', '1', NULL, NULL, '4', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(47, '42', '1', '3', '1', NULL, NULL, NULL, NULL, '4', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-08-05 18:40:10', '2025-08-05 18:40:10'),
(48, '42', '1', '3', '1', '1', NULL, NULL, NULL, '10', 'Photography', 1, NULL, NULL, NULL, NULL, '2025-08-05 18:41:20', '2025-08-05 18:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `role_master_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `plan_password` varchar(255) DEFAULT NULL,
  `role` enum('admin','crew','editor','customer','user','both') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_id`, `role_master_id`, `name`, `email`, `email_verified_at`, `password`, `plan_password`, `role`, `remember_token`, `created_at`, `updated_at`, `status`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(2, 2, NULL, 'Admin', 'admin9466@gmail.com', NULL, '$2y$12$NgAxaetlfiJkAaq43PP8OOmSbqrnzwQLLXSE5NRcV/5Z90/aHnLSO', NULL, 'admin', NULL, '2025-02-24 07:25:52', '2025-02-24 07:25:52', 1, NULL, NULL, NULL, NULL),
(3, 1, NULL, 'UserProfile', 'user9466@gmail.com', NULL, '$2y$12$5QdgvuG7ZPrm5ryEPIb7Uua3u8/dRmEhUgISxaj8pVz.7p0xZ4hke', NULL, 'user', NULL, '2025-02-24 07:27:04', '2025-02-24 08:50:15', 1, NULL, NULL, NULL, NULL),
(4, 3, NULL, 'Crew', 'crew9466@gmail.com', NULL, '$2y$12$/m6FhcDMhE7ZyNfPhC2Zmeum2hM7uTXVCvbhiT4Jnf1pmNL3f2pe2', NULL, 'crew', NULL, '2025-02-24 07:27:44', '2025-02-24 07:27:44', 1, NULL, NULL, NULL, NULL),
(5, 4, NULL, 'Editor', 'editor9466@gmail.com', NULL, '$2y$12$FSP6JdzlAaQNg3DXFORu/eZWSTfk5bccNz8r84VbQ/BlBOE/O1vTK', NULL, 'editor', NULL, '2025-02-24 07:28:36', '2025-02-24 07:28:36', 1, NULL, NULL, NULL, NULL),
(6, 5, NULL, 'CustomerProfile', 'customer9466@gmail.com', NULL, '$2y$12$xF6gRSTPp9XnPcKXH7zcZ.RXCl2hgcagdavQb2YXgLXMBNS/F7NI.', NULL, 'crew', NULL, '2025-02-24 07:29:46', '2025-02-24 11:35:13', 1, NULL, NULL, NULL, NULL),
(8, 6, NULL, 'KB', 'kb9466@gmail.com', NULL, '$2y$12$PWhebRVujkq4k3QeCvq5S.uzbaY.XKqGtZaNQ5FQaTDg3c5LVEec.', NULL, 'user', NULL, '2025-02-24 09:42:11', '2025-02-24 09:53:13', 2, NULL, NULL, NULL, '2025-02-24 09:53:13'),
(12, 1, NULL, 'gudiya', 'gudiyagupta954601@gmail.com', NULL, '$2y$12$.DnKnEGpHeG0B1UEhGcZLeb1vKD//N/dqBTH5eJRrtDxpiE.7Icni', NULL, 'admin', NULL, '2025-06-10 04:27:16', '2025-07-21 12:44:07', 1, NULL, NULL, NULL, NULL),
(13, 2, NULL, 'Khg', 'hh@gmail.com', NULL, '$2y$12$AF.4NsNo3E5wmwl0AfhxV.Mt8tT3MMjd5OWpCCNs5xSvLSSE9zmE.', NULL, 'user', NULL, '2025-06-16 09:29:38', '2025-06-16 09:29:38', 1, NULL, NULL, NULL, NULL),
(15, 4, NULL, '4cdfe', 'kamlesh@gmail.com', NULL, '$2y$12$Vexc42P.GMYoUYE.oCwXe.A7Me0WUpV20RcI6UCEe.L2IDgHS0qAe', NULL, 'user', NULL, '2025-06-16 09:38:03', '2025-06-16 09:38:03', 1, NULL, NULL, NULL, NULL),
(16, 5, NULL, 'eew', 'ew@gmail.com', NULL, '$2y$12$BZXb0JXOAhQVBV7A3lpy1.xyinfyjZfsrg3hyiqaN8Ug8tcsYBCSi', NULL, 'user', NULL, '2025-06-16 09:40:07', '2025-06-16 09:40:07', 1, NULL, NULL, NULL, NULL),
(17, 6, NULL, 'dessdf', 'fdf@gmail.com', NULL, '$2y$12$5xPBLQqDDd13JyD1QEssS.vsffgwQgJW1svbreLFY0BBAA6HPIS2u', NULL, 'user', NULL, '2025-06-16 09:41:53', '2025-06-16 09:41:53', 1, NULL, NULL, NULL, NULL),
(18, 7, NULL, '232fddf', 'fds@gmail.com', NULL, '$2y$12$GaSDht0BCrxRko6g2JiCtuxcGy1d6HtFJritY5PUZuJ0pyoch9BTi', NULL, 'user', NULL, '2025-06-16 09:49:40', '2025-06-16 09:49:40', 1, NULL, NULL, NULL, NULL),
(19, 8, NULL, '232fddf', 'fdsss@gmail.com', NULL, '$2y$12$yu/nNxoSTgFOfKo7IXXPW.6zlWFDFEJOZ8NO5DTwFCWDv8KYlEWFC', NULL, 'user', NULL, '2025-06-16 09:50:36', '2025-06-16 09:50:36', 1, NULL, NULL, NULL, NULL),
(20, 9, NULL, 'wes', 'kayrabnajre9466@gmail.com', NULL, '$2y$12$eWPraXz8SVBrsZFUM1AZNeZqqbGjhp6VB03fy8KHk79DGRIFP3k3C', NULL, 'user', NULL, '2025-06-16 09:57:17', '2025-06-16 09:57:17', 1, NULL, NULL, NULL, NULL),
(21, 10, NULL, 'wes', 'kabnajre9466@gmail.com', NULL, '$2y$12$Ke5aJXig9ozOs64ePHrvA.dTwL6KCOW.mBDLSb5BJXWvfaKNAYBP.', NULL, 'user', NULL, '2025-06-16 09:58:26', '2025-06-16 09:58:26', 1, NULL, NULL, NULL, NULL),
(22, 11, NULL, '434ds', 'kaabanjare9466@gmail.com', NULL, '$2y$12$zwuydVpJVq0ltRKDFQcszeTszILxbpn0GzqfVUHSlXFy/ls6qhJ/u', NULL, 'user', NULL, '2025-06-16 10:07:41', '2025-06-16 10:07:41', 1, NULL, NULL, NULL, NULL),
(23, 12, NULL, 'eewre', 'krabanjare9466@gmail.com', NULL, '$2y$12$NPDuBkJo0ICsVeYS2F7qvey0L3fXX4Qth3dEylMhOyxQPzY529zI.', NULL, 'user', NULL, '2025-06-16 10:19:25', '2025-06-16 10:19:25', 1, NULL, NULL, NULL, NULL),
(24, 13, NULL, 'eewre', 'kayrajare9466@gmail.com', NULL, '$2y$12$Oq5bKeo.uhjL.9uNz6a9LuElCKwwbgS4pvAg7sfk0.UIF975rFU9e', NULL, 'user', NULL, '2025-06-16 10:22:50', '2025-06-16 10:22:50', 1, NULL, NULL, NULL, NULL),
(25, 14, NULL, 'dsfw45', 'kayrawnjare9466@gmail.com', NULL, '$2y$12$9F6Lf/SjtO9ugu3tdNeHd.5jYyR9jNJkQNotvYnwnpB5is/Ga6ILa', NULL, 'user', NULL, '2025-06-16 10:34:35', '2025-06-16 10:34:35', 1, NULL, NULL, NULL, NULL),
(26, 15, NULL, 'dsfw45', 'kayrabanjare9466@gmail.com', NULL, '$2y$12$tbhZTdkw3z69NTG0zT/evOVJlgTAAz70tiy2jMVZfZ7S4PNgqq/QW', 'mMNK4m', 'user', NULL, '2025-06-16 10:36:26', '2025-07-21 12:46:04', 1, NULL, NULL, NULL, NULL),
(27, 16, NULL, 'gudiya', 'gudiysupta954601@gmail.com', NULL, '$2y$12$W/ICBr9sAhtFaA5r6PTvSuW..Y7NBgPK78Ap0Blo/Ic59VvdGhP5W', NULL, 'user', NULL, '2025-06-16 11:03:28', '2025-06-16 11:03:28', 1, NULL, NULL, NULL, NULL),
(28, 17, NULL, 'w3r4546', 'hui@gmail.com', NULL, '$2y$12$vmD1/QgYA52agSZ904ppKebC/smw35SsAY0B3wgb.vw5uHK2GkHVy', NULL, 'user', NULL, '2025-06-16 12:51:33', '2025-06-16 12:51:33', 1, NULL, NULL, NULL, NULL),
(29, 18, NULL, 'gfdgkb', 'gdfg@gmail.com', NULL, '$2y$12$mYJ36aR8ieMg47oigTuv6eP1dx67Hwsc/9snLo.EL7ArkalAQMu8i', NULL, 'user', NULL, '2025-06-17 05:26:22', '2025-06-17 05:26:22', 1, NULL, NULL, NULL, NULL),
(30, 19, NULL, 'rer', 'rer@gmail.com', NULL, '$2y$12$i7HhXIWjGpcm.EQI3.myYOlQOZp6sJMyHjWDIi4HOd7wKnQMnK1f6', NULL, 'user', NULL, '2025-06-17 05:31:39', '2025-06-17 05:31:39', 1, NULL, NULL, NULL, NULL),
(31, 20, NULL, 'dsad', 'sdsd@gmail.com', NULL, '$2y$12$sBpTe8DPcZ5HGAAg6.byzu/r6qUNctzbvd0mqeqFoe7n/NGWa29V6', NULL, 'user', NULL, '2025-06-17 05:37:34', '2025-06-17 05:37:34', 1, NULL, NULL, NULL, NULL),
(32, 21, NULL, 'defy6y', 'firm@gmail.com', NULL, '$2y$12$O5qKo6d8aB1r8Swjj7IF0OcLg8RfyVIh7xnXqm1MsDGaE7efi4R8O', NULL, 'user', NULL, '2025-06-30 07:40:06', '2025-06-30 07:40:06', 1, NULL, NULL, NULL, NULL),
(33, 28, NULL, 'dfhsf', 'abck@gmail.com', NULL, '$2y$12$jOY.FZZCOd8P59TCsf4Aa.lNZrmOh9o1atroFxPbW1yNezJcWj5iy', NULL, 'user', NULL, '2025-06-30 10:35:03', '2025-06-30 10:35:03', 1, NULL, NULL, NULL, NULL),
(34, 21, NULL, 'hg', 'abc@gmail.com', NULL, '$2y$12$eeS9gEpjdUNjA9yrjxKsWu21/YOt/FjHx.6Uy1h6CbBRoIJWHzYRm', NULL, 'user', NULL, '2025-06-30 11:38:40', '2025-06-30 11:38:40', 1, NULL, NULL, NULL, NULL),
(35, 33, NULL, 'ffdfe', 'hggjh@gmail.com', NULL, '$2y$12$3LVvNEdw1LQ2ocYkfbIgQuLPTFj2kJqmwW.D6RwBVTWo337YudOvS', NULL, 'user', NULL, '2025-06-30 11:53:43', '2025-06-30 11:53:43', 1, NULL, NULL, NULL, NULL),
(36, 34, NULL, 'ghjdfg', 'dcf@gmail.com', NULL, '$2y$12$qwd3ZrtLSqPxGlQan6Q0g.4fnF749SShNuL2Mr2AO4ZxKcIWze0Su', NULL, 'user', NULL, '2025-06-30 12:05:48', '2025-06-30 12:05:48', 1, NULL, NULL, NULL, NULL),
(37, 35, NULL, 'jhiuydfe87', 'hjHI@gmail.com', NULL, '$2y$12$AWi2CSnTkKWuUrjz5SS0Yuxv1rJLkti78JEjXBSrbkc3GnZkqUqfW', NULL, 'user', NULL, '2025-06-30 12:08:31', '2025-06-30 12:08:31', 1, NULL, NULL, NULL, NULL),
(38, 36, NULL, 'er', 'rr@gmail.com', NULL, '$2y$12$6F/nju5LXDgQtQ4IM3YdEOB9V4kR26MOQ2A8BConPrJnGchwfTGGS', NULL, 'user', NULL, '2025-06-30 12:21:13', '2025-06-30 12:21:13', 1, NULL, NULL, NULL, NULL),
(39, 37, NULL, 'fsgry', 'hgujh@gmail.com', NULL, '$2y$12$xtB25sst9usmkEyf7JoVE.fHYYIvMu9gD9gFmfYlSJrmiJeYcUKim', NULL, 'user', NULL, '2025-06-30 12:31:44', '2025-06-30 12:31:44', 1, NULL, NULL, NULL, NULL),
(40, 38, NULL, 'gfg', 'dasd@gmail.com', NULL, '$2y$12$r1vPoEdDrK11Oye.FuVbYujVEoGqHx8KVyKaN2b2Zq33CgWsxFBd2', NULL, 'user', NULL, '2025-07-01 06:08:56', '2025-07-01 06:08:56', 1, NULL, NULL, NULL, NULL),
(41, 39, NULL, 'gudiya', 'kb954601@gmail.com', NULL, '$2y$12$RRJ0K3tedh8BSDQ6iBbrKe.klEJLfCyinp1Xx6yNPlNsnCPEnGJku', 'rkqlHu', 'user', NULL, '2025-07-01 07:07:31', '2025-07-21 12:45:40', 1, NULL, NULL, NULL, NULL),
(42, 40, NULL, 'dfesafgtt', 'hguiKJ@gmail.com', NULL, '$2y$12$.EXGZ6W86ksMSO6rw9TlB.8XgqClfK4wUvrzz26awEqHZDASV0IOS', NULL, 'user', NULL, '2025-07-03 09:04:59', '2025-07-03 09:04:59', 1, NULL, NULL, NULL, NULL),
(43, 41, NULL, 'tgreyed', 'gfd@gmail.com', NULL, '$2y$12$rkJy3Svdm09/1KaBp0EioOJkXlAIk9GzR0zADMFgtrRAgQtRgcTKC', NULL, 'user', NULL, '2025-07-04 06:50:30', '2025-07-04 06:50:30', 1, NULL, NULL, NULL, NULL),
(44, 42, NULL, 'tetew', 'gdftg@gmail.com', NULL, '$2y$12$/xeTQMcJsdYjl9fPqTNfCeQRAhuNAUjbPuvFgtmH.e.J85fosKF3m', NULL, 'user', NULL, '2025-07-04 06:54:13', '2025-07-04 06:54:13', 1, NULL, NULL, NULL, NULL),
(45, 1, NULL, 'Testing', 'rk@gmail.com', NULL, '$2y$12$g53FUQiE0LATt8omWW3CQ.BWYbueKH83GB4/ykkJSu/GQPX4DUjhy', NULL, 'user', NULL, '2025-07-09 13:01:48', '2025-07-09 13:01:48', 1, NULL, NULL, NULL, NULL),
(46, 4, NULL, 'Sonal', 'sonu43@gmail.com', NULL, '$2y$12$lq888pZCsbpSnAuEPnCMsuBpb.5CKLyrb90KmLzx1PKcFNrNJkpEq', NULL, 'user', NULL, '2025-07-10 11:38:02', '2025-07-10 11:38:02', 1, NULL, NULL, NULL, NULL),
(47, 5, NULL, 'RS Gupta', 'rsk@gmail.com', NULL, '$2y$12$fkNLe/pipC0MBYcngbTO6O9mxSzjhT/0Zm07mYa.jj7lWqNWwlAJi', NULL, 'user', NULL, '2025-07-10 11:43:37', '2025-07-10 11:43:37', 1, NULL, NULL, NULL, NULL),
(48, 7, NULL, 'Studio', 'studio23@gmail.com', NULL, '$2y$12$pSPDQeSBo6ruHWMrpsOMTeR3loJYnU/I6sNuwYkSN1y656UoWo3Jm', NULL, 'user', NULL, '2025-07-15 05:59:59', '2025-07-15 05:59:59', 1, NULL, NULL, NULL, NULL),
(49, 8, NULL, 'Sonal', 'son35u@gmail.com', NULL, '$2y$12$2is5fEs1Wdl3GiEAC6OsB.CMk8yGmqtD1dlmMvklHN.fkpbB48m/u', NULL, 'user', NULL, '2025-07-15 06:25:34', '2025-07-15 06:25:34', 1, NULL, NULL, NULL, NULL),
(50, 1, NULL, 'Kb', 'kb23@gmail.com', NULL, '$2y$12$YuZMK7tjHFmm7Gvu9RAXQuqJ5RaPn5f93RcEdF6ZvF.0DIDMmmlT2', NULL, 'customer', NULL, '2025-07-16 10:59:17', '2025-07-16 10:59:17', 1, NULL, NULL, NULL, NULL),
(51, 1, NULL, 'kbname', 'kbname@gmail.com', NULL, '$2y$12$rmeukVEFZ1wI5jYAyEpaz.UGFyiWvNpUf6bNV9uZdi2DPQMHgCuTG', NULL, 'customer', NULL, '2025-07-16 11:04:11', '2025-07-16 11:04:11', 1, NULL, NULL, NULL, NULL),
(52, 1, 6, 'demo', 'demo@gmail.com', NULL, '$2y$12$zabbYYBfRTjjfh2K6Jg2vOeO/ypyS9HXyxNwogyWzIRey1mL4AU8S', NULL, 'customer', NULL, '2025-07-16 11:08:09', '2025-07-16 11:08:09', 1, NULL, NULL, NULL, NULL),
(53, 1, 5, 'Kamlesh', 'kbup@gmail.com', NULL, '$2y$12$NgAxaetlfiJkAaq43PP8OOmSbqrnzwQLLXSE5NRcV/5Z90/aHnLSO', NULL, 'crew', NULL, '2025-07-16 11:44:47', '2025-07-16 11:44:47', 1, NULL, NULL, NULL, NULL),
(54, 1, 6, 'fsdfd', 'h@gmail.com', NULL, '$2y$12$RBbUH3/fp3.2954Zcs/eWujtC2DQ.H78gpxpaXXP.tUOY/XCcVQA2', NULL, 'crew', NULL, '2025-07-18 22:12:47', '2025-07-18 22:12:47', 1, NULL, NULL, NULL, NULL),
(55, 1, 7, 'ghgtry', 'tgey@gmail.com', NULL, '$2y$12$tszkQrDw8dOz0p/qkt6UyejhPSQngAGPoHI1K/e7.3bNe53Z46YTu', NULL, 'editor', NULL, '2025-07-19 00:17:45', '2025-07-19 00:17:45', 1, NULL, NULL, NULL, NULL),
(56, 1, 7, 'hrtry', 'ghj@gmail.com', NULL, '$2y$12$FWfkWJN6X6iWwcSjE9twh.KCNKKZmAWXPxusTB03a/W8vfANBtxxC', NULL, 'customer', NULL, '2025-07-19 00:19:19', '2025-07-19 00:19:19', 1, NULL, NULL, NULL, NULL),
(57, 1, 4, 'kamlesh', 'co@gmail.com', NULL, '$2y$12$wh2gP7MUsbgQM0jHOgrP5ewAJzPInIx5H7tyfn6OOFBJl6kZ0pWki', NULL, 'user', NULL, '2025-07-21 11:39:21', '2025-07-21 11:39:21', 1, NULL, NULL, NULL, NULL),
(58, 1, 5, 'Kamlesh', 'kbup@gmail.com', NULL, '$2y$12$mckjCD5xREWrVCT11itP4uE9MZDMcF/1rzNNEO1ks0KVbVaWBMziO', NULL, 'user', NULL, '2025-07-21 12:08:07', '2025-07-21 12:08:07', 1, NULL, NULL, NULL, NULL),
(59, 9, NULL, 'Aman', 'sankhastudio@gmail.com', NULL, '$2y$10$Is25YInWAHCbR9YTccMmJekqxoKsh90qrN7dVrhyjInbhNNON15Mq', NULL, 'admin', NULL, '2025-07-28 23:09:21', '2025-07-28 23:09:21', 1, NULL, NULL, NULL, NULL),
(60, 10, NULL, 'Shubham', 'Info@wittyshadows.com', NULL, '$2y$10$nSGCih3uZ0A8Io6vvDbFZ.JC/aXJVTg8O0/UxtqY1rxda73hfb17G', NULL, 'admin', NULL, '2025-07-31 00:15:13', '2025-07-31 00:15:13', 1, NULL, NULL, NULL, NULL),
(61, 11, NULL, 'ARK PICTURES', 'arkpicturesindia@gmail.com', NULL, '$2y$10$AjkN7AvQD6P6m3B4m7MSnuTts1qllojTU.6FOjyMXSEAdF1rn4/pO', NULL, 'user', NULL, '2025-08-05 22:30:32', '2025-08-05 22:30:32', 1, NULL, NULL, NULL, NULL),
(62, 12, NULL, 'Studio Sapna', 'studiosapna14@gmail.com', NULL, '$2y$10$kU5JKg7z.vq1LUvU0adUkOXMMsQM.HP44N9X72.0OkQ6lW8Rwt6Oy', NULL, 'user', NULL, '2025-08-05 22:42:19', '2025-08-05 22:42:19', 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users_logs`
--

CREATE TABLE `users_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tbl_usersID` varchar(255) NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','crew','editor','customer','user') NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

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
-- Indexes for table `company_business_address`
--
ALTER TABLE `company_business_address`
  ADD PRIMARY KEY (`id`),
  ADD KEY `companyId` (`companyId`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `company_master`
--
ALTER TABLE `company_master`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `company_master_logs`
--
ALTER TABLE `company_master_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crew_accounts`
--
ALTER TABLE `crew_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `crew_id` (`crew_id`),
  ADD KEY `crew_type` (`crew_type`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `crew_logs`
--
ALTER TABLE `crew_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crew_skill`
--
ALTER TABLE `crew_skill`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `crew_type` (`crew_type`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `customer_accounts`
--
ALTER TABLE `customer_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `customer_logs`
--
ALTER TABLE `customer_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `editing_package`
--
ALTER TABLE `editing_package`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `employee_details`
--
ALTER TABLE `employee_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `employee_details_logs`
--
ALTER TABLE `employee_details_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiry_ceremonies`
--
ALTER TABLE `enquiry_ceremonies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `ceremony_id` (`ceremony_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `enquiry_logs`
--
ALTER TABLE `enquiry_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_image_details`
--
ALTER TABLE `event_image_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_upload_img_id` (`event_upload_img_id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `event_service_qties`
--
ALTER TABLE `event_service_qties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `tblevent_id` (`tblevent_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `ceremony_id` (`ceremony_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `event_uploaded_images`
--
ALTER TABLE `event_uploaded_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `ceremony_id` (`ceremony_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `crew_id` (`crew_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `customer_billing_address_id` (`customer_billing_address_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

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
-- Indexes for table `jwt_tokens`
--
ALTER TABLE `jwt_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jwt_tokens_token_unique` (`token`) USING HASH;

--
-- Indexes for table `lead_logs`
--
ALTER TABLE `lead_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_album_types`
--
ALTER TABLE `master_album_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `master_camera_types`
--
ALTER TABLE `master_camera_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_ceremonies`
--
ALTER TABLE `master_ceremonies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_cover_types`
--
ALTER TABLE `master_cover_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `master_crews`
--
ALTER TABLE `master_crews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `crew_id` (`crew_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_customers`
--
ALTER TABLE `master_customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_customer_id_unique` (`customer_id`),
  ADD UNIQUE KEY `customers_customer_email_unique` (`customer_email`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_editors`
--
ALTER TABLE `master_editors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `editors_editor_id_unique` (`editor_id`),
  ADD UNIQUE KEY `editors_editor_email_unique` (`editor_email`),
  ADD UNIQUE KEY `master_editors_editor_id_unique` (`editor_id`),
  ADD UNIQUE KEY `master_editors_editor_email_unique` (`editor_email`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_enquiries`
--
ALTER TABLE `master_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `enquiry_id` (`enquiry_id`),
  ADD KEY `lead_id` (`lead_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `master_enquiry_remarks`
--
ALTER TABLE `master_enquiry_remarks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `enquiry_id` (`enquiry_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_events`
--
ALTER TABLE `master_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_leads`
--
ALTER TABLE `master_leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_media_prints`
--
ALTER TABLE `master_media_prints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_packages`
--
ALTER TABLE `master_packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `package_name` (`package_name`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_photoprint_size`
--
ALTER TABLE `master_photoprint_size`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_prefix`
--
ALTER TABLE `master_prefix`
  ADD PRIMARY KEY (`id`),
  ADD KEY `companyId` (`companyId`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_services`
--
ALTER TABLE `master_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `master_service_lab`
--
ALTER TABLE `master_service_lab`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `master_source_enquiry`
--
ALTER TABLE `master_source_enquiry`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `other_income_expense_account`
--
ALTER TABLE `other_income_expense_account`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `other_income_expense_account_logs`
--
ALTER TABLE `other_income_expense_account_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_details`
--
ALTER TABLE `package_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `editing_package_id` (`editing_package_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `package_services`
--
ALTER TABLE `package_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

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
-- Indexes for table `postproductions`
--
ALTER TABLE `postproductions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `ceremony_id` (`ceremony_id`),
  ADD KEY `crew_id` (`crew_id`),
  ADD KEY `editor_id` (`editor_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `quotation_format`
--
ALTER TABLE `quotation_format`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `quotation_format_logs`
--
ALTER TABLE `quotation_format_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_services`
--
ALTER TABLE `quotation_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_id` (`quotation_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `register_user`
--
ALTER TABLE `register_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tbl_counter_customer`
--
ALTER TABLE `tbl_counter_customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_counter_entry`
--
ALTER TABLE `tbl_counter_entry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_counter_entry_details`
--
ALTER TABLE `tbl_counter_entry_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `tbl_counter_entry_payment`
--
ALTER TABLE `tbl_counter_entry_payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `tbl_customer_event_payments`
--
ALTER TABLE `tbl_customer_event_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tblevent_id` (`tblevent_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_editing_order_booking`
--
ALTER TABLE `tbl_editing_order_booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `com_business_address_id` (`com_business_address_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_editing_order_booking_details`
--
ALTER TABLE `tbl_editing_order_booking_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `editing_order_id` (`editing_order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_editing_order_booking_service_details`
--
ALTER TABLE `tbl_editing_order_booking_service_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `editing_order_id` (`editing_order_id`),
  ADD KEY `editor_details_id` (`editor_details_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_events`
--
ALTER TABLE `tbl_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `com_business_address_id` (`com_business_address_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `quotation_id` (`quotation_id`),
  ADD KEY `enquiry_id` (`enquiry_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_event_ceremony_details`
--
ALTER TABLE `tbl_event_ceremony_details`
  ADD PRIMARY KEY (`ceremony_id`),
  ADD KEY `tblevent_id` (`tblevent_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `ceremony_no` (`ceremony_no`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_quotations`
--
ALTER TABLE `tbl_quotations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `com_business_address_id` (`com_business_address_id`),
  ADD KEY `q_id` (`q_id`),
  ADD KEY `enquiry_id` (`enquiry_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_reception_printing_qty`
--
ALTER TABLE `tbl_reception_printing_qty`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_service_booking_for`
--
ALTER TABLE `tbl_service_booking_for`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tblevent_id` (`tblevent_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `crew_id` (`crew_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `role_master_id` (`role_master_id`),
  ADD KEY `status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_business_address`
--
ALTER TABLE `company_business_address`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `company_master`
--
ALTER TABLE `company_master`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `company_master_logs`
--
ALTER TABLE `company_master_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `crew_accounts`
--
ALTER TABLE `crew_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `crew_logs`
--
ALTER TABLE `crew_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `crew_skill`
--
ALTER TABLE `crew_skill`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer_accounts`
--
ALTER TABLE `customer_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_logs`
--
ALTER TABLE `customer_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `editing_package`
--
ALTER TABLE `editing_package`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee_details`
--
ALTER TABLE `employee_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employee_details_logs`
--
ALTER TABLE `employee_details_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `enquiry_ceremonies`
--
ALTER TABLE `enquiry_ceremonies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `enquiry_logs`
--
ALTER TABLE `enquiry_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `event_image_details`
--
ALTER TABLE `event_image_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `event_service_qties`
--
ALTER TABLE `event_service_qties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `event_uploaded_images`
--
ALTER TABLE `event_uploaded_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jwt_tokens`
--
ALTER TABLE `jwt_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=276;

--
-- AUTO_INCREMENT for table `lead_logs`
--
ALTER TABLE `lead_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `master_album_types`
--
ALTER TABLE `master_album_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `master_camera_types`
--
ALTER TABLE `master_camera_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `master_ceremonies`
--
ALTER TABLE `master_ceremonies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `master_cover_types`
--
ALTER TABLE `master_cover_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `master_crews`
--
ALTER TABLE `master_crews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `master_customers`
--
ALTER TABLE `master_customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `master_editors`
--
ALTER TABLE `master_editors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_enquiries`
--
ALTER TABLE `master_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `master_enquiry_remarks`
--
ALTER TABLE `master_enquiry_remarks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `master_events`
--
ALTER TABLE `master_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `master_leads`
--
ALTER TABLE `master_leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `master_media_prints`
--
ALTER TABLE `master_media_prints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `master_packages`
--
ALTER TABLE `master_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `master_photoprint_size`
--
ALTER TABLE `master_photoprint_size`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `master_prefix`
--
ALTER TABLE `master_prefix`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `master_services`
--
ALTER TABLE `master_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `master_service_lab`
--
ALTER TABLE `master_service_lab`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `master_source_enquiry`
--
ALTER TABLE `master_source_enquiry`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `other_income_expense_account`
--
ALTER TABLE `other_income_expense_account`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `other_income_expense_account_logs`
--
ALTER TABLE `other_income_expense_account_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `package_details`
--
ALTER TABLE `package_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `package_services`
--
ALTER TABLE `package_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `postproductions`
--
ALTER TABLE `postproductions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `quotation_format`
--
ALTER TABLE `quotation_format`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `quotation_format_logs`
--
ALTER TABLE `quotation_format_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `quotation_services`
--
ALTER TABLE `quotation_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `register_user`
--
ALTER TABLE `register_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_counter_customer`
--
ALTER TABLE `tbl_counter_customer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_counter_entry`
--
ALTER TABLE `tbl_counter_entry`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_counter_entry_details`
--
ALTER TABLE `tbl_counter_entry_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_counter_entry_payment`
--
ALTER TABLE `tbl_counter_entry_payment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_customer_event_payments`
--
ALTER TABLE `tbl_customer_event_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_editing_order_booking`
--
ALTER TABLE `tbl_editing_order_booking`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_editing_order_booking_details`
--
ALTER TABLE `tbl_editing_order_booking_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_editing_order_booking_service_details`
--
ALTER TABLE `tbl_editing_order_booking_service_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_events`
--
ALTER TABLE `tbl_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_event_ceremony_details`
--
ALTER TABLE `tbl_event_ceremony_details`
  MODIFY `ceremony_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tbl_quotations`
--
ALTER TABLE `tbl_quotations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_reception_printing_qty`
--
ALTER TABLE `tbl_reception_printing_qty`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_service_booking_for`
--
ALTER TABLE `tbl_service_booking_for`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
