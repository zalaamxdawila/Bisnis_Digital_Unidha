@extends('admin.layouts.app')
@section('title', 'Media')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Media</span>
</div>

{{-- Upload Area --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div style="border:2px dashed #cbd5e1;border-radius:14px;padding:32px 20px;text-align:center;background:#f8fafc;box-shadow:var(--neu-inset);transition:border-color .2s;" id="dropZone">
                <div style="display:inline-flex;align-items:center;justify-content:center;width:60px;height:60px;background:#ffffff;border-radius:16px;box-shadow:var(--neu-shadow-sm);color:var(--primary);margin-bottom:12px;">
                    <x-icon name="upload" size="28" />
                </div>
                <p style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:4px;">Drag & drop file atau klik untuk memilih</p>
                <p style="font-size:12px;color:var(--muted);">JPG, PNG, GIF, WEBP, PDF, DOC, XLS, PPT — Maks. 5 MB per file</p>
                <input type="file" name="files[]" multiple id="fileInput" style="display:none;" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                <button type="button" onclick="document.getElementById('fileInput').click()" class="btn btn-primary btn-sm" style="margin-top:14px;">
                    <x-icon name="paperclip" size="14" />
                    <span>Pilih File</span>
                </button>
            </div>
            <div id="fileList" style="margin-top:14px;display:none;">
                <div id="fileNames" style="font-size:13px;color:var(--text);margin-bottom:8px;font-weight:500;"></div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="upload" size="14" />
                    <span>Mulai Upload</span>
                </button>
            </div>
        </form>
        @error('files.*') <div class="form-error" style="margin-top:8px;">{{ $message }}</div> @enderror
    </div>
</div>

{{-- Filter & List --}}
<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="image" size="18" style="color:var(--primary);" />
            <span>Library Media</span>
        </h3>
        <form method="GET" action="{{ route('admin.media.index') }}" class="search-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama file..." style="min-width:180px;">
            <select name="type" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Gambar</option>
                <option value="document" {{ request('type') === 'document' ? 'selected' : '' }}>Dokumen</option>
            </select>
            <button type="submit" class="btn btn-sm">
                <x-icon name="search" size="14" />
                <span>Cari</span>
            </button>
            @if(request('search') || request('type'))
                <a href="{{ route('admin.media.index') }}" class="btn btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body">
        @if($media->count() > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:16px;">
            @foreach($media as $item)
            <div style="border:1px solid var(--border-soft);border-radius:12px;overflow:hidden;background:#fff;position:relative;box-shadow:var(--neu-shadow-sm);transition:transform .2s, box-shadow .2s;" class="media-card">
                <div style="height:120px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;overflow:hidden;border-bottom:1px solid #f1f5f9;">
                    @if($item->is_image)
                        <img src="{{ $item->url }}" alt="{{ $item->alt_text ?? $item->original_name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="color:var(--muted);"><x-icon name="file-text" size="36" /></div>
                    @endif
                </div>
                <div style="padding:12px;">
                    <div style="font-size:12px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $item->original_name }}">{{ $item->original_name }}</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:3px;">{{ $item->human_size }} · {{ strtoupper(pathinfo($item->original_name, PATHINFO_EXTENSION)) }}</div>
                    <div style="display:flex;gap:6px;margin-top:10px;">
                        @if($item->is_image)
                            <a href="{{ $item->url }}" target="_blank" class="btn btn-sm" style="flex:1;padding:5px;" title="Lihat Gambar" aria-label="Lihat Gambar">
                                <x-icon name="eye" size="13" />
                            </a>
                        @endif
                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus media ini?')" style="flex:1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="width:100%;padding:5px;" title="Hapus" aria-label="Hapus">
                                <x-icon name="trash" size="13" />
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pagination-wrap" style="margin-top:20px;">
            {{ $media->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <x-icon name="image" size="28" />
            </div>
            <h4>Belum ada media</h4>
            <p>Upload file menggunakan area di atas.</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    const fileNames = document.getElementById('fileNames');

    ['dragenter','dragover'].forEach(e => {
        dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.style.borderColor = 'var(--primary)'; });
    });
    ['dragleave','drop'].forEach(e => {
        dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.style.borderColor = '#cbd5e1'; });
    });
    dropZone.addEventListener('drop', ev => {
        if (ev.dataTransfer.files.length) {
            fileInput.files = ev.dataTransfer.files;
            showFiles(ev.dataTransfer.files);
        }
    });
    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) showFiles(fileInput.files);
    });

    function showFiles(files) {
        fileList.style.display = 'block';
        const names = Array.from(files).map(f => f.name + ' (' + (f.size/1024).toFixed(0) + ' KB)').join(', ');
        fileNames.textContent = files.length + ' file dipilih: ' + names;
    }
</script>
@endpush
