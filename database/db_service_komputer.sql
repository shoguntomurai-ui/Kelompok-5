-- =============================================================================
-- TECHCARE — COMPUTER & LAPTOP SERVICE INFORMATION SYSTEM
-- File SQL Setup Database & Data Awal (Konsisten dengan Migration & Seeder Laravel)
-- Nama Database : db_service_komputer
-- DBMS          : MySQL / MariaDB (XAMPP / phpMyAdmin)
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `db_service_komputer`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_service_komputer`;

-- -----------------------------------------------------------------------------
-- 1. Tabel `users` (Admin & Teknisi Pengelola Sistem)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `service_request_status_histories`;
DROP TABLE IF EXISTS `service_requests`;
DROP TABLE IF EXISTS `portfolio_items`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `service_categories`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'admin',
  `phone` varchar(30) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Tabel Sistem Laravel (`cache`, `jobs`, `migrations`)
-- -----------------------------------------------------------------------------
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. Tabel `service_categories` (Kategori Layanan Servis)
-- -----------------------------------------------------------------------------
CREATE TABLE `service_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(60) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. Tabel `services` (Daftar Layanan Servis Komputer & Laptop)
--    Relasi: Many-to-One ke `service_categories`
-- -----------------------------------------------------------------------------
CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `short_description` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `device_type` varchar(30) NOT NULL DEFAULT 'Semua',
  `estimated_price_min` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estimated_price_max` decimal(12,2) DEFAULT NULL,
  `estimated_duration` varchar(80) NOT NULL,
  `warranty_period` varchar(80) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_service_category_id_is_active_index` (`service_category_id`, `is_active`),
  KEY `services_is_featured_index` (`is_featured`),
  CONSTRAINT `services_service_category_id_foreign`
    FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. Tabel `portfolio_items` (Portofolio Pekerjaan Servis)
--    Relasi: Many-to-One ke `services`
-- -----------------------------------------------------------------------------
CREATE TABLE `portfolio_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` bigint UNSIGNED NOT NULL,
  `title` varchar(160) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `device_name` varchar(120) NOT NULL,
  `device_type` varchar(30) NOT NULL,
  `problem_summary` text NOT NULL,
  `solution_summary` text NOT NULL,
  `technician_note` text DEFAULT NULL,
  `completion_duration` varchar(80) DEFAULT NULL,
  `completed_at` date NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `portfolio_items_slug_unique` (`slug`),
  KEY `portfolio_items_service_id_is_featured_index` (`service_id`, `is_featured`),
  CONSTRAINT `portfolio_items_service_id_foreign`
    FOREIGN KEY (`service_id`) REFERENCES `services` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. Tabel `service_requests` (Permintaan / Booking Servis Pelanggan)
--    Relasi: Many-to-One ke `services`
-- -----------------------------------------------------------------------------
CREATE TABLE `service_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(30) NOT NULL,
  `service_id` bigint UNSIGNED NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_whatsapp` varchar(30) NOT NULL,
  `customer_email` varchar(150) DEFAULT NULL,
  `device_type` varchar(30) NOT NULL,
  `device_brand` varchar(80) NOT NULL,
  `device_model` varchar(120) NOT NULL,
  `problem_description` text NOT NULL,
  `preferred_date` date DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `admin_notes` text DEFAULT NULL,
  `estimated_cost` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_requests_booking_code_unique` (`booking_code`),
  KEY `service_requests_status_created_at_index` (`status`, `created_at`),
  KEY `service_requests_service_id_index` (`service_id`),
  CONSTRAINT `service_requests_service_id_foreign`
    FOREIGN KEY (`service_id`) REFERENCES `services` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. Tabel `service_request_status_histories` (Riwayat Perubahan Status Servis)
--    Relasi: Many-to-One ke `service_requests` dan Many-to-One ke `users`
-- -----------------------------------------------------------------------------
CREATE TABLE `service_request_status_histories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_request_id` bigint UNSIGNED NOT NULL,
  `changed_by_user_id` bigint UNSIGNED DEFAULT NULL,
  `previous_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_request_status_histories_service_request_id_index` (`service_request_id`),
  KEY `service_request_status_histories_changed_by_user_id_foreign` (`changed_by_user_id`),
  CONSTRAINT `service_request_status_histories_service_request_id_foreign`
    FOREIGN KEY (`service_request_id`) REFERENCES `service_requests` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `service_request_status_histories_changed_by_user_id_foreign`
    FOREIGN KEY (`changed_by_user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- INSERT DATA AWAL (SEEDER)
