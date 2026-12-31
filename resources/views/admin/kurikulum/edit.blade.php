@extends('admin.layouts.app')

@section('title', 'Edit Kurikulum - ' . $kurikulum->nama)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Kurikulum</h1>
            <p class="text-sm text-gray-500">Perbarui identitas kurikulum {{ $kurikulum->nama }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.kurikulum.matakuliah', $kurikulum->id) }}" class="btn-neumorphic-primary text-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Kelola Mata Kuliah
            </a>
            <a href="{{ route('admin.kurikulum.index') }}" class="btn-neumorphic text-sm">Kembali</a>
        </div>
    </div>

    <div class="card-neumorphic p-6 max-w-2xl">
        <form action="{{ route('admin.kurikulum.update', $kurikulum->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kurikulum <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $kurikulum->nama) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Kurikulum / Periode Berlaku <span class="text-red-500">*</span></label>
                <input type="text" name="tahun_kurikulum" value="{{ old('tahun_kurikulum', $kurikulum->tahun_kurikulum) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                @error('tahun_kurikulum') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi & Profil Lulusan</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">{{ old('deskripsi', $kurikulum->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $kurikulum->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary">
                <label for="is_active" class="text-sm font-medium text-gray-700">Jadikan Kurikulum Aktif Utama</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.kurikulum.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="btn-neumorphic-primary text-sm">Perbarui Kurikulum</button>
            </div>
        </form>
    </div>
</div>
@endsection
