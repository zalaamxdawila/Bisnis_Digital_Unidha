@extends('public.layouts.app')

@section('title', $album->judul . ' — Dokumentasi HIMBIG UNIDHA')
@section('meta_description', Str::limit($album->deskripsi ?: ('Dokumentasi kegiatan ' . $album->judul . ' HIMBIG Universitas Dharma Andalas.'), 155))

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Kemahasiswaan</span>
            <span>›</span>
            <a href="{{ route('kemahasiswaan.himbig') }}">HIMBIG</a>
            <span>›</span>
            <span>Album Foto</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="image" size="13" />
            <span>Dokumentasi Kegiatan HIMBIG</span>
        </div>
        <h1 class="page-banner-title">{{ $album->judul }}</h1>
        <p class="page-banner-desc">
            @if($album->tanggal_kegiatan)
                Pelaksanaan: {{ $album->formatted_tanggal }} • 
            @endif
            Koleksi {{ $album->photos->count() }} Foto Dokumentasi
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="display:flex;flex-direction:column;gap:32px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <a href="{{ route('kemahasiswaan.himbig') }}#album" class="btn btn-secondary btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                    <x-icon name="arrow-left" size="14" />
                    <span>Kembali ke Halaman HIMBIG</span>
                </a>
            </div>

            @if($album->deskripsi)
                <div class="neu-card" style="padding:22px;">
                    <h3 style="font-size:17px;font-weight:700;color:var(--navy);margin-bottom:8px;">Tentang Kegiatan Ini</h3>
                    <p style="font-size:14px;color:#334155;line-height:1.7;">
                        {{ $album->deskripsi }}
                    </p>
                </div>
            @endif

            {{-- Photo Gallery --}}
            <div class="neu-card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;border-bottom:1px solid var(--border-soft);padding-bottom:14px;">
                    <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin:0;display:flex;align-items:center;gap:8px;">
                        <x-icon name="camera" size="18" style="color:var(--primary);" />
                        <span>Koleksi Foto Dokumentasi</span>
                    </h3>
                    <span style="font-size:12.5px;color:var(--text-muted);font-weight:600;">
                        {{ $album->photos->count() }} Foto
                    </span>
                </div>

                @if($album->photos->count() > 0)
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;">
                        @foreach($album->photos as $ph)
                            <div style="border-radius:12px;overflow:hidden;background:#0f172a;box-shadow:var(--neu-shadow-sm);border:1px solid var(--border-soft);position:relative;group">
                                <a href="{{ asset('storage/' . $ph->foto) }}" target="_blank" style="display:block;height:200px;overflow:hidden;">
                                    <img src="{{ asset('storage/' . $ph->foto) }}" alt="{{ $album->judul }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s;" class="gallery-photo" loading="lazy">
                                </a>
                                @if($ph->caption)
                                    <div style="padding:10px 14px;background:#ffffff;font-size:12.5px;color:#475569;border-top:1px solid var(--border-soft);">
                                        {{ $ph->caption }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:48px 16px;color:var(--text-muted);font-size:14px;">
                        Foto dokumentasi dalam album ini sedang diunggah oleh pengurus.
                    </div>
                @endif
            </div>

            {{-- Other Albums --}}
            @if(isset($otherAlbums) && $otherAlbums->count() > 0)
                <div class="neu-card">
                    <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:18px;">
                        Dokumentasi Kegiatan Lainnya
                    </h3>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;">
                        @foreach($otherAlbums as $oa)
                            <a href="{{ route('kemahasiswaan.himbig.album', $oa->slug) }}" style="display:flex;align-items:center;gap:12px;background:#f8fafc;padding:12px;border-radius:10px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);text-decoration:none;transition:transform 0.2s;">
                                <div style="width:50px;height:50px;border-radius:8px;overflow:hidden;background:#0f172a;flex-shrink:0;">
                                    @if($oa->foto_sampul)
                                        <img src="{{ asset('storage/' . $oa->foto_sampul) }}" alt="{{ $oa->judul }}" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                            <x-icon name="image" size="18" />
                                        </div>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:13.5px;font-weight:700;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $oa->judul }}
                                    </div>
                                    <div style="font-size:11.5px;color:var(--text-muted);">
                                        {{ $oa->photos_count }} Foto • {{ $oa->formatted_tanggal }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .gallery-photo:hover {
        transform: scale(1.05);
    }
</style>
@endpush
@endsection
