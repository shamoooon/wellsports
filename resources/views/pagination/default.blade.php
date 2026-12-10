@if ($paginator->hasPages())
  <nav class="pager" role="navigation" aria-label="Pagination">
    <span class="pager-info">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
    <ul>
      @if ($paginator->onFirstPage())
        <li><span class="dis" aria-hidden="true">‹</span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a></li>
      @endif
      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="dis">{{ $element }}</span></li>
        @endif
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li><span class="cur" aria-current="page">{{ $page }}</span></li>
            @else
              <li><a href="{{ $url }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach
      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page">›</a></li>
      @else
        <li><span class="dis" aria-hidden="true">›</span></li>
      @endif
    </ul>
  </nav>
@endif
