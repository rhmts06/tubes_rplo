# Dokumentasi Arsitektur Website WarungKu

![Logo WarungKu](./assets/logo-sidebar.png)

## 1. Gambaran Umum Sistem
**WarungKu** adalah aplikasi manajemen digital terpadu berbasis web (*Single-Tenant Point of Sale & Inventory Management*) yang dirancang khusus untuk Usaha Mikro, Kecil, dan Menengah (UMKM) / pemilik warung. Sistem ini mencakup pencatatan transaksi kasir (*Point of Sale*), pengelolaan stok barang (harga satuan & grosir), pelacakan piutang pelanggan, hingga rekapitulasi laporan keuangan dan laba kotor secara otomatis.

---

## 2. Teknologi yang Digunakan (*Tech Stack*)
| Lapisan | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 12 (PHP 8.2+) | Arsitektur MVC (*Model-View-Controller*), Form Request Validation, & Service Layer |
| **Frontend & Templating** | Laravel Blade + Vanilla JavaScript (ES6+) | Antarmuka responsif (*Desktop, Tablet, Mobile*), *Theme Switcher* (**Mode Light & Dark** berbasis `localStorage`), *Canvas API* untuk editor foto 4:3, & *SessionStorage* untuk notifikasi lintas halaman |
| **Styling** | Custom Modern CSS (`public/css/app.css`) | Desain modern berbasis CSS Grid, Flexbox, CSS Variables (`:root` & `html[data-theme="dark"]`), dan *Media Queries* |
| **Database** | MySQL (`DB_DATABASE=warungku`) | Penyimpanan relasional MySQL (`127.0.0.1:3306`, `utf8mb4_unicode_ci`) dengan dukungan transaksi atomik (`DB::transaction`) dan *row-level locking* (`lockForUpdate`) |
| **Penyimpanan File** | Laravel Local Public Disk (`storage/app/public`) | Menyimpan foto produk hasil penyesuaian rasio 4:3, foto asli (*originals*), dan metadata posisi gambar (*meta*) |

---

## 3. Diagram Arsitektur Aplikasi

```mermaid
flowchart TD
    subgraph Client["Lapisan Klien (Browser Desktop & Mobile)"]
        UI_Auth["Halaman Autentikasi\n(Login, Daftar, Lupa/Reset Password, Verifikasi)"]
        UI_Dash["Halaman Dashboard\n(Statistik Harian, Grafik 7 Hari, Stok Menipis)"]
        UI_POS["Halaman Kasir / POS\n(Katalog, Keranjang, Harga Satuan/Grosir, Toast Undo)"]
        UI_Stock["Halaman Stok Barang\n(Tabel/Kartu Produk, Editor Foto 4:3, Harga Satuan & Grosir)"]
        UI_Report["Halaman Laporan\n(Filter Periode & Metode, Pelunasan Utang, Edit Metode/Nama, CSV & PDF)"]
        UI_Store["Halaman Profil Warung\n(Lihat & Edit Identitas Warung)"]
    end

    subgraph App["Lapisan Aplikasi (Laravel 12 MVC + Service)"]
        Middleware["Middleware\n(auth, guest, verified, throttle)"]
        AuthCtrl["Auth Controllers\n(Login, Register, PasswordReset, Verification)"]
        DashCtrl["DashboardController"]
        PosCtrl["PosController"]
        CheckoutSvc["CheckoutService\n(Proses & Pembatalan Transaksi Atomik)"]
        ProdCtrl["ProductController\n(CRUD Produk & Penyimpanan Foto 4:3 + Original)"]
        RepCtrl["ReportController\n(Rekap, Pelunasan Utang, Edit Metode/Nama, Export CSV & PDF)"]
        StoreCtrl["StoreProfileController"]
    end

    subgraph Data["Lapisan Data & Penyimpanan"]
        DB[("Database MySQL (warungku)\n(users, categories, products,\ntransactions, transaction_items)")]
        Storage[("Public Storage\n(products/, products/originals/,\nproducts/meta/)")]
    end

    UI_Auth --> Middleware --> AuthCtrl --> DB
    UI_Dash --> Middleware --> DashCtrl --> DB
    UI_POS --> Middleware --> PosCtrl --> CheckoutSvc --> DB
    UI_Stock --> Middleware --> ProdCtrl --> DB
    ProdCtrl --> Storage
    UI_Report --> Middleware --> RepCtrl --> DB
    UI_Store --> Middleware --> StoreCtrl --> DB
```

---

## 4. Struktur Direktori Proyek

