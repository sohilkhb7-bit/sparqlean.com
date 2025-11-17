<?php
// app/database.php — PDO bootstrap

declare(strict_types=1);

// Load env() helper from config.php
require_once __DIR__ . '/config.php';

/**
 * Creates and returns a SINGLE PDO instance.
 * Every part of the system uses this same connection.
 */
function getPDO(): PDO {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $host = env('DB_HOST');
    $db   = env('DB_NAME');
    $user = env('DB_USER');
    $pass = env('DB_PASS');

    if (!$host || !$db) {
        die("❌ Database configuration missing in .env");
    }

    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // Enterprise-grade structured failure
        http_response_code(500);
        die(json_encode([
            "success" => false,
            "error"   => "Database connection failed",
            "debug"   => $e->getMessage()
        ]));
    }

    return $pdo;
}
