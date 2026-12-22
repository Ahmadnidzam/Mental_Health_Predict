<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F7F6F2">
    <title>@yield('title', 'Lumen — Knowledge-Sharing Post Classification')</title>
    <script>document.documentElement.classList.add('js');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,ital,wght@6..72,0,400;6..72,0,500;6..72,1,400&family=Instrument+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* ══════════════════════════════════════════════════════════════
           LUMEN — "Research notebook": kertas terang, tinta hitam,
           satu aksen ultramarine (= KSC), garis tipis, angka mono.
           Nama token lama dipertahankan agar semua view (termasuk admin)
           otomatis mengikuti tema.
           ══════════════════════════════════════════════════════════════ */
        :root {
            /* Aksen: ultramarine */
            --primary:        #2742D9;
            --primary-deep:   #1B2FA3;
            --primary-soft:   rgba(39, 66, 217, 0.08);
            --primary-tint:   #E8EBFB;
            --fb-blue:        #2742D9;
            --meta-link:      #1B2FA3;
            --oculus-purple:  #2742D9;
            --lavender-soft:  rgba(39, 66, 217, 0.08);
            --ink-button:     #141414;

            /* Surface */
            --bg:             #F7F6F2;
            --canvas:         #FFFFFF;
            --surface-soft:   #F0EEE8;
            --hairline:       #D9D6CE;
            --hairline-soft:  #E7E4DD;

            /* Text */
            --ink-deep:       #141414;
            --ink:            #25272B;
            --charcoal:       #45484E;
            --slate:          #6B6E74;
            --steel:          #8D8F95;
            --stone:          #BCBDC1;

            /* Semantic */
            --success:        #2F7D55;
            --attention:      #2742D9;
            --warning:        #B98316;
            --critical:       #C2412D;
            --critical-strong:#A33522;
            /* Chip kelas: 0 = NKSC (netral), 1 = KSC (aksen) */
            --risk-0-bg: #ECEAE4;              --risk-0-fg: #3B3E44;
            --risk-1-bg: #E8EBFB;              --risk-1-fg: #1B2FA3;
            --risk-2-bg: rgba(194,65,45,.10);  --risk-2-fg: #A33522;

            /* Typography */
            --font-display:   'Newsreader', Georgia, 'Times New Roman', serif;
            --font-body:      'Instrument Sans', 'Segoe UI', system-ui, sans-serif;
            --font-mono:      'IBM Plex Mono', ui-monospace, Consolas, monospace;

            /* Radius (tegas, tidak membulat) */
            --r-xs: 2px;  --r-sm: 4px;  --r-md: 6px;  --r-lg: 8px;
            --r-xl: 10px; --r-xxl: 12px; --r-xxxl: 14px; --r-feature: 16px; --r-full: 999px;

            /* Elevation (nyaris datar) */
            --shadow-sm: 0 1px 0 rgba(20, 20, 20, .03);
            --shadow-md: 0 1px 2px rgba(20, 20, 20, .04), 0 8px 24px rgba(20, 20, 20, .05);
            --shadow-lg: 0 2px 4px rgba(20, 20, 20, .04), 0 16px 40px rgba(20, 20, 20, .08);

            /* Motion */
            --ease-out:  cubic-bezier(.16, 1, .3, 1);
            --dur:       .6s;

            /* Spacing */
            --space-xxs: 4px; --space-xs: 8px; --space-sm: 10px; --space-md: 12px; --space-base: 16px;
            --space-lg: 20px; --space-xl: 24px; --space-xxl: 32px; --space-xxxl: 40px;
            --space-section-sm: 48px; --space-section: 72px; --space-section-lg: 96px; --space-hero: 128px;
        }

        /* ── Base ── */
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        html, body {
            background: var(--bg);
            color: var(--ink-deep);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        h1, h2, h3 {
            font-family: var(--font-display);
            font-weight: 400;
            letter-spacing: -0.015em;
            color: var(--ink-deep);
        }
        h4, h5, h6 { font-family: var(--font-body); font-weight: 600; color: var(--ink-deep); letter-spacing: -0.01em; }
        p, li { color: var(--charcoal); }
        a { color: var(--primary); text-decoration: none; transition: color .2s; }
        a:hover { color: var(--primary-deep); }
        ::selection { background: var(--primary-tint); color: var(--ink-deep); }
        code { font-family: var(--font-mono); color: var(--ink); background: var(--surface-soft); padding: 1px 5px; border-radius: 4px; font-size: .84em; }
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; border-radius: 4px; }

        .display-serif { font-family: var(--font-display); font-weight: 400; letter-spacing: -0.02em; }
        .text-italic-serif { font-family: var(--font-display); font-style: italic; font-weight: 400; color: var(--primary); }
        .mono, .num { font-family: var(--font-mono); font-variant-numeric: tabular-nums; letter-spacing: 0; }

        /* ── Navbar ── */
        .site-nav {
            position: sticky; top: 0; z-index: 1000; height: 64px;
            background: rgba(247, 246, 242, .92);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--hairline-soft);
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; color: var(--ink-deep) !important; }
        .brand-mark { width: 26px; height: 26px; flex-shrink: 0; }
        .brand-name { font-family: var(--font-display); font-size: 22px; font-weight: 500; letter-spacing: -0.02em; line-height: 1; }
        .brand-sub { display: block; font-family: var(--font-mono); font-size: 10px; letter-spacing: .04em; text-transform: uppercase; color: var(--slate); margin-top: 3px; }
        .nav-pill-tab {
            display: inline-flex; align-items: center; gap: 6px; position: relative;
            padding: 8px 12px; font-size: 14px; font-weight: 500;
            border: 0; background: transparent; color: var(--slate);
            cursor: pointer; text-decoration: none; white-space: nowrap; transition: color .2s;
        }
        .nav-pill-tab:hover { color: var(--ink-deep); }
        .nav-pill-tab.active { color: var(--ink-deep); }
        .nav-pill-tab.active::after { content: ""; position: absolute; left: 12px; right: 12px; bottom: -13px; height: 2px; background: var(--ink-deep); }
        .navbar-toggler { border: 1px solid var(--hairline); padding: 6px 10px; border-radius: var(--r-lg); }
        .navbar-toggler:focus { box-shadow: none; }
        @media (max-width: 991.98px) {
            .site-nav { height: auto; min-height: 64px; }
            .site-nav .container-lg { padding-top: 12px; padding-bottom: 12px; }
            .navbar-collapse { padding-top: 12px; }
            .nav-pill-tab.active::after { display: none; }
        }
        .dropdown-menu {
            border-radius: var(--r-xl); border: 1px solid var(--hairline-soft);
            box-shadow: var(--shadow-lg); padding: 6px; min-width: 220px; background: var(--canvas);
        }
        .dropdown-item { border-radius: var(--r-md); color: var(--ink); font-size: 14px; padding: 8px 12px; }
        .dropdown-item:hover { background: var(--surface-soft); color: var(--ink-deep); }
        .dropdown-divider { border-color: var(--hairline-soft); margin: 4px 0; }
        .dropdown-item-text { color: var(--slate); font-size: 12px; padding: 4px 12px; }

        /* ── Buttons ── */
        .btn {
            border-radius: var(--r-lg); font-size: 14px; font-weight: 600;
            padding: 11px 20px; line-height: 1.4; border: 1px solid transparent;
            transition: background .2s, color .2s, border-color .2s;
        }
        .btn:active { transform: translateY(1px); }
        .btn-primary { background: var(--ink-button); color: #fff; }
        .btn-primary:hover, .btn-primary:focus { background: #000; color: #fff; }
        .btn-buy { background: var(--primary); color: #fff; }
        .btn-buy:hover, .btn-buy:focus { background: var(--primary-deep); color: #fff; }
        .btn-outline-primary, .btn-ghost { background: var(--canvas); color: var(--ink-deep); border-color: var(--hairline); }
        .btn-outline-primary:hover, .btn-ghost:hover { background: var(--canvas); color: var(--ink-deep); border-color: var(--ink-deep); }
        .btn-outline-secondary { background: var(--canvas); color: var(--charcoal); border-color: var(--hairline); }
        .btn-outline-secondary:hover { background: var(--surface-soft); color: var(--ink-deep); border-color: var(--hairline); }
        .btn-sm { padding: 7px 14px; font-size: 13px; }
        .btn-lg { padding: 14px 26px; font-size: 15px; }
        .btn .bi-arrow-right { transition: transform .25s var(--ease-out); display: inline-block; }
        .btn:hover .bi-arrow-right { transform: translateX(3px); }

        /* ── Cards ── */
        .card {
            background: var(--canvas); border: 1px solid var(--hairline-soft);
            border-radius: var(--r-xl); color: var(--ink-deep); box-shadow: none;
        }
        .card-feature { border-radius: var(--r-xxxl); }
        .card-header {
            background: var(--canvas); border-bottom: 1px solid var(--hairline-soft);
            border-radius: var(--r-xl) var(--r-xl) 0 0 !important; padding: 16px 22px;
        }
        .card-body { padding: 22px; }
        .lift { transition: border-color .2s; }
        .lift:hover { border-color: var(--hairline); }

        /* ── Forms ── */
        .form-control, .form-select {
            background: var(--canvas); border: 1px solid var(--hairline); border-radius: var(--r-lg);
            color: var(--ink-deep); font-family: inherit; height: 42px; padding: 8px 12px; font-size: 15px;
            transition: border-color .15s, box-shadow .15s;
        }
        input[type=number].form-control { font-family: var(--font-mono); font-size: 14px; }
        textarea.form-control { height: auto; }
        .form-control::placeholder { color: var(--steel); }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none; background: var(--canvas); color: var(--ink-deep);
        }
        .form-control.is-invalid, .form-select.is-invalid { border-color: var(--critical-strong); }
        .form-label { font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
        .form-check-input { border-radius: var(--r-sm); border-color: var(--hairline); }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .form-check-input:focus { box-shadow: 0 0 0 3px var(--primary-soft); border-color: var(--primary); }
        .form-range::-webkit-slider-thumb { background: var(--primary); }
        .form-range::-moz-range-thumb { background: var(--primary); }
        .invalid-feedback { color: var(--critical-strong); font-size: 13px; margin-top: 4px; }
        .input-group .form-control { border-radius: var(--r-lg) 0 0 var(--r-lg); }
        .input-group .btn { border-radius: 0 var(--r-lg) var(--r-lg) 0; height: 42px; padding: 0 14px; }

        /* ── Table ── */
        .table { color: var(--ink); border-color: var(--hairline-soft); margin: 0; --bs-table-bg: transparent; }
        .table th {
            font-family: var(--font-mono); font-size: 11px; font-weight: 500; letter-spacing: .04em; text-transform: uppercase;
            color: var(--slate); background: var(--canvas) !important;
            border-color: var(--hairline); padding: 12px 16px; white-space: nowrap;
        }
        .table td { border-color: var(--hairline-soft); padding: 13px 16px; vertical-align: middle; font-variant-numeric: tabular-nums; }
        .table-hover tbody tr:hover { background: var(--bg); }
        .table-hover > tbody > tr:hover > * { --bs-table-bg-state: transparent; }
        .table-container {
            background: var(--canvas); border: 1px solid var(--hairline-soft); border-radius: var(--r-xl);
            overflow-x: auto; overflow-y: hidden;
        }

        /* ── Badges ── */
        .badge { border-radius: var(--r-sm); font-size: 12px; font-weight: 600; padding: 4px 8px; }
        .badge.bg-success  { background: rgba(47,125,85,.10) !important; color: var(--success); }
        .badge.bg-warning  { background: rgba(185,131,22,.12) !important; color: #7D5A0E; }
        .badge.bg-danger   { background: rgba(194,65,45,.10) !important; color: var(--critical-strong); }
        .badge.bg-primary  { background: var(--primary-tint) !important; color: var(--primary-deep); }
        .badge.bg-secondary{ background: var(--surface-soft) !important; color: var(--slate); }
        .badge.bg-info     { background: var(--primary-soft) !important; color: var(--primary-deep); }

        /* ── Alerts ── */
        .alert { border-radius: var(--r-lg); font-size: 14px; padding: 12px 16px; border: 1px solid transparent; }
        .alert-danger  { background: rgba(194,65,45,.06); color: var(--critical-strong); border-color: rgba(194,65,45,.18); }
        .alert-success { background: rgba(47,125,85,.06); color: var(--success); border-color: rgba(47,125,85,.18); }
        .alert-info    { background: var(--canvas); color: var(--ink); border-color: var(--hairline); border-left: 3px solid var(--primary); }
        .alert-warning { background: rgba(185,131,22,.07); color: #6E500C; border-color: rgba(185,131,22,.22); }
        .alert strong, .alert a, .alert .alert-link { color: inherit; font-weight: 600; }

        /* ── Accordion ── */
        .accordion { --bs-accordion-bg: var(--canvas); --bs-accordion-border-color: var(--hairline-soft); --bs-accordion-btn-focus-box-shadow: none; --bs-accordion-active-bg: var(--canvas); --bs-accordion-active-color: var(--ink-deep); }
        .accordion-button { font-weight: 600; }

        /* ── Modal ── */
        .modal-content { border-radius: var(--r-xxl); border: 1px solid var(--hairline-soft); box-shadow: var(--shadow-lg); background: var(--canvas); }
        .modal-header { border-bottom: 1px solid var(--hairline-soft); padding: 18px 22px; }
        .modal-header .modal-title { font-family: var(--font-display); font-weight: 500; font-size: 20px; }
        .modal-body { padding: 22px; }
        .modal-backdrop.show { opacity: .3; }

        /* ── Pagination ── */
        .page-link { border-radius: var(--r-md) !important; border-color: var(--hairline-soft); color: var(--ink); margin: 0 2px; background: var(--canvas); font-family: var(--font-mono); font-size: 13px; }
        .page-item.active .page-link { background: var(--ink-deep); border-color: var(--ink-deep); color: #fff; }
        .page-item.disabled .page-link { color: var(--stone); background: var(--surface-soft); }

        .spinner-border { border-color: var(--hairline); border-right-color: var(--primary); }

        /* ── Utility ── */
        .text-primary { color: var(--primary) !important; }
        .text-muted   { color: var(--slate) !important; }
        .bg-primary   { background: var(--primary) !important; }
        hr { border-color: var(--hairline-soft); opacity: 1; }
        main { min-height: calc(100vh - 64px - 200px); }
        .section-label {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: var(--font-mono); font-size: 11.5px; font-weight: 500; letter-spacing: .04em; text-transform: uppercase;
            color: var(--slate); margin-bottom: 10px;
        }
        .text-center .section-label, .section-label.text-center { justify-content: center; }
        .glass { background: var(--canvas); border: 1px solid var(--hairline-soft); }

        /* ── Motion: reveal halus saat scroll ── */
        .js [data-reveal] {
            opacity: 0; transform: translateY(12px);
            transition: opacity var(--dur) var(--ease-out), transform var(--dur) var(--ease-out);
            transition-delay: calc(var(--d, 0) * 70ms);
        }
        .js [data-reveal].is-visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
            .js [data-reveal] { opacity: 1; transform: none; }
        }

        /* ── Footer ── */
        .site-footer { margin-top: 96px; border-top: 1px solid var(--hairline); }
        .site-footer a { color: var(--charcoal); font-size: 14px; }
        .site-footer a:hover { color: var(--ink-deep); }
        .footer-title { font-family: var(--font-mono); font-size: 11px; letter-spacing: .04em; text-transform: uppercase; color: var(--slate); margin-bottom: 12px; }
    </style>
    @stack('head')
</head>
<body>

    <nav class="site-nav navbar navbar-expand-lg" id="siteNav">
        <div class="container-lg h-100 align-items-center">
            <a class="brand navbar-brand me-4" href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}">
                <svg class="brand-mark" viewBox="0 0 26 26" aria-hidden="true">
                    <rect x=".75" y=".75" width="24.5" height="24.5" rx="5" fill="none" stroke="#141414" stroke-width="1.5"/>
                    <rect x="6" y="7" width="14" height="2" rx="1" fill="#141414"/>
                    <rect x="6" y="12" width="9" height="2" rx="1" fill="#141414"/>
                    <rect x="6" y="17" width="11" height="2" rx="1" fill="#2742D9"/>
                </svg>
                <span>
                    <span class="brand-name">Lumen</span>
                    <span class="brand-sub">Knowledge-Sharing</span>
                </span>
            </a>

            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Menu">
                <i class="bi bi-list" style="font-size:20px; color:var(--ink);"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-flex flex-wrap align-items-center gap-1 mx-lg-auto">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a class="nav-pill-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            <a class="nav-pill-tab {{ request()->routeIs('admin.models.*') ? 'active' : '' }}" href="{{ route('admin.models.index') }}">Kontrol Model</a>
                            <a class="nav-pill-tab {{ request()->routeIs('admin.predictions.*') ? 'active' : '' }}" href="{{ route('admin.predictions.index') }}">Kelola Riwayat</a>
                            <a class="nav-pill-tab {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Kelola Pengguna</a>
                        @else
                            <a class="nav-pill-tab {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                            <a class="nav-pill-tab {{ request()->routeIs('predict.*') ? 'active' : '' }}" href="{{ route('predict.form') }}">Prediksi</a>
                            <a class="nav-pill-tab {{ request()->routeIs('history') ? 'active' : '' }}" href="{{ route('history') }}">Riwayat</a>
                            <a class="nav-pill-tab {{ request()->routeIs('models') ? 'active' : '' }}" href="{{ route('models') }}">Model</a>
                            <a class="nav-pill-tab {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
                        @endif
                    @else
                        <a class="nav-pill-tab {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        <a class="nav-pill-tab {{ request()->routeIs('models') ? 'active' : '' }}" href="{{ route('models') }}">Model</a>
                        <a class="nav-pill-tab {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
                    @endauth
                </div>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    @auth
                        <div class="dropdown">
                            <button class="nav-pill-tab" data-bs-toggle="dropdown">
                                <span style="width:24px; height:24px; border-radius:6px; background:var(--ink-deep); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:11px; font-weight:700;">
                                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                {{ Auth::user()->name }}
                                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text">{{ Auth::user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item" style="color:var(--critical);">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="nav-pill-tab {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Mulai gratis <i class="bi bi-arrow-right ms-1"></i></a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="container-lg pt-4"><div class="alert alert-success">{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="container-lg pt-4"><div class="alert alert-danger">{{ session('error') }}</div></div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container-lg" style="padding-top:48px; padding-bottom:36px;">
            <div class="row g-4">
                <div class="col-lg-5">
                    <span class="brand mb-3">
                        <svg class="brand-mark" viewBox="0 0 26 26" aria-hidden="true">
                            <rect x=".75" y=".75" width="24.5" height="24.5" rx="5" fill="none" stroke="#141414" stroke-width="1.5"/>
                            <rect x="6" y="7" width="14" height="2" rx="1" fill="#141414"/>
                            <rect x="6" y="12" width="9" height="2" rx="1" fill="#141414"/>
                            <rect x="6" y="17" width="11" height="2" rx="1" fill="#2742D9"/>
                        </svg>
                        <span class="brand-name">Lumen</span>
                    </span>
                    <p style="font-size:14px; color:var(--slate); max-width:360px; margin:14px 0 0;">
                        Klasifikasi postingan Facebook berbagi pengetahuan (KSC/NKSC) berbasis machine learning, dibangun untuk edukasi.
                        Dataset: Yuliazmi dkk., Mendeley Data (CC BY 4.0).
                    </p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1">
                    <p class="footer-title">Jelajahi</p>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('models') }}">Model</a>
                        <a href="{{ route('about') }}">Tentang</a>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <p class="footer-title">Tim</p>
                    <p style="font-size:14px; margin:0;">Ahmad Nidzomunnashil<br>Mardini Dwi Putri</p>
                    <p style="font-size:13px; color:var(--steel); margin:10px 0 0;">Tugas Besar Ilmu Data Lanjut</p>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between gap-2" style="margin-top:44px; padding-top:20px; border-top:1px solid var(--hairline-soft); font-size:13px; color:var(--steel);">
                <span>&copy; {{ date('Y') }} Lumen. Untuk tujuan edukasi.</span>
                <span>Data: 1.841 postingan dari 81 pengguna Facebook Indonesia.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (() => {
        // Reveal saat elemen masuk viewport.
        const els = document.querySelectorAll('[data-reveal]');
        if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('is-visible')); return; }
        const io = new IntersectionObserver(entries => entries.forEach(en => {
            if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
        }), {rootMargin: '0px 0px -8% 0px', threshold: .08});
        els.forEach(e => io.observe(e));
    })();
    </script>
    @stack('scripts')
</body>
</html>
