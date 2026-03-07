<?php include "admin/koneksi.php"?>

<?php 
  $news = mysqli_query($koneksi, "SELECT id, title, content, category, time, image FROM post WHERE id='$_GET[id]';");
  $row = mysqli_fetch_array($news)
?>

<?php
  $title = $row[1];
  $current_style='/custom/post.css';
  include 'header.php';

  // Handle search query
  $search_query = '';
  if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $search_query = " AND title LIKE '%$search%'";
  }
?>

<div class="container mt-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <?php 
        if ($row[3] !== '') {
          echo '<li class="breadcrumb-item"><a href="/berita-desa';
          echo "?category=" . $row[3] . '">';
          echo $row[3];
          echo '</a></li>';
        } else {echo '';}
        if (isset($_GET['id'])) {
          echo '<li class="breadcrumb-item"><a href="/post';
          echo "?id=" . $_GET['id'] . '">';
          echo $row[1];
          echo '</a></li>';
        } else {echo '';}
      ?>
    </ol>
  </nav>
  <div class="top-area">
    <!--TITLE PAGE-->
    <div class="top-title">
      <?php echo $row[1];?>
    </div>
    <!--Search Bar-->
    <div class="search-bar-container">
      <form method="GET" action="/berita-desa">
        <input class="search-bar" type="text" name="search" placeholder="Pencarian Berita..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button class="search-button" type="submit">
          <i style="font-size:24px" class="fa">&#xf002;</i>
        </button>
      </form>
    </div>
  </div>

  <!--Area berita-->
  <div class="content-area">
    <div class="left-section">
      <div class="post-information">
        <!--tanggal berita-->
        <div class="date">
          <i style="font-size:24px" class="fa">&#xf073;</i>
          <?php echo $row[4];?>
        </div>
        <div class="person">
          <!--admin post-->
          <i style="font-size:24px" class="fa">&#xf007;</i>
          Admin
        </div>
        <?php
          if ($row[3] !== '') {
            echo '<div class="tag">';
            echo '<i style="font-size:24px" class="fa">&#xf02b;</i>';
            echo $row[3];
            echo '</div>';
          }
        ?>
      </div>
      <div class="pic" style="flex:1;">
        <?php
          if ($row[5] !== '') {
            echo '<img style="width: 100%" src="', $row[5],'" >';
          }
        ?>
      </div>
      <!--isi berita-->
      <div class="description">
        <?php echo $row[2];?>
        <h3>Berikan Komentar</h3>
        <div class="fb-comments" data-href="<?php echo 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>" data-width="100%" data-numposts="5"></div>
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v14.0"></script>
        <style>
          .fb-comments, .fb-comments iframe[style] {
            width: 100% !important;
            min-height: 300px !important;
            height: calc(auto + 300px) !important;
          }
        </style>
      </div>
    </div>

    <?php include 'sidebar.php'?>

  </div>
</div>

<?php include 'footer.php'?>
