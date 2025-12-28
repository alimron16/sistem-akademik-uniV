<!-- Sidebar -->
<div class="border-end" id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4 fs-4 border-bottom"><i class="bi bi-mortarboard-fill me-2"></i>uniV</div>
    <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action" href="../dashboard/index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="list-group-item list-group-item-action" href="../mahasiswa/mahasiswa.php"><i class="bi bi-people-fill me-2"></i> Data Mahasiswa</a>
        <a class="list-group-item list-group-item-action" href="../dosen/dosen.php"><i class="bi bi-person-video3 me-2"></i> Data Dosen</a>
        <a class="list-group-item list-group-item-action" href="../prodi/prodi.php"><i class="bi bi-building me-2"></i> Program Studi</a>
        <a class="list-group-item list-group-item-action" href="../matakuliah/matakuliah.php"><i class="bi bi-book me-2"></i> Mata Kuliah</a>
        <a class="list-group-item list-group-item-action" href="../semester/semester.php"><i class="bi bi-calendar-event me-2"></i> Data Semester</a>
        <a class="list-group-item list-group-item-action" href="../krs_dosen/krs_dosen.php"><i class="bi bi-calendar-week me-2"></i> Jadwal Dosen</a>
        <a class="list-group-item list-group-item-action" href="../krs_mhs/krs_mhs.php"><i class="bi bi-card-list me-2"></i> KRS Mahasiswa</a>
        <a class="list-group-item list-group-item-action" href="../nilai/nilai.php"><i class="bi bi-award me-2"></i> Data Nilai</a>
    </div>
    <div class="mt-auto p-3 border-top border-white-50">
        <a href="#" onclick="confirmLogout('../../logout.php'); return false;" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
    </div>
</div>

<!-- Load SweetAlert2 agar tombol logout berfungsi di semua halaman -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmLogout(url) {
    Swal.fire({
        title: 'Yakin ingin keluar?',
        text: "Anda harus login kembali untuk mengakses sistem.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Keluar!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>