@extends('layouts.admin')

@section('title', 'Manajemen Portofolio Pekerjaan')
@section('page_heading', 'Manajemen Portofolio Pekerjaan')

@section('content')
    <div class="form-card" style="padding: 1.25rem; margin-bottom: 1.5rem;">
        <form action="{{ route('admin.portfolios.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end; justify-content: space-between;">
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; flex: 1;">
                <div style="flex: 1; min-width: 220px;">
                    <label for="pf-q" class="form-label">Cari Portofolio</label>
                    <input id="pf-q" type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Judul, perangkat, atau tindakan...">
                </div>

                <div style="min-width: 220px;">
                    <label for="pf-svc" class="form-label">Filter Layanan</label>
                    <select id="pf-svc" name="service_id" class="form-control">
                        <option value="">Semua Layanan</option>
                        @foreach ($services as $svc)
                            <option value="{{ $svc->id }}" @selected((string) $serviceId === (string) $svc->id)>{{ $svc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="min-width: 150px;">
                    <label for="pf-dev" class="form-label">Perangkat</label>
                    <select id="pf-dev" name="device_type" class="form-control">
                        <option value="">Semua</option>
                        <option value="Laptop" @selected($deviceType === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected($deviceType === 'Komputer')>Komputer</option>
                    </select>
                </div>

                <div style="align-self: flex-end; display: flex; gap: 0.45rem;">
                    <button type="submit" class="btn btn-outline" style="height: 43px;">Filter</button>
                    @if ($search !== '' || $serviceId || $deviceType !== '')
                        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary" style="height: 43px;">+ Tambah Portofolio</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Judul Studi Kasus</th>
                    <th scope="col">Perangkat</th>
                    <th scope="col">Layanan Terkait</th>
                    <th scope="col">Tanggal Selesai</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    <tr>
                        <td>
                            <strong>{{ $portfolio->title }}</strong>
                            <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem;">
                                {{ \Illuminate\Support\Str::limit($portfolio->problem_summary, 70) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-neutral">{{ $portfolio->device_type }}</span>
                            <div style="font-size: 0.82rem; margin-top: 0.2rem;">{{ $portfolio->device_name }}</div>
                        </td>
                        <td>{{ $portfolio->service->name ?? '-' }}</td>
                        <td style="white-space: nowrap;">{{ $portfolio->completed_at->format('d M Y') }}</td>
                        <td>
                            @if ($portfolio->is_featured)
                                <span class="badge badge-completed">Tampil di Beranda</span>
                            @else
                                <span class="badge badge-neutral">Standar</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 0.45rem;">
                                <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="btn btn-outline btn-sm" target="_blank">Lihat</a>
                                <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form
                                    action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                    method="POST"
                                    data-confirm="Hapus portofolio '{{ $portfolio->title }}'?"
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
                            Belum ada data portofolio pekerjaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

