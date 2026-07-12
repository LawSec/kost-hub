# Kost-Hub 🏠

**Kost-Hub** adalah aplikasi web manajemen kost modern yang dirancang untuk menyinkronkan interaksi finansial dan operasional antara **Pemilik Kost** dan **Penghuni Kost** secara real-time. Aplikasi ini dibangun menggunakan TALL Stack modern (Tailwind CSS, Alpine.js, Laravel, Livewire) dan didesain menggunakan pustaka komponen Flux UI untuk performa tinggi serta antarmuka yang bersih.

---

## 🚀 Fitur Utama

Aplikasi ini memiliki sistem multi-role adaptif yang mendeteksi peran pengguna secara otomatis:

### 👤 Sisi Pemilik Kost (Admin)

- **Dashboard Statistik Finansial:** Pantau Pendapatan Kotor, Total Pengeluaran, Laba Bersih Kost secara otomatis, serta ringkasan hunian kamar.
- **Manajemen Kamar (CRUD):** Tambah, edit, dan hapus nomor kamar, harga sewa, fasilitas, beserta status ketersediaan (_kosong/terisi_).
- **Data Penghuni & Plotting:** Kelola akun penghuni dan lakukan plotting kamar secara dinamis. Status kamar akan otomatis berubah sinkron saat penghuni di-plot.
- **Sistem Tagihan Massal:** Pemilik dapat menerbitkan (_generate_) invoice bulanan secara massal untuk seluruh penghuni aktif hanya dengan satu klik.
- **Verifikasi Pembayaran Finansial:** Tinjau bukti transfer yang diunggah penghuni melalui modal pratinjau instan. Terima pembayaran untuk mengubah status menjadi _Lunas_ atau tolak jika tidak sesuai.
- **Expense Tracker (Pencatat Pengeluaran):** Catat biaya operasional bulanan (listrik induk, Wifi, perbaikan fasilitas) yang terintegrasi untuk memotong laba bersih secara real-time.

### 👥 Sisi Penghuni Kost (Guest/Tenant)

- **Ringkasan Kamar & Tagihan Aktif:** Lihat nomor kamar pribadi, detail harga sewa bulanan, dan status tagihan bulan berjalan langsung dari halaman utama dashboard.
- **Riwayat & Alur Pembayaran:** Pantau daftar tagihan bulan-bulan sebelumnya lengkap dengan status pembayaran (_Belum Bayar, Menunggu Verifikasi, Lunas_).
- **Upload Bukti Transfer Instan:** Unggah foto bukti transfer bank atau e-wallet untuk mengajukan verifikasi pembayaran kepada pemilik kost.
- **Pengaturan Akun Mandiri:** Fitur mengubah nama profil, mengganti kata sandi keamanan, dan memperbarui foto profil mandiri.

---

## ⚡ Fitur Unggulan Arsitektur & Performa

- **Auto-Image Compression (Client-Side):** Fitur auto-kompresi gambar pintar yang bekerja langsung di dalam browser/HP pengguna menggunakan `Compressor.js` sebelum file dikirim via internet.
    - _Manfaat:_ Memotong ukuran file dari **4MB menjadi ~100KB** secara instan. Menghemat kapasitas penyimpanan (_storage_) server secara drastis, mempercepat proses upload, dan membuat aplikasi kebal terhadap error library backend (seperti GD Driver PHP).
- **100% Layout Responsif:** Antarmuka adaptif yang telah dioptimalkan secara presisi untuk kenyamanan akses melalui PC, Laptop, Tablet, hingga layar ponsel (seperti iPhone SE). Dilengkapi dengan topbar mobile dan hamburger dropdown menu yang bersih.
- **Keamanan Sistem & Kebal Crash:** Dibangun menggunakan _Null-Safe Operator_ (`?->`) dan gerbang proteksi `@auth` Laravel, menjamin halaman login atau beranda luar tidak akan pernah mengalami _Internal Server Error (500)_ saat diakses oleh pengguna anonim/tamu.

---

## 🛠️ Teknologi yang Digunakan

- **Backend Framework:** Laravel 11.x
- **Reactivity Engine:** Livewire v3
- **Frontend Framework:** Tailwind CSS
- **JavaScript Scripting:** Alpine.js
- **UI Components Library:** Flux UI Components
- **Client-Side Compressor:** Compressor.js (via CDN)

---

## ⚙️ Langkah Instalasi Lokal

Ikuti panduan berikut untuk menjalankan proyek **Kost-Hub** di komputer lokal Anda:

### 1. Clone Repository

Unduh berkas proyek dari GitHub ke komputer lokal Anda dengan menjalankan perintah berikut di terminal:

```bash
git clone

cd kost-hub
```

---

### 2. Instalasi Dependency Backend & Frontend
Instal semua pustaka PHP yang dibutuhkan melalui Composer, serta pustaka JavaScript menggunakan NP

```bash
composer install
npm install
```

---

### 3. Konfigurasi Environment & Application Key
Salin file konfigurasi .env.example bawaan menjadi file .env aktif, lalu buat kunci keamanan aplikasi baru:

```bash
cp .env.example .env
php artisan key:generate
```

Buka file .env yang baru dibuat menggunakan kode editor, lalu sesuaikan bagian DB_DATABASE, DB_USERNAME, dan DB_PASSWORD dengan konfigurasi server database lokal Anda.

### 4. Jalankan Migrasi Database
Buat seluruh struktur tabel database yang dibutuhkan oleh aplikasi dengan menjalankan perintah migrasi:

```bash
php artisan migrate
```

### 5. Hubungkan Storage Symlink
Langkah Wajib: Jalankan perintah ini agar semua foto profil dan bukti transfer pembayaran yang diunggah oleh pengguna dapat dibaca secara publik oleh browser:

```bash
php artisan storage:link
```

### 6. Kompilasi Aset Frontend & Jalankan Server
Kompilasi seluruh file Tailwind CSS/Flux UI, kemudian jalankan server lokal Laravel:

```bash
npm run build
php artisan serve
```

Buka alamat http://127.0.0.1:8000 di browser Anda untuk mulai menjelajahi aplikasi!

Dokumentasi dikelola secara mandiri untuk pengembangan internal sistem manajemen Kost-Hub.
```
