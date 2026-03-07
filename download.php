<?php include "admin/koneksi.php"?>
<?php
    $title = 'Download';
    $current_style = '/custom/download.css';
    include 'header.php';

    // Pagination setup
    $per_page = 10; // Jumlah item per halaman
    if (isset($_GET['page'])) {
        $page = (int)$_GET['page'];
    } else {
        $page = 1;
    }
    $start_from = ($page - 1) * $per_page;

    // Fetch total records
    $total_records_query = "SELECT COUNT(*) FROM download";
    $total_records_result = mysqli_query($koneksi, $total_records_query);
    $total_records = mysqli_fetch_array($total_records_result)[0];
    $total_pages = ceil($total_records / $per_page);

    // Fetch records for current page
    $download_query = "SELECT id, name, file_name, file_path FROM download ORDER BY id DESC LIMIT $start_from, $per_page";
    $download = mysqli_query($koneksi, $download_query);
?>

<div class="container mt-3 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Download</li>
        </ol>
        <h2 class="mb-4">Download</h2>
    </nav>
    <div class="row mb-4">
        <div class="col-md-12">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama File</th>
                        <th>Nama Asli</th>
                        <th>Link Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = $start_from + 1;
                    while ($row = mysqli_fetch_array($download)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['file_name']) . "</td>";
                        echo "<td><a href='" . htmlspecialchars($row['file_path']) . "' target='_blank'>Download</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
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
</div>

<?php include 'footer.php';?>
