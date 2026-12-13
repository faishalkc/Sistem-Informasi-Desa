@extends('layouts.admin', ['title' => 'Tambah Akun'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Tambah Akun</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.akun.store') }}">
      @csrf
      <div class="form-group">
        <label for="name">Nama</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
      </div>
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="password2">Konfirmasi Password</label>
        <input type="password" id="password2" name="password2" class="form-control" required>
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.akun.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Kelola Akun</a>
      </div>
    </form>
  </div>
</div>
@endsection
