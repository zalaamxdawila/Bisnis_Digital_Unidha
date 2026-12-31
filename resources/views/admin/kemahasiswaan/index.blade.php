@extends('admin.layouts.app')
@section('title', 'Kelola HIMBIG & Kemahasiswaan')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Kemahasiswaan</span>
    <span class="sep">›</span>
    <span>HIMBIG</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px;font-weight:800;color:var(--text);letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;">
            <x-icon name="users" size="22" style="color:var(--primary);" />
            <span>Pengelolaan HIMBIG & Kemahasiswaan</span>
        </h2>
        <p style="font-size:13px;color:var(--muted);margin-top:2px;">
            Kelola profil organisasi, struktur pengurus, kegiatan mahasiswa, album dokumentasi foto, dan kontak resmi HIMBIG.
        </p>
    </div>
    <a href="{{ route('kemahasiswaan.himbig') }}" target="_blank" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
        <x-icon name="arrow-right" size="14" />
        <span>Lihat Halaman Publik HIMBIG</span>
    </a>
</div>

{{-- Notification Messages --}}
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:20px;">
        <x-icon name="check" size="18" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <div>
            <strong>Terjadi kesalahan input:</strong>
            <ul style="margin:6px 0 0 18px;font-size:12.5px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Tab Navigation Bar --}}
<div class="himbig-tabs-bar" style="display:flex;gap:8px;border-bottom:2px solid var(--border);margin-bottom:24px;overflow-x:auto;padding-bottom:2px;">
    <a href="?tab=profil" class="himbig-tab-btn {{ $activeTab === 'profil' ? 'active' : '' }}">
        <x-icon name="building" size="16" />
        <span>Profil Organisasi</span>
    </a>
    <a href="?tab=pengurus" class="himbig-tab-btn {{ $activeTab === 'pengurus' ? 'active' : '' }}">
        <x-icon name="users" size="16" />
        <span>Susunan Pengurus</span>
        <span class="tab-count">{{ $pengurus->count() }}</span>
    </a>
    <a href="?tab=jabatan" class="himbig-tab-btn {{ $activeTab === 'jabatan' ? 'active' : '' }}">
        <x-icon name="briefcase" size="16" />
        <span>Jabatan</span>
        <span class="tab-count">{{ $jabatans->count() }}</span>
    </a>
    <a href="?tab=divisi" class="himbig-tab-btn {{ $activeTab === 'divisi' ? 'active' : '' }}">
        <x-icon name="folder" size="16" />
        <span>Divisi</span>
        <span class="tab-count">{{ $divisis->count() }}</span>
    </a>
    <a href="?tab=kegiatan" class="himbig-tab-btn {{ $activeTab === 'kegiatan' ? 'active' : '' }}">
        <x-icon name="calendar" size="16" />
        <span>Kegiatan Mahasiswa</span>
        <span class="tab-count">{{ $kegiatan->total() }}</span>
    </a>
    <a href="?tab=album" class="himbig-tab-btn {{ $activeTab === 'album' ? 'active' : '' }}">
        <x-icon name="image" size="16" />
        <span>Album Foto Kegiatan</span>
        <span class="tab-count">{{ $albums->total() }}</span>
    </a>
    <a href="?tab=kontak" class="himbig-tab-btn {{ $activeTab === 'kontak' ? 'active' : '' }}">
        <x-icon name="phone" size="16" />
        <span>Kontak HIMBIG</span>
    </a>
</div>

{{-- TAB 1: PROFIL ORGANISASI --}}
@if($activeTab === 'profil')
<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="building" size="18" style="color:var(--primary);" />
            <span>Profil & Identitas HIMBIG</span>
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kemahasiswaan.profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Organisasi <span class="required">*</span></label>
                    <input type="text" name="himbig_org_name" class="form-control"
                        value="{{ old('himbig_org_name', $himbigSettings['himbig_org_name']->value ?? 'HIMBIG — Himpunan Mahasiswa Bisnis Digital') }}" required>
                    <span class="form-hint">Nama resmi himpunan mahasiswa di halaman publik.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Periode Kepengurusan Aktif <span class="required">*</span></label>
                    <input type="text" name="himbig_periode" class="form-control"
                        value="{{ old('himbig_periode', $himbigSettings['himbig_periode']->value ?? '2026/2027') }}" placeholder="Contoh: 2026/2027" required>
                    <span class="form-hint">Periode yang saat ini aktif ditampilkan.</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi & Profil Singkat</label>
                <textarea name="himbig_description" class="form-control" rows="3">{{ old('himbig_description', $himbigSettings['himbig_description']->value ?? '') }}</textarea>
                <span class="form-hint">Ringkasan tentang profil organisasi di banner utama halaman HIMBIG.</span>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Visi Organisasi</label>
                    <textarea name="himbig_visi" class="form-control" rows="4">{{ old('himbig_visi', $himbigSettings['himbig_visi']->value ?? '') }}</textarea>
                    <span class="form-hint">Visi yang diusung oleh kepengurusan HIMBIG.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Misi Organisasi</label>
                    <textarea name="himbig_misi" class="form-control" rows="4">{{ old('himbig_misi', $himbigSettings['himbig_misi']->value ?? '') }}</textarea>
                    <span class="form-hint">Misi organisasi, gunakan nomor atau baris baru per butir.</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Logo HIMBIG</label>
                    @if(!empty($himbigSettings['himbig_logo']->value))
                        <div style="margin-bottom:10px;display:flex;align-items:center;gap:12px;">
                            <img src="{{ asset('storage/' . $himbigSettings['himbig_logo']->value) }}" alt="Logo HIMBIG" style="height:54px;max-width:140px;object-fit:contain;padding:4px;background:#fff;border-radius:8px;border:1px solid var(--border);">
                            <span class="form-hint">Logo saat ini. Pilih file baru jika ingin mengganti.</span>
                        </div>
                    @endif
                    <input type="file" name="himbig_logo" class="form-control" accept="image/*">
                    <span class="form-hint">Format: PNG, JPG, WEBP, SVG. Maks 2MB.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Pengaturan Bagan & Tampilan</label>
                    <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px;">
                        <label style="display:flex;align-items:center;gap:10px;font-size:13.5px;color:var(--text);cursor:pointer;margin:0;">
                            <input type="checkbox" name="himbig_visible" id="himbig_visible" value="1"
                                {{ old('himbig_visible', $himbigSettings['himbig_visible']->value ?? '1') === '1' ? 'checked' : '' }}
                                style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                            <span>Tampilkan halaman HIMBIG pada website publik</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;font-size:13.5px;color:var(--text);cursor:pointer;margin:0;">
                            <input type="checkbox" name="himbig_show_wakil_ketua" id="himbig_show_wakil_ketua" value="1"
                                {{ old('himbig_show_wakil_ketua', $himbigSettings['himbig_show_wakil_ketua']->value ?? '0') === '1' ? 'checked' : '' }}
                                style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                            <span>Tampilkan posisi Wakil Ketua pada bagan struktur kepengurusan</span>
                        </label>
                    </div>
                    <span class="form-hint">Jika posisi Wakil Ketua dinonaktifkan/kosong, bagan organisasi akan menyesuaikan secara otomatis tanpa merusak garis hierarki.</span>
                </div>
            </div>

            <div style="margin-top:24px;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" size="15" />
                    <span>Simpan Profil HIMBIG</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- TAB 2: SUSUNAN PENGURUS --}}
