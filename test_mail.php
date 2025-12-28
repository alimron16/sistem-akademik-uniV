<?php
// File: test_email.php
// Akses di browser: http://localhost/ujikom/test_email.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ==========================================
// KONFIGURASI
// ==========================================
// 1. Masukkan email tujuan (email pribadi anda)
$to = "alimron221@gmail.com"; 

// 2. Masukkan email pengirim (HARUS SAMA dengan auth_username di sendmail.ini)
$from = "alimron0458@gmail.com"; // Pastikan ini adalah email yang sama dengan di sendmail.ini
// ==========================================

$subject = "Test Email XAMPP uniV";
$message = "Halo, ini adalah tes pengiriman email dari XAMPP Localhost (Drive D).";
$headers = "From: $from";

echo "<h3>Diagnosa Pengiriman Email</h3>";
echo "Lokasi Script: " . __FILE__ . "<br>";

// Cek konfigurasi php.ini
$php_ini_path = php_ini_loaded_file();
$sendmail_path_ini = ini_get('sendmail_path');
echo "Loaded php.ini: <strong>$php_ini_path</strong><br>";
echo "Sendmail Path (php.ini): <strong>$sendmail_path_ini</strong><br>";
if (strpos($sendmail_path_ini, "D:") === false) {
    echo "<div style='color:red'>[PERINGATAN] Path sendmail di php.ini sepertinya tidak mengarah ke Drive D:. Cek php.ini Anda.</div><br>";
}

echo "Mengirim ke: <strong>$to</strong> <br>";
echo "Dari: <strong>$from</strong> <br><br>";

echo "Sedang mencoba mengirim...<br>";

if (mail($to, $subject, $message, $headers)) {
    echo "<div style='color:green; border:1px solid green; padding:10px; margin-top:10px;'>";
    echo "<strong>[BERHASIL]</strong> Fungsi mail() PHP mengembalikan TRUE.<br>";
    echo "Silakan cek Inbox atau folder Spam email penerima.<br>";
    echo "</div>";
    
    echo "<br><strong>Jika status BERHASIL tapi email tidak masuk:</strong><br>";
    echo "1. Buka folder <code>D:\\Xampp\\sendmail\\</code><br>";
    echo "2. Buka file <code>error.log</code> atau <code>debug.log</code><br>";
    echo "3. Cek pesan error paling bawah (misal: <em>Authentication failed</em> atau <em>Connection timed out</em>).";
} else {
    echo "<div style='color:red; border:1px solid red; padding:10px; margin-top:10px;'>";
    echo "<strong>[GAGAL]</strong> Fungsi mail() PHP mengembalikan FALSE.<br>";
    echo "</div>";
    echo "<br><strong>Kemungkinan Penyebab:</strong><br>";
    echo "1. Path <code>sendmail_path</code> di <code>php.ini</code> salah (Cek apakah drive D: atau C:).<br>";
    echo "2. Apache belum di-restart.<br>";
    echo "3. File <code>sendmail.exe</code> tidak ditemukan/corrupt.";
}
?>
