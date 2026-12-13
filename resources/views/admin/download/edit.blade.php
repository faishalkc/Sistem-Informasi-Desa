@extends('layouts.admin', ['title' => 'Edit File'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Edit File</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.download.update', $item) }}">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="name">Nama:</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $item->name) }}" required>
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.download.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua File</a>
      </div>
    </form>
  </div>
</div>

<div class="alert alert-success">The original file name is {{ $item->file_name }}</div>
<div class="alert alert-info">File Path: {{ $item->public_url }}</div>
@endsection
