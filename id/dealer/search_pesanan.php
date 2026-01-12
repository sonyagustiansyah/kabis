<?php
session_start();
include '../../config/database.php';

// Pastikan dealer sudah login
if (!isset($_SESSION['dealer_id'])) {
    exit("Unauthorized");
}

$dealer_id = $_SESSION['dealer_id'];
$keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';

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
";

if ($keyword !== '') {
    $query .= " AND (
        p.no_kabis LIKE ? OR
        p.no_oem LIKE ? OR
        p.nama_produk LIKE ? OR
        p.kategori LIKE ? OR
        p.brand_mobil LIKE ? OR
        p.deskripsi LIKE ? OR
        o.order_date LIKE ? OR
        o.status LIKE ?
    )";
}

$query .= " ORDER BY o.order_date DESC";

$stmt = $conn->prepare($query);

if ($keyword !== '') {
    $like = "%{$keyword}%";
    // 2 integer (dealer_id) + 8 string (LIKE)
    $stmt->bind_param(
        "ii" . str_repeat("s", 8),
        $dealer_id, $dealer_id,
        $like, $like, $like, $like, $like, $like, $like, $like
    );
} else {
    $stmt->bind_param("ii", $dealer_id, $dealer_id);
}

$stmt->execute();
$result = $stmt->get_result();

// ======= OUTPUT TABEL =======
echo '<table class="table table-bordered align-middle text-center">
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
<tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $diskon_per_item = $row['harga_publik'] - $row['harga_dealer'];
        $total_diskon = $diskon_per_item * $row['quantity'];

        $badgeClass = [
          'Proses' => 'bg-warning text-dark',
          'Dikirim' => 'bg-info text-white',
          'Selesai' => 'bg-success'
        ];

        echo '<tr>
            <td>'.htmlspecialchars($row['id']).'</td>
            <td>'.htmlspecialchars($row['no_kabis']).'</td>
            <td>'.htmlspecialchars($row['no_oem']).'</td>
            <td>'.htmlspecialchars($row['nama_produk']).'</td>
            <td>'.htmlspecialchars($row['kategori']).'</td>
            <td>'.htmlspecialchars($row['brand_mobil']).'</td>
            <td>'.htmlspecialchars($row['deskripsi']).'</td>
            <td>Rp '.number_format($row['harga_publik'], 0, ',', '.').'</td>
            <td>Rp '.number_format($row['harga_dealer'], 0, ',', '.').'</td>
            <td>'.htmlspecialchars($row['quantity']).'</td>
            <td class="text-primary fw-semibold">Rp '.number_format($total_diskon, 0, ',', '.').'</td>
            <td><strong>Rp '.number_format($row['total'], 0, ',', '.').'</strong></td>
            <td>'.date('d M Y', strtotime($row['order_date'])).'</td>
            <td><span class="badge '.($badgeClass[$row['status']] ?? 'bg-secondary').'">'.htmlspecialchars($row['status']).'</span></td>
          </tr>';
    }
} else {
    echo '<tr><td colspan="14" class="text-muted">Tidak ada hasil untuk "<strong>'.htmlspecialchars($keyword).'</strong>".</td></tr>';
}

echo '</tbody></table>';
?>