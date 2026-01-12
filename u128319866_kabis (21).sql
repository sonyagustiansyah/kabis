-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 12, 2026 at 07:18 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u128319866_kabis`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `meta_title` varchar(255) NOT NULL,
  `meta_description` text NOT NULL,
  `keywords` varchar(255) NOT NULL,
  `konten` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `alt_text` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `meta_title`, `meta_description`, `keywords`, `konten`, `gambar`, `alt_text`, `created_at`) VALUES
(1, 'KABIS with Automechanika Shanghai 2024', '', '', '', 'Recently, the globally anticipated Automechanika Shanghai 2024 kicked off on December 2, 2024 at Shanghai National Convention and Exhibition Center. As a leading independent aftermarket brand, KABIS took part in the exhibition with its latest products and techniques.\r\n\r\nDuring the exhibition, there are lots of exhibitors and related technical personnel visiting and consulting at the booth. Also, we had in-depth discussions with many industry partners which yielded fruitful results.\r\n\r\nIn the future, we will continue to uphold the concept of \"Cooperation & Co-creation\", continuously develop new products and technologies, and provide customers with higher quality products and services.\r\n\r\nLets look forward to meeting you again next year!', '1759202663_artikel1.webp', '', '2025-09-30 03:24:23'),
(2, 'KABIS with Automechanika Shanghai 2023', '', '', '', 'As an independent aftermarket brand, KABIS had participated in the 18th edition of Automechanika Shanghai, which took place from 29th November to 2nd December 2023.', '1759202888_artikel2.webp', '', '2025-09-30 03:28:08'),
(3, '2023 Aftermarket automotive parts Asia Pacific Workshop in Thailand', '', '', '', 'KABIS had participated in TecAlliance Aftermarket automotive parts Asia Pacific Customer Day in Pattaya, Thailand.', '1759202963_artikel3.webp', '', '2025-09-30 03:29:23'),
(4, '2023 Aftermarket automotive parts Asia Pacific Workshop in Malaysia', '', '', '', 'In August 2023, KABIS, as an independent brand of DJP, participated in TecAlliance Aftermarket automotive parts Asia Pacific Customer Day in Kuala Lumpur, Malaysia.', '1759203109_artikel4.webp', '', '2025-09-30 03:31:49');

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `total_tagihan` decimal(15,2) NOT NULL,
  `tanggal_tagihan` date NOT NULL,
  `due_date` date NOT NULL,
  `total_dibayar` decimal(15,2) NOT NULL,
  `status` enum('Belum Dibayar','Sebagian','Lunas') DEFAULT 'Belum Dibayar',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dealers`
--

