<?php
require_once('Connections/invconnect.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($invconnect, $_GET['id']);
    
    // 1. Ambil data pemasok untuk mendapatkan Nama (untuk pesan alert)
    $get_pms = mysqli_query($invconnect, "SELECT nama FROM pbpemasok WHERE id = '$id'");
    $data_pms = mysqli_fetch_assoc($get_pms);

    if ($data_pms) {
        $nama_pms = $data_pms['nama'];

        // 2. Langsung coba hapus
        // Jika ada relasi (Foreign Key) di database, MySQL akan otomatis menolak hapus
        $delete_query = "DELETE FROM pbpemasok WHERE id = '$id'";
        
        try {
            $result = mysqli_query($invconnect, $delete_query);
            
            if ($result) {
                echo "<script>
                        alert('Pemasok [$nama_pms] Berhasil Dihapus!');
                        window.location.href='page.php?modul=show_pms';
                      </script>";
            }
        } catch (mysqli_sql_exception $e) {
            // 3. Jika gagal karena Foreign Key (ada transaksi terkait)
            if ($e->getCode() == 1451) {
                echo "<script>
                        alert('Gagal Hapus: Pemasok [$nama_pms] tidak bisa dihapus karena sudah memiliki riwayat transaksi pembelian. Hapus dulu data pembelian dari pemasok ini jika ingin menghapusnya.');
                        window.location.href='page.php?modul=show_pms';
                      </script>";
            } else {
                // Error lainnya
                echo "<script>
                        alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');
                        window.location.href='page.php?modul=show_pms';
                      </script>";
            }
        }
    } else {
        echo "<script>alert('Data pemasok tidak ditemukan!'); window.location.href='page.php?modul=show_pms';</script>";
    }
} else {
    header("Location: page.php?modul=show_pms");
}
?>