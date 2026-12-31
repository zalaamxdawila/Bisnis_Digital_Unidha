<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class VisualEditorController extends Controller
{
    /**
     * Tampilan Visual Live Editor
     */
    public function index(Request $request)
    {
        $pages = [
            'home' => [
                'name' => 'Beranda Utama',
                'url' => route('home'),
                'groups' => ['hero', 'pilar'],
            ],
            'profil' => [
                'name' => 'Tentang Program Studi',
                'url' => route('profil.index'),
                'groups' => ['profil'],
            ],
            'visi-misi' => [
                'name' => 'Visi, Misi & Tujuan',
                'url' => route('profil.visi-misi'),
                'groups' => ['visi_misi'],
            ],
            'struktur' => [
                'name' => 'Struktur Organisasi Prodi',
                'url' => route('profil.struktur'),
                'groups' => ['struktur'],
            ],
            'himbig' => [
                'name' => 'HIMBIG (Kemahasiswaan)',
                'url' => route('kemahasiswaan.himbig'),
                'groups' => ['himbig'],
            ],
        ];

        $currentPage = $request->get('page', 'home');
        if (!array_key_exists($currentPage, $pages)) {
            $currentPage = 'home';
        }

        // Ambil semua settings
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.visual-editor.index', compact('pages', 'currentPage', 'settings'));
    }

    /**
     * Simpan pengaturan dari Visual Editor secara instan (AJAX)
     */
    public function save(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'nullable|array',
            'settings.*' => 'nullable|string',
            'settings_files' => 'nullable|array',
            'settings_files.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
        ]);

        if (!empty($validated['settings'])) {
            foreach ($validated['settings'] as $key => $val) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $val ?? '']
                );
            }
        }

        if ($request->hasFile('settings_files')) {
            foreach ($request->file('settings_files') as $key => $file) {
                if ($file && $file->isValid()) {
                    $existing = Setting::where('key', $key)->first();
                    if ($existing && $existing->value && Storage::disk('public')->exists($existing->value)) {
                        Storage::disk('public')->delete($existing->value);
                    }

                    $path = $file->store('settings', 'public');
                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $path]
                    );
                }
            }
        }

        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Perubahan berhasil disimpan.',
        ]);
    }
}

