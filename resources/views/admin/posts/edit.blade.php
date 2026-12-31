@extends('admin.layouts.app')
@section('title', 'Edit Berita')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.posts.index') }}">Berita</a>
    <span class="sep">›</span>
    <span>Edit</span>
</div>

<div class="card" style="max-width:960px;">
    <div class="card-header">
        <h3>
            <x-icon name="pencil" size="18" style="color:var(--primary);" />
            <span>Edit Berita</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" id="postForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Berita <span class="required">*</span></label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kategori Berita <span class="required">*</span></label>
                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                    <option value="">— Pilih Kategori Berita —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <div class="form-hint">Kategori berita wajib dipilih. Anda juga dapat mengelola kategori melalui menu <a href="{{ route('admin.categories.index') }}" target="_blank" style="color:var(--primary);font-weight:600;">Kategori Berita</a>.</div>
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Ringkasan Singkat (Excerpt)</label>
                <textarea name="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="2" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- BLOK PENYUSUN KONTEN & DOKUMENTASI DOKUMEN/FOTO --}}
            <div class="form-group" style="margin-top:28px;">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                    <div>
                        <label style="font-size:15px;font-weight:700;color:var(--navy);margin:0;">
                            Dokumentasi & Susunan Isi Berita
                        </label>
                        <div class="form-hint" style="margin:2px 0 0;">
                            Susun artikel secara kaya dengan menyelingi teks, foto kegiatan, subjudul, dan video.
                        </div>
                    </div>
                </div>

                {{-- Container Daftar Blok --}}
                <div id="blocksContainer" style="display:flex;flex-direction:column;gap:14px;margin-bottom:16px;"></div>

                {{-- Toolbar Tambah Blok --}}
                <div style="background:#f8fafc;border:1.5px dashed #cbd5e1;border-radius:12px;padding:14px;display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;">
                    <span style="font-size:12.5px;font-weight:700;color:#64748b;margin-right:4px;">Tambah Elemen:</span>
                    <button type="button" class="btn btn-sm" onclick="addParagraphBlock()" style="background:#fff;border:1px solid #cbd5e1;">
                        <x-icon name="align-left" size="13" style="color:var(--primary);" />
                        <span>+ Paragraf</span>
                    </button>
                    <button type="button" class="btn btn-sm" onclick="addImageBlock()" style="background:#fff;border:1px solid #cbd5e1;">
                        <x-icon name="image" size="13" style="color:var(--primary);" />
                        <span>+ Foto Dokumentasi</span>
                    </button>
                    <button type="button" class="btn btn-sm" onclick="addHeadingBlock()" style="background:#fff;border:1px solid #cbd5e1;">
                        <x-icon name="type" size="13" style="color:var(--navy);" />
                        <span>+ Subjudul</span>
                    </button>
                    <button type="button" class="btn btn-sm" onclick="addVideoBlock()" style="background:#fff;border:1px solid #cbd5e1;">
                        <x-icon name="video" size="13" style="color:var(--accent);" />
                        <span>+ Video URL</span>
                    </button>
                    <button type="button" class="btn btn-sm" onclick="addLinkBlock()" style="background:#fff;border:1px solid #cbd5e1;">
                        <x-icon name="link" size="13" style="color:var(--success);" />
                        <span>+ Tautan / Sumber</span>
                    </button>
                </div>
            </div>

            {{-- Fallback Teks Biasa --}}
            <div class="form-group" style="margin-top:20px;">
                <label style="display:flex;align-items:center;justify-content:space-between;">
                    <span>Teks Konten Lengkap (Standar)</span>
                    <small style="font-weight:normal;color:var(--text-muted);">Akan disinkronkan otomatis dari blok jika menggunakan blok dokumentasi</small>
                </label>
                <textarea name="content" id="mainContent" class="form-control @error('content') is-invalid @enderror" rows="6">{{ old('content', $post->content) }}</textarea>
                @error('content') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row" style="margin-top:20px;">
                <div class="form-group">
                    <label>Gambar Sampul Utama (Featured Image)</label>
                    @if($post->featured_image)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="" style="max-width:200px;max-height:120px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                        </div>
                    @endif
                    <input type="file" name="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                    <div class="form-hint">Kosongkan jika tidak ingin mengubah gambar. Maks. 3 MB.</div>
                    @error('featured_image') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Status Publikasi <span class="required">*</span></label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="hidden" name="is_pinned" value="0">
                    <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $post->is_pinned) ? 'checked' : '' }} style="width:17px;height:17px;accent-color:var(--primary);">
                    <span>Sematkan di atas (Pinned)</span>
                </label>
            </div>

            <div style="display:flex;gap:10px;margin-top:28px;">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" size="15" />
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}" class="btn">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
let blockCounter = 0;

function createBlockShell(type, title, badgeColor, contentHtml) {
    const id = blockCounter++;
    const div = document.createElement('div');
    div.className = 'post-block-item';
    div.dataset.id = id;
    div.style = 'background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:14px;box-shadow:0 1px 3px rgba(0,0,0,0.05);position:relative;';

    div.innerHTML = `
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;border-bottom:1px solid #f1f5f9;padding-bottom:8px;">
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;background:${badgeColor};color:#fff;">${title}</span>
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
                <button type="button" onclick="moveBlockUp(this)" class="btn btn-sm" style="padding:2px 8px;font-size:11px;" title="Pindah ke Atas">▲</button>
                <button type="button" onclick="moveBlockDown(this)" class="btn btn-sm" style="padding:2px 8px;font-size:11px;" title="Pindah ke Bawah">▼</button>
                <button type="button" onclick="removeBlock(this)" class="btn btn-sm btn-danger" style="padding:2px 8px;font-size:11px;" title="Hapus">✕</button>
            </div>
        </div>
        <input type="hidden" name="blocks[${id}][type]" value="${type}">
        ${contentHtml.replaceAll('{INDEX}', id)}
    `;
    return div;
}

