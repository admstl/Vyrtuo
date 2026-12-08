<?php
$safeTitle = isset($page_title) ? (string)$page_title : 'VYRTUO - Inventaire et supervision de parc informatique';
$userConnected = !empty($isLoggedIn) || !empty($_SESSION['user']);
// Adresse qui reçoit les demandes de devis (à remplacer par la vraie adresse du projet)
$contactEmail = isset($contactEmail) ? (string)$contactEmail : 'contact@vyrtuo.fr';
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $e($safeTitle) ?></title>
  <meta name="description" content="VYRTUO centralise l'inventaire et la supervision d'un parc informatique Linux et Windows : collecte SSH, base MariaDB, graphiques Prometheus.">
  <meta name="theme-color" content="#0b1120">
  <script>
    document.documentElement.classList.add('js');
    // Défini dans le head : une image peut échouer avant que le script de fin de page soit exécuté
    window.handleMissingImage = function (img) {
      if (!img || img.dataset.fallbackApplied === '1') return;
      img.dataset.fallbackApplied = '1';
      var box = document.createElement('div');
      box.className = 'w-full h-full flex items-center justify-center p-6 text-center bg-gradient-to-br from-slate-100 via-white to-slate-100 border border-dashed border-slate-300 rounded-lg';
      var p = document.createElement('p');
      p.className = 'text-sm font-mono text-slate-600';
      p.textContent = img.dataset.fallbackText || 'Image introuvable';
      box.appendChild(p);
      img.hidden = true;
      img.insertAdjacentElement('afterend', box);
      img.fallbackBox = box;
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'],
            sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace']
          }
        }
      }
    };
  </script>
  <style>
    :root {
      --ink: #0b1120;
      --ink-soft: #1e293b;
      --accent: #2563eb;
      --accent-2: #0ea5e9;
      --signal: #10b981;
      --surface: rgba(255, 255, 255, 0.86);
      --line: rgba(11, 17, 32, 0.09);
      --line-strong: rgba(11, 17, 32, 0.22);
    }

    html { background: #fff; color: var(--ink); }
    body { margin: 0; overflow-x: hidden; font-family: "IBM Plex Sans", system-ui, sans-serif; }
    h1, h2, h3 { font-family: "Bricolage Grotesque", system-ui, sans-serif; }
    body.is-locked { overflow: hidden; }

    a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
      outline: 2px solid var(--accent);
      outline-offset: 3px;
    }

    .skip-link { position: absolute; left: 1rem; top: -4rem; z-index: 60; transition: top .2s; }
    .skip-link:focus { top: 1rem; }

    .card {
      background: var(--surface);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--line);
      border-radius: 0.875rem;
      box-shadow: 0 10px 30px -20px rgba(11, 17, 32, .18);
      transition: transform .35s cubic-bezier(.22,1,.36,1), border-color .25s, box-shadow .35s;
    }
    .card-hover:hover {
      border-color: var(--line-strong);
      transform: translateY(-4px);
      box-shadow: 0 22px 44px -20px rgba(37, 99, 235, .22);
    }

    .btn-dark { background: var(--ink); color: #fff; }
    .btn-dark:hover { background: var(--ink-soft); }

    .brand-gradient-text {
      background: linear-gradient(120deg, var(--ink) 30%, var(--accent) 75%, var(--accent-2) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .eyebrow {
      font-family: "JetBrains Mono", ui-monospace, monospace;
      font-size: .72rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--accent);
    }

    .status-dot { position: relative; width: .5rem; height: .5rem; border-radius: 999px; background: var(--signal); }
    .status-dot::after {
      content: ""; position: absolute; inset: 0; border-radius: inherit; background: var(--signal);
      animation: ping 2s cubic-bezier(0,0,.2,1) infinite;
    }
    @keyframes ping { 75%, 100% { transform: scale(2.4); opacity: 0; } }

    /* Fond du hero */
    .hero-grid {
      background-image:
        linear-gradient(to right, rgba(11,17,32,.05) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(11,17,32,.05) 1px, transparent 1px);
      background-size: 48px 48px;
      mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 35%, transparent 100%);
      -webkit-mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 35%, transparent 100%);
      animation: gridDrift 26s linear infinite;
    }
    @keyframes gridDrift { to { background-position: 48px 48px, 48px 48px; } }

    .halo-a { background: radial-gradient(circle, rgba(37,99,235,.16), transparent 70%); animation: haloA 13s ease-in-out infinite alternate; }
    .halo-b { background: radial-gradient(circle, rgba(14,165,233,.14), transparent 70%); animation: haloB 17s ease-in-out infinite alternate; }
    @keyframes haloA { from { transform: translate(-4%,-3%) scale(1); } to { transform: translate(6%,5%) scale(1.14); } }
    @keyframes haloB { from { transform: translate(4%,4%) scale(1.06); } to { transform: translate(-6%,-5%) scale(.94); } }

    /* Titre révélé mot par mot (uniquement si JS actif) */
    .js .hero-word { display: inline-block; opacity: 0; transform: translateY(18px); transition: opacity .6s cubic-bezier(.22,1,.36,1), transform .6s cubic-bezier(.22,1,.36,1); }
    .js .hero-word.is-visible { opacity: 1; transform: none; }

    /* Fenêtre 3D */
    .browser-perspective { perspective: 1400px; }
    .browser-float { animation: gentleFloat 6.5s ease-in-out infinite; }
    @keyframes gentleFloat { 0%,100% { translate: 0 0; } 50% { translate: 0 -12px; } }
    .browser-tilt {
      transform: rotateY(-8deg) rotateX(4deg);
      transform-style: preserve-3d;
      transition: transform .2s ease-out;
      box-shadow: 0 30px 70px -22px rgba(11,17,32,.28), 0 0 42px -14px rgba(37,99,235,.25);
    }

    .btn-sheen { position: relative; overflow: hidden; }
    .btn-sheen::after {
      content: ""; position: absolute; top: -40%; left: -120%; width: 65%; height: 180%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.26), transparent);
      transform: skewX(-22deg); transition: left .65s cubic-bezier(.22,1,.36,1); pointer-events: none;
    }
    .btn-sheen:hover::after { left: 150%; }

    .sparkline-path { stroke-dasharray: 240; animation: sparkDash 4.2s ease-in-out infinite alternate; }
    @keyframes sparkDash { from { stroke-dashoffset: 42; } to { stroke-dashoffset: 0; } }

    /* Apparition au scroll (uniquement si JS actif, sinon contenu visible) */
    .js .reveal-item { opacity: 0; transform: translateY(24px); transition: opacity .65s cubic-bezier(.22,1,.36,1), transform .65s cubic-bezier(.22,1,.36,1); transition-delay: var(--stagger, 0ms); }
    .js .reveal-item.is-revealed { opacity: 1; transform: none; }

    .js .timeline-line-fill { transform: scaleX(0); transform-origin: left center; transition: transform .9s cubic-bezier(.22,1,.36,1); }
    .js .timeline-line-fill.is-drawn { transform: scaleX(1); }

    .marquee-track { display: flex; width: max-content; animation: marquee 26s linear infinite; }
    .marquee-wrapper:hover .marquee-track { animation-play-state: paused; }
    .marquee-wrapper {
      mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
      -webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
    }
    @keyframes marquee { to { transform: translateX(-50%); } }

    .preview-stage { transition: opacity .25s, transform .25s; }
    .preview-stage.is-switching { opacity: 0; transform: translateY(8px) scale(.99); }

    .nav-link { position: relative; }
    .nav-link.is-active { color: var(--ink); }
    .nav-link.is-active::after {
      content: ""; position: absolute; left: 0; right: 0; bottom: -6px; height: 2px; border-radius: 2px; background: var(--accent);
    }

    /* CTA footer avec anneau animé */
    .footer-pill-cta { position: relative; overflow: hidden; isolation: isolate; border-radius: 12px; background: rgba(11,17,32,.03); transition: transform .25s, background-color .25s; }
    .footer-pill-cta:hover { transform: translateY(-2px); background: rgba(11,17,32,.05); }
    .footer-pill-ring {
      position: absolute; inset: 0; border-radius: 12px; padding: 1px; pointer-events: none; overflow: hidden;
      background: rgba(11,17,32,.12);
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor; mask-composite: exclude;
    }
    .footer-pill-ring::before {
      content: ""; position: absolute; left: 50%; top: 50%; width: max(260%, 420px); aspect-ratio: 1;
      transform: translate(-50%,-50%);
      background: conic-gradient(from 0deg, transparent 0deg, transparent 250deg, var(--accent-2) 315deg, var(--accent) 345deg, transparent 360deg);
      animation: ringSpin 5s linear infinite;
    }
    @keyframes ringSpin { to { transform: translate(-50%,-50%) rotate(360deg); } }

    .footer-big-band {
      mask-image: linear-gradient(to bottom, #000 0%, rgba(0,0,0,.58) 46%, transparent 93%);
      -webkit-mask-image: linear-gradient(to bottom, #000 0%, rgba(0,0,0,.58) 46%, transparent 93%);
    }
    .footer-big-wordmark {
      font-family: "Bricolage Grotesque", system-ui, sans-serif;
      font-size: clamp(4.8rem, 18.5vw, 17.5rem); line-height: .82; letter-spacing: -.055em; font-weight: 800;
      background: linear-gradient(105deg, rgba(11,17,32,.14) 0%, rgba(37,99,235,.24) 50%, rgba(14,165,233,.22) 75%, rgba(11,17,32,.14) 100%);
      background-size: 220% 220%;
      -webkit-background-clip: text; background-clip: text; color: transparent;
      animation: wordShift 10s ease-in-out infinite alternate; user-select: none;
    }
    @keyframes wordShift { from { background-position: 0% 50%; } to { background-position: 100% 50%; } }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { animation: none !important; }
      .js .hero-word, .js .reveal-item, .js .timeline-line-fill, .preview-stage, .browser-tilt, .card, .btn-sheen::after {
        opacity: 1 !important; transform: none !important; transition: none !important;
      }
    }
  </style>
</head>
<body class="antialiased bg-white text-slate-900 selection:bg-blue-600/20 selection:text-slate-950">

  <a href="#contenu" class="skip-link btn-dark px-4 py-2 rounded-lg text-sm font-semibold">Aller au contenu</a>

  <!-- 1. Navbar fixe -->
  <header id="navbar" class="fixed top-0 inset-x-0 z-40 transition-all duration-300 border-b border-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
      <a href="#top" class="font-display font-extrabold tracking-tighter text-xl text-slate-950" aria-label="Accueil VYRTUO">
        VYRTUO<span class="text-blue-600">.</span>
      </a>

      <nav class="hidden md:flex items-center gap-7 text-sm text-slate-600" aria-label="Navigation principale">
        <a href="#fonctionnalites" class="nav-link hover:text-slate-950 transition-colors">Fonctionnalités</a>
        <a href="#apercu" class="nav-link hover:text-slate-950 transition-colors">Aperçu</a>
        <a href="#fonctionnement" class="nav-link hover:text-slate-950 transition-colors">Fonctionnement</a>
        <a href="#roles" class="nav-link hover:text-slate-950 transition-colors">Rôles</a>
        <a href="#devis" class="nav-link hover:text-slate-950 transition-colors">Devis</a>
      </nav>

      <div class="flex items-center gap-2 sm:gap-3">
        <?php if ($userConnected): ?>
          <a href="index.php?page=dashboard" class="btn-sheen btn-dark inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            <span class="status-dot" aria-hidden="true"></span>
            Mon espace
          </a>
        <?php else: ?>
          <a href="index.php?page=login" class="btn-sheen btn-dark inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            Se connecter
          </a>
        <?php endif; ?>

        <button
          type="button"
          id="menu-btn"
          class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 bg-white/80 text-slate-800"
          aria-controls="mobile-menu"
          aria-expanded="false"
          aria-label="Ouvrir le menu"
        >
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h10" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Menu mobile -->
    <nav id="mobile-menu" class="md:hidden hidden border-t border-slate-200/80 bg-white/95 backdrop-blur-xl" aria-label="Navigation mobile">
      <ul class="max-w-7xl mx-auto px-4 py-3 flex flex-col text-base font-medium text-slate-800">
        <li><a href="#fonctionnalites" class="block py-2.5">Fonctionnalités</a></li>
        <li><a href="#apercu" class="block py-2.5">Aperçu</a></li>
        <li><a href="#fonctionnement" class="block py-2.5">Fonctionnement</a></li>
        <li><a href="#roles" class="block py-2.5">Rôles</a></li>
        <li><a href="#devis" class="block py-2.5">Devis</a></li>
      </ul>
    </nav>
  </header>

  <main id="top">
    <!-- 2. Hero -->
    <section class="relative pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden bg-white">
      <div class="hero-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>
      <div class="halo-a absolute -top-24 -left-20 w-[28rem] h-[28rem] rounded-full pointer-events-none" aria-hidden="true"></div>
      <div class="halo-b absolute top-12 right-0 w-[30rem] h-[30rem] rounded-full pointer-events-none" aria-hidden="true"></div>

      <div id="contenu" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
        <div class="lg:col-span-6 space-y-6">
          <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-md border border-slate-200 bg-white/80 font-mono text-[11px] uppercase tracking-wider text-slate-700">
            <span class="status-dot" aria-hidden="true"></span>
            Supervision et inventaire centralisé
          </div>

          <h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-[4.1rem] font-extrabold tracking-tight leading-[1.02] brand-gradient-text">
            Maîtrisez votre parc informatique en un coup d'œil
          </h1>

          <p class="text-lg sm:text-xl text-slate-600 max-w-xl leading-relaxed">
            Inventaire matériel et logiciel, état des postes et métriques CPU, RAM, disques et réseau, réunis dans une seule interface web.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a
              href="<?= $userConnected ? 'index.php?page=dashboard' : 'index.php?page=login' ?>"
              class="btn-sheen btn-dark inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg text-sm sm:text-base font-semibold transition-colors shadow-lg shadow-slate-950/15"
            >
              <?= $userConnected ? 'Ouvrir le dashboard' : 'Se connecter' ?>
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </a>
            <a
              href="#devis"
              class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-sm sm:text-base font-semibold text-slate-900 border border-slate-300 bg-white/80 hover:border-slate-900 transition-colors"
            >
              Demander un devis
            </a>
          </div>

          <div class="pt-4 flex items-center gap-4 text-xs text-slate-500">
            <div class="card px-3.5 py-2.5 flex items-center gap-3">
              <svg width="88" height="28" viewBox="0 0 88 28" fill="none" aria-hidden="true">
                <defs>
                  <linearGradient id="vyrtuoSparkGrad" x1="0" y1="0" x2="88" y2="0" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#2563eb" />
                    <stop offset="100%" stop-color="#0ea5e9" />
                  </linearGradient>
                </defs>
                <path class="sparkline-path" d="M2 22 C 16 20, 22 8, 34 12 C 46 16, 54 5, 66 9 C 74 12, 80 6, 86 4" stroke="url(#vyrtuoSparkGrad)" stroke-width="2.4" stroke-linecap="round" />
              </svg>
              <div>
                <div class="text-slate-900 font-medium">Activité des postes</div>
                <div class="font-mono text-[10px] text-slate-500">illustration décorative</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Capture du dashboard dans une fausse fenêtre de navigateur -->
        <div class="lg:col-span-6 browser-perspective">
          <div class="browser-float">
            <div id="hero-browser" class="browser-tilt card overflow-hidden bg-white">
              <div class="px-4 py-3 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2" aria-hidden="true">
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                  <span class="w-3 h-3 rounded-full bg-slate-300"></span>
                </div>
                <div class="flex-1 max-w-md mx-auto px-3 py-1 rounded-md bg-white border border-slate-200 font-mono text-[11px] text-slate-500 text-center truncate">
                  vyrtuo / index.php?page=dashboard
                </div>
                <span class="w-10" aria-hidden="true"></span>
              </div>
              <div class="p-3 sm:p-4 bg-slate-50/60">
                <div class="aspect-[16/10] w-full rounded-lg overflow-hidden bg-slate-100 border border-slate-200/80">
                  <img
                    src="assets/img/dashboard.png"
                    alt="Capture du tableau de bord VYRTUO affichant l'état du parc et les graphiques"
                    width="1280" height="800"
                    fetchpriority="high"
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

    <!-- 3. Bandeau de faits (valeurs réelles dans le HTML, animées si JS) -->
    <section aria-label="Chiffres et faits clés" class="py-10 border-y border-slate-200/80 bg-slate-50/70">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
          <?php
          $facts = [
              ['2', 'OS', 'Linux et Windows pris en charge', 'text-slate-950'],
              ['30', 'min', 'Collecte automatique des inventaires', 'text-blue-600'],
              ['30', 's', 'Rafraîchissement des graphiques', 'text-sky-600'],
              ['2', 'rôles', 'Administrateur et utilisateur', 'text-slate-950'],
          ];
          foreach ($facts as $i => [$value, $unit, $label, $color]):
          ?>
            <div class="card p-5 sm:p-6 reveal-item flex flex-col" style="--stagger: <?= $i * 90 ?>ms;">
              <dt class="order-2 mt-2 text-sm text-slate-600"><?= $e($label) ?></dt>
              <dd class="font-display text-3xl sm:text-4xl font-bold tracking-tight <?= $color ?>">
                <span class="counter" data-target="<?= $e($value) ?>"><?= $e($value) ?></span>
                <span class="text-xl sm:text-2xl"><?= $e($unit) ?></span>
              </dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </section>

    <!-- 4. Fonctionnalités -->
    <section id="fonctionnalites" class="py-24 sm:py-28 bg-white scroll-mt-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14 reveal-item">
          <p class="eyebrow mb-3">// Fonctionnalités</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
            Tout le parc centralisé dans une interface claire
          </h2>
        </div>

        <?php
        $features = [
            ['Dashboard en direct', "Suivi de l'état des postes et des mesures CPU, RAM, disques et réseau.", '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13h4l3-7 4 14 3-7h4" />'],
            ["Fiche détaillée d'une machine", 'Consultation complète du matériel, de la RAM, des disques, du réseau et des logiciels installés.', '<rect x="4" y="4" width="16" height="16" rx="2" /><path stroke-linecap="round" d="M9 9h6M9 13h6M9 17h4" />'],
            ['Recherche et filtres', 'Retrouvez rapidement un poste ou un logiciel grâce à la recherche et aux filtres dédiés.', '<circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="M21 21l-4.35-4.35" />'],
            ['Groupes de machines', "Organisez les postes par groupes pour structurer l'inventaire du parc.", '<rect x="3" y="4" width="8" height="7" rx="1.5" /><rect x="13" y="4" width="8" height="7" rx="1.5" /><rect x="3" y="14" width="18" height="6" rx="1.5" />'],
            ['Export CSV', "Exportez les données d'inventaire au format CSV pour vos suivis et rapports.", '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16" />'],
            ['Gestion des utilisateurs et des droits', 'Contrôle des accès selon les rôles administrateur et utilisateur.', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V7l7-4z" />'],
        ];
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-slate-200/80 border border-slate-200/80 rounded-2xl overflow-hidden">
          <?php foreach ($features as $i => [$title, $text, $icon]): ?>
            <article class="group bg-white p-7 sm:p-8 flex flex-col gap-4 reveal-item hover:bg-slate-50/80 transition-colors" style="--stagger: <?= $i * 70 ?>ms;">
              <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-lg bg-blue-600/[0.07] border border-blue-600/20 flex items-center justify-center text-blue-700 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                  <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><?= $icon ?></svg>
                </div>
                <span class="font-mono text-xs text-slate-400" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
              </div>
              <h3 class="text-xl font-semibold tracking-tight text-slate-950"><?= $e($title) ?></h3>
              <p class="text-sm text-slate-600 leading-relaxed"><?= $e($text) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 5. Aperçu (onglets + lightbox) -->
    <section id="apercu" class="py-24 sm:py-28 bg-slate-50/70 border-y border-slate-200/80 scroll-mt-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal-item">
          <div>
            <p class="eyebrow mb-3">// Aperçu</p>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">Les écrans clés de l'application</h2>
          </div>

          <div role="tablist" aria-label="Écrans de l'application VYRTUO" class="flex flex-wrap gap-1 p-1 rounded-xl bg-white border border-slate-200">
            <?php foreach (['Dashboard', 'Machines', 'Fiche', 'Groupes', 'Utilisateurs'] as $i => $label): ?>
              <button
                type="button"
                role="tab"
                id="tab-<?= $i ?>"
                aria-controls="preview-panel"
                aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                tabindex="<?= $i === 0 ? '0' : '-1' ?>"
                data-tab-index="<?= $i ?>"
                class="preview-tab px-3.5 py-2 rounded-lg text-sm font-medium transition-colors aria-selected:bg-slate-950 aria-selected:text-white text-slate-600 hover:text-slate-950"
              ><?= $e($label) ?></button>
            <?php endforeach; ?>
          </div>
        </div>

        <div id="preview-panel" role="tabpanel" aria-labelledby="tab-0" class="card p-3 sm:p-5 bg-white reveal-item">
          <div id="preview-stage" class="preview-stage">
            <button
              type="button"
              id="open-lightbox-btn"
              class="group relative block w-full aspect-[16/10] rounded-lg overflow-hidden bg-slate-100 border border-slate-200 text-left"
              aria-label="Agrandir la capture d'écran en plein écran"
              aria-haspopup="dialog"
            >
              <img
                id="preview-img"
                src="assets/img/dashboard.png"
                alt="Aperçu de l'écran Dashboard de VYRTUO"
                width="1280" height="800"
                loading="lazy"
                data-fallback-text="Ajoute assets/img/dashboard.png"
                onerror="handleMissingImage(this)"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
              >
            </button>
          </div>

          <div class="mt-4 px-1 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
            <span id="preview-caption" class="text-slate-900 font-medium">Dashboard - Vue globale et supervision</span>
            <span class="font-mono text-xs">clic = plein écran · ← → pour changer d'onglet</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. Comment ça marche -->
    <section id="fonctionnement" class="py-24 sm:py-28 bg-white scroll-mt-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-16 reveal-item">
          <p class="eyebrow mb-3">// Fonctionnement</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">Comment ça marche en 3 étapes</h2>
        </div>

        <?php
        $steps = [
            ['Collecte par SSH (Linux et Windows)', 'Récupération automatique des informations matérielles, système et logicielles sur les postes Linux et Windows.', 'ssh'],
            ['API et base MariaDB', "Les données collectées sont transmises à l'API et enregistrées dans la base MariaDB.", 'api → db'],
            ['Interface web et graphiques Prometheus', "Visualisation de l'inventaire dans l'interface web et supervision des métriques avec Prometheus.", 'web'],
        ];
        ?>
        <div class="relative">
          <div class="hidden md:block absolute top-[1.375rem] left-[1.375rem] right-[1.375rem] h-0.5 bg-slate-200" aria-hidden="true">
            <div id="timeline-fill" class="timeline-line-fill h-full w-full bg-gradient-to-r from-blue-600 to-sky-500"></div>
          </div>

          <ol class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <?php foreach ($steps as $i => [$title, $text, $tag]): ?>
              <li class="reveal-item" style="--stagger: <?= $i * 130 ?>ms;">
                <div class="w-11 h-11 rounded-lg bg-slate-950 text-white font-display font-bold flex items-center justify-center mb-6 relative">
                  <?= $i + 1 ?>
                </div>
                <div class="card card-hover p-7">
                  <span class="inline-block mb-3 px-2 py-0.5 rounded bg-slate-100 font-mono text-[11px] text-slate-600"><?= $e($tag) ?></span>
                  <h3 class="text-xl font-semibold tracking-tight text-slate-950 mb-2"><?= $e($title) ?></h3>
                  <p class="text-sm text-slate-600 leading-relaxed"><?= $e($text) ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>
    </section>

    <!-- 7. Rôles -->
    <section id="roles" class="py-24 sm:py-28 bg-slate-50/70 border-y border-slate-200/80 scroll-mt-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14 reveal-item">
          <p class="eyebrow mb-3">// Rôles</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">Deux niveaux d'accès adaptés aux besoins</h2>
        </div>

        <?php
        $perms = [
            ['Dashboard et graphiques', true, true],
            ['Liste des machines et recherche', true, true],
            ['Fiche détaillée', true, true],
            ['Gestion des groupes', true, false],
            ['Export CSV', true, false],
            ['Suppression de machines', true, false],
            ['Gestion des utilisateurs', true, false],
        ];
        ?>
        <div class="card bg-white overflow-hidden reveal-item">
          <table class="w-full text-left text-sm">
            <caption class="sr-only">Droits par rôle</caption>
            <thead>
              <tr class="border-b border-slate-200">
                <th scope="col" class="p-4 sm:p-6 font-mono text-[11px] uppercase tracking-wider text-slate-500 font-medium">Action</th>
                <th scope="col" class="p-4 sm:p-6 w-32 sm:w-44">
                  <span class="block font-display text-lg font-bold text-slate-950">Administrateur</span>
                  <span class="block text-xs font-normal text-slate-500">Accès complet</span>
                </th>
                <th scope="col" class="p-4 sm:p-6 w-32 sm:w-44">
                  <span class="block font-display text-lg font-bold text-slate-950">Utilisateur</span>
                  <span class="block text-xs font-normal text-slate-500">Consultation</span>
                </th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($perms as [$label, $admin, $user]): ?>
                <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50/70 transition-colors">
                  <th scope="row" class="p-4 sm:px-6 font-medium text-slate-800"><?= $e($label) ?></th>
                  <?php foreach ([$admin, $user] as $ok): ?>
                    <td class="p-4 sm:px-6">
                      <?php if ($ok): ?>
                        <span class="inline-flex items-center gap-1.5 text-emerald-700"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg><span class="sr-only">Oui</span></span>
                      <?php else: ?>
                        <span class="inline-flex items-center text-slate-300"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 12h12" /></svg><span class="sr-only">Non</span></span>
                      <?php endif; ?>
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- 8. Technologies -->
    <section aria-label="Technologies utilisées" class="py-16 overflow-hidden bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <p class="eyebrow !text-slate-500">// Technologies</p>
      </div>
      <div class="marquee-wrapper relative w-full overflow-hidden">
        <div class="marquee-track items-center gap-3 px-2">
          <?php
          $technologies = ['PHP', 'MariaDB', 'Prometheus', 'Tailwind CSS', 'Chart.js', 'Proxmox', 'Apache'];
          for ($pass = 0; $pass < 2; $pass++):
              foreach ($technologies as $tech):
          ?>
            <span class="shrink-0 px-5 py-2.5 rounded-lg border border-slate-200 bg-white font-mono text-sm text-slate-700"<?= $pass === 1 ? ' aria-hidden="true"' : '' ?>>
              <?= $e($tech) ?>
            </span>
          <?php
              endforeach;
          endfor;
          ?>
        </div>
      </div>
    </section>

    <!-- 9. Devis -->
    <section id="devis" class="py-24 sm:py-28 bg-slate-950 text-white relative overflow-hidden scroll-mt-20">
      <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: linear-gradient(to right, #fff 1px, transparent 1px), linear-gradient(to bottom, #fff 1px, transparent 1px); background-size: 48px 48px;" aria-hidden="true"></div>
      <div class="absolute -left-24 top-1/3 w-96 h-96 rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(37,99,235,.35), transparent 70%);" aria-hidden="true"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 space-y-5 reveal-item">
          <p class="eyebrow !text-sky-400">// Offre &amp; déploiement</p>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">Demander votre devis</h2>
          <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
            Déployez VYRTUO sur votre parc informatique (Linux et Windows) avec collecte automatique toutes les 30 minutes, graphiques rafraîchis toutes les 30 secondes et gestion des rôles administrateur et utilisateur.
          </p>
          <ul class="space-y-3 pt-2 text-sm text-slate-200">
            <?php foreach (['Dashboard en direct et fiche machine détaillée', 'Groupes de machines, recherche, filtres et export CSV', 'Gestion des utilisateurs et des droits'] as $item): ?>
              <li class="flex items-start gap-3">
                <svg class="w-4 h-4 mt-0.5 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                <?= $e($item) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="lg:col-span-7 reveal-item" style="--stagger: 120ms;">
          <form id="devis-form" class="rounded-2xl p-6 sm:p-8 bg-white text-slate-950 space-y-5 shadow-2xl shadow-black/40" data-contact="<?= $e($contactEmail) ?>" novalidate>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="devis-nom" class="block text-xs font-semibold text-slate-600 mb-2">Nom / Organisation <span class="text-rose-600" aria-hidden="true">*</span></label>
                <input id="devis-nom" name="nom" type="text" required autocomplete="organization" placeholder="Entreprise ou établissement"
                  class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-slate-950 focus:bg-white focus:outline-none transition-colors aria-[invalid=true]:border-rose-500">
              </div>
              <div>
                <label for="devis-email" class="block text-xs font-semibold text-slate-600 mb-2">Email professionnel <span class="text-rose-600" aria-hidden="true">*</span></label>
                <input id="devis-email" name="email" type="email" required autocomplete="email" placeholder="contact@exemple.fr"
                  class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-slate-950 focus:bg-white focus:outline-none transition-colors aria-[invalid=true]:border-rose-500">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="devis-postes" class="block text-xs font-semibold text-slate-600 mb-2">Taille du parc</label>
                <select id="devis-postes" name="postes" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-slate-950 focus:bg-white focus:outline-none transition-colors">
                  <option>1 à 50 machines</option>
                  <option>51 à 200 machines</option>
                  <option>201 à 500 machines</option>
                  <option>Plus de 500 machines</option>
                </select>
              </div>
              <div>
                <label for="devis-os" class="block text-xs font-semibold text-slate-600 mb-2">Environnement cible</label>
                <select id="devis-os" name="os" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-slate-950 focus:bg-white focus:outline-none transition-colors">
                  <option>Linux et Windows</option>
                  <option>Linux uniquement</option>
                  <option>Windows uniquement</option>
                </select>
              </div>
            </div>

            <div>
              <label for="devis-message" class="block text-xs font-semibold text-slate-600 mb-2">Besoins ou précisions</label>
              <textarea id="devis-message" name="message" rows="3" placeholder="Décrivez votre infrastructure, vos groupes de machines ou vos besoins..."
                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-slate-950 focus:bg-white focus:outline-none transition-colors"></textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
              <button type="submit" class="btn-sheen btn-dark inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-lg text-sm font-semibold transition-colors">
                Préparer la demande
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
              </button>
              <p class="text-xs text-slate-500">Ouvre votre messagerie avec la demande pré-remplie.</p>
            </div>

            <div id="devis-feedback" role="status" aria-live="polite" class="hidden"></div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="w-full bg-white border-t border-slate-200/80 pt-16 sm:pt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-14">
        <div class="lg:col-span-5 space-y-4">
          <a href="#top" class="inline-flex font-display font-extrabold tracking-tighter text-2xl text-slate-950">
            VYRTUO<span class="text-blue-600">.</span>
          </a>
          <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Inventaire et supervision de parc informatique.</p>
          <a href="#devis" class="inline-block text-base font-medium text-slate-950 hover:text-blue-600 transition-colors">Demander un devis sur mesure</a>
        </div>

        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
          <nav aria-label="Navigation pied de page" class="space-y-3">
            <div class="font-mono text-[11px] uppercase tracking-widest text-slate-400">Navigation</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-800">
              <li><a href="#fonctionnalites" class="hover:text-blue-600 transition-colors">Fonctionnalités</a></li>
              <li><a href="#apercu" class="hover:text-blue-600 transition-colors">Aperçu</a></li>
              <li><a href="#fonctionnement" class="hover:text-blue-600 transition-colors">Fonctionnement</a></li>
              <li><a href="#roles" class="hover:text-blue-600 transition-colors">Rôles</a></li>
              <li><a href="#devis" class="hover:text-blue-600 transition-colors">Devis</a></li>
            </ul>
          </nav>

          <div class="space-y-3">
            <div class="font-mono text-[11px] uppercase tracking-widest text-slate-400">Compatibilité</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-500">
              <li class="text-slate-800">Français</li>
              <li>Linux &amp; Windows</li>
              <li>Prometheus</li>
            </ul>
          </div>

          <div class="space-y-3">
            <div class="font-mono text-[11px] uppercase tracking-widest text-slate-400">Accès</div>
            <ul class="space-y-2.5 text-sm font-medium text-slate-600">
              <li><a href="index.php?page=login" class="hover:text-slate-950 transition-colors">Connexion</a></li>
              <li><a href="#devis" class="hover:text-slate-950 transition-colors">Demander un devis</a></li>
              <li>Projet BTS SIO</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="border-t border-slate-200/80 py-7 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-slate-500">
          <span>© <?= date('Y') ?> VYRTUO - Projet BTS SIO.</span>
          <button type="button" data-legal-modal="mentions" class="legal-trigger hover:text-slate-950 transition-colors" aria-haspopup="dialog">Mentions légales</button>
          <button type="button" data-legal-modal="confidentialite" class="legal-trigger hover:text-slate-950 transition-colors" aria-haspopup="dialog">Confidentialité et données</button>
          <button type="button" data-legal-modal="utilisation" class="legal-trigger hover:text-slate-950 transition-colors" aria-haspopup="dialog">Conditions d'utilisation</button>
        </div>

        <a href="#devis" class="footer-pill-cta inline-flex items-center gap-3 px-3.5 py-2.5 text-slate-900">
          <span class="footer-pill-ring" aria-hidden="true"></span>
          <span class="w-7 h-7 rounded-md bg-slate-950 text-white flex items-center justify-center shrink-0" aria-hidden="true">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z" /><path d="M2 17l10 5 10-5" /><path d="M2 12l10 5 10-5" /></svg>
          </span>
          <span class="flex flex-col leading-tight">
            <span class="text-[11px] text-slate-500">Déployer sur votre parc ?</span>
            <span class="text-xs sm:text-sm font-semibold text-slate-950">Demander votre devis VYRTUO</span>
          </span>
        </a>
      </div>
    </div>

    <div class="w-full pt-4 pb-2 px-2 sm:px-6 text-center overflow-hidden">
      <div class="footer-big-band max-w-7xl mx-auto" aria-hidden="true">
        <div class="footer-big-wordmark">VYRTUO</div>
      </div>
    </div>
  </footer>

  <!-- Lightbox -->
  <div id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-caption"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-8 bg-slate-950/85 backdrop-blur-md">
    <div class="relative w-full max-w-6xl bg-white rounded-2xl p-3 sm:p-5 border border-slate-200 shadow-2xl">
      <div class="flex items-center justify-between gap-4 pb-3 mb-3 border-b border-slate-200">
        <p id="lightbox-caption" class="text-sm sm:text-base font-medium text-slate-950"></p>
        <div class="flex items-center gap-2">
          <button type="button" id="lightbox-prev" class="w-9 h-9 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50" aria-label="Capture précédente">←</button>
          <button type="button" id="lightbox-next" class="w-9 h-9 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50" aria-label="Capture suivante">→</button>
          <button type="button" id="close-lightbox-btn" class="btn-dark px-3.5 py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors">Fermer (Échap)</button>
        </div>
      </div>
      <div id="lightbox-img-box" class="aspect-[16/10] w-full rounded-lg overflow-hidden bg-slate-100"></div>
    </div>
  </div>

  <!-- Modale légale -->
  <div id="legal-modal" role="dialog" aria-modal="true" aria-labelledby="legal-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-sm">
    <div class="relative w-full max-w-2xl bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-5">
      <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
          <p class="eyebrow mb-1">Informations légales</p>
          <h3 id="legal-modal-title" class="text-xl sm:text-2xl font-bold tracking-tight text-slate-950"></h3>
        </div>
        <button type="button" id="close-legal-btn" class="btn-dark shrink-0 px-4 py-2 rounded-lg text-xs font-semibold transition-colors">Fermer</button>
      </div>
      <div id="legal-modal-body" class="space-y-3 text-sm text-slate-600 leading-relaxed max-h-[65vh] overflow-y-auto pr-1"></div>
    </div>
  </div>

  <script>
    (function () {
      const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const $ = (id) => document.getElementById(id);

      function setImage(img, src, alt, fallback) {
        if (img.fallbackBox) { img.fallbackBox.remove(); img.fallbackBox = null; }
        img.hidden = false;
        img.dataset.fallbackApplied = '0';
        img.dataset.fallbackText = fallback;
        img.alt = alt;
        img.src = src;
      }

      // Verrouillage du scroll + piège à focus pour les modales
      let openDialog = null;
      let returnFocus = null;
      function focusables(el) {
        return Array.from(el.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])'))
          .filter((n) => !n.hidden && n.offsetParent !== null);
      }
      function showDialog(dialog, initialFocus, trigger) {
        returnFocus = trigger || document.activeElement;
        dialog.classList.remove('hidden');
        dialog.classList.add('flex');
        document.body.classList.add('is-locked');
        openDialog = dialog;
        (initialFocus || focusables(dialog)[0] || dialog).focus();
      }
      function hideDialog() {
        if (!openDialog) return;
        openDialog.classList.add('hidden');
        openDialog.classList.remove('flex');
        document.body.classList.remove('is-locked');
        openDialog = null;
        if (returnFocus && returnFocus.focus) returnFocus.focus();
        returnFocus = null;
      }
      [$('lightbox'), $('legal-modal')].forEach((d) => {
        if (d) d.addEventListener('click', (e) => { if (e.target === d) hideDialog(); });
      });

      document.addEventListener('keydown', (e) => {
        if (openDialog) {
          if (e.key === 'Escape') { hideDialog(); return; }
          if (e.key === 'Tab') {
            const f = focusables(openDialog);
            if (!f.length) return;
            const first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
          }
          if (openDialog === $('lightbox') && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
            stepSlide(e.key === 'ArrowRight' ? 1 : -1, true);
          }
          return;
        }
        if (e.key === 'Escape') closeMenu();
      });

      // Navbar au scroll
      const navbar = $('navbar');
      function updateNavbar() {
        const scrolled = window.scrollY > 20;
        navbar.classList.toggle('bg-white/80', scrolled);
        navbar.classList.toggle('backdrop-blur-xl', scrolled);
        navbar.classList.toggle('border-slate-200/80', scrolled);
        navbar.classList.toggle('border-transparent', !scrolled);
      }
      window.addEventListener('scroll', updateNavbar, { passive: true });
      updateNavbar();

      // Menu mobile
      const menuBtn = $('menu-btn');
      const mobileMenu = $('mobile-menu');
      function closeMenu() {
        if (!mobileMenu || mobileMenu.classList.contains('hidden')) return;
        mobileMenu.classList.add('hidden');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.setAttribute('aria-label', 'Ouvrir le menu');
        navbar.classList.remove('bg-white');
      }
      if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
          const open = mobileMenu.classList.toggle('hidden') === false;
          menuBtn.setAttribute('aria-expanded', String(open));
          menuBtn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
          navbar.classList.toggle('bg-white', open);
        });
        mobileMenu.querySelectorAll('a').forEach((a) => a.addEventListener('click', closeMenu));
      }

      // Lien actif dans la navbar selon la section visible
      const navLinks = document.querySelectorAll('.nav-link');
      if ('IntersectionObserver' in window && navLinks.length) {
        const spy = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((l) => {
              const active = l.getAttribute('href') === '#' + entry.target.id;
              l.classList.toggle('is-active', active);
              if (active) l.setAttribute('aria-current', 'true'); else l.removeAttribute('aria-current');
            });
          });
        }, { rootMargin: '-45% 0px -50% 0px' });
        navLinks.forEach((l) => { const s = document.querySelector(l.getAttribute('href')); if (s) spy.observe(s); });
      }

      // Titre hero mot par mot
      const heroTitle = $('hero-title');
      if (heroTitle) {
        const words = heroTitle.textContent.trim().split(/\s+/);
        heroTitle.setAttribute('aria-label', words.join(' '));
        heroTitle.textContent = '';
        words.forEach((word, i) => {
          const span = document.createElement('span');
          span.className = 'hero-word';
          span.setAttribute('aria-hidden', 'true');
          span.textContent = word;
          heroTitle.appendChild(span);
          if (i < words.length - 1) heroTitle.appendChild(document.createTextNode(' '));
          if (reducedMotion) span.classList.add('is-visible');
          else setTimeout(() => span.classList.add('is-visible'), 90 + i * 65);
        });
      }

      // Inclinaison 3D
      const browserCard = $('hero-browser');
      const zone = browserCard ? browserCard.closest('.browser-perspective') : null;
      if (browserCard && zone && !reducedMotion && window.matchMedia('(hover: hover)').matches) {
        zone.addEventListener('mousemove', (e) => {
          const r = zone.getBoundingClientRect();
          const x = (e.clientX - r.left) / r.width - 0.5;
          const y = (e.clientY - r.top) / r.height - 0.5;
          browserCard.style.transform = `rotateY(${(x * 15).toFixed(2)}deg) rotateX(${(-y * 11).toFixed(2)}deg)`;
        });
        zone.addEventListener('mouseleave', () => { browserCard.style.transform = ''; });
      }

      // Compteurs (valeur finale déjà dans le HTML, animée de 0 à la cible)
      function animateCounter(el) {
        const target = parseInt(el.dataset.target || '0', 10);
        if (reducedMotion || target <= 0) return;
        const start = performance.now();
        (function step(now) {
          const p = Math.min((now - start) / 950, 1);
          el.textContent = String(Math.round((1 - Math.pow(1 - p, 3)) * target));
          if (p < 1) requestAnimationFrame(step);
        })(start);
      }

      // Apparition au scroll + frise
      const revealEls = document.querySelectorAll('.reveal-item');
      const timelineFill = $('timeline-fill');
      if (reducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        if (timelineFill) timelineFill.classList.add('is-drawn');
      } else {
        const obs = new IntersectionObserver((entries, o) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            const c = entry.target.querySelector('.counter');
            if (c) animateCounter(c);
            o.unobserve(entry.target);
          });
        }, { threshold: 0.14 });
        revealEls.forEach((el) => obs.observe(el));

        if (timelineFill) {
          const tObs = new IntersectionObserver((entries, o) => {
            if (entries.some((en) => en.isIntersecting)) { timelineFill.classList.add('is-drawn'); o.disconnect(); }
          }, { threshold: 0.25 });
          tObs.observe(timelineFill.parentElement);
        }
      }

      // Galerie Aperçu
      const slides = [
        { src: 'assets/img/dashboard.png', alt: "Capture d'écran de la vue Dashboard dans VYRTUO", caption: 'Dashboard - Vue globale et supervision' },
        { src: 'assets/img/liste.png', alt: "Capture d'écran de la liste des machines dans VYRTUO", caption: 'Machines - Inventaire des postes du parc' },
        { src: 'assets/img/fiche.png', alt: "Capture d'écran de la fiche détaillée d'une machine dans VYRTUO", caption: 'Fiche - Matériel, système, réseau et logiciels' },
        { src: 'assets/img/groupes.png', alt: "Capture d'écran de la gestion des groupes de machines dans VYRTUO", caption: 'Groupes - Organisation des machines par groupe' },
        { src: 'assets/img/utilisateurs.png', alt: "Capture d'écran de la gestion des utilisateurs et des droits dans VYRTUO", caption: "Utilisateurs - Comptes et rôles d'accès" }
      ];

      let active = 0;
      const tabs = Array.from(document.querySelectorAll('.preview-tab'));
      const stage = $('preview-stage');
      const panel = $('preview-panel');
      const previewImg = $('preview-img');
      const previewCaption = $('preview-caption');

      function renderSlide(index, focusTab) {
        const slide = slides[index];
        if (!slide) return;
        active = index;
        tabs.forEach((tab, i) => {
          const sel = i === index;
          tab.setAttribute('aria-selected', String(sel));
          tab.tabIndex = sel ? 0 : -1;
        });
        if (focusTab) tabs[index].focus();
        if (panel) panel.setAttribute('aria-labelledby', 'tab-' + index);

        const apply = () => {
          setImage(previewImg, slide.src, slide.alt, 'Ajoute ' + slide.src);
          previewCaption.textContent = slide.caption;
        };
        if (reducedMotion || !stage) { apply(); return; }
        stage.classList.add('is-switching');
        setTimeout(() => { apply(); stage.classList.remove('is-switching'); }, 160);
      }

      function stepSlide(delta, inLightbox) {
        const next = (active + delta + slides.length) % slides.length;
        if (inLightbox) { active = next; renderSlide(next, false); renderLightbox(); }
        else renderSlide(next, true);
      }

      tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => renderSlide(i, false));
        tab.addEventListener('keydown', (e) => {
          if (e.key === 'ArrowRight') { e.preventDefault(); stepSlide(1); }
          if (e.key === 'ArrowLeft') { e.preventDefault(); stepSlide(-1); }
          if (e.key === 'Home') { e.preventDefault(); renderSlide(0, true); }
          if (e.key === 'End') { e.preventDefault(); renderSlide(slides.length - 1, true); }
        });
      });

      // Lightbox
      const lightbox = $('lightbox');
      const lbBox = $('lightbox-img-box');
      const lbCaption = $('lightbox-caption');
      const lbImg = document.createElement('img');
      lbImg.width = 1280; lbImg.height = 800;
      lbImg.className = 'w-full h-full object-contain';
      lbImg.addEventListener('error', () => window.handleMissingImage(lbImg));
      if (lbBox) lbBox.appendChild(lbImg);

      function renderLightbox() {
        const s = slides[active];
        setImage(lbImg, s.src, s.alt, 'Ajoute ' + s.src);
        lbCaption.textContent = s.caption;
      }
      const openBtn = $('open-lightbox-btn');
      if (openBtn && lightbox) openBtn.addEventListener('click', () => { renderLightbox(); showDialog(lightbox, $('close-lightbox-btn'), openBtn); });
      if ($('close-lightbox-btn')) $('close-lightbox-btn').addEventListener('click', hideDialog);
      if ($('lightbox-prev')) $('lightbox-prev').addEventListener('click', () => stepSlide(-1, true));
      if ($('lightbox-next')) $('lightbox-next').addEventListener('click', () => stepSlide(1, true));

      // Formulaire devis : validation + ouverture du client mail pré-rempli
      const form = $('devis-form');
      const feedback = $('devis-feedback');
      if (form && feedback) {
        const nomInput = $('devis-nom');
        const emailInput = $('devis-email');
        const showFeedback = (ok, text) => {
          feedback.className = ok
            ? 'rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900'
            : 'rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800';
          feedback.textContent = text;
        };
        [nomInput, emailInput].forEach((el) => el.addEventListener('input', () => el.removeAttribute('aria-invalid')));

        form.addEventListener('submit', (e) => {
          e.preventDefault();
          const nom = nomInput.value.trim();
          const email = emailInput.value.trim();
          const nomOk = nom.length > 0;
          const emailOk = emailInput.checkValidity() && email.length > 0;
          nomInput.setAttribute('aria-invalid', String(!nomOk));
          emailInput.setAttribute('aria-invalid', String(!emailOk));
          if (!nomOk || !emailOk) {
            showFeedback(false, !nomOk ? 'Veuillez renseigner un nom ou une organisation.' : 'Veuillez saisir une adresse email valide.');
            (!nomOk ? nomInput : emailInput).focus();
            return;
          }

          const postes = $('devis-postes').value;
          const os = $('devis-os').value;
          const message = $('devis-message').value.trim();
          const subject = 'Demande de devis VYRTUO - ' + nom;
          const body = [
            'Nom / Organisation : ' + nom,
            'Email : ' + email,
            'Taille du parc : ' + postes,
            'Environnement : ' + os,
            '',
            'Besoins :',
            message || '(non précisé)'
          ].join('\n');

          window.location.href = 'mailto:' + encodeURIComponent(form.dataset.contact) +
            '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);

          showFeedback(true, 'Votre messagerie devrait s\'ouvrir avec la demande pré-remplie. Si rien ne s\'ouvre, écrivez directement à ' + form.dataset.contact + '.');
        });
      }

      // Modales légales
      const legalContents = {
        mentions: {
          title: 'Mentions légales',
          paragraphs: [
            'Éditeur : Projet VYRTUO réalisé dans le cadre du cursus BTS SIO.',
            "Objet du site : Application web d'inventaire et de supervision de parc informatique (collecte des données matérielles, système et logicielles via SSH et API, stockage dans MariaDB, supervision avec Prometheus).",
            "Hébergement : Infrastructure d'hébergement du projet (serveur Apache / PHP / MariaDB)."
          ]
        },
        confidentialite: {
          title: 'Confidentialité et données',
          paragraphs: [
            "Données collectées : informations techniques liées aux postes supervisés (système d'exploitation, matériel, disques, interfaces réseau, logiciels installés et mesures de supervision) ainsi que les comptes d'accès à l'application.",
            "Accès et rôles : l'accès à l'interface de gestion est réservé aux utilisateurs authentifiés selon deux rôles : administrateur et utilisateur.",
            'Sécurité : les accès sont protégés par authentification, contrôle des droits par rôle et requêtes préparées vers la base de données.'
          ]
        },
        utilisation: {
          title: "Conditions d'utilisation",
          paragraphs: [
            "Périmètre d'usage : l'application VYRTUO est destinée au suivi et à la supervision du parc informatique autorisé.",
            "Responsabilité : les comptes administrateur disposent des droits de gestion des utilisateurs, groupes, exports CSV et suppressions de machines ; les comptes utilisateur disposent d'un accès en consultation."
          ]
        }
      };

      const legalModal = $('legal-modal');
      document.querySelectorAll('.legal-trigger').forEach((btn) => {
        btn.addEventListener('click', () => {
          const entry = legalContents[btn.dataset.legalModal] || legalContents.mentions;
          $('legal-modal-title').textContent = entry.title;
          const body = $('legal-modal-body');
          body.replaceChildren(...entry.paragraphs.map((t) => { const p = document.createElement('p'); p.textContent = t; return p; }));
          showDialog(legalModal, $('close-legal-btn'), btn);
        });
      });
      if ($('close-legal-btn')) $('close-legal-btn').addEventListener('click', hideDialog);
    })();
  </script>
</body>
</html>