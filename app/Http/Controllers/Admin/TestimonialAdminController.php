<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class TestimonialAdminController extends Controller
{
    public function index(Request $request)
    {
        $testimonials = Testimonial::when($request->search, function ($q, $s) {
                return $q->where('nama', 'like', "%{$s}%")
                    ->orWhere('keterangan', 'like', "%{$s}%")
                    ->orWhere('konten', 'like', "%{$s}%");
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'konten' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'konten.required' => 'Isi testimoni wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar valid.',
            'foto.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('testimonials', 'public');
        }

        Testimonial::create($validated);
        Cache::flush();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'konten' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'konten.required' => 'Isi testimoni wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar valid.',
            'foto.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('foto')) {
            if ($testimonial->foto && Storage::disk('public')->exists($testimonial->foto)) {
                Storage::disk('public')->delete($testimonial->foto);
            }
            $validated['foto'] = $request->file('foto')->store('testimonials', 'public');
        }

        $testimonial->update($validated);
        Cache::flush();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->foto && Storage::disk('public')->exists($testimonial->foto)) {
            Storage::disk('public')->delete($testimonial->foto);
        }

        $testimonial->delete();
        Cache::flush();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil dihapus.');
    }
}

