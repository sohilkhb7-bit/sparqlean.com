<?php
// admin/change-password.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$pdo = getPDO();
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? '')) $err = 'Invalid CSRF';
    else {
        $current = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        if ($new !== $confirm) $err = 'New passwords do not match';
        else {
            $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = :id");
            $stmt->execute([':id' => $_SESSION['admin_id']]);
            $row = $stmt->fetch();
            if (!$row || !password_verify($current, $row['password'])) $err = 'Current password incorrect';
            else {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE admins SET password = :pw WHERE id = :id")->execute([':pw' => $hash, ':id' => $_SESSION['admin_id']]);
                $msg = 'Password changed successfully';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Change Password</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Change Password</h1>
  <?php if ($msg): ?><div class="alert success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>">
    <label>Current password<input type="password" name="current" required></label>
    <label>New password<input type="password" name="new" required></label>
    <label>Confirm new password<input type="password" name="confirm" required></label>
    <button type="submit">Change</button>
  </form>
</div>
</body>
</html>
