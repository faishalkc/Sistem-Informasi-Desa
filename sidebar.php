<?php include "admin/koneksi.php"?>

<?php 
  $category = mysqli_query($koneksi, "SELECT category, COUNT(*) as total FROM post WHERE category <> '' GROUP BY category;");
  $latest = mysqli_query($koneksi, "SELECT id, title, time, image, CASE WHEN LOCATE('<img', content) > 0 AND LOCATE('src=\"', content, LOCATE('<img', content)) > 0 THEN SUBSTRING(content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5, LOCATE('\"', content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5) - LOCATE('src=\"', content, LOCATE('<img', content)) - 5) ELSE NULL END AS custom_image FROM post ORDER BY id DESC LIMIT 5;");
  
?>

<div class="right-section">
  <!--kategori-->
    <!--tiap2 kategori-->
      <?php
      $category_check = mysqli_query($koneksi, "SELECT DISTINCT category FROM post WHERE category <> '';");
      $start_checking = mysqli_fetch_array($category_check);
      if (isset($start_checking[0])) {
        echo '<div class="category-section">';
        echo '<div class="title-section">';
        echo 'Kategori';
        echo '</div>';
        echo '<div class="category-container">';
      }
        while ($category_list = mysqli_fetch_array($category)) {
          if (isset($category_list[0])) {
            echo '<div class="category-sub">';
            echo '<i class="fa fa-caret-right" aria-hidden="true"></i>';
            echo '<a href="/berita-desa?category=';
            echo $category_list[0];
            echo '">';
            echo ucfirst($category_list[0]);
            echo '</a>';
            echo ' (', $category_list[1] , ')';
            echo '</div>';
          } else {
            echo "";
          }
        }
        if (isset($start_checking[0])) {
          echo '</div>';
          echo '</div>';
        }
      ?>
  <!--newest berita-->
  <div class="last-news-section">
    <div style="display: flex;">
      <div class="title-section">
        Berita Terakhir
      </div>
      <div class="title-section-outside">
      </div>
    </div>
    <div class="last-news-container" >
      <!--tiap newest berita-->

      <?php
        while ($latest_list = mysqli_fetch_array($latest)) {
          echo '<div class="last-news" >';
          echo '<div class="pic-last-news" style="align-content: center;">';
          echo '<img src="';
          if (empty($latest_list[4])) {
            echo $latest_list[3];
          } else {
            echo $latest_list[4];
          }
          echo '">';
          echo '</div>';
          echo '<div class="description">';
          echo '<div class="title-last-news" style="font-weight: 600">';
          
          echo '<a href="/post?id=', $latest_list[0] , '">';
          echo $latest_list[1];
          echo '</a></div>';
          echo '<div class="date" style="font-size: 0.8em;"> ';
          echo '<i class="fa">&#xf073;</i>';
          echo $latest_list[2];
          echo '</div></div></div>';
        }
      ?>
    </div>
  </div>
</div>