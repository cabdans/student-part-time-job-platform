-- Student Part-Time Job Platform — ekspor database (struktur + data demo FIKTIF; daftar perguruan tinggi sungguhan)
-- Impor ke database 'sptjp' (utf8mb4_unicode_ci) lewat phpMyAdmin. NPM terenkripsi memakai APP_KEY pada .env bawaan.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_user_id_unique` (`user_id`),
  CONSTRAINT `admin_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `availability`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `availability` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` bigint(20) unsigned NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
  `slot` enum('pagi','siang','sore','malam') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `availability_mahasiswa_id_hari_slot_unique` (`mahasiswa_id`,`hari`,`slot`),
  CONSTRAINT `availability_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employer` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `tipe` enum('umkm','startup','perusahaan','perorangan') NOT NULL,
  `nama_usaha` varchar(100) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `telepon` varchar(15) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `alamat` varchar(300) DEFAULT NULL,
  `nib` char(13) DEFAULT NULL,
  `situs_web` varchar(255) DEFAULT NULL,
  `deskripsi_kebutuhan` varchar(300) DEFAULT NULL,
  `terverifikasi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employer_user_id_unique` (`user_id`),
  CONSTRAINT `employer_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jadwal_lowongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_lowongan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lowongan_id` bigint(20) unsigned NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
  `slot` enum('pagi','siang','sore','malam') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jadwal_lowongan_lowongan_id_hari_slot_unique` (`lowongan_id`,`hari`,`slot`),
  CONSTRAINT `jadwal_lowongan_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lamaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lamaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lowongan_id` bigint(20) unsigned NOT NULL,
  `mahasiswa_id` bigint(20) unsigned NOT NULL,
  `pesan` text NOT NULL,
  `tautan_portofolio` varchar(255) DEFAULT NULL,
  `cv_file` varchar(255) DEFAULT NULL,
  `status` enum('dikirim','ditinjau','diterima','ditolak') NOT NULL DEFAULT 'dikirim',
  `catatan_employer` varchar(300) DEFAULT NULL,
  `dikirim_pada` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lamaran_lowongan_id_mahasiswa_id_unique` (`lowongan_id`,`mahasiswa_id`),
  KEY `lamaran_mahasiswa_id_foreign` (`mahasiswa_id`),
  CONSTRAINT `lamaran_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lamaran_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lowongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lowongan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employer_id` bigint(20) unsigned NOT NULL,
  `posisi` varchar(80) DEFAULT NULL,
  `job_desk` text DEFAULT NULL,
  `jenis_kerja` enum('part_time','freelance_proyek') DEFAULT NULL,
  `sistem_kerja` enum('onsite','hybrid','remote') DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `area` varchar(60) DEFAULT NULL,
  `alamat_kerja` varchar(150) DEFAULT NULL,
  `jadwal_fleksibel` tinyint(1) NOT NULL DEFAULT 0,
  `durasi_nilai` smallint(5) unsigned DEFAULT NULL,
  `durasi_satuan` enum('hari','minggu','bulan') DEFAULT NULL,
  `beban_kerja_jam_minggu` tinyint(3) unsigned DEFAULT NULL,
  `gaji_min` int(10) unsigned DEFAULT NULL,
  `gaji_maks` int(10) unsigned DEFAULT NULL,
  `satuan_gaji` enum('jam','hari','bulan','proyek') DEFAULT NULL,
  `kriteria` text DEFAULT NULL,
  `jenjang_diterima` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`jenjang_diterima`)),
  `batas_lamaran` date DEFAULT NULL,
  `status` enum('draft','menunggu_moderasi','publik','ditolak','ditutup') NOT NULL DEFAULT 'draft',
  `alasan_penolakan` varchar(300) DEFAULT NULL,
  `dimoderasi_oleh` bigint(20) unsigned DEFAULT NULL,
  `dimoderasi_pada` timestamp NULL DEFAULT NULL,
  `dipublikasikan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lowongan_employer_id_foreign` (`employer_id`),
  KEY `lowongan_dimoderasi_oleh_foreign` (`dimoderasi_oleh`),
  KEY `lowongan_status_batas_lamaran_index` (`status`,`batas_lamaran`),
  CONSTRAINT `lowongan_dimoderasi_oleh_foreign` FOREIGN KEY (`dimoderasi_oleh`) REFERENCES `admin` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lowongan_employer_id_foreign` FOREIGN KEY (`employer_id`) REFERENCES `employer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mahasiswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `perguruan_tinggi_id` bigint(20) unsigned NOT NULL,
  `npm` text DEFAULT NULL COMMENT 'Terenkripsi (UU PDP); hanya Admin yang melihat utuh',
  `npm_hash` char(64) DEFAULT NULL COMMENT 'HMAC NPM untuk cek duplikasi tanpa membuka NPM',
  `program_studi` varchar(100) DEFAULT NULL,
  `jenjang` enum('D3','D4','S1') DEFAULT NULL,
  `semester` tinyint(3) unsigned DEFAULT NULL,
  `tahun_angkatan` year(4) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `catatan_availability` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mahasiswa_user_id_unique` (`user_id`),
  UNIQUE KEY `mahasiswa_perguruan_tinggi_id_npm_hash_unique` (`perguruan_tinggi_id`,`npm_hash`),
  CONSTRAINT `mahasiswa_perguruan_tinggi_id_foreign` FOREIGN KEY (`perguruan_tinggi_id`) REFERENCES `perguruan_tinggi` (`id`),
  CONSTRAINT `mahasiswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `perguruan_tinggi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `perguruan_tinggi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) NOT NULL,
  `singkatan` varchar(30) DEFAULT NULL,
  `jenis` varchar(10) NOT NULL DEFAULT 'swasta' COMMENT 'negeri | swasta',
  `domain_email` varchar(255) NOT NULL COMMENT 'Satu atau lebih domain resmi kampus, dipisah koma; subdomain ikut diterima',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `periode_semester`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `periode_semester` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `batas_berlaku` date NOT NULL,
  `hari_pengingat` tinyint(3) unsigned NOT NULL DEFAULT 14,
  `aktif` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `peran` enum('mahasiswa','employer','admin') NOT NULL,
  `status_akun` enum('pending','terverifikasi','ditolak','kedaluwarsa') NOT NULL DEFAULT 'pending',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `kode_verifikasi` varchar(6) DEFAULT NULL,
  `kode_dikirim_pada` timestamp NULL DEFAULT NULL,
  `kode_percobaan` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `verifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `verifikasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `jenis` enum('awal','re_verifikasi') NOT NULL DEFAULT 'awal',
  `periode_semester_id` bigint(20) unsigned DEFAULT NULL,
  `ktm_file` varchar(255) DEFAULT NULL,
  `jenis_bukti_aktif` enum('krs','surat_aktif') DEFAULT NULL,
  `bukti_aktif_file` varchar(255) DEFAULT NULL,
  `dokumen_legalitas_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending',
  `alasan_penolakan` varchar(100) DEFAULT NULL,
  `catatan` varchar(300) DEFAULT NULL,
  `diperiksa_oleh` bigint(20) unsigned DEFAULT NULL,
  `diajukan_pada` timestamp NOT NULL,
  `diputuskan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `verifikasi_user_id_foreign` (`user_id`),
  KEY `verifikasi_periode_semester_id_foreign` (`periode_semester_id`),
  KEY `verifikasi_diperiksa_oleh_foreign` (`diperiksa_oleh`),
  KEY `verifikasi_status_jenis_index` (`status`,`jenis`),
  CONSTRAINT `verifikasi_diperiksa_oleh_foreign` FOREIGN KEY (`diperiksa_oleh`) REFERENCES `admin` (`id`) ON DELETE SET NULL,
  CONSTRAINT `verifikasi_periode_semester_id_foreign` FOREIGN KEY (`periode_semester_id`) REFERENCES `periode_semester` (`id`) ON DELETE SET NULL,
  CONSTRAINT `verifikasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `peran`, `status_akun`, `email_verified_at`, `kode_verifikasi`, `kode_dikirim_pada`, `kode_percobaan`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Dimas Aditya','admin@sptjp.test','admin','terverifikasi','2026-10-29 11:10:30',NULL,NULL,0,'$2y$12$OqwbmSsC.8sNpfyeidrz5OtQTUab.2xQb8YagnDEMUGt9pEv.l3la',NULL,'2026-10-29 11:10:30','2026-10-29 11:10:30'),
