@extends('admin.layouts.app')
@section('title', 'Edit Menu Navigasi')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.navigations.index', ['location' => $navigation->location]) }}">Navigasi</a>
    <span class="sep">›</span>
    <span>Edit: {{ $navigation->label }}</span>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-header">
        <h3>
            <x-icon name="edit" size="18" style="color:var(--primary);" />
            <span>Edit Menu: {{ $navigation->label }}</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.navigations.update', $navigation) }}">
            @csrf
            @method('PUT')

            <input type="hidden" name="location" value="{{ $navigation->location }}">

            <div class="form-group">
                <label for="label">Label Menu <span class="required">*</span></label>
                <input type="text" id="label" name="label" class="form-control @error('label') is-invalid @enderror" value="{{ old('label', $navigation->label) }}" required>
                @error('label')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="url">URL / Tautan Tujuan</label>
                <input type="text" id="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $navigation->url) }}">
                <div class="form-hint">Dapat berupa path internal (misal <code>/profil</code>, <code>/akademik/kurikulum</code>) atau URL eksternal lengkap.</div>
                @error('url')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            @if($navigation->location === 'header')
                <div class="form-group">
                    <label for="parent_id">Menu Induk (Jadikan Submenu Dari)</label>
                    <select id="parent_id" name="parent_id" class="form-control">
                        <option value="">-- Menu Utama Tingkat Atas (Bukan Submenu) --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ old('parent_id', $navigation->parent_id) == $p->id ? 'selected' : '' }}>{{ $p->label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-row">
                <div class="form-group">
                    <label for="sort_order">Nomor Urut</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $navigation->sort_order) }}">
                </div>

                <div class="form-group">
                    <label for="target">Target Tautan</label>
                    <select id="target" name="target" class="form-control">
                        <option value="_self" {{ old('target', $navigation->target) === '_self' ? 'selected' : '' }}>Buka di Halaman yang Sama (_self)</option>
                        <option value="_blank" {{ old('target', $navigation->target) === '_blank' ? 'selected' : '' }}>Buka di Tab Baru (_blank)</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $navigation->is_active) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="is_active" style="margin:0;cursor:pointer;font-weight:600;">Aktifkan menu ini (terlihat pada website publik)</label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Perbarui Menu</span>
                </button>
                <a href="{{ route('admin.navigations.index', ['location' => $navigation->location]) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
