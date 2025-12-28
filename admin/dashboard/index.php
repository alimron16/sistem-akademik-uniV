<?php
// Cek session untuk mencegah akses langsung ke file view
session_start();
if (session_status() === PHP_SESSION_NONE) {
    header("Location: ../../login.php");
    exit;
}

// Include database configuration
include "../../script/config.php";

// Query to count total mahasiswa
$sql_mhs = "SELECT COUNT(*) AS total FROM m_mahasiswa";
$result_mhs = mysqli_query($db, $sql_mhs);
$count_mhs = mysqli_fetch_assoc($result_mhs)['total'];

// Query to count total dosen
$sql_dosen = "SELECT COUNT(*) AS total FROM m_dosen";
$result_dosen = mysqli_query($db, $sql_dosen);
$count_dosen = mysqli_fetch_assoc($result_dosen)['total'];

// Query to count total prodi
$sql_prodi = "SELECT COUNT(*) AS total FROM m_prodi";
$result_prodi = mysqli_query($db, $sql_prodi);
$count_prodi = mysqli_fetch_assoc($result_prodi)['total'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Include Sidebar -->
        <?php include "../sidebar/sidebar.php"; ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4 px-3">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle"><i class="bi bi-list"></i></button>
                    <span class="navbar-brand ms-3 mb-0 h1">Dashboard Overview</span>
                    <span class="text-muted">Halo, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)</span>
                </div>
            </nav>

            <div class="container-fluid">
                <div class="row g-4">
                    <!-- Card Mahasiswa -->
                    <div class="col-md-4">
                        <div class="card bg-primary text-white shadow h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Mahasiswa</h5>
                                <h2 class="display-4 fw-bold"><?php echo $count_mhs; ?></h2>
                                <a href="../mahasiswa/mahasiswa.php" class="text-white text-decoration-none stretched-link">Lihat Detail </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card Dosen -->
                    <div class="col-md-4">
                        <div class="card bg-success text-white shadow h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Dosen</h5>
                                <h2 class="display-4 fw-bold"><?php echo $count_dosen; ?></h2>
                                <a href="../dosen/dosen.php" class="text-white text-decoration-none stretched-link">Lihat Detail </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card Prodi -->
                    <div class="col-md-4">
                        <div class="card bg-warning text-dark shadow h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Prodi</h5>
                                <h2 class="display-4 fw-bold"><?php echo $count_prodi; ?></h2>
                                <a href="../prodi/prodi.php" class="text-dark text-decoration-none stretched-link">Lihat Detail </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });
    </script>
</body>
</html>