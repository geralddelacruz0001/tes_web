<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title>Good Source Key — Portfolio</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      width: 100%; min-height: 100vh;
      background: #050510;
      font-family: system-ui, -apple-system, sans-serif;
      color: #e8e0ff;
      overflow-x: hidden;
    }

    /* ===================== BACKGROUND ===================== */
    .space-bg {
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse at 20% 30%, rgba(80,40,160,.35) 0%, transparent 50%),
        radial-gradient(ellipse at 80% 70%, rgba(30,80,180,.3) 0%, transparent 50%),
        radial-gradient(ellipse at 50% 50%, rgba(120,40,140,.2) 0%, transparent 60%),
        radial-gradient(circle at 50% 50%, #0a0a1a 0%, #050510 60%, #000 100%);
    }
    #star-canvas    { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; }
    #polygon-canvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 2; pointer-events: none; opacity: .55; }
    .content {
      position: relative; z-index: 4; ...
    }

    /* ===================== LOGO (same as index) ===================== */
    /* .company-logo {
      position: fixed; top: 1.5rem; left: 1.5rem; z-index: 20;
      display: flex; align-items: center; gap: .85rem;
      padding: .5rem 1.1rem .5rem .5rem;
      background: linear-gradient(160deg, rgba(20,15,45,.85), rgba(8,8,25,.92));
      border: 1px solid rgba(150,120,255,.35);
      border-radius: 999px;
      box-shadow:
        0 0 0 1px rgba(150,120,255,.08),
        0 0 30px rgba(120,80,255,.35),
        inset 0 1px 0 rgba(255,255,255,.08);
      text-decoration: none; color: #e8e0ff; cursor: pointer;
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
      backdrop-filter: blur(6px); user-select: none;
    }
    .company-logo:hover {
      transform: translateY(-2px) scale(1.05);
      border-color: #c8b6ff;
      box-shadow:
        0 0 0 1px rgba(150,120,255,.25),
        0 0 50px rgba(150,120,255,.75),
        0 0 100px rgba(80,60,200,.55),
        inset 0 1px 0 rgba(255,255,255,.15);
    }
    .company-logo:active { transform: translateY(0) scale(.99); }
    #logo-canvas {
      width: 54px; height: 54px; display: block; border-radius: 50%;
      background: radial-gradient(circle, rgba(150,120,255,.25), transparent 70%);
      box-shadow: 0 0 22px rgba(120,80,255,.6), inset 0 0 12px rgba(150,120,255,.25);
      flex-shrink: 0;
    }
    .company-logo__text { display: flex; flex-direction: column; line-height: 1.1; }
    .company-logo__name {
      font-size: .85rem; font-weight: 700; letter-spacing: .12em;
      text-transform: uppercase; color: #e8e0ff;
      text-shadow: 0 0 14px rgba(150,120,255,.7);
    }
    .company-logo__tag {
      font-size: .6rem; letter-spacing: .22em; text-transform: uppercase;
      color: rgba(150,120,255,.8); margin-top: 2px;
    } */

          /* ===================== GOLD LOGO ===================== */
    .company-logo {
      position: fixed; top: 1.25rem; left: 1.25rem; z-index: 20;
      display: block;
      background: none;
      border: 0;
      box-shadow: none;
      border-radius: 0;
      padding: 0; margin: 0;
      text-decoration: none;
      cursor: pointer;
      user-select: none;
      -webkit-backdrop-filter: none;
      backdrop-filter: none;
      filter: none;
      transition: transform .25s ease;
      outline: none;
    }
    .company-logo:hover  { transform: scale(1.04); }
    .company-logo:active { transform: scale(.99); }

    #logo-canvas {
      width: auto; height: 48px; display: block;
      background: transparent; border: 0; box-shadow: none; filter: none;
    }
    @media (max-width: 640px) {
      .company-logo { top: .8rem; left: .8rem; }
      #logo-canvas { height: 38px; }
    }

    /* ===================== NAV ===================== */
    .nav {
      position: fixed; top: 1.5rem; right: 1.5rem; z-index: 20;
      display: flex; gap: .5rem; flex-wrap: wrap;
    }
    .nav a {
      padding: .55rem 1rem;
      font-size: .72rem; letter-spacing: .15em; text-transform: uppercase;
      color: #c8b6ff; text-decoration: none;
      background: rgba(20,15,45,.75);
      border: 1px solid rgba(150,120,255,.3);
      border-radius: 999px;
      backdrop-filter: blur(6px);
      transition: all .25s ease;
    }
    .nav a:hover {
      background: rgba(150,120,255,.25);
      border-color: #b09aff;
      color: #fff;
      box-shadow: 0 0 20px rgba(150,120,255,.6);
    }

    /* ===================== CONTENT ===================== */
    .page {
      position: relative; z-index: 5;
      width: 100%; max-width: 1200px;
      margin: 0 auto; padding: 7rem 2rem 4rem;
    }

    /* HERO */
    .hero { text-align: center; padding: 2rem 0 4rem; }
    .hero__eyebrow {
      font-size: .72rem; letter-spacing: .35em; text-transform: uppercase;
      color: rgba(150,120,255,.85); margin-bottom: 1rem;
    }
    .hero__title {
      font-size: clamp(2rem, 5vw, 3.6rem);
      font-weight: 800; letter-spacing: .02em; line-height: 1.1;
      background: linear-gradient(90deg, #e8e0ff, #c8b6ff, #9fd8ff, #c8b6ff, #e8e0ff);
      background-size: 200% auto;
      -webkit-background-clip: text; background-clip: text;
      color: transparent;
      animation: shine 6s linear infinite;
      text-shadow: 0 0 40px rgba(150,120,255,.35);
    }
    @keyframes shine { to { background-position: 200% center; } }
    .hero__sub {
      font-size: clamp(.95rem, 1.6vw, 1.15rem);
      line-height: 1.7; max-width: 720px; margin: 1.25rem auto 2rem;
      color: rgba(210,200,255,.78);
    }
    .hero__cta { display: flex; gap: .8rem; justify-content: center; flex-wrap: wrap; }
    .btn-primary, .btn-ghost {
      padding: .85rem 2rem; border-radius: 999px;
      font-size: .8rem; letter-spacing: .18em; text-transform: uppercase;
      text-decoration: none; cursor: pointer; font-family: inherit;
      transition: all .25s ease;
    }
    .btn-primary {
      background: linear-gradient(90deg, rgba(150,120,255,.55), rgba(120,160,255,.55));
      border: 1px solid #b09aff; color: #fff;
      box-shadow: 0 0 25px rgba(150,120,255,.4);
    }
    .btn-primary:hover {
      box-shadow: 0 0 40px rgba(150,120,255,.8);
      transform: translateY(-2px);
    }
    .btn-ghost {
      background: rgba(150,120,255,.08); border: 1px solid rgba(150,120,255,.35);
      color: #d8ccff;
    }
    .btn-ghost:hover {
      background: rgba(150,120,255,.2); border-color: #b09aff;
      transform: translateY(-2px);
    }

    /* SECTION TITLE */
    .section { padding: 3rem 0; }
    .section__head { text-align: center; margin-bottom: 2rem; }
    .section__eyebrow {
      font-size: .7rem; letter-spacing: .3em; text-transform: uppercase;
      color: rgba(150,120,255,.75); margin-bottom: .5rem;
    }
    .section__title {
      font-size: clamp(1.4rem, 3vw, 2rem);
      font-weight: 700; color: #e8e0ff;
      text-shadow: 0 0 20px rgba(150,120,255,.4);
    }
    .section__desc {
      margin-top: .6rem; font-size: .95rem;
      color: rgba(210,200,255,.7);
    }

    /* ===================== CAROUSEL ===================== */
    .carousel {
      position: relative;
      border-radius: 22px;
      overflow: hidden;
      border: 1px solid rgba(150,120,255,.35);
      background: linear-gradient(160deg, rgba(20,15,45,.92), rgba(8,8,25,.97));
      box-shadow:
        0 0 0 1px rgba(150,120,255,.1),
        0 0 50px rgba(120,80,255,.3),
        inset 0 1px 0 rgba(255,255,255,.06);
    }
    .carousel__viewport {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 9;
      overflow: hidden;
    }
    .carousel__track {
      display: flex;
      width: 100%; height: 100%;
      transition: transform .6s cubic-bezier(.65,.05,.36,1);
      will-change: transform;
    }
    .carousel__slide {
      flex: 0 0 100%;
      position: relative;
      display: flex; align-items: center; justify-content: center;
      padding: 2rem;
      text-align: center;
    }
    .carousel__slide__bg {
      position: absolute; inset: 0; z-index: 0;
      opacity: .55;
    }
    .carousel__slide__content {
      position: relative; z-index: 1;
      max-width: 620px;
    }
    .carousel__slide__tag {
      display: inline-block; padding: .3rem .8rem;
      font-size: .68rem; letter-spacing: .2em; text-transform: uppercase;
      color: #c8b6ff; background: rgba(150,120,255,.15);
      border: 1px solid rgba(150,120,255,.4);
      border-radius: 999px; margin-bottom: .9rem;
    }
    .carousel__slide__title {
      font-size: clamp(1.5rem, 3.5vw, 2.4rem);
      font-weight: 700; color: #fff;
      margin-bottom: .6rem;
      text-shadow: 0 0 25px rgba(150,120,255,.6);
    }
    .carousel__slide__desc {
      font-size: .95rem; line-height: 1.7;
      color: rgba(230,220,255,.82);
    }

    .carousel__btn {
      position: absolute; top: 50%; transform: translateY(-50%);
      width: 44px; height: 44px; border-radius: 50%;
      background: rgba(10,10,30,.75);
      border: 1px solid rgba(150,120,255,.45);
      color: #c8b6ff; font-size: 1.2rem; cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      transition: all .2s ease; z-index: 5;
      backdrop-filter: blur(6px);
    }
    .carousel__btn:hover {
      background: rgba(150,120,255,.3);
      border-color: #b09aff;
      box-shadow: 0 0 20px rgba(150,120,255,.6);
    }
    .carousel__btn--prev { left: 1rem; }
    .carousel__btn--next { right: 1rem; }

    .carousel__dots {
      display: flex; gap: .5rem; justify-content: center;
      padding: 1rem 0; position: relative; z-index: 5;
    }
    .carousel__dot {
      width: 9px; height: 9px; border-radius: 50%;
      background: rgba(150,120,255,.35);
      border: none; cursor: pointer; padding: 0;
      transition: all .2s ease;
    }
    .carousel__dot.active {
      background: #c8b6ff;
      box-shadow: 0 0 12px #c8b6ff;
      width: 26px; border-radius: 999px;
    }

    /* ===================== SERVICES GRID ===================== */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.2rem;
    }
    .card {
      position: relative;
      padding: 1.6rem 1.4rem;
      background: linear-gradient(160deg, rgba(20,15,45,.9), rgba(8,8,25,.95));
      border: 1px solid rgba(150,120,255,.25);
      border-radius: 16px;
      transition: all .3s ease;
      overflow: hidden;
    }
    .card::before {
      content: ''; position: absolute; top: 0; left: 10%; right: 10%; height: 1px;
      background: linear-gradient(90deg, transparent, #b09aff, transparent);
      opacity: 0; transition: opacity .3s ease;
    }
    .card:hover {
      transform: translateY(-4px);
      border-color: rgba(150,120,255,.6);
      box-shadow: 0 0 35px rgba(120,80,255,.35);
    }
    .card:hover::before { opacity: 1; }
    .card__icon {
      width: 46px; height: 46px; margin-bottom: 1rem;
      display: flex; align-items: center; justify-content: center;
      border-radius: 12px;
      background: radial-gradient(circle, rgba(150,120,255,.3), transparent 70%);
      border: 1px solid rgba(150,120,255,.4);
      box-shadow: 0 0 20px rgba(120,80,255,.4);
    }
    .card__icon svg { width: 22px; height: 22px; stroke: #c8b6ff; fill: none; stroke-width: 1.5; }
    .card__title {
      font-size: 1rem; font-weight: 700; color: #e8e0ff;
      margin-bottom: .5rem; letter-spacing: .02em;
    }
    .card__desc {
      font-size: .86rem; line-height: 1.6; color: rgba(210,200,255,.72);
    }

    /* ===================== TEAM ===================== */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.2rem;
    }
    .team-card {
      text-align: center; padding: 1.6rem 1rem;
      background: linear-gradient(160deg, rgba(20,15,45,.9), rgba(8,8,25,.95));
      border: 1px solid rgba(150,120,255,.25);
      border-radius: 16px;
      transition: all .3s ease;
    }
    .team-card:hover {
      transform: translateY(-4px);
      border-color: rgba(150,120,255,.6);
      box-shadow: 0 0 35px rgba(120,80,255,.35);
    }
    .team-card__avatar {
      width: 80px; height: 80px; margin: 0 auto 1rem;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(150,120,255,.5), rgba(80,60,200,.3));
      border: 2px solid rgba(150,120,255,.5);
      box-shadow: 0 0 25px rgba(120,80,255,.5);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.8rem; font-weight: 700; color: #fff;
    }
    .team-card__name { font-size: .95rem; font-weight: 700; color: #e8e0ff; }
    .team-card__role {
      font-size: .72rem; letter-spacing: .18em; text-transform: uppercase;
      color: rgba(150,120,255,.8); margin-top: .25rem;
    }

    /* ===================== CONTACT CTA ===================== */
    .cta-box {
      text-align: center;
      padding: 3rem 2rem;
      background: linear-gradient(160deg, rgba(20,15,45,.92), rgba(8,8,25,.97));
      border: 1px solid rgba(150,120,255,.35);
      border-radius: 22px;
      box-shadow: 0 0 50px rgba(120,80,255,.25);
    }
    .cta-box h2 {
      font-size: clamp(1.4rem, 3vw, 2rem);
      color: #e8e0ff; margin-bottom: .8rem;
      text-shadow: 0 0 20px rgba(150,120,255,.5);
    }
    .cta-box p {
      font-size: .95rem; color: rgba(210,200,255,.75);
      max-width: 560px; margin: 0 auto 1.5rem; line-height: 1.7;
    }

    /* FOOTER */
    .footer {
      text-align: center; padding: 2rem 0 1rem;
      font-size: .75rem; letter-spacing: .1em;
      color: rgba(180,160,255,.45);
    }

    /* RESPONSIVE */
    @media (max-width: 640px) {
      .page { padding: 6rem 1.2rem 3rem; }
      .nav { top: auto; bottom: 1rem; right: 50%; transform: translateX(50%); }
      .company-logo { top: .9rem; left: .9rem; padding: .4rem .8rem .4rem .4rem; gap: .55rem; }
      #logo-canvas { width: 42px; height: 42px; }
      .company-logo__name { font-size: .72rem; }
      .company-logo__tag { font-size: .52rem; }
      .carousel__btn { width: 36px; height: 36px; font-size: 1rem; }
    }
  </style>
</head>
<body>

  <div class="space-bg"></div>
  <canvas id="star-canvas"></canvas>
  <canvas id="polygon-canvas"></canvas>

  <!-- LOGO (clickable → back to index) -->
    <a class="company-logo" href="index.php" title="Back to Galaxy" aria-label="Back to Galaxy">
        <canvas id="logo-canvas" width="600" height="300"></canvas>
    </a>

  <!-- NAV -->
  <nav class="nav">
    <a href="#home">Home</a>
    <a href="#services">Services</a>
    <a href="#team">Team</a>
    <a href="#contact">Contact</a>
  </nav>

  <main class="page">

    <!-- ===================== HERO ===================== -->
    <section class="hero" id="home">
      <div class="hero__eyebrow">✦ Good Source Key ✦</div>
      <h1 class="hero__title">We Build Digital<br>Experiences That Shine</h1>
      <p class="hero__sub">
        A creative technology studio crafting modern web apps, design systems,
        and interactive experiences — inspired by the geometry of the cosmos.
      </p>
      <div class="hero__cta">
        <a href="#services" class="btn-primary">Explore Services</a>
        <a href="#contact" class="btn-ghost">Get in Touch</a>
      </div>
    </section>

    <!-- ===================== CAROUSEL ===================== -->
    <section class="section" id="work">
      <div class="section__head">
        <div class="section__eyebrow">Featured Work</div>
        <h2 class="section__title">Projects That Orbit Around Ideas</h2>
        <p class="section__desc">Swipe or use the arrows to explore our latest creations.</p>
      </div>

      <div class="carousel" id="carousel">
        <div class="carousel__viewport">
          <div class="carousel__track" id="carouselTrack">

            <!-- Slide 1 -->
            <div class="carousel__slide">
              <div class="carousel__slide__bg" style="background:
                radial-gradient(circle at 30% 40%, rgba(150,120,255,.35), transparent 55%),
                radial-gradient(circle at 70% 60%, rgba(120,160,255,.3), transparent 55%);"></div>
              <div class="carousel__slide__content">
                <span class="carousel__slide__tag">Web App</span>
                <h3 class="carousel__slide__title">Nebula Dashboard</h3>
                <p class="carousel__slide__desc">
                  Real-time analytics platform with glowing data visualizations,
                  dark-mode-first design, and sub-second interactions.
                </p>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel__slide">
              <div class="carousel__slide__bg" style="background:
                radial-gradient(circle at 50% 50%, rgba(200,130,255,.35), transparent 55%),
                radial-gradient(circle at 20% 80%, rgba(255,150,220,.25), transparent 55%);"></div>
              <div class="carousel__slide__content">
                <span class="carousel__slide__tag">Design System</span>
                <h3 class="carousel__slide__title">Polygon UI Kit</h3>
                <p class="carousel__slide__desc">
                  A complete geometric design system with 120+ components,
                  tokens, and documentation — built for scale.
                </p>
              </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel__slide">
              <div class="carousel__slide__bg" style="background:
                radial-gradient(circle at 40% 30%, rgba(130,200,255,.35), transparent 55%),
                radial-gradient(circle at 70% 70%, rgba(150,120,255,.3), transparent 55%);"></div>
              <div class="carousel__slide__content">
                <span class="carousel__slide__tag">Mobile</span>
                <h3 class="carousel__slide__title">Orbit Mobile</h3>
                <p class="carousel__slide__desc">
                  Cross-platform mobile app with physics-based animations
                  and offline-first architecture.
                </p>
              </div>
            </div>

            <!-- Slide 4 -->
            <div class="carousel__slide">
              <div class="carousel__slide__bg" style="background:
                radial-gradient(circle at 60% 40%, rgba(255,150,220,.3), transparent 55%),
                radial-gradient(circle at 30% 70%, rgba(150,120,255,.35), transparent 55%);"></div>
              <div class="carousel__slide__content">
                <span class="carousel__slide__tag">Branding</span>
                <h3 class="carousel__slide__title">Aether Identity</h3>
                <p class="carousel__slide__desc">
                  Full brand identity — logo, typography, motion guidelines,
                  and a living style guide.
                </p>
              </div>
            </div>

          </div>
        </div>

        <button class="carousel__btn carousel__btn--prev" id="carouselPrev" aria-label="Previous slide">‹</button>
        <button class="carousel__btn carousel__btn--next" id="carouselNext" aria-label="Next slide">›</button>

        <div class="carousel__dots" id="carouselDots"></div>
      </div>
    </section>

    <!-- ===================== SERVICES ===================== -->
    <section class="section" id="services">
      <div class="section__head">
        <div class="section__eyebrow">What We Do</div>
        <h2 class="section__title">Services</h2>
      </div>
      <div class="grid">
        <div class="card">
          <div class="card__icon">
            <svg viewBox="0 0 24 24"><polygon points="12 2 22 8.5 18 21 6 21 2 8.5"/></svg>
          </div>
          <div class="card__title">Web Development</div>
          <div class="card__desc">Modern, fast, and accessible web apps built with the latest standards.</div>
        </div>
        <div class="card">
          <div class="card__icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/></svg>
          </div>
          <div class="card__title">UI/UX Design</div>
          <div class="card__desc">Human-centered interfaces with obsessive attention to detail.</div>
        </div>
        <div class="card">
          <div class="card__icon">
            <svg viewBox="0 0 24 24"><path d="M4 20V8l8-5 8 5v12"/><path d="M4 20h16"/></svg>
          </div>
          <div class="card__title">Brand Identity</div>
          <div class="card__desc">Logos, systems, and guidelines that make brands unforgettable.</div>
        </div>
        <div class="card">
          <div class="card__icon">
            <svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8"/><circle cx="19" cy="7" r="2"/></svg>
          </div>
          <div class="card__title">Motion &amp; Interaction</div>
          <div class="card__desc">Physics-based animations that make products feel alive.</div>
        </div>
      </div>
    </section>

    <!-- ===================== TEAM ===================== -->
    <section class="section" id="team">
      <div class="section__head">
        <div class="section__eyebrow">The Crew</div>
        <h2 class="section__title">Meet the Team</h2>
      </div>
      <div class="team-grid">
        <div class="team-card">
          <div class="team-card__avatar">A</div>
          <div class="team-card__name">Alex Rivera</div>
          <div class="team-card__role">Founder / CEO</div>
        </div>
        <div class="team-card">
          <div class="team-card__avatar">M</div>
          <div class="team-card__name">Mika Santos</div>
          <div class="team-card__role">Lead Designer</div>
        </div>
        <div class="team-card">
          <div class="team-card__avatar">J</div>
          <div class="team-card__name">James Cruz</div>
          <div class="team-card__role">Full-Stack Dev</div>
        </div>
        <div class="team-card">
          <div class="team-card__avatar">S</div>
          <div class="team-card__name">Sofia Reyes</div>
          <div class="team-card__role">Motion Designer</div>
        </div>
      </div>
    </section>

    <!-- ===================== CONTACT CTA ===================== -->
    <section class="section" id="contact">
      <div class="cta-box">
        <h2>Ready to Build Something Stellar?</h2>
        <p>Let's turn your idea into a digital experience that orbits around your users.</p>
        <a href="index.php" class="btn-primary">← Back to Galaxy</a>
      </div>
    </section>

    <div class="footer">© <?= date('Y') ?> Good Source Key — All rights reserved.</div>
  </main>

  <script>
    

    // ===================== STARFIELD =====================
    const starCanvas = document.getElementById('star-canvas');
    const starCtx = starCanvas.getContext('2d');
    let stars = [];
    function resizeStars() {
      starCanvas.width = window.innerWidth;
      starCanvas.height = window.innerHeight;
      stars = [];
      const count = Math.floor((starCanvas.width * starCanvas.height) / 3500);
      for (let i = 0; i < count; i++) {
        stars.push({
          x: Math.random() * starCanvas.width,
          y: Math.random() * starCanvas.height,
          r: Math.random() * 1.4 + 0.3,
          baseAlpha: Math.random() * 0.6 + 0.2,
          twinkle: Math.random() * Math.PI * 2,
          twinkleSpeed: Math.random() * 0.03 + 0.01,
          color: Math.random() > 0.85 ? '#c8b6ff' : (Math.random() > 0.7 ? '#a0d0ff' : '#ffffff')
        });
      }
    }
    function drawStars() {
      starCtx.clearRect(0, 0, starCanvas.width, starCanvas.height);
      for (const s of stars) {
        s.twinkle += s.twinkleSpeed;
        const alpha = s.baseAlpha * (0.6 + Math.sin(s.twinkle) * 0.4);
        starCtx.beginPath();
        starCtx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
        starCtx.fillStyle = s.color;
        starCtx.globalAlpha = alpha;
        starCtx.fill();
      }
      starCtx.globalAlpha = 1;
      requestAnimationFrame(drawStars);
    }
    resizeStars(); drawStars();

    // ===================== BACKGROUND POLYGONS (subtle) =====================
    const polyCanvas = document.getElementById('polygon-canvas');
    const polyCtx = polyCanvas.getContext('2d');
    let W, H; const shapes = [];
    const galaxyColors = [
      { r: 150, g: 120, b: 255 }, { r: 120, g: 160, b: 255 },
      { r: 200, g: 130, b: 255 }, { r: 130, g: 200, b: 255 },
      { r: 255, g: 150, b: 220 }, { r: 180, g: 180, b: 255 }
    ];
    function randomRange(a, b) { return Math.random() * (b - a) + a; }
    function buildShapes() {
      shapes.length = 0;
      const count = Math.max(6, Math.floor((W * H) / 60000));
      for (let i = 0; i < count; i++) {
        const c = galaxyColors[Math.floor(Math.random() * galaxyColors.length)];
        shapes.push({
          x: randomRange(0, W), y: randomRange(0, H),
          radius: randomRange(30, 80),
          sides: Math.floor(randomRange(3, 7)),
          rotation: randomRange(0, Math.PI * 2),
          rotSpeed: randomRange(-0.003, 0.003),
          vx: randomRange(-0.08, 0.08), vy: randomRange(-0.08, 0.08),
          color: c, pulse: randomRange(0, Math.PI * 2)
        });
      }
    }
    function resizePoly() {
      W = polyCanvas.width = window.innerWidth;
      H = polyCanvas.height = window.innerHeight;
      buildShapes();
    }
    function drawPoly(ctx, x, y, r, sides, rot) {
      ctx.beginPath();
      for (let i = 0; i < sides; i++) {
        const a = rot + (i * Math.PI * 2) / sides;
        const px = x + Math.cos(a) * r, py = y + Math.sin(a) * r;
        i === 0 ? ctx.moveTo(px, py) : ctx.lineTo(px, py);
      }
      ctx.closePath();
    }
    function animatePoly() {
      polyCtx.clearRect(0, 0, W, H);
      for (const s of shapes) {
        s.x += s.vx; s.y += s.vy; s.rotation += s.rotSpeed; s.pulse += 0.02;
        if (s.x < -100) s.x = W + 100; if (s.x > W + 100) s.x = -100;
        if (s.y < -100) s.y = H + 100; if (s.y > H + 100) s.y = -100;
        const a = 0.15 + Math.sin(s.pulse) * 0.08;
        polyCtx.save();
        polyCtx.translate(s.x, s.y);
        polyCtx.rotate(s.rotation);
        drawPoly(polyCtx, 0, 0, s.radius, s.sides, 0);
        polyCtx.strokeStyle = `rgba(${s.color.r},${s.color.g},${s.color.b},${a})`;
        polyCtx.lineWidth = 1;
        polyCtx.stroke();
        polyCtx.restore();
      }
      requestAnimationFrame(animatePoly);
    }
    resizePoly(); animatePoly();

    // ===================== CAROUSEL =====================
    const track    = document.getElementById('carouselTrack');
    const slides   = track.querySelectorAll('.carousel__slide');
    const dotsWrap = document.getElementById('carouselDots');
    const prevBtn  = document.getElementById('carouselPrev');
    const nextBtn  = document.getElementById('carouselNext');

    let current = 0;
    const total = slides.length;
    let autoplayTimer = null;
    const AUTOPLAY_MS = 5000;

    // Build dots
    slides.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.className = 'carousel__dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      dot.addEventListener('click', () => goTo(i, true));
      dotsWrap.appendChild(dot);
    });
    const dots = dotsWrap.querySelectorAll('.carousel__dot');

    function goTo(i, userAction = false) {
      current = (i + total) % total;
      track.style.transform = `translateX(-${current * 100}%)`;
      dots.forEach((d, idx) => d.classList.toggle('active', idx === current));
      if (userAction) restartAutoplay();
    }
    function next() { goTo(current + 1, true); }
    function prev() { goTo(current - 1, true); }

    prevBtn.addEventListener('click', prev);
    nextBtn.addEventListener('click', next);

    // Keyboard support
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft')  prev();
      if (e.key === 'ArrowRight') next();
    });

    // Touch / swipe
    let touchStartX = 0, touchEndX = 0;
    track.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    track.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      const diff = touchStartX - touchEndX;
      if (Math.abs(diff) > 50) {
        diff > 0 ? next() : prev();
      }
    }, { passive: true });

    // Autoplay
    function startAutoplay() {
      stopAutoplay();
      autoplayTimer = setInterval(() => {
        goTo(current + 1, false);
      }, AUTOPLAY_MS);
    }
    function stopAutoplay() {
      if (autoplayTimer) { clearInterval(autoplayTimer); autoplayTimer = null; }
    }
    function restartAutoplay() { startAutoplay(); }

    // Pause on hover
    const carousel = document.getElementById('carousel');
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);

    startAutoplay();

    // ===================== RESIZE =====================
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        resizeStars();
        resizePoly();
      }, 200);
    });
  </script>
  <script src="logo.js"></script>
</body>
</html>