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
    canvas.layer { position: fixed; inset: 0; width: 100%; height: 100%; display: block; pointer-events: none; }
    #space-canvas   { z-index: 0; }
    #star-canvas    { z-index: 1; }
    #matrix-canvas  { z-index: 2; opacity: .08; -webkit-mask-image: radial-gradient(ellipse at center, transparent 30%, #000 90%); mask-image: radial-gradient(ellipse at center, transparent 30%, #000 90%); }
    #polygon-canvas { z-index: 2; transition: opacity .5s; }
    /* dumidilim habang nag-i-scroll para mabasa ang text */
    .scrim { position: fixed; inset: 0; z-index: 3; pointer-events: none; background: radial-gradient(ellipse at center, rgba(2,2,4,.2) 30%, rgba(0,0,0,.75) 100%); }
    .scrim::after { content: ''; position: absolute; inset: 0; background: #030302; opacity: var(--dim, 0); }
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


    /* ===================== BAGONG EFFECTS ===================== */
    /* anino sa itaas para hindi sumapaw ang text sa logo kapag nag-scroll */
    .topfade { position: fixed; left: 0; right: 0; top: 0; height: 6rem; z-index: 19; pointer-events: none; background: linear-gradient(#050402 45%, transparent); opacity: var(--top, 0); }
    .flash { position: fixed; inset: 0; z-index: 40; pointer-events: none; opacity: 0; background: radial-gradient(circle, #fff6c9, #d4a017 30%, #050402 70%); animation: arrive 1s ease-out; }
    @keyframes arrive { from { opacity: 1; } to { opacity: 0; } }
    .warping .flash { animation: none; opacity: 1; transition: opacity .45s ease-in .35s; }
    .warping .page, .warping .nav { opacity: 0; scale: 1.15; transition: opacity .6s ease-in, scale .8s ease-in; }

    /* mga orbit sa likod ng hero, gaya ng nasa index */
    .orbit { position: absolute; left: 50%; top: 48%; width: min(900px, 105%); aspect-ratio: 1; translate: -50% -50%; z-index: -1; pointer-events: none; border: 1px solid rgba(245,197,66,.17); border-radius: 50%; transform: rotateX(74deg); animation: orbit 20s linear infinite; }
    .orbit::after { content: ''; position: absolute; left: 50%; top: -5px; width: 10px; height: 10px; border-radius: 50%; background: var(--gold-bright); box-shadow: 0 0 18px 5px rgba(245,197,66,.7); }
    .orbit--2 { width: min(660px, 80%); animation-duration: 13s; animation-direction: reverse; }
    @keyframes orbit { from { transform: rotateX(74deg) rotate(0); } to { transform: rotateX(74deg) rotate(360deg); } }
    .hero { isolation: isolate; }
    .hero__sub { text-shadow: 0 2px 12px #000; }

    /* salamin (glass) na cards */
    .card::after, .team-card::after { background: radial-gradient(280px circle at var(--mx) var(--my), rgba(245,197,66,.18), transparent 60%), linear-gradient(165deg, rgba(36,27,9,.86), rgba(8,7,5,.93) 60%); }
    .cta-box { background: radial-gradient(ellipse at 50% 120%, rgba(245,197,66,.24), transparent 65%), linear-gradient(165deg, rgba(36,27,9,.8), rgba(8,7,5,.92) 60%); box-shadow: 0 40px 90px rgba(0,0,0,.6), inset 0 1px 0 rgba(255,255,255,.08); }
    .cta-box::before { content: ''; position: absolute; top: 0; bottom: 0; left: -40%; width: 25%; transform: skewX(-20deg); background: linear-gradient(90deg, transparent, rgba(255,246,201,.09), transparent); animation: sweep 6s ease-in-out infinite; }
    @keyframes sweep { 60%, 100% { left: 130%; } }
    .section__title { background: linear-gradient(100deg, #fff6c9 35%, #f5c542 50%, #fff6c9 65%); background-size: 250% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shine 7s linear infinite; }

    /* carousel: nebula sa loob ng bawat slide + holographic na sahig */
    .art { isolation: isolate; background-image: linear-gradient(rgba(12,9,3,.35), rgba(12,9,3,.6)), var(--nebula, none); background-size: cover; }
    .carousel__slide:nth-child(1) .art { background-position: 20% 60%; }
    .carousel__slide:nth-child(2) .art { background-position: 50% 40%; }
    .carousel__slide:nth-child(3) .art { background-position: 75% 70%; }
    .carousel__slide:nth-child(4) .art { background-position: 90% 30%; }
    .art .fx { position: absolute; inset: 0; width: 100%; height: 100%; }
    .art__open { position: absolute; top: 1rem; right: 1rem; padding: .45rem .9rem; border-radius: 999px; font-size: .62rem; letter-spacing: .18em; text-transform: uppercase; background: rgba(8,6,2,.7); border: 1px solid rgba(245,197,66,.4); color: var(--gold-light); opacity: 0; translate: 0 -8px; transition: .35s var(--ease); }
    .carousel__slide.is-active { cursor: pointer; }
    .carousel__slide.is-active .art__open { opacity: 1; translate: 0 0; }
    .carousel__slide.is-active::after { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 2px; pointer-events: none; background: conic-gradient(from var(--angle), transparent 60%, var(--gold-light), transparent 90%); -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; animation: angle 5s linear infinite; }
    @property --angle { syntax: '<angle>'; inherits: false; initial-value: 0deg; }
    @keyframes angle { to { --angle: 360deg; } }

    /* ===================== SERVICES: magkakaibang hover effect ===================== */
    .card, .team-card { cursor: pointer; }
    .card__more { display: inline-block; margin-top: 1.1rem; font-size: .64rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold-light); transition: translate .3s var(--ease); }
    .card:hover .card__more, .team-card:hover .card__more { translate: 6px 0; }
    .card__fx { position: absolute; inset: 1px; border-radius: 19px; pointer-events: none; opacity: 0; transition: opacity .4s; }
    .card:hover .card__fx, .card:focus-visible .card__fx { opacity: 1; }
    [data-service="web"] .card__fx { background: repeating-linear-gradient(transparent 0 7px, rgba(245,197,66,.09) 7px 8px); animation: scan 1.2s linear infinite; }
    [data-service="ui"] .card__fx { background-image: radial-gradient(rgba(255,226,122,.35) 1px, transparent 1.6px); background-size: 16px 16px; animation: dots 2s linear infinite; }
    [data-service="brand"] .card__fx { background: conic-gradient(from var(--angle), transparent, rgba(245,197,66,.22), transparent 40%); animation: angle 3s linear infinite; }
    [data-service="motion"] .card__fx { background: repeating-radial-gradient(circle at var(--mx) var(--my), transparent 0 22px, rgba(245,197,66,.14) 23px 25px); animation: ripple 1.4s ease-in-out infinite alternate; }
    @keyframes scan { to { background-position: 0 16px; } }
    @keyframes dots { to { background-position: 16px 16px; } }
    @keyframes ripple { to { scale: 1.06; } }

    /* ===================== DETAIL VIEW ===================== */
    html:has(dialog[open]) { overflow: hidden; }
    .detail { margin: auto; padding: 0; width: min(94vw, 960px); max-width: none; max-height: 90vh; max-height: 90dvh; overflow: auto; color: var(--gold-bright); border: 1px solid rgba(245,197,66,.35); border-radius: 30px; background: linear-gradient(160deg, rgba(30,22,7,.97), rgba(6,5,3,.98)); box-shadow: 0 50px 120px rgba(0,0,0,.8), 0 0 80px rgba(212,160,23,.18); }
    .detail::backdrop { background: rgba(2,2,3,.72); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); }
    .detail__grid { display: grid; grid-template-columns: 1.1fr 1fr; min-height: 480px; }
    .detail__visual { position: relative; overflow: hidden; min-height: 260px; background: radial-gradient(circle at 50% 45%, rgba(245,197,66,.16), transparent 70%), #070502; }
    .detail__visual canvas { position: absolute; inset: 0; width: 100%; height: 100%; }
    .detail__initial { position: absolute; left: 50%; top: 50%; translate: -50% -50%; width: 120px; height: 120px; display: none; align-items: center; justify-content: center; font-size: 3rem; font-weight: 800; color: #1a1204; background: linear-gradient(140deg, var(--gold-bright), var(--gold-mid)); clip-path: polygon(50% 0, 93% 25%, 93% 75%, 50% 100%, 7% 75%, 7% 25%); }
    .detail[data-kind="team"] .detail__initial { display: flex; }
    .detail[data-kind="team"] .detail__visual::after { content: ''; position: absolute; left: 0; right: 0; height: 90px; top: -90px; background: linear-gradient(transparent, rgba(255,226,122,.2), transparent); animation: holo 3.2s linear infinite; }
    @keyframes holo { to { top: 100%; } }
    .detail__body { padding: 2.6rem 2.2rem 2rem; align-self: center; }
    .detail__body > * { animation: rise .6s var(--ease) both; }
    .detail__body > :nth-child(2) { animation-delay: .08s; }
    .detail__body > :nth-child(3) { animation-delay: .16s; }
    .detail__body > :nth-child(4) { animation-delay: .24s; }
    .detail__body > :nth-child(5) { animation-delay: .32s; }
    .detail__tag { font-size: .66rem; letter-spacing: .3em; text-transform: uppercase; color: var(--gold-main); }
    .detail__title { font-size: clamp(1.7rem, 4vw, 2.6rem); line-height: 1.1; margin: .7rem 0 1rem; }
    .detail__desc { line-height: 1.75; color: var(--muted); }
    .detail__chips { display: flex; flex-wrap: wrap; gap: .5rem; margin: 1.4rem 0; list-style: none; }
    .detail__chips li { padding: .5rem .85rem; border-radius: 12px; font-size: .78rem; border: 1px solid rgba(245,197,66,.28); background: rgba(245,197,66,.08); transition: translate .25s var(--ease), background .25s; }
    .detail__chips li:hover { translate: 0 -3px; background: rgba(245,197,66,.2); }
    .detail__actions { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
    .detail__round { width: 44px; height: 44px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; color: var(--gold-light); background: rgba(10,8,2,.75); border: 1px solid rgba(245,197,66,.4); transition: .25s; }
    .detail__round:hover { background: var(--gold-main); color: #1a1204; }
    .detail__close { position: sticky; float: right; top: .9rem; margin: .9rem .9rem -60px 0; z-index: 3; }
    /* iba-ibang pagbukas bawat isa */
    .detail[open][data-kind="web"]    { animation: openScan .7s var(--ease); }
    .detail[open][data-kind="ui"]     { animation: openZoom .6s var(--ease); }
    .detail[open][data-kind="brand"]  { animation: openCircle .8s var(--ease); }
    .detail[open][data-kind="motion"] { animation: openBounce .8s cubic-bezier(.34,1.7,.5,1); }
    .detail[open][data-kind="team"]   { animation: openFlip .8s var(--ease); }
    .detail[open][data-kind="project"]{ animation: openSplit .7s var(--ease); }
    @keyframes openScan   { from { clip-path: inset(0 0 100% 0); } to { clip-path: inset(0); } }
    @keyframes openZoom   { from { scale: .5; opacity: 0; filter: blur(16px); } }
    @keyframes openCircle { from { clip-path: circle(0%); rotate: -4deg; } to { clip-path: circle(100%); } }
    @keyframes openBounce { from { translate: 0 80vh; scale: .8; } }
    @keyframes openFlip   { from { transform: perspective(1200px) rotateY(-90deg) scale(.85); opacity: 0; } }
    @keyframes openSplit  { from { clip-path: inset(0 50%); } to { clip-path: inset(0); } }
    @media (max-width: 720px) {
      .detail__grid { grid-template-columns: 1fr; min-height: 0; }
      .detail__visual { height: 240px; min-height: 0; }
      .detail__body { padding: 1.5rem 1.3rem 1.6rem; }
    }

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
      .orbit { width: 130%; }
      .orbit--2 { width: 100%; }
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
      .flash, #matrix-canvas { display: none; }
    }
  </style>
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>

  <canvas class="layer" id="space-canvas"></canvas>
  <canvas class="layer" id="star-canvas"></canvas>
  <canvas class="layer" id="matrix-canvas"></canvas>
  <canvas class="layer" id="polygon-canvas"></canvas>
  <div class="scrim" id="scrim"></div>
  <div class="flash"></div>
  <div class="cursor-glow" id="cursorGlow"></div>
  <div class="progress" id="progress"></div>
  <div class="topfade" id="topfade"></div>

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
      <span class="orbit" aria-hidden="true"></span>
      <span class="orbit orbit--2" aria-hidden="true"></span>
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
              <canvas class="fx" data-fx="dash" aria-hidden="true"></canvas>
              <span class="art__open">View project ↗</span>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Web App</span>
              <h3 class="carousel__slide__title">Nebula Dashboard</h3>
              <p class="carousel__slide__desc">Real-time analytics platform with glowing data visualizations, dark-mode-first design, and sub-second interactions.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <canvas class="fx" data-fx="kit" aria-hidden="true"></canvas>
              <span class="art__open">View project ↗</span>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Design System</span>
              <h3 class="carousel__slide__title">Polygon UI Kit</h3>
              <p class="carousel__slide__desc">A complete geometric design system with 120+ components, tokens, and documentation — built for scale.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <canvas class="fx" data-fx="mobile" aria-hidden="true"></canvas>
              <span class="art__open">View project ↗</span>
            </div>
            <div class="carousel__slide__content">
              <span class="carousel__slide__tag">Mobile</span>
              <h3 class="carousel__slide__title">Orbit Mobile</h3>
              <p class="carousel__slide__desc">Cross-platform mobile app with physics-based animations and offline-first architecture.</p>
            </div>
          </article>

          <article class="carousel__slide">
            <div class="art">
              <canvas class="fx" data-fx="aether" aria-hidden="true"></canvas>
              <span class="art__open">View project ↗</span>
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
        <div class="card reveal" data-service="web" role="button" tabindex="0">
          <span class="card__fx" aria-hidden="true"></span>
          <span class="card__num">01</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><polygon points="12 2 22 8.5 18 21 6 21 2 8.5"/></svg></div>
          <div class="card__title">Web Development</div>
          <div class="card__desc">Modern, fast, and accessible web apps built with the latest standards.</div>
          <span class="card__more">Explore →</span>
        </div>
        <div class="card reveal" data-service="ui" role="button" tabindex="0" style="--delay:.1s">
          <span class="card__fx" aria-hidden="true"></span>
          <span class="card__num">02</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/></svg></div>
          <div class="card__title">UI/UX Design</div>
          <div class="card__desc">Human-centered interfaces with obsessive attention to detail.</div>
          <span class="card__more">Explore →</span>
        </div>
        <div class="card reveal" data-service="brand" role="button" tabindex="0" style="--delay:.2s">
          <span class="card__fx" aria-hidden="true"></span>
          <span class="card__num">03</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><path d="M4 20V8l8-5 8 5v12"/><path d="M4 20h16"/></svg></div>
          <div class="card__title">Brand Identity</div>
          <div class="card__desc">Logos, systems, and guidelines that make brands unforgettable.</div>
          <span class="card__more">Explore →</span>
        </div>
        <div class="card reveal" data-service="motion" role="button" tabindex="0" style="--delay:.3s">
          <span class="card__fx" aria-hidden="true"></span>
          <span class="card__num">04</span>
          <div class="card__icon"><svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8"/><circle cx="19" cy="7" r="2"/></svg></div>
          <div class="card__title">Motion &amp; Interaction</div>
          <div class="card__desc">Physics-based animations that make products feel alive.</div>
          <span class="card__more">Explore →</span>
        </div>
      </div>
    </section>

    <section class="section" id="team">
      <div class="section__head reveal">
        <div class="section__eyebrow">The Crew</div>
        <h2 class="section__title">Meet the Team</h2>
      </div>
      <div class="team-grid">
        <div class="team-card reveal" data-member="0" role="button" tabindex="0">
          <div class="team-card__avatar">A</div>
          <div class="team-card__name">Alex Rivera</div>
          <div class="team-card__role">Founder / CEO</div>
          <span class="card__more">View profile →</span>
        </div>
        <div class="team-card reveal" data-member="1" role="button" tabindex="0" style="--delay:.1s">
          <div class="team-card__avatar">M</div>
          <div class="team-card__name">Mika Santos</div>
          <div class="team-card__role">Lead Designer</div>
          <span class="card__more">View profile →</span>
        </div>
        <div class="team-card reveal" data-member="2" role="button" tabindex="0" style="--delay:.2s">
          <div class="team-card__avatar">J</div>
          <div class="team-card__name">James Cruz</div>
          <div class="team-card__role">Full-Stack Dev</div>
          <span class="card__more">View profile →</span>
        </div>
        <div class="team-card reveal" data-member="3" role="button" tabindex="0" style="--delay:.3s">
          <div class="team-card__avatar">S</div>
          <div class="team-card__name">Sofia Reyes</div>
          <div class="team-card__role">Motion Designer</div>
          <span class="card__more">View profile →</span>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="cta-box reveal">
        <h2>Ready to Build Something Stellar?</h2>
        <p>Let's turn your idea into a digital experience that orbits around your users.</p>
        <a href="index.php" class="btn-primary">← Back to Galaxy</a>
      </div>
    </section>

    <div class="footer">© <?= date('Y') ?> Good Source Key — All rights reserved.</div>
  </main>

  <dialog class="detail" id="detail" aria-labelledby="dTitle">
    <button type="button" class="detail__round detail__close" id="dClose" aria-label="Close">✕</button>
    <div class="detail__grid">
      <div class="detail__visual">
        <canvas id="dCanvas" aria-hidden="true"></canvas>
        <div class="detail__initial" id="dInitial" aria-hidden="true"></div>
      </div>
      <div class="detail__body" id="dBody">
        <div class="detail__tag" id="dTag"></div>
        <h2 class="detail__title" id="dTitle"></h2>
        <p class="detail__desc" id="dDesc"></p>
        <ul class="detail__chips" id="dChips"></ul>
        <div class="detail__actions">
          <button type="button" class="detail__round" id="dPrev" aria-label="Previous">‹</button>
          <button type="button" class="detail__round" id="dNext" aria-label="Next">›</button>
          <a href="#contact" class="btn-primary" id="dCta">Get in Touch</a>
        </div>
      </div>
    </div>
  </dialog>

  <script>
    (() => {
      const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
      const libraryData = [];   // palamuti lang ang mga crystal dito
      const $ = id => document.getElementById(id);
      const rand = (a, b) => Math.random() * (b - a) + a;
      const clamp = (v, a, b) => Math.max(a, Math.min(b, v));

      const space = $('space-canvas'), sctx = space.getContext('2d');
      const starC = $('star-canvas'), stx = starC.getContext('2d');
      const matC = $('matrix-canvas'), mtx = matC.getContext('2d');
      const polyC = $('polygon-canvas'), ptx = polyC.getContext('2d');

      let W = 0, H = 0, DPR = 1;
      let stars = [], gems = [], meteor = null, drops = [];
      let warp = 0, warping = false;
      const pointer = { x: -9999, y: -9999, px: 0, py: 0 };
      const cam = { x: 0, y: 0 };

      function sizeCanvas(c, ctx) {
        c.width = W * DPR; c.height = H * DPR;
        ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      }

      // ===================== NEBULA + PLANET (isang beses lang iginuguhit) =====================
      const seed = Math.random() * 100;
      const hash = (x, y) => { const s = Math.sin(x * 127.1 + y * 311.7 + seed) * 43758.5453; return s - Math.floor(s); };
      function noise(x, y) {
        const xi = Math.floor(x), yi = Math.floor(y), xf = x - xi, yf = y - yi;
        const u = xf * xf * (3 - 2 * xf), v = yf * yf * (3 - 2 * yf);
        const a = hash(xi, yi), b = hash(xi + 1, yi), c = hash(xi, yi + 1), d = hash(xi + 1, yi + 1);
        return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
      }
      function fbm(x, y) {
        let sum = 0, amp = .5;
        for (let i = 0; i < 5; i++) { sum += amp * noise(x, y); x *= 2.03; y *= 2.03; amp *= .5; }
        return sum;
      }

      function paintSpace() {
        const nw = Math.ceil(W / 3), nh = Math.ceil(H / 3);
        const off = document.createElement('canvas');
        off.width = nw; off.height = nh;
        const octx = off.getContext('2d');
        const img = octx.createImageData(nw, nh);
        const unit = Math.max(nw, nh) / 4;
        for (let y = 0; y < nh; y++) {
          for (let x = 0; x < nw; x++) {
            const u = x / unit, v = y / unit;
            const q = fbm(u * 1.3, v * 1.3);
            const cloud = fbm(u * 2 + q * 2.2, v * 2 + q * 2.2);
            const dust = fbm(u * 4 + 9 - q, v * 4 + 3 + q);
            // pahilis na milky way band
            const d = (y / nh - .5) + (x / nw - .5) * .55 + (q - .5) * .35;
            const band = Math.exp(-d * d * 14);
            let light = Math.max(0, cloud - .34) * 2.4 * (.18 + band);
            light *= 1 - clamp((dust - .48) * 3.2, 0, .85) * band;   // madilim na dust lanes
            const cool = clamp((fbm(u + 20, v + 20) - .45) * 3, 0, 1); // konting asul para natural
            const i = (y * nw + x) * 4;
            img.data[i]     = 2 + light * (215 - cool * 130);
            img.data[i + 1] = 2 + light * (150 - cool * 50);
            img.data[i + 2] = 5 + light * (75 + cool * 120) + light * light * 60;
            img.data[i + 3] = 255;
          }
        }
        octx.putImageData(img, 0, 0);
        sctx.imageSmoothingQuality = 'high';
        sctx.drawImage(off, 0, 0, W, H);

        // malalayong bituin, mas siksik sa band
        const far = Math.floor(W * H / 500);
        for (let i = 0; i < far; i++) {
          const x = Math.random() * W;
          const onBand = Math.random() < .6;
          const y = onBand ? H * (.5 - (x / W - .5) * .55) + (rand(-1, 1) + rand(-1, 1)) * H * .14 : Math.random() * H;
          sctx.globalAlpha = rand(.08, .6);
          sctx.fillStyle = Math.random() < .2 ? '#ffd9a0' : Math.random() < .2 ? '#bcd4ff' : '#fff';
          const s = rand(.4, 1.1);
          sctx.fillRect(x, y, s, s);
        }
        sctx.globalAlpha = 1;
      }

      // ===================== MALALAPIT NA BITUIN =====================
      function buildStars() {
        const count = Math.min(380, Math.floor(W * H / 4500));
        stars = Array.from({ length: count }, () => ({
          x: rand(0, W), y: rand(0, H), z: rand(.2, 1),
          t: rand(0, 6.28), s: rand(.008, .035),
          spike: Math.random() < .025,
          c: ['255,255,255', '255,226,160', '190,212,255'][Math.floor(Math.random() * 3)]
        }));
      }
      function drawStars() {
        stx.clearRect(0, 0, W, H);
        const cx = W / 2, cy = H / 2;
        for (const s of stars) {
          s.t += s.s;
          s.x += s.z * .03;
          if (s.x > W + 5) s.x = -5;
          let x = s.x - cam.x * s.z * 28, y = s.y - cam.y * s.z * 28;
          const a = .45 + Math.sin(s.t) * .35;
          const r = s.z * 1.3;
          if (warp > 0) {   // hyperspace
            const dx = x - cx, dy = y - cy, k = warp * warp * s.z * 2.5;
            stx.strokeStyle = `rgba(${s.c},${Math.min(1, a + warp)})`;
            stx.lineWidth = r;
            stx.beginPath(); stx.moveTo(x + dx * k * .35, y + dy * k * .35); stx.lineTo(x + dx * k, y + dy * k); stx.stroke();
            continue;
          }
          stx.fillStyle = `rgba(${s.c},${a})`;
          stx.beginPath(); stx.arc(x, y, r, 0, Math.PI * 2); stx.fill();
          if (s.spike) {   // parang lens ng telescope
            const len = 9 + a * 10;
            const g = stx.createRadialGradient(x, y, 0, x, y, len);
            g.addColorStop(0, `rgba(${s.c},${a})`); g.addColorStop(1, `rgba(${s.c},0)`);
            stx.fillStyle = g;
            stx.fillRect(x - len, y - .6, len * 2, 1.2);
            stx.fillRect(x - .6, y - len, 1.2, len * 2);
            stx.beginPath(); stx.arc(x, y, r * 3, 0, Math.PI * 2); stx.fill();
          }
        }
        if (!still && !meteor && Math.random() < .005) meteor = { x: rand(W * .2, W), y: rand(0, H * .4), life: 1 };
        if (meteor) {
          const g = stx.createLinearGradient(meteor.x, meteor.y, meteor.x + 170, meteor.y - 80);
          g.addColorStop(0, `rgba(255,248,220,${meteor.life})`); g.addColorStop(1, 'rgba(255,200,90,0)');
          stx.strokeStyle = g; stx.lineWidth = 2;
          stx.beginPath(); stx.moveTo(meteor.x, meteor.y); stx.lineTo(meteor.x + 170, meteor.y - 80); stx.stroke();
          meteor.x -= 13; meteor.y += 6.1; meteor.life -= .017;
          if (meteor.life <= 0) meteor = null;
        }
      }

      // ===================== MATRIX RAIN =====================
      const chars = 'ｱｳｴｵｶｷｹｺｻｼｽｾｿﾀﾂﾃﾅﾆﾇﾈﾊﾋﾎﾏﾐﾑﾒﾓﾔﾕﾗﾘﾜ0123456789$+-*/=<>';
      function drawMatrix() {
        mtx.globalCompositeOperation = 'destination-out';   // para hindi tumakip sa nebula
        mtx.fillStyle = 'rgba(0,0,0,.09)';
        mtx.fillRect(0, 0, W, H);
        mtx.globalCompositeOperation = 'source-over';
        mtx.font = '14px monospace';
        mtx.fillStyle = '#FFE27A';
        drops.forEach((d, i) => {
          mtx.fillText(chars[Math.floor(Math.random() * chars.length)], i * 18, d * 16);
          drops[i] = d * 16 > H && Math.random() > .975 ? 0 : d + 1;
        });
      }

      // ===================== 3D CRYSTALS =====================
      const palette = [[245,197,66], [255,226,122], [212,160,23], [190,140,60]];
      function createGem(i) {
        const data = libraryData.length ? libraryData[i % libraryData.length] : null;
        const n = clamp(data ? +data.sides || 5 : 3 + (i % 4), 3, 10);
        const small = Math.min(W, H) < 600;
        const z = rand(.55, 1);
        // ilagay sa paligid, hindi sa likod ng logo
        let x, y, tries = 0;
        do { x = rand(50, W - 50); y = rand(60, H - 90); }
        while (++tries < 30 && Math.hypot((x - W / 2) / 1.6, y - H / 2) < Math.min(230, H * .3));
        const verts = [[0, -1.45, 0], [0, 1.45, 0]];
        for (let k = 0; k < n; k++) {
          const a = k / n * Math.PI * 2;
          verts.push([Math.cos(a), 0, Math.sin(a)]);
        }
        const faces = [];
        for (let k = 0; k < n; k++) {
          const a = 2 + k, b = 2 + (k + 1) % n;
          faces.push([0, a, b], [1, b, a]);
        }
        return {
          data, n, verts, faces, x, y, z,
          color: data ? [+data.color_r, +data.color_g, +data.color_b] : palette[i % palette.length],
          radius: (small ? 30 : 46) * z,
          rx: rand(-.4, .4), ry: rand(0, 6.28), spin: rand(.004, .011) * (Math.random() < .5 ? -1 : 1),
          vx: rand(-.12, .12), vy: rand(-.12, .12), bob: rand(0, 6.28), glow: 0, sx: x, sy: y
        };
      }
      function buildGems() {
        const count = Math.max(libraryData.length, clamp(Math.floor(W * H / 130000), 4, 9));
        gems = Array.from({ length: count }, (_, i) => createGem(i)).sort((a, b) => a.z - b.z);
      }

      function gemAt(x, y) {
        for (let i = gems.length - 1; i >= 0; i--) {
          const g = gems[i];
          if (Math.hypot(x - g.sx, y - g.sy) <= g.radius * 1.25 + 8) return g;
        }
        return null;
      }

      function drawGems() {
        ptx.clearRect(0, 0, W, H);
        const hovered = gemAt(pointer.x, pointer.y);

        for (const g of gems) {
          if (!still && g !== hovered) {
            g.x += g.vx; g.y += g.vy; g.bob += .012;
            if (g.x < -70) g.x = W + 70; if (g.x > W + 70) g.x = -70;
            if (g.y < -70) g.y = H + 70; if (g.y > H + 70) g.y = -70;
          }
          g.glow += ((g === hovered ? 1 : 0) - g.glow) * .12;
          if (!still) g.ry += g.spin + g.glow * .025;
          g.sx = g.x - cam.x * g.z * 45;
          g.sy = g.y - cam.y * g.z * 45 + Math.sin(g.bob) * 7;

          const R = g.radius * (1 + g.glow * .25);
          const cy = Math.cos(g.ry), sy = Math.sin(g.ry), cx = Math.cos(g.rx), sx = Math.sin(g.rx);
          const pts = g.verts.map(([x, y, z]) => {
            const x1 = x * cy + z * sy, z1 = z * cy - x * sy;
            const y1 = y * cx - z1 * sx, z2 = y * sx + z1 * cx;
            const p = 4 / (4 - z2);   // perspective
            return [x1, y1, z2, g.sx + x1 * R * p, g.sy + y1 * R * p];
          });

          const [cr, cg, cb] = g.color;
          const aura = ptx.createRadialGradient(g.sx, g.sy, 0, g.sx, g.sy, R * 2.4);
          aura.addColorStop(0, `rgba(${cr},${cg},${cb},${.2 + g.glow * .25})`);
          aura.addColorStop(1, `rgba(${cr},${cg},${cb},0)`);
          ptx.fillStyle = aura;
          ptx.beginPath(); ptx.arc(g.sx, g.sy, R * 2.4, 0, Math.PI * 2); ptx.fill();

          g.faces.map(f => {
            const [a, b, c] = f.map(i => pts[i]);
            const u = [b[0] - a[0], b[1] - a[1], b[2] - a[2]], v = [c[0] - a[0], c[1] - a[1], c[2] - a[2]];
            let nx = u[1] * v[2] - u[2] * v[1], ny = u[2] * v[0] - u[0] * v[2], nz = u[0] * v[1] - u[1] * v[0];
            const len = Math.hypot(nx, ny, nz) || 1;
            // siguraduhing palabas ang normal
            if (nx * (a[0] + b[0] + c[0]) + ny * (a[1] + b[1] + c[1]) + nz * (a[2] + b[2] + c[2]) < 0) { nx = -nx; ny = -ny; nz = -nz; }
            return { pts: [a, b, c], z: a[2] + b[2] + c[2], nx: nx / len, ny: ny / len, nz: nz / len };
          }).sort((p, q) => p.z - q.z).forEach(f => {
            // ilaw galing sa kaliwang itaas
            const diffuse = Math.max(0, f.nx * -.55 + f.ny * -.6 + f.nz * .58);
            const spec = Math.pow(diffuse, 18) * 210;
            const k = .18 + diffuse * .85 + g.glow * .2;
            ptx.beginPath();
            f.pts.forEach((p, i) => i ? ptx.lineTo(p[3], p[4]) : ptx.moveTo(p[3], p[4]));
            ptx.closePath();
            ptx.fillStyle = `rgba(${Math.min(255, cr * k + spec)},${Math.min(255, cg * k + spec)},${Math.min(255, cb * k + spec)},${f.nz > 0 ? .86 : .4})`;
            ptx.fill();
            ptx.strokeStyle = `rgba(255,246,215,${.16 + diffuse * .4 + g.glow * .3})`;
            ptx.lineWidth = .8;
            ptx.stroke();
          });

          // pangalan (laging kita kapag naka-hover)
          if (g.data && g.glow > .05) {
            ptx.font = '700 12px system-ui, sans-serif';
            ptx.textAlign = 'center'; ptx.textBaseline = 'middle';
            const tw = ptx.measureText(g.data.name).width + 24;
            const lx = clamp(g.sx, tw / 2 + 6, W - tw / 2 - 6), ly = g.sy + R * 1.6 + 18;
            ptx.globalAlpha = g.glow;
            ptx.fillStyle = 'rgba(10,8,3,.88)';
            ptx.strokeStyle = 'rgba(245,197,66,.55)';
            ptx.beginPath();
            if (ptx.roundRect) ptx.roundRect(lx - tw / 2, ly - 13, tw, 26, 13); else ptx.rect(lx - tw / 2, ly - 13, tw, 26);
            ptx.fill(); ptx.stroke();
            ptx.fillStyle = '#FFF6C9';
            ptx.fillText(g.data.name, lx, ly);
            ptx.globalAlpha = 1;
          }
        }
      }

      // ===================== INIT + LOOP =====================
      function resize() {
        W = window.innerWidth; H = window.innerHeight;
        DPR = Math.min(window.devicePixelRatio || 1, 2);
        sizeCanvas(space, sctx); sizeCanvas(starC, stx); sizeCanvas(matC, mtx); sizeCanvas(polyC, ptx);
        paintSpace(); buildStars(); buildGems();
        drops = Array.from({ length: Math.ceil(W / 18) }, () => Math.floor(rand(-40, H / 16)));
        // gamitin din ang nebula sa loob ng carousel
        document.documentElement.style.setProperty('--nebula', `url(${space.toDataURL('image/jpeg', .7)})`);
      }

      let last = 0, matrixAt = 0;
      function render(now) {
        if ($('detail').open) return;
        cam.x += (pointer.px - cam.x) * .04;
        cam.y += (pointer.py - cam.y) * .04;
        if (warping) warp = Math.min(1, warp + .022);
        space.style.transform = `scale(1.06) translate(${-cam.x * 8}px, ${-cam.y * 8}px)`;
        drawStars();
        drawGems();
        if (!still && now - matrixAt > 70) { matrixAt = now; drawMatrix(); }
      }
      function loop(now) {
        requestAnimationFrame(loop);
        if (now - last < 15) return;
        last = now;
        render(now);
      }
      resize();
      if (still) render(0); else requestAnimationFrame(loop);

      window.addEventListener('pointermove', e => {
        if (e.pointerType !== 'mouse' || still) return;
        pointer.x = e.clientX; pointer.y = e.clientY;
        pointer.px = e.clientX / W * 2 - 1; pointer.py = e.clientY / H * 2 - 1;
      }, { passive: true });

      // warp transition pabalik sa galaxy
      document.querySelectorAll('a[href="index.php"]').forEach(link => link.addEventListener('click', e => {
        if (still || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
        e.preventDefault();
        if (warping) return;
        warping = true;
        document.body.classList.add('warping');
        setTimeout(() => { window.location.href = link.href; }, 850);
      }));
      window.addEventListener('pageshow', () => {   // kapag nag-Back ang user
        warping = false; warp = 0;
        document.body.classList.remove('warping');
      });

      let resizeTimer;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          if (window.innerWidth !== W || Math.abs(window.innerHeight - H) > 150) { resize(); if (still) render(0); }
          movePill();
        }, 250);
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
        const down = clamp(window.scrollY / window.innerHeight, 0, 1);
        $('scrim').style.setProperty('--dim', down * .55);
        polyC.style.opacity = 1 - down * .6;
        $('topfade').style.setProperty('--top', clamp(window.scrollY / 120, 0, 1));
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

      // ===================== ANIMATIONS (bawat isa iba) =====================
      const TAU = Math.PI * 2;
      const gold = a => `rgba(255,214,102,${a})`;
      const line = (c, pts, col, w = 1.5, close = false) => {
        c.beginPath(); pts.forEach((p, i) => i ? c.lineTo(p[0], p[1]) : c.moveTo(p[0], p[1]));
        if (close) c.closePath(); c.strokeStyle = col; c.lineWidth = w; c.stroke();
      };
      const dot = (c, x, y, r, col) => { c.beginPath(); c.arc(x, y, r, 0, TAU); c.fillStyle = col; c.fill(); };
      const box = (c, x, y, w, h, r) => { c.beginPath(); if (c.roundRect) c.roundRect(x, y, w, h, r); else c.rect(x, y, w, h); };

      const FX = {
        // 3D na lungsod ng data na may scanner
        dash(c, w, h, t) {
          const n = 7, u = Math.min(w / 17, h / 11.5);
          const iso = (x, y, z) => [w / 2 + (x - y) * u, h * .58 + (x + y - n) * u * .5 - z * u];
          const face = (pts, col) => { line(c, pts, gold(.5), .7, true); c.fillStyle = col; c.fill(); };
          const scan = (t * 3) % (n * 2);
          for (let x = 0; x < n; x++) for (let y = 0; y < n; y++) {
            const hot = Math.max(0, 1 - Math.abs(x + y - scan));
            const z = .3 + (Math.sin(t * 1.6 + x * .8) + Math.cos(t + y * .9) + 2) * .55 + hot * .5;
            face([iso(x, y + .75, 0), iso(x + .75, y + .75, 0), iso(x + .75, y + .75, z), iso(x, y + .75, z)], 'rgba(120,85,15,.85)');
            face([iso(x + .75, y, 0), iso(x + .75, y + .75, 0), iso(x + .75, y + .75, z), iso(x + .75, y, z)], 'rgba(75,52,8,.9)');
            face([iso(x, y, z), iso(x + .75, y, z), iso(x + .75, y + .75, z), iso(x, y + .75, z)], gold(.28 + z * .16 + hot * .5));
          }
        },
        // umiikot na geodesic sphere na may mga UI tile
        kit(c, w, h, t, m) {
          const f = 1.618, R = Math.min(w, h) * .19;
          const V = [[-1,f,0],[1,f,0],[-1,-f,0],[1,-f,0],[0,-1,f],[0,1,f],[0,-1,-f],[0,1,-f],[f,0,-1],[f,0,1],[-f,0,-1],[-f,0,1]];
          const a = t * .5 + m.x, b = t * .3 + m.y;
          const P = V.map(([x, y, z]) => {
            const x1 = x * Math.cos(a) + z * Math.sin(a), z1 = z * Math.cos(a) - x * Math.sin(a);
            const y1 = y * Math.cos(b) - z1 * Math.sin(b), z2 = y * Math.sin(b) + z1 * Math.cos(b);
            const k = 5 / (5 - z2);
            return [w / 2 + x1 * R * k, h / 2 + y1 * R * k, z2];
          });
          V.forEach((p, i) => V.forEach((q, j) => {
            if (j > i && Math.hypot(p[0]-q[0], p[1]-q[1], p[2]-q[2]) < 2.1) line(c, [P[i], P[j]], gold(.22 + (P[i][2] + P[j][2] + 4) * .09), 1.2);
          }));
          P.forEach(p => dot(c, p[0], p[1], 2.5 + p[2], '#fff6c9'));
          for (let i = 0; i < 4; i++) {   // lumulutang na components
            const g = t * .6 + i * TAU / 4, x = w / 2 + Math.cos(g) * w * .36, y = h / 2 + Math.sin(g) * h * .26;
            box(c, x - 30, y - 18, 60, 36, 9); c.fillStyle = 'rgba(30,22,6,.82)'; c.fill(); c.strokeStyle = gold(.6); c.lineWidth = 1; c.stroke();
            if (i % 2) { box(c, x - 19, y - 6, 38, 12, 6); c.fillStyle = gold(.7); c.fill(); dot(c, x + 12, y, 4, '#1a1204'); }
            else { line(c, [[x - 18, y - 5], [x + 18, y - 5]], gold(.8), 4); line(c, [[x - 18, y + 6], [x + 6, y + 6]], gold(.4), 4); }
          }
        },
        // 3D na phone na may mga satellite
        mobile(c, w, h, t, m) {
          const cx = w / 2, cy = h / 2, ph = h * .76, pw = ph * .48;
          const orbit = front => { for (let i = 0; i < 3; i++) {
            const rx = pw * (1.1 + i * .34), ry = rx * .28, tilt = -.5 + i * .5;
            c.save(); c.translate(cx, cy); c.rotate(tilt);
            c.beginPath(); c.ellipse(0, 0, rx, ry, 0, front ? 0 : Math.PI, front ? Math.PI : TAU); c.strokeStyle = gold(.3); c.lineWidth = 1; c.stroke();
            const g = (t * (1 + i * .35) + i * 2) % TAU;
            if ((Math.sin(g) > 0) === front) { dot(c, Math.cos(g) * rx, Math.sin(g) * ry, 11, gold(.2)); dot(c, Math.cos(g) * rx, Math.sin(g) * ry, 4.5, '#fff6c9'); }
            c.restore();
          } };
          orbit(false);
          c.save(); c.translate(cx, cy + Math.sin(t * 1.4) * 5); c.transform(.86 + Math.sin(t * .7 + m.x) * .12, Math.sin(t * .7) * .06, 0, 1, 0, 0);
          box(c, -pw / 2, -ph / 2, pw, ph, pw * .17); c.fillStyle = '#0d0903'; c.fill(); c.strokeStyle = '#f5c542'; c.lineWidth = 2.5; c.stroke();
          c.save(); c.clip();
          const off = (t * 26) % (ph * .2);
          for (let i = -1; i < 6; i++) {
            const y = -ph * .34 + i * ph * .2 - off;
            box(c, -pw * .4, y, pw * .8, ph * .15, 10); c.fillStyle = gold(.14); c.fill();
            dot(c, -pw * .26, y + ph * .075, pw * .07, gold(.8));
            line(c, [[-pw * .1, y + ph * .06], [pw * .28, y + ph * .06]], gold(.55), 3);
            line(c, [[-pw * .1, y + ph * .1], [pw * .14, y + ph * .1]], gold(.25), 3);
          }
          c.restore();
          box(c, -pw * .16, -ph / 2 + 7, pw * .32, 9, 5); c.fillStyle = '#000'; c.fill();
          c.restore();
          orbit(true);
        },
        // umaagos na aurora ribbons
        aether(c, w, h, t, m) {
          c.globalCompositeOperation = 'lighter';
          for (let i = 0; i < 26; i++) {
            const pts = [];
            for (let x = 0; x <= w; x += 12) {
              const env = Math.sin(x / w * Math.PI);
              pts.push([x, h / 2 + env * (Math.sin(x * .012 + t * 1.3 + i * .16) * h * .24 + Math.sin(x * .027 - t + i * .09) * h * .11 + m.y * 20)]);
            }
            line(c, pts, `hsla(${30 + i * 1.6},90%,${48 + i}%,.3)`, 1.2);
          }
          for (let i = 0; i < 40; i++) {
            const x = (i * 97 + t * (18 + i % 5 * 7)) % w, y = h / 2 + Math.sin(i * 3 + t) * h * .36;
            dot(c, x, y, 1 + (i % 3) * .5, gold(.7));
          }
          c.globalCompositeOperation = 'source-over';
        },
        // Web Development: code na kusang tina-type
        web(c, w, h, t) {
          const bw = w * .82, bh = Math.min(h * .72, 300), x = (w - bw) / 2, y = (h - bh) / 2;
          box(c, x, y, bw, bh, 16); c.fillStyle = 'rgba(12,9,3,.92)'; c.fill(); c.strokeStyle = gold(.5); c.lineWidth = 1; c.stroke();
          ['#ff7b6b', '#ffd866', '#8fe08f'].forEach((col, i) => dot(c, x + 18 + i * 15, y + 18, 4.5, col));
          const rows = Math.floor((bh - 50) / 18), typed = (t * 5) % (rows + 3);
          for (let i = 0; i < rows; i++) {
            const part = Math.max(0, Math.min(1, typed - i)); if (!part) continue;
            const ind = [0, 1, 2, 2, 1, 2, 3, 2, 1, 0][i % 10] * 18, len = (bw - 70 - ind) * (.35 + (i * 37 % 60) / 100);
            const yy = y + 46 + i * 18;
            line(c, [[x + 22 + ind, yy], [x + 22 + ind + len * .28 * part, yy]], '#f5c542', 5);
            line(c, [[x + 28 + ind + len * .28 * part, yy], [x + 28 + ind + len * .95 * part, yy]], 'rgba(255,246,201,.4)', 5);
            if (part < 1) dot(c, x + 34 + ind + len * part, yy, 3.5, '#fff');
          }
        },
        // UI/UX: wireframe na nabubuo at sinusundan ng cursor
        ui(c, w, h, t) {
          const s = Math.min(w / 360, h / 300), k = (Math.sin(t * 1.1) + 1) / 2, e = Math.max(0, k - .25) / .75;
          const blocks = [[-140,-110,280,34], [-140,-62,90,172], [-38,-62,178,80], [-38,30,84,80], [56,30,84,80]];
          c.save(); c.translate(w / 2, h / 2); c.scale(s, s);
          blocks.forEach(([x, y, bw, bh], i) => {
            const dx = (i % 2 ? 1 : -1) * e * (40 + i * 16), dy = (i < 2 ? -1 : 1) * e * (26 + i * 8);
            c.save(); c.translate(x + bw / 2 + dx, y + bh / 2 + dy); c.rotate((i - 2) * e * .2);
            box(c, -bw / 2, -bh / 2, bw, bh, 9); c.fillStyle = gold(.1 + (1 - e) * .08); c.fill();
            c.setLineDash(e > .05 ? [5, 5] : []); c.strokeStyle = gold(.75); c.lineWidth = 1.4; c.stroke(); c.restore();
          });
          c.setLineDash([]);
          const mx = Math.sin(t * .9) * 100, my = Math.cos(t * 1.4) * 70;
          c.beginPath(); c.moveTo(mx, my); c.lineTo(mx, my + 22); c.lineTo(mx + 6, my + 17); c.lineTo(mx + 15, my + 16); c.closePath();
          c.fillStyle = '#fff'; c.fill(); c.strokeStyle = '#1a1204'; c.stroke();
          c.restore();
        },
        // Brand: mga particle na nagpapalit ng hugis
        brand(c, w, h, t) {
          const R = Math.min(w, h) * .31, sides = [3, 4, 6, 40], step = t / 2.2;
          const at = (n, u) => { const i = Math.floor(u * n), f = u * n - i, a = i / n * TAU - Math.PI / 2, b = (i + 1) / n * TAU - Math.PI / 2;
            return [Math.cos(a) + (Math.cos(b) - Math.cos(a)) * f, Math.sin(a) + (Math.sin(b) - Math.sin(a)) * f]; };
          let k = Math.min(1, (step % 1) * 1.8); k = k * k * (3 - 2 * k);
          const A = sides[Math.floor(step) % 4], B = sides[(Math.floor(step) + 1) % 4];
          c.globalCompositeOperation = 'lighter';
          for (let ring = 0; ring < 3; ring++) for (let i = 0; i < 90; i++) {
            const p = at(A, i / 90), q = at(B, i / 90), r = R * (1 - ring * .24), rot = t * .25 * (ring % 2 ? -1 : 1);
            const x = p[0] + (q[0] - p[0]) * k, y = p[1] + (q[1] - p[1]) * k, burst = 1 + Math.sin(k * Math.PI) * Math.sin(i * 7) * .25;
            dot(c, w / 2 + (x * Math.cos(rot) - y * Math.sin(rot)) * r * burst, h / 2 + (x * Math.sin(rot) + y * Math.cos(rot)) * r * burst, 2.6 - ring * .5, gold(.75 - ring * .18));
          }
          c.globalCompositeOperation = 'source-over';
        },
        // Motion: mga bola na may bakas at sumusunod sa mouse
        motion(c, w, h, t, m) {
          c.globalCompositeOperation = 'lighter';
          for (let i = 0; i < 9; i++) for (let j = 14; j >= 0; j--) {
            const u = t - j * .035;
            const x = w / 2 + Math.sin(u * (.9 + i * .13) + i) * w * .36 + m.x * j * 3;
            const y = h * .82 - Math.abs(Math.sin(u * (1.5 + i * .11) + i * .7)) * h * .64;
            dot(c, x, y, (8 + i % 3 * 3) * (1 - j / 18), gold((1 - j / 15) * .42));
          }
          c.globalCompositeOperation = 'source-over';
          line(c, [[w * .08, h * .86], [w * .92, h * .86]], gold(.45));
        },
        // Team: constellation na umiikot sa paligid
        team(c, w, h, t, m, seed) {
          const R = Math.min(w, h) * .4, pts = [];
          for (let i = 0; i < 26; i++) {
            const a = i * 2.4 + seed + t * (.08 + (i % 4) * .03) * (seed % 2 ? -1 : 1), r = R * (.5 + ((i * 29 + seed * 11) % 50) / 100);
            pts.push([w / 2 + Math.cos(a) * r + m.x * 14, h / 2 + Math.sin(a) * r * .86 + m.y * 14]);
          }
          pts.forEach((p, i) => pts.slice(i + 1).forEach(q => { const d = Math.hypot(p[0] - q[0], p[1] - q[1]); if (d < R * .6) line(c, [p, q], gold((1 - d / (R * .6)) * .5), 1); }));
          pts.forEach((p, i) => dot(c, p[0], p[1], 1.5 + i % 3, '#fff6c9'));
          for (let i = 0; i < 2; i++) { c.beginPath(); c.arc(w / 2, h / 2, 76 + i * 14, t * (i ? -1 : 1), t * (i ? -1 : 1) + 4); c.strokeStyle = gold(.7 - i * .3); c.lineWidth = 2; c.stroke(); }
        }
      };

      const fxMouse = { x: 0, y: 0 };
      window.addEventListener('pointermove', e => { if (still) return; fxMouse.x = e.clientX / window.innerWidth - .5; fxMouse.y = e.clientY / window.innerHeight - .5; }, { passive: true });
      function paintFx(canvas, name, time, seed) {
        const cw = canvas.clientWidth, ch = canvas.clientHeight, d = Math.min(window.devicePixelRatio || 1, 2);
        if (!cw || !ch) return;
        if (canvas.width !== Math.round(cw * d) || canvas.height !== Math.round(ch * d)) { canvas.width = Math.round(cw * d); canvas.height = Math.round(ch * d); }
        const c = canvas.getContext('2d');
        c.setTransform(d, 0, 0, d, 0, 0); c.clearRect(0, 0, cw, ch);
        FX[name](c, cw, ch, time, fxMouse, seed || 0);
      }

      // ===================== DETAIL VIEW (services, team, projects) =====================
      // Sample text: palitan ng totoong detalye ng company
      const services = {
        web:    ['Web Development', 'Modern, fast, and accessible web apps built with the latest standards.', ['Company websites', 'Web applications', 'Admin dashboards', 'API integration']],
        ui:     ['UI/UX Design', 'Human-centered interfaces with obsessive attention to detail.', ['User research', 'Wireframes', 'Prototypes', 'Design systems']],
        brand:  ['Brand Identity', 'Logos, systems, and guidelines that make brands unforgettable.', ['Logo design', 'Color and type', 'Style guide', 'Brand assets']],
        motion: ['Motion & Interaction', 'Physics-based animations that make products feel alive.', ['Page transitions', 'Micro-interactions', '3D effects', 'Animated graphics']]
      };
      const skills = [
        ['Leadership', 'Strategy', 'Client relations'],
        ['Visual design', 'Prototyping', 'Design systems'],
        ['Front-end', 'Back-end', 'Databases'],
        ['Animation', 'Interaction', 'Storyboarding']
      ];
      const teamCards = [...document.querySelectorAll('.team-card')];
      const members = teamCards.map(card => ({
        name: card.querySelector('.team-card__name').textContent,
        role: card.querySelector('.team-card__role').textContent
      }));

      const detail = $('detail');
      let view = null;

      function show(kind, index) {
        const total = kind === 'team' ? members.length : 4;
        index = (index + total) % total;
        let tag, title, desc, chips, fx, look = kind;
        if (kind === 'service') {
          fx = look = Object.keys(services)[index];
          [title, desc, chips] = services[fx]; tag = 'Service 0' + (index + 1);
        } else if (kind === 'team') {
          const m = members[index];
          fx = 'team'; tag = m.role; title = m.name; chips = skills[index] || [];
          desc = `${m.name} is our ${m.role} at Good Source Key.`;
          $('dInitial').textContent = m.name.charAt(0);
        } else {
          const slide = document.querySelectorAll('.carousel__slide')[index];
          const text = q => slide.querySelector(q).textContent;
          fx = slide.querySelector('.fx').dataset.fx;
          tag = text('.carousel__slide__tag'); title = text('.carousel__slide__title'); desc = text('.carousel__slide__desc'); chips = [];
        }
        view = { kind, index, fx };
        $('dTag').textContent = tag; $('dTitle').textContent = title; $('dDesc').textContent = desc;
        $('dChips').replaceChildren(...chips.map(text => Object.assign(document.createElement('li'), { textContent: text })));
        // i-restart ang opening animation
        if (detail.open) detail.close();
        detail.dataset.kind = look;
        detail.showModal();
        detail.scrollTop = 0;
        if (still) paintFx($('dCanvas'), fx, 2, index);
      }

      function clickable(el, open) {
        el.addEventListener('click', open);
        el.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
      }
      document.querySelectorAll('.card[data-service]').forEach((card, i) => clickable(card, () => show('service', i)));
      teamCards.forEach((card, i) => clickable(card, () => show('team', i)));

      $('dClose').addEventListener('click', () => detail.close());
      $('dPrev').addEventListener('click', () => { show(view.kind, view.index - 1); $('dPrev').focus(); });
      $('dNext').addEventListener('click', () => { show(view.kind, view.index + 1); $('dNext').focus(); });
      $('dCta').addEventListener('click', () => detail.close());
      detail.addEventListener('click', e => { if (e.target === detail) detail.close(); });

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

      const setPaused = () => carousel.classList.toggle('paused', hover || !visible || detail.open || startX !== null);

      // autoplay: lilipat kapag puno na ang progress bar ng dot
      dotsWrap.addEventListener('animationend', () => goTo(current + 1));

      document.getElementById('carouselPrev').addEventListener('click', () => goTo(current - 1));
      document.getElementById('carouselNext').addEventListener('click', () => goTo(current + 1));
      slides.forEach((s, i) => s.addEventListener('click', () => {
        if (dragged) return;
        if (i !== current) goTo(i); else show('project', i);
      }));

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
        if (!visible || detail.open) return;
        if (e.key === 'ArrowLeft') goTo(current - 1);
        if (e.key === 'ArrowRight') goTo(current + 1);
      });

      if ('IntersectionObserver' in window) {
        new IntersectionObserver(([e]) => { visible = e.isIntersecting; setPaused(); }, { threshold: .4 }).observe(carousel);
      } else {
        visible = true;
      }
      goTo(0); setPaused();
      detail.addEventListener('close', setPaused);
      document.querySelectorAll('.card, .team-card, .carousel__slide').forEach(el => el.addEventListener('click', setPaused));

      // isang loop lang: ang nakikitang animation lang ang iginuguhit
      const artCanvases = slides.map(slide => slide.querySelector('.fx'));
      function fxLoop(now) {
        const t = now / 1000;
        if (detail.open) paintFx($('dCanvas'), view.fx, t, view.index);
        else if (visible) artCanvases.forEach((canvas, i) => {
          const off = Math.min((i - current + total) % total, (current - i + total) % total);
          if (off <= 1) paintFx(canvas, canvas.dataset.fx, off ? 2 : t);
        });
        if (!still) requestAnimationFrame(fxLoop);
      }
      if (still) { artCanvases.forEach(canvas => paintFx(canvas, canvas.dataset.fx, 2)); window.addEventListener('scroll', () => artCanvases.forEach(canvas => paintFx(canvas, canvas.dataset.fx, 2)), { passive: true }); }
      else requestAnimationFrame(fxLoop);
    })();
  </script>

  <script src="logo.js?v=4"></script>
</body>
</html>