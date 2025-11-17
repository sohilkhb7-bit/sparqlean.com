<?php
// admin/blog-create.php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$pdo = getPDO();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? '')) { $err = 'Invalid CSRF token'; }
    else {
        $title = sanitize($_POST['title'] ?? '', 255);
        $slug = sanitize($_POST['slug'] ?? '', 255);
        if ($slug === '') {
            $slug = preg_replace('/[^a-z0-9\-]+/i', '-', strtolower($title));
        }
        $excerpt = $_POST['excerpt'] ?? '';
        $content = $_POST['content'] ?? '';
        $category = sanitize($_POST['category'] ?? '', 100);
        $tags = sanitize($_POST['tags'] ?? '', 255);
        $read_time = sanitize($_POST['read_time'] ?? '2 min read', 50);
        $status = in_array($_POST['status'] ?? 'published', ['published','draft']) ? $_POST['status'] : 'published';

        // image
        $img = null;
        if (!empty($_FILES['featured_image']['name'])) {
            $upload = upload_image($_FILES['featured_image'], __DIR__ . '/../uploads/blog');
            if ($upload === false) $err = 'Image upload failed';
            else $img = $upload;
        }

        if (!$err) {
            $ins = $pdo->prepare("INSERT INTO blogs (title, slug, excerpt, content, featured_image, category, tags, author, read_time, status) VALUES (:t,:s,:ex,:c,:img,:cat,:tags,:auth,:rt,:st)");
            $ins->execute([
                ':t' => $title, ':s' => $slug, ':ex' => $excerpt, ':c' => $content,
                ':img' => $img, ':cat' => $category, ':tags' => $tags,
                ':auth' => ($_SESSION['admin_id'] ?? 'Admin'), ':rt' => $read_time, ':st' => $status
            ]);
            header('Location: blogs.php'); exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Blog</title>
<link rel="stylesheet" href="/assets/css/admin.css"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<div class="admin-main">
  <h1>Create Blog</h1>
  <?php if ($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>">
    <label>Title<input name="title" required></label>
    <label>Slug<input name="slug"></label>
    <label>Excerpt<textarea name="excerpt"></textarea></label>
    <label>Content<textarea name="content" rows="12"></textarea></label>
    <label>Category<input name="category"></label>
    <label>Tags<input name="tags"></label>
    <label>Read time<input name="read_time" value="2 min read"></label>
    <label>Featured image<input type="file" name="featured_image" accept="image/*"></label>
    <label>Status
      <select name="status"><option value="published">Published</option><option value="draft">Draft</option></select>
    </label>
    <button type="submit">Save</button>
  </form>
</div>
</body>
</html>
