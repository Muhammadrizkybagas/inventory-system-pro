<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ambil semua data barang
$query = "SELECT kode, nmBrg, satuan, hrgBeli, hrgJual, stock FROM pbbarang ORDER BY nmBrg ASC";
$result = mysqli_query($invconnect, $query);
$data_barang = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="container-fluid px-4 py-3">

    <!-- Header: Judul + Tombol Tambah -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-white mb-50 mb-2" style="letter-spacing: 1px;">
                Daftar Barang
            </h1>
            <p class="text-purple-200 fs-5 mb-0">Kelola semua item inventory dengan mudah</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            <a href="page.php?modul=add_brg" 
               class="btn btn-purple btn-lg px-4 py-2 shadow-lg fw-medium"
               style="border-radius: 50px; color:white;">
                <i class="bi bi-plus-circle-fill me-2"></i>
                Tambah Barang Baru
            </a>
        </div>
    </div>

    <?php if ($data_barang): ?>
        
        <!-- Card Tabel Utama -->
        <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius: 15px; overflow: hidden;">
            <div class="card-header bg-gradient-purple text-white border-0 py-4">
                <h4 class="mb-0 text-center text-lg-start">
                    <i class="bi bi-grid-3x3-gap-fill me-3"></i>
                    Tabel Data Barang
                </h4>
            </div>
            <div class="card-body p-0 pt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatable_id">
                        <thead class="text-white" style="background: linear-gradient(135deg, #6a2bb8, #9c86fc);">
                            <tr>
                                <th class="text-center px-4 py-3" width="70">#</th>
                                <th class="px-4 py-3">Kode Barang</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3 text-center">Satuan</th>
                                <th class="px-4 py-3 text-end">Harga Beli</th>
                                <th class="px-4 py- text-end">Harga Jual</th>
                                <th class="px-4 py-3 text-center">Stok</th>
                                <th class="px-4 py-3 text-center" width="140">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="fw-medium">
                            <?php $no = 1; foreach ($data_barang as $brg): 
                                $stok = $brg['stock'];
                                $rowClass = $stok <= 5 ? 'table-danger-subtle' : '';
                            ?>
                                <tr class="<?= $rowClass ?> text-white-50" style="transition: all 0.4s;">
                                    <td class="text-center fw-bold"><?= $no++; ?></td>
                                    <td class="fw-bold text-purple-100"><?= htmlspecialchars($brg['kode']) ?></td>
                                    <td class="fs-5"><?= htmlspecialchars($brg['nmBrg']) ?></td>
                                    <td class="text-center text-purple-200"><?= htmlspecialchars($brg['satuan']) ?></td>
                                    <td class="text-end text-purple-100">Rp <?= number_format($brg['hrgBeli'], 0, ',', '.') ?></td>
                                    <td class="text-end text-purple-100">Rp <?= number_format($brg['hrgJual'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php if ($stok > 10): ?>
                                            <span class="badge bg-success-subtle text-success px-4 py-2 fs-6 fw-bold"> <?= $stok ?> </span>
                                        <?php elseif ($stok > 5): ?>
                                            <span class="badge bg-warning-subtle text-warning px-4 py-2 fs-6 fw-bold"> <?= $stok ?> </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white px-4 py-2 fs-6 fw-bold animate-pulse"> <?= $stok ?> </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="page.php?modul=edit_brg&kode=<?= $brg['kode'] ?>" 
                                           class="btn btn-purple-outline btn-sm px-2 py-1 me-2" title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>

                                        <a href="page.php?modul=delete_brg&kode=<?= $brg['kode'] ?>" 
                                           class="btn btn-danger btn-sm px-2 py-1" 
                                           onclick="return confirm('Yakin hapus <?= addslashes(htmlspecialchars($brg['nmBrg'])) ?>?')">
                                            <i class="bi bi-trash fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card Keterangan Stok -->
        <div class="glass-card p-5 rounded-4 shadow-purple">
            <h5 class="text-white mb-4 text-center"><i class="bi bi-exclamation-triangle-fill me-2"></i> Keterangan Status Stok</h5>
            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <span class="badge bg-success-subtle text-success px-4 py-3 rounded-pill fw-bold fs-4">10+</span>
                    <p class="text-purple-200 mt-2 mb-0">Stok Aman</p>
                </div>
                <div class="col-md-3 col-6">
                    <span class="badge bg-warning-subtle text-warning px-4 py-3 rounded-pill fw-bold fs-4">6–10</span>
                    <p class="text-purple-200 mt-2 mb-0">Perlu Restok</p>
                </div>
                <div class="col-md-3 col-6">
                    <span class="badge bg-danger-subtle text-danger px-4 py-3 rounded-pill fw-bold fs-4">1–5</span>
                    <p class="text-purple-200 mt-2 mb-0">Stok Kritis</p>
                </div>
                <div class="col-md-3 col-6">
                    <span class="badge bg-danger text-white px-4 py-3 rounded-pill fw-bold fs-4 animate-pulse">0</span>
                    <p class="text-danger mt-2 mb-0"><strong>HABIS!</strong></p>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center py-8">
            <i class="bi bi-box-seam display-1 text-purple-400 opacity-25 mb-4"></i>
            <h3 class="text-white-50">Belum Ada Data Barang</h3>
            <p class="text-purple-300 fs-5">Klik tombol di atas untuk menambahkan barang pertama</p>
        </div>
    <?php endif; ?>
</div>

<!-- CSS KHUSUS HALAMAN (tambahkan di <style> di page.php atau file terpisah) -->
<style>
    :root {
        --purple-glow: #bb86fc;
        --cyan-glow: #00e6c3;
    }

    .text-purple-100 { color: #e0d4ff; }
    .text-purple-200 { color: #bb86fc; }
    .text-purple-300 { color: #9c86fc; }

    .glass-card {
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .bg-gradient-purple {
        background: linear-gradient(135deg, #7e57c2, #4a148c);
    }

    .btn-cyan-glow {
        background: linear-gradient(135deg, #00e6c3, #00b894);
        color: white;
        transition: all 0.4s;
        box-shadow: 0 10px 30px rgba(0, 230, 195, 0.4);
    }
    .btn-cyan-glow:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 230, 195, 0.6);
        color: white;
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
        transform: translateY(-2px);
    }

    .shadow-purple { box-shadow: 0 15px 35px rgba(187, 134, 252, 0.3); }
    .shadow-purple-lg { box-shadow: 0 20px 50px rgba(122, 87, 194, 0.5); }

    .table tr:hover {
        background: rgba(187, 134, 252, 0.15) !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .dataTables_wrapper .dataTables_filter input {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(187,134,252,0.4);
        color: white;
        border-radius: 5px;
        padding: 10px 16px;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(187,134,252,0.3);
    }

    .animate-pulse {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
</style>

<!-- DataTables Init -->
<script>
$(document).ready(function() {
    $('#datatable_id').DataTable({
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100, "All"],
        order: [[2, "asc"]],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        columnDefs: [{ targets: [0,6,7], orderable: false }],
        responsive: true
    });
});
</script>