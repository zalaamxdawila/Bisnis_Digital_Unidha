<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;

return new class extends Migration
{
    public function up(): void
    {
        $himbigSettings = [
            [
                'group' => 'himbig',
                'key' => 'himbig_org_name',
                'value' => 'HIMBIG — Himpunan Mahasiswa Bisnis Digital',
                'type' => 'text',
                'label' => 'Nama Organisasi',
                'description' => 'Nama resmi himpunan mahasiswa yang ditampilkan pada halaman publik.',
                'sort_order' => 1,
            ],
            [
                'group' => 'himbig',
                'key' => 'himbig_description',
                'value' => 'Organisasi kemahasiswaan tingkat program studi yang menaungi seluruh mahasiswa S1 Bisnis Digital Universitas Dharma Andalas.',
                'type' => 'textarea',
                'label' => 'Deskripsi Singkat Organisasi',
                'description' => 'Deskripsi profil organisasi yang ditampilkan di halaman HIMBIG.',
                'sort_order' => 2,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_whatsapp',
                'value' => '',
                'type' => 'text',
                'label' => 'Nomor WhatsApp HIMBIG',
                'description' => 'Format internasional tanpa +, contoh: 6281234567890. Digunakan pada tombol kontak halaman HIMBIG.',
                'sort_order' => 3,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_email',
                'value' => '',
                'type' => 'text',
                'label' => 'Email HIMBIG',
                'description' => 'Alamat email resmi pengurus HIMBIG, contoh: himbig@unidha.ac.id',
                'sort_order' => 4,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_instagram',
                'value' => '',
                'type' => 'url',
                'label' => 'URL Instagram HIMBIG',
                'description' => 'Tautan profil Instagram pengurus HIMBIG, contoh: https://instagram.com/himbig_unidha',
                'sort_order' => 5,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_tiktok',
                'value' => '',
                'type' => 'url',
                'label' => 'URL TikTok HIMBIG',
                'description' => 'Tautan profil TikTok HIMBIG (opsional).',
                'sort_order' => 6,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_youtube',
                'value' => '',
                'type' => 'url',
                'label' => 'URL YouTube HIMBIG',
                'description' => 'Tautan channel YouTube HIMBIG (opsional).',
                'sort_order' => 7,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_address',
                'value' => '',
                'type' => 'textarea',
                'label' => 'Alamat / Sekretariat HIMBIG',
                'description' => 'Lokasi sekretariat atau tempat kegiatan HIMBIG.',
                'sort_order' => 8,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_btn_label',
                'value' => 'Hubungi HIMBIG',
                'type' => 'text',
                'label' => 'Label Tombol Kontak',
                'description' => 'Teks pada tombol WhatsApp HIMBIG di halaman publik.',
                'sort_order' => 9,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_wa_message',
                'value' => 'Halo HIMBIG UNIDHA, saya ingin bertanya tentang kegiatan kemahasiswaan.',
                'type' => 'textarea',
                'label' => 'Pesan Awal WhatsApp',
                'description' => 'Pesan default yang otomatis terisi saat pengunjung menekan tombol WhatsApp HIMBIG.',
                'sort_order' => 10,
            ],
            [
                'group' => 'himbig',
                'key' => 'contact_himbig_visible',
                'value' => '1',
                'type' => 'toggle',
                'label' => 'Tampilkan Kontak HIMBIG',
                'description' => 'Aktifkan untuk menampilkan bagian kontak pada halaman HIMBIG publik.',
                'sort_order' => 11,
            ],
        ];

        foreach ($himbigSettings as $s) {
            Setting::updateOrCreate(
                ['key' => $s['key']],
                [
                    'group' => $s['group'],
                    'value' => Setting::where('key', $s['key'])->value('value') ?? $s['value'],
                    'type' => $s['type'],
                    'label' => $s['label'],
                    'description' => $s['description'] ?? null,
                    'sort_order' => $s['sort_order'],
                ]
            );
        }
    }

    public function down(): void
    {
        Setting::where('group', 'himbig')->delete();
    }
};
