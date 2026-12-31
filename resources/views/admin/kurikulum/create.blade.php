@extends('admin.layouts.app')

@section('title', 'Tambah Kurikulum')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Kurikulum Baru</h1>
            <p class="text-sm text-gray-500">Buat paket kurikulum / tahun akademik untuk program studi.</p>
        </div>
        <a href="{{ route('admin.kurikulum.index') }}" class="btn-neumorphic text-sm">
            Kembali
        </a>
    </div>

    <div class="card-neumorphic p-6 max-w-2xl">
        <form action="{{ route('admin.kurikulum.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kurikulum <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Kurikulum OBE Berbasis MBKM"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Kurikulum / Periode Berlaku <span class="text-red-500">*</span></label>
                <input type="text" name="tahun_kurikulum" value="{{ old('tahun_kurikulum', '2024/2025') }}" required placeholder="Contoh: 2024/2025 atau 2024"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                @error('tahun_kurikulum') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi & Profil Lulusan</label>
                <textarea name="deskripsi" rows="4" placeholder="Penjelasan capaian pembelajaran, struktur kurikulum, atau kompetensi lulusan..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary">
                <label for="is_active" class="text-sm font-medium text-gray-700">Jadikan Kurikulum Aktif Utama</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.kurikulum.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="btn-neumorphic-primary text-sm">Simpan Kurikulum</button>
            </div>
        </form>
    </div>
</div>
@endsection
