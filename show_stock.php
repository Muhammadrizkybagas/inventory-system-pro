<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ambil data barang dan hitung total aset stok
$query = "SELECT kode, nmBrg, satuan, stock, hrgBeli, hrgJual, (stock * hrgBeli) as total_nilai FROM pbbarang ORDER BY nmBrg ASC";
$result = mysqli_query($invconnect, $query);
$data_stock = mysqli_fetch_all($result, MYSQLI_ASSOC);

$total_aset = 0;
foreach($data_stock as $s) {
    $total_aset += $s['total_nilai'];
}
?>

<div class="container-fluid px-4 py-5">

    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-white mb-2" style="letter-spacing: 1px;">
                <i class="bi bi-box-seam-fill me-2 text-cyan-glow"></i> Manajemen Stok
            </h1>
            <p class="text-purple-200 fs-5 mb-0">Pantau ketersediaan barang secara real-time</p>
        </div>
        <div class="col-lg-3 col-md-6 mt-4 mt-lg-0">
            <div class="glass-card p-3 rounded-4 border-start border-4 border-info">
                <small class="text-purple-200 d-block">Total Jenis Barang</small>
                <span class="fs-3 fw-bold text-white"><?= count($data_stock) ?></span> <small class="text-white-50">Item</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mt-4 mt-lg-0">
            <div class="glass-card p-3 rounded-4 border-start border-4 border-success">
                <small class="text-purple-200 d-block">Total Nilai Aset Stok</small>
                <span class="fs-4 fw-bold text-success-glow">Rp <?= number_format($total_aset, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <div class="alert glass-card border-0 rounded-4 mb-5 p-3 text-center">
        <span class="text-purple-100">
            <i class="bi bi-lightbulb-fill text-warning me-2"></i> 
            <strong>Petunjuk:</strong> Klik <strong>Kode Barang</strong> untuk mengedit detail atau harga. Warna pada kolom stok menunjukkan urgensi restok.
        </span>
    </div>

    <?php if ($data_stock): ?>
        
        <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius:24px; overflow:hidden;">
            <div class="card-header bg-gradient-purple text-white border-0 py-4 d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-list-stars me-2"></i> Inventaris Barang</h4>

                <button onclick="cetakStokSekarang()" class="btn btn-sm btn-purple-outline text-white border-white px-3 shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Stok
                </button>

                <script>
                function cetakStokSekarang() {
                    var url = "print.php?print=all_stock";
                    var w = 1000; var h = 600;
                    var left = (screen.width/2)-(w/2); var top = (screen.height/2)-(h/2);
                    window.open(url, "Cetak Stok", "width="+w+",height="+h+",top="+top+",left="+left+",scrollbars=yes");
                }
                </script>

            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatable_stock">
                        <thead class="text-white">
                            <tr>
                                <th class="text-center py-3">#</th>
                                <th class="py-3">Kode</th>
                                <th class="py-3">Nama Barang</th>
                                <th class="text-center py-3">Satuan</th>
                                <th class="text-center py-3">Stok</th>
                                <th class="text-end py-3">Harga Beli</th>
                                <th class="text-end py-3">Harga Jual</th>
                                <th class="text-center py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-white-50">
                            <?php $no = 1; foreach ($data_stock as $item): 
                                $stok = $item['stock'];
                                // Logika Warna Stok
                                $color_class = "success";
                                $status_text = "Aman";
                                if ($stok == 0) { $color_class = "danger animate-pulse"; $status_text = "Kosong"; }
                                elseif ($stok <= 5) { $color_class = "danger"; $status_text = "Kritis"; }
                                elseif ($stok <= 10) { $color_class = "warning text-dark"; $status_text = "Menipis"; }
                            ?>
                                <tr class="tr-hover">
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td>
                                        <a href="page.php?modul=edit_brg&kode=<?= $item['kode'] ?>" class="fw-bold text-success text-decoration-none">
                                            <?= htmlspecialchars($item['kode']) ?>
                                        </a>
                                    </td>
                                    <td class="text-secondary fs-6 fw-medium"><?= htmlspecialchars($item['nmBrg']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($item['satuan']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $color_class ?> px-3 py-2 rounded-pill shadow-sm fs-6">
                                            <?= $stok ?>
                                        </span>
                                    </td>
                                    <td class="text-end">Rp <?= number_format($item['hrgBeli'], 0, ',', '.') ?></td>
                                    <td class="text-end">Rp <?= number_format($item['hrgJual'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php if ($stok == 0): ?>
                                            <a href="page.php?modul=add_beli" class="btn btn-xs btn-outline-warning p-1 px-2 rounded-pill border-1" style="font-size: 0.75rem;">
                                                Restok
                                            </a>
                                        <?php else: ?>
                                            <small class="text-<?= $stok <= 10 ? 'warning' : 'success' ?> fw-bold"><?= $status_text ?></small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center py-8">
            <i class="bi bi-box-seam display-1 text-purple-400 opacity-25"></i>
            <h3 class="text-white mt-4">Gudang Kosong</h3>
            <p class="text-purple-300">Belum ada barang yang terdaftar di sistem.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Global Style Integrasi */
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .text-success-glow { color: #2ecc71; text-shadow: 0 0 10px rgba(46,204,113,0.4); }
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .tr-hover { transition: 0.3s; }
    .tr-hover:hover { background: rgba(255,255,255,0.05) !important; transform: scale(1.002); }
    
    /* Animasi Stok Habis */
    .animate-pulse { animation: pulse-red 2s infinite; }
    @keyframes pulse-red {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }

    /* DataTables Custom Styling agar klop dengan tema gelap */
    .dataTables_wrapper .dataTables_filter input {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
        border-radius: 50px;
        padding: 5px 15px;
    }
    .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length { color: #bb86fc !important; }
    .paginate_button.current { background: #6a11cb !important; border: none !important; border-radius: 50px !important; }
</style>

<script>
$(document).ready(function() {
    $('#datatable_stock').DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari barang...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ barang",
            paginate: {
                previous: "<",
                next: ">"
            }
        },
        columnDefs: [
            { targets: [0, 7], orderable: false }
        ]
    });
});
</script>