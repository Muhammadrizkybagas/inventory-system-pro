<?php 
require_once('Connections/invconnect.php'); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ---------- PROSES SIMPAN PELANGGAN ----------
if (isset($_POST["MM_insert"]) && $_POST["MM_insert"] == "form1") {

    // Ambil data dan proteksi SQL Injection
    $kdPlg     = mysqli_real_escape_string($invconnect, trim($_POST['kdPlg']));
    $nama      = mysqli_real_escape_string($invconnect, trim($_POST['nama']));
    $alamat    = mysqli_real_escape_string($invconnect, trim($_POST['alamat']));
    $telp      = mysqli_real_escape_string($invconnect, trim($_POST['telp']));
    $kota      = mysqli_real_escape_string($invconnect, trim($_POST['kota']));
    $tgl_masuk = mysqli_real_escape_string($invconnect, $_POST['tgl_masuk']);

    // Query INSERT (Pastikan kolom ID di database sudah AUTO_INCREMENT)
    $insertSQL = "INSERT INTO pbpelanggan (kode, nama, alamat, telp, kota, tgl_masuk) 
                  VALUES ('$kdPlg', '$nama', '$alamat', '$telp', '$kota', '$tgl_masuk')";

    $Result1 = mysqli_query($invconnect, $insertSQL);

    if ($Result1) {
        echo "<script>
                alert('Pelanggan berhasil ditambahkan!');
                window.location.href='page.php?modul=show_plg';
              </script>";
        exit();
    } else {
        $error_msg = mysqli_error($invconnect);
        echo "<script>alert('Gagal menyimpan! Error: " . addslashes($error_msg) . "');</script>";
    }
}

// Form action diarahkan kembali ke modul ini agar tetap di page.php
$editFormAction = "page.php?modul=add_plg";
?>

<div class="container-fluid px-4 py-5">
    <div class="row mb-5">
        <div class="col-lg-12 text-center">
            <h1 class="display-5 fw-bold text-white mb-3">
                <i class="bi bi-person-plus-fill me-3"></i>Tambah Pelanggan Baru
            </h1>
            <p class="text-purple-200 fs-5">Daftarkan member atau pelanggan baru ke dalam sistem</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card glass-card border-0 shadow-purple-lg" style="border-radius:24px;">
                <div class="card-header bg-gradient-purple text-white py-4 text-center">
                    <h4 class="mb-0">Formulir Data Pelanggan</h4>
                </div>
                <div class="card-body p-5">
                    
                    <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Kode Pelanggan</label>
                                <input type="text" class="form-control form-control-lg rounded-pill custom-input" 
                                       name="kdPlg" id="kdPlg" placeholder="PLG001" required autocomplete="off">
                                <small id="pesan" class="mt-2 d-block"></small>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Tanggal Masuk</label>
                                <input type="date" class="form-control form-control-lg rounded-pill custom-input" 
                                       name="tgl_masuk" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold fs-5">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg rounded-pill custom-input" 
                                   name="nama" placeholder="Masukkan nama pelanggan..." required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-purple-200 fw-semibold fs-5">Alamat</label>
                            <textarea class="form-control custom-input" name="alamat" rows="3" 
                                      placeholder="Alamat lengkap pelanggan..." style="border-radius:20px;"></textarea>
                        </div>

                        <div class="row mb-5">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Nomor Telepon</label>
                                <input type="text" class="form-control form-control-lg rounded-pill custom-input" 
                                       name="telp" placeholder="0812xxxx">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-purple-200 fw-semibold fs-5">Kota</label>
                                <input type="text" class="form-control form-control-lg rounded-pill custom-input" 
                                       name="kota" placeholder="Jakarta / Bandung / dll">
                            </div>
                        </div>

                        <div class="text-center d-grid gap-2">
                            <button type="submit" class="btn btn-cyan-glow btn-lg px-5 py-3 shadow-lg fw-bold">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i>Simpan Data Pelanggan
                            </button>
                            <a href="page.php?modul=show_plg" class="btn btn-purple-outline btn-lg px-5 py-3 mt-2">
                                <i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Daftar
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
    .text-purple-200 { color: #bb86fc; }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 15px rgba(0,230,195,0.5); }
    
    .glass-card {
        background: rgba(255,255,255,0.07);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.1);
    }

    .bg-gradient-purple {
        background: linear-gradient(135deg, #6a2bb8, #9c86fc);
    }

    .custom-input {
        background: rgba(255,255,255,0.1) !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
        color: white !important;
        transition: all 0.3s;
    }

    .custom-input:focus {
        background: rgba(255,255,255,0.15) !important;
        border-color: #bb86fc !important;
        box-shadow: 0 0 15px rgba(187, 134, 252, 0.3) !important;
    }

    .btn-cyan-glow {
        background: linear-gradient(135deg, #00e6c3, #00b894);
        color: white !important;
        border: none;
        transition: all 0.4s;
    }

    .btn-cyan-glow:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 230, 195, 0.4);
    }

    .btn-purple-outline {
        background: transparent;
        border: 2px solid #bb86fc;
        color: #bb86fc;
        transition: all 0.3s;
    }

    .btn-purple-outline:hover {
        background: #bb86fc;
        color: #12005e !important;
    }

    .shadow-purple-lg {
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    }
</style>

<script type="text/javascript">
$(document).ready(function() {
    $("#kdPlg").focus();
    $("#kdPlg").keyup(function(){
        var kdPlg = $(this).val().trim();
        if (kdPlg === '') {
            $("#pesan").html('');
            return;
        }
        $("#pesan").html('<span class="text-white-50 small">Mengecek ketersediaan...</span>');
        $.ajax({
            type: "POST",
            url: "cek_kode.php",
            data: { kdPlg: kdPlg },
            success: function(data){
                if(data == 0){
                    $("#pesan").html('<span class="text-success small">✔ Kode tersedia</span>');
                    $("#kdPlg").css('border-color', '#28a745');
                } else {
                    $("#pesan").html('<span class="text-danger small">✘ Kode sudah digunakan!</span>');
                    $("#kdPlg").css('border-color', '#dc3545');
                }
            }
        });
    });
});
</script>