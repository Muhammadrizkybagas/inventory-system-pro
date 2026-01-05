<?php
require_once('Connections/invconnect.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Logika Logout
if (isset($_GET['doLogout']) && $_GET['doLogout'] === 'true') {
    session_unset(); session_destroy();
    header("Location: login.php"); exit();
}

// Proteksi Halaman
if (!isset($_SESSION['Uid']) || empty($_SESSION['Uid'])) {
    header("Location: login.php"); exit();
}

$current_modul = $_GET['modul'] ?? 'dashboard';

// --- FUNGSI RENDER MENU (Agar sinkron Desktop & Mobile) ---
function renderMenu($current) {
    $level = $_SESSION['Level'] ?? 2;
    $active = function($modul, $current) {
        return ($modul == $current) ? 'active' : '';
    };
    ?>
    <a href="page.php" class="nav-link-custom <?= $active('dashboard', $current) ?>">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>

    <div class="nav-section-label">Inventory</div>
    <a href="page.php?modul=show_brg" class="nav-link-custom <?= $active('show_brg', $current) ?>">
        <i class="bi bi-archive"></i> Data Barang
    </a>
    <a href="page.php?modul=show_stock" class="nav-link-custom <?= $active('show_stock', $current) ?>">
        <i class="bi bi-activity"></i> Status Stok
    </a>

    <div class="nav-section-label">Transaksi</div>
    <a href="page.php?modul=show_beli" class="nav-link-custom <?= (strpos($current, 'beli') !== false) ? 'active' : '' ?>">
        <i class="bi bi-cart-plus"></i> Pembelian
    </a>
    <a href="page.php?modul=show_jual" class="nav-link-custom <?= (strpos($current, 'jual') !== false) ? 'active' : '' ?>">
        <i class="bi bi-cart-check"></i> Penjualan
    </a>

    <div class="nav-section-label">Rekanan</div>
    <a href="page.php?modul=show_pms" class="nav-link-custom <?= $active('show_pms', $current) ?>">
        <i class="bi bi-truck"></i> Supplier
    </a>
    <a href="page.php?modul=show_plg" class="nav-link-custom <?= $active('show_plg', $current) ?>">
        <i class="bi bi-people"></i> Pelanggan
    </a>

    <div class="nav-section-label">Analisis & Laporan</div>
    <a href="page.php?modul=analisis_profit" class="nav-link-custom <?= $active('analisis_profit', $current) ?>">
        <i class="bi bi-bar-chart-line"></i> Analisis Laba
    </a>
    <a href="page.php?modul=lap_stock" class="nav-link-custom <?= $active('lap_stock', $current) ?>">
        <i class="bi bi-clipboard-data"></i> Mutasi Barang
    </a>

    <?php if ($level == 1): ?>
        <div class="nav-section-label">Administration</div>
        <a href="page.php?modul=show_user" class="nav-link-custom <?= $active('show_user', $current) ?>">
            <i class="bi bi-shield-lock"></i> Kelola User
        </a>
    <?php endif; ?>

    <div class="mt-4 pt-4 border-top border-white border-opacity-10">
        <a href="page.php?doLogout=true" class="nav-link-custom text-danger">
            <i class="bi bi-power"></i> Keluar Sistem
        </a>
    </div>
    <?php
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PVC Inventory - Professional Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --accent-cyan: #00e6c3;
            --accent-purple: #6a11cb;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at bottom left, #1a0b2e, #09090b);
            color: #fff;
            min-height: 100vh;
        }

        /* SIDEBAR - Desktop */
        .sidebar-desktop {
            width: var(--sidebar-width);
            background: rgba(15, 15, 20, 0.9);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.08);
            height: 100vh;
            position: fixed; left: 0; top: 0;
            z-index: 1030;
            padding: 1.5rem 1rem;
            overflow-y: auto;
        }

        /* SIDEBAR - Mobile (Off-canvas) */
        .offcanvas-sidebar {
            width: 280px !important;
            background: rgba(15, 15, 20, 0.98) !important;
            backdrop-filter: blur(20px);
        }

        .brand-name {
            font-weight: 800; font-size: 1.3rem; color: var(--accent-cyan);
            letter-spacing: 1px; text-decoration: none;
        }

        .nav-link-custom {
            display: flex; align-items: center; padding: 0.85rem 1rem;
            color: rgba(255,255,255,0.7); text-decoration: none;
            border-radius: 12px; margin-bottom: 0.3rem; transition: 0.2s;
        }

        .nav-link-custom i { font-size: 1.2rem; margin-right: 12px; min-width: 30px; }
        .nav-link-custom:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link-custom.active {
            background: linear-gradient(135deg, var(--accent-purple), #2575fc);
            color: #fff; box-shadow: 0 8px 20px rgba(106, 17, 203, 0.3);
        }

        .nav-section-label {
            font-size: 0.75rem; text-transform: uppercase; letter-spacing: 2px;
            color: rgba(255,255,255,0.4); margin: 1.5rem 1rem 0.5rem; font-weight: 600;
        }

        /* MAIN CONTENT AREA */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        @media (max-width: 991.98px) {
            .sidebar-desktop { display: none; }
            .main-content { margin-left: 0 !important; }
        }

        .glass-card {
            background: rgba(255,255,255,0.03); backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08); border-radius: 20px;
        }

        .welcome-gradient {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .info-box {
            background: rgba(255,255,255,0.05); border-radius: 16px;
            padding: 1.5rem; text-align: center;
        }
    </style>
</head>
<body>



<div class="offcanvas offcanvas-start offcanvas-sidebar text-white" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header border-bottom border-white border-opacity-10">
        <a href="page.php" class="brand-name"><!--<i class="bi bi-box-seam-fill me-2 fs-4">--></i> PVC GEMILANG</a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body px-3 py-4">
        <?php renderMenu($current_modul); ?>
    </div>
</div>

<aside class="sidebar-desktop d-none d-lg-block">
    <div class="mb-4 pb-3 border-bottom border-white border-opacity-10 px-3">
        <a href="page.php" class="brand-name"> PVC GEMILANG</a>
    </div>
    <?php renderMenu($current_modul); ?>
</aside>

<main class="main-content p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="btn btn-outline-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-3"></i>
        </button>
        
        <div class="dropdown ms-auto">
            <a href="#" class="btn btn-outline-info rounded-pill px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center fw-bold text-dark" style="width:32px; height:32px;">
                    <?= strtoupper(substr($_SESSION['uname'], 0, 1)) ?>
                </div>
                <span class="d-none d-sm-inline"><?= htmlspecialchars($_SESSION['uname']) ?></span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="background:rgba(30,30,35,0.95); backdrop-filter:blur(10px);">
                <li><a class="dropdown-item text-white" href="page.php?modul=edit_akun"><i class="bi bi-person me-2"></i> Profil</a></li>
                <li><hr class="dropdown-divider opacity-25"></li>
                <li><a class="dropdown-item text-danger" href="page.php?doLogout=true"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </div>

    <section class="flex-grow-1">
        <?php
        if (isset($_GET['modul']) && !empty($_GET['modul'])) {
            $modul = $_GET['modul'];
            $fileToInclude = $modul . ".php";
            if (file_exists($fileToInclude)) {
                include $fileToInclude;
            } else {
                echo '<div class="glass-card p-5 text-center">
                        <i class="bi bi-exclamation-triangle display-1 text-danger opacity-25"></i>
                        <h2 class="mt-4">Modul Tidak Ditemukan</h2>
                        <p class="text-white-50 small">File <code>'.$fileToInclude.'</code> tidak tersedia.</p>
                      </div>';
            }
        } else {
            // DASHBOARD HOME
            ?>
            <div class="glass-card p-4 p-lg-5 text-center shadow-lg">

            <h2 class="welcome-gradient display-4 fw-bold mb-4">
                Selamat Datang, <?= htmlspecialchars($_SESSION['Nama'] ?? $_SESSION['uname'] ?? 'User') ?>!
            </h2>

                <p class="fs-5 text-white-50 mb-5">Dashboard Sistem Inventory Gudang Zain</p>

                <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">

                    <div class="col" style="max-width: 300px;">
                        <div class="info-box border border-white border-opacity-10">
                            <i class="bi bi-calendar3 fs-2 mb-3 text-info"></i>
                            <div class="small text-white-50">Hari Ini</div>
                            <div class="fw-bold fs-4"><?= date("d F Y") ?></div>
                        </div>
                    </div>

                    <div class="col" style="max-width: 300px;">
                        <div class="info-box border border-white border-opacity-10">
                            <i class="bi bi-person-check fs-2 mb-3 text-success"></i>
                            <div class="small text-white-50">User Aktif</div>
                            <div class="fw-bold fs-4"><?= htmlspecialchars($_SESSION['uname']) ?></div>
                        </div>
                    </div>

                </div>
            </div>
            <?php
        }
        ?>
    </section>

    <footer class="mt-5 pt-4 border-top border-white border-opacity-10 text-white-50 small text-center text-sm-start">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>PVC Inventory &copy; <?= date('Y') ?></span>
            <span>Version 1.0</span>
        </div>
    </footer>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>