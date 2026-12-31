<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-w: 260px;
            --sidebar-collapsed-w: 72px;
            --topbar-h: 64px;
            --primary: #1b365d;
            --primary-hover: #132847;
            --primary-light: #eef2f7;
            --navy: #0f1e33;
            --navy-light: #1e3250;
            --accent: #9a6b2f;
            --accent-light: #fbf7f0;
            --bg: #f6f7f9;
            --white: #ffffff;
            --text: #111827;
            --muted: #4b5563;
            --border: #dce1e8;
            --border-soft: #e2e6ed;
            --success: #166534;
            --danger: #991b1b;
            --warning: #92400e;
            --info: #1e40af;
            --radius: 10px;
            /* Clean Institutional Elevation */
            --neu-shadow-sm: 0 1px 2px rgba(15, 30, 51, 0.05);
            --neu-shadow: 0 1px 3px rgba(15, 30, 51, 0.06), 0 1px 2px rgba(15, 30, 51, 0.04);
            --neu-shadow-lg: 0 8px 20px rgba(15, 30, 51, 0.08);
            --neu-inset: inset 0 1px 2px rgba(15, 30, 51, 0.05);
        }
        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; }

        /* ─── Sidebar ──────────────────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--navy);
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            z-index: 40;
            transition: transform .25s ease, width .2s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-brand {
            padding: 18px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            background: var(--primary);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 8px;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
        }
        .sidebar-brand-text { font-size: 14px; font-weight: 700; color: #fff; line-height: 1.3; }
        .sidebar-brand-text span { display: block; font-size: 10px; font-weight: 500; color: #94a3b8; margin-top: 2px; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 14px 0;
        }
        .sidebar-label {
            padding: 10px 20px 6px;
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            transition: background .2s, color .2s, border-color .2s;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,.05);
            color: #f1f5f9;
        }
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.10);
            color: #ffffff;
            border-left-color: #d6b679;
            font-weight: 600;
        }
        .sidebar-link .icon {
            width: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: currentColor;
        }
        .sidebar-link .badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            min-width: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
        }
        .sidebar-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ─── Topbar ───────────────────────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-soft);
            box-shadow: 0 2px 10px rgba(160, 175, 195, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 30;
            transition: left .3s ease;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.2px;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            padding: 5px 12px 5px 6px;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 999px;
            box-shadow: var(--neu-shadow-sm);
        }
        .topbar-user-avatar {
            width: 32px; height: 32px;
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 12px;
        }
        /* Quick Jump Button (8 Golden Rules: Shortcuts) */
        .quick-jump-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #f8f9fb;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12.5px;
            color: var(--muted);
            cursor: pointer;
            transition: border-color .15s, color .15s, background .15s;
        }
        .quick-jump-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }
        .kbd-hint {
            font-size: 10.5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            padding: 1px 6px;
            border-radius: 4px;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--muted);
        }
        .dirty-badge {
            display: none;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--accent-light);
            color: var(--accent);
            border: 1px solid rgba(154, 107, 47, 0.28);
            font-size: 11.5px;
            font-weight: 600;
        }
        .dirty-badge.visible {
            display: inline-flex;
        }
        /* Sidebar Collapse State (Rule 7: Locus of Control) */
        .btn-sidebar-collapse {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            padding: 7px 9px;
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color .15s, border-color .15s;
        }
        .btn-sidebar-collapse:hover {
            color: var(--primary);
            border-color: var(--primary);
        }
        body.sidebar-collapsed .sidebar { width: var(--sidebar-collapsed-w); }
        body.sidebar-collapsed .sidebar-brand-text,
        body.sidebar-collapsed .sidebar-label,
        body.sidebar-collapsed .sidebar-link span:not(.icon),
        body.sidebar-collapsed .logout-btn span:not(.icon) { display: none; }
        body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 18px 10px; }
        body.sidebar-collapsed .sidebar-link,
        body.sidebar-collapsed .logout-btn { justify-content: center; padding: 11px 0; }
        body.sidebar-collapsed .topbar { left: var(--sidebar-collapsed-w); }
        body.sidebar-collapsed .main-content { margin-left: var(--sidebar-collapsed-w); }
        .btn-hamburger {
            display: none;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            padding: 8px;
            color: var(--text);
            box-shadow: var(--neu-shadow-sm);
        }

        /* ─── Main Content ─────────────────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
            transition: margin-left .3s ease;
        }
        .content-body {
            padding: 28px;
        }

        /* ─── Common Components ────────────────────────────────────── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 20px;
        }
        .breadcrumb a {
            color: var(--muted);
            transition: color .15s;
        }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep {
            color: #cbd5e1;
            display: inline-flex;
            align-items: center;
        }

        /* Minimal Neumorphic Card */
        .card {
            background: var(--white);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius);
            box-shadow: var(--neu-shadow);
            overflow: hidden;
            transition: box-shadow .2s;
        }
        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .card-header h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.2px;
        }
        .card-body { padding: 22px; }
        .card-body.no-pad { padding: 0; }

        /* Minimal Neumorphic Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 26px;
        }
        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 18px;
            background: var(--white);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            text-decoration: none;
            box-shadow: var(--neu-shadow);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--neu-shadow-lg);
        }
        .stat-icon {
            width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px;
            flex-shrink: 0;
            border: 1px solid var(--border);
        }
        .stat-icon.blue,
        .stat-icon.green,
        .stat-icon.purple,
        .stat-icon.teal,
        .stat-icon.sky    { background: var(--primary-light); color: var(--primary); }
        .stat-icon.amber  { background: var(--accent-light); color: var(--accent); border-color: rgba(154, 107, 47, 0.22); }
        .stat-icon.rose   { background: #fef2f2; color: var(--danger); border-color: #fecaca; }
        .stat-number { font-size: 24px; font-weight: 800; color: var(--text); line-height: 1.1; letter-spacing: -0.5px; }
        .stat-label { font-size: 12px; color: var(--muted); margin-top: 4px; font-weight: 500; }

        /* Clean Institutional Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all .16s ease;
            text-decoration: none;
            line-height: 1.4;
            background: #ffffff;
            color: var(--text);
            box-shadow: var(--neu-shadow-sm);
        }
        .btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            box-shadow: var(--neu-shadow);
            transform: translateY(-1px);
        }
        .btn:active {
            box-shadow: var(--neu-inset);
            transform: translateY(0);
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
            box-shadow: 0 2px 6px rgba(27, 54, 93, 0.22);
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(27, 54, 93, 0.28);
        }
        .btn-secondary {
            background: #ffffff;
            color: var(--text);
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }
        .btn-danger {
            background: #ffffff;
            color: var(--danger);
            border-color: #fca5a5;
            box-shadow: var(--neu-shadow-sm);
        }
        .btn-danger:hover {
            background: #fef2f2;
            border-color: #ef4444;
        }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 7px; }

        /* ─── Table ────────────────────────────────────────────────── */
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .data-table thead th {
            padding: 12px 18px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .6px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table tbody td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text);
            vertical-align: middle;
        }
        .data-table tbody tr {
            transition: background .15s;
        }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table .text-muted { color: var(--muted); font-size: 12px; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .2px;
        }
        .badge-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-info    { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-danger  { background: #ffe4e6; color: #9f1239; border: 1px solid #fecdd3; }

        /* ─── Forms with Minimal Neumorphic Inset ───────────────────── */
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group label .required {
            color: var(--danger);
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
            box-shadow: var(--neu-inset);
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .form-control:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.14);
        }
        .form-control.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .12);
        }
        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control { appearance: auto; }
        .form-hint { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .form-error { font-size: 12px; color: var(--danger); margin-top: 4px; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ─── Alert ────────────────────────────────────────────────── */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            box-shadow: var(--neu-shadow-sm);
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger  { background: #fff1f2; color: #9f1239; border: 1px solid #fecdd3; }
        .alert-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }

        .empty-state {
            text-align: center;
            padding: 44px 20px;
            color: var(--muted);
        }
        .empty-state .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background: #f1f5f9;
            color: var(--muted);
            border-radius: 16px;
            margin-bottom: 14px;
            box-shadow: var(--neu-inset);
        }
        .empty-state h4 { font-size: 15px; color: var(--text); margin-bottom: 4px; font-weight: 700; }
        .empty-state p { font-size: 13px; }

        .pagination-wrap { padding: 16px 20px; }

        /* ─── Overlay ──────────────────────────────────────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            backdrop-filter: blur(4px);
            z-index: 35;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .search-bar input,
        .search-bar select {
            padding: 8px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            background: #ffffff;
            box-shadow: var(--neu-inset);
            transition: border-color .15s, background .15s;
        }
        .search-bar input:focus,
        .search-bar select:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.12);
        }

        /* ─── 8 Golden Rules: Accessible Confirmation Modal & Command Palette ─── */
        .cms-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 30, 51, 0.55);
            backdrop-filter: blur(3px);
            z-index: 120;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .cms-modal-backdrop.open { display: flex; }
        .cms-modal-dialog {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 20px 45px rgba(15, 30, 51, 0.25);
            overflow: hidden;
        }
        .cms-modal-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8f9fb;
        }
        .cms-modal-body { padding: 20px; font-size: 13.5px; color: var(--text); line-height: 1.6; }
        .cms-modal-foot {
            padding: 14px 20px;
            border-top: 1px solid var(--border);
            background: #f8f9fb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .cmd-palette-dialog {
            max-width: 520px;
            align-self: flex-start;
            margin-top: 10vh;
        }
        .cmd-input-wrap {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cmd-input-wrap input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
        }
        .cmd-results {
            max-height: 320px;
            overflow-y: auto;
            padding: 8px;
        }
        .cmd-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--text);
            cursor: pointer;
        }
        .cmd-item:hover,
        .cmd-item.selected {
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 600;
        }
        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            opacity: 0.7;
            padding: 2px;
            display: inline-flex;
        }
        .alert-close:hover { opacity: 1; }
        @media (max-width: 1024px) {
            .btn-sidebar-collapse { display: none; }
        }
        @media (max-width: 640px) {
            .quick-jump-btn span:not(.icon-wrap) { display: none; }
            .quick-jump-btn .kbd-hint { display: none; }
        }

        .img-thumb {
            width: 42px; height: 42px;
            border-radius: 10px;
            object-fit: cover;
            background: #f1f5f9;
            border: 1px solid var(--border);
            box-shadow: var(--neu-shadow-sm);
        }

        /* ─── Logout Form ──────────────────────────────────────────── */
        .logout-form {
            display: inline;
        }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 10px 20px;
            background: none;
            border: none;
            border-left: 3px solid transparent;
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            color: #94a3b8;
            cursor: pointer;
            transition: background .15s, color .15s;
        }
        .logout-btn:hover {
            background: rgba(239,68,68,.12);
            color: #fca5a5;
        }

        /* ─── Responsive ───────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay.show {
                display: block;
            }
            .topbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .btn-hamburger {
                display: inline-flex;
            }
        }
        @media (max-width: 640px) {
            .content-body {
                padding: 18px;
            }
            .stat-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .card-header {
                padding: 14px 18px;
            }
            .card-body {
                padding: 18px;
            }
            .search-bar {
                width: 100%;
            }
            .search-bar input,
            .search-bar select {
                width: 100%;
                min-width: 0;
            }
        }
        @media (max-width: 420px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">BD</div>
            <div class="sidebar-brand-text">
                Bisnis Digital
                <span>CMS Admin Panel</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon"><x-icon name="dashboard" size="18" /></span>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-label" style="margin-top:10px;">Konten & Publikasi</div>

            <a href="{{ route('admin.posts.index') }}" class="sidebar-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="newspaper" size="18" /></span>
                <span>Berita</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="folder" size="18" /></span>
                <span>Kategori Berita</span>
            </a>

            <div class="sidebar-label" style="margin-top:10px;">Akademik & Kampus</div>

            <a href="{{ route('admin.kurikulum.index') }}" class="sidebar-link {{ request()->routeIs('admin.kurikulum.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="graduation-cap" size="18" /></span>
                <span>Kurikulum & MK</span>
            </a>
            <a href="{{ route('admin.kalender.index') }}" class="sidebar-link {{ request()->routeIs('admin.kalender.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="calendar" size="18" /></span>
                <span>Kalender Akademik</span>
            </a>
            <a href="{{ route('admin.dosen.index') }}" class="sidebar-link {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="users" size="18" /></span>
                <span>Data Dosen</span>
            </a>
            <a href="{{ route('admin.fasilitas.index') }}" class="sidebar-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="building" size="18" /></span>
                <span>Fasilitas</span>
            </a>

            <div class="sidebar-label" style="margin-top:10px;">Kemahasiswaan</div>

            <a href="{{ route('admin.kemahasiswaan.index') }}" class="sidebar-link {{ request()->routeIs('admin.kemahasiswaan.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="users" size="18" /></span>
                <span>HIMBIG</span>
            </a>
            <a href="{{ route('admin.alumni.index') }}" class="sidebar-link {{ request()->routeIs('admin.alumni.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="briefcase" size="18" /></span>
                <span>Alumni</span>
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="chat" size="18" /></span>
                <span>Testimonial</span>
            </a>

            <div class="sidebar-label" style="margin-top:10px;">Media & Informasi</div>

            <a href="{{ route('admin.album-media.index') }}" class="sidebar-link {{ request()->routeIs('admin.album-media.*') || request()->routeIs('admin.media-prodi.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="image" size="18" /></span>
                <span>Album Media Prodi</span>
            </a>
            <a href="{{ route('admin.faq.index') }}" class="sidebar-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="faq" size="18" /></span>
                <span>FAQ (Tanya Jawab)</span>
            </a>

            <div class="sidebar-label" style="margin-top:10px;">Kelola Website</div>

            <a href="{{ route('admin.navigations.index') }}" class="sidebar-link {{ request()->routeIs('admin.navigations.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="navigation" size="18" /></span>
                <span>Navigasi Menu</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="mail" size="18" /></span>
                <span>Pesan Masuk</span>
                @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
                @if($unreadCount > 0)
                    <span class="badge">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="icon"><x-icon name="settings" size="18" /></span>
                <span>Pengaturan CMS</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                <span class="icon"><x-icon name="globe" size="18" /></span>
                <span>Lihat Website</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <span class="icon"><x-icon name="log-out" size="18" /></span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="btn-hamburger" onclick="toggleSidebar()" aria-label="Toggle menu">
                <x-icon name="menu" size="20" />
            </button>
            <button class="btn-sidebar-collapse" id="sidebarCollapseBtn" onclick="toggleSidebarCollapse()" aria-label="Kecilkan atau lebarkan sidebar" title="Toggle Sidebar">
                <x-icon name="menu" size="17" />
            </button>
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            <span class="dirty-badge" id="unsavedIndicator" aria-live="polite">
                <x-icon name="alert-circle" size="13" />
                <span>Perubahan belum disimpan (Ctrl+S)</span>
            </span>
        </div>
        <div class="topbar-right">
            <button type="button" class="quick-jump-btn" onclick="openCmdPalette()" title="Lompat cepat antar menu CMS (Ctrl+K)">
                <span class="icon-wrap" style="display:inline-flex;"><x-icon name="search" size="14" /></span>
                <span>Cari Menu...</span>
                <span class="kbd-hint">Ctrl+K</span>
            </button>
            <div class="topbar-user">
                <div class="topbar-user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success" role="status">
                    <x-icon name="check" size="18" />
                    <span>{{ session('success') }}</span>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">
                        <x-icon name="x" size="15" />
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <x-icon name="x" size="18" />
                    <span>{{ session('error') }}</span>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">
                        <x-icon name="x" size="15" />
                    </button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- 8 Golden Rules: Accessible Confirmation Modal (Rule 4 & 5: Closure & Error Prevention) -->
    <div class="cms-modal-backdrop" id="cmsConfirmModal" role="dialog" aria-modal="true" aria-labelledby="cmsConfirmTitle">
        <div class="cms-modal-dialog" onclick="event.stopPropagation()">
            <div class="cms-modal-head">
                <strong id="cmsConfirmTitle" style="font-size:15px;color:var(--navy);display:flex;align-items:center;gap:8px;">
                    <x-icon name="alert-circle" size="18" style="color:var(--danger);" />
                    <span>Konfirmasi Tindakan</span>
                </strong>
                <button type="button" class="alert-close" onclick="closeConfirmModal()" aria-label="Tutup dialog">
                    <x-icon name="x" size="18" />
                </button>
            </div>
            <div class="cms-modal-body" id="cmsConfirmMessage">
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </div>
            <div class="cms-modal-foot">
                <button type="button" class="btn btn-secondary btn-sm" id="cmsConfirmCancelBtn" onclick="closeConfirmModal()">Batal</button>
                <button type="button" class="btn btn-primary btn-sm" id="cmsConfirmOkBtn" style="background:var(--danger);border-color:var(--danger);">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- 8 Golden Rules: Quick Jump Command Palette (Rule 2: Shortcuts) -->
    <div class="cms-modal-backdrop" id="cmdPaletteModal" role="dialog" aria-modal="true" aria-label="Navigasi Cepat CMS" onclick="closeCmdPalette()">
        <div class="cms-modal-dialog cmd-palette-dialog" onclick="event.stopPropagation()">
            <div class="cmd-input-wrap">
                <x-icon name="search" size="17" style="color:var(--muted);" />
                <input type="text" id="cmdPaletteInput" placeholder="Ketik nama menu CMS (contoh: Dosen, Berita, Pengaturan)..." autocomplete="off">
                <span class="kbd-hint">Esc</span>
            </div>
            <div class="cmd-results" id="cmdPaletteResults"></div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
        function toggleSidebarCollapse() {
            document.body.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('cms_sidebar_collapsed', document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
            } catch (e) {}
        }
        try {
            if (localStorage.getItem('cms_sidebar_collapsed') === '1' && window.innerWidth > 1024) {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {}

        // Close sidebar when clicking a link on mobile
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 1024) closeSidebar();
            });
        });

        // ─── 8 Golden Rules: Custom Closure Confirmation Dialog ───
        let pendingConfirmAction = null;
        function openConfirmModal(message, onConfirm) {
            const modal = document.getElementById('cmsConfirmModal');
            document.getElementById('cmsConfirmMessage').textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            pendingConfirmAction = onConfirm;
            modal.classList.add('open');
            document.getElementById('cmsConfirmCancelBtn').focus();
        }
        function closeConfirmModal() {
            document.getElementById('cmsConfirmModal').classList.remove('open');
            pendingConfirmAction = null;
        }
        document.getElementById('cmsConfirmOkBtn').addEventListener('click', () => {
            const fn = pendingConfirmAction;
            closeConfirmModal();
            if (typeof fn === 'function') fn();
        });
        document.getElementById('cmsConfirmModal').addEventListener('click', closeConfirmModal);

        // Intercept inline onsubmit/onclick confirm() calls cleanly
        document.querySelectorAll('form[onsubmit*="confirm("]').forEach(form => {
            const raw = form.getAttribute('onsubmit') || '';
            const match = raw.match(/confirm\((['"])(.*?)\1\)/);
            if (match) {
                const msg = match[2];
                form.removeAttribute('onsubmit');
                form.addEventListener('submit', function(e) {
                    if (form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    openConfirmModal(msg, () => {
                        form.dataset.confirmed = '1';
                        form.submit();
                    });
                });
            }
        });
        document.querySelectorAll('button[onclick*="confirm("], a[onclick*="confirm("]').forEach(el => {
            const raw = el.getAttribute('onclick') || '';
            const match = raw.match(/confirm\((['"])(.*?)\1\)/);
            if (match) {
                const msg = match[2];
                el.removeAttribute('onclick');
                el.addEventListener('click', function(e) {
                    if (el.dataset.confirmed === '1') return;
                    e.preventDefault();
                    openConfirmModal(msg, () => {
                        el.dataset.confirmed = '1';
                        if (el.tagName === 'BUTTON' && el.form) {
                            const action = el.getAttribute('formaction');
                            if (action) el.form.setAttribute('action', action);
                            el.form.dataset.confirmed = '1';
                            el.form.submit();
                        } else {
                            el.click();
                        }
                    });
                });
            }
        });

        // ─── 8 Golden Rules: Unsaved Changes Guard & Loading Feedback ───
        let formDirty = false;
        const unsavedBadge = document.getElementById('unsavedIndicator');
        const trackedForms = document.querySelectorAll('.content-body form:not(.search-bar)');
        trackedForms.forEach(form => {
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET') return;
            form.addEventListener('input', () => {
                formDirty = true;
                if (unsavedBadge) unsavedBadge.classList.add('visible');
            });
            form.addEventListener('change', () => {
                formDirty = true;
                if (unsavedBadge) unsavedBadge.classList.add('visible');
            });
            form.addEventListener('submit', () => {
                formDirty = false;
                if (unsavedBadge) unsavedBadge.classList.remove('visible');
                const submitBtn = form.querySelector('button[type="submit"].btn-primary');
                if (submitBtn && !submitBtn.disabled) {
                    setTimeout(() => {
                        submitBtn.disabled = true;
                        const sp = submitBtn.querySelector('span');
                        if (sp) sp.textContent = 'Menyimpan...';
                    }, 10);
                }
            });
        });
        window.addEventListener('beforeunload', (e) => {
            if (formDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // ─── 8 Golden Rules: Command Palette & Keyboard Shortcuts (Ctrl+K, Ctrl+S, Esc) ───
        const navItems = Array.from(document.querySelectorAll('.sidebar-nav .sidebar-link')).map(a => ({
            label: a.textContent.trim().replace(/\s+/g, ' '),
            href: a.getAttribute('href')
        })).filter(x => x.href && x.href !== '#');

        let cmdIndex = 0;
        let cmdFiltered = navItems;
        function renderCmdResults(query) {
            const q = (query || '').toLowerCase().trim();
            cmdFiltered = q ? navItems.filter(i => i.label.toLowerCase().includes(q)) : navItems;
            cmdIndex = 0;
            const container = document.getElementById('cmdPaletteResults');
            if (!cmdFiltered.length) {
                container.innerHTML = '<div style="padding:18px;text-align:center;color:var(--muted);font-size:13px;">Menu tidak ditemukan.</div>';
                return;
            }
            container.innerHTML = cmdFiltered.map((item, idx) =>
                `<a href="${item.href}" class="cmd-item ${idx === 0 ? 'selected' : ''}" data-idx="${idx}">
                    <span>${item.label}</span>
                    <span class="kbd-hint">Enter</span>
                </a>`
            ).join('');
        }
        function openCmdPalette() {
            const modal = document.getElementById('cmdPaletteModal');
            modal.classList.add('open');
            const input = document.getElementById('cmdPaletteInput');
            input.value = '';
            renderCmdResults('');
            setTimeout(() => input.focus(), 30);
        }
        function closeCmdPalette() {
            document.getElementById('cmdPaletteModal').classList.remove('open');
        }
        document.getElementById('cmdPaletteInput').addEventListener('input', (e) => renderCmdResults(e.target.value));
        document.getElementById('cmdPaletteInput').addEventListener('keydown', (e) => {
            const items = document.querySelectorAll('#cmdPaletteResults .cmd-item');
            if (!items.length) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                cmdIndex = (cmdIndex + 1) % items.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                cmdIndex = (cmdIndex - 1 + items.length) % items.length;
            } else if (e.key === 'Enter') {
                e.preventDefault();
                items[cmdIndex]?.click();
                return;
            } else {
                return;
            }
            items.forEach((el, i) => el.classList.toggle('selected', i === cmdIndex));
            items[cmdIndex]?.scrollIntoView({ block: 'nearest' });
        });

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openCmdPalette();
            } else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                const primaryForm = document.querySelector('.content-body form:not(.search-bar):not([method="GET"])');
                const saveBtn = primaryForm?.querySelector('button[type="submit"].btn-primary');
                if (saveBtn) {
                    e.preventDefault();
                    saveBtn.click();
                }
            } else if (e.key === 'Escape') {
                closeCmdPalette();
                closeConfirmModal();
                closeSidebar();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
