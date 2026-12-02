@extends('layouts.public')

@section('title', 'Daftar Estimasi Harga Servis Komputer & Laptop | TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Daftar Harga</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Daftar <strong>Estimasi Biaya Servis</strong></h1>
            <p class="section-desc" style="max-width: 720px;">
                Transparansi estimasi biaya pengerjaan untuk berbagai kategori perbaikan perangkat keras, perawatan pendingin, dan optimasi sistem.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="alert alert-info" style="margin-bottom: 2rem;">
                <div>
                    <strong style="color: var(--text-primary); display: block; margin-bottom: 0.2rem;">Informasi Penting Mengenai Estimasi Harga:</strong>
                    <span>Seluruh harga yang tercantum di bawah ini merupakan data simulasi demonstrasi yang dapat disesuaikan oleh pengelola melalui Dashboard Admin. Biaya akhir ditentukan berdasarkan hasil pemeriksaan fisik dan seri suku cadang perangkat Anda.</span>
                </div>
            </div>

            <!-- Filter Pencarian Harga -->
            <div class="form-card" style="padding: 1.35rem; margin-bottom: 2.5rem; background: var(--bg-offwhite);">
                <form action="{{ route('pricing') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: end;">
                    <div style="flex: 1; min-width: 240px;">
                        <label for="pricing-q" class="form-label">Cari Layanan di Tabel Harga</label>
                        <input
                            id="pricing-q"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Ketik nama layanan: contoh LCD, Motherboard, SSD, Repaste..."
                        >
                    </div>
                    <div style="min-width: 240px;">
                        <label for="pricing-cat" class="form-label">Filter Kategori</label>
                        <select id="pricing-cat" name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach ($allCategories as $cat)
                                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="height: 43px;">Tampilkan</button>
                        @if ($search !== '' || $categorySlug !== '')
                            <a href="{{ route('pricing') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($categories->isEmpty())
                <div class="empty-state">
                    <h2 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 0.5rem;">Data Harga Tidak Ditemukan</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">Tidak ada layanan yang cocok dengan pencarian Anda.</p>
                    <a href="{{ route('pricing') }}" class="btn btn-primary">Lihat Semua Daftar Harga</a>
                </div>
            @else
                @foreach ($categories as $category)
                    @if ($category->services->isNotEmpty())
                        <div style="margin-bottom: 3rem;">
                            <div style="margin-bottom: 1.15rem;">
                                <span class="eyebrow" style="margin-bottom: 0.25rem;">Kategori Layanan</span>
                                <h2 style="font-size: 1.4rem; font-weight: 600;">{{ $category->name }}</h2>
                                @if ($category->description)
                                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.25rem;">{{ $category->description }}</p>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Nama Layanan</th>
                                            <th scope="col">Perangkat</th>
                                            <th scope="col">Estimasi Durasi</th>
                                            <th scope="col">Garansi</th>
                                            <th scope="col">Estimasi Biaya</th>
                                            <th scope="col" style="text-align: right;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($category->services as $service)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('services.show', $service->slug) }}" style="font-weight: 600; color: var(--text-primary); display: block;">
                                                        {{ $service->name }}
                                                    </a>
                                                    <span style="font-size: 0.82rem; color: var(--text-muted);">{{ $service->short_description }}</span>
                                                </td>
                                                <td><span class="badge badge-neutral">{{ $service->device_type }}</span></td>
                                                <td>{{ $service->estimated_duration }}</td>
                                                <td>{{ $service->warranty_period ?: '-' }}</td>
                                                <td style="font-weight: 700; white-space: nowrap;">{{ $service->formatted_price }}</td>
                                                <td style="text-align: right; white-space: nowrap;">
                                                    <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" class="btn btn-primary btn-sm">
                                                        Pilih &amp; Booking
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </section>
@endsection

