<?php
session_start();
include "script/config.php";

// ===============================
// PHPMailer Manual Include
// ===============================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/script/phpmailer/Exception.php';
require_once __DIR__ . '/script/phpmailer/PHPMailer.php';
require_once __DIR__ . '/script/phpmailer/SMTP.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    // ===============================
    // CEK EMAIL TERDAFTAR
    // ===============================
    $stmt = mysqli_prepare($db, "SELECT id_user FROM m_users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) === 1) {

        // ===============================
        // GENERATE OTP
        // ===============================
        $otp = sprintf("%06d", random_int(0, 999999));
        $expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

        // ===============================
        // SIMPAN OTP
        // ===============================
        $update = mysqli_prepare(
            $db,
            "UPDATE m_users SET otp_code = ?, otp_expiry = ? WHERE email = ?"
        );
        mysqli_stmt_bind_param($update, "sss", $otp, $expiry, $email);
        mysqli_stmt_execute($update);

        // ===============================
        // KIRIM EMAIL
        // ===============================
        $mail = new PHPMailer(true);

        try {
            // SMTP CONFIG
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'alimron0458@gmail.com';   // AUTH USERNAME
            $mail->Password   = 'tgyquhbbqcbuogyn';        // AUTH PASSWORD (APP PASSWORD)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // SENDER & RECEIVER
            $mail->setFrom('alimron0458@gmail.com', 'uniV Admin');
            $mail->addAddress($email);

            // CONTENT
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password OTP - uniV';
            $mail->Body = "
                <p>Halo,</p>
                <p>Kode OTP reset password Anda:</p>
                <h2 style='letter-spacing:3px;'>$otp</h2>
                <p>Berlaku selama <b>15 menit</b>.</p>
                <br>
                <p>Salam,<br><b>uniV Admin</b></p>
            ";
            $mail->AltBody = "Kode OTP reset password Anda: $otp (berlaku 15 menit)";

            $mail->send();

            $_SESSION['reset_email'] = $email;
            header("Location: verify_otp.php");
            exit;

        } catch (Exception $e) {
            // ===============================
            // FALLBACK LOCALHOST
            // ===============================
            $_SESSION['reset_email'] = $email;
            $_SESSION['debug_otp'] = $otp;

            header("Location: verify_otp.php");
            exit;
        }

    } else {
        $error = "Email tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">

<div class="card shadow p-4" style="width:100%; max-width:400px;">
    <h4 class="text-center mb-3 text-primary">Lupa Password</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Email Terdaftar</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="d-grid gap-2">
            <button class="btn btn-primary">Kirim OTP</button>
            <a href="login.php" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
