<?php
// admin/dashboard.php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$pdo = getPDO();
$totals = [
    'bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending_notifications' => (int)$pdo->query("SELECT COUNT(*) FROM notification_queue WHERE status='pending'")->fetchColumn(),
    'blogs' => (int)$pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn()
];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Dashboard</h1>
  <div class="cards">
    <div class="card">Bookings<br><strong><?= $totals['bookings'] ?></strong></div>
    <div class="card">Pending Notifications<br><strong><?= $totals['pending_notifications'] ?></strong></div>
    <div class="card">Blog Posts<br><strong><?= $totals['blogs'] ?></strong></div>
  </div>
</div>
</body>
</html>
