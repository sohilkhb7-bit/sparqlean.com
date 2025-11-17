<footer style="background-color:#000;color:#ccc;font-family:'Poppins',sans-serif;padding-top:60px;padding-bottom:40px;border-top:3px solid #F4D44C;">
  <div class="container" style="max-width:1200px;margin:auto;">

    <!-- FOOTER ROW -->
    <div class="row footer-row" 
         style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:40px;">

      <!-- BRAND -->
      <div class="col col1" 
           style="flex:1 1 350px;display:flex;flex-direction:column;justify-content:flex-start;text-align:left;">

        <div class="brand-box" style="display:flex;align-items:center;margin-left:100px;">
          <img src="sparqulen.png" style="width:150px;height:auto;">
        </div>

        <p style="font-size:0.95rem;color:#ccc;line-height:1.7;margin:6px 0 0 0;margin-left:100px;">
          Experience next-level laundry care with 
          <span style="color:#F4D44C;font-weight:600;">Sparqulen</span>.  
          We pick up, clean, and deliver your clothes fresh & on time.
        </p>

        <div style="margin-top:10px;margin-left:100px;">
          <a href="#" style="color:#F4D44C;font-size:1.2rem;margin-right:12px;"><i class="fab fa-facebook-f"></i></a>
          <a href="#" style="color:#F4D44C;font-size:1.2rem;margin-right:12px;"><i class="fab fa-instagram"></i></a>
          <a href="#" style="color:#F4D44C;font-size:1.2rem;margin-right:12px;"><i class="fab fa-twitter"></i></a>
          <a href="#" style="color:#F4D44C;font-size:1.2rem;"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- QUICK LINKS -->
      <div class="col col2" style="flex:1 1 180px;">
        <h5 style="color:#F4D44C;font-weight:600;text-transform:uppercase;margin-bottom:14px;letter-spacing:1px;">Quick Links</h5>
        <ul style="list-style:none;padding:0;margin:0;">
          <li style="margin-bottom:10px;"><a href="index.php" style="color:#bbb;text-decoration:none;">Home</a></li>
          <li style="margin-bottom:10px;"><a href="services.php" style="color:#bbb;text-decoration:none;">Services</a></li>
          <li style="margin-bottom:10px;"><a href="about.php" style="color:#bbb;text-decoration:none;">About Us</a></li>
          <li style="margin-bottom:10px;"><a href="contact.php" style="color:#bbb;text-decoration:none;">Contact Us</a></li>
          <li><a href="#" style="color:#bbb;text-decoration:none;">Blog</a></li>
        </ul>
      </div>

      <!-- OUR SERVICES -->
      <div class="col col3" style="flex:1 1 200px;">
        <h5 style="color:#F4D44C;font-weight:600;text-transform:uppercase;margin-bottom:14px;letter-spacing:1px;">Our Services</h5>
        <ul style="list-style:none;padding:0;margin:0;">
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Washing & Folding</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Dry Cleaning</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Ironing & Pressing</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Pickup & Delivery</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Deep Cleaning</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Carpet & Curtain Cleaning</a></li>
          <li style="margin-bottom:10px;"><a href="#" style="color:#bbb;text-decoration:none;">Shoe Cleaning</a></li>
          <li><a href="#" style="color:#bbb;text-decoration:none;">Stain Removal</a></li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div class="col col4" style="flex:1 1 230px;">
        <h5 style="color:#F4D44C;font-weight:600;text-transform:uppercase;margin-bottom:14px;letter-spacing:1px;">Contact Us</h5>
        <ul style="list-style:none;padding:0;margin:0;font-size:0.95rem;color:#aaa;">
          <li style="margin-bottom:10px;"><i class="fas fa-map-marker-alt" style="margin-right:10px;color:#F4D44C;"></i>G4 Fortune high street opposite western arena, Adajan Surat</li>
          <li style="margin-bottom:10px;"><i class="fas fa-phone" style="margin-right:10px;color:#F4D44C;"></i>8780529628</li>
          <li><i class="fas fa-envelope" style="margin-right:10px;color:#F4D44C;"></i>support@sparqulen.com</li>
        </ul>
      </div>

    </div>

    <!-- COPYRIGHT -->
    <hr style="margin-top:35px;margin-bottom:15px;border-top:1px solid rgba(244,212,76,0.3);">
    <div style="text-align:center;font-size:0.9rem;color:#888;">
      © <span id="year"></span> <span style="color:#F4D44C;">Sparqulen Laundry Services</span>. All Rights Reserved.
    </div>

  </div>
</footer>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>

<!-- RESPONSIVE INLINE CSS -->
<style>
@media (max-width: 992px) {
  .footer-row { gap: 30px !important; }

  .col1 .brand-box,
  .col1 p,
  .col1 div {
    margin-left: 0 !important;
    text-align: center !important;
  }

  .col1 { align-items: center !important; }
}

@media (max-width: 768px) {
  .footer-row { flex-direction: column !important; text-align: center !important; }

  footer h5 { text-align: center !important; }

  .col { width: 100% !important; }
}
</style>