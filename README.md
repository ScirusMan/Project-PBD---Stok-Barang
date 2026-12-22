# Project PBD — Stok Barang

Aplikasi web untuk pengelolaan stok barang dan transaksi persediaan sebagai proyek mata kuliah **Pemrograman Basis Data**.

## Teknologi

- PHP `^8.3`
- Laravel `^13.17`
- MySQL/MariaDB untuk database proyek
- Blade untuk tampilan
- Vite dan Tailwind CSS untuk aset frontend

## Fitur aplikasi

- Login dan logout pengguna.
- Dashboard berdasarkan peran: Admin, Kasir, dan Gudang.
- Pengelolaan data barang (tambah, lihat, ubah, hapus).
- Pengelolaan pengadaan dan penerimaan barang.
- Pencatatan penjualan.
- Informasi stok barang.
- Laporan stok, penjualan, dan pengadaan.

## Hak akses

| Peran | Akses utama |
|---|---|
| Admin | Dashboard admin, laporan, data barang, stok, pengadaan, penerimaan, dan penjualan |
| Kasir | Dashboard kasir dan transaksi penjualan |
| Gudang | Dashboard gudang, data barang, stok, pengadaan, dan penerimaan |

Hak akses diterapkan melalui middleware role pada route aplikasi.

## Struktur SQL

Script database berada di folder `sql/` dan dipisahkan berdasarkan jenis objek:

| Folder | Isi |
|---|---|
| `sql/tables/` | Definisi tabel |
| `sql/views/` | View untuk kebutuhan pembacaan data |
| `sql/trigger/` | Trigger untuk proses stok dan perhitungan transaksi |
| `sql/function/` | Function untuk perhitungan harga, PPN, subtotal, dan stok |
| `sql/stored_procedures/` | Stored procedure untuk laporan dan transaksi penjualan |

**Catatan:** Script SQL menggunakan sintaks MySQL/MariaDB. Jalankan script tabel terlebih dahulu dengan memperhatikan relasi foreign key, kemudian jalankan view, function, stored procedure, dan trigger. Pastikan database tujuan sudah dibuat sebelum menjalankan script.

## Persiapan dan instalasi

### 1. Clone repository

```bash
git clone <URL-REPOSITORY>
cd proyek_uas_pbd-app
```

### 2. Install dependency

```bash
composer install
npm install
```

### 3. Siapkan file environment

Salin `.env.example` menjadi `.env`:

```bash
# Windows PowerShell
Copy-Item .env.example .env

# macOS / Linux
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi database

Edit bagian database pada file `.env` sesuai konfigurasi MySQL/MariaDB lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama yang sama, lalu jalankan script SQL dari folder `sql/` sesuai urutan dependensi objek dan foreign key.

### 5. Jalankan aplikasi

```bash
npm run build
php artisan serve
```

Buka alamat yang ditampilkan oleh Laravel, biasanya `http://127.0.0.1:8000`.

## Catatan keamanan

- File `.env` tidak disertakan dalam repository. Buat file tersebut secara lokal dari `.env.example`.
- Jangan commit password, token, API key, atau data pribadi.
- Folder `vendor/` dan `node_modules/` tidak disertakan; dependency dapat dipasang kembali dengan Composer dan npm.
- Jangan memasukkan database lokal, log, atau session hasil penggunaan aplikasi ke repository.

## Struktur direktori utama

```text
app/                 # Controller, model, middleware
bootstrap/           # Bootstrap Laravel
config/              # Konfigurasi aplikasi
database/             # Migration, factory, dan seeder Laravel
public/               # Entry point dan aset publik
resources/views/      # Tampilan Blade
routes/               # Definisi route web
sql/                  # Script database MySQL/MariaDB
storage/              # Penyimpanan runtime Laravel
```

---
Dibuat untuk proyek mata kuliah **Pemrograman Basis Data**.