CREATE TABLE `dealers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_telp` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dealers`
--

INSERT INTO `dealers` (`id`, `name`, `alamat`, `no_telp`, `username`, `email`, `password`, `reset_token`, `reset_expiry`, `created_at`) VALUES
(1, 'admin', 'Kw. Industri Pulogadung, Jl. Pulo Kambing II, RT.12/RW.4, Jatinegara, Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13920', '(021) 4613888', 'admin', 'admin@gmail.com', '$2y$10$POxe0oIsh5oiB83uVCweu.7U5VSncM5notqFMZEQIsIzZfiQ/HBFa', NULL, NULL, '2025-10-16 04:27:28');

-- --------------------------------------------------------

--
-- Table structure for table `dealer_prices`
--

CREATE TABLE `dealer_prices` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `harga_dealer` decimal(15,2) NOT NULL,
  `harga_publik` decimal(15,2) NOT NULL,
  `berlaku_mulai` date DEFAULT curdate(),
  `berlaku_sampai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_produk`
--

CREATE TABLE `detail_produk` (
  `id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `no_kabis` varchar(100) NOT NULL,
  `no_oem` varchar(100) NOT NULL,
  `brand_mobil` varchar(255) NOT NULL,
  `nama_mobil` varchar(100) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_produk`
--

INSERT INTO `detail_produk` (`id`, `produk_id`, `no_kabis`, `no_oem`, `brand_mobil`, `nama_mobil`, `deskripsi`, `harga`, `stok`, `gambar`, `created_at`) VALUES
(1, 6, 'MCK31691', '47201-BZ270', 'Daihatsu', 'Daihatsu GrandMax 07 - ON / Luxio 09-ON (7/8)', 'Daihatsu GrandMax 07 - ON / Luxio 09-ON (7/8)', 0.00, 0, '1760430894_1.jpg', '2025-10-14 08:34:54'),
(2, 6, 'MCK20617', '46100-TFO-003', 'Honda', 'Honda City / Jazz RS GEB 08-14', 'Honda City / Jazz RS GEB 08-14', 0.00, 0, '1760430987_2.jpg', '2025-10-14 08:36:27'),
(3, 6, 'MCK21768', '46100-SYY-003', 'Honda', 'Honda Freed 08-15', 'Honda Freed 08-15', 0.00, 0, '1760431058_3.jpg', '2025-10-14 08:37:38'),
(4, 6, 'MCK10289', '8-94313-438-2', 'Isuzu', 'Isuzu Panther 2.3&2.5 (TBR 52/54) \'91-04 (15/16)', 'Isuzu Panther 2.3&2.5 (TBR 52/54) \'91-04 (15/16)', 0.00, 0, '1760431165_4.jpg', '2025-10-14 08:39:25'),
(5, 6, 'MCK61102', 'MB-277424', 'Mitsubishi', 'Mitsubishi Delica (L-300D) 81-ON (L039)', 'Mitsubishi Delica (L-300D) 81-ON (L039)', 0.00, 0, '1760431260_5.jpg', '2025-10-14 08:41:00'),
(6, 6, 'MCK10305', 'MK 321002', 'Mitsubishi', 'Mitsubishi PS 135 Jungkit Ragasa (1 3/6)', 'Mitsubishi PS 135 Jungkit Ragasa (1 3/6)', 0.00, 0, '1760431381_6.jpg', '2025-10-14 08:43:01'),
(7, 6, 'MCK30888', '4625A417', 'Mitsubishi', 'Mitsubishi Triton HDX 2.5 15-ON/Pajero Sport 15-ON Exceed (KL3T)', 'Mitsubishi Triton HDX 2.5 15-ON/Pajero Sport 15-ON Exceed (KL3T)', 0.00, 0, '1760431496_7.jpg', '2025-10-14 08:44:56'),
(8, 6, 'MCK20743', '51100-81220', 'Suzuki', 'Suzuki Carry (ST-100) (13/16\")', 'Suzuki Carry (ST-100) (13/16\")', 0.00, 0, '1760431576_8.jpg', '2025-10-14 08:46:16'),
(9, 6, 'MCK20742', '51100-77500', 'Suzuki', 'Suzuki Futura (SL-413) \'91-18/ T120SS (13/16)', 'Suzuki Futura (SL-413) \'91-18/ T120SS (13/16)', 0.00, 0, '1760431654_9.jpg', '2025-10-14 08:47:34'),
(10, 6, 'MCK31742', '51100-52S00', 'Suzuki', 'Suzuki New Carry 19-ON', 'Suzuki New Carry 19-ON', 0.00, 0, '1760435975_10.jpg', '2025-10-14 09:59:35'),
(11, 6, 'MCK20750', '51100-61J00', 'Suzuki', 'Suzuki APV/ Mega Carry 11-18 (7/8)', 'Suzuki APV/ Mega Carry 11-18 (7/8)', 0.00, 0, '1760436046_11.jpg', '2025-10-14 10:00:46'),
(12, 6, 'MCK31741', '47201-BZA20', 'Toyota', 'Toyota Agya/Ayla AT/MT 16-ON / 13-ON', 'Toyota Agya/Ayla AT/MT 16-ON / 13-ON', 0.00, 0, '1760436128_12.jpg', '2025-10-14 10:02:08'),
(13, 6, 'MCK20778', '47201-BZ130', 'Toyota', 'Toyota Avanza 1.3/1.5 04-14/ Xenia 1.0/1.3 03 14/ Rush 07-ON/ Terios 07-ON AT/MT', 'Toyota Avanza 1.3/1.5 04-14/ Xenia 1.0/1.3 03 14/ Rush 07-ON/ Terios 07-ON AT/MT', 0.00, 0, '1760436236_13.jpg', '2025-10-14 10:03:56'),
(14, 6, 'MCK20773', '47201-BZ100', 'Toyota', 'Toyota Avanza 1.5 Tipe S/Rush/ Terios ABS AT/MT', 'Toyota Avanza 1.5 Tipe S/Rush/ Terios ABS AT/MT', 0.00, 0, '1760436317_14.jpg', '2025-10-14 10:05:17'),
(15, 6, 'MCK31692', '47201-BZ530', 'Toyota', 'Toyota Grand New Avanza / Xenia AT/MT  15-21/ Rush/ Terios 17-ON MT', 'Toyota Grand New Avanza / Xenia AT/MT  15-21/ Rush/ Terios 17-ON MT', 0.00, 0, '1760436478_15.jpg', '2025-10-14 10:07:58'),
(16, 6, 'MCK31737', '47201-0K240', 'Toyota', 'Toyota Innova Reborn 16-ON/Fortuner VRZ 16-ON/Hilux Revo 15-ON', 'Toyota Innova Reborn 16-ON/Fortuner VRZ 16-ON/Hilux Revo 15-ON', 0.00, 0, '1760436641_16.jpg', '2025-10-14 10:10:41'),
(17, 6, 'MCK11717', '47201-38040', 'Toyota', 'Toyota Kijang New Caps KF70 (7K) \'97-04', 'Toyota Kijang New Caps KF70 (7K) \'97-04', 0.00, 0, '1760436823_17.jpg', '2025-10-14 10:13:43'),
(18, 6, 'MCK31739', '47201-BZ760', 'Toyota', 'Toyota Veloz 22-ON', 'Toyota Veloz 22-ON', 0.00, 0, '1760436869_18.jpg', '2025-10-14 10:14:29'),
(19, 6, 'MCK20760', '47201-0K020', 'Toyota', 'Toyota Innova 04-15 / Hilux 04-15 / Fortuner 05-15 (13/16)', 'Toyota Innova 04-15 / Hilux 04-15 / Fortuner 05-15 (13/16)', 0.00, 0, '1760494488_19.jpg', '2025-10-15 02:14:48'),
(20, 7, 'WCK20991', '47550-BZ030', 'Daihatsu', 'Daihatsu Grand Max', 'Daihatsu Grand Max', 0.00, 0, '1760495848_20.jpg', '2025-10-15 02:37:28'),
(21, 7, 'WCK70983', '47560-BZ030', 'Daihatsu', 'Daihatsu Grand Max', 'Daihatsu Grand Max', 0.00, 0, '1760495958_21.jpg', '2025-10-15 02:39:18'),
(22, 7, 'WCK20048', '43300-T4G-003', 'Honda', 'Honda City / Jazz RS GEB 08-14', 'Honda City / Jazz RS GEB 08-14', 0.00, 0, '1760496029_22.jpg', '2025-10-15 02:40:29'),
(23, 7, 'WCK70938', '43300-SAA-004', 'Honda', 'Honda Mobilio 14-ON / Brio 13-17', 'Honda Mobilio 14-ON / Brio 13-17', 0.00, 0, '1760496124_23.jpg', '2025-10-15 02:42:04'),
(24, 7, 'WCK70456', '8-94233-500-4', 'Isuzu', 'Isuzu Panther 2.3 & 2.5', 'Isuzu Panther 2.3 & 2.5', 0.00, 0, '1760496205_24.jpg', '2025-10-15 02:43:25'),
(25, 7, 'WCK70489', 'MB-238511', 'Mitsubishi', 'Mitsubishi Delica (L-300D)', 'Mitsubishi Delica (L-300D)', 0.00, 0, '1760496284_25.jpg', '2025-10-15 02:44:44'),
(26, 7, 'WCK70490', 'MB-238510', 'Mitsubishi', 'Mitsubishi Delica (L-300D)', 'Mitsubishi Delica (L-300D)', 0.00, 0, '1760496397_26.jpg', '2025-10-15 02:46:37'),
(27, 7, 'WCK70548', '44100-ET000', 'Nissan', 'Nissan Grand Livina \'07-19 / Latio \'04-09', 'Nissan Grand Livina \'07-19 / Latio \'04-09', 0.00, 0, '1760496520_27.jpg', '2025-10-15 02:48:40'),
(28, 7, 'WCK70962', '53402-65D00', 'Suzuki', 'Suzuki APV, Escudo 2.0', 'Suzuki APV, Escudo 2.0', 0.00, 0, '1760496576_28.jpg', '2025-10-15 02:49:36'),
(29, 7, 'WCK70963', '53401-65D00', 'Suzuki', 'Suzuki APV, Escudo 2.0', 'Suzuki APV, Escudo 2.0', 0.00, 0, '1760497615_29.jpg', '2025-10-15 03:06:55'),
(30, 7, 'WCK20978', '53402-67010', 'Suzuki', 'Suzuki Carry (ST-100)', 'Suzuki Carry (ST-100)', 0.00, 0, '1760497718_30.jpg', '2025-10-15 03:08:38'),
(31, 7, 'WCK70628', '47550-BZ010', 'Toyota', 'Toyota Avanza/Daihatsu Xenia 1.3/1.5', 'Toyota Avanza/Daihatsu Xenia 1.3/1.5', 0.00, 0, '1760497824_31.jpg', '2025-10-15 03:10:24'),
(32, 7, 'WCK70992', '47550-BZ010', 'Toyota', 'Toyota Avanza/Daihatsu Xenia 1.3/1.5', 'Toyota Avanza/Daihatsu Xenia 1.3/1.5', 0.00, 0, '1760497896_32.jpg', '2025-10-15 03:11:36'),
(33, 7, 'WCK20137', '47550-09070', 'Toyota', 'Toyota Fortuner, Hilux DSL', 'Toyota Fortuner, Hilux DSL', 0.00, 0, '1760497956_33.jpg', '2025-10-15 03:12:36'),
(34, 7, 'WCK70627', '47550-OK030', 'Toyota', 'Toyota Kijang Innova', 'Toyota Kijang Innova', 0.00, 0, '1760498011_34.jpg', '2025-10-15 03:13:31'),
(35, 1, 'CMK20224', 'MC 113030', 'Mitsubishi', 'Mitsubishi Canter PS 100 NEW / PS 135 / PS 120', 'Mitsubishi Canter PS 100 NEW / PS 135 / PS 120', 0.00, 0, '1760499923_35.jpg', '2025-10-15 03:45:23'),
(36, 1, 'CMK20176', 'MB 165130', 'Mitsubishi', 'Mitsubishi L300 / PS 100 (5/8)', 'Mitsubishi L300 / PS 100 (5/8)', 0.00, 0, '1760500026_36.jpg', '2025-10-15 03:47:06'),
(37, 1, 'CMK10018', '31420-87402', 'Toyota', 'Toyota Avanza 04-ON/ Xenia 03-ON/ Rush 07-ON/ Terios 07-ON/ Taruna 99-06', 'Toyota Avanza 04-ON/ Xenia 03-ON/ Rush 07-ON/ Terios 07-ON/ Taruna 99-06', 0.00, 0, '1760500147_37.jpg', '2025-10-15 03:49:07'),
(38, 1, 'CMK20279', '31420-25040', 'Toyota', 'Toyota Dyna Saurus 125/130 HT/ Hino Dutro (5/8)', 'Toyota Dyna Saurus 125/130 HT/ Hino Dutro (5/8)', 0.00, 0, '1760500242_38.jpg', '2025-10-15 03:50:42'),
(39, 1, 'CMK10127', '31420-OK013', 'Toyota', 'Toyota Fortuner 05-15/ Innova 04-ON/ Hilux SC 04-On Bensin/ Diesel', 'Toyota Fortuner 05-15/ Innova 04-ON/ Hilux SC 04-On Bensin/ Diesel', 0.00, 0, '1760500357_39.jpg', '2025-10-15 03:52:37'),
(40, 1, 'CMK10125', '31410-38050', 'Toyota', 'Toyota Kijang (KF 70) Diesel \'97-04', 'Toyota Kijang (KF 70) Diesel \'97-04', 0.00, 0, '1760500450_40.jpg', '2025-10-15 03:54:10'),
(41, 1, 'CMK20215', '31410-38040', 'Toyota', 'Toyota Kijang (KF 70) New Caps \'97-04 (5/8)', 'Toyota Kijang (KF 70) New Caps \'97-04 (5/8)', 0.00, 0, '1760500524_41.jpg', '2025-10-15 03:55:24'),
(42, 2, 'CSK20251', '31470-BZ020', 'Daihatsu', 'Daihatsu Grandmax 07-ON/ Luxio 09-ON', 'Daihatsu Grandmax 07-ON/ Luxio 09-ON', 0.00, 0, '1760501799_42.jpg', '2025-10-15 04:16:39'),
(43, 2, 'CSK20059', '8-97039-704-0', 'Isuzu', 'Isuzu Panther New 2.5 \'91-04', 'Isuzu Panther New 2.5 \'91-04', 0.00, 0, '1760501877_43.jpg', '2025-10-15 04:17:57'),
(44, 2, 'CSK20096', 'ME-607351', 'Mitsubishi', 'Mitsubishi Canter (PS-120/135)', 'Mitsubishi Canter (PS-120/135)', 0.00, 0, '1760501960_44.jpg', '2025-10-15 04:19:20'),
(45, 2, 'CSK20086', 'MD 710400 MD-712383', 'Mitsubishi', 'Mitsubishi L300 Diesel 81-ON', 'Mitsubishi L300 Diesel 81-ON', 0.00, 0, '1760502061_45.jpg', '2025-10-15 04:21:01'),
(46, 2, 'CSK20089', 'ME 601290', 'Mitsubishi', 'Mitsubishi PS 100/ PS 120 (5/8)', 'Mitsubishi PS 100/ PS 120 (5/8)', 0.00, 0, '1760502126_46.jpg', '2025-10-15 04:22:06'),
(47, 2, 'CSK20099', 'MR 980832', 'Mitsubishi', 'Mitsubishi Triton 2.5 KB4T 06-15/ Pajero Sport 08-15/ Pajero Sport 15-ON /GLX', 'Mitsubishi Triton 2.5 KB4T 06-15/ Pajero Sport 08-15/ Pajero Sport 15-ON /GLX', 0.00, 0, '1760502207_47.jpg', '2025-10-15 04:23:27'),
(48, 2, 'CSK20157', '31470-37080 31470-ED042', 'Toyota', 'Toyota Dynasaurus 125/130 HT/Hino Dutro (3/4)', 'Toyota Dynasaurus 125/130 HT/Hino Dutro (3/4)', 0.00, 0, '1760502322_48.jpg', '2025-10-15 04:25:22'),
(49, 2, 'CSK20334', '31470-OK080', 'Toyota', 'Toyota Hilux Revo 15-ON/ Innova Reborn Diesel 16-ON', 'Toyota Hilux Revo 15-ON/ Innova Reborn Diesel 16-ON', 0.00, 0, '1760502409_49.jpg', '2025-10-15 04:26:49'),
(50, 2, 'CSK20159', '31470-0K020', 'Toyota', 'Toyota Innova / Fortuner Diesel (13/16) 04-15', 'Toyota Innova / Fortuner Diesel (13/16) 04-15', 0.00, 0, '1760502471_50.jpg', '2025-10-15 04:27:51'),
(51, 2, 'CSK20221', '31470-0K040', 'Toyota', 'Toyota Innova Bensin/EFI 2.0 04-15/ Hilux SC Bensin 04-12', 'Toyota Innova Bensin/EFI 2.0 04-15/ Hilux SC Bensin 04-12', 0.00, 0, '1760502768_51.jpg', '2025-10-15 04:32:48');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `telepon`, `email`, `pesan`, `created_at`) VALUES
(1, 'Margaret Julia', '698536499', 'yiyayova@gmail.com', 'Hello,\r\n\r\nWe have a promotional offer for your website kabisofficial.com.\r\n\r\nWhat if you could use the best AI models in the world without limits or extra costs? Now you can. With our brand-new AI-powered app, you\'ll have ChatGPT, Gemini Pro, Stable Diffusion, Cohere AI, Leonardo AI Pro, and more — all under one roof. No monthly subscriptions, no API key expenses, no experience required, just one dashboard, one payment, and endless possibilities.\r\n\r\nSee it in action: https://aistore.vinhgrowth.com\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE: https://vinhgrowth.com/unsubscribe?domain=kabisofficial.com\r\nAddress: 60 Crown Street, London\r\nLooking out for you, Margaret Julia', '2026-01-07 10:17:23');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` enum('Proses','Dikirim','Selesai') DEFAULT 'Proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `billing_id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `metode_pembayaran` enum('Transfer Bank','Kartu Kredit','E-Wallet','Tunai') NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu Konfirmasi','Diterima','Ditolak') DEFAULT 'Menunggu Konfirmasi',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `restock_date` date DEFAULT NULL,
  `substitusi_id` int(11) DEFAULT NULL,
  `brand_mobil` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `no_kabis` varchar(100) NOT NULL,
  `no_oem` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `deskripsi`, `gambar`, `created_at`) VALUES
