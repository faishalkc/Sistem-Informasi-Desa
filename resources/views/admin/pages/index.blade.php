@extends('layouts.admin', ['title' => 'Daftar Halaman'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Daftar Halaman</div>
  <div class="panel-body">
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary" style="margin-bottom:15px;">Buat Halaman</a>
    <a href="{{ route('admin.pages.create-mudah') }}" class="btn btn-primary" style="background-color: #555555; color: #ffffff; border-color: #555555; margin-bottom: 15px;">Buat Halaman (Mudah)</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:50px;">Judul</th>
          <th style="max-width:50px;">Aksi</th>
        </tr>
        @foreach ($pages as $row)
          <tr>
            <td style="max-width:50px;">{{ $row->title !== null && $row->title !== '' ? $row->title : '(kosong)' }}</td>
            <td style="max-width:50px;">
              <a href="{{ route('admin.pages.edit-mudah', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-info">Ubah (Mudah)</a>
              <a href="{{ route('admin.pages.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              @if (! $row->isProtected())
                <form method="POST" action="{{ route('admin.pages.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                  @csrf
                  @method('DELETE')
                  <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus</button>
                </form>
              @endif
              <a href="{{ route('page.query', ['id' => $row->id]) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-warning">Lihat</a>
            </td>
          </tr>
        @endforeach
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $pages])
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
