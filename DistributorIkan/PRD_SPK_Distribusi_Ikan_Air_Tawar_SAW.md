# PRD — Sistem Pendukung Keputusan Operasional Distribusi Ikan Air Tawar Menggunakan Metode SAW

## 1. Ringkasan Produk

Sistem ini adalah aplikasi web berbasis PHP Native dan MySQL/MySQLi untuk membantu usaha distribusi ikan air tawar dalam mengelola data pelanggan, jenis ikan, stok, harga khusus pelanggan, pesanan, serta menentukan prioritas operasional menggunakan metode Simple Additive Weighting (SAW).

Sistem dibuat untuk kebutuhan Tugas Akhir 3 mahasiswa dengan pembagian modul yang seimbang. Setiap mahasiswa memiliki modul yang menerapkan metode SAW masing-masing, sehingga beban pengerjaan tidak hanya berada pada satu orang.

Nama usaha sementara: **Usaha Distribusi Ikan Air Tawar**  
Nama usaha final: **[Nama Usaha]**

---

## 2. Tujuan Sistem

Tujuan sistem adalah:

1. Membantu pengelolaan data pelanggan, jenis ikan, stok, harga khusus pelanggan, dan pesanan.
2. Membantu menentukan prioritas distribusi pesanan ikan air tawar menggunakan metode SAW.
3. Membantu menentukan prioritas pengadaan atau restock ikan air tawar menggunakan metode SAW.
4. Membantu menentukan prioritas pelanggan distribusi ikan air tawar menggunakan metode SAW.
5. Menyediakan laporan hasil perhitungan prioritas yang dapat dicetak melalui fitur print browser.

---

## 3. Teknologi yang Digunakan

Sistem wajib menggunakan:

- PHP Native
- MySQL / MySQLi
- HTML
- CSS Custom / Native CSS
- JavaScript Native
- Font Awesome jika dibutuhkan
- Native Browser Print menggunakan HTML, CSS `@media print`, dan JavaScript `window.print()`

Sistem tidak boleh menggunakan:

- Laravel
- CodeIgniter
- Bootstrap
- Tailwind
- FPDF
- Dompdf
- TCPDF
- mPDF

---

## 4. Pengguna Sistem

### 4.1 Admin

Admin adalah pengguna utama sistem yang memiliki akses untuk:

- Login ke dashboard admin.
- Mengelola data pelanggan.
- Mengelola data jenis ikan.
- Mengelola stok ikan.
- Mengelola harga khusus pelanggan.
- Mengelola data pesanan.
- Mengelola kriteria dan bobot setiap modul SAW.
- Mengelola nilai alternatif.
- Menjalankan perhitungan SAW.
- Melihat hasil ranking.
- Mencetak laporan.

### 4.2 Pemilik Usaha

Pemilik usaha dapat melihat:

- Ringkasan dashboard.
- Data pesanan.
- Data stok ikan.
- Hasil ranking prioritas distribusi.
- Hasil ranking prioritas pengadaan stok.
- Hasil ranking prioritas pelanggan.
- Laporan hasil prioritas.

Untuk implementasi awal, role `pemilik` boleh menggunakan akses yang sama seperti admin atau dibuat read-only jika memungkinkan.

---

## 5. Prinsip Pembagian Modul

Sistem harus dibagi menjadi 3 modul utama yang seimbang:

1. M. Ramzy Syahputra  
   Modul SAW Prioritas Distribusi Pesanan.

2. Ridho Pratama Putra  
   Modul SAW Prioritas Pengadaan Stok.

3. Ach Alfarizi Al-Ghazali  
   Modul SAW Prioritas Pelanggan.

Setiap modul wajib memiliki:

- Data alternatif
- Data kriteria
- Bobot kriteria
- Nilai alternatif
- Normalisasi metode SAW
- Perhitungan nilai akhir
- Ranking prioritas
- Laporan hasil perhitungan
- Cetak laporan berbasis browser print

Sistem tidak boleh hanya memiliki satu modul SAW. Ketiga modul harus sama-sama memiliki proses perhitungan SAW agar pembagian Tugas Akhir antar anggota seimbang.

---

## 6. Modul 1 — Prioritas Distribusi Pesanan

### 6.1 Identitas Modul

Nama mahasiswa: **M. Ramzy Syahputra**

Judul individu:

