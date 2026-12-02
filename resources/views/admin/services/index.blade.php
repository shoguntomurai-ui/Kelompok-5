@extends('layouts.admin')

@section('title', 'Manajemen Layanan Servis')
@section('page_heading', 'Manajemen Layanan Servis')

@section('content')
    <div class="form-card" style="padding: 1.25rem; margin-bottom: 1.5rem;">
        <form action="{{ route('admin.services.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end; justify-content: space-between;">
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; flex: 1;">
                <div style="flex: 1; min-width: 220px;">
                    <label for="svc-q" class="form-label">Cari Layanan</label>
                    <input id="svc-q" type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Nama atau deskripsi layanan...">
                </div>

                <div style="min-width: 210px;">
                    <label for="svc-cat" class="form-label">Kategori</label>
                    <select id="svc-cat" name="category_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="min-width: 160px;">
                    <label for="svc-dev" class="form-label">Perangkat</label>
                    <select id="svc-dev" name="device_type" class="form-control">
                        <option value="">Semua</option>
                        <option value="Laptop" @selected($deviceType === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected($deviceType === 'Komputer')>Komputer</option>
                        <option value="Semua" @selected($deviceType === 'Semua')>Semua Perangkat</option>
                    </select>
                </div>

                <div style="align-self: flex-end; display: flex; gap: 0.45rem;">
                    <button type="submit" class="btn btn-outline" style="height: 43px;">Filter</button>
                    @if ($search !== '' || $categoryId || $deviceType !== '')
                        <a href="{{ route('admin.services.index') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary" style="height: 43px;">+ Tambah Layanan</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Nama Layanan</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Perangkat</th>
                    <th scope="col">Estimasi Biaya</th>
                    <th scope="col">Durasi</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>
                            <strong>{{ $service->name }}</strong>
                            @if ($service->is_featured)
                                <span class="badge badge-confirmed" style="margin-left: 0.35rem;">Unggulan</span>
                            @endif
                            <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem;">
                                {{ \Illuminate\Support\Str::limit($service->short_description, 75) }}
                            </div>
                        </td>
                        <td>{{ $service->category->name ?? '-' }}</td>
                        <td><span class="badge badge-neutral">{{ $service->device_type }}</span></td>
                        <td style="font-weight: 700; white-space: nowrap;">{{ $service->formatted_price }}</td>
                        <td>{{ $service->estimated_duration }}</td>
                        <td>
                            @if ($service->is_active)
                                <span class="badge badge-completed">Aktif</span>
                            @else
                                <span class="badge badge-cancelled">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 0.45rem;">
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline btn-sm" target="_blank">Lihat</a>
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form
                                    action="{{ route('admin.services.destroy', $service) }}"
                                    method="POST"
                                    data-confirm="Hapus layanan '{{ $service->name }}'?"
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
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                            Belum ada layanan servis yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

