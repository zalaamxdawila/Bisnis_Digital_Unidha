<?php

namespace App\Http\Controllers;

use App\Models\Kurikulum;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function index()
    {
        return redirect()->route('akademik.kurikulum');
    }

    public function kurikulum()
    {
        $kurikulum = Kurikulum::active()->with(['mataKuliah' => function($q) {
            $q->orderBy('semester')->orderBy('nama');
        }])->latest('tahun_kurikulum')->first();

        return view('public.akademik.kurikulum', compact('kurikulum'));
    }

    public function kalender()
    {
        return view('public.akademik.kalender');
    }
}
