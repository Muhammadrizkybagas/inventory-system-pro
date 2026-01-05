<?php 
require_once('Connections/invconnect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Pastikan ada parameter kode
if (!isset($_GET['kode']) || empty($_GET['kode'])) {
    echo "<div class='alert alert-danger'>Kode barang tidak ditemukan!</div>";
    exit();
}

$kode = mysqli_real_escape_string($invconnect, $_GET['kode']);

// Ambil data barang
$query  = "SELECT kode, nmBrg, hrgBeli, hrgJual, stock FROM pbbarang WHERE kode = '$kode' LIMIT 1";
$result = mysqli_query($invconnect, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>Barang dengan kode <strong>$kode</strong> tidak ditemukan!</div>";
    exit();
}

$row = mysqli_fetch_assoc($result);

$editFormAction = $_SERVER['PHP_SELF'] . "?kode=" . urlencode($kode);

// Proses update harga
if (isset($_POST["MM_update"]) && $_POST["MM_update"] == "form1") {

    $hrgBeli = (int)$_POST['hrgBeli'];
    $hrgJual = (int)$_POST['hrgJual'];

    if ($hrgBeli <= 0 || $hrgJual <= 0) {
        echo "<script>alert('Harga tidak boleh nol atau negatif!'); history.back();</script>";
        exit();
    }

    $updateSQL = "UPDATE pbbarang 
                  SET hrgBeli = $hrgBeli, 
                      hrgJual = $hrgJual,
                      tgl_robah = NOW()
                  WHERE kode = '$kode' 
                  LIMIT 1";

    $Result1 = mysqli_query($invconnect, $updateSQL);

    if ($Result1) {
        echo "<script>
                alert('Harga barang berhasil diperbarui!');
                window.location='page.php?modul=show_stock';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal update harga: " . addslashes(mysqli_error($invconnect)) . "');</script>";
    }
}

pbtitle('Penyesuaian Harga Barang');
?>

<div class="alert alert-info">
    Hanya <strong>Harga Beli</strong> dan <strong>Harga Jual</strong> yang dapat diubah.<br>
    Stok hanya berubah otomatis melalui transaksi Pembelian/Penjualan.
</div>

<form class="well" action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
    <table class="table table-hover">
        <tr>
            <td style="width:150px;"><strong>Kode Barang</strong></td>
            <td><strong><?php echo htmlspecialchars($row['kode']); ?></strong></td>
        </tr>
        <tr>
            <td><strong>Nama Barang</strong></td>
            <td><strong><?php echo htmlspecialchars($row['nmBrg']); ?></strong></td>
        </tr>
        <tr>
            <td><strong>Harga Beli</strong></td>
            <td>
                <input type="number" min="1" class="form-control" name="hrgBeli" id="hrgBeli"
                       value="<?php echo $row['hrgBeli']; ?>" required autofocus>
                <small class="text-muted">Hanya angka, tanpa titik/koma</small>
            </td>
        </tr>
        <tr>
            <td><strong>Harga Jual</strong></td>
            <td>
                <input type="number" min="1" class="form-control" name="hrgJual"
                       value="<?php echo $row['hrgJual']; ?>" required>
                <small class="text-muted">Hanya angka, tanpa titik/koma</small>
            </td>
        </tr>
        <tr>
            <td><strong>Stok Saat Ini</strong></td>
            <td>
                <input type="text" class="form-control" name="stock"
                       value="<?php echo $row['stock']; ?>" readonly style="background:#f9f9f9; font-weight:bold;">
                <small class="text-muted">Otomatis dari transaksi</small>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="submit" class="btn btn-success btn-lg">
                    Simpan Perubahan Harga
                </button>
                <button type="button" class="btn btn-default" 
                        onclick="location='page.php?modul=show_stock'">
                    Kembali
                </button>
            </td>
        </tr>
    </table>

    <input type="hidden" name="MM_update" value="form1">
    <input type="hidden" name="kode" value="<?php echo $row['kode']; ?>">
</form>

<?php
mysqli_free_result($result);
?>