# Sistem Informasi Akademik (SIAKAD) - uniV

Sistem Informasi Akademik (SIAKAD) adalah aplikasi web berbasis PHP yang dirancang untuk mengelola data akademik di universitas. Aplikasi ini menyediakan fitur-fitur seperti manajemen mahasiswa, dosen, mata kuliah, program studi, semester, Kartu Rencana Studi (KRS), dan input nilai.

## Fitur Utama

- **Autentikasi Pengguna**: Login dengan role-based access control (admin, dosen, mahasiswa)
- **Manajemen Data Master**:
  - Mahasiswa
  - Dosen
  - Program Studi (Prodi)
  - Mata Kuliah
  - Semester
- **Kartu Rencana Studi (KRS)**:
  - KRS Mahasiswa
  - KRS Dosen (penugasan mengajar)
- **Penilaian**: Input nilai mahasiswa dengan komponen absensi, tugas, UTS, dan UAS
- **Dashboard**: Ringkasan statistik data akademik
- **Lupa Password**: Reset password dengan OTP via email
- **Responsive Design**: Menggunakan Bootstrap untuk tampilan yang responsif

## Persyaratan Sistem

- **Web Server**: Apache (disarankan menggunakan XAMPP)
- **Database**: MySQL/MariaDB
- **PHP**: Versi 7.4 atau lebih tinggi
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)

## Instalasi

1. **Clone atau Download Proyek**:
   - Salin semua file ke dalam folder htdocs (jika menggunakan XAMPP) atau folder web server lainnya.

2. **Setup Database**:
   - Buat database baru di MySQL dengan nama `ujikom`.
   - Import file `database.sql` ke dalam database tersebut.
   - File ini berisi struktur tabel dan data awal.

3. **Konfigurasi Database**:
   - Edit file `script/config.php` jika diperlukan untuk menyesuaikan koneksi database:
     ```php
     $server = 'XXX';
     $username = 'XXX';
     $password = 'XXX';
     $database = 'XXX';
     ```

4. **Konfigurasi Email (untuk fitur lupa password)**:
   - Edit file yang menggunakan PHPMailer (misalnya `forgot_password.php`) untuk mengatur SMTP server Anda.

5. **Akses Aplikasi**:
   - Jalankan web server (Apache) dan MySQL.
   - Buka browser dan akses `http://localhost/ujikom/`
   - Login dengan akun default:
     - Username: `XXX`
     - Password: `XXX` (atau sesuai hash di database.sql)

## Struktur Folder

```
ujikom/
├── admin/
│   ├── dashboard/
│   │   └── index.php          # Dashboard admin
│   ├── dosen/                 # Manajemen dosen
│   ├── krs_dosen/             # KRS dosen
│   ├── krs_mhs/               # KRS mahasiswa
│   ├── mahasiswa/             # Manajemen mahasiswa
│   ├── matakuliah/            # Manajemen mata kuliah
│   ├── nilai/                 # Input nilai
│   ├── prodi/                 # Manajemen program studi
│   ├── semester/              # Manajemen semester
│   └── sidebar/
│       └── sidebar.php        # Sidebar navigasi
├── script/
│   ├── config.php             # Konfigurasi database
│   ├── setup_user.php         # Setup user awal
│   ├── update_schema.php      # Update skema database
│   └── phpmailer/             # Library PHPMailer untuk email
├── database.sql               # File SQL database
├── index.php                  # Halaman utama (redirect ke login)
├── login.php                  # Halaman login
├── logout.php                 # Logout
├── forgot_password.php        # Lupa password
├── reset_password.php         # Reset password
├── verify_otp.php             # Verifikasi OTP
├── test_mail.php              # Test pengiriman email
├── style.css                  # Custom CSS
└── README.md                  # Dokumentasi ini
```

## Penggunaan

1. **Login**: Masukkan username dan password di halaman login.
2. **Dashboard**: Setelah login, Anda akan diarahkan ke dashboard yang menampilkan statistik.
3. **Manajemen Data**: Gunakan menu di sidebar untuk mengakses fitur-fitur seperti:
   - Tambah/Edit/Hapus mahasiswa, dosen, dll.
   - Input KRS dan nilai
4. **Logout**: Klik logout untuk keluar dari sistem.

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5.3.2, JavaScript
- **Library**: PHPMailer untuk pengiriman email
- **Security**: Password hashing dengan bcrypt, prepared statements untuk mencegah SQL injection

## Troubleshooting

- **Error koneksi database**: Pastikan MySQL berjalan dan konfigurasi di `config.php` benar.
- **Email tidak terkirim**: Periksa konfigurasi SMTP di file yang menggunakan PHPMailer.
- **Halaman tidak loading**: Pastikan Apache berjalan dan file PHP dapat dieksekusi.
- **Permission error**: Pastikan folder memiliki permission yang tepat untuk web server.

## Kontribusi

Untuk berkontribusi pada proyek ini:
1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## Lisensi

Proyek ini dibuat untuk tujuan pendidikan dan demonstrasi. Gunakan sesuai kebutuhan Anda.

## Kontak

Jika ada pertanyaan atau masalah, silakan hubungi pengembang.</content>
<parameter name="filePath">d:\Xampp\htdocs\ujikom\README.md