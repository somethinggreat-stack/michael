@extends('admin.layout')
@section('title', 'Credit Repair Clients')

@section('content')

    @php
        $lifetime = $rows->getCollection()->sum('total_paid');
        $noFile   = $rows->getCollection()->filter(fn ($r) => ! isset($onboarded[$r->email]))->count();
    @endphp

    <div class="stat-grid">
        <div class="stat green">
            <div class="stat-top">
                <div class="stat-label">Paying Clients</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $rows->total() }}</div>
            <div class="stat-meta">Bought a credit repair program</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-label">Collected (this page)</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
            </div>
            <div class="stat-value">${{ number_format($lifetime, 0) }}</div>
            <div class="stat-meta">Across the clients shown</div>
        </div>

        <div class="stat {{ $noFile ? 'red' : 'blue' }}">
            <div class="stat-top">
                <div class="stat-label">Awaiting Onboarding</div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $noFile }}</div>
            <div class="stat-meta">Paid but no file submitted yet</div>
        </div>
    </div>

    @if($noFile)
        <div class="alert alert-warn">
            <strong>{{ $noFile }}</strong> {{ $noFile === 1 ? 'client has' : 'clients have' }} paid but not completed
            onboarding, so their file cannot be worked yet. Send them the onboarding link
            &mdash; <span class="mono">{{ route('onboarding.show') }}</span>
        </div>
    @endif

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Everyone who paid for credit repair</div>
            <form method="GET" class="filters">
                <input type="search" name="q" value="{{ $q }}" placeholder="Search name, email, phone…">
                <button type="submit" class="btn btn-sm">Search</button>
                @if($q)<a href="{{ url()->current() }}" class="btn btn-sm">Clear</a>@endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Programs Bought</th>
                        <th>Total Paid</th>
                        <th>Monthly Plan</th>
                        <th>Onboarding</th>
                        <th>Client Since</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    @php
                        $file = $onboarded[$row->email] ?? null;
                        $sub  = $subscribed[$row->email] ?? null;
                        $plans = $plansByEmail[$row->email] ?? [];
                    @endphp
                    <tr>
                        <td>
                            <div class="cell-name">{{ trim($row->first_name . ' ' . $row->last_name) }}</div>
                            <div class="cell-sub">{{ $row->payment_count }} payment{{ $row->payment_count == 1 ? '' : 's' }}</div>
                        </td>
                        <td>
                            <div><a href="mailto:{{ $row->email }}" style="color:var(--yellow)">{{ $row->email }}</a></div>
                            <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                        </td>
                        <td class="muted">
                            @foreach($plans as $p)
                                <div>{{ $p }}</div>
                            @endforeach
                        </td>
                        <td class="money">${{ number_format($row->total_paid, 2) }}</td>
                        <td>
                            @if($sub)
                                <a href="{{ route('admin.subscriptions.show', $sub->id) }}">
                                    <span class="badge {{ $sub->status === 'active' ? 'badge-good' : 'badge-new' }}">
                                        ${{ number_format($sub->recurring_amount, 0) }}/mo
                                    </span>
                                </a>
                                @if($sub->next_billing_date)
                                    <div class="cell-sub">next {{ \Illuminate\Support\Carbon::parse($sub->next_billing_date)->format('M j') }}</div>
                                @endif
                            @else
                                <span class="badge badge-neutral">One-time</span>
                            @endif
                        </td>
                        <td>
                            @if($file)
                                <a href="{{ route('admin.onboarding.show', $file->id) }}">
                                    @include('admin.partials.badge', ['status' => $file->status])
                                </a>
                            @else
                                <span class="badge badge-bad">Not submitted</span>
                            @endif
                        </td>
                        <td class="muted nowrap">{{ \Illuminate\Support\Carbon::parse($row->first_paid_at)->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No credit repair clients yet. They appear here the moment a payment is approved.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
