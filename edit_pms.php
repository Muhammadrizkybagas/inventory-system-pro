<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Validasi parameter ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid!'); window.location='page.php?modul=show_pms';</script>";
    exit();
}

$id = (int)$_GET['id'];

// Ambil data pemasok lama
$query  = "SELECT * FROM pbpemasok WHERE id = $id LIMIT 1";
$result = mysqli_query($invconnect, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data pemasok tidak ditemukan!'); window.location='page.php?modul=show_pms';</script>";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Proses Update
if (isset($_POST["MM_update"]) && $_POST["MM_update"] == "form1") {
    $nama      = mysqli_real_escape_string($invconnect, trim($_POST['nama']));
    $alamat    = mysqli_real_escape_string($invconnect, trim($_POST['alamat']));
    $telp      = mysqli_real_escape_string($invconnect, trim($_POST['telp']));
    $kota      = mysqli_real_escape_string($invconnect, trim($_POST['kota']));
    $tgl_masuk = mysqli_real_escape_string($invconnect, $_POST['tgl_masuk']);

    $updateSQL = "UPDATE pbpemasok 
                  SET nama = '$nama', alamat = '$alamat', telp = '$telp', kota = '$kota', tgl_masuk = '$tgl_masuk'
                  WHERE id = $id LIMIT 1";

    if (mysqli_query($invconnect, $updateSQL)) {
        echo "<script>
                alert('Data pemasok berhasil diperbarui!');
                window.location='page.php?modul=show_pms';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-header bg-gradient-purple text-white py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="icon-box me-3">
                            <i class="bi bi-pencil-square fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">Edit Data Pemasok</h3>
                            <p class="text-white-50 small mb-0 text-uppercase ls-1">Perbarui Informasi Rekanan: <strong><?= $row['kode'] ?></strong></p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="page.php?modul=edit_pms&id=<?= $id ?>" method="post" name="form1" id="formEditPms">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">KODE PEMASOK (PERMANEN)</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-white-50">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom text-white-50" value="<?= $row['kode'] ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">TANGGAL REGISTRASI</label>
                                <input type="date" class="form-control select-custom rounded-pill" name="tgl_masuk" value="<?= $row['tgl_masuk']; ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="text-purple-200 small fw-bold mb-2">NAMA LENGKAP PEMASOK</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required autofocus>
                            </div>

                            <div class="col-12">
                                <label class="text-purple-200 small fw-bold mb-2">ALAMAT KANTOR/GUDANG</label>
                                <textarea class="form-control select-custom rounded-4" name="alamat" rows="3"><?= htmlspecialchars($row['alamat']); ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">NOMOR TELEPON / WA</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-white-50">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom rounded-end-pill" name="telp" value="<?= htmlspecialchars($row['telp']); ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">KOTA</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="kota" value="<?= htmlspecialchars($row['kota']); ?>">
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-purple rounded-pill flex-grow-1 py-3 fw-bold shadow text-white">
                                <i class="bi bi-check2-circle me-2 text-white"></i>SIMPAN PERUBAHAN
                            </button>
                            <a href="page.php?modul=show_pms" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">
                                BATAL
                            </a>
                        </div>
                        <input type="hidden" name="MM_update" value="form1">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    
    .select-custom { 
        background-color: rgba(255,255,255,0.1) !important; 
        color: white !important; 
        border: 1px solid rgba(255,255,255,0.2) !important; 
        padding: 12px 20px;
    }
    .select-custom-icon {
        background-color: rgba(0,0,0,0.3) !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
        border-right: none !important;
        border-radius: 50px 0 0 50px !important;
    }
    .select-custom:focus {
        background-color: rgba(0,0,0,0.4) !important;
        border-color: #00e6c3 !important;
        box-shadow: 0 0 15px rgba(0,230,195,0.2) !important;
    }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>