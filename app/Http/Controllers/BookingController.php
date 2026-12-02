<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan Formulir Booking Servis.
     */
    public function create(Request $request): View
    {
        $selectedServiceId = $request->query('service_id');

        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => fn ($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderBy('sort_order')
            ->get();

        $selectedService = null;
        if ($selectedServiceId) {
            $selectedService = Service::where('is_active', true)->find($selectedServiceId);
        }

        return view('public.booking.create', compact('categories', 'selectedService'));
    }

    /**
     * Memvalidasi dan menyimpan Permintaan Servis baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'device_type' => ['required', 'in:Laptop,Komputer'],
            'device_brand' => ['required', 'string', 'max:80'],
            'device_model' => ['required', 'string', 'max:120'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'problem_description' => ['required', 'string', 'min:10', 'max:2000'],
            'preferred_date' => ['nullable', 'date'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_name.min' => 'Nama pelanggan minimal terdiri dari 3 karakter.',
            'customer_whatsapp.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi jadwal.',
            'customer_whatsapp.min' => 'Nomor WhatsApp minimal terdiri dari 9 digit.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka atau tanda tambah (+).',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'device_type.required' => 'Silakan pilih jenis perangkat (Laptop atau Komputer).',
            'device_type.in' => 'Jenis perangkat harus berupa Laptop atau Komputer.',
            'device_brand.required' => 'Merek perangkat wajib diisi (contoh: ASUS, Lenovo, Dell, Rakitan).',
            'device_model.required' => 'Model atau seri perangkat wajib diisi.',
            'service_id.required' => 'Silakan pilih layanan servis yang diinginkan.',
            'service_id.exists' => 'Layanan servis yang dipilih tidak ditemukan.',
            'problem_description.required' => 'Deskripsi kerusakan atau keluhan wajib diisi.',
            'problem_description.min' => 'Jelaskan keluhan perangkat minimal 10 karakter agar teknisi mudah memahami kendala.',
            'preferred_date.date' => 'Format tanggal servis yang diinginkan tidak valid.',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $bookingCode = ServiceRequest::generateUniqueBookingCode();

        $serviceRequest = DB::transaction(function () use ($validated, $service, $bookingCode) {
            $requestRecord = ServiceRequest::create([
                'booking_code' => $bookingCode,
                'service_id' => $service->id,
                'customer_name' => $validated['customer_name'],
                'customer_whatsapp' => $validated['customer_whatsapp'],
                'customer_email' => $validated['customer_email'] ?? null,
                'device_type' => $validated['device_type'],
                'device_brand' => $validated['device_brand'],
                'device_model' => $validated['device_model'],
                'problem_description' => $validated['problem_description'],
                'preferred_date' => $validated['preferred_date'] ?? null,
                'status' => ServiceRequest::STATUS_PENDING,
                'estimated_cost' => $service->estimated_price_min,
            ]);

            ServiceRequestStatusHistory::create([
                'service_request_id' => $requestRecord->id,
                'changed_by_user_id' => null,
                'previous_status' => null,
                'new_status' => ServiceRequest::STATUS_PENDING,
                'note' => 'Permintaan servis berhasil dikirim oleh pelanggan melalui formulir booking TechCare.',
            ]);

            return $requestRecord;
        });

        return redirect()
            ->route('booking.confirmation', $serviceRequest->booking_code)
            ->with('success', 'Permintaan servis Anda berhasil terdaftar! Simpan kode booking di bawah ini.');
    }

    /**
     * Menampilkan Halaman Konfirmasi Booking beserta Kode Booking Unik.
     */
    public function confirmation(string $bookingCode): View
    {
        $serviceRequest = ServiceRequest::with([
            'service.category',
            'statusHistories.changedBy',
        ])
            ->where('booking_code', strtoupper($bookingCode))
            ->firstOrFail();

        return view('public.booking.confirmation', compact('serviceRequest'));
    }

    /**
     * Menampilkan Halaman Lacak Status Booking Servis berdasarkan Kode Booking.
     */
    public function track(Request $request): View
    {
        $bookingCode = strtoupper(trim((string) $request->query('kode', '')));
        $serviceRequest = null;

        if ($bookingCode !== '') {
            $serviceRequest = ServiceRequest::with([
                'service.category',
                'statusHistories.changedBy',
            ])
                ->where('booking_code', $bookingCode)
                ->first();
        }

        return view('public.booking.track', compact('bookingCode', 'serviceRequest'));
    }
}

