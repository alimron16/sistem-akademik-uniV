<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM m_mata_kuliah WHERE kd_matakuliah = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $kd_prodi = $_POST['kd_prodi'];
    $nm_matakuliah = $_POST['nm_matakuliah'];
    $jml_sks_matakuliah = $_POST['jml_sks_matakuliah'];
    $semester_kuliah = $_POST['semester_kuliah'];

    $sql = "UPDATE m_mata_kuliah SET kd_prodi=?, nm_matakuliah=?, jml_sks_matakuliah=?, semester_kuliah=? WHERE kd_matakuliah=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "isssi", $kd_prodi, $nm_matakuliah, $jml_sks_matakuliah, $semester_kuliah, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: matakuliah.php");
        exit;
    }
}

$prodi_res = mysqli_query($db, "SELECT * FROM m_prodi ORDER BY nm_prodi ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah</title>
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
            <h3 class="mb-0">Edit Mata Kuliah</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Program Studi</label>
                        <select name="kd_prodi" class="form-select" required>
                            <?php while($p = mysqli_fetch_assoc($prodi_res)): ?>
                                <option value="<?= $p['kd_prodi']; ?>" <?= $p['kd_prodi'] == $data['kd_prodi'] ? 'selected' : ''; ?>>
                                    <?= $p['nm_prodi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nm_matakuliah" class="form-control" value="<?= htmlspecialchars($data['nm_matakuliah']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" name="jml_sks_matakuliah" class="form-control" value="<?= htmlspecialchars($data['jml_sks_matakuliah']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <input type="text" name="semester_kuliah" class="form-control" value="<?= htmlspecialchars($data['semester_kuliah']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="matakuliah.php" class="btn btn-secondary">Kembali</a>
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