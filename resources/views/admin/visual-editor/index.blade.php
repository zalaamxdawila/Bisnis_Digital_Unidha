@extends('admin.layouts.app')
@section('title', 'Editor Visual Live')

@section('content')
<style>
.visual-editor-container {
    display: flex;
    gap: 20px;
    height: calc(100vh - 150px);
    min-height: 600px;
}
.editor-sidebar {
    width: 380px;
    flex-shrink: 0;
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid var(--border);
    box-shadow: var(--neu-shadow-sm);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.editor-sidebar-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.editor-sidebar-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}
.editor-sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid var(--border);
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.preview-container {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--border);
}
.preview-toolbar {
    background: #ffffff;
    padding: 10px 16px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.preview-viewport-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow: auto;
    background: #cbd5e1;
}
.preview-iframe-wrapper {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    overflow: hidden;
    transition: width 0.3s ease;
    height: 100%;
}
.preview-iframe-wrapper.desktop {
    width: 100%;
}
.preview-iframe-wrapper.tablet {
    width: 768px;
}
.preview-iframe-wrapper.mobile {
    width: 375px;
}
.preview-iframe-wrapper iframe {
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}
@media (max-width: 992px) {
    .visual-editor-container {
        flex-direction: column;
        height: auto;
    }
    .editor-sidebar {
        width: 100%;
        max-height: 500px;
    }
    .preview-container {
        height: 600px;
    }
}
</style>

<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Editor Visual Live</span>
</div>

