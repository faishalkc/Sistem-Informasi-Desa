<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Tambah Lembaga</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-grup">
                <label>Kantor</label>
                <input type="text" name="kantor" class="form-control">
            </div>
            <div class="form-grup">
                <label>Singkatan</label>
                <input type="text" name="singkatan" class="form-control">
            </div>
            <div class="form-grup">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control">
            </div>
            <div class="form-grup">
                <label>Logo (Image URL)</label>
                <input type="text" name="logo" class="form-control">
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
        $koneksi->query("INSERT INTO lembaga (kantor, singkatan, alamat, logo) VALUES ('$_POST[kantor]', '$_POST[singkatan]', '$_POST[alamat]', '$_POST[logo]')");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location = 'index.php?halaman=lembaga'</script>";
    }
?>