@if($activeTab === 'pengurus')
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h3>
                <x-icon name="users" size="18" style="color:var(--primary);" />
                <span>Susunan Pengurus HIMBIG</span>
            </h3>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            {{-- Filter Periode --}}
            <form method="GET" action="{{ route('admin.kemahasiswaan.index') }}" style="display:flex;align-items:center;gap:6px;">
                <input type="hidden" name="tab" value="pengurus">
                <select name="periode" class="form-control" style="padding:6px 10px;font-size:12.5px;" onchange="this.form.submit()">
                    @foreach($periodes as $p)
                        <option value="{{ $p }}" {{ $selectedPeriode === $p ? 'selected' : '' }}>
                            Periode {{ $p }}
                        </option>
                    @endforeach
                </select>
            </form>

            <button type="button" class="btn btn-primary btn-sm" onclick="openAddPengurusModal()">
                <x-icon name="plus" size="14" />
                <span>Tambah Pengurus</span>
            </button>
        </div>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">
            Kelola anggota pengurus HIMBIG untuk periode <strong>{{ $selectedPeriode }}</strong>. Ketika periode organisasi berganti, admin dapat memilih atau menambahkan periode baru tanpa mengubah kode website.
        </p>

        @if($pengurus->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:60px;">Foto</th>
                        <th>Nama Pengurus</th>
                        <th>Jabatan</th>
                        <th>Divisi</th>
                        <th>Periode</th>
                        <th style="text-align:center;width:70px;">Urutan</th>
                        <th style="text-align:center;width:90px;">Status</th>
                        <th style="text-align:right;width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengurus as $item)
                    <tr>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1.5px solid var(--border);">
                            @else
                                <div style="width:40px;height:40px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;">
                                    {{ strtoupper(substr($item->nama, 0, 2)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="color:var(--text);font-size:13.5px;">{{ $item->nama }}</strong>
                            @if($item->deskripsi)
                                <div class="text-muted" style="font-size:11.5px;">{{ Str::limit($item->deskripsi, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight:600;color:var(--primary);">{{ $item->jabatan }}</span>
                        </td>
                        <td>
                            {{ $item->divisi ?: '—' }}
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $item->periode }}</span>
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:12px;">
                            {{ $item->sort_order }}
                        </td>
                        <td style="text-align:center;">
                            @if($item->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;align-items:center;gap:6px;">
                                <button type="button" class="btn btn-sm" onclick='openEditPengurusModal(@json($item))' title="Edit Pengurus">
                                    <x-icon name="edit" size="13" />
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="openDeletePengurusModal({{ $item->id }}, '{{ addslashes($item->nama) }}')" title="Hapus Pengurus">
                                    <x-icon name="trash" size="13" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align:center;padding:40px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
            <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <x-icon name="users" size="24" />
            </div>
            <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Belum Ada Data Pengurus</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Tambahkan nama anggota dan jabatan pengurus HIMBIG untuk periode {{ $selectedPeriode }}.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddPengurusModal()">
                <x-icon name="plus" size="14" />
                <span>Tambah Pengurus Pertama</span>
            </button>
        </div>
        @endif
    </div>
</div>
@endif

{{-- TAB 3: PENGATURAN JABATAN --}}
@if($activeTab === 'jabatan')
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h3>
                <x-icon name="briefcase" size="18" style="color:var(--primary);" />
                <span>Pengaturan Jabatan HIMBIG</span>
            </h3>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAddJabatanModal()">
            <x-icon name="plus" size="14" />
            <span>Tambah Jabatan</span>
        </button>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">
            Kelola daftar jabatan yang tersedia pada form tambah/edit pengurus. Jabatan bertanda
            <strong>Struktural</strong> hanya boleh dipegang satu anggota per periode — sistem akan memindahkan pemegang lama secara otomatis.
        </p>
        @if($jabatans->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Jabatan</th>
                        <th style="text-align:center;width:110px;">Tipe</th>
                        <th style="text-align:center;width:100px;">Pemegang</th>
                        <th style="text-align:center;width:70px;">Urutan</th>
                        <th style="text-align:center;width:90px;">Status</th>
                        <th style="text-align:right;width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jabatans as $jab)
                    <tr>
                        <td>
                            <strong style="color:var(--text);font-size:13.5px;">{{ $jab->nama }}</strong>
                        </td>
                        <td style="text-align:center;">
                            @if($jab->is_struktural)
                                <span class="badge badge-warning">Struktural</span>
                            @else
                                <span class="badge badge-info">Umum</span>
                            @endif
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:13px;">
                            {{ $jab->pengurus_count }}
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:12px;">
                            {{ $jab->sort_order }}
                        </td>
                        <td style="text-align:center;">
                            @if($jab->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;align-items:center;gap:6px;">
                                <button type="button" class="btn btn-sm"
                                    onclick='openEditJabatanModal(@json($jab))' title="Edit Jabatan">
                                    <x-icon name="edit" size="13" />
                                </button>
                                @if($jab->pengurus_count === 0)
                                <button type="button" class="btn btn-sm btn-danger"
                                    onclick="openDeleteJabatanModal({{ $jab->id }}, '{{ addslashes($jab->nama) }}')"
                                    title="Hapus Jabatan">
                                    <x-icon name="trash" size="13" />
                                </button>
                                @else
                                <span style="font-size:11px;color:var(--muted);padding:0 4px;" title="Tidak bisa dihapus — masih ada pemegang jabatan">
                                    <x-icon name="lock" size="13" />
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align:center;padding:40px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
            <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Belum Ada Jabatan</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Tambahkan jabatan agar bisa dipilih pada form tambah/edit pengurus.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddJabatanModal()">
                <x-icon name="plus" size="14" />
                <span>Tambah Jabatan Pertama</span>
            </button>
        </div>
        @endif
    </div>
</div>
@endif

{{-- TAB 4: PENGATURAN DIVISI --}}
@if($activeTab === 'divisi')
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h3>
                <x-icon name="folder" size="18" style="color:var(--primary);" />
                <span>Pengaturan Divisi HIMBIG</span>
            </h3>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAddDivisiModal()">
            <x-icon name="plus" size="14" />
            <span>Tambah Divisi</span>
        </button>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">
            Kelola daftar divisi HIMBIG. Divisi yang aktif tersedia pada form tambah/edit pengurus sebagai pilihan dropdown.
            Divisi yang masih memiliki anggota tidak dapat langsung dihapus — pindahkan anggota terlebih dahulu.
        </p>
        @if($divisis->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Divisi</th>
                        <th>Deskripsi</th>
                        <th style="text-align:center;width:100px;">Anggota</th>
                        <th style="text-align:center;width:70px;">Urutan</th>
                        <th style="text-align:center;width:90px;">Status</th>
                        <th style="text-align:right;width:180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($divisis as $div)
                    <tr>
                        <td>
                            <strong style="color:var(--text);font-size:13.5px;">{{ $div->nama }}</strong>
                        </td>
                        <td>
                            <span style="font-size:12.5px;color:var(--muted);">{{ $div->deskripsi ?: '—' }}</span>
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:13px;">
                            {{ $div->pengurus_count }}
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:12px;">
                            {{ $div->sort_order }}
                        </td>
                        <td style="text-align:center;">
                            @if($div->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;align-items:center;gap:6px;">
                                <button type="button" class="btn btn-sm"
                                    onclick='openEditDivisiModal(@json($div))' title="Edit Divisi">
                                    <x-icon name="edit" size="13" />
                                </button>
                                @if($div->pengurus_count > 0)
                                <button type="button" class="btn btn-sm"
                                    onclick='openMoveDivisiModal(@json($div), {{ $div->pengurus_count }})' title="Pindahkan Anggota"
                                    style="background:var(--warning-bg,#fef3c7);color:#92400e;border-color:#fde68a;">
                                    <x-icon name="arrow-right" size="13" />
                                </button>
                                @else
                                <button type="button" class="btn btn-sm btn-danger"
                                    onclick="openDeleteDivisiModal({{ $div->id }}, '{{ addslashes($div->nama) }}')" title="Hapus Divisi">
                                    <x-icon name="trash" size="13" />
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align:center;padding:40px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
            <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Belum Ada Divisi</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Tambahkan divisi HIMBIG seperti Divisi PSDM, Humas, Kominfo, dan sebagainya.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddDivisiModal()">
                <x-icon name="plus" size="14" />
                <span>Tambah Divisi Pertama</span>
            </button>
        </div>
        @endif
    </div>
</div>
@endif

{{-- TAB 5: KEGIATAN MAHASISWA --}}
@if($activeTab === 'kegiatan')
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h3>
                <x-icon name="calendar" size="18" style="color:var(--primary);" />
                <span>Daftar Kegiatan Mahasiswa HIMBIG</span>
            </h3>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAddKegiatanModal()">
            <x-icon name="plus" size="14" />
            <span>Tambah Kegiatan Baru</span>
        </button>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">
            Kegiatan mahasiswa yang berstatus <strong>Publikasi (Published)</strong> akan langsung tampil pada halaman publik HIMBIG. Kegiatan draft tidak ditampilkan kepada pengunjung.
        </p>

        @if($kegiatan->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Foto</th>
                        <th>Judul Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th style="text-align:center;width:70px;">Urutan</th>
                        <th style="text-align:center;width:100px;">Status</th>
                        <th style="text-align:right;width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatan as $kg)
                    <tr>
                        <td>
                            @if($kg->foto_utama)
                                <img src="{{ asset('storage/' . $kg->foto_utama) }}" alt="{{ $kg->judul }}" style="width:52px;height:38px;border-radius:6px;object-fit:cover;border:1px solid var(--border);">
                            @else
                                <div style="width:52px;height:38px;border-radius:6px;background:#e2e8f0;display:flex;align-items:center;justify-content:center;color:var(--muted);">
                                    <x-icon name="image" size="18" />
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="color:var(--text);font-size:13.5px;">{{ $kg->judul }}</strong>
                            @if($kg->deskripsi)
                                <div class="text-muted" style="font-size:11.5px;">{{ Str::limit(strip_tags($kg->deskripsi), 70) }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-size:12.5px;color:var(--text);white-space:nowrap;">
                                {{ $kg->formatted_tanggal }}
                            </div>
                        </td>
                        <td>
                            <span style="font-size:12.5px;color:var(--muted);">{{ $kg->lokasi ?: '—' }}</span>
                        </td>
                        <td style="text-align:center;font-family:monospace;font-size:12px;">
                            {{ $kg->sort_order }}
                        </td>
                        <td style="text-align:center;">
                            @if($kg->status === 'published')
                                <span class="badge badge-success">Publikasi</span>
                            @else
                                <span class="badge badge-warning">Draft</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;align-items:center;gap:6px;">
                                <button type="button" class="btn btn-sm" onclick='openEditKegiatanModal(@json($kg))' title="Edit Kegiatan">
                                    <x-icon name="edit" size="13" />
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="openDeleteKegiatanModal({{ $kg->id }}, '{{ addslashes($kg->judul) }}')" title="Hapus Kegiatan">
                                    <x-icon name="trash" size="13" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;">
            {{ $kegiatan->links() }}
        </div>
        @else
        <div style="text-align:center;padding:40px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
            <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <x-icon name="calendar" size="24" />
            </div>
            <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Belum Ada Kegiatan Mahasiswa</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Tambahkan kegiatan mahasiswa seperti MUBES, Pelantikan, Workshop, Kunjungan Industri, atau HIMBIG Berbagi.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddKegiatanModal()">
                <x-icon name="plus" size="14" />
                <span>Tambah Kegiatan Pertama</span>
            </button>
        </div>
        @endif
    </div>
</div>
@endif

{{-- TAB 4: ALBUM FOTO KEGIATAN --}}
@if($activeTab === 'album')
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h3>
                <x-icon name="image" size="18" style="color:var(--primary);" />
                <span>Album Foto Dokumentasi Kegiatan</span>
            </h3>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAddAlbumModal()">
            <x-icon name="plus" size="14" />
            <span>Buat Album Baru</span>
        </button>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">
            Setiap album menampung kumpulan foto dokumentasi khusus per kegiatan. Klik tombol <strong>Kelola Foto</strong> pada kartu album untuk menambah atau menghapus foto.
        </p>

        @if($albums->count() > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
            @foreach($albums as $alb)
            <div class="card" style="display:flex;flex-direction:column;box-shadow:var(--neu-shadow-sm);border:1.5px solid {{ $selectedAlbum && $selectedAlbum->id === $alb->id ? 'var(--primary)' : 'var(--border)' }};">
                <div style="position:relative;height:160px;background:#0f172a;overflow:hidden;">
                    @if($alb->foto_sampul)
                        <img src="{{ asset('storage/' . $alb->foto_sampul) }}" alt="{{ $alb->judul }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;flex-direction:column;gap:6px;">
                            <x-icon name="image" size="32" />
                            <span style="font-size:11px;">Belum ada sampul</span>
                        </div>
                    @endif
                    <div style="position:absolute;top:10px;right:10px;display:flex;gap:6px;">
                        <span class="badge {{ $alb->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $alb->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="badge badge-info">
                            <x-icon name="camera" size="11" />
                            <span>{{ $alb->photos_count }} Foto</span>
                        </span>
                    </div>
                </div>

                <div style="padding:14px;flex:1;display:flex;flex-direction:column;">
                    <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.4;">
                        {{ $alb->judul }}
                    </h4>
                    @if($alb->tanggal_kegiatan)
                        <div style="font-size:12px;color:var(--muted);margin-bottom:8px;display:flex;align-items:center;gap:4px;">
                            <x-icon name="calendar" size="12" />
                            <span>{{ $alb->formatted_tanggal }}</span>
                        </div>
                    @endif
                    @if($alb->deskripsi)
                        <p style="font-size:12.5px;color:#475569;line-height:1.5;margin-bottom:12px;flex:1;">
                            {{ Str::limit($alb->deskripsi, 85) }}
                        </p>
                    @endif

                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:12px;border-top:1px solid var(--border);margin-top:auto;">
                        <a href="?tab=album&album_id={{ $alb->id }}#kelola-album" class="btn btn-sm btn-primary" style="flex:1;justify-content:center;">
                            <x-icon name="folder" size="13" />
                            <span>Kelola Foto ({{ $alb->photos_count }})</span>
                        </a>
                        <button type="button" class="btn btn-sm" onclick='openEditAlbumModal(@json($alb))' title="Edit Album">
                            <x-icon name="edit" size="13" />
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="openDeleteAlbumModal({{ $alb->id }}, '{{ addslashes($alb->judul) }}')" title="Hapus Album">
                            <x-icon name="trash" size="13" />
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:20px;">
            {{ $albums->links() }}
        </div>
        @else
        <div style="text-align:center;padding:40px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
            <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <x-icon name="image" size="24" />
            </div>
            <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Belum Ada Album Foto</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Buat album dokumentasi untuk kegiatan mahasiswa seperti HIMBIG Berbagi, Pelantikan, atau Seminar.</p>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddAlbumModal()">
                <x-icon name="plus" size="14" />
                <span>Buat Album Pertama</span>
            </button>
        </div>
        @endif
    </div>
</div>

{{-- DETAIL KELOLA FOTO ALBUM (Jika album dipilih) --}}
@if($selectedAlbum)
<div class="card" id="kelola-album" style="border:2px solid var(--primary);scroll-margin-top:80px;">
    <div class="card-header" style="background:#f0fdfa;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <div style="font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;">
                Mengelola Foto di Album:
            </div>
            <h3 style="color:var(--navy);font-size:18px;margin-top:2px;">
                {{ $selectedAlbum->judul }}
                <span class="badge badge-info" style="margin-left:8px;">{{ $selectedAlbum->photos->count() }} Foto</span>
            </h3>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('kemahasiswaan.himbig.album', $selectedAlbum->slug) }}" target="_blank" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                <x-icon name="eye" size="13" />
                <span>Pratinjau Publik</span>
            </a>
            <a href="?tab=album" class="btn btn-sm">Tutup</a>
        </div>
    </div>
    <div class="card-body">
        {{-- Form Multi-Upload Foto ke Album --}}
        <div style="background:#f8fafc;padding:18px;border-radius:10px;border:1.5px dashed var(--border);margin-bottom:24px;">
            <h4 style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                <x-icon name="upload" size="15" style="color:var(--primary);" />
                <span>Unggah Foto ke Album Ini</span>
            </h4>
            <p style="font-size:12.5px;color:var(--muted);margin-bottom:12px;">
                Anda dapat memilih beberapa foto sekaligus (JPG, PNG, WEBP, maks 5MB per foto).
            </p>
            <form method="POST" action="{{ route('admin.kemahasiswaan.album.photos.store', $selectedAlbum->id) }}" enctype="multipart/form-data" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                @csrf
                <input type="file" name="photos[]" multiple accept="image/*" class="form-control" style="flex:1;min-width:240px;" required>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="upload" size="14" />
                    <span>Mulai Unggah Foto</span>
                </button>
            </form>
        </div>

        {{-- Galeri Foto di Album --}}
        @if($selectedAlbum->photos->count() > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
            @foreach($selectedAlbum->photos as $ph)
            <div style="position:relative;border-radius:10px;overflow:hidden;background:#fff;border:1px solid var(--border);box-shadow:var(--neu-shadow-sm);group">
                <div style="height:140px;overflow:hidden;background:#0f172a;">
                    <img src="{{ asset('storage/' . $ph->foto) }}" alt="Foto Album" style="width:100%;height:100%;object-fit:cover;transition:transform 0.2s;" loading="lazy">
                </div>
                <div style="padding:8px 10px;display:flex;align-items:center;justify-content:space-between;background:#f8fafc;border-top:1px solid var(--border);">
                    <span style="font-size:11px;color:var(--muted);font-family:monospace;">#{{ $loop->iteration }}</span>
                    <form method="POST" action="{{ route('admin.kemahasiswaan.album.photos.destroy', $ph->id) }}" onsubmit="return confirm('Hapus foto ini dari album?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" style="padding:3px 7px;font-size:11px;" title="Hapus Foto">
                            <x-icon name="trash" size="12" />
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:32px 16px;color:var(--muted);font-size:13px;">
            Belum ada foto di album ini. Gunakan form upload di atas untuk menambahkan dokumentasi kegiatan.
        </div>
        @endif
    </div>
</div>
@endif
@endif

{{-- TAB 5: KONTAK KHUSUS HIMBIG --}}
@if($activeTab === 'kontak')
<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="phone" size="18" style="color:var(--primary);" />
            <span>Pengaturan Kontak Khusus Pengurus HIMBIG</span>
        </h3>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">
            Kontak HIMBIG dikelola secara <strong>mandiri dan terpisah</strong> dari kontak Program Studi. Informasi ini digunakan khusus pada bagian kontak halaman publik HIMBIG. Jika belum memiliki kontak tertentu, biarkan kosong.
        </p>

        <form method="POST" action="{{ route('admin.kemahasiswaan.kontak.update') }}">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp Pengurus HIMBIG</label>
                    <input type="text" name="contact_himbig_whatsapp" class="form-control"
                        value="{{ old('contact_himbig_whatsapp', $himbigSettings['contact_himbig_whatsapp']->value ?? '') }}"
                        placeholder="Contoh: 6281234567890 (format angka tanpa +)">
                    <span class="form-hint">Format nomor WhatsApp internasional tanpa spasi atau strip.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Resmi HIMBIG</label>
                    <input type="email" name="contact_himbig_email" class="form-control"
                        value="{{ old('contact_himbig_email', $himbigSettings['contact_himbig_email']->value ?? '') }}"
                        placeholder="Contoh: himbig@unidha.ac.id">
                    <span class="form-hint">Email aktif untuk surat-menyurat dan informasi mahasiswa.</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">URL Instagram HIMBIG</label>
                    <input type="url" name="contact_himbig_instagram" class="form-control"
                        value="{{ old('contact_himbig_instagram', $himbigSettings['contact_himbig_instagram']->value ?? '') }}"
                        placeholder="https://instagram.com/himbig_unidha">
                </div>

                <div class="form-group">
                    <label class="form-label">URL TikTok HIMBIG</label>
                    <input type="url" name="contact_himbig_tiktok" class="form-control"
                        value="{{ old('contact_himbig_tiktok', $himbigSettings['contact_himbig_tiktok']->value ?? '') }}"
                        placeholder="https://tiktok.com/@himbig_unidha">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">URL YouTube HIMBIG</label>
                    <input type="url" name="contact_himbig_youtube" class="form-control"
                        value="{{ old('contact_himbig_youtube', $himbigSettings['contact_himbig_youtube']->value ?? '') }}"
                        placeholder="https://youtube.com/@himbig_unidha">
                </div>

                <div class="form-group">
                    <label class="form-label">Label Tombol Kontak WhatsApp</label>
                    <input type="text" name="contact_himbig_btn_label" class="form-control"
                        value="{{ old('contact_himbig_btn_label', $himbigSettings['contact_himbig_btn_label']->value ?? 'Hubungi HIMBIG') }}"
                        placeholder="Contoh: Hubungi HIMBIG">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Pesan Awal WhatsApp (Greeting Message)</label>
                <textarea name="contact_himbig_wa_message" class="form-control" rows="2">{{ old('contact_himbig_wa_message', $himbigSettings['contact_himbig_wa_message']->value ?? 'Halo HIMBIG UNIDHA, saya ingin bertanya tentang kegiatan kemahasiswaan.') }}</textarea>
                <span class="form-hint">Pesan yang otomatis terisi saat pengunjung mengklik tombol WhatsApp HIMBIG.</span>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat / Sekretariat HIMBIG</label>
                <textarea name="contact_himbig_address" class="form-control" rows="2" placeholder="Contoh: Gedung PKM Lantai 2, Kampus UNIDHA Padang">{{ old('contact_himbig_address', $himbigSettings['contact_himbig_address']->value ?? '') }}</textarea>
                <span class="form-hint">Lokasi sekretariat atau tempat sekretariat pengurus himpunan.</span>
            </div>

            <div class="form-group" style="padding-top:8px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <input type="checkbox" name="contact_himbig_visible" id="contact_himbig_visible" value="1"
                        {{ old('contact_himbig_visible', $himbigSettings['contact_himbig_visible']->value ?? '1') === '1' ? 'checked' : '' }}
                        style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                    <label for="contact_himbig_visible" style="font-size:13.5px;color:var(--text);cursor:pointer;margin:0;">
                        Tampilkan Bagian Kontak pada Halaman HIMBIG
                    </label>
                </div>
                <span class="form-hint">Nonaktifkan apabila kontak pengurus belum siap dipublikasikan ke umum.</span>
            </div>

            <div style="margin-top:24px;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" size="15" />
                    <span>Simpan Kontak HIMBIG</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ==================== MODALS ==================== --}}

{{-- MODAL TAMBAH PENGURUS --}}
<div id="modalAddPengurus" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Tambah Pengurus HIMBIG</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalAddPengurus')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kemahasiswaan.pengurus.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Farhan Alamsyah">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 2301234567">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jabatan <span class="required">*</span></label>
                        <select name="jabatan_id" class="form-control" required>
                            <option value="">— Pilih Jabatan —</option>
                            @foreach($jabatans->where('is_active', true) as $jab)
                                <option value="{{ $jab->id }}">
                                    {{ $jab->nama }}{{ $jab->is_struktural ? ' ★' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">★ = Jabatan struktural (hanya satu pemegang per periode).</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Divisi / Bidang</label>
                        <select name="divisi_id" class="form-control">
                            <option value="">— Tidak Ada Divisi —</option>
                            @foreach($divisis->where('is_active', true) as $div)
                                <option value="{{ $div->id }}">{{ $div->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Periode Kepengurusan <span class="required">*</span></label>
                    <input type="text" name="periode" class="form-control" value="{{ $selectedPeriode }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Pengurus</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <span class="form-hint">Format foto formal atau almamater (JPG, PNG, WEBP, maks 2MB).</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi / Peran Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="2" placeholder="Catatan tugas atau bidang kerja..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                        <span class="form-hint">Nomor kecil tampil lebih dulu (0, 1, 2...).</span>
                    </div>
                    <div class="form-group" style="padding-top:28px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--primary);width:16px;height:16px;">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalAddPengurus')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengurus</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT PENGURUS --}}
<div id="modalEditPengurus" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Edit Data Pengurus HIMBIG</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalEditPengurus')">&times;</button>
        </div>
        <form id="formEditPengurus" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" id="edit_pengurus_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" id="edit_pengurus_nim" class="form-control" placeholder="Opsional">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jabatan <span class="required">*</span></label>
                        <select name="jabatan_id" id="edit_pengurus_jabatan_id" class="form-control" required>
                            <option value="">— Pilih Jabatan —</option>
                            @foreach($jabatans->where('is_active', true) as $jab)
                                <option value="{{ $jab->id }}">
                                    {{ $jab->nama }}{{ $jab->is_struktural ? ' ★' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">★ = Struktural (satu pemegang per periode, transfer otomatis).</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Divisi / Bidang</label>
                        <select name="divisi_id" id="edit_pengurus_divisi_id" class="form-control">
                            <option value="">— Tidak Ada Divisi —</option>
                            @foreach($divisis->where('is_active', true) as $div)
                                <option value="{{ $div->id }}">{{ $div->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Periode Kepengurusan <span class="required">*</span></label>
                    <input type="text" name="periode" id="edit_pengurus_periode" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Pengurus</label>
                    <div id="edit_pengurus_foto_preview" style="margin-bottom:8px;"></div>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <span class="form-hint">Pilih file baru jika ingin mengganti foto saat ini.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi / Peran Singkat</label>
                    <textarea name="deskripsi" id="edit_pengurus_deskripsi" class="form-control" rows="2"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="edit_pengurus_sort_order" class="form-control">
                    </div>
                    <div class="form-group" style="padding-top:28px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" id="edit_pengurus_is_active" value="1" style="accent-color:var(--primary);width:16px;height:16px;">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalEditPengurus')">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS PENGURUS --}}
<div id="modalDeletePengurus" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:440px;">
        <div class="himbig-modal-header">
            <h4>Konfirmasi Hapus Pengurus</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalDeletePengurus')">&times;</button>
        </div>
        <form id="formDeletePengurus" method="POST">
            @csrf
            @method('DELETE')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <p style="font-size:13.5px;color:var(--text);line-height:1.6;">
                    Apakah Anda yakin ingin menghapus pengurus <strong id="delete_pengurus_nama" style="color:var(--navy);"></strong>?
                </p>
                <p style="font-size:12px;color:var(--muted);margin-top:6px;">
                    Tindakan ini akan menghapus data beserta file foto pengurus terkait secara permanen.
                </p>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalDeletePengurus')">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Pengurus</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH KEGIATAN --}}
<div id="modalAddKegiatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Tambah Kegiatan Mahasiswa HIMBIG</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalAddKegiatan')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kemahasiswaan.kegiatan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-group">
                    <label class="form-label">Judul Kegiatan <span class="required">*</span></label>
                    <input type="text" name="judul" class="form-control" required placeholder="Contoh: Musyawarah Besar (MUBES) HIMBIG IV">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Aula Gedung Utama Kampus UNIDHA">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Lengkap Kegiatan</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan tujuan, peserta, dan ringkasan jalannya kegiatan..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Utama Kegiatan</label>
                    <input type="file" name="foto_utama" class="form-control" accept="image/*">
                    <span class="form-hint">Format: JPG, PNG, WEBP. Maks 3MB.</span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status Publikasi <span class="required">*</span></label>
                        <select name="status" class="form-control">
                            <option value="published">Publikasikan (Tampil di Website)</option>
                            <option value="draft">Draft (Simpan Sementara)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalAddKegiatan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kegiatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT KEGIATAN --}}
<div id="modalEditKegiatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Edit Kegiatan Mahasiswa</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalEditKegiatan')">&times;</button>
        </div>
        <form id="formEditKegiatan" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-group">
                    <label class="form-label">Judul Kegiatan <span class="required">*</span></label>
                    <input type="text" name="judul" id="edit_kegiatan_judul" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" id="edit_kegiatan_tanggal" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" id="edit_kegiatan_lokasi" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Lengkap Kegiatan</label>
                    <textarea name="deskripsi" id="edit_kegiatan_deskripsi" class="form-control" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Utama Kegiatan</label>
                    <div id="edit_kegiatan_foto_preview" style="margin-bottom:8px;"></div>
                    <input type="file" name="foto_utama" class="form-control" accept="image/*">
                    <span class="form-hint">Pilih file baru jika ingin mengganti foto kegiatan.</span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status Publikasi <span class="required">*</span></label>
                        <select name="status" id="edit_kegiatan_status" class="form-control">
                            <option value="published">Publikasikan (Tampil di Website)</option>
                            <option value="draft">Draft (Simpan Sementara)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="edit_kegiatan_sort_order" class="form-control">
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalEditKegiatan')">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Kegiatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS KEGIATAN --}}
<div id="modalDeleteKegiatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:440px;">
        <div class="himbig-modal-header">
            <h4>Konfirmasi Hapus Kegiatan</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalDeleteKegiatan')">&times;</button>
        </div>
        <form id="formDeleteKegiatan" method="POST">
            @csrf
            @method('DELETE')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <p style="font-size:13.5px;color:var(--text);line-height:1.6;">
                    Apakah Anda yakin ingin menghapus kegiatan <strong id="delete_kegiatan_judul" style="color:var(--navy);"></strong>?
                </p>
                <p style="font-size:12px;color:var(--muted);margin-top:6px;">
                    Kegiatan ini tidak lagi ditampilkan pada website publik.
                </p>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalDeleteKegiatan')">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Kegiatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH ALBUM --}}
<div id="modalAddAlbum" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Buat Album Foto Baru</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalAddAlbum')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kemahasiswaan.album.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-group">
                    <label class="form-label">Nama Album <span class="required">*</span></label>
                    <input type="text" name="judul" class="form-control" required placeholder="Contoh: HIMBIG Berbagi 2026 / Pelantikan Pengurus">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Album</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Ceritakan latar belakang kegiatan dalam album ini..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Sampul Album (Cover)</label>
                    <input type="file" name="foto_sampul" class="form-control" accept="image/*">
                    <span class="form-hint">Foto utama yang tampil di kartu album (JPG, PNG, WEBP, maks 3MB).</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Unggah Foto-foto Awal Sekaligus (Opsional)</label>
                    <input type="file" name="photos[]" multiple class="form-control" accept="image/*">
                    <span class="form-hint">Pilih beberapa file foto dokumentasi untuk langsung dimasukkan ke album.</span>
                </div>

                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--primary);width:16px;height:16px;">
                        <span>Publikasikan Album (Tampil di Website)</span>
                    </label>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalAddAlbum')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Album</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT ALBUM --}}
<div id="modalEditAlbum" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content">
        <div class="himbig-modal-header">
            <h4>Edit Informasi Album Foto</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalEditAlbum')">&times;</button>
        </div>
        <form id="formEditAlbum" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <div class="form-group">
                    <label class="form-label">Nama Album <span class="required">*</span></label>
                    <input type="text" name="judul" id="edit_album_judul" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" id="edit_album_tanggal" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="edit_album_sort_order" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Album</label>
                    <textarea name="deskripsi" id="edit_album_deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Sampul Album</label>
                    <div id="edit_album_sampul_preview" style="margin-bottom:8px;"></div>
                    <input type="file" name="foto_sampul" class="form-control" accept="image/*">
                    <span class="form-hint">Pilih file baru jika ingin mengganti sampul saat ini.</span>
                </div>

                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" id="edit_album_is_active" value="1" style="accent-color:var(--primary);width:16px;height:16px;">
                        <span>Publikasikan Album (Tampil di Website)</span>
                    </label>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalEditAlbum')">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Album</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS ALBUM --}}
<div id="modalDeleteAlbum" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:440px;">
        <div class="himbig-modal-header">
            <h4>Konfirmasi Hapus Album</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalDeleteAlbum')">&times;</button>
        </div>
        <form id="formDeleteAlbum" method="POST">
            @csrf
            @method('DELETE')
            <div class="himbig-modal-body" style="max-height:70vh; overflow-y:auto;">
                <p style="font-size:13.5px;color:var(--text);line-height:1.6;">
                    Apakah Anda yakin ingin menghapus album <strong id="delete_album_judul" style="color:var(--navy);"></strong>?
                </p>
                <p style="font-size:12px;color:var(--danger);margin-top:6px;">
                    Perhatian: Seluruh foto yang ada di dalam album ini juga akan dihapus secara permanen dari server.
                </p>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalDeleteAlbum')">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Album & Seluruh Foto</button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .himbig-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--muted);
        text-decoration: none;
        border-radius: 10px 10px 0 0;
        transition: all 0.2s;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        white-space: nowrap;
    }
    .himbig-tab-btn:hover {
        color: var(--primary);
        background: rgba(15, 118, 110, 0.05);
    }
    .himbig-tab-btn.active {
        color: var(--primary);
        font-weight: 700;
        border-bottom-color: var(--primary);
        background: #ffffff;
    }
    .himbig-tab-btn .tab-count {
        background: #e2e8f0;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .himbig-tab-btn.active .tab-count {
        background: var(--primary-light);
        color: var(--primary);
    }

    /* Modal Backdrop & Container */
    .himbig-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 16px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    .himbig-modal-content {
        background: #ffffff;
        border-radius: 14px;
        width: 100%;
        max-width: 600px;
        max-height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: modalFadeIn 0.2s ease;
        margin: auto;
        position: relative;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
    .himbig-modal-content form {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
        overflow: hidden;
    }
    .himbig-modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        background: #ffffff;
        z-index: 2;
    }
    .himbig-modal-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
    }
    .himbig-modal-close {
        background: none;
        border: none;
        font-size: 22px;
        line-height: 1;
        color: var(--muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 6px;
    }
    .himbig-modal-close:hover { color: var(--danger); }
    .himbig-modal-body {
        padding: 20px;
        overflow-y: auto;
        flex: 1 1 auto;
        min-height: 0;
        max-height: calc(100vh - 170px);
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
    }
    .himbig-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        background: #f8fafc;
        border-radius: 0 0 14px 14px;
        flex-shrink: 0;
        z-index: 2;
    }
</style>
@endpush

{{-- MODAL TAMBAH JABATAN --}}
<div id="modalAddJabatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:480px;">
        <div class="himbig-modal-header">
            <h4>Tambah Jabatan Baru</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalAddJabatan')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kemahasiswaan.jabatan.store') }}">
            @csrf
            <div class="himbig-modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Ketua Bidang Hukum">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" class="form-control" value="99">
                    </div>
                    <div class="form-group" style="padding-top:28px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_struktural" value="1"
                                style="accent-color:var(--primary);width:16px;height:16px;">
                            <span>Jabatan Struktural</span>
                        </label>
                        <span class="form-hint">Hanya satu pemegang per periode.</span>
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalAddJabatan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jabatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT JABATAN --}}
<div id="modalEditJabatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:480px;">
        <div class="himbig-modal-header">
            <h4>Edit Jabatan</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalEditJabatan')">&times;</button>
        </div>
        <form id="formEditJabatan" method="POST">
            @csrf
            @method('PUT')
            <div class="himbig-modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama" id="edit_jabatan_nama" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="edit_jabatan_sort_order" class="form-control">
                    </div>
                    <div class="form-group" style="padding-top:28px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_struktural" id="edit_jabatan_is_struktural" value="1"
                                style="accent-color:var(--primary);width:16px;height:16px;">
                            <span>Jabatan Struktural</span>
                        </label>
                    </div>
                </div>
                <div class="form-group" style="padding-top:4px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" id="edit_jabatan_is_active" value="1"
                            style="accent-color:var(--primary);width:16px;height:16px;">
                        <span>Status Aktif</span>
                    </label>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalEditJabatan')">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Jabatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS JABATAN --}}
<div id="modalDeleteJabatan" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:440px;">
        <div class="himbig-modal-header">
            <h4>Hapus Jabatan</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalDeleteJabatan')">&times;</button>
        </div>
        <form id="formDeleteJabatan" method="POST">
            @csrf
            @method('DELETE')
            <div class="himbig-modal-body">
                <p style="font-size:13.5px;color:var(--text);line-height:1.6;">
                    Apakah Anda yakin ingin menghapus jabatan <strong id="delete_jabatan_nama" style="color:var(--navy);"></strong>?
                </p>
                <p style="font-size:12px;color:var(--muted);margin-top:6px;">
                    Jabatan yang sudah dihapus tidak dapat dikembalikan.
                </p>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalDeleteJabatan')">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Jabatan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH DIVISI --}}
<div id="modalAddDivisi" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:480px;">
        <div class="himbig-modal-header">
            <h4>Tambah Divisi Baru</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalAddDivisi')">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kemahasiswaan.divisi.store') }}">
            @csrf
            <div class="himbig-modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Divisi <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Divisi Akademik">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" class="form-control" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampilan</label>
                    <input type="number" name="sort_order" class="form-control" value="99">
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalAddDivisi')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Divisi</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT DIVISI --}}
<div id="modalEditDivisi" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:480px;">
        <div class="himbig-modal-header">
            <h4>Edit Divisi</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalEditDivisi')">&times;</button>
        </div>
        <form id="formEditDivisi" method="POST">
            @csrf
            @method('PUT')
            <div class="himbig-modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Divisi <span class="required">*</span></label>
                    <input type="text" name="nama" id="edit_divisi_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" id="edit_divisi_deskripsi" class="form-control">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="edit_divisi_sort_order" class="form-control">
                    </div>
                    <div class="form-group" style="padding-top:28px;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" id="edit_divisi_is_active" value="1"
                                style="accent-color:var(--primary);width:16px;height:16px;">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalEditDivisi')">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Divisi</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS DIVISI --}}
<div id="modalDeleteDivisi" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:440px;">
        <div class="himbig-modal-header">
            <h4>Hapus Divisi</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalDeleteDivisi')">&times;</button>
        </div>
        <form id="formDeleteDivisi" method="POST">
            @csrf
            @method('DELETE')
            <div class="himbig-modal-body">
                <p style="font-size:13.5px;color:var(--text);line-height:1.6;">
                    Hapus divisi <strong id="delete_divisi_nama" style="color:var(--navy);"></strong>?
                </p>
                <p style="font-size:12px;color:var(--muted);margin-top:6px;">
                    Divisi yang dihapus tidak dapat dikembalikan.
                </p>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalDeleteDivisi')">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Divisi</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PINDAH ANGGOTA DIVISI --}}
<div id="modalMoveDivisi" class="himbig-modal-backdrop" style="display:none;">
    <div class="himbig-modal-content" style="max-width:480px;">
        <div class="himbig-modal-header">
            <h4>Pindahkan Anggota Divisi</h4>
            <button type="button" class="himbig-modal-close" onclick="closeModal('modalMoveDivisi')">&times;</button>
        </div>
        <form id="formMoveDivisi" method="POST">
            @csrf
            <div class="himbig-modal-body">
                <p style="font-size:13.5px;color:var(--text);margin-bottom:14px;" id="move_divisi_desc"></p>
                <div class="form-group">
                    <label class="form-label">Pindahkan ke Divisi <span class="required">*</span></label>
                    <select name="target_divisi_id" class="form-control" required>
                        <option value="">— Pilih Divisi Tujuan —</option>
                        @foreach($divisis as $div)
                            <option value="{{ $div->id }}">{{ $div->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="himbig-modal-footer">
                <button type="button" class="btn" onclick="closeModal('modalMoveDivisi')">Batal</button>
                <button type="submit" class="btn btn-primary">Pindahkan Anggota</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    // Modal Pengurus
    function openAddPengurusModal() {
        document.getElementById('modalAddPengurus').style.display = 'flex';
    }

    function openEditPengurusModal(data) {
        const form = document.getElementById('formEditPengurus');
        form.action = "{{ url('admin/kemahasiswaan/pengurus') }}/" + data.id;

        document.getElementById('edit_pengurus_nama').value = data.nama || '';
        document.getElementById('edit_pengurus_nim').value = data.nim || '';
        document.getElementById('edit_pengurus_periode').value = data.periode || '';
        document.getElementById('edit_pengurus_deskripsi').value = data.deskripsi || '';
        document.getElementById('edit_pengurus_sort_order').value = data.sort_order || 0;
        document.getElementById('edit_pengurus_is_active').checked = Boolean(data.is_active);

        // Set jabatan dropdown
        const jabatanSel = document.getElementById('edit_pengurus_jabatan_id');
        if (jabatanSel) jabatanSel.value = data.jabatan_id || '';

        // Set divisi dropdown
        const divisiSel = document.getElementById('edit_pengurus_divisi_id');
        if (divisiSel) divisiSel.value = data.divisi_id || '';

        const preview = document.getElementById('edit_pengurus_foto_preview');
        if (data.foto) {
            preview.innerHTML = '<img src="{{ asset("storage") }}/' + data.foto + '" style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:1px solid #ccc;">';
        } else {
            preview.innerHTML = '';
        }

        document.getElementById('modalEditPengurus').style.display = 'flex';
    }

    function openDeletePengurusModal(id, nama) {
        document.getElementById('formDeletePengurus').action = "{{ url('admin/kemahasiswaan/pengurus') }}/" + id;
        document.getElementById('delete_pengurus_nama').innerText = nama;
        document.getElementById('modalDeletePengurus').style.display = 'flex';
    }

    // Modal Jabatan
    function openAddJabatanModal() {
        document.getElementById('modalAddJabatan').style.display = 'flex';
    }

    function openEditJabatanModal(data) {
        const form = document.getElementById('formEditJabatan');
        form.action = "{{ url('admin/kemahasiswaan/jabatan') }}/" + data.id;
        document.getElementById('edit_jabatan_nama').value = data.nama || '';
        document.getElementById('edit_jabatan_sort_order').value = data.sort_order || 0;
        document.getElementById('edit_jabatan_is_struktural').checked = Boolean(data.is_struktural);
        document.getElementById('edit_jabatan_is_active').checked = Boolean(data.is_active);
        document.getElementById('modalEditJabatan').style.display = 'flex';
    }

    function openDeleteJabatanModal(id, nama) {
        document.getElementById('formDeleteJabatan').action = "{{ url('admin/kemahasiswaan/jabatan') }}/" + id;
        document.getElementById('delete_jabatan_nama').innerText = nama;
        document.getElementById('modalDeleteJabatan').style.display = 'flex';
    }

    // Modal Divisi
    function openAddDivisiModal() {
        document.getElementById('modalAddDivisi').style.display = 'flex';
    }

    function openEditDivisiModal(data) {
        const form = document.getElementById('formEditDivisi');
        form.action = "{{ url('admin/kemahasiswaan/divisi') }}/" + data.id;
        document.getElementById('edit_divisi_nama').value = data.nama || '';
        document.getElementById('edit_divisi_deskripsi').value = data.deskripsi || '';
        document.getElementById('edit_divisi_sort_order').value = data.sort_order || 0;
        document.getElementById('edit_divisi_is_active').checked = Boolean(data.is_active);
        document.getElementById('modalEditDivisi').style.display = 'flex';
    }

    function openDeleteDivisiModal(id, nama) {
        document.getElementById('formDeleteDivisi').action = "{{ url('admin/kemahasiswaan/divisi') }}/" + id;
        document.getElementById('delete_divisi_nama').innerText = nama;
        document.getElementById('modalDeleteDivisi').style.display = 'flex';
    }

    function openMoveDivisiModal(data, count) {
        const form = document.getElementById('formMoveDivisi');
        form.action = "{{ url('admin/kemahasiswaan/divisi') }}/" + data.id + "/pindahkan-anggota";
        document.getElementById('move_divisi_desc').innerHTML =
            'Pindahkan <strong>' + count + ' anggota</strong> dari divisi <strong>' + data.nama + '</strong> ke divisi lain:';
        // Remove the source divisi from options to avoid selecting same
        const sel = form.querySelector('select[name="target_divisi_id"]');
        Array.from(sel.options).forEach(opt => {
            opt.disabled = (opt.value == data.id);
            if (opt.value == data.id) opt.selected = false;
        });
        document.getElementById('modalMoveDivisi').style.display = 'flex';
    }

    // Modal Kegiatan
    function openAddKegiatanModal() {
        document.getElementById('modalAddKegiatan').style.display = 'flex';
    }

    function openEditKegiatanModal(data) {
        const form = document.getElementById('formEditKegiatan');
        form.action = "{{ url('admin/kemahasiswaan/kegiatan') }}/" + data.id;

        document.getElementById('edit_kegiatan_judul').value = data.judul || '';
        document.getElementById('edit_kegiatan_tanggal').value = data.tanggal ? data.tanggal.substring(0, 10) : '';
        document.getElementById('edit_kegiatan_lokasi').value = data.lokasi || '';
        document.getElementById('edit_kegiatan_deskripsi').value = data.deskripsi || '';
        document.getElementById('edit_kegiatan_status').value = data.status || 'published';
        document.getElementById('edit_kegiatan_sort_order').value = data.sort_order || 0;

        const preview = document.getElementById('edit_kegiatan_foto_preview');
        if (data.foto_utama) {
            preview.innerHTML = '<img src="{{ asset("storage") }}/' + data.foto_utama + '" style="height:50px;border-radius:6px;object-fit:cover;">';
        } else {
            preview.innerHTML = '';
        }

        document.getElementById('modalEditKegiatan').style.display = 'flex';
    }

    function openDeleteKegiatanModal(id, judul) {
        document.getElementById('formDeleteKegiatan').action = "{{ url('admin/kemahasiswaan/kegiatan') }}/" + id;
        document.getElementById('delete_kegiatan_judul').innerText = judul;
        document.getElementById('modalDeleteKegiatan').style.display = 'flex';
    }

    // Modal Album
    function openAddAlbumModal() {
        document.getElementById('modalAddAlbum').style.display = 'flex';
    }

    function openEditAlbumModal(data) {
        const form = document.getElementById('formEditAlbum');
        form.action = "{{ url('admin/kemahasiswaan/album') }}/" + data.id;

        document.getElementById('edit_album_judul').value = data.judul || '';
        document.getElementById('edit_album_tanggal').value = data.tanggal_kegiatan ? data.tanggal_kegiatan.substring(0, 10) : '';
        document.getElementById('edit_album_deskripsi').value = data.deskripsi || '';
        document.getElementById('edit_album_sort_order').value = data.sort_order || 0;
        document.getElementById('edit_album_is_active').checked = Boolean(data.is_active);

        const preview = document.getElementById('edit_album_sampul_preview');
        if (data.foto_sampul) {
            preview.innerHTML = '<img src="{{ asset("storage") }}/' + data.foto_sampul + '" style="height:60px;border-radius:6px;object-fit:cover;">';
        } else {
            preview.innerHTML = '';
        }

        document.getElementById('modalEditAlbum').style.display = 'flex';
    }

    function openDeleteAlbumModal(id, judul) {
        document.getElementById('formDeleteAlbum').action = "{{ url('admin/kemahasiswaan/album') }}/" + id;
        document.getElementById('delete_album_judul').innerText = judul;
        document.getElementById('modalDeleteAlbum').style.display = 'flex';
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.himbig-modal-backdrop').forEach(m => m.style.display = 'none');
        }
    });

    // Close modal on click outside content
    document.querySelectorAll('.himbig-modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection
