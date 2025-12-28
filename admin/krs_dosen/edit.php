<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

$id = $_GET['id'];
$query = "SELECT * FROM t_krs_dosen WHERE id_krs_dosen = ?";
$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (isset($_POST['update'])) {
    $kd_mtk_dosen = $_POST['kd_mtk_dosen'];
    $kd_dosen = $_POST['kd_dosen'];
    $thn_semester = $_POST['thn_semester'];
    $hari_mengajar = $_POST['hari_mengajar'];
    $waktu_mengajar = $_POST['waktu_mengajar'];
    $kelas_mengajar = $_POST['kelas_mengajar'];

    $sql = "UPDATE t_krs_dosen SET kd_mtk_dosen=?, kd_dosen=?, thn_semester=?, hari_mengajar=?, waktu_mengajar=?, kelas_mengajar=? WHERE id_krs_dosen=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "iiisssi", $kd_mtk_dosen, $kd_dosen, $thn_semester, $hari_mengajar, $waktu_mengajar, $kelas_mengajar, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: krs_dosen.php");
        exit;
    }
}

$mk_res = mysqli_query($db, "SELECT * FROM m_mata_kuliah ORDER BY nm_matakuliah ASC");
$dosen_res = mysqli_query($db, "SELECT * FROM m_dosen ORDER BY nm_dosen ASC");
$sem_res = mysqli_query($db, "SELECT * FROM m_semester ORDER BY thn_semester DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal Dosen</title>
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
            <h3 class="mb-0">Edit Jadwal Mengajar</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="kd_mtk_dosen" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($mk_res)): ?>
                                <option value="<?= $r['kd_matakuliah']; ?>" <?= $r['kd_matakuliah'] == $data['kd_mtk_dosen'] ? 'selected' : ''; ?>>
                                    <?= $r['nm_matakuliah']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dosen</label>
                        <select name="kd_dosen" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($dosen_res)): ?>
                                <option value="<?= $r['no_urut_dosen']; ?>" <?= $r['no_urut_dosen'] == $data['kd_dosen'] ? 'selected' : ''; ?>>
                                    <?= $r['nm_dosen']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <select name="thn_semester" class="form-select" required>
                            <?php while($r = mysqli_fetch_assoc($sem_res)): ?>
                                <option value="<?= $r['kd_semester']; ?>" <?= $r['kd_semester'] == $data['thn_semester'] ? 'selected' : ''; ?>>
                                    <?= $r['thn_semester']; ?> - <?= $r['ket_semester']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hari</label>
                        <select name="hari_mengajar" class="form-select">
                            <?php 
                            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                            foreach($days as $day): ?>
                                <option value="<?= $day; ?>" <?= $data['hari_mengajar'] == $day ? 'selected' : ''; ?>><?= $day; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu</label>
                        <input type="time" name="waktu_mengajar" class="form-control" value="<?= $data['waktu_mengajar']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas_mengajar" class="form-control" value="<?= htmlspecialchars($data['kelas_mengajar']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="krs_dosen.php" class="btn btn-secondary">Kembali</a>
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