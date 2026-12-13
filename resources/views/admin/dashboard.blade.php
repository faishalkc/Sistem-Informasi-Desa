@extends('layouts.admin', ['title' => 'Dasbor'])

@section('content')
<div class="jumbotron">
  <h1>Selamat datang</h1>
  <p>Tempat melakukan manajemen sistem web desa<br />berupa informasi dan lain sebagainya</p>
  <p><a class="btn btn-primary btn-lg" href="{{ route('admin.posts.index') }}" role="button">Lihat Daftar Postingan</a></p>
</div>
@endsection
