<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="description" content="Webpage description goes here" />
  <meta charset="utf-8">
  <title>{{ isset($title) && $title !== '' ? $title . ' - Desa Punggur Kecil' : 'Desa Punggur Kecil' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="">
  <link rel="icon" href="/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="/custom/style.css">
  <link href="/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/dist/js/bootstrap.bundle.min.js"></script>
  <link href="/fontawesome/css/all.min.css" rel="stylesheet">
  <script src="/admin-assets/js/chart.js"></script>
  @isset($currentStyle)
    <link href="{{ $currentStyle }}" rel="stylesheet">
  @endisset
  @stack('styles')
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
              <a class="dropdown-item" href="/wilayah-lokasi">Wilayah &amp; Lokasi</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="transparansiDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Transparansi
            </a>
            <div class="dropdown-menu" aria-labelledby="transparansiDropdown">
              <a class="dropdown-item" href="/berita-desa?category=APBDesa">APBDesa</a>
              <a class="dropdown-item" href="/berita-desa?category=Perencanaan+Pembangunan">Perencanaan Pembangunan</a>
              <a class="dropdown-item" href="/berita-desa?category=Pembangunan+Desa">Pembangunan Desa</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="pemerintahanDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Pemerintahan
            </a>
            <div class="dropdown-menu" aria-labelledby="pemerintahanDropdown">
              <a class="dropdown-item" href="/perangkat-desa">Perangkat Desa</a>
              <a class="dropdown-item" href="/lembaga-desa">Lembaga Desa</a>
              <a class="dropdown-item" href="/bpd">Anggota BPD</a>
              <a class="dropdown-item" href="/linmas">Anggota LINMAS</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="informasiPublikDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Informasi Publik
            </a>
            <div class="dropdown-menu" aria-labelledby="informasiPublikDropdown">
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

  @yield('content')

  <!-- Footer -->
  <footer class="bg-primary text-white py-4" style="background-color: #0088cc !important;">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <h5><a href="/page?id=1" style="text-decoration: none;color:white">Tentang Kami &gt;</a></h5>
          <p>Desa yang memiliki karakteristik yang mirip dengan kebanyakan desa di daerah pedesaan Indonesia, dengan mayoritas penduduknya bermata pencaharian sebagai petani dan peternak. Desa ini juga memiliki potensi sumber daya alam yang dapat dikembangkan serta kehidupan masyarakat yang didukung oleh keberagaman budaya dan tradisi lokal.</p>
        </div>
        <div class="col-md-4">
          <h5><a href="/wilayah-lokasi" style="text-decoration: none;color:white">Wilayah Desa &gt;</a></h5>
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63836.9671162621!2d109.27409295!3d-0.11384194999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d5c85273caac1%3A0xa64431c7bcceff75!2sPunggur%20Kecil%2C%20Kec.%20Sungai%20Kakap%2C%20Kabupaten%20Kubu%20Raya%2C%20Kalimantan%20Barat!5e0!3m2!1sid!2sid!4v1719601648442!5m2!1sid!2sid" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-md-4">
          <h5><a href="/wilayah-lokasi" style="text-decoration: none;color:white">Lokasi Desa &gt;</a></h5>
          <p>
            Jalan Pelita 3, RT 034, RW 011<br />
            Kecamatan Sungai Kakap, Kabupaten Kubu Raya, Provinsi Kalimantan Barat<br />
            Kode Pos 78381<br /><br />
            <i class="fas fa-envelope"></i> Email: pemdespunggurkecil@gmail.com<br />
            <i class="fas fa-phone-alt"></i> Phone: 0812-5580-1381
          </p>
          <div>
            <button class="medsos-button">
              <a href="https://www.facebook.com/desapunggurkecil/"><i class="fab fa-facebook" aria-hidden="true"></i></a>
            </button>
            <button class="medsos-button">
              <a href="https://www.youtube.com/"><i class="fab fa-youtube" aria-hidden="true"></i></a>
            </button>
            <button class="medsos-button">
              <a href="https://instagram.com"><i class="fab fa-instagram" aria-hidden="true"></i></a>
            </button>
            <button class="medsos-button">
              <a href="https://api.whatsapp.com/send/?phone=6281255801381&text&type=phone_number&app_absent=0"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
            </button>
          </div>
        </div>
      </div>
      <div class="text-center mt-3">
        <p>&copy; <span id="currentYear"></span> Desa Punggur Kecil. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    document.getElementById('currentYear').textContent = new Date().getFullYear();

    if (document.getElementById('visitsToday')) {
      fetch('/visitor-counter')
        .then(response => response.json())
        .then(data => {
          document.getElementById('visitsToday').textContent = data.today;
          document.getElementById('visitsYesterday').textContent = data.yesterday;
          document.getElementById('totalVisits').textContent = data.total;
        })
        .catch(error => console.error('Error fetching visitor data:', error));
    }

    if (document.getElementById('ipAddress')) {
      fetch('https://ipinfo.io/json')
        .then(response => response.json())
        .then(data => {
          document.getElementById('provider').textContent = data.org || 'Tidak diketahui';
          document.getElementById('ipAddress').textContent = data.ip || 'Tidak diketahui';
          document.getElementById('lokasi').textContent = `${data.city || 'Unknown City'}, ${data.region || 'Unknown Region'}, ${data.country || 'Unknown Country'}`;
        })
        .catch(error => {
          console.error('Error fetching IP info:', error);
        });
    }
  </script>

  @stack('scripts')
</body>
</html>
