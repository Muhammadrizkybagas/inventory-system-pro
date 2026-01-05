<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Validasi session dari lap_stock.php
if (!isset($_SESSION['lap_stock_kd']) || !isset($_SESSION['lap_stock_awal']) || !isset($_SESSION['lap_stock_akhir'])) {
    die("<div style='text-align:center; padding:60px; font-family:Arial; color:red; background:#ffebee;'><h2>Data History Stok Tidak Ditemukan!</h2><p>Kembali ke <strong>Laporan → History Stok</strong> dan klik tombol <strong>Cetak History Stok</strong>.</p></div>");
}

$kdBrg     = mysqli_real_escape_string($invconnect, $_SESSION['lap_stock_kd']);
$tgl_awal  = $_SESSION['lap_stock_awal'];
$tgl_akhir = $_SESSION['lap_stock_akhir'];

// Ambil nama barang
$nama_barang = "Tidak Diketahui";
$query_brg = "SELECT nmBrg FROM pbbarang WHERE kode = '$kdBrg'";
$res_brg = mysqli_query($invconnect, $query_brg);
if ($row_brg = mysqli_fetch_assoc($res_brg)) {
    $nama_barang = $row_brg['nmBrg'];
}

// === BARANG MASUK (PEMBELIAN) ===
$q_masuk = "SELECT 
                n.noNota AS NN,
                n.tgl AS TGL,
                n.jml AS JML,
                n.potongan AS PTG,
                n.ket AS KET,
                b.nmBrg AS NB,
                b.hrgBeli AS HB,
                p.nama AS NP
            FROM pbnotabeli n
            LEFT JOIN pbbarang b ON n.kdBrg = b.kode
            LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode
            WHERE n.kdBrg = '$kdBrg'
              AND n.tgl >= '$tgl_awal'
              AND n.tgl <= '$tgl_akhir'
            ORDER BY n.tgl ASC";

$res_masuk = mysqli_query($invconnect, $q_masuk);
$masuk = mysqli_fetch_all($res_masuk, MYSQLI_ASSOC);

$total_masuk = 0;
foreach ($masuk as $r) {
    $total_masuk += $r['JML'];
}

// === BARANG KELUAR (PENJUALAN) ===
$q_keluar = "SELECT 
                j.noNota AS NN,
                j.tgl AS TGL,
                j.jml AS JML,
                j.potongan AS PTG,
                j.ket AS KET,
                b.nmBrg AS NB,
                b.hrgJual AS HJ,
                p.nama AS NP
            FROM pbnotajual j
            LEFT JOIN pbbarang b ON j.kdBrg = b.kode
            LEFT JOIN pbpelanggan p ON j.kdPelanggan = p.kode
            WHERE j.kdBrg = '$kdBrg'
              AND j.tgl >= '$tgl_awal'
              AND j.tgl <= '$tgl_akhir'
            ORDER BY j.tgl ASC";

$res_keluar = mysqli_query($invconnect, $q_keluar);
$keluar = mysqli_fetch_all($res_keluar, MYSQLI_ASSOC);

