@extends('public.layouts.app')

@section('title', 'Pengumuman Resmi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Pengumuman resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Pengumuman</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="megaphone" size="13" />
            <span>Pemberitahuan Resmi</span>
        </div>
        <h1 class="page-banner-title">Pengumuman Akademik & Kemahasiswaan</h1>
        <p class="page-banner-desc">
            Informasi penting terkait jadwal registrasi, perkuliahan, ujian, beasiswa, dan kebijakan prodi.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="neu-card" style="margin-bottom:32px;padding:16px 20px;">
            <form method="GET" action="{{ route('pengumuman.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul pengumuman..." style="max-width:360px;">
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                <div style="margin-left:auto;display:flex;align-items:center;gap:8px;">
                    <a href="{{ route('berita.index') }}" class="btn btn-sm btn-secondary">Berita</a>
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-sm btn-primary">Pengumuman</a>
                    <a href="{{ route('agenda.index') }}" class="btn btn-sm btn-secondary">Agenda</a>
                </div>
            </form>
        </div>

        @if($posts->count() > 0)
            <div style="display:flex;flex-direction:column;gap:18px;">
                @foreach($posts as $item)
                    <div class="neu-card" style="display:flex;align-items:flex-start;gap:20px;padding:22px;flex-wrap:wrap;">
                        <div style="width:48px;height:48px;border-radius:10px;background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid rgba(154,107,47,0.22);">
                            <x-icon name="megaphone" size="24" />
                        </div>
                        <div style="flex:1;min-width:260px;">
                            <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:var(--text-muted);margin-bottom:6px;">
                                <x-icon name="calendar" size="13" />
                                <span>{{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}</span>
                                @if($item->is_pinned)
                                    <span class="badge badge-warning">Penting</span>
                                @endif
                            </div>
                            <h3 style="font-size:17px;font-weight:700;color:var(--navy);margin-bottom:8px;">
                                <a href="{{ route('post.show', $item->slug) }}" style="color:inherit;">{{ $item->title }}</a>
                            </h3>
                            <p style="font-size:13.5px;color:var(--text-muted);line-height:1.6;margin-bottom:12px;">
                                {{ Str::limit($item->excerpt ?: strip_tags($item->content), 140) }}
                            </p>
                            <a href="{{ route('post.show', $item->slug) }}" class="btn btn-secondary btn-sm">
                                <span>Detail Pengumuman</span>
                                <x-icon name="arrow-right" size="12" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="margin-top:36px;">
                {{ $posts->links() }}
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:12px;background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;border:1px solid rgba(154,107,47,0.22);">
                    <x-icon name="megaphone" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada Pengumuman Aktif</h3>
                <p style="color:var(--text-muted);font-size:14px;">Pengumuman resmi dari prodi akan ditampilkan pada bagian ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
