@extends('admin.layout')
@section('title', 'Payments')

@section('content')
    <div class="stat-grid">
        <div class="stat green">
            <div class="stat-label">Total Collected</div>
            <div class="stat-value">${{ number_format($total, 2) }}</div>
            <div class="stat-meta">Approved transactions only</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} transaction{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th><th>Client</th><th>Plan</th><th>Amount</th>
                        <th>Card</th><th>Type</th><th>Status</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr onclick="window.location='{{ route('admin.payments.show', $row) }}'" style="cursor:pointer">
                        <td class="mono">{{ $row->invoice_number }}</td>
                        <td>
                            <div class="cell-name">{{ $row->full_name }}</div>
                            <div class="cell-sub">{{ $row->email }}</div>
                        </td>
                        <td class="muted">{{ $row->plan_label }}</td>
                        <td><strong>${{ number_format($row->amount, 2) }}</strong></td>
                        <td class="muted mono">{{ $row->card_last_four ? '•••• ' . $row->card_last_four : '—' }}</td>
                        <td>
                            @if($row->is_recurring)
                                <span class="badge badge-progress">Recurring</span>
                            @else
                                <span class="badge badge-neutral">One-time</span>
                            @endif
                        </td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y g:ia') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">No payments match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
