<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM m_semester WHERE kd_semester = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $ket_semester = $_POST['ket_semester'];
    $thn_semester = $_POST['thn_semester'];

    $sql = "UPDATE m_semester SET ket_semester=?, thn_semester=? WHERE kd_semester=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $ket_semester, $thn_semester, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: semester.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Semester</title>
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
            <h3 class="mb-0">Edit Data Semester</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Keterangan Semester</label>
                        <select name="ket_semester" class="form-select">
                            <option value="Ganjil" <?= $data['ket_semester'] == 'Ganjil' ? 'selected' : ''; ?>>Ganjil</option>
                            <option value="Genap" <?= $data['ket_semester'] == 'Genap' ? 'selected' : ''; ?>>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tahun Semester</label>
                        <input type="text" name="thn_semester" class="form-control" value="<?= htmlspecialchars($data['thn_semester']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="semester.php" class="btn btn-secondary">Kembali</a>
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