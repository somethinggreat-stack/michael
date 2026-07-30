@extends('admin.layout')
@section('title', 'Subscription — ' . $row->full_name)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.subscriptions') }}" class="back-link">← Back to subscriptions</a></p>

    @if($row->status === 'pending' && $row->last_error)
        <div class="alert alert-warn">
            <strong>Recurring billing never started.</strong> The setup fee was charged successfully, but
            Authorize.Net rejected the subscription: {{ $row->last_error }}<br>
            Create the recurring charge manually in the Authorize.Net portal, then set this to Active.
        </div>
    @endif

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $row->plan_label }}</div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Client</div>
                    <div class="detail-value">{{ $row->full_name }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:{{ $row->email }}" style="color:var(--accent-yellow)">{{ $row->email }}</a></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $row->phone ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Setup Fee</div>
                    <div class="detail-value">${{ number_format($row->initial_amount, 2) }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Monthly Amount</div>
                    <div class="detail-value"><strong>${{ number_format($row->recurring_amount, 2) }}</strong></div>
                </div>
                <div class="detail">
                    <div class="detail-label">Billing Length</div>
                    <div class="detail-value">
                        {{ $row->recurring_occurrences ? $row->recurring_occurrences . ' payments' : 'Open-ended monthly' }}
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Contract Total</div>
                    <div class="detail-value">
                        {{ $row->contract_total !== null ? '$' . number_format($row->contract_total, 2) : 'Ongoing' }}
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Started</div>
                    <div class="detail-value">{{ $row->start_date?->format('M j, Y') ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Next Bill</div>
                    <div class="detail-value">{{ $row->next_billing_date?->format('M j, Y') ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Authorize.Net Subscription ID</div>
                    <div class="detail-value mono">{{ $row->authorize_net_subscription_id ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Customer Profile ID</div>
                    <div class="detail-value mono">{{ $row->customer_profile_id ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Cancelled</div>
                    <div class="detail-value">{{ $row->cancelled_at?->format('M j, Y') ?: '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><div class="panel-title">Payment History ({{ $row->payments->count() }})</div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Invoice</th><th>Amount</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                @forelse($row->payments->sortByDesc('created_at') as $p)
                    <tr onclick="window.location='{{ route('admin.payments.show', $p) }}'" style="cursor:pointer">
                        <td class="mono">{{ $p->invoice_number }}</td>
                        <td><strong>${{ number_format($p->amount, 2) }}</strong></td>
                        <td class="muted">{{ $p->is_recurring ? 'Recurring' : 'Setup fee' }}</td>
                        <td>@include('admin.partials.badge', ['status' => $p->status])</td>
                        <td class="muted nowrap">{{ $p->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No payments recorded against this subscription.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.status-form', ['action' => route('admin.subscriptions.update', $row)])
@endsection
