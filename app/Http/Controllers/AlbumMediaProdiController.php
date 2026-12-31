<?php

namespace App\Http\Controllers;

use App\Models\AlbumMediaProdi;
use App\Models\AlbumMediaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumMediaProdiController extends Controller
{
    /**
     * Halaman Publik: Daftar Seluruh Album Media Prodi
     */
    public function index(Request $request)
    {
        $search = $request->query('q');

        $query = AlbumMediaProdi::published()->with(['items']);

        if (!empty($search)) {
            $query->where('judul', 'like', "%{$search}%");
        }

        $albums = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalAlbums = AlbumMediaProdi::published()->count();
        $totalMedia = AlbumMediaItem::whereHas('album', fn($q) => $q->published())->count();

        return view('public.album-media.index', compact('albums', 'search', 'totalAlbums', 'totalMedia'));
    }

    /**
     * Halaman Publik: Detail Isi Album (Seluruh Foto & Video di dalamnya)
     */
    public function show(Request $request, $slug)
    {
        $album = AlbumMediaProdi::where('slug', $slug)
            ->published()
            ->with(['items'])
            ->firstOrFail();

        $filterJenis = $request->query('jenis', 'all');

        $itemsQuery = $album->items();
        if ($filterJenis === 'foto') {
            $itemsQuery->foto();
        } elseif ($filterJenis === 'video') {
            $itemsQuery->video();
        }

        $items = $itemsQuery->orderBy('sort_order')->orderBy('id')->get();

        $fotoCount = $album->foto_count;
        $videoCount = $album->video_count;

        return view('public.album-media.show', compact('album', 'items', 'filterJenis', 'fotoCount', 'videoCount'));
    }

    /**
     * Unduh File Media dari Album dengan Nama Bersih
     */
    public function download(AlbumMediaItem $item)
    {
        // Pastikan album milik media ini telah dipublikasikan
        if (!$item->album || $item->album->status !== 'published') {
            abort(404, 'Media belum dipublikasikan.');
        }

        if (!Storage::disk('public')->exists($item->file_path)) {
            abort(404, 'File fisik media tidak ditemukan pada server.');
        }

        $item->increment('downloads');
        $cleanFilename = $item->download_filename;

        return Storage::disk('public')->download($item->file_path, $cleanFilename);
    }
}

