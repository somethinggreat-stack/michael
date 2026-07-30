@if ($paginator->hasPages())
    <nav class="gcb-pagination" role="navigation" aria-label="Pagination">
        <div class="gcb-pagination-info">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </div>

        <div class="gcb-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="gcb-page disabled">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="gcb-page" rel="prev">← Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="gcb-page disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="gcb-page current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="gcb-page">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="gcb-page" rel="next">Next →</a>
            @else
                <span class="gcb-page disabled">Next →</span>
            @endif
        </div>
    </nav>

    <style>
        .gcb-pagination {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; flex-wrap: wrap;
        }
        .gcb-pagination-info { font-size: 12.5px; color: #b0b0b0; }
        .gcb-pagination-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .gcb-page {
            display: inline-block; padding: 6px 11px; border-radius: 7px;
            font-size: 13px; font-weight: 600; color: #b0b0b0;
            border: 1px solid #333; background: #000; text-decoration: none;
            transition: all .15s ease;
        }
        .gcb-page:hover { border-color: #FFEB3B; color: #FFEB3B; }
        .gcb-page.current { background: #FFEB3B; border-color: #FFEB3B; color: #000; font-weight: 800; }
        .gcb-page.disabled { opacity: .4; pointer-events: none; }
    </style>
@endif
