-- BTVS - Sistem Manajemen Kos (localhost / MySQL / phpMyAdmin)
-- Alternatif tanpa "php artisan migrate". Pilih SALAH SATU: migrate ATAU file SQL ini.
CREATE DATABASE IF NOT EXISTS btvs_kos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE btvs_kos;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pembayaran, permohonan_kamar, pengumuman, keluhan, penghuni, kamar, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','penghuni') NOT NULL DEFAULT 'penghuni',
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE kamar (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor VARCHAR(20) NOT NULL UNIQUE,
  tipe VARCHAR(50) NOT NULL DEFAULT 'Standar',
  harga INT UNSIGNED NOT NULL,
  fasilitas TEXT NULL,
  status ENUM('kosong','terisi','perawatan') NOT NULL DEFAULT 'kosong',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE penghuni (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  kamar_id BIGINT UNSIGNED NULL,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  no_ktp VARCHAR(20) NULL,
  foto_ktp VARCHAR(255) NULL,
  tanggal_masuk DATE NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE keluhan (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penghuni_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  tanggapan TEXT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (penghuni_id) REFERENCES penghuni(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pengumuman (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  jenis ENUM('pengumuman','tata_tertib') NOT NULL DEFAULT 'pengumuman',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE permohonan_kamar (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penghuni_id BIGINT UNSIGNED NOT NULL,
  kamar_id BIGINT UNSIGNED NOT NULL,
  status ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  catatan TEXT NULL,
  tanggapan TEXT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX (kamar_id, status),
  FOREIGN KEY (penghuni_id) REFERENCES penghuni(id) ON DELETE CASCADE,
  FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penghuni_id BIGINT UNSIGNED NOT NULL,
  bulan TINYINT UNSIGNED NOT NULL,
  tahun SMALLINT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  jatuh_tempo DATE NOT NULL,
  dibayar_pada TIMESTAMP NULL,
  status ENUM('belum_dibayar','lunas') NOT NULL DEFAULT 'belum_dibayar',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  UNIQUE KEY pembayaran_penghuni_periode_unique (penghuni_id, bulan, tahun),
  FOREIGN KEY (penghuni_id) REFERENCES penghuni(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data awal (password semua akun: password123)
INSERT INTO users (id,name,email,password,role,created_at,updated_at) VALUES
(1,'Ibu Sri Sulasmi','admin@btvs.test','$2y$10$S1TaIDqLVCyst5xtulTwjuHH3VJHFk6n2MeAmBNHn4Efqh5RlBhLa','admin',NOW(),NOW()),
(2,'Budi Santoso','budi@btvs.test','$2y$10$S1TaIDqLVCyst5xtulTwjuHH3VJHFk6n2MeAmBNHn4Efqh5RlBhLa','penghuni',NOW(),NOW());

INSERT INTO kamar (id,nomor,tipe,harga,fasilitas,status,created_at,updated_at) VALUES
(1,'A1','Standar',650000,'Kasur, lemari, kamar mandi luar, WiFi','terisi',NOW(),NOW()),
(2,'A2','Standar',650000,'Kasur, lemari, kamar mandi luar, WiFi','kosong',NOW(),NOW()),
(3,'A3','Standar',650000,'Kasur, lemari, kamar mandi luar, WiFi','kosong',NOW(),NOW()),
(4,'A4','Standar',650000,'Kasur, lemari, kamar mandi luar, WiFi','kosong',NOW(),NOW()),
(5,'A5','Deluxe',850000,'Kasur, lemari, kamar mandi dalam, AC, WiFi','kosong',NOW(),NOW()),
(6,'A6','Deluxe',850000,'Kasur, lemari, kamar mandi dalam, AC, WiFi','kosong',NOW(),NOW()),
(7,'A7','Deluxe',850000,'Kasur, lemari, kamar mandi dalam, AC, WiFi','kosong',NOW(),NOW()),
(8,'A8','Deluxe',850000,'Kasur, lemari, kamar mandi dalam, AC, WiFi','perawatan',NOW(),NOW());

INSERT INTO penghuni (user_id,kamar_id,nama,no_hp,no_ktp,tanggal_masuk,created_at,updated_at) VALUES
(2,1,'Budi Santoso','081234567890','3404010101000001',DATE_SUB(CURDATE(),INTERVAL 2 MONTH),NOW(),NOW());

INSERT INTO pengumuman (judul,isi,jenis,created_at,updated_at) VALUES
('Jam Malam','Pintu gerbang dikunci pukul 23.00 WIB.','tata_tertib',NOW(),NOW()),
('Tamu Dilarang Menginap','Tamu lawan jenis dilarang masuk kamar.','tata_tertib',NOW(),NOW()),
('Pembayaran Kos','Pembayaran paling lambat tanggal 5 setiap bulan.','pengumuman',NOW(),NOW());
