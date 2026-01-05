<?php 
require_once('Connections/invconnect.php'); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI: Hanya Admin yang bisa tambah user
if (!isset($_SESSION['Level']) || $_SESSION['Level'] != 1) {
    echo "<script>window.location.href='page.php?modul=home';</script>";
    exit();
}

$editFormAction = "page.php?modul=add_user";

// ---------- PROSES TAMBAH USER ----------
if (isset($_POST["MM_insert"]) && $_POST["MM_insert"] == "form1" && !empty($_POST['uname'])) {

    $uname = trim($_POST['uname']);
    $upass = $_POST['upass'];
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $level = (int)$_POST['level'];

    // 1. Cek Duplikat Username
    $checkStmt = mysqli_prepare($invconnect, "SELECT id FROM pbuser WHERE uname = ?");
    mysqli_stmt_bind_param($checkStmt, "s", $uname);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_store_result($checkStmt);

    if (mysqli_stmt_num_rows($checkStmt) > 0) {
        echo "<script>alert('Gagal: Username sudah digunakan!'); history.back();</script>";
        exit();
    }
    mysqli_stmt_close($checkStmt);

    // 2. Hash Password (BCRYPT)
    $hashed_password = password_hash($upass, PASSWORD_DEFAULT);

    // 3. Simpan ke Database
    $insertStmt = mysqli_prepare($invconnect, 
        "INSERT INTO pbuser (uname, upass, nama, email, `level`) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($insertStmt, "ssssi", $uname, $hashed_password, $nama, $email, $level);

    if (mysqli_stmt_execute($insertStmt)) {
        echo "<script>
                alert('User Berhasil Dibuat!');
                window.location.href='page.php?modul=show_user';
              </script>";
        exit();
    } else {
        echo "<script>alert('Terjadi Kesalahan Sistem!');</script>";
    }
    mysqli_stmt_close($insertStmt);
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-header bg-gradient-purple text-white py-4 text-center">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Registrasi User Baru</h3>
                    <p class="text-white-50 small mb-0 mt-1">Lengkapi formulir untuk membuat akun akses sistem</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="<?= $editFormAction; ?>" method="post" name="form1" id="formUser">
                        
                        <div class="row">
                            <div class="col-12 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">USERNAME</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-0 text-cyan-glow rounded-start-pill px-3">
                                        <i class="bi bi-at"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom rounded-end-pill" name="uname" placeholder="Contoh: admin_zain" required autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">PASSWORD</label>
                                <input type="password" class="form-control select-custom rounded-pill" name="upass" id="upass" placeholder="Min. 6 Karakter" required minlength="6">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">ULANGI PASSWORD</label>
                                <input type="password" class="form-control select-custom rounded-pill" id="upass_cek" placeholder="Sama dengan kiri" required>
                                <div id="msg_pass" class="mt-1 small fw-bold text-center"></div>
                            </div>

                            <hr class="border-white opacity-10 my-2">

                            <div class="col-12 mb-4 mt-3">
                                <label class="text-purple-200 small fw-bold mb-2">NAMA LENGKAP</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="nama" placeholder="Nama asli personil" required>
                            </div>

                            <div class="col-md-8 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">EMAIL</label>
                                <input type="email" class="form-control select-custom rounded-pill" name="email" placeholder="person@toko.com" required>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="text-purple-200 small fw-bold mb-2">LEVEL AKSES</label>
                                <select name="level" class="form-select select-custom rounded-pill" required>
                                    <option value="2">Operator</option>
                                    <option value="1">Administrator</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" id="btnSubmit" class="btn btn-cyan-glow rounded-pill flex-grow-1 py-3 fw-bold shadow">
                                <i class="bi bi-save2 me-2"></i>SIMPAN USER
                            </button>
                            <a href="page.php?modul=show_user" class="btn btn-dark rounded-pill px-4 py-3 fw-bold">
                                BATAL
                            </a>
                        </div>

                        <input type="hidden" name="MM_insert" value="form1">
                    </form>
                </div>
            </div>

            <div class="mt-4 p-3 bg-dark bg-opacity-25 rounded-4 border border-white border-opacity-10 text-center">
                <p class="text-purple-200 small mb-0">
                    <i class="bi bi-shield-check me-2"></i> Data password akan dienkripsi secara otomatis menggunakan standar industri (Bcrypt).
                </p>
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
        box-shadow: 0 0 15px rgba(0,230,195,0.2) !important;
    }
    .select-custom option { background-color: #2b1055; color: white; }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>

<script>
$(document).ready(function() {
    $("#upass_cek").on('keyup change blur', function() {
        var p1 = $("#upass").val();
        var p2 = $(this).val();
        var msg = $("#msg_pass");
        var btn = $("#btnSubmit");

        if (p1 !== p2) {
            msg.html("<i class='bi bi-x-circle me-1'></i> Password Tidak Sama").removeClass('text-success').addClass('text-danger');
            btn.prop('disabled', true);
        } else if (p1 === "" || p2 === "") {
            msg.html("");
            btn.prop('disabled', false);
        } else {
            msg.html("<i class='bi bi-check-circle me-1'></i> Password Cocok").removeClass('text-danger').addClass('text-success');
            btn.prop('disabled', false);
        }
    });
});
</script>