```text
warungku/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php          # Autentikasi masuk & keluar
│   │   │   │   ├── RegisterController.php       # Pendaftaran akun warung baru
│   │   │   │   ├── PasswordResetController.php  # Lupa password & buat password baru
│   │   │   │   └── VerificationController.php   # Verifikasi email akun
│   │   │   ├── DashboardController.php          # Ringkasan penjualan harian, grafik 7 hari, & stok menipis
│   │   │   ├── PosController.php                # Halaman kasir, simpan transaksi, & pembatalan (undo)
│   │   │   ├── ProductController.php            # CRUD produk, kategori otomatis, & manajemen foto 4:3
│   │   │   ├── ReportController.php             # Laporan transaksi, pelunasan utang, edit metode/nama, CSV & PDF
│   │   │   └── StoreProfileController.php       # Tampil & edit profil/informasi warung
│   │   └── Requests/
│   │       ├── CheckoutRequest.php              # Validasi keranjang kasir, tipe harga (satuan/grosir), & metode bayar
│   │       ├── StoreProductRequest.php          # Validasi data produk, harga satuan/grosir, & foto
│   │       └── UpdateProductRequest.php         # Validasi pembaruan produk
│   ├── Models/
│   │   ├── User.php                             # Model pemilik warung & profil usaha
│   │   ├── Category.php                         # Model kategori produk
│   │   ├── Product.php                          # Model produk (stok, harga satuan/grosir, foto & metadata crop)
│   │   ├── Transaction.php                      # Model header transaksi penjualan (Tunai, Utang, QRIS)
│   │   └── TransactionItem.php                  # Model detail item yang terjual per transaksi
│   └── Services/
│       └── CheckoutService.php                  # Logika bisnis transaksi kasir & pembatalan stok atomik
├── database/
│   ├── migrations/                              # Skema tabel database
│   └── seeders/                                 # Data awal (akun contoh, produk, & riwayat transaksi)
├── public/
│   ├── css/app.css                              # Stylesheet utama seluruh komponen & responsivitas
│   ├── images/                                  # Aset logo (logo-login.png, logo-sidebar.png, dll.)
│   └── js/
│       ├── pos.js                               # Logika interaktif kasir, keranjang, tipe harga, & undo transaksi
│       └── product-form.js                      # Kalkulator laba langsung & editor ukuran foto 4:3 (Canvas)
├── resources/views/
│   ├── auth/                                    # Tampilan Login, Daftar, Lupa/Reset Password, Verifikasi
│   ├── components/                              # Komponen Blade reusable (icon, field, flash)
│   ├── dashboard/                               # Tampilan Dashboard
│   ├── layouts/                                 # Layout utama (base, app, guest) + Toast lintas halaman
│   ├── pos/                                     # Tampilan Kasir (POS)
│   ├── products/                                # Tampilan Stok Barang & Form Produk
│   ├── reports/                                 # Tampilan Laporan Transaksi & Cetak PDF
│   └── store/                                   # Tampilan Profil & Edit Informasi Warung
└── routes/
    └── web.php                                  # Definisi seluruh rute aplikasi
```

---

## 5. Skema Database (*Entity Relationship Diagram*)

```mermaid
erDiagram
    USERS ||--o{ TRANSACTIONS : "mencatat"
    CATEGORIES ||--o{ PRODUCTS : "memiliki"
    PRODUCTS ||--o{ TRANSACTION_ITEMS : "tercatat_di"
    TRANSACTIONS ||--|{ TRANSACTION_ITEMS : "memuat"

    USERS {
        bigint id PK
        string name "Nama pemilik warung"
        string store_name "Nama warung"
        string store_address "Alamat warung (nullable)"
        string store_phone "Nomor HP/WA warung (nullable)"
        string email UK
        timestamp email_verified_at
        string password
    }

    CATEGORIES {
        bigint id PK
        string name UK "Nama kategori produk"
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name "Nama produk"
        string photo "Path foto 4:3 (nullable)"
        uint stock "Jumlah stok saat ini"
        uint min_stock "Batas peringatan stok menipis"
        uint cost_price "Harga modal satuan (Rp)"
        uint sell_price "Harga jual satuan (Rp)"
        uint wholesale_cost_price "Harga modal grosir (Rp, nullable)"
        uint wholesale_price "Harga jual grosir (Rp, nullable)"
    }

    TRANSACTIONS {
        bigint id PK
        string code UK "Kode unik (TRX-YYMMDD-XXXX)"
        bigint user_id FK
        string payment_method "tunai | utang | qris"
        string customer_name "Nama pelanggan pengutang (nullable)"
        uint total "Total nominal penjualan (Rp)"
        uint total_cost "Total modal barang terjual (Rp)"
        timestamp created_at
    }

    TRANSACTION_ITEMS {
        bigint id PK
        bigint transaction_id FK
        bigint product_id FK "Nullable (aman bila produk dihapus)"
        string product_name "Salinan nama produk saat transaksi"
        uint quantity "Jumlah unit terjual"
        uint price "Harga jual satuan/grosir saat transaksi"
        uint cost_price "Harga modal satuan/grosir saat transaksi"
        uint subtotal "quantity * price"
    }
```

