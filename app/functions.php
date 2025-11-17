<?php
// app/functions.php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/* ------------------------------------------
   Sanitize
------------------------------------------ */
function sanitize(string $v, int $max = 1000): string {
    $v = trim($v);
    $v = preg_replace('/[\x00-\x1F\x7F]/u', '', $v);
    $v = mb_substr($v, 0, $max);
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ------------------------------------------
   CSRF
------------------------------------------ */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(string $token): bool {
    return isset($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}

/* ------------------------------------------
   Rate Limit
------------------------------------------ */
function check_rate_limit(PDO $pdo, string $ip, int $limit_per_hour): bool {
    $sql = "SELECT COUNT(*) FROM booking_rate_limit 
            WHERE ip = :ip 
            AND created_at >= NOW() - INTERVAL 1 HOUR";
    $st = $pdo->prepare($sql);
    $st->execute([':ip' => $ip]);
    return ((int)$st->fetchColumn() < $limit_per_hour);
}

function log_rate_hit(PDO $pdo, string $ip): void {
    $sql = "INSERT INTO booking_rate_limit (ip, created_at) 
            VALUES (:ip, NOW())";
    $pdo->prepare($sql)->execute([':ip' => $ip]);
}

/* ------------------------------------------
   Logging
------------------------------------------ */
function app_log(string $level, string $msg, array $meta = []): void {
    try {
        $pdo = getPDO();
        $sql = "INSERT INTO app_logs (level, message, meta, created_at)
                VALUES (:l, :m, :meta, NOW())";
        $pdo->prepare($sql)->execute([
            ':l' => $level,
            ':m' => $msg,
            ':meta' => json_encode($meta, JSON_UNESCAPED_UNICODE)
        ]);
    } catch (Throwable $e) {
        error_log("LOG_FAIL: {$level} {$msg}");
    }
}

/* ------------------------------------------
   reCAPTCHA
------------------------------------------ */
function verify_recaptcha(string $response): bool {
    $secret = env('RECAPTCHA_SECRET_KEY', '');
    if (!$secret) return true;

    $url = "https://www.google.com/recaptcha/api/siteverify";
    $data = http_build_query([
        'secret' => $secret,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null
    ]);

    $opts = ['http'=>[
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content'=> $data,
        'timeout'=> 5
    ]];

    $resp = @file_get_contents($url, false, stream_context_create($opts));
    if (!$resp) return false;

    $json = json_decode($resp, true);
    return ($json['success'] ?? false) === true;
}
