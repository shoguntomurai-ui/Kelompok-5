@extends('layouts.public')

@section('title', 'Portofolio Pekerjaan Servis — TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Portofolio</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Portofolio <strong>Pekerjaan Servis</strong></h1>
            <p class="section-desc" style="max-width: 700px;">
                Dokumentasi studi kasus penanganan perangkat pelanggan mulai dari keluhan awal, analisa teknis, hingga hasil akhir pengujian.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <!-- Filter Portofolio -->
            <div class="form-card" style="padding: 1.5rem; margin-bottom: 2.5rem; background: var(--bg-offwhite);">
                <form action="{{ route('portfolio.index') }}" method="GET" style="display: grid; grid-template-columns: 2fr 1.2fr 1fr auto; gap: 1rem; align-items: end;">
                    <div>
                        <label for="port-q" class="form-label">Cari Studi Kasus / Perangkat</label>
                        <input
                            id="port-q"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Contoh: ASUS ROG, Dell XPS, Lenovo Legion, SSD RAW..."
                        >
                    </div>

                    <div>
                        <label for="port-cat" class="form-label">Kategori Layanan</label>
                        <select id="port-cat" name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="port-dev" class="form-label">Jenis Perangkat</label>
                        <select id="port-dev" name="perangkat" class="form-control">
                            <option value="">Semua Perangkat</option>
                            <option value="Laptop" @selected($deviceType === 'Laptop')>Laptop</option>
                            <option value="Komputer" @selected($deviceType === 'Komputer')>Komputer (PC)</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="height: 43px;">Filter</button>
                        @if ($search !== '' || $categorySlug !== '' || $deviceType !== '')
                            <a href="{{ route('portfolio.index') }}" class="btn btn-outline" style="height: 43px;">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($portfolios->isEmpty())
                <div class="empty-state">
                    <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Portofolio Tidak Ditemukan</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">Belum ada dokumentasi pekerjaan yang cocok dengan filter pencarian Anda.</p>
                    <a href="{{ route('portfolio.index') }}" class="btn btn-primary">Lihat Semua Portofolio</a>
                </div>
            @else
                <div class="grid-2">
                    @foreach ($portfolios as $portfolio)
                        <article class="card">
                            <div class="card-media">
                                <img src="{{ asset($portfolio->image_path ?: 'images/portfolio-motherboard.svg') }}" alt="{{ $portfolio->title }}" loading="lazy">
                            </div>
                            <div class="card-body">
                                <div class="card-meta">
                                    <span>{{ $portfolio->category_name }}</span>
                                    <span class="badge badge-neutral">{{ $portfolio->device_type }} &bull; {{ $portfolio->device_name }}</span>
                                </div>
                                <h2 class="card-title">
                                    <a href="{{ route('portfolio.show', $portfolio->slug) }}">{{ $portfolio->title }}</a>
                                </h2>
                                <p class="card-text" style="margin-bottom: 0.75rem;">
                                    <strong>Keluhan Awal:</strong> {{ $portfolio->problem_summary }}
                                </p>
                                <p class="card-text">
                                    <strong>Tindakan Perbaikan:</strong> {{ $portfolio->solution_summary }}
                                </p>
                                <div class="card-footer">
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">
                                        Layanan: <a href="{{ route('services.show', $portfolio->service_slug) }}" style="color: var(--accent-slate); font-weight: 600;">{{ $portfolio->service_name }}</a>
                                    </div>
                                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="btn btn-outline btn-sm">Detail Kasus</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

