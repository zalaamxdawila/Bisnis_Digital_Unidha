<?php

namespace App\Http\Controllers;

use App\Models\MediaProdi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaProdiController extends Controller
{
    /**
     * Halaman Publik Media Prodi (Foto & Video)
     */
    public function index(Request $request)
    {
        $selectedJenis = $request->query('jenis', 'all');
        $search = $request->query('q');

        // Hanya tampilkan media berstatus published untuk publik
        $query = MediaProdi::published();

        if (in_array($selectedJenis, ['foto', 'video'])) {
            $query->where('jenis', $selectedJenis);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $mediaList = $query->orderByRaw('COALESCE(tanggal_kegiatan, created_at) DESC')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // Hitungan per kategori untuk filter pill
        $totalCount = MediaProdi::published()->count();
        $fotoCount  = MediaProdi::published()->where('jenis', 'foto')->count();
        $videoCount = MediaProdi::published()->where('jenis', 'video')->count();

        return view('public.media-prodi.index', compact(
            'mediaList',
            'selectedJenis',
            'search',
            'totalCount',
            'fotoCount',
            'videoCount'
        ));
    }

    /**
     * Unduh file media untuk publik dengan nama file yang rapi
     */
    public function download(MediaProdi $mediaProdi)
    {
        // Tolak unduhan publik jika status media masih draft
        if ($mediaProdi->status !== 'published') {
            abort(404, 'Media ini belum dipublikasikan.');
        }

        // Cek keberadaan file di disk public
        if (!Storage::disk('public')->exists($mediaProdi->file_path)) {
            abort(404, 'File fisik media tidak ditemukan pada server.');
        }

        // Tambah counter download
        $mediaProdi->increment('downloads');

        // Nama file unduhan yang rapi dari judul media
        $cleanFilename = $mediaProdi->download_filename;

        return Storage::disk('public')->download($mediaProdi->file_path, $cleanFilename);
    }
}

