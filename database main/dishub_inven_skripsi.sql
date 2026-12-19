-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 05:13 PM
-- Server version: 8.0.30
-- PHP Version: 8.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dishub_inven_skripsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_data` json DEFAULT NULL,
  `new_data` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `division_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action_type`, `module`, `description`, `old_data`, `new_data`, `ip_address`, `user_agent`, `created_at`, `updated_at`, `user_name`, `role_name`, `division_name`) VALUES
(1, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:03:52', '2026-10-12 16:03:52', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(2, 6, 'user_created', NULL, 'Pengguna baru puput (Pimpinan Divisi Terminal) berhasil dibuat', NULL, '{\"id\": 7, \"nip\": \"123\", \"name\": \"puput\", \"role\": \"pimpinan\", \"email\": \"put@gmail.com\", \"phone\": \"123\", \"status\": \"approved\", \"role_id\": 2, \"division\": {\"id\": 4, \"code\": \"TERMINAL\", \"name\": \"Terminal\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Bidang Pengelolaan Terminal dan UPTD\"}, \"created_at\": \"2026-10-13T00:26:18.000000Z\", \"updated_at\": \"2026-10-13T00:26:18.000000Z\", \"approved_at\": \"2026-10-13T00:26:18.000000Z\", \"approved_by\": 6, \"division_id\": \"4\", \"role_relation\": {\"id\": 2, \"name\": \"Pimpinan\", \"slug\": \"pimpinan\", \"is_global\": false, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Melihat data barang, permintaan, dan laporan divisi (hanya baca)\"}}', '::1', NULL, '2026-10-12 16:26:18', '2026-10-12 16:26:18', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(3, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:26:28', '2026-10-12 16:26:28', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(4, 7, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:26:42', '2026-10-12 16:26:42', 'puput', 'Pimpinan Divisi Terminal', 'Terminal'),
(5, 7, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:27:28', '2026-10-12 16:27:28', 'puput', 'Pimpinan Divisi Terminal', 'Terminal'),
(6, 8, 'register', NULL, 'Pendaftaran akun baru syahranil pada Divisi Terminal (Menunggu Persetujuan)', NULL, NULL, '::1', NULL, '2026-10-12 16:28:14', '2026-10-12 16:28:14', 'syahranil', 'Petugas Gudang Divisi Terminal', 'Terminal'),
(7, 8, 'login_blocked', NULL, 'Percobaan login ditolak: akun masih berstatus Menunggu Persetujuan (Pending)', NULL, NULL, '::1', NULL, '2026-10-12 16:28:26', '2026-10-12 16:28:26', 'syahranil', 'Petugas Gudang Divisi Terminal', 'Terminal'),
(8, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:28:38', '2026-10-12 16:28:38', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(9, 6, 'account_approved', NULL, 'Akun pengguna syahranil di Divisi Terminal disetujui (massal)', NULL, NULL, '::1', NULL, '2026-10-12 16:29:14', '2026-10-12 16:29:14', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(10, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:33:57', '2026-10-12 16:33:57', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(11, 8, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:34:10', '2026-10-12 16:34:10', 'syahranil', 'Petugas Gudang Divisi Terminal', 'Terminal'),
(12, 8, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:34:29', '2026-10-12 16:34:29', 'syahranil', 'Petugas Gudang Divisi Terminal', 'Terminal'),
(13, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:35:38', '2026-10-12 16:35:38', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(14, 6, 'user_created', NULL, 'Pengguna baru askiya (Pengelola Divisi Terminal) berhasil dibuat', NULL, '{\"id\": 9, \"nip\": \"123\", \"name\": \"askiya\", \"role\": \"pengelola\", \"email\": \"askiya@gmail.com\", \"phone\": \"123\", \"status\": \"approved\", \"role_id\": 3, \"division\": {\"id\": 4, \"code\": \"TERMINAL\", \"name\": \"Terminal\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Bidang Pengelolaan Terminal dan UPTD\"}, \"created_at\": \"2026-10-13T00:36:33.000000Z\", \"updated_at\": \"2026-10-13T00:36:33.000000Z\", \"approved_at\": \"2026-10-13T00:36:33.000000Z\", \"approved_by\": 6, \"division_id\": \"4\", \"role_relation\": {\"id\": 3, \"name\": \"Pengelola\", \"slug\": \"pengelola\", \"is_global\": false, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Mengelola barang & pengguna divisi, mengajukan dan memproses permintaan antar divisi\"}}', '::1', NULL, '2026-10-12 16:36:33', '2026-10-12 16:36:33', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(15, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:36:45', '2026-10-12 16:36:45', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(16, 9, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:36:55', '2026-10-12 16:36:55', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(17, 9, 'barang_created', NULL, 'Barang \"marka jalan pendek\" (BRG-2026-0023) ditambahkan di Divisi Terminal', NULL, '{\"id\": 23, \"merek\": \"sony\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"abc\", \"satuan_id\": \"1\", \"created_at\": \"2026-10-13T00:48:05.000000Z\", \"harga_beli\": \"200000\", \"stok_akhir\": 0, \"updated_at\": \"2026-10-13T00:48:05.000000Z\", \"division_id\": 4, \"kategori_id\": \"3\", \"kode_barang\": \"BRG-2026-0023\", \"nama_barang\": \"marka jalan pendek\", \"stok_minimum\": \"2\", \"tanggal_expired\": null, \"lokasi_gudang_id\": \"1\"}', '::1', NULL, '2026-10-12 16:48:05', '2026-10-12 16:48:05', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(18, 9, 'stok_masuk', NULL, 'Pencatatan stok masuk 5 unit untuk barang \"marka jalan pendek\"', '{\"stok_akhir\": 0}', '{\"stok_akhir\": 5}', '::1', NULL, '2026-10-12 16:48:54', '2026-10-12 16:48:54', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(19, 9, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 16:49:06', '2026-10-12 16:49:06', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(20, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 16:49:16', '2026-10-12 16:49:16', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(21, 6, 'barang_updated', NULL, 'Barang \"Rambu Stop (R1)\" (RLL-001) diperbarui', '{\"id\": 1, \"foto\": null, \"merek\": \"Korindo\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"350000.00\", \"stok_akhir\": 25, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 1, \"kode_barang\": \"RLL-001\", \"nama_barang\": \"Rambu Stop (R1)\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 2}', '{\"id\": 1, \"foto\": null, \"merek\": \"Korindo\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"350000.00\", \"stok_akhir\": 25, \"updated_at\": \"2026-10-13T00:51:02.000000Z\", \"division_id\": 1, \"kategori_id\": 1, \"kode_barang\": \"RLL-001\", \"nama_barang\": \"Rambu Stop (R1)\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 2}', '::1', NULL, '2026-10-12 16:51:02', '2026-10-12 16:51:02', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(22, 6, 'barang_updated', NULL, 'Barang \"Rambu Dilarang Parkir (R8)\" (RLL-002) diperbarui', '{\"id\": 2, \"foto\": null, \"merek\": \"Korindo\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"275000.00\", \"stok_akhir\": 18, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 1, \"kode_barang\": \"RLL-002\", \"nama_barang\": \"Rambu Dilarang Parkir (R8)\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 3}', '{\"id\": 2, \"foto\": null, \"merek\": \"Korindo\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"275000.00\", \"stok_akhir\": 18, \"updated_at\": \"2026-10-13T00:51:11.000000Z\", \"division_id\": 2, \"kategori_id\": 1, \"kode_barang\": \"RLL-002\", \"nama_barang\": \"Rambu Dilarang Parkir (R8)\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 3}', '::1', NULL, '2026-10-12 16:51:11', '2026-10-12 16:51:11', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(23, 6, 'barang_updated', NULL, 'Barang \"Rambu Batas Kecepatan 40km/h\" (RLL-003) diperbarui', '{\"id\": 3, \"foto\": null, \"merek\": \"Elnusa\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"300000.00\", \"stok_akhir\": 12, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 1, \"kode_barang\": \"RLL-003\", \"nama_barang\": \"Rambu Batas Kecepatan 40km/h\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 3, \"foto\": null, \"merek\": \"Elnusa\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"300000.00\", \"stok_akhir\": 12, \"updated_at\": \"2026-10-13T02:56:13.000000Z\", \"division_id\": 4, \"kategori_id\": 1, \"kode_barang\": \"RLL-003\", \"nama_barang\": \"Rambu Batas Kecepatan 40km/h\", \"stok_minimum\": 5, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 18:56:13', '2026-10-12 18:56:13', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(24, 6, 'barang_updated', NULL, 'Barang \"Rambu Hati-Hati (W1)\" (RLL-004) diperbarui', '{\"id\": 4, \"foto\": null, \"merek\": \"Elnusa\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"290000.00\", \"stok_akhir\": 2, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 1, \"kode_barang\": \"RLL-004\", \"nama_barang\": \"Rambu Hati-Hati (W1)\", \"stok_minimum\": 3, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 4, \"foto\": null, \"merek\": \"Elnusa\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"290000.00\", \"stok_akhir\": 2, \"updated_at\": \"2026-10-13T02:56:36.000000Z\", \"division_id\": 3, \"kategori_id\": 1, \"kode_barang\": \"RLL-004\", \"nama_barang\": \"Rambu Hati-Hati (W1)\", \"stok_minimum\": 3, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 18:56:36', '2026-10-12 18:56:36', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(25, 6, 'barang_updated', NULL, 'Barang \"Traffic Light LED 3 Aspek\" (TL-001) diperbarui', '{\"id\": 5, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 5, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 2, \"kode_barang\": \"TL-001\", \"nama_barang\": \"Traffic Light LED 3 Aspek\", \"stok_minimum\": 2, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 5, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 5, \"updated_at\": \"2026-10-13T02:56:52.000000Z\", \"division_id\": 3, \"kategori_id\": 2, \"kode_barang\": \"TL-001\", \"nama_barang\": \"Traffic Light LED 3 Aspek\", \"stok_minimum\": 2, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 18:56:52', '2026-10-12 18:56:52', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(26, 6, 'barang_updated', NULL, 'Barang \"Traffic Light LED 4 Aspek\" (TL-002) diperbarui', '{\"id\": 6, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"18500000.00\", \"stok_akhir\": 3, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 2, \"kode_barang\": \"TL-002\", \"nama_barang\": \"Traffic Light LED 4 Aspek\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 6, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"18500000.00\", \"stok_akhir\": 3, \"updated_at\": \"2026-10-13T02:57:36.000000Z\", \"division_id\": 3, \"kategori_id\": 2, \"kode_barang\": \"TL-002\", \"nama_barang\": \"Traffic Light LED 4 Aspek\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 18:57:36', '2026-10-12 18:57:36', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(27, 6, 'barang_updated', NULL, 'Barang \"Controller Traffic Light\" (TL-003) diperbarui', '{\"id\": 7, \"foto\": null, \"merek\": \"Aldridge\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 1, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"8000000.00\", \"stok_akhir\": 4, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 2, \"kode_barang\": \"TL-003\", \"nama_barang\": \"Controller Traffic Light\", \"stok_minimum\": 2, \"tanggal_expired\": null, \"lokasi_gudang_id\": 2}', '{\"id\": 7, \"foto\": null, \"merek\": \"Aldridge\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 1, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"8000000.00\", \"stok_akhir\": 4, \"updated_at\": \"2026-10-13T02:57:52.000000Z\", \"division_id\": 2, \"kategori_id\": 2, \"kode_barang\": \"TL-003\", \"nama_barang\": \"Controller Traffic Light\", \"stok_minimum\": 2, \"tanggal_expired\": null, \"lokasi_gudang_id\": 2}', '::1', NULL, '2026-10-12 18:57:52', '2026-10-12 18:57:52', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(28, 6, 'barang_updated', NULL, 'Barang \"Traffic Light Rusak (Perbaikan)\" (TL-004) diperbarui', '{\"id\": 8, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Dalam Perbaikan\", \"kondisi\": \"Rusak Ringan\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 1, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 2, \"kode_barang\": \"TL-004\", \"nama_barang\": \"Traffic Light Rusak (Perbaikan)\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 8, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Dalam Perbaikan\", \"kondisi\": \"Rusak Ringan\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 1, \"updated_at\": \"2026-10-13T02:58:00.000000Z\", \"division_id\": 1, \"kategori_id\": 2, \"kode_barang\": \"TL-004\", \"nama_barang\": \"Traffic Light Rusak (Perbaikan)\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 18:58:00', '2026-10-12 18:58:00', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(29, 6, 'barang_updated', NULL, 'Barang \"Traffic Light Rusak (Perbaikan)\" (TL-004) diperbarui', '{\"id\": 8, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Dalam Perbaikan\", \"kondisi\": \"Rusak Ringan\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 1, \"updated_at\": \"2026-10-13T02:58:00.000000Z\", \"division_id\": 1, \"kategori_id\": 2, \"kode_barang\": \"TL-004\", \"nama_barang\": \"Traffic Light Rusak (Perbaikan)\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '{\"id\": 8, \"foto\": null, \"merek\": \"Siemens\", \"status\": \"Dalam Perbaikan\", \"kondisi\": \"Rusak Ringan\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 2, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"15000000.00\", \"stok_akhir\": 1, \"updated_at\": \"2026-10-13T03:22:51.000000Z\", \"division_id\": 2, \"kategori_id\": 2, \"kode_barang\": \"TL-004\", \"nama_barang\": \"Traffic Light Rusak (Perbaikan)\", \"stok_minimum\": 1, \"tanggal_expired\": null, \"lokasi_gudang_id\": 1}', '::1', NULL, '2026-10-12 19:22:51', '2026-10-12 19:22:51', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(30, 6, 'barang_updated', NULL, 'Barang \"Cat Marka Jalan Thermoplastic Putih\" (MJ-001) diperbarui', '{\"id\": 9, \"foto\": null, \"merek\": \"Propan\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 7, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"850000.00\", \"stok_akhir\": 35, \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"division_id\": null, \"kategori_id\": 3, \"kode_barang\": \"MJ-001\", \"nama_barang\": \"Cat Marka Jalan Thermoplastic Putih\", \"stok_minimum\": 10, \"tanggal_expired\": \"2027-06-01T00:00:00.000000Z\", \"lokasi_gudang_id\": 3}', '{\"id\": 9, \"foto\": null, \"merek\": \"Propan\", \"status\": \"Di Gudang\", \"kondisi\": \"Baik\", \"deskripsi\": \"Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin\", \"satuan_id\": 7, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"harga_beli\": \"850000.00\", \"stok_akhir\": 35, \"updated_at\": \"2026-10-13T03:25:55.000000Z\", \"division_id\": 2, \"kategori_id\": 3, \"kode_barang\": \"MJ-001\", \"nama_barang\": \"Cat Marka Jalan Thermoplastic Putih\", \"stok_minimum\": 10, \"tanggal_expired\": \"2027-06-01T00:00:00.000000Z\", \"lokasi_gudang_id\": 3}', '::1', NULL, '2026-10-12 19:25:55', '2026-10-12 19:25:55', 'krisna@gmail.com', 'Admin Utama', 'Global (Admin Utama)'),
(31, 6, 'profile_updated', NULL, 'Nama pengguna krisnaa diubah menjadi krisna.', '{\"name\": \"krisnaa\", \"email\": \"krisna@gmail.com\", \"phone\": null, \"address\": null}', '{\"name\": \"krisna\", \"email\": \"krisna@gmail.com\", \"phone\": null, \"address\": null}', '::1', NULL, '2026-10-12 20:36:11', '2026-10-12 20:36:11', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(32, 6, 'division_updated', NULL, 'Divisi \"Lalu Lintas\" diperbarui', '{\"id\": 1, \"code\": \"LALIN\", \"name\": \"Lalu Lintas (Lalin)\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Bidang Lalu Lintas Jalan dan Perlengkapan Jalan\"}', '{\"id\": 1, \"code\": \"LALIN\", \"name\": \"Lalu Lintas\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T04:44:46.000000Z\", \"description\": \"Bidang Lalu Lintas Jalan dan Perlengkapan Jalan\"}', '::1', NULL, '2026-10-12 20:44:46', '2026-10-12 20:44:46', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(33, 6, 'user_status_changed', NULL, 'Status akun pengguna Budi Santoso, S.T. diubah menjadi pending', NULL, NULL, '::1', NULL, '2026-10-12 20:46:26', '2026-10-12 20:46:26', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(34, 6, 'user_updated', NULL, 'Data pengguna krisna (Admin Utama) diperbarui.', '{\"id\": 6, \"nip\": null, \"name\": \"krisna\", \"role\": \"admin\", \"email\": \"krisna@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": null, \"created_at\": \"2026-10-13T00:03:21.000000Z\", \"updated_at\": \"2026-10-13T04:36:11.000000Z\", \"approved_at\": null, \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 6, \"nip\": null, \"name\": \"krisna\", \"role\": \"admin_utama\", \"email\": \"krisna@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 1, \"created_at\": \"2026-10-13T00:03:21.000000Z\", \"updated_at\": \"2026-10-13T04:52:14.000000Z\", \"approved_at\": null, \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-10-12 20:52:14', '2026-10-12 20:52:14', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(35, 6, 'user_status_changed', NULL, 'Status akun pengguna Budi Santoso, S.T. diubah menjadi approved', NULL, NULL, '::1', NULL, '2026-10-12 20:52:25', '2026-10-12 20:52:25', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(36, 6, 'user_updated', NULL, 'Data pengguna Budi Santoso, S.T. (Pengelola) diperbarui.', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T04:52:25.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T04:52:48.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-10-12 20:52:48', '2026-10-12 20:52:48', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(37, 6, 'user_updated', NULL, 'Divisi akun Budi Santoso dipulihkan ke Lalu Lintas setelah assignment terhapus saat edit.', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T04:52:48.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T05:46:17.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '127.0.0.1', NULL, '2026-10-12 21:46:17', '2026-10-12 21:46:17', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(38, 6, 'user_updated', NULL, 'Data pengguna Budi Santoso, S.T. (Pengelola Divisi Lalu Lintas) diperbarui.', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T05:46:17.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T05:54:04.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-10-12 21:54:04', '2026-10-12 21:54:04', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(39, 6, 'user_updated', NULL, 'Data pengguna Budi Santoso, S.T. (Pengelola Divisi Lalu Lintas) diperbarui.', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"pengelola.lalin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T05:54:04.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 3, \"nip\": \"19850314 201001 1 005\", \"name\": \"Budi Santoso, S.T.\", \"role\": \"pengelola\", \"email\": \"budi@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-13T05:54:22.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-10-12 21:54:22', '2026-10-12 21:54:22', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(40, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 21:58:13', '2026-10-12 21:58:13', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(41, 3, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 21:58:34', '2026-10-12 21:58:34', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(42, 3, 'request_created', NULL, 'Permintaan barang \"marka jalan pendek\" (qty: 1) dari Divisi Terminal oleh Budi Santoso, S.T.', NULL, NULL, '::1', NULL, '2026-10-12 21:59:23', '2026-10-12 21:59:23', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(43, 3, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 21:59:37', '2026-10-12 21:59:37', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(44, 9, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 21:59:46', '2026-10-12 21:59:46', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(45, 9, 'request_approved', NULL, 'Permintaan #REQ-20261013-271F4 untuk \"marka jalan pendek\" disetujui', NULL, NULL, '::1', NULL, '2026-10-12 21:59:59', '2026-10-12 21:59:59', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(46, 9, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 22:00:05', '2026-10-12 22:00:05', 'askiya', 'Pengelola Divisi Terminal', 'Terminal'),
(47, 3, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 22:00:15', '2026-10-12 22:00:15', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(48, 3, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 22:02:02', '2026-10-12 22:02:02', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(49, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 22:02:10', '2026-10-12 22:02:10', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(50, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 22:04:33', '2026-10-12 22:04:33', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(51, 3, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 22:04:41', '2026-10-12 22:04:41', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(52, 3, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-10-12 22:07:36', '2026-10-12 22:07:36', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(53, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-12 22:08:04', '2026-10-12 22:08:04', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(54, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-16 03:03:12', '2026-10-16 03:03:12', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(55, 6, 'request_received', NULL, 'Permintaan #REQ-20261013-271F4 diterima oleh Divisi Lalu Lintas dari Divisi Terminal.', '{\"status\": \"Disetujui\", \"stok_akhir\": 1}', '{\"status\": \"Selesai\", \"stok_akhir\": 2}', '::1', NULL, '2026-10-16 03:43:07', '2026-10-16 03:43:07', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(56, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-10-20 19:46:40', '2026-10-20 19:46:40', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(57, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:01:54', '2026-11-04 18:01:54', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(58, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:04:17', '2026-11-04 18:04:17', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(59, 6, 'user_updated', NULL, 'Data pengguna H. Ahmad Syaukani, S.STP (Pimpinan Divisi Lalu Lintas) diperbarui.', '{\"id\": 2, \"nip\": \"19780512 200012 1 001\", \"name\": \"H. Ahmad Syaukani, S.STP\", \"role\": \"pimpinan\", \"email\": \"pimpinan@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 2, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 2, \"nip\": \"19780512 200012 1 001\", \"name\": \"H. Ahmad Syaukani, S.STP\", \"role\": \"pimpinan\", \"email\": \"syaukani@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 2, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-11-05T02:05:17.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-04 18:05:17', '2026-11-04 18:05:17', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(60, 6, 'user_updated', NULL, 'Data pengguna Muhammad Rizky (Petugas Gudang Divisi Lalu Lintas) diperbarui.', '{\"id\": 4, \"nip\": \"19920820 201503 1 002\", \"name\": \"Muhammad Rizky\", \"role\": \"petugas_gudang\", \"email\": \"petugas@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 4, \"nip\": \"19920820 201503 1 002\", \"name\": \"Muhammad Rizky\", \"role\": \"petugas_gudang\", \"email\": \"lalin@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 4, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-05T02:05:39.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-04 18:05:39', '2026-11-04 18:05:39', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(61, 6, 'user_updated', NULL, 'Data pengguna Dewi Rahmawati, S.Tr.Tra (Pengelola Divisi Angkutan) diperbarui.', '{\"id\": 5, \"nip\": \"19881102 201202 2 004\", \"name\": \"Dewi Rahmawati, S.Tr.Tra\", \"role\": \"pengelola\", \"email\": \"pengelola.angkutan@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 2, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 5, \"nip\": \"19881102 201202 2 004\", \"name\": \"Dewi Rahmawati, S.Tr.Tra\", \"role\": \"pengelola\", \"email\": \"pengelolaangkutan@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-05T02:07:14.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 2, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-04 18:07:14', '2026-11-04 18:07:14', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(62, 6, 'user_created', NULL, 'Pengguna baru pimpinanangkutan (Pimpinan Divisi Angkutan) berhasil dibuat', NULL, '{\"id\": 10, \"nip\": \"1245234123\", \"name\": \"pimpinanangkutan\", \"role\": \"pimpinan\", \"email\": \"pimpinanangkutan@gmail.com\", \"phone\": \"081234\", \"status\": \"approved\", \"role_id\": 2, \"division\": {\"id\": 2, \"code\": \"ANGKUTAN\", \"name\": \"Angkutan\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Bidang Angkutan Darat dan Sungai\"}, \"created_at\": \"2026-11-05T02:08:30.000000Z\", \"updated_at\": \"2026-11-05T02:08:30.000000Z\", \"approved_at\": \"2026-11-05T02:08:30.000000Z\", \"approved_by\": 6, \"division_id\": \"2\", \"role_relation\": {\"id\": 2, \"name\": \"Pimpinan\", \"slug\": \"pimpinan\", \"is_global\": false, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Melihat data barang, permintaan, dan laporan divisi (hanya baca)\"}}', '::1', NULL, '2026-11-04 18:08:30', '2026-11-04 18:08:30', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(63, 6, 'user_created', NULL, 'Pengguna baru gudangangkutan (Petugas Gudang Divisi Angkutan) berhasil dibuat', NULL, '{\"id\": 11, \"nip\": \"125456456234\", \"name\": \"gudangangkutan\", \"role\": \"petugas_gudang\", \"email\": \"gudangangkutan@gmail.com\", \"phone\": \"081238793224\", \"status\": \"approved\", \"role_id\": 4, \"division\": {\"id\": 2, \"code\": \"ANGKUTAN\", \"name\": \"Angkutan\", \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Bidang Angkutan Darat dan Sungai\"}, \"created_at\": \"2026-11-05T02:09:19.000000Z\", \"updated_at\": \"2026-11-05T02:09:19.000000Z\", \"approved_at\": \"2026-11-05T02:09:19.000000Z\", \"approved_by\": 6, \"division_id\": \"2\", \"role_relation\": {\"id\": 4, \"name\": \"Petugas Gudang\", \"slug\": \"petugas_gudang\", \"is_global\": false, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"description\": \"Melihat dan mengoperasikan barang masuk, barang keluar, dan pemeliharaan di divisi sendiri\"}}', '::1', NULL, '2026-11-04 18:09:19', '2026-11-04 18:09:19', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(64, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 18:11:20', '2026-11-04 18:11:20', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(65, 5, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-04 18:12:17', '2026-11-04 18:12:17', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(66, 5, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-04 18:12:38', '2026-11-04 18:12:38', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(67, 6, 'user_updated', NULL, 'Data pengguna Dewi Rahmawati, S.Tr.Tra (Pengelola Divisi Angkutan) diperbarui.', '{\"id\": 5, \"nip\": \"19881102 201202 2 004\", \"name\": \"Dewi Rahmawati, S.Tr.Tra\", \"role\": \"pengelola\", \"email\": \"pengelolaangkutan@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-05T02:07:14.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 2, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 5, \"nip\": \"19881102 201202 2 004\", \"name\": \"Dewi Rahmawati, S.Tr.Tra\", \"role\": \"pengelola\", \"email\": \"pengelolaangkutan@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 3, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-05T02:13:01.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 2, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-04 18:13:01', '2026-11-04 18:13:01', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(68, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:13:06', '2026-11-04 18:13:06', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(69, 5, 'request_created', NULL, 'Permintaan barang \"Rambu Stop (R1)\" (qty: 6) ke Divisi Lalu Lintas oleh Dewi Rahmawati, S.Tr.Tra', NULL, '{\"id\": 2, \"reason\": \"ya\", \"status\": \"Menunggu\", \"quantity\": \"6\", \"barang_id\": \"1\", \"created_at\": \"2026-11-05T02:14:59.000000Z\", \"updated_at\": \"2026-11-05T02:14:59.000000Z\", \"requester_id\": 5, \"request_number\": \"REQ-20261105-5258B\", \"to_division_id\": \"1\", \"from_division_id\": 2, \"to_division_name\": \"Lalu Lintas\", \"from_division_name\": \"Angkutan\"}', '::1', NULL, '2026-11-04 18:14:59', '2026-11-04 18:14:59', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(70, 5, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 18:15:04', '2026-11-04 18:15:04', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(71, 3, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:15:18', '2026-11-04 18:15:18', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(72, 6, 'user_updated', NULL, 'Data pengguna Administrator Utama (Admin Utama) diperbarui.', '{\"id\": 1, \"nip\": null, \"name\": \"Administrator Utama\", \"role\": \"admin\", \"email\": \"admin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 1, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 1, \"nip\": null, \"name\": \"Administrator Utama\", \"role\": \"admin_utama\", \"email\": \"admin@dishub.local\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 1, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-11-05T02:31:28.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": null, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-04 18:31:28', '2026-11-04 18:31:28', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(73, 3, 'request_approved', NULL, 'Permintaan #REQ-20261105-5258B disetujui; 6 unit \"Rambu Stop (R1)\" keluar dari Divisi Lalu Lintas dan menunggu diterima Divisi Angkutan.', '{\"status\": \"Menunggu\", \"stok_akhir\": 25}', '{\"status\": \"Disetujui\", \"stok_akhir\": 19}', '::1', NULL, '2026-11-04 18:32:39', '2026-11-04 18:32:39', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(74, 6, 'request_created', NULL, 'Permintaan barang \"Rambu Hati-Hati (W1)\" (qty: 1) ke Divisi Perparkiran oleh krisna', NULL, '{\"id\": 3, \"reason\": \"a\", \"status\": \"Menunggu\", \"quantity\": \"1\", \"barang_id\": \"4\", \"created_at\": \"2026-11-05T02:33:22.000000Z\", \"updated_at\": \"2026-11-05T02:33:22.000000Z\", \"requester_id\": 6, \"request_number\": \"REQ-20261105-80722\", \"to_division_id\": \"3\", \"from_division_id\": null, \"to_division_name\": \"Perparkiran\", \"from_division_name\": null}', '::1', NULL, '2026-11-04 18:33:22', '2026-11-04 18:33:22', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(75, 6, 'request_cancelled', NULL, 'Permintaan #REQ-20261105-80722 dibatalkan', NULL, NULL, '::1', NULL, '2026-11-04 18:33:38', '2026-11-04 18:33:38', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(76, 3, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 18:40:37', '2026-11-04 18:40:37', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(77, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:40:53', '2026-11-04 18:40:53', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(78, 5, 'request_received', NULL, 'Permintaan #REQ-20261105-5258B diterima oleh Divisi Angkutan dari Divisi Lalu Lintas.', '{\"status\": \"Disetujui\", \"stok_akhir\": 0}', '{\"status\": \"Selesai\", \"stok_akhir\": 6}', '::1', NULL, '2026-11-04 18:41:12', '2026-11-04 18:41:12', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(79, 6, 'barang_transferred', NULL, 'Barang \"Guard Rail Besi\" (qty: 2) dipindah dari Divisi Lalu Lintas ke Divisi Angkutan', '{\"stok_akhir\": 150, \"division_id\": 1, \"division_name\": \"Lalu Lintas\"}', '{\"stok_akhir\": 148, \"division_id\": \"2\", \"division_name\": \"Angkutan\"}', '::1', NULL, '2026-11-04 18:41:59', '2026-11-04 18:41:59', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(80, 5, 'request_created', NULL, 'Permintaan barang \"Manik Kaca (Glass Bead) Retroreflective\" (qty: 1) ke Divisi Lalu Lintas oleh Dewi Rahmawati, S.Tr.Tra', NULL, '{\"id\": 4, \"reason\": \"a\", \"status\": \"Menunggu\", \"quantity\": \"1\", \"barang_id\": \"11\", \"created_at\": \"2026-11-05T02:44:01.000000Z\", \"updated_at\": \"2026-11-05T02:44:01.000000Z\", \"requester_id\": 5, \"request_number\": \"REQ-20261105-19DFA\", \"to_division_id\": \"1\", \"from_division_id\": 2, \"to_division_name\": \"Lalu Lintas\", \"from_division_name\": \"Angkutan\"}', '::1', NULL, '2026-11-04 18:44:01', '2026-11-04 18:44:01', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(81, 6, 'barang_transferred', NULL, 'Barang \"Tiang Rambu Galvanis 3m\" (qty: 1) dipindah dari Divisi Lalu Lintas ke Divisi Angkutan', '{\"stok_akhir\": 14, \"division_id\": 1, \"division_name\": \"Lalu Lintas\"}', '{\"stok_akhir\": 13, \"division_id\": \"2\", \"division_name\": \"Angkutan\"}', '::1', NULL, '2026-11-04 18:44:46', '2026-11-04 18:44:46', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(82, 5, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 18:45:29', '2026-11-04 18:45:29', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(83, 12, 'register', NULL, 'Pendaftaran akun baru angkut pada Divisi Angkutan (Menunggu Persetujuan)', NULL, NULL, '::1', NULL, '2026-11-04 18:46:28', '2026-11-04 18:46:28', 'angkut', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(84, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 18:47:10', '2026-11-04 18:47:10', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(85, 5, 'account_approved', NULL, 'Akun pengguna angkut di Divisi Angkutan disetujui', NULL, NULL, '::1', NULL, '2026-11-04 18:47:18', '2026-11-04 18:47:18', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(86, 6, 'user_status_changed', NULL, 'Status akun pengguna angkut diubah menjadi pending', '{\"status\": \"approved\"}', '{\"status\": \"pending\"}', '::1', NULL, '2026-11-04 18:47:32', '2026-11-04 18:47:32', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(87, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:01:00', '2026-11-04 19:01:00', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(88, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:01:07', '2026-11-04 19:01:07', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(89, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:01:35', '2026-11-04 19:01:35', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(90, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:02:52', '2026-11-04 19:02:52', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(91, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:03:08', '2026-11-04 19:03:08', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(92, 5, 'user_status_changed', NULL, 'Akun pengguna angkut diubah menjadi aktif', '{\"is_active\": false}', '{\"is_active\": true}', '::1', NULL, '2026-11-04 19:03:31', '2026-11-04 19:03:31', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(93, 5, 'user_status_changed', NULL, 'Akun pengguna angkut diubah menjadi nonaktif', '{\"is_active\": true}', '{\"is_active\": false}', '::1', NULL, '2026-11-04 19:03:34', '2026-11-04 19:03:34', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(94, 5, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 19:14:07', '2026-11-04 19:14:07', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(95, 3, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:14:27', '2026-11-04 19:14:27', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(96, 3, 'request_approved', NULL, 'Permintaan #REQ-20261105-19DFA disetujui; 1 unit \"Manik Kaca (Glass Bead) Retroreflective\" keluar dari Divisi Lalu Lintas dan menunggu diterima Divisi Angkutan.', '{\"status\": \"Menunggu\", \"stok_akhir\": 8}', '{\"status\": \"Disetujui\", \"stok_akhir\": 7}', '::1', NULL, '2026-11-04 19:14:34', '2026-11-04 19:14:34', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas'),
(97, 3, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 19:14:46', '2026-11-04 19:14:46', 'Budi Santoso, S.T.', 'Pengelola Divisi Lalu Lintas', 'Lalu Lintas');
INSERT INTO `activity_logs` (`id`, `user_id`, `action_type`, `module`, `description`, `old_data`, `new_data`, `ip_address`, `user_agent`, `created_at`, `updated_at`, `user_name`, `role_name`, `division_name`) VALUES
(98, 5, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:14:56', '2026-11-04 19:14:56', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(99, 5, 'request_received', NULL, 'Permintaan #REQ-20261105-19DFA diterima oleh Divisi Angkutan dari Divisi Lalu Lintas.', '{\"status\": \"Disetujui\", \"stok_akhir\": 0}', '{\"status\": \"Selesai\", \"stok_akhir\": 1}', '::1', NULL, '2026-11-04 19:21:32', '2026-11-04 19:21:32', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(100, 5, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 19:22:02', '2026-11-04 19:22:02', 'Dewi Rahmawati, S.Tr.Tra', 'Pengelola Divisi Angkutan', 'Angkutan'),
(101, 11, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-04 19:22:28', '2026-11-04 19:22:28', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(102, 11, 'pemeliharaan_created', NULL, 'Pencatatan pemeliharaan untuk barang \"Guard Rail Besi\": asd', NULL, NULL, '::1', NULL, '2026-11-04 19:23:18', '2026-11-04 19:23:18', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(103, 11, 'pemeliharaan_updated', NULL, 'Pembaruan pemeliharaan untuk barang \"Guard Rail Besi\"', NULL, NULL, '::1', NULL, '2026-11-04 19:23:24', '2026-11-04 19:23:24', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(104, 11, 'pemeliharaan_created', NULL, 'Pencatatan pemeliharaan 1 unit barang \"Cat Marka Jalan Thermoplastic Putih\": kdsgk', NULL, NULL, '::1', NULL, '2026-11-04 19:36:47', '2026-11-04 19:36:47', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(105, 11, 'pemeliharaan_completed', NULL, '1 unit barang \"Cat Marka Jalan Thermoplastic Putih\" selesai diperbaiki dan dikembalikan ke gudang.', '{\"stok_akhir\": 35}', '{\"stok_akhir\": 36}', '::1', NULL, '2026-11-04 19:38:53', '2026-11-04 19:38:53', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(106, 11, 'pemeliharaan_created', NULL, 'Pencatatan pemeliharaan 1 unit barang \"lampu merah\": asd', NULL, NULL, '::1', NULL, '2026-11-04 19:39:50', '2026-11-04 19:39:50', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(107, 11, 'pemeliharaan_completed', NULL, '1 unit barang \"lampu merah\" selesai diperbaiki dan dikembalikan ke gudang.', '{\"stok_akhir\": 0}', '{\"stok_akhir\": 1}', '::1', NULL, '2026-11-04 19:39:57', '2026-11-04 19:39:57', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(108, 11, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-04 19:45:45', '2026-11-04 19:45:45', 'gudangangkutan', 'Petugas Gudang Divisi Angkutan', 'Angkutan'),
(109, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-29 20:51:32', '2026-11-29 20:51:32', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(110, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-29 21:29:42', '2026-11-29 21:29:42', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(111, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-29 21:40:54', '2026-11-29 21:40:54', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(112, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:10:29', '2026-11-30 00:10:29', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(113, 13, 'register', NULL, 'Pendaftaran akun baru tes akun pada Divisi Lalu Lintas (Menunggu Persetujuan)', NULL, NULL, '::1', NULL, '2026-11-30 00:11:21', '2026-11-30 00:11:21', 'tes akun', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(114, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:11:25', '2026-11-30 00:11:25', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(115, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:24:32', '2026-11-30 00:24:32', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(116, 4, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-30 00:24:41', '2026-11-30 00:24:41', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(117, 4, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-30 00:24:46', '2026-11-30 00:24:46', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(118, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:24:54', '2026-11-30 00:24:54', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(119, 6, 'user_updated', NULL, 'Data pengguna Muhammad Rizky (Petugas Gudang Divisi Lalu Lintas) diperbarui.', '{\"id\": 4, \"nip\": \"19920820 201503 1 002\", \"name\": \"Muhammad Rizky\", \"role\": \"petugas_gudang\", \"email\": \"lalin@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 4, \"is_active\": true, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-05T02:05:39.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 4, \"nip\": \"19920820 201503 1 002\", \"name\": \"Muhammad Rizky\", \"role\": \"petugas_gudang\", \"email\": \"lalin@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 4, \"is_active\": true, \"created_at\": \"2026-10-12T08:42:30.000000Z\", \"updated_at\": \"2026-11-30T08:25:27.000000Z\", \"approved_at\": \"2026-10-12T08:42:30.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-30 00:25:27', '2026-11-30 00:25:27', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(120, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:25:31', '2026-11-30 00:25:31', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(121, 4, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:25:37', '2026-11-30 00:25:37', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(122, 4, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:08', '2026-11-30 00:26:08', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(123, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:12', '2026-11-30 00:26:12', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(124, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:36', '2026-11-30 00:26:36', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(125, 2, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:42', '2026-11-30 00:26:42', 'H. Ahmad Syaukani, S.STP', 'Pimpinan Divisi Lalu Lintas', 'Lalu Lintas'),
(126, 2, 'login_failed', NULL, 'Percobaan login gagal (kata sandi salah)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:47', '2026-11-30 00:26:47', 'H. Ahmad Syaukani, S.STP', 'Pimpinan Divisi Lalu Lintas', 'Lalu Lintas'),
(127, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:26:50', '2026-11-30 00:26:50', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(128, 6, 'user_updated', NULL, 'Data pengguna H. Ahmad Syaukani, S.STP (Pimpinan Divisi Lalu Lintas) diperbarui.', '{\"id\": 2, \"nip\": \"19780512 200012 1 001\", \"name\": \"H. Ahmad Syaukani, S.STP\", \"role\": \"pimpinan\", \"email\": \"syaukani@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 2, \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-11-05T02:05:17.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '{\"id\": 2, \"nip\": \"19780512 200012 1 001\", \"name\": \"H. Ahmad Syaukani, S.STP\", \"role\": \"pimpinan\", \"email\": \"syaukani@gmail.com\", \"phone\": null, \"status\": \"approved\", \"address\": null, \"role_id\": 2, \"is_active\": true, \"created_at\": \"2026-10-12T08:42:29.000000Z\", \"updated_at\": \"2026-11-30T08:27:16.000000Z\", \"approved_at\": \"2026-10-12T08:42:29.000000Z\", \"approved_by\": null, \"division_id\": 1, \"rejected_at\": null, \"rejected_by\": null, \"profile_photo\": null, \"rejection_reason\": null, \"email_verified_at\": null}', '::1', NULL, '2026-11-30 00:27:16', '2026-11-30 00:27:16', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(129, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '::1', NULL, '2026-11-30 00:27:21', '2026-11-30 00:27:21', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(130, 2, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '::1', NULL, '2026-11-30 00:27:27', '2026-11-30 00:27:27', 'H. Ahmad Syaukani, S.STP', 'Pimpinan Divisi Lalu Lintas', 'Lalu Lintas'),
(131, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:01:56', '2026-12-14 21:01:56', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(132, 6, 'account_approved', NULL, 'Akun pengguna tes akun di Divisi Lalu Lintas disetujui', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:02:53', '2026-12-14 21:02:53', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(133, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:03:22', '2026-12-14 21:03:22', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(134, 4, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:03:33', '2026-12-14 21:03:33', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(135, 4, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:04:48', '2026-12-14 21:04:48', 'Muhammad Rizky', 'Petugas Gudang Divisi Lalu Lintas', 'Lalu Lintas'),
(136, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:24:20', '2026-12-14 21:24:20', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(137, 6, 'logout', NULL, 'Pengguna keluar dari sistem (Logout)', NULL, NULL, '127.0.0.1', NULL, '2026-12-14 21:24:25', '2026-12-14 21:24:25', 'krisna', 'Admin Utama', 'Global (Admin Utama)'),
(138, 6, 'login', NULL, 'Pengguna berhasil masuk ke sistem (Login)', NULL, NULL, '127.0.0.1', NULL, '2026-12-15 01:48:41', '2026-12-15 01:48:41', 'krisna', 'Admin Utama', 'Global (Admin Utama)');

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint UNSIGNED NOT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `kode_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `satuan_id` bigint UNSIGNED NOT NULL,
  `merek` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_beli` decimal(15,2) NOT NULL DEFAULT '0.00',
  `stok_minimum` int NOT NULL DEFAULT '0',
  `lead_time_days` int NOT NULL DEFAULT '7',
  `safety_stock` int NOT NULL DEFAULT '0',
  `stok_akhir` int NOT NULL DEFAULT '0',
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat','Hilang') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `status` enum('Di Gudang','Terpasang','Dalam Perbaikan','Dihapuskan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Di Gudang',
  `tanggal_expired` date DEFAULT NULL,
  `lokasi_gudang_id` bigint UNSIGNED DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `division_id`, `kode_barang`, `barcode`, `nama_barang`, `kategori_id`, `satuan_id`, `merek`, `harga_beli`, `stok_minimum`, `lead_time_days`, `safety_stock`, `stok_akhir`, `kondisi`, `status`, `tanggal_expired`, `lokasi_gudang_id`, `foto`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'RLL-001', NULL, 'Rambu Stop (R1)', 1, 4, 'Korindo', 350000.00, 5, 7, 0, 19, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-11-04 18:32:39'),
(2, 2, 'RLL-002', NULL, 'Rambu Dilarang Parkir (R8)', 1, 4, 'Korindo', 275000.00, 5, 7, 0, 18, 'Baik', 'Di Gudang', NULL, 3, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 16:51:11'),
(3, 4, 'RLL-003', NULL, 'Rambu Batas Kecepatan 40km/h', 1, 4, 'Elnusa', 300000.00, 5, 7, 0, 12, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 18:56:13'),
(4, 3, 'RLL-004', NULL, 'Rambu Hati-Hati (W1)', 1, 4, 'Elnusa', 290000.00, 3, 7, 0, 2, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 18:56:36'),
(5, 3, 'TL-001', NULL, 'Traffic Light LED 3 Aspek', 2, 2, 'Siemens', 15000000.00, 2, 7, 0, 5, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 18:56:52'),
(6, 3, 'TL-002', NULL, 'Traffic Light LED 4 Aspek', 2, 2, 'Siemens', 18500000.00, 1, 7, 0, 3, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 18:57:36'),
(7, 2, 'TL-003', NULL, 'Controller Traffic Light', 2, 1, 'Aldridge', 8000000.00, 2, 7, 0, 4, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 18:57:52'),
(8, 2, 'TL-004', NULL, 'Traffic Light Rusak (Perbaikan)', 2, 2, 'Siemens', 15000000.00, 1, 7, 0, 1, 'Rusak Ringan', 'Dalam Perbaikan', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 19:22:51'),
(9, 2, 'MJ-001', NULL, 'Cat Marka Jalan Thermoplastic Putih', 3, 7, 'Propan', 850000.00, 10, 7, 0, 35, 'Baik', 'Di Gudang', '2027-06-01', 3, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-11-04 19:43:47'),
(10, 1, 'MJ-002', NULL, 'Cat Marka Jalan Thermoplastic Kuning', 3, 7, 'Propan', 870000.00, 10, 7, 0, 20, 'Baik', 'Di Gudang', '2027-06-01', 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(11, 1, 'MJ-003', NULL, 'Manik Kaca (Glass Bead) Retroreflective', 3, 7, 'Potters', 420000.00, 5, 7, 0, 7, 'Baik', 'Di Gudang', '2026-12-31', 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-11-04 19:14:34'),
(12, 1, 'PJ-001', NULL, 'Guard Rail Besi', 4, 5, 'Krakatau Steel', 250000.00, 20, 7, 0, 148, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-11-04 18:41:59'),
(13, 1, 'PJ-002', NULL, 'Paku Macan Jalan', 4, 7, 'Lokal', 125000.00, 5, 7, 0, 30, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(14, 1, 'PJ-003', NULL, 'Cermin Tikungan 600mm', 4, 4, 'Lokal', 450000.00, 3, 7, 0, 7, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(15, 1, 'PJ-004', NULL, 'Lampu PJU LED 50 Watt', 4, 1, 'Philips', 750000.00, 5, 7, 0, 4, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(16, 1, 'CCTV-001', NULL, 'Kamera CCTV Outdoor 2MP', 5, 1, 'Hikvision', 1200000.00, 2, 7, 0, 8, 'Baik', 'Di Gudang', NULL, 3, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(17, 1, 'CCTV-002', NULL, 'Kamera CCTV PTZ 4MP', 5, 1, 'Dahua', 3500000.00, 1, 7, 0, 3, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(18, 1, 'CCTV-003', NULL, 'DVR 16 Channel', 5, 1, 'Hikvision', 2200000.00, 1, 7, 0, 2, 'Baik', 'Di Gudang', NULL, 3, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(19, 1, 'DEL-001', NULL, 'Delineator Plastik Fleksibel', 7, 4, 'Lokal', 85000.00, 20, 7, 0, 75, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(20, 1, 'DEL-002', NULL, 'Water Barrier Plastik 800mm', 7, 4, 'Lokal', 200000.00, 10, 7, 0, 1, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(21, 1, 'RP-001', NULL, 'Rambu Petunjuk Jalan Besi', 6, 4, 'Korindo', 500000.00, 3, 7, 0, 9, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(22, 1, 'RP-002', NULL, 'Tiang Rambu Galvanis 3m', 6, 4, 'Lokal', 350000.00, 5, 7, 0, 13, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-10-12 00:42:30', '2026-11-04 18:44:46'),
(23, 4, 'BRG-2026-0023', NULL, 'marka jalan pendek', 3, 1, 'sony', 200000.00, 2, 7, 0, 4, 'Baik', 'Di Gudang', NULL, 1, NULL, 'abc', '2026-10-12 16:48:05', '2026-10-12 21:59:59'),
(24, 1, 'BRG-2026-0023', NULL, 'marka jalan pendek', 3, 1, 'sony', 200000.00, 2, 7, 0, 2, 'Baik', 'Di Gudang', NULL, 1, NULL, 'abc', '2026-10-12 21:59:59', '2026-10-16 03:43:07'),
(25, 2, 'RLL-001', NULL, 'Rambu Stop (R1)', 1, 4, 'Korindo', 350000.00, 5, 7, 0, 6, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-11-04 18:41:12', '2026-11-04 18:41:12'),
(26, 2, 'PJ-001', NULL, 'Guard Rail Besi', 4, 5, 'Krakatau Steel', 250000.00, 20, 7, 0, 2, 'Baik', 'Dalam Perbaikan', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-11-04 18:41:59', '2026-11-04 19:23:18'),
(27, 2, 'RP-002', NULL, 'Tiang Rambu Galvanis 3m', 6, 4, 'Lokal', 350000.00, 5, 7, 0, 1, 'Baik', 'Di Gudang', NULL, 1, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-11-04 18:44:46', '2026-11-04 18:44:46'),
(28, 2, 'MJ-003', NULL, 'Manik Kaca (Glass Bead) Retroreflective', 3, 7, 'Potters', 420000.00, 5, 7, 0, 1, 'Baik', 'Di Gudang', NULL, 2, NULL, 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin', '2026-11-04 19:21:32', '2026-11-04 19:21:32'),
(29, 2, 'BRG-EXT-Z7KVAOALSP', NULL, 'lampu merah', 2, 1, NULL, 0.00, 0, 7, 0, 1, 'Baik', 'Di Gudang', NULL, NULL, NULL, 'Aset dari luar yang dicatat melalui pemeliharaan.', '2026-11-04 19:39:50', '2026-11-04 19:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `barang_requests`
--

CREATE TABLE `barang_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `request_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_division_id` bigint UNSIGNED DEFAULT NULL,
  `to_division_id` bigint UNSIGNED DEFAULT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `target_barang_id` bigint UNSIGNED DEFAULT NULL,
  `quantity` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak','Dibatalkan','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `requester_id` bigint UNSIGNED DEFAULT NULL,
  `responder_id` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `from_division_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_division_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_requests`
