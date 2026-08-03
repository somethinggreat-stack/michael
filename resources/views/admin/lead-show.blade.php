@extends('admin.layout')
@section('title', 'Lead — ' . $row->full_name)

@section('content')
    @php $isContact = $row->source === \App\Models\Lead::SOURCE_CONTACT; @endphp

    <p style="margin-bottom:18px">
        <a href="{{ $isContact ? route('admin.contact-leads') : route('admin.popup-leads') }}" class="back-link">
            ← Back to {{ $isContact ? 'contact page leads' : 'popup leads' }}
        </a>
    </p>

    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">{{ $row->full_name }}</div>
                <div class="cell-sub">{{ $isContact ? 'Free consultation form' : 'Sitewide popup' }}</div>
            </div>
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
                    <div class="detail-label">Landed From</div>
                    <div class="detail-value mono">{{ $row->source_page ?: '—' }}</div>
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
                @if($isContact)
                    <div class="detail">
                        <div class="detail-label">SMS / Email Consent</div>
                        <div class="detail-value">{{ $row->sms_consent ? 'Given' : 'Not given' }}</div>
                    </div>
                @endif
            </div>

            @if($row->message)
                <div style="margin-top:22px">
                    <div class="detail-label">Their Credit Situation</div>
                    <div class="detail-value" style="margin-top:8px; white-space:pre-wrap; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px;">{{ $row->message }}</div>
                </div>
            @endif

            <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
                @if($row->email)
                    <a class="btn btn-primary" href="mailto:{{ $row->email }}?subject={{ rawurlencode('Your free credit consultation — Genius Credit Boutique') }}">Email Them</a>
                @endif
                @if($row->phone)
                    <a class="btn" target="_blank" rel="noopener"
                       href="https://wa.me/{{ preg_replace('/\D/', '', $row->phone) }}">WhatsApp</a>
                @endif
            </div>
        </div>
    </div>

    @if($isContact)
        {{-- ─── Sensitive block ─── --}}
        <div class="panel" style="border-color: rgba(229,57,53,.45);">
            <div class="panel-head" style="border-bottom-color: rgba(229,57,53,.35);">
                <div class="panel-title" style="color: var(--accent-red);">Monitoring Login</div>
                @if($reveal)
                    <a href="{{ route('admin.leads.show', $row) }}" class="btn btn-sm">Hide again</a>
                @else
                    <a href="{{ route('admin.leads.show', ['lead' => $row, 'reveal' => 1]) }}" class="btn btn-sm btn-danger">Reveal</a>
                @endif
            </div>
            <div class="panel-body">
                @unless($reveal)
                    <div class="alert alert-warn" style="margin-bottom:18px">
                        Hidden by default. Stored encrypted and decrypted only when you press Reveal.
                    </div>
                @endunless

                <div class="detail-grid">
                    <div class="detail">
                        <div class="detail-label">Monitoring Agency</div>
                        <div class="detail-value">{{ \App\Models\Lead::MONITORING_AGENCIES[$row->monitoring_agency] ?? '—' }}</div>
                    </div>
                    <div class="detail">
                        <div class="detail-label">Password</div>
                        <div class="detail-value mono">{{ $reveal ? $row->monitoring_password : '••••••••••••' }}</div>
                    </div>
                    <div class="detail">
                        <div class="detail-label">Last 4 of SSN</div>
                        <div class="detail-value mono">{{ $reveal ? $row->masked_ssn : '•••-••-••••' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── CRM hand-off ─── --}}
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">DisputeFox</div>
                @if($row->forwarded_to_crm)
                    <span class="badge badge-good">Delivered</span>
                @else
                    <span class="badge badge-bad">Not delivered</span>
                @endif
            </div>
            <div class="panel-body">
                @unless($row->forwarded_to_crm)
                    <div class="alert alert-warn">
                        This lead is safe here, but it did not reach DisputeFox. Add them to the CRM by hand.
                    </div>
                @endunless
                <div class="detail-label">Response</div>
                <div class="detail-value mono" style="margin-top:8px; word-break:break-all; font-size:12.5px;">
                    {{ $row->crm_response ?: '—' }}
                </div>
            </div>
        </div>
    @endif

    @include('admin.partials.status-form', ['action' => route('admin.leads.update', $row)])

    <div class="panel" style="border-color: rgba(229,57,53,.35);">
        <div class="panel-head" style="border-bottom-color: rgba(229,57,53,.28);">
            <div class="panel-title" style="color: var(--red);">Delete This Lead</div>
        </div>
        <div class="panel-body" style="display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap;">
            <p class="muted" style="font-size:13px; margin:0; max-width:520px;">
                Removes this record permanently. If it was already forwarded to DisputeFox, the copy in the
                CRM is not affected.
            </p>
            <form method="POST" action="{{ route('admin.leads.destroy', $row) }}"
                  onsubmit="return confirm('Delete {{ addslashes($row->full_name ?: $row->email) }}?\n\nThis cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete permanently</button>
            </form>
        </div>
    </div>
@endsection
