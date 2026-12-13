@extends('layouts.admin', ['title' => 'Ubah Jumlah Data Penduduk'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Ubah Jumlah Data Penduduk</div>
  <div class="panel-body">
    <ul class="nav nav-tabs mb-5" style="margin-bottom:10px">
      <li class="active"><a href="#laki-laki" data-toggle="tab">Laki-laki</a></li>
      <li><a href="#perempuan" data-toggle="tab">Perempuan</a></li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane active" id="laki-laki">
        <form method="POST" action="{{ route('admin.penduduk.update') }}">
          @csrf
          @method('PUT')
          @foreach ($lakiLaki as $row)
            <div class="form-group">
              <label for="jumlah_laki_laki_{{ $row->id }}">{{ $row->tingkat_pendidikan }} - Laki-laki</label>
              <input type="number" min="0" class="form-control" id="jumlah_laki_laki_{{ $row->id }}" name="jumlah_laki_laki[{{ $row->id }}]" value="{{ old('jumlah_laki_laki.' . $row->id, $row->jumlah) }}" required>
            </div>
          @endforeach
          <button type="submit" name="save" class="btn btn-primary">Simpan</button>
        </form>
      </div>

      <div class="tab-pane" id="perempuan">
        <form method="POST" action="{{ route('admin.penduduk.update') }}">
          @csrf
          @method('PUT')
          @foreach ($perempuan as $row)
            <div class="form-group">
              <label for="jumlah_perempuan_{{ $row->id }}">{{ $row->tingkat_pendidikan }} - Perempuan</label>
              <input type="number" min="0" class="form-control" id="jumlah_perempuan_{{ $row->id }}" name="jumlah_perempuan[{{ $row->id }}]" value="{{ old('jumlah_perempuan.' . $row->id, $row->jumlah) }}" required>
            </div>
          @endforeach
          <button type="submit" name="save" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
