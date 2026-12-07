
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

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_03sifm002_dev` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_03sifm002_dev`;
DROP TABLE IF EXISTS `artikels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artikels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `penulis` varchar(255) NOT NULL DEFAULT 'Admin',
  `status` varchar(255) NOT NULL DEFAULT 'publish',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikels_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `artikels` DISABLE KEYS */;
INSERT INTO `artikels` VALUES
(1,'5 Tips Merawat Buket Bunga Agar Tahan Lama','5-tips-merawat-buket-bunga-agar-tahan-lama','Buket bunga segar bisa bertahan lebih lama kalau dirawat dengan benar. Langkah pertama, segera lepaskan wrapping dan masukkan tangkai ke dalam vas berisi air bersih.\n\nPotong ujung tangkai secara miring sekitar 2 cm setiap dua hari sekali agar penyerapan air tetap lancar. Buang juga daun yang terendam air karena dapat membuat air cepat keruh.\n\nLetakkan bunga di tempat sejuk, jauh dari sinar matahari langsung, kipas angin, dan buah-buahan yang sudah matang. Ganti air setiap hari dan tambahkan sedikit gula atau sachet pengawet bunga.','artikel/tips-merawat-buket.jpg','Admin Florelle','publish','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(2,'Arti Warna Mawar dan Kapan Waktu Tepat Memberikannya','arti-warna-mawar-dan-kapan-waktu-tepat-memberikannya','Setiap warna mawar punya makna tersendiri. Mawar merah melambangkan cinta yang mendalam, cocok untuk pasangan. Mawar putih melambangkan ketulusan dan awal yang baru, sering dipilih untuk pernikahan.\n\nMawar pink menyiratkan rasa terima kasih dan kekaguman, sedangkan mawar kuning melambangkan persahabatan dan keceriaan. Pilih warna yang sesuai agar pesan di balik bunga tersampaikan dengan tepat.','artikel/arti-warna-mawar.jpg','Admin Florelle','publish','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(3,'Rekomendasi Bunga untuk Hadiah Wisuda','rekomendasi-bunga-untuk-hadiah-wisuda','Wisuda adalah momen yang hanya terjadi sekali, jadi hadiah bunga sebaiknya berkesan. Bunga matahari dipilih banyak orang karena warnanya cerah dan melambangkan semangat serta harapan.\n\nUntuk tampilan lebih elegan, kombinasikan mawar, gerbera, dan baby breath. Kami juga menyediakan paket buket satuan hingga paket massal untuk wisuda satu angkatan.','artikel/bunga-wisuda.jpg','Admin Florelle','publish','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(4,'Cara Memilih Bunga Papan yang Tepat untuk Acara','cara-memilih-bunga-papan-yang-tepat-untuk-acara','Bunga papan biasa dikirim untuk ucapan selamat, pembukaan usaha, maupun belasungkawa. Tentukan dulu jenis acaranya karena akan memengaruhi pilihan warna dan kata-kata pada papan.\n\nUntuk ucapan selamat pilih warna cerah seperti pink, kuning, dan oranye. Untuk duka cita, gunakan dominasi warna putih. Pastikan alamat dan jam pengiriman jelas agar bunga tiba sebelum acara dimulai.','artikel/memilih-bunga-papan.jpg','Admin Florelle','publish','2026-12-07 14:03:17','2026-12-07 14:03:17');
/*!40000 ALTER TABLE `artikels` ENABLE KEYS */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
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

/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
DROP TABLE IF EXISTS `galeris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeris` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `galeris` DISABLE KEYS */;
INSERT INTO `galeris` VALUES
(1,'Buket Mawar Merah','Dirangkai untuk perayaan anniversary.','galeri/galeri-1.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(2,'Dekorasi Pelaminan','Konsep rustic dengan bunga putih.','galeri/galeri-2.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(3,'Bunga Papan Pembukaan Toko','Ucapan selamat untuk pelanggan setia kami.','galeri/galeri-3.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(4,'Buket Wisuda','Bunga matahari untuk para wisudawan.','galeri/galeri-4.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(5,'Rangkaian Meja Tulip','Mempercantik ruang tamu.','galeri/galeri-5.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(6,'Hampers Valentine','Bunga dan cokelat spesial.','galeri/galeri-6.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(7,'Workshop Merangkai Bunga','Belajar membuat buket bersama.','galeri/galeri-7.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(8,'Suasana Toko','Pilihan bunga segar setiap hari.','galeri/galeri-8.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17');
/*!40000 ALTER TABLE `galeris` ENABLE KEYS */;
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

/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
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

/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_09_28_121211_create_projects_table',1),
(5,'2026_11_16_115329_tambah_kolom_users',1),
(6,'2026_11_16_120819_create_personal_access_tokens_table',1),
(7,'2026_12_08_000001_create_produks_table',1),
(8,'2026_12_08_000002_create_artikels_table',1),
(9,'2026_12_08_000003_create_galeris_table',1),
(10,'2026_12_08_000004_create_profil_perusahaans_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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

/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
DROP TABLE IF EXISTS `produks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `harga` bigint(20) unsigned NOT NULL DEFAULT 0,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `produks` DISABLE KEYS */;
INSERT INTO `produks` VALUES
(1,'Buket Mawar Merah Romantis','Buket',185000,12,'Buket 12 tangkai mawar merah segar dengan wrapping kertas premium dan pita satin. Cocok untuk anniversary dan hari spesial pasangan.','produk/buket-mawar-merah.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(2,'Buket Pink Pastel','Buket',165000,15,'Perpaduan mawar pink, lisianthus, dan baby breath dengan nuansa pastel lembut. Favorit untuk hadiah ulang tahun.','produk/buket-pink-pastel.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(3,'Buket Wisuda Matahari','Buket',150000,20,'Bunga matahari ceria dengan aksen daun eucalyptus. Pilihan terbaik untuk ucapan selamat wisuda.','produk/buket-wisuda-matahari.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(4,'Money Bouquet Mawar','Buket',300000,6,'Buket uang dengan hiasan mawar. Nominal uang bisa disesuaikan dengan permintaan pemesan.','produk/money-bouquet.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(5,'Bunga Papan Congratulations','Bunga Papan',450000,8,'Bunga papan ucapan selamat ukuran standar (2x1,5 m) dengan bunga segar pilihan. Gratis kartu ucapan.','produk/papan-congratulations.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(6,'Bunga Papan Duka Cita','Bunga Papan',475000,5,'Bunga papan turut berduka cita dengan rangkaian bunga putih yang anggun dan penuh ketulusan.','produk/papan-duka-cita.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(7,'Standing Flower Wedding','Standing Flower',650000,4,'Standing flower untuk dekorasi pernikahan dengan mawar putih, hydrangea, dan daun-daun pilihan.','produk/standing-wedding.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(8,'Rangkaian Meja Tulip','Bunga Meja',220000,9,'Rangkaian bunga tulip dalam vas kaca untuk mempercantik meja ruang tamu atau meja kerja.','produk/meja-tulip.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(9,'Hampers Bunga & Cokelat','Hampers',275000,10,'Hampers berisi buket mini, cokelat premium, dan kartu ucapan. Manis untuk hadiah orang tersayang.','produk/hampers-cokelat.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(10,'Dried Flower Box','Hampers',195000,3,'Kotak berisi bunga kering tahan lama, dekoratif dan awet berbulan-bulan.','produk/dried-flower-box.jpg','tersedia','2026-12-07 14:03:17','2026-12-07 14:03:17');
/*!40000 ALTER TABLE `produks` ENABLE KEYS */;
DROP TABLE IF EXISTS `profil_perusahaans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_perusahaans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_usaha` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `tentang` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `jam_operasional` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `profil_perusahaans` DISABLE KEYS */;
INSERT INTO `profil_perusahaans` VALUES
(1,'Florelle Florist','Rangkai momen indahmu dengan bunga segar','Florelle Florist adalah toko bunga yang melayani pemesanan buket, bunga papan, standing flower, hampers, dan dekorasi acara. Kami memilih bunga segar setiap hari dan merangkainya dengan sepenuh hati agar setiap momen spesial Anda semakin berkesan.\n\nBerawal dari usaha kecil di rumah, kini kami melayani pesanan untuk ulang tahun, wisuda, pernikahan, hingga acara perusahaan dengan pengiriman ke seluruh wilayah sekitar.','Menjadi toko bunga pilihan utama yang menghadirkan kebahagiaan melalui rangkaian bunga berkualitas.','Menyediakan bunga segar dengan kualitas terbaik.\nMerangkai setiap pesanan dengan desain yang rapi dan kreatif.\nMemberikan pelayanan ramah dan pengiriman tepat waktu.\nMenawarkan harga yang terjangkau untuk semua kalangan.','Jl. Raya Pamulang No. 12, Tangerang Selatan, Banten','0812-3456-7890','6281234567890','halo@florelle.test','florelle.florist','Setiap hari, 08.00 - 20.00 WIB','profil/toko.jpg','2026-12-07 14:03:17','2026-12-07 14:03:17');
/*!40000 ALTER TABLE `profil_perusahaans` ENABLE KEYS */;
DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `teknologi` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'selesai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES
(1,'Dekorasi Pelaminan Mawar Putih','Dekorasi pelaminan sederhana dengan dominasi mawar putih dan baby breath untuk resepsi 200 tamu.','Mawar putih & baby breath','portofolio/pelaminan-mawar-putih.jpg','selesai','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(2,'Rangkaian Bunga Seminar Nasional','Rangkaian bunga meja dan standing flower untuk seminar nasional di aula kampus.','Gerbera & krisan','portofolio/seminar-nasional.jpg','selesai','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(3,'Backdrop Lamaran Pastel','Backdrop lamaran bertema pastel lembut, lengkap dengan hand bouquet pengantin.','Peony & lisianthus','portofolio/backdrop-lamaran.jpg','selesai','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(4,'Bunga Papan Grand Opening Kafe','Pengerjaan 20 bunga papan ucapan selamat untuk pembukaan kafe baru.','Bunga papan campuran','portofolio/grand-opening-kafe.jpg','selesai','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(5,'Dekorasi Wisuda Fakultas','Paket buket wisuda massal dan photobooth bunga untuk acara wisuda fakultas.','Bunga matahari & mawar','portofolio/wisuda-fakultas.jpg','selesai','2026-12-07 14:03:17','2026-12-07 14:03:17'),
(6,'Dekorasi Gala Dinner','Centerpiece meja bundar untuk gala dinner perusahaan (sedang dalam pengerjaan).','Anggrek & mawar merah','portofolio/gala-dinner.jpg','In Progress','2026-12-07 14:03:17','2026-12-07 14:03:17');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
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

/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Dr. Madisen Haag MD','herman.jason@example.com','2026-12-07 14:03:16','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','PeUmi7RQWM','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(2,'Joany Hickle','quinton67@example.com','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','SeW6v6JpPI','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(3,'Aurelie Gusikowski','twila75@example.org','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','P0bAnaMmlA','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(4,'Ms. Elmira Gislason PhD','qbosco@example.org','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','XkBHgVqBlS','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(5,'Daren Lueilwitz','lzieme@example.org','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','kE4Yznsowz','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(6,'Kaylee Thompson V','klocko.adriana@example.org','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','N945OMYRqU','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(7,'Nikita Schuppe','diego08@example.com','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','bXUFnzjHuo','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(8,'Jailyn Boyle','anthony06@example.org','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','BrQrpW1leq','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(9,'Arianna Schimmel','douglas.devin@example.net','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','imUh5uBMa6','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(10,'Annabell Wiza','hal.heller@example.com','2026-12-07 14:03:17','$2y$12$gQ5uoDYfG55R8M1RkfSvU.B5bWAOxPkAqmZah.CfK8yJoMa6i8wFK','8npYlPPl2i','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(11,'silky','silky@example.com','2026-12-07 14:03:17','$2y$12$Eex2LWdGHoMQcbLuYuBunOa6zIDrFmAGL7ar7s.5O4yR0RmWDcR.G','SrWddTpc3S','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,NULL),
(12,'Admin Florelle','admin@florelle.test','2026-12-07 14:03:17','$2y$12$Ngr9HwGurh8N7neaAg4heOhINe4kQuJjS2jx9atQ8k4X70Li3TrGS','swcH2mOIu3','2026-12-07 14:03:17','2026-12-07 14:03:17',NULL,NULL,'admin');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

