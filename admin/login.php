<?php
// admin/login.php
require_once __DIR__ . '/../includes/init.php';

// If already logged in, redirect
if (admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '', 150);
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Enter username & password';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();

        if ($row) {
            // prefer password_hash/verify if stored that way
            if (password_needs_rehash($row['password'], PASSWORD_DEFAULT) || strlen($row['password']) === 64) {
                // If password is stored as SHA2 (legacy 64 chars) or needs rehash,
                // try both: first sha256 compare, then password_verify
                $sha = hash('sha256', $password);
                if (hash_equals($row['password'], $sha)) {
                    // Re-hash into password_hash for future-proof
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $pdo->prepare('UPDATE admins SET password = :pw WHERE id = :id')->execute([':pw'=>$newHash, ':id'=>$row['id']]);
                    admin_login((int)$row['id']);
                    header('Location: dashboard.php'); exit;
                }
            }
            // Standard password_verify (best path)
            if (password_verify($password, $row['password'])) {
                admin_login((int)$row['id']);
                header('Location: dashboard.php'); exit;
            }
        }
        $err = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin-login-page">
  <main class="admin-login">
    <h2>Admin Login</h2>
    <?php if ($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <label>Username
        <input name="username" required autofocus>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <button type="submit">Sign in</button>
    </form>
  </main>
</body>
</html>
