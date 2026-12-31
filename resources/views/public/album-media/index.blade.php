@extends('public.layouts.app')

@section('title', 'Album Media Prodi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Dokumentasi kegiatan, seminar, workshop, kemah bakti, dan aktivitas Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<!-- Page Banner Header -->
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Album Media Prodi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="image" size="13" />
            <span>Dokumentasi Kegiatan & Aktivitas Kampus</span>
        </div>
        <h1 class="page-banner-title">Album Media Prodi</h1>
        <p class="page-banner-desc">
            Kumpulan dokumentasi visual foto dan video dari berbagai kegiatan akademik, kemahasiswaan, workshop, seminar, dan momen penting di Program Studi Bisnis Digital UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <!-- Search Bar -->
        <div class="neu-card" style="margin-bottom:32px;padding:18px 24px;">
            <form method="GET" action="{{ route('media-prodi.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <div style="flex:1;min-width:260px;position:relative;">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           class="form-control"
                           placeholder="Cari album kegiatan (contoh: Kemah Bakti, Seminar, Wisuda)..."
                           style="padding-left:38px;">
                    <div style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none;">
                        <x-icon name="search" size="16" />
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari Album</span>
                </button>
                @if($search)
                    <a href="{{ route('media-prodi.index') }}" class="btn btn-secondary btn-sm" title="Reset Pencarian">
                        <x-icon name="refresh" size="13" />
                        <span>Reset</span>
                    </a>
                @endif
            </form>
        </div>

        <!-- Grid Album Kegiatan -->
        @if(isset($albums) && $albums->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(320px, 1fr));gap:28px;">
                @foreach($albums as $album)
                    <a href="{{ route('media-prodi.show', $album->slug) }}"
                       class="neu-card"
                       style="padding:0;overflow:hidden;text-decoration:none;display:flex;flex-direction:column;border-radius:18px;transition:transform 0.3s ease, box-shadow 0.3s ease;"
                       onmouseover="this.style.transform='translateY(-6px)'"
                       onmouseout="this.style.transform='translateY(0)'">

                        <!-- Sampul Album -->
                        <div style="position:relative;height:220px;background:#0f172a;overflow:hidden;">
                            @if($album->cover_url)
                                @if($album->cover_item && $album->cover_item->is_video)
                                    <video src="{{ $album->cover_url }}" preload="metadata" style="width:100%;height:100%;object-fit:cover;"></video>
                                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;color:#fff;">
                                        <div style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,0.25);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;">
                                            <x-icon name="play" size="20" />
                                        </div>
                                    </div>
                                @else
                                    <img src="{{ $album->cover_url }}"
                                         alt="{{ $album->judul }}"
                                         loading="lazy"
                                         style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s ease;">
                                @endif
                            @else
                                <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;">
                                    <x-icon name="image" size="36" />
                                </div>
                            @endif

                            <!-- Badges Jumlah Media -->
                            <div style="position:absolute;bottom:12px;left:12px;display:flex;gap:6px;">
                                @if($album->foto_count > 0)
                                    <span style="background:rgba(15,30,51,0.88);backdrop-filter:blur(6px);color:#ffffff;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
                                        <x-icon name="image" size="11" /> {{ $album->foto_count }} Foto
                                    </span>
                                @endif
                                @if($album->video_count > 0)
                                    <span style="background:rgba(15,30,51,0.88);backdrop-filter:blur(6px);color:#e5c687;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
                                        <x-icon name="video" size="11" /> {{ $album->video_count }} Video
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Info Album -->
                        <div style="padding:20px 22px;flex:1;display:flex;flex-direction:column;justify-content:space-between;">
                            <div>
                                <!-- Tanggal Album -->
                                <div style="font-size:12.5px;color:var(--primary);font-weight:700;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                                    <x-icon name="calendar" size="13" />
                                    <span>{{ $album->formatted_date }}</span>
                                </div>

                                <!-- Judul Album -->
                                <h3 style="font-size:17px;font-weight:800;color:var(--navy);line-height:1.4;margin:0 0 6px;">
                                    {{ $album->judul }}
                                </h3>
                            </div>

                            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;padding-top:14px;border-top:1px solid var(--border-soft);color:var(--primary);font-size:13px;font-weight:700;">
                                <span>Buka Album</span>
                                <x-icon name="arrow-right" size="14" />
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top:36px;display:flex;justify-content:center;">
                {{ $albums->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="neu-card" style="text-align:center;padding:56px 24px;">
                <div style="width:64px;height:64px;border-radius:18px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:var(--neu-btn);">
                    <x-icon name="image" size="32" />
                </div>
                <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada Album Kegiatan</h3>
                <p style="color:var(--text-muted);font-size:14px;max-width:440px;margin:0 auto 20px;">
                    Dokumentasi kegiatan akan segera diperbarui. Silakan kembali lagi nanti.
                </p>
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                    <x-icon name="arrow-left" size="14" />
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

