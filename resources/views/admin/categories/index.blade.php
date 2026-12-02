@extends('layouts.admin')

@section('title', 'Manajemen Kategori Layanan')
@section('page_heading', 'Manajemen Kategori Layanan')

@section('content')
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem;">
        <form action="{{ route('admin.categories.index') }}" method="GET" style="display: flex; gap: 0.5rem; flex: 1; max-width: 460px;">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari nama atau deskripsi kategori..."
            >
            <button type="submit" class="btn btn-outline">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori Baru</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Urutan</th>
                    <th scope="col">Nama Kategori &amp; Slug</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Jumlah Layanan</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->sort_order }}</strong></td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            <div style="font-family: var(--font-mono); font-size: 0.76rem; color: var(--text-muted);">{{ $category->slug }}</div>
                        </td>
                        <td style="max-width: 360px; font-size: 0.86rem; color: var(--text-secondary);">
                            {{ \Illuminate\Support\Str::limit($category->description, 110) }}
                        </td>
                        <td>
                            <span class="badge badge-neutral">{{ $category->services_count }} Layanan</span>
                        </td>
                        <td>
                            @if ($category->is_active)
                                <span class="badge badge-completed">Aktif</span>
                            @else
                                <span class="badge badge-cancelled">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 0.45rem;">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form
                                    action="{{ route('admin.categories.destroy', $category) }}"
                                    method="POST"
                                    data-confirm="Hapus kategori '{{ $category->name }}'?"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                            Belum ada data kategori layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

