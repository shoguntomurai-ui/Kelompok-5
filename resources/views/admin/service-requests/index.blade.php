@extends('layouts.admin')

@section('title', 'Manajemen Permintaan Servis')
@section('page_heading', 'Manajemen Permintaan Servis (Booking)')

@section('content')
    <!-- Filter Cepat Berdasarkan Status -->
    <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-bottom: 1.25rem;">
        <a
            href="{{ route('admin.service-requests.index') }}"
            class="badge {{ $statusFilter === '' ? 'badge-confirmed' : 'badge-neutral' }}"
            style="padding: 0.45rem 0.9rem; font-size: 0.78rem;"
        >
            Semua Status ({{ $statusCounts['all'] }})
        </a>
        @foreach (['Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled'] as $st)
            <a
                href="{{ route('admin.service-requests.index', ['status' => $st, 'q' => $search, 'device_type' => $deviceType]) }}"
                class="badge {{ $statusFilter === $st ? 'badge-confirmed' : 'badge-neutral' }}"
                style="padding: 0.45rem 0.9rem; font-size: 0.78rem;"
            >
                {{ $st }} ({{ $statusCounts[$st] ?? 0 }})
            </a>
        @endforeach
    </div>

    <!-- Form Pencarian & Filter Permintaan Servis -->
    <div class="form-card" style="padding: 1.25rem; margin-bottom: 1.5rem;">
        <form action="{{ route('admin.service-requests.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end;">
            <div style="flex: 1; min-width: 240px;">
                <label for="sr-q" class="form-label">Cari Kode Booking / Pelanggan / Merek Perangkat</label>
                <input
                    id="sr-q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Contoh: TC-20261101-A101, Dimas, ASUS, Lenovo..."
                >
            </div>

            <div style="min-width: 185px;">
                <label for="sr-status" class="form-label">Filter Status</label>
                <select id="sr-status" name="status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\ServiceRequest::STATUSES as $statusOption)
                        <option value="{{ $statusOption }}" @selected($statusFilter === $statusOption)>{{ $statusOption }}</option>
                    @endforeach
                </select>
            </div>

            <div style="min-width: 165px;">
                <label for="sr-device" class="form-label">Jenis Perangkat</label>
                <select id="sr-device" name="device_type" class="form-control">
                    <option value="">Semua Perangkat</option>
                    <option value="Laptop" @selected($deviceType === 'Laptop')>Laptop</option>
                    <option value="Komputer" @selected($deviceType === 'Komputer')>Komputer</option>
                </select>
            </div>

            <div style="display: flex; gap: 0.45rem;">
                <button type="submit" class="btn btn-primary" style="height: 43px;">Terapkan Filter</button>
                @if ($search !== '' || $statusFilter !== '' || $deviceType !== '')
                    <a href="{{ route('admin.service-requests.index') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Permintaan Servis -->
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Kode Booking</th>
                    <th scope="col">Pelanggan &amp; Kontak</th>
                    <th scope="col">Perangkat</th>
                    <th scope="col">Layanan &amp; Kategori</th>
                    <th scope="col">Tanggal Servis</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($serviceRequests as $req)
                    <tr>
                        <td style="font-family: var(--font-mono); font-weight: 700; white-space: nowrap;">
                            <a href="{{ route('admin.service-requests.show', $req) }}" style="color: var(--accent-slate);">
                                {{ $req->booking_code }}
                            </a>
                        </td>
                        <td>
                            <strong>{{ $req->customer_name }}</strong>
                            <div style="font-size: 0.78rem; color: var(--text-muted);">WA: {{ $req->customer_whatsapp }}</div>
                        </td>
                        <td>
                            <span class="badge badge-neutral">{{ $req->device_type }}</span>
                            <div style="font-size: 0.82rem; margin-top: 0.15rem;">{{ $req->device_brand }} — {{ $req->device_model }}</div>
                        </td>
                        <td>
                            <strong>{{ $req->service_name }}</strong>
                            <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $req->category_name }}</div>
                        </td>
                        <td style="white-space: nowrap; font-size: 0.85rem;">
                            {{ $req->preferred_date ? $req->preferred_date->format('d M Y') : 'Fleksibel' }}
                        </td>
                        <td>
                            <span class="badge {{ $req->status_badge_class }}">{{ $req->status }}</span>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 0.45rem;">
                                <a href="{{ route('admin.service-requests.show', $req) }}" class="btn btn-primary btn-sm">Detail / Status</a>
                                <form
                                    action="{{ route('admin.service-requests.destroy', $req) }}"
                                    method="POST"
                                    data-confirm="Hapus permintaan servis #{{ $req->booking_code }} atas nama {{ $req->customer_name }}?"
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
                            Tidak ada permintaan servis yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

