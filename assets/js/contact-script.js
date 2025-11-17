 // Intersection Observer for reveal animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach(el => {
      observer.observe(el);
    });

    // Form submission handler
    document.getElementById('contactForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const btn = this.querySelector('.submit-btn');
      const originalText = btn.textContent;
      
      // Show success state
      btn.textContent = '✓ Message Sent! We\'ll respond within 24 hours';
      btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
      btn.disabled = true;
      
      // Reset after 4 seconds
      setTimeout(() => {
        btn.textContent = originalText;
        btn.style.background = '';
        btn.disabled = false;
        this.reset();
      }, 4000);
      
      // Here you would normally send the form data to your server
      console.log('Form submitted');
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Add subtle parallax effect to hero
    const hero = document.querySelector('.hero');
    if (hero && window.matchMedia('(min-width: 1024px)').matches) {
      window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        if (scrolled < window.innerHeight) {
          hero.style.backgroundPosition = `center ${scrolled * 0.3}px`;
        }
      });
    }

    // Interactive map marker animation
    const mapContainer = document.querySelector('.map-container');
    if (mapContainer) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            mapContainer.style.transform = 'scale(1)';
            mapContainer.style.opacity = '1';
          }
        });
      }, { threshold: 0.2 });
      
      mapContainer.style.transform = 'scale(0.95)';
      mapContainer.style.opacity = '0';
      mapContainer.style.transition = 'all 0.8s cubic-bezier(0.22, 0.95, 0.2, 1)';
      observer.observe(mapContainer);
    }

    // Add loading state to CTA buttons
    document.querySelectorAll('.cta-button').forEach(button => {
      button.addEventListener('click', function(e) {
        if (!this.href.includes('#')) {
          this.style.opacity = '0.7';
          setTimeout(() => {
            this.style.opacity = '1';
          }, 300);
        }
      });
    });

    // Phone number validation
    document.querySelectorAll('input[type="tel"]').forEach(input => {
      input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 10) {
          value = value.slice(0, 10);
        }
        if (value.length === 10 && !value.startsWith('+91')) {
          e.target.value = '+91 ' + value;
        }
      });
    });

    // Add hover effect to info cards
    document.querySelectorAll('.info-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(-4px)';
      });
    });

    // Auto-fill current date/time for pickup scheduling
    const currentDate = new Date();
    const formattedDate = currentDate.toLocaleDateString('en-IN', { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric' 
    });
    
    // Add real-time validation feedback
    document.querySelectorAll('input, textarea, select').forEach(field => {
      field.addEventListener('blur', function() {
        if (this.hasAttribute('required') && !this.value) {
          this.style.borderColor = '#ef4444';
        } else if (this.value) {
          this.style.borderColor = '#10b981';
        }
      });
      
      field.addEventListener('focus', function() {
        this.style.borderColor = '#FFB800';
      });
    });

    // Email validation
    document.querySelectorAll('input[type="email"]').forEach(input => {
      input.addEventListener('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && !emailRegex.test(this.value)) {
          this.style.borderColor = '#ef4444';
          if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-msg')) {
            const error = document.createElement('span');
            error.className = 'error-msg';
            error.style.color = '#ef4444';
            error.style.fontSize = '13px';
            error.style.marginTop = '4px';
            error.style.display = 'block';
            error.textContent = 'Please enter a valid email address';
            this.parentNode.appendChild(error);
          }
        } else {
          const errorMsg = this.parentNode.querySelector('.error-msg');
          if (errorMsg) errorMsg.remove();
          if (this.value) this.style.borderColor = '#10b981';
        }
      });
    });

    // Add copy-to-clipboard functionality for phone numbers and email
    document.querySelectorAll('a[href^="tel:"], a[href^="mailto:"]').forEach(link => {
      link.addEventListener('click', function(e) {
        const text = this.textContent.trim();
        
        // Create tooltip
        const tooltip = document.createElement('div');
        tooltip.textContent = 'Copied!';
        tooltip.style.cssText = `
          position: absolute;
          background: #10b981;
          color: white;
          padding: 6px 12px;
          border-radius: 6px;
          font-size: 13px;
          font-weight: 600;
          pointer-events: none;
          z-index: 1000;
          animation: fadeInUp 0.3s ease;
        `;
        
        const rect = this.getBoundingClientRect();
        tooltip.style.left = rect.left + 'px';
        tooltip.style.top = (rect.top - 40) + 'px';
        
        document.body.appendChild(tooltip);
        
        // Copy to clipboard
        if (navigator.clipboard) {
          navigator.clipboard.writeText(text).catch(() => {});
        }
        
        // Remove tooltip
        setTimeout(() => {
          tooltip.remove();
        }, 2000);
      });
    });

    // Add animation to social links
    document.querySelectorAll('.social-link').forEach(link => {
      link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) rotate(360deg)';
      });
      
      link.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) rotate(0deg)';
      });
    });

    // Track form interactions for analytics
    const formFields = document.querySelectorAll('#contactForm input, #contactForm textarea, #contactForm select');
    let formStarted = false;
    
    formFields.forEach(field => {
      field.addEventListener('focus', () => {
        if (!formStarted) {
          formStarted = true;
          console.log('Form interaction started');
          // Here you would send to your analytics
        }
      });
    });

    // Add visual feedback for external links
    document.querySelectorAll('a[target="_blank"]').forEach(link => {
      const icon = document.createElement('span');
      icon.textContent = ' ↗';
      icon.style.fontSize = '0.85em';
      icon.style.opacity = '0.6';
      if (!link.querySelector('span')) {
        link.appendChild(icon);
      }
    });

    // Lazy load map iframe for performance
    const mapIframe = document.querySelector('.map-container iframe');
    if (mapIframe) {
      const mapObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const src = mapIframe.getAttribute('src');
            if (src) {
              mapIframe.src = src;
            }
            mapObserver.unobserve(entry.target);
          }
        });
      });
      mapObserver.observe(mapIframe);
    }

    // Add keyboard navigation support
    document.addEventListener('keydown', (e) => {
      // Press 'C' to focus contact form
      if (e.key === 'c' && !e.ctrlKey && !e.metaKey && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
        const firstInput = document.querySelector('#contactForm input');
        if (firstInput) {
          firstInput.focus();
          firstInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }
      
      // Press 'M' to scroll to map
      if (e.key === 'm' && !e.ctrlKey && !e.metaKey && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
        const mapSection = document.querySelector('.map-section');
        if (mapSection) {
          mapSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }
    });

    // Add print styles handler
    window.addEventListener('beforeprint', () => {
      document.querySelectorAll('.reveal').forEach(el => {
        el.style.opacity = '1';
        el.style.transform = 'none';
      });
    });

    console.log('SparQlean Contact Page loaded successfully! 🧼✨');