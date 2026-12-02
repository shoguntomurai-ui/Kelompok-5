@extends('layouts.public')

@section('title', $service->name . ' — Detail Layanan TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('services.index') }}">Layanan</a>
                <span>/</span>
                <a href="{{ route('services.index', ['kategori' => $service->category->slug]) }}">{{ $service->category->name }}</a>
                <span>/</span>
                <span>{{ $service->name }}</span>
            </nav>
            <div style="display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: center; margin-bottom: 0.85rem;">
                <span class="badge badge-confirmed">{{ $service->category->name }}</span>
                <span class="badge badge-neutral">Perangkat: {{ $service->device_type }}</span>
                @if ($service->warranty_period)
                    <span class="badge badge-completed">Garansi: {{ $service->warranty_period }}</span>
                @endif
            </div>
            <h1 class="section-title" style="margin-bottom: 0.65rem;"><strong>{{ $service->name }}</strong></h1>
            <p class="section-desc" style="max-width: 720px;">{{ $service->short_description }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-2" style="grid-template-columns: 1.6fr 1fr; gap: 2.75rem; align-items: start;">
                <!-- Kolom Kiri: Deskripsi Teknis & Studi Kasus Terkait -->
                <div>
                    <div class="card" style="margin-bottom: 2.25rem;">
                        <div class="card-media">
                            <img src="{{ asset($service->image_path ?: 'images/service-hardware.svg') }}" alt="{{ $service->name }}">
                        </div>
                        <div class="card-body">
                            <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Rincian Teknis &amp; Prosedur Pengerjaan</h2>
                            <div style="font-size: 0.96rem; color: var(--text-secondary); line-height: 1.8; white-space: pre-line;">{{ $service->description }}</div>
                        </div>
                    </div>

                    @if ($service->portfolioItems->isNotEmpty())
                        <div>
                            <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.25rem;">
                                Portofolio Pengerjaan Layanan Ini ({{ $service->portfolioItems->count() }})
                            </h2>
                            <div class="grid-2">
                                @foreach ($service->portfolioItems as $item)
                                    <article class="card">
                                        <div class="card-body">
                                            <div class="card-meta">
                                                <span>{{ $item->device_name }}</span>
                                                <span class="badge badge-neutral">{{ $item->device_type }}</span>
                                            </div>
                                            <h3 class="card-title" style="font-size: 1.02rem;">
                                                <a href="{{ route('portfolio.show', $item->slug) }}">{{ $item->title }}</a>
                                            </h3>
                                            <p class="card-text" style="font-size: 0.86rem;">
                                                {{ \Illuminate\Support\Str::limit($item->solution_summary, 110) }}
                                            </p>
                                            <div class="card-footer">
                                                <span style="font-size: 0.76rem; color: var(--text-muted);">Selesai {{ $item->completed_at->format('d M Y') }}</span>
                                                <a href="{{ route('portfolio.show', $item->slug) }}" class="btn btn-outline btn-sm">Lihat</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Kartu Estimasi Biaya & Booking Langsung -->
                <aside class="form-card" style="position: sticky; top: 96px;">
                    <span class="eyebrow">Informasi Estimasi</span>
                    <div style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.35rem;">
                        {{ $service->formatted_price }}
                    </div>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                        *Biaya di atas adalah estimasi demonstrasi. Biaya aktual diinformasikan setelah diagnostik fisik perangkat.
                    </p>

                    <div style="border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light); padding-block: 1.15rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.65rem;">
                            <span style="color: var(--text-muted);">Kategori:</span>
                            <strong>{{ $service->category->name }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.65rem;">
                            <span style="color: var(--text-muted);">Dukungan Perangkat:</span>
                            <strong>{{ $service->device_type }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.65rem;">
                            <span style="color: var(--text-muted);">Estimasi Durasi:</span>
                            <strong>{{ $service->estimated_duration }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Masa Garansi:</span>
                            <strong>{{ $service->warranty_period ?: 'Sesuai Jenis Tindakan' }}</strong>
                        </div>
                    </div>

                    <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" class="btn btn-primary btn-lg" style="width: 100%; margin-bottom: 0.75rem;">
                        Booking Layanan Ini Sekarang
                    </a>
                    <a href="{{ route('pricing') }}" class="btn btn-outline" style="width: 100%;">
                        Bandingkan di Tabel Harga
                    </a>
                </aside>
            </div>

            @if ($relatedServices->isNotEmpty())
                <div style="margin-top: 4rem; padding-top: 3rem; border-top: 1px solid var(--border-light);">
                    <h2 style="font-size: 1.35rem; font-weight: 600; margin-bottom: 1.5rem;">Layanan Lain dalam Kategori {{ $service->category->name }}</h2>
                    <div class="grid-3">
                        @foreach ($relatedServices as $related)
                            <article class="card">
                                <div class="card-body">
                                    <div class="card-meta">
                                        <span>{{ $related->category->name }}</span>
                                        <span class="badge badge-neutral">{{ $related->device_type }}</span>
                                    </div>
                                    <h3 class="card-title" style="font-size: 1.05rem;">
                                        <a href="{{ route('services.show', $related->slug) }}">{{ $related->name }}</a>
                                    </h3>
                                    <p class="card-text">{{ $related->short_description }}</p>
                                    <div class="card-footer">
                                        <span class="price-tag">{{ $related->formatted_price }}</span>
                                        <a href="{{ route('services.show', $related->slug) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

