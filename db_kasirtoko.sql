-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 21, 2025 at 07:02 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kasirtoko`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualans`
--

CREATE TABLE `detail_penjualans` (
  `id` bigint UNSIGNED NOT NULL,
  `penjualan_id` bigint UNSIGNED NOT NULL,
  `produk_id` bigint UNSIGNED NOT NULL,
  `jumlah` int UNSIGNED NOT NULL,
  `harga_produk` int UNSIGNED NOT NULL,
  `subtotal` int UNSIGNED NOT NULL,
  `diskon` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `harga` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_penjualans`
--

INSERT INTO `detail_penjualans` (`id`, `penjualan_id`, `produk_id`, `jumlah`, `harga_produk`, `subtotal`, `diskon`, `created_at`, `updated_at`, `harga`) VALUES
(1, 1, 1, 1, 5000, 5000, 0, NULL, NULL, NULL),
(2, 1, 2, 1, 3500, 3500, 0, NULL, NULL, NULL),
(3, 2, 1, 2, 5000, 10000, 0, NULL, NULL, NULL),
(4, 2, 2, 1, 3500, 3500, 0, NULL, NULL, NULL),
(5, 17, 17, 1, 12900000, 12900000, 0, NULL, NULL, NULL),
(6, 17, 18, 1, 7500000, 6600000, 12, NULL, NULL, 6600000),
(7, 17, 19, 2, 11400000, 18468000, 19, NULL, NULL, 9234000),
(8, 18, 20, 2, 15000000, 28500000, 5, NULL, NULL, 14250000),
(9, 18, 21, 1, 16700000, 16366000, 2, NULL, NULL, 16366000),
(10, 18, 22, 1, 6800000, 5372000, 21, NULL, NULL, 5372000),
(11, 19, 23, 1, 4500000, 4050000, 10, NULL, NULL, 4050000),
(12, 19, 24, 2, 6800000, 12240000, 10, NULL, NULL, 6120000),
(13, 19, 17, 1, 12900000, 12900000, 0, NULL, NULL, 12900000),
(14, 19, 18, 1, 7500000, 6600000, 12, NULL, NULL, 6600000),
(15, 20, 4, 1, 24000000, 22800000, 5, NULL, NULL, 22800000),
(16, 20, 5, 1, 10800000, 8532000, 21, NULL, NULL, 8532000),
(17, 20, 6, 2, 17500000, 35000000, 0, NULL, NULL, 17500000),
(18, 21, 7, 1, 21000000, 14490000, 31, NULL, NULL, 14490000),
(19, 21, 8, 1, 9900000, 7920000, 20, NULL, NULL, 7920000),
(20, 21, 9, 1, 14200000, 12070000, 15, NULL, NULL, 12070000),
(21, 22, 10, 1, 13500000, 12150000, 10, NULL, NULL, 12150000),
(22, 22, 11, 1, 22800000, 21660000, 5, NULL, NULL, 21660000),
(23, 22, 8, 1, 9900000, 7920000, 20, NULL, NULL, 7920000),
(24, 22, 6, 1, 17500000, 17500000, 0, NULL, NULL, 17500000),
(25, 23, 17, 1, 12900000, 12900000, 0, NULL, NULL, 12900000),
(26, 23, 18, 1, 7500000, 6600000, 12, NULL, NULL, 6600000),
(27, 23, 19, 1, 11400000, 9234000, 19, NULL, NULL, 9234000),
(28, 23, 20, 1, 15000000, 14250000, 5, NULL, NULL, 14250000),
(29, 23, 21, 1, 16700000, 16366000, 2, NULL, NULL, 16366000),
(30, 23, 22, 1, 6800000, 5372000, 21, NULL, NULL, 5372000),
(31, 23, 23, 1, 4500000, 4050000, 10, NULL, NULL, 4050000),
(32, 23, 24, 1, 6800000, 6120000, 10, NULL, NULL, 6120000),
(33, 23, 4, 1, 24000000, 22800000, 5, NULL, NULL, 22800000),
(34, 23, 5, 1, 10800000, 8532000, 21, NULL, NULL, 8532000),
(35, 23, 6, 1, 17500000, 17500000, 0, NULL, NULL, 17500000),
(36, 23, 7, 1, 21000000, 14490000, 31, NULL, NULL, 14490000),
(37, 23, 8, 1, 9900000, 7920000, 20, NULL, NULL, 7920000),
(38, 23, 9, 1, 14200000, 12070000, 15, NULL, NULL, 12070000),
(39, 23, 10, 1, 13500000, 12150000, 10, NULL, NULL, 12150000),
(40, 23, 11, 1, 22800000, 21660000, 5, NULL, NULL, 21660000),
(41, 24, 1, 250, 5000, 125000, 90, NULL, NULL, 500),
(44, 27, 2, 140, 4000, 560000, 0, NULL, NULL, 4000),
(45, 30, 2, 1, 4000, 4000, 0, NULL, NULL, 4000),
(46, 31, 40, 1, 18000, 18000, 0, NULL, NULL, 18000),
(47, 31, 41, 1, 25000, 25000, 0, NULL, NULL, 25000),
(48, 31, 42, 1, 22000, 17600, 20, NULL, NULL, 17600),
(49, 32, 43, 1, 350000, 297500, 15, NULL, NULL, 297500),
(50, 32, 44, 1, 420000, 378000, 10, NULL, NULL, 378000),
(51, 32, 45, 1, 280000, 218400, 22, NULL, NULL, 218400),
(52, 33, 33, 1, 75000, 71250, 5, NULL, NULL, 71250),
(53, 33, 34, 1, 28000, 28000, 0, NULL, NULL, 28000),
(54, 33, 35, 1, 180000, 162000, 10, NULL, NULL, 162000),
(55, 33, 36, 1, 20000, 20000, 0, NULL, NULL, 20000),
(56, 34, 38, 1, 35000, 33250, 5, NULL, NULL, 33250),
(57, 34, 40, 1, 18000, 18000, 0, NULL, NULL, 18000),
(58, 34, 41, 2, 25000, 50000, 0, NULL, NULL, 25000),
(59, 35, 47, 1, 150000, 90000, 40, NULL, NULL, 90000),
(60, 36, 2, 1, 4000, 4000, 0, NULL, NULL, 4000),
(61, 49, 25, 1, 950000, 950000, 0, NULL, NULL, 950000),
(62, 53, 25, 1, 950000, 950000, 0, NULL, NULL, 950000),
(63, 54, 25, 1, 950000, 950000, 0, NULL, NULL, 950000),
(64, 55, 25, 1, 950000, 950000, 0, NULL, NULL, 950000),
(65, 56, 48, 1, 2000000, 1000000, 50, NULL, NULL, 1000000),
(66, 60, 1, 1, 5000, 5000, 0, NULL, NULL, 5000),
(67, 61, 48, 1, 2000000, 1000000, 50, NULL, NULL, 1000000),
(68, 62, 2, 1, 4000, 4000, 0, NULL, NULL, 4000),
(69, 63, 2, 4, 4000, 16000, 0, NULL, NULL, 4000),
(70, 64, 25, 1, 950000, 950000, 0, NULL, NULL, 950000),
(71, 65, 3, 1, 12500000, 11250000, 10, NULL, NULL, 11250000),
(72, 66, 2, 1, 4000, 4000, 0, NULL, NULL, 4000);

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
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman'),
(3, 'Laptop'),
(4, 'Handphone'),
(5, 'Mainan'),
(6, 'Kecantikan'),
(7, 'Kesehatan'),
(8, 'Elektronik'),
(9, 'Pakaian');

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
(5, '2025_07_24_175827_create_pelanggans_table', 1),
(6, '2025_07_24_195025_create_kategoris_table', 1),
(7, '2025_07_26_111948_create_produks_table', 1),
(8, '2025_07_28_075621_create_stoks_table', 1),
(9, '2025_07_29_101140_create_penjualans_table', 1),
(10, '2025_07_29_101208_create_detail_penjualans_table', 1),
(11, '2025_08_09_142644_add_timestamps_to_penjualans_table', 1),
(12, '2025_09_02_070016_add_tanggal_update_to_stoks_table', 1),
(13, '2025_09_09_092340_add_alasan_batal_to_penjualans_table', 2);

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
-- Table structure for table `pelanggans`
--

CREATE TABLE `pelanggans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` tinytext COLLATE utf8mb4_unicode_ci,
  `nomor_tlp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggans`
--

INSERT INTO `pelanggans` (`id`, `nama`, `alamat`, `nomor_tlp`) VALUES
(1, 'Khaeru', 'padaherang', '12345678900000'),
(2, 'Nave', 'Las Vegas', '08123456788'),
(3, 'Liora Winters', 'Rosewood Street No. 12, Jakarta', '081244559931'),
(4, 'Avenelle Cross', 'Greenhill Avenue Blok B2, Bandung', '082177992234'),
(5, 'Ceyra Morgan', 'Maple Drive No. 45, Surabaya', '085766331188'),
(6, 'Elvorin Hale', 'Silverlake District, Medan', '081322995677'),
(7, 'Thalren Voss', 'Skyview Tower 10th floor, Semarang', '088211449922'),
(8, 'Seraphine Vale', 'Kingsroad No.98, Yogyakarta', '081966774455'),
(9, 'Drexan Cole', 'Ravenwood Lane No.23, Denpasar', '087890556677'),
(10, 'Nyvelle Arden', 'Ocean Breeze Street No.17, Malang', '082233441189'),
(11, 'Korvin Ashford', 'Belmont Residence Blok A1, Bekasi', '085277006655'),
(12, 'Amarel Dusk', 'Sunset Boulevard No.101,Makassar', '081755223341'),
(13, 'Ibu Yeni Rahmawati', 'Karangsari', '085659333075'),
(14, 'Pak Ade Roni', 'Tasik', '085223807638'),
(15, 'Pak Iip Abdur Rohim', 'Padaherang', '082129449507'),
(16, 'Pak Aldhi Ekananda A R', 'Tunggilis', '082219401500'),
(17, 'Pak Patah Yasin', 'Padaherang', '082119249989'),
(19, 'CUSTOMER', '-', '-'),
(20, 'Raizya Diandra', 'bagolo', '012345678902');

-- --------------------------------------------------------

--
-- Table structure for table `penjualans`
--

CREATE TABLE `penjualans` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `pelanggan_id` bigint UNSIGNED NOT NULL,
  `nomor_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` datetime NOT NULL,
  `subtotal` int UNSIGNED NOT NULL,
  `pajak` int UNSIGNED NOT NULL,
  `total` int UNSIGNED NOT NULL,
  `tunai` int UNSIGNED NOT NULL,
  `kembalian` bigint UNSIGNED NOT NULL,
  `status` enum('selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alasan_batal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_unik` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penjualans`
--

INSERT INTO `penjualans` (`id`, `user_id`, `pelanggan_id`, `nomor_transaksi`, `tanggal`, `subtotal`, `pajak`, `total`, `tunai`, `kembalian`, `status`, `created_at`, `updated_at`, `alasan_batal`, `nama_unik`) VALUES
(1, 1, 1, '202509030001', '2025-09-03 06:55:33', 8500, 850, 9350, 10000, 650, 'batal', '2025-09-02 23:55:33', '2025-09-09 02:37:26', NULL, NULL),
(2, 2, 2, '202509030002', '2025-09-03 06:55:33', 13500, 1350, 14850, 20000, 5150, 'selesai', '2025-09-02 23:55:33', '2025-09-02 23:55:33', NULL, NULL),
(17, 1, 6, '202509030003', '2025-09-03 08:48:31', 37968000, 3796800, 41764800, 50000000, 8235200, 'selesai', '2025-09-03 01:48:31', '2025-09-03 01:48:31', NULL, NULL),
(18, 1, 10, '202509030018', '2025-09-03 08:56:35', 50238000, 5023800, 55261800, 60000000, 4738200, 'selesai', '2025-09-03 01:56:35', '2025-09-03 01:56:35', NULL, NULL),
(19, 1, 8, '202509030019', '2025-09-03 09:00:36', 35790000, 3579000, 39369000, 40000000, 631000, 'batal', '2025-09-03 02:00:36', '2025-09-03 04:45:53', NULL, NULL),
(20, 1, 9, '202509030020', '2025-09-03 09:01:35', 66332000, 6633200, 72965200, 75000000, 2034800, 'selesai', '2025-09-03 02:01:35', '2025-09-03 02:01:35', NULL, NULL),
(21, 1, 12, '202509030021', '2025-09-03 09:02:22', 34480000, 3448000, 37928000, 38000000, 72000, 'selesai', '2025-09-03 02:02:22', '2025-09-03 02:02:22', NULL, NULL),
(22, 1, 4, '202509030022', '2025-09-03 09:03:28', 59230000, 5923000, 65153000, 66000000, 847000, 'batal', '2025-09-03 02:03:28', '2025-09-09 02:28:09', NULL, NULL),
(23, 6, 3, '202509060023', '2025-09-06 20:10:12', 192014000, 19201400, 211215400, 212000000, 784600, 'selesai', '2025-09-06 13:10:12', '2025-09-06 13:10:12', NULL, NULL),
(24, 6, 7, '202509070024', '2025-09-07 20:05:31', 125000, 12500, 137500, 150000, 12500, 'selesai', '2025-09-07 13:05:31', '2025-09-07 13:05:31', NULL, NULL),
(27, 6, 9, '202509070025', '2025-09-07 20:14:43', 560000, 56000, 616000, 700000, 84000, 'selesai', '2025-09-07 13:14:43', '2025-09-07 13:14:43', NULL, NULL),
(30, 6, 11, '202509070028', '2025-09-07 20:15:43', 4000, 400, 4400, 5000, 600, 'batal', '2025-09-07 13:15:43', '2025-09-07 13:17:18', NULL, NULL),
(31, 6, 13, '202509080031', '2025-09-08 09:04:01', 60600, 6060, 66660, 70000, 3340, 'selesai', '2025-09-08 02:04:01', '2025-09-08 02:04:01', NULL, NULL),
(32, 6, 14, '202509080032', '2025-09-08 09:05:28', 893900, 89390, 983290, 1000000, 16710, 'selesai', '2025-09-08 02:05:28', '2025-09-08 02:05:28', NULL, NULL),
(33, 6, 17, '202509080033', '2025-09-08 09:07:55', 281250, 28125, 309375, 310000, 625, 'batal', '2025-09-08 02:07:55', '2025-09-09 02:46:39', 'salah input barang', NULL),
(34, 6, 15, '202509080034', '2025-09-08 09:10:16', 101250, 10125, 111375, 115000, 3625, 'selesai', '2025-09-08 02:10:16', '2025-09-08 02:10:16', NULL, NULL),
(35, 1, 14, '202509080035', '2025-09-08 11:04:44', 90000, 9000, 99000, 100000, 1000, 'selesai', '2025-09-08 04:04:44', '2025-09-08 04:04:44', NULL, NULL),
(36, 6, 1, '202509090036', '2025-09-09 07:22:33', 4000, 400, 4400, 5000, 600, 'batal', '2025-09-09 00:22:33', '2025-09-09 00:22:54', NULL, NULL),
(49, 1, 4, '202509090037', '2025-09-09 08:36:38', 950000, 95000, 1045000, 1050000, 5000, 'selesai', '2025-09-09 01:36:38', '2025-09-09 01:36:38', NULL, NULL),
(53, 1, 4, '202509090050', '2025-09-09 08:48:27', 950000, 95000, 1045000, 1050000, 5000, 'batal', '2025-09-09 01:48:27', '2025-09-09 02:21:14', NULL, NULL),
(54, 1, 5, '202509090054', '2025-09-09 09:04:30', 950000, 95000, 1045000, 50000000, 48955000, 'batal', '2025-09-09 02:04:30', '2025-09-09 02:05:09', 'berubah pikiran', NULL),
(55, 1, 13, '202509090055', '2025-09-09 11:00:47', 950000, 95000, 1045000, 50000000, 48955000, 'batal', '2025-09-09 04:00:47', '2025-09-09 04:01:03', 'berubah pikiran', NULL),
(56, 20, 13, '202509090056', '2025-09-09 11:50:39', 1000000, 100000, 1100000, 2000000, 900000, 'batal', '2025-09-09 04:50:39', '2025-09-09 04:52:47', 'salah beli jaket', NULL),
(60, 1, 19, '202509100057', '2025-09-10 06:57:07', 5000, 500, 5500, 6000, 500, 'selesai', '2025-09-09 23:57:07', '2025-09-09 23:57:07', NULL, 'CUSTOMER250910072B'),
(61, 1, 19, '202509100061', '2025-09-10 07:55:15', 1000000, 100000, 1100000, 1100000, 0, 'selesai', '2025-09-10 00:55:15', '2025-09-10 00:55:15', NULL, ' CUSTOMER2509107F39'),
(62, 1, 19, '202509100062', '2025-09-10 08:16:35', 4000, 400, 4400, 4500, 100, 'batal', '2025-09-10 01:16:35', '2025-09-10 13:11:55', 'berubah pikiran', ' CUSTOMER25091044F6'),
(63, 1, 19, '202509100063', '2025-09-10 08:29:36', 16000, 1600, 17600, 20000, 2400, 'selesai', '2025-09-10 01:29:36', '2025-09-10 01:29:36', NULL, 'CUSTOMER25091003AF'),
(64, 1, 11, '202509100064', '2025-09-10 09:16:43', 950000, 95000, 1045000, 1050000, 5000, 'selesai', '2025-09-10 02:16:43', '2025-09-10 02:16:43', NULL, NULL),
(65, 1, 19, '202509100065', '2025-09-10 10:03:29', 11250000, 1125000, 12375000, 12400000, 25000, 'selesai', '2025-09-10 03:03:29', '2025-09-10 03:03:29', NULL, 'CUSTOMER250910RJ'),
(66, 1, 19, '202509100066', '2025-09-10 13:22:10', 4000, 400, 4400, 5000, 600, 'selesai', '2025-09-10 06:22:10', '2025-09-10 06:22:10', NULL, 'CUSTOMER250910HH');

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
-- Table structure for table `produks`
--

CREATE TABLE `produks` (
  `id` bigint UNSIGNED NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `kode_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int UNSIGNED NOT NULL,
  `harga_produk` int UNSIGNED NOT NULL,
  `diskon` int UNSIGNED NOT NULL DEFAULT '0',
  `stok` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produks`
--

INSERT INTO `produks` (`id`, `kategori_id`, `kode_produk`, `nama_produk`, `harga`, `harga_produk`, `diskon`, `stok`) VALUES
(1, 1, '1001', 'Chiki Taro', 5000, 5000, 0, 0),
(2, 2, '1002', 'Le Mineral', 4000, 4000, 0, 6),
(3, 3, '1003', 'Acer Swift X14', 11250000, 12500000, 10, 237),
(4, 3, '1004', 'Asus ROG Zephyrus G14', 22800000, 24000000, 5, 126),
(5, 3, '1005', 'Lenovo ThinkBook 14 Gen 4', 8532000, 10800000, 21, 214),
(6, 3, '265', 'Macbook Air M2 13', 17500000, 17500000, 0, 305),
(7, 3, '125', 'Dell XPS 13 Plus', 14490000, 21000000, 31, 170),
(8, 3, '132', 'HP Pavilion 15', 7920000, 9900000, 20, 120),
(9, 3, '128', 'MSI Katana GFF66', 12070000, 14200000, 15, 126),
(10, 3, '131', 'Asus TUF Gaming A15', 12150000, 13500000, 10, 110),
(11, 3, '313', 'Lenovo Legion 5 Pro', 21660000, 22800000, 5, 181),
(12, 3, '158', 'Razer Blade 15', 32200000, 35000000, 8, 100),
(13, 4, '943', 'iPhone 14 Pro Max 256GB', 17999100, 19999000, 10, 230),
(14, 4, '247', 'Samsung Galaxy S23 Ultra', 18500000, 18500000, 0, 129),
(15, 4, '233', 'Xiaomi 13T Pro 12/512GB', 6256000, 9200000, 32, 398),
(16, 4, '272', 'Oppo Find X6 Pro', 10350000, 13800000, 25, 348),
(17, 4, '121', 'Vivo X90 Pro', 12900000, 12900000, 0, 234),
(18, 4, '129', 'Realme GT Neo 5', 6600000, 7500000, 12, 378),
(19, 4, '358', 'OnePlus 11 5G', 9234000, 11400000, 19, 369),
(20, 4, '429', 'Google Pixel 7 Pro', 14250000, 15000000, 5, 162),
(21, 4, '137', 'Asus ROG Phone 7 Ultimate', 16366000, 16700000, 2, 125),
(22, 4, '364', 'Infinix Zero Ultra', 5372000, 6800000, 21, 235),
(23, 5, '937', 'Lego Star Wars Millennium Falcon', 4050000, 4500000, 10, 297),
(24, 5, '237', 'Lego Technic Lamborghini Sian', 6120000, 6800000, 10, 289),
(25, 5, '123', 'Hot Wheels Premium Collector Set', 950000, 950000, 0, 490),
(26, 5, '047', 'Hot Wheels Super Track Pack', 840000, 1200000, 30, 237),
(27, 5, '102', 'Funko Pop! Marvel Iron Man', 273600, 380000, 28, 472),
(28, 5, '023', 'Funko Pop! Stranger Things Eleven', 290500, 350000, 17, 283),
(29, 5, '012', 'NERF Elite Blaster X', 1125000, 1250000, 10, 282),
(30, 5, '453', 'NERF Ultra One Motorized Blaster', 1400000, 1750000, 20, 382),
(31, 5, '210', 'Bayblade burst Turbo Set', 319500, 450000, 29, 237),
(32, 5, '202', 'Monopoly Classic Edition', 385000, 550000, 30, 238),
(33, 7, '372', 'Suplemen Omega 3 (Botol isi 60 kapsul)', 71250, 75000, 5, 237),
(34, 7, '349', 'Minyak Kayu Putih 120ml', 28000, 28000, 0, 128),
(35, 7, '548', 'Tensimeter Manual', 162000, 180000, 10, 67),
(36, 7, '283', 'Plester Luka (box isi 50 pcs)', 20000, 20000, 0, 439),
(37, 7, '486', 'Obat Masuk Angin Cair 30ml', 12000, 12000, 0, 273),
(38, 6, '192', 'Facial Wash Aloe Vera 100ml', 33250, 35000, 5, 836),
(39, 6, '948', 'Hair Serum 50ml', 49500, 55000, 10, 827),
(40, 6, '159', 'Lip Balm Natural 10gr', 18000, 18000, 0, 285),
(41, 6, '874', 'Masker Wajah Charcoal (pack isi 10)', 25000, 25000, 0, 267),
(42, 6, '528', 'Hand Cream 50ml', 17600, 22000, 20, 272),
(43, 8, '931', 'Dispenser Air Galon', 297500, 350000, 15, 182),
(44, 8, '180', 'Rice Cooker 1.8L', 378000, 420000, 10, 314),
(45, 8, '939', 'Mixer Tangan 200 Watt', 218400, 280000, 22, 170),
(46, 8, '738', 'Set Top Box Digital DVB-To2', 144000, 160000, 10, 287),
(47, 8, '428', 'Speaker Bluetooth Mini', 90000, 150000, 40, 420),
(48, 9, '100999', 'Jaket', 1000000, 2000000, 50, 19);

-- --------------------------------------------------------

--
-- Table structure for table `stoks`
--

CREATE TABLE `stoks` (
  `id` bigint UNSIGNED NOT NULL,
  `produk_id` bigint UNSIGNED NOT NULL,
  `nama_suplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `tanggal_update` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stoks`
--

INSERT INTO `stoks` (`id`, `produk_id`, `nama_suplier`, `jumlah`, `tanggal`, `tanggal_update`) VALUES
(1, 1, 'Toko Haji Usman', 250, '2025-08-27', NULL),
(2, 2, 'Agen Le Mineral', 150, '2025-08-27', NULL),
(3, 3, 'PT Acerindo Tech', 238, '2025-09-03', NULL),
(4, 4, 'Asus Nusantara', 128, '2025-09-03', NULL),
(5, 5, 'Lenovo ID Distribution', 216, '2025-09-03', NULL),
(6, 6, 'Apple Authorized Reseller', 308, '2025-09-03', NULL),
(7, 7, 'Dell Indonesia', 172, '2025-09-03', NULL),
(8, 8, 'HP Tech Indonesia', 122, '2025-09-03', NULL),
(9, 9, 'MSI Gaming Supply', 128, '2025-09-03', NULL),
(10, 10, 'Asus Nusantara', 111, '2025-09-03', NULL),
(11, 11, 'Lenovo ID Distribution', 182, '2025-09-03', NULL),
(12, 12, 'Razer Global Partner', 100, '2025-09-03', NULL),
(13, 13, 'iBox Indonesia', 230, '2025-09-03', NULL),
(14, 14, 'Samsung Official Partner', 129, '2025-09-03', NULL),
(15, 15, 'Xiaomi Authorized Distributor', 398, '2025-09-03', NULL),
(16, 16, 'OPPO Indonesia', 348, '2025-09-03', NULL),
(17, 17, 'Vivo Mobile Nusantara', 237, '2025-09-03', NULL),
(18, 18, 'Realme Indonesia', 381, '2025-09-03', NULL),
(19, 19, 'OnePlus Asia Partner', 372, '2025-09-03', NULL),
(20, 20, 'Google Pixel Importer', 165, '2025-09-03', NULL),
(21, 21, 'Asus Mobile Nusantara', 127, '2025-09-03', NULL),
(22, 22, 'Infinix Official Store', 237, '2025-09-03', NULL),
(23, 23, 'LEGO Official Store', 299, '2025-09-03', NULL),
(24, 24, 'LEGO Official Store', 292, '2025-09-03', NULL),
(25, 25, 'Mattel Indonesia', 492, '2025-09-03', NULL),
(26, 26, 'Mattel Indonesia', 237, '2025-09-03', '2025-09-03'),
(27, 27, 'Funko Authorized Dealer', 472, '2025-09-03', NULL),
(28, 28, 'Funko Authorized Dealer', 283, '2025-09-03', NULL),
(29, 29, 'Hasbro Indonesia', 282, '2025-09-03', NULL),
(30, 30, 'Hasbro Indonesia', 382, '2025-09-03', NULL),
(31, 31, 'Takara Tomy Distributor', 237, '2025-09-03', NULL),
(32, 32, 'Hasbro Indonesia', 238, '2025-09-03', '2025-09-03'),
(33, 2, 'Agen Le mineral', 1, '2025-09-07', '2025-09-07'),
(34, 33, 'PT Sehat Selalu Farma', 237, '2025-09-08', NULL),
(35, 34, 'PT Natural Abadi', 128, '2025-09-08', NULL),
(36, 35, 'PT Medisindo Jaya', 67, '2025-09-08', NULL),
(37, 36, 'PT Alat Kesehatan Nusantara', 439, '2025-09-08', NULL),
(38, 37, 'PT Herbalindo Makmur', 273, '2025-09-08', NULL),
(39, 38, 'PT Cantik Abadi', 837, '2025-09-08', NULL),
(40, 39, 'PT Glamorindo', 827, '2025-09-08', NULL),
(41, 40, 'PT Beauty Glow', 287, '2025-09-08', NULL),
(42, 41, 'PT Glow Skin Care', 270, '2025-09-08', NULL),
(43, 42, 'PT Lestari Kosmetik', 273, '2025-09-08', NULL),
(44, 43, 'PT Elektronik Jaya', 183, '2025-09-08', NULL),
(45, 44, 'PT Dapur Sejahtera', 315, '2025-09-08', NULL),
(46, 45, 'Kitchen Tools Nusantara', 171, '2025-09-08', NULL),
(47, 46, 'Vision Media', 287, '2025-09-08', NULL),
(48, 47, 'Audio Elektronik Indonesia', 421, '2025-09-08', NULL),
(49, 48, 'PT Airlangga', 20, '2025-09-09', '2025-09-09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `profile_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `profile_photo`) VALUES
(1, 'Kaeon', 'admin', '$2y$12$FGLzcbZZ7RjaL2hrL.JNpOsPr.1JieLsVpzi8bjUqFi/ExOBUiFvu', 'admin', NULL, '2025-09-02 23:55:32', '2025-09-02 23:55:32', NULL),
(2, 'Aufy', 'petugas', '$2y$12$fO9rLhf6uAk6cFsgY7m6eeQ2KQC9lzpP.FRffqAaxb2K2RRjmOGmS', 'petugas', NULL, '2025-09-02 23:55:33', '2025-09-02 23:55:33', NULL),
(3, 'Malfy', 'malfyadmin', '$2y$12$0p85ZiE8VGCVv5wz5.MgKOaGmFXlRWwUT6VSVBF3oyev.cbRvL/QO', 'admin', NULL, '2025-09-02 23:56:53', '2025-09-02 23:56:53', NULL),
(4, 'Sam', 'samadmin', '$2y$12$8O7.C95MHla2DN7dPAaEreIWzNapf.ZN5RPtw/I6FgaO3/b1BmB3m', 'admin', NULL, '2025-09-02 23:57:24', '2025-09-02 23:57:24', NULL),
(6, 'Zyvern', 'vernadmin', '$2y$12$TFLdmL0RF87j/EucckOPReUjNXp7nEanCbktSNMdauz3vRKw8LRYu', 'admin', NULL, '2025-09-03 00:00:20', '2025-09-03 00:00:20', NULL),
(7, 'Kairon', 'kaironadmin', '$2y$12$CWYLTuBNZ1ACKHZAMxL5bOtRqtTo1MYmjpb3.6S3AQobKFj2DLOf.', 'admin', NULL, '2025-09-03 00:00:51', '2025-09-03 00:00:51', NULL),
(8, 'Alveron', 'petugasalveron', '$2y$12$zgK5zfRsMu5w2extULCpxeX8oTUJt9rXqXieRnvEudaH3TnfIsggi', 'petugas', NULL, '2025-09-03 00:01:40', '2025-09-03 00:01:40', NULL),
(9, 'Ceyric', 'petugasceyric', '$2y$12$SOtjh9kOIEckIxghw7Q01e7fZqaJxSt8g5q/sptufFEYvkMT/riIG', 'petugas', NULL, '2025-09-03 00:02:03', '2025-09-03 00:02:03', NULL),
(10, 'Novera', 'petugasnovera', '$2y$12$wIqaMzPOY4JFSwACk6S3J.SjsV4aeUIPbd2dTF7xpvZNctIxwVo3e', 'petugas', NULL, '2025-09-03 00:02:59', '2025-09-03 00:02:59', NULL),
(11, 'Sylven', 'petugassylven', '$2y$12$GDZH7vGRi5HzabqNkCFODOvPVU88gzignJ/V0pmrqrImOEuxJedfS', 'petugas', NULL, '2025-09-03 00:03:47', '2025-09-03 00:03:47', NULL),
(12, 'Darian', 'petugasdarian', '$2y$12$xp/MBh3feod/7yFWKVPx4.dcVLXwCyKaeVA6XkdP05X/iTZtnnEHO', 'petugas', NULL, '2025-09-03 00:04:08', '2025-09-03 00:04:08', NULL),
(13, 'Ethan Cole', 'ethanadmin', '$2y$12$9y2KZGckYQ2JKt.qRkCTseBD4GoWhrub1y8j2rD3COjOYQDV3iV4q', 'admin', NULL, '2025-09-08 01:57:08', '2025-09-08 01:57:08', NULL),
(14, 'Liam Westwood', 'liamadmin', '$2y$12$cD88R38Cy4GZGZupzhztl.9La7tbIgEg/2iC35D8mbntBEstl.0nS', 'admin', NULL, '2025-09-08 01:57:35', '2025-09-08 01:57:35', NULL),
(15, 'Ava Sinclair', 'avaadmin', '$2y$12$Vg3tpUmn6Vkxtk/0XjnWqulMPMyLDxdbnBlqjq9DX8jXgdXCr62sO', 'admin', NULL, '2025-09-08 01:58:05', '2025-09-08 01:58:05', NULL),
(16, 'Noah Prescott', 'noahadmin', '$2y$12$.5/Y53wDDa73/pE19Gxcp.xAp2x08dCHFBUdRw2ab9zGhKApqA6je', 'admin', NULL, '2025-09-08 01:58:24', '2025-09-08 01:58:24', NULL),
(17, 'Isla Montgomery', 'petugasisla', '$2y$12$8JN.JnzPZQKZsZsZHlwdO.vzy313f5HqrVHDGttqXCrTEIoXUzbhS', 'petugas', NULL, '2025-09-08 01:58:55', '2025-09-08 01:58:55', NULL),
(18, 'Iip', 'iip', '$2y$12$lpFchB3vp/h3v9C8vxy47ezecsXMjRq0jT.uD4FX8NxfBpazj1ETG', 'petugas', NULL, '2025-09-08 03:58:48', '2025-09-08 03:58:48', NULL),
(20, 'pa aldhi', 'admin toko', '$2y$12$WhBgdYnriTxoHuaoBz9//epPGvE5Vm54rMGUSbfZeLivr0dZEi4cy', 'admin', NULL, '2025-09-09 04:36:11', '2025-09-09 04:36:11', NULL),
(22, 'Eon', 'admina', '$2y$12$FGLzcbZZ7RjaL2hrL.JNpOsPr.1JieLsVpzi8bjUqFi/ExOBUiFvu', 'admin', NULL, '2025-09-10 14:30:05', '2025-10-21 07:01:14', 'profile_photos/ML3kw7QbvFIxeFe8tboyg2Nz8OfLpPUkwssr2KlS.png'),
(23, 'Khoerul Rauf', 'rauf', '$2y$12$xD/toZwUaM/sPwmikQbll.v74wzeLAe5hMI6K2/lWAtj777687GHW', 'admin', NULL, '2025-09-17 03:42:15', '2025-09-17 03:42:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_penjualans_penjualan_id_foreign` (`penjualan_id`),
  ADD KEY `detail_penjualans_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penjualans_nomor_transaksi_unique` (`nomor_transaksi`),
  ADD KEY `penjualans_user_id_foreign` (`user_id`),
  ADD KEY `penjualans_pelanggan_id_foreign` (`pelanggan_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produks_kode_produk_unique` (`kode_produk`),
  ADD KEY `produks_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `stoks`
--
ALTER TABLE `stoks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stoks_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `penjualans`
--
ALTER TABLE `penjualans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `stoks`
--
ALTER TABLE `stoks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  ADD CONSTRAINT `detail_penjualans_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_penjualans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD CONSTRAINT `penjualans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`),
  ADD CONSTRAINT `penjualans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `produks`
--
ALTER TABLE `produks`
  ADD CONSTRAINT `produks_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stoks`
--
ALTER TABLE `stoks`
  ADD CONSTRAINT `stoks_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
