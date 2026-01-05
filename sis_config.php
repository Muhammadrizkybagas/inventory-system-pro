<?php
require_once('Connections/invconnect.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi Judul Halaman
function pbtitle(string $title): void
{
    echo "<div class='page-header'>
            <h2><span class='glyphicon glyphicon-list-alt'></span> " . htmlspecialchars($title) . "</h2>
          </div>";
}

// Alert Sukses dan Gagal
function alertYes(string $pesan): void
{
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            <strong>Sukses!</strong> " . htmlspecialchars($pesan) . "
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

function alertNo(string $pesan): void
{
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>Gagal!</strong> " . htmlspecialchars($pesan) . "
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

// Time Indonesia
function tanggal_indonesia1(string $tgl): string
{
    if (!$tgl || $tgl === '0000-00-00' || $tgl === '0000-00-00 00:00:00') {
        return '-';
    }
    return (new DateTime($tgl))->format('d-m-Y');
}

function tanggal_indonesia2(string $tgl): string
{
    if (!$tgl || $tgl === '0000-00-00' || $tgl === '0000-00-00 00:00:00') {
        return '-';
    }
    $date = new DateTime($tgl);
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    return $date->format('d') . ' ' . $bulan[(int)$date->format('n')] . ' ' . $date->format('Y');
}

function format_rupiah(int|float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

if (!function_exists('GetSQLValueString')) {
    function GetSQLValueString(mixed $theValue, string $theType, string $theDefinedValue = "", string $theNotDefinedValue = ""): string
    {
        global $invconnect;

        if (is_string($theValue)) {
            $theValue = trim($theValue);
        }
        $theValue = mysqli_real_escape_string($invconnect, $theValue);

        return match ($theType) {
            "text"     => ($theValue !== "") ? "'" . $theValue . "'" : "NULL",
            "long", "int" => ($theValue !== "") ? (string)intval($theValue) : "NULL",
            "double"   => ($theValue !== "") ? "'" . (string)doubleval($theValue) . "'" : "NULL",
            "date"     => ($theValue !== "") ? "'" . $theValue . "'" : "NULL",
            "defined"  => ($theValue !== "") ? $theDefinedValue : $theNotDefinedValue,
            default    => "NULL",
        };
    }
}
?>