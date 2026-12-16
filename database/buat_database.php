<?php
// Membuat database MySQL sesuai isi .env bila belum ada (dipakai oleh setup.bat).
$env = [];
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
    if ($baris[0] === '#' || strpos($baris, '=') === false) {
        continue;
    }
    [$k, $v] = explode('=', $baris, 2);
    $env[trim($k)] = trim($v, " \t\"'");
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$nama = $env['DB_DATABASE'] ?? 'rental_kendaraan';

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $env['DB_USERNAME'] ?? 'root', $env['DB_PASSWORD'] ?? '');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$nama` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$nama' siap dipakai.\n";
} catch (PDOException $e) {
    echo "GAGAL terhubung ke MySQL: " . $e->getMessage() . "\n";
    echo "Pastikan MySQL di XAMPP Control Panel sudah di-Start.\n";
    exit(1);
}
