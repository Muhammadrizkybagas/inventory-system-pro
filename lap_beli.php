<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// 1. Ambil data pemasok untuk filter
$res_pms = mysqli_query($invconnect, "SELECT kode, nama FROM pbpemasok ORDER BY nama ASC");

// 2. Inisialisasi variabel filter
$kd_pemasok = isset($_GET['kd_pemasok']) ? mysqli_real_escape_string($invconnect, $_GET['kd_pemasok']) : "";
$tgl_awal   = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir  = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
$data_laporan = null;
$total_akhir = 0;
$nama_pemasok = "";

// 3. Proses Query Laporan jika filter aktif
if (!empty($kd_pemasok)) {
    // Simpan ke session untuk print pop-up
    $_SESSION['lap_beli_kd'] = $kd_pemasok;
    $_SESSION['lap_beli_awal'] = $tgl_awal;
    $_SESSION['lap_beli_akhir'] = $tgl_akhir;

    $q_lap = "SELECT n.noNota AS NN, n.tgl AS TGL, n.jml AS JML, n.potongan AS PTG, n.ket AS KET, 
                     b.nmBrg AS NB, b.hrgBeli AS HB, p.nama AS NP
              FROM pbnotabeli n
              LEFT JOIN pbbarang b ON n.kdBrg = b.kode
              LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode
              WHERE n.kdPemasok = '$kd_pemasok' AND n.tgl BETWEEN '$tgl_awal' AND '$tgl_akhir'
              ORDER BY n.tgl ASC, n.noNota ASC";

    $result_lap = mysqli_query($invconnect, $q_lap);
    $data_laporan = mysqli_fetch_all($result_lap, MYSQLI_ASSOC);

    // Ambil nama pemasok untuk display
    if($data_laporan) $nama_pemasok = $data_laporan[0]['NP'];
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row mb-5">
        <div class="col-lg-12">
            <h1 class="display-5 fw-bold text-white mb-2">
                <i class="bi bi-file-earmark-bar-graph me-3 text-cyan-glow"></i>Laporan Pembelian
            </h1>
            <p class="text-purple-200 fs-5">Analisa pengeluaran dan riwayat barang masuk per pemasok.</p>
        </div>
    </div>

    <div class="glass-card p-4 rounded-4 shadow-purple mb-5">
        <form method="get" action="" class="row g-3 align-items-end">
            <input type="hidden" name="modul" value="lap_beli">
            <div class="col-md-4">
                <label class="text-purple-200 small fw-bold mb-2">PILIH PEMASOK</label>
                <select name="kd_pemasok" class="form-select rounded-pill custom-input" required>
                    <option value="">-- Pilih Pemasok --</option>
                    <?php while ($p = mysqli_fetch_assoc($res_pms)): ?>
                        <option class="text-dark" value="<?= $p['kode']; ?>" <?= ($kd_pemasok == $p['kode']) ? 'selected' : ''; ?>>
                            <?= $p['kode'] . " - " . $p['nama']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="text-purple-200 small fw-bold mb-2">DARI TANGGAL</label>
                <input type="date" name="tgl_awal" class="form-control rounded-pill custom-input" value="<?= $tgl_awal; ?>" required>
            </div>
            <div class="col-md-3">
                <label class="text-purple-200 small fw-bold mb-2">SAMPAI TANGGAL</label>
                <input type="date" name="tgl_akhir" class="form-control rounded-pill custom-input" value="<?= $tgl_akhir; ?>" required>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-purple rounded-pill py-2 fw-medium text-white">
                    <i class="bi bi-funnel-fill me-2 text-white"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>

    <?php if ($data_laporan !== null && count($data_laporan) > 0): ?>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4 rounded-4 border-start border-4 border-info h-100">
                    <small class="text-purple-200 d-block mb-1">Nama Pemasok:</small>
                    <h3 class="text-white fw-bold mb-0"><?= htmlspecialchars($nama_pemasok) ?></h3>
                    <small class="text-white-50"><?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?></small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 rounded-4 border-start border-4 border-success h-100 text-end">
                    <small class="text-purple-200 d-block mb-1">Total Pengeluaran:</small>
                    <?php 
                        foreach($data_laporan as $dl) { $total_akhir += ($dl['HB'] * $dl['JML']) - $dl['PTG']; }
                    ?>
                    <h1 class="text-success-glow fw-bold mb-0">Rp <?= number_format($total_akhir, 0, ',', '.') ?></h1>
                </div>
            </div>
        </div>

        <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius:24px; overflow:hidden;">
            <div class="card-header bg-gradient-purple text-white py-4 d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-table me-3"></i>Rincian Transaksi</h4>
                <button onclick="bukaPrintBeli()" class="btn btn-sm btn-light rounded-pill px-4 fw-bold">
                    <i class="bi bi-printer me-2"></i>CETAK
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-white">
                        <thead class="bg-dark bg-opacity-50">
                            <tr>
                                <th class="py-3 text-center">#</th>
                                <th class="py-3">No. Nota</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3">Barang</th>
                                <th class="py-3 text-end">Harga Beli</th>
                                <th class="py-3 text-center">Qty</th>
                                <th class="py-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="text-dark-50">
                            <?php $no=1; foreach ($data_laporan as $r): 
                                $sub = ($r['HB'] * $r['JML']) - $r['PTG'];
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-dark fw-bold"><?= $r['NN'] ?></td>
                                    <td><?= date('d/m/y', strtotime($r['TGL'])) ?></td>
                                    <td><?= htmlspecialchars($r['NB']) ?></td>
                                    <td class="text-end">Rp <?= number_format($r['HB']) ?></td>
                                    <td class="text-center"><?= $r['JML'] ?></td>
                                    <td class="text-end text-dark">Rp <?= number_format($sub) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($kd_pemasok != ""): ?>
        <div class="text-center py-5">
            <div class="glass-card p-5 d-inline-block rounded-4">
                <i class="bi bi-search display-1 text-danger opacity-25 mb-4"></i>
                <h4 class="text-white">Tidak Ada Transaksi</h4>
                <p class="text-purple-300">Pemasok ini tidak memiliki riwayat pembelian pada periode tersebut.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function bukaPrintBeli() {
    var url = "print.php?print=print_lap_beli";
    var w = 1000; var h = 600;
    var left = (screen.width/2)-(w/2); var top = (screen.height/2)-(h/2);
    window.open(url, "Cetak Laporan Pembelian", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
}
</script>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .custom-input { background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.2) !important; color: white !important; }
    .custom-input:focus { border-color: #00e6c3 !important; box-shadow: 0 0 10px rgba(0,230,195,0.3); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white; border: none; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: scale(1.05); box-shadow: 0 0 20px rgba(0,230,195,0.5); }
    .text-success-glow { color: #2ecc71; text-shadow: 0 0 10px rgba(46,204,113,0.4); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>