<div class="visual-editor-container">
    {{-- Panel Samping Pengeditan --}}
    <div class="editor-sidebar">
        <div class="editor-sidebar-header">
            <div style="display:flex;align-items:center;gap:8px;">
                <x-icon name="edit" size="18" style="color:var(--primary);" />
                <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin:0;">
                    Panel Sunting Langsung
                </h3>
            </div>
            <span class="badge" style="background:var(--primary-light);color:var(--primary);font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;">
                Live Sync
            </span>
        </div>

        <form id="visualEditorForm" class="editor-sidebar-body" onsubmit="event.preventDefault(); saveLiveSettings();">
            <div style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">
                    Pilih Halaman yang Disunting
                </label>
                <select class="form-control" onchange="window.location.href='?page=' + this.value" style="font-weight:600;">
                    @foreach($pages as $pKey => $pVal)
                        <option value="{{ $pKey }}" {{ $currentPage === $pKey ? 'selected' : '' }}>
                            {{ $pVal['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr style="border:none;border-top:1px solid #f1f5f9;margin:16px 0;">

            {{-- 1. BERANDA --}}
            @if($currentPage === 'home')
                <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="home" size="14" style="color:var(--primary);" />
                    <span>Hero Section Beranda</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Label Kecil Hero (Badge)</label>
                    <input type="text" name="settings[hero_badge]" class="form-control" value="{{ $settings['hero_badge'] ?? '🏆 Masa depan Bisnis ada di sini' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Utama Hero</label>
                    <input type="text" name="settings[hero_title]" class="form-control" value="{{ $settings['hero_title'] ?? 'Inovasi Digital Kunci Sukses Bisnis Tanpa Batas' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Deskripsi Hero</label>
                    <textarea name="settings[hero_description]" class="form-control" rows="3">{{ $settings['hero_description'] ?? 'Gabung di S1 Bisnis Digital untuk belajar cara mengubah ide kreatif menjadi startup yang berkelanjutan dan memenangkan kompetisi pasar global.' }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="font-size:12px;">Teks Tombol Hero</label>
                        <input type="text" name="settings[hero_cta_text]" class="form-control" value="{{ $settings['hero_cta_text'] ?? 'Yuk Explore' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size:12px;">Link Tombol Hero</label>
                        <input type="text" name="settings[hero_cta_url]" class="form-control" value="{{ $settings['hero_cta_url'] ?? '#pengalaman-belajar' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Gambar Hero 1 (File)</label>
                    @if(!empty($settings['hero_image']))
                        <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Gambar aktif: {{ $settings['hero_image'] }}</div>
                    @endif
                    <input type="file" name="settings_files[hero_image]" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Gambar Hero 2 (File)</label>
                    @if(!empty($settings['hero_image_2']))
                        <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Gambar aktif: {{ $settings['hero_image_2'] }}</div>
                    @endif
                    <input type="file" name="settings_files[hero_image_2]" class="form-control" accept="image/*">
                </div>

                <div style="font-size:13px;font-weight:700;color:var(--navy);margin:20px 0 12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="sparkles" size="14" style="color:var(--primary);" />
                    <span>Section Pengalaman Belajar</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Label Pengalaman Belajar</label>
                    <input type="text" name="settings[section_belajar_tag]" class="form-control" value="{{ $settings['section_belajar_tag'] ?? 'Mulai Langkah Baru' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Pengalaman Belajar</label>
                    <input type="text" name="settings[section_belajar_title]" class="form-control" value="{{ $settings['section_belajar_title'] ?? 'Nikmati Pengalaman Belajar Modern yang Siap Menjawab Tantangan Masa Depan' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Deskripsi Pengalaman Belajar</label>
                    <textarea name="settings[section_belajar_desc]" class="form-control" rows="3">{{ $settings['section_belajar_desc'] ?? 'Program Studi Bisnis Digital dirancang khusus bagi Anda yang ingin menguasai ekosistem e-commerce, analisis data bisnis, hingga pemasaran digital secara terintegrasi dan berstandar global.' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Keunggulan 1</label>
                    <input type="text" name="settings[belajar_item1_title]" class="form-control" value="{{ $settings['belajar_item1_title'] ?? 'Kurikulum Berbasis Industri' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Keunggulan 2</label>
                    <input type="text" name="settings[belajar_item2_title]" class="form-control" value="{{ $settings['belajar_item2_title'] ?? 'Proyek Bisnis Nyata' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Keunggulan 3</label>
                    <input type="text" name="settings[belajar_item3_title]" class="form-control" value="{{ $settings['belajar_item3_title'] ?? 'Dosen & Praktisi Ahli' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Keunggulan 4</label>
                    <input type="text" name="settings[belajar_item4_title]" class="form-control" value="{{ $settings['belajar_item4_title'] ?? 'Bimbingan Karir Mahasiswa' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Ikon Keunggulan (File)</label>
                    @if(!empty($settings['belajar_icon']))
                        <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Ikon aktif: {{ $settings['belajar_icon'] }}</div>
                    @endif
                    <input type="file" name="settings_files[belajar_icon]" class="form-control" accept="image/*">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="font-size:12px;">Teks Tombol Belajar</label>
                        <input type="text" name="settings[belajar_cta_text]" class="form-control" value="{{ $settings['belajar_cta_text'] ?? 'Pelajari Lebih Lanjut' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size:12px;">Link Tombol Belajar</label>
                        <input type="text" name="settings[belajar_cta_url]" class="form-control" value="{{ $settings['belajar_cta_url'] ?? '/profil' }}">
                    </div>
                </div>

            {{-- 2. TENTANG PROGRAM STUDI --}}
            @if($currentPage === 'profil')
                <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="building" size="14" style="color:var(--primary);" />
                    <span>Pengenalan Program Studi</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Bagian Pengenalan</label>
                    <input type="text" name="settings[profil_tentang_title]" id="input_profil_tentang_title" class="form-control" value="{{ $settings['profil_tentang_title'] ?? 'Mengenal Program Studi S1 Bisnis Digital Universitas Dharma Andalas' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Paragraf Pengenalan</label>
                    <textarea name="settings[profil_tentang]" id="input_profil_tentang" class="form-control" rows="4">{{ $settings['profil_tentang'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Gambar Pertama (File)</label>
                    @if(!empty($settings['profil_image_1']))
                        <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Gambar aktif: {{ $settings['profil_image_1'] }}</div>
                    @endif
                    <input type="file" name="settings_files[profil_image_1]" class="form-control" accept="image/*">
                </div>

                <div style="font-size:13px;font-weight:700;color:var(--navy);margin:20px 0 12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="trending-up" size="14" style="color:var(--primary);" />
                    <span>Belajar Bisnis di Era Digital</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Bagian</label>
                    <input type="text" name="settings[profil_belajar_title]" id="input_profil_belajar_title" class="form-control" value="{{ $settings['profil_belajar_title'] ?? 'Belajar Bisnis di Era Digital' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Paragraf Isi</label>
                    <textarea name="settings[profil_belajar_desc]" id="input_profil_belajar_desc" class="form-control" rows="4">{{ $settings['profil_belajar_desc'] ?? '' }}</textarea>
                </div>

                <div style="font-size:13px;font-weight:700;color:var(--navy);margin:20px 0 12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="sparkles" size="14" style="color:var(--primary);" />
                    <span>Mempersiapkan Generasi Digital</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Bagian</label>
                    <input type="text" name="settings[profil_generasi_title]" id="input_profil_generasi_title" class="form-control" value="{{ $settings['profil_generasi_title'] ?? 'Mempersiapkan Generasi Digital' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Paragraf Isi</label>
                    <textarea name="settings[profil_generasi_desc]" id="input_profil_generasi_desc" class="form-control" rows="4">{{ $settings['profil_generasi_desc'] ?? '' }}</textarea>
                </div>

                <div style="font-size:13px;font-weight:700;color:var(--navy);margin:20px 0 12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="briefcase" size="14" style="color:var(--primary);" />
                    <span>Profesi & Peluang Karier</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Bagian</label>
                    <input type="text" name="settings[profil_karir_title]" id="input_profil_karir_title" class="form-control" value="{{ $settings['profil_karir_title'] ?? 'Profesi dan Peluang Karier Lulusan' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Daftar Profesi (1 baris per profesi)</label>
                    <textarea name="settings[profil_lulusan]" id="input_profil_lulusan" class="form-control" rows="6">{{ $settings['profil_lulusan'] ?? '' }}</textarea>
                    <span class="form-hint" style="font-size:11px;">Nomor otomatis mengikuti urutan baris.</span>
                </div>

                <div style="font-size:13px;font-weight:700;color:var(--navy);margin:20px 0 12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="compass" size="14" style="color:var(--primary);" />
                    <span>Bagian Penutup & Ajakan</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Judul Penutup</label>
                    <input type="text" name="settings[profil_penutup_title]" id="input_profil_penutup_title" class="form-control" value="{{ $settings['profil_penutup_title'] ?? 'Saatnya Menjadi Bagian dari Dunia Bisnis Digital' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Paragraf Ajakan</label>
                    <textarea name="settings[profil_penutup_desc]" id="input_profil_penutup_desc" class="form-control" rows="3">{{ $settings['profil_penutup_desc'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Gambar Kedua (File)</label>
                    @if(!empty($settings['profil_image_2']))
                        <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Gambar aktif: {{ $settings['profil_image_2'] }}</div>
                    @endif
                    <input type="file" name="settings_files[profil_image_2]" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Kutipan Penutup</label>
                    <textarea name="settings[profil_quote]" id="input_profil_quote" class="form-control" rows="2">{{ $settings['profil_quote'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Tagline Penutup</label>
                    <input type="text" name="settings[profil_tagline]" id="input_profil_tagline" class="form-control" value="{{ $settings['profil_tagline'] ?? 'S1 Bisnis Digital — Belajar Bisnis, Kuasai Teknologi, Ciptakan Inovasi.' }}">
                </div>
            @endif

            {{-- 2. VISI MISI --}}
            @if($currentPage === 'visi-misi')
                <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="target" size="14" style="color:var(--primary);" />
                    <span>Visi, Misi & Tujuan Prodi</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Visi Program Studi</label>
                    <textarea name="settings[prodi_visi]" class="form-control" rows="3">{{ $settings['prodi_visi'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Misi Program Studi (1 per baris)</label>
                    <textarea name="settings[prodi_misi]" class="form-control" rows="5">{{ $settings['prodi_misi'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Tujuan Program Studi (1 per baris)</label>
                    <textarea name="settings[prodi_tujuan]" class="form-control" rows="5">{{ $settings['prodi_tujuan'] ?? '' }}</textarea>
                </div>
            @endif

            {{-- 3. STRUKTUR PRODI --}}
            @if($currentPage === 'struktur')
                <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="users" size="14" style="color:var(--primary);" />
                    <span>Pengaturan Bagan Struktur Prodi</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Nama Fakultas</label>
                    <input type="text" name="settings[fakultas_name]" class="form-control" value="{{ $settings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Nama Universitas</label>
                    <input type="text" name="settings[universitas_name]" class="form-control" value="{{ $settings['universitas_name'] ?? 'Universitas Dharma Andalas' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Tampilkan Posisi Wakil Ketua Prodi</label>
                    <select name="settings[prodi_show_wakil_ketua]" class="form-control">
                        <option value="1" {{ ($settings['prodi_show_wakil_ketua'] ?? '0') === '1' ? 'selected' : '' }}>Aktif (Ditampilkan jika ada)</option>
                        <option value="0" {{ ($settings['prodi_show_wakil_ketua'] ?? '0') === '0' ? 'selected' : '' }}>Nonaktif (Sembunyikan kotak)</option>
                    </select>
                </div>
            @endif

            {{-- 4. HIMBIG --}}
            @if($currentPage === 'himbig')
                <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <x-icon name="users" size="14" style="color:var(--primary);" />
                    <span>Profil & Identitas HIMBIG</span>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Nama Resmi Organisasi</label>
                    <input type="text" name="settings[himbig_org_name]" class="form-control" value="{{ $settings['himbig_org_name'] ?? 'HIMBIG — Himpunan Mahasiswa Bisnis Digital' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Periode Kepengurusan</label>
                    <input type="text" name="settings[himbig_periode]" class="form-control" value="{{ $settings['himbig_periode'] ?? '2026/2027' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Deskripsi Singkat</label>
                    <textarea name="settings[himbig_description]" class="form-control" rows="3">{{ $settings['himbig_description'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Visi HIMBIG</label>
                    <textarea name="settings[himbig_visi]" class="form-control" rows="3">{{ $settings['himbig_visi'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Misi HIMBIG (1 per baris)</label>
                    <textarea name="settings[himbig_misi]" class="form-control" rows="4">{{ $settings['himbig_misi'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Tampilkan Posisi Wakil Ketua HIMBIG</label>
                    <select name="settings[himbig_show_wakil_ketua]" class="form-control">
                        <option value="1" {{ ($settings['himbig_show_wakil_ketua'] ?? '0') === '1' ? 'selected' : '' }}>Aktif (Tampilkan)</option>
                        <option value="0" {{ ($settings['himbig_show_wakil_ketua'] ?? '0') === '0' ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                    </select>
                </div>
            @endif
        </form>

        <div class="editor-sidebar-footer">
            <button type="button" class="btn btn-primary" id="btnSaveLive" onclick="saveLiveSettings()">
                <x-icon name="check" size="14" />
                <span>Simpan & Terapkan</span>
            </button>
        </div>
    </div>

    {{-- Panel Pratinjau Iframe Live --}}
    <div class="preview-container">
        <div class="preview-toolbar">
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:12px;font-weight:700;color:#64748b;">Pratinjau:</span>
                <span style="font-size:13px;font-weight:700;color:var(--navy);">
                    {{ $pages[$currentPage]['name'] }}
                </span>
                <a href="{{ $pages[$currentPage]['url'] }}" target="_blank" class="btn btn-sm" style="padding:2px 8px;font-size:11.5px;" title="Buka di tab baru">
                    <x-icon name="external-link" size="12" />
                    <span>Tab Baru</span>
                </a>
            </div>

            {{-- Device Switcher --}}
            <div style="display:flex;align-items:center;gap:6px;">
                <button type="button" class="btn btn-sm btn-device active" onclick="setDevice('desktop', this)" title="Tampilan Desktop">
                    <x-icon name="monitor" size="13" />
                    <span>Desktop</span>
                </button>
                <button type="button" class="btn btn-sm btn-device" onclick="setDevice('tablet', this)" title="Tampilan Tablet">
                    <x-icon name="tablet" size="13" />
                    <span>Tablet</span>
                </button>
                <button type="button" class="btn btn-sm btn-device" onclick="setDevice('mobile', this)" title="Tampilan Ponsel">
                    <x-icon name="smartphone" size="13" />
                    <span>Mobile</span>
                </button>
                <button type="button" class="btn btn-sm" onclick="reloadPreview()" title="Segarkan Pratinjau">
                    <x-icon name="refresh-cw" size="13" />
                </button>
            </div>
        </div>

        <div class="preview-viewport-wrap">
            <div class="preview-iframe-wrapper desktop" id="previewWrapper">
                <iframe id="previewIframe" src="{{ $pages[$currentPage]['url'] }}"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
function setDevice(device, btn) {
    document.querySelectorAll('.btn-device').forEach(b => b.classList.remove('active', 'btn-primary'));
    btn.classList.add('active', 'btn-primary');

    const wrapper = document.getElementById('previewWrapper');
    wrapper.className = 'preview-iframe-wrapper ' + device;
}

function reloadPreview() {
    const iframe = document.getElementById('previewIframe');
    iframe.src = iframe.src.split('?')[0] + '?t=' + new Date().getTime();
}

// Integrasi Iframe Interactive Click & Live Preview
const iframe = document.getElementById('previewIframe');
iframe.addEventListener('load', function() {
    try {
        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
        if (!iframeDoc) return;

        const editableElements = iframeDoc.querySelectorAll('[data-cms-key]');
        editableElements.forEach(el => {
            el.style.cursor = 'pointer';
            el.title = 'Klik untuk menyunting bagian ini di panel samping';
            el.addEventListener('mouseenter', () => {
                el.style.outline = '2px dashed #1b365d';
                el.style.outlineOffset = '3px';
            });
            el.addEventListener('mouseleave', () => {
                if (el.dataset.activeEdit !== 'true') {
                    el.style.outline = 'none';
                }
            });
            el.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                editableElements.forEach(other => {
                    other.dataset.activeEdit = 'false';
                    other.style.outline = 'none';
                });
                el.dataset.activeEdit = 'true';
                el.style.outline = '2px solid #1b365d';
                el.style.outlineOffset = '3px';

                const key = el.getAttribute('data-cms-key');
                const targetInput = document.getElementById('input_' + key) || document.querySelector('[name="settings[' + key + ']"]');
                if (targetInput) {
                    targetInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetInput.focus();
                    targetInput.style.borderColor = '#1b365d';
                    targetInput.style.boxShadow = '0 0 0 3px rgba(27, 54, 93, 0.2)';
                    setTimeout(() => {
                        targetInput.style.borderColor = '';
                        targetInput.style.boxShadow = '';
                    }, 2500);
                }
            });
        });
    } catch (e) {
        // Fallback for security / cross-origin if applicable
    }
});

// Live typing update preview
document.querySelectorAll('#visualEditorForm input, #visualEditorForm textarea').forEach(input => {
    input.addEventListener('input', function() {
        const nameMatch = this.name.match(/settings\[(.*?)\]/);
        if (!nameMatch) return;
        const key = nameMatch[1];
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            if (!iframeDoc) return;
            const targetEl = iframeDoc.querySelector('[data-cms-key="' + key + '"]');
            if (targetEl) {
                if (key === 'profil_lulusan') {
                    const lines = this.value.split('\n').map(l => l.trim()).filter(l => l.length > 0);
                    let html = '';
                    lines.forEach((line, idx) => {
                        const clean = line.replace(/^\d+[\.\)\-]\s*/, '');
                        html += `<div class="profesi-card" style="display:flex;align-items:center;gap:14px;padding:14px 18px;background:#ffffff;border:1px solid var(--border-soft);border-radius:10px;box-shadow:var(--neu-flat);">
                            <div style="width:34px;height:34px;border-radius:8px;background:var(--primary);color:#ffffff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0;">${idx + 1}</div>
                            <div style="flex:1;"><div style="font-size:14px;font-weight:700;color:var(--navy);line-height:1.4;">${clean}</div></div>
                        </div>`;
                    });
                    targetEl.innerHTML = html;
                } else if (targetEl.tagName === 'IMG') {
                    // image
                } else {
                    targetEl.innerText = this.value;
                }
            }
        } catch (e) {}
    });
});

function saveLiveSettings() {
    const btn = document.getElementById('btnSaveLive');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span>Menyimpan...</span>';

    const form = document.getElementById('visualEditorForm');
    const formData = new FormData(form);

    fetch('{{ route('admin.visual-editor.save') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        if (data.success) {
            reloadPreview();
            alert('Perubahan berhasil disimpan dan pratinjau telah diperbarui.');
        } else {
            alert('Gagal menyimpan perubahan.');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        alert('Terjadi kesalahan koneksi.');
    });
}
</script>
@endsection

