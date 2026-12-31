<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\HimbigPengurus;
use App\Models\HimbigJabatan;
use App\Models\HimbigDivisi;
use App\Models\HimbigKegiatan;
use App\Models\HimbigAlbum;
use App\Models\HimbigAlbumPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class KemahasiswaanAdminController extends Controller
{
    /**
     * Tampilan utama CMS HIMBIG dengan Tab: Profil, Pengurus, Kegiatan, Album, Kontak
     */
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'profil');

        // Settings group HIMBIG
        $himbigSettings = Setting::where('group', 'himbig')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('key');

        // Periode aktif
        $activePeriode = $himbigSettings['himbig_periode']->value ?? '2026/2027';

        // Susunan Pengurus
        $selectedPeriode = $request->get('periode', $activePeriode);
        $periodes = HimbigPengurus::select('periode')
            ->distinct()
            ->whereNotNull('periode')
            ->pluck('periode')
            ->toArray();
        if (!in_array($activePeriode, $periodes)) {
            $periodes[] = $activePeriode;
        }

        $pengurus = HimbigPengurus::when($selectedPeriode, function ($q) use ($selectedPeriode) {
                return $q->where('periode', $selectedPeriode);
            })
            ->with(['jabatanRel', 'divisiRel'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Jabatan & Divisi untuk dropdown dan tab manajemen
        $jabatans = HimbigJabatan::ordered()->withCount('pengurus')->get();
        $divisis  = HimbigDivisi::ordered()->withCount('pengurus')->get();

        // Kegiatan Mahasiswa HIMBIG
        $kegiatan = HimbigKegiatan::orderBy('sort_order')
            ->orderByDesc('tanggal')
            ->paginate(15, ['*'], 'kegiatan_page')
            ->withQueryString();

        // Album Foto HIMBIG
        $albums = HimbigAlbum::withCount('photos')
            ->with(['photos' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderByDesc('tanggal_kegiatan')
            ->paginate(12, ['*'], 'album_page')
            ->withQueryString();

        $selectedAlbumId = $request->get('album_id');
        $selectedAlbum = $selectedAlbumId ? HimbigAlbum::with('photos')->find($selectedAlbumId) : null;

        return view('admin.kemahasiswaan.index', compact(
            'activeTab',
            'himbigSettings',
            'activePeriode',
            'selectedPeriode',
            'periodes',
            'pengurus',
            'jabatans',
            'divisis',
            'kegiatan',
            'albums',
            'selectedAlbum'
        ));
    }

    /**
     * 1. Update Profil Organisasi HIMBIG
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'himbig_org_name' => 'required|string|max:255',
            'himbig_description' => 'nullable|string|max:2500',
            'himbig_visi' => 'nullable|string|max:3000',
            'himbig_misi' => 'nullable|string|max:3000',
            'himbig_periode' => 'required|string|max:50',
            'himbig_visible' => 'nullable|in:0,1',
            'himbig_show_wakil_ketua' => 'nullable|in:0,1',
            'himbig_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ], [
            'himbig_org_name.required' => 'Nama organisasi wajib diisi.',
            'himbig_periode.required' => 'Periode kepengurusan aktif wajib diisi.',
            'himbig_logo.image' => 'File logo harus berupa gambar valid.',
            'himbig_logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $settings = [
            'himbig_org_name' => $validated['himbig_org_name'],
            'himbig_description' => $validated['himbig_description'] ?? '',
            'himbig_visi' => $validated['himbig_visi'] ?? '',
            'himbig_misi' => $validated['himbig_misi'] ?? '',
            'himbig_periode' => $validated['himbig_periode'],
            'himbig_visible' => $request->has('himbig_visible') ? '1' : '0',
            'himbig_show_wakil_ketua' => $request->has('himbig_show_wakil_ketua') ? '1' : '0',
        ];

        // Handle upload logo
        if ($request->hasFile('himbig_logo')) {
            $oldLogo = Setting::where('key', 'himbig_logo')->value('value');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $request->file('himbig_logo')->store('himbig', 'public');
            $settings['himbig_logo'] = $logoPath;
        }

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'himbig', 'value' => $val]
            );
        }

        Cache::flush();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'profil'])
            ->with('success', 'Profil organisasi HIMBIG berhasil diperbarui.');
    }

    /**
     * 2. Update Kontak Khusus HIMBIG
     */
    public function updateContact(Request $request)
    {
        $validated = $request->validate([
            'contact_himbig_whatsapp' => 'nullable|string|max:30',
            'contact_himbig_email' => 'nullable|email|max:255',
            'contact_himbig_instagram' => 'nullable|url|max:500',
            'contact_himbig_tiktok' => 'nullable|url|max:500',
            'contact_himbig_youtube' => 'nullable|url|max:500',
            'contact_himbig_address' => 'nullable|string|max:500',
            'contact_himbig_btn_label' => 'nullable|string|max:100',
            'contact_himbig_wa_message' => 'nullable|string|max:500',
            'contact_himbig_visible' => 'nullable|in:0,1',
        ], [
            'contact_himbig_email.email' => 'Format email HIMBIG tidak valid.',
            'contact_himbig_instagram.url' => 'URL Instagram harus berupa link valid.',
            'contact_himbig_tiktok.url' => 'URL TikTok harus berupa link valid.',
            'contact_himbig_youtube.url' => 'URL YouTube harus berupa link valid.',
        ]);

        $settings = [
            'contact_himbig_whatsapp' => $validated['contact_himbig_whatsapp'] ?? '',
            'contact_himbig_email' => $validated['contact_himbig_email'] ?? '',
            'contact_himbig_instagram' => $validated['contact_himbig_instagram'] ?? '',
            'contact_himbig_tiktok' => $validated['contact_himbig_tiktok'] ?? '',
            'contact_himbig_youtube' => $validated['contact_himbig_youtube'] ?? '',
            'contact_himbig_address' => $validated['contact_himbig_address'] ?? '',
            'contact_himbig_btn_label' => $validated['contact_himbig_btn_label'] ?? 'Hubungi HIMBIG',
            'contact_himbig_wa_message' => $validated['contact_himbig_wa_message'] ?? '',
            'contact_himbig_visible' => $request->has('contact_himbig_visible') ? '1' : '0',
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'himbig', 'value' => $val]
            );
        }

        Cache::flush();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'kontak'])
            ->with('success', 'Kontak khusus HIMBIG berhasil diperbarui dan diterapkan ke website publik.');
    }

    /**
     * Alias for backwards compatibility
     */
    public function updateHimbigContact(Request $request)
    {
        return $this->updateContact($request);
    }

    /**
     * 3. Pengurus HIMBIG: Tambah Pengurus
     */
    public function storePengurus(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'nim'        => 'nullable|string|max:50',
            'jabatan_id' => 'required|exists:himbig_jabatan,id',
            'divisi_id'  => 'nullable|exists:himbig_divisi,id',
            'periode'    => 'required|string|max:50',
            'deskripsi'  => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama.required'       => 'Nama pengurus wajib diisi.',
            'jabatan_id.required' => 'Jabatan pengurus wajib dipilih.',
            'jabatan_id.exists'   => 'Jabatan yang dipilih tidak valid.',
            'periode.required'    => 'Periode kepengurusan wajib ditentukan.',
            'foto.image'          => 'File foto pengurus harus berupa gambar valid.',
            'foto.max'            => 'Ukuran foto maksimal 2MB.',
        ]);

        $jabatan = HimbigJabatan::findOrFail($validated['jabatan_id']);
        $divisi  = $validated['divisi_id'] ? HimbigDivisi::find($validated['divisi_id']) : null;

        $validated['is_active']  = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Keep legacy text columns in sync for public view backward compat
        $validated['jabatan'] = $jabatan->nama;
        $validated['divisi']  = $divisi?->nama ?? '';

        $message = '';

        DB::transaction(function () use ($request, $validated, $jabatan, &$message) {
            // Jabatan struktural tunggal: pindahkan pemegang lama ke "Anggota"
            if ($jabatan->is_struktural) {
                $anggotaJabatan = HimbigJabatan::where('is_struktural', false)->ordered()->first();
                $existingHolder = HimbigPengurus::where('jabatan_id', $jabatan->id)
                    ->where('periode', $validated['periode'])
                    ->first();
                if ($existingHolder && $anggotaJabatan) {
                    $existingHolder->update([
                        'jabatan_id' => $anggotaJabatan->id,
                        'jabatan'    => $anggotaJabatan->nama,
                    ]);
                    $message = "Jabatan {$jabatan->nama} dialihkan. Pemegang sebelumnya ({$existingHolder->nama}) otomatis menjadi {$anggotaJabatan->nama}.";
                }
            }

            if (request()->hasFile('foto')) {
                $validated['foto'] = request()->file('foto')->store('himbig/anggota', 'public');
            }

            HimbigPengurus::create($validated);

            if (!$message) {
                $message = "Anggota pengurus HIMBIG berhasil ditambahkan.";
            }
        });

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab'    => 'pengurus',
            'periode' => $validated['periode'],
        ])->with('success', $message);
    }

    /**
     * 3. Pengurus HIMBIG: Update Pengurus
     */
    public function updatePengurus(Request $request, HimbigPengurus $pengurus)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'nim'        => 'nullable|string|max:50',
            'jabatan_id' => 'required|exists:himbig_jabatan,id',
            'divisi_id'  => 'nullable|exists:himbig_divisi,id',
            'periode'    => 'required|string|max:50',
            'deskripsi'  => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama.required'       => 'Nama pengurus wajib diisi.',
            'jabatan_id.required' => 'Jabatan pengurus wajib dipilih.',
            'jabatan_id.exists'   => 'Jabatan yang dipilih tidak valid.',
            'periode.required'    => 'Periode kepengurusan wajib ditentukan.',
            'foto.image'          => 'File foto pengurus harus berupa gambar valid.',
            'foto.max'            => 'Ukuran foto maksimal 2MB.',
        ]);

        $jabatan = HimbigJabatan::findOrFail($validated['jabatan_id']);
        $divisi  = $validated['divisi_id'] ? HimbigDivisi::find($validated['divisi_id']) : null;

        $validated['is_active']  = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['jabatan']    = $jabatan->nama;
        $validated['divisi']     = $divisi?->nama ?? '';

        $message = '';

        DB::transaction(function () use ($request, $validated, $jabatan, $pengurus, &$message) {
            // Jabatan struktural tunggal: pindahkan pemegang lama (bukan pengurus saat ini)
            if ($jabatan->is_struktural) {
                $anggotaJabatan = HimbigJabatan::where('is_struktural', false)->ordered()->first();
                $existingHolder = HimbigPengurus::where('jabatan_id', $jabatan->id)
                    ->where('periode', $validated['periode'])
                    ->where('id', '!=', $pengurus->id)
                    ->first();
                if ($existingHolder && $anggotaJabatan) {
                    $existingHolder->update([
                        'jabatan_id' => $anggotaJabatan->id,
                        'jabatan'    => $anggotaJabatan->nama,
                    ]);
                    $message = "Jabatan {$jabatan->nama} dialihkan kepada {$pengurus->nama}. Pemegang sebelumnya ({$existingHolder->nama}) otomatis menjadi {$anggotaJabatan->nama}.";
                }
            }

            if (request()->hasFile('foto')) {
                if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
                    Storage::disk('public')->delete($pengurus->foto);
                }
                $validated['foto'] = request()->file('foto')->store('himbig/anggota', 'public');
            }

            $pengurus->update($validated);

            if (!$message) {
                $message = "Data pengurus {$pengurus->nama} berhasil diperbarui.";
            }
        });

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab'    => 'pengurus',
            'periode' => $validated['periode'],
        ])->with('success', $message);
    }

    /**
     * 3. Pengurus HIMBIG: Hapus Pengurus
     */
    public function destroyPengurus(HimbigPengurus $pengurus)
    {
        $periode = $pengurus->periode;
        $nama = $pengurus->nama;

        if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
            Storage::disk('public')->delete($pengurus->foto);
        }

        $pengurus->delete();

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab' => 'pengurus',
            'periode' => $periode,
        ])->with('success', 'Pengurus ' . $nama . ' berhasil dihapus.');
    }

    /**
     * 4. Kegiatan HIMBIG: Tambah Kegiatan
     */
    public function storeKegiatan(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft',
            'sort_order' => 'nullable|integer',
            'foto_utama' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'judul.required' => 'Judul kegiatan wajib diisi.',
            'foto_utama.image' => 'Foto utama harus berupa file gambar valid.',
            'foto_utama.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Generate unique slug
        $baseSlug = Str::slug($validated['judul']);
        $slug = $baseSlug;
        $counter = 1;
        while (HimbigKegiatan::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('foto_utama')) {
            $validated['foto_utama'] = $request->file('foto_utama')->store('himbig/kegiatan', 'public');
        }

        HimbigKegiatan::create($validated);

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'kegiatan'])
            ->with('success', 'Kegiatan mahasiswa berhasil ditambahkan.');
    }

    /**
     * 4. Kegiatan HIMBIG: Update Kegiatan
     */
    public function updateKegiatan(Request $request, HimbigKegiatan $kegiatan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft',
            'sort_order' => 'nullable|integer',
            'foto_utama' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'judul.required' => 'Judul kegiatan wajib diisi.',
            'foto_utama.image' => 'Foto utama harus berupa file gambar valid.',
            'foto_utama.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Update slug if judul changed
        if ($kegiatan->judul !== $validated['judul']) {
            $baseSlug = Str::slug($validated['judul']);
            $slug = $baseSlug;
            $counter = 1;
            while (HimbigKegiatan::where('slug', $slug)->where('id', '!=', $kegiatan->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->hasFile('foto_utama')) {
            if ($kegiatan->foto_utama && Storage::disk('public')->exists($kegiatan->foto_utama)) {
                Storage::disk('public')->delete($kegiatan->foto_utama);
            }
            $validated['foto_utama'] = $request->file('foto_utama')->store('himbig/kegiatan', 'public');
        }

        $kegiatan->update($validated);

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'kegiatan'])
            ->with('success', 'Data kegiatan ' . $kegiatan->judul . ' berhasil diperbarui.');
    }

    /**
     * 4. Kegiatan HIMBIG: Hapus Kegiatan
     */
    public function destroyKegiatan(HimbigKegiatan $kegiatan)
    {
        $judul = $kegiatan->judul;

        if ($kegiatan->foto_utama && Storage::disk('public')->exists($kegiatan->foto_utama)) {
            Storage::disk('public')->delete($kegiatan->foto_utama);
        }

        $kegiatan->delete();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'kegiatan'])
            ->with('success', 'Kegiatan ' . $judul . ' berhasil dihapus.');
    }

    /**
     * 5. Album Foto: Tambah Album Baru
     */
    public function storeAlbum(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:2000',
            'tanggal_kegiatan' => 'nullable|date',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'judul.required' => 'Nama album wajib diisi.',
            'foto_sampul.image' => 'Foto sampul harus berupa gambar valid.',
            'photos.*.image' => 'Setiap foto harus berupa file gambar valid.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 5MB.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Unique slug
        $baseSlug = Str::slug($validated['judul']);
        $slug = $baseSlug;
        $counter = 1;
        while (HimbigAlbum::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('foto_sampul')) {
            $validated['foto_sampul'] = $request->file('foto_sampul')->store('himbig/albums/sampul', 'public');
        }

        $album = HimbigAlbum::create($validated);

        // Upload multiple initial photos if provided
        if ($request->hasFile('photos')) {
            $sort = 0;
            foreach ($request->file('photos') as $photoFile) {
                $path = $photoFile->store('himbig/albums/photos', 'public');
                HimbigAlbumPhoto::create([
                    'album_id' => $album->id,
                    'foto' => $path,
                    'caption' => null,
                    'sort_order' => $sort++,
                ]);
            }
        }

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab' => 'album',
            'album_id' => $album->id,
        ])->with('success', 'Album foto ' . $album->judul . ' berhasil dibuat.');
    }

    /**
     * 5. Album Foto: Update Info Album
     */
    public function updateAlbum(Request $request, HimbigAlbum $album)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:2000',
            'tanggal_kegiatan' => 'nullable|date',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ], [
            'judul.required' => 'Nama album wajib diisi.',
            'foto_sampul.image' => 'Foto sampul harus berupa file gambar valid.',
            'foto_sampul.max' => 'Ukuran foto sampul maksimal 3MB.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($album->judul !== $validated['judul']) {
            $baseSlug = Str::slug($validated['judul']);
            $slug = $baseSlug;
            $counter = 1;
            while (HimbigAlbum::where('slug', $slug)->where('id', '!=', $album->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->hasFile('foto_sampul')) {
            if ($album->foto_sampul && Storage::disk('public')->exists($album->foto_sampul)) {
                Storage::disk('public')->delete($album->foto_sampul);
            }
            $validated['foto_sampul'] = $request->file('foto_sampul')->store('himbig/albums/sampul', 'public');
        }

        $album->update($validated);

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab' => 'album',
            'album_id' => $album->id,
        ])->with('success', 'Informasi album ' . $album->judul . ' berhasil diperbarui.');
    }

    /**
     * 5. Album Foto: Hapus Album Beserta Foto
     */
    public function destroyAlbum(HimbigAlbum $album)
    {
        $judul = $album->judul;

        if ($album->foto_sampul && Storage::disk('public')->exists($album->foto_sampul)) {
            Storage::disk('public')->delete($album->foto_sampul);
        }

        foreach ($album->photos as $p) {
            if ($p->foto && Storage::disk('public')->exists($p->foto)) {
                Storage::disk('public')->delete($p->foto);
            }
        }

        $album->delete();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'album'])
            ->with('success', 'Album foto ' . $judul . ' dan seluruh fotonya berhasil dihapus.');
    }

    /**
     * 5. Album Foto: Unggah Foto Tambahan ke Album
     */
    public function storeAlbumPhotos(Request $request, HimbigAlbum $album)
    {
        $request->validate([
            'photos' => 'required|array|min:1',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'photos.required' => 'Pilih setidaknya satu file foto untuk diunggah.',
            'photos.*.image' => 'File harus berupa gambar (JPG, PNG, WEBP).',
            'photos.*.max' => 'Ukuran foto maksimal 5MB per file.',
        ]);

        $currentMaxSort = $album->photos()->max('sort_order') ?? 0;
        $count = 0;

        foreach ($request->file('photos') as $file) {
            $path = $file->store('himbig/albums/photos', 'public');
            HimbigAlbumPhoto::create([
                'album_id' => $album->id,
                'foto' => $path,
                'sort_order' => ++$currentMaxSort,
            ]);
            $count++;
        }

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab' => 'album',
            'album_id' => $album->id,
        ])->with('success', "Berhasil menambahkan {$count} foto ke album " . $album->judul . '.');
    }

    /**
     * 5. Album Foto: Hapus Foto Satuan dari Album
     */
    public function destroyAlbumPhoto(HimbigAlbumPhoto $photo)
    {
        $albumId = $photo->album_id;

        if ($photo->foto && Storage::disk('public')->exists($photo->foto)) {
            Storage::disk('public')->delete($photo->foto);
        }

        $photo->delete();

        return redirect()->route('admin.kemahasiswaan.index', [
            'tab' => 'album',
            'album_id' => $albumId,
        ])->with('success', 'Foto berhasil dihapus dari album.');
    }

    // =====================================================================
    // 6. JABATAN HIMBIG CRUD
    // =====================================================================

    /**
     * Tambah Jabatan Baru
     */
    public function storeJabatan(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255|unique:himbig_jabatan,nama',
            'is_struktural' => 'nullable|boolean',
            'sort_order'    => 'nullable|integer',
        ], [
            'nama.required' => 'Nama jabatan wajib diisi.',
            'nama.unique'   => 'Nama jabatan sudah digunakan.',
        ]);

        HimbigJabatan::create([
            'nama'          => $request->nama,
            'is_struktural' => $request->boolean('is_struktural'),
            'sort_order'    => $request->sort_order ?? 99,
            'is_active'     => true,
        ]);

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'jabatan'])
            ->with('success', 'Jabatan "' . $request->nama . '" berhasil ditambahkan.');
    }

    /**
     * Update Jabatan
     */
    public function updateJabatan(Request $request, HimbigJabatan $jabatan)
    {
        $request->validate([
            'nama'          => 'required|string|max:255|unique:himbig_jabatan,nama,' . $jabatan->id,
            'is_struktural' => 'nullable|boolean',
            'sort_order'    => 'nullable|integer',
            'is_active'     => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama jabatan wajib diisi.',
            'nama.unique'   => 'Nama jabatan sudah digunakan oleh jabatan lain.',
        ]);

        $oldNama = $jabatan->nama;

        $jabatan->update([
            'nama'          => $request->nama,
            'is_struktural' => $request->boolean('is_struktural'),
            'sort_order'    => $request->sort_order ?? $jabatan->sort_order,
            'is_active'     => $request->has('is_active'),
        ]);

        // Sync legacy text column on all pengurus if name changed
        if ($oldNama !== $request->nama) {
            HimbigPengurus::where('jabatan_id', $jabatan->id)
                ->update(['jabatan' => $request->nama]);
        }

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'jabatan'])
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    /**
     * Hapus Jabatan (hanya jika tidak ada anggota)
     */
    public function destroyJabatan(HimbigJabatan $jabatan)
    {
        $count = HimbigPengurus::where('jabatan_id', $jabatan->id)->count();
        if ($count > 0) {
            return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'jabatan'])
                ->with('error', "Jabatan \"{$jabatan->nama}\" tidak dapat dihapus karena masih dipegang oleh {$count} anggota.");
        }

        $nama = $jabatan->nama;
        $jabatan->delete();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'jabatan'])
            ->with('success', "Jabatan \"{$nama}\" berhasil dihapus.");
    }

    // =====================================================================
    // 7. DIVISI HIMBIG CRUD
    // =====================================================================

    /**
     * Tambah Divisi Baru
     */
    public function storeDivisi(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255|unique:himbig_divisi,nama',
            'deskripsi'  => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
        ], [
            'nama.required' => 'Nama divisi wajib diisi.',
            'nama.unique'   => 'Nama divisi sudah ada.',
        ]);

        HimbigDivisi::create([
            'nama'       => $request->nama,
            'deskripsi'  => $request->deskripsi ?? '',
            'sort_order' => $request->sort_order ?? 99,
            'is_active'  => true,
        ]);

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'divisi'])
            ->with('success', 'Divisi "' . $request->nama . '" berhasil ditambahkan.');
    }

    /**
     * Update Divisi
     */
    public function updateDivisi(Request $request, HimbigDivisi $divisi)
    {
        $request->validate([
            'nama'       => 'required|string|max:255|unique:himbig_divisi,nama,' . $divisi->id,
            'deskripsi'  => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama divisi wajib diisi.',
            'nama.unique'   => 'Nama divisi sudah digunakan oleh divisi lain.',
        ]);

        $oldNama = $divisi->nama;

        $divisi->update([
            'nama'       => $request->nama,
            'deskripsi'  => $request->deskripsi ?? '',
            'sort_order' => $request->sort_order ?? $divisi->sort_order,
            'is_active'  => $request->has('is_active'),
        ]);

        // Sync legacy text column
        if ($oldNama !== $request->nama) {
            HimbigPengurus::where('divisi_id', $divisi->id)
                ->update(['divisi' => $request->nama]);
        }

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'divisi'])
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    /**
     * Hapus Divisi (hanya jika tidak ada anggota, atau pindahkan dulu)
     */
    public function destroyDivisi(HimbigDivisi $divisi)
    {
        $count = HimbigPengurus::where('divisi_id', $divisi->id)->count();
        if ($count > 0) {
            return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'divisi'])
                ->with('error', "Divisi \"{$divisi->nama}\" tidak dapat dihapus karena masih memiliki {$count} anggota. Pindahkan anggota terlebih dahulu.");
        }

        $nama = $divisi->nama;
        $divisi->delete();

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'divisi'])
            ->with('success', "Divisi \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Pindahkan seluruh anggota dari satu divisi ke divisi lain
     */
    public function moveDivisiMembers(Request $request, HimbigDivisi $divisi)
    {
        $request->validate([
            'target_divisi_id' => 'required|exists:himbig_divisi,id|different:divisi',
        ], [
            'target_divisi_id.required'  => 'Pilih divisi tujuan.',
            'target_divisi_id.different' => 'Divisi tujuan harus berbeda.',
        ]);

        $target = HimbigDivisi::findOrFail($request->target_divisi_id);
        $count  = HimbigPengurus::where('divisi_id', $divisi->id)->count();

        HimbigPengurus::where('divisi_id', $divisi->id)->update([
            'divisi_id' => $target->id,
            'divisi'    => $target->nama,
        ]);

        return redirect()->route('admin.kemahasiswaan.index', ['tab' => 'divisi'])
            ->with('success', "{$count} anggota berhasil dipindahkan dari \"{$divisi->nama}\" ke \"{$target->nama}\".");
    }
}
