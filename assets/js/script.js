// about-glass.js — reveal on scroll + FAQ accordion (no deps)
(function(){
  // Intersection reveal
  const obs = new IntersectionObserver((entries, o) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); o.unobserve(e.target); }
    });
  }, {threshold: 0.12});

  document.querySelectorAll('[data-reveal]').forEach(el => obs.observe(el));

  // FAQ accordion
  document.querySelectorAll('.faq-item').forEach(item => {
    const btn = item.querySelector('.faq-toggle');
    const ans = item.querySelector('.faq-answer');
    if (!btn || !ans) return;
    btn.addEventListener('click', () => {
      const open = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
      if (!open) item.classList.add('open');
      // aria
      btn.setAttribute('aria-expanded', String(!open));
    });
    // initial styles
    ans.style.transition = 'max-height 320ms ease, opacity 320ms ease';
    ans.style.overflow = 'hidden';
  });
})();
// Collapsible Services Toggle
    const servicesToggle = document.getElementById('servicesToggle');
    const servicesContent = document.getElementById('servicesContent');

    servicesToggle.addEventListener('click', () => {
      servicesToggle.classList.toggle('active');
      servicesContent.classList.toggle('active');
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

    // Form submission
    document.getElementById('businessForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Show success message
      const btn = this.querySelector('.submit-btn');
      const originalText = btn.textContent;
      btn.textContent = '✓ Request Submitted! We\'ll contact you soon.';
      btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
      
      setTimeout(() => {
        btn.textContent = originalText;
        btn.style.background = '';
        this.reset();
      }, 3000);
    });

    // Parallax effect for hero
    const hero = document.querySelector('.hero');
    if (hero && window.matchMedia('(min-width: 1024px)').matches) {
      window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        hero.style.backgroundPosition = `center ${scrolled * 0.3}px`;
      });
    }



  
    // Video control
    const video = document.getElementById('hero-video');
    const videoControl = document.getElementById('video-control');
    
    if (videoControl && video) {
      videoControl.addEventListener('click', () => {
        if (video.paused) {
          video.play();
          videoControl.innerHTML = '<i class="fas fa-pause"></i>';
        } else {
          video.pause();
          videoControl.innerHTML = '<i class="fas fa-play"></i>';
        }
      });
    }

    // Header scroll effect
    const header = document.getElementById('header');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;
      
      if (currentScroll > 100) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
      
      lastScroll = currentScroll;
    });

    // Animated Services Section Scroll
    const serviceContents = document.querySelectorAll('.service-content');
    const serviceTitle = document.getElementById('service-title');
    const serviceDesc = document.getElementById('service-desc');
    const serviceIconImg = document.getElementById('service-icon-img');
    const serviceButtons = document.getElementById('service-buttons');

    let currentService = null;

    function updateLeftSide(service) {
      const title = service.dataset.title;
      const desc = service.dataset.desc;
      const icon = service.dataset.icon;

      // Smooth transition
      serviceTitle.style.opacity = '0';
      serviceDesc.style.opacity = '0';
      serviceIconImg.style.opacity = '0';

      setTimeout(() => {
        serviceTitle.textContent = title;
        serviceDesc.textContent = desc;
        serviceIconImg.src = icon;

        serviceTitle.style.opacity = '1';
        serviceDesc.style.opacity = '1';
        serviceIconImg.style.opacity = '1';

        // Update buttons
        const primaryBtn = serviceButtons.querySelector('.btn-primary-service');
        const secondaryBtn = serviceButtons.querySelector('.btn-secondary-service');
        
        primaryBtn.textContent = `Schedule a ${title} pickup`;
        secondaryBtn.textContent = `Learn more about ${title}`;
      }, 300);
    }



    