<?php
    $server = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'ujikom';

    $db = mysqli_connect($server, $username, $password, $database);

    if (!$db) {
        die("Gagal Terhubung Ke Server: " . mysqli_connect_error());
    };
?>