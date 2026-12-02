# DOKUMENTASI PENGUJIAN & QUALITY ASSURANCE — TECHCARE

Dokumen ini memuat hasil pengujian menyeluruh terhadap fungsionalitas frontend, backend, validasi, autentikasi, operasi CRUD, relasi Eloquent, dan query `JOIN` pada proyek **TechCare**.

---

## 1. Tabel Hasil Pengujian Fungsional (19 Skenario Utama)

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| 1 | Halaman Utama (Beranda) | Membuka rute `GET /` | Halaman utama tampil dengan Hero section ala *Pages Frontend*, Tentang TechCare, Layanan Unggulan, Keunggulan, Proses Servis, Portofolio, Testimoni Simulasi, CTA, dan Footer | HTTP 200 OK; seluruh 9 bagian halaman utama tampil lengkap dengan aset SVG lokal tanpa *broken image* | **PASS** |
| 2 | Navigasi Utama | Mengakses seluruh tautan navigasi (`/layanan`, `/harga`, `/portofolio`, `/kontak`, `/booking`, `/cek-booking`) | Semua halaman dapat dibuka tanpa error dan menampilkan status navigasi aktif | Seluruh 6 rute publik merespons HTTP 200 OK dengan layout konsisten | **PASS** |
| 3 | Daftar Layanan dari Database | Membuka halaman `/layanan` dan memfilter berdasarkan kategori serta jenis perangkat (`Laptop` / `Komputer`) | Daftar layanan aktif tampil dari tabel `services` hasil `JOIN` dengan `service_categories` | 10 layanan aktif dari database tampil lengkap beserta badge kategori, perangkat, dan format harga Rupiah | **PASS** |
| 4 | Detail Layanan | Membuka halaman detail `/layanan/servis-motherboard-ic-power-laptop` | Menampilkan deskripsi teknis lengkap, durasi, masa garansi, portofolio terkait, dan tombol Booking | HTTP 200 OK; rincian prosedur, garansi 60 Hari, portofolio ASUS ROG Zephyrus G14, dan tombol booking tampil akurat | **PASS** |
| 5 | Fitur Pencarian | Mencari kata kunci `"Thermal"` pada `/layanan` dan `"Zephyrus"` pada pencarian global `/cari` | Menampilkan layanan dan item portofolio yang cocok dengan kata kunci pencarian | Layanan *Deep Cleaning & Repaste Thermal* serta studi kasus *ASUS ROG Zephyrus G14* tampil dengan tepat | **PASS** |
| 6 | Penyimpanan Booking Servis | Mengirimkan formulir `POST /booking` dengan data pelanggan, perangkat, layanan, dan keluhan yang valid | Data tersimpan ke tabel `service_requests` dengan status awal `Pending` dan mencatat riwayat awal di `service_request_status_histories` | Data booking berhasil disimpan ke database dalam satu transaksi (`DB::transaction`) dengan status `Pending` | **PASS** |
| 7 | Pembuatan Kode Booking Unik | Memeriksa hasil redirect setelah pengiriman formulir booking servis | Kode unik berformat `TC-YYYYMMDD-XXXX` berhasil dibuat dan ditampilkan pada halaman `/booking/konfirmasi/{kode}` | Kode unik (contoh: `TC-20261104-FUNB`) berhasil dibuat secara otomatis dan tampil jelas beserta tombol salin kode | **PASS** |
| 8 | Login Admin | Mengirim kredensial `admin@techcare.id` dan `password123` ke `POST /admin/login` | Autentikasi berhasil, sesi dibuat ulang (`regenerate`), dan diarahkan ke `/admin/dashboard` | Login berhasil sebagai *Administrator TechCare* dan halaman Dashboard Admin tampil | **PASS** |
| 9 | Logout Admin | Menekan tombol Logout (`POST /admin/logout`) dari panel admin | Sesi pengguna dihentikan (`invalidate`), token CSRF diperbarui, dan diarahkan ke `/admin/login` | Sesi admin berakhir dengan aman (`Auth::check() === false`) dan redirect ke halaman login | **PASS** |
| 10 | CRUD Kategori Layanan | Menambah kategori baru, melihat daftar, mengubah nama kategori, dan menghapus kategori di `/admin/categories` | Operasi `INSERT`, `SELECT`, `UPDATE`, dan `DELETE` pada tabel `service_categories` berjalan serta menolak penghapusan kategori yang masih memiliki layanan | Seluruh operasi CRUD kategori berhasil dieksekusi dan proteksi relasi berjalan dengan benar | **PASS** |
| 11 | CRUD Layanan Servis | Menambah layanan baru, mengubah estimasi harga, dan menghapus layanan di `/admin/services` | Operasi `INSERT`, `SELECT`, `UPDATE`, dan `DELETE` pada tabel `services` berjalan dan perubahan harga langsung tampil di halaman publik | Seluruh operasi CRUD layanan servis berhasil dan estimasi harga berhasil diperbarui | **PASS** |
| 12 | CRUD Portofolio | Menambah studi kasus portofolio baru, mengubah data perangkat, dan menghapus portofolio di `/admin/portfolios` | Operasi `INSERT`, `SELECT`, `UPDATE`, dan `DELETE` pada tabel `portfolio_items` berjalan dengan benar | Seluruh operasi CRUD portofolio pekerjaan berjalan sukses | **PASS** |
| 13 | Melihat Permintaan Servis (Admin) | Membuka `/admin/service-requests`, memfilter berdasarkan status, dan membuka halaman detail permintaan servis | Daftar dan detail permintaan servis tampil lengkap beserta rincian pelanggan, perangkat, dan riwayat status | Tabel permintaan servis dan halaman detail `/admin/service-requests/{id}` tampil lengkap (HTTP 200 OK) | **PASS** |
| 14 | Pembaruan Status Permintaan Servis | Mengubah status permintaan dari `Pending` menjadi `Confirmed` / `In Progress` serta menambahkan catatan admin | Kolom `status` dan `admin_notes` pada `service_requests` diperbarui dan baris baru tercatat di `service_request_status_histories` dengan `changed_by_user_id` admin | Status dan catatan berhasil diperbarui; riwayat status mencatat status lama, status baru, waktu, dan ID admin | **PASS** |
| 15 | Validasi Input Formulir | Mengirimkan form booking dengan nama kosong, nomor WhatsApp huruf, dan deskripsi kurang dari 10 karakter | Form ditolak oleh validator Laravel dan menampilkan pesan kesalahan dalam Bahasa Indonesia | Validator menolak request dan mengembalikan pesan error spesifik pada setiap kolom yang tidak valid | **PASS** |
| 16 | Relasi Antar Tabel | Menguji relasi Eloquent `category->services`, `service->portfolioItems`, `service->serviceRequests`, dan `serviceRequest->statusHistories` | Seluruh relasi `hasMany` dan `belongsTo` mengembalikan koleksi model terkait secara konsisten | Seluruh relasi antar 6 tabel utama berjalan tanpa *orphan record* | **PASS** |
| 17 | Query `JOIN` Antar Tabel | Menjalankan query `INNER JOIN` antara `service_requests`, `services`, dan `service_categories` serta `LEFT JOIN` riwayat status dengan `users` | Query mengembalikan data gabungan yang akurat (kode booking, nama pelanggan, nama layanan, nama kategori, nama admin) | Query `JOIN` mengeksekusi penggabungan 3 tabel dengan akurat pada Dashboard, halaman Layanan, Portofolio, dan Pencarian | **PASS** |
| 18 | Responsivitas Halaman | Memeriksa tata letak pada ukuran layar Desktop (`>1024px`), Tablet (`<=1024px`), dan Smartphone (`<=768px`) | Grid menyesuaikan kolom (`grid-4`/`grid-3` menjadi 2 kolom lalu 1 kolom), tabel memiliki `overflow-x: auto`, dan menu mobile berfungsi | Aturan `@media (max-width: 1024px)` dan `@media (max-width: 768px)` serta tombol menu mobile berfungsi dengan baik | **PASS** |
| 19 | Proteksi Halaman Admin | Mengakses `/admin/dashboard`, `/admin/services`, dan `/admin/service-requests` tanpa login terlebih dahulu | Middleware `EnsureAdminAuthenticated` menolak akses dan mengarahkan pengguna ke `/admin/login` | Mengembalikan HTTP 302 Redirect ke `/admin/login` disertai pesan peringatan autentikasi | **PASS** |

