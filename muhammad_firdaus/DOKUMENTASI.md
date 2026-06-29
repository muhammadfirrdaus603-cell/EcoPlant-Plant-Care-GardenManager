# DOKUMENTASI PROYEK UTS/UAS PEMROGRAMAN WEB
## Aplikasi "EcoPlant — Plant Care & Garden Manager"

Dokumentasi ini dibuat untuk memenuhi syarat pengumpulan Ujian Akhir Semester (UAS) Pemrograman Web.

---

### 1. Informasi Mahasiswa & Aplikasi
*   **Nama Mahasiswa:** Muhammad Firdaus
*   **NIM Mahasiswa:** 202606010042
*   **Mata Kuliah:** Pemrograman Web
*   **Nama Aplikasi:** EcoPlant (Plant Care & Garden Manager)
*   **Tema Aplikasi:** Manajemen Perawatan Kebun Mandiri (Eco-Friendly Gardening)
*   **Bahasa Pemrograman & Teknologi:** 
    *   PHP Native (Backend Controller & CRUD logic)
    *   MySQL / MariaDB (Database Penyimpanan)
    *   HTML5 & Vanilla CSS3 (Antarmuka Responsif & Gradien Warna Hijau)
    *   JavaScript ES6 (Tab Router & Fetch Asynchronous Public API)

---

### 2. Deskripsi Aplikasi
**EcoPlant** adalah aplikasi berbasis web sederhana yang dikembangkan dari basic template ujian untuk membantu penghobi berkebun mengelola data tanaman mereka secara terorganisir. 
Aplikasi ini mengusung estetika premium berwarna hijau bernuansa alam (menggunakan gradien warna *emerald*, *forest*, dan *lime* sesuai kartu referensi tugas). 

EcoPlant dibagi menjadi tiga panel utama:
1.  **Dashboard Kebun:** Menampilkan sambutan interaktif beserta ringkasan statistik koleksi tanaman (jumlah total tanaman, tanaman subur, dan tanaman butuh penyiraman/perhatian) secara real-time dari database.
2.  **Manajemen Kebun (CRUD Lokal):** Layanan utama untuk mengelola data koleksi tanaman kebun secara lokal (tambah, tampilkan, ubah, dan hapus data) lengkap dengan alert pesan sukses/gagal dan validasi input.
3.  **Katalog Produk Organik (Public API):** Panel khusus yang terintegrasi secara asinkron dengan API eksternal **DummyJSON** untuk menampilkan katalog rekomendasi produk pupuk, tanah, benih, dan perlengkapan perkebunan organik.

---

### 3. Fitur CRUD yang Dibuat
Fitur CRUD (Create, Read, Update, Delete) diimplementasikan pada tabel `plants` untuk mengelola data tanaman lokal dengan rincian berikut:
*   **Tambah Data (Create):** User dapat menambahkan data tanaman baru melalui form input yang divalidasi. Field wajib diisi ditandai dengan tanda bintang merah (`*`).
*   **Tampilkan Data (Read):** Menampilkan daftar tanaman ke dalam tabel yang dinamis dengan badge kategori dan status visual (menggunakan warna dot status yang berbeda).
*   **Ubah Data (Update):** Ketika user mengeklik tombol "Ubah", data tanaman pada baris tersebut akan secara otomatis mengisi Form Input dan beralih ke mode ubah data secara seamless (tanpa memuat ulang seluruh halaman). User dapat memperbarui detail lalu mengeklik "Perbarui Tanaman" atau membatalkan proses dengan tombol "Batal".
*   **Hapus Data (Delete):** User dapat menghapus tanaman dari baris tabel. Dilengkapi dialog konfirmasi bawaan browser untuk mencegah penghapusan yang tidak disengaja.
*   **Validasi & Umpan Balik:** Input divalidasi secara berlapis di sisi client (HTML5 + JS Validator panjang minimal 3 karakter) dan server (PHP Empty Checker). Pesan berhasil/gagal disimpan dalam sesi PHP dan ditampilkan di banner notifikasi atas yang dapat ditutup secara manual.

---

### 4. Struktur Tabel Database (MySQL)
*   **Nama Database:** `ecoplant`
*   **Nama Tabel:** `plants`

Berikut adalah detail struktur kolom dari tabel `plants`:

