/* ============================================================
   AVINIQUE SERVER — Premium Futuristic Infrastructure
   script.js — GSAP Animations & Interactivity
   ============================================================ */

// --- DOM helpers ---
const $ = (s, o = document) => o.querySelector(s);
const $$ = (s, o = document) => [...o.querySelectorAll(s)];

// ================================================================
// 1. LOADER
// ================================================================
window.addEventListener('load', () => {
  const loader = $('#loader');
  if (!loader) return;

  const bar = $('#loaderBar');
  if (bar) {
    gsap.set(bar, { width: '100%' });
  }

  gsap.to(loader, {
    opacity: 0,
    duration: 0.6,
    delay: 0.4,
    ease: 'power2.out',
    onComplete: () => {
      loader.style.display = 'none';
      document.body.style.overflow = '';
      initAnimations();
    }
  });
});

// ================================================================
// 2. LENIS SMOOTH SCROLL
// ================================================================
const lenis = new Lenis({
  duration: 1.2,
  easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
  smoothWheel: true,
  orientation: 'vertical',
  gestureOrientation: 'vertical',
});

lenis.on('scroll', ScrollTrigger.update);

function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

// ================================================================
// 3. CANVAS PARTICLE SYSTEM
// ================================================================
class ParticleSystem {
  constructor(canvas) {
    this.canvas = canvas;
    this.ctx = canvas.getContext('2d');
    this.particles = [];
    this.mouse = { x: -1000, y: -1000 };
    this.init();
  }

  init() {
    this.resize();
    this.createParticles();
    this.bindEvents();
    this.animate();
  }

  resize() {
    this.canvas.width = this.canvas.offsetWidth;
    this.canvas.height = this.canvas.offsetHeight;
  }

  createParticles() {
    this.particles = [];
    const count = Math.min(80, Math.floor((this.canvas.width * this.canvas.height) / 15000));
    for (let i = 0; i < count; i++) {
      this.particles.push({
        x: Math.random() * this.canvas.width,
        y: Math.random() * this.canvas.height,
        vx: (Math.random() - 0.5) * 0.5,
        vy: (Math.random() - 0.5) * 0.5,
        size: Math.random() * 2 + 0.5,
        opacity: Math.random() * 0.5 + 0.1,
      });
    }
  }

  bindEvents() {
    window.addEventListener('resize', () => this.resize());
    document.addEventListener('mousemove', e => {
      this.mouse.x = e.clientX;
      this.mouse.y = e.clientY;
    });
  }

  animate() {
    const { ctx, canvas, particles, mouse } = this;
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
      p.x += p.vx;
      p.y += p.vy;

      if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
      if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(0, 229, 255, ${p.opacity})`;
      ctx.fill();
    });

    // Draw connections
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist < 120) {
          const opacity = (1 - dist / 120) * 0.15;
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(0, 229, 255, ${opacity})`;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }

      // Connect to mouse
      const dx = particles[i].x - mouse.x;
      const dy = particles[i].y - mouse.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < 200) {
        const opacity = (1 - dist / 200) * 0.3;
        ctx.beginPath();
        ctx.moveTo(particles[i].x, particles[i].y);
        ctx.lineTo(mouse.x, mouse.y);
        ctx.strokeStyle = `rgba(0, 229, 255, ${opacity})`;
        ctx.lineWidth = 0.8;
        ctx.stroke();
      }
    }

    requestAnimationFrame(() => this.animate());
  }
}

// ================================================================
// 4. NAVBAR
// ================================================================
function initNavbar() {
  const navbar = $('#navbar');
  const toggle = $('#navToggle');
  const menu = $('#navMenu');

  // Scroll effect
  lenis.on('scroll', ({ scroll }) => {
    navbar.classList.toggle('scrolled', scroll > 80);
  });

  // Mobile toggle
  toggle.addEventListener('click', () => {
    menu.classList.toggle('open');
    toggle.classList.toggle('active');
    document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
  });

  // Nav links — smooth scroll with Lenis
  $$('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const target = link.getAttribute('href');
      if (!target || target === '#') return;
      const el = document.querySelector(target);
      if (el) {
        lenis.scrollTo(el.offsetTop - 80, { duration: 1.5 });
      }
      menu.classList.remove('open');
      toggle.classList.remove('active');
      document.body.style.overflow = '';
    });
  });
}

