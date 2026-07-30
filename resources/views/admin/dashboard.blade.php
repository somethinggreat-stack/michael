@extends('admin.layout')
@section('title', 'Overview')

@section('content')

<style>
    /* ── Welcome banner ── */
    .hero-banner {
        position: relative; overflow: hidden;
        border: 1px solid var(--border-lit); border-radius: 18px;
        background:
            radial-gradient(900px 300px at 8% -30%, rgba(229,57,53,.16), transparent 60%),
            radial-gradient(700px 280px at 92% 130%, rgba(255,235,59,.10), transparent 60%),
            linear-gradient(135deg, #16191d 0%, #0d0f12 100%);
        padding: 30px 32px; margin-bottom: 22px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 30px; flex-wrap: wrap;
    }
    .hero-banner::before {
        content: ''; position: absolute; inset: 0;
        background: repeating-linear-gradient(115deg, transparent 0 22px, rgba(255,255,255,.014) 22px 23px);
        pointer-events: none;
    }
    .hero-left { position: relative; z-index: 1; min-width: 0; }
    .hero-meta {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        font-size: 10.5px; font-weight: 800; letter-spacing: 1.5px;
        text-transform: uppercase; color: var(--yellow); margin-bottom: 12px;
    }
    .hero-meta .dot { width: 3px; height: 3px; border-radius: 50%; background: var(--text-3); }
    .hero-meta .loc { color: var(--text-2); display: inline-flex; align-items: center; gap: 5px; }
    .hero-meta .loc svg { width: 11px; height: 11px; }
    .hero-clock {
        color: var(--text); font-variant-numeric: tabular-nums;
        background: rgba(255,255,255,.05); border: 1px solid var(--border-lit);
        padding: 3px 9px; border-radius: 6px; letter-spacing: 1px;
    }
    .hero-left h2 { font-size: 32px; font-weight: 900; letter-spacing: -1.2px; line-height: 1.1; }
    .hero-left h2 em { font-style: italic; font-weight: 800; color: var(--yellow); }
    .hero-left p { color: var(--text-2); font-size: 14px; margin-top: 10px; max-width: 560px; }

    .hero-right { position: relative; z-index: 1; display: flex; gap: 12px; flex-wrap: wrap; }
    .hero-tile {
        min-width: 132px; text-align: center; padding: 16px 20px;
        background: rgba(0,0,0,.35); border: 1px solid var(--border-lit); border-radius: 13px;
    }
    .hero-tile .n { font-size: 30px; font-weight: 900; letter-spacing: -1.2px; line-height: 1; }
    .hero-tile .l {
        font-size: 9.5px; font-weight: 800; letter-spacing: 1.3px;
        text-transform: uppercase; color: var(--text-3); margin-top: 8px;
    }

    /* ── Money strip ── */
    .money-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(178px, 1fr));
        gap: 14px; margin-bottom: 22px;
    }
    .money-card {
        background: linear-gradient(155deg, var(--surface-2) 0%, var(--surface) 100%);
        border: 1px solid var(--border); border-radius: 13px; padding: 18px 19px;
        transition: border-color .18s ease, transform .18s ease;
    }
    .money-card:hover { border-color: var(--border-lit); transform: translateY(-2px); }
    .money-label {
        font-size: 9.5px; font-weight: 800; letter-spacing: 1.3px;
        text-transform: uppercase; color: var(--text-3);
    }
    .money-value { font-size: 25px; font-weight: 900; letter-spacing: -1.1px; margin-top: 9px; line-height: 1; }
    .money-value.green { color: var(--green); }
    .money-value.red   { color: #ff6b66; }
    .money-value.pink  { color: var(--yellow); }
    .money-sub { font-size: 11px; color: var(--text-3); margin-top: 7px; }
    .money-sub b { color: var(--text-2); }

    /* ── Form counters ── */
    .form-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(198px, 1fr));
        gap: 14px; margin-bottom: 26px;
    }
    .form-card {
        display: block;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 13px; padding: 18px 19px;
        transition: border-color .18s ease, transform .18s ease, background .18s ease;
    }
    .form-card:hover { border-color: var(--yellow); background: var(--surface-2); transform: translateY(-2px); }
    .form-label {
        font-size: 9.5px; font-weight: 800; letter-spacing: 1.3px;
        text-transform: uppercase; color: var(--text-3);
    }
    .form-value { font-size: 27px; font-weight: 900; letter-spacing: -1.1px; margin-top: 9px; line-height: 1; }
    .form-sub { font-size: 11px; color: var(--text-3); margin-top: 7px; }
    .form-sub .up { color: var(--green); font-weight: 800; }
    .form-sub .new { color: var(--yellow); font-weight: 800; }

    .section-title {
        font-size: 11px; font-weight: 800; letter-spacing: 1.6px;
        text-transform: uppercase; color: var(--text-3); margin: 4px 0 13px;
    }

    @media (max-width: 760px) {
        .hero-banner { padding: 24px 20px; }
        .hero-left h2 { font-size: 25px; }
        .hero-right { width: 100%; }
        .hero-tile { flex: 1; min-width: 0; }
    }
