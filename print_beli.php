<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$noNota = isset($_GET['noNota']) ? mysqli_real_escape_string($invconnect, $_GET['noNota']) : "";

if (empty($noNota)) { die("Nota tidak ditemukan!"); }

// Query Detail Pembelian
$query = "SELECT n.noNota, n.tgl, n.jml, n.potongan, n.ket, b.nmBrg, b.hrgBeli, p.nama AS NP, p.alamat AS ALAMAT
          FROM pbnotabeli n
          LEFT JOIN pbbarang b ON n.kdBrg = b.kode
          LEFT JOIN pbpemasok p ON n.kdPemasok = p.kode
          WHERE n.noNota = '$noNota'";

$result = mysqli_query($invconnect, $query);
$data_nota = mysqli_fetch_all($result, MYSQLI_ASSOC);

$total_akhir = 0;
foreach ($data_nota as $r) {
    $total_akhir += ($r['hrgBeli'] * $r['jml']) - $r['potongan'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Beli - <?= $noNota ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background: #fff; color: #000; }
        .container { max-width: 800px; margin: auto; border: 1px solid #ddd; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border-bottom: 1px solid #eee; padding: 10px; text-align: left; }
        th { background: #f9f9f9; border-top: 2px solid #000; border-bottom: 2px solid #000; }
        .text-right { text-align: right; }
        .grand-total { font-weight: bold; font-size: 18px; border-top: 2px solid #000; }
        @media print { .no-print { display: none; } .container { border: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h2>BUKTI PEMBELIAN BARANG (MASUK)</h2>
            <p>Sistem Inventory - Toko Zain</p>
        </div>
        <table style="border:none; margin-bottom: 10px; width: 100%;">
            <tr>
                <td><strong>No. Nota:</strong> <?= $noNota ?></td>
                <td style="text-align:right;"><strong>Pemasok:</strong> <?= $data_nota[0]['NP'] ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($data_nota[0]['tgl'])) ?></td>
                <td style="text-align:right;"><strong>Alamat:</strong> <?= $data_nota[0]['ALAMAT'] ?? '-' ?></td>
            </tr>
        </table>
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th class="text-right">Harga Beli</th>
                    <th style="text-align:center">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_nota as $r): $sub = ($r['hrgBeli'] * $r['jml']) - $r['potongan']; ?>
                <tr>
                    <td><?= $r['nmBrg'] ?></td>
                    <td class="text-right"><?= number_format($r['hrgBeli']) ?></td>
                    <td style="text-align:center"><?= $r['jml'] ?></td>
                    <td class="text-right"><?= number_format($sub) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="grand-total">
                    <td colspan="3" class="text-right">TOTAL PEMBELIAN</td>
                    <td class="text-right">Rp <?= number_format($total_akhir) ?></td>
                </tr>
            </tbody>
        </table>
        <p><strong>Keterangan:</strong> <?= $data_nota[0]['ket'] ?: '-' ?></p>
        <div style="margin-top: 50px; display: flex; justify-content: space-between; text-align:center;">
            <div>Hormat Kami,<br><br><br>( Pemasok )</div>
            <div>Penerima Gudang,<br><br><br>( .................... )</div>
        </div>
    </div>
    <div class="no-print" style="position:fixed; bottom:20px; right:20px;">
        <button onclick="window.print()" style="padding:10px; background:#27ae60; color:#fff; border:none; border-radius:5px; cursor:pointer;">Cetak Ulang</button>
        <button onclick="window.close()" style="padding:10px; border:1px solid #ccc; border-radius:5px; cursor:pointer;">Tutup</button>
    </div>
</body>
</html>