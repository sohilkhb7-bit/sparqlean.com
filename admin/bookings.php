<?php
// admin/bookings.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$pdo = getPDO();

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC");
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=\"bookings.csv\"');
    $out = fopen('php://output','w');
    fputcsv($out, ['id','full_name','mobile','service','pickup_date','time_slot','instructions','status','created_at']);
    while ($r = $stmt->fetch()) {
        fputcsv($out, [$r['id'],$r['full_name'],$r['mobile'],$r['service'],$r['pickup_date'],$r['time_slot'],$r['instructions'],$r['status'],$r['created_at']]);
    }
    exit;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$per = 20; $offset = ($page - 1) * $per;
$total = (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pages = max(1, ceil($total / $per));
$stmt = $pdo->prepare("SELECT * FROM bookings ORDER BY created_at DESC LIMIT :l OFFSET :o");
$stmt->bindValue(':l',$per,PDO::PARAM_INT);
$stmt->bindValue(':o',$offset,PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Bookings</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Bookings <a class="btn" href="?export=csv">Export CSV</a></h1>
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Name</th><th>Mobile</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><?= htmlspecialchars($r['mobile']) ?></td>
          <td><?= htmlspecialchars($r['service']) ?></td>
          <td><?= htmlspecialchars($r['pickup_date']) ?></td>
          <td><?= htmlspecialchars($r['time_slot']) ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>

  <div class="pagination">
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <a class="<?= $i===$page ? 'active' : '' ?>" href="?page=<?=$i?>"><?=$i?></a>
    <?php endfor;?>
  </div>
</div>
</body>
</html>
