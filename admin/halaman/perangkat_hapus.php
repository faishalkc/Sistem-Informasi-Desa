<?php include "session.php"?>
<?php
include "koneksi.php";

// Validasi dan bersihkan input $_GET['id']
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data dari tabel perangkat berdasarkan id
$query = "SELECT id, name, file_name, file_path FROM perangkat WHERE id='$id'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);

    // Pastikan data yang diperoleh sesuai dengan yang diharapkan
    if ($row) {
        $fileToDelete = $row['file_name'];
        $uploadDir = $row['file_path'];

        // Jalankan proses penghapusan file
        if (unlink($uploadDir)) {
            echo "File $fileToDelete berhasil dihapus.<br>";

            // Hapus data dari tabel perangkat setelah menghapus file
            $deleteQuery = "DELETE FROM perangkat WHERE id='$id'";
            if (mysqli_query($koneksi, $deleteQuery)) {
                echo "Data perangkat dengan ID $id berhasil dihapus dari database.";
            } else {
                echo "Gagal menghapus data dari database: " . mysqli_error($koneksi);
            }
        } else {
            echo "Gagal menghapus file $fileToDelete.";
        }
    } else {
        echo "Data perangkat dengan ID $id tidak ditemukan.";
    }
} else {
    echo "Query gagal dieksekusi: " . mysqli_error($koneksi);
}

// Redirect ke halaman perangkat setelah selesai
echo "<script>location='index.php?halaman=perangkat'</script>";

mysqli_close($koneksi); // Tutup koneksi database setelah selesai
?>
