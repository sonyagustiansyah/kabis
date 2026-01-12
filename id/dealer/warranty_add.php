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
// Ambil daftar produk
// =============================
$products = $conn->query("SELECT id, nama_produk, deskripsi FROM products ORDER BY nama_produk ASC");

// =============================
// Proses submit form klaim
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $produk_id = intval($_POST['produk_id']);
  $nomor_oem = trim($_POST['nomor_oem']);
  $deskripsi = trim($_POST['deskripsi_kerusakan']);
  $file_name = null;

  // Validasi input dasar
  if (empty($produk_id) || empty($nomor_oem) || empty($deskripsi)) {
    $_SESSION['error'] = "Semua field wajib diisi.";
    header("Location: warranty_add");
    exit;
  }

  // =============================
  // Upload bukti kerusakan (opsional)
  // =============================
  if (!empty($_FILES['bukti_kerusakan']['name'])) {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
    $max_size = 3 * 1024 * 1024; // 3MB
    $ext = strtolower(pathinfo($_FILES['bukti_kerusakan']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
      $_SESSION['error'] = "Format file tidak valid. Gunakan JPG, PNG, atau PDF.";
      header("Location: warranty_add");
      exit;
    }

    if ($_FILES['bukti_kerusakan']['size'] > $max_size) {
      $_SESSION['error'] = "Ukuran file terlalu besar. Maksimal 3MB.";
      header("Location: warranty_add");
      exit;
    }

    $upload_dir = "uploads_support/klaim/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    $file_name = time() . '_' . preg_replace("/[^A-Za-z0-9_\-\.]/", "_", basename($_FILES['bukti_kerusakan']['name']));
    $target_path = $upload_dir . $file_name;

    if (!move_uploaded_file($_FILES['bukti_kerusakan']['tmp_name'], $target_path)) {
      $_SESSION['error'] = "Gagal mengupload file.";
      header("Location: warranty_add");
      exit;
    }
  }

  // =============================
  // Simpan data klaim ke database
  // =============================
  $stmt = $conn->prepare("
      INSERT INTO warranty_claims (dealer_id, produk_id, nomor_oem, deskripsi_kerusakan, bukti_kerusakan, tanggal_klaim, status)
      VALUES (?, ?, ?, ?, ?, NOW(), 'Menunggu')
  ");
  $stmt->bind_param("iisss", $dealer_id, $produk_id, $nomor_oem, $deskripsi, $file_name);
  $stmt->execute();

  $_SESSION['success'] = "Klaim garansi berhasil dikirim.";
  header("Location: support");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klaim | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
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
      <li class="nav-item"><a href="orders" class="nav-link"><i class="bi bi-cart4 me-2"></i>Orders</a></li>
      <li class="nav-item"><a href="inventory" class="nav-link"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
      <li class="nav-item"><a href="pricing" class="nav-link"><i class="bi bi-cash-stack me-2"></i>Pricing & Billing</a></li>
      <li class="nav-item"><a href="support" class="nav-link active"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-dark">Form Klaim</h3>
      <a href="support" class="btn btn-danger btn-sm">Kembali</a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php elseif (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Produk</label>
          <select name="produk_id" class="form-select" required>
            <option value="">-- Pilih Produk --</option>
            <?php while ($p = $products->fetch_assoc()): ?>
              <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama_produk']) ?> | <?= htmlspecialchars($p['deskripsi']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">No. OEM</label>
          <input type="text" name="nomor_oem" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Deskripsi Kerusakan</label>
          <textarea name="deskripsi_kerusakan" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Bukti Kerusakan (Opsional)</label>
          <input type="file" name="bukti_kerusakan" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <button type="submit" class="btn btn-primary">Kirim Klaim</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>