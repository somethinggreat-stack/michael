@extends('admin.layout')
@section('title', 'Report Reviews')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} review request{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Reference</th><th>Name</th><th>Contact</th><th>Program</th><th>Report</th><th>Status</th><th>Received</th></tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr onclick="window.location='{{ route('admin.report-reviews.show', $row) }}'" style="cursor:pointer">
                        <td class="mono">{{ $row->reference }}</td>
                        <td class="cell-name">{{ $row->full_name }}</td>
                        <td>
                            <div>{{ $row->email }}</div>
                            <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                        </td>
                        <td class="muted">{{ $row->plan_label }}</td>
                        <td>
                            @if($row->hasReport())
                                <span class="badge badge-good">Attached</span>
                            @else
                                <span class="badge badge-bad">Missing</span>
                            @endif
                        </td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y g:ia') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No review requests match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
