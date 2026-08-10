# Sistem Laundry

Aplikasi web manajemen laundry berbasis **Laravel 13, PHP 8.3, MySQL, Blade, dan Bootstrap 5**.

## Fitur

- **Autentikasi** — login/logout, role `admin` dan `kasir`, akun awal via seeder.
- **Data pelanggan** — CRUD pelanggan (nama, telepon, alamat).
- **Data layanan** — CRUD layanan khusus admin (nama, perhitungan `kg`/`satuan`, harga, estimasi hari, status aktif).
- **Transaksi laundry** — nomor invoice otomatis `LND-YYYYMMDD-XXX`, satu transaksi banyak layanan, subtotal & total dihitung ulang di backend, harga layanan di-snapshot ke detail transaksi, status pesanan (`diterima`, `diproses`, `selesai`, `diambil`) dan pembayaran (`belum_lunas`, `lunas`), disimpan dengan database transaction.
- **Cetak nota** — halaman nota sederhana yang bisa dicetak dari browser.
- **Dashboard** — transaksi hari ini, pesanan diproses, pesanan selesai, total pendapatan lunas.
- **Laporan** — laporan transaksi per rentang tanggal, total transaksi & pendapatan, lengkap dengan detail.

## Struktur Tabel Utama

| Tabel               | Keterangan                            |
| ------------------- | ------------------------------------- |
| `users`             | data admin dan kasir (kolom `role`)   |
| `customers`         | data pelanggan                        |
| `services`          | data layanan laundry                  |
| `transactions`      | informasi utama transaksi             |
| `transaction_items` | rincian layanan dalam setiap transaksi |

Relasi: pelanggan `hasMany` transaksi, user `hasMany` transaksi, transaksi `hasMany` detail, layanan `hasMany` detail.

## Kebutuhan

- PHP >= 8.3
- Composer
- MySQL (mis. Laragon / XAMPP)

## Langkah Instalasi

1. **Clone / letakkan project**, lalu install dependency:

   ```bash
   composer install
   ```

2. **Salin file environment:**

   ```bash
   cp .env.example .env
   ```

3. **Konfigurasi database** di `.env` sesuai MySQL Anda:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=system_laundry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Buat database di MySQL:

   ```sql
   CREATE DATABASE system_laundry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Generate key aplikasi:**

   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder:**

   ```bash
   php artisan migrate:fresh --seed
   ```

   Seeder membuat akun awal dan 5 layanan contoh:
   - Cuci Kering (kg), Setrika Saja (kg), Cuci + Setrika (kg), Bed Cover (satuan), Selimut (satuan)

6. **Jalankan server:**

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

## Akun Awal

| Role  | Email              | Password   |
| ----- | ------------------ | ---------- |
| Admin | `admin@laundry.test` | `password` |
| Kasir | `kasir@laundry.test` | `password` |

## Role & Hak Akses

| Fitur              | Admin | Kasir |
| ------------------ | :---: | :---: |
| Dashboard          | ✔️    | ✔️    |
| Pelanggan (CRUD)   | ✔️    | ✔️    |
| Transaksi (CRUD)   | ✔️    | ✔️    |
| Cetak nota         | ✔️    | ✔️    |
| Laporan            | ✔️    | ✔️    |
| Layanan (CRUD)     | ✔️    | —     |

## Menjalankan Test

```bash
php artisan test
```

## Catatan Teknis

- Subtotal setiap item dihitung di backend: `harga (dari tabel services) x quantity`, total = jumlah seluruh subtotal — nilai dari frontend tidak dipercaya.
- Harga, nama, dan satuan layanan disalin ke `transaction_items` saat transaksi dibuat, sehingga transaksi lama tidak berubah bila harga layanan diperbarui.
- Penyimpanan transaksi beserta detailnya dibungkus `DB::transaction`.
- Validasi menggunakan Form Request (`app/Http/Requests`).
- Bootstrap 5 dimuat via CDN, tampilan responsif untuk mobile maupun desktop.
