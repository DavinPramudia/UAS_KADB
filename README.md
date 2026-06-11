# Vibe Planning — Dashboard Analitik (PHP 8+)

## Gambaran Umum Proyek

Konversi file `index.html` (Dashboard Analitik Kafe) dari HTML statis ke aplikasi web dinamis berbasis **PHP 8+** dengan koneksi database **MySQL via PDO**. Data yang sebelumnya di-hardcode di JavaScript akan diambil dari database secara real-time.

---

## Tech Stack

| Komponen     | Teknologi                        |
|--------------|----------------------------------|
| Backend      | PHP 8.2+                         |
| Database     | MySQL (via PDO)                  |
| Frontend     | Bootstrap 5.3, Chart.js, Font Awesome 6 |
| Server Lokal | XAMPP (Apache + MySQL)           |
| Font         | Google Fonts — Poppins           |

---

## Konfigurasi Database

```
Host     : localhost
Database : db_kabd
Username : root
Password : (kosong / "")
Charset  : utf8mb4
```

---

## Struktur Folder Proyek

```
dashboard_analitik/
│
├── index.php                  ← Halaman utama dashboard (entry point)
├── config/
│   └── database.php           ← Kelas koneksi PDO (singleton pattern)
│
├── src/
│   └── DashboardRepository.php ← Query database untuk semua data KPI & chart
│
├── api/
│   └── dashboard_data.php     ← Endpoint JSON untuk Chart.js (AJAX)
│
├── assets/
│   ├── css/
│   │   └── style.css          ← Custom CSS (dari tag <style> di index.html)
│   └── js/
│       └── charts.js          ← Logika Chart.js (dari tag <script> di index.html)
│
└── README.md                  ← File ini
```

---

## Skema Database

> Tabel `category` dan `product` sudah dibuat di database. Tabel `transaksi`, `detail_transaksi`, dan `pelanggan` akan dibuat pada tahap implementasi.

---

### Tabel yang Sudah Ada

#### Tabel: `category`

Menyimpan kategori produk (misal: Espresso Based, Cold Brew, Pastry, dll.).

```sql
CREATE TABLE category (
    category_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);
```

**Contoh data:**

| category_id | category_name    |
|-------------|------------------|
| 1           | Espresso Based   |
| 2           | Cold Brew        |
| 3           | Manual Brew      |
| 4           | Pastry           |
| 5           | Non-Coffee       |

---

#### Tabel: `product`

Menyimpan data produk beserta harga jual, harga pokok, dan kategorinya.

```sql
CREATE TABLE product (
    product_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(100) NOT NULL,
    unit_price    DECIMAL(10, 2) NOT NULL,   -- Harga jual ke pelanggan
    unit_cost     DECIMAL(10, 2) NOT NULL,   -- Harga pokok / HPP
    category_id   INT UNSIGNED NOT NULL,
    FOREIGN KEY (category_id) REFERENCES category(category_id)
);
```

**Relasi:** `product.category_id` → `category.category_id`

**Contoh data:**

| product_id | product_name     | unit_price | unit_cost | category_id |
|------------|------------------|------------|-----------|-------------|
| 1          | Americano        | 25000      | 8000      | 1           |
| 2          | Nitro Cold Brew  | 35000      | 12000     | 2           |
| 3          | Croissant        | 22000      | 9000      | 4           |

---

### Tabel yang Akan Dibuat

#### Tabel: `pelanggan`

