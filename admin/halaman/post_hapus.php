<?php include "session.php"?>
<?php
    include "koneksi.php";
    $koneksi->query("DELETE FROM post where id='$_GET[id]'");
    echo "<script>location='index.php?halaman=post'</script>";
?>