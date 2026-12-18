<?php
if (PHP_SAPI !== 'cli') exit;
if (PHP_VERSION_ID < 80100) { echo "Perlu PHP 8.1+"; exit(1); }
require __DIR__.'/src/Database.php';
try {
    if (getenv('PERPUS_DEMO') !== '1') {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $nama = getenv('DB_NAME') ?: 'db_perpustakaan';
        $db = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", getenv('DB_USER') ?: 'root',
            getenv('DB_PASS') ?: '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $cek = $db->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=?');
        $cek->execute([$nama]);
        if ((int)$cek->fetchColumn() === 0 && $nama === 'db_perpustakaan') {
            foreach (explode(';', file_get_contents(__DIR__.'/database/perpustakaan.sql')) as $sql) {
                if (trim($sql) !== '') $db->exec($sql);
            }
            echo "Database baru disiapkan.\n";
        } else {
            echo "Database lama tidak diimpor ulang.\n";
        }
    }
    $pdo = Database::buka();
    $pdo->query('SELECT id,nim,nama,email,created_at FROM anggota LIMIT 0');
    $pdo->query('SELECT id,isbn,judul,stok FROM buku LIMIT 0');
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $pdo->query('SELECT id,nama,email FROM petugas LIMIT 0');
        $pdo->query('SELECT anggota_id,petugas_id,status FROM peminjaman LIMIT 0');
        $pdo->query('SELECT peminjaman_id,buku_id,jumlah FROM detail_peminjaman LIMIT 0');
    }
    echo "OK - koneksi dan kolom tersedia.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Periksa driver PDO, layanan database dan struktur tabel. ".$e->getMessage().PHP_EOL);
    exit(1);
}
