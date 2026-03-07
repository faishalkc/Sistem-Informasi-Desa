<?php include "session.php"?>
<?php include "koneksi.php"?>

<?php
    // Konfigurasi pagination
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    // Pastikan $page tidak kurang dari 1
    if ($page < 1) {
        $page = 1;
    }
    $jumlah_data_per_halaman = 5;
    $offset = ($page - 1) * $jumlah_data_per_halaman;

    // Query untuk mengambil data postingan dengan limit dan offset
    $query = "SELECT id, title, category, time FROM post ORDER BY id DESC LIMIT $offset, $jumlah_data_per_halaman";
    $data = mysqli_query($koneksi, $query);
    $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM post"));
    $total_halaman = ceil($total_data / $jumlah_data_per_halaman);
?>

<div class="panel panel-success">
    <div class="panel-heading">Daftar Postingan</div>
    <div class="panel-body">
        <a href="index.php?halaman=post_tambah" class="btn btn-primary" style="margin-bottom: 15px;">Buat Postingan</a>
        <a href="index.php?halaman=post_tambah_mudah" class="btn btn-primary" style="background-color: #555555; color: #ffffff; border-color: #555555; margin-bottom: 15px;">Buat Postingan (Mudah)</a>
        <div class="table-responsive">
        <table class="table table-bordered">
            <tr>
                <th style='max-width:50px;'>Judul</th>
                <th style='max-width:35px;'>Kategori</th>
                <th style='max-width:35px;'>Waktu</th>
                <th style='max-width:50px;'>Aksi</th>
            </tr>
            <?php
            $no = $offset + 1;
            while ($row = mysqli_fetch_array($data)) {
                echo "<tr>";
                echo "<td style='max-width:50px;'>";
                if ($row[1] == NULL) {
                    echo "(kosong)";
                } else {
                    echo $row[1];
                }
                echo "</td>";
                echo "<td style='max-width:35px;'>";
                if ($row[2] == NULL) {
                    echo "(kosong)";
                } else {
                    echo $row[2];
                }
                echo "</td>";
                echo "<td style='max-width:35px;'>";
                echo $row[3];
                echo "</td>";
                echo "<td style='max-width:50px;'>";
                echo "<a href='index.php?halaman=post_ubah_mudah&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-info'>Ubah (Mudah)</a>";
                echo "<a href='index.php?halaman=post_ubah&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-success'>Ubah</a>";
                echo "<a href='index.php?halaman=post_hapus&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-danger' onclick='return ConfirmDelete()'>Hapus</a>";
                echo "<a href='/post?id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-warning'>Lihat</a>";
                echo "</td>";
                echo "</tr>";
                $no++;
            }
            ?>
        </table>
        </div>
        <!-- Navigasi halaman di bawah -->
        <nav aria-label="Navigasi Halaman" style="margin-top: 15px;">
            <ul class="pagination" style="margin:0">
                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <li class="<?php echo $i == $page ? 'active' : ''; ?>">
                        <a href="?halaman=post&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

<script>
    function ConfirmDelete() {
        return confirm("Ingin menghapus ini?");
    }
</script>

<style>
@media (max-width: 600px) {
    tr th:nth-of-type(2), tr td:nth-of-type(2) {
        display: none !important;
    }
    
    tr th:nth-of-type(3), tr td:nth-of-type(3) {
        display: none !important;
    }
}
</style>