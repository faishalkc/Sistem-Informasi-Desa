@extends('layouts.public', [
    'title' => 'Galeri',
    'currentStyle' => '/custom/galeri.css',
])

@section('content')
<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/galeri">Galeri</a></li>
    </ol>
    <h2 class="mb-4">Galeri</h2>
  </nav>
  <div class="row row-cols-2 row-cols-md-3 g-2 mb-4">
    @foreach ($galeri as $row)
      <div class="col">
        <div class="card">
          <img src="{{ $row->public_url }}" class="card-img-top" alt="{{ $row->name }}">
          <div class="card-body">
            <h5 class="card-title" style="text-align: center">{{ $row->name }}</h5>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<nav aria-label="Page navigation" class="d-flex justify-content-center">
  @include('public.partials.pagination', ['paginator' => $galeri])
</nav>
@endsection
