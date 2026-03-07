<?php include "session.php"?>
<?php include "koneksi.php"?>

<?php
    // Konfigurasi pagination
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    // Pastikan $page tidak kurang dari 1
    if ($page < 1) {
        $page = 1;
    }
    $jumlah_data_per_halaman = 5; // Sesuaikan jumlah data per halaman sesuai kebutuhan
    $offset = ($page - 1) * $jumlah_data_per_halaman;

    // Query untuk mengambil data lembaga dengan limit dan offset
    $query = "SELECT id, kantor, singkatan, alamat, logo FROM lembaga ORDER BY id DESC LIMIT $offset, $jumlah_data_per_halaman";
    $data = mysqli_query($koneksi, $query);
    $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM lembaga"));
    $total_halaman = ceil($total_data / $jumlah_data_per_halaman);
?>

<div class="panel panel-success">
    <div class="panel-heading">Daftar Lembaga</div>
    <div class="panel-body">
        <a href="index.php?halaman=lembaga_tambah" class="btn btn-primary" style="margin-bottom:15px;">Tambahkan Lembaga</a>
        <a href="/lembaga-desa" class="btn btn-warning" style="margin-bottom:15px;">Lihat Lembaga di Situs</a>
        <div class="table-responsive">
        <table class="table table-bordered">
            <tr>
                <th style='max-width:50px;'>Kantor</th>
                <th style='max-width:50px;'>Alamat</th>
                <th style='max-width:30px;'>Aksi</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($data)) {
                echo "<tr>";
                echo "<td style='max-width:50px;'>";
                if ($row[1] == NULL) {
                    echo "(kosong)";
                } else {
                    echo $row[1];
                    if ($row[2] != NULL) {
                        echo " (" . $row[2] . ")";
                    }
                }
                echo "</td>";
                echo "<td style='max-width:50px;'>";
                if ($row[3] == NULL) {
                    echo "(kosong)";
                } else {
                    echo $row[3];
                }
                echo "</td>";
                echo "<td style='max-width:30px;'>";
                echo "<a href='index.php?halaman=lembaga_ubah&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-success'>Ubah</a>";
                echo "<a href='index.php?halaman=lembaga_hapus&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-danger' onclick='return ConfirmDelete()'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        </div>
        <!-- Navigasi halaman di bawah -->
        <nav aria-label="Navigasi Halaman" style="margin-top: 15px;">
            <ul class="pagination" style="margin:0">
                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <li class="<?php echo $i == $page ? 'active' : ''; ?>">
                        <a href="?halaman=lembaga&page=<?php echo $i; ?>"><?php echo $i; ?></a>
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
