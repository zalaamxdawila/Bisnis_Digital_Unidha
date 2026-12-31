<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ContactMessage;
use App\Models\Dosen;
use App\Models\Media;

use App\Models\Kurikulum;
use App\Models\Fasilitas;
use App\Models\Alumni;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'berita' => Post::berita()->count(),
            'pengumuman' => Post::pengumuman()->count(),
            'agenda' => Post::agenda()->count(),
            'dosen' => Dosen::count(),
            'pesan_masuk' => ContactMessage::count(),
            'pesan_belum_dibaca' => ContactMessage::unread()->count(),
            'media' => Media::count(),
            'kurikulum' => Kurikulum::count(),
            'fasilitas' => Fasilitas::count(),
            'alumni' => Alumni::count(),
            'galeri' => Galeri::count(),
        ];

        $pesanTerbaru = ContactMessage::latest()->take(5)->get();
        $beritaTerbaru = Post::berita()->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pesanTerbaru', 'beritaTerbaru'));
    }
}
