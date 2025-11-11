@if ($paginator->hasPages())
    <div class="pagination">
        @if ($paginator->onFirstPage())
            <p class="inactive">Előző</p>
        @else
            <a class="previous" href="{{ $paginator->previousPageUrl() }}">Előző</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <p>{{ $element }}</p>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <p class="inactive current">{{ $page }}</p>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="next">Következő</a>
        @else
            <p class="inactive">Következő</p>
        @endif
    </div>
@endif
