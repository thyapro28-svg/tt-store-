<?php
// Add your InfinityFree MySQL details here after creating the database.
// Do not commit real passwords or database credentials to a public GitHub repository.
$DB_HOST = 'YOUR_DATABASE_HOST';
$DB_NAME = 'YOUR_DATABASE_NAME';
$DB_USER = 'YOUR_DATABASE_USERNAME';
$DB_PASS = 'YOUR_DATABASE_PASSWORD';

function db(): PDO {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    if (str_starts_with($DB_HOST, 'YOUR_')) {
        throw new RuntimeException('Database is not configured yet. Follow the setup instructions in README.md.');
    }

    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
