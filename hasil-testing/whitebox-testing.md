# Hasil Pengujian Whitebox (*Whitebox Testing*) — WarungKu

- **Tanggal Pengujian:** 7 Desember 2026
- **Metode Pengujian:** Whitebox Testing (*Static Code Inspection*, *Control-Flow & Cyclomatic Complexity Analysis*, *Basis Path Testing*, *Branch/Condition Testing*, serta eksekusi uji terisolasi pada *in-memory SQLite* tanpa mengubah kode sumber maupun database MySQL produksi)
- **Lingkungan Pengujian:** PHP 8.2+, Laravel 12, PHPUnit 11.5.57 (`phpunit.xml`), & skrip verifikasi *in-memory* terisolasi.

---

## 1. Ringkasan Eksekutif

| Kategori Pengujian | Total Uji / Skenario | Lulus (*Pass*) | Gagal / Catatan (*Fail / Finding*) |
| :--- | :---: | :---: | :---: |
| **PHPUnit Feature Suite (`--testsuite=Feature`)** | 6 test (46 assertions) | 6 | 0 |
| **PHPUnit Unit Suite (`phpunit.xml` default)** | — | — | 1 temuan konfigurasi (`tests/Unit` tidak ditemukan) |
| **Eksekusi Uji Cabang & Jalur Basis (*Whitebox Probe*)** | 19 kasus uji | 19 terverifikasi | 0 kegagalan fungsi (4 temuan *edge case* kode dicatat pada Bagian 5) |

---

## 2. Hasil Eksekusi PHPUnit Bawaan Proyek

