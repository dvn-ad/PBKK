-- ============================================================
-- SIAKAD - Sistem Informasi Akademik
-- PBKK Pertemuan 9 - Latihan 2-1
-- Database: pbkk_siakad
-- ============================================================

CREATE DATABASE IF NOT EXISTS pbkk_siakad
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pbkk_siakad;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `nilai`;
DROP TABLE IF EXISTS `krs_detail`;
DROP TABLE IF EXISTS `krs`;
DROP TABLE IF EXISTS `kontak`;
DROP TABLE IF EXISTS `halaman`;
DROP TABLE IF EXISTS `identitas`;
DROP TABLE IF EXISTS `tahun_akademik`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `dosen`;
DROP TABLE IF EXISTS `mata_kuliah`;
DROP TABLE IF EXISTS `prodi`;
DROP TABLE IF EXISTS `jurusan`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabel users
-- ------------------------------------------------------------
CREATE TABLE `users` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(120) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    `ref_id`     INT UNSIGNED NULL DEFAULT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel jurusan
-- ------------------------------------------------------------
CREATE TABLE `jurusan` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode`       VARCHAR(10) NOT NULL,
    `nama`       VARCHAR(100) NOT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_jurusan_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel prodi
-- ------------------------------------------------------------
CREATE TABLE `prodi` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `jurusan_id` INT UNSIGNED NOT NULL,
    `kode`       VARCHAR(10) NOT NULL,
    `nama`       VARCHAR(100) NOT NULL,
    `jenjang`    VARCHAR(5) NOT NULL DEFAULT 'S1',
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_prodi_kode` (`kode`),
    KEY `idx_prodi_jurusan` (`jurusan_id`),
    CONSTRAINT `fk_prodi_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel mata_kuliah
-- ------------------------------------------------------------
CREATE TABLE `mata_kuliah` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `prodi_id`   INT UNSIGNED NOT NULL,
    `kode`       VARCHAR(15) NOT NULL,
    `nama`       VARCHAR(120) NOT NULL,
    `sks`        TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `semester`   TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_mk_kode` (`kode`),
    KEY `idx_mk_prodi` (`prodi_id`),
    CONSTRAINT `fk_mk_prodi` FOREIGN KEY (`prodi_id`) REFERENCES `prodi` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel dosen
-- ------------------------------------------------------------
CREATE TABLE `dosen` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nidn`       VARCHAR(20) NOT NULL,
    `nama`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(120) NULL DEFAULT NULL,
    `prodi_id`   INT UNSIGNED NOT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_dosen_nidn` (`nidn`),
    KEY `idx_dosen_prodi` (`prodi_id`),
    CONSTRAINT `fk_dosen_prodi` FOREIGN KEY (`prodi_id`) REFERENCES `prodi` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel mahasiswa
-- ------------------------------------------------------------
CREATE TABLE `mahasiswa` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nim`            VARCHAR(20) NOT NULL,
    `nama`           VARCHAR(100) NOT NULL,
    `prodi_id`       INT UNSIGNED NOT NULL,
    `angkatan`       SMALLINT UNSIGNED NOT NULL,
    `email`          VARCHAR(120) NULL DEFAULT NULL,
    `jenis_kelamin`  ENUM('L','P') NOT NULL DEFAULT 'L',
    `alamat`         TEXT NULL DEFAULT NULL,
    `created_at`     DATETIME NULL DEFAULT NULL,
    `updated_at`     DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_mahasiswa_nim` (`nim`),
    KEY `idx_mahasiswa_prodi` (`prodi_id`),
    CONSTRAINT `fk_mahasiswa_prodi` FOREIGN KEY (`prodi_id`) REFERENCES `prodi` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel tahun_akademik