(1, 'Clutch Master Cylinder', 'Clutch System', '', 'Master Cylinder, clutch.jpg', '2025-09-27 14:15:16'),
(2, 'Clutch Slave Cylinder', 'Clutch System', '', 'Slave Cylinder, clutch.jpg', '2025-09-27 14:19:41'),
(3, 'Brake Booster', 'Braking System', '', 'Brake Booster.jpg', '2025-09-27 14:20:08'),
(4, 'Brake Caliper', 'Braking System', '', 'Brake Caliper.jpg', '2025-09-27 14:20:55'),
(5, 'Brake Force Regulator', 'Braking System', '', 'Brake Force Regulator.jpg', '2025-09-27 14:21:21'),
(6, 'Brake Master Cylinder', 'Braking System', '', 'Brake Master Cylinder.jpg', '2025-09-27 14:21:41'),
(7, 'Wheel Brake Cylinder', 'Braking System', '', 'Wheel Brake Cylinder.jpg', '2025-09-27 14:22:04');

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technical_support`
--

CREATE TABLE `technical_support` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `no_oem` varchar(100) NOT NULL,
  `subjek` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto_lampiran` varchar(255) DEFAULT NULL,
  `status` enum('Terbuka','Ditanggapi','Selesai') DEFAULT 'Terbuka',
  `tanggal_buat` datetime DEFAULT current_timestamp(),
  `tanggal_update` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_history`
--

CREATE TABLE `transaction_history` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `jenis_transaksi` enum('Pembelian','Pembayaran') NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warranty_claims`
--

