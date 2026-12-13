@extends('layouts.public', [
    'title' => $page->title,
    'currentStyle' => '/custom/page.css',
])

@section('content')
<div class="container mt-3">
  <div class="top-area">
    <div class="top-title">
      {{ $page->title }}
    </div>
  </div>

  <div class="content-area">
    <div class="left-section">
      <div class="description">
        {!! $page->content !!}
      </div>
    </div>
  </div>
</div>
@endsection
