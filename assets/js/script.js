/* ============================================================
   NEVAS TECHNOLOGIES — Main JavaScript
   All interactions: navbar, mobile menu, scroll reveal,
   counters, process line, form submission, newsletter
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Page Transition: Entry ──
  setTimeout(() => document.body.classList.add('loaded'), 100);

  // ── Page Transition: Exit ──
  document.querySelectorAll('a').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      const target = this.getAttribute('target');
      
      // Ignore if external, new tab, hash link, or empty
      if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || target === '_blank') return;
      
      // Ignore if just an anchor link on the same page (e.g. index.php#home)
      const isHashSamePage = href.includes('#') && href.split('#')[0] === window.location.pathname.split('/').pop();
      if (isHashSamePage) return;

      e.preventDefault();
      document.body.classList.remove('loaded');
      document.body.classList.add('page-exit');
      
      setTimeout(() => {
        window.location.href = href;
      }, 300); // Matches CSS transition duration
    });
  });
  // ──────────────────────────────────────
  // NAVBAR: transparent → solid on scroll
  // ──────────────────────────────────────
  const navbar = document.getElementById('navbar');
  if (navbar) {
    const onScroll = () => {
      if (window.scrollY > 40) {
        navbar.classList.add('scrolled');
        navbar.classList.remove('transparent');
      } else {
        navbar.classList.remove('scrolled');
        navbar.classList.add('transparent');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load
  }

  // ──────────────────────────────────────
  // MOBILE MENU — hamburger + drawer
  // ──────────────────────────────────────
  const hamburgerBtn = document.getElementById('hamburger-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');
  let menuOpen = false;

  if (hamburgerBtn && mobileDrawer) {
    hamburgerBtn.addEventListener('click', () => {
      menuOpen = !menuOpen;
      hamburgerBtn.classList.toggle('active', menuOpen);
      mobileDrawer.classList.toggle('open', menuOpen);
      mobileDrawer.setAttribute('aria-hidden', String(!menuOpen));
      hamburgerBtn.setAttribute('aria-expanded', String(menuOpen));
      document.body.style.overflow = menuOpen ? 'hidden' : '';
    });
  }

  // ──────────────────────────────────────
  // ACTIVE NAV LINK on scroll
  // ──────────────────────────────────────
  const navLinks = document.querySelectorAll('.nav-link');
  window.addEventListener('scroll', () => {
    let current = '';
    document.querySelectorAll('section[id]').forEach(section => {
      const rect = section.getBoundingClientRect();
      if (rect.top <= 120 && rect.bottom >= 120) current = section.id;
    });
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
  }, { passive: true });

  // Close dropdowns when clicking outside
  document.addEventListener('click', e => {
    if (!e.target.closest('.dropdown-wrapper')) {
      document.querySelectorAll('.dropdown-menu').forEach(m => {
        m.style.opacity = '';
        m.style.pointerEvents = '';
      });
    }
  });

  // ──────────────────────────────────────
  // SCROLL REVEAL (Intersection Observer)
  // ──────────────────────────────────────
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
    revealObserver.observe(el);
  });

  // ──────────────────────────────────────
  // PAIN POINT CARDS — stagger in
  // ──────────────────────────────────────
  const painSection = document.querySelector('#pain-points');
  if (painSection) {
    const painObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.querySelectorAll('.pain-card').forEach((card, i) => {
            setTimeout(() => card.classList.add('visible'), i * 120);
          });
          painObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    painObserver.observe(painSection);
  }

  // ──────────────────────────────────────
  // COUNTER ANIMATION (count-up on scroll)
  // ──────────────────────────────────────
  function easeOutQuad(t) { return t * (2 - t); }

  function animateCounter(el) {
    const target   = parseInt(el.getAttribute('data-target'), 10);
    const suffix   = el.getAttribute('data-suffix') || '';
    const duration = 2000;
    const start    = performance.now();

    const step = now => {
      const elapsed  = now - start;
      const progress = Math.min(elapsed / duration, 1);
      el.textContent = Math.round(easeOutQuad(progress) * target) + suffix;
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target + suffix;
    };
    requestAnimationFrame(step);
  }

  const counterObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll('.counter').forEach(animateCounter);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('#stats-bar, #impact, #impact-numbers').forEach(el => {
    if (el) counterObserver.observe(el);
  });

  // ──────────────────────────────────────
  // PROCESS TIMELINE — SVG line draw
  // ──────────────────────────────────────
  const processSection = document.getElementById('process');
  if (processSection) {
    const lineObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const path = document.getElementById('process-line-path');
          if (path) path.classList.add('drawn');
          lineObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });
    lineObserver.observe(processSection);
  }

  // ──────────────────────────────────────
  // CONTACT FORM — async PHP submission
  // ──────────────────────────────────────
  const form = document.getElementById('consultation-form');
  if (form) {
    form.addEventListener('submit', async e => {
      e.preventDefault();

      const btn        = document.getElementById('submit-btn');
      const btnText    = document.getElementById('btn-text');
      const successEl  = document.getElementById('form-success');
      const successTxt = document.getElementById('form-success-text');
      const errorEl    = document.getElementById('form-error');
      const errorTxt   = document.getElementById('form-error-text');

      successEl.style.display = 'none';
      errorEl.style.display   = 'none';
      btn.disabled = true;
      btnText.textContent = 'Sending…';

      try {
        const response = await fetch('form-handler.php', {
          method: 'POST',
          body: new FormData(form)
        });
        const data = await response.json();

        if (data.success) {
          successTxt.textContent  = data.message;
          successEl.style.display = 'block';
          form.reset();
          btnText.textContent = '✓ Message Sent!';
          setTimeout(() => {
            btn.disabled = false;
            btnText.textContent = 'Book My Free Consultation';
          }, 4000);
        } else {
          errorTxt.textContent  = data.message;
          errorEl.style.display = 'block';
          btn.disabled = false;
          btnText.textContent = 'Book My Free Consultation';
        }
      } catch {
        errorTxt.textContent  = 'Network error. Please check your connection and try again.';
        errorEl.style.display = 'block';
        btn.disabled = false;
        btnText.textContent = 'Book My Free Consultation';
      }
    });
  }

  // ── Floating label: handle <select> ──
  document.querySelectorAll('select.form-input').forEach(select => {
    select.addEventListener('change', function () {
      this.classList.toggle('has-value', !!this.value);
    });
  });

}); // end DOMContentLoaded

// ──────────────────────────────────────
// GLOBAL HELPERS (called from HTML)
// ──────────────────────────────────────

function closeMobileMenu() {
  const hamburgerBtn = document.getElementById('hamburger-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');
  if (!hamburgerBtn || !mobileDrawer) return;
  hamburgerBtn.classList.remove('active');
  mobileDrawer.classList.remove('open');
  mobileDrawer.setAttribute('aria-hidden', 'true');
  hamburgerBtn.setAttribute('aria-expanded', 'false');
  document.body.style.overflow = '';
}

function toggleMobileDropdown(id) {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('open');
}

function handleNewsletterSignup() {
  const input = document.getElementById('newsletter-email');
  if (input && input.value && input.value.includes('@')) {
    input.value = '';
    input.placeholder = '✓ Subscribed! Thank you.';
    setTimeout(() => { input.placeholder = 'Your email'; }, 3000);
  }
}

// ──────────────────────────────────────
// TESTIMONIAL CAROUSEL
// Truly responsive: slide widths are set
// as a fraction of the carousel container.
// Auto-scrolls every 4s, pauses on hover.
// ──────────────────────────────────────
(function () {
  const TOTAL   = 6;
  const AUTO_MS = 4000;
  const GAP     = 24; // px gap between slides
  let current   = 0;
  let timer     = null;

  // How many slides visible at current viewport
  function visibleCount() {
    return window.innerWidth < 640 ? 1
         : window.innerWidth < 1024 ? 2
         : 3;
  }

  // Set every slide's width based on container
  function sizeSlidesAndTrack() {
    const carousel = document.getElementById('testimonial-carousel');
    const track    = document.getElementById('testimonial-track');
    if (!carousel || !track) return;

    const cols    = visibleCount();
    const contW   = carousel.offsetWidth;
    const slideW  = (contW - GAP * (cols - 1)) / cols;

    // Set gap on track
    track.style.gap = GAP + 'px';

    // Set each slide's flex width
    Array.from(track.querySelectorAll('.t-slide')).forEach(slide => {
      slide.style.width    = slideW + 'px';
      slide.style.minWidth = slideW + 'px';
    });
  }

  function getSlideW() {
    const track = document.getElementById('testimonial-track');
    if (!track) return 0;
    const slide = track.querySelector('.t-slide');
    return slide ? slide.offsetWidth + GAP : 0;
  }

  function buildDots() {
    const dotsEl = document.getElementById('testimonial-dots');
    if (!dotsEl) return;
    dotsEl.innerHTML = '';
    const cols   = visibleCount();
    const pages  = Math.ceil(TOTAL / cols);
    for (let i = 0; i < pages; i++) {
      const btn = document.createElement('button');
      btn.style.cssText = `width:${i===0?'20px':'8px'};height:8px;border-radius:4px;border:none;background:${i===0?'#1891FF':'#CBD5E0'};cursor:pointer;transition:all 0.3s;padding:0`;
      btn.onclick = () => goTo(i * cols);
      dotsEl.appendChild(btn);
    }
  }

  function updateDots() {
    const dotsEl = document.getElementById('testimonial-dots');
    if (!dotsEl) return;
    const cols  = visibleCount();
    const page  = Math.floor(current / cols);
    Array.from(dotsEl.children).forEach((btn, i) => {
      const active = i === page;
      btn.style.width      = active ? '20px' : '8px';
      btn.style.background = active ? '#1891FF' : '#CBD5E0';
    });
  }

  function goTo(idx) {
    const track = document.getElementById('testimonial-track');
    if (!track) return;
    const cols     = visibleCount();
    const maxStart = Math.max(0, TOTAL - cols);
    current = Math.max(0, Math.min(idx, maxStart));
    track.style.transform = `translateX(-${current * getSlideW()}px)`;
    updateDots();
  }

  function startAuto() {
    stopAuto();
    timer = setInterval(() => {
      const cols = visibleCount();
      const next = current + cols >= TOTAL ? 0 : current + cols;
      goTo(next);
    }, AUTO_MS);
  }

  function stopAuto() {
    clearInterval(timer);
  }

  // Public API for inline onclick
  window.testimonialNext = () => { goTo(current + visibleCount()); startAuto(); };
  window.testimonialPrev = () => { goTo(current - visibleCount()); startAuto(); };
  window.testimonialGoTo = (i) => { goTo(i); startAuto(); };

  document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('testimonial-carousel');
    if (!carousel) return;

    // Pause on hover
    carousel.addEventListener('mouseenter', stopAuto);
    carousel.addEventListener('mouseleave', startAuto);

    // Responsive: rebuild on resize
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        sizeSlidesAndTrack();
        buildDots();
        goTo(0);
      }, 150);
    }, { passive: true });

    // Init
    sizeSlidesAndTrack();
    buildDots();
    goTo(0);
    startAuto();
  });
})();

// ──────────────────────────────────────
// AURORA CANVAS — Radial Gradient Orbs
// No ctx.filter — works in all browsers.
// Draws slow-moving colour orbs that form
// the Northern Lights fluid glow effect.
// ──────────────────────────────────────
(function () {
  const canvas = document.getElementById('aurora-canvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  let W, H;
  let isVisible = true;

  // Each orb: x/y are fractions of W/H, radius fraction of min(W,H)
  // sx/sy = speed multipliers, phase = start offset
  const orbs = [
    { r:14,  g:165, b:233, xf:0.25, yf:0.10, rf:0.55, sx:0.00012, sy:0.00009,  phase:0,    alpha:0.55 }, // sky blue
    { r:139, g:92,  b:246, xf:0.55, yf:0.05, rf:0.50, sx:0.00009, sy:0.00014,  phase:1.2,  alpha:0.50 }, // violet
    { r:6,   g:182, b:212, xf:0.80, yf:0.20, rf:0.45, sx:0.00016, sy:0.00010,  phase:2.5,  alpha:0.48 }, // cyan
    { r:16,  g:185, b:129, xf:0.15, yf:0.35, rf:0.42, sx:0.00007, sy:0.00012,  phase:0.8,  alpha:0.35 }, // teal
    { r:99,  g:102, b:241, xf:0.70, yf:0.40, rf:0.48, sx:0.00013, sy:0.00008,  phase:3.8,  alpha:0.42 }, // indigo
    { r:52,  g:211, b:153, xf:0.40, yf:0.15, rf:0.38, sx:0.00018, sy:0.00015,  phase:5.1,  alpha:0.30 }, // emerald
  ];

  function resize() {
    const hero = document.getElementById('home');
    W = canvas.width  = hero ? hero.offsetWidth  : window.innerWidth;
    H = canvas.height = hero ? hero.offsetHeight : window.innerHeight;
  }

  function drawOrb(orb, t) {
    const { r, g, b, xf, yf, rf, sx, sy, phase, alpha } = orb;

    // Parametric slow drift — small sine offsets around the base position
    const cx = W * (xf + Math.sin(t * sx + phase)          * 0.18);
    const cy = H * (yf + Math.cos(t * sy + phase + 1.57)   * 0.12);
    const radius = Math.min(W, H) * rf;

    const grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, radius);
    grad.addColorStop(0,    `rgba(${r},${g},${b},${alpha})`);
    grad.addColorStop(0.40, `rgba(${r},${g},${b},${(alpha * 0.55).toFixed(3)})`);
    grad.addColorStop(0.75, `rgba(${r},${g},${b},${(alpha * 0.15).toFixed(3)})`);
    grad.addColorStop(1,    `rgba(${r},${g},${b},0)`);

    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.fillStyle = grad;
    ctx.fill();
  }

  let raf;
  function render(t) {
    if (!isVisible) return; // Skip rendering if offscreen
    ctx.clearRect(0, 0, W, H);
    // Composite mode for glow accumulation
    ctx.globalCompositeOperation = 'lighter';
    orbs.forEach(orb => drawOrb(orb, t));
    ctx.globalCompositeOperation = 'source-over';
    raf = requestAnimationFrame(render);
  }

  function init() {
    resize();
    window.addEventListener('resize', resize, { passive: true });
    
    // Setup observer to pause animation when scrolled out of view
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        isVisible = entry.isIntersecting;
        if (isVisible) {
          raf = requestAnimationFrame(render);
        } else {
          cancelAnimationFrame(raf);
        }
      });
    }, { rootMargin: "100px" });
    
    const hero = document.getElementById('home') || canvas;
    observer.observe(hero);

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        cancelAnimationFrame(raf);
        isVisible = false;
      } else {
        isVisible = true;
        raf = requestAnimationFrame(render);
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

// ──────────────────────────────────────
// ABOUT US — TIMELINE DRAWING ON SCROLL
// ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const timeline = document.getElementById('journey-timeline');
  if (timeline) {
    const line = timeline.querySelector('.journey-line');
    const nodes = timeline.querySelectorAll('.scroll-anim-node');
    
    function updateTimeline() {
      const rect = timeline.getBoundingClientRect();
      const viewportHeight = window.innerHeight;
      
      // Start drawing when the timeline is 60% down the viewport
      const startDistance = rect.top - (viewportHeight * 0.6);
      
      // We want the line to finish drawing when the user reaches the end of the timeline
      const totalDistance = rect.height;
      
      let progress = -startDistance / totalDistance;
      progress = Math.max(0, Math.min(1, progress));
      
      line.style.setProperty('--scroll-progress', progress);
      
      // Update individual nodes
      nodes.forEach(node => {
        const nodeRect = node.getBoundingClientRect();
        // Calculate progress for this specific node
        // When node top is 80% down the viewport -> progress 0
        // When node top is 60% down the viewport -> progress 1
        const nodeStart = viewportHeight * 0.85;
        const nodeEnd = viewportHeight * 0.65;
        
        let nProgress = (nodeStart - nodeRect.top) / (nodeStart - nodeEnd);
        nProgress = Math.max(0, Math.min(1, nProgress));
        
        node.style.setProperty('--node-progress', nProgress);
      });
    }
    
    window.addEventListener('scroll', updateTimeline, { passive: true });
    updateTimeline(); // Initial call on load
  }
});

// ──────────────────────────────────────
// ABOUT US — FAQ ACCORDION
// ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const btn = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    
    btn.addEventListener('click', () => {
      const isActive = item.classList.contains('active');
      
      // Close all other FAQs (optional)
      faqItems.forEach(other => {
        other.classList.remove('active');
        other.querySelector('.faq-answer').style.maxHeight = null;
      });
      
      // Toggle current
      if (!isActive) {
        item.classList.add('active');
        answer.style.maxHeight = answer.scrollHeight + "px";
      }
    });
  });
});


