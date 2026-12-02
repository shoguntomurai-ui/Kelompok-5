<?php

namespace Tests\Feature;

use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestStatusHistory;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TechCareSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_01_halaman_utama_dapat_dibuka_dan_menampilkan_layanan(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Solusi Tepat untuk Perawatan dan Perbaikan Komputer Anda.');
        $response->assertSee('Servis Motherboard & IC Power Laptop Mati Total');
    }

    public function test_02_seluruh_halaman_navigasi_publik_berfungsi(): void
    {
        $this->get(route('services.index'))->assertStatus(200)->assertSee('Daftar');
        $this->get(route('pricing'))->assertStatus(200)->assertSee('Estimasi Biaya Servis');
        $this->get(route('portfolio.index'))->assertStatus(200)->assertSee('Portofolio');
        $this->get(route('contact'))->assertStatus(200)->assertSee('Workshop TechCare');
        $this->get(route('booking.create'))->assertStatus(200)->assertSee('Permintaan Servis');
        $this->get(route('booking.track'))->assertStatus(200)->assertSee('Status Permintaan Servis');
    }

    public function test_03_daftar_dan_detail_layanan_tampil_dari_database(): void
    {
        $service = Service::where('slug', 'servis-motherboard-ic-power-laptop')->firstOrFail();

        $response = $this->get(route('services.show', $service->slug));

        $response->assertStatus(200);
        $response->assertSee($service->name);
        $response->assertSee($service->category->name);
        $response->assertSee('Booking Layanan Ini Sekarang');
    }

    public function test_04_fitur_pencarian_layanan_dan_global_search_bekerja(): void
    {
        $serviceSearch = $this->get(route('services.index', ['q' => 'Motherboard']));
        $serviceSearch->assertStatus(200);
        $serviceSearch->assertSee('Servis Motherboard & IC Power Laptop Mati Total');

        $globalSearch = $this->get(route('search', ['q' => 'Zephyrus']));
        $globalSearch->assertStatus(200);
        $globalSearch->assertSee('ASUS ROG Zephyrus G14');
    }

    public function test_05_booking_servis_tersimpan_ke_database_dan_membuat_kode_booking_unik(): void
    {
        $service = Service::firstOrFail();

        $payload = [
            'customer_name' => 'Raka Pradipta',
            'customer_whatsapp' => '081299887711',
            'customer_email' => 'raka.pradipta@example.com',
            'device_type' => 'Laptop',
            'device_brand' => 'Lenovo',
            'device_model' => 'ThinkPad X1 Carbon Gen 10',
            'service_id' => $service->id,
            'problem_description' => 'Suhu prosesor cepat naik saat melakukan kompilasi program dan kipas berbunyi keras.',
            'preferred_date' => '2026-11-10',
        ];

        $response = $this->post(route('booking.store'), $payload);

        $createdRequest = ServiceRequest::where('customer_name', 'Raka Pradipta')->first();
        $this->assertNotNull($createdRequest);
        $this->assertStringStartsWith('TC-', $createdRequest->booking_code);
        $this->assertEquals('Pending', $createdRequest->status);

        $response->assertRedirect(route('booking.confirmation', $createdRequest->booking_code));

        // Pastikan halaman konfirmasi menampilkan kode booking unik
        $confirmPage = $this->get(route('booking.confirmation', $createdRequest->booking_code));
        $confirmPage->assertStatus(200);
        $confirmPage->assertSee($createdRequest->booking_code);
        $confirmPage->assertSee('Raka Pradipta');

        // Pastikan riwayat status awal tercatat
        $this->assertDatabaseHas('service_request_status_histories', [
            'service_request_id' => $createdRequest->id,
            'new_status' => 'Pending',
        ]);
    }

    public function test_06_validasi_input_booking_berjalan_dengan_benar(): void
    {
        $response = $this->post(route('booking.store'), [
            'customer_name' => '',
            'customer_whatsapp' => 'abc',
            'device_type' => 'Tablet',
            'problem_description' => 'Pendek',
        ]);

        $response->assertSessionHasErrors([
            'customer_name',
            'customer_whatsapp',
            'device_type',
            'device_brand',
            'device_model',
            'service_id',
            'problem_description',
        ]);
    }

    public function test_07_halaman_admin_tidak_bisa_diakses_tanpa_autentikasi(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.services.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.portfolios.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.service-requests.index'))->assertRedirect(route('admin.login'));
    }

    public function test_08_admin_dapat_login_membuka_dashboard_dan_logout(): void
    {
        $loginResponse = $this->post(route('admin.login.submit'), [
            'email' => 'admin@techcare.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Ringkasan Operasional TechCare');

        $logoutResponse = $this->post(route('admin.logout'));
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_09_crud_kategori_layanan_berfungsi(): void
    {
        $admin = User::where('email', 'admin@techcare.id')->firstOrFail();
        $this->actingAs($admin);

        // CREATE (INSERT)
        $storeResponse = $this->post(route('admin.categories.store'), [
            'name' => 'Perawatan Jaringan & Server',
            'description' => 'Konfigurasi jaringan LAN dan mini server kantor.',
            'sort_order' => 10,
            'is_active' => 1,
        ]);
        $storeResponse->assertRedirect(route('admin.categories.index'));
        $category = ServiceCategory::where('slug', 'perawatan-jaringan-server')->firstOrFail();

        // UPDATE
        $updateResponse = $this->put(route('admin.categories.update', $category), [
            'name' => 'Perawatan Jaringan & Workstation',
            'slug' => 'perawatan-jaringan-workstation',
            'description' => 'Deskripsi diperbarui.',
            'sort_order' => 11,
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('service_categories', [
            'id' => $category->id,
            'name' => 'Perawatan Jaringan & Workstation',
        ]);

        // DELETE
        $deleteResponse = $this->delete(route('admin.categories.destroy', $category));
        $deleteResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('service_categories', ['id' => $category->id]);
    }

    public function test_10_crud_layanan_servis_berfungsi(): void
    {
        $admin = User::where('email', 'admin@techcare.id')->firstOrFail();
        $this->actingAs($admin);
        $category = ServiceCategory::firstOrFail();

        // CREATE (INSERT)
        $this->post(route('admin.services.store'), [
            'service_category_id' => $category->id,
            'name' => 'Kalibrasi Warna Layar Monitor Profesional',
            'short_description' => 'Kalibrasi akurasi warna sRGB dan DCI-P3 menggunakan colorimeter.',
            'description' => 'Layanan kalibrasi profil ICC untuk desainer grafis, fotografer, dan editor video.',
            'device_type' => 'Semua',
            'estimated_price_min' => 200000,
            'estimated_price_max' => 350000,
            'estimated_duration' => '1 – 2 Jam',
            'warranty_period' => '30 Hari',
            'is_featured' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'Kalibrasi Warna Layar Monitor Profesional')->firstOrFail();

        // UPDATE
        $this->put(route('admin.services.update', $service), [
            'service_category_id' => $category->id,
            'name' => 'Kalibrasi Warna Layar & Panel OLED',
            'slug' => $service->slug,
            'short_description' => 'Kalibrasi akurasi warna sRGB.',
            'description' => 'Deskripsi layanan kalibrasi warna diperbarui.',
            'device_type' => 'Laptop',
            'estimated_price_min' => 220000,
            'estimated_price_max' => 400000,
            'estimated_duration' => '2 Jam',
            'warranty_period' => '30 Hari',
            'is_featured' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Kalibrasi Warna Layar & Panel OLED',
            'estimated_price_min' => 220000,
        ]);

        // DELETE
        $this->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_11_crud_portofolio_berfungsi(): void
    {
        $admin = User::where('email', 'admin@techcare.id')->firstOrFail();
        $this->actingAs($admin);
        $service = Service::firstOrFail();

        // CREATE
        $this->post(route('admin.portfolios.store'), [
            'service_id' => $service->id,
            'title' => 'Perbaikan IC Backlight MacBook Pro 14',
            'device_name' => 'MacBook Pro 14 M1 Pro',
            'device_type' => 'Laptop',
            'problem_summary' => 'Layar gelap total namun gambar masih terlihat samar jika disorot lampu.',
            'solution_summary' => 'Penggantian fuse dan driver IC backlight pada jalur layar.',
            'technician_note' => 'Kecerahan kembali normal 100%.',
            'completion_duration' => '2 Hari Kerja',
            'completed_at' => '2026-11-04',
            'is_featured' => 1,
        ])->assertRedirect(route('admin.portfolios.index'));

        $portfolio = PortfolioItem::where('title', 'Perbaikan IC Backlight MacBook Pro 14')->firstOrFail();

        // UPDATE
        $this->put(route('admin.portfolios.update', $portfolio), [
            'service_id' => $service->id,
            'title' => 'Restorasi IC Backlight MacBook Pro 14',
            'slug' => $portfolio->slug,
            'device_name' => 'MacBook Pro 14',
            'device_type' => 'Laptop',
            'problem_summary' => 'Layar gelap.',
            'solution_summary' => 'Perbaikan jalur backlight selesai.',
            'technician_note' => 'Lulus QC.',
            'completion_duration' => '2 Hari',
            'completed_at' => '2026-11-04',
            'is_featured' => 1,
        ])->assertRedirect(route('admin.portfolios.index'));

        $this->assertDatabaseHas('portfolio_items', [
            'id' => $portfolio->id,
            'title' => 'Restorasi IC Backlight MacBook Pro 14',
        ]);

        // DELETE
        $this->delete(route('admin.portfolios.destroy', $portfolio))
            ->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseMissing('portfolio_items', ['id' => $portfolio->id]);
    }

    public function test_12_admin_dapat_memperbarui_status_permintaan_servis_dan_mencatat_riwayat(): void
    {
        $admin = User::where('email', 'admin@techcare.id')->firstOrFail();
        $this->actingAs($admin);

        $serviceRequest = ServiceRequest::where('status', 'Pending')->firstOrFail();

        $this->patch(route('admin.service-requests.update-status', $serviceRequest), [
            'status' => 'In Progress',
            'estimated_cost' => 450000,
            'admin_notes' => 'Unit sedang dalam proses penggantian komponen layar.',
            'history_note' => 'Mulai pengerjaan penggantian panel layar.',
        ])->assertRedirect(route('admin.service-requests.show', $serviceRequest));

        $this->assertDatabaseHas('service_requests', [
            'id' => $serviceRequest->id,
            'status' => 'In Progress',
            'admin_notes' => 'Unit sedang dalam proses penggantian komponen layar.',
        ]);

        $this->assertDatabaseHas('service_request_status_histories', [
            'service_request_id' => $serviceRequest->id,
            'changed_by_user_id' => $admin->id,
            'previous_status' => 'Pending',
            'new_status' => 'In Progress',
            'note' => 'Mulai pengerjaan penggantian panel layar.',
        ]);
    }

    public function test_13_relasi_eloquent_dan_query_join_menghasilkan_data_yang_benar(): void
    {
        $joinedData = DB::table('service_requests as sr')
            ->join('services as s', 'sr.service_id', '=', 's.id')
            ->join('service_categories as sc', 's.service_category_id', '=', 'sc.id')
            ->select([
                'sr.booking_code',
                'sr.customer_name',
                's.name as service_name',
                'sc.name as category_name',
            ])
            ->where('sr.booking_code', 'TC-20261101-A101')
            ->first();

        $this->assertNotNull($joinedData);
        $this->assertEquals('Dimas Anggara', $joinedData->customer_name);
        $this->assertEquals('Servis Motherboard & IC Power Laptop Mati Total', $joinedData->service_name);
        $this->assertEquals('Perbaikan Perangkat Keras (Hardware)', $joinedData->category_name);

        // Uji relasi riwayat status
        $historyCount = ServiceRequestStatusHistory::whereHas('serviceRequest', function ($q) {
            $q->where('booking_code', 'TC-20261101-A101');
        })->count();

        $this->assertGreaterThanOrEqual(4, $historyCount);
    }

    public function test_14_autocomplete_search_suggestions_berfungsi_sesuai_spesifikasi(): void
    {
        // 1. Kurang dari 2 karakter mengembalikan array kosong
        $shortResponse = $this->getJson(route('search.suggestions', ['q' => 'a']));
        $shortResponse->assertStatus(200)
            ->assertJson([
                'query' => 'a',
                'count' => 0,
                'suggestions' => [],
            ]);

        // 2. Mengetik sebagian nama layanan ("motherboard")
        $partialResponse = $this->getJson(route('search.suggestions', ['q' => 'motherboard']));
        $partialResponse->assertStatus(200);
        $this->assertGreaterThanOrEqual(1, $partialResponse->json('count'));
        $this->assertEquals(
            'Servis Motherboard & IC Power Laptop Mati Total',
            $partialResponse->json('suggestions.0.name')
        );
        $this->assertEquals(
            route('services.show', 'servis-motherboard-ic-power-laptop'),
            $partialResponse->json('suggestions.0.url')
        );

        // 3. Pencarian tidak sensitif huruf besar/kecil (case-insensitive)
        $upperResponse = $this->getJson(route('search.suggestions', ['q' => 'MOTHERBOARD']));
        $mixedResponse = $this->getJson(route('search.suggestions', ['q' => 'MoThErBoArD']));
        $this->assertEquals($partialResponse->json('suggestions'), $upperResponse->json('suggestions'));
        $this->assertEquals($partialResponse->json('suggestions'), $mixedResponse->json('suggestions'));

        // 4. Kata kunci yang tidak tersedia mengembalikan suggestions kosong
        $emptyResponse = $this->getJson(route('search.suggestions', ['q' => 'layanan_fiktif_xyz_999']));
        $emptyResponse->assertStatus(200)
            ->assertJson([
                'count' => 0,
                'suggestions' => [],
            ]);

        // 5. Maksimal 8 saran yang dikembalikan meskipun kata kunci cocok ke banyak layanan
        $broadResponse = $this->getJson(route('search.suggestions', ['q' => 'a']));
        $this->assertLessThanOrEqual(8, count($broadResponse->json('suggestions')));
        $broadTwoChars = $this->getJson(route('search.suggestions', ['q' => 'la']));
        $broadTwoChars->assertStatus(200);
        $this->assertLessThanOrEqual(8, count($broadTwoChars->json('suggestions')));
    }
}

