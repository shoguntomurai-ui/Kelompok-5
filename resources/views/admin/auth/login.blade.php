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
    <title>Login Administrator — TechCare</title>

    <link rel="stylesheet" href="{{ asset('css/techcare.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-offwhite" style="justify-content: center; align-items: center; padding: 1.5rem; position: relative;">
    <div style="position: fixed; top: 1.25rem; right: 1.5rem; z-index: 20;">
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
    </div>
    <main style="width: 100%; max-width: 440px;">
        <div style="text-align: center; margin-bottom: 1.75rem;">
            <a href="{{ route('home') }}" class="brand-logo" style="font-size: 1.75rem;">
                <strong>tech</strong>care<span class="dot">.</span>
            </a>
            <p style="font-size: 0.86rem; color: var(--text-secondary); margin-top: 0.35rem;">
                Panel Manajemen Layanan &amp; Permintaan Servis
            </p>
        </div>

        <div class="form-card" style="box-shadow: var(--shadow-md);">
            <h1 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.35rem;">Masuk ke Akun Admin</h1>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                Gunakan kredensial pengelola TechCare untuk mengelola katalog dan antrian servis.
            </p>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email Admin <span class="required">*</span></label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', 'admin@techcare.id') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@techcare.id"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Kata Sandi <span class="required">*</span></label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-group" style="display: flex; align-items: center; justify-content: space-between; font-size: 0.84rem;">
                    <label style="display: inline-flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat sesi masuk saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- <div style="margin-top: 1.35rem; padding-top: 1rem; border-top: 1px solid var(--border-light); font-size: 0.78rem; color: var(--text-muted);">
                <strong>Akun Demo Pengujian:</strong><br>
                Email: <code>admin@techcare.id</code> &bull; Password: <code>password123</code>
            </div> -->
        </div>

        <div style="text-align: center; margin-top: 1.25rem;">
            <a href="{{ route('home') }}" style="font-size: 0.85rem; color: var(--text-secondary);">
                &larr; Kembali ke Halaman Publik TechCare
            </a>
        </div>
    </main>

    <script src="{{ asset('js/techcare.js') }}" defer></script>
</body>
</html>

