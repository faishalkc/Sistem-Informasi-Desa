@extends('layouts.public', [
    'title' => 'Perangkat Desa',
    'currentStyle' => '/custom/perangkat-desa.css',
])

@section('content')
  @include('public.partials.officials-grid', [
      'heading' => 'Perangkat Desa',
      'route' => '/perangkat-desa',
      'items' => $items,
  ])
@endsection
