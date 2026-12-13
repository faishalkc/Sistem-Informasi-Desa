@extends('layouts.public', [
    'title' => 'Download',
    'currentStyle' => '/custom/download.css',
])

@section('content')
<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Download</li>
    </ol>
    <h2 class="mb-4">Download</h2>
  </nav>
  <div class="row mb-4">
    <div class="col-md-12">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama File</th>
            <th>Nama Asli</th>
            <th>Link Download</th>
          </tr>
        </thead>
        <tbody>
          @php $no = ($downloads->currentPage() - 1) * $downloads->perPage() + 1; @endphp
          @foreach ($downloads as $row)
            <tr>
              <td>{{ $no++ }}</td>
              <td>{{ $row->name }}</td>
              <td>{{ $row->file_name }}</td>
              <td><a href="{{ route('download.file', $row) }}" target="_blank">Download</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <nav aria-label="Page navigation" class="d-flex justify-content-center">
    @include('public.partials.pagination', ['paginator' => $downloads])
  </nav>
</div>
@endsection
