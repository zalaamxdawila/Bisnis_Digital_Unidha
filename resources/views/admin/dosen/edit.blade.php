@extends('admin.layouts.app')
@section('title', 'Edit Dosen')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.dosen.index') }}">Data Dosen</a>
    <span class="sep">›</span>
    <span>Edit: {{ $dosen->nama }}</span>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header">
        <h3>
            <x-icon name="pencil" size="18" style="color:var(--primary);" />
            <span>Edit Data Dosen</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.dosen.update', $dosen) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $dosen->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NIDN</label>
                    <input type="text" name="nidn" value="{{ old('nidn', $dosen->nidn) }}" class="form-control @error('nidn') is-invalid @enderror">
                    @error('nidn') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $dosen->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Jabatan di Program Studi <span class="required">*</span></label>
                <select name="jabatan_struktural" class="form-control @error('jabatan_struktural') is-invalid @enderror" required>
                    <option value="">— Pilih Jabatan di Program Studi —</option>
                    @foreach($jabatanOptions as $val => $label)
                        <option value="{{ $val }}" {{ old('jabatan_struktural', $dosen->jabatan_struktural) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="form-hint" style="color:var(--text-muted);margin-top:4px;">
                    Setiap jabatan struktural (Ketua Prodi, Sekretaris Prodi, GKM) hanya boleh dipegang oleh 1 orang. Jika dialihkan, pemegang sebelumnya otomatis menjadi Dosen Biasa.
                </div>
                @error('jabatan_struktural') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" class="form-control @error('pendidikan_terakhir') is-invalid @enderror">
                        <option value="">— Pilih —</option>
                        @foreach(['S1', 'S2', 'S3', 'Profesor'] as $p)
                            <option value="{{ $p }}" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                    @error('pendidikan_terakhir') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}" class="form-control @error('bidang_keahlian') is-invalid @enderror">
                    @error('bidang_keahlian') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Biografi</label>
                <textarea name="biografi" class="form-control @error('biografi') is-invalid @enderror" rows="4">{{ old('biografi', $dosen->biografi) }}</textarea>
                @error('biografi') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Foto</label>
                    @if($dosen->foto)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset('storage/' . $dosen->foto) }}" alt="{{ $dosen->nama }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                        </div>
                    @endif
                    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                    <div class="form-hint">Kosongkan jika tidak ingin mengubah foto. Maks. 2 MB.</div>
                    @error('foto') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $dosen->sort_order) }}" class="form-control @error('sort_order') is-invalid @enderror" min="0">
                    @error('sort_order') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $dosen->is_active) ? 'checked' : '' }}> Aktif
                </label>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="15" />
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('admin.dosen.index') }}" class="btn">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
