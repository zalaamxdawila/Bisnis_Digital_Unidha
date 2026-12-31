<?php

namespace Database\Seeders;

use App\Models\Navigation;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        $headerItems = [
            ['label' => 'Beranda', 'url' => '/', 'sort_order' => 1],
            ['label' => 'Profil', 'url' => '/profil', 'sort_order' => 2, 'children' => [
                ['label' => 'Tentang Prodi', 'url' => '/profil'],
                ['label' => 'Visi & Misi', 'url' => '/profil/visi-misi'],
                ['label' => 'Struktur Organisasi', 'url' => '/profil/struktur'],
            ]],
            ['label' => 'Akademik', 'url' => '/akademik', 'sort_order' => 3, 'children' => [
                ['label' => 'Kurikulum', 'url' => '/akademik/kurikulum'],
                ['label' => 'Kalender Akademik', 'url' => '/akademik/kalender'],
            ]],
            ['label' => 'Dosen', 'url' => '/dosen', 'sort_order' => 4],
            ['label' => 'Fasilitas', 'url' => '/fasilitas', 'sort_order' => 5],
            ['label' => 'Berita', 'url' => '/berita', 'sort_order' => 6],
            ['label' => 'Kemahasiswaan', 'url' => '/kemahasiswaan', 'sort_order' => 7, 'children' => [
                ['label' => 'Kegiatan', 'url' => '/kemahasiswaan/kegiatan'],
                ['label' => 'HIMBIG', 'url' => '/kemahasiswaan/himbig'],
                ['label' => 'Alumni', 'url' => '/alumni'],
                ['label' => 'Galeri', 'url' => '/galeri'],
            ]],
            ['label' => 'Kontak', 'url' => '/kontak', 'sort_order' => 8],
        ];

        $footerItems = [
            ['label' => 'Beranda', 'url' => '/', 'sort_order' => 1],
            ['label' => 'Profil', 'url' => '/profil', 'sort_order' => 2],
            ['label' => 'Berita', 'url' => '/berita', 'sort_order' => 3],
            ['label' => 'Kontak', 'url' => '/kontak', 'sort_order' => 4],
            ['label' => 'FAQ', 'url' => '/faq', 'sort_order' => 5],
        ];

        // Clear existing navigation
        Navigation::truncate();

        foreach ($headerItems as $item) {
            $children = $item['children'] ?? [];
            unset($item['children']);
            $item['location'] = 'header';
            $parent = Navigation::create($item);

            foreach ($children as $idx => $child) {
                $child['location'] = 'header';
                $child['parent_id'] = $parent->id;
                $child['sort_order'] = $idx + 1;
                Navigation::create($child);
            }
        }

        foreach ($footerItems as $item) {
            $item['location'] = 'footer';
            Navigation::create($item);
        }
    }
}
