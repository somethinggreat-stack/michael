<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            /* Layered near-black rather than flat #000 — surfaces need to read
               as separate planes or everything looks like one dark smear. */
            --bg:        #07080a;
            --surface:   #0e1013;
            --surface-2: #14171b;
            --surface-3: #1a1e23;
            --border:    #21262d;
            --border-lit:#2d343d;

            --yellow:    #FFEB3B;
            --yellow-dim:rgba(255,235,59,.10);
            --red:       #E53935;
            --green:     #25D366;
            --blue:      #4FC3F7;

            --text:      #e9edf2;
            --text-2:    #98a2b0;
            --text-3:    #5f6874;

            --sidebar-w: 264px;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        /* Scrollbars, everywhere */
        ::-webkit-scrollbar { width: 9px; height: 9px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #262c34; border-radius: 10px; border: 2px solid var(--bg); }
        ::-webkit-scrollbar-thumb:hover { background: #333b45; }

        /* ══════════ SIDEBAR ══════════
           Fixed and exactly viewport-height. The nav list is the only thing
           that scrolls, so the brand and footer stay pinned. */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: linear-gradient(180deg, var(--surface-2) 0%, var(--surface) 100%);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 60;
        }

        .brand {
            flex-shrink: 0;
            padding: 18px 22px 15px;
            border-bottom: 1px solid var(--border);
        }
        .brand-name {
            font-size: 15px; font-weight: 900; line-height: 1.25;
            color: var(--red); letter-spacing: -.2px;
        }
        .brand-name span { color: var(--text); display: block; }
        .brand-sub {
            font-size: 9.5px; color: var(--text-3); text-transform: uppercase;
            letter-spacing: 1.8px; margin-top: 6px; font-weight: 700;
        }

        /* Compact enough to fit a laptop screen without scrolling. The
           scrollbar is hidden rather than removed, so a very short window
           still reaches the last item instead of clipping it. */
        .nav {
            flex: 1; min-height: 0; overflow-y: auto;
            padding: 8px 0 12px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .nav::-webkit-scrollbar { width: 0; height: 0; display: none; }

        .nav-section {
            font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--text-3); padding: 12px 22px 5px; font-weight: 800;
        }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            margin: 1px 10px; padding: 7px 12px; border-radius: 8px;
            font-size: 13px; font-weight: 600; color: var(--text-2);
            position: relative;
            transition: background .14s ease, color .14s ease;
        }
        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; opacity: .8; }
        .nav-item span.label { flex: 1; min-width: 0; }
        .nav-item:hover { background: var(--surface-3); color: var(--text); }
        .nav-item:hover svg { opacity: 1; }

        .nav-item.active {
            background: linear-gradient(90deg, var(--yellow-dim), rgba(255,235,59,.02));
            color: var(--yellow); font-weight: 700;
        }
        .nav-item.active svg { opacity: 1; }
        .nav-item.active::before {
            content: ''; position: absolute; left: -10px; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px; border-radius: 0 3px 3px 0;
            background: var(--yellow);
        }

        .nav-count {
            background: var(--red); color: #fff; font-size: 10.5px; font-weight: 800;
            min-width: 19px; height: 19px; padding: 0 6px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 3px rgba(229,57,53,.12);
        }

        /* ══════════ MAIN ══════════ */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            position: sticky; top: 0; z-index: 40;
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            padding: 16px 30px;
            background: rgba(14,16,19,.86);
            backdrop-filter: saturate(160%) blur(14px);
            -webkit-backdrop-filter: saturate(160%) blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .page-title { font-size: 19px; font-weight: 800; letter-spacing: -.3px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .search-box {
            display: flex; align-items: center; gap: 9px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: 10px; padding: 8px 13px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .search-box:focus-within { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(255,235,59,.08); }
        .search-box svg { width: 14px; height: 14px; color: var(--text-3); flex-shrink: 0; }
        .search-box input {
            background: transparent; border: 0; color: var(--text);
            font-family: inherit; font-size: 13px; width: 190px; outline: none;
        }
        .search-box input::placeholder { color: var(--text-3); }

        .who {
            display: flex; align-items: center; gap: 9px;
            font-size: 12.5px; color: var(--text-2); font-weight: 600;
        }
        .avatar {
            width: 28px; height: 28px; border-radius: 8px;
            background: linear-gradient(135deg, var(--yellow), #ffb300);
            color: #000; font-size: 12px; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
        }

        .content { padding: 26px 30px 60px; flex: 1; }

        /* ══════════ BUTTONS ══════════ */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 15px; border-radius: 9px;
            font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer;
            border: 1px solid var(--border-lit); background: var(--surface-2); color: var(--text);
            transition: all .15s ease; white-space: nowrap;
        }
        .btn:hover { border-color: var(--yellow); color: var(--yellow); background: var(--surface-3); }
        .btn-primary { background: var(--yellow); color: #000; border-color: var(--yellow); }
        .btn-primary:hover { background: #ffe000; color: #000; border-color: #ffe000; }
        .btn-danger { background: transparent; border-color: rgba(229,57,53,.5); color: #ff8a85; }
        .btn-danger:hover { background: rgba(229,57,53,.1); border-color: var(--red); color: #ff8a85; }
        .btn-sm { padding: 6px 11px; font-size: 11.5px; }

        /* ══════════ STAT CARDS ══════════ */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(215px, 1fr)); gap: 15px; margin-bottom: 28px; }
        .stat {
            background: linear-gradient(155deg, var(--surface-2) 0%, var(--surface) 100%);
            border: 1px solid var(--border); border-radius: 14px;
            padding: 19px 20px; position: relative; overflow: hidden;
            transition: border-color .18s ease, transform .18s ease;
        }
        .stat:hover { border-color: var(--border-lit); transform: translateY(-2px); }
        .stat::after {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 2px;
            background: var(--yellow); opacity: .75;
        }
        .stat.red::after   { background: var(--red); }
        .stat.green::after { background: var(--green); }
        .stat.blue::after  { background: var(--blue); }

        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .stat-label {
            font-size: 10.5px; text-transform: uppercase; letter-spacing: 1.2px;
            color: var(--text-2); font-weight: 800;
        }
        .stat-icon {
            width: 28px; height: 28px; border-radius: 8px; flex-shrink: 0;
            background: var(--surface-3); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
        }
        .stat-icon svg { width: 14px; height: 14px; color: var(--text-2); }
        .stat-value { font-size: 29px; font-weight: 900; margin-top: 10px; letter-spacing: -1.2px; line-height: 1; }
        .stat-meta { font-size: 11.5px; color: var(--text-3); margin-top: 7px; }

        /* ══════════ PANELS & TABLES ══════════ */
        .panel {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden; margin-bottom: 20px;
        }
        .panel-head {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 15px 20px; border-bottom: 1px solid var(--border); flex-wrap: wrap;
            background: var(--surface-2);
        }
        .panel-title { font-size: 14.5px; font-weight: 800; letter-spacing: -.2px; }
        .panel-body { padding: 20px; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th {
            text-align: left; padding: 10px 20px; font-size: 10px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1.1px; color: var(--text-3);
            border-bottom: 1px solid var(--border); white-space: nowrap;
            background: var(--surface-2);
        }
        tbody td { padding: 13px 20px; border-bottom: 1px solid rgba(255,255,255,.035); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr { transition: background .12s ease; }
        tbody tr:hover { background: rgba(255,255,255,.022); }
        .cell-name { font-weight: 700; color: var(--text); }
        .cell-sub { font-size: 11.5px; color: var(--text-3); margin-top: 1px; }
        .muted { color: var(--text-2); }
        .nowrap { white-space: nowrap; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; color: var(--text-2); }
        .money { font-weight: 800; color: var(--text); }

        /* ══════════ BADGES ══════════ */
        .badge {
            display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 20px;
            font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px;
            border: 1px solid; white-space: nowrap;
        }
        .badge-new      { color: var(--yellow); border-color: rgba(255,235,59,.35); background: rgba(255,235,59,.08); }
        .badge-progress { color: var(--blue);   border-color: rgba(79,195,247,.35); background: rgba(79,195,247,.08); }
        .badge-good     { color: var(--green);  border-color: rgba(37,211,102,.35); background: rgba(37,211,102,.08); }
        .badge-bad      { color: #ff8a85;       border-color: rgba(229,57,53,.35);  background: rgba(229,57,53,.08); }
        .badge-neutral  { color: var(--text-3); border-color: var(--border-lit);    background: rgba(255,255,255,.025); }

        /* ══════════ FORMS ══════════ */
        label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-2); margin-bottom: 7px; }
        input[type=text], input[type=email], input[type=password], input[type=search],
        input[type=date], input[type=tel], select, textarea {
            width: 100%; padding: 11px 14px; background: var(--bg);
            border: 1px solid var(--border); border-radius: 9px;
            color: var(--text); font-family: inherit; font-size: 13.5px; outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(255,235,59,.08); }
        textarea { resize: vertical; min-height: 92px; line-height: 1.65; }
        .field { margin-bottom: 16px; }

        /* ══════════ DETAIL ROWS ══════════ */
        .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 0 26px; }
        .detail { padding: 11px 0; border-bottom: 1px solid rgba(255,255,255,.04); }
        .detail-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1.1px; color: var(--text-3); font-weight: 800; }
        .detail-value { font-size: 14px; margin-top: 4px; word-break: break-word; }

        /* ══════════ ALERTS ══════════ */
        .alert { padding: 13px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 20px; border: 1px solid; }
        .alert-success { background: rgba(37,211,102,.08); border-color: rgba(37,211,102,.35); color: #8ff0b6; }
        .alert-error   { background: rgba(229,57,53,.08); border-color: rgba(229,57,53,.35); color: #ff9b96; }
        .alert-warn    { background: rgba(255,235,59,.06); border-color: rgba(255,235,59,.3); color: #e8dc93; }

        .empty { padding: 50px 20px; text-align: center; color: var(--text-3); font-size: 13.5px; }

        .filters { display: flex; gap: 9px; flex-wrap: wrap; align-items: center; }
        .filters input[type=search] { width: 215px; }
        .filters select { width: auto; min-width: 140px; }

        .pagination-wrap { padding: 14px 20px; border-top: 1px solid var(--border); background: var(--surface-2); }

        .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; color: var(--text-3); font-weight: 700; }
        .back-link:hover { color: var(--yellow); }

        /* ══════════ MOBILE ══════════ */
        .menu-btn { display: none; }
        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .24s ease;
                box-shadow: 0 0 60px rgba(0,0,0,.7);
            }
            body.nav-open .sidebar { transform: translateX(0); }
            .main { margin-left: 0; }
            .menu-btn { display: inline-flex; }
            .content, .topbar { padding-left: 16px; padding-right: 16px; }
            .search-box input { width: 110px; }
            body.nav-open::after {
                content: ''; position: fixed; inset: 0; z-index: 50;
                background: rgba(0,0,0,.6);
            }
        }
    </style>
</head>
<body>

@php
    $newContactLeads = \App\Models\Lead::where('source','contact_form')->where('status','new')->count();
    $newPopupLeads   = \App\Models\Lead::where('source','popup')->where('status','new')->count();
    $newDownloads    = \App\Models\Lead::where('source','free_download')->where('status','new')->count();
    $newOnboarding   = \App\Models\OnboardingSubmission::where('status','new')->count();
    $newBusiness     = \App\Models\BusinessOnboardingSubmission::where('status','new')->count();
    $newReviews      = \App\Models\ReportReview::where('status','new')->count();
@endphp

<aside class="sidebar">
    <div class="brand">
        <div class="brand-name">GENIUS<span>CREDIT BOUTIQUE</span></div>
        <div class="brand-sub">Operations</div>
    </div>

    <nav class="nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            <span class="label">Overview</span>
        </a>

        <div class="nav-section">Leads</div>
        <a href="{{ route('admin.contact-leads') }}" class="nav-item {{ request()->routeIs('admin.contact-leads') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 8l8 5 8-5"/></svg>
            <span class="label">Contact Page</span>
            @if($newContactLeads)<span class="nav-count">{{ $newContactLeads }}</span>@endif
        </a>
        <a href="{{ route('admin.popup-leads') }}" class="nav-item {{ request()->routeIs('admin.popup-leads') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M8 10h8M8 14h5"/></svg>
            <span class="label">Popup</span>
            @if($newPopupLeads)<span class="nav-count">{{ $newPopupLeads }}</span>@endif
        </a>
        <a href="{{ route('admin.download-leads') }}" class="nav-item {{ request()->routeIs('admin.download-leads') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M4 20h16"/></svg>
            <span class="label">Free Downloads</span>
            @if($newDownloads)<span class="nav-count">{{ $newDownloads }}</span>@endif
        </a>

        <div class="nav-section">Clients</div>
        <a href="{{ route('admin.credit-clients') }}" class="nav-item {{ request()->routeIs('admin.credit-clients') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/></svg>
            <span class="label">Credit Repair Clients</span>
        </a>
        <a href="{{ route('admin.onboarding') }}" class="nav-item {{ request()->routeIs('admin.onboarding*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
            <span class="label">Client Files</span>
            @if($newOnboarding)<span class="nav-count">{{ $newOnboarding }}</span>@endif
        </a>
        <a href="{{ route('admin.business-files') }}" class="nav-item {{ request()->routeIs('admin.business-files*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
            <span class="label">Business Files</span>
            @if($newBusiness)<span class="nav-count">{{ $newBusiness }}</span>@endif
        </a>
        <a href="{{ route('admin.report-reviews') }}" class="nav-item {{ request()->routeIs('admin.report-reviews*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M9 15l2 2 4-4"/></svg>
            <span class="label">Report Reviews</span>
            @if($newReviews)<span class="nav-count">{{ $newReviews }}</span>@endif
        </a>

        <div class="nav-section">Billing</div>
        <a href="{{ route('admin.payments') }}" class="nav-item {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
            <span class="label">Payments</span>
        </a>
        <a href="{{ route('admin.subscriptions') }}" class="nav-item {{ request()->routeIs('admin.subscriptions*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 11-3-6.7"/><path d="M21 3v6h-6"/></svg>
            <span class="label">Subscriptions</span>
        </a>
        <a href="{{ route('admin.webhooks') }}" class="nav-item {{ request()->routeIs('admin.webhooks*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 17h5l3-10 3 6h5"/></svg>
            <span class="label">Webhook Log</span>
        </a>

        <div class="nav-section">Site</div>
        <a href="{{ route('admin.diagnostics') }}" class="nav-item {{ request()->routeIs('admin.diagnostics') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            <span class="label">System Check</span>
        </a>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 010 18 15 15 0 010-18"/></svg>
            <span class="label">View Website</span>
        </a>
        <a href="{{ route('onboarding.show') }}" target="_blank" rel="noopener" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 007.5.5l3-3a5 5 0 00-7-7l-1.5 1.5"/><path d="M14 11a5 5 0 00-7.5-.5l-3 3a5 5 0 007 7L12 19"/></svg>
            <span class="label">Onboarding Link</span>
        </a>
    </nav>
</aside>

<div class="main">
    <div class="topbar">
        <div style="display:flex; align-items:center; gap:12px;">
            <button class="btn btn-sm menu-btn" onclick="document.body.classList.toggle('nav-open')" aria-label="Menu">☰</button>
            <div class="page-title">@yield('title', 'Dashboard')</div>
        </div>

        <div class="topbar-right">
            <form action="{{ route('admin.search') }}" method="GET" class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search everyone…">
            </form>

            <div class="who">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm">Log out</button>
            </form>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    // Close the mobile drawer when the backdrop is tapped.
    document.addEventListener('click', function (e) {
        if (document.body.classList.contains('nav-open')
            && !e.target.closest('.sidebar')
            && !e.target.closest('.menu-btn')) {
            document.body.classList.remove('nav-open');
        }
    });
</script>
</body>
</html>
