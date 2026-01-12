<?php include "../templates/header-en.php"; ?>

<div class="container my-5">
  <div class="d-flex justify-content-center align-items-center mb-4">
    <h2>Our Product</h2>
    <!-- <a href="tambah_produk.php" class="btn btn-primary">+ Tambah Produk</a> -->
  </div>

  <div class="row g-4 justify-content-center">
    <?php
    $result = $conn->query("SELECT * FROM produk ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
          <div class="col-6 col-md-3 col-lg-2">
          <a href="detail_produk?id=' . $row['id'] . '" class="text-decoration-none text-dark">
            <div class="card h-100">
              <img src="uploads_produk/' . $row['gambar'] . '" class="card-img-top" alt="' . $row['nama'] . '">
              <div class="card-body">
                <h5 class="card-title">' . $row['nama'] . '</h5>
              </div>
              <div class="text-center mb-3">
                <a href="detail_produk?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Product Details</a>
              </div>
            </div>
          </div>';
      }
    } else {
      echo "<p class='text-center'>There are no product yet.</p>";
    }
    ?>
  </div>
</div>

<?php include "../templates/footer-en.php"; ?>