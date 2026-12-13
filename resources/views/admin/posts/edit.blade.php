@extends('layouts.admin', ['title' => 'Edit Postingan'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Edit Postingan</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.posts.update', $post) }}">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
      </div>
      <div class="form-group">
        <label>Konten</label>
        <textarea name="content" id="content" rows="15" class="form-control">{{ old('content', $post->content) }}</textarea>
      </div>
      <div class="form-group">
        <label>Kategori</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $post->category) }}">
      </div>
      <div class="form-group">
        <label>Gambar Utama (URL)</label>
        <input type="text" name="image" class="form-control" value="{{ old('image', $post->image) }}">
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Postingan</a>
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