**Sistem Pendukung Keputusan Prioritas Distribusi Pesanan Ikan Air Tawar Menggunakan Metode Simple Additive Weighting Berbasis Web pada [Nama Usaha]**

### 6.2 Fokus Modul

Modul ini digunakan untuk menentukan pesanan pelanggan mana yang harus diprioritaskan untuk dikirim terlebih dahulu.

### 6.3 Alternatif

Alternatif pada modul ini adalah **data pesanan pelanggan**.

### 6.4 Kriteria SAW

| Kode | Kriteria | Jenis | Keterangan |
|---|---|---|---|
| C1 | Jumlah Pesanan | Benefit | Semakin besar jumlah pesanan, semakin tinggi prioritas. |
| C2 | Jarak Pengiriman | Cost | Semakin dekat jarak pengiriman, semakin tinggi prioritas. |
| C3 | Prioritas Pelanggan | Benefit | Pelanggan tetap atau utama mendapat nilai lebih tinggi. |
| C4 | Waktu Pemesanan | Benefit | Semakin lama pesanan menunggu, semakin tinggi prioritas. |
| C5 | Ketersediaan Stok | Benefit | Pesanan dengan stok tersedia lebih diprioritaskan. |
| C6 | Nilai Transaksi | Benefit | Semakin besar total transaksi, semakin tinggi prioritas. |

### 6.5 Aturan Nilai Otomatis

Waktu pemesanan tidak boleh memakai tanggal mentah. Gunakan:

```text
lama_menunggu = tanggal_sekarang - tanggal_pesanan
```

Ketersediaan stok dihitung otomatis:

```text
Jika stok >= jumlah_pesanan       -> nilai = 100
Jika stok < jumlah_pesanan dan >0 -> nilai = 50
Jika stok <= 0                    -> nilai = 0
```

Nilai transaksi diambil dari `total_harga` pada tabel `pesanan`.

### 6.6 Fitur Modul Ramzy

- Kelola kriteria distribusi.
- Kelola bobot distribusi.
- Kelola nilai alternatif pesanan.
- Proses normalisasi SAW distribusi.
- Hitung nilai akhir SAW distribusi.
- Menampilkan ranking prioritas distribusi pesanan.
- Cetak laporan hasil prioritas distribusi pesanan.

### 6.7 Output Modul Ramzy

- Matriks nilai awal distribusi.
- Matriks normalisasi distribusi.
- Nilai akhir distribusi.
- Ranking prioritas distribusi pesanan.
- Rekomendasi urutan pengiriman.
- Laporan prioritas distribusi pesanan.

---

## 7. Modul 2 — Prioritas Pengadaan Stok

### 7.1 Identitas Modul

Nama mahasiswa: **Ridho Pratama Putra**

Judul individu:

**Sistem Pendukung Keputusan Prioritas Pengadaan Stok Ikan Air Tawar Menggunakan Metode Simple Additive Weighting Berbasis Web pada [Nama Usaha]**

### 7.2 Fokus Modul

Modul ini digunakan untuk menentukan jenis ikan mana yang harus diprioritaskan untuk restock atau pengadaan stok.

### 7.3 Alternatif

Alternatif pada modul ini adalah **data jenis ikan**.

### 7.4 Kriteria SAW

| Kode | Kriteria | Jenis | Keterangan |
|---|---|---|---|
| C1 | Stok Tersisa | Cost | Semakin sedikit stok tersisa, semakin tinggi prioritas restock. |
| C2 | Tingkat Permintaan | Benefit | Semakin tinggi permintaan, semakin tinggi prioritas restock. |
| C3 | Harga Beli | Cost | Semakin rendah harga beli, semakin baik. |
| C4 | Harga Jual Default | Benefit | Semakin tinggi harga jual default, semakin baik. |
| C5 | Keuntungan | Benefit | Semakin besar margin keuntungan, semakin tinggi prioritas. |
| C6 | Daya Tahan Ikan | Benefit | Ikan yang lebih tahan disimpan mendapat nilai lebih tinggi. |

### 7.5 Aturan Nilai Otomatis

Keuntungan dihitung otomatis:

```text
keuntungan = harga_jual_default - harga_beli
```

Tingkat permintaan dihitung otomatis dari total pesanan:

```sql
SUM(jumlah_pesanan) GROUP BY id_jenis_ikan
```

