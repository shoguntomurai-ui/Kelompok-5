# ANALISIS SISTEM — TECHCARE
**Sistem Informasi Layanan Servis Komputer dan Laptop**

---

## 1. Latar Belakang
Banyak penyedia jasa servis komputer dan laptop masih menyampaikan informasi layanan, estimasi biaya, serta pencatatan keluhan pelanggan secara manual melalui pesan singkat yang tidak terstruktur. Akibatnya:
1. Calon pelanggan kesulitan mengetahui daftar layanan servis yang tersedia beserta kisaran harga dan estimasi durasi pengerjaannya.
2. Penyedia jasa servis belum memiliki wadah profesional untuk menampilkan portofolio studi kasus perbaikan yang pernah diselesaikan.
3. Pencatatan permintaan servis (booking) dan pelacakan status pengerjaan perangkat sering tercecer karena tidak memiliki kode identifikasi unik.

**TechCare** dibangun sebagai sistem informasi berbasis web menggunakan framework **Laravel 12** untuk menjembatani kebutuhan informasi pelanggan sekaligus mempermudah pengelola (admin/teknisi) dalam mengatur katalog layanan dan memantau status permintaan servis secara terpusat.

---

## 2. Tujuan Sistem
1. Menyajikan informasi layanan perawatan dan perbaikan komputer serta laptop secara jelas, rapi, dan transparan.
2. Menampilkan daftar layanan lengkap dengan deskripsi teknis, estimasi biaya, estimasi waktu pengerjaan, dan masa garansi.
3. Menampilkan portofolio studi kasus pekerjaan servis yang telah diselesaikan oleh teknisi.
4. Memudahkan pelanggan mengirim permintaan servis secara daring dan memperoleh **Kode Booking Unik** (`TC-YYYYMMDD-XXXX`).
5. Menyediakan fitur pelacakan status servis mandiri bagi pelanggan menggunakan kode booking.
6. Membantu admin mengelola kategori layanan, layanan servis, portofolio pekerjaan, serta memperbarui status dan catatan permintaan servis melalui dashboard yang terlindungi autentikasi.

> **Batasan Sistem:** TechCare adalah **Sistem Informasi Layanan & Booking Servis**, bukan marketplace atau toko e-commerce. Sistem tidak menggunakan keranjang belanja (*shopping cart*) maupun *payment gateway* daring karena biaya akhir servis perangkat keras ditentukan setelah pemeriksaan fisik di workshop.

---

## 3. Kebutuhan Sistem

### A. Kebutuhan Fungsional (Functional Requirements)
1. **Halaman Publik (Pengunjung):**
   - Melihat Halaman Utama (Hero, Tentang TechCare, Layanan Unggulan, Keunggulan, Proses Servis, Portofolio, Testimoni Simulasi, CTA, Footer).
   - Melihat dan memfilter Daftar Layanan berdasarkan kata kunci, kategori, dan jenis perangkat (`Laptop` / `Komputer`).
   - Melihat Detail Layanan beserta portofolio terkait.
   - Melihat Daftar Estimasi Harga yang dikelompokkan per kategori.
   - Melihat Daftar dan Detail Portofolio Pekerjaan.
   - Mengirimkan Formulir Booking Servis dan menerima halaman konfirmasi berisi Kode Booking Unik.
   - Melacak status pengerjaan servis dan riwayat perubahannya melalui halaman Cek Booking.
2. **Halaman Panel Admin (Pengelola):**
   - Login dan Logout menggunakan autentikasi sesi Laravel.
   - Melihat ringkasan statistik operasional pada Dashboard (total layanan, total kategori, total portofolio, total permintaan servis, jumlah status *Pending*, *In Progress*, dan *Completed*).
   - Melakukan CRUD (*Create, Read, Update, Delete*) pada **Kategori Layanan**.
   - Melakukan CRUD pada **Layanan Servis**.
   - Melakukan CRUD pada **Portofolio Pekerjaan**.
   - Melihat daftar dan detail **Permintaan Servis**, mencari/memfilter berdasarkan status, mengubah status (*Pending*, *Confirmed*, *In Progress*, *Completed*, *Cancelled*), menambahkan catatan admin, serta mencatat riwayat perubahan status secara otomatis.

### B. Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Keamanan:** Proteksi halaman admin dengan middleware autentikasi (`EnsureAdminAuthenticated`), *password hashing* (`bcrypt`), proteksi CSRF (`@csrf`) pada seluruh form `POST/PUT/PATCH/DELETE`, *mass assignment protection* (`$fillable`), dan *parameter binding* Eloquent/Query Builder untuk mencegah SQL Injection.
2. **Antarmuka & Responsivitas:** Mengadopsi desain minimalis dan profesional terinspirasi dari referensi *Pages Frontend* yang responsif di layar Desktop, Tablet, dan Smartphone.
3. **Ketersediaan Aset:** Seluruh aset gaya (`public/css/techcare.css`) dan ilustrasi SVG (`public/images/*.svg`) tersedia secara lokal sehingga tidak menghasilkan *broken image* meskipun dijalankan tanpa koneksi internet.

---

## 4. Aktor dan Hak Akses

| No | Aktor | Deskripsi | Hak Akses Utama |
|---|---|---|---|
| 1 | **Pengunjung / Calon Pelanggan** | Pengguna publik yang mengakses website tanpa perlu login. | Membuka seluruh halaman informasi publik, mencari layanan, mengisi formulir booking servis, melihat halaman konfirmasi kode booking, dan mengecek status servis. |
| 2 | **Admin / Pengelola Servis** | Staf administrasi atau teknisi utama yang memiliki akun terautentikasi. | Login ke dashboard admin, melihat statistik sistem, mengelola CRUD kategori layanan, CRUD layanan, CRUD portofolio, serta memperbarui status dan catatan permintaan servis. |

---

## 5. Alur Penggunaan Sistem

### A. Alur Pengunjung Melakukan Booking Servis
```mermaid
flowchart TD
    A["Pengunjung Membuka Website TechCare"] --> B["Melihat Layanan / Tabel Estimasi Harga"]
    B --> C["Membuka Formulir Booking Servis (/booking)"]
    C --> D["Mengisi Data Pelanggan, Perangkat, Layanan & Keluhan"]
    D --> E{"Validasi Input Form"}
    E -- "Tidak Valid" --> F["Tampilkan Pesan Error Validasi"]
    F --> D
    E -- "Valid" --> G["Simpan ke Tabel service_requests & Buat Kode Unik TC-YYYYMMDD-XXXX"]
    G --> H["Catat Status Awal 'Pending' di service_request_status_histories"]
    H --> I["Tampilkan Halaman Konfirmasi & Kode Booking kepada Pelanggan"]
```

### B. Alur Admin Mengelola Permintaan Servis
```mermaid
flowchart TD
    A["Admin Login (/admin/login)"] --> B["Masuk ke Dashboard Admin (/admin/dashboard)"]
    B --> C["Membuka Menu Permintaan Servis (/admin/service-requests)"]
    C --> D["Memfilter / Mencari Kode Booking Pelanggan"]
    D --> E["Membuka Detail Permintaan Servis"]
    E --> F["Mengubah Status (Confirmed / In Progress / Completed / Cancelled) & Catatan Admin"]
    F --> G["Update Tabel service_requests & Insert Log ke service_request_status_histories"]
    G --> H["Pelanggan Dapat Melihat Status Terbaru di Halaman Cek Booking"]
```

