<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "web-desa";

// Koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $pass, $db_name);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_select_db($koneksi, $db_name) or die("Gagal memilih database: " . mysqli_error($koneksi));

date_default_timezone_set('Asia/Pontianak');
?>