```sql
CREATE TABLE pelanggan (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### Tabel: `transaksi`

```sql
CREATE TABLE transaksi (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT UNSIGNED NOT NULL,
    tanggal      DATE NOT NULL,
    total_harga  DECIMAL(12, 2) NOT NULL,
    metode_bayar ENUM('QRIS','E-Wallet','Debit','Cash','Kredit') NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
);
```

#### Tabel: `detail_transaksi`

```sql
CREATE TABLE detail_transaksi (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT UNSIGNED NOT NULL,
    product_id   INT UNSIGNED NOT NULL,       -- Relasi ke tabel product
    jumlah       INT NOT NULL,
    harga_satuan DECIMAL(10, 2) NOT NULL,
    subtotal     DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id),
    FOREIGN KEY (product_id)   REFERENCES product(product_id)
);
```

---

### Relasi Antar Tabel (ERD Ringkas)

```
category ──< product ──< detail_transaksi >── transaksi >── pelanggan
```

| Relasi | Keterangan |
|--------|-----------|
| `category` → `product` | 1 kategori punya banyak produk |
| `product` → `detail_transaksi` | 1 produk bisa muncul di banyak detail transaksi |
| `transaksi` → `detail_transaksi` | 1 transaksi punya banyak item |
| `pelanggan` → `transaksi` | 1 pelanggan bisa punya banyak transaksi |

---

## Rencana File — Detail Implementasi

---

### 1. `config/database.php` — Koneksi PDO

**Tujuan:** Menyediakan satu koneksi database yang bisa dipakai di seluruh aplikasi (Singleton Pattern sederhana).

**Isi:**
- Konstanta konfigurasi: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
- Class `Database` dengan method `getConnection()` yang mengembalikan object `PDO`
- Opsi PDO yang diterapkan:
  - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` — lempar exception saat error (bukan diam-diam gagal)
  - `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` — hasil query berupa array associative
  - `PDO::ATTR_EMULATE_PREPARES => false` — gunakan prepared statement asli dari MySQL
- Tangkap `PDOException` dan tampilkan pesan error yang ramah (tanpa expose detail teknis ke user)

```php
// Contoh penggunaan:
$pdo = Database::getConnection();
```

---

### 2. `src/DashboardRepository.php` — Query Database

**Tujuan:** Memisahkan logika query dari tampilan (separation of concerns). Semua query SQL ada di sini.

**Method yang dibuat:**

| Method | Query | Return |
|--------|-------|--------|
| `getTotalPenjualan()` | `SUM(total_harga)` dari `transaksi` | `string` (format Rupiah) |
| `getTotalKategori()` | `COUNT(category_id)` dari `category` | `int` |
| `getTotalTransaksi()` | `COUNT(id)` dari `transaksi` | `int` |
| `getTrenBulanan()` | `SUM(total_harga)` GROUP BY `MONTH(tanggal)` | `array` [labels, data] |
| `getPenjualanPerKategori()` | JOIN `category` → `product` → `detail_transaksi`, `SUM(subtotal)` GROUP BY `category_name` | `array` [labels, data] |
| `getJumlahProdukPerKategori()` | `COUNT(product_id)` GROUP BY `category_name` via JOIN `category` ← `product` | `array` [labels, data] |

**Best practice yang diterapkan:**
- Semua query menggunakan **Prepared Statement** dengan `$pdo->prepare()` dan `execute()`
- Tidak ada string SQL yang digabung langsung dengan input user (mencegah SQL Injection)
- Setiap method punya type hint parameter dan return type yang jelas

---

### 3. `api/dashboard_data.php` — JSON Endpoint

**Tujuan:** Menyediakan data dalam format JSON untuk dikonsumsi Chart.js via AJAX (opsional, sebagai alternatif render langsung di PHP).

**Isi:**
- Set header `Content-Type: application/json`
- Panggil semua method dari `DashboardRepository`
- Encode hasilnya dengan `json_encode()` dan kirim ke browser
- Tangani error dengan HTTP status code yang tepat (`500` jika koneksi gagal)

**Contoh response:**

```json
{
  "kpi": {
    "total_penjualan": "Rp 70.353.000",
    "total_pelanggan": 50,
    "total_transaksi": 1000
  },
  "tren_bulanan": {
    "labels": ["Januari", "Februari", "Maret", "April", "Mei"],
    "data": [17520900, 16361900, 18340500, 17176700, 953000]
  },
  "kategori": {
    "labels": ["Bottled Coffee", "Cold Brew", "..."],
    "data": [4839500, 8124300, "..."]
  },
  "pembayaran": {
    "labels": ["QRIS", "E-Wallet", "Debit", "Cash", "Kredit"],
    "data": [366, 212, 195, 141, 86]
  }
}
```

---

### 4. `index.php` — Halaman Utama

**Tujuan:** Menggantikan `index.html` dengan versi dinamis yang mengambil data dari database.

