@extends('admin.layouts.app')
@section('title', 'Data Dosen')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Data Dosen</span>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="users" size="18" style="color:var(--primary);" />
            <span>Data Dosen</span>
        </h3>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <form method="GET" action="{{ route('admin.dosen.index') }}" class="search-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dosen..." style="min-width:200px;">
                <button type="submit" class="btn btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.dosen.index') }}" class="btn btn-sm">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary btn-sm">
                <x-icon name="plus" size="14" />
                <span>Tambah Dosen</span>
            </a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($dosen->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:50px;">Foto</th>
                        <th>Nama Dosen</th>
                        <th>NIDN</th>
                        <th>Jabatan di Program Studi</th>
                        <th>Status</th>
                        <th style="width:120px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dosen as $d)
                    <tr>
                        <td>
                            @if($d->foto)
                                <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->nama }}" class="img-thumb">
                            @else
                                <div class="img-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--muted);">
                                    <x-icon name="user" size="20" />
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $d->nama }}</strong>
                            @if($d->bidang_keahlian)
                                <div class="text-muted">{{ $d->bidang_keahlian }}</div>
                            @endif
                        </td>
                        <td><code>{{ $d->nidn ?? '-' }}</code></td>
                        <td>
                            @php
                                $badgeClass = match($d->jabatan_struktural) {
                                    'Ketua Program Studi (Kaprodi)', 'Ketua Program Studi' => 'badge-success',
                                    'Sekretaris Program Studi' => 'badge-info',
                                    'GKM' => 'badge-warning',
                                    default => '',
                                };
                            @endphp
                            @if($badgeClass)
                                <span class="badge {{ $badgeClass }}" style="font-size:12px;padding:4px 10px;">
                                    {{ $d->jabatan_struktural }}
                                </span>
                            @else
                                <span style="font-size:12.5px;color:var(--text);font-weight:600;">
                                    {{ $d->jabatan_struktural ?? 'Dosen Biasa' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($d->is_active)
                                <span class="badge badge-success">
                                    <x-icon name="check" size="11" /> Aktif
                                </span>
                            @else
                                <span class="badge badge-warning">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group" style="justify-content:center;">
                                <a href="{{ route('admin.dosen.edit', $d) }}" class="btn btn-sm" title="Edit Profil Dosen" aria-label="Edit">
                                    <x-icon name="pencil" size="14" />
                                </a>
                                <form method="POST" action="{{ route('admin.dosen.destroy', $d) }}" onsubmit="return confirm('Yakin ingin menghapus dosen {{ $d->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Dosen" aria-label="Hapus">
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
            {{ $dosen->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <x-icon name="users" size="28" />
            </div>
            <h4>Belum ada data dosen</h4>
            <p>Klik tombol "Tambah Dosen" untuk menambahkan data dosen baru.</p>
        </div>
        @endif
    </div>
</div>
@endsection
