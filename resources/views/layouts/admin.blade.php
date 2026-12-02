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
    <title>@yield('title', 'Dashboard Admin') — TechCare Management</title>

    <link rel="stylesheet" href="{{ asset('css/techcare.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="admin-shell">
        <!-- Sidebar Navigasi Admin -->
        <aside class="admin-sidebar" aria-label="Navigasi Panel Admin">
            <div class="admin-sidebar-header">
                <a href="{{ route('admin.dashboard') }}" style="font-size: 1.25rem; color: #ffffff; letter-spacing: -0.02em;">
                    <strong style="font-weight: 800;">tech</strong>care<span style="color: #38bdf8; font-weight: 800;">.</span>
                    <span style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.12em; color: #94a3b8; display: block; margin-top: 2px;">Admin Workspace</span>
                </a>
            </div>

            <nav class="admin-nav">
                <div class="admin-nav-label">Ringkasan</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>Dashboard Utama</span>
                </a>

                <div class="admin-nav-label">Transaksi &amp; Pelanggan</div>
                <a href="{{ route('admin.service-requests.index') }}" class="admin-nav-link {{ request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">
                    <span>Permintaan Servis</span>
                </a>

                <div class="admin-nav-label">Katalog &amp; Konten</div>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span>Kategori Layanan</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span>Daftar Layanan</span>
                </a>
                <a href="{{ route('admin.portfolios.index') }}" class="admin-nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                    <span>Portofolio Pekerjaan</span>
                </a>

                <div class="admin-nav-label">Akses Cepat</div>
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <span>Lihat Website Publik &nearr;</span>
                </a>
            </nav>

            <div style="padding: 1.15rem 1.25rem; border-top: 1px solid #1f2737; font-size: 0.82rem;">
                <div style="color: #e2e8f0; font-weight: 600; margin-bottom: 0.15rem;">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>
                <div style="color: #64748b; font-size: 0.76rem; margin-bottom: 0.85rem;">
                    {{ auth()->user()->email ?? '' }}
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" style="width: 100%; background: #1e2636; color: #f8fafc; border-color: #334155;">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Utama Admin -->
        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <h1 style="font-size: 1.15rem; font-weight: 600; color: var(--text-primary);">
                        @yield('page_heading', 'Dashboard Admin')
                    </h1>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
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
                    <a href="{{ route('booking.create') }}" class="btn btn-outline btn-sm" target="_blank">Form Booking Publik</a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">+ Tambah Layanan</a>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status" data-alert data-auto-dismiss="6500">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="alert-close-btn" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert" data-alert>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close-btn" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert" data-alert>
                        <div>
                            <strong style="display: block; margin-bottom: 0.35rem;">Mohon periksa kembali input Anda:</strong>
                            <ul style="list-style: disc; padding-left: 1.25rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="alert-close-btn" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Tindakan Admin (<dialog>) -->
    <dialog id="confirm-dialog" class="confirm-dialog" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-desc">
        <div class="confirm-dialog-body">
            <span class="eyebrow" style="color: #dc2626; margin-bottom: 0.35rem;">Konfirmasi Tindakan</span>
            <h2 id="confirm-dialog-title" style="font-size: 1.12rem; font-weight: 600; margin-bottom: 0.5rem;">Konfirmasi Penghapusan Data</h2>
            <p id="confirm-dialog-desc" style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.35rem;">
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </p>
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.65rem;">
                <button type="button" class="btn btn-outline btn-sm" data-confirm-cancel>Batal (Esc)</button>
                <button type="button" class="btn btn-danger btn-sm" data-confirm-accept>Ya, Lanjutkan</button>
            </div>
        </div>
    </dialog>

    <script src="{{ asset('js/techcare.js') }}" defer></script>
</body>
</html>

