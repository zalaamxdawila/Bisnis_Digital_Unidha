<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['group' => 'general', 'key' => 'site_name', 'value' => 'S1 Bisnis Digital UNIDHA', 'type' => 'text', 'label' => 'Nama Website', 'sort_order' => 1],
            ['group' => 'general', 'key' => 'site_tagline', 'value' => 'Program Studi S1 Bisnis Digital - Universitas Dharma Andalas', 'type' => 'text', 'label' => 'Tagline', 'sort_order' => 2],
            ['group' => 'general', 'key' => 'site_description', 'value' => 'Website resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA), Padang', 'type' => 'textarea', 'label' => 'Deskripsi Website', 'sort_order' => 3],
            ['group' => 'general', 'key' => 'site_logo', 'value' => null, 'type' => 'image', 'label' => 'Logo Website', 'sort_order' => 4],
            ['group' => 'general', 'key' => 'site_favicon', 'value' => null, 'type' => 'image', 'label' => 'Favicon', 'sort_order' => 5],

            // Theme colors
            ['group' => 'theme', 'key' => 'color_primary', 'value' => '#1b365d', 'type' => 'color', 'label' => 'Warna Utama', 'description' => 'Warna utama website (header, tombol, link)', 'sort_order' => 1],
            ['group' => 'theme', 'key' => 'color_secondary', 'value' => '#2c5282', 'type' => 'color', 'label' => 'Warna Sekunder', 'description' => 'Warna aksen pendukung', 'sort_order' => 2],
            ['group' => 'theme', 'key' => 'color_accent', 'value' => '#9a6b2f', 'type' => 'color', 'label' => 'Warna Aksen', 'description' => 'Warna sorotan (tombol CTA, badge)', 'sort_order' => 3],
            ['group' => 'theme', 'key' => 'color_bg', 'value' => '#f6f7f9', 'type' => 'color', 'label' => 'Warna Latar', 'sort_order' => 4],
            ['group' => 'theme', 'key' => 'color_text', 'value' => '#111827', 'type' => 'color', 'label' => 'Warna Teks', 'sort_order' => 5],
            ['group' => 'theme', 'key' => 'color_header_bg', 'value' => '#0f1e33', 'type' => 'color', 'label' => 'Warna Latar Header', 'sort_order' => 6],
            ['group' => 'theme', 'key' => 'color_header_text', 'value' => '#cbd5e1', 'type' => 'color', 'label' => 'Warna Teks Header', 'sort_order' => 7],
            ['group' => 'theme', 'key' => 'color_footer_bg', 'value' => '#0f1e33', 'type' => 'color', 'label' => 'Warna Latar Footer', 'sort_order' => 8],
            ['group' => 'theme', 'key' => 'color_footer_text', 'value' => '#94a3b8', 'type' => 'color', 'label' => 'Warna Teks Footer', 'sort_order' => 9],
            ['group' => 'theme', 'key' => 'font_heading', 'value' => 'Plus Jakarta Sans', 'type' => 'select', 'label' => 'Font Judul', 'sort_order' => 10],
            ['group' => 'theme', 'key' => 'font_body', 'value' => 'Inter', 'type' => 'select', 'label' => 'Font Isi', 'sort_order' => 11],

            // Hero
            ['group' => 'hero', 'key' => 'hero_title', 'value' => 'S1 Bisnis Digital', 'type' => 'text', 'label' => 'Judul Hero', 'sort_order' => 1],
            ['group' => 'hero', 'key' => 'hero_subtitle', 'value' => 'Universitas Dharma Andalas', 'type' => 'text', 'label' => 'Sub Judul Hero', 'sort_order' => 2],
            ['group' => 'hero', 'key' => 'hero_description', 'value' => 'Mempersiapkan lulusan yang kompeten di bidang bisnis digital, teknologi informasi, dan kewirausahaan digital untuk menghadapi era transformasi digital.', 'type' => 'textarea', 'label' => 'Deskripsi Hero', 'sort_order' => 3],
            ['group' => 'hero', 'key' => 'hero_image', 'value' => null, 'type' => 'image', 'label' => 'Gambar Hero', 'sort_order' => 4],
            ['group' => 'hero', 'key' => 'hero_cta_text', 'value' => 'Pelajari Lebih Lanjut', 'type' => 'text', 'label' => 'Teks Tombol CTA', 'sort_order' => 5],
            ['group' => 'hero', 'key' => 'hero_cta_url', 'value' => '/profil', 'type' => 'text', 'label' => 'URL Tombol CTA', 'sort_order' => 6],
            ['group' => 'hero', 'key' => 'hero_cta2_text', 'value' => 'Info Pendaftaran', 'type' => 'text', 'label' => 'Teks Tombol CTA 2', 'sort_order' => 7],
            ['group' => 'hero', 'key' => 'hero_cta2_url', 'value' => '/kontak', 'type' => 'text', 'label' => 'URL Tombol CTA 2', 'sort_order' => 8],

            // Contact
            ['group' => 'contact', 'key' => 'contact_address', 'value' => 'Jl. Universitas Dharma Andalas, Padang, Sumatera Barat', 'type' => 'textarea', 'label' => 'Alamat', 'sort_order' => 1],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => '', 'type' => 'text', 'label' => 'Telepon', 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => '', 'type' => 'text', 'label' => 'Email', 'sort_order' => 3],
            ['group' => 'contact', 'key' => 'contact_whatsapp', 'value' => '', 'type' => 'text', 'label' => 'WhatsApp', 'sort_order' => 4],
            ['group' => 'contact', 'key' => 'contact_maps_embed', 'value' => '', 'type' => 'textarea', 'label' => 'Google Maps Embed URL', 'sort_order' => 5],

            // Social
            ['group' => 'social', 'key' => 'social_instagram', 'value' => '', 'type' => 'text', 'label' => 'Instagram', 'sort_order' => 1],
            ['group' => 'social', 'key' => 'social_facebook', 'value' => '', 'type' => 'text', 'label' => 'Facebook', 'sort_order' => 2],
            ['group' => 'social', 'key' => 'social_youtube', 'value' => '', 'type' => 'text', 'label' => 'YouTube', 'sort_order' => 3],
            ['group' => 'social', 'key' => 'social_tiktok', 'value' => '', 'type' => 'text', 'label' => 'TikTok', 'sort_order' => 4],
            ['group' => 'social', 'key' => 'social_linkedin', 'value' => '', 'type' => 'text', 'label' => 'LinkedIn', 'sort_order' => 5],

            // SEO
            ['group' => 'seo', 'key' => 'seo_title', 'value' => 'S1 Bisnis Digital - Universitas Dharma Andalas', 'type' => 'text', 'label' => 'Judul SEO Default', 'sort_order' => 1],
            ['group' => 'seo', 'key' => 'seo_description', 'value' => 'Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA) Padang - Mencetak lulusan kompeten di bidang bisnis digital dan teknologi.', 'type' => 'textarea', 'label' => 'Deskripsi SEO Default', 'sort_order' => 2],
            ['group' => 'seo', 'key' => 'seo_keywords', 'value' => 'bisnis digital, unidha, universitas dharma andalas, prodi bisnis digital, kuliah padang', 'type' => 'text', 'label' => 'Keywords SEO', 'sort_order' => 3],

            // Profil Prodi
            ['group' => 'profil', 'key' => 'profil_tentang', 'value' => '', 'type' => 'textarea', 'label' => 'Tentang Program Studi', 'description' => 'Isi melalui CMS sesuai data resmi', 'sort_order' => 1],
            ['group' => 'profil', 'key' => 'profil_visi', 'value' => '', 'type' => 'textarea', 'label' => 'Visi', 'description' => 'Isi melalui CMS sesuai data resmi', 'sort_order' => 2],
            ['group' => 'profil', 'key' => 'profil_misi', 'value' => '', 'type' => 'textarea', 'label' => 'Misi', 'description' => 'Pisahkan tiap poin misi dengan baris baru. Isi melalui CMS sesuai data resmi.', 'sort_order' => 3],
            ['group' => 'profil', 'key' => 'profil_tujuan', 'value' => '', 'type' => 'textarea', 'label' => 'Tujuan Pendidikan', 'sort_order' => 4],
            ['group' => 'profil', 'key' => 'profil_lulusan', 'value' => '', 'type' => 'textarea', 'label' => 'Profil Lulusan', 'sort_order' => 5],
            ['group' => 'profil', 'key' => 'profil_akreditasi', 'value' => '', 'type' => 'text', 'label' => 'Akreditasi', 'description' => 'Isi sesuai bukti resmi. Kosongkan jika belum terverifikasi.', 'sort_order' => 6],
            ['group' => 'profil', 'key' => 'profil_sejarah', 'value' => '', 'type' => 'textarea', 'label' => 'Sejarah Program Studi', 'sort_order' => 7],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
