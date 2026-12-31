<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostAdminController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'berita');
        $categoryId = $request->get('category_id');

        $categories = Category::where('type', 'berita')->orderBy('name')->get();

        $posts = Post::ofType($type)
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($categoryId, fn($q, $catId) => $q->where('category_id', $catId))
            ->with('category', 'author')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $typeLabels = ['berita' => 'Berita', 'agenda' => 'Agenda'];

        return view('admin.posts.index', compact('posts', 'type', 'typeLabels', 'categories', 'categoryId'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type', 'berita');
        // Kategori dinamis dari database untuk berita
        $categories = Category::where('type', 'berita')->orderBy('name')->get();
        return view('admin.posts.create', compact('type', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|in:berita,agenda',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url|max:500',
            'featured_image' => 'nullable|image|max:3072',
            'status' => 'required|in:draft,published',
            'is_pinned' => 'boolean',
            'blocks' => 'nullable|array',
            'block_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Kategori berita wajib dipilih. Berita tidak boleh disimpan tanpa kategori.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid di database.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'featured_image.image' => 'File sampul harus berupa gambar valid.',
            'featured_image.max' => 'Ukuran gambar sampul maksimal 3 MB.',
        ]);

        $validated['type'] = $validated['type'] ?? 'berita';

        $blocks = $this->processBlocks($request);

        if (empty($validated['content'])) {
            $firstParagraph = '';
            if (!empty($blocks)) {
                foreach ($blocks as $b) {
                    if ($b['type'] === 'paragraph') {
                        $firstParagraph = $b['text'];
                        break;
                    }
                }
            }
            $validated['content'] = $firstParagraph ?: $validated['title'];
        }

        $validated['content_blocks'] = $blocks;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['author_id'] = auth()->id();
        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index', ['type' => $validated['type']])
            ->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Post $post)
    {
        $categories = Category::where('type', 'berita')->orderBy('name')->get();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url|max:500',
            'featured_image' => 'nullable|image|max:3072',
            'status' => 'required|in:draft,published',
            'is_pinned' => 'boolean',
            'blocks' => 'nullable|array',
            'block_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Kategori berita wajib dipilih. Berita tidak boleh disimpan tanpa kategori.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid di database.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'featured_image.image' => 'File sampul harus berupa gambar valid.',
            'featured_image.max' => 'Ukuran gambar sampul maksimal 3 MB.',
        ]);

        $blocks = $this->processBlocks($request, $post->content_blocks);

        if (empty($validated['content'])) {
            $firstParagraph = '';
            if (!empty($blocks)) {
                foreach ($blocks as $b) {
                    if ($b['type'] === 'paragraph') {
                        $firstParagraph = $b['text'];
                        break;
                    }
                }
            }
            $validated['content'] = $firstParagraph ?: $post->content;
        }

        $validated['content_blocks'] = $blocks;
        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        if ($validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        // Pastikan type tetap 'berita' jika sebelumnya ada pengumuman yang dimigrasi
        $validated['type'] = 'berita';

        $post->update($validated);

        return redirect()->route('admin.posts.index', ['type' => 'berita'])
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $type = $post->type;

        if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
            Storage::disk('public')->delete($post->featured_image);
        }

        if (!empty($post->content_blocks) && is_array($post->content_blocks)) {
            foreach ($post->content_blocks as $block) {
                if (($block['type'] ?? '') === 'image' && !empty($block['image'])) {
                    if (Storage::disk('public')->exists($block['image'])) {
                        Storage::disk('public')->delete($block['image']);
                    }
                }
            }
        }

        $post->delete();

        return redirect()->route('admin.posts.index', ['type' => $type])
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Helper pemrosesan blok konten artikel (Paragraf, Foto Dokumentasi, Subjudul, Video, Tautan)
     */
    private function processBlocks(Request $request, ?array $existingBlocks = null): ?array
    {
        $rawBlocks = $request->input('blocks', []);
        if (empty($rawBlocks) || !is_array($rawBlocks)) {
            return null;
        }

        $processed = [];
        $blockFiles = $request->file('block_images', []);

        foreach ($rawBlocks as $index => $block) {
            $type = $block['type'] ?? 'paragraph';

            if ($type === 'paragraph') {
                $text = trim($block['text'] ?? '');
                if ($text !== '') {
                    $processed[] = [
                        'type' => 'paragraph',
                        'text' => strip_tags($text),
                    ];
                }
            } elseif ($type === 'heading') {
                $text = trim($block['text'] ?? '');
                if ($text !== '') {
                    $processed[] = [
                        'type' => 'heading',
                        'text' => strip_tags($text),
                    ];
                }
            } elseif ($type === 'image') {
                $imagePath = $block['existing_image'] ?? null;

                if (isset($blockFiles[$index]) && $blockFiles[$index]->isValid()) {
                    $imageFile = $blockFiles[$index];
                    $ext = strtolower($imageFile->getClientOriginalExtension());
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                            Storage::disk('public')->delete($imagePath);
                        }
                        $imagePath = $imageFile->store('posts/blocks', 'public');
                    }
                }

                if ($imagePath) {
                    $processed[] = [
                        'type' => 'image',
                        'image' => $imagePath,
                        'caption' => strip_tags(trim($block['caption'] ?? '')),
                    ];
                }
            } elseif ($type === 'video') {
                $url = trim($block['url'] ?? '');
                if ($url !== '') {
                    $processed[] = [
                        'type' => 'video',
                        'url' => filter_var($url, FILTER_VALIDATE_URL) ? $url : $url,
                        'caption' => strip_tags(trim($block['caption'] ?? '')),
                    ];
                }
            } elseif ($type === 'link') {
                $url = trim($block['url'] ?? '');
                if ($url !== '') {
                    $processed[] = [
                        'type' => 'link',
                        'url' => filter_var($url, FILTER_VALIDATE_URL) ? $url : $url,
                        'label' => strip_tags(trim($block['label'] ?? 'Tautan Sumber / Terkait')),
                    ];
                }
            }
        }

        return !empty($processed) ? $processed : null;
    }
}
