<!--<?php include __DIR__ . "/../config/database.php"; ?>-->

<?php
include "../config/database.php";

// Jika form pencarian dikirim
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
  $keyword = trim($_GET['q']);

  // Cek apakah ada produk dengan kata kunci tsb
  $stmt = $conn->prepare("
      SELECT produk_id 
      FROM detail_produk 
      WHERE brand_mobil LIKE ? 
         OR nama_mobil LIKE ? 
         OR no_kabis LIKE ? 
         OR no_oem LIKE ?
      LIMIT 1
  ");
  $searchTerm = "%$keyword%";
  $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Redirect ke halaman detail produk dengan parameter search
    header("Location: /id/detail_produk.php?id=" . $row['produk_id'] . "&search=" . urlencode($keyword));
    exit;
  } else {
    // Jika tidak ada hasil, tetap redirect ke halaman detail_produk tanpa id spesifik
    header("Location: /id/detail_produk.php?search=" . urlencode($keyword));
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kabis Indonesia</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="/id/assets/img/logo.webp">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Custom CSS -->
  <link href="/id/assets/css/style.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand" href="/id/index">
        <img src="/id/assets/img/logo.webp" alt="Kabis Automotive Parts" height="100">
      </a>

      <!-- Hamburger (Mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/id/index">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/index#tentang">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/index#brand">Brand Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/produk">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/artikel">Artikel</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/hubungi">Hubungi Kami</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/id/find_dealer"><i class="bi bi-pin-map"></i> Temukan Dealer</a></li>
          <li class="nav-item"><a class="nav-link" href="/id/dealer/login"><i class="bi bi-box-arrow-in-right"></i> Login Dealer</a></li>
        </ul>

        <!-- Dropdown Bahasa -->
        <div class="d-flex ms-2">
          <select class="form-select text-light bg-primary border-0" aria-label="Pilih Bahasa" onchange="location = this.value;">
            <option value="/id/index.php" selected>ID</option>
            <option value="/en/index.php">EN</option>
            <!--<option value="/my/index.php">MY</option>-->
            <!--<option value="/ch/index.php">CH</option>-->
            <!--<option value="/th/index.php">TH</option>-->
            <!--<option value="/vn/index.php">VN</option>-->
          </select>
        </div>
      </div>
    </div>
  </nav>