-- ------------------------------------------------------------
CREATE TABLE `tahun_akademik` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tahun`      VARCHAR(9) NOT NULL,
    `semester`   ENUM('Ganjil','Genap') NOT NULL,
    `status`     ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'tidak_aktif',
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_ta_tahun_semester` (`tahun`, `semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel krs
-- ------------------------------------------------------------
CREATE TABLE `krs` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `mahasiswa_id`      INT UNSIGNED NOT NULL,
    `tahun_akademik_id` INT UNSIGNED NOT NULL,
    `status`            ENUM('draft','disetujui','ditolak') NOT NULL DEFAULT 'draft',
    `created_at`        DATETIME NULL DEFAULT NULL,
    `updated_at`        DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_krs_mhs_ta` (`mahasiswa_id`, `tahun_akademik_id`),
    KEY `idx_krs_ta` (`tahun_akademik_id`),
    CONSTRAINT `fk_krs_mahasiswa` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_krs_ta` FOREIGN KEY (`tahun_akademik_id`) REFERENCES `tahun_akademik` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel krs_detail
-- ------------------------------------------------------------
CREATE TABLE `krs_detail` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `krs_id`        INT UNSIGNED NOT NULL,
    `mata_kuliah_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_krs_detail` (`krs_id`, `mata_kuliah_id`),
    KEY `idx_krs_detail_mk` (`mata_kuliah_id`),
    CONSTRAINT `fk_krs_detail_krs` FOREIGN KEY (`krs_id`) REFERENCES `krs` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_krs_detail_mk` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel nilai
-- ------------------------------------------------------------
CREATE TABLE `nilai` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `krs_detail_id` INT UNSIGNED NOT NULL,
    `nilai_angka`  DECIMAL(5,2) NOT NULL,
    `nilai_huruf`  VARCHAR(2) NOT NULL,
    `bobot`        DECIMAL(3,2) NOT NULL,
    `created_at`   DATETIME NULL DEFAULT NULL,
    `updated_at`   DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_nilai_detail` (`krs_detail_id`),
    CONSTRAINT `fk_nilai_detail` FOREIGN KEY (`krs_detail_id`) REFERENCES `krs_detail` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel identitas
-- ------------------------------------------------------------
CREATE TABLE `identitas` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kampus` VARCHAR(150) NOT NULL,
    `alamat`      TEXT NOT NULL,
    `telepon`     VARCHAR(40) NOT NULL,
    `email`       VARCHAR(120) NOT NULL,
    `website`     VARCHAR(150) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel halaman (konten statis)
-- ------------------------------------------------------------
CREATE TABLE `halaman` (
    `id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug`  VARCHAR(80) NOT NULL,
    `judul` VARCHAR(150) NOT NULL,
    `konten` LONGTEXT NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_halaman_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel kontak
-- ------------------------------------------------------------
CREATE TABLE `kontak` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(120) NOT NULL,
    `subjek`     VARCHAR(150) NOT NULL,
    `pesan`      TEXT NOT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA SEED
-- ============================================================

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `ref_id`, `created_at`, `updated_at`) VALUES
(1, 'Administrator SIAKAD', 'admin@pbkk.test', '$2y$12$HdhusvXaqnFmG3wwBSWtWOqRGl.fSIMdsJAC6f.H/WIIOLD1iuJt.', 'admin', NULL, NOW(), NOW()),
(2, 'Dr. Ir. Budi Santoso, M.T.', 'dosen@pbkk.test', '$2y$12$1iN/H37BzHo2ZDjIf/YQyOIwbxrfMuXYmuoXNzLQ9aribcDPPXKSa', 'dosen', 1, NOW(), NOW()),
(3, 'Andi Wijaya', 'mahasiswa@pbkk.test', '$2y$12$HIaY6dInWuIzObr8.1b3p.vGO1TgBVD6/0K6TT.ViNwPeiWVWY0RK', 'mahasiswa', 1, NOW(), NOW());

INSERT INTO `jurusan` (`id`, `kode`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'JTI', 'Jurusan Teknik Informatika', NOW(), NOW()),
(2, 'JSI', 'Jurusan Sistem Informasi', NOW(), NOW()),
(3, 'JTK', 'Jurusan Teknik Komputer', NOW(), NOW());

INSERT INTO `prodi` (`id`, `jurusan_id`, `kode`, `nama`, `jenjang`, `created_at`, `updated_at`) VALUES
(1, 1, 'TI',   'Teknik Informatika',  'S1', NOW(), NOW()),
(2, 1, 'TINF', 'Teknologi Informasi', 'S1', NOW(), NOW()),
(3, 2, 'SI',   'Sistem Informasi',    'S1', NOW(), NOW()),
(4, 2, 'MI',   'Manajemen Informatika', 'D3', NOW(), NOW()),
(5, 3, 'TK',   'Teknik Komputer',     'S1', NOW(), NOW());

INSERT INTO `mata_kuliah` (`id`, `prodi_id`, `kode`, `nama`, `sks`, `semester`, `created_at`, `updated_at`) VALUES
(1,  1, 'IF101', 'Algoritma dan Pemrograman',   3, 1, NOW(), NOW()),
(2,  1, 'IF102', 'Struktur Data',               3, 3, NOW(), NOW()),
(3,  1, 'IF103', 'Basis Data',                  3, 3, NOW(), NOW()),
(4,  1, 'IF104', 'Pemrograman Web',             3, 5, NOW(), NOW()),
(5,  2, 'TI201', 'Sistem Operasi',              3, 3, NOW(), NOW()),
(6,  3, 'SI101', 'Pengantar Sistem Informasi',  3, 1, NOW(), NOW()),
(7,  3, 'SI102', 'Analisis dan Perancangan Sistem', 3, 4, NOW(), NOW()),
(8,  4, 'MI101', 'Konsep Basis Data',           2, 2, NOW(), NOW()),
(9,  5, 'TK101', 'Jaringan Komputer',           3, 4, NOW(), NOW()),
(10, 1, 'IF105', 'Kecerdasan Artifisial',       3, 6, NOW(), NOW());

INSERT INTO `dosen` (`id`, `nidn`, `nama`, `email`, `prodi_id`, `created_at`, `updated_at`) VALUES
(1, '0012345601', 'Dr. Ir. Budi Santoso, M.T.',      'budi.santoso@its.ac.id',   1, NOW(), NOW()),
(2, '0012345602', 'Siti Nurhaliza, S.Kom., M.Kom.',  'siti.nurhaliza@its.ac.id', 3, NOW(), NOW()),
(3, '0012345603', 'Ahmad Fauzi, S.T., M.T.',         'ahmad.fauzi@its.ac.id',    5, NOW(), NOW()),
(4, '0012345604', 'Dewi Lestari, S.Kom., M.T.',      'dewi.lestari@its.ac.id',   2, NOW(), NOW()),
(5, '0012345605', 'Rizky Pratama, S.Kom., M.Kom.',   'rizky.pratama@its.ac.id',  1, NOW(), NOW()),
(6, '0012345606', 'Maya Anggraini, S.E., M.M.',      'maya.anggraini@its.ac.id', 4, NOW(), NOW());

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `prodi_id`, `angkatan`, `email`, `jenis_kelamin`, `alamat`, `created_at`, `updated_at`) VALUES
(1, '5025241001', 'Andi Wijaya',       1, 2024, 'andi.wijaya@student.its.ac.id',    'L', 'Keputih Tegal, Surabaya', NOW(), NOW()),
(2, '5025241002', 'Bella Putri Lestari', 1, 2024, 'bella.lestari@student.its.ac.id', 'P', 'Gebang Putih, Surabaya', NOW(), NOW()),
(3, '5025241003', 'Chandra Kurniawan', 2, 2023, 'chandra.k@student.its.ac.id',      'L', 'Mulyorejo, Surabaya', NOW(), NOW()),
(4, '5025241004', 'Dina Maulida',      3, 2024, 'dina.maulida@student.its.ac.id',   'P', 'Kertajaya, Surabaya', NOW(), NOW()),
(5, '5025241005', 'Eko Prasetyo',      4, 2023, 'eko.prasetyo@student.its.ac.id',   'L', 'Sukolilo, Surabaya', NOW(), NOW()),
(6, '5025241006', 'Fitri Handayani',   5, 2024, 'fitri.h@student.its.ac.id',        'P', 'Keputih, Surabaya', NOW(), NOW()),
(7, '5025241007', 'Gilang Ramadhan',   1, 2023, 'gilang.r@student.its.ac.id',       'L', 'Nginden, Surabaya', NOW(), NOW()),
(8, '5025241008', 'Hana Safitri',      3, 2024, 'hana.safitri@student.its.ac.id',   'P', 'Wonokromo, Surabaya', NOW(), NOW());

