<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DosenAdminController extends Controller
{
    public function index(Request $request)
    {
        $dosen = Dosen::when($request->search, fn($q, $s) => $q->where('nama', 'like', "%{$s}%"))
            ->orderByJabatan()
            ->paginate(15)
            ->withQueryString();

        return view('admin.dosen.index', compact('dosen'));
    }

    public function create()
    {
        $jabatanOptions = Dosen::JABATAN_OPTIONS;
        return view('admin.dosen.create', compact('jabatanOptions'));
    }

    public function store(Request $request)
    {
        $validJabatan = implode(',', array_keys(Dosen::JABATAN_OPTIONS));

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'nullable|string|max:50',
            'jabatan_struktural' => 'required|string|in:' . $validJabatan,
            'bidang_keahlian' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|max:2048',
            'biografi' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'nama.required' => 'Nama lengkap dosen wajib diisi.',
            'jabatan_struktural.required' => 'Jabatan di Program Studi wajib dipilih.',
            'jabatan_struktural.in' => 'Pilihan jabatan tidak valid. Harus salah satu dari: Ketua Program Studi (Kaprodi), Sekretaris Program Studi, GKM, atau Dosen Biasa.',
            'email.email' => 'Format email dosen tidak valid.',
            'foto.image' => 'File foto harus berupa gambar valid.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $message = '';

        DB::transaction(function () use ($request, $validated, &$message) {
            $targetJabatan = $validated['jabatan_struktural'];
            $previousHolder = null;

            // Jika jabatan struktural tunggal, pindahkan pemegang sebelumnya ke Dosen Biasa
            if (in_array($targetJabatan, Dosen::JABATAN_STRUKTURAL_TUNGGAL)) {
                $previousHolder = Dosen::where('jabatan_struktural', $targetJabatan)->first();
                if ($previousHolder) {
                    $previousHolder->update(['jabatan_struktural' => Dosen::JABATAN_DOSEN_BIASA]);
                }
            }

            if ($request->hasFile('foto')) {
                $validated['foto'] = $request->file('foto')->store('dosen', 'public');
            }

            $validated['is_active'] = $request->boolean('is_active', true);

            $newDosen = Dosen::create($validated);

            if ($previousHolder) {
                $message = "Jabatan {$targetJabatan} berhasil dialihkan kepada {$newDosen->nama}. Pemegang jabatan sebelumnya ({$previousHolder->nama}) otomatis menjadi Dosen Biasa.";
            } else {
                $message = "Data dosen {$newDosen->nama} berhasil ditambahkan.";
            }
        });

        return redirect()->route('admin.dosen.index')
            ->with('success', $message);
    }

    public function edit(Dosen $dosen)
    {
        $jabatanOptions = Dosen::JABATAN_OPTIONS;
        return view('admin.dosen.edit', compact('dosen', 'jabatanOptions'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validJabatan = implode(',', array_keys(Dosen::JABATAN_OPTIONS));

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'nullable|string|max:50',
            'jabatan_struktural' => 'required|string|in:' . $validJabatan,
            'bidang_keahlian' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|max:2048',
            'biografi' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'nama.required' => 'Nama lengkap dosen wajib diisi.',
            'jabatan_struktural.required' => 'Jabatan di Program Studi wajib dipilih.',
            'jabatan_struktural.in' => 'Pilihan jabatan tidak valid. Harus salah satu dari: Ketua Program Studi (Kaprodi), Sekretaris Program Studi, GKM, atau Dosen Biasa.',
            'email.email' => 'Format email dosen tidak valid.',
            'foto.image' => 'File foto harus berupa gambar valid.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $message = '';

        DB::transaction(function () use ($request, $validated, $dosen, &$message) {
            $targetJabatan = $validated['jabatan_struktural'];
            $previousHolder = null;

            // Jika jabatan struktural tunggal dan berbeda dari dosen saat ini
            if (in_array($targetJabatan, Dosen::JABATAN_STRUKTURAL_TUNGGAL)) {
                $previousHolder = Dosen::where('jabatan_struktural', $targetJabatan)
                    ->where('id', '!=', $dosen->id)
                    ->first();

                if ($previousHolder) {
                    $previousHolder->update(['jabatan_struktural' => Dosen::JABATAN_DOSEN_BIASA]);
                }
            }

            if ($request->hasFile('foto')) {
                if ($dosen->foto && Storage::disk('public')->exists($dosen->foto)) {
                    Storage::disk('public')->delete($dosen->foto);
                }
                $validated['foto'] = $request->file('foto')->store('dosen', 'public');
            }

            $validated['is_active'] = $request->boolean('is_active', true);

            $dosen->update($validated);

            if ($previousHolder) {
                $message = "Jabatan {$targetJabatan} berhasil dialihkan kepada {$dosen->nama}. Pemegang jabatan sebelumnya ({$previousHolder->nama}) otomatis menjadi Dosen Biasa.";
            } else {
                $message = "Data dosen {$dosen->nama} berhasil diperbarui.";
            }
        });

        return redirect()->route('admin.dosen.index')
            ->with('success', $message);
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->foto && Storage::disk('public')->exists($dosen->foto)) {
            Storage::disk('public')->delete($dosen->foto);
        }

        $dosen->delete();

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
