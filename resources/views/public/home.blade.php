@extends('public.layouts.app')

@section('title', $siteSettings['seo_title'] ?? ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', $siteSettings['seo_description'] ?? ($siteSettings['site_description'] ?? 'Website Resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas.'))

@push('styles')
<style>
    /* ─── Hero Section ────────────────────────────────────────────────── */
    .hero {
        padding: 68px 0 60px;
        position: relative;
        background: linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
        border-bottom: 1px solid var(--border);
    }
    .hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        align-items: center;
        gap: 48px;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: var(--primary-light);
        border: 1px solid var(--border);
        border-radius: var(--radius-full);
        font-size: 12px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 20px;
    }
    .hero-badge .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--accent);
    }
    .hero h2 {
        font-size: clamp(34px, 4.2vw, 50px);
        font-weight: 800;
        color: var(--navy);
        line-height: 1.18;
        letter-spacing: -1px;
        margin-bottom: 18px;
    }
    .hero h2 span {
        color: var(--primary);
        border-bottom: 3px solid var(--accent);
        padding-bottom: 2px;
    }
    .hero-desc {
        font-size: 16px;
        color: #475569;
        line-height: 1.7;
        max-width: 580px;
        margin-bottom: 30px;
    }
    .hero-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 40px;
    }

    /* Hero Stats Grid (Neumorphic) */
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }
    .hero-stat-card {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 14px;
        padding: 14px;
        box-shadow: var(--neu-flat);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hero-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--neu-hover);
    }
    .hero-stat-number {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
        letter-spacing: -0.5px;
    }
    .hero-stat-label {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 3px;
        font-weight: 600;
    }

    /* Hero Visual Card */
    .hero-visual-card {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-lg);
        padding: 28px;
        box-shadow: var(--neu-flat);
        position: relative;
        overflow: hidden;
    }
    .hero-card-bg-overlay {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
        border-radius: inherit;
    }
    .hero-card-bg-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        opacity: 0.16;
        filter: grayscale(10%);
    }
    .hero-card-bg-img-secondary {
        position: absolute;
        bottom: -15px;
        right: -15px;
        width: 170px;
        height: auto;
        opacity: 0.18;
        object-fit: contain;
    }
    .hero-card-header {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border);
    }
    .hero-tag {
        background: var(--primary-light);
        color: var(--primary);
        padding: 4px 10px;
        border-radius: var(--radius-full);
        font-size: 11px;
        font-weight: 700;
    }
    .pillar-list {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .pillar-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 13px 15px;
        background: rgba(248, 250, 252, 0.88);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 12px;
        box-shadow: var(--neu-inset);
    }
    .pillar-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ffffff;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--neu-btn);
        flex-shrink: 0;
    }
    .pillar-content h4 {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 2px;
    }
    .pillar-content p {
        font-size: 12px;
        color: var(--text-muted);
        line-height: 1.5;
    }

    /* Section Styles */
    .section-header {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 48px;
    }
    .section-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-full);
        font-size: 12px;
        font-weight: 700;
        color: var(--primary);
        box-shadow: var(--neu-flat);
        margin-bottom: 12px;
    }
    .section-title {
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 800;
        color: var(--navy);
        letter-spacing: -0.8px;
        line-height: 1.25;
        margin-bottom: 12px;
    }
    .section-subtitle {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* Career Grid */
    .career-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }
    .career-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        border: 1px solid var(--border);
    }
    .career-card-icon.teal,
    .career-card-icon.blue,
    .career-card-icon.purple { background: var(--primary-light); color: var(--primary); }
    .career-card-icon.amber { background: #fbf7f0; color: var(--accent); border-color: rgba(154, 107, 47, 0.22); }
    .career-card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 8px;
    }
    .career-card-desc {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* News Grid */
    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
    }
    .news-card {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding: 0;
    }
    .news-card-img {
        height: 190px;
        background: #e2e8f0;
        position: relative;
        overflow: hidden;
    }
    .news-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .news-card:hover .news-card-img img {
        transform: scale(1.04);
    }
    .news-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: var(--radius-full);
    }
    .news-card-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .news-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .news-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.4;
        margin-bottom: 10px;
    }
    .news-excerpt {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 16px;
        flex: 1;
    }
    .news-link {
        font-size: 13px;
        font-weight: 700;
        color: var(--primary);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Lecturer Grid */
    .dosen-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }
    .dosen-card {
        text-align: center;
        padding: 24px 20px;
    }
    .dosen-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        margin: 0 auto 16px;
        background: #e2e8f0;
        overflow: hidden;
        border: 3px solid #ffffff;
        box-shadow: var(--neu-btn);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dosen-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .dosen-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 4px;
    }
    .dosen-role {
        font-size: 12px;
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 6px;
    }
    .dosen-spec {
        font-size: 11.5px;
        color: var(--text-muted);
    }

    /* Facilities Grid */
    .fac-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    .fac-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--primary-light);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        box-shadow: var(--neu-btn);
    }

    /* FAQ Accordion */
    .faq-wrap {
        max-width: 800px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .faq-item {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 12px;
        box-shadow: var(--neu-flat);
        overflow: hidden;
    }
    .faq-question {
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--navy);
        cursor: pointer;
        user-select: none;
    }
    .faq-answer {
        padding: 0 22px 18px;
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.7;
    }

    /* Contact Card */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 36px;
        align-items: start;
    }
    .contact-info-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .contact-info-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid var(--border-soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--neu-btn);
        flex-shrink: 0;
    }
    .contact-info-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--navy);
    }
    .contact-info-val {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    @media (max-width: 960px) {
        .hero-grid { grid-template-columns: 1fr; gap: 36px; }
        .hero-stats { grid-template-columns: 1fr 1fr; }
        .contact-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .hero-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

    {{-- ─── 1. Hero Section ────────────────────────────────────────── --}}
    @if(($siteSettings['section_hero_active'] ?? '1') == '1')
    <section class="hero" id="beranda">
        <div class="container hero-grid">
            <div class="hero-left">
                <div class="hero-badge">
                    <span class="pulse-dot"></span>
                    <span>{{ $siteSettings['hero_badge'] ?? '🏆 Masa depan Bisnis ada di sini' }}</span>
                </div>
                <h2>
                    {{ $siteSettings['hero_title'] ?? 'Inovasi Digital Kunci Sukses' }}
                    <span>{{ $siteSettings['hero_title_highlight'] ?? 'Bisnis Tanpa Batas' }}</span>
                </h2>
                <p class="hero-desc">
                    {{ $siteSettings['hero_description'] ?? 'Gabung di S1 Bisnis Digital untuk belajar cara mengubah ide kreatif menjadi startup yang berkelanjutan dan memenangkan kompetisi pasar global.' }}
                </p>
                <div class="hero-actions">
                    <a href="{{ $siteSettings['hero_cta_url'] ?? '#pengalaman-belajar' }}" class="btn btn-primary">
                        <span>{{ $siteSettings['hero_cta_text'] ?? 'Yuk Explore' }}</span>
                        <x-icon name="arrow-up-right" size="16" />
                    </a>
                    <a href="{{ $siteSettings['hero_cta2_url'] ?? route('profil.index') }}" class="btn btn-secondary">
                        <x-icon name="book-open" size="16" />
                        <span>{{ $siteSettings['hero_cta2_text'] ?? 'Pelajari Program Studi' }}</span>
                    </a>
                </div>

                <!-- Neumorphic Stats Bar -->
                <div class="hero-stats">
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">{{ $siteSettings['hero_stat1_number'] ?? '144' }}</div>
                        <div class="hero-stat-label">{{ $siteSettings['hero_stat1_label'] ?? 'SKS Masa Studi' }}</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">{{ $siteSettings['hero_stat2_number'] ?? '100%' }}</div>
                        <div class="hero-stat-label">{{ $siteSettings['hero_stat2_label'] ?? 'Dosen S2/S3 & Praktisi' }}</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">{{ $siteSettings['hero_stat3_number'] ?? '15+' }}</div>
                        <div class="hero-stat-label">{{ $siteSettings['hero_stat3_label'] ?? 'Mitra Industri & Startup' }}</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">{{ $siteSettings['hero_stat4_number'] ?? 'S.Bns' }}</div>
                        <div class="hero-stat-label">{{ $siteSettings['hero_stat4_label'] ?? 'Gelar Sarjana Resmi' }}</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Card (Pillars of Digital Business with Transparent Photo Background) -->
            <div class="hero-right">
                <div class="hero-visual-card">
                    @if(!empty($siteSettings['hero_image']) || !empty($siteSettings['hero_image_2']))
                        <div class="hero-card-bg-overlay" aria-hidden="true">
                            @if(!empty($siteSettings['hero_image']))
                                <img src="{{ asset('storage/' . $siteSettings['hero_image']) }}" alt="" class="hero-card-bg-img">
                            @endif
                            @if(!empty($siteSettings['hero_image_2']))
                                <img src="{{ asset('storage/' . $siteSettings['hero_image_2']) }}" alt="" class="hero-card-bg-img-secondary">
                            @endif
                        </div>
                    @endif
                    <div class="hero-card-header">
                        <div>
                            <strong style="font-size:15px;color:var(--navy);" data-cms-key="hero_pillar_title">{{ $siteSettings['hero_pillar_title'] ?? 'Pilar Keunggulan' }}</strong>
                            <div style="font-size:12px;color:var(--text-muted);" data-cms-key="hero_pillar_subtitle">{{ $siteSettings['hero_pillar_subtitle'] ?? ($siteSettings['prodi_name'] ?? 'S1 Bisnis Digital UNIDHA') }}</div>
                        </div>
                        <span class="hero-tag" data-cms-key="hero_pillar_tag">{{ $siteSettings['hero_pillar_tag'] ?? 'Kurikulum OBE' }}</span>
                    </div>

                    <div class="pillar-list">
                        <div class="pillar-item">
                            <div class="pillar-icon">
                                <x-icon name="trending-up" size="18" />
                            </div>
                            <div class="pillar-content">
                                <h4>{{ $siteSettings['hero_pillar1_title'] ?? 'Digital Business & Technopreneurship' }}</h4>
                                <p>{{ $siteSettings['hero_pillar1_desc'] ?? 'Inkubasi startup digital, venture builder, dan manajemen model bisnis modern.' }}</p>
                            </div>
                        </div>

                        <div class="pillar-item">
                            <div class="pillar-icon">
                                <x-icon name="sparkles" size="18" />
                            </div>
                            <div class="pillar-content">
                                <h4>{{ $siteSettings['hero_pillar2_title'] ?? 'Data Analytics & Business Intelligence' }}</h4>
                                <p>{{ $siteSettings['hero_pillar2_desc'] ?? 'Pengambilan keputusan bisnis berbasis data besar, machine learning, dan metrik analitika.' }}</p>
                            </div>
                        </div>

                        <div class="pillar-item">
                            <div class="pillar-icon">
                                <x-icon name="globe" size="18" />
                            </div>
                            <div class="pillar-content">
                                <h4>{{ $siteSettings['hero_pillar3_title'] ?? 'Omnichannel Marketing & E-Commerce' }}</h4>
                                <p>{{ $siteSettings['hero_pillar3_desc'] ?? 'Strategi pertumbuhan digital marketing, supply chain e-commerce, dan marketplace.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 2. Pengalaman Belajar Modern ───────────────────────────── --}}
    @if(($siteSettings['section_belajar_active'] ?? '1') == '1')
    <section class="section" id="pengalaman-belajar" style="background:#ffffff;border-bottom:1px solid var(--border-soft);">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="sparkles" size="14" />
                    <span>{{ $siteSettings['section_belajar_tag'] ?? 'Mulai Langkah Baru' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_belajar_title'] ?? 'Nikmati Pengalaman Belajar Modern yang Siap Menjawab Tantangan Masa Depan' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_belajar_desc'] ?? 'Program Studi Bisnis Digital dirancang khusus bagi Anda yang ingin menguasai ekosistem e-commerce, analisis data bisnis, hingga pemasaran digital secara terintegrasi dan berstandar global.' }}
                </p>
            </div>

            <div class="career-grid">
                @php
                    $keunggulan = [
                        $siteSettings['belajar_item1_title'] ?? 'Kurikulum Berbasis Industri',
                        $siteSettings['belajar_item2_title'] ?? 'Proyek Bisnis Nyata',
                        $siteSettings['belajar_item3_title'] ?? 'Dosen & Praktisi Ahli',
                        $siteSettings['belajar_item4_title'] ?? 'Bimbingan Karir Mahasiswa',
                    ];
                    $belajarIcon = !empty($siteSettings['belajar_icon']) ? asset('storage/' . $siteSettings['belajar_icon']) : null;
                @endphp

                @foreach($keunggulan as $idx => $itemTitle)
                    <div class="neu-card" style="display:flex;align-items:center;gap:16px;padding:22px 20px;">
                        <div class="career-card-icon" style="background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin-bottom:0;flex-shrink:0;">
                            @if($belajarIcon)
                                <img src="{{ $belajarIcon }}" alt="Ikon Keunggulan" style="width:24px;height:24px;object-fit:contain;">
                            @else
                                <x-icon name="check-circle" size="22" />
                            @endif
                        </div>
                        <h4 class="career-card-title" style="margin-bottom:0;font-size:15px;color:var(--navy);font-weight:700;">{{ $itemTitle }}</h4>
                    </div>
                @endforeach
            </div>

            <div style="text-align:center;margin-top:36px;">
                <a href="{{ $siteSettings['belajar_cta_url'] ?? route('profil.index') }}" class="btn btn-primary">
                    <span>{{ $siteSettings['belajar_cta_text'] ?? 'Pelajari Lebih Lanjut' }}</span>
                    <x-icon name="arrow-right" size="14" />
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 2. Prospek Karir & Profil Lulusan ──────────────────────── --}}
    @if(($siteSettings['section_prospek_active'] ?? '1') == '1')
    <section class="section" id="prospek">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="briefcase" size="14" />
                    <span>{{ $siteSettings['section_prospek_tag'] ?? 'Peluang Karir' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_prospek_title'] ?? 'Profesi Strategis Lulusan S1 Bisnis Digital' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_prospek_desc'] ?? 'Kombinasi literasi bisnis dan teknologi mempersiapkan lulusan untuk menempati posisi bergengsi di unicorn, korporasi multinasional, BUMN, perbankan, maupun merintis usaha mandiri.' }}
                </p>
            </div>

            <div class="career-grid">
                <div class="neu-card">
                    <div class="career-card-icon teal">
                        <x-icon name="trending-up" size="22" />
                    </div>
                    <h4 class="career-card-title">{{ $siteSettings['career_item1_title'] ?? 'Digital Business Strategist' }}</h4>
                    <p class="career-card-desc">{{ $siteSettings['career_item1_desc'] ?? 'Merancang arah transformasi digital, efisiensi rantai nilai, dan strategi ekspansi bisnis di era otomasi.' }}</p>
                </div>

                <div class="neu-card">
                    <div class="career-card-icon blue">
                        <x-icon name="globe" size="22" />
                    </div>
                    <h4 class="career-card-title">{{ $siteSettings['career_item2_title'] ?? 'Growth & Performance Marketer' }}</h4>
                    <p class="career-card-desc">{{ $siteSettings['career_item2_desc'] ?? 'Mengelola kampanye periklanan digital, optimalisasi SEO/SEM, conversion rate, dan akuisisi pelanggan multikanal.' }}</p>
                </div>

                <div class="neu-card">
                    <div class="career-card-icon amber">
                        <x-icon name="briefcase" size="22" />
                    </div>
                    <h4 class="career-card-title">{{ $siteSettings['career_item3_title'] ?? 'Technopreneur & Founder' }}</h4>
                    <p class="career-card-desc">{{ $siteSettings['career_item3_desc'] ?? 'Mendirikan startup teknologi inovatif yang mampu menyelesaikan masalah nyata dan menarik pendanaan investor.' }}</p>
                </div>

                <div class="neu-card">
                    <div class="career-card-icon purple">
                        <x-icon name="sparkles" size="22" />
                    </div>
                    <h4 class="career-card-title">{{ $siteSettings['career_item4_title'] ?? 'Data & Business Analyst' }}</h4>
                    <p class="career-card-desc">{{ $siteSettings['career_item4_desc'] ?? 'Mengolah data transaksi dan perilaku konsumen menjadi wawasan bisnis prediktif menggunakan dashboard BI.' }}</p>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 3. Berita & Agenda Terkini ─────────────────────────────── --}}
    @if(($siteSettings['section_berita_active'] ?? '1') == '1')
    <section class="section" id="berita" style="background:var(--surface-subtle);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="newspaper" size="14" />
                    <span>{{ $siteSettings['section_berita_tag'] ?? 'Kabar & Informasi' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_berita_title'] ?? 'Aktivitas, Inovasi & Prestasi Mahasiswa' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_berita_desc'] ?? 'Aktivitas akademik, seminar nasional, kompetisi mahasiswa, dan wawasan perkembangan bisnis digital terkini di UNIDHA.' }}
                </p>
            </div>

            <div class="news-grid">
                @if(isset($berita) && $berita->count() > 0)
                    @foreach($berita as $item)
                        <article class="neu-card news-card">
                            <div class="news-card-img">
                                @if($item->featured_image)
                                    <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}" loading="lazy">
                                @else
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--primary);color:#fff;">
                                        <x-icon name="newspaper" size="36" />
                                    </div>
                                @endif
                                <span class="news-badge">{{ $item->category->name ?? ucfirst($item->type) }}</span>
                            </div>
                            <div class="news-card-body">
                                <div class="news-meta">
                                    <x-icon name="calendar" size="13" />
                                    <span>{{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}</span>
                                </div>
                                <h4 class="news-title">{{ $item->title }}</h4>
                                <p class="news-excerpt">{{ Str::limit($item->excerpt ?: strip_tags($item->content), 95) }}</p>
                                <a href="{{ route('post.show', $item->slug) }}" class="news-link">
                                    <span>Selengkapnya</span>
                                    <x-icon name="arrow-right" size="13" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                @else
                    <div style="grid-column: 1 / -1; text-align: center; padding: 48px 20px; background: #ffffff; border-radius: 14px; border: 1px dashed var(--border-soft); box-shadow: var(--neu-flat);">
                        <x-icon name="newspaper" size="36" style="color:var(--text-muted);margin-bottom:8px;" />
                        <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">Belum Ada Berita Terbaru</h4>
                        <p style="font-size:13px;color:var(--text-muted);">Warta dan publikasi kegiatan akademik akan segera diperbarui di laman ini.</p>
                    </div>
                @endif
            </div>

            <div style="text-align:center;margin-top:32px;">
                <a href="{{ $siteSettings['section_berita_cta_url'] ?? route('berita.index') }}" class="btn btn-secondary">
                    <span>{{ $siteSettings['section_berita_cta_text'] ?? 'LIHAT LEBIH BANYAK ARTIKEL' }}</span>
                    <x-icon name="arrow-right" size="14" />
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 4. Tenaga Pengajar / Dosen ────────────────────────────── --}}
    @if(($siteSettings['section_dosen_active'] ?? '1') == '1')
    <section class="section" id="dosen">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="users" size="14" />
                    <span>{{ $siteSettings['section_dosen_tag'] ?? 'Tenaga Pengajar Berkualitas' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_dosen_title'] ?? 'Dosen Pengampu & Praktisi Industri Berpengalaman' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_dosen_desc'] ?? 'Tenaga pendidik S1 Bisnis Digital UNIDHA berpendidikan magister dan doktor dari perguruan tinggi terkemuka dengan rekam jejak riset serta pengalaman industri riil.' }}
                </p>
            </div>

            <div class="dosen-grid">
                @if(isset($dosen) && $dosen->count() > 0)
                    @foreach($dosen as $d)
                        <div class="neu-card dosen-card">
                            <div class="dosen-avatar">
                                @if($d->foto)
                                    <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->nama }}" loading="lazy" style="object-position:center 20%;">
                                @else
                                    <x-icon name="user" size="36" style="color:var(--primary);" />
                                @endif
                            </div>
                            <h4 class="dosen-name">{{ $d->nama }}</h4>
                            <div class="dosen-role">{{ $d->jabatan_struktural ?? 'Dosen Biasa' }}</div>
                            <div class="dosen-spec">{{ $d->bidang_keahlian ?? 'Bisnis Digital' }}</div>
                        </div>
                    @endforeach
                @else
                    {{-- Default Curated Dosen List --}}
                    <div class="neu-card dosen-card">
                        <div class="dosen-avatar">
                            <x-icon name="user" size="36" style="color:var(--primary);" />
                        </div>
                        <h4 class="dosen-name">Dr. Lasti Yossi Hastini, ST., M.Si.</h4>
                        <div class="dosen-role">Ketua Program Studi S1 Bisnis Digital</div>
                        <div class="dosen-spec">Strategic Digital Business & Technopreneurship</div>
                    </div>

                    <div class="neu-card dosen-card">
                        <div class="dosen-avatar">
                            <x-icon name="user" size="36" style="color:var(--primary);" />
                        </div>
                        <h4 class="dosen-name">Rahmat Hidayat, S.Kom., M.T.</h4>
                        <div class="dosen-role">Sekretaris Prodi</div>
                        <div class="dosen-spec">Data Analytics & Artificial Intelligence for Business</div>
                    </div>

                    <div class="neu-card dosen-card">
                        <div class="dosen-avatar">
                            <x-icon name="user" size="36" style="color:var(--primary);" />
                        </div>
                        <h4 class="dosen-name">Siti Nurhaliza, S.E., M.Sc.</h4>
                        <div class="dosen-role">Dosen Pengampu</div>
                        <div class="dosen-spec">Digital Marketing, Consumer Behavior & E-Commerce</div>
                    </div>

                    <div class="neu-card dosen-card">
                        <div class="dosen-avatar">
                            <x-icon name="user" size="36" style="color:var(--primary);" />
                        </div>
                        <h4 class="dosen-name">Fajar Pratama, S.Si., M.Kom.</h4>
                        <div class="dosen-role">Dosen Pengampu</div>
                        <div class="dosen-spec">Financial Technology, Blockchain & Digital Payment</div>
                    </div>
                @endif
            </div>

            <div style="text-align:center;margin-top:32px;">
                <a href="{{ $siteSettings['section_dosen_cta_url'] ?? route('dosen.index') }}" class="btn btn-secondary">
                    <span>{{ $siteSettings['section_dosen_cta_text'] ?? 'Lihat Profil Dosen' }}</span>
                    <x-icon name="arrow-right" size="14" />
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 5. Testimonial / Apa Kata Mahasiswa ─────────────────────── --}}
    @if(($siteSettings['section_testimonial_active'] ?? '1') == '1' && isset($testimonials) && $testimonials->count() > 0)
    <section class="section" id="testimoni" style="background:#f8fafc;border-top:1px solid var(--border-soft);border-bottom:1px solid var(--border-soft);">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="chat" size="14" />
                    <span>{{ $siteSettings['section_testimonial_tag'] ?? 'Testimonials' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_testimonial_title'] ?? 'Apa Kata Mahasiswa Kami?' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_testimonial_desc'] ?? 'Cerita dan pengalaman langsung dari mahasiswa S1 Bisnis Digital Universitas Dharma Andalas.' }}
                </p>
            </div>

            <div style="max-width:860px;margin:0 auto;">
                @foreach($testimonials as $testi)
                    <div class="neu-card" style="padding:36px;display:grid;grid-template-columns:auto 1fr;gap:28px;align-items:center;">
                        <div style="width:110px;height:110px;border-radius:20px;overflow:hidden;border:3px solid #ffffff;box-shadow:var(--neu-shadow);flex-shrink:0;background:#f1f5f9;margin:0 auto;">
                            @if($testi->foto)
                                <img src="{{ asset('storage/' . $testi->foto) }}" alt="{{ $testi->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                            @else
                                <div style="width:100%;height:100%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:28px;">
                                    {{ strtoupper(substr($testi->nama, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <div style="display:flex;flex-direction:column;">
                            <div style="color:var(--primary);margin-bottom:10px;">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" opacity="0.35"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                            </div>
                            <blockquote style="font-size:15px;color:#334155;line-height:1.75;font-style:italic;margin-bottom:16px;">
                                {{ $testi->konten }}
                            </blockquote>
                            <div>
                                <h4 style="font-size:16px;font-weight:800;color:var(--navy);margin-bottom:2px;">{{ $testi->nama }}</h4>
                                <div style="font-size:12.5px;color:var(--primary);font-weight:600;">{{ $testi->keterangan }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ─── 6. Komponen Album Media Prodi ──────────────────────── --}}
    <section class="section" id="album-media" style="padding:48px 0;background:#ffffff;border-top:1px solid var(--border);">
        <div class="container">
            <div class="neu-card" style="padding:36px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:24px;border-left:4px solid var(--primary);background:#ffffff;">
                <div style="flex:1;min-width:280px;">
                    <div style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:999px;background:var(--primary-light);color:var(--primary);font-size:12px;font-weight:700;margin-bottom:10px;">
                        <x-icon name="image" size="13" />
                        <span>Dokumentasi Kegiatan</span>
                    </div>
                    <h3 style="font-size:22px;font-weight:800;color:var(--navy);margin:0 0 6px;">
                        Album Media Prodi
                    </h3>
                    <p style="font-size:14px;color:var(--text-muted);margin:0;line-height:1.6;max-width:620px;">
                        Dokumentasi visual foto dan video dari berbagai kegiatan akademik, kemahasiswaan, workshop, seminar, dan aktivitas Program Studi S1 Bisnis Digital UNIDHA.
                    </p>
                </div>
                <div>
                    <a href="{{ route('media-prodi.index') }}" class="btn btn-primary" style="padding:12px 24px;font-size:14px;">
                        <span>Lihat Semua Album</span>
                        <x-icon name="arrow-right" size="15" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── 7. Kontak & Formulir Pesan ────────────────────────────── --}}
    @if(($siteSettings['section_contact_active'] ?? '1') == '1')
    <section class="section" id="kontak" style="background:var(--surface-subtle);border-top:1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">
                    <x-icon name="mail" size="14" />
                    <span>{{ $siteSettings['section_contact_tag'] ?? 'Layanan Informasi' }}</span>
                </div>
                <h3 class="section-title">{{ $siteSettings['section_contact_title'] ?? 'Hubungi Kami & Konsultasi Perkuliahan' }}</h3>
                <p class="section-subtitle">
                    {{ $siteSettings['section_contact_desc'] ?? 'Kirimkan pesan atau konsultasikan jalur masuk Anda langsung kepada tim Program Studi S1 Bisnis Digital UNIDHA.' }}
                </p>
            </div>

            <div class="contact-grid">
                <!-- Info Kampus -->
                <div>
                    <div class="neu-card">
                        <h4 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Sekretariat Program Studi</h4>
                        <p style="font-size:13.5px;color:var(--text-muted);line-height:1.6;">
                            {{ $siteSettings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}, {{ $siteSettings['universitas_name'] ?? 'Universitas Dharma Andalas (UNIDHA)' }}. Siap melayani informasi pendaftaran dan kemitraan akademik.
                        </p>

                        <div class="contact-info-list">
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <x-icon name="map-pin" size="18" />
                                </div>
                                <div>
                                    <div class="contact-info-title">Lokasi Kampus</div>
                                    <div class="contact-info-val">{{ $siteSettings['contact_address'] ?? 'Jl. Simpang Haru / Sawahan, Kota Padang, Sumatera Barat 25121' }}</div>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <x-icon name="mail" size="18" />
                                </div>
                                <div>
                                    <div class="contact-info-title">Email Resmi</div>
                                    <div class="contact-info-val">{{ $siteSettings['contact_email'] ?? 'bisnisdigital@unidha.ac.id' }}</div>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <x-icon name="phone" size="18" />
                                </div>
                                <div>
                                    <div class="contact-info-title">Layanan WhatsApp PMB</div>
                                    <div class="contact-info-val">{{ $siteSettings['contact_whatsapp'] ?? '+62 812-3456-7890' }} ({{ $siteSettings['contact_hours'] ?? 'Senin - Sabtu: 08:00 - 16:00 WIB' }})</div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($siteSettings['contact_maps_embed']))
                            <div style="margin-top:20px;border-radius:12px;overflow:hidden;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);height:180px;">
                                <iframe src="{{ $siteSettings['contact_maps_embed'] }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Formulir Kontak -->
                <div class="neu-card">
                    <h4 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:6px;">Kirim Pesan Langsung</h4>
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px;">Pesan Anda akan masuk langsung ke dashboard CMS admin kami.</p>

                    @if(session('success'))
                        <div style="background:#ecfdf5;color:#065f46;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:16px;border:1px solid #a7f3d0;display:flex;align-items:center;gap:8px;">
                            <x-icon name="check" size="16" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="nama">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Ahmad Fauzan" required value="{{ old('nama') }}">
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                            <div class="form-group">
                                <label for="email">Alamat Email *</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
                            </div>
                            <div class="form-group">
                                <label for="telepon">Nomor WhatsApp / HP</label>
                                <input type="text" id="telepon" name="telepon" class="form-control" placeholder="0812xxxxxxxx" value="{{ old('telepon') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subjek">Topik Pertanyaan</label>
                            <input type="text" id="subjek" name="subjek" class="form-control" placeholder="Pendaftaran PMB / Info Beasiswa / Kurikulum" value="{{ old('subjek') }}">
                        </div>

                        <div class="form-group">
                            <label for="pesan">Pesan Anda *</label>
                            <textarea id="pesan" name="pesan" class="form-control" rows="4" placeholder="Tuliskan pertanyaan Anda dengan jelas..." required>{{ old('pesan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;">
                            <x-icon name="mail" size="15" />
                            <span>Kirim Pesan Sekarang</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

@endsection

@push('scripts')
<script>
    function toggleFaq(el) {
        const item = el.closest('.faq-item');
        const ans = item.querySelector('.faq-answer');
        if (ans.style.display === 'none') {
            ans.style.display = 'block';
        } else {
            ans.style.display = 'none';
        }
    }
</script>
@endpush