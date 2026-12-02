<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin lengkap dengan ringkasan statistik dan hasil JOIN.
     */
    public function index(): View
    {
        $metrics = [
            'total_services' => Service::count(),
            'total_categories' => ServiceCategory::count(),
            'total_portfolios' => PortfolioItem::count(),
            'total_requests' => ServiceRequest::count(),
            'pending_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_PENDING)->count(),
            'confirmed_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_CONFIRMED)->count(),
            'in_progress_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_IN_PROGRESS)->count(),
            'completed_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_COMPLETED)->count(),
            'cancelled_requests' => ServiceRequest::where('status', ServiceRequest::STATUS_CANCELLED)->count(),
        ];

        // Query INNER JOIN 3 tabel: service_requests -> services -> service_categories
        $recentRequests = DB::table('service_requests')
            ->join('services', 'service_requests.service_id', '=', 'services.id')
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
            ->select([
                'service_requests.id',
                'service_requests.booking_code',
                'service_requests.customer_name',
                'service_requests.customer_whatsapp',
                'service_requests.device_type',
                'service_requests.device_brand',
                'service_requests.device_model',
                'service_requests.status',
                'service_requests.estimated_cost',
                'service_requests.created_at',
                'services.name as service_name',
                'service_categories.name as category_name',
            ])
            ->orderByDesc('service_requests.created_at')
            ->orderByDesc('service_requests.id')
            ->limit(6)
            ->get();

        // Query JOIN riwayat perubahan status dengan tabel users dan service_requests
        $recentHistories = DB::table('service_request_status_histories as h')
            ->join('service_requests as sr', 'h.service_request_id', '=', 'sr.id')
            ->leftJoin('users as u', 'h.changed_by_user_id', '=', 'u.id')
            ->select([
                'h.id',
                'h.service_request_id',
                'h.previous_status',
                'h.new_status',
                'h.note',
                'h.created_at',
                'sr.booking_code',
                'sr.customer_name',
                'u.name as admin_name',
            ])
            ->orderByDesc('h.created_at')
            ->orderByDesc('h.id')
            ->limit(6)
            ->get();

        // Query agregasi distribusi layanan & permintaan servis per kategori untuk grafik visual
        $categoryDistribution = DB::table('service_categories as sc')
            ->leftJoin('services as s', 's.service_category_id', '=', 'sc.id')
            ->leftJoin('service_requests as sr', 'sr.service_id', '=', 's.id')
            ->select([
                'sc.id',
                'sc.name',
                'sc.slug',
                DB::raw('COUNT(DISTINCT s.id) as services_count'),
                DB::raw('COUNT(DISTINCT sr.id) as requests_count'),
            ])
            ->groupBy('sc.id', 'sc.name', 'sc.slug', 'sc.sort_order')
            ->orderBy('sc.sort_order')
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'recentRequests',
            'recentHistories',
            'categoryDistribution'
        ));
    }
}

