@extends('admin.layout')
@section('title', $heading)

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
                        <th>Name</th><th>Contact</th>
                        @if($source === \App\Models\Lead::SOURCE_CONTACT)
                            <th>Monitoring</th><th>Sent to CRM</th>
                        @else
                            <th>From Page</th><th>Campaign</th>
                        @endif
                        <th>Status</th><th>Received</th>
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

                        @if($source === \App\Models\Lead::SOURCE_CONTACT)
                            <td class="muted">
                                {{ \App\Models\Lead::MONITORING_AGENCIES[$row->monitoring_agency] ?? '—' }}
                            </td>
                            <td>
                                @if($row->forwarded_to_crm)
                                    <span class="badge badge-good">Sent</span>
                                @else
                                    <span class="badge badge-bad">Failed</span>
                                @endif
                            </td>
                        @else
                            <td class="muted mono">{{ $row->source_page ?: '—' }}</td>
                            <td class="muted">{{ $row->utm_source ?: '—' }}</td>
                        @endif

                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y g:ia') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No leads match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
