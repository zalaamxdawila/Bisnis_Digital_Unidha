@extends('public.layouts.app')

@section('title', 'Visi & Misi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Visi dan Misi Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('profil.index') }}">Profil</a>
            <span>›</span>
            <span>Visi & Misi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="sparkles" size="13" />
            <span>Landasan Filosofis & Arah Strategis</span>
        </div>
        <h1 class="page-banner-title">Visi & Misi Program Studi</h1>
        <p class="page-banner-desc">
            Panduan arah pengembangan keilmuan, riset terapan, dan pengabdian masyarakat S1 Bisnis Digital UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr;gap:28px;max-width:900px;margin:0 auto;">
            <!-- Visi -->
            <div class="neu-card">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div style="width:42px;height:42px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);">
                        <x-icon name="sparkles" size="22" />
                    </div>
                    <div>
                        <h2 style="font-size:20px;font-weight:800;color:var(--navy);">Visi Program Studi</h2>
                        <div style="font-size:12px;color:var(--text-muted);">Menatap Masa Depan Bisnis Digital</div>
                    </div>
                </div>
                <div style="background:#f8fafc;padding:20px;border-radius:12px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);font-size:15px;color:#1e293b;font-weight:600;line-height:1.7;">
                    "{{ $siteSettings['profil_visi'] ?: 'Menjadi Program Studi S1 Bisnis Digital yang unggul, inovatif, dan berdaya saing nasional dalam pengembangan bisnis berbasis teknologi digital pada tahun 2030.' }}"
                </div>
            </div>

            <!-- Misi Program Studi -->
            <div class="neu-card">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                        <x-icon name="award" size="22" />
                    </div>
                    <div>
                        <h2 style="font-size:20px;font-weight:800;color:var(--navy);">Misi Program Studi</h2>
                        <div style="font-size:12px;color:var(--text-muted);">Langkah Nyata Mewujudkan Visi</div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    @php
                        $misiList = !empty($siteSettings['profil_misi'])
                            ? array_filter(array_map('trim', explode("\n", $siteSettings['profil_misi'])))
                            : [
                                'Menyelenggarakan pendidikan sarjana bisnis digital berkualitas tinggi dengan kurikulum berbasis capaian (OBE).',
                                'Melaksanakan riset terapan di bidang ekonomi digital, pemasaran analitis, dan sistem fintech.',
                                'Mendorong pemberdayaan UMKM lokal melalui implementasi teknologi dan pemasaran digital terintegrasi.'
                            ];
                    @endphp
                    @foreach($misiList as $idx => $misi)
                        @php
                            $cleanMisi = preg_replace('/^(\d+[\.\)\-]\s*|\-\s*)/', '', $misi);
                        @endphp
                        <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 18px;background:#ffffff;border:1px solid var(--border-soft);border-radius:12px;box-shadow:var(--neu-flat);">
                            <span style="width:28px;height:28px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;flex-shrink:0;">{{ $idx + 1 }}</span>
                            <div style="font-size:14px;color:#334155;line-height:1.7;">{{ $cleanMisi }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tujuan Program Studi -->
            <div class="neu-card">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                        <x-icon name="check" size="22" />
                    </div>
                    <div>
                        <h2 style="font-size:20px;font-weight:800;color:var(--navy);">Tujuan Program Studi</h2>
                        <div style="font-size:12px;color:var(--text-muted);">Capaian Kompetensi & Luaran Akademik</div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    @php
                        $tujuanList = !empty($siteSettings['profil_tujuan'])
                            ? array_filter(array_map('trim', explode("\n", $siteSettings['profil_tujuan'])))
                            : [
                                'Menghasilkan sarjana bisnis digital yang profesional, beretika, dan memiliki jiwa technopreneurship.',
                                'Menghasilkan produk riset terapan yang dapat dihilirisasi ke dunia usaha dan industri.',
                                'Mewujudkan kemitraan kolaboratif dengan berbagai startup, unicorn, dan institusi nasional.'
                            ];
                    @endphp
                    @foreach($tujuanList as $idx => $tujuan)
                        @php
                            $cleanTujuan = preg_replace('/^(\d+[\.\)\-]\s*|\-\s*)/', '', $tujuan);
                        @endphp
                        <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 18px;background:#ffffff;border:1px solid var(--border-soft);border-radius:12px;box-shadow:var(--neu-flat);">
                            <span style="width:28px;height:28px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;flex-shrink:0;">{{ $idx + 1 }}</span>
                            <div style="font-size:14px;color:#334155;line-height:1.7;">{{ $cleanTujuan }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Profil Lulusan -->
            <div class="neu-card">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div style="width:42px;height:42px;border-radius:10px;background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;border:1px solid rgba(154,107,47,0.22);">
                        <x-icon name="briefcase" size="22" />
                    </div>
                    <div>
                        <h2 style="font-size:20px;font-weight:800;color:var(--navy);">Profil Lulusan</h2>
                        <div style="font-size:12px;color:var(--text-muted);">Standar Kompetensi & Profesi</div>
                    </div>
                </div>
                <div style="font-size:14px;color:#334155;line-height:1.8;">
                    {!! nl2br(e($siteSettings['profil_lulusan'] ?? "Digital Business Specialist\nGrowth & Performance Marketer\nTechnopreneur & Startup Founder\nData & Business Analyst\nE-Commerce & Supply Chain Manager\nFintech & Product Specialist")) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
