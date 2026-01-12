<?php
session_start();
require_once "../../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Hindari SQL Injection
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Gunakan prepared statement
    $stmt = $conn->prepare("SELECT id, name, password FROM dealers WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $dealer = $result->fetch_assoc();

        if (password_verify($password, $dealer['password'])) {
            // Simpan data ke session
            $_SESSION['dealer_id'] = $dealer['id'];
            $_SESSION['dealer_name'] = $dealer['name'];

            // Redirect ke dashboard
            header("Location: dashboard");
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Account not found.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include "../../templates/header-en.php"; ?>

  <div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-lg p-4 border-0" style="max-width: 400px; width: 100%; border-radius: 1rem;">
      <div class="text-center mb-4">
        <img src="../assets/img/logo.webp" alt="Logo Kabis" height="80" class="mb-2">
        <h4 class="text-primary fw-bold">Login Dealer</h4>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center py-2 mb-3"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
      </form>

      <div class="text-center mt-3">
        <a href="forgot_password" class="text-decoration-none text-primary small">Forgot Password?</a>
      </div>
    </div>
  </div>

  <?php include "../../templates/footer-en.php"; ?>

</body>
</html>