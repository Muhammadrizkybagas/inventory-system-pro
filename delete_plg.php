<?php
require_once('Connections/invconnect.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($invconnect, $_GET['id']);
    
    // 1. Ambil data pelanggan untuk mendapatkan Nama (untuk pesan alert)
    $get_plg = mysqli_query($invconnect, "SELECT nama FROM pbpelanggan WHERE id = '$id'");
    $data_plg = mysqli_fetch_assoc($get_plg);

    if ($data_plg) {
        $nama_plg = $data_plg['nama'];

        // 2. Cek apakah pelanggan ini memiliki riwayat transaksi di tabel nota jual
        // Ini untuk mencegah data laporan penjualan menjadi error (Foreign Key Constraint)
        $check_transaksi = mysqli_query($invconnect, "SELECT COUNT(*) as total FROM pbnotajual WHERE kdPelanggan = (SELECT kode FROM pbpelanggan WHERE id = '$id')");
        $row_check = mysqli_fetch_assoc($check_transaksi);

        if ($row_check['total'] > 0) {
            echo "<script>
                    alert('Gagal Hapus: Pelanggan [$nama_plg] sudah memiliki riwayat transaksi penjualan. Hapus dulu data penjualan pelanggan ini jika ingin menghapusnya.');
                    window.location.href='page.php?modul=show_plg';
                  </script>";
        } else {
            // 3. Jika tidak ada transaksi, hapus dari database
            $query = "DELETE FROM pbpelanggan WHERE id = '$id'";
            
            if (mysqli_query($invconnect, $query)) {
                echo "<script>
                        alert('Data Pelanggan [$nama_plg] Berhasil Dihapus!');
                        window.location.href='page.php?modul=show_plg';
                      </script>";
            } else {
                $error = mysqli_error($invconnect);
                echo "<script>alert('Gagal menghapus: " . addslashes($error) . "'); window.location.href='page.php?modul=show_plg';</script>";
            }
        }
    } else {
        echo "<script>alert('Data pelanggan tidak ditemukan!'); window.location.href='page.php?modul=show_plg';</script>";
    }
} else {
    header("Location: page.php?modul=show_plg");
}
?>