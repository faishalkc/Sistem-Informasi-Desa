<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Tambah Dokumen</div>
    <div class="panel-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>File:</label>
                <input type="file" name="fileToUpload" id="fileToUpload" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div style="margin-top:15px;">
                <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
                <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
                <a href="index.php?halaman=download" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Dokumen</a>
            </div>
        </form>
    </div>
</div>

<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
        $target_dir = "../assets/file/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $name = htmlspecialchars($_POST["name"]);

        // Check if file is a document
        $allowedFileTypes = ["pdf", "doc", "docx", "xls", "xlsx", "ppt", "pptx"];
        if (in_array($fileType, $allowedFileTypes)) {
            $uploadOk = 1;
        } else {
            echo "<div class='alert alert-danger'>File is not a valid document format.</div>";
            $uploadOk = 0;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "<div class='alert alert-danger'>Sorry, file already exists.</div>";
            $uploadOk = 0;
        }

        // Check file size (limit to 50MB)
        if ($_FILES["fileToUpload"]["size"] > 50000000) {
            echo "<div class='alert alert-danger'>Sorry, your file is too large.</div>";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "<div class='alert alert-danger'>Sorry, your file was not uploaded.</div>";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $file_name = htmlspecialchars(basename($_FILES["fileToUpload"]["name"]));
                $file_path = $target_file;

                // Save file information to database
                $sql = "INSERT INTO download (name, file_name, file_path, time)
                        VALUES ('$name', '$file_name', '$file_path', CURDATE())";

                if (mysqli_query($koneksi, $sql)) {
                    echo "<div class='alert alert-success'>The file ". $file_name. " has been uploaded.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . mysqli_error($koneksi) . "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Sorry, there was an error uploading your file.</div>";
            }
        }
    }
?>
