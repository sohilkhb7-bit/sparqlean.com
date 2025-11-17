<?php
declare(strict_types=1);

// process-booking.php - robust booking endpoint (JSON)

// buffer and convert PHP errors -> JSON
ob_start();

set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return false;
    throw new ErrorException($message, 0, $severity, $file, $line);
});

register_shutdown_function(function() {
    $err = error_get_last();
    if ($err !== null) {
        @ob_end_clean();
        header('Content-Type: application/json; charset=utf-8', true, 500);
        echo json_encode([
            'success' => false,
            'message' => 'Fatal: ' . ($err['message'] ?? 'unknown'),
        ]);
    }
});

// always return JSON
header('Content-Type: application/json; charset=utf-8');

try {
    // Use includes/init.php so config, session and functions load once and consistently
    require_once __DIR__ . '/includes/init.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }

    // CSRF check
    $csrf = $_POST['csrf_token'] ?? '';
    if (!csrf_check((string)$csrf)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid security token']);
        exit;
    }

    // reCAPTCHA: only verify if secret key is configured
    if (!empty(env('RECAPTCHA_SECRET_KEY', ''))) {
        $recaptcha = $_POST['g-recaptcha-response'] ?? '';
        if (!verify_recaptcha((string)$recaptcha)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'reCAPTCHA verification failed']);
            exit;
        }
    }

    $pdo = getPDO();

    // Rate limit - check then log
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $rateLimit = (int)env('RATE_LIMIT_PER_HOUR', 20);
    if (!check_rate_limit($pdo, (string)$ip, $rateLimit)) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Too many requests. Try again later.']);
        exit;
    }
    // note: log_rate_hit writes a record for this request
    log_rate_hit($pdo, (string)$ip);

    // Sanitize inputs
    $full_name = sanitize((string)($_POST['full_name'] ?? ''), 150);
    $mobile_raw = (string)($_POST['mobile'] ?? '');
    $service = sanitize((string)($_POST['service'] ?? ''), 50);
    $pickup_date = sanitize((string)($_POST['pickup_date'] ?? ''), 10);
    $time_slot = sanitize((string)($_POST['time_slot'] ?? ''), 25);
    $instructions = sanitize((string)($_POST['instructions'] ?? ''), 1000);

    // Validation
    $errors = [];
    if (mb_strlen($full_name) < 2) $errors[] = 'Enter a valid name.';
    $mobile = preg_replace('/\D+/', '', $mobile_raw);
    if (!preg_match('/^[0-9]{10}$/', $mobile)) $errors[] = 'Invalid mobile number (10 digits).';
    if ($service === '') $errors[] = 'Please select a service.';
    if ($pickup_date === '') $errors[] = 'Please select a pickup date.';
    if ($time_slot === '') $errors[] = 'Please select a time slot.';

    // Date validation (allow today and future)
    $dt = DateTime::createFromFormat('Y-m-d', $pickup_date);
    $today = new DateTime('today');
    if (!$dt) $errors[] = 'Invalid pickup date format.';
    elseif ($dt < $today) $errors[] = 'Pickup date must be today or later.';

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }

    // Insert booking + queue notification (transaction)
    $pdo->beginTransaction();
    $insertSql = "INSERT INTO bookings 
        (full_name, mobile, service, pickup_date, time_slot, instructions, status, created_at)
        VALUES (:full_name, :mobile, :service, :pickup_date, :time_slot, :instructions, 'pending', NOW())";
    $stmt = $pdo->prepare($insertSql);
    $stmt->execute([
        ':full_name' => $full_name,
        ':mobile' => $mobile,
        ':service' => $service,
        ':pickup_date' => $pickup_date,
        ':time_slot' => $time_slot,
        ':instructions' => $instructions
    ]);
    $booking_id = (int)$pdo->lastInsertId();

    // Normalize owner phone from env
    $ownerPhoneRaw = env('WHATSAPP_DEFAULT', '919727262224');
    $ownerPhone = preg_replace('/\D+/', '', (string)$ownerPhoneRaw);

    // Build message
    $service_display = ucwords(str_replace('-', ' ', $service));
    $formatted_date = $dt->format('d M Y (l)');

    $messageLines = [
        "🎉 *NEW BOOKING RECEIVED!*",
        "Booking ID: #" . str_pad((string)$booking_id, 5, '0', STR_PAD_LEFT),
        "",
        "👤 Customer: $full_name",
        "📱 Mobile: +91 $mobile",
        "🧺 Service: $service_display",
        "📅 Date: $formatted_date",
        "⏰ Time: $time_slot"
    ];
    if ($instructions !== '') $messageLines[] = "📝 Instructions: $instructions";
    $messageLines[] = "";
    $messageLines[] = "✅ Please confirm pickup with customer.";

    $message = implode("\n", $messageLines);

    // Queue notification
    $notifSql = "INSERT INTO notification_queue (booking_id, phone, message, status, created_at)
                 VALUES (:booking_id, :phone, :message, 'pending', NOW())";
    $stmtNotif = $pdo->prepare($notifSql);
    $stmtNotif->execute([
        ':booking_id' => $booking_id,
        ':phone' => $ownerPhone,
        ':message' => $message
    ]);
    $notification_id = (int)$pdo->lastInsertId();

    $pdo->commit();

    app_log('info', 'Booking created', [
        'booking_id' => $booking_id,
        'name' => $full_name,
        'mobile' => $mobile
    ]);

    // Attempt immediate send via WhatsApp Cloud API if configured
    $sent = false;
    $apiToken = env('WHATSAPP_API_TOKEN', '');
    $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID', '');

    if (!empty($apiToken) && !empty($phoneNumberId)) {
        $url = "https://graph.facebook.com/v18.0/{$phoneNumberId}/messages";
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $ownerPhone,
            'type' => 'text',
            'text' => ['body' => $message]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: ' . 'Bearer ' . $apiToken,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        // success codes 2xx
        if ($resp !== false && $httpCode >= 200 && $httpCode < 300) {
            // mark queued notification sent
            $u = "UPDATE notification_queue SET status = 'sent', attempts = attempts + 1, last_attempt_at = NOW() WHERE id = :id";
            $pdo->prepare($u)->execute([':id' => $notification_id]);
            $sent = true;
            app_log('info', 'WhatsApp sent', ['booking_id'=>$booking_id, 'notification_id'=>$notification_id, 'http'=>$httpCode]);
        } else {
            // log failure (worker will retry)
            app_log('warn', 'WhatsApp send failed', ['booking_id'=>$booking_id, 'notification_id'=>$notification_id, 'http'=>$httpCode, 'resp'=>$resp, 'curl_error'=>$curlErr]);
        }
    } else {
        app_log('info', 'WhatsApp API not configured; queued notification only', ['booking_id'=>$booking_id]);
    }

    // Build response
    $response = [
        'success' => true,
        'message' => 'Booking confirmed! We will contact you shortly.',
        'booking_id' => $booking_id
    ];

    if (!$sent) {
        $response['whatsapp_link'] = 'https://wa.me/' . rawurlencode($ownerPhone) . '?text=' . rawurlencode($message);
        $response['note'] = 'WhatsApp notification queued (or API not configured).';
    }

    echo json_encode($response);
    exit;

} catch (Throwable $ex) {
    @ob_end_clean();
    http_response_code(500);
    // log internal error
    try {
        if (function_exists('app_log')) {
            app_log('error', 'Booking processing failed', ['error' => $ex->getMessage(), 'trace' => $ex->getTraceAsString()]);
        } else {
            error_log('Booking processing failed: ' . $ex->getMessage());
        }
    } catch (Throwable $_) {
        // ignore logging errors
    }

    echo json_encode([
        'success' => false,
        'message' => 'Server error occurred. Please try again or contact us.'
    ]);
    exit;
}
