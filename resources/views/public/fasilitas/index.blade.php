@extends('public.layouts.app')

@section('title', 'Fasilitas & Sarana Kampus — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Fasilitas laboratorium, studio kreatif, perpustakaan digital, dan sarana penunjang S1 Bisnis Digital UNIDHA.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Fasilitas Kampus</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="building" size="13" />
            <span>Sarana & Prasarana Modern</span>
        </div>
        <h1 class="page-banner-title">Fasilitas Penunjang Pembelajaran</h1>
        <p class="page-banner-desc">
            Infrastruktur teknologi tinggi dan ruang kolaboratif dirancang untuk menghadirkan pengalaman studi yang aplikatif dan kondusif.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        @if(isset($fasilitas) && $fasilitas->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;">
                @foreach($fasilitas as $f)
                    <div class="neu-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                        @if($f->gambar)
                            <div style="height:200px;overflow:hidden;">
                                <img src="{{ asset('storage/' . $f->gambar) }}" alt="{{ $f->nama }}" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                        @endif
                        <div style="padding:24px;flex:1;display:flex;flex-direction:column;">
                            <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin-bottom:14px;box-shadow:var(--neu-btn);">
                                <x-icon name="{{ $f->ikon ?: 'building' }}" size="22" />
                            </div>
                            <h3 style="font-size:17px;font-weight:700;color:var(--navy);margin-bottom:8px;">{{ $f->nama }}</h3>
                            <p style="font-size:13.5px;color:var(--text-muted);line-height:1.65;flex:1;">
                                {{ $f->deskripsi }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="building" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Data Fasilitas Sedang Diproses</h3>
                <p style="color:var(--text-muted);font-size:14px;">Sarana laboratorium dan fasilitas pendukung akan ditampilkan pada halaman ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
