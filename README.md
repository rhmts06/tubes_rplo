# WarungKu — Sistem Kasir Digital

Website kasir untuk warung sembako: **Kasir**, **Manajemen Stok**, dan **Laporan Transaksi**
(pembayaran Tunai, Utang, dan QRIS). Dibuat dengan Laravel 12, MySQL (`warungku`), dan CSS murni (tanpa build tool).

## Menjalankan

Syarat: PHP 8.2+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`), MySQL, dan Composer.

```bash
composer install            # mengunduh Laravel & dependensi ke folder vendor/
php artisan storage:link    # agar foto produk bisa tampil
php artisan serve           # buka http://localhost:8000
```

File `.env` (dengan `APP_KEY`) dan database `database/database.sqlite` sudah disertakan,
jadi tidak perlu `migrate` lagi.

**Akun contoh:** `warung@warungku.test` / `password`

Ingin mengulang dari data contoh yang segar? `php artisan migrate:fresh --seed`
Ingin database kosong? `php artisan migrate:fresh` lalu daftar akun baru di `/daftar`.

## Fitur (sesuai PRD)

| Fitur | Lokasi |
|---|---|
| Login, daftar akun toko, verifikasi email, pemulihan password | `app/Http/Controllers/Auth/*`, `resources/views/auth/*` |
| Dashboard (penjualan hari ini, perubahan vs kemarin, stok menipis) | `DashboardController`, `resources/views/dashboard` |
| Kasir: katalog, filter kategori, keranjang, quantity, total, Tunai/Utang/QRIS, simpan | `PosController`, `CheckoutService`, `public/js/pos.js` |
| Manajemen stok: tambah/ubah/hapus produk, foto, kategori, harga modal & jual, potensi keuntungan | `ProductController`, `resources/views/products` |
| Laporan transaksi per periode, pendapatan Tunai, Utang, dan QRIS | `ReportController`, `resources/views/reports` |

Catatan perilaku:

- Harga dan total **dihitung ulang di server** saat transaksi disimpan; stok dikunci dan dikurangi dalam satu database transaction, sehingga stok tidak bisa minus.
- Menghapus produk tidak menghapus riwayat transaksi (nama dan harga disalin ke `transaction_items`).
- Mode lokal (`APP_ENV=local`): email verifikasi/pemulihan hanya ditulis ke `storage/logs/laravel.log`, jadi tautannya juga ditampilkan di layar. Di produksi, atur `MAIL_*` di `.env`.
- Single-tenant: setelah akun toko dibuat, set `WARUNGKU_ALLOW_REGISTRATION=false` di `.env`.

## Struktur folder

```
app/
  Http/
    Controllers/        Auth/, Dashboard, Pos, Product, Report (tipis, hanya alur HTTP)
    Requests/           validasi form: StoreProduct, UpdateProduct, Checkout
  Models/               User, Category, Product, Transaction, TransactionItem
  Services/             CheckoutService  → logika simpan transaksi + kurangi stok
  Support/              Rupiah (format mata uang, dipakai directive @rupiah)
config/warungku.php     pengaturan khusus aplikasi
database/
  migrations/           skema tabel
  seeders/              data contoh (+ data/*.json)
  database.sqlite       database siap pakai
lang/id/                pesan validasi & autentikasi berbahasa Indonesia
public/
  css/app.css           seluruh gaya antarmuka
  js/pos.js             logika kasir (keranjang, real-time)
  js/product-form.js    pratinjau keuntungan di form produk
  images/               logo
resources/views/
  layouts/              base, app (sidebar + tab bawah), guest
  components/           icon, field, flash
  auth/ dashboard/ pos/ products/ reports/ pagination/
routes/web.php          seluruh rute
```

## Tabel database

`users`, `categories`, `products`, `transactions`, `transaction_items`
(plus tabel bawaan Laravel: `sessions`, `cache`, `jobs`, `password_reset_tokens`, `migrations`).

## Pindah ke MySQL

Buat database kosong, ubah `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE`, dst.), lalu `php artisan migrate --seed`.
