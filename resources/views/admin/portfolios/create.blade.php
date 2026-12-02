@extends('layouts.admin')

@section('title', 'Tambah Portofolio Pekerjaan')
@section('page_heading', 'Tambah Portofolio Pekerjaan Baru')

@section('content')
    <div class="form-card" style="max-width: 840px;">
        <form action="{{ route('admin.portfolios.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="title" class="form-label">Judul Studi Kasus Portofolio <span class="required">*</span></label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        class="form-control"
                        placeholder="Contoh: Restorasi Jalur Daya 19V & IC Charging ASUS ROG Zephyrus G14"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_id" class="form-label">Layanan Terkait <span class="required">*</span></label>
                    <select id="service_id" name="service_id" class="form-control" required>
                        <option value="">-- Pilih Layanan --</option>
                        @foreach ($services as $svc)
                            <option value="{{ $svc->id }}" @selected(old('service_id') == $svc->id)>
                                {{ $svc->name }} ({{ $svc->category->name ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_type" class="form-label">Jenis Perangkat <span class="required">*</span></label>
                    <select id="device_type" name="device_type" class="form-control" required>
                        <option value="Laptop" @selected(old('device_type', 'Laptop') === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected(old('device_type') === 'Komputer')>Komputer (PC Desktop)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_name" class="form-label">Merek &amp; Tipe Perangkat <span class="required">*</span></label>
                    <input
                        id="device_name"
                        type="text"
                        name="device_name"
                        value="{{ old('device_name') }}"
                        class="form-control"
                        placeholder="Contoh: ASUS ROG Zephyrus G14 GA401"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="completion_duration" class="form-label">Durasi Penyelesaian</label>
                    <input
                        id="completion_duration"
                        type="text"
                        name="completion_duration"
                        value="{{ old('completion_duration', '1 Hari Kerja') }}"
                        class="form-control"
                        placeholder="Contoh: 3 Jam / 2 Hari Kerja"
                    >
                </div>

                <div class="form-group">
                    <label for="completed_at" class="form-label">Tanggal Selesai <span class="required">*</span></label>
                    <input
                        id="completed_at"
                        type="date"
                        name="completed_at"
                        value="{{ old('completed_at', date('Y-m-d')) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="image_path" class="form-label">Ilustrasi Visual Portofolio</label>
                    <select id="image_path" name="image_path" class="form-control">
                        <option value="/images/portfolio-motherboard.svg">/images/portfolio-motherboard.svg (Motherboard &amp; IC)</option>
                        <option value="/images/portfolio-thermal.svg">/images/portfolio-thermal.svg (Overhaul Suhu &amp; Thermal)</option>
                        <option value="/images/portfolio-display.svg">/images/portfolio-display.svg (Panel Layar IPS/OLED)</option>
                        <option value="/images/portfolio-workstation.svg">/images/portfolio-workstation.svg (Upgrade PC Workstation)</option>
                        <option value="/images/portfolio-recovery.svg">/images/portfolio-recovery.svg (Recovery Data SSD/HDD)</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="problem_summary" class="form-label">Ringkasan Masalah / Keluhan Awal <span class="required">*</span></label>
                    <textarea
                        id="problem_summary"
                        name="problem_summary"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('problem_summary') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="solution_summary" class="form-label">Ringkasan Tindakan &amp; Solusi Perbaikan <span class="required">*</span></label>
                    <textarea
                        id="solution_summary"
                        name="solution_summary"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('solution_summary') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="technician_note" class="form-label">Catatan Pengujian Akhir (QC Teknisi)</label>
                    <textarea
                        id="technician_note"
                        name="technician_note"
                        class="form-control"
                        rows="2"
                    >{{ old('technician_note') }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))>
                    <span>Tampilkan pada bagian Portofolio di Halaman Utama</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">Simpan Portofolio</button>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

