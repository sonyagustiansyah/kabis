<?php include "../templates/header.php"; ?>

<!-- 🔍 Pencarian Produk -->
<section class="bg-light py-4 border-bottom">
  <div class="container">
    <form method="get" class="d-flex justify-content-center" style="max-width:600px; margin:auto;">
      <input type="text" name="q" class="form-control me-2"
             placeholder="Cari produk berdasarkan mobil, No. OEM, atau No. Kabis ..." 
             required>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-search"></i>
      </button>
    </form>
  </div>
</section>

<!-- Section 1: Carousel -->
<?php include "../templates/carousel.php"; ?>

<!-- Section 2: Tentang Kami -->
<section id="tentang" class="bg-light py-5">
  <div class="container text-center">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="/id/assets/img/tentang.jpeg" alt="About" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6 text-center">
          <h2 class="mb-4">Tentang Kami</h2>
        <p class="text-start">KABIS adalah merek aftermarket independen yang menghadirkan suku cadang otomotif berkualitas tinggi untuk pasar global. Dengan pengalaman panjang di industri otomotif, KABIS fokus pada pengembangan sistem rem dan kopling untuk kendaraan penumpang maupun kendaraan niaga.</p>
        <p class="text-start">Setiap produk KABIS dirancang dengan standar internasional untuk memastikan keamanan, daya tahan, dan performa maksimal. Diproduksi di fasilitas bersertifikasi IATF16949 dan ISO14001, KABIS menjamin kualitas terbaik dalam setiap tahap produksi.</p>
        <p class="text-start">Melalui inovasi berkelanjutan dan kemitraan global, KABIS terus tumbuh sebagai merek terpercaya yang menghadirkan solusi rem dan kopling unggulan bagi industri otomotif di seluruh dunia.</p>
      </div>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
          <div class="card text-center shadow-sm" style="width: 10rem;">
            <img class="card-img" src="/id/assets/img/catalogue.webp" alt="Catalogue">
            <div class="card-body">
              <h6 class="card-title">Catalogue</h6>
              <a href="/id/assets/pdf/catalogue.pdf" class="btn btn-primary btn-sm" download>Download</a>
            </div>
          </div>
          <div class="card text-center shadow-sm" style="width: 10rem;">
            <img class="card-img" src="/id/assets/img/company_profile.webp" alt="Company Profile">
            <div class="card-body">
              <h6 class="card-title">Company</h6>
              <a href="/id/assets/pdf/company_profile.pdf" class="btn btn-primary btn-sm" download>Download</a>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>

