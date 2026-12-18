<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman ?? 'Perpustakaan Kampus') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">P</span>
            <span>PERPUSTAKAAN <small>KAMPUS</small></span>
        </a>
        <nav>
            <a href="index.php">Data Anggota</a>
            <a href="Uji-PDO.md">Panduan PDO</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if (getenv('PERPUS_DEMO') === '1'): ?>
    <div class="alert sukses">Demo SQLite · Data latihan terpisah dari MySQL</div>
<?php endif ?>
