<?php
include "../templates/header.php";
include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul            = trim($_POST['judul']);
  $meta_title       = trim($_POST['meta_title']);
  $meta_description = trim($_POST['meta_description']);
  $keywords         = trim($_POST['keywords']);
  $konten           = trim($_POST['konten']);
  $alt_text         = trim($_POST['alt_text']);

  // === Upload gambar ===
  $filename = null;
  if (!empty($_FILES['gambar']['name'])) {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed_ext)) {
      $filename = time() . "_" . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $_FILES['gambar']['name']);
      $target_path = "uploads_artikel/" . $filename;
      if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
        $filename = null;
      }
    } else {
      echo "<script>alert('Format file tidak didukung!');</script>";
      $filename = null;
    }
  }

  // === Simpan data artikel ===
  $stmt = $conn->prepare("
    INSERT INTO artikel (judul, meta_title, meta_description, keywords, konten, gambar, alt_text)
    VALUES (?, ?, ?, ?, ?, ?, ?)
  ");
  $stmt->bind_param("sssssss", $judul, $meta_title, $meta_description, $keywords, $konten, $filename, $alt_text);

  if ($stmt->execute()) {
    echo "<script>alert('Artikel berhasil ditambahkan!'); window.location='artikel.php';</script>";
  } else {
    echo "<div class='alert alert-danger'>Terjadi kesalahan: " . htmlspecialchars($conn->error) . "</div>";
  }
}
?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Tambah Artikel Baru</h2>

  <form method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-light shadow-sm">

    <div class="mb-3">
      <label class="form-label fw-bold">Judul Artikel</label>
      <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Meta Title (untuk SEO)</label>
      <input type="text" name="meta_title" class="form-control" maxlength="60" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Meta Description</label>
      <textarea name="meta_description" class="form-control" rows="3" maxlength="160" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Keywords</label>
      <input type="text" name="keywords" class="form-control" required>
      <div class="form-text">Pisahkan dengan koma (,) untuk beberapa kata kunci.</div>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Konten Artikel</label>
      <textarea name="konten" class="form-control" rows="8" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Upload Gambar</label>
      <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
      <div class="form-text">Ukuran maksimal 2MB.</div>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Alt Text Gambar</label>
      <input type="text" name="alt_text" class="form-control" required>
      <div class="form-text">Contoh: Kampas rem depan mobil Toyota Avanza.</div>
    </div>

    <div class="d-flex justify-content-end">
      <button type="submit" class="btn btn-primary me-2">Simpan</button>
      <a href="artikel.php" class="btn btn-danger">Batal</a>
    </div>

  </form>
</div>

<?php include "../templates/footer.php"; ?>