$total_keluar = 0;
foreach ($keluar as $r) {
    $total_keluar += $r['JML'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>History Stok - <?= htmlspecialchars($kdBrg); ?> (<?= htmlspecialchars($nama_barang); ?>)</title>
    <style type="text/css">
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 40px;
            background: white;
            color: #333;
            line-height: 1.5;
        }
        h2 {
            text-align: center;
            color: #8e44ad;
            font-size: 30px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }
        .info {
            background: #f4ecf7;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #8e44ad;
            font-size: 16px;
        }
        table.gridtable {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
            background: white;
        }
        table.gridtable th, table.gridtable td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        table.gridtable th {
            background: #8e44ad;
            color: white;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-box {
            background: #8e44ad;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            color: #777;
            font-size: 14px;
        }
        @media print {
            body { margin: 15mm; }
            .no-print { display: none; }
        }
        .btn {
            padding: 12px 25px;
            margin: 10px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
        }
        .btn-success { background: #27ae60; }
        .btn-default { background: #95a5a6; }
    </style>
</head>
<body onload="window.print()">

<h2>HISTORY MUTASI STOK BARANG</h2>
<div class="subtitle">
    SISTEM INVENTORY GUDANG ZAIN<br>
    <em>Periode: <?= tanggal_indonesia1($tgl_awal); ?> — <?= tanggal_indonesia1($tgl_akhir); ?></em>
</div>

<div class="info">
    <strong>Kode Barang:</strong> <?= htmlspecialchars($kdBrg); ?><br>
    <strong>Nama Barang:</strong> <?= htmlspecialchars($nama_barang); ?><br>
    <strong>Periode:</strong> <?= tanggal_indonesia1($tgl_awal); ?> — <?= tanggal_indonesia1($tgl_akhir); ?>
</div>

<?php if ($masuk): ?>
    <h3 style="color:#27ae60;">BARANG MASUK (PEMBELIAN)</h3>
    <table class="gridtable">
        <thead>
            <tr>
                <th>#</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Pemasok</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Potongan</th>
                <th>Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($masuk as $r): 
                $total = ($r['HB'] * $r['JML']) - $r['PTG'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $r['NN']; ?></td>
                    <td><?= tanggal_indonesia1($r['TGL']); ?></td>
                    <td><?= htmlspecialchars($r['NP'] ?? '-'); ?></td>
                    <td class="text-center"><?= $r['JML']; ?></td>
                    <td class="text-right">Rp <?= number_format($r['HB'], 0, '', '.'); ?></td>
                    <td class="text-right">Rp <?= number_format($r['PTG'], 0, '', '.'); ?></td>
                    <td class="text-right"><strong>Rp <?= number_format($total, 0, '', '.'); ?></strong></td>
                    <td><?= htmlspecialchars($r['KET']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background:#d5f4e6; font-weight:bold;">
                <td colspan="4" class="text-right">TOTAL MASUK</td>
                <td class="text-center"><?= number_format($total_masuk, 0, '', '.'); ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
    </table>
<?php else: ?>
    <div style="background:#f8f9fa; padding:20px; border:1px solid #dee2e6; border-radius:8px; text-align:center; color:#6c757d;">
        Tidak ada transaksi pembelian pada periode ini.
    </div>
<?php endif; ?>

<?php if ($keluar): ?>
    <h3 style="color:#e74c3c; margin-top:40px;">BARANG KELUAR (PENJUALAN)</h3>
    <table class="gridtable">
        <thead>
            <tr>
                <th>#</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Potongan</th>
                <th>Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($keluar as $r): 
                $total = ($r['HJ'] * $r['JML']) - $r['PTG'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $r['NN']; ?></td>
                    <td><?= tanggal_indonesia1($r['TGL']); ?></td>
                    <td><?= htmlspecialchars($r['NP'] ?? '-'); ?></td>
                    <td class="text-center"><?= $r['JML']; ?></td>
                    <td class="text-right">Rp <?= number_format($r['HJ'], 0, '', '.'); ?></td>
                    <td class="text-right">Rp <?= number_format($r['PTG'], 0, '', '.'); ?></td>
                    <td class="text-right"><strong>Rp <?= number_format($total, 0, '', '.'); ?></strong></td>
                    <td><?= htmlspecialchars($r['KET']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background:#fadbd8; font-weight:bold;">
                <td colspan="4" class="text-right">TOTAL KELUAR</td>
                <td class="text-center"><?= number_format($total_keluar, 0, '', '.'); ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
    </table>
<?php else: ?>
    <div style="background:#f8f9fa; padding:20px; border:1px solid #dee2e6; border-radius:8px; text-align:center; color:#6c757d; margin-top:40px;">
        Tidak ada transaksi penjualan pada periode ini.
    </div>
<?php endif; ?>

<div class="total-box">
    SELISIH STOK PERIODE INI:<br>
    <strong style="font-size:32px;">
        <?= number_format($total_masuk - $total_keluar, 0, '', '.'); ?> UNIT
    </strong>
</div>

<div class="footer">
    Dicetak pada: <?= date('d-m-Y H:i:s'); ?> | Sistem Inventory Gudang Zain
</div>

<div class="text-center no-print" style="margin-top:40px;">
    <button onclick="window.print()" class="btn btn-success">Cetak History Stok</button>
    <button onclick="window.close()" class="btn btn-default">Tutup</button>
</div>

</body>
</html>