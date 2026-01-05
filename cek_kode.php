<?php
require_once('Connections/invconnect.php');

// POST & ada parameter yang dikirim
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "0";
    exit();
}

// Fungsi cek kode (reusable)
function cekKodeAda($conn, $tabel, $kolom, $nilai) {
    $nilai = mysqli_real_escape_string($conn, $nilai);
    $sql   = "SELECT $kolom FROM $tabel WHERE $kolom = '$nilai' LIMIT 1";
    $res   = mysqli_query($conn, $sql);
    return mysqli_num_rows($res) > 0 ? "1" : "0";
}

// Cek kode barang
if (isset($_POST['kdBrg']) && !empty($_POST['kdBrg'])) {
    echo cekKodeAda($invconnect, 'pbbarang', 'kode', $_POST['kdBrg']);
    exit();
}

// Cek kode pemasok
if (isset($_POST['kdPms']) && !empty($_POST['kdPms'])) {
    echo cekKodeAda($invconnect, 'pbpemasok', 'kode', $_POST['kdPms']);
    exit();
}

// Cek kode pelanggan
if (isset($_POST['kdPlg']) && !empty($_POST['kdPlg'])) {
    echo cekKodeAda($invconnect, 'pbpelanggan', 'kode', $_POST['kdPlg']);
    exit();
}

// Cek username 
if (isset($_POST['kdUser']) && !empty($_POST['kdUser'])) {
    echo cekKodeAda($invconnect, 'pbuser', 'uname', $_POST['kdUser']);
    exit();
}

// Jika tidak cocok
echo "0";
?>