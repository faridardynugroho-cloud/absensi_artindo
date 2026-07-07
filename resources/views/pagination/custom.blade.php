@if ($paginator->hasPages())
    @if ($paginator->onFirstPage())
        <button disabled>‹</button>
    @else
        <button onclick="window.location.href='{{ $paginator->previousPageUrl() }}'">‹</button>
    @endif

    @foreach ($elements as $element)
        @if (is_string($element))
            <button disabled>{{ $element }}</button>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <button class="active">{{ $page }}</button>
                @else
                    <button onclick="window.location.href='{{ $url }}'">{{ $page }}</button>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <button onclick="window.location.href='{{ $paginator->nextPageUrl() }}'">›</button>
    @else
        <button disabled>›</button>
    @endif
@endif