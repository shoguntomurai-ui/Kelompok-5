@extends('layouts.public')

@section('title', 'Daftar Layanan Servis Komputer & Laptop — TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Layanan Servis</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Daftar <strong>Layanan Servis</strong></h1>
            <p class="section-desc" style="max-width: 680px;">
                Temukan layanan perbaikan perangkat keras, perawatan sistem pendingin, upgrade komponen, hingga penyelamatan data untuk laptop dan komputer Anda.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <!-- Form Pencarian dan Filter Layanan -->
            <div class="form-card" style="padding: 1.5rem; margin-bottom: 2.5rem; background: var(--bg-offwhite);">
                <form action="{{ route('services.index') }}" method="GET" style="display: grid; grid-template-columns: 2fr 1.2fr 1fr auto; gap: 1rem; align-items: end;">
                    <div>
                        <label for="filter-q" class="form-label">Cari Nama Layanan / Keluhan</label>
                        <div class="autocomplete-wrapper" data-autocomplete data-suggestions-url="{{ route('search.suggestions') }}">
                            <div class="search-input-field-wrap">
                                <input
                                    id="filter-q"
                                    type="search"
                                    name="q"
                                    value="{{ $search }}"
                                    class="form-control"
                                    placeholder="Contoh: motherboard, LCD, overheat, SSD, Blue Screen..."
                                    autocomplete="off"
                                    role="combobox"
                                    aria-autocomplete="list"
                                    aria-expanded="false"
                                    aria-controls="services-filter-suggestions"
                                    aria-haspopup="listbox"
                                    data-autocomplete-input
                                >
                                <span class="autocomplete-input-spinner" data-autocomplete-spinner hidden aria-hidden="true"></span>
                            </div>
                            <div
                                id="services-filter-suggestions"
                                class="autocomplete-dropdown"
                                role="listbox"
                                aria-label="Saran layanan servis"
                                data-autocomplete-dropdown
                                hidden
                            ></div>
                        </div>
                    </div>

                    <div>
                        <label for="filter-kategori" class="form-label">Kategori Layanan</label>
                        <select id="filter-kategori" name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>
                                    {{ $cat->name }} ({{ $cat->services_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter-perangkat" class="form-label">Jenis Perangkat</label>
                        <select id="filter-perangkat" name="perangkat" class="form-control">
                            <option value="">Semua Perangkat</option>
                            <option value="Laptop" @selected($deviceType === 'Laptop')>Laptop</option>
                            <option value="Komputer" @selected($deviceType === 'Komputer')>Komputer (PC)</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="height: 43px;">Filter</button>
                        @if ($search !== '' || $categorySlug !== '' || $deviceType !== '')
                            <a href="{{ route('services.index') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Navigasi Pill Kategori -->
            <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-bottom: 2.25rem;">
                <a
                    href="{{ route('services.index') }}"
                    class="badge {{ $categorySlug === '' ? 'badge-confirmed' : 'badge-neutral' }}"
                    style="padding: 0.45rem 0.9rem; font-size: 0.78rem;"
                >
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('services.index', ['kategori' => $cat->slug, 'q' => $search, 'perangkat' => $deviceType]) }}"
                        class="badge {{ $categorySlug === $cat->slug ? 'badge-confirmed' : 'badge-neutral' }}"
                        style="padding: 0.45rem 0.9rem; font-size: 0.78rem;"
                    >
                        {{ $cat->name }} ({{ $cat->services_count }})
                    </a>
                @endforeach
            </div>

            @if ($services->isEmpty())
                <div class="empty-state">
                    <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Layanan Tidak Ditemukan</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">
                        Tidak ada layanan yang sesuai dengan kata kunci atau filter yang Anda pilih.
                    </p>
                    <a href="{{ route('services.index') }}" class="btn btn-primary">Tampilkan Semua Layanan</a>
                </div>
            @else
                <div class="grid-3">
                    @foreach ($services as $service)
                        <article class="card">
                            <div class="card-media">
                                <img src="{{ asset($service->image_path ?: 'images/service-hardware.svg') }}" alt="{{ $service->name }}" loading="lazy">
                            </div>
                            <div class="card-body">
                                <div class="card-meta">
                                    <span>{{ $service->category_name }}</span>
                                    <span class="badge badge-neutral">{{ $service->device_type }}</span>
                                </div>
                                <h2 class="card-title">
                                    <a href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a>
                                </h2>
                                <p class="card-text">{{ $service->short_description }}</p>

                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem; display: flex; justify-content: space-between;">
                                    <span>Durasi: <strong>{{ $service->estimated_duration }}</strong></span>
                                    @if ($service->warranty_period)
                                        <span>Garansi: <strong>{{ $service->warranty_period }}</strong></span>
                                    @endif
                                </div>

                                <div class="card-footer">
                                    <div>
                                        <span class="price-label">Estimasi Biaya</span>
                                        <span class="price-tag">{{ $service->formatted_price }}</span>
                                    </div>
                                    <div style="display: flex; gap: 0.45rem;">
                                        <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline btn-sm">Detail</a>
                                        <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" class="btn btn-primary btn-sm">Booking</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

