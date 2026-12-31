@extends('admin.layouts.app')
@section('title', 'Tambah Fasilitas')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.fasilitas.index') }}">Fasilitas</a>
    <span class="sep">›</span>
    <span>Tambah</span>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Tambah Fasilitas Kampus</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.fasilitas.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Fasilitas <span class="required">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Laboratorium Komputer & Data" value="{{ old('nama') }}" required>
                @error('nama')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan spesifikasi dan kegunaan sarana ini...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ikon">Nama Ikon SVG (Opsional)</label>
                    <select id="ikon" name="ikon" class="form-control">
                        <option value="building">building (Gedung/Lab)</option>
                        <option value="image">image (Studio/Media)</option>
                        <option value="users">users (Coworking/Diskusi)</option>
                        <option value="book-open">book-open (Perpustakaan)</option>
                        <option value="globe">globe (Jaringan/Internet)</option>
                        <option value="sparkles">sparkles (Inovasi)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order">Nomor Urut</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">Foto / Gambar Fasilitas</label>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                <div class="form-hint">Format JPG, PNG, WEBP. Maks 3MB.</div>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="is_active" style="margin:0;cursor:pointer;font-weight:600;">Aktifkan (tampil di halaman publik)</label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Simpan Fasilitas</span>
                </button>
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
