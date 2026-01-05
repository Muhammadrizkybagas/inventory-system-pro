<?php 
require_once('Connections/invconnect.php'); 
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Inisialisasi keranjang
if (!isset($_SESSION['keranjang_jual'])) { $_SESSION['keranjang_jual'] = []; }

// --- AKSI 1: TAMBAH ITEM KE KERANJANG ---
if (isset($_POST['tambah_item'])) {
    $kode_gabung = $_POST['kode_barang'];
    $pecah       = explode(" - ", $kode_gabung);
    $kodeBrg     = trim($pecah[0]);
    $nmBrg       = trim($pecah[1] ?? '');
    $jml         = (int)$_POST['jml'];
    $hrg         = (int)$_POST['hrgJual'];
    $pot         = (int)$_POST['potongan'];
    $stk         = (int)$_POST['stock_hidden'];

    if ($jml > $stk) {
        echo "<script>alert('Stok tidak cukup! Sisa: $stk');</script>";
    } elseif ($jml <= 0) {
        echo "<script>alert('Jumlah harus lebih dari 0!');</script>";
    } else {
        $_SESSION['keranjang_jual'][] = [
            'kode' => $kodeBrg,
            'nama' => $nmBrg,
            'jml'  => $jml,
            'hrg'  => $hrg,
            'pot'  => $pot,
            'sub'  => ($hrg * $jml) - $pot
        ];
        // Refresh halaman dengan JS untuk menghindari error header
        echo "<script>window.location.href='page.php?modul=add_jual';</script>";
        exit();
    }
}

// --- AKSI 2: HAPUS ITEM ---
if (isset($_GET['hapus_item'])) {
    $id = $_GET['hapus_item'];
    unset($_SESSION['keranjang_jual'][$id]);
    $_SESSION['keranjang_jual'] = array_values($_SESSION['keranjang_jual']);
    echo "<script>window.location.href='page.php?modul=add_jual';</script>";
    exit();
}

// --- AKSI 3: SIMPAN FINAL KE DATABASE ---
if (isset($_POST['simpan_transaksi'])) {
    if (empty($_SESSION['keranjang_jual'])) {
        echo "<script>alert('Keranjang masih kosong!');</script>";
    } else {
        $noNota      = mysqli_real_escape_string($invconnect, $_POST['noNota']);
        $kdPelanggan = mysqli_real_escape_string($invconnect, $_POST['kdPelanggan']);
        $tgl         = date('Y-m-d');

        foreach ($_SESSION['keranjang_jual'] as $item) {
            $kd = $item['kode'];
            $jm = $item['jml'];
            $pt = $item['pot'];
            mysqli_query($invconnect, "INSERT INTO pbnotajual (noNota, tgl, kdPelanggan, kdBrg, jml, potongan) VALUES ('$noNota', '$tgl', '$kdPelanggan', '$kd', $jm, $pt)");
            mysqli_query($invconnect, "UPDATE pbbarang SET stock = stock - $jm WHERE kode = '$kd'");
        }
        unset($_SESSION['keranjang_jual']);
        echo "<script>alert('Transaksi Berhasil Disimpan!'); window.location.href='page.php?modul=show_jual&noNota=$noNota';</script>";
        exit();
    }
}

$res_plg = mysqli_query($invconnect, "SELECT kode, nama FROM pbpelanggan ORDER BY nama ASC");
$res_brg = mysqli_query($invconnect, "SELECT kode, nmBrg, hrgJual, stock FROM pbbarang WHERE stock > 0 ORDER BY nmBrg ASC");
?>

