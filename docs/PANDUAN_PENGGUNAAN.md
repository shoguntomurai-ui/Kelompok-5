# PANDUAN PENGGUNAAN WEBSITE — TECHCARE

Dokumen ini menjelaskan cara menjalankan proyek **TechCare**, cara menggunakan fitur halaman publik (pengunjung), serta cara masuk dan mengelola data pada Dashboard Admin.

---

## 1. Cara Menjalankan Proyek di Komputer Lokal (XAMPP & VS Code)

1. Pastikan **Apache** dan **MySQL** sudah dijalankan melalui **XAMPP Control Panel** (jika menggunakan koneksi MySQL `db_service_komputer`).
2. Buka folder proyek `e:\xampp\htdocs\service_komputerPro_trial` di **Visual Studio Code**.
3. Buka terminal di VS Code (`Ctrl + ` `) dan jalankan server pengembangan Laravel:
   ```powershell
   php artisan serve
   ```
4. Buka browser dan akses alamat:
   http://127.0.0.1:8000

---

## 2. Panduan Penggunaan untuk Pengunjung / Calon Pelanggan

### A. Menjelajahi Layanan & Estimasi Harga
1. **Beranda (`/`):** Menampilkan pengenalan TechCare, pencarian cepat, layanan unggulan, alur 4 tahap servis, portofolio terbaru, dan testimoni simulasi.
2. **Menu Layanan (`/layanan`):**
   - Gunakan kotak pencarian atau pilih **Kategori Layanan** serta **Jenis Perangkat** (`Laptop` / `Komputer`) untuk menyaring layanan.
   - Klik tombol **Detail** pada salah satu kartu layanan untuk membaca rincian prosedur pengerjaan, masa garansi, dan portofolio terkait.
3. **Menu Harga (`/harga`):** Menampilkan tabel perbandingan estimasi biaya seluruh layanan yang dikelompokkan berdasarkan kategori.
4. **Menu Portofolio (`/portofolio`):** Menampilkan dokumentasi studi kasus perangkat yang telah berhasil diperbaiki oleh teknisi TechCare.

### B. Mengirim Formulir Booking Servis (`/booking`)
1. Klik tombol **Booking Servis** di pojok kanan atas navbar atau tombol **Booking Layanan Ini** pada halaman detail layanan.
2. Isi formulir dengan lengkap:
   - **Nama Lengkap Pelanggan** *(wajib)*
   - **Nomor WhatsApp Aktif** *(wajib)*
   - **Alamat Email** *(opsional)*
   - **Jenis Perangkat:** Pilih `Laptop` atau `Komputer` *(wajib)*
   - **Merek Perangkat:** Contoh `ASUS`, `Lenovo`, `Dell`, `HP`, `Rakitan` *(wajib)*
   - **Model / Seri Perangkat:** Contoh `ROG Zephyrus G14` *(wajib)*
   - **Layanan yang Diinginkan** *(wajib — menampilkan estimasi biaya secara otomatis di panel kanan)*
   - **Deskripsi Kerusakan atau Keluhan** *(wajib, minimal 10 karakter)*
   - **Tanggal Servis yang Diinginkan** *(opsional)*
3. Klik tombol **Kirim Permintaan Servis**.
4. Anda akan diarahkan ke **Halaman Konfirmasi Booking** yang menampilkan **Kode Booking Unik** (contoh: `TC-20261105-A1B2`). Klik tombol **Salin Kode** untuk menyimpan kode tersebut.

### C. Melacak Status Servis (`/cek-booking`)
1. Klik menu **Cek Booking** pada navbar.
2. Masukkan **Kode Booking** Anda (atau gunakan kode demo: `TC-20261101-A101`, `TC-20261102-B204`, `TC-20261103-C309`).
3. Sistem akan menampilkan status pengerjaan terkini (*Pending*, *Confirmed*, *In Progress*, *Completed*, atau *Cancelled*), catatan teknisi/admin, serta kronologi riwayat perubahan statusnya.

---

## 3. Panduan Login & Penggunaan Dashboard Admin

### A. Cara Login Admin
1. Klik tautan **Login Admin** pada bagian bawah (Footer) website publik, atau akses langsung:
   http://127.0.0.1:8000/admin/login
2. Masukkan akun administrator yang telah disiapkan melalui Seeder / File SQL:

   | Peran | Email Login | Password |
   |---|---|---|
   | **Administrator Utama** | `admin@techcare.id` | `password123` |
   | **Lead Technician** | `teknisi@techcare.id` | `password123` |

3. Klik tombol **Masuk ke Dashboard**.

### B. Mengelola Data di Dashboard Admin
1. **Dashboard Utama (`/admin/dashboard`):**
   - Melihat 7 kartu ringkasan statistik: Total Layanan, Total Kategori, Total Portofolio, Total Permintaan Servis, Permintaan Menunggu (*Pending*), Sedang Dikerjakan (*In Progress*), dan Selesai (*Completed*).
   - Melihat tabel permintaan servis terbaru dan log riwayat perubahan status terkini.
2. **Manajemen Kategori Layanan (`/admin/categories`):**
   - Klik **+ Tambah Kategori Baru** untuk membuat kategori baru.
   - Klik **Ubah** untuk memperbarui nama, urutan tampil, atau status aktif kategori.
   - Klik **Hapus** untuk menghapus kategori (sistem otomatis melindungi kategori agar tidak terhapus jika masih memiliki layanan di dalamnya).
3. **Manajemen Layanan Servis (`/admin/services`):**
   - Klik **+ Tambah Layanan** untuk menambahkan layanan baru beserta estimasi harga minimum/maksimum, durasi, dan garansi.
   - Klik **Ubah** untuk menyesuaikan harga atau deskripsi layanan.
4. **Manajemen Portofolio (`/admin/portfolios`):**
   - Klik **+ Tambah Portofolio** untuk mendokumentasikan studi kasus perbaikan perangkat yang baru selesai.
5. **Manajemen Permintaan Servis (`/admin/service-requests`):**
   - Gunakan filter status (*Pending*, *Confirmed*, *In Progress*, *Completed*, *Cancelled*) atau kotak pencarian untuk menemukan data pelanggan.
   - Klik **Detail / Status** pada baris permintaan servis.
   - Pada panel sebelah kanan (**Perbarui Status & Catatan**), pilih status baru, sesuaikan estimasi biaya bila diperlukan, isi **Catatan Admin / Teknisi**, lalu klik **Simpan Perubahan Status**.
   - Perubahan tersebut langsung tersimpan ke database dan tercatat pada **Riwayat Perubahan Status** beserta nama admin yang mengubahnya.
6. **Logout Admin:**
   - Klik tombol **Keluar (Logout)** di bagian kiri bawah sidebar admin untuk mengakhiri sesi dengan aman.

