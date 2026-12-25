# Teazzi Smart Order & Insight Companion (Prototipe MVP — CodeIgniter 4 + MySQL)

Purwarupa solusi inovatif untuk **Produk 3 Tugas Digital Transformasi** (Studi Kasus: Teazzi Q Mall Banjarbaru).

## Yang Perlu Dinyalakan Sebelum Demo
1. **XAMPP Control Panel:** Klik **Start** pada layanan **MySQL** (port `3306`).
   *(Jika ingin memakai phpMyAdmin untuk import SQL, klik **Start** juga pada **Apache**.)*
2. **Siapkan Database `teazzi_companion`** (pilih salah satu cara):
   - **Cara A (Via phpMyAdmin):** Buka `http://localhost/phpmyadmin` → menu **Import** → pilih file `database/teazzi_companion.sql` → klik **Import/Go**.
   - **Cara B (Via Terminal CI4):** Buat database kosong bernama `teazzi_companion` di MySQL, lalu di folder `prototype` jalankan:
     ```powershell
     php spark migrate
     php spark db:seed TeazziSeeder
     ```
3. **Jalankan Server CodeIgniter 4** di terminal (di dalam folder `prototype`):
   ```powershell
   php spark serve
   ```
4. Buka browser dan akses: **`http://localhost:8080`**

## Halaman Demo (End-to-End)
- `/` — Beranda, Simulasi QR Meja Kasir & Antrean Terkini
- `/menu` — **Layar 1:** QR Menu, Panduan Rasa/Kafein & Pra-Pilih Kustomisasi
- `/status` — **Layar 2:** Pelacak Status Real-Time (auto-sync 3 detik), Checklist QC & Survei 1-Ketuk Anonim
- `/barista` — **Panel Kasir & Barista:** Antrean Order & Checklist QC 4 Poin (wajib sebelum *SIAP*)
- `/dashboard` — **Layar 3:** Dashboard Pengelola (KPI, Grafik Kotor vs Bersih per Kanal, Top Isu, Sinkronisasi Katalog & Ekspor CSV)
