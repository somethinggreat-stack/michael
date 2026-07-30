@extends('admin.layout')
@section('title', 'Client File — ' . $row->full_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.onboarding') }}" class="back-link">← Back to client files</a></p>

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
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:{{ $row->email }}" style="color:var(--accent-yellow)">{{ $row->email }}</a></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><a href="tel:{{ $row->phone }}" style="color:var(--accent-yellow)">{{ $row->phone }}</a></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Date of Birth</div>
                    <div class="detail-value">{{ $row->date_of_birth?->format('M j, Y') ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Address</div>
                    <div class="detail-value">
                        {{ $row->current_address }}@if($row->address_line2), {{ $row->address_line2 }}@endif<br>
                        {{ $row->city }}, {{ $row->state }} {{ $row->zipcode }}
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Submitted</div>
                    <div class="detail-value">{{ $row->created_at->format('M j, Y \a\t g:ia') }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">IP Address</div>
                    <div class="detail-value mono">{{ $row->ip_address ?: '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Sensitive block ─── --}}
    <div class="panel" style="border-color: rgba(229,57,53,.45);">
        <div class="panel-head" style="border-bottom-color: rgba(229,57,53,.35);">
            <div class="panel-title" style="color: var(--accent-red);">Sensitive Information</div>
            @if($reveal)
                <a href="{{ route('admin.onboarding.show', $row) }}" class="btn btn-sm">Hide again</a>
            @else
                <a href="{{ route('admin.onboarding.show', ['onboarding' => $row, 'reveal' => 1]) }}" class="btn btn-sm btn-danger">Reveal</a>
            @endif
        </div>
        <div class="panel-body">
            @unless($reveal)
                <div class="alert alert-warn" style="margin-bottom:18px">
                    Hidden by default so nothing sensitive is exposed on a shared screen. Values are stored encrypted
                    and are decrypted only when you press Reveal.
                </div>
            @endunless

            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Social Security Number</div>
                    <div class="detail-value mono">{{ $reveal ? $row->ssn : $row->masked_ssn }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Monitoring Service</div>
                    <div class="detail-value">{{ $row->credit_monitoring_name ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Monitoring Username</div>
                    <div class="detail-value mono">{{ $reveal ? $row->credit_monitoring_username : '••••••••••••' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Monitoring Password</div>
                    <div class="detail-value mono">{{ $reveal ? $row->credit_monitoring_password : '••••••••••••' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Security Answer</div>
                    <div class="detail-value mono">
                        @if(! $row->credit_monitoring_security_answer)
                            —
                        @else
                            {{ $reveal ? $row->credit_monitoring_security_answer : '••••••••••••' }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Documents ─── --}}
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Uploaded Documents</div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Document</th><th>Original Filename</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach(\App\Models\OnboardingSubmission::DOCUMENT_FIELDS as $field => $label)
                    <tr>
                        <td class="cell-name">{{ $label }}</td>
                        <td class="muted">{{ $row->{$field . '_name'} ?: '—' }}</td>
                        <td>
                            @if($row->hasDocument($field))
                                <span class="badge badge-good">Uploaded</span>
                            @else
                                <span class="badge badge-neutral">Not provided</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            @if($row->hasDocument($field))
                                <a class="btn btn-sm" target="_blank" rel="noopener"
                                   href="{{ route('admin.onboarding.document', ['onboarding' => $row, 'field' => $field]) }}">Open</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Agreement ─── --}}
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Service Agreement</div></div>
        <div class="panel-body">
            @if($row->agreement_signed_at)
                <div class="detail-grid">
                    <div class="detail">
                        <div class="detail-label">Signed By</div>
                        <div class="detail-value" style="font-family: Georgia, serif; font-size:19px; font-style:italic;">{{ $row->agreement_signature }}</div>
                    </div>
                    <div class="detail">
                        <div class="detail-label">Signed At</div>
                        <div class="detail-value">{{ $row->agreement_signed_at->format('M j, Y \a\t g:ia') }}</div>
                    </div>
                    <div class="detail">
                        <div class="detail-label">Signed From IP</div>
                        <div class="detail-value mono">{{ $row->agreement_ip ?: '—' }}</div>
                    </div>
                </div>
            @else
                <p class="muted">This client has not signed the agreement.</p>
            @endif
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.onboarding.update', $row)])
@endsection
