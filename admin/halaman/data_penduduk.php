<?php
include "koneksi.php";

// Query untuk mengambil jumlah berdasarkan jenis kelamin
$query_jenis_kelamin = "SELECT jenis_kelamin, jumlah FROM penduduk";
$result_jenis_kelamin = mysqli_query($koneksi, $query_jenis_kelamin);

// Inisialisasi variabel untuk menyimpan jumlah laki-laki dan perempuan
$total_laki_laki = 0;
$total_perempuan = 0;

// Looping untuk menghitung jumlah berdasarkan jenis kelamin
while ($row = mysqli_fetch_assoc($result_jenis_kelamin)) {
    if ($row['jenis_kelamin'] == 'Laki-laki') {
        $total_laki_laki += $row['jumlah'];
    } elseif ($row['jenis_kelamin'] == 'Perempuan') {
        $total_perempuan += $row['jumlah'];
    }
}

// Query untuk mengambil jumlah berdasarkan tingkat pendidikan
$query_tingkat_pendidikan = "SELECT
                                SUM(CASE WHEN tingkat_pendidikan = 'SD' THEN jumlah ELSE 0 END) AS jumlah_sd,
                                SUM(CASE WHEN tingkat_pendidikan = 'SMP' THEN jumlah ELSE 0 END) AS jumlah_smp,
                                SUM(CASE WHEN tingkat_pendidikan = 'SMA' THEN jumlah ELSE 0 END) AS jumlah_sma,
                                SUM(CASE WHEN tingkat_pendidikan = 'Perguruan Tinggi' THEN jumlah ELSE 0 END) AS jumlah_perguruan_tinggi,
                                SUM(CASE WHEN tingkat_pendidikan = 'Lainnya' THEN jumlah ELSE 0 END) AS jumlah_lainnya
                              FROM penduduk";
$result_tingkat_pendidikan = mysqli_query($koneksi, $query_tingkat_pendidikan);

$data_tingkat_pendidikan = mysqli_fetch_assoc($result_tingkat_pendidikan);

$total_sd = $data_tingkat_pendidikan['jumlah_sd'];
$total_smp = $data_tingkat_pendidikan['jumlah_smp'];
$total_sma = $data_tingkat_pendidikan['jumlah_sma'];
$total_perguruan_tinggi = $data_tingkat_pendidikan['jumlah_perguruan_tinggi'];
$total_lainnya = $data_tingkat_pendidikan['jumlah_lainnya'];
$total_penduduk = $total_sd + $total_smp + $total_sma + $total_perguruan_tinggi + $total_lainnya;
?>

<div class="panel panel-success">
    <div class="panel-heading">Jumlah Data Penduduk</div>
    <div class="panel-body">
        <p><b style="font-size:20px;">Berdasarkan Jenis Kelamin</b></p>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jumlah Laki-laki</h5>
                        <h1 class="card-text"><?php echo $total_laki_laki; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jumlah Perempuan</h5>
                        <h1 class="card-text"><?php echo $total_perempuan; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Penduduk</h5>
                        <h1 class="card-text"><?php echo $total_penduduk; ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <p style="margin-top: 20px;"><b style="font-size:20px">Berdasarkan Tingkat Pendidikan</b></p>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">SD</h5>
                        <h1 class="card-text"><?php echo $total_sd; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">SMP</h5>
                        <h1 class="card-text"><?php echo $total_smp; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">SMA</h5>
                        <h1 class="card-text"><?php echo $total_sma; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Perguruan Tinggi</h5>
                        <h1 class="card-text"><?php echo $total_perguruan_tinggi; ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Lainnya</h5>
                        <h1 class="card-text"><?php echo $total_lainnya; ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="margin-top:20px">
            <a href="index.php?halaman=data_penduduk_ubah" class="btn btn-primary btn-block">Ubah</a>
        </div>
    </div>
</div>
