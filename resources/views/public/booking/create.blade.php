@extends('layouts.public')

@section('title', 'Formulir Booking Servis Komputer & Laptop — TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Booking Servis</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Formulir <strong>Permintaan Servis</strong></h1>
            <p class="section-desc" style="max-width: 720px;">
                Lengkapi informasi perangkat dan keluhan Anda di bawah ini. Sistem akan menerbitkan <strong>Kode Booking Unik</strong> secara otomatis setelah formulir terkirim.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-2" style="grid-template-columns: 1.55fr 1fr; gap: 2.75rem; align-items: start;">
                <!-- Formulir Utama Booking Servis -->
                <div class="form-card">
                    @if ($errors->any())
                        <div class="alert alert-error" role="alert">
                            <div>
                                <strong style="display: block; margin-bottom: 0.35rem;">Terdapat kesalahan pada isian formulir:</strong>
                                <ul style="list-style: disc; padding-left: 1.2rem;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST" novalidate>
                        @csrf

                        <h2 style="font-size: 1.12rem; font-weight: 600; margin-bottom: 1.15rem; padding-bottom: 0.65rem; border-bottom: 1px solid var(--border-light);">
                            A. Informasi Pelanggan
                        </h2>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="customer_name" class="form-label">
                                    Nama Lengkap Pelanggan <span class="required">*</span>
                                </label>
                                <input
                                    id="customer_name"
                                    type="text"
                                    name="customer_name"
                                    value="{{ old('customer_name') }}"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    placeholder="Contoh: Dimas Anggara"
                                    autocomplete="name"
                                    required
                                >
                                @error('customer_name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="customer_whatsapp" class="form-label">
                                    Nomor WhatsApp Aktif <span class="required">*</span>
                                </label>
                                <input
                                    id="customer_whatsapp"
                                    type="tel"
                                    name="customer_whatsapp"
                                    value="{{ old('customer_whatsapp') }}"
                                    class="form-control @error('customer_whatsapp') is-invalid @enderror"
                                    placeholder="Contoh: 081234567890"
                                    autocomplete="tel"
                                    required
                                >
                                @error('customer_whatsapp')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="customer_email" class="form-label">
                                    Alamat Email <span style="font-weight: 400; color: var(--text-muted);">(Opsional)</span>
                                </label>
                                <input
                                    id="customer_email"
                                    type="email"
                                    name="customer_email"
                                    value="{{ old('customer_email') }}"
                                    class="form-control @error('customer_email') is-invalid @enderror"
                                    placeholder="nama@email.com"
                                    autocomplete="email"
                                >
                                @error('customer_email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <h2 style="font-size: 1.12rem; font-weight: 600; margin-top: 1rem; margin-bottom: 1.15rem; padding-bottom: 0.65rem; border-bottom: 1px solid var(--border-light);">
                            B. Spesifikasi Perangkat &amp; Layanan
                        </h2>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="device_type" class="form-label">
                                    Jenis Perangkat <span class="required">*</span>
                                </label>
                                <select
                                    id="device_type"
                                    name="device_type"
                                    class="form-control @error('device_type') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Jenis Perangkat --</option>
                                    <option value="Laptop" @selected(old('device_type', $selectedService?->device_type === 'Komputer' ? 'Komputer' : 'Laptop') === 'Laptop')>Laptop / Notebook</option>
                                    <option value="Komputer" @selected(old('device_type', $selectedService?->device_type === 'Komputer' ? 'Komputer' : '') === 'Komputer')>Komputer (PC Desktop / AIO)</option>
                                </select>
                                @error('device_type')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="device_brand" class="form-label">
                                    Merek Perangkat <span class="required">*</span>
                                </label>
                                <input
                                    id="device_brand"
                                    type="text"
                                    name="device_brand"
                                    value="{{ old('device_brand') }}"
                                    class="form-control @error('device_brand') is-invalid @enderror"
                                    placeholder="Contoh: ASUS, Lenovo, Dell, HP, Rakitan"
                                    required
                                >
                                @error('device_brand')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="device_model" class="form-label">
                                    Model / Seri Perangkat <span class="required">*</span>
                                </label>
                                <input
                                    id="device_model"
                                    type="text"
                                    name="device_model"
                                    value="{{ old('device_model') }}"
                                    class="form-control @error('device_model') is-invalid @enderror"
                                    placeholder="Contoh: ROG Zephyrus G14 / ThinkPad T14 / PC Core i5 Gen 12"
                                    required
                                >
                                @error('device_model')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="service_id" class="form-label">
                                    Layanan yang Diinginkan <span class="required">*</span>
                                </label>
                                <select
                                    id="service_id"
                                    name="service_id"
                                    class="form-control @error('service_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Layanan Servis --</option>
                                    @foreach ($categories as $category)
                                        <optgroup label="{{ $category->name }}">
                                            @foreach ($category->services as $serviceItem)
                                                <option
                                                    value="{{ $serviceItem->id }}"
                                                    data-price="{{ $serviceItem->formatted_price }}"
                                                    data-duration="{{ $serviceItem->estimated_duration }}"
                                                    data-warranty="{{ $serviceItem->warranty_period ?: 'Sesuai Tindakan' }}"
                                                    data-device="{{ $serviceItem->device_type }}"
                                                    @selected((int) old('service_id', $selectedService?->id) === $serviceItem->id)
                                                >
                                                    {{ $serviceItem->name }} ({{ $serviceItem->formatted_price }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="problem_description" class="form-label">
                                    Deskripsi Kerusakan atau Keluhan <span class="required">*</span>
                                </label>
                                <textarea
                                    id="problem_description"
                                    name="problem_description"
                                    class="form-control @error('problem_description') is-invalid @enderror"
                                    placeholder="Ceritakan gejala kerusakan secara detail: kapan mulai terjadi, apakah ada indikator lampu/bunyi beep, atau riwayat terkena cairan..."
                                    required
                                >{{ old('problem_description') }}</textarea>
                                @error('problem_description')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="preferred_date" class="form-label">
                                    Tanggal Servis / Kedatangan yang Diinginkan <span style="font-weight: 400; color: var(--text-muted);">(Opsional)</span>
                                </label>
                                <input
                                    id="preferred_date"
                                    type="date"
                                    name="preferred_date"
                                    value="{{ old('preferred_date') }}"
                                    class="form-control @error('preferred_date') is-invalid @enderror"
                                >
                                <span class="form-hint">Anda dapat mengosongkan kolom ini apabila belum menentukan tanggal pasti.</span>
                                @error('preferred_date')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-light); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                            <span style="font-size: 0.82rem; color: var(--text-muted);">
                                Kolom bertanda <span style="color: #dc2626;">*</span> wajib diisi.
                            </span>
                            <button type="submit" class="btn btn-primary btn-lg">
                                Kirim Permintaan Servis
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kolom Kanan: Preview Estimasi Layanan & Informasi -->
                <aside style="position: sticky; top: 96px; display: flex; flex-direction: column; gap: 1.5rem;">
                    <div id="service-estimate-preview" class="form-card" style="background: var(--bg-offwhite); display: none;">
                        <span class="eyebrow">Ringkasan Layanan Terpilih</span>
                        <div style="font-size: 1.45rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.85rem;" id="preview-price">-</div>
                        <div style="font-size: 0.88rem; border-top: 1px solid var(--border-light); padding-top: 0.85rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.45rem;">
                                <span style="color: var(--text-muted);">Perangkat:</span>
                                <strong id="preview-device">-</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.45rem;">
                                <span style="color: var(--text-muted);">Estimasi Pengerjaan:</span>
                                <strong id="preview-duration">-</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-muted);">Garansi:</span>
                                <strong id="preview-warranty">-</strong>
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <span class="eyebrow">Keuntungan Booking Online</span>
                        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.85rem;">Apa yang Terjadi Setelah Formulir Dikirim?</h3>
                        <ul style="font-size: 0.88rem; color: var(--text-secondary); display: flex; flex-direction: column; gap: 0.75rem;">
                            <li>
                                <strong>1. Kode Booking Otomatis:</strong> Anda langsung menerima kode unik (format <code>TC-YYYYMMDD-XXXX</code>) di layar konfirmasi.
                            </li>
                            <li>
                                <strong>2. Antrian Terprioritas:</strong> Data keluhan awal sudah tercatat di database teknisi sebelum Anda tiba di workshop.
                            </li>
                            <li>
                                <strong>3. Pemantauan Transparan:</strong> Anda dapat memeriksa perubahan status (<em>Pending</em>, <em>Confirmed</em>, <em>In Progress</em>, <em>Completed</em>) kapan saja.
                            </li>
                        </ul>
                        <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-light);">
                            <a href="{{ route('booking.track') }}" class="btn btn-outline btn-sm" style="width: 100%;">
                                Sudah Punya Kode Booking? Cek Status
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

