@extends('admin.layout')
@section('title', 'Search')

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form method="GET" class="filters">
                <input type="search" name="q" value="{{ $q }}" placeholder="Name, email, phone, invoice, reference…" style="width:320px" autofocus>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    @if($q === '')
        <div class="panel"><div class="empty">Type a name, email, phone number, invoice or file reference to find someone across every table.</div></div>
    @else
        @php $totalHits = $leads->count() + $contacts->count() + $onboarding->count() + $payments->count(); @endphp

        <p class="muted" style="margin-bottom:20px">
            {{ $totalHits }} result{{ $totalHits === 1 ? '' : 's' }} for &ldquo;{{ $q }}&rdquo;
        </p>

        @if($leads->isNotEmpty())
            <div class="panel">
                <div class="panel-head"><div class="panel-title">Leads ({{ $leads->count() }})</div></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Contact</th><th>From Page</th><th>Status</th><th>When</th></tr></thead>
                        <tbody>
                        @foreach($leads as $row)
                            <tr onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                                <td class="cell-name">{{ $row->full_name }}</td>
                                <td>{{ $row->email ?: $row->phone }}</td>
                                <td class="muted mono">{{ $row->source_page ?: '—' }}</td>
                                <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                                <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($contacts->isNotEmpty())
            <div class="panel">
                <div class="panel-head"><div class="panel-title">Messages ({{ $contacts->count() }})</div></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Status</th><th>When</th></tr></thead>
                        <tbody>
                        @foreach($contacts as $row)
                            <tr onclick="window.location='{{ route('admin.contacts.show', $row) }}'" style="cursor:pointer">
                                <td class="cell-name">{{ $row->full_name }}</td>
                                <td>{{ $row->email }}</td>
                                <td class="muted">{{ Str::limit($row->message, 55) }}</td>
                                <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                                <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($onboarding->isNotEmpty())
            <div class="panel">
                <div class="panel-head"><div class="panel-title">Client Files ({{ $onboarding->count() }})</div></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Reference</th><th>Client</th><th>Email</th><th>Status</th><th>When</th></tr></thead>
                        <tbody>
                        @foreach($onboarding as $row)
                            <tr onclick="window.location='{{ route('admin.onboarding.show', $row) }}'" style="cursor:pointer">
                                <td class="mono">{{ $row->reference }}</td>
                                <td class="cell-name">{{ $row->full_name }}</td>
                                <td>{{ $row->email }}</td>
                                <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                                <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($payments->isNotEmpty())
            <div class="panel">
                <div class="panel-head"><div class="panel-title">Payments ({{ $payments->count() }})</div></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Invoice</th><th>Client</th><th>Plan</th><th>Amount</th><th>Status</th><th>When</th></tr></thead>
                        <tbody>
                        @foreach($payments as $row)
                            <tr onclick="window.location='{{ route('admin.payments.show', $row) }}'" style="cursor:pointer">
                                <td class="mono">{{ $row->invoice_number }}</td>
                                <td class="cell-name">{{ $row->full_name }}</td>
                                <td class="muted">{{ $row->plan_label }}</td>
                                <td><strong>${{ number_format($row->amount, 2) }}</strong></td>
                                <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                                <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($totalHits === 0)
            <div class="panel"><div class="empty">Nothing found for &ldquo;{{ $q }}&rdquo;.</div></div>
        @endif
    @endif
@endsection