| Nama Kolom | Tipe Data | Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | ID unik untuk setiap catatan tanaman |
| `nama` | VARCHAR(100) | NOT NULL | Nama tanaman (contoh: Monstera Deliciosa) |
| `kategori` | VARCHAR(50) | NOT NULL | Jenis tanaman (Tanaman Hias, Sayur, Obat, Buah) |
| `jadwal_siram` | VARCHAR(50) | NOT NULL | Interval penyiraman (Setiap Pagi, 2 Hari Sekali, dll) |
| `lokasi` | VARCHAR(100) | NOT NULL | Tempat penempatan tanaman (Indoor, Teras, dll) |
| `status` | VARCHAR(50) | NOT NULL | Kondisi tanaman (Subur, Butuh Air, Layu, Dirawat) |
| `tanggal_tanam`| DATE | NOT NULL | Tanggal penanaman awal |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pencatatan data ke dalam sistem |

*Catatan: Sistem dilengkapi auto-installer cerdas di berkas `db_connect.php` yang mendeteksi ketersediaan database secara mandiri dan mengimpor tabel di atas beserta 5 record tanaman awal secara otomatis.*

---

### 5. API Publik yang Digunakan
*   **Nama API:** DummyJSON Products API
*   **Endpoint URL:** `https://dummyjson.com/products/category/groceries`
*   **Data yang Diambil:** Produk kategori *groceries* yang mewakili bahan perkebunan alami (pupuk, benih, tanah subur, tanaman, buah segar).
*   **Metode Integrasi:** Request asinkron menggunakan Javascript `fetch()` di sisi client saat tab "Produk Organik" dibuka.
*   **Visualisasi Data:** Hasil JSON dipetakan secara dinamis ke dalam format kartu belanja (*shopping cards*) premium yang menampilkan:
    *   Gambar produk (*thumbnail*) dengan fallback jika gambar gagal dimuat
    *   Badge ketersediaan stok (*availability status*)
    *   Judul dan deskripsi produk singkat
    *   Konversi harga ilustratif dari Dollar USD ke Rupiah (x Rp15.000)
    *   Visualisasi rating bintang emas dinamis (e.g. ★★★★☆) beserta angka indeks rating
    *   Kode identitas barang (SKU)

---

### 6. Cara Menjalankan Aplikasi
1.  Pastikan modul **Apache** dan **MySQL** pada panel kontrol **XAMPP** Anda sudah dalam status aktif (**Running**).
2.  Tempatkan folder project `muhammad_firdaus` di dalam direktori root server lokal Anda:
    `C:\xampp\htdocs\uas_pemogramanweb\muhammad_firdaus`
3.  Buka browser internet pilihan Anda (Chrome, Firefox, Safari, atau Edge).
4.  Masukkan alamat URL berikut pada kolom navigasi:
    [http://localhost/uas_pemogramanweb/muhammad_firdaus/](http://localhost/uas_pemogramanweb/muhammad_firdaus/)
5.  Aplikasi secara otomatis akan mengecek database di MySQL Anda:
    *   Jika database `ecoplant` belum ada, PHP akan langsung membuatnya.
    *   Jika tabel `plants` belum ada, tabel akan dibuat beserta 5 contoh data tanaman bawaan.
    *   Anda dapat melihat database tersebut terbentuk secara otomatis di web `http://localhost/phpmyadmin/`.
6.  Aplikasi siap digunakan sepenuhnya! Anda dapat melakukan penambahan, perubahan, penghapusan data tanaman lokal, serta berpindah ke tab "Produk Organik" untuk memuat data dari Public API.

---

### 7. Lampiran Screenshot Tampilan Aplikasi
*(Silakan ambil screenshot dari browser Anda saat menjalankan aplikasi dan sisipkan gambarnya di bawah ini sebelum mengekspor file ini menjadi PDF/Word)*

#### A. Screenshot Halaman Utama (Dashboard)
> *Petunjuk: Ambil gambar pada tab Dashboard yang menunjukkan sambutan selamat datang, info mahasiswa, dan 3 kartu statistik yang menyala.*
> 
> **[SISIPKAN SCREENSHOT DASHBOARD DI SINI]**

#### B. Screenshot Halaman CRUD (Data Kebun)
> *Petunjuk: Ambil gambar pada tab Data Kebun yang menampilkan daftar tabel tanaman, form input data, tombol Ubah/Hapus, serta contoh notifikasi alert hijau jika Anda baru saja menyimpan data.*
> 
> **[SISIPKAN SCREENSHOT HALAMAN CRUD DI SINI]**

#### C. Screenshot Panel API (Produk Organik)
> *Petunjuk: Ambil gambar pada tab Produk Organik yang memuat jajaran kartu e-commerce dari DummyJSON lengkap dengan gambar, konversi Rupiah, dan rating bintang.*
> 
> **[SISIPKAN SCREENSHOT PANEL API DI SINI]**
