<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $group = $request->get('group', 'general');
        $settings = Setting::where('group', $group)->orderBy('sort_order')->get();

        $groups = [
            'general' => 'Identitas Website',
            'theme' => 'Tema & Warna',
            'hero' => 'Homepage & Section',
            'profil' => 'Profil & Akademik',
            'contact' => 'Kontak & Alamat',
            'social' => 'Media Sosial',
            'seo' => 'SEO & Metadata',
        ];

        return view('admin.settings.index', compact('settings', 'group', 'groups'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'nullable|array',
            'settings.*' => 'nullable',
            'settings_files' => 'nullable|array',
            'settings_files.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg,ico,pdf|max:20480',
        ]);

        $settings = $request->input('settings', []);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value]
            );
        }

        // Handle file uploads for image/file settings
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

        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Pengaturan berhasil disimpan dan langsung diterapkan ke website.');
    }

    public function resetToDefault(Request $request)
    {
        $group = $request->input('group', 'theme');

        $defaults = $this->getDefaults($group);
        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan tema berhasil dikembalikan ke nilai bawaan.');
    }

    private function getDefaults(string $group): array
    {
        $defaults = [
            'theme' => [
                'color_primary' => '#1b365d',
                'color_primary_hover' => '#132847',
                'color_secondary' => '#2c5282',
                'color_accent' => '#9a6b2f',
                'color_bg' => '#f6f7f9',
                'color_surface' => '#ffffff',
                'color_text' => '#111827',
                'color_text_muted' => '#4b5563',
                'color_header_bg' => '#0f1e33',
                'color_header_text' => '#cbd5e1',
                'color_footer_bg' => '#0f1e33',
                'color_footer_text' => '#94a3b8',
                'color_btn_primary' => '#1b365d',
                'color_btn_text' => '#ffffff',
                'font_heading' => 'Plus Jakarta Sans',
                'font_body' => 'Inter',
                'border_radius' => '10px',
            ],
        ];

        return $defaults[$group] ?? [];
    }
}
