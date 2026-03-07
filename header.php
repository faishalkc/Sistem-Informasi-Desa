<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="description" content="Webpage description goes here" />
  <meta charset="utf-8">
  <title>
    <?php echo isset($title) ? $title . ' - Desa Punggur Kecil' : 'Desa Punggur Kecil'; ?>
  </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="">
  <link rel="stylesheet" href="/custom/style.css">
  <link href="/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/dist/js/bootstrap.bundle.min.js"></script>
  <link href="/fontawesome/css/all.min.css" rel="stylesheet">
  <script src="/admin/js/chart.js"></script>
  <?php
    echo isset($current_style) ? '<link href="' . $current_style . '" rel="stylesheet">' : '';
  ?>
</head>

<body>

  <!-- Header 1 -->
  <nav class="navbar bg-primary navbar-expand-lg" data-bs-theme="dark" style="background-color: #0088cc !important;">
    <div class="container-fluid" style="margin-left:1vw">
      <button class="navbar-toggler" type="button" style="border:0;">
        <span class="navbar-text">
          <a class="nav-link active" style="font-size:14px;">
            <div style="display: inline;"><i class="fas fa-phone-alt"></i>0812-5580-1381</div>
            <div style="display: inline;"><i class="fas fa-envelope"></i>pemdespunggurkecil@gmail.com</div>
          </a>
        </span>
      </button>
      <div class="collapse navbar-collapse" style="font-size:14px;">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active"><i class="fas fa-phone-alt"></i>0812-5580-1381</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active"><i class="fas fa-envelope"></i>pemdespunggurkecil@gmail.com</a>
          </li>
        </ul>
        <span class="navbar-text">
          <a class="nav-link active">
            <i class="fas fa-globe"></i>Kabupaten Kubu Raya
          </a>
        </span>
      </div>
    </div>
  </nav>

  <!-- Header 2 -->
  <nav class="navbar sticky-top navbar-expand-lg bg-body-tertiary" style="height: 100px; top: -1px;">
    <div class="container-fluid bg-body-tertiary">
      <a class="navbar-brand" href="/">
        <div style="font-weight: 700; display: flex; align-items: center;">
          <img src="/logo.png" alt="Logo" style="height: 50px; width: auto; margin-right: 8px; margin-left: 1vw;"
            class="d-inline-block align-text-top">
          Desa Punggur Kecil
        </div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="profilDesaDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Profil Desa
            </a>
            <div class="dropdown-menu" aria-labelledby="profilDesaDropdown">
              <a class="dropdown-item" href="/page?id=1">Tentang Kami</a>
              <a class="dropdown-item" href="/page?id=2">Visi dan Misi</a>
              <a class="dropdown-item" href="/page?id=3">Sejarah</a>
              <a class="dropdown-item" href="/page?id=4">Geografis</a>
              <a class="dropdown-item" href="/page?id=5">Demografi</a>
              <a class="dropdown-item" href="/wilayah-lokasi">Wilayah & Lokasi</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="profilDesaDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Transparansi
            </a>
            <div class="dropdown-menu" aria-labelledby="profilDesaDropdown">
              <a class="dropdown-item" href="/berita-desa?category=APBDesa">APBDesa</a>
              <a class="dropdown-item" href="/berita-desa?category=Perencanaan+Pembangunan">Perencanaan Pembangunan</a>
              <a class="dropdown-item" href="/berita-desa?category=Pembangunan+Desa">Pembangunan Desa</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="profilDesaDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Pemerintahan
            </a>
            <div class="dropdown-menu" aria-labelledby="profilDesaDropdown">
              <a class="dropdown-item" href="/perangkat-desa">Perangkat Desa</a>
              <a class="dropdown-item" href="/lembaga-desa">Lembaga Desa</a>
              <a class="dropdown-item" href="/bpd">Anggota BPD</a>
              <a class="dropdown-item" href="/linmas">Anggota LINMAS</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="profilDesaDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Informasi Publik
            </a>
            <div class="dropdown-menu" aria-labelledby="profilDesaDropdown">
              <a class="dropdown-item" href="/berita-desa">Berita Desa</a>
              <a class="dropdown-item" href="/berita-desa?category=Pengumuman">Pengumuman</a>
              <a class="dropdown-item" href="/berita-desa?category=Agenda+Kegiatan">Agenda Kegiatan</a>
              <a class="dropdown-item" href="/galeri">Galeri</a>
              <a class="dropdown-item" href="/download">Download</a>
              <a class="dropdown-item" href="/jadwal-solat">Jadwal Solat</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/berita-desa?category=Potensi+Desa">Potensi Desa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/berita-desa?category=Produk+Desa">Produk Desa</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>