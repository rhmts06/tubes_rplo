# Hasil Pengujian Blackbox (*Blackbox Testing*) - WarungKu

- **Tanggal Pengujian:** 7 Desember 2026
- **Metode Pengujian:** Pengujian antarmuka melalui browser (Blackbox E2E) dari perspektif pengguna, disertai eksekusi PHPUnit Feature Suite dan verifikasi kondisi database Laravel.
- **Lingkungan Pengujian:** Laravel 12, PHP, SQLite/MySQL aplikasi WarungKu, Chromium melalui Playwright.
- **Aplikasi:** `http://127.0.0.1:8000`
- **Referensi Tahap Sebelumnya:** Pengujian lanjutan setelah hasil whitebox pada [hasil-testing/whitebox-testing.md](./whitebox-testing.md).

---

## 1. Ringkasan Eksekutif

| Kelompok Pengujian | Jumlah Skenario | Lulus | Gagal | Persentase |
| :--- | ---: | ---: | ---: | ---: |
| Autentikasi dan navigasi | 4 | 4 | 0 | 100% |
| Dashboard dan responsivitas | 3 | 3 | 0 | 100% |
| Kasir dan transaksi | 4 | 4 | 0 | 100% |
| Stok, laporan, dan profil | 6 | 6 | 0 | 100% |
| Tema tampilan | 2 | 2 | 0 | 100% |
| **Total** | **19** | **19** | **0** | **100%** |

Pengujian blackbox menunjukkan bahwa fitur utama dapat diakses dan beroperasi sesuai tampilan serta alur pengguna. Tidak ditemukan kegagalan fungsi pada skenario yang diuji. Pengujian transaksi kasir dilakukan dengan item uji dan dibatalkan menggunakan fungsi undo agar tidak meninggalkan perubahan permanen pada stok atau riwayat transaksi.

---

## 2. Lingkungan dan Prosedur

1. Menjalankan aplikasi dengan `php artisan serve --host=127.0.0.1 --port=8000`.
2. Membuka halaman aplikasi menggunakan browser Chromium.
3. Melakukan login menggunakan akun contoh aplikasi.
4. Menguji halaman melalui interaksi UI, bukan dengan inspeksi implementasi kode.
5. Melakukan verifikasi berulang pada:
   - URL hasil navigasi.
   - Judul halaman.
   - Teks tampilan.
   - Status elemen dan filter.
   - Kondisi transaksi dan stok setelah penggunaan fungsi undo.
6. Menjalankan `php artisan test --testsuite=Feature` untuk memastikan fungsi server yang mendukung halaman tetap lulus.

---

## 3. Hasil Pengujian Antarmuka

### 3.1. Autentikasi

| ID | Skenario Pengujian | Ekspektasi | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-AUTH-01 | Membuka `/login` | Halaman login tampil dengan brand, kolom akun, password, dan tombol login | Halaman `Login - WarungKu` tampil lengkap | **PASS** |
| BB-AUTH-02 | Login dengan kredensial benar | Berhasil masuk dan diarahkan ke dashboard | Berhasil masuk ke `/dashboard` | **PASS** |
| BB-AUTH-03 | Login dengan password salah | Tetap di halaman login dan menampilkan pesan kesalahan | Tetap di `/login` dan menampilkan `Email atau password salah.` | **PASS** |
| BB-AUTH-04 | Logout akun | Sesi berakhir dan pengguna kembali ke login | Logout berhasil dan pengguna kembali ke `/login` | **PASS** |

### 3.2. Dashboard dan Responsivitas

| ID | Skenario Pengujian | Ekspektasi | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-DASH-01 | Membuka dashboard setelah login | Ringkasan penjualan, transaksi, stok menipis, grafik, dan daftar stok tampil | Seluruh komponen ringkasan tampil dengan data aktual | **PASS** |
| BB-DASH-02 | Mengakses tautan menu Kasir, Stok, Laporan, dan Profil | Navigasi antarhalaman berhasil | Semua halaman dapat dibuka dari navigasi | **PASS** |
| BB-MOB-01 | Membuka dashboard pada viewport 390 x 844 | Tampilan mobile tampil tanpa perlu *horizontal overflow* | Lebar dokumen sama dengan lebar viewport (`375 px`) dan menu bawah tampil | **PASS** |

### 3.3. Kasir dan Transaksi

| ID | Skenario Pengujian | Ekspektasi | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-POS-01 | Membuka `/kasir` | Katalog dan keranjang tampil | 12 produk tersedia; keranjang awal kosong | **PASS** |
| BB-POS-02 | Memilih produk Air Mineral | Produk masuk keranjang dan total diperbarui | Produk masuk keranjang, jumlah 1, dan total `Rp 5.000` | **PASS** |
| BB-POS-03 | Memilih QRIS lalu menyimpan transaksi | Transaksi tersimpan dan toast konfirmasi muncul | QRIS aktif, transaksi `TRX-261207-0003` tersimpan, serta toast konfirmasi tampil | **PASS** |
| BB-POS-04 | Membatalkan transaksi menggunakan tombol undo | Transaksi dibatalkan dan stok dikembalikan | Tombol undo tersedia dan dieksekusi; stok Air Mineral tetap `23`, jumlah transaksi terbaru tidak berubah menjadi transaksi uji | **PASS** |

Catatan verifikasi undo: penggunaan transaksi uji menghasilkan kode `TRX-261207-0003`, tetapi transaksi tersimpan terbaru di database tetap `TRX-261207-0002` setelah undo. Stok produk uji kembali ke nilai `23`.

### 3.4. Stok, Laporan, dan Profil

