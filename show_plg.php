<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ambil semua data pelanggan
$query = "SELECT id, kode, nama, alamat, telp, kota, tgl_masuk FROM pbpelanggan ORDER BY nama ASC";
$result = mysqli_query($invconnect, $query);
$data_pelanggan = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Pengaman fungsi tanggal (mencegah Fatal Error jika helper belum ter-load)
$use_custom_date = function_exists('tanggal_indonesia1');
?>

<div class="container-fluid px-4 py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-8 text-center text-lg-start">
            <h1 class="display-5 fw-bold text-white mb-2" style="letter-spacing: 1px;">
                <i class="bi bi-person-badge text-cyan-glow me-2"></i>Daftar Pelanggan
            </h1>
            <p class="text-purple-200 fs-5 mb-0">Kelola database pelanggan setia Toko Zain</p>
        </div>
        <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">
            <a href="page.php?modul=add_plg" class="btn btn-purple btn-lg px-4 py-3 shadow-lg fw-bold rounded-pill text-white transition-hover">
                <i class="bi bi-person-plus-fill me-2"></i>Tambah Pelanggan Baru
            </a>
        </div>
    </div>

    <?php if ($data_pelanggan): ?>
        <div class="card glass-card border-0 shadow-purple-lg mb-5 overflow-hidden" style="border-radius: 24px;">
            <div class="card-header bg-gradient-purple text-white border-0 py-4">
                <h4 class="mb-0"><i class="bi bi-people-fill me-3"></i>Data Pelanggan Terdaftar</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-white" id="datatable_plg">
                        <thead class="text-white bg-dark bg-opacity-25">
                            <tr>
                                <th class="text-center py-3">#</th>
                                <th>Kode</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat</th>
                                <th class="text-center">Telepon</th>
                                <th class="text-center">Kota</th>
                                <th class="text-center">Tgl Daftar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-white-50">
                            <?php $no = 1; foreach ($data_pelanggan as $plg): ?>
                                <tr class="tr-hover border-bottom border-white border-opacity-5">
                                    <td class="text-center fw-bold"><?= $no++; ?></td>
                                    <td class="fw-bold text-black"><?= htmlspecialchars($plg['kode']) ?></td>
                                    <td class="text-secondary fw-bold"><?= htmlspecialchars($plg['nama']) ?></td>
                                    <td class="small"><?= htmlspecialchars($plg['alamat'] ?: '-') ?></td>
                                    <td class="text-center">
                                        <i class="bi bi-telephone text-purple-200 small me-1"></i>
                                        <?= htmlspecialchars($plg['telp'] ?: '-') ?>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($plg['kota'] ?: '-') ?></td>
                                    <td class="text-center">
                                        <?php 
                                            if ($use_custom_date && $plg['tgl_masuk']) {
                                                echo tanggal_indonesia1($plg['tgl_masuk']);
                                            } else {
                                                echo $plg['tgl_masuk'] ? date('d/m/Y', strtotime($plg['tgl_masuk'])) : '-';
                                            }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group gap-2">
                                            <a href="page.php?modul=edit_plg&id=<?= $plg['id'] ?>" class="btn btn-sm btn-outline-info rounded-pill px-3 transition-hover">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="page.php?modul=delete_plg&id=<?= $plg['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill px-3 transition-hover"
                                               onclick="return confirm('Hapus pelanggan <?= addslashes(htmlspecialchars($plg['nama'])) ?>?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="glass-card p-4 rounded-4 border-0 shadow-purple text-center">
            <h5 class="text-white mb-0">
                <i class="bi bi-person-heart me-2 text-danger"></i>
                <strong>Total Pelanggan Aktif:</strong>
                <span class="text-cyan-glow fs-4 fw-bold"> <?= count($data_pelanggan); ?></span> orang
            </h5>
        </div>

    <?php else: ?>
        <div class="glass-card p-5 text-center rounded-4 border-0">
            <i class="bi bi-person-x display-1 text-purple-400 opacity-25"></i>
            <h3 class="text-white mt-4">Database Kosong</h3>
            <p class="text-purple-300">Belum ada pelanggan yang terdaftar. Mulai tambahkan untuk membangun riwayat transaksi.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .transition-hover { transition: 0.3s; }
    .transition-hover:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .tr-hover:hover { background: rgba(255,255,255,0.03) !important; }
    .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
</style>

<script>
$(document).ready(function() {
    // Sinkronkan ID dengan inisialisasi JS
    $('#datatable_plg').DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            search: "_INPUT_",
            searchPlaceholder: "Cari pelanggan..."
        },
        columnDefs: [{ targets: [0, 7], orderable: false }],
        order: [[2, "asc"]]
    });
});
</script>