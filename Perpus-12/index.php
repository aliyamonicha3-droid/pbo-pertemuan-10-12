<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Asia/Jakarta');

require __DIR__ . '/src/bootstrap.php';

require __DIR__.'/src/Router.php';
require __DIR__.'/controllers/AnggotaController.php';
require __DIR__.'/controllers/BukuController.php';
require __DIR__.'/models/BukuRepository.php';

$anggota = new AnggotaController($repo);
$buku = new BukuController(new BukuRepository(Database::buka()));
$router = new Router();
$router->get('anggota', [$anggota, 'daftar']);
$router->get('buku', [$buku, 'daftar']);
$router->post('simpan', [$anggota, 'simpan']);
$router->post('hapus', [$anggota, 'hapus']);
$router->jalan();
