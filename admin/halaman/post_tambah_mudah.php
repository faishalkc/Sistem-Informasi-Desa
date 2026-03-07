<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Buat Postingan</div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="form-group">
                <label>Konten</label>
                <textarea name="content" id="content" rows="15" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control">
            </div>
            <div class="form-group">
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
<script src="tinymce/js/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: 'textarea',
        plugins: 'autoresize advlist autolink lists link image charmap print preview anchor table',
        toolbar: 'undo redo | formatselect | bold italic backcolor |  table | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
        menubar: true,
        height: 300,
        autoresize_bottom_margin: 16,
        image_dimensions: false,  // Mematikan dimensi gambar bawaan TinyMCE
        image_class_list: [
            { title: 'Responsive', value: 'img-responsive' }  // Menambahkan kelas CSS untuk gambar responsif
        ],
        image_advtab: true,  // Menampilkan tab lanjutan untuk pengaturan gambar
        content_style: 'img { max-width: 100%; height: auto; }',  // Menggunakan CSS untuk membatasi lebar gambar dalam konten
        images_upload_url: 'tinymce/php/tinymce/upload_image.php',  // Endpoint untuk mengunggah gambar
        images_upload_base_path: '/'  // Path base untuk gambar yang diunggah
    });
</script>

<style>
    /* CSS untuk membatasi lebar gambar */
    .form-control img {
        max-width: 100%;
        /* Mengatur lebar maksimum gambar */
        height: auto;
        /* Menjaga proporsi gambar */
    }
    .tox .tox-menubar, .tox-promotion, .tox .tox-statusbar__right-container {
        display: none;
    }
    .tox-tinymce {
        min-height: 400px;
    }
</style>
