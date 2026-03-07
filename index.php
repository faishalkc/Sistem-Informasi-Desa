<?php include "admin/koneksi.php"?>
<?php
  $current_style='/custom/index.css';
  include 'header.php';
?>

<!-- Slider -->
<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <?php
      $counter = mysqli_query($koneksi, "SELECT id FROM post ORDER BY id DESC LIMIT 3;");
      $start = mysqli_fetch_array($counter);
      echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>';

      $numc = 0;
      $numd = 1;
      while ($end = mysqli_fetch_array($counter)) {
        echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="', ++$numc,'" aria-label="Slide ', ++$numd,'"></button>';
      }
    ?>
  </div>
  <div class="carousel-inner">
    <?php
      $carousel = mysqli_query($koneksi, "SELECT id, title, left(regexp_replace(regexp_replace(content, '<[^>]*>', ''), '[ ]+', ' '), 50) as content, image, CASE WHEN LOCATE('<img', content) > 0 AND LOCATE('src=\"', content, LOCATE('<img', content)) > 0 THEN SUBSTRING(content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5, LOCATE('\"', content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5) - LOCATE('src=\"', content, LOCATE('<img', content)) - 5) ELSE NULL END AS custom_image FROM post ORDER BY rand() DESC LIMIT 3;");
      $first = mysqli_fetch_array($carousel);
        echo '<div class="carousel-item active">';
        echo '<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); "></div>';
        echo '<img src="';
        if (empty($first[3])) {
          echo $first[4];
        } else {
          echo $first[3];
        }
        echo '" class="d-block w-100" style="max-height: 400px; height: 500px;">';
        echo '<div class="carousel-caption d-md-block">';
        echo '<h5><a href="/post?id=', $first[0], '" style="color:#fff;text-decoration:none;">', $first[1],'</a></h5>';
        echo '<p>', $first[2],'</p>';
        echo '</div></div>';

      while ($second = mysqli_fetch_array($carousel)) {
        echo '<div class="carousel-item">';
        echo '<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); "></div>';
        echo '<img src="';
        if (empty($second[3])) {
          echo $second[4];
        } else {
          echo $second[3];
        }
        echo '" class="d-block w-100" style="max-height: 400px; height: 500px;">';
        echo '<div class="carousel-caption d-md-block">';
        echo '<h5><a href="/post?id=', $second[0], '" style="color:#fff;text-decoration:none;">', $second[1],'</a></h5>';
        echo '<p>', $second[2],'</p>';
        echo '</div></div>';
      }
    ?>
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
    <img src="/assets/image/layanan-utama/services.svg" style="height: 100px; width: auto;" class="card-img-top">
    <div class="card-body">
      <h5 class="card-title">Layanan Masyarakat</h5>
      <p class="card-text">Layanan masyarakat adalah upaya bersama untuk memenuhi kebutuhan dan meningkatkan
        kesejahteraan warga melalui berbagai program.</p>
      <a href="/berita-desa?category=Layanan+Masyarakat" class="btn"
        style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset186.svg" style="height: 100px; width: auto;" class="card-img-top">
    <div class="card-body">
      <h5 class="card-title">Potensi Desa</h5>
      <p class="card-text">Potensi desa adalah aset dan sumber daya lokal yang dapat dikembangkan untuk meningkatkan
        kesejahteraan masyarakat desa.</p>
      <a href="/berita-desa?category=Potensi+Desa" class="btn"
        style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset187.svg" style="height: 100px; width: auto;" class="card-img-top">
    <div class="card-body">
      <h5 class="card-title">Pembangunan Desa</h5>
      <p class="card-text">Pembangunan desa adalah proses peningkatan infrastruktur, ekonomi, dan kualitas hidup
        masyarakat desa melalui berbagai program.</p>
      <a href="/berita-desa?category=Pembangunan+Desa" class="btn"
        style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
  <div class="card mb-4" style="width: 18rem; border: 0px; text-align: center;">
    <img src="/assets/image/layanan-utama/Asset192.svg" style="height: 100px; width: auto;" class="card-img-top">
    <div class="card-body">
      <h5 class="card-title">Keuangan Desa</h5>
      <p class="card-text">Keuangan desa adalah pengelolaan dana dan sumber daya keuangan untuk mendukung pembangunan
        dan kesejahteraan desa.</p>
      <a href="/berita-desa?category=Keuangan+Desa" class="btn"
        style="background:#0088CC;border-color:#0088CC;color:#FFF">Buka</a>
    </div>
  </div>
