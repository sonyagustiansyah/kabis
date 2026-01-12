<?php
include "../config/database.php";

// Cek parameter ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  include "../templates/header.php";
  echo "<div class='container my-5'><p>Artikel tidak ditemukan.</p></div>";
  include "../templates/footer.php";
  exit;
}

$id = (int) $_GET['id'];

// Query artikel
$stmt = $conn->prepare("SELECT * FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  include "../templates/header.php";
  echo "<div class='container my-5'><p>Artikel tidak ditemukan.</p></div>";
  include "../templates/footer.php";
  exit;
}

$artikel = $result->fetch_assoc();

// ====== SEO DATA ======
$meta_title = !empty($artikel['meta_title']) 
  ? htmlspecialchars($artikel['meta_title']) 
  : htmlspecialchars($artikel['judul']);

$meta_description = !empty($artikel['meta_description'])
  ? htmlspecialchars($artikel['meta_description'])
  : htmlspecialchars(substr(strip_tags($artikel['konten']), 0, 150)) . '...';

$meta_keywords = !empty($artikel['keywords'])
  ? htmlspecialchars($artikel['keywords'])
  : htmlspecialchars(str_replace(' ', ', ', strtolower($artikel['judul'])));

$img_alt = !empty($artikel['alt_text'])
  ? htmlspecialchars($artikel['alt_text'])
  : htmlspecialchars($artikel['judul']);

// Include header dengan SEO dinamis
$page_title = $meta_title;
$page_description = $meta_description;
$page_keywords = $meta_keywords;

include "../templates/header.php";
?>

<!-- ======== SEO Meta Tags Dinamis ======== -->
<meta name="title" content="<?php echo $meta_title; ?>">
<meta name="description" content="<?php echo $meta_description; ?>">
<meta name="keywords" content="<?php echo $meta_keywords; ?>">
<meta property="og:title" content="<?php echo $meta_title; ?>">
<meta property="og:description" content="<?php echo $meta_description; ?>">
<meta property="og:image" content="<?php echo !empty($artikel['gambar']) ? 'uploads_artikel/' . htmlspecialchars($artikel['gambar']) : ''; ?>">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo $meta_title; ?>">
<meta name="twitter:description" content="<?php echo $meta_description; ?>">

<div class="container my-5">
  <div class="row">
    <div class="col-md-12">
      <h2 class="text-center"><?php echo htmlspecialchars($artikel['judul']); ?></h2>
      <p class="text-muted text-center">
        Dipublikasikan pada: <?php echo date("d M Y", strtotime($artikel['created_at'])); ?>
      </p>

      <?php if (!empty($artikel['gambar'])): ?>
        <img 
          src="uploads_artikel/<?php echo htmlspecialchars($artikel['gambar']); ?>"
          alt="<?php echo $img_alt; ?>"
          class="img-fluid rounded shadow mb-4"
          style="width: 100%; max-height: 600px; object-fit: cover;">
      <?php endif; ?>

      <div class="content">
        <?php echo nl2br($artikel['konten']); ?>
      </div>

      <a href="artikel.php" class="btn btn-primary mt-3">Lihat Semua Artikel</a>
    </div>
  </div>
</div>

<?php include "../templates/footer.php"; ?>