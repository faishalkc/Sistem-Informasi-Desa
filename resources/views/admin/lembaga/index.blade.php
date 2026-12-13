@extends('layouts.admin', ['title' => 'Daftar Lembaga'])

@section('content')
<div class="panel panel-success">
  <div class="panel-heading">Daftar Lembaga</div>
  <div class="panel-body">
    <a href="{{ route('admin.lembaga.create') }}" class="btn btn-primary" style="margin-bottom:15px;">Tambahkan Lembaga</a>
    <a href="{{ route('lembaga.index') }}" class="btn btn-warning" style="margin-bottom:15px;">Lihat Lembaga di Situs</a>
    <div class="table-responsive">
      <table class="table table-bordered">
        <tr>
          <th style="max-width:50px;">Kantor</th>
          <th style="max-width:50px;">Alamat</th>
          <th style="max-width:30px;">Aksi</th>
        </tr>
        @foreach ($lembagaItems as $row)
          <tr>
            <td style="max-width:50px;">
              @if ($row->kantor === null || $row->kantor === '')
                (kosong)
              @else
                {{ $row->kantor }}
                @if ($row->singkatan !== null && $row->singkatan !== '')
                  ({{ $row->singkatan }})
                @endif
              @endif
            </td>
            <td style="max-width:50px;">
              {{ $row->alamat !== null && $row->alamat !== '' ? $row->alamat : '(kosong)' }}
            </td>
            <td style="max-width:30px;">
              <a href="{{ route('admin.lembaga.edit', $row) }}" style="margin-right:5px;margin-bottom:5px;" class="btn btn-success">Ubah</a>
              <form method="POST" action="{{ route('admin.lembaga.destroy', $row) }}" style="display:inline;" onsubmit="return ConfirmDelete();">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-right:5px;margin-bottom:5px;" class="btn btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $lembagaItems])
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
