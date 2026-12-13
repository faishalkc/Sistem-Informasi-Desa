@extends('layouts.public', ['currentStyle' => '/custom/index.css'])

@section('content')
<!-- Slider -->
<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    @foreach ($carouselPosts as $idx => $item)
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="{{ $idx }}"
        @if ($idx === 0) class="active" aria-current="true" @endif
        aria-label="Slide {{ $idx + 1 }}"></button>
    @endforeach
  </div>
  <div class="carousel-inner">
    @forelse ($carouselPosts as $idx => $item)
      <div class="carousel-item{{ $idx === 0 ? ' active' : '' }}">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div>
        <img src="{{ $item->thumbnail_url }}" class="d-block w-100" style="max-height: 400px; height: 500px;" alt="{{ $item->title }}">
        <div class="carousel-caption d-md-block">
          <h5><a href="{{ route('post.query', ['id' => $item->id]) }}" style="color:#fff;text-decoration:none;">{{ $item->title }}</a></h5>
          <p>{{ $item->excerpt(50) }}</p>
        </div>
      </div>
    @empty
      <div class="carousel-item active">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div>
        <div class="d-block w-100 bg-secondary" style="max-height: 400px; height: 400px;"></div>
        <div class="carousel-caption d-md-block">
          <h5>Desa Punggur Kecil</h5>
          <p>Selamat datang di portal resmi Desa Punggur Kecil.</p>
        </div>
      </div>
    @endforelse
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Fitur Utama (Desktop) -->
<div class="row justify-content-center mt-5" style="max-width:100%; margin-right:0px; margin-left:0px;">
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/services.svg" style="height: 100px; width: auto;" class="card-img-top" alt="Layanan Masyarakat">
    <div class="card-body">
      <h5 class="card-title">Layanan Masyarakat</h5>
      <p class="card-text">Layanan masyarakat adalah upaya bersama untuk memenuhi kebutuhan dan meningkatkan kesejahteraan warga melalui berbagai program.</p>
      <a href="/berita-desa?category=Layanan+Masyarakat" class="btn" style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset186.svg" style="height: 100px; width: auto;" class="card-img-top" alt="Potensi Desa">
    <div class="card-body">
      <h5 class="card-title">Potensi Desa</h5>
      <p class="card-text">Potensi desa adalah aset dan sumber daya lokal yang dapat dikembangkan untuk meningkatkan kesejahteraan masyarakat desa.</p>
      <a href="/berita-desa?category=Potensi+Desa" class="btn" style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset187.svg" style="height: 100px; width: auto;" class="card-img-top" alt="Pembangunan Desa">
    <div class="card-body">
      <h5 class="card-title">Pembangunan Desa</h5>
      <p class="card-text">Pembangunan desa adalah proses peningkatan infrastruktur, ekonomi, dan kualitas hidup masyarakat desa melalui berbagai program.</p>
      <a href="/berita-desa?category=Pembangunan+Desa" class="btn" style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset192.svg" style="height: 100px; width: auto;" class="card-img-top" alt="Keuangan Desa">
    <div class="card-body">
      <h5 class="card-title">Keuangan Desa</h5>
      <p class="card-text">Keuangan desa adalah pengelolaan dana dan sumber daya keuangan untuk mendukung pembangunan dan kesejahteraan desa.</p>
      <a href="/berita-desa?category=Keuangan+Desa" class="btn" style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
</div>

