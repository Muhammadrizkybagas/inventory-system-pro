<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. PROTEKSI KEAMANAN: Hanya Admin (Level 1) yang boleh menghapus
if (!isset($_SESSION['Level']) || $_SESSION['Level'] != 1) {
    echo "<script>alert('Akses Ditolak!'); window.location.href='page.php?modul=show_user';</script>";
    exit();
}

// 2. VALIDASI ID: Pastikan ID ada dan angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_hapus = (int)$_GET['id'];
    $id_saya  = $_SESSION['Uid']; // ID Admin yang sedang login

    // 3. CEK DIRi SENDIRI: Admin tidak boleh menghapus akunnya sendiri
    if ($id_hapus == $id_saya) {
        echo "<script>
                alert('GAGAL: Anda tidak diperbolehkan menghapus akun Anda sendiri demi keamanan sistem!');
                window.location.href='page.php?modul=show_user';
              </script>";
        exit();
    }

    // 4. PROSES HAPUS: Gunakan Prepared Statement (Aman dari SQL Injection)
    $stmt = mysqli_prepare($invconnect, "DELETE FROM pbuser WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);

    if (mysqli_stmt_execute($stmt)) {
        // Berhasil hapus
        echo "<script>
                alert('User Berhasil Dihapus!');
                window.location.href='page.php?modul=show_user';
              </script>";
    } else {
        // Gagal hapus (misal karena relasi database)
        echo "<script>
                alert('Gagal menghapus user: Terjadi kesalahan pada database.');
                window.location.href='page.php?modul=show_user';
              </script>";
    }
    
    mysqli_stmt_close($stmt);

} else {
    // Jika ID tidak valid atau tidak ada
    echo "<script>window.location.href='page.php?modul=show_user';</script>";
}
?>