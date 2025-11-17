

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

    // Intersection Observer for service sections
    const observerOptions = {
      root: null,
      rootMargin: '-40% 0px -40% 0px',
      threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          serviceContents.forEach(content => content.classList.remove('active'));
          entry.target.classList.add('active');
          
          if (currentService !== entry.target) {
            currentService = entry.target;
            updateLeftSide(entry.target);
          }
        }
      });
    }, observerOptions);

    serviceContents.forEach(content => {
      observer.observe(content);
    });

    // Initialize with first service
    if (serviceContents.length > 0) {
      updateLeftSide(serviceContents[0]);
      serviceContents[0].classList.add('active');
    }

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const headerHeight = document.querySelector('.header').offsetHeight;
          const targetPosition = target.offsetTop - headerHeight - 20;
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });
  