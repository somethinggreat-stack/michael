@extends('admin.layout')
@section('title', 'System Check')

@section('content')

<style>
    .diag-summary {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px; margin-bottom: 24px;
    }
    .diag-tile {
        border-radius: 13px; padding: 18px 20px; border: 1px solid var(--border);
        background: linear-gradient(155deg, var(--surface-2), var(--surface));
    }
    .diag-tile .n { font-size: 30px; font-weight: 900; letter-spacing: -1.2px; line-height: 1; }
    .diag-tile .l { font-size: 9.5px; font-weight: 800; letter-spacing: 1.3px; text-transform: uppercase; color: var(--text-3); margin-top: 8px; }
    .diag-tile.ok   .n { color: var(--green); }
    .diag-tile.warn .n { color: var(--yellow); }
    .diag-tile.fail .n { color: #ff6b66; }

    .check-row {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,.035);
    }
    .check-row:last-child { border-bottom: 0; }
    .check-dot {
        flex-shrink: 0; width: 20px; height: 20px; border-radius: 50%; margin-top: 1px;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 900;
    }
    .check-dot.ok   { background: rgba(37,211,102,.14); color: var(--green); border: 1px solid rgba(37,211,102,.4); }
    .check-dot.warn { background: rgba(255,235,59,.12); color: var(--yellow); border: 1px solid rgba(255,235,59,.4); }
    .check-dot.fail { background: rgba(229,57,53,.14); color: #ff6b66; border: 1px solid rgba(229,57,53,.45); }
    .check-body { min-width: 0; flex: 1; }
    .check-label { font-size: 13.5px; font-weight: 700; }
    .check-detail { font-size: 12.5px; color: var(--text-2); margin-top: 3px; word-break: break-word; }
    .check-fix {
        font-size: 12.5px; color: #e8dc93; margin-top: 8px; line-height: 1.6;
        background: rgba(255,235,59,.05); border-left: 2px solid rgba(255,235,59,.45);
        padding: 9px 13px; border-radius: 0 8px 8px 0;
    }
</style>

@php
    $all  = collect($groups)->flatten(1);
    $ok   = $all->where('state', 'ok')->count();
    $warn = $all->where('state', 'warn')->count();
    $fail = $all->where('state', 'fail')->count();
@endphp

<div class="diag-summary">
    <div class="diag-tile ok">
        <div class="n">{{ $ok }}</div>
        <div class="l">Passing</div>
    </div>
    <div class="diag-tile warn">
        <div class="n">{{ $warn }}</div>
        <div class="l">Worth a look</div>
    </div>
    <div class="diag-tile fail">
        <div class="n">{{ $fail }}</div>
        <div class="l">Needs fixing</div>
    </div>
</div>

@if($fail === 0)
    <div class="alert alert-success">
        Every check passed. All forms can save, uploads can be written, and payments are configured.
    </div>
@else
    <div class="alert alert-error">
        <strong>{{ $fail }} check{{ $fail === 1 ? '' : 's' }} failed.</strong>
        These are the reason a form silently does nothing. Each one below has the exact fix underneath it.
    </div>
@endif

@foreach($groups as $groupName => $checks)
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $groupName }}</div>
            @php $groupFail = collect($checks)->where('state','fail')->count(); @endphp
            @if($groupFail)
                <span class="badge badge-bad">{{ $groupFail }} failing</span>
            @else
                <span class="badge badge-good">All good</span>
            @endif
        </div>

        @foreach($checks as $c)
            <div class="check-row">
                <span class="check-dot {{ $c['state'] }}">
                    {{ $c['state'] === 'ok' ? '✓' : ($c['state'] === 'warn' ? '!' : '✕') }}
                </span>
                <div class="check-body">
                    <div class="check-label">{{ $c['label'] }}</div>
                    <div class="check-detail">{{ $c['detail'] }}</div>
                    @if(!empty($c['fix']))
                        <div class="check-fix"><strong>Fix:</strong> {{ $c['fix'] }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endforeach

<div class="panel">
    <div class="panel-head"><div class="panel-title">Test every form yourself</div></div>
    <div class="panel-body">
        <p class="muted" style="font-size:13.5px; margin-bottom:14px;">
            Open each in a new tab, submit a real entry, then check it appears in the matching section.
            Wait at least 3 seconds before submitting &mdash; anything faster is treated as a bot.
        </p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn" target="_blank" rel="noopener" href="{{ route('contact') }}#consultation">Contact form</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ route('FreeD') }}">Free Downloads</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ route('onboarding.show') }}">Client onboarding</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ route('business-onboarding.show') }}">Business onboarding</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ route('report-review.show', 'blitz') }}">Report review</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ route('checkout.show', 'addon-rush') }}">Checkout ($79)</a>
            <a class="btn" target="_blank" rel="noopener" href="{{ url('/') }}">Home (popup after 5s)</a>
        </div>
    </div>
</div>

@endsection
