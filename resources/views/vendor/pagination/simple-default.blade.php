@if ($paginator->hasPages())
    <nav class="mt-2" style="display:flex;gap:.5rem;flex-wrap:wrap">
        @if ($paginator->onFirstPage())
            <span class="btn btn-secondary btn-sm" style="opacity:.5">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm">Previous</a>
        @endif
        <span class="text-muted" style="padding:.4rem">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next</a>
        @else
            <span class="btn btn-secondary btn-sm" style="opacity:.5">Next</span>
        @endif
    </nav>
@endif
