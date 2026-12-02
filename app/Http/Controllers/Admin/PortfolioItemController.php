<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioItemController extends Controller
{
    /**
     * Menampilkan daftar portofolio pada dashboard admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $serviceId = $request->query('service_id');
        $deviceType = trim((string) $request->query('device_type', ''));

        $services = Service::orderBy('name')->get();

        $portfoliosQuery = PortfolioItem::with(['service.category'])
            ->orderByDesc('completed_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $portfoliosQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('device_name', 'like', "%{$search}%")
                    ->orWhere('problem_summary', 'like', "%{$search}%")
                    ->orWhere('solution_summary', 'like', "%{$search}%");
            });
        }

        if ($serviceId) {
            $portfoliosQuery->where('service_id', $serviceId);
        }

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer'], true)) {
            $portfoliosQuery->where('device_type', $deviceType);
        }

        $portfolios = $portfoliosQuery->get();

        return view('admin.portfolios.index', compact(
            'portfolios',
            'services',
            'search',
            'serviceId',
            'deviceType'
        ));
    }

    /**
     * Menampilkan form tambah portofolio baru.
     */
    public function create(): View
    {
        $services = Service::with('category')->orderBy('name')->get();

        return view('admin.portfolios.create', compact('services'));
    }

    /**
     * Menyimpan portofolio baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:portfolio_items,slug'],
            'device_name' => ['required', 'string', 'max:120'],
            'device_type' => ['required', 'in:Laptop,Komputer'],
            'problem_summary' => ['required', 'string', 'min:10'],
            'solution_summary' => ['required', 'string', 'min:10'],
            'technician_note' => ['nullable', 'string'],
            'completion_duration' => ['nullable', 'string', 'max:80'],
            'completed_at' => ['required', 'date'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ], [
            'service_id.required' => 'Layanan terkait wajib dipilih.',
            'title.required' => 'Judul portofolio wajib diisi.',
            'device_name.required' => 'Nama/seri perangkat wajib diisi.',
            'problem_summary.required' => 'Ringkasan keluhan/kerusakan wajib diisi.',
            'solution_summary.required' => 'Ringkasan solusi perbaikan wajib diisi.',
            'completed_at.required' => 'Tanggal selesai pengerjaan wajib diisi.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        if (PortfolioItem::where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        PortfolioItem::create([
            'service_id' => $validated['service_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'device_name' => $validated['device_name'],
            'device_type' => $validated['device_type'],
            'problem_summary' => $validated['problem_summary'],
            'solution_summary' => $validated['solution_summary'],
            'technician_note' => $validated['technician_note'] ?? null,
            'completion_duration' => $validated['completion_duration'] ?? null,
            'completed_at' => $validated['completed_at'],
            'image_path' => $validated['image_path'] ?: '/images/portfolio-motherboard.svg',
            'is_featured' => $request->boolean('is_featured', true),
        ]);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Data portofolio pekerjaan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit portofolio.
     */
    public function edit(PortfolioItem $portfolio): View
    {
        $services = Service::with('category')->orderBy('name')->get();

        return view('admin.portfolios.edit', compact('portfolio', 'services'));
    }

    /**
     * Memperbarui data portofolio di database.
     */
    public function update(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                Rule::unique('portfolio_items', 'slug')->ignore($portfolio->id),
            ],
            'device_name' => ['required', 'string', 'max:120'],
            'device_type' => ['required', 'in:Laptop,Komputer'],
            'problem_summary' => ['required', 'string', 'min:10'],
            'solution_summary' => ['required', 'string', 'min:10'],
            'technician_note' => ['nullable', 'string'],
            'completion_duration' => ['nullable', 'string', 'max:80'],
            'completed_at' => ['required', 'date'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ], [
            'service_id.required' => 'Layanan terkait wajib dipilih.',
            'title.required' => 'Judul portofolio wajib diisi.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        if (PortfolioItem::where('slug', $slug)->where('id', '!=', $portfolio->id)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        $portfolio->update([
            'service_id' => $validated['service_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'device_name' => $validated['device_name'],
            'device_type' => $validated['device_type'],
            'problem_summary' => $validated['problem_summary'],
            'solution_summary' => $validated['solution_summary'],
            'technician_note' => $validated['technician_note'] ?? null,
            'completion_duration' => $validated['completion_duration'] ?? null,
            'completed_at' => $validated['completed_at'],
            'image_path' => $validated['image_path'] ?: '/images/portfolio-motherboard.svg',
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Data portofolio pekerjaan berhasil diperbarui.');
    }

    /**
     * Menghapus data portofolio dari database.
     */
    public function destroy(PortfolioItem $portfolio): RedirectResponse
    {
        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Data portofolio berhasil dihapus.');
    }
}

