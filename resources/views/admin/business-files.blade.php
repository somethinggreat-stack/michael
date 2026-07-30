@extends('admin.layout')
@section('title', 'Business Files')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} business file{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th><th>Business</th><th>Owner</th><th>Contact</th>
                        <th>Entity</th><th>Documents</th><th>Status</th><th>Received</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    @php
                        $docCount = collect(array_keys(\App\Models\BusinessOnboardingSubmission::DOCUMENT_FIELDS))
                            ->filter(fn ($f) => $row->hasDocument($f))->count();
                    @endphp
                    <tr onclick="window.location='{{ route('admin.business-files.show', $row) }}'" style="cursor:pointer">
                        <td class="mono">{{ $row->reference }}</td>
                        <td>
                            <div class="cell-name">{{ $row->business_name }}</div>
                            @if($row->dba_name)<div class="cell-sub">DBA {{ $row->dba_name }}</div>@endif
                        </td>
                        <td>{{ $row->owner_name }}</td>
                        <td>
                            <div>{{ $row->email }}</div>
                            <div class="cell-sub">{{ $row->phone }}</div>
                        </td>
                        <td class="muted">{{ $row->entity_type }}</td>
                        <td>
                            <span class="badge {{ $docCount === 3 ? 'badge-good' : 'badge-new' }}">{{ $docCount }} / 3</span>
                        </td>
                        <td>@include('admin.partials.badge', ['status' => $row->status])</td>
                        <td class="muted nowrap">{{ $row->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">No business files match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
@endsection
