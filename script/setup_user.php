<?php
include "config.php";

// 1. Membuat Tabel m_users sesuai struktur yang dibutuhkan
$sql_create = "CREATE TABLE IF NOT EXISTS m_users (
    id_user INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','dosen','mahasiswa') NOT NULL,
    ref_id INT(11) DEFAULT NULL,
    otp_code VARCHAR(6) NULL,
    otp_expiry DATETIME NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($db, $sql_create)) {
    echo "Status Tabel: Berhasil dibuat atau sudah ada.<br>";
} else {
    die("Error membuat tabel: " . mysqli_error($db));
}

// 2. Menambahkan User Admin Default (agar bisa login)
$username = 'admin';
$email    = 'alimron221@gmail.com';
$password = 'admin123';
$hash     = password_hash($password, PASSWORD_DEFAULT);

// cek user admin
$check = mysqli_query($db, "SELECT username FROM m_users WHERE username = '$username'");
if (mysqli_num_rows($check) == 0) {

    $sql_insert = "INSERT INTO m_users 
        (username, email, password_hash, role, is_active) 
        VALUES 
        ('$username', '$email', '$hash', 'admin', 1)";

    if (mysqli_query($db, $sql_insert)) {
        echo "User Admin: Berhasil ditambahkan.<br>";
        echo "Login dengan:<br>";
        echo "Username: <b>admin</b><br>";
        echo "Password: <b>admin123</b><br>";
        echo "Email: <b>$email</b>";
    } else {
        echo "Error insert user: " . mysqli_error($db);
    }

} else {
    echo "User Admin: Sudah ada.";
}
?>
