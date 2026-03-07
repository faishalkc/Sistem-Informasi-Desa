<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Buat Postingan</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-grup">
                <label>Judul</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="form-grup">
                <label>Konten</label>
                <textarea name="content" rows="15" class="form-control"></textarea>
            </div>
            <div class="form-grup">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control">
            </div>
            <div class="form-grup">
                <label>Gambar Utama (URL)</label>
                <input type="text" name="image" class="form-control">
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
                <button class="btn btn-warning" type="submit" name="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
                <a href="index.php?halaman=post" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Postingan</a>
            </div>
        </form>
    </div>
</div>
<?php
    if (isset($_POST["save"])) {
        $koneksi->query("INSERT INTO post (title, content, category, image) VALUES ('$_POST[title]', '$_POST[content]', '$_POST[category]', '$_POST[image]')");
        echo "<div class='alert alert-success'>Data berhasil disimpan</div>";
        echo "<script>location = 'index.php?halaman=post'</script>";
    }
?>