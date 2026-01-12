<?php
session_start();
include '../../config/database.php';

// 🔐 Cek login dealer
if (!isset($_SESSION['dealer_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$dealer_id = $_SESSION['dealer_id'];
$q = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';

if (strlen($q) < 1) {
    echo json_encode([]); // Jangan tampilkan semua produk jika input terlalu pendek
    exit;
}

$like = "%" . $q . "%";

// =============================
// 🔍 Cari produk + harga dealer
// =============================
$sql = "
    SELECT 
        p.id,
        p.nama_produk,
        p.kategori,
        p.harga AS harga_publik,
        COALESCE(dp.harga_dealer, p.harga * 0.9) AS harga_dealer,
        p.stok,
        p.brand_mobil,
        p.deskripsi,
        p.no_kabis,
        p.no_oem
    FROM products p
    LEFT JOIN dealer_prices dp ON dp.produk_id = p.id AND dp.dealer_id = ?
    WHERE p.nama_produk LIKE ? OR p.kategori LIKE ?
    ORDER BY p.nama_produk ASC
    LIMIT 10
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $dealer_id, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$produk = [];
while ($row = $result->fetch_assoc()) {
    $produk[] = [
        'id' => $row['id'],
        'nama_produk' => $row['nama_produk'],
        'kategori' => $row['kategori'],
        'harga_publik' => (float) $row['harga_publik'],
        'harga_dealer' => (float) $row['harga_dealer'],
        'stok' => (int) $row['stok'],
        'brand_mobil' => $row['brand_mobil'],
        'deskripsi' => $row['deskripsi'],
        'no_kabis' => $row['no_kabis'],
        'no_oem' => $row['no_oem']
    ];
}

// Kirim hasil sebagai JSON
header('Content-Type: application/json');
echo json_encode($produk);