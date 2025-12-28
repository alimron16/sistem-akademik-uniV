<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$success = false;
$error_message = "Terjadi kesalahan.";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($db, "DELETE FROM m_semester WHERE kd_semester = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        try {
            if (mysqli_stmt_execute($stmt)) {
                $success = true;
            } else {
                $error_message = "Gagal menghapus data.";
            }
        } catch (mysqli_sql_exception $e) {
            $error_message = "Data tidak dapat dihapus karena semester ini digunakan di data KRS atau Nilai.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        <?php if ($success): ?>
            Swal.fire({ position: 'top-end', icon: 'success', title: 'Data berhasil dihapus', showConfirmButton: false, timer: 1500, toast: true }).then(() => { window.location.href = 'semester.php'; });
        <?php else: ?>
            Swal.fire({ title: 'Gagal!', text: '<?= $error_message; ?>', icon: 'error' }).then(() => { window.location.href = 'semester.php'; });
        <?php endif; ?>
    </script>
</body>
</html>