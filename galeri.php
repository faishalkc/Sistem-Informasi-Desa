<?php include "admin/koneksi.php"?>
<?php
    $title = 'Galeri';
    $current_style='/custom/galeri.css';
    include 'header.php';

    // Pagination setup
    $per_page = 9; // Jumlah item per halaman
    if (isset($_GET['page'])) {
        $page = (int)$_GET['page'];
    } else {
        $page = 1;
    }
    $start_from = ($page - 1) * $per_page;

    // Fetch total records
    $total_records_query = "SELECT COUNT(*) FROM galeri";
    $total_records_result = mysqli_query($koneksi, $total_records_query);
    $total_records = mysqli_fetch_array($total_records_result)[0];
    $total_pages = ceil($total_records / $per_page);

    // Fetch records for current page
    $galeri_query = "SELECT id, name, SUBSTRING(file_path, 3) AS file_path FROM galeri ORDER BY id DESC LIMIT $start_from, $per_page";
    $galeri = mysqli_query($koneksi, $galeri_query);
?>

<div class="container mt-3 mb-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="/">Home</a></li>
<li class="breadcrumb-item"><a href="/galeri">Galeri</a></li>
</ol>
<h2 class="mb-4">Galeri</h2>
</nav>
<div class="row row-cols-2 row-cols-md-3 g-2 mb-4">
    <?php
        while ($row = mysqli_fetch_array($galeri)) {
            echo '<div class="col">';
            echo '<div class="card">';
            echo '<img src="', $row['file_path'] ,'" class="card-img-top">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title" style="text-align: center">', $row['name'] ,'</h5>';
            echo '</div></div></div>';
        }
    ?>
</div>
</div>

<!-- Pagination links -->
<nav aria-label="Page navigation" class="d-flex justify-content-center">
    <ul class="pagination">
        <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                echo '<li class="page-item';
                if ($i == $page) {
                    echo ' active';
                }
                echo '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
            }
        ?>
    </ul>
</nav>

<?php include 'footer.php';?>
