# Project PBD — Sistem Manajemen Stok Barang

Aplikasi web berbasis Laravel untuk mengelola persediaan barang, pengadaan, penerimaan, penjualan, dan laporan stok. Proyek ini dikembangkan sebagai pemenuhan tugas mata kuliah **Pemrograman Basis Data**.

---

## Deskripsi Proyek

**Sistem Manajemen Stok Barang** merupakan aplikasi yang dirancang untuk membantu proses pengelolaan persediaan barang secara terstruktur melalui sistem berbasis web.

Aplikasi menyediakan beberapa hak akses pengguna, yaitu Admin, Kasir, dan Gudang. Setiap pengguna memiliki akses sesuai dengan perannya.

Selain menggunakan fitur CRUD pada aplikasi, proyek ini menerapkan komponen basis data MySQL/MariaDB berupa Table, View, Trigger, Stored Procedure, dan Function.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| MySQL/MariaDB | Sistem manajemen basis data |
| Blade | Template engine Laravel |
| Tailwind CSS | Styling antarmuka |
| Vite | Build tool frontend |
| Git & GitHub | Version control dan penyimpanan kode |

## Fitur Aplikasi

### 1. Autentikasi
- Login pengguna.
- Logout pengguna.
- Pembatasan akses berdasarkan role.

### 2. Dashboard
- Dashboard Admin.
- Dashboard Kasir.
- Dashboard Gudang.

### 3. Manajemen Barang
- Menampilkan data barang.
- Menambahkan data barang.
- Mengubah data barang.
- Menghapus data barang.

### 4. Pengadaan Barang
- Menampilkan data pengadaan.
- Membuat transaksi pengadaan barang.

### 5. Penerimaan Barang
- Menampilkan data penerimaan.
- Mencatat penerimaan barang.

### 6. Penjualan
- Menampilkan transaksi penjualan.
- Membuat transaksi penjualan.

### 7. Manajemen Stok
- Menampilkan informasi stok barang.
- Menggunakan data kartu stok untuk pencatatan pergerakan persediaan.

### 8. Laporan
- Laporan stok barang.
- Laporan penjualan.
- Laporan pengadaan.

## Hak Akses Pengguna

| Role | Hak Akses |
|---|---|
| Admin | Dashboard, laporan, manajemen barang, stok, pengadaan, penerimaan, dan penjualan |
| Kasir | Dashboard Kasir dan transaksi penjualan |
| Gudang | Dashboard Gudang, manajemen barang, stok, pengadaan, dan penerimaan |

Pembatasan hak akses diterapkan menggunakan middleware role pada Laravel.

---

## Implementasi Basis Data

Salah satu bagian utama proyek ini adalah penerapan fitur-fitur basis data MySQL/MariaDB.

Seluruh script SQL dikelompokkan berdasarkan jenis objek agar lebih mudah dipelajari dan dijalankan.

### Struktur Folder SQL

```text
sql/
├── tables/
│   ├── barang.sql
│   ├── detail_penerimaan.sql
│   ├── detail_pengadaan.sql
│   ├── detail_penjualan.sql
│   ├── detail_retur.sql
│   ├── kartu_stok.sql
│   ├── margin_penjualan.sql
│   ├── penerimaan.sql
│   ├── pengadaan.sql
│   ├── penjualan.sql
│   ├── retur.sql
│   ├── role.sql
│   ├── satuan.sql
│   ├── user.sql
│   └── vendor.sql
│
├── views/
│   ├── v_barang.sql
│   ├── v_detail_penerimaan.sql
│   ├── v_detail_pengadaan.sql
│   ├── v_margin_penjualan.sql
│   ├── v_role.sql
│   ├── v_satuan.sql
│   ├── v_stok_barang.sql
│   ├── v_user.sql
│   └── v_vendor.sql
│
├── trigger/
│   ├── trg_penerimaan_stok.sql
│   ├── trg_penjualan_stok.sql
│   ├── trg_retur_stok.sql
│   ├── trg_subtotal_pengadaan.sql
│   ├── trg_total_pengadaan.sql
│   ├── trg_total_penjualan.sql
│   └── trg_validasi_stok_penjualan.sql
│
├── function/
│   ├── fn_harga_jual.sql
│   ├── fn_hitung_ppn.sql
│   ├── fn_stok_barang.sql
│   └── fn_sub_total.sql
│
└── stored_procedures/
    ├── sp_laporan_pengadaan.sql
    ├── sp_laporan_penjualan.sql
    ├── sp_laporan_stok.sql
    └── sp_transaksi_penjualan_multi.sql
```

