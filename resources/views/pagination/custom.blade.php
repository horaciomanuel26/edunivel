@if ($paginator->hasPages() || $paginator->total() > 0)
    <nav class="pager" aria-label="Paginação">
        <span class="who">
            @if ($paginator->total())
                {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}
            @endif
        </span>

        @if ($paginator->onFirstPage())
            <span class="page disabled">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="page current" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Seguinte</a>
        @else
            <span class="page disabled">Seguinte</span>
        @endif
    </nav>
@endif
