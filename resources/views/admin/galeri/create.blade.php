@extends('admin.layouts.app')
@section('title', 'Tambah Foto Galeri')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.galeri.index') }}">Galeri</a>
    <span class="sep">›</span>
    <span>Tambah</span>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Tambah Foto Galeri</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Judul Foto / Kegiatan <span class="required">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Kunjungan Industri Startup 2026" value="{{ old('judul') }}" required>
                @error('judul')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Keterangan / Caption</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="2" placeholder="Tuliskan keterangan singkat mengenai dokumentasi ini...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">-- Tanpa Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order">Nomor Urut</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">File Foto <span class="required">*</span></label>
                <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" required>
                <div class="form-hint">Format JPG, PNG, WEBP. Maks 4MB.</div>
                @error('gambar')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="is_active" style="margin:0;cursor:pointer;font-weight:600;">Aktifkan (tampil di halaman publik)</label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Simpan Foto</span>
                </button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
