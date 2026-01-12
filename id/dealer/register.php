<?php
session_start();
require_once "../../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Ambil dan bersihkan input
    $name     = htmlspecialchars(trim($_POST['name']));
    $alamat   = htmlspecialchars(trim($_POST['alamat']));
    $no_telp  = htmlspecialchars(trim($_POST['no_telp']));
    $username = htmlspecialchars(trim($_POST['username']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    // Validasi dasar
    if (empty($name) || empty($alamat) || empty($no_telp) || empty($username) || empty($email) || empty($password)) {
        $message = "<div class='alert alert-danger text-center'>Semua field wajib diisi!</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger text-center'>Format email tidak valid!</div>";
    } else {
        // Cek username atau email sudah ada (gunakan prepared statement)
        $stmt = $conn->prepare("SELECT id FROM dealers WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<div class='alert alert-danger text-center'>Username atau Email sudah digunakan!</div>";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $insert = $conn->prepare("
                INSERT INTO dealers (name, alamat, no_telp, username, email, password)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $insert->bind_param("ssssss", $name, $alamat, $no_telp, $username, $email, $hashed_password);

            if ($insert->execute()) {
                $message = "<div class='alert alert-success text-center'>🎉 Pendaftaran berhasil! Silakan <a href='login' class='alert-link'>login di sini</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>Terjadi kesalahan, coba lagi nanti.</div>";
            }

            $insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include "../../templates/header.php"; ?>
  
  <br><br><br><br><br>

  <div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-lg p-4 border-0" style="max-width: 420px; width: 100%; border-radius: 1rem;">
      <div class="text-center mb-4">
        <img src="../assets/img/logo.webp" alt="Logo" height="80">
        <h4 class="mt-3 text-primary fw-bold">Daftar Dealer</h4>
      </div>

      <?= $message ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label">Nama Dealer</label>
          <input type="text" name="name" class="form-control" required autofocus>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <input type="text" name="alamat" class="form-control" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">No. Telp/HP</label>
          <input type="tel" name="no_telp" class="form-control" required pattern="[0-9+ ]+" title="Hanya angka atau tanda +">
        </div>

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Daftar Sekarang</button>
      </form>

      <div class="text-center mt-3">
        <p class="mb-0">Sudah punya akun? <a href="login" class="text-decoration-none text-primary">Login di sini</a></p>
      </div>
    </div>
  </div>
  
  <br><br><br><br><br>

  <?php include "../../templates/footer.php"; ?>

</body>
</html>