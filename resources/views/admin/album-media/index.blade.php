@extends('admin.layouts.app')
@section('title', 'Album Media Prodi (Foto & Video)')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Album Media Prodi</span>
</div>

<!-- Header Aksi & Filter Bar -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:14px;">
    <!-- Filter Tabs -->
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('admin.album-media.index', ['status' => 'all', 'search' => $search]) }}"
           class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Semua Album</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['all'] }}</span>
        </a>
        <a href="{{ route('admin.album-media.index', ['status' => 'published', 'search' => $search]) }}"
           class="btn btn-sm {{ $status === 'published' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Dipublikasikan</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['published'] }}</span>
        </a>
        <a href="{{ route('admin.album-media.index', ['status' => 'draft', 'search' => $search]) }}"
           class="btn btn-sm {{ $status === 'draft' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:999px;">
            <span>Draft</span>
            <span class="badge" style="background:rgba(255,255,255,0.25);color:inherit;margin-left:4px;">{{ $counts['draft'] }}</span>
        </a>
    </div>

    <!-- Buat Album Baru Button -->
    <a href="{{ route('admin.album-media.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Buat Album Baru</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="image" size="18" style="color:var(--primary);" />
            <span>Koleksi Album Media Prodi</span>
        </h3>

        <form method="GET" action="{{ route('admin.album-media.index') }}" class="search-bar" style="margin-left:auto;">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul album...">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            @if($search)
                <a href="{{ route('admin.album-media.index', ['status' => $status]) }}" class="btn btn-sm btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="card-body no-pad">
        @if($albums->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:75px;">Sampul</th>
                            <th>Judul Album</th>
                            <th style="width:140px;">Tanggal Album</th>
                            <th style="width:160px;">Isi Media</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:130px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($albums as $album)
                            <tr>
                                <td>
                                    <div style="position:relative;width:58px;height:58px;border-radius:10px;overflow:hidden;background:#0f172a;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                                        @if($album->cover_url)
                                            @if($album->cover_item && $album->cover_item->is_video)
                                                <video src="{{ $album->cover_url }}" preload="metadata" style="width:100%;height:100%;object-fit:cover;"></video>
                                                <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center;color:#fff;">
                                                    <x-icon name="play" size="16" />
                                                </div>
                                            @else
                                                <img src="{{ $album->cover_url }}" alt="{{ $album->judul }}" style="width:100%;height:100%;object-fit:cover;">
                                            @endif
                                        @else
                                            <div style="color:#64748b;display:flex;align-items:center;justify-content:center;">
                                                <x-icon name="image" size="20" />
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.album-media.edit', $album) }}" style="font-weight:700;color:var(--navy);font-size:14px;text-decoration:none;display:inline-block;margin-bottom:3px;">
                                        {{ $album->judul }}
                                    </a>
                                    <div style="font-size:11.5px;color:var(--muted);">
                                        Slug: <code>{{ $album->slug }}</code>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;font-size:13px;color:var(--navy);">
                                        {{ $album->formatted_date }}
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <span class="badge" style="background:var(--primary-light);color:var(--primary);border:1px solid var(--border);">
                                            <x-icon name="image" size="11" /> {{ $album->foto_count }} Foto
                                        </span>
                                        <span class="badge" style="background:var(--accent-light);color:var(--accent);border:1px solid rgba(154,107,47,0.25);">
                                            <x-icon name="video" size="11" /> {{ $album->video_count }} Video
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($album->status === 'published')
                                        <span class="badge badge-success">
                                            <x-icon name="check" size="11" /> Publikasi
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            <x-icon name="clock" size="11" /> Draft
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;align-items:center;gap:6px;">
                                        @if($album->status === 'published')
                                            <a href="{{ route('media-prodi.show', $album->slug) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-secondary"
                                               title="Lihat Halaman Publik Album"
                                               style="padding:5px 8px;border-radius:8px;">
                                                <x-icon name="eye" size="13" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.album-media.edit', $album) }}"
                                           class="btn btn-sm btn-secondary"
                                           title="Kelola Media & Edit Album"
                                           style="padding:5px 8px;border-radius:8px;">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.album-media.destroy', $album) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus album &quot;{{ $album->judul }}&quot; beserta SELURUH foto dan video di dalamnya?');"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm"
                                                    style="padding:5px 8px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;"
                                                    title="Hapus Album">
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
                {{ $albums->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon" style="background:var(--primary-light);color:var(--primary);border-radius:12px;border:1px solid var(--border);">
                    <x-icon name="image" size="28" />
                </div>
                <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin:14px 0 6px;">Belum Ada Album Media</h4>
                <p style="font-size:13px;color:var(--muted);max-width:380px;margin:0 auto 18px;">
                    Belum ada album media kegiatan yang dibuat. Klik tombol di bawah untuk membuat album baru.
                </p>
                <a href="{{ route('admin.album-media.create') }}" class="btn btn-primary btn-sm">
                    <x-icon name="plus" size="14" />
                    <span>Buat Album Sekarang</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

