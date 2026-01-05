<?php 
require_once('Connections/invconnect.php'); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi: Pastikan user sudah login
if (!isset($_SESSION['Uid']) || empty($_SESSION['Uid'])) {
    header("Location: login.php");
    exit();
}

$uid = (int)$_SESSION['Uid'];

// Ambil data user profil
$stmt = mysqli_prepare($invconnect, "SELECT id, uname, nama, email, level FROM pbuser WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Profil tidak ditemukan!</div></div>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-header bg-gradient-purple text-white py-5 px-5 text-center">
                    <div class="avatar-large mx-auto mb-3">
                        <?= strtoupper(substr($row['nama'], 0, 1)); ?>
                    </div>
                    <h3 class="mb-0 fw-bold">Pengaturan Akun</h3>
                    <p class="text-white-50 small mb-0 mt-1">Kelola informasi profil dan keamanan kata sandi Anda</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="aksi_user.php" method="post" id="formAkun">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        
                        <div class="row g-4">
                            <div class="col-12 mb-2">
                                <label class="text-purple-200 small fw-bold mb-2 text-uppercase ls-1">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-white-50 px-3">
                                        <i class="bi bi-person-badge"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom text-white-50" value="<?= htmlspecialchars($row['uname']); ?>" readonly>
                                </div>
                                <small class="text-white-50 ms-2">Username bersifat permanen dan tidak dapat diubah.</small>
                            </div>

                            <hr class="border-white opacity-10 my-2">

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2 text-uppercase ls-1">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control select-custom rounded-pill" value="<?= htmlspecialchars($row['nama']); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2 text-uppercase ls-1">Email</label>
                                <input type="email" name="email" class="form-control select-custom rounded-pill" value="<?= htmlspecialchars($row['email']); ?>" required>
                            </div>

                            <hr class="border-white opacity-10 my-2">

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2 text-uppercase ls-1">Masukan Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="upass" id="upass" class="form-control select-custom rounded-start-pill border-end-0" placeholder="••••••••" minlength="6">
                                    <span class="input-group-text select-custom-icon border-0 border-start-0 rounded-end-pill px-3" style="cursor: pointer;" onclick="togglePassword('upass', 'toggleIcon1')">
                                        <i class="bi bi-eye-slash text-white" id="toggleIcon1"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2 text-uppercase ls-1">Konfirmasi Password</label>
                                <div class="input-group">
                                    <input type="password" id="upass_cek" class="form-control select-custom rounded-start-pill border-end-0" placeholder="••••••••">
                                    <span class="input-group-text select-custom-icon border-0 border-start-0 rounded-end-pill px-3" style="cursor: pointer;" onclick="togglePassword('upass_cek', 'toggleIcon2')">
                                        <i class="bi bi-eye-slash text-white" id="toggleIcon2"></i>
                                    </span>
                                </div>
                                <div id="passwordconfirm" class="mt-1 small fw-bold text-center"></div>
                            </div>
                        </div>

                        <div class="alert glass-card border-0 mt-4 mb-4 p-3 rounded-4">
                            <small class="text-purple-200 d-flex align-items-center">
                                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                Biarkan kolom Password kosong jika Anda tidak berniat mengubahnya.
                            </small>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3">
                            <button type="submit" id="btnUpdate" class="btn btn-purple rounded-pill py-3 fw-bold shadow text-white w-100 w-md-auto order-md-1">
                                <i class="bi bi-check2-circle me-2"></i>SIMPAN
                            </button>
                            <a href="page.php" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold w-100 w-md-auto order-md-2">
                                DASHBOARD
                            </a>
                        </div>
                        <input type="hidden" name="update_akun" value="form3">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    .btn-cyan-glow:disabled { background: #555 !important; transform: none; cursor: not-allowed; }
    
    .avatar-large {
        width: 80px; height: 80px; background: rgba(255,255,255,0.2);
        color: #fff; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; font-size: 32px; font-weight: bold;
        border: 4px solid rgba(255,255,255,0.1); margin-bottom: 15px;
    }

    .select-custom { 
        background-color: rgba(255,255,255,0.1) !important; 
        color: white !important; 
        border: 1px solid rgba(255,255,255,0.2) !important; 
        padding: 12px 20px;
    }
    .select-custom-icon {
        background-color: rgba(0,0,0,0.3) !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
    }
    .select-custom:focus {
        background-color: rgba(0,0,0,0.4) !important;
        border-color: #00e6c3 !important;
        box-shadow: 0 0 15px rgba(0,230,195,0.2) !important;
    }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>

<script>
function togglePassword(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    } else {
        field.type = 'password';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    }
}

document.getElementById('upass_cek').addEventListener('input', function() {
    var upass = document.getElementById('upass').value;
    var upass_cek = this.value;
    var msg = document.getElementById('passwordconfirm');
    var btn = document.getElementById('btnUpdate');
    
    if (upass === '' && upass_cek === '') {
        msg.innerHTML = '';
        btn.disabled = false;
    } else if (upass_cek !== upass) {
        msg.innerHTML = '<i class="bi bi-x-circle me-1"></i> Password tidak cocok!';
        msg.style.color = '#ff4d4d';
        btn.disabled = true;
    } else {
        msg.innerHTML = '<i class="bi bi-check-circle me-1"></i> Password cocok';
        msg.style.color = '#00e6c3';
        btn.disabled = false;
    }
});
</script>