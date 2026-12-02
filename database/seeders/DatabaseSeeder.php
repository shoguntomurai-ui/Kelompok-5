<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Admin & Lead Technician)
        $admin = User::updateOrCreate(
            ['email' => 'admin@techcare.id'],
            [
                'name' => 'Administrator TechCare',
                'role' => 'admin',
                'phone' => '0812-3456-7890',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $techAdmin = User::updateOrCreate(
            ['email' => 'teknisi@techcare.id'],
            [
                'name' => 'Rizky Pratama (Lead Technician)',
                'role' => 'admin',
                'phone' => '0813-9876-5432',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Seed Service Categories
        $categoriesData = [
            [
                'name' => 'Perbaikan Perangkat Keras (Hardware)',
                'slug' => 'perbaikan-hardware',
                'icon' => 'cpu',
                'description' => 'Penanganan kerusakan tingkat komponen pada motherboard, jalur daya IC, layar panel LCD/OLED, keyboard, serta engsel mekanis laptop dan komputer.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Perawatan & Sistem Pendingin (Thermal)',
                'slug' => 'perawatan-thermal',
                'icon' => 'thermometer',
                'description' => 'Pembersihan menyeluruh debu heatsink, kipas pendingin, serta penggantian thermal paste dan thermal pad berkualitas tinggi untuk mencegah overheating.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Upgrade Komponen & Performa',
                'slug' => 'upgrade-komponen',
                'icon' => 'zap',
                'description' => 'Peningkatan kecepatan perangkat melalui penambahan RAM Dual-Channel, upgrade SSD NVMe generasi terbaru, serta perakitan dan kalibrasi PC.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Sistem Operasi, Software & Keamanan',
                'slug' => 'sistem-operasi-software',
                'icon' => 'shield',
                'description' => 'Instalasi ulang sistem operasi terkalibrasi, konfigurasi driver stabil, pembersihan virus/malware, serta perbaikan error Blue Screen of Death (BSOD).',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Penyelamatan Data & Diagnostik Penyimpanan',
                'slug' => 'recovery-data-penyimpanan',
                'icon' => 'hard-drive',
                'description' => 'Penyelamatan dokumen kerja dan arsip penting dari media penyimpanan SSD/HDD yang mengalami kerusakan logika, partisi hilang, atau gagal baca.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = ServiceCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 3. Seed Services
        $servicesData = [
            [
                'category_slug' => 'perbaikan-hardware',
                'name' => 'Servis Motherboard & IC Power Laptop Mati Total',
                'slug' => 'servis-motherboard-ic-power-laptop',
                'short_description' => 'Diagnostik skematik dan perbaikan jalur daya motherboard laptop yang mati total, korsleting, atau gagal menyala.',
                'description' => "Layanan perbaikan tingkat komponen (chip-level repair) untuk mengatasi laptop yang tidak merespons tombol daya, indikator pengisian mati, atau terkena tumpahan cairan.\n\nTahapan pengerjaan meliputi:\n1. Pengukuran tegangan jalur utama (19V/3.3V/5V) menggunakan skematik boardview.\n2. Isolasi titik short-circuit menggunakan kamera termal dan power supply bench.\n3. Penggantian IC Power, MOSFET, kapasitor SMD, atau reprogramming chip BIOS.\n4. Pengujian beban kerja (stress-test) selama minimal 6 jam untuk memastikan kestabilan.",
                'device_type' => 'Laptop',
                'estimated_price_min' => 350000,
                'estimated_price_max' => 950000,
                'estimated_duration' => '2 – 4 Hari Kerja',
                'warranty_period' => '60 Hari',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-motherboard.svg',
            ],
            [
                'category_slug' => 'perbaikan-hardware',
                'name' => 'Penggantian Layar Panel LCD / LED IPS Laptop',
                'slug' => 'penggantian-layar-lcd-laptop',
                'short_description' => 'Penggantian panel layar laptop yang pecah, bergaris, flickering, atau dead-pixel dengan panel presisi setara OEM.',
                'description' => "Solusi penggantian layar laptop untuk berbagai ukuran (13.3\", 14.0\", 15.6\", hingga 16.0\" rasio 16:10) baik panel standar 60Hz maupun high-refresh-rate 144Hz/165Hz.\n\nSetiap penggantian dilengkapi dengan pemeriksaan kabel fleksibel LVDS/eDP, pembersihan bingkai bezel, pemasangan perekat pull-tab presisi, serta kalibrasi kecerahan dan warna dasar.",
                'device_type' => 'Laptop',
                'estimated_price_min' => 750000,
                'estimated_price_max' => 1850000,
                'estimated_duration' => '2 – 4 Jam',
                'warranty_period' => '90 Hari',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-display.svg',
            ],
            [
                'category_slug' => 'perbaikan-hardware',
                'name' => 'Perbaikan Keyboard Tanam & Rekonstruksi Engsel Casing',
                'slug' => 'perbaikan-keyboard-engsel-laptop',
                'short_description' => 'Penggantian modul keyboard tanam yang menekan sendiri/mati serta perbaikan dudukan baut engsel laptop yang patah.',
                'description' => "Mengatasi masalah tombol keyboard yang tidak berfungsi, mengetik sendiri (ghost typing), maupun engsel layar yang keras hingga mengangkat dudukan casing.\n\nUntuk penggantian keyboard tanam (riveted palmrest), teknisi melakukan pelepasan dan penyolderan ulang titik keling plastik secara presisi agar sensasi ketikan tetap kokoh seperti bawaan pabrik.",
                'device_type' => 'Laptop',
                'estimated_price_min' => 250000,
                'estimated_price_max' => 650000,
                'estimated_duration' => '1 – 2 Hari Kerja',
                'warranty_period' => '60 Hari',
                'is_featured' => false,
                'is_active' => true,
                'image_path' => '/images/service-hardware.svg',
            ],
            [
                'category_slug' => 'perbaikan-hardware',
                'name' => 'Diagnostik & Perbaikan Komponen PC Desktop / Workstation',
                'slug' => 'diagnostik-perbaikan-pc-desktop',
                'short_description' => 'Pemeriksaan menyeluruh PC Desktop yang gagal booting, restart berulang, no-display, atau kendala Power Supply.',
                'description' => "Layanan pemeriksaan dan perbaikan komputer meja (PC Desktop, All-in-One, maupun Workstation kantor) yang mengalami gagal POST, bunyi beep error, artefak kartu grafis, atau kegagalan suplai daya PSU.\n\nTermasuk perapian jalur kabel (cable management), pembersihan soket RAM/PCIe, dan pembaruan BIOS motherboard.",
                'device_type' => 'Komputer',
                'estimated_price_min' => 150000,
                'estimated_price_max' => 450000,
                'estimated_duration' => '1 – 2 Hari Kerja',
                'warranty_period' => '30 Hari',
                'is_featured' => false,
                'is_active' => true,
                'image_path' => '/images/service-workstation.svg',
            ],
            [
                'category_slug' => 'perawatan-thermal',
                'name' => 'Deep Cleaning & Repaste Thermal Paste Premium',
                'slug' => 'deep-cleaning-repaste-thermal',
                'short_description' => 'Perawatan sistem pendingin laptop & PC: pembersihan sirip heatsink, pelumasan fan, dan aplikasi thermal compound konduktivitas tinggi.',
                'description' => "Debu yang menumpuk pada sirip radiator heatsink dan pasta termal yang mengering menyebabkan suhu prosesor/GPU melonjak hingga >95°C (thermal throttling), membuat kinerja melambat dan kipas berisik.\n\nLayanan ini mencakup pembongkaran unit pendingin, pembersihan ultrasonik/kuas antistatis pada fan dan heatsink, penggantian thermal pad VRM yang aus, serta pengaplikasian thermal paste kelas antusias. Suhu diuji sebelum dan sesudah pengerjaan.",
                'device_type' => 'Semua',
                'estimated_price_min' => 150000,
                'estimated_price_max' => 300000,
                'estimated_duration' => '2 – 3 Jam',
                'warranty_period' => '30 Hari',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-thermal.svg',
            ],
            [
                'category_slug' => 'upgrade-komponen',
                'name' => 'Upgrade SSD NVMe & Migrasi Sistem Operasi (Cloning)',
                'slug' => 'upgrade-ssd-nvme-migrasi-os',
                'short_description' => 'Pemasangan SSD M.2 NVMe / SATA berkecepatan tinggi beserta pemindahan sistem dan data lama tanpa perlu instal ulang.',
                'description' => "Tingkatkan waktu booting komputer atau laptop Anda dari hitungan menit menjadi kurang dari 12 detik. Kami membantu memilih tipe SSD (M.2 NVMe PCIe Gen3/Gen4 atau 2.5\" SATA) yang kompatibel dengan motherboard Anda.\n\nSudah termasuk proses cloning partisi sistem operasi, penyelarasan blok 4K (4K alignment), aktivasi fitur TRIM, dan pengujian kecepatan baca/tulis.",
                'device_type' => 'Semua',
                'estimated_price_min' => 120000,
                'estimated_price_max' => 250000,
                'estimated_duration' => '1 – 3 Jam',
                'warranty_period' => '30 Hari Jasa (Garansi Resmi Komponen)',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-upgrade.svg',
            ],
            [
                'category_slug' => 'upgrade-komponen',
                'name' => 'Upgrade Kapasitas RAM Dual-Channel & Kalibrasi XMP/EXPO',
                'slug' => 'upgrade-ram-dual-channel',
                'short_description' => 'Penambahan modul memori RAM DDR4/DDR5 yang serasi untuk kelancaran multitasking, desain grafis, dan pemrograman.',
                'description' => "Penambahan kapasitas RAM pada laptop (SO-DIMM) maupun PC Desktop (U-DIMM) dengan pencocokan frekuensi (MHz), voltase, dan CAS Latency agar mode Dual-Channel aktif secara optimal tanpa risiko crash/BSOD.\n\nSetiap keping RAM yang dipasang melewati pengujian MemTest86 untuk menjamin nol kesalahan memori.",
                'device_type' => 'Semua',
                'estimated_price_min' => 85000,
                'estimated_price_max' => 175000,
                'estimated_duration' => '1 – 2 Jam',
                'warranty_period' => '30 Hari Jasa',
                'is_featured' => false,
                'is_active' => true,
                'image_path' => '/images/service-upgrade.svg',
            ],
            [
                'category_slug' => 'sistem-operasi-software',
                'name' => 'Instalasi Ulang Sistem Operasi, Driver & Optimasi Sistem',
                'slug' => 'instalasi-ulang-os-optimasi',
                'short_description' => 'Instalasi bersih sistem operasi Windows/Linux, konfigurasi driver resmi pabrikan, dan penyetelan performa kerja.',
                'description' => "Mengatasi perangkat yang lambat, terkena kerusakan registri sistem, gagal update, atau sering mengalami Blue Screen.\n\nProses meliputi pencadangan data pengguna pada partisi kerja, pemformatan partisi sistem secara bersih, instalasi OS, pemasangan driver chipset/grafis resmi dari situs pabrikan, serta konfigurasi manajemen daya.",
                'device_type' => 'Semua',
                'estimated_price_min' => 125000,
                'estimated_price_max' => 225000,
                'estimated_duration' => '2 – 4 Jam',
                'warranty_period' => '14 Hari',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-software.svg',
            ],
            [
                'category_slug' => 'sistem-operasi-software',
                'name' => 'Pembersihan Malware, Audit Keamanan & Perbaikan Sistem Corrupt',
                'slug' => 'pembersihan-malware-audit-keamanan',
                'short_description' => 'Penghapusan virus, adware, trojan, serta perbaikan file sistem operasi yang rusak tanpa menghapus data pribadi.',
                'description' => "Penanganan khusus untuk komputer atau laptop yang terinfeksi program jahat, muncul iklan pop-up berlebih, file tersembunyi, atau utilisasi CPU/Disk mencapai 100% secara tidak wajar.\n\nTeknisi melakukan pemindaian berlapis di lingkungan terisolasi, menghapus persistence script pada startup/task scheduler, dan memulihkan integritas sistem.",
                'device_type' => 'Semua',
                'estimated_price_min' => 150000,
                'estimated_price_max' => 300000,
                'estimated_duration' => '2 – 5 Jam',
                'warranty_period' => '14 Hari',
                'is_featured' => false,
                'is_active' => true,
                'image_path' => '/images/service-software.svg',
            ],
            [
                'category_slug' => 'recovery-data-penyimpanan',
                'name' => 'Recovery Data SSD / Harddisk Terformat & Partisi RAW',
                'slug' => 'recovery-data-media-penyimpanan',
                'short_description' => 'Penyelamatan dokumen kerja, tugas sekolah, foto, dan database dari harddisk eksternal/internal atau SSD yang gagal terbaca.',
                'description' => "Layanan ekstraksi dan pemulihan data profesional menggunakan metode sector-by-sector disk imaging terlebih dahulu sehingga media asli tetap aman dari kerusakan lebih lanjut.\n\nCocok untuk kasus partisi berubah menjadi RAW, terformat tidak sengaja, struktur folder rusak, atau harddisk dengan bad sector ringan hingga sedang.",
                'device_type' => 'Semua',
                'estimated_price_min' => 300000,
                'estimated_price_max' => 850000,
                'estimated_duration' => '1 – 3 Hari Kerja',
                'warranty_period' => 'Jaminan Kerahasiaan Data 100%',
                'is_featured' => true,
                'is_active' => true,
                'image_path' => '/images/service-recovery.svg',
            ],
        ];

        $services = [];
        foreach ($servicesData as $svc) {
            $category = $categories[$svc['category_slug']];
            unset($svc['category_slug']);
            $svc['service_category_id'] = $category->id;

            $services[$svc['slug']] = Service::updateOrCreate(
                ['slug' => $svc['slug']],
                $svc
            );
        }

        // 4. Seed Portfolio Items
        $portfoliosData = [
            [
                'service_slug' => 'servis-motherboard-ic-power-laptop',
                'title' => 'Restorasi Jalur Daya 19V & IC Charging ASUS ROG Zephyrus G14',
                'slug' => 'restorasi-jalur-daya-asus-rog-zephyrus-g14',
                'device_name' => 'ASUS ROG Zephyrus G14 GA401',
                'device_type' => 'Laptop',
                'problem_summary' => 'Unit mati total secara tiba-tiba saat digunakan merender video. Indikator lampu pengisian daya tidak menyala sama sekali ketika adaptor dihubungkan.',
                'solution_summary' => 'Pemeriksaan kamera termal menemukan kapasitor keramik SMD pada rail utama 19V mengalami short-circuit serta MOSFET input melemah. Dilakukan penggantian komponen SMD dan kalibrasi ulang IC pengisian daya.',
                'technician_note' => 'Setelah perbaikan, laptop diuji menggunakan beban Cinebench R23 selama 4 jam berturut-turut dengan suplai daya stabil 100%.',
                'completion_duration' => '2 Hari Kerja',
                'completed_at' => '2026-10-18',
                'image_path' => '/images/portfolio-motherboard.svg',
                'is_featured' => true,
            ],
            [
                'service_slug' => 'deep-cleaning-repaste-thermal',
                'title' => 'Overhaul Sistem Pendingin & Thermal Pad Lenovo Legion 5 Pro',
                'slug' => 'overhaul-pendingin-lenovo-legion-5-pro',
                'device_name' => 'Lenovo Legion 5 Pro 16ACH6H',
                'device_type' => 'Laptop',
                'problem_summary' => 'Suhu prosesor mencapai 99°C hanya dalam 10 menit pemakaian aplikasi desain 3D, disertai penurunan frame-rate drastis dan suara kipas sangat bising.',
                'solution_summary' => 'Pembongkaran modul heatsink ganda, pembersihan gumpalan debu tebal yang menutup 70% kisi udara, penggantian thermal pad VRAM, serta aplikasi phase-change thermal compound.',
                'technician_note' => 'Suhu rata-rata saat beban penuh turun drastis dari 99°C menjadi 76°C dengan putaran kipas yang jauh lebih senyap.',
                'completion_duration' => '3 Jam',
                'completed_at' => '2026-10-22',
                'image_path' => '/images/portfolio-thermal.svg',
                'is_featured' => true,
            ],
            [
                'service_slug' => 'penggantian-layar-lcd-laptop',
                'title' => 'Penggantian Panel Layar IPS 100% sRGB Dell XPS 15',
                'slug' => 'penggantian-panel-layar-dell-xps-15',
                'device_name' => 'Dell XPS 15 9520',
                'device_type' => 'Laptop',
                'problem_summary' => 'Layar mengalami retak dalam pada sudut kanan bawah akibat terhimpit di dalam tas, menyebabkan separuh tampilan layar tertutup garis vertikal hitam.',
                'solution_summary' => 'Pelepasan panel lama dari frame aluminium CNC secara hati-hati, pemeriksaan konektor eDP 40-pin, pemasangan panel IPS FHD+ baru, serta pengujian keseragaman warna.',
                'technician_note' => 'Tidak ada backlight bleeding dan fungsi sensor penutup layar berjalan sempurna.',
                'completion_duration' => '3 Jam',
                'completed_at' => '2026-10-25',
                'image_path' => '/images/portfolio-display.svg',
                'is_featured' => true,
            ],
            [
                'service_slug' => 'upgrade-ssd-nvme-migrasi-os',
                'title' => 'Upgrade SSD NVMe 1TB & RAM 32GB pada PC Workstation Arsitektur',
                'slug' => 'upgrade-ssd-ram-pc-workstation-arsitektur',
                'device_name' => 'Custom Workstation Intel Core i7-13700K',
                'device_type' => 'Komputer',
                'problem_summary' => 'Komputer studio arsitektur kehabisan ruang penyimpanan sistem dan mengalami jeda (freeze) saat membuka file proyek BIM berukuran besar.',
                'solution_summary' => 'Pemasangan SSD NVMe PCIe 4.0 1TB dilengkapi heatsink aluminium, migrasi sistem operasi beserta lisensi aplikasi kerja, serta penambahan RAM DDR5 menjadi 32GB Dual-Channel.',
                'technician_note' => 'Kecepatan baca sekuensial meningkat hingga 7.100 MB/s dan waktu muat proyek berkurang lebih dari 60%.',
                'completion_duration' => '2 Jam',
                'completed_at' => '2026-10-28',
                'image_path' => '/images/portfolio-workstation.svg',
                'is_featured' => true,
            ],
            [
                'service_slug' => 'recovery-data-media-penyimpanan',
                'title' => 'Penyelamatan Data Dokumen Tugas Akhir dari SSD Partisi RAW',
                'slug' => 'penyelamatan-data-ssd-partisi-raw',
                'device_name' => 'HP Pavilion Aero 13 (SSD NVMe 512GB)',
                'device_type' => 'Laptop',
                'problem_summary' => 'Partisi data utama mendadak berubah status menjadi RAW dan meminta diformat ulang setelah laptop kehabisan baterai saat proses penulisan file.',
                'solution_summary' => 'Pembuatan image bit-by-bit pada storage laboratorium TechCare, dilanjutkan dengan rekonstruksi tabel partisi MFT (Master File Table) dan ekstraksi direktori.',
                'technician_note' => 'Sebanyak 99,4% file dokumen, kode program, dan aset desain berhasil dipulihkan utuh sesuai struktur folder asli.',
                'completion_duration' => '1 Hari Kerja',
                'completed_at' => '2026-10-30',
                'image_path' => '/images/portfolio-recovery.svg',
                'is_featured' => true,
            ],
            [
                'service_slug' => 'diagnostik-perbaikan-pc-desktop',
                'title' => 'Perbaikan Kegagalan Booting & Re-routing Kabel PC Laboratorium Desain',
                'slug' => 'perbaikan-booting-pc-laboratorium-desain',
                'device_name' => 'PC Desktop Rakitan Ryzen 7 5700X',
                'device_type' => 'Komputer',
                'problem_summary' => 'Komputer sering mengalami mati mendadak ketika kartu grafis bekerja keras dan tata letak kabel di dalam casing menghambat aliran udara.',
                'solution_summary' => 'Pengujian rail 12V menemukan drop tegangan pada konektor PCIe. Dilakukan penggantian unit Power Supply 650W 80+ Gold, perapian manajemen kabel, dan pembaruan BIOS.',
                'technician_note' => 'Aliran udara positif (positive airflow) berhasil dicapai dan sistem lolos uji FurMark + Prime95.',
                'completion_duration' => '1 Hari Kerja',
                'completed_at' => '2026-11-02',
                'image_path' => '/images/portfolio-workstation.svg',
                'is_featured' => true,
            ],
        ];

        foreach ($portfoliosData as $item) {
            $service = $services[$item['service_slug']];
            unset($item['service_slug']);
            $item['service_id'] = $service->id;

            PortfolioItem::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        // 5. Seed Sample Service Requests & Status Histories
        $requestsData = [
            [
                'booking_code' => 'TC-20261101-A101',
                'service_slug' => 'servis-motherboard-ic-power-laptop',
                'customer_name' => 'Dimas Anggara',
                'customer_whatsapp' => '081234560001',
                'customer_email' => 'dimas.anggara@example.com',
                'device_type' => 'Laptop',
                'device_brand' => 'ASUS',
                'device_model' => 'VivoBook Pro 14X OLED',
                'problem_description' => 'Laptop tidak bisa menyala setelah semalam ditinggal dalam kondisi sleep. Lampu indikator baterai di samping tidak menyala meskipun charger sudah dicolokkan.',
                'preferred_date' => '2026-11-02',
                'status' => ServiceRequest::STATUS_COMPLETED,
                'admin_notes' => 'IC Charger BQ24780S diganti baru dan jalur 19V sudah normal. Unit telah diambil pelanggan.',
                'estimated_cost' => 550000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                    ['previous_status' => 'Pending', 'new_status' => 'Confirmed', 'changed_by' => $admin->id, 'note' => 'Jadwal kedatangan unit telah dikonfirmasi melalui WhatsApp.'],
                    ['previous_status' => 'Confirmed', 'new_status' => 'In Progress', 'changed_by' => $techAdmin->id, 'note' => 'Ditemukan kerusakan pada IC Charger dan dua buah MOSFET input. Proses penggantian komponen berjalan.'],
                    ['previous_status' => 'In Progress', 'new_status' => 'Completed', 'changed_by' => $techAdmin->id, 'note' => 'Perbaikan selesai, lolos uji beban 6 jam. Unit siap diambil.'],
                ],
            ],
            [
                'booking_code' => 'TC-20261102-B204',
                'service_slug' => 'deep-cleaning-repaste-thermal',
                'customer_name' => 'Nadia Maharani',
                'customer_whatsapp' => '081355667788',
                'customer_email' => 'nadia.maharani@example.com',
                'device_type' => 'Laptop',
                'device_brand' => 'Lenovo',
                'device_model' => 'IdeaPad Gaming 3 15ACH6',
                'problem_description' => 'Kipas laptop berbunyi cukup kasar dan area di atas keyboard terasa sangat panas ketika membuka aplikasi Android Studio dan emulator.',
                'preferred_date' => '2026-11-04',
                'status' => ServiceRequest::STATUS_IN_PROGRESS,
                'admin_notes' => 'Sedang dilakukan pembersihan heatsink, pelumasan bearing fan, dan penggantian thermal paste.',
                'estimated_cost' => 200000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                    ['previous_status' => 'Pending', 'new_status' => 'Confirmed', 'changed_by' => $admin->id, 'note' => 'Unit telah diterima di meja resepsionis workshop.'],
                    ['previous_status' => 'Confirmed', 'new_status' => 'In Progress', 'changed_by' => $techAdmin->id, 'note' => 'Pembongkaran unit pendingin dan penggantian pasta termal sedang berlangsung.'],
                ],
            ],
            [
                'booking_code' => 'TC-20261103-C309',
                'service_slug' => 'upgrade-ssd-nvme-migrasi-os',
                'customer_name' => 'Budi Santoso',
                'customer_whatsapp' => '085711223344',
                'customer_email' => 'budi.santoso@example.com',
                'device_type' => 'Komputer',
                'device_brand' => 'Rakitan / Custom',
                'device_model' => 'PC Desktop Core i5 Gen 12 (B660M)',
                'problem_description' => 'Ingin menambahkan SSD NVMe 1TB untuk drive utama dan memindahkan Windows 11 beserta seluruh aplikasi akuntansi dari SSD lama 256GB tanpa instal ulang.',
                'preferred_date' => '2026-11-05',
                'status' => ServiceRequest::STATUS_CONFIRMED,
                'admin_notes' => 'Pelanggan dijadwalkan membawa unit pukul 13.00 WIB. Slot M.2 PCIe Gen4 tersedia.',
                'estimated_cost' => 180000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                    ['previous_status' => 'Pending', 'new_status' => 'Confirmed', 'changed_by' => $admin->id, 'note' => 'Ketersediaan slot M.2 telah diverifikasi dan jadwal kedatangan dikonfirmasi.'],
                ],
            ],
            [
                'booking_code' => 'TC-20261104-D412',
                'service_slug' => 'penggantian-layar-lcd-laptop',
                'customer_name' => 'Farhan Maulana',
                'customer_whatsapp' => '082199887766',
                'customer_email' => 'farhan.m@example.com',
                'device_type' => 'Laptop',
                'device_brand' => 'Acer',
                'device_model' => 'Swift 3 SF314-511',
                'problem_description' => 'Layar bagian tengah berkedip-kedip (flickering) dan muncul bayangan garis horizontal saat kemiringan engsel diubah.',
                'preferred_date' => '2026-11-06',
                'status' => ServiceRequest::STATUS_PENDING,
                'admin_notes' => null,
                'estimated_cost' => 950000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                ],
            ],
            [
                'booking_code' => 'TC-20261104-E518',
                'service_slug' => 'instalasi-ulang-os-optimasi',
                'customer_name' => 'Siti Rahmawati',
                'customer_whatsapp' => '081944332211',
                'customer_email' => 'siti.rahma@example.com',
                'device_type' => 'Laptop',
                'device_brand' => 'HP',
                'device_model' => 'ProBook 440 G8',
                'problem_description' => 'Sering muncul Blue Screen (CRITICAL_PROCESS_DIED) saat membuka aplikasi perkantoran dan browser secara bersamaan.',
                'preferred_date' => '2026-11-06',
                'status' => ServiceRequest::STATUS_PENDING,
                'admin_notes' => null,
                'estimated_cost' => 150000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                ],
            ],
            [
                'booking_code' => 'TC-20261029-F602',
                'service_slug' => 'perbaikan-keyboard-engsel-laptop',
                'customer_name' => 'Hendra Wijaya',
                'customer_whatsapp' => '081277665544',
                'customer_email' => null,
                'device_type' => 'Laptop',
                'device_brand' => 'MSI',
                'device_model' => 'Modern 14 B11MOU',
                'problem_description' => 'Beberapa tombol huruf di baris tengah tidak merespons ketika ditekan.',
                'preferred_date' => '2026-10-30',
                'status' => ServiceRequest::STATUS_CANCELLED,
                'admin_notes' => 'Dibatalkan atas permintaan pelanggan karena unit masih dalam masa klaim garansi resmi distributor.',
                'estimated_cost' => 350000,
                'histories' => [
                    ['previous_status' => null, 'new_status' => 'Pending', 'changed_by' => null, 'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui website TechCare.'],
                    ['previous_status' => 'Pending', 'new_status' => 'Cancelled', 'changed_by' => $admin->id, 'note' => 'Pelanggan menginformasikan bahwa kartu garansi resmi masih aktif dan diarahkan ke service center resmi.'],
                ],
            ],
        ];

        foreach ($requestsData as $reqData) {
            $service = $services[$reqData['service_slug']];
            $histories = $reqData['histories'];
            unset($reqData['service_slug'], $reqData['histories']);
            $reqData['service_id'] = $service->id;

            $serviceRequest = ServiceRequest::updateOrCreate(
                ['booking_code' => $reqData['booking_code']],
                $reqData
            );

            if ($serviceRequest->statusHistories()->count() === 0) {
                foreach ($histories as $idx => $hist) {
                    ServiceRequestStatusHistory::create([
                        'service_request_id' => $serviceRequest->id,
                        'changed_by_user_id' => $hist['changed_by'],
                        'previous_status' => $hist['previous_status'],
                        'new_status' => $hist['new_status'],
                        'note' => $hist['note'],
                        'created_at' => now()->subDays(5 - $idx),
                        'updated_at' => now()->subDays(5 - $idx),
                    ]);
                }
            }
        }
    }
}
