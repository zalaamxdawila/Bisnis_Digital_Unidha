@extends('public.layouts.app')

@section('title', 'Galeri Kegiatan & Dokumentasi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Dokumentasi visual aktivitas akademik, seminar, pameran produk, dan prestasi mahasiswa S1 Bisnis Digital UNIDHA.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Galeri Foto</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="image" size="13" />
            <span>Dokumentasi Visual Kampus</span>
        </div>
        <h1 class="page-banner-title">Galeri Kegiatan & Momen Kampus</h1>
        <p class="page-banner-desc">
            Kumpulan potret aktivitas akademik, workshop praktisi, kompetisi technopreneur, dan kehidupan kampus di UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        @if(isset($galeri) && $galeri->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;">
                @foreach($galeri as $g)
                    <div class="neu-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                        <div style="height:210px;background:#e2e8f0;overflow:hidden;">
                            <img src="{{ asset('storage/' . $g->gambar) }}" alt="{{ $g->judul }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;">
                        </div>
                        <div style="padding:18px 20px;">
                            <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:4px;">{{ $g->judul }}</h3>
                            @if($g->deskripsi)
                                <p style="font-size:12.5px;color:var(--text-muted);line-height:1.5;">{{ $g->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="image" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada Foto Galeri</h3>
                <p style="color:var(--text-muted);font-size:14px;">Foto dokumentasi kegiatan kampus dapat diunggah melalui menu Galeri di admin CMS.</p>
            </div>
        @endif
    </div>
</div>
@endsection
