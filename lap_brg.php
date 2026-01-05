<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$kode_cari = isset($_GET['kode']) ? mysqli_real_escape_string($invconnect, $_GET['kode']) : "";
$barang_ditemukan = null;

// Ambil semua list barang untuk dropdown (Efisiensi)
$res_list = mysqli_query($invconnect, "SELECT kode, nmBrg FROM pbbarang ORDER BY nmBrg ASC");

// Proses pencarian jika kode ada
if (!empty($kode_cari)) {
    $_SESSION['lap_brg_kode'] = $kode_cari;
    $query = "SELECT kode, nmBrg, satuan, hrgBeli, hrgJual, stock FROM pbbarang WHERE kode = '$kode_cari' LIMIT 1";
    $result = mysqli_query($invconnect, $query);
    $barang_ditemukan = mysqli_fetch_assoc($result);
}
?>

<div class="container-fluid px-4 py-5">
    <div class="mb-5">
        <h1 class="display-6 fw-bold text-white"><i class="bi bi-box-seam me-3 text-cyan-glow"></i>Laporan Detail Barang</h1>
        <p class="text-purple-200 fs-5">Lihat informasi lengkap, harga, dan sisa stok barang secara spesifik.</p>
    </div>

    <div class="glass-card p-4 rounded-4 shadow-purple mb-5">
        <form method="get" action="" class="row g-3 align-items-end">
            <input type="hidden" name="modul" value="lap_brg">
            <div class="col-md-7">
                <label class="text-purple-200 small fw-bold mb-2">PILIH NAMA BARANG</label>
                <select name="kode" class="form-select rounded-pill custom-input" required>
                    <option value="">-- Cari atau Pilih Barang --</option>
                    <?php while($row = mysqli_fetch_assoc($res_list)): ?>
                        <option value="<?= $row['kode'] ?>" <?= ($kode_cari == $row['kode']) ? 'selected' : '' ?>>
                            <?= $row['kode'] ?> - <?= $row['nmBrg'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-5 d-flex gap-2">
                <button type="submit" class="btn btn-purple rounded-pill px-4 fw-medium flex-grow-1 text-white">
                    <i class="bi bi-search me-2 text-white"></i>Tampilkan Data
                </button>
                <a href="page.php?modul=lap_stock" class="btn btn-outline-info rounded-pill px-4 flex-grow-1 pt-2 fw-medium">
                    <i class="bi bi-history me-2"></i>History Stok
                </a>
            </div>
        </form>
    </div>

    <?php if ($barang_ditemukan): ?>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-10">
                <div class="card glass-card border-0 shadow-purple-lg overflow-hidden" style="border-radius: 25px;">
                    <div class="card-header bg-gradient-purple text-white py-4 px-5">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0 fw-bold"><?= htmlspecialchars($barang_ditemukan['nmBrg']) ?></h3>
                            <span class="badge bg-white text-dark rounded-pill px-3 py-2">KODE: <?= $barang_ditemukan['kode'] ?></span>
                        </div>
                    </div>
                    <div class="card-body p-5">
                        <div class="row g-5">
                            <div class="col-md-6 border-end border-white border-opacity-10">
                                <h5 class="text-purple-200 text-uppercase small ls-1 mb-4">Informasi Produk</h5>
                                <div class="mb-3">
                                    <label class="text-white-50 small d-block">Satuan Barang</label>
                                    <span class="fs-5 text-white fw-medium"><?= htmlspecialchars($barang_ditemukan['satuan']) ?></span>
                                </div>
                                <div class="mb-3">
                                    <label class="text-white-50 small d-block">Stok Saat Ini</label>
                                    <?php 
                                        $s = $barang_ditemukan['stock'];
                                        $clr = ($s <= 0) ? 'danger' : (($s <= 5) ? 'warning' : 'success');
                                    ?>
                                    <span class="badge bg-<?= $clr ?> px-4 py-2 fs-5 mt-1 rounded-pill">
                                        <?= $s ?> <?= $barang_ditemukan['satuan'] ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-purple-200 text-uppercase small ls-1 mb-4">Informasi Harga</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-white-50 small d-block">Harga Beli</label>
                                        <span class="fs-5 text-white fw-bold">Rp <?= number_format($barang_ditemukan['hrgBeli'], 0, ',', '.') ?></span>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-white-50 small d-block">Harga Jual</label>
                                        <span class="fs-5 text-cyan-glow fw-bold">Rp <?= number_format($barang_ditemukan['hrgJual'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                                <div class="mt-4 p-3 rounded-4 bg-dark bg-opacity-25">
                                    <small class="text-white-50 d-block">Potensi Margin Keuntungan:</small>
                                    <span class="text-success fw-bold">Rp <?= number_format($barang_ditemukan['hrgJual'] - $barang_ditemukan['hrgBeli'], 0, ',', '.') ?> per <?= $barang_ditemukan['satuan'] ?></span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 border-white border-opacity-10">

                        <div class="text-center">
                            <button onclick="bukaPrintBarang('<?= $barang_ditemukan['kode'] ?>')" class="btn btn-success-glow btn-lg px-5 rounded-pill shadow">
                                <i class="bi bi-printer-fill me-2"></i>CETAK LAPORAN BARANG
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($kode_cari !== ""): ?>
        <div class="text-center py-5">
            <div class="glass-card p-5 d-inline-block rounded-4">
                <i class="bi bi-exclamation-triangle display-1 text-danger opacity-25 mb-4"></i>
                <h4 class="text-white">Data tidak ditemukan</h4>
                <p class="text-purple-300">Barang dengan kode <strong><?= $kode_cari ?></strong> tidak terdaftar.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-arrow-up-circle display-1 text-purple-400 opacity-20"></i>
            <h4 class="text-purple-300 mt-3">Silakan pilih barang untuk melihat laporan</h4>
        </div>
    <?php endif; ?>
</div>

<script>
function bukaPrintBarang(kode) {
    var url = "print.php?print=print_lap_brg&kode=" + kode;
    var w = 800; var h = 600;
    var left = (screen.width/2)-(w/2); var top = (screen.height/2)-(h/2);
    window.open(url, "Cetak Barang", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
}
</script>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .custom-input { background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.2) !important; color: white !important; }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white; border: none; }
    .btn-success-glow { background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; border: none; }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .ls-1 { letter-spacing: 1px; }
    .form-select option { background-color: #2b1055; color: white; }
</style>