<?php
require_once('Connections/invconnect.php'); 

if (!isset($_GET['op']) || empty($_GET['kode'])) {
    echo "0";
    exit();
}

$op   = $_GET['op'];
$kode = mysqli_real_escape_string($invconnect, $_GET['kode']);

// Query utama
if ($op == 'getBrgBeli') {
    $sql = "SELECT nmBrg, satuan, hrgBeli, stock FROM pbbarang WHERE kode = '$kode' LIMIT 1";
} 
elseif ($op == 'getBrgJual') {
    // Untuk penjualan
    $sql = "SELECT nmBrg, satuan, hrgJual, stock FROM pbbarang WHERE kode = '$kode' AND stock > 0 LIMIT 1";
} 
else {
    echo "0";
    exit();
}

$result = mysqli_query($invconnect, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    
    if ($op == 'getBrgBeli') {
        echo $row['nmBrg'] . "|" . $row['satuan'] . "|" . $row['hrgBeli'] . "|" . $row['stock'];
    } else { // getBrgJual
        echo $row['nmBrg'] . "|" . $row['satuan'] . "|" . $row['hrgJual'] . "|" . $row['stock'];
    }
} else {
    // Barang tidak ditemukan atau stok habis
    echo "0";
}

mysqli_free_result($result);
?>