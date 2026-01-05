<?php 
require_once('Connections/invconnect.php'); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$editFormAction = "page.php?modul=add_brg";

// Proses simpan data barang baru
if (isset($_POST["MM_insert"]) && $_POST["MM_insert"] == "form1") {

    $kdBrg   = mysqli_real_escape_string($invconnect, $_POST['kdBrg']);
    $nmBrg   = mysqli_real_escape_string($invconnect, $_POST['nmBrg']);
    $satuan  = mysqli_real_escape_string($invconnect, $_POST['satuan']);
    $hrgBeli = (int)$_POST['hrgBeli'];
    $hrgJual = (int)$_POST['hrgJual'];
    $tgl_masuk = date('Y-m-d H:i:s');
    $login     = $_SESSION['uname'] ?? 'admin';

    // Cek duplikat sekali lagi di sisi server (Security)
    $cek = mysqli_query($invconnect, "SELECT kode FROM pbbarang WHERE kode = '$kdBrg'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal: Kode Barang sudah terdaftar!'); history.back();</script>";
        exit();
    }

    $insertSQL = "INSERT INTO pbbarang (kode, nmBrg, satuan, hrgBeli, hrgJual, stock, tgl_masuk, login) 
                  VALUES ('$kdBrg', '$nmBrg', '$satuan', $hrgBeli, $hrgJual, 0, '$tgl_masuk', '$login')";

    if (mysqli_query($invconnect, $insertSQL)) {
        echo "<script>
                alert('Barang Berhasil Ditambahkan ke Inventaris!');
                window.location='page.php?modul=show_brg';
              </script>";
        exit();
    }
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-header bg-gradient-purple text-white py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="icon-box me-3">
                            <i class="bi bi-box-seam-fill fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">Tambah Barang Baru</h3>
                            <p class="text-white-50 small mb-0 text-uppercase ls-1">Registrasi Inventaris Sistem</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="<?= $editFormAction; ?>" method="post" name="form1" id="formBarang">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">KODE BARANG</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-cyan-glow">
                                        <i class="bi bi-upc-scan"></i>
                                    </span>
                                    <input type="text" class="form-control select-custom" name="kdBrg" id="kdBrg" placeholder="Contoh: BRG-001" required autocomplete="off" maxlength="20">
                                </div>
                                <div id="pesan" class="mt-1 small"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">SATUAN</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="satuan" placeholder="Pcs, Box, Kg, dll" required>
                            </div>

                            <div class="col-12">
                                <label class="text-purple-200 small fw-bold mb-2">NAMA BARANG</label>
                                <input type="text" class="form-control select-custom rounded-pill" name="nmBrg" placeholder="Masukkan nama lengkap barang" required>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">HARGA BELI (RP)</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-white-50">Rp</span>
                                    <input type="number" min="0" class="form-control select-custom" name="hrgBeli" placeholder="0" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-purple-200 small fw-bold mb-2">HARGA JUAL (RP)</label>
                                <div class="input-group">
                                    <span class="input-group-text select-custom-icon border-0 text-success-glow">Rp</span>
                                    <input type="number" min="0" class="form-control select-custom" name="hrgJual" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" id="btnSimpan" class="btn btn-purple rounded-pill flex-grow-1 py-3 fw-bold shadow text-white">
                                <i class="bi bi-save2 me-2 text-white"></i>SIMPAN BARANG
                            </button>
                            <a href="page.php?modul=show_brg" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">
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
    .text-success-glow { color: #2ecc71; text-shadow: 0 0 10px rgba(46,204,113,0.4); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    .btn-cyan-glow:disabled { background: #555; transform: none; box-shadow: none; cursor: not-allowed; }
    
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
    #kdBrg { border-radius: 0 50px 50px 0 !important; }
    .select-custom:focus {
        background-color: rgba(0,0,0,0.4) !important;
        border-color: #00e6c3 !important;
        box-shadow: 0 0 15px rgba(0,230,195,0.2) !important;
    }
</style>

<script>
$(document).ready(function() {
    $("#kdBrg").focus();

    $("#kdBrg").on('keyup change', function(){
        var kdBrg = $(this).val().trim();
        var pesan = $("#pesan");
        var input = $(this);
        var btn = $("#btnSimpan");

        if (kdBrg === '') {
            pesan.html('');
            input.css('border-color', 'rgba(255,255,255,0.2)');
            return;
        }

        $.ajax({
            type: "POST",
            url: "cek_kode.php",
            data: { kdBrg: kdBrg },
            success: function(data){
                if(data == 0){
                    pesan.html('<i class="bi bi-check-circle-fill text-success"></i> Kode tersedia').addClass('text-success').removeClass('text-danger');
                    input.css('border-color', '#2ecc71');
                    btn.prop('disabled', false);
                } else {
                    pesan.html('<i class="bi bi-x-circle-fill text-danger"></i> Kode sudah digunakan!').addClass('text-danger').removeClass('text-success');
                    input.css('border-color', '#e74c3c');
                    btn.prop('disabled', true);
                }
            }
        });
    });
});
</script>