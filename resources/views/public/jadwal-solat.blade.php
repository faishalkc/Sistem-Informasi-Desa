@extends('layouts.public', [
    'title' => 'Jadwal Solat',
])

@section('content')
<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page"><a href="/jadwal-solat">Jadwal Solat</a></li>
    </ol>
    <h2 class="mb-4">Jadwal Solat Hari Ini ({{ $prayerToday['day'] ?? '' }}, {{ $prayerToday['date'] ?? '' }})</h2>
  </nav>

  <div class="container mb-2" style="text-align: center;font-size: 20px;">
    <div class="row">
      <div class="col mb-3">
        Imsak<br />
        {{ $prayerToday['imsak'] ?? '' }}
      </div>
      <div class="col mb-3">
        Subuh<br />
        {{ $prayerToday['subuh'] ?? '' }}
      </div>
      <div class="col mb-3">
        Dzuhur<br />
        {{ $prayerToday['dzhuhur'] ?? '' }}
      </div>
    </div>
    <div class="row">
      <div class="col mb-3">
        Ashar<br />
        {{ $prayerToday['ashar'] ?? '' }}
      </div>
      <div class="col mb-3">
        Maghrib<br />
        {{ $prayerToday['maghrib'] ?? '' }}
      </div>
      <div class="col mb-3">
        Isya<br />
        {{ $prayerToday['isya'] ?? '' }}
      </div>
    </div>
  </div>

  <h2 class="mb-4">Jadwal Solat Bulan Ini ({{ $months[$month] ?? $month }} {{ $year }})</h2>

  <form method="GET" action="{{ route('jadwal-solat.index') }}">
    <div class="row mb-4">
      <div class="col-md-2">
        <select name="month" class="form-control">
          @foreach ($months as $m => $name)
            <option value="{{ $m }}" @selected($m === $month)>{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="year" class="form-control">
          @foreach ($years as $y)
            <option value="{{ $y }}" @selected((string) $y === (string) $year)>{{ $y }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary" style="background:#0088cc;border-color:#0088cc;">Tampilkan</button>
      </div>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-responsive">
      <thead>
        <tr>
          <th style="text-align: center;">Hari</th>
          <th style="text-align: center;">Tanggal</th>
          <th style="text-align: center;">Imsak</th>
          <th style="text-align: center;">Subuh</th>
          <th style="text-align: center;">Dzuhur</th>
          <th style="text-align: center;">Ashar</th>
          <th style="text-align: center;">Maghrib</th>
          <th style="text-align: center;">Isya</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($prayerTimes as $prayer)
          <tr>
            <td style="text-align: center;">{{ $prayer['day'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['date'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['imsak'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['subuh'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['dzhuhur'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['ashar'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['maghrib'] ?? '' }}</td>
            <td style="text-align: center;">{{ $prayer['isya'] ?? '' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
