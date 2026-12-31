@extends('admin.layouts.app')
@section('title', 'Edit Media Prodi: ' . $mediaProdi->judul)

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.media-prodi.index') }}">Media Prodi</a>
    <span class="sep">›</span>
    <span>Edit: {{ Str::limit($mediaProdi->judul, 30) }}</span>
</div>

<div class="card" style="max-width:760px;">
    <div class="card-header">
        <h3>
            <x-icon name="edit" size="18" style="color:var(--primary);" />
            <span>Edit Data Media Prodi</span>
        </h3>
        <span class="badge" style="{{ $mediaProdi->is_video ? 'background:#f3e8ff;color:#7e22ce;border:1px solid #d8b4fe;' : 'background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;' }}">
            <x-icon name="{{ $mediaProdi->is_video ? 'video' : 'image' }}" size="12" />
            <span>{{ $mediaProdi->is_video ? 'Media Video' : 'Media Foto' }}</span>
        </span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.media-prodi.update', $mediaProdi) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Judul Media -->
            <div class="form-group">
                <label for="judul">Judul Media <span class="required">*</span></label>
                <input type="text"
                       id="judul"
                       name="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul', $mediaProdi->judul) }}"
                       required>
                <div class="form-hint">Nama file unduhan saat ini: <code>{{ $mediaProdi->download_filename }}</code></div>
                @error('judul')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label for="deskripsi">Deskripsi / Keterangan (Opsional)</label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="3">{{ old('deskripsi', $mediaProdi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Form Row: Tanggal Kegiatan & Status -->
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_kegiatan">Tanggal Kegiatan (Opsional)</label>
                    <input type="date"
                           id="tanggal_kegiatan"
                           name="tanggal_kegiatan"
                           class="form-control @error('tanggal_kegiatan') is-invalid @enderror"
                           value="{{ old('tanggal_kegiatan', $mediaProdi->tanggal_kegiatan ? $mediaProdi->tanggal_kegiatan->format('Y-m-d') : '') }}">
                    @error('tanggal_kegiatan')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Publikasi <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="published" {{ old('status', $mediaProdi->status) === 'published' ? 'selected' : '' }}>Dipublikasikan (Tampil di Website Publik)</option>
                        <option value="draft" {{ old('status', $mediaProdi->status) === 'draft' ? 'selected' : '' }}>Draft (Hanya Terlihat di CMS Admin)</option>
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- File Saat Ini -->
            <div class="form-group" style="margin-top:14px;padding:14px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;">
                <label style="margin-bottom:8px;">File Media Saat Ini</label>
                <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;">
                    <div style="width:160px;height:110px;border-radius:8px;overflow:hidden;background:#0f172a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        @if($mediaProdi->is_foto)
                            <img src="{{ $mediaProdi->url }}" alt="{{ $mediaProdi->judul }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <video src="{{ $mediaProdi->url }}" controls style="width:100%;height:100%;object-fit:cover;"></video>
                        @endif
                    </div>
                    <div style="flex:1;min-width:200px;">
                        <div style="font-weight:700;color:var(--navy);font-size:13.5px;margin-bottom:4px;">
                            {{ $mediaProdi->original_name ?: basename($mediaProdi->file_path) }}
                        </div>
                        <div style="font-size:12px;color:var(--muted);line-height:1.6;">
                            <div>Tipe: <strong>{{ strtoupper($mediaProdi->jenis) }}</strong> ({{ $mediaProdi->mime_type ?: 'application/octet-stream' }})</div>
                            <div>Ukuran: <strong>{{ $mediaProdi->formatted_size }}</strong> &bull; Total Unduhan: <strong>{{ $mediaProdi->downloads }}x</strong></div>
                        </div>
                        <div style="margin-top:8px;">
                            <a href="{{ route('admin.media-prodi.download', $mediaProdi) }}" class="btn btn-sm btn-secondary" style="font-size:11px;padding:4px 8px;">
                                <x-icon name="download" size="12" />
                                <span>Unduh File Ini</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ganti File Media (Opsional) -->
            <div class="form-group" style="margin-top:16px;">
                <label for="file">Ganti File Media (Opsional)</label>
                <input type="file"
                       id="file"
                       name="file"
                       class="form-control @error('file') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,video/*,image/*"
                       onchange="handleEditFileSelect(this)">
                <div class="form-hint" style="margin-top:6px;">
                    Kosongkan jika tidak ingin mengganti file. Format didukung: Foto (JPG, PNG, WEBP) &bull; Video (MP4, WEBM, MOV). Maksimal 100 MB.
                </div>
                @error('file')
                    <div class="form-error">{{ $message }}</div>
                @enderror

                <!-- Live Auto-Detection & Preview Box for new replacement file -->
                <div id="newFilePreviewBox" style="display:none;margin-top:14px;padding:14px;border-radius:12px;background:#fefce8;border:1.5px dashed #facc15;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span id="newDetectedBadge" class="badge" style="font-size:12px;padding:4px 10px;">-</span>
                            <span id="newDetectedFileName" style="font-size:13px;font-weight:600;color:var(--navy);">-</span>
                        </div>
                        <span id="newDetectedFileSize" style="font-size:12px;color:var(--muted);">-</span>
                    </div>

                    <div id="newPreviewMediaContainer" style="max-height:240px;overflow:hidden;border-radius:8px;background:#0f172a;display:flex;align-items:center;justify-content:center;">
                    </div>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin-top:28px;padding-top:18px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('admin.media-prodi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function handleEditFileSelect(input) {
    const box = document.getElementById('newFilePreviewBox');
    const badge = document.getElementById('newDetectedBadge');
    const nameEl = document.getElementById('newDetectedFileName');
    const sizeEl = document.getElementById('newDetectedFileSize');
    const container = document.getElementById('newPreviewMediaContainer');

    if (!input.files || !input.files[0]) {
        box.style.display = 'none';
        container.innerHTML = '';
        return;
    }

    const file = input.files[0];
    const isVideo = file.type.startsWith('video/') || /\.(mp4|webm|mov)$/i.test(file.name);

    nameEl.textContent = file.name;
    sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

    if (isVideo) {
        badge.className = 'badge';
        badge.style.background = '#f3e8ff';
        badge.style.color = '#7e22ce';
        badge.style.border = '1px solid #d8b4fe';
        badge.textContent = '🎥 File Baru: Video';

        const fileURL = URL.createObjectURL(file);
        container.innerHTML = `<video src="${fileURL}" controls style="max-height:220px;width:100%;border-radius:6px;background:#000;"></video>`;
    } else {
        badge.className = 'badge';
        badge.style.background = '#e0f2fe';
        badge.style.color = '#0369a1';
        badge.style.border = '1px solid #bae6fd';
        badge.textContent = '📷 File Baru: Foto';

        const fileURL = URL.createObjectURL(file);
        container.innerHTML = `<img src="${fileURL}" alt="Preview" style="max-height:220px;max-width:100%;object-fit:contain;border-radius:6px;">`;
    }

    box.style.display = 'block';
}
</script>
@endsection

