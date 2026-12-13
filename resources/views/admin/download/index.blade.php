@extends('layouts.admin', ['title' => 'Daftar Download'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Daftar Download</div>
  <div class="panel-body">
    <a href="{{ route('admin.download.create') }}" class="btn btn-primary" style="margin-bottom:15px;">Tambah File</a>
    <a href="{{ route('download.index') }}" class="btn btn-warning" style="margin-bottom:15px;">Lihat Daftar Download di Situs</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:30px;">File</th>
          <th style="max-width:50px;">Nama</th>
          <th style="max-width:30px;">Aksi</th>
        </tr>
        @foreach ($items as $row)
          <tr>
            <td style="max-width:30px;font-size:18px;">
              {{ $row->file_name }}
            </td>
            <td style="max-width:50px;font-size:18px;">
              {{ $row->name }}
            </td>
            <td style="max-width:30px;">
              <a href="{{ route('admin.download.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              <form method="POST" action="{{ route('admin.download.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus</button>
              </form>
              <a href="{{ route('download.file', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-warning">Download</a>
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
