<?php
include "koneksi.php";

// Query untuk mengambil data laki-laki dan perempuan
$query_laki_laki = "SELECT id, tingkat_pendidikan, jumlah FROM penduduk WHERE jenis_kelamin = 'Laki-laki'";
$result_laki_laki = mysqli_query($koneksi, $query_laki_laki);

$query_perempuan = "SELECT id, tingkat_pendidikan, jumlah FROM penduduk WHERE jenis_kelamin = 'Perempuan'";
$result_perempuan = mysqli_query($koneksi, $query_perempuan);

// Proses simpan perubahan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Looping untuk memproses setiap data yang disubmit untuk laki-laki
    foreach ($_POST['jumlah_laki_laki'] as $id => $jumlah) {
        $update_query = "UPDATE penduduk SET jumlah = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $update_query);
        mysqli_stmt_bind_param($stmt, 'ii', $jumlah, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Looping untuk memproses setiap data yang disubmit untuk perempuan
    foreach ($_POST['jumlah_perempuan'] as $id => $jumlah) {
        $update_query = "UPDATE penduduk SET jumlah = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $update_query);
        mysqli_stmt_bind_param($stmt, 'ii', $jumlah, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Tampilkan pesan sukses
    echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
    echo "<script>location = 'index.php?halaman=data_penduduk'</script>";
}
?>

<div class="panel panel-success">
    <div class="panel-heading">Ubah Jumlah Data Penduduk</div>
    <div class="panel-body">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs mb-5" style="margin-bottom:10px">
            <li class="active"><a href="#laki-laki" data-toggle="tab">Laki-laki</a></li>
            <li><a href="#perempuan" data-toggle="tab">Perempuan</a></li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="laki-laki">
                <form method="POST" action="">
                    <?php while ($row = mysqli_fetch_assoc($result_laki_laki)): ?>
                        <div class="form-group">
                            <label for="jumlah_laki_laki_<?php echo $row['id']; ?>">
                                <?php echo $row['tingkat_pendidikan'], " - Laki-laki"; ?>
                            </label>
                            <input type="number" class="form-control" id="jumlah_laki_laki_<?php echo $row['id']; ?>" name="jumlah_laki_laki[<?php echo $row['id']; ?>]" value="<?php echo $row['jumlah']; ?>" required>
                        </div>
                    <?php endwhile; ?>
                    <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                </form>
            </div>
            <div class="tab-pane" id="perempuan">
                <form method="POST" action="">
                    <?php // Reset pointer result set
                    mysqli_data_seek($result_laki_laki, 0); ?>
                    <?php while ($row = mysqli_fetch_assoc($result_perempuan)): ?>
                        <div class="form-group">
                            <label for="jumlah_perempuan_<?php echo $row['id']; ?>">
                                <?php echo $row['tingkat_pendidikan'], " - Perempuan"; ?>
                            </label>
                            <input type="number" class="form-control" id="jumlah_perempuan_<?php echo $row['id']; ?>" name="jumlah_perempuan[<?php echo $row['id']; ?>]" value="<?php echo $row['jumlah']; ?>" required>
                        </div>
                    <?php endwhile; ?>
                    <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>