@extends('public.layouts.app')

@section('title', $post->title . ' — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', Str::limit($post->excerpt ?: strip_tags($post->content), 150))

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('berita.index') }}">Berita</a>
            @if($post->category)
                <span>›</span>
                <a href="{{ route('berita.index', ['kategori' => $post->category->slug]) }}">{{ $post->category->name }}</a>
            @endif
            <span>›</span>
            <span>{{ Str::limit($post->title, 40) }}</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="newspaper" size="13" />
            @if($post->category)
                <a href="{{ route('berita.index', ['kategori' => $post->category->slug]) }}" style="color:inherit;text-decoration:none;">{{ $post->category->name }}</a>
            @else
                <span>Berita</span>
            @endif
        </div>
        <h1 class="page-banner-title" style="font-size:clamp(26px, 3.2vw, 38px);">{{ $post->title }}</h1>
        <div style="display:flex;align-items:center;gap:18px;font-size:13px;color:var(--text-muted);flex-wrap:wrap;margin-top:12px;">
            <span style="display:inline-flex;align-items:center;gap:6px;">
                <x-icon name="calendar" size="14" />
                <span>{{ $post->published_at ? $post->published_at->format('d F Y') : $post->created_at->format('d F Y') }}</span>
            </span>
            <span style="display:inline-flex;align-items:center;gap:6px;">
                <x-icon name="user" size="14" />
                <span>{{ $post->author->name ?? 'Admin CMS' }}</span>
            </span>
            <span style="display:inline-flex;align-items:center;gap:6px;">
                <x-icon name="eye" size="14" />
                <span>{{ $post->views }}x dilihat</span>
            </span>
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1.3fr 0.7fr;gap:36px;align-items:start;">
            <article class="neu-card" style="padding:32px;">
                @if($post->featured_image)
                    <div style="margin-bottom:28px;border-radius:14px;overflow:hidden;border:1px solid var(--border-soft);box-shadow:var(--neu-flat);">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" style="width:100%;height:auto;max-height:480px;object-fit:cover;display:block;">
                    </div>
                @endif

                @if(!empty($post->content_blocks) && is_array($post->content_blocks))
                    <div class="post-content-blocks" style="display:flex;flex-direction:column;gap:20px;">
                        @foreach($post->content_blocks as $block)
                            @switch($block['type'] ?? '')
                                @case('paragraph')
                                    <p style="font-size:15px;line-height:1.85;color:#334155;margin:0;">
                                        {!! nl2br(e($block['text'])) !!}
                                    </p>
                                    @break

                                @case('heading')
                                    <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin:16px 0 0;line-height:1.4;">
                                        {{ $block['text'] }}
                                    </h3>
                                    @break

                                @case('image')
                                    <figure style="margin:8px 0;background:#f8fafc;border-radius:14px;overflow:hidden;border:1px solid var(--border-soft);box-shadow:var(--neu-flat);">
                                        <img src="{{ asset('storage/' . $block['image']) }}" alt="{{ $block['caption'] ?? $post->title }}" style="width:100%;height:auto;max-height:540px;object-fit:cover;display:block;">
                                        @if(!empty($block['caption']))
                                            <figcaption style="padding:10px 16px;font-size:12.5px;color:var(--text-muted);font-style:italic;background:#ffffff;border-top:1px solid var(--border-soft);display:flex;align-items:center;gap:6px;">
                                                <x-icon name="camera" size="13" style="color:var(--primary);flex-shrink:0;" />
                                                <span>{{ $block['caption'] }}</span>
                                            </figcaption>
                                        @endif
                                    </figure>
                                    @break

                                @case('video')
                                    @php
                                        $url = $block['url'] ?? '';
                                        $embedUrl = null;
                                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $url, $m)) {
                                            $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                                        }
                                    @endphp
                                    <div style="margin:10px 0;">
                                        @if($embedUrl)
                                            <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:14px;border:1px solid var(--border-soft);box-shadow:var(--neu-flat);">
                                                <iframe src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;"></iframe>
                                            </div>
                                        @else
                                            <div style="padding:16px;background:#f8fafc;border:1px solid var(--border-soft);border-radius:12px;display:flex;align-items:center;gap:12px;">
                                                <x-icon name="video" size="24" style="color:#ef4444;" />
                                                <div style="flex:1;">
                                                    <div style="font-size:13.5px;font-weight:700;color:var(--navy);">Tonton Video Dokumentasi</div>
                                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="font-size:12.5px;color:var(--primary);word-break:break-all;">{{ $url }}</a>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($block['caption']))
                                            <div style="font-size:12px;color:var(--text-muted);font-style:italic;margin-top:6px;padding:0 4px;">
                                                {{ $block['caption'] }}
                                            </div>
                                        @endif
                                    </div>
                                    @break

                                @case('link')
                                    <div style="margin:8px 0;">
                                        <a href="{{ $block['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:10px;text-decoration:none;">
                                            <x-icon name="link" size="14" style="color:var(--primary);" />
                                            <span style="font-weight:700;color:var(--navy);">{{ $block['label'] ?? 'Kunjungi Tautan Rujukan' }}</span>
                                            <x-icon name="external-link" size="12" style="color:var(--text-muted);" />
                                        </a>
                                    </div>
                                    @break

                                @default
                                    @if(!empty($block['text']))
                                        <p style="font-size:15px;line-height:1.85;color:#334155;margin:0;">
                                            {!! nl2br(e($block['text'])) !!}
                                        </p>
                                    @endif
                            @endswitch
                        @endforeach
                    </div>
                @else
                    <div style="font-size:15px;line-height:1.85;color:#334155;">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                @endif

                <div style="margin-top:36px;padding-top:20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary btn-sm">
                        <x-icon name="arrow-left" size="13" />
                        <span>Kembali ke Berita</span>
                    </a>
                </div>
            </article>

            <!-- Sidebar Info & Related -->
            <div>
                <div class="neu-card" style="margin-bottom:24px;">
                    <h3 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        Informasi Terkait Lainnya
                    </h3>
                    @if(isset($related) && $related->count() > 0)
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @foreach($related as $rel)
                                <div style="display:flex;flex-direction:column;gap:4px;">
                                    <span style="font-size:11.5px;color:var(--text-muted);">{{ $rel->published_at ? $rel->published_at->format('d M Y') : $rel->created_at->format('d M Y') }}</span>
                                    <a href="{{ route('post.show', $rel->slug) }}" style="font-size:13.5px;font-weight:600;color:var(--navy);line-height:1.4;">
                                        {{ $rel->title }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="font-size:13px;color:var(--text-muted);">Belum ada warta terkait lainnya.</p>
                    @endif
                </div>

                <div class="neu-card" style="background:var(--primary-light);border-left:4px solid var(--primary);">
                    <h4 style="font-size:15px;font-weight:800;color:var(--navy);margin-bottom:6px;">Tertarik Bergabung?</h4>
                    <p style="font-size:12.5px;color:var(--text-muted);line-height:1.6;margin-bottom:14px;">
                        Konsultasikan pendaftaran mahasiswa baru S1 Bisnis Digital UNIDHA sekarang.
                    </p>
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-sm" style="width:100%;">
                        <span>Hubungi Sekretariat PMB</span>
                        <x-icon name="arrow-right" size="13" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
