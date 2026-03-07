<?php include "admin/koneksi.php"?>
<?php
    $title = 'Wilayah & Lokasi';
    $current_style='/custom/wilayah-lokasi.css';
    include 'header.php';
?>

<div class="container mt-3 mb-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item"><a href="/wilayah-lokasi">Wilayah & Lokasi</a></li>
    </ol>
    <h2 class="mb-4">Wilayah & Lokasi</h2>
  </nav>

  <div class="Wilayah-Container">
    <div class="Wilayah-Map-Container" style="flex:1;">

      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63836.9671162621!2d109.27409295!3d-0.11384194999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d5c85273caac1%3A0xa64431c7bcceff75!2sPunggur%20Kecil%2C%20Sungai%20Kakap%2C%20Kubu%20Raya%20Regency%2C%20West%20Kalimantan!5e0!3m2!1sen!2sid!4v1720093582077!5m2!1sen!2sid"
        max-width="100%" width="auto" height="auto" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="Wilayah-Description" style="flex: 1;">
      <table class="table text-center">
        <thead>
          <tr>
            <th colspan="3">Wilayah Desa</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Kode PUM</td>
            <td>:</td>
            <td>6112092009</td>
          </tr>
          <tr>
            <td>Tahun Pembentukan</td>
            <td>:</td>
            <td>2007</td>
          </tr>
          <tr>
            <td>Dasar Hukum</td>
            <td>:</td>
            <td>-</td>
          </tr>
          <tr>
            <td>Tipologi</td>
            <td>:</td>
            <td>-</td>
          </tr>
          <tr>
            <td>Klasifikasi</td>
            <td>:</td>
            <td>-</td>
          </tr>
          <tr>
            <td>Kategori</td>
            <td>:</td>
            <td>-</td>
          </tr>
          <tr>
            <td>Luas Wilayah</td>
            <td>:</td>
            <td>- ha</td>
          </tr>
          <tr>
            <td>Batas Sebelah Utara</td>
            <td>:</td>
            <td>Desa Utara</td>
          </tr>
          <tr>
            <td>Batas Sebelah Selatan</td>
            <td>:</td>
            <td>Desa Selatan</td>
          </tr>
          <tr>
            <td>Batas Sebelah Timur</td>
            <td>:</td>
            <td>Desa Timur</td>
          </tr>
          <tr>
            <td>Batas Sebelah Barat</td>
            <td>:</td>
            <td>Desa Barat</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="Kantor-Desa-Container">
    <div class="Kantor-Desa-Map-Container" style="flex:1;">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.8072300851413!2d109.26708267473059!3d-0.13509273545082826!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d5cb1b8442fe3%3A0xa6504a64b2b90263!2sKantor%20Desa%20Punggur%20Kecil!5e0!3m2!1sen!2sid!4v1720093687970!5m2!1sen!2sid"
        max-width="100%" width="auto" height="auto" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="Kantor-Desa-Description" style="flex:1;">
      <div>
        <table class="table text-center">
          <thead>
            <tr>
              <th colspan="3">Lokasi Kantor Desa</th>
            </tr>
          </thead>
          <tbody>
            <tr style=>
              <td>Alamat</td>
              <td>:</td>
              <td>Jalan Pelita 3</td>
            </tr>
            <tr>
              <td>Desa</td>
              <td>:</td>
              <td>Punggur Kecil</td>
            </tr>
            <tr>
              <td>Kecamatan</td>
              <td>:</td>
              <td>Sungai Kakap</td>
            </tr>
            <tr>
              <td>Kabupaten</td>
              <td>:</td>
              <td>Kubu Raya</td>
            </tr>
            <tr>
              <td>Kodepos</td>
              <td>:</td>
              <td>78381</td>
            </tr>
            <tr>
              <td>Telepon</td>
              <td>:</td>
              <td>0812-5580-1381</td>
            </tr>
            <tr>
              <td>Email</td>
              <td>:</td>
              <td>pemdespunggurkecil@gmail.com</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php';?>