# Hasil Pengujian UAT (*User Acceptance Testing*) - WarungKu

- **Tanggal Pengujian:** 7 Desember 2026
- **Metode Pengujian:** UAT terpandu melalui browser dari perspektif pemilik warung, disertai verifikasi hasil test Laravel dan kondisi data aplikasi.
- **Lingkungan Pengujian:** Laravel 12, PHP, Chromium/Playwright, dashboard desktop dan viewport mobile.
- **Aplikasi:** `http://127.0.0.1:8000`
- **Tahap Sebelumnya:** [Hasil Blackbox Testing](./blackbox-testing.md) dan [Hasil Whitebox Testing](./whitebox-testing.md)

---

## 1. Ringkasan Eksekutif

| Kelompok Penerimaan | Jumlah Skenario | Diterima | Tidak Diterima | Persentase |
| :--- | ---: | ---: | ---: | ---: |
| Masuk dan operasional harian | 3 | 3 | 0 | 100% |
| Kasir dan penanganan kesalahan | 3 | 3 | 0 | 100% |
| Stok dan laporan | 3 | 3 | 0 | 100% |
| Profil dan penggunaan mobile | 2 | 2 | 0 | 100% |
| **Total** | **11** | **11** | **0** | **100%** |

**Keputusan penerimaan:** **DITERIMA untuk penggunaan tahap pengujian/staging** berdasarkan kriteria penerimaan yang diuji.

Pengujian UAT difokuskan pada manfaat dan kebutuhan pengguna pemilik warung, bukan pada detail implementasi kode. Pengujian transaksi uji dibatalkan melalui fitur undo sehingga stok dan transaksi tidak meninggalkan perubahan permanen.

---

## 2. Peserta dan Peran Pengujian

| Peran | Pelaksanaan Pengujian | Status |
| :--- | :--- | :--- |
| Pemilik warung (simulasi) | Menilai dashboard, kasir, stok, laporan, profil, dan kemudahan penggunaan | Dilaksanakan oleh tim pengujian |
| Pengguna kasir (simulasi) | Menilai pencarian produk, keranjang, metode pembayaran, penyimpanan transaksi, dan undo | Dilaksanakan oleh tim pengujian |
| Penguji teknis | Memverifikasi hasil browser, PHPUnit, dan integritas data | Dilaksanakan oleh tim pengujian |

UAT ini merupakan UAT terinternal berbasis skenario. Persetujuan formal dari pemilik warung asli tetap direkomendasikan sebelum rilis produksi.

---

## 3. Kriteria Penerimaan

Sistem dinilai diterima apabila:

- Pemilik dapat masuk dan melihat ringkasan operasional.
- Kasir dapat mencari produk, menambahnya ke keranjang, memilih metode pembayaran, dan menyimpan transaksi.
- Kesalahan transaksi dapat dibatalkan dengan cepat sehingga stok dikembalikan.
- Pemilik dapat mencari dan memantau stok.
- Pemilik dapat menyaring laporan serta membuka tampilan cetak PDF.
- Informasi warung dapat dibuka dan diedit melalui form.
- Tampilan utama dapat digunakan pada perangkat mobile tanpa horizontal overflow.
- Hasil pengujian regresi fitur tetap lulus.

---

## 4. Skenario UAT

### 4.1. Masuk dan Operasional Harian

| ID | Skenario Pengguna | Kriteria Penerimaan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| UAT-01 | Pemilik membuka aplikasi dan masuk menggunakan akun warung | Pengguna berhasil masuk dan diarahkan ke Dashboard | Login berhasil; halaman menampilkan nama `Warung Berkah` dan pemilik `Matos` | **DITERIMA** |
| UAT-02 | Pemilik memantau penjualan hari ini | Penjualan, jumlah transaksi, rata-rata transaksi, dan peringatan stok tersedia | Ringkasan tampil: penjualan, 2 transaksi, dan 3 produk stok menipis | **DITERIMA** |
| UAT-03 | Pemilik membuka menu utama aplikasi | Menu Kasir, Stok, Laporan, dan Profil dapat digunakan | Semua menu dapat dibuka dan menuju halaman yang sesuai | **DITERIMA** |

### 4.2. Kasir dan Penanganan Kesalahan

| ID | Skenario Pengguna | Kriteria Penerimaan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| UAT-04 | Kasir mencari `Teh Kotak` di katalog | Produk yang dicari tampil dengan harga dan stok | Produk `Teh Kotak`, harga `Rp 5.000`, dan stok tampil | **DITERIMA** |
| UAT-05 | Kasir menyimpan satu item dengan metode Tunai | Keranjang diperbarui dan transaksi mendapat konfirmasi tersimpan | Total `Rp 5.000`; transaksi `TRX-261207-0003` tersimpan dan toast konfirmasi tampil | **DITERIMA** |
| UAT-06 | Kasir salah input lalu menggunakan undo | Stok dikembalikan dan transaksi uji tidak tetap tersimpan | Tombol undo tersedia dan berhasil dieksekusi; stok kembali `19`; transaksi terbaru tetap `TRX-261207-0002` | **DITERIMA** |

