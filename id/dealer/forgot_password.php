<?php
session_start();
require_once "../../config/database.php";

$message = "";

// Proses kirim email reset password
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    // Cek apakah email ada di database
    $stmt = $conn->prepare("SELECT id, name FROM dealers WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $dealer = $result->fetch_assoc();
        $token = bin2hex(random_bytes(32)); // Token acak aman

        // Simpan token ke database
        $expire_time = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $insert = $conn->prepare("UPDATE dealers SET reset_token = ?, reset_expiry = ? WHERE id = ?");
        $insert->bind_param("ssi", $token, $expire_time, $dealer['id']);
        $insert->execute();

        // URL reset
        $reset_link = "https://kabisindonesia.com/id/dealer/reset_password?token=" . $token;

        // Kirim email (gunakan PHPMailer di server production)
        $subject = "Reset Password Akun Dealer Kabis Indonesia";
        $message_body = "
            <p>Halo <strong>{$dealer['name']}</strong>,</p>
            <p>Kami menerima permintaan untuk mengatur ulang password akun dealer Anda.</p>
            <p>Klik tautan berikut untuk mengganti password Anda:</p>
            <p><a href='$reset_link'>$reset_link</a></p>
            <p><small>Tautan ini berlaku selama 1 jam.</small></p>
            <br>
            <p>Salam,</p>
            <p><strong>Kabis Indonesia</strong></p>
        ";

        // Mengirim email menggunakan fungsi mail() (sementara)
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: no-reply@kabisindonesia.com\r\n";

        if (mail($email, $subject, $message_body, $headers)) {
            $message = "<div class='alert alert-success text-center'>Tautan reset password telah dikirim ke email Anda.</div>";
        } else {
            $message = "<div class='alert alert-warning text-center'>Gagal mengirim email. Coba lagi nanti.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>Email tidak terdaftar.</div>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password | Kabis Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include "../../templates/header.php"; ?>

  <div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-lg p-4 border-0" style="max-width: 400px; width: 100%; border-radius: 1rem;">
      <div class="text-center mb-4">
        <img src="../assets/img/logo.webp" alt="Logo" height="80">
        <h4 class="text-center text-primary fw-bold mb-3">Lupa Password</h4>
      </div>

      <?= $message ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label">Masukkan Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Kirim Tautan Reset</button>
      </form>

      <div class="text-center mt-3">
        <a href="login" class="text-decoration-none text-primary small">Kembali ke Login</a>
      </div>
    </div>
  </div>

  <?php include "../../templates/footer.php"; ?>

</body>
</html>