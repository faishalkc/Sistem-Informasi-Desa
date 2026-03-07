<!-- Footer -->
<footer class="bg-primary text-white py-4" style="background-color: #0088cc !important;">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
      <h5><a href="/page?id=1" style="text-decoration: none;color:white">Tentang Kami ></a></h5>
        <p>Desa yang memiliki karakteristik yang mirip dengan kebanyakan desa di daerah pedesaan Indonesia, dengan mayoritas penduduknya bermata pencaharian sebagai petani dan peternak. Desa ini juga memiliki potensi sumber daya alam yang dapat dikembangkan serta kehidupan masyarakat yang didukung oleh keberagaman budaya dan tradisi lokal.</p>
      </div>
      <div class="col-md-4">
        <h5><a href="/wilayah-lokasi" style="text-decoration: none;color:white">Wilayah Desa ></a></h5>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63836.9671162621!2d109.27409295!3d-0.11384194999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d5c85273caac1%3A0xa64431c7bcceff75!2sPunggur%20Kecil%2C%20Kec.%20Sungai%20Kakap%2C%20Kabupaten%20Kubu%20Raya%2C%20Kalimantan%20Barat!5e0!3m2!1sid!2sid!4v1719601648442!5m2!1sid!2sid" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <div class="col-md-4">
      <h5><a href="/wilayah-lokasi" style="text-decoration: none;color:white">Lokasi Desa ></a></h5>
        <p>
          Jalan Pelita 3, RT 034, RW 011<br />
          Kecamatan Sungai Kakap, Kabupaten Kubu Raya, Provinsi Kalimantan Barat<br />
          Kode Pos 78381<br /><br />
          <i class="fas fa-envelope"></i> Email: pemdespunggurkecil@gmail.com<br />
          <i class="fas fa-phone-alt"></i> Phone: 0812-5580-1381
        </p>
        <div>
        <button class="medsos-button">
          <a href="https://www.facebook.com/desapunggurkecil/"><i class="fab fa-facebook" aria-hidden="true"></i></a>
        </button>
        <button class="medsos-button">
          <a href="https://www.youtube.com/"><i class="fab fa-youtube" aria-hidden="true"></i></a>
        </button>
        <button class="medsos-button">
          <a href="https://instagram.com"><i class="fab fa-instagram" aria-hidden="true"></i></a>
        </button>
        <button class="medsos-button">
          <a href="https://api.whatsapp.com/send/?phone=6281255801381&text&type=phone_number&app_absent=0"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
        </button>
        </div>
      </div>
    </div>
    <div class="text-center mt-3">
      <p>&copy; <span id="currentYear"></span> Desa Punggur Kecil. All rights reserved.</p>
    </div>
  </div>
</footer>

<script>
  document.getElementById('currentYear').textContent = new Date().getFullYear();
</script>

<script>
  // Ambil data dari PHP menggunakan AJAX
  fetch('visitor_counter.php')
    .then(response => response.json())
    .then(data => {
      document.getElementById('visitsToday').textContent = data.today;
      document.getElementById('visitsYesterday').textContent = data.yesterday;
      document.getElementById('totalVisits').textContent = data.total;
    })
    .catch(error => console.error('Error fetching visitor data:', error));
</script>

<script>
  // Mendapatkan informasi dari ipinfo.io
  fetch('https://ipinfo.io/json')
    .then(response => response.json())
    .then(data => {
      document.getElementById('provider').textContent = data.org || 'Tidak diketahui';
      document.getElementById('ipAddress').textContent = data.ip || 'Tidak diketahui';
      document.getElementById('lokasi').textContent = `${data.city || 'Unknown City'}, ${data.region || 'Unknown Region'}, ${data.country || 'Unknown Country'}`;
    })
    .catch(error => {
      console.error('Error fetching IP info:', error);
    });
</script>

</body>
</html>