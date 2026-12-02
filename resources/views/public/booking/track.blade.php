@extends('layouts.public')

@section('title', 'Cek Status Booking Servis — TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Cek Status Booking</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Lacak <strong>Status Permintaan Servis</strong></h1>
            <p class="section-desc" style="max-width: 680px;">
                Masukkan kode booking unik Anda (contoh: <code>TC-20261101-A101</code> atau <code>TC-20261102-B204</code>) untuk melihat perkembangan pengerjaan perangkat.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-card" style="max-width: 720px; margin-bottom: 2.5rem; background: var(--bg-offwhite);">
                <form action="{{ route('booking.track') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.85rem; align-items: end;">
                    <div style="flex: 1; min-width: 240px;">
                        <label for="kode" class="form-label">Masukkan Kode Booking Servis</label>
                        <input
                            id="kode"
                            type="text"
                            name="kode"
                            value="{{ $bookingCode }}"
                            class="form-control"
                            placeholder="Contoh: TC-20261101-A101"
                            style="font-family: var(--font-mono); text-transform: uppercase;"
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-primary" style="height: 43px;">Cek Status</button>
                </form>
                <span class="form-hint" style="margin-top: 0.65rem;">
                    Kode demonstrasi yang tersedia untuk diuji:
                    <a href="{{ route('booking.track', ['kode' => 'TC-20261101-A101']) }}" style="color: var(--accent-slate); font-weight: 600;">TC-20261101-A101</a>,
                    <a href="{{ route('booking.track', ['kode' => 'TC-20261102-B204']) }}" style="color: var(--accent-slate); font-weight: 600;">TC-20261102-B204</a>,
                    <a href="{{ route('booking.track', ['kode' => 'TC-20261103-C309']) }}" style="color: var(--accent-slate); font-weight: 600;">TC-20261103-C309</a>.
                </span>
            </div>

            @if ($bookingCode !== '' && ! $serviceRequest)
                <div class="empty-state">
                    <h2 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 0.5rem;">Kode Booking "{{ $bookingCode }}" Tidak Ditemukan</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">
                        Pastikan penulisan kode booking sudah benar sesuai halaman konfirmasi saat pendaftaran.
                    </p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary">Buat Permintaan Servis Baru</a>
                </div>
            @elseif ($serviceRequest)
                <div class="grid-2" style="grid-template-columns: 1.35fr 1fr; gap: 2.25rem; align-items: start;">
                    <div class="form-card">
                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-light); margin-bottom: 1.25rem;">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em;">Kode Booking</span>
                                <h2 style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 700;">{{ $serviceRequest->booking_code }}</h2>
                            </div>
                            <span class="badge {{ $serviceRequest->status_badge_class }}" style="font-size: 0.84rem; padding: 0.45rem 0.9rem;">
                                {{ $serviceRequest->status_label }}
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <tbody>
                                    <tr>
                                        <th scope="row" style="width: 38%;">Nama Pelanggan</th>
                                        <td><strong>{{ $serviceRequest->customer_name }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Perangkat</th>
                                        <td>{{ $serviceRequest->device_type }} — {{ $serviceRequest->device_brand }} {{ $serviceRequest->device_model }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Layanan</th>
                                        <td>{{ $serviceRequest->service->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Estimasi Biaya</th>
                                        <td>
                                            @if ($serviceRequest->estimated_cost)
                                                <strong>Rp {{ number_format((float) $serviceRequest->estimated_cost, 0, ',', '.') }}</strong>
                                            @else
                                                {{ $serviceRequest->service->formatted_price }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Keluhan</th>
                                        <td>{{ $serviceRequest->problem_description }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Catatan Teknisi / Admin</th>
                                        <td><strong>{{ $serviceRequest->admin_notes ?: 'Sedang menunggu pembaruan catatan dari teknisi.' }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="form-card">
                        <span class="eyebrow">Riwayat Pengerjaan</span>
                        <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.25rem;">Log Status Permintaan</h3>
                        <div class="timeline">
                            @foreach ($serviceRequest->statusHistories as $history)
                                <div class="timeline-item">
                                    <span class="timeline-dot"></span>
                                    <div style="font-size: 0.76rem; color: var(--text-muted); margin-bottom: 0.2rem;">
                                        {{ $history->created_at?->format('d M Y, H:i') }} WIB
                                        &bull; {{ $history->changedBy->name ?? 'Pelanggan / Sistem' }}
                                    </div>
                                    <div style="font-weight: 700; font-size: 0.92rem; margin-bottom: 0.25rem;">
                                        {{ $history->previous_status ? $history->previous_status . ' → ' . $history->new_status : 'Terdaftar: ' . $history->new_status }}
                                    </div>
                                    @if ($history->note)
                                        <p style="font-size: 0.86rem; color: var(--text-secondary); margin: 0;">{{ $history->note }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