// ================================================================
// 5. CURSOR GLOW
// ================================================================
function initCursorGlow() {
  const glow = document.createElement('div');
  glow.className = 'cursor-glow';
  Object.assign(glow.style, {
    position: 'fixed',
    width: '300px',
    height: '300px',
    borderRadius: '50%',
    pointerEvents: 'none',
    background: 'radial-gradient(circle, rgba(0, 229, 255, 0.06) 0%, transparent 60%)',
    zIndex: '1',
    transform: 'translate(-50%, -50%)',
    willChange: 'transform',
  });
  document.body.appendChild(glow);

  document.addEventListener('mousemove', e => {
    gsap.to(glow, {
      x: e.clientX,
      y: e.clientY,
      duration: 0.4,
      ease: 'power2.out',
    });
  });
}

// ================================================================
// 6. MAGNETIC BUTTONS
// ================================================================
function initMagneticButtons() {
  $$('.btn').forEach(btn => {
    btn.addEventListener('mousemove', e => {
      const rect = btn.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      gsap.to(btn, {
        x: x * 12,
        y: y * 8,
        duration: 0.3,
        ease: 'power2.out',
      });
    });

    btn.addEventListener('mouseleave', () => {
      gsap.to(btn, {
        x: 0,
        y: 0,
        duration: 0.4,
        ease: 'power2.out',
      });
    });
  });
}

// ================================================================
// 7. 3D TILT EFFECT
// ================================================================
function initTiltEffect() {
  $$('[data-tilt]').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width;
      const y = (e.clientY - rect.top) / rect.height;
      const tiltX = (y - 0.5) * 12;
      const tiltY = (0.5 - x) * 12;

      gsap.to(card, {
        rotateX: tiltX,
        rotateY: tiltY,
        duration: 0.4,
        ease: 'power2.out',
      });

      // Glow follows cursor
      const glow = card.querySelector('.service-card__glow');
      if (glow) {
        gsap.to(glow, {
          x: (x - 0.5) * 40,
          y: (y - 0.5) * 40,
          duration: 0.4,
          ease: 'power2.out',
        });
      }
    });

    card.addEventListener('mouseleave', () => {
      gsap.to(card, {
        rotateX: 0,
        rotateY: 0,
        duration: 0.5,
        ease: 'power2.out',
      });
    });
  });
}

// ================================================================
// 8. BACK TO TOP
// ================================================================
function initBackToTop() {
  const btn = $('#backToTop');
  if (!btn) return;

  lenis.on('scroll', ({ scroll }) => {
    btn.classList.toggle('visible', scroll > 600);
  });

  btn.addEventListener('click', () => {
    lenis.scrollTo(0, { duration: 1.2, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)) });
  });
}

// ================================================================
// 9. TESTIMONIALS SLIDER
// ================================================================
function initTestimonials() {
  const slider = $('#testimonialSlider');
  const dots = $$('.testimonials__dot');
  if (!slider || !dots.length) return;

  let current = 0;
  let interval;

  function goTo(index) {
    const card = slider.querySelector('.testimonial-card');
    if (!card) return;
    const gap = 24;
    const cardWidth = card.offsetWidth + gap;
    current = Math.max(0, Math.min(index, dots.length - 1));

    gsap.to(slider, {
      x: -current * cardWidth,
      duration: 0.7,
      ease: 'power3.inOut',
    });

    dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
  }

  function startAutoSlide() {
    stopAutoSlide();
    interval = setInterval(() => goTo(current + 1), 4000);
  }

  function stopAutoSlide() {
    clearInterval(interval);
  }

  dots.forEach(dot => {
    dot.addEventListener('click', () => {
      goTo(parseInt(dot.dataset.index));
      stopAutoSlide();
      setTimeout(startAutoSlide, 6000);
    });
  });

  slider.addEventListener('mouseenter', stopAutoSlide);
  slider.addEventListener('mouseleave', startAutoSlide);

  // Re-calculate on resize
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => goTo(current), 200);
  });

  startAutoSlide();
}

