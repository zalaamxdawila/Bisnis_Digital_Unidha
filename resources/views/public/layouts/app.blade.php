<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteSettings['seo_title'] ?? ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA')) — Universitas Dharma Andalas Padang</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['seo_description'] ?? ($siteSettings['site_description'] ?? 'Website Resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA), Padang, Sumatera Barat.'))">
    @if(!empty($siteSettings['seo_keywords']))
        <meta name="keywords" content="{{ $siteSettings['seo_keywords'] }}">
    @endif
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $siteSettings['site_favicon']) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ $siteSettings['color_primary'] ?? '#1b365d' }};
            --primary-hover: {{ $siteSettings['color_primary_hover'] ?? '#132847' }};
            --primary-light: #eef2f7;
            --navy: {{ $siteSettings['color_footer_bg'] ?? '#0f1e33' }};
            --navy-light: #1e3250;
            --blue: {{ $siteSettings['color_secondary'] ?? '#2c5282' }};
            --accent: {{ $siteSettings['color_accent'] ?? '#9a6b2f' }};
            --accent-light: #fbf7f0;
            --bg: {{ $siteSettings['color_bg'] ?? '#f6f7f9' }};
            --surface: {{ $siteSettings['color_surface'] ?? '#ffffff' }};
            --surface-subtle: #f1f4f8;
            --text: {{ $siteSettings['color_text'] ?? '#111827' }};
            --text-muted: {{ $siteSettings['color_text_muted'] ?? '#4b5563' }};
            --border: #dce1e8;
            --border-soft: #e2e6ed;
            --radius-sm: 6px;
            --radius-md: {{ $siteSettings['border_radius'] ?? '10px' }};
            --radius-lg: 14px;
            --radius-full: 9999px;

            /* Clean Institutional Elevation System */
            --neu-flat: 0 1px 3px rgba(15, 30, 51, 0.05), 0 1px 2px rgba(15, 30, 51, 0.03);
            --neu-hover: 0 8px 22px rgba(15, 30, 51, 0.08), 0 2px 6px rgba(15, 30, 51, 0.04);
            --neu-inset: inset 0 1px 2px rgba(15, 30, 51, 0.05);
            --neu-btn: 0 1px 2px rgba(15, 30, 51, 0.06);
            --neu-primary: 0 2px 6px rgba(27, 54, 93, 0.22);
        }

        /* Skip Link (8 Golden Rules: Shortcuts & Accessibility) */
        .skip-link {
            position: absolute;
            top: -100px;
            left: 16px;
            z-index: 200;
            background: var(--primary);
            color: #ffffff;
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            box-shadow: var(--neu-hover);
            transition: top 0.15s ease;
        }
        .skip-link:focus {
            top: 12px;
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 88px;
        }

        body {
            font-family: '{{ $siteSettings['font_body'] ?? 'Inter' }}', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6, .brand-text h1, .section-title, .page-banner-title {
            font-family: '{{ $siteSettings['font_heading'] ?? 'Plus Jakarta Sans' }}', 'Inter', system-ui, sans-serif;
        }

        main { flex: 1; }

        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; height: auto; }
        button { font-family: inherit; }

        .container {
            width: min(1200px, calc(100% - 40px));
            margin: 0 auto;
        }

        /* ─── Top Bar ──────────────────────────────────────────────────────── */
        .topbar {
            background: {{ $siteSettings['color_header_bg'] ?? 'var(--navy)' }};
            color: #cbd5e1;
            font-size: 12px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .topbar-contact {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .topbar-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #cbd5e1;
            transition: color 0.15s;
        }
        .topbar-item:hover { color: #ffffff; }
        .topbar-links {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-badge {
            background: rgba(255, 255, 255, 0.08);
            color: #e5c687;
            padding: 2px 10px;
            border-radius: var(--radius-full);
            font-size: 11px;
            font-weight: 600;
            border: 1px solid rgba(229, 198, 135, 0.32);
        }

        /* ─── Sticky Navbar ────────────────────────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 4px rgba(15, 30, 51, 0.05);
            transition: all 0.2s ease;
        }
        .nav-inner {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 0 1 auto;
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: -0.5px;
            box-shadow: var(--neu-primary);
            border: 1px solid rgba(255, 255, 255, 0.14);
            flex-shrink: 0;
        }
        .brand-text {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .brand-text h1 {
            font-size: clamp(13px, 1.5vw, 16px);
            font-weight: 800;
            color: var(--navy);
            line-height: 1.25;
            letter-spacing: -0.2px;
            word-break: break-word;
        }
        .brand-text span {
            display: block;
            font-size: clamp(9px, 1.1vw, 11px);
            color: var(--text-muted);
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 13.5px;
            font-weight: 600;
            color: #374151;
            flex-shrink: 0;
        }
        .nav-link {
            transition: color 0.15s ease;
            position: relative;
            white-space: nowrap;
            padding: 6px 0;
        }
        .nav-link:hover,
        .nav-link.is-active { color: var(--primary); }
        .nav-link.is-active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 2px;
            border-radius: 2px;
            background: var(--primary);
        }

        /* Nav Dropdown */
        .nav-dropdown {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .nav-dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            transition: color 0.15s ease;
            white-space: nowrap;
            background: none;
            border: none;
            font-family: inherit;
            font-size: inherit;
            font-weight: inherit;
            color: inherit;
            padding: 0;
        }
        .nav-dropdown-trigger:hover { color: var(--primary); }
        .nav-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 210px;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            box-shadow: 0 10px 25px rgba(160, 175, 195, 0.28), 0 2px 6px rgba(0,0,0,0.06);
            padding: 8px;
            display: none;
            flex-direction: column;
            gap: 4px;
            z-index: 100;
        }
        .nav-dropdown:hover .nav-dropdown-menu,
        .nav-dropdown:focus-within .nav-dropdown-menu,
        .nav-dropdown.active .nav-dropdown-menu {
            display: flex;
        }
        .nav-dropdown-item {
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            transition: all 0.15s ease;
            display: block;
            white-space: nowrap;
        }
        .nav-dropdown-item:hover {
            background: var(--surface-subtle);
            color: var(--primary);
            transform: translateX(3px);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .btn-hamburger {
            display: none;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 8px;
            cursor: pointer;
            box-shadow: var(--neu-btn);
            color: var(--text);
            align-items: center;
            justify-content: center;
        }

        /* Clean Institutional Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s ease;
            line-height: 1.3;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text);
            box-shadow: var(--neu-btn);
        }
        .btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: var(--neu-hover);
        }
        .btn:active {
            transform: translateY(0);
            box-shadow: var(--neu-inset);
        }
        .btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }
        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: var(--neu-primary);
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(27, 54, 93, 0.28);
        }
        .btn-secondary {
            background: #ffffff;
            color: var(--navy);
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }
        .btn-sm {
            padding: 7px 14px;
            font-size: 12.5px;
            border-radius: 7px;
        }

        /* ─── Page Hero Banner ────────────────────────────────────────────── */
        .page-banner {
            background: linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
            padding: 48px 0 36px;
            border-bottom: 1px solid var(--border);
        }
        .page-banner-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background: var(--primary-light);
            border: 1px solid rgba(27, 54, 93, 0.14);
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 14px;
        }
        .page-banner-title {
            font-size: clamp(28px, 3.5vw, 42px);
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.8px;
            line-height: 1.2;
            margin-bottom: 12px;
        }
        .page-banner-desc {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 680px;
            line-height: 1.65;
        }

        /* ─── Common Section & Card ───────────────────────────────────────── */
        .section {
            padding: 60px 0;
        }
        .neu-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--neu-flat);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .neu-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--neu-hover);
        }

        /* ─── Breadcrumb ─────────────────────────────────────────────────── */
        .public-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--text-muted);
            margin-bottom: 16px;
        }
        .public-breadcrumb a {
            color: var(--primary);
            font-weight: 600;
        }
        .public-breadcrumb span { color: #94a3b8; }

        /* ─── Footer ──────────────────────────────────────────────────────── */
        .footer {
            background: var(--navy);
            color: #94a3b8;
            padding: 64px 0 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 13px;
            margin-top: auto;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 0.8fr 1fr;
            gap: 36px;
            margin-bottom: 48px;
        }
        .footer-brand h3 {
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .footer-desc {
            line-height: 1.7;
            margin-bottom: 18px;
            color: #94a3b8;
        }
        .footer-col h4 {
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .footer-links a:hover { color: #ffffff; text-decoration: underline; }
        .footer-bottom {
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12px;
        }

        /* Back to Top (8 Golden Rules: Shortcuts & Locus of Control) */
        .back-to-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 45;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: var(--primary);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: var(--neu-hover);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all 0.2s ease;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .back-to-top:hover {
            background: var(--primary-hover);
        }

        /* Mobile Menu Drawer */
        .mobile-menu {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 100;
        }
        .mobile-menu.open { display: block; }
        .mobile-drawer {
            position: absolute;
            top: 0;
            right: 0;
            width: min(320px, 85vw);
            height: 100%;
            background: #ffffff;
            padding: 24px;
            display: flex;
            flex-direction: column;
            box-shadow: -4px 0 24px rgba(0,0,0,0.2);
            overflow-y: auto;
        }
        .mobile-drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }
        .mobile-drawer-links {
            display: flex;
            flex-direction: column;
            gap: 16px;
            font-size: 15px;
            font-weight: 600;
            flex: 1;
        }

        /* Forms */
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
            box-shadow: var(--neu-inset);
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-control:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.14);
        }
        textarea.form-control { resize: vertical; min-height: 100px; }

        @media (max-width: 1040px) {
            .nav-menu { display: none; }
            .btn-hamburger { display: inline-flex; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .section { padding: 40px 0; }
            .page-banner { padding: 40px 0 28px; }
            .page-banner-title { font-size: 26px; }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .footer { padding: 44px 0 24px; }
        }
        @media (max-width: 480px) {
            .container { width: calc(100% - 24px); }
            .topbar-contact { display: none; }
            .topbar-inner { justify-content: flex-end; }
            .nav-inner { height: 62px; }
            .brand-logo { width: 36px; height: 36px; font-size: 14px; border-radius: 10px; }
            .brand-text h1 { font-size: 13.5px; line-height: 1.2; }
            .brand-text span { font-size: 9.5px; }
            .nav-actions .btn { display: none; }
            .neu-card { padding: 18px 14px; }
            .page-banner-desc { font-size: 13.5px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-contact">
                <span class="topbar-item">
                    <x-icon name="map-pin" size="13" />
                    <span>{{ $siteSettings['contact_address'] ?? 'Kampus UNIDHA, Padang, Sumatera Barat' }}</span>
                </span>
                <a href="mailto:{{ $siteSettings['contact_email'] ?? 'bisnisdigital@unidha.ac.id' }}" class="topbar-item">
                    <x-icon name="mail" size="13" />
                    <span>{{ $siteSettings['contact_email'] ?? 'bisnisdigital@unidha.ac.id' }}</span>
                </a>
            </div>
            <div class="topbar-links">
                <span class="topbar-badge">{{ $siteSettings['profil_akreditasi'] ?: 'Akreditasi BAN-PT / LAMEMBA' }}</span>
                <a href="{{ route('login') }}" class="topbar-item" style="color:#e2e8f0;font-weight:600;">
                    <x-icon name="lock" size="13" />
                    <span>Portal CMS Admin</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Sticky Navigation -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'Logo' }}" style="height:44px;width:auto;border-radius:12px;object-fit:cover;">
                @else
                    <div class="brand-logo">BD</div>
                @endif
                <div class="brand-text">
                    <h1>{{ $siteSettings['site_name'] ?? 'Bisnis Digital UNIDHA' }}</h1>
                    <span>{{ $siteSettings['site_tagline'] ?? 'Universitas Dharma Andalas' }}</span>
                </div>
            </a>

            <nav class="nav-menu" aria-label="Navigasi utama">
                @if(isset($headerNav) && $headerNav->count() > 0)
                    @foreach($headerNav as $item)
                        @php
                            $itemPath = trim((string) parse_url($item->resolved_url, PHP_URL_PATH), '/');
                            $curPath = trim(request()->path(), '/');
                            $isNavActive = ($itemPath === '' && $curPath === '') || ($itemPath !== '' && ($curPath === $itemPath || str_starts_with($curPath, $itemPath . '/')));
                        @endphp
                        @if($item->children && $item->children->count() > 0)
                            <div class="nav-dropdown">
                                <a href="{{ $item->resolved_url }}" class="nav-link nav-dropdown-trigger {{ $isNavActive ? 'is-active' : '' }}">
                                    <span>{{ $item->label }}</span>
                                    <x-icon name="chevron-down" size="13" />
                                </a>
                                <div class="nav-dropdown-menu">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->resolved_url }}" target="{{ $child->target ?? '_self' }}" class="nav-dropdown-item">
                                            {{ $child->label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $item->resolved_url }}" target="{{ $item->target ?? '_self' }}" class="nav-link {{ $isNavActive ? 'is-active' : '' }}">{{ $item->label }}</a>
                        @endif
                    @endforeach
                @else
                    <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'is-active' : '' }}">Profil</a>
                    <a href="{{ route('home') }}#prospek" class="nav-link">Prospek Karir</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="nav-link {{ request()->routeIs('akademik.kurikulum') ? 'is-active' : '' }}">Kurikulum</a>
                    <a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'is-active' : '' }}">Berita</a>
                    <a href="{{ route('media-prodi.index') }}" class="nav-link {{ request()->routeIs('media-prodi.*') ? 'is-active' : '' }}">Album Media Prodi</a>
                    <a href="{{ route('dosen.index') }}" class="nav-link {{ request()->routeIs('dosen.*') ? 'is-active' : '' }}">Dosen</a>
                    <a href="{{ route('fasilitas.index') }}" class="nav-link {{ request()->routeIs('fasilitas.*') ? 'is-active' : '' }}">Fasilitas</a>
                    <a href="{{ route('faq.index') }}" class="nav-link {{ request()->routeIs('faq.*') ? 'is-active' : '' }}">FAQ</a>
                    <a href="{{ route('contact.index') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'is-active' : '' }}">Kontak</a>
                @endif
            </nav>

            <div class="nav-actions">
                <button class="btn-hamburger" onclick="toggleMobileMenu()" aria-label="Menu navigasi">
                    <x-icon name="menu" size="20" />
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Menu -->
    <div class="mobile-menu" id="mobileMenu" onclick="toggleMobileMenu()">
        <div class="mobile-drawer" onclick="event.stopPropagation()">
            <div class="mobile-drawer-header">
                <strong>Menu Navigasi</strong>
                <button onclick="toggleMobileMenu()" style="background:none;border:none;padding:4px;color:var(--text-muted);cursor:pointer;" aria-label="Tutup menu">
                    <x-icon name="x" size="20" />
                </button>
            </div>
            <div class="mobile-drawer-links">
                @if(isset($headerNav) && $headerNav->count() > 0)
                    @foreach($headerNav as $item)
                        @if($item->children && $item->children->count() > 0)
                            <div class="mobile-nav-group" style="display:flex;flex-direction:column;gap:4px;">
                                <div style="display:flex;align-items:center;justify-content:space-between;padding:4px 0;">
                                    <a href="{{ $item->resolved_url }}" onclick="toggleMobileMenu()" style="font-weight:700;color:var(--navy);font-size:15px;flex:1;">
                                        {{ $item->label }}
                                    </a>
                                    <button type="button" onclick="const sub = this.closest('.mobile-nav-group').querySelector('.mobile-sublinks'); sub.style.display = sub.style.display === 'none' ? 'flex' : 'none';" style="background:none;border:none;padding:6px;cursor:pointer;color:var(--text-muted);display:flex;align-items:center;" aria-label="Toggle submenu">
                                        <x-icon name="chevron-down" size="16" />
                                    </button>
                                </div>
                                <div class="mobile-sublinks" style="display:none;padding-left:14px;flex-direction:column;gap:8px;border-left:2px solid var(--border-soft);margin-left:4px;margin-bottom:6px;">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->resolved_url }}" onclick="toggleMobileMenu()" style="font-size:13.5px;color:var(--text);padding:3px 0;display:block;">{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $item->resolved_url }}" onclick="toggleMobileMenu()" style="padding:6px 0;font-size:15px;color:var(--text);">{{ $item->label }}</a>
                        @endif
                    @endforeach
                @else
                    <a href="{{ route('home') }}" onclick="toggleMobileMenu()">Beranda</a>
                    <a href="{{ route('profil.index') }}" onclick="toggleMobileMenu()">Profil Prodi</a>
                    <a href="{{ route('akademik.kurikulum') }}" onclick="toggleMobileMenu()">Kurikulum</a>
                    <a href="{{ route('berita.index') }}" onclick="toggleMobileMenu()">Berita & Agenda</a>
                    <a href="{{ route('dosen.index') }}" onclick="toggleMobileMenu()">Profil Dosen</a>
                    <a href="{{ route('fasilitas.index') }}" onclick="toggleMobileMenu()">Fasilitas</a>
                    <a href="{{ route('faq.index') }}" onclick="toggleMobileMenu()">Tanya Jawab (FAQ)</a>
                    <a href="{{ route('contact.index') }}" onclick="toggleMobileMenu()">Kontak & Lokasi</a>
                @endif
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">
                        <x-icon name="lock" size="14" />
                        <span>Login CMS Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <button type="button" id="backToTopBtn" class="back-to-top" aria-label="Kembali ke atas halaman" title="Kembali ke atas">
        <x-icon name="arrow-up" size="18" />
    </button>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>{{ $siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA' }}</h3>
                    <p class="footer-desc">
                        {{ $siteSettings['site_description'] ?? 'Program Studi S1 Bisnis Digital, Fakultas Ekonomi dan Bisnis, Universitas Dharma Andalas (UNIDHA). Kampus pencetak wirausahawan dan profesional digital berkarakter unggul di Sumatera Barat.' }}
                    </p>
                    <div style="display:inline-flex;align-items:center;gap:8px;padding:4px 10px;background:rgba(255,255,255,0.06);border-radius:6px;font-size:12px;color:#e2e8f0;">
                        <x-icon name="shield-check" size="14" style="color:#e5c687;" />
                        <span>{{ $siteSettings['profil_akreditasi'] ?: 'Akreditasi BAN-PT / LAMEMBA' }}</span>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Navigasi Cepat</h4>
                    <div class="footer-links">
                        @if(isset($footerNav) && $footerNav->count() > 0)
                            @foreach($footerNav as $fNav)
                                <a href="{{ $fNav->resolved_url }}">{{ $fNav->label }}</a>
                            @endforeach
                        @else
                            <a href="{{ route('profil.index') }}">Tentang Prodi</a>
                            <a href="{{ route('akademik.kurikulum') }}">Struktur Kurikulum</a>
                            <a href="{{ route('dosen.index') }}">Tenaga Pengajar</a>
                            <a href="{{ route('fasilitas.index') }}">Fasilitas Kampus</a>
                            <a href="{{ route('contact.index') }}">Kontak Kami</a>
                        @endif
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Informasi Publik</h4>
                    <div class="footer-links">
                        <a href="{{ route('berita.index') }}">Berita & Informasi</a>
                        <a href="{{ route('media-prodi.index') }}">Album Media Prodi</a>
                        <a href="{{ route('agenda.index') }}">Agenda Kampus</a>
                        <a href="{{ route('faq.index') }}">Tanya Jawab (FAQ)</a>
                        <a href="{{ route('login') }}">Portal CMS Admin</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Alamat & Kontak</h4>
                    <p style="color:#cbd5e1;line-height:1.7;margin-bottom:10px;">
                        {{ $siteSettings['contact_address'] ?? "Universitas Dharma Andalas\nPadang, Sumatera Barat, Indonesia" }}
                    </p>
                    <p style="color:#e5c687;font-weight:600;">
                        {{ $siteSettings['contact_email'] ?? 'bisnisdigital@unidha.ac.id' }}
                    </p>
                    @if(!empty($siteSettings['contact_whatsapp']))
                        <p style="color:#94a3b8;font-size:12px;margin-top:6px;">
                            WA: {{ $siteSettings['contact_whatsapp'] }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    &copy; {{ date('Y') }} {{ $siteSettings['footer_copyright'] ?? ($siteSettings['site_name'] ?? 'S1 Bisnis Digital Universitas Dharma Andalas. All Rights Reserved.') }}
                </div>
                <div style="display:flex;align-items:center;gap:16px;">
                    <a href="{{ route('login') }}" style="color:#e2e8f0;display:inline-flex;align-items:center;gap:4px;">
                        <x-icon name="lock" size="12" />
                        <span>Staff Login</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            if (menu) {
                menu.classList.toggle('open');
                document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
            }
        }

        // Desktop Dropdown Click / Touch Support
        document.querySelectorAll('.nav-dropdown-trigger').forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                const parent = this.closest('.nav-dropdown');
                document.querySelectorAll('.nav-dropdown').forEach(d => {
                    if (d !== parent) d.classList.remove('active');
                });
                parent.classList.toggle('active');
                e.stopPropagation();
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('active'));
        });

        // 8 Golden Rules: Esc closes menus, Back-to-top shortcut, Submit feedback
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('active'));
                const menu = document.getElementById('mobileMenu');
                if (menu && menu.classList.contains('open')) toggleMobileMenu();
            }
        });

        const backToTopBtn = document.getElementById('backToTopBtn');
        if (backToTopBtn) {
            window.addEventListener('scroll', () => {
                backToTopBtn.classList.toggle('visible', window.scrollY > 360);
            }, { passive: true });
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(form => {
            form.addEventListener('submit', () => {
                const btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    const label = btn.querySelector('span');
                    if (label) label.textContent = 'Mengirim...';
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
