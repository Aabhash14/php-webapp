@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4" role="navigation" aria-label="Pagination">
        <p class="text-sm text-slate-600" data-testid="pagination-summary">
            Page <span class="font-medium text-slate-900">{{ $paginator->currentPage() }}</span>
            of <span class="font-medium text-slate-900">{{ $paginator->lastPage() }}</span>
        </p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn-secondary pointer-events-none opacity-50" aria-disabled="true" data-testid="pagination-prev">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-secondary" data-testid="pagination-prev">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-secondary" data-testid="pagination-next">Next</a>
            @else
                <span class="btn-secondary pointer-events-none opacity-50" aria-disabled="true" data-testid="pagination-next">Next</span>
            @endif
        </div>
    </nav>
@endif
