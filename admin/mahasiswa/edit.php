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
$data_mhs = null;


// AMBIL DATA MAHASISWA

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    $sql_get = "SELECT * FROM m_mahasiswa WHERE nim_mhs = ?";
    $stmt = mysqli_prepare($db, $sql_get);
    mysqli_stmt_bind_param($stmt, "i", $nim);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data_mhs = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}


// UPDATE DATA

if (isset($_POST['update'])) {

    $nim_old        = $_POST['nim_mhs_old'];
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

    $sql_update = "UPDATE m_mahasiswa SET
        kd_prodi = ?, nm_mhs = ?, tempat_lhr_mhs = ?, agama = ?, 
        tgl_lhr_mhs = ?, jenis_klmn_mhs = ?, tgl_msk_mhs = ?, kd_status_mhs = ?, 
        alamat_mhs = ?, tlp_mhs = ?
        WHERE nim_mhs = ?";

    $stmt = mysqli_prepare($db, $sql_update);
    mysqli_stmt_bind_param(
        $stmt,
        "isssssssssi",
        $kd_prodi,
        $nm_mhs,
        $tempat_lhr_mhs,
        $agama,
        $tgl_lhr_mhs,
        $jenis_klmn_mhs,
        $tgl_msk_mhs,
        $kd_status_mhs,
        $alamat_mhs,
        $tlp_mhs,
        $nim_old
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: mahasiswa.php");
        exit;
    } else {
        $message = "Gagal mengupdate data";
    }
    mysqli_stmt_close($stmt);
}


// DATA PRODI

$query_prodi = "SELECT kd_prodi, nm_prodi FROM m_prodi ORDER BY kd_prodi ASC";
$result_prodi = mysqli_query($db, $query_prodi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style.css">
</head>

<body class="bg-light">

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <?php include "../sidebar/sidebar.php"; ?>

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- Top navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4 px-3">
            <div class="container-fluid">
                <button class="btn btn-primary" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container-fluid py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">Form Edit Data Mahasiswa</h3>
                            <a href="mahasiswa.php" class="btn btn-sm btn-secondary">Kembali</a>
                        </div>

                        <div class="card-body p-4">
                            <?php if ($message): ?>
                                <div class="alert alert-danger"><?= $message; ?></div>
                            <?php endif; ?>

                            <?php if ($data_mhs): ?>
                            <form method="post">
            <input type="hidden" name="nim_mhs_old" value="<?= htmlspecialchars($data_mhs['nim_mhs']); ?>">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">NIM</label>
                    <input type="text" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['nim_mhs']); ?>" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Program Studi</label>
                    <select name="kd_prodi" class="form-select" required>
                        <?php while ($row = mysqli_fetch_assoc($result_prodi)): ?>
                            <option value="<?= $row['kd_prodi']; ?>"
                                <?= $row['kd_prodi'] == $data_mhs['kd_prodi'] ? 'selected' : ''; ?>>
                                <?= $row['kd_prodi']; ?> - <?= $row['nm_prodi']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nm_mhs" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['nm_mhs']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lhr_mhs" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['tempat_lhr_mhs']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lhr_mhs" class="form-control"
                        value="<?= $data_mhs['tgl_lhr_mhs']; ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Agama</label>
                    <input type="text" name="agama" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['agama']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_klmn_mhs" class="form-select">
                        <option value="L" <?= $data_mhs['jenis_klmn_mhs'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="P" <?= $data_mhs['jenis_klmn_mhs'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tgl_msk_mhs" class="form-control"
                        value="<?= $data_mhs['tgl_msk_mhs']; ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kode Status</label>
                    <input type="text" name="kd_status_mhs" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['kd_status_mhs']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="tlp_mhs" class="form-control"
                        value="<?= htmlspecialchars($data_mhs['tlp_mhs']); ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_mhs" class="form-control" rows="3"><?= htmlspecialchars($data_mhs['alamat_mhs']); ?></textarea>
                </div>

                <div class="col-12 mt-4 d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-primary w-100">
                        Update Data
                    </button>
                </div>

            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-warning">Data mahasiswa tidak ditemukan.</div>
        <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script untuk Toggle Sidebar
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
