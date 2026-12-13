@extends('layouts.admin', ['title' => 'Daftar Foto'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Daftar Foto</div>
  <div class="panel-body">
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary" style="margin-bottom:15px;">Tambah Foto</a>
    <a href="{{ route('galeri.index') }}" class="btn btn-warning" style="margin-bottom:15px;">Lihat Galeri di Situs</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:30px;">Foto</th>
          <th style="max-width:50px;">Nama</th>
          <th style="max-width:30px;">Aksi</th>
        </tr>
        @foreach ($items as $row)
          <tr>
            <td style="max-width:30px;">
              <img src="{{ $row->public_url }}" style="max-width:100%; max-height:auto; height:auto" alt="{{ $row->name }}">
            </td>
            <td style="max-width:50px;font-size:18px;">
              {{ $row->name }}
            </td>
            <td style="max-width:30px;">
              <a href="{{ route('admin.galeri.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              <form method="POST" action="{{ route('admin.galeri.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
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
