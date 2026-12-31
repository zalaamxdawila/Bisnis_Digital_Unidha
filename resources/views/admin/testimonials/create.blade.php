@extends('admin.layouts.app')
@section('title', 'Tambah Testimonial')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.testimonials.index') }}">Testimonial Mahasiswa</a>
    <span class="sep">›</span>
    <span>Tambah Baru</span>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Tambah Testimonial Mahasiswa</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Mahasiswa <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="Contoh: Kintan Kurniadi Akroma">
                    @error('nama') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Keterangan / Status</label>
                    <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan', 'Mahasiswi Bisnis Digital') }}" placeholder="Contoh: Mahasiswi Bisnis Digital / Alumnus">
                    @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Isi Testimoni <span class="required">*</span></label>
                <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" rows="4" required placeholder="Tuliskan pengalaman atau kutipan mahasiswa...">{{ old('konten') }}</textarea>
                @error('konten') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Foto Mahasiswa</label>
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                <div class="form-hint">Format foto: PNG, JPG, WEBP (maks. 3MB).</div>
                @error('foto') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                    <div class="form-hint">Nomor kecil tampil lebih awal.</div>
                </div>
                <div class="form-group" style="padding-top:28px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="accent-color:var(--primary);width:16px;height:16px;">
                        <span>Status Aktif (Tampilkan di Beranda)</span>
                    </label>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                <a href="{{ route('admin.testimonials.index') }}" class="btn">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" size="14" />
                    <span>Simpan Testimonial</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

