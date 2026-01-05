<?php

define('VERSION', '1.0');

// Koneksi database
$hostname_invconnect = "localhost";
$database_invconnect = "gudang-zain-new";
$username_invconnect = "root";
$password_invconnect = "";

// Membuat koneksi
$invconnect = mysqli_connect($hostname_invconnect, $username_invconnect, $password_invconnect, $database_invconnect);

// Cek koneksi
if (!$invconnect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
