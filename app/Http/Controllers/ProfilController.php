<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Dosen;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        return view('public.profil.index');
    }

    public function visiMisi()
    {
        return view('public.profil.visi-misi');
    }

    public function struktur()
    {
        $pimpinan = Dosen::active()->get();
        return view('public.profil.struktur', compact('pimpinan'));
    }
}
