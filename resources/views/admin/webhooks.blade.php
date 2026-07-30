@extends('admin.layout')
@section('title', 'Webhook Log')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} event{{ $rows->total() === 1 ? '' : 's' }} from Authorize.Net</div>
            @include('admin.partials.filters', ['statuses' => []])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Event Type</th><th>Notification ID</th><th>Signature</th><th>Processed</th><th>Notes</th><th>Received</th></tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr onclick="window.location='{{ route('admin.webhooks.show', $row) }}'" style="cursor:pointer">
                        <td class="mono">{{ $row->event_type ?: '—' }}</td>
                        <td class="muted mono">{{ Str::limit($row->event_id, 22) ?: '—' }}</td>
                        <td>
                            @if($row->signature_valid)
                                <span class="badge badge-good">Verified</span>
                            @else
                                <span class="badge badge-bad">Failed</span>
                            @endif
                        </td>
                        <td>
                            @if($row->processed_at)
                                <span class="badge badge-good">Yes</span>
                            @else
                                <span class="badge badge-neutral">No</span>
                            @endif
                        </td>
                        <td class="muted">{{ Str::limit($row->notes, 40) ?: '—' }}</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y g:ia') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No webhook events received yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
