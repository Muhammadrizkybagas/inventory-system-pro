<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ambil semua data pemasok
$query = "SELECT id, kode, nama, alamat, telp, kota, tgl_masuk FROM pbpemasok ORDER BY nama ASC";
$result = mysqli_query($invconnect, $query);
$data_pemasok = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Cek apakah fungsi format tanggal ada, jika tidak pakai format standar
$use_custom_date = function_exists('tanggal_indonesia1');
?>

<div class="container-fluid px-4 py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-white mb-2" style="letter-spacing: 1px;">
                <i class="bi bi-building text-cyan-glow me-2"></i> Daftar Pemasok
            </h1>
            <p class="text-purple-200 fs-5 mb-0">Kelola database supplier dan rekanan bisnis Anda</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            <a href="page.php?modul=add_pms" class="btn btn-purple btn-lg px-4 py-2 shadow-lg fw-medium rounded-pill text-white">
                <i class="bi bi-plus-circle me-2"></i> Tambah Pemasok Baru
            </a>
        </div>
    </div>

    <?php if ($data_pemasok): ?>
        <div class="card glass-card border-0 shadow-purple-lg mb-5" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header bg-gradient-purple text-white border-0 py-4">
                <h4 class="mb-0"><i class="bi bi-table me-2"></i> Data Pemasok Terdaftar</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatable_pms">
                        <thead>
                            <tr class="text-white border-bottom border-white border-opacity-10">
                                <th class="text-center py-3">#</th>
                                <th>Kode</th>
                                <th>Nama Pemasok</th>
                                <th>Alamat</th>
                                <th class="text-center">Telepon</th>
                                <th class="text-center">Kota</th>
                                <th class="text-center">Tgl Masuk</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-white-50">
                            <?php $no = 1; foreach ($data_pemasok as $pms): ?>
                                <tr class="tr-hover">
                                    <td class="text-center fw-bold"><?= $no++; ?></td>
                                    <td class="fw-bold text-cyan-glow"><?= htmlspecialchars($pms['kode']) ?></td>
                                    <td class="text-secondary fw-bold"><?= htmlspecialchars($pms['nama']) ?></td>
                                    <td><?= htmlspecialchars($pms['alamat'] ?: '-') ?></td>
                                    <td class="text-center"><?= htmlspecialchars($pms['telp'] ?: '-') ?></td>
                                    <td class="text-center"><?= htmlspecialchars($pms['kota'] ?: '-') ?></td>
                                    <td class="text-center">
                                        <?php 
                                            // Perbaikan Error: Cek fungsi dulu sebelum panggil
                                            if ($use_custom_date && $pms['tgl_masuk']) {
                                                echo tanggal_indonesia1($pms['tgl_masuk']);
                                            } else {
                                                echo $pms['tgl_masuk'] ? date('d/m/Y', strtotime($pms['tgl_masuk'])) : '-';
                                            }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group gap-2">
                                            <a href="page.php?modul=edit_pms&id=<?= $pms['id'] ?>" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="page.php?modul=delete_pms&id=<?= $pms['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                               onclick="return confirm('Hapus pemasok <?= addslashes(htmlspecialchars($pms['nama'])) ?>?')">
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
    <?php else: ?>
        <div class="glass-card p-5 text-center rounded-4">
            <i class="bi bi-truck display-1 text-purple-400 opacity-25"></i>
            <h3 class="text-white mt-4">Belum Ada Data Pemasok</h3>
            <p class="text-purple-300">Silakan klik tombol tambah untuk meregistrasi supplier baru.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .tr-hover { transition: 0.3s; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .tr-hover:hover { background: rgba(255,255,255,0.05) !important; }
    .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
</style>

<script>
$(document).ready(function() {
    $('#datatable_pms').DataTable({
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            searchPlaceholder: "Cari supplier..."
        },
        columnDefs: [{ targets: [0, 7], orderable: false }]
    });
});
</script>