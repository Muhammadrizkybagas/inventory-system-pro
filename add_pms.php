<?php 
require_once('Connections/invconnect.php'); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Proses Simpan Data
if (isset($_POST["MM_insert"]) && $_POST["MM_insert"] == "form1") {
    $kdPms     = mysqli_real_escape_string($invconnect, trim($_POST['kdPms']));
    $nama      = mysqli_real_escape_string($invconnect, trim($_POST['nama']));
    $alamat    = mysqli_real_escape_string($invconnect, trim($_POST['alamat']));
    $telp      = mysqli_real_escape_string($invconnect, trim($_POST['telp']));
    $kota      = mysqli_real_escape_string($invconnect, trim($_POST['kota']));
    $tgl_masuk = mysqli_real_escape_string($invconnect, $_POST['tgl_masuk']);

    // Cek duplikat di sisi server (Security)
    $cek = mysqli_query($invconnect, "SELECT kode FROM pbpemasok WHERE kode = '$kdPms'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal: Kode Pemasok sudah ada!'); history.back();</script>";
        exit();
    }

    $insertSQL = "INSERT INTO pbpemasok (kode, nama, alamat, telp, kota, tgl_masuk) 
                  VALUES ('$kdPms', '$nama', '$alamat', '$telp', '$kota', '$tgl_masuk')";

    if (mysqli_query($invconnect, $insertSQL)) {
        echo "<script>
                alert('Pemasok berhasil ditambahkan!');
                window.location.href='page.php?modul=show_pms';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal Simpan! Pastikan tabel pbpemasok sudah AUTO_INCREMENT pada kolom ID.');</script>";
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
                            <i class="bi bi-truck fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">Tambah Pemasok Baru</h3>
                            <p class="text-white-50 small mb-0 text-uppercase ls-1">Registrasi Rekanan Supplier</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="page.php?modul=add_pms" method="post" name="form1" id="formPms">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">KODE PEMASOK</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-cyan-glow">
                                        <i class="bi bi-hash"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom" name="kdPms" id="kdPms" placeholder="PMS001" required autocomplete="off">
                                </div>
                                <div id="pesan" class="mt-1 small"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">TANGGAL REGISTRASI</label>
                                <input type="date" class="form-control select-custom rounded-pill" name="tgl_masuk" value="<?= date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="text-purple-200 small fw-bold mb-2">NAMA LENGKAP PEMASOK (PT/CV/TOKO)</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="nama" placeholder="Masukkan nama pemasok" required>
                            </div>

                            <div class="col-12">
                                <label class="text-purple-200 small fw-bold mb-2">ALAMAT KANTOR/GUDANG</label>
                                <textarea class="form-control select-custom rounded-4" name="alamat" rows="3" placeholder="Alamat lengkap supplier..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">NOMOR TELEPON / WA</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-white-50">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom rounded-end-pill" name="telp" placeholder="08xxx">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">KOTA</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="kota" placeholder="Contoh: Jakarta">
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" id="btnSimpan" class="btn btn-purple rounded-pill flex-grow-1 py-3 fw-bold shadow text-white">
                                <i class="bi bi-save2 me-2 text-white"></i>SIMPAN DATA SUPPLIER
                            </button>
                            <a href="page.php?modul=show_pms" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">
                                BATAL
                            </a>
                        </div>
                        <input type="hidden" name="MM_insert" value="form1">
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
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    .btn-cyan-glow:disabled { background: #555 !important; transform: none; cursor: not-allowed; }
    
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
    #kdPms { border-radius: 0 50px 50px 0 !important; }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>

<script>
$(document).ready(function() {
    $("#kdPms").on('keyup change', function(){
        var kode = $(this).val().trim();
        var pesan = $("#pesan");
        var input = $(this);
        var btn = $("#btnSimpan");

        if (kode === '') {
            pesan.html('');
            return;
        }

        $.ajax({
            type: "POST",
            url: "cek_kode_pms.php", // Buat file ini untuk cek kode pemasok
            data: { kdPms: kode },
            success: function(data){
                if(data == 0){
                    pesan.html('<i class="bi bi-check-circle-fill text-success"></i> Kode tersedia').addClass('text-success').removeClass('text-danger');
                    input.css('border-color', '#2ecc71');
                    btn.prop('disabled', false);
                } else {
                    pesan.html('<i class="bi bi-x-circle-fill text-danger"></i> Kode sudah terdaftar!').addClass('text-danger').removeClass('text-success');
                    input.css('border-color', '#e74c3c');
                    btn.prop('disabled', true);
                }
            }
        });
    });
});
</script>