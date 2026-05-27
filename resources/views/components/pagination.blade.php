@if($paginator->hasPages())
<nav class="pagination" aria-label="Pagination">
    @if($paginator->onFirstPage())
        <span class="disabled">‹</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous">‹</a>
    @endif

    @foreach($elements as $element)
        @if(is_string($element))
            <span>{{ $element }}</span>
        @endif
        @if(is_array($element))
            @foreach($element as $page => $url)
                @if($page == $paginator->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" aria-label="Next">›</a>
    @else
        <span class="disabled">›</span>
    @endif
</nav>
@endif
