<?php
// admin/blog-delete.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}
header('Location: blogs.php'); exit;