---

## 6. Alur Kerja Utama (*Core Workflows*)

### 6.1. Alur Transaksi Kasir (POS) & Pembatalan Instan (*Undo*)
1. Kasir memilih produk dari katalog, menentukan tipe harga (**Satuan** atau **Grosir** jika tersedia), mengatur jumlah unit, dan memilih metode pembayaran (**Tunai**, **Utang**, atau **QRIS**).
2. Saat tombol **Simpan transaksi** ditekan, `pos.js` mengirim permintaan `POST /kasir/transaksi` ke `PosController@checkout`.
3. `CheckoutService@process` menjalankan transaksi database (`DB::transaction`) dengan penguncian baris (`lockForUpdate()`), memvalidasi ketersediaan stok, menyimpan *snapshot* harga jual & harga modal (satuan maupun grosir) ke `transaction_items`, dan mengurangi stok produk.
4. Pop-up notifikasi (`window.WarungKuToast`) muncul selama **3 detik** dan tersimpan di `sessionStorage` sehingga tetap tampil meskipun pengguna berpindah halaman.
5. Jika pengguna menekan ikon silang (`×`) pada pop-up sebelum 3 detik berakhir, sistem memanggil `POST /kasir/transaksi/{transaction}/batal` (`CheckoutService@cancel`) untuk mengembalikan stok produk di database, menghapus transaksi tersebut, dan memulihkan isi keranjang belanja beserta produk yang dipilih sebelumnya.

### 6.2. Alur Pengelolaan Foto Produk Rasio Kasir (4:3)
1. Saat pengguna memilih foto produk pada form Tambah/Edit Produk, `product-form.js` memuat gambar ke dalam kanvas interaktif beresolusi `800×600` piksel (rasio 4:3 sesuai kartu katalog Kasir).
2. Pengguna dapat mengatur ukuran gambar dengan slider (`25%`–`300%`), menggeser posisi gambar (*drag & pan*), atau memilih mode cepat (**Pas Frame (Utuh)**, **Penuhi Frame**, **Tengah**).
3. Saat disimpan, `ProductController` menyimpan:
   - File hasil penyesuaian (`800×600`) di `storage/app/public/products/` untuk ditampilkan di katalog Kasir.
   - File asli (*original*) di `storage/app/public/products/originals/` dan metadata posisi (`zoom`, `x`, `y`) di `storage/app/public/products/meta/`.
4. Ketika produk diedit kembali di kemudian hari, gambar asli beserta posisi terakhir langsung dimuat ke dalam editor tanpa perlu mengunggah ulang file foto.

### 6.3. Arsitektur Tema Tampilan (Mode Light & Mode Dark)
1. Sistem mendukung dua mode visual: **Mode Light** (tampilan terang standar menggunakan variabel `:root`) dan **Mode Dark** (tampilan gelap menggunakan atribut `html[data-theme="dark"]`).
2. Saat halaman dimuat, skrip inisialisasi sinkron di dalam `<head>` pada `resources/views/layouts/base.blade.php` langsung membaca nilai `localStorage.getItem('warungku_theme')` dan menetapkan atribut `data-theme` pada elemen `<html>` sebelum *first paint* untuk mencegah kedipan warna (*Zero Flash of Unstyled Theme*).
3. Tombol pengalih tema (`[data-theme-toggle]`) tersedia pada *topbar* aplikasi (`layouts/app.blade.php`) dan pojok kanan atas halaman tamu/autentikasi (`layouts/guest.blade.php`).

