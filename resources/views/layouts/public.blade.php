<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            document.querySelector('meta[name="color-scheme"]').content = localStorage.getItem('color-scheme') ?? 'light dark';
        } catch {}
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TechCare | Solusi Perawatan & Perbaikan Komputer Terstandarisasi')</title>
    <meta name="description" content="@yield('meta_description', 'TechCare adalah pusat informasi layanan servis komputer dan laptop profesional: perbaikan motherboard, penggantian layar, perawatan pendingin, upgrade SSD/RAM, dan penyelamatan data.')">

    <!-- Stylesheet Utama TechCare -->
    <link rel="stylesheet" href="{{ asset('css/techcare.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <!-- Navbar Publik (Terinspirasi dari Pages Frontend) -->
    <header class="site-navbar" role="banner">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="TechCare Beranda">
                <strong>tech</strong>care<span class="dot">.</span>
            </a>

            <nav id="primary-nav-links" class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Layanan</a>
                <a href="{{ route('pricing') }}" class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}">Harga</a>
                <a href="{{ route('portfolio.index') }}" class="nav-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Portofolio</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
                <a href="{{ route('booking.track') }}" class="nav-link {{ request()->routeIs('booking.track') ? 'active' : '' }}">Cek Booking</a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="nav-search-btn" data-open-search aria-label="Buka Pencarian Layanan">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <button type="button" class="theme-toggle-btn" data-theme-toggle>
                    <span class="theme-toggle-option if-light">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <span class="sr-only">Beralih ke mode </span><span class="theme-toggle-label">Gelap</span>
                    </span>
                    <span class="theme-toggle-option if-dark">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <span class="sr-only">Beralih ke mode </span><span class="theme-toggle-label">Terang</span>
                    </span>
                </button>
                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">Booking Servis</a>
                <button type="button" id="mobile-menu-toggle" class="mobile-menu-btn" aria-expanded="false" aria-controls="primary-nav-links" aria-label="Buka Menu Navigasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Dialog Pencarian Cepat (<dialog>) -->
    <dialog id="search-dialog" class="search-dialog" aria-labelledby="search-dialog-title">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <h2 id="search-dialog-title" style="font-size: 1.05rem; font-weight: 600;">Cari Layanan, Portofolio, atau Kode Booking</h2>
            <button type="button" data-close-search style="font-size: 0.82rem; color: var(--text-muted); padding: 0.25rem 0.5rem;">Tutup (Esc)</button>
        </div>
        <form action="{{ route('search') }}" method="GET">
            <div class="autocomplete-wrapper" data-autocomplete data-suggestions-url="{{ route('search.suggestions') }}">
                <div class="search-input-group" style="display: flex; gap: 0.65rem;">
                    <div class="search-input-field-wrap">
                        <input
                            id="modal-search-input"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control"
                            placeholder="Ketik kata kunci: motherboard, LCD, SSD, thermal, atau kode TC-..."
                            autocomplete="off"
                            role="combobox"
                            aria-autocomplete="list"
                            aria-expanded="false"
                            aria-controls="modal-search-suggestions"
                            aria-haspopup="listbox"
                            data-autocomplete-input
                            required
                        >
                        <span class="autocomplete-input-spinner" data-autocomplete-spinner hidden aria-hidden="true"></span>
                    </div>
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>

                <div
                    id="modal-search-suggestions"
                    class="autocomplete-dropdown"
                    role="listbox"
                    aria-label="Saran layanan servis"
                    data-autocomplete-dropdown
                    hidden
                ></div>
            </div>
            <span class="form-hint" style="margin-top: 0.65rem;">
                Contoh pencarian: <strong>Repaste Thermal</strong>, <strong>Upgrade SSD NVMe</strong>, <strong>Layar LCD</strong>, atau masukkan kode booking Anda.
            </span>
        </form>
    </dialog>

    <!-- Konten Utama -->
    <main id="main-content" style="flex: 1;">
        @yield('content')
    </main>

    <!-- Footer Publik -->
    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="footer-brand">
                        <strong>tech</strong>care<span style="color: #38bdf8;">.</span>
                    </a>
                    <p style="font-size: 0.9rem; color: #9ca3af; margin-bottom: 1.15rem; max-width: 360px;">
                        Solusi Tepat untuk Perawatan dan Perbaikan Komputer Anda. Pusat diagnostik, perawatan sistem pendingin, perbaikan hardware presisi, serta upgrade performa laptop dan PC.
                    </p>
                    <p style="font-size: 0.78rem; color: #6b7280; background: #1a1f28; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid #262d3a;">
                        Catatan: Seluruh estimasi harga dan informasi kontak pada website ini merupakan data simulasi demonstrasi yang dapat disesuaikan oleh pengelola.
                    </p>
                </div>

                <div>
                    <h3 class="footer-heading">Navigasi</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}">Daftar Layanan</a></li>
                        <li><a href="{{ route('pricing') }}">Daftar Estimasi Harga</a></li>
                        <li><a href="{{ route('portfolio.index') }}">Portofolio Pekerjaan</a></li>
                        <li><a href="{{ route('booking.create') }}">Formulir Booking Servis</a></li>
                        <li><a href="{{ route('booking.track') }}">Cek Status Booking</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Layanan Utama</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('services.index', ['kategori' => 'perbaikan-hardware']) }}">Perbaikan Motherboard &amp; IC</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perbaikan-hardware']) }}">Penggantian Layar LCD/IPS</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perawatan-thermal']) }}">Deep Cleaning &amp; Repaste</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'upgrade-komponen']) }}">Upgrade SSD NVMe &amp; RAM</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'recovery-data-penyimpanan']) }}">Penyelamatan Data (Recovery)</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Workshop &amp; Kontak</h3>
                    <ul class="footer-links" style="font-size: 0.88rem; color: #9ca3af;">
                        <li style="margin-bottom: 0.6rem;">
                            <strong style="color: #e5e7eb; display: block;">Alamat Workshop:</strong>
                            Jl. Teknologi Raya No. 42, Kawasan EduTech, Bandung
                        </li>
                        <li style="margin-bottom: 0.6rem;">
                            <strong style="color: #e5e7eb; display: block;">WhatsApp Konsultasi:</strong>
                            0812-3456-7890
                        </li>
                        <li style="margin-bottom: 0.6rem;">
                            <strong style="color: #e5e7eb; display: block;">Email Layanan:</strong>
                            halo@techcare.id
                        </li>
                        <li>
                            <strong style="color: #e5e7eb; display: block;">Jam Operasional:</strong>
                            Senin – Sabtu, 08.30 – 17.30 WIB
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} TechCare Computer &amp; Laptop Service Information System. Proyek SMK PPLG.</span>
                <div style="display: flex; align-items: center; gap: 1.25rem;">
                    <a href="{{ route('contact') }}" style="color: #9ca3af;">Informasi Kontak</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" style="color: #e5e7eb; font-weight: 600;">... &rarr;</a>
                    @else
                        <a href="{{ route('admin.login') }}" style="color: #9ca3af;">...</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/techcare.js') }}" defer></script>
</body>
</html>

