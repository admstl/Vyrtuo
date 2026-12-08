<?php
$safeTitle = isset($page_title) ? (string)$page_title : 'VYRTUO';
$userConnected = !empty($isLoggedIn) || !empty($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($safeTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --bg-base: #ffffff;
      --bg-soft: #f8fafc;
      --bg-surface: rgba(255, 255, 255, 0.84);
      --text-primary: #0f172a;
      --text-secondary: #334155;
      --text-muted: #64748b;
      --btn-dark: #090d16;
      --btn-dark-hover: #1e293b;
      --grad-start: #3b82f6;
      --grad-end: #8b5cf6;
      --border-subtle: rgba(15, 23, 42, 0.08);
      --border-strong: rgba(15, 23, 42, 0.2);
      --radius-card: 1.5rem;
      --font-sans: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    html {
      background-color: var(--bg-base);
      color: var(--text-primary);
      font-family: var(--font-sans);
    }

    body {
      margin: 0;
      background-color: var(--bg-base);
      color: var(--text-primary);
      overflow-x: hidden;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
      outline: 2px solid var(--grad-end);
      outline-offset: 3px;
    }

    .glass-card {
      background: var(--bg-surface);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-card);
      box-shadow: 0 12px 32px -18px rgba(15, 23, 42, 0.14);
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.35s ease;
    }

    .glass-card:hover {
      border-color: var(--border-strong);
      transform: translateY(-5px);
      box-shadow: 0 22px 44px -18px rgba(139, 92, 246, 0.18);
    }

    .btn-primary-dark {
      background-color: var(--btn-dark);
      color: #ffffff;
    }

    .btn-primary-dark:hover {
      background-color: var(--btn-dark-hover);
    }

    /* Logo typographique VYRTUO unifié (sans point final) */
    .vyrtuo-logo-mark {
      display: inline-block;
      font-weight: 800;
      letter-spacing: -0.05em;
      line-height: 0.9;
      background: linear-gradient(105deg, #090d16 0%, var(--grad-start) 48%, var(--grad-end) 76%, #090d16 100%);
      background-size: 220% 220%;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      animation: vyrtuoLogoShift 9s ease-in-out infinite alternate;
      transition: letter-spacing 0.4s cubic-bezier(0.22, 1, 0.36, 1), transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
      user-select: none;
    }

    .vyrtuo-logo-mark:hover {
      letter-spacing: -0.03em;
    }

    .vyrtuo-logo-sm {
      font-size: 1.25rem;
    }

    .vyrtuo-logo-md {
      font-size: 1.65rem;
    }

    @keyframes vyrtuoLogoShift {
      0% { background-position: 0% 50%; }
      100% { background-position: 100% 50%; }
    }

    .brand-gradient-text {
      background: linear-gradient(125deg, #090d16 18%, var(--grad-start) 66%, var(--grad-end) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .accent-badge-gradient {
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.11), rgba(139, 92, 246, 0.13));
      border: 1px solid rgba(139, 92, 246, 0.28);
    }

    /* Fond animé : grille + halos bleu/violet + formes flottantes */
    .hero-grid {
      background-image:
        linear-gradient(to right, rgba(15, 23, 42, 0.045) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(15, 23, 42, 0.045) 1px, transparent 1px);
      background-size: 48px 48px;
      mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 35%, transparent 100%);
      -webkit-mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 35%, transparent 100%);
      animation: gridDrift 26s linear infinite;
    }

    @keyframes gridDrift {
      0% { background-position: 0 0, 0 0; }
      100% { background-position: 48px 48px, 48px 48px; }
    }

    .halo-blue {
      background: radial-gradient(circle, rgba(59, 130, 246, 0.16), transparent 70%);
      animation: haloMoveA 13s ease-in-out infinite alternate;
    }

    .halo-violet {
      background: radial-gradient(circle, rgba(139, 92, 246, 0.16), transparent 70%);
      animation: haloMoveB 17s ease-in-out infinite alternate;
    }

    .floating-orb {
      animation: orbBob 8.5s ease-in-out infinite;
    }

    .floating-orb-slow {
      animation: orbBobReverse 11.5s ease-in-out infinite;
    }

    @keyframes haloMoveA {
      0% { transform: translate(-4%, -3%) scale(1); }
      100% { transform: translate(6%, 5%) scale(1.14); }
    }

    @keyframes haloMoveB {
      0% { transform: translate(4%, 4%) scale(1.06); }
      100% { transform: translate(-6%, -5%) scale(0.94); }
    }

    @keyframes orbBob {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-16px) rotate(10deg); }
    }

    @keyframes orbBobReverse {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(14px) rotate(-10deg); }
    }

    /* Révélation mot par mot du titre hero */
    .hero-word {
      display: inline-block;
      opacity: 0;
      transform: translateY(20px) rotate(1deg);
      transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .hero-word.is-visible {
      opacity: 1;
      transform: translateY(0) rotate(0deg);
    }

    /* Fenêtre 3D flottante */
    .browser-perspective {
      perspective: 1400px;
    }

    .browser-float {
      animation: gentleFloat 6.5s ease-in-out infinite;
    }

    @keyframes gentleFloat {
      0%, 100% { translate: 0 0; }
      50% { translate: 0 -12px; }
    }

    .browser-tilt {
      transform: rotateY(-8deg) rotateX(4deg);
      transform-style: preserve-3d;
      transition: transform 0.2s ease-out, box-shadow 0.3s ease;
      box-shadow:
        0 30px 70px -22px rgba(15, 23, 42, 0.24),
        0 0 42px -12px rgba(139, 92, 246, 0.2);
    }

    /* Effet de brillance au survol des boutons */
    .btn-sheen {
      position: relative;
      overflow: hidden;
    }

    .btn-sheen::after {
      content: "";
      position: absolute;
      top: -40%;
      left: -120%;
      width: 65%;
      height: 180%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.26), transparent);
      transform: skewX(-22deg);
      transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
      pointer-events: none;
    }

    .btn-sheen:hover::after {
      left: 150%;
    }

    /* Mini courbe décorative animée */
    .sparkline-path {
      stroke-dasharray: 240;
      stroke-dashoffset: 0;
      animation: sparkDash 4.2s ease-in-out infinite alternate;
    }

    @keyframes sparkDash {
      0% { stroke-dashoffset: 42; }
      100% { stroke-dashoffset: 0; }
    }

    /* Apparition progressive au scroll */
    .reveal-item {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
      transition-delay: var(--stagger, 0ms);
    }

    .reveal-item.is-revealed {
      opacity: 1;
      transform: translateY(0);
    }

    /* Frise 3 étapes qui se dessine au scroll */
    .timeline-line-fill {
      transform: scaleY(0);
      transform-origin: top center;
      transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @media (min-width: 768px) {
      .timeline-line-fill {
        transform: scaleX(0);
        transform-origin: left center;
      }
    }

    .timeline-line-fill.is-drawn {
      transform: scale(1);
    }

    /* Marquee technologies */
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marqueeScroll 26s linear infinite;
    }

    .marquee-wrapper:hover .marquee-track {
      animation-play-state: paused;
    }

    @keyframes marqueeScroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* Transition onglets aperçu */
    .preview-stage {
      transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .preview-stage.is-switching {
      opacity: 0;
      transform: translateY(8px) scale(0.99);
    }

    /* Badge CTA animé dans le footer */
    .footer-pill-cta {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      border-radius: 14px;
      background: rgba(15, 23, 42, 0.03);
      transition: transform 0.25s ease, background-color 0.25s ease;
    }

    .footer-pill-cta:hover {
      transform: translateY(-2px);
      background: rgba(15, 23, 42, 0.05);
    }

    .footer-pill-ring {
      position: absolute;
      inset: 0;
      border-radius: 14px;
      padding: 1px;
      pointer-events: none;
      overflow: hidden;
      background: rgba(15, 23, 42, 0.12);
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
    }

    .footer-pill-ring::before {
      content: "";
      position: absolute;
      left: 50%;
      top: 50%;
      width: max(260%, 420px);
      aspect-ratio: 1;
      transform: translate(-50%, -50%);
      background: conic-gradient(from 0deg, transparent 0deg, transparent 250deg, var(--grad-start) 315deg, var(--grad-end) 345deg, transparent 360deg);
      animation: footerRingSpin 5s linear infinite;
    }

    @keyframes footerRingSpin {
      to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Bandeau logo géant fondu en bas du footer */
    .footer-big-band {
      mask-image: linear-gradient(to bottom, #000 0%, rgba(0, 0, 0, 0.58) 46%, rgba(0, 0, 0, 0) 93%);
      -webkit-mask-image: linear-gradient(to bottom, #000 0%, rgba(0, 0, 0, 0.58) 46%, rgba(0, 0, 0, 0) 93%);
    }

    .footer-big-wordmark {
      font-size: clamp(4.8rem, 18.5vw, 17.5rem);
      line-height: 0.82;
      letter-spacing: -0.055em;
      font-weight: 800;
      background: linear-gradient(105deg, rgba(15, 23, 42, 0.14) 0%, rgba(59, 130, 246, 0.24) 48%, rgba(139, 92, 246, 0.24) 75%, rgba(15, 23, 42, 0.14) 100%);
      background-size: 220% 220%;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      animation: bigWordmarkShift 10s ease-in-out infinite alternate;
      user-select: none;
      transition: letter-spacing 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .footer-big-band:hover .footer-big-wordmark {
      letter-spacing: -0.035em;
    }

    @keyframes bigWordmarkShift {
      0% { background-position: 0% 50%; }
      100% { background-position: 100% 50%; }
    }

    /* Respect de prefers-reduced-motion */
    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      .hero-grid,
      .halo-blue,
      .halo-violet,
      .floating-orb,
      .floating-orb-slow,
      .browser-float,
      .sparkline-path,
      .marquee-track,
      .vyrtuo-logo-mark,
      .footer-pill-ring::before,
      .footer-big-wordmark {
        animation: none !important;
      }

      .hero-word,
      .reveal-item,
      .timeline-line-fill,
      .preview-stage,
      .browser-tilt,
      .glass-card,
      .vyrtuo-logo-mark,
      .footer-big-wordmark,
      .btn-sheen::after {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
    }
  </style>
</head>
<body class="antialiased bg-white text-slate-900 selection:bg-violet-500/20 selection:text-violet-950">

  <!-- 1. Navbar fixe -->
  <header id="navbar" class="fixed top-0 inset-x-0 z-40 transition-all duration-300 border-b border-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
      <a href="#top" class="inline-flex items-center" aria-label="Accueil VYRTUO">
        <span class="vyrtuo-logo-mark vyrtuo-logo-sm">VYRTUO</span>
      </a>

      <nav class="hidden md:flex items-center gap-7 text-sm text-slate-600" aria-label="Navigation principale">
        <a href="#fonctionnalites" class="hover:text-slate-950 transition-colors">Fonctionnalités</a>
        <a href="#apercu" class="hover:text-slate-950 transition-colors">Aperçu</a>
        <a href="#fonctionnement" class="hover:text-slate-950 transition-colors">Fonctionnement</a>
        <a href="#roles" class="hover:text-slate-950 transition-colors">Rôles</a>
        <a href="#devis" class="hover:text-slate-950 transition-colors">Devis</a>
      </nav>

      <div class="flex items-center gap-3">
        <?php if ($userConnected): ?>
          <a href="index.php?page=dashboard" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-full text-xs font-medium text-slate-700 bg-white/80 border border-slate-200 hover:border-slate-300 transition-colors">
            Espace connecté
          </a>
        <?php endif; ?>
        <a
          href="index.php?page=login"
          class="btn-sheen btn-primary-dark inline-flex items-center justify-center px-4 py-2 rounded-full text-sm font-semibold transition-colors"
          aria-label="Se connecter à VYRTUO"
        >
          Se connecter
        </a>
      </div>
    </div>
  </header>

  <main id="top">
    <!-- 2. Hero -->
    <section class="relative pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden bg-white">
      <div class="hero-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>
      <div class="halo-blue absolute -top-24 -left-20 w-[28rem] h-[28rem] rounded-full pointer-events-none" aria-hidden="true"></div>
      <div class="halo-violet absolute top-12 right-0 w-[30rem] h-[30rem] rounded-full pointer-events-none" aria-hidden="true"></div>

      <div class="floating-orb hidden sm:block absolute top-32 left-[46%] w-12 h-12 rounded-2xl border border-blue-500/20 bg-blue-500/[0.04] pointer-events-none" aria-hidden="true"></div>
      <div class="floating-orb-slow hidden sm:block absolute bottom-20 left-[12%] w-16 h-16 rounded-full border border-violet-500/20 bg-violet-500/[0.04] pointer-events-none" aria-hidden="true"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
        <div class="lg:col-span-6 space-y-6">
          <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full accent-badge-gradient text-xs font-medium text-slate-800">
            <span class="vyrtuo-logo-mark text-xs tracking-tight">VYRTUO</span>
            <span>· Supervision et inventaire centralisé</span>
          </div>

          <h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.06] brand-gradient-text" data-words="Maîtrisez votre parc informatique en un coup d'œil">
            Maîtrisez votre parc informatique en un coup d'œil
          </h1>

          <p class="text-lg sm:text-xl text-slate-600 max-w-xl leading-relaxed">
            Inventaire et supervision de parc informatique
          </p>

          <div class="flex flex-wrap items-center gap-4 pt-2">
            <a
              href="index.php?page=login"
              class="btn-sheen btn-primary-dark inline-flex items-center justify-center px-6 py-3.5 rounded-full text-sm sm:text-base font-semibold transition-colors shadow-lg shadow-slate-950/15"
            >
              Se connecter
            </a>
            <a
              href="#fonctionnalites"
              class="btn-sheen inline-flex items-center justify-center px-6 py-3.5 rounded-full text-sm sm:text-base font-semibold text-slate-900 glass-card hover:bg-slate-50 transition-colors"
            >
              Voir les fonctionnalités
            </a>
          </div>

          <!-- Mini courbe décorative animée (illustration) -->
          <div class="pt-4 flex items-center gap-4 text-xs text-slate-500">
            <div class="glass-card px-3.5 py-2.5 rounded-2xl flex items-center gap-3">
              <svg width="88" height="28" viewBox="0 0 88 28" fill="none" aria-hidden="true">
                <defs>
                  <linearGradient id="vyrtuoSparkGrad" x1="0" y1="0" x2="88" y2="0" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#3b82f6" />
                    <stop offset="100%" stop-color="#8b5cf6" />
                  </linearGradient>
                </defs>
                <path
                  class="sparkline-path"
                  d="M2 22 C 16 20, 22 8, 34 12 C 46 16, 54 5, 66 9 C 74 12, 80 6, 86 4"
                  stroke="url(#vyrtuoSparkGrad)"
                  stroke-width="2.4"
                  stroke-linecap="round"
                />
              </svg>
              <div>
                <div class="text-slate-900 font-medium">Activité des postes</div>
                <div class="text-[11px] text-slate-500">Illustration décorative</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Capture du dashboard dans une fausse fenêtre de navigateur -->
        <div class="lg:col-span-6 browser-perspective">
          <div class="browser-float">
            <div id="hero-browser" class="browser-tilt glass-card overflow-hidden bg-white">
              <div class="px-4 py-3 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2" aria-hidden="true">
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                </div>
                <div class="flex-1 max-w-md mx-auto px-3 py-1 rounded-full bg-white border border-slate-200 text-xs text-slate-500 text-center truncate">
                  vyrtuo / index.php?page=dashboard
                </div>
                <span class="w-10" aria-hidden="true"></span>
              </div>

              <div class="p-3 sm:p-4 bg-slate-50/60">
                <div class="aspect-[16/10] w-full rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80">
                  <img
                    src="assets/img/dashboard.png"
                    alt="Capture du tableau de bord VYRTUO affichant l'état du parc et les graphiques"
                    width="1280"
                    height="800"
                    data-fallback-text="Ajoute assets/img/dashboard.png"
                    onerror="handleMissingImage(this)"
                    class="w-full h-full object-cover"
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Bandeau de faits -->
    <section aria-label="Chiffres et faits clés" class="py-10 border-y border-slate-200/80 bg-slate-50/70">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="glass-card p-6 reveal-item" style="--stagger: 0ms;">
            <div class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
              <span class="counter" data-target="2">0</span> OS
            </div>
            <p class="mt-2 text-sm text-slate-600">Linux et Windows pris en charge</p>
          </div>

          <div class="glass-card p-6 reveal-item" style="--stagger: 90ms;">
            <div class="text-3xl sm:text-4xl font-bold tracking-tight text-indigo-600">
              <span class="counter" data-target="30">0</span> min
            </div>
            <p class="mt-2 text-sm text-slate-600">Collecte automatique toutes les 30 minutes</p>
          </div>

          <div class="glass-card p-6 reveal-item" style="--stagger: 180ms;">
            <div class="text-3xl sm:text-4xl font-bold tracking-tight text-blue-600">
              <span class="counter" data-target="30">0</span> s
            </div>
            <p class="mt-2 text-sm text-slate-600">Graphiques rafraîchis toutes les 30 secondes</p>
          </div>

          <div class="glass-card p-6 reveal-item" style="--stagger: 270ms;">
            <div class="text-3xl sm:text-4xl font-bold tracking-tight text-violet-600">
              <span class="counter" data-target="2">0</span> rôles
            </div>
            <p class="mt-2 text-sm text-slate-600">2 rôles (administrateur et utilisateur)</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Fonctionnalités -->
    <section id="fonctionnalites" class="py-24 sm:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14 reveal-item">
          <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 mb-3">Fonctionnalités</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
            Tout le parc centralisé dans une interface claire
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 0ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h4l3-7 4 14 3-7h4" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Dashboard en direct</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Suivi de l'état des postes et des mesures CPU, RAM, disques et réseau.
            </p>
          </article>

          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 80ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-blue-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="4" y="4" width="16" height="16" rx="2" />
                <path stroke-linecap="round" d="M9 9h6M9 13h6M9 17h4" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Fiche détaillée d'une machine</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Consultation complète du matériel, de la RAM, des disques, du réseau et des logiciels installés.
            </p>
          </article>

          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 160ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-violet-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="M21 21l-4.35-4.35M4 6h3" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Recherche et filtres</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Retrouvez rapidement un poste ou un logiciel grâce à la recherche et aux filtres dédiés.
            </p>
          </article>

          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 240ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="4" width="8" height="7" rx="1.5" />
                <rect x="13" y="4" width="8" height="7" rx="1.5" />
                <rect x="3" y="14" width="18" height="6" rx="1.5" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Groupes de machines</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Organisez les postes par groupes pour structurer l'inventaire du parc.
            </p>
          </article>

          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 320ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-blue-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Export CSV</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Exportez les données d'inventaire au format CSV pour vos suivis et rapports.
            </p>
          </article>

          <article class="glass-card p-7 reveal-item flex flex-col gap-4" style="--stagger: 400ms;">
            <div class="w-11 h-11 rounded-2xl accent-badge-gradient flex items-center justify-center text-violet-600">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V7l7-4z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold tracking-tight text-slate-950">Gestion des utilisateurs et des droits</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Contrôle des accès selon les rôles administrateur et utilisateur.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 5. Aperçu (galerie d'onglets + lightbox) -->
    <section id="apercu" class="py-24 sm:py-28 bg-slate-50/70 border-y border-slate-200/80">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal-item">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-blue-600 mb-3">Aperçu</p>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
              Les écrans clés de l'application
            </h2>
          </div>

          <div role="tablist" aria-label="Écrans de l'application VYRTUO" class="flex flex-wrap gap-2">
            <button
              type="button"
              role="tab"
              aria-selected="true"
              data-tab-index="0"
              class="preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium btn-primary-dark transition-all"
            >
              Dashboard
            </button>
            <button
              type="button"
              role="tab"
              aria-selected="false"
              data-tab-index="1"
              class="preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-all"
            >
              Machines
            </button>
            <button
              type="button"
              role="tab"
              aria-selected="false"
              data-tab-index="2"
              class="preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-all"
            >
              Fiche
            </button>
            <button
              type="button"
              role="tab"
              aria-selected="false"
              data-tab-index="3"
              class="preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-all"
            >
              Groupes
            </button>
            <button
              type="button"
              role="tab"
              aria-selected="false"
              data-tab-index="4"
              class="preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-all"
            >
              Utilisateurs
            </button>
          </div>
        </div>

        <div class="glass-card p-3 sm:p-6 bg-white reveal-item">
          <div id="preview-stage" class="preview-stage">
            <button
              type="button"
              id="open-lightbox-btn"
              class="group relative block w-full aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 text-left"
              aria-label="Agrandir la capture d'écran en plein écran"
            >
              <img
                id="preview-img"
                src="assets/img/dashboard.png"
                alt="Aperçu de l'écran Dashboard de VYRTUO"
                width="1280"
                height="800"
                loading="lazy"
                data-fallback-text="Ajoute assets/img/dashboard.png"
                onerror="handleMissingImage(this)"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
              >
              <span class="sr-only">Cliquer pour ouvrir en plein écran</span>
            </button>
          </div>

          <div class="mt-4 px-1 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
            <span id="preview-caption" class="text-slate-900 font-medium">Dashboard — Vue globale et supervision</span>
            <span>Cliquez sur l'image pour agrandir</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Lightbox plein écran -->
    <div
      id="lightbox"
      role="dialog"
      aria-modal="true"
      aria-label="Aperçu plein écran de la capture"
      class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-8 bg-slate-950/80 backdrop-blur-md"
    >
      <div class="relative w-full max-w-6xl bg-white rounded-3xl p-3 sm:p-5 border border-slate-200 shadow-2xl">
        <div class="flex items-center justify-between gap-4 pb-3 mb-3 border-b border-slate-200">
          <p id="lightbox-caption" class="text-sm sm:text-base font-medium text-slate-950"></p>
          <button
            type="button"
            id="close-lightbox-btn"
            aria-label="Fermer l'aperçu plein écran"
            class="btn-primary-dark px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-colors"
          >
            Fermer (Échap)
          </button>
        </div>
        <div class="aspect-[16/10] w-full rounded-xl overflow-hidden bg-slate-100">
          <img
            id="lightbox-img"
            src="assets/img/dashboard.png"
            alt=""
            width="1280"
            height="800"
            data-fallback-text="Ajoute assets/img/dashboard.png"
            onerror="handleMissingImage(this)"
            class="w-full h-full object-contain"
          >
        </div>
      </div>
    </div>

    <!-- 6. Comment ça marche -->
    <section id="fonctionnement" class="py-24 sm:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-16 reveal-item">
          <p class="text-xs font-semibold uppercase tracking-widest text-violet-600 mb-3">Fonctionnement</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
            Comment ça marche en 3 étapes
          </h2>
        </div>

        <div id="timeline-container" class="relative">
          <div class="hidden md:block absolute top-7 left-7 right-7 h-0.5 bg-slate-200" aria-hidden="true">
            <div id="timeline-fill" class="timeline-line-fill h-full w-full bg-gradient-to-r from-indigo-500 via-blue-500 to-violet-500"></div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <div class="glass-card p-7 reveal-item" style="--stagger: 0ms;">
              <div class="w-11 h-11 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-700 font-bold flex items-center justify-center mb-5">
                1
              </div>
              <h3 class="text-xl font-semibold tracking-tight text-slate-950 mb-2">
                Collecte par SSH (Linux et Windows)
              </h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Récupération automatique des informations matérielles, système et logicielles sur les postes Linux et Windows.
              </p>
            </div>

            <div class="glass-card p-7 reveal-item" style="--stagger: 130ms;">
              <div class="w-11 h-11 rounded-full bg-blue-500/10 border border-blue-500/30 text-blue-700 font-bold flex items-center justify-center mb-5">
                2
              </div>
              <h3 class="text-xl font-semibold tracking-tight text-slate-950 mb-2">
                API et base MariaDB
              </h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Les données collectées sont transmises à l'API et enregistrées dans la base MariaDB.
              </p>
            </div>

            <div class="glass-card p-7 reveal-item" style="--stagger: 260ms;">
              <div class="w-11 h-11 rounded-full bg-violet-500/10 border border-violet-500/30 text-violet-700 font-bold flex items-center justify-center mb-5">
                3
              </div>
              <h3 class="text-xl font-semibold tracking-tight text-slate-950 mb-2">
                Interface web et graphiques Prometheus
              </h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Visualisation de l'inventaire dans l'interface web et supervision des métriques avec Prometheus.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. Rôles -->
    <section id="roles" class="py-24 sm:py-28 bg-slate-50/70 border-y border-slate-200/80">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14 reveal-item">
          <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 mb-3">Rôles</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
            Deux niveaux d'accès adaptés aux besoins
          </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <article class="glass-card p-8 bg-white reveal-item" style="--stagger: 0ms;">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/10 text-violet-800 mb-5">
              <span>Administrateur</span>
            </div>
            <h3 class="text-2xl font-bold tracking-tight text-slate-950 mb-3">Accès complet au parc</h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
              Tout, y compris gérer les utilisateurs, les groupes, l'export et la suppression de machines.
            </p>
          </article>

          <article class="glass-card p-8 bg-white reveal-item" style="--stagger: 130ms;">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-800 mb-5">
              <span>Utilisateur</span>
            </div>
            <h3 class="text-2xl font-bold tracking-tight text-slate-950 mb-3">Consultation de l'inventaire</h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
              Consultation : liste, fiche, dashboard.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 8. Technologies (marquee horizontal infini) -->
    <section aria-label="Technologies utilisées" class="py-16 overflow-hidden bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Technologies</p>
      </div>

      <div class="marquee-wrapper relative w-full overflow-hidden">
        <div class="marquee-track flex items-center gap-4 px-2">
          <?php
          $technologies = [
              'PHP',
              'MariaDB',
              'Prometheus',
              'Tailwind CSS',
              'Chart.js',
              'Proxmox',
              'Apache',
          ];
          for ($pass = 0; $pass < 2; $pass++):
              foreach ($technologies as $tech):
          ?>
            <span class="shrink-0 px-6 py-3 rounded-full glass-card text-sm sm:text-base font-semibold text-slate-800 tracking-tight">
              <?= htmlspecialchars($tech, ENT_QUOTES, 'UTF-8') ?>
            </span>
          <?php
              endforeach;
          endfor;
          ?>
        </div>
      </div>
    </section>

    <!-- Demander votre devis -->
    <section id="devis" class="py-24 sm:py-28 bg-slate-50/70 border-y border-slate-200/80 relative overflow-hidden">
      <div class="halo-blue absolute -left-24 top-1/3 w-96 h-96 rounded-full pointer-events-none" aria-hidden="true"></div>
      <div class="halo-violet absolute -right-24 bottom-1/4 w-96 h-96 rounded-full pointer-events-none" aria-hidden="true"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 space-y-5 reveal-item">
          <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Offre &amp; déploiement</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
            Demander votre devis
          </h2>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Déployez <span class="vyrtuo-logo-mark text-base">VYRTUO</span> sur votre parc informatique (Linux et Windows) avec collecte automatique toutes les 30 minutes, graphiques rafraîchis toutes les 30 secondes et gestion des rôles administrateur et utilisateur.
          </p>

          <div class="glass-card p-6 bg-white space-y-3">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Inclus dans l'application</div>
            <ul class="space-y-2 text-sm text-slate-700 font-medium">
              <li>• Dashboard en direct et fiche machine détaillée</li>
              <li>• Groupes de machines, recherche, filtres et export CSV</li>
              <li>• Gestion des utilisateurs et des droits</li>
            </ul>
          </div>
        </div>

        <div class="lg:col-span-7 reveal-item" style="--stagger: 120ms;">
          <form id="devis-form" class="glass-card p-6 sm:p-8 bg-white space-y-5" novalidate>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="devis-nom" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nom / Organisation</label>
                <input
                  id="devis-nom"
                  name="nom"
                  type="text"
                  required
                  placeholder="Ex. Entreprise ou établissement"
                  class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"
                >
              </div>
              <div>
                <label for="devis-email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Email professionnel</label>
                <input
                  id="devis-email"
                  name="email"
                  type="email"
                  required
                  placeholder="contact@exemple.fr"
                  class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"
                >
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="devis-postes" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Taille du parc</label>
                <select
                  id="devis-postes"
                  name="postes"
                  class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"
                >
                  <option value="1 à 50 machines">1 à 50 machines</option>
                  <option value="51 à 200 machines">51 à 200 machines</option>
                  <option value="201 à 500 machines">201 à 500 machines</option>
                  <option value="Plus de 500 machines">Plus de 500 machines</option>
                </select>
              </div>
              <div>
                <label for="devis-os" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Environnement cible</label>
                <select
                  id="devis-os"
                  name="os"
                  class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"
                >
                  <option value="Linux et Windows">Linux et Windows</option>
                  <option value="Linux uniquement">Linux uniquement</option>
                  <option value="Windows uniquement">Windows uniquement</option>
                </select>
              </div>
            </div>

            <div>
              <label for="devis-message" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Besoins ou précisions</label>
              <textarea
                id="devis-message"
                name="message"
                rows="3"
                placeholder="Décrivez votre infrastructure, vos groupes de machines ou vos besoins..."
                class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"
              ></textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
              <button
                type="submit"
                class="btn-sheen btn-primary-dark inline-flex items-center justify-center px-7 py-3.5 rounded-full text-sm font-semibold transition-colors shadow-lg shadow-slate-950/15"
              >
                Demander votre devis
              </button>
              <a
                href="index.php?page=login"
                class="text-sm font-semibold text-slate-700 hover:text-slate-950 underline underline-offset-4 transition-colors"
              >
                Accès connexion
              </a>
            </div>

            <div id="devis-feedback" role="status" aria-live="polite" class="hidden rounded-2xl border border-indigo-200 bg-indigo-50/80 p-4 text-sm text-slate-800"></div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer structuré (colonnes + barre légale + bandeau géant VYRTUO fondu vers le bas) -->
  <footer aria-label="Footer" class="w-full bg-white border-t border-slate-200/80 pt-16 sm:pt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Top : Brand à gauche + Colonnes à droite -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-14">
        <div class="lg:col-span-5 space-y-4">
          <a href="#top" class="inline-flex items-center" aria-label="Haut de page VYRTUO">
            <span class="vyrtuo-logo-mark vyrtuo-logo-md">VYRTUO</span>
          </a>
          <p class="text-sm text-slate-500 max-w-xs leading-relaxed">
            Inventaire et supervision de parc informatique.
          </p>
          <div class="pt-1">
            <a href="#devis" class="text-base font-medium text-slate-950 hover:text-indigo-600 transition-colors">
              Demander un devis sur mesure
            </a>
          </div>
        </div>

        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
          <nav aria-label="Navigation pied de page" class="space-y-3">
            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Navigation</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-800">
              <li><a href="#fonctionnalites" class="hover:text-indigo-600 transition-colors">Fonctionnalités</a></li>
              <li><a href="#apercu" class="hover:text-indigo-600 transition-colors">Aperçu</a></li>
              <li><a href="#fonctionnement" class="hover:text-indigo-600 transition-colors">Fonctionnement</a></li>
              <li><a href="#roles" class="hover:text-indigo-600 transition-colors">Rôles</a></li>
              <li><a href="#devis" class="hover:text-indigo-600 transition-colors">Devis</a></li>
            </ul>
          </nav>

          <div class="space-y-3">
            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Compatibilité</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-800">
              <li class="inline-flex items-center gap-2">
                <span>Français</span>
                <span class="w-1.5 h-1.5 bg-indigo-600 inline-block" aria-hidden="true"></span>
              </li>
              <li class="text-slate-500">Linux &amp; Windows</li>
              <li class="text-slate-500">Prometheus</li>
            </ul>
          </div>

          <div class="space-y-3">
            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Accès</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-600">
              <li><a href="index.php?page=login" class="hover:text-slate-950 transition-colors">Connexion</a></li>
              <li><a href="#devis" class="hover:text-slate-950 transition-colors">Demander un devis</a></li>
              <li>Projet BTS SIO</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Legal Line : Copyright + Pop-ups légales + Badge animé -->
      <div class="border-t border-slate-200/80 py-7 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-slate-500">
          <span class="inline-flex items-center gap-1.5">
            <span>© 2026</span>
            <span class="vyrtuo-logo-mark text-xs tracking-tight">VYRTUO</span>
            <span>— Projet BTS SIO.</span>
          </span>
          <button
            type="button"
            data-legal-modal="mentions"
            class="legal-trigger hover:text-slate-950 transition-colors"
          >
            Mentions légales
          </button>
          <button
            type="button"
            data-legal-modal="confidentialite"
            class="legal-trigger hover:text-slate-950 transition-colors"
          >
            Confidentialité et données
          </button>
          <button
            type="button"
            data-legal-modal="utilisation"
            class="legal-trigger hover:text-slate-950 transition-colors"
          >
            Conditions d'utilisation
          </button>
        </div>

        <a
          href="#devis"
          class="footer-pill-cta inline-flex items-center gap-3 px-3.5 py-2.5 text-slate-900 no-underline"
        >
          <span class="footer-pill-ring" aria-hidden="true"></span>
          <span class="w-7 h-7 rounded-lg bg-slate-950 text-white flex items-center justify-center shrink-0">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 2L2 7l10 5 10-5-10-5z" />
              <path d="M2 17l10 5 10-5" />
              <path d="M2 12l10 5 10-5" />
            </svg>
          </span>
          <span class="flex flex-col leading-tight">
            <span class="text-[11px] text-slate-500">Déployer sur votre parc ?</span>
            <span class="text-xs sm:text-sm font-semibold text-slate-950 inline-flex items-center gap-1.5">
              <span>Demander votre devis</span>
              <span class="vyrtuo-logo-mark text-xs sm:text-sm tracking-tight">VYRTUO</span>
            </span>
          </span>
          <span class="w-6 h-6 rounded-md border border-slate-200 flex items-center justify-center text-slate-600 ml-1" aria-hidden="true">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </span>
        </a>
      </div>
    </div>

    <!-- Big Logo Band : VYRTUO monumental fondu vers le bas -->
    <div class="w-full pt-4 pb-2 px-2 sm:px-6 text-center overflow-hidden">
      <div class="footer-big-band max-w-7xl mx-auto" aria-hidden="true">
        <div class="footer-big-wordmark">VYRTUO</div>
      </div>
    </div>
  </footer>

  <!-- Pop-up (modale) légale -->
  <div
    id="legal-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="legal-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-sm"
  >
    <div class="relative w-full max-w-2xl bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-5">
      <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
          <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 mb-1">Informations légales</p>
          <h3 id="legal-modal-title" class="text-xl sm:text-2xl font-bold tracking-tight text-slate-950"></h3>
        </div>
        <button
          type="button"
          id="close-legal-btn"
          aria-label="Fermer la fenêtre légale"
          class="btn-primary-dark shrink-0 px-4 py-2 rounded-full text-xs font-semibold transition-colors"
        >
          Fermer
        </button>
      </div>

      <div id="legal-modal-body" class="space-y-3 text-sm text-slate-600 leading-relaxed max-h-[65vh] overflow-y-auto pr-1"></div>
    </div>
  </div>

  <script>
    (function () {
      const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      // Fallback image introuvable
      window.handleMissingImage = function (imgEl) {
        if (!imgEl || imgEl.dataset.fallbackApplied === '1') return;
        imgEl.dataset.fallbackApplied = '1';

        const parent = imgEl.parentElement;
        const message = imgEl.dataset.fallbackText || 'Ajoute assets/img/dashboard.png';

        const placeholder = document.createElement('div');
        placeholder.className = 'w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-slate-100 via-white to-slate-100 border border-dashed border-slate-300 rounded-xl';
        placeholder.innerHTML =
          '<p class="text-sm sm:text-base font-mono text-slate-700">' +
          message.replace(/</g, '&lt;').replace(/>/g, '&gt;') +
          '</p>';

        if (parent) {
          parent.innerHTML = '';
          parent.appendChild(placeholder);
        }
      };

      // Navbar floue au scroll
      const navbar = document.getElementById('navbar');
      function updateNavbar() {
        if (!navbar) return;
        if (window.scrollY > 20) {
          navbar.classList.add('bg-white/80', 'backdrop-blur-xl', 'border-slate-200/80', 'shadow-sm');
          navbar.classList.remove('border-transparent');
        } else {
          navbar.classList.remove('bg-white/80', 'backdrop-blur-xl', 'border-slate-200/80', 'shadow-sm');
          navbar.classList.add('border-transparent');
        }
      }
      window.addEventListener('scroll', updateNavbar, { passive: true });
      updateNavbar();

      // Titre hero révélé mot par mot
      const heroTitle = document.getElementById('hero-title');
      if (heroTitle) {
        const rawText = (heroTitle.dataset.words || heroTitle.textContent || '').trim();
        const words = rawText.split(/\s+/);
        heroTitle.textContent = '';

        words.forEach((word, index) => {
          const span = document.createElement('span');
          span.className = 'hero-word';
          span.textContent = word;
          heroTitle.appendChild(span);

          if (index < words.length - 1) {
            heroTitle.appendChild(document.createTextNode(' '));
          }

          if (reducedMotion) {
            span.classList.add('is-visible');
          } else {
            setTimeout(() => {
              span.classList.add('is-visible');
            }, 90 + index * 65);
          }
        });
      }

      // Inclinaison 3D de la fenêtre navigateur à la souris
      const browserCard = document.getElementById('hero-browser');
      const perspectiveZone = browserCard ? browserCard.closest('.browser-perspective') : null;
      if (browserCard && perspectiveZone && !reducedMotion) {
        perspectiveZone.addEventListener('mousemove', function (e) {
          const rect = perspectiveZone.getBoundingClientRect();
          const normX = (e.clientX - rect.left) / rect.width - 0.5;
          const normY = (e.clientY - rect.top) / rect.height - 0.5;
          const rotY = normX * 15;
          const rotX = -normY * 11;
          browserCard.style.transform = `rotateY(${rotY.toFixed(2)}deg) rotateX(${rotX.toFixed(2)}deg)`;
        });

        perspectiveZone.addEventListener('mouseleave', function () {
          browserCard.style.transform = 'rotateY(-8deg) rotateX(4deg)';
        });
      }

      // Compteurs animés au passage à l'écran
      const counters = document.querySelectorAll('.counter');
      function animateCounter(el) {
        const target = parseInt(el.dataset.target || '0', 10);
        if (reducedMotion || target <= 0) {
          el.textContent = String(target);
          return;
        }
        const duration = 950;
        const start = performance.now();

        function step(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = String(Math.round(eased * target));
          if (progress < 1) {
            requestAnimationFrame(step);
          }
        }
        requestAnimationFrame(step);
      }

      // Apparition progressive au scroll + frise 3 étapes
      const revealEls = document.querySelectorAll('.reveal-item');
      const timelineFill = document.getElementById('timeline-fill');

      if (reducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        counters.forEach((el) => { el.textContent = el.dataset.target || '0'; });
        if (timelineFill) timelineFill.classList.add('is-drawn');
      } else {
        const revealObserver = new IntersectionObserver(
          (entries, obs) => {
            entries.forEach((entry) => {
              if (!entry.isIntersecting) return;
              const target = entry.target;
              target.classList.add('is-revealed');

              const counter = target.querySelector('.counter');
              if (counter && counter.dataset.counted !== '1') {
                counter.dataset.counted = '1';
                animateCounter(counter);
              }

              obs.unobserve(target);
            });
          },
          { threshold: 0.14 }
        );

        revealEls.forEach((el) => revealObserver.observe(el));

        if (timelineFill) {
          const timelineObserver = new IntersectionObserver(
            (entries, obs) => {
              entries.forEach((entry) => {
                if (entry.isIntersecting) {
                  timelineFill.classList.add('is-drawn');
                  obs.unobserve(entry.target);
                }
              });
            },
            { threshold: 0.25 }
          );
          timelineObserver.observe(timelineFill.parentElement || timelineFill);
        }
      }

      // Galerie d'onglets Aperçu + Lightbox
      const slides = [
        {
          label: 'Dashboard',
          src: 'assets/img/dashboard.png',
          fallback: 'Ajoute assets/img/dashboard.png',
          alt: 'Capture d\'écran de la vue Dashboard dans VYRTUO',
          caption: 'Dashboard — Vue globale et supervision'
        },
        {
          label: 'Machines',
          src: 'assets/img/liste.png',
          fallback: 'Ajoute assets/img/liste.png',
          alt: 'Capture d\'écran de la liste des machines dans VYRTUO',
          caption: 'Machines — Inventaire des postes du parc'
        },
        {
          label: 'Fiche',
          src: 'assets/img/fiche.png',
          fallback: 'Ajoute assets/img/fiche.png',
          alt: 'Capture d\'écran de la fiche détaillée d\'une machine dans VYRTUO',
          caption: 'Fiche — Matériel, système, réseau et logiciels'
        },
        {
          label: 'Groupes',
          src: 'assets/img/groupes.png',
          fallback: 'Ajoute assets/img/groupes.png',
          alt: 'Capture d\'écran de la gestion des groupes de machines dans VYRTUO',
          caption: 'Groupes — Organisation des machines par groupe'
        },
        {
          label: 'Utilisateurs',
          src: 'assets/img/utilisateurs.png',
          fallback: 'Ajoute assets/img/utilisateurs.png',
          alt: 'Capture d\'écran de la gestion des utilisateurs et des droits dans VYRTUO',
          caption: 'Utilisateurs — Comptes et rôles d\'accès'
        }
      ];

      let activeSlideIndex = 0;
      const tabs = document.querySelectorAll('.preview-tab');
      const stage = document.getElementById('preview-stage');
      const previewImg = document.getElementById('preview-img');
      const previewCaption = document.getElementById('preview-caption');

      function renderSlide(index, instant) {
        const slide = slides[index];
        if (!slide) return;
        activeSlideIndex = index;

        tabs.forEach((tab, idx) => {
          const selected = idx === index;
          tab.setAttribute('aria-selected', selected ? 'true' : 'false');
          if (selected) {
            tab.className = 'preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium btn-primary-dark transition-all';
          } else {
            tab.className = 'preview-tab btn-sheen px-4 py-2 rounded-full text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-all';
          }
        });

        const applyContent = () => {
          if (!previewImg || !previewCaption) return;
          const container = previewImg.parentElement;
          if (container && previewImg.dataset.fallbackApplied === '1') {
            container.innerHTML =
              '<img id="preview-img" src="" alt="" width="1280" height="800" loading="lazy" data-fallback-text="" onerror="handleMissingImage(this)" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">';
          }
          const currentImg = document.getElementById('preview-img');
          if (currentImg) {
            currentImg.dataset.fallbackApplied = '0';
            currentImg.dataset.fallbackText = slide.fallback;
            currentImg.alt = slide.alt;
            currentImg.src = slide.src;
          }
          previewCaption.textContent = slide.caption;
        };

        if (instant || reducedMotion || !stage) {
          applyContent();
          return;
        }

        stage.classList.add('is-switching');
        setTimeout(() => {
          applyContent();
          stage.classList.remove('is-switching');
        }, 160);
      }

      tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          const idx = parseInt(tab.dataset.tabIndex || '0', 10);
          renderSlide(idx, false);
        });
      });

      // Lightbox captures
      const lightbox = document.getElementById('lightbox');
      const openLightboxBtn = document.getElementById('open-lightbox-btn');
      const closeLightboxBtn = document.getElementById('close-lightbox-btn');
      const lightboxImg = document.getElementById('lightbox-img');
      const lightboxCaption = document.getElementById('lightbox-caption');

      function openLightbox() {
        const slide = slides[activeSlideIndex];
        if (!lightbox || !slide) return;

        const imgBox = lightboxImg ? lightboxImg.parentElement : null;
        if (imgBox) {
          imgBox.innerHTML =
            '<img id="lightbox-img" src="' + slide.src + '" alt="' + slide.alt.replace(/"/g, '&quot;') + '" width="1280" height="800" data-fallback-text="' + slide.fallback + '" onerror="handleMissingImage(this)" class="w-full h-full object-contain">';
        }
        if (lightboxCaption) {
          lightboxCaption.textContent = slide.caption;
        }

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        if (closeLightboxBtn) closeLightboxBtn.focus();
      }

      function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        if (openLightboxBtn) openLightboxBtn.focus();
      }

      if (openLightboxBtn) openLightboxBtn.addEventListener('click', openLightbox);
      if (closeLightboxBtn) closeLightboxBtn.addEventListener('click', closeLightbox);

      if (lightbox) {
        lightbox.addEventListener('click', (e) => {
          if (e.target === lightbox) closeLightbox();
        });
      }

      // Formulaire Demander votre devis
      const devisForm = document.getElementById('devis-form');
      const devisFeedback = document.getElementById('devis-feedback');
      if (devisForm && devisFeedback) {
        devisForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const nomInput = document.getElementById('devis-nom');
          const emailInput = document.getElementById('devis-email');
          const postesInput = document.getElementById('devis-postes');
          const osInput = document.getElementById('devis-os');

          const nom = nomInput ? nomInput.value.trim() : '';
          const email = emailInput ? emailInput.value.trim() : '';

          if (!nom || !email || !email.includes('@')) {
            devisFeedback.className = 'rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800';
            devisFeedback.textContent = 'Veuillez renseigner un nom et une adresse email valide.';
            devisFeedback.classList.remove('hidden');
            return;
          }

          const postes = postesInput ? postesInput.value : '';
          const os = osInput ? osInput.value : '';

          devisFeedback.className = 'rounded-2xl border border-indigo-200 bg-indigo-50/90 p-4 text-sm text-slate-900';
          devisFeedback.textContent =
            'Demande de devis préparée pour ' + nom + ' (' + email + ') — ' + postes + ', ' + os + '.';
          devisFeedback.classList.remove('hidden');
        });
      }

      // Pop-ups légales du footer
      const legalContents = {
        mentions: {
          title: 'Mentions légales',
          paragraphs: [
            'Éditeur : Projet VYRTUO réalisé dans le cadre du cursus BTS SIO.',
            'Objet du site : Application web d\'inventaire et de supervision de parc informatique (collecte des données matérielles, système et logicielles via SSH et API, stockage dans MariaDB, supervision avec Prometheus).',
            'Hébergement : Infrastructure d\'hébergement du projet (serveur Apache / PHP / MariaDB).'
          ]
        },
        confidentialite: {
          title: 'Confidentialité et données',
          paragraphs: [
            'Données collectées : informations techniques liées aux postes supervisés (système d\'exploitation, matériel, disques, interfaces réseau, logiciels installés et mesures de supervision) ainsi que les comptes d\'accès à l\'application.',
            'Accès et rôles : l\'accès à l\'interface de gestion est réservé aux utilisateurs authentifiés selon deux rôles : administrateur et utilisateur.',
            'Sécurité : les accès sont protégés par authentification, contrôle des droits par rôle et requêtes préparées vers la base de données.'
          ]
        },
        utilisation: {
          title: 'Conditions d\'utilisation',
          paragraphs: [
            'Périmètre d\'usage : l\'application VYRTUO est destinée au suivi et à la supervision du parc informatique autorisé.',
            'Responsabilité : les comptes administrateur disposent des droits de gestion des utilisateurs, groupes, exports CSV et suppressions de machines ; les comptes utilisateur disposent d\'un accès en consultation.'
          ]
        }
      };

      const legalModal = document.getElementById('legal-modal');
      const legalTitle = document.getElementById('legal-modal-title');
      const legalBody = document.getElementById('legal-modal-body');
      const closeLegalBtn = document.getElementById('close-legal-btn');
      let lastLegalTrigger = null;

      function openLegalModal(key, triggerEl) {
        const entry = legalContents[key];
        if (!entry || !legalModal || !legalTitle || !legalBody) return;
        lastLegalTrigger = triggerEl || null;

        legalTitle.textContent = entry.title;
        legalBody.innerHTML = '';
        entry.paragraphs.forEach((txt) => {
          const p = document.createElement('p');
          p.textContent = txt;
          legalBody.appendChild(p);
        });

        legalModal.classList.remove('hidden');
        legalModal.classList.add('flex');
        if (closeLegalBtn) closeLegalBtn.focus();
      }

      function closeLegalModal() {
        if (!legalModal) return;
        legalModal.classList.add('hidden');
        legalModal.classList.remove('flex');
        if (lastLegalTrigger) {
          lastLegalTrigger.focus();
          lastLegalTrigger = null;
        }
      }

      document.querySelectorAll('.legal-trigger').forEach((btn) => {
        btn.addEventListener('click', () => {
          openLegalModal(btn.dataset.legalModal || 'mentions', btn);
        });
      });

      if (closeLegalBtn) closeLegalBtn.addEventListener('click', closeLegalModal);
      if (legalModal) {
        legalModal.addEventListener('click', (e) => {
          if (e.target === legalModal) closeLegalModal();
        });
      }

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          if (lightbox && !lightbox.classList.contains('hidden')) {
            closeLightbox();
          } else if (legalModal && !legalModal.classList.contains('hidden')) {
            closeLegalModal();
          }
        }
      });
    })();
  </script>
</body>
</html>