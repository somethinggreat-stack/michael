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
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary-black:   #000000;
            --secondary-black: #1a1a1a;
            --panel:           #131313;
            --accent-yellow:   #FFEB3B;
            --accent-red:      #E53935;
            --green:           #25D366;
            --text-white:      #ffffff;
            --text-gray:       #b0b0b0;
            --border-gray:     #333333;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--primary-black);
            color: var(--text-white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        .shell { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--secondary-black);
            border-right: 1px solid var(--border-gray);
            padding: 28px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .brand {
            padding: 0 24px 24px;
            border-bottom: 1px solid var(--border-gray);
            margin-bottom: 20px;
        }
        .brand-name {
            font-size: 17px; font-weight: 900; letter-spacing: -0.3px;
            color: var(--accent-red); line-height: 1.25;
        }
        .brand-sub { font-size: 11px; color: var(--text-gray); text-transform: uppercase; letter-spacing: 1.4px; margin-top: 4px; }

        .nav-section { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: #666; padding: 18px 24px 8px; font-weight: 700; }
        .nav-item {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; padding: 11px 24px; font-size: 14px; font-weight: 500;
            color: var(--text-gray); border-left: 3px solid transparent;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }
        .nav-item:hover { background: rgba(255,235,59,0.05); color: var(--text-white); }
        .nav-item.active { background: rgba(255,235,59,0.09); color: var(--accent-yellow); border-left-color: var(--accent-yellow); font-weight: 700; }
        .nav-count {
            background: var(--accent-red); color: #fff; font-size: 11px; font-weight: 800;
            min-width: 20px; text-align: center; padding: 1px 6px; border-radius: 10px;
        }

        /* ── Main ── */
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            padding: 18px 32px; border-bottom: 1px solid var(--border-gray);
            background: var(--secondary-black); position: sticky; top: 0; z-index: 20;
        }
        .page-title { font-size: 20px; font-weight: 800; }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: var(--primary-black); border: 1px solid var(--border-gray);
            border-radius: 8px; padding: 7px 12px;
        }
        .search-box input {
            background: transparent; border: 0; color: var(--text-white);
            font-family: inherit; font-size: 13px; width: 200px; outline: none;
        }
        .search-box input::placeholder { color: #666; }
        .who { font-size: 12px; color: var(--text-gray); }

        .content { padding: 28px 32px 60px; flex: 1; }

        /* ── Buttons ── */
        .btn {
            display: inline-block; padding: 9px 16px; border-radius: 8px;
            font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer;
            border: 1px solid var(--border-gray); background: var(--panel); color: var(--text-white);
            transition: all .15s ease;
        }
        .btn:hover { border-color: var(--accent-yellow); color: var(--accent-yellow); }
        .btn-primary { background: var(--accent-yellow); color: #000; border-color: var(--accent-yellow); }
        .btn-primary:hover { background: #ffe000; color: #000; }
        .btn-danger { background: transparent; border-color: var(--accent-red); color: var(--accent-red); }
        .btn-sm { padding: 5px 11px; font-size: 12px; }

        /* ── Stat cards ── */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 30px; }
        .stat {
            background: var(--panel); border: 1px solid var(--border-gray);
            border-radius: 12px; padding: 20px 22px; position: relative; overflow: hidden;
        }
        .stat::after {
            content: ''; position: absolute; top: 0; left: 0; width: 3px; height: 100%;
            background: var(--accent-yellow);
        }
        .stat.red::after { background: var(--accent-red); }
        .stat.green::after { background: var(--green); }
        .stat-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; color: var(--text-gray); font-weight: 700; }
        .stat-value { font-size: 30px; font-weight: 900; margin-top: 6px; letter-spacing: -1px; }
        .stat-meta { font-size: 12px; color: var(--text-gray); margin-top: 2px; }

        /* ── Panels & tables ── */
        .panel {
            background: var(--panel); border: 1px solid var(--border-gray);
            border-radius: 12px; overflow: hidden; margin-bottom: 24px;
        }
        .panel-head {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 16px 20px; border-bottom: 1px solid var(--border-gray); flex-wrap: wrap;
        }
        .panel-title { font-size: 15px; font-weight: 800; }
        .panel-body { padding: 20px; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        thead th {
            text-align: left; padding: 11px 20px; font-size: 10.5px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1.1px; color: var(--text-gray);
            border-bottom: 1px solid var(--border-gray); white-space: nowrap;
        }
        tbody td { padding: 13px 20px; border-bottom: 1px solid rgba(255,255,255,0.05); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }
        .cell-name { font-weight: 700; }
        .cell-sub { font-size: 12px; color: var(--text-gray); }
        .muted { color: var(--text-gray); }
        .nowrap { white-space: nowrap; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12.5px; }

        /* ── Badges ── */
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px;
            border: 1px solid; white-space: nowrap;
        }
        .badge-new       { color: var(--accent-yellow); border-color: rgba(255,235,59,.4); background: rgba(255,235,59,.1); }
        .badge-progress  { color: #4FC3F7; border-color: rgba(79,195,247,.4); background: rgba(79,195,247,.1); }
        .badge-good      { color: var(--green); border-color: rgba(37,211,102,.4); background: rgba(37,211,102,.1); }
        .badge-bad       { color: var(--accent-red); border-color: rgba(229,57,53,.4); background: rgba(229,57,53,.1); }
        .badge-neutral   { color: var(--text-gray); border-color: var(--border-gray); background: rgba(255,255,255,.03); }

        /* ── Forms ── */
        label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-gray); margin-bottom: 6px; }
        input[type=text], input[type=email], input[type=password], input[type=search],
        input[type=date], input[type=tel], select, textarea {
            width: 100%; padding: 11px 14px; background: var(--primary-black);
            border: 1px solid var(--border-gray); border-radius: 8px;
            color: var(--text-white); font-family: inherit; font-size: 14px; outline: none;
            transition: border-color .15s ease;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--accent-yellow); }
        textarea { resize: vertical; min-height: 90px; }
        .field { margin-bottom: 16px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* ── Detail rows ── */
        .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 0 24px; }
        .detail { padding: 11px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .detail-label { font-size: 10.5px; text-transform: uppercase; letter-spacing: 1.1px; color: var(--text-gray); font-weight: 700; }
        .detail-value { font-size: 14.5px; margin-top: 3px; word-break: break-word; }

        /* ── Alerts ── */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; border: 1px solid; }
        .alert-success { background: rgba(37,211,102,.1); border-color: rgba(37,211,102,.4); color: var(--green); }
        .alert-error   { background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.4); color: #ff8a85; }
        .alert-warn    { background: rgba(255,235,59,.08); border-color: rgba(255,235,59,.35); color: var(--accent-yellow); }

        .empty { padding: 44px 20px; text-align: center; color: var(--text-gray); font-size: 14px; }

        /* ── Filters ── */
        .filters { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .filters input[type=search] { width: 220px; }
        .filters select { width: auto; min-width: 140px; }

        /* ── Pagination (Laravel default markup) ── */
        .pagination-wrap { padding: 16px 20px; border-top: 1px solid var(--border-gray); }
        .pagination-wrap svg { width: 16px; height: 16px; }
        .pagination-wrap a, .pagination-wrap span {
            color: var(--text-gray); font-size: 13px; padding: 5px 9px;
            display: inline-block; border-radius: 6px;
        }
        .pagination-wrap a:hover { color: var(--accent-yellow); }

        .back-link { font-size: 13px; color: var(--text-gray); font-weight: 600; }
        .back-link:hover { color: var(--accent-yellow); }

        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; padding: 18px 0; }
            .content, .topbar { padding-left: 18px; padding-right: 18px; }
            .field-row { grid-template-columns: 1fr; }
            .search-box input { width: 130px; }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">GENIUS CREDIT BOUTIQUE</div>
            <div class="brand-sub">Operations</div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>Overview</span>
        </a>

        <div class="nav-section">Leads</div>
        @php
            $newContactLeads = \App\Models\Lead::where('source','contact_form')->where('status','new')->count();
            $newPopupLeads   = \App\Models\Lead::where('source','popup')->where('status','new')->count();
            $newOnboarding   = \App\Models\OnboardingSubmission::where('status','new')->count();
        @endphp
        <a href="{{ route('admin.contact-leads') }}" class="nav-item {{ request()->routeIs('admin.contact-leads') ? 'active' : '' }}">
            <span>Contact Page</span>
            @if($newContactLeads)<span class="nav-count">{{ $newContactLeads }}</span>@endif
        </a>
        <a href="{{ route('admin.popup-leads') }}" class="nav-item {{ request()->routeIs('admin.popup-leads') ? 'active' : '' }}">
            <span>Popup</span>
            @if($newPopupLeads)<span class="nav-count">{{ $newPopupLeads }}</span>@endif
        </a>

        <div class="nav-section">Clients</div>
        @php $newBusiness = \App\Models\BusinessOnboardingSubmission::where('status','new')->count(); @endphp
        <a href="{{ route('admin.onboarding') }}" class="nav-item {{ request()->routeIs('admin.onboarding*') ? 'active' : '' }}">
            <span>Client Files</span>
            @if($newOnboarding)<span class="nav-count">{{ $newOnboarding }}</span>@endif
        </a>
        <a href="{{ route('admin.business-files') }}" class="nav-item {{ request()->routeIs('admin.business-files*') ? 'active' : '' }}">
            <span>Business Files</span>
            @if($newBusiness)<span class="nav-count">{{ $newBusiness }}</span>@endif
        </a>
        @php $newReviews = \App\Models\ReportReview::where('status','new')->count(); @endphp
        <a href="{{ route('admin.report-reviews') }}" class="nav-item {{ request()->routeIs('admin.report-reviews*') ? 'active' : '' }}">
            <span>Report Reviews</span>
            @if($newReviews)<span class="nav-count">{{ $newReviews }}</span>@endif
        </a>

        <div class="nav-section">Billing</div>
        <a href="{{ route('admin.payments') }}" class="nav-item {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
            <span>Payments</span>
        </a>
        <a href="{{ route('admin.subscriptions') }}" class="nav-item {{ request()->routeIs('admin.subscriptions*') ? 'active' : '' }}">
            <span>Subscriptions</span>
        </a>
        <a href="{{ route('admin.webhooks') }}" class="nav-item {{ request()->routeIs('admin.webhooks*') ? 'active' : '' }}">
            <span>Webhook Log</span>
        </a>

        <div class="nav-section">Site</div>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="nav-item"><span>View Website ↗</span></a>
        <a href="{{ route('onboarding.show') }}" target="_blank" rel="noopener" class="nav-item"><span>Onboarding Link ↗</span></a>
    </aside>

    <div class="main">
        <div class="topbar">
            <div class="page-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-right">
                <form action="{{ route('admin.search') }}" method="GET" class="search-box">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search everyone…">
                </form>
                <span class="who">{{ auth()->user()->name ?? 'Admin' }}</span>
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
</div>
</body>
</html>
