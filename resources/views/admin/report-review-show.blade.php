@extends('admin.layout')
@section('title', 'Review — ' . $row->full_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.report-reviews') }}" class="back-link">← Back to report reviews</a></p>

    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">{{ $row->full_name }}</div>
                <div class="cell-sub mono">{{ $row->reference }}</div>
            </div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Program Requested</div>
                    <div class="detail-value">{{ $row->plan_label }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:{{ $row->email }}" style="color:var(--accent-yellow)">{{ $row->email }}</a></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">
                        @if($row->phone)<a href="tel:{{ $row->phone }}" style="color:var(--accent-yellow)">{{ $row->phone }}</a>@else — @endif
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Received</div>
                    <div class="detail-value">{{ $row->created_at->format('M j, Y \a\t g:ia') }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">IP Address</div>
                    <div class="detail-value mono">{{ $row->ip_address ?: '—' }}</div>
                </div>
            </div>

            @if($row->message)
                <div style="margin-top:22px">
                    <div class="detail-label">What They Told Us</div>
                    <div class="detail-value" style="margin-top:8px; white-space:pre-wrap; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px;">{{ $row->message }}</div>
                </div>
            @endif

            <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn-primary" href="mailto:{{ $row->email }}?subject={{ rawurlencode('Your ' . $row->plan_label . ' review — Genius Credit Boutique') }}">Send Their Quote</a>
                @if($row->phone)
                    <a class="btn" target="_blank" rel="noopener"
                       href="https://wa.me/{{ preg_replace('/\D/', '', $row->phone) }}">WhatsApp</a>
                @endif
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Their Credit Report</div>
            @if($row->hasReport())
                <a class="btn btn-primary btn-sm" target="_blank" rel="noopener"
                   href="{{ route('admin.report-reviews.download', $row) }}">Open Report</a>
            @endif
        </div>
        <div class="panel-body">
            @if($row->hasReport())
                <div class="detail">
                    <div class="detail-label">Original Filename</div>
                    <div class="detail-value">{{ $row->report_name }}</div>
                </div>
            @else
                <p class="muted">No report was attached to this request.</p>
            @endif
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.report-reviews.update', $row)])
@endsection
