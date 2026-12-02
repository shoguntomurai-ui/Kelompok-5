@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_heading', 'Ringkasan Operasional TechCare')

@section('content')
    <!-- 7 Statistik Utama Sesuai Spesifikasi Master Prompt (Staggered Entrance & Real DB Count-Up) -->
    <div class="stat-grid" data-reveal-stagger>
        <div class="stat-card" data-reveal-item>
            <div class="stat-label">Total Layanan</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['total_services'] }}">{{ $metrics['total_services'] }}</div>
            <div class="stat-note">Layanan servis terdaftar</div>
        </div>

        <div class="stat-card" data-reveal-item>
            <div class="stat-label">Total Kategori Layanan</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['total_categories'] }}">{{ $metrics['total_categories'] }}</div>
            <div class="stat-note">Kelompok keahlian teknis</div>
        </div>

        <div class="stat-card" data-reveal-item>
            <div class="stat-label">Total Portofolio</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['total_portfolios'] }}">{{ $metrics['total_portfolios'] }}</div>
            <div class="stat-note">Dokumentasi kasus selesai</div>
        </div>

        <div class="stat-card" data-reveal-item>
            <div class="stat-label">Total Permintaan Servis</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['total_requests'] }}">{{ $metrics['total_requests'] }}</div>
            <div class="stat-note">Seluruh transaksi booking</div>
        </div>

        <div class="stat-card" data-reveal-item style="border-left: 4px solid #eab308;">
            <div class="stat-label">Menunggu (Pending)</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['pending_requests'] }}">{{ $metrics['pending_requests'] }}</div>
            <div class="stat-note">Perlu konfirmasi jadwal</div>
        </div>

        <div class="stat-card" data-reveal-item style="border-left: 4px solid #7c3aed;">
            <div class="stat-label">Sedang Dikerjakan</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['in_progress_requests'] }}">{{ $metrics['in_progress_requests'] }}</div>
            <div class="stat-note">+ <span data-countup="{{ (int) $metrics['confirmed_requests'] }}">{{ $metrics['confirmed_requests'] }}</span> Terkonfirmasi</div>
        </div>

        <div class="stat-card" data-reveal-item style="border-left: 4px solid #16a34a;">
            <div class="stat-label">Servis Selesai (Completed)</div>
            <div class="stat-value" data-countup="{{ (int) $metrics['completed_requests'] }}">{{ $metrics['completed_requests'] }}</div>
            <div class="stat-note">Unit selesai diperbaiki</div>
        </div>
    </div>

    <!-- Visualisasi Grafik Operasional (Data Real Database MySQL) -->
    @php
        $totalReqCount = max(1, (int) $metrics['total_requests']);
        $statusChartRows = [
            [
                'label' => 'Pending (Menunggu Konfirmasi)',
                'count' => (int) $metrics['pending_requests'],
                'pct' => round(((int) $metrics['pending_requests'] / $totalReqCount) * 100),
                'color' => '#eab308',
                'badge' => 'badge-pending',
            ],
            [
                'label' => 'Confirmed (Jadwal Terkonfirmasi)',
                'count' => (int) $metrics['confirmed_requests'],
                'pct' => round(((int) $metrics['confirmed_requests'] / $totalReqCount) * 100),
                'color' => '#0284c7',
                'badge' => 'badge-confirmed',
            ],
            [
                'label' => 'In Progress (Sedang Dikerjakan)',
                'count' => (int) $metrics['in_progress_requests'],
                'pct' => round(((int) $metrics['in_progress_requests'] / $totalReqCount) * 100),
                'color' => '#7c3aed',
                'badge' => 'badge-progress',
            ],
            [
                'label' => 'Completed (Selesai Diperbaiki)',
                'count' => (int) $metrics['completed_requests'],
                'pct' => round(((int) $metrics['completed_requests'] / $totalReqCount) * 100),
                'color' => '#16a34a',
                'badge' => 'badge-completed',
            ],
            [
                'label' => 'Cancelled (Dibatalkan)',
                'count' => (int) $metrics['cancelled_requests'],
                'pct' => round(((int) $metrics['cancelled_requests'] / $totalReqCount) * 100),
                'color' => '#dc2626',
                'badge' => 'badge-cancelled',
            ],
        ];

        $maxCatCount = max(
            1,
            (int) ($categoryDistribution ?? collect())->max(fn ($c) => max((int) $c->services_count, (int) $c->requests_count))
        );
    @endphp

    <div class="grid-2 dashboard-charts-grid" style="margin-bottom: 2rem;" data-reveal-stagger>
        <!-- Grafik 1: Distribusi Status Permintaan Servis -->
        <section class="form-card chart-card" style="padding: 1.5rem;" data-reveal-item data-chart-container aria-label="Grafik Distribusi Status Permintaan Servis">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <span class="eyebrow" style="margin-bottom: 0.25rem;">Analitik Status Booking</span>
                    <h2 style="font-size: 1.08rem; font-weight: 600;">Distribusi Status Permintaan Servis</h2>
                </div>
                <span class="badge badge-neutral">{{ $metrics['total_requests'] }} Total Booking</span>
            </div>

            <div class="chart-bar-list" role="list">
                @foreach ($statusChartRows as $idx => $row)
                    <div class="chart-bar-item" role="listitem" tabindex="0">
                        <div class="chart-bar-header">
                            <span class="chart-bar-label">
                                <span class="chart-status-dot" style="background-color: {{ $row['color'] }};" aria-hidden="true"></span>
                                <span>{{ $row['label'] }}</span>
                            </span>
                            <span class="chart-bar-value">
                                <strong data-countup="{{ $row['count'] }}">{{ $row['count'] }}</strong> unit ({{ $row['pct'] }}%)
                            </span>
                        </div>
                        <div class="chart-bar-track" aria-hidden="true">
                            <div
                                class="chart-bar-fill"
                                data-chart-bar
                                style="--bar-scale: {{ max(0.03, $row['pct'] / 100) }}; --bar-delay: {{ $idx * 70 }}ms; background-color: {{ $row['color'] }};"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Grafik 2: Distribusi Layanan & Permintaan per Kategori -->
        <section class="form-card chart-card" style="padding: 1.5rem;" data-reveal-item data-chart-container aria-label="Grafik Distribusi Kategori Layanan">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <span class="eyebrow" style="margin-bottom: 0.25rem;">Analitik Katalog &amp; Permintaan</span>
                    <h2 style="font-size: 1.08rem; font-weight: 600;">Distribusi per Kategori Teknis</h2>
                </div>
                <span class="badge badge-neutral">{{ $metrics['total_categories'] }} Kategori</span>
            </div>

            <div class="chart-bar-list" role="list">
                @foreach ($categoryDistribution ?? [] as $idx => $catRow)
                    @php
                        $svcRatio = round(((int) $catRow->services_count / $maxCatCount), 3);
                        $reqRatio = round(((int) $catRow->requests_count / $maxCatCount), 3);
                    @endphp
                    <div class="chart-bar-item" role="listitem" tabindex="0">
                        <div class="chart-bar-header">
                            <span class="chart-bar-label" style="font-weight: 600;">{{ $catRow->name }}</span>
                            <span class="chart-bar-value">
                                <strong>{{ $catRow->services_count }}</strong> Layanan &bull; <strong>{{ $catRow->requests_count }}</strong> Booking
                            </span>
                        </div>
                        <div class="chart-dual-bars" aria-hidden="true">
                            <div class="chart-bar-track" title="Jumlah Layanan: {{ $catRow->services_count }}">
                                <div
                                    class="chart-bar-fill"
                                    data-chart-bar
                                    style="--bar-scale: {{ max(0.04, $svcRatio) }}; --bar-delay: {{ $idx * 70 }}ms; background-color: var(--accent-slate);"
                                ></div>
                            </div>
                            <div class="chart-bar-track chart-bar-track-sm" title="Jumlah Booking: {{ $catRow->requests_count }}">
                                <div
                                    class="chart-bar-fill"
                                    data-chart-bar
                                    style="--bar-scale: {{ $catRow->requests_count > 0 ? max(0.06, $reqRatio) : 0 }}; --bar-delay: {{ ($idx * 70) + 40 }}ms; background-color: #0284c7;"
                                ></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Tabel Permintaan Servis Terbaru (Hasil Query INNER JOIN 3 Tabel) -->
    <div class="form-card" style="padding: 1.5rem; margin-bottom: 2rem;" data-reveal>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <h2 style="font-size: 1.1rem; font-weight: 600;">Permintaan Servis Terbaru (JOIN Layanan &amp; Kategori)</h2>
                <p style="font-size: 0.82rem; color: var(--text-muted);">
                    Menampilkan relasi <code>service_requests</code> &rarr; <code>services</code> &rarr; <code>service_categories</code>
                </p>
            </div>
            <a href="{{ route('admin.service-requests.index') }}" class="btn btn-outline btn-sm">Kelola Semua Permintaan &rarr;</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Kode Booking</th>
                        <th scope="col">Pelanggan &amp; WA</th>
                        <th scope="col">Perangkat</th>
                        <th scope="col">Layanan &amp; Kategori</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentRequests as $req)
                        <tr>
                            <td style="font-family: var(--font-mono); font-weight: 700;">{{ $req->booking_code }}</td>
                            <td>
                                <strong>{{ $req->customer_name }}</strong>
                                <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $req->customer_whatsapp }}</div>
                            </td>
                            <td>
                                <span class="badge badge-neutral">{{ $req->device_type }}</span>
                                <div style="font-size: 0.82rem; margin-top: 0.2rem;">{{ $req->device_brand }} {{ $req->device_model }}</div>
                            </td>
                            <td>
                                <strong>{{ $req->service_name }}</strong>
                                <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $req->category_name }}</div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = match ($req->status) {
                                        'Pending' => 'badge-pending',
                                        'Confirmed' => 'badge-confirmed',
                                        'In Progress' => 'badge-progress',
                                        'Completed' => 'badge-completed',
                                        'Cancelled' => 'badge-cancelled',
                                        default => 'badge-neutral',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $req->status }}</span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.service-requests.show', $req->id) }}" class="btn btn-outline btn-sm">Detail / Ubah Status</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada permintaan servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Log Aktivitas Perubahan Status Terakhir -->
    <div class="form-card" style="padding: 1.5rem;" data-reveal>
        <h2 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.35rem;">Riwayat Perubahan Status Terkini</h2>
        <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 1.25rem;">
            Menampilkan relasi <code>service_request_status_histories</code> &rarr; <code>service_requests</code> &amp; <code>users</code>
        </p>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Kode Booking</th>
                        <th scope="col">Perubahan Status</th>
                        <th scope="col">Dicatat Oleh</th>
                        <th scope="col">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentHistories as $hist)
                        <tr>
                            <td style="font-size: 0.8rem; color: var(--text-muted); white-space: nowrap;">{{ $hist->created_at }}</td>
                            <td style="font-family: var(--font-mono); font-weight: 700;">
                                <a href="{{ route('admin.service-requests.show', $hist->service_request_id) }}" style="color: var(--accent-slate);">
                                    {{ $hist->booking_code }}
                                </a>
                            </td>
                            <td>
                                <strong>{{ $hist->previous_status ? $hist->previous_status . ' → ' . $hist->new_status : 'Baru: ' . $hist->new_status }}</strong>
                            </td>
                            <td>{{ $hist->admin_name ?? 'Pelanggan / Sistem' }}</td>
                            <td style="font-size: 0.85rem; color: var(--text-secondary);">{{ $hist->note }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada riwayat perubahan status.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

