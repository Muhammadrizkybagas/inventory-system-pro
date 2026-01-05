<?php 
require_once('Connections/invconnect.php'); 
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Inisialisasi keranjang pembelian jika belum ada
if (!isset($_SESSION['keranjang_beli'])) { $_SESSION['keranjang_beli'] = []; }

// --- AKSI 1: TAMBAH ITEM KE KERANJANG SEMENTARA ---
if (isset($_POST['tambah_item'])) {
    $kode_gabung = $_POST['kode_barang'];
    $pecah       = explode(" - ", $kode_gabung);
    $kodeBrg     = trim($pecah[0]);
    $nmBrg       = trim($pecah[1] ?? '');
    $jml         = (int)$_POST['jml'];
    $hrg         = (int)$_POST['hrgBeli']; // Harga beli dari master barang
    $pot         = (int)$_POST['potongan'];

    if ($jml <= 0) {
        echo "<script>alert('Jumlah harus lebih dari 0!');</script>";
    } else {
        $_SESSION['keranjang_beli'][] = [
            'kode' => $kodeBrg,
            'nama' => $nmBrg,
            'jml'  => $jml,
            'hrg'  => $hrg,
            'pot'  => $pot,
            'sub'  => ($hrg * $jml) - $pot
        ];
        // Refresh halaman dengan JS
        echo "<script>window.location.href='page.php?modul=add_beli';</script>";
        exit();
    }
}

// --- AKSI 2: HAPUS ITEM DARI KERANJANG ---
if (isset($_GET['hapus_item'])) {
    $id = $_GET['hapus_item'];
    unset($_SESSION['keranjang_beli'][$id]);
    $_SESSION['keranjang_beli'] = array_values($_SESSION['keranjang_beli']);
    echo "<script>window.location.href='page.php?modul=add_beli';</script>";
    exit();
}

// --- AKSI 3: SIMPAN FINAL KE DATABASE ---
if (isset($_POST['simpan_transaksi'])) {
    if (empty($_SESSION['keranjang_beli'])) {
        echo "<script>alert('Daftar beli masih kosong!');</script>";
    } else {
        $noNota      = mysqli_real_escape_string($invconnect, $_POST['noNota']);
        $kdPemasok   = mysqli_real_escape_string($invconnect, $_POST['kdPemasok']);
        $tgl         = $_POST['tgl'];

        foreach ($_SESSION['keranjang_beli'] as $item) {
            $kd = $item['kode'];
            $jm = $item['jml'];
            $pt = $item['pot'];
            $kt = mysqli_real_escape_string($invconnect, $_POST['ket']);

            // Insert ke pbnotabeli
            mysqli_query($invconnect, "INSERT INTO pbnotabeli (noNota, tgl, kdPemasok, kdBrg, jml, potongan, ket) VALUES ('$noNota', '$tgl', '$kdPemasok', '$kd', $jm, $pt, '$kt')");
            
            // Tambah Stok (Karena Pembelian)
            mysqli_query($invconnect, "UPDATE pbbarang SET stock = stock + $jm WHERE kode = '$kd'");
        }
        unset($_SESSION['keranjang_beli']);
        echo "<script>alert('Transaksi Pembelian Berhasil!'); window.location.href='page.php?modul=show_beli&noNota=$noNota';</script>";
        exit();
    }
}

$res_pms = mysqli_query($invconnect, "SELECT kode, nama FROM pbpemasok ORDER BY nama ASC");
$res_brg = mysqli_query($invconnect, "SELECT kode, nmBrg, hrgBeli, stock FROM pbbarang ORDER BY nmBrg ASC");
?>

