@extends('admin.layouts.app')
@section('title', 'Detail Pesan')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.messages.index') }}">Pesan Masuk</a>
    <span class="sep">›</span>
    <span>Detail</span>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header">
        <h3>
            <x-icon name="mail" size="18" style="color:var(--primary);" />
            <span>Detail Pesan</span>
        </h3>
        <div class="action-group">
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <x-icon name="trash" size="14" />
                    <span>Hapus</span>
                </button>
            </form>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:120px 1fr;gap:14px 16px;font-size:14px;margin-bottom:24px;">
            <div style="font-weight:600;color:var(--muted);">Pengirim</div>
            <div style="font-weight:700;">{{ $message->nama }}</div>

            <div style="font-weight:600;color:var(--muted);">Email</div>
            <div><a href="mailto:{{ $message->email }}" style="color:var(--primary);font-weight:500;">{{ $message->email }}</a></div>

            @if($message->telepon)
            <div style="font-weight:600;color:var(--muted);">Telepon</div>
            <div>{{ $message->telepon }}</div>
            @endif

            <div style="font-weight:600;color:var(--muted);">Subjek</div>
            <div>{{ $message->subjek ?? '(Tanpa subjek)' }}</div>

            <div style="font-weight:600;color:var(--muted);">Tanggal</div>
            <div class="text-muted">{{ $message->created_at->format('d F Y, H:i') }} WIB</div>

            <div style="font-weight:600;color:var(--muted);">Status</div>
            <div>
                @if($message->is_read)
                    <span class="badge badge-success">
                        <x-icon name="check" size="11" /> Sudah Dibaca
                    </span>
                    @if($message->read_at)
                        <span style="font-size:12px;color:var(--muted);margin-left:6px;">{{ $message->read_at->format('d M Y H:i') }}</span>
                    @endif
                @else
                    <span class="badge badge-danger">Belum Dibaca</span>
                @endif
            </div>
        </div>

        <div style="border-top:1px solid var(--border);padding-top:20px;">
            <h4 style="font-size:14px;font-weight:700;margin-bottom:12px;color:var(--text);display:flex;align-items:center;gap:6px;">
                <x-icon name="file-text" size="16" style="color:var(--primary);" />
                <span>Isi Pesan</span>
            </h4>
            <div style="background:#f8fafc;padding:18px;border-radius:12px;box-shadow:var(--neu-inset);font-size:14px;line-height:1.8;white-space:pre-wrap;color:var(--text);">{{ $message->pesan }}</div>
        </div>

        <div style="margin-top:24px;">
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subjek ?? '' }}" class="btn btn-primary">
                <x-icon name="mail" size="15" />
                <span>Balas via Email</span>
            </a>
        </div>
    </div>
</div>
@endsection
