<?php
require_once('Connections/invconnect.php');

if (isset($_GET['noNota'])) {
    $noNota = mysqli_real_escape_string($invconnect, $_GET['noNota']);
    
    // 1. Ambil data nota untuk mengurangi stok barang
    $res = mysqli_query($invconnect, "SELECT kdBrg, jml FROM pbnotabeli WHERE noNota = '$noNota'");
    
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $kdBrg = $row['kdBrg'];
            $jml = $row['jml'];
            
            // Kurangi stok barang (karena barang masuk dibatalkan/dihapus)
            mysqli_query($invconnect, "UPDATE pbbarang SET stock = stock - $jml WHERE kode = '$kdBrg'");
        }

        // 2. Hapus transaksi nota tersebut
        $delete = mysqli_query($invconnect, "DELETE FROM pbnotabeli WHERE noNota = '$noNota'");

        if ($delete) {
            echo "<script>alert('Nota $noNota Berhasil Dihapus & Stok Barang Dikurangi!'); window.location.href='page.php?modul=show_beli';</script>";
        } else {
            echo "<script>alert('Gagal menghapus transaksi dari database!'); window.location.href='page.php?modul=show_beli';</script>";
        }
    } else {
        echo "<script>alert('Nota tidak ditemukan!'); window.location.href='page.php?modul=show_beli';</script>";
    }
} else {
    header("Location: page.php?modul=show_beli");
}
?>