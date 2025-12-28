<?php
include "config.php";

// Menambahkan kolom OTP jika belum ada
$columns = [
    'otp_code' => 'VARCHAR(6) NULL', 
    'otp_expiry' => 'DATETIME NULL'
];

foreach ($columns as $col => $def) {
    $check = mysqli_query($db, "SHOW COLUMNS FROM m_users LIKE '$col'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($db, "ALTER TABLE m_users ADD COLUMN $col $def");
        echo "Kolom $col berhasil ditambahkan.<br>";
    } else {
        echo "Kolom $col sudah ada.<br>";
    }
}
echo "Update skema database selesai. <a href='../login.php'>Kembali ke Login</a>";
?>