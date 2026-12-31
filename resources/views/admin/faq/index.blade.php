@extends('admin.layouts.app')
@section('title', 'Tanya Jawab (FAQ)')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>FAQ</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <form method="GET" action="{{ route('admin.faq.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan FAQ...">
        <button type="submit" class="btn btn-sm btn-primary">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.faq.index') }}" class="btn btn-sm btn-secondary">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.faq.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Tambah FAQ</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="alert-circle" size="18" style="color:var(--primary);" />
            <span>Daftar Tanya Jawab</span>
        </h3>
    </div>
    <div class="card-body no-pad">
        @if($faqs->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Urutan</th>
                            <th>Pertanyaan</th>
                            <th>Jawaban</th>
                            <th style="width:100px;">Status</th>
                            <th style="width:120px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $fq)
                            <tr>
                                <td style="font-weight:700;color:var(--muted);">#{{ $fq->sort_order }}</td>
                                <td>
                                    <strong style="color:var(--navy);font-size:13.5px;">{{ $fq->pertanyaan }}</strong>
                                </td>
                                <td>
                                    <span class="text-muted">{{ Str::limit($fq->jawaban, 80) }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $fq->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $fq->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <div class="action-group" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.faq.edit', $fq) }}" class="btn btn-sm" title="Edit">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.faq.destroy', $fq) }}" onsubmit="return confirm('Hapus pertanyaan ini?');" style="display:inline;">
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
                {{ $faqs->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="alert-circle" size="28" /></div>
                <h4>Belum ada pertanyaan FAQ</h4>
                <p>Klik Tambah FAQ untuk menambahkan pertanyaan baru.</p>
            </div>
        @endif
    </div>
</div>
@endsection
