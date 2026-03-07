<?php include "session.php"?>
<?php
    include "koneksi.php";
    $koneksi->query("DELETE FROM page where id='$_GET[id]'");
    echo "<script>location='index.php?halaman=page'</script>";
?>