-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Apr 2026 pada 18.34
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vifoodie_643`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2025_05_15_150126_create_recipe_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `recipes`
--

CREATE TABLE `recipes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ingredient` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prep_time` int(11) NOT NULL,
  `cook_time` int(11) NOT NULL,
  `serving` int(11) NOT NULL,
  `foto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `recipes`
--

INSERT INTO `recipes` (`id`, `title`, `description`, `ingredient`, `prep_time`, `cook_time`, `serving`, `foto`, `created_at`, `updated_at`) VALUES
(101, 'Nasi Goreng Viral', 'Nasi goreng spesial dengan bumbu rahasia yang sangat nikmat untuk disantap!', '1 Piring Nasi Dingin\r\n1 Siung Bawang Putih\r\n2 Siung Bawang Merah\r\n2 Cabai Merah\r\nBumbu praktis Sajiku Nasi Goreng\r\nKecap Secukupnya', 15, 20, 2, 'foto/1750913619-nasgorviral.jpg', '2025-06-06 08:25:58', '2025-06-26 21:49:12'),
(102, 'Seblak Pedas Viral', 'Seblak dengan rasa pedas yang nendang dan nikmat!', '100-150 gram kerupuk mentah (kerupuk udang/bawang/bunga), rendam air panas hingga lembek\r\n1 bungkus mie instan (tanpa bumbu) atau 50 gram mie kering\r\nSosis/Bakso/Ceker/Telur Secukupnya (misal: 2 buah sosis, 5 buah bakso, 2 buah ceker ayam rebus, 1 butir telur)\r\n1 ikat kecil sawi hijau, potong-potong\r\n500 ml - 700 ml air (sesuai kekentalan kuah yang diinginkan)\r\n2 sdm minyak goreng\r\nBumbu Halus:\r\n5 siung bawang merah\r\n3 siung bawang putih\r\n10-15 buah cabai rawit merah (sesuai selera pedas)\r\n3-5 buah cabai merah keriting (opsional, untuk warna)\r\n2 ruas jari kencur (sekitar 3-4 cm)\r\n1/2 sdt garam\r\n1/4 sdt gula pasir\r\n1/2 sdt kaldu bubuk (opsional)', 10, 15, 4, 'foto/1750911752-seblakpedas.jpg', '2025-06-07 04:48:15', '2025-06-27 08:22:44'),
(103, 'Mie Mozzarela Viral', 'Resep mie dengan campuran mozzarela yang lumer dan nikmat!', '1-2 bungkus mie instan (rasa apa saja, misal Indomie Goreng atau Indomie Kuah Kari Ayam)\r\n50-100 gram keju mozzarella, parut kasar atau potong dadu\r\nSecukupnya air (sesuai petunjuk kemasan mie instan)\r\nTopping Tambahan (Opsional): \r\nSecukupnya sosis, telur rebus\r\nirisan daun bawang\r\nbawang goreng', 5, 8, 2, 'foto/1750913555-miemozza.jpg', '2025-06-07 05:41:48', '2025-06-27 08:42:09'),
(108, 'Telur Gulung Mozzarela', 'Telur gulung yang disiram dengan mozzarela yang lezat!', '3-4 butir telur ayam\r\n50-70 gram keju mozzarella, potong memanjang atau dadu kecil\r\n3 sdm air/kaldu ayam\r\n1/4 sdt garam\r\nSejumput merica bubuk\r\nSecukupnya minyak goreng (untuk menggoreng, usahakan agak banyak agar bisa digulung)\r\nSecukupnya tusuk sate', 5, 10, 10, 'foto/1750906837-telurgulungmozza.jpg', '2025-06-25 20:00:37', '2025-06-27 08:41:08'),
(109, 'Sate Rendang Viral', 'Sate ayam dengan bumbu rendang yang nendang banget rasanya!', '500 gram daging sapi (potongan dadu ukuran sate, pilih bagian sandung lamur atau has dalam)\r\n20-25 buah tusuk sate (rendam air agar tidak mudah gosong)\r\n200 ml santan kental (dari 1/2 butir kelapa)\r\n300 ml santan encer (dari sisa perasan kelapa)\r\n2 sdm minyak goreng\r\nBumbu Halus Rendang:\r\n10 siung bawang merah\r\n5 siung bawang putih\r\n10 buah cabai merah keriting (sesuai selera)\r\n5 buah cabai rawit merah (opsional, untuk pedas)\r\n4 butir kemiri, sangrai\r\n2 cm kunyit\r\n2 cm jahe\r\n3 cm lengkuas\r\n2 batang serai, ambil bagian putihnya\r\n1 sdt ketumbar bubuk\r\n1/2 sdt jintan bubuk\r\nBumbu Cemplung:\r\n3 lembar daun jeruk\r\n1 lembar daun kunyit (simpulkan)\r\n2 buah asam kandis (opsional)\r\n1 sdt garam (sesuai selera)\r\n1 sdt gula merah, sisir halus', 20, 30, 12, 'foto/1750907267-sateviral.jpg', '2025-06-25 20:07:47', '2025-06-27 08:33:28'),
(110, 'Soto Lamongan', 'Soto ayam khas Lamongan dengan kuah kuning yang kaya rempah dan koya gurih.', '250 gram daging ayam\r\n50 gram soun, seduh\r\n100 gram tauge, seduh\r\n1 butir telur rebus\r\n2 sendok makan koya\r\n1 bungkus bumbu soto instan\r\n1 buah jeruk nipis', 20, 45, 3, 'foto/1751036767-sotolamongan.jpg', '2025-06-27 08:06:07', '2025-06-27 08:06:07'),
(111, 'Pempek Palembang', 'Makanan khas Palembang dari ikan dan sagu, disajikan dengan kuah cuko.', '250 gram ikan tenggiri giling\r\n200 gram tepung sagu\r\n100 ml air es\r\n1 butir telur\r\nBumbu cuko: \r\n100 gram gula merah\r\n1 sdm asam jawa\r\n3 siung bawang putih\r\n5 buah cabai rawit', 40, 20, 5, 'foto/1751038991-pempekpalembang.jpg', '2025-06-27 08:10:14', '2025-06-27 08:43:11'),
(112, 'Martabak Manis Cokelat Keju', 'Martabak tebal dengan topping cokelat meses dan keju parut.', '250 gram tepung terigu\r\n1 butir telur\r\n50 gram gula pasir\r\n1 sdt ragi instan\r\nSecukupnya cokelat meses\r\nSecukupnya keju cheddar parut\r\n2 sdm susu kental manis', 20, 15, 6, 'foto/1751039063-martabakmanis.jpg', '2025-06-27 08:12:41', '2025-06-27 08:44:23'),
(113, 'Gado-Gado Siram', 'Salad sayuran Indonesia dengan saus kacang kental yang disiram.', '1 ikat kangkung, rebus\r\n100 gram tauge, rebus\r\n100 gram kacang panjang, rebus\r\n1 buah kentang rebus\r\n1 butir telur rebus\r\n1 buah lontong\r\nSecukupnya emping\r\nSecukupnya kerupuk\r\nBumbu kacang: \r\n200 gram kacang tanah\r\n50 gram gula merah\r\n1 sdm asam jawa\r\n3 siung bawang putih\r\n5 buah cabai rawit', 15, 10, 2, 'foto/1751039099-gadogado.jpg', '2025-06-27 08:14:32', '2025-06-27 08:44:59'),
(114, 'Sate Lilit Bali', 'Sate lilit khas Bali dengan ikan atau ayam cincang yang dibumbui rempah kaya.', '300 gram ikan tenggiri/ayam cincang\r\n1 bungkus bumbu dasar Bali\r\n50 ml santan kental\r\n8 batang serai, memarkan', 20, 30, 8, 'foto/1751039162-satelilit.jpg', '2025-06-27 08:15:47', '2025-06-27 08:46:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` int(11) NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nik`, `nama`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 80978780, 'Michael', 'michael89@gmail.com', '$2y$10$OKuTN6TxZGMV1zIyS3VAj.chXJV/8BW6qPLosGgAyvxx825/9H4MO', '2025-06-20 13:23:36', '2025-06-26 09:27:18'),
(2, 8080909, 'Christian', 'christian@123.com', '$2y$10$LW8ToBU3giIppFAH805oq.c4qWoulNPqPbzW.gSgGtBcCxGgWddG.', '2025-06-27 04:41:22', '2025-06-27 04:41:22'),
(3, 722305, 'Putra', 'putra@gmail.com', '$2y$10$Qj8QhqmiEAxF.Jx1MlpBN.Hrg1tn0bExVDxgEGo5Imcof/p2tU.dW', '2026-04-18 09:12:42', '2026-04-18 09:12:42');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