<div class="container-fluid px-4 py-4">
    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card glass-card border-0 shadow-purple-lg h-100" style="border-radius: 20px;">
                <div class="card-header bg-gradient-purple text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Pilih Barang</h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="text-purple-200 small fw-bold mb-2">CARI NAMA BARANG</label>
                            <select id="selectBrg" class="form-select select-custom" onchange="updateDetail()" required>
                                <option value="">-- Klik untuk mencari --</option>
                                <?php while($b = mysqli_fetch_assoc($res_brg)): ?>
                                    <option value="<?= $b['kode'] ?> - <?= $b['nmBrg'] ?>" data-harga="<?= $b['hrgJual'] ?>" data-stok="<?= $b['stock'] ?>">
                                        <?= $b['nmBrg'] ?> (Stok: <?= $b['stock'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="kode_barang" id="hidden_kode">
                            <input type="hidden" name="hrgJual" id="hidden_harga">
                            <input type="hidden" name="stock_hidden" id="hidden_stok">
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="text-purple-200 small fw-bold mb-2">HARGA (Rp)</label>
                                <input type="text" id="disp_harga" class="form-control bg-dark border-0 text-white-50 rounded-pill" readonly>
                            </div>
                            <div class="col-6">
                                <label class="text-info small fw-bold mb-2">JUMLAH JUAL</label>
                                <input type="number" name="jml" id="input_jml" class="form-control border-info rounded-pill" placeholder="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="text-purple-200 small fw-bold mb-2">POTONGAN (Rp)</label>
                            <input type="number" name="potongan" class="form-control rounded-pill" value="0">
                        </div>

                        <button type="submit" name="tambah_item" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">
                            <i class="bi bi-cart-plus me-2"></i>TAMBAHKAN KE LIST
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card glass-card border-0 shadow-purple-lg h-100" style="border-radius: 20px;">
                <div class="card-header bg-gradient-purple text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Barang Penjualan</h5>
                    <span class="badge bg-light text-dark rounded-pill px-3">Nota: J-<?= date('dmy-Hi') ?></span>
                </div>
                <div class="card-body p-4 d-flex flex-column">
                    <div class="table-responsive flex-grow-1">
                        <table class="table table-hover align-middle text-white">
                            <thead>
                                <tr class="text-cyan-glow border-bottom border-secondary">
                                    <th>Nama Barang</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand = 0;
                                if(!empty($_SESSION['keranjang_jual'])):
                                foreach($_SESSION['keranjang_jual'] as $idx => $item): 
                                    $grand += $item['sub'];
                                ?>
                                <tr class="border-bottom border-white border-opacity-10">
                                    <td><span class="fw-bold"><?= $item['nama'] ?></span><br><small class="text-white-50"><?= $item['kode'] ?></small></td>
                                    <td class="text-center"><span class="badge bg-info rounded-pill"><?= $item['jml'] ?></span></td>
                                    <td class="text-end">Rp <?= number_format($item['hrg']) ?></td>
                                    <td class="text-end text-success fw-bold">Rp <?= number_format($item['sub']) ?></td>
                                    <td class="text-center">
                                        <a href="page.php?modul=add_jual&hapus_item=<?= $idx ?>" class="btn btn-outline-danger btn-sm rounded-circle"><i class="bi bi-x"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-white-50 italic">Keranjang masih kosong, silakan tambah barang...</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 pt-4 border-top border-secondary">
                        <form method="post" action="">
                            <div class="row align-items-end g-3">
                                <div class="col-md-6">
                                    <label class="text-purple-200 small fw-bold mb-2">PILIH PELANGGAN</label>
                                    <select name="kdPelanggan" class="form-select select-custom" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        <?php mysqli_data_seek($res_plg, 0); while($p = mysqli_fetch_assoc($res_plg)) { echo "<option value='".$p['kode']."'>".$p['nama']."</option>"; } ?>
                                    </select>
                                    <input type="hidden" name="noNota" value="J-<?= date('dmy-His') ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-dark bg-opacity-50 p-3 rounded-4 mb-3 text-end">
                                        <small class="text-purple-200 d-block">TOTAL PEMBAYARAN</small>
                                        <span class="fs-2 fw-bold text-cyan-glow">Rp <?= number_format($grand) ?></span>
                                    </div>
                                    <button type="submit" name="simpan_transaksi" class="btn btn-cyan-glow w-100 py-3 rounded-pill fw-bold shadow-lg">
                                        <i class="bi bi-check2-all me-2"></i>SIMPAN & CETAK NOTA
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
    .btn-cyan-glow { background: linear-gradient(135deg, #00e6c3 0%, #00b894 100%); border: none; color: white !important; }
    .btn-cyan-glow:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,230,195,0.4); }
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
        document.getElementById("hidden_stok").value = opt.getAttribute("data-stok");
        document.getElementById("disp_harga").value = "Rp " + parseInt(opt.getAttribute("data-harga")).toLocaleString();
        document.getElementById("input_jml").focus();
    }
}
</script>