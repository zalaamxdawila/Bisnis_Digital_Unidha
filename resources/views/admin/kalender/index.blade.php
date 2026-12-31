@extends('admin.layouts.app')
@section('title', 'Kelola Kalender Akademik')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Akademik</span>
    <span class="sep">›</span>
    <span>Kalender Akademik</span>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px;font-weight:800;color:var(--text);letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;">
            <x-icon name="calendar" size="22" style="color:var(--primary);" />
            <span>Pengelolaan Dokumen Kalender Akademik</span>
        </h2>
        <p style="font-size:13px;color:var(--muted);margin-top:2px;">
            Kelola tahun akademik, keterangan jadwal, dan unggah berkas PDF resmi kalender akademik untuk dibaca langsung oleh mahasiswa dan publik.
        </p>
    </div>
    <a href="{{ route('akademik.kalender') }}" target="_blank" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
        <x-icon name="arrow-right" size="14" />
        <span>Lihat Tampilan Publik</span>
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:20px;">
        <x-icon name="check" size="18" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:6px 0 0 18px;font-size:12.5px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div style="display:grid;grid-template-columns:1.1fr 0.9fr;gap:24px;align-items:start;">
    <!-- Form Pengaturan & Upload PDF -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="pencil" size="18" style="color:var(--primary);" />
                <span>Form Dokumen Kalender Akademik</span>
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.kalender.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Tahun Akademik <span class="required">*</span></label>
                    <input type="text" name="kalender_akademik_tahun" class="form-control" value="{{ old('kalender_akademik_tahun', $tahun) }}" placeholder="Contoh: 2026/2027" required>
                    <span class="form-hint">Tahun akademik kalender yang berlaku untuk dokumen ini.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan / Pengantar Jadwal</label>
                    <textarea name="kalender_akademik_desc" class="form-control" rows="3" placeholder="Penjelasan umum terkait pelaksanaan kegiatan akademik...">{{ old('kalender_akademik_desc', $desc) }}</textarea>
                    <span class="form-hint">Teks ringkasan yang tampil di atas penampil dokumen PDF.</span>
                </div>

                <div class="form-group" style="padding-top:10px;border-top:1px solid var(--border);">
                    <label class="form-label">Berkas Dokumen PDF Kalender</label>
                    
                    @if($pdfExists)
                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px;margin-bottom:14px;">
                            <div style="display:flex;align-items:flex-start;gap:12px;">
                                <div style="width:36px;height:36px;border-radius:8px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <x-icon name="file" size="20" />
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <strong style="font-size:13.5px;color:#166534;display:block;word-break:break-all;">
                                        {{ $pdfName ?: basename($pdfPath) }}
                                    </strong>
                                    <div style="font-size:12px;color:#15803d;margin-top:2px;">
                                        Ukuran: {{ $pdfSize }} KB • Diperbarui: {{ $pdfModified }}
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;gap:8px;margin-top:12px;padding-top:10px;border-top:1px dashed #bbf7d0;flex-wrap:wrap;">
                                <a href="{{ asset('storage/' . $pdfPath) }}" target="_blank" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                                    <x-icon name="eye" size="13" />
                                    <span>Pratinjau di Tab Baru</span>
                                </a>
                                <a href="{{ asset('storage/' . $pdfPath) }}" download="{{ $pdfName ?: 'Kalender_Akademik_' . str_replace('/', '_', $tahun) . '.pdf' }}" class="btn btn-sm" style="display:inline-flex;align-items:center;gap:6px;">
                                    <x-icon name="download" size="13" />
                                    <span>Unduh PDF</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:12px;margin-bottom:14px;font-size:13px;color:#92400e;display:flex;align-items:center;gap:10px;">
                            <x-icon name="alert-circle" size="18" style="flex-shrink:0;" />
                            <span>Belum ada dokumen PDF kalender akademik yang diunggah. Silakan pilih file PDF di bawah.</span>
                        </div>
                    @endif

                    <input type="file" name="pdf_file" class="form-control" accept="application/pdf,.pdf">
                    <span class="form-hint">
                        Format wajib: <strong>.pdf</strong> (Maksimal 20 MB). @if($pdfExists) Pilih file baru untuk mengganti dokumen saat ini. @endif
                    </span>
                </div>

                <div style="margin-top:24px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;border-top:1px solid var(--border);padding-top:16px;">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" size="15" />
                        <span>Simpan Kalender Akademik</span>
                    </button>

                    @if($pdfExists)
                        <button type="submit" formaction="{{ route('admin.kalender.pdf.destroy') }}" formmethod="POST" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen PDF kalender akademik ini?')" class="btn btn-danger btn-sm">
                            @csrf
                            @method('DELETE')
                            <x-icon name="trash" size="13" />
                            <span>Hapus Dokumen PDF</span>
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Live Preview PDF di Panel Admin -->
    <div class="card">
        <div class="card-header">
            <h3>
                <x-icon name="eye" size="18" style="color:var(--primary);" />
                <span>Pratinjau Dokumen PDF</span>
            </h3>
        </div>
        <div class="card-body" style="padding:16px;">
            @if($pdfExists)
                <div style="border-radius:10px;overflow:hidden;border:1px solid var(--border);background:#f8fafc;">
                    <iframe src="{{ asset('storage/' . $pdfPath) }}#toolbar=0" style="width:100%;height:520px;border:none;display:block;"></iframe>
                </div>
                <div style="font-size:12px;color:var(--muted);margin-top:8px;text-align:center;">
                    *Pratinjau dokumen PDF Kalender Akademik Tahun {{ $tahun }}
                </div>
            @else
                <div style="text-align:center;padding:60px 16px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border);">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <x-icon name="file" size="24" />
                    </div>
                    <h4 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;">Dokumen PDF Belum Diunggah</h4>
                    <p style="font-size:13px;color:var(--muted);">Unggah file PDF melalui form di sebelah kiri untuk melihat isi dokumen kalender secara langsung di sini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

