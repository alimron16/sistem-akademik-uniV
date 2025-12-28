<?php
session_start();


// CEK LOGIN

if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}


// KONEKSI DATABASE

include "../../script/config.php";

$message = "";


// PROSES SIMPAN DATA

if (isset($_POST['submit'])) {

    $kd_prodi       = $_POST['kd_prodi'];
    $nm_mhs         = $_POST['nm_mhs'];
    $tempat_lhr_mhs = $_POST['tempat_lhr_mhs'];
    $agama          = $_POST['agama'];
    $tgl_lhr_mhs    = $_POST['tgl_lhr_mhs'];
    $jenis_klmn_mhs = $_POST['jenis_klmn_mhs'];
    $tgl_msk_mhs    = $_POST['tgl_msk_mhs'];
    $kd_status_mhs  = $_POST['kd_status_mhs'];
    $alamat_mhs     = $_POST['alamat_mhs'];
    $tlp_mhs        = $_POST['tlp_mhs'];

    $sql = "INSERT INTO m_mahasiswa 
        (kd_prodi, nm_mhs, tempat_lhr_mhs, agama, tgl_lhr_mhs, jenis_klmn_mhs, tgl_msk_mhs, kd_status_mhs, alamat_mhs, tlp_mhs)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "isssssssss",
        $kd_prodi,
        $nm_mhs,
        $tempat_lhr_mhs,
        $agama,
        $tgl_lhr_mhs,
        $jenis_klmn_mhs,
        $tgl_msk_mhs,
        $kd_status_mhs,
        $alamat_mhs,
        $tlp_mhs
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "success";
    } else {
        $message = "failed";
    }

    mysqli_stmt_close($stmt);
}


// DATA PRODI

$query = "SELECT kd_prodi, nm_prodi FROM m_prodi ORDER BY kd_prodi ASC";
$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>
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

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Form Input Data Mahasiswa</h3>
        </div>

        <div class="card-body p-4">
            <a href="mahasiswa.php" class="btn btn-outline-secondary mb-4">
                &laquo; Kembali
            </a>

            <?php if ($message): ?>
                <div class="alert <?= $message === 'success' ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                    <?= $message === 'success' ? 'Data berhasil disimpan' : 'Gagal menyimpan data'; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Program Studi</label>
                        <select name="kd_prodi" class="form-select" required>
                            <option value="">- Pilih Prodi -</option>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <option value="<?= $row['kd_prodi']; ?>">
                                    <?= $row['kd_prodi']; ?> - <?= $row['nm_prodi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nm_mhs" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lhr_mhs" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lhr_mhs" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Agama</label>
                        <input type="text" name="agama" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_klmn_mhs" class="form-select">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tgl_msk_mhs" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kode Status</label>
                        <input type="text" name="kd_status_mhs" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="tlp_mhs" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat_mhs" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" name="submit" class="btn btn-primary w-100">
                            Simpan Data
                        </button>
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
