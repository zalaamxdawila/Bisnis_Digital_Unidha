@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="breadcrumb">
    <span>Dashboard</span>
</div>

<!-- Stats Grid -->
<div class="stat-grid">
    <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="stat-card">
        <div class="stat-icon blue">
            <x-icon name="newspaper" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['berita'] }}</div>
            <div class="stat-label">Berita</div>
        </div>
    </a>
    <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="stat-card">
        <div class="stat-icon amber">
            <x-icon name="megaphone" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['pengumuman'] }}</div>
            <div class="stat-label">Pengumuman</div>
        </div>
    </a>
    <a href="{{ route('admin.posts.index', ['type' => 'agenda']) }}" class="stat-card">
        <div class="stat-icon green">
            <x-icon name="calendar" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['agenda'] }}</div>
            <div class="stat-label">Agenda</div>
        </div>
    </a>
    <a href="{{ route('admin.dosen.index') }}" class="stat-card">
        <div class="stat-icon purple">
            <x-icon name="users" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['dosen'] }}</div>
            <div class="stat-label">Dosen</div>
        </div>
    </a>
    <a href="{{ route('admin.kurikulum.index') }}" class="stat-card">
        <div class="stat-icon purple">
            <x-icon name="graduation-cap" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['kurikulum'] ?? 0 }}</div>
            <div class="stat-label">Kurikulum</div>
        </div>
    </a>
    <a href="{{ route('admin.fasilitas.index') }}" class="stat-card">
        <div class="stat-icon teal">
            <x-icon name="building" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['fasilitas'] ?? 0 }}</div>
            <div class="stat-label">Fasilitas</div>
        </div>
    </a>
    <a href="{{ route('admin.alumni.index') }}" class="stat-card">
        <div class="stat-icon amber">
            <x-icon name="briefcase" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['alumni'] ?? 0 }}</div>
            <div class="stat-label">Alumni</div>
        </div>
    </a>
    <a href="{{ route('admin.media.index') }}" class="stat-card">
        <div class="stat-icon sky">
            <x-icon name="image" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['media'] }}</div>
            <div class="stat-label">Media</div>
        </div>
    </a>
    <a href="{{ route('admin.messages.index') }}" class="stat-card">
        <div class="stat-icon teal">
            <x-icon name="mail" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['pesan_masuk'] }}</div>
            <div class="stat-label">Pesan Masuk</div>
        </div>
    </a>
    <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="stat-card">
        <div class="stat-icon rose">
            <x-icon name="bell" size="22" />
        </div>
        <div>
            <div class="stat-number">{{ $stats['pesan_belum_dibaca'] }}</div>
            <div class="stat-label">Belum Dibaca</div>
        </div>
    </a>
</div>

<!-- Recent content -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Berita Terbaru -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="newspaper" size="18" style="color:var(--primary);" />
                <span>Berita Terbaru</span>
            </h3>
            <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="btn btn-sm">
                Lihat Semua
                <x-icon name="arrow-right" size="13" />
            </a>
        </div>
        <div class="card-body no-pad">
            @if($beritaTerbaru->count())
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>Judul</th><th>Status</th><th>Tanggal</th></tr>
                        </thead>
                        <tbody>
                            @foreach($beritaTerbaru as $post)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.posts.edit', $post) }}" style="color:var(--primary);font-weight:600;">
                                        {{ Str::limit($post->title, 45) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge {{ $post->status === 'published' ? 'badge-success' : 'badge-warning' }}">
                                        @if($post->status === 'published')
                                            <x-icon name="check" size="12" /> Terbit
                                        @else
                                            Draft
                                        @endif
                                    </span>
                                </td>
                                <td class="text-muted">{{ $post->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <x-icon name="newspaper" size="28" />
                    </div>
                    <h4>Belum ada berita</h4>
                    <p>Buat berita pertama melalui menu Berita.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Pesan Terbaru -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="mail" size="18" style="color:var(--primary);" />
                <span>Pesan Terbaru</span>
            </h3>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm">
                Lihat Semua
                <x-icon name="arrow-right" size="13" />
            </a>
        </div>
        <div class="card-body no-pad">
            @if($pesanTerbaru->count())
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>Pengirim</th><th>Subjek</th><th>Tanggal</th></tr>
                        </thead>
                        <tbody>
                            @foreach($pesanTerbaru as $msg)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.messages.show', $msg) }}" style="color:var(--primary);font-weight:{{ $msg->is_read ? '500' : '700' }};">
                                        {{ $msg->nama }}
                                    </a>
                                    @unless($msg->is_read)
                                        <span class="badge badge-danger" style="margin-left:4px;">Baru</span>
                                    @endunless
                                </td>
                                <td class="text-muted">{{ Str::limit($msg->subjek ?: $msg->pesan, 35) }}</td>
                                <td class="text-muted">{{ $msg->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <x-icon name="mail" size="28" />
                    </div>
                    <h4>Belum ada pesan</h4>
                    <p>Pesan dari formulir kontak akan tampil di sini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    @media (max-width: 860px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush
@endsection
