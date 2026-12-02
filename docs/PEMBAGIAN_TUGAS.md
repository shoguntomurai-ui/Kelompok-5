# DOKUMENTASI PEMBAGIAN TUGAS KELOMPOK — PROYEK TECHCARE
**Tugas Kelompok SMK PPLG — Full-Stack Laravel Information System**

Dokumen ini merangkum hasil pekerjaan setiap peran dalam tim pengembangan sistem informasi layanan servis komputer dan laptop **TechCare**, sehingga setiap anggota kelompok dapat memahami dan mempresentasikan bagiannya dengan jelas.

---

## 1. System Analyst & Database Designer
**Fokus Tanggung Jawab:** Analisis kebutuhan sistem, perancangan proses bisnis, penentuan aktor, dan perancangan ERD.

### Hasil Pekerjaan yang Telah Diselesaikan:
1. Menyusun analisis masalah dan tujuan website **TechCare** sebagai sistem informasi layanan & booking servis (bukan marketplace).
2. Merumuskan kebutuhan fungsional untuk 2 aktor utama: **Pengunjung (Calon Pelanggan)** dan **Admin (Pengelola Servis)**.
3. Merancang alur proses pendaftaran booking servis (mulai dari pemilihan layanan, pembuatan kode unik `TC-YYYYMMDD-XXXX`, hingga pelacakan status).
4. Merancang **Entity Relationship Diagram (ERD)** yang terdiri dari 6 tabel utama yang saling berelasi:
   - `users`
   - `service_categories`
   - `services`
   - `portfolio_items`
   - `service_requests`
   - `service_request_status_histories`
5. Menyusun dokumentasi di [`docs/ANALISIS_SISTEM.md`](ANALISIS_SISTEM.md) dan [`docs/ERD.md`](ERD.md).

---

## 2. Database Developer
**Fokus Tanggung Jawab:** Implementasi skema tabel, Primary Key, Foreign Key, Migration, Seeder, file SQL MySQL, dan pembuktian query (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, `JOIN`).

### Hasil Pekerjaan yang Telah Diselesaikan:
1. Membuat 6 file Laravel Migration di folder `database/migrations/` lengkap dengan *constraint* `foreignId()->constrained()`, `cascadeOnUpdate()`, `restrictOnDelete()` / `cascadeOnDelete()`, serta *index* pencarian.
2. Membuat `DatabaseSeeder.php` yang mengisi data awal:
   - 2 akun Admin/Teknisi (`admin@techcare.id` dan `teknisi@techcare.id`).
   - 5 Kategori Layanan Servis.
   - 10 Layanan Servis Komputer & Laptop beserta estimasi harga demonstrasi.
   - 6 Studi Kasus Portofolio Pekerjaan.
   - 6 Permintaan Servis pelanggan lengkap dengan 13 baris riwayat status pengerjaan.
3. Menyediakan file SQL siap pakai di `database/db_service_komputer.sql` untuk import manual melalui **phpMyAdmin** beserta kumpulan query pembuktian `SELECT`, `INSERT`, `UPDATE`, `DELETE`, dan `JOIN`.
4. Menyusun dokumentasi di [`docs/STRUKTUR_DATABASE.md`](STRUKTUR_DATABASE.md) dan [`docs/PANDUAN_DATABASE.md`](PANDUAN_DATABASE.md).

---

## 3. Backend Developer
**Fokus Tanggung Jawab:** Arsitektur MVC Laravel, Eloquent Models & Relationships, Routing, Middleware Autentikasi, Validasi Form, Logika Kode Booking Unik, dan Operasi CRUD.

### Hasil Pekerjaan yang Telah Diselesaikan:
1. Mengimplementasikan 6 Model Eloquent di `app/Models/` (`User`, `ServiceCategory`, `Service`, `PortfolioItem`, `ServiceRequest`, `ServiceRequestStatusHistory`) lengkap dengan `$fillable`, `$casts`, *accessor* format harga Rupiah, dan generator kode booking unik `ServiceRequest::generateUniqueBookingCode()`.
2. Membuat middleware autentikasi `app/Http/Middleware/EnsureAdminAuthenticated.php` (`admin.auth`) untuk melindungi seluruh rute panel admin.
3. Mengimplementasikan Controller Publik (`PublicSiteController`, `BookingController`) dan Controller Admin (`AuthController`, `DashboardController`, `ServiceCategoryController`, `ServiceController`, `PortfolioItemController`, `ServiceRequestController`).
4. Menerapkan transaksi database (`DB::transaction`) saat menyimpan booking baru dan saat memperbarui status servis agar tabel `service_requests` dan `service_request_status_histories` selalu sinkron.
5. Menerapkan query `INNER JOIN` dan `LEFT JOIN` menggunakan Query Builder dan Eloquent dengan *parameter binding* yang aman dari SQL Injection.

---

## 4. Frontend Developer & Quality Assurance (QA) Engineer
**Fokus Tanggung Jawab:** Desain antarmuka Blade Template sesuai referensi *Pages Frontend*, responsivitas, aset visual SVG, interaktivitas JavaScript, dan pengujian sistem.

### Hasil Pekerjaan yang Telah Diselesaikan:
1. Membangun sistem desain CSS minimalis dan elegan di `public/css/techcare.css` (dan `resources/css/app.css`) yang mengadaptasi referensi *Pages Frontend*:
   - Navbar transparan/frosted dengan tipografi logo `techcare.` dan menu uppercase rapi.
   - Hero section berukuran penuh dengan ilustrasi workshop teknisi (`public/images/hero-workshop.svg`), *overlay* kabut lembut di sisi kiri, tombol CTA, dan *mouse scroll indicator* di bagian bawah.
   - Desain Dashboard Admin yang bersih, kontras, dan profesional.
2. Membuat 14 aset ilustrasi SVG lokal di `public/images/` sehingga website bebas dari masalah *broken image*.
3. Membuat 23 file tampilan Blade (`resources/views/layouts`, `resources/views/public`, dan `resources/views/admin`) lengkap dengan *feedback* validasi form, *empty state*, dan fitur salin kode booking.
4. Melaksanakan pengujian 19 skenario utama (Automated Feature Test di `tests/Feature/TechCareSystemTest.php` dan verifikasi seluruh rute/view) serta menyusun dokumentasi di [`docs/PENGUJIAN.md`](PENGUJIAN.md) dan [`docs/PANDUAN_PENGGUNAAN.md`](PANDUAN_PENGGUNAAN.md).