--

INSERT INTO `barang_requests` (`id`, `request_number`, `from_division_id`, `to_division_id`, `barang_id`, `target_barang_id`, `quantity`, `reason`, `status`, `requester_id`, `responder_id`, `rejection_reason`, `responded_at`, `created_at`, `updated_at`, `from_division_name`, `to_division_name`, `received_at`) VALUES
(1, 'REQ-20261013-271F4', 1, 4, 23, 24, 1, 'ya', 'Selesai', 3, 9, NULL, '2026-10-12 21:59:59', '2026-10-12 21:59:23', '2026-10-16 03:43:07', 'Lalu Lintas', 'Terminal', '2026-10-16 03:43:07'),
(2, 'REQ-20261105-5258B', 2, 1, 1, 25, 6, 'ya', 'Selesai', 5, 3, NULL, '2026-11-04 18:32:39', '2026-11-04 18:14:59', '2026-11-04 18:41:12', 'Angkutan', 'Lalu Lintas', '2026-11-04 18:41:12'),
(3, 'REQ-20261105-80722', NULL, 3, 4, NULL, 1, 'a', 'Dibatalkan', 6, NULL, NULL, NULL, '2026-11-04 18:33:22', '2026-11-04 18:33:38', NULL, 'Perparkiran', NULL),
(4, 'REQ-20261105-19DFA', 2, 1, 11, 28, 1, 'a', 'Selesai', 5, 3, NULL, '2026-11-04 19:14:34', '2026-11-04 18:44:01', '2026-11-04 19:21:32', 'Angkutan', 'Lalu Lintas', '2026-11-04 19:21:32');

