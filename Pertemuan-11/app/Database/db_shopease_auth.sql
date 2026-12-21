-- Import setelah db_shopease.sql. Aman untuk instalasi homepage yang sudah ada.
USE db_shopease;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Untuk admin pertama, daftarkan akun sendiri melalui /register.
-- Kemudian jalankan secara manual (ganti email sesuai akun yang kamu miliki):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
