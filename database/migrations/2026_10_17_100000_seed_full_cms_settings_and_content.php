<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;
use App\Models\Fasilitas;
use App\Models\Faq;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use App\Models\Alumni;
use App\Models\Category;

return new class extends Migration
{
    public function up(): void
    {
        // ─── 1. Comprehensive Settings ─────────────────────────────────────
        $defaultSettings = [
            // General / Identitas
            ['group' => 'general', 'key' => 'site_name', 'value' => 'S1 Bisnis Digital UNIDHA', 'type' => 'text', 'label' => 'Nama Website / Judul Utama', 'sort_order' => 1],
            ['group' => 'general', 'key' => 'prodi_name', 'value' => 'S1 Bisnis Digital', 'type' => 'text', 'label' => 'Nama Program Studi', 'sort_order' => 2],
            ['group' => 'general', 'key' => 'fakultas_name', 'value' => 'Fakultas Ekonomi dan Bisnis', 'type' => 'text', 'label' => 'Nama Fakultas', 'sort_order' => 3],
            ['group' => 'general', 'key' => 'universitas_name', 'value' => 'Universitas Dharma Andalas (UNIDHA)', 'type' => 'text', 'label' => 'Nama Universitas', 'sort_order' => 4],
            ['group' => 'general', 'key' => 'jenjang', 'value' => 'Strata 1 (S1)', 'type' => 'text', 'label' => 'Jenjang Pendidikan', 'sort_order' => 5],
            ['group' => 'general', 'key' => 'gelar_lulusan', 'value' => 'Sarjana Bisnis Digital (S.Bns.)', 'type' => 'text', 'label' => 'Gelar Lulusan', 'sort_order' => 6],
            ['group' => 'general', 'key' => 'profil_akreditasi', 'value' => 'Akreditasi BAN-PT / LAMEMBA', 'type' => 'text', 'label' => 'Status Akreditasi', 'sort_order' => 7],
            ['group' => 'general', 'key' => 'sk_pendirian', 'value' => 'Keputusan Mendikbudristek RI', 'type' => 'text', 'label' => 'SK Izin Operasional / Pendirian', 'sort_order' => 8],
            ['group' => 'general', 'key' => 'site_tagline', 'value' => 'Mencetak Inovator & Technopreneur Unggul di Era Digital', 'type' => 'text', 'label' => 'Tagline Website', 'sort_order' => 9],
            ['group' => 'general', 'key' => 'site_description', 'value' => 'Website resmi Program Studi S1 Bisnis Digital, Fakultas Ekonomi dan Bisnis, Universitas Dharma Andalas (UNIDHA), Padang, Sumatera Barat.', 'type' => 'textarea', 'label' => 'Deskripsi Singkat', 'sort_order' => 10],
            ['group' => 'general', 'key' => 'site_logo', 'value' => null, 'type' => 'image', 'label' => 'Logo Website', 'sort_order' => 11],
            ['group' => 'general', 'key' => 'site_favicon', 'value' => null, 'type' => 'image', 'label' => 'Favicon Website', 'sort_order' => 12],
            ['group' => 'general', 'key' => 'footer_copyright', 'value' => 'S1 Bisnis Digital Universitas Dharma Andalas. All Rights Reserved.', 'type' => 'text', 'label' => 'Teks Hak Cipta Footer', 'sort_order' => 13],

            // Theme & Tampilan
            ['group' => 'theme', 'key' => 'color_primary', 'value' => '#0f766e', 'type' => 'color', 'label' => 'Warna Utama (Primary)', 'sort_order' => 1],
            ['group' => 'theme', 'key' => 'color_primary_hover', 'value' => '#0d655f', 'type' => 'color', 'label' => 'Warna Utama Hover', 'sort_order' => 2],
            ['group' => 'theme', 'key' => 'color_secondary', 'value' => '#0284c7', 'type' => 'color', 'label' => 'Warna Sekunder (Aksen Biru)', 'sort_order' => 3],
            ['group' => 'theme', 'key' => 'color_accent', 'value' => '#f59e0b', 'type' => 'color', 'label' => 'Warna Aksen Sorotan (Amber)', 'sort_order' => 4],
            ['group' => 'theme', 'key' => 'color_bg', 'value' => '#f0f4f8', 'type' => 'color', 'label' => 'Warna Latar Belakang (Body Background)', 'sort_order' => 5],
            ['group' => 'theme', 'key' => 'color_surface', 'value' => '#ffffff', 'type' => 'color', 'label' => 'Warna Kartu & Permukaan (Surface)', 'sort_order' => 6],
            ['group' => 'theme', 'key' => 'color_text', 'value' => '#1e293b', 'type' => 'color', 'label' => 'Warna Teks Utama', 'sort_order' => 7],
            ['group' => 'theme', 'key' => 'color_text_muted', 'value' => '#64748b', 'type' => 'color', 'label' => 'Warna Teks Redup (Muted Text)', 'sort_order' => 8],
            ['group' => 'theme', 'key' => 'color_header_bg', 'value' => '#0f172a', 'type' => 'color', 'label' => 'Warna Latar Topbar', 'sort_order' => 9],
            ['group' => 'theme', 'key' => 'color_header_text', 'value' => '#94a3b8', 'type' => 'color', 'label' => 'Warna Teks Topbar', 'sort_order' => 10],
            ['group' => 'theme', 'key' => 'color_footer_bg', 'value' => '#0f172a', 'type' => 'color', 'label' => 'Warna Latar Footer', 'sort_order' => 11],
            ['group' => 'theme', 'key' => 'color_footer_text', 'value' => '#94a3b8', 'type' => 'color', 'label' => 'Warna Teks Footer', 'sort_order' => 12],
            ['group' => 'theme', 'key' => 'color_btn_primary', 'value' => '#0f766e', 'type' => 'color', 'label' => 'Warna Tombol Utama', 'sort_order' => 13],
            ['group' => 'theme', 'key' => 'color_btn_text', 'value' => '#ffffff', 'type' => 'color', 'label' => 'Warna Teks Tombol Utama', 'sort_order' => 14],
            ['group' => 'theme', 'key' => 'font_heading', 'value' => 'Plus Jakarta Sans', 'type' => 'select', 'label' => 'Font Judul (Heading Font)', 'sort_order' => 15],
            ['group' => 'theme', 'key' => 'font_body', 'value' => 'Inter', 'type' => 'select', 'label' => 'Font Isi (Body Font)', 'sort_order' => 16],
            ['group' => 'theme', 'key' => 'border_radius', 'value' => '14px', 'type' => 'text', 'label' => 'Radius Sudut Kartu (cth: 14px)', 'sort_order' => 17],

            // Homepage & Section Controls
            ['group' => 'hero', 'key' => 'section_hero_active', 'value' => '1', 'type' => 'select', 'label' => 'Status Bagian Hero (1: Aktif, 0: Nonaktif)', 'sort_order' => 1],
            ['group' => 'hero', 'key' => 'hero_badge', 'value' => 'Penerimaan Mahasiswa Baru 2026/2027', 'type' => 'text', 'label' => 'Hero Badge / Tag Atas', 'sort_order' => 2],
            ['group' => 'hero', 'key' => 'hero_title', 'value' => 'Wujudkan Masa Depan', 'type' => 'text', 'label' => 'Judul Hero Baris 1', 'sort_order' => 3],
            ['group' => 'hero', 'key' => 'hero_title_highlight', 'value' => 'Bisnis & Teknologi Digital Bersama UNIDHA', 'type' => 'text', 'label' => 'Judul Hero Highlight Gradasi', 'sort_order' => 4],
            ['group' => 'hero', 'key' => 'hero_description', 'value' => 'Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA) mencetak lulusan berdaya saing global yang menguasai technopreneurship, e-commerce, digital marketing, data analytics, dan inovasi fintech.', 'type' => 'textarea', 'label' => 'Deskripsi Hero', 'sort_order' => 5],
            ['group' => 'hero', 'key' => 'hero_image', 'value' => null, 'type' => 'image', 'label' => 'Gambar Hero (Opsional)', 'sort_order' => 6],
            ['group' => 'hero', 'key' => 'hero_cta_text', 'value' => 'Konsultasi PMB Online', 'type' => 'text', 'label' => 'Teks Tombol Utama Hero', 'sort_order' => 7],
            ['group' => 'hero', 'key' => 'hero_cta_url', 'value' => '/kontak', 'type' => 'text', 'label' => 'URL Tombol Utama Hero', 'sort_order' => 8],
            ['group' => 'hero', 'key' => 'hero_cta2_text', 'value' => 'Pelajari Program Studi', 'type' => 'text', 'label' => 'Teks Tombol Sekunder Hero', 'sort_order' => 9],
            ['group' => 'hero', 'key' => 'hero_cta2_url', 'value' => '/profil', 'type' => 'text', 'label' => 'URL Tombol Sekunder Hero', 'sort_order' => 10],

            // Hero Stats
            ['group' => 'hero', 'key' => 'hero_stat1_number', 'value' => '144', 'type' => 'text', 'label' => 'Statistik 1 - Angka', 'sort_order' => 11],
            ['group' => 'hero', 'key' => 'hero_stat1_label', 'value' => 'SKS Masa Studi', 'type' => 'text', 'label' => 'Statistik 1 - Label', 'sort_order' => 12],
            ['group' => 'hero', 'key' => 'hero_stat2_number', 'value' => '100%', 'type' => 'text', 'label' => 'Statistik 2 - Angka', 'sort_order' => 13],
            ['group' => 'hero', 'key' => 'hero_stat2_label', 'value' => 'Dosen S2/S3 & Praktisi', 'type' => 'text', 'label' => 'Statistik 2 - Label', 'sort_order' => 14],
            ['group' => 'hero', 'key' => 'hero_stat3_number', 'value' => '15+', 'type' => 'text', 'label' => 'Statistik 3 - Angka', 'sort_order' => 15],
            ['group' => 'hero', 'key' => 'hero_stat3_label', 'value' => 'Mitra Industri & Startup', 'type' => 'text', 'label' => 'Statistik 3 - Label', 'sort_order' => 16],
            ['group' => 'hero', 'key' => 'hero_stat4_number', 'value' => 'S.Bns', 'type' => 'text', 'label' => 'Statistik 4 - Angka', 'sort_order' => 17],
            ['group' => 'hero', 'key' => 'hero_stat4_label', 'value' => 'Gelar Sarjana Resmi', 'type' => 'text', 'label' => 'Statistik 4 - Label', 'sort_order' => 18],

            // Hero Pillars
            ['group' => 'hero', 'key' => 'hero_pillar1_title', 'value' => 'Digital Business & Technopreneurship', 'type' => 'text', 'label' => 'Pilar 1 - Judul', 'sort_order' => 19],
            ['group' => 'hero', 'key' => 'hero_pillar1_desc', 'value' => 'Inkubasi startup digital, venture builder, dan manajemen model bisnis modern.', 'type' => 'textarea', 'label' => 'Pilar 1 - Deskripsi', 'sort_order' => 20],
            ['group' => 'hero', 'key' => 'hero_pillar2_title', 'value' => 'Data Analytics & Business Intelligence', 'type' => 'text', 'label' => 'Pilar 2 - Judul', 'sort_order' => 21],
            ['group' => 'hero', 'key' => 'hero_pillar2_desc', 'value' => 'Pengambilan keputusan bisnis berbasis data besar, machine learning, dan metrik analitika.', 'type' => 'textarea', 'label' => 'Pilar 2 - Deskripsi', 'sort_order' => 22],
            ['group' => 'hero', 'key' => 'hero_pillar3_title', 'value' => 'Omnichannel Marketing & E-Commerce', 'type' => 'text', 'label' => 'Pilar 3 - Judul', 'sort_order' => 23],
            ['group' => 'hero', 'key' => 'hero_pillar3_desc', 'value' => 'Strategi pertumbuhan digital marketing, supply chain e-commerce, dan marketplace.', 'type' => 'textarea', 'label' => 'Pilar 3 - Deskripsi', 'sort_order' => 24],

            // Sections On/Off & Headers
            ['group' => 'hero', 'key' => 'section_tentang_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Tentang / Visi Misi (1: Aktif, 0: Nonaktif)', 'sort_order' => 25],
            ['group' => 'hero', 'key' => 'section_tentang_tag', 'value' => 'Profil Program Studi', 'type' => 'text', 'label' => 'Section Tentang - Tag', 'sort_order' => 26],
            ['group' => 'hero', 'key' => 'section_tentang_title', 'value' => 'Mendidik Pemimpin Transformasi Digital Masa Depan', 'type' => 'text', 'label' => 'Section Tentang - Judul', 'sort_order' => 27],
            ['group' => 'hero', 'key' => 'section_tentang_desc', 'value' => 'Fakultas Ekonomi dan Bisnis Universitas Dharma Andalas menghadirkan S1 Bisnis Digital sebagai respons terhadap revolusi digital dan kebutuhan tenaga profesional yang menjembatani bisnis strategis dan kecanggihan teknologi.', 'type' => 'textarea', 'label' => 'Section Tentang - Subtitle', 'sort_order' => 28],

            ['group' => 'hero', 'key' => 'section_prospek_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Prospek Karir (1: Aktif, 0: Nonaktif)', 'sort_order' => 29],
            ['group' => 'hero', 'key' => 'section_prospek_tag', 'value' => 'Peluang Karir', 'type' => 'text', 'label' => 'Section Prospek - Tag', 'sort_order' => 30],
            ['group' => 'hero', 'key' => 'section_prospek_title', 'value' => 'Profesi Strategis Lulusan S1 Bisnis Digital', 'type' => 'text', 'label' => 'Section Prospek - Judul', 'sort_order' => 31],
            ['group' => 'hero', 'key' => 'section_prospek_desc', 'value' => 'Kombinasi literasi bisnis dan teknologi mempersiapkan lulusan untuk menempati posisi bergengsi di unicorn, korporasi multinasional, BUMN, perbankan, maupun merintis usaha mandiri.', 'type' => 'textarea', 'label' => 'Section Prospek - Subtitle', 'sort_order' => 32],

            ['group' => 'hero', 'key' => 'section_kurikulum_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Kurikulum (1: Aktif, 0: Nonaktif)', 'sort_order' => 33],
            ['group' => 'hero', 'key' => 'section_kurikulum_tag', 'value' => 'Kurikulum Unggulan', 'type' => 'text', 'label' => 'Section Kurikulum - Tag', 'sort_order' => 34],
            ['group' => 'hero', 'key' => 'section_kurikulum_title', 'value' => 'Struktur Kompetensi Siap Kerja', 'type' => 'text', 'label' => 'Section Kurikulum - Judul', 'sort_order' => 35],
            ['group' => 'hero', 'key' => 'section_kurikulum_desc', 'value' => 'Dirancang bersama asosiasi profesi dan praktisi industri teknologi dengan program Merdeka Belajar Kampus Merdeka (MBKM), magang bersertifikat, dan sertifikasi keahlian.', 'type' => 'textarea', 'label' => 'Section Kurikulum - Subtitle', 'sort_order' => 36],

            ['group' => 'hero', 'key' => 'section_berita_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Berita & Agenda (1: Aktif, 0: Nonaktif)', 'sort_order' => 37],
            ['group' => 'hero', 'key' => 'section_berita_tag', 'value' => 'Warta & Informasi', 'type' => 'text', 'label' => 'Section Berita - Tag', 'sort_order' => 38],
            ['group' => 'hero', 'key' => 'section_berita_title', 'value' => 'Kabar Terbaru & Agenda Akademik', 'type' => 'text', 'label' => 'Section Berita - Judul', 'sort_order' => 39],
            ['group' => 'hero', 'key' => 'section_berita_desc', 'value' => 'Aktivitas akademik, seminar nasional, kompetisi mahasiswa, dan wawasan perkembangan bisnis digital terkini di UNIDHA.', 'type' => 'textarea', 'label' => 'Section Berita - Subtitle', 'sort_order' => 40],

            ['group' => 'hero', 'key' => 'section_dosen_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Dosen (1: Aktif, 0: Nonaktif)', 'sort_order' => 41],
            ['group' => 'hero', 'key' => 'section_dosen_tag', 'value' => 'Dosen & Mentor', 'type' => 'text', 'label' => 'Section Dosen - Tag', 'sort_order' => 42],
            ['group' => 'hero', 'key' => 'section_dosen_title', 'value' => 'Didampingi Dosen Berpengalaman & Praktisi', 'type' => 'text', 'label' => 'Section Dosen - Judul', 'sort_order' => 43],
            ['group' => 'hero', 'key' => 'section_dosen_desc', 'value' => 'Tenaga pendidik S1 Bisnis Digital UNIDHA berpendidikan magister dan doktor dari perguruan tinggi terkemuka dengan rekam jejak riset serta pengalaman industri riil.', 'type' => 'textarea', 'label' => 'Section Dosen - Subtitle', 'sort_order' => 44],

            ['group' => 'hero', 'key' => 'section_fasilitas_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Fasilitas (1: Aktif, 0: Nonaktif)', 'sort_order' => 45],
            ['group' => 'hero', 'key' => 'section_fasilitas_tag', 'value' => 'Sarana & Prasarana', 'type' => 'text', 'label' => 'Section Fasilitas - Tag', 'sort_order' => 46],
            ['group' => 'hero', 'key' => 'section_fasilitas_title', 'value' => 'Fasilitas Modern Penunjang Praktik', 'type' => 'text', 'label' => 'Section Fasilitas - Judul', 'sort_order' => 47],
            ['group' => 'hero', 'key' => 'section_fasilitas_desc', 'value' => 'Laboratorium komputasi, studio kreatif, ruang inkubator bisnis, dan infrastruktur internet berkecepatan tinggi untuk menunjang pengalaman belajar yang optimal.', 'type' => 'textarea', 'label' => 'Section Fasilitas - Subtitle', 'sort_order' => 48],

            ['group' => 'hero', 'key' => 'section_faq_active', 'value' => '1', 'type' => 'select', 'label' => 'Section FAQ (1: Aktif, 0: Nonaktif)', 'sort_order' => 49],
            ['group' => 'hero', 'key' => 'section_faq_tag', 'value' => 'Informasi Pendaftaran', 'type' => 'text', 'label' => 'Section FAQ - Tag', 'sort_order' => 50],
            ['group' => 'hero', 'key' => 'section_faq_title', 'value' => 'Pertanyaan yang Sering Diajukan', 'type' => 'text', 'label' => 'Section FAQ - Judul', 'sort_order' => 51],
            ['group' => 'hero', 'key' => 'section_faq_desc', 'value' => 'Temukan jawaban cepat seputar pendaftaran, prospek, beasiswa, dan perkuliahan di S1 Bisnis Digital UNIDHA.', 'type' => 'textarea', 'label' => 'Section FAQ - Subtitle', 'sort_order' => 52],

            ['group' => 'hero', 'key' => 'section_contact_active', 'value' => '1', 'type' => 'select', 'label' => 'Section Kontak (1: Aktif, 0: Nonaktif)', 'sort_order' => 53],
            ['group' => 'hero', 'key' => 'section_contact_tag', 'value' => 'Layanan Informasi', 'type' => 'text', 'label' => 'Section Kontak - Tag', 'sort_order' => 54],
            ['group' => 'hero', 'key' => 'section_contact_title', 'value' => 'Hubungi Kami & Konsultasi Perkuliahan', 'type' => 'text', 'label' => 'Section Kontak - Judul', 'sort_order' => 55],
            ['group' => 'hero', 'key' => 'section_contact_desc', 'value' => 'Kirimkan pesan atau konsultasikan jalur masuk Anda langsung kepada tim Program Studi S1 Bisnis Digital UNIDHA.', 'type' => 'textarea', 'label' => 'Section Kontak - Subtitle', 'sort_order' => 56],

            // Profil & Akademik
            ['group' => 'profil', 'key' => 'profil_tentang', 'value' => 'Program Studi S1 Bisnis Digital Fakultas Ekonomi dan Bisnis Universitas Dharma Andalas (UNIDHA) didirikan untuk menjawab akselerasi ekonomi digital di Indonesia. Kurikulum didesain komprehensif memadukan keilmuan manajemen bisnis modern dengan penguasaan teknologi terapan, analitika data, dan technopreneurship.', 'type' => 'textarea', 'label' => 'Tentang Program Studi', 'sort_order' => 1],
            ['group' => 'profil', 'key' => 'profil_visi', 'value' => 'Menjadi Program Studi S1 Bisnis Digital yang unggul, inovatif, dan berdaya saing nasional dalam pengembangan bisnis berbasis teknologi digital pada tahun 2030.', 'type' => 'textarea', 'label' => 'Visi Program Studi', 'sort_order' => 2],
            ['group' => 'profil', 'key' => 'profil_misi', 'value' => "Menyelenggarakan pendidikan sarjana bisnis digital berkualitas tinggi dengan kurikulum berbasis capaian (OBE).\nMelaksanakan riset terapan di bidang ekonomi digital, pemasaran analitis, dan sistem fintech.\nMendorong pemberdayaan UMKM lokal melalui implementasi teknologi dan pemasaran digital terintegrasi.", 'type' => 'textarea', 'label' => 'Misi Program Studi (1 baris per poin)', 'sort_order' => 3],
            ['group' => 'profil', 'key' => 'profil_tujuan', 'value' => "Menghasilkan sarjana bisnis digital yang profesional, beretika, dan memiliki jiwa technopreneurship.\nMenghasilkan produk riset terapan yang dapat dihilirisasi ke dunia usaha dan industri.\nMewujudkan kemitraan kolaboratif dengan berbagai startup, unicorn, dan institusi nasional.", 'type' => 'textarea', 'label' => 'Tujuan Pendidikan', 'sort_order' => 4],
            ['group' => 'profil', 'key' => 'profil_lulusan', 'value' => "Digital Business Specialist\nGrowth & Performance Marketer\nTechnopreneur & Startup Founder\nData & Business Analyst\nE-Commerce & Supply Chain Manager\nFintech & Product Specialist", 'type' => 'textarea', 'label' => 'Profil dan Prospek Lulusan', 'sort_order' => 5],
            ['group' => 'profil', 'key' => 'profil_sejarah', 'value' => 'Program Studi S1 Bisnis Digital Universitas Dharma Andalas berdiri secara resmi sebagai pelopor pendidikan tinggi bisnis digital di Sumatera Barat, melayani generasi muda yang ingin menjadi inovator dan wirausahawan digital berdaya saing global.', 'type' => 'textarea', 'label' => 'Sejarah Singkat Prodi', 'sort_order' => 6],
            ['group' => 'profil', 'key' => 'kalender_akademik_desc', 'value' => 'Kalender Akademik Universitas Dharma Andalas Tahun Akademik 2026/2027 memuat jadwal perkuliahan, KRS, Ujian Tengah Semester (UTS), Ujian Akhir Semester (UAS), libur akademik, serta pelaksanaan yudisium dan wisuda.', 'type' => 'textarea', 'label' => 'Keterangan Kalender Akademik', 'sort_order' => 7],

            // Kontak & Medsos
            ['group' => 'contact', 'key' => 'contact_address', 'value' => 'Jl. Simpang Haru / Sawahan, Kota Padang, Sumatera Barat 25121', 'type' => 'textarea', 'label' => 'Alamat Kampus', 'sort_order' => 1],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => '(0751) 123456', 'type' => 'text', 'label' => 'Nomor Telepon Kantor', 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'bisnisdigital@unidha.ac.id', 'type' => 'text', 'label' => 'Alamat Email Resmi', 'sort_order' => 3],
            ['group' => 'contact', 'key' => 'contact_whatsapp', 'value' => '+62 812-3456-7890', 'type' => 'text', 'label' => 'Nomor WhatsApp Layanan PMB', 'sort_order' => 4],
            ['group' => 'contact', 'key' => 'contact_hours', 'value' => 'Senin - Sabtu: 08:00 - 16:00 WIB', 'type' => 'text', 'label' => 'Jam Operasional Sekretariat', 'sort_order' => 5],
            ['group' => 'contact', 'key' => 'contact_maps_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2882898492066!2d100.370000!3d-0.940000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwNTYnMjQuMCJTIDEwMMKwMjInMTIuMCJF!5e0!3m2!1sen!2sid!4v1600000000000!5m2!1sen!2sid', 'type' => 'textarea', 'label' => 'Google Maps Embed URL', 'sort_order' => 6],
            ['group' => 'contact', 'key' => 'social_instagram', 'value' => 'https://instagram.com/bisnisdigital_unidha', 'type' => 'text', 'label' => 'URL Instagram', 'sort_order' => 7],
            ['group' => 'contact', 'key' => 'social_facebook', 'value' => 'https://facebook.com/bisnisdigitalunidha', 'type' => 'text', 'label' => 'URL Facebook', 'sort_order' => 8],
            ['group' => 'contact', 'key' => 'social_youtube', 'value' => 'https://youtube.com/@unidha_official', 'type' => 'text', 'label' => 'URL YouTube', 'sort_order' => 9],
            ['group' => 'contact', 'key' => 'social_tiktok', 'value' => 'https://tiktok.com/@bisnisdigitalunidha', 'type' => 'text', 'label' => 'URL TikTok', 'sort_order' => 10],
            ['group' => 'contact', 'key' => 'social_linkedin', 'value' => 'https://linkedin.com/school/unidha', 'type' => 'text', 'label' => 'URL LinkedIn', 'sort_order' => 11],

            // SEO & Metadata
            ['group' => 'seo', 'key' => 'seo_title', 'value' => 'S1 Bisnis Digital UNIDHA — Universitas Dharma Andalas Padang', 'type' => 'text', 'label' => 'Judul SEO Default', 'sort_order' => 1],
            ['group' => 'seo', 'key' => 'seo_description', 'value' => 'Website Resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA), Padang, Sumatera Barat. Mencetak talenta unggul dan inovator bisnis digital di era transformasi teknologi.', 'type' => 'textarea', 'label' => 'Deskripsi Meta SEO', 'sort_order' => 2],
            ['group' => 'seo', 'key' => 'seo_keywords', 'value' => 'bisnis digital, s1 bisnis digital, unidha, universitas dharma andalas, kuliah padang, technopreneurship, pmb unidha, digital marketing, data analytics', 'type' => 'text', 'label' => 'Kata Kunci (Keywords) SEO', 'sort_order' => 3],
            ['group' => 'seo', 'key' => 'seo_author', 'value' => 'Program Studi S1 Bisnis Digital UNIDHA', 'type' => 'text', 'label' => 'Author / Penerbit', 'sort_order' => 4],
        ];

        foreach ($defaultSettings as $s) {
            $existing = Setting::where('key', $s['key'])->first();
            if (!$existing) {
                Setting::create($s);
            } else {
                // If setting exists but value is empty and we have a default value, fill it
                if (empty($existing->value) && !empty($s['value'])) {
                    $existing->value = $s['value'];
                }
                $existing->label = $s['label'];
                $existing->group = $s['group'];
                $existing->type = $s['type'];
                $existing->sort_order = $s['sort_order'];
                $existing->save();
            }
        }

        // ─── 2. Seed Initial Categories if empty ───────────────────────────
        if (Category::count() === 0) {
            Category::create(['name' => 'Akademik', 'slug' => 'akademik', 'type' => 'berita', 'sort_order' => 1]);
            Category::create(['name' => 'Prestasi', 'slug' => 'prestasi', 'type' => 'berita', 'sort_order' => 2]);
            Category::create(['name' => 'Kemitraan', 'slug' => 'kemitraan', 'type' => 'berita', 'sort_order' => 3]);
            Category::create(['name' => 'Kegiatan Mahasiswa', 'slug' => 'kegiatan-mahasiswa', 'type' => 'agenda', 'sort_order' => 4]);
            Category::create(['name' => 'Pengumuman Resmi', 'slug' => 'pengumuman-resmi', 'type' => 'pengumuman', 'sort_order' => 5]);
            Category::create(['name' => 'Dokumentasi Kampus', 'slug' => 'dokumentasi-kampus', 'type' => 'galeri', 'sort_order' => 6]);
        }

        // ─── 3. Seed Initial Fasilitas if empty ────────────────────────────
        if (Fasilitas::count() === 0) {
            $fasilitas = [
                [
                    'nama' => 'Laboratorium Komputer & Data Analytics',
                    'deskripsi' => 'Dilengkapi perangkat komputer spesifikasi tinggi dan software analisis data bisnis seperti Tableau, Power BI, Python, serta R Studio.',
                    'ikon' => 'building',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'nama' => 'Creative Content & Media Studio',
                    'deskripsi' => 'Studio produksi multimedia interaktif, podcasting room, fotografi produk e-commerce, dan live-streaming penjualan digital.',
                    'ikon' => 'image',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'nama' => 'Coworking Space & Inkubator Bisnis',
                    'deskripsi' => 'Ruang kolaboratif modern untuk mentoring startup mahasiswa, business pitching, dan sinergi bersama mentor praktisi industri.',
                    'ikon' => 'users',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'nama' => 'Perpustakaan Digital (E-Library)',
                    'deskripsi' => 'Akses terpadu ribuan jurnal ilmiah bereputasi (Scopus, IEEE, ProQuest) serta e-book teks bisnis digital mutakhir.',
                    'ikon' => 'book-open',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
            ];
            foreach ($fasilitas as $f) {
                Fasilitas::create($f);
            }
        }

        // ─── 4. Seed Initial FAQs if empty ─────────────────────────────────
        if (Faq::count() === 0) {
            $faqs = [
                [
                    'pertanyaan' => 'Apakah lulusan jurusan IPA, IPS, maupun SMK bisa mendaftar?',
                    'jawaban' => 'Ya, Program Studi S1 Bisnis Digital UNIDHA menerima lulusan SMA/MA (semua jurusan IPA/IPS/Bahasa) serta SMK (semua bidang keahlian). Pembelajaran dimulai dari fondasi dasar dengan pendampingan intensif.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'pertanyaan' => 'Apakah tersedia program beasiswa untuk mahasiswa baru?',
                    'jawaban' => 'Tersedia berbagai skema beasiswa, antara lain KIP-Kuliah Kemendikbudristek, Beasiswa Prestasi Akademik/Non-Akademik UNIDHA, serta beasiswa dari mitra industri dan yayasan.',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'pertanyaan' => 'Apa gelar sarjana yang diperoleh setelah lulus?',
                    'jawaban' => 'Lulusan S1 Bisnis Digital memperoleh gelar akademik resmi Sarjana Bisnis Digital (S.Bns.) dengan sertifikat kompetensi profesi terakreditasi BNSP.',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'pertanyaan' => 'Apakah ada program magang industri bersertifikat?',
                    'jawaban' => 'Ya, mahasiswa berkesempatan mengikuti program Magang dan Studi Independen Bersertifikat (MSIB) Kampus Merdeka di perusahaan teknologi nasional, perbankan, dan e-commerce mitra.',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
            ];
            foreach ($faqs as $fq) {
                Faq::create($fq);
            }
        }

        // ─── 5. Seed Initial Kurikulum if empty ────────────────────────────
        if (Kurikulum::count() === 0) {
            $kurikulum = Kurikulum::create([
                'tahun_kurikulum' => '2024/2025',
                'nama' => 'Kurikulum Berbasis OBE (Outcome-Based Education) & MBKM',
                'deskripsi' => 'Kurikulum S1 Bisnis Digital dirancang adaptif terhadap dinamika transformasi digital dengan total beban studi 144 SKS yang ditempuh dalam 8 semester.',
                'is_active' => true,
            ]);

            $mataKuliah = [
                ['kode' => 'BD101', 'nama' => 'Pengantar Bisnis Digital', 'sks' => 3, 'semester' => 1, 'jenis' => 'wajib'],
                ['kode' => 'BD102', 'nama' => 'Algoritma & Logika Pemrograman', 'sks' => 3, 'semester' => 1, 'jenis' => 'wajib'],
                ['kode' => 'BD103', 'nama' => 'Matematika Bisnis & Ekonomi', 'sks' => 3, 'semester' => 1, 'jenis' => 'wajib'],
                ['kode' => 'BD104', 'nama' => 'Pengantar Manajemen & Organisasi', 'sks' => 3, 'semester' => 1, 'jenis' => 'wajib'],
                ['kode' => 'BD201', 'nama' => 'Arsitektur E-Commerce & Marketplace', 'sks' => 3, 'semester' => 2, 'jenis' => 'wajib'],
                ['kode' => 'BD202', 'nama' => 'Basis Data & SQL Bisnis', 'sks' => 3, 'semester' => 2, 'jenis' => 'wajib'],
                ['kode' => 'BD203', 'nama' => 'Digital Marketing & Content Strategy', 'sks' => 3, 'semester' => 2, 'jenis' => 'wajib'],
                ['kode' => 'BD301', 'nama' => 'UI/UX Design & User Experience', 'sks' => 3, 'semester' => 3, 'jenis' => 'wajib'],
                ['kode' => 'BD302', 'nama' => 'Business Analytics & Data Mining', 'sks' => 3, 'semester' => 3, 'jenis' => 'wajib'],
                ['kode' => 'BD401', 'nama' => 'Financial Technology (FinTech)', 'sks' => 3, 'semester' => 4, 'jenis' => 'wajib'],
                ['kode' => 'BD402', 'nama' => 'Technopreneurship & Startup Lab', 'sks' => 3, 'semester' => 4, 'jenis' => 'wajib'],
                ['kode' => 'BD501', 'nama' => 'Magang Industri / MBKM Bersertifikat', 'sks' => 20, 'semester' => 6, 'jenis' => 'wajib'],
                ['kode' => 'BD601', 'nama' => 'Skripsi / Proyek Akhir Rancang Bangun Startup', 'sks' => 6, 'semester' => 8, 'jenis' => 'wajib'],
            ];

            foreach ($mataKuliah as $mk) {
                $mk['kurikulum_id'] = $kurikulum->id;
                MataKuliah::create($mk);
            }
        }

        // ─── 6. Seed Initial Alumni if empty ───────────────────────────────
        if (Alumni::count() === 0) {
            $alumni = [
                [
                    'nama' => 'Fauzan Ramadhan, S.Bns.',
                    'angkatan' => '2022',
                    'pekerjaan' => 'Digital Growth Specialist',
                    'perusahaan' => 'PT Tokopedia Nusantara',
                    'testimoni' => 'Belajar di Bisnis Digital UNIDHA membuka wawasan saya tentang bagaimana teknologi memicu lompatan bisnis. Kurikulum praktis dan bimbingan dosen sangat aplikatif.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'nama' => 'Nabila Putri, S.Bns.',
                    'angkatan' => '2022',
                    'pekerjaan' => 'Founder & CEO',
                    'perusahaan' => 'RasaMinang Digital Hub',
                    'testimoni' => 'Inkubator bisnis UNIDHA membantu saya membangun startup agregator produk UMKM kuliner Sumatera Barat hingga mendapatkan pendanaan awal.',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
            ];
            foreach ($alumni as $al) {
                Alumni::create($al);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
