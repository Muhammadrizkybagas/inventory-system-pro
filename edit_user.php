<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI: Hanya Admin (Level 1) yang boleh akses
if (!isset($_SESSION['Level']) || $_SESSION['Level'] != 1) {
    echo "<script>window.location.href='page.php?modul=home';</script>";
    exit();
}

// Validasi parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid'); window.location.href='page.php?modul=show_user';</script>";
    exit();
}

$id = (int)$_GET['id'];

// --- Ambil data user ---
$stmt = mysqli_prepare($invconnect, "SELECT id, uname, nama, email, level FROM pbuser WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('User tidak ditemukan'); window.location.href='page.php?modul=show_user';</script>";
    exit();
}
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// --- Proses Update ---
if (isset($_POST["MM_update"]) && $_POST["MM_update"] == "form1") {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $level = (int)$_POST['level'];

    $sql    = "UPDATE pbuser SET nama = ?, email = ?, `level` = ?";
    $params = [$nama, $email, $level];
    $types  = "ssi";

    // Logika jika ganti password
    if (!empty($_POST['upass'])) {
        $hashed_pass = password_hash($_POST['upass'], PASSWORD_DEFAULT);
        $sql .= ", upass = ?";
        $params[] = $hashed_pass;
        $types .= "s";
    }

    $sql .= " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    $updateStmt = mysqli_prepare($invconnect, $sql);
    mysqli_stmt_bind_param($updateStmt, $types, ...$params);

    if (mysqli_stmt_execute($updateStmt)) {
        echo "<script>alert('Data user berhasil diperbarui!'); window.location.href='page.php?modul=show_user';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
    mysqli_stmt_close($updateStmt);
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-header bg-gradient-purple text-white py-4 text-center">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2"></i>Edit Pengguna</h3>
                    <p class="text-white-50 small mb-0 mt-1">Mengelola data akun: <strong><?= htmlspecialchars($row['uname']) ?></strong></p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="page.php?modul=edit_user&id=<?= $id ?>" method="post" name="form1">
                        
                        <div class="row">
                            <div class="col-12 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">USERNAME (PERMANEN)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-0 text-white-50 rounded-start-pill px-3">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom rounded-end-pill bg-dark text-white-50" value="<?= htmlspecialchars($row['uname']) ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">GANTI PASSWORD</label>
                                <input type="password" class="form-control select-custom rounded-pill" name="upass" placeholder="Biarkan kosong jika tidak ingin ganti">
                                <small class="text-white-50 ms-2 mt-1 d-block"><i class="bi bi-info-circle me-1"></i>Minimal 6 karakter jika ingin mengganti.</small>
                            </div>

                            <hr class="border-white opacity-10 my-3">

                            <div class="col-12 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">NAMA LENGKAP</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
                            </div>

                            <div class="col-md-8 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">EMAIL</label>
                                <input type="email" class="form-control select-custom rounded-pill" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">LEVEL AKSES</label>
                                <select name="level" class="form-select select-custom rounded-pill" required>
                                    <option value="2" <?= ($row['level'] == 2) ? 'selected' : '' ?>>Operator</option>
                                    <option value="1" <?= ($row['level'] == 1) ? 'selected' : '' ?>>Administrator</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-cyan-glow rounded-pill flex-grow-1 py-3 fw-bold shadow">
                                <i class="bi bi-check2-circle me-2"></i>SIMPAN PERUBAHAN
                            </button>
                            <a href="page.php?modul=show_user" class="btn btn-dark rounded-pill px-4 py-3 fw-bold">
                                KEMBALI
                            </a>
                        </div>

                        <input type="hidden" name="MM_update" value="form1">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    </form>
                </div>
            </div>
            
            <div class="alert glass-card border-0 mt-4 text-center rounded-4">
                <span class="text-purple-200 small"><i class="bi bi-shield-exclamation me-2 text-warning"></i>Pastikan level akses diberikan dengan bijak.</span>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    
    .select-custom { 
        background-color: rgba(255,255,255,0.1) !important; 
        color: white !important; 
        border: 1px solid rgba(255,255,255,0.2) !important; 
        padding: 12px 20px;
    }
    .select-custom:focus {
        background-color: rgba(0,0,0,0.4) !important;
        border-color: #00e6c3 !important;
    }
    .select-custom option { background-color: #2b1055; color: white; }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>