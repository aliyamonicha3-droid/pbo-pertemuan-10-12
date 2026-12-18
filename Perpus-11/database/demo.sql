BEGIN;
CREATE TABLE IF NOT EXISTS anggota (
 id INTEGER PRIMARY KEY AUTOINCREMENT, nim TEXT NOT NULL UNIQUE,
 nama TEXT NOT NULL, email TEXT NOT NULL UNIQUE, created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS buku (id INTEGER PRIMARY KEY, isbn TEXT UNIQUE, judul TEXT, stok INTEGER);
INSERT OR IGNORE INTO anggota(nim,nama,email) VALUES
 ('2026001','Andi','andi@example.com'),('2026002','Siti','siti@example.com');
INSERT OR IGNORE INTO buku(isbn,judul,stok) VALUES
 ('978-602-0001','Pemrograman PHP',5),('978-602-0002','Dasar UML',3),('978-602-0003','Basis Data',4);
PRAGMA user_version = 1;
COMMIT;
