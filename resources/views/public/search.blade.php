@extends('layouts.public')

@section('title', 'Hasil Pencarian "' . $query . '" | TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Pencarian</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">
                Hasil Pencarian: <strong>{{ $query !== '' ? '"' . $query . '"' : 'Semua Kata Kunci' }}</strong>
            </h1>
            <form action="{{ route('search') }}" method="GET" style="max-width: 620px; margin-top: 1.25rem;">
                <div class="autocomplete-wrapper" data-autocomplete data-suggestions-url="{{ route('search.suggestions') }}">
                    <div class="search-input-group" style="display: flex; gap: 0.65rem;">
                        <div class="search-input-field-wrap">
                            <input
                                id="page-search-input"
                                type="search"
                                name="q"
                                value="{{ $query }}"
                                class="form-control"
                                placeholder="Ketik nama layanan, keluhan perangkat, atau kode booking..."
                                autocomplete="off"
                                role="combobox"
                                aria-autocomplete="list"
                                aria-expanded="false"
                                aria-controls="page-search-suggestions"
                                aria-haspopup="listbox"
                                data-autocomplete-input
                                required
                            >
                            <span class="autocomplete-input-spinner" data-autocomplete-spinner hidden aria-hidden="true"></span>
                        </div>
                        <button type="submit" class="btn btn-primary">Cari Ulang</button>
                    </div>
                    <div
                        id="page-search-suggestions"
                        class="autocomplete-dropdown"
                        role="listbox"
                        aria-label="Saran layanan servis"
                        data-autocomplete-dropdown
                        hidden
                    ></div>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if ($matchedBooking)
                <div class="form-card" style="margin-bottom: 2.5rem; border-color: var(--accent-slate);">
                    <span class="eyebrow">Kode Booking Ditemukan</span>
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                        <div>
                            <h2 style="font-size: 1.3rem; font-weight: 700;">{{ $matchedBooking->booking_code }} — {{ $matchedBooking->customer_name }}</h2>
                            <p style="font-size: 0.9rem; color: var(--text-secondary);">
                                {{ $matchedBooking->device_type }} {{ $matchedBooking->device_brand }} {{ $matchedBooking->device_model }} &bull; Layanan: {{ $matchedBooking->service->name }}
                            </p>
                        </div>
                        <a href="{{ route('booking.track', ['kode' => $matchedBooking->booking_code]) }}" class="btn btn-primary">
                            Lihat Detail Status Booking
                        </a>
                    </div>
                </div>
            @endif

            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1.25rem;">
                    Layanan Servis yang Cocok ({{ $matchedServices->count() }})
                </h2>

                @if ($matchedServices->isEmpty())
                    <div class="empty-state" style="padding: 2rem;">
                        <p style="color: var(--text-secondary);">Tidak ditemukan layanan servis yang cocok dengan kata kunci <strong>"{{ $query }}"</strong>.</p>
                    </div>
                @else
                    <div class="grid-3">
                        @foreach ($matchedServices as $svc)
                            <article class="card">
                                <div class="card-body">
                                    <div class="card-meta">
                                        <span>{{ $svc->category_name }}</span>
                                        <span class="badge badge-neutral">{{ $svc->device_type }}</span>
                                    </div>
                                    <h3 class="card-title">
                                        <a href="{{ route('services.show', $svc->slug) }}">{{ $svc->name }}</a>
                                    </h3>
                                    <p class="card-text">{{ $svc->short_description }}</p>
                                    <div class="card-footer">
                                        <span class="price-tag">Rp {{ number_format((float) $svc->estimated_price_min, 0, ',', '.') }}</span>
                                        <a href="{{ route('services.show', $svc->slug) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h2 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1.25rem;">
                    Portofolio Pekerjaan yang Cocok ({{ $matchedPortfolios->count() }})
                </h2>

                @if ($matchedPortfolios->isEmpty())
                    <div class="empty-state" style="padding: 2rem;">
                        <p style="color: var(--text-secondary);">Tidak ditemukan studi kasus portofolio yang cocok dengan kata kunci <strong>"{{ $query }}"</strong>.</p>
                    </div>
                @else
                    <div class="grid-2">
                        @foreach ($matchedPortfolios as $port)
                            <article class="card">
                                <div class="card-body">
                                    <div class="card-meta">
                                        <span>{{ $port->device_name }}</span>
                                        <span class="badge badge-neutral">{{ $port->device_type }}</span>
                                    </div>
                                    <h3 class="card-title">
                                        <a href="{{ route('portfolio.show', $port->slug) }}">{{ $port->title }}</a>
                                    </h3>
                                    <p class="card-text">{{ $port->problem_summary }}</p>
                                    <div class="card-footer">
                                        <span style="font-size: 0.8rem; color: var(--text-muted);">Layanan: {{ $port->service_name }}</span>
                                        <a href="{{ route('portfolio.show', $port->slug) }}" class="btn btn-outline btn-sm">Baca Kasus</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

