<?php require_once __DIR__ . '/includes/init.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — SparQlean Premium Dry Cleaning | Surat</title>
  <meta name="description" content="Get in touch with SparQlean for premium laundry and dry cleaning services in Surat. Visit our store, schedule a pickup, or reach us online.">
  <meta name="keywords" content="contact SparQlean, laundry service Surat contact, dry cleaning Surat contact, SparQlean customer support, laundry pickup Surat, dry cleaning help Surat">
  <meta name="author" content="SparQlean">
  <?php include('includes/link.php') ?>

  <link rel="stylesheet" href="./assets/css/contact.css">
</head>

<body>

<?php include('includes/header.php'); ?>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1 class="fade-in">Get in touch with SparQlean</h1>
      <p class="fade-in" style="animation-delay: 0.1s;">
        Visit our store in Adajan, schedule a pickup, or reach out online. We're here to make your laundry experience effortless.
      </p>
      
      <div class="hero-badges fade-in" style="animation-delay: 0.2s;">
        <div class="hero-badge">
          <div class="icon">📍</div>
          <span>Visit Our Store</span>
        </div>
        <div class="hero-badge">
          <div class="icon">📞</div>
          <span>Call Us Anytime</span>
        </div>
        <div class="hero-badge">
          <div class="icon">💬</div>
          <span>Chat Support</span>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section class="contact-section">
    <div class="container">
      <div class="contact-grid">
        
        <!-- Contact Info Cards -->
        <div class="contact-info">
          
          <!-- Store Location -->
          <div class="info-card reveal">
            <div class="info-card-header">
              <div class="info-icon">📍</div>
              <div>
                <div class="label">Visit Us</div>
                <h3>Our Store Location</h3>
              </div>
            </div>
            <div class="info-content">
              <p>
                <strong>SparQlean Premium Dry Cleaning</strong><br>
                G4 Fortune, High Street<br>
                Opposite Western Arena Complex<br>
                Adajan, Surat, Gujarat 395009
              </p>
              <a href="https://maps.app.goo.gl/YXrn4WX3PmX7Nyoj7" target="_blank" class="cta-button">
                Get Directions →
              </a>
            </div>
          </div>

          <!-- Phone Contact -->
          <div class="info-card reveal">
            <div class="info-card-header">
              <div class="info-icon">📞</div>
              <div>
                <div class="label">Call Us</div>
                <h3>Phone Numbers</h3>
              </div>
            </div>
            <div class="info-content">
              <p>
                <strong>Customer Support:</strong><br>
                <a href="tel:+918780529628">+91 878-052-9628</a>
              </p>
              <p style="margin-top: 12px;">
                <strong>For Bulk Orders & Business:</strong><br>
                <a href="tel:+918780529628">+91 878-052-9628</a>
              </p>
              <p style="font-size: 14px; color: var(--muted); margin-top: 8px;">
                Available: Mon-Sat, 9:00 AM - 8:00 PM
              </p>
            </div>
          </div>

          <!-- Online Contact -->
          <div class="info-card reveal">
            <div class="info-card-header">
              <div class="info-icon">💬</div>
              <div>
                <div class="label">Digital Support</div>
                <h3>Online Channels</h3>
              </div>
            </div>
            <div class="info-content">
              <p>
                <strong>Email:</strong><br>
                <a href="mailto:support@sparqlean.com">support@sparqlean.com</a>
              </p>
              <p style="margin-top: 12px;">
                <strong>Schedule Pickup Online:</strong><br>
                <a href="https://pickup-scheduler.quickdrycleaning.com/SparQlean/pickup" target="_blank">
                  Book Your Pickup →
                </a>
              </p>
              
              <div class="social-links">
                <a href="https://www.instagram.com/sparqlean/" target="_blank" class="social-link" title="Instagram">📸</a>
                <a href="https://wa.me/918780529628" target="_blank" class="social-link" title="WhatsApp">💬</a>
                <a href="#" class="social-link" title="Facebook">📘</a>
              </div>
            </div>
          </div>

        </div>

        <!-- Contact Form -->
        <div class="contact-form reveal">
          <div class="form-header">
            <h2>Send us a message</h2>
            <p>Fill out the form and we'll get back to you within 24 hours</p>
          </div>

          <form id="contactForm">
            <div class="form-row">
              <div class="form-group">
                <label>Your Name *</label>
                <input type="text" placeholder="John Doe" required>
              </div>
              <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" placeholder="+91 98765 43210" required>
              </div>
            </div>

            <div class="form-group">
              <label>Email Address *</label>
              <input type="email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
              <label>Subject</label>
              <select>
                <option value="">Select a subject</option>
                <option value="pickup">Schedule a Pickup</option>
                <option value="pricing">Pricing Inquiry</option>
                <option value="business">Business Partnership</option>
                <option value="feedback">Feedback</option>
                <option value="complaint">Complaint</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div class="form-group">
              <label>Message *</label>
              <textarea placeholder="Tell us how we can help you..." required></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>

            <div class="form-note">
              🔒 Your information is secure and will never be shared
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>

  <!-- MAP SECTION -->
  <section class="map-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Find Us</span>
        <h2>Visit Our Store in Adajan</h2>
        <p>Conveniently located opposite Western Arena Complex with ample parking</p>
      </div>

      <div class="map-container reveal">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.5628845963844!2d72.82194647520895!3d21.17176298055567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f1b5e0e5555%3A0x1234567890abcdef!2sG4%20Fortune%2C%20High%20Street%2C%20Adajan%2C%20Surat!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </section>

  <!-- HOURS SECTION -->
  <section class="hours-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Service Hours</span>
        <h2>When we're available</h2>
      </div>

      <div class="hours-grid">
        <div class="hours-card reveal">
          <div class="icon">🏪</div>
          <h3>Store Hours</h3>
          <p>
            Monday - Saturday<br>
            <span class="highlight">9:00 AM - 8:00 PM</span>
          </p>
          <p style="margin-top: 12px; font-size: 14px; color: var(--muted);">
            Sunday: Closed
          </p>
        </div>

        <div class="hours-card reveal">
          <div class="icon">🚚</div>
          <h3>Pickup & Delivery</h3>
          <p>
            Monday - Saturday<br>
            <span class="highlight">9:00 AM - 7:00 PM</span>
          </p>
          <p style="margin-top: 12px; font-size: 14px; color: var(--muted);">
            Same-day pickup available
          </p>
        </div>

        <div class="hours-card reveal">
          <div class="icon">💬</div>
          <h3>Customer Support</h3>
          <p>
            Monday - Saturday<br>
            <span class="highlight">9:00 AM - 8:00 PM</span>
          </p>
          <p style="margin-top: 12px; font-size: 14px; color: var(--muted);">
            Email support 24/7
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ SECTION -->
  <section class="faq-section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Quick Help</span>
        <h2>Frequently asked questions</h2>
        <p>Find answers to common questions about our services</p>
      </div>

      <div class="faq-grid">
        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>How do I schedule a pickup?</span>
          </div>
          <div class="faq-answer">
            You can schedule a pickup online at our booking portal, call us at +91 878-052-9628, or send us a WhatsApp message. We'll confirm your slot within 2 hours.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>What are your service areas in Surat?</span>
          </div>
          <div class="faq-answer">
            We currently serve Adajan, Vesu, Pal, and nearby areas in Surat. Contact us to check if we deliver to your location.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>Do you offer same-day service?</span>
          </div>
          <div class="faq-answer">
            Yes! We offer express same-day service for urgent orders. Additional charges apply. Contact us before 11 AM for same-day delivery.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>Can I visit the store directly?</span>
          </div>
          <div class="faq-answer">
            Absolutely! Our store is open Mon-Sat, 9 AM - 8 PM. Visit us at G4 Fortune, High Street, Adajan. We accept walk-ins with no appointment needed.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>What payment methods do you accept?</span>
          </div>
          <div class="faq-answer">
            We accept cash, UPI, credit/debit cards, and online payments. You can pay at pickup, delivery, or through our online portal.
          </div>
        </div>

        <div class="faq-item reveal">
          <div class="faq-question">
            <span class="faq-icon">Q</span>
            <span>How can I track my order?</span>
          </div>
          <div class="faq-answer">
            Once your order is confirmed, we'll send you a tracking link via SMS and WhatsApp. You can also call us for real-time updates.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="contact-section">
    <div class="container">
      <div class="cta-banner reveal">
        <h2>Ready to experience premium laundry care?</h2>
        <p>Schedule your first pickup today and get 25% OFF with code: SPARQ25</p>
        <a href="https://pickup-scheduler.quickdrycleaning.com/SparQlean/pickup" target="_blank" class="cta-button">
          Schedule Free Pickup →
        </a>
      </div>
    </div>
  </section>

<?php include('includes/footer.php'); ?>
  <script src="assets/js/contact-script.js"></script>

</body>
</html>