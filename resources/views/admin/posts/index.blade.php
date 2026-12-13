@extends('layouts.admin', ['title' => 'Daftar Postingan'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Daftar Postingan</div>
  <div class="panel-body">
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary" style="margin-bottom: 15px;">Buat Postingan</a>
    <a href="{{ route('admin.posts.create-mudah') }}" class="btn btn-primary" style="background-color: #555555; color: #ffffff; border-color: #555555; margin-bottom: 15px;">Buat Postingan (Mudah)</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:50px;">Judul</th>
          <th style="max-width:35px;">Kategori</th>
          <th style="max-width:35px;">Waktu</th>
          <th style="max-width:50px;">Aksi</th>
        </tr>
        @foreach ($posts as $row)
          <tr>
            <td style="max-width:50px;">{{ $row->title !== null && $row->title !== '' ? $row->title : '(kosong)' }}</td>
            <td style="max-width:35px;">{{ $row->category !== null && $row->category !== '' ? $row->category : '(kosong)' }}</td>
            <td style="max-width:35px;">{{ $row->time }}</td>
            <td style="max-width:50px;">
              <a href="{{ route('admin.posts.edit-mudah', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-info">Ubah (Mudah)</a>
              <a href="{{ route('admin.posts.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              <form method="POST" action="{{ route('admin.posts.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus</button>
              </form>
              <a href="{{ route('post.query', ['id' => $row->id]) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-warning">Lihat</a>
            </td>
          </tr>
        @endforeach
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $posts])
  </div>
</div>
@endsection

@push('styles')
<style>
@media (max-width: 600px) {
  tr th:nth-of-type(2), tr td:nth-of-type(2) {
    display: none !important;
  }
  tr th:nth-of-type(3), tr td:nth-of-type(3) {
    display: none !important;
  }
}
</style>
@endpush

@push('scripts')
<script>
  function ConfirmDelete() {
    return confirm("Ingin menghapus ini?");
  }
</script>
@endpush
