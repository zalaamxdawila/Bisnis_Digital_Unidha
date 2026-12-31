<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaProdi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaProdiAdminController extends Controller
{
    /**
     * Tampilkan daftar seluruh media prodi (Foto & Video) dengan filter.
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = $request->query('search');

        $query = MediaProdi::query();

        // Filter tab
        if ($filter === 'foto') {
            $query->where('jenis', 'foto');
        } elseif ($filter === 'video') {
            $query->where('jenis', 'video');
        } elseif ($filter === 'draft') {
            $query->where('status', 'draft');
        } elseif ($filter === 'published') {
            $query->where('status', 'published');
        }

        // Filter pencarian
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        // Urutkan dari tanggal kegiatan atau tanggal terbaru
        $mediaList = $query->orderByRaw('COALESCE(tanggal_kegiatan, created_at) DESC')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // Hitungan untuk tab filter
        $counts = [
            'all'       => MediaProdi::count(),
            'foto'      => MediaProdi::where('jenis', 'foto')->count(),
            'video'     => MediaProdi::where('jenis', 'video')->count(),
            'draft'     => MediaProdi::where('status', 'draft')->count(),
            'published' => MediaProdi::where('status', 'published')->count(),
        ];

        return view('admin.media-prodi.index', compact('mediaList', 'counts', 'filter', 'search'));
    }

    /**
     * Tampilkan form upload media baru.
     */
    public function create()
    {
        return view('admin.media-prodi.create');
    }

    /**
     * Simpan media baru ke storage dan database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
            'status'           => 'required|in:published,draft',
            'file'             => 'required|file|mimes:jpg,jpeg,png,webp,mp4,webm,mov|max:102400',
        ], [
            'judul.required' => 'Judul media wajib diisi.',
            'file.required'  => 'File media (foto atau video) wajib dipilih.',
            'file.mimes'     => 'Format file tidak didukung. Format yang diizinkan: JPG, PNG, WEBP, MP4, WEBM, MOV.',
            'file.max'       => 'Ukuran file maksimal adalah 100 MB.',
            'status.in'      => 'Status publikasi tidak valid.',
        ]);

        $file = $request->file('file');
        $mime = $file->getMimeType() ?: '';
        $ext = strtolower($file->getClientOriginalExtension());

        // Otomatis deteksi jenis media: video atau foto
        $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'webm', 'mov']);
        $jenis = $isVideo ? 'video' : 'foto';

        // Simpan file ke storage/app/public/media_prodi
        $path = $file->store('media_prodi', 'public');

        $media = MediaProdi::create([
            'judul'            => $request->input('judul'),
            'deskripsi'        => $request->input('deskripsi'),
            'jenis'            => $jenis,
            'file_path'        => $path,
            'original_name'    => $file->getClientOriginalName(),
            'mime_type'        => $mime ?: ($isVideo ? 'video/mp4' : 'image/jpeg'),
            'file_size'        => $file->getSize(),
            'tanggal_kegiatan' => $request->input('tanggal_kegiatan'),
            'status'           => $request->input('status', 'published'),
            'sort_order'       => 0,
            'views'            => 0,
            'downloads'        => 0,
        ]);

        $labelJenis = $jenis === 'video' ? 'Video' : 'Foto';
        return redirect()->route('admin.media-prodi.index')
            ->with('success', "Media {$labelJenis} \"{$media->judul}\" berhasil diunggah.");
    }

    /**
     * Tampilkan form edit metadata media prodi.
     */
    public function edit(MediaProdi $mediaProdi)
    {
        return view('admin.media-prodi.edit', compact('mediaProdi'));
    }

    /**
     * Perbarui data media prodi.
     */
    public function update(Request $request, MediaProdi $mediaProdi)
    {
        $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
            'status'           => 'required|in:published,draft',
            'file'             => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm,mov|max:102400',
        ], [
            'judul.required' => 'Judul media wajib diisi.',
            'file.mimes'     => 'Format file tidak didukung. Format yang diizinkan: JPG, PNG, WEBP, MP4, WEBM, MOV.',
            'file.max'       => 'Ukuran file maksimal adalah 100 MB.',
        ]);

        $mediaProdi->judul = $request->input('judul');
        $mediaProdi->deskripsi = $request->input('deskripsi');
        $mediaProdi->tanggal_kegiatan = $request->input('tanggal_kegiatan');
        $mediaProdi->status = $request->input('status');

        // Jika ada file baru yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $mime = $file->getMimeType() ?: '';
            $ext = strtolower($file->getClientOriginalExtension());

            $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'webm', 'mov']);
            $jenis = $isVideo ? 'video' : 'foto';

            // Hapus file lama jika ada dan bukan URL eksternal
            if ($mediaProdi->file_path && !Str::startsWith($mediaProdi->file_path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($mediaProdi->file_path);
            }

            $path = $file->store('media_prodi', 'public');

            $mediaProdi->jenis = $jenis;
            $mediaProdi->file_path = $path;
            $mediaProdi->original_name = $file->getClientOriginalName();
            $mediaProdi->mime_type = $mime ?: ($isVideo ? 'video/mp4' : 'image/jpeg');
            $mediaProdi->file_size = $file->getSize();
        }

        $mediaProdi->save();

        return redirect()->route('admin.media-prodi.index')
            ->with('success', "Media \"{$mediaProdi->judul}\" berhasil diperbarui.");
    }

    /**
     * Hapus media dari database dan storage.
     */
    public function destroy(MediaProdi $mediaProdi)
    {
        $judul = $mediaProdi->judul;

        if ($mediaProdi->file_path && !Str::startsWith($mediaProdi->file_path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($mediaProdi->file_path);
        }

        $mediaProdi->delete();

        return redirect()->route('admin.media-prodi.index')
            ->with('success', "Media \"{$judul}\" berhasil dihapus.");
    }

    /**
     * Unduh file media langsung dari CMS.
     */
    public function download(MediaProdi $mediaProdi)
    {
        if (!Storage::disk('public')->exists($mediaProdi->file_path)) {
            return back()->with('error', 'File fisik media tidak ditemukan pada server.');
        }

        $cleanName = $mediaProdi->download_filename;
        return Storage::disk('public')->download($mediaProdi->file_path, $cleanName);
    }
}

