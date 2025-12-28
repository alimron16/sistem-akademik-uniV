<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM t_krs_mhs WHERE id_krs_mhs = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $nim_mhs = $_POST['nim_mhs'];
    $kd_matakuliah = $_POST['kd_matakuliah'];
    $thn_semester = $_POST['thn_semester'];
    $kd_prodi = $_POST['kd_prodi'];
    $kd_kelas = $_POST['kd_kelas'];

    $sql = "UPDATE t_krs_mhs SET nim_mhs=?, kd_matakuliah=?, thn_semester=?, kd_prodi=?, kd_kelas=? WHERE id_krs_mhs=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "iiiisi", $nim_mhs, $kd_matakuliah, $thn_semester, $kd_prodi, $kd_kelas, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: krs_mhs.php");
        exit;
    }
}

$mhs_res = mysqli_query($db, "SELECT * FROM m_mahasiswa ORDER BY nm_mhs ASC");
$mk_res = mysqli_query($db, "SELECT * FROM m_mata_kuliah ORDER BY nm_matakuliah ASC");
$sem_res = mysqli_query($db, "SELECT * FROM m_semester ORDER BY thn_semester DESC");
$prodi_res = mysqli_query($db, "SELECT * FROM m_prodi ORDER BY nm_prodi ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit KRS Mahasiswa</title>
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
            <h3 class="mb-0">Edit KRS Mahasiswa</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mahasiswa</label>
                        <select name="nim_mhs" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($mhs_res)): ?>
                                <option value="<?= $r['nim_mhs']; ?>" <?= $r['nim_mhs'] == $data['nim_mhs'] ? 'selected' : ''; ?>>
                                    <?= $r['nim_mhs']; ?> - <?= $r['nm_mhs']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="kd_matakuliah" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($mk_res)): ?>
                                <option value="<?= $r['kd_matakuliah']; ?>" <?= $r['kd_matakuliah'] == $data['kd_matakuliah'] ? 'selected' : ''; ?>>
                                    <?= $r['nm_matakuliah']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <select name="thn_semester" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($sem_res)): ?>
                                <option value="<?= $r['kd_semester']; ?>" <?= $r['kd_semester'] == $data['thn_semester'] ? 'selected' : ''; ?>>
                                    <?= $r['thn_semester']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prodi</label>
                        <select name="kd_prodi" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($prodi_res)): ?>
                                <option value="<?= $r['kd_prodi']; ?>" <?= $r['kd_prodi'] == $data['kd_prodi'] ? 'selected' : ''; ?>>
                                    <?= $r['nm_prodi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kd_kelas" class="form-control" value="<?= htmlspecialchars($data['kd_kelas']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="krs_mhs.php" class="btn btn-secondary">Kembali</a>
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