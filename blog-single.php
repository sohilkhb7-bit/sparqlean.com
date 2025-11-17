<?php
require_once __DIR__ . '/app/functions.php';

$pdo = getPDO();

// ------------------------------
// Validate slug
// ------------------------------
$slug = sanitize($_GET['slug'] ?? '', 200);
if ($slug === '') {
    header("Location: blog.php");
    exit;
}

// ------------------------------
// Fetch blog securely
// ------------------------------
$sql = "SELECT * FROM blogs WHERE slug = :slug AND status = 'published' LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([':slug' => $slug]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    header("Location: blog.php");
    exit;
}

// ------------------------------
// Update views (atomic)
// ------------------------------
$update = $pdo->prepare("UPDATE blogs SET views = views + 1 WHERE id = :id");
$update->execute([':id' => $blog['id']]);

// ------------------------------
// Related posts (same category)
// ------------------------------
$related_sql = "
    SELECT id, title, slug, excerpt, featured_image 
    FROM blogs 
    WHERE category = :cat 
      AND id != :id 
      AND status = 'published'
    ORDER BY RAND()
    LIMIT 3
";

$related_stmt = $pdo->prepare($related_sql);
$related_stmt->execute([
    ':cat' => $blog['category'],
    ':id'  => $blog['id']
]);
$related_posts = $related_stmt->fetchAll(PDO::FETCH_ASSOC);

