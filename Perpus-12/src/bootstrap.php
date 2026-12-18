<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../models/AnggotaRepository.php';
require_once __DIR__ . '/helpers.php';

try {
    $repo = new AnggotaRepository(Database::buka());
} catch (PDOException $error) {
    http_response_code(500);
    if (getenv('PERPUS_DEMO') === '1') exit('Periksa pdo_sqlite dan izin folder sementara.');
    exit(
        'Koneksi database gagal. Periksa MySQL dan pengaturan database. '
        . 'Pastikan file database/perpustakaan.sql sudah diimpor.'
    );
}
