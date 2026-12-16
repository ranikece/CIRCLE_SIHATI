<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = (string) env_value('SIHATI_DB_HOST', '127.0.0.1');
    $port = (string) env_value('SIHATI_DB_PORT', '3306');
    $name = (string) env_value('SIHATI_DB_NAME', 'sihati_db');
    $user = (string) env_value('SIHATI_DB_USER', 'root');
    $pass = (string) env_value('SIHATI_DB_PASS', '');

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
