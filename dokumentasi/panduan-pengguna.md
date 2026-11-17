# Panduan Pengguna Website WarungKu

![Logo WarungKu](./assets/logo-sidebar.png)

Selamat datang di panduan penggunaan **WarungKu — Sistem Manajemen Digital UMKM**. Dokumen ini menjelaskan langkah demi langkah cara menggunakan seluruh fitur yang tersedia pada website baik melalui komputer (*desktop*) maupun ponsel (*mobile*).

---

## 1. Masuk, Pendaftaran, & Pemulihan Akun

### 1.1. Masuk ke Akun (*Login*)
1. Buka halaman **Login** (`/login`).
2. Masukkan **Email atau Username** serta **Password** akun warung Anda.
3. Tekan dan tahan ikon mata pada kolom password jika ingin mengintip password yang diketik (otomatis tertutup kembali setelah dilepas).
4. Centang **Ingat saya** bila ingin tetap masuk di perangkat tersebut, lalu klik **Masuk Sekarang**.

### 1.2. Mendaftarkan Akun Warung Baru (*Daftar*)
1. Klik tautan **Buat akun** di bagian bawah halaman Login (`/daftar`).
2. Isi **Nama warung**, **Nama pemilik**, **Email**, **Password** (minimal 8 karakter), dan **Ulangi password**.
3. Klik **Buat Akun**, lalu lakukan verifikasi email pada halaman **Verifikasi Email**.
   - *Catatan Mode Lokal:* Pada lingkungan pengembangan lokal, klik tombol **Verifikasi Sekarang** yang tersedia langsung di halaman verifikasi.

### 1.3. Lupa Password
1. Klik **Lupa password?** pada halaman Login (`/lupa-password`).
2. Masukkan email akun warung yang terdaftar, lalu klik **Kirim Tautan Pemulihan**.
3. Buka tautan reset password, masukkan password baru Anda, dan klik **Simpan Password Baru**.

---

## 2. Halaman Dashboard (`/dashboard`)
Halaman **Dashboard** menampilkan kondisi usaha Anda secara ringkas:
- **Kartu Ringkasan Hari Ini:** Menampilkan total **Penjualan hari ini** (beserta persentase kenaikan/penurunan dibanding kemarin), jumlah **Transaksi hari ini** (beserta rata-rata nilai per transaksi), dan jumlah produk dengan **Stok menipis**.
- **Grafik Penjualan Mingguan:** Menampilkan grafik batang omzet penjualan selama **7 hari terakhir** lengkap dengan nominal harian di atas setiap batang.
- **Stok Perlu Perhatian:** Daftar produk yang stoknya berada pada atau di bawah batas minimum. Klik tombol **Tambah stok** pada produk terkait untuk langsung menuju halaman pengeditan stok.

---

## 3. Halaman Kasir / POS (`/kasir`)
Halaman **Kasir** digunakan untuk melayani pembelian pelanggan dengan cepat:
1. **Mencari & Memilih Produk:**
   - Gunakan kolom **Cari nama produk...** atau klik tombol filter kategori di bagian atas katalog.
   - Klik kartu produk untuk menambahkannya ke dalam **Keranjang**.
   - Produk yang memiliki harga grosir akan menampilkan keterangan **`Grosir: Rp ...`** pada kartu katalog.
2. **Mengatur Keranjang & Tipe Harga (Satuan / Grosir):**
   - Gunakan tombol **`+`** dan **`−`** di keranjang untuk mengatur jumlah barang, atau ikon tempat sampah untuk menghapus item.
   - Jika produk memiliki harga grosir, Anda dapat memilih tombol **`Satuan`** atau **`Grosir`** langsung pada baris item di keranjang. Total harga akan otomatis menyesuaikan.
   - *Pada Tampilan Mobile/Tablet:* Ketuk bilah keranjang di bagian bawah layar (**Lihat & bayar →** / **Buka keranjang**) untuk membuka panel keranjang.
3. **Memilih Metode Pembayaran:**
   - Pilih salah satu metode pembayaran: **Tunai**, **Utang**, atau **QRIS**.
   - Jika memilih **Utang**, akan muncul kolom **Nama pelanggan (opsional)** untuk mencatat nama pembeli yang mengutang.
4. **Menyimpan & Membatalkan Transaksi Instan (*Undo*):**
   - Klik **Simpan transaksi**.
   - Pop-up hijau **`Transaksi TRX-... tersimpan`** akan muncul di bagian atas layar selama **3 detik** (dan tetap terlihat meskipun Anda berpindah halaman).
   - **Membatalkan Transaksi:** Jika terjadi kesalahan sesaat setelah menyimpan, klik ikon silang (**`×`**) pada pop-up tersebut sebelum 3 detik habis. Transaksi akan otomatis dibatalkan, stok dikembalikan, dan produk yang dipilih tetap tersimpan di dalam keranjang.

---

