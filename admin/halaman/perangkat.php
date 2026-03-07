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

    // Query untuk mengambil data perangkat desa dengan limit dan offset
    $query = "SELECT id, name, SUBSTRING(file_path, 3) AS file_path, time, jabatan FROM perangkat ORDER BY id DESC LIMIT $offset, $jumlah_data_per_halaman";
    $data = mysqli_query($koneksi, $query);
    $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM perangkat"));
    $total_halaman = ceil($total_data / $jumlah_data_per_halaman);
?>

<div class="panel panel-success">
    <div class="panel-heading">Daftar Perangkat Desa</div>
    <div class="panel-body">
        <a href="index.php?halaman=perangkat_tambah" class="btn btn-primary" style="margin-bottom:15px;">Tambah Perangkat Desa</a>
        <a href="/perangkat-desa" class="btn btn-warning" style="margin-bottom:15px;">Lihat Perangkat Desa di Situs</a>
        <div class="table-responsive">
        <table class="table table-bordered">
            <tr>
                <th style='max-width:15px;'>Foto</th>
                <th style='max-width:50px;'>Nama dan Jabatan</th>
                <th style='max-width:30px;'>Aksi</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($data)) {
                echo '<tr>';
                echo '<td style="max-width:15px;">';
                echo '<img src="', $row[2] ,'" style="max-width:100%; max-height:auto; height:auto">';
                echo '</td>';
                echo '<td style="max-width:50px;font-size:18px;">';
                echo $row[1];
                echo '<br />';
                echo $row[4];
                echo '</td>';
                echo '<td style="max-width:30px;">';
                echo "<a href='index.php?halaman=perangkat_ubah&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-success'>Ubah</a>";
                echo "<a href='index.php?halaman=perangkat_hapus&id=", $row[0], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-danger' onclick='return ConfirmDelete()'>Hapus</a>";
                echo "<a href='", $row[2], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-warning'>Lihat</a>";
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
                        <a href="?halaman=perangkat&page=<?php echo $i; ?>"><?php echo $i; ?></a>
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