// SEO Meta
$page_title = htmlspecialchars($blog['title']) . " | SparQlean Blog";
$page_description = htmlspecialchars($blog['excerpt']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <meta name="description" content="<?= $page_description ?>">
  <meta name="keywords" content="<?= htmlspecialchars($blog['tags'] ?? '') ?>">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="<?= htmlspecialchars($blog['title']) ?>">
  <meta property="og:description" content="<?= $page_description ?>">
  <meta property="og:image" content="uploads/blog/<?= htmlspecialchars($blog['featured_image']) ?>">
  <meta property="og:type" content="article">

  <!-- Include common link tags (global CSS) -->
  <?php include('includes/link.php'); ?>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Blog Single Page Specific Styles (MUST be after global CSS) -->
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: #fff;
      color: #0b1220;
      line-height: 1.7;
    }

    h1, h2, h3, h4 {
      font-family: 'Sora', sans-serif;
    }

    /* ================== HERO SECTION ================== */
    .hero {
      background: linear-gradient(135deg, #2d4a3e 0%, #4a5d4a 100%);
      padding: 140px 20px 80px;
      text-align: center;
      color: white;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
      opacity: 0.3;
    }

    .hero-content {
      max-width: 900px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .hero-category {
      display: inline-block;
      background: #FFD600;
      color: #000;
      padding: 10px 24px;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 24px;
    }

    .hero-title {
      font-size: clamp(36px, 6vw, 58px);
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 24px;
    }

    .hero-meta {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
      color: rgba(255, 255, 255, 0.9);
      font-size: 15px;
      margin-bottom: 32px;
    }

    .meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .breadcrumb {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.1);
      padding: 10px 20px;
      border-radius: 30px;
      font-size: 14px;
    }

    .breadcrumb a {
      color: #FFD600;
      text-decoration: none;
      transition: opacity 0.3s ease;
    }

    .breadcrumb a:hover {
      opacity: 0.8;
    }

    /* ================== FEATURED IMAGE ================== */
    .article-featured-image {
      width: 100%;
      max-width: 1200px;
      margin: -60px auto 60px;
      padding: 0 20px;
      position: relative;
      z-index: 10;
    }

    .featured-image-wrapper {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .article-featured-image img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ================== ARTICLE CONTENT ================== */
    .article-container {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 20px 80px;
    }

    .article-content {
      font-size: 18px;
      line-height: 1.8;
      color: #374151;
    }

    .article-content h2 {
      font-size: 32px;
      font-weight: 700;
      margin: 40px 0 20px;
      color: #0b1220;
    }

    .article-content h3 {
      font-size: 24px;
      font-weight: 600;
      margin: 32px 0 16px;
      color: #0b1220;
    }

    .article-content p {
      margin-bottom: 20px;
    }

    .article-content ul,
    .article-content ol {
      margin: 20px 0;
      padding-left: 30px;
    }

    .article-content li {
      margin-bottom: 12px;
    }

    .article-content blockquote {
      border-left: 4px solid #FFD600;
      padding: 20px 30px;
      margin: 30px 0;
      background: #f9fafb;
      border-radius: 8px;
      font-style: italic;
      font-size: 20px;
    }

    .article-content img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      margin: 30px 0;
    }

    /* ================== TAGS & SHARE ================== */
    .article-footer {
      max-width: 800px;
      margin: 60px auto 0;
      padding: 40px 20px;
      border-top: 2px solid #e5e7eb;
    }

    .article-tags {
      margin-bottom: 30px;
    }

    .article-tags h4 {
      font-size: 16px;
      margin-bottom: 12px;
      color: #6b7280;
      font-weight: 600;
    }

    .tag-list {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .tag {
      padding: 8px 16px;
      background: #f3f4f6;
      border-radius: 20px;
      font-size: 14px;
      color: #4b5563;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .tag:hover {
      background: #FFD600;
      color: #000;
    }

    .share-section {
      margin-top: 30px;
    }

    .share-section h4 {
      font-size: 16px;
      margin-bottom: 12px;
      color: #6b7280;
      font-weight: 600;
    }

    .share-buttons {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .share-btn {
      padding: 12px 24px;
      border-radius: 8px;
      color: white;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .share-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .share-btn.facebook {
      background: #1877f2;
    }

    .share-btn.twitter {
      background: #1da1f2;
    }

    .share-btn.linkedin {
      background: #0077b5;
    }

    .share-btn.whatsapp {
      background: #25d366;
    }

    /* ================== RELATED POSTS ================== */
    .related-posts {
      max-width: 1200px;
      margin: 80px auto;
      padding: 60px 20px;
      background: #f9fafb;
      border-radius: 16px;
    }

    .related-posts h3 {
      font-size: 32px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 40px;
      color: #0b1220;
    }

    .related-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .related-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      text-decoration: none;
      color: inherit;
    }

    .related-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .related-thumb {
      height: 200px;
      background-size: cover;
      background-position: center;
    }

    .related-content {
      padding: 24px;
    }

    .related-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 10px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      color: #0b1220;
    }

    .related-excerpt {
      font-size: 14px;
      color: #6b7280;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* ================== BACK TO TOP BUTTON ================== */
    .back-to-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: #2d4a3e;
      color: white;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 999;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .back-to-top.visible {
      opacity: 1;
      visibility: visible;
    }

    .back-to-top:hover {
      background: #FFD600;
      color: #000;
      transform: translateY(-4px);
    }

    /* ================== RESPONSIVE ================== */
    @media (max-width: 768px) {
      .nav-menu {
        position: fixed;
        top: 70px;
        left: -100%;
        flex-direction: column;
        background: white;
        width: 100%;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: left 0.3s ease;
        align-items: flex-start;
      }

      .nav-menu.active {
        left: 0;
      }

      .mobile-toggle {
        display: block;
      }

      .hero {
        padding: 120px 20px 60px;
      }

      .article-content {
        font-size: 16px;
      }

      .article-content h2 {
        font-size: 28px;
      }

      .article-content h3 {
        font-size: 22px;
      }

      .hero-meta {
        font-size: 13px;
        gap: 12px;
      }

      .related-grid {
        grid-template-columns: 1fr;
      }

      .share-buttons {
        flex-direction: column;
      }

      .share-btn {
        justify-content: center;
      }
    }
  </style>
</head>

<body>

  <?php include('includes/header.php'); ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <div class="breadcrumb">
        <a href="blog.php"><i class="fas fa-arrow-left"></i> Back to Blog</a>
      </div>
      
      <div class="hero-category"><?= htmlspecialchars($blog['category']); ?></div>
      
      <h1 class="hero-title"><?= htmlspecialchars($blog['title']); ?></h1>
      
      <div class="hero-meta">
        <div class="meta-item">
          <i class="fas fa-user-circle"></i>
          <span><?= htmlspecialchars($blog['author']); ?></span>
        </div>
        <div class="meta-item">
          <i class="fas fa-calendar"></i>
          <span><?= date('M d, Y', strtotime($blog['created_at'])); ?></span>
        </div>
        <div class="meta-item">
          <i class="fas fa-clock"></i>
          <span><?= htmlspecialchars($blog['read_time']); ?></span>
        </div>
        <div class="meta-item">
          <i class="fas fa-eye"></i>
          <span><?= number_format($blog['views'] + 1); ?> views</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Image -->
  <div class="article-featured-image">
    <div class="featured-image-wrapper">
      <img src="uploads/blog/<?= htmlspecialchars($blog['featured_image']); ?>" 
           alt="<?= htmlspecialchars($blog['title']); ?>">
    </div>
  </div>

  <!-- Article Content -->
  <article class="article-container">
    <div class="article-content">
      <?= $blog['content']; ?>
    </div>
  </article>

  <!-- Article Footer -->
  <footer class="article-footer">

    <?php if (!empty($blog['tags'])): ?>
    <div class="article-tags">
      <h4>Tags:</h4>
      <div class="tag-list">
        <?php foreach (explode(',', $blog['tags']) as $tag): ?>
          <span class="tag"><?= htmlspecialchars(trim($tag)); ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="share-section">
      <h4>Share this article:</h4>
      
      <?php 
      // Dynamic URL that works on localhost and live site
      $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
      $host = $_SERVER['HTTP_HOST'];
      $uri = $_SERVER['REQUEST_URI'];
      $full_url = $protocol . "://" . $host . $uri;
      ?>

      <div class="share-buttons">
        <a class="share-btn facebook" target="_blank" 
           href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($full_url); ?>">
          <i class="fab fa-facebook-f"></i> Facebook
        </a>
        <a class="share-btn twitter" target="_blank"
           href="https://twitter.com/intent/tweet?url=<?= urlencode($full_url); ?>&text=<?= urlencode($blog['title']); ?>">
          <i class="fab fa-twitter"></i> Twitter
        </a>
        <a class="share-btn linkedin" target="_blank"
           href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($full_url); ?>">
          <i class="fab fa-linkedin-in"></i> LinkedIn
        </a>
        <a class="share-btn whatsapp" target="_blank"
           href="https://wa.me/?text=<?= urlencode($blog['title'] . ' - ' . $full_url); ?>">
          <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </footer>

  <!-- Related Posts -->
  <?php if (!empty($related_posts)): ?>
  <section class="related-posts">
    <h3>Related Articles</h3>
    <div class="related-grid">
      
      <?php foreach ($related_posts as $rel): ?>
      <a href="blog-single.php?slug=<?= urlencode($rel['slug']); ?>" class="related-card">
        <div class="related-thumb" 
             style="background-image: url('uploads/blog/<?= htmlspecialchars($rel['featured_image']); ?>');"></div>
        <div class="related-content">
          <h4 class="related-title"><?= htmlspecialchars($rel['title']); ?></h4>
          <p class="related-excerpt"><?= htmlspecialchars($rel['excerpt']); ?></p>
        </div>
      </a>
      <?php endforeach; ?>

    </div>
  </section>
  <?php endif; ?>

  <!-- Footer -->
  <?php include('includes/footer.php'); ?>

  <!-- Back to Top Button -->
  <div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
  </div>

  <script>
    // Mobile Menu Toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');

    mobileToggle.addEventListener('click', () => {
      navMenu.classList.toggle('active');
      const icon = mobileToggle.querySelector('i');
      if (navMenu.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
      } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      }
    });

    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-menu a').forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        const icon = mobileToggle.querySelector('i');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      });
    });

    // Back to Top Button
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    });

    backToTop.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Share Article Function
    function shareArticle(platform) {
      const url = encodeURIComponent(window.location.href);
      const title = encodeURIComponent(document.querySelector('.hero-title').textContent);
      
      let shareUrl = '';
      
      switch(platform) {
        case 'facebook':
          shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
          break;
        case 'twitter':
          shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
          break;
        case 'linkedin':
          shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
          break;
        case 'whatsapp':
          shareUrl = `https://wa.me/?text=${title}%20${url}`;
          break;
      }
      
      if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
      }
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
          e.preventDefault();
          document.querySelector(href).scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });
  </script>

</body>
</html>