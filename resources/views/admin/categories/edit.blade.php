@extends('layouts.admin')

@section('title', 'Ubah Kategori Layanan')
@section('page_heading', 'Ubah Kategori: ' . $category->name)

@section('content')
    <div class="form-card" style="max-width: 720px;">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name" class="form-label">Nama Kategori Layanan <span class="required">*</span></label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required
                >
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="slug" class="form-label">Slug URL</label>
                    <input
                        id="slug"
                        type="text"
                        name="slug"
                        value="{{ old('slug', $category->slug) }}"
                        class="form-control @error('slug') is-invalid @enderror"
                    >
                </div>

                <div class="form-group">
                    <label for="sort_order" class="form-label">Urutan Tampil <span class="required">*</span></label>
                    <input
                        id="sort_order"
                        type="number"
                        name="sort_order"
                        value="{{ old('sort_order', $category->sort_order) }}"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        min="0"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Deskripsi Kategori</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-group">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
                    <span>Tampilkan kategori ini pada halaman publik (Aktif)</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

