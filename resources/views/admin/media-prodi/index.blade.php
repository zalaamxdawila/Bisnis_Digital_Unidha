@extends('admin.layouts.app')
@section('title', 'Media Prodi (Foto & Video)')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Media Prodi</span>
</div>

<!-- Header Aksi & Filter Bar -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:14px;">
    <!-- Filter Tabs -->
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('admin.media-prodi.index', ['filter' => 'all', 'search' => $search]) }}"
           class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Semua Media</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['all'] }}</span>
        </a>
        <a href="{{ route('admin.media-prodi.index', ['filter' => 'foto', 'search' => $search]) }}"
           class="btn btn-sm {{ $filter === 'foto' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <x-icon name="image" size="13" />
            <span>Foto</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['foto'] }}</span>
        </a>
        <a href="{{ route('admin.media-prodi.index', ['filter' => 'video', 'search' => $search]) }}"
           class="btn btn-sm {{ $filter === 'video' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <x-icon name="video" size="13" />
            <span>Video</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['video'] }}</span>
        </a>
        <a href="{{ route('admin.media-prodi.index', ['filter' => 'published', 'search' => $search]) }}"
           class="btn btn-sm {{ $filter === 'published' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Dipublikasikan</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['published'] }}</span>
        </a>
        <a href="{{ route('admin.media-prodi.index', ['filter' => 'draft', 'search' => $search]) }}"
           class="btn btn-sm {{ $filter === 'draft' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Draft</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['draft'] }}</span>
        </a>
    </div>

    <!-- Upload Button -->
    <a href="{{ route('admin.media-prodi.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Unggah Media Baru</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="image" size="18" style="color:var(--primary);" />
            <span>Koleksi Media Prodi (Foto & Video)</span>
        </h3>

        <form method="GET" action="{{ route('admin.media-prodi.index') }}" class="search-bar" style="margin-left:auto;">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul media...">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            @if($search)
                <a href="{{ route('admin.media-prodi.index', ['filter' => $filter]) }}" class="btn btn-sm btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="card-body no-pad">
        @if($mediaList->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:75px;">Pratinjau</th>
                            <th>Judul & Deskripsi</th>
                            <th style="width:110px;">Jenis</th>
                            <th style="width:130px;">Tanggal Kegiatan</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:80px;text-align:center;">Unduh</th>
                            <th style="width:130px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mediaList as $item)
                            <tr>
                                <td>
                                    <div style="position:relative;width:56px;height:56px;border-radius:10px;overflow:hidden;background:#0f172a;display:flex;align-items:center;justify-content:center;cursor:pointer;border:1px solid var(--border);"
                                         onclick="openPreviewModal('{{ $item->jenis }}', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}')">
                                        @if($item->is_foto)
                                            <img src="{{ $item->url }}" alt="{{ $item->judul }}" style="width:100%;height:100%;object-fit:cover;">
                                        @else
                                            <video src="{{ $item->url }}" preload="metadata" style="width:100%;height:100%;object-fit:cover;"></video>
                                            <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center;color:#fff;">
                                                <x-icon name="play" size="18" />
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:700;color:var(--navy);font-size:14px;margin-bottom:3px;">
                                        {{ $item->judul }}
                                    </div>
                                    @if($item->deskripsi)
                                        <div class="text-muted" style="font-size:12px;margin-bottom:4px;line-height:1.4;">
                                            {{ Str::limit($item->deskripsi, 60) }}
                                        </div>
                                    @endif
                                    <div style="display:flex;align-items:center;gap:10px;font-size:11px;color:var(--muted);">
                                        <span><x-icon name="file" size="11" /> {{ $item->original_name ?: basename($item->file_path) }}</span>
                                        <span>•</span>
                                        <span>{{ $item->formatted_size }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($item->is_video)
                                        <span class="badge" style="background:#f3e8ff;color:#7e22ce;border:1px solid #d8b4fe;">
                                            <x-icon name="video" size="11" /> Video
                                        </span>
                                    @else
                                        <span class="badge" style="background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;">
                                            <x-icon name="image" size="11" /> Foto
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->tanggal_kegiatan)
                                        <div style="font-weight:600;font-size:13px;color:var(--navy);">
                                            {{ $item->tanggal_kegiatan->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">Kegiatan</div>
                                    @else
                                        <div style="font-size:13px;color:var(--text);">
                                            {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : '-' }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">Upload</div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status === 'published')
                                        <span class="badge badge-success">
                                            <x-icon name="check" size="11" /> Publikasi
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            <x-icon name="clock" size="11" /> Draft
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ route('admin.media-prodi.download', $item) }}"
                                       class="btn btn-sm btn-secondary"
                                       title="Unduh file {{ $item->download_filename }}"
                                       style="padding:5px 8px;border-radius:8px;">
                                        <x-icon name="download" size="13" />
                                        <span style="font-size:11px;">{{ $item->downloads }}</span>
                                    </a>
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;align-items:center;gap:6px;">
                                        <button type="button"
                                                class="btn btn-sm btn-secondary"
                                                title="Pratinjau"
                                                style="padding:5px 8px;border-radius:8px;"
                                                onclick="openPreviewModal('{{ $item->jenis }}', '{{ $item->url }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi ?? '') }}')">
                                            <x-icon name="eye" size="13" />
                                        </button>
                                        <a href="{{ route('admin.media-prodi.edit', $item) }}"
                                           class="btn btn-sm btn-secondary"
                                           title="Edit Media"
                                           style="padding:5px 8px;border-radius:8px;">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.media-prodi.destroy', $item) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus media ini?');"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm"
                                                    style="padding:5px 8px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;"
                                                    title="Hapus Media">
                                                <x-icon name="trash" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding:16px 20px;border-top:1px solid var(--border-soft);">
                {{ $mediaList->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon" style="background:var(--primary-light);color:var(--primary);border-radius:12px;border:1px solid var(--border);">
                    <x-icon name="image" size="28" />
                </div>
                <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin:14px 0 6px;">Tidak ada media ditemukan</h4>
                <p style="font-size:13px;color:var(--muted);max-width:380px;margin:0 auto 18px;">
                    Belum ada foto atau video pada filter ini. Klik tombol di bawah untuk mengunggah media baru prodi.
                </p>
                <a href="{{ route('admin.media-prodi.create') }}" class="btn btn-primary btn-sm">
                    <x-icon name="plus" size="14" />
                    <span>Unggah Media Sekarang</span>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal Pratinjau CMS -->
<div id="mediaPreviewModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.85);z-index:9999;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px);" onclick="closePreviewModal()">
    <div style="position:relative;background:#fff;border-radius:16px;max-width:800px;width:100%;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);" onclick="event.stopPropagation()">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #e2e8f0;background:#f8fafc;">
            <div style="font-weight:700;font-size:15px;color:#0f172a;" id="modalPreviewTitle">Pratinjau Media</div>
            <button type="button" onclick="closePreviewModal()" style="background:none;border:none;cursor:pointer;color:#64748b;display:flex;align-items:center;padding:4px;" aria-label="Tutup">
                <x-icon name="x" size="20" />
            </button>
        </div>
        <div style="padding:16px;background:#0f172a;display:flex;align-items:center;justify-content:center;min-height:280px;max-height:60vh;overflow:hidden;" id="modalPreviewContainer">
            <!-- Disisipkan via JS -->
        </div>
        <div style="padding:14px 20px;background:#fff;border-top:1px solid #e2e8f0;" id="modalPreviewCaption">
            <p id="modalPreviewDesc" style="margin:0;font-size:13px;color:#475569;line-height:1.5;"></p>
        </div>
    </div>
</div>

<script>
function openPreviewModal(jenis, url, title, desc) {
    const modal = document.getElementById('mediaPreviewModal');
    const container = document.getElementById('modalPreviewContainer');
    const titleEl = document.getElementById('modalPreviewTitle');
    const descEl = document.getElementById('modalPreviewDesc');

    titleEl.textContent = title;
    descEl.textContent = desc || 'Tidak ada deskripsi.';

    if (jenis === 'video') {
        container.innerHTML = `<video src="${url}" controls autoplay style="max-width:100%;max-height:55vh;border-radius:8px;outline:none;background:#000;"></video>`;
    } else {
        container.innerHTML = `<img src="${url}" alt="${title}" style="max-width:100%;max-height:55vh;object-fit:contain;border-radius:8px;">`;
    }

    modal.style.display = 'flex';
}

function closePreviewModal() {
    const modal = document.getElementById('mediaPreviewModal');
    const container = document.getElementById('modalPreviewContainer');
    // Hentikan video jika sedang diputar
    const video = container.querySelector('video');
    if (video) {
        video.pause();
    }
    container.innerHTML = '';
    modal.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePreviewModal();
    }
});
</script>
@endsection

