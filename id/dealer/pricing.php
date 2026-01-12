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
// 1️⃣ Harga Khusus Dealer
// =============================
$sql_prices = "
    SELECT 
        p.id, p.nama_produk, p.kategori, 
        p.harga AS harga_publik,
        COALESCE(dp.harga_dealer, p.harga * 0.9) AS harga_dealer
    FROM products p
    LEFT JOIN dealer_prices dp ON dp.produk_id = p.id AND dp.dealer_id = ?
    ORDER BY p.nama_produk ASC
";
$stmt_prices = $conn->prepare($sql_prices);
$stmt_prices->bind_param("i", $dealer_id);
$stmt_prices->execute();
$prices = $stmt_prices->get_result();

// =============================
// 2️⃣ Daftar Tagihan & Pembayaran
// =============================
$sql_billing = "
    SELECT 
        id, total_tagihan, tanggal_tagihan, due_date, total_dibayar, status
    FROM billing
    WHERE dealer_id = ?
    ORDER BY tanggal_tagihan DESC
";
$stmt_billing = $conn->prepare($sql_billing);
$stmt_billing->bind_param("i", $dealer_id);
$stmt_billing->execute();
$billings = $stmt_billing->get_result();

// =============================
// 3️⃣ History Transaksi
// =============================
$sql_history = "
    SELECT 
        t.id, p.nama_produk, t.quantity, t.total, t.jenis_transaksi, t.tanggal_transaksi
    FROM transaction_history t
    JOIN products p ON t.produk_id = p.id
    WHERE t.dealer_id = ?
    ORDER BY t.tanggal_transaksi DESC
";
$stmt_history = $conn->prepare($sql_history);
$stmt_history->bind_param("i", $dealer_id);
$stmt_history->execute();
$history = $stmt_history->get_result();

// =============================
// 4️⃣ Laporan Pembelian per Periode
// =============================
if (isset($_GET['filter'])) {
    $start = $_GET['start_date'];
    $end = $_GET['end_date'];
    $filter_sql = "
        SELECT 
            t.id, p.nama_produk, t.quantity, t.total, t.jenis_transaksi, t.tanggal_transaksi
        FROM transaction_history t
        JOIN products p ON t.produk_id = p.id
        WHERE t.dealer_id = ?
        AND DATE(t.tanggal_transaksi) BETWEEN ? AND ?
        ORDER BY t.tanggal_transaksi DESC
    ";
    $report_stmt = $conn->prepare($filter_sql);
    $report_stmt->bind_param("iss", $dealer_id, $start, $end);
    $report_stmt->execute();
    $report = $report_stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pricing & Billing | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .card { border: none; border-radius: 10px; }
    .table th { white-space: nowrap; }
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
      <li class="nav-item"><a href="dashboard" class="nav-link"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a href="orders" class="nav-link"><i class="bi bi-cart4 me-2"></i>Orders</a></li>
      <li class="nav-item"><a href="inventory" class="nav-link"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
      <li class="nav-item"><a href="pricing" class="nav-link active"><i class="bi bi-cash-coin me-2"></i>Pricing & Billing</a></li>
      <li class="nav-item"><a href="support" class="nav-link"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4 text-dark">Pricing & Billing (Harga dan Tagihan)</h3>

    <!-- Harga Khusus Dealer -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Harga Khusus Dealer</h5>
      </div>
      <div class="card-body p-0">
        <table class="table table-bordered align-middle mb-0 text-center">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th>Harga Publik</th>
              <th>Harga Dealer</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($p = $prices->fetch_assoc()): ?>
              <tr>
                <td><?= $p['id'] ?></td>
                <td class="text-start"><?= htmlspecialchars($p['nama_produk']) ?></td>
                <td><?= htmlspecialchars($p['kategori']) ?></td>
                <td>Rp<?= number_format($p['harga_publik'], 0, ',', '.') ?></td>
                <td><strong class="text-primary">Rp<?= number_format($p['harga_dealer'], 0, ',', '.') ?></strong></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    
    <!-- Daftar Tagihan & Pembayaran -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Daftar Tagihan & Pembayaran</h5>
      </div>
      <div class="card-body p-0">
        <table class="table table-bordered align-middle mb-0 text-center">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Tanggal Tagihan</th>
              <th>Total Tagihan</th>
              <th>Total Dibayar</th>
              <th>Status</th>
              <th>Jatuh Tempo</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($billings->num_rows > 0): ?>
              <?php while ($b = $billings->fetch_assoc()): ?>
                <?php
                  $dibayar = $b['total_dibayar'] ?? 0;
                  $sisa = $b['total_tagihan'] - $dibayar;
                  $badge = ($b['status'] === 'Lunas') ? 'bg-success' : (($b['status'] === 'Menunggu') ? 'bg-warning text-dark' : 'bg-danger');
                ?>
                <tr>
                  <td><?= $b['id'] ?></td>
                  <td><?= date('d M Y', strtotime($b['tanggal_tagihan'])) ?></td>
                  <td>Rp<?= number_format($b['total_tagihan'], 0, ',', '.') ?></td>
                  <td>Rp<?= number_format($dibayar, 0, ',', '.') ?></td>
                  <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($b['status']) ?></span></td>
                  <td><?= date('d M Y', strtotime($b['due_date'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-muted">Belum ada tagihan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    
    <!-- History Transaksi -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">History Transaksi Lengkap</h5>
      </div>
      <div class="card-body p-0">
        <table class="table table-bordered align-middle mb-0 text-center">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Produk</th>
              <th>Jumlah</th>
              <th>Total</th>
              <th>Jenis Transaksi</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($history->num_rows > 0): ?>
              <?php while ($h = $history->fetch_assoc()): ?>
                <tr>
                  <td><?= $h['id'] ?></td>
                  <td class="text-start"><?= htmlspecialchars($h['nama_produk']) ?></td>
                  <td><?= $h['quantity'] ?></td>
                  <td>Rp<?= number_format($h['total'], 0, ',', '.') ?></td>
                  <td><span class="badge bg-secondary"><?= htmlspecialchars($h['jenis_transaksi']) ?></span></td>
                  <td><?= date('d M Y', strtotime($h['tanggal_transaksi'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-muted">Belum ada transaksi.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Laporan Periode -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Laporan Pembelian per Periode</h5>
      </div>
      <div class="card-body">
        <form method="get" class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <button type="submit" name="filter" class="btn btn-primary me-2"><i class="bi bi-search"></i> Cari</button>
            <a href="export_report.php?start=<?= $_GET['start_date'] ?? '' ?>&end=<?= $_GET['end_date'] ?? '' ?>" class="btn btn-success"><i class="bi bi-download"></i> Excel</a>
          </div>
        </form>

        <?php if (isset($report)): ?>
          <table class="table table-bordered text-center">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Jenis Transaksi</th>
                <th>Tanggal</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($r = $report->fetch_assoc()): ?>
                <tr>
                  <td><?= $r['id'] ?></td>
                  <td><?= htmlspecialchars($r['nama_produk']) ?></td>
                  <td><?= $r['quantity'] ?></td>
                  <td>Rp<?= number_format($r['total'], 0, ',', '.') ?></td>
                  <td><?= htmlspecialchars($r['jenis_transaksi']) ?></td>
                  <td><?= date('d M Y', strtotime($r['tanggal_transaksi'])) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>