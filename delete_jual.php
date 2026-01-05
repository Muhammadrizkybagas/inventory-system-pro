<?php
require_once('Connections/invconnect.php');

if (isset($_GET['noNota'])) {
    $noNota = mysqli_real_escape_string($invconnect, $_GET['noNota']);
    
    // 1. Ambil data nota untuk mengembalikan stok barang ke gudang
    $res = mysqli_query($invconnect, "SELECT kdBrg, jml FROM pbnotajual WHERE noNota = '$noNota'");
    
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $kdBrg = $row['kdBrg'];
            $jml = $row['jml'];
            
            // Tambah stok barang (karena barang batal keluar/dijual)
            mysqli_query($invconnect, "UPDATE pbbarang SET stock = stock + $jml WHERE kode = '$kdBrg'");
        }

        // 2. Hapus transaksi nota tersebut
        $delete = mysqli_query($invconnect, "DELETE FROM pbnotajual WHERE noNota = '$noNota'");

        if ($delete) {
            echo "<script>alert('Nota $noNota Berhasil Dihapus & Stok Barang Dikembalikan!'); window.location.href='page.php?modul=show_jual';</script>";
        } else {
            echo "<script>alert('Gagal menghapus transaksi!'); window.location.href='page.php?modul=show_jual';</script>";
        }
    } else {
        echo "<script>alert('Nota tidak ditemukan!'); window.location.href='page.php?modul=show_jual';</script>";
    }
}
?>