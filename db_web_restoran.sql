-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Sep 2025 pada 17.04
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_web_restoran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `category_id` varchar(255) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
('cat_0fecc8cf36a8cb8a', 'Aneka Makanan', 'Makanan Berat dan Ringan', '2025-06-16 14:21:29'),
('cat_b66eb37f3e6a709e', 'Aneka Minuman', 'Minuman Dingin dan Hangat', '2025-06-16 14:21:43'),
('cat_c3cce94cb548a845', 'Aneka Cemilan', 'Yaa pokonya cemilan dah yaa', '2025-06-17 06:53:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_items`
--

CREATE TABLE `menu_items` (
  `item_id` varchar(255) NOT NULL,
  `category_id` varchar(255) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu_items`
--

INSERT INTO `menu_items` (`item_id`, `category_id`, `item_name`, `description`, `price`, `image_url`, `is_available`, `created_at`, `updated_at`) VALUES
('item_023d8cc29c10de8a0559', 'cat_c3cce94cb548a845', 'Tahu Isi', 'Kadang pedes isinya', 15000.00, 'menu_68d6a087b340a1.45574582.jpg', 1, '2025-09-26 14:17:43', '2025-09-26 14:19:29'),
('item_143babecb5d1abdab5bd', 'cat_0fecc8cf36a8cb8a', 'Ketoprak', 'Pokonya Ketupat Toge Di Geprak', 18000.00, 'menu_68d6a32ba82e84.77959515.jpeg', 1, '2025-09-26 14:28:59', '2025-09-26 14:56:31'),
('item_1c6d4480ceaaf49bb7a8', 'cat_b66eb37f3e6a709e', 'Air Mineral', 'Airnya dari pegunungan himalaya', 3000.00, 'menu_6851ab569174f5.76087915.jpg', 1, '2025-06-17 17:52:22', '2025-06-19 04:51:26'),
('item_1ec7ab3680e4040aab7d', 'cat_c3cce94cb548a845', 'Sosis Solo', 'Risol isi ayam sebenernya yang bikin orang solo', 15000.00, 'menu_68d69f10cd5a22.52564097.jpg', 1, '2025-09-26 14:11:28', '2025-09-26 14:59:39'),
('item_34ac19d00936c9109449', 'cat_b66eb37f3e6a709e', 'Coklat', 'Susu yang diaduk dengan penuh cinta', 10000.00, 'menu_6851ab0766cd59.14990735.jpg', 1, '2025-06-17 17:51:03', '2025-09-26 14:58:50'),
('item_4ac69323f4acebc87d05', 'cat_b66eb37f3e6a709e', 'Lychee Tea', 'Pake buah leci', 8000.00, 'menu_6851aa79c9b858.73260493.jpg', 1, '2025-06-17 17:48:41', '2025-09-26 14:58:30'),
('item_5ebb8f397e86c48298c8', 'cat_0fecc8cf36a8cb8a', 'Ayam Goreng', 'Ayam ungkep yang di goreng', 20000.00, 'menu_6851a8dbc76603.27319218.jpg', 1, '2025-06-17 17:41:47', '2025-09-26 15:00:39'),
('item_5f0b6ae04702c8b5ab51', 'cat_0fecc8cf36a8cb8a', 'Soto Ayam', 'Soto yang di racik dengan ayam', 22000.00, 'menu_6851aae44ea7a6.99694609.jpg', 1, '2025-06-17 17:50:28', '2025-06-19 04:53:24'),
('item_7109b548181505954c59', 'cat_0fecc8cf36a8cb8a', 'Iga Bakar', 'Iganya dari sapi wagyu', 35000.00, 'menu_68d6a3b0782354.57756458.jpeg', 1, '2025-09-26 14:31:12', '2025-09-26 14:31:12'),
('item_73d2d0a979b7dba3690b', 'cat_b66eb37f3e6a709e', 'Jus Jeruk', 'Gak ada bedanya cuman di blender', 7000.00, 'menu_6851a91bf0c5d0.97222177.jpg', 1, '2025-06-17 17:42:51', '2025-06-19 04:55:59'),
('item_80a770fc1acdd628b2a6', 'cat_b66eb37f3e6a709e', 'Es Teh', 'Es teh dengan es dari jepang dah teh dari belanda', 5000.00, 'menu_6850dc3864b479.42077802.jpg', 1, '2025-06-17 03:08:40', '2025-06-17 06:52:12'),
('item_812c78c14d4c8a12774c', 'cat_0fecc8cf36a8cb8a', 'Pizza', 'Mamamia lezatos', 25000.00, 'menu_6851a9de680b86.63170462.jpg', 0, '2025-06-17 17:46:06', '2025-09-26 14:24:52'),
('item_84ea96a9772630757bd3', 'cat_c3cce94cb548a845', 'Cenil', 'Cemilan tradisional jadul', 10000.00, 'menu_68d6a5e773a3f0.93365740.jpg', 1, '2025-09-26 14:40:39', '2025-09-26 14:40:39'),
('item_86144007ca46672a1c64', 'cat_0fecc8cf36a8cb8a', 'Sate Ayam', 'Sate ayam yang di bakar', 24000.00, 'menu_6851aa3641e1d3.29977357.jpg', 1, '2025-06-17 17:47:34', '2025-09-26 14:57:20'),
('item_87482d6aca071b13e62e', 'cat_c3cce94cb548a845', 'Sempol Ayam', 'Adonan dengan ayam giling yang dibentuk memanjang dan ditusuk dengan lidi', 12000.00, 'menu_68d6a69f920361.77000305.jpg', 1, '2025-09-26 14:43:43', '2025-09-26 14:43:43'),
('item_87d07bd19caf7e702ba8', 'cat_c3cce94cb548a845', 'Cireng Sambal Rujak', 'Cireng yang enak kalau dicocol ke sambal rujak', 13000.00, 'menu_68d6a14d8ceea2.39289733.jpg', 1, '2025-09-26 14:21:01', '2025-09-26 14:32:10'),
('item_91f40f8784268a2f7039', 'cat_0fecc8cf36a8cb8a', 'Burger', 'America style burger', 15000.00, 'menu_6851a854955b44.13718085.jpg', 0, '2025-06-17 17:39:32', '2025-09-26 14:25:06'),
('item_a71d8f88745e7e866c2d', 'cat_0fecc8cf36a8cb8a', 'Bakso', 'Bakso dengan daging sapi', 18000.00, 'menu_6850dc1765dcc3.09603485.png', 1, '2025-06-17 03:08:07', '2025-09-26 14:56:56'),
('item_aaf1c546c609390484c2', 'cat_0fecc8cf36a8cb8a', 'Mie Ayam', 'Mie ayam ni boss', 15000.00, 'menu_68502909aaecf5.96732517.jpg', 1, '2025-06-16 14:24:09', '2025-09-26 15:01:14'),
('item_af2b7a83c08bdd03a0f2', 'cat_c3cce94cb548a845', 'Serabi', 'Adonan tepung beras dan santan yang dimasak di atas cetakan khusus', 10000.00, 'menu_68d6a49e64f676.57927384.jpg', 1, '2025-09-26 14:35:10', '2025-09-26 14:35:10'),
('item_bb47a4a76619553754dd', 'cat_c3cce94cb548a845', 'Pastel Isi', 'Cemilan yang kadang isi sayur, bihun dan telur', 14000.00, 'menu_68d69fc5049c74.78551981.jpg', 1, '2025-09-26 14:14:29', '2025-09-26 14:55:21'),
('item_c5ab3ba15cb0daa9b4c5', 'cat_0fecc8cf36a8cb8a', 'Nasi Goreng', 'Nasi yang di goreng oleh abang\" ganteng', 20000.00, 'menu_6851ab24085174.55870258.jpg', 1, '2025-06-17 17:51:32', '2025-09-26 14:59:08'),
('item_d44c678a296b12c1175a', 'cat_b66eb37f3e6a709e', 'Es Jeruk', 'Perasan jeruk', 6000.00, 'menu_6851a9b752f8c0.75343359.jpg', 1, '2025-06-17 17:45:27', '2025-09-26 14:08:47'),
('item_f7756fb64e5558cabf37', 'cat_c3cce94cb548a845', 'Tempe Mendoan', 'Tempe yang digoreng setengah matang', 15000.00, 'menu_68d6a20b0e9c11.34998161.jpg', 1, '2025-09-26 14:24:11', '2025-09-26 14:24:11'),
('item_f7da7941e2ac0d05b5d8', 'cat_b66eb37f3e6a709e', 'Soda', 'Gula nya tinggi', 10000.00, 'menu_6851aa0e90d4a3.70425829.jpg', 1, '2025-06-17 17:46:54', '2025-09-26 14:58:13'),
('item_fafb7aaa6e59d5be3055', 'cat_b66eb37f3e6a709e', 'Kopi', 'Kafein bikin gak ngantuk', 8000.00, 'menu_6851a9890f3408.94070874.jpg', 1, '2025-06-17 17:43:49', '2025-06-19 04:55:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `order_date` timestamp NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `foto` varchar(255) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `status`, `foto`, `payment_method`, `payment_status`, `notes`) VALUES
('ORD-09E7245066CA3375', 'c320f5bc280705cb52a8', '2025-06-17 14:49:29', 73000.00, 'completed', 'proof_1750171769_e4873223db6be65f.jpg', 'DANA', 'paid', 'Pesanan dari website.'),
('ORD-12BF8E889712F2D6', 'ebc821f28349753370e3', '2025-06-17 06:40:11', 15000.00, 'completed', 'proof_1750142411_f0c47e4362418239.png', 'GoPay', 'paid', 'Pesanan dari website.'),
('ORD-26DC17438D8C2EE5', 'ebc821f28349753370e3', '2025-06-17 05:26:20', 23000.00, 'completed', 'proof_1750137980_a3f49916eb54607f.png', 'OVO', 'paid', 'Pesanan dari website.'),
('ORD-282A567103609F1D', 'e7a18a20869570e53f9a', '2025-09-26 13:07:01', 24000.00, 'completed', 'proof_1758892021_a5ff7f3e78ffce66.png', 'Transfer BCA', 'paid', 'Pesanan dari website.'),
('ORD-3F1FD154908545F6', 'ebc821f28349753370e3', '2025-06-17 08:02:34', 13000.00, 'completed', 'proof_1750147354_0be5855b1d1e5212.png', 'GoPay', 'paid', 'Pesanan dari website.'),
('ORD-447815BA162836BC', 'ebc821f28349753370e3', '2025-06-16 15:20:22', 13000.00, 'completed', 'proof_1750087222_1e591efaac5888e9.png', 'Transfer Mandiri', 'pending', 'Pesanan dari website.'),
('ORD-4F78F88703F8856B', 'ebc821f28349753370e3', '2025-06-17 00:52:42', 25000.00, 'completed', 'proof_1750121562_cb51e4daa51c8566.png', 'Transfer Mandiri', 'paid', 'Pesanan dari website.'),
('ORD-5444F451F327E311', 'ebc821f28349753370e3', '2025-06-17 05:26:01', 23000.00, 'completed', 'proof_1750137961_1b0f246a0d357384.png', 'OVO', 'paid', 'Pesanan dari website.'),
('ORD-59D066610E7275DF', 'c320f5bc280705cb52a8', '2025-06-19 04:48:36', 29000.00, 'completed', 'proof_1750308516_dc172dcdd2d57847.png', 'Transfer BCA', 'paid', 'Pesanan dari website.'),
('ORD-5B3CCD3564744AB5', 'ebc821f28349753370e3', '2025-06-16 15:52:06', 13000.00, 'completed', 'proof_1750089126_25c67016de4dddc9.png', 'Transfer BCA', 'pending', 'Pesanan dari website.'),
('ORD-62D0142C458A438E', 'ebc821f28349753370e3', '2025-06-16 16:10:48', 37000.00, 'completed', 'proof_1750090248_21dbafe963c630d9.jpg', 'GoPay', 'paid', 'Pesanan dari website.'),
('ORD-6F290B3FD63192D3', 'c320f5bc280705cb52a8', '2025-06-19 06:40:49', 24000.00, 'completed', 'proof_1750315249_32ae1c6dd5b3080e.png', 'Transfer Mandiri', 'paid', 'Pesanan dari website.'),
('ORD-763E69EB46A4A9C8', 'ebc821f28349753370e3', '2025-06-16 15:51:05', 13000.00, 'completed', 'proof_1750089065_950812fc559f3550.png', 'OVO', 'pending', 'Pesanan dari website.'),
('ORD-A942F56AF2F68D01', 'c320f5bc280705cb52a8', '2025-06-17 18:00:53', 109000.00, 'completed', 'proof_1750183253_bc4ecbeba8f47ed8.jpg', 'Transfer BCA', 'paid', 'Pesanan dari website.'),
('ORD-B19B9630C7891AE4', 'ebc821f28349753370e3', '2025-06-17 05:27:16', 11000.00, 'completed', 'proof_1750138036_3bb18927bb94eede.png', 'Transfer Mandiri', 'paid', 'Pesanan dari website.'),
('ORD-C2B9C0A82E9061A9', 'ebc821f28349753370e3', '2025-06-16 16:10:03', 25000.00, 'cancelled', 'proof_1750090203_6aa5711b5620a498.png', 'OVO', 'failed', 'Pesanan dari website.'),
('ORD-FE7E1D6CC6C8CD4D', 'c320f5bc280705cb52a8', '2025-06-19 06:59:23', 36000.00, 'completed', 'proof_1750316363_f80630d3566745fd.png', 'Transfer BCA', 'paid', 'Pesanan dari website.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` varchar(255) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `item_id` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `special_instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `quantity`, `unit_price`, `subtotal`, `special_instructions`) VALUES
('ITM-0054c19268a72efd80ca', 'ORD-5444F451F327E311', 'item_80a770fc1acdd628b2a6', 2, 5000.00, 10000.00, NULL),
('ITM-0fde91c306db2377491f', 'ORD-A942F56AF2F68D01', 'item_5ebb8f397e86c48298c8', 1, 20000.00, 20000.00, NULL),
('ITM-1b6d915889c46c5dd945', 'ORD-FE7E1D6CC6C8CD4D', 'item_73d2d0a979b7dba3690b', 1, 7000.00, 7000.00, NULL),
('ITM-1dc037061406fde6da32', 'ORD-A942F56AF2F68D01', 'item_73d2d0a979b7dba3690b', 2, 7000.00, 14000.00, NULL),
('ITM-2a601f36a6ca8ca0ea22', 'ORD-FE7E1D6CC6C8CD4D', 'item_80a770fc1acdd628b2a6', 1, 5000.00, 5000.00, NULL),
('ITM-34085d466550fd73f42f', 'ORD-59D066610E7275DF', 'item_80a770fc1acdd628b2a6', 1, 5000.00, 5000.00, NULL),
('ITM-36954f6c4fde5d3fc33e', 'ORD-26DC17438D8C2EE5', 'item_80a770fc1acdd628b2a6', 2, 5000.00, 10000.00, NULL),
('ITM-38086fececa14c534d24', 'ORD-5B3CCD3564744AB5', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL),
('ITM-43cce6c4e54fdfa9ac84', 'ORD-FE7E1D6CC6C8CD4D', 'item_1c6d4480ceaaf49bb7a8', 1, 3000.00, 3000.00, NULL),
('ITM-47db3930b9cb990fc15c', 'ORD-A942F56AF2F68D01', 'item_d44c678a296b12c1175a', 2, 6000.00, 12000.00, NULL),
('ITM-5591efe1ebe32373583d', 'ORD-4F78F88703F8856B', 'item_aaf1c546c609390484c2', 2, 12000.00, 24000.00, NULL),
('ITM-5b891af6cb323ac3e183', 'ORD-5444F451F327E311', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL),
('ITM-5e8f6ef4eaff0c8d1cd7', 'ORD-6F290B3FD63192D3', 'item_1c6d4480ceaaf49bb7a8', 1, 3000.00, 3000.00, NULL),
('ITM-61659e819e2704e6215d', 'ORD-282A567103609F1D', 'item_c5ab3ba15cb0daa9b4c5', 1, 18000.00, 18000.00, NULL),
('ITM-7e031f9be4f486c1c5f9', 'ORD-09E7245066CA3375', 'item_a71d8f88745e7e866c2d', 2, 14000.00, 28000.00, NULL),
('ITM-7e51e90ebaf00ae769a7', 'ORD-C2B9C0A82E9061A9', 'item_aaf1c546c609390484c2', 2, 12000.00, 24000.00, NULL),
('ITM-7f53b1352bff933941e5', 'ORD-3F1FD154908545F6', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL),
('ITM-7fd3be96c54f2e0ea75b', 'ORD-A942F56AF2F68D01', 'item_812c78c14d4c8a12774c', 1, 25000.00, 25000.00, NULL),
('ITM-91e587440853af7f260e', 'ORD-763E69EB46A4A9C8', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL),
('ITM-a1e74cb31ba94a1786d5', 'ORD-A942F56AF2F68D01', 'item_91f40f8784268a2f7039', 1, 15000.00, 15000.00, NULL),
('ITM-a4e2d2a41097e224dece', 'ORD-12BF8E889712F2D6', 'item_a71d8f88745e7e866c2d', 1, 14000.00, 14000.00, NULL),
('ITM-a80de52ec3b320b9dbc3', 'ORD-FE7E1D6CC6C8CD4D', 'item_5ebb8f397e86c48298c8', 1, 20000.00, 20000.00, NULL),
('ITM-ab6bcdce83ff337049e7', 'ORD-282A567103609F1D', 'item_80a770fc1acdd628b2a6', 1, 5000.00, 5000.00, NULL),
('ITM-b2ddd76625c492b22ebd', 'ORD-59D066610E7275DF', 'item_1c6d4480ceaaf49bb7a8', 1, 3000.00, 3000.00, NULL),
('ITM-b41714e8da30bc228f76', 'ORD-09E7245066CA3375', 'item_aaf1c546c609390484c2', 2, 12000.00, 24000.00, NULL),
('ITM-b8f55644c83a8d9169d8', 'ORD-A942F56AF2F68D01', 'item_fafb7aaa6e59d5be3055', 1, 8000.00, 8000.00, NULL),
('ITM-b9ecbe2ebac62b01f855', 'ORD-447815BA162836BC', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL),
('ITM-bc8a77def8cad52a8af0', 'ORD-A942F56AF2F68D01', 'item_f7da7941e2ac0d05b5d8', 1, 8000.00, 8000.00, NULL),
('ITM-be1f430a2df316f594eb', 'ORD-09E7245066CA3375', 'item_80a770fc1acdd628b2a6', 4, 5000.00, 20000.00, NULL),
('ITM-c44c3f303d2fa7738d20', 'ORD-6F290B3FD63192D3', 'item_5ebb8f397e86c48298c8', 1, 20000.00, 20000.00, NULL),
('ITM-e40b6db65913f25a130b', 'ORD-59D066610E7275DF', 'item_5ebb8f397e86c48298c8', 1, 20000.00, 20000.00, NULL),
('ITM-e420e76ae06130c7bb5d', 'ORD-A942F56AF2F68D01', 'item_4ac69323f4acebc87d05', 1, 6000.00, 6000.00, NULL),
('ITM-e51fc130c1a6d51b58b1', 'ORD-62D0142C458A438E', 'item_aaf1c546c609390484c2', 3, 12000.00, 36000.00, NULL),
('ITM-ea3fb4c6909659460b49', 'ORD-B19B9630C7891AE4', 'item_80a770fc1acdd628b2a6', 2, 5000.00, 10000.00, NULL),
('ITM-fa26b71ca5d73df29c2b', 'ORD-26DC17438D8C2EE5', 'item_aaf1c546c609390484c2', 1, 12000.00, 12000.00, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `password_plain` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `no_telfon` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `password_plain`, `email`, `nama`, `foto`, `role`, `no_telfon`, `address`, `created_at`, `updated_at`) VALUES
('7f090ccf8257babb1eee', 'admin', '$2y$10$wWcCBZ6QwteySo.RvqlUluMGJq3c0s8Xow2YE2B5YW.PKunX4DgTy', 'admin@12345', 'admin@gmail.com', 'Admin', 'user_7f090ccf8257babb1eee_1758895261.jpg', 'admin', '086969696969', 'admin', '2025-06-16 13:30:32', '2025-09-26 14:04:36'),
('c320f5bc280705cb52a8', 'rapi', '$2y$10$BZF169kAEJvyzVrZBWzgduvO8FTDIOGkwtVp.7IHfS3o85c9F8lqq', '12345678', 'muhammadrafiarrachman24@gmail.com', 'K9', 'user_c320f5bc280705cb52a8_1750183081.jpg', 'customer', '096754533688', 'hjhahH', '2025-06-17 14:47:28', '2025-06-18 14:52:54'),
('e7a18a20869570e53f9a', 'pelanggan', '$2y$10$FeifCVMSY2EJ6/2AGSrvfuJJ4HY9PZiSBWhDqMwoAJGRgYww/M32i', 'pelanggan@12345', 'pelanggan@gmail.com', 'Pelanggan', 'user_e7a18a20869570e53f9a_1758895207.png', 'customer', '088888888888', 'Bekasi', '2025-09-26 13:05:48', '2025-09-26 14:06:00'),
('ebc821f28349753370e3', 'hanzyiz', '$2y$10$pH/V/hQmo5gQ8WiuM09nf.QLze7JES0cz7PhA5h7Xoan7W12rPT8m', 'hanzyiz12345', 'hanzyiz.id@gmail.com', 'Farhan Maulana', 'user_ebc821f28349753370e3_1750139489.png', 'customer', '089693968339', 'Bekasi', '2025-06-16 12:45:33', '2025-06-17 06:52:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `verifications`
--

CREATE TABLE `verifications` (
  `verification_id` varchar(255) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `admin_id` varchar(255) NOT NULL,
  `verification_date` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('approved','rejected') NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `verifications`
--

INSERT INTO `verifications` (`verification_id`, `order_id`, `admin_id`, `verification_date`, `status`, `notes`) VALUES
('verif_1ef0179daf943248', 'ORD-FE7E1D6CC6C8CD4D', '7f090ccf8257babb1eee', '2025-06-19 07:00:04', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_2355c6e6bfb1bfee', 'ORD-12BF8E889712F2D6', '7f090ccf8257babb1eee', '2025-06-17 06:42:04', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_2ceee9c5a1819e92', 'ORD-09E7245066CA3375', '7f090ccf8257babb1eee', '2025-06-17 14:51:44', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_3a7bc49839c61731', 'ORD-26DC17438D8C2EE5', '7f090ccf8257babb1eee', '2025-06-17 05:32:28', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_53e6a65757b7a938', 'ORD-4F78F88703F8856B', '7f090ccf8257babb1eee', '2025-06-17 00:53:20', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_64c4175489262a99', 'ORD-6F290B3FD63192D3', '7f090ccf8257babb1eee', '2025-06-19 06:41:45', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_64cc5f4945ad98b6', 'ORD-A942F56AF2F68D01', '7f090ccf8257babb1eee', '2025-06-17 18:02:05', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_869e23fc0e41ae59', 'ORD-3F1FD154908545F6', '7f090ccf8257babb1eee', '2025-06-17 08:03:29', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_892ce963e879b713', 'ORD-C2B9C0A82E9061A9', '7f090ccf8257babb1eee', '2025-06-16 16:10:16', 'rejected', 'Pembayaran ditolak oleh admin.'),
('verif_8b26ae5b201fdae7', 'ORD-5444F451F327E311', '7f090ccf8257babb1eee', '2025-06-17 05:32:40', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_9057285b42d052b8', 'ORD-282A567103609F1D', '7f090ccf8257babb1eee', '2025-09-26 13:07:27', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_b29f1a1eea2ed546', 'ORD-59D066610E7275DF', '7f090ccf8257babb1eee', '2025-06-19 04:49:19', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_f007334f68502ef8', 'ORD-62D0142C458A438E', '7f090ccf8257babb1eee', '2025-06-16 16:10:56', 'approved', 'Pembayaran dikonfirmasi oleh admin.'),
('verif_fbe94c07cc8bd6b1', 'ORD-B19B9630C7891AE4', '7f090ccf8257babb1eee', '2025-06-17 05:31:19', 'approved', 'Pembayaran dikonfirmasi oleh admin.');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indeks untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `verifications`
--
ALTER TABLE `verifications`
  ADD PRIMARY KEY (`verification_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`);

--
-- Ketidakleluasaan untuk tabel `verifications`
--
ALTER TABLE `verifications`
  ADD CONSTRAINT `verifications_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `verifications_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