### Ringkasan Implementasi

| Komponen | Jumlah | Kegunaan |
|---|---:|---|
| Table | 15 | Menyimpan data utama dan transaksi |
| View | 9 | Menyediakan data gabungan untuk kebutuhan aplikasi |
| Trigger | 7 | Menjalankan proses otomatis ketika terjadi perubahan data |
| Function | 4 | Melakukan perhitungan yang dapat digunakan dalam query |
| Stored Procedure | 4 | Menjalankan proses transaksi dan menghasilkan laporan |

### Function

Function yang digunakan:

- `fn_harga_jual`
- `fn_hitung_ppn`
- `fn_stok_barang`
- `fn_sub_total`

### Trigger

Trigger yang digunakan:

- `trg_penerimaan_stok`
- `trg_penjualan_stok`
- `trg_retur_stok`
- `trg_subtotal_pengadaan`
- `trg_total_pengadaan`
- `trg_total_penjualan`
- `trg_validasi_stok_penjualan`

### Stored Procedure

Stored Procedure yang digunakan:

- `sp_laporan_pengadaan`
- `sp_laporan_penjualan`
- `sp_laporan_stok`
- `sp_transaksi_penjualan_multi`

---

## Struktur Direktori Proyek

```text
proyek_uas_pbd-app/
│
├── app/
│   └── Http/
│       ├── Controllers/
│       └── Middleware/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── console.php
│   └── web.php
│
├── sql/
│   ├── tables/
│   ├── views/
│   ├── trigger/
│   ├── function/
│   └── stored_procedures/
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## Instalasi dan Menjalankan Aplikasi

### Persyaratan

Pastikan perangkat telah memiliki:

- PHP versi 8.3 atau lebih baru.
- Composer.
- Node.js dan npm.
- MySQL atau MariaDB.
- Git.

### 1. Clone Repository

```bash
git clone https://github.com/ScirusMan/Project-PBD---Stok-Barang.git
```

Masuk ke direktori proyek:

```bash
cd Project-PBD---Stok-Barang
```

### 2. Install Dependency

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Buat database terlebih dahulu melalui phpMyAdmin atau MySQL.

Selanjutnya, jalankan script SQL dari folder `sql/` sesuai urutan dependensi tabel dan objek basis data.

Pastikan seluruh objek database yang dibutuhkan aplikasi sudah berhasil dibuat sebelum menjalankan aplikasi.

### 5. Build Frontend

```bash
npm run build
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

---

## Keamanan

Beberapa hal yang perlu diperhatikan:

- File `.env` tidak disertakan dalam repository.
- Gunakan `.env.example` sebagai template konfigurasi.
- Jangan menyimpan password, API key, atau token pribadi di dalam source code.
- Jangan mengunggah data pengguna atau database produksi yang bersifat rahasia.
- Folder dependency seperti `vendor/` dan `node_modules/` dapat dibuat kembali melalui Composer dan npm.

---

## Tujuan Pengembangan

Proyek ini dikembangkan untuk menerapkan materi Pemrograman Basis Data, khususnya:

1. Perancangan dan implementasi struktur tabel.
2. Penggunaan perintah DDL dan DML.
3. Penerapan View.
4. Penerapan Trigger.
5. Penerapan Stored Procedure.
6. Penerapan Function.
7. Integrasi database dengan aplikasi web Laravel.
8. Implementasi operasi CRUD pada aplikasi.

---

## Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Proyek | Sistem Manajemen Stok Barang |
| Mata Kuliah | Pemrograman Basis Data |
| Framework | Laravel 13 |
| Database | MySQL/MariaDB |
| Repository | [Project PBD — Stok Barang](https://github.com/ScirusMan/Project-PBD---Stok-Barang) |

---

**Project Pemrograman Basis Data — Sistem Manajemen Stok Barang**