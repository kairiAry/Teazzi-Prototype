# Teazzi Smart Order & Insight Companion

> **Purwarupa Solusi Inovatif Baru (Produk 3)** — Tugas Mata Kuliah *Digital Transformasi* (Studi Kasus: **Teazzi Q Mall Banjarbaru**, Program Studi S-1 Ilmu Komputer, FMIPA, Universitas Lambung Mangkurat).

![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=flat-square&logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-InnoDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)

---

## Tentang Program

**Teazzi Smart Order & Insight Companion** adalah purwarupa aplikasi web ringan (*zero-install*, tanpa perlu mengunduh aplikasi seluler) yang dirancang berjalan **berdampingan dengan sistem POS Runchise** tanpa menuntut akses atau modifikasi API tertutup vendor.

Program ini dibuat untuk memvalidasi solusi atas lima kesenjangan prioritas (*Quick Wins* **G1–G5**) dari hasil audit transformasi digital pada proses pemesanan hingga penyerahan minuman (tahap **F-01 s.d. F-05**):

| Kesenjangan | Masalah yang Dijawab | Solusi pada Prototipe | Halaman |
| :--- | :--- | :--- | :--- |
| **G1** | Info kepekatan teh, kafein & harga lintas kanal kurang transparan | **QR Menu & Panduan Rasa** + filter ramah pemula + matriks audit katalog | [`/menu`](app/Views/menu.php) |
| **G2** | Data penjualan walk-in & komisi *delivery* terpisah (*silo*) | **Margin Ledger** (Kotor vs Estimasi Bersih) + input rekap & ekspor CSV | [`/dashboard`](app/Views/dashboard.php) |
| **G3** | Belum ada jalur umpan balik lokal terstruktur di gerai | **Survei 1-Ketuk Anonim** (skor 1–5 + *tag* isu) terhubung langsung ke dashboard | [`/status`](app/Views/status.php) |
| **G4** | Pelanggan menunggu tanpa kepastian estimasi durasi / progres | **Pelacak Status Live** (*auto-polling* setiap 3 detik: Diterima → Diracik → Siap) | [`/status`](app/Views/status.php) |
| **G5** | Belum ada gerbang kendali kualitas (*QC*) baku sebelum serah terima | **Panel Barista KDS** dengan validasi wajib **4 poin QC** sebelum status *Siap* | [`/barista`](app/Views/barista.php) |

### Prinsip Desain & Batasan Prototipe
- **Inklusif bagi Pelanggan Non-Digital:** Jalur pemesanan lisan langsung di kasir Runchise tetap dilayani penuh (tersedia tombol *Input Cepat Kasir* pada panel Barista).
- **Privasi Terjaga (*Zero-PII*):** Pelacakan dan umpan balik hanya memakai kode slip anonim (`#TZ-XXX`), tanpa mengumpulkan nama lengkap, nomor HP, atau data pembayaran pelanggan.
- **Disclaimer Data Simulasi:** Seluruh angka harga, jumlah gelas, estimasi komisi *delivery*, dan statistik awal pada database adalah **data simulasi ilustratif** untuk kebutuhan demo MVP, bukan laporan keuangan aktual outlet Teazzi.

---

## Tampilan Antarmuka

### 1. Beranda & Simulasi *Table Standee* (`/`)
Menampilkan ringkasan alur demo *end-to-end*, simulasi QR *table standee* meja kasir, dan papan antrean terkini dari database.

![Tampilan Beranda Teazzi Companion](docs/screenshots/01-beranda.png)

### 2. Layar 1 — QR Menu, Panduan Rasa & Pra-Pilih Order (`/menu`)
Pelanggan dapat menyaring menu (*Pure Tea*, *Milk Tea*, *Fruit & Honey*, *Ramah Pemula*), melihat indikator titik kepekatan teh dan kafein, lalu menyusun pra-pilih ukuran, gula, dan es untuk menghasilkan kode slip pesanan `#TZ-XXX`.

![Tampilan QR Menu dan Pra-Pilih Order](docs/screenshots/02-qr-menu.png)

### 3. Panel Kasir & Barista KDS — Checklist QC 4 Poin (`/barista`)
Pesanan dari QR Menu maupun input kasir masuk ke antrean *Kitchen Display System* (KDS). Sistem memvalidasi bahwa keempat poin QC (**ukuran gelas**, **gula & es**, **segel tutup**, dan **label kode**) wajib dicentang sebelum status dapat diubah menjadi **SIAP DIAMBIL**.

![Tampilan Panel Barista KDS](docs/screenshots/04-barista-kds.png)

### 4. Layar 2 — Pelacak Status Live & Survei 1-Ketuk (`/status/TZ-024`)
Menampilkan progres pesanan secara *real-time* (diperbarui otomatis tiap 3 detik dari database), transparansi hasil verifikasi QC barista, dan formulir umpan balik anonim 10 detik.

![Tampilan Status Pesanan dan Umpan Balik](docs/screenshots/03-status-feedback.png)

### 5. Layar 3 — Dashboard Pengelola & Margin Ledger (`/dashboard`)
Menampilkan 4 metrik utama, grafik perbandingan pendapatan kotor vs estimasi margin bersih per kanal (`Walk-in Runchise`, `GoFood`, `GrabFood`, `ShopeeFood`), rekap *top isu* umpan balik pelanggan secara *live*, matriks audit sinkronisasi katalog lintas platform, input rekap harian, serta ekspor CSV.

![Tampilan Dashboard Pengelola](docs/screenshots/05-dashboard.png)

---

## Teknologi & Struktur Proyek

