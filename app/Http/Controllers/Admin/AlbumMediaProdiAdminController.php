<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlbumMediaProdi;
use App\Models\AlbumMediaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AlbumMediaProdiAdminController extends Controller
{
    /**
     * Tampilkan daftar seluruh album media di CMS
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $query = AlbumMediaProdi::with(['items']);

        if ($status === 'published') {
            $query->where('status', 'published');
        } elseif ($status === 'draft') {
            $query->where('status', 'draft');
        }

        if (!empty($search)) {
            $query->where('judul', 'like', "%{$search}%");
        }

        $albums = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => AlbumMediaProdi::count(),
            'published' => AlbumMediaProdi::where('status', 'published')->count(),
            'draft' => AlbumMediaProdi::where('status', 'draft')->count(),
        ];

        return view('admin.album-media.index', compact('albums', 'counts', 'status', 'search'));
    }

    /**
     * Form buat album baru
     */
    public function create()
    {
        return view('admin.album-media.create');
    }

    /**
     * Simpan album baru dan unggah media awal (banyak file sekaligus)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'tanggal' => 'required|date',
            'status'  => 'required|in:published,draft',
            'files.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm,mov|max:102400',
        ], [
            'judul.required'   => 'Judul album wajib diisi.',
            'tanggal.required' => 'Tanggal album wajib diisi.',
            'files.*.mimes'    => 'Format file tidak didukung. Diizinkan: JPG, JPEG, PNG, WEBP, MP4, WEBM, MOV.',
            'files.*.max'      => 'Ukuran masing-masing file maksimal 100 MB.',
        ]);

        $baseSlug = Str::slug($request->input('judul')) ?: 'album-media';
        $slug = $baseSlug;
        $counter = 1;
        while (AlbumMediaProdi::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $album = AlbumMediaProdi::create([
            'judul'      => $request->input('judul'),
            'slug'       => $slug,
            'tanggal'    => $request->input('tanggal'),
            'status'     => $request->input('status', 'published'),
            'sort_order' => 0,
        ]);

        $uploadedCount = 0;
        $failedCount = 0;

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if (!$file->isValid()) {
                    $failedCount++;
                    continue;
                }

                $mime = $file->getMimeType() ?: '';
                $ext = strtolower($file->getClientOriginalExtension());
                $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'webm', 'mov']);

                try {
                    $path = $file->store('album_media/' . $album->id, 'public');

                    AlbumMediaItem::create([
                        'album_id'   => $album->id,
                        'file_name'  => $file->getClientOriginalName(),
                        'file_path'  => $path,
                        'jenis'      => $isVideo ? 'video' : 'foto',
                        'mime_type'  => $mime ?: ($isVideo ? 'video/mp4' : 'image/jpeg'),
                        'file_size'  => $file->getSize(),
                        'downloads'  => 0,
                        'sort_order' => 0,
                    ]);
                    $uploadedCount++;
                } catch (\Throwable $e) {
                    $failedCount++;
                }
            }
        }

        $msg = "Album \"{$album->judul}\" berhasil dibuat.";
        if ($uploadedCount > 0) {
            $msg .= " Sebanyak {$uploadedCount} file media berhasil diunggah.";
        }
        if ($failedCount > 0) {
            $msg .= " ({$failedCount} file gagal diunggah).";
        }

        return redirect()->route('admin.album-media.edit', $album)->with('success', $msg);
    }

    /**
     * Form edit album & manajemen media di dalamnya
     */
    public function edit(AlbumMediaProdi $album)
    {
        $album->load(['items' => function ($q) {
            $q->orderBy('sort_order')->orderByDesc('id');
        }]);

        return view('admin.album-media.edit', compact('album'));
    }

    /**
     * Update info album dan unggah file tambahan
     */
    public function update(Request $request, AlbumMediaProdi $album)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'tanggal' => 'required|date',
            'status'  => 'required|in:published,draft',
            'files.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm,mov|max:102400',
        ], [
            'judul.required'   => 'Judul album wajib diisi.',
            'tanggal.required' => 'Tanggal album wajib diisi.',
            'files.*.mimes'    => 'Format file tidak didukung. Diizinkan: JPG, JPEG, PNG, WEBP, MP4, WEBM, MOV.',
            'files.*.max'      => 'Ukuran masing-masing file maksimal 100 MB.',
        ]);

        $album->judul = $request->input('judul');
        $album->tanggal = $request->input('tanggal');
        $album->status = $request->input('status');
        $album->save();

        $uploadedCount = 0;
        $failedCount = 0;

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if (!$file->isValid()) {
                    $failedCount++;
                    continue;
                }

                $mime = $file->getMimeType() ?: '';
                $ext = strtolower($file->getClientOriginalExtension());
                $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'webm', 'mov']);

                try {
                    $path = $file->store('album_media/' . $album->id, 'public');

                    AlbumMediaItem::create([
                        'album_id'   => $album->id,
                        'file_name'  => $file->getClientOriginalName(),
                        'file_path'  => $path,
                        'jenis'      => $isVideo ? 'video' : 'foto',
                        'mime_type'  => $mime ?: ($isVideo ? 'video/mp4' : 'image/jpeg'),
                        'file_size'  => $file->getSize(),
                        'downloads'  => 0,
                        'sort_order' => 0,
                    ]);
                    $uploadedCount++;
                } catch (\Throwable $e) {
                    $failedCount++;
                }
            }
        }

        $msg = "Album \"{$album->judul}\" berhasil diperbarui.";
        if ($uploadedCount > 0) {
            $msg .= " {$uploadedCount} media baru ditambahkan.";
        }
        if ($failedCount > 0) {
            $msg .= " ({$failedCount} file gagal).";
        }

        return redirect()->route('admin.album-media.edit', $album)->with('success', $msg);
    }

    /**
     * Hapus album beserta seluruh file medianya
     */
    public function destroy(AlbumMediaProdi $album)
    {
        $judul = $album->judul;

        // Hapus file fisik semua media dalam album ini
        foreach ($album->items as $item) {
            if ($item->file_path && !Str::startsWith($item->file_path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($item->file_path);
            }
        }

        // Hapus direktori folder album jika ada
        Storage::disk('public')->deleteDirectory('album_media/' . $album->id);

        $album->delete();

        return redirect()->route('admin.album-media.index')
            ->with('success', "Album \"{$judul}\" dan seluruh medianya berhasil dihapus.");
    }

    /**
     * Hapus satu item media dari dalam album
     */
    public function destroyItem(AlbumMediaItem $item)
    {
        $albumId = $item->album_id;

        if ($item->file_path && !Str::startsWith($item->file_path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($item->file_path);
        }

        $item->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Media berhasil dihapus.']);
        }

        return back()->with('success', 'Media berhasil dihapus dari album.');
    }
}

