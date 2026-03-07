<?php include "session.php"?>
<?php
    include "koneksi.php";
    $ambil = $koneksi->query("SELECT id, name, file_name, SUBSTRING(file_path, 3) AS file_path, jabatan FROM perangkat WHERE id='$_GET[id]'");
    $edit = $ambil->fetch_assoc();
?>
<div class="panel panel-success">
    <div class="panel-heading">Edit Detail</div>
    <div class="panel-body">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo $edit["name"]?>" required>
        </div>
        <div class="form-group">
            <label>Jabatan:</label>
            <input type="text" name="jabatan" id="name" class="form-control" value="<?php echo $edit["jabatan"]?>">
        </div>
        <div style="margin-top:15px;">
            <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
            <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
            <a href="index.php?halaman=perangkat" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Foto</a>
                </div>
            </form>
    </div>
</div>

<div class='alert alert-success'>The original file name is <?php echo $edit["file_name"]?></div>
<img src='<?php echo $edit["file_path"]?>' alt='Uploaded Image' class='img-responsive' style='max-width: 500px;'><br />

<?php
if (isset($_POST["save"])) {
        $koneksi->query("UPDATE perangkat SET name='$_POST[name]' WHERE id='$_GET[id]'");
        $koneksi->query("UPDATE perangkat SET jabatan='$_POST[jabatan]' WHERE id='$_GET[id]'");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location = 'index.php?halaman=perangkat'</script>";
}
?>