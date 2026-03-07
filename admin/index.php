<?php include "session.php"?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title>Admin - Desa Punggur Kecil</title>
  <link href='favicon.ico' rel='icon' type='image/x-icon' />

  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/sticky-footer.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">

  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
      <script src="js/html5shiv.min.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
</head>

<body>
  <!-- Menu Navbar -->
  <nav class="navbar navbar-inverse navbar-static-top">
    <div class="container-fluid">
      <!-- Brand and toggle get grouped for better mobile display -->
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
          data-target="#bs-example-navbar-collapse-1" aria-expanded="false" style="">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <as href="index.php?halaman=home"><img src="logo.png"
            style="max-height:35px;margin-top:15px;margin-left:15px"></a>
      </div>
      <!-- Collect the nav links, forms, and other content for toggling -->
      <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
              aria-expanded="false" style="text-align: right;">Selamat Datang<br />
              <?php echo $_SESSION["name"] ?> <span class="caret"></span>
            </a>
            <ul class="dropdown-menu">
              <li><a href="index.php?halaman=akun">Kelola Akun</a></li>
              <li><a href="index.php?halaman=logout">Log Out</a></li>
            </ul>
          </li>
        </ul>
      </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
  </nav>

  <!-- Menu Sidebar -->
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3">
        <div class="panel panel-success">
          <div class="panel-heading">
            Menu
          </div>
          <div class="list-group">
            <a href="index.php?halaman=home" class="list-group-item">Dasbor</a>
            <a href="index.php?halaman=post" class="list-group-item">Postingan</a>
            <a href="index.php?halaman=page" class="list-group-item">Halaman</a>
            <a href="index.php?halaman=galeri" class="list-group-item">Galeri</a>
            <a href="index.php?halaman=download" class="list-group-item">Daftar Download</a>
            <a href="index.php?halaman=data_penduduk" class="list-group-item">Data Penduduk</a>
            <a href="index.php?halaman=lembaga" class="list-group-item">Daftar Lembaga</a>
            <a href="index.php?halaman=perangkat" class="list-group-item">Perangkat Desa</a>
            <a href="index.php?halaman=bpd" class="list-group-item">Anggota BPD</a>
            <a href="index.php?halaman=linmas" class="list-group-item">Anggota LINMAS</a>
          </div>
        </div>
        <div class="panel panel-info">
          <div class="panel-heading">
            Setting
          </div>
          <div class="list-group">
            <a href="/" class="list-group-item">Kunjungi Situs</a>
            <a href="index.php?halaman=akun" class="list-group-item">Kelola Akun</a>
            <a href="index.php?halaman=logout" class="list-group-item">Log Out</a>
          </div>
        </div>
      </div>
      <div class="col-md-9">
        <!-- Start of Body -->
        <?php include "konten.php"?>
        <!-- End of Body -->
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="container">
      <p class="text-muted" style="text-align:right;">
        Copyright © <span id="currentYear"></span> | Created by 
        <a href="https://siskom.untan.ac.id/">Siskom UNTAN</a>
      </p>
    </div>
  </footer>

  <script>
    document.getElementById('currentYear').textContent = new Date().getFullYear();
  </script>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="js/jquery.min.js"></script>
  <!-- Include all compiled plugins (below), or include individual files as needed -->
  <script src="js/bootstrap.min.js"></script>
</body>

</html>