### 4.3. Stok dan Laporan

| ID | Skenario Pengguna | Kriteria Penerimaan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| UAT-07 | Pemilik mencari produk `Beras` pada halaman stok | Hasil pencarian menampilkan produk yang relevan | Produk `Beras` tampil pada hasil pencarian | **DITERIMA** |
| UAT-08 | Pemilik menyaring laporan metode QRIS | Laporan menampilkan transaksi dan ringkasan QRIS yang sesuai | 1 transaksi QRIS ditampilkan; ringkasan dan transaksi `TRX-261207-0002` sesuai | **DITERIMA** |
| UAT-09 | Pemilik mencetak/membuka laporan PDF QRIS | Tampilan cetak memuat periode, ringkasan, dan tabel transaksi | Tampilan PDF menampilkan periode, total `Rp 65.000`, laba `Rp 10.000`, dan daftar transaksi | **DITERIMA** |

### 4.4. Profil dan Mobile

| ID | Skenario Pengguna | Kriteria Penerimaan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| UAT-10 | Pemilik membuka informasi warung dan form edit | Identitas warung dapat dilihat serta form edit tersedia | Nama warung, pemilik, alamat, nomor HP, email, dan tombol `Simpan Perubahan` tampil | **DITERIMA** |
| UAT-11 | Pemilik membuka dashboard dari perangkat mobile | Tampilan utama terbaca dan tidak menimbulkan horizontal overflow | Pada viewport 390 x 844, lebar dokumen 375 px, lebar viewport 375 px, selisih overflow 0, dan menu bawah tersedia | **DITERIMA** |

---

## 5. Bukti Pengujian

### 5.1. Bukti Browser

Tangkapan layar UAT disimpan pada sesi pengujian:

- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/uat-dashboard.png`
- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/uat-pos.png`
- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/uat-profile-edit.png`
- `C:/Users/Asus Vivobook S14/.copilot/session-state/bd27e7b6-adac-4b99-aa7e-84fc3a6ab569/files/uat-mobile-dashboard.png`

### 5.2. Bukti Integritas Data

Verifikasi melalui Eloquent menghasilkan:

```text
transactions=47
latest=TRX-261207-0002
teh_stock=19
```

Ini menunjukkan transaksi UAT dibatalkan dan stok dikembalikan ke kondisi semula.

### 5.3. Bukti Pengujian Regresi

Perintah:

```text
php artisan test --testsuite=Feature
```

Hasil:

```text
Tests:    6 passed (46 assertions)
Duration: 0.50s
```

---

## 6. Evaluasi Kelayakan Bisnis

| Area | Penilaian Pemilik | Status |
| :--- | :--- | :--- |
| Kemudahan masuk dan navigasi | Ringkas, menu jelas, dan alur utama mudah diikuti | Sesuai |
| Pemantauan operasional | Dashboard memberikan ringkasan penjualan dan peringatan stok | Sesuai |
| Kecepatan kasir | Pencarian produk, keranjang, dan penyimpanan transaksi dapat dilakukan dari satu halaman | Sesuai |
| Pengamanan kesalahan kasir | Undo menyediakan pembatalan sesaat yang memulihkan stok | Sesuai |
| Pengelolaan stok | Pencarian produk mendukung akses cepat ke daftar stok | Sesuai |
| Pelaporan | Filter laporan, ringkasan QRIS, dan tampilan PDF tersedia | Sesuai |
| Informasi warung | Profil dan form edit dapat diakses | Sesuai |
| Penggunaan mobile | Dashboard dan navigasi bawah tetap dapat digunakan | Sesuai |

---

## 7. Temuan dan Batasan

### 7.1. Temuan

Tidak ada temuan kritis atau mayor yang menghambat penerimaan pada 11 skenario UAT.

### 7.2. Batasan

1. UAT ini belum melibatkan tanda tangan formal dari pemilik warung asli.
2. Penyimpanan/pendataan foto produk tidak dijadikan perubahan permanen untuk menjaga integritas data demo.
3. Pembayaran QRIS nyata tidak diuji dengan gateway pembayaran eksternal karena aplikasi mencatat metode QRIS sebagai pilihan transaksi.
4. Pengujian dilakukan pada lingkungan lokal, bukan pada server produksi.

---

## 8. Keputusan Akhir

Berdasarkan 11 skenario penerimaan pengguna yang diuji:

- **11 skenario diterima**
- **0 skenario tidak diterima**
- **Tingkat penerimaan UAT: 100%**

**Kesimpulan:** Sistem WarungKu **DITERIMA untuk lanjut ke tahap staging/pre-rilis** dan direkomendasikan untuk UAT lanjutan bersama pemilik warung sebenarnya sebelum deployment produksi.