(2,'Reza Pratama','reza.pratama@widyatama.ac.id','mahasiswa','terverifikasi','2026-10-29 11:10:30',NULL,NULL,0,'$2y$12$2OW4cWz3hSNtAAL2lGhfHOfc.Nha33fU3o7bUjM77rRiduqP07f5C',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(3,'Nadia Putri','nadia.putri@widyatama.ac.id','mahasiswa','terverifikasi','2026-10-29 11:10:31',NULL,NULL,0,'$2y$12$5TiKT7wapV8pS9UIPeRUNOxWdEGx0cVAvBGmSZ.LRHRGfqkFJnGmu',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(4,'Fajar Hidayat','fajar.hidayat@widyatama.ac.id','mahasiswa','pending','2026-10-29 11:10:31',NULL,NULL,0,'$2y$12$76OsUDl6yeYtbvhf71ZFf.1D/LNPRYzkEZjMKYkBRgwljp0JXT6Zi',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(5,'Sinta Maharani','sinta.maharani@widyatama.ac.id','mahasiswa','kedaluwarsa','2026-10-29 11:10:31',NULL,NULL,0,'$2y$12$7hLYhh.WXJYGH43LIENWbu3VYztj9Jku.NDSzq2r9VqxaQIHR7zYq',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(6,'Bima Saputra','bima.saputra@widyatama.ac.id','mahasiswa','ditolak','2026-10-29 11:10:31',NULL,NULL,0,'$2y$12$ebQxdaHxbGAYu.0LjwsZguZ8I0tO22AfX1coAUJo3N51mljixNGcu',NULL,'2026-10-29 11:10:32','2026-10-29 11:10:32'),
(7,'Lulu Chandra','lulu.chandra@bimbelcerdasprima.test','employer','terverifikasi','2026-10-29 11:10:32',NULL,NULL,0,'$2y$12$mSG8Wv5q.4vg0/L9dXQmveOvyytHBxYtXPP5wbWMGtSv0UOLpx6fK',NULL,'2026-10-29 11:10:32','2026-10-29 11:10:32'),
(8,'Dewi Anggraini','dewi@rupakreatif.test','employer','terverifikasi','2026-10-29 11:10:32',NULL,NULL,0,'$2y$12$RS85TxBLt3bSBAWQLApSHO8o1q9Icn7mMdUes1Xmh0M2Bdmu5xvSS',NULL,'2026-10-29 11:10:32','2026-10-29 11:10:32'),
(9,'Yoga Prasetyo','yoga@kopilereng.test','employer','terverifikasi','2026-10-29 11:10:32',NULL,NULL,0,'$2y$12$UmtFXw0LWq82adxHPu3Pquq0QMn63okdixvRZqx/e05oXaoWcIHRq',NULL,'2026-10-29 11:10:33','2026-10-29 11:10:33'),
(10,'Hendra Gunawan','hendra@datarapi.test','employer','terverifikasi','2026-10-29 11:10:33',NULL,NULL,0,'$2y$12$7/RCCpNF5H7kcym1hUcVVOA/WEvNRLd5zlrhkYeDZ/.8hxYDMYtee',NULL,'2026-10-29 11:10:33','2026-10-29 11:10:33'),
(11,'Kevin Wijaya','kevin@ruangtumbuh.test','employer','terverifikasi','2026-10-29 11:10:33',NULL,NULL,0,'$2y$12$aRz/hxzbLwBkqYEzM23SD.ps5KZrLM85gNvarwAlqAqvzdEPp9T2y',NULL,'2026-10-29 11:10:33','2026-10-29 11:10:33'),
(12,'Rina Septiani','rina@gemilangacara.test','employer','terverifikasi','2026-10-29 11:10:33',NULL,NULL,0,'$2y$12$Y.VzaSnNgixw1rbOkvV6L.apS5Y7ZFjGeO9OAfeXFOMCPcd/EGbDa',NULL,'2026-10-29 11:10:33','2026-10-29 11:10:33'),
(13,'Ratna Wulandari','ratna@tokokueratna.test','employer','pending','2026-10-29 11:10:33',NULL,NULL,0,'$2y$12$CTGd1gjSDMt.ctJNcwICt.tix1b2eROPeC969Y3fkfOEo9UC40vMe',NULL,'2026-10-29 11:10:34','2026-10-29 11:10:34'),
(14,'Taufik Ramadhan','taufik@arahdata.test','employer','terverifikasi','2026-10-29 11:10:34',NULL,NULL,0,'$2y$12$eMl1YcvZHN46DV.I/GMYTugZwALiYpHQrsXIuEw/pmWA2MLE1.guC',NULL,'2026-10-29 11:10:34','2026-10-29 11:10:34'),
(15,'Joko Santoso','joko@pameranniaga.test','employer','terverifikasi','2026-10-29 11:10:34',NULL,NULL,0,'$2y$12$588A3gnJoQIVBQM/JchdUuxobPKN40ZBz/esnF/S2jUkPNxZY.u.a',NULL,'2026-10-29 11:10:34','2026-10-29 11:10:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_10_24_000100_create_referensi_tables',1),
(5,'2026_10_24_000200_create_aktor_tables',1),
(6,'2026_10_24_000300_create_lowongan_tables',1),
(7,'2026_10_24_000400_create_verifikasi_table',1),
(8,'2026_10_29_000100_revisi1_perguruan_tinggi',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `perguruan_tinggi` WRITE;
/*!40000 ALTER TABLE `perguruan_tinggi` DISABLE KEYS */;
INSERT INTO `perguruan_tinggi` (`id`, `nama`, `singkatan`, `jenis`, `domain_email`, `created_at`, `updated_at`) VALUES (1,'Universitas Indonesia','UI','negeri','ui.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(2,'Universitas Gadjah Mada','UGM','negeri','ugm.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(3,'Institut Teknologi Bandung','ITB','negeri','itb.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(4,'IPB University','IPB','negeri','ipb.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(5,'Universitas Brawijaya','UB','negeri','ub.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(6,'Universitas Diponegoro','Undip','negeri','undip.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(7,'Universitas Sebelas Maret','UNS','negeri','uns.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(8,'Institut Teknologi Sepuluh Nopember','ITS','negeri','its.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(9,'Universitas Hasanuddin','Unhas','negeri','unhas.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(10,'Universitas Pendidikan Indonesia','UPI','negeri','upi.edu','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(11,'Universitas Bina Nusantara','BINUS','swasta','binus.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(12,'Telkom University','Tel-U','swasta','telkomuniversity.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(13,'Universitas Muhammadiyah Yogyakarta','UMY','swasta','umy.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(14,'Universitas Muhammadiyah Malang','UMM','swasta','umm.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(15,'Universitas Muhammadiyah Surakarta','UMS','swasta','ums.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(16,'Universitas Medan Area','UMA','swasta','uma.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(17,'Universitas Pelita Harapan','UPH','swasta','uph.edu','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(18,'Universitas Kristen Satya Wacana','UKSW','swasta','uksw.edu','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(19,'Universitas Katolik Parahyangan','Unpar','swasta','unpar.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(20,'Universitas Ahmad Dahlan','UAD','swasta','uad.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30'),
(21,'Universitas Widyatama','UTama','swasta','widyatama.ac.id','2026-10-29 11:10:30','2026-10-29 11:10:30');
/*!40000 ALTER TABLE `perguruan_tinggi` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `periode_semester` WRITE;
/*!40000 ALTER TABLE `periode_semester` DISABLE KEYS */;
INSERT INTO `periode_semester` (`id`, `nama`, `tanggal_mulai`, `batas_berlaku`, `hari_pengingat`, `aktif`, `created_at`, `updated_at`) VALUES (1,'Semester Genap 2025/2026','2026-03-01','2026-08-31',14,0,'2026-10-29 11:10:30','2026-10-29 11:10:30'),
(2,'Semester Ganjil 2026/2027','2026-09-01','2027-02-28',14,1,'2026-10-29 11:10:30','2026-10-29 11:10:30');
/*!40000 ALTER TABLE `periode_semester` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` (`id`, `user_id`, `perguruan_tinggi_id`, `npm`, `npm_hash`, `program_studi`, `jenjang`, `semester`, `tahun_angkatan`, `telepon`, `berlaku_sampai`, `catatan_availability`, `created_at`, `updated_at`) VALUES (1,2,21,'eyJpdiI6ImFsZWtackVPZnR0YTZrY3ZndXFOK2c9PSIsInZhbHVlIjoiYXRNNUt1VzN2cERTQTIzMlI1VjAvZz09IiwibWFjIjoiY2Y2ZDQ4ZTM5ZjRjZmI4ZjVhYjA5YjVmYmM4OTdkNmQ4ZDY2ZDk5YjZkYzRjM2E1YThjYzgxZWUxMjVmZjFhMSIsInRhZyI6IiJ9','7bf7a608cdd89f76173a47625afd43aba09329807e1e3ac55cf888c701648852','Sistem Informasi','S1',7,2022,'081200000127','2027-02-28','Jadwal dapat berubah saat pekan UTS.','2026-10-29 11:10:31','2026-10-29 11:10:31'),
(2,3,21,'eyJpdiI6IjQvaVlodXF0SGRFQUlEK0hpS1h3R0E9PSIsInZhbHVlIjoicVdrTlk2dkRUcEhGK2NYVFk2bzVtUT09IiwibWFjIjoiMTllNmY1YTg5NjI5MTNjNjgzZGQ1MDMzN2M4OTUxMmUzMDk2M2FiNDU2YjVmZWYyMWZjZTA0ZWJjYmMyNjhjOCIsInRhZyI6IiJ9','4a7a8d958f7eb92b9259cb028f9c7f6f75ab7b6818d72832b1a117349df9c484','Desain Grafis','D4',5,2023,'081200000045','2027-02-28',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(3,4,21,'eyJpdiI6InMvYk5XVmxJZGtrNHdXNWJldlcvK1E9PSIsInZhbHVlIjoibkFVTVBkaW1Kb0dyRUxmbmFzSmk4Zz09IiwibWFjIjoiZjE3Nzc4NjFmMTAwODVmODg3M2E0MTMyNjI4ZWRmYTRkZDM0Y2M2OTQzNDc4ZWU1MDMxN2VmZDliYjhhYzFiZiIsInRhZyI6IiJ9','2aecd2b97e629de7702b2d7f09c255c30c217b256d86af4ea01361804bf2b0bd','Teknik Informatika','S1',3,2024,'081200000311',NULL,NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(4,5,21,'eyJpdiI6ImRqWEZjU1gzd1JrbWpyWVF4VzlrWlE9PSIsInZhbHVlIjoiNitQUCtKR1NKa1FmZWRldkFlTWlldz09IiwibWFjIjoiNTc3YjAxNDQxNjYyYjc4ZTNkNzRiNGQ3M2IyZjBhZmE0Mzc5YjViNzRmM2M0Yzk5YTNmYzcyMDAyYTY1OGM0MiIsInRhZyI6IiJ9','9d4744e80169806d06ea9d2f234da1745462bb1f5c78ee3245f644d55504a630','Akuntansi','D3',5,2023,'081200000078','2026-08-31',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(5,6,21,'eyJpdiI6IkJybDVDYjN6TXJzeWljeTAvQXFzQ0E9PSIsInZhbHVlIjoidXkyTVBoWTVsbzh6OHIyVktTT0MvZz09IiwibWFjIjoiMzdiMDY2MDExMTU0MjIwY2E2YzVjNDI3NWQ1ZDFjYTBlNWJhZGNkMDUwMTc5N2Q3ZjU3MTY0NWE0OTg3OWM4MyIsInRhZyI6IiJ9','9cb3f102521b1084cbc6f05197e9d5afa6a8ddfb12e259f74056bb05cdfeff55','Manajemen','S1',9,2020,'081200000199',NULL,NULL,'2026-10-29 11:10:32','2026-10-29 11:10:32');
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `employer` WRITE;
/*!40000 ALTER TABLE `employer` DISABLE KEYS */;
INSERT INTO `employer` (`id`, `user_id`, `tipe`, `nama_usaha`, `jabatan`, `telepon`, `kota`, `alamat`, `nib`, `situs_web`, `deskripsi_kebutuhan`, `terverifikasi_pada`, `created_at`, `updated_at`) VALUES (1,7,'perusahaan','Bimbel Cerdas Prima','HR Officer','081200000501','Bandung','Jl. Tubagus Ismail, Coblong, Bandung','0000000000013',NULL,NULL,'2026-08-15 11:10:32','2026-10-29 11:10:32','2026-10-29 11:10:32'),
(2,8,'umkm','CV Rupa Kreatif Nusantara','Pemilik','081200000502','Bandung','Jl. Merdeka, Sumur Bandung, Bandung','0000000000021',NULL,NULL,'2026-07-11 11:10:32','2026-10-29 11:10:32','2026-10-29 11:10:32'),
(3,9,'umkm','Kedai Kopi Lereng','Pemilik','081200000503','Bandung','Jl. Lengkong Kecil, Lengkong, Bandung','0000000000035',NULL,NULL,'2026-08-25 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(4,10,'perusahaan','PT Data Rapi Indonesia','Manajer Operasional','081200000504','Cimahi','Jl. Amir Machmud, Cimahi Tengah, Cimahi','0000000000048',NULL,NULL,'2026-06-21 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(5,11,'startup','Ruang Tumbuh Labs','CTO','081200000505','Jakarta','Kawasan Sudirman, Jakarta Pusat','0000000000052',NULL,NULL,'2026-09-09 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(6,12,'umkm','Gemilang Acara EO','Koordinator','081200000506','Bandung','Jl. Asia Afrika, Sumur Bandung, Bandung','0000000000066',NULL,NULL,'2026-09-04 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(7,13,'perorangan','Toko Kue Bu Ratna',NULL,'081200000507','Bandung','Antapani, Bandung',NULL,NULL,'Butuh admin media sosial untuk toko kue rumahan.',NULL,'2026-10-29 11:10:34','2026-10-29 11:10:34'),
(8,14,'startup','Arah Data Riset','Peneliti','081200000508','Bandung','Jl. Ir. H. Juanda (Dago), Coblong, Bandung','0000000000080',NULL,NULL,'2026-09-19 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(9,15,'umkm','Pameran Niaga Jaya','Pemilik','081200000509','Bandung','Jl. Braga, Sumur Bandung, Bandung','0000000000099',NULL,NULL,'2026-09-24 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34');
/*!40000 ALTER TABLE `employer` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` (`id`, `user_id`, `jabatan`, `created_at`, `updated_at`) VALUES (1,1,'Admin platform','2026-10-29 11:10:30','2026-10-29 11:10:30');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `availability` WRITE;
/*!40000 ALTER TABLE `availability` DISABLE KEYS */;
INSERT INTO `availability` (`id`, `mahasiswa_id`, `hari`, `slot`) VALUES (3,1,'senin','malam'),
(1,1,'selasa','sore'),
(4,1,'rabu','malam'),
(2,1,'kamis','sore'),
(5,1,'jumat','malam'),
(6,1,'sabtu','siang'),
(7,1,'sabtu','sore'),
(8,1,'minggu','siang'),
(9,1,'minggu','sore'),
(10,2,'selasa','sore'),
(11,2,'kamis','sore'),
(12,2,'sabtu','pagi'),
(13,3,'senin','malam'),
(14,3,'selasa','malam'),
(15,3,'rabu','malam'),
(16,3,'kamis','malam'),
(17,3,'jumat','malam'),
(18,4,'selasa','sore'),
(19,4,'kamis','siang');
/*!40000 ALTER TABLE `availability` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `lowongan` WRITE;
/*!40000 ALTER TABLE `lowongan` DISABLE KEYS */;
INSERT INTO `lowongan` (`id`, `employer_id`, `posisi`, `job_desk`, `jenis_kerja`, `sistem_kerja`, `kota`, `area`, `alamat_kerja`, `jadwal_fleksibel`, `durasi_nilai`, `durasi_satuan`, `beban_kerja_jam_minggu`, `gaji_min`, `gaji_maks`, `satuan_gaji`, `kriteria`, `jenjang_diterima`, `batas_lamaran`, `status`, `alasan_penolakan`, `dimoderasi_oleh`, `dimoderasi_pada`, `dipublikasikan_pada`, `created_at`, `updated_at`) VALUES (1,1,'Tutor Matematika SMP','Mengajar matematika kelas 7–9 dalam kelompok kecil (maks. 6 siswa).\nMenyiapkan latihan soal mingguan.\nMelaporkan perkembangan siswa setiap akhir bulan.','part_time','onsite','Bandung','Coblong','Jl. Tubagus Ismail, Coblong, Bandung',0,3,'bulan',8,50000,NULL,'jam','Mahasiswa aktif semester 3 ke atas.\nMenguasai matematika SMP.\nKomunikatif dan sabar menghadapi siswa.','[\"S1\",\"D4\"]','2026-11-19','publik',NULL,1,'2026-10-26 09:00:00','2026-10-26 09:00:00','2026-10-26 09:00:00','2026-10-26 09:00:00'),
(2,2,'Desainer Grafis Konten Media Sosial','Membuat 12 desain feed dan 8 story Instagram untuk tiga klien UMKM.\nMengikuti panduan merek yang diberikan.\nMelakukan revisi maksimal dua kali per desain.','freelance_proyek','remote','Bandung',NULL,NULL,1,1,'bulan',10,1500000,NULL,'proyek','Menguasai Figma atau Canva Pro.\nMelampirkan portofolio desain media sosial.\nDapat bekerja dengan tenggat mingguan.',NULL,'2026-11-13','publik',NULL,1,'2026-10-24 09:00:00','2026-10-24 09:00:00','2026-10-24 09:00:00','2026-10-24 09:00:00'),
(3,3,'Barista Akhir Pekan','Menyiapkan minuman kopi dan nonkopi sesuai resep.\nMelayani pesanan di kasir.\nMenjaga kebersihan area bar.','part_time','onsite','Bandung','Lengkong','Jl. Lengkong Kecil, Lengkong, Bandung',0,3,'bulan',16,20000,NULL,'jam','Tidak wajib berpengalaman; pelatihan diberikan pada minggu pertama.\nRamah dan teliti.\nBersedia bekerja setiap akhir pekan.',NULL,'2026-11-18','publik',NULL,1,'2026-10-27 09:00:00','2026-10-27 09:00:00','2026-10-27 09:00:00','2026-10-27 09:00:00'),
(4,4,'Staf Data Entry Inventaris','Memasukkan data stok barang dari formulir fisik ke spreadsheet.\nMemeriksa ulang data ganda atau tidak lengkap.\nSatu kali per minggu hadir ke gudang Cimahi.','part_time','hybrid','Cimahi','Cimahi Tengah','Jl. Amir Machmud, Cimahi Tengah, Cimahi',0,2,'bulan',9,1200000,NULL,'bulan','Teliti dan cepat mengetik.\nMenguasai Microsoft Excel atau Google Sheets.\nMemiliki laptop sendiri.',NULL,'2026-11-16','publik',NULL,1,'2026-10-21 09:00:00','2026-10-21 09:00:00','2026-10-21 09:00:00','2026-10-21 09:00:00'),
(5,5,'Front-end Developer Landing Page','Membangun landing page responsif dari desain Figma.\nMengintegrasikan formulir pendaftaran ke API yang sudah tersedia.\nMenulis dokumentasi singkat cara deploy.','freelance_proyek','remote','Jakarta',NULL,NULL,1,6,'minggu',12,3000000,3500000,'proyek','Menguasai HTML, CSS, dan JavaScript.\nPernah membuat minimal satu situs responsif.\nTerbiasa memakai Git.','[\"D3\",\"D4\",\"S1\"]','2026-11-26','publik',NULL,1,'2026-10-28 09:00:00','2026-10-28 09:00:00','2026-10-28 09:00:00','2026-10-28 09:00:00'),
(6,6,'Crew Event Festival Kampus','Mengatur alur pengunjung di area panggung.\nMembantu registrasi peserta.\nMenyiapkan dan merapikan perlengkapan acara.','part_time','onsite','Bandung','Sumur Bandung','Jl. Asia Afrika, Sumur Bandung, Bandung',0,2,'hari',16,150000,NULL,'hari','Sehat dan siap bekerja di luar ruangan.\nBersedia mengikuti briefing Jumat malam (daring).\nPengalaman kepanitiaan menjadi nilai tambah.',NULL,'2026-11-08','publik',NULL,1,'2026-10-25 09:00:00','2026-10-25 09:00:00','2026-10-25 09:00:00','2026-10-25 09:00:00'),
(7,7,'Admin Media Sosial Toko Kue','Membalas pesan pelanggan di Instagram dan WhatsApp Business.\nMengunggah dua konten per minggu.','part_time','remote','Bandung',NULL,NULL,0,3,'bulan',10,800000,NULL,'bulan','Aktif di media sosial.\nTeliti dalam mencatat pesanan.',NULL,'2026-12-03','draft',NULL,NULL,NULL,NULL,'2026-10-28 09:00:00','2026-10-28 09:00:00'),
(8,8,'Enumerator Survei Lapangan','Mewawancarai responden UMKM dengan kuesioner digital.\nMengunggah hasil wawancara setiap hari.','freelance_proyek','onsite','Bandung','Coblong','Kawasan Dago, Bandung',0,2,'minggu',8,100000,NULL,'hari','Komunikatif.\nMemiliki ponsel Android.\nBersedia berkeliling di area Dago.',NULL,'2026-11-20','menunggu_moderasi',NULL,NULL,NULL,NULL,'2026-10-28 09:00:00','2026-10-28 09:00:00'),
(9,9,'Penjaga Booth Pameran','Menjaga booth dan menjelaskan produk kepada pengunjung.\nPelamar wajib membayar biaya pendaftaran Rp50.000 untuk seragam.','part_time','onsite','Bandung','Sumur Bandung','Area pameran Jl. Braga, Bandung',0,1,'minggu',24,120000,NULL,'hari','Berpenampilan rapi.\nKomunikatif.',NULL,'2026-11-10','ditolak','Indikasi penipuan atau meminta biaya dari pelamar',1,'2026-10-23 09:00:00',NULL,'2026-10-23 09:00:00','2026-10-23 09:00:00'),
(10,1,'Tutor Bahasa Inggris SD','Mengajar bahasa Inggris dasar kelas 4–6.\nMenyiapkan permainan edukatif.','part_time','onsite','Bandung','Coblong','Jl. Tubagus Ismail, Coblong, Bandung',0,2,'bulan',4,45000,NULL,'jam','Mahasiswa aktif.\nNilai bahasa Inggris baik.',NULL,'2026-10-19','ditutup',NULL,1,'2026-09-19 09:00:00','2026-09-19 09:00:00','2026-09-19 09:00:00','2026-09-19 09:00:00'),
(11,1,'Admin Pendaftaran Siswa','Melayani pendaftaran siswa baru di meja depan.\nMencatat data pendaftar ke sistem.','part_time','onsite','Bandung','Coblong','Jl. Tubagus Ismail, Coblong, Bandung',0,2,'bulan',8,40000,NULL,'jam',NULL,NULL,'2026-11-28','draft',NULL,NULL,NULL,NULL,'2026-10-28 09:00:00','2026-10-28 09:00:00'),
(12,1,'Tutor Fisika SMA','Mengajar fisika kelas 10–12.\nMenyusun ringkasan materi per bab.','part_time','onsite','Bandung','Coblong','Jl. Tubagus Ismail, Coblong, Bandung',0,3,'bulan',8,55000,NULL,'jam','Mahasiswa aktif semester 3 ke atas.\nMenguasai fisika SMA.',NULL,'2026-11-24','menunggu_moderasi',NULL,NULL,NULL,NULL,'2026-10-29 09:00:00','2026-10-29 09:00:00'),
(13,1,'Pengajar Kelas Persiapan UTBK','Mengajar kelas persiapan UTBK.','part_time','hybrid','Bandung','Coblong','Jl. Tubagus Ismail, Coblong, Bandung',0,4,'bulan',4,60000,NULL,'jam','Pernah lolos UTBK.',NULL,'2026-12-08','ditolak','Informasi tidak lengkap/tidak konsisten: job desk terlalu singkat',1,'2026-10-22 09:00:00',NULL,'2026-10-22 09:00:00','2026-10-22 09:00:00');
/*!40000 ALTER TABLE `lowongan` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `jadwal_lowongan` WRITE;
/*!40000 ALTER TABLE `jadwal_lowongan` DISABLE KEYS */;
INSERT INTO `jadwal_lowongan` (`id`, `lowongan_id`, `hari`, `slot`) VALUES (1,1,'selasa','sore'),
(2,1,'kamis','sore'),
(3,3,'sabtu','siang'),
(4,3,'sabtu','sore'),
(5,3,'minggu','siang'),
(6,3,'minggu','sore'),
(7,4,'senin','malam'),
(8,4,'rabu','malam'),
(9,4,'jumat','malam'),
(10,6,'sabtu','pagi'),
(11,6,'sabtu','siang'),
(12,6,'minggu','pagi'),
(13,6,'minggu','siang'),
(14,7,'senin','malam'),
(15,7,'selasa','malam'),
(16,7,'rabu','malam'),
(17,7,'kamis','malam'),
(18,7,'jumat','malam'),
(19,8,'sabtu','pagi'),
(20,8,'sabtu','siang'),
(21,9,'jumat','siang'),
(22,9,'jumat','sore'),
(23,9,'sabtu','siang'),
(24,9,'sabtu','sore'),
(25,9,'minggu','siang'),
(26,9,'minggu','sore'),
(27,10,'rabu','sore'),
(28,11,'senin','siang'),
(29,11,'rabu','siang'),
(30,12,'senin','sore'),
(31,12,'kamis','sore'),
(32,13,'sabtu','pagi');
/*!40000 ALTER TABLE `jadwal_lowongan` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `lamaran` WRITE;
/*!40000 ALTER TABLE `lamaran` DISABLE KEYS */;
INSERT INTO `lamaran` (`id`, `lowongan_id`, `mahasiswa_id`, `pesan`, `tautan_portofolio`, `cv_file`, `status`, `catatan_employer`, `dikirim_pada`, `created_at`, `updated_at`) VALUES (1,1,1,'Saya mahasiswa Sistem Informasi semester 7 dengan pengalaman dua tahun mengajar les privat matematika SMP. Selasa dan Kamis sore kosong sepanjang semester ini.','https://portofolio.sptjp.test/reza','lamaran/cv/6ae2c73ac268f-cv.pdf','ditinjau',NULL,'2026-10-27 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(2,4,1,'Terbiasa mengolah data di Google Sheets untuk organisasi himpunan. Malam hari Senin, Rabu, dan Jumat selalu kosong.',NULL,NULL,'dikirim',NULL,'2026-10-28 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(3,2,2,'Portofolio desain feed untuk dua UMKM kuliner sudah saya lampirkan. Biasa memakai Figma untuk desain konten mingguan.','https://portofolio.sptjp.test/nadia','lamaran/cv/6ae2c73ac31bd-cv.pdf','diterima',NULL,'2026-10-25 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(4,1,2,'Pernah menjadi asisten pengajar matematika di bimbel kampus selama satu semester dan terbiasa membuat latihan soal.',NULL,'lamaran/cv/6ae2c73ac379d-cv.pdf','dikirim',NULL,'2026-10-28 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(5,1,4,'Saya menguasai matematika dasar dan terbiasa mengajar adik kelas di organisasi kampus setiap Selasa sore.',NULL,NULL,'dikirim',NULL,'2026-09-29 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34');
/*!40000 ALTER TABLE `lamaran` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `verifikasi` WRITE;
/*!40000 ALTER TABLE `verifikasi` DISABLE KEYS */;
INSERT INTO `verifikasi` (`id`, `user_id`, `jenis`, `periode_semester_id`, `ktm_file`, `jenis_bukti_aktif`, `bukti_aktif_file`, `dokumen_legalitas_file`, `status`, `alasan_penolakan`, `catatan`, `diperiksa_oleh`, `diajukan_pada`, `diputuskan_pada`, `created_at`, `updated_at`) VALUES (1,2,'awal',2,'verifikasi/ktm/6ae2c7371c14d-ktm-reza.png','krs','verifikasi/bukti/6ae2c7371da3b-krs.pdf',NULL,'disetujui',NULL,NULL,1,'2026-09-03 00:00:00','2026-09-04 00:00:00','2026-10-29 11:10:31','2026-10-29 11:10:31'),
(2,3,'awal',2,'verifikasi/ktm/6ae2c73762fda-ktm-nadia.png','krs','verifikasi/bukti/6ae2c737630ca-krs.pdf',NULL,'disetujui',NULL,NULL,1,'2026-09-03 00:00:00','2026-09-04 00:00:00','2026-10-29 11:10:31','2026-10-29 11:10:31'),
(3,4,'awal',2,'verifikasi/ktm/6ae2c737a7aba-ktm-fajar.png','krs','verifikasi/bukti/6ae2c737a7bc3-krs.pdf',NULL,'pending',NULL,NULL,NULL,'2026-10-27 11:10:31',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(4,5,'awal',NULL,'verifikasi/ktm/6ae2c737ed04e-ktm-sinta.png','krs','verifikasi/bukti/6ae2c737ed146-krs.pdf',NULL,'disetujui',NULL,NULL,1,'2026-04-01 00:00:00','2026-04-02 00:00:00','2026-10-29 11:10:31','2026-10-29 11:10:31'),
(5,5,'re_verifikasi',2,NULL,'surat_aktif','verifikasi/bukti/6ae2c737ed620-surat-aktif.pdf',NULL,'pending',NULL,NULL,NULL,'2026-10-26 11:10:31',NULL,'2026-10-29 11:10:31','2026-10-29 11:10:31'),
(6,6,'awal',2,'verifikasi/ktm/6ae2c7383b81e-ktm-bima.png','krs','verifikasi/bukti/6ae2c7383b937-krs-lama.pdf',NULL,'ditolak','Bukti aktif bukan semester berjalan',NULL,1,'2026-10-09 11:10:32','2026-10-10 11:10:32','2026-10-29 11:10:32','2026-10-29 11:10:32'),
(7,7,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c7387dd54-legalitas.pdf','disetujui',NULL,NULL,1,'2026-08-14 11:10:32','2026-08-15 11:10:32','2026-10-29 11:10:32','2026-10-29 11:10:32'),
(8,8,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c738c1e33-legalitas.pdf','disetujui',NULL,NULL,1,'2026-07-10 11:10:32','2026-07-11 11:10:32','2026-10-29 11:10:32','2026-10-29 11:10:32'),
(9,9,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c739124fb-legalitas.pdf','disetujui',NULL,NULL,1,'2026-08-24 11:10:33','2026-08-25 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(10,10,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c73956096-legalitas.pdf','disetujui',NULL,NULL,1,'2026-06-20 11:10:33','2026-06-21 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(11,11,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c7399c376-legalitas.pdf','disetujui',NULL,NULL,1,'2026-09-08 11:10:33','2026-09-09 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(12,12,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c739dff81-legalitas.pdf','disetujui',NULL,NULL,1,'2026-09-03 11:10:33','2026-09-04 11:10:33','2026-10-29 11:10:33','2026-10-29 11:10:33'),
(13,13,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c73a2ed0a-legalitas.pdf','pending',NULL,NULL,NULL,'2026-10-28 11:10:34',NULL,'2026-10-29 11:10:34','2026-10-29 11:10:34'),
(14,14,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c73a741c1-legalitas.pdf','disetujui',NULL,NULL,1,'2026-09-18 11:10:34','2026-09-19 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34'),
(15,15,'awal',NULL,NULL,NULL,NULL,'verifikasi/legalitas/6ae2c73ab7f37-legalitas.pdf','disetujui',NULL,NULL,1,'2026-09-23 11:10:34','2026-09-24 11:10:34','2026-10-29 11:10:34','2026-10-29 11:10:34');
/*!40000 ALTER TABLE `verifikasi` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


SET FOREIGN_KEY_CHECKS=1;
