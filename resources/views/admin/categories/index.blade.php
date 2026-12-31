@extends('admin.layouts.app')
@section('title', 'Kategori Berita')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.posts.index') }}">Berita</a>
    <span class="sep">›</span>
    <span>Kategori Berita</span>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start;">
    <!-- Form Tambah Kategori -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="plus" size="18" style="color:var(--primary);" />
                <span>Tambah Kategori Baru</span>
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Kategori <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Kegiatan Mahasiswa, Prestasi" required>
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi (Opsional)</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Keterangan singkat tentang kategori ini...">{{ old('description') }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div style="margin-top:20px;">
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <x-icon name="save" size="15" />
                        <span>Simpan Kategori</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="folder" size="18" style="color:var(--primary);" />
                <span>Daftar Kategori Berita</span>
            </h3>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-sm">
                <x-icon name="newspaper" size="14" />
                <span>Kelola Berita</span>
            </a>
        </div>
        <div class="card-body no-pad">
            @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th style="text-align:center;">Jumlah Berita</th>
                            <th style="width:140px;text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if($category->description)
                                    <div class="text-muted">{{ Str::limit($category->description, 60) }}</div>
                                @endif
                            </td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td style="text-align:center;">
                                <span class="badge {{ $category->posts_count > 0 ? 'badge-info' : 'badge-warning' }}">
                                    {{ $category->posts_count }} berita
                                </span>
                            </td>
                            <td>
                                <div class="action-group" style="justify-content:center;">
                                    <button type="button" class="btn btn-sm" onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description ?? '') }}')" title="Edit Kategori">
                                        <x-icon name="pencil" size="14" />
                                    </button>

                                    @if($category->posts_count > 0)
                                        <button type="button" class="btn btn-sm" style="opacity:0.4;cursor:not-allowed;" title="Tidak dapat dihapus karena masih digunakan {{ $category->posts_count }} berita" onclick="alert('Kategori ini sedang digunakan oleh {{ $category->posts_count }} berita. Pindahkan berita ke kategori lain terlebih dahulu sebelum menghapus.')">
                                            <x-icon name="trash" size="14" />
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <x-icon name="trash" size="14" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">
                {{ $categories->links() }}
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">
                    <x-icon name="folder" size="28" />
                </div>
                <h4>Belum ada kategori berita</h4>
                <p>Gunakan formulir di samping untuk menambahkan kategori berita baru.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.6);z-index:99;align-items:center;justify-content:center;padding:20px;">
    <div class="card" style="max-width:480px;width:100%;box-shadow:var(--neu-shadow-lg);">
        <div class="card-header">
            <h3>
                <x-icon name="pencil" size="18" style="color:var(--primary);" />
                <span>Edit Kategori Berita</span>
            </h3>
            <button type="button" class="btn btn-sm" onclick="closeEditModal()" style="border:none;background:none;font-size:16px;">✕</button>
        </div>
        <div class="card-body">
            <form id="editCategoryForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Kategori <span class="required">*</span></label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi (Opsional)</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                    <button type="button" class="btn" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" size="14" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(id, name, description) {
    const modal = document.getElementById('editCategoryModal');
    const form = document.getElementById('editCategoryForm');
    form.action = `/admin/categories/${id}`;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    modal.style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editCategoryModal').style.display = 'none';
}

// Tutup modal jika klik di luar box
document.getElementById('editCategoryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>
@endsection

