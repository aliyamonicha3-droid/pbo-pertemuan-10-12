<?php
declare(strict_types=1);

function e(mixed $nilai): string
{
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tokenCsrf(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

function verifikasiCsrf(): void
{
    $tokenSesi = (string)($_SESSION['token_csrf'] ?? '');
    $tokenForm = (string)($_POST['token_csrf'] ?? '');

    if ($tokenSesi === '' || !hash_equals($tokenSesi, $tokenForm)) {
        http_response_code(403);
        exit('Sesi tidak valid. Muat ulang halaman, lalu coba kembali.');
    }
}

function pesanFlash(string $pesan, string $jenis = 'sukses'): void
{
    $_SESSION['flash'] = [
        'pesan' => $pesan,
        'jenis' => $jenis,
    ];
}

function ambilFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function kembali(string $pesan, string $jenis = 'sukses'): never
{
    pesanFlash($pesan, $jenis);
    header('Location: index.php', true, 303);
    exit;
}
