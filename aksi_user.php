<?php
require_once('Connections/invconnect.php');

// Session sudah dimulai di page.php, jadi hanya start jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan user sudah login
if (!isset($_SESSION['Uid']) || empty($_SESSION['Uid'])) {
    header("Location: login.php");
    exit();
}

// Proses update hanya jika form edit akun sendiri yang dikirim
if (isset($_POST["update_akun"]) && $_POST["update_akun"] === "form3") {

    $id    = (int)$_POST['id'];
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $upass = $_POST['upass'] ?? '';
    $upass_cek = $_POST['upass_cek'] ?? '';

    // Keamanan: user hanya boleh update akunnya sendiri
    if ($id !== (int)$_SESSION['Uid']) {
        die("Akses ditolak! Anda tidak berhak mengubah data ini.");
    }

    // Validasi jika password diisi
    if (!empty($upass)) {
        if (strlen($upass) < 6) {
            echo "<script>alert('Password minimal 6 karakter!'); history.back();</script>";
            exit();
        }
        if ($upass !== $upass_cek) {
            echo "<script>alert('Password baru tidak cocok!'); history.back();</script>";
            exit();
        }
    }

    // Bangun query dinamis
    $sql = "UPDATE pbuser SET nama = ?, email = ?";
    $params = [$nama, $email];
    $types = "ss";

    // Tambahkan password jika diisi
    if (!empty($upass)) {
        $hashed_password = password_hash($upass, PASSWORD_DEFAULT);
        $sql .= ", upass = ?";
        $params[] = $hashed_password;
        $types .= "s";
    }

    $sql .= " WHERE id = ? LIMIT 1";
    $params[] = $id;
    $types .= "i";

    // Eksekusi prepared statement
    $stmt = mysqli_prepare($invconnect, $sql);
    if (!$stmt) {
        echo "<script>alert('Error preparing statement: " . addslashes(mysqli_error($invconnect)) . "'); history.back();</script>";
        exit();
    }

    mysqli_stmt_bind_param($stmt, $types, ...$params);

    if (mysqli_stmt_execute($stmt)) {
        // Update session nama jika berhasil
        $_SESSION['Nama'] = $nama;

        echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location='page.php?modul=edit_akun';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui profil: " . addslashes(mysqli_error($invconnect)) . "');
                history.back();
              </script>";
    }

    mysqli_stmt_close($stmt);
    exit();
}

// Jika akses langsung tanpa POST, redirect ke dashboard
header("Location: page.php");
exit();
?>