### 2.1. Pengujian Default (`php artisan test`)
- **Status:** Keluar dengan kode `1`
- **Output:** `Test directory "D:\WarungKu\warungku\tests/Unit" not found`
- **Analisis Whitebox:** Pada [phpunit.xml](file:///d:/WarungKu/warungku/phpunit.xml#L7-L14), testsuite `Unit` mengarah ke `tests/Unit`, namun direktori `tests/Unit` belum tersedia di dalam repositori (hanya terdapat `tests/Feature`).

### 2.2. Pengujian Feature Suite (`php artisan test --testsuite=Feature`)
- **Status:** **PASS** — `6 passed (46 assertions)`, durasi `0.65s`.
- **Rincian Test yang Dieksekusi:**
  1. `Tests\Feature\QrisPaymentTest::test_qris_can_be_selected_to_checkout_and_filtered_in_reports` — **PASS**
  2. `Tests\Feature\ReportCsvTest::test_report_page_offers_csv_download_with_current_filters` — **PASS**
  3. `Tests\Feature\ReportCsvTest::test_csv_export_prefixes_formula_like_text_values` — **PASS**
  4. `Tests\Feature\ReportCsvTest::test_printable_report_uses_the_selected_period_and_payment_method` — **PASS**
  5. `Tests\Feature\StoreProfileTest::test_owner_profile_shows_store_information_and_links_to_edit_form` — **PASS**
  6. `Tests\Feature\StoreProfileTest::test_owner_can_edit_store_information_from_profile` — **PASS**

---

## 3. Analisis Kompleksitas Siklomatik ($V(G)$) & Jalur Dasar (*Basis Path*)

Kompleksitas siklomatik dihitung dari jumlah titik keputusan (*decision points*: `if`, `elseif`, `foreach`, `for`, `?:`, `??`, `&&`, `||`, `match` cabang) ditambah $1$: $V(G) = P + 1$.

| Modul / Method | File Sumber | Titik Keputusan ($P$) | Kompleksitas $V(G)$ | Deskripsi Jalur Dasar Utama |
| :--- | :--- | :---: | :---: | :--- |
| `LoginController::store` | [LoginController.php](file:///d:/WarungKu/warungku/app/Http/Controllers/Auth/LoginController.php#L18-L62) | 8 | 9 | Pencarian user via `email`/`name`/`store_name`, alias akun default (`id=1`), verifikasi `Hash::check` (mentah & *trimmed*), fallback password default, hingga `Auth::login`. |
| `CheckoutService::process` | [CheckoutService.php](file:///d:/WarungKu/warungku/app/Services/CheckoutService.php#L19-L88) | 10 | 11 | Penggabungan `product_id`, penguncian baris `lockForUpdate()`, cek eksistensi produk, cek kecukupan stok, pemilihan harga/modal `satuan` vs `grosir`, `customer_name` khusus `utang`, dan pengurangan stok. |
| `CheckoutService::cancel` | [CheckoutService.php](file:///d:/WarungKu/warungku/app/Services/CheckoutService.php#L95-L119) | 2 | 3 | Penguncian produk terkait, pemulihan stok tiap item (aman bila `product_id` null), penghapusan `transaction_items` & `transactions`. |
| `ProductController::payload` | [ProductController.php](file:///d:/WarungKu/warungku/app/Http/Controllers/ProductController.php#L93-L162) | 13 | 14 | Pembuatan kategori baru via `firstOrCreate`, dekode base64 `cropped_photo`, salin/simpan file `originals`, simpan metadata `meta/*.json`, atau upload file `photo` langsung. |
| `ReportController::settle` | [ReportController.php](file:///d:/WarungKu/warungku/app/Http/Controllers/ReportController.php#L188-L234) | 6 | 7 | Edit `customer_name` saja (tanpa ubah metode), pelunasan `utang` $\rightarrow$ `tunai`/`qris`, serta perubahan metode antar `tunai`/`qris`/`utang`. |
| `ReportController::export` | [ReportController.php](file:///d:/WarungKu/warungku/app/Http/Controllers/ReportController.php#L74-L160) | 7 | 8 | Validasi `range`, filter `metode`, streaming CSV per 200 baris, transaksi tanpa item vs dengan item, serta sanitasi `csvText()` anti formula injection. |

---

## 4. Hasil Eksekusi Uji Cabang & Kondisi (*Whitebox Test Cases*)

Seluruh skenario berikut dieksekusi langsung terhadap kelas controller, request, model, dan service Laravel pada database *in-memory* terisolasi:

### 4.1. Modul Autentikasi (`LoginController`, `RegisterController`)
| ID Uji | Target | Kondisi / Jalur yang Diuji | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :---: |
| `WB-AUTH-01` | `LoginController::store` | Email huruf kapital + spasi di awal/akhir (`'  UJI@WARUNGKU.TEST '`), `remember = '1'` | Redirect 302 ke `/dashboard`, sesi terautentikasi | **PASS** |
| `WB-AUTH-02` | `LoginController::store` | Input alias `'warung'` saat user pertama tersedia | Fallback `User::first()` cocok, redirect ke `/dashboard` | **PASS** |
| `WB-AUTH-03` | `LoginController::store` | Password salah untuk user valid | Gagal login, error validasi `'Email atau password salah.'` pada field `email` | **PASS** |
| `WB-REG-01` | `RegisterController::create` | `config('warungku.allow_registration') === false` | Melempar `HttpException` status **404** via `abort_unless` | **PASS** |

### 4.2. Modul Produk, Harga Satuan/Grosir & Kalkulasi Laba (`StoreProductRequest`, `Product`)
| ID Uji | Target | Kondisi / Jalur yang Diuji | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :---: |
| `WB-PROD-01` | `StoreProductRequest` | `sell_price (12000) < cost_price (15000)` | Validasi gagal: `'Harga jual satuan tidak boleh lebih rendah dari harga modal satuan.'` | **PASS** |
| `WB-PROD-02` | `StoreProductRequest` | `wholesale_cost_price (52000)` diisi & `wholesale_price (50000) < wholesale_cost_price` | Validasi gagal: `'Harga jual grosir tidak boleh lebih rendah dari harga modal grosir.'` | **PASS** |
| `WB-PROD-03` | `StoreProductRequest` | `wholesale_cost_price = null`, `wholesale_price = null` (opsional dikosongkan) | Validasi lolos tanpa error | **PASS** |
| `WB-PROD-04` | `Product` accessors | `profit_per_unit`, `wholesale_profit` (grosir terisi vs `wholesale_cost_price = null` fallback ke `cost_price`), `potential_profit`, `is_low_stock` | Satuan `+500`, Grosir `+8000`, Fallback `+500`, `is_low_stock = true` saat `stock === min_stock` | **PASS** |

### 4.3. Modul Kasir & Pembatalan Transaksi (`CheckoutService`)
| ID Uji | Target | Kondisi / Jalur yang Diuji | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :---: |
| `WB-POS-01` | `CheckoutService::process` | Penggabungan item duplikat (`qty 2 + 1`), `price_type = 'grosir'`, metode `tunai` + `customer_name` terisi | `total = 180000`, `total_cost = 156000`, `customer_name = null` (diabaikan karena tunai), label item `'Telur Ayam (Grosir)'`, stok `100 -> 97` | **PASS** |
| `WB-POS-02` | `CheckoutService::process` | `qty (99) > stock (5)` | Melempar `ValidationException` (`'Stok Kopi tidak cukup. Sisa stok: 5.'`), transaksi di-rollback, stok tetap `5` | **PASS** |
| `WB-POS-03` | `CheckoutService::cancel` | Pembatalan transaksi `utang` setelah checkout (`qty = 2`) | Stok kembali `95 -> 97`, record transaksi & item terhapus | **PASS** |
| `WB-POS-04` | `CheckoutService::process` | `price_type = 'grosir'` dikirim pada produk yang `wholesale_price === null` | Otomatis *fallback* ke harga satuan (`total = 4000`, nama `'Kopi'`) | **PASS** |

### 4.4. Modul Laporan & Profil Warung (`ReportController`, `User`)
| ID Uji | Target | Kondisi / Jalur yang Diuji | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :---: |
| `WB-REP-01` | `ReportController::settle` | Pelunasan `utang` $\rightarrow$ `qris` | `payment_method` berubah ke `'qris'`, `customer_name = 'Pak Budi'` tetap dipertahankan, flash `'Status utang transaksi ... berhasil dilunasi melalui QRIS.'` | **PASS** |
| `WB-REP-02` | `ReportController::settle` | Edit `customer_name` saja (`'Pak Joko'`), lalu kirim string kosong `''` | Nama berubah ke `'Pak Joko'` tanpa mengubah `payment_method`, kemudian menjadi `null` saat dikosongkan | **PASS** |
| `WB-REP-03` | `ReportController::settle` | Koreksi metode `tunai` $\rightarrow$ `qris` | `payment_method` berubah ke `'qris'`, flash `'Metode pembayaran transaksi ... berhasil diubah menjadi QRIS.'` | **PASS** |
| `WB-REP-04` | `ReportController::index` | Query `range=invalid_range` & `metode=transfer_bank` | Fallback aman ke `range = 'today'` dan `method = 'all'` | **PASS** |
| `WB-REP-05` | `ReportController::index` | Query alias `payment_method=utang` | Terbaca sebagai `method = 'utang'` | **PASS** |
| `WB-USR-01` | `User` accessors | `User` dengan `store_address = null` & `store_phone = null` | Accessor mengembalikan nilai default `'Jl. Ahmad Yani No. 88'` dan `'0812-3456-7890'` | **PASS** |
| `WB-EDGE-01` | `CheckoutService::process` | `product_id` sama dikirim dua kali dengan `price_type` berbeda (`satuan` + `grosir`) | Item digabung `qty = 2` dan memakai `price_type` terakhir (`grosir`, `unit_price = 60000`, `total = 120000`) | **TERVERIFIKASI** *(lihat Temuan 5.2)* |

---

## 5. Temuan Kode dari Pengujian Whitebox (*Code Findings*)

Berdasarkan inspeksi struktur kode dan hasil eksekusi jalur uji di atas, ditemukan hal-hal teknis berikut untuk menjadi catatan pengembang:

1. **Direktori `tests/Unit` Belum Tersedia (`phpunit.xml`)**
   - Pada [phpunit.xml](file:///d:/WarungKu/warungku/phpunit.xml#L8-L10), testsuite `Unit` menunjuk ke `tests/Unit` yang belum ada di sistem file sehingga perintah `php artisan test` tanpa flag `--testsuite=Feature` berhenti sebelum menjalankan suite `Feature`.
2. **Penggabungan Item Ganda di `CheckoutService::process`**
   - Pada [CheckoutService.php](file:///d:/WarungKu/warungku/app/Services/CheckoutService.php#L23-L28), array `$wantedTypes[$id]` menimpa tipe harga dengan entri terakhir apabila `product_id` yang sama dikirim dua kali dengan kombinasi `satuan` dan `grosir` sekaligus (`WB-EDGE-01`). Pada UI Kasir (`public/js/pos.js`), setiap produk memang hanya memiliki satu baris di `cart` dan satu `priceTypes` aktif, sehingga kasus ini tidak terjadi lewat UI normal, namun dapat terjadi bila endpoint API `/kasir/transaksi` dipanggil langsung dengan payload campuran.
3. **Accessor `User::getStoreAddressAttribute` & `getStorePhoneAttribute` Menutupi Fallback View**
   - Pada [User.php](file:///d:/WarungKu/warungku/app/Models/User.php#L23-L31), ketika `store_address` atau `store_phone` bernilai `null` / string kosong, accessor otomatis mengembalikan `'Jl. Ahmad Yani No. 88'` dan `'0812-3456-7890'` (`WB-USR-01`). Akibatnya, ekspresi fallback `?: 'Belum diisi'` di [show.blade.php](file:///d:/WarungKu/warungku/resources/views/store/show.blade.php#L55) dan [dashboard/index.blade.php](file:///d:/WarungKu/warungku/resources/views/dashboard/index.blade.php#L47-L53) tidak pernah tercapai (*unreachable branch*).
4. **Cakupan Validasi Foto Base64 pada `ProductController::payload`**
   - Pada [StoreProductRequest.php](file:///d:/WarungKu/warungku/app/Http/Requests/StoreProductRequest.php#L25), input `cropped_photo` divalidasi sebagai `['nullable', 'string']` dan baru dipastikan format gambarnya melalui regex `data:image/(png|jpeg|jpg|webp);base64,...` serta `base64_decode(..., true)` di [ProductController.php](file:///d:/WarungKu/warungku/app/Http/Controllers/ProductController.php#L102-L105). Bila format string tidak sesuai regex, kondisi `if` dilewati secara diam-diam tanpa pesan error ke pengguna.
5. **Pengujian Modul JavaScript & UI (`pos.js`, `product-form.js`, `WarungKuToast`)**
   - Jalur logika *frontend* (kanvas 4:3 `800×600`, sinkronisasi `sessionStorage` 3 detik lintas halaman, serta pemulihan `applySnapshotToCart`) belum tercakup oleh test runner JS otomatis dan dapat diuji lanjut pada tahap **Blackbox / Browser E2E Testing**.

---

## 6. Kesimpulan Whitebox Testing
- Seluruh alur logika inti pada sisi server (**Autentikasi**, **Manajemen Produk & Harga Satuan/Grosir**, **Transaksi Kasir & Pembatalan/Undo**, serta **Laporan Pelunasan Utang, Edit Metode, Edit Nama Pengutang, PDF, & CSV Anti-Formula Injection**) berjalan sesuai ekspektasi logika kode (`6/6` PHPUnit Feature Test lulus dan `19/19` jalur uji *whitebox* terverifikasi lulus).
- Tidak ada perubahan kode sumber maupun modifikasi data pada database MySQL `warungku` selama proses pengujian ini.

## 7. Tindak Lanjut Perbaikan (27 Desember 2026)

Temuan yang dapat diperbaiki dari laporan ini telah ditindaklanjuti:

- Baris transaksi untuk produk yang sama dengan tipe harga satuan dan grosir berbeda kini dipisahkan agar harga, biaya, dan subtotal masing-masing tetap benar; stok tetap diperiksa dan dikurangi berdasarkan total kuantitas produk.
- Accessor alamat dan nomor HP tidak lagi mengganti nilai kosong dengan data contoh, sehingga label fallback pada profil dan dashboard tampil.
- Foto hasil pemotongan dengan format data URI atau Base64 tidak valid kini ditolak melalui validasi form dengan pesan kesalahan.
- Referensi testsuite `tests/Unit` yang belum tersedia dihapus dari konfigurasi PHPUnit. Perintah `php artisan test` kini menjalankan suite yang tersedia.

Verifikasi regresi setelah perubahan: `php artisan test` — **9 passed (62 assertions)**; `vendor\bin\pint --test` — **lulus**. Ke-19 probe whitebox terdahulu tidak dijalankan ulang dalam tindak lanjut ini.
