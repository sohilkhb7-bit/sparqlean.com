<?php
// app/whatsapp_worker.php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pdo = getPDO();
$maxAttempts = 5;
$maxPerRun = 10;
$sql = "SELECT * FROM notification_queue WHERE status = 'pending' ORDER BY created_at ASC LIMIT :limit";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $maxPerRun, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
if (!$rows) exit(0);
$apiToken = env('WHATSAPP_API_TOKEN','');
$phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID','');
foreach ($rows as $row) {
    try {
        $id = (int)$row['id'];
        $phone = $row['phone'];
        $message = $row['message'];
        $sent = false;
        $responseBody = null;
        if ($apiToken && $phoneNumberId) {
            $url = "https://graph.facebook.com/v18.0/{$phoneNumberId}/messages";
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'text',
                'text' => ['body' => $message]
            ];
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $apiToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $responseBody = $resp ?: '';
            if ($code >= 200 && $code < 300) $sent = true;
        } else {
            $sent = false;
            $responseBody = 'No API configured; fallback available';
        }
        if ($sent) {
            $u = "UPDATE notification_queue SET status = 'sent', attempts = attempts + 1, last_attempt_at = NOW() WHERE id = :id";
            $ust = $pdo->prepare($u);
            $ust->execute([':id' => $id]);
            app_log('info', 'WhatsApp sent', ['id'=>$id,'phone'=>$phone]);
        } else {
            $u = "UPDATE notification_queue SET attempts = attempts + 1, last_attempt_at = NOW(), status = CASE WHEN attempts+1 >= :max THEN 'failed' ELSE 'pending' END WHERE id = :id";
            $ust = $pdo->prepare($u);
            $ust->execute([':max' => $maxAttempts, ':id' => $id]);
            app_log('warn', 'WhatsApp send failed', ['id'=>$id,'phone'=>$phone,'response'=>$responseBody]);
        }
    } catch (Throwable $ex) {
        app_log('error', 'Worker exception', ['exception' => $ex->getMessage()]);
    }
}
ha