<?php
require_once('Connections/invconnect.php');

if (isset($_GET['kode'])) {
    $kode = mysqli_real_escape_string($invconnect, $_GET['kode']);
    
    // 1. Hapus riwayat di tabel nota beli terlebih dahulu (agar tidak bentrok foreign key)
    mysqli_query($invconnect, "DELETE FROM pbnotabeli WHERE kdBrg = '$kode'");
    
    // 2. Hapus riwayat di tabel nota jual (jika ada)
    mysqli_query($invconnect, "DELETE FROM pbnotajual WHERE kdBrg = '$kode'");

    // 3. Baru hapus barang utamanya
    $query = "DELETE FROM pbbarang WHERE kode = '$kode'";
    
    if (mysqli_query($invconnect, $query)) {
        echo "<script>alert('Data barang dan riwayat transaksinya berhasil dihapus!'); window.location.href='page.php?modul=show_brg';</script>";
    } else {
        echo "<script>alert('Gagal menghapus: " . addslashes(mysqli_error($invconnect)) . "'); window.location.href='page.php?modul=show_brg';</script>";
    }
}
?>