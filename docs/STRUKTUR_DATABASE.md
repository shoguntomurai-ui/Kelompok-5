# STRUKTUR DATABASE & QUERY SQL — TECHCARE

Nama Database: **`db_service_komputer`**  
DBMS: **MySQL / MariaDB** (Kompatibel penuh dengan Laravel Eloquent & Migration)

---

## 1. Spesifikasi Tabel Utama

### A. Tabel `users`
Menyimpan data akun pengelola (Admin dan Teknisi) yang berhak masuk ke Dashboard Admin.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik pengguna admin |
| `name` | `VARCHAR(255)` | - | Tidak | Nama lengkap admin/teknisi |
| `email` | `VARCHAR(255)` | **UNIQUE** (`users_email_unique`) | Tidak | Email untuk login admin |
| `role` | `VARCHAR(30)` | `DEFAULT 'admin'` | Tidak | Peran pengguna |
| `phone` | `VARCHAR(30)` | - | Ya | Nomor telepon/WhatsApp admin |
| `email_verified_at` | `TIMESTAMP` | - | Ya | Waktu verifikasi email |
| `password` | `VARCHAR(255)` | - | Tidak | Password terenkripsi (`bcrypt`) |
| `remember_token` | `VARCHAR(100)` | - | Ya | Token sesi *remember me* |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu pembuatan data |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan terakhir |

---

### B. Tabel `service_categories`
Menyimpan pengelompokan kategori layanan servis komputer dan laptop.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik kategori layanan |
| `name` | `VARCHAR(100)` | - | Tidak | Nama kategori layanan |
| `slug` | `VARCHAR(120)` | **UNIQUE** (`service_categories_slug_unique`) | Tidak | URL ramah SEO untuk filter |
| `icon` | `VARCHAR(60)` | - | Ya | Kode ikon kategori |
| `description` | `TEXT` | - | Ya | Penjelasan cakupan kategori |
| `sort_order` | `INT UNSIGNED` | `DEFAULT 0` | Tidak | Urutan tampil kategori |
| `is_active` | `TINYINT(1)` | `DEFAULT 1` | Tidak | Status aktif (`1` = aktif, `0` = nonaktif) |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan |

---

### C. Tabel `services`
Menyimpan daftar layanan servis beserta deskripsi, jenis perangkat, estimasi harga, durasi, dan garansi.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik layanan servis |
| `service_category_id` | `BIGINT UNSIGNED` | **FOREIGN KEY** &rarr; `service_categories(id)` | Tidak | Relasi ke kategori layanan |
| `name` | `VARCHAR(150)` | - | Tidak | Nama layanan servis |
| `slug` | `VARCHAR(170)` | **UNIQUE** (`services_slug_unique`) | Tidak | Slug URL halaman detail layanan |
| `short_description` | `VARCHAR(255)` | - | Tidak | Ringkasan singkat layanan |
| `description` | `TEXT` | - | Tidak | Rincian teknis & tahapan pengerjaan |
| `device_type` | `VARCHAR(30)` | `DEFAULT 'Semua'` | Tidak | `Laptop`, `Komputer`, atau `Semua` |
| `estimated_price_min` | `DECIMAL(12,2)` | `DEFAULT 0.00` | Tidak | Estimasi biaya minimum (Rp) |
| `estimated_price_max` | `DECIMAL(12,2)` | - | Ya | Estimasi biaya maksimum (Rp) |
| `estimated_duration` | `VARCHAR(80)` | - | Tidak | Estimasi durasi pengerjaan |
| `warranty_period` | `VARCHAR(80)` | - | Ya | Masa garansi layanan |
| `is_featured` | `TINYINT(1)` | `DEFAULT 0` | Tidak | Ditampilkan di beranda (`1`/`0`) |
| `is_active` | `TINYINT(1)` | `DEFAULT 1` | Tidak | Status layanan aktif (`1`/`0`) |
| `image_path` | `VARCHAR(255)` | - | Ya | Path gambar ilustrasi layanan |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan |

---

### D. Tabel `portfolio_items`
Menyimpan dokumentasi studi kasus pekerjaan servis yang telah diselesaikan.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik item portofolio |
| `service_id` | `BIGINT UNSIGNED` | **FOREIGN KEY** &rarr; `services(id)` | Tidak | Layanan servis yang dikerjakan |
| `title` | `VARCHAR(160)` | - | Tidak | Judul studi kasus perbaikan |
| `slug` | `VARCHAR(180)` | **UNIQUE** (`portfolio_items_slug_unique`) | Tidak | Slug URL halaman detail portofolio |
| `device_name` | `VARCHAR(120)` | - | Tidak | Merek & seri perangkat yang diperbaiki |
| `device_type` | `VARCHAR(30)` | - | Tidak | `Laptop` atau `Komputer` |
| `problem_summary` | `TEXT` | - | Tidak | Ringkasan keluhan/kerusakan awal |
| `solution_summary` | `TEXT` | - | Tidak | Tindakan perbaikan oleh teknisi |
| `technician_note` | `TEXT` | - | Ya | Catatan pengujian akhir (QC) |
| `completion_duration` | `VARCHAR(80)` | - | Ya | Lama waktu penyelesaian |
| `completed_at` | `DATE` | - | Tidak | Tanggal selesai pengerjaan |
| `image_path` | `VARCHAR(255)` | - | Ya | Path gambar ilustrasi portofolio |
| `is_featured` | `TINYINT(1)` | `DEFAULT 1` | Tidak | Ditampilkan di beranda (`1`/`0`) |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan |

