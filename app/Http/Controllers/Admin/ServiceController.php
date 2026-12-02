<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Menampilkan daftar layanan servis pada dashboard admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $deviceType = trim((string) $request->query('device_type', ''));

        $categories = ServiceCategory::orderBy('sort_order')->get();

        $servicesQuery = Service::with('category')
            ->withCount(['serviceRequests', 'portfolioItems'])
            ->orderByDesc('is_featured')
            ->orderBy('name');

        if ($search !== '') {
            $servicesQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $servicesQuery->where('service_category_id', $categoryId);
        }

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer', 'Semua'], true)) {
            $servicesQuery->where('device_type', $deviceType);
        }

        $services = $servicesQuery->get();

        return view('admin.services.index', compact(
            'services',
            'categories',
            'search',
            'categoryId',
            'deviceType'
        ));
    }

    /**
     * Menampilkan form tambah layanan baru.
     */
    public function create(): View
    {
        $categories = ServiceCategory::orderBy('sort_order')->get();

        return view('admin.services.create', compact('categories'));
    }

    /**
     * Menyimpan layanan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'unique:services,slug'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:15'],
            'device_type' => ['required', 'in:Laptop,Komputer,Semua'],
            'estimated_price_min' => ['required', 'numeric', 'min:0'],
            'estimated_price_max' => ['nullable', 'numeric', 'gte:estimated_price_min'],
            'estimated_duration' => ['required', 'string', 'max:80'],
            'warranty_period' => ['nullable', 'string', 'max:80'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ], [
            'service_category_id.required' => 'Kategori layanan wajib dipilih.',
            'name.required' => 'Nama layanan wajib diisi.',
            'short_description.required' => 'Ringkasan singkat layanan wajib diisi.',
            'description.required' => 'Deskripsi lengkap layanan wajib diisi.',
            'estimated_price_min.required' => 'Estimasi harga minimum wajib diisi.',
            'estimated_price_max.gte' => 'Estimasi harga maksimum harus lebih besar atau sama dengan harga minimum.',
            'estimated_duration.required' => 'Estimasi durasi pengerjaan wajib diisi.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if (Service::where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        Service::create([
            'service_category_id' => $validated['service_category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'device_type' => $validated['device_type'],
            'estimated_price_min' => $validated['estimated_price_min'],
            'estimated_price_max' => $validated['estimated_price_max'] ?? null,
            'estimated_duration' => $validated['estimated_duration'],
            'warranty_period' => $validated['warranty_period'] ?? null,
            'image_path' => $validated['image_path'] ?: '/images/service-hardware.svg',
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan servis baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit layanan.
     */
    public function edit(Service $service): View
    {
        $categories = ServiceCategory::orderBy('sort_order')->get();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Memperbarui data layanan di database.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:170',
                Rule::unique('services', 'slug')->ignore($service->id),
            ],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:15'],
            'device_type' => ['required', 'in:Laptop,Komputer,Semua'],
            'estimated_price_min' => ['required', 'numeric', 'min:0'],
            'estimated_price_max' => ['nullable', 'numeric', 'gte:estimated_price_min'],
            'estimated_duration' => ['required', 'string', 'max:80'],
            'warranty_period' => ['nullable', 'string', 'max:80'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ], [
            'service_category_id.required' => 'Kategori layanan wajib dipilih.',
            'name.required' => 'Nama layanan wajib diisi.',
            'estimated_price_max.gte' => 'Estimasi harga maksimum harus lebih besar atau sama dengan harga minimum.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        $service->update([
            'service_category_id' => $validated['service_category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'device_type' => $validated['device_type'],
            'estimated_price_min' => $validated['estimated_price_min'],
            'estimated_price_max' => $validated['estimated_price_max'] ?? null,
            'estimated_duration' => $validated['estimated_duration'],
            'warranty_period' => $validated['warranty_period'] ?? null,
            'image_path' => $validated['image_path'] ?: '/images/service-hardware.svg',
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Data layanan servis berhasil diperbarui.');
    }

    /**
     * Menghapus layanan servis jika belum terhubung pada transaksi booking atau portofolio.
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->serviceRequests()->exists() || $service->portfolioItems()->exists()) {
            return redirect()
                ->route('admin.services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah terhubung dengan data permintaan servis atau portofolio.');
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan servis berhasil dihapus.');
    }
}

