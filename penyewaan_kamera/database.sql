-- =============================================
-- DATABASE: Daftar Penyewaan Kamera
-- Buat database ini di phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS db_penyewaan_kamera;
USE db_penyewaan_kamera;

CREATE TABLE IF NOT EXISTS penyewaan (
    id          INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_penyewa VARCHAR(100) NOT NULL,
    alat         VARCHAR(150) NOT NULL,
    tgl_pinjam   DATE NOT NULL,
    tgl_kembali  DATE NOT NULL,
    status       ENUM('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh
INSERT INTO penyewaan (nama_penyewa, alat, tgl_pinjam, tgl_kembali, status) VALUES
('Budi Santoso',   'Canon EOS R50 + Lensa 18-55mm', '2025-06-01', '2025-06-03', 'Dikembalikan'),
('Sari Dewi',      'Sony A7III + Tripod',            '2025-06-05', '2025-06-07', 'Dipinjam'),
('Rizki Pratama',  'DJI Osmo Pocket 3',              '2025-06-08', '2025-06-09', 'Dipinjam');
