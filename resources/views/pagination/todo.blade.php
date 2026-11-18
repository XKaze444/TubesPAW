@if ($paginator->hasPages())
    <nav class="todo-pager" role="navigation" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="todo-page is-disabled">&lsaquo; Sebelumnya</span>
        @else
            <a class="todo-page" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="todo-page is-disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="todo-page is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="todo-page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="todo-page" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a>
        @else
            <span class="todo-page is-disabled">Berikutnya &rsaquo;</span>
        @endif
    </nav>
@endif
