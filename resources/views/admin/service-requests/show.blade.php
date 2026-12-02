@extends('layouts.admin')

@section('title', 'Detail Permintaan #' . $serviceRequest->booking_code)
@section('page_heading', 'Detail Permintaan Servis #' . $serviceRequest->booking_code)

@section('content')
    <div style="margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <a href="{{ route('admin.service-requests.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Permintaan</a>
        <div style="display: flex; gap: 0.65rem;">
            <a href="{{ route('booking.confirmation', $serviceRequest->booking_code) }}" class="btn btn-outline btn-sm" target="_blank">
                Lihat Halaman Konfirmasi Pelanggan &nearr;
            </a>
            <form
                action="{{ route('admin.service-requests.destroy', $serviceRequest) }}"
                method="POST"
                data-confirm="Apakah Anda yakin ingin menghapus data permintaan #{{ $serviceRequest->booking_code }} secara permanen?"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus Data Permintaan</button>
            </form>
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns: 1.35fr 1fr; gap: 2rem; align-items: start;">
        <!-- Kolom Kiri: Data Lengkap Pelanggan, Perangkat & Riwayat Status -->
        <div>
            <div class="form-card" style="margin-bottom: 1.75rem;">
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-light); margin-bottom: 1.25rem;">
                    <div>
                        <span style="font-size: 0.74rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Kode Booking</span>
                        <h2 style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 800;">{{ $serviceRequest->booking_code }}</h2>
                    </div>
                    <span
                        class="badge {{ $serviceRequest->status_badge_class }} {{ session('success') ? 'is-status-just-updated' : '' }}"
                        data-booking-status-badge
                        data-initial-status="{{ $serviceRequest->status }}"
                        style="font-size: 0.85rem; padding: 0.45rem 0.9rem;"
                    >
                        {{ $serviceRequest->status_label }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <tbody>
                            <tr>
                                <th scope="row" style="width: 35%;">Nama Pelanggan</th>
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
                                    <strong style="margin-left: 0.35rem;">{{ $serviceRequest->device_brand }} — {{ $serviceRequest->device_model }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Layanan yang Dipilih</th>
                                <td>
                                    <strong>{{ $serviceRequest->service->name }}</strong>
                                    <div style="font-size: 0.78rem; color: var(--text-muted);">
                                        Kategori: {{ $serviceRequest->service->category->name ?? '-' }} &bull; Rentang Standar: {{ $serviceRequest->service->formatted_price }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Estimasi Biaya Tercatat</th>
                                <td>
                                    @if ($serviceRequest->estimated_cost)
                                        <strong>Rp {{ number_format((float) $serviceRequest->estimated_cost, 0, ',', '.') }}</strong>
                                    @else
                                        <span>Belum ditentukan</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Tanggal Servis Diinginkan</th>
                                <td>{{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('d M Y') : 'Fleksibel' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Waktu Pendaftaran</th>
                                <td>{{ $serviceRequest->created_at?->format('d M Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <th scope="row">Deskripsi Keluhan</th>
                                <td style="white-space: pre-line;">{{ $serviceRequest->problem_description }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Catatan Admin Saat Ini</th>
                                <td><strong>{{ $serviceRequest->admin_notes ?: '-' }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Perubahan Status -->
            <div class="form-card">
                <span class="eyebrow">Audit Trail</span>
                <h2 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.25rem;">
                    Riwayat Perubahan Status ({{ $serviceRequest->statusHistories->count() }})
                </h2>

                <div class="timeline">
                    @foreach ($serviceRequest->statusHistories as $history)
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <div style="font-size: 0.76rem; color: var(--text-muted); margin-bottom: 0.2rem;">
                                {{ $history->created_at?->format('d M Y, H:i') }} WIB
                                &bull; Dicatat oleh: <strong>{{ $history->changedBy->name ?? 'Pelanggan / Sistem' }}</strong>
                            </div>
                            <div style="font-weight: 700; font-size: 0.92rem; margin-bottom: 0.25rem;">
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
            </div>
        </div>

        <!-- Kolom Kanan: Form Pembaruan Status & Catatan Admin -->
        <aside class="form-card" style="position: sticky; top: 24px;">
            <span class="eyebrow">Tindakan Admin</span>
            <h2 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.15rem;">Perbarui Status &amp; Catatan</h2>

            <form action="{{ route('admin.service-requests.update-status', $serviceRequest) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.45rem;">
                        <label for="status" class="form-label" style="margin-bottom: 0;">Status Permintaan Servis <span class="required">*</span></label>
                        <span class="badge {{ $serviceRequest->status_badge_class }}" data-status-preview-pill style="font-size: 0.7rem;">
                            {{ $serviceRequest->status }}
                        </span>
                    </div>
                    <select id="status" name="status" class="form-control" data-status-select required>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $serviceRequest->status) === $st)>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="estimated_cost" class="form-label">Estimasi Biaya Servis (Rp)</label>
                    <input
                        id="estimated_cost"
                        type="number"
                        name="estimated_cost"
                        value="{{ old('estimated_cost', $serviceRequest->estimated_cost ? (int) $serviceRequest->estimated_cost : '') }}"
                        class="form-control"
                        min="0"
                        step="5000"
                        placeholder="Contoh: 350000"
                    >
                </div>

                <div class="form-group">
                    <label for="admin_notes" class="form-label">Catatan Admin / Teknisi (Tampil di Pelanggan)</label>
                    <textarea
                        id="admin_notes"
                        name="admin_notes"
                        class="form-control"
                        rows="4"
                        placeholder="Tuliskan hasil pemeriksaan fisik, komponen yang diganti, atau jadwal pengambilan..."
                    >{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="history_note" class="form-label">Catatan Log Riwayat Perubahan (Opsional)</label>
                    <input
                        id="history_note"
                        type="text"
                        name="history_note"
                        value="{{ old('history_note') }}"
                        class="form-control"
                        placeholder="Ringkasan aktivitas perubahan status ini..."
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Simpan Perubahan Status
                </button>
            </form>
        </aside>
    </div>
@endsection

