<?php
session_start();
include '../../config/database.php';

// 🔐 Cek login dealer
if (!isset($_SESSION['dealer_id'])) {
    header("Location: login");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];

// =============================
// 📦 Ambil data pesanan dealer
// =============================
$query = "
    SELECT 
        o.id, 
        p.no_kabis, 
        p.no_oem, 
        p.nama_produk, 
        p.kategori, 
        p.brand_mobil, 
        p.deskripsi, 
        p.harga AS harga_publik, 
        COALESCE(dp.harga_dealer, p.harga * 0.9) AS harga_dealer,
        o.quantity, 
        o.total, 
        o.order_date, 
        o.status
    FROM orders o
    JOIN products p ON o.produk_id = p.id
    LEFT JOIN dealer_prices dp ON dp.produk_id = p.id AND dp.dealer_id = ?
    WHERE o.dealer_id = ?
    ORDER BY o.order_date DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $dealer_id, $dealer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .badge { font-size: 0.8rem; }
    .discount-text { font-size: 0.9rem; color: #28a745; font-weight: 600; }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-light border-end vh-100 p-3" style="width: 275px;">
    <div class="text-center mb-4">
      <img src="../assets/img/logo.webp" alt="Logo" height="70">
    </div>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="dashboard" class="nav-link"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a href="orders" class="nav-link active"><i class="bi bi-cart4 me-2"></i>Orders</a></li>
      <li class="nav-item"><a href="inventory" class="nav-link"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
      <li class="nav-item"><a href="pricing" class="nav-link"><i class="bi bi-cash-coin me-2"></i>Pricing & Billing</a></li>
      <li class="nav-item"><a href="support" class="nav-link"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Konten -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-dark">Daftar Pesanan</h3>
      <a href="order_add" class="btn btn-primary btn-sm">Tambah Pesanan</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Cari Pesanan</h5>
        <div class="mb-3">
          <input type="text" id="search_produk" class="form-control" placeholder="Cari pesanan ...">
        </div>

        <div class="table-responsive" id="orders_table">

        <table class="table table-bordered align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>ID Pesanan</th>
              <th>No. KABIS</th>
              <th>No. OEM</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th>Brand Mobil</th>
              <th>Deskripsi</th>
              <th>Harga Publik</th>
              <th>Harga Dealer</th>
              <th>Jumlah</th>
              <th>Total Diskon Dealer</th>
              <th>Total Harga</th>
              <th>Tanggal Pesanan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                  $diskon_per_item = $row['harga_publik'] - $row['harga_dealer'];
                  $total_diskon = $diskon_per_item * $row['quantity'];
                  $badgeClass = [
                    'Proses' => 'bg-warning text-dark',
                    'Dikirim' => 'bg-info text-white',
                    'Selesai' => 'bg-success'
                  ];
                ?>
                <tr>
                  <td><?= htmlspecialchars($row['id']) ?></td>
                  <td><?= htmlspecialchars($row['no_kabis']) ?></td>
                  <td><?= htmlspecialchars($row['no_oem']) ?></td>
                  <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                  <td><?= htmlspecialchars($row['kategori']) ?></td>
                  <td><?= htmlspecialchars($row['brand_mobil']) ?></td>
                  <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                  <td>Rp <?= number_format($row['harga_publik'], 0, ',', '.') ?></td>
                  <td>Rp <?= number_format($row['harga_dealer'], 0, ',', '.') ?></td>
                  <td><?= htmlspecialchars($row['quantity']) ?></td>
                  <td class="text-primary fw-semibold">Rp <?= number_format($total_diskon, 0, ',', '.') ?></td>
                  <td><strong>Rp <?= number_format($row['total'], 0, ',', '.') ?></strong></td>
                  <td><?= date('d M Y', strtotime($row['order_date'])) ?></td>
                  <td><span class="badge <?= $badgeClass[$row['status']] ?? 'bg-secondary' ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="14" class="text-muted">Belum ada pesanan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
  $("#search_produk").on("keyup", function(){
    let keyword = $(this).val();

    $.ajax({
      url: "search_pesanan.php",
      type: "POST",
      data: { keyword: keyword },
      success: function(response){
        $("#orders_table").html(response);
      }
    });
  });
});
</script>

</body>
</html>