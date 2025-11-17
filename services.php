<?php require_once __DIR__ . '/includes/init.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Services - Premium Laundry Solutions | SparQlean</title>
  <meta name="description" content="Explore SparQlean's premium laundry services in Surat - Wash & Fold, Dry Cleaning, Steam Iron, Shoe Cleaning, and more. Professional care for all your fabrics.">
  
  <?php include('includes/link.php'); ?>
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: #ffffff;
      color: #1a1a1a;
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'Sora', sans-serif;
    }

    /* ================== HERO SECTION ================== */
    .services-hero {
      position: relative;
      background:linear-gradient(135deg, #2d4a3e 0%, #4a5d4a 100%);
      padding: 140px 20px 80px;
      text-align: center;
      color: white;
      overflow: hidden;
    }

    .services-hero::before {
      content: '';
      position: absolute;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(255, 214, 0, 0.15) 0%, transparent 70%);
      top: -300px;
      right: -300px;
      animation: pulseGlow 4s ease-in-out infinite;
    }

    @keyframes pulseGlow {
      0%, 100% { transform: scale(1); opacity: 0.15; }
      50% { transform: scale(1.1); opacity: 0.25; }
    }

    .services-hero h1 {
      font-size: clamp(36px, 6vw, 64px);
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
      animation: fadeInUp 0.8s ease-out;
    }

    .services-hero p {
      font-size: clamp(16px, 2vw, 20px);
      opacity: 0.9;
      max-width: 700px;
      margin: 0 auto;
      position: relative;
      animation: fadeInUp 0.8s ease-out 0.2s backwards;
    }

    .highlight {
      background: linear-gradient(135deg, #FFD600, #FF9800);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* ================== SERVICE TABS ================== */
    .service-tabs-container {
      max-width: 1200px;
      margin: -40px auto 0;
      padding: 0 20px;
      position: relative;
      z-index: 10;
    }

    .service-tabs {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      padding: 24px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      animation: fadeInUp 0.8s ease-out 0.4s backwards;
    }

    .service-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      background: white;
      border: 2px solid rgba(0, 0, 0, 0.08);
      padding: 12px 20px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      color: #333;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      position: relative;
      overflow: hidden;
    }

    .service-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #FFD600, #FF9800);
      transform: translateY(100%);
      transition: transform 0.3s ease;
      z-index: -1;
    }

    .service-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255, 214, 0, 0.3);
      border-color: #FFD600;
    }

    .service-btn.active {
      background: linear-gradient(135deg, #FFD600, #FF9800);
      color: #000;
      border-color: transparent;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255, 214, 0, 0.4);
    }

    .service-btn .icon {
      font-size: 20px;
      transition: transform 0.3s ease;
    }

    .service-btn:hover .icon,
    .service-btn.active .icon {
      transform: scale(1.2) rotate(10deg);
    }

    /* ================== SERVICE CONTENT ================== */
    .service-content-section {
      max-width: 1400px;
      margin: 80px auto;
      padding: 0 40px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
      min-height: 500px;
    }

    .service-text {
      opacity: 0;
      transform: translateX(-40px);
      transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .service-text.active {
      opacity: 1;
      transform: translateX(0);
    }

    .service-text h2 {
      font-size: clamp(32px, 5vw, 56px);
      font-weight: 700;
      color: #000;
      margin-bottom: 24px;
      line-height: 1.2;
    }

    .service-text .desc-1 {
      font-size: 20px;
      color: #333;
      line-height: 1.7;
      margin-bottom: 24px;
      font-weight: 500;
    }

    .service-text .desc-2 {
      font-size: 17px;
      color: #666;
      line-height: 1.8;
      margin-bottom: 32px;
    }

    .service-footer {
      font-size: 18px;
      font-weight: 600;
      color: #000;
      padding: 20px;
      background: linear-gradient(135deg, rgba(255, 214, 0, 0.1), rgba(255, 152, 0, 0.05));
      border-left: 4px solid #FFD600;
      border-radius: 8px;
    }

    .service-media {
      position: relative;
      opacity: 0;
      transform: translateX(40px);
      transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .service-media.active {
      opacity: 1;
      transform: translateX(0);
    }

    .service-video,
    .service-image {
      width: 100%;
      max-width: 600px;
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      transition: all 0.4s ease;
    }

    .service-video:hover,
    .service-image:hover {
      transform: scale(1.02);
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.2);
    }

    .service-image {
      object-fit: cover;
      height: 400px;
    }

    /* ================== HOW IT WORKS ================== */
    .how-it-works {
      padding: 100px 20px;
      background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
    }

    .how-it-works h2 {
      text-align: center;
      font-size: clamp(32px, 5vw, 48px);
      font-weight: 700;
      margin-bottom: 60px;
      color: #000;
    }

    .steps-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
    }

    .step-card {
      background: white;
      padding: 40px 30px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease-out forwards;
    }

    .step-card:nth-child(1) { animation-delay: 0.1s; }
    .step-card:nth-child(2) { animation-delay: 0.2s; }
    .step-card:nth-child(3) { animation-delay: 0.3s; }
    .step-card:nth-child(4) { animation-delay: 0.4s; }

    .step-card::before {
      content: '';
      position: absolute;
      top: -100%;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(255, 214, 0, 0.1), rgba(255, 152, 0, 0.05));
      transition: top 0.4s ease;
    }

    .step-card:hover::before {
      top: 0;
    }

    .step-card:hover {
      transform: translateY(-12px);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    }

    .step-icon {
      font-size: 64px;
      margin-bottom: 20px;
      display: inline-block;
      transition: all 0.4s ease;
      position: relative;
      z-index: 1;
    }

    .step-card:hover .step-icon {
      transform: scale(1.2) rotate(10deg);
    }

    .step-number {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #FFD600, #FF9800);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #000;
      font-size: 18px;
      z-index: 1;
    }

    .step-card h3 {
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 12px;
      color: #000;
      position: relative;
      z-index: 1;
    }

    .step-card p {
      font-size: 15px;
      color: #666;
      line-height: 1.6;
      position: relative;
      z-index: 1;
    }

    /* ================== CTA BANNER ================== */
    .cta-banner-section {
      max-width: 1200px;
      margin: 80px auto;
      padding: 0 20px;
    }

    .cta-banner {
      position: relative;
      border-radius: 32px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
      height: 450px;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeInUp 0.8s ease-out;
    }

    .cta-banner img {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.7);
    }

    .cta-banner::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.3));
      z-index: 1;
    }

    .cta-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
      max-width: 700px;
      padding: 40px;
    }

    .cta-content h2 {
      font-size: clamp(28px, 4vw, 48px);
      font-weight: 700;
      margin-bottom: 24px;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
    }

    .btn-cta {
      background: linear-gradient(135deg, #FFD600, #FF9800);
      color: #000;
      padding: 18px 40px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 17px;
      border: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 10px 30px rgba(255, 214, 0, 0.4);
      transition: all 0.3s ease;
    }

    .btn-cta:hover {
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 15px 40px rgba(255, 214, 0, 0.6);
    }

    /* ================== ANIMATIONS ================== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ================== RESPONSIVE ================== */
    @media (max-width: 1024px) {
      .service-content-section {
        grid-template-columns: 1fr;
        gap: 50px;
      }

      .service-text,
      .service-media {
        transform: none;
      }

      .service-text.active,
      .service-media.active {
        opacity: 1;
      }
    }

    @media (max-width: 768px) {
      .services-hero {
        padding: 120px 20px 60px;
      }

      .service-tabs-container {
        margin-top: -30px;
      }

      .service-tabs {
        padding: 16px;
        gap: 8px;
      }

      .service-btn {
        padding: 10px 16px;
        font-size: 13px;
      }

      .service-content-section {
        margin: 60px auto;
        padding: 0 20px;
      }

      .steps-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .cta-banner {
        height: 400px;
      }

      .how-it-works {
        padding: 60px 20px;
      }
    }

    @media (max-width: 480px) {
      .service-btn .icon {
        font-size: 16px;
      }

      .cta-banner {
        height: 350px;
      }

      .btn-cta {
        padding: 15px 30px;
        font-size: 15px;
      }
    }
  </style>
</head>

<body>

<?php include('includes/header.php'); ?>

<!-- HERO SECTION -->
<section class="services-hero">
  <h1>Our <span class="highlight">Premium Services</span></h1>
  <p>Professional laundry care for every fabric, every need, delivered to your door</p>
</section>

<!-- SERVICE TABS -->
<div class="service-tabs-container">
  <div class="service-tabs">
    <button onclick="selectService('wash', this)" class="service-btn active">
      <span class="icon">🧺</span> Wash & Fold
    </button>
    <button onclick="selectService('dry', this)" class="service-btn">
      <span class="icon">👔</span> Dry Cleaning
    </button>
    <button onclick="selectService('premium', this)" class="service-btn">
      <span class="icon">💎</span> Premium Laundry
    </button>
    <button onclick="selectService('shoe', this)" class="service-btn">
      <span class="icon">👟</span> Shoe Cleaning
    </button>
    <button onclick="selectService('iron', this)" class="service-btn">
      <span class="icon">🧥</span> Steam Iron
    </button>
    <button onclick="selectService('deep', this)" class="service-btn">
      <span class="icon">🧼</span> Deep Cleaning
    </button>
    <button onclick="selectService('carpet', this)" class="service-btn">
      <span class="icon">🧹</span> Carpet & Curtain
    </button>
    <button onclick="selectService('stain', this)" class="service-btn">
      <span class="icon">🧳</span> Stain Removal
    </button>
  </div>
</div>

<!-- SERVICE CONTENT -->
<section class="service-content-section">
  <div class="service-text active" id="service-text">
    <h2 id="service-title">Wash & Fold</h2>
    <p class="desc-1" id="service-desc1">
      Experience the ultimate in cleanliness and care with SparQlean — from wash to delivery, every fabric receives premium attention.
    </p>
    <p class="desc-2" id="service-desc2">
      Clothes are carefully washed, dried, and folded using eco-friendly detergents and advanced machinery. Enjoy doorstep pickup and quick delivery.
    </p>
    <div class="service-footer" id="service-footer">
      SparQlean – where <span class="highlight">freshness</span> meets <span class="highlight">perfection</span>.
    </div>
  </div>

  <div class="service-media active" id="service-media">
    <video id="service-video" autoplay muted loop playsinline class="service-video">
      <source src="wash.mp4" type="video/mp4">
    </video>
    <img id="service-image" src="" alt="Service" class="service-image" style="display:none;">
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-it-works">
  <h2>How <span class="highlight">SparQlean</span> Works</h2>
  
  <div class="steps-grid">
    <div class="step-card">
      <div class="step-number">1</div>
      <div class="step-icon">📱</div>
      <h3>Request Pickup</h3>
      <p>Select your service & schedule pickup. SparQlean arrives right at your door.</p>
    </div>

    <div class="step-card">
      <div class="step-number">2</div>
      <div class="step-icon">🧼</div>
      <h3>Deep Cleaning</h3>
      <p>Premium detergents + fabric-safe process for a deep, refreshing clean.</p>
    </div>

    <div class="step-card">
      <div class="step-number">3</div>
      <div class="step-icon">✨</div>
      <h3>Iron & Finish</h3>
      <p>Steam-pressed & quality-checked clothes for a crisp, wrinkle-free look.</p>
    </div>

    <div class="step-card">
      <div class="step-number">4</div>
      <div class="step-icon">🚚</div>
      <h3>Fresh Delivery</h3>
      <p>Perfectly packed fresh clothes delivered right on time.</p>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-banner-section">
  <div class="cta-banner">
    <img src="assets/rebrand/photos/landing/bag.jpg" alt="SparQlean Service">
    <div class="cta-content">
      <h2>Leave your laundry to the experts and save 3+ hours per week</h2>
      <button class="btn-cta">
        <i class="fa-solid fa-truck"></i>
        Schedule Pickup & Delivery
      </button>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>

<script>
  const services = {
    wash: {
      title: "Wash & Fold",
      desc1: "Experience the ultimate in cleanliness and care with SparQlean — from wash to delivery, every fabric receives premium attention.",
      desc2: "Clothes are carefully washed, dried, and folded using eco-friendly detergents and advanced machinery. Enjoy doorstep pickup and quick delivery.",
      footer: "SparQlean – where <span class='highlight'>freshness</span> meets <span class='highlight'>perfection</span>.",
      media: "video.mp4",
      type: "video"
    },
    dry: {
      title: "Dry Cleaning",
      desc1: "Give your clothes the professional care they deserve with SparQlean's premium Dry Cleaning service.",
      desc2: "We handle delicate fabrics and formal wear with expert precision — ensuring every garment looks as good as new.",
      footer: "SparQlean – your <span class='highlight'>trusted partner</span> for impeccable dry cleaning.",
      media: "video.mp4",
      type: "video"
    },
    premium: {
      title: "Premium Laundry",
      desc1: "Step into the luxury of perfectly laundered garments with our Premium Laundry service.",
      desc2: "Ideal for designer wear and delicate fabrics — personalized attention with top-tier technology.",
      footer: "SparQlean – redefining <span class='highlight'>luxury care</span>.",
      media: "video.mp4",
      type: "video"
    },
    shoe: {
      title: "Shoe Cleaning",
      desc1: "Restore your footwear's shine with SparQlean's professional Shoe Cleaning service.",
      desc2: "We use premium shoe-care products and polishers to keep your footwear fresh and looking new.",
      footer: "SparQlean – where every step feels <span class='highlight'>fresh and refined</span>.",
      media: "video.mp4",
      type: "video"
    },
    iron: {
      title: "Steam Iron & Pressing",
      desc1: "Keep your wardrobe flawless with SparQlean's professional Steam Ironing & Pressing service.",
      desc2: "Every garment is carefully steam-pressed to restore a crisp, elegant finish that lasts.",
      footer: "SparQlean – bringing <span class='highlight'>perfection</span> to every crease.",
      media: "video.mp4",
      type: "image"
    },
    deep: {
      title: "Deep Cleaning",
      desc1: "For tough stains and deeply embedded dirt — SparQlean's Deep Cleaning rejuvenates fabrics like new.",
      desc2: "We use specialized cycles and sanitization techniques to eliminate bacteria, allergens, and odor.",
      footer: "SparQlean – giving your garments a <span class='highlight'>new life</span>.",
      media: ".video.mp4",
      type: "image"
    },
    carpet: {
      title: "Carpet & Curtain Cleaning",
      desc1: "Refresh your interiors with SparQlean's expert Carpet & Curtain Cleaning service.",
      desc2: "We remove dust, stains, and allergens while preserving fabric color and texture.",
      footer: "SparQlean – turning your home fabrics <span class='highlight'>cleaner and healthier</span>.",
      media: "video.mp4",
      type: "image"
    },
    stain: {
      title: "Stain Removal",
      desc1: "Tough stains? No problem. SparQlean's specialized Stain Removal tackles oil, ink, wine, and more.",
      desc2: "We identify fabric type and use safe, effective solutions to remove even the most stubborn stains.",
      footer: "SparQlean – restoring <span class='highlight'>spotless perfection</span>.",
      media: "video.mp4",
      type: "image"
    }
  };

  function selectService(id, btn) {
    const data = services[id];
    
    // Remove active animation
    const textEl = document.getElementById("service-text");
    const mediaEl = document.getElementById("service-media");
    
    textEl.classList.remove("active");
    mediaEl.classList.remove("active");
    
    // Wait for fade out, then update content
    setTimeout(() => {
      document.getElementById("service-title").innerHTML = data.title;
      document.getElementById("service-desc1").innerHTML = data.desc1;
      document.getElementById("service-desc2").innerHTML = data.desc2;
      document.getElementById("service-footer").innerHTML = data.footer;

      const video = document.getElementById("service-video");
      const image = document.getElementById("service-image");

      if (data.type === "video") {
        video.style.display = "block";
        image.style.display = "none";
        video.querySelector("source").src = data.media;
        video.load();
      } else {
        image.style.display = "block";
        video.style.display = "none";
        image.src = data.media;
      }
      
      // Trigger fade in
      setTimeout(() => {
        textEl.classList.add("active");
        mediaEl.classList.add("active");
      }, 50);
    }, 300);

    // Update button states
    document.querySelectorAll(".service-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
  }

  // Intersection Observer for scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  // Observe step cards
  document.querySelectorAll('.step-card').forEach(card => {
    observer.observe(card);
  });
</script>

</body>
</html>