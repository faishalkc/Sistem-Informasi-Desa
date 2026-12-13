@if ($paginator->lastPage() >= 1)
  <ul class="pagination">
    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
      <li class="page-item{{ $i === $paginator->currentPage() ? ' active' : '' }}">
        <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
      </li>
    @endfor
  </ul>
@endif
