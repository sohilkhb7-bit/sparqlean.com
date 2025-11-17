<?php require_once __DIR__ . '/includes/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Business Solutions — SparQlean Professional Laundry Services</title>
  <?php include('includes/link.php'); ?>
  <link rel="stylesheet" href="assets/css/bussiness.css">
</head>

<body>

<?php include('includes/header.php'); ?>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-container">
      <div class="hero-content">
        <h1 class="fade-in">
          Partner with <span class="highlight">SparQlean</span> for all your laundry needs
        </h1>
        <p class="fade-in" style="animation-delay: 0.1s;">
          Professional laundry solutions for hotels, restaurants, salons, gyms, and corporate offices in Surat. Premium quality, reliable service, competitive pricing.
        </p>

        <div class="hero-benefits fade-in" style="animation-delay: 0.2s;">
          <div class="benefit-item">
            <div class="icon">✓</div>
            <span>Customized SLAs with guaranteed turnaround times</span>
          </div>
          <div class="benefit-item">
            <div class="icon">✓</div>
            <span>Dedicated account manager and priority support</span>
          </div>
          <div class="benefit-item">
            <div class="icon">✓</div>
            <span>Flexible pickup & delivery schedules</span>
          </div>
          <div class="benefit-item">
            <div class="icon">✓</div>
            <span>Volume-based pricing with no hidden fees</span>
          </div>
        </div>

        <!-- Collapsible Services Section -->
        <div class="fade-in" style="animation-delay: 0.25s;">
          <div class="hero-services-toggle" id="servicesToggle">
            <span>🏢 Our Services — See What We Offer</span>
            <span class="toggle-icon">▼</span>
          </div>

          <div class="hero-services-content" id="servicesContent">
            <div class="hero-services-grid">
              <div class="hero-service-item">
                <div class="service-icon-small">🏨</div>
                <h5>Hotels & Resorts</h5>
                <p>Bed linens, towels, bathrobes & more</p>
              </div>
              <div class="hero-service-item">
                <div class="service-icon-small">🍽️</div>
                <h5>Restaurants</h5>
                <p>Chef uniforms, tablecloths, napkins</p>
              </div>
              
              <div class="hero-service-item">
                <div class="service-icon-small">🏢</div>
                <h5>Corporate Offices</h5>
                <p>Staff uniforms, workwear</p>
              </div>
              
            </div>
          </div>
        </div>

        <div class="fade-in" style="animation-delay: 0.3s;">
          <a href="#contact" class="cta-primary">
            pickup & Delivery
            <span>→</span>
          </a>
        </div>
      </div>

      <div class="hero-form fade-in" style="animation-delay: 0.2s;" id="contact">
        <div class="form-header">
          <h3>Get Started Today</h3>
          <p>Fill out the form and we'll reach out within 24 hours</p>
        </div>

        <form id="businessForm">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" placeholder="John Doe" required>
            </div>
            <div class="form-group">
              <label>Business Name *</label>
              <input type="text" placeholder="Your Company" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Email Address *</label>
              <input type="email" placeholder="john@company.com" required>
            </div>
            <div class="form-group">
              <label>Phone Number *</label>
              <input type="tel" placeholder="+91 98765 43210" required>
            </div>
          </div>

          <div class="form-group">
            <label>Business Type *</label>
            <select required>
              <option value="">Select your business type</option>
              <option value="hotel">Hotel / Resort</option>
              <option value="restaurant">Restaurant / Cafe</option>
              <option value="salon">Salon / Spa</option>
              <option value="gym">Gym / Fitness Center</option>
              <option value="hospital">Hospital / Clinic</option>
              <option value="corporate">Corporate Office</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label>Estimated Monthly Volume</label>
            <select>
              <option value="">Select volume</option>
              <option value="small">Less than 500 kg/month</option>
              <option value="medium">500-1000 kg/month</option>
              <option value="large">1000-2000 kg/month</option>
              <option value="xlarge">2000+ kg/month</option>
            </select>
          </div>

          <div class="form-group">
            <label>Additional Requirements</label>
            <textarea placeholder="Tell us about your specific needs, preferred schedule, special requirements..."></textarea>
          </div>

          <button type="submit" class="submit-btn">Request Partnership Details</button>

          <div class="form-note">
            <span>🔒</span>
            <span>Your information is secure and confidential</span>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- SERVICES SECTION -->
  <section class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Our Services</span>
        <h2>Comprehensive solutions for every business</h2>
        <p>From daily linen management to specialized fabric care, we handle it all with professional-grade equipment and processes.</p>
      </div>

      <div class="services-grid">
        <div class="service-card reveal">
          <div class="service-icon">🏨</div>
          <h3>Hotel & Hospitality</h3>
          <p>Bed linens, towels, bathrobes, and table linens with fast turnaround and consistent quality. RFID tracking available.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">🍽️</div>
          <h3>Restaurants & Cafes</h3>
          <p>Chef uniforms, tablecloths, napkins, and aprons. Stain removal expertise and food-safe cleaning processes.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">💆</div>
          <h3>Salons & Spas</h3>
          <p>Towels, robes, bed sheets, and salon capes. Hygienic cleaning with dermatologically-tested detergents.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">💪</div>
          <h3>Gyms & Fitness</h3>
          <p>Workout towels, yoga mats covers, and staff uniforms. Antibacterial wash cycles and odor elimination.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">🏢</div>
          <h3>Corporate Offices</h3>
          <p>Staff uniforms, workwear, and office textiles. Flexible scheduling and individual employee tracking.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">🎯</div>
          <h3>Custom Solutions</h3>
          <p>Tailored programs for schools, clinics, event venues, and more. Contact us to discuss your specific needs.</p>
          <a href="#" class="service-link">Learn more →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- REASONS SECTION -->
  <section class="section reasons-section">
    <div class="container">
      <div class="reasons-grid">
        <div class="reasons-image reveal">
          <img src="about.jpg" alt="SparQlean Commercial Facility">
        </div>

        <div class="reasons-list">
          <div class="reveal">
            <span class="section-label">Why Partner With Us</span>
            <h2 style="font-size: 42px; font-weight: 800; margin: 16px 0 40px;">Built for business reliability</h2>
          </div>

          <div class="reason-item reveal">
            <div class="reason-icon">⚡</div>
            <div class="reason-content">
              <h4>Best-in-class Cleaning</h4>
              <p>German-grade commercial machines, premium detergents, and fabric-specific programs ensure superior results every time.</p>
            </div>
          </div>

          <div class="reason-item reveal">
            <div class="reason-icon">🎯</div>
            <div class="reason-content">
              <h4>Proactive Communication</h4>
              <p>Real-time order updates, dedicated account managers, and transparent reporting keep you informed at every step.</p>
            </div>
          </div>

          <div class="reason-item reveal">
            <div class="reason-icon">📊</div>
            <div class="reason-content">
              <h4>Multi-location Service</h4>
              <p>Serving businesses across Surat with consistent quality. Flexible pickup schedules tailored to your operation hours.</p>
            </div>
          </div>

          <div class="reason-item reveal">
            <div class="reason-icon">🔒</div>
            <div class="reason-content">
              <h4>Advanced Technology</h4>
              <p>RFID tracking, digital invoicing, and online portal access for complete visibility and control over your orders.</p>
            </div>
          </div>

          <div class="reason-item reveal">
            <div class="reason-icon">✓</div>
            <div class="reason-content">
              <h4>Quality Verified</h4>
              <p>Multi-stage QC process with documented hygiene protocols. We stand behind our work with a satisfaction guarantee.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CLIENTS SECTION -->
  <section class="section clients-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Trusted Partners</span>
        <h2>Businesses using SparQlean</h2>
        <p>Join dozens of successful businesses across Surat who trust us with their laundry needs</p>
      </div>

      <div class="clients-grid">
        <div class="client-logo">Hotel Grand</div>
        <div class="client-logo">Spice Route</div>
        <div class="client-logo">Elite Fitness</div>
        <div class="client-logo">Glow Salon</div>
        <div class="client-logo">Tech Corp</div>
        <div class="client-logo">Cafe Aroma</div>
        <div class="client-logo">Wellness Spa</div>
        <div class="client-logo">City Hospital</div>
        <div class="client-logo">Style Studio</div>
        <div class="client-logo">Power Gym</div>
        <div class="client-logo">Pearl Hotel</div>
        <div class="client-logo">Bistro 42</div>
      </div>
    </div>
  </section>

  <!-- PROCESS SECTION -->
  <section class="section process-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">How It Works</span>
        <h2>Simple, streamlined process</h2>
        <p>From onboarding to daily operations, we make business laundry effortless</p>
      </div>

      <div class="process-steps">
        <div class="process-step reveal">
          <div class="process-number">1</div>
          <h4>Consultation</h4>
          <p>We assess your needs, volume, and schedule to create a customized solution.</p>
        </div>

        <div class="process-step reveal">
          <div class="process-number">2</div>
          <h4>Setup & Training</h4>
          <p>Quick onboarding with RFID setup, portal access, and team briefing.</p>
        </div>

        <div class="process-step reveal">
          <div class="process-number">3</div>
          <h4>Regular Service</h4>
          <p>Scheduled pickups and deliveries with real-time tracking and updates.</p>
        </div>

        <div class="process-step reveal">
          <div class="process-number">4</div>
          <h4>Ongoing Support</h4>
          <p>Dedicated support, monthly reviews, and continuous optimization.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS SECTION -->
  <section class="section testimonials-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Client Stories</span>
        <h2>What our partners say</h2>
      </div>

      <div class="testimonials-slider">
        <div class="testimonial-card reveal">
          <div class="testimonial-header">
            <div class="testimonial-avatar">RG</div>
            <div class="testimonial-info">
              <h5>Rajesh Gupta</h5>
              <p>Hotel Manager, Grand Residency</p>
            </div>
          </div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            "SparQlean has been handling our hotel linens for over a year now. The consistency is impressive—every delivery meets our standards. Their RFID tracking system has eliminated all inventory issues."
          </p>
        </div>

        <div class="testimonial-card reveal">
          <div class="testimonial-header">
            <div class="testimonial-avatar">PM</div>
            <div class="testimonial-info">
              <h5>Priya Mehta</h5>
              <p>Owner, Serenity Spa & Salon</p>
            </div>
          </div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            "As a spa, hygiene is everything. SparQlean's dermatologically-tested detergents and steam finishing give us complete confidence. Our clients often comment on how fresh our towels smell."
          </p>
        </div>

        <div class="testimonial-card reveal">
          <div class="testimonial-header">
            <div class="testimonial-avatar">AS</div>
            <div class="testimonial-info">
              <h5>Amit Shah</h5>
              <p>Operations Head, FitZone Gym Chain</p>
            </div>
          </div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            "Managing laundry across 3 gym locations was a nightmare until we found SparQlean. Their antibacterial wash cycles handle our high volume perfectly, and the pricing is very competitive."
          </p>
        </div>

        <div class="testimonial-card reveal">
          <div class="testimonial-header">
            <div class="testimonial-avatar">NK</div>
            <div class="testimonial-info">
              <h5>Neha Kapoor</h5>
              <p>Restaurant Owner, Spice Garden</p>
            </div>
          </div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            "Their stain removal team is exceptional. Chef whites, table linens, napkins—everything comes back pristine. The flexible pickup times work perfectly with our restaurant schedule."
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ SECTION -->
  <section class="section faq-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Questions?</span>
        <h2>Frequently asked questions</h2>
      </div>

      <div class="faq-grid">
        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>What are your minimum order requirements?</span>
          </div>
          <div class="faq-answer">
            We work with businesses of all sizes. Minimum volume is typically 200 kg/month, but we can accommodate smaller operations on a case-by-case basis.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>How quickly can you turn around orders?</span>
          </div>
          <div class="faq-answer">
            Standard turnaround is 24-48 hours. We also offer same-day and express services for urgent needs at premium rates. SLAs can be customized based on your requirements.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>Do you provide linen rental services?</span>
          </div>
          <div class="faq-answer">
            Not currently, but we can recommend trusted linen suppliers in Surat. We focus exclusively on professional cleaning and care of your existing inventory.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>What if items are damaged or lost?</span>
          </div>
          <div class="faq-answer">
            All items are tracked via RFID or barcode. In the rare case of damage or loss, we provide fair compensation based on item value. Our loss rate is under 0.1%.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>Can I change my pickup schedule?</span>
          </div>
          <div class="faq-answer">
            Absolutely. We understand business needs change. You can adjust pickup frequency and timing through your account manager or our online portal with 24 hours notice.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>How do you handle billing?</span>
          </div>
          <div class="faq-answer">
            Digital invoicing on monthly or bi-weekly cycles. Payment via bank transfer, cheque, or online. Detailed breakdowns available through your portal with per-item tracking.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="cta-section">
    <div class="container">
      <div class="reveal">
        <h2>Ready to elevate your laundry operations?</h2>
        <p>Join successful businesses across Surat who trust SparQlean for professional laundry solutions.</p>
        <a href="#contact" class="cta-primary">
          Request a Custom Quote
          <span>→</span>
        </a>
      </div>
    </div>
  </section>


  <?php include('includes/footer.php'); ?>
  <script src="assets/js/script.js"></script>

  <script>
// Process animation on scroll
const processObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('in-view');
      
      // Animate progress line
      const line = document.querySelector('.process-line-fill');
      if (line) {
        line.style.width = '100%';
      }
    }
  });
}, { threshold: 0.3 });

document.querySelectorAll('.process-card').forEach(card => {
  processObserver.observe(card);
});

// Hover effect for cards
document.querySelectorAll('.process-card').forEach((card, index) => {
  card.addEventListener('mouseenter', () => {
    card.style.animationDelay = '0s';
  });
});
</script>
</body>
</html>