<!-- Bagian Tengah -->
<div class="main-middle">
  <!-- Berita -->
  <div class="left-part">
    <div class="title-container">
      <div class="title">
        <a href="/berita-desa">
          Berita <strong>Terkini</strong> &gt;
        </a>
      </div>
    </div>
    <div class="content-news">
      <div class="news-container">
        @foreach ($latestNews as $row)
          <div class="news">
            <div class="news-pic">
              <img class="news-picture" src="{{ $row->thumbnail_url }}" alt="{{ $row->title }}">
              <div class="date-overlay">{{ $row->time }}</div>
            </div>
            <div class="news-description">
              <div class="news-title">
                <a href="{{ route('post.query', ['id' => $row->id]) }}">{{ $row->title }}</a>
              </div>
              <div class="news-inside">
                {{ $row->excerpt(170) }}<span class="continue">… Selengkapnya &gt;</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="right-part">
    <!-- Pengumuman -->
    <div class="top-part">
      <div class="title-container">
        <div class="title">
          <a href="/berita-desa?category=Pengumuman">Pengumuman &gt;</a>
        </div>
      </div>
      <div class="content-announcement">
        <div class="announcement-container">
          @foreach ($pengumuman as $item)
            <div class="announcement">
              <a href="{{ route('post.query', ['id' => $item->id]) }}">{{ $item->title }}</a>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Agenda Kegiatan -->
    <div class="bottom-part">
      <div class="title-container">
        <div class="title">
          <a href="/berita-desa?category=Agenda+Kegiatan">
            Agenda <strong>Kegiatan</strong> &gt;
          </a>
        </div>
      </div>
      <div class="content-agenda-kegiatan">
        <div class="agenda-kegiatan-container">
          @foreach ($agendaKegiatan as $item)
            <div class="agenda-kegiatan">
              <div class="date">{{ $item->time }}</div>
              <div class="description">
                <div class="agenda-title">
                  <a href="{{ route('post.query', ['id' => $item->id]) }}">{{ $item->title }}</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Statistik Pengunjung -->
    <div class="bottom-part2">
      <div class="title-container mb-0">
        <div class="title">
          <a href="#">
            Statistik <strong>Pengunjung</strong> &gt;
          </a>
        </div>
      </div>
      <div class="content-statistik-pengunjung">
        <div class="statistik-pengunjung-container">
          <div class="table-responsive">
            <table class="table">
              <tbody>
                <tr class="table-light">
                  <td class="text-start">Hari ini</td>
                  <td>:</td>
                  <td class="text-end" id="visitsToday"></td>
                </tr>
                <tr class="table-secondary">
                  <td class="text-start">Kemarin</td>
                  <td>:</td>
                  <td class="text-end" id="visitsYesterday"></td>
                </tr>
                <tr class="table-light">
                  <td class="text-start">Total Pengunjung</td>
                  <td>:</td>
                  <td class="text-end" id="totalVisits"></td>
                </tr>
                <tr class="table-secondary">
                  <td class="text-start">IP Address</td>
                  <td>:</td>
                  <td class="text-end" id="ipAddress"></td>
                </tr>
                <tr class="table-light">
                  <td class="text-start">Provider</td>
                  <td>:</td>
                  <td class="text-end" id="provider"></td>
                </tr>
                <tr class="table-secondary">
                  <td class="text-start">Lokasi</td>
                  <td>:</td>
                  <td class="text-end" id="lokasi"></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="main-bottom mb-5">
  <div class="left-part">
    <!-- Galeri Foto dan Video -->
    <div class="title-container">
      <div class="title">
        <a href="/galeri">
          Galeri <strong>Foto dan Video</strong> &gt;
        </a>
      </div>
    </div>
    <div class="galery-container">
      @foreach ($galeriItems as $galeryItem)
        <div class="galery">
          <img class="galery-show" src="{{ $galeryItem->public_url }}" alt="{{ $galeryItem->name }}">
          <div class="galery-description">{{ $galeryItem->name }}</div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Perangkat Desa -->
  <div class="right-part">
    <div class="title-container">
      <div class="title">
        <a href="/perangkat-desa">
          Perangkat <strong>Desa</strong> &gt;
        </a>
      </div>
    </div>
    <div style="flex:1; display:flex; justify-content: center; align-items: center; text-align: center;">
      <div id="pegawai-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner" style="width: 250px;">
          @forelse ($perangkatItems as $idx => $pegawai)
            <div class="carousel-item{{ $idx === 0 ? ' active' : '' }} c-item" style="height: 375px;">
              <div class="pegawai-picture-container" style="position: relative; width: 250px">
                <img src="{{ $pegawai->public_url }}" style="width: 250px !important; height: 370px !important;" alt="{{ $pegawai->name }}">
                <div class="overlay-pegawai" style="background-color: rgb(0, 136, 204); position: absolute; bottom:0; left:0; right:0; color:white; opacity: 0.7; display: flex; flex-direction: column; padding: 2px 5px;">
                  <div><strong>{{ $pegawai->name }}</strong></div>
                  <div>{{ $pegawai->jabatan }}</div>
                </div>
              </div>
            </div>
          @empty
            <div class="carousel-item active c-item" style="height: 375px;">
              <div class="pegawai-picture-container" style="position: relative; width: 250px; height: 370px; background: #eee; display:flex; align-items:center; justify-content:center;">
                <span>Belum ada data perangkat</span>
              </div>
            </div>
          @endforelse
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#pegawai-carousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: gray;"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#pegawai-carousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: gray;"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </div>
</div>

<div class="gender-part">
  <div class="gender-title">
    <strong>
      <a href="/data-penduduk">
        Data Penduduk &gt;
      </a>
    </strong>
  </div>
  <div class="gender-container">
    <div class="each-gender-container">
      <i class="fa fa-male" aria-hidden="true"></i>
      <div><strong>{{ $populationStats['total_laki_laki'] }}</strong></div>
      <div class="gender">LAKI-LAKI</div>
    </div>
    <div class="each-gender-container">
      <i class="fa fa-female" aria-hidden="true"></i>
      <div><strong>{{ $populationStats['total_perempuan'] }}</strong></div>
      <div class="gender">PEREMPUAN</div>
    </div>
    <div class="each-gender-container">
      <i class="fa fa-users" aria-hidden="true"></i>
      <div><strong>{{ $populationStats['total_penduduk'] }}</strong></div>
      <div class="gender">TOTAL</div>
    </div>
  </div>
</div>
@endsection
