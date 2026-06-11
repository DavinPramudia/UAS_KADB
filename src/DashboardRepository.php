<?php

class DashboardRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getTotalTransaksi() : int
    {
        $stmt = $this->pdo->query('SELECT COUNT(id_transaksi) AS total FROM transaksi');
        return (int) $stmt->fetchColumn(); // angka integer 7, 8, 9     
    }

    public function getTotalPendapatan() : int
    {
        $stmt = $this->pdo->query('SELECT SUM(total) AS total FROM transaksi');
        return (int) $stmt->fetchColumn(); // angka integer 7, 8, 9     
    }

    public function getTotalPelanggan() : int
    {
        $stmt = $this->pdo->query('SELECT COUNT(id_pelanggan) AS total FROM pelanggan');
        return (int) $stmt->fetchColumn(); // angka integer 7, 8, 9     
    }

    public function getTotalProdukTerjual() : int
    {
        $stmt = $this->pdo->query('SELECT SUM(jumlah) AS total FROM detail_transaksi');
        return (int) $stmt->fetchColumn(); // angka integer 7, 8, 9     
    }

    public function getPenjualanPerBulan(): array
    {

        $stmt = $this->pdo->query(
            'SELECT DATE_FORMAT(tanggal, "%M-%Y") AS tanggal, COALESCE(SUM(total), 0) AS penjualanperbulan
             FROM transaksi
             GROUP BY YEAR(tanggal), MONTH(tanggal)
             ORDER BY YEAR(tanggal), MONTH(tanggal) ASC'
        );

        $rows   = $stmt->fetchAll();
        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row['tanggal'];
            $data[]   = (int) $row['penjualanperbulan'];
        }

        return ['labels' => $labels, 'data' => $data];
    }
 
    public function getPenjualanPerKategory(): array
    {

        $stmt = $this->pdo->query(
            'SELECT kp.nama_kategori, COALESCE(SUM(t.total), 0) AS penjualanperkategory
             FROM kategori_produk kp
             JOIN produk p ON kp.id_kategori = p.id_kategori
             JOIN detail_transaksi dt ON p.id_produk = dt.id_produk 
             JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
             GROUP BY kp.id_kategori, kp.nama_kategori
             ORDER BY penjualanperkategory DESC' 
        );

        $rows   = $stmt->fetchAll();
        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row['nama_kategori'];
            $data[]   = (int) $row['penjualanperkategory'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function getTop5ProdukTerlaris(): array
    {

        $stmt = $this->pdo->query(
            'SELECT p.nama_produk, COALESCE(SUM(dt.jumlah), 0) AS top5produkterlaris
             FROM produk p
             JOIN detail_transaksi dt ON p.id_produk = dt.id_produk
             GROUP BY p.id_produk, p.nama_produk
             ORDER BY top5produkterlaris DESC
             LIMIT 5' 
        );

        $rows   = $stmt->fetchAll();
        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row['nama_produk'];
            $data[]   = (int) $row['top5produkterlaris'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function getTop5KotaTransaksiTertinggi(): array
    {

        $stmt = $this->pdo->query(
            'SELECT k.nama_kota, COALESCE(COUNT(t.id_transaksi), 0) AS top5kotatransaksitertinggi
             FROM kota k
             JOIN pelanggan p ON k.id_kota = p.id_kota
             JOIN transaksi t ON p.id_pelanggan = t.id_pelanggan
             GROUP BY k.id_kota, k.nama_kota
             ORDER BY top5kotatransaksitertinggi DESC
             LIMIT 5' 
        );

        $rows   = $stmt->fetchAll();
        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row['nama_kota'];
            $data[]   = (int) $row['top5kotatransaksitertinggi'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function getPenjualanPerSales(): array
    {

        $stmt = $this->pdo->query(
            'SELECT s.nama_sales, COALESCE(SUM(t.total), 0) AS penjualanpersales
             FROM sales s
             LEFT JOIN transaksi t ON s.id_sales = t.id_sales
             GROUP BY s.id_sales, s.nama_sales
             ORDER BY penjualanpersales DESC'
        );

        $rows   = $stmt->fetchAll();
        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row['nama_sales'];
            $data[]   = (int) $row['penjualanpersales'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    
}
