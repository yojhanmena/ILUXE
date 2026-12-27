<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'apple_store_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Auto-detección de la URL base
$docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$appRoot = realpath(dirname(__DIR__));
if ($docRoot && $appRoot && strpos($appRoot, $docRoot) === 0) {
    $base = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
    $base = rtrim($base, '/') . '/';
    define('BASE_URL', $base === '/' ? '/' : $base);
} else {
    define('BASE_URL', '/');
}

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }
    return $pdo;
}