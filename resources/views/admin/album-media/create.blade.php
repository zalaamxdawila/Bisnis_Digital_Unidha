@extends('admin.layouts.app')
@section('title', 'Buat Album Media Baru')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.album-media.index') }}">Album Media Prodi</a>
    <span class="sep">›</span>
    <span>Buat Album Baru</span>
</div>

<div class="card" style="max-width:820px;">
    <div class="card-header">
        <h3>
            <x-icon name="plus" size="18" style="color:var(--primary);" />
            <span>Form Buat Album Media Kegiatan Baru</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.album-media.store') }}" enctype="multipart/form-data" id="albumCreateForm">
            @csrf

            <!-- 1. Judul Album (Wajib) -->
            <div class="form-group">
                <label for="judul">Judul Album <span class="required">*</span></label>
                <input type="text"
                       id="judul"
                       name="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       placeholder="Contoh: Album Kemah Bakti 2026, Album Seminar Nasional AI & Bisnis"
                       value="{{ old('judul') }}"
                       required>
                @error('judul')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- 2. Tanggal Album (Wajib) & Status -->
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal">Tanggal Album / Kegiatan <span class="required">*</span></label>
                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required>
                    @error('tanggal')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Publikasi <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Dipublikasikan (Tampil di Website Publik)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hanya di CMS Admin)</option>
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- 3. Upload Foto dan Video (Banyak File Sekaligus) -->
            <div class="form-group" style="margin-top:14px;">
                <label for="mediaFiles">
                    Upload Foto & Video Sekaligus (Dapat Memilih Banyak File)
                </label>

                <!-- Drag & Drop Zone -->
                <div id="dropZone"
                     style="border:2px dashed #94a3b8;border-radius:14px;padding:36px 20px;text-align:center;background:#f8fafc;cursor:pointer;transition:border-color .2s, background .2s;"
                     onclick="document.getElementById('mediaFiles').click()">
                    <div style="width:52px;height:52px;border-radius:12px;background:var(--primary-light);color:var(--primary);border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                        <x-icon name="image" size="26" />
                    </div>
                    <div style="font-weight:700;color:var(--navy);font-size:15px;margin-bottom:4px;">
                        Klik untuk Memilih File atau Tarik (Drag & Drop) ke Sini
                    </div>
                    <p style="font-size:12.5px;color:var(--muted);margin:0;">
                        Dapat memilih puluhan foto dan video sekaligus dari laptop/komputer Anda.
                    </p>
                    <div style="margin-top:8px;font-size:11.5px;color:var(--muted);">
                        Format Foto: <strong>JPG, PNG, WEBP</strong> &bull; Format Video: <strong>MP4, WEBM, MOV</strong> (Maks 100 MB per file)
                    </div>
                </div>

                <input type="file"
                       id="mediaFiles"
                       name="files[]"
                       multiple
                       accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,image/*,video/*"
                       style="display:none;"
                       onchange="handleSelectedFiles(this)">

                @error('files.*')
                    <div class="form-error">{{ $message }}</div>
                @enderror

                <!-- Summary Info File Terpilih -->
                <div id="fileSelectionSummary" style="display:none;margin-top:14px;padding:12px 16px;border-radius:10px;background:#ecfdf5;border:1px solid #a7f3d0;display:none;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:10px;color:#065f46;font-weight:600;font-size:13px;">
                        <x-icon name="check" size="16" />
                        <span id="selectedSummaryText">0 file dipilih</span>
                    </div>
                    <button type="button" onclick="clearSelectedFiles()" style="background:none;border:none;color:#b91c1c;font-size:12px;font-weight:600;cursor:pointer;">
                        Hapus Semua Pilihan
                    </button>
                </div>

                <!-- Preview Grid Selected Files -->
                <div id="selectedPreviewGrid" style="display:none;grid-template-columns:repeat(auto-fill, minmax(130px, 1fr));gap:12px;margin-top:14px;max-height:360px;overflow-y:auto;padding:8px;background:#f1f5f9;border-radius:12px;">
                    <!-- Diinjeksi via Javascript -->
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin-top:28px;padding-top:18px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary" id="btnSubmit">
                    <x-icon name="save" size="14" />
                    <span>Simpan & Buat Album</span>
                </button>
                <a href="{{ route('admin.album-media.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('mediaFiles');
const summaryBox = document.getElementById('fileSelectionSummary');
const summaryText = document.getElementById('selectedSummaryText');
const previewGrid = document.getElementById('selectedPreviewGrid');

['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--primary)';
        dropZone.style.background = '#e0f2fe';
    });
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#94a3b8';
        dropZone.style.background = '#f8fafc';
    });
});

dropZone.addEventListener('drop', (e) => {
    if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        fileInput.files = e.dataTransfer.files;
        handleSelectedFiles(fileInput);
    }
});

function handleSelectedFiles(input) {
    if (!input.files || input.files.length === 0) {
        summaryBox.style.display = 'none';
        previewGrid.style.display = 'none';
        previewGrid.innerHTML = '';
        return;
    }

    const files = Array.from(input.files);
    let fotoCount = 0;
    let videoCount = 0;
    let totalBytes = 0;

    previewGrid.innerHTML = '';

    files.forEach((file, index) => {
        totalBytes += file.size;
        const isVideo = file.type.startsWith('video/') || /\.(mp4|webm|mov)$/i.test(file.name);
        if (isVideo) videoCount++; else fotoCount++;

        const card = document.createElement('div');
        card.style.cssText = 'position:relative;background:#fff;border-radius:10px;overflow:hidden;border:1px solid #cbd5e1;box-shadow:0 1px 3px rgba(0,0,0,0.05);';

        const thumbBox = document.createElement('div');
        thumbBox.style.cssText = 'height:95px;background:#0f172a;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;';

        if (isVideo) {
            thumbBox.innerHTML = `
                <div style="color:#fff;text-align:center;">
                    <div style="font-size:22px;">🎥</div>
                    <div style="font-size:10px;margin-top:2px;font-weight:700;color:#c084fc;">VIDEO</div>
                </div>
            `;
        } else {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
            thumbBox.appendChild(img);
        }

        const infoBox = document.createElement('div');
        infoBox.style.cssText = 'padding:6px 8px;font-size:11px;';
        infoBox.innerHTML = `
            <div style="font-weight:600;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${file.name}">
                ${file.name}
            </div>
            <div style="color:#64748b;font-size:10px;margin-top:2px;">
                ${(file.size / 1024 > 1024 ? (file.size / (1024 * 1024)).toFixed(1) + ' MB' : (file.size / 1024).toFixed(0) + ' KB')}
            </div>
        `;

        card.appendChild(thumbBox);
        card.appendChild(infoBox);
        previewGrid.appendChild(card);
    });

    const totalMB = (totalBytes / (1024 * 1024)).toFixed(1);
    summaryText.textContent = `${files.length} file dipilih (${fotoCount} foto, ${videoCount} video — total ${totalMB} MB)`;
    summaryBox.style.display = 'flex';
    previewGrid.style.display = 'grid';
}

function clearSelectedFiles() {
    fileInput.value = '';
    summaryBox.style.display = 'none';
    previewGrid.style.display = 'none';
    previewGrid.innerHTML = '';
}
</script>
@endsection

