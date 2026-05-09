(function () {
  const header = document.getElementById('siteHeader');
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  const revealItems = document.querySelectorAll('.reveal');
  const counters = document.querySelectorAll('[data-counter]');
  const faqButtons = document.querySelectorAll('.faq-q');

  function handleHeader() {
    if (!header) return;
    if (window.scrollY > 20) header.classList.add('is-scrolled');
    else header.classList.remove('is-scrolled');
  }

  function revealOnScroll() {
    const trigger = window.innerHeight * 0.9;
    revealItems.forEach((item) => {
      const top = item.getBoundingClientRect().top;
      if (top < trigger) item.classList.add('visible');
    });
  }

  function runCounter(el) {
    const raw = el.getAttribute('data-counter') || '0';
    const numeric = parseInt(raw, 10);
    if (Number.isNaN(numeric)) return;

    let start = 0;
    const duration = 1400;
    const increment = Math.max(1, Math.floor(numeric / 80));
    const timer = setInterval(() => {
      start += increment;
      if (start >= numeric) {
        start = numeric;
        clearInterval(timer);
      }
      const suffix = el.textContent.includes('%') ? '%' : (el.textContent.includes('+') ? '+' : '');
      el.textContent = start.toString() + suffix;
    }, duration / 80);
  }

  function initCounters() {
    counters.forEach((el) => {
      const top = el.getBoundingClientRect().top;
      if (top < window.innerHeight && !el.dataset.done) {
        el.dataset.done = '1';
        runCounter(el);
      }
    });
  }

  function initFaq() {
    faqButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        if (!item) return;
        item.classList.toggle('open');
      });
    });
  }

  function initMobileNav() {
    if (!navToggle || !mainNav) return;
    navToggle.addEventListener('click', () => {
      const isOpen = mainNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    // Close nav when a link inside it is clicked
    mainNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mainNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  window.addEventListener('scroll', () => {
    handleHeader();
    revealOnScroll();
    initCounters();
  });

  window.addEventListener('load', () => {
    handleHeader();
    revealOnScroll();
    initCounters();
    initFaq();
    initMobileNav();
  });
})();
