<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// KEAMANAN TINGKAT TINGGI: Hanya Admin (Level 1) yang boleh masuk
if (!isset($_SESSION['Level']) || $_SESSION['Level'] != 1) {
    echo "<div class='container mt-5'>
            <div class='glass-card p-5 text-center rounded-4 shadow-lg'>
                <i class='bi bi-shield-lock-fill text-danger display-1 mb-4'></i>
                <h1 class='text-white fw-bold'>AKSES DITOLAK!</h1>
                <p class='text-purple-200 fs-5'>Maaf, area ini hanya dapat diakses oleh akun dengan level Administrator.</p>
                <a href='page.php?modul=home' class='btn btn-cyan-glow rounded-pill px-5 py-2 mt-3'>Kembali ke Dashboard</a>
            </div>
          </div>";
    exit();
}

// Ambil semua data user
$query = "SELECT id, uname, nama, email, level FROM pbuser ORDER BY level ASC, uname ASC";
$result = mysqli_query($invconnect, $query);
$data_user = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="container-fluid px-4 py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-white mb-2">
                <i class="bi bi-people-fill me-3 text-cyan-glow"></i>Manajemen User
            </h1>
            <p class="text-purple-200 fs-5 mb-0">Kelola hak akses operator dan administrator sistem.</p>
        </div>
        <div class="col-lg-6 text-lg-end mt-4 mt-lg-0">
            <a href="page.php?modul=add_user" class="btn btn-purple btn-lg px-3 py-2 rounded-pill fw-medium shadow-lg text-white">
                <i class="bi bi-person-plus-fill me-2 text-white"></i> Tambah User Baru
            </a>
        </div>
    </div>

    <?php if ($data_user): ?>
        <div class="card glass-card border-0 shadow-purple-lg" style="border-radius:25px; overflow:hidden;">
            <div class="card-header bg-gradient-purple text-white py-4">
                <h4 class="mb-0"><i class="bi bi-shield-check me-2"></i>Daftar Pengguna Sistem</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-white mb-0" id="tableUser">
                        <thead>
                            <tr class="text-cyan-glow border-bottom border-white border-opacity-10">
                                <th class="py-3 text-center">#</th>
                                <th class="py-3">Username</th>
                                <th class="py-3">Nama Lengkap</th>
                                <th class="py-3">Email</th>
                                <th class="py-3 text-center">Level Akses</th>
                                <th class="py-3 text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="text-white-50">
                            <?php $no = 1; foreach ($data_user as $user): ?>
                                <tr class="tr-hover">
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3">
                                                <?= strtoupper(substr($user['uname'], 0, 1)); ?>
                                            </div>
                                            <span class="text-black fw-bold"><?= htmlspecialchars($user['uname']); ?></span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($user['nama']); ?></td>
                                    <td><i class="bi bi-envelope me-2 small"></i><?= htmlspecialchars($user['email']); ?></td>
                                    <td class="text-center">
                                        <?php if ($user['level'] == 1): ?>
                                            <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                                <i class="bi bi-star-fill me-1"></i> Owner
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info text-dark rounded-pill px-3 py-2 shadow-sm">
                                                <i class="bi bi-person me-1"></i> Admin
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group gap-2">
                                            <a href="page.php?modul=edit_user&id=<?= $user['id']; ?>" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-2" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            
                                            <?php if ($user['id'] != $_SESSION['Uid']): ?>
                                                <a href="page.php?modul=delete_user&id=<?= $user['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger rounded-circle p-2" 
                                                   onclick="return confirm('Hapus user <?= $user['uname']; ?>? Tindakan ini tidak bisa dibatalkan.')"
                                                   title="Hapus User">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="btn btn-sm btn-dark disabled rounded-circle p-2" title="Anda tidak bisa menghapus diri sendiri">
                                                    <i class="bi bi-lock-fill"></i>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 glass-card p-3 rounded-4 d-inline-block">
            <span class="text-purple-200">
                <i class="bi bi-info-circle me-2"></i> 
                Terdapat <strong><?= count($data_user); ?></strong> pengguna aktif di dalam database sistem.
            </span>
        </div>

    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-people display-1 text-purple-400 opacity-20"></i>
            <h3 class="text-white mt-4">Database User Kosong</h3>
        </div>
    <?php endif; ?>
</div>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3, #00b894); color: white; border: none; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
    
    .avatar-circle {
        width: 35px; height: 35px; background: rgba(255,255,255,0.15);
        color: #00e6c3; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; font-weight: bold;
        border: 1px solid rgba(255,255,255,0.2);
    }
    
    .tr-hover { transition: 0.3s; }
    .tr-hover:hover { background: rgba(255,255,255,0.05) !important; }
    
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }

    /* DataTables Custom Styling */
    .dataTables_wrapper .dataTables_filter input {
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
        color: white; border-radius: 50px; padding: 5px 15px; margin-bottom: 15px;
    }
    .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length { color: #bb86fc !important; }
    .paginate_button.current { background: #6a11cb !important; border: none !important; border-radius: 50px !important; }
</style>

<script>
$(document).ready(function() {
    $('#tableUser').DataTable({
        pageLength: 10,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari user...",
            lengthMenu: "Tampilkan _MENU_ user",
            paginate: { previous: "<", next: ">" }
        }
    });
});
</script>