@extends('layouts.admin', ['title' => 'Tambah Foto'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Tambah Foto</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label for="fileToUpload">File:</label>
        <input type="file" name="fileToUpload" id="fileToUpload" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="name">Nama:</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Foto</a>
      </div>
    </form>
  </div>
</div>

@if (session('uploaded_file_url'))
  <img src="{{ session('uploaded_file_url') }}" alt="Uploaded Image" class="img-responsive" style="max-width: 500px;"><br>
@endif
@endsection
