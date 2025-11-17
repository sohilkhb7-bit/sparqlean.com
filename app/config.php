<?php
// app/config.php
declare(strict_types=1);

/* ------------------------------------------
   Load .env
------------------------------------------ */

$env = [];
$envPath = __DIR__ . '/../.env';

if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $env[trim($k)] = trim($v);
    }
}

function env(string $k, $default = null) {
    global $env;
    return $env[$k] ?? $default;
}

/* ------------------------------------------
   Timezone
------------------------------------------ */

date_default_timezone_set(env('TIMEZONE', 'Asia/Kolkata'));

/* ------------------------------------------
   Session Security
------------------------------------------ */

if (session_status() !== PHP_SESSION_ACTIVE) {
    $cookie = session_get_cookie_params();

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => $cookie['path'],
        'domain'   => $_SERVER['HTTP_HOST'] ?? '',
        'secure'   => (stripos(env('APP_URL', ''), 'https://') === 0),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/* ------------------------------------------
   PDO Instance
------------------------------------------ */

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dsn  = "mysql:host=" . env('DB_HOST','localhost') .
            ";dbname=" . env('DB_NAME','sparqlean_db') .
            ";charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, env('DB_USER','root'), env('DB_PASS',''), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'error'   => 'Database connection failed',
            'debug'   => $e->getMessage()
        ]));
    }

    return $pdo;
}
