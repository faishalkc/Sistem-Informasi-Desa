<?php include "admin/koneksi.php"; ?>
<?php
$title = 'Data Penduduk';
$current_style = '/custom/data-penduduk.css';
include 'header.php';

// Query untuk mengambil data dari tabel penduduk
$query_laki_laki = "SELECT * FROM penduduk WHERE jenis_kelamin = 'Laki-laki'";
$query_perempuan = "SELECT * FROM penduduk WHERE jenis_kelamin = 'Perempuan'";
$query_tingkat_pendidikan = "SELECT 
                                SUM(CASE WHEN tingkat_pendidikan = 'SD' THEN jumlah ELSE 0 END) AS jumlah_sd,
                                SUM(CASE WHEN tingkat_pendidikan = 'SMP' THEN jumlah ELSE 0 END) AS jumlah_smp,
                                SUM(CASE WHEN tingkat_pendidikan = 'SMA' THEN jumlah ELSE 0 END) AS jumlah_sma,
                                SUM(CASE WHEN tingkat_pendidikan = 'Perguruan Tinggi' THEN jumlah ELSE 0 END) AS jumlah_perguruan_tinggi,
                                SUM(CASE WHEN tingkat_pendidikan = 'Lainnya' THEN jumlah ELSE 0 END) AS jumlah_lainnya
                              FROM penduduk";

$result_laki_laki = mysqli_query($koneksi, $query_laki_laki);
$result_perempuan = mysqli_query($koneksi, $query_perempuan);
$result_tingkat_pendidikan = mysqli_query($koneksi, $query_tingkat_pendidikan);

// Inisialisasi variabel untuk total
$total_laki_laki = 0;
$total_perempuan = 0;
$total = 0;

// Ambil data dari hasil query untuk laki-laki
if ($result_laki_laki) {
    while ($row = mysqli_fetch_assoc($result_laki_laki)) {
        $total_laki_laki += $row['jumlah'];
    }
}

// Ambil data dari hasil query untuk perempuan
if ($result_perempuan) {
    while ($row = mysqli_fetch_assoc($result_perempuan)) {
        $total_perempuan += $row['jumlah'];
    }
}

// Ambil data dari hasil query untuk tingkat pendidikan
if ($result_tingkat_pendidikan) {
    $data_tingkat_pendidikan = mysqli_fetch_assoc($result_tingkat_pendidikan);
    $total_sd = $data_tingkat_pendidikan['jumlah_sd'];
    $total_smp = $data_tingkat_pendidikan['jumlah_smp'];
    $total_sma = $data_tingkat_pendidikan['jumlah_sma'];
    $total_perguruan_tinggi = $data_tingkat_pendidikan['jumlah_perguruan_tinggi'];
    $total_lainnya = $data_tingkat_pendidikan['jumlah_lainnya'];
    $total_tingkat_pendidikan = $total_sd + $total_smp + $total_sma + $total_perguruan_tinggi + $total_lainnya;
}

$total = $total_laki_laki + $total_perempuan;
?>

