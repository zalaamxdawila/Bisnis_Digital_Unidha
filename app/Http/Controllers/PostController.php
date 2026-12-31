<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function berita(Request $request)
    {
        $selectedCategory = $request->get('kategori');

        // Ambil kategori berita dinamis dari database
        $categories = Category::where('type', 'berita')
            ->withCount(['posts' => function ($q) {
                $q->published();
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $posts = Post::published()
            ->with('category', 'author')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory && $selectedCategory !== 'semua', function ($q) use ($selectedCategory) {
                $q->whereHas('category', function ($catQuery) use ($selectedCategory) {
                    $catQuery->where('slug', $selectedCategory);
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $activeCategory = null;
        if ($selectedCategory && $selectedCategory !== 'semua') {
            $activeCategory = $categories->firstWhere('slug', $selectedCategory);
        }

        return view('public.berita.index', compact('posts', 'categories', 'selectedCategory', 'activeCategory'));
    }

    public function pengumuman(Request $request)
    {
        // Pengumuman dialihkan ke modul Berita dengan filter kategori Pengumuman
        return redirect()->route('berita.index', ['kategori' => 'pengumuman']);
    }

    public function agenda(Request $request)
    {
        $posts = Post::published()->agenda()
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest('published_at')
            ->paginate(9);

        return view('public.agenda.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->with('category', 'author')->where('slug', $slug)->firstOrFail();
        $post->increment('views');

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, function ($q) use ($post) {
                $q->where('category_id', $post->category_id);
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $more = Post::published()
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->latest('published_at')
                ->take(3 - $related->count())
                ->get();
            $related = $related->merge($more);
        }

        return view('public.post.show', compact('post', 'related'));
    }
}
