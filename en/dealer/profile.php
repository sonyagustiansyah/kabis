<?php
session_start();
if (!isset($_SESSION['dealer_id'])) {
  header("Location: login");
  exit;
}

include "../../config/database.php";

$dealer_id = (int) $_SESSION['dealer_id'];
$message = "";

// Ambil data dealer
$query = $conn->query("SELECT * FROM dealers WHERE id='$dealer_id' LIMIT 1");
$dealer = $query->fetch_assoc();

// === Update Profil ===
if (isset($_POST['update_profile'])) {
  $name = $conn->real_escape_string($_POST['name']);
  $alamat = $conn->real_escape_string($_POST['alamat']);
  $no_telp = $conn->real_escape_string($_POST['no_telp']);
  $email = $conn->real_escape_string($_POST['email']);

  $update = $conn->query("UPDATE dealers SET 
      name='$name', alamat='$alamat', no_telp='$no_telp', email='$email'
      WHERE id='$dealer_id'");

  if ($update) {
    $_SESSION['dealer_name'] = $name;
    $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
  } else {
    $message = "<div class='alert alert-danger'>An error occurred while saving profile data.</div>";
  }
}

// === Ganti Password ===
if (isset($_POST['change_password'])) {
  $password_lama = $_POST['password_lama'];
  $password_baru = $_POST['password_baru'];
  $konfirmasi = $_POST['konfirmasi'];

  // Ambil password lama dari DB
  $check = $conn->query("SELECT password FROM dealers WHERE id='$dealer_id'");
  $data = $check->fetch_assoc();

  if (!password_verify($password_lama, $data['password'])) {
    $message = "<div class='alert alert-danger'>Old password does not match.</div>";
  } elseif ($password_baru !== $konfirmasi) {
    $message = "<div class='alert alert-warning'>New password confirmation does not match.</div>";
  } elseif (strlen($password_baru) < 6) {
    $message = "<div class='alert alert-warning'>New password must be at least 6 characters.</div>";
  } else {
    $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
    $update_pass = $conn->query("UPDATE dealers SET password='$hashed' WHERE id='$dealer_id'");
    if ($update_pass) {
      $message = "<div class='alert alert-success'>Password changed successfully!</div>";
    } else {
      $message = "<div class='alert alert-danger'>An error occurred while changing the password.</div>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }
    .nav-link { color: #333; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover, .nav-link.active { background: #007bff; color: #fff !important; }
    .profile-avatar {
      width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
      border: 3px solid #007bff; margin-bottom: 10px;
    }
    .card { border: none; border-radius: 10px; }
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
      <li class="nav-item"><a href="pricing" class="nav-link"><i class="bi bi-cash-coin me-2"></i>Pricing</a></li>
      <li class="nav-item"><a href="support" class="nav-link"><i class="bi bi-headset me-2"></i>Support</a></li>
      <li class="nav-item"><a href="profile" class="nav-link active"><i class="bi bi-person-circle me-2"></i>Profil</a></li>
    </ul>
    <hr>
    <a href="logout" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-dark">Profil</h3>
    </div>

    <div class="card shadow-sm p-4" style="max-width: 1200px;">
      <div class="text-center mb-3">
        <h5 class="fw-bold mb-0"><?= htmlspecialchars($dealer['name']); ?></h5>
        <p class="text-muted mb-0"><?= htmlspecialchars($dealer['email']); ?></p>
      </div>

      <?= $message; ?>

      <!-- Form Update Profil -->
      <form method="POST" class="mb-4">
        <h5 class="fw-semibold mb-3">Update Profil</h5>
        <div class="mb-3">
          <label class="form-label">Dealer Name</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($dealer['name']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($dealer['alamat']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone/Mobile No.</label>
          <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($dealer['no_telp']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($dealer['email']); ?>" required>
        </div>

        <div class="text-end">
          <button type="submit" name="update_profile" class="btn btn-primary px-4">
            Save
          </button>
        </div>
      </form>

      <hr>

      <!-- Form Ganti Password -->
      <form method="POST">
        <h5 class="fw-semibold mb-3">Change Password</h5>

        <div class="mb-3">
          <label class="form-label">Old Password</label>
          <input type="password" name="password_lama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="password_baru" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="konfirmasi" class="form-control" required>
        </div>

        <div class="text-end">
          <button type="submit" name="change_password" class="btn btn-primary px-4">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>