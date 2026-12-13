<div class="right-section">
  @if ($sidebarCategories->isNotEmpty())
    <div class="category-section">
      <div class="title-section">
        Kategori
      </div>
      <div class="category-container">
        @foreach ($sidebarCategories as $cat)
          <div class="category-sub">
            <i class="fa fa-caret-right" aria-hidden="true"></i>
            <a href="{{ route('berita.index', ['category' => $cat->category]) }}">{{ ucfirst($cat->category) }}</a> ({{ $cat->total }})
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <div class="last-news-section">
    <div style="display: flex;">
      <div class="title-section">
        Berita Terakhir
      </div>
      <div class="title-section-outside">
      </div>
    </div>
    <div class="last-news-container">
      @foreach ($sidebarLatestPosts as $latestPost)
        <div class="last-news">
          <div class="pic-last-news" style="align-content: center;">
            <img src="{{ $latestPost->thumbnail_url }}" alt="{{ $latestPost->title }}">
          </div>
          <div class="description">
            <div class="title-last-news" style="font-weight: 600">
              <a href="{{ route('post.query', ['id' => $latestPost->id]) }}">{{ $latestPost->title }}</a>
            </div>
            <div class="date" style="font-size: 0.8em;">
              <i class="fa">&#xf073;</i>{{ $latestPost->time }}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
