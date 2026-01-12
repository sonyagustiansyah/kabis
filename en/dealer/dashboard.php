<?php
session_start();
if (!isset($_SESSION['dealer_id'])) {
  header("Location: login");
  exit;
}

include "../../config/database.php"; // koneksi ke database

$dealer_id = $_SESSION['dealer_id'];
$dealer_name = $_SESSION['dealer_name'] ?? "Dealer";

// ==========================
// 1️⃣ Ambil Ringkasan Data
// ==========================
$summary = [
  'orders' => 0,
  'shipping' => 0,
  'promos' => 0,
  'low_stock' => 0
];

// Jumlah pesanan dalam 7 hari terakhir
$q1 = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE dealer_id='$dealer_id' AND order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$summary['orders'] = $q1 ? $q1->fetch_assoc()['total'] : 0;

// Jumlah pengiriman aktif
$q2 = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE dealer_id='$dealer_id' AND status='Sent'");
$summary['shipping'] = $q2 ? $q2->fetch_assoc()['total'] : 0;

// Jumlah promo aktif
$q3 = $conn->query("SELECT COUNT(*) AS total FROM promo WHERE status='active'");
$summary['promos'] = $q3 ? $q3->fetch_assoc()['total'] : 0;

// Jumlah produk stok menipis
$q4 = $conn->query("SELECT COUNT(*) AS total FROM products WHERE stok < 20");
$summary['low_stock'] = $q4 ? $q4->fetch_assoc()['total'] : 0;

// ==========================
// 2️⃣ Ambil Pesanan Terbaru
// ==========================
$orders = [];
$result_orders = $conn->query("
  SELECT o.id, o.order_date, p.nama_produk, o.status 
  FROM orders o
  JOIN products p ON o.produk_id = p.id
  WHERE o.dealer_id='$dealer_id'
  ORDER BY o.order_date DESC
  LIMIT 5
");
if ($result_orders && $result_orders->num_rows > 0) {
  $orders = $result_orders->fetch_all(MYSQLI_ASSOC);
}

// ==========================
// 3️⃣ Ambil Promo Terbaru
// ==========================
$promos = [];
$result_promos = $conn->query("SELECT judul, deskripsi FROM promo WHERE status='active' ORDER BY tanggal_mulai DESC LIMIT 5");
if ($result_promos && $result_promos->num_rows > 0) {
  $promos = $result_promos->fetch_all(MYSQLI_ASSOC);
}

// ==========================
// 4️⃣ Ambil Info Stok Produk
// ==========================
$products = [];
$result_products = $conn->query("SELECT nama_produk, stok FROM products ORDER BY stok ASC LIMIT 5");
if ($result_products && $result_products->num_rows > 0) {
  $products = $result_products->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .card { border: none; border-radius: 10px; }
    .card h5 { font-size: 1rem; }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-light border-end vh-100 p-3" style="width: 220px;">
    <div class="text-center mb-4">
      <img src="../assets/img/logo.webp" alt="Logo" height="70">
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="dashboard" class="nav-link active"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a href="orders" class="nav-link"><i class="bi bi-cart4 me-2"></i>Orders</a></li>
      <li class="nav-item"><a href="inventory" class="nav-link"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
      <li class="nav-item"><a href="pricing" class="nav-link"><i class="bi bi-cash-coin me-2"></i>Pricing & Billing</a></li>
      <li class="nav-item"><a href="support" class="nav-link"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-dark">Welcome, <?= htmlspecialchars($dealer_name); ?></h3>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <i class="bi bi-cart4 text-primary fs-1 mb-2"></i>
          <h5>Latest Orders</h5>
          <h2><?= $summary['orders']; ?></h2>
          <p class="text-muted small mb-0">In the last 7 days</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <i class="bi bi-truck text-success fs-1 mb-2"></i>
          <h5>Delivery Status</h5>
          <h2><?= $summary['shipping']; ?></h2>
          <p class="text-muted small mb-0">On delivery</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <i class="bi bi-megaphone text-warning fs-1 mb-2"></i>
          <h5>Promotions & Discounts</h5>
          <h2><?= $summary['promos']; ?></h2>
          <p class="text-muted small mb-0">Active currently</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
          <h5>Stock is running low</h5>
          <h2><?= $summary['low_stock']; ?></h2>
          <p class="text-muted small mb-0">Needs restock</p>
        </div>
      </div>
    </div>

    <!-- Tables Section -->
    <div class="row g-4">
      <!-- Pesanan Terbaru -->
      <div class="col-lg-12">
        <div class="card shadow-sm p-3">
          <h5 class="fw-semibold mb-3"><i class="bi bi-clock-history me-2"></i>Latest Orders</h5>
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>No.</th>
                <th>Date</th>
                <th>Product</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($orders)): ?>
                <tr><td colspan="4" class="text-center text-muted">No orders yet.</td></tr>
              <?php else: ?>
                <?php foreach ($orders as $i => $o): ?>
                  <tr>
                    <td><?= $i + 1; ?></td>
                    <td><?= date('d M Y', strtotime($o['order_date'])); ?></td>
                    <td><?= htmlspecialchars($o['nama_produk']); ?></td>
                    <td><span class="badge bg-<?=
                      $o['status'] === 'Selesai' ? 'success' :
                      ($o['status'] === 'Dikirim' ? 'primary' : 'warning text-dark');
                    ?>"><?= htmlspecialchars($o['status']); ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
          <div class="text-center">
            <a href="orders" class="btn btn-sm btn-primary mt-2 w-25">View All Orders</a>
          </div>
        </div>
      </div>

      <!-- Notifikasi Promo -->
      <div class="col-lg-12">
        <div class="card shadow-sm p-3">
          <h5 class="fw-semibold mb-3"><i class="bi bi-megaphone me-2"></i>Latest Promos & Discounts</h5>
          <ul class="list-group list-group-flush">
            <?php if (empty($promos)): ?>
              <li class="list-group-item text-muted">There are no active promotions.</li>
            <?php else: ?>
              <?php foreach ($promos as $p): ?>
                <li class="list-group-item">🔥 <strong><?= htmlspecialchars($p['judul']); ?></strong><br>
                <small><?= htmlspecialchars($p['deskripsi']); ?></small></li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
      </div>

      <!-- Info Stok Cepat -->
      <div class="col-12">
        <div class="card shadow-sm p-3">
          <h5 class="fw-semibold mb-3"><i class="bi bi-box-seam me-2"></i>Quick Stock Info</h5>
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>Product</th>
                <th>Stock</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
                <tr><td colspan="3" class="text-center text-muted">No product data.</td></tr>
              <?php else: ?>
                <?php foreach ($products as $p): ?>
                  <tr>
                    <td><?= htmlspecialchars($p['nama_produk']); ?></td>
                    <td><?= $p['stok']; ?></td>
                    <td><span class="badge bg-<?=
                      $p['stok'] == 0 ? 'danger' :
                      ($p['stok'] < 20 ? 'warning text-dark' : 'success');
                    ?>"><?= $p['stok'] == 0 ? 'Habis' : ($p['stok'] < 20 ? 'Thinning' : 'Available'); ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>