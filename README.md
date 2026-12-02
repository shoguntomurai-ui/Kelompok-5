# TechCare — Sistem Informasi Layanan Servis Komputer & Laptop

**Tagline:** *"Solusi Tepat untuk Perawatan dan Perbaikan Komputer Anda."*

Proyek full-stack berbasis **Laravel 12** yang menyediakan sistem informasi layanan perbaikan komputer dan laptop, daftar estimasi harga, portofolio studi kasus pengerjaan, formulir booking servis dengan kode unik otomatis, pelacakan status servis, serta Dashboard Admin dengan fitur CRUD lengkap.

---

## Fitur Utama

### 1. Halaman Publik (Pengunjung)
- **Beranda Minimalis & Profesional:** Terinspirasi dari desain *Pages Frontend* dengan Hero section besar, Tentang TechCare, Layanan Unggulan, Keunggulan, 4 Tahap Proses Servis, Portofolio Pekerjaan, Testimoni Simulasi, Call to Action, dan Footer.
- **Katalog & Detail Layanan (`/layanan`):** Dilengkapi pencarian kata kunci, filter kategori, dan filter jenis perangkat (`Laptop` / `Komputer`).
- **Daftar Estimasi Harga (`/harga`):** Tabel estimasi biaya transparan per kategori layanan.
- **Portofolio Pekerjaan (`/portofolio`):** Studi kasus perbaikan lengkap dengan keluhan awal, solusi teknis, dan catatan QC teknisi.
- **Booking Servis Online (`/booking`):** Menghasilkan **Kode Booking Unik** (`TC-YYYYMMDD-XXXX`) yang langsung tersimpan ke database beserta riwayat status awalnya.
- **Cek Status Booking (`/cek-booking`):** Pelacakan status pengerjaan perangkat secara mandiri menggunakan kode booking.

### 2. Panel Dashboard Admin (`/admin/dashboard`)
- **Autentikasi Admin (`/admin/login` & `/admin/logout`):** Dilindungi middleware `EnsureAdminAuthenticated`.
- **Statistik Operasional:** Menampilkan total layanan, total kategori, total portofolio, total permintaan servis, serta rincian status *Pending*, *In Progress*, dan *Completed*.
- **Manajemen Kategori Layanan (`/admin/categories`):** CRUD lengkap beserta proteksi relasi.
- **Manajemen Layanan Servis (`/admin/services`):** CRUD lengkap beserta pengaturan harga estimasi dan status layanan unggulan.
- **Manajemen Portofolio (`/admin/portfolios`):** CRUD studi kasus pekerjaan servis.
- **Manajemen Permintaan Servis (`/admin/service-requests`):** Pencarian, filter status (`Pending`, `Confirmed`, `In Progress`, `Completed`, `Cancelled`), pembaruan catatan teknisi, dan pencatatan otomatis ke tabel `service_request_status_histories`.

---

## Akun Demo Admin

| Peran | Email | Password |
|---|---|---|
| **Administrator** | `admin@techcare.id` | `password123` |
| **Lead Technician** | `teknisi@techcare.id` | `password123` |

---

## Cara Instalasi & Menjalankan Proyek

### Prasyarat
- PHP >= 8.2 dan Composer
- MySQL / MariaDB (XAMPP)

### Langkah Setup
1. Clone repository ini lalu masuk ke folder proyek:
   ```bash
   git clone https://github.com/<username>/techcare-service-komputer.git
   cd techcare-service-komputer
   ```
2. Install dependensi PHP melalui Composer:
   ```bash
   composer install
   ```
3. Salin file konfigurasi lingkungan dari `.env.example` ke `.env` dan buat `APP_KEY`:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env` bila perlu (default XAMPP sudah diarahkan ke database `db_service_komputer`, user `root`, password kosong).
4. Buat database bernama `db_service_komputer` di phpMyAdmin (`http://localhost/phpmyadmin`), lalu jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
   *(Alternatif: import langsung file `database/db_service_komputer.sql` melalui tab Import di phpMyAdmin.)*
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
6. Buka aplikasi di browser pada alamat `http://127.0.0.1:8000` (dan panel admin di `http://127.0.0.1:8000/admin/login`).

---

## Dokumentasi Lengkap Proyek (`docs/`)

1. [Analisis Sistem](docs/ANALISIS_SISTEM.md) (`docs/ANALISIS_SISTEM.md`)
2. [Entity Relationship Diagram (ERD)](docs/ERD.md) (`docs/ERD.md`)
3. [Struktur Database & Query SQL](docs/STRUKTUR_DATABASE.md) (`docs/STRUKTUR_DATABASE.md`)
4. [Panduan Setup Database MySQL & phpMyAdmin](docs/PANDUAN_DATABASE.md) (`docs/PANDUAN_DATABASE.md`)
5. [Panduan Penggunaan Website & Admin](docs/PANDUAN_PENGGUNAAN.md) (`docs/PANDUAN_PENGGUNAAN.md`)
6. [Dokumentasi Pengujian & QA](docs/PENGUJIAN.md) (`docs/PENGUJIAN.md`)
7. [Pembagian Tugas Kelompok SMK PPLG](docs/PEMBAGIAN_TUGAS.md) (`docs/PEMBAGIAN_TUGAS.md`)
8. [File SQL Setup Manual (`db_service_komputer.sql`)](database/db_service_komputer.sql) (`database/db_service_komputer.sql`)
