<?php
session_start();
include '../../config/database.php';

// Pastikan dealer sudah login
if (!isset($_SESSION['dealer_id'])) {
    header("Location: login");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];

// Ambil ID pesanan dari URL
if (!isset($_GET['id'])) {
    header("Location: orders");
    exit;
}

$order_id = intval($_GET['id']);
$success_message = "";
$error_message = "";

// Ambil data pesanan
$stmt = $conn->prepare("
    SELECT o.id, p.nama_produk, o.quantity, o.total, o.status, o.order_date
    FROM orders o
    JOIN products p ON o.produk_id = p.id
    WHERE o.id = ? AND o.dealer_id = ?
");
$stmt->bind_param("ii", $order_id, $dealer_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("Pesanan tidak ditemukan atau bukan milik Anda.");
}

// Proses update status
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = $_POST['status'];

    $update = $conn->prepare("UPDATE orders SET status = ? WHERE id = ? AND dealer_id = ?");
    $update->bind_param("sii", $status, $order_id, $dealer_id);

    if ($update->execute()) {
        $success_message = "Status pesanan berhasil diperbarui!";
        // refresh data
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
    } else {
        $error_message = "Gagal memperbarui status pesanan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pesanan - Dealer Kabis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-light border-end vh-100 p-3" style="width: 220px;">
    <img src="../assets/img/logo.webp" alt="Logo" height="80">
    <ul class="nav flex-column">
      <li class="nav-item"><a href="dashboard" class="nav-link"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a href="orders" class="nav-link active"><i class="bi bi-cart4 me-2"></i>Orders</a></li>
      <li class="nav-item"><a href="inventory" class="nav-link"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
      <li class="nav-item"><a href="support" class="nav-link"><i class="bi bi-headset me-2"></i>Support</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Konten -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-dark">Edit Status Pesanan</h3>
      <a href="orders" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <?php if ($success_message): ?>
      <div class="alert alert-success"><?= $success_message ?></div>
    <?php elseif ($error_message): ?>
      <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($order['nama_produk']) ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($order['quantity']) ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Total Harga</label>
            <input type="text" class="form-control" value="Rp<?= number_format($order['total'], 0, ',', '.') ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Pesanan</label>
            <input type="text" class="form-control" value="<?= date('d M Y, H:i', strtotime($order['order_date'])) ?>" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select" required>
              <option value="Proses" <?= $order['status'] === 'Proses' ? 'selected' : '' ?>>Proses</option>
              <option value="Dikirim" <?= $order['status'] === 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
              <option value="Selesai" <?= $order['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>