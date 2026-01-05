<?php 
require_once('Connections/invconnect.php');
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Mengambil No Nota dari URL (GET) agar Pop-up bekerja maksimal
$noNota = isset($_GET['noNota']) ? mysqli_real_escape_string($invconnect, $_GET['noNota']) : "";

if (empty($noNota)) { 
    die("<div style='text-align:center; padding:50px; font-family:Arial;'><h2>Nota Tidak Ditemukan!</h2></div>"); 
}

// Query Detail Penjualan
$query = "SELECT j.noNota, j.tgl, j.jml, j.potongan, j.ket, 
                 b.nmBrg, b.hrgJual, 
                 p.nama AS NP, p.alamat AS ALAMAT
          FROM pbnotajual j
          LEFT JOIN pbbarang b ON j.kdBrg = b.kode
          LEFT JOIN pbpelanggan p ON j.kdPelanggan = p.kode
          WHERE j.noNota = '$noNota'";

$result = mysqli_query($invconnect, $query);
$data_nota = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (!$data_nota) {
    die("<div style='text-align:center; padding:50px; font-family:Arial;'><h2>Data Nota Kosong!</h2></div>");
}

$total_akhir = 0;
foreach ($data_nota as $r) {
    $total_akhir += ($r['hrgJual'] * $r['jml']) - $r['potongan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota Jual - <?= $noNota ?></title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 20px; 
            background: #fff; 
            color: #000; 
            line-height: 1.4;
        }
        .container { 
            max-width: 800px; 
            margin: auto; 
            border: 1px solid #ddd; 
            padding: 30px; 
            position: relative;
        }
        .header { 
            text-align: center; 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
        }
        .header h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 14px; }
        .info-table td { padding: 3px 0; }
        
        table.gridtable { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
        }
        table.gridtable th { 
            border-top: 2px solid #000; 
            border-bottom: 2px solid #000; 
            padding: 10px 5px; 
            text-align: left; 
            background: #f9f9f9; 
        }
        table.gridtable td { 
            border-bottom: 1px solid #eee; 
            padding: 10px 5px; 
        }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .grand-total { 
            font-weight: bold; 
            font-size: 18px; 
            border-top: 2px solid #000; 
            background: #f9f9f9 !important;
        }
        
        .footer { 
            margin-top: 50px; 
            display: flex; 
            justify-content: space-between; 
            text-align: center; 
        }
        .signature { width: 200px; }
        
        .no-print { 
            position: fixed; 
            bottom: 20px; 
            right: 20px; 
            background: #fff; 
            padding: 10px; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid #ccc;
        }
        .btn-print { background: #27ae60; color: #fff; border: none; }

        @media print { 
            .no-print { display: none; } 
            .container { border: none; width: 100%; max-width: 100%; padding: 0; } 
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container">
        <div class="header">
            <h2>NOTA PENJUALAN BARANG</h2>
            <p style="margin: 5px 0;">Sistem Inventory - Toko Zain</p>
        </div>

        <table class="info-table">
            <tr>
                <td width="15%"><strong>No. Nota</strong></td>
                <td width="35%">: <?= $noNota ?></td>
                <td width="15%"><strong>Pelanggan</strong></td>
                <td width="35%">: <?= htmlspecialchars($data_nota[0]['NP'] ?? 'Umum') ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td>: <?= date('d/m/Y', strtotime($data_nota[0]['tgl'])) ?></td>
                <td><strong>Alamat</strong></td>
                <td>: <?= htmlspecialchars($data_nota[0]['ALAMAT'] ?? '-') ?></td>
            </tr>
        </table>

        <table class="gridtable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="45%">Nama Barang</th>
                    <th width="15%" class="text-right">Harga Jual</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="25%" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($data_nota as $r): 
                    $subtotal = ($r['hrgJual'] * $r['jml']) - $r['potongan'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['nmBrg']) ?></td>
                    <td class="text-right"><?= number_format($r['hrgJual'], 0, ',', '.') ?></td>
                    <td class="text-center"><?= $r['jml'] ?></td>
                    <td class="text-right"><?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="grand-total">
                    <td colspan="4" class="text-right">TOTAL PENJUALAN</td>
                    <td class="text-right">Rp <?= number_format($total_akhir, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <p><strong>Keterangan:</strong> <?= htmlspecialchars($data_nota[0]['ket'] ?: '-') ?></p>

        <div class="footer">
            <div class="signature">
                <p>Hormat Kami,</p>
                <br><br><br>
                <p>( Kasir / Admin )</p>
            </div>
            <div class="signature">
                <p>Penerima,</p>
                <br><br><br>
                <p>( <?= htmlspecialchars($data_nota[0]['NP'] ?? '....................') ?> )</p>
            </div>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">Cetak Nota</button>
        <button onclick="window.close()" class="btn">Tutup Jendela</button>
    </div>

</body>
</html>