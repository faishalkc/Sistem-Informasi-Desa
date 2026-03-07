<?php include "session.php"?>
<?php
    include "koneksi.php";
    $ambil = $koneksi->query("SELECT id, name, file_name, SUBSTRING(file_path, 3) AS file_path FROM download WHERE id='$_GET[id]'");
    $edit = $ambil->fetch_assoc();
?>
<div class="panel panel-success">
    <div class="panel-heading">Edit File</div>
    <div class="panel-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($edit['name']); ?>" required>
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
                <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
                <a href="index.php?halaman=download" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua File</a>
            </div>
        </form>
    </div>
</div>

<div class='alert alert-success'>The original file name is <?php echo htmlspecialchars($edit['file_name']); ?></div>
<div class='alert alert-info'>File Path: <?php echo htmlspecialchars($edit['file_path']); ?></div>

<?php
if (isset($_POST["save"])) {
    $name = htmlspecialchars($_POST["name"]);
    $id = htmlspecialchars($_GET["id"]);

    $koneksi->query("UPDATE download SET name='$name' WHERE id='$id'");
    echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
    echo "<script>location = 'index.php?halaman=download'</script>";
}
?>
