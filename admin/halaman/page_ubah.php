<?php include "session.php"; ?>
<?php
    include "koneksi.php";
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Prepared statement untuk menghindari SQL injection
    $stmt = $koneksi->prepare("SELECT * FROM page WHERE id = ?");
    $stmt->bind_param('i', $_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit = $result->fetch_assoc();
?>
<div class="panel panel-success">
    <div class="panel-heading">Edit Halaman</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit["title"]); ?>">
            </div>
            <div class="form-group">
                <label>Konten</label>
                <textarea name="content" rows="15" class="form-control"><?php echo htmlspecialchars($edit["content"]); ?></textarea>
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
                <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
                <a href="index.php?halaman=page" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Halaman</a>
            </div>
        </form>
    </div>
</div>

<?php
if (isset($_POST["save"])) {
    // Prepared statement untuk update
    $stmt = $koneksi->prepare("UPDATE page SET title = ?, content = ? WHERE id = ?");
    $stmt->bind_param('ssi', $_POST['title'], $_POST['content'], $_GET['id']);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
    } else {
        echo "<div class='alert alert-warning'>Tidak ada perubahan yang disimpan</div>";
    }
    echo "<script>location = 'index.php?halaman=page';</script>";
}
?>