// ================================================================
// 10. MAIN GSAP ANIMATIONS
// ================================================================
function initAnimations() {
  gsap.registerPlugin(ScrollTrigger);

  // --- 10a. Hero split text ---
  const heroTitle = $('#heroTitle');
  if (heroTitle) {
    // Split into lines, then chars
    const lines = heroTitle.querySelectorAll('.hero__title-line');
    lines.forEach(line => {
      const text = line.textContent;
      line.innerHTML = '';
      [...text].forEach(char => {
        const span = document.createElement('span');
        span.className = 'char';
        span.textContent = char === ' ' ? '\u00A0' : char;
        line.appendChild(span);
      });
    });

    // Animate chars
    const titleChars = heroTitle.querySelectorAll('.char');
    gsap.fromTo(titleChars,
      { y: 80, opacity: 0, rotateX: -40 },
      {
        y: 0,
        opacity: 1,
        rotateX: 0,
        duration: 0.8,
        stagger: 0.025,
        ease: 'power3.out',
        delay: 0.3,
      }
    );
  }

  // Hero subtitle
  const heroSubtitle = $('#heroSubtitle');
  if (heroSubtitle) {
    gsap.fromTo(heroSubtitle,
      { y: 40, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.8, delay: 1.1, ease: 'power3.out' }
    );
  }

  // Hero badge
  const heroBadge = $('#heroBadge');
  if (heroBadge) {
    gsap.fromTo(heroBadge,
      { y: 20, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.6, delay: 0.6, ease: 'power2.out' }
    );
  }

  // Hero CTA
  const heroCta = $('#heroCta');
  if (heroCta) {
    gsap.fromTo(heroCta.children,
      { y: 30, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.6, stagger: 0.12, delay: 1.4, ease: 'power3.out' }
    );
  }

  // Scroll indicator
  const scrollInd = $('#scrollIndicator');
  if (scrollInd) {
    gsap.fromTo(scrollInd,
      { opacity: 0 },
      { opacity: 1, duration: 0.8, delay: 2, ease: 'power2.out' }
    );
  }

  // --- 10b. Split text for section titles ---
  $$('[data-split]').forEach(el => {
    const split = new SplitType(el, { types: 'lines, chars' });

    gsap.fromTo(split.chars,
      { y: 40, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.6,
        stagger: 0.015,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 85%',
        },
      }
    );
  });

  // --- 10c. Reveal cards on scroll ---
  $$('[data-reveal]').forEach(el => {
    gsap.fromTo(el,
      { y: 60, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.7,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 90%',
        },
      }
    );
  });

  // --- 10d. About cards stagger ---
  gsap.fromTo('.about__card', {
    y: 60,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.7,
    stagger: 0.15,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.about__grid',
      start: 'top 88%',
    },
  });

  // --- 10e. Service cards stagger ---
  gsap.fromTo('.service-card', {
    y: 50,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.6,
    stagger: 0.1,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.services__grid',
      start: 'top 88%',
    },
  });

  // --- 10f. Stats stagger + animated ring counters ---
  gsap.fromTo('.stat-card', {
    y: 50,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.7,
    stagger: 0.15,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.stats__grid',
      start: 'top 85%',
      onEnter: () => animateStatRings(),
      once: true,
    },
  });

  // --- 10g. Counter number animation ---
  $$('.counter').forEach(el => {
    const target = parseFloat(el.dataset.target);
    const hasDecimals = target % 1 !== 0;
    const snap = hasDecimals ? 0.1 : 1;
    gsap.fromTo(el,
      { textContent: 0 },
      {
        textContent: target,
        duration: 2.5,
        ease: 'power2.out',
        snap: { textContent: snap },
        scrollTrigger: {
          trigger: el,
          start: 'top 90%',
          once: true,
        },
        onUpdate: function () {
          const raw = parseFloat(this.targets()[0].textContent);
          el.textContent = hasDecimals ? raw.toFixed(1) : Math.floor(raw);
        },
      }
    );
  });

  // --- 10h. Horizontal scroll showcase ---
  const track = $('#showcaseTrack');
  const progress = $('#showcaseProgress');
  if (track) {
    const cards = track.querySelectorAll('.showcase__card');
    const cardWidth = cards[0]?.offsetWidth || 400;
    const gap = 24;
    const totalWidth = cards.length * (cardWidth + gap);
    const viewportWidth = document.documentElement.clientWidth - 96;
    const scrollDistance = totalWidth - viewportWidth;

    if (scrollDistance > 0) {
      gsap.to(track, {
        x: () => -scrollDistance,
        ease: 'none',
        scrollTrigger: {
          trigger: '.showcase__sticky',
          start: 'top top',
          end: () => `+=${scrollDistance * 1.5}`,
          scrub: 1.5,
          pin: '.showcase__sticky',
          anticipatePin: 1,
          invalidateOnRefresh: true,
        },
      });

      if (progress) {
        ScrollTrigger.create({
          trigger: '.showcase__sticky',
          start: 'top top',
          end: () => `+=${scrollDistance * 1.5}`,
          scrub: 1,
          onUpdate: self => {
            progress.style.width = `${self.progress * 100}%`;
          },
        });
      }
    }
  }

  // --- 10i. Why section cards stagger ---
  gsap.fromTo('.why__card', {
    y: 50,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.7,
    stagger: 0.2,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.why__grid',
      start: 'top 85%',
    },
  });

  gsap.fromTo('.why__divider', {
    scale: 0,
    opacity: 0,
  }, {
    scale: 1,
    opacity: 1,
    duration: 0.5,
    ease: 'back.out(2)',
    scrollTrigger: {
      trigger: '.why__grid',
      start: 'top 85%',
    },
  });

  // --- 10j. Testimonial cards stagger ---
  gsap.fromTo('.testimonial-card', {
    y: 40,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.5,
    stagger: 0.1,
    ease: 'power2.out',
    scrollTrigger: {
      trigger: '.testimonials__slider',
      start: 'top 88%',
    },
  });

  // --- 10k. Contact form elements ---
  gsap.fromTo('.contact__form input, .contact__form select, .contact__form .btn', {
    y: 30,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.6,
    stagger: 0.08,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.contact__form',
      start: 'top 88%',
    },
  });

  gsap.fromTo('.contact__social a', {
    y: 20,
    opacity: 0,
  }, {
    y: 0,
    opacity: 1,
    duration: 0.4,
    stagger: 0.06,
    ease: 'power2.out',
    scrollTrigger: {
      trigger: '.contact__social',
      start: 'top 95%',
    },
  });

  // --- 10l. Section parallax ---
  $$('.section__header').forEach(header => {
    gsap.fromTo(header,
      { y: 0 },
      {
        y: -30,
        ease: 'none',
        scrollTrigger: {
          trigger: header.closest('.section'),
          start: 'top bottom',
          end: 'top top',
          scrub: 1,
        },
      }
    );
  });

  // --- 10m. Navbar active link ---
  $$('.section[id]').forEach(section => {
    ScrollTrigger.create({
      trigger: section,
      start: 'top center',
      end: 'bottom center',
      onEnter: () => setActiveNav(section.id),
      onEnterBack: () => setActiveNav(section.id),
    });
  });

  function setActiveNav(id) {
    $$('.nav-link').forEach(link => {
      const href = link.getAttribute('href');
      link.classList.toggle('active', href === `#${id}`);
    });
  }

  // --- 10n. Initial scroll reveal for already visible sections ---
  ScrollTrigger.refresh();
}

