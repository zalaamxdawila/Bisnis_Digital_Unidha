@extends('public.layouts.app')

@section('title', 'Agenda Kegiatan — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Agenda kegiatan, seminar, workshop, dan jadwal penting Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Agenda</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="calendar" size="13" />
            <span>Jadwal Kegiatan & Event</span>
        </div>
        <h1 class="page-banner-title">Agenda Akademik & Seminar Kampus</h1>
        <p class="page-banner-desc">
            Ikuti berbagai workshop praktis, kuliah umum pakar industri, seminar nasional, dan kompetisi inovasi digital.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="neu-card" style="margin-bottom:32px;padding:16px 20px;">
            <form method="GET" action="{{ route('agenda.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama agenda..." style="max-width:360px;">
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                <div style="margin-left:auto;display:flex;align-items:center;gap:8px;">
                    <a href="{{ route('berita.index') }}" class="btn btn-sm btn-secondary">Berita</a>
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-sm btn-secondary">Pengumuman</a>
                    <a href="{{ route('agenda.index') }}" class="btn btn-sm btn-primary">Agenda</a>
                </div>
            </form>
        </div>

        @if($posts->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;">
                @foreach($posts as $item)
                    <div class="neu-card" style="display:flex;flex-direction:column;padding:24px;">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                            <div style="width:48px;height:48px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;border:1px solid var(--border);flex-shrink:0;">
                                <x-icon name="calendar" size="24" />
                            </div>
                            <div>
                                <span style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;">
                                    {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                </span>
                                <div style="font-size:12px;color:var(--text-muted);">Agenda Kampus</div>
                            </div>
                        </div>

                        <h3 style="font-size:16px;font-weight:700;color:var(--navy);line-height:1.4;margin-bottom:10px;">
                            <a href="{{ route('post.show', $item->slug) }}" style="color:inherit;">{{ $item->title }}</a>
                        </h3>
                        <p style="font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:18px;flex:1;">
                            {{ Str::limit($item->excerpt ?: strip_tags($item->content), 110) }}
                        </p>
                        <a href="{{ route('post.show', $item->slug) }}" class="btn btn-secondary btn-sm" style="align-self:flex-start;">
                            <span>Detail Agenda</span>
                            <x-icon name="arrow-right" size="13" />
                        </a>
                    </div>
                @endforeach
            </div>
            <div style="margin-top:36px;">
                {{ $posts->links() }}
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;border:1px solid var(--border);">
                    <x-icon name="calendar" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada Agenda Terjadwal</h3>
                <p style="color:var(--text-muted);font-size:14px;">Agenda dan jadwal seminar akan dipublikasikan di halaman ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
