@extends('layouts.public', [
    'title' => 'Data Penduduk',
    'currentStyle' => '/custom/data-penduduk.css',
])

@section('content')
<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/data-penduduk">Data Penduduk</a></li>
    </ol>
    <h2 class="mb-4">Data Penduduk</h2>
  </nav>

  <div class="row">
    <div class="col-md-6">
      <div class="text-center">
        <strong>Grafik Jenis-Kelamin Data Penduduk</strong>
      </div>
      <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
        <canvas id="piechartJenisKelamin" style="max-width:700px;max-height:700px"></canvas>
      </div>

      <script type="text/javascript">
        var ctxJenisKelamin = document.getElementById("piechartJenisKelamin").getContext("2d");
        var dataJenisKelamin = {
          labels: ["Laki-Laki", "Perempuan"],
          datasets: [{
            label: "Jumlah Penduduk",
            data: [{{ $stats['total_laki_laki'] }}, {{ $stats['total_perempuan'] }}],
            backgroundColor: ['#29B0D0', '#F07124']
          }]
        };
        new Chart(ctxJenisKelamin, {
          type: 'pie',
          data: dataJenisKelamin,
          options: { responsive: true }
        });
      </script>

      <div class="text-center mt-4 mb-3">
        <strong>Tabel Data Penduduk Berdasarkan Jenis Kelamin</strong>
      </div>

      <div class="table-responsive">
        <table class="table text-center">
          <thead>
            <tr>
              <th scope="col">Jenis Kelamin</th>
              <th scope="col">Jumlah</th>
              <th scope="col">Persentase</th>
            </tr>
          </thead>
          <tbody>
            <tr class="table-secondary">
              <td>Laki-Laki</td>
              <td>{{ $stats['total_laki_laki'] }}</td>
              <td>{{ $stats['persentase_laki_laki'] }}%</td>
            </tr>
            <tr>
              <td>Perempuan</td>
              <td>{{ $stats['total_perempuan'] }}</td>
              <td>{{ $stats['persentase_perempuan'] }}%</td>
            </tr>
            <tr class="table-secondary">
              <td>Total</td>
              <td>{{ $stats['total_penduduk'] }}</td>
              <td>{{ $stats['total_penduduk'] > 0 ? '100%' : '0%' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-md-6">
      <div class="text-center">
        <strong>Grafik Tingkat Pendidikan Data Penduduk</strong>
      </div>
      <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
        <canvas id="piechartTingkatPendidikan" style="max-width:700px;max-height:700px"></canvas>
      </div>

      <script type="text/javascript">
        var ctxTingkatPendidikan = document.getElementById("piechartTingkatPendidikan").getContext("2d");
        var dataTingkatPendidikan = {
          labels: ["SD", "SMP", "SMA", "Perguruan Tinggi", "Lainnya"],
          datasets: [{
            label: "Jumlah Penduduk",
            data: [
              {{ $stats['total_sd'] }},
              {{ $stats['total_smp'] }},
              {{ $stats['total_sma'] }},
              {{ $stats['total_perguruan_tinggi'] }},
              {{ $stats['total_lainnya'] }}
            ],
            backgroundColor: ['#29B0D0', '#F07124', '#E73451', '#2C3E50', '#E9BF33']
          }]
        };
        new Chart(ctxTingkatPendidikan, {
          type: 'pie',
          data: dataTingkatPendidikan,
          options: { responsive: true }
        });
      </script>

      <div class="text-center mt-4 mb-3">
        <strong>Tabel Data Penduduk Berdasarkan Tingkat Pendidikan</strong>
      </div>

      <div class="table-responsive">
        <table class="table text-center">
          <thead>
            <tr>
              <th scope="col">Tingkat Pendidikan</th>
              <th scope="col">Jumlah</th>
              <th scope="col">Persentase</th>
            </tr>
          </thead>
          <tbody>
            @foreach (['SD', 'SMP', 'SMA', 'Perguruan Tinggi', 'Lainnya'] as $idx => $level)
              <tr @class(['table-secondary' => $idx % 2 === 0])>
                <td>{{ $level }}</td>
                <td>{{ $stats['pendidikan'][$level] }}</td>
                <td>{{ $stats['pendidikan_persentase'][$level] }}%</td>
              </tr>
            @endforeach
            <tr>
              <td>Total</td>
              <td>{{ $stats['total_tingkat_pendidikan'] }}</td>
              <td>{{ $stats['total_tingkat_pendidikan'] > 0 ? '100%' : '0%' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
