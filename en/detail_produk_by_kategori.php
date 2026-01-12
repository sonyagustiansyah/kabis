<?php
include "../templates/header-en.php";
include "../config/database.php";

// === Cek Parameter Kategori ===
if (!isset($_GET['kategori']) || trim($_GET['kategori']) == "") {
  echo "<div class='container my-5'><p>Category not found.</p></div>";
  include "../templates/footer-en.php";
  exit;
}

$kategori = $conn->real_escape_string($_GET['kategori']);

// === Ambil Produk Berdasarkan Kategori ===
$where = "WHERE p.kategori = '$kategori'";

// === Filter Product Group (checkbox) ===
$selected_groups = isset($_GET['group']) ? $_GET['group'] : [];

// Pencarian global
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
if ($search !== "") {
  $search_esc = $conn->real_escape_string($search);
  $where .= " AND (d.brand_mobil LIKE '%$search_esc%' 
                  OR d.nama_mobil LIKE '%$search_esc%' 
                  OR d.no_kabis LIKE '%$search_esc%' 
                  OR d.no_oem LIKE '%$search_esc%')";
}

// Filter berdasarkan produk_id
if (!empty($selected_groups)) {
  $group_ids = array_map('intval', $selected_groups);
  $where .= " AND p.id IN (" . implode(",", $group_ids) . ")";
}

// === Ambil daftar Product Group dalam kategori ini ===
$productGroups = $conn->query("
    SELECT p.id, p.nama, COUNT(d.id) as total
    FROM produk p
    LEFT JOIN detail_produk d ON d.produk_id = p.id
    WHERE p.kategori = '$kategori'
    GROUP BY p.id, p.nama
    ORDER BY p.nama ASC
");

// === Pagination ===
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$start = ($page - 1) * $limit;

// Hitung total data
$result_total = $conn->query("
    SELECT COUNT(*) AS total 
    FROM detail_produk d
    JOIN produk p ON p.id = d.produk_id
    $where
");
$total_data = $result_total->fetch_assoc()['total'];
$total_page = ceil($total_data / $limit);

// Ambil data detail produk
$details = $conn->query("
    SELECT d.*, p.nama AS nama_produk, p.kategori
    FROM detail_produk d
    JOIN produk p ON p.id = d.produk_id
    $where
    ORDER BY d.id DESC
    LIMIT $start, $limit
");
?>

<div class="container my-5">
  <div class="row">

    <!-- Sidebar Filter -->
    <div class="col-md-3 mb-4">
      <h5 class="fw-bold">Group Product</h5>
      <input type="text" id="groupSearch" class="form-control mb-2" placeholder="Search">

      <form method="get" id="groupForm">
        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori); ?>">
        <?php if ($search !== ""): ?>
          <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
        <?php endif; ?>

        <div class="border p-2" style="max-height:400px; overflow-y:auto;">
          <?php while ($pg = $productGroups->fetch_assoc()): ?>
            <div class="form-check">
              <input class="form-check-input group-filter"
                type="checkbox"
                name="group[]"
                value="<?php echo $pg['id']; ?>"
                <?php echo in_array($pg['id'], $selected_groups) ? "checked" : ""; ?>
                onchange="document.getElementById('groupForm').submit();">
              <label class="form-check-label">
                <?php echo htmlspecialchars($pg['nama']); ?> (<?php echo $pg['total']; ?>)
              </label>
            </div>
          <?php endwhile; ?>
        </div>
      </form>
    </div>

    <!-- Konten Produk -->
    <div class="col-md-9">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Product Category: <?php echo htmlspecialchars($kategori); ?></h2>
      </div>

      <!-- Form pencarian global -->
      <form method="get" class="row mb-4">
        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori); ?>">
        <?php foreach ($selected_groups as $sg): ?>
          <input type="hidden" name="group[]" value="<?php echo htmlspecialchars($sg); ?>">
        <?php endforeach; ?>
        <div class="col-md-12 d-flex">
          <input type="text" name="search" class="form-control me-2"
            value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit" class="btn btn-primary me-2">Search</button>
          <a href="?kategori=<?php echo urlencode($kategori); ?>" class="btn btn-secondary">Reset</a>
        </div>
      </form>

      <h4 class="mb-4">Product List</h4>

      <?php if ($details->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $details->fetch_assoc()): ?>
            <div class="col-md-3 col-sm-6">
              <div class="card shadow-sm h-100 border-0 rounded-3">
                <div class="text-center p-3">
                  <?php if (!empty($row['gambar'])): ?>
                    <img src="uploads_detail_produk/<?php echo htmlspecialchars($row['gambar']); ?>"
                      class="img-fluid" style="max-height:150px; object-fit:contain;">
                  <?php else: ?>
                    <img src="../assets/no-image.png"
                      class="img-fluid" style="max-height:150px; object-fit:contain;">
                  <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                  <h6 class="card-title text-center fw-bold mb-3">
                    <?php echo htmlspecialchars($row['brand_mobil']); ?> - <?php echo htmlspecialchars($row['nama_mobil']); ?>
                  </h6>
                  <ul class="list-unstyled small text-muted flex-grow-1">
                    <li><strong>Kabis No.:</strong> <?php echo htmlspecialchars($row['no_kabis']); ?></li>
                    <li><strong>OEM No.:</strong> <?php echo htmlspecialchars($row['no_oem']); ?></li>
                    <li><strong>Description:</strong><br> <?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></li>
                  </ul>
                  <!--<p class="text-center fs-6 fw-bold text-primary mb-3">-->
                  <!--  Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>-->
                  <!--</p>-->
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?kategori=<?php echo urlencode($kategori); ?>&page=1">Start</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="?kategori=<?php echo urlencode($kategori); ?>&page=<?php echo $page - 1; ?>">&laquo;</a>
              </li>
            <?php endif; ?>

            <?php
            $start_page = max(1, $page - 2);
            $end_page   = min($total_page, $page + 2);

            if ($start_page > 1) {
              echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }

            for ($i = $start_page; $i <= $end_page; $i++): ?>
              <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                <a class="page-link" href="?kategori=<?php echo urlencode($kategori); ?>&page=<?php echo $i; ?>">
                  <?php echo $i; ?>
                </a>
              </li>
            <?php endfor;

            if ($end_page < $total_page) {
              echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            ?>

            <?php if ($page < $total_page): ?>
              <li class="page-item">
                <a class="page-link" href="?kategori=<?php echo urlencode($kategori); ?>&page=<?php echo $page + 1; ?>">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="?kategori=<?php echo urlencode($kategori); ?>&page=<?php echo $total_page; ?>">End</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>

      <?php else: ?>
        <p class="text-center">There are no products in this category yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  document.getElementById('groupSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('.group-filter').forEach(el => {
      let label = el.nextElementSibling.textContent.toLowerCase();
      el.parentElement.style.display = label.includes(filter) ? '' : 'none';
    });
  });
</script>

<?php include "../templates/footer-en.php"; ?>