-- --------------------------------------------------------

--
-- Table structure for table `barang_transfers`
--

CREATE TABLE `barang_transfers` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `from_division_id` bigint UNSIGNED DEFAULT NULL,
  `to_division_id` bigint UNSIGNED DEFAULT NULL,
  `quantity` int NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `from_division_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_division_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_transfers`
--

INSERT INTO `barang_transfers` (`id`, `barang_id`, `from_division_id`, `to_division_id`, `quantity`, `user_id`, `notes`, `created_at`, `updated_at`, `from_division_name`, `to_division_name`) VALUES
(1, 12, 1, 2, 2, 6, NULL, '2026-11-04 18:41:59', '2026-11-04 18:41:59', 'Lalu Lintas', 'Angkutan'),
(2, 22, 1, 2, 1, 6, NULL, '2026-11-04 18:44:46', '2026-11-04 18:44:46', 'Lalu Lintas', 'Angkutan');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-roster:project:v3:fc5e6d11119d64dc570934141690534a', 'O:26:\"Laravel\\Roster\\ProjectScan\":8:{s:8:\"basePath\";s:30:\"C:\\laragon\\www\\magang\\skripsi\\\";s:3:\"php\";O:35:\"Laravel\\Roster\\Ecosystems\\Ecosystem\":2:{s:9:\"\0*\0byName\";a:127:{s:23:\"barryvdh/laravel-dompdf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"barryvdh/laravel-dompdf\";s:10:\"\0*\0version\";s:5:\"3.1.2\";s:9:\"\0*\0source\";E:43:\"Laravel\\Roster\\Enums\\PackageSource:Composer\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.1\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\barryvdh\\laravel-dompdf\";}s:10:\"brick/math\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"brick/math\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\brick\\math\";}s:31:\"carbonphp/carbon-doctrine-types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"carbonphp/carbon-doctrine-types\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\carbonphp\\carbon-doctrine-types\";}s:13:\"composer/pcre\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"composer/pcre\";s:10:\"\0*\0version\";s:5:\"3.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\composer\\pcre\";}s:15:\"composer/semver\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"composer/semver\";s:10:\"\0*\0version\";s:5:\"3.4.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\composer\\semver\";}s:23:\"dflydev/dot-access-data\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"dflydev/dot-access-data\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\dflydev\\dot-access-data\";}s:18:\"doctrine/inflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"doctrine/inflector\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\doctrine\\inflector\";}s:14:\"doctrine/lexer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"doctrine/lexer\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\doctrine\\lexer\";}s:13:\"dompdf/dompdf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"dompdf/dompdf\";s:10:\"\0*\0version\";s:5:\"3.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\dompdf\\dompdf\";}s:19:\"dompdf/php-font-lib\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"dompdf/php-font-lib\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\dompdf\\php-font-lib\";}s:18:\"dompdf/php-svg-lib\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"dompdf/php-svg-lib\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\dompdf\\php-svg-lib\";}s:29:\"dragonmantank/cron-expression\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"dragonmantank/cron-expression\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\dragonmantank\\cron-expression\";}s:23:\"egulias/email-validator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"egulias/email-validator\";s:10:\"\0*\0version\";s:5:\"4.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\egulias\\email-validator\";}s:18:\"fruitcake/php-cors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"fruitcake/php-cors\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\fruitcake\\php-cors\";}s:27:\"graham-campbell/result-type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"graham-campbell/result-type\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\graham-campbell\\result-type\";}s:17:\"guzzlehttp/guzzle\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"guzzlehttp/guzzle\";s:10:\"\0*\0version\";s:5:\"8.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\guzzlehttp\\guzzle\";}s:19:\"guzzlehttp/promises\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"guzzlehttp/promises\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\guzzlehttp\\promises\";}s:15:\"guzzlehttp/psr7\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"guzzlehttp/psr7\";s:10:\"\0*\0version\";s:5:\"3.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\guzzlehttp\\psr7\";}s:23:\"guzzlehttp/uri-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"guzzlehttp/uri-template\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\guzzlehttp\\uri-template\";}s:17:\"laravel/framework\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"laravel/framework\";s:10:\"\0*\0version\";s:7:\"13.33.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^13.17\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\framework\";}s:15:\"laravel/prompts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"laravel/prompts\";s:10:\"\0*\0version\";s:6:\"0.3.24\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\prompts\";}s:28:\"laravel/serializable-closure\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"laravel/serializable-closure\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\serializable-closure\";}s:14:\"laravel/tinker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/tinker\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.0\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\tinker\";}s:17:\"league/commonmark\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"league/commonmark\";s:10:\"\0*\0version\";s:6:\"2.10.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\commonmark\";}s:13:\"league/config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"league/config\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\config\";}s:16:\"league/flysystem\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"league/flysystem\";s:10:\"\0*\0version\";s:6:\"3.36.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\flysystem\";}s:22:\"league/flysystem-local\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"league/flysystem-local\";s:10:\"\0*\0version\";s:6:\"3.35.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\flysystem-local\";}s:26:\"league/mime-type-detection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"league/mime-type-detection\";s:10:\"\0*\0version\";s:6:\"1.17.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\mime-type-detection\";}s:10:\"league/uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"league/uri\";s:10:\"\0*\0version\";s:5:\"7.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\uri\";}s:21:\"league/uri-interfaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"league/uri-interfaces\";s:10:\"\0*\0version\";s:5:\"7.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\league\\uri-interfaces\";}s:17:\"maatwebsite/excel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"maatwebsite/excel\";s:10:\"\0*\0version\";s:5:\"4.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^4.0\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\maatwebsite\\excel\";}s:23:\"maennchen/zipstream-php\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"maennchen/zipstream-php\";s:10:\"\0*\0version\";s:5:\"3.2.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\maennchen\\zipstream-php\";}s:17:\"markbaker/complex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"markbaker/complex\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\markbaker\\complex\";}s:16:\"markbaker/matrix\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"markbaker/matrix\";s:10:\"\0*\0version\";s:5:\"3.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\markbaker\\matrix\";}s:17:\"masterminds/html5\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"masterminds/html5\";s:10:\"\0*\0version\";s:6:\"2.11.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\masterminds\\html5\";}s:15:\"monolog/monolog\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"monolog/monolog\";s:10:\"\0*\0version\";s:6:\"3.12.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\monolog\\monolog\";}s:13:\"nesbot/carbon\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"nesbot/carbon\";s:10:\"\0*\0version\";s:6:\"3.14.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nesbot\\carbon\";}s:12:\"nette/schema\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"nette/schema\";s:10:\"\0*\0version\";s:5:\"1.3.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nette\\schema\";}s:11:\"nette/utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"nette/utils\";s:10:\"\0*\0version\";s:5:\"4.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nette\\utils\";}s:16:\"nikic/php-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"nikic/php-parser\";s:10:\"\0*\0version\";s:5:\"5.9.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nikic\\php-parser\";}s:19:\"nunomaduro/termwind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"nunomaduro/termwind\";s:10:\"\0*\0version\";s:5:\"2.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nunomaduro\\termwind\";}s:24:\"phpoffice/phpspreadsheet\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"phpoffice/phpspreadsheet\";s:10:\"\0*\0version\";s:6:\"5.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpoffice\\phpspreadsheet\";}s:19:\"phpoption/phpoption\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpoption/phpoption\";s:10:\"\0*\0version\";s:6:\"1.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpoption\\phpoption\";}s:9:\"psr/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psr/clock\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\clock\";}s:13:\"psr/container\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"psr/container\";s:10:\"\0*\0version\";s:5:\"2.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\container\";}s:20:\"psr/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"psr/event-dispatcher\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\event-dispatcher\";}s:15:\"psr/http-client\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"psr/http-client\";s:10:\"\0*\0version\";s:5:\"1.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\http-client\";}s:16:\"psr/http-factory\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-factory\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\http-factory\";}s:16:\"psr/http-message\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-message\";s:10:\"\0*\0version\";s:3:\"2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\http-message\";}s:7:\"psr/log\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"psr/log\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:44:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\log\";}s:16:\"psr/simple-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/simple-cache\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psr\\simple-cache\";}s:9:\"psy/psysh\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psy/psysh\";s:10:\"\0*\0version\";s:7:\"0.12.24\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\psy\\psysh\";}s:17:\"ramsey/collection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"ramsey/collection\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\ramsey\\collection\";}s:11:\"ramsey/uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ramsey/uuid\";s:10:\"\0*\0version\";s:5:\"4.9.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\ramsey\\uuid\";}s:25:\"sabberworm/php-css-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"sabberworm/php-css-parser\";s:10:\"\0*\0version\";s:5:\"9.5.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sabberworm\\php-css-parser\";}s:13:\"symfony/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"symfony/clock\";s:10:\"\0*\0version\";s:5:\"8.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\clock\";}s:15:\"symfony/console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/console\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\console\";}s:20:\"symfony/css-selector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"symfony/css-selector\";s:10:\"\0*\0version\";s:5:\"8.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\css-selector\";}s:29:\"symfony/deprecation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/deprecation-contracts\";s:10:\"\0*\0version\";s:5:\"3.7.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\deprecation-contracts\";}s:21:\"symfony/error-handler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/error-handler\";s:10:\"\0*\0version\";s:5:\"8.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\error-handler\";}s:24:\"symfony/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"symfony/event-dispatcher\";s:10:\"\0*\0version\";s:5:\"8.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\event-dispatcher\";}s:34:\"symfony/event-dispatcher-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"symfony/event-dispatcher-contracts\";s:10:\"\0*\0version\";s:5:\"3.7.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\event-dispatcher-contracts\";}s:14:\"symfony/finder\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/finder\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\finder\";}s:23:\"symfony/http-foundation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"symfony/http-foundation\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\http-foundation\";}s:19:\"symfony/http-kernel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/http-kernel\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\http-kernel\";}s:14:\"symfony/mailer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/mailer\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\mailer\";}s:12:\"symfony/mime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/mime\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\mime\";}s:22:\"symfony/polyfill-ctype\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-ctype\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-ctype\";}s:30:\"symfony/polyfill-intl-grapheme\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"symfony/polyfill-intl-grapheme\";s:10:\"\0*\0version\";s:6:\"1.41.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-intl-grapheme\";}s:25:\"symfony/polyfill-intl-idn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-intl-idn\";s:10:\"\0*\0version\";s:6:\"1.42.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-intl-idn\";}s:32:\"symfony/polyfill-intl-normalizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"symfony/polyfill-intl-normalizer\";s:10:\"\0*\0version\";s:6:\"1.42.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-intl-normalizer\";}s:25:\"symfony/polyfill-mbstring\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-mbstring\";s:10:\"\0*\0version\";s:6:\"1.38.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-mbstring\";}s:22:\"symfony/polyfill-php80\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php80\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-php80\";}s:22:\"symfony/polyfill-php82\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php82\";s:10:\"\0*\0version\";s:6:\"1.38.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-php82\";}s:22:\"symfony/polyfill-php84\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php84\";s:10:\"\0*\0version\";s:6:\"1.38.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-php84\";}s:22:\"symfony/polyfill-php85\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php85\";s:10:\"\0*\0version\";s:6:\"1.41.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-php85\";}s:22:\"symfony/polyfill-php86\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php86\";s:10:\"\0*\0version\";s:6:\"1.41.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-php86\";}s:21:\"symfony/polyfill-uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-uuid\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\polyfill-uuid\";}s:15:\"symfony/process\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/process\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\process\";}s:15:\"symfony/routing\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/routing\";s:10:\"\0*\0version\";s:5:\"8.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\routing\";}s:25:\"symfony/service-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/service-contracts\";s:10:\"\0*\0version\";s:5:\"3.7.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\service-contracts\";}s:14:\"symfony/string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/string\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\string\";}s:19:\"symfony/translation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/translation\";s:10:\"\0*\0version\";s:5:\"8.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\translation\";}s:29:\"symfony/translation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/translation-contracts\";s:10:\"\0*\0version\";s:5:\"3.7.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\translation-contracts\";}s:11:\"symfony/uid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"symfony/uid\";s:10:\"\0*\0version\";s:5:\"8.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\uid\";}s:18:\"symfony/var-dumper\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"symfony/var-dumper\";s:10:\"\0*\0version\";s:5:\"8.1.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\var-dumper\";}s:33:\"tijsverkoyen/css-to-inline-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"tijsverkoyen/css-to-inline-styles\";s:10:\"\0*\0version\";s:5:\"2.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\tijsverkoyen\\css-to-inline-styles\";}s:16:\"vlucas/phpdotenv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"vlucas/phpdotenv\";s:10:\"\0*\0version\";s:5:\"5.7.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\vlucas\\phpdotenv\";}s:19:\"voku/portable-ascii\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"voku/portable-ascii\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\voku\\portable-ascii\";}s:14:\"fakerphp/faker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"fakerphp/faker\";s:10:\"\0*\0version\";s:6:\"1.24.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.23\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\fakerphp\\faker\";}s:11:\"filp/whoops\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"filp/whoops\";s:10:\"\0*\0version\";s:6:\"2.18.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\filp\\whoops\";}s:21:\"hamcrest/hamcrest-php\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"hamcrest/hamcrest-php\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\hamcrest\\hamcrest-php\";}s:22:\"laravel/agent-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"laravel/agent-detector\";s:10:\"\0*\0version\";s:5:\"2.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\agent-detector\";}s:13:\"laravel/boost\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"laravel/boost\";s:10:\"\0*\0version\";s:5:\"2.9.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^2.9\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\boost\";}s:14:\"laravel/breeze\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/breeze\";s:10:\"\0*\0version\";s:5:\"2.4.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^2.4\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\breeze\";}s:11:\"laravel/mcp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/mcp\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\mcp\";}s:12:\"laravel/pail\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pail\";s:10:\"\0*\0version\";s:5:\"1.2.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.2.5\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\pail\";}s:11:\"laravel/pao\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/pao\";s:10:\"\0*\0version\";s:5:\"1.1.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.0.6\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\pao\";}s:12:\"laravel/pint\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pint\";s:10:\"\0*\0version\";s:6:\"1.32.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.27\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\pint\";}s:14:\"laravel/roster\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/roster\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\laravel\\roster\";}s:15:\"mockery/mockery\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"mockery/mockery\";s:10:\"\0*\0version\";s:6:\"1.6.15\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^1.6\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\mockery\\mockery\";}s:17:\"myclabs/deep-copy\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"myclabs/deep-copy\";s:10:\"\0*\0version\";s:6:\"1.14.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\myclabs\\deep-copy\";}s:20:\"nunomaduro/collision\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"nunomaduro/collision\";s:10:\"\0*\0version\";s:5:\"8.9.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^8.6\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\nunomaduro\\collision\";}s:16:\"phar-io/manifest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"phar-io/manifest\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phar-io\\manifest\";}s:15:\"phar-io/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phar-io/version\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phar-io\\version\";}s:25:\"phpunit/php-code-coverage\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-code-coverage\";s:10:\"\0*\0version\";s:6:\"12.5.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\php-code-coverage\";}s:25:\"phpunit/php-file-iterator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-file-iterator\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\php-file-iterator\";}s:19:\"phpunit/php-invoker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpunit/php-invoker\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\php-invoker\";}s:25:\"phpunit/php-text-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-text-template\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\php-text-template\";}s:17:\"phpunit/php-timer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"phpunit/php-timer\";s:10:\"\0*\0version\";s:5:\"8.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\php-timer\";}s:15:\"phpunit/phpunit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phpunit/phpunit\";s:10:\"\0*\0version\";s:7:\"12.5.35\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:8:\"^12.5.12\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\phpunit\\phpunit\";}s:20:\"sebastian/cli-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/cli-parser\";s:10:\"\0*\0version\";s:5:\"4.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\cli-parser\";}s:20:\"sebastian/comparator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/comparator\";s:10:\"\0*\0version\";s:5:\"7.1.8\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\comparator\";}s:20:\"sebastian/complexity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/complexity\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\complexity\";}s:14:\"sebastian/diff\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/diff\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\diff\";}s:21:\"sebastian/environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"sebastian/environment\";s:10:\"\0*\0version\";s:5:\"8.1.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\environment\";}s:18:\"sebastian/exporter\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"sebastian/exporter\";s:10:\"\0*\0version\";s:5:\"7.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\exporter\";}s:22:\"sebastian/global-state\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"sebastian/global-state\";s:10:\"\0*\0version\";s:5:\"8.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\global-state\";}s:23:\"sebastian/lines-of-code\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"sebastian/lines-of-code\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\lines-of-code\";}s:27:\"sebastian/object-enumerator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/object-enumerator\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\object-enumerator\";}s:26:\"sebastian/object-reflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"sebastian/object-reflector\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\object-reflector\";}s:27:\"sebastian/recursion-context\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/recursion-context\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\recursion-context\";}s:14:\"sebastian/type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/type\";s:10:\"\0*\0version\";s:5:\"6.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\type\";}s:17:\"sebastian/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"sebastian/version\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\sebastian\\version\";}s:28:\"staabm/side-effects-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"staabm/side-effects-detector\";s:10:\"\0*\0version\";s:5:\"1.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\staabm\\side-effects-detector\";}s:12:\"symfony/yaml\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/yaml\";s:10:\"\0*\0version\";s:5:\"8.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\symfony\\yaml\";}s:17:\"theseer/tokenizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"theseer/tokenizer\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\vendor\\theseer\\tokenizer\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:127:{i:0;r:5;i:1;r:13;i:2;r:21;i:3;r:29;i:4;r:37;i:5;r:45;i:6;r:53;i:7;r:61;i:8;r:69;i:9;r:77;i:10;r:85;i:11;r:93;i:12;r:101;i:13;r:109;i:14;r:117;i:15;r:125;i:16;r:133;i:17;r:141;i:18;r:149;i:19;r:157;i:20;r:165;i:21;r:173;i:22;r:181;i:23;r:189;i:24;r:197;i:25;r:205;i:26;r:213;i:27;r:221;i:28;r:229;i:29;r:237;i:30;r:245;i:31;r:253;i:32;r:261;i:33;r:269;i:34;r:277;i:35;r:285;i:36;r:293;i:37;r:301;i:38;r:309;i:39;r:317;i:40;r:325;i:41;r:333;i:42;r:341;i:43;r:349;i:44;r:357;i:45;r:365;i:46;r:373;i:47;r:381;i:48;r:389;i:49;r:397;i:50;r:405;i:51;r:413;i:52;r:421;i:53;r:429;i:54;r:437;i:55;r:445;i:56;r:453;i:57;r:461;i:58;r:469;i:59;r:477;i:60;r:485;i:61;r:493;i:62;r:501;i:63;r:509;i:64;r:517;i:65;r:525;i:66;r:533;i:67;r:541;i:68;r:549;i:69;r:557;i:70;r:565;i:71;r:573;i:72;r:581;i:73;r:589;i:74;r:597;i:75;r:605;i:76;r:613;i:77;r:621;i:78;r:629;i:79;r:637;i:80;r:645;i:81;r:653;i:82;r:661;i:83;r:669;i:84;r:677;i:85;r:685;i:86;r:693;i:87;r:701;i:88;r:709;i:89;r:717;i:90;r:725;i:91;r:733;i:92;r:741;i:93;r:749;i:94;r:757;i:95;r:765;i:96;r:773;i:97;r:781;i:98;r:789;i:99;r:797;i:100;r:805;i:101;r:813;i:102;r:821;i:103;r:829;i:104;r:837;i:105;r:845;i:106;r:853;i:107;r:861;i:108;r:869;i:109;r:877;i:110;r:885;i:111;r:893;i:112;r:901;i:113;r:909;i:114;r:917;i:115;r:925;i:116;r:933;i:117;r:941;i:118;r:949;i:119;r:957;i:120;r:965;i:121;r:973;i:122;r:981;i:123;r:989;i:124;r:997;i:125;r:1005;i:126;r:1013;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:2:\"js\";O:37:\"Laravel\\Roster\\Ecosystems\\JsEcosystem\":3:{s:9:\"\0*\0byName\";a:189:{s:24:\"@alcalzone/ansi-tokenize\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"@alcalzone/ansi-tokenize\";s:10:\"\0*\0version\";s:5:\"0.3.1\";s:9:\"\0*\0source\";E:38:\"Laravel\\Roster\\Enums\\PackageSource:Npm\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@alcalzone\\ansi-tokenize\";}s:18:\"@laravel/multiplex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@laravel/multiplex\";s:10:\"\0*\0version\";s:5:\"0.4.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.4.1\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@laravel\\multiplex\";}s:12:\"ansi-escapes\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"ansi-escapes\";s:10:\"\0*\0version\";s:5:\"7.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ansi-escapes\";}s:10:\"ansi-regex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"ansi-regex\";s:10:\"\0*\0version\";s:5:\"6.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ansi-regex\";}s:11:\"ansi-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ansi-styles\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ansi-styles\";}s:9:\"auto-bind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"auto-bind\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\auto-bind\";}s:5:\"chalk\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"chalk\";s:10:\"\0*\0version\";s:5:\"5.6.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\chalk\";}s:9:\"cli-boxes\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"cli-boxes\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\cli-boxes\";}s:10:\"cli-cursor\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"cli-cursor\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\cli-cursor\";}s:12:\"cli-truncate\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"cli-truncate\";s:10:\"\0*\0version\";s:5:\"6.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\cli-truncate\";}s:12:\"code-excerpt\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"code-excerpt\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\code-excerpt\";}s:9:\"commander\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"commander\";s:10:\"\0*\0version\";s:6:\"15.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\commander\";}s:17:\"convert-to-spaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"convert-to-spaces\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\convert-to-spaces\";}s:11:\"environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"environment\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\environment\";}s:10:\"es-toolkit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"es-toolkit\";s:10:\"\0*\0version\";s:6:\"1.52.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\es-toolkit\";}s:20:\"escape-string-regexp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"escape-string-regexp\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\escape-string-regexp\";}s:20:\"get-east-asian-width\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"get-east-asian-width\";s:10:\"\0*\0version\";s:5:\"1.7.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\get-east-asian-width\";}s:13:\"indent-string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"indent-string\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\indent-string\";}s:3:\"ink\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"ink\";s:10:\"\0*\0version\";s:5:\"7.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ink\";}s:23:\"is-fullwidth-code-point\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"is-fullwidth-code-point\";s:10:\"\0*\0version\";s:5:\"5.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-fullwidth-code-point\";}s:8:\"is-in-ci\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"is-in-ci\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-in-ci\";}s:8:\"mimic-fn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"mimic-fn\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\mimic-fn\";}s:7:\"onetime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"onetime\";s:10:\"\0*\0version\";s:5:\"5.1.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\onetime\";}s:13:\"patch-console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"patch-console\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\patch-console\";}s:5:\"react\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"react\";s:10:\"\0*\0version\";s:6:\"19.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\react\";}s:16:\"react-reconciler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"react-reconciler\";s:10:\"\0*\0version\";s:6:\"0.33.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\react-reconciler\";}s:14:\"restore-cursor\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"restore-cursor\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\restore-cursor\";}s:9:\"scheduler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"scheduler\";s:10:\"\0*\0version\";s:6:\"0.27.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\scheduler\";}s:11:\"signal-exit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"signal-exit\";s:10:\"\0*\0version\";s:5:\"3.0.7\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\signal-exit\";}s:10:\"slice-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"slice-ansi\";s:10:\"\0*\0version\";s:5:\"9.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\slice-ansi\";}s:11:\"stack-utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"stack-utils\";s:10:\"\0*\0version\";s:5:\"2.0.6\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\stack-utils\";}s:12:\"string-width\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"string-width\";s:10:\"\0*\0version\";s:5:\"8.2.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\string-width\";}s:10:\"strip-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"strip-ansi\";s:10:\"\0*\0version\";s:5:\"7.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\strip-ansi\";}s:10:\"tagged-tag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"tagged-tag\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tagged-tag\";}s:13:\"terminal-size\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"terminal-size\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\terminal-size\";}s:9:\"type-fest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"type-fest\";s:10:\"\0*\0version\";s:6:\"5.10.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\type-fest\";}s:11:\"widest-line\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"widest-line\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\widest-line\";}s:9:\"wrap-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"wrap-ansi\";s:10:\"\0*\0version\";s:6:\"10.0.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\wrap-ansi\";}s:2:\"ws\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:2:\"ws\";s:10:\"\0*\0version\";s:6:\"8.21.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ws\";}s:11:\"yoga-layout\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"yoga-layout\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\yoga-layout\";}s:16:\"@alloc/quick-lru\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@alloc/quick-lru\";s:10:\"\0*\0version\";s:5:\"5.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@alloc\\quick-lru\";}s:23:\"@jridgewell/gen-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"@jridgewell/gen-mapping\";s:10:\"\0*\0version\";s:6:\"0.3.13\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@jridgewell\\gen-mapping\";}s:21:\"@jridgewell/remapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"@jridgewell/remapping\";s:10:\"\0*\0version\";s:5:\"2.3.5\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@jridgewell\\remapping\";}s:23:\"@jridgewell/resolve-uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"@jridgewell/resolve-uri\";s:10:\"\0*\0version\";s:5:\"3.1.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@jridgewell\\resolve-uri\";}s:27:\"@jridgewell/sourcemap-codec\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"@jridgewell/sourcemap-codec\";s:10:\"\0*\0version\";s:5:\"1.6.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@jridgewell\\sourcemap-codec\";}s:25:\"@jridgewell/trace-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"@jridgewell/trace-mapping\";s:10:\"\0*\0version\";s:6:\"0.3.31\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@jridgewell\\trace-mapping\";}s:19:\"@nodelib/fs.scandir\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"@nodelib/fs.scandir\";s:10:\"\0*\0version\";s:5:\"2.1.5\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@nodelib\\fs.scandir\";}s:16:\"@nodelib/fs.stat\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@nodelib/fs.stat\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@nodelib\\fs.stat\";}s:16:\"@nodelib/fs.walk\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@nodelib/fs.walk\";s:10:\"\0*\0version\";s:5:\"1.2.8\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@nodelib\\fs.walk\";}s:18:\"@oxc-project/types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@oxc-project/types\";s:10:\"\0*\0version\";s:7:\"0.150.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@oxc-project\\types\";}s:34:\"@rolldown/binding-android-arm-eabi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-android-arm-eabi\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-android-arm-eabi\";}s:31:\"@rolldown/binding-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@rolldown/binding-android-arm64\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-android-arm64\";}s:30:\"@rolldown/binding-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@rolldown/binding-darwin-arm64\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-darwin-arm64\";}s:28:\"@rolldown/binding-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"@rolldown/binding-darwin-x64\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-darwin-x64\";}s:29:\"@rolldown/binding-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@rolldown/binding-freebsd-x64\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-freebsd-x64\";}s:37:\"@rolldown/binding-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:37:\"@rolldown/binding-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:80:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-arm-gnueabihf\";}s:33:\"@rolldown/binding-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-arm64-gnu\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-arm64-gnu\";}s:34:\"@rolldown/binding-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-linux-arm64-musl\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-arm64-musl\";}s:33:\"@rolldown/binding-linux-ppc64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-ppc64-gnu\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-ppc64-gnu\";}s:33:\"@rolldown/binding-linux-s390x-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-s390x-gnu\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-s390x-gnu\";}s:31:\"@rolldown/binding-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@rolldown/binding-linux-x64-gnu\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-x64-gnu\";}s:32:\"@rolldown/binding-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@rolldown/binding-linux-x64-musl\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-linux-x64-musl\";}s:35:\"@rolldown/binding-openharmony-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@rolldown/binding-openharmony-arm64\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-openharmony-arm64\";}s:34:\"@rolldown/binding-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-win32-arm64-msvc\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-win32-arm64-msvc\";}s:32:\"@rolldown/binding-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@rolldown/binding-win32-x64-msvc\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\binding-win32-x64-msvc\";}s:21:\"@rolldown/pluginutils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"@rolldown/pluginutils\";s:10:\"\0*\0version\";s:5:\"1.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@rolldown\\pluginutils\";}s:18:\"@tailwindcss/forms\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@tailwindcss/forms\";s:10:\"\0*\0version\";s:6:\"0.5.11\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.5.2\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\forms\";}s:17:\"@tailwindcss/node\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/node\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\node\";}s:18:\"@tailwindcss/oxide\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@tailwindcss/oxide\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide\";}s:32:\"@tailwindcss/oxide-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@tailwindcss/oxide-android-arm64\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-android-arm64\";}s:31:\"@tailwindcss/oxide-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@tailwindcss/oxide-darwin-arm64\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-darwin-arm64\";}s:29:\"@tailwindcss/oxide-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@tailwindcss/oxide-darwin-x64\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-darwin-x64\";}s:30:\"@tailwindcss/oxide-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@tailwindcss/oxide-freebsd-x64\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-freebsd-x64\";}s:38:\"@tailwindcss/oxide-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:38:\"@tailwindcss/oxide-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:81:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-linux-arm-gnueabihf\";}s:34:\"@tailwindcss/oxide-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@tailwindcss/oxide-linux-arm64-gnu\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-linux-arm64-gnu\";}s:35:\"@tailwindcss/oxide-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@tailwindcss/oxide-linux-arm64-musl\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-linux-arm64-musl\";}s:32:\"@tailwindcss/oxide-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@tailwindcss/oxide-linux-x64-gnu\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-linux-x64-gnu\";}s:33:\"@tailwindcss/oxide-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@tailwindcss/oxide-linux-x64-musl\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-linux-x64-musl\";}s:30:\"@tailwindcss/oxide-wasm32-wasi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@tailwindcss/oxide-wasm32-wasi\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-wasm32-wasi\";}s:35:\"@tailwindcss/oxide-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@tailwindcss/oxide-win32-arm64-msvc\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-win32-arm64-msvc\";}s:33:\"@tailwindcss/oxide-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@tailwindcss/oxide-win32-x64-msvc\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\oxide-win32-x64-msvc\";}s:17:\"@tailwindcss/vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/vite\";s:10:\"\0*\0version\";s:5:\"4.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@tailwindcss\\vite\";}s:15:\"@vue/reactivity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"@vue/reactivity\";s:10:\"\0*\0version\";s:6:\"3.5.43\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@vue\\reactivity\";}s:11:\"@vue/shared\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"@vue/shared\";s:10:\"\0*\0version\";s:6:\"3.5.43\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\@vue\\shared\";}s:8:\"alpinejs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"alpinejs\";s:10:\"\0*\0version\";s:6:\"3.17.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^3.4.2\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\alpinejs\";}s:11:\"any-promise\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"any-promise\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\any-promise\";}s:8:\"anymatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"anymatch\";s:10:\"\0*\0version\";s:5:\"3.1.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\anymatch\";}s:3:\"arg\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"arg\";s:10:\"\0*\0version\";s:5:\"5.0.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\arg\";}s:12:\"autoprefixer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"autoprefixer\";s:10:\"\0*\0version\";s:6:\"10.6.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.4.2\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\autoprefixer\";}s:24:\"baseline-browser-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"baseline-browser-mapping\";s:10:\"\0*\0version\";s:7:\"2.11.25\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\baseline-browser-mapping\";}s:17:\"binary-extensions\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"binary-extensions\";s:10:\"\0*\0version\";s:5:\"2.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\binary-extensions\";}s:6:\"braces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"braces\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\braces\";}s:12:\"browserslist\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"browserslist\";s:10:\"\0*\0version\";s:6:\"4.29.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\browserslist\";}s:13:\"camelcase-css\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"camelcase-css\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\camelcase-css\";}s:12:\"caniuse-lite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"caniuse-lite\";s:10:\"\0*\0version\";s:12:\"1.0.30001810\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\caniuse-lite\";}s:8:\"chokidar\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"chokidar\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\chokidar\";}s:5:\"cliui\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"cliui\";s:10:\"\0*\0version\";s:5:\"9.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\cliui\";}s:12:\"concurrently\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"concurrently\";s:10:\"\0*\0version\";s:6:\"10.0.5\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.0.3\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\concurrently\";}s:6:\"cssesc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"cssesc\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\cssesc\";}s:11:\"detect-libc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"detect-libc\";s:10:\"\0*\0version\";s:5:\"2.1.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\detect-libc\";}s:10:\"didyoumean\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"didyoumean\";s:10:\"\0*\0version\";s:5:\"1.2.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\didyoumean\";}s:3:\"dlv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"dlv\";s:10:\"\0*\0version\";s:5:\"1.1.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\dlv\";}s:20:\"electron-to-chromium\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"electron-to-chromium\";s:10:\"\0*\0version\";s:7:\"1.5.436\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\electron-to-chromium\";}s:11:\"emoji-regex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"emoji-regex\";s:10:\"\0*\0version\";s:6:\"10.6.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\emoji-regex\";}s:16:\"enhanced-resolve\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"enhanced-resolve\";s:10:\"\0*\0version\";s:6:\"5.25.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\enhanced-resolve\";}s:9:\"es-errors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"es-errors\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\es-errors\";}s:8:\"escalade\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"escalade\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\escalade\";}s:9:\"fast-glob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"fast-glob\";s:10:\"\0*\0version\";s:5:\"3.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fast-glob\";}s:5:\"fastq\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"fastq\";s:10:\"\0*\0version\";s:6:\"1.20.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fastq\";}s:10:\"fill-range\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"fill-range\";s:10:\"\0*\0version\";s:5:\"7.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fill-range\";}s:11:\"fraction.js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"fraction.js\";s:10:\"\0*\0version\";s:5:\"5.3.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fraction.js\";}s:8:\"fsevents\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"fsevents\";s:10:\"\0*\0version\";s:5:\"2.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fsevents\";}s:13:\"function-bind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"function-bind\";s:10:\"\0*\0version\";s:5:\"1.1.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\function-bind\";}s:15:\"get-caller-file\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"get-caller-file\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\get-caller-file\";}s:11:\"glob-parent\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"glob-parent\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\glob-parent\";}s:11:\"graceful-fs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"graceful-fs\";s:10:\"\0*\0version\";s:6:\"4.2.11\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\graceful-fs\";}s:6:\"hasown\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"hasown\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\hasown\";}s:14:\"is-binary-path\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"is-binary-path\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-binary-path\";}s:14:\"is-core-module\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"is-core-module\";s:10:\"\0*\0version\";s:6:\"2.17.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-core-module\";}s:10:\"is-extglob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"is-extglob\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-extglob\";}s:7:\"is-glob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"is-glob\";s:10:\"\0*\0version\";s:5:\"4.0.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-glob\";}s:9:\"is-number\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"is-number\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\is-number\";}s:4:\"jiti\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"jiti\";s:10:\"\0*\0version\";s:5:\"2.7.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\jiti\";}s:19:\"laravel-vite-plugin\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"laravel-vite-plugin\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.1\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\laravel-vite-plugin\";}s:12:\"lightningcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"lightningcss\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss\";}s:26:\"lightningcss-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"lightningcss-android-arm64\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-android-arm64\";}s:25:\"lightningcss-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"lightningcss-darwin-arm64\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-darwin-arm64\";}s:23:\"lightningcss-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"lightningcss-darwin-x64\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-darwin-x64\";}s:24:\"lightningcss-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"lightningcss-freebsd-x64\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-freebsd-x64\";}s:32:\"lightningcss-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"lightningcss-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-linux-arm-gnueabihf\";}s:28:\"lightningcss-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"lightningcss-linux-arm64-gnu\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-linux-arm64-gnu\";}s:29:\"lightningcss-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"lightningcss-linux-arm64-musl\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-linux-arm64-musl\";}s:26:\"lightningcss-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"lightningcss-linux-x64-gnu\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-linux-x64-gnu\";}s:27:\"lightningcss-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"lightningcss-linux-x64-musl\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-linux-x64-musl\";}s:29:\"lightningcss-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"lightningcss-win32-arm64-msvc\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-win32-arm64-msvc\";}s:27:\"lightningcss-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"lightningcss-win32-x64-msvc\";s:10:\"\0*\0version\";s:6:\"1.32.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lightningcss-win32-x64-msvc\";}s:9:\"lilconfig\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"lilconfig\";s:10:\"\0*\0version\";s:5:\"3.1.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lilconfig\";}s:17:\"lines-and-columns\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"lines-and-columns\";s:10:\"\0*\0version\";s:5:\"1.2.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\lines-and-columns\";}s:12:\"magic-string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"magic-string\";s:10:\"\0*\0version\";s:7:\"0.30.21\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\magic-string\";}s:6:\"merge2\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"merge2\";s:10:\"\0*\0version\";s:5:\"1.4.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\merge2\";}s:10:\"micromatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"micromatch\";s:10:\"\0*\0version\";s:5:\"4.0.8\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\micromatch\";}s:17:\"mini-svg-data-uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"mini-svg-data-uri\";s:10:\"\0*\0version\";s:5:\"1.4.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\mini-svg-data-uri\";}s:2:\"mz\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:2:\"mz\";s:10:\"\0*\0version\";s:5:\"2.7.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\mz\";}s:6:\"nanoid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"nanoid\";s:10:\"\0*\0version\";s:6:\"3.3.19\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\nanoid\";}s:13:\"node-releases\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"node-releases\";s:10:\"\0*\0version\";s:6:\"2.0.56\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\node-releases\";}s:14:\"normalize-path\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"normalize-path\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\normalize-path\";}s:13:\"object-assign\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"object-assign\";s:10:\"\0*\0version\";s:5:\"4.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\object-assign\";}s:11:\"object-hash\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"object-hash\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\object-hash\";}s:10:\"path-parse\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"path-parse\";s:10:\"\0*\0version\";s:5:\"1.0.7\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\path-parse\";}s:10:\"picocolors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"picocolors\";s:10:\"\0*\0version\";s:5:\"1.1.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\picocolors\";}s:9:\"picomatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"picomatch\";s:10:\"\0*\0version\";s:5:\"2.3.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\picomatch\";}s:7:\"pirates\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"pirates\";s:10:\"\0*\0version\";s:5:\"4.0.7\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\pirates\";}s:7:\"postcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"postcss\";s:10:\"\0*\0version\";s:6:\"8.5.28\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^8.4.31\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss\";}s:14:\"postcss-import\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"postcss-import\";s:10:\"\0*\0version\";s:6:\"15.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-import\";}s:10:\"postcss-js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"postcss-js\";s:10:\"\0*\0version\";s:5:\"4.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-js\";}s:19:\"postcss-load-config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"postcss-load-config\";s:10:\"\0*\0version\";s:5:\"6.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-load-config\";}s:14:\"postcss-nested\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"postcss-nested\";s:10:\"\0*\0version\";s:5:\"6.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-nested\";}s:23:\"postcss-selector-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"postcss-selector-parser\";s:10:\"\0*\0version\";s:5:\"6.1.4\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-selector-parser\";}s:20:\"postcss-value-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"postcss-value-parser\";s:10:\"\0*\0version\";s:5:\"4.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\postcss-value-parser\";}s:15:\"queue-microtask\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"queue-microtask\";s:10:\"\0*\0version\";s:5:\"1.2.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\queue-microtask\";}s:10:\"read-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"read-cache\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\read-cache\";}s:8:\"readdirp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"readdirp\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\readdirp\";}s:7:\"resolve\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"resolve\";s:10:\"\0*\0version\";s:7:\"1.22.12\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\resolve\";}s:7:\"reusify\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"reusify\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\reusify\";}s:8:\"rolldown\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"rolldown\";s:10:\"\0*\0version\";s:5:\"1.2.9\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\rolldown\";}s:12:\"run-parallel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"run-parallel\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\run-parallel\";}s:4:\"rxjs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"rxjs\";s:10:\"\0*\0version\";s:5:\"7.8.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\rxjs\";}s:11:\"shell-quote\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"shell-quote\";s:10:\"\0*\0version\";s:5:\"1.9.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\shell-quote\";}s:13:\"source-map-js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"source-map-js\";s:10:\"\0*\0version\";s:5:\"1.2.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\source-map-js\";}s:7:\"sucrase\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"sucrase\";s:10:\"\0*\0version\";s:6:\"3.35.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\sucrase\";}s:14:\"supports-color\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"supports-color\";s:10:\"\0*\0version\";s:6:\"10.2.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\supports-color\";}s:31:\"supports-preserve-symlinks-flag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"supports-preserve-symlinks-flag\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\supports-preserve-symlinks-flag\";}s:11:\"tailwindcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"tailwindcss\";s:10:\"\0*\0version\";s:6:\"3.4.19\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^3.1.0\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tailwindcss\";}s:7:\"tapable\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"tapable\";s:10:\"\0*\0version\";s:5:\"2.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tapable\";}s:7:\"thenify\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"thenify\";s:10:\"\0*\0version\";s:5:\"3.3.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\thenify\";}s:11:\"thenify-all\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"thenify-all\";s:10:\"\0*\0version\";s:5:\"1.6.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\thenify-all\";}s:10:\"tinyglobby\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"tinyglobby\";s:10:\"\0*\0version\";s:6:\"0.2.17\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tinyglobby\";}s:14:\"to-regex-range\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"to-regex-range\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\to-regex-range\";}s:9:\"tree-kill\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"tree-kill\";s:10:\"\0*\0version\";s:5:\"1.2.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tree-kill\";}s:20:\"ts-interface-checker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"ts-interface-checker\";s:10:\"\0*\0version\";s:6:\"0.1.13\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\ts-interface-checker\";}s:5:\"tslib\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"tslib\";s:10:\"\0*\0version\";s:5:\"2.8.1\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\tslib\";}s:22:\"update-browserslist-db\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"update-browserslist-db\";s:10:\"\0*\0version\";s:5:\"1.3.3\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\update-browserslist-db\";}s:14:\"util-deprecate\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"util-deprecate\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\util-deprecate\";}s:4:\"vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"vite\";s:10:\"\0*\0version\";s:5:\"8.3.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^8.0.0\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\vite\";}s:23:\"vite-plugin-full-reload\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"vite-plugin-full-reload\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\vite-plugin-full-reload\";}s:4:\"y18n\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"y18n\";s:10:\"\0*\0version\";s:5:\"5.0.8\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\y18n\";}s:5:\"yargs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"yargs\";s:10:\"\0*\0version\";s:6:\"18.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\yargs\";}s:12:\"yargs-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"yargs-parser\";s:10:\"\0*\0version\";s:6:\"22.0.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\yargs-parser\";}s:4:\"fdir\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"fdir\";s:10:\"\0*\0version\";s:5:\"6.5.0\";s:9:\"\0*\0source\";r:1156;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\laragon\\www\\magang\\skripsi\\node_modules\\fdir\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:189:{i:0;r:1153;i:1;r:1161;i:2;r:1169;i:3;r:1177;i:4;r:1185;i:5;r:1193;i:6;r:1201;i:7;r:1209;i:8;r:1217;i:9;r:1225;i:10;r:1233;i:11;r:1241;i:12;r:1249;i:13;r:1257;i:14;r:1265;i:15;r:1273;i:16;r:1281;i:17;r:1289;i:18;r:1297;i:19;r:1305;i:20;r:1313;i:21;r:1321;i:22;r:1329;i:23;r:1337;i:24;r:1345;i:25;r:1353;i:26;r:1361;i:27;r:1369;i:28;r:1377;i:29;r:1385;i:30;r:1393;i:31;r:1401;i:32;r:1409;i:33;r:1417;i:34;r:1425;i:35;r:1433;i:36;r:1441;i:37;r:1449;i:38;r:1457;i:39;r:1465;i:40;r:1473;i:41;r:1481;i:42;r:1489;i:43;r:1497;i:44;r:1505;i:45;r:1513;i:46;r:1521;i:47;r:1529;i:48;r:1537;i:49;r:1545;i:50;r:1553;i:51;r:1561;i:52;r:1569;i:53;r:1577;i:54;r:1585;i:55;r:1593;i:56;r:1601;i:57;r:1609;i:58;r:1617;i:59;r:1625;i:60;r:1633;i:61;r:1641;i:62;r:1649;i:63;r:1657;i:64;r:1665;i:65;r:1673;i:66;r:1681;i:67;r:1689;i:68;r:1697;i:69;r:1705;i:70;r:1713;i:71;r:1721;i:72;r:1729;i:73;r:1737;i:74;r:1745;i:75;r:1753;i:76;r:1761;i:77;r:1769;i:78;r:1777;i:79;r:1785;i:80;r:1793;i:81;r:1801;i:82;r:1809;i:83;r:1817;i:84;r:1825;i:85;r:1833;i:86;r:1841;i:87;r:1849;i:88;r:1857;i:89;r:1865;i:90;r:1873;i:91;r:1881;i:92;r:1889;i:93;r:1897;i:94;r:1905;i:95;r:1913;i:96;r:1921;i:97;r:1929;i:98;r:1937;i:99;r:1945;i:100;r:1953;i:101;r:1961;i:102;r:1969;i:103;r:1977;i:104;r:1985;i:105;r:1993;i:106;r:2001;i:107;r:2009;i:108;r:2017;i:109;r:2025;i:110;r:2033;i:111;r:2041;i:112;r:2049;i:113;r:2057;i:114;r:2065;i:115;r:2073;i:116;r:2081;i:117;r:2089;i:118;r:2097;i:119;r:2105;i:120;r:2113;i:121;r:2121;i:122;r:2129;i:123;r:2137;i:124;r:2145;i:125;r:2153;i:126;r:2161;i:127;r:2169;i:128;r:2177;i:129;r:2185;i:130;r:2193;i:131;r:2201;i:132;r:2209;i:133;r:2217;i:134;r:2225;i:135;r:2233;i:136;r:2241;i:137;r:2249;i:138;r:2257;i:139;r:2265;i:140;r:2273;i:141;r:2281;i:142;r:2289;i:143;r:2297;i:144;r:2305;i:145;r:2313;i:146;r:2321;i:147;r:2329;i:148;r:2337;i:149;r:2345;i:150;r:2353;i:151;r:2361;i:152;r:2369;i:153;r:2377;i:154;r:2385;i:155;r:2393;i:156;r:2401;i:157;r:2409;i:158;r:2417;i:159;r:2425;i:160;r:2433;i:161;r:2441;i:162;r:2449;i:163;r:2457;i:164;r:2465;i:165;r:2473;i:166;r:2481;i:167;r:2489;i:168;r:2497;i:169;r:2505;i:170;r:2513;i:171;r:2521;i:172;r:2529;i:173;r:2537;i:174;r:2545;i:175;r:2553;i:176;r:2561;i:177;r:2569;i:178;r:2577;i:179;r:2585;i:180;r:2593;i:181;r:2601;i:182;r:2609;i:183;r:2617;i:184;r:2625;i:185;r:2633;i:186;r:2641;i:187;r:2649;i:188;r:2657;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"\0*\0packageManager\";E:41:\"Laravel\\Roster\\Enums\\JsPackageManager:Npm\";}s:6:\"stacks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:1:{i:0;E:32:\"Laravel\\Roster\\Enums\\Stack:Blade\";}}s:21:\"browserTestFrameworks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:9:\"frontends\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:6:\"agents\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:2:{i:0;E:37:\"Laravel\\Roster\\Enums\\Agent:ClaudeCode\";i:1;E:32:\"Laravel\\Roster\\Enums\\Agent:Codex\";}}s:7:\"editors\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}}', 1797315280);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Lalu Lintas', 'LALIN', 'Bidang Lalu Lintas Jalan dan Perlengkapan Jalan', 1, '2026-10-12 00:42:29', '2026-10-12 20:44:46'),
(2, 'Angkutan', 'ANGKUTAN', 'Bidang Angkutan Darat dan Sungai', 1, '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(3, 'Perparkiran', 'PARKIR', 'Bidang Pengelolaan Perparkiran dan Retribusi', 1, '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(4, 'Terminal', 'TERMINAL', 'Bidang Pengelolaan Terminal dan UPTD', 1, '2026-10-12 00:42:29', '2026-10-12 00:42:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_barangs`
--

CREATE TABLE `kategori_barangs` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_barangs`
--

INSERT INTO `kategori_barangs` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Rambu Lalu Lintas', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(2, 'Traffic Light (APILL)', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(3, 'Marka Jalan', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(4, 'Perlengkapan Jalan', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(5, 'CCTV & Pengawasan', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(6, 'Rambu Petunjuk', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(7, 'Delineator', '2026-10-12 00:42:30', '2026-10-12 00:42:30');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_gudangs`
--

CREATE TABLE `lokasi_gudangs` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_gudang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_rak` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasi_gudangs`
--

INSERT INTO `lokasi_gudangs` (`id`, `nama_gudang`, `nama_rak`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Gudang Utama Dishub', 'Rak A', 'Gudang penyimpanan utama bidang lalu lintas', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(2, 'Gudang Utama Dishub', 'Rak B', 'Rak untuk peralatan elektronik', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(3, 'Gudang Cadangan', 'Rak C', 'Gudang cadangan untuk barang rusak', '2026-10-12 00:42:30', '2026-10-12 00:42:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_23_022854_create_kategori_barangs_table', 1),
(5, '2026_09_23_022855_create_satuans_table', 1),
(6, '2026_09_23_022856_create_suppliers_table', 1),
(7, '2026_09_23_022857_create_lokasi_gudangs_table', 1),
(8, '2026_09_23_022858_create_barangs_table', 1),
(9, '2026_09_23_022859_create_stok_masuks_table', 1),
(10, '2026_09_23_022900_create_stok_keluars_table', 1),
(11, '2026_09_23_022901_create_pemeliharaans_table', 1),
(12, '2026_09_24_025953_add_profile_fields_to_users_table', 2),
(13, '2026_10_01_000001_add_barcode_and_rop_fields_to_barangs_table', 3),
(14, '2026_10_01_000002_create_scan_logs_table', 3),
(15, '2026_10_01_000003_create_activity_logs_table', 3),
(16, '2026_10_05_150001_create_divisions_table', 4),
(17, '2026_10_05_150002_create_roles_and_permissions_tables', 4),
(18, '2026_10_05_150003_add_division_and_role_to_users_table', 4),
(19, '2026_10_05_150004_add_division_id_to_barangs_table', 4),
(20, '2026_10_05_150005_create_barang_transfers_table', 4),
(21, '2026_10_05_150006_create_barang_requests_table', 4),
(22, '2026_10_05_150007_create_activity_logs_table', 4),
(23, '2026_10_05_150008_create_notifications_table', 4),
(24, '2026_10_13_032804_assign_unassigned_barangs_to_lalin_division', 4),
(25, '2026_10_16_110843_preserve_inventory_history_when_deleting_divisions', 4),
(26, '2026_11_05_025137_add_is_active_to_users_table', 4),
(27, '2026_11_05_032920_add_repair_tracking_to_pemeliharaans_table', 4),
(28, '2026_12_15_025830_allow_activity_log_module_to_be_nullable', 5);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `division_id`, `title`, `message`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
(1, NULL, 4, 'Pendaftaran Akun Baru', 'Pengguna baru syahranil mendaftar di Divisi Terminal dan memerlukan persetujuan.', 'http://localhost/magang/pkl/public/admin/persetujuan', 0, '2026-10-12 16:28:14', '2026-10-12 16:28:14'),
(2, 8, NULL, 'Akun Anda Disetujui', 'Selamat! Akun Anda telah disetujui. Silakan login.', 'http://localhost/magang/pkl/public/login', 1, '2026-10-12 16:29:14', '2026-10-12 20:41:31'),
(3, NULL, 4, 'Permintaan Barang Masuk', 'Budi Santoso, S.T. dari Divisi Lalu Lintas meminta barang \"marka jalan pendek\" (qty: 1).', 'http://localhost/magang/pkl/public/permintaan', 0, '2026-10-12 21:59:23', '2026-10-12 21:59:23'),
(4, 3, NULL, 'Permintaan Barang Disetujui', 'Permintaan #REQ-20261013-271F4 untuk barang \"marka jalan pendek\" telah disetujui.', 'http://localhost/magang/pkl/public/permintaan/1', 1, '2026-10-12 21:59:59', '2026-10-12 22:05:07'),
(5, NULL, 4, 'Barang Telah Diterima', 'Permintaan #REQ-20261013-271F4 telah diterima oleh Divisi Lalu Lintas.', 'http://localhost/magang/pkl/public/permintaan/1', 0, '2026-10-16 03:43:07', '2026-10-16 03:43:07'),
(6, NULL, 1, 'Permintaan Barang Masuk', 'Dewi Rahmawati, S.Tr.Tra dari Divisi Angkutan meminta barang \"Rambu Stop (R1)\" (qty: 6).', 'http://localhost/magang/pkl/public/permintaan', 1, '2026-11-04 18:14:59', '2026-11-04 18:32:48'),
(7, 5, NULL, 'Permintaan Barang Disetujui', 'Permintaan #REQ-20261105-5258B untuk barang \"Rambu Stop (R1)\" telah disetujui. Barang menunggu konfirmasi penerimaan.', 'http://localhost/magang/pkl/public/permintaan/2', 1, '2026-11-04 18:32:39', '2026-11-04 18:32:55'),
(8, NULL, 3, 'Permintaan Barang Masuk', 'krisna dari Divisi  meminta barang \"Rambu Hati-Hati (W1)\" (qty: 1).', 'http://localhost/magang/pkl/public/permintaan', 0, '2026-11-04 18:33:22', '2026-11-04 18:33:22'),
(9, NULL, 1, 'Barang Telah Diterima', 'Permintaan #REQ-20261105-5258B telah diterima oleh Divisi Angkutan.', 'http://localhost/magang/pkl/public/permintaan/2', 1, '2026-11-04 18:41:12', '2026-11-04 19:14:41'),
(10, NULL, 1, 'Permintaan Barang Masuk', 'Dewi Rahmawati, S.Tr.Tra dari Divisi Angkutan meminta barang \"Manik Kaca (Glass Bead) Retroreflective\" (qty: 1).', 'http://localhost/magang/pkl/public/permintaan', 1, '2026-11-04 18:44:01', '2026-11-04 19:14:41'),
(11, NULL, 2, 'Pendaftaran Akun Baru', 'Pengguna baru angkut mendaftar di Divisi Angkutan dan memerlukan persetujuan.', 'http://localhost/magang/pkl/public/admin/persetujuan', 1, '2026-11-04 18:46:28', '2026-11-04 19:09:33'),
(12, 12, NULL, 'Akun Anda Disetujui', 'Selamat! Akun Anda telah disetujui. Silakan login untuk memulai.', 'http://localhost/magang/pkl/public/login', 1, '2026-11-04 18:47:18', '2026-11-04 19:04:09'),
(13, 5, NULL, 'Permintaan Barang Disetujui', 'Permintaan #REQ-20261105-19DFA untuk barang \"Manik Kaca (Glass Bead) Retroreflective\" telah disetujui. Barang menunggu konfirmasi penerimaan.', 'http://localhost/magang/pkl/public/permintaan/4', 1, '2026-11-04 19:14:34', '2026-11-04 19:21:45'),
(14, NULL, 1, 'Barang Telah Diterima', 'Permintaan #REQ-20261105-19DFA telah diterima oleh Divisi Angkutan.', 'http://localhost/magang/pkl/public/permintaan/4', 0, '2026-11-04 19:21:32', '2026-11-04 19:21:32'),
(15, NULL, 1, 'Pendaftaran Akun Baru', 'Pengguna baru tes akun mendaftar di Divisi Lalu Lintas dan memerlukan persetujuan.', 'http://localhost/magang/pkl/public/admin/persetujuan', 0, '2026-11-30 00:11:21', '2026-11-30 00:11:21'),
(16, 13, NULL, 'Akun Anda Disetujui', 'Selamat! Akun Anda telah disetujui. Silakan login untuk memulai.', 'http://localhost:8080/login', 0, '2026-12-14 21:02:53', '2026-12-14 21:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemeliharaans`
--

CREATE TABLE `pemeliharaans` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi_kerusakan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `biaya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sudah Diperbaiki',
  `repaired_at` timestamp NULL DEFAULT NULL,
  `petugas_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemeliharaans`
--

INSERT INTO `pemeliharaans` (`id`, `barang_id`, `tanggal`, `deskripsi_kerusakan`, `tindakan`, `biaya`, `jumlah`, `status`, `repaired_at`, `petugas_id`, `created_at`, `updated_at`) VALUES
(1, 26, '2026-11-05', 'asd', 'asd', 200000.00, 1, 'Sudah Diperbaiki', NULL, 11, '2026-11-04 19:23:18', '2026-11-04 19:23:18'),
(2, 9, '2026-11-05', 'kdsgk', 'sdmfngdgf', 100000.00, 1, 'Sudah Diperbaiki', '2026-11-04 19:38:53', 11, '2026-11-04 19:36:47', '2026-11-04 19:38:53'),
(3, 29, '2026-11-05', 'asd', 'asd', 100000.00, 1, 'Sudah Diperbaiki', '2026-11-04 19:39:57', 11, '2026-11-04 19:39:50', '2026-11-04 19:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Umum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `created_at`, `updated_at`) VALUES
(1, 'Lihat Barang', 'barang.view', 'Barang', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(2, 'Tambah Barang', 'barang.create', 'Barang', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(3, 'Ubah Barang', 'barang.edit', 'Barang', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(4, 'Hapus Barang', 'barang.delete', 'Barang', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(5, 'Transfer Barang Inter-Divisi', 'barang.transfer', 'Barang', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(6, 'Kelola Stok Masuk', 'stok.masuk', 'Transaksi', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(7, 'Kelola Stok Keluar', 'stok.keluar', 'Transaksi', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(8, 'Kelola Pemeliharaan', 'pemeliharaan.manage', 'Transaksi', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(9, 'Lihat Permintaan', 'request.view', 'Permintaan', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(10, 'Ajukan Permintaan', 'request.create', 'Permintaan', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(11, 'Proses Permintaan (Setuju/Tolak)', 'request.approve', 'Permintaan', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(12, 'Lihat Pengguna Divisi', 'user.view', 'Pengguna', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(13, 'Kelola Pengguna Divisi', 'user.manage', 'Pengguna', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(14, 'Kelola Semua Pengguna (Admin)', 'user.admin_manage', 'Pengguna', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(15, 'Persetujuan Pendaftaran Akun', 'account_approval.manage', 'Pengguna', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(16, 'Lihat & Ekspor Laporan', 'laporan.view', 'Laporan', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(17, 'Lihat Log Aktivitas', 'log.view', 'Sistem', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(18, 'Kelola Role & Akses', 'role.manage', 'Sistem', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(19, 'Kelola Divisi', 'division.manage', 'Sistem', '2026-10-12 00:42:29', '2026-10-12 00:42:29');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `role_id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(1, 2),
(3, 2),
(1, 3),
(3, 3),
(1, 4),
(3, 4),
(1, 5),
(1, 6),
(3, 6),
(4, 6),
(1, 7),
(3, 7),
(4, 7),
(1, 8),
(3, 8),
(4, 8),
(1, 9),
(2, 9),
(3, 9),
(1, 10),
(3, 10),
(1, 11),
(3, 11),
(1, 12),
(3, 12),
(1, 13),
(3, 13),
(1, 14),
(1, 15),
(3, 15),
(1, 16),
(2, 16),
(3, 16),
(4, 16),
(1, 17),
(1, 18),
(1, 19);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_global` tinyint(1) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `is_global`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin Utama', 'admin_utama', 1, 'Akses penuh ke seluruh divisi dan pengaturan sistem', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(2, 'Pimpinan', 'pimpinan', 0, 'Melihat data barang, permintaan, dan laporan divisi (hanya baca)', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(3, 'Pengelola', 'pengelola', 0, 'Mengelola barang & pengguna divisi, mengajukan dan memproses permintaan antar divisi', '2026-10-12 00:42:29', '2026-10-12 00:42:29'),
(4, 'Petugas Gudang', 'petugas_gudang', 0, 'Melihat dan mengoperasikan barang masuk, barang keluar, dan pemeliharaan di divisi sendiri', '2026-10-12 00:42:29', '2026-10-12 00:42:29');

-- --------------------------------------------------------

--
-- Table structure for table `satuans`
--

CREATE TABLE `satuans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_satuan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `satuans`
--

INSERT INTO `satuans` (`id`, `nama_satuan`, `created_at`, `updated_at`) VALUES
(1, 'Unit', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(2, 'Set', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(3, 'Lembar', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(4, 'Buah', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(5, 'Meter', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(6, 'Pasang', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(7, 'Box', '2026-10-12 00:42:30', '2026-10-12 00:42:30');

-- --------------------------------------------------------

--
-- Table structure for table `scan_logs`
--

CREATE TABLE `scan_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `scan_type` enum('stok_masuk','stok_keluar','detail_barang','quick_scan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'quick_scan',
  `barcode_scanned` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scan_logs`
--

INSERT INTO `scan_logs` (`id`, `barang_id`, `user_id`, `scan_type`, `barcode_scanned`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(6, 24, 4, 'quick_scan', 'http://localhost:8080/master/barang/24', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-14 21:04:27', '2026-12-14 21:04:27');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('R1xi0ogArpali40tDDeFs4gCqFIGs3Ljqx6Cdn79', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiI3aXRQM3d6bGtiZlVtbTdoSnlEazE4M0Z0cVFEQXRGc21RSnE1NHVlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDgwXC9ub3RpZmljYXRpb25zIiwicm91dGUiOiJub3RpZmljYXRpb25zLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjYsInBhc3N3b3JkX2hhc2hfd2ViIjoiMDM5NzU1YTBlMjM5MmQ1ZTNhNWIzYzI1YjI1NTlkNWEzZDIzMjVhMzdkNmY2YzRlZjdiZDU3MzNhZjY5N2M2NyJ9', 1797328381);

-- --------------------------------------------------------

--
-- Table structure for table `stok_keluars`
--

CREATE TABLE `stok_keluars` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `jumlah` int NOT NULL,
  `alasan_keluar` enum('rusak','expired','dipasang','lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_pemasangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_keluar` date NOT NULL,
  `petugas_id` bigint UNSIGNED DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok_keluars`
--

INSERT INTO `stok_keluars` (`id`, `barang_id`, `jumlah`, `alasan_keluar`, `lokasi_pemasangan`, `tanggal_keluar`, `petugas_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'lainnya', NULL, '2026-11-05', 3, 'Pengeluaran untuk permintaan #REQ-20261105-5258B ke Divisi Angkutan.', '2026-11-04 18:32:39', '2026-11-04 18:32:39'),
(2, 22, 1, 'lainnya', NULL, '2026-11-05', 6, 'Transfer antar divisi #2: Tiang Rambu Galvanis 3m dari Divisi Lalu Lintas ke Divisi Angkutan.', '2026-11-04 18:44:46', '2026-11-04 18:44:46'),
(3, 11, 1, 'lainnya', NULL, '2026-11-05', 3, 'Pengeluaran untuk permintaan #REQ-20261105-19DFA ke Divisi Angkutan.', '2026-11-04 19:14:34', '2026-11-04 19:14:34'),
(4, 9, 1, 'rusak', NULL, '2026-11-05', 11, 'Dikeluarkan dari gudang untuk pemeliharaan #2 (koreksi pencatatan).', '2026-11-04 19:43:47', '2026-11-04 19:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `stok_masuks`
--

CREATE TABLE `stok_masuks` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED DEFAULT NULL,
  `jumlah` int NOT NULL,
  `harga_beli_saat_itu` decimal(15,2) NOT NULL DEFAULT '0.00',
  `no_bast` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_dana` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok_masuks`
--

INSERT INTO `stok_masuks` (`id`, `barang_id`, `supplier_id`, `jumlah`, `harga_beli_saat_itu`, `no_bast`, `sumber_dana`, `tanggal_masuk`, `user_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 12, 350000.00, 'BAST-RLL-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(2, 1, 1, 14, 364000.00, 'BAST-RLL-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(3, 2, 2, 11, 275000.00, 'BAST-RLL-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(4, 2, 2, 13, 286000.00, 'BAST-RLL-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(5, 2, 2, 15, 297000.00, 'BAST-RLL-002-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(6, 3, 3, 10, 300000.00, 'BAST-RLL-003-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(7, 3, 3, 12, 312000.00, 'BAST-RLL-003-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(8, 3, 3, 14, 324000.00, 'BAST-RLL-003-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(9, 3, 3, 16, 336000.00, 'BAST-RLL-003-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(10, 4, 1, 9, 290000.00, 'BAST-RLL-004-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(11, 4, 1, 11, 301600.00, 'BAST-RLL-004-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(12, 5, 2, 8, 15000000.00, 'BAST-TL-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(13, 5, 2, 10, 15600000.00, 'BAST-TL-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(14, 5, 2, 12, 16200000.00, 'BAST-TL-001-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(15, 6, 3, 7, 18500000.00, 'BAST-TL-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(16, 6, 3, 9, 19240000.00, 'BAST-TL-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(17, 6, 3, 11, 19980000.00, 'BAST-TL-002-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(18, 6, 3, 13, 20720000.00, 'BAST-TL-002-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(19, 7, 1, 12, 8000000.00, 'BAST-TL-003-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(20, 7, 1, 14, 8320000.00, 'BAST-TL-003-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(21, 8, 2, 11, 15000000.00, 'BAST-TL-004-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(22, 8, 2, 13, 15600000.00, 'BAST-TL-004-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(23, 8, 2, 15, 16200000.00, 'BAST-TL-004-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(24, 9, 3, 10, 850000.00, 'BAST-MJ-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(25, 9, 3, 12, 884000.00, 'BAST-MJ-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(26, 9, 3, 14, 918000.00, 'BAST-MJ-001-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(27, 9, 3, 16, 952000.00, 'BAST-MJ-001-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(28, 10, 1, 9, 870000.00, 'BAST-MJ-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(29, 10, 1, 11, 904800.00, 'BAST-MJ-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(30, 11, 2, 8, 420000.00, 'BAST-MJ-003-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(31, 11, 2, 10, 436800.00, 'BAST-MJ-003-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(32, 11, 2, 12, 453600.00, 'BAST-MJ-003-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(33, 12, 3, 7, 250000.00, 'BAST-PJ-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(34, 12, 3, 9, 260000.00, 'BAST-PJ-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(35, 12, 3, 11, 270000.00, 'BAST-PJ-001-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(36, 12, 3, 13, 280000.00, 'BAST-PJ-001-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(37, 13, 1, 12, 125000.00, 'BAST-PJ-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(38, 13, 1, 14, 130000.00, 'BAST-PJ-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(39, 14, 2, 11, 450000.00, 'BAST-PJ-003-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(40, 14, 2, 13, 468000.00, 'BAST-PJ-003-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(41, 14, 2, 15, 486000.00, 'BAST-PJ-003-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(42, 15, 3, 10, 750000.00, 'BAST-PJ-004-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(43, 15, 3, 12, 780000.00, 'BAST-PJ-004-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(44, 15, 3, 14, 810000.00, 'BAST-PJ-004-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(45, 15, 3, 16, 840000.00, 'BAST-PJ-004-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(46, 16, 1, 9, 1200000.00, 'BAST-CCTV-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(47, 16, 1, 11, 1248000.00, 'BAST-CCTV-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(48, 17, 2, 8, 3500000.00, 'BAST-CCTV-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(49, 17, 2, 10, 3640000.00, 'BAST-CCTV-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(50, 17, 2, 12, 3780000.00, 'BAST-CCTV-002-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(51, 18, 3, 7, 2200000.00, 'BAST-CCTV-003-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(52, 18, 3, 9, 2288000.00, 'BAST-CCTV-003-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(53, 18, 3, 11, 2376000.00, 'BAST-CCTV-003-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(54, 18, 3, 13, 2464000.00, 'BAST-CCTV-003-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(55, 19, 1, 12, 85000.00, 'BAST-DEL-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(56, 19, 1, 14, 88400.00, 'BAST-DEL-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(57, 20, 2, 11, 200000.00, 'BAST-DEL-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(58, 20, 2, 13, 208000.00, 'BAST-DEL-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(59, 20, 2, 15, 216000.00, 'BAST-DEL-002-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(60, 21, 3, 10, 500000.00, 'BAST-RP-001-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(61, 21, 3, 12, 520000.00, 'BAST-RP-001-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(62, 21, 3, 14, 540000.00, 'BAST-RP-001-3', 'APBD Dishub', '2025-05-28', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(63, 21, 3, 16, 560000.00, 'BAST-RP-001-4', 'APBD Dishub', '2025-08-10', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(64, 22, 1, 9, 350000.00, 'BAST-RP-002-1', 'APBD Dishub', '2025-01-15', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(65, 22, 1, 11, 364000.00, 'BAST-RP-002-2', 'APBD Dishub', '2025-03-12', 1, 'Pembelian rutin persediaan alat dan perlengkapan jalan.', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(66, 23, 1, 5, 180000.00, '123', 'yntks', '2026-10-13', 9, NULL, '2026-10-12 16:48:54', '2026-10-12 16:48:54'),
(71, 24, NULL, 1, 0.00, NULL, NULL, '2026-10-16', 6, 'Penerimaan permintaan REQ-20261013-271F4 dari Divisi Terminal.', '2026-10-16 03:43:07', '2026-10-16 03:43:07'),
(72, 25, NULL, 6, 0.00, NULL, NULL, '2026-11-05', 5, 'Penerimaan permintaan REQ-20261105-5258B dari Divisi Lalu Lintas.', '2026-11-04 18:41:12', '2026-11-04 18:41:12'),
(73, 27, NULL, 1, 0.00, NULL, NULL, '2026-11-05', 6, 'Transfer antar divisi #2: Tiang Rambu Galvanis 3m dari Divisi Lalu Lintas ke Divisi Angkutan.', '2026-11-04 18:44:46', '2026-11-04 18:44:46'),
(74, 28, NULL, 1, 0.00, NULL, NULL, '2026-11-05', 5, 'Penerimaan permintaan REQ-20261105-19DFA dari Divisi Lalu Lintas.', '2026-11-04 19:21:32', '2026-11-04 19:21:32'),
(75, 9, NULL, 1, 0.00, NULL, NULL, '2026-11-05', 11, 'Barang kembali dari pemeliharaan #2.', '2026-11-04 19:38:53', '2026-11-04 19:38:53'),
(76, 29, NULL, 1, 0.00, NULL, NULL, '2026-11-05', 11, 'Barang kembali dari pemeliharaan #3.', '2026-11-04 19:39:57', '2026-11-04 19:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kontak` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `alamat`, `kontak`, `created_at`, `updated_at`) VALUES
(1, 'CV. Mitra Jaya Teknik', 'Jl. A. Yani No. 12, Banjarmasin', '0511-3254789', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(2, 'PT. Sarana Infrastruktur Kalimantan', 'Jl. Gatot Subroto No. 45, Banjarmasin', '0511-4231100', '2026-10-12 00:42:30', '2026-10-12 00:42:30'),
(3, 'UD. Elektronik Borneo', 'Jl. Veteran No. 22, Banjarmasin', '082154321098', '2026-10-12 00:42:30', '2026-10-12 00:42:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `profile_photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petugas_gudang',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `division_id`, `role_id`, `name`, `email`, `nip`, `phone`, `address`, `profile_photo`, `email_verified_at`, `password`, `role`, `status`, `is_active`, `approved_at`, `approved_by`, `rejected_at`, `rejected_by`, `rejection_reason`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Administrator Utama', 'admin@dishub.local', NULL, NULL, NULL, NULL, NULL, '$2y$12$JBewvdu5c01rKsa7K.8ZbuiP649NFMps9dmM.7Lkf22xLi0Zz2BJe', 'admin_utama', 'approved', 1, '2026-10-12 00:42:29', NULL, NULL, NULL, NULL, NULL, '2026-10-12 00:42:29', '2026-11-04 18:31:28'),
(2, 1, 2, 'H. Ahmad Syaukani, S.STP', 'syaukani@gmail.com', '19780512 200012 1 001', NULL, NULL, NULL, NULL, '$2y$12$DfpfLIHH7aYYq9sdE80OKOYSuPHdMx543jkWP8aINMmUBUpr5ssGC', 'pimpinan', 'approved', 1, '2026-10-12 00:42:29', NULL, NULL, NULL, NULL, NULL, '2026-10-12 00:42:29', '2026-11-30 00:27:16'),
(3, 1, 3, 'Budi Santoso, S.T.', 'budi@gmail.com', '19850314 201001 1 005', NULL, NULL, NULL, NULL, '$2y$12$uhDnz0nrjqZkeHocuSSVaefPIintF.lbcv17len/r2ikqzsEIV5cO', 'pengelola', 'approved', 1, '2026-10-12 00:42:29', NULL, NULL, NULL, NULL, NULL, '2026-10-12 00:42:29', '2026-10-12 21:54:22'),
(4, 1, 4, 'Muhammad Rizky', 'lalin@gmail.com', '19920820 201503 1 002', NULL, NULL, NULL, NULL, '$2y$12$KL2yIzfWmQduglm0xZq9/eJPktxLSkpHBxurTL8VoiR2suDQ1by.y', 'petugas_gudang', 'approved', 1, '2026-10-12 00:42:30', NULL, NULL, NULL, NULL, NULL, '2026-10-12 00:42:30', '2026-11-30 00:25:27'),
(5, 2, 3, 'Dewi Rahmawati, S.Tr.Tra', 'pengelolaangkutan@gmail.com', '19881102 201202 2 004', NULL, NULL, NULL, NULL, '$2y$12$IaNNBdt/nhy/3gAv./Olnu6YUbG53g08XoVqgsimrslDOR49h7z/m', 'pengelola', 'approved', 1, '2026-10-12 00:42:30', NULL, NULL, NULL, NULL, NULL, '2026-10-12 00:42:30', '2026-11-04 18:13:01'),
(6, NULL, 1, 'krisna', 'krisna@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$2RJFLf3BbVaVtzwAH/y/Ce/QC8yhkIMgGyu87bt9mq76X0lZ047Pi', 'admin_utama', 'approved', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-12 16:03:21', '2026-10-12 20:52:14'),
(7, 4, 2, 'puput', 'put@gmail.com', '123', '123', NULL, NULL, NULL, '$2y$12$1o6txMvh1bDHisaEOsyqwu5qWWs9yp7kbPHIqzTBDeEixaAg0Co9m', 'pimpinan', 'approved', 1, '2026-10-12 16:26:18', 6, NULL, NULL, NULL, NULL, '2026-10-12 16:26:18', '2026-10-12 16:26:18'),
(8, 4, 4, 'syahranil', 'syahranil@gmail.com', '1234', '123', NULL, NULL, NULL, '$2y$12$HyfzJ7/hplRc/6ffKFnBGujTDV2yLEqflDQwTAq3vsCKhrW8cqGMu', 'petugas_gudang', 'approved', 1, '2026-10-12 16:29:14', 6, NULL, NULL, NULL, NULL, '2026-10-12 16:28:14', '2026-10-12 16:29:14'),
(9, 4, 3, 'askiya', 'askiya@gmail.com', '123', '123', NULL, NULL, NULL, '$2y$12$rxDb9P7ntazGNClRjtkAMueRVQ9hfAoIxzZwVKhTg3u3heVcpuMzm', 'pengelola', 'approved', 1, '2026-10-12 16:36:33', 6, NULL, NULL, NULL, NULL, '2026-10-12 16:36:33', '2026-10-12 16:36:33'),
(10, 2, 2, 'pimpinanangkutan', 'pimpinanangkutan@gmail.com', '1245234123', '081234', NULL, NULL, NULL, '$2y$12$FycgQr5I/j.NFzosU3QMBeyxim6ENwmY261EriM62CEaKglxKBuJa', 'pimpinan', 'approved', 1, '2026-11-04 18:08:30', 6, NULL, NULL, NULL, NULL, '2026-11-04 18:08:30', '2026-11-04 18:08:30'),
(11, 2, 4, 'gudangangkutan', 'gudangangkutan@gmail.com', '125456456234', '081238793224', NULL, NULL, NULL, '$2y$12$zInA00mJjqcvKYoOu0qjTuC2mGkeSakEwHIq2FsZtrZqs1.OVYpGW', 'petugas_gudang', 'approved', 1, '2026-11-04 18:09:19', 6, NULL, NULL, NULL, NULL, '2026-11-04 18:09:19', '2026-11-04 18:09:19'),
(12, 2, 4, 'angkut', 'angkut@gmail.com', '12356432', '0891283985', NULL, NULL, NULL, '$2y$12$jUGQdtcTtOR4W3MDeYbs9.Q8zi3gzXuxWt7.o8LvobGwXDSd7CAem', 'petugas_gudang', 'approved', 0, '2026-11-04 18:47:18', 5, NULL, NULL, NULL, NULL, '2026-11-04 18:46:28', '2026-11-04 19:03:34'),
(13, 1, 4, 'tes akun', 'tesakun@gmail.com', '1233245325', '08873264986', NULL, NULL, NULL, '$2y$12$EOkElVAW2YHJt7LvZ39Dsud1vihE5OBSoTVrAuiyEmBHLSo.vQatq', 'petugas_gudang', 'approved', 1, '2026-12-14 21:02:53', 6, NULL, NULL, NULL, NULL, '2026-11-30 00:11:21', '2026-12-14 21:02:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_barcode_unique` (`barcode`),
  ADD UNIQUE KEY `barangs_kode_barang_division_id_unique` (`kode_barang`,`division_id`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`),
  ADD KEY `barangs_satuan_id_foreign` (`satuan_id`),
  ADD KEY `barangs_lokasi_gudang_id_foreign` (`lokasi_gudang_id`),
  ADD KEY `barangs_division_id_foreign` (`division_id`);

--
-- Indexes for table `barang_requests`
--
ALTER TABLE `barang_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_requests_request_number_unique` (`request_number`),
  ADD KEY `barang_requests_barang_id_foreign` (`barang_id`),
  ADD KEY `barang_requests_target_barang_id_foreign` (`target_barang_id`),
  ADD KEY `barang_requests_responder_id_foreign` (`responder_id`),
  ADD KEY `barang_requests_from_division_id_foreign` (`from_division_id`),
  ADD KEY `barang_requests_to_division_id_foreign` (`to_division_id`),
  ADD KEY `barang_requests_requester_id_foreign` (`requester_id`);

--
-- Indexes for table `barang_transfers`
--
ALTER TABLE `barang_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_transfers_barang_id_foreign` (`barang_id`),
  ADD KEY `barang_transfers_from_division_id_foreign` (`from_division_id`),
  ADD KEY `barang_transfers_to_division_id_foreign` (`to_division_id`),
  ADD KEY `barang_transfers_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `divisions_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi_gudangs`
--
ALTER TABLE `lokasi_gudangs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_division_id_foreign` (`division_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemeliharaans`
--
ALTER TABLE `pemeliharaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemeliharaans_barang_id_foreign` (`barang_id`),
  ADD KEY `pemeliharaans_petugas_id_foreign` (`petugas_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_role_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `satuans`
--
ALTER TABLE `satuans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scan_logs`
--
ALTER TABLE `scan_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scan_logs_barang_id_foreign` (`barang_id`),
  ADD KEY `scan_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stok_keluars`
--
ALTER TABLE `stok_keluars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_keluars_barang_id_foreign` (`barang_id`),
  ADD KEY `stok_keluars_petugas_id_foreign` (`petugas_id`);

--
-- Indexes for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_masuks_barang_id_foreign` (`barang_id`),
  ADD KEY `stok_masuks_supplier_id_foreign` (`supplier_id`),
  ADD KEY `stok_masuks_user_id_foreign` (`user_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_division_id_foreign` (`division_id`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_approved_by_foreign` (`approved_by`),
  ADD KEY `users_rejected_by_foreign` (`rejected_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `barang_requests`
--
ALTER TABLE `barang_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `barang_transfers`
--
ALTER TABLE `barang_transfers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lokasi_gudangs`
--
ALTER TABLE `lokasi_gudangs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pemeliharaans`
--
ALTER TABLE `pemeliharaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `satuans`
--
ALTER TABLE `satuans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `scan_logs`
--
ALTER TABLE `scan_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stok_keluars`
--
ALTER TABLE `stok_keluars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barangs_lokasi_gudang_id_foreign` FOREIGN KEY (`lokasi_gudang_id`) REFERENCES `lokasi_gudangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barangs_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `satuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang_requests`
--
ALTER TABLE `barang_requests`
  ADD CONSTRAINT `barang_requests_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_requests_from_division_id_foreign` FOREIGN KEY (`from_division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_requests_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_requests_responder_id_foreign` FOREIGN KEY (`responder_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_requests_target_barang_id_foreign` FOREIGN KEY (`target_barang_id`) REFERENCES `barangs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_requests_to_division_id_foreign` FOREIGN KEY (`to_division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `barang_transfers`
--
ALTER TABLE `barang_transfers`
  ADD CONSTRAINT `barang_transfers_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_transfers_from_division_id_foreign` FOREIGN KEY (`from_division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_transfers_to_division_id_foreign` FOREIGN KEY (`to_division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_transfers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pemeliharaans`
--
ALTER TABLE `pemeliharaans`
  ADD CONSTRAINT `pemeliharaans_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemeliharaans_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scan_logs`
--
ALTER TABLE `scan_logs`
  ADD CONSTRAINT `scan_logs_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scan_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stok_keluars`
--
ALTER TABLE `stok_keluars`
  ADD CONSTRAINT `stok_keluars_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stok_keluars_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD CONSTRAINT `stok_masuks_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stok_masuks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stok_masuks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
