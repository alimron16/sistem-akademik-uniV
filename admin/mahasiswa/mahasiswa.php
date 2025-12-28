<?php
session_start();


// CEK LOGIN

if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../../login.php");
    exit;
}


// KONEKSI DATABASE

include "../../script/config.php";


// QUERY DATA MAHASISWA

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$result_total = mysqli_query($db, "SELECT COUNT(*) as total FROM m_mahasiswa");
$total_rows = mysqli_fetch_assoc($result_total)['total'];
$total_pages = ceil($total_rows / $limit);

$query = "SELECT m.*, p.nm_prodi 
          FROM m_mahasiswa m
          JOIN m_prodi p ON m.kd_prodi = p.kd_prodi
          ORDER BY m.nim_mhs ASC LIMIT $start, $limit";
$result_mhs = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../style.css">
</head>

<body>
<div class="d-flex" id="wrapper">

    <!-- SIDEBAR -->
    <?php include "../sidebar/sidebar.php"; ?>

    <!-- PAGE CONTENT -->
    <div id="page-content-wrapper">

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4 px-3">
            <div class="container-fluid">
                <button class="btn btn-primary" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-brand ms-3 mb-0 h1">Data Mahasiswa</span>
            </div>
        </nav>

        <!-- CONTENT -->
        <div class="container-fluid px-4 pb-5">

            <!-- BUTTON TAMBAH -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="input.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Mahasiswa
                </a>
            </div>

            <!-- TABLE -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($result_mhs) > 0) {
                                    $no = $start + 1;
                                    while ($row = mysqli_fetch_assoc($result_mhs)) {
                                ?>
                                <tr class="align-middle">
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nim_mhs']); ?></td>
                                    <td><?= htmlspecialchars($row['nm_mhs']); ?></td>
                                    <td><?= htmlspecialchars($row['nm_prodi']); ?></td>
                                    <td><?= htmlspecialchars($row['alamat_mhs']); ?></td>
                                    <td>
                                        <a href="edit.php?nim=<?= $row['nim_mhs']; ?>" class="btn btn-warning btn-sm text-white">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="#"
                                           onclick="event.preventDefault(); confirmDelete('delete.php?nim=<?= $row['nim_mhs']; ?>');"
                                           class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">Data mahasiswa belum tersedia</td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PAGINATION -->
            <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page - 1; ?>">Prev</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page + 1; ?>">Next</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- SCRIPT -->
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

function confirmDelete(url) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>
</body>
</html>