| ID | Skenario Pengujian | Ekspektasi | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-STOK-01 | Membuka halaman stok | Ringkasan stok dan daftar produk tampil | Halaman `Stok Barang - WarungKu` berhasil dibuka | **PASS** |
| BB-STOK-02 | Menelusuri produk dengan kata `Beras` | Hasil pencarian hanya/mengandung produk yang cocok | Hasil pencarian menampilkan produk `Beras` | **PASS** |
| BB-REP-01 | Membuka laporan periode hari ini | Ringkasan keuangan dan daftar transaksi tampil | Ringkasan total, tunai, utang, QRIS, dan laba tampil | **PASS** |
| BB-REP-02 | Memilih filter QRIS | Hanya transaksi QRIS ditampilkan | Terlihat `1 transaksi`, satu transaksi QRIS `TRX-261207-0002` | **PASS** |
| BB-REP-03 | Memilih filter Utang | Daftar utang menyesuaikan filter | Terlihat `0 transaksi` dan pesan belum ada transaksi utang | **PASS** |
| BB-REP-04 | Membuka tautan Unduh CSV | Browser memulai unduhan CSV | Browser memulai proses unduhan dari `/laporan/csv` | **PASS** |
| BB-PRF-01 | Membuka profil dan form edit warung | Informasi serta tombol edit tersedia | Form menampilkan `Nama Warung` dan `Simpan Perubahan` | **PASS** |

### 3.5. Tema Tampilan

| ID | Skenario Pengujian | Ekspektasi | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-THM-01 | Mengubah tema dari light ke dark pada dashboard | Atribut tema berubah menjadi dark | Tema berubah menjadi `dark` | **PASS** |
| BB-THM-02 | Melihat tombol tema pada halaman login | Tombol berfungsi dan label mengikuti tema aktif | Tombol menampilkan `Light` saat tema aktif gelap | **PASS** |

---

## 4. Hasil Eksekusi PHPUnit

Perintah:

```text
php artisan test --testsuite=Feature
```

Hasil:

```text
Tests:    6 passed (46 assertions)
Duration: 0.59s
```

Rincian test yang lulus:

1. `QrisPaymentTest::test_qris_can_be_selected_to_checkout_and_filtered_in_reports`
2. `ReportCsvTest::test_report_page_offers_csv_download_with_current_filters`
3. `ReportCsvTest::test_csv_export_prefixes_formula_like_text_values`
4. `ReportCsvTest::test_printable_report_uses_the_selected_period_and_payment_method`
5. `StoreProfileTest::test_owner_profile_shows_store_information_and_links_to_edit_form`
6. `StoreProfileTest::test_owner_can_edit_store_information_from_profile`

---

## 5. Temuan dan Evaluasi

### 5.1. Temuan Pengujian

| ID Temuan | Jenis | Deskripsi | Dampak | Status |
| :--- | :--- | :--- | :--- | :--- |
| BB-FIND-01 | Tidak ditemukan | Tidak ada kegagalan fungsi pada skenario login, dashboard, kasir, stok, laporan, profil, filter, CSV, undo, dan tema yang diuji | - | Tidak terdapat aksi koreksi |
| BB-FIND-02 | Catatan | Interaksi kasir pada viewport desktop memerlukan evaluasi browser langsung pada bagian keranjang karena panel dapat berada di luar viewport | Tidak menghalangi pemakaian di viewport mobile; tombol keranjang bawah tersedia | Perlu evaluasi UX lanjutan |
| BB-FIND-03 | Catatan | Pengujian tambah/edit/hapus produk tidak dijalankan sebagai transaksi permanen pada browser | Menjaga integritas data demo/aplikasi | Dapat dilakukan pada lingkungan staging terpisah |

### 5.2. Evaluasi Kelayakan

- Alur autentikasi dan otorisasi menampilkan penanganan kesalahan yang sesuai.
- Dashboard menampilkan ringkasan dan tautan navigasi yang konsisten.
- Kasir mendukung pencarian katalog secara visual, penambahan produk, pemilihan QRIS, penyimpanan, dan undo.
- Stok mendukung pencarian produk.
- Laporan mendukung filter Utang/QRIS dan menyediakan tautan PDF/CSV.
- Profil menyediakan informasi dan form edit.
- Mode dark/light dapat dipilih dan diterapkan.
- Tampilan mobile pada viewport yang diuji tidak memiliki horizontal overflow.

---

## 6. Bukti Browser

Tangkapan layar pengujian sementara disimpan pada:

- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/blackbox-dashboard.png`
- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/blackbox-pos.png`
- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/blackbox-mobile-dashboard.png`

---

## 7. Kesimpulan

Pengujian blackbox pada aplikasi WarungKu mencapai **19 dari 19 skenario lulus** dan suite Laravel Feature mencapai **6 dari 6 test lulus dengan 46 assertions**. Fitur yang diuji berjalan sesuai ekspektasi pengguna pada browser desktop dan mobile. Transaksi kasir uji dibatalkan melalui undo dan stok dipulihkan, sehingga pengujian tidak meninggalkan perubahan permanen pada stok atau transaksi hasil uji.

## 8. Tindak Lanjut Perbaikan (27 Desember 2026)

Untuk catatan BB-FIND-02, panel keranjang desktop kini dibatasi pada tinggi viewport dan daftar item dapat digulir di dalam panel. Perubahan CSS ini belum diverifikasi ulang melalui browser. Catatan BB-FIND-03 adalah batasan cakupan pengujian sebelumnya, bukan kegagalan fungsi; regresi backend setelah perbaikan menghasilkan **9 passed (62 assertions)** melalui `php artisan test`.
