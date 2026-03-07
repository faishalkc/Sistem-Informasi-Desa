<?php include "admin/koneksi.php"?>
<?php
    $title = 'Perangkat Desa';
    $current_style='/custom/perangkat-desa.css';
    include 'header.php';
?>

<div class="container mt-3 mb-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="/">Home</a></li>
<li class="breadcrumb-item"><a href="/perangkat-desa">Perangkat Desa</a></li>
</ol>
<h2 class="mb-4">Perangkat Desa</h2>
</nav>
<div class="row row-cols-2 row-cols-md-6 g-2 mb-4">
    <?php
        $pegawai = mysqli_query($koneksi, "SELECT id, name, SUBSTRING(file_path, 3) AS file_path, jabatan FROM perangkat ORDER BY id;");

        while ($row = mysqli_fetch_array($pegawai)) {
            echo '<div class="col">';
            echo '<div class="card">';
            echo '<img src="', $row[2] ,'" class="card-img-top">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title" style="text-align: center">', $row[1] ,'</h5>';
            echo '<h5 class="card-title" style="text-align: center">', $row[3] ,'</h5>';
            echo '</div></div></div>';
        }
    ?>
</div>
</div>

<?php include 'footer.php';?>