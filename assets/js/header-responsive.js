(function () {
  // Header scroll effect
  const headerEl = document.getElementById('header');
  let lastScrollPos = 0;

  window.addEventListener('scroll', () => {
    const scrollY = window.pageYOffset;

    if (scrollY > 50) {
      headerEl.classList.add('scrolled');
    } else {
      headerEl.classList.remove('scrolled');
    }

    lastScrollPos = scrollY;
  });

  // Mobile menu elements
  const menuBtn = document.getElementById('mobileMenuBtn');
  const closeBtn = document.getElementById('mobileCloseBtn');
  const navPanel = document.getElementById('mobileNav');
  const overlay = document.getElementById('mobileMenuOverlay');
  const pageBody = document.body;

  function openMenu() {
    navPanel.classList.add('active');
    overlay.classList.add('active');
    menuBtn?.setAttribute('aria-expanded', 'true');
    pageBody.style.overflow = 'hidden';
  }

  function closeMenu() {
    navPanel.classList.remove('active');
    overlay.classList.remove('active');
    menuBtn?.setAttribute('aria-expanded', 'false');
    pageBody.style.overflow = '';
  }

  menuBtn?.addEventListener('click', openMenu);
  closeBtn?.addEventListener('click', closeMenu);
  overlay?.addEventListener('click', closeMenu);

  // Close mobile menu when clicking a link
  const navLinks = document.querySelectorAll('.mobile-nav-links a');
  navLinks.forEach(link => link.addEventListener('click', closeMenu));

  // Close on ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navPanel.classList.contains('active')) {
      closeMenu();
    }
  });

  // Close menu automatically if window expands beyond mobile breakpoint
  window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
      closeMenu();
    }
  });
})();