<!-- Section 3: Brand Kami -->
<section id="brand" class="py-5">
  <div class="container text-center">
    <h2 class="mb-4">Brand Kami</h2>
    <div class="row g-4 justify-content-center align-items-center">
      <?php
      $brands = ['lexus', 'toyota', 'mazda', 'hyundai', 'kia'];
      foreach ($brands as $b) {
        echo '<div class="col-4 col-md-2"><img src="/id/assets/img/' . $b . '.webp" class="img-fluid grayscale-hover" alt="' . ucfirst($b) . '"></div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Section 4: Produk -->
<section id="produk" class="bg-light py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2>Produk Kami</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      include "../config/database.php";
      $result = $conn->query("SELECT * FROM produk ORDER BY created_at DESC LIMIT 5");
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="/id/detail_produk?id=' . $row['id'] . '" class="text-decoration-none text-dark">
              <div class="card h-100 shadow-sm border-0 hover-card">
                <img src="/id/uploads_produk/' . $row['gambar'] . '" class="card-img-top" alt="' . htmlspecialchars($row['nama']) . '">
                <div class="card-body text-center">
                  <h6 class="card-title">' . htmlspecialchars($row['nama']) . '</h6>
                </div>
                <div class="text-center mb-3">
                    <a href="/id/detail_produk?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Detail Produk</a>
                </div>
              </div>
            </a>
          </div>';
        }
      } else {
        echo "<p class='text-center'>Belum ada produk.</p>";
      }
      ?>
    </div>
    <div class="text-center mt-4">
      <a href="/id/produk" class="btn btn-primary">Lihat Semua Produk</a>
    </div>

    <!-- Assembly Group -->
    <hr class="my-5">
    <h2 class="text-center mb-4">Produk Grup</h2>

    <div class="row justify-content-center g-4">
      <?php
      $kategori_res = $conn->query("SELECT DISTINCT kategori FROM produk ORDER BY kategori ASC");
      if ($kategori_res->num_rows > 0) {
        while ($kat = $kategori_res->fetch_assoc()) {
          $kategori = htmlspecialchars($kat['kategori']);
          $kategori_url = urlencode($kat['kategori']);

          $img_q = $conn->query("SELECT gambar FROM produk WHERE kategori='{$kat['kategori']}' AND gambar IS NOT NULL LIMIT 1");
          $img_r = $img_q->fetch_assoc();
          $gambar = $img_r ? '/id/uploads_produk/' . $img_r['gambar'] : 'assets/img/no-image.webp';

          $produk_q = $conn->query("SELECT nama FROM produk WHERE kategori='{$kat['kategori']}' LIMIT 4");

          echo '
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card h-100 border-0 shadow-sm kategori-card">
              <a href="/id/detail_produk_by_kategori?kategori=' . $kategori_url . '" class="text-decoration-none text-dark">
                <img src="' . $gambar . '" class="card-img-top" alt="' . $kategori . '">
                <div class="card-body">
                  <h5 class="card-title text-center mb-3">' . $kategori . '</h5>
                  <ul class="list-unstyled small text-muted">';
                  if ($produk_q->num_rows > 0) {
                    while ($p = $produk_q->fetch_assoc()) {
                      echo '<li>• ' . htmlspecialchars($p['nama']) . '</li>';
                    }
                  } else {
                    echo '<li><em>Tidak ada produk</em></li>';
                  }
          echo '    </ul>
                  <div class="text-center mt-3">
                    <a href="/id/detail_produk_by_kategori?kategori=' . $kategori_url . '" class="btn btn-primary btn-sm">Lihat Produk</a>
                  </div>
                </div>
              </a>
            </div>
          </div>';
        }
      } else {
        echo '<p class="text-center text-muted">Belum ada grup produk.</p>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Section 5: Artikel -->
<section id="artikel" class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2>Artikel</h2>
    </div>
    <div class="row g-4">
      <?php
      $result = $conn->query("SELECT * FROM artikel ORDER BY created_at DESC LIMIT 4");
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="col-6 col-sm-4 col-md-3 col-lg-3">
            <a href="/id/detail_artikel?id=' . $row['id'] . '" class="text-decoration-none text-dark">
              <div class="card h-100 shadow-sm border-0 hover-card">
                <img src="/id/uploads_artikel/' . $row['gambar'] . '" class="card-img-top" alt="' . htmlspecialchars($row['judul']) . '">
                <div class="card-body">
                  <h5 class="card-title">' . htmlspecialchars($row['judul']) . '</h5>
                  <p class="card-text text-muted">' . substr(strip_tags($row['konten']), 0, 80) . '...</p>
                </div>
                <div class="text-center mb-3">
                    <a href="/id/detail_artikel?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>
              </div>
            </a>
          </div>';
        }
      } else {
        echo "<p class='text-center'>Belum ada artikel.</p>";
      }
      ?>
    </div>
    <div class="text-center mt-4">
      <a href="/id/artikel" class="btn btn-primary">Lihat Semua Artikel</a>
    </div>
  </div>
</section>

<!-- Section 6: Navigasi -->
<section id="navigasi" class="bg-light py-5">
    <div class="container">
      <div class="row">
        <div class="col-md-3 mb-3">
          <img src="/id/assets/img/logo.webp" alt="Kabis Automotive Parts" loading="lazy" style="height: 100px;" />
        </div>
        <div class="col-md-4 mb-3">
          <h5 style="font-size: 24px;">Navigasi</h5>
          <ul class="list-unstyled">
            <li style="font-size: 14px;"><a href="/id/index">Beranda</a></li>
            <li style="font-size: 14px;"><a href="/id/index#tentang">Tentang Kami</a></li>
            <li style="font-size: 14px;"><a href="/id/index#brand">Brand Kami</a></li>
            <li style="font-size: 14px;"><a href="/id/produk">Produk</a></li>
            <li style="font-size: 14px;"><a href="/id/artikel">Artikel</a></li>
            <li style="font-size: 14px;"><a href="/id/hubungi">Hubungi Kami</a></li>
          </ul>
        </div>
        <div class="col-md-5 mb-3">
          <h5 style="font-size: 24px;">Hubungi Kami</h5>
          <!--<p>-->
          <!--  <img src="/id/assets/img/Gmail.png" alt="Gmail Kabis" loading="lazy" style="width: 30px; height: 30px;">-->
          <!--  <a href="#" target="_blank"></a>-->
          <!--</p>-->
          <!--<p>-->
          <!--  <img src="/id/assets/img/Whatsapp.png" alt="WhatsApp Kabis" loading="lazy" style="width: 30px; height: 30px;">-->
          <!--  <a href="#" target="_blank"></a>-->
          <!--</p>-->
          <!--<p>-->
          <!--  <img src="/id/assets/img/Instagram.png" alt="Instagram Kabis" loading="lazy" style="width: 30px; height: 30px;">-->
          <!--  <a href="#" target="_blank"></a>-->
          <!--</p>-->
          <p>
            <img src="/id/assets/img/Alamat.png" alt="Alamat Kabis" loading="lazy" style="width: 30px; height: 30px;">
            <a href="https://maps.app.goo.gl/3qqeSiooQg7oTZY96" target="_blank">Kw. Industri Pulogadung, Jl. Pulo Kambing II, RT.12/RW.4, Jatinegara, Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13920</a>
          </p>
        </div>
      </div>
    </div>
</section>

<?php include "../templates/footer.php"; ?>