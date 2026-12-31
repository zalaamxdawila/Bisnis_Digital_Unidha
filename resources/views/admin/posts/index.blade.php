@extends('admin.layouts.app')
@section('title', 'Berita')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Berita</span>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="newspaper" size="18" style="color:var(--primary);" />
            <span>Kelola Berita & Warta Kampus</span>
        </h3>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="search-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..." style="min-width:180px;">
                <select name="category_id" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                @if(request('search') || request('status') || request('category_id'))
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-sm">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm" title="Kelola Kategori Berita">
                <x-icon name="folder" size="14" />
                <span>Kategori</span>
            </a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
                <x-icon name="plus" size="14" />
                <span>Tambah Berita</span>
            </a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($posts->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:50px;">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Views</th>
                        <th style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                    <tr>
                        <td>
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="" class="img-thumb">
                            @else
                                <div class="img-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--muted);">
                                    <x-icon name="image" size="18" />
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ Str::limit($post->title, 60) }}</strong>
                            @if($post->is_pinned)
                                <span class="badge badge-info" style="margin-left:4px;">
                                    <x-icon name="pin" size="11" /> Pinned
                                </span>
                            @endif
                            @if($post->excerpt)
                                <div class="text-muted">{{ Str::limit($post->excerpt, 80) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($post->category)
                                <span class="badge badge-info">{{ $post->category->name }}</span>
                            @else
                                <span class="badge badge-warning">Belum Ada Kategori</span>
                            @endif
                        </td>
                        <td>
                            @if($post->status === 'published')
                                <span class="badge badge-success">
                                    <x-icon name="check" size="11" /> Published
                                </span>
                            @else
                                <span class="badge badge-warning">Draft</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}</td>
                        <td class="text-muted">{{ $post->views ?? 0 }}</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm" title="Edit" aria-label="Edit">
                                    <x-icon name="pencil" size="14" />
                                </a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus">
                                        <x-icon name="trash" size="14" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">
            {{ $posts->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <x-icon name="newspaper" size="28" />
            </div>
            <h4>Belum ada berita</h4>
            <p>Klik tombol "Tambah Berita" untuk membuat berita baru.</p>
        </div>
        @endif
    </div>
</div>
@endsection
