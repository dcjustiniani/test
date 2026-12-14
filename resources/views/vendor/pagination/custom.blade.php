
@if ($paginator->hasPages())
    <div class="custom-pagination">

        <div class="pagination-info">
            Showing
            <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $paginator->total() }}</strong>
            results
        </div>

        <div class="pagination-controls">

            @if ($paginator->onFirstPage())
                <span class="page-btn disabled">‹ Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="page-btn">‹ Previous</a>
            @endif

            <span class="page-current">
                Page {{ $paginator->currentPage() }}
                of {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="page-btn">Next ›</a>
            @else
                <span class="page-btn disabled">Next ›</span>
            @endif

        </div>
    </div>
@endif