</div>

<!--bagian tengah-->
<div class="main-middle">
  <!--berita -->
  <div class="left-part">
    <div class="title-container">
      <div class="title">
        <a href="/berita-desa">
          Berita <strong>Terkini</strong> >
        </a>
      </div>
    </div>
    <div class="content-news">
      <div class="news-container">
        <?php
        $news = mysqli_query($koneksi, "SELECT id, title, left(regexp_replace(regexp_replace(content, '<[^>]*>', ''), '[ ]+', ' '), 170) as content, category, time, image, CASE WHEN LOCATE('<img', content) > 0 AND LOCATE('src=\"', content, LOCATE('<img', content)) > 0 THEN SUBSTRING(content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5, LOCATE('\"', content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5) - LOCATE('src=\"', content, LOCATE('<img', content)) - 5) ELSE NULL END AS custom_image FROM post ORDER BY id DESC LIMIT 5;");
        while ($row = mysqli_fetch_array($news)) {          
          echo '<div class="news">';
          echo '<div class="news-pic">';
          echo '<img class="news-picture" src="';
          if (empty($row[5])) {
            echo $row[6];
          } else {
            echo $row[5];
          }
          echo '">';
          echo '<div class="date-overlay">';
          echo $row[4];
          echo '</div>';
          echo '</div>';
          echo '<div class="news-description">';
          echo '<div class="news-title">';
          echo '<a href="/post?id=', $row[0], '">';
          echo $row[1];
          echo '</a></div>';
          echo '<div class="news-inside">';
          echo $row[2];
          echo '<span class="continue">… Selengkapnya ></span>';
          echo '</div></div></div>';
        }
        ?>
      </div>
    </div>
  </div>
  <div class="right-part">
    <!--pengumuman -->
    <div class="top-part">
      <div class="title-container">
        <div class="title">
          <a href="/berita-desa?category=Pengumuman">Pengumuman ></a>
        </div>
      </div>
      <div class="content-announcement">
        <div class="announcement-container">
          <?php
            $pengumuman = mysqli_query($koneksi, "SELECT id, title FROM post WHERE category='pengumuman' ORDER BY id DESC;");
            while ($pengumuman_list = mysqli_fetch_array($pengumuman)) {
              echo '<div class="announcement">';
              echo '<a href="/post?id=', $pengumuman_list[0], '">';
              echo $pengumuman_list[1];
              echo '</a>';
              echo '</div>';
            }
          ?>
        </div>
      </div>
    </div>
    <!--agenda kegiatan -->
    <div class="bottom-part">
      <div class="title-container">
        <div class="title">
          <a href="/berita-desa?category=Agenda+Kegiatan">
            Agenda <strong>Kegiatan</strong> >
          </a>
        </div>
      </div>
      <div class="content-agenda-kegiatan">
        <div class="agenda-kegiatan-container">
          <?php
            $agenda = mysqli_query($koneksi, "SELECT id, title, time FROM post WHERE category='agenda kegiatan' ORDER BY id DESC;");
            while ($agenda_list = mysqli_fetch_array($agenda)) {
              echo '<div class="agenda-kegiatan">';
              echo '<div class="date">';
              echo $agenda_list[2];
              echo '</div>';
              echo '<div class="description">';
              echo '<div class="agenda-title">';
              echo '<a href="/post?id=', $agenda_list[0], '">';
              echo $agenda_list[1];
              echo '</a>';
              echo '</div>';
              echo '</div></div>';
            }
          ?>
        </div>
      </div>
    </div>

    <div class="bottom-part2">
      <div class="title-container mb-0">
        <div class="title">
          <a href="#">
          Statistik <strong>Pengunjung</strong> >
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
    <!--Galery Foto dan Video -->
    <div class="title-container">
      <div class="title">
        <a href="/galeri">
          Galeri <strong>Foto dan Video</strong> >
        </a>
      </div>
    </div>
    <div class="galery-container">
      <?php
        $galery = mysqli_query($koneksi, "SELECT id, name, SUBSTRING(file_path, 3) AS file_path, time FROM galeri ORDER BY id DESC LIMIT 6;");
        while ($galery_list = mysqli_fetch_array($galery)) {
          echo '<div class="galery">';
          echo '<img class="galery-show" src="', $galery_list[2] ,'">';
          echo '<div class="galery-description">';
          echo $galery_list[1];
          echo '</div></div>';
        }
      ?>
    </div>
  </div>
  <!--Struktur organisasi -->
  <div class="right-part">
    <div class="title-container">
      <div class="title">
        <a href="/perangkat-desa">
          Perangkat <strong>Desa</strong> >
        </a>
      </div>
    </div>
    <div style="flex:1;
        display:flex;
        justify-content: center;
        align-items: center;
        text-align: center;
      ">
      <div id="pegawai-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner" style="width: 250px;">
          <?php
            $pegawai = mysqli_query($koneksi, "SELECT id, name, SUBSTRING(file_path, 3) AS file_path, jabatan FROM perangkat ORDER BY id;");
            $pegawai_mulai = mysqli_fetch_array($pegawai);

            echo '<div class="carousel-item active c-item" style="height: 375px;">';
            echo '<div class="pegawai-picture-container" style="position: relative;  width: 250px">';
            echo '<img src="', $pegawai_mulai[2] ,'" style="width: 250px !important; height: 370px !important;">';
            echo '<div class="overlay-pegawai" style="background-color: rgb(0, 136, 204); position: absolute; bottom:0; left:0; right:0; color:white; opacity: 0.7; display: flex; flex-direction: column; padding: 2px 5px;">';
            echo '<div><strong>', $pegawai_mulai[1] ,'</strong></div>';
            echo '<div>', $pegawai_mulai[3] ,'</div>';
            echo '</div></div></div>';

            while ($pegawai_akhir = mysqli_fetch_array($pegawai)) {
              echo '<div class="carousel-item c-item" style="height: 375px;">';
              echo '<div class="pegawai-picture-container" style="position: relative;  width: 250px">';
              echo '<img src="', $pegawai_akhir[2] ,'" style="width: 250px !important; height: 370px !important;">';
              echo '<div class="overlay-pegawai" style="background-color: rgb(0, 136, 204); position: absolute; bottom:0; left:0; right:0; color:white; opacity: 0.7; display: flex; flex-direction: column; padding: 2px 5px;">';
              echo '<div><strong>', $pegawai_akhir[1] ,'</strong></div>';
              echo '<div>', $pegawai_akhir[3] ,'</div>';
              echo '</div></div></div>';
            }
          ?>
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