</style>

{{-- ══════════ WELCOME ══════════ --}}
<div class="hero-banner">
    <div class="hero-left">
        <div class="hero-meta">
            <span>{{ $nowEst->format('l, M j, Y') }}</span>
            <span class="dot"></span>
            <span class="hero-clock" id="estClock">{{ $nowEst->format('g:i:s A') }} ET</span>
            <span class="dot"></span>
            <span class="loc">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                </svg>
                Valley Stream, New York
            </span>
        </div>

        <h2>Genius <em>Credit Boutique</em></h2>
        <p>Every form on the site lands here &mdash; paid clients, onboarding files, report reviews,
           contact, popup and downloads. All of it is below.</p>
    </div>

    <div class="hero-right">
        <div class="hero-tile">
            <div class="n">{{ number_format($submissionsTotal) }}</div>
            <div class="l">Total Submissions</div>
        </div>
        <div class="hero-tile">
            <div class="n" style="color: {{ $submissionsToday ? 'var(--green)' : 'var(--text)' }}">{{ number_format($submissionsToday) }}</div>
            <div class="l">Today</div>
        </div>
    </div>
</div>

{{-- ══════════ MONEY ══════════ --}}
<div class="section-title">Money</div>
<div class="money-grid">
    <div class="money-card">
        <div class="money-label">Gross Lifetime</div>
        <div class="money-value green">${{ number_format($money['gross'], 2) }}</div>
        <div class="money-sub">Captured &middot; before refunds</div>
    </div>

    <div class="money-card">
        <div class="money-label">Refunded / Voided</div>
        <div class="money-value {{ $money['refunded'] > 0 ? 'red' : '' }}">${{ number_format($money['refunded'], 2) }}</div>
        <div class="money-sub">Lifetime</div>
    </div>

    <div class="money-card">
        <div class="money-label">Today</div>
        <div class="money-value">${{ number_format($money['today'], 2) }}</div>
        <div class="money-sub">Captured today &middot; ET</div>
    </div>

    <div class="money-card">
        <div class="money-label">Month To Date</div>
        <div class="money-value">${{ number_format($money['month'], 2) }}</div>
        <div class="money-sub">{{ $nowEst->format('F Y') }}</div>
    </div>

    <div class="money-card">
        <div class="money-label">MRR (Active Recurring)</div>
        <div class="money-value pink">${{ number_format($money['mrr'], 2) }}</div>
        <div class="money-sub">
            <b>{{ $money['subs_active'] }}</b> active
            @if($money['subs_stuck']) &middot; <b style="color:#ff6b66">{{ $money['subs_stuck'] }}</b> needs attention @endif
        </div>
    </div>

    <div class="money-card">
        <div class="money-label">Webhooks Captured</div>
        <div class="money-value">{{ number_format($money['webhooks']) }}</div>
        <div class="money-sub">
            @if($money['webhooks_today'])<span style="color:var(--green); font-weight:800">+{{ $money['webhooks_today'] }}</span> today@else No events today @endif
        </div>
    </div>
</div>

@if($money['subs_stuck'])
    <div class="alert alert-warn">
        <strong>{{ $money['subs_stuck'] }}</strong>
        subscription{{ $money['subs_stuck'] === 1 ? '' : 's' }} took the setup fee but never started recurring billing.
        <a href="{{ route('admin.subscriptions') }}" style="color:var(--yellow); text-decoration:underline">Open subscriptions</a>
    </div>
@endif

