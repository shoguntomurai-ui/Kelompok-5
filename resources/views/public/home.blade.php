@extends('layouts.public')

@section('title', 'TechCare | Pusat Servis & Perawatan Komputer Terstandarisasi')

@section('content')
    <!-- 1. HERO SECTION (Terinspirasi dari Pages Frontend) -->
    <section class="hero-section" aria-label="Hero TechCare">
        <div class="container">
            <div class="hero-content">
                <div class="hero-kicker">
                    <span class="hero-kicker-dot" aria-hidden="true"></span>
                    <span>Computer &amp; Laptop Diagnostic Workshop</span>
                </div>

                <h1 class="hero-title">
                    Solusi Tepat untuk Perawatan dan Perbaikan Komputer Anda.
                </h1>

                <p class="hero-subtitle">
                    Hemat waktu dan biaya dengan penanganan teknisi terstandarisasi. Mulai dari perbaikan motherboard tingkat komponen, pembersihan termal presisi, hingga upgrade performa kerja.
                </p>

                <div class="hero-cta-group">
                    <a href="{{ route('services.index') }}" class="btn btn-primary btn-lg">Lihat Layanan</a>
                    <a href="{{ route('booking.create') }}" class="btn btn-outline btn-lg">Booking Servis</a>
                </div>

                <div>
                    <a href="{{ route('booking.track') }}" class="hero-Watch-link">
                        <span>Lacak Status Permintaan Servis dengan Kode Booking</span>
                    </a>
                </div>

                <p class="hero-caption">
                    Tersedia untuk layanan Laptop, Ultrabook, PC Desktop, dan Workstation. Estimasi harga dapat disesuaikan oleh pengelola.
                </p>
            </div>
        </div>

        <!-- Scroll Indicator di Bagian Bawah (Pages Frontend Style) -->
        <a href="#tentang-techcare" class="hero-scroll-indicator" aria-label="Gulir ke bagian Tentang TechCare">
            <div class="mouse-outline">
                <div class="mouse-wheel"></div>
            </div>
        </a>
    </section>

    <!-- Pencarian Cepat Layanan di Bawah Hero -->
    <section class="section-sm bg-offwhite" style="border-bottom: 1px solid var(--border-light);">
        <div class="container">
            <form action="{{ route('services.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.85rem; align-items: center; justify-content: space-between;">
                <div style="flex: 1; min-width: 240px;">
                    <label for="quick-search" class="form-label" style="margin-bottom: 0.25rem; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted);">
                        Cari Layanan Servis Cepat
                    </label>
                    <div class="autocomplete-wrapper" data-autocomplete data-suggestions-url="{{ route('search.suggestions') }}">
                        <div class="search-input-field-wrap">
                            <input
                                id="quick-search"
                                type="search"
                                name="q"
                                class="form-control"
                                placeholder="Cari keluhan atau layanan: contoh 'mati total', 'layar pecah', 'overheat', 'upgrade SSD'..."
                                autocomplete="off"
                                role="combobox"
                                aria-autocomplete="list"
                                aria-expanded="false"
                                aria-controls="quick-search-suggestions"
                                aria-haspopup="listbox"
                                data-autocomplete-input
                            >
                            <span class="autocomplete-input-spinner" data-autocomplete-spinner hidden aria-hidden="true"></span>
                        </div>
                        <div
                            id="quick-search-suggestions"
                            class="autocomplete-dropdown"
                            role="listbox"
                            aria-label="Saran layanan servis"
                            data-autocomplete-dropdown
                            hidden
                        ></div>
                    </div>
                </div>
                <div style="min-width: 190px;">
                    <label for="quick-device" class="form-label" style="margin-bottom: 0.25rem; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted);">
                        Jenis Perangkat
                    </label>
                    <select id="quick-device" name="perangkat" class="form-control">
                        <option value="">Semua Perangkat</option>
                        <option value="Laptop">Laptop / Notebook</option>
                        <option value="Komputer">Komputer / PC Desktop</option>
                    </select>
                </div>
                <div style="align-self: flex-end;">
                    <button type="submit" class="btn btn-primary" style="height: 44px;">Temukan Solusi</button>
                </div>
            </form>
        </div>
    </section>

    <!-- 2. TENTANG TECHCARE -->
    <section id="tentang-techcare" class="section">
        <div class="container">
            <div class="grid-2" style="align-items: center; gap: 3.5rem;">
                <div>
                    <span class="eyebrow">Tentang TechCare</span>
                    <h2 class="section-title">
                        Pendekatan Teknis yang <strong>Transparan, Terukur, dan Profesional.</strong>
                    </h2>
                    <p class="section-desc" style="margin-bottom: 1.25rem;">
                        <strong>TechCare</strong> hadir sebagai pusat layanan informasi dan perbaikan perangkat komputer serta laptop yang mengutamakan akurasi diagnostik sebelum tindakan perbaikan dilakukan.
                    </p>
                    <p class="section-desc" style="margin-bottom: 1.75rem;">
                        Setiap unit yang masuk dicatat melalui sistem kode booking unik sehingga pelanggan dapat mengetahui rincian kendala, estimasi biaya pengerjaan, hingga riwayat tahapan pemeriksaan oleh teknisi secara jelas.
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; padding-top: 1.25rem; border-top: 1px solid var(--border-light);">
                        <div>
                            <div style="font-size: 1.85rem; font-weight: 700; color: var(--text-primary);" data-countup="{{ (int) $stats['total_services'] }}" data-countup-suffix="+">{{ $stats['total_services'] }}+</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Layanan Spesialis</div>
                        </div>
                        <div>
                            <div style="font-size: 1.85rem; font-weight: 700; color: var(--text-primary);" data-countup="{{ (int) $stats['total_categories'] }}">{{ $stats['total_categories'] }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Kategori Teknis</div>
                        </div>
                        <div>
                            <div style="font-size: 1.85rem; font-weight: 700; color: var(--text-primary);" data-countup="{{ (int) $stats['total_portfolios'] }}" data-countup-suffix="+">{{ $stats['total_portfolios'] }}+</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Studi Kasus Selesai</div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card" style="box-shadow: var(--shadow-md);">
                        <div class="card-media">
                            <img src="{{ asset('images/service-motherboard.svg') }}" alt="Laboratorium Diagnostik TechCare" loading="lazy">
                        </div>
                        <div class="card-body" style="background: var(--bg-offwhite);">
                            <div class="card-meta">
                                <span>Standar Operasional Workshop</span>
                                <span class="badge badge-neutral">Terverifikasi</span>
                            </div>
                            <h3 class="card-title" style="font-size: 1.08rem;">Peralatan Diagnostik Skematik &amp; Kontrol Suhu</h3>
                            <p class="card-text" style="margin-bottom: 0;">
                                Pemeriksaan jalur daya motherboard, pembersihan sistem termal, hingga penyelamatan data dikerjakan di meja kerja antistatis (ESD-Safe) dengan prosedur kontrol kualitas berlapis.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. LAYANAN UNGGULAN -->
    <section class="section bg-offwhite" style="border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.5rem; margin-bottom: 3rem;">
                <div style="max-width: 620px;">
                    <span class="eyebrow">Layanan Unggulan</span>
                    <h2 class="section-title" style="margin-bottom: 0.5rem;">
                        Solusi Perbaikan &amp; Perawatan <strong>Paling Banyak Dibutuhkan</strong>
                    </h2>
                    <p class="section-desc">
                        Pilih layanan sesuai kendala perangkat Anda. Seluruh harga di bawah adalah estimasi demonstrasi yang transparan.
                    </p>
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <a href="{{ route('pricing') }}" class="btn btn-outline">Tabel Harga Lengkap</a>
                    <a href="{{ route('services.index') }}" class="btn btn-primary">Semua Layanan</a>
                </div>
            </div>

            <!-- Filter Cepat Kategori -->
            <div style="display: flex; flex-wrap: wrap; gap: 0.6rem; margin-bottom: 2.25rem;">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('services.index', ['kategori' => $category->slug]) }}"
                        class="badge badge-neutral"
                        style="padding: 0.45rem 0.95rem; font-size: 0.78rem; background: var(--bg-white);"
                    >
                        {{ $category->name }} ({{ $category->services_count }})
                    </a>
                @endforeach
            </div>

            <div class="grid-3">
                @foreach ($featuredServices as $service)
                    <article class="card">
                        <div class="card-media">
                            <img src="{{ asset($service->image_path ?: 'images/service-hardware.svg') }}" alt="{{ $service->name }}" loading="lazy">
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <span>{{ $service->category_name }}</span>
                                <span class="badge badge-neutral">{{ $service->device_type }}</span>
                            </div>
                            <h3 class="card-title">
                                <a href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a>
                            </h3>
                            <p class="card-text">{{ $service->short_description }}</p>
                            <div class="card-footer">
                                <div>
                                    <span class="price-label">Estimasi Biaya</span>
                                    <span class="price-tag">{{ $service->formatted_price }}</span>
                                </div>
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline btn-sm">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. KEUNGGULAN LAYANAN -->
    <section class="section">
        <div class="container">
            <div class="section-header centered">
                <span class="eyebrow">Keunggulan TechCare</span>
                <h2 class="section-title">Mengapa Mempercayakan Perangkat Anda di <strong>TechCare?</strong></h2>
                <p class="section-desc">
                    Kami menggabungkan keahlian teknis perangkat keras dengan sistem informasi pencatatan servis yang rapi dan akuntabel.
                </p>
            </div>

            <div class="grid-4">
                <div class="card" style="padding: 1.75rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--accent-slate); letter-spacing: 0.12em; margin-bottom: 0.85rem;">01 // DIAGNOSTIK</div>
                    <h3 class="card-title" style="font-size: 1.08rem;">Analisa Kerusakan Akurat</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Pemeriksaan menyeluruh menggunakan alat ukur skematik sehingga penggantian suku cadang tepat sasaran tanpa menebak-nebak komponen.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--accent-slate); letter-spacing: 0.12em; margin-bottom: 0.85rem;">02 // TRANSPARANSI</div>
                    <h3 class="card-title" style="font-size: 1.08rem;">Estimasi Biaya di Awal</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Pelanggan mendapatkan informasi rentang biaya servis dan persetujuan tindakan sebelum pengerjaan utama dilakukan oleh teknisi.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--accent-slate); letter-spacing: 0.12em; margin-bottom: 0.85rem;">03 // PRIVASI DATA</div>
                    <h3 class="card-title" style="font-size: 1.08rem;">Keamanan Data Terjaga</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Prosedur kerja yang menghormati privasi dokumen pelanggan serta opsi pencadangan (backup) sebelum tindakan instalasi ulang.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--accent-slate); letter-spacing: 0.12em; margin-bottom: 0.85rem;">04 // GARANSI</div>
                    <h3 class="card-title" style="font-size: 1.08rem;">Garansi Pengerjaan Jelas</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Setiap layanan dilengkapi masa garansi hingga 90 hari sesuai jenis tindakan serta tercatat rapi melalui kode booking Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PROSES SERVIS -->
    <section class="section bg-mist" style="border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
        <div class="container">
            <div class="section-header centered">
                <span class="eyebrow">Alur Pengerjaan</span>
                <h2 class="section-title">4 Tahap Mudah <strong>Proses Servis di TechCare</strong></h2>
                <p class="section-desc">
                    Alur layanan dirancang terstruktur dari pendaftaran permintaan servis daring hingga serah terima perangkat.
                </p>
            </div>

            <div class="grid-4">
                <div class="card" style="padding: 1.75rem; background: var(--bg-white);">
                    <span class="badge badge-confirmed" style="align-self: flex-start; margin-bottom: 1rem;">Tahap 1</span>
                    <h3 class="card-title" style="font-size: 1.08rem;">Booking &amp; Konsultasi</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Isi formulir permintaan servis di website untuk memperoleh <strong>Kode Booking Unik</strong> dan jadwal pemeriksaan perangkat.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem; background: var(--bg-white);">
                    <span class="badge badge-confirmed" style="align-self: flex-start; margin-bottom: 1rem;">Tahap 2</span>
                    <h3 class="card-title" style="font-size: 1.08rem;">Diagnostik Fisik</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Teknisi memeriksa unit secara menyeluruh dan mengonfirmasi detail kerusakan beserta estimasi biaya dan waktu pengerjaan.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem; background: var(--bg-white);">
                    <span class="badge badge-confirmed" style="align-self: flex-start; margin-bottom: 1rem;">Tahap 3</span>
                    <h3 class="card-title" style="font-size: 1.08rem;">Pengerjaan Presisi</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Perbaikan atau perawatan dikerjakan sesuai standar SOP. Status pengerjaan diperbarui secara berkala pada sistem.
                    </p>
                </div>

                <div class="card" style="padding: 1.75rem; background: var(--bg-white);">
                    <span class="badge badge-completed" style="align-self: flex-start; margin-bottom: 1rem;">Tahap 4</span>
                    <h3 class="card-title" style="font-size: 1.08rem;">Uji Kelayakan &amp; Selesai</h3>
                    <p class="card-text" style="margin-bottom: 0;">
                        Perangkat melewati tahapan Quality Control (QC) dan uji beban sebelum diserahkan kembali bersama garansi servis.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PORTOFOLIO PEKERJAAN -->
    <section class="section">
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.5rem; margin-bottom: 3rem;">
                <div style="max-width: 620px;">
                    <span class="eyebrow">Portofolio Pekerjaan</span>
                    <h2 class="section-title" style="margin-bottom: 0.5rem;">
                        Dokumentasi Studi Kasus <strong>Perbaikan Perangkat</strong>
                    </h2>
                    <p class="section-desc">
                        Catatan riwayat penanganan kasus perangkat keras, termal, dan penyelamatan data yang telah diselesaikan di laboratorium TechCare.
                    </p>
                </div>
                <a href="{{ route('portfolio.index') }}" class="btn btn-outline">Lihat Semua Portofolio</a>
            </div>

            <div class="grid-2">
                @foreach ($featuredPortfolios as $portfolio)
                    <article class="card">
                        <div class="card-media">
                            <img src="{{ asset($portfolio->image_path ?: 'images/portfolio-motherboard.svg') }}" alt="{{ $portfolio->title }}" loading="lazy">
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <span>{{ $portfolio->device_name }}</span>
                                <span class="badge badge-neutral">{{ $portfolio->device_type }}</span>
                            </div>
                            <h3 class="card-title">
                                <a href="{{ route('portfolio.show', $portfolio->slug) }}">{{ $portfolio->title }}</a>
                            </h3>
                            <p class="card-text" style="margin-bottom: 0.85rem;">
                                <strong>Keluhan:</strong> {{ \Illuminate\Support\Str::limit($portfolio->problem_summary, 120) }}
                            </p>
                            <p class="card-text">
                                <strong>Tindakan:</strong> {{ \Illuminate\Support\Str::limit($portfolio->solution_summary, 130) }}
                            </p>
                            <div class="card-footer">
                                <span style="font-size: 0.8rem; color: var(--text-muted);">
                                    Durasi: <strong>{{ $portfolio->completion_duration ?? '1-2 Hari' }}</strong> &bull; Selesai {{ $portfolio->completed_at->format('d M Y') }}
                                </span>
                                <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="btn btn-outline btn-sm">Baca Studi Kasus</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. TESTIMONI SIMULASI -->
    <section class="section bg-offwhite" style="border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
        <div class="container">
            <div class="section-header centered">
                <span class="eyebrow">Ulasan Pelanggan (Simulasi)</span>
                <h2 class="section-title">Pengalaman Pengguna Layanan <strong>TechCare</strong></h2>
                <p class="section-desc">
                    Testimoni simulasi berikut menggambarkan standar kepuasan layanan yang kami hadirkan bagi pengguna laptop dan komputer kerja.
                </p>
            </div>

            <div class="grid-3">
                @foreach ($testimonials as $testimonial)
                    <div class="card" style="padding: 1.85rem;">
                        <p class="card-text" style="font-style: italic; color: var(--text-primary); margin-bottom: 1.5rem;">
                            "{{ $testimonial['quote'] }}"
                        </p>
                        <div style="border-top: 1px solid var(--border-subtle); padding-top: 1rem;">
                            <div style="font-weight: 700; font-size: 0.95rem;">{{ $testimonial['name'] }}</div>
                            <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $testimonial['role'] }}</div>
                            <div style="font-size: 0.76rem; color: var(--accent-slate); font-weight: 600; margin-top: 0.25rem;">Perangkat: {{ $testimonial['device'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 8. CALL TO ACTION -->
    <section class="section bg-dark">
        <div class="container">
            <div style="max-width: 760px; margin-inline: auto; text-align: center;">
                <span class="eyebrow" style="color: #38bdf8;">Siap Membantu Perangkat Anda</span>
                <h2 class="section-title" style="color: #ffffff; margin-bottom: 1rem;">
                    Jangan Biarkan Kerusakan Menghambat Produktivitas Anda.
                </h2>
                <p class="section-desc" style="color: #cbd5e1; margin-bottom: 2.25rem;">
                    Kirimkan permintaan servis sekarang dan dapatkan kode booking unik untuk memantau proses pemeriksaan hingga perbaikan selesai.
                </p>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
                    <a href="{{ route('booking.create') }}" class="btn btn-light btn-lg">Isi Formulir Booking Servis</a>
                    <a href="{{ route('pricing') }}" class="btn btn-outline btn-lg" style="background: transparent; color: #ffffff; border-color: #475569;">Lihat Estimasi Biaya</a>
                </div>
            </div>
        </div>
    </section>
@endsection

