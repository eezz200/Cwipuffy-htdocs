CREATE DATABASE IF NOT EXISTS cwipuffy
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cwipuffy;

-- Hapus tabel lama agar struktur database bersih
DROP TABLE IF EXISTS cust;
DROP TABLE IF EXISTS menu;

-- =========================
-- TABEL MENU
-- =========================

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dessert VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data menu
INSERT INTO menu (dessert, harga) VALUES
('Cheese Korean Savory', 20000),
('Gamchi Sweet Almond', 15000),
('Gamchi Choco Hazelnut', 20000),
('Gamchi Double Moza', 20000);

-- =========================
-- TABEL CUSTOMER / ORDER
-- =========================

CREATE TABLE cust (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    pesanan VARCHAR(150) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    req VARCHAR(255) DEFAULT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cek isi database
SELECT * FROM menu;
SELECT * FROM cust;