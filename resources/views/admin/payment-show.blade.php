@extends('admin.layout')
@section('title', 'Payment ' . $row->invoice_number)

@section('content')
    <p style="margin-bottom:18px"><a href="{{ route('admin.payments') }}" class="back-link">← Back to payments</a></p>

    <div class="stat-grid">
        <div class="stat {{ $row->status === 'approved' ? 'green' : 'red' }}">
            <div class="stat-label">Amount</div>
            <div class="stat-value">${{ number_format($row->amount, 2) }}</div>
            <div class="stat-meta">{{ ucfirst($row->status) }}</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $row->plan_label }}</div>
            @include('admin.partials.badge', ['status' => $row->status])
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail">
                    <div class="detail-label">Invoice Number</div>
                    <div class="detail-value mono">{{ $row->invoice_number }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Transaction ID</div>
                    <div class="detail-value mono">{{ $row->transaction_id ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Authorization Code</div>
                    <div class="detail-value mono">{{ $row->auth_code ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Card</div>
                    <div class="detail-value mono">
                        {{ $row->card_type ?: 'Card' }} {{ $row->card_last_four ? '•••• ' . $row->card_last_four : '' }}
                    </div>
                </div>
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
                    <div class="detail-label">Billing Address</div>
                    <div class="detail-value">
                        {{ $row->address ?: '—' }}<br>
                        {{ $row->city }} {{ $row->state }} {{ $row->zip }}
                    </div>
                </div>
                <div class="detail">
                    <div class="detail-label">Type</div>
                    <div class="detail-value">{{ $row->is_recurring ? 'Recurring billing charge' : 'One-time checkout' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Processor Response</div>
                    <div class="detail-value">{{ $row->response_message ?: '—' }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Paid At</div>
                    <div class="detail-value">{{ $row->created_at->format('M j, Y \a\t g:ia') }}</div>
                </div>
                <div class="detail">
                    <div class="detail-label">Subscription</div>
                    <div class="detail-value">
                        @if($row->subscription)
                            <a href="{{ route('admin.subscriptions.show', $row->subscription) }}" style="color:var(--accent-yellow)">
                                {{ $row->subscription->plan_label }}
                            </a>
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
