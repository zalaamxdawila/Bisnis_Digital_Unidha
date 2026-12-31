@extends('admin.layouts.app')
@section('title', 'Unggah Media Prodi Baru')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.media-prodi.index') }}">Media Prodi</a>
    <span class="sep">›</span>
    <span>Unggah Media</span>
</div>

<div class="card" style="max-width:760px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Form Unggah Media Prodi (Foto / Video)</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.media-prodi.store') }}" enctype="multipart/form-data" id="mediaUploadForm">
            @csrf

            <!-- Judul Media -->
            <div class="form-group">
                <label for="judul">Judul Media <span class="required">*</span></label>
                <input type="text"
                       id="judul"
                       name="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       placeholder="Contoh: Kuliah Umum Transformasi Digital & AI 2026"
                       value="{{ old('judul') }}"
                       required>
                <div class="form-hint">Judul ini juga akan digunakan sebagai nama file saat pengguna mengunduh.</div>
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
                          rows="3"
                          placeholder="Tuliskan ringkasan kegiatan, narasumber, atau konteks dokumentasi ini...">{{ old('deskripsi') }}</textarea>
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
                           value="{{ old('tanggal_kegiatan', date('Y-m-d')) }}">
                    <div class="form-hint">Tanggal pelaksanaan kegiatan atau momen yang didokumentasikan.</div>
                    @error('tanggal_kegiatan')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Publikasi <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Dipublikasikan (Tampil di Website Publik)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hanya Terlihat di CMS Admin)</option>
                    </select>
                    <div class="form-hint">Media berstatus Draft tidak akan tampil dan tidak dapat diunduh oleh publik.</div>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Upload File Media -->
            <div class="form-group" style="margin-top:10px;">
                <label for="file">File Media (Foto atau Video) <span class="required">*</span></label>
                <input type="file"
                       id="file"
                       name="file"
                       class="form-control @error('file') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,video/*,image/*"
                       required
                       onchange="handleFileSelect(this)">
                <div class="form-hint" style="margin-top:6px;line-height:1.5;">
                    <strong>Format didukung:</strong> Foto (JPG, PNG, WEBP) &bull; Video (MP4, WEBM, MOV). Maksimal 100 MB.
                </div>
                @error('file')
                    <div class="form-error">{{ $message }}</div>
                @enderror

                <!-- Live Auto-Detection & Preview Box -->
                <div id="filePreviewBox" style="display:none;margin-top:14px;padding:14px;border-radius:12px;background:#f8fafc;border:1.5px dashed #cbd5e1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span id="detectedBadge" class="badge" style="font-size:12px;padding:4px 10px;">-</span>
                            <span id="detectedFileName" style="font-size:13px;font-weight:600;color:var(--navy);">-</span>
                        </div>
                        <span id="detectedFileSize" style="font-size:12px;color:var(--muted);">-</span>
                    </div>

                    <div id="previewMediaContainer" style="max-height:260px;overflow:hidden;border-radius:8px;background:#0f172a;display:flex;align-items:center;justify-content:center;">
                        <!-- Thumbnail preview injected here -->
                    </div>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin-top:28px;padding-top:18px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="14" />
                    <span>Unggah Media</span>
                </button>
                <a href="{{ route('admin.media-prodi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function handleFileSelect(input) {
    const box = document.getElementById('filePreviewBox');
    const badge = document.getElementById('detectedBadge');
    const nameEl = document.getElementById('detectedFileName');
    const sizeEl = document.getElementById('detectedFileSize');
    const container = document.getElementById('previewMediaContainer');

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
        badge.textContent = '🎥 Terdeteksi: Video';

        const fileURL = URL.createObjectURL(file);
        container.innerHTML = `<video src="${fileURL}" controls style="max-height:240px;width:100%;border-radius:6px;background:#000;"></video>`;
    } else {
        badge.className = 'badge';
        badge.style.background = '#e0f2fe';
        badge.style.color = '#0369a1';
        badge.style.border = '1px solid #bae6fd';
        badge.textContent = '📷 Terdeteksi: Foto';

        const fileURL = URL.createObjectURL(file);
        container.innerHTML = `<img src="${fileURL}" alt="Preview" style="max-height:240px;max-width:100%;object-fit:contain;border-radius:6px;">`;
    }

    box.style.display = 'block';
}
</script>
@endsection

