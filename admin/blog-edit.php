<?php
// admin/blog-edit.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$pdo = getPDO();
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('blogs.php');

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch();
if (!$blog) redirect('blogs.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? '')) $err = 'Invalid CSRF';
    else {
        $title = sanitize($_POST['title'] ?? '', 255);
        $slug = sanitize($_POST['slug'] ?? '', 255) ?: preg_replace('/[^a-z0-9\-]+/i', '-', strtolower($title));
        $excerpt = $_POST['excerpt'] ?? '';
        $content = $_POST['content'] ?? '';
        $category = sanitize($_POST['category'] ?? '', 100);
        $tags = sanitize($_POST['tags'] ?? '', 255);
        $read_time = sanitize($_POST['read_time'] ?? '2 min read', 50);
        $status = in_array($_POST['status'] ?? 'published', ['published','draft']) ? $_POST['status'] : 'published';

        $img = $blog['featured_image'];
        if (!empty($_FILES['featured_image']['name'])) {
            $upload = upload_image($_FILES['featured_image'], __DIR__ . '/../uploads/blog');
            if ($upload === false) $err = 'Image upload failed';
            else $img = $upload;
        }

        if (!$err) {
            $upd = $pdo->prepare("UPDATE blogs SET title=:t, slug=:s, excerpt=:ex, content=:c, featured_image=:img, category=:cat, tags=:tags, read_time=:rt, status=:st WHERE id=:id");
            $upd->execute([
                ':t'=>$title, ':s'=>$slug, ':ex'=>$excerpt, ':c'=>$content, ':img'=>$img,
                ':cat'=>$category, ':tags'=>$tags, ':rt'=>$read_time, ':st'=>$status, ':id'=>$id
            ]);
            header('Location: blogs.php'); exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Blog</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Edit Blog</h1>
  <?php if ($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>">
    <label>Title<input name="title" value="<?=htmlspecialchars($blog['title'])?>" required></label>
    <label>Slug<input name="slug" value="<?=htmlspecialchars($blog['slug'])?>"></label>
    <label>Excerpt<textarea name="excerpt"><?=htmlspecialchars($blog['excerpt'])?></textarea></label>
    <label>Content<textarea name="content" rows="12"><?=htmlspecialchars($blog['content'])?></textarea></label>
    <label>Category<input name="category" value="<?=htmlspecialchars($blog['category'])?>"></label>
    <label>Tags<input name="tags" value="<?=htmlspecialchars($blog['tags'])?>"></label>
    <label>Read time<input name="read_time" value="<?=htmlspecialchars($blog['read_time'])?>"></label>
    <label>Featured image<input type="file" name="featured_image" accept="image/*"></label>
    <?php if ($blog['featured_image']): ?>
      <img src="/uploads/blog/<?=htmlspecialchars($blog['featured_image'])?>" style="max-width:200px;display:block;margin:6px 0;">
    <?php endif; ?>
    <label>Status
      <select name="status">
        <option value="published" <?= $blog['status']==='published'?'selected':'' ?>>Published</option>
        <option value="draft" <?= $blog['status']==='draft'?'selected':'' ?>>Draft</option>
      </select>
    </label>
    <button type="submit">Save</button>
  </form>
</div>
</body>
</html>