### 7.6 Fitur Modul Ridho

- Kelola data jenis ikan.
- Kelola stok ikan.
- Kelola harga beli dan harga jual default.
- Kelola kriteria pengadaan stok.
- Kelola bobot pengadaan stok.
- Kelola nilai alternatif stok.
- Proses normalisasi SAW stok.
- Hitung nilai akhir SAW stok.
- Menampilkan ranking prioritas pengadaan stok.
- Cetak laporan hasil prioritas pengadaan stok.

### 7.7 Output Modul Ridho

- Matriks nilai awal stok.
- Matriks normalisasi stok.
- Nilai akhir stok.
- Ranking prioritas pengadaan stok.
- Rekomendasi jenis ikan yang perlu di-restock.
- Laporan prioritas pengadaan stok.

---

## 8. Modul 3 — Prioritas Pelanggan

### 8.1 Identitas Modul

Nama mahasiswa: **Ach Alfarizi Al-Ghazali**

Judul individu:

**Sistem Pendukung Keputusan Prioritas Pelanggan Distribusi Ikan Air Tawar Menggunakan Metode Simple Additive Weighting Berbasis Web pada [Nama Usaha]**

### 8.2 Fokus Modul

Modul ini digunakan untuk menentukan pelanggan mana yang menjadi prioritas dalam pelayanan distribusi ikan.

### 8.3 Alternatif

Alternatif pada modul ini adalah **data pelanggan**.

### 8.4 Kriteria SAW

| Kode | Kriteria | Jenis | Keterangan |
|---|---|---|---|
| C1 | Frekuensi Pembelian | Benefit | Semakin sering membeli, semakin tinggi prioritas. |
| C2 | Jumlah Pembelian | Benefit | Semakin besar total pembelian, semakin tinggi prioritas. |
| C3 | Ketepatan Pembayaran | Benefit | Pelanggan yang membayar tepat waktu mendapat nilai lebih tinggi. |
| C4 | Jarak Pelanggan | Cost | Semakin dekat jarak pelanggan, semakin baik. |
| C5 | Status Pelanggan Tetap | Benefit | Pelanggan tetap mendapat nilai lebih tinggi. |
| C6 | Riwayat Pemesanan | Benefit | Pelanggan dengan riwayat pemesanan baik mendapat nilai lebih tinggi. |

### 8.5 Aturan Nilai Otomatis

Ketepatan pembayaran dihitung dari `status_pembayaran` atau perbandingan `tanggal_bayar` dengan `jatuh_tempo_pembayaran`.

Frekuensi pembelian dihitung dari jumlah pesanan pelanggan:

```sql
COUNT(id) FROM pesanan GROUP BY id_pelanggan
```

Jumlah pembelian dihitung dari total transaksi pelanggan:

```sql
SUM(total_harga) FROM pesanan GROUP BY id_pelanggan
```

### 8.6 Fitur Modul Alfarizi

- Kelola data pelanggan.
- Kelola status pelanggan.
- Kelola kriteria prioritas pelanggan.
- Kelola bobot prioritas pelanggan.
- Kelola nilai alternatif pelanggan.
- Proses normalisasi SAW pelanggan.
- Hitung nilai akhir SAW pelanggan.
- Menampilkan ranking prioritas pelanggan.
- Cetak laporan hasil prioritas pelanggan.

### 8.7 Output Modul Alfarizi

- Matriks nilai awal pelanggan.
- Matriks normalisasi pelanggan.
- Nilai akhir pelanggan.
- Ranking prioritas pelanggan.
- Rekomendasi pelanggan utama.
- Laporan prioritas pelanggan.

---

## 9. Fitur Umum Sistem

Fitur umum yang harus tersedia:

1. Login admin.
2. Logout.
3. Dashboard admin.
4. Kelola data pelanggan.
5. Kelola data jenis ikan.
6. Kelola stok ikan.
7. Kelola harga khusus pelanggan.
8. Kelola data pesanan.
9. Kelola kriteria dan bobot distribusi pesanan.
10. Kelola nilai alternatif distribusi pesanan.
11. Hitung SAW prioritas distribusi pesanan.
12. Hasil ranking prioritas distribusi pesanan.
13. Kelola kriteria dan bobot pengadaan stok.
14. Kelola nilai alternatif pengadaan stok.
15. Hitung SAW prioritas pengadaan stok.
16. Hasil ranking prioritas pengadaan stok.
17. Kelola kriteria dan bobot prioritas pelanggan.
18. Kelola nilai alternatif prioritas pelanggan.
19. Hitung SAW prioritas pelanggan.
20. Hasil ranking prioritas pelanggan.
21. Cetak laporan distribusi pesanan.
22. Cetak laporan pengadaan stok.
23. Cetak laporan prioritas pelanggan.

