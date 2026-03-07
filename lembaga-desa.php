<?php include "admin/koneksi.php"?>
<?php
  $title = 'Lembaga Desa';
  $current_style='/custom/lembaga-desa.css';
  include 'header.php';
?>

<div class="container mt-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="">Lembaga Desa</a></li>
    </ol>
  </nav>
  <h2 class="mb-4">Lembaga Desa</h2>

    <div class="custom-card mb-5" style="padding-bottom: 0px;">
      <div class="row">
        <div class="table-responsive mb-3" style="border-top: none !important">
          <table class="table text-left" style="margin-bottom: 0px;">
            <tbody>
              <tr>
                <td class="title">Nama Lembaga </td>
                <td class="title">Alamat Kantor</td>
                <td class="title"></td>
              </tr>

              <?php
                $lembaga = mysqli_query($koneksi, "SELECT * FROM lembaga;");
                while ($row = mysqli_fetch_array($lembaga)) {
                    echo '<tr>';
                    echo '<td>';
                    echo '<div><strong>';
                    echo $row[1];
                    echo '</strong></div>';
                    echo '<div class="type">';
                    echo $row[2];
                    echo '</div>';
                    echo '</td>';
                    echo '<td>';
                    echo $row[3];
                    echo '</td>';
                    echo '<td>';
                    echo '<img src="', $row[4], '"';
                    echo '</td>';
                    echo '</tr>';
                }
              ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
</div>

<?php include 'footer.php'?>