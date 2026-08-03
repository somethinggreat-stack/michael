@extends('admin.layout')
@section('title', $heading)

@section('content')

<style>
    .row-check { width: 34px; }
    .row-check input { width: 15px; height: 15px; accent-color: var(--yellow); cursor: pointer; vertical-align: middle; }
    .row-actions { width: 60px; text-align: right; }
    .icon-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 8px; cursor: pointer;
        background: transparent; border: 1px solid var(--border-lit); color: var(--text-3);
        transition: all .15s ease;
    }
    .icon-btn:hover { border-color: var(--red); color: #ff6b66; background: rgba(229,57,53,.1); }
    .icon-btn svg { width: 14px; height: 14px; }

    .bulk-bar {
        display: none; align-items: center; gap: 14px; flex-wrap: wrap;
        padding: 12px 20px; background: rgba(229,57,53,.08);
        border-bottom: 1px solid rgba(229,57,53,.3);
        font-size: 13px; font-weight: 700; color: #ff9b96;
    }
    .bulk-bar.show { display: flex; }
</style>

<form method="POST" action="{{ route('admin.leads.bulk-delete') }}" id="bulkForm"
      onsubmit="return confirm('Delete the selected leads? This cannot be undone.');">
    @csrf

    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">{{ $rows->total() }} lead{{ $rows->total() === 1 ? '' : 's' }}</div>
            @include('admin.partials.filters', ['statuses' => $statuses])
        </div>

        <div class="bulk-bar" id="bulkBar">
            <span id="bulkCount">0 selected</span>
            <button type="submit" class="btn btn-sm btn-danger">Delete selected</button>
            <a href="#" class="btn btn-sm" onclick="clearSel(event)">Clear</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="row-check"><input type="checkbox" id="checkAll" title="Select all on this page"></th>
                        <th>Name</th><th>Contact</th>
                        @if($source === \App\Models\Lead::SOURCE_CONTACT)
                            <th>Monitoring</th><th>Sent to CRM</th>
                        @else
                            <th>From Page</th><th>Campaign</th>
                        @endif
                        <th>Status</th><th>Received</th>
                        <th class="row-actions"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td class="row-check">
                            <input type="checkbox" name="ids[]" value="{{ $row->id }}" class="rowbox">
                        </td>
                        <td class="cell-name" onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                            {{ $row->full_name }}
                        </td>
                        <td onclick="window.location='{{ route('admin.leads.show', $row) }}'" style="cursor:pointer">
                            <div>{{ $row->email ?: '—' }}</div>
                            <div class="cell-sub">{{ $row->phone ?: '' }}</div>
                        </td>

                        @if($source === \App\Models\Lead::SOURCE_CONTACT)
                            <td class="muted">{{ \App\Models\Lead::MONITORING_AGENCIES[$row->monitoring_agency] ?? '—' }}</td>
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

                        <td class="row-actions">
                            <button type="button" class="icon-btn"
                                    title="Delete this lead"
                                    onclick="deleteLead(event, {{ $row->id }}, @js($row->full_name ?: $row->email))">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">No leads match this filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="pagination-wrap">{{ $rows->links() }}</div>
        @endif
    </div>
</form>

{{-- One reusable form for single-row deletes, so each row stays a plain button --}}
<form method="POST" id="singleDeleteForm" style="display:none">
    @csrf
    @method('DELETE')
</form>

<script>
    var DELETE_URL = @js(route('admin.leads.destroy', ['lead' => '__ID__']));

    function deleteLead(e, id, name) {
        e.stopPropagation();
        if (!confirm('Delete "' + name + '"?\n\nThis cannot be undone.')) return;
        var f = document.getElementById('singleDeleteForm');
        f.action = DELETE_URL.replace('__ID__', id);
        f.submit();
    }

    (function () {
        var all   = document.getElementById('checkAll');
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.rowbox'));
        var bar   = document.getElementById('bulkBar');
        var count = document.getElementById('bulkCount');

        function refresh() {
            var n = boxes.filter(function (b) { return b.checked; }).length;
            count.textContent = n + ' selected';
            bar.classList.toggle('show', n > 0);
            if (all) all.checked = n > 0 && n === boxes.length;
        }

        if (all) all.addEventListener('change', function () {
            boxes.forEach(function (b) { b.checked = all.checked; });
            refresh();
        });

        boxes.forEach(function (b) { b.addEventListener('change', refresh); });

        window.clearSel = function (e) {
            e.preventDefault();
            boxes.forEach(function (b) { b.checked = false; });
            if (all) all.checked = false;
            refresh();
        };
    })();
</script>

@endsection
