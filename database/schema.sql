CREATE DATABASE IF NOT EXISTS db_breaking_uim
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_breaking_uim;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(60) NOT NULL,
    slug VARCHAR(70) NOT NULL UNIQUE,
    tampil_di_menu ENUM('Ya', 'Tidak') NOT NULL DEFAULT 'Ya',
    urutan SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    deskripsi VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS unit_kampus (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL,
    slug VARCHAR(90) NOT NULL UNIQUE,
    jenis ENUM('rektorat', 'fakultas', 'lembaga', 'ormawa') NOT NULL DEFAULT 'fakultas',
    singkatan VARCHAR(40) NOT NULL DEFAULT '',
    keterangan VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS berita (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT UNSIGNED NOT NULL,
    unit_id INT UNSIGNED NOT NULL,
    penulis_id INT UNSIGNED NULL,
    judul VARCHAR(220) NOT NULL,
    slug VARCHAR(240) NOT NULL UNIQUE,
    ringkasan TEXT NOT NULL,
    isi LONGTEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL DEFAULT 'news-hero-rektorat.jpg',
    posisi ENUM('Berita Terbaru', 'Hero Utama', 'Headlines', 'Kabar Spesial', 'Berita Utama') NOT NULL DEFAULT 'Berita Terbaru',
    status ENUM('Tayang', 'Draft') NOT NULL DEFAULT 'Tayang',
    tanggal_publikasi DATE NOT NULL,
    views INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_berita_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT,
    CONSTRAINT fk_berita_unit FOREIGN KEY (unit_id) REFERENCES unit_kampus(id) ON DELETE RESTRICT,
    CONSTRAINT fk_berita_penulis FOREIGN KEY (penulis_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_berita_tampil (status, posisi, tanggal_publikasi),
    INDEX idx_berita_kategori (kategori_id, status, tanggal_publikasi),
    INDEX idx_berita_unit (unit_id, status, tanggal_publikasi)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS poster_sidebar (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(120) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    tautan VARCHAR(255) NOT NULL DEFAULT '#',
    tipe ENUM('banner_kecil', 'poster_utama') NOT NULL DEFAULT 'poster_utama',
    urutan SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS topik_populer (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL,
    kata_kunci VARCHAR(80) NOT NULL,
    urutan SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB;
