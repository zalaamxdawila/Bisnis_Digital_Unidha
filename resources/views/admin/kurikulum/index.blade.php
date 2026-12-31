@extends('admin.layouts.app')
@section('title', 'Kelola Kurikulum & Akademik')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Kurikulum</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div>
        <h2 style="font-size:18px;font-weight:800;color:var(--navy);">Kurikulum Program Studi</h2>
        <p style="font-size:13px;color:var(--muted);">Kelola tahun kurikulum dan sebaran mata kuliah per semester.</p>
    </div>

    <a href="{{ route('admin.kurikulum.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Tambah Kurikulum</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="book-open" size="18" style="color:var(--primary);" />
            <span>Daftar Kurikulum</span>
        </h3>
    </div>
    <div class="card-body no-pad">
        @if($kurikulum->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Nama Kurikulum</th>
                            <th>Jumlah Mata Kuliah</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:200px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kurikulum as $k)
                            <tr>
                                <td style="font-weight:700;color:var(--primary);">{{ $k->tahun_kurikulum }}</td>
                                <td>
                                    <strong style="color:var(--navy);font-size:14px;">{{ $k->nama }}</strong>
                                    @if($k->deskripsi)
                                        <div class="text-muted" style="font-size:12px;">{{ Str::limit($k->deskripsi, 60) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $k->mata_kuliah_count }} Mata Kuliah</span>
                                </td>
                                <td>
                                    <span class="badge {{ $k->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $k->is_active ? 'Aktif (Berjalan)' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <div class="action-group" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.kurikulum.matakuliah', $k) }}" class="btn btn-sm btn-primary" title="Kelola Mata Kuliah">
                                            <x-icon name="book-open" size="13" />
                                            <span>Mata Kuliah</span>
                                        </a>
                                        <a href="{{ route('admin.kurikulum.edit', $k) }}" class="btn btn-sm" title="Edit">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.kurikulum.destroy', $k) }}" onsubmit="return confirm('Hapus kurikulum ini beserta seluruh mata kuliahnya?');" style="display:inline;">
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
        @else
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="book-open" size="28" /></div>
                <h4>Belum ada kurikulum</h4>
                <p>Klik Tambah Kurikulum untuk membuat kurikulum akademik baru.</p>
            </div>
        @endif
    </div>
</div>
@endsection
