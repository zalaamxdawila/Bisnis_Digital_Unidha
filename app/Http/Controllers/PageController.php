<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Galeri;
use App\Models\Post;
use App\Models\Faq;
use App\Models\HimbigPengurus;
use App\Models\HimbigKegiatan;
use App\Models\HimbigAlbum;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Halaman Kemahasiswaan terpadu (HIMBIG)
     */
    public function kemahasiswaan()
    {
        return $this->himbig();
    }

    /**
     * Halaman HIMBIG terpadu: Profil, Pengurus, Kegiatan, Album Foto, dan Kontak
     */
    public function himbig()
    {
        $pengurus = HimbigPengurus::active()
            ->with(['jabatanRel', 'divisiRel'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $kegiatan = HimbigKegiatan::published()->get();
        $albums = HimbigAlbum::active()
            ->withCount('photos')
            ->with(['photos' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->get();

        return view('public.kemahasiswaan.himbig', compact('pengurus', 'kegiatan', 'albums'));
    }

    /**
     * Detail Album Foto Dokumentasi Kegiatan HIMBIG
     */
    public function albumDetail($slug)
    {
        $album = HimbigAlbum::where('slug', $slug)
            ->where('is_active', true)
            ->with(['photos' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->firstOrFail();

        $otherAlbums = HimbigAlbum::where('id', '!=', $album->id)
            ->active()
            ->withCount('photos')
            ->take(3)
            ->get();

        return view('public.kemahasiswaan.album', compact('album', 'otherAlbums'));
    }

    public function alumni()
    {
        $alumni = Alumni::active()->get();
        return view('public.alumni.index', compact('alumni'));
    }

    public function galeri()
    {
        return redirect()->route('media-prodi.index', request()->query(), 301);
    }

    public function faq()
    {
        $faq = Faq::active()->get();
        return view('public.faq.index', compact('faq'));
    }
}
