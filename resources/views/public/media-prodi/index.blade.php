@extends('public.layouts.app')

@section('title', 'Media Prodi Bisnis Digital UNIDHA — ' . ($siteSettings['site_name'] ?? 'Universitas Dharma Andalas'))
@section('meta_description', 'Dokumentasi kegiatan, aktivitas akademik, seminar bisnis digital, dan berbagai momen Program Studi S1 Bisnis Digital UNIDHA.')

@section('content')
<!-- Page Banner Header -->
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Media Prodi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="image" size="13" />
            <span>Dokumentasi & Galeri Resmi</span>
        </div>
        <h1 class="page-banner-title">Media Prodi Bisnis Digital UNIDHA</h1>
        <p class="page-banner-desc">
            Dokumentasi kegiatan, aktivitas akademik, dan berbagai momen Program Studi Bisnis Digital UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="neu-card" style="margin-bottom:32px;padding:20px 24px;">
            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('media-prodi.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
                @if($selectedJenis !== 'all')
                    <input type="hidden" name="jenis" value="{{ $selectedJenis }}">
                @endif
                <div style="flex:1;min-width:260px;position:relative;">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           class="form-control"
                           placeholder="Cari dokumentasi atau judul media..."
                           style="padding-left:38px;">
                    <div style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none;">
                        <x-icon name="search" size="16" />
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                @if($search || $selectedJenis !== 'all')
                    <a href="{{ route('media-prodi.index') }}" class="btn btn-secondary btn-sm" title="Hapus Filter">
                        <x-icon name="refresh" size="13" />
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            <!-- Filter Buttons: Semua Media, Foto, Video -->
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;border-top:1px solid var(--border-soft);padding-top:16px;">
                <span style="font-size:13px;font-weight:700;color:var(--navy);margin-right:4px;">Filter Media:</span>

                <!-- Semua Media -->
                <a href="{{ route('media-prodi.index', array_filter(['q' => $search])) }}"
                   class="btn btn-sm {{ $selectedJenis === 'all' ? 'btn-primary' : 'btn-secondary' }}"
                   style="border-radius:999px;">
                    <span>Semua Media</span>
                    <span style="font-size:11px;padding:2px 7px;border-radius:999px;background:rgba(255,255,255,0.22);margin-left:4px;">
                        {{ $totalCount }}
                    </span>
                </a>

                <!-- Foto -->
                <a href="{{ route('media-prodi.index', array_filter(['jenis' => 'foto', 'q' => $search])) }}"
                   class="btn btn-sm {{ $selectedJenis === 'foto' ? 'btn-primary' : 'btn-secondary' }}"
                   style="border-radius:999px;">
                    <x-icon name="image" size="13" />
                    <span>Foto</span>
                    <span style="font-size:11px;padding:2px 7px;border-radius:999px;background:rgba(255,255,255,0.22);margin-left:4px;">
                        {{ $fotoCount }}
                    </span>
                </a>

                <!-- Video -->
                <a href="{{ route('media-prodi.index', array_filter(['jenis' => 'video', 'q' => $search])) }}"
                   class="btn btn-sm {{ $selectedJenis === 'video' ? 'btn-primary' : 'btn-secondary' }}"
                   style="border-radius:999px;">
                    <x-icon name="video" size="13" />
                    <span>Video</span>
                    <span style="font-size:11px;padding:2px 7px;border-radius:999px;background:rgba(255,255,255,0.22);margin-left:4px;">
                        {{ $videoCount }}
                    </span>
                </a>
            </div>
        </div>

        <!-- Grid Koleksi Media -->
        @if(isset($mediaList) && $mediaList->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:24px;">
                @foreach($mediaList as $item)
                    <div class="neu-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;border-radius:16px;">
                        <!-- Media Header (Image / Video Player) -->
                        <div style="position:relative;background:#0f172a;overflow:hidden;height:230px;display:flex;align-items:center;justify-content:center;">
                            @if($item->is_foto)
                                <img src="{{ $item->url }}"
                                     alt="{{ $item->judul }}"
                                     loading="lazy"
                                     style="width:100%;height:100%;object-fit:cover;cursor:pointer;transition:transform 0.4s ease;"
                                     onmouseover="this.style.transform='scale(1.04)'"
                                     onmouseout="this.style.transform='scale(1)'"
                                     onclick="openPublicLightbox('foto', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}', '{{ route('media-prodi.download', $item) }}', '{{ $item->download_filename }}')">

                                <!-- Badge Foto -->
                                <div style="position:absolute;top:12px;left:12px;background:rgba(15,118,110,0.92);color:#fff;backdrop-filter:blur(6px);padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:5px;box-shadow:0 2px 8px rgba(0,0,0,0.25);">
                                    <x-icon name="image" size="12" />
                                    <span>FOTO</span>
                                </div>

                                <!-- Overlay Klik Preview -->
                                <button type="button"
                                        aria-label="Buka foto layar penuh"
                                        style="position:absolute;bottom:12px;right:12px;background:rgba(0,0,0,0.65);color:#fff;border:none;padding:6px 10px;border-radius:8px;font-size:12px;display:inline-flex;align-items:center;gap:5px;cursor:pointer;backdrop-filter:blur(4px);"
                                        onclick="openPublicLightbox('foto', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}', '{{ route('media-prodi.download', $item) }}', '{{ $item->download_filename }}')">
                                    <x-icon name="eye" size="13" />
                                    <span>Pratinjau</span>
                                </button>
                            @else
                                <!-- Video Player Preview -->
                                <video src="{{ $item->url }}"
                                       controls
                                       preload="metadata"
                                       playsinline
                                       style="width:100%;height:100%;object-fit:cover;background:#000;outline:none;">
                                </video>

                                <!-- Badge Video -->
                                <div style="position:absolute;top:12px;left:12px;background:rgba(126,34,206,0.92);color:#fff;backdrop-filter:blur(6px);padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:5px;box-shadow:0 2px 8px rgba(0,0,0,0.25);pointer-events:none;">
                                    <x-icon name="video" size="12" />
                                    <span>VIDEO</span>
                                </div>

                                <!-- Tombol Modal Player -->
                                <button type="button"
                                        aria-label="Putar video di modal"
                                        style="position:absolute;top:12px;right:12px;background:rgba(0,0,0,0.65);color:#fff;border:none;padding:6px 10px;border-radius:8px;font-size:12px;display:inline-flex;align-items:center;gap:5px;cursor:pointer;backdrop-filter:blur(4px);"
                                        onclick="openPublicLightbox('video', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}', '{{ route('media-prodi.download', $item) }}', '{{ $item->download_filename }}')">
                                    <x-icon name="maximize" size="13" />
                                </button>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div style="padding:18px 20px;flex:1;display:flex;flex-direction:column;">
                            <!-- Tanggal & Info -->
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--text-muted);margin-bottom:8px;">
                                <x-icon name="calendar" size="13" style="color:var(--primary);" />
                                <span>{{ $item->display_date }}</span>
                                <span>•</span>
                                <span>{{ $item->formatted_size }}</span>
                            </div>

                            <!-- Judul Media -->
                            <h3 style="font-size:16px;font-weight:800;color:var(--navy);line-height:1.4;margin-bottom:8px;">
                                {{ $item->judul }}
                            </h3>

                            <!-- Deskripsi Singkat -->
                            @if($item->deskripsi)
                                <p style="font-size:13px;color:var(--text-muted);line-height:1.55;margin-bottom:16px;flex:1;">
                                    {{ Str::limit($item->deskripsi, 90) }}
                                </p>
                            @else
                                <div style="flex:1;"></div>
                            @endif

                            <!-- Action Bar: Tombol Unduh & Preview -->
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:auto;padding-top:14px;border-top:1px solid var(--border-soft);">
                                @if($item->is_foto)
                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            onclick="openPublicLightbox('foto', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}', '{{ route('media-prodi.download', $item) }}', '{{ $item->download_filename }}')"
                                            style="padding:6px 12px;font-size:12px;">
                                        <x-icon name="eye" size="13" />
                                        <span>Lihat Foto</span>
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            onclick="openPublicLightbox('video', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}', '{{ route('media-prodi.download', $item) }}', '{{ $item->download_filename }}')"
                                            style="padding:6px 12px;font-size:12px;">
                                        <x-icon name="play" size="13" />
                                        <span>Layar Penuh</span>
                                    </button>
                                @endif

                                <!-- Tombol Unduh Media -->
                                <a href="{{ route('media-prodi.download', $item) }}"
                                   class="btn btn-primary btn-sm"
                                   style="padding:6px 14px;font-size:12px;border-radius:8px;"
                                   title="Unduh file {{ $item->download_filename }}">
                                    <x-icon name="download" size="13" />
                                    <span>Unduh</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top:36px;display:flex;justify-content:center;">
                {{ $mediaList->links() }}
            </div>
        @else
            <!-- State Saat Data Kosong -->
            <div class="neu-card" style="text-align:center;padding:56px 24px;">
                <div style="width:64px;height:64px;border-radius:18px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:var(--neu-btn);">
                    <x-icon name="image" size="32" />
                </div>
                <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada Media Ditemukan</h3>
                <p style="color:var(--text-muted);font-size:14px;max-width:440px;margin:0 auto 20px;">
                    Tidak ada media foto atau video yang sesuai dengan filter atau kata kunci yang Anda cari.
                </p>
                <a href="{{ route('media-prodi.index') }}" class="btn btn-primary btn-sm">
                    <x-icon name="refresh" size="14" />
                    <span>Tampilkan Semua Media</span>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal Lightbox / Player Media Publik -->
<div id="publicMediaModal"
     style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.92);z-index:99999;align-items:center;justify-content:center;padding:16px;backdrop-filter:blur(8px);"
     onclick="closePublicLightbox()">

    <div style="position:relative;background:#ffffff;border-radius:20px;max-width:920px;width:100%;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 25px 60px -15px rgba(0,0,0,0.6);"
         onclick="event.stopPropagation()">

        <!-- Header Modal -->
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 24px;border-bottom:1px solid #e2e8f0;background:#f8fafc;">
            <div style="display:flex;align-items:center;gap:10px;">
                <span id="publicModalBadge" class="badge" style="font-size:11px;padding:3px 8px;">-</span>
                <strong id="publicModalTitle" style="font-size:15px;color:var(--navy);letter-spacing:-0.2px;">Media Prodi</strong>
            </div>
            <button type="button"
                    onclick="closePublicLightbox()"
                    style="background:none;border:none;cursor:pointer;color:#64748b;display:flex;align-items:center;padding:6px;border-radius:8px;"
                    aria-label="Tutup pratinjau">
                <x-icon name="x" size="22" />
            </button>
        </div>

        <!-- Media Display Area -->
        <div id="publicModalContainer" style="background:#0a0f1d;display:flex;align-items:center;justify-content:center;min-height:300px;max-height:62vh;overflow:hidden;">
            <!-- Konten gambar / video diinject via Javascript -->
        </div>

        <!-- Footer Modal (Deskripsi & Tombol Download) -->
        <div style="padding:16px 24px;background:#ffffff;border-top:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <div style="flex:1;min-width:200px;">
                <p id="publicModalDesc" style="margin:0;font-size:13.5px;color:var(--text);line-height:1.5;"></p>
                <div id="publicModalFilename" style="font-size:11.5px;color:var(--text-muted);margin-top:4px;"></div>
            </div>
            <div>
                <a id="publicModalDownloadBtn"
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
function openPublicLightbox(jenis, url, title, desc, downloadUrl, filename) {
    const modal = document.getElementById('publicMediaModal');
    const container = document.getElementById('publicModalContainer');
    const badgeEl = document.getElementById('publicModalBadge');
    const titleEl = document.getElementById('publicModalTitle');
    const descEl = document.getElementById('publicModalDesc');
    const fileEl = document.getElementById('publicModalFilename');
    const downloadBtn = document.getElementById('publicModalDownloadBtn');

    titleEl.textContent = title;
    descEl.textContent = desc || 'Dokumentasi Program Studi S1 Bisnis Digital UNIDHA.';
    fileEl.textContent = 'Nama File: ' + filename;
    downloadBtn.href = downloadUrl;
    downloadBtn.setAttribute('title', 'Unduh ' + filename);

    if (jenis === 'video') {
        badgeEl.className = 'badge';
        badgeEl.style.background = '#f3e8ff';
        badgeEl.style.color = '#7e22ce';
        badgeEl.style.border = '1px solid #d8b4fe';
        badgeEl.textContent = 'VIDEO PRODI';

        container.innerHTML = `<video src="${url}" controls autoplay playsinline style="max-width:100%;max-height:58vh;width:100%;height:auto;border-radius:4px;outline:none;background:#000;"></video>`;
    } else {
        badgeEl.className = 'badge';
        badgeEl.style.background = '#e0f2fe';
        badgeEl.style.color = '#0369a1';
        badgeEl.style.border = '1px solid #bae6fd';
        badgeEl.textContent = 'FOTO PRODI';

        container.innerHTML = `<img src="${url}" alt="${title}" style="max-width:100%;max-height:58vh;object-fit:contain;border-radius:4px;">`;
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden'; // Cegah background scroll saat modal aktif
}

function closePublicLightbox() {
    const modal = document.getElementById('publicMediaModal');
    const container = document.getElementById('publicModalContainer');

    const video = container.querySelector('video');
    if (video) {
        video.pause();
    }
    container.innerHTML = '';
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePublicLightbox();
    }
});
</script>
@endsection

