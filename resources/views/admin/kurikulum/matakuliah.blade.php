@extends('admin.layouts.app')

@section('title', 'Kelola Mata Kuliah — ' . $kurikulum->nama)

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <a href="{{ route('admin.kurikulum.index') }}">Kurikulum</a>
    <span class="sep">›</span>
    <span>{{ $kurikulum->nama }}</span>
    <span class="sep">›</span>
    <span>Mata Kuliah</span>
</div>

{{-- Header & Info --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px;font-weight:800;color:var(--text);letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;">
            <x-icon name="book-open" size="22" style="color:var(--primary);" />
            <span>Pengelolaan Mata Kuliah Berbasis Tabel</span>
        </h2>
        <p style="font-size:13px;color:var(--muted);margin-top:2px;">
            Kurikulum: <strong>{{ $kurikulum->nama }}</strong> (Tahun {{ $kurikulum->tahun_kurikulum }}) 
            @if($kurikulum->is_active)
                <span class="badge badge-success" style="margin-left:6px;font-size:10.5px;">Aktif di Website Publik</span>
            @endif
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('akademik.kurikulum') }}" target="_blank" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
            <x-icon name="arrow-right" size="13" />
            <span>Pratinjau Publik</span>
        </a>
        <button type="button" class="btn btn-primary" onclick="showNewRow()" id="btnTambahMk" style="display:inline-flex;align-items:center;gap:6px;">
            <x-icon name="plus" size="15" />
            <span>Tambah Mata Kuliah</span>
        </button>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:20px;">
        <x-icon name="check" size="18" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <div>
            <strong>Gagal menyimpan data mata kuliah:</strong>
            <ul style="margin:4px 0 0 16px;font-size:12.5px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Quick Statistics Summary Cards --}}
@php
    $totalMk = $kurikulum->mataKuliah->count();
    $totalSks = $kurikulum->total_sks;
    $mkWajib = $kurikulum->mataKuliah->where('jenis', 'wajib');
    $mkPilihan = $kurikulum->mataKuliah->where('jenis', 'pilihan');
@endphp

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-bottom:24px;">
    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;box-shadow:var(--neu-shadow-sm);">
        <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <x-icon name="book-open" size="20" />
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Total SKS Terdaftar</div>
            <div style="font-size:20px;font-weight:800;color:var(--navy);line-height:1.2;">
                <span id="rekapTotalSks">{{ $totalSks }}</span> <span style="font-size:13px;font-weight:600;color:var(--primary);">SKS</span>
            </div>
            <div style="font-size:11px;color:var(--muted);">Standar S1: 144 SKS</div>
        </div>
    </div>

    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;box-shadow:var(--neu-shadow-sm);">
        <div style="width:42px;height:42px;border-radius:10px;background:#e0f2fe;color:#0369a1;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <x-icon name="tag" size="20" />
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Total Mata Kuliah</div>
            <div style="font-size:20px;font-weight:800;color:var(--navy);line-height:1.2;">
                <span id="rekapTotalMk">{{ $totalMk }}</span> <span style="font-size:13px;font-weight:600;color:var(--muted);">MK</span>
            </div>
            <div style="font-size:11px;color:var(--muted);">Tersebar di Semester 1–8</div>
        </div>
    </div>

    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;box-shadow:var(--neu-shadow-sm);">
        <div style="width:42px;height:42px;border-radius:10px;background:#d1fae5;color:#065f46;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <x-icon name="check" size="20" />
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Mata Kuliah Wajib</div>
            <div style="font-size:18px;font-weight:800;color:var(--navy);line-height:1.2;">
                {{ $mkWajib->count() }} MK <span style="font-size:12px;font-weight:600;color:#059669;">({{ $mkWajib->sum('sks') }} SKS)</span>
            </div>
            <div style="font-size:11px;color:var(--muted);">Wajib Program Studi</div>
        </div>
    </div>

    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;box-shadow:var(--neu-shadow-sm);">
        <div style="width:42px;height:42px;border-radius:10px;background:#fef3c7;color:#92400e;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <x-icon name="award" size="20" />
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Mata Kuliah Pilihan</div>
            <div style="font-size:18px;font-weight:800;color:var(--navy);line-height:1.2;">
                {{ $mkPilihan->count() }} MK <span style="font-size:12px;font-weight:600;color:#b45309;">({{ $mkPilihan->sum('sks') }} SKS)</span>
            </div>
            <div style="font-size:11px;color:var(--muted);">Pilihan Konsentrasi</div>
        </div>
    </div>
