<?php
// admin/blogs.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$pdo = getPDO();

$page = max(1, (int)($_GET['page'] ?? 1));
$per = 15;
$offset = ($page - 1) * $per;

$total = (int)$pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$pages = max(1, ceil($total / $per));

$stmt = $pdo->prepare("SELECT * FROM blogs ORDER BY created_at DESC LIMIT :l OFFSET :o");
$stmt->bindValue(':l', $per, PDO::PARAM_INT);
$stmt->bindValue(':o', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Blogs</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Blogs <a class="btn" href="blog-create.php">+ New</a></h1>
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['category']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
        <td><?= (int)$r['views'] ?></td>
        <td>
          <a href="../blog-single.php?slug=<?= urlencode($r['slug']) ?>" target="_blank">View</a> |
          <a href="blog-edit.php?id=<?= $r['id'] ?>">Edit</a> |
          <a href="blog-delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete post?')">Delete</a>
        </td>
      </tr>
    <?php endforeach;?>
    </tbody>
  </table>

  <div class="pagination">
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <a class="<?= $i===$page ? 'active' : '' ?>" href="?page=<?=$i?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
</body>
</html>