INSERT INTO `tahun_akademik` (`id`, `tahun`, `semester`, `status`, `created_at`, `updated_at`) VALUES
(1, '2024/2025', 'Ganjil', 'tidak_aktif', NOW(), NOW()),
(2, '2025/2026', 'Ganjil', 'aktif', NOW(), NOW());

INSERT INTO `krs` (`id`, `mahasiswa_id`, `tahun_akademik_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'disetujui', '2025-01-10 09:00:00', '2025-01-10 09:00:00'),
(2, 1, 2, 'disetujui', '2025-09-01 08:30:00', '2025-09-01 08:30:00'),
(3, 2, 2, 'disetujui', '2025-09-02 10:15:00', '2025-09-02 10:15:00');

INSERT INTO `krs_detail` (`id`, `krs_id`, `mata_kuliah_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 2, 4),
(5, 2, 5),
(6, 2, 10),
(7, 3, 1),
(8, 3, 3);

INSERT INTO `nilai` (`id`, `krs_detail_id`, `nilai_angka`, `nilai_huruf`, `bobot`, `created_at`, `updated_at`) VALUES
(1, 1, 88.00, 'A',  4.00, NOW(), NOW()),
(2, 2, 76.00, 'B',  3.00, NOW(), NOW()),
(3, 3, 82.00, 'AB', 3.50, NOW(), NOW()),
(4, 4, 90.00, 'A',  4.00, NOW(), NOW()),
(5, 5, 84.00, 'AB', 3.50, NOW(), NOW()),
(6, 7, 78.00, 'B',  3.00, NOW(), NOW()),
(7, 8, 92.00, 'A',  4.00, NOW(), NOW());

