@extends('public.layouts.app')

@section('title', 'Direktori Dosen & Tenaga Pengajar — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Profil lengkap dosen dan tenaga pengajar Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Tenaga Pengajar</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="users" size="13" />
            <span>Kualifikasi S2/S3 & Praktisi Industri</span>
        </div>
        <h1 class="page-banner-title">Dosen & Tenaga Pengajar</h1>
        <p class="page-banner-desc">
            Tenaga pendidik berdedikasi tinggi dengan kepakaran riset di bidang technopreneurship, analitika data, e-commerce, dan fintech.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        @if(isset($dosen) && $dosen->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;">
                @foreach($dosen as $d)
                    <div class="neu-card" style="text-align:center;padding:28px 20px;display:flex;flex-direction:column;align-items:center;">
                        <div style="width:110px;height:110px;border-radius:50%;margin:0 auto 16px;background:#e2e8f0;overflow:hidden;border:3px solid #ffffff;box-shadow:var(--neu-btn);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            @if($d->foto)
                                <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->nama }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <x-icon name="user" size="44" style="color:var(--primary);" />
                            @endif
                        </div>
                        @php
                            $jabatan = $d->jabatan_struktural ?? 'Dosen Biasa';
                            $badgeStyle = match($jabatan) {
                                'Ketua Program Studi (Kaprodi)', 'Ketua Program Studi' => 'background:var(--primary);color:#ffffff;border:1px solid var(--primary);',
                                'Sekretaris Program Studi' => 'background:var(--primary-light);color:var(--primary);border:1px solid rgba(27,54,93,0.22);',
                                'GKM' => 'background:var(--accent-light);color:var(--accent);border:1px solid rgba(154,107,47,0.25);',
                                default => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
                            };
                        @endphp
                        <span style="display:inline-block;padding:4px 12px;border-radius:999px;font-size:11.5px;font-weight:700;margin-bottom:8px;{{ $badgeStyle }}">
                            {{ $jabatan }}
                        </span>
                        <h3 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">{{ $d->nama }}</h3>
                        <div style="font-size:12.5px;color:var(--text-muted);margin-bottom:12px;line-height:1.5;">{{ $d->bidang_keahlian ?? 'S1 Bisnis Digital UNIDHA' }}</div>
                        @if($d->nidn)
                            <div style="font-size:11.5px;color:var(--text-muted);">NIDN: {{ $d->nidn }}</div>
                        @endif
                        @if($d->email)
                            <a href="mailto:{{ $d->email }}" style="font-size:12px;color:var(--primary);margin-top:8px;font-weight:500;">
                                {{ $d->email }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="users" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Data Dosen Sedang Diperbarui</h3>
                <p style="color:var(--text-muted);font-size:14px;">Daftar lengkap dosen pengampu akan ditampilkan pada halaman ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
