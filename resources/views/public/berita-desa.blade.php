@extends('layouts.public', [
    'title' => $category ? ucfirst($category) : 'Berita Desa',
    'currentStyle' => '/custom/berita-desa.css',
])

@section('content')
<div class="container mt-3 mb-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item">
        <a href="{{ $category ? route('berita.index', ['category' => $category]) : route('berita.index') }}">
          {{ $category ? ucfirst($category) : 'Berita' }}
        </a>
      </li>
    </ol>
  </nav>
  <div class="top-area">
    <div class="top-title">
      {{ $category ? mb_strtoupper($category) : 'BERITA' }}
    </div>
    <div class="search-bar-container">
      <form method="GET" action="{{ route('berita.index') }}">
        @if ($category)
          <input type="hidden" name="category" value="{{ $category }}">
        @endif
        <input class="search-bar" type="text" name="search" placeholder="Pencarian Berita..." value="{{ $search }}">
        <button class="search-button" type="submit">
          <i class="fa">&#xf002;</i>
        </button>
      </form>
    </div>
  </div>

  <div class="content-area">
    <div class="left-section">
      <div class="news-container">
        @foreach ($posts as $row)
          <div class="news">
            <div class="pic-container">
              <div class="pic">
                <img style="width: 100%" src="{{ $row->thumbnail_url }}" alt="{{ $row->title }}">
                <div class="date-overlay">{{ $row->time }}</div>
              </div>
            </div>
            <div class="description-container">
              <div class="title-news">
                <a href="{{ route('post.query', ['id' => $row->id]) }}">
                  <strong>{{ $row->title }}</strong>
                </a>
              </div>
              <div class="post-information">
                <div class="person">
                  <i class="fa">&#xf007;</i>Admin
                </div>
                <div class="tag">
                  <i class="fa">&#xf02b;</i>{{ $row->category }}
                </div>
              </div>
              <div class="description">
                {{ $row->excerpt(170) }}...
                <a href="{{ route('post.query', ['id' => $row->id]) }}" style="text-decoration: none;">
                  <button type="button" class="selanjutnya-button">
                    <div class="selanjutnya-button-inside">selanjutnya <i class="fa fa-caret-right" aria-hidden="true"></i></div>
                  </button>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <nav aria-label="Page navigation">
        @include('public.partials.pagination', ['paginator' => $posts])
      </nav>

      @include('public.partials.media-social')
    </div>

    @include('public.partials.sidebar')
  </div>
</div>
@endsection