</div>

{{-- Main Master Table Card --}}
<div class="card">
    {{-- Toolbar: Semester Filter & Instant Search --}}
    <div class="card-header" style="display:flex;flex-direction:column;gap:14px;background:#f8fafc;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            {{-- Semester Filter Tabs --}}
            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;" id="semesterFilterContainer">
                <button type="button" class="sem-filter-btn active" data-sem="all" onclick="filterBySemester('all', this)">
                    Semua Semester <span class="sem-count">({{ $totalMk }})</span>
                </button>
                @for($s = 1; $s <= 8; $s++)
                    @php $c = $kurikulum->mataKuliah->where('semester', $s)->count(); @endphp
                    <button type="button" class="sem-filter-btn" data-sem="{{ $s }}" onclick="filterBySemester({{ $s }}, this)">
                        Sem {{ $s }} <span class="sem-count">({{ $c }})</span>
                    </button>
                @endfor
            </div>

            {{-- Instant Search Box --}}
            <div style="position:relative;width:100%;max-width:280px;">
                <input type="text" id="tableSearchInput" placeholder="Cari kode atau nama MK..."
                    onkeyup="filterTableSearch()"
                    class="form-control"
                    style="padding:7px 12px 7px 34px;font-size:13px;border-radius:20px;">
                <div style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none;">
                    <x-icon name="search" size="14" />
                </div>
            </div>
        </div>
    </div>

    {{-- Spreadsheet Table Body --}}
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="data-table" id="mkSpreadsheetTable">
                <thead>
                    <tr>
                        <th style="width:75px;text-align:center;">Sem.</th>
                        <th style="width:110px;">Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th style="width:90px;text-align:center;">SKS</th>
                        <th style="width:110px;text-align:center;">Jenis</th>
                        <th>Silabus / Keterangan</th>
                        <th style="width:140px;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 1. BARIS TAMBAH MATA KULIAH BARU (INLINE NEW ROW) --}}
                    <tr id="newRowTr" style="display:none;background:#f0fdfa;border-bottom:2px solid var(--primary);">
                        <td colspan="7" style="padding:0;">
                            <form id="formStoreMk" method="POST" action="{{ route('admin.kurikulum.matakuliah.store', $kurikulum->id) }}" style="padding:14px 18px;">
                                @csrf
                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                                    <span style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:5px;">
                                        <x-icon name="plus" size="13" />
                                        <span>Tambah Baris Mata Kuliah Baru</span>
                                    </span>
                                    <span style="font-size:11px;color:var(--muted);">— Masukkan data lalu tekan Simpan.</span>
                                </div>

                                <div style="display:grid;grid-template-columns:85px 120px 1fr 90px 130px 1.2fr auto;gap:10px;align-items:center;" class="mk-inline-grid">
                                    {{-- Semester --}}
                                    <div>
                                        <select name="semester" id="new_semester" class="form-control" style="padding:8px 6px;font-size:12.5px;font-weight:700;" required>
                                            @for($i = 1; $i <= 8; $i++)
                                                <option value="{{ $i }}" {{ old('semester', 1) == $i ? 'selected' : '' }}>Sem {{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>

                                    {{-- Kode --}}
                                    <div>
                                        <input type="text" name="kode" id="new_kode" class="form-control"
                                            value="{{ old('kode') }}" placeholder="BD101" style="padding:8px 10px;font-size:12.5px;font-weight:700;text-transform:uppercase;">
                                    </div>

                                    {{-- Nama --}}
                                    <div>
                                        <input type="text" name="nama" id="new_nama" class="form-control"
                                            value="{{ old('nama') }}" placeholder="Nama mata kuliah..." style="padding:8px 12px;font-size:13px;font-weight:600;" required>
                                    </div>

                                    {{-- SKS --}}
                                    <div>
                                        <input type="number" name="sks" id="new_sks" class="form-control"
                                            value="{{ old('sks', 3) }}" min="1" max="24" style="padding:8px 8px;font-size:13px;font-weight:700;text-align:center;" required>
                                    </div>

                                    {{-- Jenis --}}
                                    <div>
                                        <select name="jenis" id="new_jenis" class="form-control" style="padding:8px 8px;font-size:12.5px;" required>
                                            <option value="wajib" {{ old('jenis') == 'wajib' ? 'selected' : '' }}>Wajib</option>
                                            <option value="pilihan" {{ old('jenis') == 'pilihan' ? 'selected' : '' }}>Pilihan</option>
                                        </select>
                                    </div>

                                    {{-- Deskripsi --}}
                                    <div>
                                        <input type="text" name="deskripsi" id="new_deskripsi" class="form-control"
                                            value="{{ old('deskripsi') }}" placeholder="Deskripsi materi / capaian..." style="padding:8px 12px;font-size:12.5px;">
                                    </div>

                                    {{-- Aksi --}}
                                    <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                                        <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 14px;display:inline-flex;align-items:center;gap:5px;">
                                            <x-icon name="check" size="13" />
                                            <span>Simpan</span>
                                        </button>
                                        <button type="button" class="btn btn-sm" onclick="hideNewRow()" style="padding:8px 10px;">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>

                    {{-- 2. BARIS-BARIS MATA KULIAH (EXISTING DATA) --}}
                    @forelse($mataKuliah as $mk)
                        {{-- Mode Tampilan (View Row) --}}
                        <tr id="row-view-{{ $mk->id }}" class="mk-data-row hover:bg-gray-50/80 transition-colors"
                            data-id="{{ $mk->id }}"
                            data-semester="{{ $mk->semester }}"
                            data-kode="{{ strtolower($mk->kode) }}"
                            data-nama="{{ strtolower($mk->nama) }}">
                            
                            {{-- Semester --}}
                            <td style="text-align:center;">
                                <span class="badge" style="background:var(--navy);color:#ffffff;font-size:11px;min-width:32px;justify-content:center;">
                                    S{{ $mk->semester }}
                                </span>
                            </td>

                            {{-- Kode MK --}}
                            <td>
                                <strong style="font-family:monospace;font-size:12.5px;color:var(--primary);letter-spacing:0.5px;">
                                    {{ $mk->kode ?: '—' }}
                                </strong>
                            </td>

                            {{-- Nama Mata Kuliah --}}
                            <td>
                                <span style="font-weight:700;color:var(--navy);font-size:13.5px;" class="mk-name-cell">
                                    {{ $mk->nama }}
                                </span>
                            </td>

                            {{-- SKS --}}
                            <td style="text-align:center;">
                                <span class="badge" style="background:var(--primary-light);color:var(--primary);font-size:11.5px;font-weight:800;">
                                    {{ $mk->sks }} SKS
                                </span>
                            </td>

                            {{-- Jenis --}}
                            <td style="text-align:center;">
                                @if(strtolower($mk->jenis) === 'wajib')
                                    <span class="badge badge-success" style="font-size:11px;">Wajib</span>
                                @else
                                    <span class="badge badge-warning" style="font-size:11px;">Pilihan</span>
                                @endif
                            </td>

                            {{-- Deskripsi --}}
                            <td style="font-size:12px;color:var(--muted);max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $mk->deskripsi }}">
                                {{ $mk->deskripsi ?: '—' }}
                            </td>

                            {{-- Aksi --}}
                            <td style="text-align:right;">
                                <div style="display:inline-flex;align-items:center;gap:6px;">
                                    <button type="button" class="btn btn-sm" onclick="startInlineEdit({{ $mk->id }})" title="Edit Baris Ini">
                                        <x-icon name="edit" size="13" />
                                        <span>Edit</span>
                                    </button>

                                    <form action="{{ route('admin.kurikulum.matakuliah.destroy', [$kurikulum->id, $mk->id]) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata kuliah {{ addslashes($mk->nama) }} ({{ $mk->kode }}) dari kurikulum ini?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Mata Kuliah">
                                            <x-icon name="trash" size="13" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Mode Edit Baris (Inline Edit Row) --}}
                        <tr id="row-edit-{{ $mk->id }}" class="mk-edit-row" style="display:none;background:#fefce8;border-top:2px solid #eab308;border-bottom:2px solid #eab308;">
                            <td colspan="7" style="padding:0;">
                                <form method="POST" action="{{ route('admin.kurikulum.matakuliah.update', [$kurikulum->id, $mk->id]) }}" style="padding:14px 18px;">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                        <span style="font-size:12px;font-weight:700;color:#854d0e;text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:6px;">
                                            <x-icon name="edit" size="13" />
                                            <span>Mengedit Baris: <strong>{{ $mk->nama }}</strong> (ID: {{ $mk->id }})</span>
                                        </span>
                                        <span style="font-size:11px;color:#a16207;">Ubah field yang diperlukan lalu simpan perubahannya.</span>
                                    </div>

                                    <div style="display:grid;grid-template-columns:85px 120px 1fr 90px 130px 1.2fr auto;gap:10px;align-items:center;" class="mk-inline-grid">
                                        {{-- Semester --}}
                                        <div>
                                            <select name="semester" class="form-control" style="padding:8px 6px;font-size:12.5px;font-weight:700;" required>
                                                @for($i = 1; $i <= 8; $i++)
                                                    <option value="{{ $i }}" {{ $mk->semester == $i ? 'selected' : '' }}>Sem {{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        {{-- Kode --}}
                                        <div>
                                            <input type="text" name="kode" value="{{ $mk->kode }}" class="form-control" placeholder="Kode MK" style="padding:8px 10px;font-size:12.5px;font-weight:700;text-transform:uppercase;">
                                        </div>

                                        {{-- Nama --}}
                                        <div>
                                            <input type="text" name="nama" value="{{ $mk->nama }}" class="form-control" placeholder="Nama mata kuliah..." style="padding:8px 12px;font-size:13px;font-weight:600;" required>
                                        </div>

                                        {{-- SKS --}}
                                        <div>
                                            <input type="number" name="sks" value="{{ $mk->sks }}" min="1" max="24" class="form-control" style="padding:8px 8px;font-size:13px;font-weight:700;text-align:center;" required>
                                        </div>

                                        {{-- Jenis --}}
                                        <div>
                                            <select name="jenis" class="form-control" style="padding:8px 8px;font-size:12.5px;" required>
                                                <option value="wajib" {{ strtolower($mk->jenis) === 'wajib' ? 'selected' : '' }}>Wajib</option>
                                                <option value="pilihan" {{ strtolower($mk->jenis) === 'pilihan' ? 'selected' : '' }}>Pilihan</option>
                                            </select>
                                        </div>

                                        {{-- Deskripsi --}}
                                        <div>
                                            <input type="text" name="deskripsi" value="{{ $mk->deskripsi }}" class="form-control" placeholder="Keterangan / silabus singkat..." style="padding:8px 12px;font-size:12.5px;">
                                        </div>

                                        {{-- Tombol Aksi Simpan & Batal --}}
                                        <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                                            <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 14px;display:inline-flex;align-items:center;gap:5px;">
                                                <x-icon name="check" size="13" />
                                                <span>Simpan Perubahan</span>
                                            </button>
                                            <button type="button" class="btn btn-sm" onclick="cancelInlineEdit({{ $mk->id }})" style="padding:8px 10px;">
                                                Batal
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRowTr">
                            <td colspan="7" style="text-align:center;padding:48px 16px;color:var(--muted);">
                                <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                    <x-icon name="book-open" size="24" />
                                </div>
                                <h4 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:4px;">Belum Ada Mata Kuliah</h4>
                                <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Klik tombol "Tambah Mata Kuliah" di atas untuk menambahkan mata kuliah perdana.</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="showNewRow()">
                                    <x-icon name="plus" size="14" />
                                    <span>Tambah Mata Kuliah Sekarang</span>
                                </button>
                            </td>
                        </tr>
                    @endforelse

                    {{-- No Search Match Row --}}
                    <tr id="noSearchMatchTr" style="display:none;">
                        <td colspan="7" style="text-align:center;padding:36px 16px;color:var(--muted);font-size:13px;">
                            Tidak ditemukan mata kuliah yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    .sem-filter-btn {
        background: #ffffff;
        border: 1px solid var(--border);
        color: var(--text);
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        box-shadow: var(--neu-shadow-sm);
    }
    .sem-filter-btn:hover {
        background: #f1f5f9;
        color: var(--primary);
    }
    .sem-filter-btn.active {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 2px 8px rgba(15, 118, 110, 0.35);
    }
    .sem-filter-btn .sem-count {
        font-size: 10.5px;
        opacity: 0.85;
    }
    .sem-filter-btn.active .sem-count {
        background: rgba(255,255,255,0.25);
        color: #fff;
        padding: 1px 6px;
        border-radius: 999px;
    }

    /* Mobile Responsive Grid for inline forms */
    @media (max-width: 900px) {
        .mk-inline-grid {
            grid-template-columns: 1fr 1fr !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    let currentSemesterFilter = 'all';

    // 1. Tampilkan Baris Input Tambah Mata Kuliah
    function showNewRow() {
        const tr = document.getElementById('newRowTr');
        tr.style.display = 'table-row';

        // Auto-select semester in new row based on active filter
        if (currentSemesterFilter !== 'all') {
            document.getElementById('new_semester').value = currentSemesterFilter;
        }

        // Focus on name input
        setTimeout(() => {
            document.getElementById('new_nama').focus();
        }, 50);

        tr.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // 2. Sembunyikan Baris Tambah Mata Kuliah
    function hideNewRow() {
        document.getElementById('newRowTr').style.display = 'none';
        document.getElementById('formStoreMk').reset();
    }

    // 3. Mulai Edit Baris (Inline Row Edit)
    function startInlineEdit(id) {
        // Tutup edit baris lain jika ada yang terbuka
        document.querySelectorAll('.mk-edit-row').forEach(row => {
            row.style.display = 'none';
        });
        document.querySelectorAll('.mk-data-row').forEach(row => {
            if (row.id !== 'row-view-' + id) {
                // Biarkan row lain tetap sesuai filter
            }
        });

        // Sembunyikan view row & tampilkan edit row
        const viewRow = document.getElementById('row-view-' + id);
        const editRow = document.getElementById('row-edit-' + id);

        if (viewRow && editRow) {
            viewRow.style.display = 'none';
            editRow.style.display = 'table-row';
            
            // Focus on input in that edit row
            const firstInput = editRow.querySelector('input[name="nama"]');
            if (firstInput) firstInput.focus();
        }
    }

    // 4. Batalkan Edit Baris (Kembali ke View Row tanpa simpan)
    function cancelInlineEdit(id) {
        const viewRow = document.getElementById('row-view-' + id);
        const editRow = document.getElementById('row-edit-' + id);

        if (viewRow && editRow) {
            editRow.style.display = 'none';
            
            // Check if matches active filter
            const sem = viewRow.getAttribute('data-semester');
            if (currentSemesterFilter === 'all' || currentSemesterFilter == sem) {
                viewRow.style.display = 'table-row';
            }
        }
    }

    // 5. Filter Tabel Berdasarkan Semester
    function filterBySemester(semester, btn) {
        currentSemesterFilter = semester;

        // Update button states
        document.querySelectorAll('.sem-filter-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        // Apply filter to all view rows
        const rows = document.querySelectorAll('.mk-data-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowSem = row.getAttribute('data-semester');
            const editRow = document.getElementById('row-edit-' + row.getAttribute('data-id'));

            // Tutup edit row saat filter berpindah
            if (editRow) editRow.style.display = 'none';

            if (semester === 'all' || rowSem == semester) {
                row.style.display = 'table-row';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Also check search filter
        filterTableSearch();
    }

    // 6. Pencarian Instan (Search Filter)
    function filterTableSearch() {
        const query = document.getElementById('tableSearchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.mk-data-row');
        let visibleMatches = 0;

        rows.forEach(row => {
            const rowSem = row.getAttribute('data-semester');
            const kode = row.getAttribute('data-kode') || '';
            const nama = row.getAttribute('data-nama') || '';

            const matchesSemester = (currentSemesterFilter === 'all' || rowSem == currentSemesterFilter);
            const matchesQuery = (!query || kode.includes(query) || nama.includes(query));

            if (matchesSemester && matchesQuery) {
                row.style.display = 'table-row';
                visibleMatches++;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan placeholder jika tidak ada hasil
        const noMatchTr = document.getElementById('noSearchMatchTr');
        if (noMatchTr) {
            noMatchTr.style.display = (visibleMatches === 0 && rows.length > 0) ? 'table-row' : 'none';
        }
    }

    // Tombol ESC membatalkan inline edit / baris baru
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideNewRow();
            document.querySelectorAll('.mk-edit-row').forEach(row => {
                const id = row.id.replace('row-edit-', '');
                cancelInlineEdit(id);
            });
        }
    });

    // Otomatis buka baris baru jika sebelumnya ada error validasi
    @if(isset($errors) && $errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            showNewRow();
        });
    @endif
</script>
@endpush
@endsection
