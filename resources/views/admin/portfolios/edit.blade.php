@extends('layouts.admin')

@section('title', 'Ubah Portofolio Pekerjaan')
@section('page_heading', 'Ubah Portofolio: ' . $portfolio->title)

@section('content')
    <div class="form-card" style="max-width: 840px;">
        <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="title" class="form-label">Judul Studi Kasus Portofolio <span class="required">*</span></label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $portfolio->title) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_id" class="form-label">Layanan Terkait <span class="required">*</span></label>
                    <select id="service_id" name="service_id" class="form-control" required>
                        @foreach ($services as $svc)
                            <option value="{{ $svc->id }}" @selected(old('service_id', $portfolio->service_id) == $svc->id)>
                                {{ $svc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_type" class="form-label">Jenis Perangkat <span class="required">*</span></label>
                    <select id="device_type" name="device_type" class="form-control" required>
                        <option value="Laptop" @selected(old('device_type', $portfolio->device_type) === 'Laptop')>Laptop</option>
                        <option value="Komputer" @selected(old('device_type', $portfolio->device_type) === 'Komputer')>Komputer (PC Desktop)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="device_name" class="form-label">Merek &amp; Tipe Perangkat <span class="required">*</span></label>
                    <input
                        id="device_name"
                        type="text"
                        name="device_name"
                        value="{{ old('device_name', $portfolio->device_name) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="completion_duration" class="form-label">Durasi Penyelesaian</label>
                    <input
                        id="completion_duration"
                        type="text"
                        name="completion_duration"
                        value="{{ old('completion_duration', $portfolio->completion_duration) }}"
                        class="form-control"
                    >
                </div>

                <div class="form-group">
                    <label for="completed_at" class="form-label">Tanggal Selesai <span class="required">*</span></label>
                    <input
                        id="completed_at"
                        type="date"
                        name="completed_at"
                        value="{{ old('completed_at', $portfolio->completed_at->format('Y-m-d')) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="image_path" class="form-label">Ilustrasi Visual Portofolio</label>
                    <input
                        id="image_path"
                        type="text"
                        name="image_path"
                        value="{{ old('image_path', $portfolio->image_path) }}"
                        class="form-control"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="problem_summary" class="form-label">Ringkasan Masalah / Keluhan Awal <span class="required">*</span></label>
                    <textarea
                        id="problem_summary"
                        name="problem_summary"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('problem_summary', $portfolio->problem_summary) }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="solution_summary" class="form-label">Ringkasan Tindakan &amp; Solusi Perbaikan <span class="required">*</span></label>
                    <textarea
                        id="solution_summary"
                        name="solution_summary"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('solution_summary', $portfolio->solution_summary) }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="technician_note" class="form-label">Catatan Pengujian Akhir (QC Teknisi)</label>
                    <textarea
                        id="technician_note"
                        name="technician_note"
                        class="form-control"
                        rows="2"
                    >{{ old('technician_note', $portfolio->technician_note) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured))>
                    <span>Tampilkan pada bagian Portofolio di Halaman Utama</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">Perbarui Portofolio</button>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

