@extends('admin.layouts.app')

@section('title', 'Kelola Alumni')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Alumni</h1>
            <p class="text-sm text-gray-500">Daftar alumni berprestasi dan testimoni lulusan S1 Bisnis Digital UNIDHA.</p>
        </div>
        <a href="{{ route('admin.alumni.create') }}" class="btn-neumorphic-primary text-sm flex items-center gap-1.5 self-start">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Alumni
        </a>
    </div>

    @if(session('success'))
    <div class="p-4 bg-emerald-50 text-emerald-800 rounded-xl border border-emerald-200 text-sm flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
    </div>
    @endif

    <div class="card-neumorphic p-4">
        <form method="GET" action="{{ route('admin.alumni.index') }}" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, angkatan, profesi, atau perusahaan..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
            <button type="submit" class="btn-neumorphic text-sm">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.alumni.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Reset</a>
            @endif
        </form>
    </div>

    <div class="card-neumorphic overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 w-20">Foto</th>
                        <th class="px-6 py-4">Nama & Angkatan</th>
                        <th class="px-6 py-4">Karier / Perusahaan</th>
                        <th class="px-6 py-4">Testimoni</th>
                        <th class="px-6 py-4 w-24 text-center">Urutan</th>
                        <th class="px-6 py-4 w-24 text-center">Status</th>
                        <th class="px-6 py-4 w-28 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($alumni as $item)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="w-12 h-12 rounded-full object-cover border border-gray-200">
                            @else
                                <div class="w-12 h-12 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-sm border border-primary/20">
                                    {{ strtoupper(substr($item->nama, 0, 2)) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $item->nama }}</div>
                            <div class="text-xs text-primary font-medium">Angkatan {{ $item->angkatan }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-800 font-medium">{{ $item->pekerjaan ?: '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $item->perusahaan ?: '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 max-w-xs truncate">
                            {{ $item->testimoni ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-center font-mono text-xs">
                            {{ $item->sort_order }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($item->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.alumni.edit', $item->id) }}" class="p-1.5 text-blue-600 hover:text-blue-800 rounded hover:bg-blue-50" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.alumni.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus alumni {{ $item->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:text-red-800 rounded hover:bg-red-50" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            Belum ada data alumni yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($alumni->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $alumni->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
