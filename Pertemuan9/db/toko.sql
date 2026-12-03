-- =====================================================================
-- Database  : pbkk_toko
-- Aplikasi  : Toko Online (PBKK Pertemuan 9 - Latihan 2-2)
-- Author    : Davin Adiputra Suryolaksana / 5025241220 / PBKK-C
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `pbkk_toko`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `pbkk_toko`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `pesanan_detail`;
DROP TABLE IF EXISTS `pesanan`;
DROP TABLE IF EXISTS `keranjang`;
DROP TABLE IF EXISTS `produk`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','user') NOT NULL DEFAULT 'user',
    `alamat`     TEXT NULL,
    `telepon`    VARCHAR(25) NULL,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- kategori
-- ---------------------------------------------------------------------
CREATE TABLE `kategori` (
    `id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `kategori_nama_unique` (`nama`),
    UNIQUE KEY `kategori_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- produk
-- ---------------------------------------------------------------------
CREATE TABLE `produk` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kategori_id` INT UNSIGNED NOT NULL,
    `nama`        VARCHAR(150) NOT NULL,
    `slug`        VARCHAR(180) NOT NULL,
    `deskripsi`   TEXT NULL,
    `harga`       DECIMAL(12,2) NOT NULL DEFAULT 0,
    `stok`        INT NOT NULL DEFAULT 0,
    `gambar`      VARCHAR(255) NULL,
    `created_at`  DATETIME NULL,
    `updated_at`  DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `produk_slug_unique` (`slug`),
    KEY `produk_kategori_idx` (`kategori_id`),
    CONSTRAINT `produk_kategori_fk` FOREIGN KEY (`kategori_id`)
        REFERENCES `kategori` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- keranjang
-- ---------------------------------------------------------------------
CREATE TABLE `keranjang` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`   INT UNSIGNED NOT NULL,
    `produk_id` INT UNSIGNED NOT NULL,
    `qty`       INT NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `keranjang_user_produk_unique` (`user_id`, `produk_id`),
    KEY `keranjang_produk_idx` (`produk_id`),
    CONSTRAINT `keranjang_user_fk` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `keranjang_produk_fk` FOREIGN KEY (`produk_id`)
        REFERENCES `produk` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- pesanan
-- ---------------------------------------------------------------------
CREATE TABLE `pesanan` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`       INT UNSIGNED NOT NULL,
    `kode_invoice`  VARCHAR(40) NOT NULL,
    `nama_penerima` VARCHAR(100) NOT NULL,
    `alamat`        TEXT NOT NULL,
    `telepon`       VARCHAR(25) NOT NULL,
    `total`         DECIMAL(12,2) NOT NULL DEFAULT 0,
    `status`        ENUM('pending','dibayar','dikirim','selesai') NOT NULL DEFAULT 'pending',
    `created_at`    DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pesanan_kode_unique` (`kode_invoice`),
    KEY `pesanan_user_idx` (`user_id`),
    CONSTRAINT `pesanan_user_fk` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- pesanan_detail
-- ---------------------------------------------------------------------
CREATE TABLE `pesanan_detail` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pesanan_id`   INT UNSIGNED NOT NULL,
    `produk_id`    INT UNSIGNED NULL,
    `nama_produk`  VARCHAR(150) NOT NULL,
    `harga`        DECIMAL(12,2) NOT NULL DEFAULT 0,
    `qty`          INT NOT NULL DEFAULT 1,
    `subtotal`     DECIMAL(12,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `detail_pesanan_idx` (`pesanan_id`),
    KEY `detail_produk_idx` (`produk_id`),
    CONSTRAINT `detail_pesanan_fk` FOREIGN KEY (`pesanan_id`)
        REFERENCES `pesanan` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `detail_produk_fk` FOREIGN KEY (`produk_id`)
        REFERENCES `produk` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- Password : admin123  (bcrypt)
-- Password : user123   (bcrypt)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `alamat`, `telepon`, `created_at`) VALUES
('Administrator Toko', 'admin@pbkk.test', '$2y$12$DjuZy8l62cy7rJ/u//Qhv.woej15g31FEiOOanII9eeLiB34aPKDq', 'admin', 'Gedung Teknik Informatika ITS, Surabaya', '081234567890', NOW()),
('Davin Adiputra Suryolaksana', 'user@pbkk.test', '$2y$12$nnQM34L27luhFfpibNZgvOUnbD.OOqpX29A/5A8ZHycmu9A.7oTCW', 'user', 'Jl. Raya ITS No. 12, Sukolilo, Surabaya', '085612345678', NOW());

INSERT INTO `kategori` (`nama`, `slug`) VALUES
('Laptop', 'laptop'),
('Smartphone', 'smartphone'),
('Aksesoris', 'aksesoris'),
('Audio', 'audio');

INSERT INTO `produk` (`kategori_id`, `nama`, `slug`, `deskripsi`, `harga`, `stok`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'ASUS Vivobook 14 A1404ZA', 'asus-vivobook-14-a1404za',
 'Laptop tipis dengan prosesor Intel Core i5 Gen 12, RAM 8GB, SSD 512GB, dan layar IPS 14 inci Full HD. Cocok untuk kuliah, kerja, dan multitasking sehari-hari.',
 8499000.00, 12, 'asus-vivobook-14.svg', NOW(), NOW()),
(1, 'Lenovo ThinkPad E14 Gen 5', 'lenovo-thinkpad-e14-gen-5',
 'Laptop bisnis tangguh dengan Intel Core i5-1335U, RAM 16GB, SSD 512GB, layar WUXGA 14 inci, serta keyboard legendaris ThinkPad yang nyaman untuk mengetik.',
 12750000.00, 8, 'lenovo-thinkpad-e14.svg', NOW(), NOW()),
(1, 'Apple MacBook Air M2 13 inci', 'apple-macbook-air-m2-13',
 'MacBook Air dengan chip Apple M2, RAM 8GB unified memory, SSD 256GB, dan layar Liquid Retina 13,6 inci. Ringan, senyap, dan baterainya tahan seharian.',
 15999000.00, 5, 'macbook-air-m2.svg', NOW(), NOW()),
(1, 'HP Pavilion 14 Ryzen 5', 'hp-pavilion-14-ryzen-5',
 'Laptop serbaguna dengan AMD Ryzen 5 7530U, RAM 8GB, SSD 512GB, dan layar 14 inci FHD. Performa seimbang untuk produktivitas dan hiburan.',
 9299000.00, 10, 'hp-pavilion-14.svg', NOW(), NOW()),
(2, 'Samsung Galaxy S24 5G', 'samsung-galaxy-s24-5g',
 'Smartphone flagship ringkas dengan layar Dynamic AMOLED 2X 6,2 inci, chip Exynos 2400, kamera 50MP, dan fitur Galaxy AI untuk produktivitas.',
 12999000.00, 15, 'samsung-galaxy-s24.svg', NOW(), NOW()),
(2, 'Apple iPhone 15 128GB', 'apple-iphone-15-128gb',
 'iPhone dengan Dynamic Island, kamera utama 48MP, chip A16 Bionic, dan konektor USB-C. Tersedia dalam warna menarik dengan performa yang mulus.',
 13999000.00, 9, 'iphone-15.svg', NOW(), NOW()),
(2, 'Xiaomi Redmi Note 13 Pro', 'xiaomi-redmi-note-13-pro',
 'Smartphone mid-range dengan kamera 200MP, layar AMOLED 120Hz, baterai 5100mAh, dan fast charging 67W. Pilihan tepat untuk pengguna aktif.',
 3799000.00, 25, 'redmi-note-13-pro.svg', NOW(), NOW()),
(2, 'OPPO Reno 11 5G', 'oppo-reno-11-5g',
 'Desain elegan dengan layar AMOLED 6,7 inci, kamera portrait 32MP, chip Dimensity 7050, dan pengisian daya SuperVOOC 67W.',
 5499000.00, 18, 'oppo-reno-11.svg', NOW(), NOW()),
(3, 'Logitech MX Master 3S', 'logitech-mx-master-3s',
 'Mouse nirkabel premium dengan sensor 8.000 DPI, scroll MagSpeed, dan konektivitas multi-device. Ergonomis untuk kerja panjang.',
 1399000.00, 30, 'logitech-mx-master-3s.svg', NOW(), NOW()),
(3, 'Anker PowerCore 20000mAh', 'anker-powercore-20000mah',
 'Power bank berkapasitas 20.000mAh dengan PowerIQ dan VoltageBoost. Mampu mengisi daya smartphone hingga empat kali dengan aman.',
 499000.00, 40, 'anker-powercore.svg', NOW(), NOW()),
(4, 'Sony WH-1000XM5', 'sony-wh-1000xm5',
 'Headphone noise cancelling terbaik dengan driver 30mm, kualitas audio Hi-Res, dan baterai hingga 30 jam. Nyaman dipakai sepanjang hari.',
 4999000.00, 14, 'sony-wh-1000xm5.svg', NOW(), NOW()),
(4, 'JBL Tune 520BT', 'jbl-tune-520bt',
 'Headphone on-ear nirkabel dengan suara JBL Pure Bass, baterai hingga 57 jam, dan desain ringan yang dapat dilipat.',
 599000.00, 35, 'jbl-tune-520bt.svg', NOW(), NOW());

-- ---------------------------------------------------------------------
-- Contoh pesanan (agar halaman invoice & admin tidak kosong)
-- ---------------------------------------------------------------------
INSERT INTO `pesanan` (`user_id`, `kode_invoice`, `nama_penerima`, `alamat`, `telepon`, `total`, `status`, `created_at`) VALUES
(2, 'INV-20261128-0001', 'Davin Adiputra Suryolaksana', 'Jl. Raya ITS No. 12, Sukolilo, Surabaya', '085612345678', 17398000.00, 'selesai', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 'INV-20261201-0002', 'Davin Adiputra Suryolaksana', 'Jl. Raya ITS No. 12, Sukolilo, Surabaya', '085612345678', 13997000.00, 'dikirim', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO `pesanan_detail` (`pesanan_id`, `produk_id`, `nama_produk`, `harga`, `qty`, `subtotal`) VALUES
(1, 3, 'Apple MacBook Air M2 13 inci', 15999000.00, 1, 15999000.00),
(1, 9, 'Logitech MX Master 3S', 1399000.00, 1, 1399000.00),
(2, 5, 'Samsung Galaxy S24 5G', 12999000.00, 1, 12999000.00),
(2, 10, 'Anker PowerCore 20000mAh', 499000.00, 2, 998000.00);

-- Selesai.
