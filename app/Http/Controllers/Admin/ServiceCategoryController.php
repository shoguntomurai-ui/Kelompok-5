<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori layanan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $categoriesQuery = ServiceCategory::withCount('services')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($search !== '') {
            $categoriesQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $categoriesQuery->get();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * Menampilkan form tambah kategori layanan.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Menyimpan kategori layanan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:service_categories,slug'],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori layanan wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if (ServiceCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        ServiceCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?: 'cpu',
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori layanan baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form ubah kategori layanan.
     */
    public function edit(ServiceCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Memperbarui data kategori layanan.
     */
    public function update(Request $request, ServiceCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('service_categories', 'slug')->ignore($category->id),
            ],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori layanan wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan oleh kategori lain.',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if (ServiceCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?: 'cpu',
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Data kategori layanan berhasil diperbarui.');
    }

    /**
     * Menghapus kategori layanan jika tidak memiliki layanan terkait.
     */
    public function destroy(ServiceCategory $category): RedirectResponse
    {
        if ($category->services()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki layanan servis yang terhubung.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}