### 6.4. Arsitektur Harga Satuan & Harga Grosir (Opsional)
1. Setiap produk pada tabel `products` memiliki pasangan harga satuan wajib (`cost_price` & `sell_price`) serta pasangan harga grosir opsional (`wholesale_cost_price` & `wholesale_price`).
2. Di halaman Kasir (`pos.js`), produk yang memiliki `wholesale_price` menampilkan opsi pengalih tipe harga **`Satuan | Grosir`** di dalam keranjang.
3. Saat transaksi disimpan, `CheckoutService@process` mengambil harga jual dan harga modal yang sesuai dari database berdasarkan `price_type` (`satuan` atau `grosir`) dan menyimpannya ke `transaction_items` agar perhitungan laba kotor di halaman Laporan selalu akurat.

### 6.5. Alur Pelunasan Utang & Koreksi Transaksi di Laporan
1. Pada halaman Laporan (`resources/views/reports/index.blade.php`), setiap transaksi utang menyediakan aksi cepat **Tandai Lunas (`Tunai` / `QRIS`)** serta fitur **Isi / Edit Nama Pengutang**.
2. Transaksi berstatus **Tunai** dan **QRIS** menyediakan fitur **Edit Metode Pembayaran** untuk mengoreksi metode pembayaran apabila terjadi kesalahan input saat *checkout*.
3. Seluruh perubahan diproses melalui `ReportController@settle` (`PATCH /laporan/transaksi/{transaction}/lunasi`) dan secara otomatis memperbarui rekapitulasi pendapatan harian/mingguan/bulanan.

---

## 7. Riwayat Perubahan & Pembaruan Terbaru (*Changelog*)
| No | Fitur / Pembaruan | Komponen Terkait | Ringkasan Perubahan |
| :- | :--- | :--- | :--- |
| 1 | **Mode Dark & Mode Light** | `layouts/base.blade.php`, `layouts/app.blade.php`, `layouts/guest.blade.php`, `public/css/app.css` | Menambahkan fitur *toggle* **Mode Dark** dan **Mode Light** (disimpan di `localStorage`) di seluruh halaman aplikasi dan halaman login tanpa mengubah desain asli Mode Light. |
| 2 | **Migrasi Database ke MySQL** | `.env`, `config/database.php`, Database `warungku` | Mengganti koneksi database utama dari SQLite ke **MySQL** (`127.0.0.1:3306`, database `warungku`) serta memindahkan seluruh struktur tabel dan data transaksi/produk yang sudah ada. |
| 3 | **Harga Modal & Jual Satuan serta Grosir** | `products` migration, `Product.php`, `StoreProductRequest.php`, `_form.blade.php`, `pos.js`, `CheckoutService.php` | Memisahkan input **Harga modal satuan** & **Harga jual satuan** (wajib) dengan **Harga modal grosir** & **Harga jual grosir** (opsional) beserta kalkulasi keuntungan terpisah dan tombol pilih `Satuan \| Grosir` di Kasir. |
| 4 | **Edit Nama Pengutang, Pelunasan Utang, & Edit Metode Bayar** | `ReportController.php`, `reports/index.blade.php`, `routes/web.php` | Menambahkan fitur pelunasan transaksi utang via **Tunai** atau **QRIS**, pengeditan metode pembayaran (**Tunai**, **QRIS**, **Utang**), serta pengisian/pengeditan nama pelanggan yang mengutang di halaman Laporan. |
| 5 | **Pop-up Transaksi 3 Detik Lintas Halaman & Pembatalan (*Undo*)** | `layouts/app.blade.php`, `pos.js`, `PosController.php`, `CheckoutService.php` | Menampilkan pop-up notifikasi transaksi selama **3 detik** yang tetap berjalan saat pindah halaman (tanpa mengulang animasi masuk) dan membatalkan transaksi + memulihkan isi keranjang saat tombol `×` ditekan. |
| 6 | **Editor Ukuran Foto Produk 4:3 Tanpa Upload Ulang** | `product-form.js`, `ProductController.php`, `Product.php`, `_form.blade.php` | Menambahkan kanvas interaktif rasio Kasir `4:3` (`800×600`) dengan slider ukuran `25%`–`300%` dan penyimpanan file asli di `products/originals/` sehingga ukuran foto yang sudah disimpan dapat diedit kembali tanpa upload ulang. |
| 7 | **Desain Responsif Menyeluruh & Pembaruan Sidebar/Login** | `layouts/app.blade.php`, `layouts/guest.blade.php`, `auth/*`, `public/css/app.css` | Memperbarui halaman Login & Lupa Password dengan panel informasi WarungKu, mengganti logo transparan (`logo-login.png` & `logo-sidebar.png`), memindahkan tombol **Keluar** ke bawah sidebar, dan menyempurnakan tampilan responsif mobile/tablet. |
