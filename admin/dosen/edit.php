<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM m_dosen WHERE no_urut_dosen = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $nm_dosen = $_POST['nm_dosen'];
    $nidn_dosen = $_POST['nidn_dosen'];
    $jns_kelamin_dosen = $_POST['jns_kelamin_dosen'];
    $kd_jabatan_dosen = $_POST['kd_jabatan_dosen'];
    $status_dosen = $_POST['status_dosen'];

    $sql = "UPDATE m_dosen SET nm_dosen=?, nidn_dosen=?, jns_kelamin_dosen=?, kd_jabatan_dosen=?, status_dosen=? WHERE no_urut_dosen=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $nm_dosen, $nidn_dosen, $jns_kelamin_dosen, $kd_jabatan_dosen, $status_dosen, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: dosen.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Dosen</title>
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
            <h3 class="mb-0">Edit Data Dosen</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIDN</label>
                        <input type="text" name="nidn_dosen" class="form-control" value="<?= htmlspecialchars($data['nidn_dosen']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Dosen</label>
                        <input type="text" name="nm_dosen" class="form-control" value="<?= htmlspecialchars($data['nm_dosen']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jns_kelamin_dosen" class="form-select">
                            <option value="L" <?= $data['jns_kelamin_dosen'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?= $data['jns_kelamin_dosen'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="kd_jabatan_dosen" class="form-control" value="<?= htmlspecialchars($data['kd_jabatan_dosen']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status_dosen" class="form-select">
                            <option value="Tetap" <?= $data['status_dosen'] == 'Tetap' ? 'selected' : ''; ?>>Tetap</option>
                            <option value="Kontrak" <?= $data['status_dosen'] == 'Kontrak' ? 'selected' : ''; ?>>Kontrak</option>
                            <option value="LB" <?= $data['status_dosen'] == 'LB' ? 'selected' : ''; ?>>LB</option>
                        </select>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="dosen.php" class="btn btn-secondary">Kembali</a>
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