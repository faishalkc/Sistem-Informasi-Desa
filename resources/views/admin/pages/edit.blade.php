@extends('layouts.admin', ['title' => 'Edit Halaman'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Edit Halaman</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.pages.update', $page) }}">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}">
      </div>
      <div class="form-group">
        <label>Konten</label>
        <textarea name="content" id="content" rows="15" class="form-control">{{ old('content', $page->content) }}</textarea>
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Halaman</a>
      </div>
    </form>
  </div>
</div>
@endsection

@if ($mudah)
  @push('scripts')
    @include('admin.partials.tinymce')
  @endpush
@endif
