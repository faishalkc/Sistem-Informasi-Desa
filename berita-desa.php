<?php include "admin/koneksi.php"?>
<?php
  if (isset($_GET['category'])) {
    $title = ucfirst($_GET['category']);
  } else {
    $title = 'Berita Desa';
  }
  $current_style='/custom/berita-desa.css';
  include 'header.php';

  // Pagination setup
  $per_page = 5; // Jumlah berita per halaman
  if (isset($_GET['page'])) {
    $page = (int)$_GET['page'];
  } else {
    $page = 1;
  }
  $start_from = ($page-1) * $per_page;

  // Fetch total records
  $where_clause = '';
  if (isset($_GET['category'])) {
    $where_clause .= " WHERE category='$_GET[category]'";
  }
  if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    if (!empty($where_clause)) {
      $where_clause .= " AND title LIKE '%$search%'";
    } else {
      $where_clause .= " WHERE title LIKE '%$search%'";
    }
  }

  $total_records_query = "SELECT COUNT(*) FROM post" . $where_clause;
  $total_records_result = mysqli_query($koneksi, $total_records_query);
  $total_records = mysqli_fetch_array($total_records_result)[0];
  $total_pages = ceil($total_records / $per_page);

  // Fetch records for current page
  $news_query = "SELECT id, title, LEFT(REGEXP_REPLACE(REGEXP_REPLACE(content, '<[^>]*>', ''), '[ ]+', ' '), 170) as content, category, time, image, CASE WHEN LOCATE('<img', content) > 0 AND LOCATE('src=\"', content, LOCATE('<img', content)) > 0 THEN SUBSTRING(content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5, LOCATE('\"', content, LOCATE('src=\"', content, LOCATE('<img', content)) + 5) - LOCATE('src=\"', content, LOCATE('<img', content)) - 5) ELSE NULL END AS custom_image FROM post" . $where_clause . " ORDER BY id DESC LIMIT $start_from, $per_page";
  $news = mysqli_query($koneksi, $news_query);
?>

<div class="container mt-3 mb-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/berita-desa<?php 
        if (isset($_GET['category'])) {
          echo "?category=" . $_GET['category'];
        }
      ?>">
          <?php if (isset($_GET['category'])) {
        echo ucfirst($_GET['category']);
        } else {echo 'Berita';} ?>
        </a></li>
    </ol>
  </nav>
  <div class="top-area">
    <!--TITLE PAGE-->
    <div class="top-title">
      <?php if (isset($_GET['category'])) {
        echo strtoupper($_GET['category']);
        } else {echo 'BERITA';} ?>
    </div>
    <!--Search Bar-->
    <div class="search-bar-container">
      <form method="GET" action="">
        <input class="search-bar" type="text" name="search" placeholder="Pencarian Berita...">
        <button class="search-button" type="submit">
          <i class="fa">&#xf002;</i>
        </button>
      </form>
    </div>
  </div>

  <!--Area berita-->
  <div class="content-area">
    <div class="left-section">
      <!--tiap berita-->
      <div class="news-container">
        <?php
          while ($row = mysqli_fetch_array($news)) {
            echo '<div class="news">';
            
            echo '<div class="pic-container" >';
            echo '<div class="pic">';
            echo '<img style="width: 100%" src="';
            if (empty($row['image'])) {
              echo $row['custom_image'];
            } else {
              echo $row['image'];
            }
            echo '">';
            echo '<!--tanggal berita-->';
            echo '<div class="date-overlay">';
            echo $row['time'];
            echo '</div>';
            echo '</div>';
            echo '</div>';
            
            echo '<div class="description-container">';
            
            echo '<!--judul berita-->';
            echo '<div class="title-news">';
            echo '<a href="/post?id=', $row['id'], '">';
            echo '<strong>';
            echo $row['title'];
            echo '</strong></a></div>';
            echo '<div class="post-information">';
            
            echo '<div class="person">';
            echo '<i  class="fa">&#xf007;</i>';
            echo 'Admin';
            echo '</div>';
            echo '<div class="tag">';
            echo '<i  class="fa">&#xf02b;</i>';
            echo $row['category'];
            echo '</div>';
            echo '</div>';
            echo '<div class="description">';
            echo $row['content'];
            echo '... ';
            echo '<button class="selanjutnya-button"><div class="selanjutnya-button-inside">selanjutnya <i class="fa fa-caret-right" aria-hidden="true"></i></div></button>';
            echo '</div></div></div>';
          }
        ?>
      </div>
      <!-- Pagination links -->
      <nav aria-label="Page navigation">
        <ul class="pagination">
          <?php
            for ($i = 1; $i <= $total_pages; $i++) {
              echo '<li class="page-item';
              if ($i == $page) {
                echo ' active';
              }
              echo '"><a class="page-link" href="?page=' . $i;
              if (isset($_GET['category'])) {
                echo '&category=' . $_GET['category'];
              }
              if (isset($_GET['search'])) {
                echo '&search=' . $_GET['search'];
              }
              echo '">' . $i . '</a></li>';
            }
          ?>
        </ul>
      </nav>

      <?php include 'media-social.php'?>

    </div>

    <?php include 'sidebar.php'?>
  </div>

</div>

<?php include 'footer.php'?>