{{-- ══════════ FORMS ══════════ --}}
<div class="section-title">Where everything came from</div>
<div class="form-grid">
    @php
        $cards = [
            ['Paid Credit Repair Clients', $forms['credit_clients'], route('admin.credit-clients')],
            ['Client Files (Onboarding)',  $forms['client_files'],   route('admin.onboarding')],
            ['Business Files',             $forms['business_files'], route('admin.business-files')],
            ['Report Reviews',             $forms['report_reviews'], route('admin.report-reviews')],
            ['Contact Page Submissions',   $forms['contact_leads'],  route('admin.contact-leads')],
            ['Popup Submissions',          $forms['popup_leads'],    route('admin.popup-leads')],
            ['Free Download Submissions',  $forms['download_leads'], route('admin.download-leads')],
        ];
    @endphp

    @foreach($cards as [$label, $data, $link])
        <a href="{{ $link }}" class="form-card">
            <div class="form-label">{{ $label }}</div>
            <div class="form-value">{{ number_format($data['total']) }}</div>
            <div class="form-sub">
                <span class="{{ $data['today'] ? 'up' : '' }}">+{{ $data['today'] }}</span> today
                @if(!is_null($data['new'])) &middot; <span class="{{ $data['new'] ? 'new' : '' }}">{{ $data['new'] }}</span> new @endif
            </div>
        </a>
    @endforeach
</div>

{{-- ══════════ RECENT ══════════ --}}
<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Latest Payments</div>
        <a href="{{ route('admin.payments') }}" class="btn btn-sm">View all</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Invoice</th><th>Client</th><th>Plan</th><th>Amount</th><th>Status</th><th>When</th></tr></thead>
            <tbody>
            @forelse($recentPayments as $row)
                <tr onclick="window.location='{{ route('admin.payments.show', $row) }}'" style="cursor:pointer">
                    <td class="mono">{{ $row->invoice_number }}</td>
                    <td class="cell-name">{{ $row->full_name }}</td>
                    <td class="muted">{{ $row->plan_label }}</td>
                    <td class="money">${{ number_format($row->amount, 2) }}</td>
                    <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                    <td class="muted nowrap">{{ $row->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No payments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Latest Leads</div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('admin.contact-leads') }}" class="btn btn-sm">Contact</a>
            <a href="{{ route('admin.popup-leads') }}" class="btn btn-sm">Popup</a>
            <a href="{{ route('admin.download-leads') }}" class="btn btn-sm">Downloads</a>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Contact</th><th>Source</th><th>From Page</th><th>Status</th><th>When</th></tr></thead>
            <tbody>
            @forelse($recentLeads as $row)
                <tr onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                    <td class="cell-name">{{ $row->full_name }}</td>
                    <td>
                        <div>{{ $row->email ?: '—' }}</div>
                        <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $row->source === 'contact_form' ? 'badge-progress' : 'badge-neutral' }}">
                            {{ \App\Models\Lead::SOURCE_LABELS[$row->source] ?? $row->source }}
                        </span>
                    </td>
                    <td class="muted mono">{{ $row->source_page ?: '—' }}</td>
                    <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                    <td class="muted nowrap">{{ $row->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No leads yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Latest Client Files</div>
        <a href="{{ route('admin.onboarding') }}" class="btn btn-sm">View all</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Reference</th><th>Client</th><th>Contact</th><th>Docs</th><th>Status</th><th>When</th></tr></thead>
            <tbody>
            @forelse($recentOnboarding as $row)
                <tr onclick="window.location='{{ route('admin.onboarding.show', $row) }}'" style="cursor:pointer">
                    <td class="mono">{{ $row->reference }}</td>
                    <td class="cell-name">{{ $row->full_name }}</td>
                    <td>
                        <div>{{ $row->email }}</div>
                        <div class="cell-sub">{{ $row->phone }}</div>
                    </td>
                    <td class="muted">
                        {{ collect(array_keys(\App\Models\OnboardingSubmission::DOCUMENT_FIELDS))
                            ->filter(fn ($f) => $row->hasDocument($f))->count() }} / 3
                    </td>
                    <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                    <td class="muted nowrap">{{ $row->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No onboarding submissions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Live Eastern clock. Seeded from the server so it is right even if the
    // viewer's machine clock or timezone is wrong.
    (function () {
        var el = document.getElementById('estClock');
        if (!el) return;
        var fmt = new Intl.DateTimeFormat('en-US', {
            timeZone: 'America/New_York',
            hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true
        });
        setInterval(function () {
            el.textContent = fmt.format(new Date()) + ' ET';
        }, 1000);
    })();
</script>

@endsection
