<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KalenderAdminController extends Controller
{
    /**
     * Tampilkan halaman pengelolaan Kalender Akademik di Admin CMS.
     */
    public function index()
    {
        $tahun = Setting::getValue('kalender_akademik_tahun', '2026/2027');
        $desc = Setting::getValue('kalender_akademik_desc', '');
        $pdfPath = Setting::getValue('kalender_akademik_pdf');
        $pdfName = Setting::getValue('kalender_akademik_pdf_name');

        $pdfExists = false;
        $pdfSize = 0;
        $pdfModified = null;

        if ($pdfPath && Storage::disk('public')->exists($pdfPath)) {
            $pdfExists = true;
            $pdfSize = round(Storage::disk('public')->size($pdfPath) / 1024, 1); // in KB
            $pdfModified = date('d F Y H:i', Storage::disk('public')->lastModified($pdfPath));
        }

        return view('admin.kalender.index', compact('tahun', 'desc', 'pdfPath', 'pdfName', 'pdfExists', 'pdfSize', 'pdfModified'));
    }

    /**
     * Simpan pembaruan data Kalender Akademik dan upload PDF baru jika ada.
     */
    public function update(Request $request)
    {
        $request->validate([
            'kalender_akademik_tahun' => 'required|string|max:100',
            'kalender_akademik_desc' => 'nullable|string|max:2000',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480', // Maks 20MB
        ], [
            'kalender_akademik_tahun.required' => 'Tahun akademik kalender wajib diisi.',
            'pdf_file.mimes' => 'File harus berupa dokumen PDF yang valid (.pdf).',
            'pdf_file.max' => 'Ukuran file PDF maksimal 20 MB.',
        ]);

        // Simpan tahun dan deskripsi
        Setting::setValue('kalender_akademik_tahun', $request->input('kalender_akademik_tahun'));
        Setting::setValue('kalender_akademik_desc', $request->input('kalender_akademik_desc'));

        // Handle upload file PDF
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');

            if ($file->isValid()) {
                // Verifikasi validitas PDF berdasarkan header magic number (%PDF-)
                $header = file_get_contents($file->getRealPath(), false, null, 0, 5);
                if (strpos($header, '%PDF') !== 0) {
                    return back()->withErrors(['pdf_file' => 'Berkas yang diunggah bukan file PDF yang valid.'])->withInput();
                }

                // Hapus file lama jika ada
                $oldPdf = Setting::getValue('kalender_akademik_pdf');
                if ($oldPdf && Storage::disk('public')->exists($oldPdf)) {
                    Storage::disk('public')->delete($oldPdf);
                }

                $originalName = $file->getClientOriginalName();
                $path = $file->store('kalender', 'public');

                Setting::setValue('kalender_akademik_pdf', $path);
                Setting::setValue('kalender_akademik_pdf_name', $originalName);
            }
        }

        return back()->with('success', 'Kalender Akademik berhasil diperbarui.');
    }

    /**
     * Hapus berkas PDF kalender akademik yang tersimpan.
     */
    public function destroyPdf()
    {
        $oldPdf = Setting::getValue('kalender_akademik_pdf');
        if ($oldPdf && Storage::disk('public')->exists($oldPdf)) {
            Storage::disk('public')->delete($oldPdf);
        }

        Setting::setValue('kalender_akademik_pdf', null);
        Setting::setValue('kalender_akademik_pdf_name', null);

        return back()->with('success', 'File PDF Kalender Akademik berhasil dihapus.');
    }
}

