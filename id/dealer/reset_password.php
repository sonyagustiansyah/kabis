<?php
session_start();
include "../../config/database.php";

$message = "";

// Jika token dikirim via URL
if (isset($_GET['token'])) {
    $token = $conn->real_escape_string($_GET['token']);
    
    // Cek token valid
    $result = $conn->query("SELECT * FROM password_resets WHERE token='$token' AND expires_at > NOW()");
    if ($result->num_rows == 0) {
        $message = "<div class='alert alert-danger'>Token tidak valid atau sudah kedaluwarsa.</div>";
        $valid_token = false;
    } else {
        $valid_token = true;
        $row = $result->fetch_assoc();
        $email = $row['email'];
    }
} else {
    $message = "<div class='alert alert-danger'>Token tidak ditemukan.</div>";
    $valid_token = false;
}

// Jika form reset password dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
    $token = $conn->real_escape_string($_POST['token']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek token valid kembali
    $check = $conn->query("SELECT * FROM password_resets WHERE token='$token' AND expires_at > NOW()");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $email = $row['email'];

        // Update password dealer
        $conn->query("UPDATE dealers SET password='$password' WHERE email='$email'");

        // Hapus token setelah digunakan
        $conn->query("DELETE FROM password_resets WHERE email='$email'");

        $message = "<div class='alert alert-success'>Password berhasil direset! Silakan <a href='login' class='alert-link'>login di sini</a>.</div>";
        $valid_token = false;
    } else {
        $message = "<div class='alert alert-danger'>Token tidak valid atau sudah kedaluwarsa.</div>";
        $valid_token = false;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include "../../templates/header.php"; ?>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%;">
            <div class="text-center mb-4">
                <img src="../assets/img/logo.webp" alt="Logo" height="80">
                <h4 class="mt-3 text-primary fw-bold">Reset Password</h4>
            </div>

            <?= $message ?>

            <?php if ($valid_token): ?>
            <form method="POST" action="">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <?php include "../../templates/footer.php"; ?>

</body>
</html>