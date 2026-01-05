<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Pastikan ada parameter id di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger text-center p-5'>ID pelanggan tidak valid!</div>";
    exit();
}

$id = (int)$_GET['id'];

// 2. Ambil data pelanggan
$query = "SELECT * FROM pbpelanggan WHERE id = $id LIMIT 1";
$result = mysqli_query($invconnect, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger text-center p-5'>Pelanggan tidak ditemukan!</div>";
    exit();
}

$row = mysqli_fetch_assoc($result);

// 3. PERBAIKAN: Action form diarahkan kembali ke modul edit_plg agar tetap dalam konteks page.php
$editFormAction = "page.php?modul=edit_plg&id=" . $id;

// 4. Proses update
if (isset($_POST["MM_update"]) && $_POST["MM_update"] == "form1") {

    $nama      = mysqli_real_escape_string($invconnect, trim($_POST['nama']));
    $alamat    = mysqli_real_escape_string($invconnect, trim($_POST['alamat']));
    $telp      = mysqli_real_escape_string($invconnect, trim($_POST['telp']));
    $kota      = mysqli_real_escape_string($invconnect, trim($_POST['kota']));
    $tgl_masuk = mysqli_real_escape_string($invconnect, $_POST['tgl_masuk']);

    $updateSQL = "UPDATE pbpelanggan 
                  SET nama = '$nama',
                      alamat = '$alamat',
                      telp = '$telp',
                      kota = '$kota',
                      tgl_masuk = '$tgl_masuk'
                  WHERE id = $id";

    $Result1 = mysqli_query($invconnect, $updateSQL);

    if ($Result1) {
        echo "<script>
                alert('Data Pelanggan Berhasil Diperbarui!');
                window.location.href='page.php?modul=show_plg';
              </script>";
        exit();
    } else {
        $error_msg = mysqli_error($invconnect);
    }
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row mb-5">
        <div class="col-lg-12">
            <h1 class="display-5 fw-bold text-white text-center mb-3">
                <i class="bi bi-person-gear me-3"></i>Edit Data Pelanggan
            </h1>
            <p class="text-purple-200 text-center fs-5">ID Pelanggan: <strong class="text-cyan-glow"><?= htmlspecialchars($row['kode']) ?></strong></p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius:24px;">
                <div class="card-header bg-gradient-purple text-white py-4 text-center">
                    <h4 class="mb-0"><i class="bi bi-pencil-square me-3"></i>Form Perubahan Pelanggan</h4>
                </div>
                <div class="card-body p-5">

                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger text-center mb-4 rounded-4">
                            <strong>Gagal menyimpan!</strong><br><?= htmlspecialchars($error_msg) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= $editFormAction ?>" method="post" name="form1" id="form1">
                        
                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold">Tanggal Masuk</label>
                            <input type="date" class="form-control form-control-lg rounded-pill" 
                                   name="tgl_masuk" value="<?= $row['tgl_masuk']; ?>" 
                                   style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg rounded-pill" 
                                   name="nama" value="<?= htmlspecialchars($row['nama']); ?>" 
                                   style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;" 
                                   required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold">Alamat</label>
                            <textarea class="form-control rounded-4" name="alamat" rows="3"
                                      style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;"><?= htmlspecialchars($row['alamat']); ?></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-purple-200 fw-semibold">Telepon</label>
                                <input type="text" class="form-control form-control-lg rounded-pill" 
                                       name="telp" value="<?= htmlspecialchars($row['telp']); ?>" 
                                       style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-purple-200 fw-semibold">Kota</label>
                                <input type="text" class="form-control form-control-lg rounded-pill" 
                                       name="kota" value="<?= htmlspecialchars($row['kota']); ?>" 
                                       style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;">
                            </div>
                        </div>

                        <div class="text-center d-grid gap-2">
                            <button type="submit" class="btn btn-cyan-glow btn-lg px-5 py-3 shadow-lg fw-bold">
                                <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                            </button>
                            <a href="page.php?modul=show_plg" class="btn btn-purple-outline btn-lg px-5 py-3 mt-2">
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
    .text-purple-200 { color: #bb86fc; }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 20px rgba(0,230,195,0.7); }
    .glass-card { background: rgba(255,255,255,0.07); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.12); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a2bb8, #9c86fc); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white !important; border: none; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    .btn-purple-outline { background: transparent; border: 2px solid #bb86fc; color: #bb86fc; }
    .btn-purple-outline:hover { background: #bb86fc; color: #12005e !important; }
    .form-control:focus { background: rgba(255,255,255,0.2) !important; color: white; border-color: #00e6c3; box-shadow: none; }
</style>

<?php
mysqli_free_result($result);
?>