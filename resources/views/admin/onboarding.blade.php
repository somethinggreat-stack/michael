@extends('admin.layout')
@section('title', 'Client Files')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} client file{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th><th>Client</th><th>Contact</th>
                        <th>Monitoring</th><th>Documents</th><th>Signed</th><th>Status</th><th>Received</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    @php
                        $docCount = collect(array_keys(\App\Models\OnboardingSubmission::DOCUMENT_FIELDS))
                            ->filter(fn ($f) => $row->hasDocument($f))->count();
                    @endphp
                    <tr onclick="window.location='{{ route('admin.onboarding.show', $row) }}'" style="cursor:pointer">
                        <td class="mono">{{ $row->reference }}</td>
                        <td class="cell-name">{{ $row->full_name }}</td>
                        <td>
                            <div>{{ $row->email }}</div>
                            <div class="cell-sub">{{ $row->phone }}</div>
                        </td>
                        <td class="muted">{{ $row->credit_monitoring_name ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $docCount === 3 ? 'badge-good' : 'badge-new' }}">{{ $docCount }} / 3</span>
                        </td>
                        <td>
                            @if($row->agreement_signed_at)
                                <span class="badge badge-good">Signed</span>
                            @else
                                <span class="badge badge-bad">No</span>
                            @endif
                        </td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">No client files match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
