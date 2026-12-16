-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Agu 2026 pada 07.04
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
-- Database: `sampahdb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `iuran_warga`
--

CREATE TABLE `iuran_warga` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warga_id` bigint(20) UNSIGNED NOT NULL,
  `periode_id` bigint(20) UNSIGNED NOT NULL,
  `rt_id` bigint(20) UNSIGNED NOT NULL,
  `dicatat_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `nominal` int(10) UNSIGNED NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `status` enum('belum_bayar','sudah_bayar','dispensasi') NOT NULL DEFAULT 'belum_bayar',
  `metode_bayar` varchar(30) NOT NULL DEFAULT 'tunai',
  `no_kwitansi` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `iuran_warga`
--

INSERT INTO `iuran_warga` (`id`, `warga_id`, `periode_id`, `rt_id`, `dicatat_oleh`, `nominal`, `tanggal_bayar`, `status`, `metode_bayar`, `no_kwitansi`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 3, 1, 1, 1, 10000, '2026-08-19', 'sudah_bayar', 'tunai', 'KWT/0001/1/0002', NULL, '2026-08-18 20:58:25', '2026-08-18 21:05:09'),
(4, 5, 1, 2, NULL, 10000, NULL, 'belum_bayar', 'tunai', NULL, NULL, '2026-08-18 22:03:02', '2026-08-18 22:03:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `kategori_tarif`
--

CREATE TABLE `kategori_tarif` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `tarif` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_tarif`
--

