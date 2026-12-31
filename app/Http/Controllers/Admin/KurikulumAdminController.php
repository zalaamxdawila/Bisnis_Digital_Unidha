<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KurikulumAdminController extends Controller
{
    public function index()
    {
        $kurikulum = Kurikulum::withCount('mataKuliah')->latest('tahun_kurikulum')->get();
        return view('admin.kurikulum.index', compact('kurikulum'));
    }

    public function create()
    {
        return view('admin.kurikulum.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_kurikulum' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        // If this one is set active, deactivate others
        if ($validated['is_active']) {
            Kurikulum::query()->update(['is_active' => false]);
        }

        Kurikulum::create($validated);

        return redirect()->route('admin.kurikulum.index')
            ->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum)
    {
        return view('admin.kurikulum.edit', compact('kurikulum'));
    }

    public function update(Request $request, Kurikulum $kurikulum)
    {
        $validated = $request->validate([
            'tahun_kurikulum' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            Kurikulum::where('id', '!=', $kurikulum->id)->update(['is_active' => false]);
        }

        $kurikulum->update($validated);

        return redirect()->route('admin.kurikulum.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $kurikulum->delete();

        return redirect()->route('admin.kurikulum.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }

    // Mata Kuliah Management
    public function matakuliah(Kurikulum $kurikulum)
    {
        $mataKuliah = $kurikulum->mataKuliah()->orderBy('semester')->orderBy('nama')->get();
        return view('admin.kurikulum.matakuliah', compact('kurikulum', 'mataKuliah'));
    }

    public function storeMataKuliah(Request $request, Kurikulum $kurikulum)
    {
        if ($request->has('jenis')) {
            $request->merge(['jenis' => strtolower(trim($request->jenis))]);
        }
        if ($request->filled('kode')) {
            $request->merge(['kode' => strtoupper(trim($request->kode))]);
        }

        $validated = $request->validate([
            'kode' => 'nullable|string|max:20',
            'nama' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:24',
            'semester' => 'required|integer|min:1|max:8',
            'jenis' => 'required|in:wajib,pilihan',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['kurikulum_id'] = $kurikulum->id;
        $mk = MataKuliah::create($validated);

        return back()->with('success', "Mata kuliah {$mk->nama} ({$mk->kode}) berhasil ditambahkan ke Semester {$mk->semester}.");
    }

    public function updateMataKuliah(Request $request, Kurikulum $kurikulum, MataKuliah $mataKuliah)
    {
        if ($mataKuliah->kurikulum_id !== $kurikulum->id) {
            abort(403, 'Mata kuliah tidak terdaftar pada kurikulum ini.');
        }

        if ($request->has('jenis')) {
            $request->merge(['jenis' => strtolower(trim($request->jenis))]);
        }
        if ($request->filled('kode')) {
            $request->merge(['kode' => strtoupper(trim($request->kode))]);
        }

        $validated = $request->validate([
            'kode' => 'nullable|string|max:20',
            'nama' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:24',
            'semester' => 'required|integer|min:1|max:8',
            'jenis' => 'required|in:wajib,pilihan',
            'deskripsi' => 'nullable|string',
        ]);

        $mataKuliah->update($validated);

        return back()->with('success', "Mata kuliah {$mataKuliah->nama} berhasil diperbarui.");
    }

    public function destroyMataKuliah(Kurikulum $kurikulum, MataKuliah $mataKuliah)
    {
        if ($mataKuliah->kurikulum_id !== $kurikulum->id) {
            abort(403, 'Mata kuliah tidak terdaftar pada kurikulum ini.');
        }

        $nama = $mataKuliah->nama;
        $mataKuliah->delete();

        return back()->with('success', "Mata kuliah {$nama} berhasil dihapus dari kurikulum.");
    }
}
