<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Validasi session dari lap_beli.php
if (!isset($_SESSION['lap_beli_kd']) || !isset($_SESSION['lap_beli_awal']) || !isset($_SESSION['lap_beli_akhir'])) {
    die("<div style='text-align:center; padding:50px; font-family:Arial; color:red;'><h2>Data Laporan Tidak Ditemukan!</h2><p>Kembali ke <strong>Laporan → Pembelian</strong> dan klik tombol <strong>Cetak Laporan</strong>.</p></div>");
}

$kd_pemasok = mysqli_real_escape_string($invconnect, $_SESSION['lap_beli_kd']);
$tgl_awal   = $_SESSION['lap_beli_awal'];
$tgl_akhir  = $_SESSION['lap_beli_akhir'];

// Ambil nama pemasok
$nama_pemasok = "Semua Pemasok";
$query_pms = "SELECT nama FROM pbpemasok WHERE kode = '$kd_pemasok'";
$res_pms = mysqli_query($invconnect, $query_pms);
if ($row_pms = mysqli_fetch_assoc($res_pms)) {
    $nama_pemasok = $row_pms['nama'];
}

// Query laporan pembelian
$query = "SELECT 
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
          WHERE n.kdPemasok = '$kd_pemasok'
            AND n.tgl >= '$tgl_awal'
            AND n.tgl <= '$tgl_akhir'
          ORDER BY n.tgl ASC, n.noNota ASC";

$result = mysqli_query($invconnect, $query);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Hitung total
$total_akhir = 0;
foreach ($data as $r) {
    $total_akhir += ($r['HB'] * $r['JML']) - $r['PTG'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian - <?= tanggal_indonesia1($tgl_awal); ?> s/d <?= tanggal_indonesia1($tgl_akhir); ?></title>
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
            color: #2980b9;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }
        .info {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #2980b9;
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
            background: #2980b9;
            color: white;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-akhir {
            background: #2980b9;
            color: white;
            font-size: 24px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin: 30px 0;
            font-weight: bold;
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

<h2>LAPORAN PEMBELIAN BARANG</h2>
<div class="subtitle">
    SISTEM INVENTORY GUDANG ZAIN<br>
    <em>Periode: <?= tanggal_indonesia1($tgl_awal); ?> s/d <?= tanggal_indonesia1($tgl_akhir); ?></em>
</div>

<div class="info">
    <strong>Pemasok:</strong> <?= htmlspecialchars($nama_pemasok); ?><br>
    <strong>Periode:</strong> <?= tanggal_indonesia1($tgl_awal); ?> — <?= tanggal_indonesia1($tgl_akhir); ?>
</div>

<?php if ($data): ?>
    <table class="gridtable">
        <thead>
            <tr>
                <th width="40">#</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Jumlah</th>
                <th>Potongan</th>
                <th>Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $r): 
                $subtotal = ($r['HB'] * $r['JML']) - $r['PTG'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $r['NN']; ?></td>
                    <td><?= tanggal_indonesia1($r['TGL']); ?></td>
                    <td><?= htmlspecialchars($r['NB']); ?></td>
                    <td class="text-right">Rp <?= number_format($r['HB'], 0, '', '.'); ?></td>
                    <td class="text-center"><?= $r['JML']; ?></td>
                    <td class="text-right">Rp <?= number_format($r['PTG'], 0, '', '.'); ?></td>
                    <td class="text-right"><strong>Rp <?= number_format($subtotal, 0, '', '.'); ?></strong></td>
                    <td><?= htmlspecialchars($r['KET']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background:#a9d5f4; font-weight:bold; font-size:18px;">
                <td colspan="7" class="text-right">TOTAL AKHIR</td>
                <td class="text-right">Rp <?= number_format($total_akhir, 0, '', '.'); ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="total-akhir">
        TOTAL PEMBELIAN PERIODE INI:<br>
        Rp <?= number_format($total_akhir, 0, '', '.'); ?>
    </div>

    <div class="footer">
        Dicetak pada: <?= date('d-m-Y H:i:s'); ?> | Sistem Inventory Gudang Zain
    </div>

    <div class="text-center no-print" style="margin-top:40px;">
        <button onclick="window.print()" class="btn btn-success">Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-default">Tutup</button>
    </div>

<?php else: ?>
    <div style="text-align:center; padding:60px; background:#fff3cd; border:1px solid #ffeaa7; border-radius:10px; margin:50px;">
        <h3>Tidak Ada Data Pembelian</h3>
        <p>Pada periode <strong><?= tanggal_indonesia1($tgl_awal); ?> s/d <?= tanggal_indonesia1($tgl_akhir); ?></strong><br>
        untuk pemasok <strong><?= htmlspecialchars($nama_pemasok); ?></strong></p>
    </div>
<?php endif; ?>

</body>
</html>