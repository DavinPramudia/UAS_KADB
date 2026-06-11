// 1. Vertical Line Chart — Total Penjualan per Bulan
const ctxPenjualanPerBulan = document.getElementById('penjualanPerBulan').getContext('2d');
new Chart(ctxPenjualanPerBulan, {
    type: 'line',
    data: {
        labels: dashboardData.penjualan_bulan.labels,
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: dashboardData.penjualan_bulan.data,
                backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 205, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(201, 203, 207, 0.2)'
                ],
                borderColor: [
                'rgb(255, 99, 132)',
                'rgb(255, 159, 64)',
                'rgb(255, 205, 86)',
                'rgb(75, 192, 192)',
                'rgb(54, 162, 235)',
                'rgb(153, 102, 255)',
                'rgb(201, 203, 207)'
                ],            
                borderRadius: 5
            }    
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});

// 2. Vertical Bar Chart — Total Penjualan per Kategori
const ctxPenjualanPerKategori = document.getElementById('penjualanPerKategori').getContext('2d');
new Chart(ctxPenjualanPerKategori, {
    type: 'bar',
    data: {
        labels: dashboardData.penjualan_kategori.labels,
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: dashboardData.penjualan_kategori.data,
                backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 205, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(201, 203, 207, 0.2)'
                ],
                borderColor: [
                'rgb(255, 99, 132)',
                'rgb(255, 159, 64)',
                'rgb(255, 205, 86)',
                'rgb(75, 192, 192)',
                'rgb(54, 162, 235)',
                'rgb(153, 102, 255)',
                'rgb(201, 203, 207)'
                ],            
                borderRadius: 5
            }    
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});


// 3. Vertical Bar Chart — Total Penjualan per Sales
const ctxPenjualanPerSales = document.getElementById('penjualanPerSales').getContext('2d');
new Chart(ctxPenjualanPerSales, {
    type: 'bar',
    data: {
        labels: dashboardData.penjualan_per_sales.labels,
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: dashboardData.penjualan_per_sales.data,
                backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 205, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(201, 203, 207, 0.2)'
                ],
                borderColor: [
                'rgb(255, 99, 132)',
                'rgb(255, 159, 64)',
                'rgb(255, 205, 86)',
                'rgb(75, 192, 192)',
                'rgb(54, 162, 235)',
                'rgb(153, 102, 255)',
                'rgb(201, 203, 207)'
                ],            
                borderRadius: 5
            }    
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});


// 1. Pie Chart — Top 5 Produk Terlaris
const ctxTop5ProdukTerlaris = document.getElementById('top5ProdukTerlarisChart').getContext('2d');
new Chart(ctxTop5ProdukTerlaris, {
    type: 'pie',
    data: {
        labels: dashboardData.top5_produk_terlaris.labels.map((v, i) => `${i+1}. ${v}`),
        datasets: [{
            data: dashboardData.top5_produk_terlaris.data,
            backgroundColor: [
                '#2ecc71', '#9b59b6', '#34495e',
                '#f1c40f', '#e74c3c', '#3498db',
                '#e67e22', '#1abc9c', '#e91e63', '#607d8b'
            ],
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, font: { size: 11 } }
            },
            tooltip: {
                callbacks: {
                    label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')} Unit Terjual`
                }
            }
        }
    }
});

// 2. Pie Chart — Top 5 Kota Transaksi Tertinggi
const ctxTop5KotaTransaksiTertinggi = document.getElementById('top5KotaTransaksiTertinggiChart').getContext('2d');
new Chart(ctxTop5KotaTransaksiTertinggi, {
    type: 'pie',
    data: {
        labels: dashboardData.top5_kota_transaksi_tertinggi.labels.map((v, i) => `${i+1}. ${v}`),
        datasets: [{
            data: dashboardData.top5_kota_transaksi_tertinggi.data,
            backgroundColor: [
                '#2ecc71', '#9b59b6', '#34495e',
                '#f1c40f', '#e74c3c', '#3498db',
                '#e67e22', '#1abc9c', '#e91e63', '#607d8b'
            ],
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, font: { size: 11 } }
            },
            tooltip: {
                callbacks: {
                    label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')} Total Transaksi`
                }
            }
        }
    }
});



