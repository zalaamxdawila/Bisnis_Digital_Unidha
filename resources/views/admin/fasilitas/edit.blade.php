@extends('admin.layouts.app')
@section('title', 'Edit Fasilitas')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.fasilitas.index') }}">Fasilitas</a>
    <span class="sep">›</span>
    <span>Edit: {{ $fasilitas->nama }}</span>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3>
            <x-icon name="edit" size="18" style="color:var(--primary);" />
            <span>Edit Fasilitas: {{ $fasilitas->nama }}</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Fasilitas <span class="required">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $fasilitas->nama) }}" required>
                @error('nama')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ikon">Nama Ikon SVG (Opsional)</label>
                    <select id="ikon" name="ikon" class="form-control">
                        <option value="building" {{ old('ikon', $fasilitas->ikon) === 'building' ? 'selected' : '' }}>building (Gedung/Lab)</option>
                        <option value="image" {{ old('ikon', $fasilitas->ikon) === 'image' ? 'selected' : '' }}>image (Studio/Media)</option>
                        <option value="users" {{ old('ikon', $fasilitas->ikon) === 'users' ? 'selected' : '' }}>users (Coworking/Diskusi)</option>
                        <option value="book-open" {{ old('ikon', $fasilitas->ikon) === 'book-open' ? 'selected' : '' }}>book-open (Perpustakaan)</option>
                        <option value="globe" {{ old('ikon', $fasilitas->ikon) === 'globe' ? 'selected' : '' }}>globe (Jaringan/Internet)</option>
                        <option value="sparkles" {{ old('ikon', $fasilitas->ikon) === 'sparkles' ? 'selected' : '' }}>sparkles (Inovasi)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order">Nomor Urut</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $fasilitas->sort_order) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">Foto / Gambar Fasilitas</label>
                @if($fasilitas->gambar)
                    <div style="margin-bottom:10px;">
                        <img src="{{ asset('storage/' . $fasilitas->gambar) }}" alt="" style="max-height:100px;border-radius:10px;border:1px solid var(--border);">
                    </div>
                @endif
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                <div class="form-hint">Kosongkan jika tidak ingin mengganti gambar.</div>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $fasilitas->is_active) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="is_active" style="margin:0;cursor:pointer;font-weight:600;">Aktifkan (tampil di halaman publik)</label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Perbarui Fasilitas</span>
                </button>
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
