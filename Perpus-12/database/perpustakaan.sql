CREATE DATABASE IF NOT EXISTS db_perpustakaan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS anggota (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS petugas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(30) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS peminjaman (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    anggota_id INT UNSIGNED NOT NULL,
    petugas_id INT UNSIGNED NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('Diproses', 'Dipinjam', 'Dikembalikan', 'Terlambat')
        NOT NULL DEFAULT 'Diproses',
    CONSTRAINT fk_peminjaman_anggota
        FOREIGN KEY (anggota_id) REFERENCES anggota(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_peminjaman_petugas
        FOREIGN KEY (petugas_id) REFERENCES petugas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_peminjaman (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    peminjaman_id INT UNSIGNED NOT NULL,
    buku_id INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL DEFAULT 1,
    status_kembali ENUM('Belum dikembalikan', 'Sudah dikembalikan')
        NOT NULL DEFAULT 'Belum dikembalikan',
    CONSTRAINT fk_detail_peminjaman
        FOREIGN KEY (peminjaman_id) REFERENCES peminjaman(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_buku
        FOREIGN KEY (buku_id) REFERENCES buku(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO anggota (nim, nama, email) VALUES
('2026001', 'Andi', 'andi@example.com'),
('2026002', 'Siti', 'siti@example.com');

INSERT IGNORE INTO petugas (nama, email) VALUES
('Dina Petugas', 'dina.petugas@example.com');

INSERT IGNORE INTO buku (isbn, judul, stok) VALUES
('978-602-0001', 'Pemrograman PHP', 5),
('978-602-0002', 'Dasar UML', 3),
('978-602-0003', 'Basis Data', 4);
