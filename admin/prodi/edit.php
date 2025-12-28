<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM m_prodi WHERE kd_prodi = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $kd_jenis_prodi = $_POST['kd_jenis_prodi'];
    $nm_prodi = $_POST['nm_prodi'];
    $status_prodi = $_POST['status_prodi'];
    $email_prodi = $_POST['email_prodi'];

    $sql = "UPDATE m_prodi SET kd_jenis_prodi=?, nm_prodi=?, status_prodi=?, email_prodi=? WHERE kd_prodi=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $kd_jenis_prodi, $nm_prodi, $status_prodi, $email_prodi, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: prodi.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
<div class="d-flex" id="wrapper">
    <?php include "../sidebar/sidebar.php"; ?>
    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4 px-3">
            <div class="container-fluid">
                <button class="btn btn-primary" id="sidebarToggle"><i class="bi bi-list"></i></button>
            </div>
        </nav>
        <div class="container-fluid px-4 pb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Edit Data Prodi</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Jenis Prodi</label>
                        <input type="text" name="kd_jenis_prodi" class="form-control" value="<?= htmlspecialchars($data['kd_jenis_prodi']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Prodi</label>
                        <input type="text" name="nm_prodi" class="form-control" value="<?= htmlspecialchars($data['nm_prodi']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Prodi</label>
                        <select name="status_prodi" class="form-select">
                            <option value="A" <?= $data['status_prodi'] == 'A' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="N" <?= $data['status_prodi'] == 'N' ? 'selected' : ''; ?>>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Prodi</label>
                        <input type="email" name="email_prodi" class="form-control" value="<?= htmlspecialchars($data['email_prodi']); ?>">
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="prodi.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.getElementById("sidebarToggle");
    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", function (e) {
            e.preventDefault();
            document.body.classList.toggle("sb-sidenav-toggled");
        });
    }
});
</script>
</body>
</html>