@extends('admin.layout')
@section('title', 'Overview')

@section('content')

    <div class="stat-grid">
        <div class="stat">
            <div class="stat-label">New Leads</div>
            <div class="stat-value">{{ $stats['leads_new'] }}</div>
            <div class="stat-meta">{{ $stats['leads_total'] }} total</div>
        </div>
        <div class="stat red">
            <div class="stat-label">Unread Messages</div>
            <div class="stat-value">{{ $stats['contacts_new'] }}</div>
            <div class="stat-meta">{{ $stats['contacts_total'] }} total</div>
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
            <a href="{{ route('admin.leads') }}" class="btn btn-sm">View all</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Contact</th><th>Interested In</th><th>From Page</th><th>Status</th><th>When</th></tr>
                </thead>
                <tbody>
                @forelse($recentLeads as $row)
                    <tr onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                        <td class="cell-name">{{ $row->full_name }}</td>
                        <td>
                            <div>{{ $row->email ?: '—' }}</div>
                            <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                        </td>
                        <td class="muted">{{ $row->service_interest ?: '—' }}</td>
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

    {{-- Latest messages + payments, side by side --}}
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Latest Messages</div>
            <a href="{{ route('admin.contacts') }}" class="btn btn-sm">View all</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Status</th><th>When</th></tr></thead>
                <tbody>
                @forelse($recentContacts as $row)
                    <tr onclick="window.location='{{ route('admin.contacts.show', $row) }}'" style="cursor:pointer">
                        <td class="cell-name">{{ $row->full_name }}</td>
                        <td>{{ $row->email }}</td>
                        <td class="muted">{{ Str::limit($row->message, 60) }}</td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No messages yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
