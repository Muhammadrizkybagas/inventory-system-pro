<?php
require_once('Connections/invconnect.php'); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - Sistem Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>

        
:root {
    --accent-cyan: #00e6c3;
    --accent-purple: #4a148c;
    --glass-bg: rgba(255, 255, 255, 0.05);
    --glass-border: rgba(255, 255, 255, 0.1);
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    height: 100vh;
    background: #09090b;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    overflow: hidden;
}

.main-wrapper {
    display: flex;
    width: 100%;
    height: 100vh;
    background: radial-gradient(circle at center, #1a0b2e, #09090b);
}

/* BAGIAN KIRI - VISUAL */
.visual-side {
    flex: 1.2;
    position: relative;
    background: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=2070&auto=format&fit=crop') center center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 60px;
    overflow: hidden;
}

/* Overlay untuk gambar agar teks terbaca */
.visual-side::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #6a11cbcc, #180036);
}

.visual-content {
    position: relative;
    z-index: 10;
}

.visual-content h1 {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 20px;
    text-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

.visual-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    max-width: 500px;
}

/* BAGIAN KANAN - FORM */
.form-side {
    flex: 0.8;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
    background: rgba(15, 15, 20, 0.5);
    backdrop-filter: blur(20px);
    border-left: 1px solid var(--glass-border);
}

.login-box {
    width: 100%;
    max-width: 400px;
    animation: slideIn 0.8s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
}

.brand-logo {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--accent-cyan);
    margin-bottom: 40px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: rgba(255,255,255,0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.form-control {
    background: #ffffff0d;
    border: 1px solid var(--glass-border);
    color: #fff;
    padding: 14px 18px;
    border-radius: 12px;
    transition: 0.3s;
}

.form-control:focus {
    background: #ffffff1a;
    border-color: var(--accent-cyan);
    box-shadow: 0 0 15px #00e6c333;
    color: #fff;
}

.input-group-text {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--glass-border);
    color: rgba(255,255,255,0.5);
    border-radius: 0 12px 12px 0;
    cursor: pointer;
}

.btn-login {
    background: linear-gradient(135deg, var(--accent-purple), #4a148c);
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-weight: 700;
    font-size: 1rem;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px #6a11cb66;
    filter: brightness(1.1);
}

@media (max-width: 991.98px) {
    .visual-side { display: none; }
    .form-side { flex: 1; background: radial-gradient(circle at center, #1a0b2e, #09090b); }
    body { overflow: auto; }
}
 
    </style>
</head>
<body>

    <div class="main-wrapper">
        <div class="visual-side">
            <div class="visual-content">
                <span class="badge bg-info mb-3 px-3 py-2 rounded-pill text-black">Versi Pro 1.0</span>
                <h1>Kelola Stok<br>Lebih Presisi &<br>Efisiensi.</h1>
                <p>Sistem Inventory Gemilang Plafon PVC membantu Anda memantau barang masuk dan 
                    keluar secara real-time dengan dashboard analisis yang profesional.</p>
            </div>
        </div>

        <div class="form-side">
            <div class="login-box">
                <div class="brand-logo">
                    <i class="bi bi-box-seam-fill"></i> GEMILANG PLAFON PVC
                </div>

                <h2 class="fw-bold mb-2">Selamat Datang</h2>
                <p class="text-white-50 mb-4">Silakan masuk dengan akun Anda.</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger py-2 small mb-4">
                        <i class="bi bi-exclamation-circle me-2"></i> Username atau password salah!
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['logout'])): ?>
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success py-2 small mb-4">
                        <i class="bi bi-check-circle me-2"></i> Berhasil logout.
                    </div>
                <?php endif; ?>

                <form method="POST" action="aksi_login.php">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="uname" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="upass" id="passwordField" class="form-control border-end-0" placeholder="••••••••" required>
                            <span class="input-group-text border-start-0" onclick="togglePassword()">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary btn-login w-100" type="submit">
                        Masuk
                    </button>
                </form>
                
                <div class="text-center mt-5 text-white-50 small">
                    &copy; <?= date("Y"); ?> GEMILANG PLAFON PVC<br>
                    Created with <i class="bi bi-heart-fill text-danger"></i> ITSB Students
                </div>
            </div>
        </div>
    </div>

    

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('passwordField');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
    </script>
</body>
</html>