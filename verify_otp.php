<?php
session_start();
include "script/config.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

$error = '';
$debug_msg = '';

// Tampilkan OTP jika mode debug (gagal kirim email di localhost)
if (isset($_SESSION['debug_otp'])) {
    $debug_msg = "Info Debug (Localhost): Kode OTP Anda adalah <b>" . $_SESSION['debug_otp'] . "</b>";
    unset($_SESSION['debug_otp']); // Hapus setelah ditampilkan
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $otp_input = trim($_POST["otp"]);
    $email = $_SESSION['reset_email'];

    // Cek OTP di database dan pastikan belum expired
    $sql = "SELECT id_user FROM m_users WHERE email = ? AND otp_code = ? AND otp_expiry > NOW()";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $otp_input);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) === 1) {
        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit;
    } else {
        $error = "Kode OTP salah atau sudah kadaluarsa.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="login-container card shadow-lg border-0" style="width:100%; max-width:400px;">
    <div class="card-body p-5">

        <h3 class="text-center fw-bold mb-3 text-primary">Verifikasi OTP</h3>
        <p class="text-center text-muted mb-4">Masukkan kode 6 digit yang dikirim ke email <b><?= htmlspecialchars($_SESSION['reset_email']); ?></b></p>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger py-2">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-4">
                <label class="form-label">Kode OTP</label>
                <input
                    type="text"
                    name="otp"
                    class="form-control text-center fs-4 letter-spacing-2"
                    maxlength="6"
                    placeholder="XXXXXX"
                    required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Verifikasi
                </button>
            </div>
        </form>

    </div>
</div>

<!-- Script untuk menampilkan OTP jika di localhost -->
<?php if ($debug_msg): ?>
<script>
    Swal.fire({
        icon: 'info',
        title: 'Info Debug',
        html: '<?= $debug_msg; ?>'
    });
</script>
<?php endif; ?>
</body>
</html>