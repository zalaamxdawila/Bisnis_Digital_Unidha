@extends('admin.layouts.app')
@section('title', 'Tambah FAQ')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.faq.index') }}">FAQ</a>
    <span class="sep">›</span>
    <span>Tambah</span>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Tambah Pertanyaan FAQ</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.faq.store') }}">
            @csrf

            <div class="form-group">
                <label for="pertanyaan">Pertanyaan <span class="required">*</span></label>
                <input type="text" id="pertanyaan" name="pertanyaan" class="form-control @error('pertanyaan') is-invalid @enderror" placeholder="Contoh: Apakah tersedia beasiswa untuk mahasiswa baru?" value="{{ old('pertanyaan') }}" required>
                @error('pertanyaan')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jawaban">Jawaban Lengkap <span class="required">*</span></label>
                <textarea id="jawaban" name="jawaban" class="form-control @error('jawaban') is-invalid @enderror" rows="4" placeholder="Tuliskan jawaban yang jelas dan informatif..." required>{{ old('jawaban') }}</textarea>
                @error('jawaban')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="sort_order">Nomor Urut</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:10px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="is_active" style="margin:0;cursor:pointer;font-weight:600;">Aktifkan (tampil di website publik)</label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Simpan FAQ</span>
                </button>
                <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
