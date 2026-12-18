-- ============================================================================
-- Skrip Basis Data: Sistem Manajemen Multi-Tabel Sederhana (SIMASET)
-- DBMS: MySQL / MariaDB
-- Mengacu pada Bab 5 Dokumen Kebutuhan Perangkat Lunak (SRS)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS simaset_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE simaset_db;

-- ----------------------------------------------------------------------------
-- Tabel 1: pengguna
-- Menyimpan data pengguna dengan email unik
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uq_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 2: produk
-- Menyimpan data produk beserta harga dan stok (bilangan bulat non-negatif)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id_produk INT NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    PRIMARY KEY (id_produk)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
