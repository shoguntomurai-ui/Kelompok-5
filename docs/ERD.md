# ENTITY RELATIONSHIP DIAGRAM (ERD) — TECHCARE

Dokumen ini menjelaskan rancangan basis data relasional untuk sistem informasi layanan servis komputer dan laptop **TechCare** (`db_service_komputer`).

---

## 1. Diagram ERD (Format Mermaid)

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role
        varchar phone
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    service_categories {
        bigint id PK
        varchar name
        varchar slug UK
        varchar icon
        text description
        int sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    services {
        bigint id PK
        bigint service_category_id FK
        varchar name
        varchar slug UK
        varchar short_description
        text description
        varchar device_type
        decimal estimated_price_min
        decimal estimated_price_max
        varchar estimated_duration
        varchar warranty_period
        boolean is_featured
        boolean is_active
        varchar image_path
        timestamp created_at
        timestamp updated_at
    }

    portfolio_items {
        bigint id PK
        bigint service_id FK
        varchar title
        varchar slug UK
        varchar device_name
        varchar device_type
        text problem_summary
        text solution_summary
        text technician_note
        varchar completion_duration
        date completed_at
        varchar image_path
        boolean is_featured
        timestamp created_at
        timestamp updated_at
    }

    service_requests {
        bigint id PK
        varchar booking_code UK
        bigint service_id FK
        varchar customer_name
        varchar customer_whatsapp
        varchar customer_email
        varchar device_type
        varchar device_brand
        varchar device_model
        text problem_description
        date preferred_date
        varchar status
        text admin_notes
        decimal estimated_cost
        timestamp created_at
        timestamp updated_at
    }

    service_request_status_histories {
        bigint id PK
        bigint service_request_id FK
        bigint changed_by_user_id FK
        varchar previous_status
        varchar new_status
        text note
        timestamp created_at
        timestamp updated_at
    }

    service_categories ||--o{ services : "memiliki (1:N)"
    services ||--o{ portfolio_items : "ditampilkan_pada (1:N)"
    services ||--o{ service_requests : "dipilih_pada (1:N)"
    service_requests ||--o{ service_request_status_histories : "memiliki_riwayat (1:N)"
    users ||--o{ service_request_status_histories : "mencatat_perubahan (1:N)"
```

---

## 2. Penjelasan Hubungan Antar Tabel (Relasi)

1. **`service_categories` ke `services` (One-to-Many / `1:N`)**
   - **Penjelasan:** Satu kategori layanan (misalnya *Perbaikan Perangkat Keras*) dapat memiliki banyak layanan servis (misalnya *Servis Motherboard*, *Penggantian Layar LCD*), sedangkan setiap layanan servis hanya berada di bawah satu kategori utama.
   - **Kunci Relasi:** `services.service_category_id` merujuk pada `service_categories.id` (`ON DELETE RESTRICT ON UPDATE CASCADE`).

2. **`services` ke `portfolio_items` (One-to-Many / `1:N`)**
   - **Penjelasan:** Satu jenis layanan servis dapat memiliki beberapa dokumentasi studi kasus pada tabel portofolio pekerjaan.
   - **Kunci Relasi:** `portfolio_items.service_id` merujuk pada `services.id` (`ON DELETE RESTRICT ON UPDATE CASCADE`).

3. **`services` ke `service_requests` (One-to-Many / `1:N`)**
   - **Penjelasan:** Satu layanan servis dapat dipesan oleh banyak pelanggan pada formulir booking servis, dan setiap permintaan servis merujuk pada satu layanan utama yang dipilih pelanggan.
   - **Kunci Relasi:** `service_requests.service_id` merujuk pada `services.id` (`ON DELETE RESTRICT ON UPDATE CASCADE`).

4. **`service_requests` ke `service_request_status_histories` (One-to-Many / `1:N`)**
   - **Penjelasan:** Satu permintaan servis memiliki riwayat perubahan status dari waktu ke waktu (mulai dari *Pending*, *Confirmed*, *In Progress*, hingga *Completed* atau *Cancelled*). Jika data permintaan servis dihapus, seluruh riwayat statusnya ikut terhapus otomatis.
   - **Kunci Relasi:** `service_request_status_histories.service_request_id` merujuk pada `service_requests.id` (`ON DELETE CASCADE ON UPDATE CASCADE`).

5. **`users` ke `service_request_status_histories` (One-to-Many / `1:N`, Nullable FK)**
   - **Penjelasan:** Satu admin (`users`) dapat mencatat banyak perubahan status permintaan servis. Kolom `changed_by_user_id` bersifat `NULLABLE` karena status pertama (*Pending*) dibuat otomatis saat pelanggan mengirim form booking tanpa login admin, sedangkan perubahan status berikutnya mencatat `id` admin yang sedang bertugas.
   - **Kunci Relasi:** `service_request_status_histories.changed_by_user_id` merujuk pada `users.id` (`ON DELETE SET NULL ON UPDATE CASCADE`).

---

## 3. Prinsip Normalisasi yang Diterapkan
- **Tidak Ada Duplikasi Data Layanan:** Nama layanan dan harga dasar disimpan di tabel `services`, sedangkan `service_requests` hanya menyimpan `service_id` serta `estimated_cost` spesifik untuk unit pelanggan tersebut.
- **Audit Trail Terpisah:** Riwayat perubahan status tidak menimpa data lama begitu saja, melainkan disimpan baris demi baris di tabel `service_request_status_histories` sehingga kronologi waktu dan siapa admin yang mengubah status dapat dilacak.

