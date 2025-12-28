<?php
session_start();
include "script/config.php";

if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: login.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pass1 = $_POST["pass1"];
    $pass2 = $_POST["pass2"];
    $email = $_SESSION['reset_email'];

    if ($pass1 !== $pass2) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Hash password baru
        $new_hash = password_hash($pass1, PASSWORD_DEFAULT);

        // Update password dan hapus OTP
        $sql = "UPDATE m_users SET password_hash = ?, otp_code = NULL, otp_expiry = NULL WHERE email = ?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $new_hash, $email);
        
        if (mysqli_stmt_execute($stmt)) {
            // Bersihkan session reset
            unset($_SESSION['reset_email']);
            unset($_SESSION['otp_verified']);
            
            echo "<script>
                alert('Password berhasil diubah! Silakan login.');
                window.location.href='login.php';
            </script>";
            exit;
        } else {
            $error = "Gagal mengupdate password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="login-container card shadow-lg border-0" style="width:100%; max-width:400px;">
    <div class="card-body p-5">

        <h3 class="text-center fw-bold mb-3 text-primary">Password Baru</h3>
        <p class="text-center text-muted mb-4">Silakan masukkan password baru Anda.</p>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger py-2">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="pass1" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="pass2" class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Simpan Password
                </button>
            </div>
        </form>

    </div>
</div>
</body>
</html>