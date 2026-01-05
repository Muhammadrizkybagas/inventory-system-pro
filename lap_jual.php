<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// 1. Ambil data pelanggan untuk filter dropdown
$res_plg = mysqli_query($invconnect, "SELECT kode, nama FROM pbpelanggan ORDER BY nama ASC");

// 2. Inisialisasi variabel filter
$kd_pelanggan = isset($_GET['kd_pelanggan']) ? mysqli_real_escape_string($invconnect, $_GET['kd_pelanggan']) : "";
$tgl_awal      = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir     = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
$data_laporan  = null;
$total_akhir   = 0;
$nama_pelanggan = "";

// 3. Proses Query Laporan jika filter aktif
if (!empty($kd_pelanggan)) {
    // Simpan ke session untuk print pop-up
    $_SESSION['lap_jual_kd'] = $kd_pelanggan;
    $_SESSION['lap_jual_awal'] = $tgl_awal;
    $_SESSION['lap_jual_akhir'] = $tgl_akhir;

    $q_lap = "SELECT j.noNota AS NN, j.tgl AS TGL, j.jml AS JML, j.potongan AS PTG, j.ket AS KET, 
                     b.nmBrg AS NB, b.hrgJual AS HJ, p.nama AS NP
              FROM pbnotajual j
              LEFT JOIN pbbarang b ON j.kdBrg = b.kode
              LEFT JOIN pbpelanggan p ON j.kdPelanggan = p.kode
              WHERE j.kdPelanggan = '$kd_pelanggan' AND j.tgl BETWEEN '$tgl_awal' AND '$tgl_akhir'
              ORDER BY j.tgl ASC, j.noNota ASC";

    $result_lap = mysqli_query($invconnect, $q_lap);
    $data_laporan = mysqli_fetch_all($result_lap, MYSQLI_ASSOC);

    // Ambil nama pelanggan untuk display dashboard
    if($data_laporan) {
        $nama_pelanggan = $data_laporan[0]['NP'];
    } else {
        // Jika data kosong, ambil nama dari tabel pbpelanggan
        $q_p = mysqli_query($invconnect, "SELECT nama FROM pbpelanggan WHERE kode='$kd_pelanggan'");
        $d_p = mysqli_fetch_assoc($q_p);
        $nama_pelanggan = $d_p['nama'] ?? "Pelanggan";
    }
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row mb-5">
        <div class="col-lg-12 text-center text-lg-start">
            <h1 class="display-5 fw-bold text-white mb-2">
                <i class="bi bi-graph-up-arrow me-3 text-cyan-glow"></i>Laporan Penjualan
            </h1>
            <p class="text-purple-200 fs-5">Pantau omzet dan riwayat belanja per pelanggan dengan mudah.</p>
        </div>
    </div>

    <div class="glass-card p-4 rounded-4 shadow-purple mb-5">
        <form method="get" action="" class="row g-3 align-items-end">
            <input type="hidden" name="modul" value="lap_jual">
            <div class="col-md-4">
                <label class="text-purple-200 small fw-bold mb-2">PILIH PELANGGAN</label>
                <select name="kd_pelanggan" class="form-select rounded-pill custom-input" required>
                    <option value="">-- Cari Pelanggan --</option>
                    <?php while ($p = mysqli_fetch_assoc($res_plg)): ?>
                        <option class="text-dark" value="<?= $p['kode']; ?>" <?= ($kd_pelanggan == $p['kode']) ? 'selected' : ''; ?>>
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
                <div class="glass-card p-4 rounded-4 border-start border-4 border-info h-100 shadow-sm">
                    <small class="text-purple-200 d-block mb-1 text-uppercase ls-1">Nama Pelanggan:</small>
                    <h2 class="text-white fw-bold mb-0"><?= htmlspecialchars($nama_pelanggan) ?></h2>
                    <small class="text-white-50">Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> — <?= date('d/m/Y', strtotime($tgl_akhir)) ?></small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 rounded-4 border-start border-4 border-success h-100 text-end shadow-sm">
                    <small class="text-purple-200 d-block mb-1 text-uppercase ls-1">Total Omzet Penjualan:</small>
                    <?php 
                        foreach($data_laporan as $dl) { $total_akhir += ($dl['HJ'] * $dl['JML']) - $dl['PTG']; }
                    ?>
                    <h1 class="text-success-glow fw-bold mb-0">Rp <?= number_format($total_akhir, 0, ',', '.') ?></h1>
                </div>
            </div>
        </div>

        <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius:24px; overflow:hidden;">
            <div class="card-header bg-gradient-purple text-white py-4 d-flex justify-content-between align-items-center border-0">
                <h4 class="mb-0"><i class="bi bi-table me-3"></i>Data Transaksi Penjualan</h4>
                <button onclick="bukaPrintJual()" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm">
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
                                <th class="py-3 text-end">Harga Jual</th>
                                <th class="py-3 text-center">Qty</th>
                                <th class="py-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="text-dark-50">
                            <?php $no=1; foreach ($data_laporan as $r): 
                                $sub = ($r['HJ'] * $r['JML']) - $r['PTG'];
                            ?>
                                <tr class="tr-hover">
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-dark fw-bold"><?= $r['NN'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($r['TGL'])) ?></td>
                                    <td><?= htmlspecialchars($r['NB']) ?></td>
                                    <td class="text-end">Rp <?= number_format($r['HJ']) ?></td>
                                    <td class="text-center"><?= $r['JML'] ?></td>
                                    <td class="text-end text-dark fw-bold">Rp <?= number_format($sub) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($kd_pelanggan != ""): ?>
        <div class="text-center py-5">
            <div class="glass-card p-5 d-inline-block rounded-4">
                <i class="bi bi-search display-1 text-danger opacity-25 mb-4"></i>
                <h4 class="text-white">Tidak Ada Transaksi</h4>
                <p class="text-purple-300">Pelanggan ini tidak memiliki riwayat belanja pada periode tersebut.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function bukaPrintJual() {
    var url = "print.php?print=print_lap_jual";
    var w = 1000; var h = 700;
    var left = (screen.width/2)-(w/2); var top = (screen.height/2)-(h/2);
    window.open(url, "Cetak Laporan Penjualan", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
}
</script>

<style>
    .ls-1 { letter-spacing: 1px; }
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .custom-input { background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.2) !important; color: white !important; }
    .custom-input:focus { border-color: #00e6c3 !important; box-shadow: 0 0 10px rgba(0,230,195,0.3); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white; border: none; transition: 0.3s; }
    .btn-cyan-glow:hover { transform: scale(1.02); box-shadow: 0 0 20px rgba(0,230,195,0.5); }
    .text-success-glow { color: #2ecc71; text-shadow: 0 0 10px rgba(46,204,113,0.4); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .tr-hover:hover { background: rgba(255,255,255,0.05) !important; }
</style>