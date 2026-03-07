<?php include "admin/koneksi.php"?>

<?php 
  $news = mysqli_query($koneksi, "SELECT id, title, content, time FROM page WHERE id='$_GET[id]';");
  $row = mysqli_fetch_array($news)
?>

<?php
  $title = $row[1];
  $current_style='/custom/page.css';
  include 'header.php';
?>

<div class="container mt-3">
  <div class="top-area">
    <!--TITLE PAGE-->
    <div class="top-title">
      <?php echo $row[1];?>
    </div>
  </div>

  <!--Area berita-->
  <div class="content-area">
    <div class="left-section">
      <!--isi berita-->
      <div class="description">
        <?php echo $row[2];?>

      </div>

    </div>
  </div>
</div>

<?php include 'footer.php'?>