<?php
// Header untuk memaksa browser mendownload file sebagai Word Document (.doc)
header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=Dokumentasi_Lengkap_uniV.doc");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dokumentasi uniV</title>
    <style>
        body { font-family: 'Calibri', Arial, sans-serif; line-height: 1.5; }
        h1 { color: #1F4E79; font-size: 24pt; text-align: center; margin-bottom: 20px; }
        h2 { color: #2E74B5; font-size: 18pt; border-bottom: 1px solid #2E74B5; padding-bottom: 5px; margin-top: 30px; }
        h3 { color: #5B9BD5; font-size: 14pt; margin-top: 20px; }
        h4 { color: #4472C4; font-size: 12pt; margin-top: 15px; font-weight: bold; }
        p { margin-bottom: 10px; text-align: justify; }
        ul, ol { margin-bottom: 10px; }
        li { margin-bottom: 5px; }
        code { background-color: #F2F2F2; font-family: Consolas, monospace; padding: 2px 4px; border: 1px solid #ccc; }
        pre { background-color: #F2F2F2; padding: 10px; border: 1px solid #CCC; font-family: Consolas, monospace; white-space: pre-wrap; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #D9E1F2; }
        .note { background-color: #FFF2CC; padding: 10px; border: 1px solid #D6B656; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>DOKUMENTASI TEKNIS & PANDUAN SISTEM INFORMASI AKADEMIK (uniV)</h1>

<h2>1. Pendahuluan</h2>
<p><strong>uniV</strong> adalah aplikasi Sistem Informasi Akademik berbasis web yang dirancang untuk mempermudah pengelolaan data akademik di perguruan tinggi. Aplikasi ini mencakup manajemen data master (Mahasiswa, Dosen, Prodi, Mata Kuliah) serta transaksi akademik (KRS, Jadwal, dan Penilaian).</p>
<p>Aplikasi ini dibangun menggunakan <strong>PHP Native</strong>, <strong>MySQL</strong>, dan <strong>Bootstrap 5</strong>, dengan fitur keamanan modern seperti <em>Prepared Statements</em> untuk database dan <em>OTP (One-Time Password)</em> via Email untuk pemulihan akun.</p>

<h2>2. Spesifikasi Sistem</h2>
<ul>
    <li><strong>Nama Aplikasi:</strong> uniV</li>
    <li><strong>Platform:</strong> Web (PHP Native)</li>
    <li><strong>Database:</strong> MySQL / MariaDB</li>
    <li><strong>Frontend:</strong> Bootstrap 5.3.2 & Bootstrap Icons</li>
    <li><strong>Fitur Keamanan:</strong> Password Hashing (Bcrypt), SQL Injection Protection, OTP Verification.</li>
    <li><strong>Server Environment:</strong> XAMPP (Apache + MySQL).</li>
</ul>

<h2>3. Detail Modul dan Fungsinya</h2>
<p>Sistem ini terdiri dari beberapa modul utama yang saling terintegrasi. Berikut adalah penjelasan mendetail mengenai fungsi dan fitur setiap modul:</p>

<h3>A. Modul Autentikasi & Keamanan</h3>
<p>Modul ini menangani akses pengguna ke dalam sistem.</p>
<ul>
    <li><strong>Login:</strong> Memvalidasi username dan password pengguna. Password disimpan menggunakan enkripsi <code>password_hash()</code> (Bcrypt). Sistem juga mengecek status aktif akun.</li>
    <li><strong>Lupa Password (Forgot Password):</strong> Fitur pemulihan akun jika pengguna lupa kata sandi. Sistem akan mengirimkan kode OTP (One-Time Password) 6 digit ke email terdaftar.
        <ul>
            <li>Jika SMTP terkonfigurasi: Email dikirim via Gmail SMTP.</li>
            <li>Jika SMTP gagal (Localhost): Kode OTP ditampilkan dalam mode debug (SweetAlert) untuk memudahkan pengembangan.</li>
        </ul>
    </li>
    <li><strong>Verifikasi OTP:</strong> Memastikan kode yang dimasukkan valid dan belum kadaluarsa (expiry time 15 menit).</li>
    <li><strong>Reset Password:</strong> Mengizinkan pengguna membuat password baru setelah OTP valid.</li>
    <li><strong>Logout:</strong> Mengakhiri sesi pengguna dengan konfirmasi keamanan untuk mencegah klik tidak sengaja.</li>
</ul>

<h3>B. Modul Data Master</h3>
<p>Modul ini digunakan untuk mengelola data referensi utama yang jarang berubah namun menjadi dasar bagi transaksi akademik.</p>

<h4>1. Modul Program Studi (Prodi)</h4>
<ul>
    <li><strong>Fungsi:</strong> Mengelola data jurusan atau program studi yang ada di universitas.</li>
    <li><strong>Data yang Dikelola:</strong> Kode Prodi, Nama Prodi, Jenjang, Status (Aktif/Non-Aktif).</li>
    <li><strong>Keterkaitan:</strong> Menjadi referensi (Foreign Key) bagi data Mahasiswa dan Mata Kuliah.</li>
    <li><strong>Validasi Hapus:</strong> Data Prodi tidak dapat dihapus jika masih terdapat Mahasiswa atau Mata Kuliah yang terdaftar di prodi tersebut.</li>
</ul>

<h4>2. Modul Data Dosen</h4>
<ul>
    <li><strong>Fungsi:</strong> Mengelola data tenaga pengajar.</li>
    <li><strong>Data yang Dikelola:</strong> NIDN, Nama Lengkap, Jenis Kelamin, Jabatan Fungsional, Status Kepegawaian.</li>
    <li><strong>Keterkaitan:</strong> Menjadi referensi untuk Jadwal Mengajar dan Penginputan Nilai.</li>
    <li><strong>Validasi Hapus:</strong> Dosen tidak dapat dihapus jika memiliki jadwal mengajar aktif atau riwayat pemberian nilai.</li>
</ul>

<h4>3. Modul Data Mahasiswa</h4>
<ul>
    <li><strong>Fungsi:</strong> Mengelola data induk mahasiswa.</li>
    <li><strong>Data yang Dikelola:</strong> NIM, Nama, Prodi, Tempat/Tgl Lahir, Agama, Alamat, No. Telp.</li>
    <li><strong>Fitur Khusus:</strong> Pagination (pembagian halaman) untuk menangani jumlah data yang besar.</li>
    <li><strong>Validasi Hapus:</strong> Mahasiswa tidak dapat dihapus jika sudah memiliki riwayat akademik (KRS atau Nilai).</li>
</ul>

<h4>4. Modul Mata Kuliah</h4>
<ul>
    <li><strong>Fungsi:</strong> Mengelola kurikulum mata kuliah yang ditawarkan.</li>
    <li><strong>Data yang Dikelola:</strong> Kode MK, Nama MK, SKS, Semester, Prodi Pengampu.</li>
    <li><strong>Keterkaitan:</strong> Digunakan dalam penyusunan Jadwal Dosen dan pengisian KRS Mahasiswa.</li>
</ul>

<h4>5. Modul Data Semester</h4>
<ul>
    <li><strong>Fungsi:</strong> Mengelola periode tahun ajaran akademik.</li>
    <li><strong>Data yang Dikelola:</strong> Kode Semester, Tahun Ajaran (misal: 20231), Keterangan (Ganjil/Genap).</li>
    <li><strong>Fungsi Penting:</strong> Menentukan periode aktif untuk KRS dan Penilaian.</li>
</ul>

<h3>C. Modul Transaksi Akademik</h3>
<p>Modul ini menangani proses kegiatan akademik yang terjadi setiap semester.</p>

<h4>1. Modul Jadwal Dosen (KRS Dosen)</h4>
<ul>
    <li><strong>Fungsi:</strong> Memetakan penugasan dosen pada mata kuliah tertentu di semester aktif.</li>
    <li><strong>Proses:</strong> Admin memilih Mata Kuliah, Dosen Pengampu, Semester, Hari, Waktu, dan Ruang Kelas.</li>
    <li><strong>Tujuan:</strong> Menghasilkan jadwal perkuliahan yang akan diambil oleh mahasiswa.</li>
</ul>

<h4>2. Modul KRS Mahasiswa</h4>
<ul>
    <li><strong>Fungsi:</strong> Kartu Rencana Studi, proses pendaftaran mata kuliah oleh mahasiswa.</li>
    <li><strong>Proses:</strong> Menghubungkan Mahasiswa dengan Mata Kuliah yang diambil pada Semester tertentu.</li>
    <li><strong>Validasi:</strong> Memastikan mahasiswa mengambil mata kuliah yang sesuai dengan kurikulum prodinya.</li>
</ul>

<h4>3. Modul Data Nilai</h4>
<ul>
    <li><strong>Fungsi:</strong> Pencatatan hasil studi mahasiswa (KHS).</li>
    <li><strong>Data yang Dikelola:</strong> Nilai Absensi, Tugas, UTS, dan UAS.</li>
    <li><strong>Proses:</strong> Admin/Dosen menginput nilai berdasarkan Mahasiswa dan Mata Kuliah yang diambil.</li>
    <li><strong>Output:</strong> Data ini digunakan untuk perhitungan IPK/IPS (Indeks Prestasi).</li>
</ul>

<h2>4. Instalasi & Konfigurasi</h2>

<h3>A. Persiapan Database</h3>
<ol>
    <li>Pastikan <strong>XAMPP</strong> sudah terinstal dan Apache serta MySQL dalam keadaan <strong>Start</strong>.</li>
    <li>Buka <strong>phpMyAdmin</strong> (<code>http://localhost/phpmyadmin</code>).</li>
    <li>Buat database baru dengan nama: <code>ujikom</code>.</li>
    <li>Jalankan script <code>script/setup_user.php</code> melalui browser untuk membuat tabel user dan data awal otomatis.</li>
</ol>

<h3>B. Konfigurasi Koneksi</h3>
<p>File konfigurasi utama terletak di <code>script/config.php</code>:</p>
<pre>
$server = 'localhost';
$username = 'root';
$password = ''; 
$database = 'ujikom';
</pre>

<h2>5. Panduan Konfigurasi SMTP (Email Sender)</h2>
<p>Untuk fitur Lupa Password agar dapat mengirim email sungguhan:</p>
<ol>
    <li>Dapatkan <strong>App Password</strong> dari Akun Google (Keamanan > Verifikasi 2 Langkah > Sandi Aplikasi).</li>
    <li>Edit <code>php.ini</code> di XAMPP:
        <pre>
SMTP=smtp.gmail.com
smtp_port=587
sendmail_from = email_anda@gmail.com
sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"</pre>
    </li>
    <li>Edit <code>C:\xampp\sendmail\sendmail.ini</code>:
        <pre>
smtp_server=smtp.gmail.com
smtp_port=587
auth_username=email_anda@gmail.com
auth_password=kode_app_password_16_digit
force_sender=email_anda@gmail.com</pre>
    </li>
    <li>Restart Apache.</li>
</ol>

</body>
</html>