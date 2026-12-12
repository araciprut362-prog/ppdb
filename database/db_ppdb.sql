-- ============================================================
-- Database: db_ppdb
-- Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
-- Siap diimpor langsung melalui phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_ppdb`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_ppdb`;

-- ------------------------------------------------------------
-- Struktur tabel `pendaftaran`
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `nisn` VARCHAR(10) NOT NULL,
  `tempat_lahir` VARCHAR(50) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `asal_sekolah` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `jurusan` VARCHAR(10) NOT NULL,
  `tanggal_daftar` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pendaftaran_nisn` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Data dummy awal (contoh 2 pendaftar)
-- Menggunakan INSERT IGNORE agar aman jika file diimpor ulang
-- ------------------------------------------------------------
INSERT IGNORE INTO `pendaftaran` (
  `nama_lengkap`,
  `nisn`,
  `tempat_lahir`,
  `tanggal_lahir`,
  `jenis_kelamin`,
  `alamat`,
  `asal_sekolah`,
  `no_hp`,
  `jurusan`
) VALUES
(
  'Ahmad Fauzan Pratama',
  '0081234567',
  'Ponorogo',
  '2010-05-14',
  'Laki-laki',
  'Jl. Soekarno Hatta No. 45, Kelurahan Banyudono, Kecamatan Ponorogo, Kabupaten Ponorogo',
  'SMPN 1 Ponorogo',
  '081234567890',
  'RPL'
),
(
  'Siti Aisyah Rahmawati',
  '0087654321',
  'Ponorogo',
  '2010-08-22',
  'Perempuan',
  'Jl. Ahmad Yani No. 18, Kecamatan Babadan, Kabupaten Ponorogo',
  'SMPN 2 Ponorogo',
  '085678901234',
  'TKJ'
);

-- ------------------------------------------------------------
-- Struktur tabel `admin` (Role Admin / Panitia PPDB)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama_admin` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Akun default admin
-- Username : admin
-- Password : admin123 (dihash menggunakan password_hash() PHP)
-- ------------------------------------------------------------
INSERT IGNORE INTO `admin` (
  `username`,
  `password`,
  `nama_admin`
) VALUES (
  'admin',
  '$2y$10$DLuhG2ytU4uH7ew9ATkHqOmM/E8s.p.t7UDDZ5.mfF07Uci8gZrhq',
  'Administrator PPDB'
);
