<?php
ob_start();
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ============================
// KONEKSI DATABASE
// ============================
include "script/config.php";

$error = '';

// ============================
// JIKA SUDAH LOGIN
// ============================
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: admin/dashboard/index.php");
    exit;
}

// ============================
// PROSES LOGIN
// ============================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty(trim($_POST["username"])) || empty(trim($_POST["password"]))) {
        $error = "Silakan masukkan username dan password.";
    } else {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        // SESUAI TABEL users
        $sql = "SELECT id_user, username, password_hash, role, is_active 
                FROM m_users 
                WHERE username = ? 
                LIMIT 1";

        if ($stmt = mysqli_prepare($db, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $username);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) === 1) {
                    mysqli_stmt_bind_result(
                        $stmt,
                        $id_user,
                        $db_username,
                        $password_hash,
                        $role,
                        $is_active
                    );

                    mysqli_stmt_fetch($stmt);

                    if ($is_active == 1) {
                        if (password_verify($password, $password_hash)) {

                            // SET SESSION
                            $_SESSION["login"] = true;
                            $_SESSION["id_user"] = $id_user;
                            $_SESSION["username"] = $db_username;
                            $_SESSION["role"] = $role;

                            session_regenerate_id(true);

                            header("Location: index.php");
                            exit;
                        } else {
                            $error = "Password yang Anda masukkan salah.";
                        }
                    } else {
                        $error = "Akun Anda dinonaktifkan.";
                    }
                } else {
                    $error = "Username tidak ditemukan.";
                }
            } else {
                $error = "Terjadi kesalahan saat eksekusi query.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan pada database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="login-container card shadow-lg border-0" style="width:100%; max-width:400px;">
    <div class="card-body p-5">

        <h2 class="text-center fw-bold mb-2 text-primary"><i class="bi bi-mortarboard me-2"></i>uniV</h2>
        <p class="text-center text-muted mb-4">Silakan login untuk melanjutkan</p>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger py-2">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3 text-end">
                <a href="forgot_password.php" class="text-decoration-none">Lupa Password?</a>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    Login
                </button>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
