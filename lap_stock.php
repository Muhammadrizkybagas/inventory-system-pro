<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$kdBrg     = isset($_GET['kdBrg']) ? mysqli_real_escape_string($invconnect, $_GET['kdBrg']) : "";
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
$masuk = []; $keluar = []; $total_masuk = 0; $total_keluar = 0; $nama_barang = "";

$res_list_brg = mysqli_query($invconnect, "SELECT kode, nmBrg FROM pbbarang ORDER BY nmBrg ASC");

if (!empty($kdBrg)) {
    $_SESSION['lap_stock_kd'] = $kdBrg;
    $_SESSION['lap_stock_awal'] = $tgl_awal;
    $_SESSION['lap_stock_akhir'] = $tgl_akhir;

    $q_brg = mysqli_query($invconnect, "SELECT nmBrg FROM pbbarang WHERE kode = '$kdBrg'");
    $d_brg = mysqli_fetch_assoc($q_brg);
    $nama_barang = $d_brg['nmBrg'] ?? "Tidak Diketahui";

    $res_masuk = mysqli_query($invconnect, "SELECT n.noNota, n.tgl, n.jml, p.nama AS NP FROM pbnotabeli n LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode WHERE n.kdBrg = '$kdBrg' AND n.tgl BETWEEN '$tgl_awal' AND '$tgl_akhir'");
    while($row = mysqli_fetch_assoc($res_masuk)){ $masuk[] = $row; $total_masuk += $row['jml']; }

    $res_keluar = mysqli_query($invconnect, "SELECT j.noNota, j.tgl, j.jml, p.nama AS NP FROM pbnotajual j LEFT JOIN pbpelanggan p ON j.kdPelanggan = p.kode WHERE j.kdBrg = '$kdBrg' AND j.tgl BETWEEN '$tgl_awal' AND '$tgl_akhir'");
    while($row = mysqli_fetch_assoc($res_keluar)){ $keluar[] = $row; $total_keluar += $row['jml']; }
}
?>

<div class="container-fluid px-4 py-4">
    <div class="glass-card p-4 rounded-4 shadow-purple mb-4">
        <form method="get" action="" class="row g-3 align-items-end">
            <input type="hidden" name="modul" value="lap_stock">
            <div class="col-md-5">
                <label class="text-purple-200 small fw-bold mb-2">PILIH BARANG</label>
                <select name="kdBrg" class="form-select rounded-pill custom-input" required>
                    <option value="">-- Cari Barang --</option>
                    <?php mysqli_data_seek($res_list_brg, 0); while($brg = mysqli_fetch_assoc($res_list_brg)): ?>
                        <option value="<?= $brg['kode'] ?>" <?= ($kdBrg == $brg['kode']) ? 'selected' : '' ?>><?= $brg['kode'] ?> - <?= $brg['nmBrg'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="text-purple-200 small fw-bold mb-2">MULAI</label><input type="date" name="tgl_awal" class="form-control rounded-pill custom-input" value="<?= $tgl_awal ?>"></div>
            <div class="col-md-2"><label class="text-purple-200 small fw-bold mb-2">SAMPAI</label><input type="date" name="tgl_akhir" class="form-control rounded-pill custom-input" value="<?= $tgl_akhir ?>"></div>
            <div class="col-md-3 d-grid"><button type="submit" class="btn btn-purple rounded-pill py-2 fw-medium text-white">Tampilkan</button></div>
        </form>
    </div>

    <?php if (!empty($kdBrg)): ?>
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4"><div class="glass-card p-3 rounded-4 border-top border-4 border-info"><small class="text-purple-200">Barang</small><h4 class="text-white mb-0"><?= $nama_barang ?></h4></div></div>
        <div class="col-md-4"><div class="glass-card p-3 rounded-4 border-top border-4 border-success"><small class="text-purple-200">Total Masuk</small><h4 class="text-success mb-0">+ <?= $total_masuk ?></h4></div></div>
        <div class="col-md-4"><div class="glass-card p-3 rounded-4 border-top border-4 border-danger"><small class="text-purple-200">Total Keluar</small><h4 class="text-danger mb-0">- <?= $total_keluar ?></h4></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card glass-card border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-success bg-opacity-25 py-3 text-success fw-bold">BARANG MASUK</div>
                <div class="table-responsive p-2"><table class="table table-sm text-white-50"><thead><tr><th>Tgl</th><th>Nota</th><th>Qty</th></tr></thead><tbody>
                <?php foreach($masuk as $m): ?><tr><td><?= date('d/m/y',strtotime($m['tgl'])) ?></td><td><?= $m['noNota'] ?></td><td class="text-success fw-bold"><?= $m['jml'] ?></td></tr><?php endforeach; ?>
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card glass-card border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-danger bg-opacity-25 py-3 text-danger fw-bold">BARANG KELUAR</div>
                <div class="table-responsive p-2"><table class="table table-sm text-white-50"><thead><tr><th>Tgl</th><th>Nota</th><th>Qty</th></tr></thead><tbody>
                <?php foreach($keluar as $k): ?><tr><td><?= date('d/m/y',strtotime($k['tgl'])) ?></td><td><?= $k['noNota'] ?></td><td class="text-danger fw-bold"><?= $k['jml'] ?></td></tr><?php endforeach; ?>
                </tbody></table></div>
            </div>
        </div>
    </div>
    <div class="text-center"><button onclick="bukaWindowCetak()" class="btn btn-success-glow btn-lg px-5 rounded-pill shadow-lg"><i class="bi bi-printer me-2"></i>CETAK LAPORAN</button></div>
    <?php endif; ?>
</div>

<script>
function bukaWindowCetak() {
    var url = "print.php?print=print_stock";
    var w = 900; var h = 600;
    var left = (screen.width/2)-(w/2); var top = (screen.height/2)-(h/2);
    window.open(url, "Cetak", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
}
</script>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .custom-input { background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.2) !important; color: white !important; }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white; border: none; }
    .btn-success-glow { background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; border: none; }
    .text-purple-200 { color: #bb86fc; }
    .form-select option { background-color: #2b1055; color: white; }
</style>