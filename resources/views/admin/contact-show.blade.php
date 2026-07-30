@extends('admin.layout')
@section('title', 'Message — ' . $row->full_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.contacts') }}" class="back-link">← Back to messages</a></p>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $row->full_name }}</div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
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
                    <div class="detail-label">Interested In</div>
                    <div class="detail-value">{{ $row->service_interest ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Received</div>
                    <div class="detail-value">{{ $row->created_at->format('M j, Y \a\t g:ia') }}</div>
                </div>
            </div>

            <div style="margin-top:22px">
                <div class="detail-label">Message</div>
                <div class="detail-value" style="margin-top:8px; white-space:pre-wrap; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px;">{{ $row->message }}</div>
            </div>

            <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn-primary" href="mailto:{{ $row->email }}?subject={{ rawurlencode('Re: your message to Genius Credit Boutique') }}">Reply by Email</a>
                @if($row->phone)
                    <a class="btn" target="_blank" rel="noopener"
                       href="https://wa.me/{{ preg_replace('/\D/', '', $row->phone) }}">Message on WhatsApp</a>
                @endif
            </div>
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.contacts.update', $row)])
@endsection
