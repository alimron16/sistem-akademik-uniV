<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}
include "../../script/config.php";

if (isset($_POST['submit'])) {
    $thn_semester = $_POST['thn_semester'];
    $kd_dosen = $_POST['kd_dosen'];
    $nim_mhs = $_POST['nim_mhs'];
    $kd_matakuliah = $_POST['kd_matakuliah'];
    $absensi = $_POST['absensi'];
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    $sql = "INSERT INTO t_nilai_khs (thn_semester, kd_dosen, nim_mhs, kd_matakuliah, absensi, tugas, uts, uas) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "iiiidddd", $thn_semester, $kd_dosen, $nim_mhs, $kd_matakuliah, $absensi, $tugas, $uts, $uas);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: nilai.php");
        exit;
    }
}

$mhs_res = mysqli_query($db, "SELECT * FROM m_mahasiswa ORDER BY nm_mhs ASC");
$mk_res = mysqli_query($db, "SELECT * FROM m_mata_kuliah ORDER BY nm_matakuliah ASC");
$dosen_res = mysqli_query($db, "SELECT * FROM m_dosen ORDER BY nm_dosen ASC");
$sem_res = mysqli_query($db, "SELECT * FROM m_semester ORDER BY thn_semester DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai Mahasiswa</title>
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
            <h3 class="mb-0">Input Nilai Mahasiswa</h3>
        </div>
        <div class="card-body p-4">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mahasiswa</label>
                        <select name="nim_mhs" class="form-select" required>
                            <option value="">- Pilih Mahasiswa -</option>
                            <?php while($r = mysqli_fetch_assoc($mhs_res)): ?>
                                <option value="<?= $r['nim_mhs']; ?>"><?= $r['nim_mhs']; ?> - <?= $r['nm_mhs']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="kd_matakuliah" class="form-select" required>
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
                                <option value="<?= $r['kd_semester']; ?>"><?= $r['thn_semester']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Absensi</label>
                        <input type="number" step="0.01" name="absensi" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tugas</label>
                        <input type="number" step="0.01" name="tugas" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">UTS</label>
                        <input type="number" step="0.01" name="uts" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">UAS</label>
                        <input type="number" step="0.01" name="uas" class="form-control" required>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                        <a href="nilai.php" class="btn btn-secondary">Kembali</a>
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