@extends('admin.layouts.app')
@section('title', 'Edit Testimonial')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.testimonials.index') }}">Testimonial Mahasiswa</a>
    <span class="sep">›</span>
    <span>Edit Testimonial</span>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-header">
        <h3>
            <x-icon name="pencil" size="18" style="color:var(--primary);" />
            <span>Edit Testimonial: {{ $testimonial->nama }}</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Mahasiswa <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $testimonial->nama) }}" required>
                    @error('nama') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Keterangan / Status</label>
                    <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan', $testimonial->keterangan) }}">
                    @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Isi Testimoni <span class="required">*</span></label>
                <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" rows="4" required>{{ old('konten', $testimonial->konten) }}</textarea>
                @error('konten') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Foto Mahasiswa</label>
                @if($testimonial->foto)
                    <div style="margin-bottom:10px;display:flex;align-items:center;gap:12px;">
                        <img src="{{ asset('storage/' . $testimonial->foto) }}" alt="{{ $testimonial->nama }}" style="width:64px;height:64px;border-radius:12px;object-fit:cover;border:1.5px solid var(--border);box-shadow:var(--neu-shadow-sm);">
                        <span style="font-size:12px;color:var(--muted);">Berkas saat ini: {{ $testimonial->foto }}</span>
                    </div>
                @endif
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                <div class="form-hint">Pilih berkas baru jika ingin mengganti foto. Kosongkan jika tidak ingin mengubah. Format: PNG, JPG, WEBP.</div>
                @error('foto') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order) }}">
                </div>
                <div class="form-group" style="padding-top:28px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }} style="accent-color:var(--primary);width:16px;height:16px;">
                        <span>Status Aktif (Tampilkan di Beranda)</span>
                    </label>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                <a href="{{ route('admin.testimonials.index') }}" class="btn">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" size="14" />
                    <span>Perbarui Testimonial</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

