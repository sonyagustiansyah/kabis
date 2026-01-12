<?php
session_start();
include '../../config/database.php';

// 🔐 Cek login dealer
if (!isset($_SESSION['dealer_id'])) {
    header("Location: login");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];
$success_message = "";
$error_message = "";

// =============================
// 🧾 Proses form tambah pesanan
// =============================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $produk_id = intval($_POST['produk_id']);
    $quantity  = intval($_POST['quantity']);

    if ($produk_id <= 0 || $quantity <= 0) {
        $error_message = "Data tidak valid.";
    } else {
        // Ambil harga dealer dan stok produk
        $sql = "
            SELECT 
                p.id,
                p.harga AS harga_publik,
                COALESCE(dp.harga_dealer, p.harga * 0.9) AS harga_dealer,
                p.stok
            FROM products p
            LEFT JOIN dealer_prices dp 
                ON dp.produk_id = p.id AND dp.dealer_id = ?
            WHERE p.id = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $dealer_id, $produk_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $produk = $result->fetch_assoc();

        if (!$produk) {
            $error_message = "Produk tidak ditemukan!";
        } elseif ($produk['stok'] < $quantity) {
            $error_message = "Stok tidak mencukupi! (Tersisa: " . $produk['stok'] . ")";
        } else {
            $total = $produk['harga_dealer'] * $quantity;

            // Simpan pesanan
            $insert = $conn->prepare("
                INSERT INTO orders (dealer_id, produk_id, quantity, total, order_date, status)
                VALUES (?, ?, ?, ?, NOW(), 'Proses')
            ");
            $insert->bind_param("iiid", $dealer_id, $produk_id, $quantity, $total);

            if ($insert->execute()) {
                // Kurangi stok
                $update_stok = $conn->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
                $update_stok->bind_param("ii", $quantity, $produk_id);
                $update_stok->execute();

                $success_message = "Pesanan berhasil ditambahkan!";
            } else {
                $error_message = "Terjadi kesalahan saat menyimpan pesanan.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pesanan | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .search-result { position: absolute; background: #fff; border: 1px solid #ddd; border-radius: 8px; width: 100%; z-index: 10; max-height: 250px; overflow-y: auto; }
    .search-result div { padding: 8px 12px; cursor: pointer; }
    .search-result div:hover { background-color: #f0f0f0; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-light border-end vh-100 p-3" style="width: 220px;">
    <img src="../assets/img/logo.webp" alt="Logo" height="80" class="mb-4">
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
      <h3 class="fw-bold text-dark">Tambah Pesanan</h3>
      <a href="orders" class="btn btn-danger btn-sm">Kembali</a>
    </div>

    <?php if ($success_message): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
    <?php elseif ($error_message): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body position-relative">
        <form method="POST">
          <div class="mb-3 position-relative">
            <label class="form-label fw-semibold">Cari Produk</label>
            <input type="text" id="search_produk" class="form-control" placeholder="Cari produk ...">
            <input type="hidden" name="produk_id" id="produk_id">
            <div id="search_result" class="search-result d-none"></div>
          </div>

          <!-- Detail Produk -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">No. KABIS</label>
              <input type="text" id="no_kabis" class="form-control" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">No. OEM</label>
              <input type="text" id="no_oem" class="form-control" readonly>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Nama Produk</label>
              <input type="text" id="nama_produk" class="form-control" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Kategori</label>
              <input type="text" id="kategori" class="form-control" readonly>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Brand Mobil</label>
              <input type="text" id="brand_mobil" class="form-control" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Deskripsi</label>
              <input type="text" id="deskripsi" class="form-control" readonly>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Stok</label>
              <input type="text" id="stok" class="form-control" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Harga Publik (Rp)</label>
              <input type="text" id="harga_publik" class="form-control" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Harga Dealer (Rp)</label>
              <input type="text" id="harga_dealer" class="form-control" readonly>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Jumlah</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold text-primary">Total Diskon Dealer (Rp)</label>
            <input type="text" id="total_diskon" class="form-control text-primary fw-bold" readonly>
            </div>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Total Harga (Rp)</label>
            <input type="text" id="total_harga" class="form-control" readonly>
          </div>

          <button type="submit" id="submit_btn" class="btn btn-primary w-100" disabled>Tambah Pesanan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// --- AJAX PENCARIAN PRODUK ---
document.getElementById("search_produk").addEventListener("keyup", function() {
  const query = this.value.trim();
  const resultBox = document.getElementById("search_result");

  if (query.length < 1) {
    resultBox.classList.add("d-none");
    resultBox.innerHTML = "";
    return;
  }

  fetch("search_produk.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "keyword=" + encodeURIComponent(query)
  })
  .then(res => res.json())
  .then(data => {
    resultBox.innerHTML = "";
    if (data.length > 0) {
      data.forEach(item => {
        const div = document.createElement("div");
        div.innerHTML = `<strong>${item.nama_produk}</strong> | <strong>${item.deskripsi}</strong><br>
        <small>${item.kategori}</small><br>
        <span class='text-primary fw-bold'>Rp ${item.harga_dealer.toLocaleString("id-ID")}</span>`;
        div.onclick = () => {
          document.getElementById("produk_id").value = item.id;
          document.getElementById("nama_produk").value = item.nama_produk;
          document.getElementById("kategori").value = item.kategori;
          document.getElementById("brand_mobil").value = item.brand_mobil;
          document.getElementById("deskripsi").value = item.deskripsi;
          document.getElementById("no_kabis").value = item.no_kabis;
          document.getElementById("no_oem").value = item.no_oem;
          document.getElementById("harga_publik").value = item.harga_publik;
          document.getElementById("harga_dealer").value = item.harga_dealer;
          document.getElementById("stok").value = item.stok;
          document.getElementById("search_produk").value = item.nama_produk;
          document.getElementById("submit_btn").disabled = false;
          resultBox.classList.add("d-none");
        };
        resultBox.appendChild(div);
      });
      resultBox.classList.remove("d-none");
    } else {
      resultBox.classList.add("d-none");
    }
  });
});

// --- HITUNG TOTAL HARGA & DISKON ---
document.getElementById("quantity").addEventListener("input", function() {
  const hargaPublik = parseFloat(document.getElementById("harga_publik").value) || 0;
  const hargaDealer = parseFloat(document.getElementById("harga_dealer").value) || 0;
  const stok = parseInt(document.getElementById("stok").value) || 0;
  const qty = parseInt(this.value) || 0;
  const total = hargaDealer * qty;
  const diskon = (hargaPublik - hargaDealer) * qty;
  const btn = document.getElementById("submit_btn");

  document.getElementById("total_harga").value = total ? total.toLocaleString("id-ID") : "";
  document.getElementById("total_diskon").value = diskon ? diskon.toLocaleString("id-ID") : "";

  if (qty > stok) {
    this.classList.add("is-invalid");
    btn.disabled = true;
  } else {
    this.classList.remove("is-invalid");
    btn.disabled = false;
  }
});
</script>

</body>
</html>