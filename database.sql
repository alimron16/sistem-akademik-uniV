-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Des 2025 pada 16.36
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujikom`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_dosen`
--

CREATE TABLE `m_dosen` (
  `no_urut_dosen` int(11) NOT NULL,
  `nm_dosen` varchar(132) NOT NULL,
  `nidn_dosen` varchar(20) NOT NULL,
  `jns_kelamin_dosen` varchar(2) NOT NULL,
  `kd_jabatan_dosen` varchar(2) NOT NULL,
  `status_dosen` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_dosen`
--

INSERT INTO `m_dosen` (`no_urut_dosen`, `nm_dosen`, `nidn_dosen`, `jns_kelamin_dosen`, `kd_jabatan_dosen`, `status_dosen`) VALUES
(1, 'Dr. Andi Saputra', '0123456789', 'L', '01', 'Aktif'),
(2, 'Siti Rahmawati, M.Kom', '9876543210', 'P', '02', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_mahasiswa`
--

CREATE TABLE `m_mahasiswa` (
  `nim_mhs` int(11) NOT NULL,
  `kd_prodi` int(11) NOT NULL,
  `nm_mhs` varchar(50) NOT NULL,
  `tempat_lhr_mhs` varchar(30) NOT NULL,
  `agama` varchar(30) NOT NULL,
  `tgl_lhr_mhs` date NOT NULL,
  `jenis_klmn_mhs` varchar(2) NOT NULL,
  `tgl_msk_mhs` date NOT NULL,
  `kd_status_mhs` varchar(2) NOT NULL,
  `alamat_mhs` varchar(500) NOT NULL,
  `tlp_mhs` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_mahasiswa`
--

INSERT INTO `m_mahasiswa` (`nim_mhs`, `kd_prodi`, `nm_mhs`, `tempat_lhr_mhs`, `agama`, `tgl_lhr_mhs`, `jenis_klmn_mhs`, `tgl_msk_mhs`, `kd_status_mhs`, `alamat_mhs`, `tlp_mhs`) VALUES
(1, 1, 'Budi Santoso', 'Jakarta', 'Islam', '2003-04-12', 'L', '2021-09-01', 'A', 'Jl. Merdeka No.1', '081234567890'),
(2, 2, 'Dewi Lestari', 'Bandung', 'Islam', '2003-08-22', 'P', '2021-09-01', 'A', 'Jl. Asia Afrika No.10', '082345678901'),
(3, 1, 'Al Imron', 'Tangerang', 'ISLAM', '1998-06-16', 'L', '2022-12-12', 'A', 'Tenjo', '08389723892');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_mata_kuliah`
--

CREATE TABLE `m_mata_kuliah` (
  `kd_matakuliah` int(11) NOT NULL,
  `kd_prodi` int(11) NOT NULL,
  `nm_matakuliah` varchar(132) NOT NULL,
  `jml_sks_matakuliah` varchar(2) NOT NULL,
  `semester_kuliah` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_mata_kuliah`
--

INSERT INTO `m_mata_kuliah` (`kd_matakuliah`, `kd_prodi`, `nm_matakuliah`, `jml_sks_matakuliah`, `semester_kuliah`) VALUES
(1, 1, 'Algoritma dan Pemrograman', '3', '1'),
(2, 1, 'Basis Data', '3', '3'),
(3, 2, 'Pengantar Sistem Informasi', '3', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_prodi`
--

CREATE TABLE `m_prodi` (
  `kd_prodi` int(11) NOT NULL,
  `kd_jenis_prodi` varchar(5) NOT NULL,
  `nm_prodi` varchar(100) NOT NULL,
  `status_prodi` varchar(2) NOT NULL,
  `email_prodi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_prodi`
--

INSERT INTO `m_prodi` (`kd_prodi`, `kd_jenis_prodi`, `nm_prodi`, `status_prodi`, `email_prodi`) VALUES
(1, 'S1', 'Teknik Informatika', 'A', 'ti@kampus.ac.id'),
(2, 'S1', 'Sistem Informasi', 'A', 'si@kampus.ac.id');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_semester`
--

CREATE TABLE `m_semester` (
  `kd_semester` int(11) NOT NULL,
  `ket_semester` varchar(20) NOT NULL,
  `thn_semester` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_semester`
--

INSERT INTO `m_semester` (`kd_semester`, `ket_semester`, `thn_semester`) VALUES
(1, 'Ganjil', '2023/2024'),
(2, 'Genap', '2023/2024');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_users`
--

CREATE TABLE `m_users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `ref_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_users`
--

INSERT INTO `m_users` (`id_user`, `username`, `email`, `password_hash`, `role`, `ref_id`, `is_active`, `created_at`, `updated_at`, `otp_code`, `otp_expiry`) VALUES
(1, 'admin', 'alimron221@gmail.com', '$2y$10$jabkI/hIrOBWlyUnLC5be.rw/SvLijtsD8fVUW./WIYmHGD.F4mju', 'admin', NULL, 1, '2025-12-21 13:57:20', '2025-12-21 14:25:48', '988826', '2025-12-21 15:40:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_krs_dosen`
--

CREATE TABLE `t_krs_dosen` (
  `id_krs_dosen` int(11) NOT NULL,
  `kd_mtk_dosen` int(11) NOT NULL,
  `kd_dosen` int(11) NOT NULL,
  `thn_semester` int(11) NOT NULL,
  `hari_mengajar` varchar(30) NOT NULL,
  `waktu_mengajar` time NOT NULL,
  `kelas_mengajar` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `t_krs_dosen`
--

INSERT INTO `t_krs_dosen` (`id_krs_dosen`, `kd_mtk_dosen`, `kd_dosen`, `thn_semester`, `hari_mengajar`, `waktu_mengajar`, `kelas_mengajar`) VALUES
(1, 1, 1, 1, 'Senin', '08:00:00', 'A'),
(2, 2, 2, 1, 'Rabu', '10:00:00', 'B');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_krs_mhs`
--

CREATE TABLE `t_krs_mhs` (
  `id_krs_mhs` int(11) NOT NULL,
  `kd_matakuliah` int(11) NOT NULL,
  `thn_semester` int(11) NOT NULL,
  `nim_mhs` int(11) NOT NULL,
  `kd_prodi` int(11) NOT NULL,
  `kd_kelas` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `t_krs_mhs`
--

INSERT INTO `t_krs_mhs` (`id_krs_mhs`, `kd_matakuliah`, `thn_semester`, `nim_mhs`, `kd_prodi`, `kd_kelas`) VALUES
(1, 1, 1, 1, 1, 'A'),
(2, 2, 1, 1, 1, 'B'),
(3, 3, 1, 2, 2, 'A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_nilai_khs`
--

CREATE TABLE `t_nilai_khs` (
  `thn_semester` int(11) NOT NULL,
  `kd_dosen` int(11) NOT NULL,
  `nim_mhs` int(11) NOT NULL,
  `kd_matakuliah` int(11) NOT NULL,
  `absensi` decimal(10,0) NOT NULL,
  `tugas` decimal(10,0) NOT NULL,
  `uts` decimal(10,0) NOT NULL,
  `uas` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `t_nilai_khs`
--

INSERT INTO `t_nilai_khs` (`thn_semester`, `kd_dosen`, `nim_mhs`, `kd_matakuliah`, `absensi`, `tugas`, `uts`, `uas`) VALUES
(1, 1, 1, 1, 90, 85, 80, 88),
(1, 2, 1, 2, 95, 88, 82, 90),
(1, 1, 2, 3, 92, 87, 85, 89);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `m_dosen`
--
ALTER TABLE `m_dosen`
  ADD PRIMARY KEY (`no_urut_dosen`);

--
-- Indeks untuk tabel `m_mahasiswa`
--
ALTER TABLE `m_mahasiswa`
  ADD PRIMARY KEY (`nim_mhs`),
  ADD KEY `fk_mhs_prodi` (`kd_prodi`);

--
-- Indeks untuk tabel `m_mata_kuliah`
--
ALTER TABLE `m_mata_kuliah`
  ADD PRIMARY KEY (`kd_matakuliah`),
  ADD KEY `fk_mk_prodi` (`kd_prodi`);

--
-- Indeks untuk tabel `m_prodi`
--
ALTER TABLE `m_prodi`
  ADD PRIMARY KEY (`kd_prodi`);

--
-- Indeks untuk tabel `m_semester`
--
ALTER TABLE `m_semester`
  ADD PRIMARY KEY (`kd_semester`);

--
-- Indeks untuk tabel `m_users`
--
ALTER TABLE `m_users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `t_krs_dosen`
--
ALTER TABLE `t_krs_dosen`
  ADD PRIMARY KEY (`id_krs_dosen`),
  ADD KEY `fk_krs_dosen_mk` (`kd_mtk_dosen`),
  ADD KEY `fk_krs_dosen_dosen` (`kd_dosen`),
  ADD KEY `fk_krs_dosen_semester` (`thn_semester`);

--
-- Indeks untuk tabel `t_krs_mhs`
--
ALTER TABLE `t_krs_mhs`
  ADD PRIMARY KEY (`id_krs_mhs`),
  ADD KEY `fk_krs_mhs_mk` (`kd_matakuliah`),
  ADD KEY `fk_krs_mhs_mhs` (`nim_mhs`),
  ADD KEY `fk_krs_mhs_prodi` (`kd_prodi`),
  ADD KEY `fk_krs_mhs_semester` (`thn_semester`);

--
-- Indeks untuk tabel `t_nilai_khs`
--
ALTER TABLE `t_nilai_khs`
  ADD KEY `fk_nilai_semester` (`thn_semester`),
  ADD KEY `fk_nilai_dosen` (`kd_dosen`),
  ADD KEY `fk_nilai_mhs` (`nim_mhs`),
  ADD KEY `fk_nilai_mk` (`kd_matakuliah`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `m_dosen`
--
ALTER TABLE `m_dosen`
  MODIFY `no_urut_dosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_mahasiswa`
--
ALTER TABLE `m_mahasiswa`
  MODIFY `nim_mhs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `m_mata_kuliah`
--
ALTER TABLE `m_mata_kuliah`
  MODIFY `kd_matakuliah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `m_prodi`
--
ALTER TABLE `m_prodi`
  MODIFY `kd_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_semester`
--
ALTER TABLE `m_semester`
  MODIFY `kd_semester` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_users`
--
ALTER TABLE `m_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `t_krs_dosen`
--
ALTER TABLE `t_krs_dosen`
  MODIFY `id_krs_dosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `t_krs_mhs`
--
ALTER TABLE `t_krs_mhs`
  MODIFY `id_krs_mhs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `m_mahasiswa`
--
ALTER TABLE `m_mahasiswa`
  ADD CONSTRAINT `fk_mhs_prodi` FOREIGN KEY (`kd_prodi`) REFERENCES `m_prodi` (`kd_prodi`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `m_mata_kuliah`
--
ALTER TABLE `m_mata_kuliah`
  ADD CONSTRAINT `fk_mk_prodi` FOREIGN KEY (`kd_prodi`) REFERENCES `m_prodi` (`kd_prodi`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `t_krs_dosen`
--
ALTER TABLE `t_krs_dosen`
  ADD CONSTRAINT `fk_krs_dosen_dosen` FOREIGN KEY (`kd_dosen`) REFERENCES `m_dosen` (`no_urut_dosen`),
  ADD CONSTRAINT `fk_krs_dosen_mk` FOREIGN KEY (`kd_mtk_dosen`) REFERENCES `m_mata_kuliah` (`kd_matakuliah`),
  ADD CONSTRAINT `fk_krs_dosen_semester` FOREIGN KEY (`thn_semester`) REFERENCES `m_semester` (`kd_semester`);

--
-- Ketidakleluasaan untuk tabel `t_krs_mhs`
--
ALTER TABLE `t_krs_mhs`
  ADD CONSTRAINT `fk_krs_mhs_mhs` FOREIGN KEY (`nim_mhs`) REFERENCES `m_mahasiswa` (`nim_mhs`),
  ADD CONSTRAINT `fk_krs_mhs_mk` FOREIGN KEY (`kd_matakuliah`) REFERENCES `m_mata_kuliah` (`kd_matakuliah`),
  ADD CONSTRAINT `fk_krs_mhs_prodi` FOREIGN KEY (`kd_prodi`) REFERENCES `m_prodi` (`kd_prodi`),
  ADD CONSTRAINT `fk_krs_mhs_semester` FOREIGN KEY (`thn_semester`) REFERENCES `m_semester` (`kd_semester`);

--
-- Ketidakleluasaan untuk tabel `t_nilai_khs`
--
ALTER TABLE `t_nilai_khs`
  ADD CONSTRAINT `fk_nilai_dosen` FOREIGN KEY (`kd_dosen`) REFERENCES `m_dosen` (`no_urut_dosen`),
  ADD CONSTRAINT `fk_nilai_mhs` FOREIGN KEY (`nim_mhs`) REFERENCES `m_mahasiswa` (`nim_mhs`),
  ADD CONSTRAINT `fk_nilai_mk` FOREIGN KEY (`kd_matakuliah`) REFERENCES `m_mata_kuliah` (`kd_matakuliah`),
  ADD CONSTRAINT `fk_nilai_semester` FOREIGN KEY (`thn_semester`) REFERENCES `m_semester` (`kd_semester`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
