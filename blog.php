<?php
require_once __DIR__ . '/app/functions.php';


$pdo = getPDO();

// ------------------------------
// Pagination
// ------------------------------
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 9;
$offset = ($page - 1) * $per_page;

// ------------------------------
// Search + Category filters
// ------------------------------
$search = sanitize($_GET['search'] ?? '', 200);
$category = sanitize($_GET['category'] ?? '', 100);

$where = "WHERE status = 'published'";
$params = [];

// Search
if ($search !== '') {
    $where .= " AND (title LIKE :search OR excerpt LIKE :search OR tags LIKE :search)";
    $params[':search'] = "%$search%";
}

// Category
if ($category !== '') {
    $where .= " AND category = :category";
    $params[':category'] = $category;
}

// ------------------------------
// Count total blogs
// ------------------------------
$count_sql = "SELECT COUNT(*) FROM blogs $where";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_blogs = (int)$count_stmt->fetchColumn();
$total_pages = max(1, ceil($total_blogs / $per_page));

// ------------------------------
// Fetch paginated blogs
// ------------------------------
$sql = "
    SELECT * FROM blogs
    $where
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

// Bind filter params
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', (int)$per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

$stmt->execute();
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ------------------------------
// Fetch categories for filter
// ------------------------------
$cat_stmt = $pdo->query("
    SELECT DISTINCT category 
    FROM blogs 
    WHERE status='published' 
    ORDER BY category
");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog - Laundry Tips & Fabric Care | SparQlean</title>
  <meta name="description" content="Expert laundry tips, fabric care guides, and time-saving hacks from SparQlean. Learn how to keep your clothes fresh and clean.">
  
  <?php include('includes/link.php'); ?>
  <link rel="stylesheet" href="assets/css/blog-main.css">
</head>
<body>

<?php include('includes/header.php'); ?>

<section class="blog-hero">
    <h1>SparQlean Blog</h1>
    <p>Expert laundry tips, fabric care guides & time-saving hacks</p>
</section>

<div class="container">

    <!-- FILTERS & SEARCH -->
    <div class="blog-controls">

        <div class="category-filters">
          <a href="blog.php" class="category-btn <?= empty($category) ? 'active' : ''; ?>">All</a>

          <?php foreach ($categories as $cat): ?>
            <a href="?category=<?= urlencode($cat['category']); ?>" 
               class="category-btn <?= ($category === $cat['category']) ? 'active' : ''; ?>">
              <?= htmlspecialchars($cat['category']); ?>
            </a>
          <?php endforeach; ?>
        </div>

        <form method="GET" class="search-box">
          <?php if ($category): ?>
            <input type="hidden" name="category" value="<?= htmlspecialchars($category); ?>">
          <?php endif; ?>

          <input type="text" 
                 name="search" 
                 class="search-input" 
                 placeholder="Search blog posts..." 
                 value="<?= htmlspecialchars($search); ?>">

          <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
          </button>
        </form>
    </div>

    <!-- BLOG GRID -->
    <?php if (count($blogs) > 0): ?>
      <div class="blog-grid">
        <?php foreach ($blogs as $blog): ?>
          <article class="blog-card">
            
            <div class="blog-thumbnail" 
                 style="background-image: url('uploads/blog/<?= htmlspecialchars($blog['featured_image']); ?>');">
              <div class="blog-category"><?= htmlspecialchars($blog['category']); ?></div>
            </div>

            <div class="blog-content">

              <h3 class="blog-title"><?= htmlspecialchars($blog['title']); ?></h3>

              <p class="blog-excerpt"><?= htmlspecialchars($blog['excerpt']); ?></p>

              <?php if ($blog['tags']): ?>
                <div class="blog-tags">
                  Tags: <span><?= htmlspecialchars($blog['tags']); ?></span>
                </div>
              <?php endif; ?>

              <div class="blog-meta">
                <div class="blog-author">
                  <i class="fas fa-user-circle"></i>
                  <?= htmlspecialchars($blog['author']); ?>
                </div>
                <div class="blog-date">
                  <i class="fas fa-clock"></i>
                  <?= htmlspecialchars($blog['read_time']); ?>
                </div>
              </div>

              <a href="blog-single.php?slug=<?= urlencode($blog['slug']); ?>" class="read-more-btn">
                Read More →
              </a>

            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- PAGINATION -->
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?page=<?= $page - 1; ?><?= $search ? '&search=' . urlencode($search) : ''; ?><?= $category ? '&category=' . urlencode($category) : ''; ?>" 
             class="page-btn">← Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <a href="?page=<?= $i; ?><?= $search ? '&search=' . urlencode($search) : ''; ?><?= $category ? '&category=' . urlencode($category) : ''; ?>" 
             class="page-btn <?= ($i === $page) ? 'active' : ''; ?>">
            <?= $i; ?>
          </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
          <a href="?page=<?= $page + 1; ?><?= $search ? '&search=' . urlencode($search) : ''; ?><?= $category ? '&category=' . urlencode($category) : ''; ?>" 
             class="page-btn">Next →</a>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-search"></i>
        <h3>No blog posts found</h3>
        <p>Try adjusting your search or filter criteria</p>
      </div>
    <?php endif; ?>

</div>

<?php include('includes/footer.php'); ?>

</body>
</html>
