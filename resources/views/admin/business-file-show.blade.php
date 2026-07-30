@extends('admin.layout')
@section('title', 'Business File — ' . $row->business_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.business-files') }}" class="back-link">← Back to business files</a></p>

    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">{{ $row->business_name }}</div>
                <div class="cell-sub mono">{{ $row->reference }}</div>
            </div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">DBA / Trade Name</div>
                    <div class="detail-value">{{ $row->dba_name ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Entity Type</div>
                    <div class="detail-value">{{ $row->entity_type }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">State Formed</div>
                    <div class="detail-value">{{ $row->formation_state }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Year Formed</div>
                    <div class="detail-value">{{ $row->year_formed ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Industry</div>
                    <div class="detail-value">{{ $row->industry ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Website</div>
                    <div class="detail-value">{{ $row->website ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">D-U-N-S Number</div>
                    <div class="detail-value mono">{{ $row->duns_number ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Business Address</div>
                    <div class="detail-value">
                        {{ $row->business_address }}@if($row->address_line2), {{ $row->address_line2 }}@endif<br>
                        {{ $row->city }}, {{ $row->state }} {{ $row->zipcode }}
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Business Phone</div>
                    <div class="detail-value">{{ $row->business_phone ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Funding Goal</div>
                    <div class="detail-value">{{ $row->funding_goal ?: '—' }}</div>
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

            @if($row->notes)
                <div style="margin-top:22px">
                    <div class="detail-label">Notes From The Client</div>
                    <div class="detail-value" style="margin-top:8px; white-space:pre-wrap; background:#000; border:1px solid var(--border-gray); border-radius:8px; padding:16px;">{{ $row->notes }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- ─── Owner ─── --}}
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Owner</div></div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Name</div>
                    <div class="detail-value">{{ $row->owner_name }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Title</div>
                    <div class="detail-value">{{ $row->owner_title ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Ownership</div>
                    <div class="detail-value">{{ $row->ownership_percentage ? $row->ownership_percentage . '%' : '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:{{ $row->email }}" style="color:var(--accent-yellow)">{{ $row->email }}</a></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><a href="tel:{{ $row->phone }}" style="color:var(--accent-yellow)">{{ $row->phone }}</a></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── EIN ─── --}}
    <div class="panel" style="border-color: rgba(229,57,53,.45);">
        <div class="panel-head" style="border-bottom-color: rgba(229,57,53,.35);">
            <div class="panel-title" style="color: var(--accent-red);">Federal Tax ID</div>
            @if($reveal)
                <a href="{{ route('admin.business-files.show', $row) }}" class="btn btn-sm">Hide again</a>
            @else
                <a href="{{ route('admin.business-files.show', ['business' => $row, 'reveal' => 1]) }}" class="btn btn-sm btn-danger">Reveal</a>
            @endif
        </div>
        <div class="panel-body">
            <div class="detail">
                <div class="detail-label">EIN</div>
                <div class="detail-value mono">
                    @if(! $row->ein)
                        Not provided
                    @else
                        {{ $reveal ? $row->ein : $row->masked_ein }}
                    @endif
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
                @foreach(\App\Models\BusinessOnboardingSubmission::DOCUMENT_FIELDS as $field => $label)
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
                                   href="{{ route('admin.business-files.document', ['business' => $row, 'field' => $field]) }}">Open</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.business-files.update', $row)])
@endsection
