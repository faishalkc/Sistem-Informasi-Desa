@extends('layouts.admin', ['title' => 'Jumlah Data Penduduk'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Jumlah Data Penduduk</div>
  <div class="panel-body">
    <p><b style="font-size:20px;">Berdasarkan Jenis Kelamin</b></p>
    <div class="row">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body text-center">
            <h5 class="card-title">Jumlah Laki-laki</h5>
            <h1 class="card-text">{{ $stats['total_laki_laki'] }}</h1>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body text-center">
            <h5 class="card-title">Jumlah Perempuan</h5>
            <h1 class="card-text">{{ $stats['total_perempuan'] }}</h1>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body text-center">
            <h5 class="card-title">Total Penduduk</h5>
            <h1 class="card-text">{{ $stats['total_penduduk'] }}</h1>
          </div>
        </div>
      </div>
    </div>

    <p style="margin-top: 20px;"><b style="font-size:20px">Berdasarkan Tingkat Pendidikan</b></p>
    <div class="row">
      @foreach (['SD' => 'total_sd', 'SMP' => 'total_smp', 'SMA' => 'total_sma', 'Perguruan Tinggi' => 'total_perguruan_tinggi', 'Lainnya' => 'total_lainnya'] as $label => $key)
        <div class="col-md-4">
          <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title">{{ $label }}</h5>
              <h1 class="card-text">{{ $stats[$key] }}</h1>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div style="margin-top:20px">
      <a href="{{ route('admin.penduduk.edit') }}" class="btn btn-primary btn-block">Ubah</a>
    </div>
  </div>
</div>
@endsection
