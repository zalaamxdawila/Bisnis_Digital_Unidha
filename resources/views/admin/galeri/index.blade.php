@extends('admin.layouts.app')
@section('title', 'Galeri Dokumentasi Kampus')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Galeri</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <form method="GET" action="{{ route('admin.galeri.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari foto galeri...">
        <button type="submit" class="btn btn-sm btn-primary">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-secondary">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Tambah Foto</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="image" size="18" style="color:var(--primary);" />
            <span>Foto & Dokumentasi</span>
        </h3>
    </div>
    <div class="card-body no-pad">
        @if($galeri->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Foto</th>
                            <th>Judul Dokumentasi</th>
                            <th>Kategori</th>
                            <th style="width:90px;">Urutan</th>
                            <th style="width:100px;">Status</th>
                            <th style="width:120px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galeri as $g)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/' . $g->gambar) }}" alt="" class="img-thumb">
                                </td>
                                <td>
                                    <strong style="color:var(--navy);">{{ $g->judul }}</strong>
                                    @if($g->deskripsi)
                                        <div class="text-muted" style="font-size:12px;">{{ Str::limit($g->deskripsi, 50) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $g->category->name ?? 'Dokumentasi' }}</span>
                                </td>
                                <td>#{{ $g->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $g->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $g->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <div class="action-group" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.galeri.edit', $g) }}" class="btn btn-sm" title="Edit">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.galeri.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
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
            <div style="padding:16px 20px;">
                {{ $galeri->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="image" size="28" /></div>
                <h4>Belum ada foto di galeri</h4>
                <p>Klik Tambah Foto untuk mengunggah dokumentasi kegiatan kampus.</p>
            </div>
        @endif
    </div>
</div>
@endsection
