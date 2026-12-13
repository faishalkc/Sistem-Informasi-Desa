@if ($paginator->lastPage() >= 1)
  <nav aria-label="Navigasi Halaman" style="margin-top: 15px;">
    <ul class="pagination" style="margin:0">
      @for ($i = 1; $i <= $paginator->lastPage(); $i++)
        <li class="{{ $i === $paginator->currentPage() ? 'active' : '' }}">
          <a href="{{ $paginator->url($i) }}">{{ $i }}</a>
        </li>
      @endfor
    </ul>
  </nav>
@endif
