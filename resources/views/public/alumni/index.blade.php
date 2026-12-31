@extends('public.layouts.app')

@section('title', 'Jejaring Alumni & Testimoni — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Kisah sukses dan jejaring alumni Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Alumni</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="award" size="13" />
            <span>Jejaring Karir & Technopreneur</span>
        </div>
        <h1 class="page-banner-title">Jejaring Alumni & Kisah Sukses</h1>
        <p class="page-banner-desc">
            Lulusan S1 Bisnis Digital berkiprah di perusahaan teknologi terkemuka, perbankan, BUMN, unicorn, maupun sukses membangun startup mandiri.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        @if(isset($alumni) && $alumni->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;">
                @foreach($alumni as $al)
                    <div class="neu-card" style="display:flex;flex-direction:column;padding:26px;">
                        <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                            <div style="width:64px;height:64px;border-radius:50%;background:#e2e8f0;overflow:hidden;border:2px solid #ffffff;box-shadow:var(--neu-btn);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                @if($al->foto)
                                    <img src="{{ asset('storage/' . $al->foto) }}" alt="{{ $al->nama }}" style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    <x-icon name="user" size="30" style="color:var(--primary);" />
                                @endif
                            </div>
                            <div>
                                <h3 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:2px;">{{ $al->nama }}</h3>
                                <div style="font-size:13px;color:var(--primary);font-weight:600;">{{ $al->pekerjaan }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $al->perusahaan }} @if($al->angkatan) • Angkatan {{ $al->angkatan }} @endif</div>
                                @if(!empty($al->prestasi))
                                    <div style="display:inline-flex;align-items:center;gap:4px;font-size:11.5px;color:var(--accent);font-weight:600;margin-top:4px;background:var(--accent-light);border:1px solid rgba(154,107,47,0.22);padding:2px 8px;border-radius:6px;">
                                        <x-icon name="award" size="12" />
                                        <span>{{ $al->prestasi }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div style="font-size:13.5px;color:#475569;line-height:1.7;font-style:italic;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);flex:1;">
                            "{!! nl2br(e($al->testimoni)) !!}"
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="award" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Jejaring Alumni Sedang Disusun</h3>
                <p style="color:var(--text-muted);font-size:14px;">Data dan kisah alumni akan tampil pada direktori ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
