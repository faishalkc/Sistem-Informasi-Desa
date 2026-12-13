<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ isset($title) && $title !== '' ? $title . ' - Admin Desa Punggur Kecil' : 'Admin - Desa Punggur Kecil' }}</title>
  <link href="/admin-assets/favicon.ico" rel="icon" type="image/x-icon" />

  <!-- Bootstrap -->
  <link href="/admin-assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="/admin-assets/css/sticky-footer.css" rel="stylesheet">
  <link href="/admin-assets/style.css" rel="stylesheet">
  @stack('styles')
</head>

<body>
  <!-- Menu Navbar -->
  <nav class="navbar navbar-inverse navbar-static-top">
    <div class="container-fluid">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
          data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a href="{{ route('admin.dashboard') }}"><img src="/admin-assets/logo.png"
            style="max-height:35px;margin-top:15px;margin-left:15px" alt="Logo"></a>
      </div>
      <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
              aria-expanded="false" style="text-align: right;">Selamat Datang<br />
              {{ auth()->user()->name ?? auth()->user()->username }} <span class="caret"></span>
            </a>
            <ul class="dropdown-menu">
              <li><a href="{{ route('admin.akun.index') }}">Kelola Akun</a></li>
              <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">Log Out</a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <form id="admin-logout-form" method="POST" action="{{ route('admin.logout') }}" style="display: none;">
    @csrf
  </form>

  <!-- Menu Sidebar -->
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3">
        <div class="panel panel-success">
          <div class="panel-heading">
            Menu
          </div>
          <div class="list-group">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item">Dasbor</a>
            <a href="{{ route('admin.posts.index') }}" class="list-group-item">Postingan</a>
            <a href="{{ route('admin.pages.index') }}" class="list-group-item">Halaman</a>
            <a href="{{ route('admin.galeri.index') }}" class="list-group-item">Galeri</a>
            <a href="{{ route('admin.download.index') }}" class="list-group-item">Daftar Download</a>
            <a href="{{ route('admin.penduduk.index') }}" class="list-group-item">Data Penduduk</a>
            <a href="{{ route('admin.lembaga.index') }}" class="list-group-item">Daftar Lembaga</a>
            <a href="{{ route('admin.perangkat.index') }}" class="list-group-item">Perangkat Desa</a>
            <a href="{{ route('admin.bpd.index') }}" class="list-group-item">Anggota BPD</a>
            <a href="{{ route('admin.linmas.index') }}" class="list-group-item">Anggota LINMAS</a>
          </div>
        </div>
        <div class="panel panel-info">
          <div class="panel-heading">
            Setting
          </div>
          <div class="list-group">
            <a href="{{ route('home') }}" class="list-group-item">Kunjungi Situs</a>
            <a href="{{ route('admin.akun.index') }}" class="list-group-item">Kelola Akun</a>
            <a href="#" class="list-group-item" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">Log Out</a>
          </div>
        </div>
      </div>

      <div class="col-md-9">
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul style="margin-bottom: 0; padding-left: 18px;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="container">
      <p class="text-muted" style="text-align:right;">
        Copyright &copy; <span id="currentYear"></span> | Created by
        <a href="https://siskom.untan.ac.id/">Siskom UNTAN</a>
      </p>
    </div>
  </footer>

  <script>
    document.getElementById('currentYear').textContent = new Date().getFullYear();
  </script>

  <script src="/admin-assets/js/jquery.min.js"></script>
  <script src="/admin-assets/js/bootstrap.min.js"></script>
  @stack('scripts')
</body>

</html>
