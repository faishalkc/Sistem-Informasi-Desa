@extends('layouts.public', [
    'title' => 'Anggota BPD',
    'currentStyle' => '/custom/bpd.css',
])

@section('content')
  @include('public.partials.officials-grid', [
      'heading' => 'Anggota BPD',
      'route' => '/bpd',
      'items' => $items,
  ])
@endsection
