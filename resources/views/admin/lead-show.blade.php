@extends('admin.layout')
@section('title', 'Lead — ' . $row->full_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.leads') }}" class="back-link">← Back to leads</a></p>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $row->full_name }}</div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">
                        @if($row->email)<a href="mailto:{{ $row->email }}" style="color:var(--accent-yellow)">{{ $row->email }}</a>@else — @endif
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">
                        @if($row->phone)<a href="tel:{{ $row->phone }}" style="color:var(--accent-yellow)">{{ $row->phone }}</a>@else — @endif
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Interested In</div>
                    <div class="detail-value">{{ $row->service_interest ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Landed From</div>
                    <div class="detail-value mono">{{ $row->source_page ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Referrer</div>
                    <div class="detail-value mono">{{ $row->referrer ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Campaign</div>
                    <div class="detail-value">
                        {{ collect([$row->utm_source, $row->utm_medium, $row->utm_campaign])->filter()->join(' · ') ?: '—' }}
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
                    <div class="detail-label">Message</div>
                    <div class="detail-value" style="margin-top:8px; white-space:pre-wrap; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px;">{{ $row->message }}</div>
                </div>
            @endif
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.leads.update', $row)])
@endsection
