@extends('public.layouts.app')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : '') . 'Berita & Informasi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Kabar terbaru, kegiatan, pengumuman, dan prestasi Program Studi S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('berita.index') }}">Berita</a>
            @if($activeCategory)
                <span>›</span>
                <span>{{ $activeCategory->name }}</span>
            @endif
        </div>
        <div class="page-banner-tag">
            <x-icon name="newspaper" size="13" />
            <span>Kabar & Warta Kampus</span>
        </div>
        <h1 class="page-banner-title">
            @if($activeCategory)
                Berita: {{ $activeCategory->name }}
            @else
                Berita & Informasi Terbaru
            @endif
        </h1>
        <p class="page-banner-desc">
            @if($activeCategory && $activeCategory->description)
                {{ $activeCategory->description }}
            @else
                Ikuti warta perkembangan kurikulum, kompetisi bisnis digital, workshop, pengumuman, dan prestasi civitas akademika UNIDHA.
            @endif
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <!-- Search & Dynamic Category Filter Bar -->
        <div class="neu-card" style="margin-bottom:32px;padding:20px 24px;">
            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('berita.index') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
                @if($selectedCategory)
                    <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                @endif
                <div style="flex:1;min-width:260px;position:relative;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul atau isi berita..." style="padding-left:36px;">
                    <div style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none;">
                        <x-icon name="search" size="16" />
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                @if(request('search') || $selectedCategory)
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary btn-sm" title="Hapus semua filter">
                        <x-icon name="refresh" size="13" />
                        <span>Reset Filter</span>
                    </a>
                @endif
            </form>

            <!-- Dynamic Category Filter Pills -->
            <div style="display:flex;flex-direction:column;gap:8px;">
                <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">
                    Pilih Kategori:
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <!-- Tombol Semua Berita -->
                    <a href="{{ route('berita.index', request('search') ? ['search' => request('search')] : []) }}"
                       class="btn btn-sm {{ empty($selectedCategory) || $selectedCategory === 'semua' ? 'btn-primary' : 'btn-secondary' }}"
                       style="border-radius:999px;padding:6px 14px;">
                        <span>Semua Berita</span>
                    </a>

                    <!-- Daftar Kategori Dinamis dari Database -->
                    @foreach($categories as $cat)
                        @php
                            $isActive = ($selectedCategory === $cat->slug);
                            $query = ['kategori' => $cat->slug];
                            if (request('search')) {
                                $query['search'] = request('search');
                            }
                        @endphp
                        <a href="{{ route('berita.index', $query) }}"
                           class="btn btn-sm {{ $isActive ? 'btn-primary' : 'btn-secondary' }}"
                           style="border-radius:999px;padding:6px 14px;display:inline-flex;align-items:center;gap:6px;">
                            <span>{{ $cat->name }}</span>
                            @if($cat->posts_count > 0)
                                <span style="font-size:11px;opacity:0.85;padding:1px 6px;border-radius:999px;background:{{ $isActive ? 'rgba(255,255,255,0.25)' : 'rgba(15,23,42,0.08)' }};">
                                    {{ $cat->posts_count }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if($activeCategory)
            <div style="margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <span style="font-size:14px;color:var(--text-muted);">Menampilkan berita kategori:</span>
                <span class="badge badge-info" style="font-size:13px;padding:4px 12px;">
                    {{ $activeCategory->name }}
                </span>
                <a href="{{ route('berita.index', request('search') ? ['search' => request('search')] : []) }}" style="font-size:12px;color:var(--danger);text-decoration:underline;">
                    ✕ Hapus filter kategori
                </a>
            </div>
        @endif

        @if($posts->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;">
                @foreach($posts as $item)
                    <article class="neu-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                        <div style="height:190px;background:#e2e8f0;position:relative;overflow:hidden;">
                            @if($item->featured_image)
                                <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--primary);color:#fff;">
                                    <x-icon name="newspaper" size="36" />
                                </div>
                            @endif
                            <span style="position:absolute;top:12px;left:12px;background:rgba(15,23,42,0.85);color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:999px;backdrop-filter:blur(4px);">
                                {{ $item->category->name ?? 'Berita' }}
                            </span>
                        </div>
                        <div style="padding:22px;display:flex;flex-direction:column;flex:1;">
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--text-muted);margin-bottom:10px;">
                                <x-icon name="calendar" size="13" />
                                <span>{{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}</span>
                            </div>
                            <h3 style="font-size:16px;font-weight:700;color:var(--navy);line-height:1.4;margin-bottom:10px;">
                                <a href="{{ route('post.show', $item->slug) }}" style="color:inherit;">{{ $item->title }}</a>
                            </h3>
                            <p style="font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:16px;flex:1;">
                                {{ Str::limit($item->excerpt ?: strip_tags($item->content), 100) }}
                            </p>
                            <a href="{{ route('post.show', $item->slug) }}" class="btn btn-secondary btn-sm" style="align-self:flex-start;">
                                <span>Baca Selengkapnya</span>
                                <x-icon name="arrow-right" size="12" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="margin-top:36px;">
                {{ $posts->links() }}
            </div>
        @else
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="newspaper" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">
                    @if($activeCategory)
                        Belum Ada Berita di Kategori "{{ $activeCategory->name }}"
                    @elseif(request('search'))
                        Tidak Ditemukan Berita dengan Kata Kunci "{{ request('search') }}"
                    @else
                        Belum Ada Berita Diterbitkan
                    @endif
                </h3>
                <p style="color:var(--text-muted);font-size:14px;margin-bottom:20px;">
                    @if($activeCategory || request('search'))
                        Coba gunakan kata kunci pencarian lain atau pilih kategori berita lainnya.
                    @else
                        Konten warta dan berita akan muncul di sini setelah diterbitkan melalui dashboard CMS.
                    @endif
                </p>
                @if($activeCategory || request('search'))
                    <a href="{{ route('berita.index') }}" class="btn btn-primary btn-sm">
                        <span>Lihat Semua Berita</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
