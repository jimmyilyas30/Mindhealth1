<?php
// config/koneksi.php
$host = '127.0.0.1';
$db   = 'mentalhealth_db';
$user = 'root';
$pass = ''; // sesuaikan jika kamu ubah password MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    http_response_code(500);
    echo "Database connection failed: " . $e->getMessage();
    exit;
}
