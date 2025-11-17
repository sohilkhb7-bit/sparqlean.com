

<body>

  <!-- Skip to main content for accessibility -->
  

  <!-- RESPONSIVE GLASSMORPHISM HEADER -->
  <header class="header" id="header" role="banner">
    <div class="nav-container">

      <a href="./" class="logo" aria-label="SparQlean Home">
        <div class="logo-icon"></div>
        <div>
          <div class="logo-text">SparQlean</div>
          <span class="logo-tagline">Premium Laundry</span>
        </div>
      </a>

      <nav class="nav-links" role="navigation" aria-label="Main navigation">
        <a href="./services.php">Services</a>
        <a href="./about-details.php">About Us</a>
        <a href="./contact.php">Contact Us</a>
        <a href="./blog.php">Blog</a>
        <a href="./for-bussiness.php">For Business</a>
      </nav>

      <button 
        class="btn-schedule" 
        aria-label="Book laundry service now"
      >
        Book Now
      </button>

      <button 
        class="mobile-menu-btn" 
        id="mobileMenuBtn" 
        aria-label="Open mobile menu" 
        aria-expanded="false"
      >
        <i class="fas fa-bars"></i>
      </button>

    </div>
  </header>


  <!-- DARK OVERLAY (Mobile Nav Backdrop) -->
  <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>


  <!-- MOBILE NAVIGATION PANEL -->
  <nav 
    class="mobile-nav" 
    id="mobileNav" 
    role="navigation" 
    aria-label="Mobile navigation"
  >
    <button 
      class="mobile-close" 
      id="mobileCloseBtn" 
      aria-label="Close mobile menu"
    >
      <i class="fas fa-times"></i>
    </button>

    <div class="mobile-nav-links">
      <a href="#services">Services</a>
      <a href="./about-details.php">About Us</a>
      <a href="./contact.php">Contact Us</a>
      <a href="#blog">Blog</a>
      <a href="for-business.php">For Business</a>
    </div>

    <div class="mobile-cta">
      <button class="btn-schedule">Book Now</button>
    </div>
<script src="./assets/js/header-responsive.js"></script>
  </nav>


<!-- SERVICE BOOKING MODAL -->
<div class="modal-overlay" id="bookingModal" role="dialog" aria-labelledby="modalTitle" aria-modal="true">
  <div class="modal-container">
    
    <!-- Close Button -->
    <button class="modal-close" id="closeModalBtn" aria-label="Close booking form">
      <i class="fas fa-times"></i>
    </button>

    <!-- Modal Header -->
    <div class="modal-header">
      <div class="modal-icon">
        <i class="fas fa-calendar-check"></i>
      </div>
      <h2 id="modalTitle">Book Your Service</h2>
      <p>Schedule a pickup at your convenience</p>
    </div>

    <!-- Booking Form -->
    <form class="booking-form" id="bookingForm" method="POST" action="process-booking.php">
      
    <!-- 🔐 CSRF Token -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <!-- 🔒 Google reCAPTCHA (optional, auto-shows only if key exists) -->
    <?php if (env('RECAPTCHA_SITE_KEY')): ?>
      <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars(env('RECAPTCHA_SITE_KEY')); ?>"></div>
      <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>

      <!-- Full Name -->
      <div class="form-group">
        <label for="fullName" class="form-label">
          <i class="fas fa-user"></i>
          Full Name
        </label>
        <input 
          type="text" 
          id="fullName" 
          name="full_name" 
          class="form-input" 
          placeholder="Enter your full name"
          required
          autocomplete="name"
        >
      </div>

      <!-- Mobile Number -->
      <div class="form-group">
        <label for="mobile" class="form-label">
          <i class="fas fa-phone"></i>
          Mobile Number
        </label>
        <input 
          type="tel" 
          id="mobile" 
          name="mobile" 
          class="form-input" 
          placeholder="+91 98765 43210"
          pattern="[0-9]{10}"
          required
          autocomplete="tel"
        >
        <small class="form-help">We'll use this to confirm your booking</small>
      </div>

      <!-- Service Selection -->
      <div class="form-group">
        <label for="service" class="form-label">
          <i class="fas fa-tshirt"></i>
          Select Service
        </label>
        <select id="service" name="service" class="form-select" required>
          <option value="">Choose a service</option>
          <option value="wash-fold">Wash & Fold</option>
          <option value="dry-cleaning">Dry Cleaning</option>
          <option value="wash-iron">Wash & Iron</option>
          <option value="steam-iron">Steam Iron</option>
          <option value="household">Household Items</option>
        </select>
      </div>

      <!-- Date Selection -->
      <div class="form-row">
        <div class="form-group">
          <label for="pickupDate" class="form-label">
            <i class="fas fa-calendar"></i>
            Pickup Date
          </label>
          <input 
            type="date" 
            id="pickupDate" 
            name="pickup_date" 
            class="form-input" 
            required
            min="<?php echo date('Y-m-d'); ?>"
          >
        </div>

        <!-- Time Slot -->
        <div class="form-group">
          <label for="timeSlot" class="form-label">
            <i class="fas fa-clock"></i>
            Time Slot
          </label>
          <select id="timeSlot" name="time_slot" class="form-select" required>
            <option value="">Select time</option>
            <option value="08:00-10:00">08:00 AM - 10:00 AM</option>
            <option value="10:00-12:00">10:00 AM - 12:00 PM</option>
            <option value="12:00-14:00">12:00 PM - 02:00 PM</option>
            <option value="14:00-16:00">02:00 PM - 04:00 PM</option>
            <option value="16:00-18:00">04:00 PM - 06:00 PM</option>
            <option value="18:00-20:00">06:00 PM - 08:00 PM</option>
          </select>
        </div>
      </div>

      <!-- Special Instructions (Optional) -->
      <div class="form-group">
        <label for="instructions" class="form-label">
          <i class="fas fa-comment-dots"></i>
          Special Instructions <span class="optional">(Optional)</span>
        </label>
        <textarea 
          id="instructions" 
          name="instructions" 
          class="form-textarea" 
          placeholder="Any special requirements or instructions for us? (e.g., pickup location, gate code, etc.)"
          rows="3"
        ></textarea>
      </div>

      <!-- Terms & Conditions -->
      <div class="form-checkbox">
        <input 
          type="checkbox" 
          id="terms" 
          name="terms" 
          required
        >
        <label for="terms">
          I agree to the <a href="terms.php" target="_blank">Terms & Conditions</a>
        </label>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn-submit">
        <i class="fas fa-check-circle"></i>
        Confirm Booking
      </button>

      <!-- Success/Error Message -->
      <div class="form-message" id="formMessage"></div>

    </form>

  </div>
</div>

<?php
// Using WhatsApp Business API (requires approval from Meta)
function sendWhatsAppNotification($phone, $message) {
    $access_token = 'YOUR_WHATSAPP_BUSINESS_API_TOKEN';
    $phone_number_id = 'YOUR_PHONE_NUMBER_ID';
    
    $url = "https://graph.facebook.com/v18.0/$phone_number_id/messages";
    
    $data = [
        'messaging_product' => 'whatsapp',
        'to' => $phone,
        'type' => 'text',
        'text' => [
            'body' => $message
        ]
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $access_token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}
?>


<script src="./assets/js/model.js"></script>
