@extends('layouts.admin', ['title' => $pageTitle])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">{{ $pageTitle }}</div>
  <div class="panel-body">
    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary" style="margin-bottom:15px;">{{ $addLabel }}</a>
    <a href="{{ route($publicRoute) }}" class="btn btn-warning" style="margin-bottom:15px;">{{ $publicLabel }}</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:15px;">Foto</th>
          <th style="max-width:50px;">{{ $nameColumnLabel }}</th>
          <th style="max-width:30px;">Aksi</th>
        </tr>
        @foreach ($items as $row)
          <tr>
            <td style="max-width:15px;">
              <img src="{{ $row->public_url }}" style="max-width:100%; max-height:auto; height:auto" alt="{{ $row->name }}">
            </td>
            <td style="max-width:50px;font-size:18px;">
              {{ $row->name }}
              <br />
              {{ $row->jabatan }}
            </td>
            <td style="max-width:30px;">
              <a href="{{ route($routePrefix . '.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              <form method="POST" action="{{ route($routePrefix . '.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus</button>
              </form>
              <a href="{{ $row->public_url }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-warning">Lihat</a>
            </td>
          </tr>
        @endforeach
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $items])
  </div>
</div>
@endsection

@push('scripts')
<script>
  function ConfirmDelete() {
    return confirm("Ingin menghapus ini?");
  }
</script>
@endpush
