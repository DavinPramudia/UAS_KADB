<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/DashboardRepository.php';

$pdo        = Database::getConnection();
$repository = new DashboardRepository($pdo);

// Variabel untuk menampilkan total
$totalTransaksi  = $repository->getTotalTransaksi();
$totalPendapatan   = $repository->getTotalPendapatan();
$totalPelanggan   = $repository->getTotalPelanggan();
$totalProdukTerjual   = $repository->getTotalProdukTerjual();

//  Variable untuk menampilkan data ke grafik
$PenjualanPerBulan = $repository->getPenjualanPerBulan();
$PenjualanPerKategori = $repository->getPenjualanPerKategory();
$Top5ProdukTerlaris = $repository->getTop5ProdukTerlaris();
$Top5KotaTransaksiTertinggi = $repository->getTop5KotaTransaksiTertinggi();
$PenjualanPerSales = $repository->getPenjualanPerSales();



$chartData = [
    'penjualan_bulan'   => $PenjualanPerBulan,
    'penjualan_kategori'   => $PenjualanPerKategori,
    'top5_produk_terlaris'   => $Top5ProdukTerlaris,
    'top5_kota_transaksi_tertinggi'   => $Top5KotaTransaksiTertinggi,
    'penjualan_per_sales'   => $PenjualanPerSales,
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Analitik BY DAVIN PRAMUDIA - 1102311023</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <main class="col-md-12 ms-sm-auto px-md-4">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h5"><i class="fas fa-dashboard me-2"></i> Dashboard Analytics By Davin Pramudia & Okki Darmawan</h1>
                </div>

                <!-- Section A: KPI Cards -->
                <div class="row mb-4">

                    <!-- Total Transaksi -->
                    <div class="col-sm-3 col-md-3 mb-3">
                        <div class="card bg-info text-white p-3 h-100">
                            <div class="card-body position-relative">
                                <h6 class="card-title">Total Transaksi</h6>
                                <h2 class="fw-bold"><?= number_format($totalTransaksi, 0, ',', '.') ?></h2>
                                <i class="fas fa-exchange-alt kpi-icon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Pendapatan -->
                    <div class="col-sm-3 col-md-3 mb-3">
                        <div class="card bg-success text-white p-3 h-100">
                            <div class="card-body position-relative">
                                <h6 class="card-title">Total Pendapatan</h6>
                                <h2 class="fw-bold">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                                <i class="fas fa-money-bill-wave kpi-icon"></i>
                            </div>
                        </div>
                    </div> 
                    
                    <!-- Total Pelanggan -->
                    <div class="col-sm-3 col-md-3 mb-3">
                        <div class="card bg-warning text-white p-3 h-100">
                            <div class="card-body position-relative">
                                <h6 class="card-title">Total Pelanggan</h6>
                                <h2 class="fw-bold"><?= number_format($totalPelanggan, 0, ',', '.') ?></h2>
                                <i class="fas fa-users kpi-icon"></i>
                            </div>
                        </div>
                    </div>     

                    <!-- Total Produk Terjual -->
                    <div class="col-sm-3 col-md-3 mb-3">
                        <div class="card bg-primary text-white p-3 h-100">
                            <div class="card-body position-relative">
                                <h6 class="card-title">Total Produk Terjual</h6>
                                <h2 class="fw-bold"><?= number_format($totalProdukTerjual, 0, ',', '.') ?></h2>
                                <i class="fas fa-boxes kpi-icon"></i>
                            </div>
                        </div>
                    </div>     
                    
                </div>


                <!-- Section B: MIX -->
                <div class="row">
                <!-- kiri -->
                    <!-- Penjualan per Bulan (Vertical Bar Chart) -->
                    <div class="col-md-9 mb-4">
                        <div class="card p-4">
                            <h6 class="mb-4">Total Penjualan per Bulan</h6>
                            <div class="chart-container" style="height: 350px;">
                                <canvas id="penjualanPerBulan"></canvas>
                            </div>
                        </div> 
                    </div>

                    <!-- kanan -->
                    <div class="col-md-3 mb-4 d-flex justify-content-center flex-column">
                    <!-- Top 5 Produk Terlaris (Doughnut Chart) -->
                        <div class="card p-4 h-100">
                            <h6 class="mb-4">Top 5 Produk Terlaris</h6>
                            <div class="chart-container">
                                <canvas id="top5ProdukTerlarisChart"></canvas>
                            </div>
                        </div>
                    </div> 

                </div>    

                <!-- Section C: MIX -->
                <div class="row">
                <!-- kiri -->
                    <!-- Penjualan per Kategori (Vertical Bar Chart) -->
                    <div class="col-md-9 mb-4">
                        <div class="card p-4">
                            <h6 class="mb-4">Total Penjualan per Kategori</h6>
                            <div class="chart-container" style="height: 350px;">
                                <canvas id="penjualanPerKategori"></canvas>
                            </div>
                        </div> 
                    </div>

                    <!-- kanan -->
                    <div class="col-md-3 mb-4 d-flex justify-content-center flex-column">
                    <!-- Top 5 Kota Transaksi Tertinggi (Doughnut Chart) -->
                        <div class="card p-4 h-100">
                            <h6 class="mb-4">Top 5 Kota Transaksi Tertinggi</h6>
                            <div class="chart-container">
                                <canvas id="top5KotaTransaksiTertinggiChart"></canvas>
                            </div>
                        </div>
                    </div> 

                </div>    
                
                <!-- Section D: MIX -->
                <div class="row">
                <!-- kiri -->
                    <!-- Penjualan per Sales (Vertical Bar Chart) -->
                    <div class="col-md-9 mb-4">
                        <div class="card p-4">
                            <h6 class="mb-4">Total Penjualan per Sales</h6>
                            <div class="chart-container" style="height: 350px;">
                                <canvas id="penjualanPerSales"></canvas>
                            </div>
                        </div> 
                    </div>

                    <!-- kanan -->
                    <div class="col-md-3 mb-4 d-flex flex-column">
                        <div class="card p-3 h-100">
                            <h6 class="mb-3">🏆 Ranking Sales</h6>
                            <?php
                            $medal = ['🥇','🥈','🥉'];
                            $no = 0;
                            ?>
                            <?php foreach ($PenjualanPerSales['labels'] as $i => $sales): ?>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <div style="font-size: 14px;">
                                        <?= $medal[$no] ?? ($no+1) ?> <?= $sales ?>
                                    </div>
                                    <div style="font-size: 12px;" class="text-muted">
                                        Rp <?= number_format($PenjualanPerSales['data'][$i]) ?>
                                    </div>
                                </div>
                            <?php $no++; endforeach; ?>
                        </div>
                    </div> 

                </div>     

                
            </main>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Inject data PHP ke JavaScript -->
    <script>
        const dashboardData = <?= json_encode($chartData, JSON_NUMERIC_CHECK | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <!-- Logic Chart -->
    <script src="assets/js/charts.js"></script>
</body>

</html>
