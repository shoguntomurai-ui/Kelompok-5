<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Beranda) TechCare.
     */
    public function home(): View
    {
        $categories = ServiceCategory::where('is_active', true)
            ->withCount(['services' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        // Menggunakan JOIN eksplisit antara services dan service_categories
        $featuredServices = Service::query()
            ->select([
                'services.*',
                'service_categories.name as category_name',
                'service_categories.slug as category_slug',
            ])
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
            ->where('services.is_active', true)
            ->where('service_categories.is_active', true)
            ->where('services.is_featured', true)
            ->orderBy('service_categories.sort_order')
            ->orderBy('services.id')
            ->take(6)
            ->get();

        $featuredPortfolios = PortfolioItem::with(['service.category'])
            ->where('is_featured', true)
            ->orderByDesc('completed_at')
            ->take(4)
            ->get();

        $stats = [
            'total_services' => Service::where('is_active', true)->count(),
            'total_categories' => ServiceCategory::where('is_active', true)->count(),
            'total_portfolios' => PortfolioItem::count(),
            'completed_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_COMPLETED)->count(),
        ];

        $testimonials = [
            [
                'name' => 'Arif Budiman',
                'role' => 'Arsitek & Pengguna Workstation (Data Simulasi)',
                'device' => 'ASUS ROG Zephyrus G14',
                'quote' => 'Penjelasan diagnostik dari teknisi TechCare sangat transparan. Sebelum komponen diganti, saya diberikan rincian jalur daya yang bermasalah beserta estimasi biayanya.',
            ],
            [
                'name' => 'Clarita Putri',
                'role' => 'Mahasiswa Desain Komunikasi Visual (Data Simulasi)',
                'device' => 'Dell XPS 15 9520',
                'quote' => 'Penggantian panel layar selesai dalam waktu 3 jam dengan akurasi warna yang tetap terjaga untuk kebutuhan desain. Kode booking sangat membantu memantau progres.',
            ],
            [
                'name' => 'Rendra Kusuma',
                'role' => 'Staf IT Operasional (Data Simulasi)',
                'device' => 'PC Desktop Core i7 Workstation',
                'quote' => 'Proses migrasi SSD NVMe berjalan mulus tanpa harus menginstal ulang aplikasi kerja kantor. Suhu komputer juga jauh lebih dingin setelah dilakukan deep cleaning.',
            ],
        ];

        return view('public.home', compact(
            'categories',
            'featuredServices',
            'featuredPortfolios',
            'stats',
            'testimonials'
        ));
    }

    /**
     * Menampilkan Halaman Daftar Layanan beserta fitur pencarian dan filter.
     */
    public function services(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));
        $deviceType = trim((string) $request->query('perangkat', ''));

        $categories = ServiceCategory::where('is_active', true)
            ->withCount(['services' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        // Query menggunakan INNER JOIN antara services dan service_categories dengan parameter binding aman
        $servicesQuery = Service::query()
            ->select([
                'services.*',
                'service_categories.name as category_name',
                'service_categories.slug as category_slug',
            ])
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
            ->where('services.is_active', true)
            ->where('service_categories.is_active', true);

        if ($search !== '') {
            $normalizedSearch = addcslashes(mb_strtolower($search), '%_\\');
            $likePattern = "%{$normalizedSearch}%";

            $servicesQuery->where(function ($q) use ($likePattern) {
                $q->whereRaw('LOWER(services.name) LIKE ?', [$likePattern])
                    ->orWhereRaw('LOWER(services.short_description) LIKE ?', [$likePattern])
                    ->orWhereRaw('LOWER(services.description) LIKE ?', [$likePattern])
                    ->orWhereRaw('LOWER(service_categories.name) LIKE ?', [$likePattern]);
            });
        }

        if ($categorySlug !== '') {
            $servicesQuery->where('service_categories.slug', $categorySlug);
        }

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer'], true)) {
            $servicesQuery->whereIn('services.device_type', [$deviceType, 'Semua']);
        }

        $services = $servicesQuery
            ->orderBy('service_categories.sort_order')
            ->orderBy('services.name')
            ->get();

        return view('public.services.index', compact(
            'categories',
            'services',
            'search',
            'categorySlug',
            'deviceType'
        ));
    }

    /**
     * Menampilkan Halaman Detail Layanan berdasarkan slug.
     */
    public function serviceDetail(string $slug): View
    {
        $service = Service::with([
            'category',
            'portfolioItems' => fn ($q) => $q->orderByDesc('completed_at'),
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedServices = Service::with('category')
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('public.services.show', compact('service', 'relatedServices'));
    }

    /**
     * Menampilkan Halaman Daftar Harga (Estimasi Biaya Servis).
     */
    public function pricing(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));

        $allCategories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categoriesQuery = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['services' => function ($query) use ($search) {
                $query->where('is_active', true)->orderBy('estimated_price_min');
                if ($search !== '') {
                    $query->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('short_description', 'like', "%{$search}%")
                            ->orWhere('device_type', 'like', "%{$search}%");
                    });
                }
            }]);

        if ($categorySlug !== '') {
            $categoriesQuery->where('slug', $categorySlug);
        }

        $categories = $categoriesQuery->get()->filter(function (ServiceCategory $category) use ($search) {
            return $search === '' || $category->services->isNotEmpty();
        });

        return view('public.pricing', compact(
            'categories',
            'allCategories',
            'search',
            'categorySlug'
        ));
    }

    /**
     * Menampilkan Halaman Portofolio Pekerjaan Servis.
     */
    public function portfolio(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $deviceType = trim((string) $request->query('perangkat', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));

        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Menggunakan JOIN 3 tabel: portfolio_items -> services -> service_categories
        $portfolioQuery = PortfolioItem::query()
            ->select([
                'portfolio_items.*',
                'services.name as service_name',
                'services.slug as service_slug',
                'service_categories.name as category_name',
                'service_categories.slug as category_slug',
            ])
            ->join('services', 'portfolio_items.service_id', '=', 'services.id')
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id');

        if ($search !== '') {
            $portfolioQuery->where(function ($q) use ($search) {
                $q->where('portfolio_items.title', 'like', "%{$search}%")
                    ->orWhere('portfolio_items.device_name', 'like', "%{$search}%")
                    ->orWhere('portfolio_items.problem_summary', 'like', "%{$search}%")
                    ->orWhere('portfolio_items.solution_summary', 'like', "%{$search}%")
                    ->orWhere('services.name', 'like', "%{$search}%");
            });
        }

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer'], true)) {
            $portfolioQuery->where('portfolio_items.device_type', $deviceType);
        }

        if ($categorySlug !== '') {
            $portfolioQuery->where('service_categories.slug', $categorySlug);
        }

        $portfolios = $portfolioQuery
            ->orderByDesc('portfolio_items.completed_at')
            ->get();

        return view('public.portfolio.index', compact(
            'portfolios',
            'categories',
            'search',
            'deviceType',
            'categorySlug'
        ));
    }

    /**
     * Menampilkan Halaman Detail Portofolio Pekerjaan.
     */
    public function portfolioDetail(string $slug): View
    {
        $portfolio = PortfolioItem::with(['service.category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPortfolios = PortfolioItem::with(['service.category'])
            ->where('id', '!=', $portfolio->id)
            ->orderByDesc('completed_at')
            ->take(3)
            ->get();

        return view('public.portfolio.show', compact('portfolio', 'relatedPortfolios'));
    }

    /**
     * Menampilkan Halaman Kontak & Informasi Workshop.
     */
    public function contact(): View
    {
        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.contact', compact('categories'));
    }

    /**
     * Menampilkan Hasil Pencarian Terpadu (Layanan, Portofolio, & Kode Booking).
     */
    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $matchedServices = collect();
        $matchedPortfolios = collect();
        $matchedBooking = null;

        if ($query !== '') {
            $normalizedQuery = addcslashes(mb_strtolower($query), '%_\\');
            $likePattern = "%{$normalizedQuery}%";

            $matchedServices = DB::table('services')
                ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
                ->select([
                    'services.*',
                    'service_categories.name as category_name',
                    'service_categories.slug as category_slug',
                ])
                ->where('services.is_active', true)
                ->where('service_categories.is_active', true)
                ->where(function ($q) use ($likePattern) {
                    $q->whereRaw('LOWER(services.name) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(services.short_description) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(services.description) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(service_categories.name) LIKE ?', [$likePattern]);
                })
                ->orderBy('services.name')
                ->get();

            $matchedPortfolios = DB::table('portfolio_items')
                ->join('services', 'portfolio_items.service_id', '=', 'services.id')
                ->select([
                    'portfolio_items.*',
                    'services.name as service_name',
                    'services.slug as service_slug',
                ])
                ->where(function ($q) use ($likePattern) {
                    $q->whereRaw('LOWER(portfolio_items.title) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(portfolio_items.device_name) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(portfolio_items.problem_summary) LIKE ?', [$likePattern])
                        ->orWhereRaw('LOWER(portfolio_items.solution_summary) LIKE ?', [$likePattern]);
                })
                ->orderByDesc('portfolio_items.completed_at')
                ->get();

            $matchedBooking = ServiceRequest::with('service.category')
                ->where('booking_code', strtoupper($query))
                ->first();
        }

        return view('public.search', compact(
            'query',
            'matchedServices',
            'matchedPortfolios',
            'matchedBooking'
        ));
    }

    /**
     * Endpoint JSON untuk Autocomplete / Live Search Suggestions layanan servis.
     * Mengambil maksimal 8 saran relevan secara dinamis dari tabel services & service_categories.
     */
    public function searchSuggestions(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $deviceType = trim((string) $request->query('perangkat', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'query' => $query,
                'count' => 0,
                'suggestions' => [],
            ]);
        }

        $normalizedQuery = addcslashes(mb_strtolower($query), '%_\\');
        $prefixPattern = "{$normalizedQuery}%";
        $containsPattern = "%{$normalizedQuery}%";

        $servicesQuery = Service::query()
            ->select([
                'services.id',
                'services.name',
                'services.slug',
                'services.short_description',
                'services.device_type',
                'services.estimated_price_min',
                'services.estimated_price_max',
                'services.estimated_duration',
                'service_categories.name as category_name',
            ])
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
            ->where('services.is_active', true)
            ->where('service_categories.is_active', true)
            ->where(function ($q) use ($containsPattern) {
                $q->whereRaw('LOWER(services.name) LIKE ?', [$containsPattern])
                    ->orWhereRaw('LOWER(services.short_description) LIKE ?', [$containsPattern])
                    ->orWhereRaw('LOWER(services.description) LIKE ?', [$containsPattern])
                    ->orWhereRaw('LOWER(service_categories.name) LIKE ?', [$containsPattern]);
            });

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer'], true)) {
            $servicesQuery->whereIn('services.device_type', [$deviceType, 'Semua']);
        }

        $services = $servicesQuery
            ->orderByRaw(
                'CASE
                    WHEN LOWER(services.name) LIKE ? THEN 0
                    WHEN LOWER(services.name) LIKE ? THEN 1
                    WHEN LOWER(services.short_description) LIKE ? THEN 2
                    WHEN LOWER(service_categories.name) LIKE ? THEN 3
                    ELSE 4
                END',
                [$prefixPattern, $containsPattern, $containsPattern, $containsPattern]
            )
            ->orderByDesc('services.is_featured')
            ->orderBy('services.name')
            ->limit(8)
            ->get();

        $suggestions = $services->map(fn (Service $service) => [
            'id' => (int) $service->id,
            'name' => $service->name,
            'slug' => $service->slug,
            'category_name' => $service->category_name,
            'device_type' => $service->device_type,
            'short_description' => $service->short_description,
            'estimated_duration' => $service->estimated_duration,
            'formatted_price' => $service->formatted_price,
            'url' => route('services.show', $service->slug),
        ])->values();

        return response()->json([
            'query' => $query,
            'count' => $suggestions->count(),
            'suggestions' => $suggestions,
        ]);
    }
}

