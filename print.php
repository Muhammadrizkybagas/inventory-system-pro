<?php
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$print = $_GET['print'] ?? '';


// PRINT HISTORY
if ($print == 'print_stock') {
    $kd    = $_SESSION['lap_stock_kd'] ?? '';
    $awal  = $_SESSION['lap_stock_awal'] ?? '';
    $akhir = $_SESSION['lap_stock_akhir'] ?? '';

    $d_brg = mysqli_fetch_assoc(mysqli_query($invconnect, "SELECT nmBrg, satuan FROM pbbarang WHERE kode = '$kd'"));
    $res_m = mysqli_query($invconnect, "SELECT n.noNota, n.tgl, n.jml FROM pbnotabeli n WHERE n.kdBrg = '$kd' AND n.tgl BETWEEN '$awal' AND '$akhir' ORDER BY n.tgl ASC");
    $res_k = mysqli_query($invconnect, "SELECT j.noNota, j.tgl, j.jml FROM pbnotajual j WHERE j.kdBrg = '$kd' AND j.tgl BETWEEN '$awal' AND '$akhir' ORDER BY j.tgl ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>History Mutasi - <?= htmlspecialchars($kd) ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; font-size: 12px; padding: 30px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
        .row { display: flex; gap: 20px; }
        .col { flex: 1; }
        .footer { margin-top: 40px; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN HISTORY MUTASI STOK</h2>
        <p>Periode: <?= date('d/m/Y', strtotime($awal)) ?> s/d <?= date('d/m/Y', strtotime($akhir)) ?></p>
    </div>
    <p><strong>BARANG:</strong> <?= htmlspecialchars($kd) ?> - <?= htmlspecialchars($d_brg['nmBrg'] ?? '') ?> (<?= htmlspecialchars($d_brg['satuan'] ?? '') ?>)</p>
    <div class="row">
        <div class="col">
            <h4 style="color:green; border-bottom:1px solid green;">MASUK (PEMBELIAN)</h4>
            <table>
                <thead><tr><th>Tgl</th><th>Nota</th><th>Qty</th></tr></thead>
                <tbody>
                <?php $tm = 0; while ($m = mysqli_fetch_assoc($res_m)) { $tm += $m['jml']; ?>
                    <tr><td><?= date('d/m/y', strtotime($m['tgl'])) ?></td><td><?= htmlspecialchars($m['noNota']) ?></td><td><?= $m['jml'] ?></td></tr>
                <?php } ?>
                </tbody>
                <tfoot><tr><th colspan="2">TOTAL</th><th><?= $tm ?></th></tr></tfoot>
            </table>
        </div>
        <div class="col">
            <h4 style="color:red; border-bottom:1px solid red;">KELUAR (PENJUALAN)</h4>
            <table>
                <thead><tr><th>Tgl</th><th>Nota</th><th>Qty</th></tr></thead>
                <tbody>
                <?php $tk = 0; while ($k = mysqli_fetch_assoc($res_k)) { $tk += $k['jml']; ?>
                    <tr><td><?= date('d/m/y', strtotime($k['tgl'])) ?></td><td><?= htmlspecialchars($k['noNota']) ?></td><td><?= $k['jml'] ?></td></tr>
                <?php } ?>
                </tbody>
                <tfoot><tr><th colspan="2">TOTAL</th><th><?= $tk ?></th></tr></tfoot>
            </table>
        </div>
    </div>
    <div class="footer">
        <p>Dicetak: <?= date('d/m/Y H:i') ?></p><br><br>
        <p>( ____________________ )</p>
    </div>
</body>
</html>
<?php


// PRINT STOK
} elseif ($print == 'all_stock') {
    $res_all = mysqli_query($invconnect, "SELECT kode, nmBrg, satuan, stock, hrgBeli, (stock * hrgBeli) as total_nilai FROM pbbarang ORDER BY nmBrg ASC");
    $total_aset = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; font-size: 11px; padding: 30px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN DAFTAR STOK & NILAI INVENTARIS</h2>
        <p>Per Tanggal: <?= date('d F Y H:i') ?></p>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Kode</th><th>Nama Barang</th><th>Satuan</th><th>Stok</th><th class="text-right">Harga Beli</th><th class="text-right">Total Nilai</th></tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($res_all)) { $total_aset += $row['total_nilai']; ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kode']) ?></td>
                <td><?= htmlspecialchars($row['nmBrg']) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['satuan']) ?></td>
                <td class="text-center"><?= $row['stock'] ?></td>
                <td class="text-right"><?= number_format($row['hrgBeli']) ?></td>
                <td class="text-right"><?= number_format($row['total_nilai']) ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr style="background:#f0f0f0; font-weight:bold;">
                <td colspan="6" class="text-right">TOTAL NILAI ASET GUDANG</td>
                <td class="text-right">Rp <?= number_format($total_aset) ?></td>
            </tr>
        </tfoot>
    </table>
    <div style="margin-top:30px; text-align:right;">
        <p>Dicetak oleh Admin,</p><br><br><br>
        <p>( ____________________ )</p>
    </div>
</body>
</html>
<?php


// PRINT NOTA PENJUALAN
} elseif ($print == 'print_jual') {
    $noNota = mysqli_real_escape_string($invconnect, $_GET['noNota'] ?? '');
    $q_head = mysqli_query($invconnect, "SELECT j.tgl, p.nama, p.alamat FROM pbnotajual j LEFT JOIN pbpelanggan p ON j.kdPelanggan = p.kode WHERE j.noNota = '$noNota' LIMIT 1");
    $head = mysqli_fetch_assoc($q_head);
    $res_item = mysqli_query($invconnect, "SELECT b.nmBrg, b.hrgJual, j.jml, COALESCE(j.potongan,0) as potongan FROM pbnotajual j LEFT JOIN pbbarang b ON j.kdBrg = b.kode WHERE j.noNota = '$noNota'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Jual - <?= htmlspecialchars($noNota) ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 30px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ddd; padding: 12px; text-align: left; }
        .text-right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="header"><h2>NOTA PENJUALAN</h2><h3>TOKO ZAIN INVENTORY</h3></div>
    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <div><strong>PELANGGAN:</strong><br><?= htmlspecialchars($head['nama'] ?? '') ?><br><?= htmlspecialchars($head['alamat'] ?? '') ?></div>
        <div class="text-right"><strong>NO. NOTA:</strong> <?= htmlspecialchars($noNota) ?><br><strong>TANGGAL:</strong> <?= date('d/m/Y', strtotime($head['tgl'] ?? '')) ?></div>
    </div>
    <table>
        <thead><tr><th>Barang</th><th class="text-right">Harga</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>
            <?php $total = 0; while ($row = mysqli_fetch_assoc($res_item)) { 
                $sub = ($row['hrgJual'] * $row['jml']) - $row['potongan'];
                $total += $sub;
            ?>
            <tr>
                <td><?= htmlspecialchars($row['nmBrg']) ?></td>
                <td class="text-right"><?= number_format($row['hrgJual']) ?></td>
                <td class="text-center"><?= $row['jml'] ?></td>
                <td class="text-right"><?= number_format($sub) ?></td>
            </tr>
            <?php } ?>
            <tr style="font-weight:bold; background:#eee;"><td colspan="3" class="text-right">TOTAL BAYAR</td><td class="text-right">Rp <?= number_format($total) ?></td></tr>
        </tbody>
    </table>
    <div style="margin-top:50px; display:flex; justify-content:space-between; text-align:center;">
        <div>Hormat Kami,<br><br><br>( ............ )</div>
        <div>Penerima,<br><br><br>( ............ )</div>
    </div>
</body>
</html>
<?php


// PRINT LAPORAN PEMBELIAN
} elseif ($print == 'print_lap_beli') {
    $kd    = $_SESSION['lap_beli_kd'] ?? '';
    $awal  = $_SESSION['lap_beli_awal'] ?? '';
    $akhir = $_SESSION['lap_beli_akhir'] ?? '';

    $res_p = mysqli_query($invconnect, "SELECT nama FROM pbpemasok WHERE kode = '$kd'");
    $d_p   = mysqli_fetch_assoc($res_p);
    $nama_pms = $d_p['nama'] ?? "Semua Pemasok";

    $q_res = mysqli_query($invconnect, "SELECT n.noNota, n.tgl, n.jml, b.nmBrg, b.hrgBeli, COALESCE(n.potongan,0) as potongan 
              FROM pbnotabeli n 
              LEFT JOIN pbbarang b ON n.kdBrg = b.kode 
              WHERE n.kdPemasok = '$kd' AND n.tgl BETWEEN '$awal' AND '$akhir' 
              ORDER BY n.tgl ASC, n.noNota ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembelian - <?= htmlspecialchars($nama_pms) ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 11px; padding: 20px; color: #000; background: #fff; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 22px; }
        .info-box { margin-bottom: 20px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2 !important; -webkit-print-color-adjust: exact; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .footer { margin-top: 60px; display: flex; justify-content: space-between; text-align: center; }
        .sig-box { width: 200px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN PEMBELIAN BARANG</h2>
        <p>SISTEM INVENTORY GUDANG ZAIN</p>
    </div>
    <div class="info-box">
        <table style="border:none; width: auto;">
            <tr><td style="border:none;"><strong>Pemasok</strong></td><td style="border:none;">: <?= htmlspecialchars($nama_pms) ?> (<?= htmlspecialchars($kd) ?>)</td></tr>
            <tr><td style="border:none;"><strong>Periode</strong></td><td style="border:none;">: <?= date('d/m/Y', strtotime($awal)) ?> s/d <?= date('d/m/Y', strtotime($akhir)) ?></td></tr>
        </table>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>No. Nota</th>
                <th>Nama Barang</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; $total_qty = 0; $grand_total = 0; 
            while ($r = mysqli_fetch_assoc($q_res)) { 
                $sub = ($r['hrgBeli'] * $r['jml']) - $r['potongan'];
                $total_qty += $r['jml'];
                $grand_total += $sub;
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($r['tgl'])) ?></td>
                <td><?= htmlspecialchars($r['noNota']) ?></td>
                <td><?= htmlspecialchars($r['nmBrg']) ?></td>
                <td class="text-right"><?= number_format($r['hrgBeli'], 0, ',', '.') ?></td>
                <td class="text-center"><?= $r['jml'] ?></td>
                <td class="text-right fw-bold"><?= number_format($sub, 0, ',', '.') ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr style="background:#f9f9f9;">
                <td colspan="5" class="text-right fw-bold">RINGKASAN PERIODE INI</td>
                <td class="text-center fw-bold"><?= $total_qty ?></td>
                <td class="text-right fw-bold">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">
        <div class="sig-box">
            <p>Mengetahui,</p><br><br><br><p>( ____________________ )</p><p>Pimpinan</p>
        </div>
        <div class="sig-box">
            <p>Dicetak oleh Admin,</p><br><br><br><p>( ____________________ )</p><p><?= date('d/m/Y H:i') ?></p>
        </div>
    </div>
    <div class="no-print" style="margin-top:30px; text-align:center;">
        <button onclick="window.print()">Cetak Ulang</button>
        <button onclick="window.close()">Tutup Tab</button>
    </div>
</body>
</html>
<?php

// PRINT LAPORAN PENJUALAN
} elseif ($print == 'print_lap_jual') {
    $kd    = mysqli_real_escape_string($invconnect, $_SESSION['lap_jual_kd'] ?? '');
    $awal  = mysqli_real_escape_string($invconnect, $_SESSION['lap_jual_awal'] ?? '');
    $akhir = mysqli_real_escape_string($invconnect, $_SESSION['lap_jual_akhir'] ?? '');

    if (empty($kd) || empty($awal) || empty($akhir)) {
        die("Error: Data session laporan penjualan tidak lengkap!");
    }

    $res_p = mysqli_query($invconnect, "SELECT nama FROM pbpelanggan WHERE kode = '$kd' LIMIT 1");
    $d_p   = mysqli_num_rows($res_p) > 0 ? mysqli_fetch_assoc($res_p) : ['nama' => 'Pelanggan Umum'];
    $nama_plg = htmlspecialchars($d_p['nama']);

    $q_res = mysqli_query($invconnect, "SELECT j.noNota, j.tgl, j.jml, b.nmBrg, b.hrgJual, COALESCE(j.potongan,0) as potongan 
              FROM pbnotajual j 
              LEFT JOIN pbbarang b ON j.kdBrg = b.kode 
              WHERE j.kdPelanggan = '$kd' AND j.tgl BETWEEN '$awal' AND '$akhir' 
              ORDER BY j.tgl ASC, j.noNota ASC");

    $total_qty = 0;
    $grand_total = 0;
    $data_rows = [];
    while ($r = mysqli_fetch_assoc($q_res)) {
        $sub = ($r['hrgJual'] * $r['jml']) - $r['potongan'];
        $r['subtotal'] = $sub;
        $data_rows[] = $r;
        $total_qty += $r['jml'];
        $grand_total += $sub;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan - <?= $nama_plg ?> (<?= htmlspecialchars($kd) ?>)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 11px; padding: 20px; color: #000; background: #fff; margin: 0; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 22px; text-transform: uppercase; }
        .info-box { margin-bottom: 20px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2 !important; -webkit-print-color-adjust: exact; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        .sig-box { width: 200px; text-align: center; }
        @media print { .no-print { display: none; } body { padding: 10px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN PENJUALAN PER PELANGGAN</h2>
        <p>SISTEM INVENTORY GUDANG ZAIN</p>
    </div>
    <div class="info-box">
        <table style="border: none; width: auto; font-size: 13px;">
            <tr><td style="border:none; padding-right: 20px;"><strong>Pelanggan</strong></td><td style="border:none;"><?= $nama_plg ?> (<?= htmlspecialchars($kd) ?>)</td></tr>
            <tr><td style="border:none; padding-right: 20px;"><strong>Periode</strong></td><td style="border:none;"><?= date('d/m/Y', strtotime($awal)) ?> s/d <?= date('d/m/Y', strtotime($akhir)) ?></td></tr>
            <tr><td style="border:none; padding-right: 20px;"><strong>Total Transaksi</strong></td><td style="border:none;"><?= count($data_rows) ?> nota</td></tr>
        </table>
    </div>

    <?php if (empty($data_rows)): ?>
        <p style="text-align: center; font-size: 14px; color: #666;">Tidak ada data penjualan untuk pelanggan ini pada periode terpilih.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="30">No</th>
                <th>Tanggal</th>
                <th>No. Nota</th>
                <th>Nama Barang</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data_rows as $r): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($r['tgl'])) ?></td>
                <td><?= htmlspecialchars($r['noNota']) ?></td>
                <td><?= htmlspecialchars($r['nmBrg']) ?></td>
                <td class="text-right">Rp <?= number_format($r['hrgJual'], 0, ',', '.') ?></td>
                <td class="text-center"><?= number_format($r['jml'], 0) ?></td>
                <td class="text-right fw-bold">Rp <?= number_format($r['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background: #e8e8e8; font-weight: bold; font-size: 12px;">
                <td colspan="5" class="text-right">TOTAL PENJUALAN PERIODE INI</td>
                <td class="text-center"><?= number_format($total_qty, 0) ?></td>
                <td class="text-right">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    <?php endif; ?>

    <div class="footer">
        <div class="sig-box">
            <p>Admin Toko,</p><br><br><br><p>( ____________________ )</p>
        </div>
        <div class="sig-box" style="text-align: right;">
            <p>Dicetak: <?= date('d/m/Y H:i') ?></p>
        </div>
    </div>
    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()">Cetak Ulang</button>
        <button onclick="window.close()">Tutup Tab</button>
    </div>
</body>
</html>
<?php



// PRINT LAPORAN BARANG
} elseif ($print == 'print_lap_brg') {
    $kode = mysqli_real_escape_string($invconnect, $_GET['kode']);
    $query = mysqli_query($invconnect, "SELECT * FROM pbbarang WHERE kode = '$kode'");
    $d = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang - <?= $kode ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #000; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 30px; }
        .detail-box { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .detail-box td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .label { font-weight: bold; width: 30%; background: #f9f9f9; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2 style="margin:0;">LAPORAN DATA BARANG</h2>
        <p style="margin:5px 0;">SISTEM INVENTORY TOKO ZAIN</p>
    </div>

    <table class="detail-box">
        <tr><td class="label">Kode Barang</td><td>: <?= $d['kode'] ?></td></tr>
        <tr><td class="label">Nama Barang</td><td>: <?= $d['nmBrg'] ?></td></tr>
        <tr><td class="label">Satuan</td><td>: <?= $d['satuan'] ?></td></tr>
        <tr><td class="label">Harga Beli</td><td>: Rp <?= number_format($d['hrgBeli'], 0, ',', '.') ?></td></tr>
        <tr><td class="label">Harga Jual</td><td>: Rp <?= number_format($d['hrgJual'], 0, ',', '.') ?></td></tr>
        <tr><td class="label">Stok Saat Ini</td><td>: <strong><?= $d['stock'] ?> <?= $d['satuan'] ?></strong></td></tr>
    </table>

    <div class="footer">
        <div><p>Admin Gudang,</p><br><br><br><p>( ____________________ )</p></div>
        <div style="text-align:right;"><p>Dicetak pada: <?= date('d/m/Y H:i') ?></p></div>
    </div>
</body>
</html>
<?php
}
?>