- **Backend:** CodeIgniter 4 (`v4.7.7`), PHP `8.2+`
- **Database:** MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend:** Tailwind CSS (CDN), Chart.js `4.4`, Vanilla JS (`fetch` polling)

```text
prototype/
├── app/
│   ├── Config/Routes.php           # Definisi rute web & API JSON polling
│   ├── Controllers/
│   │   ├── Companion.php           # Beranda, QR Menu, Buat Order, Status Live & Feedback
│   │   ├── Barista.php             # Panel KDS, Validasi QC 4 Poin & Input Cepat Kasir
│   │   └── Dashboard.php           # Insight Margin Ledger, Audit Sinkronisasi & Ekspor CSV
│   ├── Database/
│   │   ├── Migrations/             # Skema 4 tabel (menu_items, orders, feedbacks, channel_recaps)
│   │   └── Seeds/TeazziSeeder.php  # Data simulasi awal
│   ├── Models/                     # MenuItemModel, OrderModel, FeedbackModel, ChannelRecapModel
│   └── Views/                      # layout/, landing.php, menu.php, status.php, barista.php, dashboard.php
├── database/
│   └── teazzi_companion.sql        # File SQL siap import via phpMyAdmin (skema + data demo)
├── docs/screenshots/               # Tangkapan layar halaman untuk dokumentasi
└── env                             # Template konfigurasi environment (.env)
```

---

## Cara Menjalankan di Komputer Lokal

### Prasyarat
1. **PHP >= 8.2** dengan ekstensi `intl`, `mbstring`, dan `mysqli` aktif (sudah tersedia di **XAMPP** atau **Laragon**).
2. **Composer** ([getcomposer.org](https://getcomposer.org/)).
3. **MySQL / MariaDB** (bisa dijalankan lewat **XAMPP Control Panel** atau **Laragon**).

### Langkah Instalasi

1. **Clone repositori dan masuk ke folder proyek**
   ```bash
   git clone https://github.com/kairiAry/Teazzi-Prototype.git
   cd prototype
   ```

2. **Install dependensi PHP via Composer**
   ```bash
   composer install
   ```
   *(Catatan: Jika PHP Anda versi sangat baru seperti PHP 8.5 dan Composer menampilkan kendala kompatibilitas versi, gunakan `composer install --ignore-platform-reqs`.)*

3. **Siapkan file `.env`**
   Salin file `env` menjadi `.env`:
   - **Windows (PowerShell):**
     ```powershell
     Copy-Item env .env
     ```
   - **Linux / macOS / Git Bash:**
     ```bash
     cp env .env
     ```
   Buka `.env`, lalu sesuaikan bagian berikut:
   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'
   app.indexPage = ''
   app.appTimezone = 'Asia/Makassar'

   database.default.hostname = 127.0.0.1
   database.default.database = teazzi_companion
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Nyalakan MySQL & Siapkan Database `teazzi_companion`**
   Buka **XAMPP Control Panel** → klik **Start** pada **MySQL**. Lalu pilih **salah satu** cara berikut:

   - **Cara A — Import SQL lewat phpMyAdmin (Paling Praktis):**
     1. Nyalakan juga **Apache** di XAMPP, lalu buka `http://localhost/phpmyadmin`.
     2. Buka tab **Import**, pilih file [`database/teazzi_companion.sql`](database/teazzi_companion.sql), lalu klik **Import / Go**. *(Database, 4 tabel, dan data simulasi langsung terpasang otomatis.)*

   - **Cara B — Migrasi & Seeder via Terminal CI4:**
     1. Buat database kosong bernama `teazzi_companion` di MySQL/phpMyAdmin.
     2. Jalankan perintah berikut di terminal dalam folder `prototype`:
        ```bash
        php spark migrate
        php spark db:seed TeazziSeeder
        ```

5. **Jalankan Server Pengembangan CodeIgniter 4**
   ```bash
   php spark serve
   ```
   Buka browser dan akses **`http://localhost:8080`**.

---

## Panduan Demo *End-to-End*

Untuk mendemokan keterhubungan antar-peran secara lengkap:
1. Buka **`/menu`** → pilih varian (mis. *Four Seasons Oolong Pure Tea*), atur ukuran/gula/es, lalu klik **Buat Slip Order & Pelacak Status**. Catat kode order baru (mis. `#TZ-026`).
2. Biarkan tab status terbuka, lalu buka **`/barista`** di tab baru → temukan `#TZ-026` → klik **1. Mulai Racik**. Perhatikan status di tab pelanggan otomatis berpindah ke *Diracik*.
3. Pada panel Barista, coba klik **2. Siap Diambil** tanpa mencentang QC untuk menguji validasi → lalu centang keempat poin QC dan klik **2. Siap Diambil**. Tab pelanggan otomatis menampilkan status *Siap!* beserta seluruh centang QC.
4. Kembali ke tab **`/status/TZ-026`** → isi skor kepuasan & *tag* pengalaman, lalu kirim.
5. Buka **`/dashboard`** → lihat *Skor Kepuasan Live* dan *Top Isu Umpan Balik* langsung ter-update, lalu uji fitur **Input Rekap Harian**, **Matriks Audit Katalog**, **Unduh CSV Rekap**, dan **Reset Data Demo**.

---

## Kelompok Penyusun

Disusun oleh kelompok mata kuliah **Digital Transformasi** — Program Studi S-1 Ilmu Komputer, FMIPA, Universitas Lambung Mangkurat (Banjarbaru, 2026):
- **Najwan** (Ketua)
- **Shofa**
- **Daus**
- **Khairi**
