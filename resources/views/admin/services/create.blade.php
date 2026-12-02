@extends('layouts.admin')

@section('title', 'Tambah Layanan Servis')
@section('page_heading', 'Tambah Layanan Servis Baru')

@section('content')
    <div class="form-card" style="max-width: 840px;">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="service_category_id" class="form-label">Kategori Layanan <span class="required">*</span></label>
                    <select id="service_category_id" name="service_category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('service_category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_type" class="form-label">Jenis Perangkat <span class="required">*</span></label>
                    <select id="device_type" name="device_type" class="form-control" required>
                        <option value="Semua" @selected(old('device_type', 'Semua') === 'Semua')>Semua (Laptop &amp; Komputer)</option>
                        <option value="Laptop" @selected(old('device_type') === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected(old('device_type') === 'Komputer')>Komputer (PC Desktop)</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="name" class="form-label">Nama Layanan Servis <span class="required">*</span></label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control"
                        placeholder="Contoh: Servis Motherboard & IC Power Laptop"
                        required
                    >
                </div>

                <div class="form-group full-width">
                    <label for="short_description" class="form-label">Deskripsi Singkat (Tampil di Kartu) <span class="required">*</span></label>
                    <input
                        id="short_description"
                        type="text"
                        name="short_description"
                        value="{{ old('short_description') }}"
                        class="form-control"
                        maxlength="255"
                        placeholder="Ringkasan 1-2 kalimat mengenai layanan..."
                        required
                    >
                </div>

                <div class="form-group full-width">
                    <label for="description" class="form-label">Deskripsi Teknis Lengkap <span class="required">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="5"
                        placeholder="Penjelasan tahapan pemeriksaan dan pengerjaan layanan..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="estimated_price_min" class="form-label">Estimasi Harga Minimum (Rp) <span class="required">*</span></label>
                    <input
                        id="estimated_price_min"
                        type="number"
                        name="estimated_price_min"
                        value="{{ old('estimated_price_min', 150000) }}"
                        class="form-control"
                        min="0"
                        step="5000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="estimated_price_max" class="form-label">Estimasi Harga Maksimum (Rp)</label>
                    <input
                        id="estimated_price_max"
                        type="number"
                        name="estimated_price_max"
                        value="{{ old('estimated_price_max', 350000) }}"
                        class="form-control"
                        min="0"
                        step="5000"
                    >
                </div>

                <div class="form-group">
                    <label for="estimated_duration" class="form-label">Estimasi Waktu Pengerjaan <span class="required">*</span></label>
                    <input
                        id="estimated_duration"
                        type="text"
                        name="estimated_duration"
                        value="{{ old('estimated_duration', '1 – 3 Jam') }}"
                        class="form-control"
                        placeholder="Contoh: 2 – 4 Jam atau 1 – 2 Hari Kerja"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="warranty_period" class="form-label">Masa Garansi</label>
                    <input
                        id="warranty_period"
                        type="text"
                        name="warranty_period"
                        value="{{ old('warranty_period', '30 Hari') }}"
                        class="form-control"
                        placeholder="Contoh: 30 Hari / 90 Hari"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="image_path" class="form-label">Ilustrasi Gambar Layanan</label>
                    <select id="image_path" name="image_path" class="form-control">
                        <option value="/images/service-motherboard.svg">/images/service-motherboard.svg (Motherboard &amp; IC)</option>
                        <option value="/images/service-display.svg">/images/service-display.svg (Layar LCD / Display)</option>
                        <option value="/images/service-thermal.svg">/images/service-thermal.svg (Pendingin / Thermal)</option>
                        <option value="/images/service-upgrade.svg">/images/service-upgrade.svg (Upgrade SSD &amp; RAM)</option>
                        <option value="/images/service-software.svg">/images/service-software.svg (Sistem Operasi &amp; Software)</option>
                        <option value="/images/service-recovery.svg">/images/service-recovery.svg (Recovery Data)</option>
                        <option value="/images/service-workstation.svg">/images/service-workstation.svg (PC Desktop / Workstation)</option>
                        <option value="/images/service-hardware.svg">/images/service-hardware.svg (Keyboard &amp; Hardware Umum)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; margin-block: 0.75rem 1.5rem;">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))>
                    <span>Tampilkan di Layanan Unggulan Beranda</span>
                </label>

                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                    <span>Status Layanan Aktif</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

