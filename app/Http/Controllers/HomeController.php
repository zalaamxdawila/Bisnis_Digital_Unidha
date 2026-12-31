<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Dosen;
use App\Models\Faq;
use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $berita = Post::published()
            ->berita()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->take(6)
            ->get();

        $pengumuman = Post::published()
            ->pengumuman()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->take(4)
            ->get();

        $agenda = Post::published()
            ->agenda()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->take(4)
            ->get();
        $dosen = Dosen::active()->take(8)->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->get();
        $fasilitas = Fasilitas::active()->take(6)->get();
        $galeri = Galeri::active()->take(8)->get();
        $faq = Faq::active()->take(5)->get();

        return view('public.home', compact(
            'berita', 'pengumuman', 'agenda', 'dosen',
            'testimonials', 'fasilitas', 'galeri', 'faq'
        ));
    }
}
