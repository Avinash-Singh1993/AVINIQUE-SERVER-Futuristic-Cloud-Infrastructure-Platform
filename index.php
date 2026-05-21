<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AVINIQUE SERVER — Futuristic Cloud Infrastructure Platform</title>
  <meta name="description" content="High-performance cloud systems, AI automation, and next-generation digital infrastructure by AVINIQUE SERVER.">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><text y='28' font-size='28'>⚡</text></svg>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ============================================================
       LOADING SCREEN
  ============================================================ -->
  <div id="loader" class="loader">
    <div class="loader__inner">
      <div class="loader__logo">
        <span class="loader__icon">⚡</span>
        <span>AVINIQUE</span>
      </div>
      <div class="loader__bar"><div class="loader__bar-fill" id="loaderBar"></div></div>
      <p class="loader__text">Initializing infrastructure...</p>
    </div>
  </div>

  <!-- ============================================================
       NAVIGATION
  ============================================================ -->
  <header class="navbar" id="navbar">
    <div class="navbar__container">
      <a href="#hero" class="navbar__logo">
        <span class="navbar__logo-icon">⚡</span>
        <span>AVINIQUE</span>
      </a>
      <nav class="navbar__menu" id="navMenu">
        <a href="#hero" class="nav-link active">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#services" class="nav-link">Services</a>
        <a href="#stats" class="nav-link">Stats</a>
        <a href="#showcase" class="nav-link">Showcase</a>
        <a href="#why" class="nav-link">Why Us</a>
        <a href="#testimonials" class="nav-link">Clients</a>
        <a href="#contact" class="nav-link">Contact</a>
      </nav>
      <div class="navbar__actions">
        <a href="#contact" class="btn btn--small btn--primary">Get Started</a>
        <button class="navbar__toggle" id="navToggle" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- ============================================================
       SECTION 1 — HERO
  ============================================================ -->
  <section id="hero" class="hero">
    <!-- Background layers -->
    <div class="hero__bg"></div>
    <div class="hero__gradient-orbs">
      <div class="orb orb--1"></div>
      <div class="orb orb--2"></div>
      <div class="orb orb--3"></div>
    </div>
    <div class="hero__grid" id="heroGrid"></div>
    <canvas id="particleCanvas" class="hero__particles"></canvas>
    <div class="hero__beam"></div>

    <div class="hero__content">
      <div class="hero__badge" id="heroBadge">
        <span class="hero__badge-dot"></span>
        Next-Gen Infrastructure
      </div>

      <h1 class="hero__title" id="heroTitle">
        <span class="hero__title-line">Future Infrastructure</span>
        <span class="hero__title-line">For Modern Creators</span>
      </h1>

      <p class="hero__subtitle" id="heroSubtitle">
        High-performance cloud systems, AI automation, and next-generation digital infrastructure — built for the bold.
      </p>

      <div class="hero__cta" id="heroCta">
        <a href="#contact" class="btn btn--primary btn--glow">
          <span>Launch Your Infrastructure</span>
          <i class="fas fa-arrow-right"></i>
        </a>
        <a href="#showcase" class="btn btn--ghost">
          <span>Explore Platform</span>
          <i class="fas fa-play"></i>
        </a>
      </div>
    </div>

    <div class="scroll-indicator" id="scrollIndicator">
      <div class="scroll-indicator__mouse"><div class="scroll-indicator__wheel"></div></div>
      <span>Scroll</span>
    </div>
  </section>

  <!-- ============================================================
       SECTION 2 — ABOUT
  ============================================================ -->
  <section id="about" class="section about">
    <div class="container">
      <div class="section__header">
        <span class="section__tag">About AVINIQUE</span>
        <h2 class="section__title" data-split>Redefining Cloud Infrastructure</h2>
        <p class="section__desc" data-split>
          We bridge the gap between imagination and infrastructure. Powered by ultra-low-latency servers,
          AI automation, and next-gen security, AVINIQUE delivers a seamless developer experience
          that scales from prototype to planetary.
        </p>
      </div>

      <div class="about__grid">
        <div class="about__card card-hover" data-reveal>
          <div class="about__card-icon"><i class="fas fa-bolt"></i></div>
          <h3>Zero-Latency Edge</h3>
          <p>Global edge nodes deliver sub-millisecond response times with intelligent request routing.</p>
          <div class="about__card-line"></div>
        </div>
        <div class="about__card card-hover" data-reveal>
          <div class="about__card-icon"><i class="fas fa-brain"></i></div>
          <h3>AI-First Architecture</h3>
          <p>Built-in inference engines, auto-scaling, and smart routing that learns your traffic patterns.</p>
          <div class="about__card-line"></div>
        </div>
        <div class="about__card card-hover" data-reveal>
          <div class="about__card-icon"><i class="fas fa-shield-halved"></i></div>
          <h3>Secure by Design</h3>
          <p>Zero-trust networking, end-to-end encryption, and real-time threat detection across all layers.</p>
          <div class="about__card-line"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 3 — SERVICES
  ============================================================ -->
  <section id="services" class="section services">
    <div class="container">
      <div class="section__header">
        <span class="section__tag">What We Offer</span>
        <h2 class="section__title" data-split>Premium Infrastructure Services</h2>
        <p class="section__desc" data-split>
          Everything you need to build, deploy, and scale modern applications.
        </p>
      </div>

      <div class="services__grid">
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-cloud"></i></div>
          <h3>Web Hosting</h3>
          <p>SSD-based hosting with automatic scaling, global CDN, and one-click deployments.</p>
          <div class="service-card__glow"></div>
        </div>
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-robot"></i></div>
          <h3>AI Automation</h3>
          <p>Pre-trained models, custom pipelines, and intelligent automation for your workflows.</p>
          <div class="service-card__glow"></div>
        </div>
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-server"></i></div>
          <h3>Cloud Infrastructure</h3>
          <p>Kubernetes clusters, serverless compute, and managed databases with 99.99% uptime.</p>
          <div class="service-card__glow"></div>
        </div>
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-code"></i></div>
          <h3>Web Development</h3>
          <p>Full-stack development, SaaS starter kits, and custom application architecture.</p>
          <div class="service-card__glow"></div>
        </div>
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-shield"></i></div>
          <h3>Security Systems</h3>
          <p>DDoS protection, WAF, vulnerability scanning, and compliance-ready security stacks.</p>
          <div class="service-card__glow"></div>
        </div>
        <div class="service-card" data-tilt data-reveal>
          <div class="service-card__bg"></div>
          <div class="service-card__icon"><i class="fas fa-gauge-high"></i></div>
          <h3>Performance Optimization</h3>
          <p>CDN acceleration, advanced caching, real-time profiling, and performance tuning.</p>
          <div class="service-card__glow"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 4 — STATS
  ============================================================ -->
  <section id="stats" class="section stats">
    <div class="container">
      <div class="section__header">
        <span class="section__tag">By The Numbers</span>
        <h2 class="section__title" data-split>Infrastructure That Delivers</h2>
      </div>

      <div class="stats__grid">
        <div class="stat-card" data-reveal>
          <div class="stat-card__ring">
            <svg viewBox="0 0 220 220">
              <circle cx="110" cy="110" r="100" class="stat-card__ring-bg" />
              <circle cx="110" cy="110" r="100" class="stat-card__ring-fill" id="ring99" />
            </svg>
            <div class="stat-card__value">
              <span class="counter" data-target="99.9">0</span><span class="stat-card__suffix">%</span>
            </div>
          </div>
          <p class="stat-card__label">Uptime Guarantee</p>
        </div>
        <div class="stat-card" data-reveal>
          <div class="stat-card__ring">
            <svg viewBox="0 0 220 220">
              <circle cx="110" cy="110" r="100" class="stat-card__ring-bg" />
              <circle cx="110" cy="110" r="100" class="stat-card__ring-fill" id="ring247" />
            </svg>
            <div class="stat-card__value">
              <span class="counter" data-target="24">0</span><span class="stat-card__suffix">/7</span>
            </div>
          </div>
          <p class="stat-card__label">Monitoring Coverage</p>
        </div>
        <div class="stat-card" data-reveal>
          <div class="stat-card__ring">
            <svg viewBox="0 0 220 220">
              <circle cx="110" cy="110" r="100" class="stat-card__ring-bg" />
              <circle cx="110" cy="110" r="100" class="stat-card__ring-fill" id="ringMs" />
            </svg>
            <div class="stat-card__value">
              <span class="counter" data-target="50">0</span><span class="stat-card__suffix">ms</span>
            </div>
          </div>
          <p class="stat-card__label">Avg. Response Time</p>
        </div>
        <div class="stat-card" data-reveal>
          <div class="stat-card__ring">
            <svg viewBox="0 0 220 220">
              <circle cx="110" cy="110" r="100" class="stat-card__ring-bg" />
              <circle cx="110" cy="110" r="100" class="stat-card__ring-fill" id="ringNodes" />
            </svg>
            <div class="stat-card__value">
              <span class="counter" data-target="207">0</span><span class="stat-card__suffix">+</span>
            </div>
          </div>
          <p class="stat-card__label">Global Nodes</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 5 — HORIZONTAL SHOWCASE
  ============================================================ -->
  <section id="showcase" class="section showcase">
    <div class="showcase__sticky">
      <div class="showcase__header">
        <span class="section__tag">Interactive Showcase</span>
        <h2 class="section__title" data-split>Next-Generation Features</h2>
      </div>

      <div class="showcase__track" id="showcaseTrack">
        <div class="showcase__card" data-reveal>
          <div class="showcase__card-media">
            <i class="fas fa-rocket"></i>
          </div>
          <div class="showcase__card-info">
            <h3>Ultra-Fast Servers</h3>
            <p>NVMe SSD storage, 10 Gbps backbone, and sub-millisecond response times engineered for performance.</p>
            <div class="showcase__card-stats">
              <span><i class="fas fa-database"></i> NVMe RAID</span>
              <span><i class="fas fa-wifi"></i> 10 Gbps</span>
            </div>
          </div>
        </div>
        <div class="showcase__card" data-reveal>
          <div class="showcase__card-media">
            <i class="fas fa-microchip"></i>
          </div>
          <div class="showcase__card-info">
            <h3>AI-Powered Systems</h3>
            <p>Machine learning models for predictive scaling, anomaly detection, and intelligent resource allocation.</p>
            <div class="showcase__card-stats">
              <span><i class="fas fa-brain"></i> ML Models</span>
              <span><i class="fas fa-chart-line"></i> Predictive</span>
            </div>
          </div>
        </div>
        <div class="showcase__card" data-reveal>
          <div class="showcase__card-media">
            <i class="fas fa-lock"></i>
          </div>
          <div class="showcase__card-info">
            <h3>Secure Deployments</h3>
            <p>Zero-trust architecture, automated compliance, and enterprise-grade encryption across all layers.</p>
            <div class="showcase__card-stats">
              <span><i class="fas fa-shield"></i> Zero-Trust</span>
              <span><i class="fas fa-key"></i> E2E Encrypted</span>
            </div>
          </div>
        </div>
        <div class="showcase__card" data-reveal>
          <div class="showcase__card-media">
            <i class="fas fa-chart-simple"></i>
          </div>
          <div class="showcase__card-info">
            <h3>Real-Time Monitoring</h3>
            <p>Comprehensive dashboards, instant alerts, and deep observability into every layer of your stack.</p>
            <div class="showcase__card-stats">
              <span><i class="fas fa-eye"></i> Observability</span>
              <span><i class="fas fa-bell"></i> Instant Alerts</span>
            </div>
          </div>
        </div>
        <div class="showcase__card" data-reveal>
          <div class="showcase__card-media">
            <i class="fas fa-expand"></i>
          </div>
          <div class="showcase__card-info">
            <h3>Scalable Architecture</h3>
            <p>Automatic horizontal scaling, load balancing, and distributed systems that grow with your needs.</p>
            <div class="showcase__card-stats">
              <span><i class="fas fa-arrows-left-right"></i> Auto-Scale</span>
              <span><i class="fas fa-balance-scale"></i> Load Balanced</span>
            </div>
          </div>
        </div>
      </div>

      <div class="showcase__progress">
        <div class="showcase__progress-bar" id="showcaseProgress"></div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 6 — WHY CHOOSE US
  ============================================================ -->
  <section id="why" class="section why">
    <div class="container">
      <div class="section__header">
        <span class="section__tag">Why AVINIQUE</span>
        <h2 class="section__title" data-split>Infrastructure Without Compromise</h2>
      </div>

      <div class="why__grid">
        <div class="why__card why__card--old" data-reveal>
          <div class="why__card-header">
            <i class="fas fa-times-circle"></i>
            <h3>Traditional Hosting</h3>
          </div>
          <ul class="why__list">
            <li><i class="fas fa-xmark"></i> Static, rigid plans</li>
            <li><i class="fas fa-xmark"></i> High latency bottlenecks</li>
            <li><i class="fas fa-xmark"></i> Manual scaling required</li>
            <li><i class="fas fa-xmark"></i> Limited security layers</li>
            <li><i class="fas fa-xmark"></i> No AI optimization</li>
            <li><i class="fas fa-xmark"></i> Opaque pricing</li>
          </ul>
        </div>
        <div class="why__divider" data-reveal>
          <i class="fas fa-arrow-right"></i>
        </div>
        <div class="why__card why__card--avinique" data-reveal>
          <div class="why__card-header">
            <i class="fas fa-check-circle"></i>
            <h3>AVINIQUE SERVER</h3>
          </div>
          <ul class="why__list">
            <li><i class="fas fa-check"></i> Pay-as-you-grow flexibility</li>
            <li><i class="fas fa-check"></i> Sub-millisecond global latency</li>
            <li><i class="fas fa-check"></i> AI-powered auto-scaling</li>
            <li><i class="fas fa-check"></i> Zero-trust security by default</li>
            <li><i class="fas fa-check"></i> AI-enhanced performance tuning</li>
            <li><i class="fas fa-check"></i> Transparent, predictable pricing</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 7 — TESTIMONIALS
  ============================================================ -->
  <section id="testimonials" class="section testimonials">
    <div class="container">
      <div class="section__header">
        <span class="section__tag">Client Stories</span>
        <h2 class="section__title" data-split>Trusted by Industry Leaders</h2>
      </div>

      <div class="testimonials__slider" id="testimonialSlider">
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <p class="testimonial-card__text">
            "AVINIQUE transformed our deployment pipeline. We went from hours-long deployments to sub-minute releases. The AI scaling is nothing short of magic."
          </p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #00e5ff, #7c3aed);">
              <span>JK</span>
            </div>
            <div>
              <strong>Jenna K.</strong>
              <span>CEO, Neon Studios</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <p class="testimonial-card__text">
            "The security stack alone is worth the switch. We sleep better knowing our infrastructure is protected by zero-trust architecture and real-time threat detection."
          </p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #7c3aed, #38bdf8);">
              <span>MR</span>
            </div>
            <div>
              <strong>Marcus R.</strong>
              <span>CTO, Flux Labs</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <p class="testimonial-card__text">
            "We migrated our entire platform to AVINIQUE in under 48 hours. The performance improvement was immediate — our users noticed before we even announced it."
          </p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #38bdf8, #00e5ff);">
              <span>LP</span>
            </div>
            <div>
              <strong>Lena P.</strong>
              <span>Founder, CloudPulse</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <p class="testimonial-card__text">
            "The AI automation features are a game-changer. Our operations team has been reduced by 60% while our uptime has never been better."
          </p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #00e5ff, #38bdf8);">
              <span>DV</span>
            </div>
            <div>
              <strong>David V.</strong>
              <span>VP Engineering, DataSphere</span>
            </div>
          </div>
        </div>
      </div>

      <div class="testimonials__nav">
        <button class="testimonials__dot active" data-index="0"></button>
        <button class="testimonials__dot" data-index="1"></button>
        <button class="testimonials__dot" data-index="2"></button>
        <button class="testimonials__dot" data-index="3"></button>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SECTION 8 — CONTACT / CTA
  ============================================================ -->
  <section id="contact" class="section contact">
    <div class="contact__bg">
      <div class="contact__orb"></div>
      <div class="contact__orb contact__orb--2"></div>
    </div>
    <div class="container">
      <div class="contact__content">
        <span class="section__tag">Get Started</span>
        <h2 class="contact__title" data-split>Launch Your Next Generation Infrastructure</h2>
        <p class="contact__desc" data-split>
          Join thousands of innovators who trust AVINIQUE SERVER for their critical infrastructure.
          Start your journey today.
        </p>

        <form class="contact__form" id="contactForm">
          <div class="contact__form-row">
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Email Address" required>
          </div>
          <div class="contact__form-row">
            <select required>
              <option value="" disabled selected>Select Service</option>
              <option>Web Hosting</option>
              <option>AI Automation</option>
              <option>Cloud Infrastructure</option>
              <option>Security Systems</option>
              <option>Custom Solution</option>
            </select>
            <button type="submit" class="btn btn--primary btn--xl btn--glow">
              <span>Launch Now</span>
              <i class="fas fa-rocket"></i>
            </button>
          </div>
        </form>

        <div class="contact__info">
          <a href="mailto:info@avinique.xo.je"><i class="fas fa-envelope"></i> info@avinique.xo.je</a>
          <span class="contact__sep">|</span>
          <span><i class="fas fa-globe"></i> avinique.xo.je</span>
        </div>

        <div class="contact__social">
          <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
          <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" aria-label="Discord"><i class="fab fa-discord"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       FOOTER
  ============================================================ -->
  <footer class="footer">
    <div class="container">
      <div class="footer__grid">
        <div class="footer__brand">
          <span class="footer__logo">⚡ AVINIQUE</span>
          <p>Next-generation cloud infrastructure for modern creators and enterprises.</p>
        </div>
        <div class="footer__links">
          <h4>Platform</h4>
          <a href="#">Hosting</a>
          <a href="#">AI Services</a>
          <a href="#">Cloud</a>
          <a href="#">Security</a>
        </div>
        <div class="footer__links">
          <h4>Company</h4>
          <a href="#">About</a>
          <a href="#">Careers</a>
          <a href="#">Blog</a>
          <a href="#">Contact</a>
        </div>
        <div class="footer__links">
          <h4>Legal</h4>
          <a href="#">Privacy</a>
          <a href="#">Terms</a>
          <a href="#">SLA</a>
          <a href="#">Security</a>
        </div>
      </div>
      <div class="footer__bottom">
        <p>&copy; 2026 AVINIQUE SERVER. All rights reserved.</p>
        <p>Built with <span class="footer__heart">&#10084;</span> for the future of infrastructure.</p>
      </div>
    </div>
  </footer>

  <!-- ============================================================
       BACK TO TOP
  ============================================================ -->
  <button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- ============================================================
       SCRIPTS
  ============================================================ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/bundled/lenis.min.js" crossorigin="anonymous"></script>
  <script src="https://unpkg.com/split-type" crossorigin="anonymous"></script>
  <script src="script.js"></script>
</body>
</html>
