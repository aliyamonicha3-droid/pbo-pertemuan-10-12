<?php
declare(strict_types=1);

/**
 * Koneksi database menggunakan PDO.
 * Pengaturan default sesuai Laragon/XAMPP lokal.
 */
class Database
{
    private static ?PDO $koneksi = null;

    public static function buka(): PDO
    {
        if (self::$koneksi instanceof PDO) {
            return self::$koneksi;
        }

        if (getenv('PERPUS_DEMO') === '1') {
            $path = sys_get_temp_dir() . '/perpus-' . sha1(dirname(__DIR__)) . '.sqlite';
            $db = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            if (!$db->query('PRAGMA user_version')->fetchColumn()) {
                $db->exec(file_get_contents(__DIR__ . '/../database/demo.sql'));
            }
            return self::$koneksi = $db;
        }

        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $namaDatabase = getenv('DB_NAME') ?: 'db_perpustakaan';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host={$host};port={$port};dbname={$namaDatabase};charset=utf8mb4";

        self::$koneksi = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$koneksi;
    }
}
