@extends('public.layouts.app')

@section('title', 'Kemahasiswaan & Kegiatan Kampus — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Aktivitas mahasiswa, organisasi kemahasiswaan, dan prestasi mahasiswa S1 Bisnis Digital UNIDHA.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Kemahasiswaan</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="users" size="13" />
            <span>Kreativitas & Kepemimpinan Mahasiswa</span>
        </div>
        <h1 class="page-banner-title">Aktivitas & Organisasi Kemahasiswaan</h1>
        <p class="page-banner-desc">
            Mengembangkan potensi kepemimpinan, technopreneurship, dan jejaring industri melalui himpunan mahasiswa serta unit kegiatan kreatif.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px;">
            <div class="neu-card">
                <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin-bottom:14px;box-shadow:var(--neu-btn);">
                    <x-icon name="users" size="24" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">HIMBIG (Himpunan Mahasiswa Bisnis Digital)</h3>
                <p style="font-size:13.5px;color:var(--text-muted);line-height:1.65;margin-bottom:18px;">
                    Wadah resmi aspirasi dan pengembangan diri mahasiswa S1 Bisnis Digital UNIDHA untuk menyelenggarakan seminar, kompetisi, dan program pengabdian masyarakat.
                </p>
                <a href="{{ route('kemahasiswaan.himbig') }}" class="btn btn-secondary btn-sm">
                    <span>Profil HIMBIG</span>
                    <x-icon name="arrow-right" size="13" />
                </a>
            </div>

            <div class="neu-card">
                <div style="width:48px;height:48px;border-radius:10px;background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;margin-bottom:14px;border:1px solid rgba(154,107,47,0.22);">
                    <x-icon name="sparkles" size="24" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Komunitas Technopreneur & Startup</h3>
                <p style="font-size:13.5px;color:var(--text-muted);line-height:1.65;margin-bottom:18px;">
                    Kelompok minat bakat mahasiswa di bidang inkubasi ide bisnis, perancangan antarmuka UI/UX, analitika data, dan pemasaran digital.
                </p>
                <a href="{{ route('media-prodi.index') }}" class="btn btn-secondary btn-sm">
                    <span>Media Prodi</span>
                    <x-icon name="arrow-right" size="13" />
                </a>
            </div>
        </div>

        @if(isset($kegiatan) && $kegiatan->count() > 0)
            <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:20px;">Agenda & Kegiatan Terbaru</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;">
                @foreach($kegiatan as $kg)
                    <div class="neu-card">
                        <span style="font-size:12px;color:var(--primary);font-weight:700;">{{ $kg->published_at ? $kg->published_at->format('d M Y') : $kg->created_at->format('d M Y') }}</span>
                        <h4 style="font-size:15px;font-weight:700;color:var(--navy);margin:6px 0 8px;">{{ $kg->title }}</h4>
                        <p style="font-size:13px;color:var(--text-muted);line-height:1.6;">{{ Str::limit($kg->excerpt ?: strip_tags($kg->content), 90) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
