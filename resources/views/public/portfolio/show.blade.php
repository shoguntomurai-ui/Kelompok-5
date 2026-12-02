@extends('layouts.public')

@section('title', $portfolio->title . ' — Portofolio TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('portfolio.index') }}">Portofolio</a>
                <span>/</span>
                <span>{{ $portfolio->device_name }}</span>
            </nav>
            <div style="display: flex; flex-wrap: wrap; gap: 0.65rem; margin-bottom: 0.85rem;">
                <span class="badge badge-confirmed">{{ $portfolio->service->category->name ?? 'Layanan Teknis' }}</span>
                <span class="badge badge-neutral">{{ $portfolio->device_type }}</span>
                <span class="badge badge-completed">Selesai {{ $portfolio->completed_at->format('d M Y') }}</span>
            </div>
            <h1 class="section-title" style="margin-bottom: 0.5rem;"><strong>{{ $portfolio->title }}</strong></h1>
            <p class="section-desc">Perangkat: <strong>{{ $portfolio->device_name }}</strong> &bull; Durasi Pengerjaan: <strong>{{ $portfolio->completion_duration ?? '1 - 2 Hari Kerja' }}</strong></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-2" style="grid-template-columns: 1.6fr 1fr; gap: 2.75rem; align-items: start;">
                <div>
                    <div class="card" style="margin-bottom: 2rem;">
                        <div class="card-media">
                            <img src="{{ asset($portfolio->image_path ?: 'images/portfolio-motherboard.svg') }}" alt="{{ $portfolio->title }}">
                        </div>
                        <div class="card-body">
                            <h2 style="font-size: 1.18rem; font-weight: 600; margin-bottom: 0.65rem;">1. Keluhan &amp; Kondisi Awal Perangkat</h2>
                            <p class="card-text" style="font-size: 0.96rem;">{{ $portfolio->problem_summary }}</p>

                            <h2 style="font-size: 1.18rem; font-weight: 600; margin-bottom: 0.65rem;">2. Analisa Diagnostik &amp; Tindakan Perbaikan</h2>
                            <p class="card-text" style="font-size: 0.96rem;">{{ $portfolio->solution_summary }}</p>

                            @if ($portfolio->technician_note)
                                <div style="background: var(--bg-offwhite); border-left: 3px solid var(--accent-slate); padding: 1.15rem 1.25rem; border-radius: 4px; margin-top: 0.5rem;">
                                    <strong style="display: block; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent-slate); margin-bottom: 0.35rem;">
                                        Catatan Pengujian Akhir (QC Teknisi):
                                    </strong>
                                    <p style="font-size: 0.92rem; color: var(--text-primary); margin: 0;">{{ $portfolio->technician_note }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <aside class="form-card" style="position: sticky; top: 96px;">
                    <span class="eyebrow">Layanan Terkait</span>
                    <h2 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 0.5rem;">
                        {{ $portfolio->service->name }}
                    </h2>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
                        {{ $portfolio->service->short_description }}
                    </p>
                    <div style="padding-block: 1rem; border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light); margin-bottom: 1.35rem; font-size: 0.9rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="color: var(--text-muted);">Estimasi Biaya Layanan:</span>
                            <strong>{{ $portfolio->service->formatted_price }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Estimasi Durasi:</span>
                            <strong>{{ $portfolio->service->estimated_duration }}</strong>
                        </div>
                    </div>

                    <p style="font-size: 0.86rem; color: var(--text-secondary); margin-bottom: 1rem;">
                        Mengalami kendala serupa pada perangkat <strong>{{ $portfolio->device_type }}</strong> Anda?
                    </p>
                    <a href="{{ route('booking.create', ['service_id' => $portfolio->service_id]) }}" class="btn btn-primary" style="width: 100%; margin-bottom: 0.65rem;">
                        Booking Layanan Serupa
                    </a>
                    <a href="{{ route('services.show', $portfolio->service->slug) }}" class="btn btn-outline" style="width: 100%;">
                        Lihat Detail Layanan
                    </a>
                </aside>
            </div>
        </div>
    </section>
@endsection