// ================================================================
// 11. STAT RING ANIMATION
// ================================================================
function animateStatRings() {
  const rings = [
    { id: 'ring99', pct: 99.9 },
    { id: 'ring247', pct: 100 },
    { id: 'ringMs', pct: 85 },
    { id: 'ringNodes', pct: 75 },
  ];

  rings.forEach(({ id, pct }) => {
    const ring = $(`#${id}`);
    if (!ring) return;
    const circumference = 2 * Math.PI * 100;
    const offset = circumference - (pct / 100) * circumference;
    ring.style.strokeDasharray = circumference;
    ring.style.strokeDashoffset = circumference;
    ring.classList.add('animated');
    ring.style.strokeDashoffset = offset;
  });
}

// ================================================================
// 12. PARTICLES CANVAS INIT
// ================================================================
const canvas = $('#particleCanvas');
if (canvas) {
  new ParticleSystem(canvas);
}

// ================================================================
// 13. INIT ALL MODULES
// ================================================================
function init() {
  initNavbar();
  initCursorGlow();
  initMagneticButtons();
  initTiltEffect();
  initBackToTop();
  initTestimonials();
}

init();

// ================================================================
// 14. RESIZE HANDLER
// ================================================================
let resizeTimeout;
window.addEventListener('resize', () => {
  clearTimeout(resizeTimeout);
  resizeTimeout = setTimeout(() => {
    ScrollTrigger.refresh();
  }, 250);
});
