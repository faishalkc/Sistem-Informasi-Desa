<?php
// Set path untuk menyimpan gambar
$uploadPath = $_SERVER['DOCUMENT_ROOT'] . '/assets/image/'; // Path tempat gambar akan disimpan
$allowedExts = array("jpg", "jpeg", "gif", "png"); // Ekstensi file yang diperbolehkan
$maxFileSize = 500 * 1024 * 1024; // Maksimum ukuran file (500MB)

// Pastikan ada file yang di-upload
if ($_FILES["file"]["error"] == UPLOAD_ERR_OK) {
    // Memeriksa ekstensi file
    $temp = explode(".", $_FILES["file"]["name"]);
    $extension = end($temp);
    if (in_array(strtolower($extension), $allowedExts)) {
        // Memeriksa ukuran file
        if ($_FILES["file"]["size"] <= $maxFileSize) {
            // Generate nama unik untuk file
            $uniqueName = uniqid() . '.' . $extension;
            // Pindahkan file yang di-upload ke direktori tujuan
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $uploadPath . $uniqueName)) {
                // Set response untuk TinyMCE
                $response = new stdClass();
                $response->location = '/assets/image/' . $uniqueName; // Path relatif untuk TinyMCE
                echo json_encode($response);
            } else {
                echo "Gagal menyimpan file.";
            }
        } else {
            echo "File terlalu besar. Maksimum ukuran file adalah " . ($maxFileSize / (1024 * 1024)) . "MB";
        }
    } else {
        echo "Format file tidak valid. Hanya file dengan ekstensi jpg, jpeg, gif, atau png yang diperbolehkan.";
    }
} else {
    echo "Terjadi kesalahan saat meng-upload file.";
}
?>
