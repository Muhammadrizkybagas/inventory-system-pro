<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Pastikan ada parameter kode di URL
if (!isset($_GET['kode']) || empty($_GET['kode'])) {
    echo '<div class="alert alert-danger text-center p-5">Kode barang tidak ditemukan!</div>';
    exit;
}

$kode = mysqli_real_escape_string($invconnect, $_GET['kode']);

// 2. Ambil data barang dari database untuk mengisi form
$query = "SELECT * FROM pbbarang WHERE kode = '$kode' LIMIT 1";
$result = mysqli_query($invconnect, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-danger text-center p-5">Barang dengan kode <strong>' . htmlspecialchars($kode) . '</strong> tidak ditemukan!</div>';
    exit;
}

$row = mysqli_fetch_assoc($result);

// 3. Proses Update Data saat tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['MM_update']) && $_POST['MM_update'] === 'form1') {
    $nmBrg   = mysqli_real_escape_string($invconnect, trim($_POST['nmBrg']));
    $satuan  = mysqli_real_escape_string($invconnect, trim($_POST['satuan']));
    $hrgBeli = (int)$_POST['hrgBeli'];
    $hrgJual = (int)$_POST['hrgJual'];

    $updateSQL = "UPDATE pbbarang 
                  SET nmBrg = '$nmBrg', 
                      satuan = '$satuan', 
                      hrgBeli = $hrgBeli, 
                      hrgJual = $hrgJual,
                      tgl_robah = NOW() 
                  WHERE kode = '$kode'";

    $Result1 = mysqli_query($invconnect, $updateSQL);

    if ($Result1) {
        // Menggunakan JS Redirect agar lebih aman di server lokal
        echo "<script>
                alert('Data Barang Berhasil Diperbarui!');
                window.location.href='page.php?modul=show_brg&success=1';
              </script>";
        exit();
    } else {
        $error_msg = mysqli_error($invconnect);
    }
}

// 4. Action form diarahkan kembali ke modul edit_brg agar tetap dalam konteks page.php
$editFormAction = "page.php?modul=edit_brg&kode=" . urlencode($kode);
?>

<div class="container-fluid px-4 py-5">
    <div class="row mb-5">
        <div class="col-lg-12">
            <h1 class="display-5 fw-bold text-white text-center mb-3">
                <i class="bi bi-pencil-square me-3"></i>Edit Data Barang
            </h1>
            <p class="text-purple-200 text-center fs-5">Kode Barang: <strong class="text-cyan-glow"><?= htmlspecialchars($row['kode']) ?></strong></p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius:24px;">
                <div class="card-header bg-gradient-purple text-white py-4 text-center">
                    <h4 class="mb-0"><i class="bi bi-box-seam-fill me-3"></i>Form Perubahan Data</h4>
                </div>
                <div class="card-body p-5">

                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger text-center mb-4 rounded-4">
                            <strong>Gagal menyimpan!</strong><br><?= htmlspecialchars($error_msg) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= $editFormAction ?>" method="post" name="form1" id="form1">
                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold fs-5">Nama Barang</label>
                            <input type="text" class="form-control form-control-lg rounded-pill" 
                                   name="nmBrg" value="<?= htmlspecialchars($row['nmBrg']) ?>" 
                                   style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                   required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold fs-5">Satuan</label>
                            <input type="text" class="form-control form-control-lg rounded-pill" 
                                   name="satuan" value="<?= htmlspecialchars($row['satuan']) ?>" 
                                   style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                   required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Harga Beli</label>
                                <input type="number" min="0" class="form-control form-control-lg rounded-pill" 
                                       name="hrgBeli" value="<?= $row['hrgBeli'] ?>" 
                                       style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                       required>
                                <small class="text-purple-300">Hanya angka</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Harga Jual</label>
                                <input type="number" min="0" class="form-control form-control-lg rounded-pill" 
                                       name="hrgJual" value="<?= $row['hrgJual'] ?>" 
                                       style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                       required>
                                <small class="text-purple-300">Hanya angka</small>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label text-purple-200 fw-semibold fs-5">Stok Saat Ini</label>
                            <input type="text" class="form-control form-control-lg rounded-pill text-center fw-bold" 
                                   value="<?= $row['stock'] ?>" 
                                   style="background:rgba(255,255,255,0.15); color:#e0d4ff; font-size:2rem;" 
                                   readonly>
                            <small class="text-purple-300 d-block text-center mt-2">
                                Stok hanya bisa diubah melalui transaksi Pembelian/Penjualan
                            </small>
                        </div>

                        <div class="text-center d-grid gap-2">
                            <button type="submit" class="btn btn-cyan-glow btn-lg px-5 py-3 shadow-lg fw-bold">
                                <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                            </button>
                            <a href="page.php?modul=show_brg" class="btn btn-purple-outline btn-lg px-5 py-3 mt-2">
                                <i class="bi bi-arrow-left-circle me-2"></i>Kembali
                            </a>
                        </div>

                        <input type="hidden" name="MM_update" value="form1">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --purple-glow: #bb86fc;
        --cyan-glow: #00e6c3;
    }
    .text-purple-200 { color: #bb86fc; }
    .text-purple-300 { color: #9c86fc; }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 20px rgba(0,230,195,0.7); }
    .glass-card {
        background: rgba(255,255,255,0.07);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.12);
    }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a2bb8, #9c86fc); }
    .btn-cyan-glow {
        background: linear-gradient(135deg, #00e6c3, #00b894);
        color: white !important;
        box-shadow: 0 10px 30px rgba(0,230,195,0.4);
        border: none;
    }
    .btn-cyan-glow:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,230,195,0.6); color: white; }
    .btn-purple-outline {
        background: transparent;
        border: 2px solid #bb86fc;
        color: #bb86fc;
    }
    .btn-purple-outline:hover { background: #bb86fc; color: #12005e !important; }
    .shadow-purple-lg { box-shadow: 0 20px 50px rgba(122,87,194,0.5); }
    .form-control:focus { background: rgba(255,255,255,0.2) !important; color: white; border-color: #00e6c3; }
</style>

<?php
mysqli_free_result($result);
?>