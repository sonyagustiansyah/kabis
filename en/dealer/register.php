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
        $message = "<div class='alert alert-danger text-center'>All fields are required!</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger text-center'>Invalid email format!</div>";
    } else {
        // Cek username atau email sudah ada (gunakan prepared statement)
        $stmt = $conn->prepare("SELECT id FROM dealers WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<div class='alert alert-danger text-center'>Username or Email already in use!</div>";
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
                $message = "<div class='alert alert-success text-center'>Registration successful! Please <a href='login' class='alert-link'>login here</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>An error occurred, please try again later.</div>";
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
  <title>Register | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include "../../templates/header-en.php"; ?>
  
  <br><br><br><br><br>

  <div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-lg p-4 border-0" style="max-width: 420px; width: 100%; border-radius: 1rem;">
      <div class="text-center mb-4">
        <img src="../assets/img/logo.webp" alt="Logo" height="80">
        <h4 class="mt-3 text-primary fw-bold">Register Dealer</h4>
      </div>

      <?= $message ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label">Dealer Name</label>
          <input type="text" name="name" class="form-control" required autofocus>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" name="alamat" class="form-control" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Phone/Mobile No.</label>
          <input type="tel" name="no_telp" class="form-control" required pattern="[0-9+ ]+" title="Only numbers or + signs">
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

        <button type="submit" class="btn btn-primary w-100 py-2">Register Now</button>
      </form>

      <div class="text-center mt-3">
        <p class="mb-0">Already have an account? <a href="login" class="text-decoration-none text-primary">Login here</a></p>
      </div>
    </div>
  </div>
  
  <br><br><br><br><br>

  <?php include "../../templates/footer-en.php"; ?>

</body>
</html>