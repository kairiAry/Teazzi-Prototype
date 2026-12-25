-- ============================================================================
-- Teazzi Smart Order & Insight Companion (Prototipe MVP — Data Simulasi)
-- Untuk MySQL / MariaDB (XAMPP / phpMyAdmin)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `teazzi_companion`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `teazzi_companion`;

DROP TABLE IF EXISTS `feedbacks`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `channel_recaps`;
DROP TABLE IF EXISTS `menu_items`;

CREATE TABLE `menu_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(80) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `category` ENUM('pure_tea','milk_tea','fruit_honey') NOT NULL DEFAULT 'milk_tea',
  `taste_profile` ENUM('ringan','sedang','pekat') NOT NULL DEFAULT 'sedang',
  `taste_badge` VARCHAR(50) NOT NULL,
  `caffeine_level` VARCHAR(40) NOT NULL,
  `price_reg` INT UNSIGNED NOT NULL,
  `price_lrg` INT UNSIGNED NOT NULL,
  `description` TEXT NULL,
  `is_beginner_friendly` TINYINT(1) NOT NULL DEFAULT 0,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `sync_linktree` TINYINT(1) NOT NULL DEFAULT 1,
  `sync_gofood` TINYINT(1) NOT NULL DEFAULT 1,
  `sync_grabfood` TINYINT(1) NOT NULL DEFAULT 1,
  `sync_shopeefood` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_menu_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(20) NOT NULL,
  `menu_item_id` INT UNSIGNED NULL,
  `menu_name` VARCHAR(120) NOT NULL,
  `size` ENUM('Reguler','Large') NOT NULL DEFAULT 'Reguler',
  `sugar_level` VARCHAR(20) NOT NULL DEFAULT '50%',
  `ice_level` VARCHAR(20) NOT NULL DEFAULT 'Less Ice',
  `channel` ENUM('walk_in','gofood','grabfood','shopeefood') NOT NULL DEFAULT 'walk_in',
  `price_paid` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('diterima','diracik','siap','selesai') NOT NULL DEFAULT 'diterima',
  `qc_size` TINYINT(1) NOT NULL DEFAULT 0,
  `qc_sugar_ice` TINYINT(1) NOT NULL DEFAULT 0,
  `qc_seal` TINYINT(1) NOT NULL DEFAULT 0,
  `qc_label` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `prepped_at` DATETIME NULL,
  `ready_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_code` (`order_code`),
  KEY `idx_order_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `feedbacks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(20) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `issue_tag` VARCHAR(60) NOT NULL DEFAULT 'Rasa pas',
  `comment_short` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `channel_recaps` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `recap_date` DATE NOT NULL,
  `channel` ENUM('walk_in','gofood','grabfood','shopeefood') NOT NULL,
  `orders_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `gross_revenue` INT UNSIGNED NOT NULL DEFAULT 0,
  `commission_pct` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `commission_fee` INT UNSIGNED NOT NULL DEFAULT 0,
  `promo_discount` INT UNSIGNED NOT NULL DEFAULT 0,
  `net_revenue` INT NOT NULL DEFAULT 0,
  `is_simulated` TINYINT(1) NOT NULL DEFAULT 1,
  `notes` VARCHAR(200) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- DATA SIMULASI AWAL (LANGSUNG SIAP DEMO JIKA IMPORT VIA PHPMYADMIN)
-- ============================================================================

INSERT INTO `menu_items` (`id`, `slug`, `name`, `category`, `taste_profile`, `taste_badge`, `caffeine_level`, `price_reg`, `price_lrg`, `description`, `is_beginner_friendly`, `is_available`, `sync_linktree`, `sync_gofood`, `sync_grabfood`, `sync_shopeefood`, `updated_at`) VALUES
(1, 'deep-roast-oolong-milk-tea', 'Deep Roast Oolong Milk Tea', 'milk_tea', 'pekat', 'Rasa Kuat', 'Sedang–Tinggi', 38000, 45000, 'Teh oolong panggang dengan aroma karamel & karakter daun teh pekat berpadu susu creamy. Cocok bagi pencinta rasa teh autentik.', 0, 1, 1, 1, 0, 1, NOW()),
(2, 'four-seasons-oolong-pure-tea', 'Four Seasons Oolong Pure Tea', 'pure_tea', 'sedang', 'Ringan–Sedang', 'Sedang', 28000, 35000, 'Seduhan teh oolong murni tanpa susu dengan aroma floral segar dan aftertaste bersih.', 1, 1, 1, 1, 1, 1, NOW()),
(3, 'jasmine-green-milk-tea', 'Jasmine Green Milk Tea', 'milk_tea', 'ringan', 'Floral Lembut', 'Rendah–Sedang', 35000, 42000, 'Perpaduan teh hijau melati yang harum dan susu ringan, tidak terlalu pahit sehingga nyaman untuk pemula.', 1, 1, 1, 1, 1, 1, NOW()),
(4, 'honey-oolong-lemonade', 'Honey Oolong Lemonade', 'fruit_honey', 'ringan', 'Ramah Pemula', 'Rendah', 36000, 43000, 'Teh oolong segar berpadu madu dan perasan lemon. Asam-manis menyegarkan tanpa rasa pahit teh yang berat.', 1, 1, 1, 1, 1, 1, NOW()),
(5, 'apple-green-tea', 'Apple Green Tea', 'fruit_honey', 'ringan', 'Segar Buah', 'Rendah', 34000, 41000, 'Teh hijau melati dengan rasa apel manis segar, ringan dinikmati saat cuaca panas.', 1, 1, 1, 1, 1, 1, NOW()),
(6, 'tieguanyin-oolong-milk-tea', 'Tieguanyin Oolong Milk Tea', 'milk_tea', 'pekat', 'Pekat Khas', 'Sedang–Tinggi', 39000, 46000, 'Varian oolong klasik dengan aroma roasted khas dan body teh yang tegas (simulasi varian katalog).', 0, 1, 1, 1, 1, 1, NOW());

