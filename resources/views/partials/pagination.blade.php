{{-- Vlastní české stránkování --}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Stránkování">
        @if ($paginator->onFirstPage())
            <span class="disabled">← Předchozí</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Předchozí</a>
        @endif

        <span class="pagination__info">Strana {{ $paginator->currentPage() }} z {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Další →</a>
        @else
            <span class="disabled">Další →</span>
        @endif
    </nav>
@endif
