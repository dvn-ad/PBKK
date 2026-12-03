CREATE DATABASE IF NOT EXISTS pbkk_latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS pbkk_siakad   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS pbkk_toko     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON pbkk_latihan1.* TO 'pbkk'@'%';
GRANT ALL PRIVILEGES ON pbkk_siakad.*   TO 'pbkk'@'%';
GRANT ALL PRIVILEGES ON pbkk_toko.*     TO 'pbkk'@'%';
FLUSH PRIVILEGES;