Dashboard admin harus menampilkan:

- Total pelanggan.
- Total jenis ikan.
- Total pesanan.
- Total stok ikan.
- Total transaksi.
- Ranking tertinggi distribusi pesanan.
- Ranking tertinggi pengadaan stok.
- Ranking tertinggi pelanggan.

---

## 10. Fitur Harga Khusus Pelanggan

Fitur harga khusus pelanggan adalah fitur umum sistem, bukan tanggung jawab salah satu mahasiswa saja.

### 10.1 Kebutuhan

1. Setiap pelanggan dapat memiliki harga berbeda untuk setiap jenis ikan.
2. Harga default ikan disimpan pada tabel `jenis_ikan`.
3. Jika pelanggan memiliki harga khusus untuk jenis ikan tertentu, sistem menggunakan harga khusus tersebut saat input pesanan.
4. Jika pelanggan tidak memiliki harga khusus, sistem menggunakan harga default dari data jenis ikan.
5. Sistem menghitung total pesanan otomatis:

```text
total_harga = jumlah_pesanan × harga_satuan
```

6. Harga satuan pada pesanan harus disimpan agar riwayat transaksi tidak berubah jika harga ikan berubah di kemudian hari.
7. Tambahkan menu Kelola Harga Khusus Pelanggan.
8. Fitur harga khusus pelanggan jangan dijadikan modul utama salah satu mahasiswa.

### 10.2 Contoh

Harga default Lele = Rp22.000/kg  
Warung Pak Budi memiliki harga khusus Lele = Rp21.000/kg  

Jika Warung Pak Budi pesan 30 kg Lele:

```text
harga_satuan = 21.000
total_harga = 630.000
```

---

## 11. Rumus Metode SAW

Metode yang digunakan adalah Simple Additive Weighting.

Untuk kriteria benefit:

```text
rij = xij / max(xj)
```

Untuk kriteria cost:

```text
rij = min(xj) / xij
```

Nilai akhir:

```text
Vi = Σ(wj × rij)
```

Keterangan:

- `rij` = nilai normalisasi
- `xij` = nilai alternatif pada kriteria
- `wj` = bobot kriteria
- `Vi` = nilai akhir alternatif

Max dan min harus dihitung berdasarkan kolom kriteria yang sama, bukan berdasarkan baris alternatif.

---

## 12. Ketentuan SAW

Setiap modul SAW wajib menampilkan:

1. Data alternatif.
2. Data kriteria.
3. Bobot kriteria.
4. Matriks nilai awal.
5. Matriks normalisasi.
6. Perhitungan nilai akhir.
7. Ranking akhir.

Total bobot pada setiap modul harus bernilai 1 atau 100%. Jika total bobot tidak sesuai, proses perhitungan SAW tidak boleh dijalankan dan sistem harus menampilkan pesan error.

---

## 13. Rancangan Database

Database: `db_distribusi_ikan`

### 13.1 users

- id INT PK AI
- nama VARCHAR(100)
- username VARCHAR(50)
- password VARCHAR(255)
- role ENUM('admin','pemilik')
- created_at DATETIME

### 13.2 pelanggan

- id INT PK AI
- nama_pelanggan VARCHAR(100)
- alamat TEXT
- no_hp VARCHAR(20)
- status_pelanggan ENUM('Baru','Tetap','Utama')
- prioritas_pelanggan INT
- jarak DECIMAL(10,2)
- created_at DATETIME

### 13.3 jenis_ikan

- id INT PK AI
- nama_ikan VARCHAR(50)
- satuan VARCHAR(20)
- harga_beli INT
- harga_jual_default INT
- stok DECIMAL(10,2)
- daya_tahan INT
- created_at DATETIME

### 13.4 harga_pelanggan

