@extends('public.layouts.app')

@php
    $tahunAkademik = $siteSettings['kalender_akademik_tahun'] ?? '2026/2027';
    $pdfPath = $siteSettings['kalender_akademik_pdf'] ?? null;
    $pdfName = $siteSettings['kalender_akademik_pdf_name'] ?? ('Kalender_Akademik_' . str_replace('/', '_', $tahunAkademik) . '.pdf');
    $pdfUrl = $pdfPath ? asset('storage/' . $pdfPath) : null;
@endphp

@section('title', 'Kalender Akademik ' . $tahunAkademik . ' — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Kalender Akademik Program Studi S1 Bisnis Digital Universitas Dharma Andalas Tahun Akademik ' . $tahunAkademik . '.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Akademik</span>
            <span>›</span>
            <span>Kalender Akademik</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="calendar" size="13" />
            <span>Tahun Akademik {{ $tahunAkademik }}</span>
        </div>
        <h1 class="page-banner-title">Kalender Akademik {{ $tahunAkademik }}</h1>
        <p class="page-banner-desc">
            Agenda jadwal perkuliahan, registrasi semester, ujian, dan kegiatan akademik Universitas Dharma Andalas.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="max-width:960px;margin:0 auto;display:flex;flex-direction:column;gap:28px;">

            {{-- 1. Penampil Dokumen PDF Kalender Akademik --}}
            @if($pdfUrl)
            <div class="neu-card" style="padding:24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border-soft);">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">
                            Dokumen Resmi Universitas
                        </div>
                        <h2 style="font-size:20px;font-weight:800;color:var(--navy);margin:0;">
                            Dokumen Kalender Akademik {{ $tahunAkademik }}
                        </h2>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-icon name="arrow-up-right" size="14" />
                            <span>Buka PDF di Tab Baru</span>
                        </a>
                        <a href="{{ $pdfUrl }}" download="{{ $pdfName }}" class="btn btn-primary btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-icon name="download" size="14" />
                            <span>Unduh PDF</span>
                        </a>
                    </div>
                </div>

                {{-- Interactive PDF Viewer --}}
                <div style="border-radius:12px;overflow:hidden;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);background:#f8fafc;position:relative;">
                    <object data="{{ $pdfUrl }}#toolbar=1&navpanes=0" type="application/pdf" style="width:100%;height:800px;display:block;">
                        <iframe src="{{ $pdfUrl }}#toolbar=1" style="width:100%;height:800px;border:none;">
                            <div style="padding:40px 20px;text-align:center;">
                                <p style="font-size:14px;color:var(--text-muted);margin-bottom:14px;">
                                    Browser Anda tidak mendukung penampil PDF langsung di halaman ini.
                                </p>
                                <a href="{{ $pdfUrl }}" target="_blank" class="btn btn-primary">
                                    <x-icon name="download" size="15" />
                                    <span>Klik Di Sini Untuk Membuka PDF</span>
                                </a>
                            </div>
                        </iframe>
                    </object>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;font-size:12px;color:var(--text-muted);">
                    <span>*Gunakan kontrol zoom dan navigasi halaman di atas untuk membaca dokumen.</span>
                    <span>Format: PDF Dokumen Resmi</span>
                </div>
            </div>
            @else
            <div class="neu-card" style="padding:48px 24px;text-align:center;background:#f8fafc;border:1px dashed var(--border-soft);">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:var(--neu-btn);">
                    <x-icon name="calendar" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:700;color:var(--navy);margin-bottom:6px;">Dokumen PDF Sedang Disiapkan</h3>
                <p style="font-size:14px;color:var(--text-muted);max-width:560px;margin:0 auto;line-height:1.6;">
                    Dokumen resmi kalender akademik tahun {{ $tahunAkademik }} dalam format PDF akan segera diunggah oleh bagian administrasi akademik. Silakan kunjungi kembali laman ini dalam waktu dekat.
                </p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
