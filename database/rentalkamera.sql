-- Database: rentalkamera (Rental Kamera - Laravel)
-- Import lewat phpMyAdmin/HeidiSQL (Laragon). Login admin: admin@rentalkamera.test / admin123

CREATE DATABASE IF NOT EXISTS `rentalkamera` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `rentalkamera`;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `layanans`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `artikels`;
DROP TABLE IF EXISTS `galeris`;
DROP TABLE IF EXISTS `profils`;
DROP TABLE IF EXISTS `ulasans`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `layanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int unsigned NOT NULL,
  `durasi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `varian` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `ringkasan` varchar(300) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `keterangan` varchar(300) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `profils` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(150) NOT NULL,
  `tagline` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `visi` varchar(500) NOT NULL,
  `misi` varchar(1000) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `telepon` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ulasans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `layanan_id` bigint unsigned NOT NULL,
  `nama` varchar(60) NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `komentar` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ulasans_layanan_id_foreign` (`layanan_id`),
  CONSTRAINT `ulasans_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`,`batch`) VALUES
('2026_10_07_000000_create_layanans_table',1),
('2026_12_03_000001_create_users_table',1),
('2026_12_03_000002_create_artikels_table',1),
('2026_12_03_000003_create_galeris_table',1),
('2026_12_03_000004_create_profils_table',1),
('2026_12_04_000001_tambah_opsi_dan_ulasan',1);

INSERT INTO `layanans` (`nama_layanan`,`kategori`,`deskripsi`,`harga`,`durasi`,`gambar`,`warna`,`varian`,`created_at`,`updated_at`) VALUES
('Sewa Kamera DSLR','Kamera','Sewa kamera DSLR untuk foto event, produk, dan keperluan harian.',150000,'per hari','images/layanan1.jpg','Hitam,Silver','Body only,Kit lensa','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Kamera Mirrorless','Kamera','Kamera mirrorless ringkas dengan kualitas foto dan video tinggi.',200000,'per hari','images/layanan2.jpg','Hitam,Silver','Body only,Kit lensa','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Action Cam','Kamera','Action cam tahan guncangan untuk travel, olahraga, dan vlog.',75000,'per hari','images/layanan3.jpg','Hitam,Silver','Body only,Kit lensa','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Lensa Wide','Lensa','Lensa sudut lebar untuk lanskap, interior, dan foto grup.',100000,'per hari','images/layanan4.jpg','Hitam,Putih','Standar,Dengan filter','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Lensa Telephoto','Lensa','Lensa tele untuk objek jauh seperti wisuda, konser, dan olahraga.',125000,'per hari','images/layanan5.jpg','Hitam,Putih','Standar,Dengan filter','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Lensa Macro','Lensa','Lensa macro untuk foto detail produk dan objek kecil.',100000,'per hari','images/layanan6.jpg','Hitam,Putih','Standar,Dengan filter','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Lighting (Flash External)','Lighting','Flash eksternal untuk menambah pencahayaan saat foto.',50000,'per hari','images/layanan7.jpg','Hitam','Flash saja,Dengan stand','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Audio (Mic Clip-on)','Audio','Mic clip-on untuk rekaman suara jernih saat wawancara dan vlog.',50000,'per hari','images/layanan8.jpg','Hitam,Putih','Mic saja,Dengan windscreen','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa Gimbal & Stabilizer','Stabilizer','Gimbal agar hasil video stabil dan halus saat bergerak.',100000,'per hari','images/layanan9.jpg','Hitam,Abu-abu','Standar,Dengan tripod','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Sewa iPhone','Kamera','iPhone untuk foto dan video praktis dengan kualitas bagus.',150000,'per hari','images/layanan10.jpg','Hitam,Silver','Body only,Kit lensa','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Paket Sewa Produksi','Paket','Paket lengkap kamera, lensa, lighting, dan audio untuk satu produksi.',500000,'per hari','images/layanan11.jpg','Hitam','Paket basic,Paket lengkap','2026-12-03 10:00:00','2026-12-03 10:00:00');

INSERT INTO `users` (`name`,`email`,`password`,`created_at`,`updated_at`) VALUES
('Administrator','admin@rentalkamera.test','$2y$12$ldaEs/hU5Kzd1iUT7fh1kuvOJ7qXKweFaCm6L5bbwEQJQR1Ai8PIa','2026-12-03 10:00:00','2026-12-03 10:00:00');

INSERT INTO `artikels` (`judul`,`penulis`,`ringkasan`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES
('Tips Memilih Kamera untuk Pemula','Tim Rental Kamera','Bingung memilih antara DSLR dan mirrorless? Ini panduan singkat untuk pemula.','Kamera DSLR cocok bagi yang ingin ergonomi klasik dan baterai awet, sedangkan mirrorless lebih ringkas dan unggul untuk video. Tentukan dulu kebutuhan: foto produk, event, atau konten harian, lalu sesuaikan dengan anggaran sewa Anda.','images/layanan1.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Kapan Perlu Menyewa Lensa Telephoto?','Tim Rental Kamera','Lensa tele membuat objek jauh terasa dekat. Kenali situasi yang paling membutuhkannya.','Lensa telephoto sangat berguna untuk wisuda, konser, dan olahraga karena Anda tidak perlu mendekat ke objek. Sewa saja saat dibutuhkan agar lebih hemat dibanding membeli.','images/layanan5.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Cara Membuat Video Stabil dengan Gimbal','Tim Rental Kamera','Video goyang bikin penonton tidak nyaman. Gimbal adalah solusi paling praktis.','Gimbal menjaga kamera tetap stabil saat Anda berjalan atau bergerak. Pastikan kamera sudah diseimbangkan sebelum merekam dan gunakan langkah kaki yang pelan.','images/layanan9.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Pentingnya Audio Jernih untuk Vlog','Tim Rental Kamera','Penonton lebih toleran pada gambar biasa daripada suara yang buruk.','Mic clip-on murah untuk disewa dan membuat suara wawancara atau vlog jauh lebih jernih. Letakkan mic sekitar 15 cm dari mulut dan hindari ruangan yang bergema.','images/layanan8.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Paket Sewa Produksi: Apa Saja Isinya?','Tim Rental Kamera','Satu paket lengkap untuk sekali produksi tanpa repot mencari alat satu per satu.','Paket sewa produksi berisi kamera, lensa, lighting, dan audio. Cocok untuk company profile, iklan produk, atau film pendek dengan jadwal shooting yang padat.','images/layanan11.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00');

INSERT INTO `galeris` (`judul`,`keterangan`,`gambar`,`created_at`,`updated_at`) VALUES
('Kamera DSLR','Koleksi kamera DSLR siap sewa.','images/layanan1.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Kamera Mirrorless','Mirrorless ringkas untuk foto dan video.','images/layanan2.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Action Cam','Action cam untuk travel dan olahraga.','images/layanan3.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Lensa Wide','Lensa sudut lebar untuk lanskap dan interior.','images/layanan4.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Gimbal','Gimbal untuk video yang stabil.','images/layanan9.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00'),
('Paket Produksi','Paket lengkap untuk satu produksi.','images/layanan11.jpg','2026-12-03 10:00:00','2026-12-03 10:00:00');

INSERT INTO `profils` (`nama_perusahaan`,`tagline`,`deskripsi`,`visi`,`misi`,`alamat`,`telepon`,`email`,`created_at`,`updated_at`) VALUES
('Rental Kamera','Alat foto lengkap untuk shooting besok pagi.','Rental Kamera menyewakan kamera dan perlengkapan fotografi serta videografi. Kami melayani kreator konten, fotografer, dan videografer, dari produksi kecil sampai besar. Pilihan kami mencakup kamera DSLR, mirrorless, dan sinema, lalu lensa, tripod, lighting, gimbal, serta audio recorder.','Menjadi tempat sewa perlengkapan foto dan video yang paling dipercaya kreator di Yogyakarta.','Menyediakan alat berkualitas dan terawat, harga sewa transparan, serta pelayanan cepat untuk setiap kebutuhan produksi.','Jl. Godean Km. 6 Ngabean, Nogotirto, Gamping, Sleman, Yogyakarta 55292','0858-9497-6193','halo@rentalkamera.test','2026-12-03 10:00:00','2026-12-03 10:00:00');

INSERT INTO `ulasans` (`layanan_id`,`nama`,`rating`,`komentar`,`created_at`,`updated_at`) VALUES
(1,'Rina',5,'Alatnya bersih dan berfungsi baik, hasil fotonya tajam.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(1,'Budi',4,'Proses sewa cepat, hanya perlu menunggu sebentar saat pengambilan.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(2,'Budi',4,'Proses sewa cepat, hanya perlu menunggu sebentar saat pengambilan.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(2,'Sari',5,'Sangat membantu untuk shooting produk saya. Pasti sewa lagi.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(3,'Sari',5,'Sangat membantu untuk shooting produk saya. Pasti sewa lagi.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(3,'Dimas',4,'Harga sewa sesuai dan alatnya terawat.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(4,'Dimas',4,'Harga sewa sesuai dan alatnya terawat.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(4,'Rina',5,'Alatnya bersih dan berfungsi baik, hasil fotonya tajam.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(5,'Rina',5,'Alatnya bersih dan berfungsi baik, hasil fotonya tajam.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(5,'Budi',4,'Proses sewa cepat, hanya perlu menunggu sebentar saat pengambilan.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(6,'Budi',4,'Proses sewa cepat, hanya perlu menunggu sebentar saat pengambilan.','2026-12-03 10:00:00','2026-12-03 10:00:00'),
(6,'Sari',5,'Sangat membantu untuk shooting produk saya. Pasti sewa lagi.','2026-12-03 10:00:00','2026-12-03 10:00:00');

SET FOREIGN_KEY_CHECKS=1;