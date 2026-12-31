@extends('public.layouts.app')

@section('title', 'Tentang Program Studi — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Mengenal Program Studi S1 Bisnis Digital Fakultas Ekonomi dan Bisnis Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Profil</span>
            <span>›</span>
            <span>Tentang Program Studi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="building" size="13" />
            <span>Profil Akademik Resmi</span>
        </div>
        <h1 class="page-banner-title">Tentang Program Studi</h1>
        <p class="page-banner-desc">
            {{ $siteSettings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}, {{ $siteSettings['universitas_name'] ?? 'Universitas Dharma Andalas' }}
        </p>
    </div>
</div>

<div class="section" style="padding: 44px 0 64px;">
    <div class="container" style="max-width: 980px; margin: 0 auto;">

        {{-- 1. Pengenalan Program Studi & Gambar Pertama --}}
        <article class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="building" size="14" />
                <span>Pengenalan</span>
            </div>
            <h2 class="section-title" data-cms-key="profil_tentang_title" style="font-size: 23px; font-weight: 800; color: var(--navy); line-height: 1.35; margin-bottom: 22px;">
                {{ $siteSettings['profil_tentang_title'] ?? 'Mengenal Program Studi S1 Bisnis Digital Universitas Dharma Andalas' }}
            </h2>

            {{-- Gambar Pertama --}}
            @php
                $img1 = $siteSettings['profil_image_1'] ?? 'profil/s-bd-1-1024x1024.png';
                $img1Src = Str::startsWith($img1, ['http://', 'https://']) ? $img1 : asset('storage/' . $img1);
            @endphp
            <div style="margin: 0 0 24px 0; border-radius: 14px; overflow: hidden; border: 1px solid var(--border-soft); box-shadow: var(--neu-inset); background: #ffffff; text-align: center;">
                <img src="{{ $img1Src }}" 
                     alt="Mengenal Program Studi S1 Bisnis Digital Universitas Dharma Andalas" 
                     data-cms-key="profil_image_1"
                     style="width: 100%; max-height: 480px; object-fit: contain; display: block; margin: 0 auto;"
                     loading="lazy"
                     onerror="this.onerror=null; this.src='https://bisnisdigital.unidha.ac.id/wp-content/uploads/2026/08/s-bd-1-1024x1024.png';">
            </div>

            <div data-cms-key="profil_tentang" style="font-size: 15px; color: #334155; line-height: 1.85; display: flex; flex-direction: column; gap: 14px;">
                {!! nl2br(e($siteSettings['profil_tentang'] ?? "Padang — Program Studi S1 Bisnis Digital merupakan salah satu program studi yang berada di bawah naungan Fakultas Ekonomi dan Bisnis Universitas Dharma Andalas. Program studi ini hadir sebagai bagian dari upaya Universitas Dharma Andalas dalam menjawab perkembangan dunia bisnis dan transformasi digital yang semakin pesat.\n\nS1 Bisnis Digital merupakan program pendidikan jenjang Strata 1 (S1) yang mengintegrasikan pengetahuan bisnis dengan pemanfaatan teknologi digital. Mahasiswa tidak hanya dibekali dengan pemahaman mengenai konsep bisnis dan manajemen, tetapi juga diarahkan untuk memiliki kemampuan dalam memanfaatkan teknologi, mengembangkan inovasi, serta menciptakan peluang bisnis di era digital.")) !!}
            </div>
        </article>

        {{-- 2. Identitas Program Studi --}}
        <section class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="shield-check" size="14" />
                <span>Identitas Resmi</span>
            </div>
            <h2 class="section-title" style="font-size: 21px; font-weight: 800; color: var(--navy); margin-bottom: 18px;">
                Identitas Program Studi
            </h2>

            <div class="table-responsive" style="overflow-x: auto; border-radius: 12px; border: 1px solid var(--border-soft); box-shadow: var(--neu-flat);">
                <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left; background: #ffffff;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid var(--border);">
                            <th style="padding: 13px 18px; font-weight: 700; color: var(--navy); width: 38%;">Identitas</th>
                            <th style="padding: 13px 18px; font-weight: 700; color: var(--navy); width: 62%;">Informasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--border-soft);">
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text-muted);">Nama Program Studi</td>
                            <td style="padding: 13px 18px; font-weight: 700; color: var(--navy);">{{ $siteSettings['prodi_name'] ?? 'S1 Bisnis Digital' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-soft); background: #fafcff;">
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text-muted);">Fakultas</td>
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text);">{{ $siteSettings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-soft);">
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text-muted);">Perguruan Tinggi</td>
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text);">Universitas Dharma Andalas</td>
                        </tr>
                        <tr style="background: #fafcff;">
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text-muted);">Jenjang Pendidikan</td>
                            <td style="padding: 13px 18px; font-weight: 600; color: var(--text);">{{ $siteSettings['jenjang'] ?? 'Strata 1 (S1)' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 3. Belajar Bisnis di Era Digital --}}
        <section class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="trending-up" size="14" />
                <span>Transformasi Digital</span>
            </div>
            <h2 class="section-title" data-cms-key="profil_belajar_title" style="font-size: 21px; font-weight: 800; color: var(--navy); margin-bottom: 16px;">
                {{ $siteSettings['profil_belajar_title'] ?? 'Belajar Bisnis di Era Digital' }}
            </h2>
            <div data-cms-key="profil_belajar_desc" style="font-size: 15px; color: #334155; line-height: 1.85; display: flex; flex-direction: column; gap: 14px;">
                {!! nl2br(e($siteSettings['profil_belajar_desc'] ?? "Perkembangan teknologi telah membawa perubahan besar dalam dunia bisnis. Kehadiran e-commerce, digital marketing, media sosial, financial technology, artificial intelligence, analisis data, hingga berbagai platform digital membuka peluang baru bagi dunia usaha.\n\nMelalui Program Studi S1 Bisnis Digital, mahasiswa dipersiapkan untuk memahami perubahan tersebut sekaligus mampu melihat berbagai peluang yang muncul di dalamnya.\n\nProses pembelajaran diarahkan untuk mengembangkan kemampuan mahasiswa dalam bidang bisnis, manajemen, pemasaran digital, teknologi digital, analisis data, kewirausahaan, kreativitas, dan inovasi.")) !!}
            </div>
        </section>

        {{-- 4. Mempersiapkan Generasi Digital --}}
        <section class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="sparkles" size="14" />
                <span>Pengembangan Kompetensi</span>
            </div>
            <h2 class="section-title" data-cms-key="profil_generasi_title" style="font-size: 21px; font-weight: 800; color: var(--navy); margin-bottom: 16px;">
                {{ $siteSettings['profil_generasi_title'] ?? 'Mempersiapkan Generasi Digital' }}
            </h2>
            <div data-cms-key="profil_generasi_desc" style="font-size: 15px; color: #334155; line-height: 1.85; display: flex; flex-direction: column; gap: 14px;">
                {!! nl2br(e($siteSettings['profil_generasi_desc'] ?? "S1 Bisnis Digital Universitas Dharma Andalas tidak hanya berorientasi pada pembelajaran di dalam kelas. Mahasiswa juga didorong untuk mengembangkan kemampuan melalui praktik, proyek, studi kasus, kegiatan kewirausahaan, organisasi, program MBKM, magang, serta berbagai kegiatan akademik dan nonakademik.\n\nDengan perpaduan antara pengetahuan bisnis dan kompetensi digital, mahasiswa diharapkan mampu menjadi individu yang adaptif, kreatif, inovatif, dan siap menghadapi kebutuhan dunia kerja maupun dunia usaha.")) !!}
            </div>
        </section>

        {{-- 5. Profesi dan Peluang Karier Lulusan --}}
        <section class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="briefcase" size="14" />
                <span>Peluang Karier</span>
            </div>
            <h2 class="section-title" data-cms-key="profil_karir_title" style="font-size: 21px; font-weight: 800; color: var(--navy); margin-bottom: 6px;">
                {{ $siteSettings['profil_karir_title'] ?? 'Profesi dan Peluang Karier Lulusan' }}
            </h2>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 22px;">
                Pilihan profesi dan bidang pekerjaan strategis yang dapat ditekuni oleh lulusan S1 Bisnis Digital:
            </p>

            @php
                $profesiRaw = $siteSettings['profil_lulusan'] ?? "Digital Business Specialist\nDigital Marketing Specialist\nBusiness Analyst\nE-Commerce Specialist\nBusiness Development\nUI/UX Designer\nSocial Media Specialist\nProduct Management\nDigital Entrepreneur\nKonsultan Bisnis Digital";
                $profesiList = array_values(array_filter(array_map('trim', explode("\n", $profesiRaw))));

                // Ikon profesional terstruktur
                $profesiIcons = [
                    1 => 'briefcase',
                    2 => 'globe',
                    3 => 'trending-up',
                    4 => 'shopping-cart',
                    5 => 'compass',
                    6 => 'sparkles',
                    7 => 'newspaper',
                    8 => 'shield-check',
                    9 => 'award',
                    10 => 'users',
                ];
            @endphp

            <div class="profesi-grid" data-cms-key="profil_lulusan" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px;">
                @foreach($profesiList as $index => $profesi)
                    @php
                        $nomor = $index + 1;
                        $cleanProfesi = preg_replace('/^\d+[\.\)\-]\s*/', '', $profesi);
                        $icon = $profesiIcons[$nomor] ?? 'check';
                    @endphp
                    <div class="profesi-card" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; background: #ffffff; border: 1px solid var(--border-soft); border-radius: 10px; box-shadow: var(--neu-flat);">
                        <div style="width: 34px; height: 34px; border-radius: 8px; background: var(--primary); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; flex-shrink: 0;">
                            {{ $nomor }}
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 14px; font-weight: 700; color: var(--navy); line-height: 1.4;">
                                {{ $cleanProfesi }}
                            </div>
                        </div>
                        <div style="color: var(--primary); opacity: 0.75; flex-shrink: 0;">
                            <x-icon name="{{ $icon }}" size="17" />
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 6. Saatnya Menjadi Bagian dari Dunia Bisnis Digital & Gambar Kedua --}}
        <section class="neu-card" style="margin-bottom: 32px; padding: 32px 28px;">
            <div class="section-tag" style="margin-bottom: 12px;">
                <x-icon name="compass" size="14" />
                <span>Langkah Selanjutnya</span>
            </div>
            <h2 class="section-title" data-cms-key="profil_penutup_title" style="font-size: 21px; font-weight: 800; color: var(--navy); line-height: 1.35; margin-bottom: 18px;">
                {{ $siteSettings['profil_penutup_title'] ?? 'Saatnya Menjadi Bagian dari Dunia Bisnis Digital' }}
            </h2>

            {{-- Gambar Kedua --}}
            @php
                $img2 = $siteSettings['profil_image_2'] ?? 'profil/BD-1024x576.jpeg';
                $img2Src = Str::startsWith($img2, ['http://', 'https://']) ? $img2 : asset('storage/' . $img2);
            @endphp
            <div style="margin: 0 0 24px 0; border-radius: 14px; overflow: hidden; border: 1px solid var(--border-soft); box-shadow: var(--neu-inset); background: #ffffff; text-align: center;">
                <img src="{{ $img2Src }}" 
                     alt="Saatnya Menjadi Bagian dari Dunia Bisnis Digital UNIDHA" 
                     data-cms-key="profil_image_2"
                     style="width: 100%; max-height: 440px; object-fit: contain; display: block; margin: 0 auto;"
                     loading="lazy"
                     onerror="this.onerror=null; this.src='https://bisnisdigital.unidha.ac.id/wp-content/uploads/2026/08/BD-1024x576.jpeg';">
            </div>

            <div data-cms-key="profil_penutup_desc" style="font-size: 15px; color: #334155; line-height: 1.85; margin-bottom: 24px;">
                {!! nl2br(e($siteSettings['profil_penutup_desc'] ?? "Bagi generasi muda yang tertarik dengan dunia bisnis, teknologi, kreativitas, dan kewirausahaan, Program Studi S1 Bisnis Digital Universitas Dharma Andalas dapat menjadi pilihan untuk mengembangkan kompetensi dan mempersiapkan masa depan di tengah perkembangan ekonomi digital.")) !!}
            </div>

            {{-- 7. Kutipan dan Tagline Penutup --}}
            <div style="padding: 22px 24px; background: var(--primary-light); border-left: 4px solid var(--primary); border-radius: 8px; margin-bottom: 22px;">
                <p data-cms-key="profil_quote" style="font-size: 15.5px; font-style: italic; font-weight: 600; color: var(--navy); line-height: 1.7; margin: 0;">
                    {{ $siteSettings['profil_quote'] ?? '“Mari belajar, berinovasi, dan menciptakan peluang di era digital bersama S1 Bisnis Digital Universitas Dharma Andalas”.' }}
                </p>
            </div>

            <div style="text-align: center; padding: 18px 20px; background: #f8fafc; border: 1px dashed var(--border-soft); border-radius: 12px;">
                <div data-cms-key="profil_tagline" style="font-size: 15.5px; font-weight: 800; color: var(--primary); letter-spacing: 0.3px;">
                    {{ $siteSettings['profil_tagline'] ?? 'S1 Bisnis Digital — Belajar Bisnis, Kuasai Teknologi, Ciptakan Inovasi.' }}
                </div>
            </div>

            {{-- Tautan Terkait Menu Profil Lainnya --}}
            <div style="margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--border-soft); display: flex; gap: 12px; flex-wrap: wrap; justify-content: center;">
                <a href="{{ route('profil.visi-misi') }}" class="btn btn-secondary btn-sm">
                    <x-icon name="shield-check" size="14" />
                    <span>Visi & Misi Prodi</span>
                </a>
                <a href="{{ route('profil.struktur') }}" class="btn btn-secondary btn-sm">
                    <x-icon name="users" size="14" />
                    <span>Struktur Organisasi</span>
                </a>
                <a href="{{ route('contact.index') }}" class="btn btn-primary btn-sm">
                    <x-icon name="arrow-right" size="14" />
                    <span>Hubungi Kami</span>
                </a>
            </div>
        </section>

    </div>
</div>

<style>
@media (max-width: 768px) {
    .profesi-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