- id INT PK AI
- id_pelanggan INT FK
- id_jenis_ikan INT FK
- harga_khusus INT
- created_at DATETIME

### 13.5 pesanan

- id INT PK AI
- id_pelanggan INT FK
- id_jenis_ikan INT FK
- jumlah_pesanan DECIMAL(10,2)
- tanggal_pesanan DATETIME
- harga_satuan INT
- total_harga INT
- status_pesanan ENUM('Pending','Diproses','Dikirim','Selesai','Batal')
- status_pembayaran ENUM('Belum Bayar','Tepat Waktu','Terlambat')
- tanggal_bayar DATE NULL
- jatuh_tempo_pembayaran DATE NULL
- created_at DATETIME

### 13.6 kriteria_distribusi

- id INT PK AI
- kode_kriteria VARCHAR(10)
- nama_kriteria VARCHAR(100)
- jenis_kriteria ENUM('benefit','cost')
- bobot DECIMAL(5,2)

### 13.7 nilai_distribusi

- id INT PK AI
- id_pesanan INT FK
- id_kriteria INT FK
- nilai DECIMAL(10,2)

### 13.8 hasil_distribusi

- id INT PK AI
- id_pesanan INT FK
- nilai_akhir DECIMAL(10,4)
- ranking INT
- tanggal_hitung DATETIME

### 13.9 kriteria_stok

- id INT PK AI
- kode_kriteria VARCHAR(10)
- nama_kriteria VARCHAR(100)
- jenis_kriteria ENUM('benefit','cost')
- bobot DECIMAL(5,2)

### 13.10 nilai_stok

- id INT PK AI
- id_jenis_ikan INT FK
- id_kriteria INT FK
- nilai DECIMAL(10,2)

### 13.11 hasil_stok

- id INT PK AI
- id_jenis_ikan INT FK
- nilai_akhir DECIMAL(10,4)
- ranking INT
- tanggal_hitung DATETIME

### 13.12 kriteria_pelanggan

- id INT PK AI
- kode_kriteria VARCHAR(10)
- nama_kriteria VARCHAR(100)
- jenis_kriteria ENUM('benefit','cost')
- bobot DECIMAL(5,2)

### 13.13 nilai_pelanggan

- id INT PK AI
- id_pelanggan INT FK
- id_kriteria INT FK
- nilai DECIMAL(10,2)

### 13.14 hasil_pelanggan

- id INT PK AI
- id_pelanggan INT FK
- nilai_akhir DECIMAL(10,4)
- ranking INT
- tanggal_hitung DATETIME

---

## 14. Relasi Utama Database

- pelanggan.id → pesanan.id_pelanggan
- jenis_ikan.id → pesanan.id_jenis_ikan
- pelanggan.id → harga_pelanggan.id_pelanggan
- jenis_ikan.id → harga_pelanggan.id_jenis_ikan
- pesanan.id → nilai_distribusi.id_pesanan
- pesanan.id → hasil_distribusi.id_pesanan
- jenis_ikan.id → nilai_stok.id_jenis_ikan
- jenis_ikan.id → hasil_stok.id_jenis_ikan
- pelanggan.id → nilai_pelanggan.id_pelanggan
- pelanggan.id → hasil_pelanggan.id_pelanggan

---

## 15. Struktur Folder

```text
/admin
  login.php
  logout.php
  index.php

  kelola_pelanggan.php
  proses_pelanggan.php

  kelola_ikan.php
  proses_ikan.php

  kelola_harga_pelanggan.php
  proses_harga_pelanggan.php

  kelola_pesanan.php
  proses_pesanan.php

  kriteria_distribusi.php
  nilai_distribusi.php
  hitung_distribusi.php
  hasil_distribusi.php
  cetak_distribusi.php

  kriteria_stok.php
  nilai_stok.php
  hitung_stok.php
  hasil_stok.php
  cetak_stok.php

  kriteria_pelanggan.php
  nilai_pelanggan.php
  hitung_pelanggan.php
  hasil_pelanggan.php
  cetak_pelanggan.php

/includes
  koneksi.php
  auth.php
  header.php
  footer.php

/assets/css
  style.css
  admin.css

/assets/js
  script.js

/database
  database.sql
```

---

## 16. Desain Antarmuka

Tampilan admin harus rapi dan modern menggunakan CSS Custom, bukan Bootstrap.

Gunakan:

