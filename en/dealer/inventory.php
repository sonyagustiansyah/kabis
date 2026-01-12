<?php
session_start();
include '../../config/database.php';

if (!isset($_SESSION['dealer_id'])) {
    header("Location: login");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];

// Ambil semua data produk + substitusi
$query = "
    SELECT 
        p.id,
        p.nama_produk,
        p.kategori,
        p.deskripsi,
        p.harga,
        p.stok,
        p.restock_date,
        s.nama_produk AS substitusi_nama,
        s.id AS substitusi_id
    FROM products p
    LEFT JOIN products s ON p.substitusi_id = s.id
    ORDER BY p.nama_produk ASC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; min-height: 100vh; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .card { border: none; border-radius: 10px; }
    .badge { font-size: 0.85rem; }
    .search-box { max-width: 400px; }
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
      <li class="nav-item"><a href="inventory" class="nav-link active"><i class="bi bi-box-seam me-2"></i>Inventory</a></li>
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
      <h3 class="fw-bold text-dark">Inventory</h3>
      <input type="text" id="searchInput" class="form-control search-box" placeholder="Search for a product or category ...">
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-bordered align-middle text-center" id="inventoryTable">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Restock Date</th>
              <th>Substitution</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): 
                $status = '';
                $badgeClass = '';
                if ($row['stok'] <= 0) {
                    $status = 'Out of Stock';
                    $badgeClass = 'bg-danger';
                } elseif ($row['stok'] < 10) {
                    $status = 'Low Stock';
                    $badgeClass = 'bg-warning text-dark';
                } else {
                    $status = 'Ready';
                    $badgeClass = 'bg-success';
                }
              ?>
                <tr>
                  <td><?= htmlspecialchars($row['id']) ?></td>
                  <td class="text-start">
                    <strong><?= htmlspecialchars($row['nama_produk']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($row['deskripsi']) ?></small>
                  </td>
                  <td><?= htmlspecialchars($row['kategori']) ?></td>
                  <td>Rp<?= number_format($row['harga'],0,',','.') ?></td>
                  <td><?= $row['stok'] ?></td>
                  <td><span class="badge <?= $badgeClass ?>"><?= $status ?></span></td>
                  <td>
                    <?= $row['restock_date'] ? date('d M Y', strtotime($row['restock_date'])) : '<span class="text-muted">-</span>' ?>
                  </td>
                  <td>
                    <?= $row['substitusi_nama'] 
                        ? '<a href="#" class="text-primary text-decoration-none">'.htmlspecialchars($row['substitusi_nama']).'</a>'
                        : '<span class="text-muted">Nothing</span>' ?>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-primary"
                      onclick="openOrderModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_produk']) ?>', <?= $row['harga'] ?>)">
                      <i class="bi bi-calculator"></i> Calculate Discount
                    </button>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center text-muted">No product data.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hitung Total -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Calculate Order Total</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Product Name</label>
          <input type="text" id="produkNama" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">Public Price</label>
          <input type="text" id="hargaPublik" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" id="quantity" class="form-control" min="1" value="1">
        </div>
        <hr>
        <div class="d-flex justify-content-between">
          <strong>Subtotal:</strong>
          <span id="subtotal">Rp0</span>
        </div>
        <div class="d-flex justify-content-between text-primary">
          <strong>Dealer Discount (10%):</strong>
          <span id="diskon">Rp0</span>
        </div>
        <div class="d-flex justify-content-between mt-2 border-top pt-2">
          <strong>Total Pay:</strong>
          <span id="totalHarga">Rp0</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let selectedHarga = 0;

function openOrderModal(id, nama, harga) {
  selectedHarga = harga;
  document.getElementById('produkNama').value = nama;
  document.getElementById('hargaPublik').value = 'Rp' + harga.toLocaleString('id-ID');
  document.getElementById('quantity').value = 1;
  updateTotal();

  new bootstrap.Modal(document.getElementById('orderModal')).show();
}

document.getElementById('quantity').addEventListener('input', updateTotal);

function updateTotal() {
  let qty = parseInt(document.getElementById('quantity').value) || 0;
  let subtotal = selectedHarga * qty;
  let diskon = subtotal * 0.10;
  let total = subtotal - diskon;

  document.getElementById('subtotal').innerText = 'Rp' + subtotal.toLocaleString('id-ID');
  document.getElementById('diskon').innerText = '- Rp' + diskon.toLocaleString('id-ID');
  document.getElementById('totalHarga').innerText = 'Rp' + total.toLocaleString('id-ID');
}

// Pencarian tabel
document.getElementById("searchInput").addEventListener("keyup", function() {
  var value = this.value.toLowerCase();
  document.querySelectorAll("#inventoryTable tbody tr").forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
  });
});
</script>

</body>
</html>