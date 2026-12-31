@extends('admin.layouts.app')
@section('title', 'Data Testimonial Mahasiswa')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Testimonial Mahasiswa</span>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="chat" size="18" style="color:var(--primary);" />
            <span>Testimonial Mahasiswa</span>
        </h3>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <form method="GET" action="{{ route('admin.testimonials.index') }}" class="search-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / testimoni..." style="min-width:200px;">
                <button type="submit" class="btn btn-sm">
                    <x-icon name="search" size="14" />
                    <span>Cari</span>
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm">
                <x-icon name="plus" size="14" />
                <span>Tambah Testimonial</span>
            </a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($testimonials->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:60px;">Foto</th>
                        <th>Nama Mahasiswa</th>
                        <th>Keterangan / Status</th>
                        <th>Isi Testimoni</th>
                        <th style="text-align:center;width:70px;">Urutan</th>
                        <th style="text-align:center;width:90px;">Status</th>
                        <th style="width:120px;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testimonials as $t)
                    <tr>
                        <td>
                            @if($t->foto)
                                <img src="{{ asset('storage/' . $t->foto) }}" alt="{{ $t->nama }}" class="img-thumb" style="object-position:center 20%;">
                            @else
                                <div class="img-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--muted);">
                                    <x-icon name="user" size="20" />
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $t->nama }}</strong>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $t->keterangan ?: 'Mahasiswa Bisnis Digital' }}</span>
                        </td>
                        <td style="max-width:320px;">
                            <div style="font-size:12.5px;color:var(--text-muted);line-height:1.5;">
                                {{ Str::limit($t->konten, 100) }}
                            </div>
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:12px;">
                            {{ $t->sort_order }}
                        </td>
                        <td style="text-align:center;">
                            @if($t->is_active)
                                <span class="badge badge-success">
                                    <x-icon name="check" size="11" /> Aktif
                                </span>
                            @else
                                <span class="badge badge-warning">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div class="action-group" style="justify-content:flex-end;">
                                <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm" title="Edit Testimonial">
                                    <x-icon name="pencil" size="14" />
                                </a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Yakin ingin menghapus testimonial dari {{ addslashes($t->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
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
            {{ $testimonials->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon"><x-icon name="chat" size="28" /></div>
            <h4>Belum Ada Testimonial</h4>
            <p>Tambahkan testimonial pengalaman mahasiswa untuk ditampilkan di Beranda.</p>
            <div style="margin-top:14px;">
                <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm">
                    <x-icon name="plus" size="14" />
                    <span>Tambah Testimonial</span>
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