INSERT INTO `kategori_tarif` (`id`, `nama_kategori`, `tarif`, `keterangan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rumah Tangga', 'Rp 5.000 - Rp 20.000', 'Retribusi per rumah (Pasal 22)', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(2, 'Industri / Pabrik', 'Rp 100.000', 'Pasal 23 ayat 1', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(3, 'Rumah Makan / Warung / Café', 'Rp 15.000 - Rp 50.000', 'Pasal 23 ayat 2a', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(4, 'Gedung Pertemuan / GOR', 'Rp 30.000', 'Pasal 23 ayat 2b', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(5, 'Tempat Kost', 'Rp 10.000 - Rp 50.000', 'Pasal 23 ayat 2c', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(6, 'Salon / Penjahit / Laundry', 'Rp 20.000 - Rp 50.000', 'Pasal 23 ayat 2d', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(7, 'Asuransi / Perbankan', 'Rp 30.000 - Rp 50.000', 'Pasal 23 ayat 2e', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(8, 'Bengkel / SPBU / Cuci Mobil', 'Rp 20.000', 'Pasal 23 ayat 2f', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(9, 'Dokter / Pengacara / Praktek', 'Rp 25.000', 'Pasal 23 ayat 2g', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(10, 'Toko / Kios / Perkantoran', 'Rp 30.000 - Rp 50.000', 'Pasal 23 ayat 3a', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(11, 'Pasar Modern / Mini Market', 'Rp 30.000', 'Pasal 23 ayat 3b', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(12, 'Lembaga Pendidikan / Pondok', 'Rp 15.000', 'Pasal 23 ayat 4a', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45'),
(13, 'Kursus / Bimbel', 'Rp 25.000', 'Pasal 23 ayat 4b', 1, '2026-08-16 04:33:45', '2026-08-16 04:33:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000010_create_rws_table', 1),
(5, '2026_01_01_000011_create_rts_table', 1),
(6, '2026_01_01_000012_create_kategori_tarif_table', 1),
(7, '2026_01_01_000013_create_warga_table', 1),
(8, '2026_01_01_000014_create_periode_table', 1),
(9, '2026_01_01_000015_create_iuran_warga_table', 1),
(10, '2026_08_13_000000_create_sensus_rt_table', 1),
(11, '2026_08_17_092938_add_no_hp_to_rws_and_rts_tables', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `periode`
--

CREATE TABLE `periode` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bulan` tinyint(3) UNSIGNED NOT NULL,
  `tahun` smallint(5) UNSIGNED NOT NULL,
  `label` varchar(50) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','tutup') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `periode`
--

INSERT INTO `periode` (`id`, `bulan`, `tahun`, `label`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 2026, 'Agustus 2026', '2026-08-01', '2026-08-31', 'aktif', '2026-08-17 01:46:37', '2026-08-17 01:46:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rts`
--

CREATE TABLE `rts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rw_id` bigint(20) UNSIGNED NOT NULL,
  `nama_rt` varchar(20) NOT NULL,
  `ketua_nama` varchar(255) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rts`
--

INSERT INTO `rts` (`id`, `rw_id`, `nama_rt`, `ketua_nama`, `no_hp`, `keterangan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'RT 01', 'SUDADI', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(2, 1, 'RT 02', 'SUTRIMAN', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(3, 1, 'RT 03', 'TUGAS SETYA BUDI', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(4, 1, 'RT 04', 'HERI S.', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(5, 2, 'RT 01', 'YULIANTO', '+62 813-7544-0853', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(6, 2, 'RT 02', 'ACHMAD EDI SUSANTO', '+62 857-3255-1672', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(7, 2, 'RT 03', 'MACHSUN', '+62 857-4943-5882', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(8, 2, 'RT 04', 'ISWANTO', '+62 855-3696-3164', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(9, 3, 'RT 01', 'KAMIT', '+62 857-4944-5986', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(10, 3, 'RT 02', 'ANWAR', '+62 857-4994-8016', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(11, 3, 'RT 03', 'ARIES SUMARKUN', '+62 822-2836-8616', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(12, 3, 'RT 04', 'MUH. ARIFIN', '0858-5219-3428', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(13, 4, 'RT 01', 'SUGIANTO', '+62 821-3208-7696', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(14, 4, 'RT 02', 'BAMBANG IRAWAN', '+62 815-2726-6549', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(15, 4, 'RT 03', 'ABDUL MAJID', '+62 858-0725-5468', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(16, 4, 'RT 04', 'CHOIRUL ANWAR', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(17, 5, 'RT 01', 'LUQMAN HAKIM', '+62 822-3452-9374', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(18, 5, 'RT 02', 'EMY INDARTI', '0857-3275-9794', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(19, 5, 'RT 03', 'M. MUZAKKI', '0858-0279-7907', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(20, 6, 'RT 01', 'ANWAR WIBISONO', '+62 857-3048-6243', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(21, 6, 'RT 02', 'BUDIONO', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(22, 6, 'RT 03', 'WAHYUDI', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(23, 7, 'RT 01', 'SITI MUNAZILAH', '+62 857-4659-0222', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(24, 7, 'RT 02', 'LAMIYO', NULL, 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(25, 7, 'RT 03', 'FAUZI', '+62 857-5570-6013', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(26, 7, 'RT 04', 'WASIS PURWONO HADI', '+62 812-3166-5997', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(27, 8, 'RT 01', 'PRIYO KUSTANTO', '+62 856-3517-799', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(28, 8, 'RT 02', 'AMIN MUCHLAS', '+62 856-4625-7011', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(29, 8, 'RT 03', 'ZAINURI', '+62 821-3247-0808', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rws`
--

CREATE TABLE `rws` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_rw` varchar(20) NOT NULL,
  `ketua_nama` varchar(255) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rws`
--

INSERT INTO `rws` (`id`, `nama_rw`, `ketua_nama`, `no_hp`, `keterangan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'RW 01', 'MOCHAMMAD HADI PRAYITNO', '0857-3532-0868', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(2, 'RW 02', 'BAMBANG EDI SANTOSA', '0857-9449-1709', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(3, 'RW 03', 'ASTIKO TRI UTOMO', '+62 857-9119-9007', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(4, 'RW 04', 'DJUMADI', '+62 812-1711-9977', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(5, 'RW 05', 'JOKO SUCIPTO', '+62 858-5698-1916', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(6, 'RW 06', 'UDJI WARSO', '0857-0677-8279', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(7, 'RW 07', 'JAYA HARTONO', '+62 822-4474-5985', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23'),
(8, 'RW 08', 'SAKRONI', '+62 858-9535-5117', 'Resmi Desa Balongbesuk', 1, '2026-08-17 02:30:23', '2026-08-17 02:30:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sensus_rt`
--

CREATE TABLE `sensus_rt` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rw` varchar(10) NOT NULL,
  `rt` varchar(10) NOT NULL,
  `rumah` int(11) NOT NULL DEFAULT 0,
  `warung` varchar(100) NOT NULL DEFAULT '0',
  `toko` varchar(100) NOT NULL DEFAULT '0',
  `kos` varchar(100) NOT NULL DEFAULT '0',
  `klinik` varchar(100) NOT NULL DEFAULT '0',
  `perusahaan` varchar(100) NOT NULL DEFAULT '0',
  `sekolah` varchar(100) NOT NULL DEFAULT '0',
  `kontrakan` varchar(100) NOT NULL DEFAULT '0',
  `lain_lain` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sensus_rt`
--

INSERT INTO `sensus_rt` (`id`, `rw`, `rt`, `rumah`, `warung`, `toko`, `kos`, `klinik`, `perusahaan`, `sekolah`, `kontrakan`, `lain_lain`, `created_at`, `updated_at`) VALUES
(1, '1', '1', 30, '0', '3', '0', '0', '0', '0', '1', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(2, '1', '2', 50, '0', '2', '0', '1', '0', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(3, '1', '3', 39, '0', '6', '0', '0', '0', '0', '1', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(4, '1', '4', 30, '0', '6', '2 kos, 8 kamar', '0', '0', '0', '5', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(5, '2', '1', 58, '1', '2', '1 kos 3 kamar', '0', '0', '0', '4', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(6, '2', '2', 35, '3', '2', '1 kos 4 kamar', '1', '4', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(7, '2', '3', 51, '2', '2', '1 kos 10 kamar', '0', '4', '0', '0', 'depo galon dan elpiji 1', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(8, '2', '4', 41, '5', '4', '0', '0', '0', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(9, '3', '1', 51, '0', '3', '0', '0', '1', '0', '2', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(10, '3', '2', 45, '0', '0', '2', '0', '0', '0', '2', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(11, '3', '3', 47, '1', '5', '0', '0', '0', '0', '2', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(12, '3', '4', 76, '0', '2 ruko', '2 kosan, 16 kamar', '0', '0', '0', '2', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(13, '4', '1', 45, '4', '1', '1', '1', '1', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(14, '4', '2', 25, '2', '2', '5', '0', '2', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(15, '4', '3', 34, '5', '3', '2', '0', '1', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(16, '4', '4', 36, '3', '2', '2', '0', '2', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(17, '5', '1', 66, '0', '6', '0', '0', '1', '3', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(18, '5', '2', 50, '5', '5', '2', '0', '1', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(19, '5', '3', 85, '5', '10', 'kos 1, 2 kamar', '0', '0', '0', '2', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(20, '6', '1', 35, '5', '1', '0', '0', '0', '0', '0', 'perumahan 6 penduduk', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(21, '6', '2', 34, '7', '2', '1', '0', '0', '1', '1 kontrakan kosong', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(22, '6', '3', 35, '3', '0', '0', '0', '0', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(23, '7', '1', 40, '2', '4', '3', '0', '4', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(24, '7', '2', 63, '6', '0', '0', '0', '0', '0', '0', 'umkm 5', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(25, '7', '3', 50, '1', '6', '0', '0', '0', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(26, '7', '4', 12, '1', '4', 'kosan 1 3 kamar', '0', '6', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(27, '8', '1', 82, 'warung besar 2, warung kecil 3', 'toko besar 3, kios 8', 'kos 3, 32 kamar', '0', '2', '0', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(28, '8', '2', 35, '3', '7', '0', '0', '1', '0', '0', 'tpq 1, apotek 1', '2026-08-17 01:50:54', '2026-08-17 01:50:54'),
(29, '8', '3', 25, '3', '3', '0', '0', '0', '1', '0', '', '2026-08-17 01:50:54', '2026-08-17 01:50:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','ketua_rt','petugas') NOT NULL DEFAULT 'ketua_rt',
  `rt_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `phone`, `role`, `rt_id`, `email_verified_at`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@sampah.desa', 'admin', '081234567890', 'admin', NULL, NULL, '$2y$12$NjODdi46Sa/PG.B293Qo/ewkaxJOuC2wceXMBQkcanRrK/UdYEkOa', 1, NULL, '2026-08-16 04:33:45', '2026-08-16 04:33:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `warga`
--

CREATE TABLE `warga` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rt_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_tarif_id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `nama_kepala_keluarga` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_kk` varchar(16) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tarif_bulanan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif','pindah') NOT NULL DEFAULT 'aktif',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `warga`
--

INSERT INTO `warga` (`id`, `rt_id`, `kategori_tarif_id`, `nik`, `nama_kepala_keluarga`, `alamat`, `no_kk`, `no_hp`, `tarif_bulanan`, `status`, `keterangan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 1, 1, NULL, 'Kucing', NULL, NULL, NULL, 10000, 'aktif', 'p', '2026-08-18 20:58:17', '2026-08-18 21:02:01', NULL),
(5, 2, 1, NULL, 'Rudy', NULL, NULL, NULL, 10000, 'aktif', NULL, '2026-08-18 22:02:32', '2026-08-18 22:02:32', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `iuran_warga`
--
ALTER TABLE `iuran_warga`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `iuran_warga_warga_id_periode_id_unique` (`warga_id`,`periode_id`),
  ADD UNIQUE KEY `iuran_warga_no_kwitansi_unique` (`no_kwitansi`),
  ADD KEY `iuran_warga_periode_id_foreign` (`periode_id`),
  ADD KEY `iuran_warga_rt_id_foreign` (`rt_id`);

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
-- Indeks untuk tabel `kategori_tarif`
--
ALTER TABLE `kategori_tarif`
  ADD PRIMARY KEY (`id`);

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
-- Indeks untuk tabel `periode`
--
ALTER TABLE `periode`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periode_bulan_tahun_unique` (`bulan`,`tahun`);

--
-- Indeks untuk tabel `rts`
--
ALTER TABLE `rts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rts_rw_id_foreign` (`rw_id`);

--
-- Indeks untuk tabel `rws`
--
ALTER TABLE `rws`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sensus_rt`
--
ALTER TABLE `sensus_rt`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indeks untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warga_nik_unique` (`nik`),
  ADD KEY `warga_rt_id_foreign` (`rt_id`),
  ADD KEY `warga_kategori_tarif_id_foreign` (`kategori_tarif_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `iuran_warga`
--
ALTER TABLE `iuran_warga`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_tarif`
--
ALTER TABLE `kategori_tarif`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `periode`
--
ALTER TABLE `periode`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `rts`
--
ALTER TABLE `rts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `rws`
--
ALTER TABLE `rws`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `sensus_rt`
--
ALTER TABLE `sensus_rt`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `warga`
--
ALTER TABLE `warga`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `iuran_warga`
--
ALTER TABLE `iuran_warga`
  ADD CONSTRAINT `iuran_warga_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`),
  ADD CONSTRAINT `iuran_warga_rt_id_foreign` FOREIGN KEY (`rt_id`) REFERENCES `rts` (`id`),
  ADD CONSTRAINT `iuran_warga_warga_id_foreign` FOREIGN KEY (`warga_id`) REFERENCES `warga` (`id`);

--
-- Ketidakleluasaan untuk tabel `rts`
--
ALTER TABLE `rts`
  ADD CONSTRAINT `rts_rw_id_foreign` FOREIGN KEY (`rw_id`) REFERENCES `rws` (`id`);

--
-- Ketidakleluasaan untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD CONSTRAINT `warga_kategori_tarif_id_foreign` FOREIGN KEY (`kategori_tarif_id`) REFERENCES `kategori_tarif` (`id`),
  ADD CONSTRAINT `warga_rt_id_foreign` FOREIGN KEY (`rt_id`) REFERENCES `rts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
