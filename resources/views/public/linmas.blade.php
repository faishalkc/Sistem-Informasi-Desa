@extends('layouts.public', [
    'title' => 'Anggota LINMAS',
    'currentStyle' => '/custom/linmas.css',
])

@section('content')
  @include('public.partials.officials-grid', [
      'heading' => 'Anggota LINMAS',
      'route' => '/linmas',
      'items' => $items,
  ])
@endsection