- Sidebar menu
- Dashboard card
- Tabel data
- Form input
- Tombol tambah, edit, hapus, hitung, cetak
- Badge status
- Responsive layout menggunakan CSS media queries

Menu sidebar:

1. Dashboard
2. Data Pelanggan
3. Data Ikan
4. Harga Khusus Pelanggan
5. Data Pesanan
6. SAW Prioritas Distribusi Pesanan
7. SAW Prioritas Pengadaan Stok
8. SAW Prioritas Pelanggan
9. Logout

---

## 17. Cetak Laporan

Setiap modul harus punya fitur cetak laporan berbasis browser print:

- cetak_distribusi.php
- cetak_stok.php
- cetak_pelanggan.php

Gunakan:

- HTML
- CSS `@media print`
- JavaScript `window.print()`

Jangan gunakan FPDF atau library PDF lain.

Setiap laporan harus menampilkan:

- Judul laporan
- Tanggal cetak
- Nama usaha
- Tabel hasil ranking
- Nilai akhir
- Ranking
- Tombol cetak
- Tombol kembali
- Tampilan rapi untuk kertas A4 portrait

---

## 18. Data Dummy

Isi `database.sql` dengan data dummy realistis.

Jenis ikan:

- Lele
- Nila
- Patin
- Gurame
- Mas

Pelanggan:

- Warung Pecel Lele Pak Budi
- Rumah Makan Mina Jaya
- Pasar Rajabasa
- Restoran Sari Laut
- Pengepul Ikan Sukarame

Harga khusus:

- Warung Pecel Lele Pak Budi mendapat harga khusus Lele
- Rumah Makan Mina Jaya mendapat harga khusus Nila
- Pasar Rajabasa mendapat harga khusus Patin

Pesanan minimal:

- Minimal 10 data pesanan.

Bobot kriteria pada setiap modul harus total 1 atau 100%.

---

## 19. Validasi dan Keamanan Dasar

Sistem harus memiliki:

1. Session login admin.
2. Validasi form tidak boleh kosong.
3. Escape input menggunakan `mysqli_real_escape_string` atau prepared statement.
4. Password admin menggunakan `password_hash` dan `password_verify`.
5. Konfirmasi hapus data.
6. Redirect setelah tambah/edit/hapus.
7. Pesan sukses dan gagal.
8. Cek auth di semua halaman admin.

---

## 20. Acceptance Criteria

Sistem dianggap selesai jika:

1. Aplikasi dapat berjalan di XAMPP/local server.
2. Database dapat di-import melalui phpMyAdmin tanpa error.
3. Login admin dapat digunakan.
4. CRUD pelanggan berjalan.
5. CRUD jenis ikan berjalan.
6. CRUD harga khusus pelanggan berjalan.
7. CRUD pesanan berjalan.
8. Harga khusus pelanggan otomatis digunakan saat input pesanan.
9. Jika harga khusus tidak ada, sistem memakai harga default jenis ikan.
10. Total harga pesanan dihitung otomatis.
11. Modul distribusi dapat menghitung SAW dan menampilkan ranking.
12. Modul stok dapat menghitung SAW dan menampilkan ranking.
13. Modul pelanggan dapat menghitung SAW dan menampilkan ranking.
14. Setiap modul menampilkan matriks nilai awal, normalisasi, nilai akhir, dan ranking.
15. Setiap modul dapat mencetak laporan melalui browser print.
16. Sistem tidak menggunakan Bootstrap, Laravel, CodeIgniter, FPDF, Dompdf, TCPDF, atau mPDF.
17. Tampilan menggunakan CSS Custom.
18. Data dummy tersedia dan dapat digunakan untuk menguji ketiga modul.

---

## 21. Catatan Implementasi

Sebelum membuat source code, tampilkan rancangan final database, daftar halaman, dan alur sistem. Tunggu konfirmasi user sebelum mulai generate file.

Setelah source code dibuat, berikan:

1. Ringkasan fitur yang sudah dibuat.
2. Penjelasan pembagian modul 3 mahasiswa.
3. Daftar file penting dan fungsinya.
4. Struktur database.
5. Alur metode SAW pada masing-masing modul.
6. Cara menjalankan sistem di localhost.
7. Username dan password admin default.
8. Catatan bagian yang perlu diganti jika nama usaha sudah final.

