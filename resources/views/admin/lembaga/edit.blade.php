@extends('layouts.admin', ['title' => 'Edit Lembaga'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Edit Lembaga</div>
  <div class="panel-body">
    <form method="POST" action="{{ route('admin.lembaga.update', $lembaga) }}">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label>Kantor</label>
        <input type="text" name="kantor" class="form-control" value="{{ old('kantor', $lembaga->kantor) }}">
      </div>
      <div class="form-group">
        <label>Singkatan</label>
        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan', $lembaga->singkatan) }}">
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $lembaga->alamat) }}">
      </div>
      <div class="form-group">
        <label>Logo (Image URL)</label>
        <input type="text" name="logo" class="form-control" value="{{ old('logo', $lembaga->logo) }}">
      </div>
      <div style="margin-top:15px;">
        <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
        <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
        <a href="{{ route('admin.lembaga.index') }}" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Lembaga</a>
      </div>
    </form>
  </div>
</div>
@endsection
