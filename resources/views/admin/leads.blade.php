@extends('admin.layout')
@section('title', 'Leads')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} lead{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th><th>Contact</th><th>Interested In</th>
                        <th>From Page</th><th>Source</th><th>Status</th><th>Received</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                        <td class="cell-name">{{ $row->full_name }}</td>
                        <td>
                            <div>{{ $row->email ?: '—' }}</div>
                            <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                        </td>
                        <td class="muted">{{ $row->service_interest ?: '—' }}</td>
                        <td class="muted mono">{{ $row->source_page ?: '—' }}</td>
                        <td class="muted">{{ $row->utm_source ?: '—' }}</td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y g:ia') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No leads match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
