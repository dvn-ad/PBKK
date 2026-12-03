-- ============================================================
-- PBKK Pertemuan 9 - Latihan 1
-- Database: pbkk_latihan1
-- ============================================================
USE pbkk_latihan1;

DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'admin',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mahasiswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL,
    email VARCHAR(150) NULL,
    foto VARCHAR(255) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pesan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subjek VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    created_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- password: admin123
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Administrator', 'admin@pbkk.test', '$2y$12$6ElEtE5qtrmpm.QWXU.rF.YbeLkpBsP7KnxJLSZqYJVL/qh6fjasa', 'admin', NOW(), NOW());

INSERT INTO mahasiswa (nim, nama, jurusan, angkatan, email, foto, created_at, updated_at) VALUES
('5025241220', 'Davin Adiputra Suryolaksana', 'Teknik Informatika', 2024, 'davin@student.its.ac.id', NULL, NOW(), NOW()),
('5025241201', 'Alya Putri Ramadhani', 'Teknik Informatika', 2024, 'alya@student.its.ac.id', NULL, NOW(), NOW()),
('5025241202', 'Bagas Prakoso', 'Teknik Informatika', 2024, 'bagas@student.its.ac.id', NULL, NOW(), NOW()),
('5025241203', 'Citra Maharani', 'Sistem Informasi', 2024, 'citra@student.its.ac.id', NULL, NOW(), NOW()),
('5025241204', 'Dimas Aryo Nugroho', 'Teknik Komputer', 2024, 'dimas@student.its.ac.id', NULL, NOW(), NOW()),
('5025241205', 'Eka Lestari', 'Sistem Informasi', 2024, 'eka@student.its.ac.id', NULL, NOW(), NOW()),
('5025241206', 'Fajar Ramadhan', 'Teknik Informatika', 2024, 'fajar@student.its.ac.id', NULL, NOW(), NOW()),
('5025241207', 'Gita Nirmala', 'Teknik Komputer', 2024, 'gita@student.its.ac.id', NULL, NOW(), NOW());
