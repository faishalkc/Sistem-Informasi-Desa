<?php include "session.php"?>
<?php include "koneksi.php"?>
<div class="panel panel-success">
    <div class="panel-heading">Tambah Perangkat Desa</div>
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
        <div class="form-group">
            <label>Jabatan:</label>
            <input type="text" name="jabatan" id="jabatan" class="form-control">
        </div>
        <div style="margin-top:15px;">
            <button class="btn btn-primary" type="submit" name="save" style="margin-right:5px;margin-bottom:5px;">Simpan</button>
            <button class="btn btn-warning" type="reset" style="margin-right:5px;margin-bottom:5px;">Reset</button>
            <a href="index.php?halaman=perangkat" class="btn btn-success" style="margin-right:5px;margin-bottom:5px;">Lihat Semua Foto</a>
                </div>
            </form>
    </div>
</div>

<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
        $target_dir = "../assets/image/pegawai/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $name = htmlspecialchars($_POST["name"]);
        $jabatan = $_POST["jabatan"];

        // Check if file is an image
        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if ($check !== false) {
            echo "<div class='alert alert-success'>File is an image - " . $check["mime"] . ".</div>";
            $uploadOk = 1;
        } else {
            echo "<div class='alert alert-danger'>File is not an image.</div>";
            $uploadOk = 0;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "<div class='alert alert-danger'>Sorry, file already exists.</div>";
            $uploadOk = 0;
        }

        // Check file size (limit to 50000KB)
        if ($_FILES["fileToUpload"]["size"] > 50000000) {
            echo "<div class='alert alert-danger'>Sorry, your file is too large.</div>";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "<div class='alert alert-danger'>Sorry, only JPG, JPEG, PNG & GIF files are allowed.</div>";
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
                $sql = "INSERT INTO perangkat (name, file_name, file_path, time, jabatan)
                        VALUES ('$name', '$file_name', '$file_path', CURDATE(), '$jabatan')";

                if (mysqli_query($koneksi, $sql)) {
                    echo "<div class='alert alert-success'>The file ". $file_name. " has been uploaded.</div>";
                    echo "<img src='$file_path' alt='Uploaded Image' class='img-responsive' style='max-width: 500px;'><br>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . mysqli_error($koneksi) . "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Sorry, there was an error uploading your file.</div>";
            }
        }
    }
?>