<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title>Good Source Key — Portfolio</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      width: 100%; min-height: 100vh;
      background: #050402;
      font-family: system-ui, -apple-system, sans-serif;
      color: #FFF6C9;
      overflow-x: hidden;
    }

    :root {
      --gold-bright: #FFF6C9;
      --gold-light:  #FFE27A;
      --gold-main:   #F5C542;
      --gold-mid:    #D4A017;
      --gold-deep:   #A67C0A;
      --line: rgba(245,197,66,.18);
      --muted: rgba(255,240,200,.72);
      --ease: cubic-bezier(.22,1,.36,1);
    }

    /* ===================== BACKGROUND ===================== */
    .space-bg { position: fixed; inset: 0; z-index: 0; overflow: hidden; background: #050402; }
    .aurora { position: absolute; border-radius: 50%; filter: blur(90px); opacity: .34; will-change: transform; }
    .aurora--1 { width: 60vmax; height: 60vmax; left: -20vmax; top: -25vmax; background: radial-gradient(circle, #a67c0a, transparent 65%); animation: drift 22s ease-in-out infinite alternate; }
    .aurora--2 { width: 50vmax; height: 50vmax; right: -18vmax; top: 20vh; background: radial-gradient(circle, #7a4d08, transparent 65%); animation: drift 28s ease-in-out -8s infinite alternate-reverse; }
    .aurora--3 { width: 45vmax; height: 45vmax; left: 25vw; bottom: -28vmax; background: radial-gradient(circle, #d4a017, transparent 65%); animation: drift 34s ease-in-out -4s infinite alternate; }
    @keyframes drift { to { transform: translate(10vw, 8vh) scale(1.2); } }
    .grid-floor {
      position: absolute; left: -50%; right: -50%; bottom: 0; height: 45vh;
      background-image:
        linear-gradient(rgba(245,197,66,.16) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,197,66,.16) 1px, transparent 1px);
      background-size: 60px 60px;
      transform: perspective(420px) rotateX(62deg); transform-origin: bottom;
      -webkit-mask-image: linear-gradient(transparent, #000 80%); mask-image: linear-gradient(transparent, #000 80%);
      animation: floor 4s linear infinite; opacity: .45;
    }
    @keyframes floor { to { background-position: 0 60px, 0 0; } }
    #star-canvas    { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; }
    #polygon-canvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 2; pointer-events: none; opacity: .6; }
    .cursor-glow {
      position: fixed; left: 0; top: 0; width: 460px; height: 460px; margin: -230px 0 0 -230px;
      border-radius: 50%; pointer-events: none; z-index: 3; opacity: 0;
      background: radial-gradient(circle, rgba(245,197,66,.11), transparent 65%);
      transition: opacity .4s;
    }

    .progress { position: fixed; top: 0; left: 0; height: 3px; width: 100%; z-index: 30; transform-origin: left; transform: scaleX(0); background: linear-gradient(90deg, var(--gold-deep), var(--gold-light), var(--gold-bright)); }

    /* ===================== GOLD LOGO (hindi binago) ===================== */
    .company-logo {
      position: fixed; top: 1.25rem; left: 1.25rem; z-index: 20;
      display: block;
      background: none; border: 0; box-shadow: none; border-radius: 0;
      padding: 0; margin: 0;
      text-decoration: none; cursor: pointer; user-select: none;
      -webkit-backdrop-filter: none; backdrop-filter: none; filter: none;
      transition: transform .25s ease;
      outline: none;
    }
    .company-logo:hover  { transform: scale(1.04); }
    .company-logo:active { transform: scale(.99); }
    .company-logo:focus  { outline: none; }

    #logo-canvas {
      width: auto; height: 48px; display: block;
      background: transparent; border: 0; box-shadow: none;
      -webkit-backdrop-filter: none; backdrop-filter: none; filter: none;
    }

    /* ===================== NAV ===================== */
    .nav {
      position: fixed; top: 1.4rem; right: 1.5rem; z-index: 20;
      display: flex; gap: .15rem; padding: .3rem;
      background: rgba(20,15,5,.6);
      border: 1px solid rgba(245,197,66,.25); border-radius: 999px;
      -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
    }
    .nav__pill { position: absolute; top: .3rem; bottom: .3rem; left: 0; width: 0; border-radius: 999px; background: linear-gradient(120deg, var(--gold-light), var(--gold-mid)); transition: transform .45s var(--ease), width .45s var(--ease); }
    .nav a {
      position: relative; padding: .55rem 1rem; border-radius: 999px;
      font-size: .7rem; letter-spacing: .14em; text-transform: uppercase;
      color: var(--gold-light); text-decoration: none; transition: color .3s;
    }
    .nav a:hover { color: #fff; }
    .nav a.active { color: #1a1204; font-weight: 700; }
    a:focus-visible, button:focus-visible { outline: 2px solid var(--gold-light); outline-offset: 3px; }

    /* ===================== CONTENT ===================== */
    .page { overflow-x: clip; position: relative; z-index: 5; width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 2rem 3rem; }
    section[id] { scroll-margin-top: 5.5rem; }

    /* HERO */
    .hero { min-height: 100vh; min-height: 100svh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 6rem 0 4rem; position: relative; }
    .hero__eyebrow {
      font-size: .7rem; letter-spacing: .35em; text-transform: uppercase; color: var(--gold-light);
      padding: .5rem 1.1rem; border: 1px solid rgba(245,197,66,.3); border-radius: 999px;
      background: rgba(245,197,66,.07); margin-bottom: 1.6rem; animation: rise .9s var(--ease) both;
    }
    .hero__title { font-size: clamp(2.3rem, 7vw, 5rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.05; }
    .hero__title span {
      display: block; padding-bottom: .08em;
      background: linear-gradient(90deg, #FFF6C9, #FFE27A, #D4A017, #FFE27A, #FFF6C9);
      background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent;
      animation: shine 6s linear infinite, rise 1s var(--ease) both;
    }
    .hero__title span + span { animation-delay: 0s, .15s; }
    @keyframes shine { to { background-position: 200% center; } }
    @keyframes rise { from { opacity: 0; translate: 0 36px; } to { opacity: 1; translate: 0 0; } }
    .hero__sub { font-size: clamp(.95rem, 1.6vw, 1.15rem); line-height: 1.75; max-width: 680px; margin: 1.4rem auto 2.2rem; color: var(--muted); animation: rise 1s var(--ease) .3s both; }
    .hero__cta { display: flex; gap: .8rem; justify-content: center; flex-wrap: wrap; animation: rise 1s var(--ease) .45s both; }
    .btn-primary, .btn-ghost {
      position: relative; overflow: hidden; display: inline-block;
      padding: .95rem 2rem; border-radius: 999px; font-size: .76rem; font-weight: 700;
      letter-spacing: .18em; text-transform: uppercase; text-decoration: none;
      transition: transform .3s var(--ease), box-shadow .3s, background .3s;
    }
    .btn-primary { background: linear-gradient(100deg, var(--gold-light), var(--gold-main), var(--gold-mid)); color: #1a1204; }
    .btn-primary::after { content: ''; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%; transform: skewX(-20deg); background: linear-gradient(90deg, transparent, rgba(255,255,255,.75), transparent); transition: left .6s var(--ease); }
    .btn-primary:hover::after { left: 130%; }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(245,197,66,.35); }
    .btn-ghost { border: 1px solid rgba(245,197,66,.4); color: var(--gold-bright); background: rgba(245,197,66,.06); }
    .btn-ghost:hover { background: rgba(245,197,66,.18); transform: translateY(-3px); }
    .scroll-cue { position: absolute; bottom: 2rem; left: 50%; width: 22px; height: 36px; margin-left: -11px; border: 1px solid rgba(245,197,66,.45); border-radius: 999px; }
    .scroll-cue::after { content: ''; position: absolute; left: 50%; top: 7px; width: 3px; height: 7px; margin-left: -1.5px; border-radius: 3px; background: var(--gold-light); animation: cue 1.8s ease-in-out infinite; }
    @keyframes cue { 0% { opacity: 0; translate: 0 0; } 40% { opacity: 1; } 100% { opacity: 0; translate: 0 13px; } }

    /* MARQUEE */
    .marquee { overflow: hidden; border-block: 1px solid var(--line); padding: 1rem 0; -webkit-mask-image: linear-gradient(90deg, transparent, #000 15%, #000 85%, transparent); mask-image: linear-gradient(90deg, transparent, #000 15%, #000 85%, transparent); }
    .marquee__track { display: flex; width: max-content; animation: marquee 30s linear infinite; }
    .marquee__track span { padding-right: 2rem; white-space: nowrap; font-size: .78rem; letter-spacing: .28em; text-transform: uppercase; color: rgba(245,197,66,.7); }
    @keyframes marquee { to { transform: translateX(-50%); } }

    /* SECTION TITLE */
    .section { padding: 5.5rem 0 1rem; }
    .section__head { text-align: center; margin-bottom: 2.5rem; }
    .section__eyebrow { font-size: .7rem; letter-spacing: .32em; text-transform: uppercase; color: var(--gold-main); margin-bottom: .7rem; }
    .section__title { font-size: clamp(1.6rem, 4vw, 2.7rem); font-weight: 800; letter-spacing: -.01em; }
    .section__title::after { content: ''; display: block; width: 64px; height: 3px; margin: 1rem auto 0; border-radius: 3px; background: linear-gradient(90deg, transparent, var(--gold-light), transparent); }
    .section__desc { margin-top: .9rem; font-size: .95rem; color: var(--muted); }

    /* SCROLL REVEAL */
    .js .reveal { opacity: 0; }
    .js .reveal.in { opacity: 1; animation: rise .9s var(--ease) var(--delay, 0s) backwards; }

    /* ===================== 3D CAROUSEL ===================== */
    .carousel__viewport { position: relative; height: 470px; perspective: 1400px; touch-action: pan-y; cursor: grab; user-select: none; }
    .carousel__viewport:active { cursor: grabbing; }
    .carousel__slide {
      position: absolute; top: 0; left: 50%; width: min(720px, 76%); height: 100%; margin-left: calc(min(720px, 76%) / -2);
      display: grid; grid-template-rows: 1fr auto; overflow: hidden;
      border-radius: 24px; border: 1px solid rgba(245,197,66,.28);
      background: linear-gradient(165deg, #1c1507, #090702 75%);
      transition: transform .8s var(--ease), opacity .8s, filter .8s, box-shadow .8s;
    }
    .carousel__slide.is-active { box-shadow: 0 30px 70px rgba(0,0,0,.6), 0 0 40px rgba(212,160,23,.18); }
    .carousel__slide:not(.is-active) { filter: brightness(.45) saturate(.7); cursor: pointer; }
    .art { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 0; background: radial-gradient(circle at 30% 30%, rgba(245,197,66,.28), transparent 60%), radial-gradient(circle at 75% 80%, rgba(212,160,23,.22), transparent 60%); }
    .art svg { width: 100%; height: 100%; padding: 1.2rem; fill: none; stroke: var(--gold-light); stroke-width: 2; transition: transform .8s var(--ease); }
    .carousel__slide.is-active:hover .art svg { transform: scale(1.08); }
    .art .fill { fill: rgba(245,197,66,.22); }
    .carousel__slide.is-active .draw { stroke-dasharray: 1; animation: draw 1.6s var(--ease) both; }
    @keyframes draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
    .carousel__slide__content { padding: 1.4rem 1.8rem 1.7rem; border-top: 1px solid var(--line); }
    .carousel__slide__tag { display: inline-block; padding: .28rem .75rem; font-size: .64rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold-light); background: rgba(245,197,66,.13); border: 1px solid rgba(245,197,66,.35); border-radius: 999px; }
    .carousel__slide__title { font-size: clamp(1.35rem, 3vw, 2rem); margin: .65rem 0 .4rem; color: #fff; }
    .carousel__slide__desc { font-size: .92rem; line-height: 1.65; color: var(--muted); }

    .carousel__controls { display: flex; align-items: center; justify-content: center; gap: 1rem; padding-top: 1.6rem; }
    .carousel__btn { width: 46px; height: 46px; flex: none; border-radius: 50%; border: 1px solid rgba(245,197,66,.45); background: rgba(10,8,2,.7); color: var(--gold-light); font-size: 1.4rem; cursor: pointer; transition: background .25s, color .25s, transform .25s var(--ease); }
    .carousel__btn:hover { background: var(--gold-main); color: #1a1204; transform: scale(1.1); }
    .carousel__dots { display: flex; gap: .5rem; }
    .carousel__dot { position: relative; overflow: hidden; width: 10px; height: 10px; border: 0; border-radius: 999px; background: rgba(245,197,66,.3); cursor: pointer; transition: width .4s var(--ease); }
    .carousel__dot.active { width: 46px; }
    .carousel__dot.active::after { content: ''; position: absolute; inset: 0; background: var(--gold-light); transform-origin: left; animation: fill 5s linear both; }
    .carousel.paused .carousel__dot.active::after { animation-play-state: paused; }
    @keyframes fill { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    /* ===================== CARDS ===================== */
    .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; }
    .team-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; }
    .card, .team-card {
      --mx: 50%; --my: 50%; --rx: 0deg; --ry: 0deg;
      position: relative; isolation: isolate; border-radius: 20px; padding: 1.8rem 1.4rem;
      background: rgba(245,197,66,.16);
      transform: perspective(800px) rotateX(var(--rx)) rotateY(var(--ry));
      transition: transform .25s ease-out, box-shadow .35s;
    }
    /* loob ng card: 1px lang ang naiiwan para maging border */
    .card::after, .team-card::after { content: ''; position: absolute; inset: 1px; z-index: -1; border-radius: 19px; background: radial-gradient(280px circle at var(--mx) var(--my), rgba(245,197,66,.14), transparent 60%), linear-gradient(160deg, #171106, #090702); }
    /* gintong ilaw sa border na sumusunod sa mouse */
    .card::before, .team-card::before { content: ''; position: absolute; inset: 0; z-index: -2; border-radius: inherit; background: radial-gradient(220px circle at var(--mx) var(--my), var(--gold-light), transparent 65%); opacity: 0; transition: opacity .35s; }
    .card:hover, .team-card:hover { box-shadow: 0 22px 45px rgba(0,0,0,.5), 0 0 24px rgba(212,160,23,.14); }
    .card:hover::before, .team-card:hover::before { opacity: 1; }
    .card__icon { width: 52px; height: 52px; margin-bottom: 1.3rem; display: flex; align-items: center; justify-content: center; border-radius: 15px; border: 1px solid rgba(245,197,66,.3); background: rgba(245,197,66,.09); transition: background .35s, transform .5s var(--ease); }
    .card__icon svg { width: 24px; height: 24px; stroke: var(--gold-light); fill: none; stroke-width: 1.5; transition: stroke .35s; }
    .card:hover .card__icon { background: linear-gradient(135deg, var(--gold-light), var(--gold-mid)); transform: rotate(-8deg) scale(1.1); }
    .card:hover .card__icon svg { stroke: #1a1204; }
    .card__num { position: absolute; top: 1.2rem; right: 1.3rem; font-size: 2rem; font-weight: 800; color: transparent; -webkit-text-stroke: 1px rgba(245,197,66,.3); }
    .card__title { font-size: 1.05rem; font-weight: 700; margin-bottom: .55rem; }
    .card__desc { font-size: .87rem; line-height: 1.65; color: var(--muted); }

    .team-card { text-align: center; }
    .team-card__avatar { position: relative; width: 92px; height: 92px; margin: 0 auto 1.1rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 1.9rem; font-weight: 800; color: #fff; }
    .team-card__avatar::before { content: ''; position: absolute; inset: 0; border-radius: 50%; padding: 2px; background: conic-gradient(var(--gold-light), transparent 35%, var(--gold-mid) 60%, transparent 85%, var(--gold-light)); -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; animation: spin 6s linear infinite; }
    .team-card__avatar::after { content: ''; position: absolute; inset: 7px; z-index: -1; border-radius: 50%; background: radial-gradient(circle, rgba(245,197,66,.35), rgba(166,124,10,.15)); transition: inset .35s var(--ease); }
    .team-card:hover .team-card__avatar::before { animation-duration: 1.6s; }
    .team-card:hover .team-card__avatar::after { inset: 4px; }
    @keyframes spin { to { rotate: 360deg; } }
    .team-card__name { font-weight: 700; }
    .team-card__role { font-size: .68rem; letter-spacing: .18em; text-transform: uppercase; color: var(--gold-main); margin-top: .35rem; }

    /* ===================== CONTACT CTA ===================== */
    .cta-box { position: relative; overflow: hidden; text-align: center; padding: 4.5rem 2rem; border-radius: 28px; border: 1px solid rgba(245,197,66,.3); background: radial-gradient(ellipse at 50% 120%, rgba(245,197,66,.22), transparent 65%), linear-gradient(160deg, #171106, #080602); }
    .cta-box h2 { font-size: clamp(1.6rem, 4vw, 2.5rem); margin-bottom: .9rem; }
    .cta-box p { max-width: 540px; margin: 0 auto 2rem; line-height: 1.7; color: var(--muted); }
    .footer { text-align: center; padding: 3rem 0 1rem; font-size: .75rem; letter-spacing: .1em; color: rgba(255,240,200,.45); }

    /* ===================== RESPONSIVE ===================== */
    @media (max-width: 960px) {
      .grid, .team-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 720px) {
      .page { padding: 0 1.1rem calc(6rem + env(safe-area-inset-bottom)); }
      .company-logo { top: .8rem; left: .8rem; }
      #logo-canvas { height: 38px; }
      .nav { top: auto; right: .7rem; left: .7rem; bottom: calc(.7rem + env(safe-area-inset-bottom)); justify-content: space-between; }
      .nav a { padding: .7rem .45rem; font-size: .6rem; letter-spacing: .06em; }
      .carousel__viewport { height: 440px; }
      .carousel__slide { width: 86%; margin-left: -43%; }
      .carousel__slide__content { padding: 1.1rem 1.2rem 1.3rem; }
      .section { padding-top: 4rem; }
      .scroll-cue { display: none; }
    }
    @media (max-width: 480px) {
      .grid { grid-template-columns: 1fr; }
      .team-grid { gap: .8rem; }
      .team-card { padding: 1.4rem .6rem; }
      .carousel__btn { width: 40px; height: 40px; }
      .carousel__controls { gap: .7rem; }
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { animation: none !important; transition: none !important; }
      .js .reveal { opacity: 1; }
    }
  </style>
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>

  <div class="space-bg">
    <div class="aurora aurora--1"></div>
    <div class="aurora aurora--2"></div>
    <div class="aurora aurora--3"></div>
    <div class="grid-floor"></div>
  </div>
  <canvas id="star-canvas"></canvas>
  <canvas id="polygon-canvas"></canvas>
  <div class="cursor-glow" id="cursorGlow"></div>
  <div class="progress" id="progress"></div>

  <a class="company-logo" href="index.php" title="Back to Galaxy" aria-label="Back to Galaxy">
    <canvas id="logo-canvas" width="420" height="200"></canvas>
  </a>

  <nav class="nav" id="nav">
    <span class="nav__pill" id="navPill"></span>
    <a href="#home" class="active">Home</a>
    <a href="#work">Work</a>
    <a href="#services">Services</a>
    <a href="#team">Team</a>
    <a href="#contact">Contact</a>
  </nav>

  <main class="page">

    <section class="hero" id="home">
      <div class="hero__eyebrow">✦ Good Source Key ✦</div>
      <h1 class="hero__title"><span>We Build Digital</span><span>Experiences That Shine</span></h1>
      <p class="hero__sub">
        A creative technology studio crafting modern web apps, design systems,
        and interactive experiences — inspired by the geometry of the cosmos.
      </p>
      <div class="hero__cta">
        <a href="#services" class="btn-primary">Explore Services</a>
        <a href="#contact" class="btn-ghost">Get in Touch</a>
      </div>
      <div class="scroll-cue" aria-hidden="true"></div>
    </section>

    <div class="marquee" aria-hidden="true">
      <div class="marquee__track">
        <span>✦ Web Development ✦ UI/UX Design ✦ Brand Identity ✦ Motion &amp; Interaction</span>
        <span>✦ Web Development ✦ UI/UX Design ✦ Brand Identity ✦ Motion &amp; Interaction</span>
      </div>
    </div>

    <section class="section" id="work">
      <div class="section__head reveal">
        <div class="section__eyebrow">Featured Work</div>
        <h2 class="section__title">Projects That Orbit Around Ideas</h2>
        <p class="section__desc">Swipe, drag, or use the arrows to explore our latest creations.</p>
      </div>

      <div class="carousel reveal" id="carousel" aria-roledescription="carousel">
        <div class="carousel__viewport" id="carouselViewport">

          <article class="carousel__slide">
            <div class="art">
              <svg viewBox="0 0 400 220" aria-hidden="true">
                <rect x="30" y="20" width="340" height="180" rx="14" opacity=".45"/>
                <path class="draw" pathLength="1" d="M55 150 L105 118 L150 135 L205 75 L255 105 L345 50"/>
                <path class="fill" stroke="none" d="M60 180v-20h30v20zm48 0v-38h30v38zm48 0v-28h30v28zm48 0v-55h30v55zm48 0v-42h30v42zm48 0v-70h30v70z"/>
              </svg>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Web App</span>
              <h3 class="carousel__slide__title">Nebula Dashboard</h3>
              <p class="carousel__slide__desc">Real-time analytics platform with glowing data visualizations, dark-mode-first design, and sub-second interactions.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <svg viewBox="0 0 400 220" aria-hidden="true">
                <polygon class="draw" pathLength="1" points="200,15 290,65 290,155 200,205 110,155 110,65"/>
                <polygon class="fill" points="200,55 255,142 145,142"/>
                <path class="draw" pathLength="1" d="M200 15V55M290 155L255 142M110 155L145 142"/>
                <rect x="30" y="85" width="48" height="48" rx="10" opacity=".6"/>
                <circle cx="348" cy="110" r="26" opacity=".6"/>
              </svg>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Design System</span>
              <h3 class="carousel__slide__title">Polygon UI Kit</h3>
              <p class="carousel__slide__desc">A complete geometric design system with 120+ components, tokens, and documentation — built for scale.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <svg viewBox="0 0 400 220" aria-hidden="true">
                <rect class="draw" pathLength="1" x="150" y="12" width="100" height="196" rx="18"/>
                <rect class="fill" x="164" y="48" width="72" height="52" rx="8"/>
                <path d="M164 122h72M164 140h52M164 158h62M185 25h30"/>
                <ellipse class="draw" pathLength="1" cx="200" cy="110" rx="150" ry="48" transform="rotate(-14 200 110)" opacity=".6"/>
                <circle class="fill" cx="340" cy="70" r="9"/>
              </svg>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Mobile</span>
              <h3 class="carousel__slide__title">Orbit Mobile</h3>
              <p class="carousel__slide__desc">Cross-platform mobile app with physics-based animations and offline-first architecture.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <svg viewBox="0 0 400 220" aria-hidden="true">
                <circle class="draw" pathLength="1" cx="170" cy="110" r="78"/>
                <circle class="draw" pathLength="1" cx="230" cy="110" r="78"/>
                <path class="fill" d="M200 38 A78 78 0 0 1 200 182 A78 78 0 0 1 200 38Z"/>
                <path d="M40 110h40M320 110h40" opacity=".6"/>
              </svg>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Branding</span>
              <h3 class="carousel__slide__title">Aether Identity</h3>
              <p class="carousel__slide__desc">Full brand identity — logo, typography, motion guidelines, and a living style guide.</p>
            </div>
          </article>

        </div>

        <div class="carousel__controls">
          <button type="button" class="carousel__btn" id="carouselPrev" aria-label="Previous slide">‹</button>
          <div class="carousel__dots" id="carouselDots"></div>
          <button type="button" class="carousel__btn" id="carouselNext" aria-label="Next slide">›</button>
        </div>
      </div>
    </section>

    <section class="section" id="services">
      <div class="section__head reveal">
        <div class="section__eyebrow">What We Do</div>
        <h2 class="section__title">Services</h2>
      </div>
      <div class="grid">
        <div class="card reveal">
          <span class="card__num">01</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><polygon points="12 2 22 8.5 18 21 6 21 2 8.5"/></svg></div>
          <div class="card__title">Web Development</div>
          <div class="card__desc">Modern, fast, and accessible web apps built with the latest standards.</div>
        </div>
        <div class="card reveal" style="--delay:.1s">
          <span class="card__num">02</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/></svg></div>
          <div class="card__title">UI/UX Design</div>
          <div class="card__desc">Human-centered interfaces with obsessive attention to detail.</div>
        </div>
        <div class="card reveal" style="--delay:.2s">
          <span class="card__num">03</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><path d="M4 20V8l8-5 8 5v12"/><path d="M4 20h16"/></svg></div>
          <div class="card__title">Brand Identity</div>
          <div class="card__desc">Logos, systems, and guidelines that make brands unforgettable.</div>
        </div>
        <div class="card reveal" style="--delay:.3s">
          <span class="card__num">04</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8"/><circle cx="19" cy="7" r="2"/></svg></div>
          <div class="card__title">Motion &amp; Interaction</div>
          <div class="card__desc">Physics-based animations that make products feel alive.</div>
        </div>
      </div>
    </section>

    <section class="section" id="team">
      <div class="section__head reveal">
        <div class="section__eyebrow">The Crew</div>
        <h2 class="section__title">Meet the Team</h2>
      </div>
      <div class="team-grid">
        <div class="team-card reveal">
          <div class="team-card__avatar">R</div>
          <div class="team-card__name">Rey</div>
          <div class="team-card__role">CEO</div>
        </div>
        <div class="team-card reveal" style="--delay:.1s">
          <div class="team-card__avatar">N</div>
          <div class="team-card__name">Novie</div>
          <div class="team-card__role">Lead Designer / QA</div>
        </div>
        <div class="team-card reveal" style="--delay:.2s">
          <div class="team-card__avatar">G</div>
          <div class="team-card__name">Gerald</div>
          <div class="team-card__role">Full-Stack Dev / Motion Designer</div>
        </div>
        <div class="team-card reveal" style="--delay:.3s">
          <div class="team-card__avatar">S</div>
          <div class="team-card__name">Sofia</div>
          <div class="team-card__role">Designer</div>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="cta-box reveal">
        <h2>Ready to Build Something New?</h2>
        <p>Let's turn your idea into a digital experience that around your users.</p>
        <a href="index.php" class="btn-primary">← Back to Galaxy</a>
      </div>
    </section>

    <div class="footer">© <?= date('Y') ?> Good Source Key — All rights reserved.</div>
  </main>

  <script>
    // Iniwang global gaya ng dati, sakaling ginagamit ng logo.js
    const galaxyColors = [
      { r: 245, g: 197, b: 66 }, { r: 255, g: 226, b: 122 },
      { r: 212, g: 160, b: 23 }, { r: 255, g: 246, b: 201 },
      { r: 166, g: 124, b: 10 }, { r: 255, g: 200, b: 80 }
    ];
    function randomRange(a, b) { return Math.random() * (b - a) + a; }
    function drawPoly(ctx, x, y, r, sides, rot) {
      ctx.beginPath();
      for (let i = 0; i < sides; i++) {
        const a = rot + (i * Math.PI * 2) / sides;
        const px = x + Math.cos(a) * r, py = y + Math.sin(a) * r;
        i === 0 ? ctx.moveTo(px, py) : ctx.lineTo(px, py);
      }
      ctx.closePath();
    }

    (() => {
      const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

      // ===================== BACKGROUND: stars, shooting star, polygons =====================
      const starCanvas = document.getElementById('star-canvas');
      const polyCanvas = document.getElementById('polygon-canvas');
      const sctx = starCanvas.getContext('2d');
      const pctx = polyCanvas.getContext('2d');
      let W = 0, H = 0, stars = [], shapes = [], meteor = null;

      function build() {
        W = starCanvas.width = polyCanvas.width = window.innerWidth;
        H = starCanvas.height = polyCanvas.height = window.innerHeight;
        stars = Array.from({ length: Math.min(420, Math.floor(W * H / 4000)) }, () => ({
          x: Math.random() * W, y: Math.random() * H,
          r: randomRange(.3, 1.6), t: randomRange(0, 6.28), s: randomRange(.01, .04),
          c: Math.random() > .8 ? '#FFE27A' : '#ffffff'
        }));
        shapes = Array.from({ length: Math.max(5, Math.min(18, Math.floor(W * H / 80000))) }, () => ({
          x: randomRange(0, W), y: randomRange(0, H), radius: randomRange(18, 60),
          sides: Math.floor(randomRange(3, 7)), rot: randomRange(0, 6.28), spin: randomRange(-.004, .004),
          vx: randomRange(-.18, .18), vy: randomRange(-.18, .18),
          c: galaxyColors[Math.floor(Math.random() * galaxyColors.length)]
        }));
      }

      function frame() {
        const scroll = window.scrollY;
        sctx.clearRect(0, 0, W, H);
        for (const s of stars) {
          s.t += s.s;
          const y = ((s.y - scroll * s.r * .12) % H + H) % H; // parallax
          sctx.globalAlpha = .35 + Math.sin(s.t) * .3;
          sctx.fillStyle = s.c;
          sctx.beginPath(); sctx.arc(s.x, y, s.r, 0, Math.PI * 2); sctx.fill();
        }
        sctx.globalAlpha = 1;

        if (!meteor && Math.random() < .004) meteor = { x: randomRange(W * .3, W), y: randomRange(0, H * .4), life: 1 };
        if (meteor) {
          const g = sctx.createLinearGradient(meteor.x, meteor.y, meteor.x + 130, meteor.y - 65);
          g.addColorStop(0, `rgba(255,246,201,${meteor.life})`); g.addColorStop(1, 'rgba(255,246,201,0)');
          sctx.strokeStyle = g; sctx.lineWidth = 2;
          sctx.beginPath(); sctx.moveTo(meteor.x, meteor.y); sctx.lineTo(meteor.x + 130, meteor.y - 65); sctx.stroke();
          meteor.x -= 11; meteor.y += 5.5; meteor.life -= .018;
          if (meteor.life <= 0) meteor = null;
        }

        pctx.clearRect(0, 0, W, H);
        shapes.forEach((a, i) => {
          a.x += a.vx; a.y += a.vy; a.rot += a.spin;
          if (a.x < -80) a.x = W + 80; if (a.x > W + 80) a.x = -80;
          if (a.y < -80) a.y = H + 80; if (a.y > H + 80) a.y = -80;
          drawPoly(pctx, a.x, a.y, a.radius, a.sides, a.rot);
          pctx.strokeStyle = `rgba(${a.c.r},${a.c.g},${a.c.b},.2)`; pctx.lineWidth = 1; pctx.stroke();
          for (let j = i + 1; j < shapes.length; j++) { // constellation lines
            const b = shapes[j], d = Math.hypot(a.x - b.x, a.y - b.y);
            if (d < 230) {
              pctx.strokeStyle = `rgba(245,197,66,${(1 - d / 230) * .22})`;
              pctx.beginPath(); pctx.moveTo(a.x, a.y); pctx.lineTo(b.x, b.y); pctx.stroke();
            }
          }
        });
        if (!still) requestAnimationFrame(frame);
      }
      build(); frame();

      let resizeTimer, lastW = window.innerWidth;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          // huwag i-reset ang bituin kapag address bar lang ng phone ang gumalaw
          if (window.innerWidth !== lastW || Math.abs(window.innerHeight - H) > 150) {
            lastW = window.innerWidth; build(); if (still) frame();
          }
          movePill();
        }, 200);
      });

      // ===================== NAV + SCROLL PROGRESS =====================
      const links = [...document.querySelectorAll('.nav a')];
      const pill = document.getElementById('navPill');
      const sections = links.map(a => document.querySelector(a.getAttribute('href')));
      const progress = document.getElementById('progress');
      let active = links[0];

      function movePill() {
        pill.style.width = active.offsetWidth + 'px';
        pill.style.transform = `translateX(${active.offsetLeft}px)`;
      }
      function onScroll() {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
        let idx = 0;
        sections.forEach((s, i) => { if (s.getBoundingClientRect().top < window.innerHeight * .4) idx = i; });
        if (max > 0 && window.scrollY >= max - 4) idx = sections.length - 1;
        if (links[idx] !== active) {
          active.classList.remove('active');
          active = links[idx];
          active.classList.add('active');
          movePill();
        }
      }
      window.addEventListener('scroll', onScroll, { passive: true });
      movePill(); onScroll();
      window.addEventListener('load', movePill);

      // ===================== SCROLL REVEAL =====================
      const reveals = document.querySelectorAll('.reveal');
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => entries.forEach(e => {
          if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
        }), { threshold: .15 });
        reveals.forEach(el => io.observe(el));
      } else {
        reveals.forEach(el => el.classList.add('in'));
      }

      // ===================== CURSOR GLOW + CARD TILT =====================
      if (finePointer && !still) {
        const glow = document.getElementById('cursorGlow');
        window.addEventListener('pointermove', e => {
          glow.style.opacity = 1;
          glow.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
        }, { passive: true });

        document.querySelectorAll('.card, .team-card').forEach(card => {
          card.addEventListener('pointermove', e => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
            card.style.setProperty('--mx', x * 100 + '%');
            card.style.setProperty('--my', y * 100 + '%');
            card.style.setProperty('--rx', (.5 - y) * 10 + 'deg');
            card.style.setProperty('--ry', (x - .5) * 10 + 'deg');
          });
          card.addEventListener('pointerleave', () => {
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
          });
        });
      }

      // ===================== 3D CAROUSEL =====================
      const carousel = document.getElementById('carousel');
      const viewport = document.getElementById('carouselViewport');
      const slides = [...viewport.querySelectorAll('.carousel__slide')];
      const dotsWrap = document.getElementById('carouselDots');
      const total = slides.length;
      let current = 0, startX = null, dragged = false, hover = false, visible = false;

      const dots = slides.map((_, i) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'carousel__dot';
        dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        dot.addEventListener('click', () => goTo(i));
        dotsWrap.appendChild(dot);
        return dot;
      });

      function goTo(i) {
        current = (i + total) % total;
        slides.forEach((slide, n) => {
          let off = (n - current + total) % total;
          if (off > total / 2) off -= total;
          const dist = Math.abs(off);
          slide.style.transform = `translateX(${off * 62}%) translateZ(${-dist * 220}px) rotateY(${off * -28}deg)`;
          slide.style.opacity = dist > 1 ? 0 : 1;
          slide.style.zIndex = total - dist;
          slide.style.pointerEvents = dist > 1 ? 'none' : '';
          slide.classList.toggle('is-active', off === 0);
          slide.setAttribute('aria-hidden', off !== 0);
        });
        dots.forEach((d, n) => d.classList.toggle('active', n === current));
      }

      const setPaused = () => carousel.classList.toggle('paused', hover || !visible || startX !== null);

      // autoplay: lilipat kapag puno na ang progress bar ng dot
      dotsWrap.addEventListener('animationend', () => goTo(current + 1));

      document.getElementById('carouselPrev').addEventListener('click', () => goTo(current - 1));
      document.getElementById('carouselNext').addEventListener('click', () => goTo(current + 1));
      slides.forEach((s, i) => s.addEventListener('click', () => { if (!dragged && i !== current) goTo(i); }));

      viewport.addEventListener('pointerdown', e => { startX = e.clientX; dragged = false; setPaused(); });
      window.addEventListener('pointerup', e => {
        if (startX === null) return;
        const diff = e.clientX - startX;
        startX = null;
        if (Math.abs(diff) > 45) { dragged = true; goTo(current + (diff < 0 ? 1 : -1)); }
        setPaused();
      });
      window.addEventListener('pointercancel', () => { startX = null; setPaused(); });

      carousel.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { hover = true; setPaused(); } });
      carousel.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') { hover = false; setPaused(); } });

      document.addEventListener('keydown', e => {
        if (!visible) return;
        if (e.key === 'ArrowLeft') goTo(current - 1);
        if (e.key === 'ArrowRight') goTo(current + 1);
      });

      if ('IntersectionObserver' in window) {
        new IntersectionObserver(([e]) => { visible = e.isIntersecting; setPaused(); }, { threshold: .4 }).observe(carousel);
      } else {
        visible = true;
      }
      goTo(0); setPaused();
    })();
  </script>

  <script src="logo.js?v=4"></script>
</body>
</html>