INSERT INTO `orders` (`order_code`, `menu_item_id`, `menu_name`, `size`, `sugar_level`, `ice_level`, `channel`, `price_paid`, `status`, `qc_size`, `qc_sugar_ice`, `qc_seal`, `qc_label`, `created_at`, `prepped_at`, `ready_at`) VALUES
('TZ-021', 2, 'Four Seasons Oolong Pure Tea', 'Reguler', '30%', 'Normal', 'walk_in', 28000, 'selesai', 1, 1, 1, 1, DATE_SUB(NOW(), INTERVAL 38 MINUTE), DATE_SUB(NOW(), INTERVAL 36 MINUTE), DATE_SUB(NOW(), INTERVAL 34 MINUTE)),
('TZ-022', 4, 'Honey Oolong Lemonade', 'Large', '50%', 'Less Ice', 'gofood', 43000, 'selesai', 1, 1, 1, 1, DATE_SUB(NOW(), INTERVAL 24 MINUTE), DATE_SUB(NOW(), INTERVAL 21 MINUTE), DATE_SUB(NOW(), INTERVAL 19 MINUTE)),
('TZ-023', 3, 'Jasmine Green Milk Tea', 'Reguler', '50%', 'Less Ice', 'walk_in', 35000, 'siap', 1, 1, 1, 1, DATE_SUB(NOW(), INTERVAL 11 MINUTE), DATE_SUB(NOW(), INTERVAL 9 MINUTE), DATE_SUB(NOW(), INTERVAL 7 MINUTE)),
('TZ-024', 1, 'Deep Roast Oolong Milk Tea', 'Large', '50%', 'Less Ice', 'walk_in', 45000, 'diracik', 1, 1, 0, 0, DATE_SUB(NOW(), INTERVAL 3 MINUTE), DATE_SUB(NOW(), INTERVAL 1 MINUTE), NULL),
('TZ-025', 5, 'Apple Green Tea', 'Reguler', '100%', 'Normal', 'grabfood', 34000, 'diterima', 0, 0, 0, 0, DATE_SUB(NOW(), INTERVAL 1 MINUTE), NULL, NULL);

INSERT INTO `feedbacks` (`order_code`, `rating`, `issue_tag`, `comment_short`, `created_at`) VALUES
('TZ-011', 5, 'Rasa pas', 'Panduan tingkat kepekatan teh sangat membantu memilih.', DATE_SUB(NOW(), INTERVAL 180 MINUTE)),
('TZ-012', 4, 'Rasa terlalu pekat', 'Untuk pemula varian deep roast terasa cukup pekat.', DATE_SUB(NOW(), INTERVAL 150 MINUTE)),
('TZ-013', 3, 'Tunggu lama', 'Antrean akhir pekan agak padat tapi pelacak membantu.', DATE_SUB(NOW(), INTERVAL 120 MINUTE)),
('TZ-014', 4, 'Rasa terlalu pekat', 'Mungkin lebih cocok tambah label rekomendasi pemula.', DATE_SUB(NOW(), INTERVAL 95 MINUTE)),
('TZ-015', 5, 'Rasa pas', 'Honey Oolong Lemonade segar sekali.', DATE_SUB(NOW(), INTERVAL 80 MINUTE)),
('TZ-016', 4, 'Salah ukuran/es', 'Es sedikit kebanyakan dibanding request, tapi cepat diganti.', DATE_SUB(NOW(), INTERVAL 60 MINUTE)),
('TZ-017', 5, 'Rasa pas', 'Status di HP jelas, tidak takut kelewatan panggilan.', DATE_SUB(NOW(), INTERVAL 45 MINUTE)),
('TZ-021', 5, 'Rasa pas', 'Four Seasons Oolong pas dengan 30% gula.', DATE_SUB(NOW(), INTERVAL 30 MINUTE));

INSERT INTO `channel_recaps` (`recap_date`, `channel`, `orders_count`, `gross_revenue`, `commission_pct`, `commission_fee`, `promo_discount`, `net_revenue`, `is_simulated`, `notes`) VALUES
(CURDATE(), 'walk_in', 210, 8500000, 2.35, 200000, 0, 8300000, 1, 'Simulasi rekap POS Runchise (walk-in outlet).'),
(CURDATE(), 'gofood', 92, 4200000, 20.00, 840000, 260000, 3100000, 1, 'Simulasi rekap portal GoFood (termasuk estimasi komisi).'),
(CURDATE(), 'grabfood', 70, 3400000, 20.00, 680000, 220000, 2500000, 1, 'Simulasi rekap portal GrabFood.'),
(CURDATE(), 'shopeefood', 48, 2800000, 21.43, 600000, 200000, 2000000, 1, 'Simulasi rekap portal ShopeeFood.');
