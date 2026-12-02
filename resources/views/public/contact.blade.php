@extends('layouts.public')

@section('title', 'Informasi Kontak & Lokasi Workshop | TechCare')

@section('content')
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Kontak</span>
            </nav>
            <h1 class="section-title" style="margin-bottom: 0.65rem;">Hubungi <strong>Workshop TechCare</strong></h1>
            <p class="section-desc" style="max-width: 680px;">
                Konsultasikan kendala perangkat komputer atau laptop Anda bersama tim teknis kami atau jadwalkan kunjungan langsung ke workshop.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="alert alert-info" style="margin-bottom: 2.25rem;">
                <span>
                    <strong>Keterangan Data Demonstrasi:</strong> Informasi alamat, nomor telepon/WhatsApp, dan email di bawah ini merupakan data simulasi untuk keperluan demonstrasi sistem informasi TechCare dan dapat disesuaikan oleh pengelola.
                </span>
            </div>

            <div class="grid-3" style="margin-bottom: 3.5rem;">
                <div class="card" style="padding: 1.85rem;">
                    <span class="eyebrow">Lokasi Workshop</span>
                    <h2 class="card-title">Alamat &amp; Penerimaan Unit</h2>
                    <p class="card-text">
                        Jl. Teknologi Raya No. 42, Gedung EduTech Lt. 1, Kota Bandung, Jawa Barat 40132
                    </p>
                    <span class="badge badge-neutral" style="align-self: flex-start;">Area Parkir &amp; Ruang Tunggu Nyaman</span>
                </div>

                <div class="card" style="padding: 1.85rem;">
                    <span class="eyebrow">Saluran Komunikasi</span>
                    <h2 class="card-title">WhatsApp &amp; Email</h2>
                    <p class="card-text" style="margin-bottom: 0.75rem;">
                        <strong>WhatsApp Teknis:</strong> 0812-3456-7890<br>
                        <strong>Resepsionis:</strong> (022) 720-4040<br>
                        <strong>Email:</strong> halo@techcare.id
                    </p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm" style="align-self: flex-start;">Booking Online Sekarang</a>
                </div>

                <div class="card" style="padding: 1.85rem;">
                    <span class="eyebrow">Waktu Layanan</span>
                    <h2 class="card-title">Jam Operasional</h2>
                    <p class="card-text">
                        <strong>Senin – Jumat:</strong> 08.30 – 17.30 WIB<br>
                        <strong>Sabtu:</strong> 09.00 – 15.00 WIB<br>
                        <strong>Minggu &amp; Libur Nasional:</strong> Tutup
                    </p>
                    <span class="badge badge-completed" style="align-self: flex-start;">Booking Online Buka 24 Jam</span>
                </div>
            </div>

            <div class="grid-2" style="align-items: start; gap: 2.5rem;">
                <div class="form-card">
                    <span class="eyebrow">Pertanyaan Umum (FAQ)</span>
                    <h2 style="font-size: 1.35rem; font-weight: 600; margin-bottom: 1.25rem;">Informasi Sebelum Membawa Perangkat</h2>

                    <div style="display: flex; flex-direction: column; gap: 1.15rem;">
                        <div style="padding-bottom: 1rem; border-bottom: 1px solid var(--border-subtle);">
                            <h3 style="font-size: 0.98rem; font-weight: 600; margin-bottom: 0.35rem;">1. Apakah saya harus mengisi form booking sebelum datang?</h3>
                            <p style="font-size: 0.9rem; color: var(--text-secondary);">
                                Pengisian formulir booking sangat disarankan agar keluhan awal Anda langsung tercatat dengan kode unik dan mendapatkan prioritas pemeriksaan saat tiba di workshop.
                            </p>
                        </div>
                        <div style="padding-bottom: 1rem; border-bottom: 1px solid var(--border-subtle);">
                            <h3 style="font-size: 0.98rem; font-weight: 600; margin-bottom: 0.35rem;">2. Bagaimana jika biaya setelah diperiksa berbeda dengan estimasi?</h3>
                            <p style="font-size: 0.9rem; color: var(--text-secondary);">
                                Teknisi akan selalu menghubungi Anda terlebih dahulu untuk menjelaskan hasil pemeriksaan fisik dan meminta persetujuan sebelum melakukan tindakan berbiaya.
                            </p>
                        </div>
                        <div>
                            <h3 style="font-size: 0.98rem; font-weight: 600; margin-bottom: 0.35rem;">3. Bagaimana cara mengecek apakah laptop saya sudah selesai?</h3>
                            <p style="font-size: 0.9rem; color: var(--text-secondary);">
                                Anda cukup membuka menu <strong>Cek Booking</strong> di bagian atas website dan memasukkan kode booking unik Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-card" style="background: var(--bg-offwhite);">
                    <span class="eyebrow">Akses Cepat Layanan</span>
                    <h2 style="font-size: 1.35rem; font-weight: 600; margin-bottom: 1rem;">Siap Mengirim Permintaan Servis?</h2>
                    <p style="font-size: 0.92rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
                        Pilih kategori layanan di bawah ini atau langsung buka formulir pendaftaran servis daring.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.75rem;">
                        @foreach ($categories as $category)
                            <a href="{{ route('services.index', ['kategori' => $category->slug]) }}" class="badge badge-neutral" style="background: var(--bg-white); padding: 0.45rem 0.85rem;">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg" style="width: 100%;">
                        Buka Formulir Booking Servis
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