<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/data-penduduk">Data Penduduk</a></li>
    </ol>
    <h2 class="mb-4">Data Penduduk</h2>
  </nav>

  <div class="row">
    <div class="col-md-6">
      <div class="text-center">
        <strong>Grafik Jenis-Kelamin Data Penduduk</strong>
      </div>
      <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
        <canvas id="piechartJenisKelamin" style="max-width:700px;max-height:700px"></canvas>
      </div>

      <script type="text/javascript">
        var ctxJenisKelamin = document.getElementById("piechartJenisKelamin").getContext("2d");

        // Data labels
        var labelsJenisKelamin = ["Laki-Laki", "Perempuan"];

        // Data jumlah penduduk
        var dataJumlahJenisKelamin = [<?php echo $total_laki_laki; ?>, <?php echo $total_perempuan; ?>];

        var dataJenisKelamin = {
          labels: labelsJenisKelamin,
          datasets: [
            {
              label: "Jumlah Penduduk",
              data: dataJumlahJenisKelamin,
              backgroundColor: [
                '#29B0D0',
                '#F07124'
              ]
            }
          ]
        };

        var myPieChartJenisKelamin = new Chart(ctxJenisKelamin, {
          type: 'pie',
          data: dataJenisKelamin,
          options: {
            responsive: true
          }
        });
      </script>

      <div class="text-center mt-4 mb-3">
        <strong>Tabel Data Penduduk Berdasarkan Jenis Kelamin</strong>
      </div>

      <div class="table-responsive">
        <table class="table text-center">
          <thead>
            <tr>
              <th scope="col">Jenis Kelamin</th>
              <th scope="col">Jumlah</th>
              <th scope="col">Persentase</th>
            </tr>
          </thead>
          <tbody>
            <tr class="table-secondary">
              <td>Laki-Laki</td>
              <td><?php echo $total_laki_laki; ?></td>
              <td><?php echo round(($total_laki_laki / $total) * 100, 2); ?>%</td>
            </tr>
            <tr>
              <td>Perempuan</td>
              <td><?php echo $total_perempuan; ?></td>
              <td><?php echo round(($total_perempuan / $total) * 100, 2); ?>%</td>
            </tr>
            <tr class="table-secondary">
              <td>Total</td>
              <td><?php echo $total; ?></td>
              <td>100%</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-md-6">
      <div class="text-center">
        <strong>Grafik Tingkat Pendidikan Data Penduduk</strong>
      </div>
      <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
        <canvas id="piechartTingkatPendidikan" style="max-width:700px;max-height:700px"></canvas>
      </div>

      <script type="text/javascript">
        var ctxTingkatPendidikan = document.getElementById("piechartTingkatPendidikan").getContext("2d");

        // Data labels
        var labelsTingkatPendidikan = ["SD", "SMP", "SMA", "Perguruan Tinggi", "Lainnya"];

        // Data jumlah penduduk
        var dataJumlahTingkatPendidikan = [
          <?php echo $total_sd; ?>,
          <?php echo $total_smp; ?>,
          <?php echo $total_sma; ?>,
          <?php echo $total_perguruan_tinggi; ?>,
          <?php echo $total_lainnya; ?>
        ];

        var dataTingkatPendidikan = {
          labels: labelsTingkatPendidikan,
          datasets: [
            {
              label: "Jumlah Penduduk",
              data: dataJumlahTingkatPendidikan,
              backgroundColor: [
                '#29B0D0',
                '#F07124',
                '#E73451',
                '#2C3E50',
                '#E9BF33'
              ]
            }
          ]
        };

        var myPieChartTingkatPendidikan = new Chart(ctxTingkatPendidikan, {
          type: 'pie',
          data: dataTingkatPendidikan,
          options: {
            responsive: true
          }
        });
      </script>

      <div class="text-center mt-4 mb-3">
        <strong>Tabel Data Penduduk Berdasarkan Tingkat Pendidikan</strong>
      </div>

      <div class="table-responsive">
        <table class="table text-center">
          <thead>
            <tr>
              <th scope="col">Tingkat Pendidikan</th>
              <th scope="col">Jumlah</th>
              <th scope="col">Persentase</th>
            </tr>
          </thead>
          <tbody>
            <tr class="table-secondary">
              <td>SD</td>
              <td><?php echo $total_sd; ?></td>
              <td><?php echo round(($total_sd / $total_tingkat_pendidikan) * 100, 2); ?>%</td>
            </tr>
            <tr>
              <td>SMP</td>
              <td><?php echo $total_smp; ?></td>
              <td><?php echo round(($total_smp / $total_tingkat_pendidikan) * 100, 2); ?>%</td>
            </tr>
            <tr class="table-secondary">
              <td>SMA</td>
              <td><?php echo $total_sma; ?></td>
              <td><?php echo round(($total_sma / $total_tingkat_pendidikan) * 100, 2); ?>%</td>
            </tr>
            <tr>
              <td>Perguruan Tinggi</td>
              <td><?php echo $total_perguruan_tinggi; ?></td>
              <td><?php echo round(($total_perguruan_tinggi / $total_tingkat_pendidikan) * 100, 2); ?>%</td>
            </tr>
            <tr class="table-secondary">
              <td>Lainnya</td>
              <td><?php echo $total_lainnya; ?></td>
              <td><?php echo round(($total_lainnya / $total_tingkat_pendidikan) * 100, 2); ?>%</td>
            </tr>
            <tr>
              <td>Total</td>
              <td><?php echo $total_tingkat_pendidikan; ?></td>
              <td>100%</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
