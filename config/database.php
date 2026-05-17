<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

$env = [
    'DB_HOST' => getenv('DB_HOST') ?: '127.0.0.1',
    'DB_NAME' => getenv('DB_NAME') ?: 'therapy_management',
    'DB_USER' => getenv('DB_USER') ?: 'root',
    'DB_PASS' => getenv('DB_PASS') ?: '',
    'DB_CHARSET' => getenv('DB_CHARSET') ?: 'utf8mb4',
];

function db(): PDO
{
    static $pdo = null;
    global $env;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $env['DB_HOST'], $env['DB_NAME'], $env['DB_CHARSET']);
        $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], $options);
    } catch (PDOException $exception) {
        if ((string) $exception->getCode() === '1049') {
            $installer = APP_URL . '/install.php';
            exit('Database is not installed yet. Open <a href="' . htmlspecialchars($installer, ENT_QUOTES, 'UTF-8') . '">the installer</a> to create it.');
        }
        throw $exception;
    }

    return $pdo;
}

function server_db(): PDO
{
    global $env;

    $dsn = sprintf('mysql:host=%s;charset=%s', $env['DB_HOST'], $env['DB_CHARSET']);
    return new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