INSERT INTO `identitas` (`id`, `nama_kampus`, `alamat`, `telepon`, `email`, `website`) VALUES
(1, 'Institut Teknologi Sepuluh Nopember',
    'Jl. Raya ITS, Keputih, Kec. Sukolilo, Surabaya, Jawa Timur 60111',
    '(031) 5947274', 'info@its.ac.id', 'https://www.its.ac.id');

INSERT INTO `halaman` (`id`, `slug`, `judul`, `konten`) VALUES
(1, 'tentang-kampus', 'Tentang Kampus',
    'Institut Teknologi Sepuluh Nopember (ITS) adalah perguruan tinggi negeri yang berdiri pada 10 November 1957 di Surabaya. ITS dikenal sebagai kampus dengan kekuatan rekayasa teknologi, sains, dan desain yang berorientasi pada inovasi serta kontribusi nyata bagi masyarakat.\n\nKampus ITS menempati lahan seluas kurang lebih 180 hektare di kawasan Sukolilo, Surabaya. Saat ini ITS memiliki berbagai fakultas dan program studi, termasuk Fakultas Teknologi Elektro dan Informatika Cerdas yang menaungi bidang Teknik Informatika, Teknologi Informasi, Sistem Informasi, dan Teknik Komputer.\n\nSIAKAD ini dikembangkan sebagai sarana latihan penerapan framework CodeIgniter 4 pada mata kuliah Pengembangan Berbasis Kerangka Kerja. Seluruh data yang ditampilkan merupakan data contoh untuk keperluan pembelajaran.'),
(2, 'informasi-kampus', 'Informasi Kampus',
    'Berikut beberapa informasi akademik dan layanan yang tersedia di lingkungan kampus:\n\n1. Jam Layanan Akademik\n   Senin - Jumat, pukul 08.00 - 16.00 WIB (istirahat 12.00 - 13.00 WIB).\n\n2. Pengisian KRS\n   Mahasiswa mengisi KRS pada awal setiap semester melalui menu Akademik > KRS. Pastikan tahun akademik yang aktif sudah ditetapkan oleh administrator.\n\n3. Perubahan Nilai\n   Nilai akhir diinput oleh dosen atau administrator melalui menu Akademik > Input Nilai. Perubahan nilai setelah masa penetapan harus melalui persetujuan program studi.\n\n4. Layanan Administrasi\n   Surat keterangan aktif kuliah, transkrip sementara, dan legalisasi dokumen dilayani di bagian Administrasi Akademik masing-masing fakultas.\n\n5. Kontak Bantuan\n   Kendala teknis penggunaan SIAKAD dapat disampaikan melalui menu Konten > Hubungi Kami atau email info@its.ac.id.');

INSERT INTO `kontak` (`id`, `nama`, `email`, `subjek`, `pesan`, `created_at`) VALUES
(1, 'Rani Puspita', 'rani.puspita@example.com', 'Informasi Pengisian KRS', 'Selamat pagi, saya ingin menanyakan jadwal pengisian KRS semester ganjil. Terima kasih.', '2025-08-20 09:12:00'),
(2, 'Yoga Saputra', 'yoga.saputra@example.com', 'Kendala Login SIAKAD', 'Akun saya tidak bisa login sejak kemarin. Mohon bantuannya.', '2025-08-22 14:45:00');

-- ============================================================
-- Selesai
-- ============================================================