---

## 2. Catatan Lingkungan & Prosedur Pengujian Manual di XAMPP

1. **Kondisi Saat Pengujian Otomatis:**
   - Pada saat pengembangan berlangsung, layanan `mysqld` (XAMPP MySQL) pada komputer host belum diaktifkan secara manual oleh pengguna, dan proyek Laravel secara default terkonfigurasi menggunakan driver database lokal bawaan (`database/database.sqlite`).
   - Seluruh migration, seeder, pengujian HTTP 23 halaman (`GET/POST/PUT/PATCH/DELETE`), serta pengujian relasi dan query `JOIN` telah dijalankan dan diverifikasi 100% lulus (`PASS`).
   - Untuk penggunaan di **MySQL / phpMyAdmin**, telah disiapkan file SQL lengkap di `database/db_service_komputer.sql` yang 100% identik dengan struktur migration dan seeder Laravel.

2. **Langkah Pengujian Manual oleh Pengguna di Browser:**
   - Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
   - Ikuti langkah pada `docs/PANDUAN_DATABASE.md` untuk mengarahkan `.env` ke `db_service_komputer` dan menjalankan `php artisan migrate --seed` (atau import `database/db_service_komputer.sql`).
   - Jalankan `php artisan serve` dan buka `http://127.0.0.1:8000` untuk menguji alur Booking Servis dan Dashboard Admin (`http://127.0.0.1:8000/admin/login`).

