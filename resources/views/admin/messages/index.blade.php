@extends('admin.layouts.app')
@section('title', 'Pesan Masuk')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Pesan Masuk</span>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="mail" size="18" style="color:var(--primary);" />
            <span>Pesan Masuk</span>
        </h3>
        <form method="GET" action="{{ route('admin.messages.index') }}" class="search-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/email..." style="min-width:180px;">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
            </select>
            <button type="submit" class="btn btn-sm">
                <x-icon name="search" size="14" />
                <span>Cari</span>
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body no-pad">
        @if($messages->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:100px;">Status</th>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                        <th style="width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr style="{{ !$msg->is_read ? 'background:#f0fdfa;' : '' }}">
                        <td>
                            @if(!$msg->is_read)
                                <span class="badge badge-danger">Baru</span>
                            @else
                                <span class="badge badge-success">
                                    <x-icon name="check" size="11" /> Dibaca
                                </span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $msg->nama }}</strong>
                            <div class="text-muted">{{ $msg->email }}</div>
                        </td>
                        <td>{{ Str::limit($msg->subjek ?? '(Tanpa subjek)', 50) }}</td>
                        <td class="text-muted">{{ $msg->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm" title="Baca Pesan" aria-label="Baca Pesan">
                                    <x-icon name="eye" size="14" />
                                    <span>Baca</span>
                                </a>
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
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
            {{ $messages->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <x-icon name="mail" size="28" />
            </div>
            <h4>Belum ada pesan masuk</h4>
            <p>Pesan dari formulir kontak website akan muncul di sini.</p>
        </div>
        @endif
    </div>
</div>
@endsection
