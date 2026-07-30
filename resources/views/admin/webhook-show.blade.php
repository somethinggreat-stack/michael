@extends('admin.layout')
@section('title', 'Webhook Event')

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.webhooks') }}" class="back-link">← Back to webhook log</a></p>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title mono">{{ $row->event_type ?: 'Unknown event' }}</div>
            @if($row->signature_valid)
                <span class="badge badge-good">Signature Verified</span>
            @else
                <span class="badge badge-bad">Signature Failed</span>
            @endif
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Notification ID</div>
                    <div class="detail-value mono">{{ $row->event_id ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Received</div>
                    <div class="detail-value">{{ $row->created_at->format('M j, Y \a\t g:i:s a') }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Processed</div>
                    <div class="detail-value">{{ $row->processed_at?->format('M j, Y \a\t g:i:s a') ?: 'Not processed' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Notes</div>
                    <div class="detail-value">{{ $row->notes ?: '—' }}</div>
                </div>
            </div>

            <div style="margin-top:22px">
                <div class="detail-label">Raw Payload</div>
                <pre class="mono" style="margin-top:8px; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px; overflow-x:auto; white-space:pre-wrap; word-break:break-word; font-size:12px; line-height:1.6;">{{ json_encode($row->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    </div>
@endsection
