@extends('layouts.admin')

@section('title', 'Ubah Layanan Servis')
@section('page_heading', 'Ubah Layanan: ' . $service->name)

@section('content')
    <div class="form-card" style="max-width: 840px;">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="service_category_id" class="form-label">Kategori Layanan <span class="required">*</span></label>
                    <select id="service_category_id" name="service_category_id" class="form-control" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('service_category_id', $service->service_category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_type" class="form-label">Jenis Perangkat <span class="required">*</span></label>
                    <select id="device_type" name="device_type" class="form-control" required>
                        <option value="Semua" @selected(old('device_type', $service->device_type) === 'Semua')>Semua (Laptop &amp; Komputer)</option>
                        <option value="Laptop" @selected(old('device_type', $service->device_type) === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected(old('device_type', $service->device_type) === 'Komputer')>Komputer (PC Desktop)</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="name" class="form-label">Nama Layanan Servis <span class="required">*</span></label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $service->name) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group full-width">
                    <label for="short_description" class="form-label">Deskripsi Singkat <span class="required">*</span></label>
                    <input
                        id="short_description"
                        type="text"
                        name="short_description"
                        value="{{ old('short_description', $service->short_description) }}"
                        class="form-control"
                        maxlength="255"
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
                        required
                    >{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="estimated_price_min" class="form-label">Estimasi Harga Minimum (Rp) <span class="required">*</span></label>
                    <input
                        id="estimated_price_min"
                        type="number"
                        name="estimated_price_min"
                        value="{{ old('estimated_price_min', (int) $service->estimated_price_min) }}"
                        class="form-control"
                        min="0"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="estimated_price_max" class="form-label">Estimasi Harga Maksimum (Rp)</label>
                    <input
                        id="estimated_price_max"
                        type="number"
                        name="estimated_price_max"
                        value="{{ old('estimated_price_max', $service->estimated_price_max ? (int) $service->estimated_price_max : '') }}"
                        class="form-control"
                        min="0"
                    >
                </div>

                <div class="form-group">
                    <label for="estimated_duration" class="form-label">Estimasi Waktu Pengerjaan <span class="required">*</span></label>
                    <input
                        id="estimated_duration"
                        type="text"
                        name="estimated_duration"
                        value="{{ old('estimated_duration', $service->estimated_duration) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="warranty_period" class="form-label">Masa Garansi</label>
                    <input
                        id="warranty_period"
                        type="text"
                        name="warranty_period"
                        value="{{ old('warranty_period', $service->warranty_period) }}"
                        class="form-control"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="image_path" class="form-label">Ilustrasi Gambar Layanan</label>
                    <input
                        id="image_path"
                        type="text"
                        name="image_path"
                        value="{{ old('image_path', $service->image_path) }}"
                        class="form-control"
                    >
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; margin-block: 0.75rem 1.5rem;">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))>
                    <span>Tampilkan di Layanan Unggulan Beranda</span>
                </label>

                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
                    <span>Status Layanan Aktif</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary">Perbarui Layanan</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

