@extends('public.layouts.app')

@section('title', 'Struktur Organisasi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Bagan Struktur Organisasi dan Kepemimpinan Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<style>
/* CSS Tree Organization Chart */
.org-tree {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    width: 100%;
    margin-top: 20px;
}
.org-line-v {
    width: 2px;
    height: 32px;
    background: var(--border);
    margin: 0 auto;
}
.org-node {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: var(--neu-shadow-sm);
    padding: 22px 24px;
    text-align: center;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    position: relative;
}
.org-node:hover {
    transform: translateY(-3px);
    box-shadow: var(--neu-card);
}
.org-node-ketua {
    max-width: 360px;
    width: 100%;
    border-top: 4px solid var(--primary);
    background: #ffffff;
    box-shadow: var(--neu-hover);
}
.org-node-wakil {
    max-width: 320px;
    width: 100%;
    border-top: 4px solid var(--blue);
}
.org-node-member {
    background: #ffffff;
    border-top: 3px solid #64748b;
    padding: 18px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
}
.org-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    margin: 0 auto 14px;
    background: #e2e8f0;
    overflow: hidden;
    border: 3px solid #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
}
.org-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.org-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.3px;
    margin-bottom: 8px;
}
.org-badge-primary {
    background: var(--primary-light);
    color: var(--primary);
    border: 1px solid rgba(27, 54, 93, 0.18);
}
.org-badge-blue {
    background: var(--primary-light);
    color: var(--blue);
    border: 1px solid rgba(44, 82, 130, 0.18);
}
.org-badge-slate {
    background: #f1f5f9;
    color: #475569;
}
.org-branch-wrap {
    width: 100%;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.org-branch-line-h {
    height: 2px;
    background: #cbd5e1;
    position: absolute;
    top: 0;
}
.org-grid-members {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    width: 100%;
}

/* Responsive tree layout adjustments */
@media (max-width: 768px) {
    .org-tree {
        align-items: stretch;
    }
    .org-node-ketua, .org-node-wakil {
        max-width: 100%;
    }
    .org-branch-line-h {
        display: none;
    }
    .org-grid-members {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('profil.index') }}">Profil</a>
            <span>›</span>
            <span>Struktur Organisasi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="users" size="13" />
            <span>Tata Kelola Program Studi</span>
        </div>
        <h1 class="page-banner-title">Struktur Organisasi Program Studi</h1>
        <p class="page-banner-desc">
            Kepemimpinan dan hierarki tata kelola akademik profesional Program Studi S1 Bisnis Digital UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="max-width:1040px;margin:0 auto;">
            {{-- Naungan Fakultas & Universitas --}}
            <div class="neu-card" style="text-align:center;margin-bottom:36px;padding:28px 24px;border-bottom:3px solid var(--primary);">
                <span class="org-badge org-badge-primary" style="margin-bottom:8px;">Pimpinan Tingkat Fakultas</span>
                <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin-bottom:4px;">{{ $siteSettings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}</h2>
                <p style="color:var(--text-muted);font-size:14px;margin:0;">{{ $siteSettings['universitas_name'] ?? 'Universitas Dharma Andalas' }}</p>
            </div>

            <div style="text-align:center;margin-bottom:28px;">
                <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:6px;">Bagan Struktur Kepemimpinan Prodi</h3>
                <p style="color:var(--text-muted);font-size:14px;max-width:600px;margin:0 auto;">Alur kepemimpinan, koordinasi struktural, dan dosen pengajar Program Studi S1 Bisnis Digital</p>
            </div>

            @php
                // Ambil pimpinan struktural berdasarkan jabatan resmi database
                $ketua = $pimpinan->first(fn($p) => in_array($p->jabatan_struktural, ['Ketua Program Studi (Kaprodi)', 'Ketua Program Studi']));
                $sekretaris = $pimpinan->firstWhere('jabatan_struktural', 'Sekretaris Program Studi');
                $gkm = $pimpinan->firstWhere('jabatan_struktural', 'GKM');

                // Jika belum ada yang bertanda Ketua Program Studi, gunakan dosen pertama
                if (!$ketua && $pimpinan->isNotEmpty()) {
                    $ketua = $pimpinan->first();
                }

                $excludedIds = array_filter([$ketua?->id, $sekretaris?->id, $gkm?->id]);
                $anggota = $pimpinan->whereNotIn('id', $excludedIds);
            @endphp

            <div class="org-tree">
                {{-- 1. LEVEL KETUA PROGRAM STUDI --}}
                @if($ketua)
                    <div class="org-node org-node-ketua">
                        <div class="org-avatar" style="width:104px;height:104px;">
                            @if($ketua->foto)
                                <img src="{{ asset('storage/' . $ketua->foto) }}" alt="{{ $ketua->nama }}">
                            @else
                                <x-icon name="user" size="46" style="color:var(--primary);" />
                            @endif
                        </div>
                        <span class="org-badge org-badge-primary">
                            {{ $ketua->jabatan_struktural ?? 'Ketua Program Studi (Kaprodi)' }}
                        </span>
                        <h4 style="font-size:17px;font-weight:800;color:var(--navy);margin-bottom:4px;line-height:1.35;">{{ $ketua->nama }}</h4>
                        <div style="font-size:12.5px;color:var(--text-muted);">{{ $ketua->bidang_keahlian ?? 'S1 Bisnis Digital UNIDHA' }}</div>
                        @if($ketua->email)
                            <div style="font-size:12px;color:var(--primary);margin-top:6px;font-weight:600;">{{ $ketua->email }}</div>
                        @endif
                    </div>
                @else
                    <div class="org-node org-node-ketua">
                        <div class="org-avatar" style="width:104px;height:104px;">
                            <x-icon name="user" size="46" style="color:var(--primary);" />
                        </div>
                        <span class="org-badge org-badge-primary">Ketua Program Studi (Kaprodi)</span>
                        <h4 style="font-size:17px;font-weight:800;color:var(--navy);margin-bottom:4px;">Dalam Penetapan</h4>
                        <div style="font-size:12.5px;color:var(--text-muted);">S1 Bisnis Digital UNIDHA</div>
                    </div>
                @endif

                {{-- 2. LEVEL SEKRETARIS PROGRAM STUDI & GKM --}}
                @if($sekretaris || $gkm)
                    <div class="org-line-v"></div>
                    <div style="display:flex;justify-content:center;gap:24px;flex-wrap:wrap;max-width:720px;width:100%;">
                        @if($sekretaris)
                            <div class="org-node org-node-wakil" style="flex:1;min-width:260px;max-width:340px;">
                                <div class="org-avatar">
                                    @if($sekretaris->foto)
                                        <img src="{{ asset('storage/' . $sekretaris->foto) }}" alt="{{ $sekretaris->nama }}">
                                    @else
                                        <x-icon name="user" size="40" style="color:var(--blue);" />
                                    @endif
                                </div>
                                <span class="org-badge org-badge-blue">
                                    {{ $sekretaris->jabatan_struktural }}
                                </span>
                                <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">{{ $sekretaris->nama }}</h4>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $sekretaris->bidang_keahlian ?? 'S1 Bisnis Digital UNIDHA' }}</div>
                                @if($sekretaris->email)
                                    <div style="font-size:12px;color:var(--blue);margin-top:4px;">{{ $sekretaris->email }}</div>
                                @endif
                            </div>
                        @endif

                        @if($gkm)
                            <div class="org-node org-node-wakil" style="flex:1;min-width:260px;max-width:340px;border-top-color:var(--accent);">
                                <div class="org-avatar">
                                    @if($gkm->foto)
                                        <img src="{{ asset('storage/' . $gkm->foto) }}" alt="{{ $gkm->nama }}">
                                    @else
                                        <x-icon name="user" size="40" style="color:var(--accent);" />
                                    @endif
                                </div>
                                <span class="org-badge" style="background:var(--accent-light);color:var(--accent);border:1px solid rgba(154,107,47,0.22);">
                                    Gugus Kendali Mutu (GKM)
                                </span>
                                <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">{{ $gkm->nama }}</h4>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $gkm->bidang_keahlian ?? 'S1 Bisnis Digital UNIDHA' }}</div>
                                @if($gkm->email)
                                    <div style="font-size:12px;color:var(--accent);margin-top:4px;">{{ $gkm->email }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Garis penghubung ke Tim Dosen --}}
                <div class="org-line-v"></div>

                {{-- 3. LEVEL PENGELOLA & DOSEN PENGAMPU (DOSEN BIASA) --}}
                @if($anggota->count() > 0)
                    <div style="width:100%;margin-top:4px;">
                        <div style="text-align:center;margin-bottom:18px;">
                            <span class="org-badge org-badge-slate" style="font-size:12px;padding:5px 14px;">
                                Tim Dosen Pengajar S1 Bisnis Digital
                            </span>
                        </div>
                        <div class="org-grid-members">
                            @foreach($anggota as $m)
                                <div class="org-node org-node-member">
                                    <div class="org-avatar" style="width:78px;height:78px;margin-bottom:10px;">
                                        @if($m->foto)
                                            <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nama }}">
                                        @else
                                            <x-icon name="user" size="34" style="color:#64748b;" />
                                        @endif
                                    </div>
                                    <span class="org-badge org-badge-slate" style="font-size:11px;margin-bottom:6px;">
                                        {{ $m->jabatan_struktural ?? 'Dosen Biasa' }}
                                    </span>
                                    <h5 style="font-size:14.5px;font-weight:700;color:var(--navy);margin-bottom:3px;text-align:center;">
                                        {{ $m->nama }}
                                    </h5>
                                    <div style="font-size:11.5px;color:var(--text-muted);text-align:center;">
                                        {{ $m->bidang_keahlian ?? 'S1 Bisnis Digital UNIDHA' }}
                                    </div>
                                    @if($m->email)
                                        <div style="font-size:11.5px;color:var(--primary);margin-top:6px;word-break:break-all;">
                                            {{ $m->email }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div style="text-align:center;margin-top:48px;">
                <a href="{{ route('dosen.index') }}" class="btn btn-primary">
                    <x-icon name="users" size="15" />
                    <span>Lihat Profil Lengkap Dosen & Tenaga Pengajar</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
