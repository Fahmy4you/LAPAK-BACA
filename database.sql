-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 11 Feb 2026 pada 23.55
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eskalabe_lapakbaca`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` bigint UNSIGNED NOT NULL,
  `kode_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `sampul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `kode_buku`, `judul_buku`, `penulis`, `penerbit`, `tanggal_terbit`, `kategori_id`, `stok`, `sampul`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'BK001', 'Laravel untuk Pemula', 'Fahmy', 'Tech Press', '2023-01-01', 2, 8, '1.jpg', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusandae suscipit nulla voluptate iusto, alias dicta sint ipsam corporis cum, veritatis veniam dignissimos? Molestias illo est ipsum excepturi quia cupiditate vitae sapiente, error hic commodi expedita? Porro, est alias blanditiis, veritatis dolore tenetur provident nulla, corporis perspiciatis numquam cum eos fuga odit sapiente facere reiciendis quia laborum eum. Neque aliquid tenetur aspernatur ullam voluptatum, veniam distinctio harum hic nobis ea saepe temporibus aliquam laborum voluptate qui enim exercitationem possimus minima fugiat. Alias cum non iusto asperiores earum eos quidem voluptatem vitae impedit saepe? Iusto ipsam ratione, similique laboriosam quos odio, enim nobis maxime recusandae rerum neque itaque impedit quasi deleniti mollitia distinctio nam, eaque numquam rem? Recusandae, temporibus earum unde molestias quia deserunt similique cupiditate enim, distinctio adipisci quas hic aliquid, deleniti nemo rem laborum fugit. Numquam ipsa facilis nesciunt laboriosam officiis ab amet? Velit repudiandae totam voluptas qui maiores enim praesentium adipisci nemo culpa officia quidem accusamus, provident modi animi explicabo rem dignissimos ab vero libero voluptates, neque quia eos veritatis pariatur. Ad delectus quod excepturi exercitationem temporibus natus blanditiis sapiente consequuntur nisi praesentium voluptatibus ducimus totam nihil vel fugiat, aliquid deserunt architecto harum, voluptatum perspiciatis obcaecati dignissimos pariatur? Voluptatum minima odit unde, nobis accusantium dolore eum dolor. Qui assumenda, minus expedita culpa laudantium magni similique quas sed alias nesciunt ullam impedit accusamus est placeat nemo incidunt. Commodi sapiente quibusdam voluptatem officiis pariatur consequuntur, praesentium vel, molestiae totam veritatis sint quam. Quam, quidem? Maiores saepe expedita quis ratione voluptas, unde reiciendis dicta magni, enim esse nulla harum cumque illo sequi. Esse, beatae laudantium sit accusamus quaerat voluptatum ut. Nihil magni quasi modi magnam. Accusantium quia blanditiis nemo unde fugiat, eius asperiores repudiandae corporis beatae minus consequatur tempore at expedita ratione ipsam quaerat fugit temporibus architecto eaque itaque reprehenderit consectetur? Numquam.', '2026-01-18 20:14:26', '2026-02-05 04:02:28'),
