<?php
session_start();

// Cek Login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}

include "../../script/config.php";

$success = false;
$error_message = "Terjadi kesalahan.";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // Query Delete menggunakan Prepared Statement untuk keamanan
    $sql = "DELETE FROM m_mahasiswa WHERE nim_mhs = ?";
    $stmt = mysqli_prepare($db, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $nim);
        try {
            if (mysqli_stmt_execute($stmt)) {
                $success = true;
            } else {
                $error_message = "Gagal menghapus data.";
            }
        } catch (mysqli_sql_exception $e) {
            $error_message = "Data tidak dapat dihapus karena mahasiswa ini memiliki data KRS atau Nilai.";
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
            Swal.fire({ position: 'top-end', icon: 'success', title: 'Data berhasil dihapus', showConfirmButton: false, timer: 1500, toast: true }).then(() => { window.location.href = 'mahasiswa.php'; });
        <?php else: ?>
            Swal.fire({ title: 'Gagal!', text: '<?= $error_message; ?>', icon: 'error' }).then(() => { window.location.href = 'mahasiswa.php'; });
        <?php endif; ?>
    </script>
</body>
</html>