---

### E. Tabel `service_requests`
Menyimpan data permintaan servis (booking) yang dikirimkan oleh pelanggan.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik permintaan servis |
| `booking_code` | `VARCHAR(30)` | **UNIQUE** (`service_requests_booking_code_unique`) | Tidak | Kode unik (`TC-YYYYMMDD-XXXX`) |
| `service_id` | `BIGINT UNSIGNED` | **FOREIGN KEY** &rarr; `services(id)` | Tidak | Layanan yang dipilih pelanggan |
| `customer_name` | `VARCHAR(120)` | - | Tidak | Nama lengkap pelanggan |
| `customer_whatsapp` | `VARCHAR(30)` | - | Tidak | Nomor WhatsApp aktif |
| `customer_email` | `VARCHAR(150)` | - | Ya | Alamat email pelanggan (opsional) |
| `device_type` | `VARCHAR(30)` | - | Tidak | `Laptop` atau `Komputer` |
| `device_brand` | `VARCHAR(80)` | - | Tidak | Merek perangkat (ASUS, Lenovo, dll.) |
| `device_model` | `VARCHAR(120)` | - | Tidak | Model/seri perangkat |
| `problem_description` | `TEXT` | - | Tidak | Deskripsi keluhan atau kerusakan |
| `preferred_date` | `DATE` | - | Ya | Tanggal servis yang diinginkan |
| `status` | `VARCHAR(30)` | `DEFAULT 'Pending'` | Tidak | `Pending`, `Confirmed`, `In Progress`, `Completed`, `Cancelled` |
| `admin_notes` | `TEXT` | - | Ya | Catatan diagnostik dari admin/teknisi |
| `estimated_cost` | `DECIMAL(12,2)` | - | Ya | Estimasi biaya tercatat (Rp) |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu pengiriman booking |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan terakhir |

---

### F. Tabel `service_request_status_histories`
Menyimpan log kronologis perubahan status untuk setiap permintaan servis.

| Nama Atribut | Tipe Data | Constraint / Key | Nullable | Keterangan |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | **PRIMARY KEY**, `AUTO_INCREMENT` | Tidak | ID unik riwayat status |
| `service_request_id` | `BIGINT UNSIGNED` | **FOREIGN KEY** &rarr; `service_requests(id)` | Tidak | Relasi ke permintaan servis |
| `changed_by_user_id` | `BIGINT UNSIGNED` | **FOREIGN KEY** &rarr; `users(id)` | Ya | Admin yang mengubah status (`NULL` jika pelanggan) |
| `previous_status` | `VARCHAR(30)` | - | Ya | Status sebelumnya |
| `new_status` | `VARCHAR(30)` | - | Tidak | Status terbaru |
| `note` | `TEXT` | - | Ya | Catatan perubahan status |
| `created_at` | `TIMESTAMP` | - | Ya | Waktu perubahan dicatat |
| `updated_at` | `TIMESTAMP` | - | Ya | Waktu pembaruan |

---

## 2. Pembuktian Query SQL (SELECT, INSERT, UPDATE, DELETE, JOIN)

### 1. Query `SELECT`
Mengambil daftar layanan yang aktif diurutkan dari estimasi biaya terendah:
```sql
SELECT id, name, device_type, estimated_price_min, estimated_price_max, estimated_duration
FROM services
WHERE is_active = 1
ORDER BY estimated_price_min ASC;
```

### 2. Query `INNER JOIN` (3 Tabel: `service_requests`, `services`, `service_categories`)
Digunakan pada `DashboardController` dan `ServiceRequestController` untuk menampilkan daftar booking lengkap beserta nama layanan dan nama kategorinya:
```sql
SELECT
    sr.booking_code,
    sr.customer_name,
    sr.device_type,
    sr.device_brand,
    sr.device_model,
    s.name AS service_name,
    sc.name AS category_name,
    sr.status,
    sr.estimated_cost,
    sr.created_at
FROM service_requests AS sr
INNER JOIN services AS s ON sr.service_id = s.id
INNER JOIN service_categories AS sc ON s.service_category_id = sc.id
ORDER BY sr.created_at DESC;
```

### 3. Query `INSERT`
Menyimpan permintaan servis baru:
```sql
INSERT INTO service_requests (
    booking_code, service_id, customer_name, customer_whatsapp, customer_email,
    device_type, device_brand, device_model, problem_description, preferred_date,
    status, estimated_cost, created_at, updated_at
) VALUES (
    'TC-20261105-TEST', 5, 'Andi Pratama', '081298761234', 'andi@example.com',
    'Laptop', 'ASUS', 'TUF Gaming F15', 'Suhu panas saat bermain game dan fan berisik.',
    '2026-11-07', 'Pending', 150000.00, NOW(), NOW()
);
```

### 4. Query `UPDATE`
Memperbarui status permintaan servis dan menambahkan catatan admin:
```sql
UPDATE service_requests
SET status = 'Confirmed',
    admin_notes = 'Jadwal servis telah dikonfirmasi untuk hari Sabtu pukul 10.00 WIB.',
    updated_at = NOW()
WHERE booking_code = 'TC-20261105-TEST';
```

### 5. Query `DELETE`
Menghapus data permintaan servis berdasarkan kode booking:
```sql
DELETE FROM service_requests
WHERE booking_code = 'TC-20261105-TEST';
```

