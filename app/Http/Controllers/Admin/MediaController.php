<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::when($request->search, fn($q, $s) => $q->where('original_name', 'like', "%{$s}%"))
            ->when($request->type, function ($q, $type) {
                if ($type === 'image') return $q->where('mime_type', 'like', 'image/%');
                if ($type === 'document') return $q->where('mime_type', 'not like', 'image/%');
            })
            ->latest()
            ->paginate(24);

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|max:5120|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx',
        ]);

        $uploaded = [];
        foreach ($request->file('files', []) as $file) {
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('media', $filename, 'public');

            $uploaded[] = Media::create([
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'path' => $path,
                'uploaded_by' => auth()->id(),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['media' => $uploaded, 'message' => 'File berhasil diupload.']);
        }

        return back()->with('success', count($uploaded) . ' file berhasil diupload.');
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $media->update($validated);

        return back()->with('success', 'Info media berhasil diperbarui.');
    }

    public function destroy(Media $media)
    {
        \Storage::disk('public')->delete($media->path);
        $media->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Media berhasil dihapus.']);
        }

        return back()->with('success', 'Media berhasil dihapus.');
    }

    /**
     * API endpoint for media picker in page builder
     */
    public function picker(Request $request)
    {
        $media = Media::where('mime_type', 'like', 'image/%')
            ->when($request->search, fn($q, $s) => $q->where('original_name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(20);

        return response()->json($media);
    }
}
