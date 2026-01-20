-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 06:53 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gosummit`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggotas`
--

CREATE TABLE `anggotas` (
  `id_anggota` bigint UNSIGNED NOT NULL,
  `pemesanan_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_paspor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `kontak_darurat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggotas`
--

INSERT INTO `anggotas` (`id_anggota`, `pemesanan_id`, `nama`, `nik_paspor`, `tgl_lahir`, `kontak_darurat`, `created_at`, `updated_at`) VALUES
(1, 1, 'barraq', '08623462732', '1990-12-08', NULL, '2026-01-18 08:53:10', '2026-01-18 08:53:10'),
(2, 2, 'barraq', '767866', '2007-07-07', NULL, '2026-01-18 09:25:37', '2026-01-18 09:25:37'),
(3, 3, 'barraq', '767866', '2007-07-07', NULL, '2026-01-18 09:47:37', '2026-01-18 09:47:37'),
(4, 3, 'joko', '4534535', '2015-06-18', NULL, '2026-01-18 09:47:37', '2026-01-18 09:47:37'),
(5, 4, 'barraq', '767866', '2007-07-07', NULL, '2026-01-18 09:56:14', '2026-01-18 09:56:14'),
(6, 4, 'joko', '08623462732', '2026-01-18', NULL, '2026-01-18 09:56:14', '2026-01-18 09:56:14'),
(7, 5, 'barok', '767866', '2017-06-19', NULL, '2026-01-18 21:00:35', '2026-01-18 21:00:35'),
(8, 6, 'barok', '767866', '2017-06-19', NULL, '2026-01-18 21:06:46', '2026-01-18 21:06:46'),
(9, 7, 'barraq', '767866', '2017-06-19', NULL, '2026-01-18 21:20:43', '2026-01-18 21:20:43'),
(10, 7, 'joko', '08623462732', '2026-01-18', NULL, '2026-01-18 21:20:43', '2026-01-18 21:20:43'),
(11, 8, 'barraq', '767866', '2017-06-19', NULL, '2026-01-18 21:22:49', '2026-01-18 21:22:49'),
(12, 9, 'barok', '08623462732', '1999-06-26', NULL, '2026-01-18 23:18:13', '2026-01-18 23:18:13'),
(13, 9, 'seftian', '08623462732', '2004-01-21', NULL, '2026-01-18 23:18:13', '2026-01-18 23:18:13'),
(14, 10, 'barok', '08623462732', '1999-06-26', NULL, '2026-01-19 20:11:42', '2026-01-19 20:11:42'),
(15, 10, 'seftian', '08623462732', '2004-01-21', NULL, '2026-01-19 20:11:42', '2026-01-19 20:11:42'),
(16, 10, 'jon', '2347274234', '2003-03-20', NULL, '2026-01-19 20:11:42', '2026-01-19 20:11:42'),
(17, 11, 'barok', '767866', '2017-06-19', NULL, '2026-01-19 20:19:45', '2026-01-19 20:19:45'),
(18, 12, 'barok', '767866', '2017-06-19', NULL, '2026-01-19 20:32:31', '2026-01-19 20:32:31'),
(19, 13, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 20:37:50', '2026-01-19 20:37:50'),
(20, 14, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 21:09:53', '2026-01-19 21:09:53'),
(21, 14, 'joko', '08623462732', '2026-01-18', NULL, '2026-01-19 21:09:53', '2026-01-19 21:09:53'),
(22, 14, 'jon', '535353', '2026-01-20', NULL, '2026-01-19 21:09:53', '2026-01-19 21:09:53'),
(23, 15, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 21:41:06', '2026-01-19 21:41:06'),
(24, 16, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 21:41:55', '2026-01-19 21:41:55'),
(25, 17, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 21:43:00', '2026-01-19 21:43:00'),
(26, 18, 'barraq', '767866', '2017-06-19', NULL, '2026-01-19 22:33:13', '2026-01-19 22:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `gunungs`
--

CREATE TABLE `gunungs` (
  `id_gunungs` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gunungs`
--

INSERT INTO `gunungs` (`id_gunungs`, `nama`, `lokasi`, `gambar`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Gunung Bromo', 'Probolinggo, Pasuruan, Lumajang, dan Malang, Jawa Timur.', 'gunung-images/9Dc78DxpO9knjtWfM2yRaX5KxLV4es2BZyUfQTeU.jpg', 'Ketinggian: 2.329 mdpl.\r\n\r\nTerkenal dengan pemandangan matahari terbit (sunrise) yang memukau dan hamparan \"Lautan Pasir\" yang luas. Bromo adalah salah satu gunung wisata paling populer karena akses menuju kawahnya relatif mudah (sudah tersedia tangga beton).\r\n\r\nDaya Tarik: Kawah aktif yang mengeluarkan asap belerang dan pemandangan kontras dengan Gunung Batok di sebelahnya.', '2026-01-18 07:52:47', '2026-01-19 22:18:07'),
(2, 'Gunung Rinjani', 'Pulau Lombok, Nusa Tenggara Barat.', 'gunung-images/aBtxu3gy1v0orKQA8FTGpn0Yqn7Suw1zY3Y7qmGN.jpg', 'Ketinggian: 3.726 mdpl (Gunung berapi tertinggi kedua di Indonesia).\r\n\r\nDianggap sebagai salah satu gunung dengan pemandangan terindah di Asia Tenggara. Di kalderanya terdapat Danau Segara Anak yang luas dan berwarna biru, serta anak gunung baru yang aktif bernama Gunung Barujari.\r\n\r\nTingkat Kesulitan: Memiliki jalur pendakian yang panjang dan menantang, biasanya membutuhkan waktu 3-4 hari untuk ekspedisi lengkap.', '2026-01-18 23:08:30', '2026-01-19 22:17:11'),
(3, 'Gunung Semeru', 'Lumajang dan Malang, Jawa Timur (Taman Nasional Bromo Tengger Semeru).', 'gunung-images/62VKRL4A6hRB92jWjjpSGHYVInY2gpnvlmMby5A4.jpg', 'Ketinggian: 3.676 mdpl (Gunung tertinggi di Pulau Jawa).\r\n\r\nPuncaknya dikenal dengan nama Mahameru. Gunung ini memiliki danau ikonik bernama Ranu Kumbolo yang menjadi tempat favorit pendaki untuk berkemah. Kawahnya, Jonggring Saloko, rutin menyemburkan asap dan abu vulkanik setiap beberapa menit.\r\n\r\nStatus: Gunung api aktif level tinggi, pendakian sering dibatasi sampai batas tertentu demi keamanan.', '2026-01-19 21:14:45', '2026-01-19 22:16:28'),
(4, 'Gunung Penanggungan', 'Mojokerto dan Pasuruan, Jawa Timur.', 'gunung-images/d2C6QT6Fp9bzuuHsFJzPG2mIBV4UMrq6HQEfRnZM.jpg', 'Ketinggian: 1.653 mdpl.\r\n\r\nSering disebut sebagai \"Miniatur Semeru\" karena bentuk puncaknya yang mirip Gunung Semeru namun lebih rendah. Gunung ini unik karena memiliki nilai sejarah yang tinggi; terdapat ratusan situs candi Hindu-Buddha yang tersebar di sepanjang jalur pendakiannya.\r\n\r\nTingkat Kesulitan: Cocok untuk pendaki pemula (bisa tektok atau naik-turun dalam sehari).', '2026-01-19 21:15:57', '2026-01-19 22:16:37'),
(5, 'Gunung Merapi', 'Perbatasan Jawa Tengah (Magelang, Boyolali, Klaten) dan DI Yogyakarta (Sleman).', 'gunung-images/xCiHsVsepdSGdVlH7Jn0kk8uPzyLWEaDswtyylKj.jpg', 'etinggian: ~2.910 mdpl (berubah-ubah karena aktivitas vulkanik).\r\n\r\nSalah satu gunung berapi paling aktif di Indonesia. Merapi memiliki siklus erupsi yang pendek (2-5 tahun sekali). Jalur pendakiannya cukup terjal dan berpasir/berbatu.\r\n\r\nPeringatan: Karena aktivitasnya yang fluktuatif, pendakian sering kali hanya diizinkan sampai Pos Pasar Bubrah dan dilarang keras mendekati puncak kawah demi keselamatan.', '2026-01-19 22:19:18', '2026-01-19 22:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `hargas`
--

CREATE TABLE `hargas` (
  `id_harga` bigint UNSIGNED NOT NULL,
  `jalur_id` bigint UNSIGNED NOT NULL,
  `jenis_hari` enum('weekday','weekend') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hargas`
--

INSERT INTO `hargas` (`id_harga`, `jalur_id`, `jenis_hari`, `harga`, `created_at`, `updated_at`) VALUES
(4, 3, 'weekday', 30000.00, '2026-01-19 22:34:10', '2026-01-19 22:34:10'),
(5, 3, 'weekend', 35000.00, '2026-01-19 22:34:24', '2026-01-19 22:34:24'),
(7, 7, 'weekday', 10000.00, '2026-01-19 22:35:18', '2026-01-19 22:35:18'),
(8, 7, 'weekend', 15000.00, '2026-01-19 22:35:32', '2026-01-19 22:35:32'),
(9, 8, 'weekday', 10000.00, '2026-01-19 22:35:53', '2026-01-19 22:35:53'),
(10, 8, 'weekend', 15000.00, '2026-01-19 22:36:05', '2026-01-19 22:36:05'),
(11, 9, 'weekday', 10000.00, '2026-01-19 22:36:21', '2026-01-19 22:36:21'),
(12, 11, 'weekday', 80000.00, '2026-01-19 22:36:37', '2026-01-19 22:36:37'),
(13, 12, 'weekday', 60000.00, '2026-01-19 22:37:13', '2026-01-19 22:37:13'),
(14, 13, 'weekday', 65000.00, '2026-01-19 22:37:26', '2026-01-19 22:37:26'),
(15, 14, 'weekday', 50000.00, '2026-01-19 22:37:37', '2026-01-19 22:37:37'),
(16, 16, 'weekday', 95000.00, '2026-01-19 22:38:06', '2026-01-19 22:38:06'),
(17, 15, 'weekday', 80000.00, '2026-01-19 22:38:18', '2026-01-19 22:38:18'),
(18, 17, 'weekday', 60000.00, '2026-01-19 22:38:39', '2026-01-19 22:38:39'),
(19, 18, 'weekday', 75000.00, '2026-01-19 22:38:51', '2026-01-19 22:38:51'),
(20, 19, 'weekday', 85000.00, '2026-01-19 22:39:02', '2026-01-19 22:39:02'),
(21, 20, 'weekday', 85000.00, '2026-01-19 22:39:14', '2026-01-19 22:39:14'),
(22, 21, 'weekday', 95000.00, '2026-01-19 22:39:30', '2026-01-19 22:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `jalurs`
--

CREATE TABLE `jalurs` (
  `id_jalur` bigint UNSIGNED NOT NULL,
  `gunung_id` bigint UNSIGNED NOT NULL,
  `nama_jalur` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas_harian` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jalurs`
--

INSERT INTO `jalurs` (`id_jalur`, `gunung_id`, `nama_jalur`, `kapasitas_harian`, `created_at`, `updated_at`) VALUES
(3, 1, 'Probolinggo', 100, '2026-01-18 08:20:48', '2026-01-19 21:40:04'),
(5, 2, 'Putri', 100, '2026-01-18 23:09:19', '2026-01-18 23:10:00'),
(7, 4, 'Tamiajeng', 50, '2026-01-19 22:26:03', '2026-01-19 22:26:03'),
(8, 4, 'Jolotundo', 50, '2026-01-19 22:26:20', '2026-01-19 22:26:20'),
(9, 4, 'Kedung Udi', 50, '2026-01-19 22:26:35', '2026-01-19 22:26:35'),
(11, 3, 'RanuPani', 20, '2026-01-19 22:28:49', '2026-01-19 22:28:49'),
(12, 1, 'Cemoro Lawang', 100, '2026-01-19 22:29:15', '2026-01-19 22:29:15'),
(13, 1, 'Wonokitri', 100, '2026-01-19 22:29:46', '2026-01-19 22:29:46'),
(14, 1, 'Tumplang', 100, '2026-01-19 22:30:03', '2026-01-19 22:30:03'),
(15, 1, 'Senduro', 100, '2026-01-19 22:30:24', '2026-01-19 22:30:24'),
(16, 5, 'Selo', 10, '2026-01-19 22:30:42', '2026-01-19 22:30:42'),
(17, 5, 'Sapuangin', 5, '2026-01-19 22:31:11', '2026-01-19 22:31:11'),
(18, 5, 'Kaliurang', 10, '2026-01-19 22:31:27', '2026-01-19 22:31:27'),
(19, 2, 'Sembalun', 70, '2026-01-19 22:31:47', '2026-01-19 22:31:47'),
(20, 2, 'Torean', 70, '2026-01-19 22:32:02', '2026-01-19 22:32:02'),
(21, 2, 'Senaru', 90, '2026-01-19 22:32:18', '2026-01-19 22:32:18');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_18_081854_create_gunungs_table', 1),
(5, '2026_01_18_081910_create_jalurs_table', 1),
(6, '2026_01_18_082203_create_hargas_table', 1),
(7, '2026_01_18_082210_create_pemesanans_table', 1),
(8, '2026_01_18_082326_create_anggotas_table', 1),
(9, '2026_01_18_144126_add_gambar_to_gunungs_table', 2),
(10, '2026_01_18_160730_add_payment_columns_to_pemesanans_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pemesanans`
--

CREATE TABLE `pemesanans` (
  `id_pemesanan` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `jalur_id` bigint UNSIGNED NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `lama_pendakian` int NOT NULL,
  `total_biaya` decimal(10,2) NOT NULL,
  `metode_pembayaran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'transfer',
  `kode_unik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('menunggu pembayaran','terbayar','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu pembayaran',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemesanans`
--

INSERT INTO `pemesanans` (`id_pemesanan`, `user_id`, `jalur_id`, `tanggal_mulai`, `lama_pendakian`, `total_biaya`, `metode_pembayaran`, `kode_unik`, `status`, `bukti_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 2, 3, '2026-01-19', 2, 160000.00, 'tunai', NULL, 'terbayar', NULL, '2026-01-18 08:53:10', '2026-01-18 09:42:16'),
(2, 2, 3, '2026-01-20', 2, 160000.00, 'tunai', 'GS-HXUIK', 'terbayar', NULL, '2026-01-18 09:25:37', '2026-01-18 09:28:29'),
(3, 2, 3, '2026-01-20', 2, 320000.00, 'transfer', 'GS-JCAWM', 'terbayar', 'pembayaran/45mwSvtrAKfCXJCC8SU2Tuqdqmb0iDCPj0zAaWOu.png', '2026-01-18 09:47:37', '2026-01-18 10:00:21'),
(4, 2, 3, '2026-01-20', 2, 320000.00, 'tunai', 'GS-FW8FD', 'terbayar', NULL, '2026-01-18 09:56:14', '2026-01-18 10:19:48'),
(5, 3, 3, '2026-01-20', 2, 160000.00, 'transfer', 'GS-3A1SE', 'terbayar', 'pembayaran/QbTYGzgg7LMKQfB6a1Rjcv0dsju6QD0mROygwYdQ.png', '2026-01-18 21:00:35', '2026-01-18 21:00:58'),
(6, 3, 3, '2026-01-20', 2, 160000.00, 'tunai', 'GS-9FFSD', 'terbayar', NULL, '2026-01-18 21:06:46', '2026-01-18 21:07:38'),
(7, 2, 3, '2026-01-20', 2, 320000.00, 'transfer', 'GS-CKGVE', 'terbayar', 'pembayaran/MGbOo2ihwlS8HHJWapyBfW9gAVe5yE16A3BnLAhV.png', '2026-01-18 21:20:43', '2026-01-18 21:20:58'),
(8, 2, 3, '2026-01-20', 2, 160000.00, 'transfer', 'GS-TNFTT', 'terbayar', 'pembayaran/kSLMSgzIIB3NuMPCH9NLf47Nw5Gau4OUtdgDlXW9.png', '2026-01-18 21:22:49', '2026-01-18 21:23:04'),
(9, 3, 5, '2026-01-20', 3, 210000.00, 'transfer', 'GS-AZPMJ', 'terbayar', 'pembayaran/dYjY3KIkiHSRPSiYMuQTCxNDQAgHIX2k8hdE8wVH.png', '2026-01-18 23:18:13', '2026-01-18 23:18:50'),
(10, 3, 3, '2026-01-21', 3, 720000.00, 'tunai', 'GS-FL9KT', 'menunggu pembayaran', NULL, '2026-01-19 20:11:42', '2026-01-19 20:11:42'),
(11, 3, 3, '2026-01-21', 2, 160000.00, 'tunai', 'GS-08VSH', 'menunggu pembayaran', NULL, '2026-01-19 20:19:45', '2026-01-19 20:19:45'),
(12, 3, 3, '2026-01-21', 2, 160000.00, 'transfer', 'GS-JOQTA', 'menunggu pembayaran', NULL, '2026-01-19 20:32:31', '2026-01-19 20:32:31'),
(13, 2, 3, '2026-01-25', 2, 160000.00, 'transfer', 'GS-SQ06M', 'terbayar', 'pembayaran/pHDW7lSTUzcyCGHBEFi04OrTO8xA80oljOzLG7au.png', '2026-01-19 20:37:50', '2026-01-19 20:38:45'),
(14, 2, 3, '2026-01-21', 2, 480000.00, 'transfer', 'GS-BLCUM', 'terbayar', 'pembayaran/eazjVJ8BYu2QZXcNsVPQxY63wOSiNFELU7AScAdS.png', '2026-01-19 21:09:53', '2026-01-19 21:10:30'),
(15, 2, 5, '2026-01-24', 2, 80000.00, 'tunai', 'GS-5XFU9', 'dibatalkan', NULL, '2026-01-19 21:41:06', '2026-01-19 22:07:02'),
(16, 2, 5, '2026-01-24', 2, 80000.00, 'tunai', 'GS-R1MLU', 'dibatalkan', NULL, '2026-01-19 21:41:55', '2026-01-19 21:52:09'),
(17, 2, 5, '2026-01-21', 2, 70000.00, 'transfer', 'GS-SIBPT', 'dibatalkan', NULL, '2026-01-19 21:43:00', '2026-01-19 22:39:48'),
(18, 2, 3, '2026-01-21', 2, 160000.00, 'transfer', 'GS-3XF6F', 'dibatalkan', NULL, '2026-01-19 22:33:13', '2026-01-19 22:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'barraq', 'barraq@gmail.com', '2026-01-18 12:54:33', '12345', 'admin', '12345', NULL, NULL),
(2, 'barraq', 'user@gmail.com', NULL, '$2y$12$KDS8CP64jpxbyOo4u6akxef8vrwfsaLyNxnLP/KGZnPnqg2suFuka', 'admin', NULL, '2026-01-18 06:43:18', '2026-01-18 06:43:18'),
(3, 'barok', 'barraq1@gmail.com', NULL, '$2y$12$PfGBX/PTpuoDt0HfejBt3.k8e/Tj/kx0UwZa7D29XMOVYfFPC8.c2', 'user', NULL, '2026-01-18 20:59:31', '2026-01-18 20:59:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD PRIMARY KEY (`id_anggota`),
  ADD KEY `anggotas_pemesanan_id_foreign` (`pemesanan_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gunungs`
--
ALTER TABLE `gunungs`
  ADD PRIMARY KEY (`id_gunungs`);

--
-- Indexes for table `hargas`
--
ALTER TABLE `hargas`
  ADD PRIMARY KEY (`id_harga`),
  ADD KEY `hargas_jalur_id_foreign` (`jalur_id`);

--
-- Indexes for table `jalurs`
--
ALTER TABLE `jalurs`
  ADD PRIMARY KEY (`id_jalur`),
  ADD KEY `jalurs_gunung_id_foreign` (`gunung_id`);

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
-- Indexes for table `pemesanans`
--
ALTER TABLE `pemesanans`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `pemesanans_user_id_foreign` (`user_id`),
  ADD KEY `pemesanans_jalur_id_foreign` (`jalur_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggotas`
--
ALTER TABLE `anggotas`
  MODIFY `id_anggota` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gunungs`
--
ALTER TABLE `gunungs`
  MODIFY `id_gunungs` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hargas`
--
ALTER TABLE `hargas`
  MODIFY `id_harga` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `jalurs`
--
ALTER TABLE `jalurs`
  MODIFY `id_jalur` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pemesanans`
--
ALTER TABLE `pemesanans`
  MODIFY `id_pemesanan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD CONSTRAINT `anggotas_pemesanan_id_foreign` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanans` (`id_pemesanan`) ON DELETE CASCADE;

--
-- Constraints for table `hargas`
--
ALTER TABLE `hargas`
  ADD CONSTRAINT `hargas_jalur_id_foreign` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id_jalur`) ON DELETE CASCADE;

--
-- Constraints for table `jalurs`
--
ALTER TABLE `jalurs`
  ADD CONSTRAINT `jalurs_gunung_id_foreign` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id_gunungs`) ON DELETE CASCADE;

--
-- Constraints for table `pemesanans`
--
ALTER TABLE `pemesanans`
  ADD CONSTRAINT `pemesanans_jalur_id_foreign` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id_jalur`),
  ADD CONSTRAINT `pemesanans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_users`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
