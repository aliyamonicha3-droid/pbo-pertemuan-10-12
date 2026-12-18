<?php
declare(strict_types=1);

/**
 * Jalankan dari terminal:
 * php tests/cek.php
 *
 * Script menguji CRUD repository dan membandingkan query rentan
 * dengan prepared statement PDO. Gunakan database lokal praktikum.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Jalankan file ini melalui terminal/CLI.');
}

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../models/AnggotaRepository.php';

function hasilTes(string $nama, bool $lulus): void
{
    if (!$lulus) throw new RuntimeException("Gagal pada $nama");
    echo ($lulus ? '[LULUS] ' : '[GAGAL] ') . $nama . PHP_EOL;
}

try {
    $pdo = Database::buka();
    // Tabel sementara hanya untuk koneksi ini, menutupi tabel asli selama tes.
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    echo "Driver PDO: $driver" . PHP_EOL;
    $idSql = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $pdo->exec('CREATE TEMPORARY TABLE anggota (id ' . $idSql . ', nim VARCHAR(30) UNIQUE, nama VARCHAR(100), email VARCHAR(120) UNIQUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec("INSERT INTO anggota(nim,nama,email) VALUES
        ('A01','Nina','nina@example.test'),('A02','Budi','budi@example.test')");
    $repo = new AnggotaRepository($pdo);

    $unik = bin2hex(random_bytes(4));
    $data = [
        'nim' => 'TEST' . $unik,
        'nama' => 'Uji Otomatis',
        'email' => 'uji' . $unik . '@example.test',
    ];

    // Test CREATE
    $repo->tambah($data);
    $stmt = $pdo->prepare('SELECT id FROM anggota WHERE nim = :nim');
    $stmt->execute(['nim' => $data['nim']]);
    $baris = $stmt->fetch();
    hasilTes('CREATE anggota', (bool)$baris);

    // Test READ
    $dibaca = $baris ? $repo->cari((int)$baris['id']) : null;
    hasilTes('READ anggota', $dibaca !== null);

    hasilTes('Pencarian NIM', count($repo->semua($data['nim'])) === 1);
    hasilTes('Jumlah sementara', $repo->jumlah() === 3);

    // Test UPDATE
    $update = $data;
    $update['nama'] = 'Uji Otomatis Diperbarui';
    $repo->ubah((int)$baris['id'], $update);
    $setelahUpdate = $repo->cari((int)$baris['id']);
    hasilTes(
        'UPDATE anggota',
        ($setelahUpdate['nama'] ?? '') === 'Uji Otomatis Diperbarui'
    );

    // Test DELETE
    $repo->hapus((int)$baris['id']);
    hasilTes('DELETE anggota', $repo->cari((int)$baris['id']) === null);

    // SQL Injection test. Payload ini hanya diuji pada SELECT lokal.
    $payload = "' OR '1'='1' -- ";

    // Versi rentan: input digabung langsung ke SQL.
    $sqlRentan = "SELECT id FROM anggota WHERE nim = '{$payload}'";
    $hasilRentan = $pdo->query($sqlRentan)->fetchAll();

    // Versi aman: parameter dipisahkan dari struktur SQL.
    $stmtAman = $pdo->prepare(
        'SELECT id FROM anggota WHERE nim = :nim'
    );
    $stmtAman->execute(['nim' => $payload]);
    $hasilAman = $stmtAman->fetchAll();

    $jumlahAnggota = (int)$pdo->query('SELECT COUNT(*) FROM anggota')->fetchColumn();

    hasilTes(
        'SQL Injection pada query rentan terdeteksi',
        count($hasilRentan) === $jumlahAnggota && $jumlahAnggota > 0
    );
    hasilTes(
        'Prepared statement PDO menolak manipulasi query',
        count($hasilAman) === 0
    );

    echo 'Baris pembanding = ' . count($hasilRentan) . ' | PDO = ' . count($hasilAman) . PHP_EOL;
    echo PHP_EOL . 'Jumlah data anggota saat pengujian: ' . $jumlahAnggota . PHP_EOL;
    echo 'OK - 8 pemeriksaan lulus pada tabel sementara.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, '[ERROR] ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
