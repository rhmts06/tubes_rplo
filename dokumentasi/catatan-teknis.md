# Catatan Teknis (*Technical Notes*) WarungKu

![Logo WarungKu](./assets/logo-sidebar.png)

Dokumen ini memuat catatan teknis bagi pengembang (*developer*) terkait instalasi, konfigurasi, mekanisme internal fitur-fitur khusus, serta standar keamanan pada website **WarungKu**.

---

## 1. Persyaratan Sistem & Instalasi

### 1.1. Persyaratan Lingkungan
- **PHP:** `>= 8.2` (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Composer:** `>= 2.x`
- **Database:** MySQL / MariaDB (`127.0.0.1:3306`, nama database: `warungku`, charset: `utf8mb4_unicode_ci`)

### 1.2. Langkah Menjalankan Proyek Secara Lokal
```powershell
# 1. Masuk ke direktori aplikasi
cd d:\WarungKu\warungku

# 2. Instal dependensi PHP (jika belum)
composer install

# 3. Pastikan symbolic link storage publik telah dibuat
php artisan storage:link

# 4. Jalankan migrasi pada database MySQL (warungku)
php artisan migrate

# 5. (Opsional) Isi data contoh (akun, produk, & transaksi 14 hari)
php artisan db:seed

# 6. Bersihkan cache view & jalankan server pengembangan
php artisan view:clear
php artisan serve
```
- **Akun Demo Bawaan Seeder:**
  - Email: `warung@warungku.test`
  - Password: `password`

---

## 2. Konfigurasi Penting (`.env`)
| Variabel | Nilai Default | Penjelasan Teknis |
| :--- | :--- | :--- |
| `DB_CONNECTION` | `mysql` | Menggunakan koneksi utama **MySQL** (`config/database.php`). |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | Host dan port server MySQL lokal. |
| `DB_DATABASE` | `warungku` | Nama database MySQL tempat seluruh tabel WarungKu disimpan. |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(kosong)* | Kredensial autentikasi database MySQL lokal. |
| `MAIL_MAILER` | `log` | Dalam mode `local`, tautan verifikasi email dan reset password ditulis ke `storage/logs/laravel.log` sekaligus ditampilkan langsung pada kartu bantuan di antarmuka untuk memudahkan pengujian lokal. |
| `WARUNGKU_ALLOW_REGISTRATION` | `true` | Mengatur apakah rute pendaftaran akun baru (`/daftar`) diaktifkan (`config/warungku.php`). |

---

## 3. Detail Implementasi Fitur Khusus

### 3.1. Perhitungan Harga Satuan vs Harga Grosir
- **Kolom Database (`products`):**
  - `cost_price` (*unsignedInteger*, wajib): Harga modal satuan.
  - `sell_price` (*unsignedInteger*, wajib): Harga jual satuan (`>= cost_price`).
  - `wholesale_cost_price` (*unsignedInteger*, nullable): Harga modal grosir.
  - `wholesale_price` (*unsignedInteger*, nullable): Harga jual grosir (`>= wholesale_cost_price` bila diisi).
- **Penyimpanan Transaksi (`CheckoutService@process`):**
  - Setiap item pada `POST /kasir/transaksi` mengirimkan `price_type` (`satuan` atau `grosir`).
  - Jika `price_type === 'grosir'` dan produk memiliki `wholesale_price`, maka `transaction_items.price` diisi dengan `wholesale_price`, `transaction_items.cost_price` diisi dengan `wholesale_cost_price` (atau fallback ke `cost_price`), dan `transaction_items.product_name` diberi penanda `(Grosir)`.
  - Seluruh harga dan modal disalin (*denormalized snapshot*) ke tabel `transaction_items` pada saat transaksi berlangsung. Dengan demikian, perubahan harga produk atau penghapusan produk di masa mendatang **tidak akan merusak** riwayat laporan penjualan maupun perhitungan laba kotor masa lalu.

### 3.2. Editor Foto Produk Interaktif 4:3 Tanpa Upload Ulang
- **Frontend (`public/js/product-form.js`):**
  - Menggunakan elemen `<canvas width="800" height="600">` (rasio `4:3`, identik dengan `.product .thumb` pada halaman Kasir).
  - Mendukung *Pointer Events* (`pointerdown`, `pointermove`, `pointerup`) untuk geser posisi gambar di layar sentuh maupun mouse, serta *wheel* & *range slider* (`25%`–`300%`) untuk skala ukuran.
  - Mengekspor hasil kanvas ke Data URL JPEG (`0.92` quality) pada input tersembunyi `cropped_photo` serta mengirimkan koordinat `crop_zoom`, `crop_x`, dan `crop_y`.
- **Backend (`ProductController@payload` & `Product` Model):**
  - File hasil *crop* disimpan di `storage/app/public/products/{ulid}.jpg`.
  - File asli (*original*) disimpan di `storage/app/public/products/originals/{ulid}.{ext}`.
  - Metadata posisi dan zoom terakhir disimpan di `storage/app/public/products/meta/{ulid}.json`.
  - Saat halaman **Ubah produk** dibuka, `Product::getEditorPhotoSrcAttribute()` memuat file asli sebagai *base64 Data URI* (menghindari kendala *cross-origin / tainted canvas* antara `localhost` dan `127.0.0.1`) beserta metadata posisi terakhirnya.

### 3.3. Pop-up Notifikasi Lintas Halaman & Pembatalan Transaksi (*Undo*)
- **Mekanisme Lintas Halaman (`window.WarungKuToast` di `layouts/app.blade.php`):**
  - Saat transaksi kasir berhasil disimpan, status toast (`title`, `sub`, `cancelUrl`, `snapshot`, `startedAt`, `duration: 3000`, `expiresAt`) disimpan ke `sessionStorage` (`warungku_active_toast`).
  - Ketika pengguna berpindah halaman sebelum 3 detik berakhir, skrip di `layouts/app.blade.php` membaca `expiresAt - Date.now()`, menampilkan `#toast` dengan kelas `.is-resumed.show` (tanpa mengulang animasi masuk), dan mengatur variabel CSS `--toast-delay: -${elapsed}ms` agar bilah progres melanjutkan animasi tepat dari posisi terakhir.
- **Mekanisme Pembatalan (`CheckoutService@cancel`):**
  - Menekan tombol `×` pada pop-up memanggil `POST /kasir/transaksi/{transaction}/batal`.
  - Server menjalankan `DB::transaction` dengan `lockForUpdate()`, mengembalikan stok tiap produk (`increment('stock', $item->quantity)`), dan menghapus baris `transaction_items` serta `transactions`.
  - Di sisi klien, *snapshot* keranjang (`items`, `priceTypes`, `method`, `customer`) dipulihkan kembali ke keranjang Kasir.

### 3.4. Pelunasan Utang & Koreksi Metode Pembayaran / Nama Pengutang
- Rute `PATCH /laporan/transaksi/{transaction}/lunasi` (`ReportController@settle`) menangani tiga skenario:
  1. **Pelunasan Utang:** Mengubah `payment_method` dari `utang` menjadi `tunai` atau `qris` (tetap mempertahankan `customer_name` sebagai riwayat).
  2. **Koreksi Metode Pembayaran:** Mengubah metode pembayaran antar `tunai`, `qris`, dan `utang` bila kasir salah memilih metode saat *checkout*.
  3. **Pengisian / Koreksi Nama Pengutang:** Memperbarui kolom `customer_name` pada transaksi utang tanpa mengubah metode pembayarannya.

### 3.5. Implementasi Mode Dark & Mode Light Tanpa Kedipan (*Zero FOUC*)
- **Penyimpanan & Inisialisasi (`resources/views/layouts/base.blade.php`):**
  - Preferensi tema disimpan di `localStorage` dengan kunci `warungku_theme` (`'light'` atau `'dark'`).
  - Skrip pendek di dalam `<head>` dieksekusi secara sinkron sebelum file `public/css/app.css` dirender untuk menetapkan `document.documentElement.setAttribute('data-theme', theme)`.
- **Arsitektur CSS (`public/css/app.css`):**
  - Tampilan **Mode Light** menggunakan variabel dasar pada `:root` tanpa perubahan dari desain asli.
  - Tampilan **Mode Dark** menggunakan selector `html[data-theme="dark"]` yang mendeklarasikan ulang variabel warna permukaan (`--bg`, `--surface`, `--ink`, `--muted`, `--line`, `--green-*`) serta menyesuaikan kontras komponen tabel, kartu, form input, dan halaman autentikasi.

---

## 4. Keamanan & Integritas Data
1. **Proteksi Concurrency & Stok Negatif:** Proses *checkout* dan pembatalan transaksi menggunakan `DB::transaction()` dan `Product::whereIn(...)->lockForUpdate()` untuk mencegah *race condition*.
2. **Validasi Harga Server-Side:** `CheckoutService` tidak pernah mempercayai nominal harga yang dikirim dari browser; harga selalu diambil langsung dari tabel `products` (`sell_price` atau `wholesale_price`).
3. **Proteksi CSV Injection:** Ekspor CSV pada `ReportController@export` memfilter nilai teks yang diawali karakter formula (`=`, `+`, `-`, `@`) menggunakan `csvText()` serta menyertakan BOM UTF-8 (`\xEF\xBB\xBF`) agar langsung terbaca rapi di Microsoft Excel.
4. **Rate Limiting (*Throttling*):**
   - Login: `throttle:8,1` (maksimal 8 percobaan per menit).
   - Lupa Password: `throttle:5,1`.
   - Kirim Ulang Verifikasi Email: `throttle:6,1`.

---

## 5. Riwayat Perubahan & Pembaruan Sistem (*Changelog*)
Setiap perubahan pada website dicatat pada bagian ini:
1. **Fitur Mode Dark & Mode Light (`data-theme="dark"` / `"light"`):**
   - Menambahkan tombol *toggle* tema (**Dark** / **Light**) pada *topbar* aplikasi (`layouts/app.blade.php`) dan halaman autentikasi (`layouts/guest.blade.php`).
   - Mempertahankan tampilan **Mode Light** sesuai desain asli website dan menambahkan variabel serta *override* warna **Mode Dark** (`html[data-theme="dark"]`) di `public/css/app.css`.
   - Menyimpan preferensi tema pengguna di `localStorage` (`warungku_theme`) dan memuatnya secara sinkron di `<head>` (`layouts/base.blade.php`) agar bebas kedipan warna (*Zero Flash of Unstyled Theme*) saat berpindah halaman.
2. **Migrasi Database ke MySQL (`DB_CONNECTION=mysql`):**
   - Mengganti database utama dari SQLite ke **MySQL** (`127.0.0.1:3306`, database `warungku`).
   - Memindahkan seluruh skema migrasi (`11` tabel/migrasi) dan menyalin seluruh data historis (`users`, `categories`, `products`, `transactions`, `transaction_items`) ke MySQL.
2. **Harga Modal & Harga Jual Satuan serta Grosir (Opsional):**
   - Menambahkan kolom `wholesale_cost_price` dan `wholesale_price` pada tabel `products`.
   - Memisahkan perhitungan keuntungan satuan (`sell_price - cost_price`) dan keuntungan grosir (`wholesale_price - wholesale_cost_price`) pada form produk serta `CheckoutService`.
   - Menambahkan pemilih tipe harga **`Satuan | Grosir`** di keranjang Kasir.
3. **Manajemen Transaksi di Halaman Laporan:**
   - Menambahkan fitur **Tandai Lunas (`Tunai` / `QRIS`)** untuk transaksi berstatus **Utang**.
   - Menambahkan fitur **Edit Metode Pembayaran** (`Tunai`, `QRIS`, `Utang`) bila terjadi salah pilih metode di kasir.
   - Menambahkan fitur **Isi / Edit Nama Pengutang** pada transaksi utang.
4. **Pop-up Notifikasi Transaksi 3 Detik Lintas Halaman & Pembatalan (*Undo*):**
   - Menampilkan pop-up penyimpanan transaksi selama **3 detik** yang tetap berjalan lintas halaman tanpa mengulang animasi masuk.
   - Menekan tombol silang (`×`) pada pop-up membatalkan transaksi di database, mengembalikan stok produk, dan memulihkan isi keranjang belanja.
5. **Editor Ukuran & Posisi Foto Produk Rasio Kasir (4:3) Tanpa Upload Ulang:**
   - Menambahkan kanvas interaktif `800×600` (4:3) dengan slider ukuran (`25%`–`300%`), *drag & pan*, serta penyimpanan file asli di `products/originals/` dan metadata di `products/meta/`.
6. **Desain Responsif Menyeluruh & Penyempurnaan UI/UX:**
   - Pembaruan halaman Login, Lupa Password, Reset Password, dan Verifikasi Email dengan panel informasi WarungKu dan logo transparan (`logo-login.png`).
   - Pembaruan Sidebar dengan logo horizontal (`logo-sidebar.png`), tombol **Keluar** di bagian bawah sidebar, *slide-out drawer* mobile, dan *bottom tabbar* 5 menu.
