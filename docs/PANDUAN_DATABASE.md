# PANDUAN INSTALASI & KONFIGURASI DATABASE MYSQL — TECHCARE

Panduan ini menjelaskan langkah demi langkah menghubungkan proyek **TechCare** dengan database **MySQL** menggunakan **XAMPP** dan **phpMyAdmin**.

---

## 1. Mengaktifkan MySQL di XAMPP
1. Buka aplikasi **XAMPP Control Panel** di komputer Anda.
2. Pada baris **Apache**, klik tombol **Start** hingga indikator modul berubah menjadi hijau.
3. Pada baris **MySQL**, klik tombol **Start** hingga indikator modul berubah menjadi hijau dan menampilkan port `3306`.

---

## 2. Membuka phpMyAdmin & Membuat Database
1. Buka browser (Chrome / Edge / Firefox) dan akses alamat:
   http://localhost/phpmyadmin
2. Klik menu **Databases** (Basis Data) di bagian atas.
3. Pada kolom **Create database** (Buat basis data), ketikkan nama database berikut:
   ```text
   db_service_komputer
   ```
4. Pilih Collation **`utf8mb4_unicode_ci`**, lalu klik tombol **Create** (Buat).

---

## 3. Mengatur Konfigurasi File `.env`
1. Buka file `.env` yang berada di folder utama proyek (`e:\xampp\htdocs\service_komputerPro_trial\.env`) menggunakan VS Code.
2. Sesuaikan bagian konfigurasi database menjadi seperti berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_service_komputer
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > **Catatan:** Pada instalasi XAMPP standar (default), `DB_USERNAME` adalah `root` dan `DB_PASSWORD` dikosongkan. Jika MySQL Anda menggunakan password khusus, sesuaikan nilainya pada `DB_PASSWORD`.
3. Simpan perubahan pada file `.env` (`Ctrl + S`).

---

## 4. Memilih Metode Pembuatan Tabel & Data Awal

> [!IMPORTANT]
> **Perbedaan Metode 1 (Migration Laravel) dan Metode 2 (Import File SQL Manual):**
> - Pilih **SALAH SATU** metode di bawah ini untuk mengisi database `db_service_komputer`.
> - **Jangan menjalankan kedua metode secara tumpang tindih** tanpa mengosongkan database terlebih dahulu agar tidak terjadi duplikasi tabel atau konflik Primary Key.
> - **Metode 1 (Direkomendasikan untuk pengembangan Laravel):** Menggunakan perintah `php artisan migrate --seed`.
> - **Metode 2 (Alternatif via phpMyAdmin):** Mengimpor file `database/db_service_komputer.sql` secara langsung melalui antarmuka web phpMyAdmin.

### Metode 1: Menggunakan Migration & Seeder Laravel (Direkomendasikan)
Pastikan database `db_service_komputer` masih kosong di phpMyAdmin, lalu buka terminal di VS Code (`Ctrl + ` `) dan jalankan perintah berikut secara berurutan:

```powershell
php artisan config:clear
php artisan migrate --seed
```

Perintah di atas akan:
1. Membuat seluruh tabel (`users`, `service_categories`, `services`, `portfolio_items`, `service_requests`, `service_request_status_histories`, dll.).
2. Mengisi data awal kategori layanan, 10 layanan servis komputer/laptop, 6 studi kasus portofolio, 6 sampel permintaan servis, serta akun Admin.

---

### Metode 2: Menggunakan File SQL via phpMyAdmin (Alternatif Manual)
Jika Anda ingin membuat tabel dan mengisi data awal langsung dari phpMyAdmin tanpa menjalankan perintah `migrate`:

1. Buka http://localhost/phpmyadmin dan klik database **`db_service_komputer`** di panel sebelah kiri.
2. Klik tab **Import** (Impor) di bagian atas.
3. Klik tombol **Choose File** (Pilih File) dan arahkan ke file:
   `e:\xampp\htdocs\service_komputerPro_trial\database\db_service_komputer.sql`
4. Gulir ke bawah dan klik tombol **Import** / **Go** (Kirim).
5. Tunggu hingga muncul pesan hijau bahwa seluruh query berhasil dieksekusi.

> **Tips:** Jika suatu saat Anda ingin mengulang dari awal menggunakan Laravel Migration setelah mengimpor SQL, cukup jalankan `php artisan migrate:fresh --seed`.

---

## 5. Cara Memeriksa Apakah Tabel dan Data Sudah Berhasil Dibuat

### Melalui phpMyAdmin:
1. Klik database **`db_service_komputer`** pada sidebar kiri phpMyAdmin.
2. Pastikan terdapat tabel-tabel utama berikut pada tab **Structure**:
   - `users` (2 baris akun admin/teknisi)
   - `service_categories` (5 baris kategori layanan)
   - `services` (10 baris layanan servis)
   - `portfolio_items` (6 baris studi kasus portofolio)
   - `service_requests` (6 baris permintaan servis)
   - `service_request_status_histories` (13 baris riwayat status)

### Melalui Terminal Laravel:
Jalankan perintah berikut di terminal VS Code:
```powershell
php artisan migrate:status
```
Seluruh file migration akan menampilkan status **`Ran`** berwarna hijau.

