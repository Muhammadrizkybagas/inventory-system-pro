<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$noNota = "";
$data_beli = null;
$total_barang = $total_potongan = $total_akhir = 0;

// 1. Ambil Ringkasan Semua Nota untuk Tabel Utama
// Kita hilangkan referensi ke n.id
$query_ringkasan = "SELECT n.noNota, n.tgl, p.nama as NP, SUM(n.jml) as total_qty, 
                    SUM((b.hrgBeli * n.jml) - n.potongan) as total_bayar
                    FROM pbnotabeli n
                    LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode
                    LEFT JOIN pbbarang b ON n.kdBrg = b.kode
                    GROUP BY n.noNota ORDER BY n.tgl DESC";
$res_ringkasan = mysqli_query($invconnect, $query_ringkasan);
$ringkasan_nota = mysqli_fetch_all($res_ringkasan, MYSQLI_ASSOC);

// 2. Proses Pencarian Detail Nota
if (isset($_GET['noNota']) && !empty(trim($_GET['noNota']))) {
    $noNota = mysqli_real_escape_string($invconnect, $_GET['noNota']);
    $_SESSION['noNota'] = $noNota;

    // Perbaikan: Hapus n.id dari query di bawah ini
    $query = "SELECT n.noNota AS NN, n.tgl AS TGL, n.jml AS JML, n.potongan AS PTG, n.ket AS KET,
                b.nmBrg AS NB, b.hrgBeli AS HB, p.nama AS NP
              FROM pbnotabeli n
              LEFT JOIN pbbarang b ON n.kdBrg = b.kode
              LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode
              WHERE n.noNota = '$noNota'";

    $result = mysqli_query($invconnect, $query);
    $data_beli = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if ($data_beli) {
        foreach ($data_beli as $r) {
            $total_barang += $r['JML'];
            $total_potongan += $r['PTG'];
            $total_akhir += ($r['HB'] * $r['JML']) - $r['PTG'];
        }
    }
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold text-white mb-2">Riwayat Pembelian</h1>
            <p class="text-purple-200 fs-5 mb-0">Kelola nota masuk dan stok dari supplier</p>
        </div>
        <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
            <a href="page.php?modul=add_beli" class="btn btn-purple btn-lg px-4 py-2 shadow-lg fw-medium" style="border-radius: 50px; color: #fff;">
                <i class="bi bi-cart-plus-fill me-2"></i> Tambah Pembelian Baru
            </a>
        </div>
    </div>

    <div class="glass-card p-4 rounded-4 shadow-purple mb-5">
        <form class="row g-3 align-items-center" method="get">
            <input type="hidden" name="modul" value="show_beli">
            <div class="col-md-6">
                <input type="text" name="noNota" class="form-control form-control-lg rounded-pill" placeholder="Cari Spesifik No. Nota..." value="<?= htmlspecialchars($noNota) ?>" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); color:white;">
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-purple-glow btn-lg rounded-pill h-100"><i class="bi bi-search"></i> Cari</button>
            </div>
            <?php if($noNota != ""): ?>
            <div class="col-md-2 d-grid">
                <a href="page.php?modul=show_beli" class="btn btn-outline-light btn-lg rounded-pill h-100">Kembali</a>
            </div>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($noNota == ""): ?>
    <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius:10px; overflow:hidden;">
        <div class="card-header bg-gradient-purple text-white py-4">
            <h4 class="mb-0"><i class="bi bi-journal-text me-3"></i>Daftar Semua Nota Pembelian</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 datatable">
                    <thead class="text-white">
                        <tr>
                            <th class="text-center py-3">No. Nota</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Pemasok</th>
                            <th class="text-center py-3">Total Barang</th>
                            <th class="text-end py-3">Total Bayar</th>
                            <th class="text-center py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-white-50">
                        <?php foreach ($ringkasan_nota as $rn): ?>
                        <tr>
                            <td class="text-center fw-bold text-cyan-glow"><?= $rn['noNota'] ?></td>
                            <td><?= date('d/m/Y', strtotime($rn['tgl'])) ?></td>
                            <td class="text-purple fw-bold"><?= htmlspecialchars($rn['NP'] ?? 'Pemasok Tidak Ada') ?></td>
                            <td class="text-center"><?= $rn['total_qty'] ?></td>
                            <td class="text-end text-success fw-bold">Rp <?= number_format($rn['total_bayar'],0,',','.') ?></td>
                            <td class="text-center">
                                <a href="page.php?modul=show_beli&noNota=<?= $rn['noNota'] ?>" class="btn btn-sm btn-info rounded-pill px-3 me-2">Detail</a>
                                <a href="page.php?modul=delete_beli&noNota=<?= $rn['noNota'] ?>" 
                                   class="btn btn-sm btn-danger rounded-pill px-3" 
                                   onclick="return confirm('PERINGATAN: Menghapus nota ini akan mengurangi stok barang secara otomatis. Lanjutkan?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>


    <?php if ($data_beli !== null && count($data_beli) > 0): ?>
        <div id="notaCetak">
            <div class="glass-card p-4 rounded-4 shadow-purple mb-4 border-print">
                <div class="row text-white align-items-center">
                    <div class="col-md-7">
                        <h4 class="mb-3 text-cyan-glow"><i class="bi bi-receipt me-2"></i>DETAIL NOTA PEMBELIAN</h4>
                        <div class="row fs-5">
                            <div class="col-4 text-purple-200">No. Nota</div>
                            <div class="col-8">: <strong><?= htmlspecialchars($noNota) ?></strong></div>
                            <div class="col-4 text-purple-200">Tanggal</div>
                            <div class="col-8">: <?= date('d F Y', strtotime($data_beli[0]['TGL'])) ?></div>
                            <div class="col-4 text-purple-200">Pemasok</div>
                            <div class="col-8">: <span class="badge bg-purple px-3"><?= htmlspecialchars($data_beli[0]['NP'] ?? 'N/A') ?></span></div>
                        </div>
                    </div>

                    <div class="col-md-5 text-md-end d-print-none mt-3 mt-md-0">

                    <button onclick="bukaCetakBeli('<?= $noNota ?>')" class="btn btn-success-glow btn-lg px-4 me-2">
                        <i class="bi bi-printer-fill me-2"></i>Cetak Nota Pembelian
                    </button>

                    <script>
                    function bukaCetakBeli(noNota) {
                        var url = "print_beli.php?noNota=" + noNota;
                        var w = 800; 
                        var h = 600;
                        var left = (screen.width/2)-(w/2);
                        var top = (screen.height/2)-(h/2);
                        window.open(url, "Cetak Nota Beli", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
                    }
                    </script>

                        <a href="page.php?modul=delete_beli&noNota=<?= urlencode($noNota) ?>" class="btn btn-outline-danger btn-lg px-4" onclick="return confirm('Hapus seluruh transaksi dalam nota ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                    
                </div>
            </div>

            <div class="row g-3">
                <?php 
                $grand_total = 0;
                foreach ($data_beli as $r): 
                    $subtotal = ($r['HB'] * $r['JML']) - $r['PTG'];
                    $grand_total += $subtotal;
                ?>
                <div class="col-12">
                    <div class="glass-card p-3 rounded-3 border-start border-cyan-glow border-5 shadow-sm item-nota">
                        <div class="row align-items-center text-white">
                            <div class="col-md-5">
                                <small class="text-purple-200 d-block">Nama Barang</small>
                                <span class="fs-4 fw-bold text-cyan-glow" style="text-shadow: 0 0 10px rgba(0,230,195,0.3);">
                                    <?= htmlspecialchars($r['NB']) ?>
                                </span>
                            </div>
                            <div class="col-md-2 text-center border-start border-purple-200 border-opacity-25">
                                <small class="text-purple-200 d-block">Harga Satuan</small>
                                <span class="fw-medium text-white-50">Rp <?= number_format($r['HB'], 0, ',', '.') ?></span>
                            </div>
                            <div class="col-md-1 text-center border-start border-purple-200 border-opacity-25">
                                <small class="text-purple-200 d-block">Qty</small>
                                <span class="fs-5 fw-bold"><?= $r['JML'] ?></span>
                            </div>
                            <div class="col-md-2 text-center border-start border-purple-200 border-opacity-25">
                                <small class="text-purple-200 d-block">Potongan</small>
                                <span class="text-warning small">-Rp <?= number_format($r['PTG'], 0, ',', '.') ?></span>
                            </div>
                            <div class="col-md-2 text-end border-start border-purple-200 border-opacity-25">
                                <small class="text-purple-200 d-block">Subtotal</small>
                                <span class="fs-5 fw-bold text-success">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 text-end">
                <div class="d-inline-block glass-card p-4 rounded-4 shadow-purple border border-success border-2 total-box">
                    <h5 class="text-purple-200 mb-2">TOTAL YANG HARUS DIBAYAR</h5>
                    <h1 class="display-4 fw-bold text-success mb-0" style="letter-spacing: 2px;">
                        Rp <?= number_format($grand_total, 0, ',', '.') ?>
                    </h1>
                </div>
            </div>
        </div>
    <?php endif; ?>

<style>

    input::placeholder{
        color: #fff;
        opacity: 1;
    }

    .text-cyan-glow { color: #00e6c3; }
    .border-cyan-glow { border-color: #00e6c3 !important; }
    .bg-purple { background: #6a2bb8; }
    
    .item-nota {
        background: rgba(255, 255, 255, 0.05);
        transition: all 0.3s;
    }
    
    .item-nota:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(10px);
    }

    .total-box {
        min-width: 400px;
        background: rgba(40, 167, 69, 0.1);
    }

    /* Pengaturan Cetak (Print) */
    @media print {
        body * { visibility: hidden; background: none !important; color: black !important; }
        #notaCetak, #notaCetak * { visibility: visible; }
        #notaCetak { position: absolute; left: 0; top: 0; width: 100%; }
        .d-print-none { display: none !important; }
        .glass-card { border: 1px solid #ccc !important; box-shadow: none !important; }
        .text-cyan-glow, .text-success { color: black !important; text-shadow: none !important; }
        .total-box { border: 2px solid black !important; }
    }
</style>

<script>
function cetakNota() {
    window.print();
}
</script>
</div>