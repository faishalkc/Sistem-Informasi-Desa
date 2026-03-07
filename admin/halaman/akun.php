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

    // Query untuk mengambil data akun dengan limit dan offset
    $query = "SELECT name, username FROM admin ORDER BY name ASC LIMIT $offset, $jumlah_data_per_halaman";
    $data = mysqli_query($koneksi, $query);
    $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT username FROM admin"));
    $total_halaman = ceil($total_data / $jumlah_data_per_halaman);
?>

<div class="panel panel-success">
    <div class="panel-heading">Kelola Akun</div>
    <div class="panel-body">
        <a href="index.php?halaman=akun_tambah" class="btn btn-primary" style="margin-bottom:15px;">Tambah Akun</a>

        <table class="table table-bordered">
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($data)) {
                echo "<tr>";
                echo "<td>";
                echo $row[0];
                echo "</td>";
                echo "<td>";
                echo $row[1];
                echo "</td>";
                echo "<td>";
                if ($row[1] != $_SESSION["username"]) {
                    echo "<a href='index.php?halaman=akun_hapus&np=", $row[1], "' style='margin-right:5px;margin-bottom:5px;' class='btn btn-danger' onclick='return ConfirmDelete()'>Hapus Akun</a>";
                } else {
                    echo "<a style='margin-right:5px;' class='btn btn-info'>Sedang Login</a>";
                }
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        
        <!-- Navigasi halaman di bawah -->
        <nav aria-label="Navigasi Halaman" style="margin-top: 15px;">
            <ul class="pagination" style="margin:0">
                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <li class="<?php echo $i == $page ? 'active' : ''; ?>">
                        <a href="?halaman=akun&page=<?php echo $i; ?>"><?php echo $i; ?></a>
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