**Alur kerja:**
1. `require_once` file `config/database.php` dan `src/DashboardRepository.php`
2. Buat instance `DashboardRepository` dan panggil semua method-nya
3. Simpan hasil ke variabel PHP (`$totalPenjualan`, `$trenBulanan`, dll.)
4. Render HTML dengan menyisipkan variabel PHP ke dalam template Bootstrap 5
5. Data untuk chart dikirim ke JavaScript menggunakan `json_encode()` yang di-embed di dalam tag `<script>`

**Teknik render data ke Chart.js:**

```php
// Di bagian <script> di index.php
const dashboardData = <?= json_encode($chartData, JSON_NUMERIC_CHECK) ?>;
```

**Fitur tambahan di index.php vs index.html:**
- KPI cards menampilkan data real dari database (bukan hardcode)
- Angka mata uang diformat dengan `number_format()` untuk tampilan Rupiah
- Penanganan error: jika database tidak tersambung, tampilkan halaman error yang bersih

---

### 5. `assets/css/style.css` — Custom Styling

Dipindahkan dari tag `<style>` di `index.html` ke file CSS terpisah. Tidak ada perubahan visual, hanya pemisahan concerns:

- Styling sidebar, card hover effect
- `.kpi-icon` positioning
- `.chart-container` height

---

### 6. `assets/js/charts.js` — Logika Chart.js

Dipindahkan dari tag `<script>` di `index.html` ke file JS terpisah.

**Perubahan dari versi HTML statis:**
- Variabel `dashboardData` tidak lagi di-hardcode di dalam file ini
- File `index.php` yang meng-inject data via `json_encode()` ke variabel global sebelum file ini di-load
- Logika inisialisasi ketiga chart (Line, Bar Horizontal, Doughnut) tetap sama

---

## Urutan Pengerjaan (Step-by-Step)

```
Step 1 — Buat database & tabel di phpMyAdmin
          ↓
Step 2 — Buat config/database.php (koneksi PDO)
          ↓
Step 3 — Buat src/DashboardRepository.php (semua query)
          ↓
Step 4 — Buat assets/css/style.css (pindah dari <style>)
          ↓
Step 5 — Buat assets/js/charts.js (pindah dari <script>)
          ↓
Step 6 — Buat index.php (gabungkan semua, replace index.html)
          ↓
Step 7 — (Opsional) Buat api/dashboard_data.php untuk AJAX
          ↓
Step 8 — Test di browser: localhost/dashboard_analitik/
```

---

## Catatan Best Practice yang Diterapkan

| # | Praktik | Penjelasan Singkat |
|---|---------|-------------------|
| 1 | **PDO Prepared Statements** | Semua query pakai `prepare()` + `execute()` — aman dari SQL Injection |
| 2 | **Separation of Concerns** | HTML di `.php`, query di `Repository`, config di `config/` |
| 3 | **PDO Exception Handling** | Error database ditangkap dengan `try/catch PDOException` |
| 4 | **No Direct `$_GET`/`$_POST` in SQL** | Input user selalu divalidasi sebelum masuk query |
| 5 | **`json_encode()` untuk bridge PHP→JS** | Data dikirim ke Chart.js tanpa menaruh PHP logic di dalam JS |
| 6 | **Charset `utf8mb4`** | Mendukung karakter Unicode penuh termasuk emoji |
| 7 | **Bootstrap 5 Responsive Grid** | Layout `col-md-4`, `col-md-8`, `col-md-12` otomatis stack di mobile |
| 8 | **`number_format()` untuk Rupiah** | Format angka konsisten: `Rp 70.353.000` |

---

## Tampilan index.php (Final)

- Header dengan ikon `fa-mug-hot` dan judul "Dashboard Analytics"
- 3 KPI Cards:
  - **Total Penjualan** (biru) — dari tabel `transaksi`
  - **Total Kategori** (hijau) — dari tabel `category` *(berubah dari Total Pelanggan)*
  - **Total Transaksi** (kuning) — dari tabel `transaksi`
- Line Chart: Tren Penjualan Bulanan
- Doughnut Chart: **Produk Berdasarkan Kategori** *(berubah dari Metode Pembayaran)*
- Horizontal Bar Chart: Penjualan per Kategori Produk
- Font Poppins, Bootstrap 5, Font Awesome 6
- Efek hover card (`transform: translateY(-5px)`)
- Fully responsive di semua ukuran layar (mobile, tablet, desktop)