<?php
// Query untuk mengambil data jumlah berdasarkan jenis kelamin dari tabel penduduk
$query = "
    SELECT 
        SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN jumlah ELSE 0 END) AS jumlah_laki_laki,
        SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN jumlah ELSE 0 END) AS jumlah_perempuan
    FROM penduduk;
";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

$total_laki_laki = $data['jumlah_laki_laki'];
$total_perempuan = $data['jumlah_perempuan'];
$total_penduduk = $total_laki_laki + $total_perempuan;
?>

<div class="gender-part">
  <div class="gender-title">
    <strong>
      <a href="/data-penduduk">
        Data Penduduk >
      </a>
    </strong>
  </div>
  <div class="gender-container">
    <div class="each-gender-container">
      <i class="fa fa-male" aria-hidden="true"></i>
      <div><strong>
          <?php echo $total_laki_laki; ?>
        </strong></div>
      <div class="gender">
        LAKI-LAKI
      </div>
    </div>
    <div class="each-gender-container">
      <i class="fa fa-female" aria-hidden="true"></i>
      <div><strong>
          <?php echo $total_perempuan; ?>
        </strong></div>
      <div class="gender">
        PEREMPUAN
      </div>
    </div>
    <div class="each-gender-container">
      <i class="fa fa-users" aria-hidden="true"></i>
      <div><strong>
          <?php echo $total_penduduk; ?>
        </strong></div>
      <div class="gender">
        TOTAL
      </div>
    </div>
  </div>
</div>


<?php include 'footer.php'?>