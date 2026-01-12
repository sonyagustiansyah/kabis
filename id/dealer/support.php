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
// 1️⃣ Klaim Garansi
// =============================
$stmt_claims = $conn->prepare("
  SELECT w.id, p.nama_produk, w.nomor_oem, w.deskripsi_kerusakan, w.status, w.bukti_kerusakan, w.tanggal_klaim
  FROM warranty_claims w
  JOIN products p ON w.produk_id = p.id
  WHERE w.dealer_id = ?
  ORDER BY w.tanggal_klaim DESC
");
$stmt_claims->bind_param("i", $dealer_id);
$stmt_claims->execute();
$claims = $stmt_claims->get_result();

// =============================
// 2️⃣ Dukungan Teknis
// =============================
$stmt_support = $conn->prepare("
  SELECT t.id, p.nama_produk, t.subjek, t.deskripsi, t.status, t.tanggal_buat
  FROM technical_support t
  LEFT JOIN products p ON t.produk_id = p.id
  WHERE t.dealer_id = ?
  ORDER BY t.tanggal_buat DESC
");
$stmt_support->bind_param("i", $dealer_id);
$stmt_support->execute();
$supports = $stmt_support->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Support & Warranty | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .card { border: none; border-radius: 10px; }
    .table th, .table td { vertical-align: middle; }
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
      <li class="nav-item"><a href="pricing" class="nav-link"><i class="bi bi-cash-coin me-2"></i>Pricing & Billing</a></li>
      <li class="nav-item"><a href="support" class="nav-link active"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-4 text-dark">Support & Warranty Tools</h3>

    <!-- Klaim Garansi -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Klaim Garansi</h5>
        <a href="warranty_add" class="btn btn-primary btn-sm">Klaim Baru</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-bordered align-middle text-center mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Produk</th>
              <th>No. OEM</th>
              <th>Deskripsi</th>
              <th>Status</th>
              <th>Bukti</th>
              <th>Tanggal Klaim</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($claims->num_rows > 0): ?>
              <?php while ($c = $claims->fetch_assoc()): ?>
                <?php
                  $badge = match($c['status']) {
                    'Menunggu' => 'bg-secondary',
                    'Diproses' => 'bg-warning text-dark',
                    'Disetujui' => 'bg-success',
                    'Ditolak' => 'bg-danger',
                    'Selesai' => 'bg-info',
                    default => 'bg-light'
                  };
                ?>
                <tr>
                  <td><?= $c['id'] ?></td>
                  <td><?= htmlspecialchars($c['nama_produk']) ?></td>
                  <td><?= htmlspecialchars($c['nomor_oem']) ?></td>
                  <td><?= htmlspecialchars($c['deskripsi_kerusakan']) ?></td>
                  <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($c['status']) ?></span></td>
                  <td>
                    <?php if ($c['bukti_kerusakan']): ?>
                      <a href="../../uploads/<?= htmlspecialchars($c['bukti_kerusakan']) ?>" target="_blank">Lihat</a>
                    <?php else: ?>-<?php endif; ?>
                  </td>
                  <td><?= date('d M Y', strtotime($c['tanggal_klaim'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-muted">Belum ada klaim.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Dukungan Teknis -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Laporan</h5>
        <a href="support_add" class="btn btn-primary btn-sm">Buat Laporan</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-bordered align-middle text-center mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Produk</th>
              <th>No. OEM</th>
              <th>Subjek</th>
              <th>Deskripsi</th>
              <th>Status</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($supports->num_rows > 0): ?>
              <?php while ($s = $supports->fetch_assoc()): ?>
                <tr>
                  <td><?= $s['id'] ?></td>
                  <td><?= htmlspecialchars($s['nama_produk'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($s['no_oem']) ?></td>
                  <td><?= htmlspecialchars($s['subjek']) ?></td>
                  <td><?= htmlspecialchars($s['deskripsi']) ?></td>
                  <td>
                    <span class="badge 
                      <?= $s['status'] == 'Terbuka' ? 'bg-secondary' : 
                          ($s['status'] == 'Ditanggapi' ? 'bg-warning text-dark' : 'bg-success') ?>">
                      <?= htmlspecialchars($s['status']) ?>
                    </span>
                  </td>
                  <td><?= date('d M Y', strtotime($s['tanggal_buat'])) ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-muted">Belum ada laporan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Kontak Support -->
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-envelope-paper me-2"></i>Hubungi Kami</h5>
      </div>
      <div class="card-body">
        <p><strong>Email:</strong> <a href="#"></a></p>
        <p><strong>WhatsApp:</strong> <a href="#" target="_blank"></a></p>
        <p><strong>Jam Operasional:</strong> Senin–Jumat, 08:30–17:30 WIB</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>