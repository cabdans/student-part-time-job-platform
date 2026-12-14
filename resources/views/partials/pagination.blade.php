@if ($paginator->hasPages())
<nav class="pagination" aria-label="Halaman hasil">
  @if ($paginator->onFirstPage())<span class="pagination__item" aria-disabled="true">‹ Sebelumnya</span>@else<a class="pagination__item" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>@endif
  @foreach ($elements as $el)
    @if (is_array($el)) @foreach ($el as $page => $url)
      @if ($page == $paginator->currentPage())<span class="pagination__item pagination__item--active" aria-current="page">{{ $page }}</span>@else<a class="pagination__item" href="{{ $url }}">{{ $page }}</a>@endif
    @endforeach @endif
  @endforeach
  @if ($paginator->hasMorePages())<a class="pagination__item" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>@else<span class="pagination__item" aria-disabled="true">Berikutnya ›</span>@endif
</nav>
@endif