(2, 'BK005', 'Beyond the Bright Sea', 'Mas Agung', 'Gramedia', '2026-01-01', 1, 112, '1769501041_book cover ref.jpg', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Officiis repellendus nisi veniam quae. Officiis quibusdam enim magni voluptates vel consectetur laboriosam aut illo excepturi accusantium cumque, illum eius reiciendis hic qui corporis culpa odio accusamus dolor in ducimus laborum harum. Ex ratione ab quaerat nesciunt architecto. Praesentium, ad. Aliquid eum voluptatibus animi dolorem pariatur vel numquam nobis, soluta omnis reiciendis quaerat consequuntur officia ad beatae impedit minima, quam distinctio nisi laudantium saepe autem ratione. Molestias optio inventore officia itaque a, sequi nesciunt doloribus exercitationem quae incidunt. Doloribus, nemo molestias voluptate vitae odit repellendus quaerat laboriosam quia ab ullam aperiam iure!', '2026-01-27 08:04:01', '2026-02-11 23:01:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_favorit`
--

CREATE TABLE `buku_favorit` (
  `id_favorit` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku_favorit`
--

INSERT INTO `buku_favorit` (`id_favorit`, `user_id`, `buku_id`, `created_at`, `updated_at`) VALUES
(6, 1, 2, '2026-02-11 23:06:11', '2026-02-11 23:06:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Struktur dari tabel `daily_jobs`
--

CREATE TABLE `daily_jobs` (
  `id_daily_job` bigint UNSIGNED NOT NULL,
  `job_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_run_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `daily_jobs`
--

INSERT INTO `daily_jobs` (`id_daily_job`, `job_name`, `last_run_at`, `created_at`, `updated_at`) VALUES
(1, 'denda_harian', '2026-02-12', '2026-02-06 09:45:52', '2026-02-11 21:43:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda`
--

CREATE TABLE `denda` (
  `id_denda` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED DEFAULT NULL,
  `transaksi_id` bigint UNSIGNED DEFAULT NULL,
  `nominal` bigint NOT NULL,
  `nominal_bayar` bigint NOT NULL DEFAULT '0' COMMENT 'Nominal yang sudah dibayarkan',
  `type` tinyint NOT NULL DEFAULT '0' COMMENT '0=Pengembalian Telat,1=Buku Rusak,2=Buku Hilang',
  `total_buku` int NOT NULL DEFAULT '0' COMMENT 'Untuk Buku Rusak Dan Hilang',
  `last_denda_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `denda`
--

INSERT INTO `denda` (`id_denda`, `user_id`, `buku_id`, `transaksi_id`, `nominal`, `nominal_bayar`, `type`, `total_buku`, `last_denda_date`, `created_at`, `updated_at`) VALUES
(3, 1, NULL, 10, 120000, 15000, 0, 0, '2026-02-12', '2026-02-08 03:32:19', '2026-02-11 22:27:28'),
(5, 1, 2, NULL, 40000, 0, 1, 3, NULL, '2026-02-10 11:30:42', '2026-02-10 11:30:42'),
(6, 1, 1, NULL, 5000, 2000, 1, 2, NULL, '2026-02-10 19:46:18', '2026-02-10 19:55:01'),
(7, 1, 2, NULL, 1000, 0, 1, 11, NULL, '2026-02-11 02:36:17', '2026-02-11 02:36:17'),
(9, 8, 2, NULL, 5000, 5000, 1, 2, NULL, '2026-02-11 23:13:36', '2026-02-11 23:15:15'),
(10, 1, 2, NULL, 10000, 0, 1, 10, NULL, '2026-02-11 23:49:27', '2026-02-11 23:49:27'),
(11, 1, 2, NULL, 10000, 0, 1, 10, NULL, '2026-02-11 23:50:03', '2026-02-11 23:50:03'),
(12, 1, 2, NULL, 1000, 0, 1, 10, NULL, '2026-02-11 23:51:41', '2026-02-11 23:51:41'),
(13, 1, 2, NULL, 10000, 0, 1, 10, NULL, '2026-02-11 23:52:24', '2026-02-11 23:52:24');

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
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Novel', '2026-01-18 20:14:26', '2026-01-18 20:14:26'),
(2, 'Teknologi', '2026-01-18 20:14:26', '2026-01-18 20:14:26'),
(3, 'Sejarah', '2026-01-18 20:14:26', '2026-01-18 20:14:26'),
(4, 'Edukasi', '2026-01-18 20:14:26', '2026-01-18 20:14:26'),
(5, 'Politik Indonesia', '2026-01-27 01:57:59', '2026-01-27 01:57:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `type` tinyint NOT NULL DEFAULT '0' COMMENT '0=Buku Rusak,1=Buku Hilang',
  `total_buku` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `transaksi_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2026_01_09_040741_role', 1),
(5, '2026_01_09_040947_create_bukus_table', 1),
(6, '2026_01_09_041045_create_transaksis_table', 1),
(7, '2026_01_09_041119_create_buku__favorits_table', 1),
(8, '2026_01_09_041130_create_kategoris_table', 1),
(9, '2026_01_09_053921_add_relationship_role_id_to_user_table', 1),
(10, '2026_01_09_054233_add_relationship_kategori_id_to_buku_table', 1),
(11, '2026_01_09_054424_add_relationship_user_and_buku_to_table_transaksi', 1),
(12, '2026_01_09_054640_add_relationship_user_and_buku_to_table_buku_favorit', 1),
(13, '2026_02_04_203856_create_dendas_table', 2),
(14, '2026_02_06_162950_create_daily_jobs_table', 3),
(15, '2026_02_09_203855_create_pembayarans_table', 4),
(16, '2026_02_11_001655_create_laporans_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` bigint UNSIGNED NOT NULL,
  `denda_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` int NOT NULL DEFAULT '0',
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0=Pending,1=Sukses,2=Gagal,3=Kadaluwarsa,4=Batal,5=Kembali',
  `kode_pembayaran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expired_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `denda_id`, `type`, `nominal`, `action`, `status`, `kode_pembayaran`, `created_at`, `updated_at`, `expired_time`) VALUES
(15, 3, 'gopay', 15000, 'https://api.sandbox.midtrans.com/v2/gopay/2e92d5fc-6a4b-4691-b4c4-c33005f35e5c/qr-code', 1, 'LapakBaca_USRadmin_DND3_1770848780_Sizu3', '2026-02-11 22:26:22', '2026-02-11 22:27:28', '2026-02-12 05:41:22'),
(17, 9, 'gopay', 5000, 'https://api.sandbox.midtrans.com/v2/gopay/e4bc148c-b6d4-4515-b9fd-9731125b7ebc/qr-code', 1, 'LapakBaca_USRale_DND9_1770851678_bSGz3', '2026-02-11 23:14:39', '2026-02-11 23:15:15', '2026-02-12 06:29:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role`
--

CREATE TABLE `role` (
  `id_role` bigint UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role`
--

INSERT INTO `role` (`id_role`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-01-18 20:14:26', '2026-01-18 20:14:26'),
(2, 'User', '2026-01-18 20:14:26', '2026-01-18 20:14:26');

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

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('46OeV69jr07hWmn6iM5h1m8osLQiIr8k49L96N0Z', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZWY1NkxIS1hERWVOcUpWMEJKTFNKMU5waHBwRWlUU3h0UzFDM2dqciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQvdHJhbnNha3NpLXVzZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770853953),
('eEw6WJHY4vDpUGUpKFoPx2Mh6B3fTgMwPYm6SIR3', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoialRTOUdveFZ3VEczM2ZqZ1VXQld0YkZ2QWpaWmZ6TkZPZlA2MkhXQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQvbGlzdC1kZW5kYSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWt1LzEiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo4O30=', 1770851945),
('mCdM9u8Rc03INjbepFGxi09Oy9cblpfeKRA2Xiy0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRW5kU0g0RXQ4TW1NekNIa21NWmw2UjA5UkxlZUExMG1jYTMwWVp3ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770846332);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `total_pinjam` int NOT NULL DEFAULT '1',
  `jumlah_dikembalikan` int NOT NULL DEFAULT '0',
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0=Pending,1=Sukses,2=Dikembalikan,3=Ditolak',
  `ajukan_pengembalian` tinyint(1) NOT NULL DEFAULT '0',
  `jumlah_pengajuan` int NOT NULL DEFAULT '0',
  `ajukan_revisi_pengembalian` tinyint(1) NOT NULL DEFAULT '0',
  `tanggal_revisi_pengembalian` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `user_id`, `buku_id`, `total_pinjam`, `jumlah_dikembalikan`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `ajukan_pengembalian`, `jumlah_pengajuan`, `ajukan_revisi_pengembalian`, `tanggal_revisi_pengembalian`, `created_at`, `updated_at`) VALUES
(8, 1, 2, 20, 20, '2026-02-05', '2026-02-13', 2, 0, 0, 0, NULL, '2026-02-05 04:27:06', '2026-02-05 07:36:14'),
(10, 1, 1, 5, 0, '2026-01-01', '2026-02-01', 1, 0, 0, 0, NULL, '2026-02-05 20:42:28', '2026-02-05 20:42:28'),
(11, 1, 2, 30, 10, '2026-01-01', '2026-02-14', 1, 0, 0, 0, NULL, '2026-02-06 09:33:57', '2026-02-11 23:52:24'),
(13, 8, 2, 10, 5, '2026-02-12', '2026-02-16', 1, 0, 0, 0, NULL, '2026-02-11 22:57:38', '2026-02-11 23:02:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `role_id`, `profil`, `is_aktif`, `created_at`, `updated_at`) VALUES
(1, 'ADMIN LapakBaca', 'admin', '$2y$12$uezxztiPT1SK9ajpQrQzPOGF85MBV5xqOFqfeHZn919ZmwtpYM7ju', 1, '1769747566_WhatsApp Image 2026-01-27 at 14.13.39.jpeg', 1, '2026-01-18 20:14:26', '2026-02-06 09:35:17'),
(2, 'FAHMY BIMA', 'fahmy', '$2y$12$MrzinGm.j9q/xVCr.Y/0CufANK2NI6mNXUQz5znA6L988i.OghWGC', 2, NULL, 1, '2026-01-23 02:56:43', '2026-01-23 02:56:43'),
(5, 'Admin55', 'fahmy_boys', '$2y$12$xHSr0Wk6c6V2.DlM0m7UourCkzkwRn4DBdTIS3ldECncWtPhaB0ym', 2, NULL, 0, '2026-02-04 09:08:02', '2026-02-04 09:08:02'),
(6, 'Ucup', 'ucup', '$2y$12$aAwrqpHVeKHo6yBx.SSD/OUvHDmX/sEwZY9yHVR6AiJaZF2TEol3e', 2, '1770264452_download (2).jpg', 0, '2026-02-05 04:07:33', '2026-02-05 04:07:33'),
(7, 'Kirania', 'rani', '$2y$12$ao8WhIhxfZQgOIfi/hyhU.xB5vC/sKRNmKq/T91fXdDHL6iUoE6HG', 2, NULL, 1, '2026-02-05 04:08:59', '2026-02-05 04:10:08'),
(8, 'Ale Athallah', 'ale', '$2y$12$0MtiMVQGpVT7EPZMTEqCW.aklRZbvr.hzwbyj2bwgAAag/TmKRkt6', 2, NULL, 1, '2026-02-11 22:55:14', '2026-02-11 22:56:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `buku_kode_buku_unique` (`kode_buku`),
  ADD KEY `buku_kategori_id_foreign` (`kategori_id`);

--
-- Indeks untuk tabel `buku_favorit`
--
ALTER TABLE `buku_favorit`
  ADD PRIMARY KEY (`id_favorit`),
  ADD KEY `buku_favorit_user_id_foreign` (`user_id`),
  ADD KEY `buku_favorit_buku_id_foreign` (`buku_id`);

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
-- Indeks untuk tabel `daily_jobs`
--
ALTER TABLE `daily_jobs`
  ADD PRIMARY KEY (`id_daily_job`),
  ADD UNIQUE KEY `daily_jobs_job_name_last_run_at_unique` (`job_name`,`last_run_at`);

--
-- Indeks untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id_denda`),
  ADD KEY `denda_user_id_foreign` (`user_id`),
  ADD KEY `denda_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `denda_buku_id_foreign` (`buku_id`);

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
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `kategori_nama_kategori_unique` (`nama_kategori`);

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `laporan_user_id_foreign` (`user_id`),
  ADD KEY `laporan_buku_id_foreign` (`buku_id`),
  ADD KEY `fk_laporan_transaksi` (`transaksi_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `pembayaran_denda_id_foreign` (`denda_id`);

--
-- Indeks untuk tabel `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `role_role_unique` (`role`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `transaksi_user_id_foreign` (`user_id`),
  ADD KEY `transaksi_buku_id_foreign` (`buku_id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `user_username_unique` (`username`),
  ADD KEY `user_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `buku_favorit`
--
ALTER TABLE `buku_favorit`
  MODIFY `id_favorit` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `daily_jobs`
--
ALTER TABLE `daily_jobs`
  MODIFY `id_daily_job` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `denda`
--
ALTER TABLE `denda`
  MODIFY `id_denda` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `role`
--
ALTER TABLE `role`
  MODIFY `id_role` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `buku_favorit`
--
ALTER TABLE `buku_favorit`
  ADD CONSTRAINT `buku_favorit_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `buku_favorit_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `denda_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `denda_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `fk_laporan_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `laporan_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `laporan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_denda_id_foreign` FOREIGN KEY (`denda_id`) REFERENCES `denda` (`id_denda`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `transaksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `role` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
