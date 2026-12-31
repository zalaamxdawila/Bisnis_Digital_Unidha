@extends('admin.layouts.app')
@section('title', 'Data Fasilitas Kampus')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Fasilitas</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama fasilitas...">
        <button type="submit" class="btn btn-sm btn-primary">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-sm btn-secondary">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Tambah Fasilitas</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="building" size="18" style="color:var(--primary);" />
            <span>Daftar Fasilitas</span>
        </h3>
    </div>
    <div class="card-body no-pad">
        @if($fasilitas->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">Foto</th>
                            <th>Nama Fasilitas</th>
                            <th>Deskripsi</th>
                            <th style="width:90px;">Urutan</th>
                            <th style="width:100px;">Status</th>
                            <th style="width:120px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fasilitas as $f)
                            <tr>
                                <td>
                                    @if($f->gambar)
                                        <img src="{{ asset('storage/' . $f->gambar) }}" alt="" class="img-thumb">
                                    @else
                                        <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;">
                                            <x-icon name="{{ $f->ikon ?: 'building' }}" size="20" />
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color:var(--navy);">{{ $f->nama }}</strong>
                                </td>
                                <td>
                                    <span class="text-muted">{{ Str::limit($f->deskripsi, 65) }}</span>
                                </td>
                                <td>#{{ $f->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $f->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $f->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <div class="action-group" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.fasilitas.edit', $f) }}" class="btn btn-sm" title="Edit">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.fasilitas.destroy', $f) }}" onsubmit="return confirm('Hapus fasilitas ini?');" style="display:inline;">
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
                {{ $fasilitas->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="building" size="28" /></div>
                <h4>Belum ada data fasilitas</h4>
                <p>Klik Tambah Fasilitas untuk menambahkan sarana kampus.</p>
            </div>
        @endif
    </div>
</div>
@endsection
