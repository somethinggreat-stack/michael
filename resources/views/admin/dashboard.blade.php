@extends('admin.layout')
@section('title', 'Overview')

@section('content')

    <div class="stat-grid">
        <div class="stat green">
            <div class="stat-top">
                <div class="stat-label">Revenue This Month</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
            </div>
            <div class="stat-value">${{ number_format($stats['revenue_month'], 0) }}</div>
            <div class="stat-meta">${{ number_format($stats['revenue_total'], 0) }} all time</div>
        </div>

        <div class="stat green">
            <div class="stat-top">
                <div class="stat-label">Monthly Recurring</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 11-3-6.7"/><path d="M21 3v6h-6"/></svg>
                </div>
            </div>
            <div class="stat-value">${{ number_format($stats['mrr'], 0) }}</div>
            <div class="stat-meta">{{ $stats['subs_active'] }} active subscription{{ $stats['subs_active'] === 1 ? '' : 's' }}</div>
        </div>

        <div class="stat blue">
            <div class="stat-top">
                <div class="stat-label">Credit Repair Clients</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $stats['credit_clients'] }}</div>
            <div class="stat-meta">{{ $stats['payments_total'] }} payments taken</div>
        </div>

        <div class="stat red">
            <div class="stat-top">
                <div class="stat-label">New Leads</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 8l8 5 8-5"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $stats['leads_new'] }}</div>
            <div class="stat-meta">{{ $stats['leads_total'] }} leads all time</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-label">New Client Files</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $stats['onboarding_new'] }}</div>
            <div class="stat-meta">{{ $stats['clients_active'] }} active · {{ $stats['onboarding_total'] }} total</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-label">Reports To Review</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M9 15l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $stats['reviews_new'] }}</div>
            <div class="stat-meta">Waiting on a quote from you</div>
        </div>
    </div>

    {{-- Latest leads --}}
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Latest Leads</div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('admin.contact-leads') }}" class="btn btn-sm">Contact page</a>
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

    {{-- Latest client files --}}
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

@endsection