CREATE TABLE `warranty_claims` (
  `id` int(11) NOT NULL,
  `dealer_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `nomor_oem` varchar(100) DEFAULT NULL,
  `tanggal_klaim` datetime DEFAULT current_timestamp(),
  `deskripsi_kerusakan` text DEFAULT NULL,
  `bukti_kerusakan` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Disetujui','Ditolak','Selesai') DEFAULT 'Menunggu',
  `catatan_admin` text DEFAULT NULL,
  `tanggal_update` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`);

--
-- Indexes for table `dealers`
--
ALTER TABLE `dealers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `dealer_prices`
--
ALTER TABLE `dealer_prices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `detail_produk`
--
ALTER TABLE `detail_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `billing_id` (`billing_id`),
  ADD KEY `dealer_id` (`dealer_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_substitusi` (`substitusi_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technical_support`
--
ALTER TABLE `technical_support`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dealers`
--
ALTER TABLE `dealers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dealer_prices`
--
ALTER TABLE `dealer_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_produk`
--
ALTER TABLE `detail_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `technical_support`
--
ALTER TABLE `technical_support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_history`
--
ALTER TABLE `transaction_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `billing`
--
ALTER TABLE `billing`
  ADD CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dealer_prices`
--
ALTER TABLE `dealer_prices`
  ADD CONSTRAINT `dealer_prices_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dealer_prices_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_produk`
--
ALTER TABLE `detail_produk`
  ADD CONSTRAINT `detail_produk_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`billing_id`) REFERENCES `billing` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_substitusi` FOREIGN KEY (`substitusi_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `technical_support`
--
ALTER TABLE `technical_support`
  ADD CONSTRAINT `technical_support_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`),
  ADD CONSTRAINT `technical_support_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD CONSTRAINT `transaction_history_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_history_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_history_ibfk_3` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD CONSTRAINT `warranty_claims_ibfk_1` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`),
  ADD CONSTRAINT `warranty_claims_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
