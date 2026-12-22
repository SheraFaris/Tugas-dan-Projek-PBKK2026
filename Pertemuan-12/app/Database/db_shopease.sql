-- Database awal untuk modul homepage. Import pada database baru.
CREATE DATABASE IF NOT EXISTS db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_shopease;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price DECIMAL(12,2) UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL DEFAULT '',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    sold_count INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

INSERT INTO categories (id,name,slug) VALUES
(1,'Elektronik','elektronik'), (2,'Fashion','fashion'),
(3,'Aksesori','aksesori'), (4,'Rumah Tangga','rumah-tangga'),
(5,'Kecantikan','kecantikan');

INSERT INTO products (category_id,name,slug,description,price,stock,image,status,created_at,sold_count) VALUES
(1,'Headphone Wireless','headphone-wireless','Headphone over-ear nirkabel untuk aktivitas sehari-hari.',299000,24,'catalog.png','active','2026-01-06 09:00:00',86),
(2,'Sneakers Casual','sneakers-casual','Sepatu kasual ringan dengan warna netral.',350000,16,'catalog.png','active','2026-01-05 09:00:00',120),
(3,'Smartwatch Essential','smartwatch','Jam tangan digital untuk melengkapi aktivitas harian.',449000,12,'catalog.png','active','2026-01-04 09:00:00',55),
(2,'Tas Kanvas Daily','tas-kanvas','Tas ransel kanvas untuk kampus atau bekerja.',189000,30,'catalog.png','active','2026-01-03 09:00:00',34),
(4,'Lampu Meja Minimalis','lampu-meja','Lampu meja bergaya minimalis untuk ruang belajar.',159000,17,'catalog.png','active','2026-01-02 09:00:00',73),
(5,'Skincare Basic Set','skincare-set','Paket perawatan dasar dengan kemasan praktis.',129000,20,'catalog.png','active','2026-01-01 09:00:00',97);
