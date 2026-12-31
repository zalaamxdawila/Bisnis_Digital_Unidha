@extends('public.layouts.app')

@section('title', $album->judul . ' — Album Media Prodi UNIDHA')
@section('meta_description', 'Dokumentasi foto dan video ' . $album->judul . ' - Program Studi S1 Bisnis Digital UNIDHA.')

@section('content')
<!-- Page Banner Header -->
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('media-prodi.index') }}">Album Media Prodi</a>
            <span>›</span>
            <span>{{ Str::limit($album->judul, 30) }}</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="calendar" size="13" />
            <span>{{ $album->formatted_date }}</span>
        </div>
        <h1 class="page-banner-title">{{ $album->judul }}</h1>
        <p class="page-banner-desc">
            Dokumentasi lengkap foto dan video kegiatan yang dilaksanakan pada tanggal {{ $album->formatted_date }}.
        </p>

        <!-- Tombol Kembali ke Daftar Album -->
        <div style="margin-top:20px;">
            <a href="{{ route('media-prodi.index') }}" class="btn btn-secondary btn-sm" style="display:inline-flex;align-items:center;gap:8px;">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Semua Album</span>
            </a>
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <!-- Filter Tabs dalam Album: Semua, Foto, Video -->
        <div class="neu-card" style="margin-bottom:30px;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span style="font-size:13px;font-weight:700;color:var(--navy);">Tampilkan:</span>
                <a href="{{ route('media-prodi.show', $album->slug) }}"
                   class="btn btn-sm {{ $filterJenis === 'all' ? 'btn-primary' : 'btn-secondary' }}"
                   style="border-radius:999px;">
                    <span>Semua ({{ $album->items->count() }})</span>
                </a>
                @if($fotoCount > 0)
                    <a href="{{ route('media-prodi.show', ['slug' => $album->slug, 'jenis' => 'foto']) }}"
                       class="btn btn-sm {{ $filterJenis === 'foto' ? 'btn-primary' : 'btn-secondary' }}"
                       style="border-radius:999px;">
                        <x-icon name="image" size="13" />
                        <span>Foto ({{ $fotoCount }})</span>
                    </a>
                @endif
                @if($videoCount > 0)
                    <a href="{{ route('media-prodi.show', ['slug' => $album->slug, 'jenis' => 'video']) }}"
                       class="btn btn-sm {{ $filterJenis === 'video' ? 'btn-primary' : 'btn-secondary' }}"
                       style="border-radius:999px;">
                        <x-icon name="video" size="13" />
                        <span>Video ({{ $videoCount }})</span>
                    </a>
                @endif
            </div>

            <div style="font-size:12.5px;color:var(--text-muted);">
                Total <strong>{{ $items->count() }}</strong> dokumentasi ditampilkan
            </div>
        </div>

        <!-- Grid Dokumentasi Foto & Video -->
        @if($items->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(290px, 1fr));gap:24px;">
                @foreach($items as $item)
                    <div class="neu-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;border-radius:16px;">

                        <!-- Media Display (Image / Video Player) -->
                        <div style="position:relative;height:220px;background:#0f172a;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            @if($item->is_foto)
                                <img src="{{ $item->url }}"
                                     alt="{{ $item->file_name }}"
                                     loading="lazy"
                                     style="width:100%;height:100%;object-fit:cover;cursor:pointer;transition:transform 0.4s ease;"
                                     onmouseover="this.style.transform='scale(1.04)'"
                                     onmouseout="this.style.transform='scale(1)'"
                                     onclick="openAlbumLightbox('foto', '{{ $item->url }}', '{{ addslashes($album->judul) }}', '{{ addslashes($item->file_name ?: 'Foto Dokumentasi') }}', '{{ route('media-prodi.media.download', $item) }}', '{{ $item->download_filename }}')">

                                <div style="position:absolute;top:10px;left:10px;background:rgba(27,54,93,0.92);color:#fff;backdrop-filter:blur(6px);padding:3px 9px;border-radius:999px;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
                                    <x-icon name="image" size="11" />
                                    <span>FOTO</span>
                                </div>

                                <button type="button"
                                        aria-label="Lihat Foto"
                                        style="position:absolute;bottom:10px;right:10px;background:rgba(0,0,0,0.65);color:#fff;border:none;padding:5px 9px;border-radius:8px;font-size:11.5px;display:inline-flex;align-items:center;gap:5px;cursor:pointer;backdrop-filter:blur(4px);"
                                        onclick="openAlbumLightbox('foto', '{{ $item->url }}', '{{ addslashes($album->judul) }}', '{{ addslashes($item->file_name ?: 'Foto Dokumentasi') }}', '{{ route('media-prodi.media.download', $item) }}', '{{ $item->download_filename }}')">
                                    <x-icon name="eye" size="12" />
                                    <span>Perbesar</span>
                                </button>
                            @else
                                <video src="{{ $item->url }}"
                                       controls
                                       preload="metadata"
                                       playsinline
                                       style="width:100%;height:100%;object-fit:cover;background:#000;outline:none;">
                                </video>

                                <div style="position:absolute;top:10px;left:10px;background:rgba(154,107,47,0.92);color:#fff;backdrop-filter:blur(6px);padding:3px 9px;border-radius:999px;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;gap:4px;pointer-events:none;">
                                    <x-icon name="video" size="11" />
                                    <span>VIDEO</span>
                                </div>

                                <button type="button"
                                        aria-label="Putar Layar Penuh"
                                        style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,0.65);color:#fff;border:none;padding:5px 9px;border-radius:8px;font-size:11.5px;display:inline-flex;align-items:center;gap:5px;cursor:pointer;backdrop-filter:blur(4px);"
                                        onclick="openAlbumLightbox('video', '{{ $item->url }}', '{{ addslashes($album->judul) }}', '{{ addslashes($item->file_name ?: 'Video Dokumentasi') }}', '{{ route('media-prodi.media.download', $item) }}', '{{ $item->download_filename }}')">
                                    <x-icon name="maximize" size="12" />
                                </button>
                            @endif
                        </div>

                        <!-- Card Footer Info & Download -->
                        <div style="padding:14px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;background:#fff;border-top:1px solid var(--border-soft);">
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:700;font-size:13px;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $item->file_name }}">
                                    {{ $item->file_name ?: basename($item->file_path) }}
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">
                                    {{ $item->formatted_size }}
                                </div>
                            </div>

                            <a href="{{ route('media-prodi.media.download', $item) }}"
                               class="btn btn-primary btn-sm"
                               style="padding:6px 12px;font-size:11.5px;border-radius:8px;display:inline-flex;align-items:center;gap:5px;"
                               title="Unduh {{ $item->download_filename }}">
                                <x-icon name="download" size="13" />
                                <span>Unduh</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 20px;">
                <x-icon name="image" size="32" style="color:var(--muted);margin-bottom:12px;" />
                <h4 style="font-size:17px;font-weight:700;color:var(--navy);margin:0 0 6px;">Tidak ada media ditemukan</h4>
                <p style="font-size:13px;color:var(--text-muted);margin:0;">
                    Belum ada media foto atau video untuk kategori filter ini di dalam album ini.
                </p>
            </div>
        @endif

        <!-- Tombol Navigasi Bawah -->
        <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--border-soft);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <a href="{{ route('media-prodi.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Semua Album</span>
            </a>
            <div style="font-size:13px;color:var(--muted);">
                Album: <strong>{{ $album->judul }}</strong> &bull; {{ $album->formatted_date }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Lightbox / Player Media Album -->
<div id="albumLightboxModal"
     style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.92);z-index:99999;align-items:center;justify-content:center;padding:16px;backdrop-filter:blur(8px);"
     onclick="closeAlbumLightbox()">

    <div style="position:relative;background:#ffffff;border-radius:20px;max-width:920px;width:100%;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 25px 60px -15px rgba(0,0,0,0.6);"
         onclick="event.stopPropagation()">

        <!-- Header Modal -->
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 24px;border-bottom:1px solid #e2e8f0;background:#f8fafc;">
            <div style="display:flex;align-items:center;gap:10px;">
                <span id="albumModalBadge" class="badge" style="font-size:11px;padding:3px 8px;">-</span>
                <strong id="albumModalTitle" style="font-size:15px;color:var(--navy);letter-spacing:-0.2px;">Dokumentasi</strong>
            </div>
            <button type="button"
                    onclick="closeAlbumLightbox()"
                    style="background:none;border:none;cursor:pointer;color:#64748b;display:flex;align-items:center;padding:6px;border-radius:8px;"
                    aria-label="Tutup pratinjau">
                <x-icon name="x" size="22" />
            </button>
        </div>

        <!-- Media Display Area -->
        <div id="albumModalContainer" style="background:#0a0f1d;display:flex;align-items:center;justify-content:center;min-height:300px;max-height:62vh;overflow:hidden;">
            <!-- Injected via Javascript -->
        </div>

        <!-- Footer Modal (File Info & Tombol Download) -->
        <div style="padding:16px 24px;background:#ffffff;border-top:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <div style="flex:1;min-width:200px;">
                <div id="albumModalFileName" style="font-weight:700;font-size:14px;color:var(--navy);"></div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $album->judul }} &bull; {{ $album->formatted_date }}</div>
            </div>
            <div>
                <a id="albumModalDownloadBtn"
                   href="#"
                   class="btn btn-primary btn-sm"
                   style="border-radius:8px;padding:8px 18px;display:inline-flex;align-items:center;gap:6px;">
                    <x-icon name="download" size="14" />
                    <span>Unduh File</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openAlbumLightbox(jenis, url, albumTitle, fileName, downloadUrl, downloadName) {
    const modal = document.getElementById('albumLightboxModal');
    const container = document.getElementById('albumModalContainer');
    const badgeEl = document.getElementById('albumModalBadge');
    const titleEl = document.getElementById('albumModalTitle');
    const fileEl = document.getElementById('albumModalFileName');
    const downloadBtn = document.getElementById('albumModalDownloadBtn');

    titleEl.textContent = albumTitle;
    fileEl.textContent = fileName;
    downloadBtn.href = downloadUrl;
    downloadBtn.setAttribute('title', 'Unduh ' + downloadName);

    if (jenis === 'video') {
        badgeEl.className = 'badge';
        badgeEl.style.background = '#fbf7f0';
        badgeEl.style.color = '#9a6b2f';
        badgeEl.style.border = '1px solid rgba(154,107,47,0.28)';
        badgeEl.textContent = 'VIDEO';

        container.innerHTML = `<video src="${url}" controls autoplay playsinline style="max-width:100%;max-height:58vh;width:100%;height:auto;border-radius:4px;outline:none;background:#000;"></video>`;
    } else {
        badgeEl.className = 'badge';
        badgeEl.style.background = '#eef2f7';
        badgeEl.style.color = '#1b365d';
        badgeEl.style.border = '1px solid #cbd5e1';
        badgeEl.textContent = 'FOTO';

        container.innerHTML = `<img src="${url}" alt="${fileName}" style="max-width:100%;max-height:58vh;object-fit:contain;border-radius:4px;">`;
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeAlbumLightbox() {
    const modal = document.getElementById('albumLightboxModal');
    const container = document.getElementById('albumModalContainer');

    const video = container.querySelector('video');
    if (video) video.pause();

    container.innerHTML = '';
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAlbumLightbox();
});
</script>
@endsection

