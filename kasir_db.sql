-- SQL Script untuk membuat database kasir_db dan tabel-tabelnya
-- Database: kasir_db

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS kasir_db;

-- Menggunakan database kasir_db
USE kasir_db;

-- Membuat tabel users
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_user VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Membuat tabel pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    alamat VARCHAR(255),
    telepon VARCHAR(20)
);

-- Membuat tabel transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) UNIQUE NOT NULL,
    tgl_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_user INT,
    id_pelanggan INT,
    total DECIMAL(10,2) NOT NULL,
    bayar DECIMAL(10,2) NOT NULL,
    ken DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- Insert data dummy untuk tabel users (jika tabel kosong)
INSERT INTO users (nama_user, username, password) VALUES ('Admin', 'admin', 'admin123');
INSERT INTO users (nama_user, username, password) VALUES ('Kasir1', 'kasir1', 'kasir123');

-- Insert data dummy untuk tabel pelanggan (jika tabel kosong)
INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES ('Pelanggan Umum', 'Alamat Umum', '08123456789');
INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES ('John Doe', 'Jl. Contoh 123', '08198765432');
