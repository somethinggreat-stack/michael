@extends('admin.layout')
@section('title', 'Overview')

@section('content')

    <div class="stat-grid">
        <div class="stat red">
            <div class="stat-label">New Contact Leads</div>
            <div class="stat-value">{{ $stats['contact_leads_new'] }}</div>
            <div class="stat-meta">Free consultation form</div>
        </div>
        <div class="stat">
            <div class="stat-label">New Popup Leads</div>
            <div class="stat-value">{{ $stats['popup_leads_new'] }}</div>
            <div class="stat-meta">{{ $stats['leads_total'] }} leads all time</div>
        </div>
        <div class="stat">
            <div class="stat-label">New Client Files</div>
            <div class="stat-value">{{ $stats['onboarding_new'] }}</div>
            <div class="stat-meta">{{ $stats['clients_active'] }} active · {{ $stats['onboarding_total'] }} total</div>
        </div>
        <div class="stat green">
            <div class="stat-label">Revenue This Month</div>
            <div class="stat-value">${{ number_format($stats['revenue_month'], 0) }}</div>
            <div class="stat-meta">${{ number_format($stats['revenue_total'], 0) }} all time</div>
        </div>
        <div class="stat green">
            <div class="stat-label">Monthly Recurring</div>
            <div class="stat-value">${{ number_format($stats['mrr'], 0) }}</div>
            <div class="stat-meta">{{ $stats['subs_active'] }} active subscription{{ $stats['subs_active'] === 1 ? '' : 's' }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Payments Taken</div>
            <div class="stat-value">{{ $stats['payments_total'] }}</div>
            <div class="stat-meta">Approved transactions</div>
        </div>
    </div>

    {{-- Latest leads --}}
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Latest Leads</div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.contact-leads') }}" class="btn btn-sm">Contact page</a>
                <a href="{{ route('admin.popup-leads') }}" class="btn btn-sm">Popup</a>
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
                                {{ $row->source === 'contact_form' ? 'Contact' : 'Popup' }}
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

    {{-- Latest client files --}}
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Latest Client Files</div>
            <a href="{{ route('admin.onboarding') }}" class="btn btn-sm">View all</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Reference</th><th>Client</th><th>Contact</th><th>Docs</th><th>Status</th><th>When</th></tr>
                </thead>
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

    {{-- Latest payments --}}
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
                        <td><strong>${{ number_format($row->amount, 2) }}</strong></td>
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

@endsection
