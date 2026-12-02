@extends('layouts.public')

@section('title', 'Konfirmasi Booking #' . $serviceRequest->booking_code . ' — TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('booking.create') }}">Booking Servis</a>
                <span>/</span>
                <span>Konfirmasi #{{ $serviceRequest->booking_code }}</span>
            </nav>
            <span class="badge badge-completed" style="margin-bottom: 0.75rem;">Permintaan Servis Terdaftar di Database</span>
            <h1 class="section-title" style="margin-bottom: 0.5rem;">Konfirmasi <strong>Permintaan Servis Anda</strong></h1>
            <p class="section-desc">Simpan kode booking di bawah ini untuk memantau perkembangan pemeriksaan perangkat Anda.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status" data-alert data-auto-dismiss="7000">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="alert-close-btn" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <div class="grid-2" style="grid-template-columns: 1.4fr 1fr; gap: 2.5rem; align-items: start;">
                <!-- Rincian Permintaan Servis -->
                <div class="form-card">
                    <div style="background: var(--bg-offwhite); border: 1px solid var(--border-strong); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.75rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: var(--text-muted); display: block;">
                                Kode Booking Unik Anda
                            </span>
                            <div style="font-family: var(--font-mono); font-size: 1.85rem; font-weight: 800; color: var(--text-primary); letter-spacing: 0.04em;">
                                {{ $serviceRequest->booking_code }}
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                            <span class="badge {{ $serviceRequest->status_badge_class }}" style="font-size: 0.82rem; padding: 0.4rem 0.85rem;">
                                {{ $serviceRequest->status_label }}
                            </span>
                            <button type="button" class="btn btn-outline btn-sm" data-copy-code="{{ $serviceRequest->booking_code }}">
                                Salin Kode
                            </button>
                        </div>
                    </div>

                    <h2 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">Rincian Data Pelanggan &amp; Perangkat</h2>
                    <div class="table-responsive" style="margin-bottom: 1.75rem;">
                        <table class="data-table">
                            <tbody>
                                <tr>
                                    <th scope="row" style="width: 36%;">Nama Pelanggan</th>
                                    <td><strong>{{ $serviceRequest->customer_name }}</strong></td>
                                </tr>
                                <tr>
                                    <th scope="row">Nomor WhatsApp</th>
                                    <td>{{ $serviceRequest->customer_whatsapp }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Alamat Email</th>
                                    <td>{{ $serviceRequest->customer_email ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Jenis &amp; Seri Perangkat</th>
                                    <td>
                                        <span class="badge badge-neutral">{{ $serviceRequest->device_type }}</span>
                                        <strong style="margin-left: 0.4rem;">{{ $serviceRequest->device_brand }} — {{ $serviceRequest->device_model }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Layanan yang Dipilih</th>
                                    <td>
                                        <strong>{{ $serviceRequest->service->name }}</strong>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">Kategori: {{ $serviceRequest->service->category->name ?? '-' }}</div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Estimasi Biaya Awal</th>
                                    <td>
                                        <strong>{{ $serviceRequest->service->formatted_price }}</strong>
                                        <span style="display: block; font-size: 0.76rem; color: var(--text-muted);">*Dapat disesuaikan setelah pemeriksaan fisik oleh teknisi</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Tanggal Servis Diinginkan</th>
                                    <td>{{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('d M Y') : 'Fleksibel / Menyusul' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Keluhan / Deskripsi Kerusakan</th>
                                    <td style="white-space: pre-line;">{{ $serviceRequest->problem_description }}</td>
                                </tr>
                                @if ($serviceRequest->admin_notes)
                                    <tr>
                                        <th scope="row">Catatan Teknisi / Admin</th>
                                        <td><strong>{{ $serviceRequest->admin_notes }}</strong></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                        <a href="{{ route('booking.track', ['kode' => $serviceRequest->booking_code]) }}" class="btn btn-primary">
                            Buka Halaman Lacak Status
                        </a>
                        <a href="{{ route('services.index') }}" class="btn btn-outline">
                            Kembali ke Daftar Layanan
                        </a>
                    </div>
                </div>

                <!-- Riwayat Status Permintaan Servis -->
                <aside class="form-card">
                    <span class="eyebrow">Log Pelacakan</span>
                    <h2 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.25rem;">Riwayat Status Servis</h2>

                    <div class="timeline">
                        @foreach ($serviceRequest->statusHistories as $history)
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>
                                <div style="font-size: 0.76rem; color: var(--text-muted); margin-bottom: 0.2rem;">
                                    {{ $history->created_at?->format('d M Y, H:i') }} WIB
                                    &bull; Oleh: <strong>{{ $history->changedBy->name ?? 'Pelanggan / Sistem' }}</strong>
                                </div>
                                <div style="font-weight: 700; font-size: 0.92rem; color: var(--text-primary); margin-bottom: 0.25rem;">
                                    @if ($history->previous_status)
                                        {{ $history->previous_status }} &rarr; {{ $history->new_status }}
                                    @else
                                        Status Awal: {{ $history->new_status }}
                                    @endif
                                </div>
                                @if ($history->note)
                                    <p style="font-size: 0.86rem; color: var(--text-secondary); margin: 0;">{{ $history->note }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