## 4. Halaman Stok Barang (`/stok`)
Halaman **Stok Barang** menampilkan ringkasan **Total stok**, **Nilai modal stok**, dan **Potensi keuntungan**, serta daftar seluruh produk warung.

### 4.1. Menambah & Mengubah Produk
1. Klik tombol **+ Tambah produk** (atau ikon pensil **Edit** pada baris produk).
2. Isi informasi dasar:
   - **Nama produk**
   - **Kategori** (pilih dari daftar atau ketik pada kolom **Atau kategori baru**)
   - **Jumlah stok** dan **Batas stok menipis**
3. Isi informasi harga:
   - **Harga modal satuan (Rp)** dan **Harga jual satuan (Rp)** *(Wajib diisi)*.
   - **Harga modal grosir (Rp) (opsional)** dan **Harga jual grosir (Rp) (opsional)** *(Boleh dikosongkan bila produk tidak dijual grosir)*.
   - Kotak pratinjau di bawahnya akan otomatis menghitung **Keuntungan per unit (Satuan)**, **Keuntungan per grosir**, dan **Potensi keuntungan satuan (dari stok)**.
4. **Mengatur Foto Produk Sesuai Frame Kasir (4:3):**
   - Pilih file foto (`JPG`, `PNG`, atau `WEBP`).
   - Pada panel **Sesuaikan Ukuran & Posisi Gambar**:
     - Geser gambar langsung di dalam kotak **Frame Tampilan Kasir (4:3)**.
     - Gunakan **slider ukuran (`25%`–`300%`)** atau tombol **`−`** / **`+`** untuk memperkecil/memperbesar gambar.
     - Gunakan tombol cepat **Pas Frame (Utuh)**, **Penuhi Frame**, atau **Tengah**.
   - **Mengedit Ulang Ukuran Foto Tanpa Upload Ulang:** Jika produk sudah pernah disimpan dengan foto, cukup buka halaman **Ubah produk** — panel pengatur ukuran langsung aktif dan Anda dapat mengubah kembali ukuran/posisi foto tanpa perlu memilih file ulang.
5. Klik **Simpan produk** / **Simpan perubahan**.

---

## 5. Halaman Laporan Transaksi (`/laporan`)
Halaman **Laporan** menyajikan rekapitulasi penjualan berdasarkan periode (**Hari ini**, **7 hari**, **Bulan ini**, atau **Pilih tanggal**):
1. **Ringkasan Keuangan:** Menampilkan **Total penjualan**, **Pendapatan tunai**, **Pendapatan utang**, **Pendapatan QRIS**, dan **Laba kotor**.
2. **Filter Metode Transaksi:** Gunakan tab **Semua**, **Tunai**, **Utang**, atau **QRIS** untuk menyaring daftar transaksi.
3. **Mengelola Transaksi Utang (Pelunasan & Edit Nama Pengutang):**
   - **Tandai Lunas:** Pada transaksi berstatus **Utang**, klik tombol **`Tunai`** atau **`QRIS`** pada bagian **Tandai Lunas** (baik di baris transaksi maupun di dalam *Lihat detail*) jika pelanggan sudah membayar utangnya.
   - **Isi / Edit Nama Pengutang:** Klik tombol **Isi nama** atau **Edit nama** pada transaksi utang untuk menambahkan atau memperbaiki nama orang yang mengutang, lalu klik **Simpan**.
4. **Mengedit Metode Pembayaran (Tunai / QRIS / Utang):**
   - Jika terjadi kesalahan saat memilih metode pembayaran di kasir, klik tombol **Edit metode** pada baris transaksi (atau buka *Lihat detail*), lalu pilih metode pembayaran yang benar (**Tunai**, **QRIS**, atau **Utang**).
5. **Ekspor Laporan:**
   - Klik **Cetak PDF** untuk membuka tampilan cetak laporan siap-print.
   - Klik **Unduh CSV** untuk mengunduh data detail transaksi dalam format spreadsheet (`.csv`).

---

## 6. Halaman Informasi Warung (`/profil-warung`)
- Diakses melalui menu **Informasi Warung** di sidebar, tombol nama warung di bagian atas (*topbar*), atau tab **Warung** pada navigasi bawah (*mobile*).
- Menampilkan **Nama Warung**, **Nama Pemilik Warung**, **Alamat Warung**, **Nomor HP / WhatsApp**, dan **Email Akun**.
- Klik tombol **Edit Informasi Warung** untuk memperbarui identitas dan kontak warung Anda.

---

## 7. Mode Tampilan Terang (*Light*) & Gelap (*Dark Mode*)
- Website **WarungKu** menyediakan 2 mode tampilan: **Mode Light** (tampilan terang bawaan) dan **Mode Dark** (tampilan gelap yang nyaman di mata).
- Klik tombol **Dark / Light** (berikon bulan/matahari) di bagian kanan atas (*topbar* pada halaman aplikasi maupun di pojok kanan atas halaman Login) untuk beralih mode kapan saja.
- Pilihan tema Anda disimpan secara otomatis di browser sehingga tetap bertahan saat berpindah halaman.
