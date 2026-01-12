<?php
session_start();
include '../../config/database.php';

// Pastikan dealer sudah login
if (!isset($_SESSION['dealer_id'])) {
    header("Location: login");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];

// Pastikan ID pesanan dikirim lewat URL
if (!isset($_GET['id'])) {
    header("Location: orders");
    exit;
}

$order_id = intval($_GET['id']);

// Ambil data pesanan (untuk validasi & mengembalikan stok)
$stmt = $conn->prepare("
    SELECT produk_id, quantity 
    FROM orders 
    WHERE id = ? AND dealer_id = ?
");
$stmt->bind_param("ii", $order_id, $dealer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Pesanan tidak ditemukan atau bukan milik dealer
    header("Location: orders?error=notfound");
    exit;
}

$order = $result->fetch_assoc();
$produk_id = $order['produk_id'];
$quantity = $order['quantity'];

// Hapus pesanan
$delete = $conn->prepare("DELETE FROM orders WHERE id = ? AND dealer_id = ?");
$delete->bind_param("ii", $order_id, $dealer_id);

if ($delete->execute()) {
    // Kembalikan stok produk
    $update_stok = $conn->prepare("UPDATE products SET stok = stok + ? WHERE id = ?");
    $update_stok->bind_param("ii", $quantity, $produk_id);
    $update_stok->execute();

    header("Location: orders?success=deleted");
    exit;
} else {
    header("Location: orders?error=deletefailed");
    exit;
}
?>