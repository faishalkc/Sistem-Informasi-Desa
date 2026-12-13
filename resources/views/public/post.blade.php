@extends('layouts.public', [
    'title' => $post->title,
    'currentStyle' => '/custom/post.css',
])

@section('content')
<div class="container mt-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      @if (!empty($post->category))
        <li class="breadcrumb-item">
          <a href="{{ route('berita.index', ['category' => $post->category]) }}">{{ $post->category }}</a>
        </li>
      @endif
      <li class="breadcrumb-item">
        <a href="{{ route('post.query', ['id' => $post->id]) }}">{{ $post->title }}</a>
      </li>
    </ol>
  </nav>
  <div class="top-area">
    <div class="top-title">
      {{ $post->title }}
    </div>
    <div class="search-bar-container">
      <form method="GET" action="{{ route('berita.index') }}">
        <input class="search-bar" type="text" name="search" placeholder="Pencarian Berita..." value="{{ $search }}">
        <button class="search-button" type="submit">
          <i style="font-size:24px" class="fa">&#xf002;</i>
        </button>
      </form>
    </div>
  </div>

  <div class="content-area">
    <div class="left-section">
      <div class="post-information">
        <div class="date">
          <i style="font-size:24px" class="fa">&#xf073;</i>
          {{ $post->time }}
        </div>
        <div class="person">
          <i style="font-size:24px" class="fa">&#xf007;</i>
          Admin
        </div>
        @if (!empty($post->category))
          <div class="tag">
            <i style="font-size:24px" class="fa">&#xf02b;</i>
            {{ $post->category }}
          </div>
        @endif
      </div>
      <div class="pic" style="flex:1;">
        @if (!empty($post->image))
          <img style="width: 100%" src="{{ $post->image }}" alt="{{ $post->title }}">
        @endif
      </div>
      <div class="description">
        {!! $post->content !!}
        <h3>Berikan Komentar</h3>
        <div class="fb-comments" data-href="{{ request()->fullUrl() }}" data-width="100%" data-numposts="5"></div>
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v14.0"></script>
        <style>
          .fb-comments, .fb-comments iframe[style] {
            width: 100% !important;
            min-height: 300px !important;
            height: calc(auto + 300px) !important;
          }
        </style>
      </div>
    </div>

    @include('public.partials.sidebar')
  </div>
</div>
@endsection
