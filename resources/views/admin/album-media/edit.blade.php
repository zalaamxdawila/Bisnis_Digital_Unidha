@extends('admin.layouts.app')
@section('title', 'Kelola Album: ' . $album->judul)

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.album-media.index') }}">Album Media Prodi</a>
    <span class="sep">›</span>
    <span>Edit: {{ Str::limit($album->judul, 35) }}</span>
</div>

<!-- Header Info Album -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div>
        <h2 style="font-size:20px;font-weight:800;color:var(--navy);margin:0 0 4px;">
            {{ $album->judul }}
        </h2>
        <div style="font-size:13px;color:var(--muted);display:flex;align-items:center;gap:12px;">
            <span><x-icon name="calendar" size="13" /> {{ $album->formatted_date }}</span>
            <span>&bull;</span>
            <span>{{ $album->foto_count }} Foto, {{ $album->video_count }} Video</span>
            <span>&bull;</span>
            <span class="badge {{ $album->status === 'published' ? 'badge-success' : 'badge-warning' }}">
                {{ $album->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
            </span>
        </div>
    </div>

    <div style="display:flex;align-items:center;gap:10px;">
        @if($album->status === 'published')
            <a href="{{ route('media-prodi.show', $album->slug) }}" target="_blank" class="btn btn-secondary btn-sm">
                <x-icon name="eye" size="14" />
                <span>Lihat di Website</span>
            </a>
        @endif
        <form method="POST" action="{{ route('admin.album-media.destroy', $album) }}"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus album ini beserta SELURUH fotonya?');"
              style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;">
                <x-icon name="trash" size="14" />
                <span>Hapus Album</span>
            </button>
        </form>
    </div>
</div>

<!-- Grid Layout: Kolom Kiri Form Pengaturan Album & Upload Tambahan, Kolom Kanan Galeri Item -->
<div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">

    <!-- Kolom Kiri: Edit Metadata & Upload Tambahan -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="edit" size="16" style="color:var(--primary);" />
                <span>Pengaturan Album</span>
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.album-media.update', $album) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Judul Album -->
                <div class="form-group">
                    <label for="judul">Judul Album <span class="required">*</span></label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $album->judul) }}"
                           required>
                    @error('judul')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Album -->
                <div class="form-group">
                    <label for="tanggal">Tanggal Album / Kegiatan <span class="required">*</span></label>
                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $album->tanggal ? $album->tanggal->format('Y-m-d') : '') }}"
                           required>
                    @error('tanggal')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Publikasi -->
                <div class="form-group">
                    <label for="status">Status Publikasi <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="published" {{ old('status', $album->status) === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                        <option value="draft" {{ old('status', $album->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <!-- Area Tambah Foto & Video Lagi -->
                <div class="form-group" style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border-soft);">
                    <label style="margin-bottom:8px;display:block;">
                        <x-icon name="plus" size="14" style="color:var(--primary);" />
                        <strong>Tambah File ke Album Ini</strong>
                    </label>

                    <div id="dropZoneEdit"
                         style="border:2px dashed #94a3b8;border-radius:10px;padding:20px 14px;text-align:center;background:#f8fafc;cursor:pointer;"
                         onclick="document.getElementById('editMediaFiles').click()">
                        <div style="font-size:13px;font-weight:700;color:var(--navy);">
                            Pilih Foto / Video Tambahan
                        </div>
                        <div style="font-size:11.5px;color:var(--muted);margin-top:3px;">
                            Dapat memilih banyak file sekaligus
                        </div>
                    </div>

                    <input type="file"
                           id="editMediaFiles"
                           name="files[]"
                           multiple
                           accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,image/*,video/*"
                           style="display:none;"
                           onchange="handleEditSelectedFiles(this)">

                    <div id="editFilesSummary" style="display:none;margin-top:10px;font-size:12px;color:#065f46;background:#ecfdf5;padding:8px 12px;border-radius:8px;border:1px solid #a7f3d0;">
                        <!-- summary text injected here -->
                    </div>
                </div>

                <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <x-icon name="save" size="14" />
                        <span>Simpan Perubahan & Unggah File</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Galeri Media yang Sudah Ada di Album Ini -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="image" size="18" style="color:var(--primary);" />
                <span>Daftar Media dalam Album ({{ $album->items->count() }} File)</span>
            </h3>
        </div>
        <div class="card-body">
            @if($album->items->count() > 0)
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(170px, 1fr));gap:16px;">
                    @foreach($album->items as $item)
                        <div style="position:relative;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #cbd5e1;box-shadow:var(--neu-shadow-sm);display:flex;flex-direction:column;">
                            <!-- Thumbnail / Video -->
                            <div style="height:120px;background:#0f172a;position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                @if($item->is_foto)
                                    <img src="{{ $item->url }}" alt="{{ $item->file_name }}" style="width:100%;height:100%;object-fit:cover;">
                                    <div style="position:absolute;top:6px;left:6px;background:rgba(15,118,110,0.9);color:#fff;padding:2px 7px;border-radius:6px;font-size:9.5px;font-weight:700;">
                                        FOTO
                                    </div>
                                @else
                                    <video src="{{ $item->url }}" preload="metadata" style="width:100%;height:100%;object-fit:cover;"></video>
                                    <div style="position:absolute;top:6px;left:6px;background:rgba(126,34,206,0.9);color:#fff;padding:2px 7px;border-radius:6px;font-size:9.5px;font-weight:700;">
                                        VIDEO
                                    </div>
                                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#fff;">
                                        <x-icon name="play" size="22" />
                                    </div>
                                @endif

                                <!-- Tombol Hapus Item Tertentu -->
                                <form method="POST" action="{{ route('admin.album-media.items.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus media ini dari album?');"
                                      style="position:absolute;top:6px;right:6px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            style="background:rgba(239,68,68,0.9);border:none;color:#fff;width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;cursor:pointer;"
                                            title="Hapus media ini">
                                        <x-icon name="trash" size="12" />
                                    </button>
                                </form>
                            </div>

                            <!-- Info Item -->
                            <div style="padding:10px;font-size:11.5px;flex:1;display:flex;flex-direction:column;justify-content:space-between;">
                                <div style="font-weight:600;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px;" title="{{ $item->file_name }}">
                                    {{ $item->file_name ?: basename($item->file_path) }}
                                </div>
                                <div style="display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:10.5px;">
                                    <span>{{ $item->formatted_size }}</span>
                                    <span>{{ $item->downloads }}x unduh</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state" style="padding:32px 16px;">
                    <x-icon name="image" size="32" style="color:var(--muted);" />
                    <h4 style="font-size:15px;font-weight:700;color:var(--navy);margin:10px 0 4px;">Album ini masih kosong</h4>
                    <p style="font-size:12.5px;color:var(--muted);margin:0;">
                        Gunakan kotak di sebelah kiri untuk mengunggah foto dan video ke dalam album ini.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function handleEditSelectedFiles(input) {
    const summary = document.getElementById('editFilesSummary');
    if (!input.files || input.files.length === 0) {
        summary.style.display = 'none';
        return;
    }
    const count = input.files.length;
    let bytes = 0;
    for (let i = 0; i < count; i++) bytes += input.files[i].size;
    const mb = (bytes / (1024 * 1024)).toFixed(1);
    summary.textContent = `✓ ${count} file baru siap diunggah (total ${mb} MB). Klik "Simpan Perubahan & Unggah File" di bawah.`;
    summary.style.display = 'block';
}
</script>
@endsection

