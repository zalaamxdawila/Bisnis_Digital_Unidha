<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Faq;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $faq = Faq::active()->take(5)->get();
        return view('public.kontak.index', compact('faq'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'pesan' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
