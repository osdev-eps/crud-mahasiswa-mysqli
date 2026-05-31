-- =============================================================
-- database.sql — Struktur database untuk Aplikasi Mini CRUD
-- Jalankan lewat phpMyAdmin (tab Import / SQL) atau MySQL CLI.
-- =============================================================

-- 1) Buat database bila belum ada
CREATE DATABASE IF NOT EXISTS db_kampus
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_kampus;

-- 2) Buat tabel mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    nim        VARCHAR(20)  NOT NULL UNIQUE,
    jurusan    VARCHAR(50)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3) Data contoh (opsional)
INSERT INTO mahasiswa (nama, nim, jurusan, email) VALUES
('Dhery Abdhon Syakura', '24040101247', 'Teknik Informatika', 'dhery@example.com'),
('Siti Nurhaliza',       '24040101100', 'Sistem Informasi',   'siti@example.com'),
('Budi Santoso',         '24040101055', 'Teknik Informatika', 'budi@example.com');