function addParagraphBlock(text = '') {
    const html = `
        <textarea name="blocks[{INDEX}][text]" class="form-control" rows="3" placeholder="Tuliskan isi paragraf teks di sini..." required>${escapeHtml(text)}</textarea>
    `;
    const el = createBlockShell('paragraph', 'Paragraf Teks', 'var(--primary)', html);
    document.getElementById('blocksContainer').appendChild(el);
}

function addImageBlock(existingImage = '', caption = '') {
    let previewHtml = '';
    if (existingImage) {
        previewHtml = `
            <div style="margin-bottom:8px;display:flex;align-items:center;gap:10px;">
                <img src="/storage/${existingImage}" style="height:60px;border-radius:6px;border:1px solid #cbd5e1;object-fit:cover;">
                <span style="font-size:11.5px;color:#64748b;">Foto saat ini tersimpan</span>
            </div>
            <input type="hidden" name="blocks[{INDEX}][existing_image]" value="${existingImage}">
        `;
    }

    const html = `
        ${previewHtml}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">${existingImage ? 'Ganti Foto' : 'Pilih Foto Dokumentasi *'}</label>
                <input type="file" name="block_images[{INDEX}]" class="form-control" accept="image/*" ${existingImage ? '' : 'required'}>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Keterangan Foto (Caption)</label>
                <input type="text" name="blocks[{INDEX}][caption]" class="form-control" placeholder="Contoh: Suasana workshop digital marketing..." value="${escapeHtml(caption)}">
            </div>
        </div>
    `;
    const el = createBlockShell('image', 'Foto Dokumentasi', '#2c5282', html);
    document.getElementById('blocksContainer').appendChild(el);
}

function addHeadingBlock(text = '') {
    const html = `
        <input type="text" name="blocks[{INDEX}][text]" class="form-control" placeholder="Contoh: Sambutan Ketua Program Studi / Sesi Praktik Terbuka" value="${escapeHtml(text)}" required>
    `;
    const el = createBlockShell('heading', 'Subjudul Bagian', '#0f1e33', html);
    document.getElementById('blocksContainer').appendChild(el);
}

function addVideoBlock(url = '', caption = '') {
    const html = `
        <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:12px;">
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">URL Video (YouTube / Link Video)</label>
                <input type="url" name="blocks[{INDEX}][url]" class="form-control" placeholder="https://www.youtube.com/watch?v=..." value="${escapeHtml(url)}" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Keterangan Video</label>
                <input type="text" name="blocks[{INDEX}][caption]" class="form-control" placeholder="Contoh: Highlight video kegiatan" value="${escapeHtml(caption)}">
            </div>
        </div>
    `;
    const el = createBlockShell('video', 'Video Dokumentasi', '#ef4444', html);
    document.getElementById('blocksContainer').appendChild(el);
}

function addLinkBlock(url = '', label = '') {
    const html = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Teks Tautan</label>
                <input type="text" name="blocks[{INDEX}][label]" class="form-control" placeholder="Contoh: Unduh Surat Keputusan / Kunjungi Materi" value="${escapeHtml(label)}" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">URL Tujuan</label>
                <input type="url" name="blocks[{INDEX}][url]" class="form-control" placeholder="https://..." value="${escapeHtml(url)}" required>
            </div>
        </div>
    `;
    const el = createBlockShell('link', 'Tautan / Berkas', '#10b981', html);
    document.getElementById('blocksContainer').appendChild(el);
}

function removeBlock(btn) {
    const item = btn.closest('.post-block-item');
    if (item) item.remove();
}

function moveBlockUp(btn) {
    const item = btn.closest('.post-block-item');
    if (item && item.previousElementSibling) {
        item.parentNode.insertBefore(item, item.previousElementSibling);
    }
}

function moveBlockDown(btn) {
    const item = btn.closest('.post-block-item');
    if (item && item.nextElementSibling) {
        item.parentNode.insertBefore(item.nextElementSibling, item);
    }
}

function escapeHtml(text) {
    if (!text) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

// Inisialisasi blok-blok yang tersimpan sebelumnya
document.addEventListener('DOMContentLoaded', function() {
    const existingBlocks = @json($post->content_blocks ?? []);
    if (Array.isArray(existingBlocks) && existingBlocks.length > 0) {
        existingBlocks.forEach(b => {
            if (b.type === 'paragraph') {
                addParagraphBlock(b.text || '');
            } else if (b.type === 'image') {
                addImageBlock(b.image || '', b.caption || '');
            } else if (b.type === 'heading') {
                addHeadingBlock(b.text || '');
            } else if (b.type === 'video') {
                addVideoBlock(b.url || '', b.caption || '');
            } else if (b.type === 'link') {
                addLinkBlock(b.url || '', b.label || '');
            }
        });
    }
});

// Sinkronisasi otomatis ke textarea #mainContent jika kosong saat submit
document.getElementById('postForm').addEventListener('submit', function() {
    const mainContent = document.getElementById('mainContent');
    if (!mainContent.value.trim()) {
        const paragraphs = document.querySelectorAll('textarea[name^="blocks"][name$="[text]"]');
        let combined = '';
        paragraphs.forEach(p => {
            if (p.value.trim()) combined += p.value.trim() + "\n\n";
        });
        if (combined) {
            mainContent.value = combined.trim();
        }
    }
});
</script>
@endsection
