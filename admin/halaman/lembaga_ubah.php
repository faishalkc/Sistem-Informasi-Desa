<?php include "session.php"?>
<?php
    include "koneksi.php";
    $ambil = $koneksi->query("SELECT * FROM lembaga WHERE id='$_GET[id]'");
    $edit = $ambil->fetch_assoc();
?>
<div class="panel panel-success">
    <div class="panel-heading">Edit Lembaga</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-grup">
                <label>Kantor</label>
                <input type="text" name="kantor" class="form-control" value="<?php echo $edit["kantor"]?>">
            </div>
            <div class="form-grup">
                <label>Singkatan</label>
                <input type="text" name="singkatan" class="form-control" value="<?php echo $edit["singkatan"]?>">
            </div>
            <div class="form-grup">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" value="<?php echo $edit["alamat"]?>">
            </div>
            <div class="form-grup">
                <label>Logo (Image URL)</label>
                <input type="text" name="logo" class="form-control" value="<?php echo $edit["logo"]?>">
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
                <button class="btn btn-warning" type="submit" name="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
                <a href="index.php?halaman=lembaga" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Halaman</a>
            </div>
        </form>
    </div>
</div>
<?php
if (isset($_POST["save"])) {
        $koneksi->query("UPDATE lembaga SET kantor='$_POST[kantor]' WHERE id='$_GET[id]'");
        $koneksi->query("UPDATE lembaga SET singkatan='$_POST[singkatan]' WHERE id='$_GET[id]'");
        $koneksi->query("UPDATE lembaga SET alamat='$_POST[alamat]' WHERE id='$_GET[id]'");
        $koneksi->query("UPDATE lembaga SET logo='$_POST[logo]' WHERE id='$_GET[id]'");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location = 'index.php?halaman=lembaga'</script>";
}
?>