-- =============================================================================

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_05_000001_add_role_and_phone_to_users_table', 1),
(5, '2026_11_05_000002_create_service_categories_table', 1),
(6, '2026_11_05_000003_create_services_table', 1),
(7, '2026_11_05_000004_create_portfolio_items_table', 1),
(8, '2026_11_05_000005_create_service_requests_table', 1),
(9, '2026_11_05_000006_create_service_request_status_histories_table', 1);

-- Password untuk kedua akun di bawah adalah: password123
INSERT INTO `users` (`id`, `name`, `email`, `role`, `phone`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator TechCare', 'admin@techcare.id', 'admin', '0812-3456-7890', '2026-11-05 00:00:00', '$2y$12$FIFWzi8IRXpn.Dhp1GWAuunz0wBVRWmKo8m8PQa.ADwAAHYDEambi', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(2, 'Rizky Pratama (Lead Technician)', 'teknisi@techcare.id', 'admin', '0813-9876-5432', '2026-11-05 00:00:00', '$2y$12$FIFWzi8IRXpn.Dhp1GWAuunz0wBVRWmKo8m8PQa.ADwAAHYDEambi', '2026-11-05 00:00:00', '2026-11-05 00:00:00');

INSERT INTO `service_categories` (`id`, `name`, `slug`, `icon`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Perbaikan Perangkat Keras (Hardware)', 'perbaikan-hardware', 'cpu', 'Penanganan kerusakan tingkat komponen pada motherboard, jalur daya IC, layar panel LCD/OLED, keyboard, serta engsel mekanis laptop dan komputer.', 1, 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(2, 'Perawatan & Sistem Pendingin (Thermal)', 'perawatan-thermal', 'thermometer', 'Pembersihan menyeluruh debu heatsink, kipas pendingin, serta penggantian thermal paste dan thermal pad berkualitas tinggi untuk mencegah overheating.', 2, 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(3, 'Upgrade Komponen & Performa', 'upgrade-komponen', 'zap', 'Peningkatan kecepatan perangkat melalui penambahan RAM Dual-Channel, upgrade SSD NVMe generasi terbaru, serta perakitan dan kalibrasi PC.', 3, 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(4, 'Sistem Operasi, Software & Keamanan', 'sistem-operasi-software', 'shield', 'Instalasi ulang sistem operasi terkalibrasi, konfigurasi driver stabil, pembersihan virus/malware, serta perbaikan error Blue Screen of Death (BSOD).', 4, 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(5, 'Penyelamatan Data & Diagnostik Penyimpanan', 'recovery-data-penyimpanan', 'hard-drive', 'Penyelamatan dokumen kerja dan arsip penting dari media penyimpanan SSD/HDD yang mengalami kerusakan logika, partisi hilang, atau gagal baca.', 5, 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00');

INSERT INTO `services` (`id`, `service_category_id`, `name`, `slug`, `short_description`, `description`, `device_type`, `estimated_price_min`, `estimated_price_max`, `estimated_duration`, `warranty_period`, `is_featured`, `is_active`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 1, 'Servis Motherboard & IC Power Laptop Mati Total', 'servis-motherboard-ic-power-laptop', 'Diagnostik skematik dan perbaikan jalur daya motherboard laptop yang mati total, korsleting, atau gagal menyala.', 'Layanan perbaikan tingkat komponen (chip-level repair) untuk mengatasi laptop yang tidak merespons tombol daya, indikator pengisian mati, atau terkena tumpahan cairan.\n\nTahapan pengerjaan meliputi:\n1. Pengukuran tegangan jalur utama (19V/3.3V/5V) menggunakan skematik boardview.\n2. Isolasi titik short-circuit menggunakan kamera termal dan power supply bench.\n3. Penggantian IC Power, MOSFET, kapasitor SMD, atau reprogramming chip BIOS.\n4. Pengujian beban kerja (stress-test) selama minimal 6 jam untuk memastikan kestabilan.', 'Laptop', 350000.00, 950000.00, '2 – 4 Hari Kerja', '60 Hari', 1, 1, '/images/service-motherboard.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(2, 1, 'Penggantian Layar Panel LCD / LED IPS Laptop', 'penggantian-layar-lcd-laptop', 'Penggantian panel layar laptop yang pecah, bergaris, flickering, atau dead-pixel dengan panel presisi setara OEM.', 'Solusi penggantian layar laptop untuk berbagai ukuran (13.3\", 14.0\", 15.6\", hingga 16.0\" rasio 16:10) baik panel standar 60Hz maupun high-refresh-rate 144Hz/165Hz.\n\nSetiap penggantian dilengkapi dengan pemeriksaan kabel fleksibel LVDS/eDP, pembersihan bingkai bezel, pemasangan perekat pull-tab presisi, serta kalibrasi kecerahan dan warna dasar.', 'Laptop', 750000.00, 1850000.00, '2 – 4 Jam', '90 Hari', 1, 1, '/images/service-display.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(3, 1, 'Perbaikan Keyboard Tanam & Rekonstruksi Engsel Casing', 'perbaikan-keyboard-engsel-laptop', 'Penggantian modul keyboard tanam yang menekan sendiri/mati serta perbaikan dudukan baut engsel laptop yang patah.', 'Mengatasi masalah tombol keyboard yang tidak berfungsi, mengetik sendiri (ghost typing), maupun engsel layar yang keras hingga mengangkat dudukan casing.\n\nUntuk penggantian keyboard tanam (riveted palmrest), teknisi melakukan pelepasan dan penyolderan ulang titik keling plastik secara presisi agar sensasi ketikan tetap kokoh seperti bawaan pabrik.', 'Laptop', 250000.00, 650000.00, '1 – 2 Hari Kerja', '60 Hari', 0, 1, '/images/service-hardware.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(4, 1, 'Diagnostik & Perbaikan Komponen PC Desktop / Workstation', 'diagnostik-perbaikan-pc-desktop', 'Pemeriksaan menyeluruh PC Desktop yang gagal booting, restart berulang, no-display, atau kendala Power Supply.', 'Layanan pemeriksaan dan perbaikan komputer meja (PC Desktop, All-in-One, maupun Workstation kantor) yang mengalami gagal POST, bunyi beep error, artefak kartu grafis, atau kegagalan suplai daya PSU.\n\nTermasuk perapian jalur kabel (cable management), pembersihan soket RAM/PCIe, dan pembaruan BIOS motherboard.', 'Komputer', 150000.00, 450000.00, '1 – 2 Hari Kerja', '30 Hari', 0, 1, '/images/service-workstation.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(5, 2, 'Deep Cleaning & Repaste Thermal Paste Premium', 'deep-cleaning-repaste-thermal', 'Perawatan sistem pendingin laptop & PC: pembersihan sirip heatsink, pelumasan fan, dan aplikasi thermal compound konduktivitas tinggi.', 'Debu yang menumpuk pada sirip radiator heatsink dan pasta termal yang mengering menyebabkan suhu prosesor/GPU melonjak hingga >95°C (thermal throttling), membuat kinerja melambat dan kipas berisik.\n\nLayanan ini mencakup pembongkaran unit pendingin, pembersihan ultrasonik/kuas antistatis pada fan dan heatsink, penggantian thermal pad VRM yang aus, serta pengaplikasian thermal paste kelas antusias. Suhu diuji sebelum dan sesudah pengerjaan.', 'Semua', 150000.00, 300000.00, '2 – 3 Jam', '30 Hari', 1, 1, '/images/service-thermal.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(6, 3, 'Upgrade SSD NVMe & Migrasi Sistem Operasi (Cloning)', 'upgrade-ssd-nvme-migrasi-os', 'Pemasangan SSD M.2 NVMe / SATA berkecepatan tinggi beserta pemindahan sistem dan data lama tanpa perlu instal ulang.', 'Tingkatkan waktu booting komputer atau laptop Anda dari hitungan menit menjadi kurang dari 12 detik. Kami membantu memilih tipe SSD (M.2 NVMe PCIe Gen3/Gen4 atau 2.5\" SATA) yang kompatibel dengan motherboard Anda.\n\nSudah termasuk proses cloning partisi sistem operasi, penyelarasan blok 4K (4K alignment), aktivasi fitur TRIM, dan pengujian kecepatan baca/tulis.', 'Semua', 120000.00, 250000.00, '1 – 3 Jam', '30 Hari Jasa (Garansi Resmi Komponen)', 1, 1, '/images/service-upgrade.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(7, 3, 'Upgrade Kapasitas RAM Dual-Channel & Kalibrasi XMP/EXPO', 'upgrade-ram-dual-channel', 'Penambahan modul memori RAM DDR4/DDR5 yang serasi untuk kelancaran multitasking, desain grafis, dan pemrograman.', 'Penambahan kapasitas RAM pada laptop (SO-DIMM) maupun PC Desktop (U-DIMM) dengan pencocokan frekuensi (MHz), voltase, dan CAS Latency agar mode Dual-Channel aktif secara optimal tanpa risiko crash/BSOD.\n\nSetiap keping RAM yang dipasang melewati pengujian MemTest86 untuk menjamin nol kesalahan memori.', 'Semua', 85000.00, 175000.00, '1 – 2 Jam', '30 Hari Jasa', 0, 1, '/images/service-upgrade.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(8, 4, 'Instalasi Ulang Sistem Operasi, Driver & Optimasi Sistem', 'instalasi-ulang-os-optimasi', 'Instalasi bersih sistem operasi Windows/Linux, konfigurasi driver resmi pabrikan, dan penyetelan performa kerja.', 'Mengatasi perangkat yang lambat, terkena kerusakan registri sistem, gagal update, atau sering mengalami Blue Screen.\n\nProses meliputi pencadangan data pengguna pada partisi kerja, pemformatan partisi sistem secara bersih, instalasi OS, pemasangan driver chipset/grafis resmi dari situs pabrikan, serta konfigurasi manajemen daya.', 'Semua', 125000.00, 225000.00, '2 – 4 Jam', '14 Hari', 1, 1, '/images/service-software.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(9, 4, 'Pembersihan Malware, Audit Keamanan & Perbaikan Sistem Corrupt', 'pembersihan-malware-audit-keamanan', 'Penghapusan virus, adware, trojan, serta perbaikan file sistem operasi yang rusak tanpa menghapus data pribadi.', 'Penanganan khusus untuk komputer atau laptop yang terinfeksi program jahat, muncul iklan pop-up berlebih, file tersembunyi, atau utilisasi CPU/Disk mencapai 100% secara tidak wajar.\n\nTeknisi melakukan pemindaian berlapis di lingkungan terisolasi, menghapus persistence script pada startup/task scheduler, dan memulihkan integritas sistem.', 'Semua', 150000.00, 300000.00, '2 – 5 Jam', '14 Hari', 0, 1, '/images/service-software.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(10, 5, 'Recovery Data SSD / Harddisk Terformat & Partisi RAW', 'recovery-data-media-penyimpanan', 'Penyelamatan dokumen kerja, tugas sekolah, foto, dan database dari harddisk eksternal/internal atau SSD yang gagal terbaca.', 'Layanan ekstraksi dan pemulihan data profesional menggunakan metode sector-by-sector disk imaging terlebih dahulu sehingga media asli tetap aman dari kerusakan lebih lanjut.\n\nCocok untuk kasus partisi berubah menjadi RAW, terformat tidak sengaja, struktur folder rusak, atau harddisk dengan bad sector ringan hingga sedang.', 'Semua', 300000.00, 850000.00, '1 – 3 Hari Kerja', 'Jaminan Kerahasiaan Data 100%', 1, 1, '/images/service-recovery.svg', '2026-11-05 00:00:00', '2026-11-05 00:00:00');

INSERT INTO `portfolio_items` (`id`, `service_id`, `title`, `slug`, `device_name`, `device_type`, `problem_summary`, `solution_summary`, `technician_note`, `completion_duration`, `completed_at`, `image_path`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 'Restorasi Jalur Daya 19V & IC Charging ASUS ROG Zephyrus G14', 'restorasi-jalur-daya-asus-rog-zephyrus-g14', 'ASUS ROG Zephyrus G14 GA401', 'Laptop', 'Unit mati total secara tiba-tiba saat digunakan merender video. Indikator lampu pengisian daya tidak menyala sama sekali ketika adaptor dihubungkan.', 'Pemeriksaan kamera termal menemukan kapasitor keramik SMD pada rail utama 19V mengalami short-circuit serta MOSFET input melemah. Dilakukan penggantian komponen SMD dan kalibrasi ulang IC pengisian daya.', 'Setelah perbaikan, laptop diuji menggunakan beban Cinebench R23 selama 4 jam berturut-turut dengan suplai daya stabil 100%.', '2 Hari Kerja', '2026-10-18', '/images/portfolio-motherboard.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(2, 5, 'Overhaul Sistem Pendingin & Thermal Pad Lenovo Legion 5 Pro', 'overhaul-pendingin-lenovo-legion-5-pro', 'Lenovo Legion 5 Pro 16ACH6H', 'Laptop', 'Suhu prosesor mencapai 99°C hanya dalam 10 menit pemakaian aplikasi desain 3D, disertai penurunan frame-rate drastis dan suara kipas sangat bising.', 'Pembongkaran modul heatsink ganda, pembersihan gumpalan debu tebal yang menutup 70% kisi udara, penggantian thermal pad VRAM, serta aplikasi phase-change thermal compound.', 'Suhu rata-rata saat beban penuh turun drastis dari 99°C menjadi 76°C dengan putaran kipas yang jauh lebih senyap.', '3 Jam', '2026-10-22', '/images/portfolio-thermal.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(3, 2, 'Penggantian Panel Layar IPS 100% sRGB Dell XPS 15', 'penggantian-panel-layar-dell-xps-15', 'Dell XPS 15 9520', 'Laptop', 'Layar mengalami retak dalam pada sudut kanan bawah akibat terhimpit di dalam tas, menyebabkan separuh tampilan layar tertutup garis vertikal hitam.', 'Pelepasan panel lama dari frame aluminium CNC secara hati-hati, pemeriksaan konektor eDP 40-pin, pemasangan panel IPS FHD+ baru, serta pengujian keseragaman warna.', 'Tidak ada backlight bleeding dan fungsi sensor penutup layar berjalan sempurna.', '3 Jam', '2026-10-25', '/images/portfolio-display.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(4, 6, 'Upgrade SSD NVMe 1TB & RAM 32GB pada PC Workstation Arsitektur', 'upgrade-ssd-ram-pc-workstation-arsitektur', 'Custom Workstation Intel Core i7-13700K', 'Komputer', 'Komputer studio arsitektur kehabisan ruang penyimpanan sistem dan mengalami jeda (freeze) saat membuka file proyek BIM berukuran besar.', 'Pemasangan SSD NVMe PCIe 4.0 1TB dilengkapi heatsink aluminium, migrasi sistem operasi beserta lisensi aplikasi kerja, serta penambahan RAM DDR5 menjadi 32GB Dual-Channel.', 'Kecepatan baca sekuensial meningkat hingga 7.100 MB/s dan waktu muat proyek berkurang lebih dari 60%.', '2 Jam', '2026-10-28', '/images/portfolio-workstation.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(5, 10, 'Penyelamatan Data Dokumen Tugas Akhir dari SSD Partisi RAW', 'penyelamatan-data-ssd-partisi-raw', 'HP Pavilion Aero 13 (SSD NVMe 512GB)', 'Laptop', 'Partisi data utama mendadak berubah status menjadi RAW dan meminta diformat ulang setelah laptop kehabisan baterai saat proses penulisan file.', 'Pembuatan image bit-by-bit pada storage laboratorium TechCare, dilanjutkan dengan rekonstruksi tabel partisi MFT (Master File Table) dan ekstraksi direktori.', 'Sebanyak 99,4% file dokumen, kode program, dan aset desain berhasil dipulihkan utuh sesuai struktur folder asli.', '1 Hari Kerja', '2026-10-30', '/images/portfolio-recovery.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00'),
(6, 4, 'Perbaikan Kegagalan Booting & Re-routing Kabel PC Laboratorium Desain', 'perbaikan-booting-pc-laboratorium-desain', 'PC Desktop Rakitan Ryzen 7 5700X', 'Komputer', 'Komputer sering mengalami mati mendadak ketika kartu grafis bekerja keras dan tata letak kabel di dalam casing menghambat aliran udara.', 'Pengujian rail 12V menemukan drop tegangan pada konektor PCIe. Dilakukan penggantian unit Power Supply 650W 80+ Gold, perapian manajemen kabel, dan pembaruan BIOS.', 'Aliran udara positif (positive airflow) berhasil dicapai dan sistem lolos uji FurMark + Prime95.', '1 Hari Kerja', '2026-11-02', '/images/portfolio-workstation.svg', 1, '2026-11-05 00:00:00', '2026-11-05 00:00:00');

INSERT INTO `service_requests` (`id`, `booking_code`, `service_id`, `customer_name`, `customer_whatsapp`, `customer_email`, `device_type`, `device_brand`, `device_model`, `problem_description`, `preferred_date`, `status`, `admin_notes`, `estimated_cost`, `created_at`, `updated_at`) VALUES
(1, 'TC-20261101-A101', 1, 'Dimas Anggara', '081234560001', 'dimas.anggara@example.com', 'Laptop', 'ASUS', 'VivoBook Pro 14X OLED', 'Laptop tidak bisa menyala setelah semalam ditinggal dalam kondisi sleep. Lampu indikator baterai di samping tidak menyala meskipun charger sudah dicolokkan.', '2026-11-02', 'Completed', 'IC Charger BQ24780S diganti baru dan jalur 19V sudah normal. Unit telah diambil pelanggan.', 550000.00, '2026-11-01 09:15:00', '2026-11-03 16:30:00'),
(2, 'TC-20261102-B204', 5, 'Nadia Maharani', '081355667788', 'nadia.maharani@example.com', 'Laptop', 'Lenovo', 'IdeaPad Gaming 3 15ACH6', 'Kipas laptop berbunyi cukup kasar dan area di atas keyboard terasa sangat panas ketika membuka aplikasi Android Studio dan emulator.', '2026-11-04', 'In Progress', 'Sedang dilakukan pembersihan heatsink, pelumasan bearing fan, dan penggantian thermal paste.', 200000.00, '2026-11-02 11:20:00', '2026-11-04 14:10:00'),
(3, 'TC-20261103-C309', 6, 'Budi Santoso', '085711223344', 'budi.santoso@example.com', 'Komputer', 'Rakitan / Custom', 'PC Desktop Core i5 Gen 12 (B660M)', 'Ingin menambahkan SSD NVMe 1TB untuk drive utama dan memindahkan Windows 11 beserta seluruh aplikasi akuntansi dari SSD lama 256GB tanpa instal ulang.', '2026-11-05', 'Confirmed', 'Pelanggan dijadwalkan membawa unit pukul 13.00 WIB. Slot M.2 PCIe Gen4 tersedia.', 180000.00, '2026-11-03 15:45:00', '2026-11-04 10:00:00'),
(4, 'TC-20261104-D412', 2, 'Farhan Maulana', '082199887766', 'farhan.m@example.com', 'Laptop', 'Acer', 'Swift 3 SF314-511', 'Layar bagian tengah berkedip-kedip (flickering) dan muncul bayangan garis horizontal saat kemiringan engsel diubah.', '2026-11-06', 'Pending', NULL, 950000.00, '2026-11-04 18:05:00', '2026-11-04 18:05:00'),
(5, 'TC-20261104-E518', 8, 'Siti Rahmawati', '081944332211', 'siti.rahma@example.com', 'Laptop', 'HP', 'ProBook 440 G8', 'Sering muncul Blue Screen (CRITICAL_PROCESS_DIED) saat membuka aplikasi perkantoran dan browser secara bersamaan.', '2026-11-06', 'Pending', NULL, 150000.00, '2026-11-04 19:30:00', '2026-11-04 19:30:00'),
(6, 'TC-20261029-F602', 3, 'Hendra Wijaya', '081277665544', NULL, 'Laptop', 'MSI', 'Modern 14 B11MOU', 'Beberapa tombol huruf di baris tengah tidak merespons ketika ditekan.', '2026-10-30', 'Cancelled', 'Dibatalkan atas permintaan pelanggan karena unit masih dalam masa klaim garansi resmi distributor.', 350000.00, '2026-10-29 10:00:00', '2026-10-30 09:00:00');

INSERT INTO `service_request_status_histories` (`id`, `service_request_id`, `changed_by_user_id`, `previous_status`, `new_status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-11-01 09:15:00', '2026-11-01 09:15:00'),
(2, 1, 1, 'Pending', 'Confirmed', 'Jadwal kedatangan unit telah dikonfirmasi melalui WhatsApp.', '2026-11-01 13:00:00', '2026-11-01 13:00:00'),
(3, 1, 2, 'Confirmed', 'In Progress', 'Ditemukan kerusakan pada IC Charger dan dua buah MOSFET input. Proses penggantian komponen berjalan.', '2026-11-02 10:30:00', '2026-11-02 10:30:00'),
(4, 1, 2, 'In Progress', 'Completed', 'Perbaikan selesai, lolos uji beban 6 jam. Unit siap diambil.', '2026-11-03 16:30:00', '2026-11-03 16:30:00'),
(5, 2, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-11-02 11:20:00', '2026-11-02 11:20:00'),
(6, 2, 1, 'Pending', 'Confirmed', 'Unit telah diterima di meja resepsionis workshop.', '2026-11-03 09:00:00', '2026-11-03 09:00:00'),
(7, 2, 2, 'Confirmed', 'In Progress', 'Pembongkaran unit pendingin dan penggantian pasta termal sedang berlangsung.', '2026-11-04 14:10:00', '2026-11-04 14:10:00'),
(8, 3, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-11-03 15:45:00', '2026-11-03 15:45:00'),
(9, 3, 1, 'Pending', 'Confirmed', 'Ketersediaan slot M.2 telah diverifikasi dan jadwal kedatangan dikonfirmasi.', '2026-11-04 10:00:00', '2026-11-04 10:00:00'),
(10, 4, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-11-04 18:05:00', '2026-11-04 18:05:00'),
(11, 5, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-11-04 19:30:00', '2026-11-04 19:30:00'),
(12, 6, NULL, NULL, 'Pending', 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.', '2026-10-29 10:00:00', '2026-10-29 10:00:00'),
(13, 6, 1, 'Pending', 'Cancelled', 'Pelanggan menginformasikan bahwa kartu garansi resmi masih aktif dan diarahkan ke service center resmi.', '2026-10-30 09:00:00', '2026-10-30 09:00:00');

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
-- KUMPULAN QUERY PEMBUKTIAN (SELECT, INSERT, UPDATE, DELETE, JOIN)
-- Untuk Keperluan Presentasi / Pengujian di phpMyAdmin
-- =============================================================================

-- 1. Pembuktian Query SELECT:
--    Menampilkan seluruh layanan yang aktif beserta estimasi harganya
-- SELECT id, name, device_type, estimated_price_min, estimated_price_max, estimated_duration
-- FROM services
-- WHERE is_active = 1
-- ORDER BY estimated_price_min ASC;

-- 2. Pembuktian Query JOIN (3 Tabel Sekaligus):
--    Menampilkan daftar permintaan servis (booking) lengkap dengan nama layanan
--    dan nama kategori layanan menggunakan INNER JOIN
-- SELECT
--     sr.booking_code,
--     sr.customer_name,
--     sr.device_type,
--     sr.device_brand,
--     sr.device_model,
--     s.name AS service_name,
--     sc.name AS category_name,
--     sr.status,
--     sr.estimated_cost,
--     sr.created_at
-- FROM service_requests AS sr
-- INNER JOIN services AS s ON sr.service_id = s.id
-- INNER JOIN service_categories AS sc ON s.service_category_id = sc.id
-- ORDER BY sr.created_at DESC;

-- 3. Pembuktian Query JOIN Riwayat Status dengan Admin (LEFT JOIN):
-- SELECT
--     sr.booking_code,
--     h.previous_status,
--     h.new_status,
--     COALESCE(u.name, 'Pelanggan / Sistem') AS changed_by_name,
--     h.note,
--     h.created_at
-- FROM service_request_status_histories AS h
-- INNER JOIN service_requests AS sr ON h.service_request_id = sr.id
-- LEFT JOIN users AS u ON h.changed_by_user_id = u.id
-- ORDER BY h.created_at DESC;

-- 4. Pembuktian Query INSERT:
-- INSERT INTO service_requests (
--     booking_code, service_id, customer_name, customer_whatsapp, customer_email,
--     device_type, device_brand, device_model, problem_description, preferred_date,
--     status, estimated_cost, created_at, updated_at
-- ) VALUES (
--     'TC-20261105-TEST', 5, 'Andi Pratama', '081298761234', 'andi@example.com',
--     'Laptop', 'ASUS', 'TUF Gaming F15', 'Suhu panas saat bermain game dan fan berisik.',
--     '2026-11-07', 'Pending', 150000.00, NOW(), NOW()
-- );

-- 5. Pembuktian Query UPDATE:
-- UPDATE service_requests
-- SET status = 'Confirmed',
--     admin_notes = 'Jadwal servis telah dikonfirmasi untuk hari Sabtu pukul 10.00 WIB.',
--     updated_at = NOW()
-- WHERE booking_code = 'TC-20261105-TEST';

-- 6. Pembuktian Query DELETE:
-- DELETE FROM service_requests
-- WHERE booking_code = 'TC-20261105-TEST';

