@extends('admin.layout')
@section('title', 'Subscriptions')

@section('content')
    <div class="stat-grid">
        <div class="stat green">
            <div class="stat-label">Monthly Recurring Revenue</div>
            <div class="stat-value">${{ number_format($mrr, 2) }}</div>
            <div class="stat-meta">Across active subscriptions</div>
        </div>
    </div>

    @php $stuck = $rows->getCollection()->where('status', 'pending')->whereNotNull('last_error'); @endphp
    @if($stuck->isNotEmpty())
        <div class="alert alert-warn">
            {{ $stuck->count() }} subscription{{ $stuck->count() === 1 ? '' : 's' }} took the setup fee but failed to start
            recurring billing. Open them below and set up the recurring charge in Authorize.Net by hand.
        </div>
    @endif

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} subscription{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Client</th><th>Plan</th><th>Setup</th><th>Monthly</th>
                        <th>Next Bill</th><th>A.Net ID</th><th>Status</th><th>Started</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr onclick="window.location='{{ route('admin.subscriptions.show', $row) }}'" style="cursor:pointer">
                        <td>
                            <div class="cell-name">{{ $row->full_name }}</div>
                            <div class="cell-sub">{{ $row->email }}</div>
                        </td>
                        <td class="muted">{{ $row->plan_label }}</td>
                        <td>${{ number_format($row->initial_amount, 2) }}</td>
                        <td><strong>${{ number_format($row->recurring_amount, 2) }}</strong></td>
                        <td class="muted nowrap">{{ $row->next_billing_date?->format('M j, Y') ?: '—' }}</td>
                        <td class="muted mono">{{ $row->authorize_net_subscription_id ?: '—' }}</td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">No subscriptions match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
