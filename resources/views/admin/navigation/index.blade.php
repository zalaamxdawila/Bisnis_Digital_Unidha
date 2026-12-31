@extends('admin.layouts.app')
@section('title', 'Kelola Navigasi Website')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Navigasi</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.navigations.index', ['location' => 'header']) }}"
           class="btn btn-sm {{ $location === 'header' ? 'btn-primary' : '' }}">
            <x-icon name="menu" size="14" />
            <span>Navigasi Header (Atas)</span>
        </a>
        <a href="{{ route('admin.navigations.index', ['location' => 'footer']) }}"
           class="btn btn-sm {{ $location === 'footer' ? 'btn-primary' : '' }}">
            <x-icon name="globe" size="14" />
            <span>Navigasi Footer (Bawah)</span>
        </a>
    </div>

    <a href="{{ route('admin.navigations.create', ['location' => $location]) }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" size="14" />
        <span>Tambah Menu</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="menu" size="18" style="color:var(--primary);" />
            <span>Daftar Menu {{ ucfirst($location) }}</span>
        </h3>
    </div>
    <div class="card-body no-pad">
        @if($items->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Urutan</th>
                            <th>Label Menu</th>
                            <th>URL / Tujuan</th>
                            <th style="width:100px;">Target</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:140px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td style="font-weight:700;color:var(--muted);">#{{ $item->sort_order }}</td>
                                <td>
                                    <strong style="color:var(--navy);font-size:14px;">{{ $item->label }}</strong>
                                    @if($item->children->count() > 0)
                                        <span class="badge badge-info" style="margin-left:6px;">{{ $item->children->count() }} Submenu</span>
                                    @endif
                                </td>
                                <td>
                                    <code style="font-size:12px;background:#f1f5f9;padding:3px 8px;border-radius:6px;color:#334155;">{{ $item->url ?: ($item->route_name ? 'route: ' . $item->route_name : '#') }}</code>
                                </td>
                                <td>
                                    <span style="font-size:12px;color:var(--muted);">{{ $item->target === '_blank' ? 'Tab Baru' : 'Jendela Sama' }}</span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.navigations.toggle', $item) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;">
                                            <span class="badge {{ $item->is_active ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align:right;">
                                    <div class="action-group" style="justify-content:flex-end;">
                                        <a href="{{ route('admin.navigations.edit', $item) }}" class="btn btn-sm" title="Edit">
                                            <x-icon name="edit" size="13" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.navigations.destroy', $item) }}" onsubmit="return confirm('Hapus menu ini beserta seluruh submenunya?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <x-icon name="trash" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Submenu Rows --}}
                            @foreach($item->children as $child)
                                <tr style="background:#fafcff;">
                                    <td style="font-size:11px;color:var(--muted);padding-left:24px;">└ #{{ $child->sort_order }}</td>
                                    <td style="padding-left:36px;">
                                        <span style="color:var(--primary);font-size:13px;font-weight:600;">↳ {{ $child->label }}</span>
                                    </td>
                                    <td>
                                        <code style="font-size:12px;background:var(--primary-light);padding:2px 7px;border-radius:6px;color:var(--primary);">{{ $child->url ?: ($child->route_name ? 'route: ' . $child->route_name : '#') }}</code>
                                    </td>
                                    <td>
                                        <span style="font-size:12px;color:var(--muted);">{{ $child->target === '_blank' ? 'Tab Baru' : 'Jendela Sama' }}</span>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.navigations.toggle', $child) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;">
                                                <span class="badge {{ $child->is_active ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $child->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td style="text-align:right;">
                                        <div class="action-group" style="justify-content:flex-end;">
                                            <a href="{{ route('admin.navigations.edit', $child) }}" class="btn btn-sm" title="Edit">
                                                <x-icon name="edit" size="13" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.navigations.destroy', $child) }}" onsubmit="return confirm('Hapus submenu ini?');" style="display:inline;">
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <x-icon name="menu" size="28" />
                </div>
                <h4>Belum ada menu navigasi untuk lokasi ini</h4>
                <p>Klik tombol Tambah Menu untuk menambahkan menu pertama.</p>
            </div>
        @endif
    </div>
</div>
@endsection
