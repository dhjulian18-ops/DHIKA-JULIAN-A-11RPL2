-- Database: kantin_sekolah
CREATE DATABASE IF NOT EXISTS kantin_sekolah;
USE kantin_sekolah;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel menu
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_menu VARCHAR(100) NOT NULL,
    kategori_menu VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    status_menu VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    tanggal_input DATE NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Data dummy untuk testing (password: password123)
INSERT INTO users (name, email, password) VALUES
('Penjual A', 'penjuala@kantin.com', '$2y$10$S1On5Xkpvq500DO8plIbVu1QxVpj0gvmAyoeFY4/vcLREkr9nRoSi'),
('Penjual B', 'penjualb@kantin.com', '$2y$10$S1On5Xkpvq500DO8plIbVu1QxVpj0gvmAyoeFY4/vcLREkr9nRoSi');
