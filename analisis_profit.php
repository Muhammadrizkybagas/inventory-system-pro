<?php
require_once('Connections/invconnect.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Menghitung Laba: (Jual * Jumlah - Potongan) - (Beli * Jumlah)
$query_summary = "SELECT 
                    SUM(j.jml * b.hrgJual - j.potongan) as total_revenue,
                    SUM(j.jml * b.hrgBeli) as total_cogs
                  FROM pbnotajual j
                  JOIN pbbarang b ON j.kdBrg = b.kode";
$res_summary = mysqli_query($invconnect, $query_summary);
$data_sum = mysqli_fetch_assoc($res_summary);

$total_revenue = $data_sum['total_revenue'] ?? 0;
$total_modal   = $data_sum['total_cogs'] ?? 0;
$total_profit  = $total_revenue - $total_modal;

// Tren 6 Bulan Terakhir
$query_trend = "SELECT 
                    DATE_FORMAT(j.tgl, '%M %Y') as bulan,
                    SUM((j.jml * b.hrgJual - j.potongan) - (j.jml * b.hrgBeli)) as laba_bersih
                FROM pbnotajual j
                JOIN pbbarang b ON j.kdBrg = b.kode
                GROUP BY DATE_FORMAT(j.tgl, '%Y-%m')
                ORDER BY j.tgl ASC LIMIT 6";
$res_trend = mysqli_query($invconnect, $query_trend);
$label_chart = [];
$data_chart  = [];
while($row = mysqli_fetch_assoc($res_trend)) {
    $label_chart[] = $row['bulan'];
    $data_chart[]  = $row['laba_bersih'];
}

// Brang Paling Untung
$query_top_items = "SELECT 
                        b.nmBrg, 
                        SUM((j.jml * b.hrgJual - j.potongan) - (j.jml * b.hrgBeli)) as profit_item
                    FROM pbnotajual j
                    JOIN pbbarang b ON j.kdBrg = b.kode
                    GROUP BY b.kode
                    ORDER BY profit_item DESC LIMIT 5";
$res_top = mysqli_query($invconnect, $query_top_items);
?>

<div class="container-fluid px-4 py-5 module-container">
    <div class="mb-5">
        <h1 class="display-6 fw-bold text-white"><i class="bi bi-graph-up-arrow me-3 text-cyan-glow"></i>Analisis Profitabilitas</h1>
        <p class="text-purple-200 fs-5">Pantau performa keuangan dan margin keuntungan.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 border-start border-4 border-info">
                <small class="text-white-50 text-uppercase ls-1 fw-bold">Total Penjualan (Omzet)</small>
                <h2 class="text-white fw-bold mt-2">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h2>
                <div class="progress mt-3 bg-dark bg-opacity-50" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: 100%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 border-start border-4 border-warning">
                <small class="text-white-50 text-uppercase ls-1 fw-bold">Modal Barang (HPP)</small>
                <h2 class="text-white fw-bold mt-2">Rp <?= number_format($total_modal, 0, ',', '.') ?></h2>
                <div class="progress mt-3 bg-dark bg-opacity-50" style="height: 6px;">
                    <div class="progress-bar bg-warning" style="width: 70%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 border-start border-4 border-success shadow-lg">
                <small class="text-white-50 text-uppercase ls-1 fw-bold">Laba Bersih (Profit)</small>
                <h1 class="text-success-glow fw-bold mt-2">Rp <?= number_format($total_profit, 0, ',', '.') ?></h1>
                <p class="text-success small mb-0"><i class="bi bi-caret-up-fill"></i> Margin: <?= ($total_revenue > 0) ? round(($total_profit/$total_revenue)*100, 1) : 0 ?>% dari Omzet</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <h5 class="text-white mb-4"><i class="bi bi-activity me-2 text-cyan-glow"></i>Tren Pertumbuhan Laba</h5>
                <canvas id="profitChart" style="max-height: 350px;"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="text-white mb-4"><i class="bi bi-trophy me-2 text-warning"></i>Produk Paling Menguntungkan</h5>
                <div class="list-group list-group-flush bg-transparent">
                    <?php 
                    $rank = 1;
                    while($top = mysqli_fetch_assoc($res_top)): ?>
                    <div class="list-group-item bg-transparent text-white border-white border-opacity-10 px-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-purple me-2"><?= $rank++ ?></span>
                                <span><?= htmlspecialchars($top['nmBrg']) ?></span>
                            </div>
                            <span class="fw-bold text-success-glow">+<?= number_format($top['profit_item'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="mt-4 text-center">
                    <a href="page.php?modul=show_brg" class="btn btn-sm btn-outline-light rounded-pill px-3">Lihat Semua Stok</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('profitChart').getContext('2d');

// Gradient Effect for Line Chart
let gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(0, 230, 195, 0.4)');
gradient.addColorStop(1, 'rgba(0, 230, 195, 0)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($label_chart) ?>,
        datasets: [{
            label: 'Laba Bersih (Rp)',
            data: <?= json_encode($data_chart) ?>,
            borderColor: '#00e6c3',
            backgroundColor: gradient,
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(255,255,255,0.05)' },
                ticks: { color: 'rgba(255,255,255,0.5)' }
            },
            x: {
                grid: { display: false },
                ticks: { color: 'rgba(255,255,255,0.5)' }
            }
        }
    }
});
</script>

<style>
    .text-success-glow { color: #2ecc71; text-shadow: 0 0 15px rgba(46,204,113,0.5); }
    .ls-1 { letter-spacing: 1px; }
    .bg-purple { background-color: #6a11cb; }
    .glass-card { 
        background: rgba(255, 255, 255, 0.04); 
        backdrop-filter: blur(12px); 
        border: 1px solid rgba(255,255,255,0.1); 
        border-radius: 24px;
    }
</style>