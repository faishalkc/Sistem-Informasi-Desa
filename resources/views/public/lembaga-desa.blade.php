@extends('layouts.public', [
    'title' => 'Lembaga Desa',
    'currentStyle' => '/custom/lembaga-desa.css',
])

@section('content')
<div class="container mt-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/lembaga-desa">Lembaga Desa</a></li>
    </ol>
  </nav>
  <h2 class="mb-4">Lembaga Desa</h2>

  <div class="custom-card mb-5" style="padding-bottom: 0px;">
    <div class="row">
      <div class="table-responsive mb-3" style="border-top: none !important">
        <table class="table text-left" style="margin-bottom: 0px;">
          <tbody>
            <tr>
              <td class="title">Nama Lembaga </td>
              <td class="title">Alamat Kantor</td>
              <td class="title"></td>
            </tr>
            @foreach ($lembagaItems as $row)
              <tr>
                <td>
                  <div><strong>{{ $row->kantor }}</strong></div>
                  <div class="type">{{ $row->singkatan }}</div>
                </td>
                <td>{{ $row->alamat }}</td>
                <td>
                  @if (!empty($row->logo))
                    <img src="{{ $row->logo }}" alt="{{ $row->singkatan ?: $row->kantor }}">
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