<div class="container-fluid px-4 py-4">
    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card glass-card border-0 shadow-purple-lg h-100" style="border-radius: 20px;">
                <div class="card-header bg-gradient-purple text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Pilih Barang Masuk</h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="text-purple-200 small fw-bold mb-2">CARI NAMA BARANG</label>
                            <select id="selectBrg" class="form-select select-custom" onchange="updateDetail()" required>
                                <option value="">-- Klik untuk mencari --</option>
                                <?php while($b = mysqli_fetch_assoc($res_brg)): ?>
                                    <option value="<?= $b['kode'] ?> - <?= $b['nmBrg'] ?>" data-harga="<?= $b['hrgBeli'] ?>" data-stok="<?= $b['stock'] ?>">
                                        <?= $b['nmBrg'] ?> (Stok: <?= $b['stock'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="kode_barang" id="hidden_kode">
                            <input type="hidden" name="hrgBeli" id="hidden_harga">
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="text-purple-200 small fw-bold mb-2">HARGA BELI (Rp)</label>
                                <input type="text" id="disp_harga" class="form-control bg-dark border-0 text-white-50 rounded-pill" readonly>
                            </div>
                            <div class="col-6">
                                <label class="text-success small fw-bold mb-2">JUMLAH BELI</label>
                                <input type="number" name="jml" id="input_jml" class="form-control border-success rounded-pill" placeholder="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="text-purple-200 small fw-bold mb-2">POTONGAN (Rp)</label>
                            <input type="number" name="potongan" class="form-control rounded-pill" value="0">
                        </div>

                        <button type="submit" name="tambah_item" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow">
                            <i class="bi bi-plus-circle me-2"></i>TAMBAHKAN KE LIST
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card glass-card border-0 shadow-purple-lg h-100" style="border-radius: 20px;">
                <div class="card-header bg-gradient-purple text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-cart-plus me-2"></i>Item Pembelian (Nota: B-<?= date('dmy-Hi') ?>)</h5>
                    <span class="badge bg-cyan-glow text-dark rounded-pill px-3 fw-bold">PROSES PEMBELIAN</span>
                </div>
                <div class="card-body p-4 d-flex flex-column">
                    <div class="table-responsive flex-grow-1">
                        <table class="table table-hover align-middle text-white">
                            <thead>
                                <tr class="text-cyan-glow border-bottom border-secondary">
                                    <th>Nama Barang</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga Beli</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand = 0;
                                if(!empty($_SESSION['keranjang_beli'])):
                                foreach($_SESSION['keranjang_beli'] as $idx => $item): 
                                    $grand += $item['sub'];
                                ?>
                                <tr class="border-bottom border-white border-opacity-10">
                                    <td><span class="fw-bold"><?= $item['nama'] ?></span><br><small class="text-white-50"><?= $item['kode'] ?></small></td>
                                    <td class="text-center"><span class="badge bg-success rounded-pill"><?= $item['jml'] ?></span></td>
                                    <td class="text-end">Rp <?= number_format($item['hrg']) ?></td>
                                    <td class="text-end text-cyan-glow fw-bold">Rp <?= number_format($item['sub']) ?></td>
                                    <td class="text-center">
                                        <a href="page.php?modul=add_beli&hapus_item=<?= $idx ?>" class="btn btn-outline-danger btn-sm rounded-circle"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-white-50 italic">Daftar beli masih kosong...</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 pt-4 border-top border-secondary">
                        <form method="post" action="">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="text-purple-200 small fw-bold mb-2">TANGGAL NOTA</label>
                                    <input type="date" name="tgl" class="form-control select-custom" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="text-purple-200 small fw-bold mb-2">PILIH PEMASOK (SUPPLIER)</label>
                                    <select name="kdPemasok" class="form-select select-custom" required>
                                        <option value="">-- Pilih Pemasok --</option>
                                        <?php while($p = mysqli_fetch_assoc($res_pms)) { echo "<option value='".$p['kode']."'>".$p['nama']."</option>"; } ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row align-items-end g-3">
                                <div class="col-md-7">
                                    <label class="text-purple-200 small fw-bold mb-2">KETERANGAN</label>
                                    <textarea name="ket" class="form-control select-custom" rows="2" placeholder="Catatan pembelian..."></textarea>
                                    <input type="hidden" name="noNota" value="B-<?= date('dmy-His') ?>">
                                </div>
                                <div class="col-md-5">
                                    <div class="bg-dark bg-opacity-50 p-3 rounded-4 mb-3 text-end">
                                        <small class="text-purple-200 d-block">TOTAL PEMBELIAN</small>
                                        <span class="fs-2 fw-bold text-success">Rp <?= number_format($grand) ?></span>
                                    </div>
                                    <button type="submit" name="simpan_transaksi" class="btn btn-success-glow w-100 py-3 rounded-pill fw-bold shadow-lg text-white">
                                        <i class="bi bi-save2 me-2"></i>SIMPAN KE DATABASE
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .text-cyan-glow { color: #00e6c3; text-shadow: 0 0 10px rgba(0,230,195,0.4); }
    .btn-success-glow { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); border: none; }
    .btn-success-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(40,167,69,0.4); }
    .select-custom { background-color: rgba(255,255,255,0.1) !important; color: white !important; border: 1px solid rgba(255,255,255,0.2) !important; border-radius: 50px; padding: 10px 20px; }
    .select-custom option { background-color: #1a1a1a; color: white; }
    .shadow-purple-lg { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
</style>

<script>
function updateDetail() {
    var sel = document.getElementById("selectBrg");
    var opt = sel.options[sel.selectedIndex];
    if(opt.value !== "") {
        document.getElementById("hidden_kode").value = opt.value;
        document.getElementById("hidden_harga").value = opt.getAttribute("data-harga");
        document.getElementById("disp_harga").value = "Rp " + parseInt(opt.getAttribute("data-harga")).toLocaleString();
        document.getElementById("input_jml").focus();
    }
}
</script>