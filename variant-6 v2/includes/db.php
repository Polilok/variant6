<?php
declare(strict_types=1);

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $configPath = __DIR__ . '/../config.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Файл config.php не найден');
    }

    $config = require $configPath;
    $db = $config['db'] ?? [];

    $host = (string)($db['host'] ?? '127.0.0.1');
    $port = (string)($db['port'] ?? '3306');
    $dbname = (string)($db['dbname'] ?? 'variant_06');
    $user = (string)($db['user'] ?? 'root');
    $pass = (string)($db['pass'] ?? 'root');
    $charset = (string)($db['charset'] ?? 'utf8mb4');

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $dbname, $charset);

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}