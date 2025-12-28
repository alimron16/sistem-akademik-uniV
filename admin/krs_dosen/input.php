<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

if (isset($_POST['submit'])) {
    $kd_mtk_dosen = $_POST['kd_mtk_dosen'];
    $kd_dosen = $_POST['kd_dosen'];
    $thn_semester = $_POST['thn_semester'];
    $hari_mengajar = $_POST['hari_mengajar'];
    $waktu_mengajar = $_POST['waktu_mengajar'];
    $kelas_mengajar = $_POST['kelas_mengajar'];

    $sql = "INSERT INTO t_krs_dosen (kd_mtk_dosen, kd_dosen, thn_semester, hari_mengajar, waktu_mengajar, kelas_mengajar) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "iiisss", $kd_mtk_dosen, $kd_dosen, $thn_semester, $hari_mengajar, $waktu_mengajar, $kelas_mengajar);
    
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
    <title>Input Jadwal Dosen</title>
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
            <h3 class="mb-0">Input Jadwal Mengajar</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="kd_mtk_dosen" class="form-select" required>
                            <option value="">- Pilih MK -</option>
                            <?php while($r = mysqli_fetch_assoc($mk_res)): ?>
                                <option value="<?= $r['kd_matakuliah']; ?>"><?= $r['nm_matakuliah']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dosen</label>
                        <select name="kd_dosen" class="form-select" required>
                            <option value="">- Pilih Dosen -</option>
                            <?php while($r = mysqli_fetch_assoc($dosen_res)): ?>
                                <option value="<?= $r['no_urut_dosen']; ?>"><?= $r['nm_dosen']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <select name="thn_semester" class="form-select" required>
                            <option value="">- Pilih Semester -</option>
                            <?php while($r = mysqli_fetch_assoc($sem_res)): ?>
                                <option value="<?= $r['kd_semester']; ?>"><?= $r['thn_semester']; ?> - <?= $r['ket_semester']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hari</label>
                        <select name="hari_mengajar" class="form-select">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu</label>
                        <input type="time" name="waktu_mengajar" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas_mengajar" class="form-control" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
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