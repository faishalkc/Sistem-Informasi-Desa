@extends('layouts.admin', ['title' => 'Kelola Akun'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Kelola Akun</div>
  <div class="panel-body">
    <a href="{{ route('admin.akun.create') }}" class="btn btn-primary" style="margin-bottom:15px;">Tambah Akun</a>

    <table class="table table-bordered">
      <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Aksi</th>
      </tr>
      @foreach ($accounts as $row)
        <tr>
          <td>{{ $row->name }}</td>
          <td>{{ $row->username }}</td>
          <td>
            @if ((int) $row->id !== (int) auth()->id())
              <form method="POST" action="{{ route('admin.akun.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus Akun</button>
              </form>
            @else
              <a style="margin-right:5px;" class="btn btn-info">Sedang Login</a>
            @endif
          </td>
        </tr>
      @endforeach
    </table>

    @include('admin.partials.pagination', ['paginator' => $accounts])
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
